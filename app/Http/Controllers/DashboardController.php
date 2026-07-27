<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $dashboardService)
    {
    }

    public function index()
    {
        $counts = $this->dashboardService->getCounts();
        $salesChart = $this->dashboardService->getDailySalesCount();
        $revenueChart = $this->dashboardService->getDailyRevenue();
        $kpiEmployees = $this->dashboardService->getTopKpiEmployees();

        return view('admin.index', compact('counts', 'salesChart', 'revenueChart', 'kpiEmployees'));
    }
}
