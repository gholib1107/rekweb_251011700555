@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2>Dashboard</h2>

    <div class="box center">
        <p style="margin:0 0 12px;">Selamat Datang Pada Website Mahasiswa Sistem Informasi</p>
        <p style="margin:0 0 14px;">Website Katalog &amp; Inventaris Produk.</p>
        <a class="btn" href="{{ route('products.index') }}">Lihat Produk</a>
    </div>
@endsection
