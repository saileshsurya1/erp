<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['mrnsbmt'])) // Add query
{
$project_id = mysqli_real_escape_string($con,$_POST['project_name']);
$po_no = $_POST['po_no'];
$created_on = date('Y-m-d H:i:s');
$random = rand(100000,999999);

	$query = "INSERT INTO `prj_material_receive` (`project_id`, `po_no`, `unique_id`, `created_on`, `status`) VALUES ('$project_id', '$po_no', '$random' ,'$created_on', '1')";

	$sql = mysqli_query($con , $query);

	if($sql){

		$mname = count($_POST['item']);
	//	echo $mname;
		for ($i=0; $i < $mname; $i++) {

			$item = $_POST['item'][$i];
			$disp_qty = $_POST['disp_qty'][$i];
			$rcv_qty = $_POST['rcv_qty'][$i];
			$diff = $_POST['diff'][$i];
			$reason = $_POST['reason'][$i];
			$quality = $_POST['quality'][$i];
			$delivery = $_POST['delivery'][$i];
			$warranty = pathinfo($_FILES["warranty_docs"]["name"][$i], PATHINFO_EXTENSION);

		    $wa_id = time().rand(10000,99999).'.'.$warranty;
		    $faupl = move_uploaded_file($_FILES["warranty_docs"]["tmp_name"][$i], 'uploads/warranty_document/'.$wa_id);

			// $file_name = $_FILES['warranty_docs']['name'][$i];
			// $faupl = move_uploaded_file($_FILES["warranty_docs"]["tmp_name"][$i], 'uploads/warranty_document/'.$file_name);

			$newin = mysqli_query($con, "INSERT INTO `prj_material_receive_details` (`item`, `disp_qty`, `rcv_qty`, `diff`, `reason`, `quality`, `delivery`, `warranty_doc`, `unique_id`, `status`, `created_on`) VALUES ('$item', '$disp_qty', '$rcv_qty', '$diff', '$reason', '$quality', '$delivery', '$wa_id', '$random', '1', '$created_on') ");
		}
	}

   	 	if ($sql) {
			$msg="Materials Receive Added Successfully.";
			//header( "refresh:3;url=view_dispatch.php" );
		}

}
?>

<?php
if(isset($_POST['updissbmt'])) // Add query
{
	
	$delete1 = mysqli_query($con, "DELETE FROM `prj_dispatch` WHERE `unique_id` = '$_GET[id]'");
	$delete2 = mysqli_query($con, "DELETE FROM `prj_dispatch_item` WHERE `unique_id` = '$_GET[id]'");

	$project_id = mysqli_real_escape_string($con,$_POST['project_name']);
	$po_no = $_POST['po_no'];
	$created_on = date('Y-m-d H:i:s');
	$random = $_POST['uniid'];

	$query = "INSERT INTO `prj_dispatch` (`project_id`, `po_no`, `unique_id`, `created_on`, `status`) VALUES ('$project_id', '$po_no', '$random' ,'$created_on', '1')";

	$sql = mysqli_query($con , $query);

	if($sql){

		$sitemname = count($_POST['item']);
		for ($i=0; $i < $sitemname; $i++) { 

			$item = $_POST['item'][$i];
			$qty = $_POST['qty'][$i];
			$weight = $_POST['weight'][$i];
			$vehicleno = $_POST['vehicleno'][$i];
			$driver_name = $_POST['driver_name'][$i];
			$dl_no = $_POST['dl_no'][$i];
			$validity = $_POST['validity'][$i];
			$veh_ins = $_POST['veh_ins'][$i];
			$permit = $_POST['permit'][$i];
			$transport = $_POST['transport'][$i];
			$route = $_POST['route'][$i];
			$distance = $_POST['distance'][$i];
			$delivery = $_POST['delivery'][$i];

			$newin = mysqli_query($con, "INSERT INTO `prj_dispatch_item` (`item`, `qty`, `weight`, `vehicleno`, `driver_name`, `dl_no`, `validity`, `veh_ins`, `permit`, `transport`, `route`, `distance`, `delivery`, `unique_id`, `status`, `created_on`) VALUES ('$item', '$qty', '$weight', '$vehicleno', '$driver_name', '$dl_no', '$validity', '$veh_ins', '$permit', '$transport', '$route', '$distance', '$delivery', '$random', '1', '$created_on') ");
		}
	}

   	 	if ($sql) {
			$msg="Dispatch Details Updated Successfully.";
			header( "refresh:3;url=view_dispatch.php" );
		}

}
?>

