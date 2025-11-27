import { createClient } from 'https://cdn.jsdelivr.net/npm/@supabase/supabase-js/+esm';

const form = document.querySelector('form[data-proof-upload]');
if (!form) throw new Error('Formulaire with data-proof-upload introuvable.');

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

// Container for file list - ensure this exists in HTML or create it dynamically if not found
let fileListContainer = document.getElementById('selectedFilesList');
if (!fileListContainer) {
    fileListContainer = document.createElement('div');
    fileListContainer.id = 'selectedFilesList';
    fileInput.parentNode.insertBefore(fileListContainer, fileInput.nextSibling);
}

let selectedFiles = [];

fileInput.addEventListener('change', (e) => {
    const newFiles = Array.from(e.target.files);
    newFiles.forEach(file => {
        // Avoid duplicates
        if (!selectedFiles.some(f => f.name === file.name && f.lastModified === file.lastModified)) {
            selectedFiles.push(file);
        }
    });
    renderFiles();
    fileInput.value = ''; // Reset input to allow selecting same file again
});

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

form.addEventListener('submit', async (e) => {
    // allow "Annuler" to work normally
    if (e.submitter && e.submitter.name === 'Annuler') return;

    e.preventDefault();

    if (selectedFiles.length === 0) {
        alert('Veuillez sélectionner au moins un fichier.');
        return;
    }

    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.value = 'Upload en cours...';
    }

    const uploadedPaths = [];
    const timestamp = Math.floor(Date.now() / 1000);

    try {
        for (const file of selectedFiles) {
            const safeFileName = file.name.replace(/\s+/g, '-');
            // Format: prenom.nom/timestamp-nomdufichier
            const objectPath = `${prenom}.${nom}/${timestamp}-${safeFileName}`;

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

        // Store paths as a comma-separated string
        hiddenInput.value = uploadedPaths.join(',');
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