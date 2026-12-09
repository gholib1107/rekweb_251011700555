
{{-- Pertemuan 7 --}}
<x-app-layout>

    <x-slot name="header">
        <h2 style="font-size: 24px; font-weight: 600; color: #1e293b;">
            Daftar Mahasiswa
        </h2>
    </x-slot>

    <div style="padding: 24px 0; background: #fff;">
        <div style="max-width: 1440px; margin: auto; padding: 0 24px;">

            {{-- Notifikasi sukses --}}
            @if(session('success'))
                <div role="alert"
                    style="background: #d1fae5;
                    border: 1px solid #34d399;
                    color: #065f46;
                    padding: 16px 20px;
                    border-radius: 10px;
                    margin-bottom: 18px;">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Kontainer tabel --}}
            <div style="background: #f3f4f6; padding: 8px;">
                <div style="background: #fff;
                    padding: 28px;
                    border-radius: 10px;
                    box-shadow: 0 1px 3px rgba(0,0,0,0.08);">

                    {{-- Judul dan tombol tambah --}}
                    <div style="display: flex;
                        justify-content: space-between;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 12px;
                        margin-bottom: 24px;">

                        <h3 style="font-size: 20px;
                            font-weight: 600;
                            color: #111827;">
                            Data Mahasiswa
                        </h3>

                        {{-- Tombol tambah hanya untuk Admin --}}
                        @if (strtolower(auth()->user()->role ?? '') === 'admin')
                            <a href="{{ route('mahasiswa.create') }}"
                                style="background: #2563eb;
                                color: white;
                                padding: 12px 20px;
                                border-radius: 7px;
                                text-decoration: none;
                                font-weight: 600;">
                                + Tambah Mahasiswa
                            </a>
                        @endif
                    </div>

                    {{-- Tabel responsif --}}
                    <div style="width: 100%; overflow-x: auto;">
                        <table style="width: 100%;
                            border-collapse: collapse;
                            min-width: 700px;
                            color: #111827;">

                            <thead>
                                <tr style="background: #f3f4f6;">
                                    <th style="border: 1px solid #e5e7eb;
                                        padding: 12px; text-align: left;">
                                        No
                                    </th>

                                    <th style="border: 1px solid #e5e7eb;
                                        padding: 12px; text-align: left;">
                                        NIM
                                    </th>

                                    <th style="border: 1px solid #e5e7eb;
                                        padding: 12px; text-align: left;">
                                        Nama
                                    </th>

                                    <th style="border: 1px solid #e5e7eb;
                                        padding: 12px; text-align: left;">
                                        Jurusan
                                    </th>

                                    {{-- Kolom Aksi hanya untuk Admin --}}
                                    @if (strtolower(auth()->user()->role ?? '') === 'admin')
                                        <th style="border: 1px solid #e5e7eb;
                                            padding: 12px; text-align: center;">
                                            Aksi
                                        </th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($mahasiswa as $mhs)
                                    <tr>
                                        <td style="border: 1px solid #e5e7eb;
                                            padding: 12px;">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td style="border: 1px solid #e5e7eb;
                                            padding: 12px;">
                                            {{ $mhs->nim }}
                                        </td>

                                        <td style="border: 1px solid #e5e7eb;
                                            padding: 12px;">
                                            {{ $mhs->nama }}
                                        </td>

                                        <td style="border: 1px solid #e5e7eb;
                                            padding: 12px;">
                                            {{ $mhs->jurusan }}
                                        </td>

                                        {{-- Tombol Edit dan Hapus hanya untuk Admin --}}
                                        @if (strtolower(auth()->user()->role ?? '') === 'admin')
                                            <td style="border: 1px solid #e5e7eb;
                                                padding: 10px;
                                                text-align: center;
                                                white-space: nowrap;">

                                                <a href="{{ route('mahasiswa.edit', $mhs->id) }}"
                                                    style="display: inline-block;
                                                    background: #f59e0b;
                                                    color: white;
                                                    padding: 7px 15px;
                                                    border-radius: 5px;
                                                    text-decoration: none;
                                                    font-size: 13px;
                                                    font-weight: 600;
                                                    margin-right: 5px;">
                                                    Edit
                                                </a>

                                                <form
                                                    action="{{ route('mahasiswa.destroy', $mhs->id) }}"
                                                    method="POST"
                                                    style="display: inline;"
                                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        style="background: #dc2626;
                                                        color: white;
                                                        padding: 7px 15px;
                                                        border: none;
                                                        border-radius: 5px;
                                                        cursor: pointer;
                                                        font-size: 13px;
                                                        font-weight: 600;">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ strtolower(auth()->user()->role ?? '') === 'admin' ? 5 : 4 }}"
                                            style="border: 1px solid #e5e7eb;
                                            padding: 24px;
                                            text-align: center;
                                            color: #6b7280;">
                                            Belum ada data mahasiswa.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>
