document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('searchForm');
    const container = document.getElementById('absencesResult');

    // On vérifie si le formulaire existe (les étudiants n'ont pas de formulaire)
    if (!searchForm) return;

    const nomInput = searchForm.querySelector('input[name="nom"]');
    const prenomInput = searchForm.querySelector('input[name="prenom"]');
    const resetBtn = document.getElementById('resetBtn');

    function envoyerRecherche() {
        const formData = new FormData(searchForm);
        formData.append('ajax', 'true');
        formData.append('recherche', 'true');

        container.style.opacity = '0.5';

        const xhr = new XMLHttpRequest();
        // On envoie la requête au même fichier PHP
        xhr.open('POST', window.location.href, true);

        xhr.onload = function() {
            if (xhr.status === 200) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(xhr.responseText, 'text/html');
                const newContent = doc.getElementById('absencesResult').innerHTML;

                container.innerHTML = newContent;
            }
            container.style.opacity = '1';
        };

        xhr.onerror = function() {
            container.style.opacity = '1';
        };

        xhr.send(formData);
    }

    // Événements de saisie en temps réel
    nomInput.addEventListener('input', envoyerRecherche);
    prenomInput.addEventListener('input', envoyerRecherche);

    // Bouton Reset
    resetBtn.addEventListener('click', function() {
        nomInput.value = '';
        prenomInput.value = '';
        envoyerRecherche();
    });
});