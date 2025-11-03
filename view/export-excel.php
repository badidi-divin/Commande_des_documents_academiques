<?php
require '../bdd/connexion.php';

$mot1 = $_GET['mot1'] ?? '';
$dateDebut = $_GET['date_debut'] ?? '';
$dateFin = $_GET['date_fin'] ?? '';

$conditions = [];
$params = [];

if (!empty($mot1)) {
    $conditions[] = "matricule LIKE ?";
    $params[] = "%$mot1%";
}
if (!empty($dateDebut) && !empty($dateFin)) {
    $conditions[] = "DATE(date) BETWEEN ? AND ?";
    $params[] = $dateDebut;
    $params[] = $dateFin;
}

$sql = "SELECT * FROM personnels";
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

// Définir les en-têtes HTTP pour forcer le téléchargement CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="eleves_filtres.csv"');

// Ouvrir la sortie en écriture
$output = fopen('php://output', 'w');

// Écrire l'en-tête du tableau
fputcsv($output, [
    'Matricule', 'Nom', 'Postnom', 'Prénom', 'Sexe', 
    'Téléphone', 'Adresse', 'Classe', 'Fonction', 'Date'
]);

// Écrire les lignes du tableau
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $row['matricule'],
        $row['nom'],
        $row['postnom'],
        $row['prenom'],
        $row['sexe'],
        $row['tel'],
        $row['adresse'],
        $row['date_embauche'],
        $row['fonction'],
        $row['date']
    ]);
}

fclose($output);
exit;
