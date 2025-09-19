<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Observation;

class DashboardController extends Controller
{
    public function index()
    {
        $totalObservations = Observation::count();
        $verifiedObservations = Observation::where('verified', true)->count();
        $unverifiedObservations = Observation::where('verified', false)->count();

        return view('dashboard', compact('totalObservations', 'verifiedObservations', 'unverifiedObservations'));
    }
}

