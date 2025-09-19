<?php

namespace App\Http\Controllers;

use App\Models\Observation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ObservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $observations = \App\Models\Observation::latest()->get();
        return view('observations.index', compact('observations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('observations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'species' => 'required|string|max:255',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'location_name' => 'nullable|string',
            'ai_model' => 'nullable|string',
        ]);

        // Buat objek Observation baru
        $observation = new \App\Models\Observation();
        $observation->user_id = Auth::id(); // 👈 user login yang nulis
        $observation->species = $request->species;
        $observation->description = $request->description;
        $observation->latitude = $request->latitude;
        $observation->longitude = $request->longitude;
        $observation->location_name = $request->location_name;
        $observation->ai_model = $request->ai_model;

        // Simpan foto kalau ada
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
            $observation->photo = $path;
        }

        // Simpan ke database
        $observation->save();

        // Redirect ke index dengan pesan sukses
        return redirect()->route('observations.index')
                         ->with('success', 'Observasi berhasil disimpan.');
    }

    /**
     * Tampilkan daftar observasi yang perlu diverifikasi (untuk verifikator/admin)
     */
    public function verifikatorIndex()
    {
        if (!auth()->user()->isVerifier()) {
            abort(403, 'Unauthorized');
        }

        $observations = Observation::where('verified', false)->latest()->get();

        return view('observations.verifikator_index', compact('observations'));
    }

    /**
     * Verifikasi observasi (ubah status verified = true)
     */
    // public function verify(Observation $observation)

    public function verifikatorDetail(Observation $observation)
    {
        if (!auth()->user()->isVerifier()) {
            abort(403, 'Unauthorized');
        }

        return view('observations.verifikator_detail', compact('observation'));
    }

    public function verify(Observation $observation)
    {
        if (!auth()->user()->isVerifier()) {
            abort(403, 'Unauthorized');
        }

        $observation->verified = true;
        $observation->save();

        return redirect()->route('observations.verifikatorIndex')
                        ->with('success', 'Observasi berhasil diverifikasi!');
    }


    /**
     * Display the specified resource.
     */
    public function show(Observation $observation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Observation $observation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Observation $observation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Observation $observation)
    {
        //
    }
}
