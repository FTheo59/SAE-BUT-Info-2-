document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('searchForm');
    const container = document.getElementById('absencesResult');

    if (searchForm && container) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault(); // Empêche le rechargement de la page

            // Préparation des données
            const formData = new FormData(this);
            formData.append('ajax', 'true');
            formData.append('recherche', 'true');

            // Effet visuel de chargement
            container.style.opacity = '0.5';

            const xhr = new XMLHttpRequest();
            // On cible le contrôleur PHP
            xhr.open('POST', '../controller/histAbs.php', true);

            xhr.onload = function() {
                if (xhr.status === 200) {
                    // On parse le HTML reçu pour n'extraire que le conteneur du tableau
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(xhr.responseText, 'text/html');
                    const newTableContent = doc.getElementById('absencesResult').innerHTML;

                    // Mise à jour du DOM
                    container.innerHTML = newTableContent;
                } else {
                    console.error('Erreur lors de la récupération des données.');
                }
                container.style.opacity = '1';
            };

            xhr.onerror = function() {
                console.error('Erreur réseau.');
                container.style.opacity = '1';
            };

            xhr.send(formData);
        });
    }
});