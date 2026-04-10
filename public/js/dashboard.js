// Récupérer la barre de recherche et les cartes de projet
const searchInput = document.querySelector('#searchInput');
const projectCards = document.querySelectorAll('.project-card');

// Ajouter un événement d'écoute pour la recherche en temps réel
searchInput.addEventListener('input', filterProjects);

function filterProjects(event) {
    const searchTerm = event.target.value.toLowerCase();
    
    projectCards.forEach(card => {
        // Récupérer le titre et la description du projet
        const title = card.querySelector('h3').textContent.toLowerCase();
        const description = card.querySelector('p').textContent.toLowerCase();
        
        // Vérifier si le terme de recherche correspond au titre ou à la description
        if (title.includes(searchTerm) || description.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}