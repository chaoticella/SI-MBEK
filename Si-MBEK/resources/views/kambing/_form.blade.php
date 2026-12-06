@php
    $inputBase = 'w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-[#00875a] transition-all';
    $labelClass = 'block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5';
@endphp

@if($kambing)
    <div class="rounded-xl bg-emerald-50/60 border border-emerald-100 px-4 py-3">
        <p class="text-xs font-bold text-emerald-800 uppercase tracking-wider">ID Kambing</p>
        <p class="text-sm font-semibold text-emerald-900 mt-0.5">{{ $kambing->kode }}</p>
    </div>
@else
    <div class="rounded-xl bg-gray-50 border border-gray-100 px-4 py-3">
        <p class="text-xs text-gray-500">ID kambing akan dibuat otomatis oleh sistem (contoh: KMB-001).</p>
    </div>
@endif

<!-- Ras -->
<div>
    <label for="jenis_ras" class="{{ $labelClass }}">Jenis / Ras <span class="text-red-500">*</span></label>
    <input type="text" name="jenis_ras" id="jenis_ras"
           value="{{ old('jenis_ras', $kambing?->jenis_ras) }}"
           placeholder="Contoh: Etawa, Boer, Kacang" required
           class="{{ $inputBase }} {{ $errors->has('jenis_ras') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-gray-50/50' }}">
    @error('jenis_ras')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <!-- Jenis Kelamin -->
    <div>
        <label for="jenis_kelamin" class="{{ $labelClass }}">Jenis Kelamin <span class="text-red-500">*</span></label>
        <select name="jenis_kelamin" id="jenis_kelamin" required
                class="{{ $inputBase }} text-gray-700 {{ $errors->has('jenis_kelamin') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-gray-50/50' }}">
            <option value="" disabled {{ old('jenis_kelamin', $kambing?->jenis_kelamin) ? '' : 'selected' }}>-- Pilih --</option>
            <option value="jantan" {{ old('jenis_kelamin', $kambing?->jenis_kelamin) === 'jantan' ? 'selected' : '' }}>Jantan</option>
            <option value="betina" {{ old('jenis_kelamin', $kambing?->jenis_kelamin) === 'betina' ? 'selected' : '' }}>Betina</option>
        </select>
        @error('jenis_kelamin')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Tanggal Lahir -->
    <div>
        <label for="tanggal_lahir" class="{{ $labelClass }}">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" id="tanggal_lahir"
               value="{{ old('tanggal_lahir', $kambing?->tanggal_lahir?->format('Y-m-d')) }}"
               max="{{ now()->format('Y-m-d') }}"
               class="{{ $inputBase }} text-gray-700 {{ $errors->has('tanggal_lahir') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-gray-50/50' }}">
        @error('tanggal_lahir')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <!-- Status -->
    <div>
        <label for="status_ternak" class="{{ $labelClass }}">Status <span class="text-red-500">*</span></label>
        <select name="status_ternak" id="status_ternak" required
                class="{{ $inputBase }} text-gray-700 {{ $errors->has('status_ternak') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-gray-50/50' }}">
            <option value="" disabled {{ old('status_ternak', $kambing?->status_ternak) ? '' : 'selected' }}>-- Pilih --</option>
            <option value="indukan" {{ old('status_ternak', $kambing?->status_ternak) === 'indukan' ? 'selected' : '' }}>Indukan</option>
            <option value="anakan" {{ old('status_ternak', $kambing?->status_ternak) === 'anakan' ? 'selected' : '' }}>Anakan</option>
        </select>
        @error('status_ternak')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Kandang -->
    <div>
        <label for="id_kandang" class="{{ $labelClass }}">Kandang <span class="text-red-500">*</span></label>
        <select name="id_kandang" id="id_kandang" required
                class="{{ $inputBase }} text-gray-700 {{ $errors->has('id_kandang') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-gray-50/50' }}">
            <option value="" disabled {{ old('id_kandang', $kambing?->id_kandang) ? '' : 'selected' }}>-- Pilih Kandang --</option>
            @foreach($kandangs as $kandang)
                <option value="{{ $kandang->id_kandang }}" {{ (string) old('id_kandang', $kambing?->id_kandang) === (string) $kandang->id_kandang ? 'selected' : '' }}>
                    {{ $kandang->blok_kandang }} ({{ $kandang->kategori_label }})
                </option>
            @endforeach
        </select>
        @error('id_kandang')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<!-- Submit Buttons -->
<div class="pt-4 flex items-center justify-end gap-3 border-t border-gray-100">
    <a href="{{ route('kambing.index') }}"
       class="px-5 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors">
        Batal
    </a>
    <button type="submit"
            class="px-6 py-2.5 rounded-xl bg-[#00875a] hover:bg-[#00734c] text-white text-xs sm:text-sm font-bold shadow-sm transition-all flex items-center gap-2">
        <i class="fa-solid fa-floppy-disk text-xs"></i>
        <span>{{ $submitLabel }}</span>
    </button>
</div>
