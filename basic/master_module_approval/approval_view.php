<?php require_once('../auth.php');

require_once('../authadmin.php'); // Set This Page For Only Admin Accessible

require_once('../config.php');
include('../approvalmatrixfunction.php');
require_once('../new_header.php');
?>



<?php

if (isset($_GET['id'])) {

  $id = $_GET['id'];

  $get_data = mysqli_query($con, "SELECT * FROM module_approval_matrix  WHERE id = '$id'");

  $fetch = mysqli_fetch_object($get_data);
} else {

  echo "No data found";
}

?>

<title>View Position : Suryam Group</title>
  

    <div id="page-wrapper">

      <div class="row">

        <div class="col-lg-12">

          <legend>
            <h3 class="page-header mark alert-success p-3"><strong>APPROVAL DETAILS</strong></h3>
          </legend>

          <span>

            <a href="approval_view_pdf.php?id=<?php echo $id ?>" class="btn btn-default" target="_blank" title="Download PDF">Download PDF</a>

            <!--<button onClick='javascript:location.href="javascript:history.go(-1)"' class="btn btn-warning mr-2" style="font-weight:bold;color:black;float:right;">Back</button><br>-->

            <a href="approval_matrix.php" class="btn btn-warning mr-2" style="font-weight:bold;color:black;float:right;">Back</a><br>

          </span><br>

        </div><br>

        <!-- /.col-lg-12 -->

      </div>

      <div class="row">

        <fieldset>

          <legend style="color: #5bc0de;">Primary Details</legend>

          <div class="row">

            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">

              <label for="">
                <h6><b>Module</b></h6>
              </label>

              <?php

              echo '<b>: </b>';

              $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");

              $ftchmod = mysqli_fetch_object($getmod);

              echo $ftchmod->menu_nme;

              ?>

            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">

              <label for="">
                <h6><b>Sub-Module</b></h6>
              </label>

              <?php

              echo '<b>: </b>';

              $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");

              $ftchsubmod = mysqli_fetch_object($getsubsubmod);

              echo $ftchsubmod->menu_nme;

              ?>

            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">

              <label for="">
                <h6><b>Form Menu</b></h6>
              </label>

              <?php

              echo '<b>: </b>';

              $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");

              $ftchsubmod = mysqli_fetch_object($getsubsubmod);

              echo $ftchsubmod->menu_nme;

              ?>

            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">

              <label for="">
                <h6><b>Menu Link</b></h6>
              </label>

              <?php

              echo '<b>: </b>';
              $getmnlnk = mysqli_query($con, "SELECT menu_link FROM master_menu WHERE  id = " . $fetch->menu_id . "");

              $ftchlnk = mysqli_fetch_object($getmnlnk);

              echo $ftchlnk->menu_link;

              ?>

            </div>



          </div>

          <div class="row">

            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">

                <label for="">
                  <h6><b>Auditor Req</b></h6>
                </label>

                <?php

                echo '<b>: </b>';

                if ($fetch->audit_req == '1') {

                  echo "Yes";
                } else if ($fetch->audit_req == '0') {

                  echo "No";
                } else {

                  echo "Not Required";
                }

                ?>

            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">

              <label for="">
                <h6><b>Audit Priority</b></h6>
              </label>

              <?php

              echo '<b>: </b>';

              if ($fetch->priority_req == '1') {

                echo "High";
              } else if ($fetch->priority_req == '2') {

                echo "Medium";
              } else if ($fetch->priority_req == '3') {

                echo "Low";
              } else {

                echo "Not Required";
              }

              ?>

            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">

              <label for="">
                <h6><b>Required One Stage After Final</b></h6>
              </label>

              <?php

              echo '<b>: </b>';

              if ($fetch->final_stage_req == '1') {

                echo "Yes";
              } else if ($fetch->final_stage_req == '0') {

                echo "No";
              } else {

                echo "Not Required";
              }

              ?>

            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">

              <label for="">
                <h6><b>Finance Status</b></h6>
              </label>

              <?php

              echo '<b>: </b>';

              if ($fetch->financial_status == '1') {

                echo "Yes";
              } else if ($fetch->financial_status == '0') {

                echo "No";
              } else {

                echo "Not Required";
              }

              ?>

            </div>



          </div>

          <div class="row">

            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">

              <label for="">
                <h6><b>Cash Range</b></h6>
              </label>

              <?php

              echo '<b>: </b>';

              if ($fetch->cash_range_req == '1') {

                echo "Yes";
              } else if ($fetch->cash_range_req == '0') {

                echo "No";
              } else if ($fetch->cash_range_req == '') {

                echo "Not Required";
              }

              ?>

            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">

              <label for="">
                <h6><b>Created By</b></h6>
              </label>

              <?php

              echo '<b>: </b>';

              $getcby = mysqli_query($con, "SELECT * FROM mstr_emp WHERE  id = " . $fetch->created_by . "");

              $ftchcby = mysqli_fetch_object($getcby);

              echo $ftchcby->fullname;

              ?>

            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">

              <label for="">
                <h6><b>Created On</b></h6>
              </label>

              <?php

              echo '<b>: </b>';

              echo $fetch->created_on;

              ?>

            </div>



          </div>

        </fieldset>

        <br>

        <hr>

        <br>

        <fieldset>

          <legend style="color: #5bc0de;">Approval Details</legend>

          <div class="col-lg-12">

            <table class="table table-hover table-bordered" id="appstage" style="margin-bottom: 0px;" width="100%">

              <thead>

                <tr class="bg-dark">

                  <th>Sl.No.</th>

                  <th>Stage Number</th>

                  <th>Stage Name</th>

                  <th>Position</th>

                  <th>Approver</th>

                  <th>Status</th>

                  <th>TAT</th>

                  <th>Is Parallel</th>

                </tr>

              </thead>

              <tbody>

                <?php

                if (($fetch->financial_status == '1') && ($fetch->cash_range_req == '1')) {

                  $sl = 0;

                  $approval_stage_qry = mysqli_query($con, "SELECT DISTINCT min_amt , max_amt  FROM module_approval_matrix_details WHERE parent_id = '" . $_GET['id'] . "' ");

                  while ($getapproval = mysqli_fetch_object($approval_stage_qry)) {

                    $sl++;

                ?>

                    <tr style="background-color:#f1e4e8;">

                      <th colspan="2">Min Amount</th>

                      <th colspan="2"><?= $getapproval->min_amt; ?></th>

                      <th>Max Amount</th>

                      <th colspan="3"><?= $getapproval->max_amt; ?></th>

                    </tr>



                    <?php

                    $i = 0;

                    $appr_stages = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $_GET['id'] . "' AND min_amt = '" . $getapproval->min_amt . "' AND max_amt = '" . $getapproval->max_amt . "' ");

                    $stagecount = mysqli_num_rows($appr_stages);

                    while ($getstages = mysqli_fetch_array($appr_stages)) {

                      $i++;

                      $stg_name = $getstages['stage'];

                      $emp_type = $getstages['emp_type'];

                      $emparray = array();

                      if ($getstages['is_parallel'] == 0 || $getstages['is_parallel'] == 1 ) {
                        if ($emp_type == 'IN') {

                          $approval_emp_qry = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '" . $getstages['id'] . "'");

                          while ($getappremp = mysqli_fetch_array($approval_emp_qry)) {

                            $empappid = $getappremp['emp_id'];

                            $empdtlsqry = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '" . $empappid . "'");

                            $fetchempdtls = mysqli_fetch_object($empdtlsqry);

                            $emparray[] = $fetchempdtls->fullname;
                          }

                          $approver = implode(", ", $emparray);
                        } else {

                          $approver = '----';
                        }
                      } else if($getstages['is_parallel'] == 2 || $getstages['is_parallel'] == 4){
                        if ($emp_type == 'JP' || $emp_type == 'CP') {

                          $approval_emp_qry = mysqli_query($con, "SELECT * FROM module_approval_matrix_jp_details WHERE parent_id = '" . $getstages['id'] . "'");

                          $abbr_array = [];
                          $name_array = [];

                          while ($getappremp = mysqli_fetch_array($approval_emp_qry)) {
                            $abbr_type = $getappremp['abbr_type'];
                            $emp_id = $getappremp['emp_id'];

                            // Convert abbr_type to full name
                            switch ($abbr_type) {
                              case 'DH':
                                $emply_type = "Department Head";
                                break;
                              case 'VH':
                                $emply_type = "Vertical Head";
                                break;
                              case 'BH':
                                $emply_type = "Business Unit Head";
                                break;
                              case 'RA':
                                $emply_type = "Reporting Authority";
                                break;
                              case 'PM':
                                $emply_type = "Project Manager";
                                break;
                              case 'PI':
                                $emply_type = "Project Incharge";
                                break;
                              case 'ZH':
                                $emply_type = "Zonal Head";
                                break;
                              case 'SM':
                                $emply_type = "Segment Manager";
                                break;
                              case 'FM':
                                $emply_type = "Factory Manager";
                                break;
                              case 'LM':
                                $emply_type = "Location Manager";
                                break;
                              case 'OM':
                                $emply_type = "Organisation Manager";
                                break;
                              default:
                                $emply_type = "Unknown Type";
                                break;
                            }

                            // Skip 'IN' and any other you don't want to display
                            if ($abbr_type != 'IN') {
                              $abbr_array[] = $emply_type;
                            }

                            $empdtlsqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$emp_id' AND id != '0'");
                            $fetchempdtls = mysqli_fetch_object($empdtlsqry);

                            if ($fetchempdtls) {
                              $name_array[] = $fetchempdtls->fullname;
                            }
                          }

                          $approver = implode(", ", array_merge($abbr_array, $name_array));
                        } else {
                          $approver = '----';
                        }
                      }else if($getstages['is_parallel'] == 3){
                            if ($emp_type == 'SP') {
                                $approver = getSequenceParallelApprovers($con, $getstages['id']);
                            } else {
                                $approver = '----';
                            }
                      }

                      $remarks = $getstages['remarks'];

                      $tat = $getstages['tat'];

                      if ($getstages['is_parallel'] == 1) {

                        $parallel = 'Parallel';
                      } else if ($getstages['is_parallel'] == 2) {
                        $parallel = 'Joint Parallel';
                      } else if ($getstages['is_parallel'] == 3) {
                        $parallel = 'Sequence Parallel';
                      } else if ($getstages['is_parallel'] == 4) {
                        $parallel = 'Common Parallel';
                      } else {
                        $parallel = 'Non Parallel';
                      }


                      if ($getstages['stage_no'] == 0) {
                        $stagenumber = 'Final Stage';
                      }

                      if ($getstages['stage_no'] == 1) {
                        $stagenumber = '1st Stage';
                      }

                      if ($getstages['stage_no'] == 2) {
                        $stagenumber = '2nd Stage';
                      }

                      if ($getstages['stage_no'] == 3) {
                        $stagenumber = '3rd Stage';
                      }

                      if ($getstages['stage_no'] == 4) {
                        $stagenumber = '4th Stage';
                      }

                      if ($getstages['stage_no'] == 5) {
                        $stagenumber = '5th Stage';
                      }

                      if ($getstages['stage_no'] == 6) {
                        $stagenumber = '6th Stage';
                      }

                      if ($getstages['stage_no'] == 7) {
                        $stagenumber = '7th Stage';
                      }

                      if ($getstages['stage_no'] == 8) {
                        $stagenumber = '8th Stage';
                      }

                      if ($getstages['stage_no'] == 9) {
                        $stagenumber = '9th Stage';
                      }

                      if ($getstages['stage_no'] == 10) {
                        $stagenumber = '10th Stage';
                      }



                    ?>





                      <tr>

                        <td><?php echo $i; ?></td>

                        <td><?php echo $stagenumber; ?></td>

                        <td><?php echo $stg_name; ?></td>

                        <td><?php echo $emp_type; ?></td>

                        <td><?php echo $approver; ?></td>

                        <td><?php echo $remarks; ?></td>

                        <td><?php echo $tat; ?></td>

                        <td><?php echo $parallel; ?></td>

                      </tr>

                    <?php }
                  }
                } else {

                  $approval_stage_qry = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $id . "' ORDER BY stage_no ASC");

                  $n = 1;

                  while ($getapproval = mysqli_fetch_array($approval_stage_qry)) {

                    if (($fetch->financial_status == '1') && ($fetch->cash_range_req == '1')) {

                      $min_amt = $getapproval['min_amt'];

                      $max_amt = $getapproval['max_amt'];
                    } else {

                      $min_amt = 'Not Avaialble';

                      $max_amt = 'Not Avaialble';
                    }

                    $stg_name = $getapproval['stage'];

                    $emp_type = $getapproval['emp_type'];
                    $emparray = array();

                    if (($getapproval['is_parallel'] == 0 || $getapproval['is_parallel'] == 1)) {
                      if ($emp_type == 'IN') {

                        $approval_emp_qry = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '" . $getapproval['id'] . "'");

                        while ($getappremp = mysqli_fetch_array($approval_emp_qry)) {

                          $empappid = $getappremp['emp_id'];

                          $empdtlsqry = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '" . $empappid . "'");

                          $fetchempdtls = mysqli_fetch_object($empdtlsqry);

                          $emparray[] = $fetchempdtls->fullname;
                        }

                        $approver = implode(", ", $emparray);
                      } else {

                        $approver = '----';
                      }
                    }else if($getapproval['is_parallel'] == 2 || $getapproval['is_parallel'] == 4) {
                      if ($emp_type == 'JP' || $emp_type == 'CP') {
                        
                        $approval_emp_qry = mysqli_query($con, "SELECT * FROM module_approval_matrix_jp_details WHERE parent_id = '" . $getapproval['id'] . "'");

                        $abbr_array = [];
                        $name_array = [];

                        while ($getappremp = mysqli_fetch_array($approval_emp_qry)) {
                          $abbr_type = $getappremp['abbr_type'];
                          $emp_id = $getappremp['emp_id'];

                          // Convert abbr_type to full name
                          switch ($abbr_type) {
                            case 'DH':
                              $emply_type = "Department Head";
                              break;
                            case 'VH':
                              $emply_type = "Vertical Head";
                              break;
                            case 'BH':
                              $emply_type = "Business Unit Head";
                              break;
                            case 'RA':
                              $emply_type = "Reporting Authority";
                              break;
                            case 'PM':
                              $emply_type = "Project Manager";
                              break;
                            case 'PI':
                              $emply_type = "Project Incharge";
                              break;
                            case 'ZH':
                              $emply_type = "Zonal Head";
                              break;
                            case 'SM':
                              $emply_type = "Segment Manager";
                              break;
                            case 'FM':
                              $emply_type = "Factory Manager";
                              break;
                            case 'LM':
                              $emply_type = "Location Manager";
                              break;
                            case 'OM':
                              $emply_type = "Organisation Manager";
                              break;
                            default:
                              $emply_type = "Unknown Type";
                              break;
                          }

                          // Skip 'IN' and any other you don't want to display
                          if ($abbr_type != 'IN') {
                            $abbr_array[] = $emply_type;
                          }

                          $empdtlsqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$emp_id' AND id != '0'");
                          $fetchempdtls = mysqli_fetch_object($empdtlsqry);

                          if ($fetchempdtls) {
                            $name_array[] = $fetchempdtls->fullname;
                          }
                        }

                        $approver = implode(", ", array_merge($abbr_array, $name_array));
                      } else {
                        $approver = '----';
                      }
                    }else if($getapproval['is_parallel'] == 3){
                        if ($emp_type == 'SP') {
                            $approver = getSequenceParallelApprovers($con, $getapproval['id']);
                        } else {
                            $approver = '----';
                        }
                    }else{
                      $approver = '----';
                    }

                    $remarks = $getapproval['remarks'];

                    $tat = $getapproval['tat'];

                    if ($getapproval['is_parallel'] == 1) {
                      $parallel = 'Parallel';
                    } elseif ($getapproval['is_parallel'] == 2) {
                      $parallel = 'Joint Parallel';
                    } elseif ($getapproval['is_parallel'] == 3) {
                      $parallel = 'Sequence Parallel';
                    } elseif ($getapproval['is_parallel'] == 4) {
                      $parallel = 'Common Parallel';
                    } else {
                      $parallel = 'Non Parallel';
                    }


                    if ($getapproval['stage_no'] == 0) {
                      $stagenumber = 'Final Stage';
                    }

                    if ($getapproval['stage_no'] == 1) {
                      $stagenumber = '1st Stage';
                    }

                    if ($getapproval['stage_no'] == 2) {
                      $stagenumber = '2nd Stage';
                    }

                    if ($getapproval['stage_no'] == 3) {
                      $stagenumber = '3rd Stage';
                    }

                    if ($getapproval['stage_no'] == 4) {
                      $stagenumber = '4th Stage';
                    }

                    if ($getapproval['stage_no'] == 5) {
                      $stagenumber = '5th Stage';
                    }

                    if ($getapproval['stage_no'] == 6) {
                      $stagenumber = '6th Stage';
                    }

                    if ($getapproval['stage_no'] == 7) {
                      $stagenumber = '7th Stage';
                    }

                    if ($getapproval['stage_no'] == 8) {
                      $stagenumber = '8th Stage';
                    }

                    if ($getapproval['stage_no'] == 9) {
                      $stagenumber = '9th Stage';
                    }

                    if ($getapproval['stage_no'] == 10) {
                      $stagenumber = '10th Stage';
                    }

                    ?>

                    <tr>

                      <td><?php echo $n; ?></td>

                      <td><?php echo $stagenumber; ?></td>

                      <td><?php echo $stg_name; ?></td>

                      <td><?php echo $emp_type; ?></td>

                      <td><?php echo $approver; ?></td>

                      <td><?php echo $remarks; ?></td>

                      <td><?php echo $tat; ?></td>

                      <td><?php echo $parallel; ?></td>

                    </tr>

                <?php $n++;
                  }
                } ?>

              </tbody>

            </table>

          </div>

        </fieldset>
        <br />
        <!-- Approval Trail -->
        <?php
        $aprvlhistry = mysqli_query($con, "SELECT * FROM `module_approval_matrix_history_details` WHERE `parent_id` = $id ORDER BY  `id`  ASC");
        if (mysqli_num_rows($aprvlhistry) > 0) {
        ?>
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
              <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0">Approval Trail:</h5>
              </div>
              <div class="panel-body">
                <div class="panel-group" id="accordion">
                  <div class="panel panel-default">
                    <div class="panel-heading">
                      <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                          class="text-decoration-none"> <i
                            class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details
                          :</a>
                      </h4>
                    </div>
                    <div id="collapseOne" class="panel-collapse collapse in">
                      <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="table-responsive" style="max-height:200px;overflow-y:auto;">
                            <table class="table table-striped table-bordered table-hover">
                              <thead class="bg-success">
                                <th style="width: 73px;" class="text-center">Sl.NO</th>
                                <th class="text-center">Action By</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Message</th>
                                <th class="text-center">Trail Date and Time</th>
                                <th class="text-center">IP Address</th>
                              </thead>
                              <tbody>
                                <?php
                                $i = 1;
                                while ($row = mysqli_fetch_object($aprvlhistry)) {
                                  $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                                  $employee = mysqli_fetch_object($employeeQuery);
                                ?>
                                  <tr>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center"><?php echo $employee->fullname; ?></td>
                                    <td class="text-center"><?php echo $row->aprvl_remark ? $row->aprvl_remark : 'Not Available'; ?></td>
                                    <td class="text-center"><?php echo $row->aprvl_message ? $row->aprvl_message : 'Not Available'; ?></td>
                                    <td class="text-center">
                                      <?php
                                      $created_on = $row->created_on;
                                      $con_datefomat = getdateformat($con); //D-M-Y
                                      $con_dt = date($con_datefomat, strtotime($created_on));
                                      $your_array = explode(" ", $created_on);
                                      ?>
                                      <?php echo $con_dt . " " . $your_array[1]; ?></td>
                                    <td class="text-center">
                                      <?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                  </tr>
                                <?php
                                  $i++;
                                }
                                ?>
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php } ?>

      </div>

    </div>

    <?php require_once('../new_footer.php'); ?>

