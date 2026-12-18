@extends('admin.layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Order #{{ $order->order_number }}</h3>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Back</a>
</div>
<div class="card mb-3">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="row g-2">
            @csrf @method('PATCH')
            <div class="col-md-4">
                <select name="status" class="form-select">
                    @foreach (['pending','paid','shipped','delivered','cancelled'] as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary">Update Status</button></div>
        </form>
    </div>
</div>
<div class="card mb-3">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead><tr><th>Product</th><th>Quantity</th><th>Unit Price</th><th>Line Total</th></tr></thead>
            <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product?->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="card"><div class="card-body">
            <h5>Shipping Address</h5>
            <div>{{ $order->address?->recipient_name }}</div>
            <div>{{ $order->address?->street }}</div>
            <div>{{ $order->address?->city }} {{ $order->address?->postal_code }}</div>
            <div>{{ $order->address?->phone }}</div>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card"><div class="card-body">
            <div>Subtotal: {{ number_format($order->total_amount, 2) }}</div>
            <div>Shipping Fee: {{ number_format($order->shipping_fee, 2) }}</div>
            <strong>Total: {{ number_format($order->total, 2) }}</strong>
        </div></div>
    </div>
</div>
@endsection
