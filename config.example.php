<?php
/**
 * ONEE Télécom - Configuration Example
 * 
 * INSTRUCTIONS:
 * 1. Duplicatez ce fichier et renommez-le en "config.php"
 * 2. Remplissez les paramètres avec vos propres valeurs
 * 3. Gardez ce fichier en safe - NE LE SUPPRIMEZ PAS
 * 
 * ⚠️ ATTENTION: Ne commitez JAMAIS config.php sur Git!
 */

// ==================== CONFIGURATION DB ====================
// Définir vos paramètres de connexion à la base de données

$host = "localhost";           // Serveur MySQL (localhost pour WAMP)
$user = "root";                // Utilisateur MySQL (root par défaut)
$password = "";                // Mot de passe MySQL (vide pour WAMP local)
$dbname = "onee_telecom";      // Nom de la base de données

// ==================== CONFIGURATION GLOBALE ====================
date_default_timezone_set('Africa/Casablanca');
error_reporting(E_ALL);
ini_set('display_errors', 0); // Ne pas afficher les erreurs en production
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');

// ==================== CONNEXION DB AVEC GESTION D'ERREURS ====================
try {
    $conn = new mysqli($host, $user, $password, $dbname);
    
    // Vérifier la connexion
    if ($conn->connect_error) {
        throw new Exception("Erreur de connexion BD: " . $conn->connect_error);
    }
    
    // Définir le charset UTF-8
    if (!$conn->set_charset("utf8mb4")) {
        throw new Exception("Erreur charset: " . $conn->error);
    }
} catch (Exception $e) {
    log_error("DB_CONNECTION", $e->getMessage());
    die("❌ Erreur de connexion à la base de données. Veuillez contacter l'administrateur.");
}

// ==================== FONCTIONS UTILITAIRES ====================

/**
 * Fonction de logging des erreurs
 * @param string $category - Catégorie de l'erreur
 * @param string $message - Message d'erreur
 */
function log_error($category, $message) {
    $log_file = __DIR__ . '/error.log';
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] [$category] $message\n";
    error_log($log_message, 3, $log_file);
}

/**
 * Sécuriser les sorties HTML (prévient les attaques XSS)
 * @param mixed $data - Données à sécuriser
 * @return string - Données échappées
 */
function safe_output($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Sécuriser les entrées de formulaire
 * @param string $input - Entrée à sécuriser
 * @return string - Entrée nettoyée
 */
function sanitize_input($input) {
    return trim(htmlspecialchars($input, ENT_QUOTES, 'UTF-8'));
}

/**
 * Vérifier les doublons dans une table
 * @param mysqli $conn - Connexion DB
 * @param string $table - Nom de la table
 * @param string $column - Colonne à vérifier
 * @param string $value - Valeur à chercher
 * @param int|null $id - ID à exclure (pour UPDATE)
 * @return bool - True si doublon existe
 */
function check_duplicate($conn, $table, $column, $value, $id = null) {
    try {
        $query = "SELECT COUNT(*) as count FROM $table WHERE $column = ?";
        if ($id !== null) {
            $query .= " AND ID != ?";
        }
        
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Erreur préparation: " . $conn->error);
        }
        
        if ($id !== null) {
            $stmt->bind_param("si", $value, $id);
        } else {
            $stmt->bind_param("s", $value);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row['count'] > 0;
    } catch (Exception $e) {
        log_error("CHECK_DUPLICATE", $e->getMessage());
        return false;
    }
}

/**
 * Valider un fichier uploadé
 * @param array $file - Fichier $_FILES
 * @param array $types - Types autorisés (ex: ['jpg', 'png'])
 * @param int $max_size - Taille max en bytes
 * @return bool|string - True si valide, sinon message d'erreur
 */
function validate_file($file, $types = ['jpg', 'jpeg', 'png'], $max_size = 2097152) {
    if ($file['error'] !== 0) {
        return "Erreur lors du chargement du fichier";
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $types)) {
        return "Format de fichier non autorisé. Formats acceptés: " . implode(", ", $types);
    }
    
    if ($file['size'] > $max_size) {
        return "Le fichier est trop volumineux. Maximum: " . ($max_size / 1048576) . " MB";
    }
    
    return true;
}

/**
 * Exécuter une requête préparée de manière sécurisée
 * @param mysqli $conn - Connexion DB
 * @param string $query - Requête SQL
 * @param array $params - Paramètres à binder
 * @param string $types - Types de paramètres (ex: 'ssi' pour string, string, int)
 * @return mysqli_result|bool - Résultat ou false
 */
function execute_query($conn, $query, $params = [], $types = '') {
    try {
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Erreur préparation: " . $conn->error);
        }
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        if (!$stmt->execute()) {
            throw new Exception("Erreur exécution: " . $stmt->error);
        }
        
        return $stmt->get_result();
    } catch (Exception $e) {
        log_error("EXECUTE_QUERY", $e->getMessage());
        return false;
    }
}

?>
