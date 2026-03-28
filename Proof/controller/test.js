function gererAutreMotif() {
    const select = document.getElementById("motif");
    const zone = document.getElementById("autreMotifZone");

    // Si "Autre" est sélectionné
    if (select.value === "Autre") {
        zone.innerHTML = `
            <label>Précisez le motif :</label>
            <input type="text" name="autreOption" required placeholder="Entrez le motif ici">
            <br> <br>
        `;
    } else {
        // Supprimer le champ si on change d’option
        zone.innerHTML = "";
    }
}