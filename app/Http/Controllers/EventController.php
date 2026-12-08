<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->get();
        return view('admin.event', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_event' => 'required',
            'tanggal' => 'required|date',
            'lokasi' => 'required',
        ]);

        Event::create($request->all());
        return redirect()->back()->with('success', 'Event berhasil ditambahkan!');
    }
}