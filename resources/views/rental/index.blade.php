@extends('layouts.app')
@section('title', 'Halaman Rental')
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Rental</h3>
    </div>
    <div class="card-body">
        <a href="{{ route('rental.create') }}" class="btn btn-primary mb-3">Tambah Data</a>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th><th>Pelanggan</th><th>Mobil</th><th>Petugas</th><th>Tgl Sewa</th>
                        <th>Tgl Kembali</th><th>Hari</th><th>Total</th><th>Keterangan</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rental as $r)
                    <tr>
                        <td>{{ $rental->firstItem() + $loop->index }}</td>
                        <td>{{ $r->pelanggan->nama }}</td>
                        <td>{{ $r->mobil->merk }} {{ $r->mobil->model }}</td>
                        <td>{{ $r->user->nama }}</td>
                        <td>{{ $r->tanggal_sewa }}</td>
                        <td>{{ $r->tanggal_kembali }}</td>
                        <td>{{ $r->total_hari }}</td>
                        <td>Rp {{ number_format($r->total_bayar, 0, ',', '.') }}</td>
                        <td>{{ $r->keterangan }}</td>
                        <td>
                            @if ($r->status === 'disewa')
                            <form method="POST" action="{{ route('rental.selesai', $r->id) }}">
                                @csrf @method('PUT')
                                <button type="submit" class="btn btn-success btn-sm">Selesaikan</button>
                            </form>
                            @else
                            Selesai
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $rental->links() }}</div>
</div>
@endsection 