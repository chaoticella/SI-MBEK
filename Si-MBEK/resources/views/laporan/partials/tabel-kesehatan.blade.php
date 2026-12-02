@php $r = $data['ringkasan']; @endphp

<!-- Ringkasan KPI Kesehatan Bulanan -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 print:grid-cols-6 print:gap-2">
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Total Kasus</p>
        <p class="text-2xl font-black text-stone-900 mt-1 print:text-lg">{{ $r['total_kasus'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Masih Sakit</p>
        <p class="text-2xl font-black text-amber-600 mt-1 print:text-lg">{{ $r['masih_sakit'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Di Isolasi</p>
        <p class="text-2xl font-black text-red-600 mt-1 print:text-lg">{{ $r['di_isolasi'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Sembuh</p>
        <p class="text-2xl font-black text-emerald-700 mt-1 print:text-lg">{{ $r['sembuh'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Tingkat Kesembuhan</p>
        <p class="text-2xl font-black text-[#0D4231] mt-1 print:text-lg">{{ $r['tingkat_kesembuhan'] }}%</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#ECE5DA] p-4 shadow-2xs print:rounded-lg print:p-2.5 print:border-stone-300 break-inside-avoid">
        <p class="text-[11px] font-bold text-stone-500 uppercase">Mati / Cek Fisik</p>
        <p class="text-lg font-black text-stone-800 mt-1.5 print:text-sm">
            <span class="text-red-600">{{ $r['mati'] }}</span> / {{ $r['total_cek_fisik'] }}
        </p>
    </div>
</div>

<!-- Rekap Penyakit Berdasarkan Diagnosa -->
<div class="bg-white rounded-2xl border border-[#ECE5DA] shadow-2xs overflow-hidden print:rounded-lg print:border-stone-300 break-inside-avoid">
    <div class="px-5 py-3.5 bg-[#FAF7F2] border-b border-[#ECE5DA] flex items-center justify-between print:py-2 print:px-3">
        <h3 class="text-sm font-bold text-stone-900">Rekap Penyakit Berdasarkan Diagnosa</h3>
        <span class="text-xs text-stone-500">{{ $data['rekap_diagnosa']->count() }} Jenis Diagnosa</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-stone-50 border-b border-[#ECE5DA] text-stone-600 uppercase text-[10px] font-bold">
                    <th class="py-2.5 px-4 print:px-2">Diagnosa Penyakit</th>
                    <th class="py-2.5 px-3 text-center">Jumlah Kasus</th>
                    <th class="py-2.5 px-3 text-center">Sembuh</th>
                    <th class="py-2.5 px-3 text-center">Masih Sakit</th>
                    <th class="py-2.5 px-3 text-center">Mati</th>
                    <th class="py-2.5 px-4 text-right print:px-2">Rata-rata Lama Sakit</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#ECE5DA]">
                @forelse($data['rekap_diagnosa'] as $diag)
                    <tr>
                        <td class="py-2.5 px-4 font-bold text-stone-900 print:px-2">{{ $diag['diagnosa'] }}</td>
                        <td class="py-2.5 px-3 text-center font-bold">{{ $diag['jumlah'] }}</td>
                        <td class="py-2.5 px-3 text-center text-emerald-700 font-semibold">{{ $diag['sembuh'] }}</td>
                        <td class="py-2.5 px-3 text-center text-amber-600 font-semibold">{{ $diag['sakit'] }}</td>
                        <td class="py-2.5 px-3 text-center text-red-600 font-semibold">{{ $diag['mati'] }}</td>
                        <td class="py-2.5 px-4 text-right print:px-2">{{ $diag['rata_lama_hari'] }} hari</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-6 text-center text-stone-400">Tidak ada kasus penyakit pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Detail Riwayat Penyakit Bulanan -->
<div class="bg-white rounded-2xl border border-[#ECE5DA] shadow-2xs overflow-hidden print:rounded-lg print:border-stone-300">
    <div class="px-5 py-3.5 bg-[#FAF7F2] border-b border-[#ECE5DA] flex items-center justify-between print:py-2 print:px-3">
        <h3 class="text-sm font-bold text-stone-900">Detail Riwayat Penyakit &amp; Penanganan</h3>
        <span class="text-xs text-stone-500">{{ $data['kasus_penyakit']->count() }} Catatan</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-stone-50 border-b border-[#ECE5DA] text-stone-600 uppercase text-[10px] font-bold">
                    <th class="py-2.5 px-4 print:px-2">Tgl Sakit</th>
                    <th class="py-2.5 px-3">Kambing / Kandang</th>
                    <th class="py-2.5 px-3">Diagnosa &amp; Gejala</th>
                    <th class="py-2.5 px-3">Obat / Vaksin</th>
                    <th class="py-2.5 px-3">Status Akhir</th>
                    <th class="py-2.5 px-4 text-right print:px-2">Lama</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#ECE5DA]">
                @forelse($data['kasus_penyakit'] as $p)
                    <tr>
                        <td class="py-2.5 px-4 whitespace-nowrap print:px-2">
                            <span class="font-semibold text-stone-800">{{ $p->tanggal_sakit->translatedFormat('d M Y') }}</span>
                            <span class="block text-[10px] text-stone-400">{{ $p->user?->name ?? '—' }}</span>
                        </td>
                        <td class="py-2.5 px-3">
                            <span class="font-bold text-stone-900">{{ $p->kambing?->kode ?? '-' }}</span>
                            <span class="block text-[11px] text-stone-500">{{ $p->kambing?->kandang?->blok_kandang ?? '—' }}</span>
                        </td>
                        <td class="py-2.5 px-3">
                            <span class="font-bold text-stone-800">{{ $p->diagnosa ?: 'Belum didiagnosa' }}</span>
                            <span class="block text-[11px] text-stone-500">{{ $p->gejala }}</span>
                        </td>
                        <td class="py-2.5 px-3">
                            @if(!empty($p->jenis_obat_vaksin))
                                {{ collect($p->jenis_obat_vaksin)->map(fn($o) => ($o['nama'] ?? '-') . (!empty($o['dosis']) ? ' (' . $o['dosis'] . ')' : ''))->join(', ') }}
                            @else
                                <span class="text-stone-400">—</span>
                            @endif
                        </td>
                        <td class="py-2.5 px-3 whitespace-nowrap">
                            @if($p->status === 'sembuh')
                                <span class="inline-block px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[10px]">
                                    Sembuh ({{ $p->tanggal_sembuh?->format('d/m/y') }})
                                </span>
                            @elseif($p->status === 'mati')
                                <span class="inline-block px-2 py-0.5 rounded-full bg-red-100 text-red-800 font-bold text-[10px]">
                                    Mati ({{ $p->tanggal_kematian?->format('d/m/y') }})
                                </span>
                            @else
                                <span class="inline-block px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold text-[10px]">
                                    Masih Sakit
                                </span>
                            @endif
                        </td>
                        <td class="py-2.5 px-4 text-right whitespace-nowrap print:px-2">{{ $p->lama_sakit }} hari</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-stone-400">Belum ada riwayat penyakit pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Ringkasan Pemeriksaan Kondisi Fisik -->
<div class="bg-white rounded-2xl border border-[#ECE5DA] shadow-2xs overflow-hidden print:rounded-lg print:border-stone-300">
    <div class="px-5 py-3.5 bg-[#FAF7F2] border-b border-[#ECE5DA] flex items-center justify-between print:py-2 print:px-3">
        <h3 class="text-sm font-bold text-stone-900">Rekap Pemeriksaan Kondisi Fisik ({{ $data['periode']['label'] }})</h3>
        <span class="text-xs text-stone-500">
            {{ $r['total_cek_fisik'] }} Pemeriksaan &bull; <strong class="text-red-600">{{ $r['temuan_abnormal'] }}</strong> Perhatian
        </span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-stone-50 border-b border-[#ECE5DA] text-stone-600 uppercase text-[10px] font-bold">
                    <th class="py-2.5 px-4 print:px-2">Tanggal Cek</th>
                    <th class="py-2.5 px-3">Kambing</th>
                    <th class="py-2.5 px-3 text-right">Berat</th>
                    <th class="py-2.5 px-3 text-right">Suhu</th>
                    <th class="py-2.5 px-3">Nafsu Makan</th>
                    <th class="py-2.5 px-3 text-center">BCS / FAMACHA</th>
                    <th class="py-2.5 px-4 print:px-2">Temuan / Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#ECE5DA]">
                @forelse($data['pemeriksaan_fisik'] as $kf)
                    @php $warn = $kf->peringatan(); @endphp
                    <tr>
                        <td class="py-2.5 px-4 whitespace-nowrap print:px-2">{{ $kf->tanggal_cek->translatedFormat('d M Y') }}</td>
                        <td class="py-2.5 px-3 font-bold text-stone-900">{{ $kf->kambing?->kode ?? '-' }}</td>
                        <td class="py-2.5 px-3 text-right font-semibold">{{ number_format((float) $kf->berat_badan, 1, ',', '.') }} kg</td>
                        <td class="py-2.5 px-3 text-right {{ $kf->suhuAbnormal() ? 'text-red-600 font-bold' : '' }}">{{ $kf->suhu_tubuh }}°C</td>
                        <td class="py-2.5 px-3 capitalize">{{ $kf->nafsu_makan }}</td>
                        <td class="py-2.5 px-3 text-center">{{ $kf->bcs ?? '—' }} / {{ $kf->famacha ?? '—' }}</td>
                        <td class="py-2.5 px-4 print:px-2">
                            @if(!empty($warn))
                                <span class="text-red-700 font-semibold">{{ implode(', ', $warn) }}</span>
                            @else
                                <span class="text-emerald-700 font-semibold">Normal</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-6 text-center text-stone-400">Belum ada pemeriksaan kondisi fisik pada bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
