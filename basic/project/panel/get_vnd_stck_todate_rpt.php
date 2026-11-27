<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<script>
    $(document).ready(function () {
      //Pagination numbers
      $('#dlrtbl').DataTable({
                dom: 'lBfrtip',
                scrollY: 300,
                scrollX: true,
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
<!-- VENDOR DATE SEARCH -->

<?php
$orgntn = $_POST['orgntn'];
 if((isset($_POST['vnd_id'])) && (isset($_POST['from_dt'])) && (isset($_POST['to_dt'])) && ($_POST['pct_id'] == '') && ($_POST['spct_id'] == '') && ($_POST['bms_id'] == '') && isset($_POST['type']) && $_POST['type']=="6"){ ?>
    <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height: 40px;">
                  <div class="row">
                    <div class="col-lg-12">
                    <?php 
                        $vndr_id = $_POST['vnd_id'];
                        $from_dt = $_POST['from_dt'];
                    ?>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_vnd_stck_todate.php?vndr_id=<?php echo $vndr_id ?>&orgntn=<?php echo $orgntn ?>&frm_dt=<?php echo $from_dt;?>&to_dt=<?php echo $_POST['to_dt'];?>&type=1"> 
                        <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    </span>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_vnd_stck_todate_xlxs.php?vndr_id=<?php echo $vndr_id ?>&orgntn=<?php echo $orgntn ?>&frm_dt=<?php echo $from_dt;?>&to_dt=<?php echo $_POST['to_dt'];?>&type=1">
                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    
                    </span> 
                    </div>
                  
                </div>
              </div>
      <!-- /.panel-heading -->
<?php
$vndr_id = $_POST['vnd_id'];
    $to_dt = $_POST['to_dt'];
    $from_dt = $_POST['from_dt'];
    //1st
    $sql1 = "SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` GROUP BY y.`material_name` ";
    $ftqry=mysqli_query($con,$sql1);
$ftqry_count=mysqli_num_rows($ftqry);
if($ftqry_count>10){
?>                      
<input type="hidden" name="no_of_row" id="no_of_row" value="<?php echo $ftqry_count;?>">
<?php }else{?>
<input type="hidden" name="no_of_row" id="no_of_row" value="1">
<?php }?>
          <div class="panel-body">
            <table id="dlrtbl" class="table table-bordered w-100">
              <thead>
                <tr>
                  <th rowspan="2">SL. NO.</th>
                  <th rowspan="2">MATERIALS</th>
                  <th rowspan="2">UOM</th>
                  <th colspan="2" style="text-align: center;">
                    OPENING BALANCE
                  </th>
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
                  <th>Qty</th>
                  <th>Unit</th>
                </tr>
              </thead>
              <tbody>

  <?php
    

    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            <td>
              <?php 
              $query_chk="SELECT * FROM `prj_vendor_stock_dtwise` WHERE `vendor_id`='$vndr_id' AND `material_id`='$fetch->id'  and `org_id`='$orgntn' and status='1' and date<'$from_dt' LIMIT 1";
                $result_chk=mysqli_query($con , $query_chk);
                $row_chk=mysqli_fetch_object($result_chk);
                if(mysqli_num_rows($result_chk) > 0) 
                {
                $opbal=$row_chk->opening_stock;
                }
                else{
                  $opbal=0;
                }
                echo $opbal;
                ?>
              <?php
                /* $rcvqry = mysqli_query($con,"SELECT SUM(y.`rcv_qty`) as rcvq FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth = mysqli_fetch_object($rcvqry);
                 if(isset($rcvfth->rcvq)){ $rcv1 = $rcvfth->rcvq; }
                 else{$rcv1 = '0';}

                 $rcvqry1 = mysqli_query($con,"SELECT SUM(y.`received_qty`) as recv FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth1 = mysqli_fetch_object($rcvqry1);
                 if(isset($rcvfth1->recv)) {$rcv2 = $rcvfth1->recv; }
                 else{$rcv2 = '0';}

                 $ttlrcv = $rcv1 + $rcv2;
                 echo $ttlrcv;*/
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
                echo $opbal- ($ttlisu+$used1+$thft1+$dmg1);
              ?>
            </td>
            <td>
              
            </td>

            
          </tr>  
          <?php $i++; } ?>  
        </tbody>

                     
                  
      </table>

<?php } ?>

<?php if((isset($_POST['vnd_id'])) && (isset($_POST['from_dt'])) && (isset($_POST['to_dt'])) && ($_POST['pct_id'] != '') && ($_POST['spct_id'] == '') && ($_POST['bms_id'] == '') && isset($_POST['type']) && $_POST['type']=="6"){ ?>

<!-- PROJECT DATE SEARCH -->
  <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height: 40px;">
                  <div class="row">
                    <div class="col-lg-12">
                    <?php 
                        $vndr_id = $_POST['vnd_id'];
                        $orgntn = $_POST['orgntn'];
                        $from_dt = $_POST['from_dt'];
                    ?>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_vnd_stck_todate.php?vndr_id=<?php echo $vndr_id ?>&orgntn=<?php echo $orgntn ?>&pct_id=<?php echo $_POST['pct_id'];?>&frm_dt=<?php echo $from_dt;?>&to_dt=<?php echo $_POST['to_dt'];?>&type=2"> 
                        <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    </span>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_vnd_stck_todate_xlxs.php?vndr_id=<?php echo $vndr_id ?>&orgntn=<?php echo $orgntn ?>&pct_id=<?php echo $_POST['pct_id'];?>&frm_dt=<?php echo $from_dt;?>&to_dt=<?php echo $_POST['to_dt'];?>&type=2">
                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    
                    </span> 
                    </div>
                  
                </div>
              </div>
      <!-- /.panel-heading -->
<?php
$vndr_id = $_POST['vnd_id'];
    $prj_id = $_POST['pct_id'];
    $to_dt = $_POST['to_dt'];
    $from_dt = $_POST['from_dt'];
    //2nd

    $sql1 = "SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` GROUP BY y.`material_name` ";
    $ftqry=mysqli_query($con,$sql1);
$ftqry_count=mysqli_num_rows($ftqry);
if($ftqry_count>10){
?>                      
<input type="hidden" name="no_of_row" id="no_of_row" value="<?php echo $ftqry_count;?>">
<?php }else{?>
<input type="hidden" name="no_of_row" id="no_of_row" value="1">
<?php }?>
          <div class="panel-body">
            <table id="dlrtbl" class="table table-bordered">
              <thead>
                <tr>
                  <th rowspan="2">SL. NO.</th>
                  <th rowspan="2">MATERIALS</th>
                  <th rowspan="2">UOM</th>
                  <th colspan="2" style="text-align: center;">
                    OPENING BALANCE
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
    
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            <td>
              <?php 
              $query_chk="SELECT * FROM `prj_vendor_stock_dtwise` WHERE `vendor_id`='$vndr_id' AND `material_id`='$fetch->id' and `prj_id`='$prj_id'  and `org_id`='$orgntn' and status='1' and date<'$from_dt' LIMIT 1";
                $result_chk=mysqli_query($con , $query_chk);
                $row_chk=mysqli_fetch_object($result_chk);
                if(mysqli_num_rows($result_chk) > 0) 
                {
                $opbal=$row_chk->opening_stock;
                }
                else{
                  $opbal=0;
                }
                echo $opbal;
                ?>
              <?php
                /* $rcvqry = mysqli_query($con,"SELECT SUM(y.`rcv_qty`) as rcvq FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth = mysqli_fetch_object($rcvqry);
                 if(isset($rcvfth->rcvq)){ $rcv1 = $rcvfth->rcvq; }
                 else{$rcv1 = '0';}

                 $rcvqry1 = mysqli_query($con,"SELECT SUM(y.`received_qty`) as recv FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth1 = mysqli_fetch_object($rcvqry1);
                 if(isset($rcvfth1->recv)) {$rcv2 = $rcvfth1->recv; }
                 else{$rcv2 = '0';}

                 $ttlrcv = $rcv1 + $rcv2;
                 echo $ttlrcv;*/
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
                echo $opbal - ($ttlisu+$used1+$thft1+$dmg1);
              ?>
            </td>
            <td>
              
            </td>

            
          </tr>   
          <?php $i++; } ?>
        </tbody>

                      
                  
      </table>

<?php } ?>

<?php if((isset($_POST['vnd_id'])) && (isset($_POST['from_dt'])) && (isset($_POST['to_dt'])) && ($_POST['pct_id'] != '') && ($_POST['spct_id'] != '') && ($_POST['bms_id'] == '') && isset($_POST['type']) && $_POST['type']=="6"){ ?>
<!-- SUB-PROJECT SEARCH -->
  <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height: 40px;">
                  <div class="row">
                    <div class="col-lg-12">
                    <?php 
                        $vndr_id = $_POST['vnd_id'];
                        $from_dt = $_POST['from_dt'];
                    ?>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_vnd_stck_todate.php?vndr_id=<?php echo $vndr_id ?>&orgntn=<?php echo $orgntn ?>&pct_id=<?php echo $_POST['pct_id'];?>&spct_id=<?php echo $_POST['spct_id'];?>&frm_dt=<?php echo $from_dt;?>&to_dt=<?php echo $_POST['to_dt'];?>&type=3"> 
                        <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    </span>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_vnd_stck_todate_xlxs.php?vndr_id=<?php echo $vndr_id ?>&orgntn=<?php echo $orgntn ?>&pct_id=<?php echo $_POST['pct_id'];?>&spct_id=<?php echo $_POST['spct_id'];?>&frm_dt=<?php echo $from_dt;?>&to_dt=<?php echo $_POST['to_dt'];?>&type=3">
                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    
                    </span> 
                    </div>
                  
                </div>
              </div>
      <!-- /.panel-heading -->
<?php
$vndr_id = $_POST['vnd_id'];
    $prj_id = $_POST['pct_id'];
    $sprj_id = $_POST['spct_id'];
    $to_dt = $_POST['to_dt'];
    $from_dt = $_POST['from_dt'];
    //3rd

    $sql1 = "SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND x.`spj_id` = '$sprj_id' AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` GROUP BY y.`material_name` ";
    $ftqry=mysqli_query($con,$sql1);
$ftqry_count=mysqli_num_rows($ftqry);
if($ftqry_count>10){
?>                      
<input type="hidden" name="no_of_row" id="no_of_row" value="<?php echo $ftqry_count;?>">
<?php }else{?>
<input type="hidden" name="no_of_row" id="no_of_row" value="1">
<?php }?>
          <div class="panel-body">
            <table id="dlrtbl" class="table table-bordered">
              <thead>
                <tr>
                  <th rowspan="2">SL. NO.</th>
                  <th rowspan="2">MATERIALS</th>
                  <th rowspan="2">UOM</th>
                  <th colspan="2" style="text-align: center;">
                    OPENING BALANCE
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
    
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
       
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            <td>
              <?php 
              $query_chk="SELECT * FROM `prj_vendor_stock_dtwise` WHERE `vendor_id`='$vndr_id' AND `material_id`='$fetch->id' and `prj_id`='$prj_id' and `subprj_id`='$sprj_id'  and `org_id`='$orgntn' and status='1' and date<'$from_dt' LIMIT 1";
                $result_chk=mysqli_query($con , $query_chk);
                $row_chk=mysqli_fetch_object($result_chk);
                if(mysqli_num_rows($result_chk) > 0) 
                {
                $opbal=$row_chk->opening_stock;
                }
                else{
                  $opbal=0;
                }
                echo $opbal;
                ?>
              <?php

                 /*$rcvqry = mysqli_query($con,"SELECT SUM(y.`rcv_qty`) as rcvq FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth = mysqli_fetch_object($rcvqry);
                 if(isset($rcvfth->rcvq)){ $rcv1 = $rcvfth->rcvq; }
                 else{$rcv1 = '0';}

                 $rcvqry1 = mysqli_query($con,"SELECT SUM(y.`received_qty`) as recv FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth1 = mysqli_fetch_object($rcvqry1);
                 if(isset($rcvfth1->recv)) {$rcv2 = $rcvfth1->recv; }
                 else{$rcv2 = '0';}

                 $ttlrcv = $rcv1 + $rcv2;
                 echo $ttlrcv;*/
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
                echo $opbal - ($ttlisu+$used1+$thft1+$dmg1);
              ?>
            </td>
            <td>
              
            </td>

            
          </tr>   
          <?php $i++; } ?>
        </tbody>

                      
                  
      </table>

<?php } ?>

<?php if((isset($_POST['vnd_id'])) && (isset($_POST['from_dt'])) && (isset($_POST['to_dt'])) && ($_POST['pct_id'] != '') && ($_POST['spct_id'] != '') && ($_POST['bms_id'] != '') && isset($_POST['type']) && $_POST['type']=="6"){ ?>
<!-- BMS SEARCH -->
  <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height: 40px;">
                  <div class="row">
                    <div class="col-lg-12">
                    <?php 
                        $vndr_id = $_POST['vnd_id'];
                        $from_dt = $_POST['from_dt'];
                    ?>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_vnd_stck_todate.php?vndr_id=<?php echo $vndr_id ?>&orgntn=<?php echo $orgntn ?>&pct_id=<?php echo $_POST['pct_id'];?>&bms_id=<?php echo $_POST['bms_id'];?>&spct_id=<?php echo $_POST['spct_id'];?>&frm_dt=<?php echo $from_dt;?>&to_dt=<?php echo $_POST['to_dt'];?>&type=4"> 
                        <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    </span>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_vnd_stck_todate_xlxs.php?vndr_id=<?php echo $vndr_id ?>&orgntn=<?php echo $orgntn ?>&pct_id=<?php echo $_POST['pct_id'];?>&bms_id=<?php echo $_POST['bms_id'];?>&spct_id=<?php echo $_POST['spct_id'];?>&frm_dt=<?php echo $from_dt;?>&to_dt=<?php echo $_POST['to_dt'];?>&type=4">
                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    
                    </span> 
                    </div>
                  
                </div>
              </div>
      <!-- /.panel-heading -->
<?php
$vndr_id = $_POST['vnd_id'];
    $prj_id = $_POST['pct_id'];
    $sprj_id = $_POST['spct_id'];
    $to_dt = $_POST['to_dt'];
    $from_dt = $_POST['from_dt'];
    $bms_id = $_POST['bms_id'];
    //4th

    $sql1 = "SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND x.`spj_id` = '$sprj_id' AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` AND y.`sub_work` = '$bms_id' GROUP BY y.`material_name` ";
    $ftqry=mysqli_query($con,$sql1);
$ftqry_count=mysqli_num_rows($ftqry);
if($ftqry_count>10){
?>                      
<input type="hidden" name="no_of_row" id="no_of_row" value="<?php echo $ftqry_count;?>">
<?php }else{?>
<input type="hidden" name="no_of_row" id="no_of_row" value="1">
<?php }?>
          <div class="panel-body">
            <table id="dlrtbl" class="table table-bordered">
              <thead>
                <tr>
                  <th rowspan="2">SL. NO.</th>
                  <th rowspan="2">MATERIALS</th>
                  <th rowspan="2">UOM</th>
                  <th colspan="2" style="text-align: center;">
                   OPENING BALANCE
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
    
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            <td>
              <?php 
              $query_chk="SELECT * FROM `prj_vendor_stock_dtwise` WHERE `vendor_id`='$vndr_id' AND `material_id`='$fetch->id' and `prj_id`='$prj_id' and `subprj_id`='$sprj_id' and `bms_id`='$bms_id'  and `org_id`='$orgntn' and status='1' and date<'$from_dt' LIMIT 1";
                $result_chk=mysqli_query($con , $query_chk);
                $row_chk=mysqli_fetch_object($result_chk);
                if(mysqli_num_rows($result_chk) > 0) 
                {
                $opbal=$row_chk->opening_stock;
                }
                else{
                  $opbal=0;
                }
                echo $opbal;
                ?>
              <?php
                 /*$rcvqry = mysqli_query($con,"SELECT SUM(y.`rcv_qty`) as rcvq FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth = mysqli_fetch_object($rcvqry);
                 if(isset($rcvfth->rcvq)){ $rcv1 = $rcvfth->rcvq; }
                 else{$rcv1 = '0';}

                 $rcvqry1 = mysqli_query($con,"SELECT SUM(y.`received_qty`) as recv FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`vndr_id` = '$vndr_id' AND x.`prj_id` = '$prj_id' AND x.`sp_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                 $rcvfth1 = mysqli_fetch_object($rcvqry1);
                 if(isset($rcvfth1->recv)) {$rcv2 = $rcvfth1->recv; }
                 else{$rcv2 = '0';}

                 $ttlrcv = $rcv1 + $rcv2;
                 echo $ttlrcv;*/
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
                echo $opbal - ($ttlisu+$used1+$thft1+$dmg1);
              ?>
            </td>
            <td>
              
            </td>

            
          </tr>   
          <?php $i++; } ?>
        </tbody>

                      
                  
      </table>

<?php } ?>