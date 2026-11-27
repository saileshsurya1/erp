<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
include_once('../../workflownotif.php'); ?>
<?php include_once "../../erp_reports/all_activity/function.php"; ?>
<?php
if (isset($_GET['p_id']) && isset($_GET['sub_id']) && isset($_GET['habitat'])) {
  $id = $_GET['id'];
  $p_id = $_GET['p_id'];
  $s_id = $_GET['sub_id'];
  $habitat = $_GET['habitat'];

?>

  <?php
  $prsnid = $_SESSION['ERP_SESS_ID'];
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

  if (isset($_POST['approve'])) {

    $getid = $_GET['id'];
    $p_id = $_GET['p_id'];
    $habitat = $_GET['habitat'];

    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
    $sqls = mysqli_query($con, "SELECT * FROM main_prj_add where id=$getid");
    $data = mysqli_fetch_object($sqls);
    mysqli_query($con, "UPDATE `main_prj_add` SET first_stage_approve='1' WHERE id='$getid'");
    $eq = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`=" . $p_id);
    $efq = mysqli_fetch_object($eq);
    $prj_name = $efq->pname;
    $squeryl = mysqli_query($con, "INSERT INTO `main_cmc_approval`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','1')");
    $amount = "";
    $apprv_id = $data->create_by;
    $created_id = $prsnid;
    $msg = "This " . $habitat . " Request is Approved by  " . $_SESSION['ERP_SESS_FULLNAME'] . " for " . $prj_name;
    $last_id = mysqli_insert_id($con);
    $page_url = "maintenance/cmc_panel/main_prj.php";
    sendWfnotification($con, $msg, $last_id, "Approve Message", "", $amount, $apprv_id, $page_url, $created_id);
    // Define activity details
      $module_dtls = "maintenance/cmc_panel/main_cmc_details.php?id=" . $getid;
      $sts_dtls = "Approved"; // put action status details
      storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $prsnid);

    if (isset($_GET['ex'])) {
      echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
    } else {
      echo '<script>location.href="main_prj.php"</script>';
    }
  }

  if (isset($_POST['rjct'])) {
    $getid = $_GET['id'];
    $p_id = $_GET['p_id'];
    $habitat = $_GET['habitat'];
    $approve_date = date('Y-m-d H:i:s');
    $prsnid = $_SESSION['ERP_SESS_ID'];

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
    $sqls = mysqli_query($con, "SELECT * FROM main_prj_add where id=$getid");
    $data = mysqli_fetch_object($sqls);
    if ($_SESSION['ERP_SESS_ID'] == '615') {

      $updt = mysqli_query($con, "UPDATE main_prj_add SET first_stage_approve='3',status= '0' WHERE id='$getid'");
    }
    $eq = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`=" . $p_id);
    $efq = mysqli_fetch_object($eq);
    $prj_name = $efq->pname;
    $squeryl = mysqli_query($con, "INSERT INTO `main_cmc_approval`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','4')");
    // Notification send code
    $amount = "";
    $apprv_id = $data->create_by;
    $created_id = $prsnid;
    $msg = "This " . $habitat . " Request is Rejected by  " . $_SESSION['ERP_SESS_FULLNAME'] . " for " . $prj_name;
    $last_id = mysqli_insert_id($con);
    $page_url = "maintenance/cmc_panel/main_prj.php";
    sendWfnotification($con, $msg, $last_id, "Reject Message", "", $amount, $apprv_id, $page_url, $created_id);

     // Define activity details
      $module_dtls = "maintenance/cmc_panel/main_cmc_details.php?id=" . $getid;
      $sts_dtls = "Rejected"; // put action status details
      storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $prsnid);

    if (isset($_GET['ex'])) {
      echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
    } else {
      echo '<script>location.href="main_prj.php"</script>';
    }
  }

  ?>

  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <title>CMC Handover : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../../css/timeline.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->

    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <!-- // -->

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    <script src="../../js/bootstrap.min.js"></script>

    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() {
        startclock();
      })
    </script>

    <script>
      $(document).ready(function() {
        $('#maintain_table').DataTable({
          responsive: true,
          pagingType: "full_numbers",

          "bDestroy": true
        });
      });
    </script>
  </head>

  <body>

    <div id="wrapper">

      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

        <?php require_once('../../header.php'); // include Header Portion 
        ?>

        <?php require_once('../../menu.php'); // include Menu Portion 
        ?>

      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <center></center>
            <h4 class="page-header">CMC Testing View</h4>
            </center>
            <span style="float:right;">
              <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
            </span>
            <!--  <span><button onClick='javascript:location.href="main_cmc_details.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id; ?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right; margin-bottom: 20px;">Back to List</button>
                </span> -->
          </div>
          <!-- /.col-lg-12 -->
        </div>

        <!-- /.row -->
        <div class="row">
          <!-- Body Starts Here -->

          <div class="col-lg-12">
            <div class="panel panel-default">

              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped" id="maintain_table">
                    <thead>
                      <tr>
                        <th>SlNO</th>
                        <th>Testing Type</th>
                        <th>Type Of Project</th>
                        <th>Periodic Testing</th>
                        <th>Person Assigned</th>
                        <th>Mode</th>
                        <th>Initial Month/Week</th>

                      </tr>
                    </thead>
                    <tbody>

                      <?php


                      $result = mysqli_query($con, "SELECT * FROM `main_test` WHERE `project_id` = '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$habitat' AND status='1'");
                      $result1 = mysqli_query($con, "SELECT * FROM `main_backwash` WHERE `project_id` = '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$habitat' AND status='1'");
                      $i = 1;

                      if (mysqli_num_rows($result) > 0) {

                        while ($fetch = mysqli_fetch_object($result)) {
                      ?>

                          <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo "Test Assignment"; ?></td>
                            <td><?php echo $fetch->project_type; ?></td>
                            <td><?php echo $fetch->req_testing; ?></td>
                            <td><?php
                                $fullname_query = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->assign_person'");

                                $fetch_fullname = mysqli_fetch_object($fullname_query);
                                echo $fetch_fullname->fullname;
                                ?></td>
                            <td><?php echo $fetch->mode; ?></td>

                            <td><?php echo $fetch->initial_month; ?></td>
                          </tr>
                        <?php $i++;
                        }
                      }
                      if (mysqli_num_rows($result1) > 0) {


                        while ($fetch_back = mysqli_fetch_object($result1)) {
                        ?>

                          <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo "Back Wash"; ?></td>
                            <td></td>
                            <td><?php echo $fetch_back->req_testing; ?></td>
                            <td><?php
                                $fullname_query = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch_back->assign_person'");

                                $fetch_fullname = mysqli_fetch_object($fullname_query);
                                echo $fetch_fullname->fullname;

                                ?></td>
                            <td><?php echo $fetch_back->mode; ?></td>
                            <td><?php echo $fetch_back->weekday; ?></td>
                          </tr>
                      <?php $i++;
                        }
                      }


                      ?>
                    </tbody>
                  </table>
                  <?php if (isset($_GET['id'])) { ?>


                    <fieldset>
                      <legend>
                        <h4 style="color: brown;"><b>CMC Project Details:-</b></h4>
                      </legend>
                      <div class="container-fluid" style="text-align: center;">
                        <div class="col-lg-12">
                          <div class="col-lg-12" style="border: 3px double #9d4242;padding: 5px;border-radius: 5px 30px;">

                            <div class="col-lg-4">
                              <label for='Project'>Project:</label>
                              <?php if (isset($_GET['p_id'])) {
                                $p_id = $_GET['p_id'];
                                $prj_name = mysqli_query($con, "SELECT * FROM `prj_project` WHERE id = '$p_id' AND status='1'");
                                $f_prj_name = mysqli_fetch_object($prj_name);
                                echo $f_prj_name->pname;
                              } ?>

                            </div>
                            <div class="col-lg-4">
                              <label for='Subproject'>Sub-project:</label>
                              <?php
                              if (isset($_GET['sub_id'])) {
                                $s_id = $_GET['sub_id'];
                                $sub_prj_name = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE id = '$s_id' AND status='1'");
                                $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                                echo $f_subprj_name->spname;
                              }
                              ?>
                            </div>


                            <!-- Body Starts Here -->
                            <?php
                            $result = mysqli_query($con, "SELECT * FROM `main_prj_add` WHERE `project_id` = '$p_id' AND `subprj_id` = '$s_id'  AND `habitatname`='$habitat'  ORDER BY`id` ASC ");
                            $total_results = mysqli_num_rows($result);
                            if ($total_results == 0) // Set For Record Not Found 
                            {
                              $Error_message = "NO RECORDS FOUND.";
                            }

                            $fetch = mysqli_fetch_object($result);

                            ?>
                            <div class="col-lg-4">
                              <div class="form-group">
                                <label for="unit_value">State: </label>
                                <?php
                                $s_name = mysqli_query($con, "SELECT * FROM `prj_state` WHERE id = '$fetch->sid' AND status='1'");
                                $fname = mysqli_fetch_object($s_name);
                                echo $fname->sname;
                                ?>
                              </div>
                            </div>
                            <div class="col-lg-4">
                              <div class="form-group">
                                <label for="unit_value">District: </label>
                                <?php
                                $d_name = mysqli_query($con, "SELECT * FROM `prj_district` WHERE id = '$fetch->did' AND status='1'");
                                $dname = mysqli_fetch_object($d_name);
                                echo $dname->distname;
                                //if(isset($fetch->sid)){ echo $fetch->sid; }
                                ?>
                              </div>
                            </div>
                            <div class="col-lg-4">
                              <div class="form-group">
                                <label for="unit_value">Block: </label>
                                <?php
                                $b_name = mysqli_query($con, "SELECT * FROM `prj_block` WHERE id = '$fetch->bid' AND status='1'");
                                $bname = mysqli_fetch_object($b_name);
                                echo $bname->blockname;
                                ?>
                              </div>
                            </div>
                            <div class="col-lg-4">
                              <div class="form-group">
                                <label for="unit_value">Grampanchayat: </label>
                                <?php
                                $b_name = mysqli_query($con, "SELECT * FROM `prj_gpanchayat` WHERE id = '$fetch->gid' AND status='1'");
                                $gpname = mysqli_fetch_object($b_name);
                                echo $gpname->gpname;
                                ?>
                              </div>
                            </div>
                            <div class="col-lg-4">
                              <div class="form-group">
                                <label for="unit_value">Village: </label>
                                <?php
                                $b_name = mysqli_query($con, "SELECT * FROM `prj_village` WHERE id = '$fetch->vid' AND status='1'");
                                $vname = mysqli_fetch_object($b_name);
                                echo $vname->villagename;
                                ?>
                              </div>
                            </div>
                            <div class="col-lg-4">
                              <div class="form-group">
                                <label for="unit_value">Habitat: </label>
                                <?php if (isset($fetch->habitatname)) {
                                  echo $fetch->habitatname;
                                } ?>
                              </div>
                            </div>
                            <div class="col-lg-4">
                              <div class="form-group">
                                <label for="unit_value">Unit: </label>
                                <?php if (isset($fetch->raise_unit)) {
                                  echo $fetch->raise_unit;
                                } ?>
                              </div>
                            </div>
                            <div class="col-lg-4">
                              <div class="form-group">
                                <label for="unit_value">Raised By: </label>
                                <?php
                                $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='" . $fetch->create_by . "' ");
                                $fetch_dpr_by = mysqli_fetch_object($dpr_by);
                                // echo $fetch_dpr_by->fullname;
                                ?>
                                <td><?= $fetch_dpr_by->fullname; ?></td>

                              </div>
                            </div>
                            <div class="col-lg-4">
                              <div class="form-group">
                                <label for="unit_value">Status: </label>
                                <?php
                                if (isset($fetch->first_stage_approve)) {
                                  if ($fetch->first_stage_approve == '1') {
                                    echo "<b style='color:green;'>Approved</b>";
                                  }

                                  if ($fetch->first_stage_approve == '0') {
                                    echo "<b style='color:red;'>Pending</b>";
                                  }

                                  if ($fetch->first_stage_approve == '3') {
                                    echo "<b style='color:#4112b3;'>Rejected </b>";
                                  }
                                } else {
                                  echo "<b style='color:green;'>Approved</b>";
                                }

                                ?>
                              </div>
                            </div>

                            <div class="col-lg-12" style="padding: 20px;">
                              <?php
                              $id = $_GET['id'];
                              $apst = mysqli_query($con, "SELECT * FROM `main_prj_add` WHERE id = $id ");
                              $ftcap = mysqli_fetch_object($apst);

                              if ($ftcap->first_stage_approve == '0' && $_SESSION['ERP_SESS_ID'] == '615') { ?>


                                <form method="post" action="">

                                  <textarea name="reas" id="remrks_gvn" placeholder="Message" style="width: 264px; height: 74px;" class="form-control" autocomplete="off" required=""></textarea><br>
                                  <button class="btn btn-success btn-xs" style="font-weight: bold;" name="approve" type="submit">APPROVE</button>
                                  <button class="btn btn-danger btn-xs" style="font-weight: bold;" name="rjct" type="submit">REJECT</button>

                                </form>

                              <?php } ?>
                            </div>
                    </fieldset>

                </div>
                <table class="table table-bordered table-hover table-responsive">
                  <tbody>
                    <tr id="disp1">
                      <th>Sl. No</th>
                      <th>Status</th>
                      <th>By</th>
                      <th>Date</th>
                      <th>Messgae</th>
                    </tr>
                    <?php
                    $resultapp = mysqli_query($con, "SELECT * from `main_cmc_approval` where prjm_id =$id");
                    $a = 1;
                    while ($ftchappv = mysqli_fetch_object($resultapp)) {
                    ?>

                      <tr>
                        <td><?= $a; ?></td>
                        <td>
                          <?php
                          if ($ftchappv->status == '1') {
                            echo "<b style='color:green;'>Approved</b>";
                          }
                          if ($ftchappv->status == '4') {
                            echo "<b style='color:red;'>Rejected</b>";
                          }
                          ?>
                        </td>
                        <?php
                        $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='" . $ftchappv->approve_by . "' ");
                        $fetch_dpr_by = mysqli_fetch_object($dpr_by);
                        // echo $fetch_dpr_by->fullname;
                        ?>
                        <td><?= $fetch_dpr_by->fullname; ?></td>
                        <td><?= $ftchappv->approve_date; ?></td>
                        <td><?= $ftchappv->dtlmsg; ?></td>
                      </tr>
                    <?php
                      $a++;
                    }
                    ?>
                  </tbody>
                </table>
                <!-- /.table-responsive -->
              </div>
              <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
          </div>
          <!-- //Body Ends Here -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
      <?php require_once('../../footer.php'); ?>
    </div>
    <!-- /#wrapper -->



    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../../js/startmin.js"></script>

  </body>

  </html>
<?php
                  }
                }
?>