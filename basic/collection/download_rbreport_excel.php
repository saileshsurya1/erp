<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();


$filename="Bill_Conversion_Project".date("Y-m-d").".xlsx";


$file = fopen($filename,"w");


$sqlquery="";
//== beneficiary account list filter
$dwnld_type = $_REQUEST['dwnld_type'];
if($dwnld_type == "dwnld_excel"){

$pro_id = $_GET['pro_id'];
$sub_id = $_GET['sub_id'];
$query = $_GET['action'];
$sts = $_GET['sts'];

    
$filter_query = $query;
$sql_sp = mysqli_query($con,$filter_query);
$statement = mysqli_query($con,$query);
$count = mysqli_num_rows($statement);

$objPHPExcel->getActiveSheet()->mergeCells('A3:C3');
if($sts==1){
    $objPHPExcel->getActiveSheet()->setCellValue('A3', 'Project Receivable Bucket Report');
}else{
    $objPHPExcel->getActiveSheet()->setCellValue('A3', 'CMC Receivable Bucket Report');
}

$objPHPExcel->getActiveSheet()->setCellValue('A4', 'SL NO.')
            ->setCellValue('B4', 'PROJECT')
            ->setCellValue('C4', 'SUBPROJECT')
            ->setCellValue('D4', 'EI Invoice No')
            ->setCellValue('E4', 'Collectable Amount')
            ->setCellValue('F4', 'Collected Amount')
            ->setCellValue('G4', 'Remain Amount');

            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
            $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
            $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
   
        if($count>0){
            
            $row=5;
            $i = 1;                            
            while($fetch=mysqli_fetch_object($sql_sp)){


                $sql_cll_dec = mysqli_query($con,"SELECT SUM(amount) as collet_amount FROM coll_cllt_deduction WHERE EI_inv_no='$fetch->EI_inv_no' AND z.collt_deduction NOT IN (10,59)");
                if(mysqli_num_rows($sql_cll_dec)>0){
                    $fetch_cll_dec = mysqli_fetch_object($sql_cll_dec);
                    $d=$fetch_cll_dec->collet_amount;
                }else{
                    $d=0;
                }
        
                $get_details=mysqli_query($con,"SELECT SUM(amount) as collected_amount  FROM coll_collection_deduction where inv_no='$fetch->EI_inv_no' AND cllt_deduc NOT IN (10,59)");
                if(mysqli_num_rows($get_details)>0){
                    $fetch_clld_dec = mysqli_fetch_object($get_details);
                    $e=$fetch_clld_dec->collected_amount;
                }else{
                    $e=0;
                }
        
                $f=$d-$e;
                
                $a=$fetch->pname;
                $b=$fetch->spname;
                $c=$fetch->EI_inv_no;

            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                        ->setCellValue('B'.$row,$a)
                                        ->setCellValue('C'.$row,$b)
                                        ->setCellValue('D'.$row,$c)
                                        ->setCellValue('E'.$row,$d)
                                        ->setCellValue('F'.$row,$e)
                                        ->setCellValue('G'.$row,$f);

            $i++;
            $row++;
      
          }
          
        }else{
            $objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
        }


    }
         
      header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");


      header("Content-Disposition: attachment; filename=".$filename);
    
    
      header('Cache-control: max-age=0');
    
    
       
    
    
      
    
    
      $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
    
    
      $file->save('PHP://output');
    
    
    exit();
?>