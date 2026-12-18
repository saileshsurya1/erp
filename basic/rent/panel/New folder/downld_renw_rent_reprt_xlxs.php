<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
//require_once('function.php');
 ?>
<?php require_once('../PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
if((isset($_GET['type'])) && $_GET['type']==1){
$filename="ongoing_rent_report".date("Y-m-d").".xlsx";
}else{
$filename="closed_rent_report".date("Y-m-d").".xlsx";   
}
$file = fopen($filename,"w");
$sqlquery="";

if((isset($_GET['type'])) && $_GET['type']==1){
                    
        if(isset($_GET['orgnstn_id']) && $_GET['orgnstn_id']!=''){
        $orgnstn_id =  mysqli_real_escape_string($con, $_GET['orgnstn_id']);
        $srch_org_id="AND x.org_id=$orgnstn_id";
        }else{
        $srch_org_id="AND 1=1";   
        }

        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
        $date1=$_GET['date1'];
        $date2=$_GET['date2'];
        $dtstmt="AND DATE(x.rent_start_dt) BETWEEN '$date1' AND '$date2'";
        }else{
        $dtstmt="AND 1=1";    
        }
        $sql1="SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`status`='1' AND x.`ent_status`='1' AND x.`currenr_rent_status`='1' $srch_org_id $dtstmt";

        $ftqry = mysqli_query($con,$sql1);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=6;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {
       
        $cost = '&#8377; '.$fetch->sd_amount;
        $wizard = new PHPExcel_Helper_HTML;
        $richText1 = $wizard->toRichTextObject($cost);
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->rent_code)
                                    ->setCellValue('C'.$row,$fetch->companynm)
                                    ->setCellValue('D'.$row,$fetch->organisation)
                                    ->setCellValue('E'.$row,$fetch->pname)
                                    ->setCellValue('F'.$row,$fetch->spname)
                                    ->setCellValue('G'.$row,$richText1)
                                    ->setCellValue('H'.$row,$fetch->rent_start_dt)
                                    ->setCellValue('I'.$row,$fetch->rent_end_dt);
                                   

        $i++;
        $row++;
        }
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);

        $objPHPExcel->getActiveSheet()->setCellValue('A5', 'S/N')
                                      ->setCellValue('B5', 'Rent Code')
                                      ->setCellValue('C5', 'Owner')
                                      ->setCellValue('D5', 'Organisation')
                                      ->setCellValue('E5', 'Project')
                                      ->setCellValue('F5', 'Sub Project')
                                      ->setCellValue('G5', 'Amount')
                                      ->setCellValue('H5', 'Start Dt.')
                                      ->setCellValue('I5', 'End Dt.');
  
    if(isset($_GET['orgnstn_id'])){
    $orgnstn_id = $_GET['orgnstn_id'];
    }else{
    $orgnstn_id ="";  
    }
    
    if(isset($_GET['date1'])){
    $date1 = $_GET['date1'];
    }else{
    $date1 ="";  
    }
    if(isset($_GET['date2'])){
    $date2 = $_GET['date2'];
    }else{
    $date2 ="";  
    }

    if($_GET['orgnstn_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Displaying Data Of");
    if($orgnstn_id!=""){
    $o_sql="SELECT * FROM `prj_organisation` WHERE `status` = '1' AND id='$orgnstn_id'";
        $result11 = mysqli_query($con,$o_sql);
        $fetch11=mysqli_fetch_object($result11);
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"Organisation:($fetch11->organisation)");
    }
    if($date1 != "" && $date2 != ""){
        $objPHPExcel->getActiveSheet()->setCellValue('A4', "From Date: ($date1) To Date: ($date2)");
    }
    }else{
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Displaying Data Ongoing Rent Status");
    }
}
else{
    if(isset($_GET['orgnstn_id'])){
    $orgnstn_id = $_GET['orgnstn_id'];
    }else{
    $orgnstn_id ="";  
    }
    
    if(isset($_GET['date1'])){
    $date1 = $_GET['date1'];
    }else{
    $date1 ="";  
    }
    if(isset($_GET['date2'])){
    $date2 = $_GET['date2'];
    }else{
    $date2 ="";  
    }

    if($_GET['orgnstn_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Displaying Data Of");
    if($orgnstn_id!=""){
    $o_sql="SELECT * FROM `prj_organisation` WHERE `status` = '1' AND id='$orgnstn_id'";
        $result11 = mysqli_query($con,$o_sql);
        $fetch11=mysqli_fetch_object($result11);
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"Organisation:($fetch11->organisation)");
    }
    if($date1 != "" && $date2 != ""){
        $objPHPExcel->getActiveSheet()->setCellValue('A4', "From Date: ($date1) To Date: ($date2)");
    }
    }else{
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Displaying Data Ongoing Rent Status");
    }

$objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
}

}

