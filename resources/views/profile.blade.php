@extends('layouts.app')

@section('title', 'Mon Profil')
@section('page-title', 'Mon Compte')

@section('header-actions')
    <a href="{{ route('dashboard') }}" class="btn-login btn-outline btn-cancel">Retour Dashboard</a>
@endsection

@section('content')
    <div class="profile-wrapper">

        <div class="profile-header-card">
            <div class="profile-avatar-large">JD</div>
            <h2 class="profile-name">Jean Dupont</h2>
            <p class="profile-role">Développeur Fullstack</p>

            <div class="profile-stats-row">
                <div class="stat-item">
                    <span class="stat-number">12</span>
                    <span class="stat-label">Tickets résolus</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">4</span>
                    <span class="stat-label">Projets actifs</span>
                </div>
            </div>
        </div>

        <div class="form-container profile-form-container">
            <h3 class="section-title">Informations personnelles</h3>
            <form action="#" class="ticket-form">
                <div class="form-grid">
                    <div>
                        <label for="lastname">Nom</label>
                        <input type="text" id="lastname" value="Dupont">
                    </div>
                    <div>
                        <label for="firstname">Prénom</label>
                        <input type="text" id="firstname" value="Jean">
                    </div>
                </div>

                <div class="form-section">
                    <label for="email">Adresse Email</label>
                    <input type="email" id="email" value="jean.dupont@creaticket.com">
                </div>

                <h3 class="section-title" style="margin-top: 20px;">Sécurité</h3>
                <div class="form-grid">
                    <div>
                        <label for="password">Nouveau mot de passe</label>
                        <input type="password" id="password" placeholder="••••••••">
                    </div>
                    <div>
                        <label for="confirm-password">Confirmer</label>
                        <input type="password" id="confirm-password" placeholder="••••••••">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-login">Enregistrer les modifications</button>
                </div>
            </form>
        </div>

        <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <span class="icon">🚪</span> Se déconnecter
                </button>
        </form>

    </div>
@endsection