<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/vendor/autoload.php');

if (session_id() == '') {
    session_start();
}

$trx_id = intval($_GET['id'] ?? 0);
if ($trx_id <= 0) {
    die("Invalid Transaction ID");
}

$trx_query = mysqli_query($con, "SELECT t.*, f.fd_no as parent_fd_no, f.fd_amt as orig_fd_amt, f.remaingfd_amt as current_avail_principal, f.accntno, f.fd_banknm, f.bank_ifsc, f.fd_date, f.fdexpr_date, f.orgnist, o.organisation, m.fullname as raised_by_name 
    FROM fin_fd_transactions t 
    INNER JOIN fin_fddtls f ON f.id = t.parent_fd_id 
    LEFT JOIN prj_organisation o ON o.id = f.orgnist 
    LEFT JOIN mstr_emp m ON m.id = t.created_by 
    WHERE t.id = '$trx_id'");
$trx = mysqli_fetch_object($trx_query);
if (!$trx) {
    die("Transaction record not found");
}

$st_name = 'Pending';
if ($trx->status == 1) $st_name = 'Approved';
elseif ($trx->status == 6) $st_name = 'Rejected';
elseif ($trx->status == 4) $st_name = 'Hold';
elseif ($trx->status == 3) $st_name = 'Recheck';

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'margin_left' => 12,
    'margin_right' => 12,
    'margin_top' => 12,
    'margin_bottom' => 12,
]);
$mpdf->SetTitle('FD ' . $trx->trans_type . ' Voucher - ' . ($trx->trans_code ?? ('TRX-' . $trx->id)));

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
</style>

<table class="header-table">
    <tr>
        <td style="width: 70%;">
            <h2 style="color:#2c3e50;">SURYAM GROUP</h2>
            <h4 style="color:#555; margin-top:3px;">FD <?php echo htmlspecialchars($trx->trans_type); ?> Voucher (<?php echo ($trx->is_partial == 1) ? 'Partial' : 'Full'; ?>)</h4>
        </td>
        <td style="width: 30%; text-align: right;">
            <p style="margin:0;"><b>Voucher No:</b> <span class="font-bold"><?php echo htmlspecialchars($trx->trans_code ?? ('TRX-' . $trx->id)); ?></span></p>
            <p style="margin:0;"><b>Date:</b> <?php echo date('d-m-Y H:i', strtotime($trx->created_on)); ?></p>
            <p style="margin:0;"><b>Status:</b> <span class="font-bold"><?php echo $st_name; ?></span></p>
        </td>
    </tr>
</table>

<div class="section-title">1. PARENT FIXED DEPOSIT DETAILS</div>
<table>
    <tr>
        <td style="width: 25%; font-weight: bold; background-color: #f8f9fa;">Parent FD Number</td>
        <td style="width: 25%; font-weight: bold;"><?php echo htmlspecialchars($trx->parent_fd_no); ?></td>
        <td style="width: 25%; font-weight: bold; background-color: #f8f9fa;">Organisation</td>
        <td style="width: 25%;"><?php echo htmlspecialchars($trx->organisation ?? 'N/A'); ?></td>
    </tr>
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa;">Bank Name</td>
        <td><?php echo htmlspecialchars($trx->fd_banknm); ?></td>
        <td style="font-weight: bold; background-color: #f8f9fa;">Account Number</td>
        <td><?php echo htmlspecialchars($trx->accntno); ?></td>
    </tr>
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa;">Bank IFSC</td>
        <td><?php echo htmlspecialchars($trx->bank_ifsc); ?></td>
        <td style="font-weight: bold; background-color: #f8f9fa;">FD Tenure / Dates</td>
        <td><?php echo date('d-m-Y', strtotime($trx->fd_date)); ?> to <?php echo date('d-m-Y', strtotime($trx->fdexpr_date)); ?></td>
    </tr>
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa;">Original FD Amount</td>
        <td style="font-weight: bold;">₹<?php echo number_format($trx->orig_fd_amt, 2); ?></td>
        <td style="font-weight: bold; background-color: #f8f9fa; color: #27ae60;">Available Principal Balance</td>
        <td style="font-weight: bold; color: #27ae60;">₹<?php echo number_format($trx->current_avail_principal, 2); ?></td>
    </tr>
