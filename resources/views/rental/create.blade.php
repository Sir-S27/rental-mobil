@extends('layouts.app')
@section('title', 'Tambah Rental')
@section('content')
<div class="row">
    <div class="col-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Input Data</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('rental.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Pelanggan</label>
                        <select name="pelanggan_id" class="form-select">
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($pelanggan as $p)
                                <option value="{{ $p->id }}" @selected(old('pelanggan_id') == $p->id)>{{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Mobil</label>
                        <select name="mobil_id" class="form-select">
                            <option value="">-- Pilih Mobil --</option>
                            @foreach ($mobil as $m)
                                <option value="{{ $m->id }}" @selected(old('mobil_id') == $m->id)>
                                    {{ $m->merk }} {{ $m->model }} - Rp {{ number_format($m->harga_sewa_harian, 0, ',', '.') }}/hari
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Tanggal Sewa</label>
                        <input type="date" name="tanggal_sewa" value="{{ old('tanggal_sewa', date('Y-m-d')) }}" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" value="{{ old('keterangan') }}" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <button type="reset" class="btn btn-danger">Reset</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection