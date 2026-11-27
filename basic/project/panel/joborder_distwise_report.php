<?php require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php'); //-  for header
error_reporting(0);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Joborder Habitat Wise Report : Suryam Group</title>
  <style>
    label {
      text-align: center;
    }

    .glyphicon {
      line-height: 0 !important;
    }
  </style>

  <script>
    $(document).ready(function() {
      startclock();
    })
  </script>
  <script>
    $(function() {
      $('#datetimepicker1,#datetimepicker2').datetimepicker({
        format: 'YYYY-MM-DD'
      });
    });
  </script>

  <script>
    $(document).ready(function() {
      $('#proid,#table2excel').DataTable({
        responsive: true,
      });
    })
  </script>

</head>

<body>

  <div id="page-wrapper">
    <section class="top-sec">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <h4 class="alert-success p-3 text-center">Job Order Detail Page Report
            <span class="float-right list_icon mt-1">
              <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-2xl"></i></a>
            </span>
          </h4>
        </div>
      </div>

      <?php
      $id = $_GET['id'];
      $bms_id = $_GET['sbid'];
      $nwqry = mysqli_query($con, "SELECT DISTINCT z.*, x.`pname`, x.`id` as prjid, y.`spname`, y.`pid`, y.`id` as spjid, a.`sub_proj_id`,a.`uniqcode`, a.`id` as jqid, a.`total`, d.`sub_bms` FROM `prj_vendor` b, `prj_project` x, `prj_subproject` y, `prj_joborder_req` z, `prj_joborder_req_dtls` a, `prj_sub_bms` d WHERE z.`jon` = '$id' AND x.`id`=y.`pid` AND y.`id`=a.`sub_proj_id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` AND d.`id`=a.`bm` GROUP BY z.`job_req_no` ASC ");


      $nwobj = mysqli_fetch_object($nwqry);

      $history = -1;
      ?>

      <!-- /.row -->
      <div class="row">
        <!-- Body Starts Here -->

        <fieldset>

          <div style="text-align: center;">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="pono">JOB Order No. : </label>
                  <?php if (isset($nwobj->jon)) {
                    echo $nwobj->jon;
                  } ?>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="loa_date">Total Job Value : </label>
                  <?php
                  $sumqry = mysqli_query($con, "SELECT SUM(`total`) as total FROM `prj_joborder_req_dtls`WHERE `uniqcode` = '$nwobj->uniqval' ");
                  $sumfth = mysqli_fetch_object($sumqry);
                  if (isset($sumfth->total)) {
                    $sum = $sumfth->total;
                  } else {
                    $sum = '0';
                  }
                  echo $sum;
                  ?>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="award_value">Date : </label>
                  <?php if (isset($nwobj->jondt)) {                
                    echo date('d-m-Y', strtotime($nwobj->jondt)) ;
                    
                  } ?>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="unit_value">Project : </label>
                  <?php if (isset($nwobj->pname)) {
                    echo $nwobj->pname;
                  } ?>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="unit_value">Sub Project : </label>
                  <?php if (isset($nwobj->spname)) {
                    echo $nwobj->spname;
                  } ?>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="unit_value">BMS : </label>
                  <?php
                  $sb = mysqli_query($con, "SELECT sub_bms FROM prj_sub_bms WHERE id = '$bms_id' ");
                  //echo "SELECT sub_bms FROM prj_sub_bms WHERE id = '$bms_id' ";exit;
                  $ftcsb = mysqli_fetch_object($sb);
                  if (isset($ftcsb->sub_bms)) {

                    echo $get_sub_bms = $ftcsb->sub_bms;
                  } else {
                    echo $get_sub_bms = '';
                  }
                  ?>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="unit_value">BMS Job Value : </label>
                  <?php
                  $sumqry1 = mysqli_query($con, "SELECT total FROM `prj_joborder_req_dtls`WHERE bm = '$bms_id' AND `uniqcode` = '$nwobj->uniqval'");
                  $sumfth1 = mysqli_fetch_object($sumqry1);
                  if (isset($sumfth1->total)) {
                    $sum1 = $sumfth1->total;
                  } else {
                    $sum1 = '0';
                  }
                  echo $sum1;
                  ?>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="unit_value">Comp : </label>
                  <?php
                  $workqry = mysqli_query($con, "SELECT SUM(work_value) as work_value  FROM `prj_dpr_subwork` WHERE project_name = '$nwobj->prjid' AND sub_prj_id = '$nwobj->spjid' AND sub_work = '$bms_id' AND vendor_name = '$nwobj->vendor' and jo_no = '$nwobj->jon' ");
                  $workfth = mysqli_fetch_object($workqry);
                  if (isset($workfth->work_value)) {
                    $value = $workfth->work_value;
                  } else {
                    $value = '0';
                  }
                  echo $value;
                  ?>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="unit_value">Pending : </label>
                  <?php
                  $pend = ($sum1 - $value);
                  echo $pend;
                  ?>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="unit_value">COMP % : </label>
                  <?php
                  $workper = (($sum1 - $pend) / $sum1) * 100;
                  echo round($workper, 2);
                  ?>
                </div>
              </div>
            </div>
        </fieldset>

        <table class="table table-striped table-bordered table-hover w-100" id="table2excel">
          <thead>
            <tr>
              <th>SL. NO.</th>
              <th>DIST</th>
              <th>BLOCK</th>
              <th>GP</th>
              <th>VILLAGE</th>
              <th>HABITAT</th>
              <th>UNIT</th>
              <th>Total VAL</th>
              <th>WORK VAL</th>
              <th>PEND VAL</th>
              <th>COMP %</th>
              <th>PEND %</th>

            </tr>
          </thead>
          <tbody>

            <?php
            $jid = $_GET['id'];
            $bmi = $_GET['sbid'];

            $ftqry = mysqli_query($con, "SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename` FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d WHERE x.`vendor_jo`='$jid' AND x.`unique_id`=y.`unique_id` AND z.`bms`='$bmi' AND z.`habitat`=y.`habitat`AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id` GROUP BY y.`habitat`");


            $i = 1;
            while ($fetch = mysqli_fetch_object($ftqry)) {

            ?>

              <tr>

                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->distname; ?></td>
                <td><?php echo $fetch->blockname; ?></td>
                <td><?php echo $fetch->gpname; ?></td>
                <td><?php echo $fetch->villagename; ?></td>
                <td><?php echo $fetch->habitat; ?></td>
                <td>
                  <?php

                  $bmq = mysqli_query($con, "SELECT SUM(qty) as smqt FROM prj_vndr_bms_assign WHERE unique_id = '$fetch->unique_id' AND habitat = '$fetch->habitat' AND bms = '$bmi' ");
                  $ftbmq = mysqli_fetch_object($bmq);
                  echo $ftbmq->smqt;
                  ?>
                </td>
                <td>
                  <?php
                  $sumqry = mysqli_query($con, "SELECT unit_price FROM `prj_joborder_req_dtls` WHERE bm = '$bms_id' AND `uniqcode` = '$nwobj->uniqval'");
                  $sumfth = mysqli_fetch_object($sumqry);
                  if (isset($sumfth->unit_price)) {
                    $sum = $sumfth->unit_price * $ftbmq->smqt;
                  } else {
                    $sum = '0';
                  }
                  echo $sum;
                  ?>
                </td>
                <td>
                  <?php
                  $workqry = mysqli_query($con, "SELECT SUM(`work_value`) as work_value  FROM `prj_dpr_subwork` WHERE project_name = '$nwobj->prjid' AND sub_prj_id = '$nwobj->spjid' AND sub_work = '$bms_id' AND vendor_name = '$nwobj->vendor' AND `habitat`= '$fetch->habitat' and did='$fetch->did' and bid='$fetch->bid' and gid='$fetch->gid'and vid='$fetch->vid' and jo_no='$fetch->vendor_jo'");
                  $workfth = mysqli_fetch_object($workqry);
                  if (isset($workfth->work_value)) {
                    $value = $workfth->work_value;
                  } else {
                    $value = '0';
                  }
                  echo $value;
                  ?>
                </td>
                <td>
                  <?php
                  $pend = ($sum - $value);
                  echo $pend;
                  ?>
                </td>
                <td>
                  <?php
                  if ($sum == 0) {
                    $prc = 0;
                  } else {
                    $workper = (($sum - $pend) / $sum) * 100;
                    $prc = round($workper, 2);
                  }
                  echo $prc;
                  ?>
                </td>
                <td>
                  <?php $pendper = ($pend / $sum) * 100;
                  echo round($pendper, 2); ?>

                </td>

              </tr>
            <?php $i++;
            } ?>
          </tbody>
        </table>
        <div class="col-lg-12" style="padding: 20px;" id="mat_dtls">
        </div>
        <!-- //Body Ends Here -->
      </div>
      <!-- /.row -->
  </div>
  <!-- /#page-wrapper -->
  <?php require_once('../../new_footer.php'); ?>
</body>

</html>