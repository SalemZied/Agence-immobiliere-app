<?php
require_once("../inc/init.inc.php");
//--------------------------------- TRAITEMENTS PHP ---------------------------------//

// Vérifier si l'ID de la propriété est présent dans la requête GET
if (isset($_GET['id']) && !empty($_GET['id'])) {
    // Récupérer l'ID de la propriété depuis la requête GET
    $id_annonce = $_GET['id'];

    // Requête SQL pour récupérer les détails de la propriété en fonction de l'ID
    $query = "SELECT * FROM annonce_immobiliere WHERE id_annonce = :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id', $id_annonce, PDO::PARAM_INT);
    $stmt->execute();
    $property = $stmt->fetch(PDO::FETCH_ASSOC);





    //--------------------------------- AFFICHAGE HTML ---------------------------------//
?>

    <!DOCTYPE html>
    <html lang="en">


    <meta http-equiv="content-type" content="text/html;charset=UTF-8" />

    <head>

        <meta charset="UTF-8">
        <title>StayFinder - Agence immobiliere</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="short icon" type="x-icon" href="images/1.jfg">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
        <link href="../inc/lib/animate/animate.min.css" rel="stylesheet">
        <link href="../inc/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
        <link rel="stylesheet" href="../findestate/user/css/all.min.css">
        <link rel="stylesheet" href="../findestate/user/css/bootstrap.min.css">
        <link rel="stylesheet" href="../findestate/user/css/select2.min.css">
        <link rel="stylesheet" href="../findestate/user/css/nice-select.css">
        <link rel="stylesheet" href="../findestate/user/css/slick.css">
        <link rel="stylesheet" href="../findestate/user/css/venobox.min.css">
        <link rel="stylesheet" href="../findestate/user/css/jquery.nice-number.min.css">
        <link rel="stylesheet" href="../findestate/user/css/imageuploadify.min.css">
        <link rel="stylesheet" href="../findestate/user/css/add_row.css">
        <link rel="stylesheet" href="../findestate/user/css/style.css">
        <link rel="stylesheet" href="../findestate/user/css/dev.css">
        <link rel="stylesheet" href="../findestate/user/css/responsive.css">
        <link rel="stylesheet" href="../inc/css/fonts.css">
        <link href="../inc/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../inc/css/style.css">


        <link rel="stylesheet" href="../findestate/toastr/toastr.min.css">

        <script type="text/javascript" src="https://js.stripe.com/v2/"></script>

        <!--jquery library js-->
        <script src="../findestate/user/js/jquery-3.6.0.min.js"></script>


        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=UA-84213520-6"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', 'UA-84213520-6');
        </script>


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

            /* Color: One */
            .wsus__main_menu,
            .wsus__single_top_text,
            .wsus__single_property .overlay,
            .wsus_bread_overlay,
            .wsus__list_item_img .overlay {
                background: #0b2c3d80 !important;
            }

            .wsus__banner_overlay {
                background: #0b2c3d70 !important;
            }

            .wsus__footer_overlay {
                background: #0b2c3d15 !important;
            }



            .wsus__property_topbar_left ul li a {
                color: #0b2c3d !important;
            }

            .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
                background-color: #27ae60 !important;
                color: white !important;
            }

            /* Color: Two */
            .wsus__about_single:hover {
                border-left: 5px solid transparent !important;
            }

            .navbar-nav li:hover>a,
            .navbar-nav li a.active,
            .wsus__small_heading,
            .wsus__about_icon i,
            .wsus__single_pro_text p,
            .wsus__single_pro_bottom span,
            .wsus__single_service i,
            .wsus__blog_footer a,
            .wsus__blog_top_row span,
            .wsus__single_clients p i,
            .wsus__single_clients .c_det,
            .wsus__short_link li a:hover,
            .wsus__footer_address i,
            .wsus__social_link li a,
            .breadcrumb-item.active,
            .wsus__single_team:hover span,
            .wsus__single_team:hover p,
            .wsus__contact_text i,
            .wsus__blog_bar ul li a:hover,
            .wsus__blog_bar ul li a:hover span,
            .wsus__comm_text span,
            .wsus__single_pricing ul li::after,
            .wsus__list_item_text p b,
            .wsus__list_item_text p span,
            #wsus_pagination .page-link,
            .wsus__single_details .wsus__sale,
            .wsus__single_details .wsus__bold_text span,
            #wsus__accordian .accordion-body ul li::after,
            #wsus__checkout h4 i,
            .wsus__sidebar_property .wsus_single_feature span,
            .wsus__map_icon {
                color: #27ae60 !important;
            }

            .wsus__single_awards {
                background: #27ae60 !important;
            }

            .menu_icon li a:hover,
            .menu_icon li a.active_icon {
                background: #fff !important;
                color: #27ae60 !important;
            }


            #wsus__property_details .slick-dots li.slick-active button {
                border-color: #27ae60 !important;
            }


            #wsus_pagination .page-item.active .page-link {
                color: #fff !important;
                background-color: #27ae60 !important;
                border-color: #27ae60 !important;
            }



            #wsus_pagination .page-link:hover {
                color: #fff !important;
                background-color: #27ae60 !important;
                border-color: #27ae60 !important;
            }

            .wsus__blog_top_row span,
            .wsus__single_team:hover,
            .wsus__single_pricing .wsus_price_head,
            #wsus_pagination .page-link {
                border: 1px solid #27ae60 !important;
            }

            .wsus__blog_footer a,
            .wsus__footer_text h5 {
                border-bottom: 1px solid #27ae60 !important;
            }

            .wsus__single_service i,
            .wsus__social_link li a {
                border: 1px solid #27ae60 !important;
            }

            .wsus__about_single {
                border-left: 5px solid #27ae60 !important;
            }

            .navbar-nav li a::before,
            .navbar-nav li a::after,
            .menu_icon>li>a,
            .common_btn::after,
            .wsus__single_property .mark,
            .common_btn_2,
            .wsus__single_service::before,
            .wsus__single_service::after,
            .wsus__blog_img p span,
            .wsus__social_link li a:hover,
            .wsus__scroll_btn,
            .wsus__about_text .nav-pills .nav-link:hover,
            .wsus__about_text .nav-pills .nav-link.active,
            .wsus__single_pricing .wsus_price_head,
            #wsus__property_details .slick-dots li.slick-active button::after,
            .wsus__agent_area,
            .wsus__agent_properties h6,
            #wsus__checkout .nav-pills .nav-link.active,
            #wsus__checkout .nav-pills .nav-link:hover,
            .wsus__banner_text .nav-link,
            .wsus__list_item_img .mark {
                background: #27ae60 !important;
            }

            .wsus__agent_img img {
                border: 4px solid #27ae60 !important;
            }

            .wsus__single_pricing:hover .wsus_price_head {
                color: white !important;
                background: #0b2c3d !important;
            }

            .wsus__single_service:hover::after,
            .wsus__single_service:hover::before {
                background: #0b2c3d !important;
            }

            .wsus__single_service:hover i {
                background: #0b2c3d !important;
                border-color: #0b2c3d !important;
                color: #fff !important;
            }

            .wsus__blog_footer a:hover {
                color: #0b2c3d !important;
                border-color: #0b2c3d !important;
            }

            .wsus__social_link li a:hover {
                background: #27ae60 !important;
                color: #fff !important;
            }


            .wsus__header_text a i,
            .wsus__header_text a:hover {
                color: #27ae60 !important;
            }

            .wsus__header_icon li a {
                border: 2px solid #27ae60 !important;
            }

            .wsus__header_icon a:hover {
                background: #27ae60 !important;
                border-color: #27ae60 !important;
            }


            .wsus__agent_overlay,
            .testimonial_overlay {
                background: #0b2c3d98 !important;
            }



            /* Color: Two */
            .wsus__single_property .urgent,
            .wsus__list_item_img .urgent {
                background: #1b6eea !important;
            }

            .wsus__banner_text .nav-pills .nav-link:hover,
            .wsus__banner_text .nav-pills .nav-link.active {
                color: #27ae60 !important;
                background: #fff !important;
            }

            .wsus__property_topbar_left ul li a.wsus_active_bar,
            .wsus__rating_right h2,
            .wsus__main_agent_address a:hover {
                color: #1b6eea !important;
            }


            .form-check-input:checked {
                background-color: #1b6eea !important;
                border-color: #1b6eea !important;
            }

            .agent_profile_link li a:hover {
                background: #1b6eea !important;
                color: #fff;
            }


            .wsus__dropdown {
                border-top: 3px solid #27ae60 !important;
            }
        </style>


        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800;900&amp;family=Poppins:wght@300;400;500;600;700;800;900&amp;family=Roboto:wght@300;400;500;700;900&amp;display=swap" rel="stylesheet">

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

                                                    <!--============================
        PROPERTY DETAILS PAGE START
    ==============================-->
                                                    <?php if ($property) { ?>
                                                        <section id="wsus__property_details">
                                                            <div class="container">
                                                                <div class="row pro_details_slider">
                                                                    <div class="col-12">
                                                                        <div class="wsus_property_img">
                                                                            <img src="<?php echo $property['photo']; ?>" alt="property" class="img-fluid w-100">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="container">
                                                                <div class="row">
                                                                    <div class="col-xl-8 col-lg-8">
                                                                        <div class="wsus__pro_left_det">
                                                                            <div class="wsus__single_details">
                                                                                <span class="wsus__sale"><?php echo $property['statut']; ?></span>
                                                                                <span class="wsus__sale"><?php echo $property['type']; ?></span>

                                                                                <h3><?php echo $property['titre']; ?></h3>
                                                                                <p><i class="fal fa-map-marker-alt"></i> <?php echo $property['localisation']; ?>
                                                                                </p>
                                                                                <p class="wsus__bold_text"><span><?php echo number_format($property['prix_min']); ?> TND</span></p>
                                                                                <ul>
                                                                                    <li><i class="fal fa-bed"></i> <?php echo $property['nombre_chambres']; ?> Bed</li>
                                                                                    <li><i class="fal fa-shower"></i> <?php echo $property['nombre_salles_bain']; ?> Bath</li>
                                                                                    <li><i class="fal fa-draw-square"></i> <?php echo $property['surface']; ?> Sqft</li>
                                                                                </ul>
                                                                                <div class="wsus__pro_track_area">
                                                                                    <ul>
                                                                                        <li><a href="javascript:;"><i class="fas fa-check"></i> Featured</a></li>


                                                                                        <li><a href="javascript:;"><i class="fas fa-eye"></i> 177</a></li>
                                                                                        <li><a href="#comment"><i class="fas fa-comment-dots"></i> Add Review</a></li>

                                                                                    </ul>
                                                                                    <a class="common_btn_2" href=""><i class="fas fa-heart"></i> Add to Wishlist</a>
                                                                                </div>
                                                                            </div>
                                                                            <div class="wsus__single_column">
                                                                                <h6>Details &amp; Features</h6>
                                                                                <div class="wsus__single_div">
                                                                                    <p><span>Property Type:</span> <?php echo $property['type']; ?></p>
                                                                                    <p><span>Statut:</span> <?php echo $property['statut']; ?></p>
                                                                                    <p><span>Areas:</span> <?php echo $property['surface']; ?> Sqft</p>
                                                                                    <p><span>Bedrooms:</span> <?php echo $property['nombre_chambres']; ?></p>
                                                                                    <p><span>Bathrooms:</span> <?php echo $property['nombre_salles_bain']; ?></p>


                                                                                </div>
                                                                                <div class="wsus__single_div">
                                                                                    <p><span>Rooms:</span> <?php echo $property['rooms']; ?></p>
                                                                                    <p><span>Prix min:</span> <?php echo number_format($property['prix_min']); ?> TND</p>
                                                                                    <p><span>Prix max:</span> <?php echo number_format($property['prix_max']); ?> TND</p>

                                                                                </div>
                                                                            </div>
                                                                            <div id="wsus__accordian">
                                                                                <div class="accordion accordion-flush" id="accordionFlushExample">
                                                                                    <div class="accordion-item">
                                                                                        <h2 class="accordion-header" id="flush-headingOne">
                                                                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                                                                                Description
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                                                                            <div class="accordion-body">
                                                                                                <p><?php echo $property['description']; ?></p>


                                                                                            </div>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="accordion-item">
                                                                                        <h2 class="accordion-header" id="flush-headingThree">
                                                                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                                                                                Aminities
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                                                                            <div class="accordion-body">

                                                                                                <ul>
                                                                                                    <li>Good for kids</li>
                                                                                                </ul>
                                                                                                <ul>
                                                                                                    <li>Elevator in building</li>
                                                                                                </ul>
                                                                                                <ul>
                                                                                                    <li>Bike Parking</li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>


                                                                                </div>
                                                                            </div>
                                                                            <div class="wsus__single_column">
                                                                                <div class="wsus__property_mape_single">
                                                                                    <iframe src="//www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d6900655.9441027045!2d9.347210715387506!3d32.38000431898698!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sfr!2stn!4v1713354269159!5m2!1sfr!2stn" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                                                                                </div>
                                                                            </div>

                                                                            <div class="wsus__pro_det_rev">
                                                                                <div class="wsus__blog_comment_area" id="comment">
                                                                                    <div class="wsus__rite_comment">
                                                                                        <form action="submit_details.php" method="POST">
                                                                                            <input type="hidden" name="_token" value="DfZ6JJXACRJeAmRYE4hbEdwrtkA0eJt1msM9Woz3">
                                                                                            <h3>Write a Review</h3>
                                                                                            <div class="wsus__select_rating">
                                                                                                <div class="col-sm-4 ">
                                                                                                    <div class="row">
                                                                                                        <div class="col-sm-12">
                                                                                                            <table class="table">
                                                                                                                <tbody>
                                                                                                                    <tr>
                                                                                                                        <td class="text-right"><b>5</b> <i class="fas fa-star text-warning"></i></td>
                                                                                                                        <td>
                                                                                                                            <div class="progress" style="width: 15em;">
                                                                                                                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="five_star_progress"></div>
                                                                                                                            </div>
                                                                                                                        </td>
                                                                                                                        <td>(<span id="total_five_star_review">0</span>)</td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td class="text-right"><b>4</b> <i class="fas fa-star text-warning"></i></td>
                                                                                                                        <td>
                                                                                                                            <div class="progress">
                                                                                                                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="four_star_progress"></div>
                                                                                                                            </div>
                                                                                                                        </td>
                                                                                                                        <td>(<span id="total_four_star_review">0</span>)</td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td class="text-right"><b>3</b> <i class="fas fa-star text-warning"></i></td>
                                                                                                                        <td>
                                                                                                                            <div class="progress">
                                                                                                                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="three_star_progress"></div>
                                                                                                                            </div>
                                                                                                                        </td>
                                                                                                                        <td>(<span id="total_three_star_review">0</span>)</td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td class="text-right"><b>2</b> <i class="fas fa-star text-warning"></i></td>
                                                                                                                        <td>
                                                                                                                            <div class="progress">
                                                                                                                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="two_star_progress"></div>
                                                                                                                            </div>
                                                                                                                        </td>
                                                                                                                        <td>(<span id="total_two_star_review">0</span>)</td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td class="text-right"><b>1</b> <i class="fas fa-star text-warning"></i></td>
                                                                                                                        <td>
                                                                                                                            <div class="progress">
                                                                                                                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="one_star_progress"></div>
                                                                                                                            </div>
                                                                                                                        </td>
                                                                                                                        <td>(<span id="total_one_star_review">0</span>)</td>
                                                                                                                    </tr>
                                                                                                                </tbody>
                                                                                                            </table>
                                                                                                        </div>
                                                                                                    </div>


                                                                                                </div>
                                                                                                <div class="col-sm-4 text-center">
                                                                                                    <h1 class="text-warning mt-4 mb-4">
                                                                                                        <b><span id="average_rating">0.0</span> / 5</b>
                                                                                                    </h1>
                                                                                                    <div class="mb-3">
                                                                                                        <i class="fas fa-star star-light mr-1 main_star"></i>
                                                                                                        <i class="fas fa-star star-light mr-1 main_star"></i>
                                                                                                        <i class="fas fa-star star-light mr-1 main_star"></i>
                                                                                                        <i class="fas fa-star star-light mr-1 main_star"></i>
                                                                                                        <i class="fas fa-star star-light mr-1 main_star"></i>
                                                                                                    </div>
                                                                                                    <h3><span id="total_review">0</span> Review</h3>
                                                                                                </div>
                                                                                            </div>

                                                                                            
                                                                                            <div class="col-sm-3 text-center">
                                                                                                <button type="button" name="add_review" id="add_review" class="common_btn_2">Add review</button>
                                                                                            </div>
                                                                                            <!--<a href="https://demo.websolutionus.com/findestate/login" class="text-danger">Please login to write review.</a>-->
                                                                                            <h3 class="mt-3 ml-4">Product Reviews:</h3>
                                                                                            <div class="mt-3" id="review_content"></div>


                                                                                        </form>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                    <div class="col-xl-4 col-lg-4 col-md-10 offset-md-1 offset-lg-0">
                                                                        <div class="wsus__pro_right_det">
                                                                            <div class="wsus__right_sin_det">
                                                                                <div class="wsus__agent_area">
                                                                                    <div class="wsus__agent_img">
                                                                                        <img src="uploads/website-images/earl-newell-2021-10-07-08-20-15-5266.jpg" alt="agent images" class="img-fluid">
                                                                                    </div>
                                                                                    <div class="wsus__agent_text">
                                                                                        <h5><a href="https://demo.websolutionus.com/findestate/agent?user_type=1&amp;user_name=earl-newell">Earl
                                                                                                Newell</a></h5>
                                                                                        <a href="javascript:;"><i class="fas fa-envelope"></i> admin@gmail.com</a>
                                                                                    </div>
                                                                                </div>

                                                                                <form id="listingAuthContactForm" class="wsus__agent_form">
                                                                                    <input type="hidden" name="_token" value="DfZ6JJXACRJeAmRYE4hbEdwrtkA0eJt1msM9Woz3">
                                                                                    <label>Name</label>
                                                                                    <input type="text" name="name">
                                                                                    <label>Email</label>
                                                                                    <input type="email" name="email">
                                                                                    <label>Phone</label>
                                                                                    <input type="text" name="phone">
                                                                                    <label>Phone</label>
                                                                                    <input type="text" name="subject">
                                                                                    <label>Description</label>
                                                                                    <textarea cols="3" rows="5" name="message"></textarea>
                                                                                    <input type="hidden" name="user_type" value="1">
                                                                                    <input type="hidden" name="admin_id" value="4">

                                                                                    <button class="common_btn" type="submit" id="listingAuthorContctBtn"><i id="listcontact-spinner" class="loading-icon fa fa-spin fa-spinner d-none"></i>
                                                                                        Send Message</button>
                                                                                </form>
                                                                            </div>


                                                                            <div class="wsus__sidebar_property">
                                                                                <div class="wsus__sidebar_center">
                                                                                    <h3>Related Properties</h3>
                                                                                    <a href="saybrook-point-resort-marina.html">
                                                                                        <div class="wsus_single_feature">
                                                                                            <img src="uploads/custom-images/property-thumb-2021-10-12-09-50-10-9705.png" alt="property" class="img-fluid">
                                                                                            <h4>Saybrook Point Resort &amp; Marina</h4>
                                                                                            <p>Agoura Hills, Los Angeles</p>
                                                                                            <span>$500</span>
                                                                                        </div>
                                                                                    </a>

                                                                                    <a href="8502-madrone-avenue.html">
                                                                                        <div class="wsus_single_feature">
                                                                                            <img src="uploads/custom-images/property-thumb-2021-10-12-09-42-04-5671.jpg" alt="property" class="img-fluid">
                                                                                            <h4>8502 Madrone Avenue</h4>
                                                                                            <p>Manchester, England</p>
                                                                                            <span>$300</span>
                                                                                        </div>
                                                                                    </a>

                                                                                    <a href="1508-massachusetts-avenue-southeast.html">
                                                                                        <div class="wsus_single_feature">
                                                                                            <img src="uploads/custom-images/property-thumb-2021-10-18-07-15-13-3410.jpg" alt="property" class="img-fluid">
                                                                                            <h4>1508 Massachusetts Avenue Southeast</h4>
                                                                                            <p>95 South Park Avenue, New York, USA, Los Angeles</p>
                                                                                            <span>$650</span>
                                                                                        </div>
                                                                                    </a>

                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </section>
                                                <?php
                                                    } else {
                                                        // Si aucune propriété correspondante n'est trouvée, afficher un message d'erreur
                                                        echo "<p>Aucune propriété correspondante n'a été trouvée.</p>";
                                                    }
                                                } else {
                                                    // Si l'ID de la propriété n'est pas présent dans la requête GET, afficher un message d'erreur
                                                    echo "<p>Aucun ID de propriété n'a été spécifié.</p>";
                                                }
                                                ?>
                                                <div class="snackbars" id="form-output-global"></div>
                                                <!--============================
        PROPERTY DETAILS PAGE END
    ==============================-->


                                                <script src="../findestate/user/js/script.js"></script>


                                                <!--============================
          FOOTER PART END
    ==============================-->
                                                <!-- Call to Action End -->



                                                <!-- JavaScript Libraries -->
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

                                                <!--bootstrap js-->
                                                <script src="../findestate/user/js/bootstrap.bundle.min.js"></script>
                                                <!--font-awesome js-->
                                                <script src="../findestate/user/js/Font-Awesome.js"></script>
                                                <!--select2 js-->
                                                <script src="../findestate/user/js/select2.min.js"></script>
                                                <script src="../findestate/user/js/jquery.nice-select.min.js"></script>
                                                <!--counter js-->
                                                <script src="../findestate/user/js/jquery.waypoints.min.js"></script>
                                                <script src="../findestate/user/js/jquery.countup.min.js"></script>
                                                <!--slick js-->
                                                <script src="../findestate/user/js/slick.min.js"></script>
                                                <!--venobox js-->
                                                <script src="../findestate/user/js/venobox.min.js"></script>
                                                <!--nice-number js-->
                                                <script src="../findestate/user/js/jquery.nice-number.min.js"></script>
                                                <!--imageuploadify js-->
                                                <script src="../findestate/user/js/imageuploadify.min.js"></script>
                                                <!--add row js-->
                                                <script src="../findestate/user/js/add-row.js"></script>

                                                <script src="../findestate/user/js/main.js"></script>
                                                <script src="../findestate/toastr/toastr.min.js"></script>

                                                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                                <script src="../inc/js/core.min.js"></script>
                                                <script src="../inc/js/script.js"></script>
                                                <script src="../inc/lib/wow/wow.min.js"></script>
                                                <script src="../inc/lib/easing/easing.min.js"></script>
                                                <script src="../inc/lib/waypoints/waypoints.min.js"></script>
                                                <script src="../inc/lib/owlcarousel/owl.carousel.min.js"></script>

                                                <!-- Template Javascript -->
                                                <script src="../inc/js/main.js"></script>


                                                <script>
                                                    (function($) {
                                                        "use strict";
                                                        $(document).ready(function() {
                                                            $("#subscribeBtn").on('click', function(e) {
                                                                e.preventDefault();
                                                                // project demo mode check
                                                                var isDemo = "0"
                                                                var demoNotify = "You can change nothing in demo mode!"
                                                                if (isDemo == 0) {
                                                                    toastr.error(demoNotify);
                                                                    return;
                                                                }
                                                                // end

                                                                $("#subscribe-spinner").removeClass('d-none')
                                                                $("#subscribeBtn").addClass('custom-opacity')
                                                                $("#subscribeBtn").removeClass('common_btn_2')
                                                                $("#subscribeBtn").attr('disabled', true);

                                                                $.ajax({
                                                                    url: "https://demo.websolutionus.com/findestate/subscribe-us",
                                                                    type: "get",
                                                                    data: $('#subscribeForm').serialize(),
                                                                    success: function(response) {
                                                                        if (response.success) {
                                                                            $("#subscribeForm").trigger("reset");
                                                                            toastr.success(response.success)

                                                                            $("#subscribe-spinner").addClass('d-none')
                                                                            $("#subscribeBtn").removeClass('custom-opacity')
                                                                            $("#subscribeBtn").addClass('common_btn_2')
                                                                            $("#subscribeBtn").attr('disabled', false);

                                                                        }
                                                                        if (response.error) {
                                                                            toastr.error(response.error)
                                                                            $("#subscribeForm").trigger("reset");
                                                                            $("#subscribe-spinner").addClass('d-none')
                                                                            $("#subscribeBtn").removeClass('custom-opacity')
                                                                            $("#subscribeBtn").addClass('common_btn_2')
                                                                            $("#subscribeBtn").attr('disabled', false);
                                                                        }
                                                                    },
                                                                    error: function(response) {
                                                                        if (response.responseJSON.errors.email) {

                                                                            toastr.error(response.responseJSON.errors.email[0])

                                                                            $("#subscribe-spinner").addClass('d-none')
                                                                            $("#subscribeBtn").removeClass('custom-opacity')
                                                                            $("#subscribeBtn").addClass('common_btn_2')
                                                                            $("#subscribeBtn").attr('disabled', false);

                                                                        }
                                                                    }

                                                                });


                                                            })



                                                        });

                                                    })(jQuery);
                                                </script>
                                                <script>
                                                    $(document).ready(function() {

                                                        var rating_data = 0;

                                                        $('#add_review').click(function() {

                                                            $('#review_modal').modal('show');

                                                        });

                                                        $(document).on('mouseenter', '.submit_star', function() {

                                                            var rating = $(this).data('rating');

                                                            reset_background();

                                                            for (var count = 1; count <= rating; count++) {

                                                                $('#submit_star_' + count).addClass('text-warning');

                                                            }

                                                        });

                                                        function reset_background() {
                                                            for (var count = 1; count <= 5; count++) {

                                                                $('#submit_star_' + count).addClass('star-light');

                                                                $('#submit_star_' + count).removeClass('text-warning');

                                                            }
                                                        }

                                                        $(document).on('mouseleave', '.submit_star', function() {

                                                            reset_background();

                                                            for (var count = 1; count <= rating_data; count++) {

                                                                $('#submit_star_' + count).removeClass('star-light');

                                                                $('#submit_star_' + count).addClass('text-warning');
                                                            }

                                                        });

                                                        $(document).on('click', '.submit_star', function() {

                                                            rating_data = $(this).data('rating');

                                                        });

                                                        $('#save_review').click(function() {

                                                            var user_name = $('#user_name').val();

                                                            var user_review = $('#user_review').val();

                                                            if (user_name == '' || user_review == '') {
                                                                alert("Please Fill Both Field");
                                                                return false;
                                                            } else {
                                                                $.ajax({
                                                                    url: "submit_rating.php",
                                                                    method: "POST",
                                                                    data: {
                                                                        rating_data: rating_data,
                                                                        user_name: user_name,
                                                                        user_review: user_review
                                                                    },
                                                                    success: function(data) {
                                                                        $('#review_modal').modal('hide');

                                                                        load_rating_data();

                                                                        alert(data);
                                                                    }
                                                                })
                                                            }

                                                        });

                                                        load_rating_data();

                                                        function load_rating_data() {
                                                            $.ajax({
                                                                url: "submit_rating.php",
                                                                method: "POST",
                                                                data: {
                                                                    action: 'load_data'
                                                                },
                                                                dataType: "JSON",
                                                                success: function(data) {
                                                                    $('#average_rating').text(data.average_rating);
                                                                    $('#total_review').text(data.total_review);

                                                                    var count_star = 0;

                                                                    $('.main_star').each(function() {
                                                                        count_star++;
                                                                        if (Math.ceil(data.average_rating) >= count_star) {
                                                                            $(this).addClass('text-warning');
                                                                            $(this).addClass('star-light');
                                                                        }
                                                                    });

                                                                    $('#total_five_star_review').text(data.five_star_review);

                                                                    $('#total_four_star_review').text(data.four_star_review);

                                                                    $('#total_three_star_review').text(data.three_star_review);

                                                                    $('#total_two_star_review').text(data.two_star_review);

                                                                    $('#total_one_star_review').text(data.one_star_review);

                                                                    $('#five_star_progress').css('width', (data.five_star_review / data.total_review) * 100 + '%');

                                                                    $('#four_star_progress').css('width', (data.four_star_review / data.total_review) * 100 + '%');

                                                                    $('#three_star_progress').css('width', (data.three_star_review / data.total_review) * 100 + '%');

                                                                    $('#two_star_progress').css('width', (data.two_star_review / data.total_review) * 100 + '%');

                                                                    $('#one_star_progress').css('width', (data.one_star_review / data.total_review) * 100 + '%');

                                                                    if (data.review_data.length > 0) {
                                                                        var html = '';

                                                                        for (var count = 0; count < data.review_data.length; count++) {
                                                                            html += '<div class="row mb-3">';

                                                                            html += '<div class="col-sm-1"><div class="rounded-circle bg-danger text-white pt-2 pb-2"><h3 class="text-center">' + data.review_data[count].user_name.charAt(0) + '</h3></div></div>';

                                                                            html += '<div class="col-sm-11">';

                                                                            html += '<div class="card">';

                                                                            html += '<div class="card-header"><b>' + data.review_data[count].user_name + '</b></div>';

                                                                            html += '<div class="card-body">';

                                                                            for (var star = 1; star <= 5; star++) {
                                                                                var class_name = '';

                                                                                if (data.review_data[count].rating >= star) {
                                                                                    class_name = 'text-warning';
                                                                                } else {
                                                                                    class_name = 'star-light';
                                                                                }

                                                                                html += '<i class="fas fa-star ' + class_name + ' mr-1"></i>';
                                                                            }

                                                                            html += '<br />';

                                                                            html += data.review_data[count].user_review;

                                                                            html += '</div>';

                                                                            html += '<div class="card-footer text-right">On ' + data.review_data[count].datetime + '</div>';

                                                                            html += '</div>';

                                                                            html += '</div>';

                                                                            html += '</div>';
                                                                        }

                                                                        $('#review_content').html(html);
                                                                    }
                                                                }
                                                            })
                                                        }

                                                    });
                                                </script>
                                                <?php require_once("../inc/bas.inc.php") ?>
    </body>

    </html>

    <div id="review_modal" class="modal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Submit Review</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h4 class="text-center mt-2 mb-4">
                        <i class="fas fa-star star-light submit_star mr-1" id="submit_star_1" data-rating="1"></i>
                        <i class="fas fa-star star-light submit_star mr-1" id="submit_star_2" data-rating="2"></i>
                        <i class="fas fa-star star-light submit_star mr-1" id="submit_star_3" data-rating="3"></i>
                        <i class="fas fa-star star-light submit_star mr-1" id="submit_star_4" data-rating="4"></i>
                        <i class="fas fa-star star-light submit_star mr-1" id="submit_star_5" data-rating="5"></i>
                    </h4>
                    <div class="form-group">
                        <label for="">Your Name:</label>
                        <input type="text" name="user_name" id="user_name" class="form-control" placeholder="Enter Your Name" />
                    </div>
                    <div class="form-group">
                        <label for="">Comment:</label>
                        <textarea name="user_review" id="user_review" class="form-control" placeholder="Type Review Here"></textarea>
                    </div>
                    <div class="form-group text-center mt-4">
                        <button type="button" class="btn btn-primary" id="save_review">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>