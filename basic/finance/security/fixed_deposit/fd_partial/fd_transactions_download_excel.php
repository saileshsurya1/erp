<?php
require_once('../../../../config.php');
require_once('../../../../auth.php');
include_once('../../../../approvalmatrixfunction.php');

if (session_id() == '') {
    session_start();
}

$sessionid = mysqli_real_escape_string($con, $_SESSION['ERP_SESS_ID']);
$tab = mysqli_real_escape_string($con, $_GET['tab_t'] ?? '');
$from_date = mysqli_real_escape_string($con, $_GET['from_date'] ?? '');
$to_date = mysqli_real_escape_string($con, $_GET['to_date'] ?? '');
$fd_no = mysqli_real_escape_string($con, $_GET['fd_no'] ?? '');
$org = mysqli_real_escape_string($con, $_GET['org'] ?? '');
$prj_id = mysqli_real_escape_string($con, $_GET['prj_id'] ?? '');
$sprj_id = mysqli_real_escape_string($con, $_GET['sprj_id'] ?? '');
$trans_code = mysqli_real_escape_string($con, $_GET['trans_code'] ?? '');
$trans_type = mysqli_real_escape_string($con, $_GET['trans_type'] ?? '');
$ref_no = mysqli_real_escape_string($con, $_GET['ref_no'] ?? '');
$search = mysqli_real_escape_string($con, $_GET['search'] ?? '');
$scope = mysqli_real_escape_string($con, $_GET['scope'] ?? 'all');
if($scope == 'my') {
    $where = " WHERE t.created_by = '$sessionid' ";
} else {
    $where = " WHERE 1=1 ";
}
if ($tab === 'pending_list') $where .= " AND t.status IN ('0', '2') ";
elseif ($tab === 'recheck_list') $where .= " AND t.status = '3' ";
elseif ($tab === 'aprv_list') $where .= " AND t.status = '1' ";
elseif ($tab === 'hold_list') $where .= " AND t.status = '4' ";
elseif ($tab === 'reject_list') $where .= " AND t.status = '6' ";
if ($from_date !== '') $where .= " AND DATE(t.created_on) >= '$from_date' ";
if ($to_date !== '') $where .= " AND DATE(t.created_on) <= '$to_date' ";
if ($fd_no !== '') $where .= " AND t.fd_no = '$fd_no' ";
if ($org !== '') $where .= " AND f.orgnist = '$org' ";
if ($prj_id !== '') $where .= " AND t.pr_id = '$prj_id' ";
if ($sprj_id !== '') $where .= " AND t.spr_id = '$sprj_id' ";
if ($trans_code !== '') $where .= " AND t.trans_code = '$trans_code' ";
if ($trans_type !== '') $where .= " AND t.trans_type = '$trans_type' ";
if ($ref_no !== '') $where .= " AND t.payment_reference = '$ref_no' ";
if ($search !== '') {
    $where .= " AND (t.created_on LIKE '%$search%' OR o.organisation LIKE '%$search%' OR pr.pname LIKE '%$search%' OR sp.spname LIKE '%$search%' OR m.fullname LIKE '%$search%' OR t.fd_no LIKE '%$search%' OR t.trans_code LIKE '%$search%') ";
}

$query = "SELECT t.*, f.fd_no AS parent_fd_no, f.orgnist AS org_id, o.organisation, pr.pname, sp.spname, m.fullname AS raised_by_name
    FROM fin_fd_transactions t
    INNER JOIN fin_fddtls f ON f.id = t.parent_fd_id
    LEFT JOIN prj_organisation o ON o.id = f.orgnist
    LEFT JOIN prj_project pr ON pr.id = t.pr_id
    LEFT JOIN prj_subproject sp ON sp.id = t.spr_id
    LEFT JOIN mstr_emp m ON m.id = t.created_by
    $where ORDER BY t.id DESC";
$result = mysqli_query($con, $query);

$filename = 'fd_transactions_' . date('Ymd_His') . '.csv';
$file = fopen('php://memory', 'w');
fputcsv($file, ['Sl.No.', 'Transaction Code', 'Parent FD No', 'Organisation', 'Project', 'Sub Project', 'Type', 'Requested Principal', 'Interest Received', 'Interest Adjustment', 'Total Settlement', 'Balance After', 'Reference No', 'Raised By', 'Date', 'Status', 'Pending With', 'Stage Remark']);
$status_names = [0 => 'Pending', 1 => 'Approved', 2 => 'Pending', 3 => 'Recheck', 4 => 'Hold', 6 => 'Rejected'];
$menuid = getMenuById($con, 'finance/security/fixed_deposit/fd_partial/pending_fd_transactions_register.php');
$i = 1;
while ($result && ($row = mysqli_fetch_object($result))) {
    $table = 'fin_fd_trans_enquiry_msgs';
    $refid = $row->id;
    $status = (int) $row->status;
    $stage_no = (int) $row->stage_no;
    $request_amount = $row->total_settlement_amt;
    $history_where = "trans_id = '$refid' ORDER BY id DESC LIMIT 1";
    $group_id = getDbResult($con, 'group_id', $table, $history_where);
    $pending_with = '';
    if ($status === 0 || $status === 2) {
        $pending_with = payliststatuswith($con, $menuid, $stage_no, $status, $row->pr_id, $row->spr_id, getdeptid($con, $row->created_by), $request_amount, $row->created_by, $table, 'trans_id', 'created_by', 'check_status', 'id', $refid, 'stage_no', $row->org_id, 'group_id', $group_id, 'fin_fd_transactions', 'status', 'stage_no');
    } else {
        $pending_with = statuswithother($con, $table, 'trans_id', $refid, $status, 'created_by', 'check_status');
    }
    $stage_remark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, 'trans_id', 'stage_no', 'check_status', $request_amount);
    fputcsv($file, [
        $i++,
        $row->trans_code ?: 'TRX-' . $row->id,
        $row->parent_fd_no,
        $row->organisation ?? '',
        $row->pname ?? '',
        $row->spname ?? '',
        $row->trans_type . ' (' . ($row->is_partial == 1 ? 'Partial' : 'Full') . ')',
        number_format((float) $row->requested_principal, 2, '.', ''),
        number_format((float) $row->interest_received, 2, '.', ''),
        $row->interest_adjustment === 'cancellation_amount' ? 'Against Trx Amt' : 'Against Balance Amt',
        number_format((float) $row->total_settlement_amt, 2, '.', ''),
        number_format((float) $row->balance_after_approval, 2, '.', ''),
        $row->payment_reference ?? '',
        $row->raised_by_name ?? '',
        date('d-m-Y H:i', strtotime($row->created_on)),
        $status_names[(int) $row->status] ?? 'Unknown',
        $pending_with,
        $stage_remark
    ]);
}
fseek($file, 0);
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
fpassthru($file);
fclose($file);
exit;
