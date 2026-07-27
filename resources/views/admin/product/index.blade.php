@extends('admin.layouts.app')

@section('content')
    @php
        $productRows = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'sku' => $product->sku,
                'name' => $product->name,
                'price' => (float) $product->price,
                'status' => $product->status,
                'edit_url' => route('product.edit', $product->id),
                'delete_url' => route('product.destroy', $product->id),
            ];
        })->values();
        $activeProducts = $products->where('status', 'active')->count();
        $inactiveProducts = $products->count() - $activeProducts;
    @endphp

    <main class="app-main" id="main" tabindex="-1">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Products</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Inventory</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Products</li>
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
                                <h3 class="card-title mb-1 me-1">Product Data Table</h3>
                                {{-- <div class="text-secondary small">
                                    Keep inventory data organized, searchable, and easy to act on.
                                </div> --}}
                            </div>
                            <div class="d-flex flex-column flex-lg-row flex-wrap gap-2">

                                <div class="input-group input-group-sm" style="width: min(22rem, 100%)">
                                    <span class="input-group-text">
                                        <i class="bi bi-search" aria-hidden="true"></i>
                                    </span>
                                    <input id="table-filter" type="search" class="form-control"
                                        placeholder="Search products by SKU or name" aria-label="Search products">
                                </div>

                                <a href="{{ route('product.create') }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                    Add Product
                                </a>

                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Total Products</div>
                                    <div class="fs-4 fw-bold">{{ $products->count() }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Active</div>
                                    <div class="fs-4 fw-bold text-success">{{ $activeProducts }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Inactive</div>
                                    <div class="fs-4 fw-bold text-secondary">{{ $inactiveProducts }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
                                Export CSV
                            </button>
                            <button id="export-json" type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-filetype-json me-1" aria-hidden="true"></i>
                                Export JSON
                            </button>
                            <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-printer me-1" aria-hidden="true"></i>
                                Print
                            </button>
                        </div>

                        <div id="products-table"></div>
                    </div>
                    <div class="card-footer text-secondary small">
                        Powered by
                        <a href="https://tabulator.info/" target="_blank" rel="noopener">Tabulator</a>
                        — organized product data with client-side sorting, filters, and exports.
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const products = @json($productRows);

            const statusBadge = (cell) => {
                const value = cell.getValue();
                const tone = value === 'active' ? 'success' : 'secondary';
                return `<span class="badge text-bg-${tone}">${value.charAt(0).toUpperCase() + value.slice(1)}</span>`;
            };

            const actionButtons = (cell) => {
                const product = cell.getRow().getData();

                return `
                                                                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                                                                    <a href="${product.edit_url}" class="btn btn-sm btn-warning text-dark">
                                                                                        <i class="fas fa-edit" aria-hidden="true"></i> Edit
                                                                                    </a>
                                                                                    <form action="${product.delete_url}" method="POST" class="d-inline"
                                                                                        onsubmit="return confirm('Are you sure you want to delete this product?')">
                                                                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                                                        <input type="hidden" name="_method" value="DELETE">
                                                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                                                            <i class="fas fa-trash" aria-hidden="true"></i> Delete
                                                                                        </button>
                                                                                    </form>
                                                                                </div>
                                                                            `;
            };

            const table = new Tabulator('#products-table', {
                data: products,
                layout: 'fitColumns',
                responsiveLayout: 'collapse',
                placeholder: 'No products found',
                pagination: true,
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50, 100],
                movableColumns: true,
                columns: [
                    { title: 'SKU', field: 'sku', width: 130, headerSort: true },
                    { title: 'Name', field: 'name', minWidth: 220, headerSort: true },
                    {
                        title: 'Price',
                        field: 'price',
                        width: 150,
                        sorter: 'number',
                        hozAlign: 'right',
                        formatter: (cell) => `৳ ${Number(cell.getValue()).toLocaleString('en-BD', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2,
                        })}`,
                    },
                    {
                        title: 'Status',
                        field: 'status',
                        width: 140,
                        hozAlign: 'center',
                        formatter: statusBadge,
                    },
                    {
                        title: 'Actions',
                        formatter: actionButtons,
                        width: 160,
                        hozAlign: 'center',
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
                            { field: 'sku', type: 'like', value },
                            { field: 'name', type: 'like', value },
                        ],
                    ]);
                });
            }

            document.getElementById('export-csv')?.addEventListener('click', () => {
                table.download('csv', 'products.csv');
            });

            document.getElementById('export-json')?.addEventListener('click', () => {
                table.download('json', 'products.json');
            });

            document.getElementById('print-table')?.addEventListener('click', () => {
                table.print(false, true);
            });
        });
    </script>

@endsection