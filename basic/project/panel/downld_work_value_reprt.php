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
    Work Value Report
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
    <?php if(isset($_GET['vndr_id']) && (!isset($_GET['to_dt']))){
      $filename="prj_work_value_report".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
                    $vndr_id = $_GET['vndr_id'];
            if($vndr_id!=""){
                  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
                  $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                //echo"<pre>"; print_r($fetchqwerty); exit;
        }
        ?>
            <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['vndr_id']))
         {
        ?>
            <h5>Displaying Data Of Vender Name:(<?php echo $fetchqwerty->vendor_name;?>)</h5>
        <?php
         }
        else{
          echo "No data to show";
        }
        ?></h4>
         <table style="border:1px solid; border-collapse: none; align:center;">
                <thead style="border:1px solid; border-collapse: none;">
              <tr>
                <th style="text-align: center;border:1px solid; border-collapse: none;">SL. NO.</th>
                <th style="text-align: center;border:1px solid; border-collapse: none;">JOB NO.</th>
                <th style="text-align: center;border:1px solid; border-collapse: none;">PROJECT</th>
                <th style="text-align: center;border:1px solid; border-collapse: none;">SUB PROJ</th>
                <th style="text-align: center;border:1px solid; border-collapse: none;">JOB VALUE</th>
                <th style="text-align: center;border:1px solid; border-collapse: none;">WORK VALUE</th>
                <th style="text-align: center;border:1px solid; border-collapse: none;">PENDING VALUE</th>
                <th style="text-align: center;border:1px solid; border-collapse: none;">WORK %</th>
              </tr>
            </thead>

            <tbody>
            <?php
            //1st
            $sql1="SELECT DISTINCT z.*, x.`pname`, x.`id` as prjid, y.`spname`, y.`pid`, y.`id` as spjid, a.`sub_proj_id`,a.`uniqcode`, a.`id`, a.`total` FROM `prj_vendor` b, `prj_project` x, `prj_subproject` y, `prj_joborder_req` z, `prj_joborder_req_dtls` a WHERE z.`vendor` = '$vndr_id' AND x.`id`=y.`pid` AND y.`id`=a.`sub_proj_id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` GROUP BY z.`job_req_no` ASC ";
            $ftqry = mysqli_query($con,$sql1);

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
            <tr> 
              <td style="text-align: center;border:1px solid; border-collapse: none;"><?php echo $i; ?></td>
              <td style="text-align: center;border:1px solid; border-collapse: none;"><?php echo $fetch->jon; ?></td>
              <td style="text-align: center;border:1px solid; border-collapse: none;"><?php echo $fetch->pname; ?></td>
              <td style="text-align: center;border:1px solid; border-collapse: none;"><?php echo $fetch->spname; ?></td>
              <td style="text-align: center;border:1px solid; border-collapse: none;"><?php 
              $sumqry = mysqli_query($con,"SELECT SUM(`total`) as total FROM `prj_joborder_req_dtls` WHERE `uniqcode` = '$fetch->uniqval' ");
              $sumfth = mysqli_fetch_object($sumqry);
              if(isset($sumfth->total)){
              $sum = $sumfth->total; 
              }else{
              $sum = '0';
              }
              echo $sum;
              ?></td>
              <td style="text-align: center;border:1px solid; border-collapse: none;">
              <?php 
              $workqry = mysqli_query($con,"SELECT SUM(`work_value`) as work FROM `prj_dpr_subwork` WHERE project_name = '$fetch->prjid' AND sub_prj_id = '$fetch->spjid' and jo_no='$fetch->jon'  AND `vendor_name` = '$fetch->vendor'");
              $workfth = mysqli_fetch_object($workqry);
              if(isset($workfth->work)){
              $value = $workfth->work;
              }else{
              $value = '0';
              }
              echo $value;
              ?>
              </td>
              <td style="text-align: center;border:1px solid; border-collapse: none;">
              <?php 
              $pend = ($sum - $value);
              echo $pend;
              ?>
              </td>
              <td style="text-align: center;border:1px solid; border-collapse: none;">
              <?php 
              $workper = (($sum - $pend)/$sum)*100;
              $fre = round($workper,2);
              echo $fre;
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
<?php if(isset($_GET['vndr_id']) && (isset($_GET['to_dt']))){
      $filename="prj_work_value_report1".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
            $vndr_id = $_GET['vndr_id'];
            $from_dt = $_GET['from_dt'];
            $to_dt = $_GET['to_dt'];
            $date1 = date("Y-m-d", strtotime($from_dt));
            $date2 = date("Y-m-d", strtotime($to_dt));
            if($vndr_id!=""){
          $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
        //echo"<pre>"; print_r($fetchqwerty); exit;
        }
        ?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['vndr_id'])&&isset($_GET['from_dt'])&&isset($_GET['to_dt'])&&$_GET['to_dt']!=""&&$_GET['from_dt']!="")
         {
        ?>
            <h5>Displaying Data Of Vender Name:(<?php echo $fetchqwerty->vendor_name;?>)</h5>
            <h5>From Date :(<?php echo $date1;?>) To Date:(<?php echo $date2;?>)</h5>
        <?php
         }
        else{
          echo "No data to show";
        }
        ?></h4>
         <table style="border:1px solid; border-collapse: none; align:center;">
            <thead style="border:1px solid; border-collapse: none;">
              <tr>
                <th style="text-align: center;border:1px solid; border-collapse: none;">SL. NO.</th>
                <th style="text-align: center;border:1px solid; border-collapse: none;">JOB NO.</th>
                <th style="text-align: center;border:1px solid; border-collapse: none;">PROJECT</th>
                <th style="text-align: center;border:1px solid; border-collapse: none;">SUB PROJ</th>
                <th style="text-align: center;border:1px solid; border-collapse: none;">JOB VALUE</th>
                <th style="text-align: center;border:1px solid; border-collapse: none;">WORK VALUE</th>
                <th style="text-align: center;border:1px solid; border-collapse: none;">PENDING VALUE</th>
                <th style="text-align: center;border:1px solid; border-collapse: none;">WORK %</th>
              </tr>
            </thead>

            <tbody>
            <?php
            //2nd
            $vndr_id = $_GET['vndr_id'];
            $to_dt = $_GET['to_dt'];
            
            $from_dt = $_GET['from_dt'];
            $sql1="SELECT z.*, x.`pname`, x.`id` as prjid, y.`spname`, y.`pid`, y.`id` as spjid, a.`sub_proj_id`,a.`uniqcode`, a.`id`, a.`total` FROM `prj_vendor` b, `prj_project` x, `prj_subproject` y, `prj_joborder_req` z, `prj_joborder_req_dtls` a WHERE z.`vendor` = '$vndr_id' AND x.`id`=y.`pid` AND y.`id`=a.`sub_proj_id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` AND DATE(z.`jondt`) BETWEEN '$from_dt' AND '$to_dt' GROUP BY z.`job_req_no` ASC ";
            $ftqry = mysqli_query($con,$sql1);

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
            <tr> 
              <td style="text-align: center;border:1px solid; border-collapse: none;"><?php echo $i; ?></td>
              <td style="text-align: center;border:1px solid; border-collapse: none;"><?php echo $fetch->jon; ?></td>
              <td style="text-align: center;border:1px solid; border-collapse: none;"><?php echo $fetch->pname; ?></td>
              <td style="text-align: center;border:1px solid; border-collapse: none;"><?php echo $fetch->spname; ?></td>
              <td style="text-align: center;border:1px solid; border-collapse: none;"><?php 
              $sumqry = mysqli_query($con,"SELECT SUM(`total`) as total FROM `prj_joborder_req_dtls` WHERE `uniqcode` = '$fetch->uniqval' ");
              $sumfth = mysqli_fetch_object($sumqry);
              if(isset($sumfth->total)){
              $sum = $sumfth->total; 
              }else{
              $sum = '0';
              }
              echo $sum;
              ?></td>
              <td style="text-align: center;border:1px solid; border-collapse: none;">
              <?php 
              $workqry = mysqli_query($con,"SELECT SUM(`work_value`) as work FROM `prj_dpr_subwork` WHERE project_name = '$fetch->prjid' AND sub_prj_id = '$fetch->spjid' and jo_no='$fetch->jon'  AND `vendor_name` = '$fetch->vendor'");
              $workfth = mysqli_fetch_object($workqry);
              if(isset($workfth->work)){
              $value = $workfth->work;
              }else{
              $value = '0';
              }
              echo $value;
              ?>
              </td style="text-align: center;border:1px solid; border-collapse: none;">
              <td>
              <?php 
              $pend = ($sum - $value);
              echo $pend;
              ?>
              </td>
              <td style="text-align: center;border:1px solid; border-collapse: none;">
              <?php 
              $workper = (($sum - $pend)/$sum)*100;
              $fre = round($workper,2);
              echo $fre;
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