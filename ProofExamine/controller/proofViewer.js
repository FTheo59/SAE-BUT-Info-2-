/**
 * Ce script gère la récupération et l'affichage des justificatifs depuis Supabase Storage.
 * Fonctionnalités :
 * - Regroupement des fichiers par type (PDF, Images, Autres)
 * - Menus déroulants pour chaque type
 * - Téléchargement individuel et ZIP global
 */
import { createClient } from 'https://cdn.jsdelivr.net/npm/@supabase/supabase-js/+esm';

// Configuration Supabase
const supabaseUrl = 'https://meqgvgevblssxfgmlern.supabase.co';
const supabaseKey = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im1lcWd2Z2V2Ymxzc3hmZ21sZXJuIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTg3MTcwNTAsImV4cCI6MjA3NDI5MzA1MH0.3WVzYc7VYWDS5182uNLiz3sR4OIvCHDKqUAII7HiIDM';
const bucket = 'justificatifs';

const supabase = createClient(supabaseUrl, supabaseKey);

// Récupérer les éléments DOM
const container = document.getElementById('proofFilesContainer');
const filePathsElement = document.getElementById('proofFilePaths');

// Stockage des URLs pour le téléchargement ZIP
let allFilesData = [];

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
 * Détermine le type de fichier
 */
function getFileType(fileName) {
    const ext = fileName.split('.').pop().toLowerCase();
    if (ext === 'pdf') return 'pdf';
    if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'].includes(ext)) return 'image';
    return 'other';
}

/**
 * Retourne le label du groupe selon le type
 */
function getGroupLabel(type) {
    switch (type) {
        case 'pdf': return '📄 Documents PDF';
        case 'image': return '🖼️ Images';
        default: return '📎 Autres fichiers';
    }
}

/**
 * Charge et affiche les fichiers justificatifs depuis Supabase
 */
async function loadProofFiles(filePaths) {
    container.innerHTML = '<p class="loading">Chargement des justificatifs...</p>';

    // Grouper les fichiers par type
    const groups = { pdf: [], image: [], other: [] };
    allFilesData = [];

    for (const filePath of filePaths) {
        try {
            const { data, error } = await supabase.storage
                .from(bucket)
                .createSignedUrl(filePath, 3600);

            if (error) {
                console.error('Erreur URL signée:', error);
                continue;
            }

            const fileName = filePath.split('/').pop();
            const fileType = getFileType(fileName);
            const fileData = { fileName, url: data.signedUrl, path: filePath, type: fileType };

            groups[fileType].push(fileData);
            allFilesData.push(fileData);

        } catch (err) {
            console.error('Erreur:', err);
        }
    }

    // Afficher les groupes
    container.innerHTML = '';

    if (allFilesData.length === 0) {
        container.innerHTML = '<p class="no-files">Aucun justificatif valide trouvé.</p>';
        return;
    }

    // Titre principal
    const title = document.createElement('h3');
    title.textContent = `Justificatifs (${allFilesData.length} fichier${allFilesData.length > 1 ? 's' : ''})`;
    container.appendChild(title);

    // Créer chaque groupe
    for (const [type, files] of Object.entries(groups)) {
        if (files.length === 0) continue;
        container.appendChild(createFileGroup(type, files));
    }

    // Bouton télécharger tout en ZIP
    if (allFilesData.length > 1) {
        const zipBtn = document.createElement('button');
        zipBtn.className = 'download-all-btn';
        zipBtn.innerHTML = '📦 Télécharger tous les fichiers (.zip)';
        zipBtn.onclick = downloadAllAsZip;
        container.appendChild(zipBtn);
    }
}

/**
 * Crée un groupe de fichiers avec menu déroulant
 */
function createFileGroup(type, files) {
    const group = document.createElement('div');
    group.className = 'file-group collapsed';

    // Header du groupe (cliquable pour dérouler)
    const header = document.createElement('div');
    header.className = 'group-header';
    header.innerHTML = `
        <span class="group-title">${getGroupLabel(type)} (${files.length})</span>
        <span class="group-toggle">▶</span>
    `;
    header.onclick = () => {
        group.classList.toggle('collapsed');
        header.querySelector('.group-toggle').textContent = group.classList.contains('collapsed') ? '▶' : '▼';
    };

    // Contenu du groupe
    const content = document.createElement('div');
    content.className = 'group-content';

    files.forEach(file => {
        content.appendChild(createFileItem(file));
    });

    group.appendChild(header);
    group.appendChild(content);

    return group;
}

