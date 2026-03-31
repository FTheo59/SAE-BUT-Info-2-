let chart;

function renderChart(points) {
    const container = document.getElementById("chartContainer");
    if (!container) return;

    chart = new CanvasJS.Chart("chartContainer", {
        animationEnabled: true,
        theme: "light2",
        title: { text: "Distribution des Absences par Matière" },
        data: [{
            type: "pie",
            indexLabel: "{label}: #percent%",
            toolTipContent: "<b>{label}</b>: {y} absence(s)",
            dataPoints: points
        }]
    });
    chart.render();
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('ajaxForm');
    if (!form) return;

    function submitForm() {
        const formData = new FormData(form);
        formData.append('recherche', '1');

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(response => response.json())
            .then(data => {
                const chartSection = document.getElementById('chartSection');
                if (data.dataPoints && data.dataPoints.length > 0) {
                    chartSection.style.display = 'flex';
                    renderChart(data.dataPoints);
                } else {
                    chartSection.style.display = 'none';
                }

                const tbody = document.getElementById('table-body');
                tbody.innerHTML = '';
                if (data.absences.length > 0) {
                    data.absences.forEach(abs => {
                        tbody.insertAdjacentHTML('beforeend', `
                        <tr>
                            <td>${abs.lname}</td>
                            <td>${abs.fname}</td>
                            <td>${abs.dateStart}</td>
                            <td>${abs.matiere}</td>
                            <td>${abs.cours}</td>
                            <td>${abs.controle}</td>
                        </tr>`);
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;">Aucun résultat.</td></tr>';
                }
            })
            .catch(error => console.error("Erreur AJAX :", error));
    }

    form.querySelectorAll('input, select').forEach(el => {
        el.addEventListener('change', submitForm);
    });

    form.addEventListener('submit', (e) => { e.preventDefault(); submitForm(); });

    if (typeof initialChartData !== 'undefined' && initialChartData.length > 0) {
        renderChart(initialChartData);
    }
});