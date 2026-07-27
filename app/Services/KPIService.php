<?php

namespace App\Services;

use App\Models\KpiLog;

class KPIService
{
    public function __construct(protected KpiLog $kpiLog)
    {
    }

    public function logSaleKpi(int $employeeId, int $customerId, int $saleId, int $points, string $remarks = null): KpiLog
    {
        return $this->kpiLog->create([
            'employee_id' => $employeeId,
            'customer_id' => $customerId,
            'sale_id' => $saleId,
            'points' => $points,
            'remarks' => $remarks,
        ]);
    }

    public function getEmployeePoints(int $employeeId, ?string $from = null, ?string $to = null): int
    {
        return $this->kpiLog
            ->where('employee_id', $employeeId)
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->sum('points');
    }

    /**
     * Get all KPI logs for listing.
     */
    public function getAll()
    {
        return $this->kpiLog->with(['employee.user', 'customer', 'sale'])->latest()->get();
    }
}
