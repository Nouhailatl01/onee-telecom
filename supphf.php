
<?php
include 'config.php';

// Nombre de supports par page
$limit = 10;

// Page actuelle (par défaut = 1)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Calcul de l'offset
$offset = ($page - 1) * $limit;

// Compter le nombre total de supports
$totalResult = $conn->query("SELECT COUNT(*) as total FROM supphf");
$totalRow = $totalResult->fetch_assoc();
$totalSupports = $totalRow['total'];
$totalPages = ceil($totalSupports / $limit);

// Récupérer les supports pour la page en cours
$res = $conn->query("SELECT * FROM supphf LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supports HF</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        img { max-width: 70px; max-height: 70px; object-fit: contain; }
    </style>
</head>
<body class="p-4">
<div class="container">
    <h2 class="mb-4 text-center">Liste des Supports HF</h2>
    <a href="ajout_supporthf.php" class="btn btn-success mb-3">Ajouter un support</a>

    <table class="table table-bordered table-striped align-middle text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Poste</th>
                <th>Départ</th>
                <th>Phase</th>
                <th>Direction</th>
                <th>Type BCBD</th>
                <th>Type CC</th>
                <th>Capacité CC</th>
                <th>Type CB</th>
                <th>État</th>
                <th>Photo</th>
                <th>Observations</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($res && $res->num_rows > 0) {
                while ($row = $res->fetch_assoc()) {
                    echo "<tr>
                        <td>" . htmlspecialchars($row['ID'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['PosteS'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['Depart'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['Phase'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['Direction'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['TypeBCBD'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['TypeCC'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['CapaciteCC'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['TypeCB'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['Etat'] ?? '') . "</td>
                        <td>";
                        if (!empty($row['photo'])) {
                            echo "<img src='" . htmlspecialchars($row['photo']) . "' alt='photo'>";
                        } else {
                            echo "Aucune";
                        }
                    echo "</td>
                        <td>" . nl2br(htmlspecialchars($row['OBS'] ?? '')) . "</td>
                        <td>
                            <div class='d-flex justify-content-center gap-2'>
                                <a href='edit_supphf.php?id=" . htmlspecialchars($row['ID'] ?? '') . "' class='btn btn-sm btn-primary'>Modifier</a>
                                <a href='delete_supphf.php?id=" . htmlspecialchars($row['ID'] ?? '') . "' class='btn btn-sm btn-danger' onclick=\"return confirm('Supprimer ce support ?')\">Supprimer</a>
                            </div>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='13' class='text-center'>Aucun support trouvé.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <nav>
        <ul class="pagination justify-content-center">
            <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page - 1 ?>">Précédent</a>
                </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page + 1 ?>">Suivant</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Bouton retour à l'accueil centré en bas -->
    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-outline-secondary btn-lg">
            ← Retour à l'accueil
        </a>
    </div>
</div>
</body>
</html>
