<?php 
require_once 'config.php';
$full_url = $_SERVER['REQUEST_URI'];
$no_params_url = explode('?', $full_url)[1];
$menu_arr = explode(',',$_SESSION['menuList']);
$menuurl = str_replace('/basic/','',$full_url);
$getmenuid = mysqli_query($con, "SELECT id,is_approval FROM master_menu WHERE menu_link LIKE '" . $menuurl . "'");
if(mysqli_num_rows($getmenuid)>0){
    $getmenid = mysqli_fetch_object($getmenuid);
    $menuid = $getmenid->id;
}else{$menuid = -1;}
if($no_params_url=='' && !in_array($menuid,$menu_arr)){
   // ob_start(); 
//header("location:https://dev-test-erp.co.in/basic/accessdenied.php");
//echo "<script>window.location.href='".SITE_URL."/basic/accessdenied.php';</script>";
    //exit();
}?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       <!-- <title>Access Denied : Suryam Group</title>-->
       <link rel="shortcut icon" href="<?php echo SITE_URL; ?>/basic/images/favicon.png" />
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
        <!-- ----------------------dashboard_menu 19/06/2023-------------------->
       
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
        <link rel="shortcut icon" href="<?php echo SITE_URL; ?>/basic/images/favicon.png" />
        
         <!-- select2 -->
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- select2 -->
        <!-- Selectize -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        <!-- Selectize -->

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
        
    </head>
     <body onload="pageLoadFunction()" style="margin:0;">
        <?php //if($getmenid->is_approval==1 || $menuurl=='basic/approvals/pendingapprovals.php'){
         $dateTime = $_SESSION['scndPasswdAt'];
         $time =      strtotime($dateTime) + 108600;
         $c_date = date('Y-m-d H:i');
         if($menuurl=='purchase/panel/mng_rate_rqst.php' || $menuurl=='approvals/pendingapprovals.php'){
            if(strtotime($c_date)>$time){
        ?>

            <script type="text/javascript">
                $(function () {
                    var $dialog  = $('#cngpendaprvlpswmodal').find(".modal-dialog"),
                        offset       = ($(window).height() - $dialog.height()) / 4,
                        topMargin = parseInt($dialog.css('marginBottom'), 10);
            
                    // Make sure you don't hide the top part of the modal w/ a negative margin if it's longer than the screen height, and keep the margin equal to the bottom margin of the modal
                    if(offset < topMargin) offset = topMargin;
                    $dialog.css("top", offset);
                    $('#cngpendaprvlpswmodal').modal({show: true, backdrop: 'static',
                        keyboard: false});
                        $(".navbar").css('z-index','9999'); 
                });
            
            </script>

        <?php }
        }?>
    <!-- Modal -->
<div class="modal fade" id="cngpendaprvlpswmodal" tabindex="-1" role="dialog" aria-hidden="true">
 <div class="modal-dialog modal-sm" role="document">
  <div class="modal-content">
   
  <div class="modal-body">


                <div id="msg1"></div>
                        
                            <form name="cngpwd" method="post"> 
                                <div class="form-group"> 
                                <label for="inputDevice">Enter Transaction Password (<span class="text-success fw-bold">surya@123</span>)</label> 
                                <input type="password" name="pwd1" id="pwd1" class="form-control"> 
                                </div> 
                                
                                 
                                
                                
                                
                                <input type="button" name="uppwd1" id="uppwd1" value="SUBMIT" class="btn btn-success"><a class="p-3 text-danger pull-right" href="<?php echo SITE_URL; ?>/basic/task/panel/mngpendaprvlpass1.php" target="_blank">Change/Forgot Txn Password</a>
                            </form>                   
 

        </div>

        
</div>
</div>
</div>      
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
    { $cr_dt = date("Y-m-d H:i:s");
$uppwd="UPDATE `mstr_emp` SET `upass`='$pwd' WHERE `id`=".$_SESSION['ERP_SESS_ID'];
$upsql = mysqli_query($con , $uppwd);
$upsql1=mysqli_query($con , "UPDATE `mstr_emp` SET `login_attempt`='1',`updated_at`='$cr_dt' WHERE `id`=".$_SESSION['ERP_SESS_ID']);


if($upsql) { 
 
unset($_SESSION['ERP_SESS_ID']); // Logout from current Session.
//header('Location:../index.php?msg=4');
echo '<script>location.href="../index.php?msg=4"</script>';
}
    }
