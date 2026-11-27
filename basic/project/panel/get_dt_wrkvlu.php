<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<script>
  $(document).ready(function() {
    $('#proid,#table2excel').DataTable({
        responsive: true,
    });
  })
</script>
<!-- VENDOR SEARCH -->



<?php if((isset($_POST['vndr_id'])) && (isset($_POST['to_dt']))){ ?>
            <table class="table table-bordered" style="border: 3px double black;" id="table2excel">
              <thead style="background-color: #a9a9a9;">
                <tr>
                  <th>SL. NO.</th>
                  <th>JOB NO.</th>
                  <th>PROJECT</th>
                  <th>SUB PROJECT</th>
                  <th>JOB VALUE</th>
                  <th>WORK VALUE</th>
                  <th>PENDING VALUE</th>
                  <th>WORK %</th>
                  <th>VIEW</th>
                </tr>
              </thead>
              <tbody>

  <?php
    $vndr_id = $_POST['vndr_id'];
    $to_dt = $_POST['to_dt'];
    $from_dt = $_POST['from_dt'];

    $ftqry = mysqli_query($con,"SELECT z.*, x.`pname`, x.`id` as prjid, y.`spname`, y.`pid`, y.`id` as spjid, a.`sub_proj_id`,a.`uniqcode`, a.`id`, a.`total` FROM `prj_vendor` b, `prj_project` x, `prj_subproject` y, `prj_joborder_req` z, `prj_joborder_req_dtls` a WHERE z.`vendor` = '$vndr_id' AND x.`id`=y.`pid` AND y.`id`=a.`sub_proj_id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` AND DATE(z.`jondt`) BETWEEN '$from_dt' AND '$to_dt' GROUP BY z.`job_req_no` ASC ");

    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>                      
        
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->jon; ?></td>
            <td><?php echo $fetch->pname; ?></td>
            <td><?php echo $fetch->spname; ?></td>
            <td><?php 
                $sumqry = mysqli_query($con,"SELECT SUM(`total`) as total FROM `prj_joborder_req_dtls`WHERE `uniqcode` = '$fetch->uniqval' ");
                $sumfth = mysqli_fetch_object($sumqry);
                if(isset($sumfth->total)){
                $sum = $sumfth->total; 
              }else{
                $sum = '0';
              }
                echo $sum;
            ?></td>
            <td>
              <?php 
                $workqry = mysqli_query($con,"SELECT SUM(`work_value`) as work FROM `prj_dpr_subwork` WHERE project_name = '$fetch->prjid' AND sub_prj_id = '$fetch->spjid'");
                $workfth = mysqli_fetch_object($workqry);
                if(isset($workfth->work)){
                $value = $workfth->work;
              }else{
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
                $workper = (($sum - $pend)/$sum)*100;
                $fre = round($workper,2);
                echo $fre;
              ?>
            </td>
            <td nowrap style="text-align:center;">
            <a href="vendor_bms_report.php?id=<?php echo $fetch->jon; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> 
            </td>
          </tr>
          </tr>   
          <?php $i++; } ?>
        </tbody>

                      
                  
      </table>

<?php } ?>

