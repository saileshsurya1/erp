<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
$filename="pr_status_report".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']=="" && $_GET['date1']=="" && $_GET['date2']==""){

        $project_id = $_GET['project_id'];

        $test = "SELECT x.*, a.pname, b.spname, c.sub_bms FROM prj_requisition x, prj_order z, prj_project a, prj_subproject b, prj_sub_bms c WHERE x.project_name=z.id AND a.id=z.project_name AND x.sp_id=b.id AND x.sub_work_new=c.id AND a.id=$project_id GROUP BY x.reqno ORDER BY x.reqno asc";
        $result = mysqli_query($con,$test);

        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']!="" && $_GET['date1']=="" && $_GET['date2']==""){

        $project_id = $_GET['project_id'];
        $sub_prj = $_GET['sub_prj'];

        $test = "SELECT x.*, a.pname, b.spname, c.sub_bms FROM prj_requisition x, prj_order z, prj_project a, prj_subproject b, prj_sub_bms c WHERE x.project_name=z.id AND a.id=z.project_name AND x.sp_id=b.id AND x.sub_work_new=c.id AND a.id=$project_id AND b.id=$sub_prj GROUP BY x.reqno ORDER BY x.reqno asc";
        $result = mysqli_query($con,$test);

        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']!="" && $_GET['date1']!="" && $_GET['date2']==""){

        $project_id = $_GET['project_id'];
        $sub_prj = $_GET['sub_prj'];
        $date1 = $_GET['date1'];
        //$date2 = $_GET['date2'];

        $test = "SELECT x.*, a.pname, b.spname, c.sub_bms FROM prj_requisition x, prj_order z, prj_project a, prj_subproject b, prj_sub_bms c WHERE x.project_name=z.id AND a.id=z.project_name AND x.sp_id=b.id AND x.sub_work_new=c.id AND a.id=$project_id AND b.id=$sub_prj AND DATE(DATE_FORMAT (x.`created_on`,'%Y-%m-%d'))>='$date1' GROUP BY x.reqno ORDER BY x.reqno asc";
        $result = mysqli_query($con,$test);

        }

        else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']!="" && $_GET['date1']!="" && $_GET['date2']!=""){

        $project_id = $_GET['project_id'];
        $sub_prj = $_GET['sub_prj'];
        $date1 = $_GET['date1'];
        $date2 = $_GET['date2'];

        $test = "SELECT x.*, a.pname, b.spname, c.sub_bms FROM prj_requisition x, prj_order z, prj_project a, prj_subproject b, prj_sub_bms c WHERE x.project_name=z.id AND a.id=z.project_name AND x.sp_id=b.id AND x.sub_work_new=c.id AND a.id=$project_id AND b.id=$sub_prj AND DATE(DATE_FORMAT (x.`created_on`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' GROUP BY x.reqno ORDER BY x.reqno asc";
        $result = mysqli_query($con,$test);

        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']!="" && $_GET['date1']!="" && $_GET['date2']!=""){

        
        $sub_prj = $_GET['sub_prj'];
        $date1 = $_GET['date1'];
        $date2 = $_GET['date2'];

        $test = "SELECT x.*, a.pname, b.spname, c.sub_bms FROM prj_requisition x, prj_order z, prj_project a, prj_subproject b, prj_sub_bms c WHERE x.project_name=z.id AND a.id=z.project_name AND x.sp_id=b.id AND x.sub_work_new=c.id AND b.id=$sub_prj AND DATE(DATE_FORMAT (x.`created_on`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' GROUP BY x.reqno ORDER BY x.reqno asc";
        $result = mysqli_query($con,$test);

        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']=="" && $_GET['date1']!="" && $_GET['date2']!=""){

        $date1 = $_GET['date1'];
        $date2 = $_GET['date2'];

        $test = "SELECT x.*, a.pname, b.spname, c.sub_bms FROM prj_requisition x, prj_order z, prj_project a, prj_subproject b, prj_sub_bms c WHERE x.project_name=z.id AND a.id=z.project_name AND x.sp_id=b.id AND x.sub_work_new=c.id AND DATE(DATE_FORMAT (x.`created_on`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' GROUP BY x.reqno ORDER BY x.reqno asc";
        $result = mysqli_query($con,$test);

        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']=="" && $_GET['date1']!="" && $_GET['date2']==""){

        $date1 = $_GET['date1'];
        //$date2 = $_GET['date2'];

        $test = "SELECT x.*, a.pname, b.spname, c.sub_bms FROM prj_requisition x, prj_order z, prj_project a, prj_subproject b, prj_sub_bms c WHERE x.project_name=z.id AND a.id=z.project_name AND x.sp_id=b.id AND x.sub_work_new=c.id AND DATE(DATE_FORMAT (x.`created_on`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' GROUP BY x.reqno ORDER BY x.reqno asc";
        $result = mysqli_query($con,$test);

        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']=="" && $_GET['date1']=="" && $_GET['date2']!=""){

        //$date1 = date('Y-m-d');
        $date2 = $_GET['date2'];

        $test = "SELECT x.*, a.pname, b.spname, c.sub_bms FROM prj_requisition x, prj_order z, prj_project a, prj_subproject b, prj_sub_bms c WHERE x.project_name=z.id AND a.id=z.project_name AND x.sp_id=b.id AND x.sub_work_new=c.id AND DATE(DATE_FORMAT (x.`created_on`,'%Y-%m-%d')) <= '$date2' GROUP BY x.reqno ORDER BY x.reqno asc";
        $result = mysqli_query($con,$test);

        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']=="" && $_GET['date1']!="" && $_GET['date2']!=""){

        
        $project_id = $_GET['project_id'];
        $date1 = $_GET['date1'];
        $date2 = $_GET['date2'];

        $test = "SELECT x.*, a.pname, b.spname, c.sub_bms FROM prj_requisition x, prj_order z, prj_project a, prj_subproject b, prj_sub_bms c WHERE x.project_name=z.id AND a.id=z.project_name AND x.sp_id=b.id AND x.sub_work_new=c.id AND a.id=$project_id AND DATE(DATE_FORMAT (x.`created_on`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' GROUP BY x.reqno ORDER BY x.reqno asc";
        $result = mysqli_query($con,$test);

        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']!="" && $_GET['date1']=="" && $_GET['date2']==""){

        $sub_prj = $_GET['sub_prj'];

        $test = "SELECT x.*, a.pname, b.spname, c.sub_bms FROM prj_requisition x, prj_order z, prj_project a, prj_subproject b, prj_sub_bms c WHERE x.project_name=z.id AND a.id=z.project_name AND x.sp_id=b.id AND x.sub_work_new=c.id AND b.id=$sub_prj GROUP BY x.reqno ORDER BY x.reqno asc";
        $result = mysqli_query($con,$test);

        }
        else // For Normal
        {

        $result = mysqli_query($con,"SELECT x.*, a.pname, b.spname, c.sub_bms FROM prj_requisition x, prj_order z, prj_project a, prj_subproject b, prj_sub_bms c WHERE x.project_name=z.id AND a.id=z.project_name AND x.sp_id=b.id AND x.sub_work_new=c.id GROUP BY x.reqno ORDER BY x.reqno asc"); 

        }

      $count=mysqli_num_rows($result);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($result)) {
        //1
        if(isset($fetch->sub_bms)){$res1 = $fetch->sub_bms; } else {$res1 = 'No BMS available';}

        //2
        $qrt1 = mysqli_query($con,"SELECT SUM(final_qty) as fnq FROM prj_requisition_bom WHERE unique_id = '$fetch->unique_id' ");
        $ftc2 = mysqli_fetch_object($qrt1);

        $qrt2 = mysqli_query($con,"SELECT SUM(y.dispatched_qty_pr) as dsq FROM prj_dispatch_initial_pr_material y WHERE y.pr_no = '$fetch->reqno'");
        $ftc1 = mysqli_fetch_object($qrt2);


        $qry3 = mysqli_query($con,"SELECT x.created_on FROM prj_dispatch x, prj_dispatch_initial_pr_material y WHERE y.pr_no = '$fetch->reqno' AND x.`unique_id` = y.`unique_id` ORDER BY x.created_on DESC LIMIT 1 ");
        $ftc3 = mysqli_fetch_object($qry3);
        
        if(isset($ftc3->created_on)){$res2 = $ftc3->created_on;}else{$res2 = '';};

        //3
        if(isset($fetch->created_on) && isset($ftc3->created_on)){
        $start_dte = strtotime($fetch->created_on);
        $end_dte = strtotime($ftc3->created_on);
        $sec = $end_dte-$start_dte;
        $res = ceil($sec/86400);
        
        $res3 = $res." days";
        }else{$res3 = '';}

        //4
        if($ftc1->dsq>=$ftc2->fnq){ $res4 = "Completed"; } else { $res4 = "Pending"; }
                

                
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->reqno)
                                    ->setCellValue('C'.$row,$fetch->created_on)
                                    ->setCellValue('D'.$row,$fetch->pname)
                                    ->setCellValue('E'.$row,$fetch->spname)
                                    ->setCellValue('F'.$row,$res1)
                                    ->setCellValue('G'.$row,$res2)
                                    ->setCellValue('H'.$row,$res3)
                                    ->setCellValue('I'.$row,$res4);

            if($ftc1->dsq>=$ftc2->fnq){
            $styleArray = array(
            'font'  => array(
                'bold'  => true,
                'color' => array('rgb' => '008000')
            ));

            $objPHPExcel->getActiveSheet()->getStyle('I'.$row)->applyFromArray($styleArray);

            }else{

            $styleArray = array(
            'font'  => array(
                'bold'  => true,
                'color' => array('rgb' => 'FF0000')
            ));

            $objPHPExcel->getActiveSheet()->getStyle('I'.$row)->applyFromArray($styleArray);

            }

      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);

    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'PR No.')
                                  ->setCellValue('C4', 'DATE')
                                  ->setCellValue('D4', 'Project')
                                  ->setCellValue('E4', 'Sub Project')
                                  ->setCellValue('F4', 'Billing Milestone')
                                  ->setCellValue('G4', 'Complete Date')
                                  ->setCellValue('H4', 'Ageing')
                                  ->setCellValue('I4', 'Status');

    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    $result9 = mysqli_query($con,"SELECT id,pname FROM prj_project where id='$project_id'");
    $fetch9=mysqli_fetch_object($result9);
    }else{
    $project_id ="";  
    }
    if(isset($_GET['sub_prj']) && $_GET['sub_prj']!=""){
    $sub_prj = $_GET['sub_prj'];
    $result10 = mysqli_query($con,"SELECT id,spname FROM prj_subproject where id='$sub_prj'");
    $fetch10=mysqli_fetch_object($result10);
    }else{
    $sub_prj ="";  
    }
    if(isset($_GET['date1']) && $_GET['date1']!=""){
    $date_1 = $_GET['date1'];
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    }else{
    $date1 ="";  
    }
    if(isset($_GET['date2']) && $_GET['date2']!=""){
    $date_2 = $_GET['date2'];
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
    }else{
    $date2 ="";  
    }
  

