@extends('admin.layouts.app')

@section('content')
    <main class="app-main" id="main" tabindex="-1">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Sale Details</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Sales</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('sale.index') }}">All Sales</a></li>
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
                        <!-- Sale Info Card -->
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-header">
                                <div class="card-title">Sale Information</div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Invoice No</label>
                                        <div class="fw-semibold">{{ $sale->invoice_no }}</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Sale Date</label>
                                        <div>{{ $sale->sale_date }}</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Status</label>
                                        <div>
                                            @if($sale->payment_status === 'paid')
                                                <span class="badge text-bg-success">Paid</span>
                                            @elseif($sale->payment_status === 'pending')
                                                <span class="badge text-bg-warning">Pending</span>
                                            @else
                                                <span class="badge text-bg-info">Partial</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Customer</label>
                                        <div>{{ $sale->customer->name ?? '-' }}</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Employee</label>
                                        <div>{{ $sale->employee->user->name ?? '-' }}</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Branch</label>
                                        <div>{{ $sale->branch->name ?? '-' }}</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-secondary">Payment Method</label>
                                        <div>{{ $sale->payment_method ? ucfirst($sale->payment_method) : '-' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sale Items Card -->
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-header">
                                <div class="card-title">Sale Items</div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th class="text-end">Quantity</th>
                                                <th class="text-end">Unit Price</th>
                                                <th class="text-end">Discount</th>
                                                <th class="text-end">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($sale->saleItems as $item)
                                                <tr>
                                                    <td>{{ $item->product->name ?? '-' }}</td>
                                                    <td class="text-end">{{ $item->quantity }}</td>
                                                    <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                                                    <td class="text-end">{{ number_format($item->discount, 2) }}</td>
                                                    <td class="text-end">{{ number_format($item->total, 2) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center">No items found</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Totals Card -->
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-header">
                                <div class="card-title">Payment Summary</div>
                            </div>
                            <div class="card-body">
                                <div class="row justify-content-end">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td class="text-end">Subtotal:</td>
                                                <td class="text-end fw-semibold">{{ number_format($sale->subtotal, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-end">Discount:</td>
                                                <td class="text-end text-danger">-{{ number_format($sale->discount, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-end">Tax:</td>
                                                <td class="text-end">{{ number_format($sale->tax, 2) }}</td>
                                            </tr>
                                            <tr class="border-top">
                                                <td class="text-end fw-bold">Grand Total:</td>
                                                <td class="text-end fw-bold fs-5">{{ number_format($sale->grand_total, 2) }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('sale.index') }}" class="btn btn-secondary">Back to List</a>
                            <div class="d-flex gap-2">
                                <a href="{{ route('sale.edit', $sale->id) }}" class="btn btn-primary">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <button class="btn btn-primary" onclick="window.print()">
                                    <i class="fas fa-print me-1"></i> Print Invoice
                                </button>
                                <form action="{{ route('sale.destroy', $sale->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this sale? This will restore the inventory.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-1 col-xl-2"></div>
                </div>
            </div>
        </div>
    </main>

@endsection
