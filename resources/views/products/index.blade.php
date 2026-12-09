<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size:24px;font-weight:600;color:#1e293b;">Daftar Produk</h2>
    </x-slot>

    <div style="padding:24px 0;background:#fff;">
        <div style="max-width:1440px;margin:auto;padding:0 24px;">

            @if(session('success'))
                <div role="alert" style="background:#d1fae5;border:1px solid #34d399;color:#065f46;padding:16px 20px;border-radius:10px;margin-bottom:18px;">
                    {{ session('success') }}
                </div>
            @endif

            <div style="background:#f3f4f6;padding:8px;">
                <div style="background:#fff;padding:28px;border-radius:10px;box-shadow:0 1px 3px rgba(0,0,0,0.08);">

                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
                        <h3 style="font-size:20px;font-weight:600;color:#111827;">Data Produk</h3>

                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <a href="{{ route('products.create') }}" style="background:#2563eb;color:white;padding:12px 20px;border-radius:7px;text-decoration:none;font-weight:600;">
                                + Tambah Produk
                            </a>
                        @endif
                    </div>

                    <div style="width:100%;overflow-x:auto;">
                        <table style="width:100%;border-collapse:collapse;min-width:900px;color:#111827;">

                            <thead>
                                <tr style="background:#f3f4f6;">
                                    <th style="border:1px solid #e5e7eb;padding:12px;text-align:left;">No</th>
                                    <th style="border:1px solid #e5e7eb;padding:12px;text-align:left;">Nama Produk</th>
                                    <th style="border:1px solid #e5e7eb;padding:12px;text-align:left;">Deskripsi</th>
                                    <th style="border:1px solid #e5e7eb;padding:12px;text-align:left;">Harga</th>
                                    <th style="border:1px solid #e5e7eb;padding:12px;text-align:left;">Stok</th>

                                    {{-- Kolom Gambar --}}
                                    <th style="border:1px solid #e5e7eb;padding:12px;text-align:center;">Gambar Produk</th>

                                    {{-- Kolom Aksi untuk Guest dan Admin --}}
                                    <th style="border:1px solid #e5e7eb;padding:12px;text-align:center;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($products as $product)
                                    <tr>
                                        <td style="border:1px solid #e5e7eb;padding:12px;">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td style="border:1px solid #e5e7eb;padding:12px;">
                                            {{ $product->name }}
                                        </td>

                                        <td style="border:1px solid #e5e7eb;padding:12px;">
                                            {{ $product->description ?: '-' }}
                                        </td>

                                        <td style="border:1px solid #e5e7eb;padding:12px;">
                                            Rp {{ number_format($product->price,0,',','.') }}
                                        </td>

                                        <td style="border:1px solid #e5e7eb;padding:12px;">
                                            {{ $product->stock }}
                                        </td>

                                        {{-- Menampilkan Gambar Produk --}}
                                        <td style="border:1px solid #e5e7eb;padding:12px;text-align:center;">
                                            @if($product->image)
                                                <img
                                                    src="{{ asset('storage/' . $product->image) }}"
                                                    alt="{{ $product->name }}"
                                                    style="width:90px;height:90px;object-fit:contain;border-radius:6px;border:1px solid #ddd;padding:4px;margin:auto;display:block;">
                                            @else
                                                <span style="color:#9ca3af;">Tidak ada gambar</span>
                                            @endif
                                        </td>

                                        {{-- Kolom Aksi --}}
                                        <td style="border:1px solid #e5e7eb;padding:12px;text-align:center;white-space:nowrap;">

                                            {{-- Tombol Detail untuk Guest dan Admin --}}
                                            <a href="{{ route('products.show',$product) }}"
                                               style="display:inline-block;background:#2563eb;color:white;padding:7px 12px;border-radius:6px;text-decoration:none;margin-bottom:4px;">
                                                Detail
                                            </a>

                                            {{-- Tombol Edit dan Hapus khusus Admin --}}
                                            @if(auth()->check() && auth()->user()->role === 'admin')

                                                <a href="{{ route('products.edit',$product) }}"
                                                   style="display:inline-block;background:#f59e0b;color:white;padding:7px 12px;border-radius:6px;text-decoration:none;margin-bottom:4px;">
                                                    Edit
                                                </a>

                                                <form method="POST"
                                                      action="{{ route('products.destroy',$product) }}"
                                                      style="display:inline-block;margin-left:4px;"
                                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            style="background:#dc2626;color:white;padding:7px 12px;border:0;border-radius:6px;cursor:pointer;">
                                                        Hapus
                                                    </button>
                                                </form>

                                            @endif

                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="7" style="border:1px solid #e5e7eb;padding:20px;text-align:center;color:#777;">
                                            Belum ada produk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    <p style="color:#6b7280;margin-top:18px;font-size:14px;">
                        Menampilkan daftar data produk yang tersedia.
                    </p>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
