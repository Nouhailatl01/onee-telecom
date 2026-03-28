<?php
session_start();
require 'config.php';
$conn->set_charset("utf8mb4");

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Vérification de l'ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID invalide";
    header("Location: supphf.php");
    exit;
}

$id = intval($_GET['id']);

// Récupération de l'enregistrement actuel
$sql = "SELECT * FROM supphf WHERE ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $_SESSION['error'] = "Support HF introuvable";
    header("Location: supphf.php");
    exit;
}

$supphf = $result->fetch_assoc();

// Initialisation des variables
$PosteS = $supphf['PosteS'] ?? '';
$Depart = $supphf['Depart'] ?? '';
$Phase = $supphf['Phase'] ?? '';
$Direction = $supphf['Direction'] ?? '';
$TypeBCBD = $supphf['TypeBCBD'] ?? '';
$TypeCC = $supphf['TypeCC'] ?? '';
$Capacite = $supphf['Capacite'] ?? '';
$TypeCB = $supphf['TypeCB'] ?? '';
$Etat = $supphf['Etat'] ?? '';
$obs = $supphf['Obs'] ?? ''; 

$alert = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données POST
    $PosteS = $_POST['PosteS'] ?? '';
    $Depart = $_POST['Depart'] ?? '';
    $Phase = $_POST['Phase'] ?? '';
    $Direction = $_POST['Direction'] ?? '';
    $TypeBCBD = $_POST['TypeBCBD'] ?? '';
    $TypeCC = $_POST['TypeCC'] ?? '';
    $Capacite = $_POST['Capacite'] ?? '';
    $TypeCB = $_POST['TypeCB'] ?? '';
    $Etat = $_POST['Etat'] ?? '';
    $obs = $_POST['Obs'] ?? ''; 

    // Vérification des champs requis
    if (empty($PosteS) || empty($Depart) || empty($Phase)) {
        $alert = '<div class="alert alert-warning">Veuillez remplir les champs obligatoires.</div>';
    } else {
        // Vérifier les doublons
        $sql_check = "SELECT ID FROM supphf WHERE PosteS = ? AND Depart = ? AND Phase = ? AND ID != ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("sssi", $PosteS, $Depart, $Phase, $id);
        $stmt_check->execute();
        $res_check = $stmt_check->get_result();

        if ($res_check->num_rows > 0) {
            $alert = '<div class="alert alert-warning">Ce support HF existe déjà avec ce poste, départ et phase.</div>';
        } else {
            // Mise à jour
            $sql_update = "UPDATE supphf SET PosteS=?, Depart=?, Phase=?, Direction=?, 
                           TypeBCBD=?, TypeCC=?, Capacite=?, TypeCB=?, Etat=?, Obs=? 
                           WHERE ID=?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("ssssssssssi", $PosteS, $Depart, $Phase, $Direction,
                                     $TypeBCBD, $TypeCC, $Capacite, $TypeCB, $Etat, $obs, $id); // ✅ $obs ici aussi

            if ($stmt_update->execute()) {
                $alert = '<div class="alert alert-success">Modification réussie. <a href="supphf.php">Retour à la liste</a></div>';
            } else {
                $alert = '<div class="alert alert-danger">Erreur : ' . htmlspecialchars($stmt_update->error) . '</div>';
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Support HF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Modifier Support HF #<?= $id ?></h2>

    <?= $alert ?>
    <?php echo "<pre>Observation récupérée : " . htmlspecialchars($obs) . "</pre>"; ?>

    <form method="post">
        <div class="mb-3">
            <label for="PosteS" class="form-label">Poste *</label>
            <select class="form-select" id="PosteS" name="PosteS" required>
                <option value="">-- Sélectionner --</option>
                <?php
                $res = $conn->query("SELECT NomPoste FROM poste");
                while ($row = $res->fetch_assoc()) {
                    $nom = htmlspecialchars($row['NomPoste']);
                    $selected = ($PosteS === $row['NomPoste']) ? 'selected' : '';
                    echo "<option value=\"$nom\" $selected>$nom</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="Depart" class="form-label">Départ *</label>
            <input type="text" class="form-control" id="Depart" name="Depart" value="<?= htmlspecialchars($Depart) ?>" required>
        </div>

        <div class="mb-3">
            <label for="Phase" class="form-label">Phase *</label>
            <select class="form-select" id="Phase" name="Phase" required>
                <?php
                $phases = ["Ph 0", "Ph 4", "Ph 8", "Ph 04", "Ph 08", "Ph 48", "Ph 048"];
                foreach ($phases as $ph) {
                    $selected = ($Phase === $ph) ? 'selected' : '';
                    echo "<option value=\"$ph\" $selected>$ph</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="Direction" class="form-label">Direction</label>
            <select class="form-select" id="Direction" name="Direction">
                <option value="">-- Sélectionner --</option>
                <?php
                $res = $conn->query("SELECT NomPoste FROM poste");
                while ($row = $res->fetch_assoc()) {
                    $nom = htmlspecialchars($row['NomPoste']);
                    $selected = ($Direction === $row['NomPoste']) ? 'selected' : '';
                    echo "<option value=\"$nom\" $selected>$nom</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
    <label for="TypeBCBD" class="form-label">Type BCBD</label>
    <select class="form-select" id="TypeBCBD" name="TypeBCBD">
        <?php if (!empty($TypeBCBD)): ?>
            <option value="<?= htmlspecialchars($TypeBCBD) ?>" selected><?= htmlspecialchars($TypeBCBD) ?></option>
        <?php else: ?>
            <option value="" selected>-- Sélectionner --</option>
        <?php endif; ?>

        <?php
        $res = $conn->prepare("SELECT DISTINCT Equipement, Version FROM equipements WHERE TypeEquip='BC'");
        $res->execute();
        $result = $res->get_result();
        while ($row = $result->fetch_assoc()) {
            $val = $row['Equipement'] . $row['Version'];
            if ($val !== $TypeBCBD) {
                echo '<option value="' . htmlspecialchars($val) . '">' . htmlspecialchars($val) . '</option>';
            }
        }
        ?>
    </select>
</div>


<div class="mb-3">
    <label for="TypeCC" class="form-label">Type CC</label>
    <select class="form-select" id="TypeCC" name="TypeCC">
        <?php if (!empty($TypeCC)): ?>
            <option value="<?= htmlspecialchars($TypeCC) ?>" selected><?= htmlspecialchars($TypeCC) ?></option>
        <?php else: ?>
            <option value="" selected>-- Sélectionner --</option>
        <?php endif; ?>

        <?php
        $res = $conn->prepare("SELECT DISTINCT Equipement, Version FROM equipements WHERE TypeEquip='CC'");
        $res->execute();
        $result = $res->get_result();
        while ($row = $result->fetch_assoc()) {
            $val = $row['Equipement'] . $row['Version'];
            if ($val !== $TypeCC) {
                echo '<option value="' . htmlspecialchars($val) . '">' . htmlspecialchars($val) . '</option>';
            }
        }
        ?>
    </select>
</div>


        <div class="mb-3">
            <label for="Capacite" class="form-label">Capacité</label>
            <input type="text" class="form-control" id="Capacite" name="Capacite" value="<?= htmlspecialchars($Capacite) ?>">
        </div>

        <div class="mb-3">
    <label for="TypeCB" class="form-label">Type CB</label>
    <select class="form-select" id="TypeCB" name="TypeCB">
        <?php if (!empty($TypeCB)): ?>
            <option value="<?= htmlspecialchars($TypeCB) ?>" selected><?= htmlspecialchars($TypeCB) ?></option>
        <?php else: ?>
            <option value="" selected>-- Sélectionner --</option>
        <?php endif; ?>

        <?php
        $res = $conn->prepare("SELECT DISTINCT Equipement, Version FROM equipements WHERE TypeEquip='CB'");
        $res->execute();
        $result = $res->get_result();
        while ($row = $result->fetch_assoc()) {
            $val = $row['Equipement'] . $row['Version'];
            if ($val !== $TypeCB) {
                echo '<option value="' . htmlspecialchars($val) . '">' . htmlspecialchars($val) . '</option>';
            }
        }
        ?>
    </select>
</div>


        <div class="mb-3">
            <label for="Etat" class="form-label">État</label>
            <select class="form-select" id="Etat" name="Etat">
                <option value="ES" <?= $Etat === 'ES' ? 'selected' : '' ?>>ES</option>
                <option value="HS" <?= $Etat === 'HS' ? 'selected' : '' ?>>HS</option>
            </select>
        </div>

       
        <div class="mb-3">
    <label for="Obs" class="form-label">Observation</label>
    <textarea class="form-control" id="Obs" name="Obs" rows="3"><?= htmlspecialchars($obs, ENT_QUOTES, 'UTF-8') ?></textarea>
</div>


        <button type="submit" class="btn btn-success">Enregistrer</button>
        <button type="button" class="btn btn-secondary" onclick="history.back()">Retour</button>

    </form>
</div>
</body>
</html>
