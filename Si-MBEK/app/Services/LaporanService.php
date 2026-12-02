<?php

namespace App\Services;

use App\Models\Kambing;
use App\Models\Kandang;
use App\Models\KondisiFisik;
use App\Models\Penyakit;
use App\Models\Perkawinan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class LaporanService
{
    public const NAMA_BULAN = [
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public function daftarBulan(): array
    {
        return self::NAMA_BULAN;
    }

    public function infoPeriode(int $bulan, int $tahun): array
    {
        $bulan = max(1, min(12, $bulan));
        $tahun = max(2020, min(2100, $tahun));
        $awal  = Carbon::create($tahun, $bulan, 1)->startOfDay();
        $akhir = $awal->copy()->endOfMonth()->endOfDay();

        return [
            'bulan'      => $bulan,
            'tahun'      => $tahun,
            'nama_bulan' => self::NAMA_BULAN[$bulan],
            'label'      => self::NAMA_BULAN[$bulan] . ' ' . $tahun,
            'awal'       => $awal,
            'akhir'      => $akhir,
        ];
    }

    private function kambingKandangCol(): string
    {
        return Schema::hasTable('kambing') && Schema::hasColumn('kambing', 'kandang_id')
            ? 'kandang_id'
            : 'id_kandang';
    }

    private function kambingRasCol(): string
    {
        return Schema::hasTable('kambing') && Schema::hasColumn('kambing', 'ras')
            ? 'ras'
            : 'jenis_ras';
    }

    private function kambingStatusCol(): string
    {
        return Schema::hasTable('kambing') && Schema::hasColumn('kambing', 'status')
            ? 'status'
            : 'status_ternak';
    }

    private function hasStatusAktifCol(): bool
    {
        return Schema::hasTable('kambing') && Schema::hasColumn('kambing', 'status_aktif');
    }

    private function activeKambingQuery()
    {
        $q = Kambing::query();
        if ($this->hasStatusAktifCol()) {
            $q->where('status_aktif', true);
        }

        return $q;
    }


    // ANALYTICS DASHBOARD

    public function getDashboardAnalytics(?int $bulan = null, ?int $tahun = null): array
    {
        $bulan ??= (int) now()->month;
        $tahun ??= (int) now()->year;

        $hasKambing    = Schema::hasTable('kambing');
        $hasKandang    = Schema::hasTable('kandang');
        $hasPenyakit   = Schema::hasTable('penyakit');
        $hasPerkawinan = Schema::hasTable('perkawinan');

        $rasCol    = $this->kambingRasCol();
        $statusCol = $this->kambingStatusCol();
        $kdgCol    = $this->kambingKandangCol();

        // --- A. Populasi Kambing ---
        $totalSemua = $hasKambing ? Kambing::count() : 0;
        $totalAktif = $hasKambing ? $this->activeKambingQuery()->count() : 0;
        $nonaktif   = max(0, $totalSemua - $totalAktif);

        $jantan   = $hasKambing ? $this->activeKambingQuery()->where('jenis_kelamin', 'jantan')->count() : 0;
        $betina   = $hasKambing ? $this->activeKambingQuery()->where('jenis_kelamin', 'betina')->count() : 0;
        $indukan  = $hasKambing ? $this->activeKambingQuery()->where($statusCol, 'indukan')->count() : 0;
        $anakan   = $hasKambing ? $this->activeKambingQuery()->where($statusCol, 'anakan')->count() : 0;
        $siapJual = $hasKambing ? $this->activeKambingQuery()->where($statusCol, 'siap_jual')->count() : 0;

        $totalKapasitas = $hasKandang ? (int) Kandang::sum('kapasitas_maksimal') : 0;
        $okupansiPersen = $totalKapasitas > 0 ? round(($totalAktif / $totalKapasitas) * 100, 1) : 0;

        $perRas = $hasKambing
            ? $this->activeKambingQuery()
                ->selectRaw("{$rasCol} as ras, COUNT(*) as total")
                ->groupBy($rasCol)
                ->orderByDesc('total')
                ->get()
                ->map(fn ($r) => ['ras' => $r->ras ?: 'Lainnya', 'total' => (int) $r->total])
                ->values()
            : collect();

        $penghuniPerKandang = $hasKambing
            ? $this->activeKambingQuery()
                ->selectRaw("{$kdgCol} as id_kandang, COUNT(*) as total")
                ->whereNotNull($kdgCol)
                ->groupBy($kdgCol)
                ->pluck('total', 'id_kandang')
            : collect();

        $perKandang = $hasKandang
            ? Kandang::orderBy('blok_kandang')->get()->map(function ($k) use ($penghuniPerKandang) {
                $terisi = (int) ($penghuniPerKandang[$k->id_kandang] ?? 0);
                $kap    = max(1, (int) $k->kapasitas_maksimal);

                return [
                    'id_kandang' => $k->id_kandang,
                    'blok'       => $k->blok_kandang,
                    'kategori'   => $k->kategori,
                    'kapasitas'  => (int) $k->kapasitas_maksimal,
                    'terisi'     => $terisi,
                    'persen'     => min(100, round(($terisi / $kap) * 100, 1)),
                ];
            })
            : collect();

        // --- B. Kesehatan & Tingkat Kesembuhan ---
        $sedangSakit = $hasPenyakit ? Penyakit::aktif()->count() : 0;
        $diIsolasi   = $hasPenyakit ? Penyakit::aktif()->diKandangIsolasi()->count() : 0;

        $sembuhBulanIni = $hasPenyakit
            ? Penyakit::whereNotNull('tanggal_sembuh')
                ->whereNull('tanggal_kematian')
                ->whereMonth('tanggal_sembuh', $bulan)
                ->whereYear('tanggal_sembuh', $tahun)
                ->count()
            : 0;

        $matiBulanIni = $hasPenyakit
            ? Penyakit::whereNotNull('tanggal_kematian')
                ->whereMonth('tanggal_kematian', $bulan)
                ->whereYear('tanggal_kematian', $tahun)
                ->count()
            : 0;

        $totalKasusAll = $hasPenyakit ? Penyakit::count() : 0;
        $sembuhAll     = $hasPenyakit ? Penyakit::whereNotNull('tanggal_sembuh')->whereNull('tanggal_kematian')->count() : 0;
        $matiAll       = $hasPenyakit ? Penyakit::whereNotNull('tanggal_kematian')->count() : 0;
        $selesaiAll    = $sembuhAll + $matiAll;

        $tingkatKesembuhanAll     = $totalKasusAll > 0 ? round(($sembuhAll / $totalKasusAll) * 100, 1) : 100.0;
        $tingkatKesembuhanSelesai = $selesaiAll > 0 ? round(($sembuhAll / $selesaiAll) * 100, 1) : 100.0;

        // --- C. Kelahiran & Perkawinan Bulan Ini ---
        $perkawinanBulanIni = $hasPerkawinan
            ? Perkawinan::whereMonth('tanggal_kawin', $bulan)->whereYear('tanggal_kawin', $tahun)->count()
            : 0;

        $kelahiranPerkawinan = $this->hitungKelahiranDariPerkawinan($bulan, $tahun);
        $kelahiranKambing    = $hasKambing
            ? Kambing::whereMonth('tanggal_lahir', $bulan)->whereYear('tanggal_lahir', $tahun)->count()
            : 0;
        $kelahiranBulanIni   = max($kelahiranPerkawinan, $kelahiranKambing);

        $estimasiLahirBulanIni = $hasPerkawinan
            ? Perkawinan::whereMonth('estimasi_melahirkan', $bulan)
                ->whereYear('estimasi_melahirkan', $tahun)
                ->where('jumlah_anak_lahir', 0)
                ->count()
            : 0;

        // --- D. Grafik Tren 6 Bulan Terakhir ---
        $grafikKesembuhan = [];
        $grafikKelahiran  = [];

        for ($i = 5; $i >= 0; $i--) {
            $tgl = Carbon::create($tahun, $bulan, 1)->subMonths($i);
            $m   = (int) $tgl->month;
            $y   = (int) $tgl->year;
            $lbl = self::NAMA_BULAN[$m] ? mb_substr(self::NAMA_BULAN[$m], 0, 3) . ' ' . $y : $tgl->format('M Y');

            $kasusBaru = $hasPenyakit
                ? Penyakit::whereMonth('tanggal_sakit', $m)->whereYear('tanggal_sakit', $y)->count()
                : 0;
            $sembuhBln = $hasPenyakit
                ? Penyakit::whereNotNull('tanggal_sembuh')->whereNull('tanggal_kematian')
                    ->whereMonth('tanggal_sembuh', $m)->whereYear('tanggal_sembuh', $y)->count()
                : 0;
            $matiBln = $hasPenyakit
                ? Penyakit::whereNotNull('tanggal_kematian')
                    ->whereMonth('tanggal_kematian', $m)->whereYear('tanggal_kematian', $y)->count()
                : 0;

            $pembagi = $sembuhBln + $matiBln;
            $rate    = $pembagi > 0
                ? round(($sembuhBln / $pembagi) * 100, 1)
                : ($kasusBaru > 0 ? 0.0 : 100.0);

            $grafikKesembuhan[] = [
                'label'              => $lbl,
                'kasus_baru'         => $kasusBaru,
                'sembuh'             => $sembuhBln,
                'mati'               => $matiBln,
                'tingkat_kesembuhan' => $rate,
            ];

            $kawinBln = $hasPerkawinan
                ? Perkawinan::whereMonth('tanggal_kawin', $m)->whereYear('tanggal_kawin', $y)->count()
                : 0;
            $lahirPerkawinanBln = $this->hitungKelahiranDariPerkawinan($m, $y);
            $lahirKambingBln    = $hasKambing
                ? Kambing::whereMonth('tanggal_lahir', $m)->whereYear('tanggal_lahir', $y)->count()
                : 0;

            $grafikKelahiran[] = [
                'label'      => $lbl,
                'perkawinan' => $kawinBln,
                'kelahiran'  => max($lahirPerkawinanBln, $lahirKambingBln),
            ];
        }

        return [
            'periode' => $this->infoPeriode($bulan, $tahun),
            'populasi' => [
                'total'           => $totalAktif,
                'total_semua'     => $totalSemua,
                'nonaktif'        => $nonaktif,
                'jantan'          => $jantan,
                'betina'          => $betina,
                'indukan'         => $indukan,
                'anakan'          => $anakan,
                'siap_jual'       => $siapJual,
                'total_kapasitas' => $totalKapasitas,
                'okupansi_persen' => $okupansiPersen,
                'per_ras'         => $perRas,
                'per_kandang'     => $perKandang,
            ],
            'kesehatan' => [
                'sedang_sakit'               => $sedangSakit,
                'di_isolasi'                 => $diIsolasi,
                'sembuh_bulan_ini'           => $sembuhBulanIni,
                'mati_bulan_ini'             => $matiBulanIni,
                'total_kasus_all'            => $totalKasusAll,
                'sembuh_all'                 => $sembuhAll,
                'mati_all'                   => $matiAll,
                'tingkat_kesembuhan'         => $tingkatKesembuhanAll,
                'tingkat_kesembuhan_selesai' => $tingkatKesembuhanSelesai,
            ],
            'kelahiran' => [
                'kelahiran_bulan_ini'      => $kelahiranBulanIni,
                'kelahiran_perkawinan'     => $kelahiranPerkawinan,
                'kelahiran_data_kambing'   => $kelahiranKambing,
                'perkawinan_bulan_ini'     => $perkawinanBulanIni,
                'estimasi_lahir_bulan_ini' => $estimasiLahirBulanIni,
            ],
            'grafik_kesembuhan' => $grafikKesembuhan,
            'grafik_kelahiran'  => $grafikKelahiran,
        ];
    }

    private function hitungKelahiranDariPerkawinan(int $bulan, int $tahun): int
    {
        if (! Schema::hasTable('perkawinan')) {
            return 0;
        }

        return (int) Perkawinan::where('jumlah_anak_lahir', '>', 0)
            ->where(function ($q) use ($bulan, $tahun) {
                $q->where(function ($sub) use ($bulan, $tahun) {
                    $sub->whereNotNull('estimasi_melahirkan')
                        ->whereMonth('estimasi_melahirkan', $bulan)
                        ->whereYear('estimasi_melahirkan', $tahun);
                })->orWhere(function ($sub) use ($bulan, $tahun) {
                    $sub->whereNull('estimasi_melahirkan')
                        ->whereMonth('tanggal_kawin', $bulan)
                        ->whereYear('tanggal_kawin', $tahun);
                });
            })
            ->sum('jumlah_anak_lahir');
    }

    // 2. LAPORAN 1: REKAP POPULASI & PERKEMBANGAN KAMBING

    public function getRekapPopulasi(int $bulan, int $tahun, array $filters = []): array
    {
        $periode   = $this->infoPeriode($bulan, $tahun);
        $kdgCol    = $this->kambingKandangCol();
        $rasCol    = $this->kambingRasCol();
        $statusCol = $this->kambingStatusCol();

        $query = Kambing::query()->with(['kandang']);

        if (! empty($filters['kandang_id'])) {
            $query->where($kdgCol, $filters['kandang_id']);
        }
        if (! empty($filters['jenis_kelamin'])) {
            $query->where('jenis_kelamin', $filters['jenis_kelamin']);
        }
        if (! empty($filters['status'])) {
            $query->where($statusCol, $filters['status']);
        }

        $daftarKambing = $query->orderBy('id_kambing')->get();

        // Kondisi fisik terbaru sampai akhir bulan terpilih + sebelumnya untuk perkembangan berat
        $kondisiBulanIni = Schema::hasTable('kondisi_fisik')
            ? KondisiFisik::whereDate('tanggal_cek', '<=', $periode['akhir']->toDateString())
                ->orderByDesc('tanggal_cek')
                ->orderByDesc('id_kondisi')
                ->get()
                ->groupBy('id_kambing')
            : collect();

        $daftarKambing->each(function ($k) use ($kondisiBulanIni) {
            $riwayat = $kondisiBulanIni->get($k->id_kambing, collect());
            $terbaru = $riwayat->first();
            $sebelum = $riwayat->skip(1)->first();

            $k->berat_terakhir = $terbaru ? (float) $terbaru->berat_badan : null;
            $k->suhu_terakhir  = $terbaru ? (float) $terbaru->suhu_tubuh : null;
            $k->tgl_cek_terakhir = $terbaru?->tanggal_cek;
            $k->selisih_berat  = ($terbaru && $sebelum)
                ? round((float) $terbaru->berat_badan - (float) $sebelum->berat_badan, 2)
                : null;
        });

        $aktifList = $this->hasStatusAktifCol()
            ? $daftarKambing->where('status_aktif', true)
            : $daftarKambing;

        $kambingMasukBulanIni = $daftarKambing->filter(function ($k) use ($periode) {
            $tgl = $k->created_at ?? $k->tanggal_lahir;

            return $tgl && $tgl->between($periode['awal'], $periode['akhir']);
        })->count();

        $kematianBulanIni = Schema::hasTable('penyakit')
            ? Penyakit::whereNotNull('tanggal_kematian')
                ->whereMonth('tanggal_kematian', $periode['bulan'])
                ->whereYear('tanggal_kematian', $periode['tahun'])
                ->count()
            : 0;

        $kelahiranBulanIni = max(
            $this->hitungKelahiranDariPerkawinan($periode['bulan'], $periode['tahun']),
            $daftarKambing->filter(fn ($k) => $k->tanggal_lahir && $k->tanggal_lahir->between($periode['awal'], $periode['akhir']))->count()
        );

        $beratList = $aktifList->pluck('berat_terakhir')->filter(fn ($v) => $v !== null);
        $rataBerat = $beratList->isNotEmpty() ? round($beratList->avg(), 2) : 0;

        // Rekap per Kandang
        $kandangs = Kandang::orderBy('blok_kandang')->get();
        $rekapKandang = $kandangs->map(function ($kd) use ($aktifList, $kdgCol) {
            $penghuni = $aktifList->filter(fn ($k) => (int) ($k->{$kdgCol} ?? 0) === (int) $kd->id_kandang);
            $jumlah   = $penghuni->count();
            $kap      = (int) $kd->kapasitas_maksimal;

            return [
                'blok_kandang' => $kd->blok_kandang,
                'kategori'     => $kd->kategori_label,
                'kapasitas'    => $kap,
                'jumlah'       => $jumlah,
                'jantan'       => $penghuni->where('jenis_kelamin', 'jantan')->count(),
                'betina'       => $penghuni->where('jenis_kelamin', 'betina')->count(),
                'sisa'         => max(0, $kap - $jumlah),
                'okupansi'     => $kap > 0 ? round(($jumlah / $kap) * 100, 1) : 0,
                'status_aktif' => $kd->status_aktif,
            ];
        });

        // Rekap per Ras & Jenis Kelamin
        $rekapRas = $aktifList->groupBy(fn ($k) => $k->ras_label ?: 'Lainnya')
            ->map(function (Collection $items, string $ras) use ($statusCol) {
                return [
                    'ras'       => $ras,
                    'jantan'    => $items->where('jenis_kelamin', 'jantan')->count(),
                    'betina'    => $items->where('jenis_kelamin', 'betina')->count(),
                    'indukan'   => $items->where($statusCol, 'indukan')->count(),
                    'anakan'    => $items->where($statusCol, 'anakan')->count(),
                    'siap_jual' => $items->where($statusCol, 'siap_jual')->count(),
                    'total'     => $items->count(),
                ];
            })
            ->sortByDesc('total')
            ->values();

        $totalKapasitas = (int) $kandangs->sum('kapasitas_maksimal');

        return [
            'periode' => $periode,
            'filters' => $filters,
            'ringkasan' => [
                'total_aktif'         => $aktifList->count(),
                'total_nonaktif'      => $daftarKambing->count() - $aktifList->count(),
                'jantan'              => $aktifList->where('jenis_kelamin', 'jantan')->count(),
                'betina'              => $aktifList->where('jenis_kelamin', 'betina')->count(),
                'indukan'             => $aktifList->where($statusCol, 'indukan')->count(),
                'anakan'              => $aktifList->where($statusCol, 'anakan')->count(),
                'siap_jual'           => $aktifList->where($statusCol, 'siap_jual')->count(),
                'kelahiran_bulan_ini' => $kelahiranBulanIni,
                'masuk_bulan_ini'     => $kambingMasukBulanIni,
                'kematian_bulan_ini'  => $kematianBulanIni,
                'rata_berat_badan'    => $rataBerat,
                'total_kapasitas'     => $totalKapasitas,
                'okupansi_persen'     => $totalKapasitas > 0 ? round(($aktifList->count() / $totalKapasitas) * 100, 1) : 0,
            ],
            'rekap_kandang'  => $rekapKandang,
            'rekap_ras'      => $rekapRas,
            'daftar_kambing' => $daftarKambing,
            'kandangs'       => $kandangs,
        ];
    }

    // LAPORAN 2: RIWAYAT KESEHATAN & PENYAKIT BULANAN

    public function getLaporanKesehatan(int $bulan, int $tahun, array $filters = []): array
    {
        $periode = $this->infoPeriode($bulan, $tahun);
        $statusFilter = $filters['status'] ?? '';

        $penyakitQuery = Penyakit::with(['kambing.kandang', 'user'])
            ->where(function ($q) use ($periode) {
                $q->whereBetween('tanggal_sakit', [$periode['awal']->toDateString(), $periode['akhir']->toDateString()])
                    ->orWhereBetween('tanggal_sembuh', [$periode['awal']->toDateString(), $periode['akhir']->toDateString()])
                    ->orWhereBetween('tanggal_kematian', [$periode['awal']->toDateString(), $periode['akhir']->toDateString()])
                    ->orWhere(function ($aktif) use ($periode) {
                        $aktif->whereDate('tanggal_sakit', '<=', $periode['akhir']->toDateString())
                            ->whereNull('tanggal_sembuh')
                            ->whereNull('tanggal_kematian');
                    });
            })
            ->orderByDesc('tanggal_sakit');

        if ($statusFilter !== '') {
            $penyakitQuery->filter(['status' => $statusFilter]);
        }

        $kasusPenyakit = $penyakitQuery->get();

        $kasusBaru = $kasusPenyakit->filter(fn ($p) => $p->tanggal_sakit && $p->tanggal_sakit->between($periode['awal'], $periode['akhir']))->count();
        $sembuh    = $kasusPenyakit->filter(fn ($p) => $p->status === 'sembuh')->count();
        $mati      = $kasusPenyakit->filter(fn ($p) => $p->status === 'mati')->count();
        $masihSakit = $kasusPenyakit->filter(fn ($p) => $p->status === 'sakit')->count();
        $diIsolasi  = $kasusPenyakit->filter(fn ($p) => $p->status === 'sakit' && $p->diIsolasi())->count();

        $totalKasus         = $kasusPenyakit->count();
        $tingkatKesembuhan  = $totalKasus > 0 ? round(($sembuh / $totalKasus) * 100, 1) : 100.0;

        // Rekap per Diagnosa
        $rekapDiagnosa = $kasusPenyakit->groupBy(fn ($p) => $p->diagnosa ?: 'Belum Didiagnosa')
            ->map(function (Collection $items, string $diagnosa) {
                return [
                    'diagnosa'       => $diagnosa,
                    'jumlah'         => $items->count(),
                    'sembuh'         => $items->where('status', 'sembuh')->count(),
                    'sakit'          => $items->where('status', 'sakit')->count(),
                    'mati'           => $items->where('status', 'mati')->count(),
                    'rata_lama_hari' => round($items->avg('lama_sakit') ?? 0, 1),
                ];
            })
            ->sortByDesc('jumlah')
            ->values();

        // Pemeriksaan Kondisi Fisik pada bulan terpilih
        $pemeriksaanFisik = KondisiFisik::with(['kambing.kandang', 'user'])
            ->whereBetween('tanggal_cek', [$periode['awal']->toDateString(), $periode['akhir']->toDateString()])
            ->orderByDesc('tanggal_cek')
            ->get();

        $temuanAbnormal = $pemeriksaanFisik->filter(fn ($kf) => count($kf->peringatan()) > 0)->count();

        return [
            'periode' => $periode,
            'filters' => $filters,
            'ringkasan' => [
                'total_kasus'        => $totalKasus,
                'kasus_baru'         => $kasusBaru,
                'masih_sakit'        => $masihSakit,
                'di_isolasi'         => $diIsolasi,
                'sembuh'             => $sembuh,
                'mati'               => $mati,
                'tingkat_kesembuhan' => $tingkatKesembuhan,
                'total_cek_fisik'    => $pemeriksaanFisik->count(),
                'temuan_abnormal'    => $temuanAbnormal,
            ],
            'rekap_diagnosa'    => $rekapDiagnosa,
            'kasus_penyakit'    => $kasusPenyakit,
            'pemeriksaan_fisik' => $pemeriksaanFisik,
        ];
    }

     // LAPORAN 3: PERKAWINAN & KELAHIRAN BULANAN

    public function getLaporanPerkawinan(int $bulan, int $tahun, array $filters = []): array
    {
        $periode = $this->infoPeriode($bulan, $tahun);

        $perkawinanBulanIni = Perkawinan::with(['pejantan', 'indukan'])
            ->whereBetween('tanggal_kawin', [$periode['awal']->toDateString(), $periode['akhir']->toDateString()])
            ->orderByDesc('tanggal_kawin')
            ->get();

        $estimasiLahirBulanIni = Perkawinan::with(['pejantan', 'indukan'])
            ->whereBetween('estimasi_melahirkan', [$periode['awal']->toDateString(), $periode['akhir']->toDateString()])
            ->orderBy('estimasi_melahirkan')
            ->get();

        // Gabungkan semua aktivitas perkawinan yang relevan pada bulan terpilih (kawin atau estimasi lahir)
        $semuaTerkait = $perkawinanBulanIni
            ->merge($estimasiLahirBulanIni)
            ->unique('id')
            ->sortByDesc('tanggal_kawin')
            ->values();

        // Anak kambing yang tercatat lahir pada bulan terpilih di tabel kambing
        $kelahiranKambingList = Schema::hasTable('kambing')
            ? Kambing::with('kandang')
                ->whereBetween('tanggal_lahir', [$periode['awal']->toDateString(), $periode['akhir']->toDateString()])
                ->orderByDesc('tanggal_lahir')
                ->get()
            : collect();

        $jumlahAnakPerkawinan = (int) $estimasiLahirBulanIni->sum('jumlah_anak_lahir')
            + (int) $perkawinanBulanIni->whereNull('estimasi_melahirkan')->sum('jumlah_anak_lahir');

        $totalAnakLahir = max($jumlahAnakPerkawinan, $kelahiranKambingList->count());

        $indukanMelahirkan = $estimasiLahirBulanIni->where('jumlah_anak_lahir', '>', 0)->count();
        $menungguLahir     = Perkawinan::where('jumlah_anak_lahir', 0)
            ->whereDate('estimasi_melahirkan', '>=', $periode['awal']->toDateString())
            ->count();

        $rataAnak = $indukanMelahirkan > 0
            ? round($estimasiLahirBulanIni->where('jumlah_anak_lahir', '>', 0)->avg('jumlah_anak_lahir'), 2)
            : 0;

        return [
            'periode' => $periode,
            'filters' => $filters,
            'ringkasan' => [
                'total_perkawinan'    => $perkawinanBulanIni->count(),
                'estimasi_melahirkan' => $estimasiLahirBulanIni->count(),
                'indukan_melahirkan'  => $indukanMelahirkan,
                'total_anak_lahir'    => $totalAnakLahir,
                'menunggu_melahirkan' => $menungguLahir,
                'rata_anak_per_induk' => $rataAnak,
            ],
            'perkawinan_bulan_ini' => $perkawinanBulanIni,
            'estimasi_lahir'       => $estimasiLahirBulanIni,
            'semua_terkait'        => $semuaTerkait,
            'kelahiran_kambing'    => $kelahiranKambingList,
        ];
    }
}
