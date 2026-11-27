<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['reqsbmt'])) // Add query
{
	$reqno = $_POST['reqno'];
	$placed_by = $_SESSION['ERP_SESS_ID'];
	$req_date = $_POST['req_date'];
	$project_name = $_POST['project_name'];
	$sp_id = $_POST['sp_id'];
	$billing_address_name = $_POST['billing_address_name'];
	$billing_address = $_POST['billing_address'];
	$shipping_address_name = $_POST['shipping_address_name'];
	$shipping_address = $_POST['shipping_address'];
	$req_address = mysqli_real_escape_string($con,$_POST['req_address']);
	$sub_work = $_POST['sub_work'];
	$sub_work_qty = $_POST['sub_work_qty'];
	$req_person = $_POST['req_person'];
	$req_phone = $_POST['req_phone'];
	$created_on = date('Y-m-d H:i:s');
	$random = rand(1000,10000);

	$query = "INSERT INTO `prj_requisition` (`reqno`, `placed_by`, `req_date`,`project_name`, `sp_id`, `sub_work`, `sub_work_qty`, `billing_address_name`, `billing_address`, `shipping_address_name`, `shipping_address`, `req_address`, `req_person`, `req_phone`, `unique_id`, `created_on`, `status`) VALUES ('$reqno', '$placed_by', '$req_date','$project_name', '$sp_id', '$sub_work', '$sub_work_qty', '$billing_address_name', '$billing_address', '$shipping_address_name', '$shipping_address', '$req_address', '$req_person', '$req_phone', '$random' ,'$created_on', '1')";

	$sql = mysqli_query($con , $query);

	if ($sql) {
		
		$materials = count($_POST['material_name']);
		for ($i=0; $i < $materials ; $i++) { 

	        $material_name = $_POST['material_name'][$i];
	        $uom = $_POST['uom'][$i];
	        $supplier_name = $_POST['supplier_name'][$i];
	        $rate = $_POST['rate'][$i];
	        $project_qty = $_POST['project_qty'][$i];
	        $specs = $_POST['specs'][$i];
	        $req_qty = $_POST['req_qty'][$i];
	        $reqd_qty = $_POST['reqd_qty'][$i];
	        $inventory_name = $_POST['inventory_name'][$i];
	        $material_qty = $_POST['material_qty'][$i];
	        $final_qty = $_POST['final_qty'][$i];

	    	$new_query = "INSERT INTO `prj_requisition_bom` (`reqno`, `material_name`, `uom`, `supplier_name`, `rate`, `project_qty`, `specs`, `req_qty`, `reqd_qty`, `inventory_name`, `material_qty`, `final_qty`, `unique_id`, `status`, `created_on`) VALUES ('$reqno' , '$material_name', '$uom', '$supplier_name', '$rate', '$project_qty', '$specs', '$req_qty', '$reqd_qty', '$inventory_name', '$material_qty', '$final_qty', '$random', '1', '$created_on')";

	   	 	$new_sql = mysqli_query($con, $new_query);

	   	 	$nn = "SELECT y.id as `mid` FROM `prj_material_info` x, `prj_material` y, `prj_supplier` z, `prj_manpower_tow` a WHERE x.material_name = y.id AND x.supplier = z.id AND x.sub_work = a.id AND x.status='1'";
			$nsq = mysqli_query($con,$nn);
			$nl = mysqli_fetch_object($nsq);

			$new = "SELECT * FROM `prj_material_inventory` WHERE `material_name` = $material_name AND `inventory_name` = $inventory_name ";

			$newq = mysqli_query($con,$new);

			$newf = mysqli_fetch_object($newq);

			$count_row = mysqli_num_rows($newq);
			//echo $qty;

			if($count_row >0){
				$qty = $newf->quantity;
				$remain = $qty-$material_qty;
				$upd = "UPDATE `prj_material_inventory` SET `quantity` = $remain WHERE `material_name` = $material_name AND `inventory_name` = $inventory_name ";
				$que = mysqli_query($con,$upd);
			}
		}
	}

	$req_approve = mysqli_query($con, "INSERT INTO `prj_req_approval` (`unique_id`, `reqno`, `approve`, `created_on`, `status`) VALUES ('$random', '$reqno', '0', '$created_on', '1') ");

	if($sql) {
		$msg="Requisition Added Successfully.";
		//header( "refresh:3;url=view_orders.php" );
	}	
}
?>

