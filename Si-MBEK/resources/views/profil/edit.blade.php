@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page_title', 'Profil Saya')
@section('page_subtitle', 'Kelola nama, email, dan kata sandi akun Anda')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-1">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="text-2xl">🐐</span>
                <h1 class="text-2xl font-black text-stone-900 tracking-tight">Profil Saya</h1>
            </div>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">
                Perbarui data diri dan keamanan akun yang sedang Anda gunakan.
            </p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-[#ECE5DA] bg-white text-xs font-semibold text-stone-600 hover:bg-[#FAF7F2] transition-colors shadow-2xs">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    @if($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-700">
            <p class="font-bold mb-1">Periksa kembali data yang Anda isi:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Ringkasan Akun -->
        <div class="bg-white rounded-3xl border border-[#ECE5DA] shadow-2xs p-6 h-fit">
            <div class="flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-[#0D4231] text-white font-black text-2xl flex items-center justify-center shadow-sm">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>
                <h2 class="mt-4 text-base font-bold text-stone-900 break-words">{{ $user->name }}</h2>
                <p class="text-xs text-stone-500 mt-0.5 break-all">{{ $user->email }}</p>

                <div class="mt-3 flex items-center gap-2">
                    <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded {{ $user->isPemilik() ? 'bg-amber-100 text-amber-800' : 'bg-[#E8F3EE] text-[#0D4231]' }}">
                        {{ $user->role_label }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-[10px] font-bold px-2 py-0.5 rounded {{ $user->status_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $user->status_aktif ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                        {{ $user->status_aktif ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
            </div>

            <div class="mt-6 pt-5 border-t border-[#F3EDE2] space-y-3 text-xs">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-stone-500">Terdaftar sejak</span>
                    <span class="font-semibold text-stone-700">{{ $user->created_at?->translatedFormat('d M Y') ?? '-' }}</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-stone-500">Peran akses</span>
                    <span class="font-semibold text-stone-700">{{ $user->isPemilik() ? 'Baca & kelola akun' : 'Operasional peternakan' }}</span>
                </div>
            </div>

            <p class="mt-5 rounded-xl bg-[#FAF7F2] border border-[#ECE5DA] p-3 text-[11px] leading-relaxed text-stone-500">
                Demi keamanan, peran akun hanya dapat diubah oleh pemilik melalui menu Manajemen Pengguna.
            </p>
        </div>

        <!-- Form Profil -->
        <div class="lg:col-span-2 space-y-6">
            <form action="{{ route('profil.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Informasi Akun -->
                <div class="bg-white rounded-3xl border border-[#ECE5DA] shadow-2xs p-6 sm:p-7">
                    <div class="flex items-center gap-2.5 pb-4 border-b border-[#F3EDE2] mb-5">
                        <span class="w-9 h-9 rounded-xl bg-[#E8F3EE] text-[#0D4231] flex items-center justify-center text-sm">
                            <i class="fa-solid fa-id-card"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-stone-900">Informasi Akun</h3>
                            <p class="text-[11px] text-stone-500">Nama dan email digunakan untuk login.</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <label for="name" class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                                    <i class="fa-solid fa-user text-xs"></i>
                                </div>
                                <input type="text" name="name" id="name" required maxlength="255"
                                       value="{{ old('name', $user->name) }}"
                                       class="w-full pl-10 pr-4 py-2.5 text-xs sm:text-sm rounded-xl border {{ $errors->has('name') ? 'border-red-400 bg-red-50/40' : 'border-[#ECE5DA] bg-[#FAF7F2]/60' }} focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all text-stone-700">
                            </div>
                            @error('name')
                                <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Alamat Email <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                                    <i class="fa-solid fa-envelope text-xs"></i>
                                </div>
                                <input type="email" name="email" id="email" required maxlength="255"
                                       value="{{ old('email', $user->email) }}"
                                       class="w-full pl-10 pr-4 py-2.5 text-xs sm:text-sm rounded-xl border {{ $errors->has('email') ? 'border-red-400 bg-red-50/40' : 'border-[#ECE5DA] bg-[#FAF7F2]/60' }} focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all text-stone-700">
                            </div>
                            @error('email')
                                <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Ubah Kata Sandi -->
                <div class="bg-white rounded-3xl border border-[#ECE5DA] shadow-2xs p-6 sm:p-7">
                    <div class="flex items-center gap-2.5 pb-4 border-b border-[#F3EDE2] mb-5">
                        <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-stone-900">Ubah Kata Sandi</h3>
                            <p class="text-[11px] text-stone-500">Kosongkan semua kolom jika tidak ingin mengganti kata sandi.</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <label for="current_password" class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Kata Sandi Saat Ini</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                                    <i class="fa-solid fa-key text-xs"></i>
                                </div>
                                <input type="password" name="current_password" id="current_password" autocomplete="current-password"
                                       class="w-full pl-10 pr-11 py-2.5 text-xs sm:text-sm rounded-xl border {{ $errors->has('current_password') ? 'border-red-400 bg-red-50/40' : 'border-[#ECE5DA] bg-[#FAF7F2]/60' }} focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all text-stone-700">
                                <button type="button" class="js-toggle-password absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-stone-700" data-target="current_password" aria-label="Tampilkan kata sandi saat ini">
                                    <i class="fa-regular fa-eye text-xs"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="password" class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Kata Sandi Baru</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                                        <i class="fa-solid fa-lock text-xs"></i>
                                    </div>
                                    <input type="password" name="password" id="password" autocomplete="new-password"
                                           class="w-full pl-10 pr-11 py-2.5 text-xs sm:text-sm rounded-xl border {{ $errors->has('password') ? 'border-red-400 bg-red-50/40' : 'border-[#ECE5DA] bg-[#FAF7F2]/60' }} focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all text-stone-700">
                                    <button type="button" class="js-toggle-password absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-stone-700" data-target="password" aria-label="Tampilkan kata sandi baru">
                                        <i class="fa-regular fa-eye text-xs"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                                        <i class="fa-solid fa-lock text-xs"></i>
                                    </div>
                                    <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password"
                                           class="w-full pl-10 pr-11 py-2.5 text-xs sm:text-sm rounded-xl border border-[#ECE5DA] bg-[#FAF7F2]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] focus:border-[#0D4231] transition-all text-stone-700">
                                    <button type="button" class="js-toggle-password absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-stone-700" data-target="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi">
                                        <i class="fa-regular fa-eye text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <p class="text-[11px] text-stone-400">
                            Minimal 6 karakter. Kata sandi saat ini wajib diisi jika Anda mengganti kata sandi.
                        </p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-2.5 rounded-xl border border-[#ECE5DA] bg-white text-xs sm:text-sm font-semibold text-stone-600 hover:bg-[#FAF7F2] transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-[#0D4231] hover:bg-[#082E22] text-white text-xs sm:text-sm font-bold shadow-xs transition-all flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk text-xs"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.js-toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.dataset.target);
            if (!input) return;

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';

            const icon = button.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-eye', !show);
                icon.classList.toggle('fa-eye-slash', show);
            }
        });
    });
</script>
@endpush
