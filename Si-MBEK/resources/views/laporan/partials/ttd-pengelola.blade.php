<!-- Blok Tanda Tangan Pengelola (Tampil saat Print atau Pratinjau Cetak) -->
<div class="{{ $alwaysShow ?? false ? 'block' : 'hidden print:block' }} mt-8 pt-6 border-t border-stone-200 text-xs text-stone-700 break-inside-avoid">
    <div class="flex justify-between items-end">
        <div class="space-y-1 text-[11px] text-stone-500">
            <p>Dicetak melalui Sistem Informasi Peternakan Kambing (SI-MBEK)</p>
            <p>Tanggal cetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
        </div>

        <div class="text-center w-56">
            <p>Mengetahui / Pengelola Peternakan,</p>
            <div class="h-16"></div>
            <p class="font-bold text-stone-900 border-b border-stone-400 pb-1">
                {{ auth()->user()->name ?? ($dicetakOleh ?? 'Pengelola Peternakan') }}
            </p>
            <p class="text-[11px] text-stone-500 mt-1">Pengelola SI-MBEK</p>
        </div>
    </div>
</div>
