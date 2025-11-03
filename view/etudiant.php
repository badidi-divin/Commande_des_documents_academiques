<?php 
session_start(); 
include '../bdd/connexion.php'; 

$mot1 = isset($_GET['mot1']) ? $_GET['mot1'] : '';
$dateDebut = isset($_GET['date_debut']) ? $_GET['date_debut'] : '';
$dateFin = isset($_GET['date_fin']) ? $_GET['date_fin'] : '';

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
} elseif (!empty($dateDebut)) {
    $conditions[] = "DATE(date) >= ?";
    $params[] = $dateDebut;
} elseif (!empty($dateFin)) {
    $conditions[] = "DATE(date) <= ?";
    $params[] = $dateFin;
}

$sql = "SELECT * FROM personnels";
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$resultat = $stmt;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des inscriptions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f8;
        }

        .wrapper {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        .sidebar {
            width: 250px;
            background-color: #002147;
            color: white;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
        }

        .sidebar .nav-link {
            color: #d1d1d1;
            padding: 10px 20px;
            text-decoration: none;
            transition: 0.3s;
            border-radius: 5px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #FFD700;
            color: #002147;
        }

        .main-content {
            flex-grow: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .card-header {
            background-color: #002147;
            color: #FFD700;
            font-weight: bold;
            text-transform: uppercase;
        }

        h3 {
            color: #002147;
            font-weight: bold;
        }

        .btn-icon i {
            margin-right: 5px;
        }

        .table thead th {
            background-color: #e9ecef;
            color: #002147;
            font-weight: bold;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .table td a.text-primary {
            font-weight: 500;
        }

        .btn-sm {
            border-radius: 8px;
            font-size: 14px;
        }

        .form-control {
            border-radius: 8px;
        }

        .btn-primary {
            background-color: #002147;
            border: none;
        }

        .btn-primary:hover {
            background-color: #004080;
        }

        .btn-success {
            background-color: #007e33;
            border: none;
        }

        .btn-success:hover {
            background-color: #006528;
        }

        .btn-danger {
            background-color: #c8102e;
            border: none;
        }

        .btn-danger:hover {
            background-color: #a50c25;
        }

        .btn-warning {
            background-color: #ffc107;
            border: none;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .text-muted {
            font-size: 0.9rem;
        }

        .form-section .btn {
            margin-right: 10px;
        }
        <style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', sans-serif;
        background-color: #f4f6f8;
    }

    .wrapper {
        display: flex;
        min-height: 100vh;
        overflow: hidden;
    }

    .sidebar {
        width: 250px;
        background-color: #002147;
        color: white;
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        padding: 20px;
        position: fixed;
        top: 0;
        bottom: 0;
        left: 0;
        overflow-y: auto;
    }

    .sidebar .nav-link {
        color: #d1d1d1;
        padding: 10px 20px;
        text-decoration: none;
        transition: 0.3s;
        border-radius: 5px;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        background-color: #FFD700;
        color: #002147;
    }

    .main-content {
        margin-left: 250px; /* largeur de la sidebar */
        padding: 30px;
        width: calc(100% - 250px);
        overflow-y: auto;
    }

    .card-header {
        background-color: #002147;
        color: #FFD700;
        font-weight: bold;
        text-transform: uppercase;
    }

    h3 {
        color: #002147;
        font-weight: bold;
    }

    .btn-icon i {
        margin-right: 5px;
    }

    .table thead th {
        background-color: #e9ecef;
        color: #002147;
        font-weight: bold;
    }

    .table td, .table th {
        vertical-align: middle;
    }

    .form-control {
        border-radius: 8px;
    }

    .btn-sm {
        border-radius: 8px;
        font-size: 14px;
    }

    .btn-primary {
        background-color: #002147;
        border: none;
    }

    .btn-primary:hover {
        background-color: #004080;
    }

    .btn-success {
        background-color: #007e33;
        border: none;
    }

    .btn-success:hover {
        background-color: #006528;
    }

    .btn-danger {
        background-color: #c8102e;
        border: none;
    }

    .btn-danger:hover {
        background-color: #a50c25;
    }

    .btn-warning {
        background-color: #ffc107;
        border: none;
    }

    .btn-warning:hover {
        background-color: #e0a800;
    }

    .form-section .btn {
        margin-right: 10px;
    }

    .text-muted {
        font-size: 0.9rem;
    }

    /* Responsive pour petits écrans */
    @media (max-width: 768px) {
        .sidebar {
            position: relative;
            width: 100%;
            height: auto;
        }
        .main-content {
            margin-left: 0;
            width: 100%;
        }
    }
</style>


</head>
<body>
<div class="wrapper">
    <!-- Sidebar -->
  <div class="sidebar">
    <div>
        <h4>GESTION DES INSCRIPTIONS</h4>
        <ul class="nav flex-column">
            <li>
                <a href="tableau-de-bord.php" class="nav-link <?= $pageActive === 'tableau-de-bord.php' ? 'active' : '' ?>">
                    <i class="bi bi-house-door"></i> Accueil
                </a>
            </li>
            <li>
                <a href="etudiant.php" class="nav-link <?= $pageActive === 'etudiant.php' ? 'active' : '' ?>">
                    <i class="bi bi-people"></i> Élèves inscrits
                </a>
            </li>
        </ul>
    </div>

    <a class="nav-link logout" href="logout.php">
        <i class="bi bi-box-arrow-right"></i> Déconnexion (<?= htmlspecialchars($_SESSION['nom']) ?>)
    </a>
</div>

    <!-- Main Content -->
    <div class="main-content">
        <h3 class="mb-4">📋 Liste des Élèves Inscrits</h3>

        <div class="card mb-4">
            <div class="card-header">🔍 Recherche & Actions</div>
            <div class="card-body">
               <form method="get" class="row g-2 align-items-center form-section">
    <div class="col-md-3">
        <input type="text" name="mot1" class="form-control" placeholder="Matricule..." value="<?= htmlspecialchars($mot1 ?? '') ?>">
    </div>

    <div class="col-md-2">
        <input type="date" name="date_debut" class="form-control" value="<?= htmlspecialchars($_GET['date_debut'] ?? '') ?>">
    </div>

    <div class="col-md-2">
        <input type="date" name="date_fin" class="form-control" value="<?= htmlspecialchars($_GET['date_fin'] ?? '') ?>">
    </div>

    <div class="col-auto">
        <button type="submit" class="btn btn-success btn-icon">
            <i class="bi bi-search"></i> Rechercher
        </button>
    </div>
    <div class="col-auto">
    <a href="export-pdf.php?mot1=<?= urlencode($mot1) ?>&date_debut=<?= urlencode($dateDebut) ?>&date_fin=<?= urlencode($dateFin) ?>" class="btn btn-outline-danger btn-icon" target="_blank">
        <i class="bi bi-file-earmark-pdf"></i> PDF
    </a>
</div>
<div class="col-auto">
    <a href="export-excel.php?mot1=<?= urlencode($mot1) ?>&date_debut=<?= urlencode($dateDebut) ?>&date_fin=<?= urlencode($dateFin) ?>" class="btn btn-outline-success btn-icon" target="_blank">
        <i class="bi bi-file-earmark-excel"></i> Excel
    </a>
</div>

    
    <div class="col-auto">
        <a href="ajout-Etudiant.php" class="btn btn-primary btn-icon">
            <i class="bi bi-plus-circle"></i> Ajouter
        </a>
    </div>
    
   
</form>

            </div>
        </div>

        <!-- Tableau -->
        <div class="card">
            <div class="card-header">👨‍🎓 Liste des Élèves</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Nom complet</th>
                            <th>Sexe</th>
                            <th>Téléphone</th>
                            <th>Adresse</th>
                            <th>Classe</th>
                            <th>Options</th>
                            <th>Photo</th>
                            <th>Documents</th>
                            <th>Date</th>
                            <th colspan="2" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($et = $resultat->fetch()) { 
                            $docs = $pdo->prepare("SELECT chemin_fichier FROM fichiers_documents WHERE id_personnel = ?");
                            $docs->execute([$et['id']]);
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($et['matricule']) ?></td>
                                <td><?= htmlspecialchars($et['nom'] . ' ' . $et['postnom'] . ' ' . $et['prenom']) ?></td>
                                <td><?= htmlspecialchars($et['sexe']) ?></td>
                                <td><?= htmlspecialchars($et['tel']) ?></td>
                                <td><?= htmlspecialchars($et['adresse']) ?></td>
                                <td><?= htmlspecialchars($et['date_embauche']) ?></td>
                                <td><?= htmlspecialchars($et['fonction']) ?></td>
                                <td>
                                    <?php if (!empty($et['photo_passeport'])): ?>
                                        <a href="../uploads/photos/<?= htmlspecialchars($et['photo_passeport']) ?>" target="_blank">
                                            <img src="../uploads/photos/<?= htmlspecialchars($et['photo_passeport']) ?>" alt="Photo" width="50" height="50" style="object-fit: cover; border-radius: 5px;">
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Aucune</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($docs->rowCount() > 0): ?>
                                        <?php foreach ($docs as $doc): ?>
                                            <a href="./<?= htmlspecialchars($doc['chemin_fichier']) ?>" target="_blank" class="d-block text-primary">📄 Document</a>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="text-muted">Aucun</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($et['date']) ?></td>
                                <td class="text-center">
                                    <a href="editer-personnel.php?id=<?= urlencode($et['matricule']) ?>" class="btn btn-warning btn-sm btn-icon">
                                        <i class="bi bi-pencil-square"></i> Éditer
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a onclick="return confirm('Confirmer la suppression ?');" href="../model/supprimer-personnel.php?id=<?= urlencode($et['matricule']) ?>" class="btn btn-danger btn-sm btn-icon">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if ($resultat->rowCount() === 0): ?>
                            <tr>
                                <td colspan="12" class="text-center text-muted">Aucun élève trouvé.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
