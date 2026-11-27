<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
//======================================================================================
# Module Name: Finance Module
# Page Name: SHMRN Supplier invocie Entry Form . By Sreedhar Panigrahi
# About Page: This page is used for Supplier invoice entry Form php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 12-03-2025
# Modification By: Sreedhar Panigrahi
# Modification Date: 
# Database Tables: 
//======================================================================================
$createdDate = date('Y-m-d');
$createdDateTime = date('Y-m-d H:i:s');
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
$sessionid = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];
$msg = '';
$url = "finance/supplierAll/Short_supply_supplier_entrylist.php";
$menuid = getMenuById($con, $url);
$sessioniddeptid = getdeptid($con, $sessionid);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'NewInvEntry') {
    $doaction = '';
    $parentMRNid = $_POST['parentMRNid'];
    $ParentMRNsInvId = $_POST['ParentMRNsInvId'];
    $smrnID = $_POST['smrnID'];
    $invno = mysqli_real_escape_string($con, $_POST['invno']);

    $pono = $_POST['pono'];
    $prj_id = $_POST['prj_id'];
    $sprj_id = $_POST['sprj_id'];
    $suplr_id = $_POST['suplr_id'];
    $org_id = $_POST['org_id'];
    $smrndt = date('Y-m-d', strtotime($_POST['smrndt']));
    $challan_dt = date('Y-m-d', strtotime($_POST['challan_dt']));
    $isTcs = $_POST['isTcs'];
    $tcsCategory = $_POST['tcsCategory'];
    $tcsPercent = $_POST['tcsPercent'];
    $tcsValue = $_POST['tcsValue'];
    $descpp = mysqli_real_escape_string($con, $_POST['descpp']);

    $stageNo = 0;
    $status = 0;

    // Start the transaction
    mysqli_begin_transaction($con);

    try {
        $count = 0;
        $sqlcheck = mysqli_query($con, "SELECT COUNT(suplr_inv_id) as count FROM fin_inv_proc_supplier_SHMRN WHERE suplr_inv_id = '$ParentMRNsInvId'");
        $row = mysqli_fetch_assoc($sqlcheck);
        $count = $row['count'] ? $row['count'] : 0;

        $invno = ($count == 0) ? $invno . '-SHMRN' : $invno . '-SHMRN' . $count;

        $mainTablequery = mysqli_query($con, "INSERT INTO `fin_inv_proc_supplier_SHMRN`
            (`suplr_inv_id`, `smrn_id`, `po_no`, `invNo`, `smrn_dt`, `suplr_id`, `org_id`,`prj_id`,`sprj_id`, `challan_dt`, `is_tcs`, `tcs_types`, `tcs_prcnt`, `tcs_amount`, `created_by`, `created_dt`, `status`, `stageNo`) 
            VALUES ('$ParentMRNsInvId', '$smrnID', '$pono', '$invno', '$smrndt', '$suplr_id', '$org_id','$prj_id','$sprj_id', '$challan_dt', '$isTcs', '$tcsCategory', '$tcsPercent', '$tcsValue', '$sessionid', '$createdDateTime', '$status', '$stageNo')");

        if (!$mainTablequery) {
            throw new Exception('Error inserting into fin_inv_proc_supplier_SHMRN: ' . mysqli_error($con));
        }

        $mainTablD = mysqli_insert_id($con);
        $Alltotvalue = 0;
        // Insert into `transport_details` table
        for ($i = 0; $i < count($_POST['type']); $i++) {
            $type = $_POST['type'][$i];
            $material_name = $_POST['material_name'][$i];
            $material_nameID = $_POST['material_nameID'][$i];
            $hsn_code = $_POST['hsn_code'][$i];
            $material_uom = $_POST['material_uom'][$i];
            $actul_qty = $_POST['actul_qty'][$i];
            $rt = $_POST['rt'][$i];
            $amnt = $_POST['amnt'][$i];
            $igst = $_POST['igst'][$i];
            $igstAmount = $amnt * $igst / 100;
            $cgst = $_POST['cgst'][$i];
            $cgstAmount = $amnt * $cgst / 100;
            $sgst = $_POST['sgst'][$i];
            $sgstAmount = $amnt * $sgst / 100;
            $gstamnt = $_POST['gstamnt'][$i];
            $totalamnt = $_POST['totalamnt'][$i];
            $Alltotvalue +=$totalamnt;
            $detailsTableQuery = mysqli_query($con, "INSERT INTO `fin_inv_proc_meterial_shmrn`
                (`shmrn_inv_id`, `type`, `matrial_id`, `descp`, `hsn`, `uom`, `actual_qty`, `actual_rate`, `actual_total`, `actual_igst`, `actual_igstAmnt`, `actual_cgst`, `actual_cgstAmnt`, `actual_sgst`, `actual_sgstAmnt`, `actual_totl_gstAmnt`, `actual_grandTotl`) 
                VALUES ('$mainTablD', '$type', '$material_nameID', '$material_name', '$hsn_code', '$material_uom', '$actul_qty', '$rt', '$amnt', '$igst', '$igstAmount', '$cgst', '$cgstAmount', '$sgst', '$sgstAmount', '$gstamnt', '$totalamnt')");

            if (!$detailsTableQuery) {
                throw new Exception('Error inserting into fin_inv_proc_meterial_shmrn: ' . mysqli_error($con));
            }
        }
        $Alltotvalue +=$tcsValue;
        
        
        $smrnstoryquery = mysqli_query($con, "UPDATE `fin_inv_proc_supplier_SHMRN` SET `totinvoiceAmnt`='$Alltotvalue' WHERE id='$mainTablD'");

        if (!$smrnstoryquery) {
            throw new Exception('Error Update into fin_inv_proc_supplier_SHMRN: ' . mysqli_error($con));
        }

        // History log insertion
        $Historyquery = mysqli_query($con, "INSERT INTO `fin_inv_proc_supplier_history_shmrn`
            (`shmrn_inv_id`, `stageNo`, `status`, `remark`, `descp`, `created_by`, `created_dt`, `ip_address`) 
            VALUES ('$mainTablD', '$stageNo', '$status', 'Created', '$descpp', '$sessionid', '$createdDateTime', '$user_ip')");

        if (!$Historyquery) {
            throw new Exception('Error inserting into fin_inv_proc_supplier_history_shmrn: ' . mysqli_error($con));
        }

        // Update in smrn table 
        $smrnstoryquery = mysqli_query($con, "UPDATE `prj_smrn` SET `is_supplier_assign_smrn`='1' WHERE id='$smrnID'");

        if (!$smrnstoryquery) {
            throw new Exception('Error inserting into prj_smrn: ' . mysqli_error($con));
        }

        // Commit the transaction
        mysqli_commit($con);

        // Notification handling
        $invoice_Value = 0; // Ensure variable is defined
        $adj_no = ''; // Ensure variable is defined
        $approver = getapprover($con, $menuid, $stageNo, $status, $prj_id, $sprj_id, $sessioniddeptid, $invoice_Value, $sessionid);
        $approverarray = strpos($approver, ',') !== false ? array_map('trim', explode(',', $approver)) : [trim($approver)];

        foreach ($approverarray as $approverValue) {
            $notificationmsg = "Short Supply MRN Supplier Invoice having request Number " . $adj_no . " Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending For Verification";
            saveNotice($con, $mainTablD, 'SHMRN Supplier Invoice', '', "/finance/supplierAll/supplier_InvGenrate_shmrn.php?smrn=$smrnID&parentMRN=$parentMRNid", '', $notificationmsg, $approverValue, $sessionid, $createdDateTime);
        }

        echo json_encode(['status' => 'success', 'action' => '0', 'message' => 'Invoice submitted successfully']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}
