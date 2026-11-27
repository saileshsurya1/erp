<?php //require_once('auth.php'); 
require_once('auth.php');
require_once('config.php');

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

$sessionid = $_SESSION['ERP_SESS_ID'];
if(isset($_POST['anval']) && ($_POST['tabId']=="allnot")){
  if ($_POST['anval']=="All") {
    $dlnotresult = mysqli_query($con,"SELECT * FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid' ORDER BY `id` DESC");
  }elseif ($_POST['anval']=="Read") {
    $dlnotresult = mysqli_query($con,"SELECT * FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid' AND `read_status`='1' ORDER BY `id` DESC");
  }elseif ($_POST['anval']=="Unread") {
    $dlnotresult = mysqli_query($con,"SELECT * FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid'  AND `read_status`='0' ORDER BY `id` DESC");
  }
  $i = 1;
  while($dlnotfetch=mysqli_fetch_object($dlnotresult))
  {
  ?> 
  <?php if($dlnotfetch->read_status=="0"){ ?>
    <div class="notify-row unread">
    <?php }else{ ?>
    <div class="notify-row" style="background: #d7dad5;box-shadow: 0px 3px 7px #a297a3;">
    <?php } ?>
        <div class="main-mail-item">
          <div class="form-check-inline">
             <input class="form-check-input-all" data-not-id="<?php echo $dlnotfetch->id; ?>" type="checkbox">
          </div>
          <div class="main-mail-body" style="cursor:pointer" onclick="chkread('<?php echo $dlnotfetch->id; ?>','<?php echo SITE_URL; ?>/basic/<?php echo $dlnotfetch->nh_pageurl ?>');">
             <div class="main-mail-subject"> <!--  <strong><?php //echo $ffetch->$column; ?></strong> -->
             <p class="text-justify" <?php if ($dlnotfetch->read_status=="0"): ?> style="font-weight: bold;";
              <?php endif ?>> <?php echo $dlnotfetch->nh_msg; ?></p>
            <span style="color:#373a3f"><?php echo getDateTimeDifferenceString($dlnotfetch->created_at); ?></span>
           </div>
          </div>
        </div>
    </div> 
  <?php }?>
  <?php
  $sessionid = $_SESSION['ERP_SESS_ID'];
  if ($_POST['anval']=="All") {
  $wfresult = mysqli_query($con,"SELECT * FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) ORDER BY `id` DESC");
  }elseif ($_POST['anval']=="Read") {
  $wfresult = mysqli_query($con,"SELECT * FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) AND `read_status`='1' ORDER BY `id` DESC");
  }elseif ($_POST['anval']=="Unread") {
  $wfresult = mysqli_query($con,"SELECT * FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) AND `read_status`='0' ORDER BY `id` DESC");
  }
  $i = 1;
  while($wfnotfetch=mysqli_fetch_object($wfresult))
  {
  ?>
  <?php if($wfnotfetch->read_status=="0"){ ?>
    <div class="notify-row unread">
    <?php }
    else{ ?>
      <div class="notify-row" style="background: #d7dad5;box-shadow: 0px 3px 7px #a297a3;">
        <?php } ?>
        <div class="main-mail-item">
          <div class="form-check-inline">
            <input class="form-check-input-all-wf" data-not-id="<?php echo $wfnotfetch->id; ?>" type="checkbox">
          </div>
          <div class="main-mail-body" style="cursor:pointer" onclick="msgchkread('<?php echo $wfnotfetch->id; ?>','<?php echo SITE_URL; ?>/basic/<?php echo $wfnotfetch->page_url ?>');">
            <div class="main-mail-subject">
              <p <?php if ($wfnotfetch->read_status=="0"): ?> style="font-weight: bold;";
              <?php endif ?>> <?php echo $wfnotfetch->not_msg; ?></p>
              <span style="color:#373a3f"><?php echo getDateTimeDifferenceString($wfnotfetch->created_at); ?></span>
            </div>
          </div>
        </div>
      </div>
 <?php }
}

