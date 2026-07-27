<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EmployeeService
{
    public function __construct(
        protected Employee $employee,
        protected User $user
    ) {
    }

    /**
     * Create employee and linked user.
     */
    public function create(array $data): Employee
    {
        $user = $this->user->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return $this->employee->create([
            'user_id' => $user->id,
            'branch_id' => $data['branch_id'],
            'employee_code' => $data['employee_code'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'designation' => $data['designation'] ?? null,
            'joining_date' => $data['joining_date'] ?? null,
            'status' => $data['status'] ?? 'active',
        ]);
    }

    public function update(int $employeeId, array $data): Employee
    {
        $employee = $this->employee->findOrFail($employeeId);

        // Update user info
        $employee->user->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        if (!empty($data['password'])) {
            $employee->user->update(['password' => Hash::make($data['password'])]);
        }

        $employee->update($data);
        return $employee->fresh();
    }

    public function delete(int $id): bool
    {
        $employee = $this->employee->findOrFail($id);
        $employee->user->delete(); // cascade delete if set, else delete user explicitly
        return $employee->delete();
    }

    public function getAll(array $filters = [])
    {
        return $this->employee->with('user', 'branch')
            ->when(!empty($filters['branch_id']), fn($q) => $q->where('branch_id', $filters['branch_id']))
            ->paginate($filters['per_page'] ?? 15);
    }
}