<?php
ob_start();

require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once "../../erp_reports/all_activity/function.php";

date_default_timezone_set("Asia/Calcutta");

$sessionid  = $_SESSION['ERP_SESS_ID'];
$ip_address = $_SERVER['REMOTE_ADDR'];

/* ==========================================================
   Which page requested the export?
   ========================================================== */
$page = $_GET['page'] ?? 'all';

/* ==========================================================
   Filters
   ========================================================== */
$subtyp_id    = $_GET['subtyp_id']    ?? '';
$benificry_id = $_GET['benificry_id'] ?? $_GET['beneficiary_nm'] ?? '';
$account_no   = $_GET['account_no']   ?? '';
$accunt_type  = $_GET['accunt_type']  ?? '';
$bnk_nm       = $_GET['bnk_nm']       ?? $_GET['banknm'] ?? '';
$branch_nm    = $_GET['branch_nm']    ?? '';
$created_by   = $_GET['created_by']   ?? '';
$status       = $_GET['status']       ?? '';
$altbsurch    = $_GET['altbsurch']    ?? '';
$fdate        = $_GET['from_date']    ?? '';
$todate       = $_GET['to_date']      ?? '';
$tabid        = $_GET['id']           ?? '10';

/* Delay trail: ONLY for page=all + delay=1. Never pending, never my. */
$with_delay = ($page === 'all')
    && isset($_GET['delay'])
    && $_GET['delay'] == '1';

/* ==========================================================
   Common metadata
   ========================================================== */
$maintable      = "fin_beneficiary_accuntdtls";
$histrytable    = "fin_beneficiary_accunt_apvl";
$history_fornid = "benficary_acunt_id";
$histry_apvlid  = "aprvl_id";
$histry_act_status = "act_status";
$histry_remrk   = "remarks";
$history_status = "act_status";
$stagenocol     = "aprvl_stage";
$group_id_nm    = "group_id";

/* ==========================================================
   Build WHERE clause
   ========================================================== */
$where_con = "";

if ($page === 'my') {
    $where_con .= " AND x.created_by = '$sessionid'";
}

if ($page === 'pending') {
    /* Pending page: ptype from URL (pending / hold / recheck) */
    $ptype = $_GET['ptype'] ?? 'pending';
    if ($ptype === 'hold') {
        $where_con .= " AND x.apvl_status = '4'";
    } else if ($ptype === 'recheck') {
        $where_con .= " AND x.apvl_status = '3' AND x.created_by = '$sessionid'";
    } else {
        $where_con .= " AND x.apvl_status IN ('0','2')";
    }
} else if ($page === 'all' || $page === 'my') {
    if ($tabid == '1') $where_con .= " AND x.apvl_status = '1'";
    else if ($tabid == '0') $where_con .= " AND x.apvl_status IN ('0','2')";
    else if ($tabid == '4') $where_con .= " AND x.apvl_status = '4'";
    else if ($tabid == '5') $where_con .= " AND x.apvl_status = '5'";
    else if ($tabid == '6') $where_con .= " AND x.apvl_status = '6'";
    else if ($tabid == '3') $where_con .= " AND x.apvl_status = '3' AND x.created_by = '$sessionid'";
    /* tabid == '10' → All → no status filter */
}

/* ---- Detect DD-MM-YYYY date in the master search ---- */
$isDateSearch = (bool)preg_match('/^\d{2}-\d{2}-\d{4}$/', $altbsurch);

/* ---- Date range: skipped when the master search is a date ---- */
if (!$isDateSearch) {
    if ($fdate != '' && $todate != '') {
        $d1 = mysqli_real_escape_string($con, $fdate);
        $d2 = mysqli_real_escape_string($con, $todate);
        $where_con .= " AND CAST(x.creation_on AS DATE) >= '$d1' AND CAST(x.creation_on AS DATE) <= '$d2'";
    } else if ($fdate != '') {
        $d1 = mysqli_real_escape_string($con, $fdate);
        $where_con .= " AND CAST(x.creation_on AS DATE) >= '$d1'";
    } else if ($todate != '') {
        $d2 = mysqli_real_escape_string($con, $todate);
        $where_con .= " AND CAST(x.creation_on AS DATE) <= '$d2'";
    }
}

