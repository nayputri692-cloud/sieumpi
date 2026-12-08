<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $umkms = Umkm::where('status', 'approved')->latest()->get();
        return view('landing', compact('umkms'));
    }

    public function show($id)
    {
        $umkm = Umkm::findOrFail($id);
        $produks = $umkm->produks; 
        
        return view('detail-stand', compact('umkm', 'produks'));
    }
}