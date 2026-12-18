@extends('admin.layouts.app')
@section('content')
<h3>Orders</h3>
<form method="GET" class="mb-3">
    <select name="status" class="form-select" onchange="this.form.submit()">
        <option value="">All statuses</option>
        @foreach (['pending','paid','shipped','delivered','cancelled'] as $status)
            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
        @endforeach
    </select>
</form>
<div class="table-responsive card">
<table class="table table-striped mb-0">
    <thead><tr><th>Order ID</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr></thead>
    <tbody>
    @foreach ($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->user?->name }}</td>
            <td>{{ $order->items->count() }}</td>
            <td>{{ number_format($order->total, 2) }}</td>
            <td><span class="badge bg-secondary">{{ $order->status }}</span></td>
            <td>{{ $order->placed_at?->format('Y-m-d') ?? $order->created_at?->format('Y-m-d') }}</td>
            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">View</a></td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
