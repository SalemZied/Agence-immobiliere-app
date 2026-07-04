<?php require_once("../inc/init.inc.php"); ?>
<?php
//-----------------------------------------Traitement PHP-------------------------------//
if (isset($_POST['submit'])) {
	// getting Post values	
	$name = $_POST['name'];
	$phoneno = $_POST['phonenumber'];
	$email = $_POST['emailaddres'];
	$message = $_POST['message'];
	$uip = $_SERVER['REMOTE_ADDR'];
	$isread = 0;
	// Insert quaery
	$sql = "INSERT INTO  tblcontactdata(FullName,phoneNumber,EmailId,Message,UserIp,Is_Read) VALUES(:fname,:phone,:email,:message,:uip,:isread)";
	$query = $pdo->prepare($sql);
	// Bind parameters
	$query->bindParam(':fname', $name, PDO::PARAM_STR);
	$query->bindParam(':phone', $phoneno, PDO::PARAM_STR);
	$query->bindParam(':email', $email, PDO::PARAM_STR);
	$query->bindParam(':message', $message, PDO::PARAM_STR);
	$query->bindParam(':uip', $uip, PDO::PARAM_STR);
	$query->bindParam(':isread', $isread, PDO::PARAM_STR);
	$query->execute();
	$lastInsertId = $pdo->lastInsertId();
	if ($lastInsertId) {
		echo "<script>alert('Your info submitted successfully.');</script>";
	} else {
		echo "<script>alert('Something went wrong. Please try again');</script>";
		}
}
//------------------------------------------Affichage HTML------------------------------//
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
	<link rel="stylesheet" id="titan-adminbar-styles-css" href="../wp-content/plugins/anti-spam/assets/css/admin-bara927.css?ver=7.3.5" type="text/css" media="all" />
	<link rel="stylesheet" id="contact-form-7-css" href="../wp-content/plugins/contact-form-7/includes/css/stylesf2b4.css?ver=5.7.7" type="text/css" media="all" />
	<link rel="stylesheet" id="rabbit_css-css" href="../../export.qodethemes.com/_toolbar/assets/css/rbt-modules0757.css?ver=6.2.4" type="text/css" media="all" />
	<link rel="stylesheet" id="qodef-membership-style-css" href="../wp-content/plugins/select-membership/assets/css/membership.min0757.css?ver=6.2.4" type="text/css" media="all" />
	<link rel="stylesheet" id="qodef-membership-responsive-style-css" href="../wp-content/plugins/select-membership/assets/css/membership-responsive.min0757.css?ver=6.2.4" type="text/css" media="all" />
	<link rel="stylesheet" id="select2-css" href="../wp-content/plugins/woocommerce/assets/css/select22922.css?ver=7.7.2" type="text/css" media="all" />
	<link rel="stylesheet" id="eiddo-qodef-modules-css" href="../wp-content/themes/eiddo/assets/css/modules.min0757.css?ver=6.2.4" type="text/css" media="all" />
	<link rel="stylesheet" id="qodef-re-style-css" href="../wp-content/plugins/select-real-estate/assets/css/real-estate.min0757.css?ver=6.2.4" type="text/css" media="all" />
	<link rel="stylesheet" id="eiddo-qodef-modules-responsive-css" href="../wp-content/themes/eiddo/assets/css/modules-responsive.min0757.css?ver=6.2.4" type="text/css" media="all" />
	<link rel="stylesheet" id="qodef-re-responsive-style-css" href="../wp-content/plugins/select-real-estate/assets/css/real-estate-responsive.min0757.css?ver=6.2.4" type="text/css" media="all" />
	<link rel="stylesheet" id="eiddo-qodef-woo-responsive-css" href="../wp-content/themes/eiddo/assets/css/woocommerce-responsive.min0757.css?ver=6.2.4" type="text/css" media="all" />
	<link rel="stylesheet" id="eiddo-qodef-style-dynamic-css" href="../wp-content/themes/eiddo/assets/css/style_dynamic514f.css?ver=1669380543" type="text/css" media="all" />
	<link rel="stylesheet" id="eiddo-qodef-style-dynamic-responsive-css" href="../wp-content/themes/eiddo/assets/css/style_dynamic_responsive514f.css?ver=1669380543" type="text/css" media="all" />
	<link rel="stylesheet" id="eiddo-qodef-google-fonts-css" href="https://fonts.googleapis.com/css?family=PT+Sans%3A300%2C400%2C500%7CRoboto%3A300%2C400%2C500%7CPoppins%3A300%2C400%2C500&amp;subset=latin-ext&amp;ver=1.0.0" type="text/css" media="all" />
	<link rel="stylesheet" id="js_composer_front-css" href="../wp-content/plugins/js_composer/assets/css/js_composer.min555b.css?ver=6.13.0" type="text/css" media="all" />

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

		.vc_custom_1520326272848 {
			padding-top: 98px !important;
			padding-bottom: 140px !important;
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
											<section class="wpb-content-wrapper">
												<div class="qodef-row-grid-section-wrapper qodef-parallax-row-holder qodef-content-aligment-center" style="background-image: url('../inc/images/contact.jpg'); ">
													<div class="qodef-row-grid-section">
														<div class="vc_row wpb_row vc_row-fluid">
															<div class="wpb_column vc_column_container vc_col-sm-12">
																<div class="vc_column-inner">
																	<div class="wpb_wrapper">
																		<div class="qodef-elements-holder   qodef-one-column  qodef-responsive-mode-768 ">
																			<div class="qodef-eh-item   qodef-horizontal-alignment-center " data-item-class="qodef-eh-custom-3871" data-1280-1600="129px 20%" data-1024-1280="129px 21%" data-768-1024="113px 7% 134px" data-680-768="113px 0 134px" data-680="113px 0 134px">
																				<div class="qodef-eh-item-inner">
																					<div class="qodef-eh-item-content qodef-eh-custom-3871" style="padding: 129px 24%">
																						<h2 class="qodef-custom-font-holder  qodef-cf-1965  " style="font-size: 72px;line-height: 64px;color: #ffffff" data-item-class="qodef-cf-1965" data-font-size-680="57px">
																							Contact Us</h2>
																						<p class="qodef-custom-font-holder  qodef-cf-8000  " style="font-size: 18px;color: #ffffff" data-item-class="qodef-cf-8000">
																							Notre équipe est prête à vous aider à optimiser vos annonces pour une visibilité maximale.
																							Contactez-nous pour commencer à
																							créer des annonces qui se démarquent et attirent des clients potentiels.
																						</p>
																					</div>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="qodef-row-grid-section-wrapper " style="background-color:#ffffff">
													<div class="qodef-row-grid-section">
														<div class="vc_row wpb_row vc_row-fluid vc_custom_1520326272848">
															<div class="wpb_column vc_column_container vc_col-sm-12 vc_col-lg-6 vc_col-md-12">
																<div class="vc_column-inner">
																	<div class="wpb_wrapper">
																		<div class="qodef-elements-holder   qodef-one-column  qodef-responsive-mode-768 ">
																			<div class="qodef-eh-item    " data-item-class="qodef-eh-custom-3373" data-1280-1600="0 11px 0 0" data-1024-1280="0 0 0 0" data-768-1024="0 0 29px 0" data-680-768="0 0 29px 0" data-680="0 0 29px 0">
																				<div class="qodef-eh-item-inner">
																					<div class="qodef-eh-item-content qodef-eh-custom-3373" style="padding: 0 33px 0 0">
																						<div class="wpb_text_column wpb_content_element ">
																							<div class="wpb_wrapper">
																								<h2>À Propos de notre agence</h2>
																							</div>
																						</div>
																						<div class="vc_empty_space" style="height: 10px"><span class="vc_empty_space_inner"></span>
																						</div>
																						<div class="wpb_text_column wpb_content_element ">
																							<div class="wpb_wrapper">
																								<p>Notre agence immobilière en ligne se consacre à offrir des solutions innovantes et personnalisées pour répondre
																									à vos besoins en matière de biens immobiliers. Nous combinons technologie de pointe et expertise humaine pour
																									vous guider à travers chaque étape du processus, que vous soyez
																									à la recherche d'une maison à acheter, à louer, ou si vous souhaitez vendre votre propriété.</p>
																							</div>
																						</div>
																						<div class="vc_empty_space" style="height: 12px"><span class="vc_empty_space_inner"></span>
																						</div>
																						<div class="wpb_text_column wpb_content_element ">
																							<div class="wpb_wrapper">
																								<p>Nous vous proposons une interface intuitive qui permet de rechercher des propriétés, de consulter des photos haute résolution,
																									et de planifier des visites virtuelles ou en personne.</p>
																							</div>
																						</div>
																						<div class="vc_empty_space" style="height: 20px"><span class="vc_empty_space_inner"></span>
																						</div>
																						<div class="qodef-iwt clearfix  qodef-iwt-icon-left-from-title qodef-iwt-icon-medium">
																							<div class="qodef-iwt-content">
																								<h6 class="qodef-iwt-title" style="color: #5b5a5a;margin-top: 10px">
																									<a itemprop="url" href="#" target="_self">
																										<span class="qodef-iwt-icon">
																											<span class="qodef-icon-shortcode qodef-normal   qodef-icon-medium" data-color="#000000">
																												<i class="qodef-icon-simple-line-icon icon-location-pin qodef-icon-element" style="color: #000000;font-size:14px"></i>
																											</span>
																										</span>
																										<span class="qodef-iwt-title-text">774
																											774 Avenue Habib Bourguiba, Tunis 1002, Tunisie.</span>
																									</a>
																								</h6>
																							</div>
																						</div>
																						<div class="qodef-iwt clearfix  qodef-iwt-icon-left-from-title qodef-iwt-icon-medium">
																							<div class="qodef-iwt-content">
																								<h6 class="qodef-iwt-title" style="color: #5b5a5a;margin-top: 10px">
																									<a itemprop="url" href="tel:+1%20(800)%20990%208877" target="_self">
																										<span class="qodef-iwt-icon">
																											<span class="qodef-icon-shortcode qodef-normal   qodef-icon-medium" data-color="#000000">
																												<i class="qodef-icon-simple-line-icon icon-call-end qodef-icon-element" style="color: #000000;font-size:14px"></i>
																											</span>
																										</span>
																										<span class="qodef-iwt-title-text">Call
																											us FREE (+216) 53 522 422</span>
																									</a>
																								</h6>
																							</div>
																						</div>
																						<div class="qodef-iwt clearfix  qodef-iwt-icon-left-from-title qodef-iwt-icon-medium">
																							<div class="qodef-iwt-content">
																								<h6 class="qodef-iwt-title" style="color: #5b5a5a;margin-top: 10px">
																									<a itemprop="url" href="https://eiddo.qodeinteractive.com/cdn-cgi/l/email-protection#e88d818c8c87a899878c8d81869c8d9a898b9c819e8dc68b8785" target="_self">
																										<span class="qodef-iwt-icon">
																											<span class="qodef-icon-shortcode qodef-normal   qodef-icon-medium" data-color="#000000">
																												<i class="qodef-icon-simple-line-icon icon-envelope qodef-icon-element" style="color: #000000;font-size:14px"></i>
																											</span>
																										</span>
																										<span class="qodef-iwt-title-text"><span class="__cf_email__" data-cfemail="cda8a4a9a9a28dbca2a9a8a4a3b9a8bfacaeb9a4bba8e3aea2a0">StayFinder@agence.com
																								</h6>
																							</div>
																						</div>
																						<div class="vc_empty_space" style="height: 31px"><span class="vc_empty_space_inner"></span>
																						</div>
																						<div class="wpb_text_column wpb_content_element ">
																							<div class="wpb_wrapper">
																								<p>Don’t forget to fullow us on:
																								</p>
																							</div>
																						</div>
																						<div class="vc_empty_space" style="height: 4px"><span class="vc_empty_space_inner"></span>
																						</div> <span class="qodef-icon-shortcode qodef-normal   " style="margin: 0 0 0 0" data-hover-color="#078169" data-color="#010101">
																							<a itemprop="url" class href="https://twitter.com/QodeInteractive" target="_blank">
																								<i class="qodef-icon-font-awesome fa fa-twitter qodef-icon-element" style="color: #010101;font-size:15px"></i>
																							</a>
																						</span>
																						<span class="qodef-icon-shortcode qodef-normal   " style="margin: 0 0 0 16px" data-hover-color="#078169" data-color="#010101">
																							<a itemprop="url" class href="https://www.pinterest.com/qodeinteractive/" target="_blank">
																								<i class="qodef-icon-font-awesome fa fa-pinterest-p qodef-icon-element" style="color: #010101;font-size:15px"></i>
																							</a>
																						</span>
																						<span class="qodef-icon-shortcode qodef-normal   " style="margin: 0 0 0 16px" data-hover-color="#078169" data-color="#010101">
																							<a itemprop="url" class href="https://www.facebook.com/QodeInteractive/" target="_blank">
																								<i class="qodef-icon-font-awesome fa fa-facebook qodef-icon-element" style="color: #010101;font-size:15px"></i>
																							</a>
																						</span>
																						<span class="qodef-icon-shortcode qodef-normal   " style="margin: 0 0 0 16px" data-hover-color="#078169" data-color="#010101">
																							<a itemprop="url" class href="https://www.instagram.com/qodeinteractive/" target="_blank">
																								<i class="qodef-icon-font-awesome fa fa-instagram qodef-icon-element" style="color: #010101;font-size:15px"></i>
																							</a>
																						</span>
																						<span class="qodef-icon-shortcode qodef-normal   " style="margin: 0 0 0 16px" data-hover-color="#078169" data-color="#010101">
																							<a itemprop="url" class href="https://www.flickr.com/" target="_blank">
																								<i class="qodef-icon-font-awesome fa fa-flickr qodef-icon-element" style="color: #010101;font-size:15px"></i>
																							</a>
																						</span>
																					</div>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
															<div class="wpb_column vc_column_container vc_col-sm-12 vc_col-lg-6 vc_col-md-12">
																<div class="vc_column-inner">
																	<div class="wpb_wrapper">
																		<div class="wpb_text_column wpb_content_element ">
																			<div class="wpb_wrapper">
																				<h1>Send Us A Message</h1>
																			</div>
																		</div>
																		<div class="vc_empty_space" style="height: 20px"><span class="vc_empty_space_inner"></span></div>
																		<div class="wpcf7 no-js" id="wpcf7-f4-p639-o1" lang="en-US" dir="ltr">
																			<div class="screen-reader-response">
																				<p role="status" aria-live="polite" aria-atomic="true"></p>
																				<ul></ul>
																			</div>
																			<form action="" method="post" class="wpcf7-form init cf7_custom_style_1 demo" aria-label="Contact form" novalidate="novalidate" data-status="init">
																				<div style="display: none;">
																					<input type="hidden" name="_wpcf7" value="4" />
																					<input type="hidden" name="_wpcf7_version" value="5.7.7" />
																					<input type="hidden" name="_wpcf7_locale" value="en_US" />
																					<input type="hidden" name="_wpcf7_unit_tag" value="wpcf7-f4-p639-o1" />
																					<input type="hidden" name="_wpcf7_container_post" value="639" />
																					<input type="hidden" name="_wpcf7_posted_data_hash" value />
																				</div>
																				<span class="wpcf7-form-control-wrap" data-name="your-name">
																					<input size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="NAME" value type="text" name="name" /></span>
																				<span class="wpcf7-form-control-wrap" data-name="your-email">
																					<input size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-email" aria-required="true" aria-invalid="false" placeholder="E-MAIL" value type="email" name="emailaddres" /></span>
																				<span class="wpcf7-form-control-wrap" data-name="your-phone">
																					<input size="40" class="wpcf7-form-control wpcf7-text" aria-invalid="false" placeholder="PHONE" value type="text" name="phonenumber" /></span>
																				<span class="wpcf7-form-control-wrap" data-name="your-message">
																					<textarea cols="40" rows="10" class="wpcf7-form-control wpcf7-textarea" aria-invalid="false" placeholder="MESSAGE" name="message"></textarea></span>
																				<input class="wpcf7-form-control has-spinner wpcf7-submit" type="submit" value="Send" name="submit" />
																				<div class="wpcf7-response-output" aria-hidden="true"></div>
																			</form>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</section>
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