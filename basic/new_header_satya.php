<?php
    require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       <!-- <title>Access Denied : Suryam Group</title>-->
        <!-- Bootstrap Core CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
        <!-- Social Buttons CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap-social.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet" />

        <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
        <!-- Dashboard menu -->

        <!-- swal -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
        <!-- swal end -->
        <!-- <link href="<?php echo SITE_URL; ?>/basic/css/dashboard_menu.css" rel="stylesheet"> -->

        <!-- image rotate and zoom in zoom out -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">

        <!-- ----------------------Date-Time Picker CSS Deenabandhu-------------------->
        <!-- <link href="<?php //echo SITE_URL; ?>/basic/css/animate.css" rel="stylesheet"> -->
        <link rel="stylesheet" href="<?php echo SITE_URL; ?>/basic/css/bootstrap-datetimepicker.min.css">
        <link href="<?php echo SITE_URL; ?>/basic/css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

        <!-- -----------------End DataTables CSS Deenabandhu----------------------->
        <!-- DataTables Responsive CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/dataTables/custom-pagination.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/dataTables/dataTables.responsive.css" rel="stylesheet">

        <!-----Datepicker-------->
       <!--  <link href="<?php //echo SITE_URL; ?>/basic/css/datepicker.css" rel="stylesheet">
        <script src="<?php //echo SITE_URL;?>/basic/js/datepicker.js"></script> -->


        <!-----End Datepicker-------->


         <!-- jQuery -->

        <!-- Bootstrap Core JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="images/favicon.png" />

         <!-- select2 -->
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- select2 -->

        <link href="https://unpkg.com/gijgo@1.9.13/css/gijgo.min.css" rel="stylesheet" type="text/css" />
        <script src="https://unpkg.com/gijgo@1.9.13/js/gijgo.min.js" type="text/javascript"></script>

        <!--Clock-->
        <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
            $(document).ready(function() {
              startclock ();
            })
        </script>
        <style type="text/css">
/*            #page-wrapper,table,.panel,body{*/
/*                background: #717272;*/
            }
        </style>
    </head>
     <body style="margin:0;">

        <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">


           <?php //require_once('auth.php');
require_once('config.php');
include('custom.php');
if (session_id() == ""){
      session_start();
    }
// Telegram Notification
function sendTelegram($telegram_msg) {
    $token = "7333207672:AAFiLmW9IODkTguzZ61T0yDnakaEctj1jXk"; // Replace with your Telegram bot token
    $chatID = "-4256719596"; // Replace with your chat ID
    $url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";
    $url = $url . "&text=" . urlencode($telegram_msg) . "&parse_mode=html";
    $curl = curl_init();

    $optArray = array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true
    );
    curl_setopt_array($curl, $optArray);
    $resp = curl_exec($curl);
    curl_close($curl);
}

function getCurrentDateTime(){
//date_default_timezone_set("Asia/Calcutta");
return date("Y-m-d H:i:s");
}
function getDateString($date){
   $dateArray = date_parse_from_format('Y/m/d', $date);
   $monthName = DateTime::createFromFormat('!m', $dateArray['month'])->format('F');
   return $dateArray['day'] . " " . $monthName  . " " . $dateArray['year'];
}
function getDateTimeDifferenceString($datetime){
   $currentDateTime = new DateTime(getCurrentDateTime());
   $passedDateTime = new DateTime($datetime);
   $interval = $currentDateTime->diff($passedDateTime);
   //$elapsed = $interval->format('%y years %m months %a days %h hours %i minutes %s seconds');
   $day = $interval->format('%a');
   $hour = $interval->format('%h');
   $min = $interval->format('%i');
   $seconds = $interval->format('%s');

   if($day > 7)
     return getDateString($datetime);
   else if($day >= 1 && $day <= 7 ){
     if($day == 1) return $day . " day ago";
     return $day . " days ago";
   }else if($hour >= 1 && $hour <= 24){
     if($hour == 1) return $hour . " hour ago";
     return $hour . " hours ago";
   }else if($min >= 1 && $min <= 60){
     if($min == 1) return $min . " minute ago";
     return $min . " minutes ago";
   }else if($seconds >= 1 && $seconds <= 60){
     if($seconds == 1) return $seconds . " second ago";
     return $seconds . " seconds ago";
   }
}
?>
<?php
   $sessionid = $_SESSION['ERP_SESS_ID'];
   $date = date('Y-m-d');
   $hdlresult = mysqli_query($con,"SELECT COUNT(*) as dlcntdata FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid'");
   $hdlfetch=mysqli_fetch_object($hdlresult);
   $hwfresult = mysqli_query($con,"SELECT COUNT(*) as wfcntdata FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id)");
    $hwffetch=mysqli_fetch_object($hwfresult);

    $newdlresult = mysqli_query($con,"SELECT COUNT(*) as newdlcntdata FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid' AND new_notif_status='0'");
   $newdlfetch=mysqli_fetch_object($newdlresult);
   $newwfresult = mysqli_query($con,"SELECT COUNT(*) as newwfcntdata FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) AND new_notif_status='0'");
   $newwffetch=mysqli_fetch_object($newwfresult);
?>
<?php
if(isset($_POST['uppwd'])) // Update query
{
$opwd=md5($_POST['opwd']);
$pwd=md5($_POST['pwd']);

// Check the current password correct or not.
$selqry = mysqli_query($con,"SELECT `upass` from `mstr_emp` WHERE `upass`='$opwd' AND `id`=".$_SESSION['ERP_SESS_ID']);
$count = mysqli_num_rows($selqry);

if($count > 0)
    {
$uppwd="UPDATE `mstr_emp` SET `upass`='$pwd' WHERE `id`=".$_SESSION['ERP_SESS_ID'];
$upsql = mysqli_query($con , $uppwd);
$upsql1=mysqli_query($con , "UPDATE `mstr_emp` SET `login_attempt`='1' WHERE `id`=".$_SESSION['ERP_SESS_ID']);


if($upsql) {

unset($_SESSION['ERP_SESS_ID']); // Logout from current Session.
//header('Location:../index.php?msg=4');
echo '<script>location.href="../index.php?msg=4"</script>';
}
    }
else { $msg="<p style='color:#ec1313;'><strong>Password Updated Failed!</strong> Given Current Password is Wrong!</p>"; }
}

