<?php 
 error_reporting(0);
 require_once('../../auth.php');
 require_once('../../config.php');
 require_once("../../tender/mpdf/mpdf.php");

 ?>
<?php
$filename="prj_dpr_report".date("Y-m-d");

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
    Project DPR Data Report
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
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
                    $dpr_date = $_GET['dpr_date'];
                    $emp_name = $_GET['emp_name'];
                    $date2 = date("Y-m-d", strtotime($dpr_date));
                    $result9 = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' and `id`='$emp_name'");
                    $fetch9=mysqli_fetch_object($result9);
                  //echo"<pre>"; print_r($fetch9); exit;
                  $sqlqwerty = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' and `id`='$emp_name'");
                  $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                //echo"<pre>"; print_r($fetchqwerty); exit;

        ?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['emp_name'])&&isset($_GET['dpr_date'])&&$_GET['dpr_date']!="")
         {
        ?>
            <h5>Displaying Data Of Employee Name:(<?php echo $fetchqwerty->fullname;?>)</h5><h5> On Date:(<?php echo $date2;?>)</h5>
        <?php
         } 
        else if(isset($_GET['dpr_date']) && $_GET['emp_name']=="") 
        {
          echo "Displaying Data On Date: ($date2) ";
        }
        else{
          echo "No data to show";
        }
        ?></h4>
         <table style="border:1px solid; border-collapse: none; align:center;">
                   <thead>
                        <tr style="border:1px solid; border-collapse: none;">
                            <th style="border:1px solid; border-collapse: none;">Sl. No</th>
                            <th style="border:1px solid; border-collapse: none;">Employee Name</th>
                            <th style="border:1px solid; border-collapse: none;">DPR Status</th>
                            <th style="border:1px solid; border-collapse: none;">Store DPR Status</th>
                            <th style="border:1px solid; border-collapse: none;">Site Visit DPR Status</th>
                        </tr>
                  </thead>

                  <tbody>
                <?php
               if($emp_name!="" && $dpr_date!=""){

                $dpr_emp_id = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' and `id`='$emp_name'");

                }else{

                $dpr_emp_id = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' and `id` IN ('124','121','99','159','146','182','217','126','181','179','96','131','122','21','95','119','115','130','139','233','234','235','106','145','204','135','103','110','236','205','111','114','156','169','128','144','163','240','161','241','109','242','230','138','136','149','38','94','244','154','116','108','150','98','89','152','118','171','155','105','88','120','64','66','249','212','180','252','170','153','185','253','206','184','186','192','188','224','258','259','260','261','262','209','208','210','211','228','202','265','266','222','221','199','269','134','215')"); 
                }
                $result = mysqli_query($con,$dpr_emp_id);

                 //echo"<pre>"; print_r($result); exit;
                //  while($row = mysqli_fetch_array($result))
                // {
                //    print_r($row);exit;
                // } 
                $total_results = mysqli_num_rows($result); 
                $st=1;
                while($fetch_name = mysqli_fetch_object($dpr_emp_id))
                    {

                    $empid = $fetch_name->id;
                    //echo $empid;

                    $dpr_status="SELECT count(*) as `dpr_total` FROM `prj_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'" ;
                    $dpr_status1="SELECT count(*) as `dpr_total` FROM `prj_store_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'" ;
                    $dpr_status2="SELECT count(*) as `dpr_total` FROM `prj_site_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'" ;

                    //echo "SELECT count(*) as `dpr_total` FROM `prj_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'";

                    $dpr_qry = mysqli_query($con,$dpr_status);
                    $dpr_qry1 = mysqli_query($con,$dpr_status1);
                    $dpr_qry2 = mysqli_query($con,$dpr_status2);
                    $fetch_qry = mysqli_fetch_object($dpr_qry);
                    $fetch_qry1 = mysqli_fetch_object($dpr_qry1);
                    $fetch_qry2 = mysqli_fetch_object($dpr_qry2);
                    $stats = $fetch_qry->dpr_total;
                    $stats1 = $fetch_qry1->dpr_total;
                    $stats2 = $fetch_qry2->dpr_total;

                    ?>
                    <tr style="border:1px solid; border-collapse: none;"> 
                        <td style="border:1px solid; border-collapse: none;text-align: center;"><?php echo $st; ?></td>
                        <td style="border:1px solid; border-collapse: none;text-align: center;"><?php echo $fetch_name->fullname; ?></td>
                        <td style="border:1px solid; border-collapse: none;text-align: center;"><?php  if ( $stats > 0) { echo "<b style='color:green;'>Yes</b>" ; }else{echo "<b style='color:red;'>No</b>" ;} ?></td>
                        <td style="border:1px solid; border-collapse: none;text-align: center;"><?php  if ( $stats1 > 0) { echo "<b style='color:green;'>Yes</b>" ; }else{echo "<b style='color:red;'>No</b>" ;} ?></td>
                        <td style="border:1px solid; border-collapse: none;text-align: center;"><?php  if ( $stats2 > 0) { echo "<b style='color:green;'>Yes</b>" ; }else{echo "<b style='color:red;'>No</b>" ;} ?></td>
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
$mpdf->Output("prj_dpr_report".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
//$mpdf->Output();


?>