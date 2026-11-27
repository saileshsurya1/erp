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

        <title>View Tech Bid Details: Suryam Group</title>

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
            $sql_fetch = mysqli_query($con,"SELECT x.*, y.* FROM `tend_techbid` x, `tend_searching` y WHERE x.`srch_id`=y.`id` AND x.`unique_code`=y.`unique_code` AND x.`status`='1' AND x.`id`=".$id);
            $fetch = mysqli_fetch_object($sql_fetch);
          ?>

          <div id="page-wrapper">
				    <div class="row">
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Tech Bid Details</h3>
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
                            <legend><h5><b style="color: #148c98; margin-left: 20px;">Bidding Details</b></h5></legend>
                            <div class="col-lg-12">
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Bidding Company: </label>
                                        <?php
                                            $bidcmp = $fetch->bidcmpny;
                                            $cmpqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$bidcmp'");
                                            $fthcmp = mysqli_fetch_object($cmpqr);
                                            echo $fthcmp->organisation;
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Check List Prepared ?: </label>
                                        <?php echo $fetch->chklst; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Bid Sheet Prepared ?: </label>
                                        <?php echo $fetch->bidsheet; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Costing Status: </label>
                                        <?php echo $fetch->cststs; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Price Bid/BOQ Prepared ?: </label>
                                        <?php echo $fetch->prcbid; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>EMD, TD Fee & Proc. Fee Status: </label>
                                        <?php echo $fetch->etpsts; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Test Report Status: </label>
                                        <?php echo $fetch->tstrpt; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Bid Due Date: </label>
                                        <?php echo $fetch->bidduedt; ?>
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
                                        <label>Actual Date of Preparation: </label>
                                        <?php echo $fetch->preparedt; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Bidding Engineer: </label>
                                        <?php
                                            $bideng = $fetch->bidengg;
                                            $bidqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$bideng'");
                                            $fthbid = mysqli_fetch_object($bidqr);
                                            echo $fthbid->fullname;
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Costing Engineer: </label>
                                        <?php
                                            $csteng = $fetch->costengg;
                                            $qr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$csteng'");
                                            $fthcst = mysqli_fetch_object($qr);
                                            echo $fthcst->fullname;
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Testing Engineer: </label>
                                        <?php
                                            $tsteng = $fetch->testengg;
                                            $tstqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$tsteng'");
                                            $fthtst = mysqli_fetch_object($tstqr);
                                            echo $fthtst->fullname;
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Sample Submission: </label>
                                        <?php echo $fetch->smplsub; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Sample Manufacturer: </label>
                                        <?php echo $fetch->smplmnf; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Sample Submission Details: </label>
                                        <?php echo $fetch->smlsubdtl; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Actual Date of Submission (Online): </label>
                                        <?php echo $fetch->actsubdtol; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Technical Bid Opening: </label>
                                        <?php echo $fetch->tchbidopn; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Actual Date of Submission (Offline): </label>
                                        <?php echo $fetch->actsubdtoff; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Mode of Submission: </label>
                                        <?php echo $fetch->submode; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label>Financial Bid Opening: </label>
                                        <?php echo $fetch->fncbidopn; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">Scope Of Work: </label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>Scope of Work</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $scpqr = mysqli_query($con, "SELECT * FROM `tend_techbid_workscope` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_scp = mysqli_num_rows($scpqr);

                                                if ($count_scp > 0) {
                                                   while ($scp = mysqli_fetch_object($scpqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                                    <td>
                                                        <strong><?php echo $scp->scpwrk; ?></strong>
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

                        <fieldset>
                          <legend><h5><b style="color: #148c98; margin-left: 20px;">Attachments</b></h5></legend>
                            <div class="col-lg-12">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">Check List or Bid Sheet</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>Attachments</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $lstbdqr = mysqli_query($con, "SELECT * FROM `tend_techbid_checklist` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_lstbd = mysqli_num_rows($lstbdqr);

                                                if ($count_lstbd > 0) {
                                                   while ($lstbd = mysqli_fetch_object($lstbdqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnldlist.php?id=<?php echo $lstbd->id; ?>&&download_file=<?php echo $lstbd->upldlstsht; ?>"><?php echo $lstbd->upldlstsht; ?></a></strong>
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

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">Technical Documents</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>Attachments (<span style="color: #00801ce0;">Letter Number: <?php echo $fetch->ltrnum1; ?></span>)</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $tdqr = mysqli_query($con, "SELECT * FROM `tend_techbid_techdocs` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_td = mysqli_num_rows($tdqr);

                                                if ($count_td > 0) {
                                                   while ($td = mysqli_fetch_object($tdqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnldtech.php?id=<?php echo $td->id; ?>&&download_file=<?php echo $td->uptechdocs; ?>"><?php echo $td->uptechdocs; ?></a></strong>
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
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">Financial Documents</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>Attachments (<span style="color: #00801ce0;">Letter Number: <?php echo $fetch->ltrnum2; ?></span>)</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $findqr = mysqli_query($con, "SELECT * FROM `tend_techbid_findocs` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_find = mysqli_num_rows($findqr);

                                                if ($count_find > 0) {
                                                   while ($find = mysqli_fetch_object($findqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnldfin.php?id=<?php echo $find->id; ?>&&download_file=<?php echo $find->upfindocs; ?>"><?php echo $find->upfindocs; ?></a></strong>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">Supporting Documents</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>Attachments</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $sptdqr = mysqli_query($con, "SELECT * FROM `tend_techbid_supportdocs` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_sptd = mysqli_num_rows($sptdqr);

                                                if ($count_sptd > 0) {
                                                   while ($sptd = mysqli_fetch_object($sptdqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnldsprt.php?id=<?php echo $sptd->id; ?>&&download_file=<?php echo $sptd->sptdocs; ?>"><?php echo $sptd->sptdocs; ?></a></strong>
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
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">Upgraded Documents</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>Attachments</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $updqr = mysqli_query($con, "SELECT * FROM `tend_techbid_upgradedocs` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_upd = mysqli_num_rows($updqr);

                                                if ($count_upd > 0) {
                                                   while ($upd = mysqli_fetch_object($updqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnldupgrd.php?id=<?php echo $upd->id; ?>&&download_file=<?php echo $upd->upgrddocs; ?>"><?php echo $upd->upgrddocs; ?></a></strong>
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

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">JV Documents</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>Attachments</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $jvdqr = mysqli_query($con, "SELECT * FROM `tend_techbid_jvdocs` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_jvd = mysqli_num_rows($jvdqr);

                                                if ($count_jvd > 0) {
                                                   while ($jvd = mysqli_fetch_object($jvdqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnldjvd.php?id=<?php echo $jvd->id; ?>&&download_file=<?php echo $jvd->jvdocs; ?>"><?php echo $jvd->jvdocs; ?></a></strong>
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
                              <div class="col-lg-12">
                                <div class="form-group">
                                  <label style="text-decoration: underline;">Corrigendums</label>
                                  <table class="table table-bordered">
                                    <thead>
                                        <tr style="color: #900c09;">
                                            <th>#</th>
                                            <th>Attachments</th>
                                        </tr>
                                    </thead>
                                    <?php
                                        $sl = 1;
                                        $crqr = mysqli_query($con, "SELECT * FROM `tend_techbid_crgndm` WHERE `unq_code`='$fetch->unique_code'");
                                        $count_cr = mysqli_num_rows($crqr);

                                        if ($count_cr > 0) {
                                           while ($cr = mysqli_fetch_object($crqr)) {
                                    ?>
                                    <tbody>
                                        <tr>
                                            <td><?php echo $sl; ?></td>
                                            <td>
                                                <strong><a style="text-decoration: none;" href="dwnldtchcr.php?id=<?php echo $cr->id; ?>&&download_file=<?php echo $cr->upcr; ?>"><?php echo $cr->upcr; ?></a></strong>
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

