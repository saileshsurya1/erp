<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
//require_once('function.php');
 ?>
<?php require_once('../../project/PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
$filename="qoutation_report".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      if((isset($_GET['type'])) && $_GET['type']==1){
                    
        if(isset($_GET['project_id']) && $_GET['project_id']!=''){
        $project_id=$_GET['project_id'];
        $srch_pct_id="x.prj_id='$project_id'";
        }else{
        $srch_pct_id="1=1";   
        }

        if(isset($_GET['supl_name']) && $_GET['supl_name']!=''){
        $supl_name=$_GET['supl_name'];
        $srch_supl_name="AND x.suplr_name_id='$supl_name'";
        }else{
        $srch_supl_name="AND 1=1";   
        }

        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
        //echo "hii";exit;
        $date1=$_GET['date1'];
        $date2=$_GET['date2'];
        $dtstmt="AND DATE(x.created_on) BETWEEN '$date1' AND '$date2'";
        }else{
        $dtstmt="AND 1=1";
        }

        $sql="SELECT DISTINCT(x.`unique_id`),x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '0' AND $srch_pct_id $srch_supl_name $dtstmt GROUP BY x.`unique_id` ORDER BY x.`id` DESC";

        $ftqry = mysqli_query($con,$sql);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetchp= mysqli_fetch_object($ftqry)) {

        $fetqry = mysqli_query($con,"SELECT `inv_no` FROM `prj_dispatch` WHERE  `status`='1' AND `unique_id`=".$fetchp->unique_id);
                while($fetres = mysqli_fetch_object($fetqry)){
                $inv_no = $fetres->inv_no;
                }
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetchp->dispatch_date)
                                    ->setCellValue('C'.$row,$inv_no)
                                    ->setCellValue('D'.$row,$fetchp->supplier_name)
                                    ->setCellValue('E'.$row,$fetchp->pname)
                                    ->setCellValue('F'.$row,$fetchp->inventory_name);
                                   

        $i++;
        $row++;
        }
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(30);

        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                      ->setCellValue('B4', 'Dispatch Date')
                                      ->setCellValue('C4', 'Invoice No.')
                                      ->setCellValue('D4', 'Supplier Name')
                                      ->setCellValue('E4', 'Project Name')
                                      ->setCellValue('F4', 'Godown Name');

  
    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
    }
    if(isset($_GET['supl_name']) && $_GET['supl_name']!=""){
    $supl_name = $_GET['supl_name'];
    }else{
    $supl_name ="";  
    }
    if(isset($_GET['date1']) && $_GET['date1']!=""){
    $date1 = $_GET['date1'];
    }else{
    $date1 ="";  
    }
    if(isset($_GET['date2']) && $_GET['date2']!=""){
    $date2 = $_GET['date2'];
    }else{
    $date2 ="";  
    }

    if($_GET['project_id'] != "" || $_GET['supl_name'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($project_id!=""){
    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

    }
    if($supl_name!=""){
    $srch_supl_name="AND x.supl_name LIKE '%".$supl_name."%'";
    $s_sql="SELECT x.*,y.`pname`,a.`prj_type` FROM `prj_cs_quotation_original` x, `prj_project` y,`prj_rfq` z,`mstr_rate_rqst_type` a WHERE x.`prj_id` = y.`id` AND z.`prj_type`= a.`id` AND x.`rfq_no`= z.`id` $srch_supl_name AND x.`status`='1' ORDER BY x.`id` DESC LIMIT 0,1";
        $result11 = mysqli_query($con,$s_sql);
        $fetch11=mysqli_fetch_object($result11);
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"Supplier Name:($fetch11->supl_name)");
    }
    
    if($_GET['date1'] != "" && $_GET['date2'] != ""){
    if($_GET['supl_name']!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('E3', "From Date: ($date1) To Date: ($date2)");
    }else{
    $objPHPExcel->getActiveSheet()->setCellValue('A3', "From Date: ($date1) To Date: ($date2)"); 
    }
    }
    }
}
else{
    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
    }
    if(isset($_GET['supl_name']) && $_GET['supl_name']!=""){
    $supl_name = $_GET['supl_name'];
    }else{
    $supl_name ="";  
    }
    if(isset($_GET['date1']) && $_GET['date1']!=""){
    $date1 = $_GET['date1'];
    }else{
    $date1 ="";  
    }
    if(isset($_GET['date2']) && $_GET['date2']!=""){
    $date2 = $_GET['date2'];
    }else{
    $date2 ="";  
    }

    if($_GET['project_id'] != "" || $_GET['supl_name'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($project_id!=""){
    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

    }
    if($supl_name!=""){
                $s_sql="SELECT * FROM prj_supplier WHERE id='$supl_name' AND status='1'";
                    $result11 = mysqli_query($con,$s_sql);
                    $fetch11=mysqli_fetch_object($result11);
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"Supplier Name:($fetch11->supl_name)");
    }
    
    if($_GET['date1'] != "" && $_GET['date2'] != ""){
    if($_GET['supl_name']!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('E3', "From Date: ($date1) To Date: ($date2)");
    }else{
    $objPHPExcel->getActiveSheet()->setCellValue('A3', "From Date: ($date1) To Date: ($date2)"); 
    }
    }
    }

$objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
}

}

if((isset($_GET['type'])) && $_GET['type']==2){
                    
        if(isset($_GET['project_id']) && $_GET['project_id']!=''){
        $project_id=$_GET['project_id'];
        $srch_pct_id="x.prj_id='$project_id'";
        }else{
        $srch_pct_id="1=1";   
        }

        if(isset($_GET['supl_name']) && $_GET['supl_name']!=''){
        $supl_name=$_GET['supl_name'];
        $srch_supl_name="AND x.suplr_name_id='$supl_name'";
        }else{
        $srch_supl_name="AND 1=1";   
        }

        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
        //echo "hii";exit;
        $date1=$_GET['date1'];
        $date2=$_GET['date2'];
        $dtstmt="AND DATE(x.created_on) BETWEEN '$date1' AND '$date2'";
        }else{
        $dtstmt="AND 1=1";
        }

        $sql="SELECT DISTINCT(x.`unique_id`),x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '1' AND $srch_pct_id $srch_supl_name $dtstmt GROUP BY x.`unique_id` ORDER BY x.`id` DESC";

        $ftqry = mysqli_query($con,$sql);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetchp= mysqli_fetch_object($ftqry)) {

        $fetqry = mysqli_query($con,"SELECT `inv_no` FROM `prj_dispatch` WHERE  `status`='1' AND `unique_id`=".$fetchp->unique_id);
                while($fetres = mysqli_fetch_object($fetqry)){
                $inv_no = $fetres->inv_no;
                }
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetchp->dispatch_date)
                                    ->setCellValue('C'.$row,$inv_no)
                                    ->setCellValue('D'.$row,$fetchp->supplier_name)
                                    ->setCellValue('E'.$row,$fetchp->pname)
                                    ->setCellValue('F'.$row,$fetchp->inventory_name);
                                   

        $i++;
        $row++;
        }
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(30);

        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                      ->setCellValue('B4', 'Dispatch Date')
                                      ->setCellValue('C4', 'Invoice No.')
                                      ->setCellValue('D4', 'Supplier Name')
                                      ->setCellValue('E4', 'Project Name')
                                      ->setCellValue('F4', 'Godown Name');

  
    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
    }
    if(isset($_GET['supl_name']) && $_GET['supl_name']!=""){
    $supl_name = $_GET['supl_name'];
    }else{
    $supl_name ="";  
    }
    if(isset($_GET['date1']) && $_GET['date1']!=""){
    $date1 = $_GET['date1'];
    }else{
    $date1 ="";  
    }
    if(isset($_GET['date2']) && $_GET['date2']!=""){
    $date2 = $_GET['date2'];
    }else{
    $date2 ="";  
    }

    if($_GET['project_id'] != "" || $_GET['supl_name'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($project_id!=""){
    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

    }
    if($supl_name!=""){
    $srch_supl_name="AND x.supl_name LIKE '%".$supl_name."%'";
    $s_sql="SELECT x.*,y.`pname`,a.`prj_type` FROM `prj_cs_quotation_original` x, `prj_project` y,`prj_rfq` z,`mstr_rate_rqst_type` a WHERE x.`prj_id` = y.`id` AND z.`prj_type`= a.`id` AND x.`rfq_no`= z.`id` $srch_supl_name AND x.`status`='1' ORDER BY x.`id` DESC LIMIT 0,1";
        $result11 = mysqli_query($con,$s_sql);
        $fetch11=mysqli_fetch_object($result11);
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"Supplier Name:($fetch11->supl_name)");
    }
    
    if($_GET['date1'] != "" && $_GET['date2'] != ""){
    if($_GET['supl_name']!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('E3', "From Date: ($date1) To Date: ($date2)");
    }else{
    $objPHPExcel->getActiveSheet()->setCellValue('A3', "From Date: ($date1) To Date: ($date2)"); 
    }
    }
    }
}
else{
    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
    }
    if(isset($_GET['supl_name']) && $_GET['supl_name']!=""){
    $supl_name = $_GET['supl_name'];
    }else{
    $supl_name ="";  
    }
    if(isset($_GET['date1']) && $_GET['date1']!=""){
    $date1 = $_GET['date1'];
    }else{
    $date1 ="";  
    }
    if(isset($_GET['date2']) && $_GET['date2']!=""){
    $date2 = $_GET['date2'];
    }else{
    $date2 ="";  
    }

    if($_GET['project_id'] != "" || $_GET['supl_name'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($project_id!=""){
    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

    }
    if($supl_name!=""){
                $s_sql="SELECT * FROM prj_supplier WHERE id='$supl_name' AND status='1'";
                    $result11 = mysqli_query($con,$s_sql);
                    $fetch11=mysqli_fetch_object($result11);
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"Supplier Name:($fetch11->supl_name)");
    }
    
    if($_GET['date1'] != "" && $_GET['date2'] != ""){
    if($_GET['supl_name']!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('E3', "From Date: ($date1) To Date: ($date2)");
    }else{
    $objPHPExcel->getActiveSheet()->setCellValue('A3', "From Date: ($date1) To Date: ($date2)"); 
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

