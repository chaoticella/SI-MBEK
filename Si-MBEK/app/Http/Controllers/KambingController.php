<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKambingRequest;
use App\Http\Requests\UpdateKambingRequest;
use App\Models\Kambing;
use App\Models\Kandang;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class KambingController extends Controller
{
    public function index(Request $request)
    {
        $search       = $request->input('search');
        $kandangId    = $request->input('kandang');
        $jenisKelamin = $request->input('jenis_kelamin');
        $statusTernak = $request->input('status_ternak');

        $query = Kambing::with('kandang');

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('jenis_ras', 'like', "%{$search}%");

                // Kode kambing dibentuk dari id_kambing (contoh: KMB-001).
                $id = (int) preg_replace('/\D/', '', $search);
                if ($id > 0) {
                    $q->orWhere('id_kambing', $id);
                }
            });
        }

        if (! empty($kandangId) && is_numeric($kandangId)) {
            $query->where('id_kandang', $kandangId);
        }

        if (in_array($jenisKelamin, ['jantan', 'betina'], true)) {
            $query->where('jenis_kelamin', $jenisKelamin);
        }

        if (in_array($statusTernak, ['indukan', 'anakan'], true)) {
            $query->where('status_ternak', $statusTernak);
        }

        $kambing = $query->orderBy('id_kambing')->paginate(10)->withQueryString();
        $kandangs = Kandang::orderBy('blok_kandang')->get();

        return view('kambing.index', compact(
            'kambing',
            'kandangs',
            'search',
            'kandangId',
            'jenisKelamin',
            'statusTernak'
        ));
    }

    public function create()
    {
        $kandangs = Kandang::orderBy('blok_kandang')->get();

        return view('kambing.create', compact('kandangs'));
    }

    public function store(StoreKambingRequest $request)
    {
        Kambing::create($request->validated());

        return redirect()->route('kambing.index')
            ->with('success', 'Data kambing berhasil ditambahkan.');
    }

    public function show(Kambing $kambing)
    {
        $kambing->load([
            'kandang',
            'perkawinanSebagaiPejantan.betina',
            'perkawinanSebagaiBetina.pejantan',
        ]);

        return view('kambing.show', compact('kambing'));
    }

    public function edit(Kambing $kambing)
    {
        $kandangs = Kandang::orderBy('blok_kandang')->get();

        return view('kambing.edit', compact('kambing', 'kandangs'));
    }

    public function update(UpdateKambingRequest $request, Kambing $kambing)
    {
        $kambing->update($request->validated());

        return redirect()->route('kambing.index')
            ->with('success', 'Data kambing berhasil diperbarui.');
    }

    public function destroy(Kambing $kambing)
    {
        abort_unless(auth()->user()?->isPemilik(), 403);

        try {
            $kambing->delete();
        } catch (QueryException $e) {
            return redirect()->route('kambing.index')
                ->with('error', 'Kambing tidak bisa dihapus karena sudah tercatat di data perkawinan.');
        }

        return redirect()->route('kambing.index')
            ->with('success', 'Data kambing berhasil dihapus.');
    }
}
