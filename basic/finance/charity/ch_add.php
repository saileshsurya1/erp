<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php require_once('../../workflownotif.php'); ?> 

<?php
  if(isset($_POST['charitymt'])) // Add query
  {
    $charity_name =  $_POST['charity_name'];

    $charity_type =  $_POST['charity_type'];

	$charity_subtype =  $_POST['charity_subtype'];

    $from_date =  $_POST['from_date'];

    $to_date =  $_POST['to_date'];

    $amount =  $_POST['amount'];

    $mode =  $_POST['mode'];

    $remakrs =  mysqli_real_escape_string($con,$_POST['remarks']);

    $created_on = date('Y-m-d H:i:s');

    $flow_by = $_SESSION['ERP_SESS_ID'];


	$sqll = mysqli_query($con,"SELECT * FROM `fin_charity_details` WHERE creditor_id = '$charity_name' AND status != 3");
	$f_prj_bn_sc = mysqli_num_rows($sqll);
	if($f_prj_bn_sc == 0){

    $charityadd = mysqli_query($con, "INSERT INTO `fin_charity_details` (`creditor_id`, `charity_type`,`charity_subtype`,`from_date`,`to_date`,`amount`,`mode`,`message`,`created_on`,`created_by`) VALUES 
    ('$charity_name', '$charity_type','$charity_subtype','$from_date', '$to_date','$amount','$mode','$remakrs','$created_on','$flow_by')");

$last_id= mysqli_insert_id($con);

$created_by = $_SESSION['ERP_SESS_ID'];
$req_no = 'NA';
$apprv_id = 43;
$created_id = $_SESSION['ERP_SESS_ID'];
$stge = 'Entry';
$type_name = "Charity";
$amount = "NA";
$last_id = $last_id;


$msg = "New Charity pending for Initial Approval";

$page_url = "finance/charity/ch_view.php?p_id=$last_id";

sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);

    echo "<script>window.location.href = 'ch_list.php'</script>";
}else{
	$msg="This User Already Exist."; 
}
  }
?>



<?php
  if(isset($_POST['updrwsbmt'])) // update query
  {
	$id = $_GET['id'];

    $charity_type =  $_POST['charity_type'];

	$charity_subtype =  $_POST['charity_subtype'];

    $from_date =  $_POST['from_date'];

    $to_date =  $_POST['to_date'];

    $amount =  $_POST['amount'];

    $mode =  $_POST['mode'];

    $remakrs =  mysqli_real_escape_string($con,$_POST['remarks']);

    $created_on = date('Y-m-d H:i:s');

    $flow_by = $_SESSION['ERP_SESS_ID'];

    $charityadd = mysqli_query($con, "UPDATE fin_charity_details SET `charity_type` = '$charity_type',`charity_subtype` = '$charity_subtype',`from_date` = '$from_date',`to_date` = '$to_date',`amount` = '$amount',`mode` = '$mode',`message` = '$remakrs',`status` = '0' WHERE id = $id");

	$created_by = $_SESSION['ERP_SESS_ID'];
	$req_no = 'NA';
	$apprv_id = 43;
	$created_id = $_SESSION['ERP_SESS_ID'];
	$stge = 'Recheck/Update';
	$type_name = "Charity";
	$amount = "NA";
	$last_id = $id;

	
	$msg = "Charity pending for Initial Approval";
	
	$page_url = "finance/charity/ch_view.php?p_id=$id";

	sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);

    echo "<script>window.location.href = 'ch_list.php'</script>";

  }
?>

<!DOCTYPE html>

<html lang="en">



<head>

<meta charset="utf-8">

<meta http-equiv="X-UA-Compatible" content="IE=edge">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?php if(isset($_GET['id'])) { echo "Update Details Charity :"; } else { echo "Charity Details Add:" ;} ?> : Suryam Group</title>

<!-- Bootstrap Core CSS -->

<link href="../../css/bootstrap.min.css" rel="stylesheet">

<!-- MetisMenu CSS -->

<link href="../../css/metisMenu.min.css" rel="stylesheet">

<!-- Timeline CSS -->

<link href="../../css/timeline.css" rel="stylesheet">

<!-- Custom CSS -->

<link href="../../css/startmin.css" rel="stylesheet">

