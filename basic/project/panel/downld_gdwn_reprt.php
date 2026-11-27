<?php 
 error_reporting(0);
 require_once('../../auth.php');
 require_once('../../config.php');
 require_once("../../tender/mpdf/mpdf.php");

 ?>
<?php


 $mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 '',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Project Store Stock Data Report
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();       
?>

<html lang="en">

    <head>

</head>
<!-- <body onload="window.print();"> -->
<body>
<?php if((isset($_GET['godown_id'])) && (!isset($_GET['to_dt'])) && (!isset($_GET['pct_id']))){
  $filename="prj_godown_stock_report".date("Y-m-d");
?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
            $godown_id = $_GET['godown_id'];
            $from_dt = $_GET['from_dt'];
            $date1 = date("Y-m-d", strtotime($from_dt));
            $to_date = date('Y-m-d');
            $date2 = date("Y-m-d", strtotime($to_date));
            
          //echo"<pre>"; print_r($fetch9); exit;
          $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' AND id='$godown_id'");
          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
        //echo"<pre>"; print_r($fetchqwerty); exit;

        ?>
    <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['godown_id'])&&$_GET['from_dt']!="")
         {
        ?>
            <h5>Displaying Data Of Godown Name:(<?php echo $fetchqwerty->inventory_name;?>)</h5><h5> From Date:(<?php echo $date1;?>) To date:(<?php echo $date2;?>)</h5>
        <?php
         }
         else if(isset($_GET['godown_id'])&&$_GET['from_dt']=="")
         {
        ?>
            <h5>Displaying Data Of Godown Name:(<?php echo $fetchqwerty->inventory_name;?>)</h5>
        <?php
         }
        else{
          echo "No data to show";
        }
        ?></h4>
        <table style="border:1px solid; border-collapse: none; align:center;">
          <thead style="border:1px solid; border-collapse: none;">
            <tr>
              <th rowspan="2" style="text-align: center;border:1px solid; border-collapse: none;">SL. NO.</th>
              <th rowspan="2" style="text-align: center;border:1px solid; border-collapse: none;">MATERIALS</th>
              <th rowspan="2" style="text-align: center;border:1px solid; border-collapse: none;">UOM</th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
               OPENING BALANCE 
              </th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                RECEIVED AT STORE
              </th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                TOTAL ISSUED QTY
              </th>
              
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                THEFT
              </th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                DAMAGE
              </th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                BALANCE AT STORE
              </th>
            </tr>
            <tr>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
            </tr>
          </thead>

          <tbody>
              <?php
              //1st
              $sql1="SELECT ly.`material_name`,ly.`uom`,ly.`id` FROM (SELECT DISTINCT z.`material_name`, z.`uom`, z.`id` FROM `prj_mrn` x, `prj_mrn_material_received` y, `prj_material` z WHERE x.`godwn_id` = $godown_id AND x.`unique_id` = y.`unique_id` AND y.`mrn_matid` = z.`id` AND x.`status` = '1' UNION ALL SELECT DISTINCT z.`material_name`, z.`uom`, z.`id` FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y, `prj_material` z WHERE x.`godown_id` = $godown_id AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id` AND x.`status` = '1' UNION ALL SELECT DISTINCT z.`material_name`, z.`uom`, z.`id` FROM `prj_mtrl_inv_dtls` x, `prj_material_inventory` y, `prj_material` z WHERE x.`inventory_name` = $godown_id AND x.`unique_id` = y.`unique_id` AND y.`material_name` = z.`id` AND y.`status` = '1') as ly GROUP BY ly.`material_name` ORDER BY ly.`material_name` ASC ";
              $ftqry=mysqli_query($con,$sql1);

               //echo"<pre>"; print_r($result); exit;
              //  while($row = mysqli_fetch_array($result))
              // {
              //    print_r($row);exit;
              // } 
              $total_results = mysqli_num_rows($result); 
              $st=1;
              while ($fetch= mysqli_fetch_object($ftqry))
                  {
                  ?>
            <tr style="border:1px solid; border-collapse: none;"> 
              <td style="border:1px solid; border-collapse: none;text-align: center;"><?php echo $st; ?></td>
              <td style="border:1px solid; border-collapse: none;text-align: center;"><?php echo $fetch->material_name; ?></td>
              <td style="border:1px solid; border-collapse: none;text-align: center;"><?php echo $fetch->uom; ?></td>

              <td style="border:1px solid; border-collapse: none;text-align: center;">
              <?php
              $isuqry = mysqli_query($con,"SELECT * FROM `prj_godown_stock_dtwise` x WHERE x.`godown_id` = '$godown_id' AND x.`org_id` = '$org_id' AND x.`material_id` = '$fetch->id' AND x.`date` < '$from_dt' ORDER BY id DESC LIMIT 1 ");
              if(mysqli_num_rows($isuqry)>0)
              {
              $isufth = mysqli_fetch_object($isuqry);
              if(isset($isufth->closing_stock)){ $closing_stock = $isufth->closing_stock; }
              else{$closing_stock = '0';}
              }
              else{
              $closing_stock = '0';

              }
              echo $closing_stock;
              ?>
              </td>
              <td style="border:1px solid; border-collapse: none;text-align: center;"></td>
              <td style="border:1px solid; border-collapse: none;text-align: center;">
              <?php 
              $dspq = mysqli_query($con,"SELECT x.`smdq`,y.`rcvdq` FROM (SELECT SUM(y.`mrn_qty_recv`) as smdq FROM `prj_mrn` x, `prj_mrn_material_received` y WHERE x.`godwn_id` = '$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`mrn_matid` = '$fetch->id' and x.`mrn_status`='3') as x, (SELECT SUM(y.`received_qty`) as rcvdq FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`godown_id` = '$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id') as y ");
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
              <td style="text-align: center;border:1px solid; border-collapse: none;"></td>

              <td style="border:1px solid; border-collapse: none;text-align: center;">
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
              <td style="border:1px solid; border-collapse: none;text-align: center;"></td>

              <td style="border:1px solid; border-collapse: none;text-align: center;">

              </td>
              <td style="border:1px solid; border-collapse: none;text-align: center;"></td>

              <td style="border:1px solid; border-collapse: none;text-align: center;">

              </td>
              <td style="border:1px solid; border-collapse: none;text-align: center;"></td>

              <td style="border:1px solid; border-collapse: none;text-align: center;">
              <?php
              echo $ttlrcv - $isu;
              ?>
              </td>
              <td style="border:1px solid; border-collapse: none;text-align: center;">

              </td>
            </tr>
            <?php 
              $st++;
            }
            // Error Message For Record Not Found.
            ?>
          </tbody>
        </table>
     </div>
 </div>
