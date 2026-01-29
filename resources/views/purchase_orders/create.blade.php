@extends('layouts.app')

@section('content')
<h4>Create Purchase Order</h4>

<form method="POST" action="{{ route('purchase-orders.store') }}">
@csrf

{{-- ================= PO DETAILS ================= --}}
<div class="row mb-3">
    <div class="col-md-4">
        <label>Supplier</label>
        <select name="supplier_id" class="form-control" required>
            <option value="">Select</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}"
                    {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                    {{ $supplier->name }}
                </option>
            @endforeach
        </select>
        @error('supplier_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4">
        <label>PO Number</label>
        <input type="text"
               name="po_number"
               class="form-control"
               value="{{ old('po_number', 'PO-'.time()) }}" required>
        @error('po_number')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4">
        <label>PO Date</label>
        <input type="date"
               name="po_date"
               class="form-control"
               value="{{ old('po_date') }}" required>
        @error('po_date')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-control">
        <option value="pending" {{ old('status')=='pending'?'selected':'' }}>Pending</option>
        <option value="approved" {{ old('status')=='approved'?'selected':'' }}>Approved</option>
        <option value="cancelled" {{ old('status')=='cancelled'?'selected':'' }}>Cancelled</option>
    </select>
</div>

<hr>

{{-- ================= ITEMS ================= --}}
<h5>Items</h5>

<table class="table" id="itemsTable">
<thead>
<tr>
    <th>Product</th>
    <th width="120">Qty</th>
    <th width="120">Rate</th>
    <th width="150">Amount</th>
    <th width="50"></th>
</tr>
</thead>
<tbody>

@if(old('items'))
    @foreach(old('items') as $i => $item)
        <tr>
            <td>
                <input type="text"
                       name="items[{{ $i }}][product_name]"
                       value="{{ $item['product_name'] ?? '' }}"
                       class="form-control">
            </td>
            <td>
                <input type="number"
                       name="items[{{ $i }}][quantity]"
                       value="{{ $item['quantity'] ?? '' }}"
                       class="form-control qty">
            </td>
            <td>
                <input type="number"
                       name="items[{{ $i }}][rate]"
                       value="{{ $item['rate'] ?? '' }}"
                       class="form-control rate">
            </td>
            <td>
                <input type="text"
                       class="form-control amount"
                       value="{{ isset($item['quantity'], $item['rate']) ? $item['quantity'] * $item['rate'] : '' }}"
                       readonly>
            </td>
            <td>
                @if($loop->first)
                    <button type="button" class="btn btn-success btn-sm" id="addRowBtn">+</button>
                @else
                    <button type="button" class="btn btn-danger btn-sm remove-row">−</button>
                @endif
            </td>
        </tr>
    @endforeach
@else
    <tr>
        <td>
            <input type="text" name="items[0][product_name]" class="form-control" required>
        </td>
        <td>
            <input type="number" name="items[0][quantity]" class="form-control qty" required>
        </td>
        <td>
            <input type="number" name="items[0][rate]" class="form-control rate" required>
        </td>
        <td>
            <input type="text" class="form-control amount" readonly>
        </td>
        <td>
            <button type="button" class="btn btn-success btn-sm" id="addRowBtn">+</button>
        </td>
    </tr>
@endif

</tbody>
</table>

{{-- GLOBAL ITEM ERROR (JS + LARAVEL) --}}
<div id="itemErrorContainer">
    @if ($errors->has('items.*'))
        <div class="alert alert-danger mt-2">
            Please fill all item details (Product Name, Quantity, Rate).
        </div>
    @endif
</div>

<div class="text-end">
    <h5>Grand Total: ₹ <span id="grand_total">0.00</span></h5>
</div>

<button class="btn btn-primary mt-3">Save PO</button>
</form>
@endsection

@push('scripts')
<script>
$(document).ready(function () {

    let rowIndex = $('#itemsTable tbody tr').length;

    // ADD ROW
    $(document).on('click', '#addRowBtn', function () {
        let row = `
        <tr>
            <td><input type="text" name="items[${rowIndex}][product_name]" class="form-control" required></td>
            <td><input type="number" name="items[${rowIndex}][quantity]" class="form-control qty" required></td>
            <td><input type="number" name="items[${rowIndex}][rate]" class="form-control rate"></td>
            <td><input type="text" class="form-control amount" readonly></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row">−</button></td>
        </tr>`;
        $('#itemsTable tbody').append(row);
        rowIndex++;
    });

    // ROW CALCULATION
    $(document).on('input', '.qty, .rate, input[name*="[product_name]"]', function () {
        $('#itemErrorContainer').empty();
        let row = $(this).closest('tr');
        let qty = parseFloat(row.find('.qty').val()) || 0;
        let rate = parseFloat(row.find('.rate').val()) || 0;
        row.find('.amount').val((qty * rate).toFixed(2));
        calculateTotal();
    });

    // REMOVE ROW
    $(document).on('click', '.remove-row', function () {
        $(this).closest('tr').remove();
        calculateTotal();
    });

    // GRAND TOTAL
    function calculateTotal() {
        let total = 0;
        $('.amount').each(function () {
            total += parseFloat($(this).val()) || 0;
        });
        $('#grand_total').text(total.toFixed(2));
    }

    // FRONTEND ITEM VALIDATION
    $('form').on('submit', function (e) {
        let hasError = false;

        $('#itemsTable tbody tr').each(function () {
            let product = $(this).find('input[name*="[product_name]"]').val();
            let qty     = $(this).find('input[name*="[quantity]"]').val();
            let rate    = $(this).find('input[name*="[rate]"]').val();

            if (product === '' || qty === '' || qty <= 0 || rate === '' || rate < 0) {
                hasError = true;
                return false;
            }
        });

        if (hasError) {
            e.preventDefault();
            $('#itemErrorContainer').html(`
                <div class="alert alert-danger mt-2">
                    Please fill all item details (Product Name, Quantity, Rate).
                </div>
            `);
        }
    });

});
</script>
@endpush
