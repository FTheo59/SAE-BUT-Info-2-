let chart;

function renderChart(points) {
    chart = new CanvasJS.Chart("chartContainer", {
        animationEnabled: true,
        theme: "light2",
        title: { text: "Répartition des Absences" },
        data: [{
            type: "pie",
            startAngle: 240,
            yValueFormatString: "##0",
            indexLabel: "{label} (#percent%)",
            dataPoints: points.length > 0 ? points : [{ label: "Aucune donnée", y: 1 }]
        }]
    });
    chart.render();
}

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('ajaxForm');
    const tbody = document.getElementById('table-body');

    function updateTableAndChart() {
        const formData = new FormData(form);
        formData.append('recherche', '1');

        fetch(window.location.href, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                // 1. Mettre à jour le graphique
                renderChart(data.dataPoints);

                // 2. Mettre à jour le tableau avec les classes RESPONSIVES
                tbody.innerHTML = '';
                if (data.absences && data.absences.length > 0) {
                    data.absences.forEach(abs => {
                        const row = `<tr>
                        <td class="col_ordi">${abs.lname}</td>
                        <td class="col_ordi">${abs.fname}</td>
                        <td>${abs.dateStart}</td>
                        <td class="col_tablet">${abs.dateEnd || '-'}</td>
                        <td class="col_ordi">${abs.dateReturn || '-'}</td>
                        <td class="col_ordi">${abs.matiere}</td>
                        <td class="col_ordi">${abs.cours}</td>
                        <td class="col_ordi">${abs.controle}</td>
                        <td class="col_phone"><button type="button">Détails</button></td>
                    </tr>`;
                        tbody.insertAdjacentHTML('beforeend', row);
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="9" style="text-align:center;">Aucune absence trouvée.</td></tr>';
                }
            })
            .catch(error => console.error('Erreur AJAX:', error));
    }

    // Écouter les changements pour filtrage en temps réel
    form.querySelectorAll('input, select').forEach(el => {
        el.addEventListener('input', updateTableAndChart);
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        updateTableAndChart();
    });

    // Affichage initial
    renderChart(initialChartData);
    updateTableAndChart(); // Pour remplir le tableau au chargement
});