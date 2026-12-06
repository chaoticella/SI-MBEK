@extends('layouts.app')

@section('title', 'Data Kambing')
@section('page_title', 'Data Kambing')
@section('page_subtitle', 'Identitas utama kambing, ras, status ternak, dan penempatan kandang')

@section('content')
<div class="space-y-6">
    <!-- Header Halaman Langsung di Fitur (Bukan di Navbar) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-1">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="text-2xl">🐐</span>
                <h1 class="text-2xl font-black text-stone-900 tracking-tight">Data Kambing</h1>
            </div>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">
                Daftar seluruh kambing di peternakan beserta status dan kandang penempatannya.
            </p>
        </div>

        <a href="{{ route('kambing.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#0D4231] hover:bg-[#082E22] text-white px-5 py-2.5 rounded-xl font-bold text-xs sm:text-sm shadow-xs transition-all flex-shrink-0">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Tambah Kambing</span>
        </a>
    </div>

    <!-- Search & Filter Card -->
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs">
        <form method="GET" action="{{ route('kambing.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-3">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400 text-xs">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari kode atau ras kambing..."
                           class="w-full pl-9 pr-3 py-2 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all">
                </div>
            </div>

            <div class="sm:col-span-3">
                <select name="kandang" class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all text-stone-700">
                    <option value="">Semua Kandang</option>
                    @foreach($kandangs as $kandang)
                        <option value="{{ $kandang->id_kandang }}" @selected((string) $kandangId === (string) $kandang->id_kandang)>
                            {{ $kandang->blok_kandang }} ({{ $kandang->kategori_label }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <select name="jenis_kelamin" class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all text-stone-700">
                    <option value="">Semua Kelamin</option>
                    <option value="jantan" @selected($jenisKelamin === 'jantan')>Jantan</option>
                    <option value="betina" @selected($jenisKelamin === 'betina')>Betina</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <select name="status_ternak" class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all text-stone-700">
                    <option value="">Semua Status</option>
                    <option value="indukan" @selected($statusTernak === 'indukan')>Indukan</option>
                    <option value="anakan" @selected($statusTernak === 'anakan')>Anakan</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit"
                        class="w-full bg-[#2D2A26] hover:bg-black text-white py-2 px-4 rounded-xl text-xs sm:text-sm font-semibold transition-colors flex items-center justify-center gap-1.5 shadow-2xs">
                    <i class="fa-solid fa-filter text-xs"></i>
                    <span>Filter</span>
                </button>

                @if($search || $kandangId || $jenisKelamin || $statusTernak)
                    <a href="{{ route('kambing.index') }}"
                       title="Reset Filter"
                       class="p-2 bg-[#FAF7F2] hover:bg-[#F3EDE2] text-stone-600 border border-[#ECE5DA] rounded-xl text-xs flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>

        <p class="mt-3 text-[11px] text-stone-500">
            Menampilkan <strong class="text-stone-700">{{ $kambing->total() }}</strong> kambing
            @if($search || $kandangId || $jenisKelamin || $statusTernak)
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
                        <th class="py-3.5 px-5">ID Kambing</th>
                        <th class="py-3.5 px-5">Jenis / Ras</th>
                        <th class="py-3.5 px-5">Jenis Kelamin</th>
                        <th class="py-3.5 px-5">Tanggal Lahir</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5">Kandang</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kambing as $item)
                        @php
                            $status = $item->status_ternak;
                            $statusStyle = match ($status) {
                                'indukan' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'anakan'  => 'bg-amber-50 text-amber-700 border-amber-200',
                                default   => 'bg-blue-50 text-blue-700 border-blue-200',
                            };
                            $statusLabel = ['indukan' => 'Indukan', 'anakan' => 'Anakan', 'siap_jual' => 'Siap Jual'][$status] ?? $status;
                            $isJantan = $item->jenis_kelamin === 'jantan';
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition-colors">
                            <td class="py-3.5 px-5 font-bold text-gray-800">{{ $item->kode }}</td>

                            <td class="py-3.5 px-5 text-gray-700">{{ $item->ras_label }}</td>

                            <td class="py-3.5 px-5">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {{ $isJantan ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-pink-50 text-pink-700 border-pink-200' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $isJantan ? 'bg-blue-500' : 'bg-pink-500' }}"></span>
                                    {{ $isJantan ? 'Jantan' : 'Betina' }}
                                </span>
                            </td>

                            <td class="py-3.5 px-5 text-gray-600">
                                {{ $item->tanggal_lahir ? $item->tanggal_lahir->format('d M Y') : '-' }}
                            </td>

                            <td class="py-3.5 px-5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusStyle }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td class="py-3.5 px-5 text-gray-700">
                                {{ $item->kandang->blok_kandang ?? '-' }}
                            </td>

                            <td class="py-3.5 px-5 text-right font-medium">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('kambing.show', $item->id_kambing) }}"
                                       class="text-gray-600 hover:text-gray-900 text-xs font-semibold hover:underline">
                                        Detail
                                    </a>

                                    <a href="{{ route('kambing.edit', $item->id_kambing) }}"
                                       class="text-blue-600 hover:text-blue-800 text-xs font-semibold hover:underline">
                                        Edit
                                    </a>

                                    @if(auth()->user()->isPemilik())
                                        <form action="{{ route('kambing.destroy', $item->id_kambing) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Hapus kambing {{ $item->kode }} dari sistem?')"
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
                                <i class="fa-solid fa-paw text-4xl mb-2 text-gray-300"></i>
                                <p class="text-sm font-semibold text-gray-500">Belum ada data kambing</p>
                                <p class="text-xs text-gray-400 mt-1">Klik "Tambah Kambing" untuk mulai mencatat.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($kambing->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $kambing->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
