<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

function securityExportQuery($con)
{
    $query = trim((string)($_GET['query'] ?? ''));
    if ($query === '') {
        http_response_code(400);
        exit('Missing export query.');
    }

    $filters = [
        'req_no' => 'a.pr_num',
        'organisation' => 'a.organisation_id',
        'reqby' => 'a.payreq_by_id',
        'project' => 'a.project_id',
        'subproj' => 'a.sub_prj',
        'debtor' => 'y.id',
        'reqamnt' => 'a.payreq_amt'
    ];
    $conditions = [];
    foreach ($filters as $key => $column) {
        if (isset($_GET[$key]) && $_GET[$key] !== '') {
            $value = mysqli_real_escape_string($con, (string)$_GET[$key]);
            $conditions[] = "$column = '$value'";
        }
    }

    if (!empty($_GET['fromDate']) && !empty($_GET['toDate'])) {
        $from = DateTime::createFromFormat('d/m/Y', (string)$_GET['fromDate']);
        $to = DateTime::createFromFormat('d/m/Y', (string)$_GET['toDate']);
        if ($from && $to) {
            $conditions[] = "DATE(a.payreq_dt) BETWEEN '" . $from->format('Y-m-d') . "' AND '" . $to->format('Y-m-d') . "'";
        }
    }

    if (!empty($_GET['search_input_all'])) {
        $search = mysqli_real_escape_string($con, (string)$_GET['search_input_all']);
        $conditions[] = "(e.organisation LIKE '%$search%' OR d.fullname LIKE '%$search%' OR a.payreq_amt LIKE '%$search%' OR b.pname LIKE '%$search%' OR c.spname LIKE '%$search%' OR a.pr_num LIKE '%$search%' OR y.subtypenm LIKE '%$search%')";
    }

    $query = preg_replace('/\s+ORDER BY\s+[^;]+$/i', '', $query);
    $query .= $conditions ? ' AND ' . implode(' AND ', $conditions) : '';
    $query .= ' ORDER BY a.id DESC';
    return mysqli_query($con, $query);
}

function securityExportRows($con)
{
    $result = securityExportQuery($con);
    if (!$result) {
        http_response_code(500);
        exit('Unable to generate export: ' . mysqli_error($con));
    }

    $rows = [];
    $dateFormat = getDateFormat($con);
    while ($row = mysqli_fetch_object($result)) {
        $detailQuery = mysqli_query($con, "SELECT x.subtypenm, z.pname, a.spname FROM fin_grouping_subtype x JOIN fin_payment_request_others y ON y.othrhead = x.id LEFT JOIN prj_project z ON y.prjid = z.id LEFT JOIN prj_subproject a ON y.subprj_id = a.id WHERE y.payreq_id = '" . (int)$row->pay_request_id . "'");
        $detail = $detailQuery ? mysqli_fetch_object($detailQuery) : null;
        $status = ((string)$row->payreq_status === '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $row->id, 'stage_remark', 'payreq_status');
        $statusDetails = securityStatusDetails($con, $row);

        $rows[] = [
            'Request No' => $row->pr_num,
            'Organisation' => getDtls($con, 'organisation', 'prj_organisation', 'id', $row->organisation_id),
            'Request By' => getemployeedetails($con, $row->payreq_by_id),
            'Request Date' => date($dateFormat, strtotime($row->payreq_dt)),
            'Request Amount' => $row->payreq_amt,
            'Head' => $detail && $detail->subtypenm ? $detail->subtypenm : 'Not Available',
            'Project Name' => $detail && $detail->pname ? $detail->pname : 'Not Available',
            'Sub-Project Name' => $detail && $detail->spname ? $detail->spname : 'Not Available',
            'Status' => $status,
            'Status Details' => $statusDetails
        ];
    }
    return $rows;
}



function securityStatusDetails($con, $row)
{
    $tab = (string)($_GET['tabValue'] ?? '10');

    // Hold records: show the employee who placed the hold.
    if ($tab === '4') {
        return statuswithother(
            $con,
            'fin_payreq_aprvl_msg',
            'allpayreqid',
            $row->id,
            $row->payreq_status,
            'stat_msg_by'
        );
    }

    // Pending and urgent records: show the current approver.
    $menuid = getMenuById(
        $con,
        'finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php'
    );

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

    // payreqid stores pay_request_id.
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

function getDtls($con, $field, $table, $condition, $value)
{
    $value = mysqli_real_escape_string($con, (string)$value);
    $result = mysqli_query($con, "SELECT `$field` FROM `$table` WHERE `$condition` = '$value' LIMIT 1");
    $row = $result ? mysqli_fetch_object($result) : null;
    return $row ? $row->$field : 'Not Available';
}
