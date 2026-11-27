<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];
$url = "finance/DirectPayment/directPaylist.php";
$menuid = getMenuById($con, $url);
$sessioniddeptid = getdeptid($con, $sessionid);

function postVal($key)
{
    return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

// === Input Collection ===
$orgnm        = postVal('orgnm');
$prjNm        = postVal('prjNm');
$spjNm        = postVal('spjNm');
$othrhead     = postVal('othrhead');
$ptcrt        = postVal('ptcrt');
$res_person   = postVal('res_person');
$pfrDate      = postVal('pfrDate');
$reqAmt       = postVal('reqAmt');
$userMessage  = postVal('userMessage');
$linkedwith   = postVal('linkedwith');
$directPayId  = isset($_POST['directPayId']) ? intval($_POST['directPayId']) : 0;

$created_by   = $sessionid;
$created_at   = date("Y-m-d H:i:s");
$ip_address   = $_SERVER['REMOTE_ADDR'];

$errors = [];

// === Validation ===
if ($orgnm === '') $errors['orgnm'] = 'Organization is required.';
if ($prjNm === '') $errors['prjNm'] = 'Project is required.';
if ($spjNm === '') $errors['spjNm'] = 'Sub-project is required.';
if ($othrhead === '') $errors['othrhead'] = 'Head is required.';
if ($ptcrt === '') $errors['ptcrt'] = 'Credit To is required.';
if ($res_person === '') $errors['res_person'] = 'Responsible person is required.';
if ($pfrDate === '') $errors['pfrDate'] = 'Completion date is required.';
if (!is_numeric($reqAmt) || floatval($reqAmt) <= 0) $errors['reqAmt'] = 'Enter a valid request amount.';
if ($userMessage === '') $errors['userMessage'] = 'Message is required.';

// === File Validation ===
$allowed_extensions = ['pdf', 'jpg', 'jpeg', 'png', 'xls', 'xlsx', 'doc', 'docx'];
$uploaded_files = [];

if (!empty($_FILES['attachments']['name'][0])) {
    foreach ($_FILES['attachments']['name'] as $filename) {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_extensions)) {
            $errors['attachments'] = 'Invalid file type uploaded.';
            break;
        }
    }
} else if ($directPayId == 0) {
    $errors['attachments'] = 'At least one attachment is required.';
}

if (!empty($errors)) {
    echo json_encode(['status' => 'error', 'errors' => $errors]);
    exit;
}

// === Clean inputs ===
$orgnm        = mysqli_real_escape_string($con, $orgnm);
$prjNm        = mysqli_real_escape_string($con, $prjNm);
$spjNm        = mysqli_real_escape_string($con, $spjNm);
$othrhead     = mysqli_real_escape_string($con, $othrhead);
$ptcrt        = mysqli_real_escape_string($con, $ptcrt);
$res_person   = mysqli_real_escape_string($con, $res_person);
$pfrDate      = mysqli_real_escape_string($con, $pfrDate);
$reqAmt       = mysqli_real_escape_string($con, $reqAmt);
$userMessage  = mysqli_real_escape_string($con, $userMessage);
$linkedwith   = mysqli_real_escape_string($con, $linkedwith);

