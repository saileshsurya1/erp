<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../../approvalmatrixfunction.php');

if(isset($_POST['action'])) {
    // Initialize variables
    $sessionid      = $_SESSION['ERP_SESS_ID']; 
    $url            = 'asset/asset_panel/procurement/procurement_list.php';
    $menuid         = mysqli_real_escape_string($con, $_POST['menu_id']);
    $message        = mysqli_real_escape_string($con, $_POST['msg']);
    $id             = mysqli_real_escape_string($con, $_POST['pr_id']);
    $approval_date  = date("Y-m-d H:i:s");
    $date           = date('Y-m-d');
    $emp_name       = $sessionid;
    $stageno        = mysqli_real_escape_string($con, $_POST['stageno']);
    $amount         = mysqli_real_escape_string($con, $_POST['amount']);
    $lpp_amount     = mysqli_real_escape_string($con, $_POST['lpp_amount']);
    $pr_no          = mysqli_real_escape_string($con, $_POST['pr_no']);
    $det_ids        = $_POST['det_id'];
    $rates          = $_POST['rate'];

    // Validate and update each detail record
    if (count($det_ids) !== count($rates)) {
        die("Error: Mismatched lengths of det_id and rate arrays.");
    }

    mysqli_begin_transaction($con);

    try {
        for ($i = 0; $i < count($det_ids); $i++) {
            $det_id = mysqli_real_escape_string($con, $det_ids[$i]);
            $rate = mysqli_real_escape_string($con, $rates[$i]);

            $sql = "UPDATE `aset_pr_detail` SET `rate`='$rate' WHERE id='$det_id'";
            $result = mysqli_query($con, $sql);

            if (!$result) {
                throw new Exception("Error updating rate for ID $det_id: " . mysqli_error($con));
            }
        }

        // Fetch approval matrix details
        $ip_addrs = $_SERVER['REMOTE_ADDR'];
        $approval_sqry  = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getapproval = mysqli_fetch_object($approval_sqry);

        if (!$getapproval) {
            throw new Exception("Error: Invalid approval matrix or menu ID.");
        }

        $parent_id = $getapproval->id;
        $financial_status = $getapproval->financial_status;
        $cash_range = $getapproval->cash_range_req;

        // Determine the next approval stage
        if ($financial_status == '0') {
            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
        } else if ($financial_status == '1' && $cash_range == '1') {
            $amount_fatch = mysqli_query($con, "SELECT * FROM fin_all_pay_request WHERE id='$id'");
            $amount_data = mysqli_fetch_object($amount_fatch);

            if (!$amount_data) {
                throw new Exception("Error: Could not fetch financial request data.");
            }

            $request_amount = $amount_data->payreq_amt;
            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
        }

        $stage_count = mysqli_num_rows($approval_sqrydtls);
        $getapproval_emp = mysqli_fetch_object($approval_sqrydtls);
        $newstage = $getapproval_emp->stage_no;

        // Fetch stage remarks
        $remarksdetails = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '$newstage'");
        $stageremarks = mysqli_fetch_object($remarksdetails);
        $stage_remarks = $stageremarks->remarks;

        // Process the approval or rejection
        if ($stage_count == 0) {
            $updstat = mysqli_query($con, "UPDATE `aset_pr` SET `stage_no` = '11', `status`='1' WHERE `id`='$id'");
            if (!$updstat) {
                throw new Exception("Error updating aset_pr: " . mysqli_error($con));
            }

            $sql = mysqli_query($con, "INSERT INTO `aset_pr_req_to`(`pr_id`, `req_to`, `req_by`, `rate`, `amount`, `total_lpp_amount`, `date`, `time`, `OLDstatus`, `status`, `stage_no`, `stage_remark`, `message`, `ip_addrs`) VALUES ('$id','$emp_name','$emp_name','','$amount','$lpp_amount', '$date','$approval_date','0','1','0','$stage_remarks','$message','$ip_addrs')");
            if (!$sql) {
                throw new Exception("Error inserting into aset_pr_req_to: " . mysqli_error($con));
            }
        } else {
            $updstat = mysqli_query($con, "UPDATE `aset_pr` SET `stage_no` = '$newstage', `status`='2' WHERE `id`='$id'");
            if (!$updstat) {
                throw new Exception("Error updating aset_pr: " . mysqli_error($con));
            }

            $sql = mysqli_query($con, "INSERT INTO `aset_pr_req_to`(`pr_id`, `req_to`, `req_by`, `rate`, `amount`, `total_lpp_amount`, `date`, `time`, `OLDstatus`, `status`, `stage_no`, `stage_remark`, `message`, `ip_addrs`) VALUES ('$id','$emp_name','$emp_name','','$amount','$lpp_amount', '$date','$approval_date','0','2','$newstage','$stage_remarks','$message','$ip_addrs')");
            if (!$sql) {
                throw new Exception("Error inserting into aset_pr_req_to: " . mysqli_error($con));
            }
        }

        mysqli_commit($con);

        // Fetch final request details and send notifications
        $vendordetails = mysqli_query($con, "SELECT * FROM `aset_pr` WHERE `id` = '$id'");
        $final_req = mysqli_fetch_object($vendordetails);

        $eqcr = "SELECT id, fullname FROM `mstr_emp` WHERE `id`='$sessionid'";
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;

        if ($final_req->status == 1) {
            $notificationmsg = "In Procurement Request with request no. $pr_no with amount $amount is approved by " . $_SESSION['ERP_SESS_FULLNAME'];
            saveNotice($con, $id, "Procurement Request", '', "asset/asset_panel/procurement/procurement_list.php?id=$id&menuid=$menuid", '', $notificationmsg, $final_req->req_by, $sessionid, $approval_date);
        } elseif ($final_req->status == 2) {
            $url = 'asset/asset_panel/procurement/procurement_list.php';
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $final_req->req_by);
            $employeeid = getapprover($con, $menuid, $newstage, $final_req->status, '', '', $deptid, '', $final_req->req_by);

            $notificationmsg = "In Procurement Request with request no. $pr_no, raised by $created_by with amount $amount, is approved by " . $_SESSION['ERP_SESS_FULLNAME'] . " and pending for approval on your side";
            saveNotice($con, $id, "Procurement Request", '', "asset/asset_panel/procurement/procurement_view.php?id=$id&menuid=$menuid", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
        }

        echo 1;
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo "Failed to execute queries: " . $e->getMessage();
    }
}



