<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once('function.php');
 ?>
<?php require_once('../PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
$filename="village_assign_reprt".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      if((isset($_GET['type'])) && $_GET['type']==1){
        
       if(isset($_GET['project']) && $_GET['project']!=''){
        $project=$_GET['project'];
        $srch_pct_id="z.project_name='$project'";
        }else{
        $srch_pct_id="AND 1=1";   
        }

        if(isset($_GET['subproj']) && $_GET['subproj']!=''){
        $subproj=$_GET['subproj'];
        $srch_spct_id="AND y.sp_name='$subproj'";
        }else{
        $srch_spct_id="AND 1=1";   
        }
        if(isset($_GET['bm']) && $_GET['bm']!=''){
        $bm=$_GET['bm'];
        $srch_bms="AND f.bms='$bm'";
        }else{
        $srch_bms="AND 1=1";   
        }

        $sql1="SELECT x.*, a.`distname`, b.`blockname`, c.`gpname`, f.bms,f.qty as assigqty,g.sub_bms,d.`villagename`,z.id FROM prj_order_add x, prj_order_details y, prj_order z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d ,prj_vendor_assign e,prj_vndr_bms_assign f,prj_sub_bms g WHERE $srch_pct_id $srch_spct_id AND x.`unique_id`=y.`unique_id` AND y.`unique_id`=z.`unique_id` AND a.`id`=x.`did` AND b.`id`=x.`bid` AND c.`id`=x.`gid` AND  d.`id`=x.`vid` AND e.project_id = z.id AND e.`unique_id`=f.`unique_id` AND f.bms=g.id  AND x.`habitatname`=f.`habitat` $srch_bms group by x.`habitatname`,f.bms ";
        $ftqry = mysqli_query($con,$sql1);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {
        $sql_work_qty = mysqli_query($con,"SELECT a.*  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$fetch->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` =  '$project' "); 
        if(mysqli_num_rows($sql_work_qty)>0)
        {
        $sql_work_qty = mysqli_query($con,"SELECT SUM(a.vendor_qty) as total_vendor_qty  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$fetch->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` = '$project' "); 

        $row_work_qty=mysqli_fetch_object($sql_work_qty);
        $work_qty=$row_work_qty->total_vendor_qty;
        }
        else
        {
        $work_qty=1;
        }
        $qty = $get_val->qty;
        $unit = $work_qty*$qty;

        $pend = $unit - $fetch->assigqty;
        
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->distname)
                                    ->setCellValue('C'.$row,$fetch->blockname)
                                    ->setCellValue('D'.$row,$fetch->gpname)
                                    ->setCellValue('E'.$row,$fetch->habitatname)
                                    ->setCellValue('F'.$row,$fetch->sub_bms)
                                    ->setCellValue('G'.$row,$unit)
                                    ->setCellValue('H'.$row,$fetch->$assigqty)
                                    ->setCellValue('I'.$row,$pend);
                                   

      $i++;
      $row++;
    }
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                  ->setCellValue('B4', 'DIST')
                                  ->setCellValue('C4', 'BLOCK')
                                  ->setCellValue('D4', 'GP')
                                  ->setCellValue('E4', 'HABITAT')
                                  ->setCellValue('F4', 'BM')
                                  ->setCellValue('G4', 'UNIT')
                                  ->setCellValue('H4', 'ASSIGNED')
                                  ->setCellValue('I4', 'PENDING');

  

$project = $_GET['project'];
$subproj = $_GET['subproj'];
$bm = $_GET['bm'];
if($project!="" || $subproj!="" || $bm!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of");
    if($project!=""){
        $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$project' AND status='1'");
        $fetch10=mysqli_fetch_object($result10);
        $objPHPExcel->getActiveSheet()->setCellValue('C2', "Project Name: ($fetch10->pname)");
    }

    if($subproj!=""){
        $result11 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$subproj' AND status='1'");
        $fetch11=mysqli_fetch_object($result11);

        $objPHPExcel->getActiveSheet()->setCellValue('A3', "Sub Project Name: ($fetch11->spname)");
    }

    if($bm!=""){
        $result12 = mysqli_query($con,"SELECT * FROM prj_sub_bms WHERE id = '$bm' AND bms_type = 'Work'");
        $fetch12=mysqli_fetch_object($result12);

        $objPHPExcel->getActiveSheet()->setCellValue('G3', "BM : ($fetch12->sub_bms)");
    }
}
}
else{
$project = $_GET['project'];
$subproj = $_GET['subproj'];
$bm = $_GET['bm'];
if($project!="" || $subproj!="" || $bm!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of");
    if($project!=""){
        $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$project' AND status='1'");
        $fetch10=mysqli_fetch_object($result10);
        $objPHPExcel->getActiveSheet()->setCellValue('C2', "Project Name: ($fetch10->pname)");
    }

    if($subproj!=""){
        $result11 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$subproj' AND status='1'");
        $fetch11=mysqli_fetch_object($result11);

        $objPHPExcel->getActiveSheet()->setCellValue('A3', "Sub Project Name: ($fetch11->spname)");
    }

    if($bm!=""){
        $result12 = mysqli_query($con,"SELECT * FROM prj_sub_bms WHERE id = '$bm' AND bms_type = 'Work'");
        $fetch12=mysqli_fetch_object($result12);

        $objPHPExcel->getActiveSheet()->setCellValue('G3', "BM : ($fetch12->sub_bms)");
    }
}
$objPHPExcel->getActiveSheet()->setCellValue('A4', 'No data to show');
}

}

