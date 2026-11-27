<?php require_once('auth.php'); ?>
<?php require_once('config.php'); ?>
<?php 
   $sessionid = $_SESSION['ERP_SESS_ID'];
   $dlresult = mysqli_query($con,"SELECT COUNT(*) as dlcntdata FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid'"); 
   $dlfetch=mysqli_fetch_object($dlresult);
   $wfresult = mysqli_query($con,"SELECT COUNT(*) as wfcntdata FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id)"); 
    $wffetch=mysqli_fetch_object($wfresult);

   $newdlresult = mysqli_query($con,"SELECT COUNT(*) as newdlcntdata FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid' AND new_notif_status='0'"); 
   $newdlfetch=mysqli_fetch_object($newdlresult);
   $newwfresult = mysqli_query($con,"SELECT COUNT(*) as newwfcntdata FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) AND new_notif_status='0'"); 
    $newwffetch=mysqli_fetch_object($newwfresult);
?>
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
     <!-- <link href="css/custom-menu.css" rel="stylesheet" type="text/css"> -->
     <!-- <link href="css/responcive.css" rel="stylesheet" type="text/css"> -->

     <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
     <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
     <!--[if lt IE 9]>
     <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
     <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
     <![endif]-->
   
    <!-- jQuery -->
     <script src="js/jquery.min.js"></script>
     <!-- Bootstrap Core JavaScript -->
     <script src="js/bootstrap.min.js"></script>
      
      <link rel="shortcut icon" href="project/panel/images/favicon.png" />

      <script src="js/clock.js" type="text/javascript"></script>

      <script>
         $(document).ready(function(){
            startclock ();
            var anval = "All";
            var tabId = "allnot";
            $.ajax({
               url:"getallnotificationajax.php",
               data:{anval:anval,tabId:tabId},
               type:'POST',
               success:function(data) {
                  if (tabId=="allnot") {
                     $("#notify-all").html(data);
                  }else if (tabId=="msg") {
                     $("#notify-msg").html(data);
                  }else if (tabId=="alerts") {
                     $("#notify-alert").html(data);
                  }
                  $.ajax({
                     url:"https://dev-test-erp.co.in/basic/getnotiffunc.php",
                     data:{nval:anval,tabId:tabId},
                     type:'POST',
                     success:function(hulk) {
                       var sd = $.trim(hulk);
                       var str = sd;
                       var dprtinfo = str.split("*");
                       $('#nallreccnt').html(dprtinfo[0]);
                       $('#nallreadcnt').html(dprtinfo[1]);
                       $('#nallunreadcnt').html(dprtinfo[2]);
                     }
                  });
               }
            });
         })
      </script>

      <script>
         function getalltabval(val){
            var anval="All";
            var tabId = val;
            $.ajax({
               url:"getallnotificationajax.php",
               data:{anval:anval,tabId:tabId},
               type:'POST',
               success:function(data) {
                  $('#checktab').val(tabId);
                  if (tabId=="allnot") {
                     $("#notify-all").html(data);
                  }else if (tabId=="msg") {
                     $("#notify-msg").html(data);
                  }else if (tabId=="alerts") {
                     $("#notify-alert").html(data);
                  }
                  $.ajax({
                     url:"https://dev-test-erp.co.in/basic/getnotiffunc.php",
                     data:{nval:anval,tabId:tabId},
                     type:'POST',
                     success:function(hulk) {
                        var sd = $.trim(hulk);
                        var str = sd;
                        var dprtinfo = str.split("*");
                        $('#nallreccnt').html(dprtinfo[0]);
                        $('#nallreadcnt').html(dprtinfo[1]);
                        $('#nallunreadcnt').html(dprtinfo[2]);
                     }
                  });
               }
            });
         }

         function GetAllNotificationVal(val) {
            //var pageURL = location.pathname.split('/').slice(-1)[0];
            var tabId = $('#checktab').val();
            var anval = val;
            $.ajax({
               url:"getallnotificationajax.php",
               data:{anval:anval,tabId:tabId},
               type:'POST',
               success:function(data) {
                  if (tabId=="allnot") {
                     $("#notify-all").html(data);
                  }
                   if (tabId=="msg") {
                     $("#notify-msg").html(data);
                  }
                   if (tabId=="alerts") {
                     $("#notify-alert").html(data);
                  }
               }
            });
         }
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
                              <!-- <span class="badge small text-white"><?php //echo $newdlfetch->newdlcntdata+$newwffetch->newwfcntdata;?> New</span> -->
                           </div>
                        </div>
                     </div>
                     <div class="row center-block">
                        <ul class="notification-tab">
                           <li class="active" id="allnot" value="allnot" onclick="getalltabval('allnot')"><a href="#all" aria-controls="all-notify" role="tab" data-toggle="tab">All (<?php echo $dlfetch->dlcntdata+$wffetch->wfcntdata;?> )</a></li>
                           <li id="msg" onclick="getalltabval('msg')"><a href="#message" aria-controls="msg-notify" role="tab" data-toggle="tab">Message (<?php echo $wffetch->wfcntdata;?>)</a></li>
                           <li id="alerts" onclick="getalltabval('alerts')"><a href="#alert" aria-controls="alert-notify" role="tab" data-toggle="tab">Alerts (<?php echo $dlfetch->dlcntdata;?>)</a></li>
                           <li>
                              <a href="javascript:void(0)" class="read-more-notifyall">
                                 <i class="fa fa-ellipsis-v"></i>
                              </a>
                              <div class="read-more-nav-allnoti">
                                 <ul>
                                    <li><a href="#" id="allnotread_records">Mark as Read</a></li>
                                    <li><a href="#" id="allunread_records">Mark as Unread</a></li>
                                 </ul>
                              </div>
                           </li>
                        </ul>
                     </div>
                  </div>
                  <!-- notification-container end -->
                  <div class="panel-body">
                     <input type="hidden" name="checktab" id="checktab" value="allnot">
                     <div class="tab-content">
                      <div class="fixed-position">
                           <button type="button" class="btn btn-primary" onclick="GetAllNotificationVal('All')">All <span class="badge" id="nallreccnt"></span></button>
                           <button type="button" class="btn btn-primary" onclick="GetAllNotificationVal('Read')">Read <span class="badge" id="nallreadcnt"></span></button>
                           <button type="button" class="btn btn-primary" onclick="GetAllNotificationVal('Unread')">Unread <span class="badge" id="nallunreadcnt"></span></button>
                        </div>
                        <div role="tabpanel" class="tab-pane fade in active">
                           <div class="col-lg-12" id="all-notify">
                              <div class="media all-media" id="notify-all">
                                 
                              </div>
                           </div>
                        </div>
                        <div role="tabpanel" class="tab-pane fade in" id="message">
                        <div class="col-lg-12">
                            <div class="media all-media" id="notify-msg">
                              
                            </div>
                           </div>
                        </div>
                        <div role="tabpanel" class="tab-pane fade in" id="alert">
                           <div class="col-lg-12">
                              <div class="media all-media" id="notify-alert">
                                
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
      <?php require_once('footer.php'); ?>
      <!-- <script type="text/javascript">
         document.forms["formname"].submit();
      </script> -->
            <!-- Metis Menu Plugin JavaScript -->
        <script src="js/metisMenu.min.js"></script>
        <!-- <script src="js/custom-menu.js"></script> -->
        <!-- Custom Theme JavaScript -->
        <script src="js/startmin.js"></script>
        <script type="text/javascript">
       $(document).on('click', '#allnotread_records', function() { 
        var allcheckeditems = [];  
        var allwcheckeditems = [];  
        $(".form-check-input-all:checked").each(function() {  
           allcheckeditems.push($(this).data('not-id'));
        });    
        $(".form-check-input-all-wf:checked").each(function() {  
           allwcheckeditems.push($(this).data('not-id'));
        });   
       /* if(checkeditems.length <=0 || wcheckeditems.length <=0)  {  
           alert("Please select records.");  
        } 
        else { */          
           var selected_values = allcheckeditems.join(","); 
           $.ajax({ 
              type: "POST",  
              url: "getnotificationajax.php",  
              cache:false,  
              data: 'readnot_id='+selected_values,  
              success: function(response) { 
                 if(response == 1){
                    location.reload(true);
                   }                         
              }   
           });   
           var wfselected_values = allwcheckeditems.join(",");   
           $.ajax({ 
              type: "POST",  
              url: "getnotificationajax.php",  
              cache:false,  
              data: 'wfreadnot_id='+wfselected_values,  
              success: function(response) { 
                 if(response == 1){
                    location.reload(true);
                   }                         
              }   
           }); 
       // }  
     });

       $(document).on('click', '#allunread_records', function() { 
        var allcheckeditems = [];  
        var allwcheckeditems = [];  
        $(".form-check-input-all:checked").each(function() {  
           allcheckeditems.push($(this).data('not-id'));
        });    
        $(".form-check-input-all-wf:checked").each(function() {  
           allwcheckeditems.push($(this).data('not-id'));
        });   
       /* if(checkeditems.length <=0 || wcheckeditems.length <=0)  {  
           alert("Please select records.");  
        } 
        else { */          
           var selected_values = allcheckeditems.join(","); 
           $.ajax({ 
              type: "POST",  
              url: "getnotificationajax.php",  
              cache:false,  
              data: 'unreadnot_id='+selected_values,  
              success: function(response) { 
                 if(response == 1){
                    location.reload(true);
                   }                         
              }   
           }); 
           var wfselected_values = allwcheckeditems.join(",");   
           $.ajax({ 
              type: "POST",  
              url: "getnotificationajax.php",  
              cache:false,  
              data: 'wfunreadnot_id='+wfselected_values,  
              success: function(response) { 
                 if(response == 1){
                    location.reload(true);
                   }                         
              }   
           }); 
       // }  
     });
     // Unread selected records
     

         function chkread(val,type){
            var type = type;
            var readtypes = 'readtypes';
            $.ajax({
                url:"getnotificationajax.php",
                data:{val:val,readtypes:readtypes},
                type:'POST',
                success:function(data) {
                 if(data == 1){
                  window.location=type;
                 }
                }
            });
         }
         function msgchkread(val,type){
            var type = type;
            var msgreadtypes = 'msgreadtypes';
            $.ajax({
               url:"getnotificationajax.php",
               data:{val:val,msgreadtypes:msgreadtypes},
               type:'POST',
               success:function(data) {
                  if(data == 1){
                     window.location=type;
                  }
               }
            });
         }
      </script>
   </body>
</html>