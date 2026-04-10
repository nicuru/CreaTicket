@extends('layouts.app')

@section('title', 'Ticket #' . $ticket->id)

@section('header-actions')
    <div class="breadcrumb">
        <span class="crumb-project">Projet : {{ $ticket->project->titre }}</span>
        <span class="crumb-separator">/</span>
        <span class="crumb-ticket">Ticket #{{ $ticket->id }}</span>
    </div>
    <a href="{{ route('projects.show', $ticket->project_id) }}" class="btn-login btn-outline btn-cancel">Retour au projet</a>
@endsection

@section('content')
    <div class="ticket-layout">

        <section class="ticket-main">
            <div class="ticket-header-card">
                <h1 class="ticket-title">{{ $ticket->titre }}</h1>
                <div class="ticket-meta">
                    <span>Créé le {{ $ticket->created_at->format('d M Y') }} par <strong>{{ $ticket->creator->name }}</strong></span>
                    <span class="separator">•</span>
                    <span class="tag-type">{{ $ticket->type }}</span>
                </div>
            </div>

            <div class="comments-section">
                <h3>Activité & Commentaires</h3>

                {{-- Les commentaires arriveront plus tard avec la table dédiée --}}
                <p style="color:#94a3b8; font-size:14px;">Aucun commentaire pour l'instant.</p>

                <div class="new-comment-box">
                    <textarea placeholder="Écrire un commentaire..."></textarea>
                    <button class="btn-login btn-small">Envoyer</button>
                </div>
            </div>
        </section>

        <aside class="ticket-sidebar">

            <div class="sidebar-card">
                <label class="sidebar-label">Statut</label>
                <select class="status-select">
                    <option value="nouveau"    {{ $ticket->statut === 'nouveau'    ? 'selected' : '' }}>Nouveau</option>
                    <option value="en_cours"   {{ $ticket->statut === 'en_cours'   ? 'selected' : '' }}>En cours</option>
                    <option value="en_attente" {{ $ticket->statut === 'en_attente' ? 'selected' : '' }}>En attente</option>
                    <option value="termine"    {{ $ticket->statut === 'termine'    ? 'selected' : '' }}>Terminé</option>
                    <option value="a_valider"  {{ $ticket->statut === 'a_valider'  ? 'selected' : '' }}>À valider</option>
                </select>

                <label class="sidebar-label">Priorité</label>
                <div class="priority-display">
                    🔴 {{ ucfirst($ticket->priorite) }}
                </div>
            </div>

            <div class="sidebar-card">
                <h4 class="card-title">Suivi du temps</h4>
                @php
                    $consomme = $ticket->tempsConsomme();
                    $estime   = $ticket->temps_estime ?? 0;
                    $progress = $estime > 0 ? round(($consomme / $estime) * 100) : 0;
                @endphp
                <div class="flex-between">
                    <span>Consommé</span>
                    <strong>{{ $consomme }}h</strong>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $progress }}%; background: orange;"></div>
                </div>
                <div class="flex-between" style="margin-top:5px; font-size:12px; color:#94a3b8;">
                    <span>Estimé: {{ $estime }}h</span>
                    <span>Reste: {{ $estime - $consomme }}h</span>
                </div>

                <hr class="divider">

                <label class="sidebar-label">Ajouter du temps</label>
                <form method="POST" action="{{ route('tickets.addTime', $ticket->id) }}">
                    @csrf
                    <div class="input-group">
                        <input type="number" name="duree" step="0.5" placeholder="Heures" required>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" required>
                        <button type="submit" class="btn-icon-add">+</button>
                    </div>
                </form>
            </div>

            <div class="sidebar-card">
                <label class="sidebar-label">Assigné à</label>
                <div class="assignee-row" style="display:flex; align-items:center; gap:10px;">
                    <div class="avatar-circle">{{ strtoupper(substr($ticket->creator->name, 0, 2)) }}</div>
                    <span>{{ $ticket->creator->name }}</span>
                </div>
            </div>

        </aside>
    </div>
@endsection