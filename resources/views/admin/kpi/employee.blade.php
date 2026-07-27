@extends('admin.layouts.app')

@section('content')
    @php
        $inventoryRows = $inventories->map(function ($inventory) {
            return [
                'id' => $inventory->id,
                'branch' => $inventory->branch->name ?? '-',
                'product' => $inventory->product->name ?? '-',
                'product_code' => $inventory->product->product_code ?? '-',
                'quantity' => $inventory->quantity,
                'minimum_stock' => $inventory->minimum_stock,
                'is_low_stock' => $inventory->quantity <= $inventory->minimum_stock,
                'edit_url' => route('inventory.edit', $inventory->id),
                'show_url' => route('inventory.show', $inventory->id),
                'delete_url' => route('inventory.destroy', $inventory->id),
            ];
        })->values();
        $totalItems = $inventories->sum('quantity');
        $lowStockItems = $inventories->filter(fn($i) => $i->quantity <= $i->minimum_stock)->count();
        $totalProducts = $inventories->count();
    @endphp

    <main class="app-main" id="main" tabindex="-1">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Inventory List</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Inventory</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Stock</li>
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
                                <h3 class="card-title mb-1 me-1">Inventory Data Table</h3>
                                <div class="text-secondary small">
                                    Track stock levels across branches and products.
                                </div>
                            </div>
                            <div class="d-flex flex-column flex-lg-row flex-wrap gap-2">
                                <div class="input-group input-group-sm" style="width: min(22rem, 100%)">
                                    <span class="input-group-text">
                                        <i class="bi bi-search" aria-hidden="true"></i>
                                    </span>
                                    <input id="table-filter" type="search" class="form-control"
                                        placeholder="Search inventory by product or branch" aria-label="Search inventory">
                                </div>

                                <a href="{{ route('inventory.create') }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                    Add Stock
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Total Products</div>
                                    <div class="fs-4 fw-bold">{{ $totalProducts }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Total Items</div>
                                    <div class="fs-4 fw-bold">{{ $totalItems }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Low Stock</div>
                                    <div class="fs-4 fw-bold text-warning">{{ $lowStockItems }}</div>
                                </div>
                            </div>
                        </div>

                        <div id="inventory-table"></div>
                    </div>
                    <div class="card-footer text-secondary small">
                        Powered by
                        <a href="https://tabulator.info/" target="_blank" rel="noopener">Tabulator</a>
                        — organized inventory data with client-side sorting, filters, and pagination.
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const inventories = @json($inventoryRows);

            const stockBadge = (cell) => {
                const isLow = cell.getRow().getData().is_low_stock;
                if (isLow) {
                    return `<span class="badge text-bg-warning">Low Stock</span>`;
                }
                return `<span class="badge text-bg-success">In Stock</span>`;
            };

            const quantityFormatter = (cell) => {
                const value = cell.getValue();
                const isLow = cell.getRow().getData().is_low_stock;
                return isLow ? `<span class="text-warning fw-semibold">${value}</span>` : value;
            };

            const actionButtons = (cell) => {
                const inventory = cell.getRow().getData();
                return `
                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            <a href="${inventory.show_url}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-eye me-1" aria-hidden="true"></i>
                                View
                            </a>
                            <a href="${inventory.edit_url}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit me-1" aria-hidden="true"></i>
                                Edit
                            </a>
                            <form action="${inventory.delete_url}" method="POST" class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this inventory record?')">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash me-1" aria-hidden="true"></i>
                                    Delete
                                </button>
                            </form>
                        </div>
                    `;
            };

            const table = new Tabulator('#inventory-table', {
                data: inventories,
                layout: 'fitColumns',
                responsiveLayout: 'collapse',
                placeholder: 'No inventory records found',
                pagination: true,
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50, 100],
                movableColumns: true,
                columns: [
                    { title: 'Branch', field: 'branch', minWidth: 150, headerSort: true },
                    { title: 'Product Code', field: 'product_code', width: 130, headerSort: true },
                    { title: 'Product', field: 'product', minWidth: 180, headerSort: true },
                    { title: 'Quantity', field: 'quantity', width: 100, headerSort: true, hozAlign: 'center', formatter: quantityFormatter },
                    { title: 'Min Stock', field: 'minimum_stock', width: 100, headerSort: true, hozAlign: 'center' },
                    {
                        title: 'Status',
                        formatter: stockBadge,
                        width: 120,
                        hozAlign: 'center',
                        headerSort: false,
                    },
                    {
                        title: 'Actions',
                        formatter: actionButtons,
                        width: 260,
                        minWidth: 260,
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
                            { field: 'branch', type: 'like', value },
                            { field: 'product', type: 'like', value },
                            { field: 'product_code', type: 'like', value },
                        ],
                    ]);
                });
            }
        });
    </script>

@endsection