@extends('admin.layouts.app')

@section('content')
    @php
        $employeeRows = $employees->map(function ($employee) {
            return [
                'id' => $employee->id,
                'employee_code' => $employee->employee_code,
                'name' => optional($employee->user)->name ?? '-',
                'email' => optional($employee->user)->email ?? '-',
                'branch' => optional($employee->branch)->name ?? '-',
                'designation' => $employee->designation ?? '-',
                'joining_date' => optional($employee->joining_date)->format('Y-m-d') ?? '-',
                'phone' => $employee->phone ?? '-',
                'status' => $employee->status,
                'edit_url' => route('employee.edit', $employee->id),
                'delete_url' => route('employee.destroy', $employee->id),
            ];
        })->values();
        $activeEmployees = $employees->where('status', 'active')->count();
        $inactiveEmployees = $employees->count() - $activeEmployees;
    @endphp

    <main class="app-main" id="main" tabindex="-1">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Employee List</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Human Resources</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Employees</li>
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
                                <h3 class="card-title mb-1 me-1">Employee Data Table</h3>
                                <div class="text-secondary small">
                                    Keep employee records organized, searchable, and easy to manage.
                                </div>
                            </div>
                            <div class="d-flex flex-column flex-lg-row flex-wrap gap-2">
                                <div class="input-group input-group-sm" style="width: min(22rem, 100%)">
                                    <span class="input-group-text">
                                        <i class="bi bi-search" aria-hidden="true"></i>
                                    </span>
                                    <input id="table-filter" type="search" class="form-control"
                                        placeholder="Search employees by name or code" aria-label="Search employees">
                                </div>

                                <a href="{{ route('employee.create') }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                    Add Employee
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Total Employees</div>
                                    <div class="fs-4 fw-bold">{{ $employees->count() }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Active</div>
                                    <div class="fs-4 fw-bold text-success">{{ $activeEmployees }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded-3 p-3 bg-body-tertiary h-100">
                                    <div class="text-secondary small text-uppercase fw-semibold">Inactive</div>
                                    <div class="fs-4 fw-bold text-secondary">{{ $inactiveEmployees }}</div>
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

                        <div id="employees-table"></div>
                    </div>
                    <div class="card-footer text-secondary small">
                        Powered by
                        <a href="https://tabulator.info/" target="_blank" rel="noopener">Tabulator</a>
                        — organized employee data with client-side sorting, filters, and exports.
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const employees = @json($employeeRows);

            const statusBadge = (cell) => {
                const value = cell.getValue();
                const tone = value === 'active' ? 'success' : 'secondary';
                return `<span class="badge text-bg-${tone}">${value.charAt(0).toUpperCase() + value.slice(1)}</span>`;
            };

            const actionButtons = (cell) => {
                const employee = cell.getRow().getData();

                return `
                                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                                            <a href="${employee.edit_url}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit me-1" aria-hidden="true"></i>
                                                Edit
                                            </a>
                                            <form action="${employee.delete_url}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this employee?')">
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

            const table = new Tabulator('#employees-table', {
                data: employees,
                layout: 'fitColumns',
                responsiveLayout: 'collapse',
                placeholder: 'No employees found',
                pagination: true,
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50, 100],
                movableColumns: true,
                columns: [
                    { title: 'Code', field: 'employee_code', width: 140, headerSort: true },
                    { title: 'Name', field: 'name', minWidth: 180, headerSort: true },
                    { title: 'Email', field: 'email', minWidth: 220, headerSort: true },
                    { title: 'Branch', field: 'branch', minWidth: 180, headerSort: true },
                    { title: 'Designation', field: 'designation', minWidth: 160, headerSort: true },
                    { title: 'Joining Date', field: 'joining_date', width: 140, headerSort: true },
                    { title: 'Phone', field: 'phone', width: 150, headerSort: true },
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
                            { field: 'employee_code', type: 'like', value },
                            { field: 'name', type: 'like', value },
                            { field: 'email', type: 'like', value },
                            { field: 'branch', type: 'like', value },
                            { field: 'designation', type: 'like', value },
                        ],
                    ]);
                });
            }

            document.getElementById('export-csv')?.addEventListener('click', () => {
                table.download('csv', 'employees.csv');
            });

            document.getElementById('export-json')?.addEventListener('click', () => {
                table.download('json', 'employees.json');
            });

            document.getElementById('print-table')?.addEventListener('click', () => {
                table.print(false, true);
            });
        });
    </script>

@endsection