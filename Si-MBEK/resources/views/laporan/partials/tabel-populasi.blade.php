@php $r = $data['ringkasan']; @endphp

<!-- Ringkasan KPI Populasi & Perkembangan -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 print:grid-cols-6 print:gap-2">
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Populasi Aktif</p>
        <p class="text-2xl font-black text-[#0D4231] mt-1 print:text-lg">{{ $r['total_aktif'] }} <span class="text-xs font-medium text-stone-400">Ekor</span></p>
    </div>
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Jantan / Betina</p>
        <p class="text-lg font-black text-stone-800 mt-1.5 print:text-sm">
            <span class="text-[#A3704C]">{{ $r['jantan'] }}</span> / <span class="text-[#6B9080]">{{ $r['betina'] }}</span>
        </p>
    </div>
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Indukan / Anakan</p>
        <p class="text-lg font-black text-stone-800 mt-1.5 print:text-sm">{{ $r['indukan'] }} / {{ $r['anakan'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Kelahiran Bln Ini</p>
        <p class="text-2xl font-black text-emerald-700 mt-1 print:text-lg">+{{ $r['kelahiran_bulan_ini'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Kematian Bln Ini</p>
        <p class="text-2xl font-black text-red-600 mt-1 print:text-lg">{{ $r['kematian_bulan_ini'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Rata-rata Berat</p>
        <p class="text-2xl font-black text-stone-800 mt-1 print:text-lg">{{ $r['rata_berat_badan'] }} <span class="text-xs font-medium text-stone-400">kg</span></p>
    </div>
</div>

<!-- Tabel 1 & 2: Rekap per Kandang & per Ras -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 print:grid-cols-2 print:gap-3">
    <!-- Rekap per Blok Kandang -->
    <div class="bg-white rounded-2xl border border-[#ECE5DA] shadow-2xs overflow-hidden print:rounded-lg print:border-stone-300 break-inside-avoid">
        <div class="px-5 py-3.5 bg-[#FAF7F2] border-b border-[#ECE5DA] flex items-center justify-between print:py-2 print:px-3">
            <h3 class="text-sm font-bold text-stone-900">Rekapitulasi per Blok Kandang</h3>
            <span class="text-xs font-semibold text-[#0D4231]">Okupansi: {{ $r['okupansi_persen'] }}%</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-stone-50 border-b border-[#ECE5DA] text-stone-600 uppercase text-[10px] font-bold">
                        <th class="py-2.5 px-4 print:px-2">Blok</th>
                        <th class="py-2.5 px-3">Kategori</th>
                        <th class="py-2.5 px-3 text-center">J / B</th>
                        <th class="py-2.5 px-3 text-right">Terisi / Kap.</th>
                        <th class="py-2.5 px-4 text-right print:px-2">Okupansi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECE5DA]">
                    @forelse($data['rekap_kandang'] as $kd)
                        <tr>
                            <td class="py-2.5 px-4 font-bold text-stone-800 print:px-2">{{ $kd['blok_kandang'] }}</td>
                            <td class="py-2.5 px-3 text-stone-600">{{ $kd['kategori'] }}</td>
                            <td class="py-2.5 px-3 text-center">{{ $kd['jantan'] }} / {{ $kd['betina'] }}</td>
                            <td class="py-2.5 px-3 text-right font-semibold">{{ $kd['jumlah'] }} / {{ $kd['kapasitas'] }}</td>
                            <td class="py-2.5 px-4 text-right font-bold text-[#0D4231] print:px-2">{{ $kd['okupansi'] }}%</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-stone-400">Belum ada data kandang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Rekap per Ras & Jenis Kelamin -->
    <div class="bg-white rounded-2xl border border-[#ECE5DA] shadow-2xs overflow-hidden print:rounded-lg print:border-stone-300 break-inside-avoid">
        <div class="px-5 py-3.5 bg-[#FAF7F2] border-b border-[#ECE5DA] flex items-center justify-between print:py-2 print:px-3">
            <h3 class="text-sm font-bold text-stone-900">Rekapitulasi Berdasarkan Ras</h3>
            <span class="text-xs text-stone-500">{{ $data['rekap_ras']->count() }} Jenis Ras</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-stone-50 border-b border-[#ECE5DA] text-stone-600 uppercase text-[10px] font-bold">
                        <th class="py-2.5 px-4 print:px-2">Ras Kambing</th>
                        <th class="py-2.5 px-3 text-center">Jantan</th>
                        <th class="py-2.5 px-3 text-center">Betina</th>
                        <th class="py-2.5 px-3 text-center">Indukan</th>
                        <th class="py-2.5 px-3 text-center">Anakan</th>
                        <th class="py-2.5 px-4 text-right print:px-2">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECE5DA]">
                    @forelse($data['rekap_ras'] as $ras)
                        <tr>
                            <td class="py-2.5 px-4 font-bold text-stone-800 print:px-2">{{ $ras['ras'] }}</td>
                            <td class="py-2.5 px-3 text-center">{{ $ras['jantan'] }}</td>
                            <td class="py-2.5 px-3 text-center">{{ $ras['betina'] }}</td>
                            <td class="py-2.5 px-3 text-center">{{ $ras['indukan'] }}</td>
                            <td class="py-2.5 px-3 text-center">{{ $ras['anakan'] }}</td>
                            <td class="py-2.5 px-4 text-right font-black text-[#0D4231] print:px-2">{{ $ras['total'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center text-stone-400">Belum ada data kambing.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tabel 3: Daftar Populasi & Perkembangan Berat Badan -->
<div class="bg-white rounded-2xl border border-[#ECE5DA] shadow-2xs overflow-hidden print:rounded-lg print:border-stone-300">
    <div class="px-5 py-3.5 bg-[#FAF7F2] border-b border-[#ECE5DA] flex items-center justify-between print:py-2 print:px-3">
        <h3 class="text-sm font-bold text-stone-900">Daftar Populasi &amp; Perkembangan Fisik Kambing</h3>
        <span class="text-xs text-stone-500">Total: {{ $data['daftar_kambing']->count() }} Ekor</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-stone-50 border-b border-[#ECE5DA] text-stone-600 uppercase text-[10px] font-bold">
                    <th class="py-2.5 px-4 print:px-2">No</th>
                    <th class="py-2.5 px-3">Kode</th>
                    <th class="py-2.5 px-3">Ras</th>
                    <th class="py-2.5 px-3">Kelamin</th>
                    <th class="py-2.5 px-3">Status</th>
                    <th class="py-2.5 px-3">Blok Kandang</th>
                    <th class="py-2.5 px-3 text-right">Berat Terakhir</th>
                    <th class="py-2.5 px-4 text-right print:px-2">Perkembangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#ECE5DA]">
                @forelse($data['daftar_kambing'] as $i => $k)
                    <tr class="hover:bg-[#FAF7F2]/60">
                        <td class="py-2.5 px-4 text-stone-500 print:px-2">{{ $i + 1 }}</td>
                        <td class="py-2.5 px-3 font-bold text-stone-900">{{ $k->kode }}</td>
                        <td class="py-2.5 px-3 text-stone-700">{{ $k->ras_label }}</td>
                        <td class="py-2.5 px-3 capitalize">{{ $k->jenis_kelamin }}</td>
                        <td class="py-2.5 px-3">{{ $k->status_ternak_label }}</td>
                        <td class="py-2.5 px-3">{{ $k->kandang?->blok_kandang ?? '—' }}</td>
                        <td class="py-2.5 px-3 text-right font-semibold">
                            {{ $k->berat_terakhir !== null ? number_format($k->berat_terakhir, 1, ',', '.') . ' kg' : '—' }}
                        </td>
                        <td class="py-2.5 px-4 text-right print:px-2">
                            @if($k->selisih_berat !== null)
                                <span class="font-bold {{ $k->selisih_berat >= 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                    {{ $k->selisih_berat >= 0 ? '+' : '' }}{{ number_format($k->selisih_berat, 1, ',', '.') }} kg
                                </span>
                            @else
                                <span class="text-stone-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center text-stone-400">Tidak ada data kambing untuk kriteria ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
