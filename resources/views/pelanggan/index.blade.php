@extends('layouts.app')
@section('title', 'Pelanggan')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <a href="/pelanggan/create" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Pelanggan</a>
    <form action="/pelanggan" method="GET" class="form-inline">
        <input type="text" name="cari" value="{{ request('cari') }}" class="form-control mr-2" placeholder="Cari nama...">
        <button class="btn btn-secondary">Cari</button>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>No</th><th>Nama</th><th>No HP</th><th>Alamat</th><th>Jumlah Sewa</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($pelanggan as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->no_hp }}</td>
                    <td>{{ $p->alamat ?? '-' }}</td>
                    <td>{{ $p->sewa->count() }}</td>
                    <td class="text-nowrap">
                        <a href="/pelanggan/edit/{{ $p->id }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="/pelanggan/{{ $p->id }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Tidak ada pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
