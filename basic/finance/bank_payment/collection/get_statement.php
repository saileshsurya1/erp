<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
include_once('functions.php');
include_once('Common_Pagination/pagination.php');
$session_id         = $_SESSION['ERP_SESS_ID'];
$limit              = $_POST['limit'];
list($page, $start) = limitOffsetPagination($limit, 'pg_my_collection_statement');
$response           = array();
$pgNum              = $_POST['pg_my_collection_statement'];
$query              = $_POST['query'];
$filter_query       = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement          = mysqli_query($con, $query);
$total_data         = mysqli_num_rows($statement);
$statement          = mysqli_query($con, $filter_query);
$total_filter_data  = mysqli_num_rows($statement);
$output             = "";

if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {

        // ==================================================
        // ONLY FOR SHOWING IN LIST
        // ==================================================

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
            $url = "finance/bank_payment/collection/pending_statement.php";
        } else if ($fetch->type == '0') {
            $url = "finance/bank_payment/collection/my_statement.php";
        }
        $menuid      = getMenuById($con, $url);

        $where       = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
        $hist_status = getDbResult($con, $hstatus, $table, $where);
        $groupid     = getDbResult($con, $group_id_name, $table, $where);

        // Status text
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $hstatus, $tblid, $refid, $hstage, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $hstatus);
        }

        // Stage remark
        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $hstage, $hstatus, $request_amt);

        // Status and Stage color 
        $colors = colorOptionsPagination($stat);
        $st_style = $colors['style'];
        $stg_cl = $colors['stage'];
        
        $output .= '<tr class="text-center">
            <td>' . $i . '</td>
            <!-- Request No. -->
            <td>' . $req_no . '</td>
            <!-- SubType -->
            <td>' . customWrap($sub_type) . '</td>
            <!-- Beneficiary Name -->
            <td>' . customWrap($beneficiary_nm) . '</td>
            <!-- Account Number -->
            <td>' . $account_num . '</td>
            <!-- Transaction Date -->
            <td>' . customWrap($txn_date) . '</td>
            <!-- Payment Date -->
            <td>' . customWrap($pstd_date) . '</td>
            <!-- Narrative -->
            <td>' . customWrap($txn_desc) . '</td>
            <!-- Customer Reference No. -->
            <td>' . $txn_id . '</td>
            <!-- Cheque No. -->
            <td>' . $cheque_no . '</td>
            <!-- Transaction Type -->
            <td>' . $txn_type . '</td>
            <!-- Debit -->
            <td class="text-right">' . $debit_amt . '</td>
            <!-- Credit -->
            <td class="text-right">' . $credit_amt . '</td>
            <!-- Running Balance -->
            <td class="text-right"> ' . $txn_balance . ' </td>
            <!-- Created By -->
            <td class="text-right"> ' . customWrap($created_by_name) . ' </td>
            <!-- Created On -->
            <td class="text-right"> ' . customWrap($created_on) . ' </td>
            <!-- Status -->
            <td><span class="badgepending" style="' . $st_style . '"> ' . $status . '</span></td>
            <!-- Status Details -->
            <td><span style="' . $stg_cl . '">' . customWrap($data) . ' </span></td>
            <!-- Stage Remark -->
            <td><span style="color:red;"> ' . customWrap($stageremark) . ' </span></td>
            <!-- Operations -->
            <td><a href="view_collection_statement.php?id=' . $refid . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
        if ($_POST['pageName'] == 'My_Collection_Statement') {
            if ($empid == $session_id && ($stat == 3 || $stat == 0) && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')) {
                $output .= '<a href="add_statement_mapping.php?id=' . $refid . '" class="btn btn-warning btn-xs mb-1">
                                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                                        </a>';
            }
        }
        $output .= '</td></tr>';
        $i++;
    }
} else {
    $noRes = "No Records Found";
    $output .= '<tr>';
    $output .= '<td class="text-center" colspan="19" style="color: #ff0000;">' . $noRes . '</td>
                      </tr>';
}
//Pagination
$output1 = "";
$output1 = endPartPagination($page, $limit, $total_data, $start);

$response["tbl"] = $output;
// $response["testOuput"] = count($mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
