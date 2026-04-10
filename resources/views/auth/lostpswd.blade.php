<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <title>CreaTicket — Récupération</title>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <img src="{{ asset('img/Logo.png') }}" alt="CreaTicket logo" class="logo logo-login">
        </div>
    </header>

    <main class="page-main">
        <div class="login-container">
            <h1 class="login-title">Mot de passe oublié ?</h1>
            
            <p class="login-text">
                Entrez l'adresse email associée à votre compte. Nous vous enverrons un lien pour réinitialiser votre mot de passe.
            </p>

            <form class="login-form" action="#" method="post">
                <label for="email">Adresse Email</label>
                <input type="email" id="email" name="email" placeholder="votre@mail.com" required>

                <button type="submit" class="btn-login" style="width: 100%; border: none;">Envoyer le lien</button>

                <a href="{{ route('login') }}" class="link-back">
                    &larr; Retour à la connexion
                </a>
            </form>
        </div>
    </main>
</body>
</html>