if (isset($_POST["upoutduty"])) {

    $otype = $_POST["od_type"];
    $intimedt = $_POST["intimeosval"];
    $indt = date("Y:m:d", strtotime($_POST["intimeosval"]));
    $p_name = $_SESSION['ERP_SESS_ID'];

    if ($otype == "Outstation Duty") {
        $outtime = date("Y-m-d H:i:s", strtotime($_POST["outtimeos"]));
        $outdt = date("Y-m-d", strtotime($_POST["outtimeos"]));
        $chkpunch = mysqli_query($con,"SELECT COUNT(*) AS num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$p_name' AND `pdate` BETWEEN '$indt' AND '$outdt' AND `in_app_status` IN('1','3')");
        $chkpunchrs = mysqli_fetch_object($chkpunch);
        $count = $chkpunchrs->num;
    } else {
        $odate = $_POST["outdate"];
        $odtime = date("H:i:s", strtotime($_POST["outtime"]));
        $outtime = $odate . " " . $odtime;
        $count = 0;
    }

    if ($count <= 0) {
        $ofc_outtime = $_POST["ofc_outtym"];
        $duration = $_POST["duration"];
        $qry = mysqli_query($con, "SELECT MAX(id) AS id FROM `hr_outstation_duty` WHERE `od_status`!='Rejected' AND `p_name`='$p_name'");
        $fetqry = mysqli_fetch_object($qry);
        $id = $fetqry->id;
        $upqry ="UPDATE hr_outstation_duty SET outtime='$outtime', ofc_outtime = '$ofc_outtime', duration = '$duration', outtime_status='Pending' WHERE (`outtime`='0000-00-00 00:00:00' OR `outtime_status`='Rejected') AND `od_status`!='Rejected' AND `p_name`='$p_name' AND id=$id";
        $updatesql = mysqli_query($con, $upqry);

        if ($updatesql) {
            $msg = "Out Station Duty Updated Successfully.";
        }
    } else {
        $msg = "You have a punch time during this period.";
    }
}

?>


<!-- Use to Block BackSpace -->

<script src="<?php echo SITE_URL; ?>/basic/js/notification.js" type="text/javascript"></script>
<script type="text/javascript">
$(document).on("keydown", function (e) {
    if (e.which === 8 && !$(e.target).is("input, textarea")) {
        e.preventDefault();
    }
});
</script>


<!--<style>
    #name:hover{
        background-color: transparent !important;
    }
</style>-->

<script>
    $(document).ready(function(){
    var nval = "All";
    var tabId = document.getElementsByClassName('active')[0].getAttribute('id');
    $.ajax({
      url:"<?php echo SITE_URL; ?>/basic/getallheadnotificationajax.php",
      data:{nval:nval,tabId:tabId},
      type:'POST',
      success:function(data) {
        if (tabId=="all_not") {
          $("#all-notify").html(data);
        }else if (tabId=="msg") {
          $("#msg-notify").html(data);
        }else if (tabId=="alerts") {
          $("#alert-notify").html(data);
        }
        $.ajax(
        {
          url:"<?php echo SITE_URL; ?>/basic/getnotiffunc.php",
          data:{nval:nval,tabId:tabId},
          type:'POST',
          success:function(hulk)
          {
            var sd = $.trim(hulk);
            var str = sd;
            var dprtinfo = str.split("*");
            $('#allreccnt').html(dprtinfo[0]);
            $('#allreadcnt').html(dprtinfo[1]);
            $('#allunreadcnt').html(dprtinfo[2]);
          }
        });
      }
    });
  //$.ajax({url: "<?php echo SITE_URL; ?>/basic/header_modal.php", success: function(result){
    //$("#modalx").html(result);
  //}});

});
</script>

<script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.17.1/moment.min.js"></script>



        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>


        <!-- DATETIMEPICKER CDNs -->



        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
<!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
     <!-- <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">-->

<!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->

<!-- Header Portion -->
 <?php
      $presentdate = date('Y-m-d');
      $name_id = $_SESSION['ERP_SESS_ID'];
      $ftchtime = mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$name_id' AND pdate = '$presentdate'");
      //echo mysqli_error($con);
      $ftchtime_rs = mysqli_fetch_object($ftchtime);
      $ftchtime_row = mysqli_num_rows($ftchtime);
?>
<!---- Fetching attendance data-->


<!-------------- Left Nav Bar ----------->

                <div class="navbar-header">
                    <a class="navbar-brand" href="<?php echo SITE_URL; ?>/basic/index.php"><span><i class="fa-duotone fa-house-chimney" style="--fa-primary-color: #1253c4; --fa-secondary-color: #1253c4;"></i></span></a>
                    <!-- <a class="navbar-brand" href="<?php //echo SITE_URL; ?>/basic/index.php" style="color: #fff;">TESTING PANEL ERP [Suryam]</a> -->




                </div>
<!-------------- Left Nav Bar ----------->
<!-------------- Toggle Button ----------->
<button type="button" class="navbar-toggle butnabbar" data-toggle="collapse" data-target=".navbar-collapse">
<span class="sr-only">Toggle navigation</span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
</button>
<!-------------- Toggle Button ------------>
<?php if($_SESSION['menu_class']=="dashboard-mode"){ echo '<a href="/basic/dashboard.php">';}?>


                <div class="bx-menu">
   <i class="fa fa-bars"></i>
</div>
<?php if($_SESSION['menu_class']=="dashboard-mode"){ echo '</a>';}?>
<ul class="nav navbar-nav navbar-left navbar-top-links">
     <!-- <li>
        <button type="button" class="btn btn-success btn-xs" style="margin:12px 3px 0px 0px;width:50px;color:white;padding: 3px;" onclick="myPopup ('<?php echo SITE_URL; ?>/basic/header_modal.php?id=in', 'web', 1050, 550)" style="background-color:<?php if($ftchtime_rs->in_app_status == 0){echo '#ab0b0b;';}elseif($ftchtime_rs->in_app_status == 1){echo 'green;';} elseif($ftchtime_rs->in_app_status == 2){echo 'orange;';}elseif($ftchtime_rs->in_app_status == 3){echo 'green;';}else{echo '#ab0b0b;';}?>margin-top:14px;width:50px;color:white;" data-toggle="modal" data-target="#attendance_modal" title="<?php if($ftchtime_rs->in_app_status == 0){echo 'You are not yet punched in.'; }else{ echo 'You are already punched in.'; }?>" <?php if($ftchtime_row >0){echo '';}else{echo 'disabled'; } ?>   >IN</button>
     </li>
     <li>
        <button type="button" class="btn btn-danger btn-xs" style="margin: 12px 0px 0px 3px;width:50px;color:white; padding: 3px;" onclick="myPopup ('<?php echo SITE_URL; ?>/basic/header_modal.php?id=out', 'web', 1050, 550)" style="background-color:<?php if($ftchtime_rs->in_status == 0){?>#ab0b0b;<?php }else{?>#ab0b0b;<?php } ?>width:50px;color:white;" data-toggle="modal" data-target="#attendance_modal" title="if($ftchtime_rs->in_app_status == 0){echo 'You are not yet punched out.'; }else{ echo 'You are already punched out.'; }?>" <?php if($ftchtime_row >0){echo '';}else{echo 'disabled'; } ?>>OUT</button>
     </li> -->
 </ul>
 <button type="button" class="btn btn-success btn-md btn-in" data-toggle="modal" data-target="#modal_insize" onclick="loadmanual_data()">IN</button>
 <button type="button" class="btn btn-danger btn-md btn-out" data-toggle="modal" data-target="#modal_insize" onclick="loadmanual_data()">OUT</button>
