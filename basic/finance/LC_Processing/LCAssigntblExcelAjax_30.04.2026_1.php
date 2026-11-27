<?php
// ─────────────────────────────────────────────
// FIX: Buffer auth/config output so headers
// can be sent cleanly before any output
// ─────────────────────────────────────────────
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
ob_end_clean();

$sessionid  = $_SESSION['ERP_SESS_ID'];
$today_date = date("Y-m-d"); // FIX: was undefined, used in do_exp comparison

if (session_id() == "") {
    session_start();
}

// ─────────────────────────────────────────────
// FIX: application/octet-stream forces download
// text/csv causes browser to render the file
// ─────────────────────────────────────────────
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=LCAssignmentList.csv");
header("Pragma: no-cache");
header("Expires: 0");

$output = fopen("php://output", "w");

$query = $_POST['query'] ?? '';
$type  = $_POST['type']  ?? '';

// ─────────────────────────────────────────────
// Helper: plain-text status label
// FIX: chained if-blocks replaced with switch
// ─────────────────────────────────────────────
function getAsgnStatusLabel($aprv_status)
{
    switch ((string)$aprv_status) {
        case '0':
            return 'Raised';
        case '1':
            return '1st Stage Approved';
        case '2':
            return '2nd Stage Approved';
        case '3':
            return '1st Stage Recheck';
        case '4':
            return '2nd Stage Recheck';
        case '5':
            return '1st Stage Cancel';
        case '6':
            return '2nd Stage Cancel';
        default:
            return 'Unknown';
    }
}

// ─────────────────────────────────────────────
// Helper: institution name
// FIX: $institutename could be undefined if
// fin_inst_type was neither Bank nor NBFC/Others
// ─────────────────────────────────────────────
function getAsgnInstituteName($con, $fetch)
{
    $institutename = '';
    if ($fetch->fin_inst_type == 'NBFC/Others') {
        $nbfcqr        = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id` = " . $fetch->bank_nbfc_id . " AND `status` = '1'");
        $gtnbfc        = mysqli_fetch_object($nbfcqr);
        $institutename = $gtnbfc->nbfcname ?? '';
    } elseif ($fetch->fin_inst_type == 'Bank') {
        $bnknameqry    = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id` = " . $fetch->bank_nbfc_id);
        $getbnkname    = mysqli_fetch_object($bnknameqry);
        $institutename = $getbnkname->bankname ?? '';
    }
    return $institutename;
}

