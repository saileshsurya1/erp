<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['vendorsbmt'])) // Add query
{
$vendor_name = mysqli_real_escape_string($con,$_POST['vendor_name']);
$vendor_code = mysqli_real_escape_string($con,$_POST['vendor_code']);
$tin_no = mysqli_real_escape_string($con,$_POST['tin_no']);
$vendor_contact = mysqli_real_escape_string($con,$_POST['vendor_contact']);
$vendor_altno = mysqli_real_escape_string($con,$_POST['vendor_altno']);
$vendor_mail = mysqli_real_escape_string($con,$_POST['vendor_mail']);
$vendor_address = mysqli_real_escape_string($con,$_POST['vendor_address']);
$contact_name = mysqli_real_escape_string($con,$_POST['contact_name']);
$desgn = mysqli_real_escape_string($con,$_POST['desgn']);
$pin = mysqli_real_escape_string($con,$_POST['pin']);
$brnch_addrs = mysqli_real_escape_string($con,$_POST['brnch_addrs']);
$vendor_pan = $_POST['vendor_pan'];
$vendor_bank = mysqli_real_escape_string($con,$_POST['vendor_bank']);
$vendor_account = mysqli_real_escape_string($con,$_POST['vendor_account']);
$vendor_ifsc = $_POST['vendor_ifsc'];
$skilled_labour = $_POST['skilled_labour'];
$unskilled_labour = $_POST['unskilled_labour'];
$electrician = $_POST['electrician'];
$plumber = $_POST['plumber'];
$mason = $_POST['mason'];
$vendor_item = mysqli_real_escape_string($con,$_POST['vendor_item']);
$vendor_rate = $_POST['vendor_rate'];
$vendor_engaged = mysqli_real_escape_string($con,$_POST['vendor_engaged']);
$vendor_tnc = mysqli_real_escape_string($con,$_POST['vendor_tnc']);
$vendor_distance = mysqli_real_escape_string($con,$_POST['vendor_distance']);
$sup_remarks = mysqli_real_escape_string($con,$_POST['sup_remarks']);
$created_on = date('Y-m-d H:i:s');

	$query = "INSERT INTO `prj_vendor` (`vendor_name`, `vendor_code`, `tin_no`,`vendor_contact`, `vendor_altno`, `vendor_mail`, `vendor_address`, `contact_name`, `desgn`, `pin`, `brnch_addrs`, `vendor_pan`, `vendor_bank`, `vendor_account`, `vendor_ifsc`, `skilled_labour`, `unskilled_labour`, `electrician`, `plumber`, `mason`, `vendor_item`, `vendor_rate`,`vendor_engaged`,`vendor_tnc`,`vendor_distance`,`sup_remarks`, `created_on`, `status`) VALUES ('$vendor_name', '$vendor_code', '$tin_no','$vendor_contact', '$vendor_altno', '$vendor_mail', '$vendor_address', '$contact_name', '$desgn', '$pin', '$brnch_addrs', '$vendor_pan', '$vendor_bank', '$vendor_account', '$vendor_ifsc', '$skilled_labour', '$unskilled_labour', '$electrician', '$plumber', '$mason', '$vendor_item', '$vendor_rate','$vendor_engaged' ,'$vendor_tnc' , '$vendor_distance' , '$sup_remarks' , '$created_on', '1')";

	$sql = mysqli_query($con , $query);

	if ($sql) {
		$msg="Vendor Details Added Successfully.";
		header( "refresh:3;url=mngvendor.php" );
	}
}
?>

