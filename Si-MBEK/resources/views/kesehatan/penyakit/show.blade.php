@extends('layouts.app')
@section('title', 'Detail Pencatatan Penyakit')

@section('content')
<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="rounded-2xl border bg-white p-5 shadow-sm {{ $penyakit->status === 'sakit' && $penyakit->diIsolasi() ? 'border-red-300' : 'border-stone-200' }}">
            <div class="flex flex-wrap items-start justify-between gap-3">
                @include('kesehatan.partials.kambing-badge', ['kambing' => $penyakit->kambing])
                @include('kesehatan.penyakit._status-badge', ['p' => $penyakit])
            </div>

            <h2 class="mt-5 text-xl font-bold">Detail Kasus Penyakit</h2>
            <p class="mt-1 whitespace-pre-line text-sm text-stone-700">{{ $penyakit->gejala }}</p>

            <dl class="mt-5 grid grid-cols-2 gap-3 text-sm sm:grid-cols-4">
                <div class="rounded-xl bg-stone-50 p-3"><dt class="text-xs text-stone-500">Mulai sakit</dt><dd class="font-semibold">{{ $penyakit->tanggal_sakit->translatedFormat('d M Y') }}</dd></div>
                <div class="rounded-xl bg-stone-50 p-3"><dt class="text-xs text-stone-500">Sembuh</dt><dd class="font-semibold">{{ $penyakit->tanggal_sembuh?->translatedFormat('d M Y') ?? '—' }}</dd></div>
                <div class="rounded-xl bg-stone-50 p-3"><dt class="text-xs text-stone-500">Kematian</dt><dd class="font-semibold">{{ $penyakit->tanggal_kematian?->translatedFormat('d M Y') ?? '—' }}</dd></div>
                <div class="rounded-xl bg-stone-50 p-3"><dt class="text-xs text-stone-500">Lama sakit</dt><dd class="font-semibold">{{ $penyakit->lama_sakit }} hari</dd></div>
            </dl>

            @if ($penyakit->status === 'sakit' && ! $penyakit->diIsolasi())
                <p class="mt-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">⚠ Kambing ini sedang sakit tetapi belum berada di kandang isolasi.</p>
            @endif
            <p class="mt-4 text-xs text-stone-400">Dicatat oleh {{ $penyakit->user?->name ?? '—' }} · {{ $penyakit->created_at->diffForHumans() }}</p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <h3 class="font-semibold">Obat / Vaksin</h3>
            <p class="mt-3 rounded-lg bg-sky-50 p-3 text-sm text-sky-900 ring-1 ring-sky-200">
                {{ $penyakit->jenis_obat_vaksin ?: 'Belum ada obat/vaksin yang dicatat.' }}
            </p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <h3 class="font-semibold">Kondisi Fisik Terakhir</h3>
            <table class="mt-3 w-full text-sm">
                <thead class="text-left text-xs uppercase text-stone-500"><tr><th class="py-1">Tanggal</th><th>Berat</th><th>Suhu</th><th>Nafsu</th><th>FAMACHA</th></tr></thead>
                <tbody class="divide-y divide-stone-100">
                @forelse ($kondisiTerakhir as $k)
                    <tr>
                        <td class="py-2"><a href="{{ route('kondisi-fisik.show', $k) }}" class="text-emerald-700 hover:underline">{{ $k->tanggal_cek->format('d/m/Y') }}</a></td>
                        <td>{{ (float) $k->berat_badan }} kg</td>
                        <td class="{{ $k->suhuAbnormal() ? 'font-bold text-red-600' : '' }}">{{ $k->suhu_tubuh }}°C</td>
                        <td>{{ ucfirst($k->nafsu_makan) }}</td>
                        <td class="{{ $k->famachaBahaya() ? 'font-bold text-red-600' : '' }}">{{ $k->famacha ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-4 text-center text-stone-400">Belum ada data kondisi fisik.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <aside class="space-y-3">
        @if(auth()->user()->isPegawai())
        <a href="{{ route('penyakit.edit', $penyakit) }}" class="block rounded-lg bg-emerald-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-emerald-700">Edit / Update Status</a>
        @if ($penyakit->status === 'sakit')
            <form method="POST" action="{{ route('penyakit.sembuh', $penyakit) }}" class="js-confirm" data-confirm="Tandai sembuh hari ini?">
                @csrf @method('PATCH')
                <button class="w-full rounded-lg border border-emerald-600 px-4 py-2.5 text-sm font-semibold text-emerald-700 hover:bg-emerald-50">✓ Tandai Sembuh Hari Ini</button>
            </form>
        @endif
        <a href="{{ route('kondisi-fisik.create', ['kambing' => $penyakit->id_kambing]) }}" class="block rounded-lg border border-stone-300 px-4 py-2.5 text-center text-sm hover:bg-stone-50">Catat kondisi fisik</a>
        @endif

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <h3 class="text-sm font-semibold">Riwayat penyakit lain ({{ $riwayatLain->count() }})</h3>
            <ul class="mt-3 space-y-2 text-sm">
                @forelse ($riwayatLain as $r)
                    <li>
                        <a href="{{ route('penyakit.show', $r) }}" class="flex items-center justify-between gap-2 rounded-lg p-2 hover:bg-stone-50">
                            <span>{{ \Illuminate\Support\Str::limit($r->gejala, 40) }}
                                <span class="block text-xs text-stone-500">{{ $r->tanggal_sakit->format('d/m/Y') }}</span></span>
                            @include('kesehatan.penyakit._status-badge', ['p' => $r])
                        </a>
                    </li>
                @empty
                    <li class="text-stone-400">Tidak ada riwayat lain.</li>
                @endforelse
            </ul>
        </div>
        <a href="{{ route('penyakit.index') }}" class="block py-2 text-center text-sm text-stone-500 hover:underline">← Kembali ke daftar</a>
    </aside>
</div>
@endsection
