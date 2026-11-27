<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
  include_once('../../workflownotif.php');
  date_default_timezone_set("Asia/Calcutta");
 
  $action = $_REQUEST['action'];

?>
<?php
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sessionid=$_SESSION['ERP_SESS_ID'];
  $approve_date = date('Y-m-d H:i:s');

  if($action=="approval_btn"){
    //print_r($_POST); exit;
    $main_id = $_POST['main_id'];
    $stage_no = $_POST['stage_no'];
    $status = $_POST['status'];
    $menuid = $_POST['menuid'];
    $creator = $_POST['creator'];
    $msg = $_POST['apvl_msg'];
    $subprj_nm = $_POST['subprj_nm'];
    $prj_nm = $_POST['prj_nm'];


    $histrytable = "prj_subproject_apvl_histry"; //- history table 
    $history_fornid = "subprjid"; //- history table foreign id
    $maintbl_id = $main_id; // - main table id
    $histry_apvlid = "apvl_id"; //= history table id apprval id 
    $histry_act_status = 'approve_status'; //= history table status column name
    $histry_remrk = "remark"; //history table

    $deptid = getdeptid($con, $creator); //=department id
    $cashstatus = Checkcashstatus($con, $menuid); //  financial cash statuse 

    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
      $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
      $getstage_details = mysqli_fetch_object($approval_sqrydtls);
      $appro_stage_no = $getstage_details->stage_no; //= get approval stage number 
      $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no); // Get Dynamic Remark
        
    }
    if ($appro_stage_no == 0) {
      $cust_status = 1;
      $updatestage_no = $stage_no+1;
    } else {
      $cust_status = 2;
      $updatestage_no = $appro_stage_no;
    }
    
    $appupd = mysqli_query($con,"UPDATE `prj_subproject` SET `status` = '$cust_status', `approv_by` = '$sessionid', `stage_no`='$updatestage_no' WHERE `id` =".$main_id);


    $squeryl = mysqli_query($con,"INSERT INTO `prj_subproject_apvl_histry`(`subprjid`, `apvl_stage`, `message`, `apvl_id`, `ip_address`, `remark`, `approve_status`, `created_on`) VALUES ('$main_id','$updatestage_no','$msg','$sessionid','$ip_address','$remarks','$cust_status','$approve_date')");

    if($appupd){
      //-Notification --
      $page_url = "master/manage_project/mngsubproject.php";
      $last_id = $main_id;
      if($appro_stage_no == 0){
        $apprv_id = $creator;
        $notificationmsg = "Project Name: ". $prj_nm. " And Sub-Project Name:- " .$subprj_nm. " is Successfully Approved by:".$_SESSION['ERP_SESS_FULLNAME'];

        sendWfnotification($con,$notificationmsg,$last_id,"Manage Sub-Project ",'','',$apprv_id,$page_url,$sessionid);
      }else{
        $sql_fetch = mysqli_query($con,"SELECT pid,status,stage_no FROM `prj_subproject` WHERE `id` = '$main_id'");
        $fetch = mysqli_fetch_object($sql_fetch);
        $prj_id = $fetch->pid;
        $subprj_id = $main_id;
        $status_apvl = $fetch->status;
        $stage_no1 = $fetch->stage_no;

        $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl, $prj_id, $subprj_id, $deptid, '',$creator);
        $notificationmsg = "Project Name: ". $prj_nm. " And Sub-Project Name:- " .$subprj_nm. " Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
        
        sendWfnotification($con,$notificationmsg,$last_id,"Manage Sub-Project",'','',$employeeid,$page_url,$sessionid);
      }
      echo 1;
    }else{
      echo 2;
    }

  }
  //- for Reject
  if($action=="reject_btn"){
    //print_r($_POST); exit;
    $main_id = $_POST['main_id'];
    $stage_no = $_POST['stage_no'];
    $status = $_POST['status'];
    $menuid = $_POST['menuid'];
    $creator = $_POST['creator'];
    $msg = $_POST['cancel_msg'];
    $subprj_nm = $_POST['subprj_nm'];
    $prj_nm = $_POST['prj_nm'];

    $deptid = getdeptid($con, $creator); //=department id
    $cashstatus = Checkcashstatus($con, $menuid); //  financial cash statuse 
    $remarks = 'Reject'; // Get Dynamic Remark
    $cust_status =6;
    $appro_stage_no=0;
    $appupd = mysqli_query($con,"UPDATE `prj_subproject` SET `status` = '$cust_status', `approv_by` = $sessionid  WHERE `id` =".$main_id);

    $squeryl = mysqli_query($con,"INSERT INTO `prj_subproject_apvl_histry`(`subprjid`, `apvl_stage`, `message`, `apvl_id`, `ip_address`, `remark`, `approve_status`, `created_on`) VALUES ('$main_id','$appro_stage_no','$msg','$sessionid','$ip_address','$remarks','$cust_status','$approve_date')");

    if($appupd){
      //-Notification --
      $page_url = "master/manage_project/mngsubproject.php";
      $last_id = $main_id;
     
      $apprv_id = $creator;
      $notificationmsg = "Project Name: ". $prj_nm. " And Sub-Project Name:- " .$subprj_nm. " is Rejected by:".$_SESSION['ERP_SESS_FULLNAME'];

      sendWfnotification($con,$notificationmsg,$last_id,"Manage Sub-Project ",'','',$apprv_id,$page_url,$sessionid);
      
      echo 1;
    }else{
      echo 2;
    }

  }

  //- for Recheck
  if($action=="recheck_btn"){
    //print_r($_POST); exit;
    $main_id = $_POST['main_id'];
    $stage_no = $_POST['stage_no'];
    $status = $_POST['status'];
    $menuid = $_POST['menuid'];
    $creator = $_POST['creator'];
    $msg = $_POST['reck_msg'];
    $subprj_nm = $_POST['subprj_nm'];
    $prj_nm = $_POST['prj_nm'];

    $deptid = getdeptid($con, $creator); //=department id
    $cashstatus = Checkcashstatus($con, $menuid); //  financial cash statuse 
    $remarks = 'Recheck'; // Get Dynamic Remark
    $cust_status =3;
    $appro_stage_no=0;

    $appupd = mysqli_query($con,"UPDATE `prj_subproject` SET `status` = '$cust_status', `approv_by` = $sessionid  WHERE `id` =".$main_id);

    $squeryl = mysqli_query($con,"INSERT INTO `prj_subproject_apvl_histry`(`subprjid`, `apvl_stage`, `message`, `apvl_id`, `ip_address`, `remark`, `approve_status`, `created_on`) VALUES ('$main_id','$appro_stage_no','$msg','$sessionid','$ip_address','$remarks','$cust_status','$approve_date')");

    if($appupd){
      //-Notification --
      $page_url = "master/manage_project/mngsubproject.php";
      $last_id = $main_id;
     
      $apprv_id = $creator;
      $notificationmsg = "Project Name: ". $prj_nm. " And Sub-Project Name:- " .$subprj_nm. " is Rechecked by:".$_SESSION['ERP_SESS_FULLNAME'];

      sendWfnotification($con,$notificationmsg,$last_id,"Manage Sub-Project ",'','',$apprv_id,$page_url,$sessionid);
      
      echo 1;
    }else{
      echo 2;
    }

  }
?>