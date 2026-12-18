<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eco Life Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f5; }
        .sidebar { position: fixed; top: 0; bottom: 0; left: 0; width: 220px; background: #198754; color: white; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 10px 16px; }
        .sidebar a:hover { background: rgba(255,255,255,.12); }
        .main { margin-left: 220px; }
        @media (max-width: 767px) { .sidebar { position: static; width: 100%; } .main { margin-left: 0; } }
    </style>
</head>
<body>
@auth
<aside class="sidebar p-3">
    <h5 class="mb-4">Eco Life Admin</h5>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.products.index') }}">Products</a>
    <a href="{{ route('admin.categories.index') }}">Categories</a>
    <a href="{{ route('admin.orders.index') }}">Orders</a>
    <a href="{{ route('admin.users.index') }}">Users</a>
    <form method="POST" action="{{ route('admin.logout') }}" class="mt-3">
        @csrf
        <button class="btn btn-outline-light btn-sm" type="submit">Logout</button>
    </form>
</aside>
@endauth
<main class="{{ auth()->check() ? 'main' : '' }}">
    @auth
    <nav class="navbar bg-white border-bottom px-4">
        <span class="fw-semibold">{{ auth()->user()->name }}</span>
    </nav>
    @endauth
    <div class="container-fluid py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</main>
</body>
</html>
