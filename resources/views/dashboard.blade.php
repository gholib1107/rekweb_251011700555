<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2></x-slot>
<div style="padding:24px;max-width:1100px;margin:auto"><div style="background:white;border-radius:8px;padding:24px"><h3 style="font-size:20px;font-weight:600;margin-bottom:10px">Selamat datang{{ Auth::check() ? ', '.Auth::user()->name : '' }}!</h3><p style="margin-bottom:16px">Website katalog dan inventaris produk.</p><a href="{{ route('products.index') }}" style="background:#2563eb;color:white;padding:9px 15px;border-radius:5px;text-decoration:none">Lihat Produk</a></div></div>
</x-app-layout>
