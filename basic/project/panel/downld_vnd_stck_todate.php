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
    Project Vendor Stock Data Report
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
    <?php if(isset($_GET['type']) && $_GET['type']=="1"){
      $filename="prj_vend_stock_report1".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
				            $vndr_id = $_GET['vndr_id'];
                    $orgntn = $_GET['orgntn'];
                    $frm_dt = $_GET['frm_dt'];
                    $to_dt = $_GET['to_dt'];
                    $date1 = date("Y-m-d", strtotime($frm_dt));
                    //$to_date = date('Y-m-d');
                    $date2 = date("Y-m-d", strtotime($to_dt));
            if($orgntn!=""){
				    $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$orgntn'");
				    $fetch9=mysqli_fetch_object($result9);
            }
				  //echo"<pre>"; print_r($fetch9); exit;
				  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
				  $fetchqwerty=mysqli_fetch_object($sqlqwerty);
				//echo"<pre>"; print_r($fetchqwerty); exit;

        ?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!=""&&$_GET['frm_dt']!=""&&$_GET['to_dt']!="")
         {
        ?>
            <h5>Displaying Data Of Organisation Name:(<?php echo $fetch9->organisation;?>)</h5><h5>Vender Name:(<?php echo $fetchqwerty->vendor_name;?>)</h5><h5> From Date:(<?php echo $date1;?>) To date:(<?php echo $date2;?>)</h5>
        <?php
         }
         if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']==""&&$_GET['frm_dt']!=""&&$_GET['to_dt']!="")
        {
          echo "Displaying Data Of Vendor Name:(<?php echo $fetchqwerty->vendor_name;?>) From Date ($date1) To Date ($date2)";
        }
        else if(isset($_GET['frm_dt']) && $_GET['vndr_id']=="" && $_GET['orgntn']==""&&$_GET['to_dt']!="") 
        {
          echo "Displaying Data From Date: ($date1) To Date ($date2)";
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
                    TOTAL ISSUED
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    TOTAL CONSUMED
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    THEFT
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    DAMAGE
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    BALANCE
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
                $sql1 = "SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` GROUP BY y.`material_name` ";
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
                        </td>
                        <td></td>
                        <td style="border:1px solid; border-collapse: none;text-align: center;">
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

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                          $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt'  ");
                          $usedfth = mysqli_fetch_object($usedqry);
                          if(isset($usedfth->usq)){ $used1 = $usedfth->usq; echo $used1; }
                          else{$used1 = '0'; echo $used1;} 
                        ?>
                        </td>
                        <td></td>

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                          $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt'  ");
                          $thftfth = mysqli_fetch_object($thftqry);
                          if(isset($thftfth->thq)){ $thft1 = $thftfth->thq; echo $thft1; }
                          else{$thft1 = '0'; echo $thft1;} 
                        ?>
                        </td>
                        <td></td>

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                          $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                          $dmgfth = mysqli_fetch_object($dmgqry);
                          if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq; echo $dmg1; }
                          else{$dmg1 = '0'; echo $dmg1;} 
                        ?>
                        </td>
                        <td></td>

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                          echo $opbal- ($ttlisu+$used1+$thft1+$dmg1);
                        ?>
                        </td>
                        <td>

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
<?php if(isset($_GET['type']) && $_GET['type']=="2"){
$filename="prj_vend_stock_report2".date("Y-m-d");
?>
<div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
                    $vndr_id = $_GET['vndr_id'];
                    $pct_id = $_GET['pct_id'];
                    $orgntn = $_GET['orgntn'];
                    $frm_dt = $_GET['frm_dt'];
                    $to_dt = $_GET['to_dt'];
                    $date1 = date("Y-m-d", strtotime($frm_dt));
                    //$to_date = date('Y-m-d');
                    $date2 = date("Y-m-d", strtotime($to_dt));
                    if($orgntn!=""){
                    $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$orgntn'");
                    $fetch9=mysqli_fetch_object($result9);
                    }
                  //echo"<pre>"; print_r($fetch9); exit;
                  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
                  $fetchqwerty=mysqli_fetch_object($sqlqwerty);

                  $sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$pct_id'");
                  $fetchqwerty1=mysqli_fetch_object($sqlqwerty1);
                //echo"<pre>"; print_r($fetchqwerty); exit;

        ?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!=""&&$_GET['frm_dt']!=""&&$_GET['pct_id']!="")
         {
        ?>
            <h5>Displaying Data Of Organisation Name:(<?php echo $fetch9->organisation;?>)</h5><h5>Vender Name:(<?php echo $fetchqwerty->vendor_name;?>)</h5><h5>Project Name:(<?php echo $fetchqwerty1->pname;?>)</h5><h5> From Date:(<?php echo $date1;?>) To date:(<?php echo $date2;?>)</h5>
        <?php
         }
         if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']==""&&$_GET['frm_dt']!=""&&$_GET['to_dt']!="" &&$_GET['pct_id']!="")
        {
          echo "Displaying Data Of Vendor Name:(<?php echo $fetchqwerty->vendor_name;?>) Project Name:(<?php echo $fetchqwerty1->pname;?>) From Date ($date1) To Date ($date2)";
        }
        else if(isset($_GET['frm_dt']) && $_GET['vndr_id']=="" && $_GET['orgntn']=="") 
        {
          echo "Displaying Data From Date: ($date1) To Date ($date2)";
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
                    TOTAL ISSUED
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    TOTAL CONSUMED
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    THEFT
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    DAMAGE
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    BALANCE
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
                $vndr_id = $_GET['vnd_id'];
                $orgntn = $_GET['orgntn'];
                $prj_id = $_GET['pct_id'];
                //2nd
                $sql1 = "SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` GROUP BY y.`material_name` ";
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
                        </td>
                        <td></td>
                        <td style="border:1px solid; border-collapse: none;text-align: center;">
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

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                          $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                          $usedfth = mysqli_fetch_object($usedqry);
                          if(isset($usedfth->usq)){ $used1 = $usedfth->usq; echo $used1; }
                          else{$used1 = '0'; echo $used1;} 
                        ?>
                        </td>
                        <td></td>

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                          $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                          $thftfth = mysqli_fetch_object($thftqry);
                          if(isset($thftfth->thq)){ $thft1 = $thftfth->thq; echo $thft1; }
                          else{$thft1 = '0'; echo $thft1;} 
                        ?>
                        </td>
                        <td></td>

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                          $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                          $dmgfth = mysqli_fetch_object($dmgqry);
                          if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq; echo $dmg1; }
                          else{$dmg1 = '0'; echo $dmg1;} 
                        ?>
                        </td>
                        <td></td>

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                          echo $opbal - ($ttlisu+$used1+$thft1+$dmg1);
                        ?>
                        </td>
                        <td>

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
<?php if(isset($_GET['type']) && $_GET['type']=="3"){
$filename="prj_vend_stock_report3".date("Y-m-d");
  ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
                    $vndr_id = $_GET['vndr_id'];
                    $orgntn = $_GET['orgntn'];
                    $pct_id = $_GET['pct_id'];
                    $spct_id = $_GET['spct_id'];
                    $frm_dt = $_GET['frm_dt'];
                    $to_dt = $_GET['to_dt'];
                    $date1 = date("Y-m-d", strtotime($frm_dt));
                    //$to_date = date('Y-m-d');
                    $date2 = date("Y-m-d", strtotime($to_dt));
            $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$orgntn'");
            $fetch9=mysqli_fetch_object($result9);
          //echo"<pre>"; print_r($fetch9); exit;
          $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
          $sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$pct_id'");
          $fetchqwerty1=mysqli_fetch_object($sqlqwerty1);
          //echo"<pre>"; print_r($fetchqwerty1); exit;

          $sqlqwerty2 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$spct_id'");
          $fetchqwerty2=mysqli_fetch_object($sqlqwerty2);

        ?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['frm_dt']!=""&&$_GET['pct_id']!=""&&$_GET['spct_id']!="" )
         {
        ?>
            <h5>Displaying Data Of Organisation Name:(<?php echo $fetch9->organisation;?>)</h5><h5>Vender Name:(<?php echo $fetchqwerty->vendor_name;?>)</h5><h5>Project Name:(<?php echo $fetchqwerty1->pname;?>)</h5><h5>Sub Project Name:(<?php echo $fetchqwerty2->spname;?>)</h5><h5> From Date:(<?php echo $date1;?>) To date:(<?php echo $date2;?>)</h5>
        <?php
         }
        else if(isset($_GET['frm_dt']) && $_GET['vndr_id']=="" && $_GET['orgntn']=="") 
        {
          echo "Displaying Data From Date: ($date1) To Date ($date2)";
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
                    TOTAL ISSUED
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    TOTAL CONSUMED
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    THEFT
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    DAMAGE
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    BALANCE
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
                $vndr_id = $_GET['vnd_id'];
                $orgntn = $_GET['orgntn'];
                $prj_id = $_GET['pct_id'];
                $sprj_id = $_GET['spct_id'];
                //3rd
                $sql1 = "SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND x.`spj_id` = '$sprj_id' AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` GROUP BY y.`material_name` ";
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
                            $query_chk="SELECT * FROM `prj_vendor_stock_dtwise` WHERE `vendor_id`='$vndr_id' AND `material_id`='$fetch->id'  and `org_id`='$orgntn' and status='1' and date<'$frm_dt' LIMIT 1 ";
                            $result_chk=mysqli_query($con , $query_chk);
                            if(mysqli_num_rows($result_chk) > 0) 
                            {
                            $row_chk=mysqli_fetch_object($result_chk);
                            $opbal=$row_chk->opening_stock;
                            }
                            else{
                            $opbal=0;
                            }
                            echo $opbal;
                        ?>
                        </td>
                        <td></td>
                        <td style="border:1px solid; border-collapse: none;text-align: center;">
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

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                        $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                        $usedfth = mysqli_fetch_object($usedqry);
                        if(isset($usedfth->usq)){ $used1 = $usedfth->usq; echo $used1; }
                        else{$used1 = '0'; echo $used1;} 
                        ?>
                        </td>
                        <td></td>

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                        $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                        $thftfth = mysqli_fetch_object($thftqry);
                        if(isset($thftfth->thq)){ $thft1 = $thftfth->thq; echo $thft1; }
                        else{$thft1 = '0'; echo $thft1;} 
                        ?>
                        </td>
                        <td></td>

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                        $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                        $dmgfth = mysqli_fetch_object($dmgqry);
                        if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq; echo $dmg1; }
                        else{$dmg1 = '0'; echo $dmg1;} 
                        ?>
                        </td>
                        <td></td>

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                        echo ($opbal+$ttlisu) - ($used1+$thft1+$dmg1);
                        ?>
                        </td>
                        <td>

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
<?php if(isset($_GET['type']) && $_GET['type']=="4"){
$filename="prj_vend_stock_report4".date("Y-m-d");
?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
                    $vndr_id = $_GET['vndr_id'];
                    $orgntn = $_GET['orgntn'];
                    $pct_id = $_GET['pct_id'];
                    $spct_id = $_GET['spct_id'];
                    $bms_id = $_GET['bms_id'];
                    $frm_dt = $_GET['frm_dt'];
                    $to_dt = $_GET['to_dt'];
                    $date1 = date("Y-m-d", strtotime($frm_dt));
                    //$to_date = date('Y-m-d');
                    $date2 = date("Y-m-d", strtotime($to_dt));
                    if($orgntn!=""){
            $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$orgntn'");
            $fetch9=mysqli_fetch_object($result9);
                    }
          //echo"<pre>"; print_r($fetch9); exit;
          $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
          $sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$pct_id'");
          $fetchqwerty1=mysqli_fetch_object($sqlqwerty1);
          //echo"<pre>"; print_r($fetchqwerty1); exit;

          $sqlqwerty2 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$spct_id'");
          $fetchqwerty2=mysqli_fetch_object($sqlqwerty2);

          $sqlqwerty3 = mysqli_query($con,"SELECT * FROM prj_sub_bms WHERE id='$bms_id'");
          $fetchqwerty3=mysqli_fetch_object($sqlqwerty3);

        ?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!=""&&$_GET['frm_dt']!=""&&$_GET['to_dt']!=""&&$_GET['pct_id']!=""&&$_GET['spct_id']!=""&&$_GET['bms_id']!="")
         {
        ?>
            <h5>Displaying Data Of Organisation Name:(<?php echo $fetch9->organisation;?>)</h5><h5>Vender Name:(<?php echo $fetchqwerty->vendor_name;?>)</h5><h5>Project Name:(<?php echo $fetchqwerty1->pname;?>)</h5><h5>Sub Project Name:(<?php echo $fetchqwerty2->spname;?>)</h5><h5>BMS Name:(<?php echo $fetchqwerty3->sub_bms;?>)</h5><h5> From Date:(<?php echo $date1;?>) To date:(<?php echo $date2;?>)</h5>
        <?php
         }
         
        else if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']==""&&$_GET['frm_dt']!=""&&$_GET['to_dt']!="" &&$_GET['pct_id']!=""&&$_GET['spct_id']!=""&&$_GET['bms_id']!="" )
        {
          echo "Displaying Data Of Vendor Name:(<?php echo $fetchqwerty->vendor_name;?>) Project Name:(<?php echo $fetchqwerty1->pname;?>) Sub Project Name:(<?php echo $fetchqwerty2->spname;?>) BMS Name:(<?php echo $fetchqwerty3->sub_bms;?>) From Date ($date1) To Date ($date2)";
        }
        else if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']==""&&$_GET['frm_dt']!=""&&$_GET['to_dt']!="" &&$_GET['pct_id']!=""&&$_GET['spct_id']==""&&$_GET['bms_id ']!="" )
        {
          echo "Displaying Data Of Vendor Name:(<?php echo $fetchqwerty->vendor_name;?>) Project Name:(<?php echo $fetchqwerty1->pname;?>) BMS Name:(<?php echo $fetchqwerty3->sub_bms;?>) From Date ($date1) To Date ($date2)";
        }
        else if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']==""&&$_GET['frm_dt']!=""&&$_GET['to_dt']!="" &&$_GET['pct_id']!=""&&$_GET['spct_id']==""&&$_GET['bms_id']=="" )
        {
          echo "Displaying Data Of Vendor Name:(<?php echo $fetchqwerty->vendor_name;?>) Project Name:(<?php echo $fetchqwerty1->pname;?>) From Date ($date1) To Date ($date2)";
        }
        else if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']==""&& $_GET['frm_dt']!=""&&$_GET['to_dt']!="" &&$_GET['pct_id']!=""&&$_GET['spct_id']!=""&&$_GET['bms_id']=="" )
        {
          echo "Displaying Data Of Vendor Name:(<?php echo $fetchqwerty->vendor_name;?>) Project Name:(<?php echo $fetchqwerty1->pname;?>) Sub Project Name:(<?php echo $fetchqwerty2->spname;?>) From Date ($date1) To Date ($date2)";
        }
        else if(isset($_GET['frm_dt']) &&$_GET['to_dt']!="" && $_GET['vndr_id']=="" && $_GET['orgntn']==""&&$_GET['pct_id']==""&&$_GET['spct_id']==""&&$_GET['bms_id']=="") 
        {
          echo "Displaying Data From Date: ($date1) To Date ($date2)";
        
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
                    TOTAL ISSUED
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    TOTAL CONSUMED
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    THEFT
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    DAMAGE
                  </th>
                  <th colspan="2" style="text-align: center;border:1px solid; border-collapse: none;">
                    BALANCE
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
                $vndr_id = $_GET['vnd_id'];
                $orgntn = $_GET['orgntn'];
                $prj_id = $_GET['pct_id'];
                $sprj_id = $_GET['spct_id'];
                $bms_id = $_GET['bms_id'];

                $sql1 = "SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND x.`spj_id` = '$sprj_id' AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` AND y.`sub_work` = '$bms_id' GROUP BY y.`material_name` ";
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
                        </td>
                        <td></td>
                        <td style="border:1px solid; border-collapse: none;text-align: center;">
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

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                            $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                            $usedfth = mysqli_fetch_object($usedqry);
                            if(isset($usedfth->usq)){ $used1 = $usedfth->usq; echo $used1; }
                            else{$used1 = '0'; echo $used1;} 
                          ?>
                        </td>
                        <td></td>

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                            $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                            $thftfth = mysqli_fetch_object($thftqry);
                            if(isset($thftfth->thq)){ $thft1 = $thftfth->thq; echo $thft1; }
                            else{$thft1 = '0'; echo $thft1;} 
                          ?>
                        </td>
                        <td></td>

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                            $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`project_name` = '$prj_id' AND x.`sub_prj_id` = '$sprj_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                            $dmgfth = mysqli_fetch_object($dmgqry);
                            if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq; echo $dmg1; }
                            else{$dmg1 = '0'; echo $dmg1;} 
                          ?>
                        </td>
                        <td></td>

                        <td style="border:1px solid; border-collapse: none;text-align: center;">
                        <?php
                            echo $opbal - ($ttlisu+$used1+$thft1+$dmg1);
                          ?>
                        </td>
                        <td>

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