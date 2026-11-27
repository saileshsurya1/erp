<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['vendorsbmt'])) // Add query
{
$vendor_name = mysqli_real_escape_string($con,$_POST['vendor_name']);
$tin_no = mysqli_real_escape_string($con,$_POST['tin_no']);
$vendor_contact = mysqli_real_escape_string($con,$_POST['vendor_contact']);
$vendor_altno = mysqli_real_escape_string($con,$_POST['vendor_altno']);
$vendor_mail = mysqli_real_escape_string($con,$_POST['vendor_mail']);
$vendor_address = mysqli_real_escape_string($con,$_POST['vendor_address']);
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

	$query = "INSERT INTO `prj_vendor` (`vendor_name`, `tin_no`,`vendor_contact`, `vendor_altno`, `vendor_mail`, `vendor_address`, `vendor_pan`, `vendor_bank`, `vendor_account`, `vendor_ifsc`, `skilled_labour`, `unskilled_labour`, `electrician`, `plumber`, `mason`, `vendor_item`, `vendor_rate`,`vendor_engaged`,`vendor_tnc`,`vendor_distance`,`sup_remarks`, `created_on`, `status`) VALUES ('$vendor_name', '$tin_no','$vendor_contact', '$vendor_altno', '$vendor_mail', '$vendor_address', '$vendor_pan', '$vendor_bank', '$vendor_account', '$vendor_ifsc', '$skilled_labour', '$unskilled_labour', '$electrician', '$plumber', '$mason', '$vendor_item', '$vendor_rate','$vendor_engaged' ,'$vendor_tnc' , '$vendor_distance' , '$sup_remarks' , '$created_on', '1')";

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
$tin_no = mysqli_real_escape_string($con,$_POST['tin_no']);
$vendor_contact = mysqli_real_escape_string($con,$_POST['vendor_contact']);
$vendor_altno = mysqli_real_escape_string($con,$_POST['vendor_altno']);
$vendor_mail = mysqli_real_escape_string($con,$_POST['vendor_mail']);
$vendor_address = mysqli_real_escape_string($con,$_POST['vendor_address']);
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

$up= "UPDATE `prj_vendor` SET `vendor_name` = '$vendor_name', `tin_no` = '$tin_no',`vendor_contact` = '$vendor_contact', `vendor_altno` = '$vendor_altno', `vendor_mail`='$vendor_mail', `vendor_address`='$vendor_address', `vendor_pan`='$vendor_pan', `vendor_bank`='$vendor_bank', `vendor_account`='$vendor_account', `vendor_ifsc`='$vendor_ifsc', `skilled_labour`='$skilled_labour', `unskilled_labour`='$unskilled_labour', `electrician`='$electrician', `plumber`='$plumber', `mason`='$mason', `vendor_item`='$vendor_item', `vendor_rate`='$vendor_rate',`vendor_engaged`='$vendor_engaged',`vendor_tnc`='$vendor_tnc',`vendor_distance`='$vendor_distance',`sup_remarks`='$sup_remarks' WHERE `id`=".$id;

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
       
        <title><?php if(isset($_GET['id'])) { echo "Update Party Ledger Details :"; } else { echo "Party Ledger Details :" ;} ?> : Suryam Group</title>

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
			.glyphicon{
				line-height: 0 !important;
			}
		</style>
		
<!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/moment../js/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/../js/bootstrap.min.js"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/../js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/../css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
		
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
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
	// Form Validation
	$(document).ready(function(){
		
	$("#vendorsbmt").click(function(){
		
	var vendor_name = $("#vendor_name").val();
	var tin_no = $("#tin_no").val();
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
	else if( tin_no ==''){
	$('#vendor_name').css("border","1px solid #D3D3D3");

	$('#tin_no').css("border","2px solid #ec1313");
	alert("Enter TIN No");
	$('#tin_no').focus();
	return false;
	}
	else if( vendor_contact ==''){
	$('#vendor_name,#tin_no').css("border","1px solid #D3D3D3");

	$('#vendor_contact').css("border","2px solid #ec1313");
	alert("Enter Contact No");
	$('#vendor_contact').focus();
	return false;
	}
	else if( vendor_altno ==''){
	$('#vendor_name,#tin_no,#vendor_contact').css("border","1px solid #D3D3D3");

	$('#vendor_altno').css("border","2px solid #ec1313");
	alert("Enter Alternate Contact No");
	$('#vendor_altno').focus();
	return false;
	}
	else if( vendor_mail ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno').css("border","1px solid #D3D3D3");

	$('#vendor_mail').css("border","2px solid #ec1313");
	alert("Enter Mail ID");
	$('#vendor_mail').focus();
	return false;
	}
	else if( vendor_pan ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail').css("border","1px solid #D3D3D3");

	$('#vendor_pan').css("border","2px solid #ec1313");
	alert("Enter PAN No");
	$('#vendor_pan').focus();
	return false;
	}
	else if( vendor_address ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan').css("border","1px solid #D3D3D3");

	$('#vendor_address').css("border","2px solid #ec1313");
	alert("Enter Address");
	$('#vendor_address').focus();
	return false;
	}
	else if( vendor_bank ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address').css("border","1px solid #D3D3D3");

	$('#vendor_bank').css("border","2px solid #ec1313");
	alert("Enter Bank Name");
	$('#vendor_bank').focus();
	return false;
	}
	else if( vendor_account ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank').css("border","1px solid #D3D3D3");

	$('#vendor_account').css("border","2px solid #ec1313");
	alert("Enter Account No");
	$('#vendor_account').focus();
	return false;
	}
	else if( vendor_ifsc ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account').css("border","1px solid #D3D3D3");

	$('#vendor_ifsc').css("border","2px solid #ec1313");
	alert("Enter IFSC Code");
	$('#vendor_ifsc').focus();
	return false;
	}
	else if( skilled_labour ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address ,#vendor_bank,#vendor_account,#vendor_ifsc').css("border","1px solid #D3D3D3");

	$('#skilled_labour').css("border","2px solid #ec1313");
	alert("Enter Skilled Labour");
	$('#skilled_labour').focus();
	return false;
	}
	else if( unskilled_labour ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour').css("border","1px solid #D3D3D3");

	$('#unskilled_labour').css("border","2px solid #ec1313");
	alert("Enter Unskilled Labour");
	$('#unskilled_labour').focus();
	return false;
	}
	else if( electrician ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour').css("border","1px solid #D3D3D3");

	$('#electrician').css("border","2px solid #ec1313");
	alert("Enter Client Address");
	$('#electrician').focus();
	return false;
	}
	else if( plumber ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician').css("border","1px solid #D3D3D3");

	$('#plumber').css("border","2px solid #ec1313");
	alert("Enter No of Plumber");
	$('#plumber').focus();
	return false;
	}
	else if(mason ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician,#plumber').css("border","1px solid #D3D3D3");

	$('#mason').css("border","2px solid #ec1313");
	alert("Enter No of Mason");
	$('#mason').focus();
	return false;
	}
	else if( vendor_item ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician,#plumber,#mason').css("border","1px solid #D3D3D3");

	$('#vendor_item').css("border","2px solid #ec1313");
	alert("Enter Item");
	$('#vendor_item').focus();
	return false;
	}
	else if( vendor_rate ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician,#plumber,#mason,#vendor_item').css("border","1px solid #D3D3D3");

	$('#vendor_rate').css("border","2px solid #ec1313");
	alert("Enter Vendor Rate");
	$('#vendor_rate').focus();
	return false;
	}
	else if( vendor_engaged ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician,#plumber,#mason,#vendor_item,#vendor_rate').css("border","1px solid #D3D3D3");

	$('#vendor_engaged').css("border","2px solid #ec1313");
	alert("Enter Vendor engaged in");
	$('#vendor_engaged').focus();
	return false;
	}
	else if( vendor_tnc ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician,#plumber,#mason,#vendor_item,#vendor_rate,#vendor_engaged').css("border","1px solid #D3D3D3");

	$('#vendor_tnc').css("border","2px solid #ec1313");
	alert("Enter Terms and Conditions");
	$('#vendor_tnc').focus();
	return false;
	}
	else if( vendor_distance ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician,#plumber,#mason,#vendor_item,#vendor_rate,#vendor_engaged,#vendor_tnc').css("border","1px solid #D3D3D3");

	$('#vendor_distance').css("border","2px solid #ec1313");
	alert("Enter Distance of Vendor");
	$('#vendor_distance').focus();
	return false;
	}
	else if( sup_remarks ==''){
	$('#vendor_name,#tin_no,#vendor_contact,#vendor_altno,#vendor_mail,#vendor_pan,#vendor_address,#vendor_bank,#vendor_account,#vendor_ifsc,#skilled_labour,#unskilled_labour,#electrician,#plumber,#mason,#vendor_item,#vendor_rate,#vendor_engaged,#vendor_tnc,#vendor_distance').css("border","1px solid #D3D3D3");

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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Party Ledger Details :"; } else { echo "Party Ledger Details :" ;} ?></h4>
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
					<button onClick='javascript:location.href="party_ledger.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>Party Ledger:</b></h5></legend>
					<div class="col-lg-12">
	                    <div class="col-lg-3">
							<div class="form-group">
		                      <label for="suplr_name">Supplier Name</label>
		                      	<?php
								if(!isset($_GET['id'])) {
									$units=mysqli_query($con,"SELECT * FROM `prj_supplier` WHERE `status`='1'");

								}
								?>
								<select name="suplr_name" id="suplr_name" class="form-control">
									<?php
										if(isset($_GET['id'])) { // Only for Update Purpose
										$idp = $_GET['id'];
										$unitprj=mysqli_query($con,"SELECT x.*,y.pname, y.id as prid FROM `prj_dispatch` x, `prj_project` y WHERE x.`unique_id` = $idp AND x.project_id = y.id AND x.`status`='1' ORDER BY `pname` ASC");
										$getunitprj = mysqli_fetch_object($unitprj);

										echo '<option value="'. $getunitprj->prid . '">' . $getunitprj->pname .'</option>';
										}
									?>
									<?php
										if(!isset($_GET['id'])) { ?>
	                                <option value="">--Select Supplier Name--</option>
	                                <?php while ($row = mysqli_fetch_array($units)) { 
										echo "<option value='" . $row['id'] ."'>" . $row['supplier_name']."</option>";
									} ?>
								<?php } ?>
	                            </select>
		                    </div>
						</div> 
						<div class="col-lg-3">  
				            <div class="form-group"> 
				               	<label for="invc_date">Invoice Date</label>
				                <div class='input-group date' id='datetimepicker1'>
				                  	<input type="text" class="form-control" name="invc_date" id="invc_date" required placeholder="Select Invoice Date">
				                  	<span class="input-group-addon">
				                    	<span class="glyphicon glyphicon-calendar"></span>
				                  	</span>
				                </div>
				            </div>
				        </div>
						<div class="col-lg-3">  
				            <div class="form-group"> 
				               <label for="invc_no">Invoice No</label>
				               <input type="text" class="form-control" name="invc_no" id="invc_no" required placeholder="Enter Invoice No">   	
				            </div>
				        </div>
						<div class="col-lg-3">  
				            <div class="form-group"> 
				               <label for="po_no">PO No</label>
				               <input type="text" class="form-control" name="po_no" id="po_no" required placeholder="Enter PO No">
				            </div>
				        </div> 
						<div class="col-lg-3">  
				            <div class="form-group"> 
				               	<label for="invc_date">PO Date</label>
				                <div class='input-group date' id='datetimepicker2'>
				                  	<input type="text" class="form-control" name="po_date" id="po_date" required placeholder="Select PO Date">
				                  	<span class="input-group-addon">
				                    	<span class="glyphicon glyphicon-calendar"></span>
				                  	</span>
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
