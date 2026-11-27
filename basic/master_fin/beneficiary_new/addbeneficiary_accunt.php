<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
include_once('../../workflownotif.php'); //-for noftification
date_default_timezone_set("Asia/Calcutta"); //- for time zone 
require_once('../../new_header.php');  //== header 
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
$menuid = $_GET['menuid']; //=manu id 
$sessionid = $_SESSION['ERP_SESS_ID'];
$getempfullnm = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id` = '$sessionid'");
$ftchempnm = $getempfullnm->fetch_object();
$empfull_name = $ftchempnm->fullname; //= employee full name
$deptid = getdeptid($con, $sessionid); //= department id
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
$created_at = date('Y-m-d H:i:s');
$created_time = date('H:i:s');

if (isset($_GET['id'])) // Fetch query w.r.t `id`
{
	$id = $_GET['id'];
	$fetch = mysqli_query($con, "SELECT * FROM `fin_beneficiary_accuntdtls` WHERE `id`='$id'");
	$row = mysqli_fetch_object($fetch);
}
?>
<title><?php if (isset($_GET['id'])) {
			echo "Update Beneficiary Account";
		} else {
			echo "Add Beneficiary Account";
		} ?> : Suryam Group </title>
<script>
	$(document).ready(function() {
		$('#beneform').on('submit', function(event) {
			event.preventDefault(); // Prevent the form from submitting via the browser
			// Perform validation
			let isValid = validateForm();
			var formData = new FormData(this);
			if (isValid) {
				$('#submit').prop('disabled', true).text('Submitting...');
				$.ajax({
					url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary_new/ajaxbeneficiaryadd.php',
					type: 'POST',
					data: formData,
					contentType: false,
					processData: false,
					dataType: "json",
					//data: $(this).serialize(), // Serialize form data
					success: function(response) {
						if (response.success === true) {
							var subtype = response.subtype;
							var beneficiaryId = response.beneficiaryid;
							var beneficiaryaccountno = response.beneficiaryaccountno;
							var beneficiaryifsc = response.beneficiaryifsc;
							var bankname = response.bankname;

							$.ajax({
								url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary_new/axisbnkbeneficiaryadd.php',
								type: 'POST',
								data: {
									subtype: subtype,
									beneficiaryId: beneficiaryId,
									beneficiaryaccountno: beneficiaryaccountno,
									beneficiaryifsc: beneficiaryifsc,
									bankname: bankname
								}, // Data for the second AJAX call
								success: function(secondResponse) {
									if (secondResponse == 1) {
										alert('Beneficiary Successfully Added');
										document.location = 'beneficiary_acuntlist.php';
									} else if (secondResponse == 2) {
										alert('Please Try Again! Record is not updated');
									}
									$('#submit').prop('disabled', false).text('Submit');
								},
								error: function(xhr, status, error) {
									$('#responseerror').append('<br>An error occurred during the second call: ' + error);
									$('#submit').prop('disabled', false).text('Submit');
								}
							});
						} else {
							// Handle failure or other conditions
							console.log('Request failed or success was false');
							alert(response.errormsg);
							$('#submit').prop('disabled', false).text('Submit');
						}
					},
					error: function(xhr, status, error) {
						console.log('An error occurred during the first call: ' + error);
						$('#submit').prop('disabled', false).text('Submit');
					}
				});
			}
		});

		$('#beneeditform').on('submit', function(event) {
			event.preventDefault(); // Prevent the form from submitting via the browser
			// Perform validation
			let IsValid = editvalidateForm();
			var formData = new FormData(this);
			if (IsValid) {
				$('#submit').prop('disabled', true).text('Submitting...');
				$.ajax({
					url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary_new/ajaxbeneficiaryedit.php',
					type: 'POST',
					data: formData,
					contentType: false,
					processData: false,
					dataType: "json",
					//data: $(this).serialize(), // Serialize form data
					success: function(response) {
						if (response.success === true) {
							var subtype = response.subtype;
							var beneficiaryId = response.beneficiaryid;
							var beneficiaryaccountno = response.beneficiaryaccountno;
							var beneficiaryifsc = response.beneficiaryifsc;
							var bankname = response.bankname;
							$.ajax({
								url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary_new/axisbnkbeneficiaryadd.php',
								type: 'POST',
								data: {
									subtype: subtype,
									beneficiaryId: beneficiaryId,
									beneficiaryaccountno: beneficiaryaccountno,
									beneficiaryifsc: beneficiaryifsc,
									bankname: bankname
								}, // Data for the second AJAX call
								success: function(secondResponse) {
									if (secondResponse == 1) {
										/* for notification */
										var stage_no = 0;
										var apvl_status = 0;
										var page_url = "master_fin/beneficiary_new/beneficiary_acuntlist.php";
										/* end of notification */
										$.ajax({
											url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary_new/getApprover.php',
											type: 'POST',
											data: {
												stage_no: stage_no,
												apvl_status: apvl_status,
												page_url: page_url
											},
											success: function(approverResponse) {
												if (approverResponse == 5) {
													alert('Beneficiary Successfully Added');
													document.location = 'beneficiary_acuntlist.php';
												}
											},
											error: function(xhr, status, error) {
												console.log('Error while fetching approver: ' + error);
											}
										});
									} else if (secondResponse == 2) {
										alert('Please Try Again! Record is not updated');
									}
									$('#submit').prop('disabled', false).text('Submit');
								},
								error: function(xhr, status, error) {
									$('#responseerror').append('<br>An error occurred during the second call: ' + error);
									$('#submit').prop('disabled', false).text('Submit');
								}
							});
						} else {
							// Handle failure or other conditions
							console.log('Request failed or success was false');
							alert(response.errormsg);
							$('#submit').prop('disabled', false).text('Submit');
						}
					},
					error: function(xhr, status, error) {
						$('#responseerror').html('An error occurred: ' + error);
						$('#submit').prop('disabled', false).text('Submit');
					}
				});
			}
		});

		function validateForm() {
			var subtype = $("#subtype").val().trim();
			var beneficiary_nm = $("#beneficiary_nm").val().trim();
			var accunt_type = $("#accunt_type").val();
			var domtic_account_no = $("#domtic_account_no").val().trim();
			var domtic_banknm = $("#domtic_banknm").val().trim();
			var domtic_branchnam = $("#domtic_branchnam").val().trim();
			var domtic_ifsc = $("#domtic_ifsc").val().trim();
			var intrntnal_account_no = $("#intrntnal_account_no").val().trim();
			var intrntnal_banknm = $("#intrntnal_banknm").val().trim();
			var intrntnal_branchnam = $("#intrntnal_branchnam").val().trim();
			var swift_code = $("#swift_code").val().trim();
			var bnkdtls_attch = $("#bnkdtls_attch").val().trim();
			var bhimscrnshot_attch = $("#bhimscrnshot_attch").val().trim();
			var reqmsg = $("#reqmsg").val().trim();
			var domtic_reaccount_no = $("#reenter_account_no").val().trim();
			var intrntnal_reaccount_no = $("#reenter_intrnal_account_no").val().trim();
			let isValid = true;
			var accountNo = '';

			if ($('#accunt_type').val() == 'Domestic') {
				accountNo = $('#domtic_account_no').val();
			} else if ($('#accunt_type').val() == 'International') {
				accountNo = $('#intrntnal_account_no').val();
			}

			if (accountNo.length < 9) {
				alert('Account number must contain at least 9 characters.');
				return false;
			}
			if (subtype == '') {
				$('#subtypediv').focus();
				$('#subtypemsg').html("Select The SubType !");
				$('#errorsubtype').show().delay(6000).fadeOut();
				isValid = false;
			} else if (beneficiary_nm == '') {
				$('#beneficiary_nmdiv').focus();
				$('#beneficiary_nmmsg').html("Select The Beneficiary !");
				$('#errorbeneficiary_nm').show().delay(6000).fadeOut();
				isValid = false;
			} else if (accunt_type == '') {
				$('#accunt_typemsg').html("Select The Account Type !");
				$('#erroraccunt_type').show().delay(6000).fadeOut();
				$('#accunt_typediv').focus();
				isValid = false;
			} else if (accunt_type == 'Domestic' && domtic_account_no == '') {
				$('#domtic_account_nomsg').html("Enter The Account Number !");
				$('#errordomtic_account_no').show().delay(6000).fadeOut();
				$('#domtic_account_no').focus();
				isValid = false;
			} else if (accunt_type == 'Domestic' && domtic_reaccount_no == '') {
				$('#reenter_account_nomsg').html("Enter The Account Number !");
				$('#errorreenter_account_no').show().delay(6000).fadeOut();
				$('#reenter_account_no').focus();
				isValid = false;
			} else if (domtic_reaccount_no != domtic_account_no) {
				$('#reenter_account_nomsg').html("Account number and Re-enter account number dose not match !");
				$('#errorreenter_account_no').show().delay(6000).fadeOut();
				$('#reenter_account_no').focus();
				isValid = false;
			} else if (accunt_type == 'Domestic' && domtic_banknm == '') {
				$('#domtic_banknmmsg').html("Enter The Bank Name !");
				$('#errordomtic_banknm').show().delay(6000).fadeOut();
				$('#domtic_banknm').focus();
				isValid = false;
			} else if (accunt_type == 'Domestic' && domtic_branchnam == '') {
				$('#domtic_branchnammsg').html("Enter The Branch Name !");
				$('#errordomtic_branchnam').show().delay(6000).fadeOut();
				$('#domtic_branchnam').focus();
				isValid = false;
			} else if (accunt_type == 'Domestic' && domtic_ifsc == '') {
				$('#domtic_ifscmsg').html("Enter The IFSC Code !");
				$('#errordomtic_ifsc').show().delay(6000).fadeOut();
				$('#domtic_ifsc').focus();
				isValid = false;
			} else if (accunt_type == 'International' && intrntnal_account_no == '') {
				$('#intrntnal_account_nomsg').html("Enter The Account Number !");
				$('#errorintrntnal_account_no').show().delay(6000).fadeOut();
				$('#intrntnal_account_no').focus();
				isValid = false;
			} else if (accunt_type == 'International' && intrntnal_reaccount_no == '') {
				$('#reenter_intrnal_account_nomsg').html("Enter The Account Number !");
				$('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
				$('#reenter_intrnal_account_no').focus();
				isValid = false;
			} else if (intrntnal_reaccount_no != intrntnal_account_no) {
				$('#reenter_intrnal_account_nomsg').html("Account number and Re-enter account number dose not match !");
				$('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
				$('#reenter_intrnal_account_no').focus();
				isValid = false;
			} else if (accunt_type == 'International' && intrntnal_banknm == '') {
				$('#intrntnal_banknmmsg').html("Enter The Bank Name !");
				$('#errorintrntnal_banknm').show().delay(6000).fadeOut();
				$('#intrntnal_banknm').focus();
				isValid = false;
			} else if (accunt_type == 'International' && intrntnal_branchnam == '') {
				$('#intrntnal_branchnammsg').html("Enter The Branch Name !");
				$('#errorintrntnal_branchnam').show().delay(6000).fadeOut();
				$('#intrntnal_branchnam').focus();
				isValid = false;
			} else if (accunt_type == 'International' && swift_code == '') {
				$('#swift_codemsg').html("Enter The SWIFT Code !");
				$('#errorswift_code').show().delay(6000).fadeOut();
				$('#swift_code').focus();
				isValid = false;
			} else if (bnkdtls_attch == '') {
				$('#bnkdtls_attchmsg').html("Provide Bank Details Attachment !");
				$('#errorbnkdtls_attch').show().delay(6000).fadeOut();
				$('#bnkdtls_attch').focus();
				isValid = false;
			} else if (bhimscrnshot_attch == '') {
				$('#bhimscrnshot_attchmsg').html("Provide Bhim Screenshot Attachment !");
				$('#errorbhimscrnshot_attch').show().delay(6000).fadeOut();
				$('#bhimscrnshot_attch').focus();
				isValid = false;
			} else if (reqmsg == '') {
				$('#reqmsgmsg').html("Enter Message Or Remarks !");
				$('#errorreqmsg').show().delay(6000).fadeOut();
				$('#reqmsg').focus();
				isValid = false;
			}
			return isValid;
		}

		function editvalidateForm() {
			var subtype = $("#subtype").val().trim();
			var beneficiary_nm = $("#beneficiary_nm").val().trim();
			var accunt_type = $("#accunt_type").val();
			var domtic_account_no = $("#domtic_account_no").val().trim();
			var domtic_banknm = $("#domtic_banknm").val().trim();
			var domtic_branchnam = $("#domtic_branchnam").val().trim();
			var domtic_ifsc = $("#domtic_ifsc").val().trim();
			var intrntnal_account_no = $("#intrntnal_account_no").val().trim();
			var intrntnal_banknm = $("#intrntnal_banknm").val().trim();
			var intrntnal_branchnam = $("#intrntnal_branchnam").val().trim();
			var swift_code = $("#swift_code").val().trim();
			var bnkdtls_attch = $("#attchmnt1").val().trim();
			var oldbnkdtls_attch = $("#oldbnkdtls_attch").val();
			var bhimscrnshot_attch = $("#attchmnt2").val().trim();
			var oldbhimscrnshot_attch = $("#oldbhimscrnshot_attch").val();
			var reqmsg = $("#reqmsg").val().trim();
			var domtic_reaccount_no = $("#reenter_account_no").val().trim();
			var intrntnal_reaccount_no = $("#reenter_intrnal_account_no").val().trim();
			let IsValid = true;

			if (subtype == '') {
				$('#subtypediv').focus();
				$('#subtypemsg').html("Select The SubType !");
				$('#errorsubtype').show().delay(6000).fadeOut();
				IsValid = false;
			} else if (beneficiary_nm == '') {
				$('#beneficiary_nmdiv').focus();
				$('#beneficiary_nmmsg').html("Select The Beneficiary !");
				$('#errorbeneficiary_nm').show().delay(6000).fadeOut();
				IsValid = false;
			} else if (accunt_type == '') {
				$('#accunt_typemsg').html("Select The Account Type !");
				$('#erroraccunt_type').show().delay(6000).fadeOut();
				$('#accunt_typediv').focus();
				IsValid = false;
			} else if (accunt_type == 'Domestic' && domtic_account_no == '') {
				$('#domtic_account_nomsg').html("Enter The Account Number !");
				$('#errordomtic_account_no').show().delay(6000).fadeOut();
				$('#domtic_account_no').focus();
				IsValid = false;
			} else if (accunt_type == 'Domestic' && domtic_reaccount_no == '') {
				$('#reenter_account_nomsg').html("Enter The Account Number !");
				$('#errorreenter_account_no').show().delay(6000).fadeOut();
				$('#reenter_account_no').focus();
				IsValid = false;
			} else if (domtic_reaccount_no != domtic_account_no) {
				$('#reenter_account_nomsg').html("Account number and Re-enter account number dose not match !");
				$('#errorreenter_account_no').show().delay(6000).fadeOut();
				$('#reenter_account_no').focus();
				IsValid = false;
			} else if (accunt_type == 'Domestic' && domtic_banknm == '') {
				$('#domtic_banknmmsg').html("Enter The Bank Name !");
				$('#errordomtic_banknm').show().delay(6000).fadeOut();
				$('#domtic_banknm').focus();
				IsValid = false;
			} else if (accunt_type == 'Domestic' && domtic_branchnam == '') {
				$('#domtic_branchnammsg').html("Enter The Branch Name !");
				$('#errordomtic_branchnam').show().delay(6000).fadeOut();
				$('#domtic_branchnam').focus();
				IsValid = false;
			} else if (accunt_type == 'Domestic' && domtic_ifsc == '') {
				$('#domtic_ifscmsg').html("Enter The IFSC Code !");
				$('#errordomtic_ifsc').show().delay(6000).fadeOut();
				$('#domtic_ifsc').focus();
				IsValid = false;
			} else if (accunt_type == 'International' && intrntnal_account_no == '') {
				$('#intrntnal_account_nomsg').html("Enter The Account Number !");
				$('#errorintrntnal_account_no').show().delay(6000).fadeOut();
				$('#intrntnal_account_no').focus();
				IsValid = false;
			} else if (accunt_type == 'International' && intrntnal_reaccount_no == '') {
				$('#reenter_intrnal_account_nomsg').html("Enter The Account Number !");
				$('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
				$('#reenter_intrnal_account_no').focus();
				IsValid = false;
			} else if (intrntnal_reaccount_no != intrntnal_account_no) {
				$('#reenter_intrnal_account_nomsg').html("Account number and Re-enter account number dose not match !");
				$('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
				$('#reenter_intrnal_account_no').focus();
				IsValid = false;
			} else if (accunt_type == 'International' && intrntnal_banknm == '') {
				$('#intrntnal_banknmmsg').html("Enter The Bank Name !");
				$('#errorintrntnal_banknm').show().delay(6000).fadeOut();
				$('#intrntnal_banknm').focus();
				IsValid = false;
			} else if (accunt_type == 'International' && intrntnal_branchnam == '') {
				$('#intrntnal_branchnammsg').html("Enter The Branch Name !");
				$('#errorintrntnal_branchnam').show().delay(6000).fadeOut();
				$('#intrntnal_branchnam').focus();
				IsValid = false;
			} else if (accunt_type == 'International' && swift_code == '') {
				$('#swift_codemsg').html("Enter The SWIFT Code !");
				$('#errorswift_code').show().delay(6000).fadeOut();
				$('#swift_code').focus();
				IsValid = false;
			} else if (bnkdtls_attch == '' && oldbnkdtls_attch == '') {
				$('#bnkdtls_attchmsg').html("Provide Bank Details Attachment !");
				$('#errorbnkdtls_attch').show().delay(6000).fadeOut();
				$('#bnkdtls_attch').focus();
				IsValid = false;
			} else if (bhimscrnshot_attch == '' && oldbhimscrnshot_attch == '') {
				$('#bhimscrnshot_attchmsg').html("Provide Bhim Screenshot Attachment !");
				$('#errorbhimscrnshot_attch').show().delay(6000).fadeOut();
				$('#bhimscrnshot_attch').focus();
				IsValid = false;
			} else if (reqmsg == '') {
				$('#reqmsgmsg').html("Enter Message Or Remarks !");
				$('#errorreqmsg').show().delay(6000).fadeOut();
				$('#reqmsg').focus();
				IsValid = false;
			}
			return IsValid;
		}
	});
</script>
<!--start Beneficiary-->
<script>
	function getBeneficiarydtls() {
		var sbtypid = $('#subtype').val();


		var currentBeneficiary = $("#beneficiary_nm").val();

		if (sbtypid != '') {
			// 1. Get Beneficiaries
			$.ajax({
				url: 'get_beneficiarydtls.php',
				data: {
					sbtypid: sbtypid
				},
				type: 'POST',
				success: function(response) {
					var resp = $.trim(response);
					$("#beneficiary_nm").html(resp);


					if (currentBeneficiary) {
						$("#beneficiary_nm").val(currentBeneficiary);

						if ($("#beneficiary_nm").val() === null) {
							$("#beneficiary_nm").val('');
						}
					}
				}
			});

			// 2. Get Org / Prj / Subprj for this Subtype
			$.ajax({
				url: 'get_subtype_org_prj.php',
				data: {
					subtype_id: sbtypid
				},
				type: 'POST',
				dataType: 'json',
				success: function(resp) {
					if (resp && resp.status == 1) {
						$("#org_name").val(resp.org_name || 'Not Available');
						$("#prj_name").val(resp.prj_name || 'Not Available');
						$("#subprj_name").val(resp.subprj_name || 'Not Available');
						$("#org_id").val(resp.org_id || '');
						$("#prj_id").val(resp.prj_id || '');
						$("#subprj_id").val(resp.subprj_id || '');
					} else {
						clearSubtypeDetails();
					}
				},
				error: function() {
					clearSubtypeDetails();
				}
			});
		} else {
			$("#beneficiary_nm").html("<option value=''>Pick A Valid SubType</option>");
			clearSubtypeDetails();
		}
	}

	function clearSubtypeDetails() {
		$("#org_name, #prj_name, #subprj_name").val('');
		$("#org_id, #prj_id, #subprj_id").val('');
	}
	/* Populate Org / Prj / SubPrj on Edit-page load */
	$(document).ready(function() {
		<?php if (isset($_GET['id']) && !empty($row->subtype)): ?>
			getBeneficiarydtls();
		<?php endif; ?>
	});
	$(document).ready(function() { //allow only 11 char or digit
		$('input[name="domtic_ifsc"]').attr({
			maxLength: 11
		});
	});


	$(document).ready(function() { //allow only number
		// $('.numbr').each(function() {
		//   $(this).keyup(function(){
		//     this.value = this.value.replace(/[^0-9 ]/g,'');
		//   });
		// });

		// $('.alphbt').each(function(){
		//   $(this).keyup(function(){
		//     this.value = this.value.replace(/^[a-zA-Z ]*$/,'');
		//   });

		// });
	});
	$(document).ready(function() {
		$('#accunt_type').change(function() {
			if (this.value == 'Domestic') {
				$('#domesticdtls').show();
				$('#internationaldtls').hide();
			} else if (this.value == 'International') {
				$('#internationaldtls').show();
				$('#domesticdtls').hide();
			} else {
				$('#domesticdtls').hide();
				$('#internationaldtls').hide();
			}
		});
	});
</script>
<?php if (isset($msg)) { ?>
	<script type="text/javascript">
		$(document).ready(function() {
			swal({
				title: 'FINANCE!',
				text: '<?= $msg; ?> !',
				type: 'success',
				confirmButtonColor: '#27934b',
				confirmButtonText: 'Ok'
			}).then((result) => {
				if (result.value == true) {
					window.location = "beneficiary_acuntlist.php";
				}
			});
		});
	</script>
<?php
}
if (isset($errormsg)) { ?>
	<script type="text/javascript">
		$(document).ready(function() {
			swal({
				title: 'FINANCE!',
				text: '<?= $errormsg; ?> !',
				type: 'error',
				confirmButtonColor: '#b72727',
				confirmButtonText: 'Ok'
			}).then((result) => {
				if (result.value == true) {
					window.location = "beneficiary_acuntlist.php";
				}
			});
		});
	</script>
<?php
}
?>
<div id="page-wrapper">
	<div class="container-fluid">
		<section class="top-sec">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<h4 class="alert-success p-3 text-center"><?php if (isset($_GET['id'])) {
																	echo "Update Beneficiary Account";
																} else {
																	echo "Add Beneficiary Account";
																} ?>
						<span class="float-right list_icon mt-1">
							<a onclick="javascript:location.href='beneficiary_acuntlist.php'"><i class="fa-solid fa-square-left fa-2xl"></i></a>
						</span>
					</h4>
				</div>
			</div>
			<!-- /.row -->
			<div class="row">
				<!-- Body Starts Here -->
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="col-md-12" id="responseerror" style="display:none;" align="center"></div>
					<?php //if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } 
					?>
					<form name="form" method="post" class="forms-sample" style="margin-left: 5px;" enctype="multipart/form-data" id="<?php echo isset($_GET['id']) ? 'beneeditform' : 'beneform'; ?>">
						<fieldset>
							<legend>
								<h5><b style="color: #752c2c;">Details: </b></h5><span style="font-size: 11px; font-weight: bolder; color: #8e7038;">** Kindly don't refresh the page while entering Beneficiary Account Details.</span>
							</legend>
							<!----------->
							<div class="row">
								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
									<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
										<div class="form-group">
											<label for="subtype">SubType</label>
											<div id="subtypediv">
												<select class="form-control select2" name="subtype" id="subtype" onchange="getBeneficiarydtls();">
													<?php
													$getsubtypqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith`!='Indivisual' AND `lnkwith`!='' ORDER BY subtypenm ASC");
													echo "<option value=''>-- Select SubType --</option>";
													$selected = "selected";
													while ($fthsbtyp = mysqli_fetch_object($getsubtypqr)) {
														if (isset($_GET['id'])) {
													?>
															<option value="<?php echo $fthsbtyp->id; ?>" <?php if ($row->subtype == $fthsbtyp->id) {
																												echo $selected;
																											} ?>><?php echo $fthsbtyp->subtypenm; ?></option>
													<?php
														} else {
															echo "<option value='" . $fthsbtyp->id . "'>" . $fthsbtyp->subtypenm . "</option>";
														}
													}
													?>
												</select>
											</div>
											<div class="col-md-12" id="errorsubtype" style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="subtypemsg"></strong>
											</div>
										</div>
									</div>
									<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
										<div class="form-group">
											<label for="beneficiary_nm">Beneficiary</label>
											<div id="beneficiary_nmdiv">
												<select class="form-control select2" name="beneficiary_nm" id="beneficiary_nm">
													<?php
													$sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$row->subtype'");
													$selected = "selected";
													echo "<option value=''>-- Select Beneficiary --</option>";
													$res = mysqli_fetch_object($sql);
													$lnkwith = $res->lnkwith;
													$col_nm = $res->col_nm;
													$beneficiary_nmid = $row->beneficiary_nm;

													if ($col_nm != '') {
														if ($lnkwith == "prj_supplier") {
															$col_nm_status = " WHERE `sup_status`='1' AND `status`= '1' ";
														}
														if ($lnkwith == "prj_vendor") {
															$col_nm_status = " WHERE `vendor_status`='1' AND `status`= '1' ";
														}
														if ($lnkwith == "prj_transport") {
															$col_nm_status = " WHERE `tport_status`='1' AND `status`= '1' ";
														}
														if ($lnkwith == "fin_customers") {
															$col_nm_status = " WHERE `cust_status`='1' AND `status`= '1' ";
														}
														if ($lnkwith == "prj_creditor") {
															$col_nm_status = " WHERE `cred_status`='1' AND `status`= '1' ";
														}
														if ($lnkwith == "mstr_emp") {
															$col_nm_status = " WHERE `status`='1' ";
														}
														if ($lnkwith == "fin_gst_slab") {
															$col_nm_status = " WHERE `status`='1' ";
														}
														if ($lnkwith == "prj_optr_master") {
															$col_nm_status = " WHERE `approvalstatus`='2' ";
														}
														$qury = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith $col_nm_status");
														while ($row1 = mysqli_fetch_object($qury)) {
															if (isset($_GET['id'])) {
													?>
																<option value="<?php echo $row1->id ?>" <?php if ($row->beneficiary_nm == $row1->id) {
																											echo $selected;
																										} ?>><?php echo $row1->$col_nm; ?></option>
													<?php
															} else {
																echo "<option value='" . $row1->id . "'>" . $row1->$col_nm . "</option>";
															}
														}
													}
													?>
												</select>
											</div>
											<div class="col-md-12" id="errorbeneficiary_nm" style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="beneficiary_nmmsg"></strong>
											</div>
										</div>
									</div>
									<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
										<div class="form-group">
											<label for="accunt_type">Account Type</label>
											<div id="accunt_typediv">
												<select class="form-control" name="accunt_type" id="accunt_type">
													<option value="">-- Select Account Type --</option>
													<?php if (isset($_GET['id'])) { ?>
														<option value="Domestic" <?php if ($row->accunt_type == 'Domestic') {
																						echo "selected";
																					} ?>>Domestic</option>
														<option value="International" <?php if ($row->accunt_type == 'International') {
																							echo "selected";
																						} ?>>International</option>
													<?php
													} else {
													?>
														<option value="Domestic">Domestic</option>
														<option value="International">International</option>
													<?php
													}  ?>
												</select>
											</div>
											<div class="col-md-12" id="erroraccunt_type" style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="accunt_typemsg"></strong>
											</div>
										</div>
									</div>

									<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
										<div class="form-group">
											<label for="org_name">Organisation:</label>
											<input type="text" class="form-control" id="org_name" readonly>
											<input type="hidden" name="org_id" id="org_id" value="<?php echo $row->org_id ?? ''; ?>">
										</div>
									</div>
									<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
										<div class="form-group">
											<label for="prj_name">Project:</label>
											<input type="text" class="form-control" id="prj_name" readonly>
											<input type="hidden" name="prj_id" id="prj_id" value="<?php echo $row->prj_id ?? ''; ?>">
										</div>
									</div>
									<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
										<div class="form-group">
											<label for="subprj_name">Sub Project:</label>
											<input type="text" class="form-control" id="subprj_name" readonly>
											<input type="hidden" name="subprj_id" id="subprj_id" value="<?php echo $row->subprj_id ?? ''; ?>">
										</div>
									</div>
								</div>
								<!--- Start Domestic--->
								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="domesticdtls" <?php if (!(isset($_GET['id']) && ($row->accunt_type == 'Domestic'))) {
																											echo "style='display: none;'";
																										} ?>>
									<div class="form-row">
										<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
											<div class="form-group">
												<label for="domtic_account_no">Account Number</label>

												<div class="input-group">
													<input type="password"
														class="form-control numbr"
														name="domtic_account_no"
														id="domtic_account_no"
														placeholder="Enter Account Number"
														
														value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'Domestic')) {
																	echo htmlspecialchars($row->account_no);
																} ?>"
														autocomplete="off"
														onCopy="return false"
														onDrag="return false"
														onDrop="return false"
														onPaste="return false">

													<span class="input-group-addon"
														style="cursor:pointer;"
														onclick="toggleAccountNumber('domtic_account_no', this)">
														<i class="fa fa-eye"></i>
													</span>
												</div>
											</div>
										</div>
										<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
											<div class="form-group">
												<label for="reenter_account_no">Re enter Account Number</label>
												<input type="text" class="form-control numbr" name="reenter_account_no" id="reenter_account_no" placeholder="ReEnter Account Number" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'Domestic')) {
																																																echo $row->account_no;
																																															} ?>" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
											</div>
											<div class="col-md-12" id="errorreenter_account_no" style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="reenter_account_nomsg"></strong>
											</div>
										</div>
										<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
											<div class="form-group">
												<label for="domtic_banknm">Bank Name</label>
												<input type="text" class="form-control alphbt" name="domtic_banknm" id="domtic_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'Domestic')) {
																																																								echo $row->banknm;
																																																							} ?>" autocomplete="off">
											</div>
											<div class="col-md-12" id="errordomtic_banknm" style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="domtic_banknmmsg"></strong>
											</div>
										</div>
										<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
											<div class="form-group">
												<label for="domtic_branchnam">Branch Name</label>
												<input type="text" class="form-control" name="domtic_branchnam" id="domtic_branchnam" placeholder="Enter Branch Name" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'Domestic')) {
																																													echo $row->branchnam;
																																												} ?>" autocomplete="off">
											</div>
											<div class="col-lg-12 col-md-12 col-sm-12" id="errordomtic_branchnam" style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="domtic_branchnammsg"></strong>
											</div>
										</div>
										<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="ifscdtls">
											<div class="form-group">
												<label for="domtic_ifsc">IFSC Code</label>
												<input type="text" class="form-control" name="domtic_ifsc" id="domtic_ifsc" placeholder="Enter IFSC Code" maxlength="11" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'Domestic')) {
																																													echo $row->domtic_ifsc;
																																												} ?>" autocomplete="off">
											</div>
											<div class="col-md-12" id="errordomtic_ifsc" style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="domtic_ifscmsg"></strong>
											</div>
										</div>
									</div>
								</div>
								<!---- end  Domestic--->
								<!--- Start International--->
								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="internationaldtls" <?php if (!(isset($_GET['id']) && ($row->accunt_type == 'International'))) {
																												echo "style='display: none;'";
																											} ?>>
									<div class="form-row">
										<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
											<div class="form-group">
												<label for="intrntnal_account_no">Account Number</label>

												<div class="input-group">
													<input type="password"
														class="form-control numbr"
														name="intrntnal_account_no"
														id="intrntnal_account_no"
														placeholder="Enter Account Number"
														
														value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'International')) {
																	echo htmlspecialchars($row->account_no);
																} ?>"
														autocomplete="off"
														onCopy="return false"
														onDrag="return false"
														onDrop="return false"
														onPaste="return false">

													<span class="input-group-addon"
														style="cursor:pointer;"
														onclick="toggleAccountNumber('intrntnal_account_no', this)">
														<i class="fa fa-eye"></i>
													</span>
												</div>
											</div>
										</div>
										<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
											<div class="form-group">
												<label for="reenter_intrnal_account_no">Re enter Account Number</label>
												<input type="text" class="form-control numbr" name="reenter_intrnal_account_no" id="reenter_intrnal_account_no" placeholder="ReEnter Account Number" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'International')) {
																																																				echo $row->account_no;
																																																			} ?>" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
											</div>
											<div class="col-md-12" id="errorreenter_intrnal_account_no" style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="reenter_intrnal_account_nomsg"></strong>
											</div>
										</div>
										<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
											<div class="form-group">
												<label for="intrntnal_banknm">Bank Name</label>
												<input type="text" class="form-control alphbt" name="intrntnal_banknm" id="intrntnal_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'International')) {
																																																									echo $row->banknm;
																																																								} ?>" autocomplete="off">
											</div>
											<div class="col-md-12" id="errorintrntnal_banknm" style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="intrntnal_banknmmsg"></strong>
											</div>
										</div>
										<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
											<div class="form-group">
												<label for="intrntnal_branchnam">Branch Name</label>
												<input type="text" class="form-control" name="intrntnal_branchnam" id="intrntnal_branchnam" placeholder="Enter Branch Name" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'International')) {
																																														echo $row->branchnam;
																																													} ?>" autocomplete="off">
											</div>
											<div class="col-md-12" id="errorintrntnal_branchnam" style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="intrntnal_branchnammsg"></strong>
											</div>
										</div>
										<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="swift_codedtls">
											<div class="form-group">
												<label for="swift_code">SWIFT Code</label>
												<input type="text" class="form-control" name="swift_code" id="swift_code" placeholder="Enter SWIFT Code" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'International')) {
																																									echo $row->swift_code;
																																								} ?>" autocomplete="off">
											</div>
											<div class="col-md-12" id="errorswift_code," style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="swift_code,msg"></strong>
											</div>
										</div>
									</div>
								</div>
								<!--- End International--->
								<div class="col-lg-12">
									<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
										<div class="form-group imgDiv">
											<label for="bnkdtls_attch">Passbook Details</label>
											<input type="file" name="bnkdtls_attch" id="<?php if (isset($_GET['id'])) {
																							echo "attchmnt1";
																						} else {
																							echo "bnkdtls_attch";
																						} ?>" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" value="<?php if (isset($_GET['id'])) {
																																											echo $row->bnkdtls_attch;
																																										} ?>">
											<span style="font-size:12px;" class="text-primary">(Upload passbook front page ) Only JPG,JPEG,PNG Image allowed.</span>
											<?php
											if (isset($_GET['id'])) {
												if ($row->bnkdtls_attch != '') { ?>
													<img src="<?php echo 'images/bnkdtls_attch/' . $row->bnkdtls_attch; ?>" height=80 width=80 class="thumbnail">
													<input type="hidden" name="oldbnkdtls_attch" id="oldbnkdtls_attch" value="<?php echo $row->bnkdtls_attch; ?> " class="form-control">
											<?php
												}
											} ?>
											<div class="col-md-12" id="errorbnkdtls_attch" style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="bnkdtls_attchmsg"></strong>
											</div>
										</div>
									</div>
									<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
										<div class="form-group imgDiv">
											<label for="chqbook_attch">Cheque Book</label>
											<input type="file" name="chqbook_attch" id="<?php if (isset($_GET['id'])) {
																							echo "attchmnt_edit";
																						} else {
																							echo "chqbook_attch";
																						} ?>" class="form-control chqbook_attch" autocomplete="off" accept=".jpg, .jpeg, .png" value="<?php if (isset($_GET['id'])) {
																																															echo $row->chqbook_attch;
																																														} ?>">
											<span style="font-size:12px;" class="text-primary">(Upload cheque book front page ) Only JPG,JPEG,PNG Image allowed.</span>
											<?php
											if (isset($_GET['id'])) {
												if ($row->chqbook_attch != '') { ?>
													<img src="<?php echo 'images/chqbook_attachmnt/' . $row->chqbook_attch; ?>" height=80 width=80 class="thumbnail">
													<input type="hidden" name="oldchqbook_attch" id="oldchqbook_attch" value="<?php echo $row->chqbook_attch; ?> " class="form-control">


													<input type="hidden" name="apiAttachVerifi" id="apiAttachVerifi" value="<?php echo $row->verifyStatus; ?>">
													<input type="hidden" name="apiAttachVerifiMsg" id="apiAttachVerifiMsg" value="<?php echo $row->verifyReason; ?>">
													<small class="text-danger error-msg" id="err-apiAttachVerifi0"></small>

													<span data-toggle="tooltip" data-placement="top" <?php if ($row->verifyStatus == 1): ?> title="✔ Verified" style="cursor:pointer;" <?php elseif ($row->verifyStatus == 2): ?> title="✘ Unverified: <?= htmlspecialchars($row->verifyReason); ?>" style="cursor:pointer;" <?php endif; ?>>
														<a href="images/chqbook_attachmnt/<?= htmlspecialchars($row->chqbook_attch); ?>" target="_blank"><?= $row->chqbook_attch;  ?></a>
													</span>
												<?php
												} else {
												?>
													<input type="hidden" name="apiAttachVerifi" id="apiAttachVerifi" value="0">
													<input type="hidden" name="apiAttachVerifiMsg" id="apiAttachVerifiMsg" value="Not Found">
													<small class="text-danger error-msg" id="err-apiAttachVerifi0"></small>
												<?php
												}
											} else {
												?>
												<input type="hidden" name="apiAttachVerifi" id="apiAttachVerifi" value="0">
												<input type="hidden" name="apiAttachVerifiMsg" id="apiAttachVerifiMsg" value="Not Found">
												<small class="text-danger error-msg" id="err-apiAttachVerifi0"></small>
											<?php
											} ?>
											<div class="col-md-12" id="errorchqbook_attch" style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="chqbook_attchmsg"></strong>
											</div>
										</div>
									</div>
									<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
										<div class="form-group imgDiv">
											<label for="bhimscrnshot_attch">Bhim Screenshot</label>
											<input type="file" name="bhimscrnshot_attch" id="<?php if (isset($_GET['id'])) {
																									echo "attchmnt2";
																								} else {
																									echo "bhimscrnshot_attch";
																								} ?>" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png">
											<span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>
											<?php
											if (isset($_GET['id'])) {
												if ($row->bhimscrnshot_attch != '') { ?>
													<img src="<?php echo 'images/bhimscreenshot_attch/' . $row->bhimscrnshot_attch; ?>" height=80 width=80 class="thumbnail">
													<input type="hidden" name="oldbhimscrnshot_attch" value="<?php echo $row->bhimscrnshot_attch; ?> " class="form-control">
											<?php
												}
											} ?>
											<div class="col-md-12" id="errorbhimscrnshot_attch" style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="bhimscrnshot_attchmsg"></strong>
											</div>
										</div>
									</div>
									<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
										<div class="form-group">
											<label for="reqmsg">Message/Remarks</label>
											<input type="hidden" name="menuid" id="menuid" value="<?php echo $_GET['menuid']; ?> " class="form-control">
											<input type="hidden" name="deptid" id="deptid" value="<?php echo $deptid; ?> " class="form-control">
											<input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid; ?> " class="form-control">
											<input type="hidden" name="rowid" id="rowid" value="<?php if (isset($_GET['id'])) {
																									echo $_GET['id'];
																								} else {
																									echo "";
																								} ?> " class="form-control">
											<textarea class="form-control" name="reqmsg" id="reqmsg" rows="3" placeholder="Any Remarks or Message" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) {
																																																echo $row->reqmsg;
																																															} ?></textarea>
											<div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
												<strong style="color:red;font-size: 12px;" id="reqmsgmsg"></strong>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-lg-12">
									<div class="form-group">
										<input type="submit" name="<?php if (isset($_GET['id'])) {
																		echo "updatesbmt";
																	} else {
																		echo "submit";
																	} ?>" id="submit" value="<?php if (isset($_GET['id'])) {
																									echo "UPDATE";
																								} else {
																									echo "ADD";
																								} ?>" class="btn btn-success mr-2 submit1" style="margin-top: 15px; float: right;">
									</div>
								</div>
							</div>
						</fieldset>
					</form>
				</div>
				<!-- //Body Ends Here -->
			</div>
			<!-- /.row -->
		</section>
		<!-- Attachment modal for cheque book image start-->
		<div class="modal fade" id="verifyModal" tabindex="-1" role="dialog">
			<div class="modal-dialog premium-modal" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title" id="Modal_title">Attachment Verification</h4>
					</div>
					<div class="modal-body">
						<div class="progress" style="height: 10px; margin-bottom: 20px;">
							<div id="verifyProgressBar" class="progress-bar progress-bar-striped active" role="progressbar" style="width: 0%;"></div>
						</div>
						<div id="verifyList"></div>
						<div id="finalStatus" style="display:none;"></div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-warning" id="RemoveInvalidBtn" style="display:none;">Remove Invalid</button>
						<button type="button" class="btn btn-primary" id="SubmitAllBtn" style="display:none;">Submit</button>
						<button type="button" class="btn btn-default" id="CloseModal">Close</button>
					</div>
				</div>
			</div>
		</div>
		<!-- Attachment modal for cheque book image end-->
	</div>
