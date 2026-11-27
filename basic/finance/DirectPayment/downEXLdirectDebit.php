<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Finance Module
# Page Name: Direct Debit  excel downlod. By Sreedhar Panigrahi
# About Page: This page is used for Direct debit payment request data download in EXCEL
# Creation By: Sreedhar Panigrahi
# Creation Date: 18-06-2025
# Modification By: Sreedhar Panigrahi
# Modification Date: 18-06-2025
# Database Tables: fin_directPayment, fin_directpayments_his
//======================================================================================
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=Direct_Debit_Payments.csv");
header("Pragma: no-cache");
header("Expires: 0");
$output = fopen("php://output", "w");

if (session_id() == "") {
    session_start();
}
$query = $_POST['query'];
$caltype = $_POST['caltype'];
$pageName = $_POST['pageNam'];

$stme12 = mysqli_query($con, $query);
$total_data = mysqli_num_rows($stme12);


function shownamefromidAlt($con, $fieldname, $table, $where)
{
    $qry = "SELECT $fieldname FROM $table WHERE $where ";
    $result = $con->query($qry);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fieldname = $row[$fieldname];
        }
        return $fieldname;
    }
}
$url = "finance/DirectPayment/directPaylist.php";
$menuid = getMenuById($con, $url);
$start = 0;
if ($caltype == '99') {
    fputcsv($output, array('Sl No', 'Request Type', 'Requset No', 'Organisation', 'Project', 'Sub-Project', 'Head', 'Particular', 'Order Number', 'Request Amount', 'Created By', 'Created Ddate', 'Status', 'Status Details'));
    if ($total_data > 0) {
        $i = $start + 1;
        mysqli_data_seek($stme12, 0); // Reset result pointer

        while ($fetchp = mysqli_fetch_object($stme12)) {
            $DirectId = $fetchp->DirectId;
            $paymentType = $fetchp->paymentType;
            $CrbyId = $fetchp->createdBy;
            $createdDt = $fetchp->createdDt;
            $reqNo = $fetchp->reqNo;
            $orgId = $fetchp->orgId;
            $prjId = $fetchp->prjId;
            $sprjId = $fetchp->sprjId;
            $paymentTypTo_no = $fetchp->paymentTypTo_no;
            $paymentLedgerTo_no = $fetchp->paymentLedgerTo_no;
            $reqAmount = $fetchp->reqAmount;
            $status = $fetchp->status;
            $stageNo = $fetchp->stageNo;
            $fullname = $fetchp->fullname;
            $organisation = $fetchp->organisation;
            $pname = $fetchp->pname;
            $spname = $fetchp->spname;
            $CreatorDptId = getdeptid($con, $CrbyId);
            
            $subtypenm = $fetchp->subtypenm;
            $paymentType_code = $fetchp->paymentType_code;
            switch ($paymentType_code) {
                case '1': //Debit to PO
                    $paymentTypTo_no = 'PO-' . $paymentTypTo_no;
                    break;
                case '2': //Debit to PO & Ledger
                    $paymentTypTo_no = 'PO-' . $paymentTypTo_no;
                    break;
                case '3': //Debit to JO
                    $paymentTypTo_no = 'JO-' . $paymentTypTo_no;
                    break;
                case '4'://Debit to JO & Ledger
                    $paymentTypTo_no = 'JO-' . $paymentTypTo_no;
                    break;
                case '5'://Debit to Ledger
                    $paymentTypTo_no = 'Not Used';
                    break;
                default:
                    $paymentTypTo_no = 'Not Used';
                    break;
            }

            $showRow = true;
            if ($pageName === 'approvalPending') {
                $gettable = 'fin_direct_payments_his';
                $colfield1 = 'directPayid';
                $colfield2 = 'createdBy';
                $colfield3 = 'status';
                $stageColumnHistory = 'stageNo';

                $action_button_show = checkbutton($con, $menuid, $stageNo, $status, $prjId, $sprjId, $CreatorDptId, $reqAmount, $gettable, $colfield1, $DirectId, $colfield2, $colfield3, $CrbyId, $stageColumnHistory);

                $approverIds = explode(',', $action_button_show);
                $showRow = in_array($sessionid, $approverIds);
            }

            if ($showRow) {
                // Decide PO or JO
                $lnkwith = $fetchp->lnkwith;
                $col_nm = $fetchp->col_nm;
                $partcularNm = !empty($col_nm) ? shownamefromidAlt($con, $col_nm, $lnkwith, "id=$paymentLedgerTo_no") : '';

                $created_on = date('d-m-Y H:i:s', strtotime($createdDt));
                $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_direct_payments_his', 'directPayid', $DirectId, 'dynamicRemark', 'status');

                if ($status == 0 || $status == 2) {
                    $data = payliststatuswith($con, $menuid, $stageNo, $status, $prjId, $sprjId, $CreatorDptId, $reqAmount, $CrbyId, 'fin_direct_payments_his', 'directPayid', 'createdBy', 'status', 'id', $DirectId, 'stageNo',$orgId);
                } else {
                    $data = statuswithother($con, 'fin_direct_payments_his', 'directPayid', $DirectId, $status, 'createdBy', 'status');
                }

                fputcsv($output, array($i, $paymentType, $reqNo, $organisation, $pname, $spname, $subtypenm, $partcularNm, $paymentTypTo_no, $reqAmount, $fullname, $created_on, $statusNM, $data));
                $i++;
            }
        }
    }
}
if ($caltype == '999') {
    fputcsv($output, array('Sl No', 'Request Type', 'Requset No', 'Organisation', 'Project', 'Sub-Project','PFR Responsible Person','PFR Closing Date', 'Head', 'Particular Name', 'Created By', 'Created Ddate', 'Status', 'Status Details', 'Payment to No', 'Payment to No Value', 'Payment to No. Inprocess', 'Payment to No. Paid', 'Payment to No. Balance', 'Request Amount'));
    if ($total_data > 0) {
        $i = $start + 1;
        mysqli_data_seek($stme12, 0); // Reset result pointer

        while ($fetchp = mysqli_fetch_object($stme12)) {
            $DirectId = $fetchp->DirectId;
            $paymentType = $fetchp->paymentType;
            $CrbyId = $fetchp->createdBy;
            $createdDt = $fetchp->createdDt;
            $reqNo = $fetchp->reqNo;
            $orgId = $fetchp->orgId;
            $prjId = $fetchp->prjId;
            $sprjId = $fetchp->sprjId;
            $paymentTypTo_no = $fetchp->paymentTypTo_no;
            $paymentLedgerTo_no = $fetchp->paymentLedgerTo_no;
            $reqAmount = $fetchp->reqAmount;
            $status = $fetchp->status;
            $stageNo = $fetchp->stageNo;
            $fullname = $fetchp->fullname;
            $organisation = $fetchp->organisation;
            $pname = $fetchp->pname;
            $spname = $fetchp->spname;
            $CreatorDptId = getdeptid($con, $CrbyId);
            $subtypenm = $fetchp->subtypenm;
            $paymentType_code = $fetchp->paymentType_code;
            switch ($paymentType_code) {
                case '1': //Debit to PO
                    $paymentTypTo_no = 'PO-' . $paymentTypTo_no;
                    break;
                case '2': //Debit to PO & Ledger
                    $paymentTypTo_no = 'PO-' . $paymentTypTo_no;
                    break;
                case '3': //Debit to JO
                    $paymentTypTo_no = 'JO-' . $paymentTypTo_no;
                    break;
                case '4'://Debit to JO & Ledger
                    $paymentTypTo_no = 'JO-' . $paymentTypTo_no;
                    break;
                case '5'://Debit to Ledger
                    $paymentTypTo_no = 'Not Used';
                    break;
                default:
                    $paymentTypTo_no = 'Not Used';
                    break;
            }

            $showRow = true;
            if ($pageName === 'approvalPending') {
                $gettable = 'fin_direct_payments_his';
                $colfield1 = 'directPayid';
                $colfield2 = 'createdBy';
                $colfield3 = 'status';
                $stageColumnHistory = 'stageNo';

                $action_button_show = checkbutton($con, $menuid, $stageNo, $status, $prjId, $sprjId, $CreatorDptId, $reqAmount, $gettable, $colfield1, $DirectId, $colfield2, $colfield3, $CrbyId, $stageColumnHistory);

                $approverIds = explode(',', $action_button_show);
                $showRow = in_array($sessionid, $approverIds);
            }

            if ($showRow) {
                $lnkwith = $fetchp->lnkwith;
                $col_nm = $fetchp->col_nm;
                $partcularNm = !empty($col_nm) ? shownamefromidAlt($con, $col_nm, $lnkwith, "id=$paymentLedgerTo_no") : '';


                $created_on = date('d-m-Y H:i:s', strtotime($createdDt));
                $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_direct_payments_his', 'directPayid', $DirectId, 'dynamicRemark', 'status');

                if ($status == 0 || $status == 2) {
                    $data = payliststatuswith($con, $menuid, $stageNo, $status, $prjId, $sprjId, $CreatorDptId, $reqAmount, $CrbyId, 'fin_direct_payments_his', 'directPayid', 'createdBy', 'status', 'id', $DirectId, 'stageNo',$orgId);
                } else {
                    $data = statuswithother($con, 'fin_direct_payments_his', 'directPayid', $DirectId, $status, 'createdBy', 'status');
                }
    
                    
                $sqlDtls = mysqli_query($con, "SELECT  x.*, y.fullname as respersonName FROM `fin_direct_payments_dtls` x LEFT JOIN mstr_emp y ON (x.pfr_res_prsn = y.id) WHERE directPayid = '$DirectId'");

                if (mysqli_num_rows($sqlDtls) > 0) {
                    while ($row = mysqli_fetch_assoc($sqlDtls)) {
                        $directPayid                = $row['directPayid'];
                        $paymentType3                = $row['paymentType'];
                        $paymentTypTo_no_val        = $row['paymentTypTo_no_val'];
                        $paymentTypTo_no_Inprocs    = $row['paymentTypTo_no_Inprocs'];
                        $paymentTypTo_no_paid       = $row['paymentTypTo_no_paid'];
                        $paymentTypTo_no_blnc       = $row['paymentTypTo_no_blnc'];
                        $paymentLedgerTo_no_val     = $row['paymentLedgerTo_no_val'];
                        $LedgerTo_no_Crlim_id       = $row['LedgerTo_no_Crlim_id'];
                        $paymentLedgerTo_no_Inprocs = $row['paymentLedgerTo_no_Inprocs'];
                        $paymentLedgerTo_no_paid    = $row['paymentLedgerTo_no_paid'];
                        $paymentLedgerTo_no_blnc    = $row['paymentLedgerTo_no_blnc'];
                        $reqAmount                  = $row['reqAmount'];
                        $respersonName              = $row['respersonName'];
                        $pfr_comp_date              = $row['pfr_comp_date'];

                        fputcsv($output, array($i, $paymentType, $reqNo, $organisation, $pname, $spname,$respersonName, $pfr_comp_date, $subtypenm, $partcularNm,  $fullname, $created_on, $statusNM, $data, $paymentTypTo_no, $paymentTypTo_no_val, $paymentTypTo_no_Inprocs, $paymentTypTo_no_paid, $paymentTypTo_no_blnc, $reqAmount));
                    }
                }
                $i++;
            }
        }
    }
}
fclose($output);
