<?php
require_once '../bdd/connexion.php';

// Récupération des filtres
$dateDebut = $_GET['date_debut'] ?? '';
$dateFin = $_GET['date_fin'] ?? '';
$statut = $_GET['statut'] ?? '';

// Construction de la requête SQL
$where = [];
$params = [];

if (!empty($dateDebut) && !empty($dateFin)) {
    $where[] = "DATE(date_demande) BETWEEN ? AND ?";
    $params[] = $dateDebut;
    $params[] = $dateFin;
}

if (!empty($statut)) {
    $where[] = "statut = ?";
    $params[] = $statut;
}

$sql = "SELECT * FROM demande_documents";
if ($where) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY date_demande DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$demandes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Impression des demandes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
            table { font-size: 11px; }
        }

        body {
            padding: 30px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .table th, .table td {
            font-size: 13px;
            vertical-align: middle;
        }

        .badge {
            font-size: 0.7rem;
        }
    </style>
</head>
<body>

<h2>Liste des Demandes de Documents</h2>

<!-- Bouton imprimer -->
<div class="mb-3 no-print text-end">
    <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Imprimer</button>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Numéro</th>
            <th>Nom</th>
            <th>Matricule</th>
            <th>Téléphone</th>
            <th>Email</th>
            <th>Documents</th>
            <th>Promotions</th>
            <th>Date</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($demandes as $i => $d): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($d['numero_demande']) ?></td>
            <td><?= htmlspecialchars($d['nom'] . ' ' . $d['postnom'] . ' ' . $d['prenom']) ?></td>
            <td><?= htmlspecialchars($d['matricule']) ?></td>
            <td><?= htmlspecialchars($d['telephone']) ?></td>
            <td><?= htmlspecialchars($d['email']) ?></td>
            <td><?= htmlspecialchars($d['documents_demandes']) ?></td>
            <td><?= htmlspecialchars($d['promotions']) ?></td>
            <td><?= date('d/m/Y', strtotime($d['date_demande'])) ?></td>
            <td><span class="badge bg-<?= match($d['statut']) {
                'Traité' => 'success',
                'Rejeté' => 'danger',
                'En attente' => 'warning',
                default => 'secondary'
            } ?>"><?= $d['statut'] ?></span></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
