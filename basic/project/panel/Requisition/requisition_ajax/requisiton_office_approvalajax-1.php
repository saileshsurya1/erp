<?php
  require_once('../../../../auth.php');
  require_once('../../../../config.php');
  include_once('../../../../approvalmatrixfunction.php'); /// dynamic approval 
  include_once('../../../../workflownotif.php');
  date_default_timezone_set("Asia/Calcutta");
 
  $action = $_REQUEST['action'];

?>
<?php
  $page_url = "project/panel/Requisition/ofc_req_approve.php";
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sessionid=$_SESSION['ERP_SESS_ID'];
  $approve_date = date('Y-m-d H:i:s');

  /*if($action=="approval_btn"){
    //print_r($_POST); exit;
    $main_id = $_POST['main_id'];
    $stage_no = $_POST['stage_no'];
    $apvl_status = $_POST['apvl_status'];
    $menuid = $_POST['menuid'];
    $creator = $_POST['creator'];
    $msg = $_POST['apvl_msg'];
    $project_id = $_POST['project_id'];
    $prj_nm = $_POST['prj_nm'];
    $sub_prjnm = $_POST['sub_prjnm'];

    $histrytable = "prj_req_aprrove"; //- history table
    $history_fornid = "prjm_id"; //- history table foreign id 
    $maintbl_id = $main_id; // - main table id
    $histry_apvlid = "approve_by"; //= history table id
    $histry_act_status = 'status'; //= history table
    $histry_remrk = "approve_status"; //history table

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
    
    $sql_fetch = mysqli_query($con,"SELECT x.*,y.approve,y.current_stage FROM `prj_requisition` x, `prj_req_approval` y WHERE x.`id` = '$main_id'  AND x.`status` = '1' AND x.unique_id=y.unique_id");
    $fetch = mysqli_fetch_object($sql_fetch);
    $reqno=$fetch->reqno;
    $req_date=$fetch->req_date;
    $unique_id=$fetch->unique_id;
    $placed_by=$fetch->placed_by;
    $approve=$fetch->approve;
    $stage_no1=$fetch->current_stage;
    $sub_prj_id = $fetch->sp_id;

    $appupd = mysqli_query($con,"UPDATE `prj_req_approval` SET `approve` = '$cust_status', `approved_by` = '$sessionid', `approval_date` = '$approve_date',`current_stage`='$updatestage_no' WHERE `unique_id` =".$unique_id);

    $squeryl = mysqli_query($con,"INSERT INTO `prj_req_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`,`approve_status`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$cust_status','$remarks')");
    if($appupd){
      //-Notification --
      $page_url = "project/panel/Requisition/req_approve.php";
      $last_id = $main_id;
      if($appro_stage_no == 0){
        $apprv_id = $creator;
        $notificationmsg = "Project Requisition For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $reqno. " and Req date:".$req_date." is Successfully Approved by:".$_SESSION['ERP_SESS_FULLNAME'];

        sendWfnotification($con,$notificationmsg,$last_id,"Project Requisition ",$reqno,'',$apprv_id,$page_url,$sessionid);
      }else{
        $employeeid = getapprover($con, $menuid, $stage_no1, $approve, $project_id, $sub_prj_id, $deptid, '', $placed_by);
        
        $notificationmsg = "Project Requisition For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $reqno. " and Req date:".$req_date." Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
        
        sendWfnotification($con,$notificationmsg,$last_id,"Project Requisition",$reqno,'',$employeeid,$page_url,$sessionid);
      }
      echo 1;
    }else{
      echo 2;
    }

  }*/
  if($action=="approval_btn"){
    //print_r($_POST); exit;
    $main_id = $_POST['main_id'];
    $unique_id = $_POST['unique_id'];
    $stage_no = $_POST['stage_no'];
    $apvl_status = $_POST['apvl_status'];
    $menuid = $_POST['menuid'];
    $creator = $_POST['creator'];
    $msg = $_POST['apvl_msg'];
    $project_id = $_POST['project_id'];
    $prj_nm = $_POST['prj_nm'];
    $sub_prjnm = $_POST['sub_prjnm'];

    $histrytable = "prj_req_aprrove"; //- history table
    $history_fornid = "prjm_id"; //- history table foreign id 
    //$maintbl_id = $main_id; // - main table id
    $histry_apvlid = "approve_by"; //= history table id
    $histry_act_status = 'status'; //= history table
    $histry_remrk = "approve_status"; //history table

    $deptid = getdeptid($con, $creator); //=department id
    $cashstatus = Checkcashstatus($con, $menuid); //  financial cash statuse 

    /*$recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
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
    }*/

    $resultdatas = getapprovaldetails($con,$menuid,$stage_no,"",$main_id,$apvl_status,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status);
    //print_r($resultdatas);
    $nstatus = $resultdatas[0];//status  for main table 
    $custage = $resultdatas[1];// stage no for main table 
    $apstatus = $resultdatas[2];//status for history table
    $remark = $resultdatas[3];//remark for history table
    $apprvstageno = $resultdatas[4];//stage no for history table
    
    $appupd = mysqli_query($con,"UPDATE `prj_req_approval` SET `approve` = '$nstatus', `approved_by` = '$sessionid', `approval_date` = '$approve_date',`current_stage`='$custage' WHERE `unique_id` =".$unique_id);
    $squeryl = mysqli_query($con,"INSERT INTO `prj_req_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`,`approve_status`,`apprvstage_no`,`ip_address`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$apstatus','$remark','$apprvstageno','$ip_address')");

    if($appupd){
      //-Notification --
      /*$page_url = "project/panel/Requisition/ofc_req_approve.php";
      $last_id = $main_id;
      if($appro_stage_no == 0){
        $apprv_id = $creator;
        $notificationmsg = "Project Requisition For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $reqno. " and Req date:".$req_date." is Successfully Approved by:".$_SESSION['ERP_SESS_FULLNAME'];

        sendWfnotification($con,$notificationmsg,$last_id,"Project Requisition ",$reqno,'',$apprv_id,$page_url,$sessionid);
      }else{
        $employeeid = getapprover($con, $menuid, $stage_no1, $approve, $project_id, $sub_prj_id, $deptid, '', $placed_by);
        
        $notificationmsg = "Project Requisition For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $reqno. " and Req date:".$req_date." Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
        
        sendWfnotification($con,$notificationmsg,$last_id,"Project Requisition",$reqno,'',$employeeid,$page_url,$sessionid);
      }*/
      //*******************************************
      $sql_fetch = mysqli_query($con,"SELECT x.*,y.approve,y.current_stage FROM `prj_requisition` x, `prj_req_approval` y WHERE x.`id` = '$main_id'  AND x.`status` = '1' AND x.unique_id=y.unique_id");
      $fetch = mysqli_fetch_object($sql_fetch);
      $reqno=$fetch->reqno;
      $req_date=$fetch->req_date;
      $unique_id=$fetch->unique_id;
      $placed_by=$fetch->placed_by;
      $approve=$fetch->approve;
      $stage_no1=$fetch->current_stage;
      $sub_prj_id = $fetch->sp_id;
      
      $employeeid = getapprover($con, $menuid, $stage_no1, $approve, $project_id, $sub_prj_id, $deptid, '', $placed_by);
      $approver_ids = explode(',', $employeeid);
        
      $notificationmsg = "Office Requisition For Project: ". $prj_nm. " and Sub project: ".$sub_prjnm." Req No:". $reqno. " and Req date:".$req_date." Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Approval From Your Side";
      foreach ($approver_ids as $approver_id) {
        saveNotice($con, $main_id, "Office Requisition", "", $page_url, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
      }
      
      //sendWfnotification($con,$notificationmsg,$main_id,"Office Requisition",$reqno,'',$employeeid,$page_url,$sessionid);
      echo 1;
    }else{
      echo 2;
    }

  }
  //- for Reject
  if($action=="reject_btn"){
    //print_r($_POST); exit;
    $main_id = $_POST['main_id'];
    $unique_id = $_POST['unique_id'];
    $stage_no = $_POST['stage_no'];
    $apvl_status = $_POST['apvl_status'];
    $menuid = $_POST['menuid'];
    $creator = $_POST['creator'];
    $msg = $_POST['cancel_msg'];
    $project_id = $_POST['project_id'];
    $prj_nm = $_POST['prj_nm'];
    $sub_prjnm = $_POST['sub_prjnm'];

    $histrytable = "prj_req_aprrove"; //- history table
    $history_fornid = "prjm_id"; //- history table foreign id 
    $maintbl_id = $main_id; // - main table id
    $histry_apvlid = "approve_by"; //= history table id
    $histry_act_status = 'status'; //= history table
    $histry_remrk = "approve_status"; //history table

    $deptid = getdeptid($con, $creator); //=department id
    $cashstatus = Checkcashstatus($con, $menuid); //  financial cash statuse 

    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    /*if ($cashstatus == '0') {
      $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
      $getstage_details = mysqli_fetch_object($approval_sqrydtls);
      $appro_stage_no = $getstage_details->stage_no; //= get approval stage number 
    }*/
    $remarks = 'Reject'; // Get Dynamic Remark
    $cust_status =6;
    $apprvstageno=$stage_no;

    $appupd = mysqli_query($con,"UPDATE `prj_req_approval` SET `approve` = '$cust_status', `approved_by` = '$sessionid', `approval_date` = '$approve_date' WHERE `unique_id` =".$unique_id);

    $squeryl = mysqli_query($con,"INSERT INTO `prj_req_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`,`approve_status`,`apprvstage_no`,`ip_address`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$cust_status','$remarks','$apprvstageno','$ip_address')");

    //$squery2 = mysqli_query($con,"UPDATE FROM `prj_requisition_sites` SET `status` = '1' WHERE `unique_id` = '$unique_id'"); //- old
    //$squery3 = mysqli_query($con,"UPDATE FROM `prj_requisition` SET `status` = '2' WHERE `unique_id` = '$getid'"); // -old
    //$squeryl4 = mysqli_query($con,"UPDATE FROM `prj_requisition_bom` SET `status` = '2' WHERE `unique_id` = '$getid'"); //- old

    $squery2 = mysqli_query($con,"UPDATE FROM `prj_requisition_sites` SET `status` = '$cust_status' WHERE `unique_id` = '$unique_id'");
    $squery3 = mysqli_query($con,"UPDATE FROM `prj_requisition` SET `status` = '$cust_status' WHERE `unique_id` = '$getid'");
    $squeryl4 = mysqli_query($con,"UPDATE FROM `prj_requisition_bom` SET `status` = '$cust_status' WHERE `unique_id` = '$getid'");
    if($appupd){
      //-Notification --
      $sql_fetch = mysqli_query($con,"SELECT x.*,y.approve,y.current_stage FROM `prj_requisition` x, `prj_req_approval` y WHERE x.`id` = '$main_id'  AND x.`status` = '1' AND x.unique_id=y.unique_id");
      $fetch = mysqli_fetch_object($sql_fetch);
      $reqno=$fetch->reqno;
      $req_date=$fetch->req_date;
      $placed_by=$fetch->placed_by;
      $approve=$fetch->approve;
      $stage_no1=$fetch->current_stage;
      $sub_prj_id = $fetch->sp_id;
     
      $approver_id = $creator;
      $notificationmsg = "Office Requisition For Project: ". $prj_nm. " and Sub project: ".$sub_prjnm." Req No:". $reqno. " and Req date:".$req_date." is Rejected by:".$_SESSION['ERP_SESS_FULLNAME'];

      //sendWfnotification($con,$notificationmsg,$main_id,"Office Requisition ",$reqno,'',$approver_id,$page_url,$sessionid);
      saveNotice($con, $main_id, "Office Requisition", "", $page_url, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
      
      echo 1;
    }else{
      echo 2;
    }

  }
  //- for Hold
  if($action=="hold_btn"){
    //print_r($_POST); exit;
    $main_id = $_POST['main_id'];
    $unique_id = $_POST['unique_id'];
    $stage_no = $_POST['stage_no'];
    $apvl_status = $_POST['apvl_status'];
    $menuid = $_POST['menuid'];
    $creator = $_POST['creator'];
    $msg = $_POST['hold_msg'];
    $project_id = $_POST['project_id'];
    $prj_nm = $_POST['prj_nm'];
    $sub_prjnm = $_POST['sub_prjnm'];

    $histrytable = "prj_req_aprrove"; //- history table
    $history_fornid = "prjm_id"; //- history table foreign id 
    //$maintbl_id = $main_id; // - main table id
    $histry_apvlid = "approve_by"; //= history table id
    $histry_act_status = 'status'; //= history table
    $histry_remrk = "approve_status"; //history table

    $deptid = getdeptid($con, $creator); //=department id
    $cashstatus = Checkcashstatus($con, $menuid); //  financial cash statuse 

    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    /*if ($cashstatus == '0') {
      $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
      $getstage_details = mysqli_fetch_object($approval_sqrydtls);
      $appro_stage_no = $getstage_details->stage_no; //= get approval stage number 
    }*/
    $remarks = 'Hold'; // Get Dynamic Remark
    $cust_status =4;
    $apprvstageno=$stage_no;

    $appupd = mysqli_query($con,"UPDATE `prj_req_approval` SET `approve` = '$cust_status', `approved_by` = '$sessionid', `approval_date` = '$approve_date' WHERE `unique_id` =".$unique_id);

    $squeryl = mysqli_query($con,"INSERT INTO `prj_req_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`,`approve_status`,`apprvstage_no`,`ip_address`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$cust_status','$remarks','$apprvstageno','$ip_address')");

    //$squery2 = mysqli_query($con,"UPDATE FROM `prj_requisition_sites` SET `status` = '1' WHERE `unique_id` = '$unique_id'"); //- old
    //$squery3 = mysqli_query($con,"UPDATE FROM `prj_requisition` SET `status` = '2' WHERE `unique_id` = '$getid'"); // -old
    //$squeryl4 = mysqli_query($con,"UPDATE FROM `prj_requisition_bom` SET `status` = '2' WHERE `unique_id` = '$getid'"); //- old

    $squery2 = mysqli_query($con,"UPDATE FROM `prj_requisition_sites` SET `status` = '$cust_status' WHERE `unique_id` = '$unique_id'");
    $squery3 = mysqli_query($con,"UPDATE FROM `prj_requisition` SET `status` = '$cust_status' WHERE `unique_id` = '$getid'");
    $squeryl4 = mysqli_query($con,"UPDATE FROM `prj_requisition_bom` SET `status` = '$cust_status' WHERE `unique_id` = '$getid'");
    if($appupd){
      //-Notification --
      $sql_fetch = mysqli_query($con,"SELECT x.*,y.approve,y.current_stage FROM `prj_requisition` x, `prj_req_approval` y WHERE x.`id` = $main_id  AND x.`status` = '1' AND x.unique_id=y.unique_id");
      $fetch = mysqli_fetch_object($sql_fetch);
      $reqno=$fetch->reqno;
      $req_date=$fetch->req_date;
      $placed_by=$fetch->placed_by;
      $approve=$fetch->approve;
      $stage_no1=$fetch->current_stage;
      $sub_prj_id = $fetch->sp_id;
     
      $approver_id = $creator;
      $notificationmsg = "Office Requisition For Project: ". $prj_nm. " and Sub project: ".$sub_prjnm." Req No:". $reqno. " and Req date:".$req_date." is Hold by:".$_SESSION['ERP_SESS_FULLNAME'];

      //sendWfnotification($con,$notificationmsg,$main_id,"Office Requisition ",$reqno,'',$approver_id,$page_url,$sessionid);
      saveNotice($con, $main_id, "Office Requisition", "", $page_url, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
      
      echo 1;
    }else{
      echo 2;
    }

  }
?>