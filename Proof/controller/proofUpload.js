/**
 * Ce script gère l'upload de fichiers justificatifs vers Supabase Storage.
 * Il intercepte la soumission du formulaire, envoie les fichiers à Supabase,
 * et remplit un champ caché avec les chemins des fichiers avant de soumettre le formulaire au serveur.
 */
import { createClient } from 'https://cdn.jsdelivr.net/npm/@supabase/supabase-js/+esm';

const form = document.querySelector('form[data-proof-upload]');
if (!form) throw new Error('Formulaire with data-proof-upload introuvable.');

// Récupération de la configuration et des données utilisateur depuis les attributs data- du formulaire
const {
    supabaseUrl = 'https://meqgvgevblssxfgmlern.supabase.co',
    supabaseKey = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im1lcWd2Z2V2Ymxzc3hmZ21sZXJuIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTg3MTcwNTAsImV4cCI6MjA3NDI5MzA1MH0.3WVzYc7VYWDS5182uNLiz3sR4OIvCHDKqUAII7HiIDM',
    prenom = '',
    nom = '',
    bucket = 'justificatifs'
} = form.dataset;

const supabase = createClient(supabaseUrl, supabaseKey);

const fileInput = form.querySelector('#proof');
const hiddenInput = form.querySelector('#justificatif_input');
const submitBtn = form.querySelector('input[type="submit"][name="Soumettre"]');

// Container pour la liste des fichiers - s'assure qu'il existe ou le crée dynamiquement
let fileListContainer = document.getElementById('selectedFilesList');
if (!fileListContainer) {
    fileListContainer = document.createElement('div');
    fileListContainer.id = 'selectedFilesList';
    fileInput.parentNode.insertBefore(fileListContainer, fileInput.nextSibling);
}

let selectedFiles = [];

// Écouteur sur le champ de fichier pour gérer la sélection
fileInput.addEventListener('change', (e) => {
    const newFiles = Array.from(e.target.files);
    newFiles.forEach(file => {
        // Évite les doublons en vérifiant le nom et la date de modification
        if (!selectedFiles.some(f => f.name === file.name && f.lastModified === file.lastModified)) {
            selectedFiles.push(file);
        }
    });
    renderFiles();
    fileInput.value = ''; // Reset input to allow selecting same file again
});

// Dynamic Absence Check
const dateDebutInput = form.querySelector('input[name="dateDebut"]');
const dateFinInput = form.querySelector('input[name="dateFin"]');
const statusDiv = document.getElementById('absenceStatus');

async function checkAbsenceDynamic() {
    const dateDebut = dateDebutInput.value;
    const dateFin = dateFinInput.value;

    if (!dateDebut || !dateFin) {
        statusDiv.textContent = '';
        return;
    }

    try {
        const formData = new FormData();
        formData.append('dateDebut', dateDebut);
        formData.append('dateFin', dateFin);

        const response = await fetch('../controller/checkAbsence.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();

        if (result.exists) {
            statusDiv.textContent = 'Absence correspondante trouvée.';
            statusDiv.style.color = 'green';
            if (submitBtn) submitBtn.disabled = false;
        } else {
            statusDiv.textContent = 'Aucune absence trouvée pour ces dates.';
            statusDiv.style.color = 'red';
            if (submitBtn) submitBtn.disabled = true;
        }
    } catch (error) {
        console.error('Error checking absence:', error);
    }
}

dateDebutInput.addEventListener('change', checkAbsenceDynamic);
dateFinInput.addEventListener('change', checkAbsenceDynamic);

// Affiche la liste des fichiers sélectionnés dans l'interface
function renderFiles() {
    fileListContainer.innerHTML = '';
    selectedFiles.forEach((file, index) => {
        const item = document.createElement('div');
        item.style.display = 'flex';
        item.style.alignItems = 'center';
        item.style.marginBottom = '5px';

        const name = document.createElement('span');
        name.textContent = file.name;
        name.style.marginRight = '10px';

        const removeBtn = document.createElement('button');
        removeBtn.textContent = 'Supprimer';
        removeBtn.type = 'button'; // Prevent form submission
        removeBtn.style.fontSize = '0.8em';
        removeBtn.style.padding = '2px 5px';
        removeBtn.onclick = () => {
            selectedFiles.splice(index, 1);
            renderFiles();
        };

        item.appendChild(name);
        item.appendChild(removeBtn);
        fileListContainer.appendChild(item);
    });
}

// Gestion de la soumission du formulaire
form.addEventListener('submit', async (e) => {
    // Permet au bouton "Annuler" de fonctionner normalement sans déclencher l'upload
    if (e.submitter && e.submitter.name === 'Annuler') return;

    // Bloque la soumission standard pour gérer l'upload d'abord
    e.preventDefault();

    if (selectedFiles.length === 0) {
        alert('Veuillez sélectionner au moins un fichier.');
        return;
    }

    // Vérification de la longueur des noms de fichiers
    for (const file of selectedFiles) {
        if (file.name.length > 100) {
            alert(`Le nom du fichier "${file.name}" est trop long (max 100 caractères). Veuillez le renommer.`);
            return;
        }
    }

    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.value = 'Vérification...';
    }

    try {
        // Vérifier si une absence existe pour ces dates
        const formData = new FormData(form);
        const response = await fetch('../controller/checkAbsence.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();

        if (!result.exists) {
            alert('Aucune absence trouvée pour les dates sélectionnées.');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.value = 'Soumettre';
            }
            return;
        }

        if (submitBtn) {
            submitBtn.value = 'Upload en cours...';
        }

        const uploadedPaths = [];
        const timestamp = Math.floor(Date.now() / 1000);

        // Boucle d'upload pour chaque fichier sélectionné
        for (const file of selectedFiles) {
            const safeFileName = file.name.replace(/\s+/g, '-');
            // Format du chemin : prenom.nom/timestamp-nomdufichier
            const objectPath = `${prenom}.${nom}/${timestamp}-${safeFileName}`;

            // Upload vers le bucket Supabase
            const { data, error } = await supabase.storage
                .from(bucket)
                .upload(objectPath, file, { cacheControl: '3600', upsert: false });

            if (error) {
                console.error('Detailed Supabase Upload Error:', error);
                console.error('Bucket:', bucket);
                console.error('Path:', objectPath);
                throw error;
            }
            uploadedPaths.push(objectPath);
        }

        // Stocke les chemins des fichiers uploadés (séparés par des virgules) dans l'input caché
        hiddenInput.value = uploadedPaths.join(',');

        // Ajoute un champ caché pour simuler le clic sur le bouton "Soumettre"
        const hiddenSubmit = document.createElement('input');
        hiddenSubmit.type = 'hidden';
        hiddenSubmit.name = 'Soumettre';
        hiddenSubmit.value = 'Soumettre';
        form.appendChild(hiddenSubmit);

        // Soumet le formulaire au serveur PHP
        form.submit();

    } catch (error) {
        console.error('Global Upload Error:', error);
        alert(`Erreur lors de l'upload du fichier: ${error.message || JSON.stringify(error)}`);
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.value = 'Soumettre';
        }
    }
});