@extends('layouts.app')

@section('title', 'Detail Perkawinan')
@section('page_title', 'Detail Perkawinan')
@section('page_subtitle', 'Informasi penjodohan, estimasi kelahiran, dan jumlah anak lahir')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-8">
        <div class="flex items-center justify-between pb-5 border-b border-gray-100 mb-6">
            <h3 class="text-base font-bold text-gray-800">Data Perkawinan</h3>
            <div class="flex items-center gap-2">
                @if(auth()->user()->isPengelola())
                    <a href="{{ route('perkawinan.edit', $perkawinan->id) }}"
                       class="px-3 py-1.5 rounded-xl bg-[#00875a] hover:bg-[#00734c] text-white text-xs font-semibold transition-colors">
                        Edit
                    </a>
                @endif
                <a href="{{ route('perkawinan.index') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition-colors">
                    <i class="fa-solid fa-arrow-left text-[11px]"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4 text-sm">
            <div>
                <dt class="text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal Kawin</dt>
                <dd class="mt-1 font-semibold text-gray-800">{{ $perkawinan->tanggal_kawin?->translatedFormat('d M Y') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-bold text-gray-500 uppercase tracking-wider">Estimasi Melahirkan</dt>
                <dd class="mt-1 text-gray-800">{{ $perkawinan->estimasi_melahirkan?->translatedFormat('d M Y') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-bold text-gray-500 uppercase tracking-wider">Pejantan</dt>
                <dd class="mt-1 text-gray-800">
                    <a href="{{ route('kambing.show', $perkawinan->pejantan_id) }}" class="font-semibold text-[#00875a] hover:underline">
                        {{ $perkawinan->pejantan?->kode ?? '-' }}
                    </a>
                    <span class="text-gray-500"> &bull; {{ $perkawinan->pejantan?->ras_label }}</span>
                </dd>
            </div>
            <div>
                <dt class="text-xs font-bold text-gray-500 uppercase tracking-wider">Indukan</dt>
                <dd class="mt-1 text-gray-800">
                    <a href="{{ route('kambing.show', $perkawinan->indukan_id) }}" class="font-semibold text-[#00875a] hover:underline">
                        {{ $perkawinan->indukan?->kode ?? '-' }}
                    </a>
                    <span class="text-gray-500"> &bull; {{ $perkawinan->indukan?->ras_label }}</span>
                </dd>
            </div>
            <div>
                <dt class="text-xs font-bold text-gray-500 uppercase tracking-wider">Jumlah Anak Lahir</dt>
                <dd class="mt-1 text-gray-800">{{ $perkawinan->jumlah_anak_lahir }} ekor</dd>
            </div>
            <div>
                <dt class="text-xs font-bold text-gray-500 uppercase tracking-wider">Status</dt>
                <dd class="mt-1">
                    @if($perkawinan->jumlah_anak_lahir > 0)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border bg-emerald-50 text-emerald-700 border-emerald-200">
                            Sudah Melahirkan
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border bg-amber-50 text-amber-700 border-amber-200">
                            Menunggu Lahir
                        </span>
                    @endif
                </dd>
            </div>
        </dl>
    </div>
</div>
@endsection
