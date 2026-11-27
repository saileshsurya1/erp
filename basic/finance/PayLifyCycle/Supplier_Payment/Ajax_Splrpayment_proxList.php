<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
include "../../dbFunctions.php";
$db = new Dbfunctions($con);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];

// Validate and sanitize POST data
$query = isset($_POST['query']) ? $_POST['query'] : '';
$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$pageName = isset($_POST['pageNam']) ? $_POST['pageNam'] : '';

$start = ($page > 1) ? (($page - 1) * $limit) : 0;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit;

// Buffer output
ob_start();

try {
    // Execute the main query
    $statement = mysqli_query($con, $query);
    $total_data = mysqli_num_rows($statement);

    // Execute the filtered query with pagination
    $statement = mysqli_query($con, $filter_query);

    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;

    $output = '';
    $output1 = '';

    $SpStatusFun = getStsandStsdtlsStyle($status);
    $ststyle = $SpStatusFun['ststyle'];
    $stsbatch = $SpStatusFun['stsbatch'];
    $detststyle = $SpStatusFun['detststyle'];



    if ($total_data > 0) {
        $i = $start + 1; // Row numbering start

        // Loop through each row and create output
        while ($fetchp = mysqli_fetch_object($statement)) {
            $supplier_name = $fetchp->supplier_name;
            $suppliernm_id = $fetchp->id;
            $request_pending = 0;
            $request_Approve = 0;
            $Assignment_Pending = 0;
            $Assignment_Approve = 0;

            $sql4ReqPending2_0_4 = mysqli_query($con, "SELECT y.splrnm,SUM(x.payreq_amt) AS reqPendingSplr FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_supplier` y ON(x.pay_request_id = y.payreq_id) WHERE x.payreq_status IN ('0','2','4','5')  AND y.splrnm='$suppliernm_id' GROUP BY y.splrnm ");
            $result1 = mysqli_fetch_object($sql4ReqPending2_0_4);
            $reqPendingSplr = $result1->reqPendingSplr;
            if ($reqPendingSplr == '') $reqPendingSplr = 0;

            $sql4ReqPending2_0_4Other = mysqli_query($con, "SELECT x.prtclr,m.party_name,sum(x.reqst_amt) as reqPendingOther FROM `fin_payment_request_others` x LEFT JOIN fin_all_pay_request m ON (m.pay_request_id=x.payreq_id)  WHERE x.`othrhead` = '2' AND m.splrnm='$suppliernm_id' AND m.payreq_status IN ('0','2','4','5') GROUP BY x.prtclr  ");
            $result1 = mysqli_fetch_object($sql4ReqPending2_0_4Other);
            $reqPendingOther = $result1->reqPendingOther;
            if ($reqPendingOther == '') $reqPendingOther = 0;


            $request_pending = ($reqPendingSplr + $reqPendingOther  );
            // End of the Payment Request Pending Fetch for Supplier name

            $sql4ReqApprove1 = mysqli_query($con, "SELECT y.splrnm,SUM(x.payreq_amt) AS reqApproveSupplier FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_supplier` y ON(x.pay_request_id = y.payreq_id) WHERE x.payreq_status='1' AND y.splrnm='$suppliernm_id' GROUP BY y.splrnm ");
            $result1 = mysqli_fetch_object($sql4ReqApprove1);
            $reqApproveSupplier = $result1->reqApproveSupplier;
            if ($reqApproveSupplier == '') $reqApproveSupplier = 0;

            $sql4ReqApproveOther = mysqli_query($con, "SELECT x.prtclr,m.party_name,sum(x.reqst_amt) as reqApproveOther FROM `fin_payment_request_others` x LEFT JOIN fin_all_pay_request m ON (m.pay_request_id=x.payreq_id)  WHERE x.`othrhead` = '2' AND m.splrnm='$suppliernm_id' AND m.payreq_status ='1' GROUP BY x.prtclr  ");
            $result1 = mysqli_fetch_object($sql4ReqApproveOther);
            $reqApproveOther = $result1->reqApproveOther;
            if ($reqApproveOther == '') $reqApproveOther = 0;

            $request_Approve = ($reqApproveSupplier + $reqApproveOther );
            // End of the Payment Request Approve for the Supplier 


            $sql4AssignPendingSupplier1_0 = mysqli_query($con, "SELECT x.payee_nm,y.suplrnm,SUM(r.transac_amt) AS payAssignPendingSupplier FROM `fin_payment_entry` x INNER JOIN `fin_payment_entry_supplier` y ON (x.id = y.payent_id) INNER JOIN `fin_banking_imports` r ON (r.id= x.bnkimprt_id) WHERE x.pay_approval_stat IN ('1','0') AND x.trnsc_type='Debit' AND y.suplrnm='$suppliernm_id' GROUP BY y.suplrnm  ");
            $result1 = mysqli_fetch_object($sql4AssignPendingSupplier1_0);
            $payAssignPendingSupplier = $result1->payAssignPendingSupplier;
            if ($payAssignPendingSupplier == '') $payAssignPendingSupplier = 0;

            $sql4AssignPendingOther1_0 = mysqli_query($con, "SELECT x.id,x.pay_approval_stat,y.othrhd,y.particlr, SUM(y.paid_othr_amt) AS payAssignPendingOther FROM `fin_payment_entry` x INNER JOIN `fin_payment_entry_others` y ON (x.id=y.payent_id) WHERE x.pay_approval_stat IN ('1','0') AND x.trnsc_type='Debit' AND y.othrhd='2' AND y.particlr='$suppliernm_id' GROUP BY y.particlr ");
            $result1 = mysqli_fetch_object($sql4AssignPendingOther1_0);
            $payAssignPendingOther = $result1->payAssignPendingOther;
            if ($payAssignPendingOther == '') $payAssignPendingOther = 0;

            $sql4ReqPending0_3JExp = mysqli_query($con, "SELECT SUM(a.amount) AS reqPendingExpense,a.expense_reasons as splrtype,a.expense_reasons_subgroup as splrid,b.id,b.finl_aprvl FROM `exp_journal_expenditure`a LEFT JOIN `exp_journal_entry`b ON(b.id =a.journal_id) WHERE a.expense_reasons_subgroup = '$suppliernm_id' AND  a.expense_reasons='2' AND b.finl_aprvl IN ('0','3') GROUP BY a.expense_reasons_subgroup ");
            $result1 = mysqli_fetch_object($sql4ReqPending0_3JExp);
            $reqPendingExpense = $result1->reqPendingExpense;
            if ($reqPendingExpense == '') $reqPendingExpense = 0;

            $sql4ReqPending0_3Adj = mysqli_query($con, "    SELECT SUM(b.dbt) AS adjPendingReqAmnt,b.nm  FROM `adjustment_entry_details` b INNER JOIN adjustment_entry a on (a.id=b.adj_id) INNER JOIN `prj_project` u ON(u.id = b.prj) INNER JOIN `prj_subproject` v ON (v.id = b.subprj) WHERE a.status IN ('0','3') AND b.inv_typ='2' AND b.dc_typ = '1' AND a.nm='$suppliernm_id' GROUP BY b.nm   ");
            $result1 = mysqli_fetch_object($sql4ReqPending0_3Adj);
            $adjPendingReqAmnt = $result1->adjPendingReqAmnt;
            if ($adjPendingReqAmnt == '') $adjPendingReqAmnt = 0;


            $Assignment_Pending = ($payAssignPendingSupplier + $payAssignPendingOther + $reqPendingExpense + $adjPendingReqAmnt);
            // End of Payment Assignment  Pending count  

            $sql4AssignApproveSupplier = mysqli_query($con, "SELECT x.payee_nm,y.suplrnm,SUM(r.transac_amt) AS payAssignApproveSplr FROM `fin_payment_entry` x INNER JOIN `fin_payment_entry_supplier` y ON (x.id = y.payent_id) INNER JOIN `fin_banking_imports` r ON (r.id= x.bnkimprt_id) WHERE x.pay_approval_stat='2' AND x.trnsc_type='Debit' AND y.suplrnm='$suppliernm_id' GROUP BY y.suplrnm  ");
            $result1 = mysqli_fetch_object($sql4AssignApproveSupplier);
            $payAssignApproveSplr = $result1->payAssignApproveSplr;
            if ($payAssignApproveSplr == '') $payAssignApproveSplr = 0;

            $sql4AssignApproveOther = mysqli_query($con, "SELECT x.id,x.pay_approval_stat,y.othrhd,y.particlr, SUM(y.paid_othr_amt) AS payAssignApproveOth FROM `fin_payment_entry` x INNER JOIN `fin_payment_entry_others` y ON (x.id=y.payent_id) WHERE x.pay_approval_stat='2' AND x.trnsc_type='Debit' AND y.othrhd='2' AND y.particlr='$suppliernm_id' GROUP BY y.particlr ");
            $result1 = mysqli_fetch_object($sql4AssignApproveOther);
            $payAssignApproveOth = $result1->payAssignApproveOth;
            if ($payAssignApproveOth == '') $payAssignApproveOth = 0;

            $sql4ReqPending0_3JExp = mysqli_query($con, "SELECT SUM(a.amount) AS reqApprovExpense,a.expense_reasons as splrtype,a.expense_reasons_subgroup as splrid,b.id,b.finl_aprvl FROM `exp_journal_expenditure`a LEFT JOIN `exp_journal_entry`b ON(b.id =a.journal_id) WHERE a.expense_reasons_subgroup = '$suppliernm_id' AND  a.expense_reasons='2' AND b.finl_aprvl='1' GROUP BY a.expense_reasons_subgroup ");
            $result1 = mysqli_fetch_object($sql4ReqPending0_3JExp);
            $reqApprovExpense = $result1->reqApprovExpense;
            if ($reqApprovExpense == '') $reqApprovExpense = 0;

            $sql4ReqPending0_3Adj = mysqli_query($con, " SELECT SUM(b.dbt) AS adjApprvReqAmnt,b.nm  FROM `adjustment_entry_details` b INNER JOIN adjustment_entry a on (a.id=b.adj_id) INNER JOIN `prj_project` u ON(u.id = b.prj) INNER JOIN `prj_subproject` v ON (v.id = b.subprj) WHERE a.status ='1' AND b.inv_typ='2' AND b.dc_typ = '1' GROUP BY b.nm  ");
            $result1 = mysqli_fetch_object($sql4ReqPending0_3Adj);
            $adjPendingReqAmnt = $result1->adjApprvReqAmnt;
            if ($adjApprvReqAmnt == '') $adjApprvReqAmnt = 0;
            
            $Assignment_Approve = ($payAssignApproveSplr + $payAssignApproveOth  + $adjApprvReqAmnt +$reqApprovExpense);
            //End of the payment Assignment apprve pending amount count 


            // Start creating table rows
            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-left">' . $supplier_name . '</td>';
            $output .= '<td class="text-right">&#8377; ' . number_format($request_pending, 2) . '</td>';
            $output .= '<td class="text-right fw-bold" style="color:darkblue;">&#8377; ' . number_format($request_Approve, 2) . '</td>';
            $output .= '<td class="text-right fw-bold" >&#8377; ' . number_format($Assignment_Pending, 2) . '</td>';
            $output .= '<td class="text-right fw-bold" style="color:darkblue;">&#8377; ' . number_format($Assignment_Approve, 2) . '</td>';
            $output .= '<td class="text-center " >';
            $output .= '<a href="SupplierAnomalyDetails.php?splrnm=' . urlencode($suppliernm_id) . '" class="btn btn-success btn-xs ml-0 mr-1"><i class="fa-solid fa-eye"></i> View</a>';
            $output .= '</td>';
            $output .= '</tr>';

            $i++; // Increment row number
        }
    } else {
        // If no data is found
        $output .= '<tr align="center"><td colspan="5"><b style="color:red;">" No data was found. Please try your request again! "</b></td></tr>';
    }


    $end = $start + $limit;
    $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

    $output1 .= '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav>
                <ul class="pagination">';

    $total_links = ceil($total_data / $limit);
    $sr_flink = '';
    $sa_llink = '';
    $previous_link = '';
    $next_link = '';
    $page_link = '';
    $range = 2; // Number of pages to show before and after the current page

    if ($total_links > ($range * 2)) {
        if ($page < $range + 1) {
            for ($count = 1; $count <= ($range * 2); $count++) {
                $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
        } else {
            $end_limit = $total_links - $range;
            if ($page > $end_limit) {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
                    $page_array[] = $count;
                }
            } else {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $page - $range; $count <= $page + $range; $count++) {
                    $page_array[] = $count;
                }
                $page_array[] = '...';
                $page_array[] = $total_links;
            }
        }
    } else {
        for ($count = 1; $count <= $total_links; $count++) {
            $page_array[] = $count;
        }
    }
    for ($count = 0; $count < count($page_array); $count++) {
        if ($page == $page_array[$count]) {
            $page_link .= '<li class="page-item active"><a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a></li>';
            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                $sr_flink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1)">First</a></li>';
                $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                $sr_flink = '<li class="page-item disabled"><a class="page-link" href="#">First</a></li>';
                $previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
            }
            $next_id = $page_array[$count] + 1;
            if ($next_id >= $total_links) {
                $next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
                $sa_llink = '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
            } else {
                $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
                $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
        } else {
            if ($page_array[$count] == '...') {
                $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
            } else {
                $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
                $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
        }
    }
    $output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
    $output1 .= '</ul></nav></div></div>';

    $response = ["tbl" => $output, "pgHtml" => $output1];

    // Clear the output buffer
    ob_end_clean();
    echo json_encode($response);
} catch (Exception $e) {
    ob_end_clean();
    $response = ["error" => $e->getMessage()];
    echo json_encode($response);
}