<?php
if(isset($_POST['upreqsbmt'])) // Add query
{

	$delete1 = mysqli_query($con, "DELETE FROM `prj_requisition` WHERE `unique_id` = '$_GET[unique_id]'");
	$delete2 = mysqli_query($con, "DELETE FROM `prj_requisition_bom` WHERE `unique_id` = '$_GET[unique_id]'");
	$delete3 = mysqli_query($con, "DELETE FROM `prj_req_approval` WHERE `unique_id` = '$_GET[unique_id]'");

	$reqno = $_POST['reqno'];
	$placed_by = $_SESSION['ERP_SESS_ID'];
	$req_date = $_POST['req_date'];
	$project_name = $_POST['project_name'];
	$req_address = mysqli_real_escape_string($con,$_POST['req_address']);
	$sub_work = $_POST['sub_work'];
	$sub_work_qty = $_POST['sub_work_qty'];
	$req_person = $_POST['req_person'];
	$req_phone = $_POST['req_phone'];
	$created_on = date('Y-m-d H:i:s');
	$random = $_POST['uni'];;

	$query = "INSERT INTO `prj_requisition` (`reqno`, `placed_by`, `req_date`,`project_name`, `sub_work`, `sub_work_qty`, `req_address`, `req_person`, `req_phone`, `unique_id`, `created_on`, `status`) VALUES ('$reqno', '$placed_by', '$req_date','$project_name', '$sub_work', '$sub_work_qty', '$req_address', '$req_person', '$req_phone', '$random' ,'$created_on', '1')";

	$sql = mysqli_query($con , $query);

	if ($sql) {
		
		$materials = count($_POST['material_name']);
		for ($i=0; $i < $materials ; $i++) { 

	        $material_name = $_POST['material_name'][$i];
	        $uom = $_POST['uom'][$i];
	        $supplier_name = $_POST['supplier_name'][$i];
	        $rate = $_POST['rate'][$i];
	        $project_qty = $_POST['project_qty'][$i];
	        $specs = $_POST['specs'][$i];
	        $req_qty = $_POST['req_qty'][$i];
	        $reqd_qty = $_POST['reqd_qty'][$i];
	        $inventory_name = $_POST['inventory_name'][$i];
	        $material_qty = $_POST['material_qty'][$i];
	        $final_qty = $_POST['final_qty'][$i];

	    	$new_query = "INSERT INTO `prj_requisition_bom` (`reqno`, `material_name`, `uom`, `supplier_name`, `rate`, `project_qty`, `specs`, `req_qty`, `reqd_qty`, `inventory_name`, `material_qty`, `final_qty`, `unique_id`, `status`, `created_on`) VALUES ('$reqno' , '$material_name', '$uom', '$supplier_name', '$rate', '$project_qty', '$specs', '$req_qty', '$reqd_qty', '$inventory_name', '$material_qty', '$final_qty', '$random', '1', '$created_on')";

	   	 	$new_sql = mysqli_query($con, $new_query);
		}

		$nn = "SELECT x.*,y.*,z.*,a.*,y.id as `mid` FROM `prj_material_info` x, `prj_material` y, `prj_supplier` z, `prj_manpower_tow` a WHERE x.material_name = y.id AND x.supplier = z.id AND x.sub_work = a.id AND x.status='1'";
		$nsq = mysqli_query($con,$nn);
		$nl = mysqli_fetch_object($nsq);

		$new = "SELECT * FROM `prj_material_inventory` WHERE `material_name` =$nl->mid AND `inventory_name` = $inventory_name ";
		//echo "SELECT * FROM `prj_material_inventory` WHERE `material_name` =$nl->m_id AND `inventory_name` = $inventory_name ";
		$newq = mysqli_query($con,$new);
		$newf = mysqli_fetch_object($newq);

		$remain = ($newf->quantity) - ($material_qty);
		//echo $remain;

		$upd = "UPDATE `prj_material_inventory` SET `quantity` = $remain WHERE `material_name` = $nl->mid AND `inventory_name` = $inventory_name ";
		$que = mysqli_query($con,$upd);
	}
	$req_approve = mysqli_query($con, "INSERT INTO `prj_req_approval` (`unique_id`, `reqno`, `approve`, `created_on`, `status`) VALUES ('$random', '$reqno', '0', '$created_on', '1') ");

	if($sql) {
		$msg="Requisition Updated Successfully.";
		header( "refresh:3;url=view_orders.php" );
	}	
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Requisition "; } else { echo "Requisition Form :" ;} ?> : Suryam Group</title>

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

        <!-- <link href='jquery-ui.css' rel='stylesheet' type='text/css'>
        <script src='jquery-3.2.1.min.js' type='text/javascript'></script>
        <script src='jquery-ui.js' type='text/javascript'></script>
        <script src='script.js' type='text/javascript'></script> -->
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}

			th{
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
		<script>
			$(document).ready(function() { 
			  startclock ();
			})
		</script>

		<script>
		   $(function () {
		    $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
		  });
		</script>

		<script>
		    $(document).ready(function() {
		      $("#sub_work").change(function() { 
		        var sub_work_id = $(this).val();
		        var project_id = $("#project_name").val();
		        if(project_id && sub_work_id != "") {
		          $.ajax({
		           url:"getbom.php", 
		            data:{s_id:sub_work_id,p_id:project_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#addbom").html(resp);
		            }
		          });
		        } else {
		          $("#addbom").html("<p>NO RECORDS FOUND</p>");
		        }
		      });
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      $("#billing_address_name").change(function() { 
		        var billing_address_name = $(this).val();
		        //alert(billing_address_name);
		        if(billing_address_name != "") {
		          $.ajax({
		           url:"getaddress.php", 
		            data:{bill_id:billing_address_name},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#bill_add").html(resp);
		            }
		          });
		        } 
		      });
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      $("#shipping_address_name").change(function() { 
		        var shipping_address_name = $(this).val();
		        //alert(billing_address_name);
		        if(shipping_address_name != "") {
		          $.ajax({
		           url:"getaddress.php", 
		            data:{ship_id:shipping_address_name},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#ship_add").html(resp);
		            }
		          });
		        } 
		      });
		    });
		</script>

