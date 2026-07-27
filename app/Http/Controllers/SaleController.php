<?php

namespace App\Http\Controllers;

use App\Http\Requests\Sale\StoreSaleRequest;
use App\Models\Branch;
use App\Models\BranchInventory;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Product;
use App\Services\SaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function __construct(protected SaleService $saleService)
    {
    }


    public function index()
    {
        $sales = $this->saleService->getAll();
        return view('admin.sale.index', compact('sales'));
    }

    /**
     * Show sale creation form.
     */
    public function create()
    {
        $customers = Customer::where('status', 'active')->pluck('name', 'id');
        $employees = Employee::with('user')->where('status', 'active')->get()->pluck('user.name', 'id');
        $branches = Branch::where('status', 'active')->pluck('name', 'id');
        $products = Product::where('status', 'active')->select('id', 'name', 'sku', 'price')->get();

        // If employees collection is empty, try alternative
        if ($employees->isEmpty()) {
            $employees = Employee::where('status', 'active')->pluck('name', 'id');
        }

        return view('admin.sale.create', compact('customers', 'employees', 'branches', 'products'));
    }

    /**
     * Store the sale.
     */
    public function store(StoreSaleRequest $request): \Illuminate\Http\Response|\Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
    {
        try {
            $data = $request->validated();

            // Decode items JSON string to array
            if (isset($data['items']) && is_string($data['items'])) {
                $data['items'] = json_decode($data['items'], true);
            }

            $sale = $this->saleService->createSale($data);

            // Check if AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sale completed successfully.',
                    'redirect' => route('sale.show', $sale->id),
                    'sale_id' => $sale->id
                ]);
            }

            return redirect()->route('sale.show', $sale->id)
                ->with('success', 'Sale completed successfully.');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 422);
            }
            return redirect()->back()->withInput()
                ->with('error', $e->getMessage());
        }
    }


    public function show(int $id)
    {
        $sale = $this->saleService->findById($id);
        return view('admin.sale.show', compact('sale'));
    }

    public function edit(int $id)
    {
        $sale = $this->saleService->findById($id);
        return view('admin.sale.edit', compact('sale'));
    }

    /**
     * Update the sale.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'payment_status' => ['required', 'in:pending,paid,partial'],
            'payment_method' => ['nullable', 'in:cash,card,bkash,nagad,rocket'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->saleService->updateSale($id, $request->only([
                'payment_status',
                'payment_method',
                'notes'
            ]));
            return redirect()->route('sale.show', $id)
                ->with('success', 'Sale updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Delete a sale (with inventory restoration).
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->saleService->deleteSale($id);
            return redirect()->route('sale.index')
                ->with('success', 'Sale deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }


    public function checkStock(Request $request): \Illuminate\Http\JsonResponse
    {
        $branchId = $request->branch_id;
        $productId = $request->product_id;
        $inventory = BranchInventory::where('branch_id', $branchId)
            ->where('product_id', $productId)
            ->first();

        return response()->json([
            'available' => $inventory ? $inventory->quantity : 0,
        ]);
    }
}
