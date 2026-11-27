<?php
require_once('../../../auth.php');
require_once('../../../config.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// Increase memory and execution time for large Excel exports
ini_set('memory_limit', '512M');
ini_set('max_execution_time', 300);

include('../../../approvalmatrixfunction.php');
include('other_function.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$filename  = 'DD_Payment_Request_All.xls';

$columns = [
    'Sl.No.',
    'Organization',
    'Request No',
    'Request Date',
    'Request For',
    'Project',
    'Sub Project',
    'Head',
    'Payment Credit To',
    'Payable Branch',
    'Account No',
    'Bank Name',
    'Bank IFSC Code',
    'CIF No/CRN No',
    'Project Value',
    'Credit Limit',
    'Dr/Cr Balance',
    'In Process Amount',
    'Balance Amount',
    'Request Amount',
    'Amount In Words',
    'Request By',
    'Payment Type',
    'Remark',
    'Attachments',
    'Status',
    'Status Details',
    'Stage Remark'
];

$page_type = $_POST['page_type'] ?? 'all';

// Build query to fetch ALL data based on page_type
$query = "SELECT x.*,
                 x.`payreq_by_id` AS created_by,
                 x.`payreq_dt`    AS created_at,
                 x.`payreq_status` AS aprvl_status,
                 o.`organisation`  AS organ_name,
                 a.`fullname`,
                 IF(x.`emergency_pay`='1','Urgent','Normal') AS payment_type,
                 p.pname  AS prjname,
                 sp.spname AS sbprname,
                 dd.beneficiary_name AS cre_to,
                 dd.project          AS dd_project,
                 dd.sub_project      AS dd_subproject,
                 dd.dd_head          AS cre_by,
                 dd.unique_id        AS unique_id,
                 dd.dd_accntno       AS dd_accntno,
                 dd.dd_banknm        AS dd_banknm,
                 dd.dd_bnkifsc       AS dd_bnkifsc,
                 dd.dd_ciforcrno     AS dd_ciforcrno,
                 dd.payable_branch   AS payable_branch,
                 dd.prj_value_amnt   AS prj_value_amnt,
                 dd.prj_credit_lmt_amnt AS prj_credit_lmt_amnt,
                 dd.prj_drCr_blnc_amnt AS prj_drCr_blnc_amnt,
                 dd.prj_inprcs_amnt  AS prj_inprcs_amnt,
                 dd.prj_blnc_amnt    AS prj_blnc_amnt,
                 dd.amount           AS amount,
                 dd.remark           AS remark,
                 dd.attachment       AS attachment
          FROM fin_dd_pay_request x
          LEFT JOIN mstr_emp a         ON x.`payreq_by_id` = a.`id`
          LEFT JOIN prj_organisation o ON x.`organisation_id` = o.`id`
          LEFT JOIN prj_project p      ON x.`project_id` = p.`id`
          LEFT JOIN prj_subproject sp  ON x.`sub_prj` = sp.`id`
          LEFT JOIN fin_payment_request_dd dd
                 ON (x.`id` = dd.`payreq_id` OR x.`pay_request_id` = dd.`payreq_id`)
          WHERE x.`request_for` = 'dd'";

if ($page_type === 'approve')  $query .= " AND x.`payreq_status` = '1'";
elseif ($page_type === 'pending') $query .= " AND (x.`payreq_status` = '0' OR x.`payreq_status` = '2')";
elseif ($page_type === 'hold')    $query .= " AND x.`payreq_status` = '4'";
elseif ($page_type === 'reject')  $query .= " AND x.`payreq_status` = '6'";
elseif ($page_type === 'recheck') $query .= " AND x.`payreq_status` = '3'";

$query .= " ORDER BY x.`id` DESC";

//  approval-matrix config  MUST match ajax_all_payment_request_dd.php exactly 
$menu_url           = 'finance/payment/ddPayment/pending_payment_request_dd.php';
$menuid             = getMenuById($con, $menu_url);
$table              = 'fin_dd_payreq_aprvl_msg';
$fieldname          = 'payreqid';
$refcolmn           = 'payreq_status';
$stage_nm           = 'reqaprvstg';
$getfield           = 'stage_remark';
$getfield_id        = 'stat_msg_by';
$group_id_nm        = 'group_id';
$stagenocol         = 'reqaprvstg';
$statuscol          = 'payreq_status';
$tblid              = 'id';
$main_table_nm      = 'fin_dd_pay_request';
$main_table_stat_nm = 'payreq_status';
$main_table_stg_nm  = 'current_aprvl_stage';

$res        = mysqli_query($con, $query);
$datefomat  = getdateformat($con);

header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename=' . $filename);
header('Pragma: no-cache');
header('Expires: 0');

echo '<table border="1"><tr>';
foreach ($columns as $c) {
    echo '<th style="background:#bce8f1;font-weight:bold;">'
        . htmlspecialchars($c, ENT_QUOTES, 'UTF-8') . '</th>';
}
echo '</tr>';

$i = 1;
if ($res && mysqli_num_rows($res) > 0) {
    while ($r = mysqli_fetch_object($res)) {

        // ── basic fields (already JOINed in query) ──
        $organ_name   = $r->organ_name    ?? 'Not Available';
        $fullname     = $r->fullname      ?? 'Not Available';
        $prjname      = $r->prjname       ?? 'Not Available';
        $sbprname     = $r->sbprname      ?? 'Not Available';
        $payment_type = $r->payment_type  ?? 'Normal';

        // ── request date ──
        $reqdt = (!empty($r->payreq_dt) && $r->payreq_dt !== '0000-00-00 00:00:00')
            ? date($datefomat, strtotime($r->payreq_dt))
            : 'Not Available';

        // ── amount / currency ──
        $currency = 'Rs';
        if (!empty($r->currency)) {
            $map      = ['USD' => '$', 'EURO' => '€', 'GBP' => '£', 'CNY' => '¥'];
            $currency = $map[$r->currency] ?? $r->currency;
        }
        $amount = $currency . ' ' . ($r->payreq_amt ?? '0');

        // ── DD Head label (cre_by already aliased from JOIN) ──
        $cre_by  = $r->cre_by ?? '';
        $dd_head = !empty($cre_by)
            ? getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $cre_by)
            : 'Not Available';

        // ── Payment To: resolve ID → name via fin_grouping_subtype lnkwith/col_nm using getpartynmFromotherhead ──
        $cre_to = $r->cre_to ?? '';
        if (!empty($cre_to) && !empty($cre_by)) {
            $pay_to = getpartynmFromotherhead($con, $cre_by, $cre_to);
        } else {
            $pay_to = 'Not Available';
        }

        // ── approval variables ──
        $stat           = $r->payreq_status       ?? '0';
        $stage_no       = $r->current_aprvl_stage ?? 0;
        $refid          = $r->pay_request_id;
        $empid          = $r->payreq_by_id;
        $deptid         = getdeptid($con, $empid);
        $project_id     = $r->project_id           ?? '';
        $subproj_id     = $r->sub_prj              ?? '';
        $orgn_id        = $r->organisation_id      ?? '';
        $request_amount = $r->payreq_amt           ?? 0;

        $where    = "$fieldname = '" . mysqli_real_escape_string($con, $refid) . "' ORDER BY `$tblid` DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);

        // ── status label ──
        $status_map = [
            '1' => 'Approved',
            '6' => 'Rejected',
            '3' => 'Recheck',
            '4' => 'Hold',
            '0' => 'Pending',
            '2' => 'Pending'
        ];
        $status_label = $status_map[(string)$stat] ?? 'Pending';

        // ── status details (pending with approver / others) ──
        if ($stat == '0' || $stat == '2' || $stat == 0 || $stat == 2) {
            $status_details = payliststatuswith(
                $con,
                $menuid,
                $stage_no,
                $stat,
                $project_id,
                $subproj_id,
                $deptid,
                $request_amount,
                $empid,
                $table,
                $fieldname,
                $getfield_id,
                $statuscol,
                $tblid,
                $refid,
                $stage_nm,
                $orgn_id,
                $group_id_nm,
                $group_id,
                $main_table_nm,
                $main_table_stat_nm,
                $main_table_stg_nm
            );
        } else {
            $status_details = statuswithother(
                $con,
                $table,
                $fieldname,
                $refid,
                $stat,
                $getfield_id,
                $refcolmn
            );
        }

        // ── stage remark ──
        $stage_remark = getapprovalremark(
            $con,
            $menuid,
            $table,
            $refid,
            (int)$stage_no,
            $fieldname,
            $stagenocol,
            $statuscol,
            $request_amount
        );

        // ── amount in words ──
        $amount_val = preg_replace("/[^0-9.]/", "", $r->amount);
        $amount_words = convertToIndianCurrency((float)$amount_val);

        // ── attachments ──
        $attachments = $r->attachment ?? '';
        if (!empty($attachments)) {
            $attach_array = explode(',', $attachments);
            $attach_array = array_filter(array_map('trim', $attach_array));
            $attachments_list = implode(', ', array_map('basename', $attach_array));
        } else {
            $attachments_list = 'No Attachment';
        }

        // ── build row ──
        $cells = [
            $i,
            $organ_name,
            $r->pr_num ?? '',
            $reqdt,
            $r->request_for ?? 'dd',
            $prjname,
            $sbprname,
            $dd_head,
            $pay_to,
            $r->payable_branch ?? 'Not Available',
            $r->dd_accntno ?? 'Not Available',
            $r->dd_banknm ?? 'Not Available',
            $r->dd_bnkifsc ?? 'Not Available',
            $r->dd_ciforcrno ?? 'Not Available',
            $r->prj_value_amnt ?? '0',
            $r->prj_credit_lmt_amnt ?? '0',
            $r->prj_drCr_blnc_amnt ?? '0',
            $r->prj_inprcs_amnt ?? '0',
            $r->prj_blnc_amnt ?? '0',
            $amount,
            $amount_words,
            $fullname,
            $payment_type,
            $r->remark ?? '',
            $attachments_list,
            $status_label,
            strip_tags($status_details ?? ''),
            strip_tags($stage_remark ?? '')
        ];

        echo '<tr>';
        foreach ($cells as $cell) {
            echo '<td>' . htmlspecialchars((string)$cell, ENT_QUOTES, 'UTF-8') . '</td>';
        }
        echo '</tr>';
        $i++;
    }
}

if ($i === 1) {
    echo '<tr><td colspan="' . count($columns) . '">No Records Found</td></tr>';
}

echo '</table>';
exit();
