<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['bomsbmt'])) // Add query
{
	$id = $_GET['id'];
	$project_name = mysqli_real_escape_string($con,$_POST['project_name']);
	$site_transport_percent = $_POST['site_transport_percent'];
	$site_transport_amount = $_POST['site_transport_amount'];
	$dept_comision_percent = $_POST['dept_comision_percent'];
	$dept_comision_amount =$_POST['dept_comision_amount'];
	$tds_it_percent = $_POST['tds_it_percent'];
	$tds_it_amount = $_POST['tds_it_amount'];
	$gst_percent_other = $_POST['gst_percent_other'];
	$gst_amount = $_POST['gst_amount'];
	$management_exp_percent = $_POST['management_exp_percent'];
	$management_exp_amount = $_POST['management_exp_amount'];
	$security_deposit_percent = $_POST['security_deposit_percent'];
	$security_deposit_amount = $_POST['security_deposit_amount'];
	$total_cost = $_POST['total_cost'];
	$profit = $_POST['profit'];
	$created_on = date('Y-m-d H:i:s');
	$random = rand(100,10000);

	$query = "INSERT INTO `prj_bill_material` (`project_name`, `site_transport_percent`,`site_transport_amount`, `dept_comision_percent`, `dept_comision_amount`, `tds_it_percent`, `tds_it_amount`, `gst_percent_other`, `gst_amount`, `management_exp_percent`, `management_exp_amount`, `security_deposit_percent`, `security_deposit_amount`,`project_id`, `created_on`, `status`, `unique_id`, `total_cost`, `profit`) VALUES ('$project_name', '$site_transport_percent','$site_transport_amount', '$dept_comision_percent', '$dept_comision_amount', '$tds_it_percent', '$tds_it_amount', '$gst_percent_other', '$gst_amount', '$management_exp_percent', '$management_exp_amount', '$security_deposit_percent', '$security_deposit_amount', '$id', '$created_on', '1', '$random', '$total_cost', '$profit')";

	$sql = mysqli_query($con , $query);

	if ($sql) {

		$materials = count($_POST['material_name']);
		for($i=0; $i < $materials ; $i++) { 

	        $material_name = mysqli_real_escape_string($con, $_POST['material_name'][$i]);
			$spec = $_POST['spec'][$i];
			$uom = $_POST['uom'][$i];
			$qty = $_POST['qty'][$i];
			$per_pc =$_POST['per_pc'][$i];
			$total_pc = $_POST['total_pc'][$i];
			$gst_percent = $_POST['gst_percent'][$i];
			$gst_value = $_POST['gst_value'][$i];
			$total_amount = $_POST['total_amount'][$i];
	        
	    	$new_query = "INSERT INTO `prj_material_info` (`material_name`, `spec`, `uom`, `qty`, `per_pc`, `total_pc`, `gst_percent`, `gst_value`, `total_amount`, `project_id`, `unique_id`, `status`, `created_on`) VALUES ('$material_name', '$spec', '$uom', '$qty', '$per_pc', '$total_pc', '$gst_percent', '$gst_value', '$total_amount', '$id', '$random', '1', '$created_on')"; 

	    	$new_sql = mysqli_query($con, $new_query);
		}

		$vendor = count($_POST['work']);
		for ($j=0; $j < $vendor ; $j++) { 

		    $work = mysqli_real_escape_string($con,$_POST['work'][$j]);
			$vendor_uom = $_POST['vendor_uom'][$j];
			$vendor_qty = $_POST['vendor_qty'][$j];
			$vendor_rate = $_POST['vendor_rate'][$j];
			$vendor_total = $_POST['vendor_total'][$j];
			
		        
		   	$neww_query = "INSERT INTO `prj_vendor_info` (`work`, `vendor_uom`, `vendor_qty`, `vendor_rate`, `vendor_total`, `project_id`, `unique_id`, `status`, `created_on`) VALUES ('$work', '$vendor_uom', '$vendor_qty', '$vendor_rate', '$vendor_total', '$id', '$random', '1', '$created_on')"; 

		    $neww_sql = mysqli_query($con, $neww_query);
		}	
	}

	if ($sql) {
		$msg="BOM Details Added Successfully.";
	}
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Bill Of Material : Suryam Group</title>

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
			h5{
				color: #2e5f77;
				font-weight: 600;
			}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->
		
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->

<?php $sel = "SELECT * from prj_material WHERE status= '1'"; 
	$res = mysqli_query($con,$sel); 
?>
<script>
	$(document).ready(function() {
    var max_field      = 10; //Maximum input boxes allowed
    var wrap         = $(".fieldGroup"); //Fields wrapper
    var add_material      = $(".add"); //Add button ID
   
    var y = 1; //initlal text box count
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
           $(wrap).append('<div class="col-lg-12 fieldGroup newappend"><div class="col-lg-3"><div class="form-group"> <label for="material_name">Material Name</label> <select name="material_name[]" id="material_name" class="form-control"><option value="">Select Material Name</option> <?php while ($row = mysqli_fetch_object($res))	{ echo '<option value="'. $row->material_name . '">' . $row->material_name .'</option>';} ?> </select></div></div><div class="col-lg-3"><div class="form-group"> <label for="specs">Spec</label> <input type="text" name="spec[]" id="spec" class="form-control"></div></div><div class="col-lg-2"><div class="form-group"> <label for="unit">UOM</label> <select name="uom[]" id="uom" class="form-control"><option value="">Select Unit</option><option value="Nos">Nos</option><option value="Set">Set</option><option value="Mtr">Mtr</option><option value="Kg">Kg</option> </select></div></div><div class="col-lg-2"><div class="form-group"> <label for="qty">Quantity</label> <input type="number" name="qty[]" id="qty" class="form-control" onkeyup="getValues()"></div></div><div class="col-lg-2"><div class="form-group"> <label for="per_pc">Basic Amount Pr Pc</label> <input type="text" name="per_pc[]" id="per_pc" class="form-control" onkeyup="getValues()"></div></div><div class="col-lg-3"><div class="form-group"> <label for="total_pc">Total Basic Amount</label> <input type="text" name="total_pc[]" id="total_pc" class="form-control" onkeyup="getValues()" readonly></div></div><div class="col-lg-3"><div class="form-group"> <label for="gst_percent">GST %</label> <input type="text" name="gst_percent[]" id="gst_percent" class="form-control" onkeyup="getValues()"></div></div><div class="col-lg-2"><div class="form-group"> <label for="gst_value">GST Value</label> <input type="text" name="gst_value[]" id="gst_value" class="form-control" onkeyup="getValues()" readonly></div></div><div class="col-lg-2"><div class="form-group"> <label for="total_amount">Total Amount</label> <input type="text" name="total_amount[]" id="total_amount" class="form-control" onkeyup="getValues()" readonly></div></div><div class="col-lg-2 remove"><div class="form-group" id="remove"><br> <button class="btn btn-danger remove">Remove</button></div><br></div></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_field+' groups are allowed.');
		}
    });
   
    $(wrap).on("click",".remove", function(f){ //user click on remove text
        f.preventDefault(); 
		$(this).parent('.newappend').remove(); y--;
    });
});
</script>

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
			
           $(wrapper).append('<div class="col-lg-12 fieldVendor append"><div class="col-lg-2"><div class="form-group"> <label for="work">Work</label> <input type="text" name="work[]" id="work" class="form-control"></div></div><div class="col-lg-2"><div class="form-group"> <label for="vendor_uom">UOM</label> <select name="vendor_uom[]" id="vendor_uom" class="form-control"><option value="">Select Unit</option><option value="Nos">Nos</option><option value="Set">Set</option><option value="Mtr">Mtr</option><option value="Kg">Kg</option> </select></div></div><div class="col-lg-1"><div class="form-group"> <label for="vendor_qty">Quantity</label> <input type="text" name="vendor_qty[]" id="vendor_qty" class="form-control" onkeyup="getCal()"></div></div><div class="col-lg-2"><div class="form-group"> <label for="vendor_rate">Rate</label> <input type="text" name="vendor_rate[]" id="vendor_rate" class="form-control" onkeyup="getCal()"></div></div><div class="col-lg-2"><div class="form-group"> <label for="vendor_total">Total</label> <input type="text" name="vendor_total[]" id="vendor_total" class="form-control" readonly></div></div><div class="col-lg-1 remove_field"><br><button class="btn btn-danger remove_field">Remove</button></div></div>'); //add input box
		  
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
	$(document).ready(function() { 
	  startclock ();
	})
