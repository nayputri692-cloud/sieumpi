<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Umkm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    // 1. Tambah Produk
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'tanggal_produksi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $umkm = Umkm::where('user_id', Auth::id())->first();
        if (!$umkm) return back()->with('error', 'Lengkapi profil stand dulu!');

        $gambarPath = $request->hasFile('gambar') ? $request->file('gambar')->store('produk', 'public') : null;

        Produk::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'tanggal_produksi' => $request->tanggal_produksi,
            'gambar' => $gambarPath,
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan!');
    }

    // 2. Tampilkan Form Edit Produk
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        if ($produk->umkm->user_id !== Auth::id()) abort(403);
        return view('umkm.produk.edit', compact('produk'));
    }

    // 3. Simpan Perubahan Edit
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
        ]);

        $produk = Produk::findOrFail($id);
        if ($produk->umkm->user_id !== Auth::id()) abort(403);

        $produk->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
        ]);

        return redirect()->route('umkm.dashboard')->with('success', 'Produk berhasil diperbarui!');
    }

    // 4. Hapus Produk
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        if ($produk->umkm->user_id !== Auth::id()) abort(403);

        if ($produk->gambar) Storage::disk('public')->delete($produk->gambar);
        $produk->delete();
        
        return back()->with('success', 'Produk berhasil dihapus!');
    }
}