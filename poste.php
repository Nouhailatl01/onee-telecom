
<?php
include 'config.php';

// Nombre de postes par page
$limit = 10;

// Page actuelle (défaut = 1)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Calcul du décalage
$offset = ($page - 1) * $limit;

// Total de postes pour la pagination
$totalResult = $conn->query("SELECT COUNT(*) as total FROM poste");
$totalRow = $totalResult->fetch_assoc();
$totalPostes = $totalRow['total'];
$totalPages = ceil($totalPostes / $limit);

// Récupération des postes pour la page actuelle
$res = $conn->query("SELECT * FROM poste LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Postes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
    <h2 class="mb-4 text-center">Liste des Postes Télécom</h2>
    <div class="d-flex justify-content-between mb-3">
        <a href="add_poste.php" class="btn btn-success">Ajouter un poste</a>
    </div>

    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th>ID</th>
                <th>Nom du Poste</th>
                <th>Type de Poste</th>
                <th>Observations</th>
                <th>Criticité</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $res->fetch_assoc()): ?>
                <tr>
                    <td class="text-center"><?= htmlspecialchars($row['ID'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['NomPoste'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['TypePoste'] ?? '') ?></td>
                    <td><?= nl2br(htmlspecialchars($row['OBS'] ?? '')) ?></td>
                    <td class="text-center"><?= htmlspecialchars($row['CRI'] ?? '') ?></td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <a href="edit_poste.php?id=<?= htmlspecialchars($row['ID'] ?? '') ?>" class="btn btn-sm btn-primary">Modifier</a>
                            <a href="delete_poste.php?id=<?= htmlspecialchars($row['ID'] ?? '') ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce poste ?')">Supprimer</a>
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
