<?php 
require_once('../../../auth.php');
require_once('../../../config.php'); 	
$secrytpe = $_GET['secrytpe'];

$id = $_GET['id'];
$organisation = $_GET['organisation'];

if($secrytpe == 'FD'){
	//echo "SELECT * FROM `fin_fddtls` WHERE `id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') AND `scnd_stgapv`='2' AND `status`='1' AND `remaingfd_amt` != '0.00' AND `orgnist`='$organisation' ORDER BY `id` DESC";
	$sqs = mysqli_query($con,"SELECT * FROM `fin_fddtls` WHERE `id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') AND `status`='1' AND `remaingfd_amt` != '0.00' AND `orgnist`='$organisation' AND `is_renew` = '0' ORDER BY `id` DESC") or die(mysqli_error($con));
}

if($secrytpe == 'BG'){
	$tdatel = date('Y-m-d');
	$sqs = mysqli_query($con,"SELECT * FROM `fin_bgdtls` WHERE `bgexpr_dt` > '$tdatel' AND `status`='1' AND `orgnstion`='$organisation' ORDER BY `id` DESC") or die(mysqli_error($con));
}?>

	<div class="col-lg-12">

		<div class="table-responsive">

			<?php 
			if($secrytpe =='FD' || $secrytpe =='BG')
			{?>

				<table id="aptbl" width="100%" class="table table-bordered" border="1">

					<tr>

						<th width="11%">Doc No</th>

						<th width="11%">Amount</th>

						<th width="10%">Used Amount</th>

						<th width="11%">Actual Remaining Amt</th>

						<th width="5%">Use Amount</th>

						<th width="8%">Remaining Amt</th>

						<th width="8%">Expiry Date</th>

						<th width="8%">Bank Name</th>

						<th width="8%">Bank Ifsc</th>

						<th width="9%">Status</th>

						<th width="8%">Attach</th>

					</tr>



					<tr id="loadalldeatils<?php echo $id;?>">

						<td>

							<div class="loadsub1">

								<select name="doc_no[]" id="doc_no" class="form-control doc_no" required onchange="docnochange(this.value,'<?php echo $secrytpe;?>','<?php echo $id;?>','<?php echo $organisation;?>')">

									<option value="">---Select---</option>

									<?php while($details = mysqli_fetch_array($sqs))

									{

										if($secrytpe == 'FD'){

											$id = $details['id'];

											$name = $details['fd_no'];

										}

										else if($secrytpe == 'BG'){

											$id = $details['id'];

											$name = $details['bgdoc_no'];

										}

										/* else if($secrytpe == 'DD'){

											$id = $details['id'];

											$name = $details['dd_no'];

										} */

									?>

										<option value="<?php echo $id; ?>"><?php echo $name; ?></option>

									<?php 

									}?>

								</select>

							</div>

						</td>



						<td><input type="text" name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" placeholder="Amount" readonly required /></td>



						<td><input type="text" name="amtfd_used[]" id="amtfd_used" class="form-control" placeholder="Used Amount" readonly /></td>



						<td><input type="text" name="fdremnamt[]" id="fdremnamt" class="form-control" placeholder="Actual Remaining Amount" readonly required /></td>



						<td><input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" placeholder="Amount Used" autocomplete="off" required /></td>



						<td><input type="text" name="ramtfd_emd[]" id="ramtfd_emd" class="form-control" placeholder="Remaining Amount" autocomplete="off" required /></td>



						<td><input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control" placeholder="Expiry Date" autocomplete="off" required /></td>



						<td><input type="text" name="bank_name[]" id="bank_name" class="form-control" placeholder="Bank Name" autocomplete="off" required /></td>



						<td><input type="text" name="bank_ifsc[]" id="bank_ifsc" class="form-control" placeholder="Bank IFSC" autocomplete="off" required /></td>



						<td><input type="text" name="status[]" id="status" class="form-control" placeholder="Status" autocomplete="off" required /></td>



						<td><input type="text" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" required /></td>

					</tr>

				</table>

			<?php 

			}

			else

			{?>

				<table id="aptbl" width="100%" class="table table-bordered" border="1">

					<tr class="text-center">

						<th width="11%" class="text-center">Doc No</th>

						<th width="11%" class="text-center">Amount</th>

						<!--<th width="11%" class="text-center">Document Details</th>-->

						<th width="8%" class="text-center">Attach</th>

					</tr>



					<tr id="loadalldeatils<?php echo $id;?>">

						<td><input type="text" name="doc_no[]" id="doc_no" class="form-control detailsamt" required placeholder="Document Number" autocomplete="off" /></td>

						<td><input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" required placeholder="Actual Amount" autocomplete="off" /></td>

						<!-- <td><input type="text" name="remark_details[]" id="remark_details" class="form-control" placeholder="Document Details" required /></td> -->

						<td><input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" /></td>

					</tr>

				</table>

			<?php 

			}?>

		</div>

	</div>