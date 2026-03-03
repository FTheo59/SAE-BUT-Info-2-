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

    if (typeof initialChartData !== 'undefined') {
        renderChart(initialChartData);
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const xhr = new XMLHttpRequest();
        const formData = new FormData(form);
        formData.append('recherche', '1');

        xhr.open('POST', form.action, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                try {
                    const data = JSON.parse(xhr.responseText);

                    // --- ÉTAPE 4 : ÉVALUATION (Graphique) ---
                    const chartSection = document.querySelector('.chart-section');
                    if (chartSection) {
                        if (data.dataPoints && data.dataPoints.length > 0) {
                            chartSection.style.display = 'flex'; // On l'affiche
                            renderChart(data.dataPoints);
                        } else {
                            chartSection.style.display = 'none'; // On le cache si vide
                        }
                    }

                    // --- ÉTAPE 5 : MISE EN ŒUVRE (Tableau) ---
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
    });
});