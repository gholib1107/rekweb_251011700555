@extends('layouts.app')

@section('title', 'Tambah Produk')

@push('styles')
<style>
    form { max-width: 520px; }

    .field { margin-bottom: 14px; }

    .field label { display: block; margin-bottom: 4px; font-weight: bold; font-size: 14px; }

    .field input,
    .field select,
    .field textarea {
        width: 100%;
        padding: 8px 10px;
        font: inherit;d
        border: 1px solid #bbb;
        border-radius: 6px;
        background: #fff;
    }

    .field textarea { min-height: 90px; resize: vertical; }

    .field input:focus,
    .field select:focus,
    .field textarea:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, .15);
    }

    .actions { display: flex; flex-wrap: wrap; gap: 8px; }
</style>

@endpush

@section('content')
    <h2>Form Tambah Produk</h2>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="box">
        <form method="POST"
              action="{{ route('products.store', ['key' => env('ADMIN_ACCESS_KEY')]) }}">

            @csrf

            <div class="field">
                <label for="category_id">Kategori:</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Pilih Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="title">Nama Produk:</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required>
            </div>

            <div class="field">
                <label for="description">Deskripsi:</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>
            </div>

            <div class="field">
                <label for="price">Harga:</label>
                <input type="number" id="price" name="price"
                       value="{{ old('price') }}" min="0" step="any" required>
            </div>

            <div class="field">
                <label for="stock">Stock:</label>
                <input type="number" id="stock" name="stock"
                       value="{{ old('stock') }}" min="0" required>
            </div>

            <div class="actions">
                <button type="submit" class="btn">Simpan Produk</button>
                <a href="{{ route('products.index') }}" class="btn btn-light">Kembali ke Daftar Produk</a>
            </div>
        </form>
    </div>
@endsection
