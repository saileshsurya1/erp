<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();


$filename="Collection Report".date("Y-m-d").".xlsx";


$file = fopen($filename,"w");


$sqlquery="";
//== beneficiary account list filter
$dwnld_type = $_REQUEST['dwnld_type'];
if($dwnld_type == "dwnld_excel"){

$pro_id = $_GET['pro_id'];
$sub_id = $_GET['sub_id'];
$query = $_GET['action'];
$exe_id=$_POST['exe_id'];
$sts = $_GET['sts'];
    
    
if($prj_id=="" || $prj_id=="null"){
    $wherecon .="";
    if($subprj_id=="" || $subprj_id=="null"){
    $wherecon .="";
    }else{
        $wherecon .="AND y.sp_id='$subprj_id'";
    } 
}else{
    $wherecon .="AND y._project_id='$prj_id'";
    if($subprj_id=="" || $subprj_id=="null"){
    $wherecon .="";
    }else{
        $wherecon .="AND y.sp_id='$subprj_id'";
    }   
    
}

if($exe_id!=""){
    $wherecon1 ="AND z.collection_exe='$exe_id'";
}
    
$filter_query = $query;
$sql_sp = mysqli_query($con,$filter_query);
$statement = mysqli_query($con,$query);
$count = mysqli_num_rows($statement);

$objPHPExcel->getActiveSheet()->mergeCells('A3:D3');
if($sts==1){
    $objPHPExcel->getActiveSheet()->setCellValue('A3', 'Executive wise Project Collection Report');
}else{
    $objPHPExcel->getActiveSheet()->setCellValue('A3', 'Executive wise CMC Collection Report');
}

            $objPHPExcel->getActiveSheet()->setCellValue('A4', 'SL NO.')
                                        ->setCellValue('B4', 'Collection Exe')
                                        ->setCellValue('C4', 'PROJECT')
                                        ->setCellValue('D4', 'SUBPROJECT')
                                        ->setCellValue('E4', 'DATE')
                                        ->setCellValue('F4', 'INSTRUMENT DATE')
                                        ->setCellValue('G4', 'EI INV No.')
                                        ->setCellValue('H4', 'COLLECTION DATE')
                                        ->setCellValue('I4', 'BILL VALUE')
                                        ->setCellValue('J4', 'BASIC')
                                        ->setCellValue('K4', 'GST')
                                        ->setCellValue('L4', 'COLL AMT')
                                        ->setCellValue('M4', 'DEDUCTION')
                                        ->setCellValue('N4', 'NCD')
                                        ->setCellValue('O4', 'CD');
        if($count>0){
            
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
            $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
            $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
            
            
            $row=5;
            $i = 1;                            
            while($fetch=mysqli_fetch_object($sql_sp)){

                $a=$fetch->emp_name;
                $b=$fetch->pname;
                $c=$fetch->spname;
                $d=$fetch->dated;
                $e=$fetch->ins_date;
                $f=$fetch->EI_invoice_no;
                $g=$fetch->coll_date;
                $h=$fetch->invoice_amount;
                $j=$fetch->basi_value;
                $k=$fetch->gst_value;
                $l=$fetch->coll_amount;
                $m=$fetch->deduction;
        
                $sql_non_cll_dec = mysqli_query($con,"SELECT * FROM coll_non_cllt_deduction WHERE unique_id='$fetch->unique_id'");
                if(mysqli_num_rows($sql_non_cll_dec)>0){
                    $fetch_non_cll_dec = mysqli_fetch_object($sql_non_cll_dec);
                    $n=$fetch_non_cll_dec->amount;
                }else{
                    $n=0;
                }
        
                $sql_cll_dec = mysqli_query($con,"SELECT * FROM coll_cllt_deduction WHERE unique_id='$fetch->unique_id'");
                if(mysqli_num_rows($sql_cll_dec)>0){
                    $fetch_cll_dec = mysqli_fetch_object($sql_cll_dec);
                    $o=$fetch_cll_dec->amount;
                }else{
                    $o=0;
                }

            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                        ->setCellValue('B'.$row,$a)
                                        ->setCellValue('C'.$row,$b)
                                        ->setCellValue('D'.$row,$c)
                                        ->setCellValue('E'.$row,$d)
                                        ->setCellValue('F'.$row,$e)
                                        ->setCellValue('G'.$row,$f)
                                        ->setCellValue('H'.$row,$g)
                                        ->setCellValue('I'.$row,$h)
                                        ->setCellValue('J'.$row,$j)
                                        ->setCellValue('K'.$row,$k)
                                        ->setCellValue('L'.$row,$l)
                                        ->setCellValue('M'.$row,$m)
                                        ->setCellValue('N'.$row,$n)
                                        ->setCellValue('O'.$row,$o);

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