</table>

<div class="section-title">2. TRANSACTION SPECIFICATION & CALCULATION BREAKDOWN</div>
<table>
    <tr>
        <td style="width: 25%; font-weight: bold; background-color: #f8f9fa;">Transaction Type</td>
        <td style="width: 25%; font-weight: bold;"><?php echo htmlspecialchars($trx->trans_type); ?> (<?php echo ($trx->is_partial == 1) ? 'Partial' : 'Full'; ?>)</td>
        <td style="width: 25%; font-weight: bold; background-color: #f8f9fa;">Adjustment Mode</td>
        <td style="width: 25%;"><?php echo ($trx->interest_adjustment == 'cancellation_amount') ? 'Against Cancellation Amt' : 'Against Balance Amt'; ?></td>
    </tr>
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa;">Proposed Principal Deduction</td>
        <td style="font-weight: bold; color: #c0392b;">₹<?php echo number_format($trx->requested_principal, 2); ?></td>
        <td style="font-weight: bold; background-color: #f8f9fa;">Interest Received</td>
        <td style="font-weight: bold; color: #2980b9;">₹<?php echo number_format($trx->interest_received, 2); ?></td>
    </tr>
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa; color: #27ae60; font-size: 10px;">Total Settlement Amount</td>
        <td style="font-weight: bold; color: #27ae60; font-size: 10px;">₹<?php echo number_format($trx->total_settlement_amt, 2); ?></td>
        <td style="font-weight: bold; background-color: #f8f9fa;">Balance After Approval</td>
        <td style="font-weight: bold;">₹<?php echo number_format($trx->balance_after_approval, 2); ?></td>
    </tr>
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa;">Payment / Cheque / Ref No</td>
        <td><?php echo htmlspecialchars($trx->payment_reference ?? 'N/A'); ?></td>
        <td style="font-weight: bold; background-color: #f8f9fa;">Raised By</td>
        <td><?php echo htmlspecialchars($trx->raised_by_name ?? 'User'); ?> (<?php echo date('d-m-Y H:i', strtotime($trx->created_on)); ?>)</td>
    </tr>
    <tr>
        <td style="font-weight: bold; background-color: #f8f9fa;">Reason / Remarks</td>
        <td colspan="3"><?php echo htmlspecialchars($trx->reason); ?></td>
    </tr>
</table>

<div class="section-title">3. APPROVAL WORKFLOW & AUDIT TRAIL</div>
<table>
    <thead>
        <tr>
            <th style="width: 20px; text-align:center;">#</th>
            <th>Remark / Action</th>
            <th>Action By</th>
            <th>Message / Comments</th>
            <th style="text-align:center;">Date & Time</th>
            <th style="text-align:center;">IP Address</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $msg_qry = mysqli_query($con, "SELECT h.*, e.fullname 
        FROM fin_fd_trans_enquiry_msgs h 
        LEFT JOIN mstr_emp e ON e.id = h.created_by 
        WHERE h.trans_id = '$trx_id' 
        ORDER BY h.id ASC");
    if ($msg_qry && mysqli_num_rows($msg_qry) > 0) {
        $mi = 1;
        while ($msg = mysqli_fetch_object($msg_qry)) {
            ?>
            <tr>
                <td class="text-center"><?php echo $mi++; ?></td>
                <td class="font-bold"><?php echo htmlspecialchars($msg->remark); ?></td>
                <td><?php echo htmlspecialchars($msg->fullname ?? 'System'); ?></td>
                <td><?php echo htmlspecialchars($msg->message); ?></td>
                <td class="text-center"><?php echo date('d-m-Y H:i', strtotime($msg->created_on)); ?></td>
                <td class="text-center"><?php echo htmlspecialchars($msg->ip_address); ?></td>
            </tr>
            <?php
        }
    } else {
        ?>
        <tr>
            <td colspan="6" class="text-center" style="padding: 10px; color: #777;">No workflow actions recorded yet.</td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('FD_Transaction_' . ($trx->trans_code ?? $trx->id) . '.pdf', 'I');
exit;