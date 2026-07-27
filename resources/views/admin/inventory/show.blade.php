@extends('admin.layouts.app')

@section('content')
    <main class="app-main" id="main" tabindex="-1">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Inventory Details</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Inventory</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('inventory.index') }}">Stock</a></li>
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
                                <div class="card-title">Inventory Information</div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-secondary">Branch</label>
                                        <div class="fw-semibold">{{ $inventory->branch->name ?? '-' }}</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label text-secondary">Product</label>
                                        <div class="fw-semibold">{{ $inventory->product->name ?? '-' }}</div>
                                    </div>


                                    <hr class="my-4">

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Current Quantity</label>
                                        <div
                                            class="fs-5 fw-semibold {{ $inventory->quantity <= $inventory->minimum_stock ? 'text-warning' : '' }}">
                                            {{ $inventory->quantity }}
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Minimum Stock Level</label>
                                        <div class="fs-5 fw-semibold">{{ $inventory->minimum_stock }}</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Stock Status</label>
                                        <div>
                                            @if ($inventory->quantity <= $inventory->minimum_stock)
                                                <span class="badge text-bg-warning">Low Stock</span>
                                            @else
                                                <span class="badge text-bg-success">In Stock</span>
                                            @endif
                                        </div>
                                    </div>

                                    <hr class="my-4">

                                    <div class="col-md-6">
                                        <label class="form-label text-secondary">Created At</label>
                                        <div>{{ $inventory->created_at->format('Y-m-d H:i') }}</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label text-secondary">Last Updated</label>
                                        <div>{{ $inventory->updated_at->format('Y-m-d H:i') }}</div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('inventory.index') }}" class="btn btn-secondary">Back to List</a>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('inventory.edit', $inventory->id) }}" class="btn btn-primary">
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