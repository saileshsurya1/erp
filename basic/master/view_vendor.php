<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Order Details: Suryam Group</title>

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
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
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
                        <h4 class="page-header">View Vendor Details</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php	
        $id=$_GET['id'];
        $sql_fetch = mysqli_query($con,"SELECT * FROM `prj_vendor` WHERE id = '$id'");
        $fetch = mysqli_fetch_object($sql_fetch);
        ?>			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
		</span>	 	
				<fieldset>
                    <legend>
                      <h5>
                        <b>Vendor Details:-</b>
                      </h5>
                    </legend>	
				        <div class="container">
                            <div class="col-lg-12">
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="vendor_name">Name Of Vendor: </label>
                                        <?php echo $fetch->vendor_name; ?>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                  <div class="form-group">
                                    <label for="vendor_altno">Vendor Code: </label>
                                    <?php echo $fetch->vendor_code; ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">  
                                    <div class="form-group">
                                        <label for="tin_no">GST No: </label>
                                        <?php echo $fetch->tin_no;?>
                                    </div>
                                </div>
                                <div class="col-lg-2">  
                                    <div class="form-group">
                                        <label for="vendor_contact">Mobile No: </label>
                                        <?php echo $fetch->vendor_contact ; ?>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                  <div class="form-group">
                                    <label for="vendor_altno">Alternate No: </label>
                                    <?php echo $fetch->vendor_altno; ?>
                                  </div>
                                </div>
                                
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="vendor_mail">Mail ID: </label>
                                  <?php echo $fetch->vendor_mail; ?>
                                </div>
                              </div>
                              <div class="col-lg-2">
                                <div class="form-group">
                                  <label for="vendor_address">Address: </label>
                                  <?php echo $fetch->vendor_address;?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="vendor_address">Contact Name: </label>
                                  <?php echo $fetch->contact_name;?>
                                </div>
                              </div>
                              <div class="col-lg-2">
                                <div class="form-group">
                                  <label for="vendor_address">Designation: </label>
                                  <?php echo $fetch->desgn;?>
                                </div>
                              </div>
                              <div class="col-lg-2">
                                <div class="form-group">
                                  <label for="vendor_address">PIN: </label>
                                  <?php echo $fetch->pin;?>
                                </div>
                              </div>
                              
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="vendor_address">Branch Address: </label>
                                  <?php echo $fetch->brnch_addrs;?>
                                </div>
                              </div>
                              <div class="col-lg-2">
                                <div class="form-group">
                                  <label for="vendor_pan">PAN No: </label>
                                  <?php echo $fetch->vendor_pan;?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="vendor_bank">Bank Name, Branch: </label>
                                  <?php echo $fetch->vendor_bank; ?>
                                </div>
                              </div>
                              <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="vendor_account">Account Name: </label>
                                    <b><?php echo $fetch->vendor_account; ?></b>
                                </div>
                              </div>
                              <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="vendor_ifsc">IFSC No: </label>
                                    <b><?php echo $fetch->vendor_ifsc; ?></b>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="skilled_labour">Skilled Labour: </label>
                                  <?php echo $fetch->skilled_labour." Nos"; ?>
                                </div>
                              </div>
                              <div class="col-lg-2">
                                <div class="form-group">
                                  <label for="unskilled_labour">Unskilled Labour: </label>
                                  <?php echo $fetch->unskilled_labour." Nos"; ?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="electrician">Electrician: </label>
                                  <?php echo $fetch->electrician." Nos"; ?>
                                </div>
                              </div>
                              <div class="col-lg-2">
                                <div class="form-group">
                                  <label for="plumber">Plumber: </label>
                                  <?php echo $fetch->plumber." Nos"; ?>
                                </div>
                              </div>
                              <div class="col-lg-2">
                                <div class="form-group">
                                  <label for="mason">Mason: </label>
                                  <?php echo $fetch->mason." Nos"; ?>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="vendor_item">Item Name: </label>
                                  <?php echo $fetch->vendor_item; ?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="vendor_rate">Rate: </label>
                                  <?php echo $fetch->vendor_rate; ?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="vendor_engaged">To be Engaged in: </label>
                                  <?php echo $fetch->vendor_engaged; ?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="vendor_distance">Distance From Site: </label>
                                  <?php echo $fetch->vendor_distance." Kms"; ?>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label for="vendor_tnc">Terms and Conditions: </label>
                                  <?php echo $fetch->vendor_tnc; ?>
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label for="sup_remarks">Supervisor Remarks : </label>
                                  <?php echo $fetch->sup_remarks; ?>
                                </div>
                              </div>
                            </div>            
                        </div>
				</fieldset>
				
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

    </body>
</html>
