<?php

require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
include('../../functions.php');
if (session_id() == "") {
    session_start();
}
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
$session_id    = $_SESSION['ERP_SESS_ID'];
$filename      = 'Collection_Statement.csv';
$file          = fopen($filename, 'w');

$query         = $_POST['query'];
$tab           = $_POST['tab'] ?? '';
$pending_count = $_POST['pending_count'] ?? '';

$pageName      = $_POST['pageName'];
$statement     = mysqli_query($con, $query);
$total_data    = mysqli_num_rows($statement);
function safe($value)
{
    return !empty($value) ? htmlspecialchars($value) : 'Not Available';
}
function stmtBeneAccunt($con, $val)
{
    $sql = mysqli_query($con, "SELECT * FROM `fin_coll_stmt_map_hstry` WHERE parent_id = '$val' ORDER BY id LIMIT 1");
    if ($sql && mysqli_num_rows($sql) > 0) {
        return mysqli_fetch_assoc($sql);
    }
    return null;
}

$excel_type    = $_POST['type'] ?? '';
if (empty($excel_type)) {
    $column_headers = ["Sl.No.", "Request No", "SubType", "Erp Beneficiary Name", "Beneficiary Account Number", "Amount", "Deposit / Withdrawal", "Created By", "Created On", "Status", "Status Details", "Stage Remark"];
} else {
    $column_headers = ["Sl.No.", "Request No", "SubType", "Erp Beneficiary Name", "Beneficiary Account Number", "Amount", "Deposit / Withdrawal", "Statement Beneficiary Name", "Statement Account Number", "Created By", "Created On", "Status", "Status Details", "Stage Remark"];
}
fputcsv($file, $column_headers);

// echo "hiiiii "; die();
function getRowDataPending($con, $fetch, $session_id, $pageName, $tab, $excel_type)
{
    $req_no         = safe($fetch->req_no);
    $sub_type       = safe($fetch->sub_type);
    $beneficiary_nm = safe($fetch->beneficiary_nm);

    $account_no = safe($fetch->account_no);
    $amount     = safe($fetch->amount);
    $trans_type = safe($fetch->trans_type);

    $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1) ?? 'Not Available';
    $created_on      = !empty($fetch->created_on)
        ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on)))
        : 'Not Available';

    // Approval and status data
    $table       = 'fin_coll_stmt_map_hstry';
    $fieldname   = 'parent_id';
    $refid       = $fetch->id;

    $getfield    = "sts_remark";
    $hstatus     = 'hstry_status';
    $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $hstatus);

    if ($fetch->type == '0') {
        $menuid = getMenuById($con, "finance/bank_payment/collection/pending_statement.php");
    } else if ($fetch->type == '1') {
        $menuid = getMenuById($con, "finance/bank_payment/collection/my_statement.php");
    }

    $stage_no    = $fetch->stage;
    $stat        = $fetch->apv_status;
    $empid       = $fetch->created_by;
    $deptid      = getdeptid($con, $empid);

    $prj_id      = $fetch->prj_id;
    $subprj_id   = $fetch->subprj_id;
    $org_id      = $fetch->org_id;

    $request_amt = 'amount';
    $getfield_id = 'approve_by';
    $tblid       = 'id';
    $hstage      = "hstry_stage";

    $group_id_name  = 'group_id';
    $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
    $groupid        = getDbResult($con, 'group_id', $table, $where);

    $maintable      = 'fin_coll_stmt_map';
    $maintbl_status = 'apv_status';
    $maintbl_stage  = 'stage';
    $hist_status    = getDbResult($con, 'act_status', $table, $where);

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

    // When isPending is true or ispending == 'pending', session_id must be in approverarray
    // Only the session user who is an approver can see the row
    if (!in_array($session_id, $approverarray) && $tab == 'pending') {
        return null;
    } else {
        if (empty($excel_type)) {
            return [
                'req_no'         => $req_no,
                'sub_type'       => $sub_type,
                'beneficiary_nm' => $beneficiary_nm,
                'account_no'     => $account_no,
                'amount'         => $amount,
                'trans_type'     => $trans_type,
                'created_by'     => $created_by_name,
                'created_on'     => $created_on,
                'status'         => $status,
                'data'           => $data,
                'remark'         => $stageremark,
                'pageName'       => $pageName
            ];
        } else {
            $allExcelData    = stmtBeneAccunt($con, $fetch->id);
            $stmt_benenm     = $allExcelData['stmt_benenm'] ?? '';
            $stmt_accunt_num = $allExcelData['stmt_accunt_num'] ?? '';
            return [
                'req_no'         => $req_no,
                'sub_type'       => $sub_type,
                'beneficiary_nm' => $beneficiary_nm,
                'account_no'     => $account_no,
                'amount'         => $amount,
                'trans_type'     => $trans_type,
                'stmt_benenm'    => htmlspecialchars($stmt_benenm ?? 'Not Available'),
                'stmt_accunt_num' => htmlspecialchars($stmt_accunt_num ?? 'Not Available'),
                'created_by'     => $created_by_name,
                'created_on'     => $created_on,
                'status'         => $status,
                'data'           => $data,
                'remark'         => $stageremark,
                'pageName'       => $pageName
            ];
        }
    }
}
function getRowDataAllMy($con, $fetch, $pageName, $excel_type)
{
    $req_no         = safe($fetch->req_no);
    $sub_type       = safe($fetch->sub_type);
    $beneficiary_nm = safe($fetch->beneficiary_nm);

    $account_no = safe($fetch->account_no);
    $amount     = safe($fetch->amount);
    $trans_type = safe($fetch->trans_type);

    $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1) ?? 'Not Available';
    $created_on      = !empty($fetch->created_on)
        ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on)))
        : 'Not Available';

    // Approval and status data
    $table       = 'fin_coll_stmt_map_hstry';
    $fieldname   = 'parent_id';
    $refid       = $fetch->id;

    $getfield    = "sts_remark";
    $hstatus     = 'hstry_status';
    $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $hstatus);

    if ($fetch->type == '0') {
        $url = "finance/bank_payment/collection/pending_statement.php";
    } else if ($fetch->type == '1') {
        $url = "finance/bank_payment/collection/my_statement.php";
    }
    $menuid      = getMenuById($con, $url);

    $stage_no    = $fetch->stage;
    $stat        = $fetch->apv_status;
    $empid       = $fetch->created_by;
    $deptid      = getdeptid($con, $empid);

    $prj_id      = $fetch->prj_id;
    $subprj_id   = $fetch->subprj_id;
    $org_id      = $fetch->org_id;

    $request_amt = 'amount';
    $getfield_id = 'approve_by';
    $tblid       = 'id';
    $hstage      = "hstry_stage";

    $group_id_name  = 'group_id';
    $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
    $groupid        = getDbResult($con, 'group_id', $table, $where);

    $maintable      = 'fin_coll_stmt_map';
    $maintbl_status = 'apv_status';
    $maintbl_stage  = 'stage';
    $hist_status    = getDbResult($con, 'hstry_status', $table, $where);

    // Status text
    if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $hstatus, $tblid, $refid, $hstage, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
    } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $hstatus);
    }

    // Stage remark
    $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $hstage, $hstatus, $request_amt);

    if (empty($excel_type)) {
        return [
            'req_no'         => $req_no,
            'sub_type'       => $sub_type,
            'beneficiary_nm' => $beneficiary_nm,
            'account_no'     => $account_no,
            'amount'         => $amount,
            'account_no'     => $account_no,
            'trans_type'     => $trans_type,
            'created_by'     => $created_by_name,
            'created_on'     => $created_on,
            'status'         => $status,
            'data'           => $data,
            'remark'         => $stageremark,
            'pageName'       => $pageName
        ];
    } else {
        $allExcelData    = stmtBeneAccunt($con, $fetch->id);
        $stmt_benenm     = safe($allExcelData['stmt_benenm'] ?? '');
        $stmt_accunt_num = safe($allExcelData['stmt_accunt_num'] ?? '');
        return [
            'req_no'         => $req_no,
            'sub_type'       => $sub_type,
            'beneficiary_nm' => $beneficiary_nm,
            'account_no'     => $account_no,
            'amount'         => $amount,
            'account_no'     => $account_no,
            'trans_type'     => $trans_type,
            'stmt_benenm'    => $stmt_benenm,
            'stmt_accunt_num' => $stmt_accunt_num,
            'created_by'     => $created_by_name,
            'created_on'     => $created_on,
            'status'         => $status,
            'data'           => $data,
            'remark'         => $stageremark,
            'pageName'       => $pageName
        ];
    }
}