else { $msg="<p style='color:#ec1313;'><strong>Password Updated Failed!</strong> Given Current Password is Wrong!</p>"; }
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
      url:"<?php echo SITE_URL ?>/basic/getallheadnotificationajax.php",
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
  
 
$("#uppwd1").click(function(){

var pwd1=$("#pwd1").val(); 
if( pwd1 ==''){
$('input[name="pwd1"]').css("border","2px solid #ec1313");
alert("Enter Transaction Password");
$('input[name="pwd1"]').focus();
return false;
}




else{
    

$.ajax(
        {
          url:"<?php echo SITE_URL; ?>/basic/getAprvlPwd.php",
          data:{pwd:pwd1},
          type:'POST',
          beforeSend: function () {
            $('#msg1').html("<p style='color:#ec1313;'>Please Wait! Loading...</p>");
         },
          success:function(hulk) 
          {
            
            console.log(hulk);
            if(hulk==0){
            $('#msg1').html("<p style='color:#ec1313;'>Given Transaction Password is Wrong!</p>");
            return false;
                
            }else{
                $('#cngpendaprvlpswmodal').modal('hide');
            }
            
          }
        });
}



 });   
});
</script> 

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.17.1/moment.min.js"></script>
      
        
       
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
      function timefrmt($datee){
          $timeefrmt = date('H:i:s',strtotime($datee));
          return $timeefrmt;
      }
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
<!--<ul class="nav navbar-nav navbar-left navbar-top-links">
     <li>
        <button type="button" class="btn <?php //if($ftchtime_rs->in_app_status == 0){echo 'btn-danger';}elseif($ftchtime_rs->in_app_status == 1){echo 'btn-success';} elseif($ftchtime_rs->in_app_status == 2){echo 'btn-warning';}elseif($ftchtime_rs->in_app_status == 3){echo 'btn-success';}else{echo 'btn-danger';}?>" title="<?php //if($ftchtime_rs->in_app_status == 0){ echo 'You are not punch in yet.'; }else if($ftchtime_rs->in_app_status == 1){echo 'Your punch in time is registerd.'; }else if($ftchtime_rs->in_app_status == 2){ echo 'Your punch in time is registered manually.'; }else if($ftchtime_rs->in_app_status == 3){ echo 'Your punch in time is registered manually.';}?>" style="margin:12px 3px 0px 0px;width:50px;color:white;padding: 3px;" onclick="myPopup ('<?php echo SITE_URL; ?>/basic/header_modal.php?id=in', 'web', 1050, 550)" data-toggle="modal" data-target="#attendance_modal" <?php //if($ftchtime_row >0 || $ftchtime_row == '0'){echo '';}else{echo 'disabled'; } ?>    ><b>IN</b></button></li>
     </li>
     <li>
          <button type="button" class="btn <?php //if($ftchtime_rs->out_app_status == 0){ echo 'btn-danger'; }else if($ftchtime_rs->out_app_status == 1){ echo 'btn-success'; }else if($ftchtime_rs->out_app_status == 2){ echo 'btn-warning'; }else if($ftchtime_rs->out_app_status == 3){ echo 'btn-success'; }else{ echo 'btn-danger'; }?>" title="<?php //if($ftchtime_rs->out_app_status == 0){ echo 'You are not punch out yet.'; }else if($ftchtime_rs->out_app_status == 1){ echo 'Your punch out time is registerd.'; } else if($ftchtime_rs->out_app_status == 2){ echo 'Your punch out time is registered manually.'; }else if($ftchtime_rs->out_app_status == 3){ echo 'Your punch out time is registered manually.'; } ?>" style="margin:12px 3px 0px 0px;width:50px;color:white;padding: 3px;" onclick="myPopup ('<?php echo SITE_URL; ?>/basic/header_modal.php?id=out', 'web', 1050, 550)" data-toggle="modal" data-target="#attendance_modal" <?php //if($ftchtime_row >0 || $ftchtime_row == '0'){echo '';}else{echo 'disabled'; } ?>><b>OUT</b></button>
     </li>
 </ul>-->
 <!--<button type="button" class="btn btn-success btn-md btn-in" data-toggle="modal" data-target="#modal_insize" onclick="loadmanual_data()">IN</button>
 <button type="button" class="btn btn-danger btn-md btn-out" data-toggle="modal" data-target="#modal_insize" onclick="loadmanual_data()">OUT</button>-->

