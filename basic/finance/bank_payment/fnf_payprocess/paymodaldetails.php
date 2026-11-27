<?php
require_once('../../../config.php');
require_once('../payfunction.php');
include('function.php');

$paymentid     = $_POST['paymentid']; // for hr_fnf_settlements table primary id, 
$suppliername  = $_POST['suppliername'];
$requestamount = $_POST['requestamount'];
$accountnumber = $_POST['accountnumber'];
$bnkifsc       = $_POST['bnkifsc'];
$bnkbranch     = $_POST['bnkbranch'];
$bnkname       = $_POST['bankname'];
$tablename     = $_POST['tablename']; //--hr_fnf_settlements
$modulename    = $_POST['modulename']; //--FNF
$benecode      = $_POST['benecode'];
$orgId         = $_POST['orgId'];

// ---- get org_id from hr_fnf_settlements
$q = mysqli_query($con, "SELECT organization_id FROM hr_fnf_settlements WHERE id = '$paymentid' LIMIT 1");
$row = mysqli_fetch_object($q);
$org_id = $row->organization_id;

?>
<div class="row">
	<!-- <div class="col-lg-1 col-md-1 col-sm-1"></div> -->
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-sm-12">
		<div class="panel panel-default">
			<div class="error text-center" style="color:red;font-size: 12px;"></div>
			<div class="panel-heading p-2">
				<h5 class="fw-bolder m-0 text-center">Payment Modal</h5>
			</div>
			<!-- /.panel-heading -->
			<div class="panel-body">
				<div class="form-group">
					<label class="col-lg-4 mt-1">From Organisation <span style="color:red;">*</span></label>
					<div class="col-lg-8 mb-1">
						<input value="<?php echo $paymentid ?>" id="paymentid" type="hidden">
						<input value="<?php echo $tablename ?>" id="tablename" type="hidden">
						<input value="<?php echo $modulename ?>" id="modulename" type="hidden">
						<select name="orgnist" id="orgnist" class="form-control select2" onchange="banklist()">
						<option value="">---Select---</option>
						<?php
						$sqlforg = mysqli_query($con, "SELECT DISTINCT b.id as orgid, b.organisation FROM `fin_dyanamic_maping` a LEFT JOIN prj_organisation b ON (a.type_name = b.id) WHERE b.id = '$org_id'");
						while ($fthorg = mysqli_fetch_object($sqlforg)) {
							echo "<option value='" . $fthorg->orgid . "'>" . $fthorg->organisation . "</option>";
						}
						?>
						</select>
						<input type="hidden" name="orgId" id="orgId" value='<?php echo $orgId; ?>'>
					</div>
				</div>
				<div class="form-group">
					<label class="col-lg-4 mt-1">From Bank <span style="color:red;">*</span></label>
					<div class="col-lg-8 mb-1" id="bankfiled">
						<select name="bankname" id="bankname" class="form-control select2">
						<option value="">---Select Bank Name---</option>
						</select>
					</div>
				</div>
				<!--<div class="form-group" id="debitdetails" style="">
					<label class="col-lg-4 mt-1">Demant Account </label>
					<div class="col-lg-8 mb-1">
						<input class="form-control" value="" readonly id="debitaccount" type="text">
						<input class="form-control" value="" id="customerid" type="hidden">
					</div>
				</div>-->
				<div class="form-group" id="debitdetails" style="">
					<label class="col-lg-4 mt-1">Demant Account <span style="color:red;">*</span></label>
					<div class="col-lg-8 mb-1" id="debitaccountdiv">
						<select name="debitaccount" id="debitaccount" class="form-control select2">
						<option value="">---Select Demant Account</option>
						</select>
						<input class="form-control" value="" id="customerid" type="hidden">
					</div>
				</div>
				<div class="form-group">
					<label class="col-lg-4 mt-1">To <span style="color:red;">*</span></label>
					<div class="col-lg-8 mb-1">
						<input class="form-control" type="text" value="<?php echo $suppliername; ?>" readonly id="tobeneficiary">
						<input class="form-control" value="<?php echo $benecode; ?>" id="benecode" type="hidden">
					</div>
				</div>
				<div class="form-group">
					<label class="col-lg-4 mt-1">Amount <span style="color:red;">*</span></label>
					<div class="col-lg-8 mb-1">
						<input class="form-control" value="<?php echo $requestamount; ?>" readonly id="toamount">
					</div>
				</div>
				<div class="col-xs-6">
					<h5>Account Number <span style="color:red;">*</span></h5>
					<input class="form-control" value="<?php echo $accountnumber; ?>" readonly id="toaccnumber">
				</div>
				<div class="col-xs-6">
					<h5>IFSC/SWIFT Code <span style="color:red;">*</span></h5>
					<input class="form-control" value="<?php echo $bnkifsc; ?>" readonly id="toifsc">
				</div>
				<div class="col-xs-6">
					<h5>Bank Name <span style="color:red;">*</span></h5>
					<input class="form-control" value="<?php echo $bnkname; ?>" readonly>
				</div>
				<div class="col-xs-6">
					<h5>Branch Name <span style="color:red;">*</span></h5>
					<input class="form-control" value="<?php echo $bnkbranch; ?>" readonly>
				</div>
				<!--<div class="col-lg-12 col-md-12 col-sm-12">
					<h5>Transform Type</h5>
					<div class="col-xs-6">
						<input type="radio" name="transfer_type" value="NEFT" checked="">NEFT
					</div>
					<div class="col-xs-6">
						<input type="radio" name="transfer_type" value="IMPS">IMPS
					</div>
				</div>-->
				<div class="col-lg-12 col-md-12 col-sm-12">
					<h5>Transform Type  <span style="color:red;">*</span></h5>
					<div class="col-xs-3">
						<input type="radio" name="transfer_type" value="NEFT" checked="">NEFT
					</div>
					<div class="col-xs-3">
						<input type="radio" name="transfer_type" value="IFTO">IFT
					</div>
					<div class="col-xs-3">
						<input type="radio" name="transfer_type" value="IMPS">IMPS
					</div>
					<div class="col-xs-3">
						<input type="radio" name="transfer_type" value="RTGS">RTGS
					</div>
				</div></br>
				<div class="col-xs-6">
					<h5>Minimum Amount  <span style="color:red;">*</span></h5>
					<input class="form-control" id="min_amt" readonly>
				</div>
				<div class="col-xs-6">
					<h5>Maximum Amount  <span style="color:red;">*</span></h5>
					<input class="form-control" id="max_amt" readonly>
				</div>
				<div class="col-xs-12">
					<h5>Remark  <span style="color:red;">*</span></h5>
					<textarea class="form-control mb-2" id="remarks"></textarea>
				</div>
				<div class="col-xs-6">
				    <input type="button" value="proceed" class="form-control btn btn-sm btn-success proceedModal">
				</div>
				<div class="col-xs-6">
				    <input type="button" name="cancel" value="Cancel" class="form-control btn btn-sm btn-danger" data-dismiss="modal">
				</div>
			</div>
			<!-- /.panel-body -->
		</div>
		<!-- /.panel -->
	</div>
	<!-- <div class="col-lg-1 col-md-1 col-sm-1"></div> -->
