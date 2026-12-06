<?php

namespace App\Http\Controllers;

use App\Http\Requests\KandangRequest;
use App\Models\Kandang;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KandangController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $kategori = $request->input('kategori');

        $query = Kandang::query()->withCount('kambing');

        if (! empty($search)) {
            $query->where('blok_kandang', 'like', "%{$search}%");
        }

        if (! empty($kategori) && in_array($kategori, ['jantan', 'betina', 'isolasi'], true)) {
            $query->where('kategori', $kategori);
        }

        $totalKandang   = Kandang::count();
        $totalKapasitas = Kandang::sum('kapasitas_maksimal');
        $kandangJantan  = Kandang::where('kategori', 'jantan')->count();
        $kandangBetina  = Kandang::where('kategori', 'betina')->count();
        $kandangIsolasi = Kandang::where('kategori', 'isolasi')->count();

        $kandangs = $query->orderBy('blok_kandang', 'asc')->paginate(10)->withQueryString();

        return view('kandang.index', compact(
            'kandangs',
            'totalKandang',
            'totalKapasitas',
            'kandangJantan',
            'kandangBetina',
            'kandangIsolasi',
            'search',
            'kategori'
        ));
    }

    public function create(): View
    {
        abort_unless(auth()->user()?->isPemilik(), 403);

        return view('kandang.create');
    }

    public function store(KandangRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()?->isPemilik(), 403);

        $kandang = Kandang::create($request->validated());

        return redirect()->route('kandang.index')
            ->with('success', "Kandang {$kandang->blok_kandang} berhasil ditambahkan!");
    }

    public function show(Kandang $kandang): View
    {
        // Sumber data yang sama dengan halaman Data Kambing: model Kambing berdasarkan id_kandang.
        $kambing = $kandang->kambing()
            ->with('kandang')
            ->orderBy('id_kambing')
            ->get();

        return view('kandang.show', compact('kandang', 'kambing'));
    }

    public function edit(Kandang $kandang): View
    {
        abort_unless(auth()->user()?->isPemilik(), 403);

        return view('kandang.edit', compact('kandang'));
    }

    public function update(KandangRequest $request, Kandang $kandang): RedirectResponse
    {
        abort_unless(auth()->user()?->isPemilik(), 403);

        $kandang->update($request->validated());

        return redirect()->route('kandang.index')
            ->with('success', "Data Kandang {$kandang->blok_kandang} berhasil diperbarui!");
    }

    public function destroy(Kandang $kandang): RedirectResponse
    {
        abort_unless(auth()->user()?->isPemilik(), 403);

        $blok = $kandang->blok_kandang;

        try {
            $kandang->delete();
        } catch (QueryException $e) {
            return redirect()->route('kandang.index')
                ->with('error', "Kandang {$blok} tidak bisa dihapus karena masih memiliki kambing terdaftar.");
        }

        return redirect()->route('kandang.index')
            ->with('success', "Kandang {$blok} berhasil dihapus dari sistem.");
    }
}
