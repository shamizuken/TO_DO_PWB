<?php
require_once 'connexion.php';

$action = $_GET['action'] ?? '';

if ($action === 'changer_statut') {

    $id = intval($_GET['id']);
    $nouveau = $_GET['nouveau'];

    $stmt = $pdo->prepare("UPDATE taches SET statut = :statut WHERE id = :id");
    $stmt->execute([
        'statut' => $nouveau,
        'id' => $id
    ]);
}

header("Location: index.php");
exit;
?>