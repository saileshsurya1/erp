<?php 
 //error_reporting(0);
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
   Inverter Alaram Report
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
    <div class="panel-body">
                <div class="table-responsive">
                        <?php 
                         $site_id = $_GET['site_id'];
                         $date1 = date("Y-m-d", strtotime($_GET['date1']));
                         $date2 = date("Y-m-d", strtotime($_GET['date2']));
                         $prj = mysqli_query($con,"SELECT x.`site_name` FROM `resco_site` x WHERE x.`site_key` = '$site_id'");
                         $prjname = mysqli_fetch_object($prj);
                         ?>
                         <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                         <?php if(isset($_GET['site_id'])&&$_GET['date1']=="" )
                         {echo "Displaying Data Of : ($prjname->site_name)";} 
                         else if(isset($_GET['date1']) && $_GET['site_id']=="" ) 
                         {
                         echo "Displaying From Date : ($date1) To Date : ($date2) ";
                         }
                         else if(isset($_GET['site_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
                         echo "Displaying Data Of : ($prjname->site_name) From Date :($date1) To :($date2)";
                         }else{
                         echo "No data to show";
                         }
                        ?></h4>
   
            <table class="table table-striped table-bordered" id="bnkaccs">
                    <thead>
                      <tr>
                        <th>Site Name</th>
                        <th>Site Key</th>
                        <th>Category</th>
                        <th>Details</th>
                        
                      </tr>
                    </thead>
                    <tbody>
                          
                            <?php
                            $site_id = $_GET['site_id'];
                            $date1 = date("Y-m-d", strtotime($_GET['date1']));
                            $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                        
                            if(isset($_GET['date1']) && $_GET['date1']!=''){
                                $date1=$_GET['date1'];
                                $date2=$_GET['date2'];
                                $dtstmt="WHERE DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date1' AND '$date2'";
                            }else $dtstmt="WHERE 1=1";
                        
                            if(isset($_GET['site_id']) && $_GET['site_id']!=''){
                                $site_id=$_GET['site_id'];
                                $site="WHERE site_key='$site_id'";
                            }else $site="WHERE 1=1";
                            
                
                            $sql2="SELECT DISTINCT site_key,site_name FROM resco_tracso_unit $site";
                            $sites=mysqli_query($con,$sql2);
                            $sitedetials =mysqli_fetch_object($sites);
                        
                            $sql3="SELECT unit_key,unit_nm FROM resco_tracso_unit WHERE site_key= '$sitedetials->site_key' AND unit_category_name='Inverter'";
                            $units=mysqli_query($con,$sql3);
                            $i=0;
                            while($unitdetail =mysqli_fetch_object($units))
                            {
                            $i++;
                            ?>
                                    <tr>
                                            
                                    <td><?php echo $sitedetials->site_name; ?></td>
                                    <td><?php echo $sitedetials->site_key; ?></td>
                                    <td><?php echo "INVERTER"; ?></td>
                                
                                    <td colspan="10"> 
                                        <table  class="table table-striped">
                                            <thead>
                                            <tr>
                                            <th><b>Unit Key</b></th>
                                            <th><b>Unit Name</b></th>
                                            <th>Trackso Date</th>
                                            <th>Plant Capacity(KWp)</th>
                                            <th>Engineer Name</th>
                                            <th>Inverter Capacity(KWp)</th>
                                            <th>Fault Code</th>
                                            <th>Description</th>
                                            <th>Troubleshooting</th>
                                            </tr>
                                            </thead>
                                            <?php
                                                        $begin = new DateTime($date1);
                                                        $stop_date = date('Y-m-d', strtotime($date2 . '+1 day'));
                                                        $end = new DateTime($stop_date);
                                                        
                                                        $interval = DateInterval::createFromDateString('1 day');
                                                        $period = new DatePeriod($begin, $interval, $end);
                                                        
                                                        foreach ($period as $dt) {
                                                        $datecal= $dt->format("Y-m-d");
                                                            $sql = "SELECT resco_trackso_untdatadtls.Trackso_Date,resco_trackso_untdatadtls.unitkey_id,resco_trackso_untdatadtls.Output_Active_Power,resco_trackso_untdatadtls.Fault_Code,resco_tracso_unit.unit_nm,resco_site.capacity,resco_site.capacity,resco_site.owner FROM `resco_trackso_untdatadtls`
                                                        LEFT JOIN resco_tracso_unit ON resco_trackso_untdatadtls.unitkey_id = resco_tracso_unit.unit_key
                                                        LEFT JOIN resco_site  ON resco_tracso_unit.site_key = resco_site.site_key
                                                        WHERE DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$datecal' AND '$datecal' AND resco_trackso_untdatadtls.unitkey_id='$unitdetail->unit_key' ORDER BY Trackso_Date DESC LIMIT 1";
                                                    
                                                        $result=mysqli_query($con,$sql);
                                                        $c=0;
                                                        while($unitdatadetails =mysqli_fetch_object($result))
                                                        {
                                                        $c++;
                                                ?>
                                        <tbody>
                                            <tr class="text-center">
                                            <td><?php echo $unitdatadetails->unitkey_id;?></td>
                                            <td><?php echo $unitdatadetails->unit_nm;?></td>
                                            <td><?php echo $unitdatadetails->Trackso_Date; ?></td>
                                            <td><?php echo $unitdatadetails->capacity; ?></td>
                                            <td><?php echo $unitdatadetails->owner; ?></td>
                                            <td><?php echo $unitdatadetails->Output_Active_Power; ?></td>
                                            <td><?php echo $unitdatadetails->Fault_Code; ?></td>
                                            <td></td>
                                            <td></td>
                                            <!-- <td></td> -->
                                               
                                            </tr>
                                            <?php } ?>
                                            <?php } ?>
                                        </tbody>
                                            
                                        </table>
                                    </td>       
                                    
                                    
                                </tr>
                                <?php } ?>
                               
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
$mpdf->Output("Inverter_Alaram_report".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>