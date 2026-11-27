<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php

if(isset($_POST['tsksbmt'])) // Add query

{
	$orgn_name = $_POST['orgn_name'];
	$pono = mysqli_real_escape_string($con,$_POST['pono']);
	$loa_date = $_POST['loa_date'];
	$unit_cost = $_POST['unit_cost'];
	$award_value = $_POST['award_value'];
	$received_date = $_POST['received_date'];
	$duration = $_POST['duration'];
	$close_date = $_POST['close_date'];
	$client_name = $_POST['client_name'];
	$project_name = $_POST['project_name'];
	$client_mail = $_POST['client_mail'];
	$client_contact = $_POST['client_contact'];
	$client_gst = $_POST['client_gst'];
	$client_pan = $_POST['client_pan'];
	$client_address = $_POST['client_address'];
	$billing_details = $_POST['billing_details'];

	if(isset($_POST['loa_files'])){
		$loa_doc = pathinfo($_FILES['loa_files']['name'], PATHINFO_FILENAME); // Returns Filename without extention	
		$new_doc = pathinfo($_FILES['loa_files']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
		$loa_file = $loa_doc.'-'.time().'.'.$new_doc;
		move_uploaded_file($_FILES["loa_files"]["tmp_name"], 'uploads/loa_wo_doc/'.$loa_file);
	}else{
		$loa_file = '';
	}

	$created_on = date('Y-m-d H:i:s');
	$random = date("Ymdhis");

	$query = "INSERT INTO `prj_order` (`orgn_name`,`pono`, `loa_date`, `unit_cost`, `award_value`, `received_date`, `duration`, `close_date`, `client_name`, `project_name`, `client_mail`, `client_contact`,`client_gst`,`client_pan`,`client_address`,`billing_details`, `loa_file`, `unique_id`, `created_on`, `status`) VALUES ('$orgn_name', '$pono', '$loa_date', '$unit_cost', '$award_value', '$received_date', '$duration', '$close_date', '$client_name', '$project_name', '$client_mail', '$client_contact','$client_gst' ,'$client_pan' , '$client_address' , '$billing_details' , '$loa_file', '$random' ,'$created_on', '1')";


	$sql = mysqli_query($con , $query);

if($sql){

	$sp_name = $_POST['sp_name'];
	$sid = $_POST['sid'];

    $new_query = "INSERT INTO `prj_order_details` (`sp_name`, `sid`, `unique_id`, `status`, `created_on`) VALUES ('$sp_name', '$sid', '$random', '1', '$created_on')";


   	$new_sql = mysqli_query($con, $new_query);


		$blk = count($_POST['bid']);

		for ($i=0; $i < $blk; $i++) { 

			$did = $_POST['did'][$i];
			$bid = $_POST['bid'][$i];
			$gid = $_POST['gid'][$i];
			$vid = $_POST['vid'][$i];
			$habitatname = mysqli_real_escape_string($con,$_POST['habitatname'][$i]);
			$qty = $_POST['qty'][$i];
			

			$newin = mysqli_query($con, "INSERT INTO `prj_order_add` (`did`, `bid`, `gid`, `vid`, `habitatname`, `qty`, `unique_id`, `status`, `created_on`) VALUES ('$did', '$bid', '$gid', '$vid', '$habitatname', '$qty', '$random', '1', '$created_on') ");

		}

	}	

   	 	if ($sql) {
			$msg="Order Details Added Successfully.";
			//header( "refresh:3;url=view_orders.php" );
		}else{
			$msg = "Order Details Already Exist.";
		}

}

?>

<?php

if(isset($_POST['uptsksbmt'])) // Add query

{

	$randoms = $_POST['uniid'];
	$delete2 = mysqli_query($con, "DELETE FROM `prj_order_details` WHERE `unique_id` = $randoms");
	$delete3 = mysqli_query($con, "DELETE FROM `prj_order_add` WHERE `unique_id` = $randoms");
	$idnew = $_GET['id'];
	$orgn_name = $_POST['orgn_name'];
	$pono = mysqli_real_escape_string($con,$_POST['pono']);
	$loa_date = $_POST['loa_date'];
	$unit_cost = $_POST['unit_cost'];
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
	$created_on = date('Y-m-d H:i:s');

	if($_POST['upd_loa']!='' && $_FILES['loa_files']['name']== FALSE) {
      $loa_files = $_POST['upd_loa']; // old value
    }
    
    else if(isset($_POST['loa_files'])){
		$loa_doc = pathinfo($_FILES['loa_files']['name'], PATHINFO_FILENAME); // Returns Filename without extention	
		$new_doc = pathinfo($_FILES['loa_files']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
		$loa_files = $loa_doc.'-'.time().'.'.$new_doc;
		move_uploaded_file($_FILES["loa_files"]["tmp_name"], 'uploads/loa_wo_doc/'.$loa_file);
	}else{
		$loa_files = '';
	}




	$query = "UPDATE `prj_order` SET `orgn_name` = '$orgn_name', `pono`='$pono', `loa_date`='$loa_date', `unit_cost` = '$unit_cost', `award_value`='$award_value',`received_date`='$received_date', `duration`='$duration', `close_date`='$close_date', `client_name`='$client_name', `project_name`='$project_name', `client_mail`='$client_mail', `client_contact`='$client_contact', `client_gst`='$client_gst', `client_pan`='$client_pan', `client_address`='$client_address', `billing_details`='$billing_details', `loa_file` = '$loa_files', `unique_id`='$randoms', `created_on`='$created_on', `status`='1' WHERE id='$idnew' ";


	$sql = mysqli_query($con , $query);



	if($sql){

		
		$sp_name = $_POST['sp_name'];
		$sid = $_POST['sid'];
		
    	$new_query = "INSERT INTO `prj_order_details` (`sp_name`, `sid`, `unique_id`, `status`, `created_on`) VALUES ('$sp_name', '$sid', '$randoms', '1', '$created_on')";

   		$new_sql = mysqli_query($con, $new_query);


		$blk = count($_POST['bid']);

		for ($i=0; $i < $blk; $i++) {

			$did = $_POST['did'][$i]; 
			$bid = $_POST['bid'][$i];
			$gid = $_POST['gid'][$i];
			$vid = $_POST['vid'][$i];
			$habitatname = $_POST['habitatname'][$i];
			$qty = $_POST['qty'][$i];

			$newin = mysqli_query($con, "INSERT INTO `prj_order_add` (`did`, `bid`, `gid`, `vid`, `habitatname`, `qty`, `unique_id`, `status`, `created_on`) VALUES ('$did', '$bid', '$gid', '$vid', '$habitatname', '$qty', '$randoms', '1', '$created_on') ");

		}
	}


   	 	if ($sql) {
			$msg="Order Details Updated Successfully.";
			//header( "refresh:3;url=view_orders.php" );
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
				<title>
					<?php if(isset($_GET['id'])) { echo "Update Order Receipt :"; } else { echo "Order Receipt :" ;} ?> : Suryam Group</title>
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
					label {
						text-align: center;
					}
					
					.glyphicon {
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
						startclock();
					})
				</script>

				<script>
				  	$(document).ready(function () {
				      	$('#client_name,#project_name,#sid').selectize({
				          sortField: 'text'
				      	});
				  	});
				</script>
				<script>
					/* function copydata(){



          	//	$("#order_no").val() = $("#pono").val();

          	//	$("#order_no").value = '788';

          	document.getElementById("order_no").value = document.getElementById("pono").value ;



          } */
				</script>
				<script>
					// Form Validation
					$(document).ready(function() {
						
						$("#tsksbmt").click(function() {
							var pono = $("#pono").val();
							var loa_date = $("#loa_date").val();
							//var award_value = $("#award_value").val();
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
							//var order_no = $("#order_no").val();
							var sp_name = $("#sp_name").val();
							var sid = $("#sid").val();
							//var block = $("#block").val();
							//var qty = $("#qty").val();
							//var unit_cost = $("#unit_cost").val();
							//sDate = new Date(sdate); // For validating which date is greater than.
							//cDate = new Date(cdate); // For validating which date is greater than.
							// Checking for Blank Fields.
							if (pono == '') {
								$('#pono').css("border", "2px solid #ec1313");
								alert("Select LOA/PO No");
								$('#pono').focus();
								return false;
							} else if (loa_date == '') {
								$('#pono').css("border", "1px solid #D3D3D3");
								$('#loa_date').css("border", "2px solid #ec1313");
								alert("Enter LOA Date");
								$('#loa_date').focus();
								return false;
							} else if (received_date == '') {
								$('#pono,#loa_date').css("border", "1px solid #D3D3D3");
								$('#received_date').css("border", "2px solid #ec1313");
								alert("Enter Received Date");
								$('#received_date').focus();
								return false;
							} else if (duration == '') {
								$('#pono,#loa_date,#received_date').css("border", "1px solid #D3D3D3");
								$('#duration').css("border", "2px solid #ec1313");
								alert("Enter Duration");
								$('#duration').focus();
								return false;
							} else if (close_date == '') {
								$('#pono,#loa_date,#received_date,#duration').css("border", "1px solid #D3D3D3");
								$('#close_date').css("border", "2px solid #ec1313");
								alert("Enter Closure Date");
								$('#close_date').focus();
								return false;
							} else if (project_name == '') {
								$('#pono,#loa_date,#received_date,#duration,#close_date').css("border", "1px solid #D3D3D3");
								$('#project_name').css("border", "2px solid #ec1313");
								alert("Enter Project Name");
								$('#project_name').focus();
								return false;

							}	else if (sp_name == '') {
								$('#pono,#loa_date,#received_date,#duration,#close_date,#project_name').css("border", "1px solid #D3D3D3");
								$('#sp_name').css("border", "2px solid #ec1313");
								alert("Enter Project Name");
								$('#sp_name').focus();
								return false;

							} else if (client_name == '') {
								$('#pono,#loa_date,#received_date,#duration,#close_date,#project_name,#sp_name').css("border",
									"1px solid #D3D3D3");
								$('#client_name').css("border", "2px solid #ec1313");
								alert("Enter Client Name");
								$('#client_name').focus();
								return false;
							} else if (client_mail == '') {
								$('#pono,#loa_date,#received_date,#duration,#close_date,#project_name,#sp_name,#client_name').css(
									"border", "1px solid #D3D3D3");
								$('#client_mail').css("border", "2px solid #ec1313");
								alert("Enter Client Mail ID");
								$('#client_mail').focus();
								return false;
							} else if (client_contact == '') {
								$(
									'#pono,#loa_date,#received_date,#duration,#close_date,#project_name,#sp_name,#client_name,#client_mail'
								).css("border", "1px solid #D3D3D3");
								$('#client_contact').css("border", "2px solid #ec1313");
								alert("Enter Client Contact");
								$('#client_contact').focus();
								return false;
							} else if (client_address == '') {
								$(
									'#pono,#loa_date,#received_date,#duration,#close_date,#project_name,#sp_name,#client_name,#client_mail,#client_contact,#client_gst,#client_pan'
								).css("border", "1px solid #D3D3D3");
								$('#client_address').css("border", "2px solid #ec1313");
								alert("Enter Client Address");
								$('#client_address').focus();
								return false;
							} else if (billing_details == '') {
								$(
									'#pono,#loa_date,#received_date,#duration,#close_date,#project_name,#sp_name,#client_name,#client_mail,#client_contact,#client_gst,#client_pan,#client_address'
								).css("border", "1px solid #D3D3D3");
								$('#billing_details').css("border", "2px solid #ec1313");
								alert("Enter Billing Details");
								$('#billing_details').focus();
								return false;
							} else if (sid == '') {
								$(
									'#pono,#loa_date,#received_date,#duration,#close_date,#project_name,#sp_name,#client_name,#client_mail,#client_contact,#client_gst,#client_pan,#client_address,#billing_details'
								).css("border", "1px solid #D3D3D3");
								$('#dist').css("border", "2px solid #ec1313");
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
							 else {
								return true;
							}
						});
					});
				</script>
				<script>
					$(document).ready(function() {
						$("#sid").change(function() {
							var state_id = $(this).val();
							if (state_id != "") {
								$.ajax({
									url: "get_districts.php",
									data: {
										s_id: state_id
									},
									type: 'POST',
									success: function(response) {
										var resp = $.trim(response);
										$("#did").html(resp);
									}
								});
							} else {
								$("#did").html("<option value=''>------- Select --------</option>");
							}
						});
					});
				</script>
				<script>
					$(document).ready(function() {
						$("#did").change(function() {
							var district_id = $(this).val();
							if (district_id != "") {
								$.ajax({
									url: "get_blocks.php",
									data: {
										d_id: district_id
									},
									type: 'POST',
									success: function(response) {
										var resp = $.trim(response);
										$("#bid").html(resp);
									}
								});
							} else {
								$("#bid").html("<option value=''>------- Select --------</option>");
							}
						});
					});
				</script>
				<script>
					$(document).ready(function() {
						$("#bid").change(function() {
							var gp_id = $(this).val();
							if (gp_id != "") {
								$.ajax({
									url: "get_gpanchayat.php",
									data: {
										g_id: gp_id
									},
									type: 'POST',
									success: function(response) {
										var resp = $.trim(response);
										$("#gid").html(resp);
									}
								});
							} else {
								$("#gid").html("<option value=''>------- Select --------</option>");
							}
						});
					});
				</script>
				<script>
					$(document).ready(function() {
						$("#gid").change(function() {
							var vi_id = $(this).val();
							if (vi_id != "") {
								$.ajax({
									url: "getvil.php",
									data: {
										v_id: vi_id
									},
									type: 'POST',
									success: function(response) {
										var resp = $.trim(response);
										$("#vid").html(resp);
									}
								});
							} else {
								$("#vid").html("<option value=''>------- Select --------</option>");
							}
						});
					});
				</script>
				<script>
					$(document).ready(function() {
						$("#project_name").change(function() {
							var p_id = $(this).val();
							if (p_id != "") {
								$.ajax({
									url: "getsp.php",
									data: {
										prid: p_id
									},
									type: 'POST',
									success: function(response) {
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
						$("[id='mntc_cost']").each(function() {
							$(".unitadd").keyup(function() {
								var qty = $("[id='qty']").val();
								var rate = $("[id='unit_cost']").val();
								var mnt = $("[id='mntc_cost']").val();
								var mix = parseInt(qty * rate);
								var award = parseInt(mix) + parseInt(mnt);
								$("#total").val(award);
							});
						});
					});
				</script>

				<script>
					$(document).on("keyup", ".qtyunit", function() {
						var sum = 0;
						$(".qtyunit").each(function() {
							sum += +$(this).val();
						});
						$("#ttl_unt").val(sum);
						
					});
				</script>

				<script>
					$(document).on("keyup", ".qtyunit", function() {
						var ttl_unt = $("#ttl_unt").val();
						var unit_cost = $("#unit_cost").val();
						var multi = ttl_unt*unit_cost;
						$("#award_value").val(multi);
					});
				</script>
				<script>
					$(function() {
						$('#datetimepicker1,#datetimepicker2').datetimepicker({
							format: 'YYYY-MM-DD'
						});
					});
				</script>
				<script>
					function add() {
						var tt = document.getElementById('received_date').value;
						var dayst = parseInt(document.getElementById("duration").value);
						var newdate = new Date(tt);
						newdate.setDate(newdate.getDate() + dayst);
						var dd = newdate.getDate();
						//alert(dd);
						var mm = newdate.getMonth() + 1;
						var y = newdate.getFullYear();
						var someFormattedDate = y + '-' + mm + '-' + dd;
						document.getElementById('close_date').value = someFormattedDate;
					}
				</script>
				<script>
					$(document).ready(function() {
						var max_fields = 200; //Maximum input boxes allowed
						var wrapper = $(".fieldOrder"); //Fields wrapper
						var add_button = $(".add"); //Add button ID
						var x = 1; //initlal text box count
						var y = 10;
						$(add_button).click(function(e) { //on add input button click
							e.preventDefault();
							if (x < max_fields) { //max input box allowed
								x++; //text box increment
								$(wrapper).append(
									'<div class="col-lg-12 col-md-6 appends" style="margin-top:20px;"><div class="col-lg-2"> <div class="form-group"><select name="did[]" id="did' +
									y +
									'" class="form-control" required> <option value="">--Select State First--</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"><select name="bid[]" id="bid' +
									y +
									'" class="form-control" required> <option value="">--Select District First--</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"><select name="gid[]" id="gid' +
									y +
									'" class="form-control" required> <option value="">--Select Block First--</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"><select name="vid[]" id="vid' +
									y +
									'" class="form-control" required> <option value="">--Select Grama Panchayat First--</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"><input type="text" class="form-control" name="habitatname[]" id="habitatname" placeholder="Habitat Name" autocomplete="off"></div></div><div class="col-lg-1"><div class="form-group"><input type="text" class="form-control qtyunit" name="qty[]" id="qty' +
									y +
									'"></div></div><input type="hidden" name="total[]" id="total' + y +
									'" class="totaladd"><button id="remove_field" class="btn btn-danger btn-xs remove_field">X</button></div>'
								); //add input box
							} else {
								alert('Maximum ' + max_fields + ' groups are allowed.');
							}
							//GET DISTRICT
							$('#add').on('click', function() {
								var z = y - 1;
								//$("#sid").change(function() { 
								var state_id = $("#sid").val();
								if (state_id != "") {
									$.ajax({
										url: "get_districts.php",
										data: {
											s_id: state_id
										},
										type: 'POST',
										success: function(response) {
											var resp = $.trim(response);
											$("#did" + z).html(resp);
										}
									});
								}
								//});
							});
							//GET BLOCK
							$('#add').on('click', function() {
								var z = y - 1;
								$("#did" + z).change(function() {
									var district_id = $("#did" + z).val();
									if (district_id != "") {
										$.ajax({
											url: "get_blocks.php",
											data: {
												d_id: district_id
											},
											type: 'POST',
											success: function(response) {
												var resp = $.trim(response);
												$("#bid" + z).html(resp);
											}
										});
									}
								});
							});
							//GET GRAMPANCHAYAT
							$('#add').on('click', function() {
								var z = y - 1;
								$("#bid" + z).change(function() {
									var gp_id = $("#bid" + z).val();
									if (gp_id != "") {
										$.ajax({
											url: "get_gpanchayat.php",
											data: {
												g_id: gp_id
											},
											type: 'POST',
											success: function(response) {
												var resp = $.trim(response);
												$("#gid" + z).html(resp);
											}
										});
									}
								});
							});
							//GET VILLAGE
							$('#add').on('click', function() {
								var z = y - 1;
								$("#gid" + z).change(function() {
									var vi_id = $("#gid" + z).val();
									if (vi_id != "") {
										$.ajax({
											url: "getvil.php",
											data: {
												v_id: vi_id
											},
											type: 'POST',
											success: function(response) {
												var resp = $.trim(response);
												$("#vid" + z).html(resp);
											}
										});
									}
								});
							});
							//CALCULATE UNIT COST VALUE
							$('#add').on('click', function() {
								var z = y - 1;
								$(".unitadd").keyup(function() {
									var qty = $("#qty" + z).val();
									var rate = $("#unit_cost" + z).val();
									var mnt = $("#mntc_cost" + z).val();
									var mix = parseInt(qty * rate);
									var award = parseInt(mix) + parseInt(mnt);
									$("#total" + z).val(award);
								});
							});
							y++;
							r++;
						});
						$(wrapper).on("click", "#remove_field", function(e) { //user click on remove text
							e.preventDefault();
							var p_val = $(this).parent().find('.totaladd').val();
							//alert(p_val);
							var vala = $("#award_value").val() - p_val; //13
							$("#award_value").val(vala);
							$(this).parent('.appends').remove();
							x--;
						});
					});
				</script>

				<script>
					$(document).ready(function(){
						$("#client_name").change(function(){
							var clnt_nm = $(this).val();

							if(clnt_nm != "") {
					          $.ajax({
					            url:"get_client_details.php",
					            data:{clnt_name:clnt_nm},
					            type:'POST',
					            success:function(response) {
					              var resp = $.trim(response);
					              var str = resp;
						          var unit_id = str.split("*");
						          //alert(resp);

						          $("#client_mail").val(unit_id[0]);
						          $("#client_contact").val(unit_id[1]);
						          $("#client_gst").val(unit_id[2]);
						          $("#client_pan").val(unit_id[3]);
						          $("#client_address").text(unit_id[4]);
						          $("#billing_details").text(unit_id[5]);
					            }
					          });
					        }
						});
					});
				</script>

				<script>
					$(document).ready(function(){
						$("#sp_name").change(function(){
							var sp_name = $(this).val();
							var prj_nm = $("#project_name").val();
							if(sp_name != "") {
					          $.ajax({
					            url:"get_untcst_details.php",
					            data:{spj_nm:sp_name,pj_id:prj_nm},
					            type:'POST',
					            success:function(response) {
					              var resp = $.trim(response);

						          $("#unit_cost").val(resp);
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
						<?php require_once('../../menu.php'); // include Menu Portion ?> </nav>
					<div id="page-wrapper">
						<div class="row">
							<div class="col-lg-12">
								<h4 class="page-header">
								<?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Order Receipt :" ;} ?> </h4> 
								<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the order.</span>								
							</div>
							<!-- /.col-lg-12 -->
						</div>
						<!-- /.row -->
						<div class="row">
							<!-- Body Starts Here -->
							<!-- <span style="float:right;">

					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>

				</span> --><span style="float:right;">

					<button onClick='javascript:location.href="view_orders.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

				</span>
							<?php 

					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }

				?>
							<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
								<fieldset>
									<legend>
										<h5><b>Order Info:</b></h5>
									</legend>
									<div class="col-lg-12">
										<div class="col-lg-3">
											<?php
												$sel = "SELECT * from prj_organisation WHERE status= '1'";
												$res = mysqli_query($con,$sel); 
											?>
											<div class="form-group"> <label for="orgn_name">Organisation Name</label> 
												<select name="orgn_name" id="orgn_name" class="form-control">

											  		<?php
														if(isset($_GET['id'])) { // Only for Update Purpose
														$idp = $_GET['id'];
														$unitprj=mysqli_query($con,"SELECT y.`id`,y.`organisation` FROM `prj_order` x, `prj_organisation` y WHERE x.`id` = $idp AND x.`orgn_name` = y.id AND x.`status`='1'");
														$getunitprj = mysqli_fetch_object($unitprj);

														echo '<option value="'. $getunitprj->id . '">' . $getunitprj->organisation .'</option>';
														}
													?>

											  		<option value="">Select Organisation Name</option>

													<?php while ($row = mysqli_fetch_object($res)) { ?>
														<?php echo "<option value='" . $row->id ."'>" . $row->organisation."</option>";
													} ?>

												</select> 
											</div>
										</div>
										<div class="col-lg-3">
											<div class="form-group"> <label for="pono">LOA / PO No</label> <input type="text" class="form-control" name="pono" id="pono" value="<?php if(isset($_GET['id'])) { echo $rowupd['pono']; } ?>" onmouseout='return copydata();'> 
											</div>
										</div>
										<div class="col-lg-2">
											<div class="form-group"> <label for="loa_date">LOA Date</label>
												<div class='input-group date' id='datetimepicker2'> <input type="text" class="form-control" name="loa_date" id="loa_date" value="<?php if(isset($_GET['id'])) { echo $rowupd['loa_date']; } ?>">													<span class="input-group-addon">

	                          						<span class="glyphicon glyphicon-calendar"></span> </span>
												</div>
											</div>
										</div>
										<div class="col-lg-2">
											<div class="form-group"> <label for="received_date">Order Rcvd. Date</label>
												<div class='input-group date' id='datetimepicker1'> <input type="text" class="form-control" name="received_date" id="received_date" value="<?php if(isset($_GET['id'])) { echo $rowupd['received_date']; } ?>">													<span class="input-group-addon">

	                          						<span class="glyphicon glyphicon-calendar"></span> </span>
												</div>
											</div>
										</div>
										<div class="col-lg-2">
											<div class="form-group"> <label for="duration">Duration (in Days)</label> <input type="text" name="duration" id="duration" placeholder="Enter Duration Time" class="form-control" onkeyup="return add();" value="<?php if(isset($_GET['id'])) { echo $rowupd['duration']; } ?>">												
											</div>
										</div>
										<div class="col-lg-2">
											<div class="form-group"> <label for="close_date">Closure Date</label> <input type="text" class="form-control" name="close_date" id="close_date"
													readonly value="<?php if(isset($_GET['id'])) { echo $rowupd['close_date']; } ?>">
											</div>
										</div>
										<div class="col-lg-2">
											<div class="form-group"> <label for="award_value">Award Value</label> <input type="text" class="form-control award" name="award_value" id="award_value" readonly value="<?php if(isset($_GET['id'])) { echo $rowupd['award_value']; } ?>"> 
											</div>
										</div>
										
										<input type="hidden" name="prid" value="<?php if(isset($_GET['id'])) { echo $rowupd['orid']; } ?>"> 
										<div class="col-lg-3">
											<?php
												$sel = "SELECT * from prj_project WHERE status= '1' ORDER BY `pname` ASC";
												$res = mysqli_query($con,$sel); 
											?>
											<div class="form-group"> <label for="project_name">Project Name</label> 
												<select name="project_name" id="project_name" class="form-control">

											  		<?php
														if(isset($_GET['id'])) { // Only for Update Purpose
														$idp = $_GET['id'];
														$unitprj=mysqli_query($con,"SELECT x.*,y.pname FROM `prj_order` x, `prj_project` y WHERE x.`id` = $idp AND x.project_name = y.id AND x.`status`='1' ORDER BY `pname` ASC");
														$getunitprj = mysqli_fetch_object($unitprj);

														echo '<option value="'. $getunitprj->project_name . '">' . $getunitprj->pname .'</option>';
														}
													?>

											  		<option value="">Select Project Name</option>

													<?php while ($row = mysqli_fetch_array($res)) { ?>
														<?php echo "<option value='" . $row['id'] ."'>" . $row['pname']."</option>";
													} ?>

												</select> 
											</div>
										</div>

										<div class="col-lg-3">
											<?php
												$sel = "SELECT * from prj_subproject";	
												$res = mysqli_query($con,$sel); 
											?>
											<div class="form-group"> <label for="sp_name">Sub Project Name</label> 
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

										<div class="col-lg-2">
											<div class="form-group"> 
												<label for="unit_cost">Unit Cost</label> 
												<input type="text" class="form-control unitadd" name="unit_cost" id="unit_cost" value="<?php if(isset($_GET['id'])) { echo $rowupd['unit_cost']; } ?>" readonly> 
												<input type="hidden" name="ttl_unt" id="ttl_unt">
											</div>
										</div>
										
									</div>
									<div class="col-lg-12">
										<div class="col-lg-3">
											<div class="form-group"> <label for="loa_files">LOA/ WO Upload</label>
												<?php if (isset($_GET['id'])){ ?> <input type="text" class="form-control" name="upd_loa" id="upd_loa" value="<?php echo $rowupd['loa_file']; ?>" readonly>
												<?php } ?> <input type="file" name="loa_files" id="loa_files" class="form-control"> 
											</div>
										</div>
									</div>
									<div class="col-lg-12">
										<legend>
											<h5><b>Client Details:</b></h5>
										</legend>
										<div class="col-lg-3">
											<div class="form-group"> <label for="client_name">Client Name</label>
											<?php
												$sel_cust = "SELECT * from fin_customers WHERE group_subtype = '12' AND cust_status = '1' AND status= '1' ORDER BY `companynm` ASC";
												$res_cust = mysqli_query($con,$sel_cust); 
											?> 
												<select class="form-control" name="client_name" id="client_name">
													<?php
														if(isset($_GET['id'])) { // Only for Update Purpose
															$idp = $_GET['id'];
															$unitprj=mysqli_query($con,"SELECT x.*,y.`companynm` FROM `prj_order` x, `fin_customers` y WHERE x.`id` = $idp AND x.`client_name` = y.`id` AND x.`status`='1'");
															$getunitprj = mysqli_fetch_object($unitprj);
															echo '<option value="'. $getunitprj->client_name . '">' . $getunitprj->companynm .'</option>';
														}
													?>

											  		<option value="">Select Client Name</option>
													<?php while ($row_cust = mysqli_fetch_object($res_cust)) { ?>
														<?php echo "<option value='" . $row_cust->id ."'>" . $row_cust->companynm."</option>";
													} ?>
												</select>
												<!-- <input type="text" class="form-control" name="client_name" id="client_name" value="<?php if(isset($_GET['id'])) { echo $rowupd['client_name']; } ?>"> --> 
											</div>
										</div>
										<div class="col-lg-3">
											<div class="form-group"> <label for="client_mail">Client Mail id</label> <input type="email" class="form-control" name="client_mail" id="client_mail" value="<?php if(isset($_GET['id'])) { echo $rowupd['client_mail']; } ?>" readonly> 
											</div>
										</div>
										<div class="col-lg-3">
											<div class="form-group"> <label for="client_contact">Client Phone No</label> <input type="text" class="form-control" name="client_contact" id="client_contact" value="<?php if(isset($_GET['id'])) { echo $rowupd['client_contact']; } ?>" readonly>
											</div>
										</div>	
					
										<div class="col-lg-3">
											<div class="form-group"> <label for="client_gst">Client GSTIN No</label> <input type="text" name="client_gst" id="client_gst" class="form-control" value="<?php if(isset($_GET['id'])) { echo $rowupd['client_gst']; } ?>" readonly> 
											</div>
										</div>
									</div>
									<div class="col-lg-12">
										<div class="col-lg-3">
											<div class="form-group"> <label for="client_pan">Client PAN No</label> <input type="text" name="client_pan" id="client_pan" class="form-control" value="<?php if(isset($_GET['id'])) { echo $rowupd['client_pan']; } ?>" readonly> 
											</div>
										</div>
										<div class="col-lg-3">
											<div class="form-group"> <label for="client_address">Client Address</label> <textarea name="client_address" id="client_address" class="form-control" rows="3" style="resize: none;" readonly><?php if(isset($_GET['id'])) { echo $rowupd['client_address']; } ?></textarea> 
											</div>
										</div>
										<div class="col-lg-3">
											<div class="form-group"> <label for="billing_details">Billing Details</label> <textarea name="billing_details" id="billing_details" class="form-control" rows="3" style="resize: none;" readonly><?php if(isset($_GET['id'])) { echo $rowupd['billing_details']; } ?></textarea> 
											</div>
										</div>
									</div>
				<?php

					if(isset($_GET['id'])){
						$pri = $_GET['id'];
						$qry = mysqli_query($con,"SELECT `unique_id` FROM `prj_order` WHERE id = $pri AND status = '1' ");
						$ft = mysqli_fetch_object($qry); 
					}

					?> 
					<input type="hidden" name="uniid" id="uniid" value="<?php echo $ft->unique_id;  ?>">
							<legend>
								<h5><b>Order Details:</b></h5>
							</legend>
							<div class="col-lg-12 fieldGroup">
								<!-- <div class="col-lg-2">
									<div class="form-group"> <label for="order_no">Order No</label> 
										<input type="text" class="form-control" name="order_no" id="order_no" value="<?php if(isset($_GET['id'])) { echo $rowupd['order_no']; } ?>">	
									</div>
								</div> -->
								
								<div class="col-lg-3">
									<div class="form-group"> <label for="sname">State Name</label> <select name="sid" class="form-control" id="sid" required>

                                    <?php
                                    	if(isset($_GET['id'])) { // Only for Update Purpose
                                    		$prid = $_GET['id'];
                                    		$pnameqry=mysqli_query($con,"SELECT x.*, y.sname FROM `prj_order_details` x, `prj_state` y, `prj_order` z WHERE z.`id` = $prid AND x.unique_id= z.unique_id AND x.sid = y.id and x.`status`='1'");
                                    		$getpname = mysqli_fetch_object($pnameqry);
                                    		echo '<option value="'. $getpname->sid . '">' . $getpname->sname .'</option>';
                                    	}
                                    ?>	

                                    <option value="">--Select State--</option>

									<?php
										$prjqry = "SELECT * FROM `prj_state` where `status`='1' ORDER BY `sname` ASC"; 
										$fetprjqry=mysqli_query($con,$prjqry); 
										while ($getprj = mysqli_fetch_object($fetprjqry))
											{ 
												echo '<option value="'. $getprj->id . '">' . $getprj->sname .'</option>';
											}
									?>

								</select> </div>
								</div>
							</div>
							<div class="fieldOrder">
								<?php if(!isset($_GET['id'])){ ?>
								<div class="col-lg-12 col-md-6">
									<div class="col-lg-2">
										<div class="form-group"> <label for="distname">District Name</label> <select name="did[]" class="form-control" id="did" required>              

	                                    <option value="">--Select State First--</option>   

	                                </select> </div>
									</div>
									<div class="col-lg-2">
										<div class="form-group"> <label for="blockname">Block Name</label> <select name="bid[]" id="bid" class="form-control" required>

	                                    <option value="">--Select District First--</option>

	                                </select> </div>
									</div>
									<div class="col-lg-2">
										<div class="form-group"> <label for="gpname">Grama Panchayat</label> <select name="gid[]" id="gid" class="form-control" required>

	                                    <option value="">--Select Block First--</option>

	                                </select> </div>
									</div>
									<div class="col-lg-2">
										<div class="form-group"> <label for="villagename">Village Name</label> <select name="vid[]" id="vid" class="form-control" required>

	                                    <option value="">--Select Grama Panchayat First--</option>                      

	                                </select> </div>
									</div>
									<div class="col-lg-2">
										<div class="form-group"> <label for="habitatname">Habitat Name</label> <input type="text" class="form-control" name="habitatname[]" id="habitatname"
												value="<?php if(isset($_GET['id'])) { echo $rowupd['habitatname']; } ?>" placeholder="Habitat Name" autocomplete='off'>											</div>
									</div>
									<div class="col-lg-1">
										<div class="form-group"> <label for="qty">Qty</label> <input type="text" class="form-control qtyunit" name="qty[]" id="qty" value="<?php if(isset($_GET['id'])) { echo $rowupd['qty']; } ?>">											</div>
									</div>
									
									<!-- <div class="col-lg-2">
										<div class="form-group"> <label for="mntc_cost">Maintenance Cost</label> <input type="text" class="form-control unitadd" name="mntc_cost[]"
												id="mntc_cost" value="<?php if(isset($_GET['id'])) { echo $rowupd['mntc_cost']; }else{echo '0';} ?>"> </div>
									</div> -->
									<input type="hidden" name="total[]" id="total" class="totaladd">
									<div class="col-lg-1" style="margin-top: 25px;">
										<div class="form-group" id="add"> <button id="addrem" class="btn btn-xs btn-primary add">+</button> </div>
									</div>
								</div>
								<?php } ?>
								<?php if(isset($_GET['id'])){ ?>
								<div class="col-lg-2" style="margin-top: 25px;">
									<div class="form-group" id="add"> <button id="addrem" class="btn btn-xs btn-primary add">+</button> </div>
								</div>
								<?php	
									$plan_id = $_GET['id'];
									$plan_add = mysqli_query($con, "SELECT DISTINCT y.`unit_cost`, x.*,z.`blockname`,z.`id` as bid, a.`gpname`,a.`id` as gid, b.`villagename`, b.`id` as vid, c.`distname`, c.`id` as did FROM `prj_order_add` x, `prj_order` y, `prj_block` z, `prj_gpanchayat` a, `prj_village` b, `prj_district` c WHERE y.`id` = $plan_id AND x.`unique_id` = y.`unique_id` AND x.`bid` = z.`id` AND x.`gid` = a.`id` AND x.`vid` = b.`id` AND x.`did` = c.`id` AND x.`status` = '1' ");
									$m = 1;
									$cntplan = mysqli_num_rows($plan_add);
								}

								if (isset($_GET['id'])){for ($i=0; $i<$cntplan; $i++) {
									$fetchplan = mysqli_fetch_object($plan_add);
								?>
		<script>
			$(document).ready(function() {
				var qty = $("#qty<?php echo $i; ?>").val();
				var rate = $("#unit_cost<?php echo $i; ?>").val();
				var mnt = $("#mntc_cost<?php echo $i; ?>").val();
				var mix = parseInt(qty * rate);
				var award = parseInt(mix) + parseInt(mnt);
				$("#total<?php echo $i; ?>").val(award);
				//$("#mntc_cost<?php //echo $i; ?>").each(function(){
				//});
			});
		</script>
		<script>
			$(document).ready(function() {
				$(".unitadd").keyup(function() {
					var qty = $("#qty<?php echo $i; ?>").val();
					var rate = $("#unit_cost<?php echo $i; ?>").val();
					var mnt = $("#mntc_cost<?php echo $i; ?>").val();
					var mix = parseInt(qty * rate);
					var award = parseInt(mix) + parseInt(mnt);
					$("#total<?php echo $i; ?>").val(award);
				});
			});
		</script>
		<script>
			$(document).on("keyup", ".unitadd", function() {
				var sum = 0;
				$(".totaladd").each(function() {
					sum += +$(this).val();
				});
				$(".award").val(sum);
			});
		</script>
		<script>
			$(document).ready(function() {
				var max_fields = 200; //Maximum input boxes allowed
				var wrapper = $(".fieldOrder"); //Fields wrapper
				var add_button = $(".add"); //Add button ID
				var x = 1; //initlal text box count
				var y = 10;
				$(add_button).click(function(e) { //on add input button click
					e.preventDefault();
					if (x < max_fields) { //max input box allowed
						x++; //text box increment
						$(wrapper).append(
							'<div class="col-lg-12 col-md-6 append"><div class="col-lg-2"> <div class="form-group"><select name="did[]" id="did<?php echo $i; ?>" class="form-control" required> <option value="">--Select State First--</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"><select name="bid[]" id="bid<?php echo $i; ?>" class="form-control" required> <option value="">--Select District First--</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"><select name="gid[]" id="gid<?php echo $i; ?>" class="form-control" required> <option value="">--Select Block First--</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"><select name="vid[]" id="vid<?php echo $i; ?>" class="form-control" required> <option value="">--Select Grama Panchayat First--</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"><input type="text" class="form-control" name="habitatname[]" id="habitatname" placeholder="Habitat Name" autocomplete="off"></div></div><div class="col-lg-1"><div class="form-group"><input type="text" class="form-control qtyunit" name="qty[]" id="qty<?php echo $i; ?>"></div></div><input type="hidden" name="total[]" id="total<?php echo $i; ?>" class="totaladd"><button id="remove_field<?php echo $i; ?>" class="btn btn-danger btn-xs remove_field pull-right">X</button></div>'
						); //add input box
					} else {
						alert('Maximum ' + max_fields + ' groups are allowed.');
					}
					//GET DISTRICT
					$('#add').on('click', function() {
						var z = y - 1;
						//$("#sid").change(function() { 
						var state_id = $("#sid").val();
						if (state_id != "") {
							$.ajax({
								url: "get_districts.php",
								data: {
									s_id: state_id
								},
								type: 'POST',
								success: function(response) {
									var resp = $.trim(response);
									$("#did<?php echo $i; ?>").html(resp);
								}
							});
						}
						//});
					});
					//GET BLOCK
					$('#add').on('click', function() {
						var z = y - 1;
						$("#did<?php echo $i; ?>").change(function() {
							var district_id = $("#did<?php echo $i; ?>").val();
							if (district_id != "") {
								$.ajax({
									url: "get_blocks.php",
									data: {
										d_id: district_id
									},
									type: 'POST',
									success: function(response) {
										var resp = $.trim(response);
										$("#bid<?php echo $i; ?>").html(resp);
									}
								});
							}
						});
					});
					//GET GRAMPANCHAYAT
					$('#add').on('click', function() {
						var z = y - 1;
						$("#bid<?php echo $i; ?>").change(function() {
							var gp_id = $("#bid<?php echo $i; ?>").val();
							if (gp_id != "") {
								$.ajax({
									url: "get_gpanchayat.php",
									data: {
										g_id: gp_id
									},
									type: 'POST',
									success: function(response) {
										var resp = $.trim(response);
										$("#gid<?php echo $i; ?>").html(resp);
									}
								});
							}
						});
					});
					//GET VILLAGE
					$('#add').on('click', function() {
						var z = y - 1;
						$("#gid<?php echo $i; ?>").change(function() {
							var vi_id = $("#gid<?php echo $i; ?>").val();
							if (vi_id != "") {
								$.ajax({
									url: "getvil.php",
									data: {
										v_id: vi_id
									},
									type: 'POST',
									success: function(response) {
										var resp = $.trim(response);
										$("#vid<?php echo $i; ?>").html(resp);
									}
								});
							}
						});
					});
					//CALCULATE UNIT COST VALUE
					$('#add').on('click', function() {
						var z = y - 1;
						//$("#mntc_cost<?php //echo $i; ?>").each(function(){
						$(".unitadd").keyup(function() {
							var qty = $("#qty<?php echo $i; ?>").val();
							var rate = $("#unit_cost<?php echo $i; ?>").val();
							var mnt = $("#mntc_cost<?php echo $i; ?>").val();
							var mix = parseInt(qty * rate);
							var award = parseInt(mix) + parseInt(mnt);
							//var award = qty*rate;
							$("#total<?php echo $i; ?>").val(award);
						});
						//});
					});
					y++;
					r++;
				});
				$(wrapper).on("click", "#remove_field<?php echo $i; ?>", function(e) { //user click on remove text
					e.preventDefault();
					var p_val = $(this).parent().find('.totaladd').val();
					var vala = $("#award_value").val() - p_val; //13
					$("#award_value").val(vala);
					$(this).parent('.append').remove();
					x--;
				});
			});
		</script>
									<div class="col-lg-12 col-md-6 append">
										<div class="col-lg-2">
											<div class="form-group"> <label for="district">District Name</label> <select name="did[]" id="did" class="form-control" required>



	                                    <?php

	                                    if(isset($_GET['id'])) { // Only for Update Purpose



	                                    echo '<option value="'. $fetchplan->did . '">' . $fetchplan->distname .'</option>';

	                                    }

	                                    ?>

          

	                                </select> </div>
										</div>
										<div class="col-lg-2">
											<div class="form-group"> <label for="blockname">Block Name</label> <select name="bid[]" id="bid" class="form-control" required>



	                                    <?php

	                                    if(isset($_GET['id'])) { // Only for Update Purpose



	                                    echo '<option value="'. $fetchplan->bid . '">' . $fetchplan->blockname .'</option>';

	                                    }

	                                    ?>

          

	                                </select> </div>
										</div>
										<div class="col-lg-2">
											<div class="form-group"> <label for="gpname">Grama Panchayat</label> <select name="gid[]" id="gid" class="form-control" required>



	                                    <?php

	                                    if(isset($_GET['id'])) { // Only for Update Purpose



	                                    echo '<option value="'. $fetchplan->gid . '">' . $fetchplan->gpname .'</option>';

	                                    }

	                                    ?>

	                                                                    

	                                </select> </div>
										</div>
										<div class="col-lg-2">
											<div class="form-group"> <label for="villagename">Village Name</label> <select name="vid[]" id="vid" class="form-control" required>



	                                    <?php

	                                    if(isset($_GET['id'])) { // Only for Update Purpose



	                                    echo '<option value="'. $fetchplan->vid . '">' . $fetchplan->villagename .'</option>';

	                                    }

	                                    ?>

	                                                                   

	                                </select> </div>
										</div>
										<div class="col-lg-2">
											<div class="form-group"> <label for="habitatname">Habitat Name</label> <input type="text" class="form-control" name="habitatname[]" id="habitatname"
													value="<?php if(isset($_GET['id'])) { echo $fetchplan->habitatname; } ?>" placeholder="Habitat Name" autocomplete='off'>												</div>
										</div>
										<div class="col-lg-1">
											<div class="form-group"> <label for="qty">Qty</label> <input type="text" class="form-control qtyunit" name="qty[]" id="qty<?php echo $i; ?>" value="<?php if(isset($_GET['id'])) { echo $fetchplan->qty; } ?>">												</div>
										</div>
										
										<!-- <div class="col-lg-2">
											<div class="form-group"> <label for="mntc_cost">Maintenance Cost</label> <input type="text" class="form-control unitadd" name="mntc_cost[]"
													id="mntc_cost<?php echo $i; ?>" value="<?php if(isset($_GET['id'])) { echo $fetchplan->mntc_cost; } ?>"> </div>
										</div> --> <input type="hidden" name="total[]" id="total<?php echo $i; ?>" class="totaladd">
										<?php if($m>1) {?> <button id="remove_field<?php echo $i; ?>" class="btn btn-xs btn-danger" style="margin-top: 25px;">X</button>
										<?php } ?> </div>
									<?php $m++; } } ?> </div>
							</fieldset>
							<div class="col-lg-12"> <input type="submit" name="<?php if(isset($_GET['id'])){echo "uptsksbmt";} else{echo "tsksbmt";}?>" id="tsksbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;"> </div>
							</form>
							<p style="padding-top:20px;">&nbsp;</p>
							<!-- //Body Ends Here -->
					</div>
					<!-- /.row -->
				</div>
				<!-- /#page-wrapper -->
				<?php require_once('../../footer.php'); ?> </div>
				<!-- /#wrapper -->
				<!-- Metis Menu Plugin JavaScript -->
				<script src="../../js/metisMenu.min.js"></script>
				<!-- Custom Theme JavaScript -->
				<script src="../../js/startmin.js"></script>
				<!-- Check both the address same as billing_details -->
				<script>
					function setShippingDetails() {
						if ($("#checkadd").is(":checked")) {
							$('#shipping_details').val($('#billing_details').val());
							$('#shipping_details').attr('disabled', 'disabled');
						} else {
							$('#shipping_details').removeAttr('disabled');
						}
					}
					$('#checkadd').click(function() {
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
				<!-- <script>

			document.querySelector("#duration").addEventListener("keyup", function() {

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

		</script> -->
				<script>
					$(function() {
						$("#datepicker").datepicker({
							changeMonth: true,
							changeYear: true,
							yearRange: "-100:+0",
							dateFormat: "dd MM yy"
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