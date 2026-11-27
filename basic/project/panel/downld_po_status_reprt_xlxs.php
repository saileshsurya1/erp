<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once('function.php');
 ?>
<?php require_once('../PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
$filename="po_status".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      if((isset($_GET['type'])) && $_GET['type']==1){
        
       if(isset($_GET['project_id']) && $_GET['project_id']!=''){
        $project_id=$_GET['project_id'];
        $srch_pct_id="x.prj_id='$project_id'";
        }else{
        $srch_pct_id="1=1";   
        }
        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
        $date1=$_GET['date1'];
        $date2=$_GET['date2'];
        $dtstmt="AND DATE(x.created_on) BETWEEN '$date1' AND '$date2'";
        }else{
        $dtstmt="AND 1=1";
        }
        $sql="SELECT x.po_no, x.created_on, x.prj_id, y.*, z.material_name as mat, a.pname FROM prj_po_order x, prj_dispatch_initial_po_material y, prj_material z, prj_project a WHERE x.po_no=y.po_no AND y.modl_id=z.id AND x.prj_id=a.id AND $srch_pct_id $dtstmt GROUP BY x.po_no ORDER BY x.po_no asc";

        $result = mysqli_query($con,$sql);

      $count=mysqli_num_rows($result);
      if($count>0){
      $row=6;
      $i = 1;
      while($nwobj = mysqli_fetch_object($result)) {
            $qrt1 = mysqli_query($con,"SELECT SUM(ordr_qty) as ttl_ordr FROM prj_dispatch_initial_po_material WHERE po_no = '$nwobj->po_no' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(dispatched_qty) as ttl_disp FROM prj_dispatch_initial_po_material WHERE po_no = '$nwobj->po_no'");
            $ftc1 = mysqli_fetch_object($qrt2);
            if(isset($_GET['status']) && $_GET['status']!="" && $_GET['status']!=4){
            if($_GET['status']==1){
            $srch_status=$ftc1->ttl_disp>=$ftc2->ttl_ordr;
            }
            if($_GET['status']==2){
            $srch_status=$ftc1->ttl_disp<$ftc2->ttl_ordr && $ftc1->ttl_disp!=0;
            }
            if($_GET['status']==3){
            $srch_status=$ftc1->ttl_disp==0;
            }
            }else{
            $srch_status="1=1";   
            }
            if($srch_status){
            $qry3 = mysqli_query($con,"SELECT x.created_on FROM prj_dispatch x, prj_dispatch_initial_po_material y WHERE y.po_no = '$nwobj->po_no' AND x.`unique_id` = y.`unique_id` ORDER BY x.created_on DESC LIMIT 1 ");
            $ftc3 = mysqli_fetch_object($qry3);

            if(isset($ftc3->created_on)){$created_on = $ftc3->created_on;}else{$created_on = '';}

            if(isset($nwobj->created_on) && isset($ftc3->created_on)){
            $start_dte = strtotime($nwobj->created_on);
            $end_dte = strtotime($ftc3->created_on);
            $sec = $end_dte-$start_dte;
            $res = ceil($sec/86400);
            
                $days = $res." days";
            }else{
                $start_dte = strtotime($nwobj->created_on);
                $enddate=date('Y-m-d H:i:s');
                $end_dte = strtotime($enddate);
                $sec = $end_dte-$start_dte;
                $res = ceil($sec/86400);
                    $days = $res." days";
                //echo '';
            }

            if($ftc1->ttl_disp>=$ftc2->ttl_ordr){
            $sts = "Completed"; 
            }elseif($ftc1->ttl_disp<$ftc2->ttl_ordr && $ftc1->ttl_disp!=0){
            $sts = "Progress"; 
            } elseif($ftc1->ttl_disp==0) { 
            $sts = "Pending"; 
            }
                
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$nwobj->po_no)
                                    ->setCellValue('C'.$row,$nwobj->created_on)
                                    ->setCellValue('D'.$row,$nwobj->pname)
                                    ->setCellValue('E'.$row,$created_on)
                                    ->setCellValue('F'.$row,$days)
                                    ->setCellValue('G'.$row,$sts);
                                   

          $i++;
          $row++;
        }
        }
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);

        $objPHPExcel->getActiveSheet()->setCellValue('A5', 'S/N')
                                      ->setCellValue('B5', 'PO No')
                                      ->setCellValue('C5', 'Date')
                                      ->setCellValue('D5', 'Project')
                                      ->setCellValue('E5', 'Complete Date')
                                      ->setCellValue('F5', 'Ageing')
                                      ->setCellValue('G5', 'Status');

  
    if(isset($_GET['project_id'])){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
    }
    if(isset($_GET['date1'])){
    $date_1 = $_GET['date1'];
    }else{
    $date_1 ="";  
    }
    if(isset($_GET['date2'])){
    $date_2 = $_GET['date2'];
    }else{
    $date_2 ="";  
    }
    if(isset($_GET['status'])){
    $status = $_GET['status'];
    }else{
    $status ="";  
    }

    if($project_id!="" || $date_1!="" || $date_2!="" || $status!=""){
        $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
        if($project_id!=""){
        $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
        $result10 = mysqli_query($con,$p_sql);
        $fetch10=mysqli_fetch_object($result10);
        $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

        }
        if($date_1!="" && $date_2!=""){
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"Start Date:($date_1) To Date:($date_2)");
        }
        if($status!="" && $date_1!="" && $date_2!=""){
            if($status==1){
            $objPHPExcel->getActiveSheet()->setCellValue('A4',"Status:(Completed)");
            }
            if($status==2){
            $objPHPExcel->getActiveSheet()->setCellValue('A4',"Status:(Progress)");
            }
            if($status==3){
            $objPHPExcel->getActiveSheet()->setCellValue('A4',"Status:(Pending)");
            }
        }elseif($date_1=="" || $date_2==""){
            if($status==1){
            $objPHPExcel->getActiveSheet()->setCellValue('A3',"Status:(Completed)");
            }
            if($status==2){
            $objPHPExcel->getActiveSheet()->setCellValue('A3',"Status:(Progress)");
            }
            if($status==3){
            $objPHPExcel->getActiveSheet()->setCellValue('A3',"Status:(Pending)");
            } 
        }

    }

}
else{
    if(isset($_GET['project_id'])){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
    }
    if(isset($_GET['date1'])){
    $date_1 = $_GET['date1'];
    }else{
    $date_1 ="";  
    }
    if(isset($_GET['date2'])){
    $date_2 = $_GET['date2'];
    }else{
    $date_2 ="";  
    }
    if(isset($_GET['status'])){
    $status = $_GET['status'];
    }else{
    $status ="";  
    }

    if($project_id!=""){
            $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
            $result10 = mysqli_query($con,$p_sql);
            $fetch10=mysqli_fetch_object($result10);
    }

    if($project_id!="" || $date_1!="" || $date_2!="" || $status!=""){
        $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
        if($project_id!=""){
        $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
        $result10 = mysqli_query($con,$p_sql);
        $fetch10=mysqli_fetch_object($result10);
        $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

        }
        if($date_1!="" && $date_2!=""){
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"Start Date:($date_1) To Date:($date_2)");
        }
        if($status!="" && $date_1!="" && $date_2!=""){
            if($status==1){
            $objPHPExcel->getActiveSheet()->setCellValue('A4',"Status:(Completed)");
            }
            if($status==2){
            $objPHPExcel->getActiveSheet()->setCellValue('A4',"Status:(Progress)");
            }
            if($status==3){
            $objPHPExcel->getActiveSheet()->setCellValue('A4',"Status:(Pending)");
            }
        }elseif($date_1=="" || $date_2==""){
            if($status==1){
            $objPHPExcel->getActiveSheet()->setCellValue('A3',"Status:(Completed)");
            }
            if($status==2){
            $objPHPExcel->getActiveSheet()->setCellValue('A3',"Status:(Progress)");
            }
            if($status==3){
            $objPHPExcel->getActiveSheet()->setCellValue('A3',"Status:(Pending)");
            } 
        }

    }

$objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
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

