<?php
require_once(__DIR__ . '/../../config.php');

$isCli = (php_sapi_name() === 'cli');

echo $isCli ? "Starting EMI population for existing approved operators...\n" : "<h3>Starting EMI population for existing approved operators...</h3><pre>";

mysqli_begin_transaction($con);

try {
    $query = "SELECT x.id AS mstr_id, x.operatorid, z.fromdate, z.todate, z.prjid, z.subprjid, y.paymentmode
              FROM prj_optr_master x
              INNER JOIN prj_optr_prjdetails z ON x.id = z.optrmstrid
              LEFT JOIN prj_optr_bankdetails y ON x.id = y.optrmstrid
              WHERE x.approvalstatus = '1' 
                AND x.status = '1'
                AND x.operatorid NOT IN (SELECT DISTINCT optr_id FROM fin_optr_emi_details)
              ORDER BY x.id ASC";

    $res = mysqli_query($con, $query);
    if (!$res) {
        throw new Exception("Error querying operators: " . mysqli_error($con));
    }

    $totalOps   = mysqli_num_rows($res);
    $totalEmis  = 0;
    $processed  = 0;
    $skipped    = 0;
    $t0         = microtime(true);

    while ($row = mysqli_fetch_object($res)) {
        $oprtrid     = $row->operatorid;
        $mstr_id     = $row->mstr_id;
        $fromDate    = $row->fromdate;
        $toDate      = $row->todate;
        $project_id  = $row->prjid;
        $subproj_id  = $row->subprjid;
        $paymentmode = $row->paymentmode;

        if (empty($fromDate) || empty($toDate) || $fromDate == '0000-00-00' || $toDate == '0000-00-00' || strtotime($fromDate) > strtotime($toDate)) {
            $skipped++;
            continue;
        }

        // Fetch rate and uniqueid
        $optr_rate = 0;
        $unique_id = 0;

        // 1. Check direct rate for this operator in prj_optr_rate
        $rate_query = mysqli_query($con, "SELECT uniqueid, optrrate FROM `prj_optr_rate` WHERE `operatorid` = '$oprtrid' AND `status` = '1' ORDER BY `id` DESC LIMIT 1");
        if ($rate_query && mysqli_num_rows($rate_query) > 0) {
            $rate_data = mysqli_fetch_object($rate_query);
            $optr_rate = $rate_data->optrrate;
            $unique_id = $rate_data->uniqueid;
        } else {
            // 2. Check individual operator rate
            $ind_rate_query = mysqli_query($con, "SELECT uniqueid, optrrate FROM `fin_individual_operator_rate` WHERE (`operatorid` = '$oprtrid' OR `operatorid` = '$mstr_id') AND `status` = '1' ORDER BY `id` DESC LIMIT 1");
            if ($ind_rate_query && mysqli_num_rows($ind_rate_query) > 0) {
                $ind_rate_data = mysqli_fetch_object($ind_rate_query);
                $optr_rate = $ind_rate_data->optrrate;
                $unique_id = $ind_rate_data->uniqueid;
            } else {
                // 3. Check approved rate for project & subproject in prj_optr_rate
                $prj_rate_query = mysqli_query($con, "SELECT uniqueid, optrrate FROM `prj_optr_rate` WHERE `projectid` = '$project_id' AND `subprojectid` = '$subproj_id' AND `aprvstatus` = '2' AND `status` = '1' ORDER BY `id` DESC LIMIT 1");
                if ($prj_rate_query && mysqli_num_rows($prj_rate_query) > 0) {
                    $prj_rate_data = mysqli_fetch_object($prj_rate_query);
                    $optr_rate = $prj_rate_data->optrrate;
                    $unique_id = $prj_rate_data->uniqueid;
                }
            }
        }

        if (empty($unique_id)) {
            $unique_id = time();
        }
        $optr_rate = !empty($optr_rate) ? (float)$optr_rate : 0.00;

        // Determine payment interval
        $pay_mode = trim($paymentmode);
        if (strcasecmp($pay_mode, 'Quaterly') == 0 || strcasecmp($pay_mode, 'Quarterly') == 0) {
            $emiduration = 3;
        } else if (strcasecmp($pay_mode, 'Half Yearly') == 0) {
            $emiduration = 6;
        } else if (strcasecmp($pay_mode, 'Yearly') == 0 || strcasecmp($pay_mode, 'Annually') == 0) {
            $emiduration = 12;
        } else {
            $emiduration = 1;
            if (empty($pay_mode)) {
                $pay_mode = 'Monthly';
            }
        }

        $total_emi_val = ($emiduration > 1) ? ($optr_rate * $emiduration) : $optr_rate;

        $start = new DateTime($fromDate);
        $start->modify('first day of this month');
        $end = new DateTime($toDate);
        $end->modify('first day of next month');

        $interval = DateInterval::createFromDateString($emiduration . ' month');
        $period_emi = new DatePeriod($start, $interval, $end);

        $orig_date = DateTime::createFromFormat("Y-m-d", $fromDate);
        $target_day = $orig_date ? (int)$orig_date->format("d") : 1;

        $insert_values = [];
        foreach ($period_emi as $dt) {
            $month = (int)$dt->format("m");
            $year  = (int)$dt->format("Y");
            $max_days = (int)date('t', strtotime("$year-$month-01"));
            $day   = min($target_day, $max_days);

            $emi_dt = sprintf("%04d-%02d-%02d", $year, $month, $day);

            $insert_values[] = "('$oprtrid', '$unique_id', '$day', '$month', '$year', '$emi_dt', '0', '1', '$emi_dt', '$pay_mode', '$total_emi_val', '0.00', '0.00')";
            $totalEmis++;
        }

        if (!empty($insert_values)) {
            $insert_sql = "INSERT INTO `fin_optr_emi_details` 
                (`optr_id`, `uniquid`, `day`, `month`, `year`, `emi_date`, `paid_status`, `status`, `payment_date`, `payment_type`, `total_emi`, `total_paid`, `emi_balance`) 
                VALUES " . implode(", ", $insert_values);

            $ins_res = mysqli_query($con, $insert_sql);
            if (!$ins_res) {
                throw new Exception("Insert failed for operator $oprtrid: " . mysqli_error($con));
            }
        }
        $processed++;
    }

    mysqli_commit($con);
    $t1 = microtime(true);
    $duration = round($t1 - $t0, 2);

    $msg = "Completed successfully in {$duration}s!\n";
    $msg .= "Total operators processed: $processed\n";
    $msg .= "Total operators skipped (invalid dates): $skipped\n";
    $msg .= "Total EMI records created: $totalEmis\n";

    echo $isCli ? $msg : nl2br(htmlspecialchars($msg)) . "</pre>";

} catch (Exception $e) {
    mysqli_rollback($con);
    $err = "ERROR: " . $e->getMessage() . "\nTransaction rolled back.\n";
    echo $isCli ? $err : "<strong style='color:red;'>" . nl2br(htmlspecialchars($err)) . "</strong></pre>";
}
?>
