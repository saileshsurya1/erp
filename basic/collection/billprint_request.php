<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); 

$history = '-1';

?>



<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>BILL PRINT REQUEST : Suryam Group</title>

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

		$edt = $_GET['edit_id'];

		$sql_up = mysqli_query($con,"SELECT id,project_id,sp_id,client_id,address,email,cell,client_gst_no,gstn_no,gstn_no,orgn,billing_from,collection_exe,dated,ins_date,prprd_by_id,unique_id,bill_type,approve_status,msg,inv_no,invoice_date,created_date FROM prj_billprint WHERE id='".$edt."' ");

		$fetch_up = mysqli_fetch_object($sql_up);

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

				<button onClick="window.location.href='bill_list_approve.php'" class="btn btn-warning btn-xs" style="font-weight: bold;float:right;">Back To List</button>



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



					if( isset($_GET['edit_id']) ) 

					{

						$sql_clnt_id = mysqli_query($con,"SELECT id,shpstate FROM fin_customers WHERE id='".$fetch_up->client_id."' ");

						$fetch_clnt_id = mysqli_fetch_object($sql_clnt_id);

						?>

						<input type="hidden" name="sub_prj_hide" value="<?= $fetch_up->sp_id ?>">

						<input type="hidden" name="org_id_hide" value="<?= $fetch_up->orgn ?>">

						<input type="hidden" name="bill_frm_hide" value="<?= $fetch_up->billing_from ?>">

						<input type="hidden" name="clnt_state_hide" value="<?= $fetch_clnt_id->shpstate ?>">

						<?php

					}

				?>

				<form name="form" method="post" action="collection_webapi/bill_print_req_submit.php" class="forms-sample">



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

										$pfq=mysqli_query($con,"SELECT id,pname FROM `prj_project` WHERE `status`='1' ORDER BY `pname`"); 

										while ( $pgq = mysqli_fetch_object($pfq) )

										{ 

											if( isset($_GET['edit_id']) )

											{

												$sql_udpt_proj = mysqli_query($con,"SELECT x.project_id,y.pname FROM prj_billprint x,prj_project y WHERE x.id='".$_GET['edit_id']."' AND x.project_id=y.id ORDER BY pname");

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
								<select name="bill_frm" id="bill_frm" class="form-control" onchange="bill_from_gst_detail(this.value);">

								</select> 
							</div>

						</div>

						<div class="col-lg-3">

							<div class="form-group"> 	

								<label for="taskto">GSTNO</label>

								<input type="text" name="gstn_no" id="gstn_no" class="form-control" value="<?php if( isset($_GET['edit_id']) ) { echo $fetch_up->gstn_no; } ?>" readonly>

							</div>

							<?php

							if( isset($_GET['edit_id']) )

							{

								?>

								<input type="hidden" name="reqno" value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->req_no; } ?>">

								<?php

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

									<input type="text" class="form-control" name="ins_date" id="ins_date" value="<?php if( isset($_GET['edit_id']) ) { echo $fetch_up->ins_date; } ?>" autocomplete="off">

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

										$coll_exe_udpt = mysqli_query($con,"SELECT collection_exe FROM prj_billprint  WHERE id='".$_GET['edit_id']."' ");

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

											$EI_selected = ( $fetch_up->bill_type=='EI' ) ? 'selected' : '';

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

							<textarea name="msg" id='msg' class="form-control" rows="4" cols="50"><?php if(isset($_GET['edit_id'])){ echo $fetch_up->msg;}?> </textarea>

						</div>

					</div>

					

					<div class="col-lg-3">

						<div class="form-group"> 	

							<label for="taskto">Bill Against</label>

							<select name="bill_against" id="bill_against" class="form-control" onchange="return bill_against_detail(this.value);">

								<option value="">Select Bill Against</option>

								<option value="1" >Work</option>

								<option value="2">Supply</option>

								<option value="3">Trial run</option>

							</select>

						</div>

					</div>



					<input type="hidden" name="uniq_id_further" value="<?php if(isset($_GET['edit_id'])){ echo $fetch_up->unique_id;}?>">



					<div class="col-lg-12" id="ssp" style="margin-top: 20px; overflow-y: scroll;">

						

					</div> <!-- block is to show work, supply trial run detail -->



					<div class="col-lg-6" id="add_updt_btn_row">

						

					</div> <!-- to show add/update bill aginst button -->



					<div class="col-lg-6" id="detail_rec_btn">

						

					</div> <!-- to show detail temporary record button -->



					<div class="col-lg-12" id="Detail_Record" style="margin-top: 20px;">

						<?php 

						if( isset($_GET['edit_id']) )

						{

							$get_amt_data = mysqli_query($con,"SELECT id,basic_raise_id,bill_against,bms_id,igst,cgst,sgst,rate,total_unit FROM  prj_amt_details WHERE unique_id='".$fetch_up->unique_id."' ");

							$get_amt_trial = mysqli_query($con,"SELECT id,basic_raise_prcnt,bill_against,habitate,igst,cgst,sgst,rate,total_unit FROM  prj_amt_trial_details WHERE unique_id='".$fetch_up->unique_id."' ");



							$for_mng_tow = mysqli_query($con,"SELECT id,unique_id FROM  prj_manpower_tow WHERE project_id='".$fetch_up->project_id."' AND sproject_id='".$fetch_up->sp_id."' ");

							$res_mng_tow = mysqli_fetch_object($for_mng_tow);

							?>

							<table class="table table-condensed">

								<thead style="background: #7fffca70;">

								  <tr>

								    <th>BMS / HABITATE</th>

								    <th>RATE</th>

								    <th>QTY</th>

								    <th>HSN CODE</th>

								    <th>BASIC  CONT</th>

								    <th>GST</th>

								    <th>TOTAL BASIC</th>

								    <th>TOTAL GST</th>

								    <th>GRAND TOTAL</th>

								    <th>TYPE</th>

								    <th>ACTION</th>

								  </tr>

								</thead>

								<tbody>

									<?php

									if ( $get_amt_data->num_rows>0 || $get_amt_trial->num_rows>0 ) 

									{

										$WStot_tax_amnt = $WStotal_gst_val = $WSgrand_total = 0;



										while ( $res_amt_data = mysqli_fetch_object($get_amt_data) ) 

										{
											$basic_raise_id = $res_amt_data->basic_raise_id;

											$prj_bms_billing = mysqli_query($con,"SELECT id,billing_per FROM  prj_bms_billing WHERE id='".$basic_raise_id."' ");
											$res_bms_billing = mysqli_fetch_object($prj_bms_billing);

											$billing_per = $res_bms_billing->billing_per;

											if ( $res_amt_data->bill_against == '1' ) 

											{

												$bill_against='Work';



												$bm_work = mysqli_query($con,"SELECT bms_work, bms_work_ssc FROM  prj_bms_work_mstr WHERE id='".$res_amt_data->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");

												$res_bm_work = mysqli_fetch_object($bm_work);



												$bm_name = $res_bm_work->bms_work;

												$hsn = $res_bm_work->bms_work_ssc;

											}



											if ( $res_amt_data->bill_against == '2' ) 

											{

												$bill_against='Supply';



												$bm_supply = mysqli_query($con,"SELECT bms_supply, bms_supply_ssc FROM  prj_bms_supply_mstr WHERE id='".$res_amt_data->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");

												$res_bm_supply = mysqli_fetch_object($bm_supply);



												$bm_name = $res_bm_supply->bms_supply;

												$hsn = $res_bm_supply->bms_supply_ssc;

											}



											if ( $res_amt_data->igst != '0' ) //if IGST not null

											{

												$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_amt_data->igst."' "); 

												$res_Igst = mysqli_fetch_object($Igst);



												$gst_slab = $res_Igst->gstslab;

												$gst_intstrate = $res_Igst->intstrate;

											}



											if ( $res_amt_data->cgst != '0' && $res_amt_data->sgst != '0') //if CGST not null

											{

												$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_amt_data->cgst."' "); 

												$res_Cgst = mysqli_fetch_object($Cgst);



												$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_amt_data->sgst."' "); 

												$res_Sgst = mysqli_fetch_object($Sgst);



												$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;

												$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;

											}



											$total_basic = ($res_amt_data->rate) * ($res_amt_data->total_unit);

											$total_GST = ($total_basic) * ($gst_intstrate/100);

											$grand_total = $total_basic + $total_GST;



											?>	

										  		<tr>

												    <td><?= $bm_name ?></td>

												    <td><?= $res_amt_data->rate ?></td>

												    <td><?= $res_amt_data->total_unit ?></td>

												    <td><?= $hsn ?></td>

												    <td><?= $billing_per.'%' ?></td>

												    <td><?= $gst_slab ?></td>

												    <td>

												    	<?= number_format((float)$total_basic, 2, '.', '') ?>

												    	<input type="hidden" class="t_basic" value="<?= $total_basic ?>">	

												    </td>

												    <td>

												    	<?= number_format((float)$total_GST, 2, '.', '') ?>

												    	<input type="hidden" class="t_gst" value="<?= $total_GST ?>">		

											    	</td>

												    <td>

												    	<?= number_format((float)$grand_total, 2, '.', '') ?>

												    	<input type="hidden" class="g_total" value="<?= $grand_total ?>">		

											    	</td>

												    <td><?= $bill_against ?></td>

												    <td>
												    	<button class="btn btn-danger btn-outline btn-xs" onclick="remove_record('<?= $fetch_up->unique_id ?>','<?= $res_amt_data->id ?>', '<?= $res_amt_data->bill_against ?>', '<?= $res_amt_data->bms_id ?>', 'real_rec', event);">DELETE</button>

												    </td>

												</tr>

											<?php



	                                        $WStot_tax_amnt += $total_basic; 

	                                        $WStotal_gst_val += $total_GST;

	                                        $WSgrand_total += $grand_total; 

										}



										$TRLtot_tax_amnt = $TRLtotal_gst_val = $TRLgrand_total = 0;



										while ( $res_amt_trial = mysqli_fetch_object($get_amt_trial) ) 

										{

											$hsn = '-';


											if ( $res_amt_trial->igst != '0' ) //if IGST not null

											{

												$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_amt_trial->igst."' "); 

												$res_Igst = mysqli_fetch_object($Igst);



												$gst_slab = $res_Igst->gstslab;

												$gst_intstrate = $res_Igst->intstrate;

											}



											if ( $res_amt_trial->cgst != '0' && $res_amt_trial->sgst != '0') //if CGST not null

											{

												$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_amt_trial->cgst."' "); 

												$res_Cgst = mysqli_fetch_object($Cgst);



												$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_amt_trial->sgst."' "); 

												$res_Sgst = mysqli_fetch_object($Sgst);



												$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;

												$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;

											}



											$total_basic_trail = ($res_amt_trial->rate) * ($res_amt_trial->total_unit);

											$total_GST_trial= ($total_basic_trail) * ($gst_intstrate/100);

											$grand_total_trial = $total_basic_trail + $total_GST_trial;

											?>	

										  		<tr>

												    <td><?= $res_amt_trial->habitate ?></td>

												    <td><?= $res_amt_trial->rate ?></td>

												    <td><?= $res_amt_trial->total_unit ?></td>

												    <td><?= $hsn ?></td>

												    <td><?= $res_amt_trial->basic_raise_prcnt.'%' ?></td>

												    <td><?= $gst_slab ?></td>

												    <td>

												    	<?= number_format((float)$total_basic_trail, 2, '.', '') ?>

												    	<input type="hidden" class="t_basic" value="<?= $total_basic_trail ?>">		

											    	</td>

												    <td>

												    	<?= number_format((float)$total_GST_trial, 2, '.', '') ?>

												    	<input type="hidden" class="t_gst" value="<?= $total_GST_trial ?>">		

											    	</td>

												    <td>

												    	<?= number_format((float)$grand_total_trial, 2, '.', '') ?>

												    	<input type="hidden" class="g_total" value="<?= $grand_total_trial ?>">		

											    	</td>

												    <td>Trail Run</td>

												    <td class="btn-group btn-group-xs">

												    	<button class="btn btn-danger btn-outline btn-xs" onclick="remove_record('<?= $fetch_up->unique_id ?>','<?= $res_amt_trial->id ?>', '<?= $res_amt_trial->bill_against ?>', '<?= $res_amt_trial->habitate ?>', 'real_rec', event);">DELETE</button>

												    </td>

												</tr>

											<?php

	                                        $TRLtot_tax_amnt += $total_basic_trail; 

	                                        $TRLtotal_gst_val += $total_GST_trial;

	                                        $TRLgrand_total += $grand_total_trial; 

										}



	                                    $tot_tax_amnt = $WStot_tax_amnt + $TRLtot_tax_amnt;

	                                    $total_gst_val = $WStotal_gst_val + $TRLtotal_gst_val;

	                                    $grand_total = $WSgrand_total + $TRLgrand_total;

										?>

										<tr>

											<th colspan="6" style="text-align:right">TOTAL</th>

											<th class="total_basic"><?= number_format((float)$tot_tax_amnt, 2, '.', ''); ?></td>

											<th class="total_gst"><?= number_format((float)$total_gst_val, 2, '.', ''); ?></td>

											<th colspan="3" class="grand_total"><?= number_format((float)$grand_total, 2, '.', ''); ?></td>

										</tr>

										<?php

									}

									else

									{

										?>

										<tr class="no_data">

											<td  colspan="12">NO DATA FOUND</td>

										</tr>

										<?php

									}

									?>

								</tbody>

							</table>

							<?php

						}

						?>

					</div> <!-- to show all temporary record with detail calculation  -->

					<div class="col-lg-12" id="old_temp_Record" style="margin-top: 20px;">
						
					</div><!-- to show all old temporary record with detail calculation to delete -->

					<div class="col-lg-12">

						<input type="submit" name="<?php if(isset($_GET['edit_id'])){echo "billprint_req_updt";} else{echo "final_sbmt_billprint";}?>" id="billprint_req_sbmt"

						value="<?php if(isset($_GET['edit_id'])) { echo "UPDATE"; } else { echo "FINAL SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">

					</div> 

				</form>



			</div>



		</div><!-- page-wrapper end -->

		

		<?php require_once('../footer.php'); ?>



	</div><!-- wrapper end -->



	<script type="text/javascript">

		/*Used For Auto Typing Search*/

		$(document).ready(function () {

			$('#proj, #collection_exe').selectize({

				sortField: 'text'

			});



			$('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});

		});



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

	    // return false;

	    return '';

		}



		var parameter_id = getUrlParameter('edit_id'); //biil_print primary id



		$(document).ready(function(){



			if ( parameter_id !='' ) 

			{

				load_subproj();

				get_client_detail();

				// bill_from_gst_detail();

				bill_against_detail();

			}



		});

		function load_subproj(proj_id)

		{
			if ( proj_id==undefined ) 

			{

				proj_id = $('#proj :selected').val(); //for edit part

			}



			var selectize = $("#spid")[0].selectize;

    		$.ajax({



	  			url:'ajax_Collection/load_sub_project.php',

	  			data:{ pro_id:proj_id, edit_id:parameter_id },

	  			type:'POST',

	  			dataType: 'json',

				success: function(response) {

		          	// console.log(response);

		          	selectize.enable();

		          	selectize.clear();

		          	selectize.clearOptions();



		          	for (var key in response) // important stuff :)

		          	{  

			             var obj = response[key];

			             // console.log(obj);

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

    	$.ajax({

    		url:'ajax_Collection/load_state.php',

    		data:{ proj_id:project, sp_id:sub_proj_id, edit_id:parameter_id },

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

        	}

      	});

    }


    function bill_from_gst_detail(bill_frm_id) {

    	let orgn_id = $('#org_id').val();
		let project_id = $('#proj').val();

		let subproject_id = $('#spid').val();


    	$.ajax({

    		url:'ajax_Collection/get_gst_state.php',

    		data:{ org_id:orgn_id, billfrm_id:bill_frm_id,project_id:project_id,subproject_id:subproject_id },

    		beforeSend:function(){

    			// alert(this.data);
    		},

    		type:'POST',
    		dataType: 'html',
    		success:function(rat){
				
    			var ss1 = $.trim(rat);

    			$('#gstn_no').val(ss1);

    			$('#bill_against').val('');

    			$('#ssp, #add_updt_btn_row').html('');
        	}

     	});

    }


    function bill_against_detail(bill_against_id)
    {

    	if ( bill_against_id == undefined ) 
    	{

    		bill_against_id = $('#bill_against :selected').val();

    	}


		let project = $('#proj').val();

		let client_gst =  $('#client_gst_no').val();

		let state_gst = $('#gstn_no').val();

		let uniq_id = $('input[name="uniq_id_further"]').val();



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


		var all_data = { "proj_id":project, "sp_id":subproject, "bill_against_id":bill_against_id, "clnt_gst":client_gst, "st_gst":state_gst, "state_frm":state_frm, "state_to":state_to, "orgn":orgn_id, "edit_id":parameter_id, "uniq_id":uniq_id };



		if( bill_against_id !== '' && subproject!==undefined && subproject!=='' && state_frm!=='' && state_to!==undefined && state_to !=='' )

		{

			if( bill_against_id == '1' )

			{

				$.ajax({

					url:'ajax_Collection/get_work_report.php',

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



			if( bill_against_id == '2' )

			{

				$.ajax({

					url:'ajax_Collection/get_supply_report.php',

					data:all_data,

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



			if( bill_against_id == '3' )

			{

				//alert()

				$.ajax({

					url:'ajax_Collection/get_trialrun_report.php',

					data:all_data,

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

						//alert(ss);

						$('#ssp').html(ss);

					}

				});

			}


			$('#add_updt_btn_row').html('<button class="btn btn-primary mr-2 add_temp_btn" onclick="add_bill_against_temp(event);">ADD BILL AGAINST</button>');

		}

		else

		{

			$('#ssp').html('');

			$('#add_updt_btn_row').html('');

		}



		if ( parameter_id ) 

		{

			$('#add_updt_btn_row').html('');

		}

    }

	</script>

	<script type="text/javascript">
		
		function Show_Detail_Record_temp(uniq_id, prj_id, subprj_id, e) {

			e.preventDefault();

			$.ajax({

				url:'ajax_Collection/new_exist_fetch_Record_temp.php',
				data:{ uniq_id:uniq_id, prj_id:prj_id, subprj_id:subprj_id, type_temp: "new_temp" },
				type:'POST',
				dataType: 'html',
				beforeSend:function(){

				},
				success:function(response){

					$('#Detail_Record').html(response);

				}

			});

		}

		function add_bill_against_temp(e){

			e.preventDefault();

			let error = 0;

			let project_id = $('#proj').val();

			let subproject_id = $('#spid').val();

			let bill_against = $('#bill_against').val();

			let uniq_id_further = $('input[name="uniq_id_further"]').val();

			let bill_frm = $('#bill_frm').val();
			

			if ( bill_against == '1' || bill_against == '2' ) {

				let checked_BM = []; let checked_req_detl = [];

				$('.chcl:checked').each(function(){

		 			let BM_name=$(this).val();

			  		checked_BM.push({

					    'BM_name': BM_name,

					    'BM_id': $('input[name="bms_id'+BM_name+'"]').val(),

					    'BM_desc': $('input[name="bms_desc'+BM_name+'"]').val(),

					    'BM_total_unit': $('input[name="total_unit'+BM_name+'"]').val(),

					    'BM_rate': $('input[name="rate'+BM_name+'"]').val(),

					    'BM_tax_amount': $('input[name="tax_amount'+BM_name+'"]').val(),

					    'BM_igst': $('select[name="igst'+BM_name+'"]').val(),

					    'BM_cgst': $('select[name="cgst'+BM_name+'"]').val(),

					    'BM_sgst': $('select[name="sgst'+BM_name+'"]').val(),

					    'BM_gst_val': $('input[name="gst_val'+BM_name+'"]').val(),

					    'BM_amount': $('input[name="amount'+BM_name+'"]').val(),

					    'Basic_raise_id': $('select[name="basc_raise'+BM_name+'"]').val(),

					});

			 	});

			 	// console.log(checked_BM);

			 	$('input[name="check[]"]:checked').each(function(){

		 			let check_det_val=$(this).val();
		 			let bmsid = $('input[name="bmsid'+check_det_val+'"]').val();
					let basic_raise_id = $('#basc_raise'+bmsid).val();
					// console.log(basic_raise_id);
		 			if ( bill_against == '1' ) {

		 				var work_supply_val = $('input[name="work_val'+check_det_val+'"]').val();
		 			}

					if ( bill_against == '2' ) {

		 				var work_supply_val = $('input[name="supply_val'+check_det_val+'"]').val();
		 			}

			  		checked_req_detl.push({

					    'dist_id': $('input[name="distid'+check_det_val+'"]').val(),

					    'block_id': $('input[name="blockid'+check_det_val+'"]').val(),

					    'gpid': $('input[name="gpid'+check_det_val+'"]').val(),

					    'vllgid': $('input[name="vllgid'+check_det_val+'"]').val(),

					    'habitname': $('input[name="habitname'+check_det_val+'"]').val(),

					    'bmsid': $('input[name="bmsid'+check_det_val+'"]').val(),

					    'quantity': $('input[name="quantity'+check_det_val+'"]').val(),

					    'bill_unit': $('input[name="bill_unit'+check_det_val+'"]').val(),

					    'work_supply_val': work_supply_val,

					    'basic_raise_id': $('#basc_raise'+bmsid).val(),
					});

			 	});

			 	//console.log(checked_req_detl);

			 	var temp_data = { "project_id":project_id, "subproject_id":subproject_id, "billing_frm":bill_frm, "bill_against":bill_against, "checked_BM":checked_BM, "checked_req_detl":checked_req_detl, "uniq_id_further":uniq_id_further  };
			}


			if ( bill_against == '3' ) {

				let checked_trail = [];

				$('.chk_trail:checked').each(function(){

					let habit_name=$(this).val();

					checked_trail.push({

					    'habit_name': habit_name,

					    'dist_trail': $('input[name="dist'+habit_name+'"]').val(),

					    'block_trial': $('input[name="block'+habit_name+'"]').val(),

					    'gp_trial': $('input[name="gp'+habit_name+'"]').val(),

					    'village_trial': $('input[name="village'+habit_name+'"]').val(),

					    'habitate_trial': $('input[name="habitate'+habit_name+'"]').val(),

					    'rate_trial': $('input[name="rate'+habit_name+'"]').val(),

					    'entered_unit': $('input[name="entered_unit'+habit_name+'"]').val(),

					    'tax_amount_trail': $('input[name="tax_amount'+habit_name+'"]').val(),

					    'igst_trial': $('select[name="igst'+habit_name+'"]').val(),

					    'cgst_trial': $('select[name="cgst'+habit_name+'"]').val(),

					    'sgst_trial': $('select[name="sgst'+habit_name+'"]').val(),

					    'gst_val_trial': $('input[name="gst_val'+habit_name+'"]').val(),

					    'amount_trial': $('input[name="amount'+habit_name+'"]').val(),

					    'basic_raise_prcnt': $('input[name="req_basic_pay_trial'+habit_name+'"]').val(),

					});

				});

				var temp_data = { "project_id":project_id, "subproject_id":subproject_id, "billing_frm":bill_frm, "bill_against":bill_against, "checked_trail":checked_trail, "uniq_id_further":uniq_id_further  };
			}

			$.ajax({

				url:'ajax_Collection/billprint_submit_temp.php',

				data:temp_data,

				type:'POST',

				dataType: 'json',

				beforeSend:function(){

					// console.log(this.data);return false;

					if ( bill_frm=='' ) {

						alert('choose billing from');
						return false;
					}

					if ( bill_against == '1' || bill_against == '2' ) {

						return work_validation(error);
					}

					if ( bill_against == '3' ) {

						return trial_run_validation(error);
					}

				},

				success:function(response){

					if ( response == 2 ) {

						alert("DATA NOT SUBMITTED");
					}else{

						$('#bill_frm').css("pointer-events","none"); 

						$('input[name="uniq_id_further"]').val(response);

						$('#detail_rec_btn').html('<button class="btn btn-primary btn-outline btn-sm" onclick="return Show_Detail_Record_temp('+response+', '+project_id+', '+subproject_id+', event);">SHOW DETAIL RECORD</button>');

						Show_Detail_Record_temp(response, project_id, subproject_id, event);

						/*if ( bill_against == '1' || bill_against == '2' ) {

							$('#ssp .total_unit, #ssp .tax_amount, #ssp select, #ssp .gst_val, #ssp .amount, #ssp .req_basic_pay,  #ssp .req_gst_pay, #ssp .bill_unit').val('');

							$('#ssp input[type="checkbox"]').removeAttr('checked');

							$('.bill_unit').prop("readonly",true);
						}*/

						bill_against_detail(bill_against);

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

		function show_old_temp_data(bill_frm_id, e) {

			e.preventDefault();

			let prj_id = $('#proj').val();
			let subprj_id = $('#spid').val();

			$.ajax({

				url:'ajax_Collection/new_exist_fetch_Record_temp.php',
				data:{ prj_id:prj_id, subprj_id:subprj_id, bill_frm_id:bill_frm_id, type_temp: "old_temp" },
				type:'POST',
				dataType: 'html',
				beforeSend:function(){

				},
				success:function(response){
					$('#old_temp_Record').html(response);
				}

			});
		}


		function work_validation(error){

			let bill_frm = $('#bill_frm').val(),

				client_state = $('#client_state').val();

			if ($(".chcl")[0]){

			    // Do something if class exists

			    var checked = $(".chcl:checked").length > 0;

		    	if (!checked) {

					error += 1;

					alert("Please check at least one checkbox");
				}else{

					$('.rate, .total_unit, .gst_val, .amount').css("border","1px solid #ccc");

					$('.chcl:checked').each(function() {

					   	let bm_id = this.value;

					   	// console.log(bm_id);

			   			let rate = $('input[name="rate'+bm_id+'"]').val();

						let total_unit = $('input[name="total_unit'+bm_id+'"]').val();

						let basc_raise_prcnt = $('input[name="basc_raise'+bm_id+'"]').val();

						let igst = $('select[name="igst'+bm_id+'"]').val();

						let cgst = $('select[name="cgst'+bm_id+'"]').val();

						let sgst = $('select[name="sgst'+bm_id+'"]').val();

					   	if ( rate == '' ) {

		   					error += 1;
							$('input[name="rate'+bm_id+'"]').css("border","1px solid red");
					   	}else{

						   	$('input[name="rate'+bm_id+'"]').css("border","1px solid green");
					   	}

					   	if ( total_unit == '' || total_unit === 0 ) {

		   					error += 1;
							$('input[name="total_unit'+bm_id+'"]').css("border","1px solid red");
					   	}else{

					   		$('input[name="total_unit'+bm_id+'"]').css("border","1px solid green");
					   	}

					  	if ( basc_raise_prcnt == '' ) {

		   					error += 1;
							$('select[name="basc_raise'+bm_id+'"]').css("border","1px solid red");
					   	}else{

						   	$('select[name="basc_raise'+bm_id+'"]').css("border","1px solid green");
					  	}

					  	if ( client_state == bill_frm ) {

							$('select[name="igst'+bm_id+'"]').find('option:selected').removeAttr('selected');
							if ( cgst == '' && sgst == '' ) {

								error += 1;
								$('select[name="cgst'+bm_id+'"]').css("border","1px solid red");
								$('select[name="sgst'+bm_id+'"]').css("border","1px solid red");
							}else{

								$('select[name="cgst'+bm_id+'"]').css("border","1px solid green");
								$('select[name="sgst'+bm_id+'"]').css("border","1px solid green");
							}

						}else{

							$('select[name="cgst'+bm_id+'"]').find('option:selected').removeAttr('selected');

							$('select[name="sgst'+bm_id+'"]').find('option:selected').removeAttr('selected');

							if ( igst == '' ) {

								error += 1;
								$('select[name="igst'+bm_id+'"]').css("border","1px solid red");
							}else{

								$('select[name="igst'+bm_id+'"]').css("border","1px solid green");
							}
						}

					});

				}

			}

		  	if(error > 0){

		    	return false; 
		  	}

		}

		function trial_run_validation(error){

			let bill_frm = $('#bill_frm').val(),

				client_state = $('#client_state').val();

			if ($(".chk_trail")[0]){

			    // Do something if class exists

			    var trail_checked = $(".chk_trail:checked").length > 0;

		    	if ( !trail_checked ) {

					error += 1;
					alert("Please check at least one checkbox");
				}else{

					$('.entered_unit_trial, .gst_val_trial, .amount_trial, .req_basic_pay, .req_gst_pay').css("border","1px solid #ccc");

					$('.chk_trail:checked').each(function() {

					   	let trail_id = this.value;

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

					  	/*if ( gst_val == '' || gst_val == 0 ) {

		   					error += 1;

							$('input[name="gst_val'+trail_id+'"]').css("border","1px solid red");
					   	}else{

						   	$('input[name="gst_val'+trail_id+'"]').css("border","1px solid green");
					  	}

					  	if ( amount == '' || amount == 0 ) {

		   					error += 1;
							$('input[name="amount'+trail_id+'"]').css("border","1px solid red");
					   	}else{

						   	$('input[name="amount'+trail_id+'"]').css("border","1px solid green");

					  	}*/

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

					});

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

	function edit_bill_unit(check_box_id, bmsid){

		var pend = $('#pnding_unt'+check_box_id).val();

     	if(	pend > 0 && $('#check'+check_box_id).is(":checked") ){

			$('#biu'+check_box_id).prop("readonly",false);
		}else{

			$('#biu'+check_box_id).attr('readonly', true);
			$('#biu'+check_box_id).val('');
		}

		/*$('#igst'+bmsid).val('');

		$('#cgst'+bmsid).val('');

		$('#sgst'+bmsid).val('');

		$('#gst_val'+bmsid).val('');

		$('#amount'+bmsid).val('');*/

		return calculate_amount(check_box_id, bmsid);
	}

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

	function BMS_table_report(bms_id, bscrase_id, prj_id, subprj_id, edit_id){
		let bill_against = $('#bill_against').val();
		let bill_frm = $('#bill_frm').val();

		$.ajax({

			url:'ajax_Collection/BMS_table_report.php',
			data: { bms_id:bms_id, bscrase_id:bscrase_id, bill_against:bill_against, prj_id:prj_id, subprj_id:subprj_id, bill_frm:bill_frm, edit_id:edit_id },
			type:'POST',
			beforeSend:function(){
				// alert(this.data);return false;
			},
			success:function(response){

				if ( ( $('#chcl'+bms_id).is(":checked") || $('#chcc'+bms_id).is(":checked") ) && bscrase_id!='') {
					$("table").find(".hiddenRow .div_new_exist#demo_new"+bms_id).show('1000');
					$("table").find(".hiddenRow .div_new_exist#demo_new"+bms_id).html(response);
				}else{
					$(".div_new_exist#demo_new"+bms_id).hide('1000');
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


	function calculate_GST(bms_id, selected_val){

		let igst_val = $('#igst'+bms_id).val();

		let cgst_val = $('#cgst'+bms_id).val();

		let sgst_val = $('#sgst'+bms_id).val();

		let total_unit = $('#total_unit'+bms_id).val();

		let rate = $('#rate'+bms_id).val();

		let tot_basic_amnt = $('#tax_amount'+bms_id).val();

		let tot_amount = 0;


		if ( igst_val!='' ) {

			var gst_data = { igst_val:igst_val, tax_amnt:tot_basic_amnt }
		}

		if ( cgst_val!='' || sgst_val!='' ) {

			var gst_data = { cgst_val:cgst_val, tax_amnt:tot_basic_amnt }
		}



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

					$('#sgst'+bms_id).val(spl[1]);
				}else{

					$('#sgst'+bms_id).val('');
				}

				tot_amount = parseFloat(tot_basic_amnt) + parseFloat(spl[0]);

				$('#amount'+bms_id).val(tot_amount.toFixed(2));

			}

		});

	}


	function WS_unit_validation(get_id, bms_id){

		let bill_against = $('#bill_against').val();

		var unt = $('#biu'+get_id).val();

		var pndg = $('#pnding_unt'+get_id).val();

		var conv_qnty = $('#ciu'+get_id).val();

    	unt1 = parseInt(unt);

    	conv_qnty1 = parseInt(conv_qnty);

	   	pndg1 = parseInt(pndg);

	   	let res = conv_qnty1 - unt1;

	   	let calc_conv_unt = unt1 + res;


    	if( (unt1 > conv_qnty1 || calc_conv_unt !== conv_qnty1 || unt1 > pndg1) && (unt!='' || unt!=0) ) {

    		alert("Unit Cannot be Grater than Conversion quantity");

    		$('#biu'+get_id).val('');

    	}

	}

	/****************SUPPLY AND WORK END****************/


	/*FOR TRIAL RUN CALCULATION START

	*************************************/

	function calculate_trial_amount(num) {

		let entered_unit = $('#entered_unit'+num).val(),

			pending_unt = $('#total_pend'+num).val(),

		 	rate_amount = $('#rate'+num).val(),

		 	req_basic_prcnt = $('#req_basic_pay_trial'+num).val(); 

		 	gst_val = $('#gst_val'+num).val();

		let tot_amount = 0;

		// console.log(entered_unit+' '+rate_amount+' '+req_basic_prcnt);

	 	var tax_amount = entered_unit * rate_amount ;

	 	$('#tax_amount'+num).val(tax_amount.toFixed(2));


	 	tot_amount = parseFloat(tax_amount) + parseFloat(gst_val);

		$('#amount'+num).val(tot_amount.toFixed(2));


		$('#cgst'+num).val('');

		$('#sgst'+num).val('');

		$('#igst'+num).val('');

		$('#amount'+num).val('');

		$('#gst_val'+num).val('');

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

		function remove_record(uniq_id, temp_row_id, bill_agnst, bmsid, type, e) {

			// alert(uniq_id);

			e.preventDefault();

			let project_id = $('#proj').val();
			let subproject_id = $('#spid').val();
			let bill_frm_id = $('#bill_frm').val();

			$.ajax({

				url:'ajax_Collection/remove_record.php',

				data: { uniq_id:uniq_id, temp_row_id:temp_row_id, bill_agnst:bill_agnst, bmsid:bmsid, type:type },

				type:'POST',

				dataType: 'json',

				beforeSend:function(){

					// alert(this.data);return false;
				},

				success:function(res){

					if ( type=='new_temp' ) {

						if ( res==uniq_id ) {

							Show_Detail_Record_temp(uniq_id, project_id, subproject_id, e);

							bill_against_detail(bill_agnst);

							$('#add_updt_btn_row').append('<span class="alert alert-success" style="margin-left:10px;" ><b>Successfully Deleted.</b></span>');
						}

						if ( res==2 ) {

							$('#add_updt_btn_row').append('<span class="alert alert-danger" style="margin-left:10px;" ><b>Unable to Deleted.</b></span>');
						}

						$('#bill_against').val(bill_agnst);

					}

					if ( type=='old_temp' ) {
						show_old_temp_data(bill_frm_id, e)
					}


					if ( type=='real_rec' ) {

						if ( res==uniq_id ) {

							location.reload();
						}

						if ( res==2 ) {

							$('#add_updt_btn_row').append('<span class="alert alert-danger" style="margin-left:10px;" ><b>Unable to Deleted.</b></span>');
						}
					}

					setTimeout(function(){

					  	if ( $('#add_updt_btn_row span').length > 0 ) {

					    	$('#add_updt_btn_row span').remove();
					  	}

					}, 4000);
				}

			});

		}


	/*FOR EDIT Particular RECORD FROM TEMP

	**************************************/

	function edit_temp_record(uniq_id, temp_row_id, bill_agnst, bmsid, e) {

		e.preventDefault();

		let project = $('#proj').val(),

			subproject = $('#spid').val(),

			client_gst =  $('#client_gst_no').val(),

			state_gst = $('#gstn_no').val(),

			state_frm = $('#bill_frm').val(),

			state_to = $('#client_state').val(),

			orgn_id = $('#org_id').val(),

			BM_name = $('#BM_name'+bmsid).text();

		$('#bill_against').val(bill_agnst);

		var edit_temp_data = { "uniq_id":uniq_id, "temp_row_id":temp_row_id, "bill_against_id":bill_agnst, "bmsid":bmsid, "proj_id":project, "sp_id":subproject, "clnt_gst":client_gst, "st_gst":state_gst, "state_frm":state_frm, "state_to":state_to, "orgn":orgn_id };

		if(bill_agnst == '1') {

			$.ajax({

				url:'ajax_Collection/get_work_report.php',

				data: edit_temp_data,

				type:'POST',

				success:function(cat){

					var ss = $.trim(cat);

					$('#ssp').html(ss);

					//$("table").find(".work_row").not("tr.work_"+bmsid).css({ "pointer-events":"none", "opacity": "0.6" });
					//$('#demo_new'+bmsid).slideToggle('slow');

					$("input[name='check[]']:checked").each(function(){

			          	let checked_val_Wrk = $(this).val() ;

			          	$('#biu'+checked_val_Wrk).prop('readonly',false);

			        });
				}

			});	

		}

		if(bill_agnst == '2') {

			$.ajax({

				url:'ajax_Collection/get_supply_report.php',

				data:edit_temp_data,

				type:'POST',

				success:function(cat){

					var ss = $.trim(cat);

					$('#ssp').html(ss);

					//$("table").find(".supply_row").not("tr.supply_"+bmsid).css({ "pointer-events":"none", "opacity": "0.6" });

					// $('#demo_new'+bmsid).slideToggle('slow');

					$("input[name='check[]']:checked").each(function(){

			          	let checked_val_Suply = $(this).val() ;

			          	$('#biu'+checked_val_Suply).prop('readonly',false);

			        });

				}

			});

		}


		if(bill_agnst == '3') { //Note : for trial run variable bmsid==habitate

			//alert()

			$.ajax({

				url:'ajax_Collection/get_trialrun_report.php',

				data:edit_temp_data,

				type:'POST',

				success:function(cat){

					var ss = $.trim(cat);

					$('#ssp').html(ss);

					$("table").find(".trialrun_row").not("tr.trialrun_"+bmsid).css({ "pointer-events":"none", "opacity": "0.6" });

					$('#demo_trial_new'+bmsid).slideToggle('slow');
				}

			});

		}

		$('#add_updt_btn_row').html('<button class="btn btn-warning update_BM" id="Update_'+bmsid+'" onclick="update_particular_temp(\''+uniq_id+'\', \''+temp_row_id+'\', \''+bill_agnst+'\', \''+bmsid+'\', event)">Update '+BM_name+'</button>'); //append update button 
	}

	/**************************************/


	/*FOR Update Particular RECORD FROM TEMP

	**************************************/
	function update_particular_temp(uniq_id, temp_row_id, bill_agnst, bmsid, e){

		e.preventDefault();

		let error = 0;

		let	project = $('#proj').val(),
			subproject = $('#spid').val(),
			bill_frm = $('#bill_frm').val();


		if ( bill_agnst == '1' || bill_agnst == '2' ) {

			let rate = $('#rate'+bmsid).val(),

				total_unit = $('#total_unit'+bmsid).val(),

				igst = $('#igst'+bmsid).val(),

				cgst = $('#cgst'+bmsid).val(),

				sgst = $('#sgst'+bmsid).val(),

				gst_val = $('#gst_val'+bmsid).val(),

				amount = $('#amount'+bmsid).val(),

				basic_raise = $('#basc_raise'+bmsid).val();


			let checked_req_detl = [];


		 	$('input[name="check[]"]:checked').each(function(){

	 			let check_det_val=$(this).val();

	 			if ( bill_agnst == '1' ) {
	 				var work_supply_val = $('input[name="work_val'+check_det_val+'"]').val();
	 			}

				if ( bill_agnst == '2' ) {

	 				var work_supply_val = $('input[name="supply_val'+check_det_val+'"]').val();
	 			}

		  		checked_req_detl.push({

				    'dist_id': $('input[name="distid'+check_det_val+'"]').val(),

				    'block_id': $('input[name="blockid'+check_det_val+'"]').val(),

				    'gpid': $('input[name="gpid'+check_det_val+'"]').val(),

				    'vllgid': $('input[name="vllgid'+check_det_val+'"]').val(),

				    'habitname': $('input[name="habitname'+check_det_val+'"]').val(),

				    'bmsid': $('input[name="bmsid'+check_det_val+'"]').val(),

				    'quantity': $('input[name="quantity'+check_det_val+'"]').val(),

				    'bill_unit': $('input[name="bill_unit'+check_det_val+'"]').val(),

				    'work_supply_val': work_supply_val,

				    'basic_raise': basic_raise,
				});

		 	});

		 	// console.log(checked_req_detl);

			var update_temp_data = { "uniq_id":uniq_id, "temp_row_id":temp_row_id, "bill_against_id":bill_agnst, "bmsid":bmsid, "proj_id":project, "sp_id":subproject, "rate":rate, "total_unit":total_unit, "igst":igst, "cgst":cgst, "sgst":sgst, "gst_val":gst_val, "amount":amount, "basic_raise":basic_raise, "checked_req_detl":checked_req_detl, "bill_frm":bill_frm };

		}

		if ( bill_agnst == '3' ) { //NOTE: bmsid=habitate

			let rate = $('input[name="rate'+bmsid+'"]').val(),

				entered_unit = $('input[name="entered_unit'+bmsid+'"]').val(),

				igst = $('select[name="igst'+bmsid+'"]').val(),

				cgst = $('select[name="cgst'+bmsid+'"]').val(),

				sgst = $('select[name="sgst'+bmsid+'"]').val(),

				gst_val = $('input[name="gst_val'+bmsid+'"]').val(),

				amount = $('input[name="amount'+bmsid+'"]').val(),

				basic_raise = $('input[name="req_basic_pay_trial'+bmsid+'"]').val();



			var update_temp_data = { "uniq_id":uniq_id, "temp_row_id":temp_row_id, "bill_against_id":bill_agnst, "bmsid":bmsid, "proj_id":project, "sp_id":subproject, "rate":rate, "total_unit":entered_unit, "igst":igst, "cgst":cgst, "sgst":sgst, "gst_val":gst_val, "amount":amount, "basic_raise":basic_raise, "bill_frm":bill_frm };

		}

		$.ajax({

			url:'ajax_Collection/update_temp_record.php',

			data:update_temp_data,

			type:'POST',

			dataType: 'json',

			beforeSend:function(){

				// alert(this.data);return false;

				if ( bill_agnst == '1' || bill_agnst == '2' ) {
					return work_validation(error);
				}

				if ( bill_agnst == '3' ) {
					return trial_run_validation(error);
				}

			},

			success:function(res){

				if ( res==uniq_id ) {

					Show_Detail_Record_temp(uniq_id, project, subproject, e);

					bill_against_detail(bill_agnst);

					$('#add_updt_btn_row').append('<span class="alert alert-success" style="margin-left:10px;" ><b>Successfully Updated.</b></span>');
				}else {

					$('#add_updt_btn_row').append('<span class="alert alert-danger" style="margin-left:10px;" ><b>Not Updated.</b></span>');
				}

				setTimeout(function(){

				  	if ( $('#add_updt_btn_row span').length > 0 ) {

				    	$('#add_updt_btn_row span').remove();
				  	}

				}, 4000);

			}

		});

	}
	/**************************************/


	/*FOR FINAL SUBMIT AND UPDATE VALIDATION OF FORM

	************************************************/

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


	/*$('input[name="billprint_req_updt"]').click(function(e){

		// e.preventDefault();

		var error=0;

		let bill_against = $('#bill_against').val();


		if(bill_against != '') {

			if ( bill_against == '1' || bill_against == '2' ) {

				return work_validation(error);
			}

			if ( bill_against == '3' ) {

				return trial_run_validation(error);
			}
		}

	  	if(error > 0){

		    return false; 
	  	}else{

	  		return true;
	  	}

	});*/

	/*****************************************/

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