/**
 * Crée un élément de fichier avec aperçu déroulant et bouton télécharger
 */
function createFileItem(file) {
    const item = document.createElement('div');
    item.className = 'file-item';

    // Header du fichier
    const header = document.createElement('div');
    header.className = 'file-header';

    const nameSpan = document.createElement('span');
    nameSpan.className = 'file-name';
    nameSpan.textContent = file.fileName;

    const buttonsDiv = document.createElement('div');
    buttonsDiv.className = 'file-buttons';

    // Bouton voir/dérouler
    const toggleBtn = document.createElement('button');
    toggleBtn.className = 'toggle-btn';
    toggleBtn.textContent = '👁️ Voir';
    toggleBtn.onclick = (e) => {
        e.stopPropagation();
        const preview = item.querySelector('.file-preview');
        const isVisible = preview.style.display !== 'none';
        preview.style.display = isVisible ? 'none' : 'block';
        toggleBtn.textContent = isVisible ? '👁️ Voir' : '🔽 Masquer';
    };

    // Bouton télécharger
    const downloadBtn = document.createElement('a');
    downloadBtn.className = 'download-btn';
    downloadBtn.href = file.url;
    downloadBtn.target = '_blank';
    downloadBtn.download = file.fileName;
    downloadBtn.textContent = '⬇️ Télécharger';

    buttonsDiv.appendChild(toggleBtn);
    buttonsDiv.appendChild(downloadBtn);

    header.appendChild(nameSpan);
    header.appendChild(buttonsDiv);

    // Zone de prévisualisation (cachée par défaut)
    const preview = document.createElement('div');
    preview.className = 'file-preview';
    preview.style.display = 'none';

    if (file.type === 'pdf') {
        preview.innerHTML = `<iframe src="${file.url}" class="pdf-frame" title="${file.fileName}"></iframe>`;
    } else if (file.type === 'image') {
        preview.innerHTML = `<img src="${file.url}" alt="${file.fileName}" class="proof-image">`;
    } else {
        preview.innerHTML = `<p class="other-file">Aperçu non disponible. Utilisez le bouton télécharger.</p>`;
    }

    item.appendChild(header);
    item.appendChild(preview);

    return item;
}

/**
 * Télécharge tous les fichiers dans un ZIP
 */
async function downloadAllAsZip() {
    const btn = container.querySelector('.download-all-btn');
    btn.disabled = true;
    btn.textContent = '⏳ Création du ZIP...';

    try {
        // Charger JSZip dynamiquement
        const JSZip = (await import('https://cdn.jsdelivr.net/npm/jszip@3.10.1/+esm')).default;
        const zip = new JSZip();

        for (const file of allFilesData) {
            try {
                const response = await fetch(file.url);
                const blob = await response.blob();
                zip.file(file.fileName, blob);
            } catch (err) {
                console.error(`Erreur téléchargement ${file.fileName}:`, err);
            }
        }

        const zipBlob = await zip.generateAsync({ type: 'blob' });

        // Télécharger le ZIP
        const link = document.createElement('a');
        link.href = URL.createObjectURL(zipBlob);
        link.download = 'justificatifs.zip';
        link.click();
        URL.revokeObjectURL(link.href);

    } catch (err) {
        console.error('Erreur création ZIP:', err);
        alert('Erreur lors de la création du ZIP.');
    }

    btn.disabled = false;
    btn.textContent = '📦 Télécharger tous les fichiers (.zip)';
}


document.getElementById('Valider').addEventListener("click", (event) => {
    const div = document.createElement("div");
    div.innerHTML = `
            <div style="position:fixed;bottom:20px;right:20px;background:#28a745;color:white;padding:15px 20px;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.2);z-index:9999;">
                ✅ Justificaction/s prise/s en compte !
            </div>
        `;
    document.body.appendChild(div);

    setTimeout(() => {
        div.remove();
    }, 3000);
});
