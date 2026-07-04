<!Doctype html>
<html>

<?php
require_once("inc/init.inc.php"); ?>

<head>
  <title>StayFinder - Agence immobiliere</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="short icon" type="x-icon" href="inc/images/1.jfg">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="inc/css/bootstrap.css">
  <link rel="stylesheet" href="inc/css/fonts.css">
  <link rel="stylesheet" href="inc/css/style.css">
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

  <section class="section novi-background bg-cover section-horace">
    <div class="section-horace-left bg-gray-800">
      <div class="section-horace-left-content text-center">
        <article class="project-classic project-classic-2">
          <div class="project-classic-title">Maison <br>neuve</div>
          <h6 class="project-classic-text">Achat, Vente, Location<br>Trouvez votre bien<br>idéal à Tunisie</h6>
          <a class="button button-jerry button-primary-outline" href="#">Commencez<span class="button-jerry-line"></span><span class="button-jerry-line"></span><span class="button-jerry-line"></span><span class="button-jerry-line"></span></a>
        </article>
      </div>
      <div class="section-horace-left-panel">
        <div class="swiper-custom-nav">
          <!-- Swiper Navigation-->
          <div class="swiper-button-prev mdi mdi-arrow-left" id="swiper-prev"></div>
          <div class="swiper-button-next mdi mdi-arrow-right" id="swiper-next"></div>
        </div>
      </div>
    </div>
    <!-- Swiper-->
    <div class="swiper-container swiper-slider swiper-slider-1" data-loop="true" data-autoplay="5000" data-simulate-touch="false" data-custom-prev="#swiper-prev" data-custom-next="#swiper-next" data-slide-effect="fade">
      <div class="swiper-wrapper text-center">
        <div class="swiper-slide context-dark" data-slide-bg="inc/images/slide-1-1339x729.jpg">
          <div class="swiper-slide-caption project-modern">
            <ul class="project-modern-info">
              <li class="heading-6 project-modern-info-item project-modern-address" data-caption-animate="fadeInDown" data-caption-delay="200">15 Rue de la Liberté</li>
              <li class="heading-6 project-modern-info-item" data-caption-animate="fadeInDown" data-caption-delay="100">Centre-ville, Tunis</li>
              <li class="heading-6 project-modern-info-item" data-caption-animate="fadeInDown" data-caption-delay="0">980 000 TND</li>
            </ul>
            <div class="project-modern-decor" data-caption-animate="fadeInRight" data-caption-delay="0"></div>
          </div>
        </div>
        <div class="swiper-slide context-dark" data-slide-bg="inc/images/slide-2-1339x729.jpg">
          <div class="swiper-slide-caption project-modern">
            <ul class="project-modern-info">
              <li class="heading-6 project-modern-info-item project-modern-address" data-caption-animate="fadeInDown" data-caption-delay="200">Avenue Habib Bourguiba</li>
              <li class="heading-6 project-modern-info-item" data-caption-animate="fadeInDown" data-caption-delay="100">Sousse</li>
              <li class="heading-6 project-modern-info-item" data-caption-animate="fadeInDown" data-caption-delay="0">790 000 TND</li>
            </ul>
            <div class="project-modern-decor" data-caption-animate="fadeInRight" data-caption-delay="0"></div>
          </div>
        </div>
        <div class="swiper-slide context-dark" data-slide-bg="inc/images/slide-3-1339x729.jpg">
          <div class="swiper-slide-caption project-modern">
            <ul class="project-modern-info">
              <li class="heading-6 project-modern-info-item project-modern-address" data-caption-animate="fadeInDown" data-caption-delay="200">8 Rue de la Kasbah</li>
              <li class="heading-6 project-modern-info-item" data-caption-animate="fadeInDown" data-caption-delay="100">Médina de Tunis</li>
              <li class="heading-6 project-modern-info-item" data-caption-animate="fadeInDown" data-caption-delay="0">870 000 TND</li>
            </ul>
            <div class="project-modern-decor" data-caption-animate="fadeInRight" data-caption-delay="0"></div>
          </div>
        </div>
      </div>
      <div class="project-modern-counter">142+ Maisons</div>
    </div>
  </section>
  </div>
  <section class="section novi-background bg-cover section-xl bg-white text-center decoration-1">
    <div class="container">
      <h3 class="wow fadeInRight" style="visibility: visible; animation-name: fadeInRight;">TROUVEZ DE NOUVELLES IDÉES<br>ET INSPIRATION DANS NOTRE BLOG</h3>
      <h6 class="title-style-1 wow fadeInLeft">DERNIERS ARTICLES DE BLOG</h6>
      <div class="row row-xl row-30 justify-content-center justify-content-xl-between">
        <div class="col-sm-6 col-md-4 col-xl-3 wow fadeInUp" data-wow-delay=".05s">
          <article class="post-classic">
            <div class="heading-3 post-classic-time">
              <time datetime="2019-06-19">June 20, 2023</time>
            </div><a class="post-classic-figure" href="#"><img src="inc/images/post-1-270x182.jpg" alt="" width="270" height="182" /></a>
            <h5 class="post-classic-title"><a href="#">Conseils pour l'achat de votre première maison</a></h5>
            <p class="post-classic-text">conseils pratiques et des informations utiles pour les nouveaux acheteurs
              immobiliers, couvrant des sujets tels que le processus d'achat, les prêts etc ...</p>
          </article>
        </div>
        <div class="col-sm-6 col-md-4 col-xl-3 wow fadeInUp">
          <article class="post-classic">
            <div class="heading-3 post-classic-time">
              <time datetime="2019-05-30">Junary 12, 2023</time>
            </div><a class="post-classic-figure" href="#"><img src="inc/images/post-2-270x182.jpg" alt="" width="270" height="182" /></a>
            <h5 class="post-classic-title"><a href="#">Tendances du marché immobilier</a></h5>
            <p class="post-classic-text">explore les tendances actuelles du marché immobilier en Tunisie et prévoit
              les
              développements potentiels pour l'année à venir.</p>
          </article>
        </div>
        <div class="col-sm-6 col-md-4 col-xl-3 wow fadeInUp" data-wow-delay=".05s">
          <article class="post-classic">
            <div class="heading-3 post-classic-time">
              <time datetime="2019-04-15">Junary 1, 2024</time>
            </div><a class="post-classic-figure" href="#"><img src="inc/images/post-3-270x182.jpg" alt="" width="270" height="182" /></a>
            <h5 class="post-classic-title"><a href="#">Investir dans l'Immobilier : Stratégies et Opportunités</a>
            </h5>
            <p class="post-classic-text"> Découvrez les dernières analyses du marché immobilier, des guides
              d'investissement et des recommandations
              sur les opportunités d'investissement immobilier</p>
          </article>
        </div>
      </div>
    </div>
  </section>
  <section class="section novi-background bg-cover section-xl bg-gray-800 decoration-1" id="about">
    <div class="tabs-custom container" id="tabs-1" data-view-triggerable="true">
      <div class="row row-30 row-md-40 justify-content-lg-between">
        <div class="col-lg-5">
          <h6 class="title-style-1 wow fadeInLeft">Votre nouvelle chance</h6>
          <h1 class="wow fadeInLeft" data-wow-delay=".05s">ce que<br class="d-none d-lg-block">nous <span class="font-weight-light">offrons</span></h1>
          <!-- Tab panes-->
          <div class="tab-content wow fadeInLeft" data-wow-delay=".1s">
            <div class="tab-pane fade show active" id="tabs-1-1">
              <h3 class="title-style-1">Acheter Votre Maison Parfaite</h3>
              <p> Vous avez toujours rêvé de posséder la maison idéale, un endroit où chaque coin reflète votre style
                de vie et vos aspirations.
                Avec notre agence immobilière, réalisez ce rêve en découvrant une sélection minutieuse de propriétés
                soigneusement.</p>
              <p>Acheter la maison de vos rêves n'a jamais été aussi facile et gratifiant. Laissez-nous vous guider à
                travers chaque étape du
                processus pour trouver la maison qui vous ressemble et créer un foyer où
                vous pourrez écrire de nouveaux chapitres de votre vie.</p>
            </div>
            <div class="tab-pane fade" id="tabs-1-2">
              <h3 class="title-style-1">Location d'Appartements et des maison Élégants</h3>
              <p>Découvrez le luxe et le confort avec notre sélection exclusive d'appartements élégants disponibles à
                la location. Que vous recherchiez
                un appartement moderne en centre-ville, une résidence de standing en bord de mer ou un loft chic dans
                un quartier branché. </p>
              <p> Notre agence immobilière est là pour vous aider à trouver la résidence parfaite qui correspond à
                votre style de vie et à vos besoins. Avec des caractéristiques haut de gamme.</p>
            </div>
            <div class="tab-pane fade" id="tabs-1-3">
              <h3 class="title-style-1">Votre Propriété en Vente</h3>
              <p>Vous cherchez à vendre votre propriété? Ne cherchez pas plus loin! Notre agence immobilière est là
                pour vous aider à maximiser la valeur
                de votre bien immobilier et à trouver les acheteurs potentiels.</p>
              <p>Avec notre expertise professionnelle, notre vaste réseau et notre approche personnalisée, nous nous
                engageons à vous accompagner à
                chaque étape du processus de vente, de la tarification initiale à la conclusion de la transaction.</p>
            </div>
            <div class="tab-pane fade" id="tabs-1-4">
              <h3 class="title-style-1">Propriété à la Vente</h3>
              <p>Vous cherchez à vendre votre propriété rapidement et au meilleur prix ? Confiez-nous votre bien
                immobilier et bénéficiez d'une expertise professionnelle
                inégalée. Notre agence immobilière propose une gamme de services complets pour la vente de votre
                maison, appartement ou terrain.</p>
              <p> Nous nous engageons à maximiser la visibilité de votre propriété en utilisant des techniques de
                marketing innovantes, telles que des photos professionnelles,
                des visites virtuelles et une publicité ciblée sur les principaux portails immobiliers.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-7 col-xl-6">
          <div class="inset-xl-left-35">
            <ul class="nav nav-style-1">
              <li class="nav-item wow blurIn" role="presentation"><a class="nav-link active" href="#tabs-1-1" data-toggle="tab">Acheter la maison de vos rêves</a></li>
              <li class="nav-item wow blurIn" role="presentation" data-wow-delay=".05s"><a class="nav-link" href="#tabs-1-2" data-toggle="tab">Louer d'appartements élégants</a></li>
              <li class="nav-item wow blurIn" role="presentation" data-wow-delay=".1s"><a class="nav-link" href="#tabs-1-3" data-toggle="tab">Vendre votre propriété </a></li>
              <li class="nav-item wow blurIn" role="presentation" data-wow-delay=".15s"><a class="nav-link" href="#tabs-1-4" data-toggle="tab">Annoncer votre propriété</a></li>
            </ul>
            <div class="project-creative wow blurIn">
              <div class="project-creative-figure active" data-view-trigger="#tabs-1-1"><img src="inc/images/index-1-531x327.jpg" alt="" width="531" height="327" />
              </div>
              <div class="project-creative-figure" data-view-trigger="#tabs-1-2"><img src="inc/images/index-2-531x327.jpg" alt="" width="531" height="327" />
              </div>
              <div class="project-creative-figure" data-view-trigger="#tabs-1-3"><img src="inc/images/index-3-531x327.jpg" alt="" width="531" height="327" />
              </div>
              <div class="project-creative-figure" data-view-trigger="#tabs-1-4"><img src="inc/images/index-4-531x327.jpg" alt="" width="531" height="327" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="section novi-background bg-cover section-lg bg-gray-100 text-center" id="team">
    <div class="container">
      <h3 class="wow fadeInLeft">Notre team</h3>
      <h6 class="title-style-1 wow fadeInRight">Les gens derrière notre succès</h6>
      <!-- Owl Carousel-->
      <div class="owl-carousel" data-items="1" data-sm-items="2" data-md-items="3" data-xl-items="4" data-margin="5" data-dots="true" data-mouse-drag="false">
        <article class="team-classic wow fadeInUp" data-wow-delay=".1s">
          <div class="team-classic-figure"><img src="inc/images/team-1-290x284.jpg" alt="" width="290" height="284" />
          </div>
          <div class="team-classic-body">
            <h5 class="team-classic-name"><a href="#">Ahmed Ben Salah</a></h5>
          </div>
          <div class="team-classic-footer">

            <div class="team-classic-list-panel">
              <ul class="team-classic-list-social list-inline">
                <li><a class="icon novi-icon mdi mdi-facebook" href="#"></a></li>
                <li><a class="icon novi-icon mdi mdi-instagram" href="#"></a></li>
                <li><a class="icon novi-icon mdi mdi-youtube-play" href="#"></a></li>
              </ul>
              <div class="heading-1 team-classic-placeholder">Ahmed</div>
            </div>
          </div>
        </article>
        <article class="team-classic wow fadeInUp">
          <div class="team-classic-figure"><img src="inc/images/team-2-290x284.jpg" alt="" width="290" height="284" />
          </div>
          <div class="team-classic-body">
            <h5 class="team-classic-name"><a href="#">Mohamed Zouari</a></h5>
          </div>
          <div class="team-classic-footer">

            <div class="team-classic-list-panel">
              <ul class="team-classic-list-social list-inline">
                <li><a class="icon novi-icon mdi mdi-facebook" href="#"></a></li>
                <li><a class="icon novi-icon mdi mdi-instagram" href="#"></a></li>
                <li><a class="icon novi-icon mdi mdi-youtube-play" href="#"></a></li>
              </ul>
              <div class="heading-1 team-classic-placeholder">Mhmd</div>
            </div>
          </div>
        </article>
        <article class="team-classic wow fadeInUp" data-wow-delay=".05s">
          <div class="team-classic-figure"><img src="inc/images/team-3-290x284.jpg" alt="" width="290" height="284" />
          </div>
          <div class="team-classic-body">
            <h5 class="team-classic-name"><a href="#">Amina Ben Ammar</a></h5>
          </div>
          <div class="team-classic-footer">

            <div class="team-classic-list-panel">
              <ul class="team-classic-list-social list-inline">
                <li><a class="icon novi-icon mdi mdi-facebook" href="#"></a></li>
                <li><a class="icon novi-icon mdi mdi-instagram" href="#"></a></li>
                <li><a class="icon novi-icon mdi mdi-youtube-play" href="#"></a></li>
              </ul>
              <div class="heading-1 team-classic-placeholder">Amina</div>
            </div>
          </div>
        </article>
        <article class="team-classic wow fadeInUp" data-wow-delay=".15s">
          <div class="team-classic-figure"><img src="inc/images/team-4-290x284.jpg" alt="" width="290" height="284" />
          </div>
          <div class="team-classic-body">
            <h5 class="team-classic-name"><a href="#">Fatma Khemiri</a></h5>
          </div>
          <div class="team-classic-footer">
            <div class="team-classic-list-panel">
              <ul class="team-classic-list-social list-inline">
                <li><a class="icon novi-icon mdi mdi-facebook" href="#"></a></li>
                <li><a class="icon novi-icon mdi mdi-instagram" href="#"></a></li>
                <li><a class="icon novi-icon mdi mdi-youtube-play" href="#"></a></li>
              </ul>
              <div class="heading-1 team-classic-placeholder">Fatma</div>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>
  <section class="section novi-background bg-cover section-lg section-inset-3 bg-white parallax-scene-js">
    <div class="container">
      <div class="row row-50 justify-content-md-between">
        <div class="col-md-6">
          <h3 class="wow fadeInRight">Agence immobilière<br> en ligne primée</h3>
          <h6 class="title-style-1 wow fadeInRight" data-wow-delay=".05s">We deliver the best solutions</h6>
          <article class="video-classic wow blurIn">
            <div class="video-classic-figure"><img src="inc/images/index-5-533x362.jpg" alt="" width="533" height="362" />
            </div><a class="video-classic-link" data-lightgallery="item" href="https://www.youtube.com/watch?v=1UWpbtUupQQ"><span class="icon mdi mdi-play"></span></a>
          </article>
        </div>
        <div class="col-md-4 col-xl-3 inset-xl-top-70">
          <div class="row row-30 row-md-50 justify-content-center justify-content-md-start">
            <div class="col-6 col-sm-4 col-md-12 col-lg-11 wow fadeInRight">
              <article class="counter-classic">
                <div class="counter-classic-header">
                  <div class="heading-1 counter-classic-number"><span class="counter">3</span></div>
                  <h6 class="counter-classic-title">années</h6>
                </div>
                <div class="counter-classic-text">Nous travaillons dans l'industrie depuis 2021.</div>
              </article>
            </div>
            <div class="col-6 col-sm-4 col-md-12 col-lg-11 wow fadeInRight" data-wow-delay=".05s">
              <article class="counter-classic">
                <div class="counter-classic-header">
                  <div class="heading-1 counter-classic-number"><span class="counter">154</span></div>
                  <h6 class="counter-classic-title">Annonces</h6>
                </div>
                <div class="counter-classic-text">À ce jour, nous avons conçu plus que 1000 annonces.</div>
              </article>
            </div>
            <div class="col-6 col-sm-4 col-md-12 col-lg-11 wow fadeInRight" data-wow-delay=".1s">
              <article class="counter-classic">
                <div class="counter-classic-header">
                  <div class="heading-1 counter-classic-number"><span class="counter">2</span></div>
                  <h6 class="counter-classic-title">Awards</h6>
                </div>
                <div class="counter-classic-text">Spectrum a été récompensé à plusieurs reprises pour sa créativité.
                </div>
              </article>
            </div>
            <div class="col-xl-12 wow fadeInUp"><a class="button button-jerry button-primary" href="#">Contact Us<span class="button-jerry-line"></span><span class="button-jerry-line"></span><span class="button-jerry-line"></span><span class="button-jerry-line"></span></a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="layer-wrap layer-2">
      <div class="layer" data-depth="0.4"><img src="inc/images/index-8-853x574.png" alt="" width="853" height="574" />
      </div>
    </div>
  </section>
  <section class="section novi-background bg-cover section-lg section-inset-2 bg-gray-100" id="portfolio">
    <div class="container">
      <div class="caption-classic">
        <div class="caption-classic-group">
          <h1 class="caption-classic-title wow fadeInLeft">N.Of<span class="font-weight-light">fres</span></h1>
          <p class="caption-classic-text wow fadeInRight">Ci-dessous, vous pouvez jeter un œil à nos offres phares et
            récents qui ont été de nombreuses
            fois récompensés pour notre unique annonces.</p>
        </div>
        <div class="caption-classic-decor wow blurIn"></div>
      </div>
      <!-- Owl Carousel-->
      <div class="owl-carousel owl-style-1" data-autoplay="false" data-items="1" data-margin="30" data-xl-margin="90" data-nav="true" data-dots="true" data-mouse-drag="false" data-smart-speed="600">
        <article class="project-mary">
          <div class="project-mary-figure"><img src="inc/images/1.jpg" alt="" width="775" height="524" />
            <div class="project-mary-link-wrap"><a class="project-mary-link mdi mdi-magnify" data-lightgallery="item" href="inc/images/project-1-1200x800-original.jpg"><img src="inc/images/1.jpg" alt="" width="775" height="524" /></a></div>
          </div>
          <div class="project-mary-content">
            <ul class="project-mary-panel">
              <li class="project-mary-panel-item">
                <time class="project-mary-time" datetime="2019-03-15">Février 5, 2023</time>
              </li>
              <li class="project-mary-panel-item">
                <div class="project-mary-tag">Maison a vendre</div>
              </li>
            </ul>
            <h3 class="project-mary-title"><a href="#">22 Rue des Jasmins, La Marsa, Tunis</a></h3>
            <p class="project-mary-text">Cette charmante villa récemment rénovée offre une vue imprenable sur la mer
              Méditerranée, avec un jardin
              spacieux et des espaces de vie lumineux, idéale pour une escapade en bord de mer.</p>
          </div>
        </article>
        <article class="project-mary">
          <div class="project-mary-figure"><img src="inc/images/2.jpg" alt="" width="775" height="524" />
            <div class="project-mary-link-wrap"><a class="project-mary-link mdi mdi-magnify" data-lightgallery="item" href="inc/images/project-2-1200x800-original.jpg"><img src="inc/images/2.jpg" alt="" width="775" height="524" /></a></div>
          </div>
          <div class="project-mary-content">
            <ul class="project-mary-panel">
              <li class="project-mary-panel-item">
                <time class="project-mary-time" datetime="2019-06-19">Avril 18, 2023</time>
              </li>
              <li class="project-mary-panel-item">
                <div class="project-mary-tag">Maison a vendre</div>
              </li>
            </ul>
            <h3 class="project-mary-title"><a href="#">10 Avenue Habib Bourguiba, Tunis</a></h3>
            <p class="project-mary-text">Situé en plein cœur de la capitale, cet appartement moderne et élégant offre
              un accès facile aux commerces,
              aux restaurants et aux sites culturels, offrant un mode de vie urbain dynamique.</p>
          </div>
        </article>
        <article class="project-mary">
          <div class="project-mary-figure"><img src="inc/images/3.jpg" alt="" width="775" height="524" />
            <div class="project-mary-link-wrap"><a class="project-mary-link mdi mdi-magnify" data-lightgallery="item" href="inc/images/project-3-1200x800-original.jpg"><img src="inc/images/3.jpg" alt="" width="775" height="524" /></a></div>
          </div>
          <div class="project-mary-content">
            <ul class="project-mary-panel">
              <li class="project-mary-panel-item">
                <time class="project-mary-time" datetime="2019-01-10">Juin 30, 2023</time>
              </li>
              <li class="project-mary-panel-item">
                <div class="project-mary-tag">Maison a louer</div>
              </li>
            </ul>
            <h3 class="project-mary-title"><a href="#">5 Rue des Oliviers, Sidi Bou Saïd, Tunis</a></h3>
            <p class="project-mary-text">Cette maison traditionnelle aux accents méditerranéens se trouve dans le
              charmant village de Sidi Bou Saïd, offrant une atmosphère paisible, des vues pittoresques et un
              accès rapide aux boutiques artisanales et aux cafés pittoresques.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section class="section novi-background bg-cover section-xl section-inset-2 bg-gray-800 bg-image" style="background-image: url(inc/images/bg-image-1.jpg)">
    <div class="container">
      <!-- Owl Carousel-->
      <div class="owl-carousel owl-style-2" data-loop="true" data-autoplay="true" data-items="1" data-margin="30" data-dots="true" data-mouse-drag="false" data-animation-in="fadeIn" data-animation-out="fadeOut">
        <article class="quote-classic">
          <div class="quote-classic-text">
            <div class="q">Je tiens à exprimer ma gratitude envers l'agence immobilière pour son professionnalisme et
              son dévouement. Grâce à leur expertise,
              j'ai trouvé la maison parfaite pour ma famille.</div>
          </div>
          <div class="unit unit-spacing-md align-items-center text-left d-inline-flex">
            <div class="unit-left">
              <div class="quote-classic-figure"><img src="inc/images/user-1-80x80.jpg" alt="" width="80" height="80" />
              </div>
            </div>
            <div class="unit-body">
              <div class="quote-classic-author"> Nour Ben Salah</div>
            </div>
          </div>
          <div class="quote-classic-decor-wrap">
            <div class="quote-classic-decor"></div>
            <div class="quote-classic-decor"></div>
          </div>
        </article>
        <article class="quote-classic">
          <div class="quote-classic-text">
            <div class="q">Je voudrais exprimer ma sincère reconnaissance à l'agence immobilière pour leur excellent
              service. Leur équipe
              a fait preuve d'une grande patience et a pris le temps de comprendre mes exigences spécifiques. </div>
          </div>
          <div class="unit unit-spacing-md align-items-center text-left d-inline-flex">
            <div class="unit-left">
              <div class="quote-classic-figure"><img src="inc/images/user-2-80x80.jpg" alt="" width="80" height="80" />
              </div>
            </div>
            <div class="unit-body">
              <div class="quote-classic-author">Amira Khadraoui</div>
            </div>
          </div>
          <div class="quote-classic-decor-wrap">
            <div class="quote-classic-decor"></div>
            <div class="quote-classic-decor"></div>
          </div>
        </article>
        <article class="quote-classic">
          <div class="quote-classic-text">
            <div class="q">Je tiens à remercier chaleureusement l'agence immobilière pour leur assistance
              exceptionnelle. Leur approche personnalisée
              et leur connaissance approfondie du marché m'ont permis de trouver rapidement une propriété qui répond à
              mes critères.</div>
          </div>
          <div class="unit unit-spacing-md align-items-center text-left d-inline-flex">
            <div class="unit-left">
              <div class="quote-classic-figure"><img src="inc/images/user-3-80x80.jpg" alt="" width="80" height="80" />
              </div>
            </div>
            <div class="unit-body">
              <div class="quote-classic-author">Mehdi Zouari</div>
            </div>
          </div>
          <div class="quote-classic-decor-wrap">
            <div class="quote-classic-decor"></div>
            <div class="quote-classic-decor"></div>
          </div>
        </article>
      </div>
    </div>
  </section>
  <section class="section novi-background bg-cover bg-white section-inset-1 parallax-scene-js" id="contacts">
    <div class="container">
      <div class="row justify-content-center">

        <div class="col-md-8 col-lg-6">
          <div class="inset-xl-left-35 section-sm">
            <h3 class="wow fadeInRight">ENTRER EN CONTACT AVEC
              <br>NOTRE ÉQUIPE
            </h3>
            <h6 class="title-style-1 wow fadeInRight" data-wow-delay=".05s">TRAVAILLONS ENSEMBLE!</h6>
            <div class="form-style-1 context-dark wow blurIn">
              <!-- RD Mailform-->
              <form class="rd-mailform text-left" data-form-output="form-output-global" data-form-type="contact" method="post" action="bat/rd-mailform.php">
                <div class="form-wrap">
                  <label class="form-label" for="contact-name-2">Name</label>
                  <input class="form-input" id="contact-name-2" type="text" name="name" data-constraints="@Required">
                </div>
                <div class="form-wrap">
                  <label class="form-label" for="contact-email-2">Email</label>
                  <input class="form-input" id="contact-email-2" type="email" name="email" data-constraints="@Required @Email">
                </div>
                <div class="form-wrap">
                  <label class="form-label" for="contact-phone-2">Phone</label>
                  <input class="form-input" id="contact-phone-2" type="text" name="phone" data-constraints="@Required @PhoneNumber">
                </div>
                <div class="form-button">
                  <button class="button button-jerry button-primary" type="submit">Submit<span class="button-jerry-line"></span><span class="button-jerry-line"></span><span class="button-jerry-line"></span><span class="button-jerry-line"></span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="layer-wrap layer-3">
      <div class="layer" data-depth="0.4"><img src="inc/images/index-9-1047x531.png" alt="" width="1047" height="531" />
      </div>
    </div>
  </section>

  <div class="snackbars" id="form-output-global"></div>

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

  <?php
  require_once("inc/bas.inc.php"); ?>