if (isset($_POST['actionrecheck'])) {
    // Initialize variables
    $sessionid      = $_SESSION['ERP_SESS_ID']; 
    $url            = 'asset/asset_panel/procurement/procurement_list.php';
    $menuid         = mysqli_real_escape_string($con, $_POST['menu_id']);
    $message        = mysqli_real_escape_string($con, $_POST['msg']);
    $id             = mysqli_real_escape_string($con, $_POST['pr_id']);
    $approval_date  = date("Y-m-d H:i:s");
    $date           = date('Y-m-d');
    $emp_name       = $sessionid;
    $stageno        = mysqli_real_escape_string($con, $_POST['stageno']);
    $amount         = mysqli_real_escape_string($con, $_POST['amount']);
    $lpp_amount     = mysqli_real_escape_string($con, $_POST['lpp_amount']);
    $pr_no          = mysqli_real_escape_string($con, $_POST['pr_no']);
    $ip_addrs       = $_SERVER['REMOTE_ADDR'];

    // Fetch the current stage number and creator details
    $check_stage_no = mysqli_query($con, "SELECT * FROM aset_pr WHERE id = '$id'");
    $stage_no_res   = mysqli_fetch_object($check_stage_no);
    $stageNo        = $stage_no_res->stage_no;
    $creator        = $stage_no_res->req_by;

    $eqcr           = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid;
    $efqcr          = mysqli_query($con, $eqcr);
    $egqcr          = mysqli_fetch_object($efqcr);

    // Start transaction
    mysqli_begin_transaction($con);
    try {
        // Update the status in aset_pr to indicate recheck
        $update_stage_no = mysqli_query($con, "UPDATE `aset_pr` SET `status`='3' WHERE id = '$id'");
        if (!$update_stage_no) {
            throw new Exception("Error updating aset_pr: " . mysqli_error($con));
        }

        // Insert recheck information into aset_pr_req_to
        $sql = mysqli_query($con, "INSERT INTO `aset_pr_req_to`(`pr_id`, `req_to`, `req_by`, `rate`, `amount`, `total_lpp_amount`, `date`, `time`, `OLDstatus`, `status`, `stage_no`, `stage_remark`, `message`, `ip_addrs`) 
                                   VALUES ('$id','$emp_name','$emp_name','','$amount','$lpp_amount', '$date','$approval_date','0','3','$stageNo','','$message','$ip_addrs')");
        if (!$sql) {
            throw new Exception("Error inserting into aset_pr_req_to: " . mysqli_error($con));
        }

        // Commit transaction
        mysqli_commit($con);

        // Fetch details for notification
        $supplierdetails = mysqli_query($con, "SELECT id,pr_id,req_by,status FROM `aset_pr_req_to` WHERE `pr_id` = '".$id."' AND `status` = '3'");
        $final_req = mysqli_fetch_object($supplierdetails);
        $last_id = $final_req->id;

        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->req_by."'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname;

        $requestbydtls = mysqli_query($con, "SELECT id,req_by FROM `aset_pr` WHERE `id`='".$id."'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->req_by;

        $eqcr = "SELECT id,fullname FROM `mstr_emp` WHERE `id`=" . $requestbyid;
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;

        // Notification message
        $notificationmsg = "In Procurement Request with request no. ".$pr_no." raised by ".$created_by." with amount ". $amount." is rechecked by ".$_SESSION['ERP_SESS_FULLNAME']."";

        // Save notification
        saveNotice($con, $last_id, "Procurement Request", '', "asset/asset_panel/procurement/procurement_appr.php?proc_type=recheck", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

        // Output success response
        echo 1;
    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($con);
        echo "Failed to execute queries: " . $e->getMessage();
    }
}


if(isset($_POST['actioncancel'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/procurement/procurement_list.php';
  $menuid         = mysqli_real_escape_string($con, $_POST['menu_id']);
  $message        = mysqli_real_escape_string($con, $_POST['msg']);
  $id             = mysqli_real_escape_string($con, $_POST['pr_id']);
  $approval_date  = date("Y-m-d H:i:s");
  $date           = date('Y-m-d');
  $emp_name       = $sessionid;
  $stageno        = mysqli_real_escape_string($con, $_POST['stageno']);
  $amount         = mysqli_real_escape_string($con, $_POST['amount']);
  $lpp_amount     = mysqli_real_escape_string($con, $_POST['lpp_amount']);
  $pr_no          = mysqli_real_escape_string($con, $_POST['pr_no']);
  $ip_addrs       = $_SERVER['REMOTE_ADDR'];

  // Retrieve current stage number and request creator
    $check_stage_no = mysqli_query($con, "SELECT * FROM aset_pr WHERE id = '$id'");
    $stage_no_res   = mysqli_fetch_object($check_stage_no);
    $stageNo        = $stage_no_res->stage_no;
    $creator        = $stage_no_res->req_by;

    // Retrieve the employee information
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id` = ".$sessionid;
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);

  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_pr WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage_no;
  $creator        = $stage_no_res->req_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  
  // Start transaction
  mysqli_begin_transaction($con);
  try {
  $update_stage_no = mysqli_query($con, "UPDATE `aset_pr` SET  `status`='6' WHERE id = '$id'");
  if (!$update_stage_no) {
    throw new Exception("Error updating aset_pr: " . mysqli_error($con));
  }
  // Insert the hold action into `aset_pr_req_to`
  $sql = mysqli_query($con, "INSERT INTO `aset_pr_req_to`(`pr_id`, `req_to`, `req_by`, `rate`, `amount`, `total_lpp_amount`, `date`, `time`, `OLDstatus`, `status`, `stage_no`, `stage_remark`, `message`,`ip_addrs`) VALUES ('$id','$emp_name','$emp_name','','$amount','$lpp_amount', '$date','$approval_date','0','6','$stageNo','','$message','$ip_addrs')");
  
  if (!$sql) {
            throw new Exception("Error inserting into aset_pr_req_to: " . mysqli_error($con));
        }

        // Commit transaction
        mysqli_commit($con);

        // Fetch the request details to create a notification
    $supplierdetails = mysqli_query($con, "SELECT id,pr_id,req_by,status FROM `aset_pr_req_to` WHERE `pr_id` = '".$id."' AND `status` = '6'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->req_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT id,req_by FROM `aset_pr` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->req_by;//created by this person
    $eqcr = "SELECT id,fullname FROM `mstr_emp` WHERE `id`=" . $requestbyid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

    $notificationmsg = "In Procurement Request with request no. ".$pr_no." is raised by ".$created_by." with amount ". $amount." is Cancelled by ".$_SESSION['ERP_SESS_FULLNAME']."";

     saveNotice($con, $last_id,"Procurement Request", '', "asset/asset_panel/procurement/procurement_list.php", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
    
    echo 1;
    }catch (Exception $e) {
        mysqli_rollback($con);
        echo "Failed to execute queries: " . $e->getMessage();
    } 
}
if(isset($_POST['actionhold'])) {
    $sessionid      = $_SESSION['ERP_SESS_ID']; 
    $url            = 'asset/asset_panel/procurement/procurement_list.php';
    $menuid         = mysqli_real_escape_string($con, $_POST['menu_id']);
    $message        = mysqli_real_escape_string($con, $_POST['msg']);
    $id             = mysqli_real_escape_string($con, $_POST['pr_id']);
    $approval_date  = date("Y-m-d H:i:s");
    $date           = date('Y-m-d');
    $emp_name       = $sessionid;
    $stageno        = mysqli_real_escape_string($con, $_POST['stageno']);
    $amount         = mysqli_real_escape_string($con, $_POST['amount']);
    $lpp_amount     = mysqli_real_escape_string($con, $_POST['lpp_amount']);
    $pr_no          = mysqli_real_escape_string($con, $_POST['pr_no']);
    $ip_addrs       = $_SERVER['REMOTE_ADDR'];

    // Retrieve current stage number and request creator
    $check_stage_no = mysqli_query($con, "SELECT * FROM aset_pr WHERE id = '$id'");
    $stage_no_res   = mysqli_fetch_object($check_stage_no);
    $stageNo        = $stage_no_res->stage_no;
    $creator        = $stage_no_res->req_by;

    // Retrieve the employee information
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id` = ".$sessionid;
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);

    // Start transaction
    mysqli_begin_transaction($con);

    try {
        // Update the status of the procurement request
        $update_stage_no = mysqli_query($con, "UPDATE `aset_pr` SET `status`='4' WHERE id = '$id'");
        if (!$update_stage_no) {
            throw new Exception("Error updating aset_pr: " . mysqli_error($con));
        }

        // Insert the hold action into `aset_pr_req_to`
        $sql = mysqli_query($con, "INSERT INTO `aset_pr_req_to` (`pr_id`, `req_to`, `req_by`, `rate`, `amount`, `total_lpp_amount`, `date`, `time`, `OLDstatus`, `status`, `stage_no`, `stage_remark`, `message`, `ip_addrs`) 
                                   VALUES ('$id', '$emp_name', '$emp_name', '', '$amount', '$lpp_amount', '$date', '$approval_date', '0', '4', '$stageNo', '', '$message', '$ip_addrs')");
        if (!$sql) {
            throw new Exception("Error inserting into aset_pr_req_to: " . mysqli_error($con));
        }

        // Commit transaction
        mysqli_commit($con);

        // Fetch the request details to create a notification
        $supplierdetails = mysqli_query($con, "SELECT id, pr_id, req_by, status FROM `aset_pr_req_to` WHERE `pr_id` = '$id' AND `status` = '4'");
        $final_req = mysqli_fetch_object($supplierdetails);
        $last_id = $final_req->id;

        // Get the request creator's details
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->req_by."'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname;

        $requestbydtls = mysqli_query($con, "SELECT id, req_by FROM `aset_pr` WHERE `id`='$id'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->req_by;

        $eqcr = "SELECT id, fullname FROM `mstr_emp` WHERE `id` = " . $requestbyid;
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;

        // Create notification message
        $notificationmsg = "In Procurement Request with request no. ".$pr_no." is raised by ".$created_by." with amount ".$amount." is put on hold by ".$_SESSION['ERP_SESS_FULLNAME']."";

        // Save the notification
        saveNotice($con, $last_id, "Procurement Request", '', "asset/asset_panel/procurement/procurement_list.php", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

        echo 1;

    } catch (Exception $e) {
        // Rollback the transaction in case of an error
        mysqli_rollback($con);
        echo "Failed to execute queries: " . $e->getMessage();
    }
}

?>