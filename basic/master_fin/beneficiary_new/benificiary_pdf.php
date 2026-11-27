<?php
ob_start();
session_start();

require_once("../../config.php");
require_once("../../mpdf/mpdf/vendor/autoload.php");
include_once('../../approvalmatrixfunction.php');
include_once "../../erp_reports/all_activity/function.php";

date_default_timezone_set("Asia/Calcutta");

$sessionid  = $_SESSION['ERP_SESS_ID'];
$ip_address = $_SERVER['REMOTE_ADDR'];

/* ==========================================================
   Which page requested this PDF?
     all / pending / my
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

/* ==========================================================
   Common metadata
   ========================================================== */
$maintable         = "fin_beneficiary_accuntdtls";
$histrytable       = "fin_beneficiary_accunt_apvl";
$history_fornid    = "benficary_acunt_id";
$histry_apvlid     = "aprvl_id";
$histry_act_status = "act_status";
$histry_remrk      = "remarks";
$group_id_nm       = "group_id";

/* ==========================================================
   WHERE clause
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
    if     ($tabid == '1') $where_con .= " AND x.apvl_status = '1'";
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
        $where_con .= " AND CAST(x.creation_on AS DATE) >= '" . mysqli_real_escape_string($con, $fdate) . "'"
                    . " AND CAST(x.creation_on AS DATE) <= '" . mysqli_real_escape_string($con, $todate) . "'";
    } else if ($fdate != '') {
        $where_con .= " AND CAST(x.creation_on AS DATE) >= '" . mysqli_real_escape_string($con, $fdate) . "'";
    } else if ($todate != '') {
        $where_con .= " AND CAST(x.creation_on AS DATE) <= '" . mysqli_real_escape_string($con, $todate) . "'";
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
   Title / filename per page
   ========================================================== */
if ($page === 'pending') {
    $pdf_title = "Pending Beneficiary Account List";
    $pdf_file  = "Pending_Beneficiary_Account_List";
} else if ($page === 'my') {
    $pdf_title = "My Beneficiary Account List";
    $pdf_file  = "My_Beneficiary_Account_List";
} else {
    $pdf_title = "Beneficiary Account List";
    $pdf_file  = "Beneficiary_Account_List";
}

/* ==========================================================
   mPDF  (same config style as bank-upload PDF)
   ========================================================== */
$mpdf = new \Mpdf\Mpdf([
    'mode'              => 'c',
    'format'            => 'A4-L',
    'default_font_size' => 9,
    'default_font'      => 'Calibri',
    'margin_left'       => 10,
    'margin_right'      => 10,
    'margin_top'        => 12,
    'margin_bottom'     => 12,
    'margin_header'     => 6,
    'margin_footer'     => 6,
    'orientation'       => 'L',
]);
$mpdf->setFooter('{PAGENO}');
?>

