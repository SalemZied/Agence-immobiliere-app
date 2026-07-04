<?php
require_once("inc/init.inc.php");
//--------------------------------- TRAITEMENTS PHP ---------------------------------//
$action = isset($_GET['action']) ? $_GET['action'] : 'signin';



if (isset($_POST['connection'])) {
    $action = 'signin';
}


if (isset($_POST['inscription'])) {
    $action = 'signup';
}



//****************************Signe-in ************************************//
function estAdmin()
{
    return isset($_SESSION['membre']) && isset($_SESSION['membre']['statut']) && $_SESSION['membre']['statut'] == 1;
}

if ($action === 'signin') {
    if (isset($_GET['action']) && $_GET['action'] == "deconnexion") {
        session_destroy();
    }

    if ($_POST) {
        $nom = isset($_POST['nom']) ? $_POST['nom'] : '';
        $mdp = isset($_POST['mdp']) ? $_POST['mdp'] : '';

        // Utilisation d'une requête préparée pour éviter les injections SQL
        $stmt = $mysqli->prepare("SELECT * FROM membre WHERE nom = ?");
        $stmt->bind_param('s', $nom);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $membre = $result->fetch_assoc();
            if ($membre['mdp'] == $mdp) {
                foreach ($membre as $indice => $element) {
                    if ($indice != 'mdp') {
                        $_SESSION['membre'][$indice] = $element;
                    }
                }

                header("Location:inc/statut.php");
                exit;
            } else {
                $contenu .= '<div >Erreur de mot de passe</div>';
            }
        } else {
            $contenu .= 'Erreur de nom ou compte inexistant';
        }
    }
}

//****************************Signe-up ************************************//

