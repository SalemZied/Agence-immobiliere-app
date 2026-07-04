<?php
require_once("../inc/init.inc.php");
//--------------------------------- TRAITEMENTS PHP ---------------------------------//


$properties = array();
$propertie_louer = array();
$propertie_vendre = array();

try {
    // Requête SQL pour récupérer toutes les propriétés immobilières
    $stmt = $pdo->query("SELECT * FROM annonce_immobiliere ORDER BY id_annonce desc LIMIT 6");

    // Récupération des résultats
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $properties[] = $row;
    }
} catch (PDOException $e) {
    die('Erreur lors de la récupération des propriétés immobilières : ' . $e->getMessage());
}

try {
    // Requête SQL pour récupérer les propriétés à louer
    $stm = $pdo->prepare("SELECT * FROM annonce_immobiliere WHERE statut = 'À louer' ORDER BY id_annonce DESC LIMIT 6");
    $stm->execute();
    while ($row2 = $stm->fetch(PDO::FETCH_ASSOC)) {
        $propertie_louer[] = $row2;
    }
} catch (PDOException $e) {
    die('Erreur lors de la récupération des propriétés à louer : ' . $e->getMessage());
}

try {
    // Requête SQL pour récupérer les propriétés à louer
    $stml = $pdo->prepare("SELECT * FROM annonce_immobiliere WHERE statut = 'À vendre' ORDER BY id_annonce ASC LIMIT 6");
    $stml->execute();
    while ($row3 = $stml->fetch(PDO::FETCH_ASSOC)) {
        $propertie_vendre[] = $row3;
    }
} catch (PDOException $e) {
    die('Erreur lors de la récupération des propriétés à louer : ' . $e->getMessage());
}

//--------------------------------- AFFICHAGE HTML ---------------------------------//
?>
<!DOCTYPE html>
<html class="wide wow-animation" lang="en">

