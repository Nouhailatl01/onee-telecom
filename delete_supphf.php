<?php
/**
 * ONEE Télécom - Suppression de Support HF
 */
include 'config.php';

try {
    if (!isset(['id']) || !is_numeric(['id'])) {
        throw new Exception("ID invalide");
    }
    
     = (int)['id'];
     = ->prepare("SELECT NomSupport FROM supphf WHERE ID = ?");
    ->bind_param("i", );
    ->execute();
     = ->get_result();
    
    if (->num_rows === 0) {
        throw new Exception("Support non trouvé");
    }
    
     = ->fetch_assoc();
    ->close();
    
     = ->prepare("SELECT COUNT(*) as count FROM cpl WHERE SuppHF = ?");
    ->bind_param("s", ['NomSupport']);
    ->execute();
     = ->get_result()->fetch_assoc();
    ->close();
    
    if (['count'] > 0) {
        throw new Exception("Impossible: utilisé dans des CPL");
    }
    
     = ->prepare("DELETE FROM supphf WHERE ID = ?");
    ->bind_param("i", );
    if (!->execute()) throw new Exception("Erreur suppression");
    ->close();
    
    log_error("DELETE_SUPPHF", "ID  supprimé");
    header("Location: supphf.php?success=Supprimé");
    
} catch (Exception ) {
    log_error("DELETE_SUPPHF_ERROR", ->getMessage());
    header("Location: supphf.php?error=" . urlencode(->getMessage()));
}
?>
