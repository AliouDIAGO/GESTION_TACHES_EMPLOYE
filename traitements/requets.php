<?php
// Chemin du fichier JSON
define('JSON_FILE', __DIR__ . '/../data/taches.json');

// Lire toutes les taches
function getTaches() {
    if (!file_exists(JSON_FILE)) {
        file_put_contents(JSON_FILE, json_encode([]));
        return [];
    }
    $json = file_get_contents(JSON_FILE);
    return json_decode($json, true) ?? [];
}

// Sauvegarder les taches dans le fichier JSON
function saveTaches($taches) {
    file_put_contents(JSON_FILE, json_encode($taches, JSON_PRETTY_PRINT));
}

// Générer un nouvel ID unique
function genererNouvelId() {
    $taches = getTaches();
    if (empty($taches)) {
        return 1;
    }
    $ids = array_column($taches, 'id');
    return max($ids) + 1;
}

// Récupérer une tache par son ID
function getTacheById($id) {
    $taches = getTaches();
    foreach ($taches as $tache) {
        if ($tache['id'] == $id) {
            return $tache;
        }
    }
    return null;
}

// Ajouter une nouvelle tache
function addTache($titre, $description, $priorite, $date_limite, $responsable) {
    $taches = getTaches();
    
    $nouvelleTache = [
        'id' => genererNouvelId(),
        'titre' => $titre,
        'description' => $description,
        'priorite' => $priorite,
        'statut' => 'a_faire',
        'date_creation' => date('Y-m-d'),
        'date_limite' => $date_limite,
        'responsable' => $responsable
    ];
    
    $taches[] = $nouvelleTache;
    saveTaches($taches);
    return true;
}

// Modifier une tache existante
function updateTache($id, $titre, $description, $priorite, $date_limite, $responsable) {
    $taches = getTaches();
    
    foreach ($taches as $key => $tache) {
        if ($tache['id'] == $id) {
            $taches[$key]['titre'] = $titre;
            $taches[$key]['description'] = $description;
            $taches[$key]['priorite'] = $priorite;
            $taches[$key]['date_limite'] = $date_limite;
            $taches[$key]['responsable'] = $responsable;
            saveTaches($taches);
            return true;
        }
    }
    return false;
}

// Supprimer une tache
function deleteTache($id) {
    $taches = getTaches();
    $taches = array_filter($taches, function($tache) use ($id) {
        return $tache['id'] != $id;
    });
    saveTaches(array_values($taches));
    return true;
}

// Changer le statut d'une tache
function changerStatut($id, $nouveauStatut) {
    $taches = getTaches();
    
    foreach ($taches as $key => $tache) {
        if ($tache['id'] == $id) {
            $taches[$key]['statut'] = $nouveauStatut;
            saveTaches($taches);
            return true;
        }
    }
    return false;
}

// Rechercher des taches par mot-clé
function rechercherTaches($motCle) {
    $taches = getTaches();
    if (empty($motCle)) {
        return $taches;
    }
    
    return array_filter($taches, function($tache) use ($motCle) {
        return stripos($tache['titre'], $motCle) !== false || 
               stripos($tache['description'], $motCle) !== false;
    });
}

// Filtrer les taches par statut et/ou priorité
function filtrerTaches($statut = '', $priorite = '') {
    $taches = getTaches();
    
    if (!empty($statut)) {
        $taches = array_filter($taches, function($tache) use ($statut) {
            return $tache['statut'] == $statut;
        });
    }
    
    if (!empty($priorite)) {
        $taches = array_filter($taches, function($tache) use ($priorite) {
            return $tache['priorite'] == $priorite;
        });
    }
    
    return $taches;
}

// Vérifier si une tache est en retard
function estEnRetard($tache) {
    if ($tache['statut'] == 'terminee') {
        return false;
    }
    $dateAujourdhui = date('Y-m-d');
    return $tache['date_limite'] < $dateAujourdhui;
}

// Obtenir les statistiques
function getStatistiques() {
    $taches = getTaches();
    $total = count($taches);
    $terminees = count(array_filter($taches, function($t) { 
        return $t['statut'] == 'terminee'; 
    }));
    $enRetard = count(array_filter($taches, function($t) { 
        return estEnRetard($t); 
    }));
    
    $pourcentage = $total > 0 ? round(($terminees / $total) * 100, 1) : 0;
    
    return [
        'total' => $total,
        'terminees' => $terminees,
        'pourcentage' => $pourcentage,
        'en_retard' => $enRetard
    ];
}
?>
