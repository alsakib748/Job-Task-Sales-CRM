<?php

namespace App\Services;

use App\Models\BranchInventory;
use App\Models\Branch;
use App\Models\Product;
use Illuminate\Support\Collection;

class InventoryService
{
    public function __construct(protected BranchInventory $inventory)
    {
    }

    public function getAll(): Collection
    {
        return $this->inventory->with(['branch', 'product'])->get();
    }

    public function findById(int $id): BranchInventory
    {
        return $this->inventory->with(['branch', 'product'])->findOrFail($id);
    }

    public function create(array $data): BranchInventory
    {
        return $this->inventory->create([
            'branch_id' => $data['branch_id'],
            'product_id' => $data['product_id'],
            'quantity' => $data['quantity'],
            'minimum_stock' => $data['minimum_stock'] ?? 10,
        ]);
    }

    public function update(int $id, array $data): BranchInventory
    {
        $inventory = $this->findById($id);
        $inventory->update([
            'quantity' => $data['quantity'],
            'minimum_stock' => $data['minimum_stock'] ?? $inventory->minimum_stock,
        ]);
        return $inventory->fresh(['branch', 'product']);
    }

    public function delete(int $id): bool
    {
        return $this->findById($id)->delete();
    }

    public function getStock(int $branchId, int $productId): ?BranchInventory
    {
        return $this->inventory
            ->where('branch_id', $branchId)
            ->where('product_id', $productId)
            ->first();
    }

    public function adjustStock(int $branchId, int $productId, int $quantityChange, int $minimumStock = 10): BranchInventory
    {
        $inventory = $this->inventory->firstOrNew([
            'branch_id' => $branchId,
            'product_id' => $productId,
        ]);

        $inventory->quantity = max(0, ($inventory->quantity ?? 0) + $quantityChange);
        $inventory->minimum_stock = $minimumStock;
        $inventory->save();

        return $inventory;
    }

    public function lowStockAlerts(?int $branchId = null): Collection
    {
        return $this->inventory
            ->with(['product', 'branch'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->get();
    }

}