// === Begin Transaction ===
mysqli_begin_transaction($con);
try {
    if ($directPayId == 0) {
        // === INSERT ===
        $prefix = 'DPL';
        $getLastReq = mysqli_query($con, "SELECT reqNo FROM fin_direct_payments WHERE reqNo LIKE '{$prefix}%' ORDER BY id DESC LIMIT 1");
        $lastNumber = 0;
        if ($row = mysqli_fetch_assoc($getLastReq)) {
            $lastNumber = (int) str_replace($prefix, '', $row['reqNo']);
        }
        $reqNo = $prefix . ($lastNumber + 1);

        $sql = "INSERT INTO fin_direct_payments (paymentType, paymentType_code, createdBy, createdDt, reqNo, orgId, prjId, sprjId, paymentLdrHdId, paymentLedgerTo, paymentLedgerTo_no, reqAmount, attachment, status,stageNo) 
                VALUES ('Debit to Ledger', '5','$created_by','$created_at','$reqNo','$orgnm','$prjNm','$spjNm','$othrhead','$linkedwith','$ptcrt','$reqAmt','', '0','0')";
        if (!mysqli_query($con, $sql)) throw new Exception("Main Insert Failed: " . mysqli_error($con));

        $last_id = mysqli_insert_id($con);

        // === Upload Files To ID-Based Directory ===
        $uploadDir = "Uploads/$last_id/";
        if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

        foreach ($_FILES['attachments']['tmp_name'] as $index => $tmpName) {
            $ext = strtolower(pathinfo($_FILES['attachments']['name'][$index], PATHINFO_EXTENSION));
            $shortString = substr(md5(uniqid(rand(), true)), 0, 6);
            $fileName = time() . '_' . $shortString . '.' . $ext;
            $targetFilePath = $uploadDir . $fileName;
            if (move_uploaded_file($tmpName, $targetFilePath)) {
                $uploaded_files[] = $fileName;
            }
        }
        $attachment_names = implode('#', $uploaded_files);

        // === Update with attachment list ===
        $updateAttachment = "UPDATE fin_direct_payments SET attachment = '$attachment_names' WHERE id = '$last_id'";
        if (!mysqli_query($con, $updateAttachment)) throw new Exception("Attachment Update Failed: " . mysqli_error($con));

        // === Details Insert ===
        $sql1 = "INSERT INTO fin_direct_payments_dtls (directPayid, paymentTypTo_no_Inprocs, paymentTypTo_no_paid, paymentTypTo_no_blnc, pfr_res_prsn, reqAmount, pfr_comp_date) 
                 VALUES ('$last_id', '', '', '', '$res_person','$reqAmt', '$pfrDate')";
        if (!mysqli_query($con, $sql1)) throw new Exception("Details Insert Failed: " . mysqli_error($con));

        // === History Insert ===
        $trail = "INSERT INTO fin_direct_payments_his (directPayid, createdBy, createdDt, status, stageNo, message, dynamicRemark, ip_address) 
                  VALUES ('$last_id','$created_by','$created_at','0','0','$userMessage','Direct Payment Request Created for ledger','$ip_address')";
        if (!mysqli_query($con, $trail)) throw new Exception("Trail Insert Failed: " . mysqli_error($con));

        $approver = checkbutton($con, $menuid, $stageNo, $status, $prjNm, $spjNm, $sessioniddeptid, $reqAmt, 'fin_direct_payments_his', 'directPayid', $last_id, 'createdBy', 'status', $sessionid, 'stageNo', $orgnm);
        $approverarray = array_filter(array_map('trim', explode(',', $approver)));

        foreach ($approverarray as $approverValue) {
            $notificationmsg = "Direct Debit Payment Request Having Request Number $reqNo is Created by $Sessionname and is Pending For Verification from your side.";
            saveNotice($con, $last_id, 'Reverse Mapping', '', "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$last_id&prv='notif'", '', $notificationmsg, $approverValue, $sessionid, $createdDateTime);
        }

        mysqli_commit($con);
        echo json_encode(['status' => 'success', 'message' => 'Direct debit to ledger submitted successfully!']);
        exit;
    } else {
        // === UPDATE ===
        $attachment_names = '';
        if (!empty($_FILES['attachments']['name'][0])) {
            $uploadDir = "Uploads/$directPayId/";
            if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

            foreach ($_FILES['attachments']['tmp_name'] as $index => $tmpName) {
                $ext = strtolower(pathinfo($_FILES['attachments']['name'][$index], PATHINFO_EXTENSION));
                $shortString = substr(md5(uniqid(rand(), true)), 0, 6);
                $fileName = time() . '_' . $shortString . '.' . $ext;
                $targetFilePath = $uploadDir . $fileName;
                if (move_uploaded_file($tmpName, $targetFilePath)) {
                    $uploaded_files[] = $fileName;
                }
            }
            $attachment_names = implode('#', $uploaded_files);
        }

        $attachmentSQL = $attachment_names != '' ? ", attachment = '$attachment_names'" : '';
        $update = "UPDATE fin_direct_payments 
                   SET orgId = '$orgnm', prjId = '$prjNm', sprjId = '$spjNm', paymentLedgerTo = '$linkedwith', paymentLdrHdId = '$othrhead', paymentLedgerTo_no = '$ptcrt', reqAmount = '$reqAmt', status='0', stageNo='0'  $attachmentSQL 
                   WHERE id = '$directPayId'";
        if (!mysqli_query($con, $update)) throw new Exception("Main Update Failed: " . mysqli_error($con));

        $updateDtl = "UPDATE fin_direct_payments_dtls 
                      SET pfr_res_prsn = '$res_person', reqAmount = '$reqAmt', pfr_comp_date = '$pfrDate' 
                      WHERE directPayid = '$directPayId'";
        if (!mysqli_query($con, $updateDtl)) throw new Exception("Details Update Failed: " . mysqli_error($con));

        $trail = "INSERT INTO fin_direct_payments_his (directPayid, createdBy, createdDt, `status`, stageNo, `message`, dynamicRemark, ip_address) 
                  VALUES ('$directPayId','$created_by','$created_at','0','0','$userMessage','Direct Payment Request Updated','$ip_address')";
        if (!mysqli_query($con, $trail)) throw new Exception("Trail Update Failed: " . mysqli_error($con));

        $approver = checkbutton($con, $menuid, $stageNo, $status, $prjNm, $spjNm, $sessioniddeptid, $reqAmt, 'fin_direct_payments_his', 'directPayid', $directPayId, 'createdBy', 'status', $sessionid, 'stageNo', $orgnm);
        $approverarray = array_filter(array_map('trim', explode(',', $approver)));

        foreach ($approverarray as $approverValue) {
            $notificationmsg = "Direct Debit Payment Request Having Request Number $reqNo is Created by $Sessionname and is Pending For Verification from your side.";
            saveNotice($con, $directPayId, 'Reverse Mapping', '', "finance/DirectPayment/vwPO-L-JO-LDirectPayments.php?id=$directPayId&prv='notif'", '', $notificationmsg, $approverValue, $sessionid, $createdDateTime);
        }

        mysqli_commit($con);
        echo json_encode(['status' => 'success', 'message' => 'Direct debit to ledger updated successfully!']);
        exit;
    }
} catch (Exception $e) {
    mysqli_rollback($con);
    echo json_encode(['status' => 'error', 'errors' => ['database' => $e->getMessage()]]);
    exit;
}
