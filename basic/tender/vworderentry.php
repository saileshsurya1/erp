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

        <title>View Order Entry: Suryam Group</title>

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

            $sql_fetch = mysqli_query($con,"SELECT x.* FROM `tend_orderentry` x WHERE x.`status`='1' AND x.`id`=".$id);

            $fetch = mysqli_fetch_object($sql_fetch);
          ?>

            <div id="page-wrapper">
          		<div class="row">
                <div class="col-lg-12">
                  <div class="col-lg-12">
                    <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Order Entry Details</h3>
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
                            <?php echo $fetch->otndrname; ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-12">    
                        <div class="col-lg-6 col-md-6 col-sm-6">
                          <div class="form-group">
                            <label for="tcode">Tender Name: </label>
                            <?php echo $fetch->otndrname; ?>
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
                            <?php echo $fetch->onsubdtoe; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label for="offsublast">Submission Last Date (Offline): </label>
                            <?php echo $fetch->offsubdtoe; ?>
                          </div>
                        </div>
                      </div>
                    </fieldset>

                    <fieldset>
                      <legend><h5><b style="color: #148c98; margin-left: 20px;">Order Entry Details</b></h5></legend>
                      <div class="col-lg-12">
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Work Order / LOA No.: </label>
                            <?php echo $fetch->wrkordr; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Work Order / LOA Date: </label>
                            <?php echo $fetch->loadt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Work Order / LOA Attachment: </label>
                            <a style="text-decoration: none;" href="dwnldloa.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->upldloa; ?>"><strong><?php echo $fetch->upldloa; ?></strong></a>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Acceptance Deadline: </label>
                            <?php echo $fetch->acptdeadline; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Acceptance Letter No: </label>
                            <?php echo $fetch->acptltrno; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Acceptance Letter: </label>
                            <a style="text-decoration: none;" href="dwnldacptltr.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->upldacptltr; ?>"><strong><?php echo $fetch->upldacptltr; ?></strong></a>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Agreement Deadline: </label>
                            <?php echo $fetch->agrmntddln; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Agreement No: </label>
                            <?php echo $fetch->agrmntno; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Agreement Attachment: </label>
                            <a style="text-decoration: none;" href="dwnldagrmnt.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->upldagrmnt; ?>"><strong><?php echo $fetch->upldagrmnt; ?></strong></a>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>WO / LOA Value: </label>
                            <?php echo "₹ ".$fetch->loaval; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>WO / LOA Quantity: </label>
                            <?php echo $fetch->loaqnty; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Completion End Date: </label>
                            <?php echo $fetch->cmpltnenddt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>BOM As Per WO / LOA: </label>
                            <?php echo $fetch->bomapwo; ?>
                          </div>
                        </div>
                      </div>  

                      <div class="col-lg-12">
                        <div class="col-lg-6 col-md-12">
                          <div class="form-group">
                            <label style="text-decoration: underline;">Technical Specifications: </label>
                            <table class="table table-bordered table-responsive">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Technical Specifications</th>
                                </tr>
                              </thead>
                              <?php
                                $sl = 1;
                                $tspecsqr = mysqli_query($con, "SELECT * FROM `tend_orderentry_techspecs` WHERE `unq_code`='$fetch->unique_code'");
                                $count_specs = mysqli_num_rows($tspecsqr);

                                if ($count_specs > 0) {
                                  while ($specs = mysqli_fetch_object($tspecsqr)) {
                              ?>
                              <tbody>
                                <tr>
                                  <td><?php echo $sl; ?></td>
                                  <td>
                                    <strong><?php echo $specs->techspecs; ?></strong>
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

                        <div class="col-lg-6 col-md-12">
                          <div class="form-group">
                            <label style="text-decoration: underline;">Manufacturer / Supplier: </label>
                            <table class="table table-bordered table-responsive">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Manufacturer / Supplier</th>
                                </tr>
                              </thead>
                              <?php
                                $sl = 1;
                                $splrqr = mysqli_query($con, "SELECT * FROM `tend_orderentry_suppliers` WHERE `unq_code`='$fetch->unique_code'");
                                $count_splr = mysqli_num_rows($splrqr);

                                if ($count_splr > 0) {
                                   while ($splr = mysqli_fetch_object($splrqr)) {
                              ?>
                              <tbody>
                                <tr>
                                  <td><?php echo $sl; ?></td>
                                  <td>
                                    <strong><?php echo $splr->supplier; ?></strong>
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

                      <div class="col-lg-12">
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>CPBG: </label>
                            <?php echo $fetch->cpbg; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>CPBG Validity Date: </label>
                            <?php echo $fetch->valdt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>CPBG Value: </label>
                            <?php echo '₹ '.$fetch->cpbgval; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>(CMC) PBG: </label>
                            <?php echo $fetch->pbg; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>(CMC) PBG Validity Date: </label>
                            <?php echo $fetch->validitydt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>PBG Value: </label>
                            <?php echo '₹ '.$fetch->pbgval; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>EMD Return: </label>
                            <?php echo $fetch->emdrtrn; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Return Date: </label>
                            <?php echo $fetch->rtrndt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>EMD Value: </label>
                            <?php echo '₹ '.$fetch->emdval; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Uploaded PBG: </label>
                            <a style="text-decoration: none;" href="dwnldpbg.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->pbgupld; ?>"><strong><?php echo $fetch->pbgupld; ?></strong></a>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Uploaded CPBG: </label>
                            <a style="text-decoration: none;" href="dwnldcpbg.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->cpbgupld; ?>"><strong><?php echo $fetch->cpbgupld; ?></strong></a>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Uploaded Returned EMD: </label>
                            <a style="text-decoration: none;" href="dwnldrtnemd.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->rtnemdupld; ?>"><strong><?php echo $fetch->rtnemdupld; ?></strong></a>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Uploaded New Test Report: </label>
                            <a style="text-decoration: none;" href="dwnldtstrpt.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->upldtstrpt; ?>"><strong><?php echo $fetch->upldtstrpt; ?></strong></a>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Test Report Any Changes Required: </label>
                            <?php echo $fetch->tstrpt; ?>
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-12">
                        <div class="col-lg-6 col-md-12">
                          <div class="form-group">
                            <label style="text-decoration: underline;">Other Terms & Conditions: </label>
                            <table class="table table-bordered table-responsive">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Terms & Conditions</th>
                                </tr>
                              </thead>
                              <?php
                                $sl = 1;
                                $tncqr = mysqli_query($con, "SELECT * FROM `tend_orderentry_tnc` WHERE `unq_code`='$fetch->unique_code'");
                                $count_tnc = mysqli_num_rows($tncqr);

                                if ($count_tnc > 0) {
                                   while ($tnc = mysqli_fetch_object($tncqr)) {
                              ?>
                              <tbody>
                                <tr>
                                  <td><?php echo $sl; ?></td>
                                  <td>
                                    <strong><?php echo $tnc->othrterms; ?></strong>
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

                        <div class="col-lg-6 col-md-12">
                          <div class="form-group">
                            <label style="text-decoration: underline;">New Items Changed: </label>
                            <table class="table table-bordered table-responsive">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>New Items Changed</th>
                                </tr>
                              </thead>
                              <?php
                                $sl = 1;
                                $itemsqr = mysqli_query($con, "SELECT * FROM `tend_orderentry_items_changed` WHERE `unq_code`='$fetch->unique_code'");
                                $count_items = mysqli_num_rows($itemsqr);

                                if ($count_items > 0) {
                                  while ($item = mysqli_fetch_object($itemsqr)) {
                              ?>
                              <tbody>
                                <tr>
                                  <td><?php echo $sl; ?></td>
                                  <td>
                                    <strong><?php echo $item->itemschngd; ?></strong>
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

                        <div class="col-lg-4 col-md-12">
                          <div class="form-group">
                            <label style="text-decoration: underline;">New Supplier: </label>
                            <table class="table table-bordered table-responsive">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>New Supplier</th>
                                </tr>
                              </thead>
                              <?php
                                $sl = 1;
                                $splrqr = mysqli_query($con, "SELECT * FROM `tend_orderentry_newsupplier` WHERE `unq_code`='$fetch->unique_code'");
                                $count_splr = mysqli_num_rows($splrqr);

                                if ($count_splr > 0) {
                                  while ($splr = mysqli_fetch_object($splrqr)) {
                              ?>
                              <tbody>
                                <tr>
                                  <td><?php echo $sl; ?></td>
                                  <td>
                                    <strong><?php echo $splr->nwsupplier; ?></strong>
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

                        <div class="col-lg-8 col-md-12">
                          <div class="form-group">
                            <label style="text-decoration: underline;">Letter Details: </label>
                            <table class="table table-bordered table-responsive">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Letters And Communication</th>
                                  <th>Date of Communication</th>
                                  <th>Letter</th>
                                </tr>
                              </thead>
                              <?php
                                $sl = 1;
                                $ltrsqr = mysqli_query($con, "SELECT * FROM `tend_orderentry_letters` WHERE `unq_code`='$fetch->unique_code'");
                                $count_ltrs = mysqli_num_rows($ltrsqr);

                                if ($count_ltrs > 0) {
                                  while ($ltr = mysqli_fetch_object($ltrsqr)) {
                              ?>
                              <tbody>
                                <tr>
                                  <td><?php echo $sl; ?></td>
                                  <td><?php echo $ltr->ltrcomm; ?></td>
                                  <td><?php echo $ltr->commdt; ?></td>
                                  <td>
                                    <a style="text-decoration: none;" href="dwnldltr.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $ltr->upldltr; ?>"><strong><?php echo $ltr->upldltr; ?></strong></a>
                                  </td>
                                </tr>
                              </tbody>
                              <?php
                                $sl++;
                                }
                               } else { ?>
                              <tbody>
                                <tr>
                                  <td colspan="4" style="text-align: center;"><strong>No Records Found</strong></td>
                                </tr>
                              </tbody>
                              <?php } ?>
                            </table>
                          </div>
                        </div>
                      </div>
                      
                      <div class="col-lg-12">
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Material Inspection: </label>
                            <?php echo $fetch->matinspctn; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Inspection Date: </label>
                            <?php echo $fetch->inspctndt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Minimum Inspection Quantity: </label>
                            <?php echo $fetch->mininsqnty; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Completion Certificate: </label>
                            <?php echo $fetch->cmpltncert; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Issue Date: </label>
                            <?php echo $fetch->issuedt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Certificate: </label>
                            <a style="text-decoration: none;" href="dwnldcert.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->upldcert; ?>"><strong><?php echo $fetch->upldcert; ?></strong></a>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Prepared By: </label>
                            <?php 
                              $prby = $fetch->preparedby;
                              $prbyqry = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$prby'");
                              $fthprby = mysqli_fetch_object($prbyqry);
                              echo $fthprby->fullname;
                            ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Prepared Date: </label>
                            <?php echo $fetch->prepareddt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Checked By: </label>
                            <?php 
                              $chkby = $fetch->checkedby;
                              $chkbyqry = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$chkby'");
                              $fthchkby = mysqli_fetch_object($chkbyqry);
                              echo $fthchkby->fullname;
                            ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>WO Hard Copy Hand Over To: </label>
                            <?php 
                              $woho = $fetch->wohoto;
                              $wohoqry = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$woho'");
                              $fthhoemp = mysqli_fetch_object($wohoqry);
                              echo $fthhoemp->fullname;
                            ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>WO Hand Over Date: </label>
                            <?php echo $fetch->wohodt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Completion Certificate Hand Over To: </label>
                            <?php 
                              $ccho = $fetch->cchoto;
                              $cchoqry = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$ccho'");
                              $fthccemp = mysqli_fetch_object($cchoqry);
                              echo $fthccemp->fullname;
                            ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>CC Hand Over Date: </label>
                            <?php echo $fetch->cchodt; ?>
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

