<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Exception;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    private function validasi(Request $request, $id = null): array
    {
        return $request->validate([
            'kode_pelanggan' => 'required|max:20|unique:pelanggan,kode_pelanggan,' . $id,
            'nama' => 'required|max:100',
            'no_hp' => 'required|numeric|digits_between:8,15',
            'alamat' => 'required',
            'no_ktp' => 'required|digits:16',
            'keterangan' => 'nullable|max:255',
        ], [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah dipakai.',
            'digits' => ':attribute harus :digits angka.',
        ]);
    }

    public function index(Request $request)
    {
        $pelanggan = Pelanggan::when($request->cari, fn ($q, $cari) => $q->where('nama', 'like', "%$cari%"))
            ->paginate(5)->withQueryString();

        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        Pelanggan::create($this->validasi($request));

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil disimpan');
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, $id)
    {
        Pelanggan::findOrFail($id)->update($this->validasi($request, $id));

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil diedit');
    }

    public function destroy($id)
    {
        try {
            Pelanggan::findOrFail($id)->delete();

            return back()->with('success', 'Pelanggan berhasil dihapus');
        } catch (Exception $e) {
            return back()->with('error', 'Pelanggan sudah dipakai di transaksi');
        }
    }
}