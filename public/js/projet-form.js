document.addEventListener('DOMContentLoaded', function() {
    
    // Récupération du formulaire et des champs
    const form = document.querySelector('.ticket-form');
    const clientSelect = document.getElementById('client');
    const projectNameInput = document.getElementById('project-name');
    const hoursInput = document.getElementById('hours-included');
    const rateInput = document.getElementById('hourly-rate');
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');
    const teamSelect = document.getElementById('team');
    
    // Récupération des messages d'erreur
    const errorClient = document.getElementById('error-client');
    const errorProjectName = document.getElementById('error-project-name');
    const errorHours = document.getElementById('error-hours');
    const errorRate = document.getElementById('error-rate');
    const errorStartDate = document.getElementById('error-start-date');
    const errorEndDate = document.getElementById('error-end-date');

    // Fonction de validation du client
    function validateClient() {
        if (clientSelect.value === '') {
            errorClient.classList.remove('titanic');
            return false;
        } else {
            errorClient.classList.add('titanic');
            return true;
        }
    }

    // Fonction de validation du nom de projet (minimum 3 caractères)
    function validateProjectName() {
        if (projectNameInput.value.trim().length < 3) {
            errorProjectName.classList.remove('titanic');
            return false;
        } else {
            errorProjectName.classList.add('titanic');
            return true;
        }
    }

    // Fonction de validation des heures incluses (doit être > 0)
    function validateHours() {
        const hours = parseFloat(hoursInput.value);
        if (isNaN(hours) || hours <= 0) {
            errorHours.classList.remove('titanic');
            return false;
        } else {
            errorHours.classList.add('titanic');
            return true;
        }
    }

    // Fonction de validation du taux horaire (optionnel mais doit être > 0 si renseigné)
    function validateRate() {
        const rate = rateInput.value;
        if (rate !== '' && (isNaN(rate) || parseFloat(rate) <= 0)) {
            errorRate.classList.remove('titanic');
            return false;
        } else {
            errorRate.classList.add('titanic');
            return true;
        }
    }

    // Fonction de validation de la date de début
    function validateStartDate() {
        if (startDateInput.value === '') {
            errorStartDate.classList.remove('titanic');
            return false;
        } else {
            errorStartDate.classList.add('titanic');
            return true;
        }
    }

    // Fonction de validation de la date de fin (optionnelle mais doit être après la date de début)
    function validateEndDate() {
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);
        
        if (endDateInput.value !== '' && endDate <= startDate) {
            errorEndDate.classList.remove('titanic');
            return false;
        } else {
            errorEndDate.classList.add('titanic');
            return true;
        }
    }

    // Validation en temps réel pendant la saisie
    clientSelect.addEventListener('change', validateClient);
    projectNameInput.addEventListener('input', validateProjectName);
    hoursInput.addEventListener('input', validateHours);
    rateInput.addEventListener('input', validateRate);
    startDateInput.addEventListener('change', function() {
        validateStartDate();
        validateEndDate(); // Revérifier la date de fin quand la date de début change
    });
    endDateInput.addEventListener('change', validateEndDate);

    // Gestion de la soumission du formulaire
    form.addEventListener('submit', function(event) {
        // Empêcher l'envoi du formulaire
        event.preventDefault();

        // Effectuer toutes les validations
        const isClientValid = validateClient();
        const isProjectNameValid = validateProjectName();
        const isHoursValid = validateHours();
        const isRateValid = validateRate();
        const isStartDateValid = validateStartDate();
        const isEndDateValid = validateEndDate();

        // Vérifier si tout est valide
        const isFormValid = isClientValid && isProjectNameValid && isHoursValid && 
                           isRateValid && isStartDateValid && isEndDateValid;

        // Si le formulaire est valide
        if (isFormValid) {
            // Récupération des données
            const projectData = {
                client: clientSelect.options[clientSelect.selectedIndex].text,
                projectName: projectNameInput.value,
                hoursIncluded: hoursInput.value,
                hourlyRate: rateInput.value || 'Non renseigné',
                startDate: startDateInput.value,
                endDate: endDateInput.value || 'Non renseignée',
                team: Array.from(teamSelect.selectedOptions).map(opt => opt.text)
            };

            // Affichage dans la console (pour debug)
            console.log('Projet créé:', projectData);

            // Message de confirmation
            alert('✅ Projet créé avec succès !');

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