<?php
require '../bdd/connexion.php';
require './fpdf/fpdf.php';

$mot1 = $_GET['mot1'] ?? '';
$dateDebut = $_GET['date_debut'] ?? '';
$dateFin = $_GET['date_fin'] ?? '';

// Construction des filtres SQL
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

// Création du PDF
$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Liste des élèves inscrits'), 0, 1, 'C');

if (!empty($mot1) || (!empty($dateDebut) && !empty($dateFin))) {
    $filtres = "Filtres : ";
    if (!empty($mot1)) $filtres .= " Matricule contient '$mot1'.";
    if (!empty($dateDebut) && !empty($dateFin)) $filtres .= " Du $dateDebut au $dateFin.";
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 7, utf8_decode($filtres), 0, 1, 'C');
}

$pdf->Ln(5);

// En-tête du tableau
$pdf->SetFont('Arial', 'B', 9);
$header = ['Matricule', 'Nom', 'Postnom', 'Prénom', 'Sexe', 'Téléphone', 'Adresse', 'Classe', 'Fonction', 'Date'];
$widths = [30, 25, 25, 25, 12, 28, 40, 20, 30, 30];

for ($i = 0; $i < count($header); $i++) {
    $pdf->Cell($widths[$i], 8, utf8_decode($header[$i]), 1, 0, 'C');
}
$pdf->Ln();

// Données
$pdf->SetFont('Arial', '', 9);
while ($row = $stmt->fetch()) {
    $pdf->Cell($widths[0], 8, utf8_decode($row['matricule']), 1);
    $pdf->Cell($widths[1], 8, utf8_decode($row['nom']), 1);
    $pdf->Cell($widths[2], 8, utf8_decode($row['postnom']), 1);
    $pdf->Cell($widths[3], 8, utf8_decode($row['prenom']), 1);
    $pdf->Cell($widths[4], 8, utf8_decode($row['sexe']), 1);
    $pdf->Cell($widths[5], 8, utf8_decode($row['tel']), 1);
    $pdf->Cell($widths[6], 8, utf8_decode(substr($row['adresse'], 0, 45)), 1);
    $pdf->Cell($widths[7], 8, utf8_decode($row['date_embauche']), 1);
    $pdf->Cell($widths[8], 8, utf8_decode($row['fonction']), 1);
    $pdf->Cell($widths[9], 8, utf8_decode(date('d/m/Y', strtotime($row['date']))), 1);
    $pdf->Ln();
}

$pdf->Output('I', 'liste_eleves.pdf');
exit;