</div>
<!-- /#page-wrapper -->
<script>
	$(document).ready(function() {
		$('[data-toggle="tooltip"]').tooltip();
	});
</script>
<script>
	//     $(document).ready(function(){
	//       var acunt_num= false;
	//       $("#intrntnal_account_no,#domtic_account_no").keyup(function(){
	//         var account_numbr = $(this).val().trim();
	//         if(account_numbr != ''){
	//           $.ajax({
	//             url:'getcheck_avaibility.php',
	//             type: 'POST',
	//             data: {action:"check_accuntno", account_numbr:account_numbr},
	//             success: function(response){
	//               if (response == 1 ) {
	//                 acunt_num = false;
	//                 $("#domtic_account_nomsg,#intrntnal_account_nomsg").html("! Sorry.. Account Number Not Available");

	//                 $("#errordomtic_account_no,#errorintrntnal_account_no").show().delay(6000).fadeOut();
	//                 $('.submit1').prop('disabled', true);
	//               }else if(response == 0) {
	//                 acunt_num = true;
	//                 $('.submit1').prop('disabled', false);
	//                 $("#errordomtic_account_no,#errorintrntnal_account_no").hide();

	//               }

	//             }

	//           });

	//         }
	//         else{

	//           $("#intrntnal_account_no,#domtic_account_no").val(''); 

	//         }

	//       });

	//     });
</script>
<!--New validation-->
<script>
	function toggleAccountNumber(inputId, toggleElement) {
		var input = document.getElementById(inputId);
		var icon = toggleElement.querySelector('i');

		if (input.type === 'password') {
			input.type = 'text';
			icon.classList.remove('fa-eye');
			icon.classList.add('fa-eye-slash');
		} else {
			input.type = 'password';
			icon.classList.remove('fa-eye-slash');
			icon.classList.add('fa-eye');
		}
	}
	$(document).ready(function() {
		var acunt_num = false;
		$("#intrntnal_account_no,#domtic_account_no").keyup(function() {
			var account_numbr = $(this).val().trim();
			if (account_numbr != '') {
				$.ajax({
					url: 'getcheck_avaibility.php',
					type: 'POST',
					data: {
						action: "check_accuntno",
						account_numbr: account_numbr,
						rowid: $("#rowid").val(), // hidden input for edit
						subtype: $("#subtype").val(), // hidden / dropdown
						beneficiary_nm: $("#beneficiary_nm").val() // hidden / dropdown
					},
					success: function(response) {
						if (response == 1) {
							// Already exists
							acunt_num = false;
							$("#domtic_account_nomsg,#intrntnal_account_nomsg")
								.html("Sorry.. Account Number already exists");
							$("#errordomtic_account_no,#errorintrntnal_account_no")
								.show().delay(6000).fadeOut();
							$('.submit1').prop('disabled', true);

						} else if (response == 2) {
							// Exists but with different PAN
							acunt_num = false;
							$("#domtic_account_nomsg,#intrntnal_account_nomsg")
								.html("Account already exists with a different PAN");
							$("#errordomtic_account_no,#errorintrntnal_account_no")
								.show().delay(6000).fadeOut();
							$('.submit1').prop('disabled', true);

						} else if (response == 0) {
							// Available
							acunt_num = true;
							$('.submit1').prop('disabled', false);
							$("#domtic_account_nomsg,#intrntnal_account_nomsg")
								.html("Account number available");
							$("#errordomtic_account_no,#errorintrntnal_account_no").hide();
						} else if (response == 3) {
							acunt_num = false;
							$("#domtic_account_nomsg,#intrntnal_account_nomsg")
								.html("PAN numbers are missing. Please update PAN.");
							$("#errordomtic_account_no,#errorintrntnal_account_no").show().delay(6000).fadeOut();
							$('.submit1').prop('disabled', true);
						} else if (response == 4) {
							acunt_num = false;
							$("#domtic_account_nomsg,#intrntnal_account_nomsg")
								.html("Same beneficiary with this account number already exists");
							$("#errordomtic_account_no,#errorintrntnal_account_no").show().delay(6000).fadeOut();
							$('.submit1').prop('disabled', true);

						} else {
							// Unexpected
							acunt_num = false;
							$("#domtic_account_nomsg,#intrntnal_account_nomsg")
								.html("Error checking availability");
							$('.submit1').prop('disabled', true);
						}
					},
					error: function() {
						acunt_num = false;
						$("#domtic_account_nomsg,#intrntnal_account_nomsg")
							.html("Server error, please try again.");
						$('.submit1').prop('disabled', true);
					}
				});
			} else {
				$("#intrntnal_account_no,#domtic_account_no").val('');
				$("#domtic_account_nomsg,#intrntnal_account_nomsg").html("");
				$('.submit1').prop('disabled', false);
			}
		});
	});
