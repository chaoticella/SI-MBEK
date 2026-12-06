<?php

namespace App\Http\Controllers;

use App\Services\LaporanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function __construct(private readonly LaporanService $laporanService)
    {
    }

    /**
     * Halaman pusat laporan bulanan.
     */
    public function index(): View
    {
        return view('laporan.index');
    }

    /**
     * Laporan 1: Rekap Populasi & Perkembangan Kambing.
     */
    public function populasi(Request $request): View
    {
        [$bulan, $tahun] = $this->resolvePeriode($request);
        $filters = $request->only(['kandang_id', 'jenis_kelamin', 'status']);
        $data    = $this->laporanService->getRekapPopulasi($bulan, $tahun, $filters);

        return view('laporan.populasi', [
            'jenis'       => 'populasi',
            'title'       => 'Rekap Populasi & Perkembangan Kambing',
            'bulan'       => $bulan,
            'tahun'       => $tahun,
            'daftarBulan' => $this->laporanService->daftarBulan(),
            'data'        => $data,
            'filters'     => $filters,
        ]);
    }

    /**
     * Laporan 2: Riwayat Kesehatan & Penyakit Bulanan.
     */
    public function kesehatan(Request $request): View
    {
        [$bulan, $tahun] = $this->resolvePeriode($request);
        $filters = $request->only(['status']);
        $data    = $this->laporanService->getLaporanKesehatan($bulan, $tahun, $filters);

        return view('laporan.kesehatan', [
            'jenis'       => 'kesehatan',
            'title'       => 'Laporan Riwayat Kesehatan & Penyakit Bulanan',
            'bulan'       => $bulan,
            'tahun'       => $tahun,
            'daftarBulan' => $this->laporanService->daftarBulan(),
            'data'        => $data,
            'filters'     => $filters,
        ]);
    }

    /**
     * Laporan 3: Perkawinan & Kelahiran Bulanan.
     */
    public function perkawinan(Request $request): View
    {
        [$bulan, $tahun] = $this->resolvePeriode($request);
        $data = $this->laporanService->getLaporanPerkawinan($bulan, $tahun);

        return view('laporan.perkawinan', [
            'jenis'       => 'perkawinan',
            'title'       => 'Laporan Perkawinan & Kelahiran Bulanan',
            'bulan'       => $bulan,
            'tahun'       => $tahun,
            'daftarBulan' => $this->laporanService->daftarBulan(),
            'data'        => $data,
            'filters'     => [],
        ]);
    }

    /**
     * Pratinjau Cetak (Standalone Print-Ready View tanpa sidebar/navbar).
     */
    public function cetak(Request $request, string $jenis): View
    {
        [$bulan, $tahun] = $this->resolvePeriode($request);
        $payload = $this->resolveReportPayload($jenis, $bulan, $tahun, $request);

        return view('laporan.cetak', array_merge($payload, [
            'dicetakOleh' => Auth::user()?->name ?? 'Pengelola Peternakan',
            'waktuCetak'  => now(),
        ]));
    }

    /**
     * Export / Unduh Laporan Format PDF (via DomPDF).
     */
    public function pdf(Request $request, string $jenis): Response|View
    {
        [$bulan, $tahun] = $this->resolvePeriode($request);
        $payload = $this->resolveReportPayload($jenis, $bulan, $tahun, $request);

        $viewData = array_merge($payload, [
            'dicetakOleh' => Auth::user()?->name ?? 'Pengelola Peternakan',
            'waktuCetak'  => now(),
            'isPdf'       => true,
        ]);

        if (! class_exists(Pdf::class)) {
            return view('laporan.cetak', $viewData);
        }

        $filename = sprintf(
            'Laporan-%s-SI-MBEK-%04d-%02d.pdf',
            ucfirst($jenis),
            $tahun,
            $bulan
        );

        $pdf = Pdf::loadView('laporan.pdf.template', $viewData)
            ->setPaper('a4', 'portrait');

        if ($request->query('mode') === 'stream') {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    /* ================================================================
     *  INTERNAL HELPERS
     * ================================================================ */

    private function resolvePeriode(Request $request): array
    {
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        $bulan = max(1, min(12, $bulan));
        $tahun = max(2020, min(2100, $tahun));

        return [$bulan, $tahun];
    }

    private function resolveReportPayload(string $jenis, int $bulan, int $tahun, Request $request): array
    {
        return match ($jenis) {
            'populasi' => [
                'jenis'    => 'populasi',
                'title'    => 'Rekap Populasi & Perkembangan Kambing',
                'subtitle' => 'Laporan resmi jumlah populasi, komposisi ras, okupansi kandang, dan perkembangan fisik ternak.',
                'partial'  => 'laporan.partials.tabel-populasi',
                'data'     => $this->laporanService->getRekapPopulasi(
                    $bulan,
                    $tahun,
                    $request->only(['kandang_id', 'jenis_kelamin', 'status'])
                ),
            ],
            'kesehatan' => [
                'jenis'    => 'kesehatan',
                'title'    => 'Laporan Riwayat Kesehatan & Penyakit Bulanan',
                'subtitle' => 'Laporan kasus penyakit, diagnosa, penanganan obat/vaksin, tingkat kesembuhan, dan kondisi fisik ternak.',
                'partial'  => 'laporan.partials.tabel-kesehatan',
                'data'     => $this->laporanService->getLaporanKesehatan(
                    $bulan,
                    $tahun,
                    $request->only(['status'])
                ),
            ],
            'perkawinan' => [
                'jenis'    => 'perkawinan',
                'title'    => 'Laporan Perkawinan & Kelahiran Bulanan',
                'subtitle' => 'Laporan pencatatan perkawinan, estimasi kelahiran, dan realisasi kelahiran anak kambing.',
                'partial'  => 'laporan.partials.tabel-perkawinan',
                'data'     => $this->laporanService->getLaporanPerkawinan($bulan, $tahun),
            ],
            default => abort(404, 'Jenis laporan tidak ditemukan.'),
        };
    }
}
