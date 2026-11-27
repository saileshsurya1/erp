<?php //require_once('auth.php'); 
require_once('config.php');
require_once('custom.php');
if (session_id() == ""){
      session_start(); 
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
      url:"https://localhost/erp/basic/getallheadnotificationajax.php",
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
                    <a class="navbar-brand" href="<?php echo SITE_URL; ?>/basic/index.php" style="color: #fff;">TESTING PANEL ERP [Suryam]</a>
                    
                    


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
                <div class="bx-menu">
   <i class="fa fa-bars"></i>
</div>
<ul class="nav navbar-nav navbar-left navbar-top-links">
     <li>
        <button type="button" class="btn btn-success btn-xs" style="margin:12px 3px 0px 0px;width:50px;color:white;padding: 3px;" onclick="myPopup ('<?php echo SITE_URL; ?>/basic/header_modal.php?id=in', 'web', 1050, 550)" style="background-color:<?php if($ftchtime_rs->in_app_status == 0){echo '#ab0b0b;';}elseif($ftchtime_rs->in_app_status == 1){echo 'green;';} elseif($ftchtime_rs->in_app_status == 2){echo 'orange;';}elseif($ftchtime_rs->in_app_status == 3){echo 'green;';}else{echo '#ab0b0b;';}?>margin-top:14px;width:50px;color:white;" data-toggle="modal" data-target="#attendance_modal" title="<?php if($ftchtime_rs->in_app_status == 0){echo 'You are not yet punched in.'; }else{ echo 'You are already punched in.'; }?>" <?php if($ftchtime_row >0){echo '';}else{echo 'disabled'; } ?>   >IN</button>
     </li>
     <li>
        <button type="button" class="btn btn-danger btn-xs" style="margin: 12px 0px 0px 3px;width:50px;color:white; padding: 3px;" onclick="myPopup ('<?php echo SITE_URL; ?>/basic/header_modal.php?id=out', 'web', 1050, 550)" style="background-color:<?php if($ftchtime_rs->in_status == 0){?>#ab0b0b;<?php }else{?>#ab0b0b;<?php } ?>width:50px;color:white;" data-toggle="modal" data-target="#attendance_modal" title="if($ftchtime_rs->in_app_status == 0){echo 'You are not yet punched out.'; }else{ echo 'You are already punched out.'; }?>" <?php if($ftchtime_row >0){echo '';}else{echo 'disabled'; } ?>>OUT</button>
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

      <ul class="dropdown-menu dropdown-user user-dd animated flipInY">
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
                                           <li><a data-toggle="modal" data-target="#attendance_modal"><i class="fa fa-calendar"></i> My Attendance</a></li>
                                    <?php }} ?>

                                  
         <li class="divider"></li>
         <li>
            <a class="p-3" href="<?php echo SITE_URL; ?>/basic/logout.php"><i class="fa fa-sign-out fa-fw"></i>Logout</a>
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