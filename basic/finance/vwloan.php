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
          $sql_fetch = mysqli_query($con,"SELECT x.*, y.organisation FROM `fin_loan` x, `prj_organisation` y WHERE x.`orgname`=y.`id` AND x.`status`='1' AND x.`id`='$lid'");
          $fetch = mysqli_fetch_object($sql_fetch);
        ?>
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->    
    		<span style="float:right;">
    		  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
    		</span>

			<fieldset style="margin-left: 10px;">
        <legend><h5><b style="color: #148c98;">Bank Details :</b></h5></legend>	
    			<div class="col-lg-12">
            <div class="col-lg-6">
              <div class="form-group">
                <label for="orgname">Organisation Name: </label>
                <?php echo $fetch->organisation; ?>
              </div>
            </div>
            <div class="col-lg-6">        
              <div class="form-group">
                <label for="loanfrom">Loan Taken From: </label>
                <?php echo $fetch->loanfrom; ?>
              </div>
            </div>
          <?php
            if ($fetch->bnkname != 0) {
              $bid = $fetch->bnkname;
              $bnkdtlsqr = mysqli_query($con, "SELECT x.*, y.lname FROM `fin_bank` x, `fin_location` y WHERE x.`location`=y.`id` AND x.`id`='$bid'");
              $gtbnkdtls = mysqli_fetch_object($bnkdtlsqr);
          ?>
            <div class="col-lg-6">				
        			<div class="form-group">
                <label for="bnkname">Bank Name: </label>
                <?php echo $gtbnkdtls->bnkname; ?>
              </div>
    				</div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label for="branch">Branch Name: </label>
                <?php echo $gtbnkdtls->branch; ?>
              </div>
            </div>    
            <div class="col-lg-6">              
              <div class="form-group">
                <label for="ifsc">IFSC Code of The Branch: </label>
                <?php echo $gtbnkdtls->ifsc; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label for="location">Bank Location: </label>
                <?php echo $gtbnkdtls->lname; ?>
              </div>
            </div>

          <?php 
            } 

            else { 
              $nid = $fetch->nbfcnm;
              $nbfcdtlsqr = mysqli_query($con, "SELECT x.*, y.lname FROM `fin_nbfc` x, `fin_location` y WHERE x.`locatn`=y.`id` AND x.`id`='$nid'");
              $gtnbfcdtls = mysqli_fetch_object($nbfcdtlsqr);
          ?>
            <div class="col-lg-6">        
              <div class="form-group">
                <label for="nbfcname">NBFC/Other Name: </label>
                <?php echo $gtnbfcdtls->nbfcname; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label for="locatn">NBFC Location: </label>
                <?php echo $gtnbfcdtls->lname; ?>
              </div>
            </div>
          <?php } ?>
    			</div>			
				</fieldset>

        <fieldset style="margin-left: 10px;">
          <legend><h5><b style="color: #148c98;">Loan Details :</b></h5></legend> 
          <div class="col-lg-12">
            <div class="col-lg-4">              
              <div class="form-group">
                <label for="bnkname">Loan Account Number: </label>
                <?php echo $fetch->laccn; ?>
              </div>
            </div>
            <div class="col-lg-4">              
              <div class="form-group">
                <label for="branch">Date of Sanction: </label>
                <?php echo $fetch->sancdt; ?>
              </div>
            </div>
            <div class="col-lg-4">              
              <div class="form-group">
                <label for="ifsc">Sanction Amount: </label>
                <?php echo "₹ ".number_format($fetch->sancamt, 2); ?>
              </div>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-4">              
              <div class="form-group">
                <label for="bnkname">Amount Received: </label>
                <?php echo "₹ ".number_format($fetch->amtrcv, 2); ?>
              </div>
            </div>
            <div class="col-lg-4">              
              <div class="form-group">
                <label for="branch">Processing Fee: </label>
                <?php echo "₹ ".number_format($fetch->prfee, 2); ?>
              </div>
            </div>
            <div class="col-lg-4">              
              <div class="form-group">
                <label for="ifsc">Insurance Amount & Other DED: </label>
                <?php echo "₹ ".number_format($fetch->incamt, 2); ?>
              </div>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-4">              
              <div class="form-group">
                <label for="bnkname">Returnable Amount: </label>
                <?php echo "₹ ".number_format($fetch->retamt, 2); ?>
              </div>
            </div>
            <div class="col-lg-4">              
              <div class="form-group">
                <label for="branch">Rate of Interest: </label>
                <?php echo $fetch->intrate." %"; ?>
              </div>
            </div>
            <div class="col-lg-4">              
              <div class="form-group">
                <label for="ifsc">Tenure: </label>
                <?php echo $fetch->tenure; ?>
              </div>
            </div>
          </div>
        </fieldset>

        <fieldset style="margin-left: 10px;">
          <legend><h5><b style="color: #148c98;">EMI Details :</b></h5></legend> 
          <div class="col-lg-12">
            <div class="col-lg-4">
              <div class="form-group">
                <label for="ifsc">EMI Starting Date: </label>
                <?php echo $fetch->emistdt; ?>
              </div>
            </div>
            <div class="col-lg-4">
              <label for="ifsc">EMI End Date: </label>
              <?php echo $fetch->emidt; ?>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label for="ifsc">EMI Amount: </label>
                <?php echo "₹ ".number_format($fetch->emiamt, 2); ?>
              </div>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-4">
              <div class="form-group">
                <label for="ifsc">No. of EMI: </label>
                <?php echo $fetch->eminum; ?>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label for="ifsc">Total Interest Paid: </label>
                <?php echo "₹ ".number_format($fetch->intpaidt, 2); ?>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label for="ifsc">EMI Payment Mode: </label>
                <?php echo $fetch->emipaymode; ?>
              </div>
            </div>
          </div>
          <div class="col-lg-12">
            <?php 
              $sql_qry = mysqli_query($con,"SELECT `bnkname` FROM `fin_bank` WHERE `id`=".$fetch->paybank);
              $fth_paybank = mysqli_fetch_object($sql_qry);
            ?>
            <div class="col-lg-12">
              <div class="form-group">
                <label for="ifsc">Payment Made From Bank & Branch: </label>
                <?php echo $fth_paybank->bnkname; ?>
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
