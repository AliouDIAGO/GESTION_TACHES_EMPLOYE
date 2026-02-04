<?php
// Récupérer l'ID de la tâche à modifier
if (!isset($_GET['id'])) {
    header("Location: ?page=indexTache");
    exit;
}

$tache = getTacheById($_GET['id']);

if (!$tache) {
    echo '<div class="alert alert-danger">Tâche introuvable</div>';
    exit;
}

// Vérifier que la tâche n'est pas terminée
if ($tache['statut'] == 'terminee') {
    echo '<div class="alert alert-warning">Vous ne pouvez pas modifier une tâche terminée.</div>';
    echo '<a href="?page=indexTache" class="btn btn-primary">Retour à la liste</a>';
    exit;
}
?>

<h1 class="mt-4">Modifier une tache</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="?page=dashboard">Tableau de bord</a></li>
    <li class="breadcrumb-item"><a href="?page=indexTache">Taches</a></li>
    <li class="breadcrumb-item active">Modifier</li>
</ol>

<div class="row">
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header bg-warning text-white">
                <i class="fas fa-edit me-1"></i>
                Modifier la tache #<?= $tache['id'] ?>
            </div>
            <div class="card-body">
                <form action="traitements/action.php" method="POST">
                    <input type="hidden" name="id" value="<?= $tache['id'] ?>">
                    
                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre</label>
                        <input type="text" class="form-control" id="titre" name="titre" 
                               value="<?= htmlspecialchars($tache['titre']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required><?= htmlspecialchars($tache['description']) ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="priorite" class="form-label">Priorité</label>
                        <select class="form-select" id="priorite" name="priorite" required>
                            <option value="basse" <?= $tache['priorite'] == 'basse' ? 'selected' : '' ?>>Basse</option>
                            <option value="moyenne" <?= $tache['priorite'] == 'moyenne' ? 'selected' : '' ?>>Moyenne</option>
                            <option value="haute" <?= $tache['priorite'] == 'haute' ? 'selected' : '' ?>>Haute</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="date_limite" class="form-label">Date limite</label>
                        <input type="date" class="form-control" id="date_limite" name="date_limite" 
                               value="<?= $tache['date_limite'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="responsable" class="form-label">Responsable (Nom et Prénom)</label>
                        <input type="text" class="form-control" id="responsable" name="responsable" 
                               value="<?= htmlspecialchars($tache['responsable']) ?>" required>
                    </div>
                    
                    <div class="alert alert-info">
                        <strong>Statut actuel :</strong> 
                        <?php
                        $statutLabels = [
                            'a_faire' => 'À faire',
                            'en_cours' => 'En cours',
                            'terminee' => 'Terminée'
                        ];
                        echo $statutLabels[$tache['statut']];
                        ?>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" name="modifierTache" class="btn btn-warning">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="?page=indexTache" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-info-circle me-1"></i>
                Informations de la tache
            </div>
            <div class="card-body">
                <p><strong>Date de création :</strong> <?= date('d/m/Y', strtotime($tache['date_creation'])) ?></p>
                <p><strong>Statut :</strong> 
                    <?php
                    $badgeClass = [
                        'a_faire' => 'bg-warning',
                        'en_cours' => 'bg-primary',
                        'terminee' => 'bg-success'
                    ];
                    ?>
                    <span class="badge <?= $badgeClass[$tache['statut']] ?>">
                        <?= $statutLabels[$tache['statut']] ?>
                    </span>
                </p>
                <?php if (estEnRetard($tache)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Attention :</strong> Cette tache est en retard !
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
