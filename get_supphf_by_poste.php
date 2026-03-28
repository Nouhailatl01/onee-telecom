<?php
require_once 'config.php';

header('Content-Type: application/json');

if (isset($_GET['poste'])) {
    $poste = $_GET['poste'];

    $stmt = $conn->prepare("SELECT DISTINCT Depart, Phase FROM supphf WHERE PosteS = ?");
    $stmt->bind_param("s", $poste);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'Depart' => $row['Depart'],
            'Phase' => $row['Phase']
        ];
    }

    echo json_encode($data);
}
?>
