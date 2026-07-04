<?php
require_once("init.inc.php");
function executeRequete($req)
{
	global $mysqli; 
	$resultat = $mysqli->query($req); 
	if (!$resultat)
	{
		die("Erreur sur la requete sql.<br />Message : " . $mysqli->error . "<br />Code: " . $req);
	}
	return $resultat;
}


//------------------------------------
function internauteEstConnecte() {
    return isset($_SESSION['membre']);
}

function internauteEstConnecteEtEstAdmin() { 
    return internauteEstConnecte() && isset($_SESSION['membre']['statut']) && $_SESSION['membre']['statut'] == 1;
}

//---------------------------------------

function generateRandomString($length = 8) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charLength - 1)];
    }
    return $randomString;
}




