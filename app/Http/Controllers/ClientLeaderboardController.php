<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Support\TextValueBinder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ClientLeaderboardController extends Controller
{
    public function index(Request $request)
    {
        // Return the view for initial page load
        return view('Dashboard.client-leaderboards');
    }
    
   public function getData(Request $request)
{
    $period = $request->get('period', 'This Month');
    $search = $request->get('search');
    $sort = $request->get('sort', 'Revenue');
    $status = $request->get('status', 'done'); // Add this line
    $page = $request->get('page', 1);
    
    // Get date range based on period
    $dateRange = $this->getDateRange($period);
    
    // Base query for clients with revenue data - only include 'done' status invoices
    $query = Client::query()
        ->select([
            'client.id',
            'client.client_name as name',
            DB::raw('COALESCE(SUM(invoices.amount), 0) as revenue'),
            DB::raw('COUNT(invoices.id) as invoices'),
            DB::raw('COALESCE(AVG(invoices.amount), 0) as avg_invoice'),
            DB::raw('MAX(invoices.created_at) as last_invoice_date')
        ])
        ->leftJoin('invoices', function ($join) use ($dateRange, $status) {
        $join->on('client.id', '=', 'invoices.client_id')
             ->whereNull('invoices.deleted_at')
             ->whereBetween('invoices.created_at', [$dateRange['start'], $dateRange['end']]);
         if ($status === 'done') {
            $join->where('invoices.status', '=', 'done');
        } elseif ($status === 'billed') {
            $join->where('invoices.status', '=', 'billed');
        } else { // both
            $join->whereIn('invoices.status', ['done', 'billed']);
        } })
        ->groupBy('client.id', 'client.client_name')
        ->having('revenue', '>', 0);
    
    // Apply search filter
    if ($search) {
        $query->where('client.client_name', 'like', "%{$search}%");
    }
    
    // Apply sorting
    switch ($sort) {
        case 'Revenue':
            $query->orderBy('revenue', 'desc');
            break;
        case 'Invoices':
            $query->orderBy('invoices', 'desc');
            break;
        case 'Client Name':
            $query->orderBy('client.client_name', 'asc');
            break;
        default:
            $query->orderBy('revenue', 'desc');
    }
    
    // Get paginated results
    $clients = $query->paginate(20);
    
    // Transform the data
    $transformedClients = $clients->getCollection()->map(function ($client) use ($dateRange, $status) {
    return [
        'id'          => $client->id,
        'name'        => $client->name,
        'revenue'     => (float) $client->revenue,
        'invoices'    => (int) $client->invoices,
        'avg_invoice' => round((float) $client->avg_invoice, 2),
        'last_invoice'=> $client->last_invoice_date
            ? Carbon::parse($client->last_invoice_date)->format('M j, Y')
            : null,
        'growth'      => $this->calculateGrowth($client->id, $dateRange, $status),
    ];
});

    
    // Update the collection
    $clients->setCollection($transformedClients);
    
    // Calculate summary statistics
   $summary = $this->calculateSummary($dateRange, $search, $status);
    
    return response()->json([
        'success' => true,
        'clients' => [
            'data' => $transformedClients->toArray(),
            'current_page' => $clients->currentPage(),
            'per_page' => $clients->perPage(),
            'total' => $clients->total(),
            'last_page' => $clients->lastPage(),
            'from' => $clients->firstItem(),
            'to' => $clients->lastItem(),
        ],
        'summary' => $summary,
        'filters' => [
            'period' => $period,
            'search' => $search,
            'sort' => $sort,
             'status' => $status // Add this line
        ]
    ]);
}
    
    public function export(Request $request)
    {
        $period = $request->get('period', 'This Month');
        $search = $request->get('search');
        $sort = $request->get('sort', 'Revenue');
        
        // Get date range based on period
        $dateRange = $this->getDateRange($period);
        
        // Base query for clients with revenue data (no pagination for export)
        $query = Client::query()
            ->select([
                'client.id',
                'client.client_name as name',
                DB::raw('COALESCE(SUM(invoices.amount), 0) as revenue'),
                DB::raw('COUNT(invoices.id) as invoices'),
                DB::raw('COALESCE(AVG(invoices.amount), 0) as avg_invoice'),
                DB::raw('MAX(invoices.created_at) as last_invoice_date')
            ])
            ->leftJoin('invoices', 'client.id', '=', 'invoices.client_id')
            ->whereBetween('invoices.created_at', [$dateRange['start'], $dateRange['end']])
            ->where('invoices.status', '!=', 'cancelled')
            ->groupBy('client.id', 'client.client_name')
            ->having('revenue', '>', 0);
        
        // Apply search filter
        if ($search) {
            $query->where('client.client_name', 'like', "%{$search}%");
        }
        
        // Apply sorting
        switch ($sort) {
            case 'Revenue':
                $query->orderBy('revenue', 'desc');
                break;
            case 'Invoices':
                $query->orderBy('invoices', 'desc');
                break;
            case 'Client Name':
                $query->orderBy('client.client_name', 'asc');
                break;
            default:
                $query->orderBy('revenue', 'desc');
        }
        
        $clients = $query->get();
        
        // Generate CSV
        $filename = 'client-leaderboard-' . strtolower(str_replace(' ', '-', $period)) . '-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];
        
        $callback = function() use ($clients, $dateRange) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, [
                'Rank',
                'Client ID',
                'Client Name',
                'Revenue',
                'Invoices',
                'Average Invoice',
                'Last Invoice',
                'Growth %'
            ]);
            
            // CSV Data
            foreach ($clients as $index => $client) {
                fputcsv($file, [
                    $index + 1,
                    $client->id,
                    TextValueBinder::forCsv($client->name), // client names are user input: never a formula

                    number_format($client->revenue, 2),
                    $client->invoices,
                    number_format($client->avg_invoice, 2),
                    $client->last_invoice_date ? 
                        Carbon::parse($client->last_invoice_date)->format('M j, Y') : 
                        'N/A',
                    $this->calculateGrowth($client->id, $dateRange) ?? 'N/A'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
   private function getDateRange($period)
{
    $now = Carbon::now();
    
    // Handle special cases first
    if ($period === 'current') {
        return [
            'start' => $now->copy()->startOfMonth(),
            'end' => $now->copy()->endOfMonth()
        ];
    }
    
    if ($period === 'previous') {
        $prev = $now->copy()->subMonth();
        return [
            'start' => $prev->copy()->startOfMonth(),
            'end' => $prev->copy()->endOfMonth()
        ];
    }
    
    // Check if it's YYYY-MM format (from your datepicker)
    if (preg_match('/^(\d{4})-(\d{2})$/', $period, $matches)) {
        $year = $matches[1];
        $month = $matches[2];
        $date = Carbon::create($year, $month, 1);
        
        return [
            'start' => $date->copy()->startOfMonth(),
            'end' => $date->copy()->endOfMonth()
        ];
    }
    
    // Check if it's a year (4 digits)
    if (preg_match('/^\d{4}$/', $period)) {
        return [
            'start' => Carbon::create($period, 1, 1)->startOfYear(),
            'end' => Carbon::create($period, 12, 31)->endOfYear()
        ];
    }
    
    // Check if it's "Month Year" format
    if (preg_match('/^(\w+)\s(\d{4})$/', $period, $matches)) {
        $month = $matches[1];
        $year = $matches[2];
        $date = Carbon::parse("$month 1, $year");
        
        return [
            'start' => $date->copy()->startOfMonth(),
            'end' => $date->copy()->endOfMonth()
        ];
    }
    
    // Fallback to current month
    return [
        'start' => $now->copy()->startOfMonth(),
        'end' => $now->copy()->endOfMonth()
    ];
}
public function filterByDate(Request $request)
{
    $period = $request->input('period');
    $dateRange = $this->getDateRange($period);
    
    // Filter your data using the date range
    $filteredData = Invoice::whereBetween('created_at', [
        $dateRange['start'],
        $dateRange['end']
    ])->get();
    
    return response()->json([
        'success' => true,
        'data' => $filteredData,
        'period' => $period,
        'date_range' => [
            'start' => $dateRange['start']->format('Y-m-d'),
            'end' => $dateRange['end']->format('Y-m-d')
        ]
    ]);
}
    
 private function calculateGrowth($clientId, $currentPeriod, $status = 'done')
{
    try {
        // Build status condition
        $statusCondition = match($status) {
            'done' => ['done'],
            'billed' => ['billed'],
            'both' => ['done', 'billed'],
            default => ['done']
        };
        
        // Get current period revenue
        $currentRevenue = Invoice::where('client_id', $clientId)
            ->whereBetween('created_at', [$currentPeriod['start'], $currentPeriod['end']])
            ->whereIn('status', $statusCondition) // Changed this line
            ->sum('amount');
        
        // Calculate previous period dates
        $periodLength = $currentPeriod['start']->diffInDays($currentPeriod['end']);
        $previousStart = $currentPeriod['start']->copy()->subDays($periodLength + 1);
        $previousEnd = $currentPeriod['start']->copy()->subDays(1);
        
        // Get previous period revenue
        $previousRevenue = Invoice::where('client_id', $clientId)
            ->whereBetween('created_at', [$previousStart, $previousEnd])
            ->whereIn('status', $statusCondition) // Changed this line
            ->sum('amount');
        
        if ($previousRevenue > 0) {
            return round((($currentRevenue - $previousRevenue) / $previousRevenue) * 100, 1);
        }
        
        return null;
    } catch (\Exception $e) {
        return null;
    }
}
    
   private function calculateSummary($dateRange, $search = null, $status = 'done')
{
    // Build status condition
    $statusCondition = match($status) {
        'done' => ['done'],
        'billed' => ['billed'], 
        'both' => ['done', 'billed'],
        default => ['done']
    };
    
    $query = Client::query()
        ->select([
            DB::raw('COUNT(DISTINCT client.id) as total_clients'),
            DB::raw('COALESCE(SUM(invoices.amount), 0) as total_revenue'),
            DB::raw('COUNT(invoices.id) as total_invoices'),
            DB::raw('COALESCE(AVG(invoices.amount), 0) as avg_revenue')
        ])
        ->leftJoin('invoices', 'client.id', '=', 'invoices.client_id')
        ->whereBetween('invoices.created_at', [$dateRange['start'], $dateRange['end']])
        ->whereIn('invoices.status', $statusCondition); // Changed this line
    
    if ($search) {
        $query->where('client.client_name', 'like', "%{$search}%");
    }
    
    $stats = $query->first();
    
    return [
        'total_clients' => (int) ($stats->total_clients ?? 0),
        'total_revenue' => (float) ($stats->total_revenue ?? 0),
        'total_invoices' => (int) ($stats->total_invoices ?? 0),
        'avg_revenue' => round((float) ($stats->avg_revenue ?? 0), 2),
    ];
}

}