<?php
function getSequenceParallelApprovers($con, $parentId)
{
    $groups = [];

    $query = mysqli_query(
        $con,
        "SELECT group_id, abbr_type, emp_id
         FROM module_approval_matrix_sp_details
         WHERE parent_id = '" . (int)$parentId . "'
         ORDER BY group_id, id"
    );

    while ($row = mysqli_fetch_assoc($query)) {
        $groupId = $row['group_id'] ?: 'Ungrouped';

        $abbrNames = [
            'DH' => 'Department Head',
            'VH' => 'Vertical Head',
            'BH' => 'Business Unit Head',
            'RA' => 'Reporting Authority',
            'PM' => 'Project Manager',
            'PI' => 'Project Incharge',
            'ZH' => 'Zonal Head',
            'SM' => 'Segment Manager',
            'FM' => 'Factory Manager',
            'LM' => 'Location Manager',
            'OM' => 'Organisation Manager'
        ];

        if (!isset($groups[$groupId])) {
            $groups[$groupId] = [];
        }

        if ($row['abbr_type'] !== 'IN' && isset($abbrNames[$row['abbr_type']])) {
            $groups[$groupId][] = $abbrNames[$row['abbr_type']];
        }

        if (!empty($row['emp_id'])) {
            $employeeQuery = mysqli_query(
                $con,
                "SELECT fullname FROM mstr_emp
                 WHERE id = '" . (int)$row['emp_id'] . "'"
            );

            $employee = mysqli_fetch_object($employeeQuery);

            if ($employee) {
                $groups[$groupId][] = $employee->fullname;
            }
        }
    }

    $result = [];

    foreach ($groups as $groupId => $approvers) {
        $result[] = '<b>Group ' . htmlspecialchars($groupId) . ':</b> '
            . htmlspecialchars(implode(', ', array_unique($approvers)));
    }

    return implode('<br>', $result);
}
?>

