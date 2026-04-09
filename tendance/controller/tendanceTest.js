let chart;

function renderChart(points) {
    const container = document.getElementById("chartContainer");
    if (!container) return;

    chart = new CanvasJS.Chart("chartContainer", {
        animationEnabled: true,
        theme: "light2",
        title: { text: "Répartition des Absences" },
        data: [{
            type: "pie",
            startAngle: 0,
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
                renderChart(data.dataPoints);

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
                        <td class="col_phone">
                            <a href="../controller/detail.php?dateStart=${encodeURIComponent(abs.dateStart)}&fname=${encodeURIComponent(abs.fname)}&lname=${encodeURIComponent(abs.lname)}">
                                <button type="button">Détails</button>
                            </a>
                        </td>                    
                        </tr>`;
                        tbody.insertAdjacentHTML('beforeend', row);
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="9" style="text-align:center;">Aucune absence trouvée.</td></tr>';
                }
            })
            .catch(error => console.error('Erreur AJAX:', error));
    }

    form.querySelectorAll('input, select').forEach(el => {
        el.addEventListener('input', updateTableAndChart);
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        updateTableAndChart();
    });

    renderChart(initialChartData);
    updateTableAndChart();
});