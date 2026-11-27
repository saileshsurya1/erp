<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
	if(isset($_POST['upcrdtsbmt'])) // Add query
	{

		if($_GET['type'] == 'Vendor'){
			
			$upd_id = $_GET['id'];
			$credit_limit_type = $_GET['type'];
			$created_on = date('Y-m-d H:i:s');
			$random = $_POST['unq_id'];
			$vndr_id = $_POST['vndr_id'];
			$jo_no = $_POST['jo_no'];
			$job_value = $_POST['job_value'];
			$vendor_credit_prcnt = $_POST['vendor_credit_prcnt'];
			$vendor_amount = $_POST['vendor_amount'];

			$qryvndr = mysqli_query($con,"UPDATE `prj_credit_lmt_vndr` SET `credit_type`='$credit_limit_type', `unique_id` = '$random', `vndr_id` = '$vndr_id', `jo_no` = '$jo_no', `job_value` = '$job_value', `vendor_credit_prcnt` = '$vendor_credit_prcnt', `vendor_amount` = '$vendor_amount', `created_on` =  '$created_on' , `status` = '1', `is_approve` = '0' WHERE id = $upd_id");

			if($qryvndr){
				$msg = "Vendor Credit Limit Updated Successfully.";
			}
		}

		if($_GET['type'] == 'Supplier'){
			
			$upd_id = $_GET['id'];
			$credit_limit_type = $_GET['type'];
			$created_on = date('Y-m-d H:i:s');
			$random = $_POST['unq_id'];
			$suplr_id = $_POST['suplr_id'];
			$po_no = $_POST['po_no'];
			$po_value = $_POST['po_value'];
			$suplr_credit_prcnt = $_POST['suplr_credit_prcnt'];
			$suplr_amount = $_POST['suplr_amount'];

			$qrysuplr = mysqli_query($con,"UPDATE `prj_credit_lmt_suplr` SET `credit_type`='$credit_limit_type', `unique_id` = '$random', `suplr_id` = '$suplr_id', `po_no` = '$po_no', `po_value` = '$po_value', `suplr_credit_prcnt` = '$suplr_credit_prcnt', `suplr_amount` = '$suplr_amount', `created_on` =  '$created_on' , `status` = '1', `is_approve` = '0' WHERE id = $upd_id");

			if($qrysuplr){
				$msg = "Supplier Credit Limit Updated Successfully.";
			}
		}

		if($_GET['type'] == 'Employee'){
			
			$upd_id = $_GET['id'];
			$credit_limit_type = $_GET['type'];
			$created_on = date('Y-m-d H:i:s');
			$random = $_POST['unq_id'];
			$emplr_id = $_POST['emplr_id'];
			$location = $_POST['location'];
			$cst_cntr = $_POST['cst_cntr'];
			$emplr_amount = $_POST['emplr_amount'];

			$qryemplr = mysqli_query($con,"UPDATE `prj_credit_lmt_empl` SET `credit_type`='$credit_limit_type', `unique_id` = '$random', `emplr_id` = '$emplr_id', `location` = '$location', `cst_cntr` = '$cst_cntr', `emplr_amount` = '$emplr_amount', `created_on` =  '$created_on' , `status` = '1', `is_approve` = '0' WHERE id = $upd_id");

			if($qryemplr){
				$msg = "Employee Credit Limit Updated Successfully.";
			}
		}

		if($_GET['type'] == 'Others'){
			
			$upd_id = $_GET['id'];
			$credit_limit_type = $_GET['type'];
			$created_on = date('Y-m-d H:i:s');
			$random = $_POST['unq_id'];
			$othr_name = $_POST['othr_name'];
			$othr_location = $_POST['othr_location'];
			$othr_amount = $_POST['othr_amount'];

			$qryothr = mysqli_query($con,"UPDATE `prj_credit_lmt_othr` SET `credit_type`='$credit_limit_type', `unique_id` = '$random', `othr_name` = '$othr_name', `othr_location` = '$othr_location', `othr_amount` = '$othr_amount', `created_on` =  '$created_on' , `status` = '1', `is_approve` = '0' WHERE id = $upd_id");

			if($qryothr){
				$msg = "Other Credit Limit Updated Successfully.";
			}
		}
	}	
?>


<?php
	if(isset($_GET['id'])) // Fetch query w.r.t `id` 
	{
		$id = $_GET['id'];
		$fetchupd = mysqli_query($con,"SELECT x.*,x.id as orid, y.* FROM `prj_order` x, `prj_order_details` y WHERE x.`id`=$id AND x.unique_id = y.unique_id");
		$rowupd = mysqli_fetch_array($fetchupd);
	}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['id'])) { echo "Update Credit Limit Request :"; } else { echo "Credit Limit Request :" ;} ?> : Suryam Group</title>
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
		<link rel="shortcut icon" href="images/favicon.png" />
		<style>
			label{
				text-align: center;
			}
			.glyphicon{
				line-height: 0 !important;
			}
		</style>
<!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<!-- DATETIMEPICKER CDNs -->

<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>

