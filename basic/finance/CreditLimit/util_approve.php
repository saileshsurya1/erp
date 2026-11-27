<?php require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../dbFunctions.php');
include('../../approvalmatrixfunction.php');
include_once "../../erp_reports/all_activity/function.php";

$prsnid = $_SESSION['ERP_SESS_ID'];
// $user_ip = $_SERVER['REMOTE_ADDR'];
$user_ip = isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR'];
$sessionid = $_SESSION['ERP_SESS_ID'];

// used for all activity report
$module = "Finance";
$sub_module = "Credit Limit";
$sub_sub_module = "JO Credit Limit";
$sub_sub_module2 = "Vendor Job Order Credit Limit";

$_SESSION['user_ip'] = $user_ip;
$db = new Dbfunctions($con);

if (isset($_POST['approve_submit'])) {
      $msg = $_POST['appr_msg']; // echo "<br>";
      $menuid = $_POST['menu_id']; // echo "<br>";
      $status = $_POST['status'];
      $creator = $_POST['creator'];
      $mainT_id = $_POST['mainT_id'];
      $dept_id = getdeptid($con, $creator);
      $stage_no = $_POST['stage_no'];
      $tot_stage = getTotalapprovalstage($con, $menuid);
      $created_on = date('Y-m-d H:i:s');
      $cashstatus = Checkcashstatus($con, $menuid); // to get financial statusecho "<br>";
      $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
      $getrecid = mysqli_fetch_object($recordetails);
      $parent_id = $getrecid->id;

      if ($cashstatus == '0') {
            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_sqrydtls);
            $appro_stage_no = $getstage_details->stage_no;   // get approval stage number 
            $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no); // Get Dynamic Remark
            // exit();
      }
      if ($appro_stage_no == 0) {
            $cust_status = 1;
            $updatestage_no = 11;
      } else {
            $cust_status = 2;
            $updatestage_no = $appro_stage_no;
      }
      $approve_culumn = "status";
      $main_table = "prj_credit_lmt_vndr";
      $history_table = "prj_credit_lmt_vndr_approve";

      $entry_date = date('Y-m-d H:i:s');

      if ($main_table != "" && $approve_culumn != "") {
            if ($cust_status == 1 || $cust_status == 2) {
                  $statusvalue = $cust_status;
            } else if ($cust_status == 6) {
                  $statusvalue = $cust_status;
            }

            $querydt = mysqli_query($con, "UPDATE `$main_table` SET `$approve_culumn`='$statusvalue',`stage`='$updatestage_no' WHERE id = $mainT_id");
      }

      if ($querydt) {

            $squeryl = mysqli_query($con, "INSERT INTO `$history_table`(`prjm_id`,`dtlmsg`,`sts_remark`,`approve_by`,`status`,`stage`,`approve_date`,`appv_ip`) VALUES ('$mainT_id','$msg','$remarks','$sessionid','$cust_status','$updatestage_no','$created_on', '$user_ip')");
      }
      if ($squeryl) {
            $url = "finance/CreditLimit/vw_credit_limit_req.php";
            $menuid = getMenuById($con, $url);

            $requestdetails = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_vndr` WHERE `id` = '$mainT_id'");
            $requestrecord = mysqli_fetch_object($requestdetails);
            $cust_status = $requestrecord->status;
            $created_by = $requestrecord->created_by;
            $stage_no = $requestrecord->stage;
            $deptid = getdeptid($con, $created_by);
            $creatornm =  $db->shownamefromidAlt("fullname", "mstr_emp", "id='$created_by'");
            $employeeid = getapprover($con, $menuid, $stage_no, $cust_status, '', '', $deptid, '', $created_by);
            $curent_apprver = $db->shownamefromidAlt("fullname", "mstr_emp", "id='$sessionid'");

            $sts_dtls = "Final Approval"; // put action status details
            $module_dtls = "finance/CreditLimit/vw_limit_req.php?id=" . $mainT_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);

            $notificationmsg = $created_by . "'s requested Credit Limit for Vendors Request Updated  by :  " . $curent_apprver . " and pending for Approval from your side. "; //notification msg to next apprver
            sendWfnotification($con, $notificationmsg, $mainT_id, "Credit Limit", '', '',  $employeeid, "finance/CreditLimit/vw_credit_limit_req_overall.php", $sessionid);

            $notificationmsg = "Your Credit Limit Request Updated  by :  " . $curent_apprver . ""; //notification msg to crator 
            sendWfnotification($con, $notificationmsg, '', "Credit Limit", '', '', $creator, "finance/CreditLimit/vw_credit_limit_req_overall.php", '');
?>
            <script>
                  alert("Credit Limit Request  Approved.. !!");
                  history.go(-2);
            </script>
      <?php

      } else echo 'fail';
} else if (isset($_POST['cancel_submit'])) {
      $msg = $_POST['cancel_rf']; //  echo "<br>";
      $menuid = $_POST['menu_id']; // echo "<br>";
      $status = $_POST['status'];
      $creator = $_POST['creator'];
      $mainT_id = $_POST['mainT_id'];
      $dept_id = getdeptid($con, $creator); // echo "<br>";
      $stage_no = $_POST['stage_no'];
      $tot_stage = getTotalapprovalstage($con, $menuid);
      $created_on = date('Y-m-d H:i:s');
      $sessionid = $_SESSION['ERP_SESS_ID']; // echo "<br>";
      $cashstatus = Checkcashstatus($con, $menuid);   // to get financial statusecho "<br>";
      $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
      $getrecid = mysqli_fetch_object($recordetails);
      $parent_id = $getrecid->id;
      // exit();
      if ($cashstatus == '0') {
            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1"); // echo "<br>";
            $getstage_details = mysqli_fetch_object($approval_sqrydtls);
            $appro_stage_no = $getstage_details->stage_no; // echo "<br>"; // get approval stage number 
            $remarks = 'Reject';
            // exit();
      }
      $cust_status = 6;
      $approve_culumn = "status";
      $main_table = "prj_credit_lmt_vndr";
      $history_table = "prj_credit_lmt_vndr_approve";

      $created_on = date('Y-m-d H:i:s');


      $querydt = mysqli_query($con, "UPDATE `$main_table` SET `$approve_culumn`='$cust_status',`stage`='$stage_no' WHERE id = $mainT_id");

      if ($querydt) {
            $squeryl = mysqli_query($con, "INSERT INTO `$history_table`(`prjm_id`,`dtlmsg`,`sts_remark`,`approve_by`,`status`,`stage`,`approve_date`,`appv_ip`) VALUES ('$mainT_id','$msg','$remarks','$sessionid','$cust_status','$stage_no','$created_on', '$user_ip')");
      }
      if ($squeryl) {
            $url = "finance/CreditLimit/vw_credit_limit_req.php";
            $menuid = getMenuById($con, $url);

            $requestdetails = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_vndr` WHERE `id` = '$mainT_id'");
            $requestrecord = mysqli_fetch_object($requestdetails);
            $cust_status = $requestrecord->status;
            $created_by = $requestrecord->created_by;
            $stage_no = $requestrecord->stage;
            $deptid = getdeptid($con, $created_by);
            $creatornm =  $db->shownamefromidAlt("fullname", "mstr_emp", "id='$created_by'");
            $employeeid = getapprover($con, $menuid, $stage_no, $cust_status, '', '', $deptid, '', $created_by);
            $curent_apprver = $db->shownamefromidAlt("fullname", "mstr_emp", "id='$sessionid'");
            $sts_dtls = "Rejected"; // put action status details
            $module_dtls = "finance/CreditLimit/vw_limit_req.php?id=" . $mainT_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);

            $notificationmsg = "Credit Limit Request  Cancelled  by :  " . $empnamename . ""; //notification msg
            sendWfnotification($con, $notificationmsg, '', "CREDIT LIMIT", '', '', $created_by, "finance/CreditLimit/vw_credit_limit_req_overall.php", '');
      ?>
            <script>
                  alert("PFR Report Rejected.. !!");
                  history.go(-2);
            </script>
      <?php

      } else echo 'fail';
} else {
      ?>
      <script>
            alert("Credit Limit Request  Approved.. !!");
            history.go(-2);
      </script>
<?php


}
