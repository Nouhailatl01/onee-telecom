<?php
/**
 * ONEE Télécom - Ajout de Poste
 * Formulaire pour créer un nouveau poste de transmission
 * Fonctionnalités:
 * - Validation des données
 * - Vérification des doublons
 * - Enregistrement en base de données
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'config.php';
ob_start();

// Initialiser les variables du formulaire
$formData = [
    'NomPoste' => '',
    'TypePoste' => '',
    'OBS' => '',
    'CRI' => ''
];

// Messages de feedback
$messages = [
    'success' => '',
    'error' => ''
];

// Traiter le formulaire si soumis
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        // Nettoyer et valider les données
        $formData['NomPoste'] = sanitize_input($_POST['NomPoste'] ?? '');
        $formData['TypePoste'] = sanitize_input($_POST['TypePoste'] ?? '');
        $formData['OBS'] = sanitize_input($_POST['OBS'] ?? '');
        $formData['CRI'] = sanitize_input($_POST['CRI'] ?? '');

        // Validation: champs obligatoires
        if (empty($formData['NomPoste']) || empty($formData['TypePoste'])) {
            throw new Exception("Les champs 'Nom du Poste' et 'Type réseau' sont obligatoires.");
        }

        // Vérifier les doublons
        if (check_duplicate($conn, 'poste', 'NomPoste', $formData['NomPoste'])) {
            throw new Exception("Ce nom de poste existe déjà.");
        }

        // Insérer le nouveau poste
        $stmt = $conn->prepare("INSERT INTO poste (NomPoste, TypePoste, OBS, CRI) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            throw new Exception("Erreur de préparation : " . $conn->error);
        }

        $stmt->bind_param("ssss",
            $formData['NomPoste'],
            $formData['TypePoste'],
            $formData['OBS'],
            $formData['CRI']
        );

        if ($stmt->execute()) {
            $messages['success'] = "✅ Poste ajouté avec succès.";
            $formData = array_map(fn() => '', $formData);
        } else {
            throw new Exception("❌ Erreur lors de l'enregistrement : " . $stmt->error);
        }

    } catch (Exception $e) {
        $messages['error'] = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Poste</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 2rem;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            max-width: 800px;
            margin: auto;
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .form-title {
            color: #2c3e50;
            font-weight: bold;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .required-label::after {
            content: " *";
            color: #dc3545;
        }
        .btn-submit {
            background-color: #198754;
            color: white;
            padding: 0.5rem 1.5rem;
            border: none;
        }
        .btn-submit:hover {
            background-color: #157347;
        }
        .form-control:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 0 0.25rem rgba(44, 62, 80, 0.25);
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card p-4">
        <h1 class="form-title">Ajouter un Poste</h1>

        <?php if ($messages['success']): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= htmlspecialchars($messages['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($messages['error']): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= htmlspecialchars($messages['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
            <div class="mb-3">
                <label for="NomPoste" class="form-label required-label">Nom du Poste</label>
                <input type="text" class="form-control" id="NomPoste" name="NomPoste" value="<?= htmlspecialchars($formData['NomPoste']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="TypePoste" class="form-label required-label">Type réseau</label>
                <input type="text" class="form-control" id="TypePoste" name="TypePoste" value="<?= htmlspecialchars($formData['TypePoste']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="OBS" class="form-label">Observations</label>
                <textarea class="form-control" id="OBS" name="OBS" rows="3"><?= htmlspecialchars($formData['OBS']) ?></textarea>
            </div>

            <div class="mb-4">
                <label for="CRI" class="form-label">Criticité</label>
                <input type="text" class="form-control" id="CRI" name="CRI" value="<?= htmlspecialchars($formData['CRI']) ?>">
            </div>

            <div class="d-flex justify-content-between">
            <a href="index.php?page=postes" class="btn btn-secondary">Retour</a>




                <button type="submit" class="btn btn-submit">Enregistrer</button>
            </div>
        </form>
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
<?php ob_end_flush(); ?>
