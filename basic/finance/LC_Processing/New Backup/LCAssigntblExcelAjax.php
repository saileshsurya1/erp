<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

if (session_id() == "") {
    session_start();
}

header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=LCAssignmentList.csv");
header("Pragma: no-cache");
header("Expires: 0");
$output = fopen("php://output", "w");

$query  = $_POST['query'];
$type   = $_POST['type'];  // '99' = summary, '999' = with invoice details, other = pen38 filtered

$table              = "fin_lcasgn_aprv";
$fieldname          = "fin_lcasgn_id";
$refcolmn           = "aprv_status";
$stage_nm           = "stage_no";
$getfield_id        = "aprver_id";
$group_id_nm        = "group_id";
$statuscol          = "aprv_status";
$main_table_nm      = 'fin_lcasgn';
$main_table_stat_nm = 'aprv_status';
$main_table_stg_nm  = 'current_stage';
$tblid              = 'id';
$getfield           = "remark";

$url    = "finance/LC_Processing/lc_pending/lc_Assignmnt_list_apvl.php?tab_t=pen38";
$menuid = getMenuById($con, $url);

$stme12     = mysqli_query($con, $query);
$total_rows = mysqli_num_rows($stme12);

// ─────────────────────────────────────────────
// Helper: resolve institution name
// ─────────────────────────────────────────────
function getInstituteName($con, $fetch) {
    $institutename = '';
    if ($fetch->fin_inst_type == 'NBFC/Others') {
        $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=" . $fetch->bank_nbfc_id . " AND `status`='1'");
        $gtnbfc = mysqli_fetch_object($nbfcqr);
        $institutename = $gtnbfc->nbfcname ?? '';
    } elseif ($fetch->fin_inst_type == 'Bank') {
        $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`=" . $fetch->bank_nbfc_id);
        $getbnkname = mysqli_fetch_object($bnknameqry);
        $institutename = $getbnkname->bankname ?? '';
    }
    return $institutename;
}

// ─────────────────────────────────────────────
// Helper: resolve account number
// ─────────────────────────────────────────────
function getAccountNo($con, $fetch) {
    if ($fetch->account_no != '') {
        return $fetch->account_no;
    }
    $bank_account = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE orgid='" . $fetch->orgid . "' AND id='" . $fetch->fin_bankacc_id . "' AND `status`='1' ORDER BY `accnm` ASC");
    $getbnk_acc   = mysqli_fetch_object($bank_account);
    return ($getbnk_acc->accntnum ?? '') . "(" . ($getbnk_acc->accnm ?? '') . ")";
}

// ─────────────────────────────────────────────
// Helper: plain-text status label
// ─────────────────────────────────────────────
function getStatusLabel($stat) {
    switch ((string)$stat) {
        case '1': return 'Approved';
        case '0': return 'Pending';
        case '2': return 'Pending';
        case '6': return 'Cancelled';
        case '4': return 'Hold';
        case '3': return 'Recheck';
        default:  return 'Unknown';
    }
}

// ─────────────────────────────────────────────
// Helper: get next approver text (plain)
// ─────────────────────────────────────────────
function getNextApprover($con, $menuid, $fetch, $table, $fieldname, $refcolmn, $stage_nm, $getfield_id, $group_id_nm, $group_id, $statuscol, $tblid, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm, $deptid) {
    $stat           = $fetch->aprv_status;
    $stage_no       = $fetch->current_stage;
    $refid          = $fetch->id;
    $empid          = $fetch->created_by;
    $project_id     = $fetch->pr_id;
    $subproj_id     = $fetch->spr_id;
    $orgn_id        = $fetch->orgid;
    $request_amount = $fetch->totalinvcamnt;

    if ($stat == 1 || $stat == 6 || $stat == 4 || $stat == 3) {
        $next = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
    } else {
        // stat == 0 or 2
        $next = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
    }
    return strip_tags($next);
}

// ─────────────────────────────────────────────
// Helper: shared row data (common to all types)
// ─────────────────────────────────────────────
function getCommonRowData($con, $fetch) {
    $institutename = getInstituteName($con, $fetch);
    $account_no    = getAccountNo($con, $fetch);
    $supplier_name = ucwords(strtolower($fetch->supplier_name));
    $rate          = number_format($fetch->totalinvcamnt, 2);
    $loan_limit    = ($fetch->do_exp >= date('Y-m-d')) ? 'Live Loan Limit' : 'Expired Loan Limit';
    $created_datefomat = getdateformat($con);
    $create_dt     = date($created_datefomat, strtotime($fetch->created_on));
    return [$institutename, $account_no, $supplier_name, $rate, $loan_limit, $create_dt];
}


// ═════════════════════════════════════════════
// TYPE 99 — Summary export (15 columns)
// ═════════════════════════════════════════════
if ($type == '99') {

    // HEADER: 15 columns
    fputcsv($output, [
        'Sl.', 'LC Name', 'Organisation', 'Loan Type', 'Bank/NBFC Name',
        'A/C No', 'Supplier', 'Sanction Name', 'Loan Limit Status',
        'Amount (Rs)', 'Created Date', 'Created By', 'Approval Status',
        'Approver Details', 'Stage Remark'
    ]);

    if ($total_rows > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($stme12)) {

            [$institutename, $account_no, $supplier_name, $rate, $loan_limit, $create_dt] = getCommonRowData($con, $fetch);

            $stat           = $fetch->aprv_status;
            $stage_no       = $fetch->current_stage;
            $refid          = $fetch->id;
            $empid          = $fetch->created_by;
            $deptid         = getdeptid($con, $empid);
            $project_id     = $fetch->pr_id;
            $subproj_id     = $fetch->spr_id;
            $orgn_id        = $fetch->orgid;
            $request_amount = $fetch->totalinvcamnt;

            $where    = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
            $group_id = getDbResult($con, $group_id_nm, $table, $where);

            $status_label   = getStatusLabel($stat);
            $next_approver  = getNextApprover($con, $menuid, $fetch, $table, $fieldname, $refcolmn, $stage_nm, $getfield_id, $group_id_nm, $group_id, $statuscol, $tblid, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm, $deptid);
            $stage_remark   = strip_tags(getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $refcolmn, $request_amount));

            // ROW: 15 columns (matches header)
            fputcsv($output, [
                $i,
                $fetch->lcnum,
                $fetch->organisation,
                $fetch->limits_type,
                $institutename,
                $account_no,
                $supplier_name,
                $fetch->sanc_id_name,
                $loan_limit,
                'Rs ' . $rate,
                $create_dt,
                $fetch->fullname,
                $status_label,
                $next_approver,   // FIX: was missing
                $stage_remark,    // FIX: was missing
            ]);
            $i++;
        }
    } else {
        fputcsv($output, ['No Data Available']);
    }

// ═════════════════════════════════════════════
// TYPE 999 — Summary + Invoice Details (19 columns)
// ═════════════════════════════════════════════
} elseif ($type == '999') {

    // HEADER: 19 columns
    fputcsv($output, [
        'Sl.', 'LC Name', 'Organisation', 'Loan Type', 'Bank/NBFC Name',
        'A/C No', 'Supplier', 'Sanction Name', 'Loan Limit Status',
        'Amount (Rs)', 'Created Date', 'Created By', 'Approval Status',
        'Invoice No / PO No', 'Invoice Amount', 'Invoice Date', 'Entered On',
        'Approver Details', 'Stage Remark'
    ]);

    if ($total_rows > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($stme12)) {

            [$institutename, $account_no, $supplier_name, $rate, $loan_limit, $create_dt] = getCommonRowData($con, $fetch);

            $stat           = $fetch->aprv_status;
            $stage_no       = $fetch->current_stage;
            $refid          = $fetch->id;
            $empid          = $fetch->created_by;
            $deptid         = getdeptid($con, $empid);
            $project_id     = $fetch->pr_id;
            $subproj_id     = $fetch->spr_id;
            $orgn_id        = $fetch->orgid;
            $request_amount = $fetch->totalinvcamnt;
            $lcnumid        = $fetch->lcnumid;

            $where    = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
            $group_id = getDbResult($con, $group_id_nm, $table, $where);

            $status_label  = getStatusLabel($stat);
            $next_approver = getNextApprover($con, $menuid, $fetch, $table, $fieldname, $refcolmn, $stage_nm, $getfield_id, $group_id_nm, $group_id, $statuscol, $tblid, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm, $deptid);
            $stage_remark  = strip_tags(getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $refcolmn, $request_amount));

            $invnumbers = [];
            $invamounts = [];
            $invdates   = [];
            $invcrdts   = [];

            $sqlquery = mysqli_query($con, "SELECT x.*, y.`lcnumid`, y.`created_on`, y.`created_by`, z.`fullname`
                FROM `fin_lcasgn_dtls` AS x
                LEFT JOIN `fin_lcasgn` AS y ON x.`lcasgnid` = y.`id`
                LEFT JOIN `mstr_emp` AS z ON y.`created_by` = z.`id`
                WHERE y.`lcnumid` = '$lcnumid' AND x.`lcasgnid` = '$refid'
                ORDER BY x.`id` DESC");

            if (mysqli_num_rows($sqlquery) > 0) {
                while ($data = mysqli_fetch_object($sqlquery)) {
                    $invoice = mysqli_query($con, "SELECT IPM.unique_id, IPM.po_no, Prj_dis.inv_no, Prj_dis.invc_dte
                        FROM `prj_dispatch_initial_po_material` AS IPM
                        LEFT JOIN `prj_dispatch` Prj_dis ON IPM.`unique_id` = Prj_dis.`unique_id`
                        WHERE IPM.unique_id = '" . $data->PO_uniq_id . "'
                          AND Prj_dis.id = '" . $data->prj_dispatch_id . "'");

                    $inv_no_po = [];
                    $inv_date  = '';
                    while ($res_invoice = mysqli_fetch_object($invoice)) {
                        $inv_no_po[] = $res_invoice->inv_no . ' - ' . $res_invoice->po_no;
                        $inv_date    = $res_invoice->invc_dte;
                    }

                    $invnumbers[] = implode(' | ', $inv_no_po);
                    $invdates[]   = $inv_date;
                    $invamounts[] = $data->invcamnt;
                    $invcrdts[]   = $data->created_on;
                }
            }

            // ROW: 19 columns (matches header)
            fputcsv($output, [
                $i,
                $fetch->lcnum,
                $fetch->organisation,
                $fetch->limits_type,
                $institutename,
                $account_no,
                $supplier_name,
                $fetch->sanc_id_name,
                $loan_limit,
                'Rs ' . $rate,
                $create_dt,
                $fetch->fullname,
                $status_label,
                implode(', ', $invnumbers),
                implode(', ', $invamounts),
                implode(', ', $invdates),
                implode(', ', $invcrdts),
                $next_approver,   // FIX: was missing
                $stage_remark,    // FIX: was missing
            ]);
            $i++;
        }
    } else {
        fputcsv($output, ['No Data Available']);
    }

// ═════════════════════════════════════════════
// DEFAULT (pen38) — Approver-filtered (15 columns)
// ═════════════════════════════════════════════
} else {

    // HEADER: 15 columns
    fputcsv($output, [
        'Sl.', 'LC Name', 'Organisation', 'Loan Type', 'Bank/NBFC Name',
        'A/C No', 'Supplier', 'Sanction Name', 'Loan Limit Status',
        'Amount (Rs)', 'Created Date', 'Created By', 'Approval Status',
        'Next Approver', 'Stage Remark'
    ]);

    if ($total_rows > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($stme12)) {

            $stat           = $fetch->aprv_status;
            $stage_no       = $fetch->current_stage;
            $refid          = $fetch->id;
            $empid          = $fetch->created_by;
            $deptid         = getdeptid($con, $empid);
            $project_id     = $fetch->pr_id;
            $subproj_id     = $fetch->spr_id;
            $orgn_id        = $fetch->orgid;
            $request_amount = $fetch->totalinvcamnt;

            $where       = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
            $hist_status = getDbResult($con, $refcolmn, $table, $where);
            $group_id    = getDbResult($con, $group_id_nm, $table, $where);

            $employeeid      = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);
            $approver_values = explode(',', $employeeid);

            // Only export rows where current session user is an approver
            if (!in_array($sessionid, $approver_values)) {
                continue;
            }

            [$institutename, $account_no, $supplier_name, $rate, $loan_limit, $create_dt] = getCommonRowData($con, $fetch);

            $status_label  = strip_tags(getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn));
            $next_approver = getNextApprover($con, $menuid, $fetch, $table, $fieldname, $refcolmn, $stage_nm, $getfield_id, $group_id_nm, $group_id, $statuscol, $tblid, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm, $deptid);
            $stage_remark  = strip_tags(getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $refcolmn, $request_amount));

            // ROW: 15 columns (matches header)
            fputcsv($output, [
                $i,
                $fetch->lcnum,
                $fetch->organisation,
                $fetch->limits_type,
                $institutename,
                $account_no,
                $supplier_name,
                $fetch->sanc_id_name,
                $loan_limit,
                'Rs ' . $rate,
                $create_dt,
                $fetch->fullname,
                $status_label,
                $next_approver,
                $stage_remark,
            ]);
            $i++;
        }

        if ($i == 1) {
            fputcsv($output, ['No Data Available']);
        }
    } else {
        fputcsv($output, ['No Data Available']);
    }
}

fclose($output);

