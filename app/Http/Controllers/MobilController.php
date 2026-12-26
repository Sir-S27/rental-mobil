<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Exception;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    private function validasi(Request $request, $id = null): array
    {
        return $request->validate([
            'kode_mobil' => 'required|max:20|unique:mobil,kode_mobil,' . $id,
            'merk' => 'required|max:100',
            'model' => 'required|max:100',
            'tahun' => 'required|integer|between:1980,' . (date('Y') + 1),
            'no_polisi' => 'required|max:15|unique:mobil,no_polisi,' . $id,
            'harga_sewa_harian' => 'required|integer|min:1|max:10000000',
            'keterangan' => 'nullable|max:255',
        ], [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah dipakai.',
        ]);
    }

    public function index(Request $request)
    {
        $mobil = Mobil::when($request->cari, fn ($q, $cari) => $q->where('merk', 'like', "%$cari%"))
            ->paginate(5)->withQueryString();

        return view('mobil.index', compact('mobil'));
    }

    public function create()
    {
        return view('mobil.create');
    }

    public function store(Request $request)
    {
        Mobil::create($this->validasi($request));

        return redirect()->route('mobil.index')->with('success', 'Mobil berhasil disimpan');
    }

    public function edit($id)
    {
        $mobil = Mobil::findOrFail($id);

        return view('mobil.edit', compact('mobil'));
    }

    public function update(Request $request, $id)
    {
        Mobil::findOrFail($id)->update($this->validasi($request, $id));

        return redirect()->route('mobil.index')->with('success', 'Mobil berhasil diedit');
    }

    public function destroy($id)
    {
        try {
            Mobil::findOrFail($id)->delete();

            return back()->with('success', 'Mobil berhasil dihapus');
        } catch (Exception $e) {
            return back()->with('error', 'Mobil sudah dipakai di transaksi');
        }
    }
}