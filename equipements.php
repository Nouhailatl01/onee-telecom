
<?php
include 'config.php';

// Nombre d'équipements par page
$limit = 10;

// Page actuelle (par défaut = 1)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Calcul de l'offset
$offset = ($page - 1) * $limit;

// Compter le nombre total d'équipements
$totalResult = $conn->query("SELECT COUNT(*) as total FROM equipements");
$totalRow = $totalResult->fetch_assoc();
$totalEquipements = $totalRow['total'];
$totalPages = ceil($totalEquipements / $limit);

// Récupérer les équipements pour la page en cours
$res = $conn->query("SELECT * FROM equipements LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Équipements</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    <div class="container">
        <h2 class="mb-3">Liste des Équipements</h2>
        <a href="add_equi.php" class="btn btn-success mb-3">Ajouter un équipement</a>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Type</th>
                    <th>Nom</th>
                    <th>Version</th>
                    <th>Photo</th>
                    <th>OBS</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['ID'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['TypeEquip'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['Equipement'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['Version'] ?? '') ?></td>
                        <td>
                         <?php
                         $photo = !empty($row['Photo']) && file_exists("photos/" . $row['Photo']) ? $row['Photo'] : '0.jpg';
                         ?>
                         <img src="photos/<?= htmlspecialchars($photo) ?>" width="50" height="50" style="object-fit: cover;" alt="Photo">
                        </td>

                        <td><?= nl2br(htmlspecialchars($row['OBS'] ?? '')) ?></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="edit_equipement.php?id=<?= htmlspecialchars($row['ID'] ?? '') ?>" class="btn btn-sm btn-primary">Modifier</a>
                                <a href="delete_equipement.php?id=<?= htmlspecialchars($row['ID'] ?? '') ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet équipement ?')">Supprimer</a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                    <li class="page-item"><a class="page-link" href="?page=<?= $page - 1 ?>">Précédent</a></li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <li class="page-item"><a class="page-link" href="?page=<?= $page + 1 ?>">Suivant</a></li>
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