<!-- Morris Charts CSS -->

<link href="../../css/morris.css" rel="stylesheet">

<!-- Custom Fonts -->

<link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

<!--[if lt IE 9]>



<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>



<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>



<![endif]-->

<!-- jQuery -->

<script src="../../js/jquery.min.js"></script>

<!-- Bootstrap Core JavaScript -->

<script src="../../js/bootstrap.min.js"></script>

<link rel="shortcut icon" href="../../images/favicon.png" />

<style>

	label {

		text-align: center;

	}

	

	.glyphicon {

		line-height: 0 !important;

	}

</style>



<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>

<!-- SELECTIZE CDNs -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<!-- SELECTIZE CDNs -->

<script>

	$(document).ready(function() {

		startclock();

	})

</script>



<script>

  	$(document).ready(function () {

      	$('#charity_name').selectize({

          sortField: 'text'

      	});

  	});

</script>



<script>

	// Form Validation

	$(document).ready(function() {

		

		$("#drwsbmt").click(function() {

			var charity_name = $("#charity_name").val();

			// var location = $("#location").val();

			// var address = $("#address").val();

            var charity_subtype = $("#charity_subtype").val();

			var charity_type = $("#charity_type").val();

			var from_date = $("#from_date").val();

            var to_date = $("#to_date").val();

            var amount = $("#amount").val();

			var mode = $("#mode").val();

			var remarks = $("#remarks").val();

			

			// Checking for Blank Fields.

			if (charity_name == '') {

				$("#ch_message").html("Select Name of Person/Organization ");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#charity_name').css("border","1px solid #ec1313");
               $('#charity_name').focus();
               return false;

			} else if (charity_type == '') {

				$("#ch_message").html("Select Charity Type");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#charity_type').css("border","1px solid #ec1313");
               $('#charity_type').focus();

				return false;

			} 

            else if (charity_type == '1' && charity_subtype == '') {
				
			   $("#ch_message").html("Select Charity Sub Type");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#charity_subtype').css("border","1px solid #ec1313");
               $('#charity_subtype').focus();

				return false;
           
        } 
	
		else if (charity_subtype == '2' && from_date == '') {
			   $("#ch_message").html("Select From Date");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#from_date').css("border","1px solid #ec1313");
               $('#from_date').focus();

				return false;
           
        } 
		else if (charity_subtype == '2' && to_date == '') {


		$("#ch_message").html("Select To Date");
		$("#errch_message").show().delay(6000).fadeOut();
		// $('#to_date').css("border","1px solid #ec1313");
		$('#to_date').focus();

		return false;

		} 
		else if (charity_subtype == '2'&& amount == '') {
			   $("#ch_message").html("Select Amount");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#amount').css("border","1px solid #ec1313");
               $('#amount').focus();

				return false;
           
        } 
		else if (charity_subtype == '2' && mode == '') {
			   $("#ch_message").html("Select Mode");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#mode').css("border","1px solid #ec1313");
               $('#mode').focus();

				return false;
           
        } 
		
		else if (charity_subtype == '1' && from_date == '') {


			   $("#ch_message").html("Select From Date");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#from_date').css("border","1px solid #ec1313");
               $('#from_date').focus();

				return false;
            
        } 

			else if (charity_subtype == '1' && amount == '') {


			$("#ch_message").html("Select Amount");
			$("#errch_message").show().delay(6000).fadeOut();
			// $('#amount').css("border","1px solid #ec1313");
			$('#amount').focus();

			return false;

			} 
			else if (charity_subtype == '1' && mode == '') {


			$("#ch_message").html("Select Mode");
			$("#errch_message").show().delay(6000).fadeOut();
			// $('#mode').css("border","1px solid #ec1313");
			$('#mode').focus();

			return false;

			} 
	
		    else if (remarks == '') {

			$("#ch_message").html("Remarks Requer");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#remarks').css("border","1px solid #ec1313");
               $('#remarks').focus();

			return false;
        }
    
			 else {

				return true;

			}

		});

	});

</script>

<script>

