<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerAssignment;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerService
{
    public function __construct(
        protected Customer $customer,
        protected CustomerAssignment $assignment
    ) {
    }

    public function create(array $data): Customer
    {
        return $this->customer->create($data);
    }

    public function update(int $id, array $data): Customer
    {
        $customer = $this->customer->findOrFail($id);
        $customer->update($data);
        return $customer->fresh();
    }

    public function delete(int $id): bool
    {
        return $this->customer->findOrFail($id)->delete();
    }

    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return $this->customer
            ->when(!empty($filters['status']), fn($q) => $q->where('status', $filters['status']))
            ->when(!empty($filters['search']), function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                    ->orWhere('phone', 'like', "%{$filters['search']}%");
            })
            ->latest()
            ->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Assign an employee to a customer.
     */
    public function assignEmployee(int $customerId, int $employeeId, int $assignedBy): CustomerAssignment
    {
        // Deactivate previous assignments
        $this->assignment->where('customer_id', $customerId)->update(['status' => 'inactive']);

        return $this->assignment->create([
            'customer_id' => $customerId,
            'employee_id' => $employeeId,
            'assigned_by' => $assignedBy,
            'assigned_at' => now(),
            'status' => 'active',
        ]);
    }
}
