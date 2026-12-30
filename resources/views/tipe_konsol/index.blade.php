@extends('layouts.app')
@section('title', 'Tipe Konsol')

@section('content')
<a href="/tipe-konsol/create" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Tambah Tipe</a>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>No</th><th>Tipe</th><th>Tarif per Jam</th><th>Jumlah Konsol</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach ($tipe as $t)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $t->nama_tipe }}</td>
                    <td>Rp {{ number_format($t->tarif_per_jam, 0, ',', '.') }}</td>
                    <td>{{ $t->konsol->count() }}</td>
                    <td>
                        <a href="/tipe-konsol/edit/{{ $t->id }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="/tipe-konsol/{{ $t->id }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tipe ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
