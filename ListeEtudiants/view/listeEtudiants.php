<?php
include_once "../../Accueil/vue/navbar.php";
echo navbar();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Étudiants - Tendances Absences</title>
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:          #FFFFFF;
            --surface:     #A0A0D0;
            --surface2:    #8585B5;
            --border:      #7070A0;
            --accent:      #004F8C;
            --accent2:     #00A78B;
            --text:        #050505;
            --muted:       #52606B;
            --green:       #22C55E;
            --orange:      #F97316;
            --red:         #EF4444;
            --radius:      12px;
            --radius-sm:   8px;
            --transition:  .2s cubic-bezier(.4,0,.2,1);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Subtle noise texture overlay */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        main {
            display: flex;
            flex-grow: 1;
            padding: 24px;
            gap: 20px;
            position: relative;
            z-index: 1;
        }

        /* ── Sidebar ─────────────────────────────────────────────────── */
        .sidebar {
            width: 300px;
            flex-shrink: 0;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            height: calc(100vh - 120px);
            display: flex;
            flex-direction: column;
            gap: 16px;
            position: sticky;
            top: 24px;
        }

        .sidebar-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -.01em;
        }

        /* ── Search form ─────────────────────────────────────────────── */
        .search-form {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .search-form label {
            font-size: .75rem;
            color: var(--muted);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: -4px;
        }

        .search-form input,
        .search-form select {
            width: 100%;
            padding: 9px 12px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text);
            font-family: inherit;
            font-size: .875rem;
            transition: border-color var(--transition), box-shadow var(--transition);
            outline: none;
        }
        .search-form input::placeholder { color: var(--muted); }
        .search-form input:focus,
        .search-form select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,140,255,.15);
        }
        .search-form select option { background: var(--surface2); }

        .btn-filter {
            padding: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: .875rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity var(--transition), transform var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .btn-filter:hover  { opacity: .88; }
        .btn-filter:active { transform: scale(.97); }
        .btn-filter .spinner {
            width: 14px; height: 14px;
            border: 2px solid rgba(255,255,255,.4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .6s linear infinite;
            display: none;
        }
        .btn-filter.loading .spinner { display: block; }
        .btn-filter.loading .btn-text { display: none; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .student-list {
            flex: 1;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--border) transparent;
        }
        .student-list::-webkit-scrollbar { width: 4px; }
        .student-list::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }

        .student-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: var(--radius-sm);
            text-decoration: none;
            color: var(--text);
            cursor: pointer;
            transition: background var(--transition), color var(--transition);
            border: 1px solid transparent;
            font-size: .875rem;
        }
        .student-link:hover {
            background: var(--surface2);
            border-color: var(--border);
        }
        .student-link.active {
            background: rgba(79,140,255,.12);
            border-color: rgba(79,140,255,.35);
            color: var(--accent);
            font-weight: 600;
        }
        .student-link .avatar {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-size: .65rem; font-weight: 700; color: #fff;
            flex-shrink: 0;
        }
        .no-students { padding: 12px; color: var(--muted); font-size: .875rem; text-align: center; }

        /* ── Content area ────────────────────────────────────────────── */
        .content {
            flex: 1;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px;
            min-height: 400px;
        }

        .placeholder-state {
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: var(--muted);
        }
        .placeholder-state svg { opacity: .3; }
        .placeholder-state p { font-size: .95rem; }

        /* ── Stats section ───────────────────────────────────────────── */
        .student-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 28px;
            animation: fadeUp .35s ease both;
        }
        .student-header .big-avatar {
            width: 52px; height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; font-weight: 700; color: #fff;
        }
        .student-header h2 {
            font-family: 'Syne', sans-serif;
            font-size: 1.4rem;
            font-weight: 800;
        }
        .student-header .subtitle {
            font-size: .8rem;
            color: var(--muted);
            margin-top: 2px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 14px;
        }

        .stat-card {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 16px;
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: fadeUp .4s ease both;
            transition: transform var(--transition), box-shadow var(--transition);
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,.35);
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            border-radius: var(--radius) var(--radius) 0 0;
        }
        .stat-card.green::before { background: var(--green); }
        .stat-card.orange::before { background: var(--orange); }
        .stat-card.red::before { background: var(--red); }

        .stat-card h4 {
            font-size: .7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--muted);
            margin-bottom: 10px;
        }
        .stat-card .count {
            font-family: 'Syne', sans-serif;
            font-size: 2.8rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 4px;
        }
        .stat-card.green .count { color: var(--green); }
        .stat-card.orange .count { color: var(--orange); }
        .stat-card.red .count { color: var(--red); }

        .stat-card .label { font-size: .75rem; color: var(--muted); }

        /* Skeleton loader */
        .skeleton-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 14px;
        }
        .skeleton-card {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 16px;
            height: 110px;
            position: relative;
            overflow: hidden;
        }
        .skeleton-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent 25%, rgba(255,255,255,.04) 50%, transparent 75%);
            background-size: 200% 100%;
            animation: shimmer 1.4s infinite;
        }
        @keyframes shimmer { from { background-position: 200% 0; } to { background-position: -200% 0; } }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Stagger animation delay for cards */
        .stat-card:nth-child(1) { animation-delay: .05s; }
        .stat-card:nth-child(2) { animation-delay: .10s; }
        .stat-card:nth-child(3) { animation-delay: .15s; }
        .stat-card:nth-child(4) { animation-delay: .20s; }
        .stat-card:nth-child(5) { animation-delay: .25s; }

        /* Error toast */
        .toast {
            position: fixed;
            bottom: 24px; right: 24px;
            background: var(--red);
            color: #fff;
            padding: 12px 18px;
            border-radius: var(--radius-sm);
            font-size: .875rem;
            font-weight: 500;
            box-shadow: 0 4px 16px rgba(0,0,0,.4);
            transform: translateY(80px);
            opacity: 0;
            transition: all .3s ease;
            z-index: 999;
        }
        .toast.show { transform: translateY(0); opacity: 1; }

        /* Mobile top bar (cachée par défaut) */
        .mobile-topbar {
            display: none;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 200;
        }
        .mobile-topbar-title {
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            font-weight: 800;
        }

        /* Bouton hamburger */
        .btn-hamburger {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 5px;
            width: 36px; height: 36px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            cursor: pointer;
            padding: 8px;
            transition: background var(--transition);
        }
        .btn-hamburger:hover { background: var(--border); }
        .btn-hamburger span {
            display: block;
            height: 2px;
            background: var(--text);
            border-radius: 2px;
            transition: transform .3s ease, opacity .3s ease;
        }
        .btn-hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .btn-hamburger.open span:nth-child(2) { opacity: 0; }
        .btn-hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

        /* Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.55);
            z-index: 299;
            opacity: 0;
            transition: opacity .3s ease;
        }
        .sidebar-overlay.visible { opacity: 1; }

        /* Bouton fermer dans le drawer */
        .sidebar-close {
            display: none;
            position: absolute;
            top: 14px; right: 14px;
            width: 32px; height: 32px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            cursor: pointer;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 1.1rem;
            transition: background var(--transition), color var(--transition);
        }
        .sidebar-close:hover { background: var(--border); color: var(--text); }

        /* ── Tablette (≤ 1024px) ── */
        @media (max-width: 1024px) {
            main { padding: 16px; gap: 14px; }
            .sidebar { width: 240px; height: calc(100vh - 100px); padding: 16px; }
            .content { padding: 20px; }
            .stats-grid { grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 10px; }
            .stat-card .count { font-size: 2.2rem; }
        }

        /* ── Mobile (≤ 768px) ── */
        @media (max-width: 768px) {
            .mobile-topbar { display: flex; }
            .sidebar-overlay { display: block; }
            .sidebar-close { display: flex; }

            main { padding: 12px; flex-direction: column; gap: 12px; }

            .sidebar {
                position: fixed;
                top: 0; left: 0;
                height: 100dvh;
                width: min(300px, 85vw);
                border-radius: 0 var(--radius) var(--radius) 0;
                border-left: none;
                z-index: 300;
                transform: translateX(-105%);
                padding-top: 60px;
                transition: transform .3s cubic-bezier(.4,0,.2,1);
            }
            .sidebar.open {
                transform: translateX(0);
                box-shadow: 4px 0 32px rgba(0,0,0,.5);
            }

            .content { width: 100%; padding: 16px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
            .stat-card .count { font-size: 2rem; }
            .student-header h2 { font-size: 1.1rem; }
            .student-header .big-avatar { width: 42px; height: 42px; font-size: 1rem; }
            .toast { bottom: 16px; right: 16px; left: 16px; }
        }

        /* ── Petit mobile (≤ 420px) ── */
        @media (max-width: 420px) {
            .stat-card { padding: 14px 10px; }
            .stat-card .count { font-size: 1.7rem; }
            .stat-card h4 { font-size: .65rem; }
            .content { padding: 12px; }
        }

        /* ── Paysage mobile ── */
        @media (max-width: 768px) and (orientation: landscape) {
            .stats-grid { grid-template-columns: repeat(3, 1fr); }
        }
    </style>
</head>
<body>
<!-- Barre mobile sticky -->
<div class="mobile-topbar" id="mobileTopbar">
    <span class="mobile-topbar-title">Tendances Absences</span>
    <button class="btn-hamburger" id="btnHamburger" aria-label="Ouvrir les filtres" aria-expanded="false">
        <span></span><span></span><span></span>
    </button>
</div>

<!-- Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<main>
    <!-- ── Sidebar ─────────────────────────────────────────────────────── -->
    <aside class="sidebar">
        <button class="sidebar-close" id="btnCloseSidebar" aria-label="Fermer">✕</button>
        <span class="sidebar-title">Recherche</span>

        <form id="filterForm" class="search-form" onsubmit="return false;">
            <input type="text"   id="nom"    placeholder="Nom">
            <input type="text"   id="prenom" placeholder="Prénom">

            <label for="range_filter">Période</label>
            <select id="range_filter">
                <option value="7_days">7 Jours</option>
                <option value="14_days">14 Jours</option>
                <option value="30_days">30 Jours</option>
                <option value="1_year">1 An</option>
                <option value="all_time" selected>Total</option>
            </select>

            <label for="min_absences">Min. Absences</label>
            <input type="number" id="min_absences" min="0" value="0">

            <button type="button" class="btn-filter" id="btnFilter">
                <span class="btn-text">Filtrer</span>
                <span class="spinner"></span>
            </button>
        </form>

        <span class="sidebar-title" style="font-size:.9rem;">Étudiants</span>

        <div class="student-list" id="studentList">
            <p class="no-students">Lancez une recherche pour afficher les étudiants.</p>
        </div>
    </aside>

    <!-- ── Content ─────────────────────────────────────────────────────── -->
    <section class="content" id="contentArea">
        <div class="placeholder-state" id="placeholderState">
            <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4">
                <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
            </svg>
            <p>Sélectionnez un étudiant pour voir ses tendances d'absences.</p>
        </div>
        <div id="statsArea" style="display:none;"></div>
    </section>
</main>

<div class="toast" id="toast"></div>

<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>

<script>
    /* ── Drawer / Hamburger ── */
    const sidebar         = document.getElementById('sidebar');
    const overlay         = document.getElementById('sidebarOverlay');
    const btnHamburger    = document.getElementById('btnHamburger');
    const btnCloseSidebar = document.getElementById('btnCloseSidebar');

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('visible');
        btnHamburger.classList.add('open');
        btnHamburger.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('visible');
        btnHamburger.classList.remove('open');
        btnHamburger.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }

    btnHamburger.addEventListener('click', () =>
        sidebar.classList.contains('open') ? closeSidebar() : openSidebar()
    );
    btnCloseSidebar.addEventListener('click', closeSidebar);
    overlay.addEventListener('click', closeSidebar);
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeSidebar();
    });
    const AJAX_URL   = '../controller/Ajax_liste_etu.php';
    let activeId     = null;
    let currentFilters = {};

    function showToast(msg) {
        const t = document.getElementById('toast');
        t.textContent = msg;
        t.classList.add('show');
        setTimeout(() => t.classList.remove('show'), 3500);
    }

    function initials(fname, lname) {
        return ((fname?.[0] ?? '') + (lname?.[0] ?? '')).toUpperCase();
    }

    async function loadStudents() {
        const btn = document.getElementById('btnFilter');
        btn.classList.add('loading');

        currentFilters = {
            action:       'get_students',
            nom:          document.getElementById('nom').value.trim(),
            prenom:       document.getElementById('prenom').value.trim(),
            range_filter: document.getElementById('range_filter').value,
            min_absences: document.getElementById('min_absences').value,
        };

        try {
            const res  = await fetch(AJAX_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams(currentFilters),
            });
            const data = await res.json();

            if (!data.success) throw new Error(data.error ?? 'Erreur serveur');

            renderStudentList(data.students);

            if (activeId && data.students.some(s => s.id == activeId)) {
                loadStats(activeId);
            } else {
                activeId = null;
                showPlaceholder();
            }

        } catch (err) {
            showToast('Erreur : ' + err.message);
        } finally {
            btn.classList.remove('loading');
        }
    }

    function renderStudentList(students) {
        const list = document.getElementById('studentList');
        if (!students.length) {
            list.innerHTML = '<p class="no-students">Aucun étudiant trouvé.</p>';
            return;
        }
        list.innerHTML = students.map(s => `
            <div class="student-link ${s.id == activeId ? 'active' : ''}"
                 data-id="${s.id}" onclick="selectStudent(this, ${s.id}, '${escHtml(s.fname)}', '${escHtml(s.lname)}')">
                <div class="avatar">${initials(s.fname, s.lname)}</div>
                ${escHtml(s.lname + ' ' + s.fname)}
            </div>
        `).join('');
    }

    /* ── Select student → load stats ─────────────────────────────── */
    function selectStudent(el, id, fname, lname) {
        // Update active state visually
        document.querySelectorAll('.student-link').forEach(l => l.classList.remove('active'));
        el.classList.add('active');
        activeId = id;
        if (window.innerWidth <= 768) closeSidebar(); // ferme le drawer sur mobile

        loadStats(id);
    }

    async function loadStats(id) {
        const contentArea    = document.getElementById('contentArea');
        const placeholderEl  = document.getElementById('placeholderState');
        const statsArea      = document.getElementById('statsArea');

        // Show skeleton
        placeholderEl.style.display = 'none';
        statsArea.style.display     = 'block';
        statsArea.innerHTML         = skeletonHTML();

        try {
            const res  = await fetch(`${AJAX_URL}?action=get_student_stats&idStudent=${id}`);
            const data = await res.json();

            if (!data.success) throw new Error(data.error ?? 'Erreur serveur');

            renderStats(data.student, data.stats);

        } catch (err) {
            showToast('Erreur : ' + err.message);
            showPlaceholder();
        }
    }

    /* ── Render stats cards ───────────────────────────────────────── */
    function renderStats(student, stats) {
        const statsArea = document.getElementById('statsArea');

        const periods = [
            { key: '7_days',   label: '7 Jours' },
            { key: '14_days',  label: '14 Jours' },
            { key: '30_days',  label: '30 Jours' },
            { key: '1_year',   label: '1 An' },
            { key: 'all_time', label: 'Total' },
        ];

        const cards = periods.map(p => {
            const count = stats[p.key] ?? 0;
            const cls   = count > 5 ? 'red' : count > 2 ? 'orange' : 'green';
            return `
                <div class="stat-card ${cls}">
                    <h4>${p.label}</h4>
                    <div class="count">${count}</div>
                    <div class="label">Absence${count !== 1 ? 's' : ''}</div>
                </div>`;
        }).join('');

        statsArea.innerHTML = `
            <div class="student-header">
                <div class="big-avatar">${initials(student.fname, student.lname)}</div>
                <div>
                    <h2>${escHtml(student.fname + ' ' + student.lname)}</h2>
                    <p class="subtitle">Tendances d'absences</p>
                </div>
            </div>
            <div class="stats-grid">${cards}</div>`;
    }

    function skeletonHTML() {
        return `<div class="skeleton-grid">${Array(5).fill('<div class="skeleton-card"></div>').join('')}</div>`;
    }

    function showPlaceholder() {
        document.getElementById('placeholderState').style.display = 'flex';
        document.getElementById('statsArea').style.display        = 'none';
    }

    /* ── XSS guard ───────────────────────────────────────────────── */
    function escHtml(str) {
        return String(str)
            .replace(/&/g,'&amp;').replace(/</g,'&lt;')
            .replace(/>/g,'&gt;').replace(/"/g,'&quot;')
            .replace(/'/g,'&#39;');
    }

    /* ── Debounce helper ─────────────────────────────────────────── */
    function debounce(fn, delay) {
        let timer;
        return (...args) => {
            clearTimeout(timer);
            timer = setTimeout(() => fn(...args), delay);
        };
    }

    /* ── Init : auto-load on page open + live filters ───────────── */
    document.getElementById('btnFilter').addEventListener('click', loadStudents);

    document.getElementById('nom').addEventListener('input', loadStudents);
    document.getElementById('prenom').addEventListener('input', loadStudents);
    document.getElementById('min_absences').addEventListener('input', loadStudents);
    document.getElementById('range_filter').addEventListener('change', loadStudents);

    loadStudents();
</script>
</body>
</html>