<?php require_once("../inc/init.inc.php"); ?>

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
                        <span>Red</span> </li>
                    <li data-theme="purple">
                        <div class="purple"></div>
                        <span>Purple</span> </li>
                    <li data-theme="blue" class="active">
                        <div class="blue"></div>
                        <span>Blue</span> </li>
                    <li data-theme="cyan">
                        <div class="cyan"></div>
                        <span>Cyan</span> </li>
                    <li data-theme="green">
                        <div class="green"></div>
                        <span>Green</span> </li>
                    <li data-theme="deep-orange">
                        <div class="deep-orange"></div>
                        <span>Deep Orange</span> </li>
                    <li data-theme="blue-grey">
                        <div class="blue-grey"></div>
                        <span>Blue Grey</span> </li>
                    <li data-theme="black">
                        <div class="black"></div>
                        <span>Black</span> </li>
                    <li data-theme="blush">
                        <div class="blush"></div>
                        <span>Blush</span> </li>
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
                            <div class="media"> <a class="pull-left" role="button" tabindex="0"> <img class="media-object " src="assets/images/random-avatar4.jpg" alt=""> </a>
                                <div class="media-body"> <span class="name">Claire Sassu</span> <span class="message">Can you share the...</span> <span class="badge badge-outline status"></span> </div>
                            </div>
                        </li>
                        <li class="online">
                            <div class="media"> <a class="pull-left" role="button" tabindex="0"> <img class="media-object " src="assets/images/random-avatar5.jpg" alt=""> </a>
                                <div class="media-body">
                                    <div class="media-body"> <span class="name">Maggie jackson</span> <span class="message">Can you share the...</span> <span class="badge badge-outline status"></span> </div>
                                </div>
                            </div>
                        </li>
                        <li class="online">
                            <div class="media"> <a class="pull-left" role="button" tabindex="0"> <img class="media-object " src="assets/images/random-avatar3.jpg" alt=""> </a>
                                <div class="media-body">
                                    <div class="media-body"> <span class="name">Joel King</span> <span class="message">Ready for the meeti...</span> <span class="badge badge-outline status"></span> </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                    <h6>Contacts</h6>
                    <ul>
                        <li class="offline">
                            <div class="media"> <a class="pull-left" role="button" tabindex="0"> <img class="media-object " src="assets/images/random-avatar4.jpg" alt=""> </a>
                                <div class="media-body">
                                    <div class="media-body"> <span class="name">Joel King</span> <span class="badge badge-outline status"></span> </div>
                                </div>
                            </div>
                        </li>
                        <li class="online">
                            <div class="media"> <a class="pull-left" role="button" tabindex="0"> <img class="media-object " src="assets/images/random-avatar5.jpg" alt=""> </a>
                                <div class="media-body">
                                    <div class="media-body"> <span class="name">Joel King</span> <span class="badge badge-outline status"></span> </div>
                                </div>
                            </div>
                        </li>
                        <li class="offline">
                            <div class="media"> <a class="pull-left " role="button" tabindex="0"> <img class="media-object " src="assets/images/random-avatar6.jpg" alt=""> </a>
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
            <h2>All Agent</h2>
            <small class="text-muted">Welcome to Swift application</small>
        </div>
        <div class="row clearfix">
            <div class="col-md-9 col-sm-6 col-xs-12">
                <div class="form-group m-t-0">
                    <div class="form-line">
                        <input type="text" class="form-control" placeholder="Search...">
                    </div>
                </div>                
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
                <button class="btn btn-raised btn-sm m-t-0" type="submit">Search</button>
                <a href="add-agent.html" class="btn btn-raised btn-sm g-bg-blue m-t-0" type="submit">Add Agent</a>
            </div>
        </div>        
        <div class="row clearfix">
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="card agent">
                    <div class="agent-avatar">
                        <a href="agent-profile.html">
                            <img src="assets/images/agent/random-avatar3.jpg" class="img-fluid" alt="">
                        </a>
                    </div>
                    <div class="agent-content">
                        <div class="agent-name">
                            <h4><a href="agent-profile.html">Tom Wilson</a></h4>
                            <span>Agent In New York</span>
                        </div>
                        <ul class="agent-contact-details">
                            <li><i class="zmdi zmdi-phone"></i><span>(123) 123-456</span></li>
                            <li><i class="zmdi zmdi-email"></i>info@example.com</li>
                        </ul>
                        <ul class="social-icons">
                            <li><a class="facebook" href="javascript:void(0);"><i class="zmdi zmdi-facebook"></i></a></li>
                            <li><a class="twitter" href="javascript:void(0);"><i class="zmdi zmdi-twitter"></i></a></li>
                            <li><a class="gplus" href="javascript:void(0);"><i class="zmdi zmdi-google-plus"></i></a></li>
                            <li><a class="linkedin" href="javascript:void(0);"><i class="zmdi zmdi-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="card agent">
                    <div class="agent-avatar">
                        <a href="agent-profile.html">
                            <img src="assets/images/agent/random-avatar2.jpg" class="img-fluid" alt="">
                        </a>
                    </div>
                    <div class="agent-content">
                        <div class="agent-name">
                            <h4><a href="agent-profile.html">Tom Wilson</a></h4>
                            <span>Agent In New York</span>
                        </div>
                        <ul class="agent-contact-details">
                            <li><i class="zmdi zmdi-phone"></i><span>(123) 123-456</span></li>
                            <li><i class="zmdi zmdi-email"></i>info@example.com</li>
                        </ul>
                        <ul class="social-icons">
                            <li><a class="facebook" href="javascript:void(0);"><i class="zmdi zmdi-facebook"></i></a></li>
                            <li><a class="twitter" href="javascript:void(0);"><i class="zmdi zmdi-twitter"></i></a></li>
                            <li><a class="gplus" href="javascript:void(0);"><i class="zmdi zmdi-google-plus"></i></a></li>
                            <li><a class="linkedin" href="javascript:void(0);"><i class="zmdi zmdi-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="card agent">
                    <div class="agent-avatar">
                        <a href="agent-profile.html">
                            <img src="assets/images/agent/random-avatar1.jpg" class="img-fluid" alt="">
                        </a>
                    </div>
                    <div class="agent-content">
                        <div class="agent-name">
                            <h4><a href="agent-profile.html">Tom Wilson</a></h4>
                            <span>Agent In New York</span>
                        </div>
                        <ul class="agent-contact-details">
                            <li><i class="zmdi zmdi-phone"></i><span>(123) 123-456</span></li>
                            <li><i class="zmdi zmdi-email"></i>info@example.com</li>
                        </ul>
                        <ul class="social-icons">
                            <li><a class="facebook" href="javascript:void(0);"><i class="zmdi zmdi-facebook"></i></a></li>
                            <li><a class="twitter" href="javascript:void(0);"><i class="zmdi zmdi-twitter"></i></a></li>
                            <li><a class="gplus" href="javascript:void(0);"><i class="zmdi zmdi-google-plus"></i></a></li>
                            <li><a class="linkedin" href="javascript:void(0);"><i class="zmdi zmdi-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="card agent">
                    <div class="agent-avatar">
                        <a href="agent-profile.html">
                            <img src="assets/images/agent/random-avatar4.jpg" class="img-fluid" alt="">
                        </a>
                    </div>
                    <div class="agent-content">
                        <div class="agent-name">
                            <h4><a href="agent-profile.html">Tom Wilson</a></h4>
                            <span>Agent In UK</span>
                        </div>
                        <ul class="agent-contact-details">
                            <li><i class="zmdi zmdi-phone"></i><span>(123) 123-456</span></li>
                            <li><i class="zmdi zmdi-email"></i>info@example.com</li>
                        </ul>
                        <ul class="social-icons">
                            <li><a class="facebook" href="javascript:void(0);"><i class="zmdi zmdi-facebook"></i></a></li>
                            <li><a class="twitter" href="javascript:void(0);"><i class="zmdi zmdi-twitter"></i></a></li>
                            <li><a class="gplus" href="javascript:void(0);"><i class="zmdi zmdi-google-plus"></i></a></li>
                            <li><a class="linkedin" href="javascript:void(0);"><i class="zmdi zmdi-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row clearfix">
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="card agent">
                    <div class="agent-avatar">
                        <a href="agent-profile.html">
                            <img src="assets/images/agent/random-avatar1.jpg" class="img-fluid" alt="">
                        </a>
                    </div>
                    <div class="agent-content">
                        <div class="agent-name">
                            <h4><a href="agent-profile.html">Tom Smith</a></h4>
                            <span>Agent In Canada</span>
                        </div>
                        <ul class="agent-contact-details">
                            <li><i class="zmdi zmdi-phone"></i><span>(123) 123-456</span></li>
                            <li><i class="zmdi zmdi-email"></i>info@example.com</li>
                        </ul>
                        <ul class="social-icons">
                            <li><a class="facebook" href="javascript:void(0);"><i class="zmdi zmdi-facebook"></i></a></li>
                            <li><a class="twitter" href="javascript:void(0);"><i class="zmdi zmdi-twitter"></i></a></li>
                            <li><a class="gplus" href="javascript:void(0);"><i class="zmdi zmdi-google-plus"></i></a></li>
                            <li><a class="linkedin" href="javascript:void(0);"><i class="zmdi zmdi-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="card agent">
                    <div class="agent-avatar">
                        <a href="agent-profile.html">
                            <img src="assets/images/agent/random-avatar4.jpg" class="img-fluid" alt="">
                        </a>
                    </div>
                    <div class="agent-content">
                        <div class="agent-name">
                            <h4><a href="agent-profile.html">John Wilson</a></h4>
                            <span>Agent In New York</span>
                        </div>
                        <ul class="agent-contact-details">
                            <li><i class="zmdi zmdi-phone"></i><span>(123) 123-456</span></li>
                            <li><i class="zmdi zmdi-email"></i>info@example.com</li>
                        </ul>
                        <ul class="social-icons">
                            <li><a class="facebook" href="javascript:void(0);"><i class="zmdi zmdi-facebook"></i></a></li>
                            <li><a class="twitter" href="javascript:void(0);"><i class="zmdi zmdi-twitter"></i></a></li>
                            <li><a class="gplus" href="javascript:void(0);"><i class="zmdi zmdi-google-plus"></i></a></li>
                            <li><a class="linkedin" href="javascript:void(0);"><i class="zmdi zmdi-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="card agent">
                    <div class="agent-avatar">
                        <a href="agent-profile.html">
                            <img src="assets/images/agent/random-avatar3.jpg" class="img-fluid" alt="">
                        </a>
                    </div>
                    <div class="agent-content">
                        <div class="agent-name">
                            <h4><a href="agent-profile.html">Tom Wilson</a></h4>
                            <span>Agent In New York</span>
                        </div>
                        <ul class="agent-contact-details">
                            <li><i class="zmdi zmdi-phone"></i><span>(123) 123-456</span></li>
                            <li><i class="zmdi zmdi-email"></i>info@example.com</li>
                        </ul>
                        <ul class="social-icons">
                            <li><a class="facebook" href="javascript:void(0);"><i class="zmdi zmdi-facebook"></i></a></li>
                            <li><a class="twitter" href="javascript:void(0);"><i class="zmdi zmdi-twitter"></i></a></li>
                            <li><a class="gplus" href="javascript:void(0);"><i class="zmdi zmdi-google-plus"></i></a></li>
                            <li><a class="linkedin" href="javascript:void(0);"><i class="zmdi zmdi-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="card agent">
                    <div class="agent-avatar">
                        <a href="agent-profile.html">
                            <img src="assets/images/agent/random-avatar2.jpg" class="img-fluid" alt="">
                        </a>
                    </div>
                    <div class="agent-content">
                        <div class="agent-name">
                            <h4><a href="agent-profile.html">John Wilson</a></h4>
                            <span>Agent In New York</span>
                        </div>
                        <ul class="agent-contact-details">
                            <li><i class="zmdi zmdi-phone"></i><span>(123) 123-456</span></li>
                            <li><i class="zmdi zmdi-email"></i>info@example.com</li>
                        </ul>
                        <ul class="social-icons">
                            <li><a class="facebook" href="javascript:void(0);"><i class="zmdi zmdi-facebook"></i></a></li>
                            <li><a class="twitter" href="javascript:void(0);"><i class="zmdi zmdi-twitter"></i></a></li>
                            <li><a class="gplus" href="javascript:void(0);"><i class="zmdi zmdi-google-plus"></i></a></li>
                            <li><a class="linkedin" href="javascript:void(0);"><i class="zmdi zmdi-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 text-center">
                <button class="btn btn-raised g-bg-blue" type="submit">Load more</button>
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

<script src="assets/js/pages/index.js"></script>
</body>

<!-- Mirrored from www.thememakker.com/templates/swift/estate/agent.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 20 Apr 2024 11:08:45 GMT -->
</html>