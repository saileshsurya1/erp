<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
require_once('../../dbFun.php');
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
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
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
$url = "finance/payment/AdvanceRentPayment/pendingAdvanceRent_payRequest.php";
$menuid = getMenuById($con, $url);
$SiteDateFrmt = getdateformat($con);

if ($pageName == 'approvalPending') {
    if ($total_data > 0) {
        $i = $start + 1;
        $statement = mysqli_query($con, $query);
        while ($fetchp = mysqli_fetch_object($statement)) {

            $pay_request_id = $fetchp->pay_request_id;
            $allpayid = $fetchp->allpayid;
            $organisation_id = $fetchp->organisation_id;
            $payreq_by_id = $fetchp->payreq_by_id;
            $pr_num = $fetchp->pr_num;
            $payreq_dt = $fetchp->payreq_dt;
            $request_for = $fetchp->request_for;
            $payreq_amt = $fetchp->payreq_amt;
            $status = $fetchp->payreq_status;
            $stageNo = $fetchp->current_aprvl_stage;
            $rentVendor = $fetchp->rentVendor;
            $rentType = $fetchp->rentType;
            $rentPurpose = $fetchp->rentPurpose;
            $companynm = $fetchp->companynm;
            $organisation = $fetchp->organisation;
            $fullname = $fetchp->fullname;
            $CreatedDtTime = $fetchp->CreatedDtTime;
            $bankstat = $fetchp->bank_payment_sts;
            $payment_status = $fetchp->payment_status;
            $sql = "SELECT group_id  FROM fin_payreq_aprvl_msg  WHERE payreqid = ?  ORDER BY id ASC  LIMIT 1";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("i", $pay_request_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $group_idFrmHis = $result->fetch_assoc()['group_id'] ?? 0;



            $CreatorDptId = getdeptid($con, $payreq_by_id);
            $action_button_show = checkbutton($con, $menuid, $stageNo, $status, $project_id = '', $subproj_id = '', $CreatorDptId, $payreq_amt, 'fin_payreq_aprvl_msg', 'payreqid', $pay_request_id, 'stat_msg_by', 'payreq_status', $payreq_by_id, 'reqaprvstg', $organisation_id, 'group_id', $group_idFrmHis);

            $approverIds = explode(',', $action_button_show);


            if (in_array($sessionid, $approverIds)) {

                $created_on = date('d-m-Y H:i:s', strtotime($CreatedDtTime));
                $statusNM =  getstatus($con, 'fin_payreq_aprvl_msg', 'payreqid', $pay_request_id, 'stage_remark', 'payreq_status');
            
                $statusNM = empty($statusNM) ? 'Request Raised' : $statusNM;

                if ($status == 0 || $status == 2) {

                    $data =  payliststatuswith($con, $menuid, $stageNo, $status, $project_id = '', $subproj_id = '', $CreatorDptId, $payreq_amt, $payreq_by_id, 'fin_payreq_aprvl_msg', 'payreqid', 'stat_msg_by', 'payreq_status', 'id', $pay_request_id, 'reqaprvstg', $organisation_id, 'group_id', $group_idFrmHis, 'fin_all_pay_request', 'payreq_status', 'current_aprvl_stage');
                } else {
                    $data = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $pay_request_id, $status, 'stat_msg_by', 'payreq_status');
                }
                $parallel_stageremark = getapprovalremark($con, $menuid, 'fin_payreq_aprvl_msg', $pay_request_id, $stageNo, 'payreqid', 'reqaprvstg', 'payreq_status', $payreq_amt);

                $SpStatusFun  = getStsandStsdtlsStyle($status);
                $ststyle = $SpStatusFun['ststyle'];
                $stsbatch = $SpStatusFun['stsbatch'];
                $detststyle = $SpStatusFun['detststyle'];

                $BnkSpStatusFun  = getStsandStsdtlsStyle($bankstat);
                $Bnkdetststyle = $BnkSpStatusFun['detststyle'];
                
                $pnameList = '';
                $spnameList = '';
                
                $sql = "SELECT  x.prjId, x.sprjId, y.pname, z.spname FROM fin_payment_request_Advance_rentdtls x INNER JOIN prj_project y ON x.prjId = y.id INNER JOIN prj_subproject z ON x.sprjId = z.id WHERE x.allpayid = '$allpayid'";
                
                $result = mysqli_query($con, $sql);
                if ($result && mysqli_num_rows($result) > 0) {
                    $pnameList = '<ul class="list-unstyled mb-0">';
                    $spnameList = '<ul class="list-unstyled mb-0">';
                    while ($row = mysqli_fetch_assoc($result)) {
                        $pnameList .= '<li>' . htmlspecialchars($row['pname']) . '</li>';
                        $spnameList .= '<li>' . htmlspecialchars($row['spname']) . '</li>';
                    }
                    $pnameList .= '</ul>';
                    $spnameList .= '</ul>';
                } else {
                    $pnameList = '-';
                    $spnameList = '-';
                }



                $sPaRy = [
                    'ReqType' => $request_for,
                    'ReqNo' => $pr_num,
                    'Organiation' => $organisation,
                    'Creditor' => $companynm,
                    'Rentype' => $rentType,
                    'Renturpose' => $rentPurpose,
                    'pnameList' => $pnameList,
                    'spnameList' => $spnameList,
                    'ReqAmount' => $payreq_amt,
                    'Createdy' => $fullname,
                    'Createdt' => $created_on,
                    'statusNM' => $statusNM,
                    'data' => $data . ' <br> <span>' . $parallel_stageremark . '</span>',
                    // 'data' => $data,
                    'pay_request_id' => $pay_request_id,
                    'allpayid' => $allpayid,
                    'ststyle' => $SpStatusFun['ststyle'],
                    'stsbatch' => $SpStatusFun['stsbatch'],
                    'detststyle' => $SpStatusFun['detststyle'],
                    'Bnkdetststyle' => $BnkSpStatusFun['detststyle'],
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
            $output .= '<td class="text-center vlnSp">' . $sArray['ReqType'] . '</td>';
            $output .= '<td class="text-right vlnSp">' . $sArray['ReqNo'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['Organiation'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['Creditor'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['Rentype'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['Renturpose'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['pnameList'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['spnameList'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['ReqAmount'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['Createdy'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['Createdt'] . '</td>';
            $output .= '<td class="text-center fw-bold vlnSp"><span class="' . $sArray['stsbatch'] . ' ' . $sArray['ststyle'] . '" style="width:100%">' . $sArray['statusNM'] . '</span></td>';
            $output .= '<td class="text-center vlnSp ' . $sArray['detststyle'] . '">' . $sArray['data'] . '</td>';
            $output .= '<td class="text-center ' . $sArray['Bnkdetststyle'] . '">Request not Approved yet</td>';
            $output .= '<td class="text-center vlnSp"><a href="AdvanceRentPayment_view.php?allpayid=' . $sArray['allpayid'] . '&prv=' . $returntype . '&id=' . $sArray['pay_request_id'] . '" class="btn btn-success btn-xs " onclick="storeCurrentPageURL()" ><i class="fa-solid fa-eye"></i> View </a></td>';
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

            // Variable Mapping
            $pay_request_id  = $fetchp->pay_request_id;
            $allpayid        = $fetchp->allpayid;
            $organisation_id = $fetchp->organisation_id;
            $payreq_by_id    = $fetchp->payreq_by_id;
            $pr_num          = $fetchp->pr_num;
            $payreq_dt       = $fetchp->payreq_dt;
            $request_for     = $fetchp->request_for;
            $payreq_amt      = $fetchp->payreq_amt;
            $status          = $fetchp->payreq_status;
            $stageNo         = $fetchp->current_aprvl_stage;
            $rentVendor      = $fetchp->rentVendor;
            $rentType        = $fetchp->rentType;
            $rentPurpose     = $fetchp->rentPurpose;
            $companynm       = $fetchp->companynm;
            $organisation    = $fetchp->organisation;
            $fullname        = $fetchp->fullname;
            $CreatedDtTime   = $fetchp->CreatedDtTime;
            $bankstat        = $fetchp->bank_payment_sts;
            $payment_status  = $fetchp->payment_status;

            // Concepts & Table Updates
            $sql = "SELECT group_id  FROM fin_payreq_aprvl_msg  WHERE payreqid = ?  ORDER BY id ASC  LIMIT 1";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("i", $pay_request_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $group_idFrmHis = $result->fetch_assoc()['group_id'] ?? 0;

            $CreatorDptId   = getdeptid($con, $payreq_by_id);
            $created_on     = date('d-m-Y H:i:s', strtotime($CreatedDtTime));

            // Logic for Status Name
            $statusNM =  getstatus($con, 'fin_payreq_aprvl_msg', 'payreqid', $pay_request_id, 'stage_remark', 'payreq_status');
            
            $statusNM = empty($statusNM) ? 'Request Raised' : $statusNM;
            // Handling Data and Bank Descriptions
            $bankdatat = '';
            $bankStatus = ''; // Initialize

            $parallel_stageremark = '';
            if ($status == 0 || $status == 2) {
                $data = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $CreatorDptId, $payreq_amt, $payreq_by_id, 'fin_payreq_aprvl_msg', 'payreqid', 'stat_msg_by', 'payreq_status', 'id', $pay_request_id, 'reqaprvstg', $organisation_id, 'group_id', $group_idFrmHis, 'fin_all_pay_request', 'payreq_status', 'current_aprvl_stage');
                $bankStatus = 'Request Not Approved Yet';
                $bankdatat  = 'Not sent to banking Approval';
                $parallel_stageremark = getapprovalremark($con, $menuid, 'fin_payreq_aprvl_msg', $pay_request_id, $stageNo, 'payreqid', 'reqaprvstg', 'payreq_status', $payreq_amt);
            } else {
                $data = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $pay_request_id, $status, 'stat_msg_by', 'payreq_status');

                // Setting specific Bank Data Labels
                if ($status == '6') {
                    $bankdatat = 'Rejected';
                } else {
                    if ($bankstat == '0' && $status == '1') {
                        $bankdatat = 'Banking Approval Pending by Rohit Mallik,Vishwajeet Kumar,Umesh Chandra Rout,Rahul Sharma';
                    } elseif ($bankstat == '2') {
                        $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                    } elseif ($bankstat == '3') {
                        $bankdatat = 'Banking Approval Pending by Babita Singh';
                    } elseif ($bankstat == '1') {
                        $bankdatat = 'Banking Approval Approved';
                    } elseif ($status == '6' && $bankstat == '4') {
                        $bankdatat = 'Reject By First Stage Banking Approver';
                    } elseif ($bankstat == '5') {
                        $bankdatat = 'Reject By Samarendra Sangram Singh';
                    } elseif ($bankstat == '6') {
                        $bankdatat = 'Reject By Babita Singh';
                    } elseif ($bankstat == '2' && $status == '4') {
                        $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                    }
                }
            }

            // Banking Status Heading Logic
            if ($status != '0' && $bankstat == '0') {
                if ($status == '1' && $payment_status != '2') {
                    $bankStatus = "First Stage Banking approval pending";
                }
            } elseif ($status != '0' && $bankstat != '0') {
                // FIXED: If bankdatat already has the rejection message, we set bankStatus to 'Rejected' to avoid duplication
                if ($status == '6' && $bankstat == '4') {
                    $bankStatus = 'Rejected';
                } else {
                    $statusMap = [
                        '1' => 'Banking Approval Approved',
                        '2' => 'Second Stage Banking Approval Pending',
                        '3' => 'Third Stage Banking Approval Pending',
                        '5' => 'Reject By Second Stage Banking Approver',
                        '6' => 'Reject By Third Stage Banking Approver',
                    ];
                    $bankStatus = $statusMap[$bankstat] ?? 'Unknown Banking Status';
                }
            }

            $prNum = mysqli_real_escape_string($con, $pr_num); // Safe DB access
            $msgqr1 = mysqli_query($con, "SELECT COUNT(*) AS total, `pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '$prNum'");
            $getbank = mysqli_fetch_object($msgqr1);
            $payEntryStatus = 'Not At Assigned';
            if ($getbank->total > 0) {
                switch ($getbank->pay_approval_stat) {
                    case '3':
                        $payEntryStatus = 'Payment Reject (Not Assigned)';
                        break;
                    case '2':
                        $payEntryStatus = 'Payment Completed (Assigned)';
                        break;
                    default:
                        $payEntryStatus = 'Payment In Process';
                        break;
                }
            }

            if ($payment_status == '2' && $status == '1') {
                $bankStatus .= '<br><span style="color: Orange;"><b>Online</b></span><br>';
                $bankStatus .= '<br><span style="color: Green; font-weight: bold;"><b>' . $payEntryStatus . '</b></span>';
            } elseif ($bankstat != '0' && $status == '1') {
                $bankStatus .= '<br><span style="color: Orange;"><b>Offline</b></span><br>';
                $bankStatus .= '<br><span style="color: Blue; font-weight: bold;"><b>' . $payEntryStatus . '</b></span>';
            } else {
                $bankStatus .= '<br><span style="color: Blue;"><b>Not Yet Started</b></span>';
            }
            // Visual Styling Functions
            $SpStatusFun    = getStsandStsdtlsStyle($status);
            $ststyle        = $SpStatusFun['ststyle'] ?? '';
            $stsbatch       = $SpStatusFun['stsbatch'] ?? '';
            $detststyle     = $SpStatusFun['detststyle'] ?? '';

            $BnkSpStatusFun = getStsandStsdtlsStyle($bankstat);
            $Bnkdetststyle  = $BnkSpStatusFun['detststyle'] ?? '';
            
            $pnameList = '';
            $spnameList = '';
            
            $sql = "SELECT  x.prjId, x.sprjId, y.pname, z.spname FROM fin_payment_request_Advance_rentdtls x INNER JOIN prj_project y ON x.prjId = y.id INNER JOIN prj_subproject z ON x.sprjId = z.id WHERE x.allpayid = '$allpayid'";
            
            $result = mysqli_query($con, $sql);
            if ($result && mysqli_num_rows($result) > 0) {
                $pnameList = '<ul class="list-unstyled mb-0">';
                $spnameList = '<ul class="list-unstyled mb-0">';
                while ($row = mysqli_fetch_assoc($result)) {
                    $pnameList .= '<li>' . htmlspecialchars($row['pname']) . '</li>';
                    $spnameList .= '<li>' . htmlspecialchars($row['spname']) . '</li>';
                }
                $pnameList .= '</ul>';
                $spnameList .= '</ul>';
            } else {
                $pnameList = '-';
                $spnameList = '-';
            }


            // Table Row Assembly
            $output .= '<tr style="vertical-align:middle">
                <td class="text-center vlnSp">' . $i . '</td>
                <td class="text-center vlnSp">' . $request_for . '</td>
                <td class="text-center vlnSp">' . $pr_num . '</td>
                <td class="text-center vlnSp">' . $organisation . '</td>
                <td class="text-center vlnSp">' . $companynm . '</td>
                <td class="text-center vlnSp">' . $rentType . '</td>
                <td class="text-center vlnSp">' . $rentPurpose . '</td>
                <td class="text-center vlnSp">' . $pnameList . '</td>
                <td class="text-center vlnSp">' . $spnameList . '</td>
                <td class="text-right vlnSp">' . $db->formatIndianCurrencySP($payreq_amt, '1') . '</td>
                <td class="text-center vlnSp">' . $fullname . '</td>
                <td class="text-center vlnSp">' . $created_on . '</td>
                <td class="text-center fw-bold"><span class="' . $ststyle . ' ' . $stsbatch . '" style="width:100%">' . $statusNM . '</span></td>
                <td class="text-center ' . $detststyle . '">' . $data . ' <br> <span>' . $parallel_stageremark . '</span></td>
                <td class="text-center ' . $Bnkdetststyle . '">' . $bankStatus . '<hr style="margin:2px 0 !important;border-top:1px solid black"> <span style="font-size:0.85em">' . $bankdatat . '</span></td>
                <td class="text-center vlnSp" style="width:119px">';

            if ($returntype == 'lst1' && ($status =='0' || $status == '4') ) {
                $output .= '<a href="AdvanceRentPayment_edit.php?allpayid=' . $allpayid . '&prv=' . $returntype . '&id=' . $pay_request_id . '" class="btn btn-success btn-xs mr-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-pen"></i> Edit </a>';
            }

            $output .= '<a href="AdvanceRentPayment_view.php?allpayid=' . $allpayid . '&prv=' . $returntype . '&id=' . $pay_request_id . '" class="btn btn-danger btn-xs" onclick="storeCurrentPageURL()"><i class="fa-solid fa-receipt"></i> View </a>';
            $output .= '</td></tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="12"><b style="color:red;">" No data was found. Please try your request again ! "</b></td></tr>';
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
