<?php
session_start();
require 'config.php';
require 'includes/auth.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

// Déterminer la page à afficher
$page = isset($_GET['page']) ? sanitize_input($_GET['page']) : 'dashboard';

function sanitize_input($input) {
    return preg_replace('/[^a-zA-Z0-9_]/', '', $input);
}

// Statistiques dashboard
$stats = [
    'postes' => 0,
    'supports' => 0,
    'cpl' => 0,
    'equipements' => 0
];

$result = $conn->query("SELECT COUNT(*) as total FROM poste");
if ($result) $stats['postes'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM supphf");
if ($result) $stats['supports'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM cpl");
if ($result) $stats['cpl'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM equipements");
if ($result) $stats['equipements'] = $result->fetch_assoc()['total'];

// Calcul des pourcentages
$total = array_sum($stats);
foreach ($stats as $key => $value) {
    if ($total > 0) {
        $stats[$key.'_percent'] = round(($value / $total) * 100);
    } else {
        $stats[$key.'_percent'] = 0;
    }
}
?>
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ONEE Télécom - Gestion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background-color: #f8f9fa;
        }
        #sidebar {
            width: 300px;
            height: 100vh;
            position: fixed;
            background: white;
            box-shadow: 2px 0 15px rgba(0,0,0,0.05);
            overflow-y: auto;
            z-index: 100;
        }
        #main-content {
            margin-left: 280px;
            padding: 2rem;
        }
        .nav-link {
            color: #495057;
            border-radius: 8px;
            margin: 0.25rem 1rem;
            transition: all 0.3s;
            cursor: pointer;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(0, 91, 170, 0.1);
            color: #005baa;
        }
        .nav-link i {
            width: 24px;
            text-align: center;
            margin-right: 10px;
        }
        @media (max-width: 992px) {
            #sidebar {
                margin-left: -280px;
                transition: margin 0.3s ease;
            }
            #sidebar.active {
                margin-left: 0;
            }
            #main-content {
                margin-left: 0;
            }
        }
        .nav-link {
    font-size: 1.50rem !important;
    padding: 0.8rem 1rem !important;
    margin: 0.5rem 1rem !important;
    font-weight: 500 !important;
    display: flex !important;
    align-items: center !important;
}

.nav-link i {
    font-size: 1.3rem !important;
    margin-right: 12px !important;
    width: 26px !important;
}
    </style>
</head>
<body>
    <div id="sidebar">
        <div class="sidebar-brand text-center p-3 border-bottom">
            <img src="oneelogo.jpeg" alt="ONEE Télécom" style="height:100px;">
        </div>
        <ul class="nav flex-column mt-3">
            <li class="nav-item"><a class="nav-link active" data-page="dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" data-page="postes"><i class="bi bi-diagram-3"></i> Postes</a></li>
            <li class="nav-item"><a class="nav-link" data-page="supphf"><i class="bi bi-broadcast-pin"></i> Supports HF</a></li>
            <li class="nav-item"><a class="nav-link" data-page="cpl"><i class="bi bi-lightning-charge"></i> CPL</a></li>
            <li class="nav-item"><a class="nav-link" data-page="equipements"><i class="bi bi-hdd-stack"></i> Équipements</a></li>
            <li class="nav-item mt-3"><a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
        </ul>
    </div>

    <div id="main-content">
        <div id="page-content">
            <!-- Contenu dashboard initial -->
            <h2><i class="bi bi-speedometer2"></i> Tableau de Bord</h2>
            <div class="row mt-4">
                <div class="col-md-3 mb-3">
                    <div class="card border-start border-4 border-primary shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">Postes</h5>
                            <h1><?= $stats['postes'] ?></h1>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-start border-4 border-success shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">Supports HF</h5>
                            <h1><?= $stats['supports'] ?></h1>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-start border-4 border-warning shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">CPL</h5>
                            <h1><?= $stats['cpl'] ?></h1>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-start border-4 border-secondary shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">Équipements</h5>
                            <h1><?= $stats['equipements'] ?></h1>
                        </div>
                    </div>
                </div>
            </div>
            <p>Utilisez le menu à gauche pour naviguer.</p>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Gestion des clics sur sidebar
    document.querySelectorAll('#sidebar .nav-link[data-page]').forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();

            // Retirer active
            document.querySelectorAll('#sidebar .nav-link').forEach(el => el.classList.remove('active'));
            link.classList.add('active');

            // Charger contenu dynamique
            const page = link.getAttribute('data-page');
            loadPage(page);
        });
    });

    // Fonction pour charger une page via AJAX (ex: postes_content.php)
    function loadPage(page, pageNum = 1) {
        // Redirection directe pour dashboard vers dashboard.php
        if (page === 'dashboard') {
            window.location.href = 'dashboard.php';
            return;
        }
        
        fetch(page + '_content.php?page=' + pageNum)
            .then(response => {
                if (!response.ok) throw new Error('Erreur réseau');
                return response.text();
            })
            .then(html => {
                document.getElementById('page-content').innerHTML = html;

                // Mettre à jour URL sans recharger la page
                const url = new URL(window.location);
                url.searchParams.set('page', page);
                if (pageNum > 1) url.searchParams.set('pagenum', pageNum);
                else url.searchParams.delete('pagenum');
                window.history.pushState({}, '', url);

                // Init pagination si nécessaire
                initPageScripts(page);
            })
            .catch(err => {
                document.getElementById('page-content').innerHTML = `<div class="alert alert-danger">${err.message}</div>`;
            });
    }

    // Initialisation scripts (pagination notamment)
    function initPageScripts(page) {
    if(['postes','supphf','cpl','equipements'].includes(page)) {
        document.querySelectorAll('.pagination a.page-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const pageNum = parseInt(this.getAttribute('data-page'));
                if (!isNaN(pageNum) && pageNum > 0) {
                    loadPage(page, pageNum);
                }
            });
        });
    }
}



    // Chargement automatique selon URL au chargement
    window.addEventListener('load', () => {
        const params = new URLSearchParams(window.location.search);
        const page = params.get('page') || 'dashboard';
        const pagenum = parseInt(params.get('pagenum')) || 1;

        // Met à jour active sidebar
        document.querySelectorAll('#sidebar .nav-link').forEach(el => {
            el.classList.toggle('active', el.getAttribute('data-page') === page);
        });

        if(page !== 'dashboard' || pagenum !== 1) {
            loadPage(page, pagenum);
        }
    });

    // Gérer retour/arrière navigateur
    window.addEventListener('popstate', () => {
        const params = new URLSearchParams(window.location.search);
        const page = params.get('page') || 'dashboard';
        const pagenum = parseInt(params.get('pagenum')) || 1;

        // Met à jour active sidebar
        document.querySelectorAll('#sidebar .nav-link').forEach(el => {
            el.classList.toggle('active', el.getAttribute('data-page') === page);
        });

        loadPage(page, pagenum);
    });
</script>

</body>
</html>
