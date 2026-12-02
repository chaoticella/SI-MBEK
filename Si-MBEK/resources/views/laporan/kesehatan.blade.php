@extends('layouts.app')

@section('title', 'Laporan Riwayat Kesehatan & Penyakit Bulanan')

@section('content')
<div class="space-y-5">
    @component('laporan.partials.toolbar', [
        'jenis'       => 'kesehatan',
        'title'       => 'Laporan Riwayat Kesehatan & Penyakit Bulanan',
        'subtitle'    => 'Rekap diagnosa penyakit, tingkat kesembuhan, penanganan obat/vaksin, dan pemantauan kondisi fisik.',
        'bulan'       => $bulan,
        'tahun'       => $tahun,
        'daftarBulan' => $daftarBulan,
        'data'        => $data,
        'filters'     => $filters,
    ])
        @slot('extraFilters')
            <div class="w-40">
                <label for="status" class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Status Kasus</label>
                <select name="status" id="status"
                        class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080]">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Penyakit::STATUS as $k => $lbl)
                        <option value="{{ $k }}" @selected(($filters['status'] ?? '') === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        @endslot
    @endcomponent

    @include('laporan.partials.kop-surat', [
        'judulLaporan' => 'Laporan Riwayat Kesehatan & Penyakit Bulanan',
        'periodeLabel' => $data['periode']['label'],
    ])

    @include('laporan.partials.tabel-kesehatan', ['data' => $data])

    @include('laporan.partials.ttd-pengelola')
</div>
@endsection
