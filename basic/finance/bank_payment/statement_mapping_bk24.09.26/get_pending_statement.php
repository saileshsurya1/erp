<?php
// Get Status Details Santosh 10/07/2025
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
include_once('Common_Pagination/pagination.php');
include_once('functions.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$session_id           = $_SESSION['ERP_SESS_ID'];
$limit                = $_POST['limit'];
list($page, $start)   = limitOffsetPagination($limit, 'pg_my_creditor_blacklisting');

$response             = array();
$pgNum                = $_POST['pg_my'];
$query                = $_POST['query'];

$pageName             = $_POST['pageName'];
$_SESSION['pg_my']    = $limit;
$_SESSION['pageName'] = $page;

$filter_query         = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement            = mysqli_query($con, $query);
$total_data           = mysqli_num_rows($statement);

$output               = "";
$tab                  = $_POST['tab'];

function getRowData($con, $fetch, $session_id, $isPending, $pageName)
{
    $req_no         = safe($fetch->req_no);
    $sub_type       = safe($fetch->subtypenm);
    $beneficiary_nm = safe($fetch->beneficiary_name);
    $account_num    = safe($fetch->account_num);

    $txn_date       = safe($fetch->txn_date);
    $pstd_date      = safe($fetch->pstd_date);
    $txn_desc       = safe($fetch->txn_desc);

    $txn_id         = safe($fetch->txn_id);
    $cheque_no      = safe($fetch->cheque_no);
    $txn_type       = safe($fetch->txn_type);

    $debit_amt      = safe($fetch->debit_amt);
    $credit_amt     = safe($fetch->credit_amt);
    $txn_balance    = safe($fetch->txn_balance);

    $org_nm         = safe($fetch->organisation);
    $prj_nm         = safe($fetch->pname);
    $subprj_nm      = safe($fetch->spname);

    $refid          = $fetch->id;

    $created_by_name = getAllemployeedetails($con, $fetch->created_by) ?? 'Not Available';
    $created_on      = !empty($fetch->created_on)
        ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on)))
        : 'Not Available';

    // ==================================================
    // APPROVAL RELATED RECORDS
    // ==================================================

    // ---------------- MAIN TABLE DETAILS ----------------

    $stage_no  = $fetch->stage;
    $stat      = $fetch->apv_status;
    $empid     = $fetch->created_by;

    $deptid    = getdeptid($con, $empid);

    $org_id    = $fetch->org_id;
    $prj_id    = $fetch->prj_id;
    $subprj_id = $fetch->subprj_id;

    // ===================== HISTORY TABLE VARIABLES ========================

    $table         = 'fin_coll_stmt_map_hstry';
    $fieldname     = 'parent_id';

    $getfield      = 'sts_remark';
    $hstatus       = 'hstry_status';

    $getfield_id   = 'approve_by';
    $hstage        = 'hstry_stage';

    $group_id_name = 'group_id';
    $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $hstatus);

    // ================== MAIN TABLE APPROVAL COLUMNS =========================

    $maintable      = 'fin_coll_stmt_map';
    $maintbl_status = 'apv_status';
    $maintbl_stage  = 'stage';
    $request_amt    = 'txn_balance';

    // ================== MENU =========================
    if ($fetch->type == '1') {
        $url = "finance/bank_payment/statement_mapping/pending_statement.php";
    } else if ($fetch->type == '0') {
        $url = "finance/bank_payment/statement_mapping/my_statement.php";
    }
    $menuid  = getMenuById($con, $url);
    $where   = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
    $groupid = getDbResult($con, $group_id_name, $table, $where);

    // =======================================
    // Status details
    // =======================================
    if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $hstatus, $tblid, $refid, $hstage, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
    } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $hstatus);
    }

    // =======================================
    // Stage Remark
    // =======================================
    $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $hstage, $hstatus, $request_amt);

    // =======================================
    // For Finding Approver
    // =======================================
    $approverarray = [];
    $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $refid, $hstatus, $hstage, $getfield_id, $org_id, $group_id_name, $groupid);
    if (strpos($approver, ',') !== false) {
        $approverarray = array_map('trim', explode(',', $approver));
    } else {
        $approverarray = [$approver];
    }

    // =======================================
    // For Color
    // =======================================
    $colors = colorOptionsPagination($stat);
    // echo $isPending;exit;
    if ($isPending && !in_array($session_id, $approverarray)) {
        return null;
    } else {
        return [
            'req_no'          => $req_no,
            'sub_type'        => customWrap($sub_type),
            'beneficiary_nm'  => customWrap($beneficiary_nm),
            'account_num'     => $account_num,
            'org_nm'          => $org_nm,
            'prj_nm'          => $prj_nm,
            'subprj_nm'       => $subprj_nm,
            'txn_date'        => customWrap($txn_date),
            'pstd_date'       => customWrap($pstd_date),
            'txn_desc'        => customWrap($txn_desc),
            'txn_id'          => $txn_id,
            'cheque_no'       => $cheque_no,
            'txn_type'        => $txn_type,
            'debit_amt'       => $debit_amt,
            'credit_amt'      => $credit_amt,
            'txn_balance'     => $txn_balance,
            'created_by'      => customWrap($created_by_name),
            'created_on'      => customWrap($created_on),
            'status'          => $status,
            'data'            => customWrap($data),
            'remark'          => customWrap($stageremark),
            'id'              => $refid,
            'style'           => $colors['style'],
            'stage_clr'       => $colors['stage'],
            'pageName'        => $pageName
        ];
    }
}

