<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>View Vendor Advance: Suryam Group</title>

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
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-align: center;">View Vendor Advance</h3>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <?php	
          $accid= $_GET['accid'];
          $txncd = $_GET['txn'];
          $sql_fetch = mysqli_query($con,"SELECT a.*, b.vendor_name, c.sname, d.fullname, e.paymode FROM `fin_mo_vendor_advance` a, `prj_vendor` b, `prj_state` c, `mstr_emp` d, `fin_paymode` e  WHERE a.`vendornm`=b.`id` AND a.`splysrc`=c.`id` AND a.`created_by`=d.`id` AND a.`paidvia`=e.`id` AND a.`status`='1' AND a.`bnkaccid`='$accid' AND a.`transac_code`='$txncd'");
          $fetch = mysqli_fetch_object($sql_fetch);
        ?>

        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
  		<span style="float:right;">
  		  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
  		</span>
			<fieldset style="margin-left: 10px;">
        <legend><h5><b style="color: #148c98;">Details :</b></h5></legend>	
    			<div class="col-lg-12">
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Vendor Name: </label>
                <?php echo $fetch->vendor_name; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>GST Treatment: </label>
                <?php echo $fetch->gstrt; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Source Of Supply: </label>
                <?php echo $fetch->sname; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Destination Of Supply: </label>
                <?php
                  $destid = $fetch->destsply;
                  $dsqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$destid'");
                  $fthds = mysqli_fetch_object($dsqr);
                  echo $fthds->sname;
                ?>
              </div>
            </div>
            <div class="col-lg-12">              
              <div class="form-group">
                <label>Description Of Supply: </label>
                <?php echo $fetch->splydesc; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Vendor Advance Amount: </label>
                &#8377; <?php echo $fetch->vadvamt; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Reverse Charge: </label>
                <?php echo $fetch->revcharge; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Advance Date: </label>
                <?php echo $fetch->vadvdt; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Reference#: </label>
                <?php echo $fetch->vadvrfrnc; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Paid Via: </label>
                <?php echo $fetch->paymode; ?>
              </div>
            </div>
            <div class="col-lg-12">              
              <div class="form-group">
                <label>Description: </label>
                <?php echo $fetch->vadvrfrnc; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Created By: </label>
                <?php echo $fetch->fullname; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Created On: </label>
                <?php echo $fetch->created_on; ?>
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
