<?php
require_once __DIR__ . "/requets.php";

// Ajouter une tache
if (isset($_POST['ajouterTache'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $priorite = $_POST['priorite'];
    $date_limite = $_POST['date_limite'];
    $responsable = $_POST['responsable'];
    
    if (addTache($titre, $description, $priorite, $date_limite, $responsable)) {
        header("Location: ../index.php?page=indexTache&success=ajout");
        exit;
    }
}

// Modifier une tache
if (isset($_POST['modifierTache'])) {
    $id = $_POST['id'];
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $priorite = $_POST['priorite'];
    $date_limite = $_POST['date_limite'];
    $responsable = $_POST['responsable'];
    
    if (updateTache($id, $titre, $description, $priorite, $date_limite, $responsable)) {
        header("Location: ../index.php?page=indexTache&success=modification");
        exit;
    }
}

// Supprimer une tache
if (isset($_GET['supprimerTache'])) {
    $id = $_GET['supprimerTache'];
    
    if (deleteTache($id)) {
        header("Location: ../index.php?page=indexTache&success=suppression");
        exit;
    }
}

// Changer le statut d'une tache
if (isset($_GET['changerStatut'])) {
    $id = $_GET['changerStatut'];
    $statut = $_GET['statut'];
    
    if (changerStatut($id, $statut)) {
        header("Location: ../index.php?page=indexTache&success=statut");
        exit;
    }
}
?>
