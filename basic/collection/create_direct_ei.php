<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>



<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>Convert PI to EI : Suryam Group</title>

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



		$(document).ready(function () {

			$('#Client, #project, #subproject, #billing_from, #billing_to').selectize({

				sortField: 'text'

			});

		});

  	</script>

</head>

<body>



	<div id="wrapper">



		<!-- Navigation -->

		<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

			<?php require_once('../header.php'); // include Header Portion ?>

			

			<?php require_once('../menu.php'); // include Menu Portion ?>

		</nav>



		<div id="page-wrapper">

			<div class="container-fluid">

				<div class="row">

					<div class="col-lg-6">

						<h3 class="">Convert Direct PI to EI</h3>

						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while assigning the form.</span>

					</div>

					<div class="col-lg-6">

						<button onClick="window.location.href='bill_list_approve_direct_ei.php'" class="btn btn-warning btn-xs" style="font-weight: bold;float:right;">Back To List</button>

					</div>

				</div>



				<div class="row">

					

					<form name="form" method="post" action="collection_webapi/direct_pi_to_ei_submit.php" class="forms-sample">



						<div class="col-lg-12">

							<div class="col-lg-2">

								<div class="form-group"> 	

									<label for="Client">Client</label>

									<select name="client" class="form-control" id="Client" onchange="load_detail_client(); load_organization();" >

										

										<?php

										$clients=mysqli_query($con,"SELECT * FROM `fin_customers` ORDER BY `id`"); 

										if ($clients->num_rows>0) 

										{

											?>

											<option value="">--Select Client--</option>

											<?php

											while ( $res_client = mysqli_fetch_object($clients) )

											{ 

												echo '<option value="'. $res_client->id . '" >' . $res_client->companynm .'</option>';

											}

										}

										else

										{

											echo '<option value="" >NO DATA FOUND</option>';

										}

										?>

									</select>

								</div>

							</div>

							<div class="col-lg-2">

								<div class="form-group"> 	

									<label for="Project">Project</label>

									<select name="project" class="form-control" id="project" onchange="load_detail_client(); load_organization();">

										<?php

										$projects=mysqli_query($con,"SELECT DISTINCT pbr.project_id, prj.* 

													FROM `prj_billprint` AS pbr 

													LEFT JOIN `prj_project` AS prj ON pbr.project_id = prj.id

													WHERE pbr.approve_status='7' AND pbr.inv_no!='' 

													ORDER BY prj.`pname`"); 

										if ($projects->num_rows>0) 

										{

											?>

											<option value="">--Select Project--</option>

											<?php

											while ( $res_projects = mysqli_fetch_object($projects) )

											{ 

												echo '<option value="'. $res_projects->id . '" >' . $res_projects->pname .'</option>';

											}

										}

										else

										{

											echo '<option value="" >NO DATA FOUND</option>';

										}

										?>

									</select>

								</div>

							</div>

							<div class="col-lg-2">

								<div class="form-group"> 	

									<label for="SubProject">Sub Project</label>

									<select name="subproject" class="form-control" id="subproject" onchange=" load_detail_client(); load_organization();">

										<?php

										$sub_projects=mysqli_query($con,"SELECT DISTINCT pbr.sp_id, subprj.*

														FROM `prj_billprint` AS pbr

														LEFT JOIN `prj_subproject` AS subprj ON pbr.sp_id = subprj.id

														WHERE pbr.approve_status='7' AND pbr.inv_no!='' 

														ORDER BY subprj.`spname`"); 

										if ($sub_projects->num_rows>0) 

										{

											?>

											<option value="">--Select Sub Project--</option>

											<?php

											while ( $res_subprojects = mysqli_fetch_object($sub_projects) )

											{ 

												echo '<option value="'. $res_subprojects->id . '" >' . $res_subprojects->spname .'</option>';

											}

										}

										else

										{

											echo '<option value="" >NO DATA FOUND</option>';

										}

										?>

									</select>

								</div>

							</div>

							<div class="col-lg-2">

								<div class="form-group"> 	

									<label for="SubProject">Billing From</label>

									<select name="billing_from" class="form-control" id="billing_from" onchange=" load_detail_client(); load_organization();">

										

										<?php

										$billing_from=mysqli_query($con,"SELECT DISTINCT pbr.billing_from, p_state.*

															FROM `prj_billprint` AS pbr

    														LEFT JOIN prj_state AS p_state ON pbr.billing_from = p_state.id

    														WHERE pbr.approve_status='7' AND pbr.inv_no!='' 

    														ORDER BY p_state.sname ");

    									if ($billing_from->num_rows>0) 

										{

											?>

											<option value="">--Select Billing From--</option>

											<?php 

											while ( $res_billing_from = mysqli_fetch_object($billing_from) )

											{ 

												echo '<option value="'. $res_billing_from->id . '" >' . $res_billing_from->sname .'</option>';

											}

										}

										else

										{

											echo '<option value="" >NO DATA FOUND</option>';

										}

										?>

									</select>

								</div>

							</div>

							<div class="col-lg-2">

								<div class="form-group"> 	

									<label for="EI_no">EI No.</label>

									<input type="text" class="form-control" name="EI_no" value="" required>

								</div>

							</div>

							<div class="col-lg-2">

								<div class="form-group"> 	

									<label for="EI_date">EI Date.</label>

									<input type="date" class="form-control" name="EI_date" value="" required>

								</div>

							</div>

						</div>



						<div class="col-lg-12">



							<div class="col-lg-3">

								<div class="form-group"> 	

									<label for="org_name">Organization.</label>

									<input type="text" class="form-control" name="org_name" value="" readonly>

									<input type="hidden" class="form-control" name="org_id" value="" >

								</div>

							</div>



						</div>



						<div class="col-lg-12" >

							<div class="table-responsive">

								<table class="table table-bordered ">

									<thead>

										<th>SL NO.</th>

										<th>PROJECT</th>

										<th>SUB PROJECT</th>

										<th>PI NO</th>

										<th>PI DATE</th>

										<th>PI AMOUNT</th>

										<th>RECEIVED</th>

										<th>DEDUCTION</th>

										<th>REVERSED</th>

										<th>DETAILS</th>

									</thead>

									<tbody id="list_client_project">

										<tr>

											<td colspan="10" style="color:red;text-align:center;"><b>NO DATA FOUND</b></td>

										</tr>

									</tbody>

								</table>

							</div>

						</div>



						<div class="col-lg-12">

							<input type="submit" class="btn btn-success" name="EI_submit" id="EI_submit" value="Submit" style="float:right;">

						</div> 



						<div class="col-lg-12">

							<?php 

							if( isset($_GET['msg']) ) 

							{ 

								if ( $_GET['msg'] == '2' ) 

								{

									$msg = "<strong>Please Try Again! </strong> Unable to Add EI Request.";

									$class = "alert-danger";

								}



								if ( $_GET['msg'] == '3' ) 

								{

									$msg = "<strong>Exist! </strong>EI Number.";

									$class = "alert-warning";

								}

								echo '<div class="alert alert-dismissible '.$class.'">

										<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>

		  								'.$msg.'

									</div>'; 

							} 

							?>

						</div>

						

					</form>



				</div>

			</div>

		</div><!-- page-wrapper end -->

		

		<?php require_once('../footer.php'); ?>



	</div><!-- wrapper end -->



	<script type="text/javascript">



	    function load_detail_client()

	    {

	    	let client_val = $('#Client').val(),

	    		project_id = $('#project').val(),

	    		subprj_id = $('#subproject').val(),

	    		billing_from = $('#billing_from').val();

	    		

	    	var client_text = $('#Client').text();

	    	let client_det_html = ''; let edit_html = '';



	    	$.ajax({

	    		url:'ajax_Collection/load_detail_direct_client.php',

	    		data:{ client_val:client_val, client_text:client_text, project_id:project_id, subprj_id:subprj_id, billing_from:billing_from },

	    		beforeSend:function(){

	    			// alert(this.data); return false;

	    		},

	    		type:'POST',

	    		dataType: 'html',

	    		success:function(response){



	    			$('#list_client_project').html(response);



	        	}

	     	});



	    }


	    function load_organization()

	    {

	    	let client_val = $('#Client').val(),

	    		project_id = $('#project').val(),

	    		subprj_id = $('#subproject').val(),

	    		billing_from = $('#billing_from').val();



	    	$.ajax({

	    		url:'ajax_Collection/load_organization.php',

	    		data:{ client_val:client_val, project_id:project_id, subprj_id:subprj_id, billing_from:billing_from },

	    		beforeSend:function(){

	    			// alert(this.data); return false;

	    		},

	    		type:'POST',

	    		dataType: 'json',

	    		success:function(response){



	    			$.each(response, function(key,valueObj){					   	

					    $('input[name="org_name"]').val(valueObj.org_name);

					    $('input[name="org_id"]').val(valueObj.org_id);	//hidden				    

					});



	        	}

	     	});

	    }

	    

    	



		function edit_bill_unt( bill_id, res_amt_id ) {



			let hide_billunt = $('#hide_billunt_'+bill_id+'_'+res_amt_id).val();

			// alert(hide_billunt);



			if( !$('#check'+bill_id+'_'+res_amt_id).is(":checked") ) {

				$('#biu_'+bill_id+'_'+res_amt_id).val(0);

			}



			if( $('#check'+bill_id+'_'+res_amt_id).is(":checked") ) {

				$('#biu_'+bill_id+'_'+res_amt_id).val(hide_billunt);

			}



			calculate_amount_PI( bill_id, res_amt_id, pbr_id);

		}





		$('#EI_submit').on('click',function(){



			let err = 0;

			var checked = $(".PI_check:checked").length > 0;

	    	if (!checked) {

				err += 1;

				alert("Please check at least one checkbox");

			}



			$('.PI_check:checked').each(function() {

				let check_id = this.value;

				let rcvd_amt = $('#rcvd_amt'+check_id).val(),

					deduct_amt = $('#deduct_amt'+check_id).val(),

					g_total_amnt = $('#g_total_amnt_'+check_id).val();



				let total_amt = parseFloat(rcvd_amt) + parseFloat(deduct_amt);



				if ( total_amt!=g_total_amnt ) {

					err += 1;

					alert("Please ensure that RECEIVED + DEDUCTION = GRAND TOTAL");

					$('#rcvd_amt'+check_id).css("border","1px solid red");

					$('#deduct_amt'+check_id).css("border","1px solid red");

					$('#g_total_amnt_'+check_id).css("border","1px solid red");

				} else {

					$('#rcvd_amt'+check_id).css("border","1px solid green");

					$('#deduct_amt'+check_id).css("border","1px solid green");

					$('#g_total_amnt_'+check_id).css("border","1px solid green");

				}



			});



		  	if(err > 0) {

		    	return false; 

		  	}



		})



		function isNumberKey(evt) {

			var charCode = (evt.which) ? evt.which : evt.keyCode;

			if (charCode != 46 && charCode > 31 

				&& (charCode < 48 || charCode > 57))

				return false;



			return true;

		}





	</script>



	<style type="text/css">

		.amount_css{

			text-align: right;

		}

	</style>



	<!-- Metis Menu Plugin JavaScript -->

	<script src="../js/metisMenu.min.js"></script>



	<!-- Custom Theme JavaScript -->

	<script src="../js/startmin.js"></script>



</body>

</html>