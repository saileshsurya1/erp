<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once('function.php');
 ?>
<?php require_once('../PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
$filename="vendor_assign_reprt".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      if((isset($_GET['type'])) && $_GET['type']==1){
        $vndr_id = $_GET['vndr_id'];
        $pct_id = $_GET['pct_id'];
        $spct_id = $_GET['spct_id'];

        if(isset($_GET['vndr_id']) && $_GET['vndr_id']!=''){
        $s_vndr_id=$_GET['vndr_id'];
        $srch_vndr_id="x.`vendor_id`='$s_vndr_id'";
        }else{
        $srch_vndr_id="1=1";   
        }

        if(isset($_GET['pct_id']) && $_GET['pct_id']!=''){
        $s_pct_id=$_GET['pct_id'];
        $srch_pct_id="AND e.project_name='$s_pct_id'";
        }else{
        $srch_pct_id="AND 1=1";   
        }

        if(isset($_GET['spct_id']) && $_GET['spct_id']!=''){
        $s_spct_id=$_GET['spct_id'];
        $srch_spct_id="AND x.spj_id='$s_spct_id'";
        }else{
        $srch_spct_id="AND 1=1";   
        }

        $sql1="SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`,z.bms,z.qty,e.project_name FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d,prj_order e WHERE x.project_id = e.id AND $srch_vndr_id AND x.`unique_id`=y.`unique_id` AND z.`habitat`=y.`habitat`AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id` $srch_pct_id $srch_spct_id GROUP BY y.habitat order by x.vendor_jo ";
        $result = mysqli_query($con,$sql1);

      $count=mysqli_num_rows($result);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($result)) {
        $pro = $fetch->project_name; 
        $projnm = getDtls($con,'pname','prj_project','id',$pro);

        $sub_proj = $fetch->spj_id;
        $get_subname = mysqli_query($con,"select * FROM prj_subproject where id='$sub_proj'") or die($con);
        $get_subprj = mysqli_fetch_object($get_subname);
        $sub_name =  $get_subprj->spname;

        $wd = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$fetch->bms' ");
        $sub_bmsname = mysqli_fetch_object($wd);
        $sub_bms_r=$sub_bmsname->sub_bms;  

        $status = $fetch->status;
        if($status=='0'){
            $status_r="CANCEL";
        }
        if($status=='2'){ 
            $status_r="CLOSE";
        } 

        if($status=='1'){

        $workqry = mysqli_query($con,"SELECT *  FROM `prj_dpr_subwork` WHERE project_name = '$pro' AND sub_prj_id = '$sub_proj' AND sub_work = '$fetch->bms' AND vendor_name = '$vndr_id' AND `habitat`= '$fetch->habitat' and did='$fetch->did' and bid='$fetch->bid' and gid='$fetch->gid'and vid='$fetch->vid' and work_percent=100"); 

        $get_data = mysqli_num_rows($workqry);

        if($get_data>0){
            $status_r="COMPLETED";
        }else{
            $status_r="PROGRESS";
        }
        }  
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->vendor_jo)
                                    ->setCellValue('C'.$row,$projnm)
                                    ->setCellValue('D'.$row,$sub_name)
                                    ->setCellValue('E'.$row,$fetch->distname)
                                    ->setCellValue('F'.$row,$fetch->blockname)
                                    ->setCellValue('G'.$row,$fetch->gpname)
                                    ->setCellValue('H'.$row,$fetch->villagename)
                                    ->setCellValue('I'.$row,$fetch->habitat)
                                    ->setCellValue('J'.$row,$sub_bms_r)
                                    ->setCellValue('K'.$row,$fetch->qty)
                                    ->setCellValue('L'.$row,$status_r);
                                   

      $i++;
      $row++;
    }
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'JOB NO.')
                                  ->setCellValue('C4', 'PROJECT')
                                  ->setCellValue('D4', 'SUB PROJECT')
                                  ->setCellValue('E4', 'DIST')
                                  ->setCellValue('F4', 'BLOCK')
                                  ->setCellValue('G4', 'GP')
                                  ->setCellValue('H4', 'VILLAGE')
                                  ->setCellValue('I4', 'HABITAT')
                                  ->setCellValue('J4', 'BM')
                                  ->setCellValue('K4', 'UNIT')
                                  ->setCellValue('L4', 'STATUS');

  