if((isset($_GET['type'])) && $_GET['type']==2){
                    
        if(isset($_GET['orgnstn_id']) && $_GET['orgnstn_id']!=''){
        $orgnstn_id =  mysqli_real_escape_string($con, $_GET['orgnstn_id']);
        $srch_org_id="AND x.org_id=$orgnstn_id";
        }else{
        $srch_org_id="AND 1=1";   
        }   
        

        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
        $date1=$_GET['date1'];
        $date2=$_GET['date2'];
        $dtstmt="AND DATE(x.rent_start_dt) BETWEEN '$date1' AND '$date2'";
        }else{
        $dtstmt="AND 1=1";    
        }
        $sql1="SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`status`='1' AND x.`ent_status`='1' AND x.`currenr_rent_status`='2' $srch_org_id $dtstmt";

        $ftqry = mysqli_query($con,$sql1);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=6;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {
       
        $cost = '&#8377; '.$fetch->sd_amount;
        $wizard = new PHPExcel_Helper_HTML;
        $richText1 = $wizard->toRichTextObject($cost);
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->rent_code)
                                    ->setCellValue('C'.$row,$fetch->companynm)
                                    ->setCellValue('D'.$row,$fetch->organisation)
                                    ->setCellValue('E'.$row,$fetch->pname)
                                    ->setCellValue('F'.$row,$fetch->spname)
                                    ->setCellValue('G'.$row,$richText1)
                                    ->setCellValue('H'.$row,$fetch->rent_start_dt)
                                    ->setCellValue('I'.$row,$fetch->rent_end_dt);
                                   

        $i++;
        $row++;
        }
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);

        $objPHPExcel->getActiveSheet()->setCellValue('A5', 'S/N')
                                      ->setCellValue('B5', 'Rent Code')
                                      ->setCellValue('C5', 'Owner')
                                      ->setCellValue('D5', 'Organisation')
                                      ->setCellValue('E5', 'Project')
                                      ->setCellValue('F5', 'Sub Project')
                                      ->setCellValue('G5', 'Amount')
                                      ->setCellValue('H5', 'Start Dt.')
                                      ->setCellValue('I5', 'End Dt.');
  
    if(isset($_GET['orgnstn_id'])){
    $orgnstn_id = $_GET['orgnstn_id'];
    }else{
    $orgnstn_id ="";  
    }
    
    if(isset($_GET['date1'])){
    $date1 = $_GET['date1'];
    }else{
    $date1 ="";  
    }
    if(isset($_GET['date2'])){
    $date2 = $_GET['date2'];
    }else{
    $date2 ="";  
    }

    if($_GET['orgnstn_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Displaying Data Of");
    if($orgnstn_id!=""){
    $o_sql="SELECT * FROM `prj_organisation` WHERE `status` = '1' AND id='$orgnstn_id'";
        $result11 = mysqli_query($con,$o_sql);
        $fetch11=mysqli_fetch_object($result11);
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"Organisation:($fetch11->organisation)");
    }
    if($date1 != "" && $date2 != ""){
        $objPHPExcel->getActiveSheet()->setCellValue('A4', "From Date: ($date1) To Date: ($date2)");
    }
    }else{
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Displaying Data Closed Rent Status");
    }
}
else{
    if(isset($_GET['orgnstn_id'])){
    $orgnstn_id = $_GET['orgnstn_id'];
    }else{
    $orgnstn_id ="";  
    }
    
    if(isset($_GET['date1'])){
    $date1 = $_GET['date1'];
    }else{
    $date1 ="";  
    }
    if(isset($_GET['date2'])){
    $date2 = $_GET['date2'];
    }else{
    $date2 ="";  
    }

    if($_GET['orgnstn_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Displaying Data Of");
    if($orgnstn_id!=""){
    $o_sql="SELECT * FROM `prj_organisation` WHERE `status` = '1' AND id='$orgnstn_id'";
        $result11 = mysqli_query($con,$o_sql);
        $fetch11=mysqli_fetch_object($result11);
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"Organisation:($fetch11->organisation)");
    }
    if($date1 != "" && $date2 != ""){
        $objPHPExcel->getActiveSheet()->setCellValue('A4', "From Date: ($date1) To Date: ($date2)");
    }
    }else{
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Displaying Data Closed Rent Status");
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

