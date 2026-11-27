<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<?php 
          $id=$_GET['id'];
          $query = mysqli_query($con,"SELECT x.*,y.`custmr_name`,z.`invce_no`,a.`sname`,b.`distname` FROM `crmmed_payment_entry` x,`crmmed_enquiry` y,`crmmed_proforma_invoice` z,`crmwtp_state` a,`crmwtp_district` b WHERE x.`customer_id`=y.`id` AND x.`inv_id` =z.`id` AND x.`state_id`=a.`id` AND x.`dist_id` = b.`id` AND x.`status`='1' AND x.`id`=".$id);
          $fetch = mysqli_fetch_object($query);
?> 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Payment Entry: Suryam Group</title>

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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">View Details</h4>
<span style="float:right;">
    <button onClick='javascript:location.href="mngpaymntentry.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
    </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
  
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
	 	
				<fieldset>
                    <legend><h5><b>Basic info:-</b></h5></legend>	


                     <div class="col-lg-12">
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Costumer Code: </label>
                        <?php echo $fetch->customer_id; ?>
                    </div>
              </div>
          <div class="col-lg-3">  
                    <div class="form-group">
                      <label for="Price">Costumer Name: </label>
                      <?php echo $fetch->custmr_name; ?>
                     
            </div>
          </div>
          <div class="col-lg-3">  
                    <div class="form-group">
                      <label for="Price">Invoice Number: </label>
                      <?php echo $fetch->invce_no; ?>
                     
            </div>
          </div>
        </div>
        <div class="col-lg-12">
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Address: </label>
                        <?php echo $fetch->addrss; ?>
                    </div>
              </div>
          <div class="col-lg-3">  
                    <div class="form-group">
                      <label for="Price">State: </label>
                      <?php echo $fetch->sname; ?>
                     
            </div>
          </div>
          <div class="col-lg-3">  
                    <div class="form-group">
                      <label for="Price">District: </label>
                      <?php echo $fetch->distname; ?>
                     
            </div>
          </div>
        </div>
        <div class="col-lg-12">
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Mobile No.: </label>
                        <?php echo $fetch->mob_no; ?>
                    </div>
              </div>
          <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Email: </label>
                      <?php echo $fetch->email; ?>
                     
            </div>
          </div>
        </div>
         <div class="col-lg-12">
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Order Date: </label>
                        <?php echo $fetch->ordr_date; ?>
                    </div>
              </div>
          <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Bank Name: </label>
                      <?php echo $fetch->bank_nme; ?>
                     
            </div>
          </div>
        </div>
                 <div class="col-lg-12">
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Branch Name: </label>
                        <?php echo $fetch->brnch_nme; ?>
                    </div>
              </div>
          <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">IFSC Code: </label>
                      <?php echo $fetch->ifsc_code; ?>
                     
            </div>
          </div>
        </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Deposite Date: </label>
                        <?php echo $fetch->deposte_date; ?>
                    </div>
              </div>
          <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Cheque/UTR No.: </label>
                      <?php echo $fetch->chq_utr_no; ?>
                     
            </div>
          </div>
        </div>
        <div class="col-lg-12">
                    <div class="col-lg-4">        
            <div class="form-group">
                      <label for="Product">Amount Value/Deposite Amount: </label>
                        <?php echo $fetch->amnt_val; ?>
                    </div>
              </div>
          <div class="col-lg-4">  
                    <div class="form-group">
                      <label for="Price">Total Amount: </label>
                      <?php echo $fetch->totl_amnt; ?>
                     
            </div>
          </div>
             <div class="col-lg-4">  
                    <div class="form-group">
                      <label for="Price">Difference Amount: </label>
                      <?php echo $fetch->dffrnc_amnt; ?>
                     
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