$vndr_id = $_GET['vndr_id'];
$pct_id = $_GET['pct_id'];
$spct_id = $_GET['spct_id'];
if($vndr_id!="" || $pct_id!="" || $spct_id!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of");
    if($vndr_id!=""){
        $result9 = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
        $fetch9=mysqli_fetch_object($result9);
        $objPHPExcel->getActiveSheet()->setCellValue('C2', "Vendor Name: ($fetch9->vendor_name)");
    }

    if($pct_id!=""){
        $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$pct_id'");
        $fetch10=mysqli_fetch_object($result10);

        $objPHPExcel->getActiveSheet()->setCellValue('A3', "Project Name: ($fetch10->pname)");
    }

    if($spct_id!=""){
        $result11 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$spct_id'");
        $fetch11=mysqli_fetch_object($result11);

        $objPHPExcel->getActiveSheet()->setCellValue('D3', "Sub Project Name: ($fetch11->spname)");
    }
}
}
else{
$vndr_id = $_GET['vndr_id'];
$pct_id = $_GET['pct_id'];
$spct_id = $_GET['spct_id'];
if($_GET['vndr_id']!="" || $_GET['pct_id']!="" || $_GET['spct_id']!=""){
    //echo "hii";
    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of");
    if($vndr_id!=""){
        $result9 = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
        $fetch9=mysqli_fetch_object($result9);
        $objPHPExcel->getActiveSheet()->setCellValue('C2', "Vendor Name: ($fetch9->vendor_name)");
    }

    if($pct_id!=""){
        $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$pct_id'");
        $fetch10=mysqli_fetch_object($result10);

        $objPHPExcel->getActiveSheet()->setCellValue('A3', "Project Name: ($fetch10->pname)");
    }

    if($spct_id!=""){
        $result11 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$spct_id'");
        $fetch11=mysqli_fetch_object($result11);

        $objPHPExcel->getActiveSheet()->setCellValue('D3', "Sub Project Name: ($fetch11->spname)");
    }
}
$objPHPExcel->getActiveSheet()->setCellValue('A4', 'No data to show');
}

}