<!-------------- Toggle Button ------------>


<!-------------- Nav Bar right content----->

                 <ul class="nav navbar-right navbar-top-links mobile_menu">

   <li class="dropdown">
      <span><?php echo "Date: ".date("d/m/Y (l)");  ?></span>
      <span id="time">Time</span><!-- span for running time -->
   </li>
   <?php
        $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$name_id'");
        $res = mysqli_fetch_object($qry);
        $m_ref = $res->mstr_ref_id;
        if($m_ref == 0){
        $ftchmstrdata = mysqli_query($con, "SELECT z.dept_name, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$name_id'");
        } else {
        $ftchmstrdata = mysqli_query($con, "SELECT z.dept_name, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
        }
        $afmstrdata =mysqli_fetch_object($ftchmstrdata);
         $dept = $afmstrdata->dept_name;
         $location = $afmstrdata->lname;
     ?>
    <li class="bell_icon">
      <a class="view-notification" onclick="clrstsallread(<?php echo $_SESSION['ERP_SESS_ID']; ?>)" href="javascript:void(0)">
        <i class="fa fa-bell"></i>
        <span class="notify">
        <span class="heartbit"></span><span class="point"></span>
        </span>
        <?php $tot = $newdlfetch->newdlcntdata+$newwffetch->newwfcntdata;?>
        <?php if ($tot!=0) { ?>
         <span class="badge" id="totspn"><?php echo $tot; ?></span>
        <?php } ?>
      </a>
    </li>
    <ul class="notification animated flipInY">
         <div class="notification-container bg-primary">
               <div class="row">
                  <div class="col-md-6">
                     <div class="notification_h">
                        <h6>Notifications</h6>
                     </div>
                  </div>
                  <!-- <div class="col-md-6">
                     <div class="notification_all">
                        <span class="badge small text-white">4 New</span>
                     </div>
                  </div> -->
               </div>
               <div class="row center-block">
                 <ul class="notification-tab">
                    <li class="active" id="all_not" value="all_not" onclick="gettabval('all_not')"><a href="#all-notify" aria-controls="all-notify" role="tab" data-toggle="tab">All (<?php echo $hdlfetch->dlcntdata+$hwffetch->wfcntdata;?> )</a></li>
                    <li id="msg" onclick="gettabval('msg')"><a href="#msg-notify" aria-controls="msg-notify" role="tab" data-toggle="tab">Message (<?php echo $hwffetch->wfcntdata;?>)</a></li>
                    <li id="alerts" onclick="gettabval('alerts')"><a href="#alert-notify" aria-controls="alert-notify" role="tab" data-toggle="tab">Alerts (<?php echo $hdlfetch->dlcntdata;?>)</a></li>
                    <li>
                     <li>
                        <a href="javascript:void(0)" class="read-more-notify">
                           <i class="fa fa-ellipsis-v"></i>
                        </a>
                        <div class="read-more-nav">
                           <ul>
                              <li class="ml-1"><a href="#" id="read_records">Mark as Read</a></li>
                              <li class="ml-1"><a href="#" id="unread_records">Mark as Unread</a></li>
                           </ul>
                        </div>
                     </li>
                 </ul>
               </div>
            </div>
             <div class="panel-body">
                <div class="tab-content">
                  <div class="fixed-position">
                    <button type="button" class="btn btn-primary" onclick="GetNotificationVal('All')">All <span class="badge" id="allreccnt"></span></button>
                    <button type="button" class="btn btn-primary" onclick="GetNotificationVal('Read')">Read <span class="badge" id="allreadcnt"></span></button>
                    <button type="button" class="btn btn-primary" onclick="GetNotificationVal('Unread')">Unread <span class="badge" id="allunreadcnt"></span></button>
                  </div>
                  <div role="tabpanel" class="notification-alert-menu tab-pane fade in active" id="all-notify">

                  </div>
                  <div role="tabpanel" class="notification-alert-menu tab-pane fade in" id="msg-notify">

                  </div>
                  <div role="tabpanel" class="notification-alert-menu tab-pane fade in" id="alert-notify">

                  </div>
                </div>
              </div>
             <div class="dropdown-footer">
              <a href="<?php echo SITE_URL; ?>/basic/all-notification.php">View All Notification <i class="fa fa-angle-right"></i></a>
           </div>
      </ul>

   <li class="dropdown">
      <a class="dropdown-toggle" data-toggle="dropdown" href="#" id="name">

      <!--<i class="fa fa-inbox"></i>-->
      <i class="fa fa-user fa-fw"></i> Welcome <?php echo $_SESSION['ERP_SESS_FULLNAME'];?>  <?php echo '(';?><i class="fa fa-building-o fa-fw"></i><?php echo $dept.' -';?><i class="fa fa-map-marker fa-fw"></i><?php echo $location.')'; ?>
      <b class="caret"></b>
      </a>

      <ul class="user-info user-dd animated flipInY">
         <div class="align-items-center bg-primary d-flex mb-2 no-block p-3 text-white">
            <div class="">
               <img src="<?php echo SITE_URL; ?>/basic/images/1.jpg" alt="user" class="rounded-circle" width="60">
            </div>
            <div class="ms-2">
               <h4 class="p-3"><?php echo $_SESSION['ERP_SESS_FULLNAME'];?></h4>
            </div>
         </div>
         <li><a class="p-3" href="<?php echo SITE_URL; ?>/basic/task/panel/profile.php"><i class="fa fa-user fa-fw feather-sm"></i> Profile</a></li>
         <li><a class="p-3" href="<?php echo SITE_URL; ?>/basic/task/panel/mngpass.php"><i class="fa fa-key fa-fw"></i> Change Password</a></li>

         <?php if($ftchtime_row>0)
                                     {if($ftchtime_rs->loc_type != 'project')// this is only access for office employee not for project employee.
                                          {?>
                                           <!-- <li><a data-toggle="modal" data-target="#attendance_modal"><i class="fa fa-calendar"></i> My Attendance</a></li> -->
                                    <?php }} ?>


         <li class="divider"></li>
         <li>
            <a class="p-3" href="<?php echo SITE_URL; ?>/basic/logout.php"><i class="fa fa-sign-out fa-fw"></i>Logout</a>
         </li>
         <li>
            <div class="radio2 mx-auto <?php if($_SESSION['menu_class']=="dashboard-mode"){ echo 'off';} ?>">
             <div class="wrap">
                 <input type="radio" id="on" name="radio" value="sidebar-mode">
                 <label for="on">Sidebar</label>

                 <input type="radio" id="off" name="radio" value="dashboard-mode">
                 <label for="off">Dashboard</label>

                 <div class="bar"></div>
             </div>
         </div>
         </li>
         <li class="rounded-pill p-3">
            <a href="#" class="btn btn-primary btn-lg btn-block">View Profile</a>
         </li>
      </ul>

   </li>

</ul>

<!-------------- Nav Bar right content----->
                 <!-- /.navbar-top-links -->

<!-- <script>
         function myPopup(myURL, title, myWidth, myHeight) {

            var left = (screen.width - myWidth) / 2;
            var top = (screen.height - myHeight) / 4;
            var myWindow = window.open(myURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=' + myWidth + ', height=' + myHeight + ', top=' + top + ', left=' + left);
         }
      </script> -->

<!-- new in & out modal start -->
<div class="modal fade" id="modal_insize" role="dialog">
    <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="bg-info modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h5 class="modal-title"><p class="mb-0 tex text-center"><span>Attendance Form&nbsp;</span><?php echo "(Date: ".date("d/m/Y (l)").")";  ?></p></h5>
          <?php if(isset($_GET['msg'])){ echo "<i style=color:#D71313;><b>".$_GET['msg']."</b></i>"; }?>
        </div>
        <div class="modal-body">
            <div class="col-lg-12 col-md-12">
               <div class="col-lg-2 col-sm-3 p-0">
                  <div class="o-switch btn-group" data-toggle="buttons" role="group" style="display: inline-block;">
                     <label class="btn btn-primary intab">
                        <input type="radio" name="option" id="optionin" value="in" class="options" checked=""> IN
                     </label>
                     <label class="btn btn-primary outtab">
                        <input type="radio" name="option" id="optionout" value="out" class="options"> OUT
                     </label>
                  </div>
               </div>
                <?php if(isset($msg)) { ?> <span class="text-danger fw-bolder"><?php echo $msg; } ?></span>
               <div id="optionin" class="inn">
                    <form method="post">
                        <input type="text" id="tab_type" value="">
                        <div class="col-lg-2 col-sm-2">
                            <div class="input-group">
                               <input type="text" class="form-control" placeholder="IN time">
                               <!-- <span class="input-group-addon">.00</span> -->
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-4">
                            <div class="input-group date datetimepicker_mout" id="datetimepicker_mout">
                               <input type="text" name="manual_in" id="in_time" class="form-control outtime id_4" placeholder="Give Your IN Time." autocomplete="off" required="">

                               <span class="input-group-addon">
                                  <span class="glyphicon glyphicon-calendar"></span>
                               </span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-3">
                            <div class="form-group">
                               <textarea name="manual_inmsg" id="in_msg" class="form-control manual_inmsg" placeholder="Drop any message." required=""></textarea>
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-3">
                            <div class="form-group">
                            <button type="button" name="subatti" id="subattin" value="SUBMIT" class="btn btn-primary" onclick="submitManual('in')">SUBMIT</button>
                            </div>
                        </div>
                    </form>
               </div>
               <div id="optionout" class="outt">
                    <form method="post">
                        <div class="col-lg-2 col-sm-2">
                            <div class="input-group">
                               <input type="text" class="form-control" placeholder="OUT Time">
                               <!-- <span class="input-group-addon">.00</span> -->
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-4">
                            <div class="input-group date datetimepicker_mout" id="datetimepicker_mout">
                               <input type="text" name="manual_out" id="out_time" class="form-control outtime id_5" placeholder="Give Your OUT Time." autocomplete="off" required="">

                               <span class="input-group-addon">
                                  <span class="glyphicon glyphicon-calendar"></span>
                               </span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-3">
                             <div class="form-group">
                              <textarea name="manual_outmsg" id="out_msg" class="form-control manual_outmsg" placeholder="Drop any message." required=""></textarea>
                             </div>
                        </div>
                        <div class="col-lg-1 col-sm-3">
                            <div class="form-group">
                                <button type="button" name="subatto" id="subatto" value="SUBMIT" class="btn btn-primary" onclick="submitManual('out')">SUBMIT</button>
                            </div>
                        </div>
                    </form>
               </div>
            </div>
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <div class="panel panel-default">
                    <div class="panel-heading clearfix">
                        <?php
                              $name_id = $_SESSION['ERP_SESS_ID'];
                              $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$name_id'");
                              $res = mysqli_fetch_object($qry);
                              $m_ref = $res->mstr_ref_id;
                              if($m_ref == 0){
                              $ftchmstrdata = mysqli_query($con, "SELECT y.employee_id FROM mstr_emp x, hr_employee_service_register y WHERE x.id=y.emp_name AND x.id='$name_id'");
                              } else {
                              $ftchmstrdata = mysqli_query($con, "SELECT y.employee_id FROM mstr_emp x, hr_employee_service_register y WHERE x.mstr_ref_id=y.ref_id AND y.ref_id='$m_ref'");
                              }
                              $emp_data =mysqli_fetch_object($ftchmstrdata);
                              $emp_id = $emp_data->employee_id;
                          ?>
                          <p class="fw-bolder">Employee Code: <?= $emp_id ?></p>
                          <p class="mb-0 fw-bolder">Employee Name: <?= $_SESSION['ERP_SESS_FULLNAME'] ?></p>
                    </div>

                    <div class="p-1 panel-body">
                    <!-- Tab Steps-->
                       <div class="mb-0 navbar">
                          <div class="navbar-inner">
                             <ul class="nav nav-tabs nav-justified">
                                <li class="active">
                                   <a href="#step1" data-toggle="tab" data-step="1" class="fw-bolder" onclick="getTabName('pending')">My Pendings</a>
                                </li>
                                <li>
                                   <a href="#step2" data-toggle="tab" data-step="2"  class="fw-bolder" onclick="getTabName('complete')">Completed</a>
                                </li>
                             </ul>
                          </div>
                       </div>
                       <!-- Tab Content -->
                        <div class="p-0 tab-content">
                          <!-- Tab 1 -->
                            <div class="tab-pane fade in active" id="step1">
                                <div class="col-lg-12 col-md-12">
                                    <div class=""></div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                        <div class="num_rows mb-1">
                                            <!--Show Numbers Of Rows -->
                                            <select class="form-control " name="state" id="maxRowsPending" onChange="loadmanual_data()">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="5000">Show ALL Rows</option>
                                            </select>
                                        </div>
                                    </div>
                                    <table class="table table-bordered pending-table">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Type</th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Applied Time</th>
                                                <th scope="col">IN/OUT Time</th>
                                                <th scope="col">Status</th>
                                                <th scope="col" class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="pndg_data">
                                        <?php
                                            $result = "SELECT x.*, y.reporting_person, z.fullname FROM hr_attendance_manual_mstr x JOIN hr_employee_service_register y ON x.srvc_reg_id=y.id JOIN mstr_emp z ON y.reporting_person=z.id WHERE x.mstr_emp_id='" . $_SESSION['ERP_SESS_ID'] . "' AND (x.in_status='2' OR x.out_status='2') GROUP BY x.pdate ORDER BY x.pdate DESC";
                                        ?>
                                        </tbody>
                                    </table>
                                    <div id="rows_count_pending"></div>
                                </div>
                            </div>
                          <!-- Tab 2 -->
                            <div class="tab-pane fade" id="step2">
                                <div class="col-lg-12 col-md-12">
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                        <div class="num_rows mb-1">
                                            <!--Show Numbers Of Rows -->
                                            <select class="form-control " name="state" id="maxRowsComplete" onChange="loadmanual_data()">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="5000">Show ALL Rows</option>
                                            </select>
                                        </div>
                                    </div>
                                    <table class="table table-bordered completed-table">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Type</th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Applied Time</th>
                                                <th scope="col">IN/OUT Time</th>
                                                <th scope="col">Status</th>
                                                <th scope="col" class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="cmplt_data">
                                        <?php
                                            $result = "SELECT x.*, y.reporting_person, z.fullname FROM hr_attendance_manual_mstr x JOIN hr_employee_service_register y ON x.srvc_reg_id=y.id JOIN mstr_emp z ON y.reporting_person=z.id WHERE ((x.in_status='2' AND (x.in_app_status = '1' OR x.in_app_status = '8')) OR (x.out_status='2' AND (x.out_app_status = '1' OR x.out_app_status = '8'))) AND x.mstr_emp_id='" . $_SESSION['ERP_SESS_ID'] . "' GROUP BY x.pdate ORDER BY x.pdate DESC";
                                        ?>
                                        </tbody>
                                    </table>
                                    <div id="rows_count_complete"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                 </div>
              </div>
            </div>
        </div>
        <div class="bg-info modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
</div>
<!-- new in & out modal end -->

      <!-- Modal -->
<div class="modal fade" id="cngpswmodal" tabindex="-1" role="dialog" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content">
   <div class="modal-header">
    <h5 class="modal-title"><p style="color: darkred;font-size:25px;">Change Password</h5>

  </div>
  <div class="modal-body">

<script>
// Form Validation
$(document).ready(function(){

$("#uppwd").click(function(){
var opwd = $("#opwd").val();
var pwd = $("#pwd").val();
var cpwd = $("#cpwd").val();

// Checking for Blank Fields.

if( opwd ==''){
$('input[name="opwd"]').css("border","2px solid #ec1313");
alert("Enter Current Password");
$('input[name="opwd"]').focus();
return false;
}
else if( pwd ==''){
$('input[name="opwd"]').css("border","1px solid #D3D3D3");
$('input[name="pwd"]').css("border","2px solid #ec1313");
alert("Enter Password");
$('input[name="pwd"]').focus();
return false;
}
else if( pwd ==opwd){
$('input[name="opwd"]').css("border","1px solid #D3D3D3");
$('input[name="pwd"]').css("border","2px solid #ec1313");
$('input[name="cpwd"]').css("border","2px solid #ec1313");
alert("Enter New Password");
$('input[name="pwd"]').focus();
return false;
}

else if( pwd != cpwd){
$('input[name="opwd"]').css("border","1px solid #D3D3D3");
$('input[name="pwd"]').css("border","1px solid #D3D3D3");
$('input[name="cpwd"]').css("border","2px solid #ec1313");
alert("New Password and Confirm Password not Matched!");
$('input[name="cpwd"]').focus();
return false;
}

else{
    return true;
}

});
<?php if($_SESSION['menu_class']=="dashboard-mode"){?>
        $('#page-wrapper').addClass('dark-mode');
    <?php } else{?>
    $('#page-wrapper').removeClass('dark-mode');
    <?php }?>

    $(".radio2 input[name='radio']").click(function(){


            $(this).parent().parent().removeClass('on');


        if ($('input:radio[name=radio]:checked').val() == "sidebar-mode"){
            $(this).parent().parent().addClass('on');

        }
        let mnuClass = $('.radio2 input:radio[name=radio]:checked').val();

            $.ajax({
                    url:"/basic/setmnustyle.php",
                    data:{mnu_class:mnuClass},
                    type:'POST'

                          });

            if(mnuClass=="dashboard-mode"){
                $('.navbar-default.sidebar').addClass('hide');
                $('.menu-close-wrapper').addClass('dark-mode');
                $('#page-wrapper').css('margin-left','0px');

               $(".bx-menu").wrap('<a href="/basic/dashboard.php">');
            }
                else{
                    $('.navbar-default.sidebar').removeClass('hide');
                    $('.menu-close-wrapper').removeClass('dark-mode');
                    $('#page-wrapper').removeAttr('style');
                    $(".bx-menu").unwrap();
                    <?php if($_SERVER['REQUEST_URI']=='/basic/dashboard.php'){ ?>
                        $(".bx-menu").wrap('<a href="/basic/index.php">');
                    <?php }?>

                }
    });
});

</script>
                <?php if(isset($msg)) { echo $msg; } ?>

                            <form name="cngpwd" method="post">
                                <div class="form-group">
                                <label for="inputDevice">Current Password</label>
                                <input type="password" name="opwd" id="opwd" class="form-control">
                                </div>

                                <div class="form-group">
                                <label for="inputDevice">New Password</label>
                                <input type="password" name="pwd" id="pwd" class="form-control">
                                </div>

                                <div class="form-group">
                                <label for="inputDevice">Confirm Password</label>
                                <input type="password" name="cpwd" id="cpwd" class="form-control">
                                </div>

                                <input type="submit" name="uppwd" id="uppwd" value="UPDATE" class="btn btn-success">
                            </form>


        </div>


</div>
</div>
</div>


<!--<script type="text/javascript">
<?php
//echo "SELECT * from `mstr_emp` WHERE `login_attempt`='1' AND `id`=".$_SESSION['ERP_SESS_ID'];
$selqry1 = mysqli_query($con,"SELECT * from `mstr_emp` WHERE `login_attempt`='1' AND `id`=".$_SESSION['ERP_SESS_ID']);
$count1 = mysqli_num_rows($selqry1);
if($count1==0){?>
    $(function () {
    $('#cngpswmodal').modal({show: true, backdrop: 'static',
        keyboard: false});

});
<?php }?>
</script>-->

<?php $session_id = $_SESSION["ERP_SESS_ID"];
$ftch_data_qry = mysqli_query($con,"SELECT COUNT(*) as cntod FROM `hr_outstation_duty` WHERE (`outtime`='0000-00-00 00:00:00' OR `outtime_status`='Rejected') AND `od_status`!='Rejected' AND `p_name`='$session_id' AND id=(SELECT MAX(`id`) AS id FROM `hr_outstation_duty` WHERE `od_status`!='Rejected' AND `p_name`='$session_id') AND DATE(`intime`)<(SELECT `pdate` FROM `hr_attendance_mstr` WHERE (`in_app_status`IN('1','3') OR `out_app_status`='1') AND `mstr_emp_id`='$session_id' ORDER BY `id` DESC LIMIT 1)");
 $ftchdata = mysqli_fetch_object($ftch_data_qry);
$res = $ftchdata->cntod;

if($res > 0 ){

$fetchquery = mysqli_query($con, "SELECT * FROM `hr_outstation_duty` WHERE (`outtime`='0000-00-00 00:00:00' OR `outtime_status`='Rejected') AND `od_status`!='Rejected' AND `p_name`='$session_id' AND id=(SELECT MAX(id) AS id FROM `hr_outstation_duty` WHERE `od_status`!='Rejected' AND `p_name`='$session_id')");

    $result = mysqli_fetch_object($fetchquery);




       if ($result->od_type == "Onduty" || $result->od_type == "Offduty") { ?>
        <div class="modal fade" id="odoutmodal" tabindex="-1" role="dialog" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content">
   <div class="modal-header">
    <h5 class="modal-title"><p style="color: darkred;font-size:25px;">Close your previous OD:</h5>

  </div>
  <div class="modal-body">
    <!----Script for validation--------------->
<script>

   $(document).ready(function(){



    $("#outduty").click(function(){


        if(od_type == 'Onduty')
            {
                var intime = $("#intimeonduty").val();
            }
        else if(od_type == 'Offduty')
            {
                var intime = $("#intimeoffduty").val();
            }
        else if(od_type == 'Outstation Duty')
            {
                var intime = $("#intimeos").val();
            }
        else{
            var intime = $("#intimeos").val();
        }




        var outtime = $("#outtime").val();






//function to convert hours:minutes into minutes...start
function convertH2M(timeInHour){
  var timeParts = timeInHour.split(":");
  return Number(timeParts[0]) * 60 + Number(timeParts[1]);
}
//function to convert hours:minutes into minutes...end

 var data = intime.split(" ");
 var date2 = data[0];
 var dt = data[1]+" "+data[2];

 var dt11 = moment(dt, ["h:mm A"]).format("HH:mm");//intime time value in number format

 var dt1 = convertH2M(dt11);


 <?php
 $gt_intime = mysqli_query($con,"SELECT in_time,out_time FROM hr_timing order by id desc limit 1");
 $ftch_intime = mysqli_fetch_object($gt_intime);
 $res_intime = $ftch_intime->in_time;
 $res_outtime = $ftch_intime->out_time;
 ?>
 var dt22 = moment('<?php echo $res_intime; ?>', ["h:mm A"]).format("HH:mm");
 var dt2 = convertH2M(dt22);


 var intime_res = intime.slice(11, 19);

 var dataa = outtime.split(" ");
 var datee2 = dataa[0];
 var odt = dataa[1]+" "+dataa[2];

 var odt11 = moment(odt, ["h:mm A"]).format("HH:mm");//intime time value in number format
 var odt22 = moment('<?php echo $res_outtime; ?>', ["h:mm A"]).format("HH:mm");

 var odt1 = convertH2M(odt11);
 var odt2 = convertH2M(odt22);





if(dt1 >= dt2){

$('#ofc_batym').value = "After";
}

else if(dt1 < dt2){

$('#ofc_batym').value = "Before";
}



//validate in edit--start---

var outtime_res = outtime.slice(11, 19);
if (outtime == '') {




$('#outtime').css("border","2px solid #ec1313");

alert("Enter Outtime");

$('#outtime').focus();

return false;

}

else if(outtime_res == '12:00 AM') {




$('#outtime').css("border","2px solid #ec1313");

alert("Choose a Valid Time");


$('#outtime').focus();

return false;

}
else if(odt1 >= odt2){

$('#ofc_outtym').value = 'After';

} else if(odt1 < odt2){

$('#ofc_outtym').value = 'Before';

}









});

 });

</script>
<!-------------OUT TIME ----------------------------->
<?php
    if ($result->od_type == "Onduty" || $result->od_type == "Offduty") {

        $indate = $result->intime;
        $hours = date("H", strtotime($indate));
        $nexthr = $hours + 1;
        $arrayhrs = range($nexthr, 23);
        $pdt = date("Y-m-d");
        $indt = date('Y-m-d', strtotime($result->intime));
        ?>
    <script>
    $(function () {
    $("#dateonduty").hide();
    $("#dateoffduty").hide();
    $("#dateoutstation").show();
    $("#dateoutstationout").hide();
    var hrsm = <?php echo json_encode($arrayhrs); ?>;

    var indt = '<?php echo $indt; ?>';
    var pdt = '<?php echo $pdt; ?>';

  if(indt == pdt){
    $('#datetimepicker2').datetimepicker({
     format:'LT',
     stepping: 5,
     enabledHours: hrsm,
     maxDate: new Date('<?php echo date("Y-m-d");?>')
    });
  }else{
     $('#datetimepicker2').datetimepicker({
     format:'LT',
     stepping: 5,
     enabledHours: hrsm
    });
  }

     });
    </script>

<?php

} ?>
<!----Script for sums()--------------->
<script>

function sumin()

{
var odtyp = document.getElementById('od_type').value;
if(odtyp == 'Onduty')
{
    var iTime = document.getElementById('intimeos').value;
}
else if(odtyp == 'Offduty')
{
    var iTime = document.getElementById('intimeos').value;
}
else{
    var iTime = document.getElementById('intimeos').value;
}

var odates = document.getElementById('outdateonoff').value;
var otimes = document.getElementById('outtimeonoff').value;
var oTime = odates+' '+otimes;



let inTime = moment(iTime, 'YYYY-MM-DD hh:mm a');

let outTime = moment(oTime, 'YYYY-MM-DD hh:mm a');

let duration = moment.duration(outTime.diff(inTime));

let diff = duration.format("M [months] d [days] h [hrs] m [min]");

document.getElementById('duration').value = diff;


}

</script>
<!----Script for sum()--------------->
<script>

function sum()
{
var iTime = document.getElementById('intimeos').value;

var oTime = document.getElementById('outtime').value;



let inTime = moment(iTime, 'YYYY-MM-DD hh:mm a');

let outTime = moment(oTime, 'YYYY-MM-DD hh:mm a');

let duration = moment.duration(outTime.diff(inTime));

let diff = duration.format("M [months] d [days] h [hrs] m [min]");

document.getElementById('duration').value = diff;


}

</script>
<script>

$(document).ready(function(){

var odtyp = $('#od_type').val();

if(odtyp == 'Onduty')
{
    var iTime = $('#intimeos').val();
}
else if(odtyp == 'Offduty')
{
    var iTime = $('#intimeos').val();
}
else{
    var iTime = $('#intimeos').val();
}
var odates = $('#outdateonoff').val();
var otimes = $('#outtimeonoff').val();
var oTime = odates+' '+otimes;



let inTime = moment(iTime, 'YYYY-MM-DD hh:mm a');

let outTime = moment(oTime, 'YYYY-MM-DD hh:mm a');

let duration = moment.duration(outTime.diff(inTime));

let diff = duration.format("M [months] d [days] h [hrs] m [min]");

document.getElementById('duration').value = diff;
});

</script>

<?php if(isset($msg)) { echo $msg; } ?>

                <form name="form" method="post" class="forms-sample" >
                    <div class="row">

<?php //Done by sradha...
if (isset($_SESSION["ERP_SESS_ID"])) {
    $session_id = $_SESSION["ERP_SESS_ID"];
    $ftechempdtl = mysqli_query($con,"SELECT x.`id` FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND  x.`emp_name`=y.`id` AND x.`emp_name`='$session_id' UNION (SELECT a.`id` FROM `hr_employee_service_register` a, `mstr_emp` b WHERE a.`ref_id` <> 0 AND b.`mstr_ref_id` = a.`ref_id` AND b.id='$session_id' )"
    );
    $ftechempdtlrw = mysqli_num_rows($ftechempdtl);
    $ftechempdtlrs = mysqli_fetch_object($ftechempdtl);


}

?>

    <div class="col-lg-12">

                <div class="col-lg-6">
                    <div class="form-group">


                      <label for="od_type">OD Type</label>
                      <input type="hidden" name="od_type" value="<?php echo $result->od_type; ?>" />
                      <select name="od_type" id="od_type" class="form-control" disabled>
                      <?php echo '<option value="' .$result->od_type .'">' .$result->od_type ."</option> "; ?>

                      </select>

                    </div>
                    <input type="hidden" name="empsrvc_reg_id" id="empsrvc_reg_id" value="<?php echo $ftechempdtlrs->id; ?>">
                </div>

                <div class="col-lg-6">

                     <div class="form-group">

                      <label for="whr_to_visit">Where to Visit</label>

                      <input type="text" name="whr_to_visit" id="whr_to_visit" value="<?php  echo $result->whr_to_visit; ?>" class="form-control" readonly placeholder="Where to Visit" autocomplete="off">

                     </div>

                </div>
            </div>

    <div class="col-lg-12">

                <div class="col-lg-6">

                    <div class="form-group">

                      <label for="work_detail">Purpose/Work Details</label>

                            <textarea name="work_detail" id="work_detail"  class="form-control" readonly> <?php echo $result->work_detail; ?></textarea>

                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="form-group">

                      <label for="instructed_by">Instructed By</label>

                        <input type="text" name="instructed_by" id="instructed_by" value="<?php  echo $result->instructed_by; ?>" class="form-control" readonly placeholder="Instructed By" autocomplete="off">

                    </div>

                </div>

            </div>

    <div class="col-lg-12" style="border: 1px dotted #33333382;border-radius: 12px;margin-top: 10px;margin-bottom: 20px; padding-top:7px;">

            <div class="col-lg-6" id="dateonduty">

                <div class="form-group">

                    <label for="intime">In Time</label>

                    <div class='input-group' id ='ondutydatepicker'>

                            <input type="text" name="intimeondutyval" id="intimeos" autocomplete="off" class="form-control intimedate" value="<?php  echo $result->intime;  ?>" class="form-control" readonly placeholder="YYYY-MM-DD HH-MM-SS" style="pointer-events: none;">

                            <span class="input-group-addon">

                              <span class="glyphicon glyphicon-calendar"></span>

                            </span>

                    </div>



                </div>


            </div>

    <div class="col-lg-6" id="dateoffduty">

                <div class="form-group">

                    <label for="intime">In Time</label>


                    <div class='input-group' id ='offdutydatepicker'>

                            <input type="text" name="intimeoffdutyval" id="intimeoffduty" autocomplete="off" class="form-control" value="<?php  echo $result->intime; ?>" class="form-control" readonly placeholder="YYYY-MM-DD HH-MM-SS" style="pointer-events: none;">

                            <span class="input-group-addon">

                              <span class="glyphicon glyphicon-calendar"></span>

                            </span>

                    </div>

                </div>


            </div>





    <input type ="hidden" name="ofc_batym" id="ofc_batym">




                 <div class="col-lg-3">

                    <div class="form-group">

                        <label for="outtime">Out Date</label>

                            <div class='input-group date1' id=''>

                                <input type="text" name="outdate" id="outdateonoff" autocomplete="off" value="<?php $odt = date("Y-m-d", strtotime($result->intime)); echo $odt; ?>" class="form-control"  placeholder="YYYY-MM-DD" readonly>

                                <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>

                                </span>

                            </div>

                    </div>

                </div>
                <div class="col-lg-3">

                    <div class="form-group">

                        <label for="outtime">Out Time</label>

                            <div class='input-group date1' id='datetimepicker2'>

                                <input type="text" name="outtime" id="outtimeonoff" autocomplete="off" value="<?php  $intime = $result->intime; $dt = date("H:s:i", strtotime($intime)); echo $dt; ?>" class="form-control"  placeholder="HH-MM-SS" onblur="return sumin();" style="pointer-events: none;">

                                <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>

                                </span>

                            </div>

                    </div>

                </div>

            <input type ="hidden" name="ofc_outtym" id="ofc_outtym">












     </div>
          <div class="col-lg-12">

                <div class="col-lg-6">

                    <div class="form-group">

                        <label for="duration">Duration In In time & Out time</label>

                        <input type="text" name="duration" id="duration"  value="<?php  echo "01 hr 0 min";?>" readonly  class="form-control">

                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="form-group">

                      <label for="auth_to_meet">Authority To Meet</label>

                        <input type="text" name="auth_person" id="auth_person" value="<?php  echo $result->auth_person; ?>" class="form-control" readonly placeholder="Authority To Meet" autocomplete="off">

                    </div>

                </div>

            </div>

         <div class="col-lg-12">

                   <input type="submit" name="upoutduty" id="outduty" value="UPDATE OD" class="btn btn-success mr-2" style="float:right;">

    </div>

</div>

                   </form>


        </div>


</div>
</div>
</div>

<script type="text/javascript">
    $(function () {
    $('#odoutmodal').modal({show: true, backdrop: 'static',
        keyboard: false});

});
</script>
<?php } } ?>



           <?php require_once('menu.php'); // include Menu Portion ?>

        </nav>

        <!-------------------- page loader ------------------------------------>
    <!-- <div id="preloader-background">
           <div id="circle-loader"></div>
           <svg id="centre-logo" width="0.833in" height="0.931in">
            <?php $sql = mysqli_query($con, "SELECT `value` FROM site_setting_tbl WHERE code='loader'");
            $data = mysqli_fetch_object($sql);?>
               <image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/images/<?php echo $data->value;?>" />
           </svg>
        </div> -->
         <!---------------------End page loader ------------------>

<script>
    $(document).ready(function() {
        $("#tab_type").val('pending');
        var now = new Date();
        $('.id_4').datetimepicker({
          allowInputToggle: true,
          showClose: true,
          showClear: true,
          showTodayButton: true,
          format: "DD/MM/YYYY hh:mm:ss A",
          icons: {
            time:'fa-sharp fa-solid fa-alarm-clock',
            date:'fa-duotone fa-trash-can',
            up:'fa fa-chevron-up',
            down:'fa fa-chevron-down',
            previous:'fa fa-chevron-left',
            next:'fa fa-chevron-right',
            today:'fa fa-chevron-up',
            clear:'fa fa-trash',
            close:'fa fa-close'
          },
          maxDate: now,
        });

        $('.btn-in').on('click', function() {
           $(".intab").addClass("active");
           $(".outtab").removeClass("active");
           $(".inn").show();
           $(".outt").hide();
        });
        $('.btn-out').on('click', function() {
           $(".intab").removeClass("active");
           $(".outtab").addClass("active");
           $(".inn").hide();
           $(".outt").show();
        });
        $('.options').on('change', function() {
            var test = $(this).val();
            alert(test);
            //$("#option" + test).show();
            if ( test == 'in')
            {
               $(".inn").show();
               $(".outt").hide();
            }
            else if ( test == 'out'){
               $(".outt").show();
               $(".inn").hide();
            }
        });
    });
</script>

<script>
function submitManual(att_type) {
    var time, msg;
    if (att_type == 'in') {
        time = $("#in_time").val();
        msg = $("#in_msg").val();
        $("#out_time").val('');
        $("#out_msg").val('');
    } else {
        time = $("#out_time").val();
        msg = $("#out_msg").val();
        $("#in_time").val('');
        $("#in_msg").val('');
    }
    if (time == '' && msg == '') {
        alert('Please enter your manual time with message');
        return false;
    } else if (time == '') {
        alert('Please enter your manual time');
        return false;
    } else if (msg == '') {
        alert('Please enter your message');
        return false;
    }
    $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/hr/attendance/manualajaxsubmit.php",
        data: {
            'time': time,
            'msg': msg,
            'type': att_type,
        },
        type: 'POST',
        dataType: 'json', // Expecting a JSON response
        success: function(response) {
            if (response.error) {
                alert('Error: ' + response.error);
            } else if (response.success) {
                alert(response.success);
                window.location.reload();
            } else {
                alert('Unexpected response from server.');
            }
        },
        error: function(xhr, status, error) {
            alert('AJAX Error: ' + error);
        }
    });
}

</script>

<script>
    function getTabName(tab_id){
        $("#tab_type").val(tab_id);
    }
    function loadmanual_data(current, start) {
        var pgNo =  current;
        var tabName = $("#tab_type").val();
        if(tabName == 'pending'){
            var limit = $('#maxRowsPending').val();
        } else {
            var limit = $('#maxRowsComplete').val();
        }
        var query = "<?php echo $result; ?>";
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/hr/attendance/manualajaxdata.php",
            method:"POST",
            data:{query:query,page:pgNo,limit:limit,tab_ID:tabName,start:start},
            success: function(response) {
                // return false;
                var obj = jQuery.parseJSON(response);
                var tb = obj['tb'];
                if(tb == 'pending'){
                    $('#pndg_data').html(obj['tbl']);
                    $('#rows_count_pending').html(obj['pgHtml']);
                } else { 
                    $('#cmplt_data').html(obj['tbl']);
                    $('#rows_count_complete').html(obj['pgHtml']);
                }
            }
        });
    }
  
</script>
