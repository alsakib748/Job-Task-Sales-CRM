<?php

namespace App\Http\Controllers;

use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use App\Models\Branch;
use App\Services\EmployeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function __construct(protected EmployeeService $employeeService)
    {
    }


    public function index()
    {
        $employees = $this->employeeService->getAll();
        return view('admin.employee.index', compact('employees'));
    }


    public function create()
    {
        $branches = Branch::where('status', 'active')->pluck('name', 'id');
        return view('admin.employee.create', compact('branches'));
    }


    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $this->employeeService->create($request->validated());

        return redirect()->route('employee.index')
            ->with('success', 'Employee created successfully.');
    }


    public function edit(int $id)
    {
        $employee = $this->employeeService->findById($id);
        $branches = Branch::where('status', 'active')->pluck('name', 'id');

        return view('admin.employee.edit', compact('employee', 'branches'));
    }


    public function update(UpdateEmployeeRequest $request, int $id): RedirectResponse
    {
        $this->employeeService->update($id, $request->validated());

        return redirect()->route('employee.index')
            ->with('success', 'Employee updated successfully.');
    }


    public function destroy(int $id): RedirectResponse
    {
        $this->employeeService->delete($id);

        return redirect()->route('employee.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
