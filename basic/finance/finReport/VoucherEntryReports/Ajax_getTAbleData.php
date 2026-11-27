<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
require_once('../../dbFun.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Finance Module
# Page Name: Supplier/Venodr Voucher (purches PO )Entry List. 
# About Page: This page is used for Detect proxy payment and transction.
# Creation By: Sreedhar Panigrahi
# Creation Date: 04-09-2025
# Modification By: Sreedhar Panigrahi
# Modification Date:  07-11-2025
# Linked Page(s): Ajax_getTAbleData.php
# Database Tables: 
//======================================================================================
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

if (session_id() == "") {
    session_start();
}
$db = new Dbfun($con);

$query = $_POST['query'];
$limit = $_POST['limit'];
$pageName = $_POST['pageNam'];

$page = 1;
if ($_POST['page']) {
    if ($_POST['page'] > 1) {
        $start = (($_POST['page'] - 1) * $limit);
        $page = $_POST['page'];
    } else {
        $start = 0;
    }
} else if (isset($_SESSION['pgNum'])) {
    if ($_POST['start'] == 0) {
        $start = 0;
    } else {
        $start = (($_SESSION['pgNum'] - 1) * $limit);
        $page = $_SESSION['pgNum'];
    }
} else {
    $start = 0;
}
if ($_POST['limit'] != 0) {
    $filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
}
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;

$output = '';
$output1 = '';
$output33 = '';


if ($pageName == 'SupplierReport') {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {

            $suplrId = $fetchp->id;
            $supplier_name = $fetchp->supplier_name;
            $sup_tin_no = $fetchp->sup_tin_no;
            $supplier_address = $fetchp->supplier_address;
            $created_on = $fetchp->created_on;
            $totBilledInvoiceValue = $fetchp->totBilledInvoiceValue;

            // Generate table row
            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center vlnSp">' . $i . '</td>';

            // Supplier Name
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($supplier_name) ? htmlspecialchars($supplier_name) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // TIN Number
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($sup_tin_no) ? htmlspecialchars($sup_tin_no) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Supplier Address
            $output .= '<td class="text-justify vlnSp">';
            $output .= !empty($supplier_address) ? htmlspecialchars($supplier_address) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Created Date
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($created_on) ? date('d-m-Y', strtotime($created_on)) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Billed Invoice Value
            $output .= '<td class="text-right vlnSp">';
            $output .= isset($totBilledInvoiceValue) ? $db->formatIndianCurrencySP($totBilledInvoiceValue, '1') : '<p class="text-danger">Not Generated </p>';
            $output .= '</td>';

            // Download Button
            $output .= '<td class="text-right vlnSp">';
            if (!empty($suplrId)) {
                $output .= '<button type="button" class="btn btn-danger btn-xs" onclick="DownlodMeExl(' . (int)$suplrId . ')"> <i class="fa-solid fa-receipt"></i> Download </button>';
            } else {
                $output .= '<button type="button" class="btn btn-danger btn-xs" disabled>  <i class="fa-solid fa-receipt"></i> Download </button>';
            }
            $output .= '</td>';

            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center">  <td colspan="7">  <b style="color:red;">No data was found. Please try your request again!</b> </td> </tr>';
    }
} else if ($pageName == 'ApvInvReportSupplier') {
    $url = "finance/supplierAll/mngsplrinvproc.php";
    $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
        $i = $start + 1;

        while ($fetchp = mysqli_fetch_object($statement)) {
            $invId = $fetchp->invId;
            $mrnNo = $fetchp->mrnNo;
            $organisation = $fetchp->organisation;
            $invoice_number = $fetchp->invoice_number;
            $po_no = $fetchp->po_no;
            $fullname = $fetchp->fullname;
            $supplier_name = $fetchp->supplier_name;
            $status = $fetchp->apv_status;
            $stageNo = $fetchp->curent_aprvl_stage;
            $createdDt = $fetchp->invoice_created_on;
            $finlApvdDt = $fetchp->latest_action_date;
            $total_billed_value = $fetchp->total_billed_value;
            $organisation_id = $fetchp->orgId;
            $createdBy = $fetchp->crbyid;

            $CreatorDptId = getdeptid($con, $createdBy);

            // Handle dates safely
            $created_on = !empty($createdDt) ? date('d-m-Y H:i', strtotime($createdDt)) : '<p class="text-danger">Not Available</p>';
            $finlApvdDt = !empty($finlApvdDt) ? date('d-m-Y H:i', strtotime($finlApvdDt)) : '<p class="text-danger">Not Available</p>';

            // Status details
            $statusNM = getstatus($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $invId, 'remarks', 'act_status');
            $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $invId, $status, 'created_by', 'act_status');

            $SpStatusFun  = getStsandStsdtlsStyle($status);
            $ststyle = $SpStatusFun['ststyle'];
            $stsbatch = $SpStatusFun['stsbatch'];
            $detststyle = $SpStatusFun['detststyle'];

            // Generate table row
            $output .= '<tr style="vertical-align:middle;">';
            $output .= '<td class="text-center vlnSp">' . $i . '</td>';

            // Supplier Name
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($supplier_name) ? htmlspecialchars($supplier_name) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // MRN No
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($mrnNo) ? htmlspecialchars($mrnNo) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Invoice Number
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($invoice_number) ? htmlspecialchars($invoice_number) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // PO No
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($po_no) ? htmlspecialchars($po_no) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Organisation
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($organisation) ? htmlspecialchars($organisation) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Created By (Full Name)
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($fullname) ? htmlspecialchars($fullname) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Total Billed Value
            $output .= '<td class="text-right vlnSp">';
            $output .= isset($total_billed_value) ? $db->formatIndianCurrencySP($total_billed_value, '1') : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Status
            $output .= '<td class="text-center fw-bold"><span class="' . $ststyle . ' ' . $stsbatch . '" style="width:100%">';
            $output .= !empty($statusNM) ? htmlspecialchars($statusNM) : '<p class="text-danger">Not Available</p>';
            $output .= '</span></td>';

            // Status Details
            $output .= '<td class="text-center ' . $detststyle . '">';
            $output .= !empty($data) ? htmlspecialchars($data) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';


            $output .= '<td class="text-center vlnSp">' . $created_on . '</td>';    // Created On
            $output .= '<td class="text-center vlnSp">' . $finlApvdDt . '</td>'; // Final Approved Date
            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="12"> <b style="color:red;">No data was found. Please try your request again!</b></td></tr>';
    }
} else if ($pageName == 'VendorReport') {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {

            $vendorId = $fetchp->id;
            $vendor_name = $fetchp->vendor_name;
            $tin_no = $fetchp->tin_no;
            $vendor_address = $fetchp->vendor_address;
            $created_on = $fetchp->created_on;
            $totBilledInvoiceValue = $fetchp->totBilledInvoiceValue;

            // Generate table row
            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center vlnSp">' . $i . '</td>';

            // Vendor Name
            $output .= '<td class="text-left vlnSp">';
            $output .= !empty($vendor_name) ? htmlspecialchars($vendor_name) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // TIN Number
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($tin_no) ? htmlspecialchars($tin_no) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Vendor Address
            $output .= '<td class="text-justify vlnSp">';
            $output .= !empty($vendor_address) ? htmlspecialchars($vendor_address) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Created Date
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($created_on) ? date('d-m-Y', strtotime($created_on)) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Billed Invoice Value
            $output .= '<td class="text-right vlnSp">';
            $output .= isset($totBilledInvoiceValue) ? $db->formatIndianCurrencySP($totBilledInvoiceValue, '1') : '<p class="text-danger">Not Generated</p>';
            $output .= '</td>';

            // Download Button
            $output .= '<td class="text-center vlnSp">';
            if (!empty($vendorId)) {
                $output .= '<button type="button" class="btn btn-danger btn-xs" onclick="DownlodMeExl(' . (int)$vendorId . ')"> <i class="fa-solid fa-receipt"></i> Download </button>';
            } else {
                $output .= '<button type="button" class="btn btn-danger btn-xs" disabled>  <i class="fa-solid fa-receipt"></i> Download </button></td>';
            }
            $output .= '</td>';

            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"> <td colspan="7"><b style="color:red;">No data was found. Please try your request again!</b></td> </tr>';
    }
} else if ($pageName == 'ApvInvReportVndor') {
    $url = "finance/VendorAll/VendorInvApv.php";
    $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
        $i = $start + 1;

        while ($fetchp = mysqli_fetch_object($statement)) {
            $invId = $fetchp->invId;
            $organisation = $fetchp->organisation;
            $invoice_number = $fetchp->invoice_number;
            $jon = $fetchp->jon;
            $fullname = $fetchp->fullname;
            $vendor_name = $fetchp->vendor_name;
            $status = $fetchp->status;
            $stageNo = $fetchp->stageNo;
            $createdDt = $fetchp->invoice_created_on;
            $finlApvdDt = $fetchp->latest_action_date;
            $total_billed_value = $fetchp->total_billed_value;
            $organisation_id = $fetchp->orgId;
            $createdBy = $fetchp->crbyid;

            $CreatorDptId = getdeptid($con, $createdBy);

            // Handle dates safely
            $created_on = !empty($createdDt) ? date('d-m-Y', strtotime($createdDt)) : '<p class="text-danger">Not Available</p>';
            $finlApvdDt = !empty($finlApvdDt) ? date('d-m-Y H:i', strtotime($finlApvdDt)) : '<p class="text-danger">Not Available</p>';

            // Status details
            $statusNM = getstatus($con, 'fin_voucher_history', 'voucher_id', $invId, 'remark', 'status');
            $data = statuswithother($con, 'fin_voucher_history', 'voucher_id', $invId, $status, 'created_by', 'status');

            $SpStatusFun  = getStsandStsdtlsStyle($status);
            $ststyle = $SpStatusFun['ststyle'];
            $stsbatch = $SpStatusFun['stsbatch'];
            $detststyle = $SpStatusFun['detststyle'];

            // Generate table row
            $output .= '<tr style="vertical-align:middle;">';
            $output .= '<td class="text-center vlnSp">' . $i . '</td>';

            // Supplier Name
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($vendor_name) ? htmlspecialchars($vendor_name) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Invoice Number
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($invoice_number) ? htmlspecialchars($invoice_number) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // PO No
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($jon) ? 'Jo- ' . $jon : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Organisation
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($organisation) ? htmlspecialchars($organisation) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Created By (Full Name)
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($fullname) ? htmlspecialchars($fullname) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Total Billed Value
            $output .= '<td class="text-right vlnSp">';
            $output .= isset($total_billed_value) ? $db->formatIndianCurrencySP($total_billed_value, '1') : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Status
            $output .= '<td class="text-center fw-bold"><span class="' . $ststyle . ' ' . $stsbatch . '" style="width:100%">';
            $output .= !empty($statusNM) ? htmlspecialchars($statusNM) : '<p class="text-danger">Not Available</p>';
            $output .= '</span></td>';

            // Status Details
            $output .= '<td class="text-center ' . $detststyle . '">';
            $output .= !empty($data) ? htmlspecialchars($data) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';


            $output .= '<td class="text-center vlnSp">' . $created_on . '</td>';    // Created On
            $output .= '<td class="text-center vlnSp">' . $finlApvdDt . '</td>'; // Final Approved Date
            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="12"> <b style="color:red;">No data was found. Please try your request again!</b></td></tr>';
    }
} else if ($pageName == 'JournalExpense') {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {

            $nameId = $fetchp->id;
            $name = $fetchp->name;
            $employee_id = $fetchp->employee_id;
            $position = $fetchp->position;
            $dept_name = $fetchp->dept_name;
            $displayName = $name . ' -' . $employee_id . ' [' . $position . ' ] , ('  . $dept_name . ')';

            $sqlsum  = mysqli_query($con, "SELECT SUM(total_amount) as TotalExpJentAmount FROM `exp_journal_entry` WHERE employee_name ='$nameId' AND finl_aprvl = '1'");
            $numRows = mysqli_num_rows($sqlsum);
            if ($numRows > 0) {
                $sqlFetch  = mysqli_fetch_object($sqlsum);
                $ToalAmount = $sqlFetch->TotalExpJentAmount;
            }

            // Generate table row
            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center vlnSp">' . $i . '</td>';

            // Vendor Name
            $output .= '<td class="text-left vlnSp">';
            $output .= !empty($displayName) ? htmlspecialchars($displayName) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Billed Invoice Value
            $output .= '<td class="text-right vlnSp">';
            $output .= isset($ToalAmount) ? $db->formatIndianCurrencySP($ToalAmount, '1') : '<p class="text-danger">Not Generated</p>';
            $output .= '</td>';

            // Download Button
            $output .= '<td class="text-center vlnSp">';
            if (!empty($nameId)) {
                $output .= '<button type="button" class="btn btn-danger btn-xs" onclick="DownlodMeExl(' . (int)$nameId . ')"> <i class="fa-solid fa-receipt"></i> Download </button>';
            } else {
                $output .= '<button type="button" class="btn btn-danger btn-xs" disabled>  <i class="fa-solid fa-receipt"></i> Download </button></td>';
            }
            $output .= '</td>';

            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"> <td colspan="7"><b style="color:red;">No data was found. Please try your request again!</b></td> </tr>';
    }
} else if ($pageName == 'ApvJrnlExpEntryEmployee') {


    if ($total_data > 0) {
        $i = $start + 1;

        while ($fetchp = mysqli_fetch_object($statement)) {

            $id = $fetchp->id;
            $ref_no = $fetchp->ref_no;
            $employee_name = $fetchp->employee_name;
            $total_amount = $fetchp->total_amount;
            $finl_aprvl = $fetchp->finl_aprvl;
            $is_new = $fetchp->is_new;
            $CreatedDt = $fetchp->CreatedDt;
            $pname = $fetchp->pname;
            $spname = $fetchp->spname;
            $organisation = $fetchp->organisation;
            $fullname = $fetchp->fullname;

            // below is commented as main table is now udpated
            if ($is_new == '1') {
                // $sqlcheck = mysqli_query($con, "SELECT created_on FROM exp_journal_approval_new WHERE jrnl_id='$id' AND aprvl_stg ='3' ORDER BY id DESC LIMIT 1 ");
                // $sqkFetch  = mysqli_fetch_object($sqlcheck);
                // $finlApvdDt = $sqkFetch->created_on;
                $statusNM = 'Approved..';
            } else {
                // $sqlcheck = mysqli_query($con, "SELECT fin_hd_appv_dt,final_apv_dt FROM exp_journal_approval WHERE journal_id='$id' ORDER BY id DESC LIMIT 1 ");
                // $sqkFetch  = mysqli_fetch_object($sqlcheck);
                // $fin_hd_appv_dt = $sqkFetch->fin_hd_appv_dt;
                // $final_apv_dt = $sqkFetch->final_apv_dt;
                // if (is_null($final_apv_dt)) {
                //     $finlApvdDt = $fin_hd_appv_dt;
                // } else {
                //     $finlApvdDt = $final_apv_dt;
                // }
                $statusNM = 'Approved';
            }

            $finlApvdDt = $fetchp->lastUpdateDt; // newly added by updating the main table 

            // Handle dates safely
            $created_on = !empty($CreatedDt) ? date('d-m-Y', strtotime($CreatedDt)) : '<p class="text-danger">Not Available</p>';
            if (!empty($finlApvdDt) && $finlApvdDt != '0000-00-00' && $finlApvdDt != '0000-00-00 00:00:00') {
                $finlApvdDt = date('d-m-Y H:i', strtotime($finlApvdDt));
            } else {
                $finlApvdDt = '<p class="text-danger">Not Available</p>';
            }


            // Generate table row
            $output .= '<tr style="vertical-align:middle;">';
            $output .= '<td class="text-center vlnSp">' . $i . '</td>';

            // Supplier Name
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($fullname) ? htmlspecialchars($fullname) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Invoice Number
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($ref_no) ? htmlspecialchars($ref_no) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Organisation
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($organisation) ? htmlspecialchars($organisation) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // PO No
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($pname) ?  $pname : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Created By (Full Name)
            $output .= '<td class="text-center vlnSp">';
            $output .= !empty($spname) ? htmlspecialchars($spname) : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Total Billed Value
            $output .= '<td class="text-right vlnSp">';
            $output .= isset($total_amount) ? $db->formatIndianCurrencySP($total_amount, '1') : '<p class="text-danger">Not Available</p>';
            $output .= '</td>';

            // Status
            $output .= '<td class="text-center fw-bold"><span class="appstyle badgeapproved" style="width:100%">';
            $output .= !empty($statusNM) ? htmlspecialchars($statusNM) : '<p class="text-danger">Not Available</p>';
            $output .= '</span></td>';

            $output .= '<td class="text-center vlnSp">' . $created_on . '</td>';    // Created On
            $output .= '<td class="text-center vlnSp">' . $finlApvdDt . '</td>'; // Final Approved Date
            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="12"> <b style="color:red;">No data was found. Please try your request again!</b></td></tr>';
    }
} else if ($pageName == 'ApvAdjustmentEntryInv') {
    $url = "finance/AdjustmentAll/adjustmentEntList.php";
    $menuid = getMenuById($con, $url);
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {

            $parentTableId = $fetchp->AdjId;
            $invno = $fetchp->adj_no;
            $organisation = $fetchp->organisation;
            $InvAmount = $db->formatIndianCurrencySP($fetchp->InvAmount, '1');
            $InvDAte = date('d-m-Y', strtotime($fetchp->entry_date));
            $entry_date = date('d-m-Y', strtotime($fetchp->manualdate));
            $enterby = $fetchp->enterby;
            $empcode = $fetchp->empcode;
            $status = $fetchp->status;
            $pname  = (!empty($fetchp->pname))  ? $fetchp->pname  : '<p class="text-danger">Not Available</p>';
            $spname = (!empty($fetchp->spname)) ? $fetchp->spname : '<p class="text-danger">Not Available</p>';

            $stageNo = $fetchp->stageNo;
            $finlApvdDt = date('d-m-Y h:i:s a', strtotime($fetchp->updated));
            $deptid = getdeptid($con, $empcode);

            if ($status == 0 || $status == 2) {
                $stsdetails = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, $InvAmount, $empcode, 'adjustment_actn_history', 'adj_id', 'createdBy', 'status', 'id', $parentTableId, 'stageNo');
            } else {
                $stsdetails = statuswithother($con, 'adjustment_actn_history', 'adj_id', $parentTableId, $status, 'createdBy', 'status');
            }
            $stname = getstatus($con, 'adjustment_actn_history', 'adj_id', $parentTableId, 'remark', 'status');
            if ($stname == 'Not Available' && $status == 0) $stname = 'Pending';

            $SpStatusFun  = getStsandStsdtlsStyle($status);
            $ststyle = $SpStatusFun['ststyle'];
            $stsbatch = $SpStatusFun['stsbatch'];
            $detststyle = $SpStatusFun['detststyle'];

            $drList = [];
            $crList = [];
            $name = '';
            $col_nms = '';

            // Fetch credit and debit details
            $result = mysqli_query($con, "SELECT * FROM adjustment_entry_details WHERE adj_id='$parentTableId'");
            while ($fetchp = mysqli_fetch_object($result)) {
                $dc_typ = $fetchp->dc_typ;  // Debit or Credit 
                $inv_typ = $fetchp->inv_typ;  // Particular or Category
                $nm = $fetchp->nm;  // Head type or name
                $dbt = $fetchp->dbt;  // Debit amount
                $crdt = $fetchp->crdt;  // Credit amount


                $getbmsqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype`  WHERE id='$inv_typ' AND `status`='1'");
                while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                    $id = $fthbms->id;
                    $subtypenm = $fthbms->subtypenm;
                    $lnkwith = $fthbms->lnkwith;
                    $col_nm = $fthbms->col_nm;
                }
                if ($col_nm != '') {
                    $qury = mysqli_query($con, "SELECT id,$col_nm FROM $lnkwith WHERE id='$nm'");
                    while ($row = mysqli_fetch_object($qury)) {
                        $col_nms = $row->$col_nm;
                    }
                } else $col_nms = "NA";

                $trans_for1 = $fetchp->trans_for;
                if ($inv_typ == 12 && $trans_for1 == 2) {
                    $trans_for = 'RESCO';
                    $prj = $fetchp->prj;
                    $subprj = $fetchp->subprj;
                    $unit = $fetchp->unit;
                    /* get project name*/
                    $get_prj = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE id='$prj' ");
                    $fthprj = mysqli_fetch_object($get_prj);
                    $project_name = $fthprj->pname;
                    /* get sub project name*/
                    $get_subprj = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE id='$subprj' ");
                    $fth_subprj = mysqli_fetch_object($get_subprj);
                    $sub_prjname = $fth_subprj->spname;
                    /* get unit name*/
                    $get_untdtls = mysqli_query($con, "SELECT `id`, `unitname` FROM `resco_unitbill` WHERE `id`='$unit'");
                    $ftch_untdtls = mysqli_fetch_object($get_untdtls);
                    $unit_name = $ftch_untdtls->unitname;
                    $name = "<b>" . $col_nms . " (Client),  </b>" . $trans_for . " (Type)," . $project_name . " (Project), " . $sub_prjname . " (Subproject), " . $unit_name . " (Unit)";
                } else if ($inv_typ == 12 && $trans_for1 == 1) {
                    $trans_for = 'EPC';
                    $name = "<b>" .  $col_nms . " (Client), </b>" . $trans_for . " (Type)";
                } else $name = "<b>" . $col_nms . "</b>";



                // Categorize into Credit or Debit columns
                if ($dc_typ == '1') {
                    $drList[] = "{$subtypenm} -> " . " {$name}  ( " . $db->formatIndianCurrencySP($dbt, '1') . " )";
                } elseif ($dc_typ == '2') {
                    $crList[] = "{$subtypenm} -> " . "{$name} ( " . $db->formatIndianCurrencySP($crdt, '1') . " )";
                }
            }

            // Generate table row
            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center">' . $invno . '</td>';
            $output .= '<td>' . $organisation . '</td>';
            $output .= '<td>' . $pname . '</td>';
            $output .= '<td>' . $spname . '</td>';

            $output .= '<td class="text-left">';
            if (!empty($drList)) {
                $output .= '<ul class="list-group mb-0">';
                foreach ($drList as $drNames) {
                    $output .= '<li class="list-group-item p-1">' . $drNames . '</li>';
                }
                $output .= '</ul>';
            }
            $output .= '</td>';
            $output .= '<td class="text-left">';
            if (!empty($crList)) {
                $output .= '<ul class="list-group mb-0">';
                foreach ($crList as $crName) {
                    $output .= '<li class="list-group-item p-1">' . $crName . '</li>';
                }
                $output .= '</ul>';
            }
            $output .= '</td>';
            $output .= '<td class="text-right vlnSp">' . $InvAmount . '</td>';
            $output .= '<td>' . $enterby . '</td>';
            $output .= '<td class="text-center vlnSp">' . $entry_date . '</td>';
            $output .= '<td class="text-center fw-bold vlnSp"><span class="' . $ststyle . ' ' . $stsbatch . '" style="width:100%">' . $stname . '</span></td>';
            $output .= '<td class="text-center vlnSp' . $detststyle . '">' . $stsdetails . '</td>';
            $output .= '<td class="text-center vlnSp">' . $finlApvdDt . '</td>'; // Final Approved Date
            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="12"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
    }
} else if ($pageName == 'ApvTransoprtEntryInv') {
    $url = "finance/TransportAll/TransportApvList.php";
    $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
        $i = $start + 1;
        while ($row = mysqli_fetch_object($statement)) {

            // Map fields directly
            $parentTableId = $row->mainId;
            $invno         = $row->invno;
            $cinvno        = $row->cinvno;
            $organisation  = $row->organisation;
            $subprojid     = $row->subproj;
            $projid        = $row->project;
            $pname         = $row->pname;
            $spname        = $row->spname;
            $sname         = $row->sname;
            $status        = $row->status;
            $stageNo       = $row->stageNo;
            $transport_name = $row->transport_name;
            $empcode       = $row->empcode;
            $enterby       = $row->enterby;

            // Dates
            $cdat          = date('d-m-Y', strtotime($row->cdat));
            $updt          = date('d-m-Y H:i:s', strtotime($row->updt));
            $userdate      = date('d-m-Y', strtotime($row->userdate));

            // Currency formatting
            $inv_tot_Amt   = $db->formatIndianCurrencySP($row->inv_tot_Amt, '1');

            // Department
            $deptid        = getdeptid($con, $empcode);

            // Status details
            $stsdetails = statuswithother($con, 'transport_actn_history', 'trns_id', $parentTableId, $status, 'created_by', 'status');

            $stname = getstatus($con, 'transport_actn_history', 'trns_id', $parentTableId, 'remark', 'status');

            $SpStatusFun = getStsandStsdtlsStyle($status);

            $ststyle    = $SpStatusFun['ststyle'];
            $stsbatch   = $SpStatusFun['stsbatch'];
            $detststyle = $SpStatusFun['detststyle'];

            // Build row
            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center">' . safeCell($invno) . '</td>';
            $output .= '<td>' . safeCell($organisation) . '</td>';
            $output .= '<td>' . safeCell($pname) . '</td>';
            $output .= '<td>' . safeCell($spname) . '</td>';
            $output .= '<td>' . safeCell($transport_name) . '</td>';
            $output .= '<td class="text-center">' . safeCell($userdate) . '</td>';
            $output .= '<td class="text-center">' . safeCell($inv_tot_Amt) . '</td>';
            $output .= '<td class="text-center">' . safeCell($enterby) . '</td>';
            $output .= '<td class="text-center">' . $cdat . '</td>';

            $output .= '<td class="text-center fw-bold"> <span class="' . $ststyle . ' ' . $stsbatch . '" style="width:100%"> ' . $stname . ' </span> </td>';
            $output .= '<td class="text-center ' . $detststyle . '">' . $stsdetails . '</td>';
            $output .= '<td class="text-center">' . $updt . '</td>';
            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="11"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
    }
}


$total_links = ceil($total_data / $limit);
$page_links = [];
$side_count = 1;
$start = max(1, $page - $side_count);
$end = min($total_links, $page + $side_count);

// Calculate actual data range being shown
$showing_start = ($page - 1) * $limit + 1;
$showing_end = min($total_data, $page * $limit);

if ($start > 2) {
    $page_links[] = 1;
    $page_links[] = 2;
    $page_links[] = '...';
} else {
    for ($i = 1; $i < $start; $i++) {
        $page_links[] = $i;
    }
}

for ($i = $start; $i <= $end; $i++) {
    $page_links[] = $i;
}

if ($end < $total_links - 2) {
    $page_links[] = '...';
    $page_links[] = $total_links - 1;
    $page_links[] = $total_links;
} else {
    for ($i = $end + 1; $i <= $total_links; $i++) {
        $page_links[] = $i;
    }
}

$output1 = '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
    Showing ' . $showing_start . ' to ' . $showing_end . ' of ' . $total_data . ' entries
</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right" style="padding-right:0px">
    <div class="pagination-container">
        <nav>
            <ul class="pagination m-0">';

if ($page > 1) {
    $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(1)">First</a></li>';
    $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . ($page - 1) . ')">Previous</a></li>';
} else {
    $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">First</a></li>';
    $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
}

foreach ($page_links as $p) {
    if ($p === '...') {
        $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
    } elseif ($p == $page) {
        $output1 .= '<li class="page-item active"><a class="page-link" href="#">' . $p . '</a></li>';
    } else {
        $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $p . ')">' . $p . '</a></li>';
    }
}

if ($page < $total_links) {
    $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . ($page + 1) . ')">Next</a></li>';
    $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $total_links . ')">Last</a></li>';
} else {
    $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
    $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
}

$output1 .= '</ul></nav></div></div>';



$response["tbl"] = $output;
$response["pgHtml"] = $output1;
$response["text"] = $output33;

echo json_encode($response);



function safeCell($value)
{
    return (!empty($value) ? $value : '<p class="text-danger">Not available</p>');
}
