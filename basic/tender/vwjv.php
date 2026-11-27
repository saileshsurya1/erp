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

        <title>View JV-Consortium - Tech Tie Up: Suryam Group</title>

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

            $sql_fetch = mysqli_query($con,"SELECT x.*, y.* FROM `tend_jvcon` x, `tend_searching` y WHERE x.`srch_id`=y.`id` AND x.`unique_code`=y.`unique_code` AND x.`status`='1' AND x.`id`=".$id);

            $fetch = mysqli_fetch_object($sql_fetch);
          ?>

            <div id="page-wrapper">
          		<div class="row">
                <div class="col-lg-12">
                  <div class="col-lg-12">
                    <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">JV-Consortium - Tech Tie Up Details</h3>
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
                      <legend><h5><b style="color: #148c98; margin-left: 20px;">JV-Consortium - Tech Tie Up Details</b></h5></legend>
                      <div class="col-lg-12">
                        <div class="col-lg-12">
                          <div class="form-group">
                            <label>Source Company: </label>
                            <?php
                              $fchcmpn = $fetch->srccomp;
                              $gtcmp = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`='$fchcmpn'");
                              $cmpn = mysqli_fetch_object($gtcmp);
                              echo $cmpn->organisation;
                            ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>JV / Consortium: </label>
                            <?php echo $fetch->jvorcon; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Maximum Number of Partners: </label>
                            <?php echo $fetch->maxpartners; ?>
                          </div>
                        </div>
                      </div>  

                      <div class="col-lg-12">
                        <legend><h6><strong style="color: #b5040cc7;">Lead Member / First Party Details</strong></h6></legend>
                        <div class="col-lg-4 col-md-6">
                          <div class="form-group">
                            <label>Name: </label>
                            <?php echo $fetch->fpname; ?>
                          </div>
                        </div>
                        <div class="col-lg-8 col-md-6">
                          <div class="form-group">
                            <label>Address: </label>
                            <?php echo $fetch->fpadd; ?>
                          </div>
                        </div>

                        <div class="col-lg-12">
                          <div class="form-group">
                            <label style="text-decoration: underline;">Contacts of Lead Member: </label>
                            <table class="table table-bordered table-responsive">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Contact Person</th>
                                  <th>Contact Number</th>
                                  <th>Email ID</th>
                                  <th>Designation</th>
                                </tr>
                              </thead>
                              <?php
                                  $sl = 1;
                                  $leadconsqr = mysqli_query($con, "SELECT * FROM `tend_jvcon_lead_contacts` WHERE `unq_code`='$fetch->unique_code'");
                                  $count_ldcons = mysqli_num_rows($leadconsqr);

                                  if ($count_ldcons > 0) {
                                     while ($ldcons = mysqli_fetch_object($leadconsqr)) {
                              ?>
                              <tbody>
                                <tr>
                                  <td><?php echo $sl; ?></td>
                                  <td><?php echo $ldcons->fpconprsn; ?></td>
                                  <td><?php echo $ldcons->fpconnum; ?></td>
                                  <td><?php echo $ldcons->fpemail; ?></td>
                                  <td><?php echo $ldcons->fpdesig; ?></td>
                                </tr>
                              </tbody>
                              <?php
                                  $sl++;
                                  }
                                 } else { ?>
                              <tbody>
                                <tr>
                                  <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>
                                </tr>
                              </tbody>
                              <?php } ?>
                            </table>
                          </div>
                        </div>
                      </div>


                      <div class="col-lg-12">
                        <legend><h6><strong style="color: #b5040cc7;">Second Party Details</strong></h6></legend>
                        <div class="col-lg-4 col-md-6">
                          <div class="form-group">
                            <label>Name: </label>
                            <?php echo $fetch->spname; ?>
                          </div>
                        </div>
                        <div class="col-lg-8 col-md-6">
                          <div class="form-group">
                            <label>Address: </label>
                            <?php echo $fetch->spadd; ?>
                          </div>
                        </div>

                        <div class="col-lg-12">
                          <div class="form-group">
                            <label style="text-decoration: underline;">Contacts of Second Party: </label>
                            <table class="table table-bordered table-responsive">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Contact Person</th>
                                  <th>Contact Number</th>
                                  <th>Email ID</th>
                                  <th>Designation</th>
                                </tr>
                              </thead>
                              <?php
                                  $sl = 1;
                                  $scndconsqr = mysqli_query($con, "SELECT * FROM `tend_jvcon_second_contacts` WHERE `unq_code`='$fetch->unique_code'");
                                  $count_spcons = mysqli_num_rows($scndconsqr);

                                  if ($count_spcons > 0) {
                                     while ($spcons = mysqli_fetch_object($scndconsqr)) {
                              ?>
                              <tbody>
                                <tr>
                                  <td><?php echo $sl; ?></td>
                                  <td><?php echo $spcons->spconprsn; ?></td>
                                  <td><?php echo $spcons->spconnum; ?></td>
                                  <td><?php echo $spcons->spemail; ?></td>
                                  <td><?php echo $spcons->spdesig; ?></td>
                                </tr>
                              </tbody>
                              <?php
                                  $sl++;
                                  }
                                 } else { ?>
                              <tbody>
                                <tr>
                                  <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>
                                </tr>
                              </tbody>
                              <?php } ?>
                            </table>
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-12">
                        <legend><h6><strong style="color: #b5040cc7;">Third Party Details</strong></h6></legend>
                        <div class="col-lg-4 col-md-6">
                          <div class="form-group">
                            <label>Name: </label>
                            <?php echo $fetch->tpname; ?>
                          </div>
                        </div>
                        <div class="col-lg-8 col-md-6">
                          <div class="form-group">
                            <label>Address: </label>
                            <?php echo $fetch->tpadd; ?>
                          </div>
                        </div>

                        <div class="col-lg-12">
                          <div class="form-group">
                            <label style="text-decoration: underline;">Contacts of Third Party: </label>
                            <table class="table table-bordered table-responsive">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Contact Person</th>
                                  <th>Contact Number</th>
                                  <th>Email ID</th>
                                  <th>Designation</th>
                                </tr>
                              </thead>
                              <?php
                                  $sl = 1;
                                  $thrdconsqr = mysqli_query($con, "SELECT * FROM `tend_jvcon_third_contacts` WHERE `unq_code`='$fetch->unique_code'");
                                  $count_tpcons = mysqli_num_rows($thrdconsqr);

                                  if ($count_tpcons > 0) {
                                     while ($tpcons = mysqli_fetch_object($thrdconsqr)) {
                              ?>
                              <tbody>
                                <tr>
                                  <td><?php echo $sl; ?></td>
                                  <td><?php echo $tpcons->tpconprsn; ?></td>
                                  <td><?php echo $tpcons->tpconnum; ?></td>
                                  <td><?php echo $tpcons->tpemail; ?></td>
                                  <td><?php echo $tpcons->tpdesig; ?></td>
                                </tr>
                              </tbody>
                              <?php
                                  $sl++;
                                  }
                                 } else { ?>
                              <tbody>
                                <tr>
                                  <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>
                                </tr>
                              </tbody>
                              <?php } ?>
                            </table>
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-12" style="margin-top: 10px;">
                        <div class="col-lg-12">
                          <div class="form-group">
                            <label>JV Terms & Conditions: </label>
                            <?php echo $fetch->jvtnc; ?>
                          </div>
                        </div>
                        <div class="col-lg-12">
                          <div class="form-group">
                            <label>Sharing Pattern of JV: </label>
                            <?php echo $fetch->jvpattern; ?>
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-12">
                        <legend><h6><strong style="color: #b5040cc7;">Scope of Work</strong></h6></legend>
                        <div class="col-lg-12">
                          <div class="form-group">
                            <label style="text-decoration: underline;">Scope of Work: </label>
                            <table class="table table-bordered table-responsive">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Scope Name</th>
                                  <th>Scope Details</th>
                                  <th>From Which Party</th>
                                </tr>
                              </thead>
                              <?php
                                  $sl = 1;
                                  $scopesqr = mysqli_query($con, "SELECT * FROM `tend_jvcon_workscopes` WHERE `unq_code`='$fetch->unique_code'");
                                  $count_scopes = mysqli_num_rows($scopesqr);

                                  if ($count_scopes > 0) {
                                     while ($scopes = mysqli_fetch_object($scopesqr)) {
                              ?>
                              <tbody>
                                <tr>
                                  <td><?php echo $sl; ?></td>
                                  <td><?php echo $scopes->scopenm; ?></td>
                                  <td><?php echo $scopes->scopedtls; ?></td>
                                  <td><?php echo $scopes->partynm; ?></td>
                                </tr>
                              </tbody>
                              <?php
                                  $sl++;
                                  }
                                 } else { ?>
                              <tbody>
                                <tr>
                                  <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>
                                </tr>
                              </tbody>
                              <?php } ?>
                            </table>
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-12">
                        <legend><h6><strong style="color: #b5040cc7;">Document Sharing</strong></h6></legend>
                        <div class="col-lg-12">
                          <div class="form-group">
                            <label style="text-decoration: underline;">Document Sharing: </label>
                            <table class="table table-bordered table-responsive">
                              <thead>
                                <tr style="color: #900c09;">
                                  <th>#</th>
                                  <th>Document Name</th>
                                  <th>Document Details</th>
                                  <th>Party Name</th>
                                  <th>Date of Sharing</th>
                                  <th>Document</th>
                                </tr>
                              </thead>
                              <?php
                                  $sl = 1;
                                  $shrdocsqr = mysqli_query($con, "SELECT * FROM `tend_jvcon_sharedocs` WHERE `unq_code`='$fetch->unique_code'");
                                  $count_sdocs = mysqli_num_rows($shrdocsqr);

                                  if ($count_sdocs > 0) {
                                     while ($sdocs = mysqli_fetch_object($shrdocsqr)) {
                              ?>
                              <tbody>
                                <tr>
                                  <td><?php echo $sl; ?></td>
                                  <td><?php echo $sdocs->docname; ?></td>
                                  <td><?php echo $sdocs->docdtls; ?></td>
                                  <td><?php echo $sdocs->docparty; ?></td>
                                  <td><?php echo $sdocs->docshrdt; ?></td>
                                  <td style="font-weight: bold;">
                                    <a style="text-decoration: none;" href="dwnldshrdocs.php?id=<?php echo $sdocs->id; ?>&&download_file=<?php echo $sdocs->docupld; ?>"><?php echo $sdocs->docupld; ?></a>
                                  </td>
                                </tr>
                              </tbody>
                              <?php
                                  $sl++;
                                  }
                                 } else { ?>
                              <tbody>
                                <tr>
                                  <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>
                                </tr>
                              </tbody>
                              <?php } ?>
                            </table>
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-12" style="margin-top: 10px;">
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Concerned Person: </label>
                            <?php echo $fetch->cncrnprsn; ?>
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
                            <label>Actual Date: </label>
                            <?php echo $fetch->actualdt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>JV Format Attachment: </label>
                            <a style="text-decoration: none;" href="dwnldjvdoc.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->jvformat; ?>"><strong><?php echo $fetch->jvformat; ?></strong></a>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>JV / Consortium Status: </label>
                            <?php echo $fetch->jvstatus; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>MOU Date: </label>
                            <?php echo $fetch->moudt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>JV/Consortium Credential VS PQC: </label>
                            <?php echo $fetch->jvcredvpqc; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>JV Agreement Attachment: </label>
                            <a style="text-decoration: none;" href="dwnldjvarg.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->upldjvagrmnt; ?>"><strong><?php echo $fetch->upldjvagrmnt; ?></strong></a>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Hard Copy Hand Over To: </label>
                            <?php
                              $hoemp = $fetch->hchoto;
                              $getemp = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `status`='1' AND `id`='$hoemp'");
                              $fchempnm = mysqli_fetch_object($getemp);
                              echo $fchempnm->fullname;
                            ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label>Date of Hand Over: </label>
                            <?php echo $fetch->hndovrdt; ?>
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

