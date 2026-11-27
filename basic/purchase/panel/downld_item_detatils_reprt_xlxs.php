<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
//require_once('function.php');
 ?>
<?php require_once('../../project/PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
if((isset($_GET['type'])) && $_GET['type']==1){
$filename="item_details_report".date("Y-m-d").".xlsx";
}else{
$filename="item_enquiry_report".date("Y-m-d").".xlsx";
}
$file = fopen($filename,"w");
$sqlquery="";

if((isset($_GET['type'])) && $_GET['type']==1){
                    
        if(isset($_GET['mid']) && $_GET['mid']!=''){
        $mtid=$_GET['mid']; 
        }

        $sql="SELECT * FROM `prj_item_enq` WHERE matid='$mtid' AND status='1'";

        $ftqry = mysqli_query($con,$sql);

        $count=mysqli_num_rows($ftqry);
        if($count>0){
        $row=5;
        $i = 1;
        while ($fetchmt= mysqli_fetch_object($ftqry)) {

            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetchmt->mat_group)
                                    ->setCellValue('C'.$row,$fetchmt->wattage." WP")
                                    ->setCellValue('D'.$row,$fetchmt->hsn_code)
                                    ->setCellValue('E'.$row,$fetchmt->gst_rate)
                                    ->setCellValue('F'.$row,$fetchmt->category);
                                   

        $i++;
        $row++;
        }
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);

        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                      ->setCellValue('B4', 'Group')
                                      ->setCellValue('C4', 'Wattage')
                                      ->setCellValue('D4', 'HSN Code')
                                      ->setCellValue('E4', 'GST Rate')
                                      ->setCellValue('F4', 'Category');

  
    if(isset($_GET['mid']) && $_GET['mid']!=""){
    $mid = $_GET['mid'];
    }else{
    $mid ="";  
    }

    if($_GET['mid'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Displaying Data Of");
    if($mid!=""){
    $mat = "SELECT * FROM `prj_material` WHERE id = '$mid' AND status= '1'";
    $ftchmat = mysqli_query($con,$mat);
    $fetch10= mysqli_fetch_object($ftchmat);
    $objPHPExcel->getActiveSheet()->setCellValue('A3',"Material Name:($fetch10->material_name)");
    }
    }
}
else{
    if(isset($_GET['mid']) && $_GET['mid']!=""){
    $mid = $_GET['mid'];
    }else{
    $mid ="";  
    }

    if($_GET['mid']!= ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Displaying Data Of");
    if($mid!=""){
    $mat = "SELECT * FROM `prj_material` WHERE id = '$mid' AND status= '1'";
    $ftchmat = mysqli_query($con,$mat);
    $fetch10= mysqli_fetch_object($ftchmat);
    $objPHPExcel->getActiveSheet()->setCellValue('A3',"Material Name:($fetch10->material_name)");
    }
    }

$objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
}

}

if((isset($_GET['type'])) && $_GET['type']==2){
                    
        if(isset($_GET['mid']) && $_GET['mid']!=''){
        $mtid=$_GET['mid']; 
        }

        $sql="SELECT y.*,z.`supplier_name` FROM `prj_item_enq` x, `prj_item_details` y, `prj_supplier` z WHERE x.`matid` = $mtid AND x.`unique_id` = y.`unique_id` AND y.`suplr_id` = z.`id` AND y.`status`='1'";

        $ftqry = mysqli_query($con,$sql);

        $count=mysqli_num_rows($ftqry);
        if($count>0){
        $row=5;
        $i = 1;
        while ($fetchp= mysqli_fetch_object($ftqry)) {
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetchm->supplier_name)
                                    ->setCellValue('C'.$row,$fetchm->suplr_add)
                                    ->setCellValue('D'.$row,$fetchm->suplr_mail)
                                    ->setCellValue('E'.$row,$fetchm->suplr_contact)
                                    ->setCellValue('F'.$row,$fetchm->pay_cndtn)
                                    ->setCellValue('G'.$row,$fetchm->rating)
                                    ->setCellValue('H'.$row,$fetchm->remarks);
                                   

        $i++;
        $row++;
        }
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);

        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                      ->setCellValue('B4', 'Supplier Name')
                                      ->setCellValue('C4', 'Supplier Address')
                                      ->setCellValue('D4', 'Supplier Mail ID')
                                      ->setCellValue('E4', 'Supplier Contact')
                                      ->setCellValue('F4', 'Pay Conditions')
                                      ->setCellValue('E4', 'Ratings')
                                      ->setCellValue('F4', 'Remarks');

  
    if(isset($_GET['mid']) && $_GET['mid']!=""){
    $mid = $_GET['mid'];
    }else{
    $mid ="";  
    }

    if($_GET['mid'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Displaying Data Of");
    if($mid!=""){
    $mat = "SELECT * FROM `prj_material` WHERE id = '$mid' AND status= '1'";
    $ftchmat = mysqli_query($con,$mat);
    $fetch10= mysqli_fetch_object($ftchmat);
    $objPHPExcel->getActiveSheet()->setCellValue('A3',"Material Name:($fetch10->material_name)");

    }
    }
}
else{
    if(isset($_GET['mid']) && $_GET['mid']!=""){
    $mid = $_GET['mid'];
    }else{
    $mid ="";  
    }

    if($_GET['mid'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Displaying Data Of");
    if($mid!=""){
    $mat = "SELECT * FROM `prj_material` WHERE id = '$mid' AND status= '1'";
    $ftchmat = mysqli_query($con,$mat);
    $fetch10= mysqli_fetch_object($ftchmat);
    $objPHPExcel->getActiveSheet()->setCellValue('A3',"Material Name:($fetch10->material_name)");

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

