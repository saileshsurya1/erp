<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
if((isset($_GET['vndr_id'])) && (!isset($_GET['to_dt']))){
$filename="work_value_report".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      $vndr_id = $_GET['vndr_id'];
      $to_date = date('Y-m-d');
      $date2 = date("Y-m-d", strtotime($to_date));

      $sql1="SELECT DISTINCT z.*, x.`pname`, x.`id` as prjid, y.`spname`, y.`pid`, y.`id` as spjid, a.`sub_proj_id`,a.`uniqcode`, a.`id`, a.`total` FROM `prj_vendor` b, `prj_project` x, `prj_subproject` y, `prj_joborder_req` z, `prj_joborder_req_dtls` a WHERE z.`vendor` = '$vndr_id' AND x.`id`=y.`pid` AND y.`id`=a.`sub_proj_id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` GROUP BY z.`job_req_no` ASC ";
      $ftqry=mysqli_query($con,$sql1);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {

                $sumqry = mysqli_query($con,"SELECT SUM(`total`) as total FROM `prj_joborder_req_dtls` WHERE `uniqcode` = '$fetch->uniqval' ");
                $sumfth = mysqli_fetch_object($sumqry);
                if(isset($sumfth->total)){
                $sum = $sumfth->total; 
                }else{
                $sum = '0';
                }

                $workqry = mysqli_query($con,"SELECT SUM(`work_value`) as work FROM `prj_dpr_subwork` WHERE project_name = '$fetch->prjid' AND sub_prj_id = '$fetch->spjid' and jo_no='$fetch->jon'  AND `vendor_name` = '$fetch->vendor'");
                $workfth = mysqli_fetch_object($workqry);
                if(isset($workfth->work)){
                $value = $workfth->work;
                }else{
                $value = '0';
                }

                $pend = ($sum - $value);

                $workper = (($sum - $pend)/$sum)*100;
                $fre = round($workper,2);

                
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->jon)
                                    ->setCellValue('C'.$row,$fetch->pname)
                                    ->setCellValue('D'.$row,$fetch->spname)
                                    ->setCellValue('E'.$row,$sum)
                                    ->setCellValue('F'.$row,$value)
                                    ->setCellValue('G'.$row,$pend)
                                    ->setCellValue('H'.$row,$fre);
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'JOB NO.')
                                  ->setCellValue('C4', 'PROJECT')
                                  ->setCellValue('D4', 'SUB PROJ')
                                  ->setCellValue('E4', 'JOB VALUE')
                                  ->setCellValue('F4', 'WORK VALUE')
                                  ->setCellValue('G4', 'PENDING VALUE')
                                  ->setCellValue('H4', 'WORK %');

  

$vndr_id = $_GET['vndr_id'];
// $date1 = date("Y-m-d", strtotime($from_dt));
// $to_date = date('Y-m-d');
// $date2 = date("Y-m-d", strtotime($to_date));
  if($vndr_id!=""){
  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
  $fetchqwerty=mysqli_fetch_object($sqlqwerty);
  
  }

  if(isset($_GET['vndr_id']))
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Vender Name: ($fetchqwerty->vendor_name)");

  }                       
  }else{
    $vndr_id = $_GET['vndr_id'];
// $date1 = date("Y-m-d", strtotime($from_dt));
// $to_date = date('Y-m-d');
// $date2 = date("Y-m-d", strtotime($to_date));
  if($vndr_id!=""){
  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
  $fetchqwerty=mysqli_fetch_object($sqlqwerty);
  
  }

  if(isset($_GET['vndr_id']))
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Vender Name: ($fetchqwerty->vendor_name)");

  }
  $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show'); 
  }

}

