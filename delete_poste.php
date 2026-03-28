<?php
/**
 * ONEE Télécom - Suppression de Poste
 * Supprime un poste avec validation et confirmation
 */
include 'config.php';

try {
    // Valider l'ID
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        throw new Exception("ID invalide");
    }
    
    $id = (int)$_GET['id'];
    
    // Vérifier que le poste existe
    $stmt = $conn->prepare("SELECT NomPoste FROM poste WHERE ID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Poste non trouvé");
    }
    
    $poste = $result->fetch_assoc();
    $stmt->close();
    
    // Vérifier qu'il n'est pas utilisé en CPL
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM cpl WHERE PosteS = ? OR PosteD = ?");
    $stmt->bind_param("ss", $poste['NomPoste'], $poste['NomPoste']);
    $stmt->execute();
    $check = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if ($check['count'] > 0) {
        throw new Exception("Impossible de supprimer: ce poste est utilisé dans des CPL");
    }
    
    // Supprimer le poste
    $stmt = $conn->prepare("DELETE FROM poste WHERE ID = ?");
    $stmt->bind_param("i", $id);
    
    if (!$stmt->execute()) {
        throw new Exception("Erreur suppression: " . $stmt->error);
    }
    
    $stmt->close();
    log_error("DELETE_POSTE", "Poste ID $id supprimé avec succès");
    
    // Redirection avec message de succès
    header("Location: poste.php?success=Poste supprimé avec succès");
    
} catch (Exception $e) {
    log_error("DELETE_POSTE_ERROR", $e->getMessage());
    header("Location: poste.php?error=" . urlencode($e->getMessage()));
}
?>