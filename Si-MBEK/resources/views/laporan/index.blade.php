@extends('layouts.app')

@section('title', 'Pusat Laporan')
@section('page_title', 'Pusat Laporan Bulanan')
@section('page_subtitle', 'Rekap populasi, riwayat kesehatan, serta perkawinan & kelahiran kambing')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-black text-gray-900 tracking-tight">Pusat Laporan Bulanan</h1>
        <p class="text-xs sm:text-sm text-gray-600 mt-1">
            Pilih jenis laporan bulanan yang ingin dilihat, dicetak, atau diunduh dalam format PDF.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('laporan.populasi') }}"
           class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:border-emerald-300 hover:shadow-md transition-all">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#00875a] flex items-center justify-center mb-4">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <h3 class="text-base font-bold text-gray-800 group-hover:text-[#00875a]">Rekap Populasi</h3>
            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                Jumlah populasi, komposisi ras, okupansi kandang, dan perkembangan fisik ternak.
            </p>
        </a>

        <a href="{{ route('laporan.kesehatan') }}"
           class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:border-emerald-300 hover:shadow-md transition-all">
            <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mb-4">
                <i class="fa-solid fa-file-medical"></i>
            </div>
            <h3 class="text-base font-bold text-gray-800 group-hover:text-[#00875a]">Laporan Kesehatan</h3>
            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                Kasus penyakit, diagnosa, penanganan obat/vaksin, dan tingkat kesembuhan ternak.
            </p>
        </a>

        <a href="{{ route('laporan.perkawinan') }}"
           class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:border-emerald-300 hover:shadow-md transition-all">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                <i class="fa-solid fa-baby-carriage"></i>
            </div>
            <h3 class="text-base font-bold text-gray-800 group-hover:text-[#00875a]">Perkawinan &amp; Lahir</h3>
            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                Pencatatan perkawinan, estimasi kelahiran, dan realisasi kelahiran anak kambing.
            </p>
        </a>
    </div>
</div>
@endsection
