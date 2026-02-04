<?php
// Récupérer les taches avec filtres et recherche
$taches = getTaches();

// Appliquer la recherche si présente
if (isset($_GET['recherche']) && !empty($_GET['recherche'])) {
    $taches = rechercherTaches($_GET['recherche']);
}

// Appliquer les filtres
if (isset($_GET['filtreStatut']) || isset($_GET['filtrePriorite'])) {
    $statut = $_GET['filtreStatut'] ?? '';
    $priorite = $_GET['filtrePriorite'] ?? '';
    $taches = filtrerTaches($statut, $priorite);
}

// Afficher les messages de succes
if (isset($_GET['success'])) {
    $message = '';
    switch ($_GET['success']) {
        case 'ajout': $message = 'Tâche ajoutée avec succès !'; break;
        case 'modification': $message = 'Tâche modifiée avec succès !'; break;
        case 'suppression': $message = 'Tâche supprimée avec succès !'; break;
        case 'statut': $message = 'Statut changé avec succès !'; break;
    }
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">' . $message . 
         '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}
?>

<h1 class="mt-4">Gestion des Tâches</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="?page=dashboard">Tableau de bord</a></li>
    <li class="breadcrumb-item active">Tâches</li>
</ol>

<div class="row">
    <!-- FORMULAIRE D'AJOUT -->
    <div class="col-xl-4">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-plus me-1"></i>
                Ajouter une tâche
            </div>
            <div class="card-body">
                <form action="traitements/action.php" method="POST">
                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre</label>
                        <input type="text" class="form-control" id="titre" name="titre" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="priorite" class="form-label">Priorité</label>
                        <select class="form-select" id="priorite" name="priorite" required>
                            <option value="basse">Basse</option>
                            <option value="moyenne" selected>Moyenne</option>
                            <option value="haute">Haute</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="date_limite" class="form-label">Date limite</label>
                        <input type="date" class="form-control" id="date_limite" name="date_limite" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="responsable" class="form-label">Responsable (Nom et Prénom)</label>
                        <input type="text" class="form-control" id="responsable" name="responsable" required>
                    </div>
                    
                    <button type="submit" name="ajouterTache" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- LISTE DES TACHES -->
    <div class="col-xl-8">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-list me-1"></i>
                Liste des taches
            </div>
            <div class="card-body">
                <!-- Barre de recherche et filtres -->
                <form method="GET" class="mb-3">
                    <input type="hidden" name="page" value="indexTache">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <input type="text" class="form-control" name="recherche" 
                                   placeholder="Rechercher..." value="<?= $_GET['recherche'] ?? '' ?>">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" name="filtreStatut">
                                <option value="">Tous les statuts</option>
                                <option value="a_faire" <?= (($_GET['filtreStatut'] ?? '') == 'a_faire') ? 'selected' : '' ?>>A faire</option>
                                <option value="en_cours" <?= (($_GET['filtreStatut'] ?? '') == 'en_cours') ? 'selected' : '' ?>>En cours</option>
                                <option value="terminee" <?= (($_GET['filtreStatut'] ?? '') == 'terminee') ? 'selected' : '' ?>>Terminée</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" name="filtrePriorite">
                                <option value="">Toutes priorités</option>
                                <option value="basse" <?= (($_GET['filtrePriorite'] ?? '') == 'basse') ? 'selected' : '' ?>>Basse</option>
                                <option value="moyenne" <?= (($_GET['filtrePriorite'] ?? '') == 'moyenne') ? 'selected' : '' ?>>Moyenne</option>
                                <option value="haute" <?= (($_GET['filtrePriorite'] ?? '') == 'haute') ? 'selected' : '' ?>>Haute</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Tableau des tâches -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Titre</th>
                                <th>Responsable</th>
                                <th>Priorité</th>
                                <th>Statut</th>
                                <th>Date limite</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($taches)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">Aucune tache trouvée</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($taches as $tache): ?>
                                    <tr class="<?= estEnRetard($tache) ? 'table-danger' : '' ?>">
                                        <td><?= $tache['id'] ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($tache['titre']) ?></strong>
                                            <br>
                                            <small class="text-muted"><?= htmlspecialchars($tache['description']) ?></small>
                                            <?php if (estEnRetard($tache)): ?>
                                                <br><span class="badge bg-danger"><i class="fas fa-exclamation-triangle"></i> EN RETARD</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($tache['responsable']) ?></td>
                                        <td>
                                            <?php
                                            $badgeClass = [
                                                'basse' => 'bg-secondary',
                                                'moyenne' => 'bg-warning',
                                                'haute' => 'bg-danger'
                                            ];
                                            ?>
                                            <span class="badge <?= $badgeClass[$tache['priorite']] ?>">
                                                <?= ucfirst($tache['priorite']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $statutLabels = [
                                                'a_faire' => ['label' => 'À faire', 'class' => 'bg-warning'],
                                                'en_cours' => ['label' => 'En cours', 'class' => 'bg-primary'],
                                                'terminee' => ['label' => 'Terminée', 'class' => 'bg-success']
                                            ];
                                            $statut = $statutLabels[$tache['statut']];
                                            ?>
                                            <span class="badge <?= $statut['class'] ?>">
                                                <?= $statut['label'] ?>
                                            </span>
                                            <br>
                                            <?php if ($tache['statut'] == 'a_faire'): ?>
                                                <a href="traitements/action.php?changerStatut=<?= $tache['id'] ?>&statut=en_cours" 
                                                   class="badge bg-info text-white mt-1" style="text-decoration: none;">
                                                    → En cours
                                                </a>
                                            <?php elseif ($tache['statut'] == 'en_cours'): ?>
                                                <a href="traitements/action.php?changerStatut=<?= $tache['id'] ?>&statut=terminee" 
                                                   class="badge bg-success text-white mt-1" style="text-decoration: none;">
                                                    → Terminée
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($tache['date_limite'])) ?></td>
                                        <td>
                                            <?php if ($tache['statut'] != 'terminee'): ?>
                                                <a href="?page=modifierTache&id=<?= $tache['id'] ?>" 
                                                   class="btn btn-sm btn-warning" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="traitements/action.php?supprimerTache=<?= $tache['id'] ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')"
                                               title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
