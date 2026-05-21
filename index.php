<?php
require_once 'connexion.php';

$stmt = $pdo->query("SELECT * FROM taches ORDER BY priorite DESC, date_echeance ASC");
$taches = $stmt->fetchAll(PDO::FETCH_ASSOC);

$groupes = [
    'todo' => [],
    'progress' => [],
    'done' => []
];

foreach($taches as $tache) {
    $groupes[$tache['statut']][] = $tache;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Gestionnaire de Tâches</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; margin: 30px; }
        .header-actions { margin-bottom: 20px; display: flex; gap: 15px; }
        .btn-add { background: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .btn-api { background: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; }
        
        .board { display: flex; gap: 20px; align-items: flex-start; }
        .column { flex: 1; background: #e2e8f0; padding: 15px; border-radius: 8px; min-height: 400px; }
        .column h3 { text-align: center; margin-top: 0; color: #334155; text-transform: uppercase; font-size: 14px; letter-spacing: 1px; }
        
        .task-card { background: white; padding: 15px; margin-bottom: 12px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); position: relative; }
        .task-title { font-weight: bold; font-size: 16px; margin: 0 0 8px 0; color: #1e293b; }
        .task-desc { font-size: 14px; color: #64748b; margin-bottom: 10px; }
        
        .task-meta { display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: #94a3b8; margin-bottom: 10px; }
        .badge-priority { padding: 2px 6px; border-radius: 4px; color: white; font-weight: bold; }
        
        .actions-links { display: flex; gap: 8px; border-top: 1px solid #f1f5f9; padding-top: 8px; justify-content: flex-end; }
        .actions-links a { font-size: 12px; text-decoration: none; padding: 3px 6px; background: #f1f5f9; color: #475569; border-radius: 4px; border: 1px solid #cbd5e1; }
        .actions-links a:hover { background: #cbd5e1; }
    </style>
</head>
<body>

<h2>📋 Tableau de bord de mes tâches</h2>

<div class="header-actions">
    <a href="ajouter.php" class="btn-add">+ Ajouter une tâche</a>
    <a href="api.php" target="_blank" class="btn-api">Consulter l'API JSON</a>
</div>

<div class="board">

    <!-- COLONNE À FAIRE -->
    <div class="column">
        <h3>À Faire (<?= count($groupes['todo']) ?>)</h3>
        <?php foreach($groupes['todo'] as $tache): ?>
            <div class="task-card">
                <p class="task-title"><?= htmlspecialchars($tache['titre']) ?></p>
                <p class="task-desc"><?= htmlspecialchars($tache['description']) ?></p>
                <div class="task-meta">
                    <span>Échéance : <?= htmlspecialchars($tache['date_echeance']) ?></span>
                    <?php 
                        $p = $tache['priorite'];
                        $color = $p >= 4 ? '#ef4444' : ($p >= 2 ? '#f59e0b' : '#94a3b8');
                    ?>
                    <span class="badge-priority" style="background: <?= $color ?>;">P: <?= $p ?></span>
                </div>
                <div class="actions-links">
                    <a href="traitement.php?action=changer_statut&id=<?= $tache['id'] ?>&nouveau=progress">▶ Démarrer</a>
                    <a href="traitement.php?action=changer_statut&id=<?= $tache['id'] ?>&nouveau=done">✓ Terminer</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- COLONNE EN COURS -->
    <div class="column">
        <h3>En Cours (<?= count($groupes['progress']) ?>)</h3>
        <?php foreach($groupes['progress'] as $tache): ?>
            <div class="task-card">
                <p class="task-title"><?= htmlspecialchars($tache['titre']) ?></p>
                <p class="task-desc"><?= htmlspecialchars($tache['description']) ?></p>
                <div class="task-meta">
                    <span>Échéance : <?= htmlspecialchars($tache['date_echeance']) ?></span>
                    <?php 
                        $p = $tache['priorite'];
                        $color = $p >= 4 ? '#ef4444' : ($p >= 2 ? '#f59e0b' : '#94a3b8');
                    ?>
                    <span class="badge-priority" style="background: <?= $color ?>;">P: <?= $p ?></span>
                </div>
                <div class="actions-links">
                    <a href="traitement.php?action=changer_statut&id=<?= $tache['id'] ?>&nouveau=todo">↩ Reculer</a>
                    <a href="traitement.php?action=changer_statut&id=<?= $tache['id'] ?>&nouveau=done">✓ Terminer</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- COLONNE TERMINÉ -->
    <div class="column">
        <h3>Terminé (<?= count($groupes['done']) ?>)</h3>
        <?php foreach($groupes['done'] as $tache): ?>
            <div class="task-card" style="opacity: 0.7;">
                <p class="task-title" style="text-decoration: line-through;"><?= htmlspecialchars($tache['titre']) ?></p>
                <p class="task-desc"><?= htmlspecialchars($tache['description']) ?></p>
                <div class="task-meta">
                    <span>Échéance : <?= htmlspecialchars($tache['date_echeance']) ?></span>
                    <span class="badge-priority" style="background: #10b981;">Fait</span>
                </div>
                <div class="actions-links">
                    <a href="traitement.php?action=changer_statut&id=<?= $tache['id'] ?>&nouveau=progress">🔧 Réouvrir</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>