<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetchupd = mysqli_query($con,"SELECT x.*,y.* FROM `prj_order` x, `prj_order_details` y WHERE x.`unique_id`=$id AND x.unique_id = y.unique_id");
$rowupd = mysqli_fetch_array($fetchupd);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Materials Receive :" ;} ?> : Suryam Group</title>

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
<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>

<!-- <script>
   $(function () {
    $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
  });
</script> -->

<script>
/* function copydata(){

	//	$("#order_no").val() = $("#pono").val();
	//	$("#order_no").value = '788';
	document.getElementById("order_no").value = document.getElementById("pono").value ;

} */

</script>

<script>
	// Form Validation
	$(document).ready(function(){

		$("#pono").keyup(function(){
			$b = $("#pono").val();
			$("#order_no").val($b);
		});


	$("#tsksbmt").click(function(){
		
	var pono = $("#pono").val();
	var loa_date = $("#loa_date").val();
	var award_value = $("#award_value").val();
	var received_date = $("#received_date").val();
	var duration = $("#duration").val();
	var close_date = $("#close_date").val();
	var client_name = $("#client_name").val();
	var project_name = $("#project_name").val();
	var client_mail = $("#client_mail").val();
	var client_contact = $("#client_contact").val();
	var client_gst = $("#client_gst").val();
	var client_pan = $("#client_pan").val();
	var client_address = $("#client_address").val();
	var billing_details = $("#billing_details").val();
	var order_no = $("#order_no").val();
	var sp_name = $("#sp_name").val();
	var dist = $("#dist").val();
	//var block = $("#block").val();
	var qty = $("#qty").val();
	var unit_cost = $("#unit_cost").val();

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if( pono ==''){
	$('#pono').css("border","2px solid #ec1313");
	alert("Select LOA/PO No");
	$('#pono').focus();
	return false;
	}
	else if( loa_date ==''){
	$('#pono').css("border","1px solid #D3D3D3");

	$('#loa_date').css("border","2px solid #ec1313");
	alert("Enter LOA Date");
	$('#loa_date').focus();
	return false;
	}
	else if( award_value ==''){
	$('#pono,#loa_date').css("border","1px solid #D3D3D3");

	$('#award_value').css("border","2px solid #ec1313");
	alert("Enter Award Value");
	$('#award_value').focus();
	return false;
	}
	else if( received_date ==''){
	$('#pono,#loa_date,#award_value').css("border","1px solid #D3D3D3");

	$('#received_date').css("border","2px solid #ec1313");
	alert("Enter Received Date");
	$('#received_date').focus();
	return false;
	}
	else if( duration ==''){
	$('#pono,#loa_date,#award_value,#received_date').css("border","1px solid #D3D3D3");

	$('#duration').css("border","2px solid #ec1313");
	alert("Enter Duration");
	$('#duration').focus();
	return false;
	}
	else if( close_date ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration').css("border","1px solid #D3D3D3");

	$('#close_date').css("border","2px solid #ec1313");
	alert("Enter Closure Date");
	$('#close_date').focus();
	return false;
	}
	else if( client_name ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date').css("border","1px solid #D3D3D3");

	$('#client_name').css("border","2px solid #ec1313");
	alert("Enter Client Name");
	$('#client_name').focus();
	return false;
	}
	else if( project_name ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name').css("border","1px solid #D3D3D3");

	$('#project_name').css("border","2px solid #ec1313");
	alert("Enter Project Name");
	$('#project_name').focus();
	return false;
	}
	else if( client_mail ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name').css("border","1px solid #D3D3D3");

	$('#client_mail').css("border","2px solid #ec1313");
	alert("Enter Client Mail ID");
	$('#client_mail').focus();
	return false;
	}
	else if( client_contact ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail').css("border","1px solid #D3D3D3");

	$('#client_contact').css("border","2px solid #ec1313");
	alert("Enter Client Contact");
	$('#client_contact').focus();
	return false;
	}
	else if( client_address ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact,#client_gst,#client_pan').css("border","1px solid #D3D3D3");

	$('#client_address').css("border","2px solid #ec1313");
	alert("Enter Client Address");
	$('#client_address').focus();
	return false;
	}
	else if( billing_details ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact,#client_gst,#client_pan,#client_address').css("border","1px solid #D3D3D3");

	$('#billing_details').css("border","2px solid #ec1313");
	alert("Enter Billing Details");
	$('#billing_details').focus();
	return false;
	}
	else if( order_no ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact,#client_gst,#client_pan,#client_address,#billing_details').css("border","1px solid #D3D3D3");

	$('#order_no').css("border","2px solid #ec1313");
	alert("Enter Order No");
	$('#order_no').focus();
	return false;
	}
	else if( sp_name ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact,#client_gst,#client_pan,#client_address,#billing_details,#order_no').css("border","1px solid #D3D3D3");

	$('#sp_name').css("border","2px solid #ec1313");
	alert("Enter Order Name");
	$('#sp_name').focus();
	return false;
	}
	else if( dist ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact,#client_gst,#client_pan,#client_address,#billing_details,#order_no,#sp_name').css("border","1px solid #D3D3D3");

	$('#dist').css("border","2px solid #ec1313");
	alert("Enter District");
	$('#dist').focus();
	return false;
	}
	// else if( block ==''){
	// $('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact,#client_gst,#client_pan,#client_address,#billing_details,#order_no,#sp_name,#dist').css("border","1px solid #D3D3D3");

	// $('#block').css("border","2px solid #ec1313");
	// alert("Enter Block");
	// $('#block').focus();
	// return false;
	// }
	else if( qty ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact,#client_gst,#client_pan,#client_address,#billing_details,#order_no,#sp_name,#dist,#block').css("border","1px solid #D3D3D3");

	$('#qty').css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$('#qty').focus();
	return false;
	}
	else if( unit_cost ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact,#client_gst,#client_pan,#client_address,#billing_details,#order_no,#sp_name,#dist,#block,#qty').css("border","1px solid #D3D3D3");

	$('#unit_cost').css("border","2px solid #ec1313");
	alert("Enter Unit Cost");
	$('#unit_cost').focus();
	return false;
	}
	else {
		return true;
	}

	});
	});

