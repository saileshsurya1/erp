<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['update'])) // Add query
{
$id = $_GET['id'];
$pono = mysqli_real_escape_string($con,$_POST['pono']);
$loa_date = $_POST['loa_date'];
$award_value = mysqli_real_escape_string($con,$_POST['award_value']);
$received_date = $_POST['received_date'];
$duration = $_POST['duration'];
$close_date = $_POST['close_date'];
$client_name = mysqli_real_escape_string($con,$_POST['client_name']);
$project_name = $_POST['project_name'];
$client_mail = $_POST['client_mail'];
$client_contact = $_POST['client_contact'];
$client_gst = mysqli_real_escape_string($con,$_POST['client_gst']);
$client_pan = mysqli_real_escape_string($con,$_POST['client_pan']);
$client_address = mysqli_real_escape_string($con,$_POST['client_address']);
$billing_details = mysqli_real_escape_string($con,$_POST['billing_details']);
$order_no = $_POST['order_no'];
$order_name = $_POST['order_name'];
$dist = $_POST['dist'];
$block = $_POST['block'];
$qty = $_POST['qty'];
$unit_cost = $_POST['unit_cost'];
$created_on = date('Y-m-d H:i:s');

	$query = "UPDATE `prj_order` SET `pono`='$pono', `loa_date`='$loa_date',`award_value`='$award_value', `received_date`='$received_date', `duration`='$duration', `close_date`='$close_date', `client_name`='$client_name', `project_name`='$project_name', `client_mail`='$client_mail', `client_contact`='$client_contact',`client_gst`='$client_gst',`client_pan`='$client_pan',`client_address`='$client_address',`billing_details`='$billing_details', `created_on`='$created_on' WHERE `id`=".$id;

	$sql = mysqli_query($con , $query);

	if ($sql) {
		$msg="Order Details Updated Successfully.";
	}

}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Update Details : Suryam Group</title>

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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->
		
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Order Receipt :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while updating the order.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					<button onClick='javascript:location.href="view_orders.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">
				<?php
					$id = $_GET['id'];
	            	$sqlupd = mysqli_query($con,"SELECT * FROM `prj_order` WHERE id = '$id'");
	            	$fetchupd = mysqli_fetch_object($sqlupd);
	            ?>
				<fieldset>
                    <legend><h5><b>Order Info:</b></h5></legend>
					<div class="col-lg-12">
	                    <div class="col-lg-4">
							<div class="form-group">
		                      <label for="pono">LOA / PO No</label>
							  <input type="text" class="form-control" name="pono" id="pono" value="<?php echo $fetchupd->pono ?>">
		                    </div>
						</div> 
						<div class="col-lg-4">	
							<div class="form-group"> 
								<label for="loa_date">LOA Date</label>
								<input type="date" class="form-control datepicker" name="loa_date" id="loa_date" value="<?php echo $fetchupd->loa_date ?>">
							</div>
						</div>
						<div class="col-lg-4">	
							<div class="form-group"> 
								<label for="award_value">Award Value</label>
								<input type="text" class="form-control" name="award_value" id="award_value" value="<?php echo $fetchupd->award_value ?>" readonly>
							</div>
						</div>
						<div class="col-lg-4">	
							<div class="form-group">
		                      <label for="received_date">Order Received Date</label>
							  <input type="date" class="form-control datepicker" name="received_date" id="received_date" value="<?php echo $fetchupd->received_date ?>">
		                    </div>
						</div>
						<div class="col-lg-4">
							<div class="form-group">
		                      <label for="duration">Duration</label>
							  <select name="duration" id="duration" class="form-control">
							  	<?php echo '<option value="'. $fetchupd->duration . '">' . $fetchupd->duration .'</option>';?>
							  	<option value="">Select Duration</option>
							  	<option value="30">30 days</option>
							  	<option value="60">60 days</option>
							  	<option value="90">90 days</option>
							  	<option value="120">120 days</option>
							  	<option value="150">150 days</option>
							  </select>
		                    </div>
						</div>
						<div class="col-lg-4">	
							<div class="form-group">
		                      <label for="close_date">Closure Date</label>
							  <input type="date" class="form-control" name="close_date" id="close_date" readonly>
		                    </div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-6">
							<div class="form-group">
		                      <label for="client_name">Client Name</label>
							  <input type="text" class="form-control" name="client_name" id="client_name" value="<?php echo $fetchupd->client_name ?>">
		                    </div>
						</div>
						<div class="col-lg-6">
							<?php
								$sel = "SELECT * from prj_project WHERE status= '1'	";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
		                      <label for="project_name">Project Name</label>
							  	<select name="project_name" id="project_name" class="form-control">
							  		<?php echo '<option value="'. $fetchupd->project_name . '">' . $fetchupd->project_name .'</option>';?>
							  		<option value="">Select Project Name</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['pname'] ."'>" . $row['pname']."</option>";
									} ?>
								</select>
		                    </div>
						</div>
					</div>
				
					<div class="input_fields_wrap">
						<div class="col-lg-12">
					  		<div class="col-lg-6">
	                    		<div class="form-group">
	                      			<label for="client_mail">Client Mail id</label>
	                      			<input type="email" class="form-control" name="client_mail" id="client_mail" value="<?php echo $fetchupd->client_mail ?>">
								</div>
					  		</div>
					  		<div class="col-lg-6">
								<div class="form-group">
	                      			<label for="client_contact">Client Phone No</label>
						  			<input type="number" class="form-control" name="client_contact" id="client_contact" value="<?php echo $fetchupd->client_contact ?>">
								</div>
					  		</div>
						</div>
					</div>
					<div class="col-lg-12">
					  	<div class="col-lg-4">
							<div class="form-group">
	                      		<label for="client_gst">Client GSTIN No</label>
	                      		<input type="text" name="client_gst" id="client_gst" class="form-control" value="<?php echo $fetchupd->client_gst ?>">
	                    	</div>
	                  	</div>
	                  	<div class="col-lg-4">
							<div class="form-group">
	                      		<label for="client_pan">Client PAN No</label>
	                      		<input type="text" name="client_pan" id="client_pan" class="form-control" value="<?php echo $fetchupd->client_pan ?>">
	                    	</div>
	                  	</div>
	                  	<div class="col-lg-4">
							<div class="form-group">
	                      		<label for="client_address">Client Address</label>
	                      		<textarea name="client_address" id="client_address" class="form-control" rows="3" style="resize: none;"><?php echo $fetchupd->client_address ?></textarea>
	                    	</div>
					  	</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-6">
							<div class="form-group">
								<label for="billing_details">Billing Details</label>
								<textarea name="billing_details" id="billing_details" class="form-control" rows="5" style="resize: none;"><?php echo $fetchupd->billing_details ?></textarea>
							</div>
						</div>
						<!-- <div class="col-lg-6">
							<div class="form-group">
								<label for="shipping_details">Shipping Details</label>&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="checkadd" id="checkadd">&nbsp;Same as Billing Details
								<textarea name="shipping_details" id="shipping_details" class="form-control" rows="5" style="resize: none;"></textarea>
							</div>
						</div> -->
					</div>
					
					<legend><h5><b>Order Details:</b></h5></legend>
					<?php
						// $id = $_GET['id'];
		            	$sqlorder = mysqli_query($con,"SELECT x.*,y.unique_id FROM `prj_order_details` x, `prj_order` y WHERE x.unique_id = y.unique_id ");
		            	$fetchorder = mysqli_fetch_object($sqlorder);
		            ?>
					<div class="col-lg-12 fieldGroup">
						<div class="col-lg-2">
							<div class="form-group">
								<label for="order_no">Order No</label>
								<input type="text" class="form-control" name="order_no[]" id="order_no" value="<?php echo $fetchorder->order_no ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<?php
								$sel = "SELECT * from prj_order_name";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
								<label for="order_name">Order Name</label>
								<select name="order_name[]" id="order_name" class="form-control">
									<?php echo '<option value="'. $fetchorder->order_name . '">' . $fetchorder->order_name .'</option>';?>
									<option value="">Select Order Name</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['oname'] ."'>" . $row['oname']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<?php
								$sels = "SELECT * from prj_district";
								$ress = mysqli_query($con,$sels); 
							?>
							<div class="form-group">
								<label for="dist">District</label>
								<select name="dist[]" id="dist" class="form-control">
									<?php echo '<option value="'. $fetchorder->dist . '">' . $fetchorder->dist .'</option>';?>
									<option value="">Select District</option>
									<?php while ($rows = mysqli_fetch_array($ress)) { ?>
										<?php echo "<option value='" . $rows['distname'] ."'>" . $rows['distname']."</option>";
										} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<?php
								$seld = "SELECT * from prj_block";
								$resd = mysqli_query($con,$seld); 
							?>
							<div class="form-group">
								<label for="block">Block</label>
								<select name="block[]" id="block" class="form-control">
									<?php echo '<option value="'. $fetchorder->block . '">' . $fetchorder->block .'</option>';?>
									<option value="">Select Block</option>
									<?php while ($rowd = mysqli_fetch_array($resd)) { ?>
										<?php echo "<option value='" . $rowd['blockname'] ."'>" . $rowd['blockname']."</option>";
										} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="qty">Qty</label>
								<input type="text" class="form-control" name="qty[]" id="qty" value="<?php echo $fetchorder->qty ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="unit_cost">Unit Cost</label>
								<input type="text" class="form-control" name="unit_cost[]" id="unit_cost" value="<?php echo $fetchorder->unit_cost ?>">
							</div>
						</div>
						<!-- <div class="col-lg-1">
							<div class="form-group" id="add"><br>
								<a href="javascript:void(0)" class="btn btn-primary add">Add</a>
							</div>
						</div> -->
					</div>
				</fieldset>

				<div class="col-lg-12">
				   <input type="submit" name="update" id="update"
				   value="UPDATE" class="btn btn-success mr-2" style="float:right;">
				</div>                              
			</form>
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

        <!-- Check both the address same as billing_details -->
        <script>
			function setShippingDetails(){
			  if ($("#checkadd").is(":checked")) {
			    $('#shipping_details').val($('#billing_details').val());
			    $('#shipping_details').attr('disabled', 'disabled');
			  } else {
			    $('#shipping_details').removeAttr('disabled');
			  }
			}

			$('#checkadd').click(function(){
			  setShippingDetails();
			})
			
		</script>

		<!-- <script>
           	$(document).ready(function(){
			    //group add limit
			    var maxGroup = 10;
			    
			    //add more fields group
			    $(".add").click(function(){
			        if($('body').find('.fieldGroup').length < maxGroup){
			            var fieldHTML = '<div class="col-lg-12 fieldGroup">'+$(".fieldGroupCopy").html()+'</div>';
			            $('body').find('.fieldGroup:last').after(fieldHTML);
			        }else{
			            alert('Maximum '+maxGroup+' groups are allowed.');
			        }
			    });
			    
			    //remove fields group
			    $("body").on("click",".remove",function(){ 
			        $(this).parents(".fieldGroup").remove();
			    });
			});
		</script> -->

		<script>
			document.querySelector("#duration").addEventListener("click", function() {
		  var invoiceDate = document.querySelector("#received_date").value;
		  var days = Number(document.querySelector("#duration").value);
		  var dueDateElement = document.querySelector("#close_date");

		  if (!isNaN(days) && invoiceDate.length) {
		    invoiceDate = invoiceDate.split("-");
		    invoiceDate = new Date(invoiceDate[0], invoiceDate[1] - 1, invoiceDate[2]);
		    invoiceDate.setDate(invoiceDate.getDate() + days);
		    dueDateElement.valueAsDate = null;
		    dueDateElement.valueAsDate = invoiceDate;
		    //console.log(invoiceDate, dueDateElement.value);
		  }
		});
		</script>

		<script>
        	$(document).ready(function(){
        		$('#unit_cost').each(function(){
        			$(this).keyup(function() {
						var qty = $('#qty').val();
						var rate = $(this).val();
							$('#award_value').val(qty * rate);
					});
        		});
        	});
        </script>

<!-- <script>
	$(document).ready(function(){
  $("#addDays").click(function(event){
    event.preventDefault();
  });
});
</script>  -->

    </body>
</html>
