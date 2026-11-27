<?php include("../../../config.php"); ?>
<?php

    include "../../fin_loan/clsLoan.php";
   
   $objLoan = new clsLoan($con);
// Ensure the required variable is set
if (!isset($_GET['py_req_id']) ) {
    echo "<p style='color: red;'>Error: Payment Request ID is missing.</p>";
    exit;
}
if (!isset($_GET['request_num'])) {
  echo "<p style='color: red;'>Error: Payment Request number is missing.</p>";
  exit;
}else{
  $request_no = $_GET['request_num'];
  // echo $request_no;
}
?>
<?php
    $pr_id = $_GET['py_req_id'];
    $loascqr = mysqli_query($con, "SELECT * FROM fin_loan_master where id = '$pr_id'");
    $fthloas = mysqli_fetch_object($loascqr);
	$sql1 = "SELECT * FROM fin_loan_emi_details WHERE flmreffno='$fthloas->reffno'";
    $fetchemidetails = mysqli_query($con, $sql1);
    $arrEMIDatas = mysqli_fetch_object($fetchemidetails);
		
    $tenure = $arrEMIDatas->tenure;
    $emitype = $arrEMIDatas->emi_type;
    $totemi = $arrEMIDatas->noofemi;
    $intrstrate = $arrEMIDatas->intrst_rate;
    $tenure = $arrEMIDatas->tenure;
	$emi_no = $arrEMIDatas->noofemi;
    $emiamount = $arrEMIDatas->emi_amount;
    $totalinterest = $arrEMIDatas->total_interest;
    $emiaccntno = $arrEMIDatas->emi_pay_accnt;
    $emipaybank = getEMIPayBankName($con, $emiaccntno);
    $emipaymode = $arrEMIDatas->emi_paymode;
    $emistartdate = $arrEMIDatas->emi_startdate;
    $emienddate = $arrEMIDatas->emi_enddate;
    $loanamnt = $fthloas->loanamnt;
    // $bankname = $fthloas->bankname;
    $bankifsc = $fthloas->bankifsc;
    
    $bankid = $fthloas->bankname;
    if($bankid!='NA'){
        $bankname = $objLoan->getBankName($bankid);
        $bank_name = $bankname->bankname;
    }else{
        $bank_name = "NA";
    }
