<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['vendorsbmt'])) // Add query
{
$vendor_name = mysqli_real_escape_string($con,$_POST['vendor_name']);
$tin_no = mysqli_real_escape_string($con,$_POST['tin_no']);
$vendor_contact = mysqli_real_escape_string($con,$_POST['vendor_contact']);
$vendor_altno = mysqli_real_escape_string($con,$_POST['vendor_altno']);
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
$random = rand(100,10000);

	$query = "UPDATE `prj_vendor` SET `vendor_name` = '$vendor_name', `tin_no` = '$tin_no',`vendor_contact` = '$vendor_contact', `vendor_altno` = '$vendor_altno', `vendor_address` = '$vendor_address', `vendor_pan` = '$vendor_pan', `vendor_bank` = '$vendor_bank', `vendor_account` = '$vendor_account', `vendor_ifsc` = '$vendor_ifsc', `skilled_labour` = '$skilled_labour', `unskilled_labour` = '$unskilled_labour', `electrician` = '$electrician', `plumber` = '$plumber', `mason` = '$mason', `vendor_item` = '$vendor_item', `vendor_rate` = '$vendor_rate',`vendor_engaged` = '$vendor_engaged',`vendor_tnc` = '$vendor_tnc',`vendor_distance` = '$vendor_distance',`sup_remarks` = '$sup_remarks' ";

	$sql = mysqli_query($con , $query);

	if ($sql) {
		$msg="Vendor Details Updated Successfully.";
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
	<?php 
		$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
		$efq=mysqli_query($con,$eq); 
	?>
 <script type="text/javascript">
	$(document).ready(function() {
	    var max_fields      = 5; //Maximum input boxes allowed
	    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
	    var add_button      = $(".add_field_button"); //Add button ID
	   
	    var x = 1; //initlal text box count
	    $(add_button).click(function(e){ //on add input button click
	        e.preventDefault();
	        if(x < max_fields){ //max input box allowed
	            x++; //text box increment
				
	           $(wrapper).append('<div id="append" class="col-lg-12"><div><div class="col-lg-6"><div class="form-group">&nbsp;</div></div><div class="col-lg-4"><div class="form-group"><select name="taskto[]" id="taskto" class="form-control"><?php while ($egq = mysqli_fetch_object($efq))	{ echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';} ?></select></div></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); //add input box
			  
			}
	    });
	   
	    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
	        e.preventDefault(); 
			$(this).parent('#append').remove(); x--;
	    })
	});
