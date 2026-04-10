<?php

namespace App\Http\Controllers;

use App\Models\Project;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'client') {
            // Le client ne voit que les projets de son entreprise
            $projects = Project::with('client', 'tickets')
                ->where('client_id', $user->client_id)
                ->get();
        } else {
            // Admin et collaborateur voient tous les projets
            $projects = Project::with('client', 'tickets')->get();
        }

        return view('dashboard', compact('projects'));
    }
}