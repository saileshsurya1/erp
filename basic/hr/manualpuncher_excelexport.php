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
      
                    
                    if(isset($_SESSION['site_id'])){ 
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
                
                      if(!isset($_SESSION['site_id'])){
                        $siteqry="1=1";
                      }else{
                      foreach ($_SESSION['site_id'] as $siteid){
                          $siteqry=$siteqry." OR y.id='".$siteid."'";
                        }
                        $siteqry=ltrim($siteqry,' OR ');
                      }

        
                      $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco'
                      AND x.status = '1' AND y.status = '1'  AND ( $siteqry)";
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
                                           // echo $sitekey;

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
                                                      $countmonthsy=0;
                                                      $countyearsy=0;
                                                      $countmonthcuf=0;
                                                      $countyearcuf=0;
                                                      $countmonthiradiation=0;
                                                      $countyeariradiation=0;
                                                      $countmonenergy=0;
                                                      $countyearenergy=0;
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
                                                        $fetchtimebasedpr="SELECT *  FROM `resco_timebased_pr`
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

                                                           $sy= number_format($fetchtimebasedprqry->sy,2); 

                                                           if($fetchdevicekeyqry->site_key != "") {
                                                          $countmonthsy=$countmonthsy+number_format($fetchtimebasedprqry->month_sy,2);
                                                           if($j == $difference-1){ 
                                                           $monsy= number_format($countmonthsy/$difference,2) ; 
                                                           }else{
                                                          $monsy= '';
                                                          } 
                                                            
                                                          } else{
                                                            $monsy= 0.00;
                                                           } 

                                                           if($fetchdevicekeyqry->site_key != "") {
                                                          $countyearsy=$countyearsy+number_format($fetchtimebasedprqry->year_sy,2);
                                                           if($j == $difference-1){ 
                                                           $yearsy= number_format($countyearsy/$difference,2) ; 
                                                           }else{
                                                            $yearsy= '';
                                                          } 
                                                            
                                                          } else{
                                                            $yearsy=0.00;
                                                           } 

                                                           $cuf= number_format($fetchtimebasedprqry->cuf,2); 
                                                          
                                                           if($fetchdevicekeyqry->site_key != "") {
                                                          $countmonthcuf=$countmonthcuf+number_format($fetchtimebasedprqry->month_cuf,2);
                                                           if($j == $difference-1){ 
                                                           $moncuf= number_format($countmonthcuf/$difference,2) ; 
                                                           }else{
                                                            $moncuf= '';
                                                          } 
                                                            
                                                          } else{
                                                            $moncuf=0.00;
                                                           } 
                                                           if($fetchdevicekeyqry->site_key != "") {
                                                          $countyearcuf=$countyearcuf+number_format($fetchtimebasedprqry->year_cuf,2);
                                                           if($j == $difference-1){ 
                                                           $yearcuf= number_format($countyearcuf/$difference,2) ; 
                                                           }else{
                                                            $yearcuf= '';
                                                          } 
                                                            
                                                          } else{
                                                            $yearcuf=0.00;
                                                           } 
                                                           $oap= number_format($fetchtimebasedprqry->oap,2); 

                                                           $instiradiation= number_format($fetchtimebasedprqry->instant_iradition,2); 
                                                           $dayiradiation =number_format($fetchtimebasedprqry->day_iradition,2); 
                                                           if($fetchdevicekeyqry->site_key != "") {
                                                          $countmonthiradiation=$countmonthiradiation+number_format($fetchtimebasedprqry->month_iradition,2);
                                                           if($j == $difference-1){ 
                                                           $monthiraditaion= number_format($countmonthiradiation/$difference,2) ; 
                                                           }else{
                                                            $monthiraditaion= '';
                                                          } 
                                                            
                                                          } else{
                                                            $monthiraditaion = 0.00;
                                                           } 
                                                           if($fetchdevicekeyqry->site_key != "") {
                                                          $countyeariradiation=$countyeariradiation+number_format($fetchtimebasedprqry->year_iradition,2);
                                                           if($j == $difference-1){ 
                                                           $yearirdiation= number_format($countyeariradiation/$difference,2) ; 
                                                           }else{
                                                            $yearirdiation= '';
                                                          } 
                                                            
                                                          } else{
                                                            $yearirdiation= 0.00;
                                                           } 
                                                           $dayenergy= number_format($fetchtimebasedprqry->day_energy,2); 
                                                           if($fetchdevicekeyqry->site_key != "") {
                                                          $countmonenergy=$countmonenergy+number_format($fetchtimebasedprqry->month_energy,2);
                                                           if($j == $difference-1){ 
                                                           $monenergy= number_format($countmonenergy/$difference,2) ; 
                                                           }else{
                                                            $monenergy= '';
                                                          } 
                                                            
                                                          } else{
                                                            $monenergy=0.00;
                                                           } 
                                                           if($fetchdevicekeyqry->site_key != "") {
                                                          $countyearenergy=$countyearenergy+number_format($fetchtimebasedprqry->year_energy,2);
                                                           if($j == $difference-1){ 
                                                           $yearenergy= number_format($countyearenergy/$difference,2) ; 
                                                           }else{
                                                            $yearenergy= '';
                                                          } 
                                                            
                                                          } else{
                                                            $yearenergy=0.00;
                                                           } 
    
                                                       
                                                      

                                          
                                   
                                    $objPHPExcel->getActiveSheet() ->setCellValue('H'.$row, $date)
                                                                    ->setCellValue('I'.$row,$instant)
                                                                    ->setCellValue('J'.$row,$day)
                                                                    ->setCellValue('K'.$row,$month)
                                                                    ->setCellValue('L'.$row,$year)
                                                                    ->setCellValue('M'.$row,$sy)
                                                                    ->setCellValue('N'.$row,$monsy)
                                                                    ->setCellValue('O'.$row,$yearsy)
                                                                    ->setCellValue('P'.$row,$cuf)
                                                                    ->setCellValue('Q'.$row,$moncuf)
                                                                    ->setCellValue('R'.$row,$yearcuf)
                                                                    ->setCellValue('S'.$row,$oap)
                                                                    ->setCellValue('T'.$row,$instiradiation)
                                                                    ->setCellValue('U'.$row,$dayiradiation)
                                                                    ->setCellValue('V'.$row,$monthiraditaion)
                                                                    ->setCellValue('W'.$row,$yearirdiation)
                                                                    ->setCellValue('X'.$row,$dayenergy)
                                                                    ->setCellValue('Y'.$row,$monenergy)
                                                                    ->setCellValue('Z'.$row,$yearenergy);
                                                                    
                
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
                                                    ->setCellValue('M5', 'S.Y')
                                                    ->setCellValue('N5', 'MONTH S.Y')
                                                    ->setCellValue('O5', 'YEAR S.Y')
                                                    ->setCellValue('P5', 'CUF')
                                                    ->setCellValue('Q5', 'MONTH CUF')
                                                    ->setCellValue('R5', 'YEAR CUF')
                                                    ->setCellValue('S5', 'OAP')
                                                    ->setCellValue('T5', 'INSTANT IRADIATION')
                                                    ->setCellValue('U5', 'DAY IRADIATION')
                                                    ->setCellValue('V5', 'MONTH IRADIATION')
                                                    ->setCellValue('W5', 'YEAR IRADIATION')
                                                    ->setCellValue('X5', 'DAY ENERGY')
                                                    ->setCellValue('Y5', 'MONTH ENERGY')
                                                    ->setCellValue('Z5', 'YEAR ENERGY');
                
                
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

