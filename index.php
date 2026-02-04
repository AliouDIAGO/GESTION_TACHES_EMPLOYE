<?php
// Chemin vers les fichiers publics (CSS, JS, images)
$dossier_public = "http://localhost/L2GL_PHP_2026/GESTION_TACHES_EMPLOYE/public/";

// Inclure les fichiers du template
include_once "includes/header.php";
include_once "includes/navbar.php";
include_once "includes/sidebar.php";

// Inclure les fonctions
require_once "traitements/requets.php";

// Routing des pages
$page = isset($_GET["page"]) ? basename($_GET["page"]) : "dashboard";

if (file_exists("pages/$page.php")) {
    include_once "pages/$page.php";
} else {
    include_once "pages/erreur404.php";
}

// Inclure le footer
include_once "includes/footer.php";
?>
