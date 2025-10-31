<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

// Import models - sesuaikan dengan nama model Anda yang ada
use App\Models\Outlet;
use App\Models\Package;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $data = [];

        // Data berdasarkan role
        switch ($user->role) {
            case 'admin':
                $data = $this->getAdminData();
                break;
            case 'kasir':
                $data = $this->getKasirData();
                break;
            case 'owner':
                $data = $this->getOwnerData();
                break;
            default:
                $data = $this->getDefaultData();
                break;
        }

        return view('dashboard', compact('data'));
    }

    private function getAdminData()
    {
        // Menggunakan try-catch untuk handle jika tabel belum ada
        try {
            return [
                'outlets' => [
                    'count' => Outlet::count(),
                    'active' => Outlet::count(), // Karena tidak ada field status di model Anda
                    'new_this_month' => Outlet::whereMonth('created_at', Carbon::now()->month)->count()
                ],
                'packages' => [
                    'count' => $this->safeCount('App\Models\Package'),
                    'active' => $this->safeCount('App\Models\Package'),
                ],
                'customers' => [
                    'count' => $this->safeCount('App\Models\Customer'),
                    'active' => $this->safeCount('App\Models\Customer'),
                    'new_this_week' => $this->safeCountByDateRange('App\Models\Customer', 'week'),
                    'new_this_month' => $this->safeCountByDateRange('App\Models\Customer', 'month')
                ],
                'transactions' => [
                    'count' => $this->safeCount('App\Models\Transaction'),
                    'today' => $this->safeCountByDateRange('App\Models\Transaction', 'today'),
                    'this_month' => $this->safeCountByDateRange('App\Models\Transaction', 'month'),
                    'pending' => $this->safeCountByStatus('App\Models\Transaction', 'pending'),
                    'completed' => $this->safeCountByStatus('App\Models\Transaction', 'completed'),
                    'total_revenue' => $this->safeSumByStatus('App\Models\Transaction', 'completed', 'total_price'),
                    'revenue_today' => $this->safeRevenueByDate('App\Models\Transaction', 'today'),
                    'revenue_this_month' => $this->safeRevenueByDate('App\Models\Transaction', 'month')
                ]
            ];
        } catch (\Exception $e) {
            return $this->getDefaultData();
        }
    }

    private function getKasirData()
    {
        try {
            return [
                'customers' => [
                    'count' => $this->safeCount('App\Models\Customer'),
                    'new_today' => $this->safeCountByDateRange('App\Models\Customer', 'today'),
                    'new_this_week' => $this->safeCountByDateRange('App\Models\Customer', 'week'),
                    'active' => $this->safeCount('App\Models\Customer')
                ],
                'transactions' => [
                    'today' => $this->safeCountByDateRange('App\Models\Transaction', 'today'),
                    'pending' => $this->safeCountByStatus('App\Models\Transaction', 'pending'),
                    'in_progress' => $this->safeCountByStatus('App\Models\Transaction', 'in_progress'),
                    'ready' => $this->safeCountByStatus('App\Models\Transaction', 'ready'),
                    'my_transactions_today' => $this->safeMyTransactionsToday(),
                    'revenue_today' => $this->safeRevenueByDate('App\Models\Transaction', 'today')
                ],
                'reports' => [
                    'daily_revenue' => $this->safeRevenueByDate('App\Models\Transaction', 'today'),
                    'weekly_revenue' => $this->safeRevenueByDate('App\Models\Transaction', 'week'),
                    'monthly_revenue' => $this->safeRevenueByDate('App\Models\Transaction', 'month'),
                    'transactions_handled' => $this->safeMyTransactionsToday()
                ]
            ];
        } catch (\Exception $e) {
            return $this->getDefaultData();
        }
    }

    private function getOwnerData()
    {
        try {
            $currentMonth = Carbon::now()->month;
            $currentYear = Carbon::now()->year;

            return [
                'reports' => [
                    'total_revenue' => $this->safeSumByStatus('App\Models\Transaction', 'completed', 'total_price'),
                    'monthly_revenue' => $this->safeRevenueByDate('App\Models\Transaction', 'month'),
                    'previous_month_revenue' => $this->safeRevenueByDate('App\Models\Transaction', 'previous_month'),
                    'total_transactions' => $this->safeCount('App\Models\Transaction'),
                    'total_customers' => $this->safeCount('App\Models\Customer'),
                    'active_outlets' => $this->safeCount('App\Models\Outlet'),
                    'growth_rate' => $this->calculateGrowthRate(),
                    'monthly_transactions' => $this->safeCountByDateRange('App\Models\Transaction', 'month'),
                    'avg_transaction_value' => $this->getAverageTransactionValue(),
                ]
            ];
        } catch (\Exception $e) {
            return $this->getDefaultData();
        }
    }

    // Helper methods untuk safe database queries
    private function safeCount($model)
    {
        try {
            if (class_exists($model)) {
                return $model::count();
            }
            return 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function safeCountByDateRange($model, $range)
    {
        try {
            if (!class_exists($model)) return 0;

            $query = $model::query();

            switch ($range) {
                case 'today':
                    return $query->whereDate('created_at', Carbon::today())->count();
                case 'week':
                    return $query->whereBetween('created_at', [
                        Carbon::now()->startOfWeek(),
                        Carbon::now()->endOfWeek()
                    ])->count();
                case 'month':
                    return $query->whereMonth('created_at', Carbon::now()->month)
                                 ->whereYear('created_at', Carbon::now()->year)
                                 ->count();
                default:
                    return 0;
            }
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function safeCountByStatus($model, $status)
    {
        try {
            if (!class_exists($model)) return 0;
            
            return $model::where('status', $status)->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function safeSumByStatus($model, $status, $column)
    {
        try {
            if (!class_exists($model)) return 0;
            
            return $model::where('status', $status)->sum($column) ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function safeRevenueByDate($model, $range)
    {
        try {
            if (!class_exists($model)) return 0;

            $query = $model::where('status', 'completed');

            switch ($range) {
                case 'today':
                    return $query->whereDate('created_at', Carbon::today())->sum('total_price') ?? 0;
                case 'week':
                    return $query->whereBetween('created_at', [
                        Carbon::now()->startOfWeek(),
                        Carbon::now()->endOfWeek()
                    ])->sum('total_price') ?? 0;
                case 'month':
                    return $query->whereMonth('created_at', Carbon::now()->month)
                                 ->whereYear('created_at', Carbon::now()->year)
                                 ->sum('total_price') ?? 0;
                case 'previous_month':
                    return $query->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                 ->whereYear('created_at', Carbon::now()->year)
                                 ->sum('total_price') ?? 0;
                default:
                    return 0;
            }
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function safeMyTransactionsToday()
    {
        try {
            if (!class_exists('App\Models\Transaction')) return 0;

            // Cek jika ada field created_by di tabel transactions
            return Transaction::where('created_by', Auth::id())
                              ->whereDate('created_at', Carbon::today())
                              ->count();
        } catch (\Exception $e) {
            // Jika tidak ada field created_by, return transaksi hari ini saja
            return $this->safeCountByDateRange('App\Models\Transaction', 'today');
        }
    }

    private function calculateGrowthRate()
    {
        try {
            $currentMonth = $this->safeRevenueByDate('App\Models\Transaction', 'month');
            $previousMonth = $this->safeRevenueByDate('App\Models\Transaction', 'previous_month');

            if ($previousMonth == 0) return 0;
            
            return round((($currentMonth - $previousMonth) / $previousMonth) * 100, 1);
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getAverageTransactionValue()
    {
        try {
            if (!class_exists('App\Models\Transaction')) return 0;
            
            return Transaction::where('status', 'completed')->avg('total_price') ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getDefaultData()
    {
        // Data default jika tabel belum ada atau ada error
        return [
            'outlets' => ['count' => 0, 'active' => 0, 'new_this_month' => 0],
            'packages' => ['count' => 0, 'active' => 0],
            'customers' => ['count' => 0, 'active' => 0, 'new_this_week' => 0, 'new_this_month' => 0],
            'transactions' => [
                'count' => 0, 'today' => 0, 'pending' => 0, 'completed' => 0,
                'total_revenue' => 0, 'revenue_today' => 0, 'revenue_this_month' => 0
            ],
            'reports' => [
                'total_revenue' => 0, 'monthly_revenue' => 0, 'growth_rate' => 0,
                'total_customers' => 0, 'avg_transaction_value' => 0
            ]
        ];
    }
}