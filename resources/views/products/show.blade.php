
<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size:24px;font-weight:700;color:#1e293b;">
            Detail Produk
        </h2>
    </x-slot>

    <div style="background:#f1f5f9;min-height:80vh;padding:35px 20px;">

        <div style="max-width:1000px;margin:auto;">

            {{-- Card Detail Produk --}}
            <div style="background:white;border-radius:16px;overflow:hidden;box-shadow:0 5px 20px rgba(0,0,0,0.08);">

                {{-- Header Card --}}
                <div style="background:linear-gradient(135deg,#2563eb,#1d4ed8);padding:25px 30px;color:white;">
                    <h3 style="font-size:24px;font-weight:700;">
                        {{ $product->name }}
                    </h3>

                    <p style="font-size:14px;margin-top:5px;opacity:0.9;">
                        Informasi lengkap produk
                    </p>
                </div>

                {{-- Isi Detail --}}
                <div style="display:flex;flex-wrap:wrap;gap:30px;padding:30px;">

                    {{-- Gambar Produk --}}
                    <div style="flex:1;min-width:250px;text-align:center;">
                        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:20px;">

                            @if($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    style="width:100%;max-width:350px;height:300px;object-fit:contain;border-radius:8px;">
                            @else
                                <div style="height:300px;display:flex;align-items:center;justify-content:center;color:#94a3b8;">
                                    <span>Gambar belum tersedia</span>
                                </div>
                            @endif

                        </div>

                        <p style="color:#64748b;font-size:13px;margin-top:12px;">
                            Foto Produk
                        </p>
                    </div>

                    {{-- Informasi Produk --}}
                    <div style="flex:1.3;min-width:280px;">

                        <h4 style="font-size:19px;font-weight:700;color:#1e293b;margin-bottom:20px;">
                            Informasi Produk
                        </h4>

                        {{-- Nama --}}
                        <div style="padding:15px;border-bottom:1px solid #e2e8f0;">
                            <p style="font-size:13px;color:#64748b;">Nama Produk</p>

                            <p style="font-size:17px;font-weight:600;color:#1e293b;">
                                {{ $product->name }}
                            </p>
                        </div>

                        {{-- Harga --}}
                        <div style="padding:15px;border-bottom:1px solid #e2e8f0;">
                            <p style="font-size:13px;color:#64748b;">Harga Produk</p>

                            <p style="font-size:25px;font-weight:700;color:#2563eb;">
                                Rp {{ number_format($product->price,0,',','.') }}
                            </p>
                        </div>

                        {{-- Stok --}}
                        <div style="padding:15px;border-bottom:1px solid #e2e8f0;">
                            <p style="font-size:13px;color:#64748b;">Stok Produk</p>

                            <span style="display:inline-block;background:{{ $product->stock > 0 ? '#dcfce7' : '#fee2e2' }};color:{{ $product->stock > 0 ? '#166534' : '#991b1b' }};padding:6px 14px;border-radius:20px;font-weight:600;">
                                {{ $product->stock > 0 ? $product->stock . ' Tersedia' : 'Stok Habis' }}
                            </span>
                        </div>

                        {{-- Deskripsi --}}
                        <div style="padding:15px;">
                            <p style="font-size:13px;color:#64748b;margin-bottom:8px;">
                                Deskripsi Produk
                            </p>

                            <p style="font-size:15px;color:#334155;line-height:1.8;">
                                {{ $product->description ?: 'Belum ada deskripsi produk.' }}
                            </p>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div style="padding:15px;display:flex;gap:10px;flex-wrap:wrap;">

                            {{-- Edit khusus Admin --}}
                            @if(auth()->check() && auth()->user()->role === 'admin')
                                <a href="{{ route('products.edit',$product) }}"
                                   style="background:#f59e0b;color:white;padding:11px 22px;border-radius:8px;text-decoration:none;font-weight:600;">
                                    ✏ Edit Produk
                                </a>
                            @endif

                            {{-- Kembali untuk semua pengguna --}}
                            <a href="{{ route('products.index') }}"
                               style="background:#64748b;color:white;padding:11px 22px;border-radius:8px;text-decoration:none;font-weight:600;">
                                Kembali
                            </a>

                        </div>

                    </div>
                </div>

                {{-- Footer --}}
                <div style="background:#f8fafc;border-top:1px solid #e2e8f0;padding:16px 30px;color:#64748b;font-size:13px;">
                    Halaman Detail Produk - Sistem Informasi Produk
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
