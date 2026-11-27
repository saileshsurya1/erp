<?php //require_once('auth.php'); 
  require_once('config.php');
 if(isset($_POST['readtypes']) && ($_POST['readtypes'] == "readtypes")){
    $sql = "UPDATE dl_notification_hstry SET read_status='1', new_notif_status='1' WHERE id =".$_POST['val'];
    if (mysqli_query($con, $sql)) {
      echo 1;
    } else {
      echo 2;
    }
}
 if(isset($_POST['msgreadtypes']) && ($_POST['msgreadtypes'] == "msgreadtypes")){
    $sql = "UPDATE wf_notification SET read_status='1',new_notif_status='1' WHERE id =".$_POST['val'];
    if (mysqli_query($con, $sql)) {
      echo 1;
    } else {
      echo 2;
    }
}

if(isset($_POST['unreadnot_id'])) {
  $unreadnot_id = trim($_POST['unreadnot_id']); 
  $sql = "UPDATE dl_notification_hstry SET read_status='0' WHERE id in ($unreadnot_id)";
  if (mysqli_query($con, $sql)) {
    echo 1;
  } else {
    echo 2;
  }
}

if(isset($_POST['wfunreadnot_id'])) {
  $wfunreadnot_id = trim($_POST['wfunreadnot_id']); 
  $sql = "UPDATE wf_notification SET read_status='0' WHERE id in ($wfunreadnot_id)";
  if (mysqli_query($con, $sql)) {
      echo 1;
    } else {
      echo 2;
    }
}
if(isset($_POST['readnot_id'])) {
  $readnot_id = trim($_POST['readnot_id']); 
  $sql = "UPDATE dl_notification_hstry SET read_status='1' WHERE id in ($readnot_id)";
  if (mysqli_query($con, $sql)) {
      echo 1;
    } else {
      echo 2;
    }
}
if(isset($_POST['wfreadnot_id'])) {
  $wfreadnot_id = trim($_POST['wfreadnot_id']); 
  $sql = "UPDATE wf_notification SET read_status='1' WHERE id in ($wfreadnot_id)";
    if (mysqli_query($con, $sql)) {
      echo 1;
    } else {
      echo 2;
    }
}
 if(isset($_POST['clearall']) && ($_POST['clearall'] == "clearall")){
    $sval = $_POST['sval'];
    $sql = "UPDATE dl_notification_hstry SET new_notif_status='1' WHERE FIND_IN_SET($sval, nh_renew_by)";
    $sql1 = "UPDATE wf_notification SET new_notif_status='1' WHERE FIND_IN_SET($sval, approve_id)";
    if (mysqli_query($con, $sql)) {
      echo 1;
    } else {
      echo 2;
    }if (mysqli_query($con, $sql1)) {
      echo 1;
    } else {
      echo 2;
    }
}
?>