@extends('layouts.app')

@section('title', 'Edit Perkawinan')
@section('page_title', 'Edit Data Perkawinan')
@section('page_subtitle', 'Perbarui data penjodohan, estimasi kelahiran, atau jumlah anak lahir')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-8">
        <div class="flex items-center justify-between pb-5 border-b border-gray-100 mb-6">
            <div>
                <h3 class="text-base font-bold text-gray-800">
                    Edit Perkawinan {{ $perkawinan->tanggal_kawin?->format('d M Y') }}
                </h3>
                <p class="text-xs text-gray-500 mt-0.5">Ubah data lalu simpan perubahan</p>
            </div>
            <a href="{{ route('perkawinan.index') }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition-colors">
                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('perkawinan.update', $perkawinan->id_perkawinan) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            @include('perkawinan._form', ['perkawinan' => $perkawinan, 'submitLabel' => 'Simpan Perubahan'])
        </form>
    </div>
</div>
@endsection
