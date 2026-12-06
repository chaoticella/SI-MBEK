@php
    $inputBase = 'w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-[#00875a] transition-all';
    $labelClass = 'block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5';
@endphp

<!-- Tanggal Kawin & Tanggal Melahirkan -->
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

    <div>
        <label for="tanggal_melahirkan" class="{{ $labelClass }}">Tanggal Melahirkan</label>
        <input type="date" name="tanggal_melahirkan" id="tanggal_melahirkan"
               value="{{ old('tanggal_melahirkan', $perkawinan?->tanggal_melahirkan?->format('Y-m-d')) }}"
               max="{{ now()->format('Y-m-d') }}"
               class="{{ $inputBase }} text-gray-700 {{ $errors->has('tanggal_melahirkan') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-gray-50/50' }}">
        <p class="text-[11px] text-gray-400 mt-1">Kosongkan jika indukan belum melahirkan.</p>
        @error('tanggal_melahirkan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <!-- Pejantan -->
    <div>
        <label for="id_pejantan" class="{{ $labelClass }}">Pejantan <span class="text-red-500">*</span></label>
        <select name="id_pejantan" id="id_pejantan" required
                class="{{ $inputBase }} text-gray-700 {{ $errors->has('id_pejantan') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-gray-50/50' }}">
            <option value="" disabled {{ old('id_pejantan', $perkawinan?->id_pejantan) ? '' : 'selected' }}>-- Pilih Pejantan --</option>
            @foreach($pejantans as $kambing)
                <option value="{{ $kambing->id_kambing }}" {{ (string) old('id_pejantan', $perkawinan?->id_pejantan) === (string) $kambing->id_kambing ? 'selected' : '' }}>
                    {{ $kambing->kode }} &bull; {{ $kambing->ras_label }}
                </option>
            @endforeach
        </select>
        <p class="text-[11px] text-gray-400 mt-1">Hanya kambing jantan yang dapat dipilih.</p>
        @error('id_pejantan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Betina -->
    <div>
        <label for="id_betina" class="{{ $labelClass }}">Betina / Indukan <span class="text-red-500">*</span></label>
        <select name="id_betina" id="id_betina" required
                class="{{ $inputBase }} text-gray-700 {{ $errors->has('id_betina') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-gray-50/50' }}">
            <option value="" disabled {{ old('id_betina', $perkawinan?->id_betina) ? '' : 'selected' }}>-- Pilih Betina --</option>
            @foreach($betinas as $kambing)
                <option value="{{ $kambing->id_kambing }}" {{ (string) old('id_betina', $perkawinan?->id_betina) === (string) $kambing->id_kambing ? 'selected' : '' }}>
                    {{ $kambing->kode }} &bull; {{ $kambing->ras_label }}
                </option>
            @endforeach
        </select>
        <p class="text-[11px] text-gray-400 mt-1">Hanya kambing betina yang dapat dipilih.</p>
        @error('id_betina')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<!-- Litter size -->
<div>
    <label for="litter_size" class="{{ $labelClass }}">Litter Size / Jumlah Anak Lahir</label>
    <input type="number" name="litter_size" id="litter_size" min="1" max="10"
           value="{{ old('litter_size', $perkawinan?->litter_size) }}"
           placeholder="Contoh: 2"
           class="{{ $inputBase }} text-gray-700 {{ $errors->has('litter_size') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-gray-50/50' }}">
    <p class="text-[11px] text-gray-400 mt-1">Wajib diisi jika tanggal melahirkan sudah dicatat.</p>
    @error('litter_size')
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
