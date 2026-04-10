<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function create()
    {
        $collaborateurs = User::all();
        $projects = Project::all();
        return view('tickets.create', compact('collaborateurs', 'projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_id'   => 'required|exists:projects,id',
            'titre'        => 'required|min:3',
            'description'  => 'nullable',
            'statut'       => 'required',
            'priorite'     => 'required',
            'type'         => 'required|in:inclus,facturable',
            'temps_estime' => 'nullable|numeric|min:0',
        ]);

        Ticket::create([
            ...$request->all(),
            'user_id' => 1, // remplacer par auth()->id() plus tard
        ]);

        return redirect()->route('projects.show', $request->project_id)->with('success', 'Ticket créé !');
    }

    public function show($id)
    {
        $ticket = Ticket::with('project', 'creator', 'timeEntries')->findOrFail($id);
        return view('tickets.show', compact('ticket'));
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->update($request->validate([
            'statut'   => 'required',
            'priorite' => 'required',
            'type'     => 'required|in:inclus,facturable',
        ]));
        return back()->with('success', 'Ticket mis à jour !');
    }

    public function destroy($id)
    {
        $ticket = Ticket::findOrFail($id);
        $projectId = $ticket->project_id;
        $ticket->delete();
        return redirect()->route('projects.show', $projectId)->with('success', 'Ticket supprimé !');
    }

    public function addTime(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        $request->validate([
            'duree' => 'required|numeric|min:0.5',
            'date'  => 'required|date',
        ]);

        $ticket->timeEntries()->create([
            'user_id'     => Auth::id(), // remplacer par auth()->id() plus tard
            'duree'       => $request->duree,
            'date'        => $request->date,
            'commentaire' => $request->commentaire,
        ]);

        return back()->with('success', 'Temps enregistré !');
    }

    public function apiIndex(Request $request)
    {
        $query = Ticket::query();

        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->has('priorite')) {
            $query->where('priorite', $request->priorite);
        }
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        return response()->json($query->get());
    }

    public function apiStore(Request $request)
    {
        $request->validate([
            'project_id'   => 'required|exists:projects,id',
            'titre'        => 'required|min:3',
            'description'  => 'nullable',
            'statut'       => 'required',
            'priorite'     => 'required',
            'type'         => 'required|in:inclus,facturable',
            'temps_estime' => 'nullable|numeric|min:0',
        ]);

        $ticket = Ticket::create([
            'project_id'   => $request->project_id,
            'user_id'      => $request->user_id, // vient du formulaire
            'titre'        => $request->titre,
            'description'  => $request->description,
            'statut'       => $request->statut,
            'priorite'     => $request->priorite,
            'type'         => $request->type,
            'temps_estime' => $request->temps_estime,
        ]);

        return response()->json($ticket, 201);
    }

    public function apiByProject($id)
    {
        $tickets = Ticket::where('project_id', $id)->with('creator')->get();
        return response()->json($tickets);
    }
}