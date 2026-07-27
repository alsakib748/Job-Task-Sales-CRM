@extends('admin.layouts.app')

@section('content')
    @php
        $branches = App\Models\Branch::where('status', 'active')->pluck('name', 'id');
        $products = App\Models\Product::where('status', 'active')->pluck('name', 'id');
    @endphp

    <main class="app-main" id="main" tabindex="-1">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Add Stock</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Inventory</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Stock</li>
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
                                <div class="card-title">Add Stock</div>
                            </div>
                            <form action="{{ route('inventory.store') }}" method="POST">
                                @csrf
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="branch_id" class="form-label">Branch <span class="text-danger">*</span></label>
                                            <select name="branch_id" id="branch_id"
                                                class="form-select @error('branch_id') is-invalid @enderror" required>
                                                <option value="">Select Branch</option>
                                                @foreach ($branches as $id => $name)
                                                    <option value="{{ $id }}" {{ old('branch_id') == $id ? 'selected' : '' }}>
                                                        {{ $name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('branch_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="product_id" class="form-label">Product <span class="text-danger">*</span></label>
                                            <select name="product_id" id="product_id"
                                                class="form-select @error('product_id') is-invalid @enderror" required>
                                                <option value="">Select Product</option>
                                                @foreach ($products as $id => $name)
                                                    <option value="{{ $id }}" {{ old('product_id') == $id ? 'selected' : '' }}>
                                                        {{ $name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('product_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                                            <input type="number" name="quantity" id="quantity"
                                                class="form-control @error('quantity') is-invalid @enderror"
                                                value="{{ old('quantity') }}" min="0" required>
                                            @error('quantity')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="minimum_stock" class="form-label">Minimum Stock Level</label>
                                            <input type="number" name="minimum_stock" id="minimum_stock"
                                                class="form-control @error('minimum_stock') is-invalid @enderror"
                                                value="{{ old('minimum_stock', 10) }}" min="0">
                                            @error('minimum_stock')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between mt-4">
                                        <a href="{{ route('inventory.index') }}" class="btn btn-secondary">Back</a>
                                        <button type="submit" class="btn btn-primary">Add Stock</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-1 col-xl-2"></div>
                </div>
            </div>
        </div>
    </main>
@endsection
