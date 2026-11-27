<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>View Loan Details: Suryam Group</title>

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
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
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
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../header.php'); // include Header Portion ?>
             
        <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-align: center;">View Loan Details</h3>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <?php
          $lid = $_GET['id'];
          $sql_fetch = mysqli_query($con,"SELECT x.*, y.*, z.`supplier_name` FROM `fin_inv_proc_supplier` x, `fin_inv_proc_meterial` y, `prj_supplier` z WHERE x.`id`=y.`inv_supplier_id` AND x.`suplr_id`= z.`id` AND x.`status`='1' AND x.`id`='$lid'");
          $fetch = mysqli_fetch_object($sql_fetch);
        ?>
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->    
    		<span style="float:right;">
    		  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
    		</span>

			<fieldset style="margin-left: 10px;">
        <legend><h5><b style="color: #148c98;">Invoice Details :</b></h5></legend>	
    			<div class="col-lg-12">
            <div class="col-lg-6">
              <div class="form-group">
                <label for="orgname">Challan / Invoice No. </label>
                <?php echo $fetch->challan_no; ?>
              </div>
            </div>
            <div class="col-lg-6">        
              <div class="form-group">
                <label for="loanfrom">Supplier Name: </label>
                <?php echo $fetch->supplier_name; ?>
              </div>
            </div>

            <div class="col-lg-6">				
        			<div class="form-group">
                <label for="bnkname">P.O No. : </label>
                <?php echo $fetch->po_no; ?>
              </div>
    				</div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label for="branch">Challan Date: </label>
                <?php echo $fetch->challan_dt; ?>
              </div>
            </div>    
            <div class="col-lg-6">              
              <div class="form-group">
                <label for="ifsc">Transit Reference No.: </label>
                <?php echo $fetch->transit_ref_no; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label for="location">Dispatch Date: </label>
                <?php echo $fetch->dispatch_dt; ?>
              </div>
            </div>

    
    			</div>			
				</fieldset>
				
	

        <fieldset style="margin-left: 10px;">
          <legend><h5><b style="color: #148c98;">Meterial Details :</b></h5></legend> 
          <div class="col-lg-12">
            <div class="col-lg-12">              
              <div class="form-group">
                <table id="myTable" class="table table-striped table-bordered" width="100%">
				   <thead>
				  <tr>
				  <th style="text-align:center;">SL No.</th>
				  <th style="text-align:center;">Description</th>
				  <th style="text-align:center;">HSN Code</th>
				  <th style="text-align:center;">UOM</th>
				  <th style="text-align:center;">QTY Billed</th>
				  <th style="text-align:center;">QTY Actual</th>
				  <th style="text-align:center;">Rate</th>
				  <th style="text-align:center;">Total</th>
				  </tr>
				 </thead>
				 <tbody>
	   <?php
	   	$i = 0;
	    $sql_fetchs = mysqli_query($con,"SELECT * FROM fin_inv_proc_meterial where status='1' and inv_supplier_id='$lid'");
	    while ($fetchs = mysqli_fetch_object($sql_fetchs)){
		  ?>
				<tr>
		        <td><?php echo $i; ?></td>
		        <td><?php echo $fetchs->descp; ?></td>
		        <td><?php echo $fetchs->hsn; ?></td>
			    <td><?php echo $fetchs->uom; ?></td>
			    <td><?php echo $fetchs->qty_billed; ?></td>
			    <td><?php echo $fetchs->qty_actual; ?></td> 
			    <td><?php echo $fetchs->rate; ?></td> 
			    <td><?php echo $fetchs->total; ?></td> 
                </tr>
              <?php 
			  $i++; 
			  }
			  ?>
				 </tbody>			  
				 </table>			  
              </div>
            </div>
          </div>
        </fieldset>

        <fieldset style="margin-left: 10px;">
          <legend><h5><b style="color: #148c98;">Description :</b></h5></legend> 
          <div class="col-lg-12">
            <div class="col-lg-6">
              <div class="form-group">
                <label for="ifsc">Description For Commercial: </label>
                <?php echo $fetch->descp_for_commercial; ?>
              </div>
            </div>
            <div class="col-lg-6">
              <label for="ifsc">Description For Finance: </label>
              <?php echo $fetch->descp_for_finance; ?>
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
