<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }} - {{ $data['periode']['label'] }}</title>
    <style>
        @page {
            margin: 14mm 14mm 16mm 14mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
            color: #1c1917;
            line-height: 1.4;
        }
        .kop-table {
            width: 100%;
            border-bottom: 2px solid #0D4231;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .kop-brand {
            font-size: 14px;
            font-weight: bold;
            color: #0D4231;
            text-transform: uppercase;
            margin: 0;
        }
        .kop-sub {
            font-size: 8.5px;
            color: #57534e;
            margin: 2px 0 0 0;
        }
        .kop-meta {
            text-align: right;
            font-size: 8.5px;
            color: #44403c;
        }
        .doc-title {
            text-align: center;
            margin: 8px 0 12px 0;
        }
        .doc-title h1 {
            font-size: 12.5px;
            font-weight: bold;
            text-transform: uppercase;
            color: #0D4231;
            margin: 0;
        }
        .doc-title p {
            font-size: 8.5px;
            color: #57534e;
            margin: 2px 0 0 0;
        }
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 5px 0;
            margin: 0 -5px 12px -5px;
        }
        .kpi-box {
            border: 1px solid #d6d3d1;
            background-color: #faf7f2;
            padding: 7px 8px;
            border-radius: 4px;
            vertical-align: top;
        }
        .kpi-label {
            font-size: 7.5px;
            text-transform: uppercase;
            color: #57534e;
            font-weight: bold;
        }
        .kpi-value {
            font-size: 13px;
            font-weight: bold;
            color: #0D4231;
            margin-top: 3px;
        }
        .section-title {
            font-size: 10px;
            font-weight: bold;
            color: #0D4231;
            background-color: #f3ede2;
            padding: 5px 8px;
            border-left: 3px solid #0D4231;
            margin: 12px 0 6px 0;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table.data-table th {
            background-color: #0D4231;
            color: #ffffff;
            font-size: 8px;
            text-transform: uppercase;
            text-align: left;
            padding: 5px 6px;
            border: 1px solid #0D4231;
        }
        table.data-table td {
            padding: 4.5px 6px;
            border: 1px solid #d6d3d1;
            font-size: 8.5px;
            vertical-align: top;
        }
        table.data-table tr:nth-child(even) td {
            background-color: #faf7f2;
        }
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }
        .badge {
            display: inline-block;
            padding: 1.5px 5px;
            font-size: 7.5px;
            font-weight: bold;
            border-radius: 3px;
        }
        .badge-green { background-color: #dcfce7; color: #166534; }
        .badge-amber { background-color: #fef3c7; color: #92400e; }
        .badge-red { background-color: #fee2e2; color: #991b1b; }
        .ttd-table {
            width: 100%;
            margin-top: 22px;
        }
        .ttd-box {
            width: 210px;
            text-align: center;
            font-size: 9px;
        }
        .ttd-space {
            height: 46px;
        }
        .ttd-name {
            font-weight: bold;
            border-bottom: 1px solid #57534e;
            padding-bottom: 2px;
        }
        .empty-row {
            text-align: center;
            color: #78716c;
            padding: 12px !important;
        }
    </style>
</head>
<body>
    <!-- Kop Surat Resmi -->
    <table class="kop-table" cellspacing="0" cellpadding="0">
        <tr>
            <td style="width: 62%;">
                <p class="kop-brand">SI-MBEK &bull; Manajemen Peternakan Kambing</p>
                <p class="kop-sub">Sistem Informasi Manajemen, Kesehatan, Breeding &amp; Pelaporan Peternakan</p>
            </td>
            <td class="kop-meta" style="width: 38%;">
                <strong>LAPORAN BULANAN RESMI</strong><br>
                Periode: <strong>{{ $data['periode']['label'] }}</strong><br>
                Dicetak: {{ $waktuCetak->translatedFormat('d F Y, H:i') }} WIB
            </td>
        </tr>
    </table>

    <div class="doc-title">
        <h1>{{ $title }}</h1>
        <p>{{ $subtitle ?? '' }}</p>
    </div>

    @if($jenis === 'populasi')
        @php $r = $data['ringkasan']; @endphp
        <table class="kpi-table">
            <tr>
                <td class="kpi-box" style="width:17%;"><div class="kpi-label">Populasi Aktif</div><div class="kpi-value">{{ $r['total_aktif'] }} Ekor</div></td>
                <td class="kpi-box" style="width:17%;"><div class="kpi-label">Jantan / Betina</div><div class="kpi-value">{{ $r['jantan'] }} / {{ $r['betina'] }}</div></td>
                <td class="kpi-box" style="width:17%;"><div class="kpi-label">Indukan / Anakan</div><div class="kpi-value">{{ $r['indukan'] }} / {{ $r['anakan'] }}</div></td>
                <td class="kpi-box" style="width:16%;"><div class="kpi-label">Kelahiran</div><div class="kpi-value">+{{ $r['kelahiran_bulan_ini'] }}</div></td>
                <td class="kpi-box" style="width:16%;"><div class="kpi-label">Kematian</div><div class="kpi-value">{{ $r['kematian_bulan_ini'] }}</div></td>
                <td class="kpi-box" style="width:17%;"><div class="kpi-label">Rata Berat</div><div class="kpi-value">{{ $r['rata_berat_badan'] }} kg</div></td>
            </tr>
        </table>

        <div class="section-title">1. Rekapitulasi Populasi per Blok Kandang (Okupansi: {{ $r['okupansi_persen'] }}%)</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Blok Kandang</th>
                    <th>Kategori</th>
                    <th class="text-center">Jantan</th>
                    <th class="text-center">Betina</th>
                    <th class="text-right">Terisi / Kapasitas</th>
                    <th class="text-right">Okupansi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data['rekap_kandang'] as $kd)
                    <tr>
                        <td><strong>{{ $kd['blok_kandang'] }}</strong></td>
                        <td>{{ $kd['kategori'] }}</td>
                        <td class="text-center">{{ $kd['jantan'] }}</td>
                        <td class="text-center">{{ $kd['betina'] }}</td>
                        <td class="text-right">{{ $kd['jumlah'] }} / {{ $kd['kapasitas'] }} Ekor</td>
                        <td class="text-right"><strong>{{ $kd['okupansi'] }}%</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-row">Belum ada data kandang.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="section-title">2. Rekapitulasi Berdasarkan Ras Kambing</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Ras Kambing</th>
                    <th class="text-center">Jantan</th>
                    <th class="text-center">Betina</th>
                    <th class="text-center">Indukan</th>
                    <th class="text-center">Anakan</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data['rekap_ras'] as $ras)
                    <tr>
                        <td><strong>{{ $ras['ras'] }}</strong></td>
                        <td class="text-center">{{ $ras['jantan'] }}</td>
                        <td class="text-center">{{ $ras['betina'] }}</td>
                        <td class="text-center">{{ $ras['indukan'] }}</td>
                        <td class="text-center">{{ $ras['anakan'] }}</td>
                        <td class="text-right"><strong>{{ $ras['total'] }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-row">Belum ada data ras kambing.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="section-title">3. Daftar Populasi &amp; Perkembangan Berat Badan</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:5%;">No</th>
                    <th>Kode</th>
                    <th>Ras</th>
                    <th>Kelamin</th>
                    <th>Status</th>
                    <th>Kandang</th>
                    <th class="text-right">Berat Terakhir</th>
                    <th class="text-right">Selisih Berat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data['daftar_kambing'] as $i => $k)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $k->kode }}</strong></td>
                        <td>{{ $k->ras_label }}</td>
                        <td style="text-transform: capitalize;">{{ $k->jenis_kelamin }}</td>
                        <td>{{ $k->status_ternak_label }}</td>
                        <td>{{ $k->kandang?->blok_kandang ?? '—' }}</td>
                        <td class="text-right">{{ $k->berat_terakhir !== null ? number_format($k->berat_terakhir, 1, ',', '.') . ' kg' : '—' }}</td>
                        <td class="text-right">
                            @if($k->selisih_berat !== null)
                                {{ $k->selisih_berat >= 0 ? '+' : '' }}{{ number_format($k->selisih_berat, 1, ',', '.') }} kg
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty-row">Belum ada data kambing.</td></tr>
                @endforelse
            </tbody>
        </table>

    @elseif($jenis === 'kesehatan')
        @php $r = $data['ringkasan']; @endphp
        <table class="kpi-table">
            <tr>
                <td class="kpi-box" style="width:16%;"><div class="kpi-label">Total Kasus</div><div class="kpi-value">{{ $r['total_kasus'] }}</div></td>
                <td class="kpi-box" style="width:16%;"><div class="kpi-label">Masih Sakit</div><div class="kpi-value">{{ $r['masih_sakit'] }}</div></td>
                <td class="kpi-box" style="width:16%;"><div class="kpi-label">Di Isolasi</div><div class="kpi-value">{{ $r['di_isolasi'] }}</div></td>
                <td class="kpi-box" style="width:16%;"><div class="kpi-label">Sembuh</div><div class="kpi-value">{{ $r['sembuh'] }}</div></td>
                <td class="kpi-box" style="width:18%;"><div class="kpi-label">Kesembuhan</div><div class="kpi-value">{{ $r['tingkat_kesembuhan'] }}%</div></td>
                <td class="kpi-box" style="width:18%;"><div class="kpi-label">Mati / Cek Fisik</div><div class="kpi-value">{{ $r['mati'] }} / {{ $r['total_cek_fisik'] }}</div></td>
            </tr>
        </table>

        <div class="section-title">1. Rekapitulasi Kasus Berdasarkan Diagnosa</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Diagnosa Penyakit</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-center">Sembuh</th>
                    <th class="text-center">Sakit</th>
                    <th class="text-center">Mati</th>
                    <th class="text-right">Rata-rata Lama Sakit</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data['rekap_diagnosa'] as $diag)
                    <tr>
                        <td><strong>{{ $diag['diagnosa'] }}</strong></td>
                        <td class="text-center">{{ $diag['jumlah'] }}</td>
                        <td class="text-center">{{ $diag['sembuh'] }}</td>
                        <td class="text-center">{{ $diag['sakit'] }}</td>
                        <td class="text-center">{{ $diag['mati'] }}</td>
                        <td class="text-right">{{ $diag['rata_lama_hari'] }} hari</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-row">Tidak ada kasus penyakit pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="section-title">2. Detail Riwayat Penyakit &amp; Penanganan</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tgl Sakit</th>
                    <th>Kambing / Blok</th>
                    <th>Diagnosa &amp; Gejala</th>
                    <th>Obat / Vaksin</th>
                    <th>Status</th>
                    <th class="text-right">Lama</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data['kasus_penyakit'] as $p)
                    <tr>
                        <td>{{ $p->tanggal_sakit->translatedFormat('d M Y') }}</td>
                        <td><strong>{{ $p->kambing?->kode ?? '-' }}</strong><br>{{ $p->kambing?->kandang?->blok_kandang ?? '—' }}</td>
                        <td><strong>{{ $p->diagnosa ?: 'Belum didiagnosa' }}</strong><br>{{ $p->gejala }}</td>
                        <td>
                            {{ !empty($p->jenis_obat_vaksin)
                                ? collect($p->jenis_obat_vaksin)->map(fn($o) => ($o['nama'] ?? '-') . (!empty($o['dosis']) ? ' (' . $o['dosis'] . ')' : ''))->join(', ')
                                : '—' }}
                        </td>
                        <td>
                            @if($p->status === 'sembuh')
                                <span class="badge badge-green">Sembuh ({{ $p->tanggal_sembuh?->format('d/m/y') }})</span>
                            @elseif($p->status === 'mati')
                                <span class="badge badge-red">Mati ({{ $p->tanggal_kematian?->format('d/m/y') }})</span>
                            @else
                                <span class="badge badge-amber">Masih Sakit</span>
                            @endif
                        </td>
                        <td class="text-right">{{ $p->lama_sakit }} hari</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-row">Belum ada riwayat penyakit pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="section-title">3. Rekap Pemeriksaan Kondisi Fisik ({{ $data['periode']['label'] }})</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kambing</th>
                    <th class="text-right">Berat</th>
                    <th class="text-right">Suhu</th>
                    <th>Nafsu Makan</th>
                    <th class="text-center">BCS / FAMACHA</th>
                    <th>Temuan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data['pemeriksaan_fisik'] as $kf)
                    @php $warn = $kf->peringatan(); @endphp
                    <tr>
                        <td>{{ $kf->tanggal_cek->translatedFormat('d M Y') }}</td>
                        <td><strong>{{ $kf->kambing?->kode ?? '-' }}</strong></td>
                        <td class="text-right">{{ number_format((float) $kf->berat_badan, 1, ',', '.') }} kg</td>
                        <td class="text-right">{{ $kf->suhu_tubuh }}°C</td>
                        <td style="text-transform: capitalize;">{{ $kf->nafsu_makan }}</td>
                        <td class="text-center">{{ $kf->bcs ?? '—' }} / {{ $kf->famacha ?? '—' }}</td>
                        <td>{{ !empty($warn) ? implode(', ', $warn) : 'Normal' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-row">Belum ada pemeriksaan kondisi fisik bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>

    @elseif($jenis === 'perkawinan')
        @php $r = $data['ringkasan']; @endphp
        <table class="kpi-table">
            <tr>
                <td class="kpi-box" style="width:17%;"><div class="kpi-label">Perkawinan Bln Ini</div><div class="kpi-value">{{ $r['total_perkawinan'] }}</div></td>
                <td class="kpi-box" style="width:17%;"><div class="kpi-label">Total Anak Lahir</div><div class="kpi-value">{{ $r['total_anak_lahir'] }} Ekor</div></td>
                <td class="kpi-box" style="width:17%;"><div class="kpi-label">Est. Lahir Bln Ini</div><div class="kpi-value">{{ $r['estimasi_melahirkan'] }}</div></td>
                <td class="kpi-box" style="width:17%;"><div class="kpi-label">Induk Melahirkan</div><div class="kpi-value">{{ $r['indukan_melahirkan'] }}</div></td>
                <td class="kpi-box" style="width:16%;"><div class="kpi-label">Menunggu Lahir</div><div class="kpi-value">{{ $r['menunggu_melahirkan'] }}</div></td>
                <td class="kpi-box" style="width:16%;"><div class="kpi-label">Rata Anak/Induk</div><div class="kpi-value">{{ $r['rata_anak_per_induk'] }}</div></td>
            </tr>
        </table>

        <div class="section-title">1. Data Perkawinan &amp; Estimasi Kelahiran ({{ $data['periode']['label'] }})</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:5%;">No</th>
                    <th>Tanggal Kawin</th>
                    <th>Pejantan</th>
                    <th>Indukan</th>
                    <th>Estimasi Melahirkan</th>
                    <th class="text-center">Jumlah Anak</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data['semua_terkait'] as $i => $pk)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $pk->tanggal_kawin?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td><strong>{{ $pk->pejantan?->kode ?? '-' }}</strong> ({{ $pk->pejantan?->ras_label ?? '' }})</td>
                        <td><strong>{{ $pk->indukan?->kode ?? '-' }}</strong> ({{ $pk->indukan?->ras_label ?? '' }})</td>
                        <td>{{ $pk->estimasi_melahirkan?->translatedFormat('d M Y') ?? '—' }}</td>
                        <td class="text-center"><strong>{{ $pk->jumlah_anak_lahir }}</strong></td>
                        <td>
                            @if($pk->jumlah_anak_lahir > 0)
                                <span class="badge badge-green">Sudah Melahirkan</span>
                            @else
                                <span class="badge badge-amber">Menunggu Lahir</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-row">Belum ada data perkawinan pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="section-title">2. Daftar Kelahiran Anak Kambing Tercatat ({{ $data['periode']['label'] }})</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:5%;">No</th>
                    <th>Kode Kambing</th>
                    <th>Tanggal Lahir</th>
                    <th>Ras</th>
                    <th>Jenis Kelamin</th>
                    <th>Blok Kandang</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data['kelahiran_kambing'] as $i => $anak)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $anak->kode }}</strong></td>
                        <td>{{ $anak->tanggal_lahir?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td>{{ $anak->ras_label }}</td>
                        <td style="text-transform: capitalize;">{{ $anak->jenis_kelamin }}</td>
                        <td>{{ $anak->kandang?->blok_kandang ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-row">Belum ada catatan anak kambing lahir di bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    <!-- Tanda Tangan Pengelola -->
    <table class="ttd-table" cellspacing="0" cellpadding="0">
        <tr>
            <td style="width: 60%; font-size: 8px; color: #78716c; vertical-align: bottom;">
                Dokumen ini digenerate otomatis oleh SI-MBEK pada {{ $waktuCetak->translatedFormat('d F Y, H:i') }} WIB.
            </td>
            <td class="ttd-box">
                Mengetahui / Pengelola Peternakan,
                <div class="ttd-space"></div>
                <div class="ttd-name">{{ $dicetakOleh }}</div>
                <div style="font-size: 8px; color: #57534e; margin-top: 2px;">Pengelola SI-MBEK</div>
            </td>
        </tr>
    </table>
</body>
</html>
