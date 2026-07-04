<?php require_once("../inc/init.inc.php"); ?>


<?php
//--------------------------------- Traitement PHP ---------------------------------//
require_once("../inc/init.inc.php");

$properties = array();


try {
    // Requête SQL pour récupérer toutes les propriétés immobilières
    $stmt = $pdo->query("SELECT * FROM annonce_immobiliere ORDER BY id_annonce ASC LIMIT 6");

    // Récupération des résultats
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $properties[] = $row;
    }
} catch (PDOException $e) {
    die('Erreur lors de la récupération des propriétés immobilières : ' . $e->getMessage());
}


//--------------------------------- AFFICHAGE HTML ---------------------------------//
?>

<?php require_once("bar.html"); ?>
<!-- Right Sidebar -->
<aside id="rightsidebar" class="right-sidebar">
    <ul class="nav nav-tabs tab-nav-right" role="tablist">
        <li class="nav-item"><a class="nav-link active" href="#skins" data-toggle="tab">Skins</a></li>
        <li class="nav-item"><a class="nav-link" href="#chat" data-toggle="tab">Chat</a></li>
        <li class="nav-item"><a class="nav-link" href="#settings" data-toggle="tab">Setting</a></li>
    </ul>
    <div class="tab-content">
        <div role="tabpanel" class="tab-pane active" id="skins">
            <ul class="demo-choose-skin">
                <li data-theme="red">
                    <div class="red"></div>
                    <span>Red</span>
                </li>
                <li data-theme="purple">
                    <div class="purple"></div>
                    <span>Purple</span>
                </li>
                <li data-theme="blue" class="active">
                    <div class="blue"></div>
                    <span>Blue</span>
                </li>
                <li data-theme="cyan">
                    <div class="cyan"></div>
                    <span>Cyan</span>
                </li>
                <li data-theme="green">
                    <div class="green"></div>
                    <span>Green</span>
                </li>
                <li data-theme="deep-orange">
                    <div class="deep-orange"></div>
                    <span>Deep Orange</span>
                </li>
                <li data-theme="blue-grey">
                    <div class="blue-grey"></div>
                    <span>Blue Grey</span>
                </li>
                <li data-theme="black">
                    <div class="black"></div>
                    <span>Black</span>
                </li>
                <li data-theme="blush">
                    <div class="blush"></div>
                    <span>Blush</span>
                </li>
            </ul>
        </div>
        <div role="tabpanel" class="tab-pane" id="chat">
            <div class="demo-settings">
                <div class="search">
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control" placeholder="Search..." required autofocus>
                        </div>
                    </div>
                </div>
                <h6>Recent</h6>
                <ul>
                    <li class="online">
                        <div class="media"> <a class="float-left" role="button" tabindex="0"> <img class="media-object " src="assets/images/random-avatar4.jpg" alt=""> </a>
                            <div class="media-body"> <span class="name">Claire Sassu</span> <span class="message">Can you share the...</span> <span class="badge badge-outline status"></span> </div>
                        </div>
                    </li>
                    <li class="online">
                        <div class="media"> <a class="float-left" role="button" tabindex="0"> <img class="media-object " src="assets/images/random-avatar5.jpg" alt=""> </a>
                            <div class="media-body">
                                <div class="media-body"> <span class="name">Maggie jackson</span> <span class="message">Can you share the...</span> <span class="badge badge-outline status"></span> </div>
                            </div>
                        </div>
                    </li>
                    <li class="online">
                        <div class="media"> <a class="float-left" role="button" tabindex="0"> <img class="media-object " src="assets/images/random-avatar3.jpg" alt=""> </a>
                            <div class="media-body">
                                <div class="media-body"> <span class="name">Joel King</span> <span class="message">Ready for the meeti...</span> <span class="badge badge-outline status"></span> </div>
                            </div>
                        </div>
                    </li>
                </ul>
                <h6>Contacts</h6>
                <ul>
                    <li class="offline">
                        <div class="media"> <a class="float-left" role="button" tabindex="0"> <img class="media-object " src="assets/images/random-avatar4.jpg" alt=""> </a>
                            <div class="media-body">
                                <div class="media-body"> <span class="name">Joel King</span> <span class="badge badge-outline status"></span> </div>
                            </div>
                        </div>
                    </li>
                    <li class="online">
                        <div class="media"> <a class="float-left" role="button" tabindex="0"> <img class="media-object " src="assets/images/random-avatar5.jpg" alt=""> </a>
                            <div class="media-body">
                                <div class="media-body"> <span class="name">Joel King</span> <span class="badge badge-outline status"></span> </div>
                            </div>
                        </div>
                    </li>
                    <li class="offline">
                        <div class="media"> <a class="float-left " role="button" tabindex="0"> <img class="media-object " src="assets/images/random-avatar6.jpg" alt=""> </a>
                            <div class="media-body">
                                <div class="media-body"> <span class="name">Joel King</span> <span class="badge badge-outline status"></span> </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <div role="tabpanel" class="tab-pane" id="settings">
            <div class="demo-settings">
                <p>GENERAL SETTINGS</p>
                <ul class="setting-list">
                    <li> <span>Report Panel Usage</span>
                        <div class="switch">
                            <label>
                                <input type="checkbox" checked>
                                <span class="lever"></span></label>
                        </div>
                    </li>
                    <li> <span>Email Redirect</span>
                        <div class="switch">
                            <label>
                                <input type="checkbox">
                                <span class="lever"></span></label>
                        </div>
                    </li>
                </ul>
                <p>SYSTEM SETTINGS</p>
                <ul class="setting-list">
                    <li> <span>Notifications</span>
                        <div class="switch">
                            <label>
                                <input type="checkbox" checked>
                                <span class="lever"></span></label>
                        </div>
                    </li>
                    <li> <span>Auto Updates</span>
                        <div class="switch">
                            <label>
                                <input type="checkbox" checked>
                                <span class="lever"></span></label>
                        </div>
                    </li>
                </ul>
                <p>ACCOUNT SETTINGS</p>
                <ul class="setting-list">
                    <li> <span>Offline</span>
                        <div class="switch">
                            <label>
                                <input type="checkbox">
                                <span class="lever"></span></label>
                        </div>
                    </li>
                    <li> <span>Location Permission</span>
                        <div class="switch">
                            <label>
                                <input type="checkbox" checked>
                                <span class="lever"></span></label>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</aside>
