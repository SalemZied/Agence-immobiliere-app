<?php
require_once("../inc/init.inc.php");
//--------------------------------- TRAITEMENTS PHP ---------------------------------//
if (!internauteEstConnecte()) {
	header("location:login.php");
}

$contenu_full_name .= '<p class="centre">Bonjour <strong>' .  $_SESSION['membre']['nom'] . '</strong></p>'; // exercice: tenter d'afficher le pseudo de l'internaute pour lui dire Bonjour.
$contenu .= '<div class="cadre"><h2> Voici vos informations de profil </h2>';
$contenu_nom .=  $_SESSION['membre']['nom'];
$contenu_prenom .=  $_SESSION['membre']['prenom'];
$contenu_email .=  $_SESSION['membre']['email'];
$contenu_adresse .=  $_SESSION['membre']['adresse'];

//--------------------------------- AFFICHAGE HTML ---------------------------------//
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
	<link href="../inc/lib/animate/animate.min.css" rel="stylesheet">
	<link href="../inc/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

	<link rel="stylesheet" href="../inc/css/fonts.css">


	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
	<link href="../inc/css/bootstrap.min.css" rel="stylesheet">


	<link rel="stylesheet" href="../inc/css/style.css">
	<link rel="stylesheet" href="../inc/css/profil.css">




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
											<div class="container bootstrap snippets bootdey">
												<div class="row">
													<div class="profile-nav col-md-3 ">
														<div class="panel">
															<div class="user-heading round bg-gray-800">
																<a href="#">
																	<img src="uploads/anonyme.jpg" alt="">
																</a>
																<h1><?php echo  $contenu_nom ?> <?php echo $contenu_prenom  ?> </h1>
																<p><?php echo  $contenu_email ?></p>
															</div>

															<ul class="nav nav-pills nav-stacked">
																<li class="active"><a data-toggle="tab" href="#tab1"> <i class="fa fa-user"></i> Profile</a></li>
																<li><a href="#"> <i class="fa fa-calendar"></i> Recent Activity </a></li>
																<li><a data-toggle="tab" href="#tab2" id="editProfile"> <i class="fa fa-edit"></i> Edit profile</a></li>
															</ul>
														</div>
													</div>
													<div class="profile-info col-md-9">
														<!--<div class="panel">
															<form>
																<textarea placeholder="Whats in your mind today?" rows="2" class="form-control input-lg p-text-area"></textarea>
															</form>
															<footer class="panel-footer">
																<button class="btn btn-warning pull-right">Post</button>
																<ul class="nav nav-pills">
																	<li>
																		<a href="#"><i class="fa fa-map-marker"></i></a>
																	</li>
																	<li>
																		<a href="#"><i class="fa fa-camera"></i></a>
																	</li>
																	<li>
																		<a href="#"><i class=" fa fa-film"></i></a>
																	</li>
																	<li>
																		<a href="#"><i class="fa fa-microphone"></i></a>
																	</li>
																</ul>
															</footer>
														</div>-->
														<div id="tab1" class="tab-pane fade in active">
															<div class="panel">
																<div class="bio-graph-heading bg-gray-800">
																	Aliquam ac magna metus. Nam sed arcu non tellus fringilla fringilla ut vel ispum. Aliquam ac
																	magna metus.
																</div>
																<div class="panel-body bio-graph-info">
																	<h1>Bio Graph</h1>
																	<div class="row">
																		<div class="bio-row">
																			<p><span>nom </span>: <?php echo  $contenu_nom ?></p>
																		</div>
																		<div class="bio-row">
																			<p><span>prénom </span>: <?php echo  $contenu_prenom ?></p>
																		</div>
																		<div class="bio-row">
																			<p><span>pays </span>: </p>
																		</div>
																		<div class="bio-row">
																			<p><span>Birthday</span>: </p>
																		</div>
																		<div class="bio-row">
																			<p><span>adresse </span>: <?php echo  $contenu_adresse ?></p>
																		</div>
																		<div class="bio-row">
																			<p><span>Email </span>: <?php echo  $contenu_email ?></p>
																		</div>
																		<div class="bio-row">
																			<p><span>phone </span>: </p>
																		</div>
																		<div class="bio-row">
																			<p><span>Phone </span>: 88 (02) 123456</p>
																		</div>
																	</div>
																</div>
															</div>
															<div>
																<div class="row">
																	<div class="col-md-6">
																		<div class="panel">
																			<div class="panel-body">
																				<div class="bio-chart">
																					<div style="display:inline;width:100px;height:100px;"><canvas width="100" height="100px"></canvas><input class="knob" data-width="100" data-height="100" data-displayprevious="true" data-thickness=".2" value="35" data-fgcolor="#e06b7d" data-bgcolor="#e8e8e8" style="width: 54px; height: 33px; position: absolute; vertical-align: middle; margin-top: 33px; margin-left: -77px; border: 0px; font-weight: bold; font-style: normal; font-variant: normal; font-stretch: normal; font-size: 20px; line-height: normal; font-family: Arial; text-align: center; color: rgb(224, 107, 125); padding: 0px; -webkit-appearance: none; background: none;">
																					</div>
																				</div>
																				<div class="bio-desk">
																					<h4 class="red">Envato Website</h4>
																					<p>Started : 15 July</p>
																					<p>Deadline : 15 August</p>
																				</div>
																			</div>
																		</div>
																	</div>
																	<div class="col-md-6">
																		<div class="panel">
																			<div class="panel-body">
																				<div class="bio-chart">
																					<div style="display:inline;width:100px;height:100px;"><canvas width="100" height="100px"></canvas><input class="knob" data-width="100" data-height="100" data-displayprevious="true" data-thickness=".2" value="63" data-fgcolor="#4CC5CD" data-bgcolor="#e8e8e8" style="width: 54px; height: 33px; position: absolute; vertical-align: middle; margin-top: 33px; margin-left: -77px; border: 0px; font-weight: bold; font-style: normal; font-variant: normal; font-stretch: normal; font-size: 20px; line-height: normal; font-family: Arial; text-align: center; color: rgb(76, 197, 205); padding: 0px; -webkit-appearance: none; background: none;">
																					</div>
																				</div>
																				<div class="bio-desk">
																					<h4 class="terques">ThemeForest CMS </h4>
																					<p>Started : 15 July</p>
																					<p>Deadline : 15 August</p>
																				</div>
																			</div>
																		</div>
																	</div>
																	<div class="col-md-6">
																		<div class="panel">
																			<div class="panel-body">
																				<div class="bio-chart">
																					<div style="display:inline;width:100px;height:100px;"><canvas width="100" height="100px"></canvas><input class="knob" data-width="100" data-height="100" data-displayprevious="true" data-thickness=".2" value="75" data-fgcolor="#96be4b" data-bgcolor="#e8e8e8" style="width: 54px; height: 33px; position: absolute; vertical-align: middle; margin-top: 33px; margin-left: -77px; border: 0px; font-weight: bold; font-style: normal; font-variant: normal; font-stretch: normal; font-size: 20px; line-height: normal; font-family: Arial; text-align: center; color: rgb(150, 190, 75); padding: 0px; -webkit-appearance: none; background: none;">
																					</div>
																				</div>
																				<div class="bio-desk">
																					<h4 class="green">VectorLab Portfolio</h4>
																					<p>Started : 15 July</p>
																					<p>Deadline : 15 August</p>
																				</div>
																			</div>
																		</div>
																	</div>
																	<div class="col-md-6">
																		<div class="panel">
																			<div class="panel-body">
																				<div class="bio-chart">
																					<div style="display:inline;width:100px;height:100px;"><canvas width="100" height="100px"></canvas><input class="knob" data-width="100" data-height="100" data-displayprevious="true" data-thickness=".2" value="50" data-fgcolor="#cba4db" data-bgcolor="#e8e8e8" style="width: 54px; height: 33px; position: absolute; vertical-align: middle; margin-top: 33px; margin-left: -77px; border: 0px; font-weight: bold; font-style: normal; font-variant: normal; font-stretch: normal; font-size: 20px; line-height: normal; font-family: Arial; text-align: center; color: rgb(203, 164, 219); padding: 0px; -webkit-appearance: none; background: none;">
																					</div>
																				</div>
																				<div class="bio-desk">
																					<h4 class="purple">Adobe Muse Template</h4>
																					<p>Started : 15 July</p>
																					<p>Deadline : 15 August</p>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div id="tab2" class=" tab-pane fade ">
															<div class="panel">
																<div class="formbold-input-flex">
																	<div>
																		<label for="firstname" class="formbold-form-label"> First name </label>
																		<input type="text" name="firstname" placeholder="Andrio" id="firstname" class="formbold-form-input" />
																	</div>
																	<div>
																		<label for="lastname" class="formbold-form-label"> Last name </label>
																		<input type="text" name="lastname" placeholder="Dolee" id="lastname" class="formbold-form-input" />
																	</div>
																</div>

																<div class="formbold-input-flex">
																	<div>
																		<label for="dob" class="formbold-form-label"> Date of Birth </label>
																		<input type="date" name="dob" id="dob" class="formbold-form-input" />
																	</div>
																	<div>
																		<label for="email" class="formbold-form-label"> Email Address </label>
																		<input type="email" name="email" placeholder="example@mail.com" id="email" class="formbold-form-input" />
																	</div>
																</div>
																<div>
																	<label for="address" class="formbold-form-label"> Address </label>
																	<input type="text" name="address" id="address" placeholder="Flat 4, 24 Castle Street, Perth, PH1 3JY" class="formbold-form-input" />
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="snackbars" id="form-output-global"></div>

											<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
											<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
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

												$(document).ready(function() {
													// Handle click event for "Edit Profile"
													$('#editProfile').click(function() {
														// Show Tab 2 and hide Tab 1
														$('#tab1').removeClass('active');
														$('#tab1').removeClass('in');
														$('#tab2').addClass('active');
														$('#tab2').addClass('in');
													});
												});
											</script>
											<?php require_once("../inc/bas.inc.php"); ?>