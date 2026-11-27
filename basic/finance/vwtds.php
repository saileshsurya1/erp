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

    <title>View TDS: Suryam Group</title>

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
          $sql_fetch = mysqli_query($con, "SELECT x.*, y.* FROM `fin_tds_vendor` x, `prj_vendor` y WHERE x.`vendor_id`=y.`id` AND x.`status`='1' AND x.`id`='$id'");
          $fetch = mysqli_fetch_object($sql_fetch);
        ?>

        <div id="page-wrapper">
      		<div class="row">
            <div class="col-lg-12">
              <div class="col-lg-12">
                <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">TDS Details</h3>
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
                <legend><h5><b style="color: #148c98; margin-left: 20px;">Vendor Details</b></h5></legend>
                <div class="col-lg-12">
                  <div class="row" style="margin-left: 5px;">
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Vendor Name: </label>
                        <?php echo $fetch->vendor_name; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>PAN: </label>
                        <?php echo $fetch->vendor_pan; ?>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label>Vendor Type: </label>
                        <?php echo $fetch->vstatus; ?>
                      </div>
                    </div>
                  </div>
                </div>
              </fieldset>

              <fieldset>
                <legend><h5><b style="color: #148c98; margin-left: 20px;">TDS Details</b></h5></legend>
                <div class="col-lg-12">
                  <div class="row" style="margin-left: 5px;">
                    <div class="col-lg-12">
                      <div class="form-group">
                      <?php
                        $finyr = $fetch->finyear;
                        $nxtfinyr = $finyr + 1;
                        $tdsqr = mysqli_query($con, "SELECT * FROM `fin_tds_details` WHERE `unq_code`='$fetch->unique_code' AND `tds_date` BETWEEN '$finyr-04-01' AND '$nxtfinyr-03-31'");

                        $count_tds = mysqli_num_rows($tdsqr);
                      ?>
                        <label style="font-size: 16px;">Financial Year: <?php echo "April ".$finyr." - March ".$nxtfinyr; ?></label>
                        <table class="table table-bordered table-responsive">
                          <thead>
                            <tr style="color: #900c09;">
                              <th>#</th>
                              <th>Month</th>
                              <th>Bill Value</th>
                              <th>TDS Rate</th>
                              <th>TDS Amount</th>
                              <th>Interest Amount</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                              $sl = 1;
                              if ($count_tds > 0) {
                                while ($fchtds = mysqli_fetch_object($tdsqr)) {
                            ?>
                            <tr>
                              <td><?php echo $sl; ?></td>
                              <td>
                                <?php
                                  $tdsdt = explode("-", $fchtds->tds_date);
                                  switch ($tdsdt[1]) {
                                    case 01:
                                      echo "January";
                                      break;

                                    case 02:
                                      echo "February";
                                      break;

                                    case 03:
                                      echo "March";
                                      break;

                                    case 04:
                                      echo "April";
                                      break;

                                    case 05:
                                      echo "May";
                                      break;

                                    case 06:
                                      echo "June";
                                      break;

                                    case 07:
                                      echo "July";
                                      break;

                                    case 08:
                                      echo "August";
                                      break;

                                    case 09:
                                      echo "September";
                                      break;

                                    case 10:
                                      echo "October";
                                      break;

                                    case 11:
                                      echo "November";
                                      break;

                                    case 12:
                                      echo "December";
                                      break;
                                    
                                    default:
                                      echo "NA";
                                  }
                                ?>
                              </td>
                              <td>&#8377; <?php echo $fchtds->billvalue; ?></td>
                              <td><?php echo $fchtds->tdsrate; ?> &#37;</td>
                              <td>&#8377; <?php echo $fchtds->tdsamt; ?></td>
                              <td>&#8377; <?php echo $fchtds->interest; ?></td>
                            </tr>
                            <?php
                                $sl++;
                                }
                              }

                              $totalqry = mysqli_query($con, "SELECT SUM(billvalue) as total_billvalue, SUM(tdsamt) as total_tds, SUM(interest) as total_interest FROM `fin_tds_details` WHERE `unq_code`='$fetch->unique_code' AND `tds_date` BETWEEN '$finyr-04-01' AND '$nxtfinyr-03-31'");

                              $fthtotal = mysqli_fetch_object($totalqry);
                            ?>
                            <tr style="border-top: 3px double;">
                              <th colspan="2" style="color: #900c09;">Total Bill Value:</th>
                              <th>&#8377; <?php echo $fthtotal->total_billvalue; ?></th>
                              <th style="color: #900c09;">Total TDS Amount:</th>
                              <th>&#8377; <?php echo $fthtotal->total_tds; ?></th>
                              <th><span style="color: #900c09;">Total Interest: </span>&#8377; <?php echo $fthtotal->total_interest; ?></th>
                            </tr>
                          </tbody>
                        </table>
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
