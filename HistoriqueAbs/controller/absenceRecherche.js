document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('searchForm');
    const container = document.getElementById('absencesResult');
    const nomInput = searchForm.querySelector('input[name="nom"]');
    const prenomInput = searchForm.querySelector('input[name="prenom"]');

    let estFiltre = false;

    function envoyerRecherche() {
        const nom = nomInput.value.trim();
        const prenom = prenomInput.value.trim();

        // CONDITIONS DE DÉCLENCHEMENT
        const lesDeuxVides = nom.length === 0 && prenom.length === 0;
        const nomValide = nom.length >= 4;
        const prenomValide = prenom.length >= 4;

        // On n'envoie la requête que si :
        // - L'un des deux a au moins 4 lettres
        // - OU si on vient de tout effacer (reset automatique)
        if (nomValide || prenomValide || lesDeuxVides) {
            executerXHR();
            estFiltre = !lesDeuxVides;
        }
        // Si on est en dessous du seuil (ex: 2 lettres), on ne fait RIEN.
        // On n'envoie pas de requête inutile au serveur.
    }

    function executerXHR() {
        const formData = new FormData(searchForm);
        formData.append('ajax', 'true');
        formData.append('recherche', 'true');

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '../controller/histAbs.php', true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                const doc = new DOMParser().parseFromString(xhr.responseText, 'text/html');
                container.innerHTML = doc.getElementById('absencesResult').innerHTML;
            }
        };
        xhr.send(formData);
    }

    nomInput.addEventListener('input', envoyerRecherche);
    prenomInput.addEventListener('input', envoyerRecherche);
});