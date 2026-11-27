<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
 ?>
<?php require_once('PHPExcel/Classes/PHPExcel.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);
ob_start();
?>
<?php
$objPHPExcel= new PHPExcel();
$filename="Hour_Based_Pr_report".date("Y-m-d").".xlsx";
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
                    
        
                    $sql2="SELECT  site_key,site_name FROM resco_tracso_unit";
                    $sites=mysqli_query($con,$sql2);
                    $sitedetials =mysqli_fetch_object($sites);
                
                    $sql3="SELECT unit_key,unit_nm FROM resco_tracso_unit WHERE site_key= '$sitedetials->site_key' AND unit_category_name='Inverter'";
                    $units=mysqli_query($con,$sql3);
                    $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco'
                     AND x.status = '1' AND y.status = '1' $site";
                    $result=mysqli_query($con,$res);

             
                    while($sitedetails =mysqli_fetch_object($result))
                            {
                           
                                            $fetchdevicekey= "SELECT resco_device_details.device_key,resco_tracso_unit.site_key FROM `resco_device_details` 
                                            LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_device_details.device_key
                                            WHERE resco_device_details.project= '$sitedetails->prjid' AND resco_device_details.sub_project = '$sitedetails->yid'
                                            AND resco_device_details.status = '1' ORDER BY resco_device_details.id ASC";
                                            $fetchdevicekeysql=mysqli_query($con,$fetchdevicekey);
                                            $countdevicekey=mysqli_num_rows($fetchdevicekeysql);
                                            if($countdevicekey > 0){
                                            $fetchdevicekeyqry=mysqli_fetch_object($fetchdevicekeysql);
                                            $sitekey=$fetchdevicekeyqry->site_key;
                                            }else{
                                                $sitekey="";
                                            }

                                            $inverter_capacity = mysqli_query($con,"SELECT SUM(`ac_capacity`) as `total_capacity` FROM `resco_device_details` 
                                            WHERE `project`='$sitedetails->prjid' AND `sub_project` = '$sitedetails->yid'  AND `category` = 'Inverter'");
                                            $invertercapacityqry=mysqli_fetch_object($inverter_capacity);
                                                  $i++;
                                                  $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                                      ->setCellValue('B'.$row, $sitedetails->pname)
                                                      ->setCellValue('C'.$row,$sitedetails->spname)
                                                      ->setCellValue('D'.$row, $sitekey)
                                                      ->setCellValue('E'.$row, $invertercapacityqry->total_capacity);
                    
                                                                     
                                                      $sumofsumofdaypr=0;
                                                      $from_date=date_create($date1);
                                                      $to_date=date_create($date2);
                                                      $diff=date_diff($from_date,$to_date);
                                                      $diffcal= $diff->format("%a");
                                                      $difference=$diffcal+1;
                                                      for($j=0;$j<$difference;$j++)
                                                      {
                                                        
                                                        $suminstantpr=0;
                                                        $sumofdaypr=0;
                                                        $sumcount=0;
                                                        if($j == 0){
                                                          $date=$date1;
                                                        }else{
                                                          $date=date('Y-m-d', strtotime($date1 . '+'.$j.' day'));
                                                        }

                                                          
                                                      

                                          $bmsname = "SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$sitedetails->prjid' AND `subprj_id` = '$sitedetails->yid' 
                                          AND `status` ='1'  ORDER BY id DESC";
                                          $bmsres=mysqli_query($con, $bmsname);
                                          while($fthbms=mysqli_fetch_object($bmsres)){

                                          $fetchunit= 'SELECT *, TRIM(`device_key`) FROM `resco_device_details` WHERE `project`= "'.$sitedetails->prjid.'"
                                          AND `sub_project` = "'.$sitedetails->yid.'"
                                          AND `unit` = "'.$fthbms->unit.'" AND `status` = "1" ORDER BY id DESC';

                                          $query3=mysqli_query($con,$fetchunit);
                                          $count= mysqli_num_rows($query3);
                          
                                            $cnt=1;
                                            if($count > 0){
                                              
                                                  while($fetchunit=mysqli_fetch_object($query3)) {
                                                     $dkey=$fetchunit->device_key;
                                                    $dvckey = preg_replace('/\s+/', '', $dkey);
                                                
                          
                                            $fetchsitekeyfromwms="SELECT orgn_site_key from resco_wms_master  WHERE resco_wms_master.orgn_site_key='$fetchdevicekeyqry->site_key' ";
                                                
                                                  $fetchsitekeywmsqry=mysqli_query($con,$fetchsitekeyfromwms);
                                                  $fetchsitekeywmssql =mysqli_fetch_object($fetchsitekeywmsqry);
                          
                                                    $plant_capacity = mysqli_query($con,"SELECT `ac_capacity` as `total_capacity` FROM `resco_device_details` 
                                                      WHERE `project`='$sitedetails->prjid' AND `sub_project` = '$sitedetails->yid'  AND `category` = 'Inverter'");
                                                    $plantcapacityqry=mysqli_fetch_object($plant_capacity);
                                                    $instantpr=0;
                                                    $daypr=0;
                                                        
                                                    $objPHPExcel->getActiveSheet() ->setCellValue('F'.$row, $fetchunit->device_name)
                                                                                   ->setCellValue('G'.$row,$fetchunit->device_key);
                                                     $row=$row+1;  

                                                        for($i=1;$i<=24;$i++)
                                                        {
                                                          
                                                          $time1 = date('H:i:s',mktime($i,0,0,1,1,2011));
                          
                                                          $timestamp = strtotime($time1) + 60*60;
                                                          $time2 = date('H:i:s', $timestamp);
                                                          $fetchrecord1="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Output_Active_Power,resco_trackso_untdatadtls.Daily_Energy,
                                                          resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,resco_trackso_untdatadtls.Trackso_Date,
                                                          resco_tracso_unit.unit_key  FROM `resco_trackso_untdatadtls`
                                                          LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                                          WHERE resco_trackso_untdatadtls.unitkey_id = '$dvckey'
                                                          AND resco_trackso_untdatadtls.Trackso_Date BETWEEN '$date $time1' AND '$date $time2'
                                                          ORDER BY resco_trackso_untdatadtls.Trackso_Date DESC LIMIT 1";
                          
                          
                                                          $fetchrecord1qry=mysqli_query($con,$fetchrecord1);
                                                          $fetchrecord1sql =mysqli_fetch_object($fetchrecord1qry);
                                                          if($fetchdevicekeyqry->site_key == $fetchsitekeywmssql->orgn_site_key ){
                                                              $solarisolationwmsdata1="SELECT Solar_Irradiation,Module_Temperature,Trackso_Date FROM resco_tracso_wms_master
                                                              WHERE resco_tracso_wms_master.orgn_site_key='$fetchsitekeywmssql->orgn_site_key' 
                                                              AND resco_tracso_wms_master.Trackso_Date BETWEEN '$date $time1' AND '$date $time2'
                                                              ORDER BY Trackso_Date DESC LIMIT 1";
                                                              $solarisolationdatawmsqry1=mysqli_query($con,$solarisolationwmsdata1);
                                                              $solarisolationdatawmssql1=mysqli_fetch_object($solarisolationdatawmsqry1);
                                                              }
                                                              else{
                                                              $wmsunit="SELECT unit_key FROM `resco_tracso_unit`
                                                              WHERE site_key='$fetchdevicekeyqry->site_key'
                                                              AND `unit_category_name` ='Weather Monitoring'";
                                                              $fetchwmsqry=mysqli_query($con,$wmsunit);
                                                              $fetchwmssql =mysqli_fetch_object($fetchwmsqry);
                                                              $solarisolationdata1="SELECT resco_trackso_untdatadtls.Solar_Irradiation,resco_trackso_untdatadtls.Module_Temperature,
                                                              resco_trackso_untdatadtls.Trackso_Date FROM resco_trackso_untdatadtls
                                                              WHERE resco_trackso_untdatadtls.unitkey_id='$fetchwmssql->unit_key' 
                                                              AND resco_trackso_untdatadtls.Trackso_Date BETWEEN '$date $time1' AND '$date $time2'
                                                              ORDER BY Trackso_Date DESC LIMIT 1";
                                                              $solarisolationdatawmsqry1=mysqli_query($con,$solarisolationdata1);
                                                              $solarisolationdatawmssql1=mysqli_fetch_object($solarisolationdatawmsqry1);
                                                              }
                                                            
                                                            if($time1 == "01:00:00" && $time2 == "02:00:00"){
                                                              $pr1=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                                
                                                                
                                                              
                                                            }
                                                            if($time1 == "02:00:00" && $time2 == "03:00:00"){
                                                              $pr2=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                       
                                                            }
                                                            if($time1 == "03:00:00" && $time2 == "04:00:00"){
                                                              $pr3=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                              
                                                            }
                                                            if($time1 == "04:00:00" && $time2 == "05:00:00"){
                                                              $pr4=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                
                                                             
                                                            }
                                                            if($time1 == "05:00:00" && $time2 == "06:00:00"){
                                                              $pr5=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                   
                                                            
                                                            }
                                                            if($time1 == "06:00:00" && $time2 == "07:00:00"){
                                                              $pr6=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                        
                                                             
                                                            }
                                                            if($time1 == "07:00:00" && $time2 == "08:00:00"){
                                                              $pr7=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                           
                                                              
                                                            }
                                                            if($time1 == "08:00:00" && $time2 == "09:00:00"){
                                                              $pr8=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                            
                                                             
                                                            }
                                                            if($time1 == "09:00:00" && $time2 == "10:00:00"){
                                                              $pr9=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                  
                                                             
                                                            }
                                                            if($time1 == "11:00:00" && $time2 == "12:00:00"){
                                                              $pr10=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                    
                                                              
                                                            }
                                                            if($time1 == "12:00:00" && $time2 == "13:00:00"){
                                                              $pr11=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                      
                                                             
                                                            }
                                                            if($time1 == "13:00:00" && $time2 == "14:00:00"){
                                                              $pr12=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                              
                                                              
                                                            }
                                                            if($time1 == "14:00:00" && $time2 == "15:00:00"){
                                                              $pr13=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                          
                                                              
                                                            }
                                                            if($time1 == "15:00:00" && $time2 == "16:00:00"){
                                                              $pr14=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                            
                                                              
                                                            }
                                                            if($time1 == "16:00:00" && $time2 == "17:00:00"){
                                                              $pr15=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                       
                                                             
                                                            }
                                                            if($time1 == "17:00:00" && $time2 == "18:00:00"){
                                                              $pr16=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                       
                                                              
                                                            }
                                                            if($time1 == "18:00:00" && $time2 == "19:00:00"){
                                                              $pr17=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                  
                                                              
                                                            }
                                                            if($time1 == "19:00:00" && $time2 == "20:00:00"){
                                                              $pr18=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                    
                                                              
                                                            }
                                                            if($time1 == "20:00:00" && $time2 == "21:00:00"){
                                                              $pr19=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                          
                                                              
                                                            }
                                                            if($time1 == "21:00:00" && $time2 == "22:00:00"){
                                                              $pr20=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                 
                                                             
                                                            }
                                                            if($time1 == "22:00:00" && $time2 == "23:00:00"){
                                                              $pr21=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                               
                                                             
                                                            }
                                                            if($time1 == "23:00:00" && $time2 == "00:00:00"){
                                                              $pr22=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                
                                                              
                                                            }
                                                            if($time1 == "00:00:00" && $time2 == "01:00:00"){
                                                              $pr23=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                                    
                                                             
                                                            }
                                                            $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,$pr1)  
                                                                                        ->setCellValue('I'.$row,$pr2) 
                                                                                        ->setCellValue('J'.$row,$pr3)
                                                                                        ->setCellValue('K'.$row,$pr4)
                                                                                        ->setCellValue('L'.$row,$pr5)
                                                                                        ->setCellValue('M'.$row,$pr6)
                                                                                        ->setCellValue('N'.$row,$pr7)
                                                                                        ->setCellValue('O'.$row,$pr8)
                                                                                        ->setCellValue('P'.$row,$pr9)
                                                                                        ->setCellValue('Q'.$row,$pr10)
                                                                                        ->setCellValue('R'.$row,$pr11)
                                                                                        ->setCellValue('S'.$row,$pr12)
                                                                                        ->setCellValue('T'.$row,$pr13)
                                                                                        ->setCellValue('U'.$row,$pr14)
                                                                                        ->setCellValue('V'.$row,$pr15)
                                                                                        ->setCellValue('W'.$row,$pr16)
                                                                                        ->setCellValue('X'.$row,$pr17)
                                                                                        ->setCellValue('Y'.$row,$pr18)
                                                                                        ->setCellValue('Z'.$row,$pr19)
                                                                                        ->setCellValue('AA'.$row,$pr20)
                                                                                        ->setCellValue('AB'.$row,$pr21)
                                                                                        ->setCellValue('AC'.$row,$pr21)
                                                                                        ->setCellValue('AD'.$row,$pr22)
                                                                                        ->setCellValue('AE'.$row,$pr23);
                                                            $row=$row+1;
                                                         

                                                      
                           
                                                    }
                          
                            
                          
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
                                                    ->setCellValue('B5', 'Project Name')
                                                    ->setCellValue('C5', 'Site Name')
                                                    ->setCellValue('D5', 'Site Key')
                                                    ->setCellValue('E5', 'Plant Capacity')
                                                    ->setCellValue('F5', 'Unit Name')
                                                    ->setCellValue('G5', 'Unit Key')
                                                    ->setCellValue('H5', '00-01')
                                                    ->setCellValue('I5', '01-02')
                                                    ->setCellValue('J5', '01-02')
                                                    ->setCellValue('K5', '02-03')
                                                    ->setCellValue('L5', '03-04')
                                                    ->setCellValue('M5', '04-05')
                                                    ->setCellValue('N5', '05-06')
                                                    ->setCellValue('O5', '06-07')
                                                    ->setCellValue('P5', '07-08')
                                                    ->setCellValue('Q5', '08-09')
                                                    ->setCellValue('R5', '09-10')
                                                    ->setCellValue('S5', '10-11')
                                                    ->setCellValue('T5', '11-12')
                                                    ->setCellValue('U5', '12-13')
                                                    ->setCellValue('V5', '13-14')
                                                    ->setCellValue('W5', '14-15')
                                                    ->setCellValue('X5', '15-16')
                                                    ->setCellValue('Y5', '16-17')
                                                    ->setCellValue('Z5', '17-18')
                                                    ->setCellValue('AA5', '18-19')
                                                    ->setCellValue('AB5', '20-21')
                                                    ->setCellValue('AC5', '21-22')
                                                    ->setCellValue('AD5', '22-23')
                                                    ->setCellValue('AE5', '23-00');
                
                
                $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of");

                $site_id = $_GET['site_id'];
                $date1 = date("Y-m-d", strtotime($_GET['date1']));
                $date2 = date("Y-m-d", strtotime($_GET['date2']));
                $prj = mysqli_query($con,"SELECT x.`site_name` FROM `resco_site` x WHERE x.`site_key` = '$site_id'");
                $prjname = mysqli_fetch_object($prj);

                 if(isset($_GET['site_id'])&&$_GET['date1']=="" )
                {
                    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Site Name: ($prjname->site_name)");
                } 
                else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['site_id']=="" ) 
                {
                "Displaying From Date : ($date1) To Date : ($date2) ";
                $objPHPExcel->getActiveSheet()->setCellValue('A2', "From date: ($date1) : To date: ($date2)");
                }
                else if(isset($_GET['site_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
                $objPHPExcel->getActiveSheet()->setCellValue('A2', "Site Name:($prjname->site_name) From date: ($date1) : To date: ($date2)");
                }
                else{
                    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Time Based Pr Report");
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

