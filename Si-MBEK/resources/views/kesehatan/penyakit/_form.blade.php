@php
    $inp = 'w-full rounded-lg bg-white px-3 py-2 text-sm shadow-sm ring-1 ring-stone-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none';
    $lbl = 'mb-1 block text-sm font-medium text-stone-700';
    $status = old('status_akhir', $penyakit->exists ? $penyakit->status : 'sakit');
    $tgl = fn ($v) => $v instanceof \Carbon\CarbonInterface ? $v->format('Y-m-d') : $v;
    $presetObat = [
        'Ivermectin 1% (1 ml/50 kg BB)',
        'Oxytetracycline LA 20% (1 ml/10 kg BB)',
        'Albendazole 10% (10 mg/kg BB)',
        'Vitamin B Kompleks (2 ml)',
        'Gusanex spray luka',
        'Vaksin PMK (2 ml)',
        'Vaksin Anthrax (1 ml)',
        'Vaksin Orf (1 dosis)',
    ];
@endphp

@if ($errors->any())
    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
        <p class="font-semibold">Periksa kembali isian berikut:</p>
        <ul class="mt-1 list-inside list-disc">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div id="form-penyakit" class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        {{-- Identitas kasus --}}
        <section class="grid gap-4 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="id_kambing" class="{{ $lbl }}">Kambing <span class="text-red-500">*</span></label>
                @include('kesehatan.partials.select-kambing', [
                    'selected' => old('id_kambing', $penyakit->id_kambing),
                ])
            </div>

            <div class="sm:col-span-2">
                <label for="tanggal_sakit" class="{{ $lbl }}">Tanggal Mulai Sakit <span class="text-red-500">*</span></label>
                <input type="date" id="tanggal_sakit" name="tanggal_sakit" max="{{ now()->toDateString() }}"
                    value="{{ old('tanggal_sakit', $tgl($penyakit->tanggal_sakit)) }}" class="{{ $inp }}" required>
            </div>

            <div class="sm:col-span-2">
                <label for="gejala" class="{{ $lbl }}">Gejala <span class="text-red-500">*</span></label>
                <textarea id="gejala" name="gejala" rows="3" class="{{ $inp }}" required
                    placeholder="mis. lemas, tidak mau makan, perut kembung sebelah kiri">{{ old('gejala', $penyakit->gejala) }}</textarea>
            </div>
        </section>

        {{-- Obat / vaksin (satu kolom teks sesuai ERD) --}}
        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <label for="jenis_obat_vaksin" class="{{ $lbl }}">Obat / Vaksin yang Diberikan</label>
            <input type="text" id="jenis_obat_vaksin" name="jenis_obat_vaksin" list="daftar-obat"
                value="{{ old('jenis_obat_vaksin', $penyakit->jenis_obat_vaksin) }}"
                placeholder="mis. Oxytetracycline LA 20% — 1 ml/10 kg BB" class="{{ $inp }}">
            <datalist id="daftar-obat">
                @foreach ($presetObat as $obat)
                    <option value="{{ $obat }}">
                @endforeach
            </datalist>
            <p class="mt-1 text-xs text-stone-500">Opsional. Tuliskan nama obat/vaksin beserta dosis singkat.</p>
        </section>
    </div>

    {{-- Status akhir --}}
    <aside>
        <div class="space-y-4 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm lg:sticky lg:top-20">
            <h3 class="text-sm font-semibold">Status Kasus</h3>
            <div class="grid gap-2">
                @foreach (['sakit' => ['Masih sakit / dirawat', 'peer-checked:bg-amber-500'], 'sembuh' => ['Sudah sembuh', 'peer-checked:bg-emerald-600'], 'mati' => ['Mati', 'peer-checked:bg-stone-800']] as $v => [$l, $cls])
                    <label class="cursor-pointer">
                        <input type="radio" name="status_akhir" value="{{ $v }}"
                            class="peer sr-only js-status" @checked($status === $v)>
                        <span class="block rounded-lg border border-stone-300 px-3 py-2 text-sm peer-checked:border-transparent peer-checked:text-white {{ $cls }}">{{ $l }}</span>
                    </label>
                @endforeach
            </div>

            <div class="js-status-field" data-status="sembuh">
                <label for="tanggal_sembuh" class="{{ $lbl }}">Tanggal Sembuh <span class="text-red-500">*</span></label>
                <input type="date" id="tanggal_sembuh" name="tanggal_sembuh" max="{{ now()->toDateString() }}"
                    value="{{ old('tanggal_sembuh', $tgl($penyakit->tanggal_sembuh)) }}" class="{{ $inp }}">
            </div>
            <div class="js-status-field" data-status="mati">
                <label for="tanggal_kematian" class="{{ $lbl }}">Tanggal Kematian <span class="text-red-500">*</span></label>
                <input type="date" id="tanggal_kematian" name="tanggal_kematian" max="{{ now()->toDateString() }}"
                    value="{{ old('tanggal_kematian', $tgl($penyakit->tanggal_kematian)) }}" class="{{ $inp }}">
                <p class="mt-1 text-xs text-stone-500">Kambing akan otomatis dinonaktifkan dari data populasi.</p>
            </div>
            <p id="info-lama-sakit" class="text-xs text-stone-500"></p>

            <button type="submit"
                class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">Simpan Pencatatan Penyakit</button>
            <a href="{{ $penyakit->exists ? route('penyakit.show', $penyakit) : route('penyakit.index') }}"
                class="block text-center text-sm text-stone-500 hover:underline">Batal</a>
        </div>
    </aside>
</div>