if(isset($_POST['anval']) && ($_POST['tabId']=="msg")){
  $sessionid = $_SESSION['ERP_SESS_ID'];
  if ($_POST['anval']=="All") {
  $wfresult = mysqli_query($con,"SELECT * FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) ORDER BY `id` DESC");
  }elseif ($_POST['anval']=="Read") {
  $wfresult = mysqli_query($con,"SELECT * FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) AND `read_status`='1'  ORDER BY `id` DESC");
  }elseif ($_POST['anval']=="Unread") {
  $wfresult = mysqli_query($con,"SELECT * FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) AND `read_status`='0'  ORDER BY `id` DESC");
  }
  $i = 1;
  while($wfnotfetch=mysqli_fetch_object($wfresult))
  {
  ?>
    <?php if($wfnotfetch->read_status=="0"){ ?>
    <div class="notify-row unread">
    <?php }else{ ?>
    <div class="notify-row" style="background: #d7dad5;box-shadow: 0px 3px 7px #a297a3;">
    <?php } ?>
      <div class="main-mail-item">
         <div class="form-check-inline">
            <input class="form-check-input-all-wf" data-not-id="<?php echo $wfnotfetch->id; ?>" type="checkbox">
         </div>
         <div class="main-mail-body" style="cursor:pointer" onclick="msgchkread('<?php echo $wfnotfetch->id; ?>','<?php echo SITE_URL; ?>/basic/<?php echo $wfnotfetch->page_url ?>');">
            <div class="main-mail-subject">
             <p <?php if ($wfnotfetch->read_status=="0"): ?> style="font-weight: bold;";
              <?php endif ?>> <?php echo $wfnotfetch->not_msg; ?></p>
             <span style="color:#373a3f"><?php echo getDateTimeDifferenceString($wfnotfetch->created_at); ?></span>
           </div>
            </div>
         </div>
      </div>
  <?php }
  }
  if(isset($_POST['anval']) && ($_POST['tabId']=="alerts")){
    $sessionid = $_SESSION['ERP_SESS_ID'];

    if ($_POST['anval']=="All") {
    $dlnotresult = mysqli_query($con,"SELECT * FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid' ORDER BY `id` DESC");
    }elseif ($_POST['anval']=="Read") {
      $dlnotresult = mysqli_query($con,"SELECT * FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid' AND `read_status`='1' ORDER BY `id` DESC");
    }elseif ($_POST['anval']=="Unread") {
      $dlnotresult = mysqli_query($con,"SELECT * FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid'  AND `read_status`='0'ORDER BY `id` DESC");
    }
    $i = 1;
    while($dlnotfetch=mysqli_fetch_object($dlnotresult))
    {
    ?>
      <?php if($dlnotfetch->read_status=="0"){ ?>
    <div class="notify-row unread">
    <?php }else{ ?>
    <div class="notify-row" style="background: #d7dad5;box-shadow: 0px 3px 7px #a297a3;">
    <?php } ?>
        <div class="main-mail-item">
          <div class="form-check-inline">
             <input class="form-check-input-all" data-not-id="<?php echo $dlnotfetch->id; ?>" type="checkbox">
          </div>
          <div class="main-mail-body" style="cursor:pointer" onclick="chkread('<?php echo $dlnotfetch->id; ?>','<?php echo SITE_URL; ?>/basic/<?php echo $dlnotfetch->nh_pageurl ?>');">
             <div class="main-mail-subject"> <!--  <strong><?php //echo $ffetch->$column; ?></strong> -->
             <p class="text-justify" <?php if ($dlnotfetch->read_status=="0"): ?> style="font-weight: bold;";
              <?php endif ?>> <?php echo $dlnotfetch->nh_msg; ?></p>
            <span style="color:#373a3f"><?php echo getDateTimeDifferenceString($dlnotfetch->created_at); ?></span>
           </div>
          </div>
        </div>
    </div> 
      
    <?php }
  }
?>