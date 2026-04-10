document.addEventListener('DOMContentLoaded', function() {
    
    // On récupère les éléments
    const form = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    
    const mailError = document.getElementById('mail_error');
    const passError = document.getElementById('password_error');

    // Fonction pour valider un email avec une "Expression Régulière" (Regex)
    function isEmailValid(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }

    // Écouteur d'événement sur l'envoi du formulaire
    form.addEventListener('submit', function(event) {
        
        // 1. STOP ! On empêche le formulaire d'envoyer les données et de recharger la page
        event.preventDefault();

        // Réinitialisation des erreurs (on remet tout "propre" avant de vérifier)
        let isValid = true;
        
        // On cache les messages d'erreur (on remet la classe titanic)
        mailError.classList.add('titanic');
        passError.classList.add('titanic');
        
        // --- VÉRIFICATION EMAIL ---
        if (!isEmailValid(emailInput.value)) {
            // Affiche l'erreur (enlève la classe titanic)
            mailError.classList.remove('titanic');
            isValid = false;
        }

        // --- VÉRIFICATION MOT DE PASSE ---
        // Ici on vérifie juste s'il est vide ou trop court (ex: moins de 6 caractères)
        if (passwordInput.value.length < 1) {
            passError.classList.remove('titanic');
            isValid = false;
        }

        // --- SI TOUT EST BON ---
        if (isValid) {
            // Simulation de redirection vers le dashboard
            // Dans la vraie vie (étape PHP), on enverrait les données au serveur ici.
            form.submit();
        }
    });
});