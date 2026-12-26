@extends('layouts.app')
@section('title', 'Tambah Mobil')
@section('content')
<div class="card col-md-6">
    <div class="card-body">
        <form method="POST" action="{{ route('mobil.store') }}">
            @csrf
            <input name="kode_mobil" value="{{ old('kode_mobil') }}" class="form-control mb-2" placeholder="Kode Mobil">
            <input name="merk" value="{{ old('merk') }}" class="form-control mb-2" placeholder="Merk">
            <input name="model" value="{{ old('model') }}" class="form-control mb-2" placeholder="Model">
            <input type="number" name="tahun" value="{{ old('tahun') }}" class="form-control mb-2" placeholder="Tahun">
            <input name="no_polisi" value="{{ old('no_polisi') }}" class="form-control mb-2" placeholder="No Polisi">
            <input type="number" name="harga_sewa_harian" value="{{ old('harga_sewa_harian') }}" class="form-control mb-2" placeholder="Harga per Hari">
            <input name="keterangan" value="{{ old('keterangan') }}" class="form-control mb-2" placeholder="Keterangan">
            <button class="btn btn-primary">Submit</button>
            <button type="reset" class="btn btn-danger">Reset</button>
        </form>
    </div>
</div>
@endsection