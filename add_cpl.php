<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'config.php';
ob_start();

$formData = [
    'PosteS' => '',
    'SuppHF' => '',
    'Marque' => '',
    'PosteD' => '',
    'Voie' => '',
    'FreqE' => '',
    'FreqR' => '',
    'OBS' => ''
];

$messages = ['success' => '', 'error' => ''];

$postes = [];
$res = $conn->query("SELECT DISTINCT NomPoste FROM poste");
while ($row = $res->fetch_assoc()) {
    $postes[] = $row['NomPoste'];
}

$postesD = $postes;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        foreach ($formData as $key => $_) {
            $formData[$key] = htmlspecialchars(trim($_POST[$key] ?? ''));
        }

        if (empty($formData['PosteS']) || empty($formData['SuppHF'])) {
            throw new Exception("Les champs 'PosteS' et 'SuppHF' sont obligatoires.");
        }

        $stmt = $conn->prepare("INSERT INTO cpl (PosteS, SuppHF, Marque, PosteD, Voie, FreqE, FreqR, OBS) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) throw new Exception("Erreur de préparation : " . $conn->error);

        $stmt->bind_param("ssssssss",
            $formData['PosteS'],
            $formData['SuppHF'],
            $formData['Marque'],
            $formData['PosteD'],
            $formData['Voie'],
            $formData['FreqE'],
            $formData['FreqR'],
            $formData['OBS']
        );

        if ($stmt->execute()) {
            $messages['success'] = "✅ Équipement CPL ajouté avec succès.";
            $formData = array_map(fn() => '', $formData);
        } else {
            throw new Exception("❌ Erreur lors de l'enregistrement : " . $stmt->error);
        }

    } catch (Exception $e) {
        $messages['error'] = $e->getMessage();
    }
}
$resMarques = $conn->query("SELECT DISTINCT Equipement FROM equipements WHERE TypeEquip = 'CPL'");
$marques = [];
while ($row = $resMarques->fetch_assoc()) {
    $marques[] = $row['Equipement'];
}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Équipement CPL</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <div class="card p-4">
        <h1 class="text-center">Ajouter un Équipement CPL</h1>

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

        <form method="POST">
            <!-- PosteS -->
            <div class="mb-3">
                <label for="PosteS" class="form-label">PosteS</label>
                <select class="form-select" id="PosteS" name="PosteS" required>
                    <option value="">-- Sélectionner --</option>
                    <?php foreach ($postes as $poste): ?>
                        <option value="<?= htmlspecialchars($poste) ?>" <?= $formData['PosteS'] === $poste ? 'selected' : '' ?>>
                            <?= htmlspecialchars($poste) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- SuppHF -->
            <div class="mb-3">
                <label for="SuppHF" class="form-label">SuppHF</label>
                <select class="form-select" id="SuppHF" name="SuppHF" required>
                    <option value="">-- Choisissez un poste d'abord --</option>
                </select>
            </div>

            <!-- Marque -->
<div class="mb-3">
    <label for="Marque" class="form-label">Marque</label>
    <select class="form-select" id="Marque" name="Marque">
    <option value="">-- Sélectionner --</option>
    <?php foreach ($marques as $marque): ?>
        <option value="<?= htmlspecialchars($marque) ?>" <?= $formData['Marque'] === $marque ? 'selected' : '' ?>>
            <?= htmlspecialchars($marque) ?>
        </option>
    <?php endforeach; ?>
</select>

</div>


            <!-- PosteD -->
            <div class="mb-3">
                <label for="PosteD" class="form-label">PosteD</label>
                <select class="form-select" id="PosteD" name="PosteD">
                    <option value="">-- Sélectionner --</option>
                    <?php foreach ($postesD as $poste): ?>
                        <option value="<?= htmlspecialchars($poste) ?>" <?= $formData['PosteD'] === $poste ? 'selected' : '' ?>>
                            <?= htmlspecialchars($poste) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Voie -->
            <div class="mb-3">
                <label for="Voie" class="form-label">Etat </label>
                <select class="form-select" id="Voie" name="Voie">
                    <option value="">-- Sélectionner --</option>
                    <option value="ES" <?= $formData['Voie'] === 'ES' ? 'selected' : '' ?>>ES</option>
                    <option value="HS" <?= $formData['Voie'] === 'HS' ? 'selected' : '' ?>>HS</option>
                </select>
            </div>

            <!-- FreqE -->
            <div class="mb-3">
                <label for="FreqE" class="form-label">FreqE</label>
                <input type="text" class="form-control" id="FreqE" name="FreqE" value="<?= htmlspecialchars($formData['FreqE']) ?>">
            </div>

            <!-- FreqR -->
            <div class="mb-3">
                <label for="FreqR" class="form-label">FreqR</label>
                <input type="text" class="form-control" id="FreqR" name="FreqR" value="<?= htmlspecialchars($formData['FreqR']) ?>">
            </div>

            <!-- OBS -->
            <div class="mb-3">
                <label for="OBS" class="form-label">OBS</label>
                <textarea class="form-control" id="OBS" name="OBS" rows="2"><?= htmlspecialchars($formData['OBS']) ?></textarea>
            </div>

            <div class="d-flex justify-content-between">
    <button type="button" class="btn btn-secondary" onclick="history.back()">Retour</button>
    <button type="submit" class="btn btn-success">Enregistrer</button>
</div>

        </form>
    </div>
</div>

<script>
document.getElementById("PosteS").addEventListener("change", function () {
    const poste = this.value;
    const supphfSelect = document.getElementById("SuppHF");
    supphfSelect.innerHTML = '<option value="">Chargement...</option>';

    if (!poste) {
        supphfSelect.innerHTML = '<option value="">-- Choisissez un poste d\'abord --</option>';
        return;
    }

    fetch("get_supphf_by_poste.php?poste=" + encodeURIComponent(poste))
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                supphfSelect.innerHTML = '<option value="">Aucun support trouvé</option>';
                return;
            }
            supphfSelect.innerHTML = '<option value="">-- Sélectionner --</option>';
            data.forEach(item => {
                const option = document.createElement('option');
                const label = item.Depart + " / " + item.Phase;
                option.value = label;     // valeur envoyée au serveur
                option.textContent = label; // texte visible
                supphfSelect.appendChild(option);
            });
        })
        .catch(error => {
            supphfSelect.innerHTML = '<option value="">Erreur de chargement</option>';
            console.error("Erreur AJAX :", error);
        });
});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>