<?php include("../../../config.php");
require_once('../../../auth.php'); ?>

<?php
if (isset($_GET['request_num'])) {
    $request_num = mysqli_real_escape_string($con, $_GET['request_num']);
    $sql = "SELECT
            x.id AS transfer_id,
            x.request_num,
            x.transfer_amt,          
            df.org_id AS from_org_id, 
            df.acc_name_id AS from_acc_id, 
            df.prjId AS from_prj_id, 
            df.subprjId AS from_subpr_id, 
            df.bank_name_id AS from_bank_id,           
            from_acc.accnm AS from_acc_number,
            from_prj.pname AS from_project,
            from_subprj.spname AS from_sub_project,
            from_org.organisation AS from_organisation,
            from_bank.bnkname AS from_bank,    

            to_prj.pname AS to_project,
            to_subprj.spname AS to_sub_project,
            to_org.organisation AS to_organisation,
            to_bank.bnkname AS to_bank,
            to_acc.accnm AS to_acc_number,           
            dt.org_id AS to_org_id, 
            dt.acc_name_id AS to_acc_id, 
            dt.prjId AS to_prj_id, 
            dt.subprjId AS to_subpr_id, 
            dt.bank_name_id AS to_bank_id

            FROM internal_fund_transfer x
            INNER JOIN internal_fund_transfer_details df ON x.id = df.parent_id AND df.type = 'FROM'
            INNER JOIN internal_fund_transfer_details dt ON x.id = dt.parent_id AND dt.type = 'TO'
            LEFT JOIN prj_project from_prj ON df.prjId = from_prj.id
            LEFT JOIN prj_subproject from_subprj ON df.subprjId = from_subprj.id
            LEFT JOIN prj_organisation from_org ON df.org_id = from_org.id
            LEFT JOIN fin_bank from_bank ON df.bank_name_id = from_bank.id

            LEFT JOIN fin_bankaccount from_acc ON df.acc_name_id = from_acc.id
            LEFT JOIN prj_project to_prj ON dt.prjId = to_prj.id
            LEFT JOIN prj_subproject to_subprj ON dt.subprjId = to_subprj.id
            LEFT JOIN prj_organisation to_org ON dt.org_id = to_org.id
            LEFT JOIN fin_bank to_bank ON dt.bank_name_id = to_bank.id

            LEFT JOIN fin_bankaccount to_acc ON dt.acc_name_id = to_acc.id
            WHERE x.request_num = '$request_num' AND x.approval_status = '1'LIMIT 1";

    $result = mysqli_query($con, $sql);
    $data = mysqli_fetch_assoc($result);
    if ($data) {

      if (isset($_GET['pay_orgnstn'])) {
          $pay_orgnstn = $_GET['pay_orgnstn'];
          $paidamt     = $_GET['paidamt'];
          $bankaccdi   = $_GET['bankaccdi'];
      }
    ?>
<link rel="stylesheet" href="banktr_pay_assign/banktransfer.css">
<div class="bank-transfer-container">
  <!-- MAIN HEADING -->
  <h4 class="bank-transfer-header">Bank Transfer / Internal Fund Transfer</h4>
  <!-- ================= FROM ================= -->
  <div class="transfer-section" style="border-top: none; margin-top: 0;">
    <h5 class="transfer-section-title"> From</h5>
    <div class="row">
      <!-- FROM PROJECT -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>From Project</label>
          <input type="text" class="form-control" id="from_project" value="<?php echo htmlspecialchars($data['from_project'] ?? ''); ?>" readonly>
          <input type="hidden" name="from_project" id="hidden_from_project" value="<?php echo htmlspecialchars($data['from_prj_id'] ?? ''); ?>">
        </div>
      </div>

      <!-- FROM SUB PROJECT -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>From Sub Project</label>
          <input type="text" class="form-control" id="from_sub_project" value="<?php echo htmlspecialchars($data['from_sub_project'] ?? ''); ?>" readonly>         
          <input type="hidden" name="from_sub_project" id="hidden_from_sub_project" value="<?php echo htmlspecialchars($data['from_subpr_id'] ?? ''); ?>">
        </div>
      </div>

      <!-- FROM ORGANIZATION -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>From Organization</label>
          <input type="text" class="form-control" id="from_organization" value="<?php echo htmlspecialchars($data['from_organisation'] ?? ''); ?>" readonly>
          <input type="hidden" name="from_org_id" id="from_org_id" value="<?php echo htmlspecialchars($data['from_org_id'] ?? ''); ?>">
        </div>
      </div>

      <!-- FROM BANK -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>From Bank</label>
          <input type="text" class="form-control"  id="from_bank" value="<?php echo htmlspecialchars($data['from_bank'] ?? ''); ?>" readonly>
          <input type="hidden" name="from_bankname" id="hidden_from_bankname" value="<?php echo htmlspecialchars($data['from_bank_id'] ?? ''); ?>">
        </div>
      </div>

      <!-- FROM BANK ACCOUNT -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>From Bank Account</label>
          <input type="text"class="form-control" id="from_bank_account" value="<?php echo htmlspecialchars($data['from_acc_number'] ?? ''); ?>" readonly>
          <input type="hidden" name="from_bank_account" id="hidden_from_bank_account" value="<?php echo htmlspecialchars($data['from_acc_id'] ?? ''); ?>">
        </div>
      </div>
    </div>
  </div>

  <!-- ================= TO ================= -->
  <div class="transfer-section">
    <h5 class="transfer-section-title">To</h5>
    <div class="row">
      <!-- TO PROJECT -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>To Project</label>
          <input type="text" class="form-control" name="to_project" id="to_project" value="<?php echo htmlspecialchars($data['to_project'] ?? ''); ?>" readonly>
          <input type="hidden" name="to_project" id="hidden_to_project" value="<?php echo htmlspecialchars($data['to_prj_id'] ?? ''); ?>">
        </div>
      </div>

      <!-- TO SUB PROJECT -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>To Sub Project</label>
          <input type="text" class="form-control" name="to_sub_project" id="to_sub_project" value="<?php echo htmlspecialchars($data['to_sub_project'] ?? ''); ?>" readonly>
          <input type="hidden" name="to_sub_project" id="hidden_to_sub_project" value="<?php echo htmlspecialchars($data['to_subpr_id'] ?? ''); ?>">
        </div>
      </div>

      <!-- TO ORGANIZATION -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>To Organization</label>
          <input type="text" class="form-control"  id="to_organization" value="<?php echo htmlspecialchars($data['to_organisation'] ?? ''); ?>" readonly>
          <input type="hidden" name="to_org" id="hidden_to_org" value="<?php echo htmlspecialchars($data['to_org_id'] ?? ''); ?>">
        </div>
      </div>

      <!-- TO BANK -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>To Bank</label>
          <input type="text" class="form-control"  id="to_bank" value="<?php echo htmlspecialchars($data['to_bank'] ?? ''); ?>" readonly>
          <input type="hidden" name="to_bankname" id="hidden_to_bankname" value="<?php echo htmlspecialchars($data['to_bank_id'] ?? ''); ?>">
        </div>
      </div>

      <!-- TO BANK ACCOUNT -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>To Bank Account</label>
          <input type="text" class="form-control"  id="to_bank_account" value="<?php echo htmlspecialchars($data['to_acc_number'] ?? ''); ?>" readonly>
          <input type="hidden" name="to_bank_account" id="hidden_to_bank_account" value="<?php echo htmlspecialchars($data['to_acc_id'] ?? ''); ?>">
        </div>
      </div>
    </div>
  </div>
  <!-- ================= TRANSFER DETAILS ================= -->
  <div class="transfer-section">
    <h5 class="transfer-section-title">Transfer Details</h5>
    <div class="row">
      <!-- TRANSFER AMOUNT -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>Transfer Amount <span style="color:red;">*</span></label>
          <div class="input-group">
            <span class="input-group-addon">₹</span>
            <input type="text" class="form-control" name="transfer_amount" id="transfer_amount" value="<?php echo htmlspecialchars($data['transfer_amt'] ?? ''); ?>" readonly>
          </div>
        </div>
      </div>

      <!-- ATTACHMENT -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>Attachment</label>
          <input type="file" name="bnktrn_attachment" id="bnktrn_attachment" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
          <small class="text-muted">Allowed: PDF, JPG, JPEG, PNG (Max 5MB)</small>
        </div>
      </div>

      <!-- REMARKS -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>Remarks <span style="color:red;">*</span></label>
          <textarea class="form-control" name="bnktrn_remarks" id="bnktrn_remarks" rows="2"></textarea>
        </div>
      </div>
      
    </div>
  </div>
  <!-- ================= OTHER DETAILS ================= -->
  <div class="transfer-section">
    <h5 class="transfer-section-title">Other Details</h5>
    <div class="row">
      <!-- OTHER CHARGES REASON -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>Other Charges Reason</label>
          <select class="form-control select2" name="other_charges_reason" id="othres">
            <option value="">Select Reason</option>
            <?php
            $other_charges_query = "SELECT id, subtypenm FROM fin_grouping_subtype WHERE lnkwith LIKE '%Indivisual%'";
            $other_charges_result = mysqli_query($con,$other_charges_query);
            while ($row = mysqli_fetch_assoc($other_charges_result)) {
            ?>
            <option value="<?php echo htmlspecialchars($row['id']); ?>">
                <?php echo htmlspecialchars($row['subtypenm']); ?>
            </option>
            <?php
            }
            ?>
          </select>
        </div>
      </div>
      <!-- OTHER CHARGES AMOUNT -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>Other Charges Amount</label>
          <div class="input-group">
            <span class="input-group-addon">₹</span>
            <input type="number" step="0.01" class="form-control" name="other_charges_amount" id="oth_amount" placeholder="0.00">
          </div>
        </div>
      </div>
      <!-- TOTAL REQUESTED AMOUNT -->
      <div class="col-lg-3 col-md-6">
        <div class="form-group">
          <label>Total Requested Amount</label>
          <div class="input-group">
            <span class="input-group-addon">₹</span>
            <input type="text" class="form-control" name="total_requested_amount" id="total_requested_amount" value="<?php echo htmlspecialchars($data['transfer_amt'] ?? ''); ?>" readonly>
          </div>
        </div>
        <input type="hidden" name="request_num" id="request_num" value="<?php echo htmlspecialchars($data['request_num'] ?? ''); ?>">
        <input type="hidden" name="request_id" id="request_id" value="<?php echo htmlspecialchars($data['transfer_id'] ?? ''); ?>">
      </div>
    </div>
  </div>
</div>
<?php
  } else {
    echo "<div class='alert alert-danger' style='text-align:center;'>No details found for Request No: <b>$request_num</b></div>";
  }
}
?>
<script>
$(document).ready(function () {
    $('#othres').select2({
        width: '100%',
        placeholder: 'Select Reason',
        allowClear: true
    });
});

document.getElementById('oth_amount').addEventListener('input', function() {
  var baseAmount = parseFloat(<?php echo json_encode($data['transfer_amt'] ?? 0); ?>) || 0;
  var otherCharge = parseFloat(this.value) || 0;
  document.getElementById('total_requested_amount').value = (baseAmount + otherCharge).toFixed(2);
});
</script>