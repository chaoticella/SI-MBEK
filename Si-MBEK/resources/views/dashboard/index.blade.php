@extends('layouts.app')

@section('title', 'Dashboard Peternakan & Analitik')

@section('content')
@php
    $pop = $analytics['populasi'];
    $kes = $analytics['kesehatan'];
    $kel = $analytics['kelahiran'];
@endphp

<div class="space-y-6">
    <!-- Header Halaman Langsung di Konten (Bukan di Navbar) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-1">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="text-2xl">🐐</span>
                <h1 class="text-2xl font-black text-stone-900 tracking-tight">Dashboard &amp; Analitik Peternakan</h1>
            </div>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">
                Ringkasan populasi kambing, grafik tingkat kesembuhan, kelahiran bulan {{ $analytics['periode']['label'] }}, serta struktur kandang.
            </p>
        </div>

            <a href="{{ route('kandang.index') }}"
               class="px-4 py-2.5 rounded-xl bg-white hover:bg-stone-50 border border-[#ECE5DA] text-stone-700 text-xs sm:text-sm font-semibold shadow-2xs transition-all flex items-center gap-2">
                <i class="fa-solid fa-warehouse text-[#0D4231] text-xs"></i>
                <span>Data Kandang</span>
            </a>

            @if(auth()->user()->isPengelola())
                <a href="{{ route('kandang.create') }}"
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-stone-50 border border-[#ECE5DA] text-stone-700 text-xs sm:text-sm font-semibold shadow-2xs transition-all flex items-center gap-2">
                    <i class="fa-solid fa-plus text-[#0D4231] text-xs"></i>
                    <span>Tambah Blok</span>
                </a>
            @endif
    </div>

    <!-- KPI Utama Modul 4: Populasi, Kesembuhan, Kelahiran, & Kandang -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- Card 1: Total Populasi Kambing -->
        <div class="bg-white rounded-2xl border border-[#ECE5DA] p-5 shadow-2xs hover:border-[#6B9080] transition-colors">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Total Populasi Kambing</p>
                <span class="w-9 h-9 rounded-xl bg-[#E8F3EE] text-[#0D4231] flex items-center justify-center text-sm">
                    <i class="fa-solid fa-paw"></i>
                </span>
            </div>
            <div class="flex items-baseline gap-2 mt-3">
                <span class="text-3xl font-black text-[#0D4231]">{{ $pop['total'] }}</span>
                <span class="text-xs font-semibold text-stone-500">Ekor Aktif</span>
            </div>
            <div class="mt-3 pt-3 border-t border-[#F3EDE2] flex items-center justify-between text-[11px] text-stone-500">
                <span><strong class="text-[#A3704C]">{{ $pop['jantan'] }}</strong> Jantan &bull; <strong class="text-[#6B9080]">{{ $pop['betina'] }}</strong> Betina</span>
                <span>{{ $pop['indukan'] }} Indukan</span>
            </div>
        </div>

        <!-- Card 2: Tingkat Kesembuhan -->
        <div class="bg-white rounded-2xl border border-[#ECE5DA] p-5 shadow-2xs hover:border-[#6B9080] transition-colors">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Tingkat Kesembuhan</p>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-heart-circle-check"></i>
                </span>
            </div>
            <div class="flex items-baseline gap-2 mt-3">
                <span class="text-3xl font-black text-emerald-700">{{ $kes['tingkat_kesembuhan'] }}%</span>
                <span class="text-xs font-semibold text-stone-500">Recovery Rate</span>
            </div>
            <div class="mt-3 pt-3 border-t border-[#F3EDE2] flex items-center justify-between text-[11px] text-stone-500">
                <span><strong>{{ $kes['sembuh_all'] }}</strong>/{{ $kes['total_kasus_all'] }} Kasus Sembuh</span>
                @if($kes['sedang_sakit'] > 0)
                    <span class="text-red-600 font-bold">{{ $kes['sedang_sakit'] }} Masih Sakit</span>
                @else
                    <span class="text-emerald-700 font-semibold">Nihil Kasus Aktif</span>
                @endif
            </div>
        </div>

        <!-- Card 3: Kelahiran Bulan Ini -->
        <div class="bg-white rounded-2xl border border-[#ECE5DA] p-5 shadow-2xs hover:border-[#A3704C] transition-colors">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Kelahiran Bulan Ini</p>
                <span class="w-9 h-9 rounded-xl bg-amber-50 text-[#A3704C] flex items-center justify-center text-sm">
                    <i class="fa-solid fa-baby-carriage"></i>
                </span>
            </div>
            <div class="flex items-baseline gap-2 mt-3">
                <span class="text-3xl font-black text-[#A3704C]">{{ $kel['kelahiran_bulan_ini'] }}</span>
                <span class="text-xs font-semibold text-stone-500">Anak Lahir</span>
            </div>
            <div class="mt-3 pt-3 border-t border-[#F3EDE2] flex items-center justify-between text-[11px] text-stone-500">
                <span><strong>{{ $kel['perkawinan_bulan_ini'] }}</strong> Perkawinan Baru</span>
                <span>{{ $kel['estimasi_lahir_bulan_ini'] }} Menunggu Lahir</span>
            </div>
        </div>

        <!-- Card 4: Kapasitas & Blok Kandang -->
        <div class="bg-white rounded-2xl border border-[#ECE5DA] p-5 shadow-2xs hover:border-[#6B9080] transition-colors">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Okupansi Kandang</p>
                <span class="w-9 h-9 rounded-xl bg-[#FAF7F2] border border-[#ECE5DA] text-[#0D4231] flex items-center justify-center text-sm">
                    <i class="fa-solid fa-warehouse"></i>
                </span>
            </div>
            <div class="flex items-baseline gap-2 mt-3">
                <span class="text-3xl font-black text-stone-900">{{ $pop['okupansi_persen'] }}%</span>
                <span class="text-xs font-semibold text-stone-500">({{ $pop['total'] }}/{{ $totalKapasitas }} Ekor)</span>
            </div>
            <div class="mt-3 pt-3 border-t border-[#F3EDE2] flex items-center justify-between text-[11px] text-stone-500">
                <span><strong>{{ $totalKandang }}</strong> Blok Kandang</span>
                <span>{{ $kandangJantan }} J &bull; {{ $kandangBetina }} B &bull; <span class="text-red-600 font-semibold">{{ $kandangIsolasi }} Isolasi</span></span>
            </div>
        </div>
    </div>

    <!-- Row 2: Grafik Tingkat Kesembuhan & Komposisi Populasi -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Chart 1: Grafik Tingkat Kesembuhan (6 Bulan Terakhir) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-[#ECE5DA] p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-4 border-b border-[#ECE5DA]">
                    <div>
                        <h3 class="text-base font-bold text-stone-900">Grafik Tingkat Kesembuhan &amp; Kesehatan</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Tren kasus sakit, sembuh, kematian, dan persentase kesembuhan 6 bulan terakhir</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0D4231] bg-[#E8F3EE] px-3 py-1 rounded-full self-start">
                        <i class="fa-solid fa-chart-line"></i>
                        <span>{{ $kes['sembuh_bulan_ini'] }} Sembuh Bulan Ini</span>
                    </span>
                </div>
                <div class="mt-5 h-64 relative">
                    <canvas id="chartKesembuhan"></canvas>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-[#ECE5DA] flex flex-wrap items-center justify-between gap-2 text-xs text-stone-500">
                <span>Kasus di Kandang Isolasi: <strong class="text-red-600">{{ $kes['di_isolasi'] }} Ekor</strong></span>
                <span>Kematian bulan ini: <strong class="text-stone-800">{{ $kes['mati_bulan_ini'] }} Ekor</strong></span>
            </div>
        </div>

        <!-- Chart 2: Komposisi Populasi & Ras -->
        <div class="lg:col-span-5 bg-white rounded-3xl border border-[#ECE5DA] p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-[#ECE5DA]">
                    <div>
                        <h3 class="text-base font-bold text-stone-900">Komposisi Populasi Kambing</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Sebaran berdasarkan jenis kelamin &amp; status ternak</p>
                    </div>
                    <span class="text-xl">🌾</span>
                </div>

                <div class="mt-4 h-44 relative">
                    <canvas id="chartPopulasi"></canvas>
                </div>

                <!-- Ringkasan Ras Terbanyak -->
                <div class="mt-4 space-y-2">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Sebaran Ras Kambing Aktif</p>
                    @forelse($pop['per_ras']->take(4) as $ras)
                        @php $rasPct = $pop['total'] > 0 ? round(($ras['total'] / $pop['total']) * 100) : 0; @endphp
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-stone-700">{{ $ras['ras'] }}</span>
                            <div class="flex items-center gap-2 w-1/2">
                                <div class="flex-1 bg-[#FAF7F2] rounded-full h-2 overflow-hidden border border-[#ECE5DA]">
                                    <div class="bg-[#6B9080] h-full rounded-full" style="width: {{ $rasPct }}%"></div>
                                </div>
                                <span class="font-bold text-stone-800 w-10 text-right">{{ $ras['total'] }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-stone-400">Belum ada data ras kambing.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Grafik Kelahiran & Perkawinan + Distribusi Kapasitas Kandang -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Chart 3: Grafik Perkawinan & Kelahiran 6 Bulan Terakhir -->
        <div class="lg:col-span-6 bg-white rounded-3xl border border-[#ECE5DA] p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-[#ECE5DA]">
                    <div>
                        <h3 class="text-base font-bold text-stone-900">Tren Perkawinan &amp; Kelahiran</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Perbandingan pencatatan perkawinan vs anak lahir (6 bulan terakhir)</p>
                    </div>
                    <span class="text-xs font-bold text-[#A3704C] bg-[#FAF7F2] border border-[#ECE5DA] px-2.5 py-1 rounded-full">Breeding</span>
                </div>
                <div class="mt-5 h-56 relative">
                    <canvas id="chartKelahiran"></canvas>
                </div>
            </div>
        </div>

        <!-- Chart 4: Distribusi Kapasitas per Blok Kandang (Modul 1 + Okupansi Aktual) -->
        <div class="lg:col-span-6 bg-white rounded-3xl border border-[#ECE5DA] p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-[#ECE5DA]">
                    <div>
                        <h3 class="text-base font-bold text-stone-900">Okupansi &amp; Kapasitas Blok Kandang</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Jumlah penghuni aktif terhadap kapasitas maksimal per blok</p>
                    </div>
                    <div class="flex items-center gap-3 text-[11px] font-semibold">
                        <span class="flex items-center gap-1 text-stone-600"><span class="w-2.5 h-2.5 rounded-sm bg-[#6B9080]"></span>Betina</span>
                        <span class="flex items-center gap-1 text-stone-600"><span class="w-2.5 h-2.5 rounded-sm bg-[#A3704C]"></span>Jantan</span>
                        <span class="flex items-center gap-1 text-stone-600"><span class="w-2.5 h-2.5 rounded-sm bg-red-500"></span>Isolasi</span>
                    </div>
                </div>

                <div class="space-y-3.5 pt-4">
                    @forelse($pop['per_kandang']->take(5) as $item)
                        @php
                            $barColor = $item['kategori'] === 'jantan' ? 'bg-[#A3704C]' : ($item['kategori'] === 'betina' ? 'bg-[#6B9080]' : 'bg-red-500');
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs font-semibold mb-1">
                                <span class="text-stone-800">{{ $item['blok'] }} <span class="text-stone-400 font-normal">({{ ucfirst($item['kategori']) }})</span></span>
                                <span class="text-stone-600">
                                    <strong class="text-stone-900">{{ $item['terisi'] }}</strong> / {{ $item['kapasitas'] }} Ekor
                                    <span class="text-[11px] text-stone-400">({{ $item['persen'] }}%)</span>
                                </span>
                            </div>
                            <div class="w-full bg-[#FAF7F2] border border-[#ECE5DA] rounded-full h-3 overflow-hidden p-0.5">
                                <div class="{{ $barColor }} h-full rounded-full transition-all duration-500" style="width: {{ max(4, $item['persen']) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-stone-400 py-4 text-center">Belum ada data kandang.</p>
                    @endforelse
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-[#ECE5DA] flex items-center justify-between text-xs text-stone-500">
                <span>Total kapasitas: <strong class="text-stone-800">{{ $totalKapasitas }} Ekor</strong></span>
                <a href="{{ route('kandang.index') }}" class="text-[#0D4231] font-bold hover:underline">Kelola Kandang &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Shortcut Laporan Bulanan Wajib RTM (Khusus Pengelola) -->
    @if(auth()->user()->isPengelola())
    <div class="bg-white rounded-3xl border border-[#ECE5DA] p-6 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#ECE5DA]">
            <div>
                <h3 class="text-base font-bold text-stone-900">Laporan Bulanan &amp; Cetak PDF ({{ $analytics['periode']['label'] }})</h3>
                <p class="text-xs text-stone-500 mt-0.5">Akses cepat rekapitulasi resmi untuk dicetak langsung atau diunduh dalam format PDF</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
            @foreach ([
                ['populasi', 'Rekap Populasi & Perkembangan', 'Data jumlah kambing per blok, ras, status ternak, & perkembangan berat.', 'fa-layer-group', 'bg-[#E8F3EE] text-[#0D4231]'],
                ['kesehatan', 'Riwayat Kesehatan & Penyakit', 'Rekap diagnosa sakit, tingkat kesembuhan, isolasi, & kondisi fisik.', 'fa-file-medical', 'bg-red-50 text-red-700'],
                ['perkawinan', 'Perkawinan & Kelahiran Bulanan', 'Daftar perkawinan, estimasi melahirkan, & jumlah kelahiran anak.', 'fa-baby-carriage', 'bg-amber-50 text-[#A3704C]'],
            ] as [$slug, $judul, $desk, $ikon, $ikonCls])
                <div class="rounded-2xl border border-[#ECE5DA] bg-[#FAF7F2]/60 p-4 flex flex-col justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl {{ $ikonCls }} flex items-center justify-center shrink-0">
                            <i class="fa-solid {{ $ikon }}"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-stone-900">{{ $judul }}</h4>
                            <p class="text-xs text-stone-500 mt-0.5 leading-relaxed">{{ $desk }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 pt-2 border-t border-[#ECE5DA]">
                        <a href="{{ route('laporan.' . $slug) }}"
                           class="flex-1 text-center py-2 px-3 rounded-xl bg-white border border-[#ECE5DA] hover:bg-stone-50 text-xs font-bold text-stone-700 transition-colors">
                            Lihat
                        </a>
                        <a href="{{ route('laporan.cetak', $slug) }}" target="_blank"
                           class="py-2 px-3 rounded-xl bg-white border border-[#ECE5DA] hover:bg-stone-50 text-xs font-semibold text-stone-700 transition-colors"
                           title="Pratinjau Cetak">
                            <i class="fa-solid fa-print"></i>
                        </a>
                        <a href="{{ route('laporan.pdf', $slug) }}"
                           class="py-2 px-3 rounded-xl bg-[#0D4231] hover:bg-[#082E22] text-white text-xs font-bold transition-colors flex items-center gap-1.5">
                            <i class="fa-solid fa-file-pdf"></i>
                            <span>PDF</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Tabel Minimalis Struktur Blok Kandang (Modul 1) -->
    <div class="bg-white rounded-3xl border border-[#ECE5DA] shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-[#ECE5DA] flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="text-base">📋</span>
                <h4 class="font-bold text-stone-900 text-sm sm:text-base">Daftar Blok Kandang Aktif</h4>
            </div>
            <a href="{{ route('kandang.index') }}" class="text-xs font-bold text-[#0D4231] hover:text-[#165B43] flex items-center gap-1.5 transition-colors">
                <span>Lihat Semua Kandang</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-[#F5F0E6]/70 border-b border-[#ECE5DA] text-stone-600 uppercase text-[11px] font-bold tracking-wider">
                        <th class="py-3 px-5">Blok Kandang</th>
                        <th class="py-3 px-5">Kapasitas</th>
                        <th class="py-3 px-5">Kategori</th>
                        <th class="py-3 px-5">Status</th>
                        <th class="py-3 px-5">Keterangan</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECE5DA]">
                    @forelse($recentKandangs as $item)
                        <tr class="hover:bg-[#FAF7F2] transition-colors {{ $item->kategori === 'isolasi' ? 'bg-red-50/20' : '' }}">
                            <td class="py-3.5 px-5 font-bold text-stone-900">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full {{ $item->kategori === 'isolasi' ? 'bg-red-500' : ($item->kategori === 'jantan' ? 'bg-[#A3704C]' : 'bg-[#6B9080]') }}"></span>
                                    <span>{{ $item->blok_kandang }}</span>
                                    @if($item->kategori === 'isolasi')
                                        <span class="bg-red-100 text-red-700 text-[10px] font-bold px-1.5 py-0.2 rounded uppercase">Isolasi</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3.5 px-5">
                                <span class="font-black text-stone-800">{{ $item->kapasitas_maksimal }}</span>
                                <span class="text-xs text-stone-400">ekor</span>
                            </td>
                            <td class="py-3.5 px-5">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $item->kategori_badge['bg'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $item->kategori_badge['dot'] }}"></span>
                                    {{ $item->kategori_label }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5">
                                @if($item->status_aktif)
                                    <span class="inline-block bg-[#E8F3EE] text-[#0D4231] border border-[#C5E2D4] text-xs px-2.5 py-0.5 rounded-full font-semibold">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-block bg-stone-100 text-stone-600 border border-stone-200 text-xs px-2.5 py-0.5 rounded-full font-semibold">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-stone-500 text-xs max-w-xs truncate">
                                {{ $item->keterangan ?? '—' }}
                            </td>
                            <td class="py-3.5 px-5 text-right font-medium">
                                <a href="{{ route('kandang.show', $item->id) }}" class="text-[#0D4231] hover:underline mr-2 text-xs font-semibold">Detail</a>
                                @if(auth()->user()->isPengelola())
                                    <a href="{{ route('kandang.edit', $item->id) }}" class="text-[#8D5B4C] hover:underline text-xs font-semibold">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-stone-400 text-xs">
                                Belum ada data kandang yang tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    Chart.defaults.font.family = '"Plus Jakarta Sans", sans-serif';
    Chart.defaults.color = '#57534E';

    const kesembuhanData = @json($analytics['grafik_kesembuhan']);
    const kelahiranData  = @json($analytics['grafik_kelahiran']);
    const populasiStats  = @json($pop);

    // 1. Grafik Tingkat Kesembuhan (Bar + Line)
    const ctxKes = document.getElementById('chartKesembuhan');
    if (ctxKes) {
        new Chart(ctxKes, {
            data: {
                labels: kesembuhanData.map(d => d.label),
                datasets: [
                    {
                        type: 'line',
                        label: 'Tingkat Kesembuhan (%)',
                        data: kesembuhanData.map(d => d.tingkat_kesembuhan),
                        borderColor: '#0D4231',
                        backgroundColor: 'rgba(13, 66, 49, 0.1)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        pointRadius: 4,
                        pointBackgroundColor: '#0D4231',
                        yAxisID: 'y1',
                    },
                    {
                        type: 'bar',
                        label: 'Sembuh',
                        data: kesembuhanData.map(d => d.sembuh),
                        backgroundColor: '#6B9080',
                        borderRadius: 6,
                        yAxisID: 'y',
                    },
                    {
                        type: 'bar',
                        label: 'Kasus Baru',
                        data: kesembuhanData.map(d => d.kasus_baru),
                        backgroundColor: '#D97706',
                        borderRadius: 6,
                        yAxisID: 'y',
                    },
                    {
                        type: 'bar',
                        label: 'Mati',
                        data: kesembuhanData.map(d => d.mati),
                        backgroundColor: '#DC2626',
                        borderRadius: 6,
                        yAxisID: 'y',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, usePointStyle: true } }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#F3EDE2' } },
                    y1: {
                        type: 'linear',
                        position: 'right',
                        min: 0,
                        max: 100,
                        grid: { drawOnChartArea: false },
                        ticks: { callback: v => v + '%' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // 2. Grafik Komposisi Populasi (Doughnut)
    const ctxPop = document.getElementById('chartPopulasi');
    if (ctxPop) {
        new Chart(ctxPop, {
            type: 'doughnut',
            data: {
                labels: ['Jantan', 'Betina'],
                datasets: [{
                    data: [populasiStats.jantan, populasiStats.betina],
                    backgroundColor: ['#A3704C', '#6B9080'],
                    borderColor: '#FFFFFF',
                    borderWidth: 3,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, usePointStyle: true } }
                }
            }
        });
    }

    // 3. Grafik Perkawinan & Kelahiran (Bar)
    const ctxKel = document.getElementById('chartKelahiran');
    if (ctxKel) {
        new Chart(ctxKel, {
            type: 'bar',
            data: {
                labels: kelahiranData.map(d => d.label),
                datasets: [
                    {
                        label: 'Perkawinan Tercatat',
                        data: kelahiranData.map(d => d.perkawinan),
                        backgroundColor: '#0D4231',
                        borderRadius: 6,
                    },
                    {
                        label: 'Jumlah Anak Lahir',
                        data: kelahiranData.map(d => d.kelahiran),
                        backgroundColor: '#A3704C',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, usePointStyle: true } }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#F3EDE2' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
@endpush
