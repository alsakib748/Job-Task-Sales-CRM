@extends('admin.layouts.app')

@push('scripts')
    <script>
        // Select all checkbox
        $(function () {
            $('#select-all').on('click', function () {
                $('input[name="customer_ids[]"]').prop('checked', this.checked);
            });

            $('#lost-table').DataTable();
        });
    </script>
@endpush

@section('content')
    <main class="app-main" id="main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Send Promotion to Lost Customers</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Marketing</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('promotion.index') }}">Promotions</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Send Promotion</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-7">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Lost Customers (inactive 90+ days)</h3>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('promotion.store') }}" id="promotion-form">
                                    @csrf
                                    <table id="lost-table" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th><input type="checkbox" id="select-all"></th>
                                                <th>Code</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Last Purchase</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($lostCustomers as $customer)
                                                <tr>
                                                    <td><input type="checkbox" name="customer_ids[]"
                                                            value="{{ $customer->id }}"></td>
                                                    <td>{{ $customer->customer_code }}</td>
                                                    <td>{{ $customer->name }}</td>
                                                    <td>{{ $customer->email }}</td>
                                                    <td>{{ $customer->last_purchase_at ? $customer->last_purchase_at->format('d M Y') : 'Never' }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Promotion Details</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="title">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" form="promotion-form" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="message">Message <span class="text-danger">*</span></label>
                                    <textarea name="message" rows="5" form="promotion-form" class="form-control"
                                        required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="type">Type</label>
                                    <input type="text" name="type" form="promotion-form" class="form-control" value="email">
                                </div>
                                <button type="submit" form="promotion-form" class="btn btn-primary">Send Promotion</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection