<?php
session_start();
require_once '../bdd/connexion.php';
require_once('../model/imprimer.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste du Personnel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @media print {
            body {
                margin: 0;
            }
        }

        body {
            background-color: #f8f9fa;
            padding: 20px;
        }

        h2.title {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
            color: #343a40;
        }

        .table th, .table td {
            vertical-align: middle;
            font-size: 14px;
        }

        .print-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container print-container">
        <h2 class="title">LISTE DES ETUDIANTS INSCRIS</h2>

        <div class="table-responsive">
		<table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Matricule</th>
                            <th>Nom_Complet</th>
                            <th>Sexe</th>
                            <th>Téléphone</th>
                            <th>Adresse</th>
                            <th>Promotion</th>
                            <th>Option</th>
                            <th>Dates</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($et = $ps->fetch()) { ?>
                            <tr>
                                <td><?= $et['matricule'] ?></td>
                                <td><?= $et['nom'] . ' ' . $et['postnom'] . ' ' . $et['prenom'] ?></td>
                                <td><?= $et['sexe'] ?></td>
                                <td><?= $et['tel'] ?></td>
                                <td><?= $et['adresse'] ?></td>
                                <td><?= $et['date_embauche'] ?></td>
                                <td><?= $et['fonction'] ?></td>
                                <td><?= $et['date'] ?></td>
                            </tr>
                        <?php } ?>
                        <?php if ($ps->rowCount() === 0): ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted">Aucun personnel trouvé.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            window.print();
        });
    </script>
</body>
</html>