/* ---- Simple dropdown filters ---- */
if ($subtyp_id    != '') $where_con .= " AND x.subtype = '"        . mysqli_real_escape_string($con, $subtyp_id)    . "'";
if ($benificry_id != '') $where_con .= " AND x.beneficiary_nm = '" . mysqli_real_escape_string($con, $benificry_id) . "'";
if ($account_no   != '') $where_con .= " AND x.account_no = '"     . mysqli_real_escape_string($con, $account_no)   . "'";
if ($accunt_type  != '') $where_con .= " AND x.accunt_type = '"    . mysqli_real_escape_string($con, $accunt_type)  . "'";
if ($bnk_nm       != '') $where_con .= " AND x.banknm = '"         . mysqli_real_escape_string($con, $bnk_nm)       . "'";
if ($branch_nm    != '') $where_con .= " AND x.branchnam = '"      . mysqli_real_escape_string($con, $branch_nm)    . "'";
if ($created_by   != '') $where_con .= " AND x.created_by = '"     . mysqli_real_escape_string($con, $created_by)   . "'";
if ($status       != '') $where_con .= " AND x.apvl_status = '"    . mysqli_real_escape_string($con, $status)       . "'";

/* ---- Master search (mirror load_data() exactly) ---- */
if ($altbsurch != '') {
    $s  = mysqli_real_escape_string($con, $altbsurch);
    $sl = strtolower($altbsurch);

    /* Beneficiary-name OR-chain — one EXISTS per linked table */
    $ors = [];
    $mq  = mysqli_query($con, "SELECT DISTINCT lnkwith, col_nm
                               FROM fin_grouping_subtype
                               WHERE lnkwith <> '' AND col_nm <> ''");
    if ($mq) {
        while ($p = mysqli_fetch_object($mq)) {
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $p->lnkwith)) continue;
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $p->col_nm))  continue;
            $ors[] = "EXISTS (SELECT 1 FROM `{$p->lnkwith}` b
                              WHERE b.id = x.beneficiary_nm
                                AND b.`{$p->col_nm}` LIKE '%$s%')";
        }
    }
    $beneOr = implode(' OR ', $ors);

    $dateExpr = $isDateSearch
        ? "DATE_FORMAT(x.creation_on, '%d-%m-%Y') = '$s'"
        : '';

    $where_con .= " AND (" .
        "x.account_no LIKE '%$s%' " .
        "OR x.banknm LIKE '%$s%' " .
        "OR z.fullname LIKE '%$s%' " .
        "OR y.subtypenm LIKE '%$s%' " .
        "OR x.benecode LIKE '%$s%' " .
        "OR x.from_where LIKE '%$s%' " .
        "OR x.api_message LIKE '%$s%' " .
        "OR x.import_id LIKE '%$s%' " .
        "OR x.bulk_beneficiary_nm_un LIKE '%$s%' " .
        "OR x.domtic_ifsc LIKE '%$s%' " .
        "OR x.swift_code LIKE '%$s%' " .
        ($beneOr   ? "OR ($beneOr) " : '') .
        ($dateExpr ? "OR $dateExpr " : '') .
        "OR EXISTS (SELECT 1
                    FROM hr_employee_service_register esr
                    JOIN mstr_emp me
                      ON (me.id = esr.emp_name AND esr.ref_id = 0)
                      OR (me.mstr_ref_id = esr.ref_id AND esr.ref_id <> 0)
                    WHERE me.id = x.beneficiary_nm
                      AND esr.employee_id LIKE '%$s%') " .
        ")";

    /* Pseudo employee-code prefixes */
    if (strpos($sl, 'erpsup_') === 0) {
        $id = substr($sl, 7);
        if (ctype_digit($id)) $where_con .= " AND x.beneficiary_nm = '$id' AND y.lnkwith = 'prj_supplier'";
    } else if (strpos($sl, 'erpven_') === 0) {
        $id = substr($sl, 7);
        if (ctype_digit($id)) $where_con .= " AND x.beneficiary_nm = '$id' AND y.lnkwith = 'prj_vendor'";
    } else if (strpos($sl, 'erptra_') === 0) {
        $id = substr($sl, 7);
        if (ctype_digit($id)) $where_con .= " AND x.beneficiary_nm = '$id' AND y.lnkwith = 'prj_transport'";
    } else if (strpos($sl, 'erpcus_') === 0) {
        $id = substr($sl, 7);
        if (ctype_digit($id)) $where_con .= " AND x.beneficiary_nm = '$id' AND y.lnkwith = 'fin_customers'";
    } else if (strpos($sl, 'erpoth_') === 0) {
        $id = substr($sl, 7);
        if (ctype_digit($id)) $where_con .= " AND x.beneficiary_nm = '$id' AND y.lnkwith = 'prj_creditor'";
    }
}

