<?php
function isLoggedIn() {
    return isset($_SESSION['user']);
}

function protectPage() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
    
    // Vérifier l'inactivité (30 minutes)
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
        session_unset();
        session_destroy();
        header('Location: login.php?timeout=1');
        exit();
    }
    $_SESSION['last_activity'] = time();
}
?>