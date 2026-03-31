<?php
require_once "../../init.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <title>GAE - Détail de l'absence</title>
    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>
    <style>
        .detail-container {
            max-width: 700px;
            margin: 40px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.10);
            padding: 36px 40px;
        }

        .detail-container h2 {
            margin-top: 0;
            margin-bottom: 28px;
            font-size: 1.5rem;
            color: #222;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 14px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px 32px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .detail-item label {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #888;
        }

        .detail-item span {
            font-size: 1rem;
            color: #222;
            word-break: break-word;
        }

        .badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-oui  { background: #d4edda; color: #155724; }
        .badge-non  { background: #f8d7da; color: #721c24; }
        .badge-approuve   { background: #d4edda; color: #155724; }
        .badge-en-attente { background: #fff3cd; color: #856404; }
        .badge-bloque     { background: #f8d7da; color: #721c24; }

        .detail-actions {
            margin-top: 32px;
            display: flex;
            gap: 12px;
        }

        .btn-retour {
            background: #343a40;
            color: #fff;
            border: none;
            padding: 9px 22px;
            border-radius: 6px;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.2s;
        }
        .btn-retour:hover { background: #23272b; color: #fff; }

        .detail-full {
            grid-column: 1 / -1;
        }

        @media (max-width: 600px) {
            .detail-container { padding: 20px 10px; }
            .detail-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<main>
    <div class="detail-container">
        <?php if (!isset($absence) || $absence === null): ?>
            <h2>Absence introuvable</h2>
            <p>L'absence demandée n'existe pas ou vous n'avez pas les droits pour la consulter.</p>
        <?php else: ?>
            <h2>Détail de l'absence</h2>

            <div class="detail-grid">

                <div class="detail-item">
                    <label>Nom</label>
                    <span><?= htmlspecialchars($absence->getLname()) ?></span>
                </div>

                <div class="detail-item">
                    <label>Prénom</label>
                    <span><?= htmlspecialchars($absence->getFname()) ?></span>
                </div>

                <div class="detail-item">
                    <label>Début de l'absence</label>
                    <span><?= htmlspecialchars($absence->getDatestart()) ?></span>
                </div>

                <div class="detail-item">
                    <label>Fin de l'absence</label>
                    <span><?= htmlspecialchars($absence->getDateend()) ?></span>
                </div>

                <div class="detail-item">
                    <label>Retour prévu</label>
                    <span><?= htmlspecialchars($absence->getDatereturn()) ?></span>
                </div>

                <div class="detail-item">
                    <label>Matière</label>
                    <span><?= htmlspecialchars($absence->getMatiere()) ?></span>
                </div>

                <div class="detail-item">
                    <label>Type de cours</label>
                    <span><?= htmlspecialchars($absence->getCours()) ?></span>
                </div>

                <div class="detail-item">
                    <label>Contrôle manqué</label>
                    <span>
                        <span class="badge <?= $absence->getControle() ? 'badge-oui' : 'badge-non' ?>">
                            <?= $absence->getControle() ? 'Oui' : 'Non' ?>
                        </span>
                    </span>
                </div>

                <div class="detail-item">
                    <label>Statut</label>
                    <span>
                        <?php if ($absence->getBlocked()): ?>
                            <span class="badge badge-bloque">Bloquée</span>
                        <?php elseif ($absence->getApproved()): ?>
                            <span class="badge badge-approuve">Approuvée</span>
                        <?php else: ?>
                            <span class="badge badge-en-attente">En attente</span>
                        <?php endif; ?>
                    </span>
                </div>



                <?php if (!empty($absence->getCommentaire())): ?>
                <div class="detail-item detail-full">
                    <label>Commentaire</label>
                    <span><?= htmlspecialchars($absence->getCommentaire()) ?></span>
                </div>
                <?php endif; ?>

            </div>

            <div class="detail-actions">
                <a href="javascript:history.back()" class="btn-retour">← Retour à la liste</a>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>