// ─────────────────────────────────────────────
// Helper: account number
// FIX: $account_no could be undefined if
// fin_bankaccount returned no rows
// ─────────────────────────────────────────────
function getAsgnAccountNo($con, $fetch)
{
    if ($fetch->account_no != '') {
        return $fetch->account_no;
    }
    $bank_account = mysqli_query($con, "SELECT * FROM `fin_bankaccount`
        WHERE orgid    = '" . $fetch->orgid . "'
          AND id       = '" . $fetch->fin_bankacc_id . "'
          AND `status` = '1'
        ORDER BY `accnm` ASC");
    $getbnk_acc  = mysqli_fetch_object($bank_account);
    $account_name = $getbnk_acc->accnm    ?? '';
    $account_num  = $getbnk_acc->accntnum ?? '';
    return $account_num . ($account_name ? "(" . $account_name . ")" : '');
}

// ─────────────────────────────────────────────
// FIX: mysqli_num_rows() not mysqli_fetch_row()
// fetch_row() consumed first data row and
// returned array (always truthy)
// ─────────────────────────────────────────────
$stme12     = mysqli_query($con, $query);
$total_data = mysqli_num_rows($stme12);

// ═════════════════════════════════════════════
// TYPE 99 — Summary export (10 columns)
// ═════════════════════════════════════════════
if ($type == '99') {

    fputcsv($output, [
        'Sl.',
        'LC Request Number',
        'LC Entry Number',
        'LC Discounting Number',
        'Organisation',
        'Loan Type',
        'Bank Name',
        'A/C No',
        'Supplier',
        'Sanction Name',
        'Loan Limit Status',
        'Status',
        'Created By',
        'Payment Assigned Status',
        'Payment Status',
    ]);

    if ($total_data > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($stme12)) {

            $institutename = getAsgnInstituteName($con, $fetch);
            $account_no    = getAsgnAccountNo($con, $fetch);
            $status_label  = getAsgnStatusLabel($fetch->aprv_status);
            $supplier_name = ucwords(strtolower($fetch->supplier_name));

            // FIX: $today_date was undefined in original
            $loan_limit = ($fetch->do_exp >= $today_date)
                ? $fetch->sanc_id_name . " (Live Loan Limit)"
                : $fetch->sanc_id_name . " (Expired Loan Limit)";

            if ($fetch->id != '') {
                $payment_assgn = mysqli_query($con, "SELECT lcasgnid, paid_status, IFNULL(NULLIF(TRIM(payment_id), ''), 0) AS payment_id FROM fin_lcasgn_dtls WHERE lcasgnid = '" . $fetch->id . "'");
                $getaccnt_sts = mysqli_fetch_object($payment_assgn);
                $paid_value = $getaccnt_sts->paid_status;
                $payment_id = $getaccnt_sts->payment_id;
                $lcasgn_id = $getaccnt_sts->lcasgnid;

                if ($paid_value == '0') {
                    $paidstatus = "Not Paid";
                } else {
                    $paidstatus = "Paid";
                }

                if ($payment_id == '0') {
                    $paymnt_aasign = "Payment Assignment Pending";
                } else {
                    $paymnt_aasign = "Payment Assigned";
                }

                $fetch_LCEdata = mysqli_query($con, "SELECT lcrreqnum FROM fin_lce WHERE id = '$fetch->lcnumid'");
                $getLceData = mysqli_fetch_object($fetch_LCEdata);
                $lc_req_id = $getLceData->lcrreqnum;

                $fetch_LCdisc = mysqli_query($con, "SELECT b.lcd_uniqueId FROM fin_lc_discunt_invcdtls a INNER JOIN fin_lc_discunt b ON a.lc_discunt_id = b.id  WHERE a.lcasgndtls_id = '$fetch->id'");
                $getLcDisc = mysqli_fetch_object($fetch_LCdisc);

                $lc_discount = (!empty($getLcDisc->lcd_uniqueId)) ? $getLcDisc->lcd_uniqueId : "Not Available";


                $fetchLCR = mysqli_query($con, "SELECT id,lcrno FROM fin_lcr WHERE id = '$lc_req_id'");
                $getLCR = mysqli_fetch_object($fetchLCR);
                $lc_req = (!empty($getLCR->lcrno)) ? $getLCR->lcrno : "Not Available";
            } else {
                $paymnt_aasign = "Payment Assignment Pending";
                $paidstatus = "Not Paid";
                $lc_discount = "Not Available";
                $lc_req = "Not Available";
            }
            // FIX: removed $edit_html — computed HTML but never written to CSV
            fputcsv($output, [
                $i,
                $lc_req,
                $fetch->lcnum,
                $lc_discount,
                $fetch->organisation,
                $fetch->limits_type,
                $institutename,
                $account_no,
                $supplier_name,
                $fetch->sanc_id_name,
                $loan_limit,
                $status_label,
                $fetch->fullname,
                $paymnt_aasign,
                $paidstatus

            ]);
            $i++;
        }
    } else {
        fputcsv($output, ['No Data Available']);
    }

    // ═════════════════════════════════════════════
    // TYPE 999 — Summary + Invoice Details (14 columns)
    // ═════════════════════════════════════════════
} elseif ($type == '999') {

    fputcsv($output, [
        'Sl.',
        'LC Request Number',
        'LC Entry Number',
        'LC Discounting Number',
        'Organisation',
        'Loan Type',
        'Bank Name',
        'A/C No',
        'Supplier',
        'Sanction Name',
        'Loan Limit Status',
        'Status',
        'Created By',
        'Payment Assigned Status',
        'Payment Status',
        'Invoice No / PO No',
        'Invoice Date',
        'Invoice Amount',
        'Entered On'
    ]);

    if ($total_data > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($stme12)) {

            $institutename = getAsgnInstituteName($con, $fetch);
            $account_no    = getAsgnAccountNo($con, $fetch);
            $status_label  = getAsgnStatusLabel($fetch->aprv_status);
            $supplier_name = ucwords(strtolower($fetch->supplier_name));

            $loan_limit = ($fetch->do_exp >= $today_date)
                ? $fetch->sanc_id_name . " (Live Loan Limit)"
                : $fetch->sanc_id_name . " (Expired Loan Limit)";

            $lcnumid = $fetch->lcnumid;
            $id      = $fetch->id;

            $invnumbers = [];
            $invdates   = [];
            $invamounts = [];
            $invcrdts   = [];

            $sqlquery = mysqli_query($con, "SELECT x.*, y.`lcnumid`, y.`created_on`, y.`created_by`, z.`fullname`
                FROM `fin_lcasgn_dtls` AS x
                LEFT JOIN `fin_lcasgn` AS y ON x.`lcasgnid` = y.`id`
                LEFT JOIN `mstr_emp`   AS z ON y.`created_by` = z.`id`
                WHERE y.`lcnumid` = '$lcnumid'
                  AND x.`lcasgnid` = '$id'
                ORDER BY x.`id` DESC");

            if (mysqli_num_rows($sqlquery) > 0) {
                while ($data = mysqli_fetch_object($sqlquery)) {

                    $invoice = mysqli_query($con, "SELECT IPM.unique_id, IPM.po_no, Prj_dis.inv_no, Prj_dis.invc_dte
                        FROM `prj_dispatch_initial_po_material` AS IPM
                        LEFT JOIN `prj_dispatch` Prj_dis ON IPM.`unique_id` = Prj_dis.`unique_id`
                        WHERE IPM.unique_id    = '" . $data->PO_uniq_id . "'
                          AND Prj_dis.id       = '" . $data->prj_dispatch_id . "'");

                    $inv_no_po = [];
                    $inv_date  = '';
                    while ($res_invoice = mysqli_fetch_object($invoice)) {
                        // FIX: added ' - ' separator between inv_no and po_no
                        $inv_no_po[] = $res_invoice->inv_no . ' - ' . $res_invoice->po_no;
                        // FIX: was $res_invoice->invcdt — correct column is invc_dte
                        $inv_date    = $res_invoice->invc_dte;
                    }

                    $invnumbers[] = implode(' | ', $inv_no_po);
                    $invdates[]   = $inv_date;
                    $invamounts[] = $data->invcamnt;
                    $invcrdts[]   = $data->created_on;
                }
            }

            if ($fetch->id != '') {
                $payment_assgn = mysqli_query($con, "SELECT lcasgnid, paid_status, IFNULL(NULLIF(TRIM(payment_id), ''), 0) AS payment_id FROM fin_lcasgn_dtls WHERE lcasgnid = '" . $fetch->id . "'");
                $getaccnt_sts = mysqli_fetch_object($payment_assgn);
                $paid_value = $getaccnt_sts->paid_status;
                $payment_id = $getaccnt_sts->payment_id;
                $lcasgn_id = $getaccnt_sts->lcasgnid;

                if ($paid_value == '0') {
                    $paidstatus = "Not Paid";
                } else {
                    $paidstatus = "Paid";
                }

                if ($payment_id == '0') {
                    $paymnt_aasign = "Payment Assignment Pending";
                } else {
                    $paymnt_aasign = "Payment Assigned";
                }

                $fetch_LCEdata = mysqli_query($con, "SELECT lcrreqnum FROM fin_lce WHERE id = '$fetch->lcnumid'");
                $getLceData = mysqli_fetch_object($fetch_LCEdata);
                $lc_req_id = $getLceData->lcrreqnum;

                $fetch_LCdisc = mysqli_query($con, "SELECT b.lcd_uniqueId FROM fin_lc_discunt b  WHERE b.lc_no_id = '$fetch->lcnumid'");
                $getLcDisc = mysqli_fetch_object($fetch_LCdisc);

                $lc_discount = (!empty($getLcDisc->lcd_uniqueId)) ? $getLcDisc->lcd_uniqueId : "Not Available";


                $fetchLCR = mysqli_query($con, "SELECT id,lcrno FROM fin_lcr WHERE id = '$lc_req_id'");
                $getLCR = mysqli_fetch_object($fetchLCR);
                $lc_req = (!empty($getLCR->lcrno)) ? $getLCR->lcrno : "Not Available";
            } else {
                $paymnt_aasign = "Payment Assignment Pending";
                $paidstatus = "Not Paid";
                $lc_discount = "Not Available";
                $lc_req = "Not Available";
            }

            fputcsv($output, [
                $i,
                $lc_req,
                $fetch->lcnum,
                $lc_discount,
                $fetch->organisation,
                $fetch->limits_type,
                $institutename,
                $account_no,
                $supplier_name,
                $fetch->sanc_id_name,
                $loan_limit,
                $status_label,
                $fetch->fullname,
                $paymnt_aasign,
                $paidstatus,
                implode(', ', $invnumbers),
                implode(', ', $invdates),
                implode(', ', $invamounts),
                implode(', ', $invcrdts),
            ]);
            $i++;
        }
    } else {
        fputcsv($output, ['No Data Available']);
    }
} else {
    fputcsv($output, ['Invalid export type specified.']);
}

fclose($output);
exit;
