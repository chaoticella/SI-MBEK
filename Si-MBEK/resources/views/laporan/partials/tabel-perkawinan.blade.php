@php $r = $data['ringkasan']; @endphp

<!-- Ringkasan KPI Perkawinan & Kelahiran -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 print:grid-cols-6 print:gap-2">
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Perkawinan Bln Ini</p>
        <p class="text-2xl font-black text-[#0D4231] mt-1 print:text-lg">{{ $r['total_perkawinan'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Total Anak Lahir</p>
        <p class="text-2xl font-black text-[#A3704C] mt-1 print:text-lg">{{ $r['total_anak_lahir'] }} <span class="text-xs font-medium text-stone-400">Ekor</span></p>
    </div>
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Est. Lahir Bln Ini</p>
        <p class="text-2xl font-black text-stone-800 mt-1 print:text-lg">{{ $r['estimasi_melahirkan'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Indukan Melahirkan</p>
        <p class="text-2xl font-black text-emerald-700 mt-1 print:text-lg">{{ $r['indukan_melahirkan'] }}</p>
    </div>
</div>

<!-- Tabel 1: Aktivitas Perkawinan & Estimasi Lahir Bulan Ini -->
<div class="bg-white rounded-2xl border border-[#ECE5DA] shadow-2xs overflow-hidden print:rounded-lg print:border-stone-300">
    <div class="px-5 py-3.5 bg-[#FAF7F2] border-b border-[#ECE5DA] flex items-center justify-between print:py-2 print:px-3">
        <h3 class="text-sm font-bold text-stone-900">Data Perkawinan &amp; Jadwal Kelahiran ({{ $data['periode']['label'] }})</h3>
        <span class="text-xs text-stone-500">{{ $data['semua_terkait']->count() }} Catatan</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-stone-50 border-b border-[#ECE5DA] text-stone-600 uppercase text-[10px] font-bold">
                    <th class="py-2.5 px-4 print:px-2">No</th>
                    <th class="py-2.5 px-3">Tanggal Kawin</th>
                    <th class="py-2.5 px-3">Pejantan</th>
                    <th class="py-2.5 px-3">Indukan</th>
                    <th class="py-2.5 px-3">Estimasi Melahirkan</th>
                    <th class="py-2.5 px-3 text-center">Jumlah Anak Lahir</th>
                    <th class="py-2.5 px-4 print:px-2">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#ECE5DA]">
                @forelse($data['semua_terkait'] as $i => $pk)
                    <tr>
                        <td class="py-2.5 px-4 text-stone-500 print:px-2">{{ $i + 1 }}</td>
                        <td class="py-2.5 px-3 font-semibold text-stone-800 whitespace-nowrap">{{ $pk->tanggal_kawin?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="py-2.5 px-3">
                            <span class="font-bold text-stone-900">{{ $pk->pejantan?->kode ?? '-' }}</span>
                            <span class="block text-[11px] text-stone-500">{{ $pk->pejantan?->ras_label ?? '' }}</span>
                        </td>
                        <td class="py-2.5 px-3">
                            <span class="font-bold text-stone-900">{{ $pk->indukan?->kode ?? '-' }}</span>
                            <span class="block text-[11px] text-stone-500">{{ $pk->indukan?->ras_label ?? '' }}</span>
                        </td>
                        <td class="py-2.5 px-3 whitespace-nowrap">{{ $pk->estimasi_melahirkan?->translatedFormat('d M Y') ?? '—' }}</td>
                        <td class="py-2.5 px-3 text-center font-black text-[#0D4231]">{{ $pk->jumlah_anak_lahir }}</td>
                        <td class="py-2.5 px-4 whitespace-nowrap print:px-2">
                            @if($pk->jumlah_anak_lahir > 0)
                                <span class="inline-block px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[10px]">Sudah Melahirkan</span>
                            @else
                                <span class="inline-block px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold text-[10px]">Menunggu Lahir</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-8 text-center text-stone-400">Belum ada catatan perkawinan atau jadwal lahir pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Tabel 2: Daftar Anak Kambing Lahir di Bulan Terpilih (Berdasarkan Tanggal Lahir) -->
<div class="bg-white rounded-2xl border border-[#ECE5DA] shadow-2xs overflow-hidden print:rounded-lg print:border-stone-300">
    <div class="px-5 py-3.5 bg-[#FAF7F2] border-b border-[#ECE5DA] flex items-center justify-between print:py-2 print:px-3">
        <h3 class="text-sm font-bold text-stone-900">Data Kelahiran Anak Kambing Tercatat ({{ $data['periode']['label'] }})</h3>
        <span class="text-xs text-stone-500">{{ $data['kelahiran_kambing']->count() }} Ekor</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-stone-50 border-b border-[#ECE5DA] text-stone-600 uppercase text-[10px] font-bold">
                    <th class="py-2.5 px-4 print:px-2">No</th>
                    <th class="py-2.5 px-3">Kode Kambing</th>
                    <th class="py-2.5 px-3">Tanggal Lahir</th>
                    <th class="py-2.5 px-3">Ras</th>
                    <th class="py-2.5 px-3">Jenis Kelamin</th>
                    <th class="py-2.5 px-4 print:px-2">Blok Kandang</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#ECE5DA]">
                @forelse($data['kelahiran_kambing'] as $i => $anak)
                    <tr>
                        <td class="py-2.5 px-4 text-stone-500 print:px-2">{{ $i + 1 }}</td>
                        <td class="py-2.5 px-3 font-bold text-stone-900">{{ $anak->kode }}</td>
                        <td class="py-2.5 px-3">{{ $anak->tanggal_lahir?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="py-2.5 px-3">{{ $anak->ras_label }}</td>
                        <td class="py-2.5 px-3 capitalize">{{ $anak->jenis_kelamin }}</td>
                        <td class="py-2.5 px-4 print:px-2">{{ $anak->kandang?->blok_kandang ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-6 text-center text-stone-400">Belum ada data anak kambing dengan tanggal lahir di bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
