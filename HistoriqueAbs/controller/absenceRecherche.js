document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('searchForm');
    const container = document.getElementById('absencesResult');

    const nomInput = searchForm.querySelector('input[name="nom"]');
    const prenomInput = searchForm.querySelector('input[name="prenom"]');
    const resetBtn = document.getElementById('resetBtn');

    resetBtn.addEventListener('click', function() {
        nomInput.value = '';
        prenomInput.value = '';

        envoyerRecherche();
    });

    function envoyerRecherche() {
        const formData = new FormData(searchForm);
        formData.append('ajax', 'true');
        formData.append('recherche', 'true');

        container.style.opacity = '0.5';

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '../controller/histAbs.php', true);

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
            console.error('Erreur réseau.');
            container.style.opacity = '1';
        };

        xhr.send(formData);
    }

    // 🔥 Déclenchement automatique quand on tape
    nomInput.addEventListener('input', envoyerRecherche);
    prenomInput.addEventListener('input', envoyerRecherche);
});



