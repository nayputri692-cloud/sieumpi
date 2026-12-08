<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Umkm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    public function dashboard()
    {
        $umkm = Umkm::where('user_id', Auth::id())->first();
        return view('umkm.dashboard', compact('umkm'));
    }

    public function editProfil()
    {
        $umkm = Umkm::where('user_id', Auth::id())->first();
        return view('umkm.profil', compact('umkm'));
    }

    public function updateProfil(Request $request)
    {
        // Validasi ketat
        $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'kategori' => 'required|array|min:1',
            'alamat' => 'required|string',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Maks 2MB
        ]);

        $umkm = Umkm::where('user_id', Auth::id())->first();

        // Jika belum punya data stand, buat baru
        if (!$umkm) {
            $umkm = new Umkm();
            $umkm->user_id = Auth::id();
            $umkm->status = 'pending'; 
        }

        // Simpan gambar baru (jika ada)
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($umkm->gambar) {
                Storage::disk('public')->delete($umkm->gambar);
            }
            $umkm->gambar = $request->file('gambar')->store('umkm', 'public');
        }

        // Simpan data teks
        $umkm->nama_usaha = $request->nama_usaha;
        $umkm->kategori = implode(', ', $request->kategori);
        $umkm->alamat = $request->alamat;
        $umkm->deskripsi = $request->deskripsi;
        
        $umkm->save();

        return redirect()->route('umkm.dashboard')->with('success', 'Profil stand berhasil diperbarui!');
    }
}