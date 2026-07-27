<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerAssignment;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class CustomerService
{
    public function __construct(
        protected Customer $customer,
        protected CustomerAssignment $assignment
    ) {
    }

    public function getAll(): Collection
    {
        return $this->customer->orderBy('name')->get();
    }

    public function findById(int $id): Customer
    {
        return $this->customer->findOrFail($id);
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

    public function getAssignments(): Collection
    {
        return $this->assignment->with(['customer', 'employee.user'])->where('status', 'active')->get();
    }

}