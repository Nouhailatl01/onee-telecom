<?php
include 'config.php';

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Total des équipements CPL
$totalResult = $conn->query("SELECT COUNT(*) as total FROM cpl");
$totalRow = $totalResult->fetch_assoc();
$totalItems = $totalRow['total'];
$totalPages = ceil($totalItems / $limit);

// Colonnes dynamiques
$columnsResult = $conn->query("SHOW COLUMNS FROM cpl");
$columns = [];
while ($col = $columnsResult->fetch_assoc()) {
    $columns[] = $col['Field'];
}

// Données CPL
$res = $conn->query("SELECT * FROM cpl LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Équipements CPL</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    <div class="container">
        <h2 class="mb-4 text-center">Liste des Équipements CPL</h2>

        <!-- Bouton Ajouter -->
        <div class="d-flex justify-content-between mb-3">
            <a href="add_cpl.php" class="btn btn-success">Ajouter</a>
        </div>

        <!-- Tableau -->
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <?php foreach ($columns as $col): ?>
                        <th><?= htmlspecialchars($col) ?></th>
                    <?php endforeach; ?>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $res->fetch_assoc()): ?>
                    <tr>
                        <?php foreach ($columns as $col): ?>
                            <td class="text-center">
                                <?php if ($col === 'Statut'): ?>
                                    <span class="badge bg-<?= ($row[$col] === 'Actif') ? 'success' : 'secondary' ?>">
                                        <?= htmlspecialchars($row[$col]) ?>
                                    </span>
                                <?php else: ?>
                                    <?= htmlspecialchars($row[$col]) ?>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="edit_cpl.php?id=<?= htmlspecialchars($row['ID']) ?>" class="btn btn-sm btn-primary">Modifier</a>
                                <a href="delete_cpl.php?id=<?= htmlspecialchars($row['ID']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet équipement ?')">Supprimer</a>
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
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                    <li class="page-item"><a class="page-link" href="?page=<?= $page + 1 ?>">Suivant</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <!-- Bouton Retour -->
        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-outline-secondary btn-lg">
                ← Retour à l'accueil
            </a>
        </div>
    </div>
</body>
</html>
