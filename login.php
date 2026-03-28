<?php
session_start();
require 'config.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Redirection si déjà connecté
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

// Initialisation des variables
$register_mode = isset($_GET['action']) && $_GET['action'] === 'register';
$error = null;
$success = null;
$username = '';
$valid_users = [
    'admin' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' // password = "password"
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = strtolower(trim($_POST['username'] ?? ''));
    $password = $_POST['password'] ?? '';
    
    if ($register_mode) {
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Validation de l'inscription
        if (empty($username) || empty($password) || empty($confirm_password)) {
            $error = "Tous les champs sont obligatoires";
        } elseif (strlen($password) < 8) {
            $error = "Le mot de passe doit contenir au moins 8 caractères";
        } elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $error = "Le mot de passe doit contenir au moins une majuscule et un chiffre";
        } elseif ($password !== $confirm_password) {
            $error = "Les mots de passe ne correspondent pas";
        } elseif (array_key_exists($username, $valid_users)) {
            $error = "Ce nom d'utilisateur existe déjà";
        } else {
            // Enregistrement sécurisé
            $valid_users[$username] = password_hash($password, PASSWORD_DEFAULT);
            $success = "Inscription réussie! Vous pouvez maintenant vous connecter.";
            $register_mode = false;
        }
    } else {
        // Validation de la connexion
        if (empty($username) || empty($password)) {
            $error = "Nom d'utilisateur et mot de passe requis";
        } elseif (array_key_exists($username, $valid_users)) {
            if (password_verify($password, $valid_users[$username])) {
                $_SESSION['user'] = $username;
                $_SESSION['last_activity'] = time();
                header('Location: index.php');
                exit();
            } else {
                $error = "Mot de passe incorrect";
            }
        } else {
            $error = "Nom d'utilisateur inconnu";
        }
    }
}
?>

<!-- Le reste du code HTML/CSS reste inchangé -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $register_mode ? 'Inscription' : 'Connexion' ?> - ONEE Télécom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --onee-blue: #005baa;
            --onee-light-blue: #e6f0fa;
            --onee-dark-blue: #003f7d;
            --onee-gray: #f8f9fa;
            --onee-success: #28a745;
        }

        body {
            background: linear-gradient(135deg, var(--onee-light-blue), #ffffff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Montserrat', 'Segoe UI', sans-serif;
        }

        .login-container {
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
        }

        .login-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(0, 91, 170, 0.18);
            overflow: hidden;
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
        }

        .login-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 18px 45px rgba(0, 91, 170, 0.22);
        }

        .login-header {
            background: linear-gradient(135deg, var(--onee-blue), var(--onee-dark-blue));
            color: white;
            text-align: center;
            padding: 2.8rem 1rem;
            position: relative;
            overflow: hidden;
        }

        .login-header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: rgba(255, 255, 255, 0.4);
        }

        .login-header::after {
            content: "";
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .login-header img {
            max-height: 80px;
            margin-bottom: 20px;
            filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.16));
            transition: transform 0.3s ease;
        }

        .login-header:hover img {
            transform: scale(1.05);
        }

        .login-header h4 {
            font-weight: 600;
            margin-bottom: 0.5rem;
            letter-spacing: 0.8px;
            position: relative;
            z-index: 1;
        }

        .login-header p {
            font-weight: 300;
            opacity: 0.9;
            margin-bottom: 0;
            position: relative;
            z-index: 1;
        }

        .login-body {
            background: white;
            padding: 2.8rem;
        }

        .form-label {
            font-weight: 500;
            color: var(--onee-dark-blue);
            margin-bottom: 0.6rem;
            font-size: 0.95rem;
        }

        .form-control {
            padding: 13px 16px;
            border-radius: 10px;
            border: 1px solid #d1d9e6;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .form-control:focus {
            border-color: var(--onee-blue);
            box-shadow: 0 0 0 0.25rem rgba(0, 91, 170, 0.18);
        }

        .input-group-text {
            background-color: var(--onee-gray);
            border-color: #d1d9e6;
            color: var(--onee-blue);
            border-radius: 10px 0 0 10px !important;
        }

        .btn-onee {
            background: linear-gradient(135deg, var(--onee-blue), var(--onee-dark-blue));
            border: none;
            padding: 13px;
            border-radius: 10px;
            font-weight: 500;
            letter-spacing: 0.8px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 4px 8px rgba(0, 91, 170, 0.15);
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .btn-onee:hover {
            background: linear-gradient(135deg, var(--onee-dark-blue), var(--onee-blue));
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 91, 170, 0.2);
            letter-spacing: 1px;
        }

        .btn-onee:active {
            transform: translateY(0);
        }

        .btn-register {
            background: white;
            color: var(--onee-blue);
            border: 1px solid var(--onee-blue);
        }

        .btn-register:hover {
            background: var(--onee-light-blue);
            color: var(--onee-dark-blue);
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        .alert-danger {
            background-color: #fde8e8;
            color: #c82333;
        }

        .alert-success {
            background-color: #e8f8f0;
            color: var(--onee-success);
        }

        .footer-note {
            text-align: center;
            margin-top: 30px;
            font-size: 0.82rem;
            color: #6c757d;
            letter-spacing: 0.3px;
        }

        .auth-switch {
            text-align: center;
            margin-top: 1.8rem;
            font-size: 0.92rem;
        }

        .auth-switch a {
            color: var(--onee-blue);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .auth-switch a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 0;
            background-color: var(--onee-blue);
            transition: width 0.3s ease;
        }

        .auth-switch a:hover {
            color: var(--onee-dark-blue);
        }

        .auth-switch a:hover::after {
            width: 100%;
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.7s cubic-bezier(0.175, 0.885, 0.32, 1.1) forwards;
        }

        /* Checkbox styling */
        .form-check-input:checked {
            background-color: var(--onee-blue);
            border-color: var(--onee-blue);
        }

        /* Logo animation */
        @keyframes logoFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-8px);
            }
        }

        .logo-float {
            animation: logoFloat 6s ease-in-out infinite;
        }
    </style>
