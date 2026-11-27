<?php
// ─────────────────────────────────────────────
// FIX: Buffer any output from auth/config so
// download headers can be sent cleanly
// ─────────────────────────────────────────────
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
ob_end_clean();

$sessionid = $_SESSION['ERP_SESS_ID'];

if (session_id() == "") {
    session_start();
}

// ─────────────────────────────────────────────
// FIX: Send headers BEFORE any output
// application/octet-stream forces download in
// all browsers — text/csv can render in browser
// ─────────────────────────────────────────────
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=LCEntryList.csv");
header("Pragma: no-cache");
header("Expires: 0");

$output = fopen("php://output", "w");

$query = $_POST['query'] ?? '';
$type  = $_POST['type']  ?? '';

// ─────────────────────────────────────────────
// Helper: resolve plain-text status label
// FIX: chained if-blocks replaced with switch
// so only one case is evaluated per row
// ─────────────────────────────────────────────
function getLCStatusLabel($aprv_status, $rec_status) {
    switch ((string)$aprv_status) {
        case '0': $status = 'Raised';              break;
        case '1': $status = '1st Stage Approved';  break;
        case '2': $status = '2nd Stage Approved';  break;
        case '3': $status = '1st Stage Recheck';   break;
        case '4': $status = '2nd Stage Recheck';   break;
        case '5': $status = '1st Stage Rejected';  break;
        case '6': $status = '2nd Stage Rejected';  break;
        case '7': $status = 'Raise to Cancel LC';  break;
        case '8': $status = '2nd Stage Cancelled'; break;
        default:  $status = 'Unknown';             break;
    }
    return $status . ($rec_status == '0' ? ' (Closed)' : '');
}