if((isset($_GET['vndr_id'])) && isset($_GET['to_dt'])){
$filename="work_value_report1".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      $vndr_id = $_GET['vndr_id'];
      $from_dt = $_GET['from_dt'];
      $to_dt = $_GET['to_dt'];
      $date1 = date("Y-m-d", strtotime($from_dt));
      $date2 = date("Y-m-d", strtotime($to_dt));

      $sql1="SELECT z.*, x.`pname`, x.`id` as prjid, y.`spname`, y.`pid`, y.`id` as spjid, a.`sub_proj_id`,a.`uniqcode`, a.`id`, a.`total` FROM `prj_vendor` b, `prj_project` x, `prj_subproject` y, `prj_joborder_req` z, `prj_joborder_req_dtls` a WHERE z.`vendor` = '$vndr_id' AND x.`id`=y.`pid` AND y.`id`=a.`sub_proj_id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` AND DATE(z.`jondt`) BETWEEN '$from_dt' AND '$to_dt' GROUP BY z.`job_req_no` ASC ";
      $ftqry = mysqli_query($con,$sql1);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {

                $sumqry = mysqli_query($con,"SELECT SUM(`total`) as total FROM `prj_joborder_req_dtls` WHERE `uniqcode` = '$fetch->uniqval' ");
                $sumfth = mysqli_fetch_object($sumqry);
                if(isset($sumfth->total)){
                $sum = $sumfth->total; 
                }else{
                $sum = '0';
                }

                $workqry = mysqli_query($con,"SELECT SUM(`work_value`) as work FROM `prj_dpr_subwork` WHERE project_name = '$fetch->prjid' AND sub_prj_id = '$fetch->spjid' and jo_no='$fetch->jon'  AND `vendor_name` = '$fetch->vendor'");
                $workfth = mysqli_fetch_object($workqry);
                if(isset($workfth->work)){
                $value = $workfth->work;
                }else{
                $value = '0';
                }

                $pend = ($sum - $value);

                $workper = (($sum - $pend)/$sum)*100;
                $fre = round($workper,2);

                
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->jon)
                                    ->setCellValue('C'.$row,$fetch->pname)
                                    ->setCellValue('D'.$row,$fetch->spname)
                                    ->setCellValue('E'.$row,$sum)
                                    ->setCellValue('F'.$row,$value)
                                    ->setCellValue('G'.$row,$pend)
                                    ->setCellValue('H'.$row,$fre);
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'JOB NO.')
                                  ->setCellValue('C4', 'PROJECT')
                                  ->setCellValue('D4', 'SUB PROJ')
                                  ->setCellValue('E4', 'JOB VALUE')
                                  ->setCellValue('F4', 'WORK VALUE')
                                  ->setCellValue('G4', 'PENDING VALUE')
                                  ->setCellValue('H4', 'WORK %');

  

$vndr_id = $_GET['vndr_id'];
$from_dt = $_GET['from_dt'];
$to_dt = $_GET['to_dt'];
$date1 = date("Y-m-d", strtotime($from_dt));
$date2 = date("Y-m-d", strtotime($to_dt));
  if($vndr_id!=""){
  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
  $fetchqwerty=mysqli_fetch_object($sqlqwerty);
  
  }

  if(isset($_GET['vndr_id'])&& $_GET['vndr_id']!=""&& $_GET['from_dt']!="" && $_GET['to_dt']!="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Vender Name: ($fetchqwerty->vendor_name) From Date:($date1) To Date:($date2)");

  }
  else if($_GET['vndr_id']==""&& $_GET['from_dt']!="" && $_GET['to_dt']!=""){
  $objPHPExcel->getActiveSheet()->setCellValue('A2', "From Date:($date1) To Date:($date2)");
  }                         
  }else{
  $vndr_id = $_GET['vndr_id'];
$from_dt = $_GET['from_dt'];
$to_dt = $_GET['to_dt'];
$date1 = date("Y-m-d", strtotime($from_dt));
$date2 = date("Y-m-d", strtotime($to_dt));
  if($vndr_id!=""){
  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
  $fetchqwerty=mysqli_fetch_object($sqlqwerty);
  
  }

  if(isset($_GET['vndr_id'])&& $_GET['vndr_id']!=""&& $_GET['from_dt']!="" && $_GET['to_dt']!="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Vender Name: ($fetchqwerty->vendor_name) From Date:($date1) To Date:($date2)");

  }
  else if($_GET['vndr_id']==""&& $_GET['from_dt']!="" && $_GET['to_dt']!=""){
  $objPHPExcel->getActiveSheet()->setCellValue('A2', "From Date:($date1) To Date:($date2)");
  }
  $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show');
  }

}



  header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
  header("Content-Disposition: attachment; filename=".$filename);
  header('Cache-control: max-age=0');
   
  
  $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
  $file->save('PHP://output');
exit();
?>

