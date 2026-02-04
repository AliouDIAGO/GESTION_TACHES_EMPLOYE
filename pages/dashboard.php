<?php
$stats = getStatistiques();
?>

<h1 class="mt-4">Tableau de Bord</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Statistiques des taches</li>
</ol>

<div class="row">
    <!-- Total des taches -->
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <h2><?= $stats['total'] ?></h2>
                <p>Total des taches</p>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="?page=indexTache">Voir les taches</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <!-- Taches terminées -->
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <h2><?= $stats['terminees'] ?></h2>
                <p>Taches terminées</p>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="?page=indexTache">Voir détails</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <!-- Pourcentage terminé -->
    <div class="col-xl-3 col-md-6">
        <div class="card bg-info text-white mb-4">
            <div class="card-body">
                <h2><?= $stats['pourcentage'] ?>%</h2>
                <p>Taux de réalisation</p>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <span class="small text-white">Progression globale</span>
                <div class="small text-white"><i class="fas fa-chart-line"></i></div>
            </div>
        </div>
    </div>

    <!-- Taches en retard -->
    <div class="col-xl-3 col-md-6">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body">
                <h2><?= $stats['en_retard'] ?></h2>
                <p>Taches en retard</p>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="?page=indexTache">Voir urgences</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Graphique de progression -->
<div class="row">
    <div class="col-xl-12">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-pie me-1"></i>
                Répartition des taches par statut
            </div>
            <div class="card-body">
                <?php
                $taches = getTaches();
                $aFaire = count(array_filter($taches, fn($t) => $t['statut'] == 'a_faire'));
                $enCours = count(array_filter($taches, fn($t) => $t['statut'] == 'en_cours'));
                $terminees = count(array_filter($taches, fn($t) => $t['statut'] == 'terminee'));
                ?>
                <div class="row">
                    <div class="col-md-4 text-center">
                        <h3 class="text-warning"><?= $aFaire ?></h3>
                        <p>À faire</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <h3 class="text-primary"><?= $enCours ?></h3>
                        <p>En cours</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <h3 class="text-success"><?= $terminees ?></h3>
                        <p>Terminées</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
