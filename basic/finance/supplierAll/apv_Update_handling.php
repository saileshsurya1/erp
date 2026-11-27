<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
//======================================================================================
# Module Name: Finance Module
# Page Name: SHMRN Supplier invocie Entry Form . By Sreedhar Panigrahi
# About Page: This page is used for SHMRN Supplier invoice entry Form php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 19-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 03-10-2024 
# Database Tables: transport_actn_history,transport_details,transport_entry
//======================================================================================
$createdDate = date('Y-m-d');
$datetime = new DateTime();
$createdDateTime = $datetime->format('Y-m-d H:i:s'); // Format the DateTime object
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
$sessionid = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];
$msg = '';
$url = "finance/supplierAll/Short_supply_supplier_entrylist.php";
$menuid = getMenuById($con, $url);
$sessioniddeptid = getdeptid($con, $sessionid);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'ApproveSubmit') {

    $required_fields = [
        'invNum' => 'invNum',
        'InvCreator' => 'InvCreator',
        'status' => 'status',
        'stageNo' => 'stageNo',
        'supInvId' => 'supInvId',
        // 'project' => 'project',
        // 'subproj' => 'subproj',
        'totalInvAmount' => 'totalInvAmount',
        'smrnID' => 'smrnID',
    ];

    // Validate required fields
    foreach ($required_fields as $field => $description) {
        if (!isset($_POST[$field]) || $_POST[$field] === '') {
            echo json_encode(['status' => 'error', 'message' => "$description is missing in form submission."]);
            exit();
        }
    }

    // Sanitize inputs
    $invNum = mysqli_real_escape_string($con, $_POST['invNum']);
    $InvCreator = $_POST['InvCreator'];
    $status =  $_POST['status'];
    $stageNo =  $_POST['stageNo'];
    $supInvId =  $_POST['supInvId']; // main table main id
    $project = $_POST['project'];
    $subproj = $_POST['subproj'];
    $totalInvAmount = $_POST['totalInvAmount'];
    $smrnID = $_POST['smrnID'];
    $ParentMRNsInvId = $_POST['ParentMRNsInvId'];
    $parentMRNid = $_POST['parentMRNid'];
    $descp = mysqli_real_escape_string($con, $_POST['appr_msg']);

    $InvCreatordeptid = getdeptid($con, $InvCreator);

    mysqli_begin_transaction($con);
    try {
        // Check cash status


        $main_table = "fin_inv_proc_supplier_SHMRN";
        $details_table = "fin_inv_proc_supplier_history_shmrn";
        $approve = "status";
        $refidcol = "shmrn_inv_id"; // parent id coulmn name in approval details table
        $approvercol = "created_by"; // approved by column name in approval details table

        $resultdatas = getapprovaldetails($con, $menuid, $stageNo, $totalInvAmount, $supInvId, $status, $details_table, $refidcol, $approvercol, $approve);
        $nstatus = $resultdatas[0]; //status  for main table
        $custage = $resultdatas[1]; // stage no for main table
        $apstatus = $resultdatas[2]; //status for history table
        $remark = $resultdatas[3]; //remark for history table
        $apprvstageno = $resultdatas[4]; //stage no for history table


        // Validate the current status to prevent multiple submissions  // The below section need to update and i will create a Function for this it will be useable all
        // $sqlCheck = mysqli_query($con, "SELECT stageNo,status,created_by FROM fin_inv_proc_supplier_history_shmrn WHERE shmrn_inv_id='$supInvId'");
        // if (!$sqlCheck) throw new Exception(mysqli_error($con));

        // $row = mysqli_fetch_object($sqlCheck);
        // if ($row->status == $presentStatus && $row->stageNo == $updatestage_no && $row->created_by == $sessionid) {
        //     throw new Exception('Unable to process your request! Multiple submission not allowed.');
        // }

        // Update status and stage
        $querydt = mysqli_query($con, "UPDATE fin_inv_proc_supplier_SHMRN SET status='$nstatus', stageNo='$custage' WHERE id='$supInvId'");
        if (!$querydt) throw new Exception(mysqli_error($con));
        
        $hisquery = mysqli_query($con, "INSERT INTO `fin_inv_proc_supplier_history_shmrn`(`shmrn_inv_id`, `stageNo`, `status`, `remark`, `descp`, `created_by`, `created_dt`,`ip_address`) VALUES ($supInvId,$apprvstageno,$apstatus,'$remark','$descp',$sessionid,'$createdDateTime','$user_ip')");
        if (!$hisquery) throw new Exception(mysqli_error($con));

        // Send notifications
        if ($nstatus == '1') {
            $notificationmsg = "Short Supply Supplier Invoice  Having Request number : $invNum is Final approved by: $Sessionname.";
            saveNotice($con, $supInvId, 'Short Supply Supplier Invoice', '', "finance/supplierAll/supplier_InvView_shmrn.php?smrn=$smrnID&parentMRN=$ParentMRNsInvId", '', $notificationmsg, $InvCreator, $sessionid, $createdDateTime);
        } else {
            $gettable = 'fin_inv_proc_supplier_history_shmrn'; //refference table
            $colfield1 = 'shmrn_inv_id'; //refference table  ref_id column name
            $colfield2 = 'created_by'; //reffernece tbale column name
            $colfield3 = 'status'; //reffernce table status column name
            $stagenmHistrytble = 'stageNo';
            $approver = checkbutton($con, $menuid, $custage, $nstatus, $project, $subproj, $InvCreatordeptid, $totalInvAmount, $gettable, $colfield1, $supInvId, $colfield2, $colfield3, $InvCreator, $stagenmHistrytble);

            $approverarray = strpos($approver, ',') !== false ? array_map('trim', explode(',', $approver)) : [trim($approver)];
            foreach ($approverarray as $approverValue) {
                $notificationmsg = "Short Supply Supplier Invoice  Having Request number " . $invNum . "is Approved by " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending For Verification from  your side";
                saveNotice($con, $supInvId, 'Short Supply Supplier Invoice', '', "finance/supplierAll/supplier_InvView_shmrn.php?smrn=$smrnID&parentMRN=$parentMRNid", '', $notificationmsg, $approverValue,  $sessionid, $createdDateTime);
            }
        }

        mysqli_commit($con);
        echo json_encode(['status' => 'success', 'message' => 'Short Supply Supplier Invoice approved successfully.']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(['status' => 'error', 'message' => 'Approval process failed: ' . $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'CancelSubmit') {
    $required_fields = [
        'invNum' => 'invNum',
        'InvCreator' => 'InvCreator',
        'status' => 'status',
        'stageNo' => 'stageNo',
        'supInvId' => 'supInvId',
        // 'project' => 'project',
        // 'subproj' => 'subproj',
        'totalInvAmount' => 'totalInvAmount',
        'smrnID' => 'smrnID',
    ];

    // Validate required fields
    foreach ($required_fields as $field => $description) {
        if (!isset($_POST[$field]) || $_POST[$field] === '') {
            echo json_encode(['status' => 'error', 'message' => "$description is missing in form submission."]);
            exit();
        }
    }

    // Sanitize inputs
    $invNum = mysqli_real_escape_string($con, $_POST['invNum']);
    $InvCreator = $_POST['InvCreator'];
    $status =  $_POST['status'];
    $stageNo =  $_POST['stageNo'];
    $supInvId =  $_POST['supInvId']; // main table main id
    $project = $_POST['project'];
    $subproj = $_POST['subproj'];
    $totalInvAmount = $_POST['totalInvAmount'];
    $smrnID = $_POST['smrnID'];
    $ParentMRNsInvId = $_POST['ParentMRNsInvId'];
    $parentMRNid = $_POST['parentMRNid'];
    $descp = mysqli_real_escape_string($con, $_POST['cancel_rf']);

    $InvCreatordeptid = getdeptid($con, $InvCreator);

    mysqli_begin_transaction($con);
    try {

        // Get approval details
        $remarks = "Rejected";
        $stsDetails = 'Rejected By: ' . $_SESSION['ERP_SESS_FULLNAME'];
        $presentStatus = 6; // Assuming 6 represents "Cancelled"
        $updatestage_no = $stageNo;

        // Validate the current status to prevent multiple submissions

        // Update status and stage
        $querydt = mysqli_query($con, "UPDATE fin_inv_proc_supplier_SHMRN SET status='$presentStatus', stageNo='$updatestage_no' WHERE id='$supInvId'");
        if (!$querydt) throw new Exception(mysqli_error($con));
        
        $querydt = mysqli_query($con, "UPDATE `prj_smrn` SET `is_supplier_assign_smrn`='0' WHERE id='$smrnID'");
        if (!$querydt) throw new Exception(mysqli_error($con));


        $stsDetails = 'Rejected By : ' . $_SESSION['ERP_SESS_FULLNAME'];

        $hisquery = mysqli_query($con, "INSERT INTO `fin_inv_proc_supplier_history_shmrn`(`shmrn_inv_id`, `stageNo`, `status`, `remark`, `descp`, `created_by`, `created_dt`,`ip_address`) VALUES ($supInvId,$updatestage_no,$presentStatus,'Rejected','$descp',$sessionid,'$createdDateTime','$user_ip')");
        if (!$hisquery) throw new Exception(mysqli_error($con));
        
        

        $notificationmsg = "Short supply Supplier invoice Request number : $invNum is Rejcted by: $Sessionname.";
        saveNotice($con, $supInvId, 'Short Supply Supplier Invoice', '', "finance/supplierAll/supplier_InvView_shmrn.php?smrn=$smrnID&parentMRN=$parentMRNid", '', $notificationmsg, $InvCreator, $sessionid, $createdDateTime);


        mysqli_commit($con);
        echo json_encode(['status' => 'success', 'message' => 'Short Supply Supplier Invoice Rejected successfully.']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(['status' => 'error', 'message' => 'Approval process failed: ' . $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'RecheckSubmit') {

    $required_fields = [
        'invNum' => 'invNum',
        'InvCreator' => 'InvCreator',
        'status' => 'status',
        'stageNo' => 'stageNo',
        'supInvId' => 'supInvId',
        // 'project' => 'project',
        // 'subproj' => 'subproj',
        'totalInvAmount' => 'totalInvAmount',
        'smrnID' => 'smrnID',
    ];

    // Validate required fields
    foreach ($required_fields as $field => $description) {
        if (!isset($_POST[$field]) || $_POST[$field] === '') {
            echo json_encode(['status' => 'error', 'message' => "$description is missing in form submission."]);
            exit();
        }
    }

    // Sanitize inputs
    $invNum = mysqli_real_escape_string($con, $_POST['invNum']);
    $InvCreator = $_POST['InvCreator'];
    $status =  $_POST['status'];
    $stageNo =  $_POST['stageNo'];
    $supInvId =  $_POST['supInvId']; // main table main id
    $project = $_POST['project'];
    $subproj = $_POST['subproj'];
    $totalInvAmount = $_POST['totalInvAmount'];
    $smrnID = $_POST['smrnID'];
    $ParentMRNsInvId = $_POST['ParentMRNsInvId'];
    $parentMRNid = $_POST['parentMRNid'];
    $descp = mysqli_real_escape_string($con, $_POST['rechk_msg']);

    $InvCreatordeptid = getdeptid($con, $InvCreator);


    mysqli_begin_transaction($con);
    try {
        // Get approval details
        $remarks = "Rechecked";
        $stsDetails = 'Rechecked By: ' . $_SESSION['ERP_SESS_FULLNAME'];
        $presentStatus = 3; // Assuming 6 represents "Cancelled"
        $updatestage_no = $stageNo;

        // Validate the current status to prevent multiple submissions
        $querydt = mysqli_query($con, "UPDATE fin_inv_proc_supplier_SHMRN SET status='$presentStatus', stageNo='$updatestage_no' WHERE id='$supInvId'");
        if (!$querydt) throw new Exception(mysqli_error($con));


        $hisquery = mysqli_query($con, "INSERT INTO `fin_inv_proc_supplier_history_shmrn`(`shmrn_inv_id`, `stageNo`, `status`, `remark`, `descp`, `created_by`, `created_dt`,`ip_address`) VALUES ($supInvId,$updatestage_no,$presentStatus,'Rechecked','$descp',$sessionid,'$createdDateTime','$user_ip')");
        if (!$hisquery) throw new Exception(mysqli_error($con));


        $notificationmsg = "Short supply Supplier invoice Request number : $invNum is Rechecked by: $Sessionname.";
        saveNotice($con, $supInvId, 'Short Supply Supplier Invoice', '', "finance/supplierAll/supplier_InvView_shmrn.php?smrn=$smrnID&parentMRN=$parentMRNid", '', $notificationmsg, $InvCreator, $sessionid, $createdDateTime);


        mysqli_commit($con);
        echo json_encode(['status' => 'success', 'message' => 'Vendor Payment Rechecked successfully.']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(['status' => 'error', 'message' => 'Approval process failed: ' . $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'HoldSubmit') {
    $required_fields = [
        'invNum' => 'invNum',
        'InvCreator' => 'InvCreator',
        'status' => 'status',
        'stageNo' => 'stageNo',
        'supInvId' => 'supInvId',
        // 'project' => 'project',
        // 'subproj' => 'subproj',
        'totalInvAmount' => 'totalInvAmount',
        'smrnID' => 'smrnID',
    ];

    // Validate required fields
    foreach ($required_fields as $field => $description) {
        if (!isset($_POST[$field]) || $_POST[$field] === '') {
            echo json_encode(['status' => 'error', 'message' => "$description is missing in form submission."]);
            exit();
        }
    }

    // Sanitize inputs
    $invNum = mysqli_real_escape_string($con, $_POST['invNum']);
    $InvCreator = $_POST['InvCreator'];
    $status =  $_POST['status'];
    $stageNo =  $_POST['stageNo'];
    $supInvId =  $_POST['supInvId']; // main table main id
    $project = $_POST['project'];
    $subproj = $_POST['subproj'];
    $totalInvAmount = $_POST['totalInvAmount'];
    $smrnID = $_POST['smrnID'];
    $ParentMRNsInvId = $_POST['ParentMRNsInvId'];
    $parentMRNid = $_POST['parentMRNid'];
    $descp = mysqli_real_escape_string($con, $_POST['hold_msg']);

    $InvCreatordeptid = getdeptid($con, $InvCreator);


    mysqli_begin_transaction($con);
    try {

        // Get approval details
        $remarks = "Hold";
        $stsDetails = 'Hold By: ' . $_SESSION['ERP_SESS_FULLNAME'];
        $presentStatus = 4; // Assuming 6 represents "Cancelled"
        $updatestage_no = $stageNo;

        $querydt = mysqli_query($con, "UPDATE fin_inv_proc_supplier_SHMRN SET status='$presentStatus', stageNo='$updatestage_no' WHERE id='$supInvId'");
        if (!$querydt) throw new Exception(mysqli_error($con));


        $hisquery = mysqli_query($con, "INSERT INTO `fin_inv_proc_supplier_history_shmrn`(`shmrn_inv_id`, `stageNo`, `status`, `remark`, `descp`, `created_by`, `created_dt`,`ip_address`) VALUES ($supInvId,$updatestage_no,$presentStatus,'Hold','$descp',$sessionid,'$createdDateTime','$user_ip')");
        if (!$hisquery) throw new Exception(mysqli_error($con));



        $notificationmsg = "Short supply Supplier invoice Request number : $invNum is Hold by: $Sessionname.";
        saveNotice($con, $supInvId, 'Short Supply Supplier Invoice', '', "finance/supplierAll/supplier_InvView_shmrn.php?smrn=$smrnID&parentMRN=$parentMRNid", '', $notificationmsg, $InvCreator, $sessionid, $createdDateTime);


        mysqli_commit($con);
        echo json_encode(['status' => 'success', 'message' => 'Short Supply Supplier Invoice Hold successfully.']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(['status' => 'error', 'message' => 'Approval process failed: ' . $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'ReleaseSubmit') {
    $required_fields = [
        'invNum' => 'invNum',
        'InvCreator' => 'InvCreator',
        'status' => 'status',
        'stageNo' => 'stageNo',
        'supInvId' => 'supInvId',
        // 'project' => 'project',
        // 'subproj' => 'subproj',
        'totalInvAmount' => 'totalInvAmount',
        'smrnID' => 'smrnID',
    ];

    // Validate required fields
    foreach ($required_fields as $field => $description) {
        if (!isset($_POST[$field]) || $_POST[$field] === '') {
            echo json_encode(['status' => 'error', 'message' => "$description is missing in form submission."]);
            exit();
        }
    }

    // Sanitize inputs
    $invNum = mysqli_real_escape_string($con, $_POST['invNum']);
    $InvCreator = $_POST['InvCreator'];
    $status =  $_POST['status'];
    $stageNo =  $_POST['stageNo'];
    $supInvId =  $_POST['supInvId']; // main table main id
    $project = $_POST['project'];
    $subproj = $_POST['subproj'];
    $totalInvAmount = $_POST['totalInvAmount'];
    $smrnID = $_POST['smrnID'];
    $ParentMRNsInvId = $_POST['ParentMRNsInvId'];
    $parentMRNid = $_POST['parentMRNid'];
    $descp = mysqli_real_escape_string($con, $_POST['release_msg']);

    $InvCreatordeptid = getdeptid($con, $InvCreator);

    mysqli_begin_transaction($con);
    try {

        // Get approval details
        $remarks = "Released";
        $stsDetails = 'Released By: ' . $_SESSION['ERP_SESS_FULLNAME'];

        if ($stageNo == 0) {
            $updatestage_no = $stageNo;
            $presentStatus = 0;
        } else {
            $updatestage_no = $stageNo;
            $presentStatus = 2;
        }

        $querydt = mysqli_query($con, "UPDATE fin_inv_proc_supplier_SHMRN SET status='$presentStatus', stageNo='$updatestage_no' WHERE id='$supInvId'");
        if (!$querydt) throw new Exception(mysqli_error($con));


        $hisquery = mysqli_query($con, "INSERT INTO `fin_inv_proc_supplier_history_shmrn`(`shmrn_inv_id`, `stageNo`, `status`, `remark`, `descp`, `created_by`, `created_dt`,`ip_address`) VALUES ($supInvId,$updatestage_no,$presentStatus,'Released','$descp',$sessionid,'$createdDateTime','$user_ip')");
        if (!$hisquery) throw new Exception(mysqli_error($con));



        $notificationmsg = "Short supply Supplier invoice Request number : $invNum is Released by: $Sessionname.";
        saveNotice($con, $supInvId, 'Short Supply Supplier Invoice', '', "finance/supplierAll/supplier_InvView_shmrn.php?smrn=$smrnID&parentMRN=$parentMRNid", '', $notificationmsg, $InvCreator, $sessionid, $createdDateTime);


        mysqli_commit($con);
        echo json_encode(['status' => 'success', 'message' => 'Short Supply Supplier Invoice Released successfully.']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(['status' => 'error', 'message' => 'Approval process failed: ' . $e->getMessage()]);
    }
}
