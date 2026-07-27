<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Branch;
use App\Models\BranchInventory;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardService
{
    /**
     * Get all card counts.
     */
    public function getCounts(): array
    {
        return [
            'today_sales' => Sale::whereDate('sale_date', today())->count(),
            'today_revenue' => Sale::whereDate('sale_date', today())->sum('grand_total'),
            'products' => Product::count(),
            'customers' => Customer::count(),
            'employees' => Employee::count(),
            'branches' => Branch::count(),
            'lost_customers' => Customer::where('status', 'lost')->count(),
            'low_stock' => BranchInventory::whereColumn('quantity', '<=', 'minimum_stock')->count(),
        ];
    }

    /**
     * Daily sales count for the last 30 days (for chart).
     */
    public function getDailySalesCount(int $days = 30): array
    {
        $start = Carbon::now()->subDays($days)->startOfDay();
        $sales = Sale::where('sale_date', '>=', $start)
            ->groupBy('date')
            ->orderBy('date')
            ->select(DB::raw('DATE(sale_date) as date'), DB::raw('count(*) as count'))
            ->pluck('count', 'date');

        return $this->fillMissingDates($sales, $start, $days);
    }

    /**
     * Daily revenue sum for the last 30 days (for chart).
     */
    public function getDailyRevenue(int $days = 30): array
    {
        $start = Carbon::now()->subDays($days)->startOfDay();
        $revenues = Sale::where('sale_date', '>=', $start)
            ->groupBy('date')
            ->orderBy('date')
            ->select(DB::raw('DATE(sale_date) as date'), DB::raw('SUM(grand_total) as total'))
            ->pluck('total', 'date');

        return $this->fillMissingDates($revenues, $start, $days);
    }

    /**
     * KPI: total points per employee (top 10).
     */
    public function getTopKpiEmployees(): array
    {
        return DB::table('kpi_logs')
            ->join('employees', 'kpi_logs.employee_id', '=', 'employees.id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select('users.name', DB::raw('SUM(kpi_logs.points) as total_points'))
            ->groupBy('employees.id', 'users.name')
            ->orderByDesc('total_points')
            ->limit(10)
            ->get()
            ->toArray();
    }

    /**
     * Fill missing dates with 0 for continuous chart data.
     */
    private function fillMissingDates($data, $start, $days): array
    {
        $labels = [];
        $values = [];
        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i)->format('Y-m-d');
            $labels[] = $date;
            $values[] = $data[$date] ?? 0;
        }
        return ['labels' => $labels, 'values' => $values];
    }
}