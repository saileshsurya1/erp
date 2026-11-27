<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['upvendorsbmt'])) // Add query
{

	$delete1 = mysqli_query($con, "DELETE FROM `prj_vendor_assign` WHERE `project_id` = '$_GET[id]'");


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
		$msg="Vendor Assignment Updated Successfully.";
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
       
        <title><?php if(isset($_GET['id'])) { echo "Vendor Details :"; } else { echo "Vendor Details :" ;} ?> : Suryam Group</title>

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

<?php
	$sel = "SELECT * from prj_vendor WHERE status= '1'";
	$res = mysqli_query($con,$sel); 

	$pid = $_GET['id'];
	$sels = "SELECT * from prj_site_assign WHERE project_id = $pid AND status= '1'";
	$ressite = mysqli_query($con,$sels);

	$selt = "SELECT x.* FROM `prj_manpower_tow` x, `prj_order` y WHERE y.`id` = $pid AND x.`project_id` = y.`project_name` AND x.`status` = '1'";
	$ressub = mysqli_query($con,$selt);
?>

<script>
	$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".fieldVendor"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			
           $(wrapper).append('<div class="col-lg-12 fieldVendor append"><div class="col-lg-2"><div class="form-group"> <label for="vendor_id">Vendor Name</label><select name="vendor_id[]" id="vendor_id" class="form-control" required><option value="">Select Vendor Name</option><?php while ($row = mysqli_fetch_object($res)){ echo '<option value="'.$row->id.'">' . $row->vendor_name .'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="vendor_site">Site Name</label><select name="vendor_site[]" id="vendor_site" class="form-control" required><option value="">Select Site Name</option><?php while ($rowsite = mysqli_fetch_object($ressite)) {echo '<option value="'. $rowsite->id.'">' . $rowsite->site_name.'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="vendor_sub_work">Sub Work</label><select name="vendor_sub_work[]" id="vendor_sub_work" class="form-control" required><option value="">Select Sub Work Name</option><?php while ($rowsub = mysqli_fetch_object($ressub)) {echo '<option value="'. $rowsub->id.'">' . $rowsub->type_of_work.'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="vendor_qty">Quantity</label><input type="number" name="vendor_qty[]" id="vendor_qty" class="form-control" onkeyup="getValues()" required></div></div><div class="col-lg-2"><div class="form-group"><label for="vendor_rate">Vendor Rate</label><input type="number" name="vendor_rate[]" id="vendor_rate" class="form-control" onkeyup="getValues()" required></div></div><div class="col-lg-2"><div class="form-group"><label for="vendor_total">Total Quantity</label><input type="number" name="vendor_total[]" id="vendor_total" class="form-control" required></div></div><div class="col-lg-4 remove_field"><br><button class="btn btn-danger remove_field">Remove</button></div></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}
    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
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
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Vendor Assign :"; } else { echo "Vendor Assign :" ;} ?></h4>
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
					<button onClick='javascript:location.href="view_orders.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span><br><br><br>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">

				<?php 
							
	if (isset($_GET['id'])) { //COUNT SITE ASSIGN ROWS
		$ide = $_GET['id'];
		$fetch = mysqli_query($con,"SELECT x.*, y.`vendor_name`, y.`id` as vid, z.`site_name`, z.`id` as site_id, a.`type_of_work`, a.`id` as suid FROM `prj_vendor_assign` x, `prj_vendor` y, `prj_site_assign` z, `prj_manpower_tow` a WHERE x.`project_id` = $ide AND x.`vendor_id` = y.`id` AND x.`vendor_site` = z.`id` AND x.`vendor_sub_work` = a.`id` AND x.`status` = '1'");
											
												
		$cnt_rows = mysqli_num_rows($fetch);

	}

	if (isset($_GET['id'])){for ($i=0; $i<$cnt_rows; $i++) {	

		$fetchall = mysqli_fetch_object($fetch);						
?>
				<fieldset>
					<div class="col-lg-12">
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
								$pid = $_GET['id'];
								$sel = "SELECT * from prj_site_assign WHERE project_id = $pid AND status= '1'";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
								<label for="vendor_site">Site Name</label>
								<select name="vendor_site[]" id="vendor_site" class="form-control">
									<?php echo "<option value='" . $fetchall->site_id ."'>" . $fetchall->site_name."</option>";
									?>
							  		<option value="">Select Site Name</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='". $row['id']."'>" . $row['site_name']."</option>";

									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<?php
								
								$sel = "SELECT x.* FROM `prj_manpower_tow` x, `prj_order` y WHERE y.`id` = $pid AND x.`project_id` = y.`project_name` AND x.`status` = '1'";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
								<label for="vendor_sub_work">Sub Work</label>
								<select name="vendor_sub_work[]" id="vendor_sub_work" class="form-control">
									<?php echo "<option value='" . $fetchall->suid ."'>" . $fetchall->type_of_work."</option>";
									?>
							  		<option value="">Select Sub Work Name</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='". $row['id']."'>" . $row['type_of_work']."</option>";

									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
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
						
					</div>
				</fieldset>

			<?php } } ?>

			<div class="col-lg-12 fieldVendor"></div>
			<div class="col-lg-5">
							<div class="form-group" id="addv"><br>
								<button id="addrem" class="btn btn-primary addv">Add</button>
							</div><br>
						</div>

				<div class="col-lg-12">
				   <input type="submit" name="upvendorsbmt" id="upvendorsbmt"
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
