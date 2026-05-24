<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use App\Models\Kategori;
use App\Models\BidangLomba;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InovasiController extends Controller
{
    /**
     * Display the inovasi list.
     */
    public function index(): View
    {
        if (auth()->user()->role == 'admin') {
            $inovasis = Inovasi::latest()->get();
        } else {
            $inovasis = Inovasi::where('user_id', Auth::id())->latest()->get();
        }
        return view('inovasi', compact('inovasis'));
    }

    /**
     * Approve inovasi (admin only).
     */
    public function approve($id): RedirectResponse
    {
        $inovasi = Inovasi::findOrFail($id);
        $inovasi->update(['status' => 'valid']);
        return redirect()->back()->with('success', 'Inovasi berhasil diverifikasi!');
    }

    /**
     * Reject inovasi (admin only).
     */
    public function reject($id): RedirectResponse
    {
        $inovasi = Inovasi::findOrFail($id);
        $inovasi->update(['status' => 'ditolak']);
        return redirect()->back()->with('success', 'Inovasi ditolak!');
    }

    /**
     * Delete inovasi.
     */
    public function destroy($id): RedirectResponse
    {
        $inovasi = Inovasi::findOrFail($id);

        if (auth()->user()->role != 'admin' && $inovasi->user_id != auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses!');
        }

        $inovasi->delete();
        return redirect()->back()->with('success', 'Inovasi berhasil dihapus!');
    }

    /**
     * Display the registration form.
     */
    public function create(): View
    {
        if (auth()->user()->role != 'peserta') {
            return redirect()->route('dashboard')->with('error', 'Hanya peserta yang dapat mendaftarkan inovasi!');
        }
        $kategoris = Kategori::all();
        $bidangLombas = BidangLomba::all();
        return view('pendaftaran-inovasi', compact('kategoris', 'bidangLombas'));
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_inovator' => ['required', 'string', 'max:255'],
            'kategori_peserta' => ['nullable', 'string'],
            'kategori' => ['nullable', 'string'],
            'nama_inovasi' => ['required', 'string', 'max:255'],
            'kelurahan' => ['nullable', 'string', 'max:255'],
            'kecamatan' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'kategori_pan' => ['nullable', 'string', 'max:255'],
            'asal_instansi' => ['nullable', 'string', 'max:255'],
            'bidang_lomba' => ['nullable', 'string'],
            'deskripsi_singkat' => ['required', 'string'],
            'file_proposal' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'file_dokumentasi' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $fileProposalPath = $request->file('file_proposal') ? $request->file('file_proposal')->store('proposal', 'public') : null;
        $fileDokumentasiPath = $request->file('file_dokumentasi') ? $request->file('file_dokumentasi')->store('dokumentasi', 'public') : null;

        Inovasi::create([
            'user_id' => Auth::id(),
            'judul' => $request->nama_inovasi,
            'kategori' => $request->kategori,
            'bidang_lomba' => $request->bidang_lomba,
            'deskripsi' => $request->deskripsi_singkat,
            'nama_inovator' => $request->nama_inovator,
            'no_hp_inovator' => auth()->user()->phone ?? '',
            'instansi' => $request->asal_instansi,
            'dokumen' => $fileProposalPath,
            'foto' => $fileDokumentasiPath,
            'video' => null,
            'status' => 'draft',
            'kategori_peserta' => $request->kategori_peserta,
            'nama_inovasi' => $request->nama_inovasi,
            'kelurahan' => $request->kelurahan,
            'kecamatan' => $request->kecamatan,
            'alamat' => $request->alamat,
            'kategori_pan' => $request->kategori_pan,
            'asal_instansi' => $request->asal_instansi,
            'deskripsi_singkat' => $request->deskripsi_singkat,
            'file_proposal' => $fileProposalPath,
            'file_dokumentasi' => $fileDokumentasiPath,
        ]);

        return redirect()->route('inovasi')->with('success', 'Inovasi berhasil didaftarkan!');
    }
}
