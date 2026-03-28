<?php
// Activation du rapport d'erreurs pour le débogage
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialisation et configuration
require_once 'config.php';
ob_start();

// Déclaration des variables avec initialisation
$formData = [
    'TypeEquip' => '',
    'Equipement' => '',
    'Version' => '',
    'Photo' => '',
    'OBS' => ''
];

$messages = [
    'success' => '',
    'error' => ''
];

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Nettoyage et validation des données
        $formData['TypeEquip'] = trim($_POST['TypeEquip'] ?? '');
        $formData['Equipement'] = trim($_POST['Equipement'] ?? '');
        $formData['Version'] = trim($_POST['Version'] ?? '');
        $formData['Photo'] = filter_var($_POST['Photo'] ?? '', FILTER_SANITIZE_URL);
        $formData['OBS'] = trim($_POST['OBS'] ?? '');

        // Validation des champs obligatoires (sans Version)
        if (empty($formData['TypeEquip']) || empty($formData['Equipement'])) {
            throw new Exception("Tous les champs marqués d'un astérisque (*) sont obligatoires");
        }

        // Validation longueur TypeEquip
        if (strlen($formData['TypeEquip']) > 50) {
            throw new Exception("Le type d'équipement ne doit pas dépasser 50 caractères");
        }

        // Validation longueur Version si remplie
        if (!empty($formData['Version']) && strlen($formData['Version']) > 50) {
            throw new Exception("La version ne doit pas dépasser 50 caractères");
        }

        // Vérification des doublons (prise en compte de Version vide)
        if (!empty($formData['Version'])) {
            $checkDupStmt = $conn->prepare("SELECT id FROM equipements WHERE TypeEquip = ? AND Equipement = ? AND Version = ?");
            $checkDupStmt->bind_param("sss", $formData['TypeEquip'], $formData['Equipement'], $formData['Version']);
        } else {
            $checkDupStmt = $conn->prepare("SELECT id FROM equipements WHERE TypeEquip = ? AND Equipement = ? AND (Version IS NULL OR Version = '')");
            $checkDupStmt->bind_param("ss", $formData['TypeEquip'], $formData['Equipement']);
        }

        $checkDupStmt->execute();
        $checkDupStmt->store_result();

        if ($checkDupStmt->num_rows > 0) {
            throw new Exception("❌ Cet équipement existe déjà avec ce type et ce nom" . (!empty($formData['Version']) ? " et cette version" : ""));
        }
        $checkDupStmt->close();

        // Préparation et exécution de la requête d'insertion
        $stmt = $conn->prepare("INSERT INTO equipements (TypeEquip, Equipement, Version, Photo, OBS) VALUES (?, ?, ?, ?, ?)");

        if (!$stmt) {
            throw new Exception("Erreur de préparation de la requête: " . $conn->error);
        }

        $stmt->bind_param("sssss",
            $formData['TypeEquip'],
            $formData['Equipement'],
            $formData['Version'],
            $formData['Photo'],
            $formData['OBS']
        );

        if ($stmt->execute()) {
            $messages['success'] = "✅ Équipement ajouté avec succès";
            // Réinitialisation du formulaire après succès
            $formData = array_map(function() { return ''; }, $formData);
        } else {
            throw new Exception("Erreur lors de l'enregistrement: " . $stmt->error);
        }
        $stmt->close();

    } catch (Exception $e) {
        $messages['error'] = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Ajouter un Équipement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #f8f9fa;
            --success-color: #198754;
            --error-color: #dc3545;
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
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .form-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .required-label::after {
            content: " *";
            color: var(--error-color);
        }

        .btn-submit {
            background-color: var(--success-color);
            border: none;
            padding: 0.5rem 1.5rem;
        }

        .btn-submit:hover {
            background-color: #157347;
            transform: translateY(-2px);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(44, 62, 80, 0.25);
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card p-4">
        <h1 class="form-title mb-4">Ajouter un nouvel équipement</h1>

        <?php if ($messages['success']): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= htmlspecialchars($messages['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php elseif ($messages['error']): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= htmlspecialchars($messages['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
            <div class="mb-3">
                <label for="TypeEquip" class="form-label required-label">Type d'équipement</label>
                <input type="text" class="form-control" id="TypeEquip" name="TypeEquip"
                       value="<?= htmlspecialchars($formData['TypeEquip']) ?>" required maxlength="50" />
                <div class="form-text">Exemple: CPL, TPC, PA, CB, CC, BC, FO, FH, etc.</div>
            </div>

            <div class="mb-3">
                <label for="Equipement" class="form-label required-label">Nom de l'équipement</label>
                <input type="text" class="form-control" id="Equipement" name="Equipement"
                       value="<?= htmlspecialchars($formData['Equipement']) ?>" required />
            </div>

            <div class="mb-3">
                <label for="Version" class="form-label">Version</label>
                <input type="text" class="form-control" id="Version" name="Version"
                       value="<?= htmlspecialchars($formData['Version']) ?>" />
            </div>

            <div class="mb-3">
                <label for="Photo" class="form-label">Lien vers la photo</label>
                <input type="url" class="form-control" id="Photo" name="Photo"
                       value="<?= htmlspecialchars($formData['Photo']) ?>" />
                <div class="form-text">URL complète commençant par http:// ou https://</div>
            </div>

            <div class="mb-4">
                <label for="OBS" class="form-label">Observations</label>
                <textarea class="form-control" id="OBS" name="OBS" rows="4"><?= htmlspecialchars($formData['OBS']) ?></textarea>
            </div>

            <div class="d-flex justify-content-between">
            <button type="button" class="btn btn-secondary" onclick="history.back()">Retour</button>
                <button type="submit" class="btn btn-submit text-white">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Script pour désactiver le bouton après soumission
    document.querySelector('form').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Enregistrement...';
    });
</script>
</body>
</html>
<?php ob_end_flush(); ?>
