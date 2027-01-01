<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    // Aturan validasi dipakai di store, storeAjax, dan update
    private $aturan = [
        "nama" => "required|max:100",
        "no_hp" => "required|numeric|digits_between:9,15",
        "alamat" => "nullable|max:255"
    ];

    public function index(Request $request)
    {
        $query = Pelanggan::orderBy("nama");

        // Filter pencarian nama
        if ($request->cari) {
            $query->where("nama", "like", "%" . $request->cari . "%");
        }

        $pelanggan = $query->get();
        return view("pelanggan.index", compact("pelanggan"));
    }

    public function create()
    {
        return view("pelanggan.create");
    }

    public function store(Request $request)
    {
        $request->validate($this->aturan);

        Pelanggan::create([
            "nama" => $request->nama,
            "no_hp" => $request->no_hp,
            "alamat" => $request->alamat
        ]);

        return redirect("/pelanggan")->with("success", "Pelanggan berhasil ditambah!");
    }

    // AJAX: tambah pelanggan dari halaman Mulai Sewa tanpa pindah halaman.
    // Kalau validasi gagal, Laravel otomatis membalas JSON dengan status 422.
    public function storeAjax(Request $request)
    {
        $request->validate($this->aturan);

        $pelanggan = Pelanggan::create([
            "nama" => $request->nama,
            "no_hp" => $request->no_hp,
            "alamat" => $request->alamat
        ]);

        return response()->json($pelanggan);
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view("pelanggan.edit", compact("pelanggan"));
    }

    public function update(Request $request, $id)
    {
        $request->validate($this->aturan);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update([
            "nama" => $request->nama,
            "no_hp" => $request->no_hp,
            "alamat" => $request->alamat
        ]);

        return redirect("/pelanggan")->with("success", "Pelanggan berhasil diubah!");
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        if ($pelanggan->sewa()->count() > 0) {
            return back()->with("error", "Pelanggan ini punya riwayat sewa, jadi tidak bisa dihapus.");
        }

        $pelanggan->delete();
        return redirect("/pelanggan")->with("success", "Pelanggan berhasil dihapus!");
    }
}