if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']=="" && $_GET['date1']=="" && $_GET['date2']==""){
            $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Project Name: ($fetch9->pname)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']!="" && $_GET['date1']=="" && $_GET['date2']==""){

            $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Project Name: ($fetch9->pname) Sub Project:($fetch10->spname)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']!="" && $_GET['date1']!="" && $_GET['date2']==""){

            $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Project Name: ($fetch9->pname) Sub Project:($fetch10->spname) From Date:($date1)");
        }

        else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']!="" && $_GET['date1']!="" && $_GET['date2']!=""){
            $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Project Name: ($fetch9->pname) Sub Project:($fetch10->spname)");
            $objPHPExcel->getActiveSheet()->setCellValue('A2', "From Date:($date1) To date:($date2)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']!="" && $_GET['date1']!="" && $_GET['date2']!=""){

            $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Sub Project:($fetch10->spname)");
            $objPHPExcel->getActiveSheet()->setCellValue('A2', "From Date:($date1) To date:($date2)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']=="" && $_GET['date1']!="" && $_GET['date2']!=""){

            $objPHPExcel->getActiveSheet()->setCellValue('A2', "From Date:($date1) To date:($date2)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']=="" && $_GET['date1']!="" && $_GET['date2']==""){

            $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data  From Date:($date1)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']=="" && $_GET['date1']=="" && $_GET['date2']!=""){

            $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of From Start To date:($date2)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']=="" && $_GET['date1']!="" && $_GET['date2']!=""){

            $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Project Name: ($fetch9->pname)");
            $objPHPExcel->getActiveSheet()->setCellValue('A2', "From Date:($date1) To date:($date2)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']!="" && $_GET['date1']=="" && $_GET['date2']==""){

            $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Sub Project:($fetch10->spname)");

        }
        else // For Normal
        { 
            $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying All Data");
        }

}else{

    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    $result9 = mysqli_query($con,"SELECT id,pname FROM prj_project where id='$project_id'");
    $fetch9=mysqli_fetch_object($result9);
    }else{
    $project_id ="";  
    }
    if(isset($_GET['sub_prj']) && $_GET['sub_prj']!=""){
    $sub_prj = $_GET['sub_prj'];
    $result10 = mysqli_query($con,"SELECT id,spname FROM prj_subproject where id='$sub_prj'");
    $fetch10=mysqli_fetch_object($result10);
    }else{
    $sub_prj ="";  
    }
    if(isset($_GET['date1']) && $_GET['date1']!=""){
    $date_1 = $_GET['date1'];
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    }else{
    $date1 ="";  
    }
    if(isset($_GET['date2']) && $_GET['date2']!=""){
    $date_2 = $_GET['date2'];
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
    }else{
    $date2 ="";  
    }

    if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']=="" && $_GET['date1']=="" && $_GET['date2']==""){
            $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Project Name: ($fetch9->pname)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']!="" && $_GET['date1']=="" && $_GET['date2']==""){

            $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Project Name: ($fetch9->pname) Sub Project:($fetch10->spname)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']!="" && $_GET['date1']!="" && $_GET['date2']==""){

            $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Project Name: ($fetch9->pname) Sub Project:($fetch10->spname) From Date:($date1)");
        }

        else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']!="" && $_GET['date1']!="" && $_GET['date2']!=""){
            $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Project Name: ($fetch9->pname) Sub Project:($fetch10->spname)");
            $objPHPExcel->getActiveSheet()->setCellValue('A2', "From Date:($date1) To date:($date2)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']!="" && $_GET['date1']!="" && $_GET['date2']!=""){

            $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Sub Project:($fetch10->spname)");
            $objPHPExcel->getActiveSheet()->setCellValue('A2', "From Date:($date1) To date:($date2)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']=="" && $_GET['date1']!="" && $_GET['date2']!=""){

            $objPHPExcel->getActiveSheet()->setCellValue('A2', "From Date:($date1) To date:($date2)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']=="" && $_GET['date1']!="" && $_GET['date2']==""){

            $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data  From Date:($date1)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']=="" && $_GET['date1']=="" && $_GET['date2']!=""){

            $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of From Start To date:($date2)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['sub_prj']=="" && $_GET['date1']!="" && $_GET['date2']!=""){

            $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Project Name: ($fetch9->pname)");
            $objPHPExcel->getActiveSheet()->setCellValue('A2', "From Date:($date1) To date:($date2)");
        }
        else if(isset($_GET['project_id'])&&$_GET['project_id']== "" && $_GET['sub_prj']!="" && $_GET['date1']=="" && $_GET['date2']==""){

            $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Sub Project:($fetch10->spname)");

        }
        else // For Normal
        { 
            $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying All Data");
        }

        $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show');

}


    header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
    header("Content-Disposition: attachment; filename=".$filename);
  header('Cache-control: max-age=0');
     
    
    $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
  $file->save('PHP://output');
exit();
?>

