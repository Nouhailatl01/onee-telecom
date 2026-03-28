<?php
/**
 * ONEE Télécom - Suppression d'Équipement
 */
include 'config.php';

try {
    if (!isset(['id']) || !is_numeric(['id'])) {
        throw new Exception("ID invalide");
    }
    
     = (int)['id'];
     = ->prepare("SELECT ID FROM equipements WHERE ID = ?");
    ->bind_param("i", );
    ->execute();
     = ->get_result();
    
    if (->num_rows === 0) {
        throw new Exception("Équipement non trouvé");
    }
    
    ->close();
    
     = ->prepare("DELETE FROM equipements WHERE ID = ?");
    ->bind_param("i", );
    if (!->execute()) throw new Exception("Erreur suppression");
    ->close();
    
    log_error("DELETE_EQUIPEMENT", "ID  supprimé");
    header("Location: equipements.php?success=Supprimé");
    
} catch (Exception ) {
    log_error("DELETE_EQUIPEMENT_ERROR", ->getMessage());
    header("Location: equipements.php?error=" . urlencode(->getMessage()));
}
?>
