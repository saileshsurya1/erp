<?php require_once ('auth.php'); ?>
<?php require_once ('config.php'); ?>
<?php 
   $sessionid = $_SESSION['ERP_SESS_ID'];
   if(isset($_POST['tabId'])){
      $hdlresult = mysqli_query($con,"SELECT COUNT(*) as hdlfetch FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid'"); 
      $hdlfetch=mysqli_fetch_object($hdlresult);
      $alldeadrecord = $hdlfetch->hdlfetch;
      $hwfresult = mysqli_query($con,"SELECT COUNT(*) as wfcntdata FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id)"); 
      $hwffetch=mysqli_fetch_object($hwfresult);
      $allwfrecord = $hwffetch->wfcntdata;

      $totallrec = $alldeadrecord + $allwfrecord;

      $urhwfresult = mysqli_query($con,"SELECT COUNT(*) as wfcntdata FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) AND `read_status`='0'"); 
      $urhwffetch=mysqli_fetch_object($urhwfresult);
      $wfunread = $urhwffetch->wfcntdata;

      $urdlfresult = mysqli_query($con,"SELECT COUNT(*) as hdlfetch FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid' AND `read_status`='0'"); 
      $urdlffetch=mysqli_fetch_object($urdlfresult);
      $dlunread = $urdlffetch->hdlfetch;

      $totalunreadrec = $wfunread + $dlunread;

      $rhwfresult = mysqli_query($con,"SELECT COUNT(*) as wfcntdata FROM `wf_notification` WHERE FIND_IN_SET($sessionid, approve_id) AND `read_status`='1'"); 
      $rhwffetch=mysqli_fetch_object($rhwfresult);
      $wfread = $rhwffetch->wfcntdata;

      $rdlfresult = mysqli_query($con,"SELECT COUNT(*) as hdlfetch FROM `dl_notification_hstry` WHERE `nh_renew_by`='$sessionid' AND `read_status`='1'"); 
      $rdlffetch=mysqli_fetch_object($rdlfresult);
      $dlread = $rdlffetch->hdlfetch;
      $totalreadrec = $wfread + $dlread;

      if ($_POST['tabId']=="all_not") {
         $totallrec = $alldeadrecord + $allwfrecord;
         $totalunreadrec = $wfunread + $dlunread;
         $totalreadrec = $wfread + $dlread;
      }elseif($_POST['tabId']=="msg"){
        $totallrec = $allwfrecord;
         $totalunreadrec = $wfunread;
         $totalreadrec = $wfread;
      }elseif($_POST['tabId']=="alerts"){
         $totallrec = $alldeadrecord;
         $totalunreadrec = $dlunread;
         $totalreadrec = $dlread;
      }
     echo $totallrec.'*'.$totalreadrec.'*'.$totalunreadrec;
   }
?>