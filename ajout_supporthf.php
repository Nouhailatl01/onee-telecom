<?php
session_start();
require 'config.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$errors = [];
$success = "";

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $PosteS = trim($_POST["PosteS"]);
    $Depart = trim($_POST["Depart"]);
    $Phase = trim($_POST["Phase"]);
    $Direction = trim($_POST["Direction"]);
    $TypeBCBD = trim($_POST["TypeBCBD"]);
    $Typecc = trim($_POST["Typecc"]);
    $Capacite = trim($_POST["Capacite"]);
    $TypeCB = trim($_POST["CB"]);
    $Etat = trim($_POST["Etat"]);
    $OBS = trim($_POST["OBS"]);

    // Validation des champs obligatoires
    if (empty($PosteS)) $errors['PosteS'] = "Le champ Poste est requis.";
    if (empty($Depart)) $errors['Depart'] = "Le champ Départ est requis.";
    if (empty($Phase)) $errors['Phase'] = "Le champ Phase est requis.";

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO supphf (Postes, Depart, Phase, Direction, TypeBCBD, TypeCC, CapaciteCC, TypeCB, Etat, OBS) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssss", $PosteS, $Depart, $Phase, $Direction, $TypeBCBD, $Typecc, $Capacite, $TypeCB, $Etat, $OBS);
        if ($stmt->execute()) {
            $success = "Support HF ajouté avec succès.";
        } else {
            $errors['db'] = "Erreur lors de l'ajout : " . $stmt->error;
        }
        $stmt->close();
    }
}

// Récupérer les postes pour les listes déroulantes Poste et Direction
$postes = $conn->query("SELECT DISTINCT NomPoste FROM poste WHERE NomPoste IS NOT NULL");

// Récupérer les équipements pour les listes déroulantes TypeBCBD, Typecc, CB
$equipements = $conn->query("SELECT DISTINCT TypeEquip FROM equipements WHERE TypeEquip IS NOT NULL");

// Pour Direction, on utilise la même liste que postes
$directions = $conn->query("SELECT DISTINCT NomPoste FROM poste WHERE NomPoste IS NOT NULL");

$phases = ["Ph4", "Ph 0", "Ph 8", "Ph 04", "Ph 08", "Ph 48", "Ph 048"];
$etats = ["ES", "HS"];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout Support HF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-label .text-danger { margin-left: 3px; }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <h3 class="mb-4 text-center">Ajouter un Support HF</h3>

    <?php if (!empty($success)) : ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if (!empty($errors['db'])) : ?>
        <div class="alert alert-danger"><?= $errors['db'] ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">

        <!-- Poste -->
        <div class="mb-3">
            <label class="form-label">Poste <span class="text-danger">*</span></label>
            <select name="PosteS" class="form-select <?= isset($errors['PosteS']) ? 'is-invalid' : '' ?>">
                <option value="">-- Sélectionner --</option>
                <?php while ($row = $postes->fetch_assoc()) : ?>
                    <option value="<?= htmlspecialchars($row['NomPoste']) ?>" <?= isset($PosteS) && $PosteS == $row['NomPoste'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['NomPoste']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <div class="invalid-feedback"><?= $errors['PosteS'] ?? '' ?></div>
        </div>

        <!-- Départ -->
        <div class="mb-3">
            <label class="form-label">Départ <span class="text-danger">*</span></label>
            <input type="text" name="Depart" class="form-control <?= isset($errors['Depart']) ? 'is-invalid' : '' ?>" value="<?= $Depart ?? '' ?>">
            <div class="invalid-feedback"><?= $errors['Depart'] ?? '' ?></div>
        </div>

        <!-- Phase -->
        <div class="mb-3">
            <label class="form-label">Phase <span class="text-danger">*</span></label>
            <select name="Phase" class="form-select <?= isset($errors['Phase']) ? 'is-invalid' : '' ?>">
                <option value="">-- Sélectionner --</option>
                <?php foreach ($phases as $ph) : ?>
                    <option value="<?= $ph ?>" <?= isset($Phase) && $Phase == $ph ? 'selected' : '' ?>><?= $ph ?></option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?= $errors['Phase'] ?? '' ?></div>
        </div>

        <!-- Direction -->
        <div class="mb-3">
            <label class="form-label">Direction</label>
            <select name="Direction" class="form-select">
                <option value="">-- Sélectionner --</option>
                <?php while ($row = $directions->fetch_assoc()) : ?>
                    <option value="<?= htmlspecialchars($row['NomPoste']) ?>" <?= isset($Direction) && $Direction == $row['NomPoste'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['NomPoste']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Type BCBD -->
        <div class="mb-3">
            <label class="form-label">Type BCBD</label>
            <select name="TypeBCBD" class="form-select">
                <option value="">-- Sélectionner --</option>
                <?php $equipements->data_seek(0); while ($row = $equipements->fetch_assoc()) : ?>
                    <option value="<?= htmlspecialchars($row['TypeEquip']) ?>" <?= isset($TypeBCBD) && $TypeBCBD == $row['TypeEquip'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['TypeEquip']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Type CC -->
        <div class="mb-3">
            <label class="form-label">Type CC</label>
            <select name="Typecc" class="form-select">
                <option value="">-- Sélectionner --</option>
                <?php $equipements->data_seek(0); while ($row = $equipements->fetch_assoc()) : ?>
                    <option value="<?= htmlspecialchars($row['TypeEquip']) ?>" <?= isset($Typecc) && $Typecc == $row['TypeEquip'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['TypeEquip']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Capacité -->
        <div class="mb-3">
            <label class="form-label">Capacité</label>
            <input type="text" name="Capacite" class="form-control" value="<?= $Capacite ?? '' ?>">
        </div>

        <!-- Type CB -->
        <div class="mb-3">
            <label class="form-label">Type CB</label>
            <select name="CB" class="form-select">
                <option value="">-- Sélectionner --</option>
                <?php $equipements->data_seek(0); while ($row = $equipements->fetch_assoc()) : ?>
                    <option value="<?= htmlspecialchars($row['TypeEquip']) ?>" <?= isset($TypeCB) && $TypeCB == $row['TypeEquip'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['TypeEquip']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- État -->
        <div class="mb-3">
            <label class="form-label">État</label>
            <select name="Etat" class="form-select">
                <option value="">-- Sélectionner --</option>
                <?php foreach ($etats as $etat) : ?>
                    <option value="<?= $etat ?>" <?= isset($Etat) && $Etat == $etat ? 'selected' : '' ?>><?= $etat ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Observations -->
        <div class="mb-3">
            <label class="form-label">Observations</label>
            <textarea name="OBS" rows="3" class="form-control"><?= $OBS ?? '' ?></textarea>
        </div>

        <!-- Boutons -->
        <div class="d-flex justify-content-between mt-4">
        <button type="button" class="btn btn-secondary" onclick="history.back()">Retour</button>

            <button type="submit" class="btn btn-success">Enregistrer</button>
        </div>
    </form>
</div>
</body>
</html>
