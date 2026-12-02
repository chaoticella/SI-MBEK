@extends('layouts.app')

@section('title', 'Laporan Perkawinan & Kelahiran Bulanan')

@section('content')
<div class="space-y-5">
    @include('laporan.partials.toolbar', [
        'jenis'       => 'perkawinan',
        'title'       => 'Laporan Perkawinan & Kelahiran Bulanan',
        'subtitle'    => 'Rekapitulasi pencatatan perkawinan, estimasi melahirkan, dan realisasi kelahiran anak kambing.',
        'bulan'       => $bulan,
        'tahun'       => $tahun,
        'daftarBulan' => $daftarBulan,
        'data'        => $data,
        'filters'     => $filters,
    ])

    @include('laporan.partials.kop-surat', [
        'judulLaporan' => 'Laporan Perkawinan & Kelahiran Bulanan',
        'periodeLabel' => $data['periode']['label'],
    ])

    @include('laporan.partials.tabel-perkawinan', ['data' => $data])

    @include('laporan.partials.ttd-pengelola')
</div>
@endsection
