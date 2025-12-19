<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Stop;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Distinct stop names to populate selects for route search
        $stops = Stop::query()
            ->select('name')
            ->whereNotNull('name')
            ->distinct()
            ->orderBy('name')
            ->pluck('name');
        if ($request->bus) {
            $bus = $request->bus;
            $buses = Bus::where('n_bus', 'like', '%' . $request->bus . '%')->get();
            if ($buses->isEmpty()) {
                return redirect()->route('home')->with('error', 'Bus non trouvé.');
            }
            // Add a flag to indicate scroll is needed
            return view('home', compact('buses', 'bus', 'stops'))->with('scroll', true);
        }

        if ($request->filled('jusqua')) {
            // $start = $request->query('debut');
            $end   = $request->query('jusqua');

            $buses = Bus::whereHas('stops', function ($q) use ($end) {
                $q->where('name', $end);
            })->get();

            return view('home', compact('buses', 'stops', 'end'));
        }
        $buses = Bus::all();
        return view('home', compact('buses', 'stops'));
    }
}
