// details-filter.js
const filtres = document.querySelectorAll(".filter-btn");

filtres.forEach(bouton => {
    bouton.addEventListener("click", function() {
        // On récupère le texte du bouton (ex: "En cours")
        const texteFiltre = this.innerText.toLowerCase().trim();
        
        // On cible les lignes du tableau avec la bonne classe
        const trs = document.querySelectorAll('.tickets-table tbody tr');

        trs.forEach(ligne => {
            const statutElement = ligne.querySelector(".project-status");
            const texteStatut = statutElement.innerText.toLowerCase().trim();

            // Logique de filtrage
            if (texteFiltre === "tous" || texteFiltre === texteStatut) {
                ligne.classList.remove('titanic');
            } else {
                ligne.classList.add('titanic');
            }
        });
    });
});