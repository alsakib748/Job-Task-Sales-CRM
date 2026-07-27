<?php

namespace App\Http\Controllers;

use App\Http\Requests\CRM\StoreAssignmentRequest;
use App\Models\Customer;
use App\Models\Employee;
use App\Services\CustomerService;
use App\Services\LostCustomerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CRMController extends Controller
{
    public function __construct(
        protected LostCustomerService $lostCustomerService,
        protected CustomerService $customerService
    ) {
    }

    // ---------- Lost Customers ----------

    public function lostCustomers()
    {
        $customers = $this->lostCustomerService->getLostCustomers();
        return view('admin.crm.lost_customers', compact('customers'));
    }

    /**
     * Mark selected customers as lost.
     */
    public function markLost(Request $request): RedirectResponse
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No customers selected.');
        }

        $this->lostCustomerService->markAsLost($ids);

        return redirect()->back()->with('success', count($ids) . ' customer(s) marked as lost.');
    }

    // ---------- Customer Assignments ----------

    public function assignments()
    {
        $assignments = $this->customerService->getAssignments();
        return view('admin.crm.assignments', compact('assignments'));
    }


    public function createAssignment()
    {
        // Customers that don't have an active assignment (or you can show all)
        $customers = Customer::whereDoesntHave('customerAssignment', function ($q) {
            $q->where('status', 'active');
        })->where('status', 'active')->pluck('name', 'id');

        $employees = Employee::with('user')->where('status', 'active')->get()
            ->pluck('user.name', 'id');

        return view('admin.crm.assign', compact('customers', 'employees'));
    }

    public function storeAssignment(StoreAssignmentRequest $request): RedirectResponse
    {
        $this->customerService->assignEmployee(
            $request->customer_id,
            $request->employee_id,
            auth()->id() ?? 1 // fallback if auth not set
        );

        return redirect()->route('crm.assignments')
            ->with('success', 'Customer assigned successfully.');
    }
}