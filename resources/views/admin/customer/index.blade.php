@extends('admin.layouts.app')

@section('content')
    @php
        $customerRows = $customers->map(function ($customer) {
            return [
                'id' => $customer->id,
                'customer_code' => $customer->customer_code,
                'name' => $customer->name,
                'email' => $customer->email ?? '-',
                'phone' => $customer->phone ?? '-',
                'address' => $customer->address ?? '-',
                'birth_date' => optional($customer->birth_date)->format('Y-m-d') ?? '-',
                'purchase_count' => $customer->purchase_count ?? 0,
                'last_purchase_at' => optional($customer->last_purchase_at)->format('Y-m-d H:i') ?? '-',
                'status' => $customer->status,
                'edit_url' => route('customer.edit', $customer->id),
                'show_url' => route('customer.show', $customer->id),
                'delete_url' => route('customer.destroy', $customer->id),
            ];
        })->values();
        $activeCustomers = $customers->where('status', 'active')->count();
        $inactiveCustomers = $customers->where('status', 'inactive')->count();
        $lostCustomers = $customers->where('status', 'lost')->count();
    @endphp

    <main class="app-main" id="main" tabindex="-1">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Customer List</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">CRM</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Customers</li>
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
                                <h3 class="card-title mb-1 me-1">Customer Data Table</h3>
                                <div class="text-secondary small">
                                    Keep customer records organized, searchable, and easy to manage.
                                </div>
                            </div>
                            <div class="d-flex flex-column flex-lg-row flex-wrap gap-2">
                                <div class="input-group input-group-sm" style="width: min(22rem, 100%)">
                                    <span class="input-group-text">
                                        <i class="bi bi-search" aria-hidden="true"></i>
                                    </span>
                                    <input id="table-filter" type="search" class="form-control"
                                        placeholder="Search customers by name or code" aria-label="Search customers">
                                </div>

                                <a href="{{ route('customer.create') }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                    Add Customer
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Total Customers</div>
                                    <div class="fs-4 fw-bold">{{ $customers->count() }}</div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Active</div>
                                    <div class="fs-4 fw-bold text-success">{{ $activeCustomers }}</div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Inactive</div>
                                    <div class="fs-4 fw-bold text-secondary">{{ $inactiveCustomers }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Lost</div>
                                    <div class="fs-4 fw-bold text-danger">{{ $lostCustomers }}</div>
                                </div>
                            </div>
                        </div>

                        <div id="customers-table"></div>
                    </div>
                    <div class="card-footer text-secondary small">
                        Powered by
                        <a href="https://tabulator.info/" target="_blank" rel="noopener">Tabulator</a>
                        — organized customer data with client-side sorting, filters, and pagination.
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const customers = @json($customerRows);

            const statusBadge = (cell) => {
                const value = cell.getValue();
                const tone = value === 'active' ? 'success' : (value === 'lost' ? 'danger' : 'secondary');
                return `<span class="badge text-bg-${tone}">${value.charAt(0).toUpperCase() + value.slice(1)}</span>`;
            };

            const actionButtons = (cell) => {
                const customer = cell.getRow().getData();
                return `
                                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                                            <a href="${customer.show_url}" class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-eye me-1" aria-hidden="true"></i>
                                                View
                                            </a>
                                            <a href="${customer.edit_url}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit me-1" aria-hidden="true"></i>
                                                Edit
                                            </a>
                                            <form action="${customer.delete_url}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this customer?')">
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

            const table = new Tabulator('#customers-table', {
                data: customers,
                layout: 'fitColumns',
                responsiveLayout: 'collapse',
                placeholder: 'No customers found',
                pagination: true,
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50, 100],
                movableColumns: true,
                columns: [
                    { title: 'Code', field: 'customer_code', width: 140, headerSort: true },
                    { title: 'Name', field: 'name', minWidth: 180, headerSort: true },
                    { title: 'Email', field: 'email', minWidth: 220, headerSort: true },
                    { title: 'Phone', field: 'phone', width: 150, headerSort: true },
                    { title: 'Purchase Count', field: 'purchase_count', width: 130, headerSort: true, hozAlign: 'center' },
                    { title: 'Last Purchase', field: 'last_purchase_at', width: 160, headerSort: true },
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
                        width: 220,
                        minWidth: 220,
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
                            { field: 'customer_code', type: 'like', value },
                            { field: 'name', type: 'like', value },
                            { field: 'email', type: 'like', value },
                            { field: 'phone', type: 'like', value },
                        ],
                    ]);
                });
            }
        });
    </script>

@endsection