</script>

 <script>
	// Form Validation
	$(document).ready(function(){
		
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
	var order_name = $("#order_name").val();
	var dist = $("#dist").val();
	var block = $("#block").val();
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
	else if( client_gst ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact').css("border","1px solid #D3D3D3");

	$('#client_gst').css("border","2px solid #ec1313");
	alert("Enter Client GST Number");
	$('#client_gst').focus();
	return false;
	}
	else if( client_pan ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact,#client_gst').css("border","1px solid #D3D3D3");

	$('#client_pan').css("border","2px solid #ec1313");
	alert("Enter Client PAN Number");
	$('#client_pan').focus();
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
	else if( order_name ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact,#client_gst,#client_pan,#client_address,#billing_details,#order_no').css("border","1px solid #D3D3D3");

	$('#order_name').css("border","2px solid #ec1313");
	alert("Enter Order Name");
	$('#order_name').focus();
	return false;
	}
	else if( dist ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact,#client_gst,#client_pan,#client_address,#billing_details,#order_no,#order_name').css("border","1px solid #D3D3D3");

	$('#dist').css("border","2px solid #ec1313");
	alert("Enter District");
	$('#dist').focus();
	return false;
	}
	else if( block ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact,#client_gst,#client_pan,#client_address,#billing_details,#order_no,#order_name,#dist').css("border","1px solid #D3D3D3");

	$('#block').css("border","2px solid #ec1313");
	alert("Enter Block");
	$('#block').focus();
	return false;
	}
	else if( qty ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact,#client_gst,#client_pan,#client_address,#billing_details,#order_no,#order_name,#dist,#block').css("border","1px solid #D3D3D3");

	$('#qty').css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$('#qty').focus();
	return false;
	}
	else if( unit_cost ==''){
	$('#pono,#loa_date,#award_value,#received_date,#duration,#close_date,#client_name,#project_name,#client_mail,#client_contact,#client_gst,#client_pan,#client_address,#billing_details,#order_no,#order_name,#dist,#block,#qty').css("border","1px solid #D3D3D3");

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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Update Details :" ;} ?></h4>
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

					$set = "SELECT * FROM `prj_vendor` WHERE `status` = '1'";
					$assign = mysqli_query($con,$set);
					$vendor = mysqli_fetch_assoc($assign);
				?>
				<fieldset>
                    <legend><h5><b>Vendor Assignment Form:</b></h5></legend>
					<div class="col-lg-12">
	                    <div class="col-lg-4">
							<div class="form-group">
		                      <label for="vendor_name">Vendor Name</label>
							  <input type="text" class="form-control" name="vendor_name" id="vendor_name" value="<?php echo $vendor['vendor_name']; ?>">
		                    </div>
						</div> 
						<div class="col-lg-4">	
							<div class="form-group"> 
								<label for="tin_no">Tin No / Srin No (if present)</label>
								<input type="text" class="form-control" name="tin_no" id="tin_no" value="<?php echo $vendor['tin_no']; ?>">
							</div>
						</div>
						<div class="col-lg-4">	
							<div class="form-group"> 
								<label for="vendor_contact">Mobile No</label>
								<input type="number" class="form-control" name="vendor_contact" id="vendor_contact" value="<?php echo $vendor['vendor_contact']; ?>">
							</div>
						</div>
						<div class="col-lg-4">	
							<div class="form-group">
		                      <label for="vendor_altno">Alternate Contact No</label>
							  <input type="text" class="form-control" name="vendor_altno" id="vendor_altno" value="<?php echo $vendor['vendor_altno']; ?>">
		                    </div>
						</div>
						<div class="col-lg-4">	
							<div class="form-group">
		                      <label for="vendor_pan">PAN No</label>
							  <input type="text" class="form-control" name="vendor_pan" id="vendor_pan" value="<?php echo $vendor['vendor_pan']; ?>">
		                    </div>
						</div>
						<div class="col-lg-4">
							<div class="form-group">
		                      <label for="vendor_address">Address</label>
							  <textarea class="form-control" name="vendor_address" id="vendor_address" style="resize: none;" ><?php echo $vendor['vendor_address']; ?></textarea>
		                    </div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-4">
							<div class="form-group">
		                      <label for="vendor_bank">Bank Name, Branch</label>
							  <input type="text" class="form-control" name="vendor_bank" id="vendor_bank" value="<?php echo $vendor['vendor_bank']; ?>">
		                    </div>
						</div>
						<div class="col-lg-4">
							<div class="form-group">
		                      <label for="vendor_account">Account No</label>
							  	<input type="text" class="form-control" name="vendor_account" id="vendor_account" value="<?php echo $vendor['vendor_account']; ?>">
		                    </div>
						</div>
						<div class="col-lg-4">
							<div class="form-group">
		                      <label for="vendor_ifsc">IFSC Code</label>
							  	<input type="text" class="form-control" name="vendor_ifsc" id="vendor_ifsc" value="<?php echo $vendor['vendor_ifsc']; ?>">
		                    </div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-2">
							<div class="form-group">
								<label for="skilled_labour">Skilled Labour</label>
								<input type="number" name="skilled_labour" id="skilled_labour" class="form-control" value="<?php echo $vendor['skilled_labour']; ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="unskilled_labour">Unskilled Labour</label>
								<input type="number" name="unskilled_labour" id="unskilled_labour" class="form-control" value="<?php echo $vendor['unskilled_labour']; ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="electrician">Electrician</label>
								<input type="number" name="electrician" id="electrician" class="form-control" value="<?php echo $vendor['electrician']; ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="plumber">Plumber</label>
								<input type="number" name="plumber" id="plumber" class="form-control" value="<?php echo $vendor['plumber']; ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="mason">Mason</label>
								<input type="number" name="mason" id="mason" class="form-control" value="<?php echo $vendor['mason']; ?>">
							</div>
						</div>
					</div>
				
					<div class="input_fields_wrap">
						<div class="col-lg-12">
					  		<div class="col-lg-3">
	                    		<div class="form-group">
	                      			<label for="vendor_item">Item Name</label>
	                      			<input type="text" class="form-control" name="vendor_item" id="vendor_item" value="<?php echo $vendor['vendor_item']; ?>">
								</div>
					  		</div>
					  		<div class="col-lg-3">
								<div class="form-group">
	                      			<label for="vendor_rate">Rate</label>
						  			<input type="text" class="form-control" name="vendor_rate" id="vendor_rate" value="<?php echo $vendor['vendor_rate']; ?>">
								</div>
					  		</div>
					  		<div class="col-lg-3">
								<div class="form-group">
	                      			<label for="vendor_engaged">To Be Engaged In</label>
						  			<input type="text" class="form-control" name="vendor_engaged" id="vendor_engaged" value="<?php echo $vendor['vendor_engaged']; ?>">
								</div>
					  		</div>
					  		<div class="col-lg-3">
								<div class="form-group">
	                      			<label for="vendor_distance">Distance of Vendor from Site</label>
						  			<input type="text" class="form-control" name="vendor_distance" id="vendor_distance" value="<?php echo $vendor['vendor_distance']; ?>">
								</div>
					  		</div>
						</div>
					</div>
					<div class="col-lg-12">
					  	<div class="col-lg-6">
							<div class="form-group">
	                      		<label for="vendor_tnc">Terms and Conditions</label>
	                      		<textarea name="vendor_tnc" id="vendor_tnc" class="form-control" style="resize: none;" value="<?php echo $vendor['vendor_tnc']; ?>"></textarea>
	                    	</div>
	                  	</div>
	                  	<div class="col-lg-6">
							<div class="form-group">
	                      		<label for="sup_remarks">Sup Remarks</label>
	                      		<textarea name="sup_remarks" id="sup_remarks" class="form-control" style="resize: none;" value="<?php echo $vendor['sup_remarks']; ?>"></textarea>
	                    	</div>
	                  	</div>
					</div>
				</fieldset>

				<div class="col-lg-12">
				   <input type="submit" name="vendorsbmt" id="vendorsbmt"
				   value="UPDATE" class="btn btn-warning mr-2" style="float:right;">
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
