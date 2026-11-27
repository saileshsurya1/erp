<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if (isset($_POST['history'])) {
    $customer = intval($_POST['history']);

    // Fetch latest customer credit limit
    $Debitor_cr_fet = "SELECT id, cust_id, cust_amount, fromdt, todt_Expdt FROM ddcrm_credit_lmt_cust WHERE cust_id = '$customer' ORDER BY id DESC LIMIT 1";

    $Debitor_res_cred = mysqli_query($con, $Debitor_cr_fet);
    if (!$Debitor_res_cred || mysqli_num_rows($Debitor_res_cred) == 0) {
      ?>
      <div class="modal-header">
        <h4 class="modal-title">Debitor Credit Limit Details</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="alert alert-warning">Credit limit details not found.</div>
      </div>
      <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
      <?php
      exit;
    }

    $Debitor_credit = mysqli_fetch_assoc($Debitor_res_cred);
    $creditLimitId = $Debitor_credit['id'];

    // Fetch customer details
    $Debitor_sql = "SELECT companynm, gstin FROM fin_customers  WHERE id = '{$Debitor_credit['cust_id']}'";

    $Debitor_res = mysqli_query($con, $Debitor_sql);
    $Debitor = mysqli_fetch_assoc($Debitor_res);

    // Fetch approval history
    $history_sql = "SELECT h.*, e.fullname AS approved_name FROM ddcrm_credit_lmt_cust_history h LEFT JOIN mstr_emp e  ON h.approve_by = e.id WHERE h.rel_id = '$creditLimitId' ORDER BY h.id ASC";
    $history_query = mysqli_query($con, $history_sql);
    ?>

    <div class="modal-body">

        <div style="border:1px solid #ddd; border-radius:4px;">
            <div class="bg-success" style="color:#3c763d;padding:10px 15px;font-size:16px;font-weight:bold;">Debitor Details</div>
            <div style="padding:15px;">
                <div class="row">
                    <div class="col-md-4">
                        <strong>Debitor Name</strong><br>
                        <?php echo htmlspecialchars($Debitor['companynm']); ?>
                    </div>            
                    <div class="col-md-4">
                        <strong>Credit Limit</strong><br> ₹ <?php echo number_format($Debitor_credit['cust_amount'],2); ?>
                    </div>
                </div>
            </div>
            <div style="background:#f5f5f5;border-top:1px solid #ddd;border-bottom:1px solid #ddd;padding:10px 15px;font-size:16px;font-weight:bold;"> Approval History</div>
            <div style="padding:15px;">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="60">Sl No</th>
                            <th>Status</th>
                            <th>Approved By</th>
                            <th>Date</th>
                            <th>Message / Instruction</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($history_query) > 0) {
                            $sl = 1;
                            while ($row = mysqli_fetch_assoc($history_query)) {
                        ?>
                        <tr>
                            <td><?php echo $sl++; ?></td>
                            <td><?php echo htmlspecialchars($row['sts_remark']); ?></td>
                            <td><?php echo htmlspecialchars($row['approved_name']); ?></td>
                            <td><?php echo !empty($row['approve_date']) ? date('d-m-Y', strtotime($row['approve_date'])) : '-'; ?></td>
                            <td><?php echo nl2br(htmlspecialchars($row['dtlmsg'])); ?></td>
                        </tr>
                        <?php
                            }
                        } else {
                            echo '<tr>
                                    <td colspan="5" class="text-center text-danger">
                                        No approval history found.
                                    </td>
                                </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php
}
?>