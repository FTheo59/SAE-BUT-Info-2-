document.getElementById("nom").addEventListener("keyup", rechercher);
document.getElementById("prenom").addEventListener("keyup", rechercher);

function rechercher() {
    let nom = document.getElementById("nom").value;
    let prenom = document.getElementById("prenom").value;

    fetch("../controller/ajaxRecherche.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "nom=" + encodeURIComponent(nom) + "&prenom=" + encodeURIComponent(prenom)
    })
        .then(response => response.text())
        .then(data => {
            document.getElementById("resultats").innerHTML = data;
        })
        .catch(error => console.error("Erreur:", error));
}