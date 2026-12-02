@extends('layouts.app')

@section('title', 'Rekap Populasi & Perkembangan Kambing')

@section('content')
<div class="space-y-5">
    @component('laporan.partials.toolbar', [
        'jenis'       => 'populasi',
        'title'       => 'Rekap Populasi & Perkembangan Kambing',
        'subtitle'    => 'Rekapitulasi jumlah populasi, komposisi ras, okupansi blok kandang, dan perkembangan bobot ternak.',
        'bulan'       => $bulan,
        'tahun'       => $tahun,
        'daftarBulan' => $daftarBulan,
        'data'        => $data,
        'filters'     => $filters,
    ])
        @slot('extraFilters')
            <div class="w-40">
                <label for="kandang_id" class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Blok Kandang</label>
                <select name="kandang_id" id="kandang_id"
                        class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080]">
                    <option value="">Semua Blok</option>
                    @foreach($data['kandangs'] as $kd)
                        <option value="{{ $kd->id_kandang }}" @selected(($filters['kandang_id'] ?? '') == $kd->id_kandang)>{{ $kd->blok_kandang }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-36">
                <label for="jenis_kelamin" class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin"
                        class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080]">
                    <option value="">Semua</option>
                    <option value="jantan" @selected(($filters['jenis_kelamin'] ?? '') === 'jantan')>Jantan</option>
                    <option value="betina" @selected(($filters['jenis_kelamin'] ?? '') === 'betina')>Betina</option>
                </select>
            </div>
        @endslot
    @endcomponent

    @include('laporan.partials.kop-surat', [
        'judulLaporan' => 'Laporan Rekapitulasi Populasi & Perkembangan Kambing',
        'periodeLabel' => $data['periode']['label'],
    ])

    @include('laporan.partials.tabel-populasi', ['data' => $data])

    @include('laporan.partials.ttd-pengelola')
</div>
@endsection