<script>
	$(function () {
    	$('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
    });
</script>

<script>
  $(document).ready(function () {
      $('#vndr_id').selectize({
          sortField: 'text'
      });
      $('#suplr_id').selectize({
          sortField: 'text'
      });
      $('#emplr_id').selectize({
          sortField: 'text'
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
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Credit Limit Request :" ;} ?></h4>

						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the credit limit request form.</span>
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
					<button onClick='javascript:location.href="vw_credit_limit_req.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>

			<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>Credit Limit Request:</b></h5></legend>
					<?php if(!isset($_GET['id'])){ ?>
						<div class="col-lg-12">
		                    <input type="radio" name="credit_limit_type" id="credit_limit_type" value="Vendor"> Vendor &nbsp; &nbsp;
	                    	<input type="radio" name="credit_limit_type" id="credit_limit_type" value="Supplier"> Supplier &nbsp; &nbsp;
	                    	<input type="radio" name="credit_limit_type" id="credit_limit_type" value="Employee"> Employee &nbsp;&nbsp;
	                    	<input type="radio" name="credit_limit_type" id="credit_limit_type" value="Others"> Others
						</div>
					<?php } ?>
				</fieldset>

				<?php
					
					$edit_id = $_GET['id'];
					$qryedit = mysqli_query($con,"SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.id = $edit_id AND x.vndr_id = y.id AND x.status ='1' ");
					$ftchqry = mysqli_fetch_object($qryedit); 
				?>

				<fieldset id="vndr" style="margin-top: 20px;">
					<legend><h6><b>Vendor Credit Limit</b></h6></legend>
					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group">
								<label for="name">Vendor Name</label>
								<?php
			                        $ven = "SELECT * FROM `prj_vendor` WHERE `status`= '1'";
			                        $ftchmat = mysqli_query($con,$ven); 
			                    ?>
			                    <select name="vndr_id" id="vndr_id" class="form-control">
			                    	<?php
			                    		if(isset($_GET['id'])){
			                    			echo "<option value='" . $ftchqry->vndr_id ."'>" . $ftchqry->vendor_name."</option>";
			                    		} 
			                    	?>
			                        <option value="">Select Vendor</option>
			                        <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
			                        <?php echo "<option value='" . $rowm->id ."'>" . $rowm->vendor_name."</option>";
			                        } ?>
			                    </select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="jo_no">Job Order No</label>
								<input type="text" name="jo_no" id="jo_no" class="form-control" placeholder="Enter JO No" autocomplete="off" value="<?php echo $ftchqry->jo_no; ?>">
								<input type="hidden" name="unq_id" id="unq_id" value="<?php echo $ftchqry->unique_id; ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="job_value">Job Value</label>
								<input type="text" name="job_value" id="job_value" placeholder="Enter Job value" class="form-control" autocomplete="off" value="<?php echo $ftchqry->job_value; ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="credit">Credit %</label>
								<input type="text" name="vendor_credit_prcnt" id="vendor_credit_prcnt" placeholder="Enter Credit %" class="form-control" autocomplete="off" value="<?php echo $ftchqry->vendor_credit_prcnt; ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="amount">Amount</label>
								<input type="text" name="vendor_amount" id="vendor_amount" placeholder="Enter Amount" class="form-control" autocomplete="off" value="<?php echo $ftchqry->vendor_amount; ?>">
							</div>
						</div>
					</div>
				</fieldset>
			

			<?php
				
				$newid = $_GET['id'];
				$qrysupl = mysqli_query($con,"SELECT x.*,y.supplier_name FROM `prj_credit_lmt_suplr` x , `prj_supplier` y WHERE x.id = $newid AND x.suplr_id = y.id AND x.status ='1' ");
				$ftchsupl = mysqli_fetch_object($qrysupl); 
			?>
				<fieldset id="suplr" style="margin-top: 20px;">
					<legend><h6><b>Supplier Credit Limit</b></h6></legend>
					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group">
								<label for="name">Supplier Name</label>
								<?php
			                        $ven = "SELECT * FROM `prj_supplier` WHERE `status`= '1'";
			                        $ftchmat = mysqli_query($con,$ven);
			                    ?>
			                    <select name="suplr_id" id="suplr_id" class="form-control">
			                    	<?php echo "<option value='" . $ftchsupl->suplr_id ."'>" . $ftchsupl->supplier_name."</option>";
			                        ?>
			                        <option value="">Select Supplier</option>
			                        <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
			                        <?php echo "<option value='" . $rowm->id ."'>" . $rowm->supplier_name."</option>";
			                        } ?>
			                    </select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="po_no">PO No</label>
								<input type="text" name="po_no" id="po_no" class="form-control" placeholder="Enter PO No" autocomplete="off" value="<?php echo $ftchsupl->po_no; ?>">
								<input type="hidden" name="unq_id" id="unq_id" value="<?php echo $ftchsupl->unique_id; ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="po_value">PO Value</label>
								<input type="text" name="po_value" id="po_value" class="form-control" placeholder="Enter PO Value" autocomplete="off" value="<?php echo $ftchsupl->po_value; ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="credit">Credit %</label>
								<input type="text" name="suplr_credit_prcnt" id="suplr_credit_prcnt" placeholder="Enter Credit %" class="form-control" autocomplete="off" value="<?php echo $ftchsupl->suplr_credit_prcnt; ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="amount">Amount</label>
								<input type="text" name="suplr_amount" id="suplr_amount" placeholder="Enter Amount" class="form-control" autocomplete="off" value="<?php echo $ftchsupl->suplr_amount; ?>">
							</div>
						</div>
					</div>
				</fieldset>
			
				<?php
					$empl_id = $_GET['id'];
					$qryempl = mysqli_query($con,"SELECT x.*,y.fullname FROM `prj_credit_lmt_empl` x , `mstr_emp` y WHERE x.id = $empl_id AND x.emplr_id = y.id AND x.status ='1' ");
					$ftchempl = mysqli_fetch_object($qryempl); 
				?>

				<fieldset id="empl" style="margin-top: 20px;">
					<legend><h6><b>Employee Credit Limit</b></h6></legend>
					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group">
								<label for="name">Employee Name</label>
								<?php
			                        $ven = "SELECT * FROM `mstr_emp` WHERE `status`= '1'";
			                        $ftchmat = mysqli_query($con,$ven);
			                    ?>
			                    <select name="emplr_id" id="emplr_id" class="form-control">
			                    	<?php echo "<option value='" . $ftchempl->emplr_id ."'>" . $ftchempl->fullname."</option>";
			                        ?>
			                        <option value="">Select Employee</option>
			                        <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
			                        <?php echo "<option value='" . $rowm->id ."'>" . $rowm->fullname."</option>";
			                        } ?>
			                    </select>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="location">Location</label>
								<input type="text" name="location" id="location" class="form-control" placeholder="Enter Location" autocomplete="off" value="<?php echo $ftchempl->location; ?>">
								<input type="hidden" name="unq_id" id="unq_id" value="<?php echo $ftchempl->unique_id; ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="cst_cntr">Cost Centre</label>
								<input type="text" name="cst_cntr" id="cst_cntr" class="form-control" placeholder="Enter Cost Centre" autocomplete="off" value="<?php echo $ftchempl->cst_cntr; ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="amount">Amount</label>
								<input type="text" name="emplr_amount" id="emplr_amount" placeholder="Enter Amount" class="form-control" autocomplete="off" value="<?php echo $ftchempl->emplr_amount; ?>">
							</div>
						</div>
					</div>
				</fieldset>

				<?php
					$othr_id = $_GET['id'];
					$qryothr = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_othr` WHERE id = $othr_id AND status ='1' ");
					$ftchothr = mysqli_fetch_object($qryothr); 
				?>

				<fieldset id="othr" style="margin-top: 20px;">
					<legend><h6><b>Others</b></h6></legend>
					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group">
								<label for="name">Name</label>
								<input type="text" name="othr_name" id="othr_name" class="form-control" placeholder="Enter Name" autocomplete="off" value="<?php echo $ftchothr->othr_name; ?>">
								<input type="hidden" name="unq_id" id="unq_id" value="<?php echo $ftchothr->unique_id; ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="location">Location</label>
								<input type="text" name="othr_location" id="othr_location" class="form-control" placeholder="Enter Location" autocomplete="off" value="<?php echo $ftchothr->othr_location; ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="amount">Amount</label>
								<input type="text" name="othr_amount" id="othr_amount" placeholder="Enter Amount" class="form-control" autocomplete="off" value="<?php echo $ftchothr->othr_amount; ?>">
							</div>
						</div>
					</div>
				</fieldset>

				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "upcrdtsbmt";} else{echo "crdtsbmt";}?>" id="crdtsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
				</div>            
			</form>

			<script>
				$(document).ready(function(){
					$("#vndr").hide();
					$("#suplr").hide();
					$("#empl").hide();
					$("#othr").hide();
					
					var typecrdt = '<?php echo $_GET['type']; ?>';
					//$("[id='credit_limit_type']").click(function(){
						if(typecrdt == "Vendor"){
							$("#vndr").show();
							$("#suplr").hide();
							$("#empl").hide();
							$("#othr").hide();
						}
						else if(typecrdt == "Supplier"){
							$("#suplr").show();
							$("#vndr").hide();
							$("#empl").hide();
							$("#othr").hide();
						}
						else if(typecrdt == "Employee"){
							$("#empl").show();
							$("#vndr").hide();
							$("#suplr").hide();
							$("#othr").hide();
						}
						else if(typecrdt == "Others"){
							$("#othr").show();
							$("#vndr").hide();
							$("#suplr").hide();
							$("#empl").hide();
						}
					//});
				});
			</script>

				<p style="padding-top:20px;">&nbsp;</p>

				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>

            <!-- /#page-wrapper -->

        <?php require_once('../../footer.php'); ?>

        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

<script>
 $(function() 
 { 
      $( "#datepicker" ).datepicker({
      changeMonth:true,
      changeYear:true,
      yearRange:"-100:+0",
      dateFormat:"dd MM yy"
     });
 });
</script>
    </body>
</html>