$rows = [];
$isPending = ($tab == "pending");
if ($total_data > 0) {
    while ($fetch = mysqli_fetch_object($statement)) {
        $row = getRowData($con, $fetch, $session_id, $isPending, $pageName);
        if ($row) $rows[] = $row;
    }
}

if (count($rows) > 0) {
    $j = $start + 1;
    for ($i = $start; $i < min($start + $limit, count($rows)); $i++) {
        $fetch_data = $rows[$i];

        $output .= "<tr class='text-center'>
            <td>{$j}</td>
            <!-- Request No. -->
            <td>{$fetch_data['req_no']}</td>
            <!-- SubType -->
            <td>{$fetch_data['sub_type']}</td>
            <!-- Beneficiary Name -->
            <td>{$fetch_data['beneficiary_nm']}</td>
            <!-- Account Number -->
            <td>{$fetch_data['account_num']}</td>
            <!-- Organisation -->
            <td>{$fetch_data['org_nm']}</td>            
            <!-- Project -->
            <td>{$fetch_data['prj_nm']}</td>            
            <!-- Sub-project -->
            <td>{$fetch_data['subprj_nm']}</td>
            <!-- Transaction Date -->
            <td>{$fetch_data['txn_date']}</td>
            <!-- Payment Date -->
            <td>{$fetch_data['pstd_date']}</td>
            <!-- Narrative -->
            <td>{$fetch_data['txn_desc']}</td>
            <!-- Customer Reference No. -->
            <td>{$fetch_data['txn_id']}</td>
            <!-- Cheque No. -->
            <td>{$fetch_data['cheque_no']}</td>
            <!-- Transaction Type -->
            <td>{$fetch_data['txn_type']}</td>
            <!-- Debit Amount -->
            <td class='text-right'>{$fetch_data['debit_amt']}</td>
            <!-- Credit Amount -->
            <td class='text-right'>{$fetch_data['credit_amt']}</td>
            <!-- Running Balance -->
            <td class='text-right'>{$fetch_data['txn_balance']}</td>
            <!-- Created By -->
            <td>{$fetch_data['created_by']}</td>
            <!-- Created On -->
            <td>{$fetch_data['created_on']}</td>
            <!-- Status -->
            <td><span class='badgepending' style='{$fetch_data['style']}'>{$fetch_data['status']}</span></td>
            <!-- Status Details -->
            <td><span style='{$fetch_data['stage_clr']}'>{$fetch_data['data']}</span></td>
            <!-- Stage Remark -->
            <td><span style='color:red;'>{$fetch_data['remark']}</span></td>
            <td><a href='view_collection_statement.php?id=" . $fetch_data['id'] . "&pageName=" . $fetch_data['pageName'] . "' class='btn btn-success btn-xs mb-1 mr-1'><i class='fa-solid fa-eye'></i> View</a></td>
        </tr>";
        $j++;
    }
} else {
    $output .= "<tr><td class='text-center' colspan='19' style='color:red;'>No Records Found</td></tr>";
}
//Pagination
$output1 = "";
$end = $limit * $page;
$output1 = endPartPagination($page, $limit, $total_data, $start, count($rows));

$response["tbl"] = $output;
// $response["testOuput"] = count($mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
