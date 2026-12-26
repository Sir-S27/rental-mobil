<?php


namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function index()
    {
        $rental = Rental::with('pelanggan', 'mobil', 'user')->latest('id')->paginate(5);

        return view('rental.index', compact('rental'));
    }

    public function create()
    {
        return view('rental.create', [
            'pelanggan' => Pelanggan::orderBy('nama')->get(),
            'mobil' => Mobil::where('status', 'tersedia')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'mobil_id' => 'required|exists:mobil,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_sewa',
            'keterangan' => 'nullable|max:255',
        ], [
            'required' => ':attribute wajib diisi.',
            'after' => 'Tanggal kembali harus setelah tanggal sewa.',
        ]);

        $berhasil = DB::transaction(function () use ($data) {
            // Kunci baris mobil supaya tidak disewa dua kali bersamaan
            $mobil = Mobil::lockForUpdate()->findOrFail($data['mobil_id']);

            if ($mobil->status !== 'tersedia') {
                return false;
            }

            $hari = (int) Carbon::parse($data['tanggal_sewa'])->diffInDays($data['tanggal_kembali']);

            Rental::create($data + [
                'user_id' => auth()->id(),
                'total_hari' => $hari,
                'total_bayar' => $hari * $mobil->harga_sewa_harian,
                'status' => 'disewa',
            ]);

            $mobil->update(['status' => 'disewa']);

            return true;
        });

        if (! $berhasil) {
            return back()->withInput()->with('error', 'Mobil sedang disewa');
        }

        return redirect()->route('rental.index')->with('success', 'Rental berhasil disimpan');
    }

    public function selesai($id)
    {
        DB::transaction(function () use ($id) {
            $rental = Rental::lockForUpdate()->findOrFail($id);

            if ($rental->status === 'disewa') {
                $rental->update(['status' => 'selesai']);
                $rental->mobil->update(['status' => 'tersedia']);
            }
        });

        return back()->with('success', 'Mobil sudah dikembalikan');
    }
}
