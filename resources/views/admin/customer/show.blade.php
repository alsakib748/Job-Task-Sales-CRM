@extends('admin.layouts.app')

@section('content')
    <main class="app-main" id="main" tabindex="-1">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Customer Details</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">CRM</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customer.index') }}">Customers</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Details</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                <div class="row g-4">
                    <div class="col-lg-1 col-xl-2"></div>
                    <div class="col-lg-10 col-xl-8">
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-header">
                                <div class="card-title">Customer Information</div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Customer Code</label>
                                        <div class="fw-semibold">{{ $customer->customer_code }}</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Customer Name</label>
                                        <div class="fw-semibold">{{ $customer->name }}</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Email</label>
                                        <div>{{ $customer->email ?? '-' }}</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Phone</label>
                                        <div>{{ $customer->phone ?? '-' }}</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Birth Date</label>
                                        <div>{{ optional($customer->birth_date)->format('Y-m-d') ?? '-' }}</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Status</label>
                                        <div>
                                            <span class="badge text-bg-{{ $customer->status === 'active' ? 'success' : ($customer->status === 'lost' ? 'danger' : 'secondary') }}">
                                                {{ ucfirst($customer->status) }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label text-secondary">Address</label>
                                        <div>{{ $customer->address ?? '-' }}</div>
                                    </div>

                                    <hr class="my-4">

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Purchase Count</label>
                                        <div class="fs-5 fw-semibold">{{ $customer->purchase_count ?? 0 }}</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Last Purchase</label>
                                        <div>{{ optional($customer->last_purchase_at)->format('Y-m-d H:i') ?? '-' }}</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Created At</label>
                                        <div>{{ $customer->created_at->format('Y-m-d H:i') }}</div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('customer.index') }}" class="btn btn-secondary">Back to List</a>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('customer.edit', $customer->id) }}" class="btn btn-primary">
                                            <i class="fas fa-edit me-1" aria-hidden="true"></i>
                                            Edit
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-1 col-xl-2"></div>
                </div>
            </div>
        </div>
    </main>

@endsection
