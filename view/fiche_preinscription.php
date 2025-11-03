<?php
require_once('../bdd/connexion.php');

if (!isset($_GET['id'])) {
    echo "ID manquant.";
    exit();
}

$id = intval($_GET['id']);
$req = $pdo->prepare("SELECT * FROM personnels WHERE id = ?");
$req->execute([$id]);
$etudiant = $req->fetch();

if (!$etudiant) {
    echo "Étudiant introuvable.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche de Préinscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding: 40px;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f7f7f7;
        }
        .fiche {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: auto;
        }
        .fiche h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #002147;
        }
        .btn-print {
            display: block;
            margin: 20px auto 0;
        }
        @media print {
    .btn-print {
        display: none !important;
    }
}

    </style>
</head>
<body>
    <div class="fiche">
        <h2>Fiche d'Inscription</h2>
        <h3 style="font-weight:bold" align="center">NSILU MATONDO</h3>
        <p><strong>Matricule :</strong> <?= $etudiant['matricule'] ?></p>
        <p><strong>Nom complet :</strong> <?= $etudiant['nom'] . ' ' . $etudiant['postnom'] . ' ' . $etudiant['prenom'] ?></p>
        <p><strong>Sexe :</strong> <?= $etudiant['sexe'] ?></p>
        <p><strong>Téléphone :</strong> <?= $etudiant['tel'] ?></p>
        <p><strong>Adresse :</strong> <?= $etudiant['adresse'] ?></p>
        <p><strong>Promotion :</strong> <?= $etudiant['date_embauche'] ?></p>
        <p><strong>Option :</strong> <?= $etudiant['fonction'] ?></p>

        <button class="btn btn-primary btn-print" onclick="window.print()">Imprimer la fiche</button>
    </div>
</body>
</html>
