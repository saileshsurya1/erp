<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 

$history = '-1';
?>



<!DOCTYPE html>
<html>
	<head>

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Direct PI Bill Print Request : Suryam Group</title>
	<!-- Bootstrap Core CSS -->
	<link href="../css/bootstrap.min.css" rel="stylesheet">
	<!-- MetisMenu CSS -->
	<link href="../css/metisMenu.min.css" rel="stylesheet">
	<!-- Timeline CSS -->
	<link href="../css/timeline.css" rel="stylesheet">
	<!-- Custom CSS -->
	<link href="../css/startmin.css" rel="stylesheet">
	<!-- Morris Charts CSS -->
	<link href="../css/morris.css" rel="stylesheet">
	<!-- Custom Fonts -->
	<link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
	<!-- jQuery -->
	<script src="../js/jquery.min.js"></script>
	<!-- Bootstrap Core JavaScript -->
	<script src="../js/bootstrap.min.js"></script>
	<link rel="shortcut icon" href="../images/favicon.png" />
	<!-- Calendar Date Picker-->
	<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
	<!-- Used For Auto Typing Search -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
	<!--Clock-->
	<script src="../js/clock.js" type="text/javascript"></script>
	<!--//Clock-->
	<script>
	$(document).ready(function() { 
	startclock ();
	})

	</script>
	<style type="text/css">
	#loader {
	background-image: url("images/loaderpic.gif") !important;
	background-repeat: no-repeat;
	background-position: center;
	}
	</style>

	</head>

