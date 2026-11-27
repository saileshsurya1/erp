<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
  include_once('../../workflownotif.php'); //-for noftification
  $menuurl = $_POST['page_url'];
  $menuid = getMenuById($con,$menuurl);
  $empid = $_SESSION['ERP_SESS_ID'];
  $dept_id = getdeptid($con,$empid);
  $stage_no = $_POST['stage_no'];
  $apvl_status = $_POST['apvl_status'];
  $reqamount = '';
  $project_id='';
  $subproj_id='';
  $employeeid = getapprover($con,$menuid,$stage_no,$apvl_status,$project_id,$subproj_id,$dept_id,$reqamount,$empid);
  $status_type = "Added";
  $last_id = '0';
  $notmsg = "Beneficiary Added By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
  $ntificationsuccess = sendWfnotification($con,$notmsg,$last_id,"Beneficiary",'0','0',$employeeid,$menuurl,$empid);
  echo 5;
?>

 
            