</script>

<script>
		    $(document).ready(function() {
		      $("#sp_name").change(function() { 
		        var project_id = $("#project_name").val();
		        var sp_name = $("#sp_name").val();
		        if(project_id != "") {
		          $.ajax({
		           url:"getpo.php", 
		            data:{p_id:project_id,sp_id:sp_name},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#po").html(resp);
		            }
		          });
		        } else {
		          $("#po").html("<p>NO RECORDS FOUND</p>");
		        }
		      });
		    });
		</script>
		<script>
		    $(document).ready(function() {
		      $("#sp_name").change(function() { 
		        var project_id = $("project_name").val();
		        var sp_name = $("#sp_name").val();
		        if(project_id != "") {
		          $.ajax({
		           url:"getitem.php", 
		            data:{p_id:project_id,sp_id:sp_name},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#item").html(resp);
		            }
		          });
		        }
		      });
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      $("#project_name").change(function() { 
		        var p_id = $(this).val();
		        if(p_id != "") {
		          $.ajax({
		            url:"getsp.php",
		            data:{prid:p_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#sp_name").html(resp);
		            }
		          });
		        } else {
		          $("#sp_name").html("<option value=''>------- Select --------</option>");
		        }
		      });
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      $("#sp_name").change(function() { 
		        var project_id = $("#project_name").val();
		        var sp_name = $("#sp_name").val();
		        if(project_id != "") {
		          $.ajax({
		           url:"getdispatch.php", 
		            data:{p_id:project_id,sp_id:sp_name},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#dis").html(resp);
		            }
		          });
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Material Receive :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the materials receive form.</span>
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
					<button onClick='javascript:location.href="view_mrn.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				<fieldset> 
					<legend><h5><b>Material Receive Details:</b></h5></legend>

					<div class="col-lg-12">
						<div class="col-lg-4">
	                    	<?php
								$sel = "SELECT DISTINCT y.pname,y.id from `prj_order` x, `prj_project` y WHERE x.project_name = y.id AND x.status= '1'";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
								<label for="project_id">Project Name</label>
								<select name="project_name" id="project_name" class="form-control" <?php if(isset($_GET['id'])) { echo "readonly"; } ?>>
									<?php
										if(isset($_GET['id'])) { // Only for Update Purpose
										$idp = $_GET['id'];
										$unitprj=mysqli_query($con,"SELECT x.*,y.pname, y.id as prid FROM `prj_material_receive` x, `prj_project` y WHERE x.`unique_id` = $idp AND x.project_id = y.id AND x.`status`='1' ORDER BY `pname` ASC");
										$getunitprj = mysqli_fetch_object($unitprj);

										echo '<option value="'. $getunitprj->prid . '">' . $getunitprj->pname .'</option>';
										}
									?>

									<?php
										if(!isset($_GET['id'])) { ?>
							  		<option value="">Select Project Name</option>
									<?php while ($row = mysqli_fetch_array($res)) { 
										 echo "<option value='" . $row['id'] ."'>" . $row['pname']."</option>";
									} ?>
								<?php } ?>
								</select>
							</div>
						</div>
						<div class="col-lg-4">
							<?php
								$sel = "SELECT * from prj_subproject";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
								<label for="sp_name">Sub Project Name</label>
								<select name="sp_name" id="sp_name" class="form-control">
									<?php
										if(isset($_GET['id'])) { // Only for Update Purpose
										$idp = $_GET['id'];
										$unitor=mysqli_query($con,"SELECT x.*,y.* FROM `prj_order` x, `prj_subproject` y, `prj_order_details` z WHERE x.`id` = $idp AND x.unique_id = z.unique_id AND z.sp_name = y.id AND z.`status`='1'");
										$getunitor = mysqli_fetch_object($unitor);

										echo '<option value="'. $getunitor->id. '">' . $getunitor->spname .'</option>';
										}
									?>
									<option value="">---------------</option>
									
								</select>
							</div>
						</div>
						<div class="col-lg-4" id="po">
							<?php if(isset($_GET['id'])){ 
								$uid = $_GET['id'];
								$sel = "SELECT * from `prj_material_receive` WHERE unique_id = $uid AND status= '1'";
								$res = mysqli_query($con,$sel); 
								$fetdes = mysqli_fetch_object($res); 
							?>
								<label for="po_no">PO No</label>
								<input type="text" name="po_no" id="po_no" value="<?php echo $fetdes->po_no; ?>" class="form-control" readonly>
							<?php } ?>
						</div>
					</div>
					<br><br><br><br><br>

                    <div class="fieldOrder">
                    	<?php if(!isset($_GET['id'])){ ?>
                    	<div class="dis" id="dis">
						    
						</div>
						<?php } ?>
                    </div>

                    <?php if(isset($_GET['id'])){ 	

								$disp_id = $_GET['id'];
								$disp_add = mysqli_query($con, "SELECT * FROM `prj_material_receive_details` WHERE `unique_id` = $disp_id AND `status`='1' ");
								$m = 1;
								$cntplan = mysqli_num_rows($disp_add);
							}

							if (isset($_GET['id'])){for ($i=0; $i<$cntplan; $i++) {

								$fetchdisp = mysqli_fetch_object($disp_add);
							?>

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
			        for(var k=0; k<obj.length; k++)
			        {
			         if(obj[k].name == "disp_qty[]"){var qty = obj[k].value;}
			         if(obj[k].name == "rcv_qty[]"){var rate = obj[k].value;}
					 if(obj[k].name == "diff[]")
					 	{
					 		if(qty > 0 && rate > 0) {

					 			obj[k].value = (qty-rate).toFixed(2);netamt+=eval((obj[k].value*1));
					 			var vendor_total = obj[k].value;
					 		}
			          		else {

			          			obj[k].value = 0;netamt+=(obj[k].value*1);
			          		}
					 	}
			    	}
			        
			        netamt=0;
			    }
        </script>

                    <div class="col-lg-12" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;">
					    	<div class="col-lg-3">
								<div class="form-group">
									<label for="item">Item Name</label>
									<input type="text" name="item[]" id="item" class="form-control" value="<?php echo $fetchdisp->item; ?>" readonly>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="disp_qty">Dispatch Qty</label>
									<input type="text" name="disp_qty[]" id="disp_qty" class="form-control" value="<?php echo $fetchdisp->disp_qty; ?>" readonly>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="rcv_qty">Received Qty</label>
									<input type="text" name="rcv_qty[]" id="rcv_qty" class="form-control" onkeyup="getValues()" value="<?php echo $fetchdisp->rcv_qty; ?>">
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="diff">Difference</label>
									<input type="text" name="diff[]" id="diff" class="form-control" value="<?php echo $fetchdisp->diff; ?>">
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="reason">Reason for Diff</label>
									<input type="text" name="reason[]" id="reason" class="form-control" value="<?php echo $fetchdisp->reason; ?>">
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="quality">Quality Issue</label>
									<input type="text" name="quality[]" id="quality" class="form-control" value="<?php echo $fetchdisp->quality; ?>">
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="delivery">Late Delivery</label>
									<div class="input-group date" id="datetimepicker1<?php echo $j; ?>">
										<input type="text" class="form-control" name="delivery[]" id="delivery" required value="<?php echo $fetchdisp->delivery; ?>">
										<span class="input-group-addon">
									        <span class="glyphicon glyphicon-calendar"></span>
									    </span>
								    </div>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="warranty_doc">Warranty Doc</label>
									<input type="file" name="warranty_docs[]" id="warranty_docs" class="form-control"><?php echo $fetchdisp->warranty_doc; ?>
								</div>
							</div>
					    </div>
					<?php } } ?>
				</fieldset>

				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "upmrnsbmt";} else{echo "mrnsbmt";}?>" id="dissbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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

<!-- <script>
	$(document).ready(function(){
  $("#addDays").click(function(event){
    event.preventDefault();
  });
});
</script>  -->

    </body>
</html>