<body>

	<?php include('../includes/loader.php'); ?>
	<?php
	if(isset($_GET['edit_id']))
	{
		if(isset($_GET['bill_type']) && $_GET['bill_type']=='EI'){
			$edt = $_GET['edit_id'];
			$sql_up = mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE id='".$edt."' ");
			$fetch_up = mysqli_fetch_object($sql_up);
			$dtl_sql=mysqli_query($con,"SELECT * FROM prj_billprint_ei_dtl WHERE bill_id='".$edt."' ");
			$fetch_dtl = mysqli_fetch_object($dtl_sql);
			$unq_id=$fetch_dtl->unique_id;
		}else{
			$edt = $_GET['edit_id'];
			$sql_up = mysqli_query($con,"SELECT * FROM prj_billprint WHERE id='".$edt."' ");
			$fetch_up = mysqli_fetch_object($sql_up);
			$unq_id=$fetch_up->unique_id;
		}
		// echo "<pre>";print_r($fetch_up);
	}
	?>



	<div id="wrapper">



		<!-- Navigation -->

		<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
			<?php require_once('../header.php'); // include Header Portion ?>
			<?php require_once('../menu.php'); // include Menu Portion ?>
		</nav>



		<div id="page-wrapper">

			<div class="row">

				<div class="col-lg-12">

					<h4 class="page-header">BILL PRINT REQUEST</h4>

					<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while assigning the form.</span>

				</div>

			</div>



			<div class="row">
				<?php 
					if(isset($_GET['bill_type']) && $_GET['bill_type']=='EI'){
				?>
					<button onClick="window.location.href='bill_list_approve_direct_ei.php'" class="btn btn-warning btn-xs" style="font-weight: bold;float:right;">Back To List</button>
				<?php }else{?>
					<button onClick="window.location.href='bill_list_approve_direct_pi.php'" class="btn btn-warning btn-xs" style="font-weight: bold;float:right;">Back To List</button>
				<?php }?>


				<?php 

					if( isset($_GET['msg']) ) 

					{ 

						if ( $_GET['msg'] == '1' ) 

						{

							$msg = "<strong>Success! </strong>Bill Print Request Added.";

							$class = "alert-success";

						}



						if ( $_GET['msg'] == '2' ) 

						{

							$msg = "<strong>Please Try Again! </strong> Unable to Add Bill Print Request.";

							$class = "alert-danger";

						}

						echo '<div class="alert alert-dismissible '.$class.'">

								<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>

  								'.$msg.'

							</div>'; 

					} 

				?>

				<form name="form" method="post" name="bill_print_direct" id="bill_print_direct" action="collection_webapi/bill_print_dir_submit.php" onsubmit="form_validation()" class="forms-sample">
					<legend><h5><b>Bill Print:</b></h5></legend>
					<?php
					if( isset($_GET['edit_id']) ) 
					{
						echo '<input type="hidden" name="edit_id" value="'.$edt.'">';
					}
					?>
					<div class="col-lg-12">

						<div class="col-lg-3">

							<div class="form-group"> 	

								<label for="taskto">Project</label>

								<select name="pname" id="proj" class="form-control" onchange="load_subproj(this.value);">

									<option value="">--Select Project--</option>

									<?php
										$pfq=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `pname`");
										while ( $pgq = mysqli_fetch_object($pfq) )
										{ 
											if( isset($_GET['edit_id']) )
											{	
												if(isset($_GET['bill_type']) && $_GET['bill_type']=='EI'){
												$sql_udpt_proj = mysqli_query($con,"SELECT x.*,y.pname FROM prj_billprint_ei x,prj_project y WHERE x.id='".$_GET['edit_id']."' AND x.project_id=y.id ORDER BY pname");
												}else{
												$sql_udpt_proj = mysqli_query($con,"SELECT x.*,y.pname FROM prj_billprint x,prj_project y WHERE x.id='".$_GET['edit_id']."' AND x.project_id=y.id ORDER BY pname");
												}

												$fetch_updt_proj = mysqli_fetch_object($sql_udpt_proj);

												$selected = ( $fetch_updt_proj->project_id == $pgq->id ) ? 'selected' : '';
											}
											echo '<option value="'. $pgq->id . '" '.$selected.'>' . $pgq->pname .'</option>';
										}
										?>

								</select>

							</div>

						</div>

						<div class="col-lg-3">

							<div class="form-group"> 	

								<label for="taskto">Subproject</label>

								<select name="spid" id="spid" class="form-control" onchange="return get_client_detail(this.value);">
									<option value="">--Select Sub-Project--</option>
									<?php 
									// $spfq=mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `status`='1' ORDER BY `spname`");
									// while ( $spgq = mysqli_fetch_object($spfq) )
									// { 
									// 	if ( $_REQUEST['edit_id']!='' ) 
									// 	{
									// 		$sql_udpt = mysqli_query($con,"SELECT x.*,y.spname FROM prj_billprint x,prj_subproject y WHERE x.id='".$_REQUEST['edit_id']."' AND x.sp_id=y.id ORDER BY spname");
									// 		$fetch_updt = mysqli_fetch_object($sql_udpt);
								
									// 		$selected_opt= ( $spgq->id == $fetch_updt->sp_id ) ? 'selected' : '';
									// 	}
									// 	echo '<option value="'. $spgq->id . '" '.$selected.'>' . $spgq->spname .'</option>';
									// }
									?>
								</select> 

							</div>

						</div>

						<div class="col-lg-3">

							<div class="form-group"> 
								<label for="taskto">Client Name</label>
								<input type="text" name="client_name" class="form-control" id="client_name" readonly value="">
								<input type="hidden" name="client_id" class="form-control" id="client_id" value="">
								<input type="hidden" name="client_state" class="form-control" id="client_state" value="">
							</div>

						</div>

						<div class="col-lg-3">

							<div class="form-group"> 
								<label for="taskto">Address</label>
								<textarea class="form-control" id="address" name="address" readonly >
								</textarea>
							</div>

						</div>

					</div>



					<div class="col-lg-12">

						<div class="col-lg-3">

							<div class="form-group"> 	

								<label for="taskto">Email</label>

								<input type="text" name="email" class="form-control" id="email" value="" readonly>

							</div>

						</div>

						<div class="col-lg-3">

							<div class="form-group"> 	

								<label for="taskto">CELL</label>

								<input type="text" name="cell" class="form-control" id="cell" readonly value="">

							</div>

						</div>

					  <div class="col-lg-3">

					  	<div class="form-group"> 	

					  		<label for="taskto">Client GST.No</label>

					  		<input type="text" name="client_gst_no" class="form-control" id="client_gst_no" readonly value="">

					  	</div>

				  	</div>

				  	<div class="col-lg-3">

					  	<div class="form-group"> 	

					  		<label for="taskto">PAN.No</label>

					  		<input type="text" name="pan_no" class="form-control" id="pan_no" readonly value="">

					  	</div>

				  	</div>

					</div>



					<div class="col-lg-12">

						<div class="col-lg-3">

							<div class="form-group"> 	

								<label for="taskto">Organisation</label>

								<!-- <input type="text" name="billing_from" class="form-control" id="billing_from" readonly="" value=""> -->

								<input type="text" name="org_name" class="form-control" id="org_name" readonly="" value="">

								<input type="hidden" name="org_id" id="org_id" value="">

							</div>

						</div>

						<div class="col-lg-3">

							<div class="form-group"> 	
								<label for="taskto">Billing From</label>
								<select name="bill_frm" id="bill_frm" class="form-control" onchange="bill_from_gst_detail(this.value); show_old_temp_data(this.value, event);">

								</select> 
							</div>

						</div>

						<div class="col-lg-3">

							<div class="form-group"> 
								<label for="taskto">GSTNO</label>
								<input type="text" name="gstn_no" id="gstn_no" class="form-control" value="<?php if( isset($_GET['edit_id']) ) {
									if(isset($_GET['bill_type']) && $_GET['bill_type']=='EI'){echo "";}else{ echo $fetch_up->gstn_no; } }?>" readonly>
							</div>
							<?php
							if( isset($_GET['edit_id']) )
							{
								if(isset($_GET['bill_type']) && $_GET['bill_type']=='EI'){
							?>
								<input type="hidden" name="reqno" value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->req_no; } ?>">
							<?php
								}else{
							?>
								<input type="hidden" name="reqno" value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->req_no; } ?>">
							<?php
								}
							}
							?>

						</div>

						<div class="col-lg-3">
							<div class="form-group"> 
								<label for="taskto">WO NO</label>
								<input type="text" class="form-control" name="wo_no" id="wo_no" value="" readonly>
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group"> 
								<label for="taskto">Date</label>
								<input type="date" name="date1" class="form-control" id="date1" value="<?php echo  date('Y-m-d');?>" readonly>
							</div>
						</div>

						<div class="col-lg-3">

							<div class="form-group"> 
								<label for="taskto">Instrument Date</label>
								<div class='input-group date' id='datetimepicker1'>
									<input type="text" class="form-control" name="ins_date" id="ins_date" value="<?php if( isset($_GET['edit_id']) ){ if(isset($_GET['bill_type']) && $_GET['bill_type']=='EI'){echo $fetch_dtl->ins_date;}else { echo $fetch_up->ins_date; }} ?>" autocomplete="off">
									<span class="input-group-addon">
										<span class="glyphicon glyphicon-calendar"></span>
									</span>
								</div>
							</div>

						</div>

						<div class="col-lg-3">

							<div class="form-group"> 
								<label for="taskto">Collection Exe</label>
								<select name="collection_exe" id="collection_exe" class="form-control">
									<option value="">--Collection Exe--</option>
									<?php 
									$collexe_selected='';
									if(isset($_GET['edit_id']))
									{	
										if(isset($_GET['bill_type']) && $_GET['bill_type']=='EI'){
										$coll_exe_udpt = mysqli_query($con,"SELECT collection_exe FROM prj_billprint_ei_dtl  WHERE bill_id='".$_GET['edit_id']."' ");
										}else{
										$coll_exe_udpt = mysqli_query($con,"SELECT collection_exe FROM prj_billprint  WHERE id='".$_GET['edit_id']."' ");
										}

										$fetch_exe_udpt = mysqli_fetch_object($coll_exe_udpt);
									}

									$res1 = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE status='1' ");

									while ($fetch_emp = mysqli_fetch_object($res1)) 
									{
										if( isset($_GET['edit_id']) )
										{
											$collexe_selected = ($fetch_emp->id == $fetch_exe_udpt->collection_exe) ? 'selected' : '';
										}
									?>
										<option value="<?php echo $fetch_emp->id;?>" <?= $collexe_selected ?> ><?php echo  $fetch_emp->fullname;?></option>
									<?php
									}
									?>

								</select> 

							</div>

						</div>

						<div class="col-lg-3">

							<div class="form-group"> 
								<label for="taskto">Bill Type</label>
								<select name="bill_type" id="bill_type" class="form-control">
									<?php 
										$PI_selected = $EI_selected = '';
										if( isset($_GET['edit_id']) )
										{ 
											$PI_selected = ( $fetch_up->bill_type=='PI' ) ? 'selected' : '';

											if(isset($_GET['bill_type']) && $_GET['bill_type']=='EI'){

											$EI_selected = ( $fetch_dtl->bill_type=='EI' ) ? 'selected' : '';
											}else{
												$EI_selected = "";
											}
										}

									?>
									<option value="">Select Bill Type</option>
									<option value="PI" <?= $PI_selected ?> >PI</option>
									<option value="EI" <?= $EI_selected ?> >EI</option>
								</select>
							</div>

						</div>

					</div>

					<div class="col-lg-12">

						<div class="form-group"> 	
							<label for="taskto">Note</label>
							<textarea name="msg" id='msg' class="form-control" rows="4" cols="50"><?php if(isset($_GET['edit_id'])){if(isset($_GET['bill_type']) && $_GET['bill_type']=='EI'){echo $fetch_up->EI_msg;}else{ echo $fetch_up->msg;}}?> </textarea>
						</div>

					</div>
					<?php
					if(isset($_GET['edit_id'])){
					?>
					<div class="col-lg-3">

						<div class="form-group"> 
							<label for="taskto">Bill Against</label>
							<select name="bill_against1" id="bill_against1" class="form-control" onchange="return bill_against_detail(this.value);">
							<?php
								$project_id = $fetch_up->project_id;
								$sub_prj_id = $fetch_up->sp_id;

								$check=mysqli_query($con,"SELECT * from prj_manpower_tow where project_id='$project_id' and sproject_id='$sub_prj_id'");
								$checkrows=mysqli_num_rows($check);
								if($checkrows>0){
									$fetch_tow=mysqli_fetch_object($check);
									$bms_unique_id=$fetch_tow->unique_id;

										$sql_supply_mstr=mysqli_query($con,"SELECT * from prj_bms_supply_mstr where unique_id='$bms_unique_id' AND supply_bill='1'");
										$supply_mstrrows=mysqli_num_rows($sql_supply_mstr);
								}else{
									$supply_mstrrows=0;
								}

								if($supply_mstrrows>0){
								?>
									<option value="">Select Bill Against</option>
									<option value="1" >Work</option>
									<option value="2">Supply</option>
									<option value="3">Trial run</option>
								<?php
								}else{
								?>
									<option value="">Select Bill Against</option>
									<option value="1" >Work</option>
									<option value="3">Trial run</option>
							<?php
								}
							?>
							</select>
						</div>
						
					</div>
					<?php }else{?>
					<div class="col-lg-3">

						<div class="form-group"> 
							<label for="taskto">Bill Against</label>
							<select name="bill_against1" id="bill_against1" class="form-control" onchange="return bill_against_detail(this.value);">
							
								<option value="">Select Bill Against</option>
								<option value="1" >Work</option>
								<option value="2">Supply</option>
								<option value="3">Trial run</option>
								
							</select>
						</div>
						
					</div>
					<?php }?>
					<input type="hidden" name="uniq_id_further" value="<?php if(isset($_GET['edit_id'])){ echo $unq_id;}?>">
					
					<div class="col-lg-12" id="ssp" style="margin-top: 20px; overflow-y: scroll;">
					<input type="hidden" name="uniqueid" id="uniqueid" value="<?php if(isset($_GET['edit_id'])){ echo $unq_id;}else{$unique = date("YmdHis");echo $unique;}?>">
					<input type="hidden" name="tbl_r" id="tbl_r" value="1">
					</div>

					<div class="col-lg-6" id="add_updt_btn_row">

					</div> <!-- to show add/update bill aginst button -->


					<div class="col-lg-12" id="Detail_Record" style="margin-top: 20px;">

					</div> <!-- to show all temporary record with detail calculation  -->

					<div class="col-lg-6" id="detail_rec_btn">

					</div> <!-- to show detail old record button -->


					<div class="col-lg-12" id="old_temp_Record" style="margin-top: 20px;">
						
					</div><!-- to show all old old record with detail calculation to delete -->


					<div class="col-lg-12" id="sw_final_submit" style="display:none">

						<input type="submit" name="<?php if(isset($_GET['edit_id'])){echo "billprint_req_updt";} else{echo "final_sbmt_billprint";}?>" id="billprint_req_sbmt"

						value="<?php if(isset($_GET['edit_id'])) { echo "UPDATE"; } else { echo "FINAL SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">

					</div> 

				</form>

			</div>

		</div><!-- page-wrapper end -->
		<?php require_once('../footer.php'); ?>

	</div><!-- wrapper end -->

	<?php if(isset($_GET['edit_id'])){?>
		
	<script type="text/javascript">
		$(document).ready(function () {
			var response="<?php echo $unq_id;?>";
			var project_id="<?php echo $fetch_up->project_id;?>";
			var subproject_id="<?php echo $fetch_up->sp_id;?>";
			Show_Detail_Record(response, project_id, subproject_id);
		});
	</script>
	<?php }?>

	<script type="text/javascript">

		$(document).ready(function () {
			$('#proj, #collection_exe').selectize({
				sortField: 'text'
			});
			$('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
		});


	function bill_against_detail(bill_against_id)
    {
		var tbl_r = $('#tbl_r').val();
		//alert(tbl_r);
    	if ( bill_against_id == undefined ) 
    	{
    		bill_against_id = $('#bill_against :selected').val();
    	}

		let project = $('#proj').val();

		let client_gst =  $('#client_gst_no').val();

		let state_gst = $('#gstn_no').val();

		let uniq_id = $('input[name="uniqueid"]').val();



		let subproject = $('#spid').val();

		if ( subproject == '' ) 
		{
			subproject = $('input[name="sub_prj_hide"]').val();
		}



		let state_frm = $('#bill_frm').val();

		if ( state_frm == undefined ) 
		{
			state_frm = $('input[name="bill_frm_hide"]').val();
		}



		let state_to = $('#client_state').val();

		if ( state_to == '' ) 
		{
			state_to = $('input[name="clnt_state_hide"]').val();
		}

		let orgn_id = $('#org_id').val();

		if ( orgn_id == '' ) 
		{
			orgn_id = $('input[name="org_id_hide"]').val();
		}

		var all_data = { "tbl_r":tbl_r, "proj_id":project, "sp_id":subproject, "bill_against_id":bill_against_id, "clnt_gst":client_gst, "st_gst":state_gst, "state_frm":state_frm, "state_to":state_to, "orgn":orgn_id, "edit_id":parameter_id, "uniq_id":uniq_id };

		if( bill_against_id !== '' && subproject!==undefined && subproject!=='' && state_frm!=='' && state_to!==undefined && state_to !=='' )
		{
			if( bill_against_id == '1' || bill_against_id == '2' || bill_against_id == '3')
			{
				$.ajax({

					url:'ajax_Collection/get_billprint_direct_pi.php',

					data: all_data,

					type:'POST',

					beforeSend:function(){

						// alert(subproject);
						$('#ssp').append('<div id="loader"></div><div id="pageoverlay"></div>');
					},
					complete: function(){
				     	$('#ssp .loaderimage').remove();
				   	},
					success:function(cat){

						var ss = $.trim(cat);

						$('#ssp').html(ss);

					}
				});
			}
			$('#add_updt_btn_row').html('<input type="button" class="btn btn-primary mr-2 add_temp_btn" onclick="add_bill_against_temp();" value="ADD BILL AGAINST">');
		}
	}

	function add_bill_against_temp(){
		let error = 0;

		var tbl_r = $('#tbl_r').val();

		var x=0;

		let project_id = $('#proj').val();

		let subproject_id = $('#spid').val();

		let bill_type = $('#bill_type').val();

		let bill_against = $('#bill_against').val();

		let uniq_id_further = $('input[name="uniqueid"]').val();

		let temp_row_id = $('input[name="temp_row_id"]').val();

		//alert(uniq_id_further);

		let bill_frm = $('#bill_frm').val();

		if ( bill_against == '1' || bill_against == '2' || bill_against == '3') {
			let checked_BM = [];
			$('.sl_no').each(function(){
			let x=$(this).val();

				var b_desc=$('textarea#bms_desc'+x).val();

				var b_uom=$('select[name="uom'+x+'"]').val();

				var b_total_unit=$('input[name="total_unit'+x+'"]').val();

				var b_rate=$('input[name="rate'+x+'"]').val();

				var b_tax_amount=$('input[name="tax_amount'+x+'"]').val();

				var b_igst=$('select[name="igst'+x+'"]').val();

				var b_cgst=$('select[name="cgst'+x+'"]').val();

				var b_sgst=$('select[name="sgst'+x+'"]').val();

				var b_gst_val=$('input[name="gst_val'+x+'"]').val();

				var b_amount=$('input[name="amount'+x+'"]').val();

				var b_basc_raise=$('input[name="basc_raise'+x+'"]').val();

				//alert(b_uom);

				if(b_desc==""){
					error += 1;
					$('textarea#bms_desc'+x).css("border","1px solid red");
				}else if(b_uom==""){
					error += 1;
					$('select[name="uom'+x+'"]').css("border","1px solid red");
				}else if(b_total_unit=="" || b_total_unit==0){
					error += 1;
					$('input[name="total_unit'+x+'"]').css("border","1px solid red");
				}else if(b_rate==""){
					error += 1;
					$('input[name="rate'+x+'"]').css("border","1px solid red");
				}else if(b_tax_amount==""){
					error += 1;
					$('input[name="tax_amount'+x+'"]').css("border","1px solid red");
				}else if(b_igst=="" && b_cgst=="" && b_sgst==""){
					error += 1;
					$('select[name="igst'+x+'"]').css("border","1px solid red");
					$('select[name="cgst'+x+'"]').css("border","1px solid red");
					$('select[name="sgst'+x+'"]').css("border","1px solid red");
					
				}else if(b_gst_val==""){
					error += 1;
					$('input[name="gst_val'+x+'"]').css("border","1px solid #ccc");
				}else if(b_amount==""){
					error += 1;
					$('input[name="amount'+x+'"]').css("border","1px solid red");
				}else if(b_basc_raise==""){
					error += 1;
					$('input[name="basc_raise'+x+'"]').css("border","1px solid red");
				}else if(bill_type==""){
					error += 1;
					$('#bill_type').css("border","1px solid red");
				}

				if(error>0){
					//alert(error);
					return false;
				}else{
					$('select[name="igst'+x+'"]').css("border","1px solid #ccc");
					$('select[name="cgst'+x+'"]').css("border","1px solid #ccc");
					$('select[name="sgst'+x+'"]').css("border","1px solid #ccc");
					$('textarea#bms_desc'+x).css("border","1px solid #ccc");
					$('input[name="total_unit'+x+'"]').css("border","1px solid #ccc");
					$('input[name="rate'+x+'"]').css("border","1px solid #ccc");
					
					//alert("ps");
					checked_BM.push({
						'BM_desc': $('textarea#bms_desc'+x).val(),

						'BM_uom': $('select[name="uom'+x+'"]').val(),

						'BM_total_unit': $('input[name="total_unit'+x+'"]').val(),

						'BM_rate': $('input[name="rate'+x+'"]').val(),

						'BM_tax_amount': $('input[name="tax_amount'+x+'"]').val(),

						'BM_igst': $('select[name="igst'+x+'"]').val(),

						'BM_cgst': $('select[name="cgst'+x+'"]').val(),

						'BM_sgst': $('select[name="sgst'+x+'"]').val(),

						'BM_gst_val': $('input[name="gst_val'+x+'"]').val(),

						'BM_amount': $('input[name="amount'+x+'"]').val(),

						'basic_percent': $('input[name="basc_raise'+x+'"]').val(),
					});
				}
			});
			if(error>0){
				//alert("er1");
				return false;
			}else{
				//alert("ps1");
				//alert(uniq_id_further);
				var temp_data = { "project_id":project_id, "subproject_id":subproject_id, "billing_frm":bill_frm, "bill_against":bill_against, "checked_BM":checked_BM, "uniq_id_further":uniq_id_further,bill_type:bill_type,temp_row_id:temp_row_id };

				$.ajax({

					url:'collection_webapi/billprint_direct_temp.php',

					data:temp_data,

					type:'POST',

					dataType: 'json',

					beforeSend:function(){

						// console.log(this.data);return false;

						if ( bill_frm=='' ) {

							alert('choose billing from');
							return false;
						}

					},

					success:function(response){
					//alert(response);
						if ( response == 2 ) {

							alert("DATA NOT SUBMITTED");
						}else{
							$('#bill_frm').css("pointer-events","none"); 
							$('input[name="uniq_id_further"]').val(response);

							//$('#detail_rec_btn').html('<input type="button" class="btn btn-primary btn-outline btn-sm" onclick="return Show_Detail_Record_temp('+response+', '+project_id+', '+subproject_id+');" value="SHOW DETAIL RECORD">');

							Show_Detail_Record_temp(response, project_id, subproject_id);

							//bill_against_detail(bill_against);

							$('#add_updt_btn_row').append('<span class="alert alert-success" style="margin-left:10px;" ><b>Successfully Added On List.</b></span>');
						}

						setTimeout(function(){

							if ( $('#add_updt_btn_row span').length > 0 ) {

								$('#add_updt_btn_row span').remove();
							}
						}, 4000);
					}
				});
			}
		}
	}

	function Show_Detail_Record(uniq_id, prj_id, subprj_id) 
	{
		//e.preventDefault();
		let old_dtl="old_dtl";
		let bill_type = $('#bill_type').val();
		$.ajax({
			url:'ajax_Collection/direct_exist_fetch_Record_temp.php',
			data:{ uniq_id:uniq_id, prj_id:prj_id, subprj_id:subprj_id, type_temp: old_dtl,bill_type:bill_type },
			type:'POST',
			dataType: 'html',
			beforeSend:function(){

			},
			success:function(response){
				//alert(response);
				$('#old_temp_Record').html(response);

			}

		});
	}

	function edit_temp_record(uniq_id, temp_row_id, bill_agnst){

		var bill_type=$('#bill_type').val();
		let state_frm = $('#bill_frm').val();

		if ( state_frm == undefined ) 
		{
			state_frm = $('input[name="bill_frm_hide"]').val();
		}



		let state_to = $('#client_state').val();

		if ( state_to == '' ) 
		{
			state_to = $('input[name="clnt_state_hide"]').val();
		}
		// alert(state_frm);
		// alert(state_to);
		var all_data = { "uniq_id":uniq_id,"temp_row_id":temp_row_id,"bill_against_id":bill_agnst, "state_frm":state_frm, "state_to":state_to,"bill_type":bill_type };

		if( bill_agnst == '1' || bill_agnst == '2' || bill_agnst == '3')
			{
				$.ajax({

					url:'ajax_Collection/get_billprint_direct_pi.php',

					data: all_data,

					type:'POST',

					beforeSend:function(){

						// alert(subproject);
						$('#ssp').append('<div id="loader"></div><div id="pageoverlay"></div>');
					},
					complete: function(){
				     	$('#ssp .loaderimage').remove();
				   	},
					success:function(cat){
						//alert(cat);
						var ss = $.trim(cat);

						$('#ssp').html(ss);

					}
				});
			}
			$('#add_updt_btn_row').html('<input type="button" class="btn btn-primary mr-2 add_temp_btn" onclick="add_bill_against_temp('+temp_row_id+');" value="UPDATE BILL AGAINST">');
	}

	function Show_Detail_Record_temp(uniq_id, prj_id, subprj_id) 
	{
		//e.preventDefault();
		$.ajax({
			url:'ajax_Collection/direct_exist_fetch_Record_temp.php',
			data:{ uniq_id:uniq_id, prj_id:prj_id, subprj_id:subprj_id, type_temp: "new_temp" },
			type:'POST',
			dataType: 'html',
			beforeSend:function(){

			},
			success:function(response){

				$('#Detail_Record').html(response);

			}

		});

		$.ajax({

		url:'ajax_Collection/direct_amt_temp.php',
		data:{ uniq_id:uniq_id, prj_id:prj_id, subprj_id:subprj_id, type_temp: "new_temp" },
		type:'POST',
		dataType: 'json',
		beforeSend:function(){
		},
		success:function(response){
			if ( response == 1 ) {
				$('#sw_final_submit').show();
			}else{
				$('#sw_final_submit').css('display','none');
			}
		}

		});

	}

	var getUrlParameter = function getUrlParameter(sParam) {
	var sPageURL = window.location.search.substring(1),

		sURLVariables = sPageURL.split('&'),

		sParameterName,

		i;
	    for (i = 0; i < sURLVariables.length; i++) {
	        sParameterName = sURLVariables[i].split('=');
	        if (sParameterName[0] === sParam) {
	            return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
	        }
	    }
	    return '';
		}



		var parameter_id = getUrlParameter('edit_id'); //biil_print primary id


		
		$(document).ready(function(){
			if ( parameter_id !='' ) 
			{

				load_subproj();

				get_client_detail();

			}



		});

		function load_subproj(proj_id)
		{
			if ( proj_id==undefined ) 
			{
				proj_id = $('#proj :selected').val(); //for edit part
			}
			var selectize = $("#spid")[0].selectize;
			var bill_type = $('#bill_type').val();
			//alert(parameter_id);
    		$.ajax({
	  			url:'ajax_Collection/load_sub_project.php',
	  			data:{ pro_id:proj_id, edit_id:parameter_id,bill_type:bill_type },
	  			type:'POST',
	  			dataType: 'json',
				success: function(response) {
		          	selectize.enable();

		          	selectize.clear();

		          	selectize.clearOptions();

		          	for (var key in response) // important stuff :)
		          	{  
			             var obj = response[key];

			             if (obj.selected_opt!='') 

			             {

			             	selectize.addOption(obj); // Add an option to the select.

			             	selectize.addItem(obj.sub_proj_id); // Tell selectize that this new option is selected. 

			             }

			             else

			             {

			   	           selectize.load(function(callback) {

			              	callback(response);

		         			});

			             }

			            

		          	}



        		}



      		});



		}



   	$('#spid').selectize({

   		persist: true,

        valueField: 'sub_proj_id',

        labelField: 'sub_proj_name',

        searchField: 'sub_proj_name',

        options: [],

        create: false,

        render: {

    		item: function(data, escape) { 

		        return '<div class="item">' + escape(data.sub_proj_name) +'</div>';

	      	},

            option: function(data, escape) {

            	// console.log(data);

              return '<div class="option">' + escape(data.sub_proj_name) +'</div>';

            }

        }

    });



    function get_client_detail(sub_proj_id)

    {

    	// alert(sub_proj_id);

    	let project = $('#proj').val();

    	$.ajax({

			url:'ajax_Collection/get_clientdetails.php',

			data:{ proj_id:project, sp_id:sub_proj_id, edit_id:parameter_id },

			type:'POST',

			dataType: 'json',

			beforeSend: function() {

      		// alert(this.data);return false;   

    		},

			success:function(cat)

			{

				

				$.each(cat, function(e,v) 

				{

					if (this.datay == '1') 

					{

						$('#client_id').val(this.client_id);

						$('#client_name').val(this.client_name);

						$('#address').val(this.address);

						$('#email').val(this.email);

						$('#cell').val(this.cell);

						$('#client_gst_no').val(this.gst_no);

						$('#pan_no').val(this.pan_no);

						$('#org_name').val(this.org_name);

						$('#org_id').val(this.org_id);

						$('#wo_no').val(this.work_ord_no);

						$('#client_state').val(this.client_state); //hidden field

					}



					if (this.datay == '0') 

					{

						//$('input[type="text"], input[type="hidden"], textarea').val('');

						$( '#client_id, #client_name, #email, #cell, #client_gst_no, #pan_no, #org_name, #org_id, #client_state, #wo_no' ).val('');

						$('#address').text('')

					}



				});

			}

		});



    	let state_html = '<option value="">--SELECT BILING STATE--</option>';
    	//alert(parameter_id);
    	//alert(project);
		var bill_type=$('#bill_type').val();
    	$.ajax({

    		url:'ajax_Collection/load_state.php',

    		data:{ proj_id:project, sp_id:sub_proj_id, edit_id:parameter_id,bill_type:bill_type },

    		type:'POST',

    		dataType: 'json',

    		success:function(bat){



	          	for (var key in bat) 

	          	{  

		            var obj = bat[key];

		            // console.log(obj);

		            state_html += '<option value="'+obj.state_id+'" '+obj.selected_opt+' >'+obj.state_name+'</option>';

	          	}



	          	$('#bill_frm').html(state_html);
				bill_from_gst_detail();
        	}

			

      	});

		$.ajax({

			url:'ajax_Collection/get_billagainst.php',

			data:{ proj_id:project, sp_id:sub_proj_id},

			type:'POST',

			dataType: 'html',

			success:function(bill_against){

				//alert(bill_against);

				$('#bill_against1').html(bill_against);

			}

		});
    }


    function bill_from_gst_detail(bill_frm_id) {

		if(bill_frm_id==undefined){
			var bill_frm=$('#bill_frm').val()
		}else{
			var bill_frm=bill_frm_id;
		}
		//alert(bill_frm);
    	let orgn_id = $('#org_id').val();

    	$.ajax({

    		url:'ajax_Collection/get_gst_state.php',

    		data:{ org_id:orgn_id, billfrm_id:bill_frm },

    		beforeSend:function(){

    			// alert(this.data);
    		},

    		type:'POST',
    		dataType: 'html',
    		success:function(rat){

    			var ss1 = $.trim(rat);

    			$('#gstn_no').val(ss1);

    			$('#bill_against1').val('');

    			$('#add_updt_btn_row').html('');
        	}

     	});

    }
	</script>

	<script type="text/javascript">


		function form_validation(){
			let error=0;
			
			let project_id = $('#proj').val();

			let subproject_id = $('#spid').val();

			let bill_against = $('#bill_against').val();

			let bill_frm = $('#bill_frm').val();

			let client_name = $('#client_name').val();

			let org_name = $('#org_name').val();

			let ins_date = $('#ins_date').val();

			let collection_exe = $('#collection_exe').val();

			let bill_type = $('#bill_type').val();

			if(project_id==""){
				error += 1;
				$('#proj').css("border","1px solid red");
			}else if(subproject_id==""){
				error += 1;
				$('#spid').css("border","1px solid red");
			}else if(bill_against==""){
				error += 1;
				$('#bill_against').css("border","1px solid red");
			}else if(bill_frm==""){
				error += 1;
				$('#bill_frm').css("border","1px solid red");
			}else if(client_name==""){
				error += 1;
				$('#client_name').css("border","1px solid red");
			}else if(org_name==""){
				error += 1;
				$('#org_name').css("border","1px solid red");
			}else if(ins_date==""){
				error += 1;
				$('#ins_date').css("border","1px solid red");
			}else if(collection_exe==""){
				error += 1;
				$('#collection_exe').css("border","1px solid red");
			}else if(bill_type==""){
				error += 1;
				$('#bill_type').css("border","1px solid red");
			}

		  	if(error > 0){

		    	return false; 
		  	}else{
				$('#bill_print_direct').submit();
			}

		}

		function trial_run_validation(error){

			let bill_frm = $('#bill_frm').val(),

				client_state = $('#client_state').val();

			

					$('.entered_unit_trial, .gst_val_trial, .amount_trial, .req_basic_pay, .req_gst_pay').css("border","1px solid #ccc");
					   	// console.log(trail_id);return false;

			   			let rate = $('input[name="rate'+trail_id+'"]').val(),

							entered_unit = $('input[name="entered_unit'+trail_id+'"]').val(),

							// gst_val = $('input[name="gst_val'+trail_id+'"]').val();

							// amount = $('input[name="amount'+trail_id+'"]').val();

							req_basic_pay_trial = $('input[name="req_basic_pay_trial'+trail_id+'"]').val();

							req_gst_pay_trial = $('input[name="req_gst_pay_trial'+trail_id+'"]').val();


						let igst = $('select[name="igst'+trail_id+'"]').val();

						let cgst = $('select[name="cgst'+trail_id+'"]').val();

						let sgst = $('select[name="sgst'+trail_id+'"]').val();

					   	if ( entered_unit == '' || entered_unit === 0 ) {

		   					error += 1;

							$('input[name="entered_unit'+trail_id+'"]').css("border","1px solid red");
					   	}else{

					   		$('input[name="entered_unit'+trail_id+'"]').css("border","1px solid green");
					   	}

					  	if ( req_basic_pay_trial == '' ) {

		   					error += 1;
							$('input[name="req_basic_pay_trial'+trail_id+'"]').css("border","1px solid red");
					   	}else{

						   	$('input[name="req_basic_pay_trial'+trail_id+'"]').css("border","1px solid green");
					  	}

					  	if ( req_gst_pay_trial == '' ) {

		   					error += 1;
							$('input[name="req_gst_pay_trial'+trail_id+'"]').css("border","1px solid red");
					   	}else{

						   	$('input[name="req_gst_pay_trial'+trail_id+'"]').css("border","1px solid green");
					  	}

					  	if ( client_state == bill_frm ) {

							$('select[name="igst'+trail_id+'"]').find('option:selected').removeAttr('selected');

							if ( cgst == '' && sgst == '' ) {

								error += 1;
								$('select[name="cgst'+trail_id+'"]').css("border","1px solid red");
								$('select[name="sgst'+trail_id+'"]').css("border","1px solid red");
							}else{

								$('select[name="cgst'+trail_id+'"]').css("border","1px solid green");
								$('select[name="sgst'+trail_id+'"]').css("border","1px solid green");
							}
						}else{

							$('select[name="cgst'+trail_id+'"]').find('option:selected').removeAttr('selected');
							$('select[name="sgst'+trail_id+'"]').find('option:selected').removeAttr('selected');

							if ( igst == '' ) {

								error += 1;
								$('select[name="igst'+trail_id+'"]').css("border","1px solid red");
							}else{

								$('select[name="igst'+trail_id+'"]').css("border","1px solid green");
							}
						}

		  	if(error > 0){

		    	return false; 
		  	}

		}

		function isNumberKey(evt){

			var charCode = (evt.which) ? evt.which : evt.keyCode;

			if (charCode != 46 && charCode > 31 

				&& (charCode < 48 || charCode > 57))

				return false;

			return true;
		}

	</script>

	<script type="text/javascript">

	/*FOR WORK AND SUPPLY CALCULATION START

	*****************************************/

	

	function get_rate(bms_id, bscrase_id){

		let bill_against = $('#bill_against').val();
		let total_unit = $('#total_unit'+bms_id).val();

		$.ajax({

			url:'ajax_Collection/get_BMS_rate.php',
			data: { bms_id:bms_id, bscrase_id:bscrase_id, total_unit:total_unit, bill_against:bill_against },
			type:'POST',
			dataType: "json",
			beforeSend:function(){
				//alert(this.data);return false;
			},
			success:function(response){
				$.each(response , function(index, item) { 
					if (item.nod == 1) {
					    $('#rate'+bms_id).val(item.rate);
					    $('#tax_amount'+bms_id).val(item.taxable_amount.toFixed(2));
					}

					if (item.nod == 0) {
						$('#rate'+bms_id+', #tax_amount'+bms_id).val(0);
					}
				});

				if (parameter_id!='') {

					$('#igst'+bms_id).val('');
					$('#cgst'+bms_id).val('');
					$('#sgst'+bms_id).val('');
					$('#gst_val'+bms_id).val('');
					$('#amount'+bms_id).val('');
				}

			}

		});
	}

	function calculate_amount(get_id, bms_id){

		// alert(get_id+' '+bms_id);

		var rate = $('#rate'+bms_id).val();

		var gst_val = $('#gst_val'+bms_id).val();

		var basc_raise_val = $('#basc_raise'+bms_id).val();

		var basic_prcnt = (basc_raise_val!='') ? parseInt($('#basc_raise'+bms_id+' :selected').text()) : 0;

    	var total_unit = tax_amnt = gst_data = tot_amount = 0;

		$(".bilunt"+bms_id).each(function(){

			if ( $(this).val()!="" ) {

				// console.log($(this).val());

				var sum = $(this).val();
				total_unit += parseInt(sum);
			}

			console.log(basic_prcnt);

			tax_amnt = total_unit * rate ;

		});


		$('#total_unit'+bms_id).val(total_unit);

		$('#tax_amount'+bms_id).val(parseFloat(tax_amnt).toFixed(2));

		tot_amount = parseFloat(tax_amnt) + parseFloat(gst_val);

		$('#amount'+bms_id).val(parseFloat(tot_amount).toFixed(2));


		$('#igst'+bms_id).val('');

		$('#cgst'+bms_id).val('');

		$('#sgst'+bms_id).val('');

		$('#gst_val'+bms_id).val('');

		$('#amount'+bms_id).val('');

	}

	function calculate_taxble_amt(x){

		let total_unit = $('#total_unit'+x).val();

		let basc_raise = $('#basc_raise'+x).val();

		let rate = $('#rate'+x).val();
		//alert(total_unit);
		if(total_unit!="" && rate!="" && total_unit!=0 && rate!=0)
		{
		//alert(rate);
			if(basc_raise!="" && basc_raise!=0) {
			let total_rate=total_unit*rate;
			let taxble_amt=total_rate*(basc_raise/100);
			$('#tax_amount'+x).val(taxble_amt.toFixed(2));
				if(taxble_amt!=0){
					calculate_GST(x);
				}
			}else{
				let total_rate=total_unit*rate;
				let taxble_amt=total_unit*rate;
				$('#tax_amount'+x).val(taxble_amt.toFixed(2));
				if(taxble_amt!=0){
					calculate_GST(x);
				}
			}
		}
	}

	function calculate_GST(bms_id){
		//alert(selected_val);

		let igst_val = $('#igst'+bms_id).val();

		let cgst_val = $('#cgst'+bms_id).val();

		let sgst_val = $('#cgst'+bms_id).val();

		let total_unit = $('#total_unit'+bms_id).val();

		let rate = $('#rate'+bms_id).val();

		let tot_basic_amnt = $('#tax_amount'+bms_id).val();

		let tot_amount = 0;
		//alert(igst_val);

		if ( igst_val=='' && cgst_val=='') {

			$('#cgst'+bms_id).val('');
			$('#sgst'+bms_id).val('');
			$('#igst'+bms_id).val('');
			$('#cgst'+bms_id).css("pointer-events",""); 
			$('#igst'+bms_id).css("pointer-events","");
			$('#amount'+bms_id).val(''); 
			
		}else if(igst_val!='' && cgst_val==''){

			$('#cgst'+bms_id).val('');
			$('#sgst'+bms_id).val('');
			$('#cgst'+bms_id).css("pointer-events","none"); 
			$('#sgst'+bms_id).css("pointer-events","none"); 
			var gst_data = { igst_val:igst_val, tax_amnt:tot_basic_amnt }

		}else if(igst_val=='' && cgst_val!=''){

			$('#igst'+bms_id).val('');
			$('#igst'+bms_id).css("pointer-events","none"); 
			var gst_data = { cgst_val:cgst_val, tax_amnt:tot_basic_amnt }

		}

		if(tot_basic_amnt!=""){

			$.ajax({

				url:'ajax_Collection/get_gstvalue.php',

				data: gst_data,

				type:'POST',

				beforeSend:function(){

					//alert(this.data);return false;
				},

				success:function(cat){

					var ss = $.trim(cat);

					// alert(ss);

					var spl = ss.split("*");

					if ( igst_val!='' || cgst_val!='' || sgst_val!='' ) {

						$('#gst_val'+bms_id).val(spl[0]);
					}else{

						$('#gst_val'+bms_id).val('');
					}

					if ( cgst_val!='') {
						//alert(spl[1]);
						$('#sgst'+bms_id).val(spl[1]);
					}else{

						$('#sgst'+bms_id).val('');
					}

					tot_amount = parseFloat(tot_basic_amnt) + parseFloat(spl[0]);

					$('#amount'+bms_id).val(tot_amount.toFixed(2));

				}

			});
		}

	}

	function trial_unit_validation(num) {

		let entered_unit = $('#entered_unit'+num).val(),

			pending_unt = $('#total_pend'+num).val(),

			convsn_unt = $('#cc_trl_unt'+num).val();

	   	let res = parseInt(convsn_unt) - parseInt(entered_unit);

	   	let calc_conv_unt = parseInt(entered_unit) + res;

		if( (entered_unit > convsn_unt) || (calc_conv_unt != convsn_unt) && (entered_unit!='' || entered_unit!=0) ){

			alert('Unit Raise should not greater than Conversion Unit');

			$('#entered_unit'+num).val('');

			$('#cgst'+num).val('');

			$('#sgst'+num).val('');

			$('#igst'+num).val('');

			$('#amount'+num).val('');

			$('#gst_val'+num).val('');

			$('#tax_amount'+num).val('');

		}

	}


	function calculate_trail_GST(num){

		let igst_val = $('#igst'+num).val(),

			cgst_val = $('#cgst'+num).val(),

			sgst_val = $('#sgst'+num).val(),

			entered_unit = $('#entered_unit'+num).val();

			rate = $('#rate'+num).val();

		let tot_basic_amnt = $('#tax_amount'+num).val();

		let tot_amount = 0;


		if ( igst_val!='' ) {

			var gst_data = { igst_val:igst_val, tunit:entered_unit, rate_vlu:rate, tax_amnt:tot_basic_amnt }
		}

		if ( cgst_val!='' || sgst_val!='' ) {

			var gst_data = { cgst_val:cgst_val, tunit:entered_unit, rate_vlu:rate, tax_amnt:tot_basic_amnt }
		}

		$.ajax({

			url:'ajax_Collection/get_gstvalue.php',

			data: gst_data,

			type:'POST',

			beforeSend:function(){

				// alert(this.data);return false;
			},

			success:function(cat){

				var ss = $.trim(cat);

				// alert(ss);

				var spl = ss.split("*");

				if ( igst_val!='' || cgst_val!='' || sgst_val!='' ) {

					$('#gst_val'+num).val(spl[0]);
				}else{

					$('#gst_val'+num).val('');
				}

				if ( cgst_val!='') {

					$('#sgst'+num).val(spl[1]);
				}else{

					$('#sgst'+num).val('');
				}

				tot_amount = parseFloat(tot_basic_amnt) + parseFloat(spl[0]);

				$('#amount'+num).val(tot_amount.toFixed(2));

			}

		});

	}

	/****************TRIAL RUN END****************/

	</script>

	<script type="text/javascript">

		/*FOR REMOVE RECORD FROM TEMP & AFTER SUBMIT

		********************************************/

		function direct_remove_record(uniq_id, temp_row_id, bill_agnst) {

			let project_id = $('#proj').val();
			let subproject_id = $('#spid').val();
			let bill_frm_id = $('#bill_frm').val();
			let bill_type = $('#bill_type').val();

			$.ajax({

				url:'ajax_Collection/direct_remove_record.php',

				data: { uniq_id:uniq_id, temp_row_id:temp_row_id, bill_agnst:bill_agnst,bill_type:bill_type},

				type:'POST',

				dataType: 'json',

				beforeSend:function(){

					// alert(this.data);return false;
				},

				success:function(res){

					
						//alert(res);
						if ( res==uniq_id ) {

							Show_Detail_Record_temp(uniq_id, project_id, subproject_id);

							//bill_against_detail(bill_agnst);

							$('#add_updt_btn_row').append('<span class="alert alert-success" style="margin-left:10px;" ><b>Successfully Deleted.</b></span>');
						}

						if ( res==2 ) {

							$('#add_updt_btn_row').append('<span class="alert alert-danger" style="margin-left:10px;" ><b>Unable to Deleted.</b></span>');
						}

						$('#bill_against').val(bill_agnst);
					

					setTimeout(function(){

					  	if ( $('#add_updt_btn_row span').length > 0 ) {

					    	$('#add_updt_btn_row span').remove();
					  	}

					}, 4000);
				}

			});

		}
	
		function direct_remove_record_old(uniq_id, temp_row_id, bill_agnst) {
			
			let project_id = $('#proj').val();
			let subproject_id = $('#spid').val();
			let bill_frm_id = $('#bill_frm').val();
			let bill_type = $('#bill_type').val();
			let old_rec="old_rec";
			//alert(old_rec);
			$.ajax({

				url:'ajax_Collection/direct_remove_record.php',

				data: { uniq_id:uniq_id, temp_row_id:temp_row_id, bill_agnst:bill_agnst,bill_type:bill_type,old_rec:old_rec},

				type:'POST',

				dataType: 'json',

				beforeSend:function(){

					// alert(this.data);return false;
				},

				success:function(res){

					
						//alert(res);
						if ( res==uniq_id ) {

							Show_Detail_Record(uniq_id, project_id, subproject_id);

							//bill_against_detail(bill_agnst);

							$('#detail_rec_btn').append('<span class="alert alert-success" style="margin-left:10px;" ><b>Successfully Deleted.</b></span>');
						}

						if ( res==2 ) {

							$('#detail_rec_btn').append('<span class="alert alert-danger" style="margin-left:10px;" ><b>Unable to Deleted.</b></span>');
						}

						$('#bill_against').val(bill_agnst);
					

					setTimeout(function(){

					  	if ( $('#detail_rec_btn span').length > 0 ) {

					    	$('#detail_rec_btn span').remove();
					  	}

					}, 4000);
				}

			});

		}

	$('input[name="final_sbmt_billprint"]').click(function(e) {//during submit

		// e.preventDefault();

		var error=0;

		let project_id = $('#proj').val(),

			subproject_id = $('#spid').val(),

			bill_frm = $('#bill_frm').val(),

			ins_date = $('#ins_date').val(),

			collection_exe = $('#collection_exe').val(),

			bill_against = $('#bill_against').val(),

			bill_type = $('#bill_type').val(),

			uniq_id = $('input[name="uniq_id_further"]').val(),

			msg = $.trim( $('textarea#msg').val() ).length;

			// alert(bill_frm);

	  	if(project_id ==''){

			error += 1;
	  		$( "#proj" ).siblings('.selectize-control').css('border','1px solid red'); 
		} else{

			$( "#proj" ).siblings('.selectize-control').css('border','');
		}

		if(subproject_id =='') {

			error += 1;
  			$( "#spid" ).siblings('.selectize-control').css('border','1px solid red'); 
		} else{

			$( "#spid" ).siblings('.selectize-control').css('border','');
		}

		if(bill_frm =='' || bill_frm ==null){

			error += 1;
  			$( "#bill_frm" ).css('border','1px solid red');
		}else{

			$( "#bill_frm" ).css('border','1px solid green');
		}

		if(ins_date ==''){

			error += 1;
			$('#ins_date').css("border","1px solid red");
		}else{

			$( "#ins_date" ).css('border','1px solid green');
		}

		if(collection_exe ==''){

			error += 1;
			$('#collection_exe').siblings('.selectize-control').css('border','1px solid red');
		}else{

			$( "#collection_exe" ).siblings('.selectize-control').css('border','');
		}

		if(bill_against == ''){

			error += 1;
			$('#bill_against').css("border","1px solid red");
		}else{

			$( "#bill_against" ).css('border','1px solid green');

			if ( uniq_id== '' ){

			  error += 1;
			  alert('Please add some bill against detail');
			}
		}

		if(bill_type == ''){

			error += 1;
			$('#bill_type').css("border","1px solid red");
		}else{

			$( "#bill_type" ).css('border','1px solid green');
		}

		if( msg < 1 ){

			error += 1;
			$('textarea#msg').css("border","1px solid red");
		}else{

			$( "textarea#msg" ).css('border','1px solid green');
		}

	  	if(error > 0){

		    return false; 
	  	}else{

	  		return true;
	  	}
	});


	$('input[name="billprint_req_updt"]').click(function(e) { //during update

		// e.preventDefault();

		var error=0;

		let project_id = $('#proj').val(),

			subproject_id = $('#spid').val(),

			bill_frm = $('#bill_frm').val(),

			ins_date = $('#ins_date').val(),

			collection_exe = $('#collection_exe').val(),

			bill_against = $('#bill_against').val(),

			bill_type = $('#bill_type').val(),

			uniq_id = $('input[name="uniq_id_further"]').val(),

			msg = $.trim( $('textarea#msg').val() ).length;

			// alert(client_state);

	  	if(project_id ==''){

			error += 1;
	  		$( "#proj" ).siblings('.selectize-control').css('border','1px solid red'); 
		} else{

			$( "#proj" ).siblings('.selectize-control').css('border','');
		}

		if(subproject_id ==''){

			error += 1;
  			$( "#spid" ).siblings('.selectize-control').css('border','1px solid red'); 
		} else{

			$( "#spid" ).siblings('.selectize-control').css('border','');
		}

		if(bill_frm =='' || bill_frm ==null) {

			error += 1;
  			$( "#bill_frm" ).css('border','1px solid red');
		}else{

			$( "#bill_frm" ).css('border','1px solid green');
		}

		if(ins_date =='') {

			error += 1;
			$('#ins_date').css("border","1px solid red");
		}else{

			$( "#ins_date" ).css('border','1px solid green');
		}

		if(collection_exe =='') {

			error += 1;
			$('#collection_exe').siblings('.selectize-control').css('border','1px solid red');
		}else{

			$( "#collection_exe" ).siblings('.selectize-control').css('border','');
		}

		if(bill_against != '') {

			if ( bill_against == '1' || bill_against == '2' ) {

				return work_validation(error);
			}

			if ( bill_against == '3' ) {

				return trial_run_validation(error);
			}
		}

		if(bill_type == '') {

			error += 1;
			$('#bill_type').css("border","1px solid red");
		}else{

			$( "#bill_type" ).css('border','1px solid green');
		}

		if( msg < 1 ){

			error += 1;
			$('textarea#msg').css("border","1px solid red");
		}else{

			$( "textarea#msg" ).css('border','1px solid green');
		}

	  	if(error > 0){

		    return false; 
	  	}else{

	  		return true;
	  	}

	});


	</script>



	<style type="text/css">

		table .no_data{

		    color: red;

		    text-align: center;

		    font-weight: bold;

		    letter-spacing: 1px;
		}

		table .update_BM{

			color: black;

			font-weight: bold;

			float: right;
		}

		table .detail_BM{

			width: 10%;
		}
		
		table select.gst_select{
		    /*width:fit-content !important;*/
		}

	</style>

	<!-- Metis Menu Plugin JavaScript -->

	<script src="../js/metisMenu.min.js"></script>

	<!-- Custom Theme JavaScript -->

	<script src="../js/startmin.js"></script>

</body>

</html>