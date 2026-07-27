@extends('admin.layouts.app')

@push('scripts')
    <script>
        $(function () {
            $('#kpi-table').DataTable();
        });
    </script>
@endpush

@section('content')
    <main class="app-main" id="main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">KPI Logs</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">KPI</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Logs</li>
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
                                <h3 class="card-title">Employee KPI Logs</h3>
                            </div>
                            <div class="card-body">
                                <table id="kpi-table" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Employee</th>
                                            <th>Customer</th>
                                            <th>Sale Invoice</th>
                                            <th>Points</th>
                                            <th>Remarks</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($logs as $log)
                                            <tr>
                                                <td>{{ $log->employee->user->name }}</td>
                                                <td>{{ $log->customer->name }}</td>
                                                <td>{{ $log->sale->invoice_no ?? 'N/A' }}</td>
                                                <td>{{ $log->points }}</td>
                                                <td>{{ $log->remarks }}</td>
                                                <td>{{ $log->created_at->format('d M Y') }}</td>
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