<?php }?>
<?php if((isset($_GET['pct_id'])) && (isset($_GET['godown_id'])) && (!isset($_GET['spct_id'])) && (!isset($_GET['bms_id'])) && (!isset($_GET['to_dt'])) && $_GET['pct_id']!="" && $_GET['godown_id']!=""){
  $filename="prj_godown_stock_report1".date("Y-m-d");
?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
            $godown_id = $_GET['godown_id'];
            $pct_id = $_GET['pct_id'];
            //$spct_id = $_GET['spct_id'];
            //$bms_id = $_GET['bms_id'];
            $from_dt = $_GET['from_dt'];
            $date1 = date("Y-m-d", strtotime($from_dt));
            $to_date = date('Y-m-d');
            $date2 = date("Y-m-d", strtotime($to_date));
            if($godown_id!=""){
            //echo"<pre>"; print_r($fetch9); exit;
            $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' AND id='$godown_id'");
            $fetchqwerty=mysqli_fetch_object($sqlqwerty);
            }
            if($pct_id!=""){
            //echo"<pre>"; print_r($fetch9); exit;
            $sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE status = '1' AND id='$pct_id'");
            $fetchqwerty1=mysqli_fetch_object($sqlqwerty1);
            }
            
            
        ?>
    <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['godown_id'])&&$_GET['from_dt']!=""&&$_GET['pct_id']!="")
         {
        ?>
            <h5>Displaying Data Of Godown Name:(<?php echo $fetchqwerty->inventory_name;?>)</h5><h5>Project Name:(<?php echo $fetchqwerty1->pname;?>)</h5><h5> From Date:(<?php echo $date1;?>) To date:(<?php echo $date2;?>)</h5>
        <?php
         }
         else if(isset($_GET['godown_id'])&&$_GET['pct_id']!=""&&$_GET['from_dt']=="")
         {
        ?>
            <h5>Displaying Data Of Godown Name:(<?php echo $fetchqwerty->inventory_name;?>)</h5>
            <h5>Project Name:(<?php echo $fetchqwerty1->pname;?>)</h5>
        <?php
         }
        else{
          echo "No data to show";
        }
        ?></h4>
        <table style="border:1px solid; border-collapse: none; align:center;">
          <thead style="border:1px solid; border-collapse: none;">
            <tr>
              <th rowspan="2" style="border:1px solid; border-collapse: none;">SL. NO.</th>
              <th rowspan="2" style="border:1px solid; border-collapse: none;">MATERIALS</th>
              <th rowspan="2" style="border:1px solid; border-collapse: none;">UOM</th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
               OPENING BALANCE 
              </th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                RECEIVED AT STORE
              </th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                TOTAL ISSUED QTY
              </th>
              
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                THEFT
              </th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                DAMAGE
              </th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                BALANCE AT STORE
              </th>
            </tr>
            <tr>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
            </tr>
          </thead>

          <tbody>
              <?php
              $sql1="SELECT DISTINCT z.`material_name`, z.`uom`, z.`id`,y.`qty` FROM `prj_material_info` y, `prj_material` z, `prj_order` a WHERE a.`project_name` = '$pct_id' AND a.`id` = y.`project_id` AND y.`material_name` = z.`id` ORDER BY z.`material_name` ASC ";
              $ftqry=mysqli_query($con,$sql1);

               //echo"<pre>"; print_r($result); exit;
              //  while($row = mysqli_fetch_array($result))
              // {
              //    print_r($row);exit;
              // } 
              $total_results = mysqli_num_rows($result); 
              $st=1;
              while ($fetch= mysqli_fetch_object($ftqry))
                  {
                  ?>
            <tr style="border:1px solid; border-collapse: none;"> 
              <td style="border:1px solid; border-collapse: none;"><?php echo $st; ?></td>
              <td style="border:1px solid; border-collapse: none;">
              <?php
              echo $fetch->material_name; 
              ?>
              </td>
              <td style="border:1px solid; border-collapse: none;"><?php echo $fetch->uom; ?></td>
              <td style="border:1px solid; border-collapse: none;">
              <?php
              $isuqry = mysqli_query($con,"SELECT * FROM `prj_godown_stock_dtwise` x WHERE x.`godown_id` = '$gdwn_id' AND x.`org_id` = '$org_id' AND x.`material_id` = '$fetch->id' AND x.`date` < '$from_dt' ORDER BY id DESC LIMIT 1 ");
              if(mysqli_num_rows($isuqry)>0)
              {
              $isufth = mysqli_fetch_object($isuqry);
              if(isset($isufth->closing_stock)){ $closing_stock = $isufth->closing_stock; }
              else{$closing_stock = '0';}
              }
              else{
              $closing_stock = '0';

              }
              echo $closing_stock;
              ?>
              </td>
              <td style="border:1px solid; border-collapse: none;"></td>
              <td style="border:1px solid; border-collapse: none;">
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
              <td style="border:1px solid; border-collapse: none;"></td>

              <td style="border:1px solid; border-collapse: none;">
              <?php
              $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`prj_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' and x.godown='$gdwn_id' ");
              $isufth = mysqli_fetch_object($isuqry);
              if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
              else{$isu = '0';}

              /*$isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`prjct_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");*/
              $isuqry1 = mysqli_query($con,"SELECT SUM(y.`rtrn_qty`) as issue FROM `prj_mtrl_rtrn_splr` x, `prj_suplr_rtrn_dtls` y WHERE  x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' and x.gdwn_id='$gdwn_id' ");

              $isufth1 = mysqli_fetch_object($isuqry1); 
              if(isset($isufth1->issue)){ $isu1 = $isufth1->issue; }
              else{$isu1 = '0';} 

              $ttlisu = $isu+$isu1;
              echo $ttlisu;
              ?>
              </td>
              <td style="border:1px solid; border-collapse: none;"></td>



              <td style="border:1px solid; border-collapse: none;">

              </td>
              <td style="border:1px solid; border-collapse: none;"></td>

              <td style="border:1px solid; border-collapse: none;">

              </td>
              <td style="border:1px solid; border-collapse: none;"></td>

              <td style="border:1px solid; border-collapse: none;">
              <?php
              $allft = $ttlrcv - $ttlisu; echo $allft;
              ?>
              </td>
              <td style="border:1px solid; border-collapse: none;">
              <?php
              $unt_qt = $fetch->qty;
              echo round($allft/$unt_qt,2); 
              ?>
              </td>
            </tr>
            <?php 
              $st++;
            }
            // Error Message For Record Not Found.
            ?>
          </tbody>
        </table>
     </div>
 </div>
