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

<?php if((isset($_POST['vndr_id'])) && (!isset($_POST['to_dt']))){ ?>
						<table class="table table-bordered" style="border: 3px double black;" id="table2excel">
              <thead style="background-color: #d8c5d0;">
                <tr>
                  <th rowspan="2">SL. NO.</th>
                  <th rowspan="2">MATERIALS</th>
                  <th rowspan="2">UOM</th>
                  <!-- <th colspan="2" style="text-align: center;">
                    RECEIVED AT STORE
                  </th> -->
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
                    BALANCE
                  </th>
                </tr>
                <tr>
                  <!-- <th>Qty</th>
                  <th>Unit</th> -->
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
    $vndr_id = $_POST['vndr_id'];
    $ftqry = mysqli_query($con,"SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` GROUP BY z.`material_name` ");
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            
              <?php
                 //$rcvqry = mysqli_query($con,"SELECT SUM(y.`rcv_qty`) as rcvq FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                 //$rcvfth = mysqli_fetch_object($rcvqry);
                 //if(isset($rcvfth->rcvq)){ $rcv1 = $rcvfth->rcvq; }
                 //else{$rcv1 = '0';}

                 //$rcvqry1 = mysqli_query($con,"SELECT SUM(y.`received_qty`) as recv FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                 //$rcvfth1 = mysqli_fetch_object($rcvqry1);
                 //if(isset($rcvfth1->recv)) {$rcv2 = $rcvfth1->recv; }
                 //else{$rcv2 = '0';}

                 //$ttlrcv = $rcv1 + $rcv2;
                 //echo $ttlrcv;
              ?>
            

            <td>
              <?php
                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`vndr_nm` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                else{$isu = '0';}

                $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`rcv_vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                $isufth1 = mysqli_fetch_object($isuqry1);
                if(isset($isufth1->issue)){ $isu1 = $isufth1->issue; }
                else{$isu1 = '0';}

                $isuqry12 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                $isufth12 = mysqli_fetch_object($isuqry12);
                if(isset($isufth12->issue)){ $isu12 = $isufth12->issue; }
                else{$isu12 = '0';} 

                $ttlisu = ($isu+$isu1)-$isu12;
                echo $ttlisu;
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                $usedfth = mysqli_fetch_object($usedqry);
                if(isset($usedfth->usq)){ $used1 = $usedfth->usq; echo $used1; }
                else{$used1 = '0'; echo $used1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                $thftfth = mysqli_fetch_object($thftqry);
                if(isset($thftfth->thq)){ $thft1 = $thftfth->thq; echo $thft1; }
                else{$thft1 = '0'; echo $thft1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                $dmgfth = mysqli_fetch_object($dmgqry);
                if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq; echo $dmg1; }
                else{$dmg1 = '0'; echo $dmg1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                echo $ttlisu - ($used1+$thft1+$dmg1);
              ?>
            </td>
            <td>
              
            </td>

            
          </tr>   
          <?php $i++; } ?>
        </tbody>

                      
                  
      </table>

<?php } ?>

<!-- PROJECT SEARCH -->

<?php if((isset($_POST['pct_id'])) && (!isset($_POST['spct_id']))){ ?>
            <table class="table table-bordered" style="border: 3px double black;" id='proid'>
              <thead style="background-color: #d8c5d0;">
                <tr>
                  <th rowspan="2">SL. NO.</th>
                  <th rowspan="2">MATERIALS</th>
                  <th rowspan="2">UOM</th>
                  <!-- <th colspan="2" style="text-align: center;">
                    RECEIVED AT STORE
                  </th> -->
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
                    BALANCE
                  </th>
                </tr>
                <tr>
                  <!-- <th>Qty</th>
                  <th>Unit</th> -->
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
    $ftqry = mysqli_query($con,"SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` GROUP BY z.`material_name` ");
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            
              <?php
                 //$rcvqry = mysqli_query($con,"SELECT SUM(y.`rcv_qty`) as rcvq FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                 //$rcvfth = mysqli_fetch_object($rcvqry);
                 //if(isset($rcvfth->rcvq)){ $rcv1 = $rcvfth->rcvq; }
                 //else{$rcv1 = '0';}

                 //$rcvqry1 = mysqli_query($con,"SELECT SUM(y.`received_qty`) as recv FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                 //$rcvfth1 = mysqli_fetch_object($rcvqry1);
                 //if(isset($rcvfth1->recv)) {$rcv2 = $rcvfth1->recv; }
                 //else{$rcv2 = '0';}

                 //$ttlrcv = $rcv1 + $rcv2;
                 //echo $ttlrcv;
              ?>
            

            <td>
              <?php
                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`vndr_nm` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                else{$isu = '0';}

                $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prjct_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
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
                $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                $usedfth = mysqli_fetch_object($usedqry);
                if(isset($usedfth->usq)){ $used1 = $usedfth->usq; echo $used1; }
                else{$used1 = '0'; echo $used1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                $thftfth = mysqli_fetch_object($thftqry);
                if(isset($thftfth->thq)){ $thft1 = $thftfth->thq; echo $thft1; }
                else{$thft1 = '0'; echo $thft1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                $dmgfth = mysqli_fetch_object($dmgqry);
                if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq; echo $dmg1; }
                else{$dmg1 = '0'; echo $dmg1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                echo $ttlisu - ($used1+$thft1+$dmg1);
              ?>
            </td>
            <td>
              
            </td>

            
          </tr>   
          <?php $i++; } ?>
        </tbody>

                      
                  
      </table>

<?php } ?>

<!-- SUB-PROJECT SEARCH -->

<?php if((isset($_POST['spct_id'])) && isset($_POST['pct_id']) && (!isset($_POST['bms_id']))){ ?>
            <table class="table table-bordered" style="border: 3px double black;" id='proid'>
              <thead style="background-color: #d8c5d0;">
                <tr>
                  <th rowspan="2">SL. NO.</th>
                  <th rowspan="2">MATERIALS</th>
                  <th rowspan="2">UOM</th>
                  <!-- <th colspan="2" style="text-align: center;">
                    RECEIVED AT STORE
                  </th> -->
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
                    BALANCE
                  </th>
                  
                </tr>
                <tr>
                  <!-- <th>Qty</th>
                  <th>Unit</th> -->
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
    $ftqry = mysqli_query($con,"SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND x.`spj_id` = '$sprj_id' AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` GROUP BY z.`material_name` ");
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            
              <?php
                 //$rcvqry = mysqli_query($con,"SELECT SUM(y.`rcv_qty`) as rcvq FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                 //$rcvfth = mysqli_fetch_object($rcvqry);
                 //if(isset($rcvfth->rcvq)){ $rcv1 = $rcvfth->rcvq; }
                 //else{$rcv1 = '0';}

                 //$rcvqry1 = mysqli_query($con,"SELECT SUM(y.`received_qty`) as recv FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                 //$rcvfth1 = mysqli_fetch_object($rcvqry1);
                // if(isset($rcvfth1->recv)) {$rcv2 = $rcvfth1->recv; }
                 //else{$rcv2 = '0';}

                 //$ttlrcv = $rcv1 + $rcv2;
                 //echo $ttlrcv;
              ?>
            

            <td>
              <?php
                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`vndr_nm` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                else{$isu = '0';}

                $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prjct_id` = '$prj_id' AND x.`sub_prjct_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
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
                $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                $usedfth = mysqli_fetch_object($usedqry);
                if(isset($usedfth->usq)){ $used1 = $usedfth->usq; echo $used1; }
                else{$used1 = '0'; echo $used1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                $thftfth = mysqli_fetch_object($thftqry);
                if(isset($thftfth->thq)){ $thft1 = $thftfth->thq; echo $thft1; }
                else{$thft1 = '0'; echo $thft1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                $dmgfth = mysqli_fetch_object($dmgqry);
                if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq; echo $dmg1; }
                else{$dmg1 = '0'; echo $dmg1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                echo $ttlisu - ($used1+$thft1+$dmg1);
              ?>
            </td>
            <td>
              
            </td>

            
          </tr>
          <?php $i++; } ?>   
        </tbody>

                      
                  
      </table>

<?php } ?>

<!-- BMS SEARCH -->

<?php if((isset($_POST['spct_id'])) && isset($_POST['pct_id']) && isset($_POST['bms_id'])){ ?>
            <table class="table table-bordered" style="border: 3px double black;" id="proid">
              <thead style="background-color: #d8c5d0;">
                <tr>
                  <th rowspan="2">SL. NO.</th>
                  <th rowspan="2">MATERIALS</th>
                  <th rowspan="2">UOM</th>
                  <!-- <th colspan="2" style="text-align: center;">
                    RECEIVED AT STORE
                  </th> -->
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
                    BALANCE
                  </th>
                  
                </tr>
                <tr>
                  <!-- <th>Qty</th>
                  <th>Unit</th> -->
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
    $bms_id = $_POST['bms_id'];

    $ftqry = mysqli_query($con,"SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND x.`spj_id` = '$sprj_id' AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` AND y.`sub_work` = '$bms_id' GROUP BY z.`material_name` ");
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            
              <?php
                 /*$rcvqry = mysqli_query($con,"SELECT SUM(y.`rcv_qty`) as rcvq FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                 $rcvfth = mysqli_fetch_object($rcvqry);
                 if(isset($rcvfth->rcvq)){ $rcv1 = $rcvfth->rcvq; }
                 else{$rcv1 = '0';}

                 $rcvqry1 = mysqli_query($con,"SELECT SUM(y.`received_qty`) as recv FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                 $rcvfth1 = mysqli_fetch_object($rcvqry1);
                 if(isset($rcvfth1->recv)) {$rcv2 = $rcvfth1->recv; }
                 else{$rcv2 = '0';}

                 $ttlrcv = $rcv1 + $rcv2;
                 echo $ttlrcv;*/
              ?>
            

            <td>
              <?php
                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`vndr_nm` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                else{$isu = '0';}

                $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prjct_id` = '$prj_id' AND x.`sub_prjct_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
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
                $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                $usedfth = mysqli_fetch_object($usedqry);
                if(isset($usedfth->usq)){ $used1 = $usedfth->usq; echo $used1; }
                else{$used1 = '0'; echo $used1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                $thftfth = mysqli_fetch_object($thftqry);
                if(isset($thftfth->thq)){ $thft1 = $thftfth->thq; echo $thft1; }
                else{$thft1 = '0'; echo $thft1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                $dmgfth = mysqli_fetch_object($dmgqry);
                if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq; echo $dmg1; }
                else{$dmg1 = '0'; echo $dmg1;} 
              ?>
            </td>
            <td></td>

            <td>
              <?php
                echo $ttlisu - ($used1+$thft1+$dmg1);
              ?>
            </td>
            <td>
              
            </td>

            
          </tr>  
          <?php $i++; } ?>  
        </tbody>

                     
                  
      </table>

<?php } ?>

