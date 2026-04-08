@extends('layouts.master')
@section('title', 'Dashboard')
@section('content')
<h2 class="mb-4">📊 Dashboard</h2>
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Tổng sản phẩm</h5>
                <h2>{{ $totalProducts }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Tổng danh mục</h5>
                <h2>{{ $totalCategories }}</h2>
            </div>
        </div>
    </div>
</div>
<h5>🆕 5 sản phẩm mới nhất</h5>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr><th>#</th><th>Tên</th><th>Giá</th><th>Danh mục</th></tr>
    </thead>
    <tbody>
        @foreach($latestProducts as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ number_format($p->price) }} đ</td>
            <td>{{ $p->category->name }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection