<?php
require_once("init.inc.php");

function estAdmin() {
    return isset($_SESSION['membre']) && isset($_SESSION['membre']['statut']) && $_SESSION['membre']['statut'] == 1;
}

if (estAdmin()) {
    header("Location: ../admin/index.php"); 
    exit;
} else {
    header("Location: ../home.php"); 
    exit;
}
