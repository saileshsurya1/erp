<?php require_once('auth.php'); ?>
<?php require_once('config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Dashboard : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
        <!-- jQuery -->
        <script src="js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="js/bootstrap.min.js"></script> -->

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <script src="js/test.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

        <!-- moment.js CDNs -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
        <!-- moment.js CDNs -->
    
        <link rel="shortcut icon" href="images/favicon.png" />
        <!--Clock-->
        <script src="js/clock.js" type="text/javascript"></script>
      
      <script>
         $(document).ready(function() {
         startclock ();
         })
         
      </script>
   </head>
   <body>
      <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" >
         <?php require_once('header.php'); // include Header Portion ?>
         <?php require_once('menu.php'); // include Menu Portion ?>
      </nav>
      <div id="page-wrapper" class="notify-topsec">
         <div class="row">
            <div class="col-lg-12 col-md-12">
               <div class="notification_topbar">
                  <div class="notification-container bg-primary">
                     <div class="row">
                        <div class="col-md-6">
                           <div class="notification_h">
                              <h6>Notifications</h6>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="notification_all">
                              <span class="badge small text-white">4 New</span>
                           </div>
                        </div>
                     </div>
                     <div class="row center-block">
                        <ul class="notification-tab">
                           <li class="active"><a href="#all" aria-controls="all-notify" role="tab" data-toggle="tab">All (4)</a></li>
                           <li><a href="#message" aria-controls="msg-notify" role="tab" data-toggle="tab">Message (2)</a></li>
                           <li><a href="#alert" aria-controls="alert-notify" role="tab" data-toggle="tab">Alerts (2)</a></li>
                           <li>
                               <a href="javascript:void(0)" class="read-more-notifyall">
                                 <i class="fa fa-ellipsis-v"></i>
                              </a>
                              <div class="read-more-nav-allnoti">
                                 <ul>
                                    <li><a href="#">Mark as Read</a></li>
                                    <li><a href="#">Mark as Unread</a></li>
                                 </ul>
                              </div>
                           </li>
                        </ul>
                     </div>
                  </div>
                  <!-- notification-container end -->
                  <div class="panel-body">
                     <div class="tab-content">
                        <div role="tabpanel" class="tab-pane fade in active" id="all">
                           <div class="col-lg-12">
                            <div class="fixed-position">
                                 <button type="button" class="btn btn-primary">All</button>
                                 <button type="button" class="btn btn-primary">Read</button>
                                 <button type="button" class="btn btn-primary">Unread</button>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="media all-media">
                                 <div class="notify-row unread">
                                    <div class="main-mail-item">
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="checkbox">
                                       </div>
                                       <div class="main-img-user"><img alt="" src="<?php echo SITE_URL; ?>/basic/images/23.jpg"></div>
                                       <div class="main-mail-body">
                                          <div class="main-mail-subject"> <strong>PHP Class</strong>
                                           <p class="text-justify">Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                        </div>
                                       </div>
                                       <div class="main-mail-date"> 11 min ago </div>
                                    </div>
                                 </div>
                                 <div class="notify-row">
                                    <div class="main-mail-item">
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="checkbox">
                                       </div>
                                       <div class="main-img-user"><img alt="" src="<?php echo SITE_URL; ?>/basic/images/22.jpg"></div>
                                       <div class="main-mail-body">
                                          <div class="main-mail-subject"> <strong>Notifications Dropdown</strong> 
                                             <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                          </div>
                                       </div>
                                       <div class="main-mail-date"> 26 min ago </div>
                                    </div>
                                 </div>
                                 <div class="notify-row unread">
                                    <div class="main-mail-item">
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="checkbox">
                                       </div>
                                       <div class="main-img-user"><img alt="" src="<?php echo SITE_URL; ?>/basic/images/16.jpg"></div>
                                       <div class="main-mail-body">
                                          <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong>
                                           <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                        </div>
                                       </div>
                                       <div class="main-mail-date"> 48 min ago </div>
                                    </div>
                                 </div>
                                 <div class="notify-row">
                                    <div class="main-mail-item">
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="checkbox">
                                       </div>
                                       <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/23.jpg"></div>
                                       <div class="main-mail-body">
                                          <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong>
                                           <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                          </div>
                                       </div>
                                       <div class="main-mail-date"> 48 min ago </div>
                                    </div>
                                 </div>
                                 <div class="notify-row unread">
                                    <div class="main-mail-item">
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="checkbox">
                                       </div>
                                       <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/22.jpg"></div>
                                       <div class="main-mail-body">
                                          <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong>
                                           <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                          </div>
                                       </div>
                                       <div class="main-mail-date"> 48 min ago </div>
                                    </div>
                                 </div>
                                 <div class="notify-row unread">
                                    <div class="main-mail-item">
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="checkbox">
                                       </div>
                                       <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/23.jpg"></div>
                                       <div class="main-mail-body">
                                          <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong>
                                           <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                          </div>
                                       </div>
                                       <div class="main-mail-date"> 48 min ago </div>
                                    </div>
                                 </div>
                                 <div class="notify-row unread">
                                    <div class="main-mail-item">
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="checkbox">
                                       </div>
                                       <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/16.jpg"></div>
                                       <div class="main-mail-body">
                                          <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong>
                                           <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                          </div>
                                       </div>
                                       <div class="main-mail-date"> 48 min ago </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div role="tabpanel" class="tab-pane fade in" id="message">
                       <div class="col-lg-12">
                              <div class="fixed-position">
                                 <button type="button" class="btn btn-primary">All</button>
                                 <button type="button" class="btn btn-primary">Read</button>
                                 <button type="button" class="btn btn-primary">Unread</button>
                              </div>
                           </div>
                        <div class="col-lg-12">
                            <div class="media all-media">
                              <div class="notify-row unread">
                                 <div class="main-mail-item">
                                    <div class="form-check-inline">
                                       <input class="form-check-input" type="checkbox">
                                    </div>
                                    <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/23.jpg"></div>
                                    <div class="main-mail-body">
                                       <div class="main-mail-subject"> <strong>PHP Class</strong>
                                        <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                       </div>
                                    </div>
                                    <div class="main-mail-date"> 11 min ago </div>
                                 </div>
                              </div>
                              <div class="notify-row">
                                 <div class="main-mail-item">
                                    <div class="form-check-inline">
                                       <input class="form-check-input" type="checkbox">
                                    </div>
                                    <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/22.jpg"></div>
                                    <div class="main-mail-body">
                                       <div class="main-mail-subject"> <strong>Notifications Dropdown</strong>
                                        <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                     </div>
                                    </div>
                                    <div class="main-mail-date"> 26 min ago </div>
                                 </div>
                              </div>
                              <div class="notify-row unread">
                                 <div class="main-mail-item">
                                    <div class="form-check-inline">
                                       <input class="form-check-input" type="checkbox">
                                    </div>
                                    <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/16.jpg"></div>
                                    <div class="main-mail-body">
                                       <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong>
                                        <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                       </div>
                                    </div>
                                    <div class="main-mail-date"> 48 min ago </div>
                                 </div>
                              </div>
                              <div class="notify-row">
                                 <div class="main-mail-item">
                                    <div class="form-check-inline">
                                       <input class="form-check-input" type="checkbox">
                                    </div>
                                    <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/23.jpg"></div>
                                    <div class="main-mail-body">
                                       <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong>
                                        <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                     </div>
                                    </div>
                                    <div class="main-mail-date"> 48 min ago </div>
                                 </div>
                              </div>
                              <div class="notify-row unread">
                                 <div class="main-mail-item">
                                    <div class="form-check-inline">
                                       <input class="form-check-input" type="checkbox">
                                    </div>
                                    <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/22.jpg"></div>
                                    <div class="main-mail-body">
                                       <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong> 
                                          <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                       </div>
                                    </div>
                                    <div class="main-mail-date"> 48 min ago </div>
                                 </div>
                              </div>
                              <div class="notify-row unread">
                                 <div class="main-mail-item">
                                    <div class="form-check-inline">
                                       <input class="form-check-input" type="checkbox">
                                    </div>
                                    <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/23.jpg"></div>
                                    <div class="main-mail-body">
                                       <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong> 
                                          <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                       </div>
                                    </div>
                                    <div class="main-mail-date"> 48 min ago </div>
                                 </div>
                              </div>
                              <div class="notify-row unread">
                                 <div class="main-mail-item">
                                    <div class="form-check-inline">
                                       <input class="form-check-input" type="checkbox">
                                    </div>
                                    <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/16.jpg"></div>
                                    <div class="main-mail-body">
                                       <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong>
                                        <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                       </div>
                                    </div>
                                    <div class="main-mail-date"> 48 min ago </div>
                                 </div>
                              </div>
                            </div>
                           </div>
                        </div>
                        <div role="tabpanel" class="tab-pane fade in" id="alert">
                           <div class="col-lg-12">
                             <div class="fixed-position">
                                 <button type="button" class="btn btn-primary">All</button>
                                 <button type="button" class="btn btn-primary">Read</button>
                                 <button type="button" class="btn btn-primary">Unread</button>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="media all-media">
                                 <div class="notify-row unread">
                                    <div class="main-mail-item">
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="checkbox">
                                       </div>
                                       <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/23.jpg"></div>
                                       <div class="main-mail-body">
                                          <div class="main-mail-subject"> <strong>PHP Class</strong> 
                                             <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p>
                                           </div>
                                       </div>
                                       <div class="main-mail-date"> 11 min ago </div>
                                    </div>
                                 </div>
                                 <div class="notify-row">
                                    <div class="main-mail-item">
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="checkbox">
                                       </div>
                                       <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/22.jpg"></div>
                                       <div class="main-mail-body">
                                          <div class="main-mail-subject"> <strong>Notifications Dropdown</strong>
                                           <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                          </div>
                                       </div>
                                       <div class="main-mail-date"> 26 min ago </div>
                                    </div>
                                 </div>
                                 <div class="notify-row unread">
                                    <div class="main-mail-item">
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="checkbox">
                                       </div>
                                       <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/16.jpg"></div>
                                       <div class="main-mail-body">
                                          <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong>
                                           <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                        </div>
                                       </div>
                                       <div class="main-mail-date"> 48 min ago </div>
                                    </div>
                                 </div>
                                 <div class="notify-row">
                                    <div class="main-mail-item">
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="checkbox">
                                       </div>
                                       <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/23.jpg"></div>
                                       <div class="main-mail-body">
                                          <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong> 
                                             <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p>
                                          </div>
                                       </div>
                                       <div class="main-mail-date"> 48 min ago </div>
                                    </div>
                                 </div>
                                 <div class="notify-row unread">
                                    <div class="main-mail-item">
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="checkbox">
                                       </div>
                                       <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/22.jpg"></div>
                                       <div class="main-mail-body">
                                          <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong>
                                           <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                        </div>
                                       </div>
                                       <div class="main-mail-date"> 48 min ago </div>
                                    </div>
                                 </div>
                                 <div class="notify-row unread">
                                    <div class="main-mail-item">
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="checkbox">
                                       </div>
                                       <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/23.jpg"></div>
                                       <div class="main-mail-body">
                                          <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong> 
                                             <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                          </div>
                                       </div>
                                       <div class="main-mail-date"> 48 min ago </div>
                                    </div>
                                 </div>
                                 <div class="notify-row unread">
                                    <div class="main-mail-item">
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="checkbox">
                                       </div>
                                       <div class="main-img-user"><img alt="images" src="<?php echo SITE_URL; ?>/basic/images/16.jpg"></div>
                                       
                                       <div class="main-mail-body">
                                          <div class="main-mail-subject"> <strong>Bootstrap 5 Notification UI Design</strong>
                                           <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus</p> 
                                        </div>
                                       </div>
                                       <div class="main-mail-date"> 48 min ago </div>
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
      </div>
      <!-- /#wrapper -->
      <?php include('footer.php'); ?>      
   </body>
</html>