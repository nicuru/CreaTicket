<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\Client;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function create()
{
    $clients = Client::all();
    $collaborateurs = User::all(); // ajout
    return view('projects.create', compact('clients', 'collaborateurs'));
}

    public function store(Request $request)
{
    
    $request->validate([
        'client_id'      => 'required|exists:clients,id',
        'titre'          => 'required|min:3',
        'heures_contrat' => 'required|integer|min:1',
        'taux_horaire'   => 'required|numeric|min:0',
        'date_debut'     => 'required|date',
        'date_fin'       => 'nullable|date|after:date_debut',
    ]);
    $project = Project::create($request->except('collaborateurs'));
    if ($request->has('collaborateurs')) {
        $project->collaborateurs()->attach($request->collaborateurs);
    }

    return redirect()->route('dashboard')->with('success', 'Projet créé !');
}

    public function show($id)
    {
        $project = Project::with('client', 'tickets.timeEntries')->findOrFail($id);
        $tickets = $project->tickets;
        return view('projects.show', compact('project', 'tickets'));
    }

    public function destroy($id)
    {
        Project::findOrFail($id)->delete();
        return redirect()->route('dashboard')->with('success', 'Projet supprimé !');
    }
}