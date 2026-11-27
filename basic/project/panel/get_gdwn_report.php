<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<script>
  $(document).ready(function() {
    $('#proid').DataTable({
        responsive: true,
    });
  })
</script>
                                                    <!-- GODOWN SEARCH -->

<?php if((isset($_POST['godown_id'])) && (!isset($_POST['to_dt']))){ ?>
						<table class="table table-bordered" style="border: 3px double black;" id="proid">
              <thead style="background-color: #82875e;">
                <tr>
                  <th rowspan="2">SL. NO.</th>
                  <th rowspan="2">MATERIALS</th>
                  <th rowspan="2">UOM</th>
                  <th colspan="2" style="text-align: center;">
                    RECEIVED AT STORE
                  </th>
                  <th colspan="2" style="text-align: center;">
                    TOTAL ISSUED QTY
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
    $godown_id = $_POST['godown_id'];
    $ftqry = mysqli_query($con,"SELECT ly.`material_name`,ly.`uom`,ly.`id` FROM (SELECT DISTINCT z.`material_name`, z.`uom`, z.`id` FROM `prj_mrn` x, `prj_mrn_material_received` y, `prj_material` z WHERE x.`godwn_id` = $godown_id AND x.`unique_id` = y.`unique_id` AND y.`mrn_matid` = z.`id` AND x.`status` = '1' UNION ALL SELECT DISTINCT z.`material_name`, z.`uom`, z.`id` FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y, `prj_material` z WHERE x.`godown_id` = $godown_id AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id` AND x.`status` = '1' UNION ALL SELECT DISTINCT z.`material_name`, z.`uom`, z.`id` FROM `prj_mtrl_inv_dtls` x, `prj_material_inventory` y, `prj_material` z WHERE x.`inventory_name` = $godown_id AND x.`unique_id` = y.`unique_id` AND y.`material_name` = z.`id` AND y.`status` = '1') as ly GROUP BY ly.`material_name` ORDER BY ly.`material_name` ASC ");
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
        
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            <td>
              <?php 
                $dspq = mysqli_query($con,"SELECT x.`smdq`,y.`rcvdq` FROM (SELECT SUM(y.`mrn_qty_recv`) as smdq FROM `prj_mrn` x, `prj_mrn_material_received` y WHERE x.`godwn_id` = '$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`mrn_matid` = '$fetch->id') as x, (SELECT SUM(y.`received_qty`) as rcvdq FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`godown_id` = '$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id') as y ");
                //echo "SELECT x.`smdq`,y.`rcvdq` FROM (SELECT SUM(`mrn_qty_recv`) as smdq FROM `prj_mrn_material_received` WHERE mrn_matid = '$fetch->id') as x, (SELECT SUM(`received_qty`) as rcvdq FROM `prj_mtrl_mrn_dtl` WHERE mat_id = '$fetch->id') as y";
                $ftsq = mysqli_fetch_object($dspq);

                $dsp1 = mysqli_query($con,"SELECT SUM(y.`quantity`) as qnt FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$fetch->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = $godown_id ");
                //echo "SELECT SUM(y.`quantity`) as qnt FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$fetch->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = $godown_id";
                $fts1 = mysqli_fetch_object($dsp1);

                $dsp12 = mysqli_query($con,"SELECT SUM(y.`rtrn_qty`) as qntr FROM `prj_mtrl_rtrn_splr` x, `prj_suplr_rtrn_dtls` y WHERE y.`material_name` = '$fetch->id' AND x.`unique_id` = y.`unique_id` AND x.`gdwn_id` = $godown_id ");
                //echo "SELECT SUM(y.`quantity`) as qnt FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$fetch->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = $godown_id";
                $fts12 = mysqli_fetch_object($dsp12);

                $str_rcv = mysqli_query($con,"SELECT x.*, SUM(y.`reqd_qty`) as smreq FROM `prj_str_dsptch` x, `prj_str_mtrl` y WHERE x.`frm_str` = '$godown_id' AND x.`aprv_status` = '1' AND x.`unique_id` = y.`unique_id` AND y.`mtrl_name` = '$fetch->id' ");
                $ftstr = mysqli_fetch_object($str_rcv);
                $unqy = $ftstr->smreq;  
                //echo $unqy;
                //echo "<br>";

                $str_rcv1 = mysqli_query($con,"SELECT x.*, SUM(y.`reqd_qty`) as smreq FROM `prj_str_slct` x, `prj_str_slct_mtrl` y WHERE x.`to_store` = '$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                $ftstr1 = mysqli_fetch_object($str_rcv1);
                $unqy1 = $ftstr1->smreq;  
                //echo $unqy1;
                //echo "<br>";

                if($unqy != ''){
                  $ttlrcv = ($ftsq->smdq+$ftsq->rcvdq+$fts1->qnt)-$fts12->qntr-$unqy; //echo $ttlrcv;
                }else{
                  $ttlrcv = ($ftsq->smdq+$ftsq->rcvdq+$fts1->qnt)-$fts12->qntr; //echo $ttlrcv;
                }

                if($unqy1 != ''){
                  $ttlrcv = ($ftsq->smdq+$ftsq->rcvdq+$fts1->qnt)-$fts12->qntr+$unqy1; //echo $ttlrcv;
                }else{
                  $ttlrcv = ($ftsq->smdq+$ftsq->rcvdq+$fts1->qnt)-$fts12->qntr; //echo $ttlrcv;
                }
                
                echo $ttlrcv;
                //$ttlrcv = ($ftsq->smdq+$ftsq->rcvdq+$fts1->qnt)-$fts12->qntr; echo $ttlrcv;
              ?>
                
              </td>
            <td></td>

            <td>
              <?php
                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`godown` = '$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){
                 $isu = $isufth->isuq; 
                }
                else{ $isu = '0';}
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


                                                <!-- PROJECT SEARCH -->                                              

<?php if((isset($_POST['pct_id'])) && (isset($_POST['gdwn_id'])) && (!isset($_POST['spct_id'])) && (!isset($_POST['bms_id']))){ ?>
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
    $prj_id = $_POST['pct_id'];
    $ftqry = mysqli_query($con,"SELECT DISTINCT z.`material_name`, z.`uom`, z.`id`,y.`qty` FROM `prj_material_info` y, `prj_material` z, `prj_order` a WHERE a.`project_name` = '$prj_id' AND a.`id` = y.`project_id` AND y.`material_name` = z.`id` ORDER BY z.`material_name` ASC ");
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        
          <tr>
            <td><?php echo $i; ?></td>
            <td>
              <?php
                 echo $fetch->material_name; 
              ?>
            </td>
            <td><?php echo $fetch->uom; ?></td>
            <td>
              <?php 
                $dspq = mysqli_query($con,"SELECT x.`smdq`,y.`rcvdq` FROM (SELECT SUM(y.`mrn_qty_recv`) as smdq FROM `prj_mrn` x, `prj_mrn_material_received` y WHERE x.`godwn_id` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`mrn_matid` = '$fetch->id') as x, (SELECT SUM(y.`received_qty`) as rcvdq FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`godown_id` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id') as y ");
                //echo "SELECT x.`smdq`,y.`rcvdq` FROM (SELECT SUM(`mrn_qty_recv`) as smdq FROM `prj_mrn_material_received` WHERE mrn_matid = '$fetch->id') as x, (SELECT SUM(`received_qty`) as rcvdq FROM `prj_mtrl_mrn_dtl` WHERE mat_id = '$fetch->id') as y";
                $ftsq = mysqli_fetch_object($dspq);

                $dsp1 = mysqli_query($con,"SELECT SUM(y.`quantity`) as qnt FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$fetch->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = $gdwn_id ");
                //echo "SELECT SUM(y.`quantity`) as qnt FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$fetch->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = $godown_id";
                $fts1 = mysqli_fetch_object($dsp1);

                $ttlrcv = $ftsq->smdq+$ftsq->rcvdq+$fts1->qnt; echo $ttlrcv;
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`prj_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                else{$isu = '0';}

                $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`prjct_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                $isufth1 = mysqli_fetch_object($isuqry1);
                if(isset($isufth1->issue)){ $isu1 = $isufth1->issue; }
                else{$isu1 = '0';} 

                $ttlisu = $isu+$isu1;
                echo $ttlisu;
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
                $allft = $ttlrcv - $ttlisu; echo $allft;
              ?>
            </td>
            <td>
              <?php
                $unt_qt = $fetch->qty;
                echo round($allft/$unt_qt,2); 
              ?>
            </td>
          </tr>   
          <?php $i++; } ?>
        </tbody>

      </table>

<?php } ?>


                                                    

                                            <!-- BMS SEARCH -->                                              

