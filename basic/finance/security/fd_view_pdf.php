<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/vendor/autoload.php');

if (session_id() == '') {
    session_start();
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("Invalid FD ID");
}

$sql_fetch = mysqli_query($con, "SELECT f.*, p.organisation, m.fullname as creator_name 
    FROM fin_fddtls f 
    LEFT JOIN prj_organisation p ON p.id = f.orgnist 
    LEFT JOIN mstr_emp m ON m.id = f.created_by 
    WHERE f.id = '$id'");
$fetch = mysqli_fetch_object($sql_fetch);
if (!$fetch) {
    die("FD record not found");
}

// sailesh start 25-09-2026
$tot_approved_deductions = 0;
$tot_interest_to_bal = 0;
$calc_qry = mysqli_query($con, "SELECT 
    SUM(requested_principal) as tot_approved, 
    SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
    FROM fin_fd_transactions WHERE parent_fd_id = '$id' AND status = 1");
if ($calc_row = mysqli_fetch_object($calc_qry)) {
    $tot_approved_deductions = floatval($calc_row->tot_approved);
    $tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
}
$avail_principal = floatval($fetch->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
if (isset($fetch->remaingfd_amt) && $fetch->remaingfd_amt !== null && $fetch->remaingfd_amt !== '' && $fetch->remaingfd_amt != 0) {
    $avail_principal = floatval($fetch->remaingfd_amt);
}
$unique_code = !empty($fetch->unique_fd_id) ? $fetch->unique_fd_id : ('FD/' . $fetch->id);
// 25-09-2026 end

$stat_name = 'Pending';
if ($fetch->status == 1) $stat_name = 'Approved';
elseif ($fetch->status == 6) $stat_name = 'Rejected';
elseif ($fetch->status == 4) $stat_name = 'Hold';
elseif ($fetch->status == 3) $stat_name = 'Recheck';
elseif ($fetch->status == 9) $stat_name = 'Cancelled';
elseif ($fetch->status == 5) $stat_name = 'Encashed';

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'margin_left' => 10,
    'margin_right' => 10,
    'margin_top' => 12,
    'margin_bottom' => 12,
]);
$mpdf->SetTitle('FD Details - ' . $fetch->fd_no);

ob_start();
?>
<style>
    body { font-family: sans-serif; font-size: 10px; color: #333; }
    h2, h3, h4 { margin: 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 6px; }
    th { background-color: #2c3e50; color: #ffffff; padding: 5px 6px; font-size: 9px; text-align: left; border: 1px solid #ccc; }
    td { padding: 4px 6px; font-size: 9px; border: 1px solid #ccc; vertical-align: top; }
    .header-table { border: none; margin-bottom: 12px; }
    .header-table td { border: none; padding: 2px; }
    .section-title { background-color: #e9ecef; font-weight: bold; font-size: 10px; padding: 5px; margin-top: 10px; border-left: 4px solid #2c3e50; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .font-bold { font-weight: bold; }
    .badge { padding: 2px 5px; border-radius: 3px; font-size: 8px; font-weight: bold; }
    .badge-success { background-color: #28a745; color: #fff; }
    .badge-warning { background-color: #ffc107; color: #000; }
    .badge-danger { background-color: #dc3545; color: #fff; }
    .badge-info { background-color: #17a2b8; color: #fff; }
</style>

<table class="header-table">
    <tr>
        <td style="width: 70%;">
            <h2 style="color:#2c3e50;">SURYAM GROUP</h2>
            <h4 style="color:#555; margin-top:3px;">Fixed Deposit Details Voucher</h4>
        </td>
        <td style="width: 30%; text-align: right;">
            <p style="margin:0;"><b>Printed:</b> <?php echo date('d-m-Y H:i'); ?></p>
            <p style="margin:0;"><b>User:</b> <?php echo htmlspecialchars($_SESSION['ERP_SESS_FULLNAME'] ?? 'User'); ?></p>
            <p style="margin:0;"><b>Status:</b> <span class="font-bold"><?php echo $stat_name; ?></span></p>
        </td>
    </tr>
</table>

<div class="section-title">1. BASIC FD INFORMATION</div>
<table>
    <!-- sailesh start 25-09-2026 -->
    <tr>
        <td style="width: 25%; font-weight: bold; background-color: #f8f9fa;">Unique FD ID</td>
        <td style="width: 25%; font-weight: bold; color: #2c3e50;"><?php echo htmlspecialchars($unique_code); ?></td>
        <td style="width: 25%; font-weight: bold; background-color: #f8f9fa;">FD Number</td>
        <td style="width: 25%; font-weight: bold;"><?php echo htmlspecialchars($fetch->fd_no); ?></td>
    </tr>
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa;">Organisation</td>
        <td colspan="3"><?php echo htmlspecialchars($fetch->organisation ?? 'N/A'); ?></td>
    </tr>
    <!-- 25-09-2026 end -->
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa;">FD Date</td>
        <td><?php echo date('d-m-Y', strtotime($fetch->fd_date)); ?></td>
        <td style="font-weight: bold; background-color: #f8f9fa;">Maturity / Expiry Date</td>
        <td><?php echo date('d-m-Y', strtotime($fetch->fdexpr_date)); ?></td>
    </tr>
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa;">Bank Name</td>
        <td><?php echo htmlspecialchars($fetch->fd_banknm); ?></td>
        <td style="font-weight: bold; background-color: #f8f9fa;">Account Number</td>
        <td><?php echo htmlspecialchars($fetch->accntno); ?></td>
    </tr>
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa;">Bank IFSC</td>
        <td><?php echo htmlspecialchars($fetch->bank_ifsc); ?></td>
        <td style="font-weight: bold; background-color: #f8f9fa;">CIF / CRN No</td>
        <td><?php echo htmlspecialchars($fetch->ciforcrn_no); ?></td>
    </tr>
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa;">Tenure (Days)</td>
        <td><?php echo htmlspecialchars($fetch->fd_days); ?> Days</td>
        <td style="font-weight: bold; background-color: #f8f9fa;">Auto Renew</td>
        <td><?php echo htmlspecialchars($fetch->autornw_fd); ?></td>
    </tr>
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa;">Lien</td>
        <td><?php echo htmlspecialchars($fetch->fd_lien); ?></td>
        <td style="font-weight: bold; background-color: #f8f9fa;">Raised By</td>
        <td><?php echo htmlspecialchars($fetch->creator_name ?? 'N/A'); ?></td>
    </tr>
</table>

<div class="section-title">2. FINANCIAL & PRINCIPAL DETAILS</div>
<table>
    <tr>
        <td style="width: 25%; font-weight: bold; background-color: #f8f9fa;">Original Principal Amount</td>
        <td style="width: 25%; font-weight: bold;">₹<?php echo number_format($fetch->fd_amt, 2); ?></td>
        <td style="width: 25%; font-weight: bold; background-color: #f8f9fa; color: #27ae60;">Current Available Principal</td>
        <td style="width: 25%; font-weight: bold; color: #27ae60;">₹<?php echo number_format($avail_principal, 2); ?></td>
    </tr>
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa;">Annual Rate of Interest</td>
        <td><?php echo htmlspecialchars($fetch->fb_rateint); ?> %</td>
        <td style="font-weight: bold; background-color: #f8f9fa;">Interest Credit Frequency</td>
        <td><?php echo htmlspecialchars($fetch->instcrdfq); ?></td>
    </tr>
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa;">Maturity Amount</td>
        <td>₹<?php echo number_format(floatval($fetch->matr_amt), 2); ?></td>
        <td style="font-weight: bold; background-color: #f8f9fa;">Total Deductions to Date</td>
        <td style="color: #c0392b; font-weight: bold;">₹<?php echo number_format(floatval($fetch->fd_amt) - $avail_principal, 2); ?></td>
    </tr>
</table>

<div class="section-title">3. PARTIAL / FULL CANCELLATION & ENCASHMENT TRAIL</div>
<table>
    <thead>
        <tr>
            <th style="width: 20px; text-align:center;">#</th>
            <th>Trans Code</th>
            <th>Type</th>
            <th style="text-align:right;">Principal Deducted</th>
            <th style="text-align:right;">Interest Received</th>
            <th>Adj Mode</th>
            <!-- sailesh start 25-09-2026 -->
            <th>Other Charges</th>
            <!-- 25-09-2026 end -->
            <th style="text-align:right;">Total Settlement</th>
            <th>Cheque / Ref No</th>
            <th>Reason</th>
            <th style="text-align:center;">Status</th>
            <th style="text-align:center;">Date</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $trx_qry = mysqli_query($con, "SELECT t.*, m.fullname as raised_by_name 
        FROM fin_fd_transactions t 
        LEFT JOIN mstr_emp m ON m.id = t.created_by 
        WHERE t.parent_fd_id = '$id' 
        ORDER BY t.id ASC");
    if ($trx_qry && mysqli_num_rows($trx_qry) > 0) {
        $ti = 1;
        $tot_ded = 0;
        $tot_int = 0;
        $tot_settle = 0;
        while ($t = mysqli_fetch_object($trx_qry)) {
            $t_st = 'Pending';
            if ($t->status == 1) {
                $t_st = 'Approved';
                $tot_ded += floatval($t->requested_principal);
                $tot_int += floatval($t->interest_received);
                $tot_settle += floatval($t->total_settlement_amt);
            } elseif ($t->status == 6) $t_st = 'Rejected';
            elseif ($t->status == 4) $t_st = 'Hold';
            elseif ($t->status == 3) $t_st = 'Recheck';
            ?>
            <tr>
                <td class="text-center"><?php echo $ti++; ?></td>
                <td class="font-bold"><?php echo htmlspecialchars($t->trans_code ?? ('TRX-' . $t->id)); ?></td>
                <td><?php echo htmlspecialchars($t->trans_type); ?> (<?php echo ($t->is_partial == 1) ? 'Partial' : 'Full'; ?>)</td>
                <td class="text-right">₹<?php echo number_format($t->requested_principal, 2); ?></td>
                <td class="text-right">₹<?php echo number_format($t->interest_received, 2); ?></td>
                <td><?php echo ($t->interest_adjustment == 'cancellation_amount') ? 'Cancellation Amt' : 'Balance Amt'; ?></td>
                <!-- sailesh start 25-09-2026 -->
                <td><?php 
                    $ochg_name = '-';
                    if (!empty($t->other_charges)) {
                        $ochg_res = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE id = '".intval($t->other_charges)."'");
                        if ($ochg_row = mysqli_fetch_object($ochg_res)) {
                            $ochg_name = $ochg_row->subtypenm;
                        }
                    }
                    echo htmlspecialchars($ochg_name);
                ?></td>
                <!-- 25-09-2026 end -->
                <td class="text-right font-bold">₹<?php echo number_format($t->total_settlement_amt, 2); ?></td>
                <td><?php echo htmlspecialchars($t->payment_reference ?? 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($t->reason); ?></td>
                <td class="text-center font-bold"><?php echo $t_st; ?></td>
                <td class="text-center"><?php echo date('d-m-Y', strtotime($t->created_on)); ?></td>
            </tr>
            <?php
        }
        ?>
        <tr style="background-color: #f2f2f2; font-weight: bold;">
            <td colspan="3" class="text-right">Approved Totals:</td>
            <td class="text-right">₹<?php echo number_format($tot_ded, 2); ?></td>
            <td class="text-right">₹<?php echo number_format($tot_int, 2); ?></td>
            <td></td>
            <!-- sailesh start 25-09-2026 -->
            <td></td>
            <!-- 25-09-2026 end -->
            <td class="text-right">₹<?php echo number_format($tot_settle, 2); ?></td>
            <td colspan="4"></td>
        </tr>
        <?php
    } else {
        ?>
        <tr>
            <td colspan="12" class="text-center" style="padding: 10px; color: #777;">No cancellation or encashment transactions recorded for this FD.</td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>

<div class="section-title">4. FD APPROVAL WORKFLOW HISTORY</div>
<table>
    <thead>
        <tr>
            <th style="width: 20px; text-align:center;">#</th>
            <th>Remark / Action</th>
            <th>Action By</th>
            <th>Comments / Message</th>
            <th style="text-align:center;">Date & Time</th>
            <th style="text-align:center;">IP Address</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $h_qry = mysqli_query($con, "SELECT h.*, m.fullname 
        FROM fin_fd_enquiry_msgs h 
        LEFT JOIN mstr_emp m ON m.id = h.created_by 
        WHERE h.fd_id = '$id' 
        ORDER BY h.id ASC");
    if ($h_qry && mysqli_num_rows($h_qry) > 0) {
        $hi = 1;
        while ($h = mysqli_fetch_object($h_qry)) {
            ?>
            <tr>
                <td class="text-center"><?php echo $hi++; ?></td>
                <td class="font-bold"><?php echo htmlspecialchars($h->remark); ?></td>
                <td><?php echo htmlspecialchars($h->fullname ?? 'System'); ?></td>
                <td><?php echo htmlspecialchars($h->message); ?></td>
                <td class="text-center"><?php echo date('d-m-Y H:i', strtotime($h->created_on)); ?></td>
                <td class="text-center"><?php echo htmlspecialchars($h->ip_address); ?></td>
            </tr>
            <?php
        }
    } else {
        ?>
        <tr>
            <td colspan="6" class="text-center" style="padding: 10px; color: #777;">No workflow history recorded.</td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('FD_Details_' . $fetch->fd_no . '.pdf', 'I');
exit;