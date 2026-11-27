<?php require_once('../auth.php');
require_once('../authadmin.php'); // Set This Page For Only Super Admin Accessible 
require_once('../config.php');
?>
<?php
if (isset($_GET['id'])) // Status query
{
  $id = $_GET['id'];
  $cust_status = $_GET['cust_status'];
  $del = "UPDATE `fin_customers` SET `cust_status`='$cust_status' WHERE `id`=" . $id;
  $delsql = mysqli_query($con, $del);
  if ($delsql) {
    //Telegram Notifacation for Customer Status update
    require_once('customer_notification.php');
    if ($cust_status == 1) {
      CustomerApproveNotification($con, $id);
    } else {
      CustomerRejectNotification($con, $id);
    }
    $delmsg = "Customer Status updated Successfully.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Customer : Suryam Group</title>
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

  <script src="../js/jquery.min.js"></script>
  <!-- Bootstrap Core JavaScript -->
  <script src="../js/bootstrap.min.js"></script>
  <link rel="shortcut icon" href="../images/favicon.png" />
  <!--Clock-->
  <!-- Data tables-->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css" />
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css" />
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
  <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <!-- datatable -->
  <!-- // Used For Auto Typing Search-->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
  <!-- // Used For Auto Typing Search-->
  <!--Clock-->
  <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
  <!--//Clock-->
  <script>
    $(document).ready(function() {
      startclock();
    })
  </script>
  <script>
    $(document).ready(function() {
      $('#data_Tbl').DataTable({
        dom: 'lBfrtip',
        buttons: [{
            extend: 'csv'
          },
          {
            extend: 'excel'
          }
        ]
      });
      $('#data_Tbl1').DataTable({
        dom: 'lBfrtip',
        buttons: [{
            extend: 'csv'
          },
          {
            extend: 'excel'
          }
        ]
      });
      $('#data_Tbl2').DataTable({
        dom: 'lBfrtip',
        buttons: [{
            extend: 'csv'
          },
          {
            extend: 'excel'
          }
        ]
      });
    });

    function tabfunction(val) {
      document.getElementById('currentstatus').value = val;
    }

    function downloadexcel() {
      var tabid = $('#currentstatus').val();
      if (tabid == '') {
        alert('please choose tab');
        return false;
      } else {
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_fin/mngcustomer_excel.php?id=" + tabid);
      }

    }
  </script>
</head>

<body>
  <div id="wrapper">
    <!-- Navigation -->
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../header.php'); // include Header Portion 
      ?>
      <?php require_once('../menu.php'); // include Menu Portion 
      ?>
    </nav>
    <div id="page-wrapper">
      <?php if (isset($delmsg)) {
        echo "<i style=color:#449d44;>" . $delmsg . "</i>";
      } ?>
      <section class="top-sec">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
            <div class="alert-success table-responsive">
              <div class="col-lg-5 col-md-5 col-sm-5 col-xs-6">
                <h4>Manage Customer</h4>
              </div>
              <div class="col-lg-7 col-md-7 col-sm-7 col-xs-6 mt-1 text-right">
                <a href='javascript:location.href="addcustomer.php"' class="btn btn-success fw-bolder btn-sm">ADD CUSTOMER</a>
              </div>
            </div>

          </div>
        </div>
        <div class="row">
          <!-- Body Starts Here -->
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel tabbed-panel panel-info">
              <!-- Approvals -->
              <?php if (isset($msge)) {
                echo "<b><p style=color:#05b832;>" . $msge . "</p></b>";
              } ?>
              <div class="panel-heading clearfix">
                <div class="pull-left">
                  <ul class="nav nav-tabs">
                    <li class="active"><a href="#tab-info-1" data-toggle="tab" aria-expanded="true" onclick="tabfunction('1')">Approved</a></li>
                    <li class=""><a href="#tab-info-2" data-toggle="tab" aria-expanded="false" onclick="tabfunction('0')">pending</a></li>
                    <li class=""><a href="#tab-info-3" data-toggle="tab" aria-expanded="false" onclick="tabfunction('2')">Reject</a></li>
                  </ul>
                </div>
                <div class="pull-right">
                  <span>
                    <input type="hidden" id="currentstatus" value="">
                    <a onclick="downloadexcel()" class="btn btn-default" title="Download Excel">Download Excel</a>
                  </span>
                </div>
              </div>

              <div class="panel-body">
                <!-- search section -->
                <div class="tab-content">
                  <div class="tab-pane fade active in" id="tab-info-1">
                    <div class="row">
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="pname">Created From</label>
                          <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="pname">Created To</label>
                          <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" />
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="pname">Primary Contact</label>
                          <select name="prmcontnm" id="prmcontnm" class="form-control">
                            <option value="">-- Select Primary Contact-- </option>
                            <?php
                            $dptqry = "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='1' ORDER BY x.`companynm` ASC ";
                            $fetdptqry = mysqli_query($con, $dptqry);
                            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                              echo '<option value="' . $getdptj->prmcontnm . '">' . $getdptj->prmcontnm . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="pname">Company Name</label>
                          <select name="companynm" id="companynm" class="form-control">
                            <option value="">-- Select Company Name-- </option>
                            <?php
                            $dptqry = "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='1' ORDER BY x.`companynm` ASC ";
                            $fetdptqry = mysqli_query($con, $dptqry);
                            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                              echo '<option value="' . $getdptj->companynm . '">' . $getdptj->companynm . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="group_subtype">Sub Type</label>
                          <select name="subtypenm" id="subtypenm" class="form-control">
                            <option value="">-- Select Sub Type-- </option>
                            <?php
                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='5' and  `status`='1'");
                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                              $select = '';

                              echo "<option value='" . $fthplc->id . "'" . $select . ">" . $fthplc->subtypenm . "</option>";
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 mt-4">
                        <div class="form-group">
                          <label for="workph"><b>Work Phone :</b></label>
                          <select name="workph" id="workph" class="form-control ">
                            <option class="w3-opacity" value="">--- Select Work Phone ---</option>
                            <?php
                            $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='0' ORDER BY x.`companynm` DESC");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="">' . $fetch->workph . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="gsttreat"><b>GST Treatment :</b></label>
                          <select class="form-control" name="gsttreat" id="gsttreat">
                            <?php
                            if (isset($_GET['id'])) {
                              echo "<option value='" . $row->gsttreat . "'>" . $row->gsttreat . "</option>";
                            }
                            ?>
                            <option value="">--- Select ---</option>
                            <option value="Registered Business - Regular">Registered Business - Regular</option>
                            <option value="Registered Business - Composition">Registered Business - Composition</option>
                            <option value="Unregistered Business">Unregistered Business</option>
                            <option value="Consumer">Consumer</option>
                            <option value="Overseas">Overseas</option>
                            <option value="Special Economic Zone">Special Economic Zone</option>
                            <option value="Deemed Export">Deemed Export</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="fullname"><b>Created By :</b></label>
                          <select name="fullname" id="fullname" class="form-control ">
                            <option class="w3-opacity" value="">--- Select name ---</option>
                            <?php
                            $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='0' ORDER BY x.`companynm` DESC");


                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="">' . $fetch->fullname . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 mt-4">
                        <input type="button" name="filter" id="filter" value="Filter" class="btn btn-info" />
                        <input type="button" onClick="window.location.reload();" value="Refresh" class="btn btn-info" />
                      </div>
                    </div>
                    <!-- search end -->
                    <div class="tab-content" id="filterdata">
                      <!------------------- Approved Table ------------------->

                      <table class="table table-striped table-bordered" id="data_Tbl">
                        <thead>
                          <tr class="bg-dark">
                            <th>SL.NO</th>
                            <th>Primary Contact</th>
                            <th>Company Name</th>
                            <th>Sub Type</th>
                            <th>Work Phone</th>
                            <th>GST Treatment</th>
                            <th>Created By</th>
                            <th>Created On</th>
                            <th>Status</th>
                            <th>Operations</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='1' ORDER BY x.`companynm` ASC ");
                          $total_results = mysqli_num_rows($result);

                          if ($total_results == 0) // Set For Record Not Found 
                          {
                            $Error_message = "NO RECORDS FOUND.";
                          }

                          $i = 1;
                          while ($fetch = mysqli_fetch_object($result)) {
                          ?>
                            <tr>
                              <td><?php echo $i; ?></td>
                              <td><?php echo $fetch->prmcontnm; ?></td>
                              <td><?php echo $fetch->companynm; ?> (<?php echo $fetch->cstmrtype; ?>)</td>
                              <td><?php echo getSubtypeName($con, $fetch->group_subtype); ?></td>
                              <td><?php echo $fetch->workph; ?></td>
                              <td><?php echo $fetch->gsttreat; ?></td>
                              <td><?php echo $fetch->fullname; ?></td>
                              <td><?php echo $fetch->created_on; ?></td>
                              <td><button href="#tab-info-1" data-toggle="tab" aria-expanded="true" class="btn btn-success">Approved</button></td>
                              <td>
                                <!-- <a href="addcustomer.php?id=<?php //echo $fetch->id; 
                                                                  ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                                <a href="vwcustomer.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                              </td>
                            </tr>
                          <?php $i++;
                          } ?>
                          <?php // Error Message For Record Not Found.
                          if (isset($Error_message)) {
                            echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
                          }
                          ?>
                        </tbody>
                      </table>
                    </div>
                    <!------------------- Initial Assignment End ------------------->

                  </div>

                  <div class="tab-pane fade" id="tab-info-2">
                    <div class="row">
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="pname">Created From</label>
                          <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="pname">Created To</label>
                          <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" />
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="pname">Primary Contact</label>
                          <select name="prmcontnm" id="prmcontnm" class="form-control">
                            <option value="">-- Select Primary Contact-- </option>
                            <?php
                            $dptqry = "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='0' ORDER BY x.`companynm` DESC";
                            $fetdptqry = mysqli_query($con, $dptqry);
                            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                              echo '<option value="' . $getdptj->prmcontnm . '">' . $getdptj->prmcontnm . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="pname">Company Name</label>
                          <select name="companynm" id="companynm" class="form-control">
                            <option value="">-- Select Company Name-- </option>
                            <?php
                            $dptqry = "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='0' ORDER BY x.`companynm` DESC";
                            $fetdptqry = mysqli_query($con, $dptqry);
                            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                              echo '<option value="' . $getdptj->companynm . '">' . $getdptj->companynm . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="group_subtype">Sub Type</label>
                          <select name="subtypenm" id="subtypenm" class="form-control">
                            <option value="">-- Select Sub Type-- </option>
                            <?php
                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='5' and  `status`='1'");
                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                              $select = '';
                              if ($row->group_subtype == $fthplc->id) {
                                $select = 'selected';
                              }
                              echo "<option value='" . $fthplc->id . "'" . $select . ">" . $fthplc->subtypenm . "</option>";
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 mt-4">
                        <div class="form-group">
                          <label for="workph"><b>Work Phone :</b></label>
                          <select name="workph" id="workph" class="form-control ">
                            <option class="w3-opacity" value="">--- Select Work Phone ---</option>
                            <?php
                            $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='0' ORDER BY x.`companynm` DESC");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="">' . $fetch->workph . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="gsttreat"><b>GST Treatment :</b></label>
                          <select class="form-control" name="gsttreat" id="gsttreat">
                            <?php
                            if (isset($_GET['id'])) {
                              echo "<option value='" . $row->gsttreat . "'>" . $row->gsttreat . "</option>";
                            }
                            ?>
                            <option value="">--- Select ---</option>
                            <option value="Registered Business - Regular">Registered Business - Regular</option>
                            <option value="Registered Business - Composition">Registered Business - Composition</option>
                            <option value="Unregistered Business">Unregistered Business</option>
                            <option value="Consumer">Consumer</option>
                            <option value="Overseas">Overseas</option>
                            <option value="Special Economic Zone">Special Economic Zone</option>
                            <option value="Deemed Export">Deemed Export</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="fullname"><b>Created By :</b></label>
                          <select name="fullname" id="fullname" class="form-control ">
                            <option class="w3-opacity" value="">--- Select name ---</option>
                            <?php
                            $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='0' ORDER BY x.`companynm` DESC");


                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="">' . $fetch->fullname . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 mt-4">
                        <input type="button" name="filter" id="filter" value="Filter" class="btn btn-info" />
                        <input type="button" onClick="window.location.reload();" value="Refresh" class="btn btn-info" />
                      </div>
                    </div>
                    <!-- search end -->
                    <div class="tab-content" id="filterdata2">
                      <div class="tab-pane fade in active" id="initial">
                        <!------------------- Initial Assignment Table ------------------->

                        <table class="table table-striped table-bordered" id="data_Tbl1" onclick="approve()">
                          <thead>
                            <tr class="bg-dark">
                              <th>SL.NO</th>
                              <th>Primary Contact</th>
                              <th>Company Name</th>
                              <th>Sub Type</th>
                              <th>Work Phone</th>
                              <th>GST Treatment</th>
                              <th>Created By</th>
                              <th>Created On</th>
                              <th>Status</th>
                              <th>Operations</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='0' ORDER BY x.`companynm` DESC");
                            $total_results = mysqli_num_rows($result);

                            if ($total_results == 0) // Set For Record Not Found 
                            {
                              $Error_message = "NO RECORDS FOUND.";
                            }

                            $i = 1;
                            while ($fetch = mysqli_fetch_object($result)) {
                            ?>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetch->prmcontnm; ?></td>
                                <td><?php echo $fetch->companynm; ?> (<?php echo $fetch->cstmrtype; ?>)</td>
                                <td><?php echo getSubtypeName($con, $fetch->group_subtype); ?></td>
                                <td><?php echo $fetch->workph; ?></td>
                                <td><?php echo $fetch->gsttreat; ?></td>
                                <td><?php echo $fetch->fullname; ?></td>
                                <td><?php echo $fetch->created_on; ?></td>
                                <td><button href="#tab-info-2" data-toggle="tab" aria-expanded="false" class="btn btn-warning">Pending</button></td>
                                <td>
                                  <a href="vwcustomer.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                </td>
                              </tr>
                            <?php $i++;
                            } ?>
                            <?php // Error Message For Record Not Found.
                            if (isset($Error_message)) {
                              echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
                            }
                            ?>
                          </tbody>
                        </table>
                      </div>
                      <!------------------- Initial Assignment End ------------------->
                    </div>
                  </div>

                  <div class="tab-pane fade" id="tab-info-3">
                    <div class="row">
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="pname">Created From</label>
                          <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="pname">Created To</label>
                          <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" />
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="pname">Primary Contact</label>
                          <select name="prmcontnm" id="prmcontnm" class="form-control">
                            <option value="">-- Select Primary Contact-- </option>
                            <?php
                            $dptqry = "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='2' ORDER BY x.`companynm` DESC";
                            $fetdptqry = mysqli_query($con, $dptqry);
                            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                              echo '<option value="' . $getdptj->prmcontnm . '">' . $getdptj->prmcontnm . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="pname">Company Name</label>
                          <select name="companynm" id="companynm" class="form-control">
                            <option value="">-- Select Company Name-- </option>
                            <?php
                            $dptqry = "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='2' ORDER BY x.`companynm` DESC";
                            $fetdptqry = mysqli_query($con, $dptqry);
                            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                              echo '<option value="' . $getdptj->companynm . '">' . $getdptj->companynm . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="group_subtype">Sub Type</label>
                          <select name="subtypenm" id="subtypenm" class="form-control">
                            <option value="">-- Select Sub Type-- </option>
                            <?php
                            $plcqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='5' and  `status`='1'");
                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                              $select = '';
                              if ($row->group_subtype == $fthplc->id) {
                                $select = 'selected';
                              }
                              echo "<option value='" . $fthplc->id . "'" . $select . ">" . $fthplc->subtypenm . "</option>";
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 mt-4">
                        <div class="form-group">
                          <label for="workph"><b>Work Phone :</b></label>
                          <select name="workph" id="workph" class="form-control ">
                            <option class="w3-opacity" value="">--- Select Work Phone ---</option>
                            <?php
                            $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='2' ORDER BY x.`companynm` DESC");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="">' . $fetch->workph . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="gsttreat"><b>GST Treatment :</b></label>
                          <select class="form-control" name="gsttreat" id="gsttreat">
                            <?php
                            if (isset($_GET['id'])) {
                              echo "<option value='" . $row->gsttreat . "'>" . $row->gsttreat . "</option>";
                            }
                            ?>
                            <option value="">--- Select ---</option>
                            <option value="Registered Business - Regular">Registered Business - Regular</option>
                            <option value="Registered Business - Composition">Registered Business - Composition</option>
                            <option value="Unregistered Business">Unregistered Business</option>
                            <option value="Consumer">Consumer</option>
                            <option value="Overseas">Overseas</option>
                            <option value="Special Economic Zone">Special Economic Zone</option>
                            <option value="Deemed Export">Deemed Export</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="fullname"><b>Created By :</b></label>
                          <select name="fullname" id="fullname" class="form-control ">
                            <option class="w3-opacity" value="">--- Select name ---</option>
                            <?php
                            $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='2' ORDER BY x.`companynm` DESC");


                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="">' . $fetch->fullname . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 mt-4">
                        <input type="button" name="filter" id="filter" value="Filter" class="btn btn-info" />
                        <input type="button" onClick="window.location.reload();" value="Refresh" class="btn btn-info" />
                      </div>
                    </div>
                    <!-- search end -->
                    <div class="tab-content" id="filterdata3">
                      <div class="tab-pane fade in active">
                        <!------------------- Initial Assignment Table ------------------->

                        <table class="table table-striped table-bordered" id="data_Tbl2" onclick="approve()">
                          <thead>
                            <tr class="bg-dark">
                              <th>SL.NO</th>
                              <th>Primary Contact</th>
                              <th>Company Name</th>
                              <th>Sub Type</th>
                              <th>Work Phone</th>
                              <th>GST Treatment</th>
                              <th>Created By</th>
                              <th>Created On</th>
                              <th>Status</th>
                              <th>Operations</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='2' ORDER BY x.`companynm` DESC");
                            $total_results = mysqli_num_rows($result);

                            if ($total_results == 0) // Set For Record Not Found 
                            {
                              $Error_message = "NO RECORDS FOUND.";
                            }

                            $i = 1;
                            while ($fetch = mysqli_fetch_object($result)) {
                            ?>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetch->prmcontnm; ?></td>
                                <td><?php echo $fetch->companynm; ?> (<?php echo $fetch->cstmrtype; ?>)</td>
                                <td><?php echo getSubtypeName($con, $fetch->group_subtype); ?></td>
                                <td><?php echo $fetch->workph; ?></td>
                                <td><?php echo $fetch->gsttreat; ?></td>
                                <td><?php echo $fetch->fullname; ?></td>
                                <td><?php echo $fetch->created_on; ?></td>
                                <td><button href="#tab-info-3" data-toggle="tab" aria-expanded="false" class="btn btn-danger">Reject</button></td>
                                <td>
                                  <!-- <a href="addcustomer.php?id=<?php //echo $fetch->id; 
                                                                    ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                                  <a href="vwcustomer.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                </td>
                              </tr>
                            <?php $i++;
                            } ?>
                            <?php // Error Message For Record Not Found.
                            if (isset($Error_message)) {
                              echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
                            }
                            ?>
                          </tbody>
                        </table>
                      </div>
                      <!------------------- Initial Assignment End ------------------->
                    </div>
                  </div>
                </div>
              </div>
              <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
          </div>
          <!-- //Body Ends Here -->
        </div>
      </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../footer.php');
    function getSubtypeName($con, $subtypeid)
    {
      $sql = "Select * from `fin_grouping_subtype`  WHERE `status`='1' and  `id`=" . $subtypeid;
      $res = mysqli_query($con, $sql);
      $row = mysqli_fetch_object($res);
      return $row->subtypenm;
    }
    ?>
  </div>
  <!-- /#wrapper -->
  <!-- Metis Menu Plugin JavaScript -->
  <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
  <script type="text/javascript">
    $(document).ready(function() {
      $('#filter').click(function() { //for filter
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var prmcontnm = $('#prmcontnm').val();
        var companynm = $('#companynm').val();
        var subtypenm = $('#subtypenm').val();
        var workph = $('#workph').val();
        // alert(subtypenm);
        var gsttreat = $('#gsttreat').val();
        var fullname = $('#fullname').val();
        $.ajax({
          url: "mngcustomerfilter.php",
          method: "POST",
          data: {
            from_date: from_date,
            to_date: to_date,
            prmcontnm: prmcontnm,
            companynm: companynm,
            subtypenm: subtypenm,
            workph: workph,
            gsttreat: gsttreat,
            fullname: fullname
          },
          success: function(response) {
            //   console.log(response);return false;
            if (response == 5) {
              alert('Please Select At least One option');
            } else {
              $("#tab-info-1 #filterdata").html(response);
              $('#data_Tbl').DataTable({
                "pagingType": "full_numbers",
                "searching": false
              });
            }

          }
        });
      });
    });
  </script>
</body>

</html>