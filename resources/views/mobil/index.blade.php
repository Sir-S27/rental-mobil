@extends('layouts.app')
@section('title', 'Halaman Mobil')
@section('content')
<div class="card">
    <div class="card-body">
        <a href="{{ route('mobil.create') }}" class="btn btn-primary mb-3">Tambah Data</a>
        <form class="d-flex gap-2 mb-3">
            <input type="text" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari merk">
            <button class="btn btn-success">Cari</button>
        </form>
        <div class="table-responsive">
            <table class="table table-bordered">
                <tr><th>No</th><th>Kode</th><th>Merk</th><th>Model</th><th>Tahun</th><th>No Polisi</th><th>Harga/Hari</th><th>Status</th><th>Keterangan</th><th>Aksi</th></tr>
                @foreach ($mobil as $m)
                <tr>
                    <td>{{ $mobil->firstItem() + $loop->index }}</td>
                    <td>{{ $m->kode_mobil }}</td>
                    <td>{{ $m->merk }}</td>
                    <td>{{ $m->model }}</td>
                    <td>{{ $m->tahun }}</td>
                    <td>{{ $m->no_polisi }}</td>
                    <td>Rp {{ number_format($m->harga_sewa_harian, 0, ',', '.') }}</td>
                    <td>{{ $m->status }}</td>
                    <td>{{ $m->keterangan }}</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('mobil.edit', $m->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pen"></i></a>
                        <form method="POST" action="{{ route('mobil.delete', $m->id) }}" onsubmit="return confirm('Yakin dihapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $mobil->links() }}</div>
</div>
@endsection