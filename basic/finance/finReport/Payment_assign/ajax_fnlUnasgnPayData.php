<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
require_once('../../dbFun.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Finance Module
# Page Name: Final_Unassigned_Payments  excel downlod. By Sreedhar Panigrahi
# About Page: This page is used for Final_Unassigned_Payments request data download in EXCEL
# Creation By: Sreedhar Panigrahi
# Creation Date: 02-09-2025
# Modification By: Sreedhar Panigrahi
# Modification Date: 02-09-2025
# Database Tables: fin_statement_preview, fin_bankaccount, fin_bank, fin_work_capital, prj_organisation, mstr_emp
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

$url = "finance/bankassign/confirmation_approval.php";
$menuid = getMenuById($con, $url);
$SiteDateFrmt = getdateformat($con);

if ($pageName == 'Alldata') {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {

            $payentid = $fetchp->payentid;
            $bnkimpid = $fetchp->bnkimpid;
            $stmtid = $fetchp->stmtid;


            $orgId = $fetchp->orgId;
            $organisation = $fetchp->organisation;
            $accntname = $fetchp->accntname;
            $accntnumber = $fetchp->accntnumber;
            $bnkname = $fetchp->bnkname;
            $branch = $fetchp->branch;
            $UploadedByfullname = $fetchp->fullname;
            $upload_byId = $fetchp->upload_byId;
            $transac_dt = $fetchp->transac_dt;
            $pr_num = $fetchp->pr_num;
            $payee_name = $fetchp->payee_name;
            $transac_type = $fetchp->transac_type;
            $payment_mode = $fetchp->payment_mode;
            $TransAmnt = $fetchp->TransAmnt;

            $CreditAmt = $fetchp->CreditAmt;
            $DebitAmt = $fetchp->DebitAmt;

            $pay_approval_stat = $fetchp->pay_approval_stat;


            $stage_no = $fetchp->confirmation_stage; //stage no 
            $stat = $fetchp->confirmation_status;

            $CrbyId = $fetchp->frst_apprv;
            $CreatorDptId = getdeptid($con, $CrbyId);
            $project_id = '';
            $subproj_id = '';

            $statusNM = ($stat == '0') ? 'Request Raised' : getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $payentid, 'stage_remark', 'status');

            if ($stat == 0 || $stat == 2) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $CreatorDptId, $TransAmnt, $CrbyId, 'payment_assign_cnfm_htry', 'parent_id', 'stat_msg_by', 'status', 'id', $payentid, 'aprvstg', $orgId);
            } else {
                $data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $payentid, $stat, 'stat_msg_by', 'status');
            }

            switch ($payment_mode) {
                case 'offline':
                    $textColor = '#f0ad4e';
                    $editPage = 'EditDirectJO-Lpayment.php';
                    break;

                case 'online':
                    $textColor = '#d9534f';
                    $editPage = 'editDirectLedger.php';
                    break;

                default:
                    $textColor = 'darkred';
                    break;
            }
            switch ($transac_type) {
                case 'Credit':
                    $textColor2 = '#05a508ff';
                    break;

                case 'Debit':
                    $textColor2 = '#a80d08ff';
                    break;

                default:
                    $textColor2 = 'black';
                    break;
            }



            $SpStatusFun  = getStsandStsdtlsStyle($status);
            $ststyle = $SpStatusFun['ststyle'];
            $stsbatch = $SpStatusFun['stsbatch'];
            $detststyle = $SpStatusFun['detststyle'];


            $btn = "<a href='../../bankassign/vwpaydetails.php?bimpid=$bnkimpid&peid=$payentid&accid=" . htmlspecialchars($fetchp->bnkacc_id) . "&rvw' style='text-decoration: none;' class='btn btn-primary btn-xs' target='_blank'><b>View</b></a>";

            // Generate table row
            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center vlnSp">' . $i . '</td>';
            $output .= '<td class="text-center vlnSp">' . (!empty($organisation) ? $organisation : "<b style='color:darkred'>Not Available</b>") . '</td>';
            $output .= '<td class="text-center vlnSp">' . (!empty($bnkname) ? $bnkname : "<b style='color:darkred'>Not Available</b>") . '</td>';
            $output .= '<td class="text-center vlnSp" >' . (!empty($branch) ? $branch : "<b style='color:darkred'>Not Available</b>") . '</td>';
            $output .= '<td class="text-center vlnSp">' . (!empty($accntname) ? $accntname : "<b style='color:darkred'>Not Available</b>") . '</td>';
            $output .= '<td class="text-center vlnSp"  style="color:blue">' . (!empty($accntnumber) ? $accntnumber : "<b style='color:darkred'>Not Available</b>") . '</td>';
            $output .= '<td class="text-center vlnSp">' . (!empty($UploadedByfullname) ? $UploadedByfullname : "<b style='color:darkred'>Not Available</b>") . '</td>';
            $output .= '<td class="text-center vlnSp">' . (!empty($transac_dt) ? $transac_dt : "<b style='color:darkred'>Not Available</b>") . '</td>';
            $output .= '<td class="text-center vlnSp">' . (!empty($pr_num) ? $pr_num : "<b style='color:darkred'>Not Available</b>") . '</td>';
            $output .= '<td class="text-center vlnSp">' . (!empty($payee_name) ? $payee_name : "<b style='color:darkred'>Not Available</b>") . '</td>';
            $output .= '<td class="text-center vlnSp" style="color:' . $textColor . ';">' . (!empty($payment_mode) ? $payment_mode : "<b style='color:darkred'>Not Available</b>") . '</td>';
            $output .= '<td class="text-center vlnSp" style="color:' . $textColor2 . ';">' . (!empty($transac_type) ? $transac_type : "<b style='color:darkred'>Not Available</b>") . '</td>';
            $output .= '<td class="text-right vlnSp">' . (!empty($TransAmnt) ? $db->formatIndianCurrencySP($TransAmnt, '1') : "<b style='color:darkred'>Not Available</b>") . '</td>';

            // Optional: Credit/Debit amounts if you need (This is not need as a Normal Un Educated human also can know that by transction type that amount is credit or debit) #sree
            // $output .= '<td class="text-right vlnSp">' . (!empty($CreditAmt) ? $db->formatIndianCurrencySP($CreditAmt, '1') : "<b style='color:darkred'>Not Available</b>") . '</td>';
            // $output .= '<td class="text-right vlnSp">' . (!empty($DebitAmt) ? $db->formatIndianCurrencySP($DebitAmt, '1') : "<b style='color:darkred'>Not Available</b>") . '</td>';

            $output .= '<td class="text-center fw-bold"><span class="' . $ststyle . ' ' . $stsbatch . '" style="width:100%">' . $statusNM . '</span></td>';
            $output .= '<td class="text-center ' . $detststyle . '">' . (!empty($data) ? $data : "<b style='color:darkred'>Not Available</b>") . '</td>';
            $output .= '<td class="text-center ">' . $btn . '</td>';

            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="15"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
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
