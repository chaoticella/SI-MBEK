@php
    $link = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';
    $totalAlert = isset($sakitIsolasi, $sakitBelumIsolasi) ? ($sakitIsolasi->count() + $sakitBelumIsolasi->count()) : 0;
    $itemClass = fn ($active) => 'group flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-all '
        . ($active ? 'bg-[#185A43] text-white shadow-xs font-semibold' : 'text-[#D0E2D8] hover:bg-white/10 hover:text-white');
@endphp

<!-- Sidebar SI-MBEK: Forest Green Theme, fixed full-height, dapat diciutkan -->
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 flex h-screen w-64 shrink-0 -translate-x-full flex-col overflow-hidden border-r border-[#0A3326] bg-[#0D4231] text-[#E7EFEA] transition-all duration-300 lg:sticky lg:top-0 lg:translate-x-0 print:hidden">

    <!-- Brand Header -->
    <div class="flex h-16 shrink-0 items-center gap-3 border-b border-[#145641] px-5">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-400 text-lg text-[#0D4231] shadow-xs">
            <span aria-hidden="true">🐐</span>
        </div>
        <div class="sidebar-label min-w-0">
            <h1 class="truncate text-base font-bold leading-tight tracking-wide text-white">SI-MBEK</h1>
            <p class="mt-0.5 truncate text-[11px] font-medium leading-none text-[#A3CFBE]">Manajemen Peternakan</p>
        </div>
    </div>

    <!-- Navigation Menu (tanpa scrollbar internal) -->
    <div class="flex-1 overflow-hidden px-3 py-4">
        <div class="space-y-5">
            <div class="space-y-1">
                <a href="{{ $link('dashboard') }}" class="{{ $itemClass(request()->routeIs('dashboard')) }}" title="Dashboard">
                    <i class="fa-solid fa-gauge w-5 shrink-0 text-center text-[#84A98C] group-hover:text-amber-300"></i>
                    <span class="sidebar-label truncate">Dashboard</span>
                </a>

                <a href="{{ $link('kandang.index') }}" class="{{ $itemClass(request()->routeIs('kandang.*')) }}" title="Data Kandang">
                    <i class="fa-solid fa-warehouse w-5 shrink-0 text-center text-[#84A98C] group-hover:text-amber-300"></i>
                    <span class="sidebar-label truncate">Data Kandang</span>
                </a>

                <a href="{{ $link('kambing.index') }}" class="{{ $itemClass(request()->routeIs('kambing.*')) }}" title="Data Kambing">
                    <i class="fa-solid fa-paw w-5 shrink-0 text-center text-[#84A98C] group-hover:text-amber-300"></i>
                    <span class="sidebar-label truncate">Data Kambing</span>
                </a>

                <a href="{{ $link('perkawinan.index') }}" class="{{ $itemClass(request()->routeIs('perkawinan.*')) }}" title="Perkawinan">
                    <i class="fa-solid fa-heart-pulse w-5 shrink-0 text-center text-[#84A98C] group-hover:text-amber-300"></i>
                    <span class="sidebar-label truncate">Perkawinan</span>
                </a>
            </div>

            <!-- Section: Kesehatan -->
            <div>
                <div class="sidebar-label px-3 pb-1.5 text-[11px] font-bold uppercase tracking-wider text-[#84A98C]">
                    Kesehatan
                </div>
                <div class="space-y-1">
                    <a href="{{ $link('kondisi-fisik.index') }}" class="{{ $itemClass(request()->routeIs('kondisi-fisik.*')) }}" title="Kondisi Fisik">
                        <i class="fa-solid fa-notes-medical w-5 shrink-0 text-center text-[#84A98C] group-hover:text-amber-300"></i>
                        <span class="sidebar-label truncate">Kondisi Fisik</span>
                    </a>

                    <a href="{{ $link('penyakit.index') }}" class="{{ $itemClass(request()->routeIs('penyakit.*')) }}" title="Pencatatan Penyakit">
                        <div class="flex min-w-0 flex-1 items-center gap-3">
                            <i class="fa-solid fa-virus-covid w-5 shrink-0 text-center text-[#84A98C] group-hover:text-amber-300"></i>
                            <span class="sidebar-label truncate">Pencatatan Penyakit</span>
                        </div>
                        @if($totalAlert > 0)
                            <span class="sidebar-label rounded-full bg-red-500 px-2 py-0.5 text-[10px] font-bold text-white shadow-xs">
                                {{ $totalAlert }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>

            <!-- Section: Laporan & Analitik (khusus pemilik) -->
            @if(auth()->check() && auth()->user()->isPemilik())
            <div>
                <div class="sidebar-label px-3 pb-1.5 text-[11px] font-bold uppercase tracking-wider text-[#84A98C]">
                    Laporan &amp; Analitik
                </div>
                <div class="space-y-1">
                    <a href="{{ $link('laporan.populasi') }}" class="{{ $itemClass(request()->routeIs('laporan.populasi')) }}" title="Rekap Populasi">
                        <i class="fa-solid fa-layer-group w-5 shrink-0 text-center text-[#84A98C] group-hover:text-amber-300"></i>
                        <span class="sidebar-label truncate">Rekap Populasi</span>
                    </a>
                    <a href="{{ $link('laporan.kesehatan') }}" class="{{ $itemClass(request()->routeIs('laporan.kesehatan')) }}" title="Laporan Kesehatan">
                        <i class="fa-solid fa-file-medical w-5 shrink-0 text-center text-[#84A98C] group-hover:text-amber-300"></i>
                        <span class="sidebar-label truncate">Laporan Kesehatan</span>
                    </a>
                    <a href="{{ $link('laporan.perkawinan') }}" class="{{ $itemClass(request()->routeIs('laporan.perkawinan')) }}" title="Perkawinan & Kelahiran">
                        <i class="fa-solid fa-baby-carriage w-5 shrink-0 text-center text-[#84A98C] group-hover:text-amber-300"></i>
                        <span class="sidebar-label truncate">Perkawinan &amp; Lahir</span>
                    </a>
                </div>
            </div>
            @endif

            <!-- Section: Manajemen Akun (khusus pemilik) -->
            @if(auth()->check() && auth()->user()->isPemilik())
            <div>
                <div class="sidebar-label px-3 pb-1.5 text-[11px] font-bold uppercase tracking-wider text-[#84A98C]">
                    Manajemen Akun
                </div>
                <div class="space-y-1">
                    <a href="{{ $link('users.index') }}" class="{{ $itemClass(request()->routeIs('users.*')) }}" title="Manajemen Pengguna">
                        <i class="fa-solid fa-users-gear w-5 shrink-0 text-center text-[#84A98C] group-hover:text-amber-300"></i>
                        <span class="sidebar-label truncate">Manajemen Pengguna</span>
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- User Account Summary at Bottom of Sidebar -->
    @if(auth()->check())
    <div class="shrink-0 border-t border-[#145641] bg-[#0A3527]/70 p-3.5">
        <a href="{{ route('profil.edit') }}" title="Profil Saya"
           class="sidebar-account group -m-2 flex items-center gap-2.5 rounded-xl p-2 transition-colors hover:bg-white/10 {{ request()->routeIs('profil.*') ? 'bg-white/10' : '' }}">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#2D7A5E] bg-[#185A43] text-xs font-bold text-white">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </div>
            <div class="sidebar-label min-w-0 flex-1">
                <p class="truncate text-xs font-semibold text-white">{{ auth()->user()->name }}</p>
                <div class="mt-0.5 flex items-center gap-1.5">
                    <span class="inline-block h-1.5 w-1.5 rounded-full {{ auth()->user()->status_aktif ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                    <span class="truncate text-[11px] font-medium capitalize text-[#A3CFBE]">{{ auth()->user()->role_label }}</span>
                </div>
            </div>
            <i class="sidebar-label fa-solid fa-chevron-right text-[10px] text-[#84A98C] transition-transform group-hover:translate-x-0.5 group-hover:text-amber-300"></i>
        </a>
    </div>
    @endif
</aside>
