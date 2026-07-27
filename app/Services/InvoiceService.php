<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Sale;

class InvoiceService
{
    public function __construct(protected Invoice $invoice)
    {
    }

    /**
     * Generate an invoice record for a sale.
     */
    public function generateInvoice(int $saleId, ?string $filePath = null): Invoice
    {
        $sale = Sale::findOrFail($saleId);

        return $this->invoice->create([
            'sale_id' => $sale->id,
            'invoice_no' => $sale->invoice_no,
            'file_path' => $filePath,
        ]);
    }

    /**
     * Mark invoice as emailed.
     */
    public function markAsEmailed(int $invoiceId): void
    {
        $invoice = $this->invoice->findOrFail($invoiceId);
        $invoice->update(['emailed_at' => now()]);
    }

    /**
     * Get invoice by sale ID.
     */
    public function getBySaleId(int $saleId): ?Invoice
    {
        return $this->invoice->where('sale_id', $saleId)->first();
    }

    // Add PDF generation logic later (e.g., using DomPDF)
}