<ul class="nav navbar-nav navbar-left navbar-top-links">
     <li>
        <!-- <button type="button" class="btn btn-success btn-xs" style="margin:12px 3px 0px 0px;width:50px;color:white;padding: 3px;" onclick="myPopup ('<?php echo SITE_URL; ?>/basic/header_modal.php?id=in', 'web', 1050, 550)" style="background-color:<?php if($ftchtime_rs->in_app_status == 0){echo '#ab0b0b;';}elseif($ftchtime_rs->in_app_status == 1){echo 'green;';} elseif($ftchtime_rs->in_app_status == 2){echo 'orange;';}elseif($ftchtime_rs->in_app_status == 3){echo 'green;';}else{echo '#ab0b0b;';}?>margin-top:14px;width:50px;color:white;" data-toggle="modal" data-target="#attendance_modal" title="<?php if($ftchtime_rs->in_app_status == 0){echo 'You are not yet punched in.'; }else{ echo 'You are already punched in.'; }?>" <?php if($ftchtime_row >0){echo '';}else{echo 'disabled'; } ?>   >IN</button> -->
        <button type="button" class="btn btn-in <?php if($ftchtime_rs->in_app_status == 0){echo 'btn-danger';}elseif($ftchtime_rs->in_app_status == 1){echo 'btn-success';} elseif($ftchtime_rs->in_app_status == 2){echo 'btn-warning';}elseif($ftchtime_rs->in_app_status == 3){echo 'btn-success';}else{echo 'btn-danger';}?>" style="margin:12px 3px 0px 0px;width:50px;color:white;padding: 3px;background-color:<?php if($ftchtime_rs->in_app_status == 0){echo '#ab0b0b;';}elseif($ftchtime_rs->in_app_status == 1){echo 'green;';} elseif($ftchtime_rs->in_app_status == 2){echo 'orange;';}elseif($ftchtime_rs->in_app_status == 3){echo 'green;';}else{echo '#ab0b0b;';}?>margin-top:14px;width:50px;color:white;" data-toggle="modal" data-target="#modal_insize" title="<?php if($ftchtime_rs->in_app_status == 0){ echo 'You are not punch in yet.'; }else if($ftchtime_rs->in_app_status == 1){echo 'Your punch in time is registerd.And your IN time is '. $ftchtime_rs->p_in_time; }else if($ftchtime_rs->in_app_status == 2){ echo 'Your punch in time is registered manually.And your IN time is '. $ftchtime_rs->m_in_time; }else if($ftchtime_rs->in_app_status == 3){ echo 'Your punch in time is registered manually.And your IN time is '. $ftchtime_rs->m_in_time;}?>" <?php if($ftchtime_row >0){echo '';}else{echo ''; } ?> onclick="loadmanual_data()">IN</button>
     </li>
     <li>
        <!-- <button type="button" class="btn btn-danger btn-xs" style="margin: 12px 0px 0px 3px;width:50px;color:white; padding: 3px;" onclick="myPopup ('<?php echo SITE_URL; ?>/basic/header_modal.php?id=out', 'web', 1050, 550)" style="background-color:<?php if($ftchtime_rs->in_status == 0){?>#ab0b0b;<?php }else{?>#ab0b0b;<?php } ?>width:50px;color:white;" data-toggle="modal" data-target="#attendance_modal" title="if($ftchtime_rs->in_app_status == 0){echo 'You are not yet punched out.'; }else{ echo 'You are already punched out.'; }?>" <?php if($ftchtime_row >0){echo '';}else{echo 'disabled'; } ?>>OUT</button> -->
        <button type="button" class="btn btn-out <?php if($ftchtime_rs->out_app_status == 0){ echo 'btn-danger'; }else if($ftchtime_rs->out_app_status == 1){ echo 'btn-success'; }else if($ftchtime_rs->out_app_status == 2){ echo 'btn-warning'; }else if($ftchtime_rs->out_app_status == 3){ echo 'btn-success'; }else{ echo 'btn-danger'; }?>" style="margin:12px 3px 0px 0px;width:50px;color:white;padding: 3px;background-color:<?php if($ftchtime_rs->out_app_status == 0){echo '#ab0b0b;';}elseif($ftchtime_rs->out_app_status == 1){echo 'green;';} elseif($ftchtime_rs->out_app_status == 2){echo 'orange;';}elseif($ftchtime_rs->out_app_status == 3){echo 'green;';}else{echo '#ab0b0b;';}?>margin-top:14px;width:50px;color:white;" data-toggle="modal" data-target="#modal_insize" title="<?php if($ftchtime_rs->out_app_status == 0){ echo 'You are not punch out yet.'; }else if($ftchtime_rs->out_app_status == 1){ echo 'Your punch out time is registerd.And your OUT time is '. $ftchtime_rs->p_out_time; } else if($ftchtime_rs->out_app_status == 2){ echo 'Your punch out time is registered manually.And your OUT time is '. timefrmt($ftchtime_rs->m_out_time); }else if($ftchtime_rs->out_app_status == 3){ echo 'Your punch out time is registered manually.And your OUT time is '. timefrmt($ftchtime_rs->m_out_time); } ?>" <?php if($ftchtime_row >0){echo '';}else{echo ''; } ?> onclick="loadmanual_data()">OUT</button>
     </li> 
