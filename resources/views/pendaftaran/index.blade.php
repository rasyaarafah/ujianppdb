@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="hero rounded-4 p-4 mb-4">
    <h3 class="mb-1">Halo, {{ auth()->user()->name }} 👋</h3>
    <p class="mb-0">Selamat datang di Penerimaan Peserta Didik Baru online.</p>
</div>

@if (!$p)
    <div class="card p-4 text-center">
        <h5>Anda belum mengisi formulir pendaftaran</h5>
        <p class="text-muted">Lengkapi data diri untuk mendapatkan nomor pendaftaran.</p>
        <div><a href="{{ route('pendaftaran.create') }}" class="btn btn-primary">Isi Formulir PPDB</a></div>
    </div>
@else
    <div class="card p-4">
        <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <div class="text-muted small">Nomor Pendaftaran</div>
                <h4 class="mb-0">{{ $p->no_daftar }}</h4>
            </div>
            <span class="badge text-bg-warning align-self-start fs-6">{{ $p->status }}</span>
        </div>
        <table class="table table-sm mb-3">
            <tr><th width="200">Nama Lengkap</th><td>{{ $p->nama_lengkap }}</td></tr>
            <tr><th>NISN</th><td>{{ $p->nisn }}</td></tr>
            <tr><th>Jenis Kelamin</th><td>{{ $p->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
            <tr><th>TTL</th><td>{{ $p->tempat_lahir }}, {{ $p->tanggal_lahir->translatedFormat('d F Y') }}</td></tr>
            <tr><th>Alamat</th><td>{{ $p->alamat }}</td></tr>
            <tr><th>Asal Sekolah</th><td>{{ $p->asal_sekolah }}</td></tr>
            <tr><th>Nama Orang Tua/Wali</th><td>{{ $p->nama_ortu }}</td></tr>
            <tr><th>No. HP</th><td>{{ $p->no_hp }}</td></tr>
            <tr><th>Jurusan Pilihan</th><td>{{ $p->jurusan->nama }}</td></tr>
        </table>
        <div class="d-flex gap-2">
            <a href="{{ route('pendaftaran.cetak') }}" target="_blank" class="btn btn-success">Cetak Bukti</a>
            <a href="{{ route('pendaftaran.edit') }}" class="btn btn-outline-primary">Edit Data</a>
            <form method="POST" action="{{ route('pendaftaran.destroy') }}" onsubmit="return confirm('Hapus data pendaftaran?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger">Hapus</button>
            </form>
        </div>
    </div>
@endif
@endsection
