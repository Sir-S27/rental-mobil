@extends('layouts.app')
@section('title', 'Edit Pelanggan')
@section('content')
<div class="card col-md-6">
    <div class="card-body">
        <form method="POST" action="{{ route('pelanggan.update', $pelanggan->id) }}">
            @csrf @method('PUT')
            <input name="kode_pelanggan" value="{{ old('kode_pelanggan', $pelanggan->kode_pelanggan) }}" class="form-control mb-2" placeholder="Kode Pelanggan">
            <input name="nama" value="{{ old('nama', $pelanggan->nama) }}" class="form-control mb-2" placeholder="Nama">
            <input name="no_hp" value="{{ old('no_hp', $pelanggan->no_hp) }}" class="form-control mb-2" placeholder="No HP">
            <textarea name="alamat" class="form-control mb-2" placeholder="Alamat">{{ old('alamat', $pelanggan->alamat) }}</textarea>
            <input name="no_ktp" value="{{ old('no_ktp', $pelanggan->no_ktp) }}" class="form-control mb-2" placeholder="No KTP (16 angka)">
            <input name="keterangan" value="{{ old('keterangan', $pelanggan->keterangan) }}" class="form-control mb-2" placeholder="Keterangan">
            <button class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection