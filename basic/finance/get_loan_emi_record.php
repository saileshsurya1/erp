<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>	

<?php
include "fin_loan/clsLoan.php";
	$objLoan = new clsLoan($con);
	$account_no = $_REQUEST['account_no'];
	$sqlquery="SELECT `loanamnt`,`reffno` FROM `fin_loan_master` WHERE `loan_accntno`='$account_no'";
  $res = mysqli_query($con, $sqlquery);
  $cnt=mysqli_num_rows($res);
  $row = mysqli_fetch_object($res);
  $loanamnt=$row->loanamnt;
  $reffno=$row->reffno;
  if($cnt>0){
    $sl=1; 
    $sql1 = "SELECT * FROM fin_loan_emi_details WHERE flmreffno='$reffno'";
    $fetchemidetails = mysqli_query($con, $sql1);
    while($arrEMIDatas = mysqli_fetch_object($fetchemidetails)){
    $tenure = $arrEMIDatas->tenure;
    $emitype = $arrEMIDatas->emi_type;
    $totemi = $arrEMIDatas->noofemi;
    $intrstrate = $arrEMIDatas->intrst_rate;

    $emiamount = $arrEMIDatas->emi_amount;
    $totalinterest = $arrEMIDatas->total_interest;
    $emiaccntno = $arrEMIDatas->emi_pay_accnt;
    $emipaybank = $objLoan->getEMIPayBankName($emiaccntno);
    $emipaymode = $arrEMIDatas->emi_paymode;
    $emistartdate = $arrEMIDatas->emi_startdate;
    $emienddate = $arrEMIDatas->emi_enddate;
  ?>
	<table class="table table-bordered table-condensed table-striped">
		<thead>
			<tr style="background-color:#00CC99; color:#FFF"><td class="text-center" colspan="10"> EMI Table </td></tr>
			<tr>
				<th class="text-center">Sl No</th>
				<th class="text-center">EMI Date</th>
				<th class="text-center">Interest</th>
				<th class="text-center">Principal</th>
				<th class="text-center">Total</th>
				<th class="text-center">Outstanding</th>
				<th class="text-center">Status</th>
			</tr>
		</thead>
		<tbody>
			<tr style="display:none"> 
				<td colspan="5"></td> 
				<td class="text-right"> <?php echo $loanamnt;?> </td>
				<td colspan="2"></td>
			</tr>
			<?php
			$paidPayments = array();
			$resultPay = mysqli_query($con, "SELECT `emi_dt`, `emi_amt` FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$reffno' AND `paid_status`='1'");
			if ($resultPay) {
				while ($pRow = mysqli_fetch_object($resultPay)) {
					$paidPayments[$pRow->emi_dt] = $pRow->emi_amt;
				}
			}

			$emiDtlQry = mysqli_query($con, "SELECT * FROM `fin_loan_emi_entry_details` WHERE `flmreffno`='$reffno' ORDER BY `id` ASC");
			if ($emiDtlQry && mysqli_num_rows($emiDtlQry) > 0) {
				$slNo = 1;
				$currentOutstanding = floatval($loanamnt);
				while ($emiRow = mysqli_fetch_object($emiDtlQry)) {
					$LoanDate = $emiRow->emi_date;
					$prncplamnt = floatval($emiRow->principlamount > 0 ? $emiRow->principlamount : $emiRow->princple_amnt);
					$mnthlyintrst = floatval($emiRow->interstamount > 0 ? $emiRow->interstamount : $emiRow->emi_interest);
					$totalprnclamnt = floatval($emiRow->emi_amount);
					if ($totalprnclamnt == 0 && ($prncplamnt > 0 || $mnthlyintrst > 0)) {
						$totalprnclamnt = $prncplamnt + $mnthlyintrst;
					}
					$currentOutstanding -= $prncplamnt;
					$outstandingamnt = max(0, $currentOutstanding);

					$prncplamntStr = number_format($prncplamnt, 2, '.', '');
					$mnthlyintrstStr = number_format($mnthlyintrst, 2, '.', '');
					$totalprnclamtStr = number_format($totalprnclamnt, 2, '.', '');
					$outstandingamtStr = number_format($outstandingamnt, 2, '.', '');

					$isPaid = isset($paidPayments[$LoanDate]);
					$paidstatus = $isPaid ? "Paid" : "Unpaid";
					$chkst = $isPaid ? "disabled" : "";
					?>
					<tr>
						<td class="text-center"><?php echo $slNo++; ?></td>
						<td class="text-center"><?php echo $LoanDate; ?></td>
						<td class="text-center"><?php echo $mnthlyintrstStr; ?></td>
						<td class="text-center"><?php echo $prncplamntStr; ?></td>
						<td class="text-center"><?php echo $totalprnclamtStr; ?></td>
						<td class="text-center"><?php echo $outstandingamtStr; ?></td>
						<td class="text-center"><?php echo $paidstatus; ?></td>
						<td>
							<input type='checkbox' name='chkemi[]' id='chkemi' <?php echo $chkst; ?> value="<?php echo $reffno; ?>/<?php echo $LoanDate; ?>/<?php echo $totalprnclamtStr; ?>/<?php echo $mnthlyintrstStr; ?>/<?php echo $prncplamntStr; ?>/<?php echo $totalprnclamtStr; ?>/<?php echo $outstandingamtStr; ?>" >
						</td>
					</tr>
					<?php
				}
			} else {
				$emimonth = explode("-", $emistartdate);
				$fixedDateEveryMonth = isset($emimonth[2]) ? $emimonth[2] : '01';
				$outstanding = $latestoutstanding = "";
				$LoanDate = $emistartdate;

				for($i=1; $i<=$totemi; $i++)
				{
					if($i==1){
						$LoanDate = $emistartdate;
						$P = $loanamnt;
					} else {
						if($emitype=='quaterly'){
							$LoanDate = date('Y-m-d', strtotime( '+3 month', strtotime($LoanDate) ));
						} else {
							$LoanDate = date('Y-m-d', strtotime( '+1 month', strtotime($LoanDate) ));
						}
						$P = ($i==2) ? $outstanding : $latestoutstanding;
					}

					$T = $tenure;
					$R = $intrstrate;
					$instrt = ($P*$R)/100;
					if($emitype=='quaterly'){
						$mnthlyintrst = sprintf('%.2f', $instrt/4);
					} else {
						$mnthlyintrst = sprintf('%.2f', $instrt/12);
					}
					$principl = $emiamount-$mnthlyintrst;
					$prncplamnt = sprintf('%.2f', $principl);
					$totalprnclamnt = $mnthlyintrst + $prncplamnt;

					if($i==1){
						$outstandingamnt = $loanamnt-$prncplamnt;
						$outstanding = $outstandingamnt;
					} else {
						$outstandingamnt = (($i==2) ? $outstanding : $latestoutstanding) - $prncplamnt;
					}
					$latestoutstanding = $outstandingamnt;

					$totalprnclamt = sprintf('%.2f', $totalprnclamnt);
					$outstandingamt = sprintf('%.2f', $outstandingamnt);

					$isPaid = isset($paidPayments[$LoanDate]);
					$paidstatus = $isPaid ? "Paid" : "Unpaid";
					$chkst = $isPaid ? "disabled" : "";
					?>
					<tr>
						<td class="text-center"><?php echo $i;?></td>
						<td class="text-center"><?php echo $LoanDate;?></td>
						<td class="text-center"><?php echo $mnthlyintrst;?></td>
						<td class="text-center"><?php echo $prncplamnt;?></td>
						<td class="text-center"><?php echo sprintf('%.2f', $totalprnclamnt);?></td>
						<td class="text-center"><?php echo sprintf('%.2f', $outstandingamnt);?></td>
						<td class="text-center"><?php echo $paidstatus; ?></td>
						<td>
							<input type='checkbox' name='chkemi[]' id='chkemi' <?php echo $chkst; ?> value="<?php echo $reffno; ?>/<?php echo $LoanDate; ?>/<?php echo $emiamount; ?>/<?php echo $mnthlyintrst; ?>/<?php echo $prncplamnt; ?>/<?php echo $totalprnclamt; ?>/<?php echo $outstandingamt; ?>" >
						</td>
					</tr>
					<?php
				}
			}
			?>
		</tbody>
	</table>
	<?php	}	} ?>
	<table class="table table-bordered table-condensed">
		<tfoot>
			<tr>
				<input type="hidden" class="form-control" name="chkamt" id="chkamt" value="">
				<input type="hidden" class="form-control" name="demo" id="demo" value="">
				<td style="color:blue;" align="center" colspan="1">
					<label for="ltr_ctg_nm">Other :</label>
				</td>
				<td style="color:blue;" align="center" colspan="2">
					<select class="form-control" name="other_crg_emi" id="other_crg_emi">
					<option value="">-- Select --</option>
					<?php
					$getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith`!='Indivisual' AND `lnkwith`!=''");

					while ($fthhd = mysqli_fetch_object($getheadqr)) {
					echo "<option value='".$fthhd->id."'>".$fthhd->subtypenm."</option>";
					}
					?>
					</select>
				</td>
				<td style="color:blue;" align="center">
					<input type="text" class="form-control persum" name="other_amt_emi" id="other_amt_emi"  value="" placeholder="Charges">
				</td>
			</tr>
			<tr>
				<td style="color:blue;" align="center" colspan="1">
				<label for="ltr_ctg_nm">Total :</label>
				</td>
				<td style="color:blue;" align="center">
				<input type="text" class="form-control persum" name="total_amt" id="total_amt"  value="" placeholder="Total">
				</td>
			</tr>
		</tfoot>
	</table>
	<script type="text/javascript">
	  $('input:checkbox').change(function ()
	  {
	    var total = 0;
	    $('input:checkbox:checked').each(function(){
	      var a = $(this).val();
	      var b = a.split("/");
	      total += isNaN(parseInt(b[2])) ? 0 : parseInt(b[2]);
	    });
	  $("#chkamt").val(total);
	    var test = document.getElementById('other_amt_emi').value;
	    if (test=='') {
	      var tstamt = 0;
	    }else{
	      var tstamt = test;
	    }
	    var chkamt = document.getElementById('chkamt').value;
	    if (chkamt=='') {
	      var chkamt1 = 0;
	    }else{
	      var chkamt1 = chkamt;
	    }
	    var fin_amt = parseInt(tstamt)+parseInt(chkamt1);
	    $("#total_amt").val(fin_amt);
	  });

	  $("#other_amt_emi").keyup(function(){  
	 	var totalsum = $(this).val();
	  	$("#demo").val(totalsum);
	  	var test = document.getElementById('demo').value;
	    if (test=='') {
	      var tstamt = 0;
	    }else{
	      var tstamt = test;
	    }
	    var chkamt = document.getElementById('chkamt').value;
	    if (chkamt=='') {
	      var chkamt1 = 0;
	    }else{
	      var chkamt1 = chkamt;
	    }
	  	var fin_amt = parseInt(tstamt)+parseInt(chkamt1);
	  $("#total_amt").val(fin_amt);
	});
	</script>