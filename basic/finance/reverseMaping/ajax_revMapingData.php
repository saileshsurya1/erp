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

if (session_id() == "") {
    session_start();
}
$db = new Dbfun($con);

$extraDtls = $_POST['extraDtls'];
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
$url = "finance/reverseMaping/OthpayReversemapList.php";
$menuid = getMenuById($con, $url);
$SiteDateFrmt = getdateformat($con);

if ($pageName == 'rvmpF') {
    $di = "i have enter in rvmpF";
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {

            $allpayid = $fetchp->allpayid;
            $pay_request_id = $fetchp->pay_request_id;
            $organisation_id = $fetchp->organisation_id;
            $payreq_by_id = $fetchp->payreq_by_id;
            $pr_num = $fetchp->pr_num;
            $payreq_dt = $fetchp->payreq_dt;
            $payreq_amt = $fetchp->payreq_amt;
            $current_aprvl_stage = $fetchp->current_aprvl_stage;  // not requried or not used 
            $payreq_status = $fetchp->payreq_status;  // not required or not used
            $otherPayid = $fetchp->otherPayid;
            $othrhead = $fetchp->othrhead;
            $prtclr = $fetchp->prtclr;
            $lnkwith = $fetchp->lnkwith;
            $col_nm = $fetchp->col_nm;
            $partcularNm = $db->shownamefromidAlt("$col_nm", "$lnkwith", "id=$prtclr");
            $prjid = $fetchp->prjid;
            $subprj_id = $fetchp->subprj_id;
            $res_person = $fetchp->res_person;
            $pfr_comp_time = $fetchp->pfr_comp_time;
            $attachments = $fetchp->attachments;
            $reqmsg = $fetchp->reqmsg;
            $organisation = $fetchp->organisation;
            $pname = $fetchp->pname;
            $spname = $fetchp->spname;
            $fullname = $fetchp->fullname;
            $RespersonName = $fetchp->RespersonName;
            $subtypenm = $fetchp->subtypenm;


            $created_on = date('d-m-Y', strtotime($fetchp->payreq_dt));


            $SpStatusFun  = getStsandStsdtlsStyle('6');
            $ststyle = $SpStatusFun['ststyle'];
            $stsbatch = $SpStatusFun['stsbatch'];
            $detststyle = $SpStatusFun['detststyle'];

            // Generate table row
            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center vlnSp">' . $i . '</td>';
            $output .= '<td class="text-center vlnSp">' . $pr_num . '</td>';
            $output .= '<td class="text-center vlnSp">' . $created_on . '</td>';
            $output .= '<td class="text-right vlnSp">' . $db->formatIndianCurrencySP($payreq_amt, '1') . '</td>';
            $output .= '<td class="text-center vlnSp">' . $organisation . '</td>';
            $output .= '<td class="text-center vlnSp">' . $pname . '</td>';
            $output .= '<td class="text-center vlnSp">' . $spname . '</td>';
            $output .= '<td class="text-center vlnSp">' . $subtypenm . '</td>';
            $output .= '<td class="text-center vlnSp">' . $partcularNm . '</td>';
            $output .= '<td class="text-center vlnSp">' . $RespersonName . '</td>';
            $output .= '<td class="text-center vlnSp">' . 'Not Available' . '</td>';
            $output .= '<td class="text-center vlnSp">' . $fullname . '</td>';
            $output .= '<td class="text-center fw-bold"><span class="' . $ststyle . ' ' . $stsbatch . '" style="width:100%">' . 'Not Created' . '</span></td>';
            $output .= '<td class="text-center ' . $detststyle . '">' . 'Rev. Mapping Pending' . '</td>';
            $output .= '<td class="text-center vlnSp">';
            if ($extraDtls == 'blockButton') {
                $output .= '<button class="btn btn-reddit btn-sm" disabled><i class="fa-solid fa-ban"></i> Not Authorized </button>';
            } else {
                if ($othrhead == '73' || $othrhead == '160') {
                    $output .= '<a href="reverse_mapFormRenV.php?payrq=' . $pay_request_id . '&allpay=' . $allpayid . '&prv=lst1" class="btn btn-danger btn-xs" onclick="storeCurrentPageURL()"><i class="fa-solid fa-receipt"></i> Generate </a>';
                } else {
                    $output .= '<a href="reverse_mapFormV.php?payrq=' . $pay_request_id . '&allpay=' . $allpayid . '&prv=lst1" class="btn btn-danger btn-xs" onclick="storeCurrentPageURL()"><i class="fa-solid fa-receipt"></i> Generate </a>';
                }
            }
            $output .= '</td>';
            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="16"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
    }
} else if ($pageName == 'approvalPending') {
    if ($total_data > 0) {
        $i = $start + 1;
        $statement = mysqli_query($con, $query);
        while ($fetchp = mysqli_fetch_object($statement)) {
            $revmapId = $fetchp->revmapId;
            $payrqId = $fetchp->payrqId;
            $status = $fetchp->status;
            $stageNo = $fetchp->stageNo;
            $createdDt = $fetchp->createdDt;
            $allpayid = $fetchp->allpayid;
            $organisation_id = $fetchp->organisation_id;
            $isRequired = $fetchp->isRequired;

            $reqpr_num = $fetchp->pr_num;
            $pr_num = $fetchp->revmap_pr_num;    // REv mapping pr number
            $payreq_amt = $fetchp->payreq_amt;
            $otherPayid = $fetchp->otherPayid;

            $othrhead = $fetchp->othrhead;

            $prtclrId = $fetchp->prtclrId;
            $prjid = $fetchp->prjid;
            $subprj_id = $fetchp->subprj_id;
            $organisation = $fetchp->organisation;
            $pname = $fetchp->pname;
            $spname = $fetchp->spname;
            $createdBy = $fetchp->createdBy;
            $mapto_no = $fetchp->mapto_no;
            $fullname = $fetchp->fullname;
            $RespersonName = $fetchp->RespersonName;
            $subtypenm = $fetchp->subtypenm;
            $CreatorDptId = getdeptid($con, $createdBy);

            if ($isRequired == '0') {
                $url = "finance/reverseMaping/reverse_mapNotRqFormApvlList.php";
                $menuid = getMenuById($con, $url);
                $mapto_no = "<small style='color:red'>Mapping Not Required<small>";
                $bkClr = "background: cornsilk;";
            } else {
                $url = "finance/reverseMaping/OthpayReversemapList.php";
                $menuid = getMenuById($con, $url);
                if ($othrhead == '1') {
                    $mapto_no = 'PO-' . $mapto_no;
                } else if ($othrhead == '2') {
                    $mapto_no = 'JO-' . $mapto_no;
                }
                $bkClr = '';
            }


            $gettable = 'fin_reversMappingsp_history';
            $colfield1 = 'revmapId';
            $colfield2 = 'CreatedBy';
            $colfield3 = 'status';
            $stageColumnHistory = 'stageNo';


            $action_button_show = checkbutton($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $CreatorDptId, $payreq_amt, $gettable, $colfield1, $revmapId, $colfield2, $colfield3, $createdBy, $stageColumnHistory, $organisation_id);

            $approverIds = explode(',', $action_button_show);
            //$output33 .= $action_button_show;
            $output33 .= '--' . $menuid . '--' . $stageNo . '--' . $status . '--' . $prjid . '--' . $subprj_id . '--' . $CreatorDptId . '--' . $payreq_amt . '--' . $createdBy . '--' . $sessionid . '---XX';

            if (in_array($sessionid, $approverIds)) {
                $lnkwith = $fetchp->lnkwith;
                $col_nm = $fetchp->col_nm;
                $prtclrNm = $db->shownamefromidAlt("$col_nm", "$lnkwith", "id=$prtclrId");

                $created_on = date('d-m-Y H:i:s', strtotime($createdDt));
                $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, 'remark', 'status');

                if ($status == 0 || $status == 2) {
                    $data =  payliststatuswith($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $CreatorDptId, $payreq_amt, $createdBy, 'fin_reversMappingsp_history', 'revmapId', 'CreatedBy', 'status', 'id', $revmapId, 'stageNo', $organisation_id);
                } else {
                    $data = statuswithother($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, $status, 'createdBy', 'status');
                }

                $SpStatusFun  = getStsandStsdtlsStyle($status);
                $ststyle = $SpStatusFun['ststyle'];
                $stsbatch = $SpStatusFun['stsbatch'];
                $detststyle = $SpStatusFun['detststyle'];
                $sPaRy = [
                    'sl' => $i,
                    'bkClr' => $bkClr,
                    'revmapId' => $revmapId,
                    'pr_num' => $pr_num,
                    'reqpr_num' => $reqpr_num,
                    'created_on' => $created_on,
                    'payreq_amt' => $db->formatIndianCurrencySP($payreq_amt, '1'),
                    'organisation' => $organisation,
                    'pname' => $pname,
                    'spname' => $spname,
                    'subtypenm' => $subtypenm,
                    'prtclrNm' => $prtclrNm,
                    'mapto_no' => $mapto_no,
                    'fullname' => $fullname,
                    'RespersonName' => $RespersonName,
                    'statusNM' => $statusNM,
                    'data' => $data,
                    'payrqId' => $payrqId,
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
            $output .= '<tr style="vertical-align:middle; ' . $sArray['bkClr'] . '">';
            $output .= '<td class="text-center vlnSp">' . $l . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['reqpr_num'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['pr_num'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['created_on'] . '</td>';
            $output .= '<td class="text-right vlnSp">' . $sArray['payreq_amt'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['organisation'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['pname'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['spname'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['subtypenm'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['prtclrNm'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['RespersonName'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['mapto_no'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['fullname'] . '</td>';
            $output .= '<td class="text-center fw-bold vlnSp"><span class="' . $sArray['stsbatch'] . ' ' . $sArray['ststyle'] . '" style="width:100%">' . $sArray['statusNM'] . '</span></td>';
            $output .= '<td class="text-center vlnSp ' . $sArray['detststyle'] . '">' . $sArray['data'] . '</td>';
            $output .= '<td class="text-center vlnSp"><a href="reverse_mapFormVw.php?payrq=' . $sArray['payrqId'] . '&allpay=' . $sArray['allpayid'] . '&revmpId=' . $sArray['revmapId'] . '&prv=lst2" class="btn btn-success btn-xs mb-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> View </a></td>';
            $output .= '</tr>';
            $l++;
        }

        if ($total_data == 0) {
            $output .= '<tr align="center"><td colspan="16"><b style="color:red;">"There is no data available at this time. Please try again later!!"</b></td></tr>';
        }
    } else {
        $output .= '<tr align="center"><td colspan="16"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
    }
} else {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {
            $revmapId = $fetchp->revmapId;
            $payrqId = $fetchp->payrqId;
            $status = $fetchp->status;
            $stageNo = $fetchp->stageNo;
            $createdDt = $fetchp->createdDt;
            $allpayid = $fetchp->allpayid;
            $othrhead = $fetchp->othrhead;
            $isRequired = $fetchp->isRequired;

            $organisation_id = $fetchp->organisation_id;

            $reqpr_num = $fetchp->pr_num;
            $pr_num = $fetchp->revmap_pr_num;    // REv mapping pr number
            $payreq_amt = $fetchp->payreq_amt;
            $otherPayid = $fetchp->otherPayid;

            $prtclrId = $fetchp->prtclrId;
            $prjid = $fetchp->prjid;
            $subprj_id = $fetchp->subprj_id;
            $organisation = $fetchp->organisation;
            $pname = $fetchp->pname;
            $spname = $fetchp->spname;
            $createdBy = $fetchp->createdBy;
            $mapto_no = $fetchp->mapto_no;
            $fullname = $fetchp->fullname;
            $RespersonName = $fetchp->RespersonName;
            $subtypenm = $fetchp->subtypenm;
            $CreatorDptId = getdeptid($con, $createdBy);

            $lnkwith = $fetchp->lnkwith;
            $col_nm = $fetchp->col_nm;
            $partcularNm = $db->shownamefromidAlt("$col_nm", "$lnkwith", "id=$prtclrId");

            if ($isRequired == '0') {
                $url = "finance/reverseMaping/reverse_mapNotRqFormApvlList.php";
                $menuid = getMenuById($con, $url);
                $mapto_no = "<small style='color:red'>Mapping Not Required<small>";
                $bkClr = "background: cornsilk;";
                $editButtonPg = 'reverse_mapNtReqFormEdit.php';
            } else {
                $url = "finance/reverseMaping/OthpayReversemapList.php";
                $menuid = getMenuById($con, $url);
                if ($othrhead == '1') {
                    $mapto_no = 'PO-' . $mapto_no;
                } else if ($othrhead == '2') {
                    $mapto_no = 'JO-' . $mapto_no;
                }
                $bkClr = '';
                $editButtonPg = 'reverse_mapFormEdit.php';
            }

            $created_on = date('d-m-Y H:i:s', strtotime($createdDt));

            $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, 'remark', 'status');

            if ($status == 0 || $status == 2) {
                $data =  payliststatuswith($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $CreatorDptId, $payreq_amt, $createdBy, 'fin_reversMappingsp_history', 'revmapId', 'CreatedBy', 'status', 'id', $revmapId, 'stageNo', $organisation_id);
            } else {
                $data = statuswithother($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, $status, 'createdBy', 'status');
            }

            $SpStatusFun  = getStsandStsdtlsStyle($status);
            $ststyle = $SpStatusFun['ststyle'];
            $stsbatch = $SpStatusFun['stsbatch'];
            $detststyle = $SpStatusFun['detststyle'];

            // Generate table row
            $output .= '<tr style="vertical-align:middle; ' . $bkClr . '">';
            $output .= '<td class="text-center vlnSp">' . $i . '</td>';
            $output .= '<td class="text-center vlnSp">' . $reqpr_num . '</td>';
            $output .= '<td class="text-center vlnSp">' . $pr_num . '</td>';
            $output .= '<td class="text-center vlnSp">' . $created_on . '</td>';
            $output .= '<td class="text-right vlnSp">' . $db->formatIndianCurrencySP($payreq_amt, '1') . '</td>';
            $output .= '<td class="text-center vlnSp">' . $organisation . '</td>';
            $output .= '<td class="text-center vlnSp">' . $pname . '</td>';
            $output .= '<td class="text-center vlnSp">' . $spname . '</td>';
            $output .= '<td class="text-center vlnSp">' . $subtypenm . '</td>';
            $output .= '<td class="text-center vlnSp">' . $partcularNm . '</td>';
            $output .= '<td class="text-center vlnSp">' . $RespersonName . '</td>';
            $output .= '<td class="text-center vlnSp">' . $mapto_no . '</td>';
            $output .= '<td class="text-center vlnSp">' . $fullname . '</td>';
            $output .= '<td class="text-center fw-bold"><span class="' . $ststyle . ' ' . $stsbatch . '" style="width:100%">' . $statusNM . '</span></td>';
            $output .= '<td class="text-center ' . $detststyle . '">' . $data . '</td>';
            $output .= '<td class="text-center vlnSp">';
            if (($status == '0' || $status == '3') && ($createdBy == $sessionid || $sessionid == '664')) { // 664 will be removed while live. it is for testing 
                if ($othrhead == '73' || $othrhead == '160') {
                    $output .= '<a href="reverse_mapFormEditRen.php?payrq=' . $payrqId . '&allpay=' . $allpayid . '&revmpId=' . $revmapId . '&prv=lst1" class="btn btn-warning btn-xs mr-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-pen-to-square"></i> Edit </a>';
                } else {
                    $output .= '<a href="' . $editButtonPg . '?payrq=' . $payrqId . '&allpay=' . $allpayid . '&revmpId=' . $revmapId . '&prv=lst1" class="btn btn-warning btn-xs mr-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-pen-to-square"></i> Edit </a>';
                }
            }
            $output .= '<a href="reverse_mapFormVw.php?payrq=' . $payrqId . '&allpay=' . $allpayid . '&revmpId=' . $revmapId . '&prv=lst1" class="btn btn-danger btn-xs" onclick="storeCurrentPageURL()"><i class="fa-solid fa-receipt"></i> View </a>';
            $output .= '</td>';
            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="16"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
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
