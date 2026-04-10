document.addEventListener('DOMContentLoaded', function() {
    
    // Récupération du formulaire et des champs
    const form = document.querySelector('.ticket-form');
    const titleInput = document.getElementById('title');
    const descriptionInput = document.getElementById('description');
    const estimatedTimeInput = document.getElementById('estimated-time');
    const assigneeSelect = document.getElementById('assignee');
    
    // Récupération des messages d'erreur
    const errorTitle = document.getElementById('error-title');
    const errorDescription = document.getElementById('error-description');
    const errorTime = document.getElementById('error-time');

    // Fonction de validation du titre (minimum 5 caractères)
    function validateTitle() {
        if (titleInput.value.trim().length < 5) {
            errorTitle.classList.remove('titanic');
            return false;
        } else {
            errorTitle.classList.add('titanic');
            return true;
        }
    }

    // Fonction de validation de la description (minimum 10 caractères)
    function validateDescription() {
        if (descriptionInput.value.trim().length < 10) {
            errorDescription.classList.remove('titanic');
            return false;
        } else {
            errorDescription.classList.add('titanic');
            return true;
        }
    }

    // Fonction de validation du temps estimé (optionnel mais doit être > 0 si renseigné)
    function validateTime() {
        const timeValue = estimatedTimeInput.value;
        if (timeValue !== '' && parseFloat(timeValue) <= 0) {
            errorTime.classList.remove('titanic');
            return false;
        } else {
            errorTime.classList.add('titanic');
            return true;
        }
    }

    // Validation en temps réel pendant la saisie
    titleInput.addEventListener('input', validateTitle);
    descriptionInput.addEventListener('input', validateDescription);
    estimatedTimeInput.addEventListener('input', validateTime);

    // Gestion de la soumission du formulaire
    form.addEventListener('submit', function(event) {
        // Empêcher l'envoi du formulaire
        event.preventDefault();

        // Effectuer toutes les validations
        const isTitleValid = validateTitle();
        const isDescriptionValid = validateDescription();
        const isTimeValid = validateTime();

        // Vérifier si tout est valide
        const isFormValid = isTitleValid && isDescriptionValid && isTimeValid;

        // Si le formulaire est valide
        if (isFormValid) {
            // Récupération des données
            const ticketData = {
                title: titleInput.value,
                description: descriptionInput.value,
                status: document.getElementById('status').value,
                priority: document.getElementById('priority').value,
                type: document.getElementById('type').value,
                estimatedTime: estimatedTimeInput.value,
                assignees: Array.from(assigneeSelect.selectedOptions).map(opt => opt.text)
            };

            // Affichage dans la console (pour debug)
            console.log('Ticket créé:', ticketData);

            // Message de confirmation
            alert('✅ Ticket créé avec succès !');

            // Redirection vers le dashboard
            window.location.href = '/dashboard';
        } else {
            // Scroll vers la première erreur
            const firstError = document.querySelector('.input-error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
        }
    });
});