</script>
	<?php 
		$eq = "SELECT * FROM `prj_bill_material` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `project_name` ASC";
		$efq=mysqli_query($con,$eq); 
	?>

 <script>
	// Form Validation
	$(document).ready(function(){
		
	$("#bomsbmt").click(function(){
		
	var project_name = $("#project_name").val();
	var material_name = $("#material_name").val();
	var spec = $("#spec").val();
	var qty = $("#qty").val();
	var per_pc = $("#per_pc").val();
	var total_pc = $("#total_pc").val();
	var gst_percent = $("#gst_percent").val();
	var gst_value = $("#gst_value").val();
	var total_amount = $("#total_amount").val();
	var work = $("#work").val();
	var vendor_uom = $("#vendor_uom").val();
	var vendor_qty = $("#vendor_qty").val();
	var vendor_rate = $("#vendor_rate").val();
	var vendor_total = $("#vendor_total").val();
	var profit = $("#profit").val();

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if( project_name ==''){
	$('#project_name').css("border","2px solid #ec1313");
	alert("Select Project Name");
	$('#project_name').focus();
	return false;
	}
	else if( material_name ==''){
	$('#project_name').css("border","1px solid #D3D3D3");

	$('#material_name').css("border","2px solid #ec1313");
	alert("Select Material Name");
	$('#material_name').focus();
	return false;
	}
	else if( spec ==''){
	$('#project_name,#material_name').css("border","1px solid #D3D3D3");

	$('#spec').css("border","2px solid #ec1313");
	alert("Add Specification");
	$('#spec').focus();
	return false;
	}
	else if( qty ==''){
	$('#project_name,#material_name,#spec').css("border","1px solid #D3D3D3");

	$('#qty').css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$('#qty').focus();
	return false;
	}
	else if( per_pc ==''){
	$('#project_name,#material_name,#spec,#qty').css("border","1px solid #D3D3D3");

	$('#per_pc').css("border","2px solid #ec1313");
	alert("Enter Basic Amount");
	$('#per_pc').focus();
	return false;
	}
	else if( total_pc ==''){
	$('#project_name,#material_name,#spec,#qty,#per_pc').css("border","1px solid #D3D3D3");

	$('#total_pc').css("border","2px solid #ec1313");
	alert("Enter Total Basic Amount");
	$('#total_pc').focus();
	return false;
	}
	else if( gst_percent ==''){
	$('#project_name,#material_name,#spec,#qty,#per_pc,#total_pc').css("border","1px solid #D3D3D3");

	$('#gst_percent').css("border","2px solid #ec1313");
	alert("Enter GST %");
	$('#gst_percent').focus();
	return false;
	}
	else if( gst_value ==''){
	$('#project_name,#material_name,#spec,#qty,#per_pc,#total_pc,#gst_percent').css("border","1px solid #D3D3D3");

	$('#gst_value').css("border","2px solid #ec1313");
	alert("Enter GST Value");
	$('#gst_value').focus();
	return false;
	}
	else if( total_amount ==''){
	$('#project_name,#material_name,#spec,#qty,#per_pc,#total_pc,#gst_percent,#gst_value').css("border","1px solid #D3D3D3");

	$('#total_amount').css("border","2px solid #ec1313");
	alert("Enter Total Amount");
	$('#total_amount').focus();
	return false;
	}
	else if( work ==''){
	$('#project_name,#material_name,#spec,#qty,#per_pc,#total_pc,#gst_percent,#gst_value,#total_amount').css("border","1px solid #D3D3D3");

	$('#work').css("border","2px solid #ec1313");
	alert("Enter Vendor Work");
	$('#work').focus();
	return false;
	}
	else if( vendor_uom ==''){
	$('#project_name,#material_name,#spec,#qty,#per_pc,#total_pc,#gst_percent,#gst_value,#total_amount,#work').css("border","1px solid #D3D3D3");

	$('#vendor_uom').css("border","2px solid #ec1313");
	alert("Enter Vendor Unit Of Measurement");
	$('#vendor_uom').focus();
	return false;
	}
	else if( vendor_qty ==''){
	$('#project_name,#material_name,#spec,#qty,#per_pc,#total_pc,#gst_percent,#gst_value,#total_amount,#work,#vendor_uom').css("border","1px solid #D3D3D3");

	$('#vendor_qty').css("border","2px solid #ec1313");
	alert("Enter Vendor Quantity");
	$('#vendor_qty').focus();
	return false;
	}
	else if( vendor_rate ==''){
	$('#project_name,#material_name,#spec,#qty,#per_pc,#total_pc,#gst_percent,#gst_value,#total_amount,#work,#vendor_uom,#vendor_qty').css("border","1px solid #D3D3D3");

	$('#vendor_rate').css("border","2px solid #ec1313");
	alert("Enter Vendor Rate");
	$('#vendor_rate').focus();
	return false;
	}
	else if( vendor_total ==''){
	$('#project_name,#material_name,#spec,#qty,#per_pc,#total_pc,#gst_percent,#gst_value,#total_amount,#work,#vendor_uom,#vendor_qty,#vendor_rate').css("border","1px solid #D3D3D3");

	$('#vendor_total').css("border","2px solid #ec1313");
	alert("Enter Vendor Total Amount");
	$('#vendor_total').focus();
	return false;
	}
	else if( profit ==''){
	$('#project_name,#material_name,#spec,#qty,#per_pc,#total_pc,#gst_percent,#gst_value,#total_amount,#work,#vendor_uom,#vendor_qty,#vendor_rate,#vendor_total').css("border","1px solid #D3D3D3");

	$('#profit').css("border","2px solid #ec1313");
	alert("Enter Profit");
	$('#profit').focus();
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
            	<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the BOM.</span><br><br><br>
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">
                        	Bill Of Material	
                        </h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->

                <span>
                	<?php 
						if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>"; }
					?>
				</span>
                <div class="row">
                <!-- Body Starts Here -->

                <span style="float:right;">
					<button onClick='javascript:location.href="view_bill_material.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

			<form name="form" method="post" class="forms-sample">
				<fieldset>
					<div class="col-lg-12">
	                    <div class="col-lg-6">
	                    	<?php
								$sel = "SELECT * from prj_project WHERE status= '1' ";
								$res = mysqli_query($con,$sel);

									
								$new = "SELECT project_name FROM prj_order";
								$ress = mysqli_query($con,$new);
								$rows = mysqli_fetch_assoc($ress) 

							?>

							<div class="form-group">
		                      <label for="project_name">Project Name</label>
							  	<select name="project_name" id="project_name" class="form-control">
							  		<option value="">Select Project</option>
									 <?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['pname'] ."'>" . $row['pname']."</option>";
									} ?>
								</select>
		                    </div>
						</div>
					</div>
				</fieldset>

				<fieldset>
					<legend><h6><b>Material Info</b></h6></legend>
					<div class="col-lg-12 fieldGroup">
						<div class="col-lg-3">
							<?php
								$sel = "SELECT * from prj_material WHERE status= '1'";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
								<label for="material_name">Material Name</label>
								<select name="material_name[]" id="material_name" class="form-control">
							  		<option value="">Select Material Name</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['material_name'] ."'>" . $row['material_name']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="specs">Spec</label>
								<input type="text" name="spec[]" id="spec" class="form-control">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="unit">UOM</label>
								<select name="uom[]" id="uom" class="form-control">
									<option value="">Select Unit</option>
									<option value="Nos">Nos</option>
									<option value="Set">Set</option>
									<option value="Mtr">Mtr</option>
									<option value="Kg">Kg</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="qty">Quantity</label>
								<input type="number" name="qty[]" id="qty" class="form-control" onkeyup="getValues()">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="per_pc">Basic Amount Pr Pc</label>
								<input type="text" name="per_pc[]" id="per_pc" class="form-control" onkeyup="getValues()">
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="total_pc">Total Basic Amount</label>
								<input type="text" name="total_pc[]" id="total_pc" class="form-control" readonly onkeyup="getValues()">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="gst_percent">GST %</label>
								<input type="text" name="gst_percent[]" id="gst_percent" class="form-control" onkeyup="getValues()">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="gst_value">GST Value</label>
								<input type="text" name="gst_value[]" id="gst_value" class="form-control" readonly onkeyup="getValues()">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="total_amount">Total Amount</label>
								<input type="text" name="total_amount[]" id="total_amount" class="form-control" readonly>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group" id="add"><br>
								<button id="addrem" class="btn btn-primary add">Add</button>
							</div><br>
						</div>
					</div>
				</fieldset>

				<fieldset>
					<legend><h6><b>Vendor Work</b></h6></legend>
					<div class="col-lg-12 fieldVendor">
						<div class="col-lg-2">
							<div class="form-group">
								<label for="work">Work</label>
								<input type="text" name="work[]" id="work" class="form-control">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="vendor_uom">UOM</label>
								<select name="vendor_uom[]" id="vendor_uom" class="form-control">
									<option value="">Select Unit</option>
									<option value="Nos">Nos</option>
									<option value="Set">Set</option>
									<option value="Mtr">Mtr</option>
									<option value="Kg">Kg</option>
								</select>
							</div>
						</div>
						<div class="col-lg-1">
							<div class="form-group">
								<label for="vendor_qty">Quantity</label>
								<input type="text" name="vendor_qty[]" id="vendor_qty" class="form-control" onkeyup="getCal()">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="vendor_rate">Rate</label>
								<input type="text" name="vendor_rate[]" id="vendor_rate" class="form-control" onkeyup="getCal()">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="vendor_total">Total</label>
								<input type="text" name="vendor_total[]" id="vendor_total" class="form-control" readonly>
							</div>
						</div>
						<div class="col-lg-1">
							<div class="form-group" id="addv"><br>
								<button id="addrem" class="btn btn-primary addv">Add</button>
							</div><br>
						</div>
					</div>

					<div class="col-lg-2" style="float: right;">
							<div class="form-group">
								<label for="profit">Profit %</label>
								<input type="text" name="profit" id="profit" class="form-control">
							</div>
						</div>
				</fieldset>

				<fieldset>
					<legend><h6><b>Other Details</b></h6></legend>
					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>Site Misc Transport Cost</h5>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="site_transport_percent">Percent</label>
								<input type="text" name="site_transport_percent" id="site_transport_percent" class="form-control">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="site_transport_amount">Amount</label>
								<input type="text" name="site_transport_amount" id="site_transport_amount" class="form-control" readonly>
							</div>
						</div>
					</div><br><br><br><br>

					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>Dept Comission</h5>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="dept_comision_percent">Percent</label>
								<input type="text" name="dept_comision_percent" id="dept_comision_percent" class="form-control">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="dept_comision_amount">Amount</label>
								<input type="text" name="dept_comision_amount" id="dept_comision_amount" class="form-control" readonly>
							</div>
						</div>
					</div><br><br><br><br>

					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>TDS IT</h5>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="tds_it_percent">Percent</label>
								<input type="text" name="tds_it_percent" id="tds_it_percent" class="form-control">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="tds_it_amount">Amount</label>
								<input type="text" name="tds_it_amount" id="tds_it_amount" class="form-control" readonly>
							</div>
						</div>
					</div><br><br><br><br>

					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>GST</h5>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="gst_percent_other">Percent</label>
								<input type="text" name="gst_percent_other" id="gst_percent_other" class="form-control">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="gst_amount">Amount</label>
								<input type="text" name="gst_amount" id="gst_amount" class="form-control" readonly>
							</div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>Management Exp</h5>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="management_exp_percent">Percent</label>
								<input type="text" name="management_exp_percent" id="management_exp_percent" class="form-control">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="management_exp_amount">Amount</label>
								<input type="text" name="management_exp_amount" id="management_exp_amount" class="form-control" readonly>
							</div>
						</div>
					</div><br><br><br><br>
					
					<div class="col-lg-12">
						<div class="col-lg-6"><br>
							<h5>Security Deposit</h5>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="security_deposit_percent">Percent</label>
								<input type="text" name="security_deposit_percent" id="security_deposit_percent" class="form-control">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="security_deposit_amount">Amount</label>
								<input type="text" name="security_deposit_amount" id="security_deposit_amount" class="form-control" readonly>
							</div>
						</div>
					</div><br><br><br><br>

					<div class="col-lg-12"><br>
						<div class="col-lg-3">
							<?php
								$sel = "SELECT x.unit_cost,y.unique_id FROM `prj_order_details` x, `prj_order` y WHERE x.`unique_id` = y.`unique_id` AND x.status='1'";
								$unit = mysqli_query($con,$sel); 
								$row = mysqli_fetch_object($unit);
							?>
							<label for="unit_cost">Total Bill Amount</label>
							<input type="text" name="unit_cost" id="unit_cost" value="<?php echo $row->unit_cost;?>" readonly class="form-control">
						</div><br>
						<div class="col-lg-9"><br><br>
							<input type="submit" name="bomsbmt" id="bomsbmt" value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
						</div>
					</div>
				</fieldset>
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

        <!-- <script src="../js/project_bom.js"></script> -->

       

        <!-- <script>
        	
			$(document).ready(function(){
			  	$("#addrem").click(function(event){
			    	event.preventDefault();
			  	});
			});
        </script> -->

        <script>
        	var netamt = 0;
			function getValues()
				{
			        var qty = 0;
			        var rate = 0;
					var total_pc=0;
					var gst_percent=0;
					var gst_value=0;
			        var obj = document.getElementsByTagName("input");
			        for(var i=0; i<obj.length; i++)
			        {
			         if(obj[i].name == "qty[]"){var qty = obj[i].value;}
			         if(obj[i].name == "per_pc[]"){var rate = obj[i].value;}
					 if(obj[i].name == "total_pc[]")
					 	{
					 		if(qty > 0 && rate > 0) {

					 			obj[i].value = (qty*rate).toFixed(2);netamt+=eval((obj[i].value*1));
					 			var total_pc = obj[i].value;
					 		}
			          		else {

			          			obj[i].value = 0;netamt+=(obj[i].value*1);
			          		}
					 	}
					 if(obj[i].name == "gst_percent[]"){var gst_percent= obj[i].value;}
					 if(obj[i].name == "gst_value[]")
					 	{
					 		if(total_pc > 0 && gst_percent > 0) {

					 			obj[i].value = ((total_pc*gst_percent)/100).toFixed(2);netamt+=eval((obj[i].value*1));
					 			var gst_value = obj[i].value;
					 		}
			          		else {
			          			obj[i].value = 0;netamt+=(obj[i].value*1);
			          		}
					 	}
			         if(obj[i].name == "total_amount[]")
			         {
					  if(total_pc > 0 && gst_value > 0) {
					  	obj[i].value =((qty*rate)+((qty*rate)*gst_percent/100)).toFixed(2);netamt+=eval((obj[i].value*1));
					  }
			          else {
			          	obj[i].value = 0;netamt+=(obj[i].value*1);
			          }
			        }
			    }
			        
			        netamt=0;
			    }

			    function getCal()
				{
			        var qty = 0;
			        var rate = 0;
			        var obj = document.getElementsByTagName("input");
			        for(var i=0; i<obj.length; i++)
			        {
			         if(obj[i].name == "vendor_qty[]"){var qty = obj[i].value;}
			         if(obj[i].name == "vendor_rate[]"){var rate = obj[i].value;}
					 if(obj[i].name == "vendor_total[]")
					 	{
					 		if(qty > 0 && rate > 0) {

					 			obj[i].value = (qty*rate).toFixed(2);netamt+=eval((obj[i].value*1));
					 			
					 		}
			          		else {

			          			obj[i].value = 0;netamt+=(obj[i].value*1);
			          		}
					 	}
					 
			    }
			        
			        netamt=0;
			    }
        </script>

        <script>
        	$('#site_transport_percent').keyup(function() {
			    var a = $('#unit_cost').val();
			    var b = $(this).val();
			    // var c = $('gst_percent').val();
			    $('#site_transport_amount').val((b*a)/100);
			});
			$('#dept_comision_percent').keyup(function() {
			    var a = $('#unit_cost').val();
			    var b = $(this).val();
			    // var c = $('gst_percent').val();
			    $('#dept_comision_amount').val((b*a)/100);
			});
			$('#tds_it_percent').keyup(function() {
			    var a = $('#unit_cost').val();
			    var b = $(this).val();
			    // var c = $('gst_percent').val();
			    $('#tds_it_amount').val((b*a)/100);
			});
			$('#gst_percent_other').keyup(function() {
			    var a = $('#unit_cost').val();
			    var b = $(this).val();
			    // var c = $('gst_percent').val();
			    $('#gst_amount').val((b*a)/100);
			});
			$('#management_exp_percent').keyup(function() {
			    var a = $('#unit_cost').val();
			    var b = $(this).val();
			    // var c = $('gst_percent').val();
			    $('#management_exp_amount').val((b*a)/100);
			});
			$('#security_deposit_percent').keyup(function() {
			    var a = $('#unit_cost').val();
			    var b = $(this).val();
			    // var c = $('gst_percent').val();
			    $('#security_deposit_amount').val((b*a)/100);
			});
        </script>

    </body>
</html>
