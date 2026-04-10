@extends('layouts.app')

@section('title', 'Nouveau Projet')
@section('page-title', 'Nouveau Projet')

@section('header-actions')
    <a href="{{ route('dashboard') }}" class="btn-login btn-outline btn-cancel">Annuler</a>
@endsection

@section('content')
    <div class="form-container">
        <form action="{{ route('projects.store') }}" method="POST" class="ticket-form">
            @csrf

            <div class="form-section">
                <label for="client_id">Client associé</label>
                <select id="client_id" name="client_id">
                    <option value="">-- Sélectionner un client --</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->nom }}</option>
                    @endforeach
                </select>
                <div id="error-client" class="error-text titanic">Merci de sélectionner un client.</div>

                <label for="titre">Nom du projet</label>
                <input type="text" id="titre" name="titre" placeholder="Ex: Refonte E-commerce 2026">
                <div id="error-project-name" class="error-text titanic">Merci de renseigner un nom de projet valide (min. 3 caractères).</div>
            </div>

            <div class="form-grid">
                <div>
                    <label for="heures_contrat">Heures incluses (Contrat)</label>
                    <input type="number" id="heures_contrat" name="heures_contrat" placeholder="Ex: 50">
                    <div id="error-hours" class="error-text titanic">Merci d'entrer un nombre d'heures valide (supérieur à 0).</div>
                </div>
                <div>
                    <label for="taux_horaire">Taux horaire (€/h)</label>
                    <input type="number" id="taux_horaire" name="taux_horaire" placeholder="Ex: 85">
                    <div id="error-rate" class="error-text titanic">Merci d'entrer un taux horaire valide (supérieur à 0).</div>
                </div>
            </div>

            <div class="form-grid">
                <div>
                    <label for="date_debut">Date de début</label>
                    <input type="date" id="date_debut" name="date_debut">
                    <div id="error-start-date" class="error-text titanic">Merci de sélectionner une date de début.</div>
                </div>
                <div>
                    <label for="date_fin">Date de fin (optionnel)</label>
                    <input type="date" id="date_fin" name="date_fin">
                    <div id="error-end-date" class="error-text titanic">La date de fin doit être après la date de début.</div>
                </div>
            </div>

            <div class="form-section">
                <label for="collaborateurs">Collaborateurs assignés au projet</label>
                <select id="collaborateurs" name="collaborateurs[]" multiple class="multi-select">
                    @foreach($collaborateurs as $collab)
                        <option value="{{ $collab->id }}">{{ $collab->name }}</option>
                    @endforeach
                </select>
                <small>Maintenez Ctrl (ou Cmd) pour sélectionner plusieurs personnes.</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-login">Créer le projet</button>
            </div>

        </form>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/projet-form.js') }}"></script>
@endsection