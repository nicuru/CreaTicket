@extends('layouts.app')

@section('title', $project->titre)
@section('page-title', 'Projet : ' . $project->titre)

@section('header-actions')
    <a href="{{ route('dashboard') }}" class="btn-login btn-outline btn-cancel">Retour Dashboard</a>
@endsection

@section('content')

    @php
        $heuresConsommees = $project->heuresConsommees();
        $heuresHorsForfait = $project->heuresHorsForfait();
        $progress = $project->heures_contrat > 0
            ? round(($heuresConsommees / $project->heures_contrat) * 100)
            : 0;
    @endphp

    {{-- Résumé --}}
    <section class="project-summary-grid">

        <div class="summary-card">
            <h2>Temps Consommé (Contrat)</h2>
            <div class="summary-flex">
                <span class="summary-value">{{ $heuresConsommees }}h / {{ $project->heures_contrat }}h</span>
                <span class="badge-contrat">{{ $progress }}%</span>
            </div>
            <div class="progress-bar-large">
                <div class="progress-fill-large" style="width: {{ $progress }}%;"></div>
            </div>
            <small>Fin le {{ $project->date_fin ?? 'Non définie' }}</small>
        </div>

        <div class="summary-card">
            <h2>Hors Forfait (À facturer)</h2>
            <p class="summary-value warning-text">{{ $heuresHorsForfait }}h</p>
            <p class="sub-text">Soit env. {{ $heuresHorsForfait * $project->taux_horaire }}€ (Taux: {{ $project->taux_horaire }}€/h)</p>
            <div class="status-urgent" style="text-align:center; margin-top:5px;">Validation requise</div>
        </div>

        <div class="summary-card">
            <h2>Client</h2>
            <p class="summary-value">{{ $project->client->nom }}</p>
            <p class="sub-text">Contact : {{ $project->client->contact }}</p>
            <a href="#" class="link-small">Voir la fiche client</a>
        </div>

    </section>

    {{-- Tableau tickets --}}
    <div class="section-header">
        <div class="header-left">
            <h2>Tickets du projet</h2>
            <span class="project-count" id="ticket-count">{{ count($tickets) }} tickets</span>
        </div>
        <div class="filters">
            <button class="filter-btn">Tous</button>
            <button class="filter-btn">En cours</button>
            <button class="filter-btn">À valider</button>
        </div>
        <div>
            @if(auth()->user()->role !== 'client')
                <button class="btn-login" id="btn-nouveau-ticket">+ Nouveau Ticket</button>
            @endif
        </div>
    </div>

    {{-- Formulaire inline (caché par défaut) --}}
    <div id="form-nouveau-ticket" style="display:none;" class="form-container" >
        <form id="ticket-inline-form" class="ticket-form">
            @csrf
            <input type="hidden" name="project_id" value="{{ $project->id }}">
            <input type="hidden" name="user_id" value="{{ auth()->id() }}">

            <div class="form-section">
                <label for="titre">Titre du ticket</label>
                <input type="text" id="titre" name="titre" placeholder="Ex: Correction bug affichage">
            </div>

            <div class="form-section">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" placeholder="Décrivez le problème..."></textarea>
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
                    <label for="type">Type</label>
                    <select id="type" name="type">
                        <option value="inclus">Inclus dans le contrat</option>
                        <option value="facturable">Facturable</option>
                    </select>
                </div>
                <div>
                    <label for="temps_estime">Temps estimé (h)</label>
                    <input type="number" id="temps_estime" name="temps_estime" step="0.5" placeholder="Ex: 2.5">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-login">Créer le ticket</button>
                <button type="button" class="btn-login btn-outline btn-cancel" id="btn-annuler-ticket">Annuler</button>
            </div>

            <div id="ticket-success" style="display:none; color:green; margin-top:10px;">✅ Ticket créé avec succès !</div>
            <div id="ticket-error" style="display:none; color:red; margin-top:10px;">❌ Une erreur est survenue.</div>
        </form>
    </div>

    <div class="table-wrapper">
        <table class="tickets-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sujet</th>
                    <th>Statut</th>
                    <th>Type</th>
                    <th>Assigné à</th>
                    <th>Temps</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="tickets-tbody">
                @foreach($tickets as $ticket)
                <tr>
                    <td>#{{ $ticket->id }}</td>
                    <td>
                        <strong>{{ $ticket->titre }}</strong>
                        @if($ticket->description)
                            <br><span class="desc-preview">{{ Str::limit($ticket->description, 50) }}</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $statutCss = match($ticket->statut) {
                                'en_cours'   => 'status-progress',
                                'a_valider'  => 'status-waiting',
                                'termine'    => 'status-ok',
                                'urgent'     => 'status-urgent',
                                default      => '',
                            };
                            $statutLabel = match($ticket->statut) {
                                'en_cours'   => 'En cours',
                                'a_valider'  => 'À valider',
                                'termine'    => 'Terminé',
                                'nouveau'    => 'Nouveau',
                                'en_attente' => 'En attente',
                                'valide'     => 'Validé',
                                'refuse'     => 'Refusé',
                                default      => $ticket->statut,
                            };
                        @endphp
                        <span class="project-status {{ $statutCss }}">{{ $statutLabel }}</span>
                    </td>
                    <td>
                        @if($ticket->type === 'facturable')
                            <span class="tag-facturable">Facturable</span>
                        @else
                            Inclus
                        @endif
                    </td>
                    <td>
                        <div class="avatar-circle">{{ strtoupper(substr($ticket->creator->name, 0, 2)) }}</div>
                    </td>
                    <td>{{ $ticket->tempsConsomme() }}h</td>
                    <td>
                        <a href="{{ route('tickets.show', $ticket->id) }}" class="btn-icon">👁️</a>
                        @if(auth()->user()->role !== 'client')
                            <form method="POST" action="{{ route('tickets.destroy', $ticket->id) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background:none; border:none; cursor:pointer;">🗑️</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection

@section('scripts')
    <script src="{{ asset('js/details-filter.js') }}"></script>
    <script src="{{ asset('js/ticket-api.js') }}"></script>
@endsection