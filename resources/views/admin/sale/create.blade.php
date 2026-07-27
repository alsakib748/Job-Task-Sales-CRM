@extends('admin.layouts.app')

@section('content')
    <main class="app-main" id="main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Add Sale</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('sale.index') }}">Sale</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Sale</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-header">
                                <h3 class="card-title">New Sale</h3>
                            </div>
                            <form id="sale-form" action="{{ route('sale.store') }}" method="POST">
                                @csrf
                                <div class="card-body">
                                    <!-- Top Section: Customer, Employee, Branch, Invoice No -->
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <label for="invoice_no">Invoice No <span class="text-danger">*</span></label>
                                            <input type="text" name="invoice_no" id="invoice_no" class="form-control"
                                                value="{{ old('invoice_no', 'INV-' . date('Ymd') . '-' . rand(100, 999)) }}"
                                                required>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="customer_id">Customer <span class="text-danger">*</span></label>
                                            <select name="customer_id" id="customer_id" class="form-select" required>
                                                <option value="">-- Select --</option>
                                                @foreach($customers as $id => $name)
                                                    <option value="{{ $id }}">{{ $name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="employee_id">Employee <span class="text-danger">*</span></label>
                                            <select name="employee_id" id="employee_id" class="form-select" required>
                                                <option value="">-- Select --</option>
                                                @foreach($employees as $id => $name)
                                                    <option value="{{ $id }}">{{ $name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="branch_id">Branch <span class="text-danger">*</span></label>
                                            <select name="branch_id" id="branch_id" class="form-select" required>
                                                <option value="">-- Select --</option>
                                                @foreach($branches as $id => $name)
                                                    <option value="{{ $id }}">{{ $name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <label for="sale_date">Sale Date <span class="text-danger">*</span></label>
                                            <input type="date" name="sale_date" id="sale_date" class="form-control"
                                                value="{{ old('sale_date', date('Y-m-d')) }}" required>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="payment_status">Payment Status</label>
                                            <select name="payment_status" id="payment_status" class="form-select" required>
                                                <option value="paid">Paid</option>
                                                <option value="partial">Partial</option>
                                                <option value="pending">Pending</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="payment_method">Payment Method</label>
                                            <select name="payment_method" id="payment_method" class="form-select">
                                                <option value="">-- None --</option>
                                                <option value="cash">Cash</option>
                                                <option value="card">Card</option>
                                                <option value="bkash">bKash</option>
                                                <option value="nagad">Nagad</option>
                                                <option value="rocket">Rocket</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Items Table -->
                                    <h5>Products</h5>
                                    @if($products->isEmpty())
                                        <div class="alert alert-warning">
                                            No active products available. Please add products first.
                                        </div>
                                    @else
                                        <table id="items-table" class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Current Stock</th>
                                                    <th>Quantity</th>
                                                    <th>Unit Price</th>
                                                    <th>Discount</th>
                                                    <th>Total</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                        <button type="button" id="add-row" class="btn btn-sm btn-primary mb-3">Add
                                            Product</button>
                                    @endif

                                    <!-- Totals -->
                                    <div class="row justify-content-end">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="subtotal">Subtotal</label>
                                                <input type="number" name="subtotal" id="subtotal" class="form-control"
                                                    readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label for="tax">Tax</label>
                                                <input type="number" name="tax" id="tax" class="form-control" value="0"
                                                    step="0.01">
                                            </div>
                                            <div class="mb-3">
                                                <label for="grand_total">Grand Total</label>
                                                <input type="number" name="grand_total" id="grand_total"
                                                    class="form-control" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-success">Complete Sale</button>
                                    <a href="{{ route('sale.index') }}" class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @push('scripts')
        <script>
            let productList = @json($products);
            let rowIndex = 0;

            function buildProductOptions() {
                let options = '<option value="">-- Select Product --</option>';
                productList.forEach(p => {
                    options += `<option value="${p.id}" data-price="${p.price}">${p.name} (${p.sku || 'N/A'})</option>`;
                });
                return options;
            }

            function addRow() {
                rowIndex++;
                let html = `
                                                                                    <tr id="row-${rowIndex}">
                                                                                        <td>
                                                                                            <select class="form-select product-select" data-row="${rowIndex}" required>
                                                                                                ${buildProductOptions()}
                                                                                            </select>
                                                                                        </td>
                                                                                        <td>
                                                                                            <span class="badge bg-secondary stock-badge">-</span>
                                                                                            <input type="hidden" class="stock-input" value="0">
                                                                                        </td>
                                                                                        <td>
                                                                                            <input type="number" class="form-control quantity" data-row="${rowIndex}" value="1" min="1" required>
                                                                                        </td>
                                                                                        <td>
                                                                                            <input type="number" class="form-control unit-price" data-row="${rowIndex}" step="0.01" readonly>
                                                                                        </td>
                                                                                        <td>
                                                                                            <input type="number" class="form-control discount" data-row="${rowIndex}" value="0" step="0.01">
                                                                                        </td>
                                                                                        <td>
                                                                                            <input type="number" class="form-control total" data-row="${rowIndex}" readonly>
                                                                                        </td>
                                                                                        <td>
                                                                                            <button type="button" class="btn btn-sm btn-danger remove-row"><i class="bi bi-x-lg"></i></button>
                                                                                        </td>
                                                                                    </tr>`;
                $('#items-table tbody').append(html);
            }

            function calculateRow(row) {
                let qty = parseFloat(row.find('.quantity').val()) || 0;
                let price = parseFloat(row.find('.unit-price').val()) || 0;
                let discount = parseFloat(row.find('.discount').val()) || 0;
                let total = (qty * price) - discount;
                row.find('.total').val(total.toFixed(2));
                calculateGrandTotal();
            }

            function calculateGrandTotal() {
                let subtotal = 0;
                $('.total').each(function () {
                    subtotal += parseFloat($(this).val()) || 0;
                });
                $('#subtotal').val(subtotal.toFixed(2));
                let tax = parseFloat($('#tax').val()) || 0;
                let grand = subtotal + tax;
                $('#grand_total').val(grand.toFixed(2));
            }

            // Check stock when product or branch changes
            $(document).on('change', '.product-select, #branch_id', function () {
                let row = $(this).closest('tr');
                let productId = row.find('.product-select').val();
                let branchId = $('#branch_id').val();

                if (productId && branchId) {
                    $.get("{{ route('check.stock') }}", { branch_id: branchId, product_id: productId }, function (data) {
                        row.find('.stock-badge').text(data.available);
                        row.find('.stock-input').val(data.available);
                        row.find('.quantity').attr('max', data.available);
                        if (data.available <= 0) {
                            row.find('.stock-badge').removeClass('bg-secondary').addClass('bg-danger');
                            alert('Insufficient stock!');
                        } else {
                            row.find('.stock-badge').removeClass('bg-danger').addClass('bg-success');
                        }
                    });

                    let price = row.find('.product-select option:selected').data('price');
                    row.find('.unit-price').val(price);
                    calculateRow(row);
                }
            });

            // Events
            $(document).on('input', '.quantity, .discount', function () {
                calculateRow($(this).closest('tr'));
            });

            $(document).on('click', '.remove-row', function () {
                $(this).closest('tr').remove();
                calculateGrandTotal();
            });

            $('#tax').on('input', calculateGrandTotal);

            $('#add-row').click(function () {
                if (productList.length === 0) {
                    alert('No active products available. Please add products first.');
                    return;
                }
                addRow();
            });

            // Prepare items array before submit
            $('#sale-form').on('submit', function () {
                let items = [];
                let hasValidItem = false;

                $('#items-table tbody tr').each(function () {
                    let productId = $(this).find('.product-select').val();
                    let quantity = $(this).find('.quantity').val();

                    if (productId && quantity > 0) {
                        items.push({
                            product_id: productId,
                            quantity: quantity,
                            unit_price: $(this).find('.unit-price').val(),
                            discount: $(this).find('.discount').val(),
                            total: $(this).find('.total').val()
                        });
                        hasValidItem = true;
                    }
                });

                if (!hasValidItem) {
                    alert('Please add at least one product with quantity.');
                    return false;
                }

                $('<input>').attr('type', 'hidden').attr('name', 'items').val(JSON.stringify(items)).appendTo('#sale-form');
                return true;
            });

            // Initialize with one row if products exist
            $(document).ready(function () {
                if (productList.length > 0) {
                    addRow();
                }
            });
        </script>
    @endpush

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection