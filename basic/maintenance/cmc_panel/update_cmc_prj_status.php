<?php 
session_start();
require_once('../../config.php'); 
include_once('../../workflownotif.php');
require_once('../../approvalmatrixfunction.php'); 

//print_r($_POST);

$prsnid = $_SESSION['ERP_SESS_ID'];

if(isset($_POST['approve'])){
  $status1 = $_REQUEST['approve_status'];
  $stage_no = $_REQUEST['stage_no'];
  //$new_stage = $stage_no + 1 ;
  $getid = $_REQUEST['maintableid'];
  $menuid = $_REQUEST['menuid'];
  $dept_id = $_REQUEST['dept_id'];
  $p_id = $_REQUEST['p_id'];
  $s_id = $_REQUEST['s_id'];
  $habitat = $_REQUEST['habitat'];
  $approve_date = date('Y-m-d H:i:s');
  $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);  // Reason from textarea



  $cashstatus = Checkcashstatus($con, $menuid); //  financial cash statuse 

    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
      // echo "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no ='" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1"; exit;
      $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
      $getstage_details = mysqli_fetch_object($approval_sqrydtls);
      $appro_stage_no = $getstage_details->stage_no; //= get approval stage number 
      $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no); // Get Dynamic Remark
        
    }
    if ($appro_stage_no == 0) {
      $cust_status = 1;
      $new_stage = $stage_no + 1 ;
    } else {
      $cust_status = 2;
      $new_stage = $appro_stage_no;
    }


      $total_stage=getTotalapprovalstage($con,$menuid);

    
     $sqls=mysqli_query($con,"SELECT * FROM main_prj_add where id=$getid");
     $data=mysqli_fetch_object($sqls);
   //   echo "UPDATE `main_prj_add` SET approve_status='$cust_status',stage_no = '$new_stage' WHERE id='$getid'"; exit;
     mysqli_query($con,"UPDATE `main_prj_add` SET approve_status='$cust_status',stage_no = '$new_stage' WHERE id='$getid'");
     
    $squeryl = mysqli_query($con,"INSERT INTO `main_cmc_approval`(`prjm_id`,`dtlmsg`,`approve_by`,`stage_no`,`approve_date`,`status`,`remarks`) VALUES ('$getid','$dtls_msg','$prsnid','$new_stage','$approve_date','$cust_status','$remarks')");

    $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
         $efq=mysqli_fetch_object($eq);
         $prj_name=$efq->pname;

         $amount = "";
         $apprv_id = $data->create_by;
         $created_id = $prsnid ;
         $msg = "This ". $habitat . " Request is Approved by  ".$_SESSION['ERP_SESS_FULLNAME'] ." for ". $prj_name;
         $last_id = mysqli_insert_id($con);

         $page_url = "maintenance/cmc_panel/main_prj.php";
         $q=sendWfnotification($con,$msg,$last_id,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);
         
         if(isset($_GET['ex']))
      {
       echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
        //echo('hi');
     echo '<script>location.href="main_cmc_details.php?p_id='.$p_id.'&sub_id='.$s_id.'";</script>';

  }
  } 

  if(isset($_POST['rjct']))
{


   $status1 = $_REQUEST['approve_status'];
   $stage_no = $_REQUEST['stage_no'];
   $getid = $_REQUEST['maintableid'];
   $menuid = $_REQUEST['menuid'];
   $dept_id = $_REQUEST['dept_id'];
   $p_id = $_REQUEST['p_id'];
   $s_id = $_REQUEST['s_id'];
   $habitat = $_REQUEST['habitat'];
   $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
    $sqls=mysqli_query($con,"SELECT * FROM main_prj_add where id=$getid");
    $data=mysqli_fetch_object($sqls);
    
  $updt=mysqli_query($con,"UPDATE main_prj_add SET approve_status='6',  status= '0' WHERE id='$getid'");
   
 $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
         $efq=mysqli_fetch_object($eq);
         $prj_name=$efq->pname;
         $squeryl = mysqli_query($con,"INSERT INTO `main_cmc_approval`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`,`remarks`) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','6','Rejected')");
   // Notification send code
         $amount = "";
         $apprv_id = $data->create_by;
         $created_id = $prsnid ;
         $msg = "This ". $habitat . "Request is Rejected by  ".$_SESSION['ERP_SESS_FULLNAME'] ." for ". $prj_name;
         $last_id = mysqli_insert_id($con);
         $page_url = "maintenance/cmc_panel/main_prj.php";
         sendWfnotification($con,$msg,$last_id,"Reject Message","",$amount,$apprv_id,$page_url,$created_id);
         if(isset($_GET['ex']))
      {
       echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
         echo '<script>location.href="main_cmc_details.php?p_id='.$p_id.'&sub_id='.$s_id.'";</script>';
  }
}
?>