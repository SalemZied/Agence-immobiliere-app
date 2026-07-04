<?php require_once("../inc/init.inc.php");
//-------------------------------------Traitement PHP------------------------------//
$sql = "SELECT COUNT(*) as total FROM tblcontactdata";
$query = $pdo->prepare($sql);
$query->execute();
$result = $query->fetch(PDO::FETCH_ASSOC);
$totalEmails = $result['total'];

if (isset($_POST['delete'])) {
    // Récupérer les éléments à supprimer
    if (isset($_POST['selected_ids'])) {
        $idsToDelete = $_POST['selected_ids'];

        // Convertir le tableau des IDs en chaîne pour utiliser dans la requête SQL
        $idsString = implode(',', array_map('intval', $idsToDelete));

        // Requête pour supprimer les éléments sélectionnés
        $sql = "DELETE FROM tblcontactdata WHERE id IN ($idsString)";
        $query = $pdo->prepare($sql);
        $query->execute();

        echo "<script>alert('Éléments supprimés avec succès');</script>";
    } else {
        echo "<script>alert('Aucun élément sélectionné pour suppression');</script>";
    }
}

//-----------------------------------------Affichage HTML-------------------------------//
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
        <div class="row clearfix">
            <div class="col-md-12 col-sm-12 p-0">
                <aside id="sidebar" class="nano">
                    <div class="nano-content">
                        <div class="logo-container"><span class="logo zmdi zmdi-email"></span>Mail</div>
                        <a class="compose-button">Compose</a>
                        <menu class="menu-segment">
                            <ul>
                                <li class="active"><a href="javascript:void(0);">Inbox<span> (<?php echo $totalEmails; ?>)</span></a></li>
                                <li><a href="javascript:void(0);">Important</a></li>
                                <li><a href="javascript:void(0);">Sent</a></li>
                                <li><a href="javascript:void(0);">Drafts</a></li>
                                <li><a href="javascript:void(0);">Trash</a></li>
                            </ul>
                        </menu>
                    </div>
                </aside>

                <main id="inbox">
                    <div class="overlay"></div>
                    <header class="header">
                        <div class="search-box">
                            <input placeholder="Search...">
                            <span class="icon zmdi zmdi-search"></span>
                        </div>
                        <h1 class="page-title"><a class="sidebar-toggle-btn trigger-toggle-sidebar"><span class="line"></span><span class="line"></span><span class="line"></span><span class="line line-angle1"></span><span class="line line-angle2"></span></a>Inbox</h1>
                    </header>
                    <form method="post">
                        <div class="action-bar">
                            <ul>
                                <li><a class="btn btn-raised btn-sm"><i class="zmdi zmdi-chevron-down"></i></a></li>
                                <li><a class="btn btn-raised btn-sm" onclick="window.location.reload()"><i class="zmdi zmdi-refresh"></i></a></li>
                                <li><a class="btn btn-raised btn-sm"><i class="zmdi zmdi-forward"></i></a></li>
                                <li><button type="submit" name="delete" class="btn btn-raised btn-sm"><i class="zmdi zmdi-delete"></i></button></li>
                                <li><a class="btn btn-raised btn-sm"><i class="zmdi zmdi-flag"></i></a></li>
                            </ul>
                        </div>
                        <div id="main-nano-wrapper" class="nano">
                            <div class="nano-content">
                                <?php
                                $sql = "SELECT * from tblcontactdata";
                                $query = $pdo->prepare($sql);
                                $query->execute();
                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                $cnt = 1;
                                if ($query->rowCount() > 0) :
                                    foreach ($results as $result) :
                                ?>
                                        <ul class="message-list">

                                            <li class="unread">
                                                <div class="col col-1"> <span class="dot"></span>
                                                    <div class="checkbox-wrapper">
                                                        <input type="checkbox" name="selected_ids[]" value="<?php echo htmlentities($result->id); ?>" id="chk<?php echo $cnt; ?>">
                                                        <label for="chk<?php echo $cnt; ?>" class="toggle"></label>
                                                        <i class="zmdi zmdi-star-outline"></i>
                                                    </div>
                                                    <p class="title"><?php echo htmlentities($result->FullName); ?></p>
                                                </div>
                                                <div class="col col-2">
                                                    <div class="subject"><?php echo htmlentities($result->Message); ?><span class="teaser"><?php echo htmlentities($result->Message); ?></span></div>
                                                    <div class="date"><?php echo htmlentities($result->PostingDate); ?></div>
                                                </div>
                                            </li>
                                        </ul>
                                    <?php
                                        $cnt++;
                                    endforeach;
                                else : ?>

                                <?php
                                endif;
                                ?>
                                <a href="javascript:void(0);" class="load-more-link">Show more messages</a>
                            </div>
                        </div>
                </main>
                <div id="message">
                    <div class="header">
                        <h1 class="page-title">Process<span class="grey">(6)</span></h1>
                        <p>From <a href="javascript:void(0);">You</a> to <a href="javascript:void(0);">Scott Waite</a>, started on <a href="javascript:void(0);">March 2, 2014</a> at 2:14 pm est.</p>
                    </div>
                    <div id="message-nano-wrapper" class="nano">
                        <div class="nano-content">
                            <ul class="message-container">
                                

                                <li class="received">
                                    <div class="details">
                                        <div class="left">Scott
                                            <div class="arrow orange"></div>
                                            You
                                        </div>
                                        <div class="right"><?php echo htmlentities($result->PostingDate); ?></div>
                                    </div>
                                    <div class="message">
                                        <p><?php echo htmlentities($result->Message); ?></p>
                                        
                                    </div>
                                    
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- main content -->

<div class="color-bg"></div>
<!-- Jquery Core Js -->
<script src="assets/bundles/libscripts.bundle.js"></script> <!-- Lib Scripts Plugin Js -->
<script src="assets/bundles/vendorscripts.bundle.js"></script> <!-- Lib Scripts Plugin Js -->

<script src="assets/bundles/mainscripts.bundle.js"></script><!-- Custom Js -->
<script src="assets/js/morphing.js"></script>
<script src="assets/js/pages/inbox/inbox.js"></script>
<script src="assets/js/pages/index.js"></script>
</body>

<!-- Mirrored from www.thememakker.com/templates/swift/estate/mail-inbox.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 20 Apr 2024 11:07:29 GMT -->

</html>