<!-- #END# Right Sidebar -->
</section>
<!--Side menu and right menu -->

<!-- main content -->
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>Property List</h2>
            <small class="text-muted">Welcome to Swift application</small>
        </div>
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="card">
                    <div class="header">
                        <h2>Search</h2>
                    </div>
                    <div class="body">
                        <div class="row clearfix">
                            <div class="col-md-2 col-sm-4">
                                <div class="form-group drop-custum">
                                    <select class="form-control show-tick">
                                        <option value="">-- Select --</option>
                                        <option value="10">Any Status</option>
                                        <option value="20">For Sale</option>
                                        <option value="20">For Rent</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <div class="form-group drop-custum">
                                    <select class="form-control show-tick">
                                        <option value="10">Any Type</option>
                                        <option value="10">Apartments</option>
                                        <option value="20">Houses</option>
                                        <option value="20">Commercial</option>
                                        <option value="20">Garages</option>
                                        <option value="20">Lots</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <div class="form-group drop-custum">
                                    <select class="form-control show-tick">
                                        <option value="">-- All States --</option>
                                        <option value="10">Alaska</option>
                                        <option value="20">California</option>
                                        <option value="20">Colorado</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <div class="form-group drop-custum">
                                    <select class="form-control show-tick">
                                        <option value="">-- All States --</option>
                                        <option value="10">Alaska</option>
                                        <option value="20">California</option>
                                        <option value="20">Colorado</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <div class="form-group drop-custum">
                                    <select class="form-control show-tick">
                                        <option value="">-- All Cities --</option>
                                        <option value="10">New York</option>
                                        <option value="20">Los Angeles</option>
                                        <option value="20">Chicago</option>
                                        <option value="20">Houston</option>
                                        <option value="20">Phoenix</option>
                                        <option value="20">San Antonio</option>
                                        <option value="20">Queens</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <div class="form-group drop-custum">
                                    <select class="form-control show-tick">
                                        <option value="">-- Beds --</option>
                                        <option value="20">1</option>
                                        <option value="20">2</option>
                                        <option value="20">3</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <div class="form-group drop-custum">
                                    <select class="form-control show-tick">
                                        <option value="">-- Baths --</option>
                                        <option value="20">1</option>
                                        <option value="20">2</option>
                                        <option value="20">3</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" placeholder="Area Range">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" placeholder="Price Range">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <button type="button" class="btn btn-raised g-bg-blue btn-default waves-effect">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php $properties_chunks = array_chunk($properties, 3); ?>
            <?php foreach ($properties_chunks as $chunk) : ?>
                <div class="d-flex justify-content-center">
                    <?php foreach ($chunk as $property) : ?>
                        <div class="col-lg-4 col-md-4 col-sm-12">

                            <div class="card property">
                                <div class="property-card m-b-15">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="property-image" style="background: url('../membre/<?php echo $property['photo']; ?>') center center / cover no-repeat;"> <span class="property-label label label-danger"><?php echo $property['statut']; ?></span> </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="body">
                                                <div class="property-content">
                                                    <div class="listingInfo">
                                                        <div class="">
                                                            <h4 class="text-success m-t-0"><?php echo number_format($property['prix_min']); ?> - <?php echo number_format($property['prix_max']); ?></h4>
                                                            <h4 class="m-t-0"><a href="javascript:void(0);" class="col-blue-grey"><?php echo $property['titre']; ?></a></h4>
                                                        </div>
                                                        <div class="detail">
                                                            <p class="text-muted"><i class="zmdi zmdi-pin m-r-5"></i><?php echo $property['localisation']; ?></p>
                                                            <p class="text-muted m-b-0"><?php echo $property['description']; ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="property-action m-t-15"> <a href="javascript:void(0);" title="Square Feet"><i class="zmdi zmdi-view-dashboard"></i><span><?php echo number_format($property['surface']); ?></span></a> <a href="javascript:void(0);" title="Bedroom"><i class="zmdi zmdi-hotel"></i><span><?php echo $property['nombre_chambres']; ?></span></a> <a href="javascript:void(0);" title="Parking space"><i class="zmdi zmdi-car-taxi"></i><span>2</span></a> <a href="javascript:void(0);" title="Garages"><i class="zmdi zmdi-home"></i><span> 24H</span></a> </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            <?php endforeach; ?>


        </div>
    </div>
</section>
<div class="color-bg"></div>
<!-- Jquery Core Js -->
<script src="assets/bundles/libscripts.bundle.js"></script> <!-- Lib Scripts Plugin Js -->
<script src="assets/bundles/vendorscripts.bundle.js"></script> <!-- Lib Scripts Plugin Js -->

<script src="assets/bundles/mainscripts.bundle.js"></script><!-- Custom Js -->
<script src="assets/js/morphing.js"></script>
<script src="assets/js/pages/index.js"></script>
</body>

<!-- Mirrored from www.thememakker.com/templates/swift/estate/property-list3.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 20 Apr 2024 11:07:36 GMT -->

</html>