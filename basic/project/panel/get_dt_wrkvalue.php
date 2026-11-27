<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<script>
  $(document).ready(function() {
    $('#proide').DataTable({
        dom: 'lBfrtip',
        scrollY: 300,
        //scrollX: true,
        buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
              {extend: 'print',
                  customize: function(win) {
                      $(win.document.body).addClass('white-bg');
                      $(win.document.body).css('font-size', '10px');
                      $(win.document.body).find('table')
                              .addClass('compact')
                              .css('font-size', 'inherit');
          }
            }
        ]
    });
  });
</script>
<!-- VENDOR SEARCH -->

<?php if((isset($_POST['vndr_id'])) && (isset($_POST['to_dt']))){ ?>
			<div class="col-lg-12">
        <div class="panel panel-default">
          <div class="panel-heading" style="height: 40px;">
            <div class="row">
              <div class="col-lg-12">
              <?php 
                  $vndr_id = $_POST['vndr_id'];
              ?>
              <span style="float:right;">
              <!-- <form method="post" class="form-inline" action="downld_work_value_reprt.php?vndr_id=<?php echo $vndr_id;?>&from_dt=<?php echo $_POST['from_dt'];?>&to_dt=<?php echo $_POST['to_dt'];?>"> 
                  <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
              </form> -->
              </span>
              <span style="float:right;">
            <!--   <form method="post" class="form-inline" action="downld_work_value_reprt_xlxs.php?vndr_id=<?php echo $vndr_id;?>&from_dt=<?php echo $_POST['from_dt'];?>&to_dt=<?php echo $_POST['to_dt'];?>">
                  <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
              </form> -->
              
              </span> 
              </div>
            </div>
          </div>
      <!-- /.panel-heading -->
          <?php
          $vndr_id = $_POST['vndr_id'];
          $to_dt = $_POST['to_dt'];
          
          $from_dt = $_POST['from_dt'];
          $sql1="SELECT z.*, x.`pname`, x.`id` as prjid, y.`spname`, y.`pid`, y.`id` as spjid, a.`sub_proj_id`,a.`uniqcode`, a.`id`, a.`total`,b.`vendor_name` FROM `prj_vendor` b, `prj_project` x, `prj_subproject` y, `prj_joborder_req` z, `prj_joborder_req_dtls` a WHERE z.`vendor` = '$vndr_id' AND z.`vendor`=b.`id` AND x.`id`=y.`pid` AND y.`id`=a.`sub_proj_id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` AND DATE(z.`jondt`) BETWEEN '$from_dt' AND '$to_dt' GROUP BY z.`job_req_no`";
          $ftqry = mysqli_query($con,$sql1);
          $ftqry_count=mysqli_num_rows($ftqry);

          if($ftqry_count>10){
          ?>                      
          <input type="hidden" name="no_of_row" id="no_of_row" value="<?php echo $ftqry_count;?>">
          <?php }else{?>
          <input type="hidden" name="no_of_row" id="no_of_row" value="1">
          <?php }?>
          <div class="panel-body">
            <table id="proide" class="table table-bordered">
              <thead>
                <tr>
                  <th>SL. NO.</th>
                  <th>VENDOR NAME</th>
                  <th>JOB NO.</th>
                  <th>PROJECT</th>
                  <th>SUB PROJ</th>
                  <th>JOB VALUE</th>
                  <th>WORK VALUE</th>
                  <th>PENDING VALUE</th>
                  <th>WORK %</th>
                  <th>VIEW</th>
                </tr>
              </thead>
              <tbody>

              <?php
              $i = 1;
              while ($fetch= mysqli_fetch_object($ftqry)) {
              ?>
              <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->vendor_name; ?></td>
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
              <?php $i++; } ?>
              </tbody>     
                        
            </table>
          </div>
        </div>
      </div>

<?php } ?>




