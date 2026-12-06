@extends('layouts.app')

@section('title', 'Tambah Perkawinan')
@section('page_title', 'Tambah Data Perkawinan')
@section('page_subtitle', 'Catat penjodohan pejantan dan indukan beserta estimasi kelahiran')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-8">
        <div class="flex items-center justify-between pb-5 border-b border-gray-100 mb-6">
            <div>
                <h3 class="text-base font-bold text-gray-800">Formulir Data Perkawinan</h3>
                <p class="text-xs text-gray-500 mt-0.5">Pilih pejantan dan indukan yang akan dijodohkan</p>
            </div>
            <a href="{{ route('perkawinan.index') }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition-colors">
                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('perkawinan.store') }}" method="POST" class="space-y-5">
            @csrf
            @include('perkawinan._form', ['perkawinan' => null, 'submitLabel' => 'Simpan Perkawinan'])
        </form>
    </div>
</div>
@endsection
