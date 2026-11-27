<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();


$filename="Bill_Conversion_Project".date("Y-m-d").".xlsx";


$file = fopen($filename,"w");


$sqlquery="";
//== beneficiary account list filter
if($action == "billconversionexcel"){

    $test = "SELECT * FROM prj_subproject WHERE status='1' ORDER BY `id` DESC";
         
    
        $result = mysqli_query($con,$test);                   
                                                    
        $count = mysqli_num_rows($result);

        $i=1;
   
   
   
   
        if($count>0){
            $row=5;
            $i = 1;
            $objPHPExcel->getActiveSheet()->mergeCells('D4:F4');
            $objPHPExcel->getActiveSheet()->mergeCells('G4:I4');
            $objPHPExcel->getActiveSheet()->mergeCells('J4:L4');
            $objPHPExcel->getActiveSheet()->setCellValue('D4', 'TOTAL QTY')
                                        ->setCellValue('G4', 'CONVERSION TOTAL')
                                        ->setCellValue('J4', 'BILL PENDING');;

            $objPHPExcel->getActiveSheet()->setCellValue('A5', 'S/N')
                                        ->setCellValue('B5', 'PROJECT')
                                        ->setCellValue('C5', 'SUB PROJECT')
                                        ->setCellValue('D5', 'WORK')
                                        ->setCellValue('E5', 'SUPPLY')
                                        ->setCellValue('F5', 'TRIAL RUN')
                                        ->setCellValue('G5', 'WORK')
                                        ->setCellValue('H5', 'SUPPLY')
                                        ->setCellValue('I5', 'TRIAL RUN')
                                        ->setCellValue('J5', 'WORK')
                                        ->setCellValue('K5', 'SUPPLY')
                                        ->setCellValue('L5', 'TRIAL RUN')
                                        ->setCellValue('M5', 'LAST BILL DATE');
            
            $objPHPExcel->getActiveSheet()->setCellValue('A6', 'S/N')
                                        ->setCellValue('B6', 'PROJECT')
                                        ->setCellValue('C6', 'SUB PROJECT')
                                        ->setCellValue('D6', 'WORK')
                                        ->setCellValue('E6', 'SUPPLY')
                                        ->setCellValue('F6', 'TRIAL RUN')
                                        ->setCellValue('G6', 'WORK')
                                        ->setCellValue('H6', 'SUPPLY')
                                        ->setCellValue('I6', 'TRIAL RUN')
                                        ->setCellValue('J6', 'WORK')
                                        ->setCellValue('K6', 'SUPPLY')
                                        ->setCellValue('L6', 'TRIAL RUN')
                                        ->setCellValue('M6', 'LAST BILL DATE');
      
          }


    }
         
      header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");


      header("Content-Disposition: attachment; filename=".$filename);
    
    
      header('Cache-control: max-age=0');
    
    
       
    
    
      
    
    
      $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
    
    
      $file->save('PHP://output');
    
    
    exit();
?>