<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
 ?>
<?php require_once('PHPExcel/Classes/PHPExcel.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);
ob_start();
?>
<?php
$objPHPExcel= new PHPExcel();
$filename="Time_Based_Pr_report".date("Y-m-d").".xlsx";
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
                                                      ->setCellValue('E'.$row, $invertercapacityqry->total_capacity)
                                                      ->setCellValue('F'.$row,"")
                                                      ->setCellValue('G'.$row,"");
                    
                                                                     
                                                      $from_date=date_create($date1);
                                                      $to_date=date_create($date2);
                                                      $sumofsumofdaypr=0;
                                                      $diff=date_diff($from_date,$to_date);
                                                      $diffcal= $diff->format("%a");
                                                      $difference=$diffcal+1;
                                                      $countmonth=0;
                                                      $countyear=0;
                                                      $countsy=0;
                                                      $countcuf=0;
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
                                                        $fetchtimebasedpr="SELECT instantpr,daypr,monthpr,yearpr,sy,cuf  FROM `resco_timebased_pr`
                                                        WHERE site_key = '$fetchdevicekeyqry->site_key'
                                                        AND DATE(Trackso_Date) BETWEEN '$date' AND '$date'
                                                        ORDER BY Trackso_Date DESC LIMIT 1";
                                                        $fetchtimebasedprsql=mysqli_query($con,$fetchtimebasedpr);
                                                        $fetchtimebasedprqry =mysqli_fetch_object($fetchtimebasedprsql);

                                                        $date= $date; 
                                                  
                                                        if($fetchdevicekeyqry->site_key != ""){
                                                          $instant= number_format($fetchtimebasedprqry->instantpr,2); 
                                                        }else{
                                                          $instant= "0.00";
                                                        }
                                                   
                                                        if($fetchdevicekeyqry->site_key != ""){
                                                          $day= number_format($fetchtimebasedprqry->daypr,2);
                                                        }else{
                                                          $day= "0.00";
                                                        }
                                                    
                                      
                                                        if($fetchdevicekeyqry->site_key != ""){
                                                          $countmonth =  $countmonth + number_format($fetchtimebasedprqry->monthpr,2) ;
                                                          
                                                        if($j == $difference-1){ 
                                                        
                                                           $month=  $countmonth ;
                                                         
                                                         }else{
                                                          $month= '';
                                                        } 
                                                     
                                                        } else{ 
                                                          $month= "0.00";
                                                         } 
                                                        if($fetchdevicekeyqry->site_key != "") {
                                                        $countyear=$countyear+number_format($fetchtimebasedprqry->yearpr,2);
                                                        if($j == $difference-1){ 
                                                        $year= $countyear;
                                                        }else{
                                                          $year= '';
                                                        } 
                                                      
                                                         }else{
                                                          $year= "0.00";
                                                         } 
    
                                                       if($fetchdevicekeyqry->site_key != "") {
                                                        $countsy=$countsy+number_format($fetchtimebasedprqry->sy,2);
                                                         if($j == $difference-1){ 
                                                        $sysum= $countsy;
                                                        }else{
                                                          $sysum= '';
                                                        } 
                                                    
                                                        } else{
                                                          $sysum="0.00";
                                                        } 
                                                        if($fetchdevicekeyqry->site_key != "") {
                                                        $countcuf=$countcuf+number_format($fetchtimebasedprqry->cuf,2);
                                                      if($j == $difference-1){ 
                                                        $cufsum= $countcuf;
                                                       }else{
                                                        $cufsum= '';
                                                        } 
                                                         
                                                        } else{
                                                          $cufsum="0.00";
                                                          } 
    
                                                       
                                                      

                                          
                                   
                                    $objPHPExcel->getActiveSheet() ->setCellValue('H'.$row, $date)
                                                                    ->setCellValue('I'.$row,$instant)
                                                                    ->setCellValue('J'.$row,$day)
                                                                    ->setCellValue('K'.$row,$month)
                                                                    ->setCellValue('L'.$row,$year)
                                                                    ->setCellValue('M'.$row,$sysum)
                                                                    ->setCellValue('N'.$row,$cufsum);
                
                                    $row=$row+1;    
                                                                          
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
                                                    ->setCellValue('F5', 'State')
                                                    ->setCellValue('G5', 'City')
                                                    ->setCellValue('H5', 'Date')
                                                    ->setCellValue('I5', 'INSTANT P.R')
                                                    ->setCellValue('J5', 'Day P.R')
                                                    ->setCellValue('K5', 'Month P.R')
                                                    ->setCellValue('L5', 'Year P.R')
                                                    ->setCellValue('M5', 'Year P.R')
                                                    ->setCellValue('N5', 'Year P.R');
                
                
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