// Form Validation

	$(document).ready(function() {

		

		$("#updrwsbmt").click(function() {

			// var charity_name = $("#charity_name").val();

			// var location = $("#location").val();

			// var address = $("#address").val();

            var charity_subtype = $("#charity_subtype").val();

			var charity_type = $("#charity_type").val();

			var from_date = $("#from_date").val();

            var to_date = $("#to_date").val();

            var amount = $("#amount").val();

			var mode = $("#mode").val();

			var remarks = $("#remarks").val();

			

			// Checking for Blank Fields.

			 if (charity_type == '') {

				$("#ch_message").html("Select Charity Type");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#charity_type').css("border","1px solid #ec1313");
               $('#charity_type').focus();

				return false;

			} 

            else if (charity_type == '1' && charity_subtype == '0') {
				
			   $("#ch_message").html("Select Charity Sub Type");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#charity_subtype').css("border","1px solid #ec1313");
               $('#charity_subtype').focus();

				return false;
           
        } 
		else if (charity_type == '1' && charity_subtype == '') {
				
				$("#ch_message").html("Select Charity Sub Type");
				$("#errch_message").show().delay(6000).fadeOut();
			 //    $('#charity_subtype').css("border","1px solid #ec1313");
				$('#charity_subtype').focus();
 
				 return false;
			
		 } 
	
		else if (charity_subtype == '2' && from_date == '') {
			   $("#ch_message").html("Select From Date");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#from_date').css("border","1px solid #ec1313");
               $('#from_date').focus();

				return false;
           
        } 
		else if (charity_subtype == '2' && to_date == '') {


		$("#ch_message").html("Select To Date");
		$("#errch_message").show().delay(6000).fadeOut();
		// $('#to_date').css("border","1px solid #ec1313");
		$('#to_date').focus();

		return false;

		} 
		else if (charity_subtype == '2'&& amount == '0.00') {
			   $("#ch_message").html("Select Amount");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#amount').css("border","1px solid #ec1313");
               $('#amount').focus();

				return false;
           
        } 
		else if (charity_subtype == '2'&& amount == '') {
			   $("#ch_message").html("Select Amount");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#amount').css("border","1px solid #ec1313");
               $('#amount').focus();

				return false;
           
        } 
		else if (charity_subtype == '2' && mode == '0') {
			   $("#ch_message").html("Select Mode");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#mode').css("border","1px solid #ec1313");
               $('#mode').focus();

				return false;
           
        } 
		else if (charity_subtype == '2' && mode == '') {
			   $("#ch_message").html("Select Mode");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#mode').css("border","1px solid #ec1313");
               $('#mode').focus();

				return false;
           
        } 
		
		else if (charity_subtype == '1' && from_date == '') {


			   $("#ch_message").html("Select From Date");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#from_date').css("border","1px solid #ec1313");
               $('#from_date').focus();

				return false;
            
        } 

			else if (charity_subtype == '1' && amount == '0.00') {


			$("#ch_message").html("Select Amount");
			$("#errch_message").show().delay(6000).fadeOut();
			// $('#amount').css("border","1px solid #ec1313");
			$('#amount').focus();

			return false;

			} 
			else if (charity_subtype == '1' && amount == '') {


			$("#ch_message").html("Select Amount");
			$("#errch_message").show().delay(6000).fadeOut();
			// $('#amount').css("border","1px solid #ec1313");
			$('#amount').focus();

			return false;

			} 
			else if (charity_subtype == '1' && mode == '0') {


			$("#ch_message").html("Select Mode");
			$("#errch_message").show().delay(6000).fadeOut();
			// $('#mode').css("border","1px solid #ec1313");
			$('#mode').focus();

			return false;

			} 
			else if (charity_subtype == '1' && mode == '') {


			$("#ch_message").html("Select Mode");
			$("#errch_message").show().delay(6000).fadeOut();
			// $('#mode').css("border","1px solid #ec1313");
			$('#mode').focus();

			return false;

			} 
	
		else if (remarks == '') {

			$("#ch_message").html("Remarks Requer");
               $("#errch_message").show().delay(6000).fadeOut();
            //    $('#remarks').css("border","1px solid #ec1313");
               $('#remarks').focus();

			return false;

}
			 else {

				return true;

			}

		});

	});

</script>





				

