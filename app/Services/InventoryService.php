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

    /**
     * Get current stock for a specific branch and product.
     */
    public function getStock(int $branchId, int $productId): ?BranchInventory
    {
        return $this->inventory
            ->where('branch_id', $branchId)
            ->where('product_id', $productId)
            ->first();
    }

    /**
     * Increase or decrease stock.
     */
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

    /**
     * List low stock items across all branches (optional: filter by branch).
     */
    public function lowStockAlerts(?int $branchId = null): Collection
    {
        return $this->inventory
            ->with(['product', 'branch'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->get();
    }

    // Additional methods: transferStock, getBranchInventoryList, etc.
}