if ($action === 'signup') {
    if ($_POST) {
        // Vérification des caractères du nom
        $verif_nom = preg_match('#^[a-zA-Z]+$#', $_POST['nom']);
        if (!$verif_nom || strlen($_POST['nom']) < 1 || strlen($_POST['nom']) > 20) {
            $contenu1 = "Le nom doit contenir entre 1 et 20 caractères. Caractères acceptés : Lettres de A à Z";
        } else {
            // Vérification de l'unicité de l'email
            $stmt_check_email = $pdo->prepare("SELECT * FROM membre WHERE email = :email");
            $stmt_check_email->bindParam(':email', $_POST['email']);
            $stmt_check_email->execute();

            if ($stmt_check_email->rowCount() > 0) {
                // L'email est déjà utilisé
                $contenu1 = "Cet email est déjà utilisé.";
            } else {
                // Insertion de l'utilisateur dans la base de données
                $stmt_insert = $pdo->prepare("INSERT INTO membre (nom, prenom, email, mdp, adresse) VALUES (:nom, :prenom, :email, :mdp, :adresse)");
                $stmt_insert->bindParam(':nom', $_POST['nom']);
                $stmt_insert->bindParam(':prenom', $_POST['prenom']);
                $stmt_insert->bindParam(':email', $_POST['email']);
                $stmt_insert->bindParam(':mdp', $_POST['mdp']);
                $stmt_insert->bindParam(':adresse', $_POST['adresse']);

                if ($stmt_insert->execute()) {
                    // Stocker les informations de l'utilisateur dans la session
                    session_start();
                    $_SESSION['membre'] = true;
                    $_SESSION['nom'] = $_POST['nom'];
                    $_SESSION['prenom'] = $_POST['prenom'];
                    $_SESSION['email'] = $_POST['email'];
                    $_SESSION['adresse'] = $_POST['adresse'];

                    // Rediriger vers la page de profil
                    header("Location: home.php");
                    exit;
                } else {
                    // Erreur lors de l'inscription
                    $contenu1 = "Erreur lors de l'inscription. Veuillez réessayer.";
                }
            }
        }
    }
}
//--------------------------------- AFFICHAGE HTML ---------------------------------//
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login Page in HTML with CSS Code Example</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet">


    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
    <!-- Option 1: Include in HTML -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <link rel="short icon" type="x-icon" href="images/1.jfg">
    <!--<link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Montserrat:300,400,500,700,800">-->
    <link href="inc/lib/animate/animate.min.css" rel="stylesheet">
    <link href="inc/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!--<link rel="stylesheet" href="css/bootstrap.css">-->
    <link rel="stylesheet" href="inc/css/fonts.css">
    <link href="inc/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="inc/css/style.css">
    <link rel="stylesheet" href="inc/css/login-style.css">
    <style>
        .ie-panel {
            display: none;
            background: #212121;
            padding: 10px 0;
            box-shadow: 3px 3px 5px 0 rgba(0, 0, 0, .3);
            clear: both;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        html.ie-10 .ie-panel,
        html.lt-ie-10 .ie-panel {
            display: block;
        }
    </style>
</head>


<body>
    <div class="preloader">
        <div class="cssload-box-loading"></div>
    </div>
    <div class="page">

        <div class="position-relative">
            <header class="section novi-background bg-cover page-header" id="home">
                <!-- RD Navbar-->
                <div class="rd-navbar-wrap">
                    <nav class="rd-navbar" data-layout="rd-navbar-fixed" data-sm-layout="rd-navbar-fixed" data-md-layout="rd-navbar-fixed" data-lg-layout="rd-navbar-fixed" data-lg-device-layout="rd-navbar-fixed" data-xl-layout="rd-navbar-sidebar" data-xl-device-layout="rd-navbar-sidebar" data-xxl-layout="rd-navbar-sidebar" data-xxl-device-layout="rd-navbar-sidebar" data-xl-stick-up-offset="400" data-xxl-stick-up-offset="400">
                        <div class="rd-navbar-main-outer">
                            <div class="rd-navbar-main">
                                <!-- RD Navbar Panel-->
                                <div class="rd-navbar-panel">
                                    <!-- RD Navbar Brand-->
                                    <div class="rd-navbar-brand"><a class="brand" href="home.php">StayFinder</a>
                                    </div>
                                    <!-- RD Navbar Toggle-->
                                    <button class="rd-navbar-toggle" data-rd-navbar-toggle=".rd-navbar-nav-wrap"><span></span></button>
                                </div>
                                <div class="rd-navbar-main-element">
                                    <div class="rd-navbar-nav-wrap">
                                        <!-- RD Navbar Nav-->
                                        <ul class="rd-navbar-nav">

                                            <?php require_once("inc/haut.inc.php"); ?>

                                            <div class="box-form">
                                                <div class="left">
                                                    <div class="overlay">
                                                        <h1>inscrire vous.</h1>
                                                        <p>Nous vous invitons cordialement à vous
                                                            inscrire dès maintenant pour profiter pleinement de tous les avantages de notre plateforme.</p>
                                                        <span>
                                                            <p>Connectez-vous avec:</p>
                                                            <a href="#" class="facbook"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                                                            <a href="#" class="twitter"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                                                            <a href="#" class="google"><i class="bi bi-google" aria-hidden="true"></i></a>

                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="login-wrap">
                                                    <div class="login-html">
                                                        <input id="tab-1" type="radio" name="tab" class="sign-in" <?php if ($action === 'signin') echo 'checked'; ?>><label for="tab-1" class="tab">Sign In</label>
                                                        <input id="tab-2" type="radio" name="tab" class="sign-up" <?php if ($action === 'signup') echo 'checked'; ?>><label for="tab-2" class="tab">Sign Up</label>


                                                        <div class="login-form">
                                                            <div class="sign-in-htm">
                                                                <script>
                                                                    function clearErrorMessage() {
                                                                        document.getElementById('error-message').innerHTML = ''; // Supprime le message d'erreur
                                                                    }
                                                                </script>

                                                                <form method="post" action="">
                                                                    <div class="group">
                                                                        <label for="nom" class="label">nom</label>
                                                                        <input id="nom" name="nom" type="text" class="input" onclick="clearErrorMessage()">
                                                                    </div>
                                                                    <div class="group">
                                                                        <label for="mdp" class="label">Password</label>
                                                                        <input id="mdp" name="mdp" type="password" class="input" data-type="password" onclick="clearErrorMessage()">
                                                                    </div>
                                                                    <div class="group">
                                                                        <input id="check" type="checkbox" class="check" checked>
                                                                        <label for="check"><span class="icon"></span> remember me</label>
                                                                    </div>
                                                                    <span id="error-message" style="display: flex; align-items: center; color: #e03737d9; font-size: 15px; margin: 3.5px">
                                                                        <?php if (!empty($contenu)) : ?>

                                                                            <i class="bi bi-info-circle error-icon" style="margin: 3.5px;margin-right: 13px;"></i>
                                                                            <span class="error-text"><?php echo $contenu; ?></span>

                                                                        <?php endif; ?>
                                                                    </span>
                                                                    <div class="group">
                                                                        <input name="connection" type="submit" class="button" value="Sign In">
                                                                    </div>
                                                                    <div class="forgot-password">
                                                                        <a href="#">Forgot Password?</a>
                                                                    </div>
                                                                    <div class="hr"></div>
                                                                    <div class="foot-lnk">
                                                                        Si vous n'avez pas de compte, veuillez vous <label for="tab-2" class="inscrire">inscrire</label>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                            <div class="sign-up-htm">
                                                                <form method="post" action="">
                                                                    <div class="group">
                                                                        <label for="nom" class="label">Nom</label>
                                                                        <input type="text" id="nom" name="nom" maxlength="20" placeholder="Votre nom" pattern="[a-zA-Z]{1,20}" title="Seuls les caractères alphabétiques sont autorisés." required="required" class="input" onclick="clearErrorMessage()">
                                                                    </div>
                                                                    <div class="group">
                                                                        <label for="prenom" class="label">Prénom</label>
                                                                        <input type="text" id="prenom" name="prenom" placeholder="Votre prénom" class="input" pattern="[a-zA-Z]{1,20}" title="Seuls les caractères alphabétiques sont autorisés." required="required" onclick="clearErrorMessage()">
                                                                    </div>
                                                                    <div class="group" style="margin-bottom: 5px;">
                                                                        <label for="email" class="label">Email</label>
                                                                        <input id="email" type="email" name="email" placeholder="Votre email" class="input" required="required" onclick="clearErrorMessage()">
                                                                    </div>
                                                                    <span id="error-message" style="display: flex; align-items: center; color: #e03737d9; font-size: 14px; ">
                                                                        <?php if (!empty($contenu1)) : ?>

                                                                            <i class="bi bi-info-circle error-icon" style="margin: 3.5px;margin-right: 13px;"></i>
                                                                            <span class="error-text"><?php echo $contenu1; ?></span>

                                                                        <?php endif; ?>
                                                                    </span>
                                                                    <div class="group">
                                                                        <label for="mdp" class="label">Password</label>
                                                                        <input id="mdp" name="mdp" type="password" placeholder="Votre mot de passe" class="input" data-type="password" required="required" onclick="clearErrorMessage()">
                                                                    </div>
                                                                    <div class="group">
                                                                        <label for="adresse" class="label">Adresse</label>
                                                                        <input id="adresse" name="adresse" placeholder="Votre adresse" pattern="[a-zA-Z0-9-_.]{5,15}" title="Caractères acceptés : a-zA-Z0-9-_." required="required" class="input" onclick="clearErrorMessage()">
                                                                    </div>
                                                                    <div class="group">
                                                                        <input name="inscription" type="submit" class="button" value="Sign Up">
                                                                    </div>
                                                                    <div class="hr" style="margin: 10px 0 20px 0;"></div>
                                                                    <div class="foot-lnk">
                                                                        Si vous avez déjà un compte, veuillez vous <label for="tab-1" class="connecter">connecter</label>
                                                                    </div>
                                                                </form>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
                                            <script src="inc/js/core.min.js"></script>
                                            <script src="inc/js/script.js"></script>
                                            <script src="inc/lib/wow/wow.min.js"></script>
                                            <script src="inc/lib/easing/easing.min.js"></script>
                                            <script src="inc/lib/waypoints/waypoints.min.js"></script>
                                            <script src="inc/lib/owlcarousel/owl.carousel.min.js"></script>
                                            <script>
                                                // Fonction pour fermer le dropdown du service
                                                function closeDropdown() {
                                                    var dropdownMenu = document.querySelector('.dropdown-menu');
                                                    if (dropdownMenu.classList.contains('show')) {
                                                        dropdownMenu.classList.remove('show');
                                                    }
                                                }

                                                // Écouteur d'événement pour détecter le défilement de la page
                                                window.addEventListener('scroll', function() {
                                                    closeDropdown();
                                                });
                                            </script>