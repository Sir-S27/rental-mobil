@extends('layouts.app')
@section('title', 'Tambah Pelanggan')
@section('content')
<div class="card col-md-6">
    <div class="card-body">
        <form method="POST" action="{{ route('pelanggan.store') }}">
            @csrf
            <input name="kode_pelanggan" value="{{ old('kode_pelanggan') }}" class="form-control mb-2" placeholder="Kode Pelanggan">
            <input name="nama" value="{{ old('nama') }}" class="form-control mb-2" placeholder="Nama">
            <input name="no_hp" value="{{ old('no_hp') }}" class="form-control mb-2" placeholder="No HP">
            <textarea name="alamat" class="form-control mb-2" placeholder="Alamat">{{ old('alamat') }}</textarea>
            <input name="no_ktp" value="{{ old('no_ktp') }}" class="form-control mb-2" placeholder="No KTP (16 angka)">
            <input name="keterangan" value="{{ old('keterangan') }}" class="form-control mb-2" placeholder="Keterangan">
            <button class="btn btn-primary">Submit</button>
            <button type="reset" class="btn btn-danger">Reset</button>
        </form>
    </div>
</div>
@endsection