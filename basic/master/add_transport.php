<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['trnsprtsbmt'])) // Add query
{
$transport_name = mysqli_real_escape_string($con,$_POST['transport_name']);
$transport_person = mysqli_real_escape_string($con,$_POST['transport_person']);
$transport_contact = mysqli_real_escape_string($con,$_POST['transport_contact']);
$transport_altno = mysqli_real_escape_string($con,$_POST['transport_altno']);
$transport_mail = mysqli_real_escape_string($con,$_POST['transport_mail']);
$transport_address = mysqli_real_escape_string($con,$_POST['transport_address']);
$created_on = date('Y-m-d H:i:s');

	$query = "INSERT INTO `prj_transport` (`transport_name`, `transport_person`,`transport_contact`, `transport_altno`, `transport_mail`, `transport_address`, `created_on`, `status`) VALUES ('$transport_name', '$transport_person','$transport_contact', '$transport_altno', '$transport_mail', '$transport_address', '$created_on', '1')";

	$sql = mysqli_query($con , $query);

	if ($sql) {
		$msg="Transport Details Added Successfully.";
		header( "refresh:3;url=mngtransport.php" );
	}
}
?>

<?php 
if(isset($_POST['uptrnsprtsbmt'])) // Update query
{
$id = $_GET['id'];
$transport_name = mysqli_real_escape_string($con,$_POST['transport_name']);
$transport_person = mysqli_real_escape_string($con,$_POST['transport_person']);
$transport_contact = mysqli_real_escape_string($con,$_POST['transport_contact']);
$transport_altno = mysqli_real_escape_string($con,$_POST['transport_altno']);
$transport_mail = mysqli_real_escape_string($con,$_POST['transport_mail']);
$transport_address = mysqli_real_escape_string($con,$_POST['transport_address']);

$up= "UPDATE `prj_transport` SET `transport_name` = '$transport_name', `transport_person` = '$transport_person',`transport_contact` = '$transport_contact', `transport_altno` = '$transport_altno', `transport_mail`='$transport_mail', `transport_address`='$transport_address' WHERE `id`=".$id;

$upsql = mysqli_query($con , $up);
if($upsql) { 
$msg="Transport Details Updated Successfully."; 
}
}
?>

<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `prj_transport` where `id`=".$id);
$row = mysqli_fetch_object($fetch);
}
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Transport Details :"; } else { echo "Transport Details :" ;} ?> : Suryam Group</title>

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
		
		$("#trnsprtsbmt").click(function(){
			
			var transport_name = $("#transport_name").val();

			if( transport_name ==''){
			$('#transport_name').css("border","2px solid #ec1313");
			alert("Select Transport Name");
			$('#transport_name').focus();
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Transport Details :"; } else { echo "Transport Details :" ;} ?></h4>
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
					<button onClick='javascript:location.href="mngtransport.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>Transport Details:</b></h5></legend>
					<div class="col-lg-12">
	                    <div class="col-lg-4">
							<div class="form-group">
		                      <label for="transport_name">Transport Name</label>
							  <input type="text" class="form-control" name="transport_name" id="transport_name" placeholder="Enter Transport Name" value="<?php if(isset($_GET['id'])){echo $row->transport_name; } ?>">
		                    </div>
						</div>
						<div class="col-lg-4">
							<div class="form-group">
		                      <label for="transport_person">Contact Person</label>
							  <input type="text" class="form-control" name="transport_person" id="transport_person" placeholder="Enter Transport Contact Person" value="<?php if(isset($_GET['id'])){echo $row->transport_person; } ?>">
		                    </div>
						</div> 
						<div class="col-lg-2">	
							<div class="form-group"> 
								<label for="transport_contact">Mobile No</label>
								<input type="number" class="form-control" name="transport_contact" id="transport_contact" placeholder="Enter Transport Contact No" value="<?php if(isset($_GET['id'])){echo $row->transport_contact; } ?>">
							</div>
						</div>
						<div class="col-lg-2">	
							<div class="form-group">
		                      <label for="transport_altno">Alternate Contact No</label>
							  <input type="text" class="form-control" name="transport_altno" id="transport_altno" placeholder="Enter Transport Alternate Contact No" value="<?php if(isset($_GET['id'])){echo $row->transport_altno; } ?>">
		                    </div>
						</div>
						<div class="col-lg-4">	
							<div class="form-group">
		                      <label for="transport_mail">Mail ID</label>
							  <input type="text" class="form-control" name="transport_mail" id="transport_mail" placeholder="Enter Transport Mail ID" value="<?php if(isset($_GET['id'])){echo $row->transport_mail; } ?>">
		                    </div>
						</div>
						<!-- <div class="col-lg-4">	
							<div class="form-group">
		                      <label for="vendor_pan">PAN No</label>
							  <input type="text" class="form-control" name="vendor_pan" id="vendor_pan" placeholder="Enter Vendor PAN No" value="<?php //if(isset($_GET['id'])){echo $row->vendor_pan; } ?>">
		                    </div>
						</div> -->
						<div class="col-lg-4">
							<div class="form-group">
		                      <label for="transport_address">Address</label>
							  <textarea class="form-control" name="transport_address" id="transport_address" style="resize: none;" placeholder="Enter Address"><?php if(isset($_GET['id'])){echo $row->transport_address; } ?></textarea>
		                    </div>
						</div>
					</div>

					<!-- <div class="col-lg-12">
						<div class="col-lg-4">
							<div class="form-group">
		                      <label for="vendor_bank">Bank Name, Branch</label>
							  <input type="text" class="form-control" name="vendor_bank" id="vendor_bank" placeholder="Enter Vendor Bank and Branch Name" value="<?php //if(isset($_GET['id'])){echo $row->vendor_bank; } ?>">
		                    </div>
						</div>
						<div class="col-lg-4">
							<div class="form-group">
		                      <label for="vendor_account">Account No</label>
							  	<input type="text" class="form-control" name="vendor_account" id="vendor_account" placeholder="Enter Vendor Account No" value="<?php //if(isset($_GET['id'])){echo $row->vendor_account; } ?>">
		                    </div>
						</div>
						<div class="col-lg-4">
							<div class="form-group">
		                      <label for="vendor_ifsc">IFSC Code</label>
							  	<input type="text" class="form-control" name="vendor_ifsc" id="vendor_ifsc" placeholder="Enter Vendor Account IFSC Code" value="<?php //if(isset($_GET['id'])){echo $row->vendor_ifsc; } ?>">
		                    </div>
						</div>
					</div> -->
				</fieldset>

				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "uptrnsprtsbmt";} else{echo "trnsprtsbmt";} ?>" id="trnsprtsbmt"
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