<?php 
if(isset($_POST['upvendorsbmt'])) // Update query
{
$id = $_GET['id'];
$vendor_name = mysqli_real_escape_string($con,$_POST['vendor_name']);
$vendor_code = mysqli_real_escape_string($con,$_POST['vendor_code']);
$tin_no = mysqli_real_escape_string($con,$_POST['tin_no']);
$vendor_contact = mysqli_real_escape_string($con,$_POST['vendor_contact']);
$vendor_altno = mysqli_real_escape_string($con,$_POST['vendor_altno']);
$vendor_mail = mysqli_real_escape_string($con,$_POST['vendor_mail']);
$vendor_address = mysqli_real_escape_string($con,$_POST['vendor_address']);
$contact_name = mysqli_real_escape_string($con,$_POST['contact_name']);
$desgn = mysqli_real_escape_string($con,$_POST['desgn']);
$pin = mysqli_real_escape_string($con,$_POST['pin']);
$brnch_addrs = mysqli_real_escape_string($con,$_POST['brnch_addrs']);
$vendor_pan = $_POST['vendor_pan'];
$vendor_bank = mysqli_real_escape_string($con,$_POST['vendor_bank']);
$vendor_account = mysqli_real_escape_string($con,$_POST['vendor_account']);
$vendor_ifsc = $_POST['vendor_ifsc'];
$skilled_labour = $_POST['skilled_labour'];
$unskilled_labour = $_POST['unskilled_labour'];
$electrician = $_POST['electrician'];
$plumber = $_POST['plumber'];
$mason = $_POST['mason'];
$vendor_item = mysqli_real_escape_string($con,$_POST['vendor_item']);
$vendor_rate = $_POST['vendor_rate'];
$vendor_engaged = mysqli_real_escape_string($con,$_POST['vendor_engaged']);
$vendor_tnc = mysqli_real_escape_string($con,$_POST['vendor_tnc']);
$vendor_distance = mysqli_real_escape_string($con,$_POST['vendor_distance']);
$sup_remarks = mysqli_real_escape_string($con,$_POST['sup_remarks']);

$up= "UPDATE `prj_vendor` SET `vendor_name` = '$vendor_name', `vendor_code` = '$vendor_code', `tin_no` = '$tin_no',`vendor_contact` = '$vendor_contact', `vendor_altno` = '$vendor_altno', `vendor_mail`='$vendor_mail', `vendor_address`='$vendor_address', `contact_name` = '$contact_name', `desgn` = '$desgn', `pin` = '$pin', `brnch_addrs` = '$brnch_addrs', `vendor_pan`='$vendor_pan', `vendor_bank`='$vendor_bank', `vendor_account`='$vendor_account', `vendor_ifsc`='$vendor_ifsc', `skilled_labour`='$skilled_labour', `unskilled_labour`='$unskilled_labour', `electrician`='$electrician', `plumber`='$plumber', `mason`='$mason', `vendor_item`='$vendor_item', `vendor_rate`='$vendor_rate',`vendor_engaged`='$vendor_engaged',`vendor_tnc`='$vendor_tnc',`vendor_distance`='$vendor_distance',`sup_remarks`='$sup_remarks' WHERE `id`=".$id;

$upsql = mysqli_query($con , $up);
if($upsql) { 
$msg="Vendor Details Updated Successfully."; 
}
}
?>

