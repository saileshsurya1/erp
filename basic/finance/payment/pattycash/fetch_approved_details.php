<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

$account = mysqli_real_escape_string($con, $_POST['account_id']);

$sql = "SELECT 
    req_amount,
    utr_no,
    created_on,
    created_by,unique_id,
    remark,
    patty_maxlimit
FROM fin_patty_cash_request
WHERE patty_acc_number = '$account'
  AND patty_pay_appr_status = '1'
ORDER BY id DESC";

$res = mysqli_query($con, $sql);

if (mysqli_num_rows($res) == 0) {
    echo '<p class="text-center text-muted">No in-process records found</p>';
    exit;
}
?>

<table class="table table-bordered table-sm">
  <thead class="bg-success">
    <tr>
      <th>Sl.No</th>
      <th>Request No</th>
      <th>Request By</th>
      <th>Request Date</th>
      <th>Remark</th>
      <th>Request Amount</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; while($row=mysqli_fetch_assoc($res)) { 
      $totalAmount += (float)$row['req_amount'];?>
      <tr>
        <td><?= $i++; ?></td>
        <td><?= htmlspecialchars($row['unique_id']); ?></td>  
        <td><?= getAllemployeedetails($con, $row['created_by']) ?: 'Not Available'; ?></td>
        <td><?= date('d-m-Y H:i:s', strtotime($row['created_on'])); ?></td> 
        <td><?= htmlspecialchars($row['remark']); ?></td>      
        <td class="text-primary font-weight-bold">₹<?= number_format($row['req_amount'],2); ?></td>       
      </tr>
    <?php } ?>
  </tbody>
  <!-- TOTAL ROW -->
  <tfoot>
    <tr style="background-color:#f2f3f5;font-weight:600;">
      <td colspan="5" class="text-right">Total</td>
      <td class="text-left text-dark">₹<?= number_format($totalAmount, 2); ?></td>
    </tr>
  </tfoot>
</table>
