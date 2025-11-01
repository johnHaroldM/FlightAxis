<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\GeneralExpenses;
use App\Models\Invoice;
use App\Services\CurrencyConversionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
    Log::info('=== getRevenueData START ===');
    
    $year = $request->input('year', Carbon::now()->year);
    $timeframe = $request->input('timeframe', 'year');
    $user = Auth::user();

    Log::info('Request Parameters:', [
        'year' => $year,
        'timeframe' => $timeframe,
        'user_id' => $user->id,
        'is_admin' => $user->isAdmin()
    ]);

    // Helper function to truncate to 2 decimal places without rounding
    $truncate = function($amount) {
        // Ensure we're working with a string to avoid floating point precision issues
        $stringAmount = (string) $amount;
        // Use bcdiv with scale 2 to truncate, not round
        return (float) bcdiv($stringAmount, '1', 2);
    };

    // Helper function to format numbers to exactly 2 decimal places for display
    $formatDecimal = function($amount) {
        return number_format($amount, 2, '.', '');
    };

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

    // Create month number mapping for filtering
    $monthNumbers = match ($timeframe) {
        'month' => [Carbon::now()->month],
        'quarter' => range((ceil(Carbon::now()->month / 3) - 1) * 3 + 1, ceil(Carbon::now()->month / 3) * 3),
        default => range(1, 12),
    };

    Log::info('Month Processing:', [
        'months' => $months,
        'month_numbers' => $monthNumbers
    ]);

    $currencyService = new CurrencyConversionService();
    
    $invoicesByMonth = [];
    foreach ($months as $month) {
        $invoicesByMonth[$month] = [];
    }
    
    $invoiceQuery = Invoice::where('status', 'done')
        ->whereYear('gross_month', $year)
        ->whereIn(DB::raw('MONTH(gross_month)'), $monthNumbers)
        ->whereNull('deleted_at');
    
    if (!$user->isAdmin()) {
        $invoiceQuery->where('user_id', $user->id);
    }
    
    $invoices = $invoiceQuery->select('id', 'gross_month', 'amount', 'expenses', 'currency')->get();
        
    foreach ($invoices as $invoice) {
        $invoiceMonth = Carbon::parse($invoice->gross_month)->format('F');
        if (in_array($invoiceMonth, $months)) {
            $invoicesByMonth[$invoiceMonth][] = $invoice;
        }
    }

    $expenseQuery = GeneralExpenses::whereYear('date', $year)
        ->whereIn(DB::raw('MONTH(date)'), $monthNumbers);
    
    if (!$user->isAdmin()) {
        $expenseQuery->where('user_id', $user->id);
    }

    $generalExpenses = $expenseQuery->select('id', 'date', 'amount')->get();
        
    $expensesByMonth = [];
    foreach ($months as $month) {
        $expensesByMonth[$month] = [];
    }
    
    foreach ($generalExpenses as $expense) {
        $expenseMonth = Carbon::parse($expense->date)->format('F');
        if (in_array($expenseMonth, $months)) {
            $expensesByMonth[$expenseMonth][] = $expense;
        }
    }

    $totals = [
        'revenue' => '0.00',
        'invoice_expenses' => '0.00',
        'general_expenses' => '0.00',
        'total_expenses' => '0.00',
        'net' => '0.00',
    ];

    $revenueData = collect($months)->map(function ($month) use (
        $invoicesByMonth, 
        $expensesByMonth, 
        $currencyService, 
        &$totals,
        $truncate,
        $formatDecimal
    ) {
        $monthInvoices = $invoicesByMonth[$month] ?? [];
        $monthExpenses = $expensesByMonth[$month] ?? [];
        
        $monthRevenue = '0.00';
        $monthInvoiceExpenses = '0.00';
        $invoiceCount = count($monthInvoices);
        $invoiceIds = collect($monthInvoices)->take(5)->pluck('id')->toArray();
        
        foreach ($monthInvoices as $invoice) {
            // Truncate original amounts first
            $revenue = $truncate($invoice->amount);
            $expenses = $truncate($invoice->expenses);
            $currency = $invoice->currency;
        
            try {
                if ($currency !== 'USD') {
                    $convertedRevenue = $currencyService->convert($revenue, $currency, 'USD');
                    $convertedExpenses = $currencyService->convert($expenses, $currency, 'USD');
        
                    // Truncate converted amounts to avoid rounding up
                    $convertedRevenueAmount = $truncate($convertedRevenue['converted_amount']);
                    $convertedExpensesAmount = $truncate($convertedExpenses['converted_amount']);
                    
                    // Add to monthly totals with truncation using bcadd for precision
                    $monthRevenue = bcdiv(bcadd((string)$monthRevenue, (string)$convertedRevenueAmount, 4), '1', 2);
                    $monthInvoiceExpenses = bcdiv(bcadd((string)$monthInvoiceExpenses, (string)$convertedExpensesAmount, 4), '1', 2);
                } else {
                    // Add USD amounts directly with truncation using bcadd for precision
                    $monthRevenue = bcdiv(bcadd((string)$monthRevenue, (string)$revenue, 4), '1', 2);
                    $monthInvoiceExpenses = bcdiv(bcadd((string)$monthInvoiceExpenses, (string)$expenses, 4), '1', 2);
                }
            } catch (\Exception $e) {
                // Fallback: use original amounts with truncation
                $monthRevenue = bcdiv(bcadd((string)$monthRevenue, (string)$revenue, 4), '1', 2);
                $monthInvoiceExpenses = bcdiv(bcadd((string)$monthInvoiceExpenses, (string)$expenses, 4), '1', 2);
            }
        }
        
        // Process general expenses with truncation
        $monthGeneralExpenses = '0.00';
        foreach ($monthExpenses as $expense) {
            $expenseAmount = $truncate($expense->amount);
            $monthGeneralExpenses = bcdiv(bcadd((string)$monthGeneralExpenses, (string)$expenseAmount, 4), '1', 2);
        }
        
        // Calculate final amounts with truncation
        $monthTotalExpenses = bcdiv(bcadd((string)$monthInvoiceExpenses, (string)$monthGeneralExpenses, 4), '1', 2);
        $monthNet = bcdiv(bcsub((string)$monthRevenue, (string)$monthTotalExpenses, 4), '1', 2);
        
        // Update totals with truncation using bcadd for precision
        $totals['revenue'] = bcdiv(bcadd((string)$totals['revenue'], (string)$monthRevenue, 4), '1', 2);
        $totals['invoice_expenses'] = bcdiv(bcadd((string)$totals['invoice_expenses'], (string)$monthInvoiceExpenses, 4), '1', 2);
        $totals['general_expenses'] = bcdiv(bcadd((string)$totals['general_expenses'], (string)$monthGeneralExpenses, 4), '1', 2);
        $totals['total_expenses'] = bcdiv(bcadd((string)$totals['total_expenses'], (string)$monthTotalExpenses, 4), '1', 2);
        $totals['net'] = bcdiv(bcadd((string)$totals['net'], (string)$monthNet, 4), '1', 2);
        
        return [
            'month' => $month,
            'revenue' => (float)$monthRevenue,
            'invoice_expenses' => (float)$monthInvoiceExpenses,
            'general_expenses' => (float)$monthGeneralExpenses,
            'total_expenses' => (float)$monthTotalExpenses,
            'net' => (float)$monthNet,
            'currency' => 'USD',
            'invoice_count' => $invoiceCount,
            'invoice_sample' => $invoiceIds,
        ];
    });

    $response = [
        'monthly_data' => $revenueData->values()->all(),
        'totals' => [
            'revenue' => (float)$totals['revenue'],
            'invoice_expenses' => (float)$totals['invoice_expenses'],
            'general_expenses' => (float)$totals['general_expenses'],
            'total_expenses' => (float)$totals['total_expenses'],
            'net' => (float)$totals['net'],
            'currency' => 'USD'
        ]
    ];

    Log::info('=== getRevenueData END ===', $response);

    return response()->json($response);
}

    /**
     * Get overdue invoices data
     *
     * @return \Illuminate\Support\Collection
     */
    public function getOverdueInvoices()
    {
        Log::info('=== getOverdueInvoices START ===');
        
        try {
            $overdueInvoicesQuery = Invoice::with('client')
                ->where('status', 'revise');
            
            Log::info('Overdue invoices query SQL:', [
                'sql' => $overdueInvoicesQuery->toSql(),
                'bindings' => $overdueInvoicesQuery->getBindings()
            ]);
            
            $overdueInvoices = $overdueInvoicesQuery->get()
                ->map(function($invoice) {
                    $data = [
                        'id' => $invoice->invoice_no,
                        'client' => $invoice->client->client_name,
                        'amount' => (float) $invoice->amount,
                        'daysOverdue' => Carbon::parse($invoice->date_issued)->diffInDays(Carbon::now())
                    ];
                    Log::info("Overdue invoice processed:", $data);
                    return $data;
                });
                
            Log::info('Overdue invoices result:', [
                'count' => $overdueInvoices->count(),
                'data' => $overdueInvoices->toArray()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in getOverdueInvoices:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $overdueInvoices = collect([]);
        }
        
        Log::info('=== getOverdueInvoices END ===');
        return $overdueInvoices;
    }

    /**
     * Get service category breakdown data
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCategoryBreakdown(Request $request)
    {
        Log::info('=== getCategoryBreakdown START ===');
        
        $year = $request->input('year', Carbon::now()->year);
        $timeframe = $request->input('timeframe', 'year');
        
        Log::info('Category breakdown parameters:', [
            'year' => $year,
            'timeframe' => $timeframe
        ]);
        
        try {
            // Start with a base query
            $query = DB::table('receipt_items')
                ->join('receipts', 'receipt_items.receipt_id', '=', 'receipts.id')
                ->join('invoices', 'receipts.invoice_id', '=', 'invoices.id')
                ->where('receipt_items.active_flag', true)
                ->whereNull('invoices.deleted_at')  // Exclude soft deleted invoices
                ->whereNull('receipts.deleted_at')  // Exclude soft deleted receipts
                ->whereNull('receipt_items.deleted_at')  // Exclude soft deleted receipt items
                ->whereYear('invoices.date_issued', $year);
            
            // Apply additional time constraints if needed
            if ($timeframe === 'month') {
                $query->whereMonth('invoices.date_issued', Carbon::now()->month);
            } elseif ($timeframe === 'quarter') {
                $currentQuarter = ceil(Carbon::now()->month / 3);
                $query->whereRaw('QUARTER(invoices.date_issued) = ?', [$currentQuarter]);
            }
            
            Log::info('Category breakdown query SQL:', [
                'sql' => $query->toSql(),
                'bindings' => $query->getBindings()
            ]);
            
            $categories = $query
                ->selectRaw('receipt_items.description as name, SUM(receipt_items.unit_price * receipt_items.quantity) as total')
                ->groupBy('receipt_items.description')
                ->get();
                
            Log::info('Category breakdown raw results:', [
                'count' => $categories->count(),
                'categories' => $categories->toArray()
            ]);
                
            $total = $categories->sum('total');
            
            Log::info('Category breakdown total:', ['total' => $total]);
            
            if ($total > 0) {
                $categoryData = $categories->map(function($item) use ($total) {
                    $data = [
                        'name' => $item->name,
                        'value' => round(($item->total / $total) * 100),
                        'amount' => $item->total
                    ];
                    Log::info('Category processed:', $data);
                    return $data;
                });
            } else {
                $categoryData = [];
                Log::warning('No category data found - total is 0');
            }
            
            Log::info('Final category data:', ['data' => $categoryData]);
            
        } catch (\Exception $e) {
            Log::error('Error in getCategoryBreakdown:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $categoryData = [];
        }
        
        Log::info('=== getCategoryBreakdown END ===');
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
        Log::info('=== getTopClients START ===');
        
        $year = $request->input('year', Carbon::now()->year);
        $timeframe = $request->input('timeframe', 'year');
        
        Log::info('Top clients parameters:', [
            'year' => $year,
            'timeframe' => $timeframe
        ]);
        
        try {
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
                    $data = [
                        'name' => $client->client_name,
                        'revenue' => (float) $client->revenue ?? 0,
                        'invoices' => $client->invoices_count
                    ];
                    Log::info('Top client processed:', $data);
                    return $data;
                });
                
            Log::info('Top clients result:', [
                'count' => $topClients->count(),
                'data' => $topClients->toArray()
            ]);
                
        } catch (\Exception $e) {
            Log::error('Error in getTopClients:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $topClients = collect([]);
        }
        
        Log::info('=== getTopClients END ===');
        return response()->json($topClients);
    }
    
    /**
     * Get recent invoices data
     *
     * @return \Illuminate\Support\Collection
     */
    public function getRecentInvoices()
    {
        Log::info('=== getRecentInvoices START ===');
        
        try {
            $recentInvoicesQuery = Invoice::with('client')
                ->latest('created_at')
                ->limit(5);
            
            Log::info('Recent invoices query SQL:', [
                'sql' => $recentInvoicesQuery->toSql(),
                'bindings' => $recentInvoicesQuery->getBindings()
            ]);
            
            $recentInvoices = $recentInvoicesQuery->get()
                ->map(function($invoice) {
                    $data = [
                        'id' => $invoice->invoice_no,
                        'client' => $invoice->client?->client_name ?? 'Unknown',
                        'amount' => (float) $invoice->amount,
                        'status' => $invoice->status,
                        'created' => $invoice->created_at->diffForHumans()
                    ];
                    Log::info('Recent invoice processed:', $data);
                    return $data;
                });
                
            Log::info('Recent invoices result:', [
                'count' => $recentInvoices->count(),
                'data' => $recentInvoices->toArray()
            ]);
                
        } catch (\Exception $e) {
            Log::error('Error in getRecentInvoices:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $recentInvoices = collect([]);
        }
        
        Log::info('=== getRecentInvoices END ===');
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
        Log::info('=== getMetrics START ===');
        
        $year = $request->input('year', Carbon::now()->year);
        $timeframe = $request->input('timeframe', 'year');
        $previousYear = $year - 1;
        $currentMonth = Carbon::now()->month;
        $previousMonth = Carbon::now()->subMonth()->month;

        Log::info('Metrics parameters:', [
            'year' => $year,
            'timeframe' => $timeframe,
            'previous_year' => $previousYear,
            'current_month' => $currentMonth,
            'previous_month' => $previousMonth
        ]);
    
        try {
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

            Log::info('Current period query SQL:', [
                'sql' => $currentQuery->toSql(),
                'bindings' => $currentQuery->getBindings()
            ]);

            // Total revenue
            $totalRevenue = (float) $currentQuery->sum('amount');
            Log::info('Total revenue calculated:', ['total_revenue' => $totalRevenue]);

            // Total overdue
            $totalOverdue = (float) Invoice::where('status', 'revise')->sum('amount');
            Log::info('Total overdue calculated:', ['total_overdue' => $totalOverdue]);

            // Average invoice value
            $avgInvoiceValue = (float) $currentQuery->avg('amount') ?? 0;
            Log::info('Average invoice value calculated:', ['avg_invoice_value' => $avgInvoiceValue]);

            // Active clients
            $activeClients = Client::whereHas('invoices', function($query) {
                $query->where('status', 'done')
                      ->where('date_issued', '>=', Carbon::now()->subDays(90));
            })->count();
            Log::info('Active clients calculated:', ['active_clients' => $activeClients]);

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
            Log::info('Last year revenue calculated:', ['last_year_revenue' => $lastYearRevenue]);

            $yearOnYearGrowth = ($lastYearRevenue > 0) 
                ? round((($totalRevenue - $lastYearRevenue) / $lastYearRevenue) * 100)
                : 0;
            Log::info('Year-on-year growth calculated:', ['yoy_growth' => $yearOnYearGrowth]);

            // Last month's revenue
            $lastMonthRevenue = (float) Invoice::whereYear('date_issued', $year)
                ->whereMonth('date_issued', $previousMonth)
                ->where('status', 'done')
                ->sum('amount');
            Log::info('Last month revenue calculated:', ['last_month_revenue' => $lastMonthRevenue]);

            $monthOnMonthGrowth = ($lastMonthRevenue > 0)
                ? round((($totalRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100)
                : 0;
            Log::info('Month-on-month growth calculated:', ['mom_growth' => $monthOnMonthGrowth]);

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
            Log::info('New clients this month calculated:', ['new_clients' => $newClientsThisMonth]);

            $metrics = [
                'totalRevenue' => $totalRevenue,
                'totalOverdue' => $totalOverdue,
                'avgInvoiceValue' => $avgInvoiceValue,
                'activeClients' => $activeClients,
                'yearOnYearGrowth' => $yearOnYearGrowth,
                'monthOnMonthGrowth' => $monthOnMonthGrowth,
                'newClientsThisMonth' => $newClientsThisMonth
            ];

            Log::info('Final metrics:', $metrics);
            
        } catch (\Exception $e) {
            Log::error('Error in getMetrics:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            $metrics = [
                'totalRevenue' => 0,
                'totalOverdue' => 0,
                'avgInvoiceValue' => 0,
                'activeClients' => 0,
                'yearOnYearGrowth' => 0,
                'monthOnMonthGrowth' => 0,
                'newClientsThisMonth' => 0
            ];
        }

        Log::info('=== getMetrics END ===');
        return response()->json($metrics);
    }

    /**
     * Get all dashboard data at once
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
   public function getDashboardData(Request $request)
{
    Log::info('=== getDashboardData START ===');
    
    $year = $request->input('year', Carbon::now()->year);
    $timeframe = $request->input('timeframe', 'year');
    
    Log::info('Dashboard data parameters:', [
        'year' => $year,
        'timeframe' => $timeframe,
        'request_all_params' => $request->all()
    ]);
    
    try {
        $response = [
            'revenueData' => $this->getRevenueData($request)->original,
            'overdueInvoices' => $this->getOverdueInvoices(),
            'categoryData' => $this->getCategoryBreakdown($request)->original,
            'topClients' => $this->getTopClients($request)->original,
            'recentInvoices' => $this->getRecentInvoices(),
            'metrics' => $this->getMetrics($request)->original
        ];
        
        Log::info('Dashboard data response structure:', [
            'revenueData_count' => is_array($response['revenueData']['monthly_data']) ? count($response['revenueData']['monthly_data']) : 'not_array',
            'overdueInvoices_count' => $response['overdueInvoices']->count(),
            'categoryData_count' => is_array($response['categoryData']) ? count($response['categoryData']) : 'not_array',
            'topClients_count' => is_array($response['topClients']) ? count($response['topClients']) : 'not_array',
            'recentInvoices_count' => $response['recentInvoices']->count(),
            'metrics_keys' => is_array($response['metrics']) ? array_keys($response['metrics']) : 'not_array'
        ]);
        
    } catch (\Exception $e) {
        Log::error('Error in getDashboardData:', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        // Return empty structure on error
        $response = [
            'revenueData' => ['monthly_data' => [], 'totals' => []],
            'overdueInvoices' => collect([]),
            'categoryData' => [],
            'topClients' => [],
            'recentInvoices' => collect([]),
            'metrics' => []
        ];
    }
    
    Log::info('=== getDashboardData END ===');
    return response()->json($response);
}

    /**
     * Display invoices for a specific month
     *
     * @param string $month
     * @return \Illuminate\Http\Response
     */
    public function showInvoicesByMonth(Request $request, $month)
    {
        Log::info('=== showInvoicesByMonth START ===', [
            'month' => $month,
            'request_params' => $request->all()
        ]);
        
        // Sanitize input to ensure it's a valid month
        $formattedMonth = ucfirst(strtolower($month));

        // Check if the month is valid
        $validMonths = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        
        if (!in_array($formattedMonth, $validMonths)) {
            Log::warning('Invalid month specified:', ['month' => $formattedMonth]);
            return redirect()->route('dashboard')->with('error', 'Invalid month specified.');
        }

        // Get current year (or you could pass year as a parameter from the dashboard)
        $year = $request->input('year', date('Y'));
        
        // Get authenticated user
        $user = Auth::user();

        Log::info('Month invoices parameters:', [
            'formatted_month' => $formattedMonth,
            'year' => $year,
            'user_id' => $user->id,
            'is_admin' => $user->isAdmin()
        ]);

        // Find month number from name
        $monthNumber = array_search($formattedMonth, $validMonths) + 1;

        // Initialize currency conversion service
        $currencyService = new CurrencyConversionService();

        // Build query for invoices based on gross_month with 'done' status
        $query = Invoice::where('gross_month', $formattedMonth)
            ->where('status', 'done') // Only include 'done' status invoices
            ->whereNotNull('invoice_no')
            ->where('invoice_no', '!=', '') // Avoid empty strings
            ->whereNull('deleted_at'); // Exclude soft-deleted invoices

        // Apply user filter only if user is not admin
        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        Log::info('Month invoices query SQL:', [
            'sql' => $query->toSql(),
            'bindings' => $query->getBindings()
        ]);

        $baseInvoices = $query->get();

        Log::info('Month invoices query results:', [
            'count' => $baseInvoices->count(),
            'sample_invoices' => $baseInvoices->take(3)->map(function($invoice) {
                return [
                    'id' => $invoice->id,
                    'invoice_no' => $invoice->invoice_no,
                    'amount' => $invoice->amount,
                    'currency' => $invoice->currency,
                    'status' => $invoice->status
                ];
            })
        ]);

        // Check if invoices exist, otherwise, display a message
        if ($baseInvoices->isEmpty()) {
            Log::info('No invoices found for month:', ['month' => $formattedMonth, 'year' => $year]);
            return redirect()->route('dashboard')->with('info', 'No invoices found for the selected month.');
        }

        // Process each invoice with currency conversion (converting to USD)
        $invoices = collect();
        foreach ($baseInvoices as $invoice) {
            $revenue = (float) $invoice->amount;
            $expenses = (float) $invoice->expenses;
            $currency = $invoice->currency;
            
            Log::info("Processing month invoice {$invoice->id}:", [
                'original_amount' => $revenue,
                'original_expenses' => $expenses,
                'currency' => $currency
            ]);
            
            try {
                // If currency is not USD, convert it
                if ($currency !== 'USD') {
                    $convertedRevenue = $currencyService->convert($revenue, $currency, 'USD');
                    $convertedExpenses = $currencyService->convert($expenses, $currency, 'USD');
                    
                    Log::info("Month invoice {$invoice->id} conversion:", [
                        'converted_revenue' => $convertedRevenue,
                        'converted_expenses' => $convertedExpenses
                    ]);
                    
                    // Update invoice amounts with converted values
                    $invoice->amount = round($convertedRevenue['converted_amount'], 2);
                    $invoice->expenses = round($convertedExpenses['converted_amount'], 2);
                } else {
                    Log::info("Month invoice {$invoice->id} - no conversion needed (USD)");
                }
                // If already USD, no conversion needed
            } catch (\Exception $e) {
                Log::error("Currency conversion error for month invoice {$invoice->id}: " . $e->getMessage());
                // Keep original values if conversion fails
            }
            
            $invoices->push($invoice);
        }

        Log::info('Processed month invoices:', [
            'final_count' => $invoices->count()
        ]);

        Log::info('=== showInvoicesByMonth END ===');
        return view('dashboard.monthlyreports', compact('invoices', 'month', 'year'));
    }

    /**
     * Show service breakdown view
     *
     * @return \Illuminate\View\View
     */
    public function showServicesBreakdown()
    {
        Log::info('=== showServicesBreakdown START ===');
        Log::info('=== showServicesBreakdown END ===');
        return view('Dashboard.service-breakdown');
    }

    /**
     * Display the revenue analysis page
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function showAnalysis(Request $request)
    {
        Log::info('=== showAnalysis START ===');
        
        $selectedYear = $request->input('year', Carbon::now()->year);
        
        Log::info('Analysis parameters:', ['selected_year' => $selectedYear]);
        
        try {
            // Get available years from invoices or fallback to recent years
            if (!Schema::hasTable('invoices')) {
                Log::warning('Invoices table does not exist');
                $availableYears = range(Carbon::now()->year - 2, Carbon::now()->year);
            } else {
                $availableYears = Invoice::selectRaw('DISTINCT YEAR(date_issued) as year')
                    ->orderBy('year', 'desc')
                    ->pluck('year')
                    ->toArray();
                    
                Log::info('Available years from database:', ['years' => $availableYears]);
                    
                if (empty($availableYears)) {
                    Log::info('No years found in database, using fallback range');
                    $availableYears = range(Carbon::now()->year - 2, Carbon::now()->year);
                }
            }
            
        } catch (\Exception $e) {
            Log::error('Error getting available years:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $availableYears = range(Carbon::now()->year - 2, Carbon::now()->year);
        }
        
        Log::info('Final available years:', ['years' => $availableYears]);
        Log::info('=== showAnalysis END ===');
        
        return view('Dashboard.revenue', compact('selectedYear', 'availableYears'));
    }
    
    /**
     * Get client invoice status breakdown
     *
     * @param int $clientId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getClientInvoiceStatus($clientId)
    {
        Log::info('=== getClientInvoiceStatus START ===', ['client_id' => $clientId]);
        
        try {
            // Validate the client exists
            $client = Client::findOrFail($clientId);
            
            Log::info('Client found:', ['client_name' => $client->client_name]);
            
            // Get status counts for this client
            $statusCounts = Invoice::where('client_id', $clientId)
                ->select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get();
            
            Log::info('Status counts raw:', ['data' => $statusCounts->toArray()]);
            
            // Calculate total invoices for percentage
            $totalInvoices = $statusCounts->sum('count');
            
            Log::info('Total invoices for client:', ['total' => $totalInvoices]);
            
            // Format data for pie chart
            $chartData = $statusCounts->map(function($item) use ($totalInvoices) {
                $data = [
                    'name' => $item->status,
                    'value' => (int) $item->count,
                    'percentage' => $totalInvoices > 0 ? round(($item->count / $totalInvoices) * 100) : 0
                ];
                Log::info('Status processed:', $data);
                return $data;
            });
            
            Log::info('Final chart data:', ['data' => $chartData->toArray()]);
            
        } catch (\Exception $e) {
            Log::error('Error in getClientInvoiceStatus:', [
                'client_id' => $clientId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $chartData = collect([]);
        }
        
        Log::info('=== getClientInvoiceStatus END ===');
        return response()->json($chartData);
    }
    
    /**
     * Get all clients for dropdown menus
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getClients()
    {
        Log::info('=== getClients START ===');
        
        try {
            $clientsQuery = Client::select('id', 'client_name as name')
                ->whereHas('invoices') // Only clients with invoices
                ->orderBy('client_name');
            
            Log::info('Clients query SQL:', [
                'sql' => $clientsQuery->toSql(),
                'bindings' => $clientsQuery->getBindings()
            ]);
            
            $clients = $clientsQuery->get();
            
            Log::info('Clients result:', [
                'count' => $clients->count(),
                'sample_clients' => $clients->take(3)->toArray()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in getClients:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $clients = collect([]);
        }
        
        Log::info('=== getClients END ===');
        return response()->json($clients);
    }
    
    /**
     * Alias for getDashboardData
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function all(Request $request)
    {
        Log::info('=== all (alias) START ===');
        $result = $this->getDashboardData($request);
        Log::info('=== all (alias) END ===');
        return $result;
    }

    public function RevenueData(Request $request)
    {
        Log::info('=== RevenueData (alias) START ===');
        $result = $this->getRevenueData($request);
        Log::info('=== RevenueData (alias) END ===');
        return $result;
    }

    /**
     * Recent invoices endpoint for real-time updates
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function recent()
    {
        Log::info('=== recent START ===');
        $result = response()->json($this->getRecentInvoices());
        Log::info('=== recent END ===');
        return $result;
    }
}