@extends('admin.layouts.app')
@section('content')
<h3 class="mb-4">Dashboard</h3>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted">Total Products</div><h3>{{ $totalProducts }}</h3></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted">Total Users</div><h3>{{ $totalUsers }}</h3></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted">Total Orders</div><h3>{{ $totalOrders }}</h3></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted">Total Revenue</div><h3>{{ number_format($totalRevenue, 2) }}</h3></div></div></div>
</div>
<div class="card">
    <div class="card-header">Latest Five Orders</div>
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead><tr><th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            @foreach ($latestOrders as $order)
                <tr>
                    <td>{{ $order->id }}</td><td>{{ $order->user?->name }}</td><td>{{ number_format($order->total, 2) }}</td>
                    <td><span class="badge bg-secondary">{{ $order->status }}</span></td><td>{{ $order->created_at?->format('Y-m-d') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
