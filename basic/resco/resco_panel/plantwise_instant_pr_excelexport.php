<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
 ?>
<?php require_once('PHPExcel/Classes/PHPExcel.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);
ob_start();?>
<?php
$objPHPExcel= new PHPExcel();
$filename="Plantwise_Instanrt_Pr_report".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";
      
                    
                    if(isset($_GET['site_id'])){ 
                    $row=6;
                    $i = 0;
                        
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
                    

                     $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco' AND x.status = '1' AND y.status = '1' $site";
                     $result=mysqli_query($con,$res);
             
                    while($sitedetails =mysqli_fetch_object($result))
                    {
                        
                      $i++;

                      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                                    ->setCellValue('B'.$row, $sitedetails->spname);
                                                                     
                    $bmsname = "SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$sitedetails->prjid' AND `subprj_id` = '$sitedetails->yid' AND `status` ='1'  ORDER BY id DESC";
                    $bmsres=mysqli_query($con, $bmsname);

                    while($fthbms=mysqli_fetch_object($bmsres)){
                        $objPHPExcel->getActiveSheet()->setCellValue('C'.$row, $fthbms->unit);

                    $fetchunitsql= "SELECT *, TRIM(`device_key`) FROM `resco_device_details` WHERE `project`= '$sitedetails->prjid' AND `sub_project` = '$sitedetails->yid'  AND `status` = '1' ORDER BY id DESC";

                    // $result = $con -> query($fetchunitsql);
                    // $rs = $result -> fetch_all(MYSQLI_ASSOC);
                    // print_r($rs);exit;

                    $query3=mysqli_query($con,$fetchunitsql);
                    while($fetchunit=mysqli_fetch_object($query3)){
                        $objPHPExcel->getActiveSheet()->setCellValue('D'.$row, $fetchunit->device_name)
                                                      ->setCellValue('E'.$row, $fetchunit->device_key);
                    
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
                            $sitewiseunit="SELECT unit_category_name,site_key,unit_key from `resco_tracso_unit` WHERE unit_category_name='Weather Monitoring' AND site_key='$devicedetails->site_key'";
                            $sitewiseunitsql=mysqli_query($con,$sitewiseunit);
                            $sitewiseunitqry=mysqli_fetch_object($sitewiseunitsql);


                            if($sitewiseunitqry->unit_category_name == "Weather Monitoring"){
                                $wmsdatadetails="SELECT Solar_Irradiation FROM resco_trackso_untdatadtls WHERE unitkey_id='$sitewiseunitqry->unit_key' AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$datecal' AND '$datecal' ORDER BY Trackso_Date DESC LIMIT 1";
                               $wmsdatasql=mysqli_query($con,$wmsdatadetails);
                               $wmsdataqry=mysqli_fetch_object($wmsdatasql);
                            }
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
                                    $pr= $devicedetails->Output_Active_Power * 100/$invertercapacityqry->total_capacity*$irraditiondata;
                                    $objPHPExcel->getActiveSheet() ->setCellValue('F'.$row,$devicedetails->Trackso_Date)
                                                                    ->setCellValue('G'.$row,$devicedetails->String_Current_1)
                                                                    ->setCellValue('H'.$row,$devicedetails->String_Current_2)
                                                                    ->setCellValue('I'.$row,$devicedetails->String_Current_3)
                                                                    ->setCellValue('J'.$row,$devicedetails->String_Current_4)
                                                                    ->setCellValue('K'.$row,$devicedetails->String_Current_5)
                                                                    ->setCellValue('L'.$row,$devicedetails->String_Current_5)
                                                                    ->setCellValue('M'.$row,$devicedetails->String_Current_6)
                                                                    ->setCellValue('N'.$row,$devicedetails->String_Current_7)
                                                                    ->setCellValue('O'.$row,$devicedetails->String_Current_8)
                                                                    ->setCellValue('P'.$row,$devicedetails->String_Current_9)
                                                                    ->setCellValue('Q'.$row,$invertercapacityqry->total_capacity)
                                                                    ->setCellValue('R'.$row,$devicedetails->Output_Active_Power)
                                                                    ->setCellValue('S'.$row,$irraditiondata)
                                                                    ->setCellValue('T'.$row,$pr);    
                                    $row=$row+1;                                          
                                }
                            }
                        }
                        }
                      }
                      
                   
                    
                    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(30);

                    $objPHPExcel->getActiveSheet()->setCellValue('A5', 'Sl. No.')
                                                ->setCellValue('B5', 'OUTAKER NAME')
                                                ->setCellValue('C5', 'Billing Milestone')
                                                ->setCellValue('D5', 'Unit Name')
                                                ->setCellValue('E5', 'UNIT KEY')
                                                ->setCellValue('F5', 'Date')
                                                ->setCellValue('G5', 'String1 Current')
                                                ->setCellValue('H5', 'String2 Current')
                                                ->setCellValue('I5', 'String3 Current')
                                                ->setCellValue('J5', 'String4 Current')
                                                ->setCellValue('K5', 'String5 Current')
                                                ->setCellValue('L5', 'String6 Current')
                                                ->setCellValue('M5', 'String7 Current')
                                                ->setCellValue('N5', 'String8 Current')
                                                ->setCellValue('O5', 'String9 Current')
                                                ->setCellValue('Q5', 'CAPACITY(KWP)')
                                                ->setCellValue('R5', 'OUTPUT ACTIVE POWER(KWh/m)')
                                                ->setCellValue('S5', 'Irradiation [  KWh/m2 ]')
                                                ->setCellValue('T5', 'P.R');
                
                
                $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of");

                $site_id = $_GET['site_id'];
                $date1 = date("Y-m-d", strtotime($_GET['date1']));
                $date2 = date("Y-m-d", strtotime($_GET['date2']));
                $prj = mysqli_query($con,"SELECT x.`spname` FROM `prj_subproject` x WHERE x.`id` = '$site_id'");
                $prjname = mysqli_fetch_object($prj);

                 if(isset($_GET['site_id'])&&$_GET['date1']=="" )
                {
                    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Site Name: ($prjname->spname)");
                } 
                else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['site_id']=="" ) 
                {
                "Displaying From Date : ($date1) To Date : ($date2) ";
                $objPHPExcel->getActiveSheet()->setCellValue('A2', "From date: ($date1) : To date: ($date2)");
                }
                else if(isset($_GET['site_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
                $objPHPExcel->getActiveSheet()->setCellValue('A2', "Site Name:($prjname->spname) From date: ($date1) : To date: ($date2)");
                }
                else{
                    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Inverter Alaram Report");
                }
              
                }
                else{
                $objPHPExcel->getActiveSheet()->setCellValue('A2', 'No data to show');
                }
                header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
                header("Content-Disposition: attachment; filename=".$filename);
                header('Cache-control: max-age=0');
                
                $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
                ob_end_clean();
                $file->save('PHP://output');
                exit();
?>

