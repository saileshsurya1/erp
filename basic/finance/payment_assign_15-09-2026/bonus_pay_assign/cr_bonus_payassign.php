<?php 
	require_once('../../../auth.php');
	require_once('../../../approvalmatrixfunction.php');
	
	$org_id = $_GET['org_id'];
	$bimpid = $_GET['bimpid'];
?>
	<script>
		$(document).ready(function() {
			$('#benif_acc,#location_id,#year,#month').select2();
		});
		
		function load_prj_subprj(){
		    var empId = $('#benif_acc').val();
		    var orgId = '<?php echo $org_id;?> ';
    
            if (empId != '') {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/bonus_pay_assign/function_ajax.php",
                    type: 'POST',
                    data: {
                        action:"cr_bnsPayasign_Dtls",
                        empId: empId,
                        orgId: orgId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response) {
                            $("#prjNm").val(response.prjNm);
                            $("#prjId").val(response.prjId );
                            $("#subprjNm").val(response.subprjNm);
                            $("#subprjId").val(response.subprjid);
                        } else {
                            console.error('Invalid response from the server.');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error: " + error);
                    }
                });
            }else{
                $("#prjNm").val('');
                $("#prjId").val('');
                $("#subprjNm").val(''); 
                $("#subprjId").val(''); 
            }
		}
	</script>

    <!--YEAR LOGIC BASED ON TRANSACTION DATE -->
	<script>
		$(document).ready(function() {

			let tranDate = $("#transaction_date").val();
			let cutoffDate = "2024-04-01";

			// Normal years (current year + 5)
			function loadDefaultYears() {
			let html = '<option value="">---Select---</option>';
			let currentYear = new Date().getFullYear();
				for (let i = 0; i <= 5; i++) {
					let year = currentYear + i;
					html += '<option value="' + year + '">' + year + '</option>';
				}
				$("#year").html(html).trigger("change");
			}

			// Special years (2019 → current)
			function loadSpecialYears() {
				let html = '<option value="">---Select---</option>';
				let currentYear = new Date().getFullYear();
				for (let y = 2019; y <= currentYear; y++) {
					html += '<option value="' + y + '">' + y + '</option>';
				}
				$("#year").html(html).trigger("change");
			}

			// Apply condition
			if (tranDate !== "" && tranDate < cutoffDate) {
			    loadSpecialYears();
			} else {
			    loadDefaultYears();
			}

		});
	</script>

	<!-- <script type="text/javascript">
		$(document).ready(function() {
			$(document).on('change', '.splpr', function() {
				var benif_acc = $("#benif_acc").val();
				var orgid = $("#orgname").val();
				var location = $("#location").val();
				var month = $("#month").val();
				var year = $("#year").val();
				if (year != "") {
					$.ajax({
					url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/salary_pay_assign/get_fin_ajax.php",
					data: {
						benif_acc: benif_acc,
						location: location,
						month: month,
						year: year,
						orgid: orgid
					},
					type: 'GET',
					success: function(response) {
						var resp = $.trim(response);
						document.getElementById("req_id").value = resp;
						$("#req_id").html(resp);
					}
					});
				} else {
					$("#req_id").val("<option value=''>No Result Found</option>");
				}
			});
		});
	</script> -->
	<div class="row" style="margin-top: 20px;">
		<center>
			<h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Bonus Details</h4>
		</center>
		<div class="col-lg-12">
			<div class="col-lg-3">
				<div class="form-group">
					<label for="benif_acc">Benificiary A/c</label>
					<select class="form-control splpr" name="benif_acc" id="benif_acc" onchange="load_prj_subprj();">
						<option value="">---Select---</option>
						<?php
						$qry =  mysqli_query($con, "SELECT y.id as empID, y.fullname FROM hr_employee_service_register x LEFT JOIN mstr_emp y ON x.emp_name = y.id WHERE x.ref_id = 0 AND y.status='1' AND x.org_nm='$org_id' 
						UNION
						SELECT y.id as empID, y.fullname FROM hr_employee_service_register x LEFT JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id WHERE x.ref_id <> 0 AND y.status='1' AND x.org_nm='$org_id' ");
					  

						while ($egq = mysqli_fetch_object($qry)) {
						    $empDetailText = getAllemployeedetails($con, $egq->empID);
                            echo "<option value='".$egq->empID."'>".$empDetailText."</option>";
                        }
						/*$efq =  mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
						while ($egq = mysqli_fetch_object($efq)) {
							$empDetailText = getAllemployeedetails($con, $egq->id);
                            echo "<option value='".$egq->id."'>".$empDetailText."</option>";
						}*/
						?>
					</select>
				</div>
			</div>
			<div class="col-lg-3">
				<label for="type">Project Name</label>
				<input type="text" class="form-control" name="prjNm" id="prjNm" readonly>
				<input type="hidden" class="form-control" name="prjId" id="prjId" readonly>
			</div>
			<div class="col-lg-3">
				<label for="type">Sub Project Name</label>
				<input type="text" class="form-control" name="subprjNm" id="subprjNm" readonly>
				<input type="hidden" class="form-control" name="subprjId" id="subprjId" readonly>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="location_id">Location</label>
					<select class="form-control" name="location_id" id="location_id">
						<option value="">---Select---</option>
						<?php
						$loc = mysqli_query($con,"SELECT `id`,`lname` FROM `hr_location` ORDER BY `lname` ASC");
						while ($elocq = mysqli_fetch_object($loc)) {
							echo '<option value="' . $elocq->id . '">' . $elocq->lname . '</option>';
						}
						?>
					</select>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="year">Year</label>
					<select class="form-control splpr" name="year" id="year">
					<option value="">---Select---</option>
					<!-- JS will populate options automatically -->
					</select>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group splpr">
					<label for="month">Month</label>
					<select class="form-control" name="month" id="month">
					<option value="">---Select---</option>
					<option value="01">January</option>
					<option value="02">February</option>
					<option value="03">March</option>
					<option value="04">April</option>
					<option value="05">May</option>
					<option value="06">June</option>
					<option value="07">July</option>
					<option value="08">August</option>
					<option value="09">September</option>
					<option value="10">October</option>
					<option value="11">November</option>
					<option value="12">December</option>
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
			<div class="col-lg-3">
				<label for="type">Remarks</label>
				<textarea class="form-control" name="sp_remarks" id="sp_remarks"></textarea>
			</div>
		</div>
		<div class="col-lg-12" id="rent_bind">
		</div>
	</div>