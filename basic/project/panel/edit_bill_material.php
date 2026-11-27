<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['upbomsbmt'])) // Add query
{
	
	$delete1 = mysqli_query($con, "DELETE FROM `prj_bill_material` WHERE `project_name` = '$_GET[id]'");
	$delete2 = mysqli_query($con, "DELETE FROM `prj_material_info` WHERE `project_id` = '$_GET[id]'");

	$id = $_GET['id'];
	$project_name = mysqli_real_escape_string($con,$_POST['project_name']);
	$site_name = $_POST['site_name'];
	
	$created_on = date('Y-m-d H:i:s');
	$random = rand(100,10000);

	$query = "INSERT INTO `prj_bill_material` (`project_name`, `site_name`, `created_on`, `status`, `unique_id`) VALUES ('$project_name', '$site_name', '$created_on', '1', '$random')";

	$sql = mysqli_query($con , $query);

	if ($sql) {

		$materials = count($_POST['material_name']);
		for($i=0; $i < $materials ; $i++) { 

			$part_no = $_POST['part_no'][$i];
			$wbs_no = $_POST['wbs_no'][$i];
	        $material_name = mysqli_real_escape_string($con, $_POST['material_name'][$i]);
	        $supplier = mysqli_real_escape_string($con, $_POST['supplier'][$i]);
			$uom = $_POST['uom'][$i];
			$qty = $_POST['qty'][$i];
			$per_pc =$_POST['per_pc'][$i];
			$total_pc = $_POST['total_pc'][$i];
			$gst_percent = $_POST['gst_percent'][$i];
			$gst_value = $_POST['gst_value'][$i];
			$total_amount = $_POST['total_amount'][$i];
			$sub_work = $_POST['sub_work'][$i];
			$consumption = $_POST['consumption'][$i];
			$tech_spec = $_POST['tech_spec'][$i];
			$tech_req = $_POST['tech_req'][$i];
			$process_time = $_POST['process_time'][$i];
			$process_time_to = $_POST['process_time_to'][$i];
			$transport_time = $_POST['transport_time'][$i];
			$file_name = $_FILES['tender_file']['name'][$i];
			
			$upl = move_uploaded_file($_FILES["tender_file"]["tmp_name"][$i], 'tender/'.$file_name);

			$new_query = "INSERT INTO `prj_material_info` (`material_name`, `site_name`, `supplier` , `uom`, `qty`, `per_pc`, `total_pc`, `gst_percent`, `gst_value`, `total_amount`, `project_id`, `unique_id`, `status`, `created_on`,`sub_work`,`consumption`,`tech_spec`,`tech_req`,`process_time`,`process_time_to`,`transport_time`,`tender_file`) VALUES ('$material_name', '$site_name', '$supplier' , '$uom', '$qty', '$per_pc', '$total_pc', '$gst_percent', '$gst_value', '$total_amount', '$id', '$random', '1', '$created_on','$sub_work','$consumption','$tech_spec','$tech_req','$process_time','$process_time_to','$transport_time','$file_name')"; 

	    	$new_sql = mysqli_query($con, $new_query);
		}
	}

	if ($sql) {
		$msg="BOM Details Updated Successfully.";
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

<script>
    $(document).ready(function() {
      $("[id='material_name']").change(function() { 
        var material_id = $(this).val();
        if(material_id != "") {
          $.ajax({
            url:"getuomnew.php",
            data:{m_id:material_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("[id='uom']").val(resp);
            }
          });
        }
      });
    });
</script>

<?php $sel = "SELECT * from prj_material WHERE status= '1'"; 
	$res = mysqli_query($con,$sel); 
?>
<?php
	$sels = "SELECT * from prj_supplier WHERE status= '1'";
	$ress = mysqli_query($con,$sels); 
?>
<?php
	$selt = "SELECT * from prj_manpower_tow WHERE status= '1'";
	$rest = mysqli_query($con,$selt); 
?>

<script>
	$(document).ready(function() {
    var max_field      = 10; //Maximum input boxes allowed
    var wrap         = $(".fieldNew"); //Fields wrapper
    var add_material      = $(".add"); //Add button ID
   
    var y = 1; //initlal text box count
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
           $(wrap).append('<div class="col-lg-12 fieldGroup newappend" style="margin-left: -13px;border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;"> <div class="col-lg-2"> <div class="form-group"> <label for="part_no">Part No</label> <input type="text" name="part_no[]" id="part_no" class="form-control"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="wbs_no">WBS No</label> <input type="text" name="wbs_no[]" id="wbs_no" class="form-control"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="material_name">Material Name</label> <select name="material_name[]" id="material_name" class="form-control"> <option value="">Select Material Name</option> <?php while ($row=mysqli_fetch_object($res)){echo '<option value="'.$row->id.'">' . $row->material_name .'</option>';}?> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="supplier">Supplier Name</label> <select name="supplier[]" id="supplier" class="form-control"> <option value="">Select Supplier Name</option> <?php while ($rows=mysqli_fetch_object($ress)){echo '<option value="'.$rows->id.'">' . $rows->supplier_name .'</option>';}?> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="unit">UOM</label> <input type="text" name="uom[]" id="uom" class="form-control"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="qty">Quantity</label> <input type="number" name="qty[]" id="qty" class="form-control" onkeyup="getValues()"> </div></div><div class="col-lg-3"> <div class="form-group"> <label for="per_pc">Basic Amount Per Unit</label> <input type="text" name="per_pc[]" id="per_pc" class="form-control" onkeyup="getValues()"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="total_pc">Total Basic Amount</label> <input type="text" name="total_pc[]" id="total_pc" class="form-control" readonly onkeyup="getValues()"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="gst_percent">GST %</label> <input type="text" name="gst_percent[]" id="gst_percent" class="form-control" onkeyup="getValues()"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="gst_value">GST Value</label> <input type="text" name="gst_value[]" id="gst_value" class="form-control" readonly onkeyup="getValues()"></div></div><div class="col-lg-3"> <div class="form-group"> <label for="total_amount">Total Amount</label> <input type="text" name="total_amount[]" id="total_amount" class="form-control" readonly> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="sub_work">Sub Work</label> <select name="sub_work[]" id="sub_work" class="form-control"> <option value="">Select Sub Work</option> <?php while ($rowt=mysqli_fetch_object($rest)){echo '<option value="'.$rowt->id.'">' . $rowt->type_of_work .'</option>';}?> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="consumption">Consumption</label> <select name="consumption[]" id="consumption" class="form-control"> <option value="">Select</option> <option value="Fixed">Fixed</option> <option value="Variable">Variable</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="tech_spec">Technical Specs</label> <input type="text" name="tech_spec[]" id="tech_spec" class="form-control"> </div></div><div class="col-lg-3"> <div class="form-group"> <label for="tender_file">File Attach From Tender Document</label> <input type="file" name="tender_file[]" id="tender_file" class="form-control-file"> </div></div><div class="col-lg-3"> <div class="form-group"> <label for="tech_req">Mandatory Technical Requirements</label> <input type="text" name="tech_req[]" id="tech_req" class="form-control"> </div></div><div class="col-lg-3"> <div class="form-group"> <label for="process_time">Order Processing Time</label> <input type="text" name="process_time[]" id="process_time" class="form-control" placeholder="in Days"> </div></div><div class="col-lg-4"> <div class="form-group"> <label for="process_time_to">Supplier Processing Time To Dispatch</label> <input type="text" name="process_time_to[]" id="process_time_to" class="form-control" placeholder="in Days"> </div></div><div class="col-lg-3"> <div class="form-group"> <label for="transport_time">Transportation Time</label> <input type="text" name="transport_time[]" id="transport_time" class="form-control" placeholder="in Days"> </div></div><div class="col-lg-2 remove"> <div class="form-group" id="remove"> <br><button id="addrem" class="btn btn-danger remove">Remove</button> </div></div></div>'); //add input box
		  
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
	  startclock ();
	})
</script>

 <script>
	// Form Validation
	$(document).ready(function(){
		
	$("#bomsbmt").click(function(){
		
	var project_name = $("#project_name").val();
	var site_name = $("#site_name").val();
	var material_name = $("#material_name").val();
	var spec = $("#tech_spec").val();
	var qty = $("#qty").val();
	var per_pc = $("#per_pc").val();
	var total_pc = $("#total_pc").val();
	var gst_percent = $("#gst_percent").val();
	var gst_value = $("#gst_value").val();
	var total_amount = $("#total_amount").val();
	var supplier = $("#supplier").val();
	var uom = $("#uom").val();
	var sub_work = $("#sub_work").val();
	var consumption = $("#consumption").val();
	var tender_file = $("#tender_file").val();
	var tech_req = $("#tech_req").val();

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if( project_name ==''){
	$('#project_name').css("border","2px solid #ec1313");
	alert("Select Project Name");
	$('#project_name').focus();
	return false;
	}
	else if( site_name ==''){
	$('#project_name').css("border","1px solid #D3D3D3");

	$('#site_name').css("border","2px solid #ec1313");
	alert("Select Site Name");
	$('#site_name').focus();
	return false;
	}
	else if( material_name ==''){
	$('#project_name,#site_name').css("border","1px solid #D3D3D3");

	$('#material_name').css("border","2px solid #ec1313");
	alert("Select Material Name");
	$('#material_name').focus();
	return false;
	}
	else if( supplier ==''){
	$('#project_name,#site_name,#material_name').css("border","1px solid #D3D3D3");

	$('#supplier').css("border","2px solid #ec1313");
	alert("Select Supplier Name");
	$('#supplier').focus();
	return false;
	}
	else if( uom ==''){
	$('#project_name,#site_name,#material_name,#supplier').css("border","1px solid #D3D3D3");

	$('#uom').css("border","2px solid #ec1313");
	alert("Select UOM");
	$('#uom').focus();
	return false;
	}
	else if( qty ==''){
	$('#project_name,#site_name,#material_name,#supplier,#uom').css("border","1px solid #D3D3D3");

	$('#qty').css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$('#qty').focus();
	return false;
	}
	else if( per_pc ==''){
	$('#project_name,#site_name,#material_name,#supplier,#uom,#qty').css("border","1px solid #D3D3D3");

	$('#per_pc').css("border","2px solid #ec1313");
	alert("Enter Basic Amount");
	$('#per_pc').focus();
	return false;
	}
	else if( total_pc ==''){
	$('#project_name,#site_name,#material_name,#supplier,#uom,#qty,#per_pc').css("border","1px solid #D3D3D3");

	$('#total_pc').css("border","2px solid #ec1313");
	alert("Enter Total Basic Amount");
	$('#total_pc').focus();
	return false;
	}
	else if( gst_percent ==''){
	$('#project_name,#site_name,#material_name,#supplier,#uom,#qty,#per_pc,#total_pc').css("border","1px solid #D3D3D3");

	$('#gst_percent').css("border","2px solid #ec1313");
	alert("Enter GST %");
	$('#gst_percent').focus();
	return false;
	}
	else if( gst_value ==''){
	$('#project_name,#site_name,#material_name,#supplier,#uom,#qty,#per_pc,#total_pc,#gst_percent').css("border","1px solid #D3D3D3");

	$('#gst_value').css("border","2px solid #ec1313");
	alert("Enter GST Value");
	$('#gst_value').focus();
	return false;
	}
	else if( total_amount ==''){
	$('#project_name,#site_name,#material_name,#supplier,#uom,#qty,#per_pc,#total_pc,#gst_percent,#gst_value').css("border","1px solid #D3D3D3");

	$('#total_amount').css("border","2px solid #ec1313");
	alert("Enter Total Amount");
	$('#total_amount').focus();
	return false;
	}
	else if( sub_work ==''){
	$('#project_name,#site_name,#material_name,#supplier,#uom,#qty,#per_pc,#total_pc,#gst_percent,#gst_value,#total_amount').css("border","1px solid #D3D3D3");

	$('#sub_work').css("border","2px solid #ec1313");
	alert("Enter Sub Work");
	$('#sub_work').focus();
	return false;
	}
	else if( consumption ==''){
	$('#project_name,#site_name,#material_name,#supplier,#uom,#qty,#per_pc,#total_pc,#gst_percent,#gst_value,#total_amount,#sub_work').css("border","1px solid #D3D3D3");

	$('#consumption').css("border","2px solid #ec1313");
	alert("Enter Consumption");
	$('#consumption').focus();
	return false;
	}
	else if( spec ==''){
	$('#project_name,#site_name,#material_name,#supplier,#uom,#qty,#per_pc,#total_pc,#gst_percent,#gst_value,#total_amount,#sub_work,#consumption').css("border","1px solid #D3D3D3");

	$('#tech_spec').css("border","2px solid #ec1313");
	alert("Add Specification");
	$('#tech_spec').focus();
	return false;
	}
	else if( tender_file ==''){
	$('#project_name,#site_name,#material_name,#supplier,#uom,#qty,#per_pc,#total_pc,#gst_percent,#gst_value,#total_amount,#sub_work,#consumption,#tech_spec').css("border","1px solid #D3D3D3");

	$('#tender_file').css("border","2px solid #ec1313");
	alert("Attach Tender file attachment");
	$('#tender_file').focus();
	return false;
	}
	else if( tech_req ==''){
	$('#project_name,#site_name,#material_name,#supplier,#uom,#qty,#per_pc,#total_pc,#gst_percent,#gst_value,#total_amount,#sub_work,#consumption,#tech_spec,#tender_file').css("border","1px solid #D3D3D3");

	$('#tech_req').css("border","2px solid #ec1313");
	alert("Mention Technical Requirements");
	$('#tech_req').focus();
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
					<button onClick='javascript:location.href="view_orders.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				<fieldset>
					<div class="col-lg-12">
	                    <div class="col-lg-4">
	                    	<?php
								$sel = "SELECT * from prj_project WHERE status= '1' ";
								$res = mysqli_query($con,$sel);

								$uni = $_GET['id'];	
								$new = "SELECT x.*, y.pname FROM `prj_order` x, `prj_project` y WHERE x.id = '$uni' AND x.project_name = y.id AND  x.status ='1' ";
								$ress = mysqli_query($con,$new);
								$rows = mysqli_fetch_assoc($ress); 

							?>

							<div class="form-group">
		                      <label for="project_name">Project Name</label>
							  	<select name="project_name" id="project_name" class="form-control" readonly>
							  		<?php echo "<option value='" . $rows['id'] ."'>" . $rows['pname']."</option>";
									?>
								</select>
		                    </div>
						</div>

						<div class="col-lg-4">
							<?php
								// $unit = $_GET['id'];	
								$newsite = "SELECT y.* FROM `prj_material_info` x, `prj_site_assign` y WHERE x.`project_id` = '$uni' AND x.`site_name` = y.`id` AND  x.`status` ='1' ";
								$ressite = mysqli_query($con,$newsite);
								$fetchsite = mysqli_fetch_object($ressite);
								 

							?>
							<div class="form-group">
		                      <label for="site_name">Site Name</label>
							  	<select name="site_name" id="site_name" class="form-control" readonly>
							  		<?php echo "<option value='" . $fetchsite->id ."'>" . $fetchsite->site_name."</option>";
									?>
								</select>
		                    </div>
						</div>
					</div>
				</fieldset>

				<?php 
							
	if (isset($_GET['id'])) { //COUNT SITE ASSIGN ROWS
		$ide = $_GET['id'];
		$fetch = mysqli_query($con,"SELECT x.*, y.`material_name` as `material_namee`, y.`id` as mid, z.`supplier_name`, z.`id` as `sid`, a.`type_of_work`, a.`id` as `subid` FROM `prj_material_info` x, `prj_material` y, `prj_supplier` z, `prj_manpower_tow` a WHERE x.`project_id` = $ide AND x.`material_name` = y.`id` AND x.`supplier` = z.`id` AND x.`sub_work` = a.`id` AND x.`status` = '1'");
											
												
		$cnt_rows = mysqli_num_rows($fetch);

	}

	if (isset($_GET['id'])){for ($i=0; $i<$cnt_rows; $i++) {	

		$fetchall = mysqli_fetch_object($fetch);						
?>

				<fieldset>
					<legend><h6><b>Material Info</b></h6></legend>
					<div class="col-lg-12 fieldGroup" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;">
						
						<div class="col-lg-2">
							<?php
								$sel = "SELECT * from prj_material WHERE status= '1'";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
								<label for="material_name">Material Name</label>
								<select name="material_name[]" id="material_name" class="form-control">
									<?php echo "<option value='" . $fetchall->mid ."'>" . $fetchall->material_namee."</option>";
									?>
							  		<option value="">Select Material Name</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['id'] ."'>" . $row['material_name']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<?php
								$sels = "SELECT * from prj_supplier WHERE status= '1'";
								$ress = mysqli_query($con,$sels); 
							?>
							<div class="form-group">
								<label for="supplier">Supplier Name</label>
								<select name="supplier[]" id="supplier" class="form-control">
									<?php echo "<option value='" . $fetchall->sid ."'>" . $fetchall->supplier_name."</option>";
									?>
							  		<option value="">Select Supplier Name</option>
									<?php while ($rows = mysqli_fetch_array($ress)) { ?>
										<?php echo "<option value='" . $rows['id'] ."'>" . $rows['supplier_name']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="unit">UOM</label>
								<input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $fetchall->uom;  ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="qty">Quantity</label>
								<input type="number" name="qty[]" id="qty" class="form-control" onkeyup="getValues()" value="<?php echo $fetchall->qty;  ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="per_pc">Basic Amount Per Unit</label>
								<input type="text" name="per_pc[]" id="per_pc" class="form-control" onkeyup="getValues()" value="<?php echo $fetchall->per_pc;  ?>">
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="total_pc">Total Basic Amount</label>
								<input type="text" name="total_pc[]" id="total_pc" class="form-control" readonly onkeyup="getValues()" value="<?php echo $fetchall->total_pc;  ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="gst_percent">GST %</label>
								<input type="text" name="gst_percent[]" id="gst_percent" class="form-control" onkeyup="getValues()" value="<?php echo $fetchall->gst_percent;  ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="gst_value">GST Value</label>
								<input type="text" name="gst_value[]" id="gst_value" class="form-control" readonly onkeyup="getValues()" value="<?php echo $fetchall->gst_value;  ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="total_amount">Total Amount</label>
								<input type="text" name="total_amount[]" id="total_amount" class="form-control" readonly value="<?php echo $fetchall->total_amount;  ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<?php
								$uni = $_GET['id'];	
								$rest = mysqli_query($con,"SELECT x.*, y.pname,z.type_of_work,z.id as sid FROM `prj_order` x, `prj_project` y, `prj_manpower_tow` z WHERE x.id = '$uni' AND x.project_name = y.id AND z.project_id = y.id AND z.status ='1' "); 
							?>
							<div class="form-group">
								<label for="sub_work">Sub Work</label>
								<select name="sub_work[]" id="sub_work" class="form-control">
									<?php echo "<option value='" . $fetchall->subid ."'>" . $fetchall->type_of_work."</option>";
									?>
							  		<option value="">Select Sub Work</option>
									<?php while ($rowt = mysqli_fetch_array($rest)) { ?>
										<?php echo "<option value='" . $rowt['sid'] ."'>" . $rowt['type_of_work']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="consumption">Consumption</label>
								<select name="consumption[]" id="consumption" class="form-control">
									<?php echo "<option value='" . $fetchall->consumption ."'>" . $fetchall->consumption."</option>";
									?>
									<option value="">Select</option>
									<option value="Fixed">Fixed</option>
									<option value="Variable">Variable</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="tech_spec">Technical Specs</label>
								<input type="text" name="tech_spec[]" id="tech_spec" class="form-control" value="<?php echo $fetchall->tech_spec;  ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="tender_file">File Attach From Tender Document</label>
								<input type="file" name="tender_file[]" id="tender_file" class="form-control-file"><?php echo $fetchall->tender_file; ?>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="tech_req">Mandatory Technical Requirements</label>
								<input type="text" name="tech_req[]" id="tech_req" class="form-control" value="<?php echo $fetchall->tech_req;  ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="process_time">Order Processing Time</label>
								<input type="text" name="process_time[]" id="process_time" class="form-control" placeholder="in Days" value="<?php echo $fetchall->process_time;  ?>">
								<!-- <span class="input-group-addon" id="basic-addon2">Days</span> -->
							</div>
						</div>
						<div class="col-lg-4">
							<div class="form-group">
								<label for="process_time_to">Supplier Processing Time To Dispatch</label>
								<input type="text" name="process_time_to[]" id="process_time_to" class="form-control" placeholder="in Days" value="<?php echo $fetchall->process_time_to;  ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="transport_time">Transportation Time</label>
								<input type="text" name="transport_time[]" id="transport_time" class="form-control" placeholder="in Days" value="<?php echo $fetchall->transport_time;  ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group" id="remove"><br>
								<button id="addrem" class="btn btn-danger remove">X</button>
							</div><br>
						</div>
					</div>

					<div class="col-lg-12 fieldNew"></div>
				</fieldset>

			<?php } }  ?>

				<!-- <fieldset>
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
						<div class="col-lg-3"><br>
							<?php
							$idp = $_GET['id'];
								$unity = "SELECT x.`unit_cost`,y.* FROM `prj_order_details` x, `prj_order` y WHERE x.`unique_id` = y.`unique_id` AND y.project_name = '$idp' AND x.status='1'";
								$unit = mysqli_query($con,$unity); 
								$rowunit = mysqli_fetch_object($unit);
							?>
							<label for="unit_cost">Total Bill Amount</label>
							<input type="text" name="unit_cost" id="unit_cost" value="<?php echo $rowunit->unit_cost;?>" readonly class="form-control">
						</div><br>
					</div>
				</fieldset> -->

				<div class="col-lg-12"><br><br>
					<input type="submit" name="upbomsbmt" id="upbomsbmt" value="UPDATE" class="btn btn-success mr-2" style="float:right;">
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
