@extends('admin.layouts.app')

@section('content')
    <main class="app-main" id="main" tabindex="-1">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Edit Sale</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('sale.index') }}">Sales</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Sale</li>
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
                                <div class="card-title">Edit Sale #{{ $sale->invoice_no }}</div>
                            </div>
                            <form action="{{ route('sale.update', $sale->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label text-secondary">Invoice No</label>
                                            <div class="fw-semibold">{{ $sale->invoice_no }}</div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label text-secondary">Sale Date</label>
                                            <div>{{ $sale->sale_date }}</div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label text-secondary">Customer</label>
                                            <div>{{ $sale->customer->name ?? '-' }}</div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label text-secondary">Branch</label>
                                            <div>{{ $sale->branch->name ?? '-' }}</div>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="payment_status" class="form-label">Payment Status <span class="text-danger">*</span></label>
                                            <select name="payment_status" id="payment_status" class="form-select @error('payment_status') is-invalid @enderror" required>
                                                <option value="paid" {{ $sale->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                                                <option value="partial" {{ $sale->payment_status === 'partial' ? 'selected' : '' }}>Partial</option>
                                                <option value="pending" {{ $sale->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            </select>
                                            @error('payment_status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="payment_method" class="form-label">Payment Method</label>
                                            <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror">
                                                <option value="">-- Select --</option>
                                                <option value="cash" {{ $sale->payment_method === 'cash' ? 'selected' : '' }}>Cash</option>
                                                <option value="card" {{ $sale->payment_method === 'card' ? 'selected' : '' }}>Card</option>
                                                <option value="bkash" {{ $sale->payment_method === 'bkash' ? 'selected' : '' }}>bKash</option>
                                                <option value="nagad" {{ $sale->payment_method === 'nagad' ? 'selected' : '' }}>Nagad</option>
                                                <option value="rocket" {{ $sale->payment_method === 'rocket' ? 'selected' : '' }}>Rocket</option>
                                            </select>
                                            @error('payment_method')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12">
                                            <label for="notes" class="form-label">Notes</label>
                                            <textarea name="notes" id="notes" class="form-control" rows="3">{{ old('notes', $sale->notes ?? '') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="alert alert-warning mt-3">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Note:</strong> Only payment status, payment method, and notes can be edited.
                                        Sale items cannot be modified after completion to maintain inventory integrity.
                                    </div>

                                    <div class="d-flex justify-content-between mt-4">
                                        <a href="{{ route('sale.show', $sale->id) }}" class="btn btn-secondary">Cancel</a>
                                        <button type="submit" class="btn btn-primary">Update Sale</button>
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
