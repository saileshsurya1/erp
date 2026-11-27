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
			<div class="container-fluid" style="margin-top: 40px;">
				<div class="row">
					<div class="col-lg-6">
						<h3 class="">Convert PI to EI</h3>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while assigning the form.</span>
					</div>
					<div class="col-lg-6">
						<button onClick="window.location.href='cmc_bill_list_ei_approve.php'" class="btn btn-warning btn-xs" style="font-weight: bold;float:right;">Back To List</button>
					</div>
				</div>

				<div class="row">
					
					<form name="form" method="post" action="collection_webapi/cmc_pi_to_ei_submit.php" class="forms-sample">

						<div class="col-lg-12">
							<div class="col-lg-3">
								<div class="form-group"> 	
									<label for="orgn">Organisation</label>
									<select name="orgn_id" class="form-control" id="orgn_id" onchange="load_client(this.value);">
										<option value="">--Select Organisation--</option>
										<?php
										$org_sql=mysqli_query($con,"SELECT id,organisation FROM `prj_organisation` ORDER BY `id`"); 
										while ( $res_orgn = mysqli_fetch_object($org_sql) )
										{ 
											echo '<option value="'. $res_orgn->id . '" >' . $res_orgn->organisation .'</option>';
										}
										?>
									</select>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group"> 	
									<label for="Client">Client</label>
									<select name="client" class="form-control" id="Client" onchange="load_detail_client(this.value);">
										<option value="">--Select Client--</option>
										
									</select>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group"> 	
									<label for="EI_no">EI No.</label>
									<input type="text" class="form-control" name="EI_no" value="" required>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group"> 	
									<label for="EI_date">EI Date.</label>
									<input type="date" class="form-control" name="EI_date" value="" required>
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
							<input type="submit" name="EI_submit" id="EI_submit" value="Submit" style="float:right;">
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
								
								echo '<div class="alert alert-dismissible '.$class.'">
										<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
		  								'.$msg.'
									</div>';
								} 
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
		
		$(document).ready(function () {
			$('#orgn_id').selectize({
				sortField: 'text'
			});
		});

		function load_client(orgn_val)
	    {
	    	

	    	$.ajax({
	    		url:'ajax_Collection/cmc_load_client.php',
	    		data:{type:1, orgn_val:orgn_val },
	    		type:'POST',
				success:function(bat){
				var sd = $.trim(bat);
				$('#Client').html(sd);
				}
	     	});

	    }

	    function load_detail_client(client_val)
	    {
	    	var client_text = $('#Client').text();
	    	var orgn_val = $('#orgn_id').val();
	    	let client_det_html = ''; let edit_html = '';

	    	$.ajax({
	    		url:'ajax_Collection/cmc_load_detail_client.php',
	    		data:{ client_val:client_val,orgn_val:orgn_val,client_text:client_text },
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

	    /*function edit_PI_record(bill_id, unique_id, prj_amt_id, bill_agnst, bmsid, bm_name, e)
	    {
	    	e.preventDefault();
	    	var error = 0;
	    	let PI_check = $('#PI_check_'+bill_id).is(":checked");
	    	let rcvd_amt = $('#rcvd_amt'+bill_id).val();

	    	let bmname = $('#'+bm_name).text(),
	    		rate = $('#rate_'+bm_name).text(),
	    		basic_req = $('#basic_req_'+bm_name).val(),
	    		gst_slab = $('#gst_slab_'+bm_name).text(),
	    		gst_req = $('#gst_req_'+bm_name).val(),
	    		tot_basic = $('#tot_basic_'+bm_name).val(),
	    		tot_gst = $('#tot_gst_'+bm_name).val(),
	    		grand_total = $('#g_total_'+bm_name).val();

	    	$.ajax({
	    		url:'ajax_Collection/load_WST_PI.php',
	    		data:{ unique_id:unique_id, bill_agnst:bill_agnst, bmsid:bmsid },
	    		beforeSend:function(){
	    			// alert(this.data); return false;
	    			if ( !$('#PI_check_'+bill_id).is(":checked") ) 
	    			{
	    				error += 1;
						alert('The relevant checkbox is not checked');
	    			}
	    			else
	    			{
	    				$('#PI_check_'+bill_id).css("border","1px solid green");
	    			}

	    			if ( rcvd_amt == 0 || rcvd_amt =='' ) 
	    			{
	    				error += 1;
						$('#rcvd_amt'+bill_id).css("border","1px solid red");
	    			}
	    			else
	    			{
	    				$('#rcvd_amt'+bill_id).css("border","1px solid green");
	    			}

				  	if(error > 0)
				  	{
				    	return false; 
				  	}

	    		},
	    		type:'POST',
	    		dataType: 'html',
	    		success:function(response){

	    			$('#myModal_PI_detl').modal();

	    			$('#myModal_PI_detl .modal-title').html(bmname);
	    			$('#myModal_PI_detl #rate_modal').html('<label>Rate:</label> '+rate);
	    			$('#myModal_PI_detl #basic_req_modal').html('<label>Basic Req:</label> '+basic_req+'%');
	    			$('#myModal_PI_detl #gst_slab_modal').html('<label>GST Slab:</label> '+gst_slab);
	    			$('#myModal_PI_detl #gst_req_modal').html('<label>GST Req:</label> '+gst_req+'%');
	    			$('#myModal_PI_detl #tot_basic_modal').html('<label>Total Basic:</label> '+tot_basic);
	    			$('#myModal_PI_detl #tot_gst_modal').html('<label>Total GST:</label> '+tot_gst);
	    			$('#myModal_PI_detl #g_tot_modal').html('<label>Grand Total:</label> '+grand_total);

	    			$('#load_WST_PI').html(response);

	        	}
	     	});
	    }*/

    	function calculate_amount_PI( bill_id, bm_name, z )
		{
			// alert(bms_id+' '+bill_id+' '+bm_name);
			let bmname = $('#'+bm_name).text(),
	    		rate = $('#rate_'+bm_name+bill_id).val(),
	    		basic_req = $('#basic_req_'+bm_name+bill_id).val(),
	    		gst_slab = $('#gst_slab_'+bm_name+bill_id).text(),
	    		gst_req = $('#gst_req_'+bm_name+bill_id).val(),
	    		gst_intrest = $('#gst_intrest_'+bm_name+bill_id).val();

	    	var unt = $('#biu'+bm_name+bill_id+z).val();
	    	var hide_billunt = $('#hide_billunt'+bm_name+bill_id+z).val();
			var pndg = $('#pnding_unt'+bm_name+bill_id+z).val();
			var conv_qnty = $('#ciu'+bm_name+bill_id+z).val();

		   	let calc_unt = parseInt(hide_billunt) + parseInt(pndg);
		   	// console.log(calc_unt);

	    	var total_unit = tax_amnt = gst_data = tot_amount = 0;

			if( parseInt(unt) > parseInt(conv_qnty) || parseInt(unt) > parseInt(calc_unt) )
	    	{
	    		alert("Unit Cannot be Greater than Conversion quantity");
	    		$('#biu'+bm_name+bill_id+z).val(hide_billunt);
	    	}

	    	$(".bilunt"+bm_name+bill_id).each(function(){
				if ( $(this).val()!="" ) 	
				{
					console.log($(this).val());
					var sum = $(this).val();
					total_unit += parseInt(sum);
				}

				// console.log(total_unit);

			});

			tax_amnt = total_unit * rate * (basic_req/100);
			gst_val = rate * total_unit * (gst_intrest / 100);
			tot_amount = parseFloat(tax_amnt) + parseFloat(gst_val);

			$('#raised_qty_'+bm_name+bill_id).val(total_unit);
			$('#tot_basic_'+bm_name+bill_id).val(tax_amnt.toFixed(2));
			$('#tot_gst_'+bm_name+bill_id).val(gst_val.toFixed(2));
			$('#g_total_'+bm_name+bill_id).val(tot_amount.toFixed(2));

			let total_tax_amnt = total_gst = grand_total_amnt = 0;
	    	$(".tot_basic_"+bill_id).each(function(){
				if ( $(this).val()!="" ) 	
				{
					// console.log($(this).val());
					var sum_basic = $(this).val();
					total_tax_amnt += parseInt(sum_basic);
				}
			});

	    	$(".tot_gst_"+bill_id).each(function(){
				if ( $(this).val()!="" ) 	
				{
					// console.log($(this).val());
					var sum_gst = $(this).val();
					total_gst += parseFloat(sum_gst);
				}
			});

	    	$(".g_total_"+bill_id).each(function(){
				if ( $(this).val()!="" ) 	
				{
					// console.log($(this).val());
					var sum_grand_total = $(this).val();
					grand_total_amnt += parseFloat(sum_grand_total);
				}
			});

	    	$('#demo'+bill_id+' .total_basic #g_total_basic_'+bill_id).val(total_tax_amnt.toFixed(2));
	    	$('#demo'+bill_id+' .total_gst #g_total_gst_'+bill_id).val(total_gst.toFixed(2));
	    	$('#demo'+bill_id+' .grand_total #g_total_amnt_'+bill_id).val(grand_total_amnt.toFixed(2));
		}

		function edit_bill_unt( bill_id, bm_name, z )
		{
			let hide_billunt = $('#hide_billunt'+bm_name+bill_id+z).val();
			// alert(hide_billunt);

			if( !$('#check'+bm_name+bill_id+z).is(":checked") )
			{
				$('#biu'+bm_name+bill_id+z).val(0);
			}

			if( $('#check'+bm_name+bill_id+z).is(":checked") )
			{
				$('#biu'+bm_name+bill_id+z).val(hide_billunt);
			}

			calculate_amount_PI(bill_id, bm_name, z);
		}


		

		function isNumberKey(evt)
		{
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