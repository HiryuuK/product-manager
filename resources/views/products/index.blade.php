@extends('layouts.master')
@section('title', 'Danh sách sản phẩm')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>📦 Danh sách sản phẩm</h2>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Thêm sản phẩm</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="search" class="form-control" placeholder="Tìm theo tên..." value="{{ request('search') }}">
    </div>
    <div class="col-md-4">
        <select name="sort" class="form-select">
            <option value="">-- Sắp xếp --</option>
            <option value="price_asc" {{ request('sort')=='price_asc'?'selected':'' }}>Giá tăng dần</option>
            <option value="price_desc" {{ request('sort')=='price_desc'?'selected':'' }}>Giá giảm dần</option>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-secondary w-100">Lọc</button>
    </div>
</form>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr><th>#</th><th>Ảnh</th><th>Tên</th><th>Giá</th><th>SL</th><th>Danh mục</th><th>Thao tác</th></tr>
    </thead>
    <tbody>
        @forelse($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>
                @if($p->image)
                    <img src="{{ asset('storage/'.$p->image) }}" width="60" height="60" style="object-fit:cover">
                @else
                    <span class="text-muted">No img</span>
                @endif
            </td>
            <td>{{ $p->name }}</td>
            <td>{{ number_format($p->price) }} đ</td>
            <td>{{ $p->quantity }}</td>
            <td>{{ $p->category->name }}</td>
            <td>
                <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-warning">Sửa</a>
                <form action="{{ route('products.destroy', $p) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Xác nhận xóa sản phẩm này?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Xóa</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted">Không có sản phẩm nào.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $products->links() }}
@endsection