@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">

                <h2 class="text-2xl font-bold mb-6">
                    Update Data Produk
                </h2>

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('products.update', $product->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Nama Produk --}}
                    <div class="mb-4">
                        <label for="name" class="block font-bold text-sm mb-2">
                            Nama Produk
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $product->name) }}"
                            required
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">

                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-4">
                        <label for="description" class="block font-bold text-sm mb-2">
                            Deskripsi
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description', $product->description) }}</textarea>

                        @error('description')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Harga --}}
                    <div class="mb-4">
                        <label for="price" class="block font-bold text-sm mb-2">
                            Harga
                        </label>

                        <input
                            type="number"
                            id="price"
                            name="price"
                            value="{{ old('price', $product->price) }}"
                            min="0"
                            step="0.01"
                            required
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">

                        @error('price')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Stok --}}
                    <div class="mb-4">
                        <label for="stock" class="block font-bold text-sm mb-2">
                            Stok
                        </label>

                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            value="{{ old('stock', $product->stock) }}"
                            min="0"
                            required
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">

                        @error('stock')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Gambar Produk Saat Ini --}}
                    <div class="mb-4">
                        <label class="block font-bold text-sm mb-2">
                            Gambar Produk Saat Ini
                        </label>

                        @if($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                style="width:150px;height:150px;object-fit:contain;border:1px solid #ddd;border-radius:8px;padding:5px;"
                            >
                        @else
                            <p class="text-gray-500 text-sm">
                                Belum ada gambar produk.
                            </p>
                        @endif
                    </div>

                    {{-- Upload Gambar Baru --}}
                    <div class="mb-6">
                        <label for="image" class="block font-bold text-sm mb-2">
                            Upload Gambar Baru
                        </label>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept="image/jpeg,image/png,image/jpg"
                            class="w-full border border-gray-300 rounded-md px-3 py-2">

                        @error('image')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror

                        <small class="text-gray-500">
                            Format JPG, JPEG, PNG. Maksimal 2 MB.
                            Kosongkan jika tidak ingin mengganti gambar.
                        </small>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex items-center gap-2 mt-6">
                        <button
                            type="submit"
                            style="background-color: #2563eb; color: white;"
                            class="inline-flex items-center justify-center px-6 py-3 rounded-lg font-medium text-base hover:opacity-90 transition">
                            Update
                        </button>

                        <a
                            href="{{ route('products.index') }}"
                            style="background-color: #6b7280; color: white;"
                            class="inline-flex items-center justify-center px-6 py-3 rounded-lg font-medium text-base hover:opacity-90 transition">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection