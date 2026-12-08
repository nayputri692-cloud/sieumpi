<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Models\Produk;
use App\Models\Event;

class LandingController extends Controller
{
    public function index()
    {
        $umkms = Umkm::where('status', 'approved')->latest()->get();
        $events = Event::latest()->take(3)->get(); // Ambil 3 event untuk landing page
        return view('landing', compact('umkms', 'events'));
    }

    public function show($id)
    {
        $umkm = Umkm::findOrFail($id);
        $produks = $umkm->produks; 
        return view('detail-stand', compact('umkm', 'produks'));
    }

    public function showProduk($id)
    {
        $produk = Produk::with('umkm')->findOrFail($id);
        return view('detail-produk', compact('produk'));
    }
}