</script>
<!--End New Validation-->
<script type="text/javascript">
	$(document).ready(function() {
		ezoom.onInit($('.imgDiv img'), {
			hideControlBtn: false,
			onClose: function(result) {
				console.log(result);
			},
			onRotate: function(result) {
				console.log(result);
			},
		});

	});

	function generateRandomNumber($length = 20) {
		$number = '';
		for ($i = 0; $i < $length; $i++) {
			$number. = random_int(0, 9);
		}
		return $number;
	}
</script>
<!-- Attachmetn AI verificaiton script -->
<script>
	$(document).on("change", ".chqbook_attch", function() {
		let input = this;
		let files = Array.from(input.files);

		let match = input.id.match(/\d+/);
		let rowIndex = match ? match[0] : "";

		let hiddenField = $("#apiAttachVerifi" + rowIndex);
		let messageField = $("#apiAttachVerifiMsg" + rowIndex);
		let badge = $("#fileCount" + rowIndex);

		if (!files.length) {
			hiddenField.val(0);
			messageField.val("");
			badge.hide();
			return;
		}

		// --- API Configuration ---
		var ApiLink = "https://sieplindia.co.in/test_api/cheque_val_log/extract.php";
		var apiKey = "teamndisuryainternational019283";
		var needsVerification = true;

		// --- UI Reset ---
		$("#verifyList").html("");
		$("#finalStatus").hide().html("");
		$("#RemoveInvalidBtn, #SubmitAllBtn").hide();
		$("#verifyProgressBar").css("width", "0%").removeClass("progress-bar-success progress-bar-danger");

		$("#verifyModal").modal({
			backdrop: 'static',
			keyboard: false
		});

		$("#CloseModal").prop("disabled", true).html('<i class="glyphicon glyphicon-refresh glyphicon-spin"></i> Verifying...');

		let totalFiles = files.length;
		let completed = 0;
		let individualStatuses = [];
		let individualMessages = [];

		files.forEach((file, index) => {
			$("#verifyList").append(`
                <div class="verify-row" id="file_row_${index}">
                    <span class="file-name">${file.name}</span>
                    <span class="status-label status-loading" id="status_${index}">
                        <i class="glyphicon glyphicon-refresh glyphicon-spin"></i> Waiting
                    </span>
                </div>
            `);
		});

		function verifyFile(index) {
			if (index >= totalFiles) {
				finalizeUI();
				return;
			}

			let formData = new FormData();
			formData.append('image', files[index]);

			fetch(ApiLink, {
					method: "POST",
					headers: {
						"x-api-key": apiKey
					},
					body: formData
				})
				.then(res => res.json())
				.then(data => {
					//--- Check if the API returned SUCCESS or VALID
					let isSuccess = (data.status === "SUCCESS" || data.status === "VALID");
					let msg = isSuccess ? "Verified" : (data.message || "Invalid Item");

					individualStatuses[index] = isSuccess ? 1 : 2;
					individualMessages[index] = msg.replace(/[|]/g, '-');

					if (isSuccess) {
						$(`#file_row_${index}`).addClass("success");
						$(`#status_${index}`).removeClass("status-loading").addClass("status-success").html("Verified");
					} else {
						$(`#file_row_${index}`).addClass("error");
						$(`#status_${index}`).removeClass("status-loading").addClass("status-error").html(individualMessages[index]);
					}
				})
				.catch(() => {
					individualStatuses[index] = 2;
					individualMessages[index] = "Connection Error";
					$(`#file_row_${index}`).addClass("error");
					$(`#status_${index}`).html("Error");
				})
				.finally(() => {
					completed++;
					$("#verifyProgressBar").css("width", Math.round((completed / totalFiles) * 100) + "%");
					verifyFile(index + 1);
				});
		}

		function finalizeUI() {
			hiddenField.val(individualStatuses.join(','));
			messageField.val(individualMessages.join('|'));
			$("#finalStatus").fadeIn();
			$("#CloseModal").prop("disabled", false).show().html("Close");

			if (individualStatuses.every(s => s === 1)) {
				$("#verifyProgressBar").addClass("progress-bar-success");
				$("#finalStatus").html("All attachments verified.");
			} else {
				$("#verifyProgressBar").addClass("progress-bar-danger");
				$("#finalStatus").html("Verification Completed. Check results.");
			}
			$("#SubmitAllBtn, #RemoveInvalidBtn").show();
		}

		// --- BUTTON HANDLERS  ---

		// Remove Invalid Button
		$("#RemoveInvalidBtn").off("click").on("click", function() {
			let dt = new DataTransfer();
			let newStatuses = [];
			let newMessages = [];

			individualStatuses.forEach((s, i) => {
				if (s === 1) {
					dt.items.add(files[i]);
					newStatuses.push(1);
					newMessages.push(individualMessages[i]);
				}
			});

			input.files = dt.files; //--- Update the file input
			hiddenField.val(newStatuses.join(','));
			messageField.val(newMessages.join('|'));

			//--- Update badge text if you have one
			if (badge.length) badge.text(input.files.length + " Files").show();

			$("#verifyModal").modal("hide");
		});

		//--- Submit Button
		$("#SubmitAllBtn").off("click").on("click", function() {
			if (badge.length) badge.text(input.files.length + " Files").show();
			$("#verifyModal").modal("hide");
		});
		verifyFile(0);
	});
	//---Close 
	$(document).on("click", "#CloseModal", function() {
		$("#chqbook_attch").val("");
		$("#apiAttachVerifi0").val("0");
		$("#apiAttachVerifiMsg0").val("Not Found");
		$("#fileCount0").hide();
		$("#verifyModal").modal("hide");
	});
</script>


<?php require_once('../../new_footer.php');  //== footer 
?>