<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `prj_vendor` where `id`=".$id);
$row = mysqli_fetch_object($fetch);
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
		
		<link rel="shortcut icon" href="../images/favicon.png" />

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

 <script>
	// Form Validation
	$(document).ready(function(){
		
	$("#vendorsbmt").click(function(){
		
	var vendor_name = $("#vendor_name").val();
	var vendor_code = $("#vendor_code").val();
	var gst_no = $("#tin_no").val();
	var vendor_contact = $("#vendor_contact").val();
	var vendor_altno = $("#vendor_altno").val();
	var vendor_mail = $("#vendor_mail").val();
	var vendor_address = $("#vendor_address").val();
	var vendor_pan = $("#vendor_pan").val();
	var vendor_bank = $("#vendor_bank").val();
	var vendor_account = $("#vendor_account").val();
	var vendor_ifsc = $("#vendor_ifsc").val();
	var skilled_labour = $("#skilled_labour").val();
	var unskilled_labour = $("#unskilled_labour").val();
	var electrician = $("#electrician").val();
	var plumber = $("#plumber").val();
	var mason = $("#mason").val();
	var vendor_item = $("#vendor_item").val();
	var vendor_rate = $("#vendor_rate").val();
	var vendor_engaged = $("#vendor_engaged").val();
	var vendor_tnc = $("#vendor_tnc").val();
	var vendor_distance = $("#vendor_distance").val();
	var sup_remarks = $('#sup_remarks').val();

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if( vendor_name ==''){
	$('#vendor_name').css("border","2px solid #ec1313");
	alert("Select Vendor Name");
	$('#vendor_name').focus();
	return false;
	}
	else if( vendor_code ==''){
	$('#vendor_name').css("border","1px solid #D3D3D3");

	$('#vendor_code').css("border","2px solid #ec1313");
	alert("Enter Vendor Code");
	$('#vendor_code').focus();
	return false;
	}
	else if( gst_no ==''){
	$('#vendor_name,#vendor_code').css("border","1px solid #D3D3D3");

	$('#tin_no').css("border","2px solid #ec1313");
	alert("Enter GST No");
	$('#tin_no').focus();
	return false;
	}
	else if(isNaN(gst_no.charAt(0))){
      $('#vendor_name,#vendor_code').css("border","1px solid #D3D3D3");

        $('#tin_no').css("border","2px solid #ec1313");
        alert("First Two Characters Sholud Be In Numbers.");
        $('#tin_no').focus();
        return false;
}
else if(isNaN(gst_no.charAt(1))){
      $('#vendor_name,#vendor_code').css("border","1px solid #D3D3D3");

        $('#tin_no').css("border","2px solid #ec1313");
        alert("First Two Characters Sholud Be In Numbers.");
        $('#tin_no').focus();
        return false;
}
      else if( gst_no.length != 15){
        $('#vendor_name,#vendor_code').css("border","1px solid #D3D3D3");

        $('#tin_no').css("border","2px solid #ec1313");
        alert("Maximum 15 Characters Are Allowed");
        $('#tin_no').focus();
        return false;
      }
	else if( vendor_contact ==''){
	$('#vendor_name,#vendor_code,#tin_no').css("border","1px solid #D3D3D3");

	$('#vendor_contact').css("border","2px solid #ec1313");
	alert("Enter Contact No");
	$('#vendor_contact').focus();
	return false;
	}
	else if( vendor_altno ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact').css("border","1px solid #D3D3D3");

	$('#vendor_altno').css("border","2px solid #ec1313");
	alert("Enter Alternate Contact No");
	$('#vendor_altno').focus();
	return false;
	}
	else if( vendor_mail ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno').css("border","1px solid #D3D3D3");

	$('#vendor_mail').css("border","2px solid #ec1313");
	alert("Enter Mail ID");
	$('#vendor_mail').focus();
	return false;
	}
	else if( vendor_pan ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail').css("border","1px solid #D3D3D3");

	$('#vendor_pan').css("border","2px solid #ec1313");
	alert("Enter PAN No");
	$('#vendor_pan').focus();
	return false;
	}
	else if( vendor_address ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan').css("border","1px solid #D3D3D3");

	$('#vendor_address').css("border","2px solid #ec1313");
	alert("Enter Address");
	$('#vendor_address').focus();
	return false;
	}
	else if( vendor_bank ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address').css("border","1px solid #D3D3D3");

	$('#vendor_bank').css("border","2px solid #ec1313");
	alert("Enter Bank Name");
	$('#vendor_bank').focus();
	return false;
	}
	else if( vendor_account ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank').css("border","1px solid #D3D3D3");

	$('#vendor_account').css("border","2px solid #ec1313");
	alert("Enter Account No");
	$('#vendor_account').focus();
	return false;
	}
	else if( vendor_ifsc ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account').css("border","1px solid #D3D3D3");

	$('#vendor_ifsc').css("border","2px solid #ec1313");
	alert("Enter IFSC Code");
	$('#vendor_ifsc').focus();
	return false;
	}
	else if( skilled_labour ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address ,#vendor_bank,#vendor_account,#vendor_ifsc').css("border","1px solid #D3D3D3");

	$('#skilled_labour').css("border","2px solid #ec1313");
	alert("Enter Skilled Labour");
	$('#skilled_labour').focus();
	return false;
	}
	else if( unskilled_labour ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour').css("border","1px solid #D3D3D3");

	$('#unskilled_labour').css("border","2px solid #ec1313");
	alert("Enter Unskilled Labour");
	$('#unskilled_labour').focus();
	return false;
	}
	else if( electrician ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour').css("border","1px solid #D3D3D3");

	$('#electrician').css("border","2px solid #ec1313");
	alert("Enter Client Address");
	$('#electrician').focus();
	return false;
	}
	else if( plumber ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician').css("border","1px solid #D3D3D3");

	$('#plumber').css("border","2px solid #ec1313");
	alert("Enter No of Plumber");
	$('#plumber').focus();
	return false;
	}
	else if(mason ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician,#plumber').css("border","1px solid #D3D3D3");

	$('#mason').css("border","2px solid #ec1313");
	alert("Enter No of Mason");
	$('#mason').focus();
	return false;
	}
	else if( vendor_item ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician,#plumber,#mason').css("border","1px solid #D3D3D3");

	$('#vendor_item').css("border","2px solid #ec1313");
	alert("Enter Item");
	$('#vendor_item').focus();
	return false;
	}
	else if( vendor_rate ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician,#plumber,#mason,#vendor_item').css("border","1px solid #D3D3D3");

	$('#vendor_rate').css("border","2px solid #ec1313");
	alert("Enter Vendor Rate");
	$('#vendor_rate').focus();
	return false;
	}
	else if( vendor_engaged ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician,#plumber,#mason,#vendor_item,#vendor_rate').css("border","1px solid #D3D3D3");

	$('#vendor_engaged').css("border","2px solid #ec1313");
	alert("Enter Vendor engaged in");
	$('#vendor_engaged').focus();
	return false;
	}
	else if( vendor_tnc ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician,#plumber,#mason,#vendor_item,#vendor_rate,#vendor_engaged').css("border","1px solid #D3D3D3");

	$('#vendor_tnc').css("border","2px solid #ec1313");
	alert("Enter Terms and Conditions");
	$('#vendor_tnc').focus();
	return false;
	}
	else if( vendor_distance ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician,#plumber,#mason,#vendor_item,#vendor_rate,#vendor_engaged,#vendor_tnc').css("border","1px solid #D3D3D3");

	$('#vendor_distance').css("border","2px solid #ec1313");
	alert("Enter Distance of Vendor");
	$('#vendor_distance').focus();
	return false;
	}
	else if( sup_remarks ==''){
	$('#vendor_name,#vendor_code,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician,#plumber,#mason,#vendor_item,#vendor_rate,#vendor_engaged,#vendor_tnc,#vendor_distance').css("border","1px solid #D3D3D3");

	$('#sup_remarks').css("border","2px solid #ec1313");
	alert("Enter Remarks");
	$('#sup_remarks').focus();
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Vendor Details :"; } else { echo "Vendor Details :" ;} ?></h4>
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
					<button onClick='javascript:location.href="mngvendor.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>Vendor Assignment Form:</b></h5></legend>
					<div class="col-lg-12">
	                    <div class="col-lg-3">
							<div class="form-group">
		                      <label for="vendor_name">Vendor Name</label>
							  <input type="text" class="form-control" name="vendor_name" id="vendor_name" placeholder="Enter Vendor Name" value="<?php if(isset($_GET['id'])){echo $row->vendor_name; } ?>" autocomplete='off'>
		                    </div>
						</div>
						<div class="col-lg-3">	
							<div class="form-group"> 
								<label for="vendor_code">Vendor Code</label>
								<input type="text" class="form-control" name="vendor_code" id="vendor_code" placeholder="Enter Vendor Code" value="<?php if(isset($_GET['id'])){echo $row->vendor_code; } ?>" autocomplete='off'>
							</div>
						</div> 
						<div class="col-lg-3">	
							<div class="form-group"> 
								<label for="tin_no">GST No</label>
								<input type="text" class="form-control" name="tin_no" id="tin_no" placeholder="Enter Tin/Srin No" value="<?php if(isset($_GET['id'])){echo $row->tin_no; } ?>" autocomplete='off'>
							</div>
						</div>
						<div class="col-lg-3">	
							<div class="form-group"> 
								<label for="vendor_contact">Mobile No</label>
								<input type="number" class="form-control" name="vendor_contact" id="vendor_contact" placeholder="Enter Vendor Contact No" value="<?php if(isset($_GET['id'])){echo $row->vendor_contact; } ?>" autocomplete='off'>
							</div>
						</div>
						<div class="col-lg-3">	
							<div class="form-group">
		                      <label for="vendor_altno">Alternate Contact No</label>
							  <input type="text" class="form-control" name="vendor_altno" id="vendor_altno" placeholder="Enter Vendor Alternate Contact No" value="<?php if(isset($_GET['id'])){echo $row->vendor_altno; } ?>" autocomplete='off'>
		                    </div>
						</div>
						<div class="col-lg-3">	
							<div class="form-group">
		                      <label for="vendor_mail">Mail ID</label>
							  <input type="text" class="form-control" name="vendor_mail" id="vendor_mail" placeholder="Enter Vendor Mail ID" value="<?php if(isset($_GET['id'])){echo $row->vendor_mail; } ?>" autocomplete='off'>
		                    </div>
						</div>
						<div class="col-lg-3">	
							<div class="form-group">
		                      <label for="vendor_pan">PAN No</label>
							  <input type="text" class="form-control" name="vendor_pan" id="vendor_pan" placeholder="Enter Vendor PAN No" value="<?php if(isset($_GET['id'])){echo $row->vendor_pan; } ?>" autocomplete='off'>
		                    </div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
		                      <label for="vendor_address">Address</label>
							  <textarea class="form-control" name="vendor_address" id="vendor_address" style="resize: none;" placeholder="Enter Address" autocomplete='off'><?php if(isset($_GET['id'])){echo $row->vendor_address; } ?></textarea>
		                    </div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group">
								<label for="contact_name">Contact Name</label>
								<input type="text" class="form-control" name="contact_name" id="contact_name" placeholder="Enter Contact Name" value="<?php if(isset($_GET['id'])){echo $row->contact_name; } ?>" autocomplete='off'>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="desgn">Designation</label>
								<input type="text" class="form-control" name="desgn" id="desgn" placeholder="Enter Designation" value="<?php if(isset($_GET['id'])){echo $row->desgn; } ?>" autocomplete='off'>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="pin">PIN</label>
								<input type="text" class="form-control" name="pin" id="pin" placeholder="Enter PIN" value="<?php if(isset($_GET['id'])){echo $row->pin; } ?>" autocomplete='off'>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="brnch_addrs">Branch Address</label>
								<input type="text" class="form-control" name="brnch_addrs" id="brnch_addrs" placeholder="Enter Branch Address" value="<?php if(isset($_GET['id'])){echo $row->brnch_addrs; } ?>" autocomplete='off'>
							</div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-4">
							<div class="form-group">
		                      <label for="vendor_bank">Bank Name, Branch</label>
							  <input type="text" class="form-control" name="vendor_bank" id="vendor_bank" placeholder="Enter Vendor Bank and Branch Name" value="<?php if(isset($_GET['id'])){echo $row->vendor_bank; } ?>" autocomplete='off'>
		                    </div>
						</div>
						<div class="col-lg-4">
							<div class="form-group">
		                      <label for="vendor_account">Account No</label>
							  	<input type="text" class="form-control" name="vendor_account" id="vendor_account" placeholder="Enter Vendor Account No" value="<?php if(isset($_GET['id'])){echo $row->vendor_account; } ?>" autocomplete='off'>
		                    </div>
						</div>
						<div class="col-lg-4">
							<div class="form-group">
		                      <label for="vendor_ifsc">IFSC Code</label>
							  	<input type="text" class="form-control" name="vendor_ifsc" id="vendor_ifsc" placeholder="Enter Vendor Account IFSC Code" value="<?php if(isset($_GET['id'])){echo $row->vendor_ifsc; } ?>" autocomplete='off'>
		                    </div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group">
								<label for="skilled_labour">Skilled Labour</label>
								<input type="number" name="skilled_labour" id="skilled_labour" class="form-control" placeholder="Enter No of Skilled Labour" value="<?php if(isset($_GET['id'])){echo $row->skilled_labour; } ?>" autocomplete='off'>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="unskilled_labour">Unskilled Labour</label>
								<input type="number" name="unskilled_labour" id="unskilled_labour" class="form-control" placeholder="Enter No of Unskilled Labour" value="<?php if(isset($_GET['id'])){echo $row->unskilled_labour; } ?>" autocomplete='off'>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="electrician">Electrician</label>
								<input type="number" name="electrician" id="electrician" class="form-control" placeholder="Enter No of Electrician" value="<?php if(isset($_GET['id'])){echo $row->electrician; } ?>" autocomplete='off'>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="plumber">Plumber</label>
								<input type="number" name="plumber" id="plumber" class="form-control" placeholder="Enter No of Plumber" value="<?php if(isset($_GET['id'])){echo $row->plumber; } ?>" autocomplete='off'>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="mason">Mason</label>
								<input type="number" name="mason" id="mason" class="form-control" placeholder="Enter No of Mason" value="<?php if(isset($_GET['id'])){echo $row->mason; } ?>" autocomplete='off'>
							</div>
						</div>
					</div>
				
					<div class="input_fields_wrap">
						<div class="col-lg-12">
					  		<div class="col-lg-3">
	                    		<div class="form-group">
	                      			<label for="vendor_item">Item Name</label>
	                      			<input type="text" class="form-control" name="vendor_item" id="vendor_item" placeholder="Enter Item Name" value="<?php if(isset($_GET['id'])){echo $row->vendor_item; } ?>" autocomplete='off'>
								</div>
					  		</div>
					  		<div class="col-lg-3">
								<div class="form-group">
	                      			<label for="vendor_rate">Rate</label>
						  			<input type="text" class="form-control" name="vendor_rate" id="vendor_rate" placeholder="Enter Item Rate" value="<?php if(isset($_GET['id'])){echo $row->vendor_rate; } ?>" autocomplete='off'>
								</div>
					  		</div>
					  		<div class="col-lg-3">
								<div class="form-group">
	                      			<label for="vendor_engaged">To Be Engaged In</label>
						  			<input type="text" class="form-control" name="vendor_engaged" id="vendor_engaged" placeholder="To be engaged in" value="<?php if(isset($_GET['id'])){echo $row->vendor_engaged; } ?>" autocomplete='off'>
								</div>
					  		</div>
					  		<div class="col-lg-3">
								<div class="form-group">
	                      			<label for="vendor_distance">Distance of Vendor from Site</label>
						  			<input type="number" class="form-control" name="vendor_distance" id="vendor_distance" placeholder="Distance of vendor from site" value="<?php if(isset($_GET['id'])){echo $row->vendor_distance; } ?>" autocomplete='off'>
								</div>
					  		</div>
						</div>
					</div>
					<div class="col-lg-12">
					  	<div class="col-lg-6">
							<div class="form-group">
	                      		<label for="vendor_tnc">Terms and Conditions</label>
	                      		<textarea name="vendor_tnc" id="vendor_tnc" class="form-control" style="resize: none;" placeholder="As per the Company Norms " autocomplete='off'><?php if(isset($_GET['id'])){echo $row->vendor_tnc; } ?></textarea>
	                    	</div>
	                  	</div>
	                  	<div class="col-lg-6">
							<div class="form-group">
	                      		<label for="sup_remarks">Sup Remarks</label>
	                      		<textarea name="sup_remarks" id="sup_remarks" class="form-control" style="resize: none;" placeholder="Supervisor Remarks"  autocomplete='off'><?php if(isset($_GET['id'])){echo $row->sup_remarks; } ?></textarea>
	                    	</div>
	                  	</div>
					</div>
				</fieldset>

				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "upvendorsbmt";} else{echo "vendorsbmt";} ?>" id="vendorsbmt"
				   value="<?php if(isset($_GET['id'])){echo "UPDATE";} else{echo "SUBMIT";} ?>" class="btn btn-success mr-2" style="float:right;">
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
