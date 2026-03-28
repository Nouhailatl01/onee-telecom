<?php
include 'config.php';

// Récupération des données
$stats = [
    'postes' => $conn->query("SELECT COUNT(*) as count FROM poste")->fetch_assoc()['count'],
    'supports' => $conn->query("SELECT COUNT(*) as count FROM supphf")->fetch_assoc()['count'],
    'cpl' => $conn->query("SELECT COUNT(*) as count FROM cpl")->fetch_assoc()['count'],
    'equipements' => $conn->query("SELECT COUNT(*) as count FROM equipements")->fetch_assoc()['count']
];

// Calcul des pourcentages
$total = array_sum($stats);
foreach ($stats as $key => $value) {
    $stats[$key.'_percent'] = round(($value / $total) * 100);
}

function darken_color($color, $percent) {
    $color = str_replace('#', '', $color);
    $r = hexdec(substr($color, 0, 2));
    $g = hexdec(substr($color, 2, 2));
    $b = hexdec(substr($color, 4, 2));
    
    $r = max(0, min(255, $r - ($r * $percent / 100)));
    $g = max(0, min(255, $g - ($g * $percent / 100)));
    $b = max(0, min(255, $b - ($b * $percent / 100)));
    
    return sprintf("#%02x%02x%02x", $r, $g, $b);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard ONEE Télécom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #3498db;
            --secondary: #2ecc71;
            --warning: #f39c12;
            --danger: #e74c3c;
            --dark: #2c3e50;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 200px;
            height: 100vh;
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 1.5rem 1rem;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        .sidebar-brand img {
            height: 45px;
            width: auto;
        }

        .nav-menu {
            list-style: none;
            margin-top: 1rem;
        }

        .nav-menu li {
            margin: 0.25rem 0;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: #495057;
            text-decoration: none;
            transition: all 0.3s ease;
            margin: 0 0.5rem;
            border-radius: 8px;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: rgba(52, 152, 219, 0.1);
            color: var(--primary);
        }

        .nav-menu a i {
            width: 24px;
            margin-right: 12px;
            font-size: 1.1rem;
        }

        .nav-menu a.logout {
            color: #e74c3c;
        }

        .nav-menu a.logout:hover {
            background: rgba(231, 76, 60, 0.1);
        }

        /* MAIN CONTENT */
        .main-wrapper {
            margin-left: 200px;
            flex: 1;
            padding: 2rem;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .page-title h1 {
            font-size: 1.8rem;
            color: var(--dark);
            font-weight: 600;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .user-name {
            color: var(--dark);
            font-weight: 500;
        }

        /* STAT CARDS */
        .stat-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            border-radius: 12px;
            padding: 1.5rem;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 12px rgba(0,0,0,0.15);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: rgba(255,255,255,0.3);
        }

        .stat-card-content {
            position: relative;
            z-index: 2;
        }

        .stat-card h3 {
            font-size: 0.9rem;
            font-weight: 500;
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }

        .stat-card h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .stat-card small {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        .stat-card i {
            position: absolute;
            right: 1.5rem;
            bottom: 1rem;
            font-size: 2rem;
            opacity: 0.15;
        }

        /* ACTIVITIES TABLE */
        .activities-section {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .activities-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .activities-header h3 {
            color: var(--dark);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .view-all-btn {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }

        .activities-table {
            width: 100%;
            border-collapse: collapse;
        }

        .activities-table thead tr {
            border-bottom: 2px solid #eee;
        }

        .activities-table th {
            padding: 1rem;
            text-align: left;
            color: #495057;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .activities-table td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }

        .activities-table tr:hover {
            background: #f9f9f9;
        }

        .badge-action {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-alert { background: #d4edda; color: #155724; }
        .badge-modification { background: #cfe2ff; color: #084298; }
        .badge-suppression { background: #f8d7da; color: #842029; }

        /* ALERTS SECTION */
        .alerts-section {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .alerts-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            color: var(--dark);
            font-weight: 600;
        }

        .alert-item {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .alert-item:last-child {
            margin-bottom: 0;
        }

        .alert-warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            color: #856404;
        }

        .alert-danger {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
            color: #721c24;
        }

        .alert-info {
            background: #d1ecf1;
            border-left: 4px solid #17a2b8;
            color: #0c5460;
        }

        .alert-item i {
            font-size: 1.2rem;
        }

        .alert-message {
            flex: 1;
        }

        .alert-message strong {
            display: block;
            margin-bottom: 0.25rem;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 150px;
            }

            .main-wrapper {
                margin-left: 150px;
                padding: 1rem;
            }

            .page-title h1 {
                font-size: 1.4rem;
            }

            .stat-cards {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }

            .stat-card h2 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="oneelogo.jpeg" alt="ONEE Télécom">
        </div>
        <ul class="nav-menu">
            <li><a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li><a href="poste.php"><i class="bi bi-diagram-3"></i> Postes</a></li>
            <li><a href="supphf.php"><i class="bi bi-broadcast-pin"></i> Supports HF</a></li>
            <li><a href="cpl.php"><i class="bi bi-lightning-charge"></i> CPL</a></li>
            <li><a href="equipements.php"><i class="bi bi-hdd-stack"></i> Équipements</a></li>
            <li style="margin-top: 2rem; border-top: 1px solid #eee; padding-top: 1rem;">
                <a href="logout.php" class="logout"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
            </li>
        </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-wrapper">
        <!-- Header -->
        <div class="header-top">
            <div class="page-title">
                <i class="bi bi-speedometer2" style="font-size: 1.8rem; color: var(--primary);"></i>
                <h1>Tableau de Bord Télécom</h1>
            </div>
            <div class="user-info">
                <div class="user-avatar">NT</div>
                <span class="user-name">Nouhaila Touil</span>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="stat-cards">
            <div class="stat-card" style="background: linear-gradient(135deg, #3498db, <?= darken_color('#3498db', 20) ?>);">
                <div class="stat-card-content">
                    <h3>Postes Actifs</h3>
                    <h2><?= $stats['postes'] ?></h2>
                    <small><?= $stats['postes_percent'] ?>% du total</small>
                </div>
                <i class="bi bi-diagram-3"></i>
            </div>

            <div class="stat-card" style="background: linear-gradient(135deg, #2ecc71, <?= darken_color('#2ecc71', 20) ?>);">
                <div class="stat-card-content">
                    <h3>Supports HF</h3>
                    <h2><?= $stats['supports'] ?></h2>
                    <small><?= $stats['supports_percent'] ?>% du total</small>
                </div>
                <i class="bi bi-broadcast-pin"></i>
            </div>

            <div class="stat-card" style="background: linear-gradient(135deg, #f39c12, <?= darken_color('#f39c12', 20) ?>);">
                <div class="stat-card-content">
                    <h3>CPL Connectés</h3>
                    <h2><?= $stats['cpl'] ?></h2>
                    <small><?= $stats['cpl_percent'] ?>% du total</small>
                </div>
                <i class="bi bi-lightning-charge"></i>
            </div>

            <div class="stat-card" style="background: linear-gradient(135deg, #9b59b6, <?= darken_color('#9b59b6', 20) ?>);">
                <div class="stat-card-content">
                    <h3>Équipements</h3>
                    <h2><?= $stats['equipements'] ?></h2>
                    <small><?= $stats['equipements_percent'] ?>% du total</small>
                </div>
                <i class="bi bi-hdd-stack"></i>
            </div>
        </div>

        <!-- Dernières Mises à Jour -->
        <div class="activities-section">
            <div class="activities-header">
                <h3><i class="bi bi-clock-history"></i> Dernières Mises à Jour</h3>
                <button class="btn btn-outline-secondary view-all-btn">Voir tout</button>
            </div>
            <table class="activities-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Action</th>
                        <th>Table</th>
                        <th>Utilisateur</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>09/09/2025 14:30</td>
                        <td><span class="badge-action badge-alert">Alerte</span></td>
                        <td>Équipements</td>
                        <td>Admin - Berkane</td>
                    </tr>
                    <tr>
                        <td>08/09/2025 10:15</td>
                        <td><span class="badge-action badge-modification">Modification</span></td>
                        <td>Poste</td>
                        <td>Tech. Oujda</td>
                    </tr>
                    <tr>
                        <td>07/09/2025 18:45</td>
                        <td><span class="badge-action badge-modification">Modification</span></td>
                        <td>Supports HF</td>
                        <td>Admin - Taourirt</td>
                    </tr>
                    <tr>
                        <td>06/09/2025 09:20</td>
                        <td><span class="badge-action badge-alert">Alerte</span></td>
                        <td>CPL</td>
                        <td>Tech. B.Oukli</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Alertes Récentes -->
        <div class="alerts-section">
            <div class="alerts-header">
                <i class="bi bi-exclamation-triangle-fill" style="color: #f39c12;"></i>
                Alertes Récentes
            </div>
            
            <div class="alert-item alert-warning">
                <i class="bi bi-exclamation-circle"></i>
                <div class="alert-message">
                    <strong>Poste Berkane</strong>
                    Signal faible
                </div>
            </div>

            <div class="alert-item alert-danger">
                <i class="bi bi-lightning-charge-fill"></i>
                <div class="alert-message">
                    <strong>Poste Bourdim</strong>
                    Déconnecté
                </div>
            </div>

            <div class="alert-item alert-info">
                <i class="bi bi-info-circle"></i>
                <div class="alert-message">
                    <strong>Poste Oujda</strong>
                    Maintenance programmée
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
