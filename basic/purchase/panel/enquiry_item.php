<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php 
	if(isset($_GET['id'])){
		$ft_id = $_GET['id'];
		$ftchall = mysqli_query($con,"SELECT * FROM `prj_item_enq` WHERE id= $ft_id ");
		$ftch = mysqli_fetch_object($ftchall);
	}
?>

<?php

if(isset($_POST['itemsbmt'])) // Add query
{

	$matid = $_POST['matid'];
	$mat_group = $_POST['mat_group'];
	$wattage = $_POST['wattage'];
	$hsn_code = $_POST['hsn_code'];
	$gst_rate = $_POST['gst_rate'];
	$category = $_POST['category'];
	$created_on = date('Y-m-d H:i:s');
	$random = rand(100000,999999);

	$sql = mysqli_query($con,"INSERT INTO `prj_item_enq` (`matid`, `mat_group`, `wattage`, `hsn_code`,`gst_rate`,`category`, `unique_id`, `created_on`, `status`) VALUES ('$matid', '$mat_group', '$wattage' , '$hsn_code', '$gst_rate','$category' , '$random' ,'$created_on', '1')");

	if($sql){

		$suplrs = count($_POST['suplr_id']);

		for ($i=0; $i <$suplrs ; $i++) { 
			$suplr_id = $_POST['suplr_id'][$i];
			$suplr_add = $_POST['suplr_add'][$i];
			$suplr_mail = $_POST['suplr_mail'][$i];
			$suplr_contact = $_POST['suplr_contact'][$i];
			$pay_cndtn = $_POST['pay_cndtn'][$i];
			$rating = $_POST['rating'][$i];
			$remarks = $_POST['remarks'][$i];

			$sqls = mysqli_query($con , "INSERT INTO `prj_item_details` (`suplr_id`, `suplr_add`, `suplr_mail`, `suplr_contact`,`pay_cndtn`,`rating`,`remarks`, `unique_id`, `created_on`, `status`) VALUES ('$suplr_id', '$suplr_add', '$suplr_mail' , '$suplr_contact', '$pay_cndtn','$rating' ,'$remarks', '$random' ,'$created_on', '1')");
		}
	}


	if ($sql) {
		$msg="Item Details Submitted Successfully.";
		//header( "refresh:3;url=view_orders.php" );
	}
}
?>

<?php

if(isset($_POST['upitemsbmt'])) // Add query
{
	$unid = $_POST['uniid'];
	$del1 = mysqli_query($con,"DELETE FROM `prj_item_enq` WHERE `id` = '$_GET[id]' ");
	$del2 = mysqli_query($con,"DELETE FROM `prj_item_details` WHERE `unique_id` = '$unid' ");

	$matid = $_POST['matid'];
	$mat_group = $_POST['mat_group'];
	$wattage = $_POST['wattage'];
	$hsn_code = $_POST['hsn_code'];
	$gst_rate = $_POST['gst_rate'];
	$category = $_POST['category'];
	$created_on = date('Y-m-d H:i:s');

	$sql = mysqli_query($con,"INSERT INTO `prj_item_enq` (`matid`, `mat_group`, `wattage`, `hsn_code`,`gst_rate`,`category`, `unique_id`, `created_on`, `status`) VALUES ('$matid', '$mat_group', '$wattage' , '$hsn_code', '$gst_rate','$category' , '$unid' ,'$created_on', '1')");

	if($sql){

		$suplrs = count($_POST['suplr_id']);

		for ($i=0; $i <$suplrs ; $i++) { 
			$suplr_id = $_POST['suplr_id'][$i];
			$suplr_add = $_POST['suplr_add'][$i];
			$suplr_mail = $_POST['suplr_mail'][$i];
			$suplr_contact = $_POST['suplr_contact'][$i];
			$pay_cndtn = $_POST['pay_cndtn'][$i];
			$rating = $_POST['rating'][$i];
			$remarks = $_POST['remarks'][$i];

			$sqls = mysqli_query($con , "INSERT INTO `prj_item_details` (`suplr_id`, `suplr_add`, `suplr_mail`, `suplr_contact`,`pay_cndtn`,`rating`,`remarks`, `unique_id`, `created_on`, `status`) VALUES ('$suplr_id', '$suplr_add', '$suplr_mail' , '$suplr_contact', '$pay_cndtn','$rating' ,'$remarks', '$unid' ,'$created_on', '1')");
		}
	}


	if ($sql) {
		$msg="Item Details Updated Successfully.";
		//header( "refresh:3;url=view_orders.php" );
	}
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Item Enquiry Details :"; } else { echo "Item Enquiry Details :" ;} ?> : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->
		
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>

<?php
	$sel = "SELECT * from prj_vendor WHERE status= '1'";
	$res = mysqli_query($con,$sel); 

	if(isset($_GET['id'])){

	$pid = $_GET['id'];
	$sels = "SELECT y.habitatname from `prj_order` x, `prj_order_add` y WHERE x.id = $pid AND x.`unique_id` = y.`unique_id` AND y.status= '1'";
	$ressite = mysqli_query($con,$sels);
}else{
	$pid = $_GET['ven_id'];
	$sels = "SELECT y.habitatname from `prj_order` x, `prj_order_add` y WHERE x.id = $pid AND x.`unique_id` = y.`unique_id` AND y.status= '1'";
	$ressite = mysqli_query($con,$sels);
}

	$selt = "SELECT x.* FROM `prj_manpower_tow` x, `prj_order` y WHERE y.`id` = $pid AND x.`project_id` = y.`project_name` AND x.`status` = '1'";
	$ressub = mysqli_query($con,$selt);
?>

<script>
		    $(document).ready(function() {
		      $("#vendor_id").change(function() { 
		        var v_id = $(this).val();
		        var p_id = <?php $pr = $_GET['id']; echo $pr; ?>;
		        if(v_id != "") {
		          $.ajax({
		           	url:"getvendor_site.php", 
		            data:{vendor_id:v_id,prj:p_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#vendor_site").html(resp);
		            }
		          });
		        } else {
		          $("#vendor_site").html("<p>NO RECORDS FOUND</p>");
		        }
		      });
		    });
		  
</script>

<?php
	$mat = "SELECT * FROM `prj_supplier` WHERE `status`= '1'";
	$ftchmat = mysqli_query($con,$mat); 
?>

<script>
	$(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".addSupplier"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment

			
           $(wrapper).append('<div class="append col-lg-12" style="border: 2px dashed darkgrey;margin-top: 20px;padding-top: 18px;"><div class="col-lg-3"><div class="form-group"><label for="suplr_id">Supplier Name</label><select name="suplr_id[]" id="suplr_id" class="form-control"><option value="">Select Supplier</option><?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?><?php echo '<option value="' . $rowm->id .'">' . $rowm->supplier_name.'</option>';} ?></select></div></div><div class="col-lg-3"><div class="form-group"> <label for="suplr_id">Supplier Address</label><textarea name="suplr_add[]" id="suplr_add" placeholder="Enter Supplier Address" class="form-control" style="height:50px;"></textarea></div></div><div class="col-lg-3"><div class="form-group"> <label for="suplr_mail">Supplier Mail ID</label> <input type="email" name="suplr_mail[]" id="suplr_mail" class="form-control" placeholder="Enter Suplier Mail ID"></div></div><div class="col-lg-3"><div class="form-group"> <label for="suplr_contact">Supplier Contact No</label> <input type="number" name="suplr_contact[]" id="suplr_contact" class="form-control" placeholder="Enter Suplier Contact No"></div></div><br><br><br><br><br><div class="col-lg-3"><div class="form-group"> <label for="pay_cndtn">Pay Conditions</label><textarea name="pay_cndtn[]" id="pay_cndtn" placeholder="Enter Pay Conditions" class="form-control"></textarea></div></div><div class="col-lg-3"><div class="form-group"> <label for="rating">Rating</label> <input type="text" name="rating[]" id="rating" class="form-control" placeholder="Enter Ratings"></div></div><div class="col-lg-3"><div class="form-group"> <label for="remarks">Remarks</label><textarea name="remarks[]" id="remarks" placeholder="Enter Remarks" class="form-control"></textarea></div></div><button id="remove_field" class="btn btn-xs btn-danger remove_field" style="margin-top: 25px;">X</button></div> '); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}

		$('#matid,#suplr_id').selectize({
          sortField: 'text'
      	});
    });
   
    $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('.append').remove(); x--;
    });
});
	
</script>

