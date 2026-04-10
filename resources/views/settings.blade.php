@extends('layouts.app')

@section('title', 'Paramètres')
@section('page-title', "Paramètres de l'application")

@section('header-actions')
    <a href="{{ route('dashboard') }}" class="btn-login btn-outline btn-cancel">Retour Dashboard</a>
@endsection

@section('content')
    <div class="settings-layout">

        <aside class="settings-sidebar">
            <nav class="settings-nav">
                <a href="#general" class="settings-link active">🏢 Général</a>
                <a href="#team" class="settings-link">👥 Gestion de l'équipe</a>
                <a href="#notifs" class="settings-link">🔔 Notifications</a>
                <a href="#display" class="settings-link">🎨 Affichage</a>
            </nav>
        </aside>

        <section class="settings-content">

            <div class="settings-card" id="general">
                <h2 class="card-title-large">Organisation</h2>
                <p class="card-subtitle">Informations visibles sur vos factures et rapports.</p>

                <form action="#" class="ticket-form">
                    <div class="form-grid">
                        <div>
                            <label>Nom de l'organisation</label>
                            <input type="text" value="Mon Agence Web">
                        </div>
                        <div>
                            <label>Email de contact (Support)</label>
                            <input type="email" value="support@monagence.com">
                        </div>
                    </div>
                    <div class="form-section">
                        <label>Fuseau horaire</label>
                        <select>
                            <option value="paris" selected>Europe/Paris (GMT+1)</option>
                            <option value="london">Europe/London (GMT+0)</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button class="btn-login btn-small">Sauvegarder</button>
                    </div>
                </form>
            </div>

            <div class="settings-card" id="team">
                <div class="flex-between">
                    <div>
                        <h2 class="card-title-large">Membres de l'équipe</h2>
                        <p class="card-subtitle">Gérez qui a accès à votre espace CreaTicket.</p>
                    </div>
                    <button class="btn-login btn-small">+ Inviter</button>
                </div>

                <div class="team-list">
                    @foreach($membres as $membre)
                        <div class="team-member-row">
                            <div class="member-info">
                                <div class="avatar-circle">{{ $membre['initiales'] }}</div>
                                <div>
                                    <div class="member-name">
                                        {{ $membre['nom'] }}
                                        @if($membre['admin'])
                                            <span class="badge-admin">Admin</span>
                                        @endif
                                    </div>
                                    <div class="member-email">{{ $membre['email'] }}</div>
                                </div>
                            </div>
                            @if($membre['admin'])
                                <button class="btn-icon-action">⚙️</button>
                            @else
                                <button class="btn-icon-action" style="color:#ef4444;">🗑️</button>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="settings-card" id="notifs">
                <h2 class="card-title-large">Préférences</h2>

                <div class="toggle-row">
                    <div class="toggle-text">
                        <strong>Mode Sombre (Beta)</strong>
                        <p>Passer l'interface en couleurs sombres pour reposer les yeux.</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox">
                        <span class="slider round"></span>
                    </label>
                </div>
            </div>

        </section>
    </div>
@endsection