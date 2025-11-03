<?php
session_start();
require_once '../bdd/connexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = $_POST['numero_demande'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("SELECT * FROM demande_documents WHERE numero_demande = ? AND email = ?");
    $stmt->execute([$numero, $email]);
    $demande = $stmt->fetch();

    if ($demande) {
        $_SESSION['suivi'] = $demande['numero_demande'];
        header('Location: espace-suivi.php');
        exit;
    } else {
        $error = "Numéro ou email invalide.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suivi de demande</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-header bg-primary text-white text-center">
            <h5><i class="bi bi-search"></i> Suivre votre demande</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label for="numero_demande" class="form-label">Numéro de la demande</label>
                    <input type="text" name="numero_demande" id="numero_demande" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse email</label>
                    <input type="email" name="email" id="email" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Consulter</button>
                <a href="ajout-Etudiant.php">Page d'accueil</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
