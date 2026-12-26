@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row">
    @foreach ([
        ['Total Mobil', \App\Models\Mobil::count(), 'primary', 'bi-car-front', '#'],
        ['Mobil Tersedia', \App\Models\Mobil::where('status', 'tersedia')->count(), 'success', 'bi-check-circle', '#'],
        ['Total Pelanggan', \App\Models\Pelanggan::count(), 'warning', 'bi-person-plus', '#'],
        ['Sedang Disewa', \App\Models\Rental::where('status', 'disewa')->count(), 'danger', 'bi-pie-chart', '#'],
    ] as [$judul, $jumlah, $warna, $ikon, $link])
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-{{ $warna }}">
            <div class="inner">
                <h3>{{ $jumlah }}</h3>
                <p>{{ $judul }}</p>
            </div>
            <i class="bi {{ $ikon }} small-box-icon" aria-hidden="true"></i>
            <a href="{{ $link }}" class="small-box-footer {{ $warna === 'warning' ? 'link-dark' : 'link-light' }} link-underline-opacity-0">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
    </div>
    @endforeach
</div>
@endsection
