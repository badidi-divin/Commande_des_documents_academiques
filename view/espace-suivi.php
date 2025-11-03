<?php
session_start();
require_once '../bdd/connexion.php';

if (!isset($_SESSION['suivi'])) {
    header('Location: suivie-demande.php');
    exit;
}

$numero = $_SESSION['suivi'];
$stmt = $pdo->prepare("SELECT * FROM demande_documents WHERE numero_demande = ?");
$stmt->execute([$numero]);
$demande = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace de suivi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h5><i class="bi bi-person-badge"></i> Suivi de votre demande - <?= htmlspecialchars($numero) ?></h5>
        </div>
        <div class="card-body">
            <p><strong>Nom :</strong> <?= htmlspecialchars($demande['nom']) ?> <?= htmlspecialchars($demande['postnom']) ?> <?= htmlspecialchars($demande['prenom']) ?></p>
            <p><strong>Email :</strong> <?= htmlspecialchars($demande['email']) ?></p>
            <p><strong>Documents demandés :</strong> <?= nl2br(htmlspecialchars($demande['documents_demandes'])) ?></p>
            <p><strong>Promotions :</strong> <?= nl2br(htmlspecialchars($demande['promotions'])) ?></p>
            <p><strong>Statut :</strong> <span class="badge bg-info"><?= htmlspecialchars($demande['statut']) ?></span></p>

            <?php if (!empty($demande['fichier_justificatif'])): ?>
                <div class="mt-3">
                    <a href="<?= htmlspecialchars($demande['fichier_justificatif']) ?>" class="btn btn-outline-primary" target="_blank">
                        <i class="bi bi-download"></i> Télécharger votre document
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="ajout-Etudiant.php" class="btn btn-secondary">Retour</a>
        <a href="logout-suivi.php" class="btn btn-danger">Déconnexion</a>
    </div>
</div>

</body>
</html>
