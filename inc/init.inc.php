<?php
//--------- BDD
error_reporting(E_ALL);
$mysqli = new mysqli("localhost", "root", "", "site",4306);
if ($mysqli->connect_error) die('Un probléme est survenu lors de la tentative de connexion a la BDD : ' . $mysqli->connect_error);
// $mysqli->set_charset("utf8");
 
$host = 'localhost';
$dbname = 'site';
$username = 'root';
$password = '';
$port = 4306;

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Un problème est survenu lors de la tentative de connexion à la BDD : ' . $e->getMessage());
}




//--------- SESSION
session_start();

//--------- CHEMIN
define("RACINE_SITE","/PHP-folder/PROJET-Agence_immobiliere/");
define("RACINE_SITE_membre","/PHP-folder/PROJET-Agence_immobiliere/membre/");

 
//--------- VARIABLES
$contenu = '';
$contenu_full_name = '';
$contenu_nom = '';
$contenu_prenom = '';
$contenu_email = '';
$contenu_adresse = '';
 
//--------- AUTRES INCLUSIONS
require_once("fonction.inc.php");
