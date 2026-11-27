<?php 
    include_once("../../../config.php");

    if (!isset($_GET['request_num'])) {
        echo "<p style='color: red;'>Error: Payment Request number is missing.</p>";
        exit;
    }else{
        $request_no = trim($_GET['request_num']);
    }


	//---------- Bonus Details Form ---------
	$sql = mysqli_query($con,"SELECT t2.`emp_id`, t2.`bns_on`, t2.`bns_rate`, t2.`bns_pre`, t2.`bns_days`, t2.`bns_amt`, t1.`org_id`, o.`organisation` AS org_nm, t1.`salary_date`, m.`fullname` FROM `hr_bonus_request` t1 INNER JOIN `hr_bonus_emp_list` t2 ON t1.`id` = t2.`ebr_id` LEFT JOIN `mstr_emp` m ON t2.`emp_id` = `m`.id LEFT JOIN `prj_organisation` o ON t1.`org_id` = o.`id` WHERE t2.`emp_sl_id`='$request_no'");
	$fetch = mysqli_fetch_object($sql);
	$org_id   = $fetch->org_id; 
	$org_nm   = $fetch->org_nm;
	$emp_id   = $fetch->emp_id;
	$emp_nm   = $fetch->fullname;
	$emp_nm   = $fetch->fullname;
	$bns_on   = $fetch->bns_on;
	$bns_rate = $fetch->bns_rate;
	$bns_pre  = ($fetch->bns_pre !='0') ? $fetch->bns_pre . '%' : '0';
	$bns_days = $fetch->bns_days;
	$bns_amt  = $fetch->bns_amt;
	$salary_date = $fetch->salary_date;
    $split_y_m = (!empty($salary_date)) ? explode("-", $salary_date) : [];
    //print_r($split_y_m);
	//--for designation, department, location  
	
    $qry =  mysqli_query($con, "SELECT y.id as empID, y.fullname as name, y.designation as desig, x.department_id, a.dept_name as deptname, x.location_id, b.lname as locname, p.`id` AS prjId , p.`pname`, s.id AS subprjId, s.`spname` 
        FROM hr_employee_service_register x 
        LEFT JOIN mstr_emp y ON x.emp_name = y.id 
        LEFT JOIN hr_department a ON x.department_id = a.id 
        LEFT JOIN hr_location b ON x.location_id = b.id 
        LEFT JOIN prj_project p ON x.prj_id = p.id 
        LEFT JOIN prj_subproject s ON x.subprj_id = s.id 
        WHERE x.ref_id = 0 AND y.status='1' AND x.org_nm='$org_id' AND y.id='$emp_id' 
        UNION
		SELECT y.id as empID, y.fullname as name, y.designation as desig, x.department_id, a.dept_name as deptname, x.location_id, b.lname as locname, p.`id` AS prjId , p.`pname`, s.id AS subprjId, s.`spname` 
        FROM hr_employee_service_register x 
        LEFT JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id 
        LEFT JOIN hr_department a ON x.department_id = a.id 
        LEFT JOIN hr_location b ON x.location_id = b.id
        LEFT JOIN prj_project p ON x.prj_id = p.id 
        LEFT JOIN prj_subproject s ON x.subprj_id = s.id 
        WHERE x.ref_id <> 0 AND y.status='1' AND x.org_nm='$org_id' AND y.id='$emp_id'" );
	$empVls = mysqli_fetch_object($qry);
	$designtion     = $empVls->desig;
	$department_id  = $empVls->department_id;
	$deptname       = $empVls->deptname;
	$location_id    = $empVls->location_id;
	$locname        = $empVls->locname;
    $prjId          = ($empVls->prjId != '0') ? $empVls->prjId : '';
    $prjNm          = ($empVls->prjId != '0') ? $empVls->pname : '';
	$subprjId       = ($empVls->subprjId != '0') ? $empVls->subprjId : '';
    $subprjNm       = ($empVls->subprjId != '0') ? $empVls->spname   : '';
	?>
	<div class="row" style="margin-top: 20px;">
		<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Bonus Details</h4></center>
		<div class="col-lg-12">
			<div class="col-lg-3">
				<div class="form-group">
					<label for="benif_acc">Benificiary A/c</label>
					<select class="form-control" name="benif_acc" id="benif_acc" readonly>
					    <?php
						echo '<option value="'. $emp_id . '">' . $emp_nm .'</option>';
					    ?>
					</select>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="org_id">Organization Name</label>
					<select class="form-control" name="org_id" id="org_id" readonly>
						<?php
						echo "<option value='".$org_id."'>".$org_nm."</option>";
						?>
					</select>
				</div>
			</div>
			<div class="col-lg-3">
			    <div class="form-group">
    				<label for="type">Project Name</label>
    				<input type="text" class="form-control" name="prjNm" id="prjNm" value="<?php echo $prjNm;?>" readonly>
    				<input type="hidden" class="form-control" name="prjId" id="prjId" value="<?php echo $prjId;?>" readonly>
    			</div>
			</div>
			<div class="col-lg-3">
			    <div class="form-group">
    				<label for="type">Sub Project Name</label>
    				<input type="text" class="form-control" name="subprjNm" id="subprjNm" value="<?php echo $subprjNm;?>" readonly>
    				<input type="hidden" class="form-control" name="subprjId" id="subprjId" value="<?php echo $subprjId;?>" readonly>
    			</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="designtion">Designation</label>
					<input type="text" class="form-control" name="designtion" id="designtion" value="<?php echo $designtion;?>" readonly>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="dptmnt_id">Department</label>
					<select class="form-control" name="dptmnt_id" id="dptmnt_id" readonly>
						<?php
						echo '<option value="'. $department_id . '">' . $deptname .'</option>';
						?>
					</select>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="location_id">Location</label>
					<select class="form-control" name="location_id" id="location_id" readonly>
						<?php
						echo '<option value="'. $location_id . '">' . $locname .'</option>';
						?>
					</select>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="bns_on">Bonus On</label>
					<input type="text" class="form-control" name="bns_on" id="bns_on" value="<?php echo $bns_on;?>" readonly>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="bns_rate">Rate</label>
					<input type="text" class="form-control" name="bns_rate" id="bns_rate" value="<?php echo $bns_rate;?>" readonly>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="bns_pre">Bonus(%)</label>
					<input type="text" class="form-control" name="bns_pre" id="bns_pre" value="<?php echo $bns_pre;?>" readonly>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="bns_days">Qty</label>
					<input type="text" class="form-control" name="bns_days" id="bns_days" value="<?php echo $bns_days;?>" readonly>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="bns_amt">Bonus Amount</label>
					<input type="text" class="form-control" name="bns_amt" id="bns_amt" value="<?php echo $bns_amt;?>" readonly>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="org_id">Year</label>
					<select class="form-control" name="year" id="year" readonly>
					<?php
						echo '<option value="'. $split_y_m[1] . '">' . $split_y_m[1] .'</option>';
					?>
					</select>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="org_id">Month</label>
					<select class="form-control" name="month" id="month" readonly>
					<?php
					$month = $split_y_m[0];
					switch ($month) {
						case "01":
						echo "<option value='01'>January</option>";
						break;
						case "02":
						echo "<option value='02'>February</option>";
						break;
						case "03":
						echo "<option value='03'>March</option>";
						break;
						case "04":
						echo "<option value='04'>April</option>";
						break;
						case "05":
						echo "<option value='05'>May</option>";
						break;
						case "06":
						echo "<option value='06'>June</option>";
						break;
						case "07":
						echo "<option value='07'>July</option>";
						break;
						case "08":
						echo "<option value='08'>August</option>";
						break;
						case "09":
						echo "<option value='09'>September</option>";
						break;
						case "10":
						echo "<option value='10'>October</option>";
						break;
						case "11":
						echo "<option value='11'>November</option>";
						break;
						case "12":
						echo "<option value='12'>December</option>";
						break;
					}
					?>
					</select>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
				    <label for="img_attch">Attachment</label>
					<input type="file" name="atach_img" id="atach_img" class="form-control" autocomplete="off" accept="image/*">
					<small class="text-muted">Allowed formats: JPG, JPEG, PNG, GIF. Max size: 2MB.</small>
				</div>
			</div>
		</div>
		<div class="col-lg-12">
			<legend><h6><strong style="color: #2bc59b;">Other Details</strong></h6></legend>
			<div class="table-responsive">
				<table class="table table-bordered table-responsive">
					<thead>
						<th>Other Charges Reason</th>
						<th>Other Charges Amount</th>
						<th>Total Requested amount:</th>
					</thead>
					<tbody>
						<tr>
							<td>
								<select class="form-control select2" name="other_charges_id" id="othres">
									<option value="">---Select---</option>
									<?php 
									$queryoth = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE lnkwith LIKE 'Indivisual'");
									while($other = mysqli_fetch_object($queryoth)){
										echo "<option value='$other->id'>".$other->subtypenm."</option>"; 
									}
									?>
								</select>
							</td>
							<td>        
							    <input type="text" class="form-control" name="other_amt" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..*)\\./g, '$1')" id="oth_amount">
							</td>
							<td>
								<input class="form-control" type="text" name="all_total_req" id="all_total_req" value="<?php echo $bns_amt;?>" readonly >
							</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
		<div class="col-lg-12">
			<div class="form-group">
				<label for="type">Remarks</label>
				<textarea class="form-control" name="sp_remarks" id="sp_remarks" required></textarea>
			</div>
		</div>       
	</div>
	<script>
		$(document).ready(function () {
		    $('#othres').select2();
		});

		$(document).ready(function () {
			$('#oth_amount').prop('disabled', true).val('');
			$('#othres').on('change', function () {
				if ($(this).val() === '') {
					$('#oth_amount').prop('disabled', true).val('');
					updateGrandTotal();
				}else{
					$('#oth_amount').prop('disabled', false);
				}
			});

			function updateGrandTotal() {
				const total_bns_amt = parseFloat($('#bns_amt').val()) || 0;
				var othres_data = $('#othres').val();
				if(othres_data == ''){
					var oth_amount = 0.00;
				}else{
					var oth_amount = parseFloat($("#oth_amount").val()) || 0.00;
				}
				
				const grandTotal = total_bns_amt + oth_amount;
				
				$('#all_total_req').val(grandTotal.toFixed(2));
			}

			$('#oth_amount').on('input', function () {
				if ($('#othres').val() === '') {
					alert("Please select 'Other Reason' before entering the amount.");
					$(this).val('');
					updateGrandTotal();
					return false;
				}
				updateGrandTotal();
			});
		});
    </script>
<!-- End of Salary Form -->