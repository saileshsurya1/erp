<?php
require_once('../../config.php');
$today_date = date("Y-m-d");

$filename = 'lc_limit.csv';
$file = fopen($filename, 'w');
$column_headers = array(
    "Sl.No.",
    "Sanction ID",
    "Organisation",
    "Institute Name",
    "LC Limit",
    "LC Paid",
    "LC Limit Used",
    "LC Limit Processed",
    "Available Limit",
    "Sanction Date",
    "Loan Sanction Detail"
);
fputcsv($file, $column_headers);

// Fetch all LC limit records
$result = mysqli_query($con, "
    SELECT 
        x.orgid, 
        x.sanctionID, 
        x.sanc_id_name, 
        x.created_by, 
        x.lmt,
        x.id AS fin_lclimit_id, 
        y.organisation, 
        a.id AS lclimitentry_type_id, 
        a.limits, 
        a.account_no 
    FROM fin_lclimit x 
    INNER JOIN prj_organisation y ON x.orgid = y.id 
    INNER JOIN lclimitentry_type a ON x.id = a.fin_lclimit_id 
    WHERE x.status = '1' AND a.status = 1 
    GROUP BY x.sanc_id_name 
    ORDER BY x.id DESC
");

$sl = 1;

while ($fetch = mysqli_fetch_object($result)) {
    // Get loan sanction info
    $fin_loan_sanc = mysqli_query($con, "
        SELECT id AS loan_sanc_id, fin_inst_type, sanc_id, bank_nbfc_id, do_sanc, do_exp 
        FROM fin_loan_sanction 
        WHERE sanc_id = '$fetch->sanc_id_name' 
        ORDER BY id DESC LIMIT 1
    ");
    $res_fin_loan_sanc = mysqli_fetch_object($fin_loan_sanc);

    // Organization & Institute
    $org_name = $fetch->organisation;
    $inst_name = '';
    if ($res_fin_loan_sanc->fin_inst_type == 'NBFC/Others') {
        $nbfcqr = mysqli_query($con, "SELECT nbfcname FROM fin_nbfc WHERE id = '$res_fin_loan_sanc->bank_nbfc_id'");
        $gtnbfc = mysqli_fetch_object($nbfcqr);
        $inst_name = $gtnbfc->nbfcname . " (" . $res_fin_loan_sanc->fin_inst_type . ")";
    } elseif ($res_fin_loan_sanc->fin_inst_type == 'Bank') {
        $bnknameqry = mysqli_query($con, "SELECT bankname FROM fin_bankname WHERE id = '$res_fin_loan_sanc->bank_nbfc_id'");
        $getbnkname = mysqli_fetch_object($bnknameqry);
        $inst_name = $getbnkname->bankname . " (" . $res_fin_loan_sanc->fin_inst_type . ")";
    }

    $limit_type = $fetch->limits;
    $account_no = $fetch->account_no;
    $lc_limit = floatval($fetch->lmt);

    // === LC Paid ===
    $paid_query = mysqli_query($con, "
        SELECT SUM(x.invcamnt) AS total_paid 
        FROM fin_lce AS z 
        INNER JOIN fin_lcasgn AS y ON z.id = y.lcnumid 
        INNER JOIN fin_lcasgn_dtls AS x ON y.id = x.lcasgnid 
        WHERE z.sanc_id = '$fetch->sanc_id_name' 
          AND y.aprv_status = '2' 
          AND x.aprv_status = '2' 
          AND x.paid_status = '1' 
          AND z.aprv_status = '2'
    ");
    $paid_query_amnt = mysqli_fetch_object($paid_query);
    $total_paid = floatval($paid_query_amnt->total_paid);

    // === LC Limit Used ===
    $fin_lce = mysqli_query($con, "
        SELECT SUM(amnt) AS tot_limit_used 
        FROM fin_lce 
        WHERE sanc_id = '$fetch->sanc_id_name' 
          AND status = '1' 
          AND aprv_status IN ('2')
    ");
    $res_fin_lce = mysqli_fetch_object($fin_lce);
    $tot_LC_limit_used = floatval($res_fin_lce->tot_limit_used);

    // === LC Limit Processed ===
    $processed_limit = mysqli_query($con, "
        SELECT SUM(amnt) AS Processed_amnt 
        FROM fin_lce 
        WHERE sanc_id = '$fetch->sanc_id_name' 
          AND status = '1' 
          AND aprv_status IN ('0','1','3','4')
    ");
    $res_process_amnt = mysqli_fetch_object($processed_limit);
    $Processed_amnt = floatval($res_process_amnt->Processed_amnt);

    // === BG Used + Processed ===
    $BG_used_limit = mysqli_query($con, "
        SELECT SUM(bg_amnt) AS BG_used_limit 
        FROM fin_bgdtls 
        WHERE status IN ('1') 
          AND orgnstion = '$fetch->orgid' 
          AND sanction_name = '$fetch->sanc_id_name' 
          AND bg_encashed = '0'
    ");
    $result_BG_used_limit = mysqli_fetch_object($BG_used_limit);
    $bg_used = floatval($result_BG_used_limit->BG_used_limit);

    $processed_limit_BG = mysqli_query($con, "
        SELECT SUM(bg_amnt) AS processed_limit 
        FROM fin_bgdtls 
        WHERE status IN ('0','2','4','3') 
          AND orgnstion = '$fetch->orgid' 
          AND sanction_name = '$fetch->sanc_id_name' 
          AND bg_encashed = '0'
    ");
    $result_processed_limit_BG = mysqli_fetch_object($processed_limit_BG);
    $bg_prcsd = floatval($result_processed_limit_BG->processed_limit);

    // === Bank Debit/Credit Totals ===
    $getwlcc = mysqli_query($con, "
        SELECT a.account_no 
        FROM fin_lclimit x 
        INNER JOIN lclimitentry_type a ON x.id = a.fin_lclimit_id 
        WHERE x.status = '1' 
          AND a.status = 1 
          AND x.sanc_id_name = '$fetch->sanc_id_name' 
        GROUP BY a.account_no
    ");

    $total_debit_sum = 0;
    $total_credit_sum = 0;

    if (mysqli_num_rows($getwlcc) > 0) {
        while ($row = mysqli_fetch_object($getwlcc)) {
            $account_no_inner = $row->account_no;

            $fin_bank_acc = mysqli_query($con, "
                SELECT id, accamount 
                FROM fin_bankaccount 
                WHERE accntnum = '$account_no_inner' 
                  AND acc_type = '2'
            ");
            if (mysqli_num_rows($fin_bank_acc) > 0) {
                $res_fin_bank_acc = mysqli_fetch_object($fin_bank_acc);
                $bankacc_id = $res_fin_bank_acc->id;

                $get_running_bal = mysqli_query($con, "
                    SELECT x.trnsc_type, y.transac_amt 
                    FROM fin_payment_entry AS x 
                    LEFT JOIN fin_banking_imports AS y ON x.bnkimprt_id = y.id 
                    WHERE x.pay_approval_stat = '2' 
                      AND x.bankacc_id = '$bankacc_id'
                ");

                while ($res_running_bal = mysqli_fetch_object($get_running_bal)) {
                    $transac_amt = floatval($res_running_bal->transac_amt);
                    $trnsc_type = strtoupper(trim($res_running_bal->trnsc_type));

                    if ($trnsc_type == 'DEBIT') {
                        $total_debit_sum += $transac_amt;
                    } elseif ($trnsc_type == 'CREDIT') {
                        $total_credit_sum += $transac_amt;
                    }
                }
            }
        }
    }

    // === Available Limit ===
    $available_limit = $lc_limit 
        - ($tot_LC_limit_used + $Processed_amnt + $bg_used + $bg_prcsd + $total_debit_sum)
        + $total_paid + $total_credit_sum;

    // === Final Columns ===
    $sanction_date = date('d-m-Y', strtotime($res_fin_loan_sanc->do_sanc));
    $loan_status = ($res_fin_loan_sanc->do_exp >= $today_date)
        ? "Live Limit Sanction"
        : "Expired Limit Sanction";

    // Write Row
    $data = array(
        $sl,
        $res_fin_loan_sanc->sanc_id,
        $org_name,
        $inst_name,
        number_format($lc_limit, 2),
        number_format($total_paid, 2),
        number_format($tot_LC_limit_used, 2),
        number_format($Processed_amnt, 2),
        number_format($available_limit, 2),
        $sanction_date,
        $loan_status
    );
    fputcsv($file, $data);
    $sl++;
}

fclose($file);

// Output the CSV file for download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
readfile($filename);
unlink($filename);
exit;
?>
