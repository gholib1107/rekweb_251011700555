{{-- Pertemuan 7 --}}
<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Edit Data Mahasiswa
        </h2>
    </x-slot>

    <div style="max-width:900px; margin:auto; padding:24px;">
        <div style="background:white; padding:28px; border-radius:10px;
                    box-shadow:0 1px 5px #ddd;">

            <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom:18px;">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim"
                        value="{{ old('nim', $mahasiswa->nim) }}" required
                        style="display:block; width:100%; padding:10px;
                        border:1px solid #d1d5db; border-radius:6px;">
                    @error('nim')
                        <p style="color:red;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom:18px;">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama"
                        value="{{ old('nama', $mahasiswa->nama) }}" required
                        style="display:block; width:100%; padding:10px;
                        border:1px solid #d1d5db; border-radius:6px;">
                    @error('nama')
                        <p style="color:red;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom:18px;">
                    <label for="jurusan">Jurusan</label>
                    <input type="text" id="jurusan" name="jurusan"
                        value="{{ old('jurusan', $mahasiswa->jurusan) }}" required
                        style="display:block; width:100%; padding:10px;
                        border:1px solid #d1d5db; border-radius:6px;">
                    @error('jurusan')
                        <p style="color:red;">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    style="background:#2563eb; color:white; padding:10px 20px;
                    border:0; border-radius:6px; cursor:pointer;">
                    Update
                </button>

                <a href="{{ route('mahasiswa.index') }}"
                    style="display:inline-block; background:#6b7280;
                    color:white; padding:10px 20px; border-radius:6px;
                    text-decoration:none;">
                    Kembali
                </a>
            </form>

        </div>
    </div>

</x-app-layout>
