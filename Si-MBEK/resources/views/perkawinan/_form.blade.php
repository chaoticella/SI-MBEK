@php
    $inputBase = 'w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-[#00875a] transition-all';
    $labelClass = 'block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5';
@endphp

<!-- Tanggal Kawin -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="tanggal_kawin" class="{{ $labelClass }}">Tanggal Kawin <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal_kawin" id="tanggal_kawin"
               value="{{ old('tanggal_kawin', $perkawinan?->tanggal_kawin?->format('Y-m-d')) }}"
               max="{{ now()->format('Y-m-d') }}" required
               class="{{ $inputBase }} text-gray-700 {{ $errors->has('tanggal_kawin') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-gray-50/50' }}">
        @error('tanggal_kawin')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Estimasi Melahirkan -->
    <div>
        <label for="estimasi_melahirkan" class="{{ $labelClass }}">Estimasi Melahirkan</label>
        <input type="date" name="estimasi_melahirkan" id="estimasi_melahirkan"
               value="{{ old('estimasi_melahirkan', $perkawinan?->estimasi_melahirkan?->format('Y-m-d')) }}"
               class="{{ $inputBase }} text-gray-700 {{ $errors->has('estimasi_melahirkan') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-gray-50/50' }}">
        <p class="text-[11px] text-gray-400 mt-1">Kosongkan untuk otomatis dihitung 150 hari setelah tanggal kawin.</p>
        @error('estimasi_melahirkan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <!-- Pejantan -->
    <div>
        <label for="pejantan_id" class="{{ $labelClass }}">Pejantan <span class="text-red-500">*</span></label>
        <select name="pejantan_id" id="pejantan_id" required
                class="{{ $inputBase }} text-gray-700 {{ $errors->has('pejantan_id') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-gray-50/50' }}">
            <option value="" disabled {{ old('pejantan_id', $perkawinan?->pejantan_id) ? '' : 'selected' }}>-- Pilih Pejantan --</option>
            @foreach($pejantans as $kambing)
                <option value="{{ $kambing->id_kambing }}" {{ (string) old('pejantan_id', $perkawinan?->pejantan_id) === (string) $kambing->id_kambing ? 'selected' : '' }}>
                    {{ $kambing->kode }} &bull; {{ $kambing->ras_label }}
                </option>
            @endforeach
        </select>
        @error('pejantan_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Indukan -->
    <div>
        <label for="indukan_id" class="{{ $labelClass }}">Indukan <span class="text-red-500">*</span></label>
        <select name="indukan_id" id="indukan_id" required
                class="{{ $inputBase }} text-gray-700 {{ $errors->has('indukan_id') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-gray-50/50' }}">
            <option value="" disabled {{ old('indukan_id', $perkawinan?->indukan_id) ? '' : 'selected' }}>-- Pilih Indukan --</option>
            @foreach($indukans as $kambing)
                <option value="{{ $kambing->id_kambing }}" {{ (string) old('indukan_id', $perkawinan?->indukan_id) === (string) $kambing->id_kambing ? 'selected' : '' }}>
                    {{ $kambing->kode }} &bull; {{ $kambing->ras_label }}
                </option>
            @endforeach
        </select>
        @error('indukan_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<!-- Jumlah Anak Lahir -->
<div>
    <label for="jumlah_anak_lahir" class="{{ $labelClass }}">Jumlah Anak Lahir</label>
    <input type="number" name="jumlah_anak_lahir" id="jumlah_anak_lahir" min="0"
           value="{{ old('jumlah_anak_lahir', $perkawinan?->jumlah_anak_lahir ?? 0) }}"
           placeholder="0"
           class="{{ $inputBase }} text-gray-700 {{ $errors->has('jumlah_anak_lahir') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-gray-50/50' }}">
    <p class="text-[11px] text-gray-400 mt-1">Isi 0 jika belum melahirkan.</p>
    @error('jumlah_anak_lahir')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<!-- Submit Buttons -->
<div class="pt-4 flex items-center justify-end gap-3 border-t border-gray-100">
    <a href="{{ route('perkawinan.index') }}"
       class="px-5 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors">
        Batal
    </a>
    <button type="submit"
            class="px-6 py-2.5 rounded-xl bg-[#00875a] hover:bg-[#00734c] text-white text-xs sm:text-sm font-bold shadow-sm transition-all flex items-center gap-2">
        <i class="fa-solid fa-floppy-disk text-xs"></i>
        <span>{{ $submitLabel }}</span>
    </button>
</div>
