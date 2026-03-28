<?php
session_start();
require 'config.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Vérification de l’ID
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    header("Location: poste.php");
    exit;
}

$id = intval($_GET['id']);

// Récupération du poste
$stmt = $conn->prepare("SELECT * FROM poste WHERE ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$poste = $result->fetch_assoc();

if (!$poste) {
    die("Poste introuvable.");
}

$formErrors = [];
$successMessage = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $NomPoste = htmlspecialchars(trim($_POST['NomPoste'] ?? ''));
    $TypePoste = htmlspecialchars(trim($_POST['TypePoste'] ?? ''));
    $OBS = htmlspecialchars(trim($_POST['OBS'] ?? ''));
    $CRI = htmlspecialchars(trim($_POST['CRI'] ?? ''));

    // Validation
    if (empty($NomPoste)) $formErrors['NomPoste'] = "Le nom du poste est requis.";
    if (empty($TypePoste)) $formErrors['TypePoste'] = "Le type de réseau est requis.";

    // Vérification doublon si champs valides
    if (empty($formErrors)) {
        $check = $conn->prepare("SELECT ID FROM poste WHERE NomPoste = ? AND ID != ?");
        $check->bind_param("si", $NomPoste, $id);
        $check->execute();
        $checkResult = $check->get_result();

        if ($checkResult->num_rows > 0) {
            $formErrors['global'] = "⚠️ Ce nom de poste est déjà utilisé, quel que soit le type.";
        } else {
            $stmt = $conn->prepare("UPDATE poste SET NomPoste=?, TypePoste=?, OBS=?, CRI=? WHERE ID=?");
            $stmt->bind_param("ssssi", $NomPoste, $TypePoste, $OBS, $CRI, $id);

            if ($stmt->execute()) {
                $_SESSION['success_message'] = "✅ Poste mis à jour avec succès.";
                header("Location: poste.php");
                exit;
            } else {
                $formErrors['global'] = "Une erreur est survenue lors de la mise à jour.";
            }
        }
    }

    // Mise à jour des valeurs affichées dans le formulaire
    $poste['NomPoste'] = $NomPoste;
    $poste['TypePoste'] = $TypePoste;
    $poste['OBS'] = $OBS;
    $poste['CRI'] = $CRI;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Poste | Gestion Télécom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1);
        }
        .card-header {
            background-color: #2c3e50;
            color: white;
        }
        .required::after {
            content: " *";
            color: red;
        }
        .form-control:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 0 0.25rem rgba(44, 62, 80, 0.25);
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header py-3">
                    <h2 class="h5 mb-0"><i class="bi bi-pencil-square me-2"></i>Modifier un poste</h2>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($formErrors['global'])): ?>
                        <div class="alert alert-danger"><?= $formErrors['global'] ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <!-- Nom Poste -->
                        <div class="mb-3">
                            <label for="NomPoste" class="form-label required">Nom du poste</label>
                            <input type="text" class="form-control <?= isset($formErrors['NomPoste']) ? 'is-invalid' : '' ?>" name="NomPoste" id="NomPoste" value="<?= htmlspecialchars($poste['NomPoste']) ?>" required>
                            <?php if (isset($formErrors['NomPoste'])): ?>
                                <div class="invalid-feedback"><?= $formErrors['NomPoste'] ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Type Réseau -->
                        <div class="mb-3">
                            <label for="TypePoste" class="form-label required">Type de réseau</label>
                            <input type="text" class="form-control <?= isset($formErrors['TypePoste']) ? 'is-invalid' : '' ?>" name="TypePoste" id="TypePoste" value="<?= htmlspecialchars($poste['TypePoste']) ?>" required>
                            <?php if (isset($formErrors['TypePoste'])): ?>
                                <div class="invalid-feedback"><?= $formErrors['TypePoste'] ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Observations -->
                        <div class="mb-3">
                            <label for="OBS" class="form-label">Observations</label>
                            <textarea class="form-control" name="OBS" id="OBS" rows="3"><?= htmlspecialchars($poste['OBS']) ?></textarea>
                        </div>

                        <!-- Criticité -->
                        <div class="mb-3">
                            <label for="CRI" class="form-label">Criticité</label>
                            <input type="text" class="form-control" name="CRI" id="CRI" value="<?= htmlspecialchars($poste['CRI']) ?>">
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-between pt-3">
                        <a href="index.php?page=postes" class="btn btn-secondary">Retour</a>





                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelector('form').addEventListener('submit', function () {
        const btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Enregistrement...';
    });
</script>
</body>
</html>
