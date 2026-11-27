<?php //require_once('auth.php'); 
require_once('../../auth.php');
require_once('../../config.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
if(isset($_POST['nval']) && ($_POST['tabId']=="all_not")){
  if ($_POST['nval']=="All") {
    $dlnotresult = mysqli_query($con,"SELECT * FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid' ORDER BY `id` DESC");
  }elseif ($_POST['nval']=="Read") {
    $dlnotresult = mysqli_query($con,"SELECT * FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid' AND `read_status`='1' ORDER BY `id` DESC");
  }elseif ($_POST['nval']=="Unread") {
    $dlnotresult = mysqli_query($con,"SELECT * FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid'  AND `read_status`='0'ORDER BY `id` DESC");
  }
  $i = 1;
  while($dlnotfetch=mysqli_fetch_object($dlnotresult))
  {
  ?> 
    <div class="media new <?php if($dlnotfetch->read_status=="0"){ ?>unread<?php } ?>">
      <div class="form-check-inline-menu">
        <input class="form-check-input" data-not-id="<?php echo $dlnotfetch->id; ?>" type="checkbox">
      </div>
      <div class="media_body" onclick="statuscng('<?php echo $dlnotfetch->id; ?>','<?php echo SITE_URL; ?>/basic/<?php echo $dlnotfetch->nh_pageurl ?>');" onClick="window.location='<?php echo SITE_URL; ?>/basic/<?php echo $dlnotfetch->nh_pageurl ?>'">
        <p> <?php echo $dlnotfetch->nh_msg; ?></p>
        <span><?php echo $dlnotfetch->nh_expdt; ?></span>
      </div> 
    </div>
  <?php } ?>
  <?php
  $sessionid = $_SESSION['ERP_SESS_ID'];
  if ($_POST['nval']=="All") {
  $wfresult = mysqli_query($con,"SELECT * FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) ORDER BY `id` DESC");
  }elseif ($_POST['nval']=="Read") {
  $wfresult = mysqli_query($con,"SELECT * FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) AND `read_status`='1' ORDER BY `id` DESC");
  }elseif ($_POST['nval']=="Unread") {
  $wfresult = mysqli_query($con,"SELECT * FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) AND `read_status`='0' ORDER BY `id` DESC");
  }
  $i = 1;
  while($wfnotfetch=mysqli_fetch_object($wfresult))
  {
  ?>
    <div class="media new <?php if($wfnotfetch->read_status=="0"){ ?>unread<?php } ?>">
      <div class="form-check-inline-menu">
        <input class="form-check-input-wf" data-not-id="<?php echo $wfnotfetch->id; ?>" type="checkbox">
      </div>
      <div class="media_body" onclick="msgstatuscng('<?php echo $wfnotfetch->id; ?>','<?php echo SITE_URL; ?>/basic/<?php echo $wfnotfetch->page_url ?>');" onClick="window.location='<?php echo SITE_URL; ?>/basic/<?php echo $wfnotfetch->page_url ?>'">
        <p> <?php echo $wfnotfetch->not_msg; ?></p>
      </div> 
    </div>
 <?php }
}

if(isset($_POST['nval']) && ($_POST['tabId']=="msg")){
  $sessionid = $_SESSION['ERP_SESS_ID'];

  if ($_POST['nval']=="All") {
  $wfresult = mysqli_query($con,"SELECT * FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) ORDER BY `id` DESC");
  }elseif ($_POST['nval']=="Read") {
  $wfresult = mysqli_query($con,"SELECT * FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) AND `read_status`='1' ORDER BY `id` DESC");
  }elseif ($_POST['nval']=="Unread") {
  $wfresult = mysqli_query($con,"SELECT * FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) AND `read_status`='0' ORDER BY `id` DESC");
  }
  $i = 1;
  while($wfnotfetch=mysqli_fetch_object($wfresult))
  {
  ?>
      <div class="media new <?php if($wfnotfetch->read_status=="0"){ ?>unread<?php } ?>">
      <div class="form-check-inline-menu">
        <input class="form-check-input-wf" data-not-id="<?php echo $wfnotfetch->id; ?>" type="checkbox">
      </div> 
      <div class="media_body" onclick="msgstatuscng('<?php echo $wfnotfetch->id; ?>','<?php echo SITE_URL; ?>/basic/<?php echo $wfnotfetch->page_url ?>');" onClick="window.location='<?php echo SITE_URL; ?>/basic/<?php echo $wfnotfetch->page_url ?>'">
        <p> <?php echo $wfnotfetch->not_msg; ?></p>
      </div> 
    </div>
  <?php }
  }
  if(isset($_POST['nval']) && ($_POST['tabId']=="alerts")){
    $sessionid = $_SESSION['ERP_SESS_ID'];

    if ($_POST['nval']=="All") {
    $dlnotresult = mysqli_query($con,"SELECT * FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid' ORDER BY `id` DESC`");
    }elseif ($_POST['nval']=="Read") {
      $dlnotresult = mysqli_query($con,"SELECT * FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid' AND `read_status`='1' ORDER BY `id` DESC");
    }elseif ($_POST['nval']=="Unread") {
      $dlnotresult = mysqli_query($con,"SELECT * FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid'  AND `read_status`='0' ORDER BY `id` DESC");
    }
    $i = 1;
    while($dlnotfetch=mysqli_fetch_object($dlnotresult))
    {
    ?>
    <div class="media new <?php if($dlnotfetch->read_status=="0"){ ?>unread<?php } ?>">
        <div class="form-check-inline-menu">
          <input class="form-check-input" data-not-id="<?php echo $dlnotfetch->id; ?>" type="checkbox">
        </div>
        <div class="media_body" onclick="statuscng('<?php echo $dlnotfetch->id; ?>','<?php echo SITE_URL; ?>/basic/<?php echo $dlnotfetch->nh_pageurl ?>');" onClick="window.location='<?php echo SITE_URL; ?>/basic/<?php echo $dlnotfetch->nh_pageurl ?>'">
          <p> <?php echo $dlnotfetch->nh_msg; ?></p>
          <span><?php echo $dlnotfetch->nh_expdt; ?></span>
        </div> 
      </div>
      
    <?php }
  }
?>