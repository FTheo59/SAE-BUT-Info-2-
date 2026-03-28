document.addEventListener("DOMContentLoaded", function () {
    const searchForm = document.getElementById("searchForm");
    const container = document.getElementById("absencesResult");

    const nomInput = document.getElementById("nom");
    const prenomInput = document.getElementById("prenom");
    const resetBtn = document.getElementById('resetBtn');

    function envoyerRecherche() {
        // On récupère les données du formulaire
        const formData = new FormData(searchForm);

        // Optionnel : effet visuel de chargement
        container.style.opacity = '0.5';

        const xhr = new XMLHttpRequest();
        // On renvoie vers le même fichier (le contrôleur actuel)
        xhr.open("POST", "../controller/proofexamine.php", true);

        xhr.onload = function () {
            if (xhr.status === 200) {
                // On utilise DOMParser pour extraire uniquement la zone du tableau
                const parser = new DOMParser();
                const doc = parser.parseFromString(xhr.responseText, 'text/html');
                const newContent = doc.getElementById('absencesResult').innerHTML;

                // On met à jour le container sans recharger la page
                container.innerHTML = newContent;
            }
            container.style.opacity = '1';
        };

        xhr.send(formData);
    }

    // Déclenchement automatique à la saisie
    if (nomInput) nomInput.addEventListener('input', envoyerRecherche);
    if (prenomInput) prenomInput.addEventListener('input', envoyerRecherche);

    // Bouton réinitialiser
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            nomInput.value = '';
            prenomInput.value = '';
            envoyerRecherche();
        });
    }
});