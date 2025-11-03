<?php
session_start();
require_once '../bdd/connexion.php';

if (!isset($_SESSION['nom'])) {
    header('location:../index.php');
    exit();
}

// Filtres
$dateDebut = $_GET['date_debut'] ?? '';
$dateFin = $_GET['date_fin'] ?? '';
$statut = $_GET['statut'] ?? '';

// Construction dynamique de la requête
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

$whereClause = '';
if (!empty($where)) {
    $whereClause = ' WHERE ' . implode(' AND ', $where);
}

// Requête SQL
$sql = "SELECT * FROM demande_documents $whereClause ORDER BY date_demande DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$demandes = $stmt->fetchAll();

// Statistiques globales
$statTotal = $pdo->query("SELECT COUNT(*) FROM demande_documents")->fetchColumn();
$statEnAttente = $pdo->query("SELECT COUNT(*) FROM demande_documents WHERE statut = 'En attente'")->fetchColumn();
$statTraitees = $pdo->query("SELECT COUNT(*) FROM demande_documents WHERE statut = 'Traité'")->fetchColumn();
$statRejetees = $pdo->query("SELECT COUNT(*) FROM demande_documents WHERE statut = 'Rejeté'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques - Demandes de documents</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f6fa;
            font-family: 'Segoe UI', sans-serif;
        }
        .sidebar {
            width: 250px;
            background-color: #002147;
            color: white;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px;
        }
        .content {
            margin-left: 250px;
            padding: 30px;
        }
        .dashboard-title {
            font-size: 24px;
            font-weight: bold;
            color: #002147;
        }
        .card-stat {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .filter-form {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.05);
        }
        .table th, .table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <?php include 'menu.php'; ?>
</div>

<div class="content">
    <h1 class="dashboard-title">Statistiques des demandes</h1>
        <!-- Formulaire de filtre -->

    <div class="row my-4">
        <div class="col-md-3">
            <div class="card-stat">
                <h5>Total</h5>
                <h3><?= $statTotal ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat">
                <h5>En attente</h5>
                <h3 class="text-warning"><?= $statEnAttente ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat">
                <h5>Traitées</h5>
                <h3 class="text-success"><?= $statTraitees ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat">
                <h5>Rejetées</h5>
                <h3 class="text-danger"><?= $statRejetees ?></h3>
            </div>
        </div>
    </div>

    <!-- Filtrage -->
    <form method="get" class="filter-form row g-3 align-items-end">
        <div class="col-md-3">
            <label for="date_debut">Date de début</label>
            <input type="date" class="form-control" name="date_debut" value="<?= htmlspecialchars($dateDebut) ?>">
        </div>
        <div class="col-md-3">
            <label for="date_fin">Date de fin</label>
            <input type="date" class="form-control" name="date_fin" value="<?= htmlspecialchars($dateFin) ?>">
        </div>
        <div class="col-md-3">
            <label for="statut">Statut</label>
            <select name="statut" class="form-select">
                <option value="">-- Tous --</option>
                <option value="En attente" <?= $statut == 'En attente' ? 'selected' : '' ?>>En attente</option>
                <option value="Traité" <?= $statut == 'Traité' ? 'selected' : '' ?>>Traité</option>
                <option value="Rejeté" <?= $statut == 'Rejeté' ? 'selected' : '' ?>>Rejeté</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100" type="submit"><i class="bi bi-search"></i> Rechercher</button>
        </div>
        <a href="impression.php?date_debut=<?= $dateDebut ?>&date_fin=<?= $dateFin ?>&statut=<?= $statut ?>" target="_blank" class="btn btn-outline-secondary">
            <i class="bi bi-printer"></i> Imprimer Résultats
        </a>
    </form>

    <!-- Tableau des demandes -->
    <div class="table-responsive bg-white p-3 rounded shadow-sm">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>N° Demande</th>
                    <th>Nom complet</th>
                    <th>Documents</th>
                    <th>Photos</th>
                    <th>Fichiers</th>
                    <th>Promotions</th>
                    <th>Statut</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($demandes) > 0): ?>
                    <?php foreach ($demandes as $demande): ?>
                        <tr>
                            <td><?= htmlspecialchars($demande['numero_demande']) ?></td>
                            <td><?= htmlspecialchars($demande['nom']) . ' ' . htmlspecialchars($demande['postnom']) . ' ' . htmlspecialchars($demande['prenom']) ?></td>
                            <td><?= htmlspecialchars($demande['documents_demandes']) ?></td>
                            <td>
                                <?php if (!empty($demande['photo_passeport'])): ?>
                                 <a target="_blank" href="<?= htmlspecialchars($demande['photo_passeport']) ?>"><img src="<?= htmlspecialchars($demande['photo_passeport']) ?>" alt="Photo" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;"></a>   
                                <?php else: ?>
                                    <span class="text-muted">Aucune</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php
                                    $docs = json_decode($demande['fichiers_justificatifs'], true);
                                    if (!empty($docs)):
                                        foreach ($docs as $doc):
                                ?>
                                    <a href="<?= htmlspecialchars($doc) ?>" target="_blank" class="btn btn-sm btn-outline-primary mb-1">
                                        <i class="bi bi-file-earmark-pdf"></i> Voir
                                    </a><br>
                                <?php
                                        endforeach;
                                    else:
                                        echo '<span class="text-muted">Aucun fichier</span>';
                                    endif;
                                ?>
                            </td>

                            <td><?= htmlspecialchars($demande['promotions']) ?></td>
                          <td>
                                <?php
                                $badge = match ($demande['statut']) {
                                    'Traité' => 'success',
                                    'Rejeté' => 'danger',
                                    'En attente' => 'warning',
                                    default => 'secondary'
                                };
                                ?>
                                <span class="badge bg-<?= $badge ?> statut-clickable" data-id="<?= $demande['id'] ?>" data-statut="<?= $demande['statut'] ?>" style="cursor: pointer;">
                                    <?= $demande['statut'] ?>
                                </span>
                                <select class="form-select form-select-sm d-none statut-select" data-id="<?= $demande['id'] ?>">
                                    <option <?= $demande['statut'] === 'En attente' ? 'selected' : '' ?>>En attente</option>
                                    <option <?= $demande['statut'] === 'Traité' ? 'selected' : '' ?>>Traité</option>
                                    <option <?= $demande['statut'] === 'Rejeté' ? 'selected' : '' ?>>Rejeté</option>
                                </select>
                            </td>

                            <td><?= date('d/m/Y', strtotime($demande['date_demande'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted">Aucune demande trouvée pour cette période.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <script>
document.querySelectorAll('.statut-clickable').forEach(span => {
    span.addEventListener('click', () => {
        const td = span.parentElement;
        const select = td.querySelector('.statut-select');
        span.classList.add('d-none');
        select.classList.remove('d-none');
    });
});

document.querySelectorAll('.statut-select').forEach(select => {
    select.addEventListener('change', () => {
        const id = select.dataset.id;
        const newStatut = select.value;

        fetch('update-statut.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${id}&statut=${newStatut}`
        })
        .then(res => res.text())
        .then(() => {
            const td = select.parentElement;
            const span = td.querySelector('.statut-clickable');
            span.textContent = newStatut;
            span.className = 'badge bg-' + {
                'Traité': 'success',
                'Rejeté': 'danger',
                'En attente': 'warning'
            }[newStatut];
            span.classList.add('statut-clickable');
            span.dataset.statut = newStatut;
            select.classList.add('d-none');
            span.classList.remove('d-none');
        });
    });
});
</script>

</div>
</body>
</html>