?>
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Loan Assignment</h4></center>
    <div class="col-lg-12">
	  <div class="col-lg-3">
		<div class="form-group">
			<label for="orga_name">Organization Name</label>
			<select class="form-control" name="loan_organization" id="loan_organization" readonly>
			<?php
				$sql1 = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE id='$fthloas->orgid'");
				$fthorg = mysqli_fetch_object($sql1);
				echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
			?>
			</select>
		</div>
	  </div>
	  <!-- Santosh | 01-09-2026 -->
	<div class="col-lg-3">
		<div class="form-group">
			<label for="loan_prj">Project Name</label>
			<select class="form-control" name="loan_prj" id="loan_prj" readonly>
				<?php
				if (!empty($fthloas->prj_id)) {
					$sql1 = mysqli_query($con, "SELECT id, pname FROM prj_project WHERE id='$fthloas->prj_id'");
					
					if ($fthprj = mysqli_fetch_object($sql1)) {
						echo "<option value='{$fthprj->id}' selected>{$fthprj->pname}</option>";
					} else {
						echo "<option value=''>Not Available</option>";
					}
				} else {
					echo "<option value=''>Not Available</option>";
				}
				?>
			</select>
      <input type="hidden" name="loan_prj" value="<?php echo htmlspecialchars($fthloas->prj_id ?? ''); ?>">
		</div>
	</div>
	<div class="col-lg-3">
		<div class="form-group">
			<label for="loan_subprj">Sub Project Name</label>
			<select class="form-control" name="loan_subprj" id="loan_subprj" readonly>
				<?php
				if (!empty($fthloas->subprj_id)) {
					$sql1 = mysqli_query($con, "SELECT id, spname FROM prj_subproject WHERE id='$fthloas->subprj_id'");
					
					if ($fthsubprj = mysqli_fetch_object($sql1)) {
						echo "<option value='{$fthsubprj->id}' selected>{$fthsubprj->spname}</option>";
					} else {
						echo "<option value=''>Not Available</option>";
					}
				} else {
					echo "<option value=''>Not Available</option>";
				}
				?>
			</select>
      <input type="hidden" name="loan_subprj" value="<?php echo htmlspecialchars($fthloas->subprj_id ?? ''); ?>">
		</div>
	</div>
	<!-- End | Santosh -->
      <div class="col-lg-3">
        <div class="form-group">
          <label for="accno">Acc No.</label>
          <input type="text" class="form-control" name="account_no" id="account_no" value="<?php echo $fthloas->loan_accntno?>" readonly>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="form-group">
          <label for="instname">Loan Ref No.</label>
          <input type="text" class="form-control" name="refno" id="refno" value="<?php echo $fthloas->reffno?>" readonly>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="form-group">
          <label for="instname">Institution Name</label>
          <?php
            $sql =  mysqli_query($con, "SELECT nbfcname FROM fin_nbfc WHERE status='1' AND id='$fthloas->nbfcname'");
            $result = mysqli_fetch_object($sql);
          ?>
          <input type="text" class="form-control" name="nbfcname" id="nbfcname"  value="<?php echo $result->nbfcname?>" readonly>
        </div>
      </div>
	  <div class="col-lg-3">
        <div class="form-group">
          <label for="interest">Interest in %</label>
          <input type="text" class="form-control" name="interest" id="interest"  value="<?php echo $intrstrate;?>" readonly>
        </div>
      </div>
	  <div class="col-lg-3">
        <div class="form-group">
          <label for="tenaure">Tenure (in years)</label>
          <input type="text" class="form-control" name="interest" id="interest"  value="<?php echo $tenure;?>" readonly>
        </div>
      </div>
	  <div class="col-lg-3">
        <div class="form-group">
          <label for="emi_no">Loan Amount</label>
          <input type="text" class="form-control" name="loan_amount" id="loan_amount"  value="<?php echo $loanamnt;?>" readonly>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="form-group">
          <label for="emi_no">Bank Name</label>
          <input type="text" class="form-control" name="interest" id="interest"  value="<?php echo $bank_name;?>" readonly>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="form-group">
          <label for="emi_no">Bank IFSC</label>
          <input type="text" class="form-control" name="interest" id="interest"  value="<?php echo $bankifsc;?>" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-12" id="tblemi" style="margin-top: 10px;">
    <?php
		function getEMIPayBankName($con, $emibankid){
			try{
				$sql = "SELECT id, bnkname, branch, accnum FROM fin_bank WHERE id='$emibankid'";
				$result = mysqli_query($con, $sql);
				if($result->num_rows > 0){
					while($data = mysqli_fetch_object($result)){
						$bankid = $data->id;
						$bankname = $data->bnkname;
						$branchname = $data->branch;
						$accntnum = $data->accnum;
						$bankDetails = $bankname.'-'.$branchname.'-'.$accntnum;
					}
					return $bankDetails;
				}
				else{
					return false;
				}
			}
			catch(Exception $ex){
				echo $ex->getMessage();
			}
		}
    
	
    ?>


        <table class="table table-bordered table-condensed">
            <tfoot>
                <tr>
                    <input type="hidden" class="form-control" name="chkamt" id="chkamt" value="">
                    <input type="hidden" class="form-control" name="demo" id="demo" value="">
                    <td style="color:blue;" align="center" colspan="1">
                        <label for="ltr_ctg_nm">Other :</label>
                    </td>
                    <td style="color:blue;"colspan="3">
                        <select class="form-control" name="other_crg_emi" id="othres">
                        <option value="">-- Select --</option>
                        <?php
                        $getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith`!=''");

                        while ($fthhd = mysqli_fetch_object($getheadqr)) {
                        echo "<option value='".$fthhd->id."'>".$fthhd->subtypenm."</option>";
                        }
                        ?>
                        </select>
                    </td>
                    
                    <td style="color:blue;">
                        <select class="form-control" name="other_chrg_adjst" id="othresAdjs">
                        <option value="">-- Select Adjustment Other Amount --</option>
                        <option value="adtn"> Addition </option>
                        <option value="minus"> Minus </option>
                        ?>
                        </select>
                    </td>
                    <td style="color:blue;" align="center">
                        <input type="text" class="form-control persum" name="other_amt_emi" id="oth_amount"  value="" placeholder="Charges">
                    </td>
                </tr>
                <tr>
                    <td style="color:blue;" align="center" colspan="1">
                    <label for="ltr_ctg_nm">Total :</label>
                    </td>
                    <td style="color:blue;" align="center">
                        <input type="text" class="form-control persum" name="total_amt" id="total_amt_emi" value="<?= $loanamnt;?>" placeholder="Total">
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
        $('#othres').select2();
        // Initially disable fields
        $('#oth_amount').prop('disabled', true);
        $('#othresAdjs').prop('disabled', true);
        // Keep the original total amount
        var baseTotal = parseFloat($('#total_amt_emi').val()) || 0;
        function calculateTotal() {
            var otherAmount = parseFloat($('#oth_amount').val()) || 0;
            var adjustment = $('#othresAdjs').val();
            var total = baseTotal;
            if (adjustment === 'adtn') {
                // Addition
                total = baseTotal + otherAmount;
            } else if (adjustment === 'minus') {
                // Minus
                total = baseTotal - otherAmount;
            }
            $('#total_amt_emi').val(total.toFixed(2));
        }
        // Other charge selection
        $('#othres').on('change', function () {
            if ($(this).val() === '') {
                $('#oth_amount').prop('disabled', true).val('');
                $('#othresAdjs').prop('disabled', true).val('');
                calculateTotal();
            } else {
                $('#oth_amount').prop('disabled', false);
                $('#othresAdjs').prop('disabled', false);
                calculateTotal();
            }
        });
    
        // Addition / Minus selection
        $('#othresAdjs').on('change', function () {
            calculateTotal();
        });
    
        // Recalculate while typing
        $('#oth_amount').on('input keyup', function () {
            calculateTotal();
        });
    
        // Update base total if user manually edits Total
        $('#total_amt_emi').on('input', function () {
            var currentTotal = parseFloat($(this).val());
            if (!isNaN(currentTotal)) {
                baseTotal = currentTotal;
                calculateTotal();
            }
        });
    });
</script>