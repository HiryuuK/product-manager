<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Product Manager')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">🛒 Product Manager</a>
        <div>
            <a class="btn btn-outline-light btn-sm me-2" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="btn btn-outline-light btn-sm" href="{{ route('products.index') }}">Sản phẩm</a>
        </div>
    </div>
</nav>
<div class="container">
    <x-alert />
    @yield('content')
</div>
</body>
</html>