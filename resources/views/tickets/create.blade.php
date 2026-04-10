@extends('layouts.app')

@section('title', 'Nouveau Ticket')
@section('page-title', 'Nouveau Ticket')

@section('header-actions')
    <a href="{{ route('dashboard') }}" class="btn-login btn-outline btn-cancel">Annuler</a>
@endsection

@section('content')
    <div class="form-container">
        <form action="{{ route('tickets.store') }}" method="POST" class="ticket-form">
            @csrf

            <div class="form-section">
                <label for="project_id">Projet associé</label>
                <select id="project_id" name="project_id">
                    <option value="">-- Sélectionner un projet --</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->titre }}</option>
                    @endforeach
                </select>

                <label for="titre">Titre du ticket</label>
                <input type="text" id="titre" name="titre" placeholder="Ex: Correction bug affichage">
                <div id="error-title" class="error-text titanic">Merci de renseigner un titre valide.</div>

                <label for="description">Description détaillée</label>
                <textarea id="description" name="description" rows="5" placeholder="Expliquez le problème..."></textarea>
                <div id="error-description" class="error-text titanic">Merci de fournir une description détaillée.</div>
            </div>

            <div class="form-grid">
                <div>
                    <label for="statut">Statut</label>
                    <select id="statut" name="statut">
                        <option value="nouveau">Nouveau</option>
                        <option value="en_cours">En cours</option>
                        <option value="en_attente">En attente client</option>
                    </select>
                </div>
                <div>
                    <label for="priorite">Priorité</label>
                    <select id="priorite" name="priorite">
                        <option value="basse">Basse</option>
                        <option value="moyenne">Moyenne</option>
                        <option value="haute">Haute</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
            </div>

            <div class="form-grid">
                <div>
                    <label for="type">Type de ticket</label>
                    <select id="type" name="type">
                        <option value="inclus">Inclus dans le contrat</option>
                        <option value="facturable">Facturable en supplément</option>
                    </select>
                </div>
                <div>
                    <label for="temps_estime">Temps estimé (en heures)</label>
                    <input type="number" id="temps_estime" name="temps_estime" step="0.5" placeholder="Ex: 2.5">
                    <div id="error-time" class="error-text titanic">Merci d'entrer un temps estimé valide.</div>
                </div>
            </div>

            <div class="form-section">
                <label for="assignee">Assigner à</label>
                <select id="assignee" name="assignee[]" multiple class="multi-select">
                    @foreach($collaborateurs as $collab)
                        <option value="{{ $collab->id }}">{{ $collab->name }}</option>
                    @endforeach
                </select>
                <small>Maintenez Ctrl (ou Cmd) pour sélectionner plusieurs personnes.</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-login">Créer le ticket</button>
            </div>

        </form>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/ticket-form.js') }}"></script>
@endsection