// ─────────────────────────────────────────────
// Helper: resolve bank / NBFC name
// FIX: $bank_nbfc could be undefined if type
// was neither Bank nor NBFC/Others
// ─────────────────────────────────────────────
function getLCBankName($con, $fetch) {
    $bank_nbfc  = '';
    $deptmntqry = mysqli_query($con, "SELECT DISTINCT x.id AS lc_limit_id, x.`orgid`, x.sanctionID, x.sanc_id_name,
            z.`org_id`, z.sanc_id, z.fin_inst_type, z.bank_nbfc_id
        FROM `fin_lclimit` x
        LEFT JOIN `fin_loan_sanction` z ON (x.sanctionID = z.id AND x.orgid = z.org_id)
        WHERE x.`orgid`  = '" . $fetch->orgid . "'
          AND x.`id`     = '" . $fetch->issuebank . "'
          AND x.`status` = '1'
          AND z.`status` = '1'
        ORDER BY x.`id` DESC");
    $data = mysqli_fetch_object($deptmntqry);

    if (!$data) return $bank_nbfc;

    if ($data->fin_inst_type == 'NBFC/Others') {
        $nbfcqr    = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id` = " . $data->bank_nbfc_id . " AND `status` = '1'");
        $gtnbfc    = mysqli_fetch_object($nbfcqr);
        $bank_nbfc = $gtnbfc->nbfcname ?? '';
    } elseif ($data->fin_inst_type == 'Bank') {
        $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id` = " . $data->bank_nbfc_id);
        $getbnkname = mysqli_fetch_object($bnknameqry);
        $bank_nbfc  = $getbnkname->bankname ?? '';
    }
    return $bank_nbfc;
}

// ─────────────────────────────────────────────
// Helper: resolve account number
// FIX: $account_no could be undefined if
// lclimit_type returned 0 rows
// ─────────────────────────────────────────────
function getLCAccountNo($con, $fetch) {
    $account_no   = '';
    $lclimit_type = mysqli_query($con, "SELECT * FROM `lclimitentry_type`
        WHERE `limits`         = '" . $fetch->limits_type . "'
          AND `fin_lclimit_id` = '" . $fetch->issuebank . "'");

    if ($lclimit_type && $lclimit_type->num_rows > 0) {
        $row = mysqli_fetch_object($lclimit_type);
        if ($row->account_no != '') {
            $account_no = $row->account_no;
        } else {
            $bank_account = mysqli_query($con, "SELECT * FROM `fin_bankaccount`
                WHERE orgid    = '" . $fetch->orgid . "'
                  AND id       = '" . $row->fin_bankacc_id . "'
                  AND `status` = '1'
                ORDER BY `accnm` ASC");
            $getbnk_acc = mysqli_fetch_object($bank_account);
            $account_no = $getbnk_acc->accntnum ?? '';
        }
    }
    return $account_no;
}

// ─────────────────────────────────────────────
// FIX: mysqli_num_rows() not mysqli_fetch_row()
// mysqli_fetch_row() returned array (truthy),
// consumed first data row, needed data_seek(0)
// ─────────────────────────────────────────────
$stme12     = mysqli_query($con, $query);
$total_data = mysqli_num_rows($stme12);

// ═════════════════════════════════════════════
// TYPE 99 — Standard export (13 columns)
// ═════════════════════════════════════════════
if ($type == '99') {

    fputcsv($output, [
        'Sl. No.', 'REQ No.', 'LC Number', 'Amount',
        'Issue Date', 'Last Shipment Date', 'Expiry Date', 'Credit Days',
        'Issuing Bank', 'Acc No.', 'Client', 'Created By', 'Status'
    ]);

    if ($total_data > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($stme12)) {

            $status_label  = getLCStatusLabel($fetch->aprv_status, $fetch->status);
            $bank_nbfc     = getLCBankName($con, $fetch);
            $account_no    = getLCAccountNo($con, $fetch);
            $supplier_name = ucwords(strtolower($fetch->supplier_name));
            $issudt        = date('d-m-Y', strtotime($fetch->issudt));
            $lstshipmntdt  = date('d-m-Y', strtotime($fetch->lstshipmntdt));

            // FIX: removed $edit_html / $amend_html / $cancel_html —
            // these computed HTML+DB queries but were never written to CSV
            fputcsv($output, [
                $i,
                $fetch->lcrno,
                $fetch->lcnum,
                $fetch->amnt,
                $issudt,
                $lstshipmntdt,
                $fetch->exprdt,
                $fetch->cday,
                $bank_nbfc,
                $account_no,
                $supplier_name,
                $fetch->fullname,
                $status_label,
            ]);
            $i++;
        }
    } else {
        fputcsv($output, ['No Data Available']);
    }

// ═════════════════════════════════════════════
// TYPE 999 — Extended export (15 columns)
// ═════════════════════════════════════════════
} elseif ($type == '999') {

    fputcsv($output, [
        'Sl. No.', 'REQ No.', 'LC Number', 'Amount', 'Created Date',
        'Issue Date', 'Last Shipment Date', 'Expiry Date', 'Credit Days', 'Limit Type',
        'Issuing Bank', 'Acc No.', 'Client', 'Created By', 'Status'
    ]);

    if ($total_data > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($stme12)) {

            $status_label  = getLCStatusLabel($fetch->aprv_status, $fetch->status);
            $bank_nbfc     = getLCBankName($con, $fetch);
            $account_no    = getLCAccountNo($con, $fetch);
            $supplier_name = ucwords(strtolower($fetch->supplier_name));
            $issudt        = date('d-m-Y', strtotime($fetch->issudt));
            $created_on    = date('d-m-Y', strtotime($fetch->created_on));
            $lstshipmntdt  = date('d-m-Y', strtotime($fetch->lstshipmntdt));

            fputcsv($output, [
                $i,
                $fetch->lcrno,
                $fetch->lcnum,
                $fetch->amnt,
                $created_on,
                $issudt,
                $lstshipmntdt,
                $fetch->exprdt,
                $fetch->cday,
                $fetch->limits_type,
                $bank_nbfc,
                $account_no,
                $supplier_name,
                $fetch->fullname,
                $status_label,
            ]);
            $i++;
        }
    } else {
        fputcsv($output, ['No Data Available']);
    }

} else {
    fputcsv($output, ['Invalid export type.']);
}

fclose($output);
exit;