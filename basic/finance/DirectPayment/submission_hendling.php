<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include_once("../../erp_reports/all_activity/function.php");
$module          = "Finance";
$sub_module      = "Direct Debit Payment";
$sub_sub_module  = "";


$createdDate = date('Y-m-d');
$createdDateTime = date('Y-m-d H:i:s');
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
$sessionid = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];

$url = "finance/DirectPayment/directPaylist.php";
$menuid = getMenuById($con, $url);
$sessioniddeptid = getdeptid($con, $sessionid);

$response = ['status' => 'error', 'message' => 'Something went wrong'];

function sanitize_input($key)
{
    return isset($_POST[$key]) ? trim(htmlspecialchars($_POST[$key])) : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'NewInvEntry') {

    // Sanitize inputs
    // $payType     = $_POST['payType'];
    $payType     = $_POST['payTypeHidn'];
    $prjNm       = sanitize_input('prjNm');
    $spjNm       = sanitize_input('spjNm');
    $orgNameId   = sanitize_input('orgNameId');
    $reqAmnt     = sanitize_input('reqAmnt');
    $userMessage = sanitize_input('userMessage');

    $errors = [];
    $elegibleBalance = 0;
    $paymentTpyTo = $paymentTypTo_no = $paymentLedgerTo = $paymentLedgerTo_no = '';
    $paymentTypTo_no_val = $paymentTypTo_no_Inprocs = $paymentTypTo_no_paid = $paymentTypTo_no_blnc = 0;
    $paymentLedgerTo_no_val = $LedgerTo_no_Crlim_id = $paymentLedgerTo_no_Inprocs = $paymentLedgerTo_no_paid = $paymentLedgerTo_no_blnc = 0;

    $requiredFields = [
        'payType' => 'Invalid Payment Type.',
        'prjNm' => 'Project is required',
        'spjNm' => 'Sub-project is required',
        'orgNameId' => 'Organization Name id is required',
        'userMessage' => 'Message field cannot be empty.'
    ];

    foreach ($requiredFields as $field => $errorMsg) {
        if (empty($_POST[$field])) {
            $errors[$field] = $errorMsg;
        }
    }


    $isPO = in_array($_POST['payType'], ['Debit to PO', 'Debit to PO & Ledger']);
    $isJO = in_array($_POST['payType'], ['Debit to JO', 'Debit to JO & Ledger']);
    $dirLd = in_array($_POST['payType'], ['Debit to Ledger']);

    if ($isPO || $isJO) {
        $particularNmid = sanitize_input('prtclrNm');
        $po_Or_joNm     = sanitize_input('po_Or_joNm');
        $Listvalue      = sanitize_input('Listvalue');
        $DInprocsAmnt   = sanitize_input('InprocsAmnt');
        $DPaidAmnt      = sanitize_input('PaidAmnt');
        $DBlnce         = sanitize_input('Blnce');

        if ($isPO) {
            $paymentType = ($payType === 'Debit to PO') ? '1' : '2';
            $paymentTpyTo = 'prj_po_order';
            $paymentLedgerTo = 'prj_supplier';
            $paymentLdrHdId = '1';
        } elseif ($isJO) {
            $paymentType = ($payType === 'Debit to JO') ? '3' : '4';
            $paymentTpyTo = 'prj_joborder_req';
            $paymentLedgerTo = 'prj_vendor';
            $paymentLdrHdId = '2';
        }

        $paymentTypTo_no = $po_Or_joNm;
        $paymentLedgerTo_no = $particularNmid;

        if (empty($particularNmid)) $errors['prtclrNm'] = $isPO ? "Supplier is required" : "Vendor is required";
        if (empty($po_Or_joNm)) $errors['po_Or_joNm'] = $isPO ? "PO is required" : "Job Order is required";

        if ($DInprocsAmnt === '') $errors['DpoInprocsAmnt'] = ($isPO ? "Debit to PO" : "Debit to JO") . " in-process amount is invalid.";
        else $paymentTypTo_no_Inprocs = $DInprocsAmnt;

        if ($DPaidAmnt === '') $errors['DpoPaidAmnt'] = ($isPO ? "Debit to PO" : "Debit to JO") . " paid amount is invalid.";
        else $paymentTypTo_no_paid = $DPaidAmnt;

        if (!is_numeric($Listvalue) || $Listvalue < 0) $errors[] = "Invalid " . $payType . " cash value, must be 0 or more.";
        else $paymentTypTo_no_val = $Listvalue;

        if (!is_numeric($DBlnce) || $DBlnce < 0) $errors[] = "Invalid " . $payType . " balance value.";
        else {
            $elegibleBalance = $DBlnce;
            $paymentTypTo_no_blnc = $DBlnce;
        }
    } else if ($dirLd) {
        $col_nm                 = sanitize_input('col_nm');

        $paymentLdrHdId         = sanitize_input('headNm');
        $paymentLedgerTo        = sanitize_input('lnkwith');
        $paymentLedgerTo_no              = sanitize_input('prtCulrNm');
        $res_person             = sanitize_input('res_person');
        $pfrDate                = sanitize_input('pfrDate');
        $paymentType  = 5;

        if (empty($paymentLdrHdId)) $errors['paymentLdrHdId']      =  "Head is required";
        if (empty($paymentLedgerTo)) $errors['paymentLedgerTo']      =  "head Linkwith is empty is required";
        if (empty($paymentLedgerTo_no)) $errors['paymentLedgerTo_no']     =  "Head Subtype Name is required";
        if (empty($res_person)) $errors['res_person']   =  "Responsible Person is required";
        if (empty($pfrDate)) $errors['pfrDate']         =  "Date is required";
    } else {
        $errors[] = "Unsupported Payment Type.";
    }

    if ($reqAmnt === '' || !is_numeric($reqAmnt) || $reqAmnt <= 0) {
        $errors['reqAmnt'] = "Request amount must be valid and greater than 0.";
    } elseif (($reqAmnt > $elegibleBalance) && $paymentType != '5') {
        $errors[] = "Request Amount cannot exceed available balance.";
    }

    // File Upload Handling
    $allowedExts = ['pdf', 'jpg', 'jpeg', 'png', 'xls', 'xlsx', 'doc', 'docx'];
    $savedFiles = [];
    $totalSize = 0;

    $con->begin_transaction();
    try {

        $insertMain = $con->prepare("INSERT INTO `fin_direct_payments`(`paymentType`,`paymentType_code`, `createdBy`, `createdDt`, `orgId`, `prjId`, `sprjId`, `paymentTpyTo`, `paymentTypTo_no`,`paymentLdrHdId`, `paymentLedgerTo`, `paymentLedgerTo_no`, `reqAmount`, `attachment`, `status`, `stageNo`) VALUES (?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '', 0, 0)");
        if (!$insertMain) {
            die("Prepare failed: (" . $con->errno . ") " . $con->error);
        }
        $insertMain->bind_param("sisssssssssss", $payType, $paymentType, $sessionid, $createdDateTime, $orgNameId, $prjNm, $spjNm, $paymentTpyTo, $paymentTypTo_no, $paymentLdrHdId, $paymentLedgerTo, $paymentLedgerTo_no, $reqAmnt);
        $insertMain->execute();

        $lastInsertId = $con->insert_id;
        $uploadDir = __DIR__ . "/Uploads/$lastInsertId/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $attachments = $_FILES['attachments'];

        if (!isset($attachments['name']) || count(array_filter($attachments['name'])) === 0) {
            $errors[] = 'At least one attachment is required.';
        } else {

            foreach ($attachments['name'] as $i => $fileName) {

                if (empty($fileName)) continue;

                $tmpName = $attachments['tmp_name'][$i];
                $error   = $attachments['error'][$i];
                $size    = $attachments['size'][$i];

                if ($error !== UPLOAD_ERR_OK) {
                    $errors[] = "Upload error for file: $fileName";
                    break;
                }

                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                if (!in_array($ext, $allowedExts)) {
                    $errors[] = "Invalid file type: $fileName";
                    break;
                }

                // Optional size check (10MB per file)
                if ($size > (10 * 1024 * 1024)) {
                    $errors[] = "File too large: $fileName";
                    break;
                }

                // ✅ FIXED filename (dot added)
                $newFileName = $lastInsertId . "_Attachment_(" . $i . ")." . $ext;
                $targetPath  = $uploadDir . $newFileName;

                $moved = false;

                // ✅ Image compression ONLY for images
                if (in_array($ext, ['jpg', 'jpeg', 'png'])) {

                    if ($ext === 'png') {
                        $image = @imagecreatefrompng($tmpName);
                    } else {
                        $image = @imagecreatefromjpeg($tmpName);
                    }

                    if ($image !== false) {

                        if ($ext === 'png') {
                            $moved = imagepng($image, $targetPath, 6);
                        } else {
                            $moved = imagejpeg($image, $targetPath, 70);
                        }

                        imagedestroy($image);
                    }
                }

                // ✅ For PDFs, DOCs, XLS – normal upload
                if ($moved === false) {
                    if (!move_uploaded_file($tmpName, $targetPath)) {
                        $errors[] = "File upload failed: $fileName";
                        break;
                    }
                    $moved = true;
                }

                if ($moved) {
                    $savedFiles[] = $newFileName;
                }
            }
        }


        if (!empty($errors)) {
            $con->rollback();
            echo json_encode([
                'status'  => 'error',
                'message' => 'Please try again .... ',
                'errors'  => $errors
            ]);
            exit;
        }


        $attachmentsStr = implode('#', $savedFiles);
        $con->query("UPDATE fin_direct_payments SET attachment = '$attachmentsStr' WHERE id = '$lastInsertId'");

        switch ($paymentType) {
            case '1':
                $reqNo = 'DPO' . $lastInsertId;
                break;
            case '2':
                $reqNo = 'DPOL' . $lastInsertId;
                break;
            case '3':
                $reqNo = 'DJO' . $lastInsertId;
                break;
            case '4':
                $reqNo = 'DJOL' . $lastInsertId;
                break;
            case '5':
                $reqNo = 'DL' . $lastInsertId;
                break;
            default:
                $reqNo = 'DPAY' . $lastInsertId;
                break;
        }

        $con->query("UPDATE fin_direct_payments SET reqNo = '$reqNo' WHERE id = '$lastInsertId'");

        $insertDtl = $con->prepare("INSERT INTO `fin_direct_payments_dtls`(`directPayid`, `paymentType`, `paymentTypTo_no_val`, `paymentTypTo_no_Inprocs`, `paymentTypTo_no_paid`, `paymentTypTo_no_blnc`, `paymentLedgerTo_no_val`, `paymentLedgerTo_no_Inprocs`, `paymentLedgerTo_no_paid`, `paymentLedgerTo_no_blnc`, `reqAmount`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if (!$insertDtl) {
            die("Prepare failed: (" . $con->errno . ") " . $con->error);
        }
        $insertDtl->bind_param("issssssssss", $lastInsertId, $paymentType, $paymentTypTo_no_val, $paymentTypTo_no_Inprocs, $paymentTypTo_no_paid, $paymentTypTo_no_blnc, $paymentLedgerTo_no_val, $paymentLedgerTo_no_Inprocs, $paymentLedgerTo_no_paid, $paymentLedgerTo_no_blnc, $reqAmnt);
        $insertDtl->execute();

        if ($paymentType == '5') {
            $pfrDate = date('Y-m-d', strtotime($pfrDate));
            $sqlup =  $con->query("UPDATE fin_direct_payments_dtls SET pfr_res_prsn = '$res_person', pfr_comp_date ='$pfrDate' WHERE directPayid = '$lastInsertId'");
            if (!$sqlup) {
                die("Prepare failed: (" . $con->errno . ") " . $con->error);
            }
        }

        $status = 0;
        $stageNo = 0;
        $dynamicRemark = 'Request Created';

        $insertHis = $con->prepare("INSERT INTO `fin_direct_payments_his` (`directPayid`, `createdBy`, `createdDt`, `status`, `stageNo`, `message`, `dynamicRemark`, `ip_address`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $insertHis->bind_param("iisiisss", $lastInsertId, $sessionid, $createdDateTime, $status, $stageNo, $userMessage, $dynamicRemark, $user_ip);
        $insertHis->execute();

        $approver = checkbutton($con, $menuid, $stageNo, $status, $prjNm, $spjNm, $sessioniddeptid, $reqAmnt, 'fin_direct_payments_his', 'directPayid', $lastInsertId, 'createdBy', 'status', $sessionid, 'stageNo', $orgNameId);
        $approverarray = array_filter(array_map('trim', explode(',', $approver)));

        foreach ($approverarray as $approverValue) {
            $notificationmsg = "Direct Debit Payment Request Having Request Number $reqNo is Created by $Sessionname and is Pending For Verification from your side.";
            saveNotice($con, $lastInsertId, 'Reverse Mapping', '', "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$lastInsertId&prv=notif", '', $notificationmsg, $approverValue, $sessionid, $createdDateTime);
        }

        //Rashmi's all activity start
        $paymentTypeDesc = '';
        switch ($paymentType) {
            case 1:
                $paymentTypeDesc = 'Debit to PO';
                break;
            case 2:
                $paymentTypeDesc = 'Debit to PO & Ledger';
                break;
            case 3:
                $paymentTypeDesc = 'Debit to JO';
                break;
            case 4:
                $paymentTypeDesc = 'Debit to JO & Ledger';
                break;
            case 5:
                $paymentTypeDesc = 'Debit to Ledger';
                break;
            default:
                $paymentTypeDesc = 'Direct Debit Payment';
                break;
        }
        $module          = "Finance";
        $sub_module      = "Direct Debit Payment";
        $sub_sub_module  = "my payment request (direct dr.)";

        $module_dtls = "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$lastInsertId&prv=notif";
        storeAllActivity($con, $module, $sub_module, $module_dtls, 'Created', $user_ip, $sessionid, $sub_sub_module, $paymentTypeDesc);
        //Rashmi's all activity end

        $con->commit();
        echo json_encode(['status' => 'success', 'message' => 'Direct Debit Payment request submitted successfully']);
    } catch (Exception $e) {
        $con->rollback();
        echo json_encode([
            'status'  => 'error',
            'message' => 'Submission failed due to below case ',
            'errors'  => [$e->getMessage()] // keep array for frontend consistency
        ]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'UpdateInvEntry') {

    $DirectPOEdit = isset($_POST['DirectPOEdit']) ? mysqli_real_escape_string($con, $_POST['DirectPOEdit']) : '';

    if ($DirectPOEdit === '') {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request: Missing ID to update']);
        exit;
    }

    $payType     = $_POST['payType'];
    $prjNm       = sanitize_input('prjNm');
    $spjNm       = sanitize_input('spjNm');
    $orgNameId   = sanitize_input('orgNameId');
    $reqAmnt     = sanitize_input('reqAmnt');
    $userMessage = sanitize_input('userMessage');

    /* ================= VALIDATION (UNCHANGED) ================= */

    $errors = [];
    $elegibleBalance = 0;

    $paymentTpyTo = $paymentTypTo_no = $paymentLedgerTo = $paymentLedgerTo_no = '';
    $paymentTypTo_no_val = $paymentTypTo_no_Inprocs = $paymentTypTo_no_paid = $paymentTypTo_no_blnc = 0;
    $paymentLedgerTo_no_val = $paymentLedgerTo_no_Inprocs = $paymentLedgerTo_no_paid = $paymentLedgerTo_no_blnc = 0;

    $requiredFields = [
        'payType' => 'Invalid Payment Type.',
        'prjNm' => 'Project is required',
        'spjNm' => 'Sub-project is required',
        'orgNameId' => 'Organization Name id is required',
        'userMessage' => 'Message field cannot be empty.'
    ];

    foreach ($requiredFields as $field => $errorMsg) {
        if (empty($$field)) {
            $errors[$field] = $errorMsg;
        }
    }

    $isPO = in_array($payType, ['Debit to PO', 'Debit to PO & Ledger']);
    $isJO = in_array($payType, ['Debit to JO', 'Debit to JO & Ledger']);
    $dirLd = in_array($payType, ['Debit to Ledger']);

    if ($isPO || $isJO) {

        $particularNmid = sanitize_input('prtclrNm');
        $po_Or_joNm     = sanitize_input('po_Or_joNm');
        $Listvalue      = sanitize_input('Listvalue');
        $DInprocsAmnt   = sanitize_input('InprocsAmnt');
        $DPaidAmnt      = sanitize_input('PaidAmnt');
        $DBlnce         = sanitize_input('Blnce');

        if ($isPO) {
            $paymentType = ($payType === 'Debit to PO') ? 1 : 2;
            $paymentTpyTo = 'prj_po_order';
            $paymentLedgerTo = 'prj_supplier';
        } else {
            $paymentType = ($payType === 'Debit to JO') ? 3 : 4;
            $paymentTpyTo = 'prj_joborder_req';
            $paymentLedgerTo = 'prj_vendor';
        }

        $paymentTypTo_no = $po_Or_joNm;
        $paymentLedgerTo_no = $particularNmid;

        $paymentTypTo_no_val = $Listvalue;
        $paymentTypTo_no_Inprocs = $DInprocsAmnt;
        $paymentTypTo_no_paid = $DPaidAmnt;
        $paymentTypTo_no_blnc = $DBlnce;

        $elegibleBalance = $DBlnce;
    } else if ($dirLd) {

        $paymentType = 5;
        $paymentLdrHdId = sanitize_input('headNm');
        $paymentLedgerTo = sanitize_input('lnkwith');
        $paymentLedgerTo_no = sanitize_input('prtCulrNm');
        $res_person = sanitize_input('res_person');
        $pfrDate = sanitize_input('pfrDate');
    } else {
        $errors[] = 'Unsupported Payment Type.';
    }

    if (!empty($errors)) {
        echo json_encode(['status' => 'error', 'errors' => $errors]);
        exit;
    }

    /* ================= ATTACHMENT LOGIC (UNCHANGED) ================= */

    $uploadDir = __DIR__ . '/Uploads/' . $DirectPOEdit . '/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $attachmentsStr = '';
    $oldAttachments = '';

    $oldQ = mysqli_query($con, "SELECT attachment FROM fin_direct_payments WHERE id='$DirectPOEdit'");
    if ($oldQ && $r = mysqli_fetch_assoc($oldQ)) {
        $oldAttachments = $r['attachment'];
    }

    if (!empty($oldAttachments)) {
        $attachmentsStr = $oldAttachments;
    }

    /* ================= TRANSACTION START ================= */

    mysqli_begin_transaction($con);

    try {

        /* ===== MAIN UPDATE ===== */
        $q1 = mysqli_query($con, " UPDATE fin_direct_payments SET paymentType='$payType', paymentType_code='$paymentType', orgId='$orgNameId', prjId='$prjNm', sprjId='$spjNm', paymentTpyTo='$paymentTpyTo', paymentTypTo_no='$paymentTypTo_no', paymentLedgerTo='$paymentLedgerTo', paymentLedgerTo_no='$paymentLedgerTo_no', reqAmount='$reqAmnt', attachment='$attachmentsStr', status=0, stageNo=0
            WHERE id='$DirectPOEdit' ");
        if (!$q1) throw new Exception(mysqli_error($con));

        /* ===== DETAILS UPDATE ===== */
        $q2 = mysqli_query($con, " UPDATE fin_direct_payments_dtls SET    paymentType='$paymentType',    paymentTypTo_no_val='$paymentTypTo_no_val',    paymentTypTo_no_Inprocs='$paymentTypTo_no_Inprocs',    paymentTypTo_no_paid='$paymentTypTo_no_paid',    paymentTypTo_no_blnc='$paymentTypTo_no_blnc',    paymentLedgerTo_no_val='$paymentLedgerTo_no_val',    paymentLedgerTo_no_Inprocs='$paymentLedgerTo_no_Inprocs',    paymentLedgerTo_no_paid='$paymentLedgerTo_no_paid',    paymentLedgerTo_no_blnc='$paymentLedgerTo_no_blnc',    reqAmount='$reqAmnt'
            WHERE directPayid='$DirectPOEdit' ");
        if (!$q2) throw new Exception(mysqli_error($con));

        /* ===== RESPONSIBLE PERSON ===== */
        if ($paymentType == 5) {
            $pfrDate = date('Y-m-d', strtotime($pfrDate));

            $q3 = mysqli_query($con, " UPDATE fin_direct_payments_dtls SET pfr_res_prsn='$res_person', pfr_comp_date='$pfrDate' WHERE directPayid='$DirectPOEdit' ");
            if (!$q3) throw new Exception(mysqli_error($con));
        }

        /* ===== HISTORY STATUS UPDATE ===== */
        $q4 = mysqli_query($con, " UPDATE fin_direct_payments_his SET status='94' WHERE directPayid='$DirectPOEdit' ");
        if (!$q4) throw new Exception(mysqli_error($con));

        /* ===== HISTORY INSERT ===== */
        $msg = mysqli_real_escape_string($con, $userMessage);

        $q5 = mysqli_query($con, " INSERT INTO fin_direct_payments_his (directPayid, createdBy, createdDt, status, stageNo, message, dynamicRemark, ip_address) VALUES ( '$DirectPOEdit', '$sessionid', '$createdDateTime', '0', '0', '$msg', 'Request Updated', '$user_ip' ) ");
        if (!$q5) throw new Exception(mysqli_error($con));

        $approver = checkbutton($con, $menuid, 0, 0, $prjNm, $spjNm, $sessioniddeptid, $reqAmnt, 'fin_direct_payments_his', 'directPayid', $DirectPOEdit, 'createdBy', 'status', $sessionid, 'stageNo', $orgNameId);
        $approverarray = array_filter(array_map('trim', explode(',', $approver)));

        foreach ($approverarray as $approverValue) {
            $notificationmsg = "Direct Debit Payment Request  is Created by $Sessionname and is Pending For Verification from your side.";
            saveNotice($con, $lastInsertId, 'Reverse Mapping', '', "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$DirectPOEdit&prv=notif", '', $notificationmsg, $approverValue, $sessionid, $createdDateTime);
        }

        //Rashmi's all activity start
        $paymentTypeDesc = '';
        switch ($paymentType) {
            case 1:
                $paymentTypeDesc = 'Debit to PO';
                break;
            case 2:
                $paymentTypeDesc = 'Debit to PO & Ledger';
                break;
            case 3:
                $paymentTypeDesc = 'Debit to JO';
                break;
            case 4:
                $paymentTypeDesc = 'Debit to JO & Ledger';
                break;
            case 5:
                $paymentTypeDesc = 'Debit to Ledger';
                break;
            default:
                $paymentTypeDesc = 'Direct Debit Payment';
                break;
        }


        $module          = "Finance";
        $sub_module      = "Direct Debit Payment";
        $sub_sub_module  = "my payment request (direct dr.)";

        $module_dtls = "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$DirectPOEdit&prv=lst3";
        storeAllActivity($con, $module, $sub_module, $module_dtls, 'Updated', $user_ip, $sessionid, $sub_sub_module, $paymentTypeDesc);
        //Rashmi's all activity end


        /* ===== COMMIT ===== */
        mysqli_commit($con);

        echo json_encode([
            'status' => 'success',
            'message' => 'Request updated successfully'
        ]);
    } catch (Exception $e) {

        mysqli_rollback($con);

        echo json_encode([
            'status' => 'error',
            'message' => 'Transaction failed: ' . $e->getMessage()
        ]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Approval Section Code (approve/reject/recheck/hold/release) #Sree New function for all 
    $formType = $_POST['formType'] ?? '';

    $common_required_fields = [
        'DirectId' => 'DirectId is Required',
        'CrbyId' => 'CrbyId is Required',
        'reqNo' => 'reqNo is Required',
        'orgId' => 'orgId is Required',
        'prjId' => 'prjId is Required',
        'sprjId' => 'sprjId is Required',
        'reqAmount' => 'reqAmount is Required',
        'status' => 'status is Required',
        'stageNo' => 'stageNo is Required',
    ];

    if (in_array($formType, ['ApproveSubmit', 'CancelSubmit', 'RecheckSubmit', 'HoldSubmit', 'ReleaseSubmit'])) {
        foreach ($common_required_fields as $field => $label) {
            if (!isset($_POST[$field]) || $_POST[$field] === '') {
                echo json_encode(['status' => 'error', 'message' => "$label is missing in form submission."]);
                exit();
            }
        }

        $DirectId = $_POST['DirectId'];
        $CrbyId = $_POST['CrbyId'];
        $reqNo = mysqli_real_escape_string($con, $_POST['reqNo']);
        $orgId = $_POST['orgId'];
        $prjId = $_POST['prjId'];
        $sprjId = $_POST['sprjId'];
        $reqAmount = $_POST['reqAmount'];
        $status = $_POST['status'];
        $stageNo = $_POST['stageNo'];
        $InvCreatordeptid = getdeptid($con, $CrbyId);

        $main_table = "fin_direct_payments";
        $details_table = "fin_direct_payments_his";
        $refidcol = "directPayid";
        $approvercol = "createdBy";
        $approve_field = "status";

        mysqli_begin_transaction($con);

        try {
            $sqlCheck = mysqli_query($con, "SELECT status, stageNo FROM $main_table WHERE id='$DirectId'");
            if (!$sqlCheck) throw new Exception(mysqli_error($con));
            $row = mysqli_fetch_object($sqlCheck);

            if (in_array($row->status, ['1', '6', '3', '4'])) throw new Exception('Unable to process your request! Multiple submission not allowed.');

            function handleDirectPaymentAction($con, $reqAmount, $main_table, $details_table, $refidcol, $DirectId, $stageNo, $presentStatus, $remark, $messageField, $sessionid, $createdDateTime, $user_ip, $reqNo, $Sessionname, $CrbyId, $actionLabel)
            {
                $descp = mysqli_real_escape_string($con, $_POST[$messageField]);

                $sqlCheck = mysqli_query($con, "SELECT status, stageNo FROM $main_table WHERE id='$DirectId'");
                if (!$sqlCheck) throw new Exception(mysqli_error($con));
                $row = mysqli_fetch_object($sqlCheck);

                if ($row->status == $presentStatus && $row->stageNo == $stageNo) {
                    throw new Exception('Unable to process your request! Multiple submission not allowed.');
                }

                if ($presentStatus == '95') {
                    if ($presentStatus == '95' && $stageNo != 0) $presentStatusMntbl = 2;
                    if ($presentStatus == '95' && $stageNo == 0) $presentStatusMntbl = 0;
                } else {
                    $presentStatusMntbl = $presentStatus;
                }


                $querydt = mysqli_query($con, "UPDATE $main_table SET status='$presentStatusMntbl', stageNo='$stageNo' WHERE id='$DirectId'");
                if (!$querydt) throw new Exception(mysqli_error($con));

                $hisquery = mysqli_query($con, "INSERT INTO $details_table ($refidcol, status, stageNo, dynamicRemark, message, createdBy, createdDt, ip_address) VALUES ('$DirectId','$presentStatus','$stageNo','$remark','$descp','$sessionid','$createdDateTime','$user_ip')");
                if (!$hisquery) throw new Exception(mysqli_error($con));

                $notificationmsg = "Direct Debit Payment Payment Request having Request Number: $reqNo is $actionLabel by: $Sessionname.";
                saveNotice($con, $DirectId, 'Direct Payment Request', $reqNo, "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$DirectId&prv='notif'", $reqAmount, $notificationmsg, $CrbyId, $sessionid, $createdDateTime);
            }


            // Check for already finalized statuses
            $group_idFrmHis = getDbResult($con, 'group_id', ' fin_direct_payments_his ', "directPayid = '$DirectId' ORDER BY id DESC LIMIT 1");

            // Authorize User
            $approver = checkbutton($con, $menuid, $stageNo, $status, $prjId, $sprjId, $InvCreatordeptid, $reqAmount, 'fin_direct_payments_his', 'directPayid', $DirectId, 'createdBy', 'status', $CrbyId, 'stageNo', $orgId, 'group_id', $group_idFrmHis);
            $approvers_array = explode(",", $approver);

            if (!in_array($sessionid, $approvers_array)) {
                throw new Exception('Unable to process your request! Currently you are not Authorized for this Request. Please Refresh the Page and Check History Trail.');
            }

            // Gather the Next Approval Details
            $resultdatas = getapprovaldetails($con, $menuid, $stageNo, $reqAmount, $DirectId, $status, $details_table, $refidcol, $approvercol, $approve_field, $prjId, $sprjId, $InvCreatordeptid, $CrbyId, $orgId, 'stageNo', 'group_id', $group_idFrmHis);
            list($nstatus, $custage, $apstatus, $remark, $apprvstageno, $grpcheck_id) = $resultdatas;


            switch ($formType) {
                case 'ApproveSubmit':
                    $descp = mysqli_real_escape_string($con, $_POST['appr_msg']);

                    // Step 2: Check for duplicate history entry within last 3 minutes
                    $timeLimit = date("Y-m-d H:i:s", strtotime("-3 minutes"));
                    $checkHistory = mysqli_query($con, " SELECT id FROM $details_table  WHERE $refidcol = '$DirectId'  AND status = '$apstatus'  AND stageNo = '$apprvstageno' AND createdBy = '$sessionid'  AND createdDt >= '$timeLimit' ");

                    if (mysqli_num_rows($checkHistory) > 0) {
                        // Duplicate history entry within 3 minutes
                        echo json_encode(['status' => 'skip', 'message' => 'Duplicate approval within 3 minutes not allowed.']);
                        exit;
                        throw new Exception("Duplicate approval within 3 minutes not allowed.");
                    }

                    $updateMain = mysqli_query($con, "UPDATE $main_table SET status='$nstatus', stageNo='$custage' WHERE id='$DirectId'");
                    if (!$updateMain) throw new Exception("Main table update failed: " . mysqli_error($con));

                    $insertHistory = mysqli_query($con, "INSERT INTO $details_table ($refidcol, status, stageNo, dynamicRemark, message, createdBy, createdDt, ip_address) VALUES ('$DirectId', '$apstatus', '$apprvstageno', '$remark', '$descp', '$sessionid', '$createdDateTime', '$user_ip')");
                    if (!$insertHistory) throw new Exception("History insert failed: " . mysqli_error($con));

                    if ($nstatus == '1') {
                        $notificationmsg = "Direct Debit Payment Payment Request Having Request number : $reqNo is Final approved by: $Sessionname.";
                        saveNotice($con, $DirectId, 'Direct Payment Reqeust', $reqNo, "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$DirectId&prv=notif", $reqAmount, $notificationmsg, $CrbyId, $sessionid, $createdDateTime);
                    } else {
                        $approver = checkbutton($con, $menuid, $custage, $nstatus, $prjId, $sprjId, $InvCreatordeptid, $reqAmount, $details_table, $refidcol, $DirectId, $approvercol, $approve_field, $CrbyId, 'stageNo', $orgId);

                        $approverarray = array_filter(array_map('trim', explode(',', $approver)));
                        for ($i = 0; $i < count($approverarray); $i++) {
                            $approverValue = $approverarray[$i];
                            $notificationmsg = "Direct Debit Payment Payment Request Having Request Number $reqNo is Approved by $Sessionname and is Pending For Verification from your side.";
                            saveNotice($con, $DirectId, 'Direct Payment Request', $reqNo, "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$DirectId&prv=notif", $reqAmount, $notificationmsg, $approverValue, $sessionid, $createdDateTime);
                        }
                    }
                    //Rashmi's all activity start
                    // ACTIVITY LOG - APPROVED
                    $module_dtls = "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$DirectId&prv=lst2";
                    storeAllActivity($con, 'Finance', 'Direct Debit Payments', $module_dtls, 'Approved', $user_ip, $sessionid, 'Payment Approval', $paymentTypeDesc);
                    break;

                case 'CancelSubmit':
                    $presentStatus = 6;
                    $remark = "Rejected";
                    $_POST['cancel_rf'] = $_POST['cancel_rf'] ?? ''; // Fallback

                    $sqlCheck = mysqli_query($con, "SELECT status, stageNo FROM $main_table WHERE id='$DirectId'");
                    if (!$sqlCheck) throw new Exception(mysqli_error($con));
                    $row = mysqli_fetch_object($sqlCheck);

                    if ($row->status == $presentStatus && $row->stageNo == $stageNo) {
                        throw new Exception('Unable to process your request! Multiple submission not allowed.');
                    }

                    $querydt = mysqli_query($con, "UPDATE `$main_table` SET `status` = '$presentStatus', `stageNo` = '$stageNo' WHERE `id` = '$DirectId'");
                    if (!$querydt) {
                        throw new Exception("Query Failed: " . mysqli_error($con));
                    }

                    $descp = mysqli_real_escape_string($con, $_POST['cancel_rf']);
                    $hisquery = mysqli_query($con, "INSERT INTO $details_table ($refidcol, status, stageNo, dynamicRemark, message, createdBy, createdDt, ip_address) VALUES ('$DirectId','$presentStatus','$stageNo','$remark','$descp','$sessionid','$createdDateTime','$user_ip')");
                    if (!$hisquery) throw new Exception(mysqli_error($con));

                    $notificationmsg = "Direct Debit Payment Request having Request Number: $reqNo is Rejected by: $Sessionname.";
                    saveNotice($con, $DirectId, 'Direct Payment Request', $reqNo, "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$DirectId&prv=notif", '', $notificationmsg, $CrbyId, $sessionid, $createdDateTime);
                    //Rashmi's all activity start
                    // ACTIVITY LOG - REJECTED
                    $module_dtls = "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$DirectId&prv=lst2";
                    storeAllActivity($con, 'Finance', 'Direct Debit Payments', $module_dtls, 'Rejected', $user_ip, $sessionid, 'Payment Approval', $paymentTypeDesc);
                    break;

                case 'RecheckSubmit':
                    //Rashmi's all activity start
                    // ACTIVITY LOG - RECHECKED
                    $module_dtls = "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$DirectId&prv=lst2";
                    storeAllActivity($con, 'Finance', 'Direct Debit Payments', $module_dtls, 'Rechecked', $user_ip, $sessionid, 'Payment Approval', $paymentTypeDesc);
                    break;
                    //Rashmi's all activity end

                    handleDirectPaymentAction($con, $reqAmount, $main_table, $details_table, $refidcol, $DirectId, $stageNo, 3, "Rechecked", 'rechk_msg', $sessionid, $createdDateTime, $user_ip, $reqNo, $Sessionname, $CrbyId, 'Rechecked');
                    break;

                case 'HoldSubmit':
                    //Rashmi's all activity start
                    // ACTIVITY LOG - HOLD
                    $module_dtls = "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$DirectId&prv=lst2";
                    storeAllActivity($con, 'Finance', 'Direct Debit Payments', $module_dtls, 'Hold', $user_ip, $sessionid, 'Payment Approval', $paymentTypeDesc);
                    break;
                    //Rashmi's all activity end

                    handleDirectPaymentAction($con, $reqAmount, $main_table, $details_table, $refidcol, $DirectId, $stageNo, 4, "Holded", 'hold_msg', $sessionid, $createdDateTime, $user_ip, $reqNo, $Sessionname, $CrbyId, 'put on Hold');
                    break;

                case 'ReleaseSubmit':
                    //Rashmi's all activity start
                    // ACTIVITY LOG - RELEASED
                    $module_dtls = "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$DirectId&prv=lst2";
                    storeAllActivity($con, 'Finance', 'Direct Debit Payments', $module_dtls, 'Released', $user_ip, $sessionid, 'Payment Approval', $paymentTypeDesc);
                    break;
                    //Rashmi's all activity end

                    handleDirectPaymentAction($con, $reqAmount, $main_table, $details_table, $refidcol, $DirectId, $stageNo, 95, "Released", 'release_msg', $sessionid, $createdDateTime, $user_ip, $reqNo, $Sessionname, $CrbyId, 'Released');
                    break;
            }


            mysqli_commit($con);
            echo json_encode(['status' => 'success', 'message' => "Direct Debit Payment Request $formType successfully."]);
        } catch (Exception $e) {
            mysqli_rollback($con);
            echo json_encode(['status' => 'error', 'message' => 'Approval process failed: ' . $e->getMessage()]);
        }
    }
}
