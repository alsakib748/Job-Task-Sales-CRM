<?php

namespace App\Services;

use App\Models\BranchInventory;
use App\Models\Customer;
use App\Models\CustomerAssignment;
use App\Models\Invoice;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class SaleService
{
    public function __construct(
        protected Sale $sale,
        protected SaleItem $saleItem,
        protected Transaction $transaction,
        protected Invoice $invoice,
        protected InventoryService $inventoryService,
        protected KPIService $kpiService
    ) {
    }

    // public function createSale(array $data): Sale
    // {
    //     return DB::transaction(function () use ($data) {
    //         // 1. Create Sale Header
    //         $sale = $this->sale->create([
    //             'invoice_no' => $data['invoice_no'],
    //             'customer_id' => $data['customer_id'],
    //             'employee_id' => $data['employee_id'],
    //             'branch_id' => $data['branch_id'],
    //             'subtotal' => $data['subtotal'],
    //             'discount' => $data['discount'] ?? 0,
    //             'tax' => $data['tax'] ?? 0,
    //             'grand_total' => $data['grand_total'],
    //             'payment_status' => $data['payment_status'],
    //             'payment_method' => $data['payment_method'],
    //             'sale_date' => $data['sale_date'] ?? now()->toDateString(),
    //         ]);

    //         $totalQuantity = 0;

    //         // 2. Insert Sale Items & Reduce Inventory
    //         foreach ($data['items'] as $item) {
    //             // Validate stock (extra safety)
    //             $inventory = BranchInventory::where('branch_id', $data['branch_id'])
    //                 ->where('product_id', $item['product_id'])
    //                 ->first();

    //             if (!$inventory || $inventory->quantity < $item['quantity']) {
    //                 throw new \Exception("Insufficient stock for product ID {$item['product_id']}");
    //             }

    //             // Create Sale Item
    //             $saleItem = $sale->saleItems()->create([
    //                 'product_id' => $item['product_id'],
    //                 'quantity' => $item['quantity'],
    //                 'unit_price' => $item['unit_price'],
    //                 'discount' => $item['discount'] ?? 0,
    //                 'total' => $item['total'],
    //             ]);

    //             // Reduce inventory
    //             $this->inventoryService->adjustStock(
    //                 $data['branch_id'],
    //                 $item['product_id'],
    //                 -$item['quantity']
    //             );

    //             $totalQuantity += $item['quantity'];
    //         }

    //         // 3. Create Transaction
    //         if ($data['payment_status'] === 'paid' || $data['payment_status'] === 'partial') {
    //             $this->transaction->create([
    //                 'sale_id' => $sale->id,
    //                 'transaction_no' => $data['transaction_no'] ?? 'TXN-' . strtoupper(uniqid()),
    //                 'payment_method' => $data['payment_method'],
    //                 'amount' => $data['grand_total'], // or partial amount
    //                 'status' => $data['payment_status'] === 'paid' ? 'completed' : 'pending',
    //                 'paid_at' => $data['payment_status'] === 'paid' ? now() : null,
    //             ]);
    //         }

    //         // 4. Generate Invoice
    //         $this->invoice->create([
    //             'sale_id' => $sale->id,
    //             'invoice_no' => $sale->invoice_no,
    //             'file_path' => null, // PDF generation can be added later
    //         ]);

    //         // 5. Update Customer purchase stats
    //         $customer = Customer::find($data['customer_id']);
    //         $customer->increment('purchase_count');
    //         $customer->update(['last_purchase_at' => now()]);

    //         // 6. Log KPI (optional – can be fired as event)
    //         // ...

    //         return $sale->load('saleItems.product', 'customer', 'employee', 'branch', 'transaction', 'invoice');
    //     });
    // }

    public function createSale(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            // 1. Create Sale Header
            $sale = $this->sale->create([
                'invoice_no' => $data['invoice_no'],
                'customer_id' => $data['customer_id'],
                'employee_id' => $data['employee_id'],
                'branch_id' => $data['branch_id'],
                'subtotal' => $data['subtotal'],
                'discount' => $data['discount'] ?? 0,
                'tax' => $data['tax'] ?? 0,
                'grand_total' => $data['grand_total'],
                'payment_status' => $data['payment_status'],
                'payment_method' => $data['payment_method'] ?? null,
                'sale_date' => $data['sale_date'] ?? now()->toDateString(),
            ]);

            // 2. Create Sale Items & Reduce Inventory
            foreach ($data['items'] as $item) {
                $inventory = BranchInventory::where('branch_id', $data['branch_id'])
                    ->where('product_id', $item['product_id'])
                    ->first();

                if (!$inventory || $inventory->quantity < $item['quantity']) {
                    throw new \Exception("Insufficient stock for product ID {$item['product_id']}");
                }

                $sale->saleItems()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount' => $item['discount'] ?? 0,
                    'total' => $item['total'],
                ]);

                $this->inventoryService->adjustStock(
                    $data['branch_id'],
                    $item['product_id'],
                    -$item['quantity']
                );
            }

            // 3. Create Transaction (if paid/partial)
            if (in_array($data['payment_status'], ['paid', 'partial'])) {
                $this->transaction->create([
                    'sale_id' => $sale->id,
                    'transaction_no' => $data['transaction_no'] ?? 'TXN-' . strtoupper(uniqid()),
                    'payment_method' => $data['payment_method'],
                    'amount' => $data['grand_total'],
                    'status' => $data['payment_status'] === 'paid' ? 'completed' : 'pending',
                    'paid_at' => $data['payment_status'] === 'paid' ? now() : null,
                ]);
            }

            // 4. Generate Invoice
            $this->invoice->create([
                'sale_id' => $sale->id,
                'invoice_no' => $sale->invoice_no,
                'file_path' => null,
            ]);

            // 5. Update Customer
            $customer = Customer::find($data['customer_id']);
            $customer->increment('purchase_count');
            $customer->update(['last_purchase_at' => now()]);

            // 6. KPI Logic – Lost customer revived by assigned employee
            if ($customer->status === 'lost') {
                $activeAssignment = CustomerAssignment::where('customer_id', $customer->id)
                    ->where('status', 'active')
                    ->first();

                if ($activeAssignment) {
                    $this->kpiService->logSaleKpi(
                        $activeAssignment->employee_id,
                        $customer->id,
                        $sale->id,
                        points: 1,
                        remarks: "Lost customer revived by sale #{$sale->invoice_no}"
                    );

                    // Reactivate the customer
                    $customer->update(['status' => 'active']);
                }
            }

            return $sale->load('saleItems.product', 'customer', 'employee', 'branch', 'transaction', 'invoice');
        });
    }

    public function getAll()
    {
        return $this->sale->with(['customer', 'employee', 'branch'])->latest()->get();
    }


    public function findById(int $id): Sale
    {
        return $this->sale->with([
            'customer',
            'employee',
            'branch',
            'saleItems.product',
            'transaction',
            'invoice'
        ])->findOrFail($id);
    }

    public function updateSale(int $id, array $data): Sale
    {
        $sale = $this->findById($id);

        $sale->update([
            'payment_status' => $data['payment_status'],
            'payment_method' => $data['payment_method'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        // Update transaction if exists
        if ($sale->transaction) {
            $sale->transaction->update([
                'status' => $data['payment_status'] === 'paid' ? 'completed' : ($data['payment_status'] === 'partial' ? 'pending' : 'pending'),
                'payment_method' => $data['payment_method'] ?? $sale->transaction->payment_method,
                'paid_at' => $data['payment_status'] === 'paid' ? now() : null,
            ]);
        }

        return $sale->fresh();
    }

    public function deleteSale(int $id): void
    {
        $sale = $this->findById($id);

        DB::transaction(function () use ($sale) {
            // Restore inventory for each sale item
            foreach ($sale->saleItems as $item) {
                $this->inventoryService->adjustStock(
                    $sale->branch_id,
                    $item->product_id,
                    $item->quantity // Add back the quantity
                );
            }

            // Delete related records
            $sale->transaction?->delete();
            $sale->invoice?->delete();
            $sale->saleItems()->delete();

            // Update customer purchase stats
            if ($sale->customer) {
                $sale->customer->decrement('purchase_count');
            }

            // Delete the sale
            $sale->delete();
        });
    }
}