<?php

namespace App\Http\Controllers;

use App\Http\Requests\Customer\StoreCustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Services\CustomerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(protected CustomerService $customerService)
    {
    }

    public function index()
    {
        $customers = $this->customerService->getAll();
        return view('admin.customer.index', compact('customers'));
    }


    public function show(int $id)
    {
        $customer = $this->customerService->findById($id);
        return view('admin.customer.show', compact('customer'));
    }


    public function create()
    {
        return view('admin.customer.create');
    }


    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $this->customerService->create($request->validated());

        return redirect()->route('customer.index')
            ->with('success', 'Customer created successfully.');
    }


    public function edit(int $id)
    {
        $customer = $this->customerService->findById($id);
        return view('admin.customer.edit', compact('customer'));
    }


    public function update(UpdateCustomerRequest $request, int $id): RedirectResponse
    {
        $this->customerService->update($id, $request->validated());

        return redirect()->route('customer.index')
            ->with('success', 'Customer updated successfully.');
    }


    public function destroy(int $id): RedirectResponse
    {
        $this->customerService->delete($id);

        return redirect()->route('customer.index')
            ->with('success', 'Customer deleted successfully.');
    }
}
