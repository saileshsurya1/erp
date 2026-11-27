<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
require_once('../dbFun.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Finance Module
# Page Name: Vendor invocie Entry list . By Sreedhar Panigrahi
# About Page: This page is used for vendor invoice entry list php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 19-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2023 
# Database Tables: 
//======================================================================================
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// header('Content-Type: application/json');
if (session_id() == "") {
    session_start();
}
$db = new Dbfun($con);

$query = $_POST['query'];
$limit = $_POST['limit'];
$pageName = $_POST['pageNam'];
$returntype = $_POST['returntype'];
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
$url = "finance/DirectPayment/directPaylist.php";
$menuid = getMenuById($con, $url);
$SiteDateFrmt = getdateformat($con);

if ($pageName == 'approvalPending') {
    if ($total_data > 0) {
        $i = $start + 1;
        $statement = mysqli_query($con, $query);
        $mArray = [];
        while ($fetchp = mysqli_fetch_object($statement)) {
            $DirectId = $fetchp->DirectId;
            $paymentType_code = $fetchp->paymentType_code;
            $paymentType = $fetchp->paymentType;
            $CrbyId = $fetchp->createdBy;
            $createdDt = $fetchp->createdDt;
            $reqNo = $fetchp->reqNo;
            $orgId = $fetchp->orgId;
            $prjId = $fetchp->prjId;
            $sprjId = $fetchp->sprjId;
            $subtypenm = $fetchp->subtypenm;
            $paymentTypTo_no = $fetchp->paymentTypTo_no;  // PO number or JO NUmber

            $paymentLdrHdId = $fetchp->paymentLdrHdId;
            $paymentLedgerTo = $fetchp->paymentLedgerTo;  // it will know tthat prj_venodr, prj_supplier
            $paymentLedgerTo_no = $fetchp->paymentLedgerTo_no; // table id 

            $reqAmount = $fetchp->reqAmount;
            $status = $fetchp->status;
            $stageNo = $fetchp->stageNo;

            $fullname = $fetchp->fullname;
            $organisation = $fetchp->organisation;
            $pname = $fetchp->pname;
            $spname = $fetchp->spname;
            $CreatorDptId = getdeptid($con, $CrbyId);

            $gettable = 'fin_direct_payments_his';
            $colfield1 = 'directPayid';
            $colfield2 = 'createdBy';
            $colfield3 = 'status';
            $stageColumnHistory = 'stageNo';

            $group_idFrmHis = getDbResult($con, 'group_id', 'fin_direct_payments_his', "directPayid = '$DirectId' ORDER BY id DESC LIMIT 1");

            // Authorize User
            $approver = checkbutton($con, $menuid, $stageNo, $status, $prjId, $sprjId, $CreatorDptId, $reqAmount, $gettable, $colfield1, $DirectId, $colfield2, $colfield3, $CrbyId, $stageColumnHistory, $orgId, 'group_id', $group_idFrmHis);
            $approverIds = explode(",", $approver);


            if (in_array($sessionid, $approverIds)) {
                switch ($paymentType_code) {
                    case '1': //Debit to PO
                        $textColor = '#5b72de';
                        break;
                    case '2': //Debit to PO & Ledger
                        $textColor = '#5bc0de';
                        $col_nm = 'supplier_name';
                        break;
                    case '3': //Debit to JO
                        $textColor = '#5cb85c';
                        break;
                    case '4': //Debit to JO & Ledger
                        $textColor = '#d9534f';
                        break;
                    case '5': //Debit to Ledger
                        $textColor = '#d9534f';
                        break;
                    default:
                        $textColor = 'black';
                        break;
                }

                $col_nm = $db->shownamefromidAlt('col_nm', 'fin_grouping_subtype', "id=$paymentLdrHdId");
                $partcularNm = $db->shownamefromidAlt($col_nm, $paymentLedgerTo, "id=$paymentLedgerTo_no");

                $group_idFrmHis = getDbResult($con, 'group_id', 'fin_direct_payments_his', "directPayid = '$DirectId' ORDER BY id DESC LIMIT 1");


                $created_on = date('d-m-Y H:i:s', strtotime($createdDt));
                $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_direct_payments_his', 'directPayid', $DirectId, 'dynamicRemark', 'status');

                if ($status == 0 || $status == 2) {
                    $data = payliststatuswith($con, $menuid, $stageNo, $status, $prjId, $sprjId, $CreatorDptId, $reqAmount, $CrbyId, 'fin_direct_payments_his', 'directPayid', 'createdBy', 'status', 'id', $DirectId, 'stageNo', $orgId, 'group_id', $group_idFrmHis, 'fin_direct_payments', 'status', 'stageNo');
                } else {
                    $data = statuswithother($con, 'fin_direct_payments_his', 'directPayid', $DirectId, $status, 'createdBy', 'status');
                }

                $SpStatusFun  = getStsandStsdtlsStyle($status);
                $ststyle = $SpStatusFun['ststyle'];
                $stsbatch = $SpStatusFun['stsbatch'];
                $detststyle = $SpStatusFun['detststyle'];


                $sPaRy = [
                    'sl' => $i,
                    'textColor' => $textColor,
                    'DirectId' => $DirectId,
                    'paymentType' => $paymentType,
                    'reqNo' => $reqNo,
                    'organisation' => $organisation,
                    'reqAmount' => $db->formatIndianCurrencySP($reqAmount, '1'),
                    'organisation' => $organisation,
                    'pname' => $pname,
                    'spname' => $spname,
                    'subtypenm' => $subtypenm,
                    'partcularNm' => $partcularNm,
                    'orderNo' => $paymentTypTo_no,
                    'fullname' => $fullname,
                    'statusNM' => $statusNM,
                    'data' => $data,
                    'created_on' => $created_on,
                    'allpayid' => $allpayid,
                    'ststyle' => $SpStatusFun['ststyle'],
                    'stsbatch' => $SpStatusFun['stsbatch'],
                    'detststyle' => $SpStatusFun['detststyle'],
                ];
                $mArray[] = $sPaRy;
                $i++;
            }
        }
        $total_data = count($mArray);

        $l = $start + 1;
        for ($i = $start; $i < min($start + $limit, $total_data); $i++) {

            $sArray = $mArray[$i];
            $output .= '<tr>';
            $output .= '<td class="text-center vlnSp">' . $l . '</td>';
            $output .= '<td class="text-center vlnSp" style="color: ' . $sArray['textColor'] . '; font-weight: bold;">' . $sArray['paymentType'] . '</td>';
            $output .= '<td class="text-center vlnSp" style="color: ' . $sArray['textColor'] . ';">' . $sArray['reqNo'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['organisation'] . '</td>';
            $output .= '<td class="text-right vlnSp">' . $sArray['pname'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['spname'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['subtypenm'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['partcularNm'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['orderNo'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['reqAmount'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['fullname'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['created_on'] . '</td>';
            $output .= '<td class="text-center fw-bold vlnSp"><span class="' . $sArray['stsbatch'] . ' ' . $sArray['ststyle'] . '" style="width:100%">' . $sArray['statusNM'] . '</span></td>';
            $output .= '<td class="text-center vlnSp ' . $sArray['detststyle'] . '">' . $sArray['data'] . '</td>';
            $output .= '<td class="text-center vlnSp"><a href="vwPO-L-JO-LDirectPayments.php?id=' . $sArray['DirectId'] . '&prv=' . $returntype . '" class="btn btn-success btn-xs mb-1" onclick="storeCurrentPageURL()" style="background-color:' . $sArray['textColor'] . ' !important;"><i class="fa-solid fa-eye"></i> View </a></td>';
            $output .= '</tr>';
            $l++;
        }

        if ($total_data == 0) {
            $output .= '<tr align="center"><td colspan="14"><b style="color:red;">"There is no data available at this time. Please try again later!!"</b></td></tr>';
        }
    } else {
        $output .= '<tr align="center"><td colspan="14"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
    }
} else {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {

            $DirectId = $fetchp->DirectId;
            $paymentType_code = $fetchp->paymentType_code;
            $paymentType = $fetchp->paymentType;
            $CrbyId = $fetchp->createdBy;
            $createdDt = $fetchp->createdDt;
            $reqNo = $fetchp->reqNo;
            $orgId = $fetchp->orgId;
            $prjId = $fetchp->prjId;
            $sprjId = $fetchp->sprjId;
            $subtypenm = $fetchp->subtypenm;
            $paymentTypTo_no = $fetchp->paymentTypTo_no;  // PO number or JO NUmber

            $paymentLdrHdId = $fetchp->paymentLdrHdId;
            $paymentLedgerTo = $fetchp->paymentLedgerTo;  // it will know tthat prj_venodr, prj_supplier
            $paymentLedgerTo_no = $fetchp->paymentLedgerTo_no; // table id 

            $reqAmount = $fetchp->reqAmount;
            $status = $fetchp->status;
            $stageNo = $fetchp->stageNo;

            $fullname = $fetchp->fullname;
            $organisation = $fetchp->organisation;
            $pname = $fetchp->pname;
            $spname = $fetchp->spname;
            $CreatorDptId = getdeptid($con, $CrbyId);

            $isEditShow = '';
            if ($status == '0' || $status == '3') {
                $isEditShow = $db->shownamefromidAlt("status", "fin_direct_payments_his", "directPayid='$DirectId' ORDER BY `id` DESC LIMIT 1");
            }
            if ($returntype != 'lst3') {
                $isEditShow = '';
            }

            switch ($paymentType_code) {
                case '1': //Debit to PO
                    $textColor = '#5b72de';
                    $editPage = 'EditDirectPO-Lpayment.php';
                    $paymentTypTo_no = 'PO-' . $paymentTypTo_no;
                    break;

                case '2': //Debit to PO & Ledger
                    $textColor = '#5bc0de';
                    $editPage = 'EditDirectPO-Lpayment.php';
                    $paymentTypTo_no = 'PO-' . $paymentTypTo_no;
                    break;

                case '3': //Debit to JO
                    $textColor = '#5cb85c';
                    $editPage = 'EditDirectJO-Lpayment.php';
                    $paymentTypTo_no = 'JO-' . $paymentTypTo_no;
                    break;

                case '4': //Debit to JO & Ledger
                    $textColor = '#f0ad4e';
                    $editPage = 'EditDirectJO-Lpayment.php';
                    $paymentTypTo_no = 'JO-' . $paymentTypTo_no;
                    break;

                case '5': //Debit to Ledger
                    $textColor = '#d9534f';
                    // $editPage = 'editDirectLedger.php';
                    $editPage = 'editDirectLedger_dev_new.php';
                    $paymentTypTo_no = '<b style="color:black;">Not Used</b>';
                    break;

                default:
                    $textColor = 'black';
                    break;
            }

            $col_nm = $db->shownamefromidAlt('col_nm', 'fin_grouping_subtype', "id=$paymentLdrHdId");
            $partcularNm = $db->shownamefromidAlt($col_nm, $paymentLedgerTo, "id=$paymentLedgerTo_no");

            $created_on = date('d-m-Y H:i:s', strtotime($createdDt));

            $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_direct_payments_his', 'directPayid', $DirectId, 'dynamicRemark', 'status');

            $group_idFrmHis = getDbResult($con, 'group_id', 'fin_direct_payments_his', "directPayid = '$DirectId' ORDER BY id DESC LIMIT 1");

            if ($status == 0 || $status == 2) {
                $data = payliststatuswith($con, $menuid, $stageNo, $status, $prjId, $sprjId, $CreatorDptId, $reqAmount, $CrbyId, 'fin_direct_payments_his', 'directPayid', 'createdBy', 'status', 'id', $DirectId, 'stageNo', $orgId, 'group_id', $group_idFrmHis, 'fin_direct_payments', 'status', 'stageNo');
            } else {
                $data = statuswithother($con, 'fin_direct_payments_his', 'directPayid', $DirectId, $status, 'createdBy', 'status');
            }

            $SpStatusFun  = getStsandStsdtlsStyle($status);
            $ststyle = $SpStatusFun['ststyle'];
            $stsbatch = $SpStatusFun['stsbatch'];
            $detststyle = $SpStatusFun['detststyle'];

            // Generate table row
            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center vlnSp">' . $i . '</td>';
            $output .= '<td class="text-center vlnSp" style="color:' . $textColor . '; font-weight: bold;">' . $paymentType . '</td>';
            $output .= '<td class="text-center vlnSp" style="color:' . $textColor . ';">' . $reqNo . '</td>';
            $output .= '<td class="text-center vlnSp">' . $organisation . '</td>';
            $output .= '<td class="text-center vlnSp">' . $pname . '</td>';
            $output .= '<td class="text-center vlnSp">' . $spname . '</td>';
            $output .= '<td class="text-center vlnSp">' . $subtypenm . '</td>';
            $output .= '<td class="text-center vlnSp">' . $partcularNm . '</td>';
            $output .= '<td class="text-center vlnSp">' . $paymentTypTo_no . '</td>';
            $output .= '<td class="text-right vlnSp">' . $db->formatIndianCurrencySP($reqAmount, '1') . '</td>';
            $output .= '<td class="text-center vlnSp">' . $fullname . '</td>';
            $output .= '<td class="text-center vlnSp">' . $created_on . '</td>';
            $output .= '<td class="text-center fw-bold"><span class="' . $ststyle . ' ' . $stsbatch . '" style="width:100%">' . $statusNM . '</span></td>';
            $output .= '<td class="text-center ' . $detststyle . '">' . $data . '</td>';
            $output .= '<td class="text-center vlnSp" style="width:119px">';
            if ($paymentType_code == '1' || $paymentType_code == '2' || $paymentType_code == '3' || $paymentType_code == '4' || $paymentType_code == '5') { // Not used this in feature may be reuired to use this 
                if (($status == '0' || $status == '3') && ($CrbyId == $sessionid || $sessionid == '664') && ($isEditShow == '0' || $isEditShow == '3')) { // 664 will be removed while live. it is for testing 
                    $output .= '<a href="' . $editPage . '?id=' . $DirectId . '&prv=' . $returntype . '" class="btn btn-warning btn-xs mr-1" onclick="storeCurrentPageURL()" ><i class="fa-solid fa-pen-to-square"></i> Edit </a>'; // style="background-color:' . $textColor . ' !important;"
                }
                $output .= '<a href="vwPO-L-JO-LDirectPayments.php?id=' . $DirectId . '&prv=' . $returntype . '" class="btn btn-success btn-xs" onclick="storeCurrentPageURL()" ><i class="fa-solid fa-receipt"></i> View </a>';  //style="background-color:' . $textColor . ' !important;"  # as per testing team issue i have removed dynamic(payment category wise ) buttons coller
            }

            $output .= '</td>';
            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="12"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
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
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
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
