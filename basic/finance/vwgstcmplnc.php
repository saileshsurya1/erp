<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php

    $history="-1";
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>View GST Compliance: Suryam Group</title>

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

        <?php
          $id = $_GET['id'];
          $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_gst_compliance` WHERE `status`='1' AND `id`=".$id);
          $fetch = mysqli_fetch_object($sql_fetch);
        ?>

        <div id="page-wrapper">
      		<div class="row">
            <div class="col-lg-12">
              <div class="col-lg-12">
                <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">GST Compliance Details</h3>
              </div>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
          <!-- Body Starts Here -->

        		<span style="float:right;">
              <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
        		</span>

            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>

            <div class="row">
              <fieldset>
                <legend><h5><b style="color: #148c98; margin-left: 20px;">GST Sheet For Purchase</b></h5></legend>
                <div class="col-lg-12">
                  <div class="row" style="margin-left: 5px;">
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Date: </label>
                        <?php echo $fetch->purdt; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Invoice No.: </label>
                        <?php echo $fetch->invoiceno; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Party Name: </label>
                        <?php echo $fetch->partynm; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>GSTIN No.: </label>
                        <?php echo $fetch->gstno; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>HSN/SAC: </label>
                        <?php echo $fetch->hsnsac; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>State: </label>
                        <?php echo $fetch->statenm; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>E-WAY Bill No.: </label>
                        <?php echo $fetch->ewaybillno; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Basic Amount: </label>
                        <?php echo "₹ ".$fetch->basicamt; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Input CGST: </label>
                        <?php echo "₹ ".$fetch->incgst; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Input SGST: </label>
                        <?php echo "₹ ".$fetch->insgst; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Input IGST: </label>
                        <?php echo "₹ ".$fetch->inigst; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Total Input GST Amount: </label>
                        <?php echo "₹ ".$fetch->ttlgstamt; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Total Amount (Basic + GST): </label>
                        <?php echo "₹ ".$fetch->ttlamt; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>GSTR-2A Status: </label>
                        <?php echo $fetch->gststatus; ?>
                      </div>
                    </div>
                  </div>
                </div>
              </fieldset>

              <fieldset>
                <legend><h5><b style="color: #148c98; margin-left: 20px;">GST Sheet For Sales</b></h5></legend>
                <div class="col-lg-12">
                  <div class="row" style="margin-left: 5px;">
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Date: </label>
                        <?php echo $fetch->salesdt; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Invoice No.: </label>
                        <?php echo $fetch->invcnum; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Party Name: </label>
                        <?php echo $fetch->partyname; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>GSTIN No.: </label>
                        <?php echo $fetch->gstin; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>HSN/SAC: </label>
                        <?php echo $fetch->sachsn; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>State: </label>
                        <?php echo $fetch->statename; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>E-WAY Bill No.: </label>
                        <?php echo $fetch->ewaybill; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Basic Amount: </label>
                        <?php echo "₹ ".$fetch->basic; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Output CGST: </label>
                        <?php echo "₹ ".$fetch->outcgst; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Output SGST: </label>
                        <?php echo "₹ ".$fetch->outsgst; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Output IGST: </label>
                        <?php echo "₹ ".$fetch->outigst; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Total Output GST Amount: </label>
                        <?php echo "₹ ".$fetch->ttlgst; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Total Amount (Basic + GST): </label>
                        <?php echo "₹ ".$fetch->totalamt; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>GST Payable (Total Output GST - Total Input GST): </label>
                        <?php echo "₹ ".$fetch->gstpayable; ?>
                      </div>
                    </div>
                  </div>
                </div>
              </fieldset>
            </div>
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

