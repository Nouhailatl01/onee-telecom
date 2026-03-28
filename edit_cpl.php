<?php
session_start();
require 'config.php';
ob_start();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: cpl.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM cpl WHERE ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$equipement = $result->fetch_assoc();
if (!$equipement) die("Équipement non trouvé");

// Postes
$postes = [];
$res = $conn->query("SELECT DISTINCT NomPoste FROM poste");
while ($row = $res->fetch_assoc()) $postes[] = $row['NomPoste'];

// Marques
$marques = [];
$resMarques = $conn->query("SELECT DISTINCT Equipement FROM equipements WHERE TypeEquip = 'CPL'");
while ($row = $resMarques->fetch_assoc()) $marques[] = $row['Equipement'];

$currentMarque = $equipement['Marque'];
if (!in_array($currentMarque, $marques)) {
    array_unshift($marques, $currentMarque);
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'Marque' => trim($_POST['Marque'] ?? ''),
        'PosteS' => trim($_POST['PosteS'] ?? ''),
        'SuppHF' => trim($_POST['SuppHF'] ?? ''),
        'PosteD' => trim($_POST['PosteD'] ?? ''),
        'Voie' => trim($_POST['Voie'] ?? ''),
        'FreqE' => trim($_POST['FreqE'] ?? ''),
        'FreqR' => trim($_POST['FreqR'] ?? ''),
        'OBS' => trim($_POST['OBS'] ?? '')
    ];

    if (empty($data['PosteS'])) $errors[] = "Le champ PosteS est obligatoire.";
    if (empty($data['SuppHF'])) $errors[] = "Le champ SuppHF est obligatoire.";

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE cpl SET Marque = ?, PosteS = ?, SuppHF = ?, PosteD = ?, Voie = ?, FreqE = ?, FreqR = ?, OBS = ? WHERE ID = ?");
        $stmt->bind_param("ssssssssi",
            $data['Marque'], $data['PosteS'], $data['SuppHF'], $data['PosteD'],
            $data['Voie'], $data['FreqE'], $data['FreqR'], $data['OBS'], $id
        );

        if ($stmt->execute()) {
            $_SESSION['success'] = "✅ Modifications enregistrées avec succès.";
            header("Location: cpl.php");
            exit;
        } else {
            $errors[] = "❌ Erreur lors de la mise à jour.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Équipement CPL</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <div class="card p-4">
        <h2 class="text-center mb-4">Modifier Équipement CPL (ID: <?= htmlspecialchars($id) ?>)</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form method="POST">
            <!-- PosteS -->
            <div class="mb-3">
                <label for="PosteS" class="form-label">PosteS</label>
                <select class="form-select" id="PosteS" name="PosteS" required>
                    <option value="">-- Sélectionner --</option>
                    <?php foreach ($postes as $poste): ?>
                        <option value="<?= htmlspecialchars($poste) ?>" <?= $equipement['PosteS'] === $poste ? 'selected' : '' ?>><?= htmlspecialchars($poste) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- SuppHF -->
            <div class="mb-3">
                <label for="SuppHF" class="form-label">SuppHF</label>
                <select class="form-select" id="SuppHF" name="SuppHF" required>
                    <!-- Options chargées dynamiquement -->
                </select>
            </div>

            <!-- Marque -->
            <div class="mb-3">
                <label for="Marque" class="form-label">Marque</label>
                <select class="form-select" id="Marque" name="Marque">
                    <option value="">-- Sélectionner --</option>
                    <?php foreach ($marques as $marque): ?>
                        <option value="<?= htmlspecialchars($marque) ?>" <?= $equipement['Marque'] === $marque ? 'selected' : '' ?>><?= htmlspecialchars($marque) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- PosteD -->
            <div class="mb-3">
                <label for="PosteD" class="form-label">PosteD</label>
                <select class="form-select" id="PosteD" name="PosteD">
                    <option value="">-- Sélectionner --</option>
                    <?php foreach ($postes as $poste): ?>
                        <option value="<?= htmlspecialchars($poste) ?>" <?= $equipement['PosteD'] === $poste ? 'selected' : '' ?>><?= htmlspecialchars($poste) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Voie -->
            <div class="mb-3">
                <label for="Voie" class="form-label">État</label>
                <select class="form-select" id="Voie" name="Voie">
                    <option value="">-- Sélectionner --</option>
                    <option value="ES" <?= $equipement['Voie'] === 'ES' ? 'selected' : '' ?>>ES</option>
                    <option value="HS" <?= $equipement['Voie'] === 'HS' ? 'selected' : '' ?>>HS</option>
                </select>
            </div>

            <!-- FreqE -->
            <div class="mb-3">
                <label for="FreqE" class="form-label">FreqE</label>
                <input type="text" class="form-control" id="FreqE" name="FreqE" value="<?= htmlspecialchars($equipement['FreqE']) ?>">
            </div>

            <!-- FreqR -->
            <div class="mb-3">
                <label for="FreqR" class="form-label">FreqR</label>
                <input type="text" class="form-control" id="FreqR" name="FreqR" value="<?= htmlspecialchars($equipement['FreqR']) ?>">
            </div>

            <!-- OBS -->
            <div class="mb-3">
                <label for="OBS" class="form-label">OBS</label>
                <textarea class="form-control" id="OBS" name="OBS" rows="2"><?= htmlspecialchars($equipement['OBS']) ?></textarea>
            </div>

            <div class="d-flex justify-content-between">
            <button type="button" class="btn btn-secondary" onclick="history.back()">Retour</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- ✅ Script JavaScript corrigé -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const posteS = document.getElementById("PosteS");
    const supphfSelect = document.getElementById("SuppHF");
    const currentSuppHF = <?= json_encode($equipement['SuppHF']) ?>;

    function chargerSuppHF(poste) {
        supphfSelect.innerHTML = '<option value="">Chargement...</option>';

        fetch("get_supphf_by_poste.php?poste=" + encodeURIComponent(poste))
            .then(response => response.json())
            .then(data => {
                supphfSelect.innerHTML = '<option value="">-- Sélectionner --</option>';
                let found = false;

                data.forEach(item => {
                    const value = item.Depart + " / " + item.Phase;
                    const option = document.createElement("option");
                    option.value = value;
                    option.textContent = value;

                    if (value === currentSuppHF) {
                        option.selected = true;
                        found = true;
                    }

                    supphfSelect.appendChild(option);
                });

                if (!found && currentSuppHF) {
                    const opt = document.createElement("option");
                    opt.value = currentSuppHF;
                    opt.textContent = currentSuppHF + " (valeur actuelle)";
                    opt.selected = true;
                    supphfSelect.appendChild(opt);
                }
            })
            .catch(error => {
                console.error("Erreur AJAX :", error);
                supphfSelect.innerHTML = '<option value="">Erreur de chargement</option>';
            });
    }

    posteS.addEventListener("change", function () {
        const poste = this.value;
        if (!poste) {
            supphfSelect.innerHTML = '<option value="">-- Choisissez un poste d\'abord --</option>';
            return;
        }
        chargerSuppHF(poste);
    });

    // ✅ Chargement automatique à l’ouverture
    if (posteS.value) {
        chargerSuppHF(posteS.value);
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
