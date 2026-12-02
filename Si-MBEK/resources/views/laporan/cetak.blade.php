<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak {{ $title }} &bull; SI-MBEK</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            @page { size: A4; margin: 12mm; }
            body {
                background: #FFFFFF !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body class="bg-stone-100 text-stone-900 antialiased print:bg-white">
    <!-- Action Bar (Hanya tampil di layar, hilang saat diprint) -->
    <div class="print:hidden sticky top-0 z-20 bg-white border-b border-stone-200 px-6 py-3 flex flex-wrap items-center justify-between gap-3 shadow-xs">
        <div class="flex items-center gap-3">
            <a href="{{ route('laporan.' . $jenis, ['bulan' => $data['periode']['bulan'], 'tahun' => $data['periode']['tahun']]) }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-stone-200 text-xs font-semibold text-stone-600 hover:bg-stone-50">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            <span class="text-xs font-bold text-stone-700">Pratinjau Cetak: {{ $title }} ({{ $data['periode']['label'] }})</span>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0D4231] hover:bg-[#082E22] text-white text-xs font-bold cursor-pointer">
                <i class="fa-solid fa-print"></i> Print / Simpan PDF Browser
            </button>
            <a href="{{ route('laporan.pdf', ['jenis' => $jenis, 'bulan' => $data['periode']['bulan'], 'tahun' => $data['periode']['tahun']]) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#A3704C] hover:bg-[#8D5B4C] text-white text-xs font-bold">
                <i class="fa-solid fa-file-pdf"></i> Unduh File PDF
            </a>
        </div>
    </div>

    <!-- Lembar Kertas A4 -->
    <div class="max-w-5xl mx-auto my-6 bg-white p-8 rounded-2xl shadow-sm border border-stone-200 space-y-5 print:my-0 print:p-0 print:border-0 print:shadow-none print:max-w-none">
        @include('laporan.partials.kop-surat', [
            'judulLaporan' => $title,
            'periodeLabel' => $data['periode']['label'],
            'alwaysShow'   => true,
        ])

        @include($partial, ['data' => $data])

        @include('laporan.partials.ttd-pengelola', [
            'alwaysShow'  => true,
            'dicetakOleh' => $dicetakOleh,
        ])
    </div>
</body>
</html>