<script>
	// Form Validation
	$(document).ready(function(){
		
	$("#reqsbmt").click(function(){
		
	var req_date = $("#req_date").val();
	var sub_work = $("#sub_work").val();
	var sub_work_qty = $("#sub_work_qty").val();
	var req_qty = $("#req_qty").val();
	var reqd_qty = $("#reqd_qty").val();
	var inventory_name = $("#inventory_name").val();
	var material_qty = $("#material_qty").val();
	var final_qty = $("#final_qty").val();
	var req_address = $("#req_address").val();
	var req_person = $("#req_person").val();
	var req_phone = $("#req_phone").val();
	

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if( req_date ==''){
	$('#req_date').css("border","2px solid #ec1313");
	alert("Enter Requisition Date");
	$('#req_date').focus();
	return false;
	}
	else if( sub_work ==''){
	$('#req_date').css("border","1px solid #D3D3D3");

	$('#sub_work').css("border","2px solid #ec1313");
	alert("Select Sub Work");
	$('#sub_work').focus();
	return false;
	}
	else if( sub_work_qty ==''){
	$('#req_date,#sub_work').css("border","1px solid #D3D3D3");

	$('#sub_work_qty').css("border","2px solid #ec1313");
	alert("Enter Sub Work Quantity");
	$('#sub_work_qty').focus();
	return false;
	}
	else if( req_qty ==''){
	$('#req_date,#sub_work,#sub_work_qty').css("border","1px solid #D3D3D3");

	$('#req_qty').css("border","2px solid #ec1313");
	alert("Enter Requisition Quantity");
	$('#req_qty').focus();
	return false;
	}
	else if( reqd_qty ==''){
	$('#req_date,#sub_work,#sub_work_qty,#req_qty').css("border","1px solid #D3D3D3");

	$('#reqd_qty').css("border","2px solid #ec1313");
	alert("Enter Required Quantity");
	$('#reqd_qty').focus();
	return false;
	}
	else if( inventory_name ==''){
	$('#req_date,#sub_work,#sub_work_qty,#req_qty,#reqd_qty').css("border","1px solid #D3D3D3");

	$('#inventory_name').css("border","2px solid #ec1313");
	alert("Select Inventory Name");
	$('#inventory_name').focus();
	return false;
	}
	else if( material_qty ==''){
	$('#req_date,#sub_work,#sub_work_qty,#req_qty,#reqd_qty,#inventory_name').css("border","1px solid #D3D3D3");

	$('#material_qty').css("border","2px solid #ec1313");
	alert("Enter Material Quantity");
	$('#material_qty').focus();
	return false;
	}
	else if( final_qty ==''){
	$('#req_date,#sub_work,#sub_work_qty,#req_qty,#reqd_qty,#inventory_name,#material_qty').css("border","1px solid #D3D3D3");

	$('#final_qty').css("border","2px solid #ec1313");
	alert("Enter Final Order Quantity");
	$('#final_qty').focus();
	return false;
	}
	else if( req_address ==''){
	$('#req_date,#sub_work,#sub_work_qty,#req_qty,#reqd_qty,#inventory_name,#material_qty,#final_qty').css("border","1px solid #D3D3D3");

	$('#req_address').css("border","2px solid #ec1313");
	alert("Enter Delivery Address");
	$('#req_address').focus();
	return false;
	}
	else if( req_person ==''){
	$('#req_date,#sub_work,#sub_work_qty,#req_qty,#reqd_qty,#inventory_name,#material_qty,#final_qty,#req_address').css("border","1px solid #D3D3D3");

	$('#req_person').css("border","2px solid #ec1313");
	alert("Select Contact Person");
	$('#req_person').focus();
	return false;
	}
	else if( req_phone ==''){
	$('#req_date,#sub_work,#sub_work_qty,#req_qty,#reqd_qty,#inventory_name,#material_qty,#final_qty,#req_address,#req_person').css("border","1px solid #D3D3D3");

	$('#req_phone').css("border","2px solid #ec1313");
	alert("Enter Phone Number");
	$('#req_phone').focus();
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
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Requisition Details :"; } else { echo "Requisition Form :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the requisition form.</span>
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
					if(!isset($_GET['unique_id'])){ ?>
				<fieldset>
                    <legend><h5><b>Requisition Form:</b></h5></legend>
					<div class="col-lg-12">
						<div class="col-lg-4">
							<?php
								$pid = $_GET['id'];
								$ln = mysqli_query($con,"SELECT pono FROM `prj_order` WHERE id=$pid ");
								$ftch = mysqli_fetch_object($ln); 
							?>
							<div class="form-group">
								<label for="loa_no">LOA/PO No</label>
								<input type="text" name="loa_no" id="loa_no" class="form-control" value="<?php echo $ftch->pono; ?>" readonly>
							</div>
						</div>
	                    <div class="col-lg-2">
							<div class="form-group">
		                      <label for="reqno">Requisition No</label>
						<!--	  <input type="text" class="form-control" name="reqno" id="reqno" value="<?php //$rand = rand(10000,100000); echo "SURYAM/".$rand?>" readonly> -->
					<?php
					$last_id_qry = mysqli_query($con,"SELECT `reqno` FROM `prj_requisition` order by `id` DESC limit 1;");
					$count = mysqli_num_rows($last_id_qry);
					 
					 if($count >= 1) {
					$get_last_id = mysqli_fetch_object($last_id_qry);
					$req_auto_id = $get_last_id->reqno+1;
					 } else {
					$req_auto_id = 1;
					 }
					?>		                    
							<input type="text" class="form-control" name="reqno" id="reqno" value="<?php echo $req_auto_id; ?>" readonly>
		                    
							</div>
						</div> 
						<div class="col-lg-3">	
							<div class="form-group"> 
								<label for="req_date">Requisition Date</label>
								<div class='input-group date' id='datetimepicker1'>
									<input type="text" class="form-control" name="req_date" id="req_date" required placeholder="Enter Requisition Date">
									<span class="input-group-addon">
				                        <span class="glyphicon glyphicon-calendar"></span>
				                    </span>
			                   	</div>
							</div>
						</div>
						<div class="col-lg-3">
	                    	<?php
								$sel = "SELECT * from prj_project WHERE status= '1' ";
								$res = mysqli_query($con,$sel);

								$uni = $_GET['id'];	
								$new = "SELECT x.*, y.pname, y.id as pri FROM `prj_order` x, `prj_project` y WHERE x.id = '$uni' AND x.project_name = y.id AND x.status ='1' ";
								$ress = mysqli_query($con,$new);
								$rows = mysqli_fetch_assoc($ress) 

							?>

							<div class="form-group">
		                      <label for="project_name">Project Name</label>
							  	<select name="project_name" id="project_name" class="form-control" readonly>
							  		<?php echo "<option value='" . $rows['id'] ."'>" . $rows['pname']."</option>";
									?>
								</select>
		                    </div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-3">
	                    	<?php

								$uni = $_GET['id'];	
								$new = "SELECT y.spname,y.id as spid FROM `prj_order` x, `prj_order_details` z, `prj_subproject` y WHERE x.id = '$uni' AND x.unique_id = z.unique_id AND z.sp_name = y.id AND x.status ='1' ";
								$ress = mysqli_query($con,$new);
								$rows = mysqli_fetch_assoc($ress); 

							?>

							<div class="form-group">
		                      <label for="sp_id">Sub-Project Name</label>
							  	<select name="sp_id" id="sp_id" class="form-control" readonly>
							  		<?php echo "<option value='" . $rows['spid'] ."'>" . $rows['spname']."</option>";
									?>
								</select>
		                    </div>
						</div>
						<div class="col-lg-3">
								<?php
									
									$uni = $_GET['id'];	
									$new = "SELECT DISTINCT y.type_of_work,y.id as subid FROM  `prj_manpower_tow` y, `prj_order` z, `prj_project` a WHERE z.id = $uni AND z.project_name = y.project_id AND y.status ='1' ";
									$ress = mysqli_query($con,$new);

									
								?>

								<div class="form-group">
									<label for="sub_work">Sub Work</label>
									<select name="sub_work" id="sub_work" class="form-control">
							  		<option value="">Select Sub Work</option>
									<?php while ($row = mysqli_fetch_array($ress)) { ?>
										<?php echo "<option value='" . $row['subid'] ."'>" . $row['type_of_work']."</option>";
									} ?>
								</select>
								</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="sub_work_qty">Sub Work Qty</label>
								<input type="number" name="sub_work_qty" id="sub_work_qty" class="form-control">
							</div>
						</div>
					</div>

					<div class="addbom" id="addbom" style="margin-top: 160px;">
						
					</div>

					<div class="col-lg-12" style="margin-top: 40px;">
						<div class="col-lg-3">
							<?php
								$sel = "SELECT * from `pur_address` WHERE status= '1'	";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
	                      		<label for="billing_address_name">Billing Address Name</label>
	                      		<select name="billing_address_name" id="billing_address_name" class="form-control">
							  		<option value="">Select Address Name</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['id'] ."'>" . $row['address_name']."</option>";
									} ?>
								</select>
	                    	</div>
	                  	</div>
	                  	<div class="bill_add" id="bill_add">
	                  		<!-- bind billing address -->
	                  	</div>

	                  	<div class="col-lg-3">
							<?php
								$sel = "SELECT * from `pur_address` WHERE status= '1'	";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
	                      		<label for="shipping_address_name">Shipping Address Name</label>
	                      		<select name="shipping_address_name" id="shipping_address_name" class="form-control">
							  		<option value="">Select Address Name</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['id'] ."'>" . $row['address_name']."</option>";
									} ?>
								</select>
	                    	</div>
	                  	</div>
	                  	<div class="ship_add" id="ship_add">
	                  		<!-- bind shipping address -->
	                  	</div>
					</div>

					<div class="col-lg-12" style="margin-top: 40px;">
					  	<div class="col-lg-4">
							<div class="form-group">
	                      		<label for="req_address">Delivery Address</label>
	                      		<textarea name="req_address" id="req_address" class="form-control" style="resize: none;" placeholder="Enter Delivery Address"></textarea>
	                    	</div>
	                  	</div>
	                  	<div class="col-lg-4">
							<?php
								$sel = "SELECT * from mstr_emp WHERE status= '1'	";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
								<label for="req_person">Contact Person</label>
							  	<select name="req_person" id="req_person" class="form-control">
							  		<option value="">Select Contact Person</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['id'] ."'>" . $row['fullname']."</option>";
									} ?>
								</select>
							</div>
	                  	</div>
	                  	<div class="col-lg-4">
							<div class="form-group">
	                      		<label for="req_phone">Phone</label>
	                      		<input type="number" name="req_phone" id="req_phone" class="form-control">
	                    	</div>
					  	</div>
					</div>
				</fieldset>
			<?php } ?>

				<?php
					if(isset($_GET['unique_id'])){ 

						?>

							
							<fieldset>
                    <legend><h5><b>Requisition Form:</b></h5></legend>
					<div class="col-lg-12">
	                    <div class="col-lg-4">
							<div class="form-group">
		                      <label for="reqno">Requisition No</label>
						<!--	  <input type="text" class="form-control" name="reqno" id="reqno" value="<?php //$rand = rand(10000,100000); echo "SURYAM/".$rand?>" readonly> -->
					<?php 
							$unid = $_GET['unique_id'];
							$req = mysqli_query($con, "SELECT x.*, z.`pname`, y.`id` as prid, a.`type_of_work`, a.`id` as subid, b.`fullname`, b.`id` as peid FROM `prj_requisition` x, `prj_order` y, `prj_project` z, `prj_manpower_tow` a, `mstr_emp` b WHERE x.`unique_id` = $unid AND x.`project_name` = y.`id` AND y.`project_name` = z.`id` AND x.`sub_work` = a.`id` AND x.req_person = b.id AND x.`status` = '1' ");
							$fetc = mysqli_fetch_object($req);
						?>                     
							<input type="text" class="form-control" name="reqno" id="reqno" value="<?php echo $fetc->reqno; ?>" readonly>
		                    
							</div>
						</div>

						
						<div class="col-lg-4">	
							<div class="form-group"> 
								<label for="req_date">Requisition Date</label>
								<div class='input-group date' id='datetimepicker1'>
									<input type="text" class="form-control" name="req_date" id="req_date" required value="<?php echo $fetc->req_date ; ?>">
									<span class="input-group-addon">
				                        <span class="glyphicon glyphicon-calendar"></span>
				                    </span>
			                   	</div>
							</div>
						</div>
						<div class="col-lg-4">
							<div class="form-group">
		                      <label for="project_name">Project Name</label>
							  	<select name="project_name" id="project_name" class="form-control" readonly>
							  		<?php echo "<option value='" . $fetc->prid ."'>" . $fetc->pname."</option>";
									?>
								</select>
		                    </div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-4">
								<div class="form-group">
									<label for="sub_work">Sub Work</label>
									<select name="sub_work" id="sub_work" class="form-control">
							  			<?php echo "<option value='" . $fetc->subid ."'>" . $fetc->type_of_work."</option>";
										?>
									</select>
								</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="sub_work_qty">Sub Work Qty</label>
								<input type="number" name="sub_work_qty" id="sub_work_qty" class="form-control" value="<?php echo $fetc->sub_work_qty ; ?>">
							</div>
						</div>
					</div>

					<div class="addbom" id="addbom">
						
					</div>

<?php
	$uid = $_GET['unique_id'];
	if(isset($_GET['unique_id'])) { ?>

		<!-- <div class="col-lg-2" style="margin-top: 25px;">
			<div class="form-group" id="add">
				<button id="addrem" class="btn btn-xs btn-primary add">+</button>
			</div>
		</div> --> 

<?php   
	                          	
	$sql_fetchs = mysqli_query($con,"SELECT x.*, y.`inventory_name` as invname, y.`id` as invid, z.`material_name` as mname, z.id as mid FROM `prj_requisition_bom` x, `prj_inventory` y, `prj_material` z WHERE x.`unique_id` = $uid AND x.`inventory_name` = y.`id` AND x.`material_name` = z.`id`  AND x.`status`='1'");

	$fetpr = mysqli_query($con, "SELECT y.*,z.rate as nrate, z.specs as speci,z.* FROM `prj_requisition` x, `prj_requisition_bom` z, `prj_material_info` y WHERE x.`unique_id` = $uid AND x.`unique_id` = z.`unique_id` AND x.`sub_work` = y.`sub_work` AND x.`status` = '1'");
	$newf = mysqli_fetch_object($fetpr);

	    $i = 1;
	    $m = 1;
	                          		// $fetchs = mysqli_fetch_object($sql_fetchs);

	                          	while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
	                        ?>

	                        <div class="col-lg-12 appendnew" style="border: 2px dashed darkgrey;padding: 10px;margin-top: 20px;"><br>
	                        	<p><b><?php echo $i; ?></b></p>
	                        	
	                        	<div class="col-lg-2">
	                        		
	                        		<div class="form-group">
	                        			<label for="material_name">Material Name</label>
	                        			<select name="material_name[]" id="material_name" class="form-control" readonly>
	                        				<?php echo '<option value="'. $fetchs->mid . '">' . $fetchs->mname .'</option>'; ?>
	                        			</select>
	                        			<!-- <input type="text" name="material_name[]" id="material_name" class="form-control" value="<?php //echo $fetchs->mname; ?>" readonly required> -->

										<!-- <input type="text" name="m_id" id="m_id" value="<?php //echo $fetz->m_id; ?>"> -->
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="UOM">UOM</label>
	                        			<input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $fetchs->uom; ?>" readonly required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="supplier_name">Supplier Name</label>
	                        			<input type="text" name="supplier_name[]" id="supplier_name" class="form-control" value="<?php echo $fetchs->supplier_name; ?>" readonly required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="rate">Rate</label>
	                        			<input type="text" name="rate[]" id="rate" class="form-control" value="<?php echo $newf->nrate; ?>" readonly required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="project_qty">Project Quantity</label>
	                        			<input type="text" name="project_qty[]" id="project_qty" class="form-control" value="<?php echo $newf->project_qty; ?>" readonly required>
	                        		</div>
	                        	</div>
	                       
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="specs">Specs</label>
	                        			<input type="text" name="specs[]" id="specs" class="form-control" value="<?php echo $newf->speci; ?>" readonly required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="req_qty">Requisition Quantity</label>
	                        			<input type="text" name="req_qty[]" id="req_qty" class="form-control" required value="<?php echo $fetchs->req_qty; ?>">
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="reqd_qty">Required Quantity</label>
	                        			<input type="text" name="reqd_qty[]" id="reqd_qty" class="form-control" required value="<?php echo $fetchs->reqd_qty; ?>">
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		
	                        		<?php
										$sel = "SELECT * from prj_inventory WHERE status= '1'";
										$res = mysqli_query($con,$sel);
									?>
									<div class="form-group content1">
				                      <label for="inventory_name" id="user">Godown Name</label>
									  	<select name="inventory_name[]" id="inventory_name" class="form-control" required readonly>
									  		<?php echo "<option value='" . $fetchs->invid ."'>" . $fetchs->invname."</option>";?>
									  		<option value="">Select Godown Name</option>
											<?php while ($row = mysqli_fetch_array($res)) { ?>
												<?php echo "<option value='" . $row['id'] ."'>" . $row['inventory_name']."</option>";
											} ?>
										</select>
				                    </div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="material_qty">Material Quantity</label>
	                        			<input type="text" name="material_qty[]" id="material_qty" class="form-control" required value="<?php echo $fetchs->material_qty; ?>" readonly>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="final_qty">Final Order Quantity</label>
	                        			<input type="text" name="final_qty[]" id="final_qty" class="form-control" required value="<?php echo $fetchs->final_qty; ?>">
	                        		</div>
	                        	</div>
	                        	
	                        </div>


	                        <?php
		                            $i++; 
		                            $m++;
		                            } }
		                        ?>
					</div>

					<div class="col-lg-12" style="margin-top: 40px;">
						<div class="col-lg-3">
							<?php
								$sel = "SELECT * from `pur_address` WHERE status= '1'	";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
	                      		<label for="billing_address_name">Billing Address</label>
	                      		<select name="billing_address_name" id="billing_address_name" class="form-control">
							  		<?php echo "<option value='" . $fetc->id ."'>" . $fetc->address_name."</option>";
										?>
							  		<option value="">Select Address Name</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['id'] ."'>" . $row['address_name']."</option>";
									} ?>
								</select>
	                    	</div>
	                  	</div>
					</div>

					<div class="col-lg-12" style="margin-top: 40px;"><br>
					  	<div class="col-lg-4">
							<div class="form-group">
	                      		<label for="req_address">Delivery Address</label>
	                      		<textarea name="req_address" id="req_address" class="form-control" style="resize: none;" placeholder="Enter Delivery Address"><?php echo $fetc->req_address ; ?></textarea>
	                    	</div>
	                  	</div>
	                  	<div class="col-lg-4">
							<?php
								$sel = "SELECT * from mstr_emp WHERE status= '1'	";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
								<label for="req_person">Contact Person</label>
							  	<select name="req_person" id="req_person" class="form-control">
							  		<?php echo "<option value='" . $fetc->peid ."'>" . $fetc->fullname."</option>";
										?>
							  		<option value="">Select Contact Person</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['id'] ."'>" . $row['fullname']."</option>";
									} ?>
								</select>
							</div>
	                  	</div>
	                  	<div class="col-lg-4">
							<div class="form-group">
	                      		<label for="req_phone">Phone</label>
	                      		<input type="number" name="req_phone" id="req_phone" class="form-control" value="<?php echo $fetc->req_phone ; ?>">
	                    	</div>
					  	</div>
					  	<input type="hidden" name="uni" id="uni" value="<?php echo $fetc->unique_id; ?>">
					</div>
				</fieldset>

					<?php } 
				?>

				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['unique_id'])){echo "upreqsbmt";} else{echo "reqsbmt";}?>" id="reqsbmt"
				   value="<?php if(isset($_GET['unique_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
				</div>                              
			</form>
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