/* ==========================================================
   Filename
   ========================================================== */
if ($page === 'pending') {
    $filename = "Pending_Beneficiary_Account_List_" . date("Y-m-d") . ".csv";
} else if ($page === 'my') {
    $filename = "My_Beneficiary_Account_List_" . date("Y-m-d") . ".csv";
} else {
    $filename = "Beneficiary_Account_List_" . date("Y-m-d") . ".csv";
}

/* ==========================================================
   Send download headers BEFORE any output
   ========================================================== */
header("Content-Description: File Transfer");
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=\"" . $filename . "\"");
header("Content-Transfer-Encoding: binary");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Pragma: public");

/* Clean any stray output from included files */
ob_clean();

/* Open PHP output stream directly — no temp file needed */
$file = fopen('php://output', 'w');

/* ==========================================================
   Column headers
   ========================================================== */
$column_header = [
    "Sl.No.",
    "Beneficiary Name",
    "Employee Code",
    "SubType",
    "Account Type",
    "Account Number",
    "Bank Name",
    "IFSC/SWIFT Code",
    "Branch Name",
    "Benecode",
    "From Where",
    "Api Status",
    "Bulk Import",
    "Unique ID",
    "Import ID",
    "Status",
    "Pending With",
];

/* ---- Delay trail columns (only when $with_delay = true) ---- */
$maxApprover = 0;
if ($with_delay) {
    $maxApprover = getmaxapprover(
        $con,
        $histrytable,
        $histry_apvlid,
        $history_fornid,
        $histry_act_status,
        $stagenocol
    );
    $column_header = array_merge($column_header, getApprovalCsvHeaders($maxApprover));
}

fputcsv($file, $column_header);

/* ==========================================================
   Fetch + write
   ========================================================== */
$sql = "
    SELECT x.id, x.subtype, x.beneficiary_nm, x.accunt_type, x.account_no,
           x.banknm, x.branchnam, x.domtic_ifsc, x.swift_code, x.apvl_status,
           x.stage_no, x.created_by, x.creation_on, x.benecode, x.from_where,
           x.api_message, x.import_type, x.bulk_beneficiary_nm_un, x.import_id,
           x.org_id, x.prj_id, x.subprj_id,
           y.subtypenm, y.lnkwith, z.fullname
    FROM `$maintable` x
    LEFT JOIN `fin_grouping_subtype` y ON x.subtype = y.id
    LEFT JOIN `mstr_emp` z ON x.created_by = z.id
    WHERE x.entry_stats = '1' $where_con
    ORDER BY x.id DESC
";
$result = mysqli_query($con, $sql);
if (!$result) {
    fputcsv($file, ['Error: ' . mysqli_error($con)]);
    fclose($file);
    ob_end_flush();
    exit();
}

