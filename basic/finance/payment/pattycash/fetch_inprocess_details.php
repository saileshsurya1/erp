<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

$account    = mysqli_real_escape_string($con, $_POST['account_id']);
$exclude_id = isset($_POST['exclude_id']) ? (int)$_POST['exclude_id'] : 0;

// Exclude current request in EDIT mode
$excludeSql = ($exclude_id > 0) ? " AND id != $exclude_id " : "";

/* ================= FETCH FULL DATA ================= */
$sql = "SELECT *
        FROM fin_patty_cash_request
        WHERE patty_acc_number = '$account'
          AND patty_pay_appr_status NOT IN (6)
          $excludeSql
        ORDER BY id DESC";

$res = mysqli_query($con, $sql);

if (mysqli_num_rows($res) == 0) {
    echo '<p class="text-center text-muted">No in-process records found</p>';
    exit;
}

$totalAmount = 0;

/* ================= MENU ID ================= */
$url    = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
$menuid = getMenuById($con, $url);
?>

<table class="table table-bordered table-sm">
  <thead class="bg-success text-white">
    <tr>
      <th>Sl.No</th>
      <th>Request No</th>
      <th>Request By</th>
      <th>Request Date</th>
      <th>Remark</th>
      <th>Status</th>
      <th>Pending With</th>
      <th class="text-right">Request Amount</th>
    </tr>
  </thead>

  <tbody>
  <?php
  $i = 1;
  while ($row = mysqli_fetch_object($res)) {

      $totalAmount += (float)$row->req_amount;

      /* ================= BASIC VARS ================= */
      $stat      = $row->patty_pay_appr_status;
      $stage_no  = $row->patty_pay_stageno;
      $empid     = $row->created_by;
      $deptid    = getdeptid($con, $empid);
      $req_amt   = $row->req_amount;

      /* ================= STATUS ================= */
      $status = getstatus($con,'fin_patty_cash_request_approval','patty_pay_id', $row->id,'stage_remark','appr_status');

      /* ================= PENDING WITH ================= */
      if ($stat == 1) {
          $upfetch = mysqli_fetch_object( mysqli_query(  $con,  "SELECT fullname FROM mstr_emp WHERE id = '$row->patty_pay_approve_by'"));
          $pendingWith = "Approved By " . ($upfetch->fullname);

      } else {
          $pendingWith = payliststatuswith($con,$menuid,$stage_no,$stat,$row->prj_id,$row->subprj_id,$deptid,$req_amt,$empid,'fin_patty_cash_request_approval','patty_pay_id','act_prsn','appr_status','id',$row->id,'stage_no',$row->org_id
          );
      }

      /* ================= COLOR ================= */
      $ColorOptions = [
          '0' => '--bg-clr:#fbb10f3d;--font-clr-white-rglr:#cf8e09',
          '1' => '--bg-clr:#4ee1043d;--font-clr-white-rglr:#419f0f',
          '3' => '--bg-clr:#ffbe93;--font-clr-white-rglr:#a74402',
          '6' => '--bg-clr:#f5c0cd;--font-clr-white-rglr:#ed063ed6'
      ];

      $style = isset($ColorOptions[$stat])
              ? $ColorOptions[$stat]
              : '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff';
  ?>
    <tr>
      <td><?= $i++; ?></td>
      <td><?= htmlspecialchars($row->unique_id); ?></td>
      <td><?= getAllemployeedetails($con, $row->created_by) ?: 'Not Available'; ?></td>
      <td><?= date('d-m-Y H:i:s', strtotime($row->created_on)); ?></td>
      <td><?= htmlspecialchars($row->remark); ?></td>    
      <td><span class="badgepending" style="<?= $style ?>"><?= $status ?></span></td>
      <td><b><?= $pendingWith ?: 'Not Assigned'; ?></b></td>
      <td class="text-right text-primary font-weight-bold">
          ₹<?= number_format($row->req_amount, 2); ?>
      </td>
    </tr>
  <?php } ?>
  </tbody>

  <tfoot>
    <tr style="background-color:#f2f3f5;font-weight:600;">
      <td colspan="7" class="text-right">Total In-Process</td>
      <td class="text-right">₹<?= number_format($totalAmount, 2); ?></td>
    </tr>
  </tfoot>
</table>
