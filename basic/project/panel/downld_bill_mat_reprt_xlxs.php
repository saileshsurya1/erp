<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once('function.php');
 ?>
<?php require_once('../PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
$filename="bill_mat".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      if((isset($_GET['type'])) && $_GET['type']==1){
                    
        if(isset($_GET['project_id']) && $_GET['project_id']!=''){
        $project_id=$_GET['project_id'];
        $srch_pct_id="y.project_name='$project_id'";
        }else{
        $srch_pct_id="1=1";   
        }

        if(isset($_GET['sub_prj']) && $_GET['sub_prj']!=''){
        $sub_prj=$_GET['sub_prj'];
        $srch_sub_prj="AND a.id='$sub_prj'";
        }else{
        $srch_sub_prj="AND 1=1";   
        }

        $sql="SELECT x.`project_name` as proj, y.`id`, y.`project_name`, z.`pname`, z.`id` as pid, a.`spname`, a.`id` as spid FROM prj_bill_material x, prj_order y, prj_project z, prj_subproject a WHERE x.`project_name`=y.`id` AND y.`project_name`=z.`id` AND x.`sub_id`=a.`id` AND $srch_pct_id $srch_sub_prj GROUP BY spid";

        $ftqry = mysqli_query($con,$sql);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetobj= mysqli_fetch_object($ftqry)) {
        $mtqr = mysqli_query($con,"SELECT SUM(qty) as sqt FROM `prj_material_info` WHERE `project_id` = '$fetobj->id' AND `sub_id` = '$fetobj->spid'");
        $ftsm = mysqli_fetch_object($mtqr);
        $smqty = $ftsm->sqt;

        $unt = mysqli_query($con,"SELECT SUM(y.`qty`) as tunit FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = '$fetobj->id' AND x.`unique_id` = y.`unique_id`");
        $funt = mysqli_fetch_object($unt);
        $unty = $funt->tunit;

        $ttls = $smqty * $unty;

        $dspq = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dspqr FROM `prj_requisition` x, `prj_dispatch_initial_pr_material` y WHERE x.`project_name` = '$fetobj->id' AND x.`sp_id` = '$fetobj->spid' AND x.`reqno` = y.`pr_no`");
        $ftdsp = mysqli_fetch_object($dspq);
        $ttld = $ftdsp->dspqr;

        $pend = $ttls - $ttld;

        if($ttls != 0){

        $workper = (($ttls - $pend)/$ttls)*100;
        $fre = round($workper,2);
        $dis=round($fre,2);
        }
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                ->setCellValue('B'.$row,$fetobj->pname)
                                ->setCellValue('C'.$row,$fetobj->spname)
                                ->setCellValue('D'.$row,$dis);
                                   

        $i++;
        $row++;
        }
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);

        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                      ->setCellValue('B4', 'PROJECT')
                                      ->setCellValue('C4', 'SUB PROJECT')
                                      ->setCellValue('D4', 'DISPATCHED %');

  
    if(isset($_GET['project_id'])){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
    }
    if(isset($_GET['sub_prj'])){
    $sub_prj = $_GET['sub_prj'];
    }else{
    $sub_prj ="";  
    }

    if($project_id!="" || $sub_prj!=""){
        $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
        if($project_id!=""){
        $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
        $result10 = mysqli_query($con,$p_sql);
        $fetch10=mysqli_fetch_object($result10);
        $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

        }
        if($sub_prj!=""){
        $s_sql="SELECT id,spname FROM prj_subproject where id='$sub_prj'";
        $result11 = mysqli_query($con,$s_sql);
        $fetch11=mysqli_fetch_object($result11);
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"Sub Project Name:($fetch11->spname)");
        }

    }

}
else{
    if(isset($_GET['project_id'])){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
    }
    if(isset($_GET['sub_prj'])){
    $sub_prj = $_GET['sub_prj'];
    }else{
    $sub_prj ="";  
    }

    if($project_id!="" || $sub_prj!=""){
        $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
        if($project_id!=""){
        $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
        $result10 = mysqli_query($con,$p_sql);
        $fetch10=mysqli_fetch_object($result10);
        $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

        }
        if($sub_prj!=""){
        $s_sql="SELECT id,spname FROM prj_subproject where id='$sub_prj'";
        $result11 = mysqli_query($con,$s_sql);
        $fetch11=mysqli_fetch_object($result11);
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"Project Name:($fetch11->spname)");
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

