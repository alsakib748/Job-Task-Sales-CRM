@extends('admin.layouts.app')

@push('scripts')
    <script>
        $(function () {
            $('#assignments-table').DataTable();
        });
    </script>
@endpush

@section('content')
    <main class="app-main" id="main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Customer Assignments</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">CRM</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Assignments</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Active Assignments</h3>
                                <div class="card-tools">
                                    <a href="{{ route('crm.assignments.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> New Assignment
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="assignments-table" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Customer</th>
                                            <th>Employee</th>
                                            <th>Assigned By</th>
                                            <th>Assigned At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($assignments as $assignment)
                                            <tr>
                                                <td>{{ $assignment->customer->name }}</td>
                                                <td>{{ $assignment->employee->user->name }}</td>
                                                <td>{{ $assignment->assignedBy->name ?? 'System' }}</td>
                                                <td>{{ $assignment->assigned_at->format('d M Y') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection