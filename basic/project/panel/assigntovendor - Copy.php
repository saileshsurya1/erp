<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['vendorsbmt'])) // Add query
{

	$id = $_GET['id'];
	$created_on = date('Y-m-d H:i:s');
	$random = rand(1000,1000000);

	$vendors = count($_POST['vendor_id']);

	for ($i=0; $i <$vendors ; $i++) { 
		$vendor_id = $_POST['vendor_id'][$i];
		$vendor_site = $_POST['vendor_site'][$i];
		$vendor_sub_work = $_POST['vendor_sub_work'][$i];
		$vendor_qty = $_POST['vendor_qty'][$i];
		$vendor_rate = $_POST['vendor_rate'][$i];
		$vendor_total = $_POST['vendor_total'][$i];

		
		$query = "INSERT INTO `prj_vendor_assign` (`vendor_id`, `vendor_site`, `vendor_sub_work`, `vendor_qty`,`vendor_rate`,`vendor_total`,`project_id`, `unique_id`, `created_on`, `status`) VALUES ('$vendor_id', '$vendor_site', '$vendor_sub_work' , '$vendor_qty', '$vendor_rate','$vendor_total' ,'$id', '$random' ,'$created_on', '1')";

		$sql = mysqli_query($con , $query);
	}


	if ($sql) {
		$msg="Vendor Assigned Successfully.";
		//header( "refresh:3;url=view_orders.php" );
	}
}
?>

<?php

if(isset($_POST['upvendorsbmt'])) // Add query
{

	$delete1 = mysqli_query($con, "DELETE FROM `prj_vendor_assign` WHERE `project_id` = '$_GET[ven_id]'");


	$id = $_GET['ven_id'];
	$created_on = date('Y-m-d H:i:s');
	$random = $_POST['uniid'];

	$vendors = count($_POST['vendor_id']);

	for ($i=0; $i <$vendors ; $i++) { 
		$vendor_id = $_POST['vendor_id'][$i];
		$vendor_site = $_POST['vendor_site'][$i];
		$vendor_sub_work = $_POST['vendor_sub_work'][$i];
		$vendor_qty = $_POST['vendor_qty'][$i];
		$vendor_rate = $_POST['vendor_rate'][$i];
		$vendor_total = $_POST['vendor_total'][$i];

		
		$query = "INSERT INTO `prj_vendor_assign` (`vendor_id`, `vendor_site`, `vendor_sub_work`, `vendor_qty`,`vendor_rate`,`vendor_total`,`project_id`, `unique_id`, `created_on`, `status`) VALUES ('$vendor_id', '$vendor_site', '$vendor_sub_work' , '$vendor_qty', '$vendor_rate','$vendor_total' ,'$id', '$random' ,'$created_on', '1')";

		$sql = mysqli_query($con , $query);
	}


	if ($sql) {
		$msg="Vendor Assignment Updated Successfully.";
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
       
        <title><?php if(isset($_GET['id'])) { echo "Vendor Assign :"; } else { echo "Vendor Assign :" ;} ?>  Suryam Group</title>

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
		$sel = "SELECT * from prj_vendor WHERE status= '1'";
		$res = mysqli_query($con,$sel); 
	?>
	<?php
		if(isset($_GET['id'])){

			$pid = $_GET['id'];
			// $sels = "SELECT y.habitatname from `prj_order` x, `prj_order_add` y WHERE x.id = $pid AND x.`unique_id` = y.`unique_id` AND y.status= '1'";
			// $ressite = mysqli_query($con,$sels);

			$selt = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $pid AND x.`project_name` = a.`project_id` AND a.`bms_type` = 'Supply' ORDER BY a.`sub_bms` ASC";
			$ressub = mysqli_query($con,$selt);
		}
	?>
	<?php 
		if(isset($_GET['ven_id'])){
			$pid = $_GET['ven_id'];
			// $sels = "SELECT y.habitatname from `prj_order` x, `prj_order_add` y WHERE x.id = $pid AND x.`unique_id` = y.`unique_id` AND y.status= '1'";
			// $ressite = mysqli_query($con,$sels);

			$selt = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $pid AND x.`project_name` = a.`project_id` AND a.`bms_type` = 'Supply' ORDER BY a.`sub_bms` ASC";
			$ressub = mysqli_query($con,$selt);
		}
	?>

<script>
	$(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".fieldVendor"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment

			
           $(wrapper).append('<div class="col-lg-12 append"><div class="col-lg-2"><div class="form-group"> <label for="vendor_id">Vendor Name</label><select name="vendor_id[]" id="vendor_id'+y+'" class="form-control" required><option value="">Select Vendor Name</option><?php while ($row = mysqli_fetch_object($res)){ echo '<option value="'.$row->id.'">' . $row->vendor_name .'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="vendor_site">Site Name</label><select name="vendor_site[]" id="vendor_site'+y+'" class="form-control" required><option value="">Select Site Name</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="vendor_sub_work">Sub Work</label><select name="vendor_sub_work[]" id="vendor_sub_work" class="form-control" required><option value="">Select Sub Work Name</option><?php while ($rowsub = mysqli_fetch_object($ressub)) {echo '<option value="'. $rowsub->sid.'">' . $rowsub->sub_bms.'</option>';} ?></select></div></div><div class="col-lg-1"><div class="form-group"><label for="vendor_qty">Quantity</label><input type="number" name="vendor_qty[]" id="vendor_qty" class="form-control totalqty" onkeyup="getValues()" required></div></div><div class="col-lg-2"><div class="form-group"><label for="vendor_rate">Vendor Rate</label><input type="number" name="vendor_rate[]" id="vendor_rate" class="form-control" onkeyup="getValues()" required></div></div><div class="col-lg-2"><div class="form-group"><label for="vendor_total">Total Quantity</label><input type="number" name="vendor_total[]" id="vendor_total" class="form-control" required></div></div><button id="remove_field" class="btn btn-xs btn-danger" style="margin-top: 25px;">X</button></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}

			$("#addv").click(function() {
		    	var z = y-1;
		    	//alert(z);
		      $("#vendor_id"+z).change(function() { 
		        var v_id = $(this).val();
		        //alert(v_id);
		        var p_id = <?php $pr = $_GET['id']; echo $pr; ?>;
		        //alert(p_id);
		        if(v_id != "") {
		          $.ajax({
		           	url:"getvendor_site.php", 
		            data:{vendor_id:v_id,prj:p_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#vendor_site"+z).html(resp);
		            }
		          });
		        } else {
		          $("#vendor_site"+z).html("<p>NO RECORDS FOUND</p>");
		        }
		      });
		    });

			$(document).on("keyup", ".totalqty", function() {
				var sum = 0;
				$(".totalqty").each(function(){
				    sum += +$(this).val();
				});
				$("#cntqty").val(sum);
			});	

			y++;	
    });
   
    $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('.append').remove(); x--;
    });
});
	
</script>

<script>
	$("#vendorsbmt").click(function(){
						
		var newadd = $("#cntqty").val();
		var newqty = $("#allqty").val();
							
		if (newadd > newqty) {

			alert("Quantity should not be greater than Order Quantity");
			return false;
		}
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

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Vendor Assign :"; } else { echo "Vendor Assign :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>

                <?php
                    if(isset($_GET['id'])) {
                        $pr_ide = $_GET['id'];
                        $pque = mysqli_query($con,"SELECT y.`pname` FROM `prj_order` x, `prj_project` y WHERE x.`id` = $pr_ide AND x.`project_name` = y.`id` ");
                        $prjct_nm = mysqli_fetch_object($pque);
                    }else{
                        $pr_ided = $_GET['ven_id'];
                        $pqued = mysqli_query($con,"SELECT y.`pname` FROM `prj_order` x, `prj_project` y WHERE x.`id` = $pr_ided AND x.`project_name` = y.`id` ");
                        $prjct_nmd = mysqli_fetch_object($pqued);
                    }
                ?>
			   <center><h5><b>Project Name: <?php if(isset($_GET['id'])) { echo $prjct_nm->pname; }else{ echo $prjct_nmd->pname; } ?></b></h5></center><br>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span><br><br>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">
				<?php
					if(isset($_GET['id'])){
					$prid = $_GET['id'];

					$mix = mysqli_query($con, "SELECT SUM(y.`qty`) as mix FROM `prj_order` x, `prj_order_add` y WHERE x.`id`=$prid AND x.`unique_id`=y.`unique_id` ");
					$fetchmix = mysqli_fetch_object($mix);
				}
				?>

				<script>
					$(document).on("keyup", ".totalqty", function() {
						var sum = 0;
						$(".totalqty").each(function(){
						   sum += +$(this).val();
						});
						$("#cntqty").val(sum);
					});
				</script>

				<input type="hidden" name="allqty" id="allqty" value="<?php echo $fetchmix->mix; ?>">
				<input type="hidden" name="cntqty" id="cntqty">
					<div class="fieldVendor">
						<?php if(!isset($_GET['ven_id'])){ ?>
						<div class="col-lg-12">
							<div class="col-lg-2">
								<?php
									$sel = "SELECT * from prj_vendor WHERE status= '1'";
									$res = mysqli_query($con,$sel); 
								?>
								<div class="form-group">
									<label for="vendor_id">Vendor Name</label>
									<select name="vendor_id[]" id="vendor_id" class="form-control">
								  		<option value="">Select Vendor Name</option>
										<?php while ($row = mysqli_fetch_array($res)) { ?>
											<?php echo "<option value='". $row['id']."'>" . $row['vendor_name']."</option>";

										} ?>
									</select>
								</div>
							</div>
							<div class="col-lg-2">
								<?php
									//$pid = $_GET['id'];
									//$sel = "SELECT y.habitatname from `prj_order` x, `prj_order_add` y WHERE x.id = $pid AND x.`unique_id` = y.`unique_id` AND y.status= '1'";
									//$res = mysqli_query($con,$sel); 
								?>
								<div class="form-group">
									<label for="vendor_site">Site Name</label>
									<select name="vendor_site[]" id="vendor_site" class="form-control">
								  		<option value="">Select Site Name</option>
										<?php //while ($row = mysqli_fetch_array($res)) { ?>
											<?php //echo "<option value='". $row['habitatname']."'>" . $row['habitatname']."</option>";

										//} ?>
									</select>
								</div>
							</div>
							<div class="col-lg-2">
								<?php
									$pid = $_GET['id'];
									$sel = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $pid AND x.`project_name` = a.`project_id` AND a.`bms_type` = 'Supply' ORDER BY a.`sub_bms` ASC";
									$res = mysqli_query($con,$sel); 
								?>
								<div class="form-group">
									<label for="vendor_sub_work">Sub Work</label>
									<select name="vendor_sub_work[]" id="vendor_sub_work" class="form-control">
								  		<option value="">Select Sub Work Name</option>
										<?php while ($row = mysqli_fetch_array($res)) { ?>
											<?php echo "<option value='". $row['sid']."'>" . $row['sub_bms']."</option>";

										} ?>
									</select>
								</div>
							</div>
							<div class="col-lg-1">
								<div class="form-group">
									<label for="vendor_qty">Quantity</label>
									<input type="number" name="vendor_qty[]" id="vendor_qty" class="form-control totalqty" onkeyup="getValues()">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="vendor_rate">Vendor Rate</label>
									<input type="number" name="vendor_rate[]" id="vendor_rate" class="form-control" onkeyup="getValues()">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="vendor_total">Total Quantity</label>
									<input type="number" name="vendor_total[]" id="vendor_total" class="form-control">
								</div>
							</div>
							<div class="col-lg-1" style="margin-top: 10px;">
								<div class="form-group" id="addv"><br>
									<button id="addrem" class="btn btn-xs btn-primary addv">+</button>
								</div><br>
							</div>
						</div>
					<?php } ?>

			<?php if(isset($_GET['ven_id'])){ ?>

					<div class="col-lg-1" style="margin-top: 10px;">
						<div class="form-group" id="addv"><br>
							<button id="addrem" class="btn btn-xs btn-primary addv">+</button>
						</div><br>
					</div>

<?php 
							
	$ide = $_GET['ven_id'];
	$fetch = mysqli_query($con,"SELECT x.*, y.`vendor_name`, y.`id` as vid, a.`sub_bms`, a.`id` as suid FROM `prj_vendor_assign` x, `prj_vendor` y, `prj_sub_bms` a WHERE x.`project_id` = $ide AND x.`vendor_id` = y.`id` AND x.`vendor_sub_work` = a.`id` AND x.`status` = '1'");				
	$m = 1;						

	$cnt_rows = mysqli_num_rows($fetch);

	}

	if (isset($_GET['ven_id'])){for ($i=0; $i<$cnt_rows; $i++) {	

		$fetchall = mysqli_fetch_object($fetch);						
?>
		<div class="col-lg-12 append">
			<input type="hidden" name="uniid" id="uniid" value="<?php echo $fetchall-> unique_id;  ?>">
			<div class="col-lg-2">
				<?php
					$sel = "SELECT * from prj_vendor WHERE status= '1'";
					$res = mysqli_query($con,$sel); 
				?>
				<div class="form-group">
					<label for="vendor_id">Vendor Name</label>
					<select name="vendor_id[]" id="vendor_id" class="form-control">
						<?php echo "<option value='" . $fetchall->vid ."'>" . $fetchall->vendor_name."</option>";
						?>
				  		<option value="">Select Vendor Name</option>
						<?php while ($row = mysqli_fetch_array($res)) { ?>
							<?php echo "<option value='". $row['id']."'>" . $row['vendor_name']."</option>";

						} ?>
					</select>
				</div>
			</div>
			<div class="col-lg-2">
				<?php
					$pid = $_GET['ven_id'];
					$sel = "SELECT * from prj_site_assign WHERE project_id = $pid AND status= '1'";
					$res = mysqli_query($con,$sel); 
				?>
				<div class="form-group">
					<label for="vendor_site">Site Name</label>
					<select name="vendor_site[]" id="vendor_site" class="form-control">
						<?php echo "<option value='" . $fetchall->vendor_site ."'>" . $fetchall->vendor_site."</option>";
						?>
				  		<option value="">Select Site Name</option>
						<?php while ($row = mysqli_fetch_array($res)) { ?>
							<?php echo "<option value='". $row['site_name']."'>" . $row['site_name']."</option>";
						} ?>
					</select>
				</div>
			</div>
			<div class="col-lg-2">
				<?php
					$sel = "SELECT x.* FROM `prj_sub_bms` x, `prj_order` y WHERE y.`id` = $pid AND x.`project_id` = y.`project_name` AND x.`bms_type` = 'Supply' ";
					$res = mysqli_query($con,$sel); 
				?>
				<div class="form-group">
					<label for="vendor_sub_work">Sub Work</label>
					<select name="vendor_sub_work[]" id="vendor_sub_work" class="form-control">
						<?php echo "<option value='" . $fetchall->suid ."'>" . $fetchall->sub_bms."</option>";
						?>
				  		<option value="">Select Sub Work Name</option>
						<?php while ($row = mysqli_fetch_array($res)) { ?>
							<?php echo "<option value='". $row['id']."'>" . $row['sub_bms']."</option>";
						} ?>
					</select>
				</div>
			</div>
			<div class="col-lg-1">
				<div class="form-group">
					<label for="vendor_qty">Quantity</label>
					<input type="number" name="vendor_qty[]" id="vendor_qty" class="form-control" onkeyup="getValues()" value="<?php echo $fetchall->vendor_qty;  ?>">
				</div>
			</div>
			<div class="col-lg-2">
				<div class="form-group">
					<label for="vendor_rate">Vendor Rate</label>
					<input type="number" name="vendor_rate[]" id="vendor_rate" class="form-control" onkeyup="getValues()" value="<?php echo $fetchall->vendor_rate;  ?>">
				</div>
			</div>
			<div class="col-lg-2">
				<div class="form-group">
					<label for="vendor_total">Total Quantity</label>
					<input type="number" name="vendor_total[]" id="vendor_total" class="form-control" value="<?php echo $fetchall->vendor_total;  ?>">
				</div>
			</div>

			<?php if($m>1) {?>
				<button id="remove_field" class="btn btn-xs btn-danger" style="margin-top: 25px;">X</button>
			<?php } ?>
			
		</div>

			<?php $m++; } } ?>
					</div>

				<div class="col-lg-12"><br>
				   <input type="submit" name="<?php if(isset($_GET['ven_id'])){echo "upvendorsbmt";} else{echo "vendorsbmt";}?>" id="vendorsbmt"
				   value="<?php if(isset($_GET['ven_id'])) { echo "UPDATE"; } else { echo "ASSIGN" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
        	var netamt = 0;
			function getValues()
				{
			        var qty = 0;
			        var rate = 0;
					var vendor_total=0;
					var gst_percent=0;
					var gst_value=0;
			        var obj = document.getElementsByTagName("input");
			        for(var i=0; i<obj.length; i++)
			        {
			         if(obj[i].name == "vendor_qty[]"){var qty = obj[i].value;}
			         if(obj[i].name == "vendor_rate[]"){var rate = obj[i].value;}
					 if(obj[i].name == "vendor_total[]")
					 	{
					 		if(qty > 0 && rate > 0) {

					 			obj[i].value = (qty*rate).toFixed(2);netamt+=eval((obj[i].value*1));
					 			var vendor_total = obj[i].value;
					 		}
			          		else {

			          			obj[i].value = 0;netamt+=(obj[i].value*1);
			          		}
					 	}
			    	}
			        
			        netamt=0;
			    }
        </script>

    </body>
</html>
