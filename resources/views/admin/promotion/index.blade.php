@extends('admin.layouts.app')

@push('scripts')
    <script>
        $(function () {
            $('#promotions-table').DataTable();
        });
    </script>
@endpush

@section('content')
    <main class="app-main" id="main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Promotions</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Marketing</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Promotions</li>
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
                                <h3 class="card-title">Promotion History</h3>
                                <div class="card-tools">
                                    <a href="{{ route('promotion.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-paper-plane"></i> Send New Promotion
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="promotions-table" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Type</th>
                                            <th>Sent To (Customers)</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($promotions as $promotion)
                                            <tr>
                                                <td>{{ $promotion->title }}</td>
                                                <td>{{ $promotion->type }}</td>
                                                <td>{{ $promotion->customers_count }}</td>
                                                <td>{{ $promotion->created_at->format('d M Y') }}</td>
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