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

<?php if(isset($_POST['sprid'])){ ?>
						<table class="table table-bordered" style="border: 3px double black;" id="table2excel">
              <thead style="background-color:  #a9a9a9;">
                <tr>
                  <th>BM</th>
                  <th>DESCRIPTION</th>
                  <th>TOTAL V</th>
                  <th>COMP V</th>
                  <th>PEND V</th>
                  <th>VIEW</th>
                </tr>
              </thead>
              <tbody>

  <?php
    $p_id = $_POST['prid'];
    $sp_id = $_POST['sprid'];
    $ftqry = mysqli_query($con,"SELECT x.*, x.`id` as bid FROM `prj_bms_work_mstr` x, `prj_manpower_tow` y WHERE y.`project_id` = '$p_id' AND x.`unique_id`=y.`unique_id`");

    $i = 1;
    while ($fetch = mysqli_fetch_object($ftqry)) {

  ?>                      
        
          <tr>
            <td><?php echo $fetch->bms_work; ?></td>
            <td><?php echo $fetch->bms_work_alias; ?></td>
            <td>
              <?php 
                $fetqry = mysqli_query($con,"SELECT x.*, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`, SUM(x.`qty`) as tq FROM prj_order_add x, prj_order_details y, prj_order z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d WHERE z.`project_name`='$p_id' AND y.`sp_name`='$sp_id' AND x.`unique_id`=y.`unique_id` AND y.`unique_id`=z.`unique_id` AND a.`id`=x.`did` AND b.`id`=x.`bid` AND c.`id`=x.`gid` AND d.`id`=x.`vid`");
                $ftobj = mysqli_fetch_object($fetqry);
                $myqry = mysqli_query($con,"SELECT x.* FROM prj_bms_work_valuation x, prj_bms_valuation y WHERE x.`unique_id`=y.`unique_id` AND y.`project_id`='$p_id' AND y.`subprj_id`='$sp_id'");
                $myobj = mysqli_fetch_object($myqry);

                if(isset($ftobj->tq)){
                  $tq = $ftobj->tq;
                }else{
                  $tq = 0;
                }

                if(isset($myobj->work_vlu)){
                  $cmb = $myobj->work_vlu;
                }else{
                  $cmb = 0;
                }

                $value = $tq*$cmb;
                
                echo $value;
              
              ?>
            </td>
            <td>
              <?php  
                $bid = $fetch->bid;
                $nwqry = mysqli_query($con,"SELECT work_value FROM prj_dpr_subwork WHERE project_name='$p_id' AND sub_prj_id='$sp_id' AND sub_work='$bid'");
                $nwobj = mysqli_fetch_object($nwqry);
                if(isset($nwobj->work_value)){
                  $work = $nwobj->work_value;
                }else{
                  $work = 0;
                }
                echo $work;
              ?>
            </td>
            <td><?php 
                $total = $value - $work;
                echo $total;
            ?></td>
            <td nowrap style="text-align:center;">
            <a href="project_distwise_report.php?id=<?php echo $fetch->id; ?>&pid=<?php echo $p_id; ?>&spid=<?php echo $sp_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> 
            </td>
          </tr>   
          <?php $i++; } ?>
        </tbody>             
      </table>
<?php } ?>