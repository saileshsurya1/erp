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

        <title>View Document Upgradation: Suryam Group</title>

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

              $id=$_GET['id'];

              $sql_fetch = mysqli_query($con,"SELECT x.*, y.*, x.dprtmnt as department FROM `tend_docsupgrd` x, `tend_searching` y WHERE x.`srch_id`=y.`id` AND x.`unique_code`=y.`unique_code` AND x.`status`='1' AND x.`id`=".$id);

              $fetch = mysqli_fetch_object($sql_fetch);
            ?>

            <div id="page-wrapper">
          		<div class="row">
                <div class="col-lg-12">
                  <div class="col-lg-12">
                    <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Document Upgradation Details</h3>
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
                  <div class="col-lg-12">
                    <fieldset>
                      <legend><h5><b style="color: #148c98; margin-left: 20px;">Tender Details</b></h5></legend>
                      <div class="col-lg-12">
                        <div class="col-lg-12">
                          <div class="form-group">
                            <label for="tname" style="text-decoration: underline;">Tender Name: </label>
                            <?php echo $fetch->tndrname; ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-12">    
                        <div class="col-lg-6 col-md-6 col-sm-6">
                          <div class="form-group">
                            <label for="tcode">Tender Code: </label>
                            <?php echo $fetch->tndrcode; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                          <div class="form-group">
                            <label for="tnum">Tender Number: </label>
                            <?php echo $fetch->tndrnum; ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-12">
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label for="onsublast">Submission Last Date (Online): </label>
                            <?php echo $fetch->onsubdt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label for="offsublast">Submission Last Date (Offline): </label>
                            <?php echo $fetch->offsubdt; ?>
                          </div>
                        </div>
                      </div>
                    </fieldset>

                    <fieldset>
                      <legend><h5><b style="color: #148c98; margin-left: 20px;">Document Upgradation Details</b></h5></legend>
                      <div class="col-lg-12">
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Name of The Document: </label>
                            <?php echo $fetch->docname; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Current Validation: </label>
                            <?php echo $fetch->crntval; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Expiry Date: </label>
                            <?php echo $fetch->expiredt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Department: </label>
                            <?php echo $fetch->department; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Place: </label>
                            <?php echo $fetch->place; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Concerned Person: </label>
                            <?php 
                              $cp = $fetch->cncrnprsn;
                              $cpqry = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$cp'");
                              $fthcp = mysqli_fetch_object($cpqry);
                              echo $fthcp->fullname;
                            ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Fees/Payments: </label>
                            <?php echo "₹ ".$fetch->fees; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Status of Upgradation: </label>
                            <?php echo $fetch->upgrdsts; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Remarks: </label>
                            <?php echo $fetch->remarks; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Target Date: </label>
                            <?php echo $fetch->trgtdt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Actual Date: </label>
                            <?php echo $fetch->actualdt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Concerned Person: </label>
                            <?php 
                              $hchop = $fetch->hrdcpyho;
                              $hoqry = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$hchop'");
                              $fthhop = mysqli_fetch_object($hoqry);
                              echo $fthhop->fullname;
                            ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Date of Hard Copy Hand Over: </label>
                            <?php echo $fetch->hrdcpyhodt; ?>
                          </div>
                        </div>

                        <div class="col-lg-6 col-md-12">
                          <div class="form-group">
                            <label style="text-decoration: underline;">Documents: </label>
                            <table class="table table-bordered table-responsive">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Documents</th>
                                </tr>
                              </thead>
                              <?php
                                  $sl = 1;
                                  $docsqr = mysqli_query($con, "SELECT * FROM `tend_docsupgrd_docs` WHERE `unq_code`='$fetch->unique_code'");
                                  $count_docs = mysqli_num_rows($docsqr);

                                  if ($count_docs > 0) {
                                     while ($docs = mysqli_fetch_object($docsqr)) {
                              ?>
                              <tbody>
                                <tr>
                                  <td><?php echo $sl; ?></td>
                                  <td>
                                    <strong><a style="text-decoration: none;" href="dwndocs.php?id=<?php echo $docs->id; ?>&&download_file=<?php echo $docs->docsupld; ?>"><?php echo $docs->docsupld; ?></a></strong>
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
                  </div>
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

