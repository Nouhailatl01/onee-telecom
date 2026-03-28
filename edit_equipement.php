<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'config.php';

// Vérification ID équipement à modifier
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    header("Location: equipements.php");
    exit;
}

// Récupérer les données actuelles de l'équipement
$stmt = $conn->prepare("SELECT * FROM equipements WHERE ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$equipement = $result->fetch_assoc();
if (!$equipement) {
    die("Équipement non trouvé");
}

$formErrors = [];
$successMessage = '';
$globalError = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $typeEquip = trim($_POST['TypeEquip'] ?? '');
    $equipementName = trim($_POST['Equipement'] ?? '');
    $version = trim($_POST['Version'] ?? '');
    $photo = trim($_POST['Photo'] ?? '');
    $obs = trim($_POST['OBS'] ?? '');

    // Validation
    if ($typeEquip === '') {
        $formErrors['TypeEquip'] = "Le type d'équipement est requis";
    } elseif (strlen($typeEquip) > 50) {
        $formErrors['TypeEquip'] = "Le type d'équipement ne doit pas dépasser 50 caractères";
    }

    if ($equipementName === '') {
        $formErrors['Equipement'] = "Le nom de l'équipement est requis";
    }

    if ($version !== '' && strlen($version) > 50) {
        $formErrors['Version'] = "La version ne doit pas dépasser 50 caractères";
    }

    if ($photo !== '' && !filter_var($photo, FILTER_VALIDATE_URL)) {
        $formErrors['Photo'] = "L'URL de la photo n'est pas valide";
    }

    // Vérification de doublon (Type + Nom + Version)
    if (empty($formErrors)) {
        $stmtCheck = $conn->prepare("SELECT ID FROM equipements WHERE TypeEquip = ? AND Equipement = ? AND Version = ? AND ID != ?");
        $stmtCheck->bind_param("sssi", $typeEquip, $equipementName, $version, $id);
        $stmtCheck->execute();
        $resultCheck = $stmtCheck->get_result();
        if ($resultCheck->num_rows > 0) {
            $globalError = "⚠️ Un équipement avec ce type, ce nom et cette version existe déjà.";
        }
    }

    // Mise à jour
    if (empty($formErrors) && !$globalError) {
        $stmt = $conn->prepare("UPDATE equipements SET TypeEquip = ?, Equipement = ?, Version = ?, Photo = ?, OBS = ? WHERE ID = ?");
        $stmt->bind_param("sssssi", $typeEquip, $equipementName, $version, $photo, $obs, $id);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "L'équipement a été mis à jour avec succès.";
            header("Location: equipements.php");
            exit;
        } else {
            $globalError = "Une erreur est survenue lors de la mise à jour.";
        }
    }
} else {
    $typeEquip = $equipement['TypeEquip'];
    $equipementName = $equipement['Equipement'];
    $version = $equipement['Version'];
    $photo = $equipement['Photo'];
    $obs = $equipement['OBS'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Modifier Équipement | Gestion Parc</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #f8f9fa;
            --success-color: #28a745;
            --danger-color: #dc3545;
        }
        body {
            background-color: var(--secondary-color);
            font-family: 'Segoe UI', system-ui, sans-serif;
            padding-top: 2rem;
        }
        .card {
            max-width: 800px;
            margin: 0 auto;
            border: none;
            border-radius: 10px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(44, 62, 80, 0.25);
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-primary:hover {
            background-color: #1a252f;
            border-color: #1a252f;
        }
        .img-preview {
            max-height: 150px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 5px;
            background: white;
        }
        .required-field::after {
            content: " *";
            color: var(--danger-color);
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="card">
        <div class="card-header py-3">
            <h2 class="h5 mb-0"><i class="bi bi-pencil-square me-2"></i>Modifier l'équipement</h2>
        </div>
        <div class="card-body p-4">
            <?php if (!empty($globalError)): ?>
                <div class="alert alert-danger text-center">
                    <?= htmlspecialchars($globalError) ?>
                </div>
            <?php endif; ?>

            <form method="post" novalidate>
                <!-- Type Equipement -->
                <div class="mb-4">
                    <label for="TypeEquip" class="form-label required-field">Type d'équipement</label>
                    <input type="text" class="form-control <?= isset($formErrors['TypeEquip']) ? 'is-invalid' : '' ?>"
                           id="TypeEquip" name="TypeEquip"
                           value="<?= htmlspecialchars($typeEquip ?? '') ?>" required maxlength="50" />
                    <?php if (isset($formErrors['TypeEquip'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($formErrors['TypeEquip']) ?></div>
                    <?php endif; ?>
                </div>

                <!-- Nom Equipement -->
                <div class="mb-4">
                    <label for="Equipement" class="form-label required-field">Nom de l'équipement</label>
                    <input type="text" class="form-control <?= isset($formErrors['Equipement']) ? 'is-invalid' : '' ?>"
                           id="Equipement" name="Equipement"
                           value="<?= htmlspecialchars($equipementName ?? '') ?>" required />
                    <?php if (isset($formErrors['Equipement'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($formErrors['Equipement']) ?></div>
                    <?php endif; ?>
                </div>

                <!-- Version -->
                <div class="mb-4">
                    <label for="Version" class="form-label">Version</label>
                    <input type="text" class="form-control <?= isset($formErrors['Version']) ? 'is-invalid' : '' ?>"
                           id="Version" name="Version"
                           value="<?= htmlspecialchars($version ?? '') ?>" maxlength="50" />
                    <?php if (isset($formErrors['Version'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($formErrors['Version']) ?></div>
                    <?php endif; ?>
                </div>

                <!-- Photo -->
                <div class="mb-4">
                    <label for="Photo" class="form-label">Photo (URL)</label>
                    <input type="url" class="form-control <?= isset($formErrors['Photo']) ? 'is-invalid' : '' ?>"
                           id="Photo" name="Photo" value="<?= htmlspecialchars($photo ?? '') ?>" />
                    <?php if (isset($formErrors['Photo'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($formErrors['Photo']) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($photo)): ?>
                        <div class="mt-2">
                            <img src="<?= htmlspecialchars($photo) ?>" alt="Photo de l'équipement" class="img-preview" onerror="this.style.display='none'" />
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Observations -->
                <div class="mb-4">
                    <label for="OBS" class="form-label">Observations</label>
                    <textarea class="form-control" id="OBS" name="OBS" rows="4"><?= htmlspecialchars($obs ?? '') ?></textarea>
                </div>

                <div class="d-flex justify-content-between pt-3">
                <button type="button" class="btn btn-secondary" onclick="history.back()">Retour</button>
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelector('form').addEventListener('submit', function () {
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            Enregistrement...
        `;
    });
</script>
</body>
</html>