if((isset($_GET['type'])) && $_GET['type']==2){
        if(isset($_GET['project']) && $_GET['project']!=''){
        $project=$_GET['project'];
        $srch_pct_id="z.project_name='$project'";
        }else{
        $srch_pct_id="AND 1=1";   
        }

        if(isset($_GET['subproj']) && $_GET['subproj']!=''){
        $subproj=$_GET['subproj'];
        $srch_spct_id="AND y.sp_name='$subproj'";
        }else{
        $srch_spct_id="AND 1=1";   
        }
        if(isset($_GET['bm']) && $_GET['bm']!=''){
        $bm=$_GET['bm'];
        $srch_bms="AND f.bms='$bm'";
        }else{
        $srch_bms="AND 1=1";   
        }

        $sql1="SELECT x.*, a.`distname`, b.`blockname`, c.`gpname`, f.bms,f.qty as assigqty,g.sub_bms,d.`villagename`,z.id FROM prj_order_add x, prj_order_details y, prj_order z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d ,prj_vendor_assign e,prj_vndr_bms_assign f,prj_sub_bms g WHERE $srch_pct_id $srch_spct_id AND x.`unique_id`=y.`unique_id` AND y.`unique_id`=z.`unique_id` AND a.`id`=x.`did` AND b.`id`=x.`bid` AND c.`id`=x.`gid` AND  d.`id`=x.`vid` AND e.project_id = z.id AND e.`unique_id`=f.`unique_id` AND f.bms=g.id  AND x.`habitatname`=f.`habitat` $srch_bms  group by x.`habitatname`,f.bms ";
        $result = mysqli_query($con,$sql1);

      $count=mysqli_num_rows($result);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($result)) {
        $sql_work_qty = mysqli_query($con,"SELECT a.*  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$fetch->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` =  '$project' "); 
        if(mysqli_num_rows($sql_work_qty)>0)
        {
        $sql_work_qty = mysqli_query($con,"SELECT SUM(a.vendor_qty) as total_vendor_qty  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$fetch->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` = '$project' "); 

        $row_work_qty=mysqli_fetch_object($sql_work_qty);
        $work_qty=$row_work_qty->total_vendor_qty;
        }
        else
        {
        $work_qty=1;
        }
        $qty = $fetch->qty;
        $unit = $work_qty*$qty;
        $pend = $unit - $fetch->assigqty;
        if($pend>0)
        {
        $sql_work_qty = mysqli_query($con,"SELECT a.*  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$fetch->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` =  '$project' "); 
        if(mysqli_num_rows($sql_work_qty)>0)
        {
        $sql_work_qty = mysqli_query($con,"SELECT SUM(a.vendor_qty) as total_vendor_qty  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$fetch->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` = '$project' "); 

        $row_work_qty=mysqli_fetch_object($sql_work_qty);
        $work_qty=$row_work_qty->total_vendor_qty;
        }
        else
        {
        $work_qty=1;
        }
        $qty = $get_val->qty;
        $unit = $work_qty*$qty;

        $pend = $unit - $fetch->assigqty;  
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->distname)
                                    ->setCellValue('C'.$row,$fetch->blockname)
                                    ->setCellValue('D'.$row,$fetch->gpname)
                                    ->setCellValue('E'.$row,$fetch->habitatname)
                                    ->setCellValue('F'.$row,$fetch->sub_bms)
                                    ->setCellValue('G'.$row,$unit)
                                    ->setCellValue('H'.$row,$fetch->$assigqty)
                                    ->setCellValue('I'.$row,$pend);
                                   

      $i++;
      $row++;
    }
    }
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                  ->setCellValue('B4', 'DIST')
                                  ->setCellValue('C4', 'BLOCK')
                                  ->setCellValue('D4', 'GP')
                                  ->setCellValue('E4', 'HABITAT')
                                  ->setCellValue('F4', 'BM')
                                  ->setCellValue('G4', 'UNIT')
                                  ->setCellValue('H4', 'ASSIGNED')
                                  ->setCellValue('I4', 'PENDING');

  

