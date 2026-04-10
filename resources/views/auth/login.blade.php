<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <title>CreaTicket — Connexion</title>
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
                <h1 class="login-title">Se connecter</h1>

                <form class="login-form" id="loginForm" action="{{ route('login.post') }}" method="POST" novalidate>
                    @csrf

                    @if($errors->any())
                        <div class="error-text" style="display:block; margin-bottom:10px;">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="votre@mail.com" value="{{ old('email') }}">
                    <div id="mail_error" class="error-text titanic">Merci d'entrer une adresse email valide.</div>

                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" placeholder="••••••••">
                    <div id="password_error" class="error-text titanic">Merci d'entrer un mot de passe valide.</div>

                    <button type="submit" class="btn-login">Se connecter</button>
                </form>
                Pas encore inscrit ? <a href="{{ route('register') }}">Créez un compte !</a><br>
                <a href="{{ route('lostpswd.request') }}">Mot de passe oublié ?</a>
            </div>
        </div>
    </main>

    <script src="{{ asset('js/LogIn.js') }}"></script>
</body>
</html>