</head>
<body>
    <div class="login-container animate-fadeInUp">
        <div class="card login-card">
            <div class="login-header">
                <img src="oneelogoo.jpeg" alt="ONEE Télécom" class="img-fluid logo-float">
                <h4><?= $register_mode ? 'Création de compte' : 'Bienvenue' ?></h4>
                <p><?= $register_mode ? 'Rejoignez notre plateforme' : 'Nous sommes heureux de vous avoir de retour' ?></p>
            </div>
            <div class="login-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($success) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" novalidate>
                    <div class="mb-3">
                        <label for="username" class="form-label">Nom d'utilisateur</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                            <input type="text" class="form-control" id="username" name="username" 
                                   placeholder="<?= $register_mode ? 'Choisissez un nom d\'utilisateur' : 'Entrez votre nom d\'utilisateur' ?>" 
                                   required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="<?= $register_mode ? 'Créez un mot de passe sécurisé' : 'Entrez votre mot de passe' ?>" 
                                   required>
                        </div>
                    </div>

                    <?php if ($register_mode): ?>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                   placeholder="Confirmez votre mot de passe" required>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">Se souvenir de moi</label>
                    </div>
                    <?php endif; ?>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-onee">
                            <i class="bi bi-<?= $register_mode ? 'person-plus' : 'box-arrow-in-right' ?> me-2"></i> 
                            <?= $register_mode ? 'S\'inscrire' : 'Connexion' ?>
                        </button>
                    </div>
                </form>

                <div class="auth-switch">
                    <?php if ($register_mode): ?>
                    Déjà un compte? <a href="?action=login">Se connecter</a>
                    <?php else: ?>
                    Vous n'avez pas de compte? <a href="?action=register">S'inscrire</a>
                    <?php endif; ?>
                </div>

                <div class="footer-note">
                    © 2025 ONEE - Télécom. Tous droits réservés.<br>
                    <small>Version 2.1.0</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation for form elements
            const animateElements = (selector, delay) => {
                const elements = document.querySelectorAll(selector);
                elements.forEach((el, index) => {
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(20px)';
                    el.style.animation = `fadeInUp 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.1) ${index * delay}s forwards`;
                });
            };

            animateElements('.form-control, .form-check-input', 0.1);
            animateElements('.btn-onee', 0.3);
            animateElements('.auth-switch', 0.4);
            
            // Add focus effect for inputs
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.querySelector('.input-group-text').style.backgroundColor = 'var(--onee-light-blue)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.querySelector('.input-group-text').style.backgroundColor = 'var(--onee-gray)';
                });
            });
        });
    </script>
</body>
</html>