$rows = [];
$tab = $_POST['tab'];
if ($total_data > 0) {
    while ($fetch = mysqli_fetch_object($statement)) {
        if ($pageName == "Pending_Collection_Statement") {
            $row = getRowDataPending($con, $fetch, $session_id, $pageName, $tab, $excel_type);
            if ($row) $rows[] = $row;
        } else {
            $row = getRowDataAllMy($con, $fetch, $pageName, $excel_type);
            if ($row) $rows[] = $row;
        }
    }
}
if (count($rows) > 0) {
    $j = 1;
    foreach ($rows as $fetch_data) {
        if (empty($excel_type)) {
            $row_data = [
                $j,
                $fetch_data['req_no'],
                $fetch_data['sub_type'],
                $fetch_data['beneficiary_nm'],
                $fetch_data['account_no'],
                $fetch_data['amount'],
                $fetch_data['trans_type'],
                $fetch_data['created_by'],
                $fetch_data['created_on'],
                $fetch_data['status'],
                $fetch_data['data'],
                $fetch_data['remark']
            ];
        } else {
            $row_data = [
                $j,
                $fetch_data['req_no'],
                $fetch_data['sub_type'],
                $fetch_data['beneficiary_nm'],
                $fetch_data['account_no'],
                $fetch_data['amount'],
                $fetch_data['trans_type'],
                $fetch_data['stmt_benenm'],
                $fetch_data['stmt_accunt_num'],
                $fetch_data['created_by'],
                $fetch_data['created_on'],
                $fetch_data['status'],
                $fetch_data['data'],
                $fetch_data['remark']
            ];
        }
        fputcsv($file, $row_data);
        $j++;
    }
} else {
    fputcsv($file, ["No Records Found"]);
}

fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

// deleting file
unlink($filename);
exit();