<?php }?>
<?php if((isset($_GET['pct_id'])) && (isset($_GET['godown_id'])) && (isset($_GET['bms_id'])) && (!isset($_GET['to_dt'])) && $_GET['pct_id']!="" && $_GET['godown_id']!="" && $_GET['bms_id']!=""){
  $filename="prj_godown_stock_report2".date("Y-m-d");
?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
            $godown_id = $_GET['godown_id'];
            $pct_id = $_GET['pct_id'];
            $bms_id = $_GET['bms_id'];
            $from_dt = $_GET['from_dt'];
            $date1 = date("Y-m-d", strtotime($from_dt));
            $to_date = date('Y-m-d');
            $date2 = date("Y-m-d", strtotime($to_date));
            if($godown_id!=""){
            //echo"<pre>"; print_r($fetch9); exit;
            $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' AND id='$godown_id'");
            $fetchqwerty=mysqli_fetch_object($sqlqwerty);
            }
            if($pct_id!=""){
            //echo"<pre>"; print_r($fetch9); exit;
            $sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE status = '1' AND id='$pct_id'");
            $fetchqwerty1=mysqli_fetch_object($sqlqwerty1);
            }
            if($bms_id!=""){
            //echo"<pre>"; print_r($fetch9); exit;
            $sqlqwerty3 = mysqli_query($con,"SELECT * FROM prj_sub_bms WHERE status = '1' AND id='$bms_id'");
            $fetchqwerty3=mysqli_fetch_object($sqlqwerty3);
            }
        ?>
    <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['godown_id'])&&$_GET['frm_dt']!=""&&$_GET['pct_id']!=""&&$_GET['bms_id']!="")
         {
        ?>
            <h5>Displaying Data Of Godown Name:(<?php echo $fetchqwerty->inventory_name;?>)</h5><h5>Project Name:(<?php echo $fetchqwerty1->pname;?>)</h5><h5>BMS Name:(<?php echo $fetchqwerty3->sub_bms;?>)</h5><h5> From Date:(<?php echo $date1;?>) To date:(<?php echo $date2;?>)</h5>
        <?php
         }
         else if(isset($_GET['godown_id'])&&$_GET['pct_id']!=""&&$_GET['from_dt']==""&&$_GET['bms_id']!="")
         {
        ?>
            <h5>Displaying Data Of Godown Name:(<?php echo $fetchqwerty->inventory_name;?>)</h5>
            <h5>Project Name:(<?php echo $fetchqwerty1->pname;?>)</h5>
            <h5>BMS Name:(<?php echo $fetchqwerty3->sub_bms;?>)</h5>
        <?php
         }
        else{
          echo "No data to show";
        }
        ?></h4>
        <table style="border:1px solid; border-collapse: none; align:center;">
          <thead style="border:1px solid; border-collapse: none;">
            <tr>
              <th rowspan="2" style="text-align: center;border:1px solid; border-collapse: none;">SL. NO.</th>
              <th rowspan="2" style="text-align: center;border:1px solid; border-collapse: none;">MATERIALS</th>
              <th rowspan="2" style="text-align: center;border:1px solid; border-collapse: none;">UOM</th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
               OPENING BALANCE 
              </th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                RECEIVED AT STORE
              </th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                TOTAL ISSUED QTY
              </th>
              
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                THEFT
              </th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                DAMAGE
              </th>
              <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                BALANCE AT STORE
              </th>
            </tr>
            <tr>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Qty</th>
              <th style="text-align: center;border:1px solid; border-collapse: none;">Unit</th>
            </tr>
          </thead>

          <tbody>
              <?php
              $sql1="SELECT DISTINCT z.`material_name`, z.`uom`, z.`id`,y.`qty` FROM `prj_material_info` y, `prj_material` z, `prj_order` a, `prj_order_details` b WHERE a.`project_name` = '$pct_id' AND a.`id` = y.`project_id` AND y.`material_name` = z.`id` AND y.`sub_work` = '$bms_id' ORDER BY z.`material_name` ASC ";
              $ftqry=mysqli_query($con,$sql1);

               //echo"<pre>"; print_r($result); exit;
              //  while($row = mysqli_fetch_array($result))
              // {
              //    print_r($row);exit;
              // } 
              $total_results = mysqli_num_rows($result); 
              $st=1;
              while ($fetch= mysqli_fetch_object($ftqry))
                  {
                  ?>
            <tr style="border:1px solid; border-collapse: none;"> 
              <td style="text-align: center;border:1px solid; border-collapse: none;"><?php echo $st; ?></td>
              <td style="text-align: center;border:1px solid; border-collapse: none;">
              <?php
              echo $fetch->material_name; ?>
              </td>
              <td style="text-align: center;border:1px solid; border-collapse: none;"><?php echo $fetch->uom; ?></td>
              <td style="text-align: center;border:1px solid; border-collapse: none;">
              <?php
              $isuqry = mysqli_query($con,"SELECT * FROM `prj_godown_stock_dtwise` x WHERE x.`godown_id` = '$gdwn_id' AND x.`org_id` = '$org_id' AND x.`material_id` = '$fetch->id' AND x.`date` < '$from_dt' ORDER BY id DESC LIMIT 1 ");
              if(mysqli_num_rows($isuqry)>0)
              {
              $isufth = mysqli_fetch_object($isuqry);
              if(isset($isufth->closing_stock)){ $closing_stock = $isufth->closing_stock; }
              else{$closing_stock = '0';}
              }
              else{
              $closing_stock = '0';

              }
              echo $closing_stock;
              ?>
              </td>
              <td style="text-align: center;border:1px solid; border-collapse: none;"></td>
              <td style="text-align: center;border:1px solid; border-collapse: none;">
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
              <td style="text-align: center;border:1px solid; border-collapse: none;"></td>

              <td style="text-align: center;border:1px solid; border-collapse: none;">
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
              <td style="text-align: center;border:1px solid; border-collapse: none;"></td>



              <td style="text-align: center;border:1px solid; border-collapse: none;">

              </td>
              <td style="text-align: center;border:1px solid; border-collapse: none;"></td>

              <td style="text-align: center;border:1px solid; border-collapse: none;">

              </td>
              <td style="text-align: center;border:1px solid; border-collapse: none;"></td>

              <td style="text-align: center;border:1px solid; border-collapse: none;">
              <?php
              $allft = $ttlrcv - $ttlisu; echo $allft;
              ?>
              </td>
              <td style="text-align: center;border:1px solid; border-collapse: none;">
              <?php
              $unt_qt = $fetch->qty;
              echo round($allft/$unt_qt,2); 
              ?>
              </td>
            </tr>
            <?php 
              $st++;
            }
            // Error Message For Record Not Found.
            ?>
          </tbody>
        </table>
     </div>
 </div>
<?php }?>
 </body>

</html>
<?php
$content = ob_get_contents();
ob_end_clean();

//call watermark content aand image
$mpdf->SetWatermarkText('Surya International');
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;
$mpdf->WriteHTML($content);


//save the file put which location you need folder/filname
$mpdf->Output("$filename".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
//$mpdf->Output();


?>