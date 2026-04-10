@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Bienvenue sur CreaTicket !')

@section('header-center')
    <div class="searchbar">
        <div class="search-icon">🔍</div>
        <input type="text" id="searchInput" placeholder="Rechercher un ticket...">
    </div>
@endsection

@section('header-actions')
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('projects.create') }}" class="btn-login">Créer un projet</a>
    @endif
    <a href="{{ route('settings') }}">
        <img src="{{ asset('img/settings.png') }}" style="width:40px; height:40px;">
    </a>
    <a href="{{ route('profile') }}">
        <img src="{{ asset('img/icon.png') }}" style="width:40px; height:40px;">
    </a>
@endsection

@section('content')
    <div class="section-header">
        <h2>Projets en cours</h2>
        <span class="project-count">{{ count($projects) }} projets</span>
    </div>

    <div class="projects-grid">
        @foreach($projects as $project)
            <div class="project-card" onclick="window.location.href='{{ route('projects.show', $project->id) }}'" style="cursor: pointer;">
                <div class="project-status">{{ $project->titre }}</div>
                <h3>{{ $project->client->nom }}</h3>
                <p>{{ $project->heures_contrat }}h au contrat — Taux : {{ $project->taux_horaire }}€/h</p>
                <div class="project-footer">
                    <span class="date">Fin : {{ $project->date_fin ?? 'Non définie' }}</span>
                    <div class="progress-bar">
                        @php
                            $progress = $project->heures_contrat > 0
                                ? round(($project->heuresConsommees() / $project->heures_contrat) * 100)
                                : 0;
                        @endphp
                        <div class="progress-fill" style="width: {{ $progress }}%;"></div>
                    </div>
                </div>
                <div style="display:flex; gap:8px; align-items:center;">
                    @if(auth()->user()->role !== 'client')
                        <a href="{{ route('tickets.create') }}" class="btn-login" onclick="event.stopPropagation()">Créer un ticket</a>
                    @endif

                    @if(auth()->user()->role === 'admin')
                        <form method="POST" action="{{ route('projects.destroy', $project->id) }}" style="display:inline;" onclick="event.stopPropagation()">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="btn-login btn-outline btn-cancel"
                                onclick="return confirm('Supprimer ce projet et tous ses tickets ?')">
                                🗑️ Supprimer
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/dashboard.js') }}"></script>
@endsection