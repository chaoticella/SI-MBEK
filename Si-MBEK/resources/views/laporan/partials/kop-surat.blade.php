<!-- Kop Surat Resmi Laporan (Tampil saat Print atau Pratinjau Cetak) -->
<div class="{{ $alwaysShow ?? false ? 'block' : 'hidden print:block' }} border-b-2 border-[#0D4231] pb-4 mb-5">
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-[#0D4231] text-amber-300 font-black flex items-center justify-center text-2xl">
                M
            </div>
            <div>
                <h2 class="text-lg font-black text-[#0D4231] tracking-wide uppercase leading-tight">
                    SI-MBEK &bull; Manajemen Peternakan Kambing
                </h2>
                <p class="text-xs text-stone-600 mt-0.5">
                    Sistem Informasi Manajemen, Kesehatan, Breeding &amp; Pelaporan Peternakan
                </p>
            </div>
        </div>
        <div class="text-right text-xs text-stone-600">
            <p class="font-bold text-stone-800 uppercase">Dokumen Laporan Bulanan</p>
            <p>Periode: <strong class="text-[#0D4231]">{{ $periodeLabel }}</strong></p>
            <p>Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
        </div>
    </div>
    <div class="mt-3 pt-2 border-t border-stone-200 text-center">
        <h3 class="text-base font-extrabold text-stone-900 uppercase tracking-wide">{{ $judulLaporan }}</h3>
    </div>
</div>
