@extends('layouts.app')

@section('title', 'About Mahasiswa')

@push('styles')
<style>
    .about { display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-start; }

    .about img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ccc;
        background: #eef2f7;
    }

    .about-data { flex: 1; min-width: 240px; }
    .about-data p { margin: 0; padding: 8px 0; border-bottom: 1px solid #e3e7ee; }
    .about-data p:last-child { border-bottom: 0; }
</style>
@endpush

@section('content')
    <h2>About Mahasiswa</h2>

    <div class="box about">
        <img src="{{ asset('images/gen2.jpg') }}" alt="Foto Profil">

        <div class="about-data">
            <p><strong>Nama Lengkap:</strong> Muhammad Gholib</p>
            <p><strong>NIM:</strong> 251011700555</p>
            <p><strong>Program Studi:</strong> Sistem Informasi</p>
            <p><strong>Tempat/Tanggal Lahir:</strong> Lebak - 11 November 2007</p>
            <p><strong>Email:</strong> gholib1107@gmail.com</p>
            <p><strong>No. Telepon:</strong> 085215142290</p>
        </div>
    </div>
@endsection
