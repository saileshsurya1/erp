<?php 
require_once('../../auth.php');
require_once('../../config.php');

$venid = $_GET['id'];

$design  = "";
$vencode  = "";
$contact_nm  = "";
$pin  = "";
$vendor_bank  = "";
$vendor_account  = "";
$vendor_ifsc  = "";
$vendor_pan  = "";
$vendor_address  = "";
$vendor_altno  = "";
$vendor_mail  = "";
$vendor_contact  = "";
$tin_no  = "";


$fetch_emp = mysqli_query($con,"select * from prj_vendor where id='$venid'") or die(mysqli_error($con));
while($frow = mysqli_fetch_object($fetch_emp))
{
	$vendor_bank = $frow->vendor_bank;
	$vendor_account  = $frow->vendor_account;
	$vendor_ifsc  = $frow->vendor_ifsc ;
	$vendor_pan  = $frow->vendor_pan ;
	$vendor_address  = $frow->vendor_address ;
	$vendor_altno = $frow->vendor_altno ;
	$vendor_mail  = $frow->vendor_mail ;
	$vendor_contact  = $frow->vendor_contact ;
	$tin_no  = $frow->tin_no ;
	$design  = $frow->desgn ;
	$vencode  = $frow->vendor_code ;
	$contact_nm  = $frow->contact_name ;
	$contact_nm  = $frow->contact_name ;
	$brnch_addrs  = $frow->brnch_addrs ;
	$pin  = $frow->pin ;
	
}

 ?>

<?php
$cdt = date('Y-m-d');
$ssid = $_SESSION['ERP_SESS_ID'];
?>
						   
							<div class="col-lg-2">
								<div class="form-group">
									<label><b>Firm / Vendor Code</b></label>
									<input type="text" readonly name="ven_code" id="ven_code" class="form-control" value="<?php echo $vencode; ?>">
								</div>
							</div>


							<div class="col-lg-2">
								<div class="form-group">
									<label><b>Account No.</b></label>
									<input type="text" readonly name="account_no" id="account_no" value="<?php echo $vendor_account; ?>" class="form-control" >
								</div>
							</div>


							<div class="col-lg-2">
								<div class="form-group">
									<label><b>Contact Name</b></label>
									<input type="text" readonly name="contact_nm" id="contact_nm" class="form-control" value="<?php echo $contact_nm; ?>">
								</div>
							</div>


							<div class="col-lg-6">
								<div class="form-group">
									<label><b>Address</b></label>
									<textarea readonly name="addrs" id="addrs" class="form-control"><?php echo $vendor_address; ?></textarea>
								</div>
							</div>


							<div class="col-lg-2">
								<div class="form-group">
									<label><b>Bank Name</b></label>
									<input type="text" readonly name="bnk_nm" id="bnk_nm" class="form-control" value="<?php echo $vendor_bank; ?>">
								</div>
							</div>


							<div class="col-lg-2">
								<div class="form-group">
									<label><b>Designation</b></label>
									<input type="text" readonly name="design" id="design" class="form-control" value="<?php echo $design; ?>">
								</div>
							</div>
							

							<div class="col-lg-2">
								<div class="form-group">
									<label><b>Pin</b></label>
									<input type="text" readonly name="pin" id="pin" class="form-control" value="<?php echo $pin; ?>">
								</div>
							</div>


							<div class="col-lg-2">
								<div class="form-group">
									<label><b>Branch Address</b></label>
									<input type="text" readonly name="branch_addr" id="branch_addr" class="form-control" value="<?php echo $brnch_addrs; ?>">
								</div>
							</div>
							
							<div class="col-lg-2">
								<div class="form-group">
									<label><b>Mobile No.</b></label>
									<input type="text" readonly name="mob" id="mob" class="form-control" value="<?php echo $vendor_contact; ?>">
								</div>
							</div>
							
							<div class="col-lg-2">
								<div class="form-group">
									<label><b>GSTIN No.</b></label>
									<input type="text" readonly name="gst_no" id="gst_no" class="form-control" value="<?php echo $tin_no; ?>">
								</div>
							</div>
							
							<div class="col-lg-2">
								<div class="form-group">
									<label><b>IFSC Code</b></label>
									<input type="text" readonly name="ifsc" id="ifsc" value="<?php echo $vendor_ifsc;?>" class="form-control">
								</div>
							</div>
							
							<div class="col-lg-2">
								<div class="form-group">
									<label><b>E-Mail</b></label>
									<input type="text" readonly name="emal" id="emal" class="form-control" value="<?php echo $vendor_mail; ?>">
								</div>
							</div>
							
							<div class="col-lg-2">
								<div class="form-group">
									<label><b>Pan No.</b></label>
									<input type="text" readonly name="pan" id="pan" value="<?php echo $vendor_pan;?>" class="form-control">
								</div>
							</div>
							
								<div class="col-lg-2">
								<div class="form-group">
									<label><b>Alternate Mobile</b></label>
									<input type="text" readonly name="alternet_mob" id="alternet_mob" value="<?php echo $vendor_altno; ?>" class="form-control">
								</div>
							</div>
							
						
							