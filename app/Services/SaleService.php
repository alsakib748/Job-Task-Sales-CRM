<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\BranchInventory;
use Illuminate\Support\Facades\DB;

class SaleService
{
    public function __construct(
        protected Sale $sale,
        protected SaleItem $saleItem,
        protected InventoryService $inventoryService
    ) {
    }

    /**
     * Create a new sale with its items.
     */
    public function createSale(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            // Create the sale header
            $sale = $this->sale->create($data);

            // Insert sale items and update inventory
            foreach ($data['items'] as $item) {
                $saleItem = $sale->saleItems()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount' => $item['discount'] ?? 0,
                    'total' => $item['total'],
                ]);

                // Decrease stock
                $this->inventoryService->adjustStock(
                    $data['branch_id'],
                    $item['product_id'],
                    -$item['quantity']
                );
            }

            return $sale->load('saleItems.product');
        });
    }

    public function getSaleWithDetails(int $id): Sale
    {
        return $this->sale->with(['customer', 'employee', 'branch', 'saleItems.product', 'transaction', 'invoice'])->findOrFail($id);
    }

    public function listSales(array $filters = [])
    {
        return $this->sale
            ->with('customer', 'employee')
            ->when(!empty($filters['branch_id']), fn($q) => $q->where('branch_id', $filters['branch_id']))
            ->when(!empty($filters['date_from']), fn($q) => $q->whereDate('sale_date', '>=', $filters['date_from']))
            ->when(!empty($filters['date_to']), fn($q) => $q->whereDate('sale_date', '<=', $filters['date_to']))
            ->latest()
            ->paginate($filters['per_page'] ?? 15);
    }
}