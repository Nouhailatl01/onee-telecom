
<?php
// Affichage des erreurs pour debug (à retirer en production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connexion à la base de données MySQLi (modifie avec tes infos)
$mysqli = new mysqli('localhost', 'ton_user', 'ton_mdp', 'nom_de_la_base');
if ($mysqli->connect_error) {
    die('Erreur de connexion : ' . $mysqli->connect_error);
}

// Assure que la connexion utilise utf8mb4
$mysqli->set_charset("utf8mb4");

// Requête pour récupérer la colonne obs
$sql = "SELECT obs FROM supphf";
$result = $mysqli->query($sql);

if (!$result) {
    die("Erreur lors de la requête : " . $mysqli->error);
}

// Début du tableau HTML
echo '<table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">';
echo '<thead style="background-color: #f2f2f2;">';
echo '<tr><th>Observations</th></tr>';
echo '</thead>';
echo '<tbody>';

// Affichage des données
if ($result->num_rows === 0) {
    echo '<tr><td>Aucune donnée disponible</td></tr>';
} else {
    while ($row = $result->fetch_assoc()) {
        // Affichage en sécurisant les caractères spéciaux HTML et en conservant les retours à la ligne
        echo '<tr><td>' . nl2br(htmlspecialchars($row['obs'])) . '</td></tr>';
    }
}

echo '</tbody>';
echo '</table>';

$mysqli->close();
?>
