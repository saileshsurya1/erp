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



    <title>View Payment Approval Details: Suryam Group</title>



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

        $sql_fetch = mysqli_query($con,"SELECT x.*, y.fullname FROM `fin_payaprv_amount` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`id`='$id'");

        $fetch = mysqli_fetch_object($sql_fetch);

      ?>



      <div id="page-wrapper">

    		<div class="row">

          <div class="col-lg-12">

            <div class="col-lg-12">

              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Payment Approval Details</h3>

            </div>

          </div>

        </div>

        <!-- /.row -->



        <div class="row">

        <!-- Body Starts Here -->

      		<span style="float:right;">

            <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>

      		</span>



          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>



          <div class="col-lg-12">

            <fieldset>

              <legend><h5><b style="color: #148c98;">Amount Details</b></h5></legend>

              <div class="row">

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Minimum Amount: </label>

                    &#x20B9; <?php echo $fetch->minamt; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Maximum Amount: </label>

                    &#x20B9; <?php echo $fetch->maxamt; ?>

                  </div>

                </div>

                <div class="col-lg-12">

                  <div class="form-group">

                    <label>Total Approval Stages: </label>

                    <?php echo $fetch->total_stage; ?>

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



            <fieldset>

              <legend><h5><b style="color: #148c98;">Stages & Employees Details</b></h5></legend>

              <div class="row">

                <div class="col-lg-8">

                  <table class="table table-bordered">

                    <thead style="font-weight: bolder; text-align: center;">

                      <tr>

                        <td>Approval Stages</td>

                        <td>Employee Names</td>

                      </tr>

                    </thead>

                    <?php

                      if (isset($_GET['id'])) {

                        $amnt = $_GET['id'];

                        $stgqr = mysqli_query($con, "SELECT DISTINCT `stage` FROM `fin_payaprv_emp` WHERE `amtid`='$amnt' ORDER BY `id` ASC");

                        $cnt = mysqli_num_rows($stgqr);



                        if ($cnt > 0) {

                          while ($gtstg = mysqli_fetch_object($stgqr)) {

                    ?>

                    <tbody>

                      <tr>

                        <td>

                          <?php 

                            $stgnm = $gtstg->stage; 

                            $stnmqr = mysqli_query($con, "SELECT * FROM `fin_payaprv_stage` WHERE `id`='$stgnm'");

                            $fchstnm = mysqli_fetch_object($stnmqr);

                            echo $fchstnm->stagenm;

                          ?>

                        </td>

                        <td>

                          <?php 

                            $amid = $_GET['id'];

                            $stgid = $gtstg->stage;

                            $empqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='$stgid' ORDER BY x.`id` ASC");

                            $cntemp = mysqli_num_rows($empqr);

                            if ( $cntemp > 0) {

                              while ($gtempnm = mysqli_fetch_object($empqr)) {

                                echo "<li>".$gtempnm->fullname."</li>";

                              }

                            }

                          ?>

                        </td>

                      </tr>

                    </tbody>

                    <?php } } } ?>

                  </table>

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



