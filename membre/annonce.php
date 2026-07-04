<?php
require_once("../inc/init.inc.php");
//--------------------------------- TRAITEMENTS PHP ---------------------------------//
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérification des données de l'annonce
    $errors = array();
    // Vérification du titre
    if (empty($_POST["titre"])) {
        $errors[] = "Le titre de l'annonce est requis.";
    } else {
        $titre = $_POST["titre"];
    }
    // Autres vérifications pour les champs requis de l'annonce...
    // Si aucune erreur, insérer l'annonce dans la base de données
    if (empty($errors)) {
        // Vérifier les données de l'utilisateur
        if (isset($_POST['email']) && isset($_POST['password'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Requête SQL pour récupérer les détails de l'utilisateur
            $stmt = $pdo->prepare("SELECT * FROM membre WHERE email = :email AND mdp = :password");
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // L'utilisateur est valide, procéder à l'insertion de l'annonce
                $reference = generateRandomString(10); // Supposant que cette fonction est définie ailleurs dans votre code

                // Préparation de la requête SQL pour insérer l'annonce
                $stmt_insert_annonce = $pdo->prepare("INSERT INTO annonce_immobiliere (reference, phone ,statut, titre, type, localisation, surface, nombre_chambres, nombre_salles_bain, prix_min, prix_max, date_publication, rooms, description, photo)
                                                VALUES (:reference, :phone, :statut, :titre, :type, :localisation, :surface, :nombre_chambres, :nombre_salles_bain, :prix_min, :prix_max, :date_publication, :rooms, :description, :photo)");
                // Liaison des paramètres
                $stmt_insert_annonce->bindParam(':reference', $reference);
                $stmt_insert_annonce->bindParam(':phone', $_POST['phone']);
                $stmt_insert_annonce->bindParam(':titre', $titre);
                $stmt_insert_annonce->bindParam(':type', $_POST['type']);
                $stmt_insert_annonce->bindParam(':localisation', $_POST['localisation']);
                $stmt_insert_annonce->bindParam(':surface', $_POST['surface']);
                $stmt_insert_annonce->bindParam(':nombre_chambres', $_POST['nombre_chambres']);
                $stmt_insert_annonce->bindParam(':nombre_salles_bain', $_POST['nombre_salles_bain']);
                $stmt_insert_annonce->bindParam(':prix_min', $_POST['prix_min']);
                $stmt_insert_annonce->bindParam(':prix_max', $_POST['prix_max']);
                $stmt_insert_annonce->bindParam(':rooms', $_POST['rooms']);
                $stmt_insert_annonce->bindParam(':date_publication',  $_POST['date_publication']);
                $stmt_insert_annonce->bindParam(':statut',  $_POST['statut']);
                $stmt_insert_annonce->bindParam(':description', $_POST['description']);
                // Si un fichier a été téléchargé, définir le chemin du fichier pour le paramètre :photo

                $photo_path = '';

                // Si un fichier a été téléchargé
                if (!empty($_FILES["photo"]["name"])) {
                    // Vérifier s'il y a eu une erreur lors du téléchargement du fichier
                    if ($_FILES["photo"]["error"] === UPLOAD_ERR_OK) {
                        // Chemin temporaire du fichier téléchargé
                        $photo_temp_path = $_FILES["photo"]["tmp_name"];

                        $uploads_directory = "uploads";

                        // Vérifier si le dossier existe déjà
                        if (!file_exists($uploads_directory)) {
                            // Créer le dossier s'il n'existe pas
                            if (!mkdir($uploads_directory, 0755, true)) {
                                // Gérer l'erreur si la création du dossier échoue
                                die("Erreur lors de la création du dossier 'uploads'.");
                            }
                        }

                        // Définir les permissions sur le dossier uploads
                        if (!chmod($uploads_directory, 0755)) {
                            // Gérer l'erreur si la définition des permissions échoue
                            die("Erreur lors de la définition des permissions sur le dossier 'uploads'.");
                        }

                        // Générer un nom de fichier unique pour éviter les conflits
                        $photo_name = uniqid() . '_' . basename($_FILES["photo"]["name"]);

                        // Définir le chemin de destination
                        $photo_path = $uploads_directory . '/' . $photo_name;

                        // Déplacer le fichier téléchargé vers le répertoire de destination
                        if (move_uploaded_file($photo_temp_path, $photo_path)) {
                            // Le fichier a été téléchargé avec succès
                            // Vous pouvez faire d'autres opérations ici, comme enregistrer le chemin d'accès dans la base de données
                        } else {
                            // Afficher un message d'erreur si le déplacement du fichier échoue
                            $error_message = "Une erreur est survenue lors du déplacement du fichier téléchargé.";
                        }
                    } else {
                        // Afficher un message d'erreur en fonction du code d'erreur
                        switch ($_FILES["photo"]["error"]) {
                            case UPLOAD_ERR_INI_SIZE:
                                $error_message = "Le fichier téléchargé dépasse la taille maximale autorisée par le serveur.";
                                break;
                            case UPLOAD_ERR_FORM_SIZE:
                                $error_message = "Le fichier téléchargé dépasse la taille maximale autorisée par le formulaire.";
                                break;
                            case UPLOAD_ERR_PARTIAL:
                                $error_message = "Le fichier téléchargé n'a été que partiellement téléchargé.";
                                break;
                            case UPLOAD_ERR_NO_FILE:
                                $error_message = "Aucun fichier téléchargé.";
                                break;
                            case UPLOAD_ERR_NO_TMP_DIR:
                                $error_message = "Le dossier temporaire est manquant.";
                                break;
                            case UPLOAD_ERR_CANT_WRITE:
                                $error_message = "Échec de l'écriture du fichier sur le disque.";
                                break;
                            case UPLOAD_ERR_EXTENSION:
                                $error_message = "Téléchargement du fichier arrêté par l'extension.";
                                break;
                            default:
                                $error_message = "Une erreur inconnue s'est produite lors du téléchargement du fichier.";
                                break;
                        }
                    }
                } else {
                    // Aucun fichier sélectionné pour le téléchargement
                    $error_message = "Aucun fichier sélectionné pour le téléchargement.";
                }
                // Liaison du chemin du fichier avec le paramètre :photo
                $stmt_insert_annonce->bindParam(':photo', $photo_path);


                // Exécution de la requête
                if ($stmt_insert_annonce->execute()) {
                    // Annonce insérée avec succès
                    header("Location: affiche_annonce.php");
                    exit;
                } else {
                    // Erreur lors de l'insertion de l'annonce
                    $error_message2 = "Une erreur est survenue lors de la publication de votre annonce. Veuillez réessayer.";
                }
            } else {
                // L'utilisateur n'est pas valide, afficher un message d'erreur
                $error_message = "L'email ou le mot de passe est incorrect.";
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
    <!--<link href="https://fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet">


    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <link rel="short icon" type="x-icon" href="images/1.jfg">
    <link href="inc/lib/animate/animate.min.css" rel="stylesheet">
    <link href="inc/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">-->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="../inc/css/fonts.css">



    <link href="../inc/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../inc/css/style.css">
    <link rel="stylesheet" href="../inc/css/annonce.css">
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
                                    <div class="rd-navbar-brand"><a class="brand" href="index.html">StayFinder</a>
                                    </div>
                                    <!-- RD Navbar Toggle-->
                                    <button class="rd-navbar-toggle" data-rd-navbar-toggle=".rd-navbar-nav-wrap"><span></span></button>
                                </div>
                                <div class="rd-navbar-main-element">
                                    <div class="rd-navbar-nav-wrap">
                                        <!-- RD Navbar Nav-->
                                        <ul class="rd-navbar-nav">



                                            <?php require_once("../inc/haut.inc.php"); ?>

                                            <div class="container2">
                                                <form method="post" action="" enctype="multipart/form-data">
                                                    <div class="row">
                                                        <h4>Account</h4>
                                                        <div class="input-group input-group-icon">
                                                            <input type="text" name="nom" placeholder="Full Name" />
                                                            <div class="input-icon"><i class="fa fa-user"></i></div>
                                                        </div>
                                                        <div class="input-group input-group-icon">
                                                            <input type="email" name="email" placeholder="Email Adress" />
                                                            <div class="input-icon"><i class="fa fa-envelope"></i></div>
                                                        </div>
                                                        <div class="input-group input-group-icon">
                                                            <input type="password" name="password" placeholder="Password" />
                                                            <div class="input-icon"><i class="fa fa-key"></i></div>
                                                        </div>
                                                        <div class="input-group input-group-icon">
                                                            <input type="text" name="phone" placeholder="Phone" pattern="[0-9]{8}" title="Le numéro de téléphone doit contenir exactement 8 chiffres." />
                                                            <div class="input-icon"><i class="bi bi-telephone"></i></div>
                                                        </div>
                                                        <span id="error-message" style="display: flex; align-items: center; color: #e03737d9; font-size: 15px; margin: 3.5px">
                                                            <?php if (!empty($error_message)) : ?>

                                                                <i class="bi bi-info-circle error-icon" style="margin: 3.5px;margin-right: 13px;"></i>
                                                                <span class="error-text"><?php echo $error_message; ?></span>

                                                            <?php endif; ?>
                                                        </span>

                                                    </div>
                                                    <div class="row">
                                                        <h4>Annonce</h4>
                                                        <div class="input-group">
                                                            <input type="text" name="titre" placeholder="Title" pattern="[a-zA-Z ]+" maxlength="40" title="Le titre doit contenir uniquement des lettres alphabétiques." />
                                                        </div>
                                                        <h5>Type</h5>
                                                        <div class="input-group">
                                                            <div class="form-check col-two">
                                                                <input class="form-check-input" type="radio" name="type" id="appartement" value="appartement" required>
                                                                <label class="form-check-label" for="appartement">Appartement</label>
                                                            </div>
                                                            <div class="form-check col-two">
                                                                <input class="form-check-input" type="radio" name="type" id="maison" value="maison" required>
                                                                <label class="form-check-label" for="maison">Maison</label>
                                                            </div>
                                                            <div class="form-check col-two">
                                                                <input class="form-check-input" type="radio" name="type" id="terrain" value="terrain" required>
                                                                <label class="form-check-label" for="terrain">Terrain</label>
                                                            </div>
                                                        </div>
                                                        <h5>Information génerale</h5>
                                                        <div class="col-half">
                                                            <div class="input-group">
                                                            <input type="text" name="localisation" placeholder="Localisation" pattern="[a-zA-Z ]+" maxlength="40" required />
                                                            </div>
                                                        </div>
                                                        <div class="col-half">
                                                            <div class="input-group">
                                                                <input type="number" name="surface" placeholder="Surface (m²)" required />
                                                            </div>
                                                        </div>
                                                        <div class="col-half">
                                                            <div class="input-group">
                                                                <input type="number" name="nombre_chambres" placeholder="Nombre de chambres" required />
                                                            </div>
                                                        </div>
                                                        <div class="col-half">
                                                            <div class="input-group2">
                                                                <input type="number" name="nombre_salles_bain" placeholder="Nombre de salles de bain" required />
                                                            </div>
                                                        </div>
                                                        <div class="col-half">
                                                            <div class="input-group2">
                                                                <input type="number" name="rooms" placeholder="Nombre de rooms" required />
                                                            </div>
                                                        </div>

                                                        <h5>Prix (TND)</h5>
                                                        <div class="col-half">
                                                            <div class="input-group">
                                                                <input type="number" name="prix_min" placeholder="Min" required />
                                                            </div>
                                                        </div>
                                                        <div class="col-half">
                                                            <div class="input-group">
                                                                <input type="number" name="prix_max" placeholder="Max" required />
                                                            </div>
                                                        </div>

                                                        <h5>Date de publication</h5>
                                                        <div class="input-group">
                                                            <input type="date" name="date_publication" placeholder="date" required />
                                                        </div>

                                                        <h5>Statut</h5>
                                                        <div class="col-half">
                                                            <div class="input-group">
                                                                <input id="radio-rent" class="form-check-input" type="radio" name="statut" value="À louer" required />
                                                                <label for="radio-rent" class="form-check-label">À louer</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-half">
                                                            <div class="input-group">
                                                                <input id="radio-sell" class="form-check-input" type="radio" name="statut" value="À vendre" required />
                                                                <label for="radio-sell" class="form-check-label" >À vendre</label>
                                                            </div>
                                                        </div>
                                                        <h4>Description</h4>
                                                        <div class="input-group">
                                                            <textarea id="description" name="description" rows="3" maxlength="50" placeholder="Description (150 caractères maximum)" required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <h4 class="modal-title">Télécharger une image</h4>
                                                        <div class="upload-area" id="uploadArea">
                                                            <span class="upload-area-icon">
                                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="340.531" height="419.116" viewBox="0 0 340.531 419.116">
                                                                    <g id="files-new" clip-path="url(#clip-files-new)">
                                                                        <path id="Union_2" data-name="Union 2" d="M-2904.708-8.885A39.292,39.292,0,0,1-2944-48.177V-388.708A39.292,39.292,0,0,1-2904.708-428h209.558a13.1,13.1,0,0,1,9.3,3.8l78.584,78.584a13.1,13.1,0,0,1,3.8,9.3V-48.177a39.292,39.292,0,0,1-39.292,39.292Zm-13.1-379.823V-48.177a13.1,13.1,0,0,0,13.1,13.1h261.947a13.1,13.1,0,0,0,13.1-13.1V-323.221h-52.39a26.2,26.2,0,0,1-26.194-26.195v-52.39h-196.46A13.1,13.1,0,0,0-2917.805-388.708Zm146.5,241.621a14.269,14.269,0,0,1-7.883-12.758v-19.113h-68.841c-7.869,0-7.87-47.619,0-47.619h68.842v-18.8a14.271,14.271,0,0,1,7.882-12.758,14.239,14.239,0,0,1,14.925,1.354l57.019,42.764c.242.185.328.485.555.671a13.9,13.9,0,0,1,2.751,3.292,14.57,14.57,0,0,1,.984,1.454,14.114,14.114,0,0,1,1.411,5.987,14.006,14.006,0,0,1-1.411,5.973,14.653,14.653,0,0,1-.984,1.468,13.9,13.9,0,0,1-2.751,3.293c-.228.2-.313.485-.555.671l-57.019,42.764a14.26,14.26,0,0,1-8.558,2.847A14.326,14.326,0,0,1-2771.3-147.087Z" transform="translate(2944 428)" fill="var(--c-action-primary)" />
                                                                    </g>
                                                                </svg>
                                                            </span>
                                                            <span class="upload-area-title">Drag file(s) here to upload.</span>
                                                            <span class="upload-area-description">
                                                                Alternatively, you can select a file by <br />
                                                                <strong>clicking here</strong>
                                                            </span>
                                                        </div>

                                                        <input type="file" name="photo" id="photo" onchange="displayImage(this)" required>
                                                    </div>
                                                    <div class="row">
                                                        <h4>Terms and Conditions</h4>
                                                        <div class="input-group">
                                                            <input id="terms" type="checkbox" required />
                                                            <label for="terms">je m'engage à fournir des informations exactes et complètes, à posséder légitimement le bien ou à avoir l'autorisation de le publier, et à veiller à ce que le contenu respecte les normes appropriées.</label>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <span id="error-message" style="display: flex; align-items: center; color: #e03737d9; font-size: 15px; margin: 3.5px">
                                                            <?php if (!empty($error_message2)) : ?>

                                                                <i class="bi bi-info-circle error-icon" style="margin: 3.5px;margin-right: 13px;"></i>
                                                                <span class="error-text"><?php echo $error_message2; ?></span>

                                                            <?php endif; ?>
                                                        </span>
                                                        <button type="submit" class="btn-primary">Submit</button>
                                                    </div>
                                                </form>
                                            </div>

                                            <div class="snackbars" id="form-output-global"></div>


                                            <script src="../inc/js/core.min.js"></script>
                                            <script src="../inc/js/script.js"></script>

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

                                                function displayImage(input) {
                                                    var uploadArea = document.getElementById('uploadArea');
                                                    if (input.files && input.files[0]) {
                                                        var reader = new FileReader();
                                                        reader.onload = function(e) {
                                                            uploadArea.innerHTML = '<img src="' + e.target.result + '" alt="Uploaded Image">';
                                                        }
                                                        reader.readAsDataURL(input.files[0]);
                                                    } else {
                                                        uploadArea.innerHTML = '<span class="upload-area-title">Drag file(s) here to upload.</span>' +
                                                            '<span class="upload-area-description">Alternatively, you can select a file by <br /><strong>clicking here</strong></span>';
                                                    }
                                                }
                                            </script>