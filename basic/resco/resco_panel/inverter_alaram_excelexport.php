<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
 ?>
<?php require_once('PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
$filename="Inverter_Alaram_report".date("Y-m-d").".xlsx";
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
                        $site="WHERE site_key='$site_id'";
                    }else $site="WHERE 1=1";
                    
        
                    $sql2="SELECT DISTINCT site_key,site_name FROM resco_tracso_unit $site";
                    $sites=mysqli_query($con,$sql2);
                    $sitedetials =mysqli_fetch_object($sites);
                
                    $sql3="SELECT unit_key,unit_nm FROM resco_tracso_unit WHERE site_key= '$sitedetials->site_key' AND unit_category_name='Inverter'";
                    $units=mysqli_query($con,$sql3);

             
                    while($unitdetail =mysqli_fetch_object($units))
                    {
                      $i++;
                      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                                      ->setCellValue('B'.$row,$sitedetials->site_name)
                                                      ->setCellValue('C'.$row,$sitedetials->site_key)
                                                      ->setCellValue('D'.$row,"INVERTER");
                                                                     
                    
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

                                    $objPHPExcel->getActiveSheet() ->setCellValue('E'.$row,$unitdatadetails->unitkey_id)
                                                                    ->setCellValue('F'.$row,$unitdatadetails->unit_nm)
                                                                    ->setCellValue('G'.$row,$unitdatadetails->Trackso_Date)
                                                                    ->setCellValue('H'.$row,$unitdatadetails->capacity)
                                                                    ->setCellValue('I'.$row,$unitdatadetails->owner)
                                                                    ->setCellValue('J'.$row,$unitdatadetails->Output_Active_Power)
                                                                    ->setCellValue('K'.$row,$unitdatadetails->Fault_Code)
                                                                    ->setCellValue('L'.$row,"")
                                                                    ->setCellValue('M'.$row,"");    
                
                                    $row=$row+1;                                          
                                }
                            }
                      }
                      
                   
                    
                    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(30);

                    $objPHPExcel->getActiveSheet()->setCellValue('A5', 'Sl. No.')
                                                ->setCellValue('B5', 'Site Name')
                                                ->setCellValue('C5', 'Site Key')
                                                ->setCellValue('D5', 'Category')
                                                ->setCellValue('E5', 'UNIT KEY')
                                                ->setCellValue('F5', 'Unit Name')
                                                ->setCellValue('G5', 'Trackso Date')
                                                ->setCellValue('H5', 'Plant Capacity(KWp)')
                                                ->setCellValue('I5', 'Engineer Name')
                                                ->setCellValue('J5', 'Inverter Capacity(KWp)')
                                                ->setCellValue('K5', 'Fault Code')
                                                ->setCellValue('L5', 'Description')
                                                ->setCellValue('M5', 'Troubleshooting');
                
                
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
                $file->save('PHP://output');
                exit();
?>

