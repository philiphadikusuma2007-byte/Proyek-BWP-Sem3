@extends('layouts.app')
@section('title', 'Tambah Tipe Konsol')

@section('content')
<div class="card form-master">
    <form action="/tipe-konsol/store" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label>Nama Tipe</label>
                <input type="text" name="nama_tipe" class="form-control @error('nama_tipe') is-invalid @enderror" value="{{ old('nama_tipe') }}">
                @error('nama_tipe') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label>Tarif per Jam (Rp)</label>
                <input type="number" name="tarif_per_jam" class="form-control @error('tarif_per_jam') is-invalid @enderror" value="{{ old('tarif_per_jam') }}">
                @error('tarif_per_jam') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="card-footer">
            <button class="btn btn-primary">Simpan</button>
            <a href="/tipe-konsol" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
