<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size:24px;font-weight:600;color:#1e293b;">Tambah Data Produk</h2>
    </x-slot>

    <div style="max-width:900px;margin:auto;padding:24px;">
        <div style="background:white;padding:28px;border-radius:10px;box-shadow:0 1px 5px #ddd;">

            @if($errors->any())
                <div style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:6px;margin-bottom:18px;">
                    <ul style="margin:0;padding-left:20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div style="margin-bottom:18px;">
                    <label for="name">Nama Produk</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required style="display:block;width:100%;padding:10px;border:1px solid #d1d5db;border-radius:6px;">
                    @error('name')<p style="color:red;">{{ $message }}</p>@enderror
                </div>

                <div style="margin-bottom:18px;">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" style="display:block;width:100%;padding:10px;border:1px solid #d1d5db;border-radius:6px;">{{ old('description') }}</textarea>
                    @error('description')<p style="color:red;">{{ $message }}</p>@enderror
                </div>

                <div style="margin-bottom:18px;">
                    <label for="price">Harga (Rp)</label>
                    <input type="number" id="price" name="price" min="0" step="1" value="{{ old('price') }}" required style="display:block;width:100%;padding:10px;border:1px solid #d1d5db;border-radius:6px;">
                    @error('price')<p style="color:red;">{{ $message }}</p>@enderror
                </div>

                <div style="margin-bottom:18px;">
                    <label for="stock">Stok</label>
                    <input type="number" id="stock" name="stock" min="0" step="1" value="{{ old('stock') }}" required style="display:block;width:100%;padding:10px;border:1px solid #d1d5db;border-radius:6px;">
                    @error('stock')<p style="color:red;">{{ $message }}</p>@enderror
                </div>

                {{-- Upload Gambar --}}
                <div style="margin-bottom:18px;">
                    <label for="image">Gambar Produk</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/jpg" style="display:block;width:100%;padding:10px;border:1px solid #d1d5db;border-radius:6px;">
                    @error('image')<p style="color:red;">{{ $message }}</p>@enderror
                    <small style="color:#6b7280;">Format JPG, JPEG, PNG. Maksimal 2 MB.</small>
                </div>

                <button type="submit" style="background:#2563eb;color:white;padding:10px 20px;border:0;border-radius:6px;cursor:pointer;">Simpan</button>

                <a href="{{ route('products.index') }}" style="display:inline-block;background:#6b7280;color:white;padding:10px 20px;border-radius:6px;text-decoration:none;">Kembali</a>

            </form>
        </div>
    </div>
</x-app-layout>