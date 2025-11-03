<?php
    session_start();
    require_once '../bdd/connexion.php';

function genererNumeroDemande($pdo) {
    $prefix = 'REQ' . date('Ymd'); // REQ + AAAAMMJJ
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM demande_documents WHERE numero_demande LIKE ?");
    $stmt->execute([$prefix . '%']);
    $count = $stmt->fetchColumn() + 1;

    return $prefix . str_pad($count, 4, '0', STR_PAD_LEFT);
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = genererNumeroDemande($pdo);
    $nom = $_POST['nom'];
    $postnom = $_POST['postnom'];
    $prenom = $_POST['prenom'];
    $sexe = $_POST['sexe'];
    $matricule = $_POST['matricule'];
    $telephone = $_POST['tel'];
    $email = $_POST['email'];

    $documents = isset($_POST['documents']) ? implode(', ', $_POST['documents']) : '';
    $promotions = isset($_POST['promotions']) ? implode(', ', $_POST['promotions']) : '';
    $autres_documents = $_POST['autres_documents'] ?? '';

    // Gestion des fichiers
    $photoPath = '';
    $docsPaths = [];

    // Upload de la photo
    if (isset($_FILES['photo_passeport']) && $_FILES['photo_passeport']['error'] === 0) {
        $ext = pathinfo($_FILES['photo_passeport']['name'], PATHINFO_EXTENSION);
        $photoPath = 'uploads/photos/' . uniqid('photo_') . '.' . $ext;
        move_uploaded_file($_FILES['photo_passeport']['tmp_name'], $photoPath);
    }

    // Upload des PDF
    if (!empty($_FILES['documents_reussite']['name'][0])) {
        foreach ($_FILES['documents_reussite']['tmp_name'] as $index => $tmpName) {
            if ($_FILES['documents_reussite']['error'][$index] === 0) {
                $ext = pathinfo($_FILES['documents_reussite']['name'][$index], PATHINFO_EXTENSION);
                $path = 'uploads/justificatifs/' . uniqid('doc_') . '.' . $ext;
                move_uploaded_file($tmpName, $path);
                $docsPaths[] = $path;
            }
        }
    }

    // Insertion dans la base
    $stmt = $pdo->prepare("INSERT INTO demande_documents (
        numero_demande, nom, postnom, prenom, sexe, matricule, telephone, email,
        documents_demandes, promotions, autres_documents,
        photo_passeport, fichiers_justificatifs
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $result = $stmt->execute([
        $numero, $nom, $postnom, $prenom, $sexe, $matricule, $telephone, $email,
        $documents, $promotions, $autres_documents,
        $photoPath, json_encode($docsPaths)
    ]);

    if ($result) {
        $_SESSION['numero_demande_soumis'] = $numero;
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo "Une erreur est survenue.";
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commande des documents - ISPT-KIN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        header {
            background-color: #002147;
            color: white;
            padding: 30px 0;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        header h1 {
            font-size: 2rem;
            font-weight: bold;
        }

        header p {
            margin: 5px 0 0;
            font-size: 1rem;
            color: #cfd8dc;
        }

        .form-section {
            padding: 60px 20px;
            background-color: #ffffff;
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .form-container h3 {
            text-align: center;
            margin-bottom: 30px;
            color: #002147;
        }

        .form-label {
            font-weight: 500;
        }

        .btn-primary {
            background-color: #002147;
            border: none;
        }

        .btn-primary:hover {
            background-color: #c8102e;
        }

        .form-error {
            margin-top: 15px;
            color: red;
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 20px;
            background-color: #002147;
            color: white;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header class="bg-primary text-white py-4 shadow">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
        <div class="text-center text-md-start">
            <h1 class="h3 mb-1">
                <i class="bi bi-mortarboard-fill me-2"></i> ISPT-KIN
            </h1>
            <p class="mb-0 small">Plateforme de commande de documents académiques</p>
        </div>
        <div class="mt-3 mt-md-0 text-center text-md-end">
            <a href="suivie-demande.php" class="btn btn-outline-light btn-sm me-2">
                <i class="bi bi-search"></i> Suivre sa demande
            </a>
            <a href="connexion.php" class="btn btn-light btn-sm">
                <i class="bi bi-lock"></i> Connexion Admin
            </a>
        </div>
    </div>
</header>


<!-- FORMULAIRE -->
<section class="form-section">
    <div class="form-container">
        <h3 class="text-center mb-3">
    <i class="bi bi-journal-text me-2"></i> Formulaire de Commande de Documents Académiques
</h3>
<p class="text-center text-muted mb-4">
    Veuillez remplir soigneusement ce formulaire pour effectuer votre demande de documents tels que diplôme, attestation, relevés de cotes, etc. <br>
    Assurez-vous d’avoir vos pièces justificatives et votre photo passeport prêtes avant de soumettre.
</p>

        <form method="post" action="" enctype="multipart/form-data">
            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger mt-3">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Post-nom</label>
                    <input type="text" name="postnom" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Prénom</label>
                <input type="text" name="prenom" class="form-control" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Sexe</label>
                    <select name="sexe" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        <option value="M">Masculin</option>
                        <option value="F">Féminin</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Matricule</label>
                    <input type="text" name="matricule" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Téléphone</label>
                    <input type="tel" name="tel" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Adresse Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Documents à commander</label><br>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="documents[]" value="Diplôme de Graduat (Ancien Système)">
                    <label class="form-check-label">Diplôme de Graduat (Ancien Système)</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="documents[]" value="Diplôme de Licence (Ancien + Nouveau Système)">
                    <label class="form-check-label">Diplôme de Licence (Ancien + Nouveau Système)</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="documents[]" value="Attestation de Fréquentation de Graduat">
                    <label class="form-check-label">Attestation de Fréquentation de Graduat</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="documents[]" value="Attestation de Fréquentation de Licence">
                    <label class="form-check-label">Attestation de Fréquentation de Licence</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="documents[]" value="Relevés de Cotes">
                    <label class="form-check-label">Relevés de Cotes</label>
                </div>
                <div class="form-check mt-2">
                    <label class="form-label">Autres Documents Spécifiques :</label>
                    <input type="text" name="autres_documents" class="form-control" placeholder="Ex: Attestation de stage, etc.">
                </div>
            </div>

         <div class="mb-3">
            <label class="form-label">Promotions concernées</label>
            <select name="promotions[]" class="form-select" multiple required>
                <option value="G3 Ancien Système">G3 Ancien Système</option>
                <option value="L2 Ancien Système">L2 Ancien Système</option>
                <option value="L3 LMD">L4 Système LMD</option>
            </select>
            <small class="form-text text-muted">Maintenez Ctrl (ou Cmd sur Mac) pour sélectionner plusieurs promotions.</small>
        </div>


            <div class="mb-3">
                <label class="form-label">Photo Passeport</label>
                <input type="file" name="photo_passeport" accept=".jpg,.jpeg,.png" class="form-control" required>
                <small class="form-text text-muted">Formats autorisés : JPG, JPEG, PNG</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Preuves de réussite (bulletins, certificats...)</label>
                <input type="file" name="documents_reussite[]" accept="application/pdf" class="form-control" multiple required>
                <small class="form-text text-muted">Téléverser les documents PDF uniquement</small>
            </div>

            <div class="d-grid mt-3">
                <button type="submit" class="btn btn-primary" name="formconnect">
                    <i class="bi bi-check-circle-fill"></i> Envoyer la commande
                </button>
            </div>
        </form>
    </div>
</section>


<!-- FOOTER -->
<footer>
    &copy; <?= date('Y') ?> ISPT-KIN
</footer>
<!-- Modale de confirmation -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="confirmationModalLabel"><i class="bi bi-check-circle-fill"></i> Demande envoyée</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body text-center">
        <p>Votre demande a été envoyée avec succès !</p>
        <p>Voici votre <strong>numéro de suivi</strong> :</p>
        <div class="input-group mb-3">
          <input type="text" class="form-control text-center fw-bold" id="numeroDemandeInput" readonly>
          <button class="btn btn-outline-secondary" type="button" onclick="copierNumero()">Copier</button>
        </div>
        <div id="copySuccess" class="text-success small" style="display:none;">Numéro copié !</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>

<script>
function showConfirmationModal(numero) {
    document.getElementById('numeroDemandeInput').value = numero;
    let modal = new bootstrap.Modal(document.getElementById('confirmationModal'));
    modal.show();
}

function copierNumero() {
    const input = document.getElementById("numeroDemandeInput");
    input.select();
    input.setSelectionRange(0, 99999); // Mobile
    document.execCommand("copy");

    document.getElementById("copySuccess").style.display = "block";
}
</script>
<?php if (isset($_SESSION['numero_demande_soumis'])): ?>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        showConfirmationModal("<?= $_SESSION['numero_demande_soumis'] ?>");
    });
</script>
<?php unset($_SESSION['numero_demande_soumis']); ?>
<?php endif; ?>

</body>
</html>
