@extends('admin.layouts.app')

@push('scripts')
    <script>
        $(function () {
            $('#lost-table').DataTable();

            // Select all checkbox
            $('#select-all').on('click', function () {
                $('input[name="ids[]"]').prop('checked', this.checked);
            });
        });
    </script>
@endpush

@section('content')
    <main class="app-main" id="main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Customers Inactive for 90+ Days</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">CRM</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Lost Customers</li>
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
                                <h3 class="card-title">Customers Inactive for 90+ Days</h3>
                            </div>
                            <div class="card-body">
                                @if(session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif
                                @if(session('error'))
                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                @endif

                                <form method="POST" action="{{ route('crm.lost.mark') }}">
                                    @csrf
                                    <table id="lost-table" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th><input type="checkbox" id="select-all"></th>
                                                <th>Code</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Last Purchase</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($customers as $customer)
                                                <tr>
                                                    <td><input type="checkbox" name="ids[]" value="{{ $customer->id }}"></td>
                                                    <td>{{ $customer->customer_code }}</td>
                                                    <td>{{ $customer->name }}</td>
                                                    <td>{{ $customer->email }}</td>
                                                    <td>{{ $customer->phone }}</td>
                                                    <td>{{ $customer->last_purchase_at ? $customer->last_purchase_at->format('d M Y') : 'Never' }}
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-{{ $customer->status == 'active' ? 'success' : 'warning' }}">
                                                            {{ ucfirst($customer->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <button type="submit" class="btn btn-danger mt-3">Mark Selected as Lost</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection