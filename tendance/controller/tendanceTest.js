let chart;

function renderChart(points) {
    chart = new CanvasJS.Chart("chartContainer", {
        animationEnabled: true,
        theme: "light2",
        title: { text: "Distribution des Absences" },
        data: [{
            type: "pie",
            indexLabel: "{label}: #percent%",
            dataPoints: points.length > 0 ? points : [{label: "Aucune donnée", y: 1}]
        }]
    });
    chart.render();
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('ajaxForm');

    // Fonction pour envoyer le formulaire en AJAX
    function submitForm() {
        const xhr = new XMLHttpRequest();
        const formData = new FormData(form);
        formData.append('recherche', '1');

        xhr.open('POST', form.action, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                try {
                    const data = JSON.parse(xhr.responseText);

                    // Mise à jour du graphique
                    const chartSection = document.querySelector('.chart-section');
                    if (chartSection) {
                        if (data.dataPoints && data.dataPoints.length > 0) {
                            chartSection.style.display = 'flex';
                            renderChart(data.dataPoints);
                        } else {
                            chartSection.style.display = 'none';
                        }
                    }

                    // Mise à jour du tableau
                    const tbody = document.getElementById('table-body');
                    if (tbody) {
                        tbody.innerHTML = '';
                        data.absences.forEach(abs => {
                            const row = `<tr>
                                <td>${abs.lname}</td>
                                <td>${abs.fname}</td>
                                <td>${abs.dateStart}</td>
                                <td>${abs.matiere}</td>
                                <td>${abs.cours}</td>
                                <td>${abs.controle}</td>
                            </tr>`;
                            tbody.insertAdjacentHTML('beforeend', row);
                        });
                    }
                } catch (e) {
                    console.error("Erreur lors du filtrage :", e);
                }
            }
        };
        xhr.send(formData);
    }

    // Écouter les changements sur tous les inputs et selects
    form.querySelectorAll('input, select').forEach(element => {
        // 'input' pour le texte (réaction immédiate), 'change' pour les selects/radios
        element.addEventListener('input', submitForm);
    });

    // Empêcher le rechargement de la page si on appuie sur Entrée
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        submitForm();
    });

    // Chargement initial
    if (typeof initialChartData !== 'undefined') {
        renderChart(initialChartData);
    }
});