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
# Page Name: Transport invocie Entry Form . By Sreedhar Panigrahi
# About Page: This page is used for Tranport invoice entry Form php pagination.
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
$url = "finance/AdjustmentAll/adjustmentEntList.php";
$menuid = getMenuById($con, $url);
$sessioniddeptid = getdeptid($con, $sessionid);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'NewInvEntry') {

    // Initialize variables
    $doaction = '';
    $orgs = $_POST['orgs'];
    $dbet_tot = $_POST['dbet_tot'];
    $crdt_total = $_POST['crdt_total'];
    if ($dbet_tot == $crdt_total) {
        $invoice_Value = $dbet_tot;
    } else {
        throw new Exception('Debit Amount And Credit Amount miss match: ');
    }
    $invoiceDate = date('Y-m-d', strtotime($_POST['invDate']));
    $descpp = mysqli_real_escape_string($con, $_POST['descpp']);
    $prjName = mysqli_real_escape_string($con, $_POST['prjName']);
    $sprjName = mysqli_real_escape_string($con, $_POST['sprjName']);
    $file_name = $_FILES['attchfile']['name'];


    $uniqueNumber = uniqid(rand(10000000, 999999999), true);
    $uniqueNumber = str_replace('.', '', $uniqueNumber);
    $random = substr($uniqueNumber, 0, 12);

    $uniqNumber2_4_hisTbl = (int)(microtime(true) * 1000) + mt_rand(1000, 9999);
    $stageNo = $status = 0;
    // Start the transaction
    mysqli_begin_transaction($con);

    try {
        // $mainTablequery = mysqli_query($con, "INSERT INTO adjustment_entry (entry_date,org_id,enterby,manualdate,empcode,status,stageNo,InvAmount,uniqid,MapCulmn) VALUES ('$createdDate','$orgs','$Sessionname','$invoiceDate','$sessionid','$status','$stageNo','$invoice_Value','$random','$uniqNumber2_4_hisTbl')");    //  This code is updated as in old Entry form as per the table column name wrongly added so as in new also we have to do that wrong type.#15-01-2025

        // entry_date    =======  This Acutal Invoice date as per the Old Entries Data
        // manualdate   ========  This is the present date as on the invoice Submission. 
        $mainTablequery = mysqli_query($con, "INSERT INTO adjustment_entry (entry_date,prjId,sprjId,org_id,enterby,manualdate,empcode,status,stageNo,InvAmount,uniqid,MapCulmn,descp) VALUES ('$invoiceDate','$prjName','$sprjName','$orgs','$Sessionname','$createdDate','$sessionid','$status','$stageNo','$invoice_Value','$random','$uniqNumber2_4_hisTbl','$descpp')");

        if (!$mainTablequery) {
            throw new Exception('Error inserting into transport_entry: ' . mysqli_error($con));
        }

        $adjustment_entID = mysqli_insert_id($con);
        $nextadjcnt = $adjustment_entID + 1;
        $adj_no = "AE" . sprintf('%08d', $nextadjcnt);
        $adjupdtqry = mysqli_query($con, "UPDATE adjustment_entry SET adj_no='$adj_no'WHERE id='$adjustment_entID'");
        if (!$adjupdtqry) {
            throw new Exception('Error inserting into transport_details: ' . mysqli_error($con));
        }

        // Insert into `transport_details` table
        for ($i = 0; $i < count($_POST['dbcd']); $i++) {


            if (isset($_POST['dbcd'][$i])) {
                $TransctionType = mysqli_real_escape_string($con, $_POST['dbcd'][$i]); // debit/credit
            } else {
                $TransctionType = "";
            }
            if (isset($_POST['ityp'][$i])) {
                $inv_typ = mysqli_real_escape_string($con, $_POST['ityp'][$i]); // particular
            } else {
                $inv_typ = "";
            }
            if (isset($_POST['nm'][$i])) {
                $nm = mysqli_real_escape_string($con, $_POST['nm'][$i]); // head name
            } else {
                $nm = "";
            }
            if (isset($_POST['dbetAmount'][$i])) {
                $dbAmountRow = mysqli_real_escape_string($con, $_POST['dbetAmount'][$i]);
            } else {
                $dbAmountRow = NULL;
            }
            if (isset($_POST['crdtAmount'][$i])) {
                $crdAmountRow = mysqli_real_escape_string($con, $_POST['crdtAmount'][$i]);
            } else {
                $crdAmountRow = NULL;
            }
            if (isset($_POST['trans_for'][$i])) {
                $trans_for = mysqli_real_escape_string($con, $_POST['trans_for'][$i]);
            } else {
                $trans_for = NULL;
            }
            if (isset($_POST['prj'][$i])) {
                $prj = mysqli_real_escape_string($con, $_POST['prj'][$i]);
            } else {
                $prj = NULL;
            }
            if (isset($_POST['subprj'][$i])) {
                $subprj = mysqli_real_escape_string($con, $_POST['subprj'][$i]);
            } else {
                $subprj = NULL;
            }
            if (isset($_POST['unit'][$i])) {
                $unit = mysqli_real_escape_string($con, $_POST['unit'][$i]);
            } else {
                $unit = NULL;
            }

            if ($TransctionType == 1) {
                $detailsTableQuery = mysqli_query($con, "INSERT INTO `adjustment_entry_details` (adj_id, uniqid, dc_typ, inv_typ, nm, trans_for, prj, subprj, unit, dbt, dt, created_by) VALUES ('$adjustment_entID', '$random', '$TransctionType', '$inv_typ', '$nm', '$trans_for', '$prj', '$subprj', '$unit', '$dbAmountRow', '$createdDate', '$sessionid')");
                if (!$detailsTableQuery) {
                    throw new Exception('Error inserting into adjustment_entry_details: ' . mysqli_error($con));
                }
            } else if ($TransctionType == 2) {
                $detailsTableQuery = mysqli_query($con, "INSERT INTO `adjustment_entry_details` (adj_id, uniqid, dc_typ, inv_typ, nm, trans_for, prj, subprj, unit, crdt, dt, created_by) VALUES ('$adjustment_entID', '$random', '$TransctionType', '$inv_typ', '$nm', '$trans_for', '$prj', '$subprj', '$unit', '$crdAmountRow', '$createdDate', '$sessionid')");
                if (!$detailsTableQuery) {
                    throw new Exception('Error inserting into adjustment_entry_details: ' . mysqli_error($con));
                }
            }
        }

        // File upload handling
        $file_tmp = $_FILES['attchfile']['tmp_name'];
        $file_name = $_FILES['attchfile']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Allowed extensions
        $extensions = array("jpeg", "jpg", "pjpeg", "pjp", "png", "pdf", "doc", "docx", "xls", "xlsx", "csv", "xlsm", "xltm", "xlam", "ods");

        if (!in_array($file_ext, $extensions)) {
            throw new Exception('Invalid file extension.');
        }

        if ($_FILES['attchfile']['size'] > 8242880) { // 8 MB limit
            throw new Exception('File size exceeds the limit.');
        }

        // Ensure the directory exists
        $uploadDir = "../adjustment_voucher_upload/" . $adjustment_entID;
        if (!file_exists($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true)) {
                throw new Exception('Failed to create directory: ' . $uploadDir);
            }
        }

        // Rename file (timestamp + random string)
        $newFileName = time() . '_' . uniqid() . '.' . $file_ext;
        $pth = "adjustment_voucher_upload/" . $adjustment_entID . "/" . $newFileName;
        $pthtouplod = $uploadDir . "/" . $newFileName;

        // Move file with error handling
        if (!move_uploaded_file($file_tmp, $pthtouplod)) {
            if (!is_writable(dirname($pthtouplod))) {
                throw new Exception('Upload directory is not writable: ' . dirname($pthtouplod));
            }
            if (!is_uploaded_file($file_tmp)) {
                throw new Exception('The file was not uploaded via HTTP POST.');
            }
            throw new Exception('Failed to upload file. Temp file: ' . $file_tmp . ', Destination: ' . $pthtouplod);
        }

        // Secure the file path before inserting into the database
        $pth = mysqli_real_escape_string($con, $pth);

        $attachmentQuery = mysqli_query($con, "UPDATE adjustment_entry SET doc_path='$pth' WHERE id='$adjustment_entID'");

        if (!$attachmentQuery) {
            throw new Exception('Error updating adjustment_entry with file path: ' . mysqli_error($con));
        }

        $stsDetails = '';
        if ($status == 0 || $status == 2) {
            $stsDetails = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $sessioniddeptid, $invoice_Value, $sessionid);
        }

        // History log insertion
        $Historyquery = mysqli_query($con, "INSERT INTO `adjustment_actn_history`(`adj_id`, `status`, `stageNo`, `remark`, `statusDtls`, `descp`, `CreatedBy`, `ip_address`, `createdDt`,`MapCulmn`) VALUES ($adjustment_entID, $status, $stageNo,'Request Raised','$stsDetails', '$descpp', '$sessionid','$user_ip', '$createdDateTime','$uniqNumber2_4_hisTbl')");

        if (!$Historyquery) {
            throw new Exception('Error inserting into adjustment_actn_history: ' . mysqli_error($con));
        }
        // Commit the transaction
        mysqli_commit($con);

        $approver = getapprover($con, $menuid, $stageNo, $status, '', '', $sessioniddeptid, $invoice_Value, $sessionid);

        $approverarray = strpos($approver, ',') !== false ? array_map('trim', explode(',', $approver)) : [trim($approver)];
        foreach ($approverarray as $approverValue) {
            $notificationmsg = " Adjustment Invoice Having Request Number " . $adj_no . " Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending For Verification ";
            saveNotice($con, $adjustment_entID, 'Adjustment Invoice', '', "finance/AdjustmentAll/vw_adjustment_inv.php?id=$adjustment_entID", '', $notificationmsg, $approverValue,  $sessionid, $createdDateTime);
        }

        $doaction = 0;
        echo json_encode(['status' => 'success', 'action' => '0', 'message' => 'Invoice submitted successfully', '4DebugPurpose' => $msg]);
    } catch (Exception $e) {
        // Rollback the transaction in case of an error
        mysqli_rollback($con);
        echo json_encode(['status' => 'error', 'action' => $doaction, 'message' => $e->getMessage(), '4DebugPurpose' => $msg]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'UpdateInvEntry') {
    // Initialize variables
    $doaction = '';
    $orgs = $_POST['orgs'];
    $dbet_tot = $_POST['dbet_tot'];
    $crdt_total = $_POST['crdt_total'];

    if ($dbet_tot != $crdt_total) {
        echo json_encode(['status' => 'error', 'message' => 'Debit and Credit Amount mismatch.']);
        exit();
    }

    $invoice_Value = $dbet_tot;
    $invoiceDate = date('Y-m-d', strtotime($_POST['invDate']));
    $descpp = mysqli_real_escape_string($con, $_POST['descpp']);
    $adjustment_entID = $_POST['adjustment_entID'];
    $oldAttachment = isset($_POST['oldAttachment']) ? $_POST['oldAttachment'] : '';
    $random = substr(uniqid(rand(10000000, 999999999), true), 0, 12);
    $uniqNumber2_4_hisTbl = (int)(microtime(true) * 1000) + mt_rand(1000, 9999);
    $stageNo = 0;
    $status = 0;
    $prjName = mysqli_real_escape_string($con, $_POST['prjName']);
    $sprjName = mysqli_real_escape_string($con, $_POST['sprjName']);

    mysqli_begin_transaction($con);
    try {
        // Update main adjustment entry

        // entry_date    =======  This Acutal Invoice date as per the Old Entries Data #15-01-2025
        // manualdate   ========  This is the present date as on the invoice Submission. #15-01-2025

        // $mainTableQuery = mysqli_query($con, "UPDATE adjustment_entry SET entry_date='$createdDate', org_id='$orgs', manualdate='$invoiceDate', InvAmount='$invoice_Value', uniqid='$random', status='$status', stageNo='$stageNo', MapCulmn='$uniqNumber2_4_hisTbl' WHERE id='$adjustment_entID'");  //  This code is updated as in old Entry form as per the table column name wrongly added so as in new also we have to do that wrong type.#15-01-2025

        $mainTableQuery = mysqli_query($con, "UPDATE adjustment_entry SET entry_date='$invoiceDate', prjId='$prjName', sprjId='$sprjName', org_id='$orgs', manualdate='$createdDate', InvAmount='$invoice_Value', uniqid='$random', status='$status', stageNo='$stageNo', MapCulmn='$uniqNumber2_4_hisTbl' , updated='$createdDateTime' WHERE id='$adjustment_entID'");

        if (!$mainTableQuery) {
            throw new Exception('Error updating adjustment_entry: ' . mysqli_error($con));
        }

        // Delete old adjustment details
        if (!mysqli_query($con, "DELETE FROM adjustment_entry_details WHERE adj_id='$adjustment_entID'")) {
            throw new Exception('Error deleting adjustment_entry_details: ' . mysqli_error($con));
        }

        // Insert new details
        foreach ($_POST['dbcd'] as $i => $TransctionType) {
            // Sanitize inputs
            $TransctionType = isset($_POST['dbcd'][$i]) ? mysqli_real_escape_string($con, $_POST['dbcd'][$i]) : "";
            $inv_typ = isset($_POST['ityp'][$i]) ? mysqli_real_escape_string($con, $_POST['ityp'][$i]) : "";
            $nm = isset($_POST['nm'][$i]) ? mysqli_real_escape_string($con, $_POST['nm'][$i]) : "";
            $dbAmountRow = isset($_POST['dbetAmount'][$i]) ? mysqli_real_escape_string($con, $_POST['dbetAmount'][$i]) : NULL;
            $crdAmountRow = isset($_POST['crdtAmount'][$i]) ? mysqli_real_escape_string($con, $_POST['crdtAmount'][$i]) : NULL;
            $trans_for = isset($_POST['trans_for'][$i]) ? mysqli_real_escape_string($con, $_POST['trans_for'][$i]) : NULL;
            $prj = isset($_POST['prj'][$i]) ? mysqli_real_escape_string($con, $_POST['prj'][$i]) : NULL;
            $subprj = isset($_POST['subprj'][$i]) ? mysqli_real_escape_string($con, $_POST['subprj'][$i]) : NULL;
            $unit = isset($_POST['unit'][$i]) ? mysqli_real_escape_string($con, $_POST['unit'][$i]) : NULL;

            // Determine amount field and value
            $amountField = ($TransctionType == 1) ? 'dbt' : 'crdt';
            $amountValue = ($TransctionType == 1) ? $dbAmountRow : $crdAmountRow;

            // Handle NULL values for the amount
            $amountValueSQL = is_null($amountValue) ? "NULL" : "'" . mysqli_real_escape_string($con, $amountValue) . "'";

            // Construct and execute the query
            $detailsTableQuery = "INSERT INTO adjustment_entry_details (adj_id, uniqid, dc_typ, inv_typ, nm, trans_for, prj, subprj, unit, $amountField, dt, created_by) VALUES ('$adjustment_entID', '$random', '$TransctionType', '$inv_typ', '$nm', '$trans_for', '$prj', '$subprj', '$unit', $amountValueSQL, '$createdDate', '$sessionid')";

            if (!mysqli_query($con, $detailsTableQuery)) {
                throw new Exception('Error inserting into adjustment_entry_details: ' . mysqli_error($con));
            }
        }

        if (isset($_FILES['attchfile']['name']) && $_FILES['attchfile']['size'] > 0) { // Updated code on 23-12-2024
            $file_tmp = $_FILES['attchfile']['tmp_name'];
            $file_name = $_FILES['attchfile']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            // Allowed file extensions
            $allowedExtensions = array("jpeg", "jpg", "pjpeg", "pjp", "png", "pdf", "doc", "docx", "xls", "xlsx", "csv", "xlsm", "xltm", "xlam", "ods");

            if (!in_array($file_ext, $allowedExtensions)) {
                throw new Exception('Invalid file extension.');
            }

            if ($_FILES['attchfile']['size'] > 8242880) { // 8MB limit
                throw new Exception('File size exceeds the 5MB limit.');
            }

            // Ensure the directory exists
            $uploadDir = "../adjustment_voucher_upload/$adjustment_entID";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            // Generate unique file name (timestamp + random string)
            $new_file_name = time() . '_' . uniqid() . '.' . $file_ext;
            $pth = "adjustment_voucher_upload/$adjustment_entID/$new_file_name";
            $uploadPath = "$uploadDir/$new_file_name";

            // Move file with error handling
            if (!move_uploaded_file($file_tmp, $uploadPath)) {
                throw new Exception('File upload failed.');
            }

            // Secure file path before inserting into the database
            $pth = mysqli_real_escape_string($con, $pth);
            if (!mysqli_query($con, "UPDATE adjustment_entry SET doc_path='$pth' WHERE id='$adjustment_entID'")) {
                throw new Exception('Failed to update doc_path: ' . mysqli_error($con));
            }

            // Delete old attachment if it exists
            if (!empty($oldAttachment) && file_exists("../$oldAttachment")) {
                unlink("../$oldAttachment");
            }
        }


        // Insert into adjustment history
        if ($status == 0 || $status == 2) {
            $stsDetails = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $sessioniddeptid, $invoice_Value, $sessionid);
        }

        $mainTableQuery = mysqli_query($con, "UPDATE adjustment_actn_history SET status='94' WHERE adj_id='$adjustment_entID'");

        if (!$mainTableQuery) {
            throw new Exception('Error updating adjustment_actn_history: ' . mysqli_error($con));
        }


        $HistoryQuery = mysqli_query($con, "INSERT INTO adjustment_actn_history 
            (adj_id, status, stageNo, remark, statusDtls, descp, CreatedBy, ip_address, createdDt, MapCulmn) 
            VALUES ('$adjustment_entID', '$status', '$stageNo', 'Request Updated', '$stsDetails', '$descpp', '$sessionid', '$user_ip', '$createdDateTime', '$uniqNumber2_4_hisTbl')");

        if (!$HistoryQuery) {
            throw new Exception('Error inserting into adjustment_actn_history: ' . mysqli_error($con));
        }

        $sqlCheck = mysqli_query($con, "SELECT adj_no FROM adjustment_entry WHERE id='$adjustment_entID'");
        if (!$sqlCheck) throw new Exception(mysqli_error($con));

        $row = mysqli_fetch_object($sqlCheck);
        $adj_no = $row->adj_no;

        $approver = getapprover($con, $menuid, $stageNo, $status, '', '', $sessioniddeptid, $invoice_Value, $sessionid);

        $approverarray = strpos($approver, ',') !== false ? array_map('trim', explode(',', $approver)) : [trim($approver)];
        foreach ($approverarray as $approverValue) {
            $notificationmsg = " Adjustment Invoice Having Request Number " . $adj_no . " Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending For Verification ";
            saveNotice($con, $adjustment_entID, 'Adjustment Invoice', '', "finance/AdjustmentAll/vw_adjustment_inv.php?id=$adjustment_entID", '', $notificationmsg, $approverValue,  $sessionid, $createdDateTime);
        }


        mysqli_commit($con);
        echo json_encode(['status' => 'success', 'message' => 'Invoice updated successfully']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'ApproveSubmit') {

    $required_fields = [
        'InvCreator' => 'InvCreator',
        'status' => 'Status',
        'stageNo' => 'Stage Number',
        'adjustment_entID' => 'Adjustment Entry ID',
        'appr_msg' => 'Approver Message',
        'invno' => 'Invoice Number',
        'totalInvAmount' => 'Total Invoice Amount'
    ];

    // Validate required fields
    foreach ($required_fields as $field => $description) {
        if (!isset($_POST[$field]) || $_POST[$field] === '') {
            echo json_encode(['status' => 'error', 'message' => "$description is missing in form submission."]);
            exit();
        }
    }

    // Sanitize inputs
    $InvCreator = mysqli_real_escape_string($con, $_POST['InvCreator']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $stageNo = mysqli_real_escape_string($con, $_POST['stageNo']);
    $adjustment_entID = mysqli_real_escape_string($con, $_POST['adjustment_entID']);
    $descp = mysqli_real_escape_string($con, $_POST['appr_msg']);
    $invno = mysqli_real_escape_string($con, $_POST['invno']);
    $totalInvAmount = mysqli_real_escape_string($con, $_POST['totalInvAmount']);

    $uniqNumber2_4_hisTbl = (int)(microtime(true) * 1000) + mt_rand(1000, 9999);
    $InvCreatordeptid = getdeptid($con, $InvCreator);

    mysqli_begin_transaction($con);
    try {
        // Check cash status
        $cashstatus = Checkcashstatus($con, $menuid);

        // Get approval details
        $recordetails = mysqli_query($con, "SELECT id FROM module_approval_matrix WHERE menu_id = '$menuid'");
        if (!$recordetails) throw new Exception(mysqli_error($con));

        $getrecid = mysqli_fetch_object($recordetails);
        $parent_id = $getrecid->id;

        if ($cashstatus == '0') {
            $approval_sqrydtls = mysqli_query($con, "SELECT stage_no FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageNo' ORDER BY stage_no ASC LIMIT 1");
            if (!$approval_sqrydtls) throw new Exception(mysqli_error($con));

            if (mysqli_num_rows($approval_sqrydtls) > 0) {
                $getstage_details = mysqli_fetch_object($approval_sqrydtls);
                $appro_stage_no = $getstage_details->stage_no;
            } else {
                $appro_stage_no = 0;
            }
        }

        $presentStatus = $appro_stage_no == 0 ? 1 : 2;
        if ($appro_stage_no != 0) {
            $presentSts4Histbl = 93;
        } else {
            $presentSts4Histbl = $presentStatus;
        }
        $updatestage_no = $appro_stage_no ?: 11;

        // Validate the current status to prevent multiple submissions
        $sqlCheck = mysqli_query($con, "SELECT status, stageNo FROM adjustment_entry WHERE id='$adjustment_entID'");
        if (!$sqlCheck) throw new Exception(mysqli_error($con));

        $row = mysqli_fetch_object($sqlCheck);
        if ($row->status == $presentStatus && $row->stageNo == $updatestage_no) {
            throw new Exception('Unable to process your request! Multiple submission not allowed.');
        }

        // Update status and stage
        $querydt = mysqli_query($con, "UPDATE adjustment_entry SET status='$presentStatus', stageNo='$updatestage_no', MapCulmn='$uniqNumber2_4_hisTbl' , updated='$createdDateTime' WHERE id='$adjustment_entID'");
        if (!$querydt) throw new Exception(mysqli_error($con));

        // Insert history
        $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no);

        if ($presentStatus == 0 || $presentStatus == 2) {
            $stsDetails = payliststatuswith($con, $menuid, $updatestage_no, $presentStatus, $project, $subproj, $InvCreatordeptid, $totalInvAmount, $InvCreator);
        } else if ($presentStatus == 1) {
            $stsDetails = 'Final Approved By: ' . $_SESSION['ERP_SESS_FULLNAME'];
        }

        $hisquery = mysqli_query($con, "INSERT INTO adjustment_actn_history (adj_id, status, stageNo, remark, statusDtls, descp, CreatedBy, ip_address, createdDt, MapCulmn) VALUES ('$adjustment_entID', '$presentSts4Histbl', '$updatestage_no', '$remarks', '$stsDetails', '$descp', '$sessionid', '$user_ip', '$createdDateTime', '$uniqNumber2_4_hisTbl')");
        if (!$hisquery) throw new Exception(mysqli_error($con));

        // Send notifications
        if ($presentStatus == '1') {
            $notificationmsg = "Adjustment Invoice Having Invoice number : $invno is Final approved by: $Sessionname.";
            saveNotice($con, $adjustment_entID, 'Adjustment Invoice', '', "finance/AdjustmentAll/vw_adjustment_inv.php?id=$adjustment_entID", '', $notificationmsg, $InvCreator, $sessionid, $createdDateTime);
        } else {
            $approver = getapprover($con, $menuid, $updatestage_no, $presentStatus, '', '', $sessioniddeptid, $totalInvAmount, $sessionid);

            $approverarray = strpos($approver, ',') !== false ? array_map('trim', explode(',', $approver)) : [trim($approver)];
            foreach ($approverarray as $approverValue) {
                $notificationmsg = " Adjustment Invoice Having Request Number " . $invno . "is Approved by " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending For Verification from  your side";
                saveNotice($con, $adjustment_entID, 'Adjustment Invoice', '', "finance/AdjustmentAll/vw_adjustment_inv.php?id=$adjustment_entID", '', $notificationmsg, $approverValue,  $sessionid, $createdDateTime);
            }
        }


        mysqli_commit($con);
        echo json_encode(['status' => 'success', 'message' => 'Invoice approved successfully.']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(['status' => 'error', 'message' => 'Approval process failed: ' . $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'CancelSubmit') {

    $required_fields = [
        'InvCreator' => 'Invoice Creator',
        'stageNo' => 'Stage Number',
        'adjustment_entID' => 'Adjustment Entry ID',
        'cancel_rf' => 'Cancellation Reason',
        'invno' => 'Invoice Number',
    ];

    // Validate required fields
    foreach ($required_fields as $field => $description) {
        if (!isset($_POST[$field]) || (is_string($_POST[$field]) && trim($_POST[$field]) === '') && !is_numeric($_POST[$field])) {
            echo json_encode(['status' => 'error', 'message' => "$description is missing in form submission."]);
            exit();
        }
    }

    // Input sanitization
    $InvCreator = mysqli_real_escape_string($con, $_POST['InvCreator']);
    $stageNo = (int)$_POST['stageNo'];
    $adjustment_entID = (int)$_POST['adjustment_entID'];
    $invno = mysqli_real_escape_string($con, $_POST['invno']);
    $descp = mysqli_real_escape_string($con, $_POST['cancel_rf']);
    $totalInvAmount = $_POST['totalInvAmount'];

    // Other necessary variables
    $InvCreatordeptid = getdeptid($con, $InvCreator);
    $remarks = "Rejected";
    $stsDetails = 'Rejected By: ' . $_SESSION['ERP_SESS_FULLNAME'];
    $UpdateStatus = 6; // Assuming 6 represents "Cancelled"
    $uniqNumber2_4_hisTbl = (int)(microtime(true) * 1000) + mt_rand(1000, 9999);

    mysqli_begin_transaction($con);
    try {
        // Check existing status
        $sqlCheck = mysqli_query($con, "SELECT status, stageNo FROM `adjustment_entry` WHERE id='$adjustment_entID'");
        if (!$sqlCheck) {
            throw new Exception(mysqli_error($con));
        }

        $row = mysqli_fetch_assoc($sqlCheck);
        if ($row && $row['status'] == $UpdateStatus && $row['stageNo'] == $stageNo) {
            throw new Exception('Multiple submissions are not allowed for this entry.');
        }

        // Update query
        $querydt = mysqli_query($con, "UPDATE `adjustment_entry` SET status='$UpdateStatus', stageNo='$stageNo', MapCulmn='$uniqNumber2_4_hisTbl', updated='$createdDateTime' WHERE id='$adjustment_entID'");
        if (!$querydt) {
            throw new Exception(mysqli_error($con));
        }

        $hisquery = mysqli_query($con, "INSERT INTO `adjustment_actn_history` (`adj_id`, `status`, `stageNo`, `remark`, `statusDtls`, `descp`, `CreatedBy`, `ip_address`, `createdDt`, `MapCulmn`) VALUES ('$adjustment_entID', '$UpdateStatus', '$stageNo', '$remarks', '$stsDetails', '$descp', '$sessionid', '$user_ip', '$createdDateTime', '$uniqNumber2_4_hisTbl')");
        if (!$hisquery) {
            throw new Exception(mysqli_error($con));
        }

        // Commit transaction
        mysqli_commit($con);

        // Notification message
        $notificationmsg = "Adjustment Invoice with Invoice number - $invno has been rejected by: $Sessionname";
        saveNotice($con, $adjustment_entID, 'Adjustment Invoice', '', "finance/AdjustmentAll/vw_adjustment_inv.php?id=$adjustment_entID", '', $notificationmsg, $InvCreator, $sessionid, $createdDateTime);

        echo json_encode(['status' => 'success', 'message' => 'Adjustment Invoice rejected successfully.']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(['status' => 'error', 'message' => 'Error in processing: ' . $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'RecheckSubmit') {

    $required_fields = [
        'InvCreator' => 'Invoice Creator',
        'status' => 'Status',
        'stageNo' => 'Stage Number',
        'adjustment_entID' => 'Adjustment Entry ID',
        'rechk_msg' => 'Approver Message',
    ];

    foreach ($required_fields as $field => $description) {
        if (!isset($_POST[$field]) || $_POST[$field] === '' || (isset($_FILES[$field]) && empty($_FILES[$field]))) {
            echo json_encode(['status' => 'error', 'message' => "$description is missing in form submission."]);
            exit();
        }
    }

    // Sanitize inputs
    $InvCreator = mysqli_real_escape_string($con, $_POST['InvCreator']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $stageNo = mysqli_real_escape_string($con, $_POST['stageNo']);
    $adjustment_entID = mysqli_real_escape_string($con, $_POST['adjustment_entID']);
    $project = mysqli_real_escape_string($con, $_POST['project']);
    $invno = mysqli_real_escape_string($con, $_POST['invno']);
    $totalInvAmount = $_POST['totalInvAmount'];
    $descp = mysqli_real_escape_string($con, $_POST['rechk_msg']);
    $remarks = 'Rechecked';
    $UpdateStatus = 3; // Assuming 3 represents "Rechecked"
    $updatestage_no = $stageNo;
    $InvCreatordeptid = getdeptid($con, $InvCreator);
    $uniqNumber2_4_hisTbl = (int)(microtime(true) * 1000) + mt_rand(1000, 9999);

    mysqli_begin_transaction($con);
    try {
        // Fetch current status and stage
        $sqlCheck = mysqli_query($con, "SELECT status, stageNo FROM `adjustment_entry` WHERE id='$adjustment_entID'");
        if (!$sqlCheck) {
            throw new Exception('Failed to fetch current status.');
        }

        $row = mysqli_fetch_object($sqlCheck);
        if ($row) {
            $tblPresent_status = $row->status;
            $tblPresent_stageNo = $row->stageNo;
        } else {
            throw new Exception('Adjustment entry not found.');
        }

        if ($tblPresent_status == $UpdateStatus && $tblPresent_stageNo == $updatestage_no) {
            throw new Exception('Unable to process your request! Multiple submissions are not allowed.');
        }

        // Update adjustment entry
        $querydt = mysqli_query($con, "UPDATE `adjustment_entry` SET status='$UpdateStatus', stageNo='$updatestage_no', MapCulmn='$uniqNumber2_4_hisTbl', updated='$createdDateTime' WHERE id='$adjustment_entID'");
        if (!$querydt) {
            throw new Exception('Failed to update adjustment entry: ' . mysqli_error($con));
        }

        // Get status details
        $stsDetails = 'Rechecked By: ' . $_SESSION['ERP_SESS_FULLNAME'];

        // Insert into adjustment action history
        $hisquery = mysqli_query($con, "INSERT INTO `adjustment_actn_history` (`adj_id`, `status`, `stageNo`, `remark`, `statusDtls`, `descp`, `CreatedBy`, `ip_address`, `createdDt`, `MapCulmn`) 
            VALUES ('$adjustment_entID', '$UpdateStatus', '$updatestage_no', '$remarks', '$stsDetails', '$descp', '$sessionid', '$user_ip', '$createdDateTime', '$uniqNumber2_4_hisTbl')");
        if (!$hisquery) {
            throw new Exception('Failed to insert action history: ' . mysqli_error($con));
        }

        mysqli_commit($con);

        // Send notification
        $notificationmsg = "Adjustment Invoice with Invoice number - $invno rechecked by: $Sessionname";
        saveNotice($con, $adjustment_entID, 'Adjustment Invoice', '', "finance/AdjustmentAll/vw_adjustment_inv.php?id=$adjustment_entID", '', $notificationmsg, $InvCreator, $sessionid, $createdDateTime);

        echo json_encode(['status' => 'success', 'message' => 'Adjustment Invoice rechecked successfully.']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'HoldSubmit') {
    $required_fields = [
        'InvCreator' => 'Invoice Creator',
        'status' => 'Status',
        'stageNo' => 'Stage Number',
        'hold_days' => 'Hold Days',
        'adjustment_entID' => 'Adjustment Entry ID',
        'hold_msg' => 'Approver Message',
    ];

    foreach ($required_fields as $field => $description) {
        if (!isset($_POST[$field]) || $_POST[$field] === '' || (isset($_FILES[$field]) && empty($_FILES[$field]))) {
            echo json_encode(['status' => 'error', 'message' => "$description is missing in form submission."]);
            exit();
        }
    }

    // Sanitize inputs to prevent SQL injection
    $InvCreator = mysqli_real_escape_string($con, $_POST['InvCreator']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $stageNo = mysqli_real_escape_string($con, $_POST['stageNo']);
    $hold_days = (int)$_POST['hold_days'];
    $invno = mysqli_real_escape_string($con, $_POST['invno']);
    $adjustment_entID = mysqli_real_escape_string($con, $_POST['adjustment_entID']);
    $totalInvAmount = mysqli_real_escape_string($con, $_POST['totalInvAmount']);
    $descp = mysqli_real_escape_string($con, $_POST['hold_msg']);

    $remarks = 'Hold';
    $UpdateStatus = 4;
    $updatestage_no = $stageNo;
    $InvCreatordeptid = getdeptid($con, $InvCreator);
    $uniqNumber2_4_hisTbl = (int)(microtime(true) * 1000) + mt_rand(1000, 9999);

    mysqli_begin_transaction($con);
    try {
        $sqlCheck = mysqli_query($con, "SELECT status, stageNo FROM `adjustment_entry` WHERE id='$adjustment_entID'");
        if (!$sqlCheck) {
            throw new Exception('Error fetching adjustment entry: ' . mysqli_error($con));
        }
        $row = mysqli_fetch_assoc($sqlCheck);
        if ($row && $row['status'] == $UpdateStatus && $row['stageNo'] == $updatestage_no) {
            throw new Exception('Unable to process your request: Multiple submissions are not allowed.');
        }

        $querydt = mysqli_query($con, "UPDATE `adjustment_entry` SET status='$UpdateStatus', stageNo='$updatestage_no', MapCulmn='$uniqNumber2_4_hisTbl', updated='$createdDateTime' WHERE id='$adjustment_entID'");
        if (!$querydt) {
            throw new Exception('Error updating adjustment entry: ' . mysqli_error($con));
        }

        $stsDetails = 'Hold By: ' . $_SESSION['ERP_SESS_FULLNAME'];

        $hisquery = mysqli_query($con, "INSERT INTO `adjustment_actn_history` (`adj_id`, `status`, `stageNo`, `HoldDays`, `remark`, `statusDtls`, `descp`, `CreatedBy`, `ip_address`, `createdDt`, `MapCulmn`) 
                VALUES ('$adjustment_entID', '$UpdateStatus', '$updatestage_no', '$hold_days', '$remarks', '$stsDetails', '$descp', '$sessionid', '$user_ip', '$createdDateTime', '$uniqNumber2_4_hisTbl')");
        if (!$hisquery) {
            throw new Exception('Error inserting into history table: ' . mysqli_error($con));
        }

        mysqli_commit($con);

        $notificationmsg = "Adjustment Invoice with invoice number $invno is on Hold by: $Sessionname.";
        saveNotice($con, $adjustment_entID, 'Adjustment Invoice', '', "finance/AdjustmentAll/vw_adjustment_inv.php?id=$adjustment_entID", '', $notificationmsg, $InvCreator, $sessionid, $createdDateTime);

        echo json_encode(['status' => 'success', 'message' => 'Adjustment Invoice held successfully.']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'ReleaseSubmit') {
    $required_fields = [
        'InvCreator' => 'Invoice Creator',
        'status' => 'Status',
        'stageNo' => 'Stage Number',
        'adjustment_entID' => 'Adjustment Entry ID',
        'release_msg' => 'Approver Message',
    ];

    foreach ($required_fields as $field => $description) {
        if (!isset($_POST[$field]) || $_POST[$field] === '' || (isset($_FILES[$field]) && empty($_FILES[$field]))) {
            echo json_encode(['status' => 'error', 'message' => "$description is missing in form submission."]);
            exit();
        }
    }

    // Sanitize inputs to prevent SQL injection
    $InvCreator = mysqli_real_escape_string($con, $_POST['InvCreator']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $stageNo = mysqli_real_escape_string($con, $_POST['stageNo']);
    $adjustment_entID = mysqli_real_escape_string($con, $_POST['adjustment_entID']);
    $invno = mysqli_real_escape_string($con, $_POST['invno']);
    $totalInvAmount = mysqli_real_escape_string($con, $_POST['totalInvAmount']);
    $descp = mysqli_real_escape_string($con, $_POST['release_msg']);
    $remarks = 'Released';
    $UpdateStatus = 2;
    $updatestage_no = $stageNo;
    $InvCreatordeptid = getdeptid($con, $InvCreator);
    $uniqNumber2_4_hisTbl = (int)(microtime(true) * 1000) + mt_rand(1000, 9999);

    mysqli_begin_transaction($con);

    try {
        // Correcting query function typo
        $sqlCheck = mysqli_query($con, "SELECT status, stageNo FROM `adjustment_entry` WHERE id='$adjustment_entID'");
        if (!$sqlCheck) {
            throw new Exception('Error fetching adjustment entry: ' . mysqli_error($con));
        }

        $row = mysqli_fetch_assoc($sqlCheck);
        if ($row && $row['status'] == $UpdateStatus && $row['stageNo'] == $updatestage_no) {
            throw new Exception('Unable to process your request: Multiple submissions are not allowed.');
        }

        $querydt = mysqli_query($con, "UPDATE `adjustment_entry` SET status='$UpdateStatus', stageNo='$updatestage_no', MapCulmn='$uniqNumber2_4_hisTbl', updated='$createdDateTime' WHERE id='$adjustment_entID'");
        if (!$querydt) {
            throw new Exception('Error updating adjustment entry: ' . mysqli_error($con));
        }

        $stsDetails = 'Relesed By: ' . $_SESSION['ERP_SESS_FULLNAME'];

        // Whiel approver doing the release old Hold status have to do 96 and that present have to insert as usal.
        $querydt = mysqli_query($con, "UPDATE `adjustment_actn_history` SET status='96' WHERE adj_id='$adjustment_entID' AND status='4'");
        if (!$querydt) {
            throw new Exception('Error updating adjustment_actn_history entry: ' . mysqli_error($con));
        }

        $hisquery = mysqli_query($con, "INSERT INTO `adjustment_actn_history` (`adj_id`, `status`, `stageNo`, `remark`, `statusDtls`, `descp`, `CreatedBy`, `ip_address`, `createdDt`, `MapCulmn`) 
                VALUES ('$adjustment_entID', '95', '$updatestage_no', '$remarks', '$stsDetails', '$descp', '$sessionid', '$user_ip', '$createdDateTime', '$uniqNumber2_4_hisTbl')");
        if (!$hisquery) {
            throw new Exception('Error inserting into history table: ' . mysqli_error($con));
        }

        mysqli_commit($con);

        $notificationmsg = "Adjustment Invoice with invoice number $invno has been released by: $Sessionname.";
        saveNotice($con, $adjustment_entID, 'Adjustment Invoice', '', "finance/AdjustmentAll/vw_adjustment_inv.php?id=$adjustment_entID", '', $notificationmsg, $InvCreator, $sessionid, $createdDateTime);



        $approver = getapprover($con, $menuid, $updatestage_no, $UpdateStatus, '', '', $sessioniddeptid, $totalInvAmount, $sessionid);
        $approverarray = strpos($approver, ',') !== false ? array_map('trim', explode(',', $approver)) : [trim($approver)];
        foreach ($approverarray as $approverValue) {
            $notificationmsg = " Adjustment Invoice Having Request Number " . $adj_no . " Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending For Verification ";
            saveNotice($con, $adjustment_entID, 'Adjustment Invoice', '', "finance/AdjustmentAll/vw_adjustment_inv.php?id=$adjustment_entID", '', $notificationmsg, $approverValue,  $sessionid, $createdDateTime);
        }


        echo json_encode(['status' => 'success', 'message' => 'Adjustment Invoice released successfully.']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}
