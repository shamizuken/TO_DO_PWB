<?php
header('Content-Type: application/json');
require_once 'connexion.php';

$sql = "SELECT * FROM taches WHERE 1=1";
$params = [];

if (!empty($_GET['statut'])) {
    $sql .= " AND statut = :statut";
    $params['statut'] = $_GET['statut'];
}

if (!empty($_GET['priorite']) && $_GET['priorite'] === 'haute') {
    $sql .= " AND priorite >= 4";
}

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $taches = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    echo json_encode(['erreur' => 'Erreur lors de la récupération : ' . $e->getMessage()]);
}
?>