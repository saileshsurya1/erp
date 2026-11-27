<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
//require_once('function.php');
 ?>
<?php require_once('../../project/PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
$filename="rate_chart_report".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      if((isset($_GET['type'])) && $_GET['type']==1){
                    
        if(isset($_GET['mtrl_id']) && $_GET['mtrl_id']!="") // For Search

            {
            $mtrl_id = mysqli_real_escape_string($con,$_GET['mtrl_id']);
            $yr = $_GET['yearpicker'];  // Prevent SQL-Injection
            $test = "SELECT a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id AND a.`matid`='$mtrl_id' and YEAR(z.`created_on`)='$yr' UNION SELECT t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` AND t.`material_id`='$mtrl_id' and YEAR(s.`created_on`)='$yr' and s.`status`='1' ";
            // echo  $test;exit;

            }

            else{
            $yr = $_GET['yearpicker']; 
            $test = "SELECT a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and YEAR(z.`created_on`)='$yr'  UNION SELECT t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and YEAR(s.`created_on`)='$yr'  and s.`status`='1' ";
            }

        $result = mysqli_query($con,$test);

      $count=mysqli_num_rows($result);
      if($count>0){
      $row=5;
      $i = 1;
      while($fetchp=mysqli_fetch_object($result)) {
        $mname = mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id`=".$fetchp->matid) ;
        $mtft = mysqli_fetch_object($mname);
        $mtrl_name=$mtft->material_name;

        $test2 = "SELECT  L.created_on,L.rate,L.matid From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='01' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='01' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
            // echo $test2;exit;
            $result2 = mysqli_query($con,$test2);
            if($rw = mysqli_num_rows($result2) > 0){
            $fetchp2=mysqli_fetch_object($result2);
            $rate1 = 'RS:'.$fetchp2->rate; 
            }else{
            $rate1 = "";  
            }

            $testfeb = "SELECT  L.created_on,L.rate,L.matid From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='02' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='02' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultfeb = mysqli_query($con,$testfeb);
                if($rwfeb = mysqli_num_rows($resultfeb) > 0){
                $fetchpfeb=mysqli_fetch_object($resultfeb);

                $rate2 = 'RS: '.$fetchpfeb->rate; }else{
                $rate2 = "";  
                }

            $testmar = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='03' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='03' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultmar = mysqli_query($con,$testmar);
                if($rwmar = mysqli_num_rows($resultmar) > 0){
                $fetchpmar=mysqli_fetch_object($resultmar);

                $rate3 = 'RS: '.$fetchpmar->rate; }else{
                $rate3 = "";  
                }

            $testapr = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='04' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='04' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultapr = mysqli_query($con,$testapr);
                if($rwapr = mysqli_num_rows($resultapr) > 0){
                $fetchpapr=mysqli_fetch_object($resultapr);

                $rate4 = 'RS: '.$fetchpapr->rate; }else{
                $rate4 = "";  
                }

            $testmay = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='05' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='05' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultmay = mysqli_query($con,$testmay);
                if($rwmay = mysqli_num_rows($resultmay) > 0){
                $fetchpmay=mysqli_fetch_object($resultmay);

                $rate5 = 'RS: '.$fetchpmay->rate; }else{
                $rate5 = "";  
                }

            $testjun = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='06' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='06' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultjun = mysqli_query($con,$testjun);
                if($rwjun = mysqli_num_rows($resultjun) > 0){
                $fetchpjun=mysqli_fetch_object($resultjun);

                $rate6 = 'RS: '.$fetchpjun->rate; }else{
                $rate6 = "";  
                }

                $testjul = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='07' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='07' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultjul = mysqli_query($con,$testjul);
                if($rwjul = mysqli_num_rows($resultjul) > 0){
                $fetchpjul=mysqli_fetch_object($resultjul);

                $rate7 = 'RS: '.$fetchpjul->rate; }else{
                $rate7 = "";  
                }

                $testaug = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='08' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='08' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultaug = mysqli_query($con,$testaug);
                if($rwaug = mysqli_num_rows($resultaug) > 0){
                $fetchpaug=mysqli_fetch_object($resultaug);

                $rate8 = 'RS: '.$fetchpaug->rate; }else{
                $rate8 = "";  
                }

                $testsep = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='09' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='09' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultsep = mysqli_query($con,$testsep);
                if($rwsep = mysqli_num_rows($resultsep) > 0){
                $fetchpsep=mysqli_fetch_object($resultsep);

                $rate9 = 'RS: '.$fetchpsep->rate; }else{
                $rate9 = "";  
                }

                $testoct = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='10' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='10' and YEAR(s.`created_on`)='$yr'  ) AS  L    order by L.created_on desc"; 
                $resultoct = mysqli_query($con,$testoct);
                if($rwoct = mysqli_num_rows($resultoct) > 0){
                $fetchpoct=mysqli_fetch_object($resultoct);

                $rate10 = 'RS: '.$fetchpoct->rate; }else{
                $rate10 = "";  
                }

                $testnov = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='11' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='11' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultnov = mysqli_query($con,$testnov);
                if($rwnov = mysqli_num_rows($resultnov) > 0){
                $fetchpnov=mysqli_fetch_object($resultnov);

                $rate11 = 'RS: '.$fetchpnov->rate; }else{
                $rate11 = "";  
                }

                $testdec = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='12' and YEAR(z.`created_on`)='$yr'  UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='12' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultdec = mysqli_query($con,$testdec);
                if($rwdec = mysqli_num_rows($resultdec) > 0){
                $fetchpdec=mysqli_fetch_object($resultdec);

                $rate12 = 'RS: '.$fetchpdec->rate; }else{
                $rate12 = "";  
                }
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$mtrl_name)
                                    ->setCellValue('C'.$row,$rate1)
                                    ->setCellValue('D'.$row,$rate2)
                                    ->setCellValue('E'.$row,$rate3)
                                    ->setCellValue('F'.$row,$rate4)
                                    ->setCellValue('G'.$row,$rate5)
                                    ->setCellValue('H'.$row,$rate6)
                                    ->setCellValue('I'.$row,$rate7)
                                    ->setCellValue('J'.$row,$rate8)
                                    ->setCellValue('K'.$row,$rate9)
                                    ->setCellValue('L'.$row,$rate10)
                                    ->setCellValue('M'.$row,$rate11)
                                    ->setCellValue('N'.$row,$rate12);
                                   

        $i++;
        $row++;
        }
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(20);


        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                      ->setCellValue('B4', 'Materials')
                                      ->setCellValue('C4', 'Jan')
                                      ->setCellValue('D4', 'Feb')
                                      ->setCellValue('E4', 'Mar')
                                      ->setCellValue('F4', 'April')
                                      ->setCellValue('G4', 'May')
                                      ->setCellValue('H4', 'June')
                                      ->setCellValue('I4', 'July')
                                      ->setCellValue('J4', 'Aug')
                                      ->setCellValue('K4', 'Sep')
                                      ->setCellValue('L4', 'Oct')
                                      ->setCellValue('M4', 'Nov')
                                      ->setCellValue('N4', 'Dec');

  
    if(isset($_GET['mtrl_id']) && $_GET['mtrl_id']!=""){
    $mtrl_id = $_GET['mtrl_id'];
    }else{
    $mtrl_id ="";  
    }
    if(isset($_GET['yearpicker']) && $_GET['yearpicker']!=""){
    $yr = $_GET['yearpicker'];
    }else{
    $yr ="";  
    }

    if($_GET['mtrl_id'] != "" || $_GET['yearpicker'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");

    if($yr!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Material Name:($yr)");
    }
    if($mtrl_id!=""){
    $p_sql="SELECT * FROM `prj_material` WHERE status='1' AND id='$mtrl_id'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A3',"Material Name:($fetch10->material_name)");

    }
    }
}
else{
    if(isset($_GET['mtrl_id']) && $_GET['mtrl_id']!=""){
    $mtrl_id = $_GET['mtrl_id'];
    }else{
    $mtrl_id ="";  
    }
    if(isset($_GET['yearpicker']) && $_GET['yearpicker']!=""){
    $yr = $_GET['yearpicker'];
    }else{
    $yr ="";  
    }

    if($_GET['mtrl_id'] != "" || $_GET['yearpicker'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");

    if($yr!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Material Name:($yr)");
    }
    if($mtrl_id!=""){
    $p_sql="SELECT * FROM `prj_material` WHERE status='1' AND id='$mtrl_id'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A3',"Material Name:($fetch10->pname)");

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

