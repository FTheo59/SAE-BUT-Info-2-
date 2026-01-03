/**
 * Ce script gère la récupération et l'affichage des justificatifs depuis Supabase Storage.
 * Il crée des URLs signées pour afficher les fichiers PDF et images uploades.
 */
import { createClient } from 'https://cdn.jsdelivr.net/npm/@supabase/supabase-js/+esm';

// Configuration Supabase (mêmes credentials que proofUpload.js)
const supabaseUrl = 'https://meqgvgevblssxfgmlern.supabase.co';
const supabaseKey = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im1lcWd2Z2V2Ymxzc3hmZ21sZXJuIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTg3MTcwNTAsImV4cCI6MjA3NDI5MzA1MH0.3WVzYc7VYWDS5182uNLiz3sR4OIvCHDKqUAII7HiIDM';
const bucket = 'justificatifs';

const supabase = createClient(supabaseUrl, supabaseKey);

// Récupérer le conteneur d'affichage et les chemins de fichiers
const container = document.getElementById('proofFilesContainer');
const filePathsElement = document.getElementById('proofFilePaths');

if (!container || !filePathsElement) {
    console.error('Conteneur ou chemins de fichiers introuvables.');
} else {
    const filePaths = filePathsElement.dataset.files;

    if (filePaths && filePaths.trim() !== '') {
        const files = filePaths.split(',').map(f => f.trim()).filter(f => f !== '');
        await loadProofFiles(files);
    } else {
        container.innerHTML = '<p class="no-files">Aucun justificatif n\'a été fourni.</p>';
    }
}

/**
 * Charge et affiche les fichiers justificatifs depuis Supabase
 * @param {string[]} filePaths - Tableau des chemins de fichiers dans le bucket
 */
async function loadProofFiles(filePaths) {
    container.innerHTML = '<p class="loading">Chargement des justificatifs...</p>';

    const fileElements = [];

    for (const filePath of filePaths) {
        try {
            // Créer une URL signée valide pour 1 heure (3600 secondes)
            const { data, error } = await supabase.storage
                .from(bucket)
                .createSignedUrl(filePath, 3600);

            if (error) {
                console.error('Erreur lors de la création de l\'URL signée:', error);
                fileElements.push(createErrorElement(filePath, error.message));
                continue;
            }

            const signedUrl = data.signedUrl;
            const fileName = filePath.split('/').pop();
            const fileExtension = fileName.split('.').pop().toLowerCase();

            // Créer l'élément d'affichage selon le type de fichier
            if (fileExtension === 'pdf') {
                fileElements.push(createPdfViewer(signedUrl, fileName));
            } else if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'].includes(fileExtension)) {
                fileElements.push(createImageViewer(signedUrl, fileName));
            } else {
                fileElements.push(createDownloadLink(signedUrl, fileName));
            }

        } catch (err) {
            console.error('Erreur globale:', err);
            fileElements.push(createErrorElement(filePath, err.message));
        }
    }

    // Afficher tous les fichiers
    container.innerHTML = '';

    if (fileElements.length === 0) {
        container.innerHTML = '<p class="no-files">Aucun justificatif valide trouvé.</p>';
        return;
    }

    // Ajouter le titre
    const title = document.createElement('h3');
    title.textContent = `Justificatif${fileElements.length > 1 ? 's' : ''} (${fileElements.length})`;
    container.appendChild(title);

    // Ajouter chaque fichier
    fileElements.forEach(el => container.appendChild(el));
}

/**
 * Crée un viewer PDF (iframe)
 */
function createPdfViewer(url, fileName) {
    const wrapper = document.createElement('div');
    wrapper.className = 'file-item pdf-viewer';

    wrapper.innerHTML = `
        <div class="file-header">
            <span class="file-name">📄 ${fileName}</span>
            <a href="${url}" target="_blank" class="download-btn">Ouvrir dans un nouvel onglet</a>
        </div>
        <iframe src="${url}" class="pdf-frame" title="${fileName}"></iframe>
    `;

    return wrapper;
}

/**
 * Crée un viewer d'image
 */
function createImageViewer(url, fileName) {
    const wrapper = document.createElement('div');
    wrapper.className = 'file-item image-viewer';

    wrapper.innerHTML = `
        <div class="file-header">
            <span class="file-name">🖼️ ${fileName}</span>
            <a href="${url}" target="_blank" class="download-btn">Ouvrir en grand</a>
        </div>
        <img src="${url}" alt="${fileName}" class="proof-image" onclick="window.open('${url}', '_blank')">
    `;

    return wrapper;
}

/**
 * Crée un lien de téléchargement pour les autres types de fichiers
 */
function createDownloadLink(url, fileName) {
    const wrapper = document.createElement('div');
    wrapper.className = 'file-item download-item';

    wrapper.innerHTML = `
        <div class="file-header">
            <span class="file-name">📎 ${fileName}</span>
            <a href="${url}" target="_blank" class="download-btn">Télécharger</a>
        </div>
    `;

    return wrapper;
}

/**
 * Crée un message d'erreur pour un fichier
 */
function createErrorElement(filePath, errorMessage) {
    const wrapper = document.createElement('div');
    wrapper.className = 'file-item file-error';

    wrapper.innerHTML = `
        <div class="file-header">
            <span class="file-name">⚠️ ${filePath}</span>
        </div>
        <p class="error-message">Erreur: ${errorMessage}</p>
    `;

    return wrapper;
}