$project = $_GET['project'];
$subproj = $_GET['subproj'];
$bm = $_GET['bm'];
$pend = $_GET['pend'];
if($project!="" || $subproj!="" || $bm!="" || $pend!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of");
    if($project!=""){
        $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$project' AND status='1'");
        $fetch10=mysqli_fetch_object($result10);
        $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name: ($fetch10->pname)");
    }

    if($subproj!=""){
        $result11 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$subproj' AND status='1'");
        $fetch11=mysqli_fetch_object($result11);

        $objPHPExcel->getActiveSheet()->setCellValue('E2', "Sub Project Name: ($fetch11->spname)");
    }

    if($bm!=""){
        $result12 = mysqli_query($con,"SELECT * FROM prj_sub_bms WHERE id = '$bm' AND bms_type = 'Work'");
        $fetch12=mysqli_fetch_object($result12);

        $objPHPExcel->getActiveSheet()->setCellValue('A3', "BM : ($fetch12->sub_bms)");
    }

    if($pend!=""){

        $objPHPExcel->getActiveSheet()->setCellValue('E3', "Option: Pending");
    }
}
}
else{
$project = $_GET['project'];
$subproj = $_GET['subproj'];
$bm = $_GET['bm'];
$pend = $_GET['pend'];
if($project!="" || $subproj!="" || $bm!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of");
    if($project!=""){
        $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$project' AND status='1'");
        $fetch10=mysqli_fetch_object($result10);
        $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name: ($fetch10->pname)");
    }

    if($subproj!=""){
        $result11 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$subproj' AND status='1'");
        $fetch11=mysqli_fetch_object($result11);

        $objPHPExcel->getActiveSheet()->setCellValue('E2', "Sub Project Name: ($fetch11->spname)");
    }

    if($bm!=""){
        $result12 = mysqli_query($con,"SELECT * FROM prj_sub_bms WHERE id = '$bm' AND bms_type = 'Work'");
        $fetch12=mysqli_fetch_object($result12);

        $objPHPExcel->getActiveSheet()->setCellValue('A3', "BM : ($fetch12->sub_bms)");
    }

    if($pend!=""){

        $objPHPExcel->getActiveSheet()->setCellValue('E3', "Option: Pending");
    }
}
$objPHPExcel->getActiveSheet()->setCellValue('A4', 'No data to show');
}

}

//exit;


  header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
  header("Content-Disposition: attachment; filename=".$filename);
  header('Cache-control: max-age=0');
   
  
  $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
  $file->save('PHP://output');
exit();
?>

