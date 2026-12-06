@extends('layouts.app')

@section('title', 'Data Perkawinan')
@section('page_title', 'Data Perkawinan')
@section('page_subtitle', 'Riwayat perkawinan, penjodohan, estimasi kelahiran, dan jumlah anak lahir')

@section('content')
<div class="space-y-6">
    <!-- Description & Action Button Row -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <p class="text-xs sm:text-sm text-gray-600">
            Daftar seluruh pencatatan perkawinan kambing beserta estimasi kelahiran dan jumlah anak lahir.
        </p>

        @if(auth()->user()->isPengelola())
            <a href="{{ route('perkawinan.create') }}"
               class="inline-flex items-center justify-center gap-2 bg-[#00875a] hover:bg-[#00734c] text-white px-5 py-2.5 rounded-xl font-bold text-xs sm:text-sm shadow-sm transition-all flex-shrink-0">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah Perkawinan</span>
            </a>
        @endif
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-100 text-gray-500 uppercase text-[11px] font-bold tracking-wider">
                        <th class="py-3.5 px-5">Tanggal Kawin</th>
                        <th class="py-3.5 px-5">Pejantan</th>
                        <th class="py-3.5 px-5">Indukan</th>
                        <th class="py-3.5 px-5">Estimasi Melahirkan</th>
                        <th class="py-3.5 px-5 text-center">Jumlah Anak</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($perkawinan as $item)
                        <tr class="hover:bg-gray-50/70 transition-colors">
                            <td class="py-3.5 px-5 font-semibold text-gray-800 whitespace-nowrap">
                                {{ $item->tanggal_kawin?->translatedFormat('d M Y') ?? '-' }}
                            </td>

                            <td class="py-3.5 px-5">
                                <p class="font-bold text-gray-800">{{ $item->pejantan?->kode ?? '-' }}</p>
                                <p class="text-[11px] text-gray-500">{{ $item->pejantan?->ras_label }}</p>
                            </td>

                            <td class="py-3.5 px-5">
                                <p class="font-bold text-gray-800">{{ $item->indukan?->kode ?? '-' }}</p>
                                <p class="text-[11px] text-gray-500">{{ $item->indukan?->ras_label }}</p>
                            </td>

                            <td class="py-3.5 px-5 text-gray-600 whitespace-nowrap">
                                {{ $item->estimasi_melahirkan?->translatedFormat('d M Y') ?? '-' }}
                            </td>

                            <td class="py-3.5 px-5 text-center font-bold text-gray-800">
                                {{ $item->jumlah_anak_lahir }}
                            </td>

                            <td class="py-3.5 px-5">
                                @if($item->jumlah_anak_lahir > 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border bg-emerald-50 text-emerald-700 border-emerald-200">
                                        Sudah Melahirkan
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border bg-amber-50 text-amber-700 border-amber-200">
                                        Menunggu Lahir
                                    </span>
                                @endif
                            </td>

                            <td class="py-3.5 px-5 text-right font-medium">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('perkawinan.show', $item->id) }}"
                                       class="text-gray-600 hover:text-gray-900 text-xs font-semibold hover:underline">
                                        Detail
                                    </a>

                                    @if(auth()->user()->isPengelola())
                                        <a href="{{ route('perkawinan.edit', $item->id) }}"
                                           class="text-blue-600 hover:text-blue-800 text-xs font-semibold hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('perkawinan.destroy', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Hapus data perkawinan ini dari sistem?')"
                                                    class="text-red-500 hover:text-red-700 text-xs font-semibold hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400 text-xs">
                                <i class="fa-solid fa-heart-pulse text-4xl mb-2 text-gray-300"></i>
                                <p class="text-sm font-semibold text-gray-500">Belum ada data perkawinan</p>
                                <p class="text-xs text-gray-400 mt-1">Klik "Tambah Perkawinan" untuk mulai mencatat.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($perkawinan->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $perkawinan->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
