<?php
include 'config.php';

// Vérification de l'ID et de la méthode
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    
    if ($id && $id > 0) {
        // Préparation de la requête pour éviter les injections SQL
        $stmt = $conn->prepare("DELETE FROM cpl WHERE ID = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "L'équipement CPL a été supprimé avec succès.";
        } else {
            $_SESSION['error_message'] = "Erreur lors de la suppression de l'équipement CPL.";
        }
        
        $stmt->close();
    } else {
        $_SESSION['error_message'] = "ID d'équipement invalide.";
    }
} else {
    $_SESSION['error_message'] = "Requête invalide.";
}

// Redirection vers la liste des équipements
header("Location: cpl.php");
exit;
?>