</head>



			<body>

				<div id="wrapper">

					<!-- Navigation -->

					<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

						<?php require_once('../../header.php'); // include Header Portion ?>

						<?php require_once('../../menu.php'); // include Menu Portion ?> 

					</nav>

					<div id="page-wrapper">

						<div class="row">

							<div class="col-lg-10">

								<h4 class="page-header">

								<?php if(isset($_GET['id'])) { echo "Edit Charity:"; } else { echo "Add Charity :" ;} ?> </h4> 

													

							</div>
							<div class="col-lg-2" style="padding-top: 35px;"><button onClick='javascript:location.href="ch_list.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button></div>

							<!-- /.col-lg-12 -->

						</div>
						<!-- <div class="col-md-12" id="errch_message" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="ch_message"></strong>
                                 </div> -->
						<!-- /.row -->

						<div class="row">

							<!-- Body Starts Here -->

							<!-- <span style="float:right;">



					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>



				</span> -->

					<?php 

						if(isset($msg)) { 

							echo "<b id='error_message' style=color:red;>".$msg."</b>";echo "<br>"; 

						}



						if(isset($_GET['id'])){

							$gtw = $_GET['id'];

							$upqry = mysqli_query($con,"SELECT * FROM fin_charity_details WHERE id = '$gtw' ");

							$rowupd = mysqli_fetch_object($upqry);

						}

					?>

			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

				<fieldset>

					<div class="col-lg-12">

						<div class="col-lg-3">

							<div class="form-group"> <label for="project_name">Name of Person/Organization <span style="color:red">*</span></label> 

								<select name="charity_name" id="charity_name" class="form-control" placeholder="Name of Person/Organization"  onchange="org()"  autocomplete="off" <?php if(isset($_GET['id'])){echo 'disabled' ;} ?>>


							  		<?php

										if(isset($_GET['id'])) { // Only for Update Purpose

										$unitcha=mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = $rowupd->creditor_id");

										$getunitcha = mysqli_fetch_object($unitcha);



										echo '<option value="'. $getunitcha->id . '">' . $getunitcha->companynm .'</option>';

										}

									?>
								<option value="">Name of Person/Organization</option>

																	<?php 

									$unitcha=mysqli_query($con,"SELECT p.*
									FROM   prj_creditor p
									WHERE p.group_subtype='109' AND p.cred_status = '1' AND NOT EXISTS (SELECT *
													FROM   fin_charity_details od
													WHERE  p.id = od.creditor_id AND od.status != 3)");

								while($rr = mysqli_fetch_object($unitcha)){

								$ids = $rr->id;

								$name_b = $rr->companynm;

								?><option value="<?php echo $ids; ?>"><?php echo $name_b; ?></option><?php	

								}
										

									 ?>



								</select>

							</div>

						</div>

                                
								<?php if(isset($_GET['id'])) { ?>
									<div class = "org">
									<?php }else { ?>
                                <div class = "org" style="display: none;">
								<?php }?>

						<div class="col-lg-3">

							<div class="form-group"> 

								<label for="drawing_name">Location</label> 

                                <textarea class="form-control" name="location" id="location" disabled><?php if(isset($_GET['id'])){echo $getunitcha->bilattn;} ?></textarea>

							</div>

						</div>

						<div class="col-lg-3">

							<div class="form-group">

								<label for="drawing_desc">Address</label> 

								<textarea class="form-control" name="address" id="address" disabled><?php if(isset($_GET['id'])){echo $getunitcha->biladd;} ?></textarea>

							</div>

						</div>

						<div class="col-lg-3">

							<div class="form-group">

								<label for="draw_attach">Contact</label>

                                <textarea class="form-control" name="contact" id="contact" disabled><?php if(isset($_GET['id'])){echo $getunitcha->bilphone;} ?></textarea>

							</div>

						</div>
</div>
<?php if(isset($_GET['id'])) { ?>
	<div class="col-lg-12 org">
<?php }else { ?>
        <div class="col-lg-12 org" style="display: none;">
<?php } ?>

<div class="col-lg-2" style="padding: 0px;">

    <div class="form-group"> <label for="project_name">Charity Type <span style="color:red">*</span></label> 

        <select name="charity_type" id="charity_type" class="form-control" onchange="charity_type_change()">

<?php

if(isset($_GET['id'])) { ?>
<option value= "<?php echo $rowupd->charity_type ?>" >
	<?php if(($rowupd->charity_type) == 1){ echo "Regular Charity" ;}else if(($rowupd->charity_type)== 2){echo "Irregular Charity" ;} ?>
</option>
<?php if(($rowupd->charity_type) == 1){?>
	<option value="2">Irregular Charity</option>
<?php }else{ ?>
	<option value="1">Regular Charity</option>
	<?php } ?>
<?php }else{ ?>



              <option value="">Select Charity Type</option>

              <option value="1">Regular Charity</option>
              <option value="2">Irregular Charity</option>

			  <?php } ?>
        </select>

    </div>

</div>
	<?php if((isset($_GET['id'])) && (($rowupd->charity_type) == '1')) { ?>
		<div class="col-lg-2 charity_type">
									<?php }else { ?>
										<div class="col-lg-2 charity_type" style="display: none">
								<?php }?>
    <div class="form-group"> <label for="project_name">Charity Sub Type <span style="color:red">*</span></label> 

        <select name="charity_subtype" id="charity_subtype" class="form-control" onchange="charity_subtype_change()">



              <?php

                if(isset($_GET['id'])&& (($rowupd->charity_subtype) != 0)) { ?>
                <option value= "<?php echo $rowupd->charity_subtype ?>" >
					<?php if(($rowupd->charity_subtype) == 1){ echo "Infinity" ;}else if(($rowupd->charity_subtype)== 2){echo "Fixed" ;} ?>
				</option>
				
				<?php if(($rowupd->charity_subtype) == 1){?>
					<option value="2">Fixed</option>
			    <?php }else{ ?>
					<option value="1">Infinity</option>
				<?php } ?>
				<option value="">Select Charity Sub Type</option>
                <?php }else{ ?>

				

              <option value="">Select Charity Sub Type</option>

              <option value="2">Fixed</option>
              <option value="1">Infinity</option>

			  <?php } ?>
        </select>

    </div>

</div>

        
		<?php if((isset($_GET['id'])) && (($rowupd->charity_type) == 1)) { ?>
			<div class="charity_subtype">
									<?php }else { ?>
										<div class="charity_subtype" style="display: none">
								<?php }?>

<div class="col-lg-2">

    <div class="form-group"> 

        <label for="drawing_name">From Date</label> 

        <input type = "date" class="form-control" name="from_date" id="from_date" onchange="<?php if(!isset($_GET['id'])) { echo 'javascript:date_create()';}  else if((isset($_GET['id']) && (($rowupd->charity_type) != 1))) { echo 'javascript:date_create()';}?>" value="<?php if(isset($_GET['id'])){echo $rowupd->from_date;} ?>">

    </div>

</div>
<?php if((isset($_GET['id'])) && (($rowupd->to_date) != '0000-00-00')) { ?>
	<div class="col-lg-2 infinity">
									<?php }else { ?>
										<div class="col-lg-2 infinity" style="display: none">
								<?php }?>

    <div class="form-group">

        <label for="drawing_desc">To Date</label> 

        <input type = "date" class="form-control" min = "<?php if(isset($_GET['id'])) { echo $rowupd->from_date ;}?>" name="to_date" id="to_date" value="<?php if(isset($_GET['id'])){echo $rowupd->to_date;} ?>" <?php if(!isset($_GET['id'])) { echo 'readonly';} else if((isset($_GET['id']) && (($rowupd->charity_type) != 1))){ echo 'readonly';}?>>

    </div>

</div>

<div class="col-lg-2">

    <div class="form-group">

        <label for="draw_attach">Amount</label>

        <input type = "number" class="form-control" name="amount" id="amount" value="<?php if(isset($_GET['id'])){echo $rowupd->amount;} ?>">

    </div>

</div>



<div class="col-lg-2">


    <div class="form-group"> <label for="project_name">Mode</label> 

        <select name="mode" id="mode" class="form-control">

			<?php
			 if(isset($_GET['id']) && (($rowupd->mode) != 0)) { ?>
                <option value= "<?php echo $rowupd->mode ?>" >
					<?php if(($rowupd->mode) == 1){ echo "Monthly" ;}else if(($rowupd->mode)== 2){echo "Yearly" ;} ?>
				</option>
				<?php if(($rowupd->mode) == 1){?>
					<option value="2">Yearly</option>
			    <?php }else{ ?>
					<option value="1">Monthly</option>
				<?php } ?>
                <?php }else{ ?>



              <option value="">Select Mode</option>

              <option value="1">Monthly</option>
              <option value="2">Yearly</option>

			  <?php } ?>
        </select>

    </div>

</div>

</div>

<?php if(isset($_GET['id'])) { ?>
	<div class="col-lg-12 org" style="padding: 0px;">
									<?php }else { ?>
										<div class="col-lg-12 org" style="display: none;padding: 0px;">
								<?php }?>


<div class="col-lg-6" style="padding: 0px;">

    <div class="form-group">

        <label for="drawing_desc">Remarks <span style="color:red">*</span></label> 

        <textarea class="form-control" name="remarks" id="remarks"><?php if(isset($_GET['id'])){echo $rowupd->message;} ?></textarea>

    </div>

</div>
				<div class="col-lg-5"> 
					<div id="errch_message" style="display:none;float:right;padding-top:30px;">
	               <strong style="color:red;font-size: 12px;" id="ch_message"></strong>
	            </div>
	         </div>
	         <div class="col-lg-1" style="padding-top: 30px;"> 
					<input type="submit" name="<?php if(isset($_GET['id'])){echo "updrwsbmt";} else{echo "charitymt";}?>" id="<?php if(isset($_GET['id'])) { echo "updrwsbmt"; } else { echo "drwsbmt" ;} ?>" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;"> 
				</div>
        </div>
				</fieldset>

				

			</form>



			<p style="padding-top:20px;">&nbsp;</p>

							<!-- //Body Ends Here -->

		</div>

	<!-- /.row -->

</div>
<script>
function org(){

    $(".org").css("display","block")
    var charity_id = $('#charity_name').val();

$.ajax({

  url:"ch_add_ajax.php",

  data:{charity_id : charity_id },

  type:'POST',

  success:function(response) {
      var resp = $.trim(response);                
          let data = JSON.parse(resp);  
      $("#location").html(data['bilattn'] +','+ data['bilcntry']);
      $("#address").html(data['biladd']);
      $("#contact").html(data['bilphone']);

  }

});

}
function charity_type_change(){

var charity_type = $('#charity_type').val();
if(charity_type == '1'){
$(".charity_type").css("display","block")
}else if(charity_type == '2'){
    $(".charity_type").css("display","none")
	$(".charity_subtype").css("display","none")
	document.getElementById('charity_subtype').value = ''
	document.getElementById('from_date').value = ''
	document.getElementById('to_date').value = ''
	document.getElementById('mode').value = ''
	document.getElementById('amount').value = ''
}else{
	document.getElementById('charity_subtype').value = ''
	document.getElementById('from_date').value = ''
	document.getElementById('to_date').value = ''
	document.getElementById('mode').value = ''
	document.getElementById('amount').value = ''
    $(".charity_type").css("display","none") 
	$(".charity_subtype").css("display","none")
}

}
function charity_subtype_change(){

var charity_subtype = $('#charity_subtype').val();
if(charity_subtype == 1){
	document.getElementById('to_date').value = ''
$(".charity_subtype").css("display","block")
$(".infinity").css("display","none")
}else if(charity_subtype == 2){
    $(".charity_subtype").css("display","block")
	$(".infinity").css("display","block")
}else{
    $(".charity_subtype").css("display","none") 
	document.getElementById('to_date').value = ''
}

}
function date_create(){

$("#to_date").removeAttr("readonly", false);	

var from_date = $('#from_date').val();

var to_date = document.getElementById('to_date');

to_date.setAttribute("min", from_date);

}

</script>

				<!-- /#page-wrapper -->

				<?php require_once('../../footer.php'); ?> </div>

				<!-- /#wrapper -->

				<!-- Metis Menu Plugin JavaScript -->

				<script src="../../js/metisMenu.min.js"></script>

				<!-- Custom Theme JavaScript -->

				<script src="../../js/startmin.js"></script>

				<!-- Check both the address same as billing_details -->

				

			</body>



			</html>
			<!-- 
            ::Page Nomenclature::

            # Module Name: Charity
            # Page Name: ch_add.php
            # About Page: For Charity add page.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2023-02-01 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): ch_list.php
            # Database Tables: fin_charity_details,
        -->