<head>
    <title>StayFinder - Agence immobiliere</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">-->
    <link rel="short icon" type="x-icon" href="images/1.jfg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../inc/lib/animate/animate.min.css" rel="stylesheet">
    <link href="../inc/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!--<link rel="stylesheet" href="css/bootstrap.css">-->
    <link rel="stylesheet" href="../inc/css/fonts.css">
    <link href="../inc/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../inc/css/style.css">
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
                                    <div class="rd-navbar-brand "><a class="brand bg-brand" href="../home.php">StayFinder</a>
                                    </div>
                                    <!-- RD Navbar Toggle-->
                                    <button class="rd-navbar-toggle bg-rd-navbar-toggle" data-rd-navbar-toggle=".rd-navbar-nav-wrap"><span></span></button>
                                </div>
                                <div class="rd-navbar-main-element">
                                    <div class="rd-navbar-nav-wrap">
                                        <!-- RD Navbar Nav-->
                                        <ul class="rd-navbar-nav">

                                            <?php require_once("../inc/haut.inc.php"); ?>
                                            <div class="bg-gray-100">

                                                <div class="container-fluid header p-0 bg-gray-100">
                                                    <div class="row g-0 align-items-center flex-column-reverse flex-md-row">
                                                        <div class="col-md-6 p-5 mt-lg-5">
                                                            <h1 class="display-5 animated fadeIn mb-4">LISTE DE PROPRIÉTÉ</h1>
                                                            <nav aria-label="breadcrumb animated fadeIn">
                                                                <ol class="breadcrumb text-uppercase">
                                                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                                                    <li class="breadcrumb-item"><a href="#">services</a></li>
                                                                    <li class="breadcrumb-item text-body active" aria-current="page">Liste des propriétés
                                                                    </li>
                                                                </ol>
                                                            </nav>
                                                        </div>
                                                        <div class="col-md-6 animated fadeIn">
                                                            <img class="img-fluid" src="uploads/header2.jpg" alt="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Search Start -->
                                                <div class="container-fluid bg-btn-primary bg-primary mb-5 wow fadeIn" data-wow-delay="0.1s" style="padding: 35px;">
                                                    <div class="container">
                                                        <div class="row g-2">
                                                            <div class="col-md-10">
                                                                <div class="row g-2">
                                                                    <div class="col-md-4">
                                                                        <input type="text" class="form-control border-0 py-3" placeholder="Search Keyword">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select class="form-select border-0 py-3">
                                                                            <option selected>Property Type</option>
                                                                            <option value="maison">Maison</option>
                                                                            <option value="appartement">Appartement</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select class="form-select border-0 py-3">
                                                                            <option selected>Location</option>
                                                                            <option value="tunis">Tunis</option>
                                                                            <option value="sousse">Sousse</option>
                                                                            <option value="sfax">Sfax</option>
                                                                            <option value="kairouan">Kairouan</option>
                                                                            <option value="bizerta">Bizerte</option>
                                                                            <option value="gabes">Gabès</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <button class="btn btn-dark bg-btn-dark border-0 w-100 py-3">Search</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>



                                                <!-- Search End -->

                                                <!-- Property List Start -->
                                                <div class="container-xxl py-5 bg-gray-100">
                                                    <div class="container">
                                                        <div class="row g-0 gx-5 align-items-end">
                                                            <div class="col-lg-6">
                                                                <div class="text-start mx-auto mb-5 wow slideInLeft" data-wow-delay="0.1s">
                                                                    <h1 class="mb-3">LISTE DE PROPRIÉTÉ</h1>
                                                                    <p>Parcourez notre sélection de propriétés à vendre et a louer dans notre dernière liste
                                                                        mise à jour.</p>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6 text-start text-lg-end wow slideInRight" data-wow-delay="0.1s">
                                                                <ul class="nav nav-pills d-inline-flex justify-content-end mb-5">
                                                                    <li class="nav-item me-2">
                                                                        <a class="btn btn-outline-primary bg-btn-outline-primary active" data-bs-toggle="pill" href="#tab-1">En vedette</a>
                                                                    </li>
                                                                    <li class="nav-item me-2">
                                                                        <a class="btn btn-outline-primary bg-btn-outline-primary" data-bs-toggle="pill" data-bs-target="#tab-2" href="#">À vendre</a>
                                                                    </li>
                                                                    <li class="nav-item me-0">
                                                                        <a class="btn btn-outline-primary bg-btn-outline-primary" data-bs-toggle="pill" data-bs-target="#tab-3" href="#">À louer</a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>

                                                        <div class="tab-content">
                                                            <?php $properties_chunks = array_chunk($properties, 3); ?>
                                                            <div id="tab-1" class="tab-pane fade p-0 active show">
                                                                <div class="row g-4">
                                                                    <?php foreach ($properties_chunks as $chunk) : ?>
                                                                        <div class="d-flex justify-content-center">
                                                                            <?php foreach ($chunk as $property) : ?>
                                                                                <div class="col-lg-4 col-md-6 wow fadeInUp box-color" data-wow-delay="0.1s">
                                                                                    <div class="property-item rounded overflow-hidden">
                                                                                        <div class="position-relative overflow-hidden">
                                                                                            <a href="prop_details.php?id=<?php echo $property['id_annonce']; ?>"><img class="img-fluid" src="<?php echo $property['photo']; ?>" alt=""></a>
                                                                                            <div class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3"><?php echo $property['statut']; ?></div>
                                                                                            <div class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3"><?php echo $property['type']; ?></div>
                                                                                        </div>
                                                                                        <div class="p-4 pb-0">
                                                                                            <h5 class="text-primary mb-3"><?php echo number_format($property['prix_min']); ?> TND</h5>
                                                                                            <a class="d-block h5 mb-2" href="prop_details.php?id=<?php echo $property['id_annonce']; ?>"><?php echo $property['titre']; ?></a>
                                                                                            <p><i class="bi bi-geo-alt-fill text-primary me-2"></i><?php echo $property['localisation']; ?></p>
                                                                                        </div>
                                                                                        <div class="d-flex border-top">
                                                                                            <small class="flex-fill text-center border-end py-2"><i class="bi bi-rulers text-primary me-2"></i><?php echo $property['surface']; ?> Sqft</small>
                                                                                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-bed text-primary me-2"></i><?php echo $property['nombre_chambres']; ?> Bed</small>
                                                                                            <small class="flex-fill text-center py-2"><i class="fa fa-bath text-primary me-2"></i><?php echo $property['nombre_salles_bain']; ?> Bath</small>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            <?php endforeach; ?>
                                                                        </div>
                                                                    <?php endforeach; ?>
                                                                    <div class="col-12 text-center">
                                                                        <a class="btn btn-primary py-3 px-5" href="">Browse More Property</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php $properties_chunks = array_chunk($propertie_vendre, 3); ?>
                                                            <div id="tab-2" class="tab-pane fade p-0">
                                                                <div class="row g-4">
                                                                    <?php foreach ($properties_chunks as $chunk) : ?>
                                                                        <div class="d-flex justify-content-center">
                                                                            <?php foreach ($chunk as $property) : ?>
                                                                                <div class="col-lg-4 col-md-6 wow fadeInUp box-color" data-wow-delay="0.1s">
                                                                                    <div class="property-item rounded overflow-hidden">
                                                                                        <div class="position-relative overflow-hidden">
                                                                                            <a href="prop_details.php?id=<?php echo $property['id_annonce']; ?>"><img class="img-fluid" src="<?php echo $property['photo']; ?>" alt=""></a>
                                                                                            <div class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3"><?php echo $property['statut']; ?></div>
                                                                                            <div class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3"><?php echo $property['type']; ?></div>
                                                                                        </div>
                                                                                        <div class="p-4 pb-0">
                                                                                            <h5 class="text-primary mb-3"><?php echo number_format($property['prix_min']); ?> TND</h5>
                                                                                            <a class="d-block h5 mb-2" href="prop_details.php?id=<?php echo $property['id_annonce']; ?>"><?php echo $property['titre']; ?></a>
                                                                                            <p><i class="bi bi-geo-alt-fill text-primary me-2"></i><?php echo $property['localisation']; ?></p>
                                                                                        </div>
                                                                                        <div class="d-flex border-top">
                                                                                            <small class="flex-fill text-center border-end py-2"><i class="bi bi-rulers text-primary me-2"></i><?php echo $property['surface']; ?> Sqft</small>
                                                                                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-bed text-primary me-2"></i><?php echo $property['nombre_chambres']; ?> Bed</small>
                                                                                            <small class="flex-fill text-center py-2"><i class="fa fa-bath text-primary me-2"></i><?php echo $property['nombre_salles_bain']; ?> Bath</small>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            <?php endforeach; ?>
                                                                        </div>
                                                                    <?php endforeach; ?>
                                                                    <div class="col-12 text-center">
                                                                        <a class="btn btn-primary py-3 px-5" href="">Browse More Property</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php $properties_chunks = array_chunk($propertie_louer, 3); ?>
                                                            <div id="tab-3" class="tab-pane fade p-0">
                                                                <div class="row g-4">
                                                                    <?php foreach ($properties_chunks as $chunk) : ?>
                                                                        <div class="d-flex justify-content-center">
                                                                            <?php foreach ($chunk as $property) : ?>
                                                                                <div class="col-lg-4 col-md-6 wow fadeInUp box-color" data-wow-delay="0.1s">
                                                                                    <div class="property-item rounded overflow-hidden">
                                                                                        <div class="position-relative overflow-hidden">
                                                                                            <a href="prop_details.php?id=<?php echo $property['id_annonce']; ?>"><img class="img-fluid" src="<?php echo $property['photo']; ?>" alt=""></a>
                                                                                            <div class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3"><?php echo $property['statut']; ?></div>
                                                                                            <div class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3"><?php echo $property['type']; ?></div>
                                                                                        </div>
                                                                                        <div class="p-4 pb-0">
                                                                                            <h5 class="text-primary mb-3"><?php echo number_format($property['prix_min']); ?> TND</h5>
                                                                                            <a class="d-block h5 mb-2" href="prop_details.php?id=<?php echo $property['id_annonce']; ?>"><?php echo $property['titre']; ?></a>
                                                                                            <p><i class="bi bi-geo-alt-fill text-primary me-2"></i><?php echo $property['localisation']; ?></p>
                                                                                        </div>
                                                                                        <div class="d-flex border-top">
                                                                                            <small class="flex-fill text-center border-end py-2"><i class="bi bi-rulers text-primary me-2"></i><?php echo $property['surface']; ?> Sqft</small>
                                                                                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-bed text-primary me-2"></i><?php echo $property['nombre_chambres']; ?> Bed</small>
                                                                                            <small class="flex-fill text-center py-2"><i class="fa fa-bath text-primary me-2"></i><?php echo $property['nombre_salles_bain']; ?> Bath</small>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            <?php endforeach; ?>
                                                                        </div>
                                                                    <?php endforeach; ?>
                                                                    <div class="col-12 text-center">
                                                                        <a class="btn btn-primary py-3 px-5" href="">Browse More Property</a>
                                                                    </div>
                                                                </div>
                                                            </div>



                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Property List End -->


                                                <!-- Call to Action Start -->
                                                <div class="container-xxl py-5">
                                                    <div class="container">
                                                        <div class="bg-light rounded p-3">
                                                            <div class="bg-white rounded p-4" style="border: 1px dashed rgba(0, 185, 142, .3)">
                                                                <div class="row g-5 align-items-center">
                                                                    <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                                                                        <img class="img-fluid rounded w-100" src="uploads/call-to-action.jpg" alt="">
                                                                    </div>
                                                                    <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                                                                        <div class="mb-4">
                                                                            <h1 class="mb-3">CONTACT AVEC NOTRE AGENT CERTIFIÉ</h1>
                                                                            <p>Eirmod sed ipsum dolor sit rebum magna erat. Tempor lorem kasd vero ipsum sit
                                                                                sit
                                                                                diam justo sed vero dolor duo.</p>
                                                                        </div>
                                                                        <a href="" class="btn btn-primary py-3 px-4 me-2"><i class="bi bi-telephone-fill"></i> Téléphoner </a>
                                                                        <a href="" class="btn btn-dark py-3 px-4"><i class="fa fa-calendar-alt me-2"></i>Rendez-vous</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Call to Action End -->

                                            <div class="snackbars" id="form-output-global"></div>


                                            <!-- JavaScript Libraries -->


                                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
                                            <script src="../inc/js/core.min.js"></script>
                                            <script src="../inc/js/script.js"></script>
                                            <script src="../inc/lib/wow/wow.min.js"></script>
                                            <script src="../inc/lib/easing/easing.min.js"></script>
                                            <script src="../inc/lib/waypoints/waypoints.min.js"></script>
                                            <script src="../inc/lib/owlcarousel/owl.carousel.min.js"></script>

                                            <!-- Template Javascript -->
                                            <script src="../inc/js/main.js"></script>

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
                                            <?php require_once("../inc/bas.inc.php") ?>
</body>

</html>