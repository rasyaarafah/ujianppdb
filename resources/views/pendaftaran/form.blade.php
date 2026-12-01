@extends('layouts.app')
@section('title', 'Formulir PPDB')
@section('content')
@php
    $f = fn ($k) => old($k, $p?->{$k});
@endphp
<div class="card p-4">
    <h4 class="mb-3">{{ $p ? 'Edit Data Pendaftaran' : 'Formulir Pendaftaran PPDB' }}</h4>
    <form method="POST" action="{{ route($p ? 'pendaftaran.update' : 'pendaftaran.store') }}">
        @csrf
        @if ($p) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Nama Lengkap</label>
                <input name="nama_lengkap" value="{{ $f('nama_lengkap') }}" class="form-control @error('nama_lengkap') is-invalid @enderror">
                @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">NISN (10 digit)</label>
                <input name="nisn" value="{{ $f('nisn') }}" maxlength="10" class="form-control @error('nisn') is-invalid @enderror">
                @error('nisn')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                    <option value="">- pilih -</option>
                    <option value="L" @selected($f('jenis_kelamin') == 'L')>Laki-laki</option>
                    <option value="P" @selected($f('jenis_kelamin') == 'P')>Perempuan</option>
                </select>
                @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Tempat Lahir</label>
                <input name="tempat_lahir" value="{{ $f('tempat_lahir') }}" class="form-control @error('tempat_lahir') is-invalid @enderror">
                @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $p?->tanggal_lahir?->format('Y-m-d')) }}" class="form-control @error('tanggal_lahir') is-invalid @enderror">
                @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror">{{ $f('alamat') }}</textarea>
                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Asal Sekolah (SMP/MTs)</label>
                <input name="asal_sekolah" value="{{ $f('asal_sekolah') }}" class="form-control @error('asal_sekolah') is-invalid @enderror">
                @error('asal_sekolah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Orang Tua/Wali</label>
                <input name="nama_ortu" value="{{ $f('nama_ortu') }}" class="form-control @error('nama_ortu') is-invalid @enderror">
                @error('nama_ortu')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">No. HP</label>
                <input name="no_hp" value="{{ $f('no_hp') }}" class="form-control @error('no_hp') is-invalid @enderror">
                @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Jurusan Pilihan</label>
                <select name="jurusan_id" class="form-select @error('jurusan_id') is-invalid @enderror">
                    <option value="">- pilih -</option>
                    @foreach ($jurusans as $j)
                        <option value="{{ $j->id }}" @selected($f('jurusan_id') == $j->id)>{{ $j->kode }} - {{ $j->nama }}</option>
                    @endforeach
                </select>
                @error('jurusan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