<?php if((isset($_POST['pct_id'])) && (isset($_POST['gdwn_id'])) && (isset($_POST['bms_id']))){ ?>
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
    $prj_id = $_POST['pct_id'];
    //$spj_id = $_POST['spct_id'];
    $bmsi = $_POST['bms_id'];

    $ftqry = mysqli_query($con,"SELECT DISTINCT z.`material_name`, z.`uom`, z.`id`,y.`qty` FROM `prj_material_info` y, `prj_material` z, `prj_order` a, `prj_order_details` b WHERE a.`project_name` = '$prj_id' AND a.`id` = y.`project_id` AND y.`material_name` = z.`id` AND y.`sub_work` = '$bmsi' ORDER BY z.`material_name` ASC ");
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        
          <tr>
            <td><?php echo $i; ?></td>
            <td>
              <?php
                 echo $fetch->material_name; ?>
            </td>
            <td><?php echo $fetch->uom; ?></td>
            <td>
              <?php 
                $dspq = mysqli_query($con,"SELECT x.`smdq`,y.`rcvdq` FROM (SELECT SUM(y.`mrn_qty_recv`) as smdq FROM `prj_mrn` x, `prj_mrn_material_received` y WHERE x.`godwn_id` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`mrn_matid` = '$fetch->id') as x, (SELECT SUM(y.`received_qty`) as rcvdq FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`godown_id` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id') as y ");
                //echo "SELECT x.`smdq`,y.`rcvdq` FROM (SELECT SUM(`mrn_qty_recv`) as smdq FROM `prj_mrn_material_received` WHERE mrn_matid = '$fetch->id') as x, (SELECT SUM(`received_qty`) as rcvdq FROM `prj_mtrl_mrn_dtl` WHERE mat_id = '$fetch->id') as y";
                $ftsq = mysqli_fetch_object($dspq);

                $dsp1 = mysqli_query($con,"SELECT SUM(y.`quantity`) as qnt FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$fetch->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = $gdwn_id ");
                //echo "SELECT SUM(y.`quantity`) as qnt FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$fetch->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = $godown_id";
                $fts1 = mysqli_fetch_object($dsp1);

                $ttlrcv = $ftsq->smdq+$ftsq->rcvdq+$fts1->qnt; echo $ttlrcv;
              ?>
            </td>
            <td></td>

            <td>
              <?php
                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`prj_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                else{$isu = '0';}

                $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`prjct_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                $isufth1 = mysqli_fetch_object($isuqry1);
                if(isset($isufth1->issue)){ $isu1 = $isufth1->issue; }
                else{$isu1 = '0';} 

                $ttlisu = $isu+$isu1;
                echo $ttlisu;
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
                $allft = $ttlrcv - $ttlisu; echo $allft;
              ?>
            </td>
            <td>
              <?php
                $unt_qt = $fetch->qty;
                echo round($allft/$unt_qt,2); 
              ?>
            </td>
          </tr>   
          <?php $i++; } ?>
        </tbody>

      </table>

<?php } ?>