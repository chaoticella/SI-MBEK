<?php

namespace App\Http\Controllers;

use App\Http\Requests\PerkawinanRequest;
use App\Models\Kambing;
use App\Models\Perkawinan;
use Illuminate\Http\Request;

class PerkawinanController extends Controller
{
    public function index(Request $request)
    {
        $search     = $request->input('search');
        $status     = $request->input('status');
        $idPejantan = $request->input('id_pejantan');
        $idBetina   = $request->input('id_betina');
        $dari       = $request->input('dari');
        $sampai     = $request->input('sampai');

        if ($dari && ! strtotime((string) $dari)) {
            $dari = null;
        }

        if ($sampai && ! strtotime((string) $sampai)) {
            $sampai = null;
        }

        $query = Perkawinan::with(['pejantan', 'betina', 'user']);

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('pejantan', fn ($sub) => $sub->where('jenis_ras', 'like', "%{$search}%"))
                    ->orWhereHas('betina', fn ($sub) => $sub->where('jenis_ras', 'like', "%{$search}%"));

                // Cari berdasarkan kode (KMB-001) atau id kambing.
                $id = (int) preg_replace('/\D/', '', $search);
                if ($id > 0) {
                    $q->orWhere('id_pejantan', $id)->orWhere('id_betina', $id);
                }
            });
        }

        if ($status === 'sudah') {
            $query->whereNotNull('tanggal_melahirkan');
        } elseif ($status === 'menunggu') {
            $query->whereNull('tanggal_melahirkan');
        }

        if (! empty($idPejantan) && is_numeric($idPejantan)) {
            $query->where('id_pejantan', $idPejantan);
        }

        if (! empty($idBetina) && is_numeric($idBetina)) {
            $query->where('id_betina', $idBetina);
        }

        if (! empty($dari)) {
            $query->whereDate('tanggal_kawin', '>=', $dari);
        }

        if (! empty($sampai)) {
            $query->whereDate('tanggal_kawin', '<=', $sampai);
        }

        $perkawinan = $query->latest('tanggal_kawin')->paginate(10)->withQueryString();

        return view('perkawinan.index', [
            'perkawinan' => $perkawinan,
            'pejantans'  => Kambing::where('jenis_kelamin', 'jantan')->orderBy('id_kambing')->get(),
            'betinas'    => Kambing::where('jenis_kelamin', 'betina')->orderBy('id_kambing')->get(),
            'search'     => $search,
            'status'     => $status,
            'idPejantan' => $idPejantan,
            'idBetina'   => $idBetina,
            'dari'       => $dari,
            'sampai'     => $sampai,
        ]);
    }

    public function create()
    {
        abort_unless(auth()->user()?->isPegawai(), 403);

        return view('perkawinan.create', [
            'pejantans' => Kambing::where('jenis_kelamin', 'jantan')->orderBy('id_kambing')->get(),
            'betinas'   => Kambing::where('jenis_kelamin', 'betina')->orderBy('id_kambing')->get(),
        ]);
    }

    public function store(PerkawinanRequest $request)
    {
        abort_unless(auth()->user()?->isPegawai(), 403);

        Perkawinan::create($request->validated() + ['id_user' => auth()->id()]);

        return redirect()->route('perkawinan.index')
            ->with('success', 'Data perkawinan berhasil dicatat.');
    }

    public function show(Perkawinan $perkawinan)
    {
        $perkawinan->load(['pejantan', 'betina', 'user']);

        return view('perkawinan.show', compact('perkawinan'));
    }

    public function edit(Perkawinan $perkawinan)
    {
        abort_unless(auth()->user()?->isPegawai(), 403);

        return view('perkawinan.edit', [
            'perkawinan' => $perkawinan,
            'pejantans'  => Kambing::where('jenis_kelamin', 'jantan')->orderBy('id_kambing')->get(),
            'betinas'    => Kambing::where('jenis_kelamin', 'betina')->orderBy('id_kambing')->get(),
        ]);
    }

    public function update(PerkawinanRequest $request, Perkawinan $perkawinan)
    {
        abort_unless(auth()->user()?->isPegawai(), 403);

        $perkawinan->update($request->validated());

        return redirect()->route('perkawinan.index')
            ->with('success', 'Data perkawinan berhasil diperbarui.');
    }

    public function destroy(Perkawinan $perkawinan)
    {
        abort_unless(auth()->user()?->isPegawai(), 403);

        $perkawinan->delete();

        return redirect()->route('perkawinan.index')
            ->with('success', 'Data perkawinan berhasil dihapus.');
    }
}
