<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <title>GAE - Liste des absences</title>
    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>
</head>
<body>

<div class="displayAbsences" style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px; max-width: 1200px; margin: 0 auto;">
    <h2>Justificatifs sans décision</h2>
    <?php if (empty($proofs['no_decision'])) { ?>
        <p>Aucun justificatif en attente de décision.</p>
    <?php } else { ?>
        <div class="table-container" style="display: flex; justify-content: center; align-items: center; width: 100%; margin-bottom: 30px;">
            <table class="proof-table" style="width:95%; margin-left: auto; margin-right: auto;">
                <thead>
                <tr>
                    <?php foreach (array_keys($proofs['no_decision'][0]) as $col) { ?>
                        <th><?php echo $col; ?></th>
                    <?php } ?>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($proofs['no_decision'] as $row) { ?>
                    <tr class="proof-row" data-proof='<?php echo json_encode($row); ?>'>
                        <?php foreach ($row as $val) { ?>
                            <td><?php echo $val; ?></td>
                        <?php } ?>
                        <td>
                            <button class="decision-btn">Prendre une décision</button>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>

    <h2>Justificatifs acceptés</h2>
    <?php if (empty($proofs['accepted'])) { ?>
        <p>Aucun justificatif accepté.</p>
    <?php } else { ?>
        <div class="table-container" style="display: flex; justify-content: center; align-items: center; width: 100%; margin-bottom: 30px;">
            <table class="proof-table" style="width:95%; margin-left: auto; margin-right: auto;">
                <thead>
                <tr>
                    <?php foreach (array_keys($proofs['accepted'][0]) as $col) { ?>
                        <th><?php echo $col; ?></th>
                    <?php } ?>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($proofs['accepted'] as $row) { ?>
                    <tr>
                        <?php foreach ($row as $val) { ?>
                            <td><?php echo $val; ?></td>
                        <?php } ?>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>

    <h2>Justificatifs refusés</h2>
    <?php if (empty($proofs['refused'])) { ?>
        <p>Aucun justificatif refusé.</p>
    <?php } else { ?>
        <div class="table-container" style="display: flex; justify-content: center; align-items: center; width: 100%; margin-bottom: 30px;">
            <table class="proof-table" style="width:95%; margin-left: auto; margin-right: auto;">
                <thead>
                <tr>
                    <?php foreach (array_keys($proofs['refused'][0]) as $col) { ?>
                        <th><?php echo $col; ?></th>
                    <?php } ?>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($proofs['refused'] as $row) { ?>
                    <tr>
                        <?php foreach ($row as $val) { ?>
                            <td><?php echo $val; ?></td>
                        <?php } ?>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>

    <!-- Modal pour la prise de décision -->
    <div id="decisionModal" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.3); z-index:999;">
        <div style="background:white; padding:30px; border-radius:10px; max-width:400px; margin:10vh auto; position:relative;">
            <span id="closeModal" style="position:absolute; top:10px; right:15px; cursor:pointer; font-size:22px;">&times;</span>
            <h3>Justificatif</h3>
            <div id="modalContent"></div>
            <div style="margin-top:15px;">
                <label for="commentaire" style="font-weight:bold;">Commentaire du responsable :</label>
                <textarea id="commentaire" rows="3" style="width:100%;margin-top:5px;margin-bottom:15px;"></textarea>
            </div>
            <div style="margin-top:10px;">
                <button id="acceptBtn" style="background:#4caf50; color:white; border:none; padding:10px 15px; border-radius:5px;">Accepter</button>
                <button id="refuseNewBtn" style="background:#ff9800; color:white; border:none; padding:10px 15px; border-radius:5px;">Refuser et autoriser un nouveau</button>
                <button id="refuseBtn" style="background:#f44336; color:white; border:none; padding:10px 15px; border-radius:5px;">Refuser totalement</button>
            </div>
        </div>
    </div>
    <script>
        // Ouvre le modal avec les infos du justificatif
        document.querySelectorAll('.decision-btn').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                const row = e.target.closest('.proof-row');
                const proof = JSON.parse(row.getAttribute('data-proof'));
                let html = '<ul style="padding-left:0;">';
                for (const key in proof) {
                    html += `<li><strong>${key} :</strong> ${proof[key]}</li>`;
                }
                html += '</ul>';
                document.getElementById('modalContent').innerHTML = html;
                document.getElementById('decisionModal').style.display = 'block';
                document.getElementById('decisionModal').setAttribute('data-proof-id', proof.idproof ?? proof.id ?? proof.proof_id ?? '');
            });
        });
        document.getElementById('closeModal').onclick = function() {
            document.getElementById('decisionModal').style.display = 'none';
        };

        function sendDecision(decisionType) {
            const proofId = document.getElementById('decisionModal').getAttribute('data-proof-id');
            const comment = document.getElementById('commentaire').value;
            fetch('<?= dirname($_SERVER['PHP_SELF']) ?>/../controller/setProofDecision.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({proof_id: proofId, decision: decisionType, comment: comment})
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message ?? 'Décision enregistrée');
                document.getElementById('decisionModal').style.display = 'none';
                location.reload();
            })
            .catch(() => alert('Erreur lors de l\'enregistrement'));
        }
        document.getElementById('acceptBtn').onclick = function() { sendDecision('accept'); };
        document.getElementById('refuseNewBtn').onclick = function() { sendDecision('refuse_new'); };
        document.getElementById('refuseBtn').onclick = function() { sendDecision('refuse'); };
    </script>

    <style>

        .displayAbsences h2 {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #2a4359;
            margin-bottom: 20px;
            text-align: center;
        }


        .proof-table th, .proof-table td {
            padding: 14px 18px;
            text-align: left;
            font-size: 15px;
        }

        .proof-table th {
            background: linear-gradient(90deg, #335d6e 0%, #4b6d8b 100%);
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #2a4359;
        }

        .proof-table tr {
            border-bottom: 1px solid #e0e0e0;
            transition: background 0.2s;
        }

        .proof-table tr:nth-child(even) {
            background: #f7fafd;
        }

        .proof-table tr:hover {
            background: #e6f0fa;
        }

        .proof-table td {
            color: #444;
        }

        .proof-table tbody tr:last-child td {
            border-bottom: none;
        }
    </style>


</div>
    <?php
    include_once "../../Accueil/vue/footer.php";
    echo footer();
    ?>
</body>
</html>
