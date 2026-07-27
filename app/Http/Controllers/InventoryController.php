<?php

namespace App\Http\Controllers;

use App\Http\Requests\Inventory\StoreInventoryRequest;
use App\Http\Requests\Inventory\UpdateInventoryRequest;
use App\Models\Branch;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function __construct(protected InventoryService $inventoryService)
    {
    }

    public function index()
    {
        $inventories = $this->inventoryService->getAll();
        return view('admin.inventory.index', compact('inventories'));
    }


    public function show(int $id)
    {
        $inventory = $this->inventoryService->findById($id);
        return view('admin.inventory.show', compact('inventory'));
    }


    public function create()
    {
        $branches = Branch::where('status', 'active')->pluck('name', 'id');
        $products = Product::where('status', 'active')->pluck('name', 'id');
        return view('admin.inventory.create', compact('branches', 'products'));
    }


    public function store(StoreInventoryRequest $request): RedirectResponse
    {
        $this->inventoryService->create($request->validated());

        return redirect()->route('inventory.index')
            ->with('success', 'Stock added successfully.');
    }


    public function edit(int $id)
    {
        $inventory = $this->inventoryService->findById($id);
        return view('admin.inventory.edit', compact('inventory'));
    }


    public function update(UpdateInventoryRequest $request, int $id): RedirectResponse
    {
        $this->inventoryService->update($id, $request->validated());

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->inventoryService->delete($id);

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory record deleted.');
    }
}