</div>
<!-- Modal -->
<script type="text/javascript">
    $(".proceedModal").click(function() {
		var orgnist      = $('#orgnist').val();
		var bankname     = $('#bankname').val();
		var debitaccount = $('#debitaccount').val();
		var customerid   = $('#customerid').val();
		var tobeneficiary = $('#tobeneficiary').val();
		var toamount = $('#toamount').val();
		var transfer_type = document.querySelector('input[name="transfer_type"]:checked').value;
		var toaccnumber = $('#toaccnumber').val();
		var toifsc = $('#toifsc').val();
		var parameter = 'online';
		var paymentid = $('#paymentid').val(); //record id
		var tablename = $('#tablename').val();
		var modulename = $('#modulename').val();
		var mode = 'online';
		var benecode =  $('#benecode').val();
		var remark = $('#remarks').val();
		var min_amt = parseFloat($('#min_amt').val());
		var max_amt = parseFloat($('#max_amt').val());
		var orgId = $('#orgId').val();
		if (orgnist == '') {
			$(".error").html('Please Select Organisation Name')
			$(".error").show().delay(1000).fadeOut();
			$('#orgnist').next('.select2-container').find('.select2-selection').css('border', '1px solid #ec1313');
			$('#orgnist').focus();
			return false;
		}  else if(orgId != '' && orgnist !='' && orgId != orgnist){
			$(".error").html('Beneficiary organization and selected organization should be matched');
			$(".error").show().delay(1000).fadeOut();
			$('#orgnist').css("border", "1px solid #ec1313");
			$('#orgnist').focus();
		} else if (bankname == '') {
			$(".error").html('Please Select Bank Name')
			$(".error").show().delay(1000).fadeOut();
			$('#bankname').next('.select2').find('.select2-selection').css("border", "1px solid red");
			$('#bankname').focus();
			return false;
		} else if (debitaccount == '') {
			$(".error").html('Demant Account is Required')
			$(".error").show().delay(1000).fadeOut();
			$('#debitaccount').css("border", "1px solid #ec1313");
			$('#debitaccount').focus();
			return false;
		} else if (toaccnumber == '') {
			$(".error").html('Account Number Is Required')
			$(".error").show().delay(1000).fadeOut();
			$('#toaccnumber').css("border", "1px solid #ec1313");
			$('#toaccnumber').focus();
			return false;
		} else if (toifsc == '') {
			$(".error").html('Account IFSC Is Required')
			$(".error").show().delay(1000).fadeOut();
			$('#toifsc').css("border", "1px solid #ec1313");
			$('#toifsc').focus();
			return false;
		} else if ($('#min_amt').val().trim() === '' || isNaN(min_amt)) {
			$(".error").html('Minimum Amount is missing')
			$(".error").show().delay(1000).fadeOut();
			$('#min_amt').css("border", "1px solid #ec1313");
			$('#min_amt').focus();
			return false;
		} else if ($('#max_amt').val().trim() === '' || isNaN(max_amt)) {
			$(".error").html('Maximum Amount is missing')
			$(".error").show().delay(1000).fadeOut();
			$('#max_amt').css("border", "1px solid #ec1313");
			$('#max_amt').focus();
			return false;
		} else if (toamount < min_amt) {
			$(".error").html('Amount must be greater than or equal to minimum amount')
			$(".error").show().delay(1000).fadeOut();
			$('#min_amt').css("border", "1px solid #ec1313");
			$('#min_amt').focus();
			return false;
		} else if (toamount > max_amt) {
			$(".error").html('Amount must be less than or equal to maximum amount')
			$(".error").show().delay(1000).fadeOut();
			$('#max_amt').css("border", "1px solid #ec1313");
			$('#max_amt').focus();
			return false;
		} else if (remark == '') {
			$(".error").html('Remark Is Required')
			$(".error").show().delay(1000).fadeOut();
			$('#remarks').css("border", "1px solid #ec1313");
			$('#remarks').focus();
			return false;
		}else{
			$.ajax({
				type: 'POST',
				url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/fnf_payprocess/paymnetonline_submit.php",
				data: { orgnist : orgnist,bankname : bankname,debitaccount : debitaccount,tobeneficiary : tobeneficiary,toamount:toamount,transfer_type:transfer_type,toifsc:toifsc,toaccnumber:toaccnumber,customerid:customerid,parameter:parameter,paymentid:paymentid,tablename:tablename,modulename:modulename,mode:mode,benecode:benecode,remark: remark},
				cache: false,
				beforeSend: function() {
				    $(".proceedModal").prop("disabled", true).text("Proceeding...");
				},
				success: function(response){
					var data = jQuery.parseJSON(response);
					if(data['result'] == '1'){
						var lastinsertid = data['insertid'];
						$.ajax({
							type: 'POST',
							url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/fnf_payprocess/payment_confirmationdetails.php",
							data: { orgnist : orgnist,bankname : bankname,debitaccount : debitaccount,tobeneficiary : tobeneficiary,toamount:toamount,transfer_type:transfer_type,toifsc:toifsc,toaccnumber:toaccnumber,customerid:customerid,lastinsertid:lastinsertid,paymentid:paymentid,benecode:benecode,tablename:tablename,modulename:modulename},
							cache: false,
							beforeSend: function() {
								$('.loader').show(); // Assuming that you have some loader defined
							},
							success: function(html){
							$('#paymentopenmodal').modal('hide');
							$('#confirmationModal').modal('show');
							$("#confirmationModal").find(".confirmationModal-body").empty();
							$("#confirmationModal").find(".confirmationModal-body").append(html);
							},
						});
					}else if(data['result'] == '2'){
						$('#paymentopenmodal').modal('hide');
						alert('Please Try Again !Payment is Unsuccessful');
					}
				},
				complete: function() {
				    $(".proceedModal").prop("disabled", false).text("Proceed");
				}
			});
		}
	});
	// dynamic bank and account number
	function banklist() {
		var orgid = $("#orgnist").val();
		var paymentid = $("#paymentid").val();
		var tablename = $("#tablename").val();
		$.ajax({
			url: "ajax_get_list.php",
			method: "POST",
			data: {
				data: orgid,
				type: 'listing'
			},
			success: function(data) {
				var obj = jQuery.parseJSON(data); // Changed 'data' to 'response'
				$('#bankfiled').html(obj['pgHtml']);
				$('.select2').select2();

			}
		})
	}

	function getDemantAcNo() { //Sree
		var bankid = $('#bankname').val();
		
		// VALIDATION BORDER (SELECT2 FIX)
		if (bankid == '' || bankid == null) {
			$('#bankname').next('.select2').find('.select2-selection').css("border", "1px solid red");
			return false;
		} else {
			$('#bankname').next('.select2').find('.select2-selection').css("border", "1px solid #ced4da");
		}

		$.ajax({
			url: "ajax_get_list.php",
			method: "POST",
			data: {
				data: bankid,
				type: 'acno'
			},
			success: function(data) {
				var obj = jQuery.parseJSON(data); // Changed 'data' to 'response'
				//$('#debitaccount').val(obj['pgHtml']);
				$('#debitaccountdiv').html(obj['pgHtml']);
				$('#customerid').val('53036446');
			}
		})
	}
	$(document).on('change', '#debitaccount', function() {
		max_min_amt();
	});
	$(document).on('change', 'input[name="transfer_type"]', function() {
		max_min_amt();
	});

	$(document).on('input change', '#remarks', function () {
		if ($(this).val().trim() != '') {
			$(this).css("border", "1px solid #ced4da");
		}
	});

	function max_min_amt() {
		var orgid = $("#orgnist").val();
		var bankid = $('#bankname').val();
		var debitacc = $('#debitaccount').val();
		var transfer_type = $("input[name='transfer_type']:checked").val();
		$.ajax({
			url: "ajax_get_list.php",
			method: "POST",
			data: {
				orgid: orgid,
				bankid: bankid,
				debitacc: debitacc,
				transfer_type: transfer_type,
				type: 'min_max_amt'
			},
			dataType: "json",
			success: function(data) {
				$("#min_amt").val(data.min_amt);
				$("#max_amt").val(data.max_amt);
				$('.select2').select2();

			}
		})
	}
	$(document).ready(function() {
		$('.select2').select2();
	});
</script>