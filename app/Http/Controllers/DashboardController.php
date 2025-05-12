<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Services\CurrencyConversionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /**
     * Get revenue data with proper filtering and formatting
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRevenueData(Request $request)
    {
        $year = $request->input('year', Carbon::now()->year);
        $timeframe = $request->input('timeframe', 'year');

        // Determine which months to include based on timeframe
        $months = match ($timeframe) {
            'month' => [Carbon::now()->format('F')],
            'quarter' => collect([
                'January', 'February', 'March',
                'April', 'May', 'June',
                'July', 'August', 'September',
                'October', 'November', 'December'
            ])
            ->chunk(3)
            ->get(ceil(Carbon::now()->month / 3) - 1)
            ->all(),
            default => [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ],
        };

        // Base query for invoices
        $query = Invoice::where('status', 'done');
        
        // Add timeframe filters
        if ($timeframe === 'month') {
            $query->whereMonth('date_issued', Carbon::now()->month);
        } elseif ($timeframe === 'quarter') {
            $currentQuarter = ceil(Carbon::now()->month / 3);
            $query->whereRaw('QUARTER(date_issued) = ?', [$currentQuarter]);
        }
        
        // Add year filter
        $query->whereYear('date_issued', $year);

        // Get raw revenue data grouped by month
        $rawData = $query->selectRaw('MONTH(date_issued) as month_num, MONTHNAME(date_issued) as month, SUM(amount) as revenue, SUM(expenses) as expenses, currency')
            ->groupBy('month_num', 'month', 'currency')
            ->orderBy('month_num')
            ->get();

        // Initialize currency conversion service
        $currencyService = new CurrencyConversionService();

        // Initialize totals
        $totals = [
            'revenue' => 0,
            'expenses' => 0,
            'net' => 0,
        ];

        // Process data for each month in our timeframe
        $revenueData = collect($months)->map(function ($month) use ($rawData, $currencyService, &$totals) {
            // Filter records that match the current month
            $monthRecords = $rawData->filter(function ($item) use ($month) {
                return $item->month === $month;
            });

            $monthRevenue = 0;
            $monthExpenses = 0;

            // Process each record for the month (may have multiple currencies)
            foreach ($monthRecords as $record) {
                $revenue = (float) $record->revenue;
                $expenses = (float) $record->expenses;
                $currency = $record->currency;

                if ($currency !== 'USD') {
                    $convertedRevenue = $currencyService->convert($revenue, $currency, 'USD');
                    $convertedExpenses = $currencyService->convert($expenses, $currency, 'USD');
                    
                    $monthRevenue += $convertedRevenue['converted_amount'];
                    $monthExpenses += $convertedExpenses['converted_amount'];
                } else {
                    $monthRevenue += $revenue;
                    $monthExpenses += $expenses;
                }
            }

            $monthNet = $monthRevenue - $monthExpenses;

            // Accumulate totals
            $totals['revenue'] += $monthRevenue;
            $totals['expenses'] += $monthExpenses;
            $totals['net'] += $monthNet;

            return [
                'month' => $month,
                'revenue' => (float) $monthRevenue,
                'expenses' => (float) $monthExpenses,
                'net' => (float) $monthNet,
                'currency' => 'USD',
            ];
        });

        return response()->json($revenueData->values()->all());
    }

    /**
     * Display invoices for a specific month
     *
     * @param string $month
     * @return \Illuminate\Http\Response
     */
    public function showInvoicesByMonth($month)
    {
        // Sanitize input to ensure it's a valid month
        $formattedMonth = ucfirst(strtolower($month));

        // Check if the month is valid
        $validMonths = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        
        if (!in_array($formattedMonth, $validMonths)) {
            return redirect()->route('dashboard')->with('error', 'Invalid month specified.');
        }

        // Fetch invoices for the given gross_month and valid invoice_number
        $invoices = DB::table('invoices')
            ->where('gross_month', $formattedMonth)
            ->whereNotNull('invoice_no')
            ->where('invoice_no', '!=', '') // Avoid empty strings
            ->get();

        // Check if invoices exist, otherwise, display a message
        if ($invoices->isEmpty()) {
            return redirect()->route('dashboard')->with('info', 'No invoices found for the selected month.');
        }

        return view('dashboard.monthlyreports', compact('invoices', 'month'));
    }

    /**
     * Get overdue invoices data
     *
     * @return \Illuminate\Support\Collection
     */
    public function getOverdueInvoices()
    {
        $overdueInvoices = Invoice::with('client')
            ->where('status', 'revise') 
            ->get()
            ->map(function($invoice) {
                return [
                    'id' => $invoice->invoice_no,
                    'client' => $invoice->client->client_name,
                    'amount' => (float) $invoice->amount,
                    'daysOverdue' => Carbon::parse($invoice->date_issued)->diffInDays(Carbon::now())
                ];
            });
            
        return $overdueInvoices;
    }

    /**
     * Show service breakdown view
     *
     * @return \Illuminate\View\View
     */
    public function showServicesBreakdown()
    {
        return view('dashboard.service-breakdown');
    }

    /**
     * Get service category breakdown data
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCategoryBreakdown(Request $request)
    {
        $year = $request->input('year', Carbon::now()->year);
        $timeframe = $request->input('timeframe', 'year');
        
        // Start with a base query
        $query = DB::table('receipt_items')
            ->join('receipts', 'receipt_items.receipt_id', '=', 'receipts.id')
            ->join('invoices', 'receipts.invoice_id', '=', 'invoices.id')
            ->where('receipt_items.active_flag', true)
            ->whereYear('invoices.date_issued', $year);
        
        // Apply additional time constraints if needed
        if ($timeframe === 'month') {
            $query->whereMonth('invoices.date_issued', Carbon::now()->month);
        } elseif ($timeframe === 'quarter') {
            $currentQuarter = ceil(Carbon::now()->month / 3);
            $query->whereRaw('QUARTER(invoices.date_issued) = ?', [$currentQuarter]);
        }
        
        $categories = $query
            ->selectRaw('receipt_items.description as name, SUM(receipt_items.unit_price * receipt_items.quantity) as total')
            ->groupBy('receipt_items.description')
            ->get();
            
        $total = $categories->sum('total');
        
        if ($total > 0) {
            $categoryData = $categories->map(function($item) use ($total) {
                return [
                    'name' => $item->name,
                    'value' => round(($item->total / $total) * 100),
                    'amount' => $item->total
                ];
            });
        } else {
            $categoryData = [];
        }
        
        return response()->json($categoryData);
    }

    /**
     * Get top clients data
     *
     * @param Request $request
     * @return \Illuminate\Support\Collection
     */
    public function getTopClients(Request $request)
    {
        $year = $request->input('year', Carbon::now()->year);
        $timeframe = $request->input('timeframe', 'year');
        
        $query = Client::withSum(['invoices as revenue' => function($query) use ($year, $timeframe) {
            $query->whereYear('date_issued', $year)
                  ->where('status', 'done')
                  ->whereHas('receipts', function($r) {
                      $r->whereHas('receiptItems', function($q) {
                          $q->where('active_flag', true);
                      });
                  });
            
            if ($timeframe === 'month') {
                $query->whereMonth('date_issued', Carbon::now()->month);
            } elseif ($timeframe === 'quarter') {
                $currentQuarter = ceil(Carbon::now()->month / 3);
                $query->whereRaw('QUARTER(date_issued) = ?', [$currentQuarter]);
            }
        }], 'amount')
        ->withCount(['invoices as invoices_count' => function($query) use ($year, $timeframe) {
            $query->whereYear('date_issued', $year)
                  ->where('status', 'done');
            
            if ($timeframe === 'month') {
                $query->whereMonth('date_issued', Carbon::now()->month);
            } elseif ($timeframe === 'quarter') {
                $currentQuarter = ceil(Carbon::now()->month / 3);
                $query->whereRaw('QUARTER(date_issued) = ?', [$currentQuarter]);
            }
        }]);
        
        $topClients = $query->orderByDesc('revenue')
            ->limit(5)
            ->get()
            ->map(function($client) {
                return [
                    'name' => $client->client_name,
                    'revenue' => (float) $client->revenue ?? 0,
                    'invoices' => $client->invoices_count
                ];
            });
            
        return response()->json($topClients);
    }
    
    /**
     * Get recent invoices data
     *
     * @return \Illuminate\Support\Collection
     */
    public function getRecentInvoices()
    {
        $recentInvoices = Invoice::with('client')
            ->latest('created_at')
            ->limit(5)
            ->get()
            ->map(function($invoice) {
                return [
                    'id' => $invoice->invoice_no,
                    'client' => $invoice->client->client_name,
                    'amount' => (float) $invoice->amount,
                    'status' => $invoice->status,
                    'created' => $invoice->created_at->diffForHumans()
                ];
            });
            
        return $recentInvoices;
    }
    
    /**
     * Get key metrics data
     *
     * @param Request $request
     * @return array
     */
    public function getMetrics(Request $request)
    {
        $year = $request->input('year', Carbon::now()->year);
        $timeframe = $request->input('timeframe', 'year');
        $previousYear = $year - 1;
        $currentMonth = Carbon::now()->month;
        $previousMonth = Carbon::now()->subMonth()->month;
    
        // Base query for current period
        $currentQuery = Invoice::whereYear('date_issued', $year)
            ->where('status', 'done');
    
        // Apply additional time filters
        if ($timeframe === 'month') {
            $currentQuery->whereMonth('date_issued', $currentMonth);
        } elseif ($timeframe === 'quarter') {
            $currentQuarter = ceil($currentMonth / 3);
            $currentQuery->whereRaw('QUARTER(date_issued) = ?', [$currentQuarter]);
        }
    
        // Total revenue
        $totalRevenue = (float) $currentQuery->sum('amount');
    
        // Total overdue
        $totalOverdue = (float) Invoice::where('status', 'revise')->sum('amount');
    
        // Average invoice value
        $avgInvoiceValue = (float) $currentQuery->avg('amount') ?? 0;
    
        // Active clients
        $activeClients = Client::whereHas('invoices', function($query) {
            $query->where('status', 'done')
                  ->where('date_issued', '>=', Carbon::now()->subDays(90));
        })->count();
    
        // Revenue from same period last year
        $lastYearQuery = Invoice::whereYear('date_issued', $previousYear)
            ->where('status', 'done');
        
        // Apply timeframe filter to last year revenue
        if ($timeframe === 'quarter') {
            $currentQuarter = ceil($currentMonth / 3);
            $lastYearQuery->whereRaw('QUARTER(date_issued) = ?', [$currentQuarter]);
        } elseif ($timeframe === 'month') {
            $lastYearQuery->whereMonth('date_issued', $currentMonth);
        }
        
        // Get the final sum
        $lastYearRevenue = (float) $lastYearQuery->sum('amount');
    
        $yearOnYearGrowth = ($lastYearRevenue > 0) 
            ? round((($totalRevenue - $lastYearRevenue) / $lastYearRevenue) * 100)
            : 0;
    
        // Last month's revenue
        $lastMonthRevenue = (float) Invoice::whereYear('date_issued', $year)
            ->whereMonth('date_issued', $previousMonth)
            ->where('status', 'done')
            ->sum('amount');
    
        $monthOnMonthGrowth = ($lastMonthRevenue > 0)
            ? round((($totalRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100)
            : 0;
    
        // New clients this month
        $newClientsThisMonth = Client::whereHas('invoices', function($query) {
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year)
                      ->where('status', 'done');
            })
            ->whereDoesntHave('invoices', function($query) {
                $query->where('created_at', '<', Carbon::now()->startOfMonth());
            })
            ->count();
    
        return response()->json([
            'totalRevenue' => $totalRevenue,
            'totalOverdue' => $totalOverdue,
            'avgInvoiceValue' => $avgInvoiceValue,
            'activeClients' => $activeClients,
            'yearOnYearGrowth' => $yearOnYearGrowth,
            'monthOnMonthGrowth' => $monthOnMonthGrowth,
            'newClientsThisMonth' => $newClientsThisMonth
        ]);
    }
    
    /**
     * Display the revenue analysis page
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function showAnalysis(Request $request)
    {
        $selectedYear = $request->input('year', Carbon::now()->year);
        
        // Get available years from invoices or fallback to recent years
        if (!Schema::hasTable('invoices')) {
            $availableYears = range(Carbon::now()->year - 2, Carbon::now()->year);
        } else {
            $availableYears = Invoice::selectRaw('DISTINCT YEAR(date_issued) as year')
                ->orderBy('year', 'desc')
                ->pluck('year')
                ->toArray();
                
            if (empty($availableYears)) {
                $availableYears = range(Carbon::now()->year - 2, Carbon::now()->year);
            }
        }
        
        return view('dashboard.revenue', compact('selectedYear', 'availableYears'));
    }
    
    /**
     * Get client invoice status breakdown
     *
     * @param int $clientId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getClientInvoiceStatus($clientId)
    {
        // Validate the client exists
        $client = Client::findOrFail($clientId);
        
        // Get status counts for this client
        $statusCounts = Invoice::where('client_id', $clientId)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();
        
        // Calculate total invoices for percentage
        $totalInvoices = $statusCounts->sum('count');
        
        // Format data for pie chart
        $chartData = $statusCounts->map(function($item) use ($totalInvoices) {
            return [
                'name' => $item->status,
                'value' => (int) $item->count,
                'percentage' => $totalInvoices > 0 ? round(($item->count / $totalInvoices) * 100) : 0
            ];
        });
        
        return response()->json($chartData);
    }
    
    /**
     * Get all clients for dropdown menus
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getClients()
    {
        $clients = Client::select('id', 'client_name as name')
            ->whereHas('invoices') // Only clients with invoices
            ->orderBy('client_name')
            ->get();
        
        return response()->json($clients);
    }
    
    /**
     * Get all dashboard data at once
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDashboardData(Request $request)
    {
        $year = $request->input('year', Carbon::now()->year);
        $timeframe = $request->input('timeframe', 'year');
        
        return response()->json([
            'revenueData' => $this->getRevenueData($request)->original,
            'overdueInvoices' => $this->getOverdueInvoices(),
            'categoryData' => $this->getCategoryBreakdown($request)->original,
            'topClients' => $this->getTopClients($request)->original,
            'recentInvoices' => $this->getRecentInvoices(),
            'metrics' => $this->getMetrics($request)->original
        ]);
    }
    
    /**
     * Alias for getDashboardData
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function all(Request $request)
    {
        return $this->getDashboardData($request);
    }
    public function RevenueData(Request $request)
    {
        return $this->getRevenueData($request);
        
    }
    /**
     * Recent invoices endpoint for real-time updates
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function recent()
    {
        return response()->json($this->getRecentInvoices());
    }
}