<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

function securityExportRowsV2($con)
{
    $query = trim((string)($_GET['query'] ?? ''));
    if ($query === '') exit('Missing export query.');
    $tab = (string)($_GET['tabValue'] ?? '10');
    $conditions = ["a.request_for='Others'", "a.payment_type='2'"];
    if ($tab === '10') $conditions[] = "a.emergency_pay='0'";
    if ($tab === '9') $conditions[] = "a.emergency_pay='1'";
    if ($tab === '4') {
        $sessionId = mysqli_real_escape_string($con, (string)($_SESSION['ERP_SESS_ID'] ?? ''));
        $conditions[] = "a.payreq_status='4' AND EXISTS (SELECT 1 FROM fin_payreq_aprvl_msg h WHERE h.payreqid=a.pay_request_id AND h.payreq_status='4' AND h.stat_msg_by='$sessionId')";
    }
    $filters = ['req_no' => 'a.pr_num', 'organisation' => 'a.organisation_id', 'reqby' => 'a.payreq_by_id', 'project' => 'a.project_id', 'subproj' => 'a.sub_prj', 'debtor' => 'y.id', 'reqamnt' => 'a.payreq_amt'];
    foreach ($filters as $key => $column) if (isset($_GET[$key]) && $_GET[$key] !== '') $conditions[] = "$column='" . mysqli_real_escape_string($con, (string)$_GET[$key]) . "'";
    if (!empty($_GET['fromDate']) && !empty($_GET['toDate'])) {
        $from = DateTime::createFromFormat('d/m/Y', $_GET['fromDate']);
        $to = DateTime::createFromFormat('d/m/Y', $_GET['toDate']);
        if ($from && $to) $conditions[] = "DATE(a.payreq_dt) BETWEEN '" . $from->format('Y-m-d') . "' AND '" . $to->format('Y-m-d') . "'";
    }
    if (!empty($_GET['search_input_all'])) {
        $s = mysqli_real_escape_string($con, (string)$_GET['search_input_all']);
        $conditions[] = "(e.organisation LIKE '%$s%' OR d.fullname LIKE '%$s%' OR a.payreq_amt LIKE '%$s%' OR b.pname LIKE '%$s%' OR c.spname LIKE '%$s%' OR a.pr_num LIKE '%$s%' OR y.subtypenm LIKE '%$s%')";
    }
    $query = preg_replace('/\s+ORDER BY\s+[^;]+$/i', '', $query) . ' AND ' . implode(' AND ', $conditions) . ' ORDER BY a.id DESC';
    $result = mysqli_query($con, $query);
    if (!$result) exit('Export query failed: ' . mysqli_error($con));
    $rows = [];
    $format = getDateFormat($con);
    while ($row = mysqli_fetch_object($result)) {
        if (($tab === '10' || $tab === '9') && !securityApproverV2($con, $row)) continue;
        $detailResult = mysqli_query($con, "SELECT x.subtypenm,z.pname,a.spname FROM fin_grouping_subtype x JOIN fin_payment_request_others y ON y.othrhead=x.id LEFT JOIN prj_project z ON y.prjid=z.id LEFT JOIN prj_subproject a ON y.subprj_id=a.id WHERE y.payreq_id='" . (int)$row->pay_request_id . "'");
        $detail = $detailResult ? mysqli_fetch_object($detailResult) : null;
        $status = (string)$row->payreq_status === '0' ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $row->id, 'stage_remark', 'payreq_status');
        $statusDetails = securityStatusDetailsV2($con, $row, $tab);
        $rows[] = [$row->pr_num, getDtlsV2($con, 'organisation', 'prj_organisation', 'id', $row->organisation_id), getemployeedetails($con, $row->payreq_by_id), date($format, strtotime($row->payreq_dt)), $row->payreq_amt, $detail->subtypenm ?? 'Not Available', $detail->pname ?? 'Not Available', $detail->spname ?? 'Not Available', $status, $statusDetails];
    }
    return $rows;
}

function securityStatusDetailsV2($con, $row, $tab)
{
    if ($tab === '4') {
        return statuswithother($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $row->id, $row->payreq_status, 'stat_msg_by');
    }

    $menuid = getMenuById($con, 'finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php');
    $stage_no = $row->current_aprvl_stage;
    $stat = $row->payreq_status;
    $project_id = $row->project_id;
    $subproj_id = $row->sub_prj;
    $dept_id = getdeptid($con, $row->payreq_by_id);
    $requestamt = $row->payreq_amt;
    $created_by = $row->payreq_by_id;
    $dtlstable = 'fin_payreq_aprvl_msg';
    $dtlsrefidcol = 'payreqid';
    $getfield_id = 'stat_msg_by';
    $dtlsstatuscol = 'payreq_status';
    $tblid = 'id';
    $refid = $row->pay_request_id;
    $stageColumnHistory = 'reqaprvstg';
    $orgn_id = $row->organisation_id;

    return payliststatuswith(
        $con,
        $menuid,
        $stage_no,
        $stat,
        $project_id,
        $subproj_id,
        $dept_id,
        $requestamt,
        $created_by,
        $dtlstable,
        $dtlsrefidcol,
        $getfield_id,
        $dtlsstatuscol,
        $tblid,
        $refid,
        $stageColumnHistory,
        $orgn_id
    );
}

function securityApproverV2($con, $row)
{
    $ids = getapprover($con, getMenuById($con, 'finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php'), $row->current_aprvl_stage, $row->payreq_status, $row->project_id, $row->sub_prj, getdeptid($con, $row->payreq_by_id), $row->payreq_amt, $row->payreq_by_id, 'fin_payreq_aprvl_msg', 'payreqid', $row->pay_request_id, 'payreq_status', 'reqaprvstg', 'stat_msg_by', $row->organisation_id);
    return in_array((string)($_SESSION['ERP_SESS_ID'] ?? ''), array_map('trim', explode(',', (string)$ids)), true);
}
function getDtlsV2($con, $field, $table, $condition, $value)
{
    $value = mysqli_real_escape_string($con, (string)$value);
    $r = mysqli_query($con, "SELECT `$field` FROM `$table` WHERE `$condition`='$value' LIMIT 1");
    $o = $r ? mysqli_fetch_object($r) : null;
    return $o ? $o->$field : 'Not Available';
}
