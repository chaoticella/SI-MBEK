@php
    $queryParams = array_merge(['bulan' => $bulan, 'tahun' => $tahun], $filters ?? []);
    $actionUrl = route('laporan.' . $jenis);
@endphp

<!-- Header & Toolbar Aksi Laporan (Tersembunyi saat Print) -->
<div class="space-y-4 print:hidden">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="text-xs text-stone-500 mb-1">
    <span class="font-semibold text-[#0D4231]">{{ $data['periode']['label'] }}</span>
        </div>
            <h1 class="text-2xl font-black text-stone-900 tracking-tight">{{ $title }}</h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-0.5">{{ $subtitle ?? '' }}</p>
        </div>

        <!-- Tombol Cetak & Unduh PDF -->
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-stone-50 border border-[#ECE5DA] text-stone-700 text-xs sm:text-sm font-bold shadow-2xs transition-all cursor-pointer">
                <i class="fa-solid fa-print text-[#0D4231]"></i>
                <span>Cetak / Print</span>
            </button>

            <a href="{{ route('laporan.cetak', array_merge(['jenis' => $jenis], $queryParams)) }}" target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#FAF7F2] hover:bg-[#F3EDE2] border border-[#ECE5DA] text-stone-700 text-xs sm:text-sm font-semibold shadow-2xs transition-all">
                <i class="fa-solid fa-up-right-from-square text-xs text-[#A3704C]"></i>
                <span>Pratinjau Cetak</span>
            </a>

            <a href="{{ route('laporan.pdf', array_merge(['jenis' => $jenis], $queryParams)) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0D4231] hover:bg-[#082E22] text-white text-xs sm:text-sm font-bold shadow-xs transition-all">
                <i class="fa-solid fa-file-pdf text-amber-300"></i>
                <span>Unduh PDF</span>
            </a>
        </div>
    </div>

    <!-- Filter Periode & Parameter Tambahan -->
    <form method="GET" action="{{ $actionUrl }}"
          class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs flex flex-wrap items-end gap-3">
        <div class="w-40">
            <label for="bulan" class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Bulan</label>
            <select name="bulan" id="bulan"
                    class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080]">
                @foreach($daftarBulan as $num => $nama)
                    <option value="{{ $num }}" @selected((int) $bulan === (int) $num)>{{ $nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="w-28">
            <label for="tahun" class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Tahun</label>
            <select name="tahun" id="tahun"
                    class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080]">
                @for($y = now()->year + 1; $y >= 2023; $y--)
                    <option value="{{ $y }}" @selected((int) $tahun === $y)>{{ $y }}</option>
                @endfor
            </select>
        </div>

        @if(isset($extraFilters))
            {{ $extraFilters }}
        @endif

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="px-4 py-2 rounded-xl bg-[#2D2A26] hover:bg-black text-white text-xs sm:text-sm font-semibold transition-colors cursor-pointer">
                <i class="fa-solid fa-filter mr-1 text-xs"></i> Tampilkan
            </button>
            <a href="{{ $actionUrl }}"
               class="px-3 py-2 rounded-xl bg-[#FAF7F2] hover:bg-[#F3EDE2] border border-[#ECE5DA] text-stone-600 text-xs sm:text-sm font-semibold transition-colors">
                Bulan Ini
            </a>
        </div>
    </form>
</div>
