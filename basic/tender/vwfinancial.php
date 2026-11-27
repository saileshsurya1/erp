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

        <title>View Financial Details: Suryam Group</title>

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

              $sql_fetch = mysqli_query($con,"SELECT x.*, y.* FROM `tend_financial` x, `tend_searching` y WHERE x.`srch_id`=y.`id` AND x.`unique_code`=y.`unique_code` AND x.`status`='1' AND x.`id`=".$id);

              $fetch = mysqli_fetch_object($sql_fetch);
            ?>

            <div id="page-wrapper">
          		<div class="row">
                <div class="col-lg-12">
                  <div class="col-lg-12">
                    <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Financial Details</h3>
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
                      <legend><h5><b style="color: #148c98; margin-left: 20px;">Financial Details</b></h5></legend>
                      <div class="col-lg-12">
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>Responsible Person: </label>
                              <?php 
                                $rp = $fetch->rspnsprsn;
                                $rpqry = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$rp'");
                                $fthrp = mysqli_fetch_object($rpqry);
                                echo $fthrp->fullname;
                              ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>Start Date: </label>
                              <?php echo $fetch->startdt; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>BG Text: </label>
                              <?php echo $fetch->bgtext; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>EMD Number: </label>
                              <?php echo $fetch->emdnum; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>EMD Issued By Bank: </label>
                              <?php echo $fetch->bankemd; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>Issued Date: </label>
                              <?php echo $fetch->issuedt; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>EMD Validity Date: </label>
                              <?php echo $fetch->emdvaldt; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>In Favour Of: </label>
                              <?php echo $fetch->favourof; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>EMD Amount: </label>
                              <?php echo "₹ ".$fetch->emdamt; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>Status of EMD: </label>
                              <?php echo $fetch->emdstatus; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>Status of Document Cost: </label>
                              <?php echo $fetch->doccoststs; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>Status of Processing Fee: </label>
                              <?php echo $fetch->procfeests; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>Shape of EMD: </label>
                              <?php echo $fetch->emdshape; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>Website Registration Fee (INR): </label>
                              <?php echo $fetch->webregfee; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>Allotment Date: </label>
                              <?php echo $fetch->allotdt; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>Target Date: </label>
                              <?php echo $fetch->targetdt; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>Actual Date of Completion: </label>
                              <?php echo $fetch->completiondt; ?>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <label>Hard Copy Hand Over To: </label>
                              <?php 
                                $hop = $fetch->hrdcpyho;
                                $hopqry = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$hop'");
                                $fthhop = mysqli_fetch_object($hopqry);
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
                              <label style="text-decoration: underline;">Miscellaneous Expenses: </label>
                              <table class="table table-bordered table-responsive">
                                <thead>
                                  <tr style="color: #900c09;">
                                    <th>#</th>
                                    <th>Miscellaneous Expenses (INR)</th>
                                  </tr>
                                </thead>
                                <?php
                                    $sl = 1;
                                    $expnsqr = mysqli_query($con, "SELECT * FROM `tend_financial_expenses` WHERE `unq_code`='$fetch->unique_code'");
                                    $count_expns = mysqli_num_rows($expnsqr);

                                    if ($count_expns > 0) {
                                       while ($expns = mysqli_fetch_object($expnsqr)) {
                                ?>
                                <tbody>
                                  <tr>
                                    <td><?php echo $sl; ?></td>
                                    <td><?php echo "₹ ".$expns->miscexpns; ?></td>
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