</ul>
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
         <li><a class="p-3" href="<?php echo SITE_URL; ?>/basic/task/panel/mngpendaprvlpass.php" target="_blank"><i class="fa fa-key fa-fw"></i> Change Transaction Password</a></li>
        
         <?php if($ftchtime_row>0)
                                     {if($ftchtime_rs->loc_type != 'project')// this is only access for office employee not for project employee.
                                          {?>
                                           <li><a data-toggle="modal" data-target="#attendance_modal"><i class="fa fa-calendar"></i> My Attendance</a></li>
                                    <?php }} ?>

                                  
         <li class="divider"></li>
         
         <!--updated sreedhar the below logout link-->
         <li>
            <a class="p-3" href="<?php echo SITE_URL; ?>/basic/logout.php" onclick="broadcastManualLogout();"><i class="fa fa-sign-out fa-fw"></i>Logout</a>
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

<script>
         function myPopup(myURL, title, myWidth, myHeight) {
            
            var left = (screen.width - myWidth) / 2;
            var top = (screen.height - myHeight) / 4;
            var myWindow = window.open(myURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=' + myWidth + ', height=' + myHeight + ', top=' + top + ', left=' + left);
         }
      </script>
 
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
            <div class="">
               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6">
                  <div class="btn-group form-control-static o-switch" data-toggle="buttons" role="group" style="display: inline-block;">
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
                        <div class="col-lg-2 col-sm-2 col-md-2 col-xs-6">
                            <div class="form-control-static">
                            <input type="text" class="form-control" placeholder="IN TIME" value="<?= ($ftchtime_rs->in_status == '1') ? (($ftchtime_rs->p_in_time == '00:00:00' || !$ftchtime_rs->p_in_time) ? '' : date('h:i:s A', strtotime($ftchtime_rs->p_in_time))) : (($ftchtime_rs->in_status == '2') ? (($ftchtime_rs->m_in_time == '00:00:00' || !$ftchtime_rs->m_in_time) ? '' : date('h:i:s A', strtotime($ftchtime_rs->m_in_time))) : '') ?>" readonly>
                            <!--<input type="text" class="form-control" placeholder="IN time">-->
                            <!-- <span class="input-group-addon">.00</span> -->
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-4 col-md-4 col-xs-12">
                            <div class="input-group form-control-static">
                            <input type="text" name="manual_in" id="in_time" class="form-control outtime man_in_dtpicker" placeholder="Give Your IN Time." autocomplete="off" required="">

                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                            </span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-3 col-md-3 col-xs-12">
                            <div class="form-control-static mb-0">
                            <textarea name="manual_inmsg" id="in_msg" rows="1" class="form-control manual_inmsg" placeholder="Drop any message." required=""></textarea>
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-1 col-md-1 col-xs-12">
                            <div class="form-control-static pull-right">
                            <button type="button" name="subatti" id="subattin" value="SUBMIT" class="btn btn-primary" onclick="submitManual('in')">SUBMIT</button>
                            </div>
                        </div>
                    </form>
                </div>
                
                <div id="optionout" class="outt">
                    <form method="post">
                        <div class="col-lg-2 col-sm-2 col-md-2 col-xs-6">
                            <div class="form-control-static">
                               <input type="text" class="form-control" placeholder="OUT TIME" value="<?= ($ftchtime_rs->out_status == '1') ? (($ftchtime_rs->p_out_time == '00:00:00' || !$ftchtime_rs->p_out_time) ? '' : date('h:i:s A', strtotime($ftchtime_rs->p_out_time))) : (($ftchtime_rs->out_status == '2') ? (($ftchtime_rs->m_out_time == '0000-00-00 00:00:00' || !$ftchtime_rs->m_out_time) ? '' : date('h:i:s A', strtotime($ftchtime_rs->m_out_time))) : '') ?>" readonly>
                               <!--<input type="text" class="form-control" placeholder="OUT Time">-->
                               <!-- <span class="input-group-addon">.00</span> -->
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-md-4 col-xs-12">
                            <div class="input-group form-control-static">
                               <input type="text" name="manual_out" id="out_time" class="form-control outtime man_out_dtpicker" placeholder="Give Your OUT Time." autocomplete="off" required="">
                               <span class="input-group-addon">
                                  <span class="glyphicon glyphicon-calendar"></span>
                               </span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-3 col-md-3 col-xs-12">
                             <div class="form-group">
                              <textarea name="manual_outmsg" id="out_msg" rows="1" class="form-control manual_outmsg" placeholder="Drop any message." required=""></textarea>
                             </div>
                        </div>
                        <div class="col-lg-2 col-sm-1 col-md-1 col-xs-12">
                            <div class="form-group pull-right">
                                <button type="button" name="subatto" id="subatto" value="SUBMIT" class="btn btn-primary" onclick="submitManual('out')">SUBMIT</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<p class="text-center text-danger fw-bolder"> ** Manual attendance can only be submitted for the past 5 days. Dates beyond that are restricted and cannot be selected. **</p>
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
                          <div class="col-md-6 col-sm-6 col-xs-6">
                            <p class="mb-0 fw-bolder">Employee Name: <?= $_SESSION['ERP_SESS_FULLNAME'] ?></p>
                          </div>
                          <div class="col-md-6 col-sm-6 col-xs-6 text-right">
                          <p class="fw-bolder">Employee Code: <?= $emp_id ?></p>
                          </div>
                        </div>

                    <div class="p-1 panel-body" id="manual_att_modal">
                    <!-- Tab Steps-->
                       
                    </div>
                 </div>
              </div>
            </div>
        </div>
        <div class="bg-info modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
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

           <?php require_once('new-menu.php'); // include Menu Portion ?>
        
        </nav>

        <!-------------------- page loader ------------------------------------>
       <!--<div id="preloader-background">
           <div id="circle-loader"></div>
           <svg id="centre-logo" width="0.833in" height="0.931in">
            <?php $sql = mysqli_query($con, "SELECT `value` FROM site_setting_tbl WHERE code='loader'");
            $data = mysqli_fetch_object($sql);?>
               <image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/<?php echo $data->value;?>" />
           </svg>
        </div>-->
         <!---------------------End page loader ------------------>
         
<!--used for manual attendance section-->
<?php
	$allowed_user_ids = [2, 74];
	$FullAccess = in_array($sessionid, $allowed_user_ids) ? 'true' : 'false';
?>

<script>
    $(document).ready(function() {
        var now = new Date();
		var fiveDaysAgo = new Date();
		fiveDaysAgo.setDate(now.getDate() - 5);
		fiveDaysAgo.setHours(0, 0, 0, 0);

		var FullAccess = <?php echo $FullAccess; ?>;

		var pickerOptions = {
			allowInputToggle: true,
			showClose: true,
			showClear: true,
			showTodayButton: true,
			format: "DD/MM/YYYY HH:mm:ss",
			maxDate: now,
			icons: {
				time: 'fa-sharp fa-solid fa-alarm-clock',
				date: 'fa-duotone fa-trash-can',
				up: 'fa fa-chevron-up',
				down: 'fa fa-chevron-down',
				previous: 'fa fa-chevron-left',
				next: 'fa fa-chevron-right',
				today: 'fa fa-chevron-up',
				clear: 'fa fa-trash',
				close: 'fa fa-close'
			}
		};

		// Restrict only if user is not in allowed list
// 		if (!FullAccess) {
// 			pickerOptions.minDate = fiveDaysAgo;
// 		}

		// Apply to both input fields
		$('.man_in_dtpicker').datetimepicker(pickerOptions);
		$('.man_out_dtpicker').datetimepicker(pickerOptions);

		$('.man_in_dtpicker , .man_out_dtpicker').on('keydown paste', function (e) {
			e.preventDefault();
		});
        
        $('.btn-in').on('click', function() {
           $(".intab").addClass("active");
           $(".intab").css({"background-color": "#337ab7", "border-color": "#337ab7", "color": "white"});
           $(".outtab").removeClass("active");
           $(".outtab").css({ "background-color": "#e1e0e0", "border-color": "#e1e0e0", "color": "#555"}); 
           $(".inn").show();
           $(".outt").hide();
        });
        $('.btn-out').on('click', function() {
           $(".intab").removeClass("active");
           $(".intab").css({ "background-color": "#e1e0e0", "border-color": "#e1e0e0", "color": "#555"});
           $(".outtab").addClass("active");
           $(".outtab").css({ "background-color": "#337ab7", "border-color": "#337ab7", "color": "white"});
           $(".inn").hide();
           $(".outt").show();
        });
        $('.options').on('change', function() {
            var test = $(this).val();
            if (test == 'in') {
                $(".intab").css({ "background-color": "#337ab7", "border-color": "#337ab7", "color": "white"});
                $(".outtab").css({ "background-color": "#e1e0e0", "border-color": "#e1e0e0", "color": "#555"});
                $(".inn").show();
                $(".outt").hide();
            } else if (test == 'out') {
                $(".intab").css({ "background-color": "#e1e0e0", "border-color": "#e1e0e0", "color": "#555"});
                $(".outtab").css({ "background-color": "#337ab7", "border-color": "#337ab7", "color": "white"});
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
            btnId = "#subattin";
        } else {
            time = $("#out_time").val();
            msg = $("#out_msg").val();
            $("#in_time").val('');
            $("#in_msg").val('');
            btnId = "#subatto";
        }
        if (time == '' && msg.trim() == '') {
            alert('Please enter your manual time with message');
            return false;
        } else if (time == '') {
            alert('Please enter your manual time');
            return false;
        } else if (msg.trim() == '') {
            alert('Please enter your message');
            return false;
        }
        
        // Disable the submit button to prevent double-click
		$(btnId).prop('disabled', true);
		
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
                // alert(response.error);
                //  return false;
                if (response.error) {
                    alert('Error: ' + response.error);
                    $(btnId).prop('disabled', false); // Re-enable on error
                } else if (response.success) {
                    alert(response.success);
                    window.location.reload();
                } else {
                    alert('Unexpected response from server.');
                    $(btnId).prop('disabled', false); // Re-enable on unexpected response
                }
            },
            error: function(xhr, status, error) {
                alert('AJAX Error: ' + error);
                $(btnId).prop('disabled', false); // Re-enable on AJAX error
            }
        });
    }
</script>

<script>
    function loadmanual_data() {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/header_modal.php",
            method:"GET",
            success: function(response) {
              // return false;
              var obj = $.trim(response);
              $('#manual_att_modal').html(obj);
            }
        });
    }
</script>
<script>
/* Block for overwrite system date. By: Bikash Pradhan */

///////////////START SYSTEM DATE/////////////////

 (function () {
    // Preserve original Date
    const OriginalDate = Date;

    // Server time (milliseconds)
    const SERVER_TIME = <?php echo time() * 1000; ?>;

    // Client time at page load
    const CLIENT_TIME = OriginalDate.now();

    // Difference between server & client
    const OFFSET = SERVER_TIME - CLIENT_TIME;

    function PatchedDate(...args) {
        // new Date() → server-aligned current time
        if (args.length === 0) {
            return new OriginalDate(OriginalDate.now() + OFFSET);
        }
        // new Date(args...) → normal behavior
        return new OriginalDate(...args);
    }

    // Keep Date API intact
    PatchedDate.prototype = OriginalDate.prototype;
    PatchedDate.parse = OriginalDate.parse;
    PatchedDate.UTC = OriginalDate.UTC;
    PatchedDate.now = () => OriginalDate.now() + OFFSET;

    // Override global Date
    window.Date = PatchedDate;

})();

///////////////END SYSTEM DATE///////////////////
</script>


