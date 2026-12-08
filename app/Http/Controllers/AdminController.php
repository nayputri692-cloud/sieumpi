<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $umkms = Umkm::latest()->get();
        $totalUmkm = Umkm::count();
        $totalPending = Umkm::where('status', 'pending')->count();
        $totalProduk = Produk::count();
        
        $topStands = Umkm::withCount('produks')->orderByDesc('produks_count')->take(3)->get();
        
        $chartLabels = $umkms->pluck('nama_usaha');
        $chartData = $umkms->map(fn($u) => $u->produks()->count());
        
        $sektorLabels = ['Kuliner', 'Fashion', 'Kriya', 'Pertanian'];
        $sektorData = [
            Umkm::where('kategori', 'like', '%Kuliner%')->count(),
            Umkm::where('kategori', 'like', '%Fashion%')->count(),
            Umkm::where('kategori', 'like', '%Kriya%')->count(),
            Umkm::where('kategori', 'like', '%Pertanian%')->count(),
        ];

        return view('admin.dashboard', compact('umkms', 'totalUmkm', 'totalPending', 'totalProduk', 'topStands', 'chartLabels', 'chartData', 'sektorLabels', 'sektorData'));
    }

    public function create()
    {
        return view('admin.umkm.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'kategori' => 'required|string',
            'alamat' => 'required|string',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        $gambarPath = $request->file('gambar')->store('umkm', 'public');

        Umkm::create([
            'user_id' => auth()->id(),
            'nama_usaha' => $request->nama_usaha,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'alamat' => $request->alamat,
            'gambar' => $gambarPath,
            'status' => 'approved', 
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Data Stand UMKM berhasil ditambahkan!');
    }

    public function approve($id)
    {
        $umkm = Umkm::findOrFail($id);
        $umkm->status = 'approved';
        $umkm->save();

        return redirect()->back()->with('success', 'Stand UMKM berhasil disetujui!');
    }

    public function edit($id)
    {
        $umkm = Umkm::findOrFail($id);
        return view('admin.umkm.form-edit', compact('umkm'));
    }

    public function update(Request $request, $id)
    {
        $umkm = Umkm::findOrFail($id);

        $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'kategori' => 'required|string',
            'alamat' => 'required|string',
            'status' => 'required|in:pending,approved,rejected',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($umkm->gambar) {
                Storage::disk('public')->delete($umkm->gambar);
            }
            $umkm->gambar = $request->file('gambar')->store('umkm', 'public');
        }

        $umkm->nama_usaha = $request->nama_usaha;
        $umkm->kategori = $request->kategori;
        $umkm->alamat = $request->alamat;
        $umkm->status = $request->status;
        $umkm->save();

        return redirect()->route('admin.stand')->with('success', 'Data UMKM berhasil diperbarui!');
    }

    // FUNGSI HAPUS DI TARUH DI SINI
    public function destroy($id)
    {
        $umkm = Umkm::findOrFail($id);
        
        if ($umkm->gambar) {
            Storage::disk('public')->delete($umkm->gambar);
        }

        $umkm->delete();

        return redirect()->route('admin.stand')->with('success', 'Data Stand berhasil dihapus!');
    }
}