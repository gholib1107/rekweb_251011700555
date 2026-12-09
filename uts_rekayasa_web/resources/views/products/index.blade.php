@extends('layouts.app')

@section('title', 'Daftar Produk')

@push('styles')
<style>
    .head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; }
    .head h2 { margin: 18px 0 12px; }

    .table-wrap { overflow-x: auto; border: 1px solid #dde3ee; border-radius: 6px; }

    table { width: 100%; border-collapse: collapse; min-width: 640px; background: #fff; }

    th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #e3e7ee; vertical-align: top; }

    th { background: #eef2f7; font-size: 14px; white-space: nowrap; }

    tr:last-child td { border-bottom: 0; }

    .price { white-space: nowrap; }
    .empty { text-align: center; color: #777; padding: 20px; }
</style>
@endpush

@section('content')
    <div class="head">
        <h2>Daftar Produk</h2>
        <a class="btn" href="{{ route('products.create', ['key' => env('ADMIN_ACCESS_KEY')]) }}">Tambah Produk</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Nama Produk</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ $product->title }}</td>
                        <td>{{ $product->description }}</td>
                        <td class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">Belum ada produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