$i = 1;
if (mysqli_num_rows($result) > 0) {
    while ($ftch = mysqli_fetch_object($result)) {

        /* Beneficiary name */
        $sq = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='" . $ftch->subtype . "'");
        $rs = mysqli_fetch_object($sq);
        $lnkwith = $rs->lnkwith ?? '';
        $col_nm  = $rs->col_nm  ?? '';
        if ($lnkwith == 'Indivisual') {
            $col_nm = 'trnscto';
            $lnkwith = 'fin_payment_entry';
        }

        $benificiary_name = 'Not Available';
        if ($lnkwith && $col_nm) {
            $gt = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='" . $ftch->beneficiary_nm . "'");
            if ($gt && $ft = mysqli_fetch_object($gt)) {
                $benificiary_name = $ft->$col_nm ?? 'Not Available';
            }
        }

        /* Employee code */
        if ($lnkwith == 'mstr_emp') {
            $empQ = mysqli_query($con, "SELECT x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id WHERE x.ref_id = 0 AND y.id = '" . $ftch->beneficiary_nm . "' UNION SELECT x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id WHERE x.ref_id <> 0 AND y.id = '" . $ftch->beneficiary_nm . "'");
            $employee_code = ($empQ && $emp = mysqli_fetch_object($empQ)) && !empty($emp->employee_id) ? $emp->employee_id : 'NA';
        } else if ($lnkwith == 'prj_supplier')  $employee_code = 'ErpSup_' . $ftch->beneficiary_nm;
        else if ($lnkwith == 'prj_vendor')      $employee_code = 'ErpVen_' . $ftch->beneficiary_nm;
        else if ($lnkwith == 'prj_transport')   $employee_code = 'ErpTra_' . $ftch->beneficiary_nm;
        else if ($lnkwith == 'fin_customers')   $employee_code = 'ERPCUS_' . $ftch->beneficiary_nm;
        else if ($lnkwith == 'prj_creditor')    $employee_code = 'ErpOth_' . $ftch->beneficiary_nm;
        else                                    $employee_code = 'Not Available';

        /* IFSC / Swift */
        $code = '';
        if ($ftch->accunt_type == 'Domestic')      $code = $ftch->domtic_ifsc;
        if ($ftch->accunt_type == 'International') $code = $ftch->swift_code;

        /* From Where */
        $fw = $ftch->from_where;
        if ($fw == '1') $from_where_data = 'Operator';
        else if ($fw == '2') $from_where_data = 'Supplier';
        else if ($fw == '4') $from_where_data = 'Vendor';
        else if ($fw == '5') $from_where_data = 'Transporter';
        else if ($fw == '6') $from_where_data = 'Hr';
        else if ($fw == '7') $from_where_data = 'Customer';
        else if ($fw == '8') $from_where_data = 'Others';
        else                $from_where_data = 'Direct Request';

        /* Bulk Import */
        $import_type = ($ftch->import_type == '1') ? 'Yes' : 'No';
        $import_un   = $ftch->bulk_beneficiary_nm_un ?: 'Not Available';

        /* Status */
        if ($ftch->apvl_status == '0') {
            $stat = 'Request Raised';
        } else {
            $stat = getstatus($con, $histrytable, $history_fornid, $ftch->id, $histry_remrk, $histry_act_status);
        }

        /* Pending With */
        $emp_id   = $ftch->created_by;
        $deptid   = getdeptid($con, $emp_id);
        $refid    = $ftch->id;
        $stage_no = $ftch->stage_no;
        $stat_v   = $ftch->apvl_status;

        $where_g = "$history_fornid = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id_val = getDbResult($con, $group_id_nm, $histrytable, $where_g);
        if (empty($group_id_val) || !is_numeric($group_id_val)) $group_id_val = 1;

        if ($stat_v == 0 || $stat_v == 2) {
            $data = payliststatuswith(
                $con,
                getMenuById($con, "master_fin/beneficiary_new/pending_beneficiary_accountlist.php"),
                $stage_no,
                $stat_v,
                $ftch->prj_id ?? '',
                $ftch->subprj_id ?? '',
                $deptid,
                '',
                $emp_id,
                $histrytable,
                $history_fornid,
                $histry_apvlid,
                $histry_act_status,
                'id',
                $refid,
                $stagenocol,
                $ftch->org_id ?? '',
                $group_id_nm,
                $group_id_val,
                $maintable,              // main_table_nm
                'apvl_status',           // main_table_stat_nm
                'stage_no'               // main_table_stg_nm
            );
        } else {
            $data = statuswithother($con, $histrytable, $history_fornid, $refid, $stat_v, $histry_apvlid);
        }

        /* Base row */
        $row = [
            $i,
            $benificiary_name,
            $employee_code,
            $ftch->subtypenm,
            $ftch->accunt_type,
            $ftch->account_no,
            $ftch->banknm,
            $code,
            $ftch->branchnam,
            $ftch->benecode ?: 'Not Available',
            $from_where_data,
            $ftch->api_message ?: 'Not Available',
            $import_type,
            $import_un,
            $ftch->import_id ?: '',
            $stat,
            strip_tags($data),
        ];

        /* Delay columns — only when $with_delay */
        if ($with_delay) {
            $approver_array = getApprover_delay(
                $con,
                $histrytable,
                $history_fornid,
                $history_status,
                $stagenocol,
                $histry_apvlid,
                'created_at',
                $refid
            );
            $approvalData = getApprovalCsvData($approver_array, $maxApprover);
            $row = array_merge($row, $approvalData);
        }

        fputcsv($file, $row);
        $i++;
    }
} else {
    fputcsv($file, ['No Record Found']);
}

fclose($file);
ob_end_flush();
exit();