<script>
	// Form Validation
	$(document).ready(function(){
		
	$("#vendorsbmt").click(function(){
		
	var vendor_name = $("#vendor_id").val();
	var vendor_site = $("#vendor_site").val();
	var vendor_sub_work = $("#vendor_sub_work").val();
	var vendor_qty = $("#vendor_qty").val();
	var vendor_rate = $("#vendor_rate").val();
	var vendor_total = $("#vendor_total").val();

	// Checking for Blank Fields.

	if( vendor_name ==''){
	$("#vendor_id").css("border","2px solid #ec1313");
	alert("Select Vendor Name");
	$("#vendor_id").focus();
	return false;
	}
	else if( vendor_site ==''){
	$('#vendor_id').css("border","1px solid #D3D3D3");

	$("#vendor_site").css("border","2px solid #ec1313");
	alert("Enter Site Name");
	$("#vendor_site").focus();
	return false;
	}
	else if( vendor_sub_work ==''){
	$('#vendor_id,#vendor_site').css("border","1px solid #D3D3D3");

	$("#vendor_sub_work").css("border","2px solid #ec1313");
	alert("Enter Sub Work");
	$("#vendor_sub_work").focus();
	return false;
	}
	else if( vendor_qty ==''){
	$('#vendor_id,#vendor_site,#vendor_sub_work').css("border","1px solid #D3D3D3");

	$("#vendor_qty").css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$("#vendor_qty").focus();
	return false;
	}
	else if( vendor_rate ==''){
	$('#vendor_id,#vendor_site,#vendor_sub_work,#vendor_qty').css("border","1px solid #D3D3D3");

	$("#vendor_rate").css("border","2px solid #ec1313");
	alert("Enter Rate");
	$("#vendor_rate").focus();
	return false;
	}
	else if( vendor_total ==''){
	$('#vendor_id,#vendor_site,#vendor_sub_work,#vendor_qty,#vendor_rate').css("border","1px solid #D3D3D3");

	$("#vendor_total").css("border","2px solid #ec1313");
	alert("Enter Total Qty");
	$("#vendor_total").focus();
	return false;
	}
	else {
		return true;
	}

	});
	});

</script>

<script>
  $(document).ready(function () {
      $('#matid,#suplr_id').selectize({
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Item Enquiry :"; } else { echo "Item Enquiry :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span><br>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample" style="margin-top: 20px;">

						<div class="col-lg-12">
							<div class="col-lg-3">
				                <div class="form-group">
				                  <label for="matid">Material Name</label>
				                  <?php
				                    $mat = "SELECT * FROM `prj_material` WHERE `status`= '1'";
				                    $ftchmat = mysqli_query($con,$mat); 
				                  ?>
				                  <select name="matid" id="matid" class="form-control">
				                  	<?php
										if(isset($_GET['id'])) { // Only for Update Purpose
										$idp = $_GET['id'];
										$unitprj=mysqli_query($con,"SELECT y.material_name, y.id as mtid FROM `prj_item_enq` x, `prj_material` y WHERE x.`id` = $idp AND x.matid = y.id AND x.`status`='1' ORDER BY `material_name` ASC");
										$getunitprj = mysqli_fetch_object($unitprj);

										echo '<option value="'. $getunitprj->mtid . '">' . $getunitprj->material_name .'</option>';
										}
									?>
				                    <option value="">Select Material</option>
				                    <?php while ($rowm = mysqli_fetch_array($ftchmat)) { ?>
				                      <?php echo "<option value='" . $rowm['id'] ."'>" . $rowm['material_name']."</option>";
				                    } ?>
				                  </select>
				                </div>
				            </div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="mat_group">Group</label>
									<select name="mat_group" id="mat_group" class="form-control">
										<?php
											if(isset($_GET['id'])) { // Only for Update Purpose
											$idp = $_GET['id'];
											$unitgrp=mysqli_query($con,"SELECT mat_group FROM `prj_item_enq` x WHERE x.`id` = $idp AND `status`='1'");
											$getunitgrp = mysqli_fetch_object($unitgrp);

											echo '<option value="'. $getunitgrp->mat_group . '">' . $getunitgrp->mat_group .'</option>';
											}
										?>
								  		<option value="">Select Group</option>
										<option value="mono">Mono</option>
										<option value="poly">Poly</option>
									</select>
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="wattage">Wattage</label>
									<input type="text" name="wattage" id="wattage" class="form-control totalqty" placeholder="Enter Wattage" value="<?php if(isset($_GET['id'])){echo $ftch->wattage; } ?>">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="hsn_code">HSN Code</label>
									<input type="text" name="hsn_code" id="hsn_code" class="form-control" placeholder="Enter HSN Code" value="<?php if(isset($_GET['id'])){echo $ftch->hsn_code; } ?>">
								</div>
							</div>
							<div class="col-lg-1">
								<div class="form-group">
									<label for="gst_rate">GST</label>
									<input type="number" name="gst_rate" id="gst_rate" class="form-control" placeholder="Enter GST" value="<?php if(isset($_GET['id'])){echo $ftch->gst_rate; } ?>">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="category">Category</label>
									<select name="category" id="category" class="form-control">
										<?php
											if(isset($_GET['id'])) { // Only for Update Purpose
											echo '<option value="'. $ftch->category . '">' . $ftch->category .'</option>';
											}
										?>
								  		<option value="">Select Category</option>
										<option value="asset">Asset</option>
										<option value="consume_material">Consumable Material</option>
									</select>
								</div>
							</div>
						</div>

						<div class="addSupplier">
							<?php if(!isset($_GET['id'])){ ?>
							<div class="col-lg-12" style="border: 2px dashed darkgrey;margin-top: 20px;padding-top: 18px;">
								<div class="col-lg-3">
					                <div class="form-group">
					                  <label for="suplr_id">Supplier Name</label>
					                  <?php
					                    $mat = "SELECT * FROM `prj_supplier` WHERE `status`= '1'";
					                    $ftchmat = mysqli_query($con,$mat); 
					                  ?>
					                  <select name="suplr_id[]" id="suplr_id" class="form-control">
					                    <option value="">Select Supplier</option>
					                    <?php while ($rowm = mysqli_fetch_array($ftchmat)) { ?>
					                      <?php echo "<option value='" . $rowm['id'] ."'>" . $rowm['supplier_name']."</option>";
					                    } ?>
					                  </select>
					                </div>
					            </div>
					            <div class="col-lg-3">
					                <div class="form-group">
					                  <label for="suplr_id">Supplier Address</label>
					                  <textarea name="suplr_add[]" id="suplr_add" placeholder="Enter Supplier Address" class="form-control" style="height:50px;"></textarea>
					                </div>
					            </div>
					            <div class="col-lg-3">
					                <div class="form-group">
					                  <label for="suplr_mail">Supplier Mail ID</label>
					                  <input type="email" name="suplr_mail[]" id="suplr_mail" class="form-control" placeholder="Enter Suplier Mail ID">
					                </div>
					            </div>
					            <div class="col-lg-3">
					                <div class="form-group">
					                  <label for="suplr_contact">Supplier Contact No</label>
					                  <input type="number" name="suplr_contact[]" id="suplr_contact" class="form-control" placeholder="Enter Suplier Contact No">
					                </div>
					            </div><br><br><br><br><br>
					            <div class="col-lg-3">
					                <div class="form-group">
					                  <label for="pay_cndtn">Pay Conditions</label>
					                  <textarea name="pay_cndtn[]" id="pay_cndtn" placeholder="Enter Pay Conditions" class="form-control"></textarea>
					                </div>
					            </div>
					            <div class="col-lg-3">
					                <div class="form-group">
					                  <label for="rating">Rating</label>
					                  <input type="text" name="rating[]" id="rating" class="form-control" placeholder="Enter Ratings">
					                </div>
					            </div>
					            <div class="col-lg-3">
					                <div class="form-group">
					                  <label for="remarks">Remarks</label>
					                  <textarea name="remarks[]" id="remarks" placeholder="Enter Remarks" class="form-control"></textarea>
					                </div>
					            </div>
								<div class="col-lg-1" style="margin-top: 10px;">
									<div class="form-group" id="addv"><br>
										<button id="addrem" class="btn btn-xs btn-primary addv">+</button>
									</div><br>
								</div>
							</div>
						<?php } ?>
						<?php if(isset($_GET['id'])){ ?>
							<div class="col-lg-1" style="margin-top: 10px;">
								<div class="form-group" id="addv"><br>
									<button id="addrem" class="btn btn-xs btn-primary addv">+</button>
								</div>
							</div>

							<?php	
								$disp_id = $_GET['id'];
								$disp_add = mysqli_query($con, "SELECT  y.*, z.`supplier_name` FROM `prj_item_enq` x , `prj_item_details` y , `prj_supplier` z  WHERE x.`id` = $disp_id AND x.`unique_id` = y.`unique_id` AND y.`suplr_id` = z.`id` AND y.`status`='1' ");
								$m = 1;
								$cntplan = mysqli_num_rows($disp_add);
							}

							if (isset($_GET['id'])){for ($i=0; $i<$cntplan; $i++) {

								$fetchdisp = mysqli_fetch_object($disp_add);
							?>

							<div class="col-lg-12 append" style="border: 2px dashed darkgrey;margin-top: 20px;padding-top: 18px;">
								<div class="col-lg-3">
					                <div class="form-group">
					                  <label for="suplr_id">Supplier Name</label>
					                  <?php
					                    $mat = "SELECT * FROM `prj_supplier` WHERE `status`= '1'";
					                    $ftchmat = mysqli_query($con,$mat); 
					                  ?>
					                  <select name="suplr_id[]" id="suplr_id" class="form-control">
					                  	<?php
											if(isset($_GET['id'])) { // Only for Update Purpose
											echo '<option value="'. $fetchdisp->suplr_id . '">' . $fetchdisp->supplier_name .'</option>';
											}
										?>
					                    <option value="">Select Supplier</option>
					                    <?php while ($rowm = mysqli_fetch_array($ftchmat)) { ?>
					                      <?php echo "<option value='" . $rowm['id'] ."'>" . $rowm['supplier_name']."</option>";
					                    } ?>
					                  </select>
					                </div>
					            </div>
					            <div class="col-lg-3">
					                <div class="form-group">
					                  <label for="suplr_id">Supplier Address</label>
					                  <textarea name="suplr_add[]" id="suplr_add" placeholder="Enter Supplier Address" class="form-control" style="height:50px;"><?php echo $fetchdisp->suplr_add; ?></textarea>
					                </div>
					            </div>
					            <div class="col-lg-3">
					                <div class="form-group">
					                  <label for="suplr_mail">Supplier Mail ID</label>
					                  <input type="email" name="suplr_mail[]" id="suplr_mail" class="form-control" placeholder="Enter Suplier Mail ID" value="<?php echo $fetchdisp->suplr_mail; ?>">
					                </div>
					            </div>
					            <div class="col-lg-3">
					                <div class="form-group">
					                  <label for="suplr_contact">Supplier Contact No</label>
					                  <input type="number" name="suplr_contact[]" id="suplr_contact" class="form-control" placeholder="Enter Suplier Contact No" value="<?php echo $fetchdisp->suplr_contact; ?>">
					                </div>
					            </div><br><br><br><br><br>
					            <div class="col-lg-3">
					                <div class="form-group">
					                  <label for="pay_cndtn">Pay Conditions</label>
					                  <textarea name="pay_cndtn[]" id="pay_cndtn" placeholder="Enter Pay Conditions" class="form-control"><?php echo $fetchdisp->pay_cndtn; ?></textarea>
					                </div>
					            </div>
					            <div class="col-lg-3">
					                <div class="form-group">
					                  <label for="rating">Rating</label>
					                  <input type="text" name="rating[]" id="rating" class="form-control" placeholder="Enter Ratings" value="<?php echo $fetchdisp->rating; ?>">
					                </div>
					            </div>
					            <div class="col-lg-3">
					                <div class="form-group">
					                  <label for="remarks">Remarks</label>
					                  <textarea name="remarks[]" id="remarks" placeholder="Enter Remarks" class="form-control"><?php echo $fetchdisp->remarks; ?></textarea>
					                </div>
					            </div>
								<input type="hidden" name="uniid" id="uniid" value="<?php echo $ftch->unique_id;?>">
								<?php if($m>1) { ?>
									<button id="remove_field" class="btn btn-xs btn-danger remove_field" style="margin-top: 25px;">X</button>
								<?php } ?>
							</div>
						<?php $m++; } } ?>
						</div>
					
					
				<div class="col-lg-12"><br>
				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "upitemsbmt";} else{echo "itemsbmt";}?>" id="itemsbmt"
				   value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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

    </body>
</html>
