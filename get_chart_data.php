<?php
include 'config.php';

header('Content-Type: application/json');

$chart = $_GET['chart'] ?? '';

try {
    switch ($chart) {
        case 'supports_by_poste':
            $result = $conn->query("
                SELECT p.NomPoste as label, COUNT(s.ID) as value 
                FROM poste p
                LEFT JOIN supphf s ON p.ID = s.PosteID
                GROUP BY p.ID
                ORDER BY value DESC
                LIMIT 5
            ");
            $data = ['labels' => [], 'values' => []];
            while ($row = $result->fetch_assoc()) {
                $data['labels'][] = $row['label'];
                $data['values'][] = $row['value'];
            }
            break;
            
        case 'maintenances_by_month':
            $result = $conn->query("
                SELECT 
                    DATE_FORMAT(date_intervention, '%Y-%m') as month,
                    SUM(CASE WHEN type = 'Préventive' THEN 1 ELSE 0 END) as preventive,
                    SUM(CASE WHEN type = 'Corrective' THEN 1 ELSE 0 END) as corrective
                FROM maintenances
                WHERE date_intervention >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                GROUP BY month
                ORDER BY month
            ");
            $data = ['months' => [], 'preventive' => [], 'corrective' => []];
            while ($row = $result->fetch_assoc()) {
                $data['months'][] = date('M Y', strtotime($row['month']));
                $data['preventive'][] = $row['preventive'];
                $data['corrective'][] = $row['corrective'];
            }
            break;
            
        case 'equipment_status':
            $result = $conn->query("
                SELECT 
                    statut as label,
                    COUNT(*) as value
                FROM equipements
                GROUP BY statut
            ");
            $data = ['labels' => [], 'values' => []];
            while ($row = $result->fetch_assoc()) {
                $data['labels'][] = $row['label'];
                $data['values'][] = $row['value'];
            }
            break;
            
        default:
            $data = ['error' => 'Chart type not specified'];
    }
    
    echo json_encode($data);
    
} catch (mysqli_sql_exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}