<!-- ---------- HTML template (captured by outer ob_start) ---------- -->
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <h2 align="center"><?= $pdf_title ?></h2>

            <table border="1" style="border-collapse: collapse; font-family: Arial; width: 100%;">
                <thead>
                    <tr>
                        <th width="4%">Sl No.</th>
                        <th>Beneficiary Name</th>
                        <th>SubType</th>
                        <th>Account Type</th>
                        <th>Account Number</th>
                        <th>Bank Name</th>
                        <th>IFSC/SWIFT Code</th>
                        <th>Branch Name</th>
                        <th>From</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $j = 0;
                    $sql = "
                        SELECT x.id, x.subtype, x.beneficiary_nm, x.accunt_type, x.account_no,
                               x.banknm, x.branchnam, x.domtic_ifsc, x.swift_code,
                               x.apvl_status, x.from_where,
                               y.subtypenm, z.fullname
                        FROM `fin_beneficiary_accuntdtls` x
                        LEFT JOIN `fin_grouping_subtype` y ON x.subtype = y.id
                        LEFT JOIN `mstr_emp` z ON x.created_by = z.id
                        WHERE x.entry_stats = '1' $where_con
                        ORDER BY x.id DESC
                    ";
                    $result = mysqli_query($con, $sql);

                    if (!$result) {
                        echo '<tr><td colspan="10" align="center">Query failed: '
                            . htmlspecialchars(mysqli_error($con)) . '</td></tr>';
                    } else if (mysqli_num_rows($result) > 0) {
                        while ($ftch_dtls = mysqli_fetch_object($result)) {
                            $j++;

                            $id               = $ftch_dtls->id;
                            $subtype          = $ftch_dtls->subtype;
                            $beneficiary_nmid = $ftch_dtls->beneficiary_nm;
                            $subtype_name     = $ftch_dtls->subtypenm;
                            $account_type     = $ftch_dtls->accunt_type;
                            $account_no       = $ftch_dtls->account_no;
                            $banknm           = $ftch_dtls->banknm;
                            $branchnam        = $ftch_dtls->branchnam;
                            $apvl_status      = $ftch_dtls->apvl_status;

                            /* Beneficiary name via polymorphic lnkwith */
                            $sq = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
                            $rs = mysqli_fetch_object($sq);
                            $lnkwith = $rs->lnkwith ?? '';
                            $col_nm  = $rs->col_nm  ?? '';
                            if ($lnkwith == 'Indivisual') { $col_nm = 'trnscto'; $lnkwith = 'fin_payment_entry'; }

                            $benificiary_name = 'Not Available';
                            if ($lnkwith && $col_nm) {
                                $gt = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
                                if ($gt && $ft = mysqli_fetch_object($gt)) {
                                    $benificiary_name = $ft->$col_nm ?? 'Not Available';
                                }
                            }

                            /* IFSC / SWIFT — initialize to avoid undefined */
                            $code = '';
                            if ($ftch_dtls->accunt_type == 'Domestic')      $code = $ftch_dtls->domtic_ifsc;
                            if ($ftch_dtls->accunt_type == 'International') $code = $ftch_dtls->swift_code;

                            /* Status */
                            if ($apvl_status == '0') {
                                $stat  = 'Request Raised';
                                $color = '#c47f00';
                            } else {
                                $stat  = getstatus($con, $histrytable, $history_fornid, $id, $histry_remrk, $histry_act_status);
                                $color = '#084298';
                                if ($apvl_status == 1) $color = '#0f5132';
                                if ($apvl_status == 6) $color = '#b02a37';
                            }

                            /* From where */
                            $fw = $ftch_dtls->from_where;
                            if     ($fw == '1') $from_where_data = 'Operator';
                            else if ($fw == '2') $from_where_data = 'Supplier';
                            else if ($fw == '4') $from_where_data = 'Vendor';
                            else if ($fw == '5') $from_where_data = 'Transporter';
                            else if ($fw == '6') $from_where_data = 'Hr';
                            else if ($fw == '7') $from_where_data = 'Customer';
                            else if ($fw == '8') $from_where_data = 'Others';
                            else                $from_where_data = 'Direct Request';
                    ?>
                            <tr>
                                <td align="center"><?= $j ?></td>
                                <td><?= htmlspecialchars($benificiary_name) ?></td>
                                <td><?= htmlspecialchars($subtype_name) ?></td>
                                <td><?= htmlspecialchars($account_type) ?></td>
                                <td><?= htmlspecialchars($account_no) ?></td>
                                <td><?= htmlspecialchars($banknm) ?></td>
                                <td><?= htmlspecialchars($code) ?></td>
                                <td><?= htmlspecialchars($branchnam) ?></td>
                                <td><?= htmlspecialchars($from_where_data) ?></td>
                                <td style="color:<?= $color ?>;"><b><?= htmlspecialchars($stat) ?></b></td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="10" align="center">No Record Found</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
/* ==========================================================
   Capture HTML and render — same flow as bank-upload PDF
   ========================================================== */
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');

$stylesheet = '<style>
    body { font-family: Arial; }
    table {
        border-collapse: collapse !important;
        width: 100%;
        font-family: Arial;
        border: 1px solid #464646;
    }
    th, td {
        border: 1px solid #424242 !important;
        padding: 5px;
        font-size: 10px;
    }
    thead th {
        background-color: #bce8f1 !important;
        color: #000 !important;
        font-weight: bold;
        text-align: center;
    }
    h2 { font-size: 14px; }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);
$mpdf->Output($pdf_file . "_" . date("Y-m-d") . ".pdf", 'D');
exit;