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
   Plantwise Instant Pr Report
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();       
?>

<html lang="en">

<!-- <body onload="window.print();"> -->
    <body>
    <div class="panel-body">
                <div class="table-responsive">
                        <?php 
                         $site_id = $_GET['site_id'];
                         $date1 = date("Y-m-d", strtotime($_GET['date1']));
                         $date2 = date("Y-m-d", strtotime($_GET['date2']));
                         $prj = mysqli_query($con,"SELECT x.`spname` FROM `prj_subproject` x WHERE x.`id` = '$site_id'");
                         $prjname = mysqli_fetch_object($prj);
                         ?>
                         <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                         <?php if(isset($_GET['site_id'])&&$_GET['date1']=="" )
                         {echo "Displaying Data Of : ($prjname->spname)";} 
                         else if(isset($_GET['date1']) && $_GET['site_id']=="" ) 
                         {
                         echo "Displaying From Date : ($date1) To Date : ($date2) ";
                         }
                         else if(isset($_GET['site_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
                         echo "Displaying Data Of : ($prjname->spname) From Date :($date1) To :($date2)";
                         }else{
                         echo "No data to show";
                         }
                        ?></h4>
   
   <table border="1px solid" class="table table-striped" id="bnkaccs">
                                <thead style="background-color:#bec3ac;">
                                <th>Sl No.</th>
                                <th>OUTAKER NAME</th>
                                <th>Billing Milestone</th>
                                </thead>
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
                                      $site="AND y.id='$site_id'";
                                  }else $site="AND 1=1";
                                  
                      
                                  $sql2="SELECT DISTINCT site_key,site_name FROM resco_tracso_unit $site";
                                  $sites=mysqli_query($con,$sql2);
                                  $sitedetials =mysqli_fetch_object($sites);
                              
                                  $sql3="SELECT unit_key,unit_nm FROM resco_tracso_unit WHERE site_key= '$sitedetials->site_key' AND unit_category_name='Inverter'";
                                  $units=mysqli_query($con,$sql3);

                                   $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco' AND x.status = '1' AND y.status = '1' $site";
                                  $result=mysqli_query($con,$res);
                                    $i=0;
                                    while($sitedetails =mysqli_fetch_object($result))
                                    {
                                    $i++;
                                    ?>
                            <tbody>
                                    <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $sitedetails->spname; ?></td>
                                            <td>
                                                <table class="table-bordered">
                                                
                                                    <tbody>
                                                        <?php 

                                                            $bmsname = "SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$sitedetails->prjid' AND `subprj_id` = '$sitedetails->yid' AND `status` ='1'  ORDER BY id DESC";
                                                            $bmsres=mysqli_query($con, $bmsname);
                                                            while($fthbms=mysqli_fetch_object($bmsres)){
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $fthbms->unit; ?></td>
                                                                <td>
                                                                    <table class="table-bordered">
                                                                        <thead>
                                                                                <tr>
                                                                                    <th>Unit Name</th>
                                                                                    <th>Unit Key</th>
                                                                                    <th>Details</th>
                                                                                </tr>
                                                                                
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php 
                                                                              $fetchunit= "SELECT *, TRIM(`device_key`) FROM `resco_device_details` WHERE `project`= '$sitedetails->prjid' AND `sub_project` = '$sitedetails->yid' AND `unit` = '$fthbms->unit' AND `status` = '1' ORDER BY id DESC";
                                                                              $query3=mysqli_query($con,$fetchunit);
                                                                                $cnt=1;
                                                                                while($fetchunit=mysqli_fetch_object($query3)) {
                                                                                ?>
                                                                                <tr>
                                                                                    <td><?php echo $fetchunit->device_name; ?></td>
                                                                                    <td><?php echo $fetchunit->device_key; ?></td>

                                                                                    <td>
                                                                                        <table class="table-bordered">
                                                                                            <thead>
                                                                                                    <tr>
                                                                                                      <th>Date</th>
                                                                                                      <th>String1 Current</th>
                                                                                                      <th>String2 Current</th>
                                                                                                      <th>String3 Current</th>
                                                                                                      <th>String4 Current</th>
                                                                                                      <th>String5 Current</th>
                                                                                                      <th>String6 Current</th>
                                                                                                      <th>String7 Current</th>
                                                                                                      <th>String8 Current</th>
                                                                                                      <th>String9 Current</th>
                                                                                                      <th>CAPACITY(KWP)</th>
                                                                                                      <th>OUTPUT ACTIVE POWER(KWh/m)</th>
                                                                                                      <th>Irradiation [  KWh/m2 ]</th>
                                                                                                      <th>P.R</th>
                                                                                                    </tr>
                                                                                                    
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                <?php 
                                                                                                        $begin = new DateTime($date1);
                                                                                                        $stop_date = date('Y-m-d', strtotime($date2 . '+1 day'));
                                                                                                        $end = new DateTime($stop_date);

                                                                                                        $interval = DateInterval::createFromDateString('1 day');
                                                                                                        $period = new DatePeriod($begin, $interval, $end);

                                                                                                        foreach ($period as $dt) {
                                                                                                        $datecal= $dt->format("Y-m-d");
                                                                                                        $dkey=$fetchunit->device_key;
                                                                                                        //$dvckey=trim($dkey,"");
                                                                                                        $dvckey = preg_replace('/\s+/', '', $dkey);

                                                                                                        $devicesql = "SELECT resco_trackso_untdatadtls.Trackso_Date,resco_trackso_untdatadtls.unitkey_id,resco_trackso_untdatadtls.Output_Active_Power,resco_trackso_untdatadtls.String_Current_1,resco_trackso_untdatadtls.String_Current_2,resco_trackso_untdatadtls.String_Current_3,resco_trackso_untdatadtls.String_Current_4,resco_trackso_untdatadtls.String_Current_5,resco_trackso_untdatadtls.String_Current_6,resco_trackso_untdatadtls.String_Current_7,resco_trackso_untdatadtls.String_Current_8,resco_trackso_untdatadtls.String_Current_9,resco_site.capacity,resco_site.site_key,resco_trackso_untdatadtls.Output_Active_Power,resco_tracso_unit.unit_category_name  FROM `resco_trackso_untdatadtls`
                                                                                                        LEFT JOIN resco_tracso_unit ON resco_trackso_untdatadtls.unitkey_id = resco_tracso_unit.unit_key
                                                                                                        LEFT JOIN resco_site  ON resco_tracso_unit.site_key = resco_site.site_key
                                                                                                        WHERE DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$datecal' AND '$datecal' AND resco_trackso_untdatadtls.unitkey_id='$dvckey' ORDER BY Trackso_Date DESC LIMIT 1";
                                                                                                        $devicedtlqry=mysqli_query($con,$devicesql);
                                                                                                        //$devicedetails=mysqli_fetch_object($devicedtlqry);
                                                                                                        $fetchdevicekey= "SELECT resco_device_details.device_key,resco_tracso_unit.site_key FROM `resco_device_details` 
                                                                                                        LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_device_details.device_key
                                                                                                        WHERE resco_device_details.project= '$sitedetails->prjid' AND resco_device_details.sub_project = '$sitedetails->yid'
                                                                                                        AND resco_device_details.status = '1' ORDER BY resco_device_details.id DESC";
                                                                                                        $fetchdevicekeysql=mysqli_query($con,$fetchdevicekey);
                                                                                                        $fetchdevicekeyqry=mysqli_fetch_object($fetchdevicekeysql);

                                                                                                        $inverter_capacity = mysqli_query($con,"SELECT `ac_capacity` as `total_capacity` FROM `resco_device_details` 
                                                                                                        WHERE `project`='$sitedetails->prjid' AND `sub_project` = '$sitedetails->yid'  AND `category` = 'Inverter'");
                                                                                                        $invertercapacityqry=mysqli_fetch_object($inverter_capacity);
                                                                                                        $c=0;
                                                                                                        while($devicedetails =mysqli_fetch_object($devicedtlqry))
                                                                                                        {
                                                                                                            $fetchsitekeyfromwms="SELECT orgn_site_key from resco_wms_master  WHERE resco_wms_master.orgn_site_key='$fetchdevicekeyqry->site_key' ";
                                                                                                            $fetchsitekeywmsqry=mysqli_query($con,$fetchsitekeyfromwms);
                                                                                                            $fetchsitekeywmssql =mysqli_fetch_object($fetchsitekeywmsqry);

                                                                                                            if($fetchdevicekeyqry->site_key == $fetchsitekeywmssql->orgn_site_key ){
                                                                                                            
                                                                                                            $solarisolationwmsdata="SELECT Solar_Irradiation,Module_Temperature,Trackso_Date FROM resco_tracso_wms_master
                                                                                                            WHERE resco_tracso_wms_master.orgn_site_key='$fetchsitekeywmssql->orgn_site_key' 
                                                                                                            AND DATE(resco_tracso_wms_master.Trackso_Date) BETWEEN '$datecal' AND '$datecal'
                                                                                                            ORDER BY Trackso_Date DESC LIMIT 1";
                                                                                                            $solarisolationdatawmsqry=mysqli_query($con,$solarisolationwmsdata);
                                                                                                            $solarisolationdatawmssql=mysqli_fetch_object($solarisolationdatawmsqry);
                                                                                                            $irraditiondata= $solarisolationdatawmssql->Solar_Irradiation;
                                                                                                        
                                                                                                            }
                                                                                                            else{
                                                                                                            $wmsunit="SELECT unit_key FROM `resco_tracso_unit`
                                                                                                                WHERE site_key='$fetchdevicekeyqry->site_key'
                                                                                                                AND `unit_category_name` ='Weather Monitoring'";
                                                                                                                $fetchwmsqry=mysqli_query($con,$wmsunit);
                                                                                                                $fetchwmssql =mysqli_fetch_object($fetchwmsqry);
            
                                                                                                                $solarisolationwmsdata="SELECT resco_trackso_untdatadtls.Solar_Irradiation,resco_trackso_untdatadtls.Module_Temperature,
                                                                                                                resco_trackso_untdatadtls.Trackso_Date FROM resco_trackso_untdatadtls
                                                                                                                WHERE resco_trackso_untdatadtls.unitkey_id='$fetchwmssql->unit_key' 
                                                                                                                AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$datecal' AND '$datecal'
                                                                                                                ORDER BY Trackso_Date DESC LIMIT 1";
                                                                                                                $solarisolationdatawmsqry=mysqli_query($con,$solarisolationwmsdata);
                                                                                                                $solarisolationdatawmssql=mysqli_fetch_object($solarisolationdatawmsqry);
                                                                                                                $irraditiondata= $solarisolationdatawmssql->Solar_Irradiation;
                                                                                                            
                                                                                                            }



                                                                                                        $c++;
                                                                                                    ?>
                                                                                                    <tr>
                                                                                                        <td><?php echo $devicedetails->Trackso_Date; ?></td>
                                                                                                        <td><?php echo $devicedetails->String_Current_1; ?></td>
                                                                                                        <td><?php echo $devicedetails->String_Current_2; ?></td>
                                                                                                        <td><?php echo $devicedetails->String_Current_3; ?></td>
                                                                                                        <td><?php echo $devicedetails->String_Current_4; ?></td>
                                                                                                        <td><?php echo $devicedetails->String_Current_5; ?></td>
                                                                                                        <td><?php echo $devicedetails->String_Current_6; ?></td>
                                                                                                        <td><?php echo $devicedetails->String_Current_7; ?></td>
                                                                                                        <td><?php echo $devicedetails->String_Current_8; ?></td>
                                                                                                        <td><?php echo $devicedetails->String_Current_9; ?></td>
                                                                                                        <td><?php echo $invertercapacityqry->total_capacity; ?></td>
                                                                                                        <td><?php echo $devicedetails->Output_Active_Power; ?></td>
                                                                                                        <td><?php echo $irraditiondata;?></td>
                                                                                                        <?php $pr= $devicedetails->Output_Active_Power * 100/$invertercapacityqry->total_capacity*$irraditiondata ;?>
                                                                                                        <td><?php echo $pr; ?></td>
                                                                                                        
                                                                                                    </tr>
                                                                                                    <?php }
                                                                                                    ?>
                                                                                                    <?php }
                                                                                                    ?>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>

                                                                                </tr>
                                                                              
                                                                                <?php $cnt++;} ?>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                            <?php  }
                                                            ?>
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
$mpdf->Output("Plantwise_Instant_Pr_report".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>