if((isset($_GET['type'])) && $_GET['type']==2){
        $vndr_id = $_GET['vndr_id'];
        $pct_id = $_GET['pct_id'];
        $spct_id = $_GET['spct_id'];

        if(isset($_GET['vndr_id']) && $_GET['vndr_id']!=''){
        $s_vndr_id=$_GET['vndr_id'];
        $srch_vndr_id="x.`vendor_id`='$s_vndr_id'";
        }else{
        $srch_vndr_id="1=1";   
        }

        if(isset($_GET['pct_id']) && $_GET['pct_id']!=''){
        $s_pct_id=$_GET['pct_id'];
        $srch_pct_id="AND e.project_name='$s_pct_id'";
        }else{
        $srch_pct_id="AND 1=1";   
        }

        if(isset($_GET['spct_id']) && $_GET['spct_id']!=''){
        $s_spct_id=$_GET['spct_id'];
        $srch_spct_id="AND x.spj_id='$s_spct_id'";
        }else{
        $srch_spct_id="AND 1=1";   
        }

        $sql1="SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`,z.bms,z.qty,e.project_name FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d,prj_order e WHERE x.project_id = e.id AND $srch_vndr_id AND x.`unique_id`=y.`unique_id` AND z.`habitat`=y.`habitat`AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id` AND x.status='2' $srch_pct_id $srch_spct_id GROUP BY y.habitat order by x.vendor_jo ";
        $result = mysqli_query($con,$sql1);

      $count=mysqli_num_rows($result);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($result)) {
        $pro = $fetch->project_name; 
        $projnm = getDtls($con,'pname','prj_project','id',$pro);

        $sub_proj = $fetch->spj_id;
        $get_subname = mysqli_query($con,"select * FROM prj_subproject where id='$sub_proj'") or die($con);
        $get_subprj = mysqli_fetch_object($get_subname);
        $sub_name =  $get_subprj->spname;

        $wd = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$fetch->bms' ");
        $sub_bmsname = mysqli_fetch_object($wd);
        $sub_bms_r=$sub_bmsname->sub_bms;  

        $status = $fetch->status;
        if($status=='0'){
            $status_r="CANCEL";
        }
        if($status=='2'){ 
            $status_r="CLOSE";
        } 

        if($status=='1'){

        $workqry = mysqli_query($con,"SELECT *  FROM `prj_dpr_subwork` WHERE project_name = '$pro' AND sub_prj_id = '$sub_proj' AND sub_work = '$fetch->bms' AND vendor_name = '$vndr_id' AND `habitat`= '$fetch->habitat' and did='$fetch->did' and bid='$fetch->bid' and gid='$fetch->gid'and vid='$fetch->vid' and work_percent=100"); 

        $get_data = mysqli_num_rows($workqry);

        if($get_data>0){
            $status_r="COMPLETED";
        }else{
            $status_r="PROGRESS";
        }
        }  
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->vendor_jo)
                                    ->setCellValue('C'.$row,$projnm)
                                    ->setCellValue('D'.$row,$sub_name)
                                    ->setCellValue('E'.$row,$fetch->distname)
                                    ->setCellValue('F'.$row,$fetch->blockname)
                                    ->setCellValue('G'.$row,$fetch->gpname)
                                    ->setCellValue('H'.$row,$fetch->villagename)
                                    ->setCellValue('I'.$row,$fetch->habitat)
                                    ->setCellValue('J'.$row,$sub_bms_r)
                                    ->setCellValue('K'.$row,$fetch->qty)
                                    ->setCellValue('L'.$row,$status_r);
                                   

      $i++;
      $row++;
    }
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'JOB NO.')
                                  ->setCellValue('C4', 'PROJECT')
                                  ->setCellValue('D4', 'SUB PROJECT')
                                  ->setCellValue('E4', 'DIST')
                                  ->setCellValue('F4', 'BLOCK')
                                  ->setCellValue('G4', 'GP')
                                  ->setCellValue('H4', 'VILLAGE')
                                  ->setCellValue('I4', 'HABITAT')
                                  ->setCellValue('J4', 'BM')
                                  ->setCellValue('K4', 'UNIT')
                                  ->setCellValue('L4', 'STATUS');

  

$vndr_id = $_GET['vndr_id'];
$pct_id = $_GET['pct_id'];
$spct_id = $_GET['spct_id'];
if($_GET['vndr_id']!="" || $_GET['pct_id']!="" || $_GET['spct_id']!=""){
    echo "hii";
    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of");
    if($vndr_id!=""){
        $result9 = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
        $fetch9=mysqli_fetch_object($result9);
        $objPHPExcel->getActiveSheet()->setCellValue('C2', "Vendor Name: ($fetch9->vendor_name)");
    }

    if($pct_id!=""){
        $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$pct_id'");
        $fetch10=mysqli_fetch_object($result10);

        $objPHPExcel->getActiveSheet()->setCellValue('A3', "Project Name: ($fetch10->pname)");
    }

    if($spct_id!=""){
        $result11 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$spct_id'");
        $fetch11=mysqli_fetch_object($result11);

        $objPHPExcel->getActiveSheet()->setCellValue('D3', "Sub Project Name: ($fetch11->spname)");
    }
}
}
else{
$vndr_id = $_GET['vndr_id'];
$pct_id = $_GET['pct_id'];
$spct_id = $_GET['spct_id'];
if($_GET['vndr_id']!="" || $_GET['pct_id']!="" || $_GET['spct_id']!=""){
    //echo "hii";
    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of");
    if($vndr_id!=""){
        $result9 = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
        $fetch9=mysqli_fetch_object($result9);
        $objPHPExcel->getActiveSheet()->setCellValue('C2', "Vendor Name: ($fetch9->vendor_name)");
    }

    if($pct_id!=""){
        $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$pct_id'");
        $fetch10=mysqli_fetch_object($result10);

        $objPHPExcel->getActiveSheet()->setCellValue('A3', "Project Name: ($fetch10->pname)");
    }

    if($spct_id!=""){
        $result11 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$spct_id'");
        $fetch11=mysqli_fetch_object($result11);

        $objPHPExcel->getActiveSheet()->setCellValue('D3', "Sub Project Name: ($fetch11->spname)");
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

