@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Purchase Orders</h4>
    <a href="{{ route('purchase-orders.create') }}" class="btn btn-primary">
        + Add PO
    </a>
</div>

<form method="GET" class="row g-2 mb-3">

    <div class="col-md-3">
        <select name="supplier_id" class="form-control">
            <option value="">All Suppliers</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}"
                    {{ request('supplier_id')==$supplier->id?'selected':'' }}>
                    {{ $supplier->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <select name="status" class="form-control">
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="cancelled">Cancelled</option>
        </select>
    </div>

    <div class="col-md-2">
        <input type="date" name="from_date" class="form-control"
               value="{{ request('from_date') }}">
    </div>

    <div class="col-md-2">
        <input type="date" name="to_date" class="form-control"
               value="{{ request('to_date') }}">
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary">Filter</button>
        <a href="{{ route('purchase-orders.index') }}" class="btn btn-secondary">Reset</a>
    </div>

</form>


<table class="table table-bordered">
    <thead>
        <tr>
            <th>PO No</th>
            <th>Supplier</th>
            <th>Date</th>
            <th>Status</th>
            <th>Total</th>
            <th width="150">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($purchaseOrders as $po)
        <tr>
            <td>{{ $po->po_number }}</td>
            <td>{{ $po->supplier->name }}</td>
            <td>{{ $po->po_date }}</td>
            <td>{{ ucfirst($po->status) }}</td>
            <td>₹ {{ number_format($po->total_amount,2) }}</td>
            <td>
                <a href="{{ route('purchase-orders.edit',$po->id) }}"
                   class="btn btn-sm btn-warning">Edit</a>

                <form method="POST"
                      action="{{ route('purchase-orders.destroy',$po->id) }}"
                      class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this PO?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
