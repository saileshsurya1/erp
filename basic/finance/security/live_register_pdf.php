<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/vendor/autoload.php');

if (session_id() == '') {
    session_start();
}

$type = $_GET['type'] ?? '';

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4-L',
    'margin_left' => 10,
    'margin_right' => 10,
    'margin_top' => 12,
    'margin_bottom' => 12,
]);

ob_start();
?>
<style>
    body { font-family: sans-serif; font-size: 10px; color: #333; }
    h2, h3, h4 { margin: 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    th { background-color: #2c3e50; color: #ffffff; padding: 6px 4px; font-size: 9px; text-align: center; border: 1px solid #ddd; }
    td { padding: 5px 4px; font-size: 9px; border: 1px solid #ddd; vertical-align: middle; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .font-bold { font-weight: bold; }
    .header-table { border: none; margin-bottom: 10px; }
    .header-table td { border: none; padding: 2px; }
</style>
<?php

if ($type === 'transactions') {
    // -------------------------------------------------------------
    // CANCELLATION & ENCASHMENT TRANSACTIONS REGISTER PDF
    // -------------------------------------------------------------
    $pg_type = $_GET['pg_type'] ?? 'all';
    $from_date = $_GET['from_date'] ?? '';
    $to_date = $_GET['to_date'] ?? '';
    $slctorg = mysqli_real_escape_string($con, $_GET['slctorg'] ?? '');
    $trans_type = mysqli_real_escape_string($con, $_GET['trans_type'] ?? '');
    $trx_status = mysqli_real_escape_string($con, $_GET['trx_status'] ?? '');
    $search = mysqli_real_escape_string($con, $_GET['search'] ?? '');
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $where = " WHERE 1=1 ";
    if (!empty($from_date) && !empty($to_date)) {
        $d1 = date("Y-m-d", strtotime($from_date));
        $d2 = date("Y-m-d", strtotime($to_date));
        $where .= " AND DATE(t.created_on) >= '$d1' AND DATE(t.created_on) <= '$d2' ";
    } elseif (!empty($from_date)) {
        $d1 = date("Y-m-d", strtotime($from_date));
        $where .= " AND DATE(t.created_on) >= '$d1' ";
    } elseif (!empty($to_date)) {
        $d2 = date("Y-m-d", strtotime($to_date));
        $where .= " AND DATE(t.created_on) <= '$d2' ";
    }

    if (!empty($slctorg)) {
        $where .= " AND f.orgnist = '$slctorg' ";
    }
    if (!empty($trans_type)) {
        $where .= " AND t.trans_type = '$trans_type' ";
    }
    if ($trx_status !== '') {
        $where .= " AND t.status = '$trx_status' ";
    }
    if (!empty($search)) {
        $where .= " AND (t.trans_code LIKE '%$search%' OR f.fd_no LIKE '%$search%' OR f.accntno LIKE '%$search%' OR f.fd_banknm LIKE '%$search%' OR p.organisation LIKE '%$search%' OR t.payment_reference LIKE '%$search%' OR t.reason LIKE '%$search%' OR m.fullname LIKE '%$search%') ";
    }

    $title_sub = "All Transactions";
    if ($pg_type === 'my') {
        $where .= " AND t.created_by = '$sessionid' ";
        $title_sub = "My Transactions";
    } elseif ($pg_type === 'pending') {
        $where .= " AND (t.status = '0' OR t.status = '2') ";
        $title_sub = "Pending Transactions";
    }

    $query = "SELECT t.*, f.fd_no, f.accntno, f.fd_banknm, f.fd_amt, f.remaingfd_amt, p.organisation, m.fullname as raised_by_name 
              FROM fin_fd_transactions t 
              INNER JOIN fin_fddtls f ON f.id = t.parent_fd_id 
              LEFT JOIN prj_organisation p ON p.id = f.orgnist 
              LEFT JOIN mstr_emp m ON m.id = t.created_by 
              $where 
              ORDER BY t.id DESC";
    $res = mysqli_query($con, $query);

    $mpdf->SetTitle('FD Cancellation & Encashment Register');
    ?>
    <table class="header-table">
        <tr>
            <td style="width: 70%;">
                <h2 style="color:#2c3e50;">SURYAM GROUP</h2>
                <h4 style="color:#555;">FD Cancellation & Encashment Register - <?php echo $title_sub; ?></h4>
            </td>
            <td style="width: 30%; text-align: right;">
                <p style="margin:0;"><b>Date:</b> <?php echo date('d-m-Y H:i'); ?></p>
                <p style="margin:0;"><b>Printed By:</b> <?php echo htmlspecialchars($_SESSION['ERP_SESS_FULLNAME'] ?? 'User'); ?></p>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th style="width: 25px;">#</th>
                <th>Trans Code</th>
                <th>Parent FD No</th>
                <th>Organisation</th>
                <th>Bank & Acc No</th>
                <th>Type</th>
                <th>Requested Principal</th>
                <th>Interest Recd</th>
                <th>Adj Mode</th>
                <th>Total Settlement</th>
                <th>Cheque/Ref</th>
                <th>Reason</th>
                <th>Raised By / Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($res && mysqli_num_rows($res) > 0) {
            $i = 1;
            $tot_pr = 0;
            $tot_in = 0;
            $tot_se = 0;
            while ($row = mysqli_fetch_object($res)) {
                $tot_pr += floatval($row->requested_principal);
                $tot_in += floatval($row->interest_received);
                $tot_se += floatval($row->total_settlement_amt);

                $st_name = 'Pending';
                if ($row->status == 1) $st_name = 'Approved';
                elseif ($row->status == 6) $st_name = 'Rejected';
                elseif ($row->status == 4) $st_name = 'Hold';
                elseif ($row->status == 3) $st_name = 'Recheck';
                ?>
                <tr>
                    <td class="text-center"><?php echo $i++; ?></td>
                    <td class="font-bold"><?php echo htmlspecialchars($row->trans_code ?? ('TRX-' . $row->id)); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($row->fd_no); ?></td>
                    <td><?php echo htmlspecialchars($row->organisation ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($row->fd_banknm); ?><br><small><?php echo htmlspecialchars($row->accntno); ?></small></td>
                    <td class="text-center"><?php echo htmlspecialchars($row->trans_type); ?> (<?php echo ($row->is_partial == 1) ? 'Partial' : 'Full'; ?>)</td>
                    <td class="text-right">₹<?php echo number_format($row->requested_principal, 2); ?></td>
                    <td class="text-right">₹<?php echo number_format($row->interest_received, 2); ?></td>
                    <td><?php echo ($row->interest_adjustment == 'cancellation_amount') ? 'Cancellation Amt' : 'Balance Amt'; ?></td>
                    <td class="text-right font-bold" style="color: #27ae60;">₹<?php echo number_format($row->total_settlement_amt, 2); ?></td>
                    <td><?php echo htmlspecialchars($row->payment_reference ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($row->reason); ?></td>
                    <td><?php echo htmlspecialchars($row->raised_by_name ?? 'User'); ?><br><small><?php echo date('d-m-Y', strtotime($row->created_on)); ?></small></td>
                    <td class="text-center font-bold"><?php echo $st_name; ?></td>
                </tr>
                <?php
            }
            ?>
            <tr style="background-color: #f2f2f2; font-weight: bold;">
                <td colspan="6" class="text-right">Totals:</td>
                <td class="text-right">₹<?php echo number_format($tot_pr, 2); ?></td>
                <td class="text-right">₹<?php echo number_format($tot_in, 2); ?></td>
                <td></td>
                <td class="text-right" style="color: #27ae60;">₹<?php echo number_format($tot_se, 2); ?></td>
                <td colspan="4"></td>
            </tr>
            <?php
        } else {
            ?>
            <tr>
                <td colspan="14" class="text-center" style="padding: 15px;">NO TRANSACTIONS FOUND.</td>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
    <?php
} else {
    // -------------------------------------------------------------
    // LIVE / CLOSED FD REGISTER PDF
    // -------------------------------------------------------------
    $btnid = $_GET['btnid'] ?? 'live';
    $date1 = $_GET['from_date'] ?? '';
    $date2 = $_GET['to_date'] ?? '';
    $fd_no = mysqli_real_escape_string($con, $_GET['fd_no'] ?? '');
    $accnt_no = mysqli_real_escape_string($con, $_GET['account_no'] ?? '');
    $emp_name = mysqli_real_escape_string($con, $_GET['emp_name'] ?? '');
    $bank_nm = mysqli_real_escape_string($con, $_GET['bank_nm'] ?? '');
    $orgnisation = mysqli_real_escape_string($con, $_GET['orgnisation'] ?? '');
    $altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch'] ?? '');

    $dates = "";
    if ($date1 != '' && $date2 != '') {
        $d1 = date("Y-m-d", strtotime($date1));
        $d2 = date("Y-m-d", strtotime($date2));
        $dates .= " AND CAST(x.`fd_date` AS DATE) >= '$d1' AND CAST(x.`fdexpr_date` AS DATE) <= '$d2' ";
    } elseif ($date1 != '') {
        $d1 = date("Y-m-d", strtotime($date1));
        $dates .= " AND DATE(x.`fd_date`) = '$d1' ";
    } elseif ($date2 != '') {
        $d2 = date("Y-m-d", strtotime($date2));
        $dates .= " AND DATE(x.`fdexpr_date`) = '$d2' ";
    }

    $search = " AND x.`fd_no` LIKE '%$fd_no%' AND x.`accntno` LIKE '%$accnt_no%' AND x.`created_by` LIKE '%$emp_name%' AND x.`fd_banknm` LIKE '%$bank_nm%' AND x.`orgnist` LIKE '%$orgnisation%' ";
    $search_2 = "";
    if (!empty($altbsurch)) {
        $search_2 = " AND (x.`fd_no` LIKE '%$altbsurch%' OR x.`accntno` LIKE '%$altbsurch%' OR x.`fd_banknm` LIKE '%$altbsurch%' OR x.`fdexpr_date` LIKE '%$altbsurch%' OR x.`fd_date` LIKE '%$altbsurch%' OR x.`fd_amt` LIKE '%$altbsurch%' OR x.`fd_lien` LIKE '%$altbsurch%' OR p.`organisation` LIKE '%$altbsurch%' OR m.`fullname` LIKE '%$altbsurch%') ";
    }

    // sailesh start 25-09-2026
    if ($btnid == 'expiry') {
        $reg_title = "Expiry FD Register";
        $query = "SELECT DISTINCT x.*, p.id as pid, p.organisation as pname, m.fullname as mname 
                  FROM fin_fddtls x 
                  INNER JOIN prj_organisation p ON x.orgnist = p.id 
                  INNER JOIN mstr_emp m ON x.created_by = m.id 
                  LEFT JOIN fin_fd_transactions t ON x.id = t.parent_fd_id 
                  WHERE x.`id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') 
                    AND (x.`status`='1' or x.`status`='5' or x.`status`='9') 
                    AND x.`is_renew`='0' 
                    AND x.`fdexpr_date` <= NOW() 
                    AND (t.is_partial IS NULL OR t.is_partial != '0') 
                    AND x.`id` NOT IN (SELECT parent_fd_id FROM fin_fd_transactions WHERE is_partial = '0' AND status = 1) 
                    AND x.`status` NOT IN ('5', '9') $search $dates $search_2 
                  ORDER BY x.`id` DESC";
    } else if ($btnid == 'closed') {
        $reg_title = "Closed FD Register";
        $query = "SELECT DISTINCT x.*, p.id as pid, p.organisation as pname, m.fullname as mname 
                  FROM fin_fddtls x 
                  INNER JOIN prj_organisation p ON x.orgnist = p.id 
                  INNER JOIN mstr_emp m ON x.created_by = m.id 
                  LEFT JOIN fin_fd_transactions t ON x.id = t.parent_fd_id 
                  WHERE ((x.`status`='5' or x.`status`='9') OR (t.id IS NOT NULL AND t.is_partial = '0' AND t.status = 1)) 
                    AND x.`is_renew`='0' $search $dates $search_2 
                  ORDER BY x.`id` DESC";
    } else {
        $reg_title = "Live FD Register";
        $query = "SELECT DISTINCT x.*, p.id as pid, p.organisation as pname, m.fullname as mname 
                  FROM fin_fddtls x 
                  INNER JOIN prj_organisation p ON x.orgnist = p.id 
                  INNER JOIN mstr_emp m ON x.created_by = m.id 
                  LEFT JOIN fin_fd_transactions t ON x.id = t.parent_fd_id 
                  WHERE x.`id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') 
                    AND x.`status`='1' 
                    AND x.`is_renew`='0' 
                    AND x.`fdexpr_date` > NOW() 
                    AND x.`id` NOT IN (SELECT parent_fd_id FROM fin_fd_transactions WHERE is_partial = '0' AND status = 1) $search $dates $search_2 
                  ORDER BY x.`id` DESC";
    }
    // 25-09-2026 end

    $result = mysqli_query($con, $query);
    $mpdf->SetTitle($reg_title);
    ?>
    <table class="header-table">
        <tr>
            <td style="width: 70%;">
                <h2 style="color:#2c3e50;">SURYAM GROUP</h2>
                <h4 style="color:#555;">FD Register Report - <?php echo $reg_title; ?></h4>
            </td>
            <td style="width: 30%; text-align: right;">
                <p style="margin:0;"><b>Date:</b> <?php echo date('d-m-Y H:i'); ?></p>
                <p style="margin:0;"><b>Printed By:</b> <?php echo htmlspecialchars($_SESSION['ERP_SESS_FULLNAME'] ?? 'User'); ?></p>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th style="width: 25px;">#</th>
                <!-- sailesh start 25-09-2026 -->
                <th>Unique FD ID</th>
                <!-- 25-09-2026 end -->
                <th>Organisation</th>
                <th>FD No</th>
                <th>FD Date</th>
                <th>Exp Date</th>
                <th>Original Amount</th>
                <th>Available Principal</th>
                <th>Bank Name</th>
                <th>Account No</th>
                <th>Rate (%)</th>
                <th>Lien</th>
                <th>Raised By</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($result && mysqli_num_rows($result) > 0) {
            $i = 1;
            $tot_orig = 0;
            $tot_avail = 0;
            $today = date('Y-m-d');
            while ($row = mysqli_fetch_object($result)) {
                // sailesh start 25-09-2026
                $tot_approved_deductions = 0;
                $tot_interest_to_bal = 0;
                $calc_qry = mysqli_query($con, "SELECT 
                    SUM(requested_principal) as tot_approved, 
                    SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
                    FROM fin_fd_transactions WHERE parent_fd_id = '$row->id' AND status = 1");
                if ($calc_row = mysqli_fetch_object($calc_qry)) {
                    $tot_approved_deductions = floatval($calc_row->tot_approved);
                    $tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
                }
                $avail = floatval($row->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
                if (isset($row->remaingfd_amt) && $row->remaingfd_amt !== null && $row->remaingfd_amt !== '' && $row->remaingfd_amt != 0) {
                    $avail = floatval($row->remaingfd_amt);
                }
                $unique_code = !empty($row->unique_fd_id) ? $row->unique_fd_id : ('FD/' . $row->id);
                // 25-09-2026 end
                $tot_orig += floatval($row->fd_amt);
                $tot_avail += $avail;

                // sailesh start 25-09-2026
                $st_text = 'Live';
                if ($row->status == '5') $st_text = 'Encashed';
                elseif ($row->status == '9') $st_text = 'Cancelled';
                elseif ($row->fdexpr_date <= $today) $st_text = 'Expired';
                elseif ($avail < floatval($row->fd_amt)) $st_text = 'Partially Deducted';
                else $st_text = 'Live';
                // 25-09-2026 end
                ?>
                <tr>
                    <td class="text-center"><?php echo $i++; ?></td>
                    <!-- sailesh start 25-09-2026 -->
                    <td class="text-center font-bold"><?php echo htmlspecialchars($unique_code); ?></td>
                    <!-- 25-09-2026 end -->
                    <td><?php echo htmlspecialchars($row->pname); ?></td>
                    <td class="text-center font-bold"><?php echo htmlspecialchars($row->fd_no); ?></td>
                    <td class="text-center"><?php echo date('d-m-Y', strtotime($row->fd_date)); ?></td>
                    <td class="text-center"><?php echo date('d-m-Y', strtotime($row->fdexpr_date)); ?></td>
                    <td class="text-right">₹<?php echo number_format($row->fd_amt, 2); ?></td>
                    <td class="text-right font-bold" style="color: #27ae60;">₹<?php echo number_format($avail, 2); ?></td>
                    <td><?php echo htmlspecialchars($row->fd_banknm); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($row->accntno); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($row->fb_rateint); ?>%</td>
                    <td class="text-center"><?php echo htmlspecialchars($row->fd_lien); ?></td>
                    <td><?php echo htmlspecialchars($row->mname); ?></td>
                    <td class="text-center font-bold"><?php echo $st_text; ?></td>
                </tr>
                <?php
            }
            ?>
            <tr style="background-color: #f2f2f2; font-weight: bold;">
                <td colspan="6" class="text-right">Totals:</td>
                <td class="text-right">₹<?php echo number_format($tot_orig, 2); ?></td>
                <td class="text-right" style="color: #27ae60;">₹<?php echo number_format($tot_avail, 2); ?></td>
                <td colspan="6"></td>
            </tr>
            <?php
        } else {
            ?>
            <tr>
                <td colspan="14" class="text-center" style="padding: 15px;">NO RECORDS FOUND.</td>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
    <?php
}

$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('FD_Register_Report.pdf', 'I');
exit;