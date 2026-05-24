<?php

namespace App\Http\Controllers;

use App\Models\BidangLomba;
use Illuminate\Http\Request;

class BidangLombaController extends Controller
{
    public function index()
    {
        $bidangLombas = BidangLomba::all();
        return view('bidang-lomba', compact('bidangLombas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bidang' => 'required|string|max:255',
        ]);

        BidangLomba::create([
            'nama_bidang' => $request->nama_bidang,
        ]);

        return redirect()->route('bidang-lomba')->with('success', 'Bidang Lomba berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $bidangLomba = BidangLomba::findOrFail($id);
        $bidangLomba->delete();

        return redirect()->route('bidang-lomba')->with('success', 'Bidang Lomba berhasil dihapus');
    }
}
