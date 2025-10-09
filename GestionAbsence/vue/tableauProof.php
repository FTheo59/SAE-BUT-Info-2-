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

<div class="displayAbsences">
    <h2>Liste des justificatifs examinés</h2>

    <?php if (empty($proofs)) { ?>
        <p>Aucun justificatif examiné pour le moment.</p>
    <?php } else { ?>
        <div class="table-container">
            <table class="proof-table">
                <thead>
                <tr>
                    <?php foreach (array_keys($proofs[0]) as $col) { ?>
                        <th><?php echo $col; ?></th>
                    <?php } ?>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($proofs as $row) { ?>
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

    <iframe src="https://docs.google.com/gview?url=http://www.africau.edu/images/default/sample.pdf&embedded=true" style="width:600px; height:500px;" frameborder="0"></iframe>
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
