<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>View Deposit From Other Accounts: Suryam Group</title>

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
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-align: center;">View Deposit From Other Accounts</h3>
          </div>
          <!-- /.col-lg-12 -->
        </div>
                <?php	
                  $accid= $_GET['accid'];
                  $txncd = $_GET['txn'];
                  $sql_fetch = mysqli_query($con,"SELECT x.*,y.paymode,z.fullname,a.prmcontnm FROM `fin_mi_deposit` x, `fin_paymode` y, `mstr_emp` z, `fin_customers` a WHERE x.`rcvdby`=y.`id` AND x.`rcvfrm` =a.`id` AND x.`created_by`=z.`id` AND x.`bnkaccid`='$accid' AND x.`transac_code`='$txncd'");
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
                              <label>Deposit Date: </label>
                              <?php echo $fetch->dpstdt; ?>
                            </div>
                        </div> 
                        <div class="col-lg-6">              
                            <div class="form-group">
                              <label for="regndt">Deposit Amount: </label>
                              &#8377; <?php echo $fetch->dpstamt; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">              
                            <div class="form-group">
                              <label>Received Via: </label>
                              <?php echo $fetch->paymode; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">              
                            <div class="form-group">
                              <label>From Account: </label>
                              <?php echo $fetch->frmaccnt; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">              
                            <div class="form-group">
                              <label>Received From: </label>
                              <?php echo $fetch->prmcontnm; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">              
                            <div class="form-group">
                              <label>Reference: </label>
                              <?php echo $fetch->refer; ?>
                            </div>
                        </div>
                        <div class="col-lg-12">              
                            <div class="form-group">
                              <label>Description: </label>
                              <?php echo $fetch->description; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">              
                          <div class="form-group">
                            <label>Attachment: </label>
                            <!-- <a style="text-decoration: none;" href="dwnldoc.php?id=<?php // echo $fetch->id; ?>&&download_file=<?php // echo $fetch->ocdoc; ?>"><strong><?php // echo $fetch->ocdoc; ?></strong></a> -->
                            <table class="table table-bordered table-responsive">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Documents</th>
                                </tr>
                              </thead>
                              <?php
                                $sl = 1;
                                $docsqr = mysqli_query($con, "SELECT * FROM `fin_mi_deposit_attachments` WHERE `unq_code`='$fetch->unique_code'");
                                $count_docs = mysqli_num_rows($docsqr);

                                if ($count_docs > 0) {
                                   while ($docs = mysqli_fetch_object($docsqr)) {
                              ?>
                              <tbody>
                                <tr>
                                  <td><?php echo $sl; ?></td>
                                  <td>
                                    <strong><a style="text-decoration: none;" href="dwndptdocs.php?id=<?php echo $docs->id; ?>&&download_file=<?php echo $docs->dpstattach; ?>"><?php echo $docs->dpstattach; ?></a></strong>
                                  </td>
                                </tr>
                              </tbody>
                              <?php
                                  $sl++;
                                  }
                                } else { ?>
                              <tbody>
                                <tr>
                                  <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>
                                </tr>
                              </tbody>
                              <?php } ?>
                            </table>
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
