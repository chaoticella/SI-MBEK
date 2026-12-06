<?php

namespace App\Services;

use App\Models\Kambing;
use App\Models\Kandang;
use App\Models\KondisiFisik;
use App\Models\Penyakit;
use App\Models\Perkawinan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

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

    private function activeKambingQuery()
    {
        return Kambing::query()->where('status_aktif', true);
    }

    private function totalKelahiranPerkawinan(int $bulan, int $tahun): int
    {
        return (int) Perkawinan::whereNotNull('tanggal_melahirkan')
            ->whereMonth('tanggal_melahirkan', $bulan)
            ->whereYear('tanggal_melahirkan', $tahun)
            ->sum('litter_size');
    }

    /* ==================================================================
     * ANALYTICS DASHBOARD
     * ================================================================== */

    public function getDashboardAnalytics(?int $bulan = null, ?int $tahun = null): array
    {
        $bulan ??= (int) now()->month;
        $tahun ??= (int) now()->year;

        // --- A. Populasi Kambing ---
        $totalSemua = Kambing::count();
        $totalAktif = $this->activeKambingQuery()->count();
        $nonaktif   = max(0, $totalSemua - $totalAktif);

        $jantan  = $this->activeKambingQuery()->where('jenis_kelamin', 'jantan')->count();
        $betina  = $this->activeKambingQuery()->where('jenis_kelamin', 'betina')->count();
        $indukan = $this->activeKambingQuery()->where('status_ternak', 'indukan')->count();
        $anakan  = $this->activeKambingQuery()->where('status_ternak', 'anakan')->count();

        $totalKapasitas = (int) Kandang::sum('kapasitas_maksimal');
        $okupansiPersen = $totalKapasitas > 0 ? round(($totalAktif / $totalKapasitas) * 100, 1) : 0;

        $perRas = $this->activeKambingQuery()
            ->selectRaw('jenis_ras as ras, COUNT(*) as total')
            ->groupBy('jenis_ras')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($r) => ['ras' => $r->ras ?: 'Lainnya', 'total' => (int) $r->total])
            ->values();

        $penghuniPerKandang = $this->activeKambingQuery()
            ->selectRaw('id_kandang, COUNT(*) as total')
            ->whereNotNull('id_kandang')
            ->groupBy('id_kandang')
            ->pluck('total', 'id_kandang');

        $perKandang = Kandang::orderBy('blok_kandang')->get()->map(function ($k) use ($penghuniPerKandang) {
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
        });

        // --- B. Kesehatan & Tingkat Kesembuhan ---
        $sedangSakit = Penyakit::aktif()->count();
        $diIsolasi   = Penyakit::aktif()->diKandangIsolasi()->count();

        $sembuhBulanIni = Penyakit::whereNotNull('tanggal_sembuh')
            ->whereNull('tanggal_kematian')
            ->whereMonth('tanggal_sembuh', $bulan)
            ->whereYear('tanggal_sembuh', $tahun)
            ->count();

        $matiBulanIni = Penyakit::whereNotNull('tanggal_kematian')
            ->whereMonth('tanggal_kematian', $bulan)
            ->whereYear('tanggal_kematian', $tahun)
            ->count();

        $totalKasusAll = Penyakit::count();
        $sembuhAll     = Penyakit::whereNotNull('tanggal_sembuh')->whereNull('tanggal_kematian')->count();
        $matiAll       = Penyakit::whereNotNull('tanggal_kematian')->count();
        $selesaiAll    = $sembuhAll + $matiAll;

        $tingkatKesembuhanAll     = $totalKasusAll > 0 ? round(($sembuhAll / $totalKasusAll) * 100, 1) : 100.0;
        $tingkatKesembuhanSelesai = $selesaiAll > 0 ? round(($sembuhAll / $selesaiAll) * 100, 1) : 100.0;

        // --- C. Kelahiran & Perkawinan Bulan Ini ---
        $perkawinanBulanIni = Perkawinan::whereMonth('tanggal_kawin', $bulan)
            ->whereYear('tanggal_kawin', $tahun)
            ->count();

        $kelahiranPerkawinan = $this->totalKelahiranPerkawinan($bulan, $tahun);
        $kelahiranKambing    = Kambing::whereMonth('tanggal_lahir', $bulan)
            ->whereYear('tanggal_lahir', $tahun)
            ->count();

        // Total kelahiran resmi = akumulasi litter_size pada perkawinan yang melahirkan bulan ini.
        $kelahiranBulanIni = $kelahiranPerkawinan;

        $estimasiLahirBulanIni = Perkawinan::whereNull('tanggal_melahirkan')
            ->get()
            ->filter(function (Perkawinan $p) use ($bulan, $tahun) {
                $estimasi = $p->tanggal_kawin?->copy()->addDays(150);

                return $estimasi
                    && (int) $estimasi->month === $bulan
                    && (int) $estimasi->year === $tahun;
            })
            ->count();

        // --- D. Grafik Tren 6 Bulan Terakhir ---
        $grafikKesembuhan = [];
        $grafikKelahiran  = [];

        for ($i = 5; $i >= 0; $i--) {
            $tgl = Carbon::create($tahun, $bulan, 1)->subMonths($i);
            $m   = (int) $tgl->month;
            $y   = (int) $tgl->year;
            $lbl = mb_substr(self::NAMA_BULAN[$m], 0, 3) . ' ' . $y;

            $kasusBaru = Penyakit::whereMonth('tanggal_sakit', $m)->whereYear('tanggal_sakit', $y)->count();
            $sembuhBln = Penyakit::whereNotNull('tanggal_sembuh')->whereNull('tanggal_kematian')
                ->whereMonth('tanggal_sembuh', $m)->whereYear('tanggal_sembuh', $y)->count();
            $matiBln   = Penyakit::whereNotNull('tanggal_kematian')
                ->whereMonth('tanggal_kematian', $m)->whereYear('tanggal_kematian', $y)->count();

            // Persentase dihitung dari kasus yang tuntas pada bulan tersebut.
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

            $kawinBln = Perkawinan::whereMonth('tanggal_kawin', $m)->whereYear('tanggal_kawin', $y)->count();
            $lahirBln = $this->totalKelahiranPerkawinan($m, $y);

            $grafikKelahiran[] = [
                'label'      => $lbl,
                'perkawinan' => $kawinBln,
                'kelahiran'  => $lahirBln,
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
                'siap_jual'       => 0,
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

    /* ==================================================================
     * LAPORAN 1: REKAP POPULASI & PERKEMBANGAN KAMBING
     * ================================================================== */

    public function getRekapPopulasi(int $bulan, int $tahun, array $filters = []): array
    {
        $periode = $this->infoPeriode($bulan, $tahun);

        $query = Kambing::query()->with('kandang');

        if (! empty($filters['kandang_id'])) {
            $query->where('id_kandang', $filters['kandang_id']);
        }
        if (! empty($filters['jenis_kelamin'])) {
            $query->where('jenis_kelamin', $filters['jenis_kelamin']);
        }
        if (! empty($filters['status'])) {
            $query->where('status_ternak', $filters['status']);
        }

        $daftarKambing = $query->orderBy('id_kambing')->get();

        // Kondisi fisik terbaru sampai akhir bulan terpilih.
        $kondisiBulanIni = KondisiFisik::whereDate('tanggal_cek', '<=', $periode['akhir']->toDateString())
            ->orderByDesc('tanggal_cek')
            ->orderByDesc('id_kondisi')
            ->get()
            ->groupBy('id_kambing');

        $daftarKambing->each(function ($k) use ($kondisiBulanIni) {
            $riwayat = $kondisiBulanIni->get($k->id_kambing, collect());
            $terbaru = $riwayat->first();
            $sebelum = $riwayat->skip(1)->first();

            $k->berat_terakhir   = $terbaru ? (float) $terbaru->berat_badan : null;
            $k->suhu_terakhir    = $terbaru ? (float) $terbaru->suhu_tubuh : null;
            $k->tgl_cek_terakhir = $terbaru?->tanggal_cek;
            $k->selisih_berat    = ($terbaru && $sebelum)
                ? round((float) $terbaru->berat_badan - (float) $sebelum->berat_badan, 2)
                : null;
        });

        $aktifList = $daftarKambing->where('status_aktif', true);

        $kambingMasukBulanIni = $daftarKambing->filter(function ($k) use ($periode) {
            $tgl = $k->created_at ?? $k->tanggal_lahir;

            return $tgl && $tgl->between($periode['awal'], $periode['akhir']);
        })->count();

        $kematianBulanIni = Penyakit::whereNotNull('tanggal_kematian')
            ->whereMonth('tanggal_kematian', $periode['bulan'])
            ->whereYear('tanggal_kematian', $periode['tahun'])
            ->count();

        $kelahiranBulanIni = $this->totalKelahiranPerkawinan($periode['bulan'], $periode['tahun']);

        $beratList = $aktifList->pluck('berat_terakhir')->filter(fn ($v) => $v !== null);
        $rataBerat = $beratList->isNotEmpty() ? round($beratList->avg(), 2) : 0;

        $kandangs = Kandang::orderBy('blok_kandang')->get();
        $rekapKandang = $kandangs->map(function ($kd) use ($aktifList) {
            $penghuni = $aktifList->filter(fn ($k) => (int) $k->id_kandang === (int) $kd->id_kandang);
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
            ];
        });

        $rekapRas = $aktifList->groupBy(fn ($k) => $k->jenis_ras ?: 'Lainnya')
            ->map(function (Collection $items, string $ras) {
                return [
                    'ras'     => $ras,
                    'jantan'  => $items->where('jenis_kelamin', 'jantan')->count(),
                    'betina'  => $items->where('jenis_kelamin', 'betina')->count(),
                    'indukan' => $items->where('status_ternak', 'indukan')->count(),
                    'anakan'  => $items->where('status_ternak', 'anakan')->count(),
                    'total'   => $items->count(),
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
                'indukan'             => $aktifList->where('status_ternak', 'indukan')->count(),
                'anakan'              => $aktifList->where('status_ternak', 'anakan')->count(),
                'siap_jual'           => 0,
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

    /* ==================================================================
     * LAPORAN 2: RIWAYAT KESEHATAN & PENYAKIT BULANAN
     * ================================================================== */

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

        $kasusBaru   = $kasusPenyakit->filter(fn ($p) => $p->tanggal_sakit && $p->tanggal_sakit->between($periode['awal'], $periode['akhir']))->count();
        $sembuh      = $kasusPenyakit->filter(fn ($p) => $p->status === 'sembuh')->count();
        $mati        = $kasusPenyakit->filter(fn ($p) => $p->status === 'mati')->count();
        $masihSakit  = $kasusPenyakit->filter(fn ($p) => $p->status === 'sakit')->count();
        $diIsolasi   = $kasusPenyakit->filter(fn ($p) => $p->status === 'sakit' && $p->diIsolasi())->count();

        $totalKasus        = $kasusPenyakit->count();
        $tingkatKesembuhan = $totalKasus > 0 ? round(($sembuh / $totalKasus) * 100, 1) : 100.0;

        // Rekap berdasarkan gejala utama (kolom diagnosa tidak ada di ERD).
        $rekapGejala = $kasusPenyakit
            ->groupBy(fn ($p) => Str::limit(trim($p->gejala) ?: 'Tanpa Gejala', 60))
            ->map(function (Collection $items, string $gejala) {
                return [
                    'gejala'         => $gejala,
                    'jumlah'         => $items->count(),
                    'sembuh'         => $items->where('status', 'sembuh')->count(),
                    'sakit'          => $items->where('status', 'sakit')->count(),
                    'mati'           => $items->where('status', 'mati')->count(),
                    'rata_lama_hari' => round($items->avg('lama_sakit') ?? 0, 1),
                ];
            })
            ->sortByDesc('jumlah')
            ->values();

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
            'rekap_gejala'      => $rekapGejala,
            'kasus_penyakit'    => $kasusPenyakit,
            'pemeriksaan_fisik' => $pemeriksaanFisik,
        ];
    }

    /* ==================================================================
     * LAPORAN 3: PERKAWINAN & KELAHIRAN BULANAN
     * ================================================================== */

    public function getLaporanPerkawinan(int $bulan, int $tahun, array $filters = []): array
    {
        $periode = $this->infoPeriode($bulan, $tahun);

        $perkawinanBulanIni = Perkawinan::with(['pejantan', 'betina', 'user'])
            ->whereBetween('tanggal_kawin', [$periode['awal']->toDateString(), $periode['akhir']->toDateString()])
            ->orderByDesc('tanggal_kawin')
            ->get();

        $melahirkanBulanIni = Perkawinan::with(['pejantan', 'betina', 'user'])
            ->whereBetween('tanggal_melahirkan', [$periode['awal']->toDateString(), $periode['akhir']->toDateString()])
            ->orderBy('tanggal_melahirkan')
            ->get();

        $semuaTerkait = $perkawinanBulanIni
            ->merge($melahirkanBulanIni)
            ->unique('id_perkawinan')
            ->sortByDesc('tanggal_kawin')
            ->values();

        $kelahiranKambingList = Kambing::with('kandang')
            ->whereBetween('tanggal_lahir', [$periode['awal']->toDateString(), $periode['akhir']->toDateString()])
            ->orderByDesc('tanggal_lahir')
            ->get();

        $totalAnakLahir = (int) $melahirkanBulanIni->sum('litter_size');

        $indukanMelahirkan = $melahirkanBulanIni->count();
        $menungguLahir     = Perkawinan::whereNull('tanggal_melahirkan')->count();

        $rataAnak = $melahirkanBulanIni->whereNotNull('litter_size')->isNotEmpty()
            ? round($melahirkanBulanIni->avg('litter_size'), 2)
            : 0;

        return [
            'periode' => $periode,
            'filters' => $filters,
            'ringkasan' => [
                'total_perkawinan'    => $perkawinanBulanIni->count(),
                'total_melahirkan'    => $indukanMelahirkan,
                'indukan_melahirkan'  => $indukanMelahirkan,
                'total_anak_lahir'    => $totalAnakLahir,
                'menunggu_melahirkan' => $menungguLahir,
                'rata_anak_per_induk' => $rataAnak,
            ],
            'perkawinan_bulan_ini' => $perkawinanBulanIni,
            'melahirkan_bulan_ini' => $melahirkanBulanIni,
            'semua_terkait'        => $semuaTerkait,
            'kelahiran_kambing'    => $kelahiranKambingList,
        ];
    }
}
