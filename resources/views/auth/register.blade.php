<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <title>CreaTicket — Inscription</title>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <img src="{{ asset('img/Logo.png') }}" alt="CreaTicket logo" class="logo">
        </div>
    </header>

    <main class="page-main">
        <div class="login-wrapper">
            <div class="login-container">
                <h1 class="login-title">Créer un compte</h1>

                @if($errors->any())
                    <div class="error-text" style="display:block; margin-bottom:10px;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form class="login-form" id="signinForm" action="{{ route('register.post') }}" method="POST" novalidate>
                    @csrf

                    <label for="name">Nom complet</label>
                    <input type="text" id="name" name="name" placeholder="Jean Dupont" value="{{ old('name') }}">

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="votre@mail.com" value="{{ old('email') }}">
                    <div id="mail_error" class="error-text titanic">Merci d'entrer une adresse email valide.</div>

                    <label for="email-conf">Confirmer l'email</label>
                    <input type="email" id="email-conf" name="email-conf" placeholder="votre@mail.com">
                    <div id="mail_conf_error" class="error-text titanic">Les adresses email ne correspondent pas.</div>

                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" placeholder="••••••••">
                    <div id="password_error" class="error-text titanic">Merci d'entrer un mot de passe valide.</div>

                    <label for="password_confirmation">Confirmer le mot de passe</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••">
                    <div id="password_conf_error" class="error-text titanic">Les mots de passe ne correspondent pas.</div>
                    <label for="role">Type de compte</label>
                    <select id="role" name="role" onchange="toggleClient(this.value)">
                        <option value="collaborateur">Collaborateur</option>
                        <option value="client">Client</option>
                    </select>

                    <div id="client-field" style="display:none; margin-top:10px;">
                        <label for="client_id">Entreprise cliente</label>
                        <select id="client_id" name="client_id">
                            <option value="">-- Sélectionner votre entreprise --</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                    <script>
                    function toggleClient(role) {
                        const clientField = document.getElementById('client-field');
                        clientField.style.display = role === 'client' ? 'block' : 'none';
                    }
                    </script>

                    <button type="submit" class="btn-login">Créer mon compte</button>
                </form>

                Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a>
            </div>
        </div>
    </main>

    <script src="{{ asset('js/SignIn.js') }}"></script>
</body>
</html>