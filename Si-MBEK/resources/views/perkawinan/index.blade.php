@extends('layouts.app')

@section('title', 'Data Perkawinan')
@section('page_title', 'Data Perkawinan')
@section('page_subtitle', 'Riwayat perkawinan, penjodohan, tanggal melahirkan, dan litter size')

@section('content')
<div class="space-y-6">
    <!-- Header Halaman Langsung di Fitur (Bukan di Navbar) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-1">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="text-2xl">🐐</span>
                <h1 class="text-2xl font-black text-stone-900 tracking-tight">Data Perkawinan</h1>
            </div>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">
                Riwayat perkawinan, penjodohan, tanggal melahirkan, dan litter size.
            </p>
        </div>

        @if(auth()->user()->isPegawai())
            <a href="{{ route('perkawinan.create') }}" 
               class="inline-flex items-center justify-center gap-2 bg-[#0D4231] hover:bg-[#082E22] text-white px-5 py-2.5 rounded-xl font-bold text-xs sm:text-sm shadow-xs transition-all flex-shrink-0">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah Perkawinan</span>
            </a>
        @endif
    </div>

    <!-- Search & Filter Card -->
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs">
        <form method="GET" action="{{ route('perkawinan.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-3">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400 text-xs">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari kode atau ras pejantan/betina..."
                           class="w-full pl-9 pr-3 py-2 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all">
                </div>
            </div>

            <div class="sm:col-span-3">
                <select name="id_pejantan" class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all text-stone-700">
                    <option value="">Semua Pejantan</option>
                    @foreach($pejantans as $kambing)
                        <option value="{{ $kambing->id_kambing }}" @selected((string) $idPejantan === (string) $kambing->id_kambing)>
                            {{ $kambing->kode }} &bull; {{ $kambing->ras_label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-3">
                <select name="id_betina" class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all text-stone-700">
                    <option value="">Semua Betina / Indukan</option>
                    @foreach($betinas as $kambing)
                        <option value="{{ $kambing->id_kambing }}" @selected((string) $idBetina === (string) $kambing->id_kambing)>
                            {{ $kambing->kode }} &bull; {{ $kambing->ras_label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-3">
                <select name="status" class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all text-stone-700">
                    <option value="">Semua Status Kelahiran</option>
                    <option value="sudah" @selected($status === 'sudah')>Sudah Melahirkan</option>
                    <option value="menunggu" @selected($status === 'menunggu')>Menunggu Lahir</option>
                </select>
            </div>

            <div class="sm:col-span-3">
                <label for="dari" class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Tanggal Kawin Dari</label>
                <input type="date" name="dari" id="dari" value="{{ $dari }}" max="{{ now()->format('Y-m-d') }}"
                       class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all text-stone-700">
            </div>

            <div class="sm:col-span-3">
                <label for="sampai" class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Sampai</label>
                <input type="date" name="sampai" id="sampai" value="{{ $sampai }}" max="{{ now()->format('Y-m-d') }}"
                       class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all text-stone-700">
            </div>

            <div class="sm:col-span-6 flex items-center justify-end gap-2">
                <button type="submit"
                        class="bg-[#2D2A26] hover:bg-black text-white py-2 px-6 rounded-xl text-xs sm:text-sm font-semibold transition-colors flex items-center justify-center gap-1.5 shadow-2xs">
                    <i class="fa-solid fa-filter text-xs"></i>
                    <span>Filter</span>
                </button>

                @if($search || $status || $idPejantan || $idBetina || $dari || $sampai)
                    <a href="{{ route('perkawinan.index') }}"
                       title="Reset Filter"
                       class="p-2 bg-[#FAF7F2] hover:bg-[#F3EDE2] text-stone-600 border border-[#ECE5DA] rounded-xl text-xs flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>

        <p class="mt-3 text-[11px] text-stone-500">
            Menampilkan <strong class="text-stone-700">{{ $perkawinan->total() }}</strong> data perkawinan
            @if($search || $status || $idPejantan || $idBetina || $dari || $sampai)
                sesuai filter yang dipilih
            @endif
            .
        </p>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-100 text-gray-500 uppercase text-[11px] font-bold tracking-wider">
                        <th class="py-3.5 px-5">Tanggal Kawin</th>
                        <th class="py-3.5 px-5">Pejantan</th>
                        <th class="py-3.5 px-5">Betina</th>
                        <th class="py-3.5 px-5">Tanggal Melahirkan</th>
                        <th class="py-3.5 px-5 text-center">Litter Size</th>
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
                                <p class="font-bold text-gray-800">{{ $item->betina?->kode ?? '-' }}</p>
                                <p class="text-[11px] text-gray-500">{{ $item->betina?->ras_label }}</p>
                            </td>

                            <td class="py-3.5 px-5 text-gray-600 whitespace-nowrap">
                                {{ $item->tanggal_melahirkan?->translatedFormat('d M Y') ?? '-' }}
                            </td>

                            <td class="py-3.5 px-5 text-center font-bold text-gray-800">
                                {{ $item->litter_size ?? '—' }}
                            </td>

                            <td class="py-3.5 px-5">
                                @if($item->tanggal_melahirkan)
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
                                    <a href="{{ route('perkawinan.show', $item->id_perkawinan) }}"
                                       class="text-gray-600 hover:text-gray-900 text-xs font-semibold hover:underline">
                                        Detail
                                    </a>

                                    @if(auth()->user()->isPegawai())
                                        <a href="{{ route('perkawinan.edit', $item->id_perkawinan) }}"
                                           class="text-blue-600 hover:text-blue-800 text-xs font-semibold hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('perkawinan.destroy', $item->id_perkawinan) }}" method="POST" class="inline">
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
