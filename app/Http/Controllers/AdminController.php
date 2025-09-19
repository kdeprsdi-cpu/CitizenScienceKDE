<?php

namespace App\Http\Controllers;

use App\Models\Observation;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalObservations = Observation::count();
        $verifiedObservations = Observation::where('verified', true)->count();
        $unverifiedObservations = Observation::where('verified', false)->count();

        return view('admin.dashboard', compact(
            'totalObservations', 'verifiedObservations', 'unverifiedObservations'
        ));
    }

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, \App\Models\User $user)
    {
        $request->validate([
            'role' => 'required|in:user,verifikator,admin',
        ]);

        $user->role = $request->role;
        $user->save();

        return redirect()->route('admin.users')->with('success', 'Role user berhasil diperbarui.');
    }

    public function destroy(\App\Models\User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users')->with('error', 'Tidak bisa menghapus diri sendiri.');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus.');
    }

        // ✅ Tambahan untuk kelola observasi
    public function observations()
    {
        $observations = Observation::latest()->get();
        return view('admin.observations', compact('observations'));
    }

    public function verifyObservation(Observation $observation)
    {
        $observation->verified = true;
        $observation->save();

        return redirect()->route('admin.observations')->with('success', 'Observasi berhasil diverifikasi.');
    }

    public function destroyObservation(\App\Models\Observation $observation)
    {
        $observation->delete();
        return redirect()->route('admin.observations')->with('success', 'Observasi berhasil dihapus.');
    }

}
