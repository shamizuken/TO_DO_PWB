<?php
require_once 'connexion.php';

$erreurs = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priorite = isset($_POST['priorite']) ? intval($_POST['priorite']) : 0;
    $date_echeance = !empty($_POST['date_echeance']) ? $_POST['date_echeance'] : null;

    if (empty($titre)) {
        $erreurs[] = "Le titre de la tâche est obligatoire.";
    }
    
    if ($priorite < 0 || $priorite > 5) {
        $erreurs[] = "La priorité doit être comprise entre 0 et 5.";
    }

    if (empty($erreurs)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO taches (titre, description, statut, priorite, date_echeance) VALUES (:titre, :description, 'todo', :priorite, :date_echeance)");
            $stmt->execute([
                'titre' => $titre,
                'description' => $description,
                'priorite' => $priorite,
                'date_echeance' => $date_echeance
            ]);
            $success = true;
        } catch (PDOException $e) {
            $erreurs[] = "Erreur lors de l'ajout en base de données : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une tâche</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h2 class="h5 mb-0">Ajouter une nouvelle tâche</h2>
            </div>
            <div class="card-body">
                
                <?php if (!empty($erreurs)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($erreurs as $erreur): ?>
                                <li><?= htmlspecialchars($erreur) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        Tâche ajoutée avec succès ! <a href="index.php" class="alert-link">Retour à la liste</a>
                    </div>
                <?php endif; ?>

                <form action="ajouter.php" method="POST">
                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre de la tâche *</label>
                        <input type="text" name="titre" id="titre" class="form-control" value="<?= htmlspecialchars($_POST['titre'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="3"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="priorite" class="form-label">Priorité (de 0 à 5)</label>
                        <select name="priorite" id="priorite" class="form-select">
                            <?php for ($i = 0; $i <= 5; $i++): ?>
                                <?php $selected = (isset($_POST['priorite']) && intval($_POST['priorite']) === $i) ? 'selected' : ''; ?>
                                <option value="<?= $i ?>" <?= $selected ?>><?= $i ?> <?= $i >= 4 ? '(Haute)' : '' ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="date_echeance" class="form-label">Date d'échéance</label>
                        <input type="date" name="date_echeance" id="date_echeance" class="form-control" value="<?= htmlspecialchars($_POST['date_echeance'] ?? '') ?>">
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="index.php" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">Enregistrer la tâche</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</body>
</html>