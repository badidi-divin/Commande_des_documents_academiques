<?php
require_once '../bdd/connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $statut = $_POST['statut'] ?? null;

    if ($id && in_array($statut, ['Traité', 'Rejeté', 'En attente'])) {
        $stmt = $pdo->prepare("UPDATE demande_documents SET statut = ? WHERE id = ?");
        $stmt->execute([$statut, $id]);
    }
}
?>
