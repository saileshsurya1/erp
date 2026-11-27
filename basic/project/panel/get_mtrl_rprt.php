<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<script>
  $(document).ready(function() {
    $('#proid').DataTable({
        responsive: true,
    });
  })
</script>

<!-- VENDOR DATE SEARCH -->

<?php if((isset($_POST['vnd_id'])) && (isset($_POST['from_dt'])) && (isset($_POST['to_dt'])) && ($_POST['pct_id'] == '') && ($_POST['spct_id'] == '') && ($_POST['bms_id'] == '')){ ?>
            <table class="table table-bordered" style="border: 3px double black;" id='proid'>
              <thead style="background-color: #d8c5d0;">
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
                    TOTAL CONSUMED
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
                  <th>Qty</th>
                  <th>Unit</th>
                </tr>
              </thead>
              <tbody>

  <?php
    $vndr_id = $_POST['vnd_id'];
    $to_dt = $_POST['to_dt'];
    $from_dt = $_POST['from_dt'];

    $ftqry = mysqli_query($con,"SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` ");

    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            <td>
              <?php
                 $rcvqry = mysqli_query($con,"SELECT SUM(y.`rcv_qty`) as rcvq FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth = mysqli_fetch_object($rcvqry);
                 if(isset($rcvfth->rcvq)){ $rcv1 = $rcvfth->rcvq; }
                 else{$rcv1 = '0';}

                 $rcvqry1 = mysqli_query($con,"SELECT SUM(y.`received_qty`) as recv FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth1 = mysqli_fetch_object($rcvqry1);
                 if(isset($rcvfth1->recv)) {$rcv2 = $rcvfth1->recv; }
                 else{$rcv2 = '0';}

                 $ttlrcv = $rcv1 + $rcv2;
                 echo $ttlrcv;
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`vndr_nm` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                else{$isu = '0';}

                $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $isufth1 = mysqli_fetch_object($isuqry1);
                if(isset($isufth1->issue)){ $isu1 = $isufth1->issue; }
                else{$isu1 = '0';} 

                $ttlisu = $isu+$isu1;
                echo $ttlisu;
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt'  ");
                $usedfth = mysqli_fetch_object($usedqry);
                if(isset($usedfth->usq)){ $used1 = $usedfth->usq; echo $used1; }
                else{$used1 = '0'; echo $used1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt'  ");
                $thftfth = mysqli_fetch_object($thftqry);
                if(isset($thftfth->thq)){ $thft1 = $thftfth->thq; echo $thft1; }
                else{$thft1 = '0'; echo $thft1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $dmgfth = mysqli_fetch_object($dmgqry);
                if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq; echo $dmg1; }
                else{$dmg1 = '0'; echo $dmg1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                echo $ttlrcv - ($ttlisu+$used1+$thft1+$dmg1);
              ?>
            </td>
            <td>
              
            </td>

            
          </tr>  
          <?php $i++; } ?>  
        </tbody>

                     
                  
      </table>

<?php } ?>

<?php if((isset($_POST['vnd_id'])) && (isset($_POST['from_dt'])) && (isset($_POST['to_dt'])) && ($_POST['pct_id'] != '') && ($_POST['spct_id'] == '') && ($_POST['bms_id'] == '')){ ?>

<!-- PROJECT DATE SEARCH -->


            <table class="table table-bordered" style="border: 3px double black;" id="proid">
              <thead style="background-color: #d8c5d0;">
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
                    TOTAL CONSUMED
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
                  <th>Qty</th>
                  <th>Unit</th>
                </tr>
              </thead>
              <tbody>

  <?php
    $vndr_id = $_POST['vnd_id'];
    $prj_id = $_POST['pct_id'];
    $to_dt = $_POST['to_dt'];
    $from_dt = $_POST['from_dt'];
    $ftqry = mysqli_query($con,"SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` ");
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            <td>
              <?php
                 $rcvqry = mysqli_query($con,"SELECT SUM(y.`rcv_qty`) as rcvq FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth = mysqli_fetch_object($rcvqry);
                 if(isset($rcvfth->rcvq)){ $rcv1 = $rcvfth->rcvq; }
                 else{$rcv1 = '0';}

                 $rcvqry1 = mysqli_query($con,"SELECT SUM(y.`received_qty`) as recv FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth1 = mysqli_fetch_object($rcvqry1);
                 if(isset($rcvfth1->recv)) {$rcv2 = $rcvfth1->recv; }
                 else{$rcv2 = '0';}

                 $ttlrcv = $rcv1 + $rcv2;
                 echo $ttlrcv;
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`vndr_nm` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                else{$isu = '0';}

                $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prjct_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $isufth1 = mysqli_fetch_object($isuqry1);
                if(isset($isufth1->issue)){ $isu1 = $isufth1->issue; }
                else{$isu1 = '0';} 

                $ttlisu = $isu+$isu1;
                echo $ttlisu;
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $usedfth = mysqli_fetch_object($usedqry);
                if(isset($usedfth->usq)){ $used1 = $usedfth->usq; echo $used1; }
                else{$used1 = '0'; echo $used1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $thftfth = mysqli_fetch_object($thftqry);
                if(isset($thftfth->thq)){ $thft1 = $thftfth->thq; echo $thft1; }
                else{$thft1 = '0'; echo $thft1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $dmgfth = mysqli_fetch_object($dmgqry);
                if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq; echo $dmg1; }
                else{$dmg1 = '0'; echo $dmg1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                echo $ttlrcv - ($ttlisu+$used1+$thft1+$dmg1);
              ?>
            </td>
            <td>
              
            </td>

            
          </tr>   
          <?php $i++; } ?>
        </tbody>

                      
                  
      </table>

<?php } ?>

<?php if((isset($_POST['vnd_id'])) && (isset($_POST['from_dt'])) && (isset($_POST['to_dt'])) && ($_POST['pct_id'] != '') && ($_POST['spct_id'] != '') && ($_POST['bms_id'] == '')){ ?>
<!-- SUB-PROJECT SEARCH -->
            <table class="table table-bordered" style="border: 3px double black;" id='proid'>
              <thead style="background-color: #d8c5d0;">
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
                    TOTAL CONSUMED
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
                  <th>Qty</th>
                  <th>Unit</th>
                </tr>
              </thead>
               <tbody>

  <?php
    $vndr_id = $_POST['vnd_id'];
    $prj_id = $_POST['pct_id'];
    $sprj_id = $_POST['spct_id'];
    $to_dt = $_POST['to_dt'];
    $from_dt = $_POST['from_dt'];
    $ftqry = mysqli_query($con,"SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND x.`spj_id` = '$sprj_id' AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` ");
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
       
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            <td>
              <?php
                 $rcvqry = mysqli_query($con,"SELECT SUM(y.`rcv_qty`) as rcvq FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth = mysqli_fetch_object($rcvqry);
                 if(isset($rcvfth->rcvq)){ $rcv1 = $rcvfth->rcvq; }
                 else{$rcv1 = '0';}

                 $rcvqry1 = mysqli_query($con,"SELECT SUM(y.`received_qty`) as recv FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth1 = mysqli_fetch_object($rcvqry1);
                 if(isset($rcvfth1->recv)) {$rcv2 = $rcvfth1->recv; }
                 else{$rcv2 = '0';}

                 $ttlrcv = $rcv1 + $rcv2;
                 echo $ttlrcv;
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`vndr_nm` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                else{$isu = '0';}

                $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prjct_id` = '$prj_id' AND x.`sub_prjct_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $isufth1 = mysqli_fetch_object($isuqry1);
                if(isset($isufth1->issue)){ $isu1 = $isufth1->issue; }
                else{$isu1 = '0';} 

                $ttlisu = $isu+$isu1;
                echo $ttlisu;
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $usedfth = mysqli_fetch_object($usedqry);
                if(isset($usedfth->usq)){ $used1 = $usedfth->usq; echo $used1; }
                else{$used1 = '0'; echo $used1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $thftfth = mysqli_fetch_object($thftqry);
                if(isset($thftfth->thq)){ $thft1 = $thftfth->thq; echo $thft1; }
                else{$thft1 = '0'; echo $thft1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $dmgfth = mysqli_fetch_object($dmgqry);
                if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq; echo $dmg1; }
                else{$dmg1 = '0'; echo $dmg1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                echo $ttlrcv - ($ttlisu+$used1+$thft1+$dmg1);
              ?>
            </td>
            <td>
              
            </td>

            
          </tr>   
          <?php $i++; } ?>
        </tbody>

                      
                  
      </table>

<?php } ?>

<?php if((isset($_POST['vnd_id'])) && (isset($_POST['from_dt'])) && (isset($_POST['to_dt'])) && ($_POST['pct_id'] != '') && ($_POST['spct_id'] != '') && ($_POST['bms_id'] != '')){ ?>
<!-- BMS SEARCH -->
            <table class="table table-bordered" style="border: 3px double black;" id='proid'>
              <thead style="background-color: #d8c5d0;">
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
                    TOTAL CONSUMED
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
                  <th>Qty</th>
                  <th>Unit</th>
                </tr>
              </thead>
              <tbody>

  <?php
    $vndr_id = $_POST['vnd_id'];
    $prj_id = $_POST['pct_id'];
    $sprj_id = $_POST['spct_id'];
    $to_dt = $_POST['to_dt'];
    $from_dt = $_POST['from_dt'];
    $bms_id = $_POST['bms_id'];

    $ftqry = mysqli_query($con,"SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND x.`spj_id` = '$sprj_id' AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` AND y.`sub_work` = '$bms_id' ");
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            <td>
              <?php
                 $rcvqry = mysqli_query($con,"SELECT SUM(y.`rcv_qty`) as rcvq FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth = mysqli_fetch_object($rcvqry);
                 if(isset($rcvfth->rcvq)){ $rcv1 = $rcvfth->rcvq; }
                 else{$rcv1 = '0';}

                 $rcvqry1 = mysqli_query($con,"SELECT SUM(y.`received_qty`) as recv FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth1 = mysqli_fetch_object($rcvqry1);
                 if(isset($rcvfth1->recv)) {$rcv2 = $rcvfth1->recv; }
                 else{$rcv2 = '0';}

                 $ttlrcv = $rcv1 + $rcv2;
                 echo $ttlrcv;
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`vndr_nm` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                else{$isu = '0';}

                $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prjct_id` = '$prj_id' AND x.`sub_prjct_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $isufth1 = mysqli_fetch_object($isuqry1);
                if(isset($isufth1->issue)){ $isu1 = $isufth1->issue; }
                else{$isu1 = '0';} 

                $ttlisu = $isu+$isu1;
                echo $ttlisu;
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $usedfth = mysqli_fetch_object($usedqry);
                if(isset($usedfth->usq)){ $used1 = $usedfth->usq; echo $used1; }
                else{$used1 = '0'; echo $used1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $thftfth = mysqli_fetch_object($thftqry);
                if(isset($thftfth->thq)){ $thft1 = $thftfth->thq; echo $thft1; }
                else{$thft1 = '0'; echo $thft1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $dmgfth = mysqli_fetch_object($dmgqry);
                if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq; echo $dmg1; }
                else{$dmg1 = '0'; echo $dmg1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                echo $ttlrcv - ($ttlisu+$used1+$thft1+$dmg1);
              ?>
            </td>
            <td>
              
            </td>

            
          </tr>   
          <?php $i++; } ?>
        </tbody>

                      
                  
      </table>

<?php } ?>