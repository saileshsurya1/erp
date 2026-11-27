<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Job Order Details: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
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
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">View Job Order Details</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php	
        $id=$_GET['id'];
        $sql_fetch = mysqli_query($con,"SELECT x.*,y.`pname`,z.`type_of_work`,a.`vendor_name` FROM `prj_job_order_rqst` x, `prj_project` y, `prj_manpower_tow` z, `prj_vendor` a WHERE x.`id` = $id AND x.`pr_id` = y.`id` AND x.`bm` = z.`id` AND x.`ven_id` = a.`id` AND x.`status` = '1' ORDER BY x.`id`");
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
                        <b>Job Order Details:-</b>
                      </h5>
                    </legend>	
				        
                            <div class="container">
                                <div class="col-lg-12">
                                <div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="prj_name">Project Name: </label>
                                        <?php echo $fetch->pname; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">  
                                    <div class="form-group">
                                        <label for="cst_cntr">Cost Centre: </label>
                                        <?php echo $fetch->cst_cntr;?>
                                    </div>
                                </div>
                                <div class="col-lg-4">  
                                    <div class="form-group">
                                        <label for="bms">Billing Milestone: </label>
                                        <?php echo $fetch->type_of_work ; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12" style="margin-top: 20px;">
                                <div class="col-lg-4">
                                  <div class="form-group">
                                    <label for="vendor_name">Vendor Name: </label>
                                    <?php echo $fetch->vendor_name; ?>
                                  </div>
                                </div>
                                <div class="col-lg-4">
                                  <div class="form-group">
                                    <label for="vendor_id">Vendor ID: </label>
                                    <?php echo $fetch->vendor_id; ?>
                                  </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                      <label for="ven_mob">Mobile No: </label>
                                      <?php echo $fetch->ven_mob; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                      <label for="ven_gst">GST No: </label>
                                      <?php echo $fetch->ven_gst; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                      <label for="ven_pan">PAN No: </label>
                                      <?php echo $fetch->ven_pan; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-4">
                                <div class="form-group">
                                  <label for="ven_accnt">Bank Account No: </label>
                                  <?php echo $fetch->ven_accnt;?>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                  <label for="ven_bnknm">Bank Name: </label>
                                  <?php echo $fetch->ven_bnknm;?>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                  <label for="ven_ifsc">IFSC Code: </label>
                                  <?php echo $fetch->ven_ifsc;?>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                  <label for="ven_addrs">Address: </label>
                                  <?php echo $fetch->ven_addrs;?>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-4">
                                <div class="form-group">
                                  <label for="descp">Desc: </label>
                                  <?php echo $fetch->descp; ?>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="qty">Qty: </label>
                                    <?php echo $fetch->qty; ?>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="uom">UOM: </label>
                                    <?php echo $fetch->uom; ?>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="unit_rate">Unit Rate: </label>
                                    <?php echo $fetch->unit_rate; ?>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="total">Total: </label>
                                    <?php echo $fetch->total; ?>
                                </div>
                              </div>
                            </div>

                            <div class="col-lg-12">
                              <div class="col-lg-4">
                                <div class="form-group">
                                  <label for="agreed_rate">Agreed Rate: </label>
                                  <?php echo $fetch->agreed_rate; ?>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="gst_prcnt">GST: </label>
                                    <?php echo $fetch->gst_prcnt." %"; ?>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="total_amt">Total Amount: </label>
                                    <?php echo $fetch->total_amt; ?>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="terms">Terms & Conditons: </label>
                                    <?php echo $fetch->terms; ?>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="remarks">Remarks: </label>
                                    <?php echo $fetch->remarks; ?>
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
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
