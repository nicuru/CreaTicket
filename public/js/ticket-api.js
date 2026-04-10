document.addEventListener('DOMContentLoaded', function () {

    const btnNouveauTicket = document.getElementById('btn-nouveau-ticket');
    const formNouveauTicket = document.getElementById('form-nouveau-ticket');
    const btnAnnuler = document.getElementById('btn-annuler-ticket');
    const form = document.getElementById('ticket-inline-form');
    const tbody = document.getElementById('tickets-tbody');
    const ticketCount = document.getElementById('ticket-count');
    const successMsg = document.getElementById('ticket-success');
    const errorMsg = document.getElementById('ticket-error');

    // Afficher/masquer le formulaire
    btnNouveauTicket.addEventListener('click', function () {
        formNouveauTicket.style.display = 'block';
        btnNouveauTicket.style.display = 'none';
    });

    btnAnnuler.addEventListener('click', function () {
        formNouveauTicket.style.display = 'none';
        btnNouveauTicket.style.display = 'inline-block';
        form.reset();
    });

    // Soumission via fetch
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        // Récupère le token CSRF
        const token = document.querySelector('meta[name="csrf-token"]')?.content
                    || formData.get('_token');

        fetch('/api/tickets', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
            },
            body: JSON.stringify(data),
        })
        .then(response => response.json())
        .then(ticket => {
            if (ticket.id) {
                // Ajoute la ligne dans le tableau sans recharger
                console.log(ticket);
                const newRow = `
                    <tr id="ticket-row-${ticket.id}">
                        <td>#${ticket.id}</td>
                        <td><strong>${ticket.titre}</strong></td>
                        <td><span class="project-status">${ticket.statut}</span></td>
                        <td>${ticket.type === 'facturable' ? '<span class="tag-facturable">Facturable</span>' : 'Inclus'}</td>
                        <td><div class="avatar-circle">--</div></td>
                        <td>0h</td>
                        <td><a href="/tickets/${ticket.id}" class="btn-icon">👁️</a></td>
                    </tr>`;
                tbody.insertAdjacentHTML('beforeend', newRow);

                // Met à jour le compteur
                const count = tbody.querySelectorAll('tr').length;
                ticketCount.textContent = count + ' tickets';

                // Affiche le message de succès
                successMsg.style.display = 'block';
                errorMsg.style.display = 'none';
                form.reset();

                // Cache le formulaire après 2 secondes
                setTimeout(() => {
                    formNouveauTicket.style.display = 'none';
                    btnNouveauTicket.style.display = 'inline-block';
                    successMsg.style.display = 'none';
                }, 2000);
            } else {
                errorMsg.style.display = 'block';
            }
        })
        .catch((err) => {
            console.log(err);
            errorMsg.style.display = 'block';
        });
    });
});