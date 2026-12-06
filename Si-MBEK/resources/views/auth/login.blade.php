<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk &bull; SI-MBEK Sistem Informasi Peternakan Kambing</title>

    @vite('resources/css/app.css')
</head>
<body class="bg-[#FAF7F2] min-h-screen font-sans text-stone-800 antialiased selection:bg-[#6B9080] selection:text-white">
    <div class="min-h-screen lg:grid lg:grid-cols-[1.05fr_1fr]">

        {{-- Panel kiri: branding peternakan --}}
        <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-[#0D4231] p-12 text-white">
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-[#165B43]/70 blur-2xl"></div>
            <div class="absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-[#072B1F]/80 blur-3xl"></div>
            <div class="absolute inset-0 opacity-[0.06]" style="background-image:radial-gradient(#fff 1px, transparent 1px);background-size:22px 22px;"></div>

            <div class="relative">
                <div class="inline-flex items-center gap-3">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-400 text-2xl text-[#0D4231] shadow-lg shadow-black/20">
                        <i class="fa-solid fa-cow"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-black tracking-wider text-white">SI-MBEK</h1>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#A3CFBE]">Peternakan Kambing</p>
                    </div>
                </div>
            </div>

            <div class="relative max-w-md">
                <h2 class="text-3xl font-black leading-tight text-white">
                    Kelola ternak lebih rapi,<br>
                    <span class="text-amber-300">sehat, dan produktif.</span>
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-[#C9E2D6]">
                    Sistem informasi manajemen &amp; pencatatan peternakan kambing: data kandang,
                    populasi, perkawinan, kondisi fisik, hingga riwayat penyakit dalam satu tempat.
                </p>

                <div class="mt-8 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <i class="fa-solid fa-warehouse text-amber-300"></i>
                        <p class="mt-2 text-xs font-semibold text-white">Manajemen Kandang</p>
                        <p class="mt-1 text-[11px] text-[#A3CFBE]">Blok, kapasitas &amp; okupansi</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <i class="fa-solid fa-heart-pulse text-amber-300"></i>
                        <p class="mt-2 text-xs font-semibold text-white">Kesehatan Ternak</p>
                        <p class="mt-1 text-[11px] text-[#A3CFBE]">Kondisi fisik &amp; penyakit</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <i class="fa-solid fa-baby-carriage text-amber-300"></i>
                        <p class="mt-2 text-xs font-semibold text-white">Perkawinan</p>
                        <p class="mt-1 text-[11px] text-[#A3CFBE]">Silsilah &amp; kelahiran</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <i class="fa-solid fa-chart-line text-amber-300"></i>
                        <p class="mt-2 text-xs font-semibold text-white">Laporan</p>
                        <p class="mt-1 text-[11px] text-[#A3CFBE]">Rekap &amp; analitik</p>
                    </div>
                </div>
            </div>

            <p class="relative text-[11px] text-[#84A98C]">
                &copy; {{ date('Y') }} SI-MBEK &bull; Sistem Informasi Peternakan Kambing
            </p>
        </aside>

        {{-- Panel kanan: formulir login --}}
        <main class="flex min-h-screen items-center justify-center p-4 sm:p-8">
            <div class="w-full max-w-md">
                {{-- Branding versi mobile --}}
                <div class="mb-7 text-center lg:hidden">
                    <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-400 text-3xl text-[#0D4231] shadow-sm">
                        <i class="fa-solid fa-cow"></i>
                    </div>
                    <h1 class="mt-3 text-2xl font-black tracking-wider text-stone-900">SI-MBEK</h1>
                    <p class="mt-1 text-xs font-medium text-stone-500">Sistem Informasi Manajemen &amp; Pencatatan Peternakan Kambing</p>
                </div>

                <div class="rounded-3xl border border-[#ECE5DA] bg-white p-7 shadow-[0_8px_30px_rgba(43,41,39,0.07)] sm:p-9">
                    <div class="mb-6">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E8F3EE] px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#0D4231]">
                            <i class="fa-solid fa-shield-halved text-[10px]"></i> Area Terbatas
                        </span>
                        <h2 class="mt-3 text-2xl font-black text-stone-900">Masuk ke Sistem</h2>
                        <p class="mt-1 text-xs text-stone-500">Gunakan email dan kata sandi yang terdaftar.</p>
                    </div>

                    @if(session('error'))
                        <div class="mb-5 flex items-center gap-2.5 rounded-2xl border border-red-200 bg-red-50 p-3.5 text-xs text-red-700">
                            <i class="fa-solid fa-circle-exclamation text-base text-red-500"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="mb-5 flex items-center gap-2.5 rounded-2xl border border-[#C5E2D4] bg-[#E8F3EE] p-3.5 text-xs text-[#0D4231]">
                            <i class="fa-solid fa-circle-check text-base text-[#165B43]"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-stone-700">
                                Alamat Email
                            </label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-stone-400">
                                    <i class="fa-regular fa-envelope"></i>
                                </div>
                                <input type="email"
                                       name="email"
                                       id="email"
                                       value="{{ old('email') }}"
                                       required
                                       autocomplete="email"
                                       placeholder="nama@gmail.com"
                                       class="w-full rounded-xl border py-2.5 pl-10 pr-4 text-xs transition-all focus:border-[#0D4231] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] sm:text-sm {{ $errors->has('email') ? 'border-red-400 bg-red-50/50' : 'border-[#ECE5DA] bg-[#FAF7F2]/60' }}">
                            </div>
                            @error('email')
                                <p class="mt-1.5 flex items-center gap-1 text-xs text-red-500">
                                    <i class="fa-solid fa-circle-info text-[11px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-stone-700">
                                Kata Sandi
                            </label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-stone-400">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <input type="password"
                                       name="password"
                                       id="password"
                                       required
                                       autocomplete="current-password"
                                       placeholder="••••••••"
                                       class="w-full rounded-xl border py-2.5 pl-10 pr-12 text-xs transition-all focus:border-[#0D4231] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6B9080] sm:text-sm {{ $errors->has('password') ? 'border-red-400 bg-red-50/50' : 'border-[#ECE5DA] bg-[#FAF7F2]/60' }}">
                                <button type="button"
                                        id="toggle-password"
                                        class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-r-xl text-stone-400 transition-colors hover:text-[#0D4231] focus:outline-none"
                                        aria-label="Tampilkan kata sandi"
                                        aria-pressed="false">
                                    <i class="fa-regular fa-eye" id="toggle-password-icon"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1.5 flex items-center gap-1 text-xs text-red-500">
                                    <i class="fa-solid fa-circle-info text-[11px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between pt-1 text-xs">
                            <label class="flex cursor-pointer items-center gap-2 text-stone-600">
                                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-[#ECE5DA] text-[#0D4231] focus:ring-[#0D4231]">
                                <span>Ingat saya di perangkat ini</span>
                            </label>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#0D4231] px-4 py-3 text-xs font-bold text-white shadow-xs transition-all hover:bg-[#082E22] hover:shadow-md sm:text-sm">
                                <span>Masuk Sekarang</span>
                                <i class="fa-solid fa-arrow-right-to-bracket text-xs"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <p class="mt-6 text-center text-xs text-stone-400">
                    &copy; {{ date('Y') }} SI-MBEK &bull; Kelompok 8 Pemrograman Berbasis Website
                </p>
            </div>
        </main>
    </div>

    <script>
        (function () {
            const input = document.getElementById('password');
            const button = document.getElementById('toggle-password');
            const icon = document.getElementById('toggle-password-icon');

            if (!input || !button || !icon) return;

            button.addEventListener('click', function () {
                const show = input.type === 'password';

                input.type = show ? 'text' : 'password';
                icon.classList.toggle('fa-eye', !show);
                icon.classList.toggle('fa-eye-slash', show);
                button.setAttribute('aria-pressed', show ? 'true' : 'false');
                button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                input.focus();
            });
        })();
    </script>
</body>
</html>
