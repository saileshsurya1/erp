<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../project/PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
if(isset($_GET['type']) && ($_GET['type']=="PI" || $_GET['type']=="EI")){
if($_GET['type']=="PI"){

$filename="cmc_unexecutive_piraised_report".date("Y-m-d").".xlsx";
}else{
$filename="cmc_unexecutive_eiraised_report".date("Y-m-d").".xlsx"; 
}
$file = fopen($filename,"w");
$sqlquery="";
      
      
      
      if(isset($_REQUEST['type']) && $_REQUEST['type']=="PI"){
      $sql = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE approve_status='7' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'");
      //echo "SELECT * FROM coll_cmc_billprint WHERE approve_status='7' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'";
      }else{
        $sql = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE approve_status='7' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'");
      }
      $count=mysqli_num_rows($sql);
      if($count>0){
      $row=6;
      $i = 1;
      while($fetch = mysqli_fetch_object($sql)){

      if($fetch->bill_type=="EI"){

      $sql1 = mysqli_query($con,"SELECT id,unique_id,bill_type,EI_inv_no,PI_inv_no FROM coll_cmc_billprint_ei WHERE unique_id='$fetch->unique_id' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'");
        if(mysqli_num_rows($sql1)>0){
        $fetch1 = mysqli_fetch_object($sql1);
          $inv_no=$fetch1->EI_inv_no;
          if($fetch1->PI_inv_no==""){
          $bill_type="Direct EI";
          }else{
          $bill_type="EI";
          }
        }

      }else{
        $inv_no=$fetch->inv_no ;
        $bill_type="PI";
      }

      if(isset($_REQUEST['type']) && $_REQUEST['type']=="PI"){
      $sql_amt = mysqli_query($con,"SELECT SUM(amount) AS sm FROM coll_cmc_amt_details WHERE unique_id='$fetch->unique_id'");
        $fetch_sum = mysqli_fetch_object($sql_amt);
      }else{
      $sql_amt = mysqli_query($con,"SELECT SUM(amount) AS sm FROM coll_cmc_amt_details_ei WHERE unique_id='$fetch->unique_id'");
        $fetch_sum = mysqli_fetch_object($sql_amt);
      }
      
      if(isset($fetch_sum->sm)){
        $amt = $fetch_sum->sm;
      }else{
        $amt = 0;
      }

                
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$bill_type)
                                    ->setCellValue('C'.$row,$inv_no)
                                    ->setCellValue('D'.$row,$fetch->dated)
                                    ->setCellValue('E'.$row,$amt);
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);

    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A5', 'Sl. No.')
                                  ->setCellValue('B5', 'BILL TYPE')
                                  ->setCellValue('C5', 'BILL NO')
                                  ->setCellValue('D5', 'DATE')
                                  ->setCellValue('E5', 'VALUE');

    $objPHPExcel->getActiveSheet()->setCellValue('A2',"BILL RAISED DETAILS");

    if(isset($_GET['prj_id']) && $_GET['prj_id']!=""){
      $prj_id=$_GET['prj_id'];
      $sql_prj = mysqli_query($con,"SELECT p.pname FROM  prj_project p WHERE p.id='$prj_id'");
      $getval = mysqli_fetch_object($sql_prj);

      $objPHPExcel->getActiveSheet()->setCellValue('A3',"Project Name: $getval->pname");
    }

    if(isset($_GET['sub_prj_id']) && $_GET['sub_prj_id']!=""){
      $sub_prj_id=$_GET['sub_prj_id'];
      $sql_sprj = mysqli_query($con,"SELECT s.spname FROM prj_subproject s WHERE s.id='$sub_prj_id'");
      $getval1 = mysqli_fetch_object($sql_sprj);
      $objPHPExcel->getActiveSheet()->setCellValue('A4',"Sub Project Name: $getval1->spname");
    }
  
  }else{
    $objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
  }
}

if(isset($_GET['type']) && $_GET['type']==2){

$filename="cmc_unexecutive_collection_report".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";
      
      
      
      $sql_ei = mysqli_query($con,"SELECT x.* FROM coll_cmc_billprint_ei x WHERE x.`project_id`='$_REQUEST[prj_id]' AND x.`sp_id`='$_REQUEST[sub_prj_id]' AND x.`approve_status` = '7' AND EI_inv_no!='' AND collection_approve in ('0','1','3','5') group by x.EI_inv_no");
      if(mysqli_num_rows($sql_ei)>0){
      $row=6;
      $i = 1;

      while($fetch_ei = mysqli_fetch_object($sql_ei)){
      $sql_total_coll = mysqli_query($con,"SELECT z.`id`,z.`EI_invoice_no`,z.`coll_amount`,z.`non_collt_total`,z.`collt_total`,z.`coll_date` FROM coll_collection z WHERE z.`EI_invoice_no`='$fetch_ei->EI_inv_no' AND collection_approve in ('0','1','3','5')");
      
      
      while($fetch_total_coll = mysqli_fetch_object($sql_total_coll)){

      $coll_amt =   $fetch_total_coll->coll_amount;
                                      
      $total_coll = $coll_amt ;

                
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch_total_coll->EI_invoice_no)
                                    ->setCellValue('C'.$row,$fetch_total_coll->coll_date)
                                    ->setCellValue('D'.$row,$total_coll);
      $i++;
      $row++;
    }}

    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);

    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A5', 'Sl. No.')
                                  ->setCellValue('B5', 'BILL NO')
                                  ->setCellValue('C5', 'DATE')
                                  ->setCellValue('D5', 'VALUE');

    $objPHPExcel->getActiveSheet()->setCellValue('A2',"BILL Collection DETAILS");

    if(isset($_GET['prj_id']) && $_GET['prj_id']!=""){
      $prj_id=$_GET['prj_id'];
      $sql_prj = mysqli_query($con,"SELECT p.pname FROM  prj_project p WHERE p.id='$prj_id'");
      $getval = mysqli_fetch_object($sql_prj);

      $objPHPExcel->getActiveSheet()->setCellValue('A3',"Project Name: $getval->pname");
    }

    if(isset($_GET['sub_prj_id']) && $_GET['sub_prj_id']!=""){
      $sub_prj_id=$_GET['sub_prj_id'];
      $sql_sprj = mysqli_query($con,"SELECT s.spname FROM prj_subproject s WHERE s.id='$sub_prj_id'");
      $getval1 = mysqli_fetch_object($sql_sprj);
      $objPHPExcel->getActiveSheet()->setCellValue('A4',"Sub Project Name: $getval1->spname");
    }
  
  }else{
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