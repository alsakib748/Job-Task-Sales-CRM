@extends('admin.layouts.app')

@section('content')
    @php
        $saleRows = $sales->map(function ($sale) {
            return [
                'id' => $sale->id,
                'invoice_no' => $sale->invoice_no,
                'customer' => $sale->customer->name ?? '-',
                'employee' => $sale->employee->user->name ?? '-',
                'branch' => $sale->branch->name ?? '-',
                'grand_total' => number_format($sale->grand_total, 2),
                'payment_status' => $sale->payment_status,
                'payment_method' => $sale->payment_method ?? '-',
                'sale_date' => $sale->sale_date,
                'show_url' => route('sale.show', $sale->id),
                'edit_url' => route('sale.edit', $sale->id),
            ];
        })->values();
        $totalSales = $sales->count();
        $totalRevenue = $sales->sum('grand_total');
        $paidSales = $sales->where('payment_status', 'paid')->count();
        $pendingSales = $sales->where('payment_status', 'pending')->count();
    @endphp

    <main class="app-main" id="main" tabindex="-1">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Sales List</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Sales</a></li>
                            <li class="breadcrumb-item active" aria-current="page">All Sales</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-center">
                            <div>
                                <h3 class="card-title mb-1 me-1">Sales Data Table</h3>
                                <div class="text-secondary small">
                                    Track and manage all sales transactions.
                                </div>
                            </div>
                            <div class="d-flex flex-column flex-lg-row flex-wrap gap-2">
                                <div class="input-group input-group-sm" style="width: min(22rem, 100%)">
                                    <span class="input-group-text">
                                        <i class="bi bi-search" aria-hidden="true"></i>
                                    </span>
                                    <input id="table-filter" type="search" class="form-control"
                                        placeholder="Search sales by invoice or customer" aria-label="Search sales">
                                </div>

                                <a href="{{ route('sale.create') }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                    New Sale
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Total Sales</div>
                                    <div class="fs-4 fw-bold">{{ $totalSales }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Total Revenue</div>
                                    <div class="fs-4 fw-bold text-success">{{ number_format($totalRevenue, 2) }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Paid</div>
                                    <div class="fs-4 fw-bold text-success">{{ $paidSales }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Pending</div>
                                    <div class="fs-4 fw-bold text-warning">{{ $pendingSales }}</div>
                                </div>
                            </div>
                        </div>

                        <div id="sales-table"></div>
                    </div>
                    <div class="card-footer text-secondary small">
                        Powered by
                        <a href="https://tabulator.info/" target="_blank" rel="noopener">Tabulator</a>
                        — organized sales data with client-side sorting, filters, and pagination.
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sales = @json($saleRows);

            const paymentStatusBadge = (cell) => {
                const value = cell.getValue();
                const tone = value === 'paid' ? 'success' : (value === 'pending' ? 'warning' : 'info');
                return `<span class="badge text-bg-${tone}">${value.charAt(0).toUpperCase() + value.slice(1)}</span>`;
            };

            const actionButtons = (cell) => {
                const sale = cell.getRow().getData();
                return `
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="${sale.show_url}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-eye me-1" aria-hidden="true"></i>
                            View
                        </a>
                        <a href="${sale.edit_url}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit me-1" aria-hidden="true"></i>
                            Edit
                        </a>
                    </div>
                `;
            };

            const table = new Tabulator('#sales-table', {
                data: sales,
                layout: 'fitColumns',
                responsiveLayout: 'collapse',
                placeholder: 'No sales found',
                pagination: true,
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50, 100],
                movableColumns: true,
                columns: [
                    { title: 'Invoice', field: 'invoice_no', width: 160, headerSort: true },
                    { title: 'Date', field: 'sale_date', width: 120, headerSort: true },
                    { title: 'Customer', field: 'customer', minWidth: 150, headerSort: true },
                    { title: 'Employee', field: 'employee', minWidth: 140, headerSort: true },
                    { title: 'Branch', field: 'branch', minWidth: 130, headerSort: true },
                    { title: 'Total', field: 'grand_total', width: 120, headerSort: true, hozAlign: 'right' },
                    {
                        title: 'Payment Status',
                        field: 'payment_status',
                        width: 130,
                        hozAlign: 'center',
                        formatter: paymentStatusBadge,
                    },
                    { title: 'Method', field: 'payment_method', width: 100, headerSort: true },
                    {
                        title: 'Actions',
                        formatter: actionButtons,
                        width: 120,
                        minWidth: 120,
                        responsive: 0,
                        cssClass: 'text-nowrap',
                        hozAlign: 'center',
                        vertAlign: 'middle',
                        headerSort: false,
                    },
                ],
            });

            const tableFilter = document.getElementById('table-filter');
            if (tableFilter) {
                tableFilter.addEventListener('input', (e) => {
                    const value = e.target.value.trim();

                    if (!value) {
                        table.clearFilter();
                        return;
                    }

                    table.setFilter([
                        [
                            { field: 'invoice_no', type: 'like', value },
                            { field: 'customer', type: 'like', value },
                            { field: 'employee', type: 'like', value },
                        ],
                    ]);
                });
            }
        });
    </script>

@endsection
