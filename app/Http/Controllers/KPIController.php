<?php

namespace App\Http\Controllers;

use App\Models\KpiLog;
use App\Services\KPIService;
use Illuminate\Http\Request;

class KPIController extends Controller
{
    public function __construct(protected KPIService $kpiService)
    {
    }

    /**
     * Show all KPI logs.
     */
    public function index()
    {
        $logs = $this->kpiService->getAll();
        return view('admin.kpi.index', compact('logs'));
    }

    // In KPIController
    public function employeePoints(int $employeeId): View
    {
        $points = $this->kpiService->getEmployeePoints($employeeId);
        $logs = KpiLog::where('employee_id', $employeeId)->with('customer', 'sale')->latest()->get();
        return view('admin.kpi.employee', compact('points', 'logs'));
    }

}
