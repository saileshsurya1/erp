<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<script>
  $(document).ready(function() {
    $('#proid').DataTable({
        responsive: true,
    });
  })
</script>

                                                    <!-- GODOWN DATE SEARCH -->

<?php if((isset($_POST['gdwn_id'])) && (isset($_POST['from_dt'])) && (isset($_POST['to_dt']))){ ?>
            <table class="table table-bordered" style="border: 3px double black;" id='proid'>
              <thead style="background-color: #82875e;">
                <tr>
                  <th rowspan="2">SL. NO.</th>
                  <th rowspan="2">MATERIALS</th>
                  <th rowspan="2">UOM</th>
                  <th colspan="2" style="text-align: center;">
                    RECEIVED AT STORE
                  </th>
                  <th colspan="2" style="text-align: center;">
                    TOTAL ISSUED
                  </th>
                  
                  <th colspan="2" style="text-align: center;">
                    THEFT
                  </th>
                  <th colspan="2" style="text-align: center;">
                    DAMAGE
                  </th>
                  <th colspan="2" style="text-align: center;">
                    BALANCE AT STORE
                  </th>
                  
                </tr>
                <tr>
                  <th>Qty</th>
                  <th>Unit</th>
                  <th>Qty</th>
                  <th>Unit</th>
                  <th>Qty</th>
                  <th>Unit</th>
                  <th>Qty</th>
                  <th>Unit</th>
                  <th>Qty</th>
                  <th>Unit</th>
                  
                </tr>
              </thead>
              <tbody>

  <?php

    $gdwn_id = $_POST['gdwn_id'];
    $to_dt = $_POST['to_dt'];
    $from_dt = $_POST['from_dt'];

    $ftqry = mysqli_query($con,"SELECT DISTINCT z.`material_name`, z.`uom`, z.`id`, y.`trnst_dip_qty` FROM `prj_dispatch` x, `prj_dispatch_material` y, `prj_material` z WHERE x.`godwn_id` = $gdwn_id AND x.`unique_id` = y.`unique_id` AND y.`trnst_matid` = z.`id` AND x.`arrvl_flag` = '1' AND DATE(x.`arrval_date`) BETWEEN '$from_dt' AND '$to_dt' ");

    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            <td>
              <?php $ttlrcv = $fetch->trnst_dip_qty; echo $ttlrcv; ?>
            </td>
            <td></td>

            <td>
              <?php
                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`godown` = '$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                else{$isu = '0';}
                echo $isu;
              ?>
            </td>
            <td></td>

            

            <td>
              
            </td>
            <td></td>

            <td>
              
            </td>
            <td></td>

            <td>
              <?php
                echo $ttlrcv - $isu;
              ?>
            </td>
            <td>
              
            </td>
          </tr>  
          <?php $i++; } ?>  
        </tbody>
       
      </table>

<?php } ?>