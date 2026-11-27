<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
 ?>
<?php require_once('PHPExcel/Classes/PHPExcel.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);
ob_start();
?>
<?php
$objPHPExcel= new PHPExcel();
$filename="Data_Not_Coming_report".date("Y-m-d").".xlsx";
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
         
                    
                                                                     
                                                      $from_date=date_create($date1);
                                                            $to_date=date_create($date2);
                                                            $sumofsumofdaypr=0;
                                                            $diff=date_diff($from_date,$to_date);
                                                            $diffcal= $diff->format("%a");
                                                            $difference=$diffcal+1;
                                                            
                                                $a1=array();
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
                                                              $cnt= mysqli_num_rows($bmsres);
                                                              $kxx=1;
                                                            
                                                              while($fthbms=mysqli_fetch_object($bmsres)){
                                                                $kxx++;
              
              
                                                                $fetchunit= 'SELECT *, TRIM(`device_key`) FROM `resco_device_details` WHERE `project`= "'.$sitedetails->prjid.'"
                                                                AND `sub_project` = "'.$sitedetails->yid.'"
                                                                AND `unit` = "'.$fthbms->unit.'" AND `status` = "1" AND `category` = "Inverter" ORDER BY id DESC';
              
                                              
                                                                $query3=mysqli_query($con,$fetchunit);
                                                                $count= mysqli_num_rows($query3);
                                                                $sumcount=$count+$sumcount;
                                                                
              
                                                                $fetchunitsql=mysqli_query($con,$fetchunit);
                                                                $fetchunitqry =mysqli_fetch_all($fetchunitsql,MYSQLI_ASSOC);
                                                                if($count > 0)
                                                                {
                                                                  $k=1;
                                                                  foreach ($fetchunitqry as $fetchunitdata) {
                                                                    $k++;
              
                                                                    $dkey=$fetchunitdata['device_key'];
                                                                    $dvckey = preg_replace('/\s+/', '', $dkey);
                                              
                                                                    $fetchallrecord="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Daily_Energy,
                                                                    resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,resco_trackso_untdatadtls.Trackso_Date,
                                                                    resco_tracso_unit.unit_key  FROM `resco_trackso_untdatadtls`
                                                                    LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                                                    WHERE resco_trackso_untdatadtls.unitkey_id = '$dvckey'
                                                                    AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date' AND '$date'
                                                                    ORDER BY resco_trackso_untdatadtls.Trackso_Date DESC LIMIT 1";
              
                                                                    $fetchlastrecord="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Daily_Energy,
                                                                    resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,
                                                                    resco_trackso_untdatadtls.Trackso_Date,resco_tracso_unit.unit_key  FROM `resco_trackso_untdatadtls`
                                                                    LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                                                    WHERE resco_trackso_untdatadtls.unitkey_id = '$dvckey'
                                                                    AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date' AND '$date'
                                                                    ORDER BY resco_trackso_untdatadtls.Trackso_Date DESC LIMIT 1";
                                                                    
                                                                    $fetchlastrecordqry=mysqli_query($con,$fetchlastrecord);
                                                                    $fetchlastrecordsql =mysqli_fetch_all($fetchlastrecordqry,MYSQLI_ASSOC);
                                                                    $count2=count($fetchlastrecordsql);
                                                                                                                        
              
                                                                    
                                                                    $tarrif="SELECT resco_valuation_add.unit_value  FROM `resco_valuation_add`
                                                                    WHERE resco_valuation_add.project_id = '$sitedetails->prjid' 
                                                                    AND resco_valuation_add.subproject_id = '$sitedetails->yid'";
                                                                    $tarrifqry=mysqli_query($con,$tarrif);
                                                                    $tarrifsql =mysqli_fetch_object($tarrifqry);
                                                                  
                                                                    foreach ($fetchlastrecordsql as $fetchlastrecorddata1) { 
                                                                    $a2=array($fetchlastrecorddata1['Daily_Energy']);
                                                                    $a1=array_merge($a1,$a2);
                                                                    }
                                                                          
                                                                    if($kxx == $cnt-1 && $k==$count){
                                                                       $maxdailyenergy= max($a1);
                                                                    }
                                                                          
                                                                    
                                                                    
              
                                                                  }
                                                              
              
                                                                }
                                                              }
              
                                                              $bmsname1 = "SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$sitedetails->prjid' AND `subprj_id` = '$sitedetails->yid' 
                                                              AND `status` ='1'  ORDER BY id DESC";
                                                                    $bmsres1=mysqli_query($con, $bmsname1);
                                                            
                                                              while($fthbms1=mysqli_fetch_object($bmsres1)){
                                                                
              
              
                                                                $fetchunit1= 'SELECT *, TRIM(`device_key`) FROM `resco_device_details` WHERE `project`= "'.$sitedetails->prjid.'"
                                                                AND `sub_project` = "'.$sitedetails->yid.'"
                                                                AND `unit` = "'.$fthbms1->unit.'" AND `status` = "1" AND `category` = "Inverter" ORDER BY id DESC';
              
                                              
                                                                $query31=mysqli_query($con,$fetchunit1);
                                                                $count= mysqli_num_rows($query31);
                                                                $sumcount=$count+$sumcount;
                                                                
              
                                                                $fetchunitsql1=mysqli_query($con,$fetchunit1);
                                                                $fetchunitqry1 =mysqli_fetch_all($fetchunitsql1,MYSQLI_ASSOC);
                                                                if($count > 0)
                                                                {
                                                                  
                                                                  $k=1;
                                                                  foreach ($fetchunitqry1 as $fetchunitdata1) {
                                                                    $k++;
              
                                                                    $dkey=$fetchunitdata1['device_key'];
                                                                    $dvckey = preg_replace('/\s+/', '', $dkey);
                                              
                                                                    $fetchallrecord="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Daily_Energy,
                                                                    resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,resco_trackso_untdatadtls.Trackso_Date,
                                                                    resco_tracso_unit.unit_key  FROM `resco_trackso_untdatadtls`
                                                                    LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                                                    WHERE resco_trackso_untdatadtls.unitkey_id = '$dvckey'
                                                                    AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date' AND '$date'
                                                                    ORDER BY resco_trackso_untdatadtls.Trackso_Date DESC LIMIT 1";
              
                                                                    $fetchlastrecord="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Daily_Energy,
                                                                    resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,
                                                                    resco_trackso_untdatadtls.Trackso_Date,resco_tracso_unit.unit_key  FROM `resco_trackso_untdatadtls`
                                                                    LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                                                    WHERE resco_trackso_untdatadtls.unitkey_id = '$dvckey'
                                                                    AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date' AND '$date'
                                                                    ORDER BY resco_trackso_untdatadtls.Trackso_Date DESC LIMIT 1";
                                                                    
                                                                    $fetchlastrecordqry=mysqli_query($con,$fetchlastrecord);
                                                                    $fetchlastrecordsql =mysqli_fetch_all($fetchlastrecordqry,MYSQLI_ASSOC);
                                                                    $count2=count($fetchlastrecordsql);
                                                                                                                        
              
                                                                    
                                                                    $tarrif="SELECT resco_valuation_add.unit_value  FROM `resco_valuation_add`
                                                                    WHERE resco_valuation_add.project_id = '$sitedetails->prjid' 
                                                                    AND resco_valuation_add.subproject_id = '$sitedetails->yid'";
                                                                    $tarrifqry=mysqli_query($con,$tarrif);
                                                                    $tarrifsql =mysqli_fetch_object($tarrifqry);
                                                                
                                    foreach ($fetchlastrecordsql as $fetchlastrecorddata1) {

                                    $objPHPExcel->getActiveSheet() ->setCellValue('F'.$row, $date)
                                                                    ->setCellValue('G'.$row,$dkey)
                                                                    ->setCellValue('H'.$row,$fetchunitdata1['unit'])
                                                                    ->setCellValue('I'.$row,$fetchlastrecorddata1['Daily_Energy'])
                                                                    ->setCellValue('J'.$row,$lossenergy= $maxdailyenergy-$fetchlastrecorddata1['Daily_Energy'])
                                                                    ->setCellValue('K'.$row,$tarrifsql->unit_value)
                                                                    ->setCellValue('L'.$row,$tarrifsql->unit_value * $lossenergy);
                                    
                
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
                                                    ->setCellValue('F5', 'Date')
                                                    ->setCellValue('G5', 'Unit Key')
                                                    ->setCellValue('H5', 'Unit Name')
                                                    ->setCellValue('I5', 'Daily Energy')
                                                    ->setCellValue('J5', 'Loss Energy')
                                                    ->setCellValue('K5', 'Tariff')
                                                    ->setCellValue('L5', 'Expected Amount Losses');
                
                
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

