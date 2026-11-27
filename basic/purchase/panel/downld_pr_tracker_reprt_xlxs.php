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
                    
        $pr_type = $_GET['pr_type'];
        if(isset($_GET['emp_id']) && $_GET['emp_id']!=''){
        $emp_id=$_GET['emp_id'];
        $srch_emp="AND b.id='$emp_id'";
        }else{
        $srch_emp="AND 1=1";   
        }
        if($pr_type=="EPC"){
        $sql="SELECT x.*, a.`approval_date`, b.`fullname` FROM `prj_requisition` x, `prj_req_approval` a, `mstr_emp` b WHERE x.`unique_id` = a.`unique_id` AND x.`req_person` = b.`id` $srch_emp AND x.`project_type` in('EPC', 'Office')  AND a.`approve` NOT IN('0') GROUP BY x.`reqno` ORDER BY x.`reqno` asc";
        }else if($pr_type=="CMC"){
        $sql = "SELECT x.*, b.`fullname` FROM `main_pr_req` x, `mstr_emp` b WHERE x.`contact_person` = b.`id` $srch_emp AND x.`approval` = '2' GROUP BY x.`cmcpr_no` ORDER BY x.`cmcpr_no` asc";
        } else if($pr_type=="RESCOCMC"){
        $sql = "SELECT x.*,  b.`fullname` FROM `resco_pr_req` x, `mstr_emp` b WHERE x.`contact_person` = b.`id` $srch_emp AND x.`approval` = '2' GROUP BY x.`rescopr_no` ORDER BY x.`rescopr_no` asc";
        }else if($pr_type=="ASSETS"){
        $sql="SELECT x.*, y.`date` as approve_date,  b.`fullname` FROM `aset_pr` x, `aset_req_details` y, `mstr_emp` b WHERE x.`req_by` = b.`id` $srch_emp AND x.`status` = '1' AND x.id = y.asset_id GROUP BY x.`aset_pr_no` ORDER BY x.`aset_pr_no` asc";
        }
        $ftqry = mysqli_query($con,$sql);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {

        if($pr_type=="EPC"){

        $pr_no=$fetch->reqno;
        $pr_type1=$fetch->project_type;
        if($fetch->created_on!=""){
        $created_date=date('d-m-Y',strtotime($fetch->created_on));
        }else{
        $created_date="";
        }

        if($fetch->approval_date!=""){
        $approve_date=date('d-m-Y',strtotime($fetch->approval_date));
        }else{
        $approve_date="";
        }

        $qrt1 = mysqli_query($con,"SELECT SUM(x.`final_qty`) as fnq FROM prj_requisition_bom x, prj_requisition y WHERE x.`unique_id` = y.`unique_id`AND y.`project_type` in('EPC', 'Office')  AND x.`unique_id` = '$fetch->unique_id' ");
        $cnt1=mysqli_num_rows($qrt1);
        if($cnt1>0){
        $ftc2 = mysqli_fetch_object($qrt1);
        }
        $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'EPC' AND y.`pr_no` = '$fetch->reqno'") ;
        $cnt2=mysqli_num_rows($qrt2);
        if($cnt2>0){            
        $ftc1 = mysqli_fetch_object($qrt2);
        }

        $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'EPC' AND x.`pr_no` = '$fetch->reqno' ORDER BY a.`created_on` DESC");
        $cnt3=mysqli_num_rows($qrt3);
        if($cnt3>0){ 
        $ftc3 = mysqli_fetch_object($qrt3);
        }
        if($cnt1>0 && $cnt2>0 && $cnt3>0){
            if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
            $complete_date = date('d-m-Y', strtotime($ftc3->created_on));
            }else{
            $complete_date = ""; 
            }
        }
        else{
        $complete_date = "";
        }

        if($cnt1>0 || $cnt2>0){
            if($ftc1->dsq==0) { $sts = "Pending"; } else if($ftc1->dsq>=$ftc2->fnq){ $sts = "Completed"; } else{ $sts = "In Progress";} 
        }else{
        $sts = "";
        }

        if($cnt1>0 && $cnt2>0 && $cnt3>0){
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

        $start_dte = new DateTime($fetch->approval_date);
        $end_dte = new DateTime($ftc3->created_on);
        $interval = $start_dte->diff($end_dte);
        $ageing = $interval->days." days";
        }
        }else{
        $to_dte = date('Y-m-d h:i:s');
        $start_dte = new DateTime($fetch->approval_date);
        $end_dte = new DateTime($to_dte);            
        $interval = $start_dte->diff($end_dte);
        $ageing = $interval->days." days";
        }
        }

        if($pr_type=="CMC"){

        $pr_no=$fetch->cmcpr_no;
        $pr_type1="CMC";
        if($fetch->present_date!=""){
        $created_date=date('d-m-Y',strtotime($fetch->present_date));
        }else{
        $created_date="";
        }


        $qrt4 = mysqli_query($con,"SELECT x.`approve_dt` as approve_date FROM main_approval_accept x, main_pr_req y WHERE x.`rel_id` = y.`id` AND x.`id` = '$fetch->id' GROUP BY x.`id` DESC ");
        $cnt4=mysqli_num_rows($qrt4);
        if($cnt4>0){
        $ftc4 = mysqli_fetch_object($qrt4);
        $approve_date=date('d-m-Y',strtotime($ftc4->approve_date));
        }else{
        $approve_date="";
        }

        $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM main_pr_req_detail x, main_pr_req y WHERE x.`rel_id` = y.`id` AND x.`rel_id` = '$fetch->id' ");
        $cnt1=mysqli_num_rows($qrt1);
        if($cnt1>0){
        $ftc2 = mysqli_fetch_object($qrt1);
        }
        $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'CMC' AND y.`pr_no` = '$fetch->cmcpr_no'") ; 
        $cnt2=mysqli_num_rows($qrt2);
        if($cnt2>0){            
        $ftc1 = mysqli_fetch_object($qrt2);
        }

        $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'CMC' AND x.`pr_no` = '$fetch->cmcpr_no' ORDER BY a.`created_on` DESC");
        $cnt3=mysqli_num_rows($qrt3);
        if($cnt3>0){ 
        $ftc3 = mysqli_fetch_object($qrt3);
        }
        if($cnt1>0 && $cnt2>0 && $cnt3>0){
            if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
            $complete_date = date('d-m-Y', strtotime($ftc3->created_on));
            }else{
            $complete_date = ""; 
            }
        }
        else{
        $complete_date = "";
        }

        if($cnt1>0 || $cnt2>0){
        if($ftc1->dsq==0) { $sts = "Pending"; } else if($ftc1->dsq>=$ftc2->fnq){ $sts = "Completed"; } else{ $sts = "In Progress"; }
        }else{
        $sts = "";
        }

        if($cnt1>0 && $cnt2>0 && $cnt3>0){
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

        $start_dte = new DateTime($ftc4->approve_date);
        $end_dte = new DateTime($ftc3->created_on);
        $interval = $start_dte->diff($end_dte);
        $ageing = $interval->days." days";
        }
        }else{
        $to_dte = date('Y-m-d h:i:s');
        $start_dte = new DateTime($ftc4->approve_date);
        $end_dte = new DateTime($to_dte);            
        $interval = $start_dte->diff($end_dte);
        $ageing = $interval->days." days";
        }

        }

        if($pr_type=="RESCOCMC"){

        $pr_no=$fetch->rescopr_no;
        $pr_type1="CMC";
        if($fetch->present_date!=""){
        $created_date=date('d-m-Y',strtotime($fetch->present_date));
        }else{
        $created_date="";
        }


        $qrt4 = mysqli_query($con,"SELECT x.`approve_dt` as approve_date FROM resco_approval_accept x, resco_pr_req y WHERE x.`rel_id` = y.`id` AND x.`id` = '$fetch->id' GROUP BY x.`id` DESC ");
        $cnt4=mysqli_num_rows($qrt4);
        if($cnt4>0){
        $ftc4 = mysqli_fetch_object($qrt4);
        $approve_date=date('d-m-Y',strtotime($ftc4->approve_date));
        }else{
        $approve_date="";
        }

        $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM resco_pr_req_details x, resco_pr_req y WHERE x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$fetch->unique_id' ");
        $cnt1=mysqli_num_rows($qrt1);
        if($cnt1>0){
        $ftc2 = mysqli_fetch_object($qrt1);
        }
        $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'RESCO CMC' AND y.`pr_no` = '$fetch->rescopr_no'") ;
        $cnt2=mysqli_num_rows($qrt2);
        if($cnt2>0){            
        $ftc1 = mysqli_fetch_object($qrt2);
        }

        $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'RESCO CMC' AND x.`pr_no` = '$fetch->rescopr_no' ORDER BY a.`created_on` DESC");
        $cnt3=mysqli_num_rows($qrt3);
        if($cnt3>0){ 
        $ftc3 = mysqli_fetch_object($qrt3);
        }

        if($cnt1>0 && $cnt2>0 && $cnt3>0){
           if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
            $complete_date = date('d-m-Y', strtotime($ftc3->created_on));
            }
            else{
            $complete_date = "";
            }
        }
        else{
        $complete_date = "";
        }

        if($cnt1>0 || $cnt2>0){
        if($ftc1->dsq==0) { $sts = "Pending"; } else if($ftc1->dsq>=$ftc2->fnq){ $sts = "Completed"; } else{ $sts = "In Progress"; }
        }else{
        $sts = "";
        }

        if($cnt1>0 && $cnt2>0 && $cnt3>0){
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

        $start_dte = new DateTime($ftc4->approve_date);
        $end_dte = new DateTime($ftc3->created_on);
        $interval = $start_dte->diff($end_dte);
        $ageing = $interval->days." days";
        }
        }else{
        $to_dte = date('Y-m-d h:i:s');
        $start_dte = new DateTime($ftc4->approve_date);
        $end_dte = new DateTime($to_dte);            
        $interval = $start_dte->diff($end_dte);
        $ageing = $interval->days." days";
        }

        }

        if($pr_type=="ASSETS"){

        $pr_no=$fetch->aset_pr_no;
        $pr_type1="CMC";

        if($fetch->created_on!=""){
        $created_date=date('d-m-Y',strtotime($fetch->created_on));
        }else{
        $created_date="";
        }

        if($fetch->approval_date!=""){
        $approve_date=date('d-m-Y',strtotime($fetch->approval_date));
        }else{
        $approve_date="";
        }

        $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM aset_pr_detail x, aset_pr y WHERE x.`last_id` = y.`id` AND x.`id` = '$fetch->id' ");
        $cnt1=mysqli_num_rows($qrt1);
        if($cnt1>0){
        $ftc2 = mysqli_fetch_object($qrt1);
        }
        $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'ASSETS' AND y.`pr_no` = '$fetch->aset_pr_no'") ;       
        $cnt2=mysqli_num_rows($qrt2);
        if($cnt2>0){            
        $ftc1 = mysqli_fetch_object($qrt2);
        }

        $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'ASSETS' AND x.`pr_no` = '$fetch->aset_pr_no' ORDER BY a.`created_on` DESC");
        $cnt3=mysqli_num_rows($qrt3);
        if($cnt3>0){ 
        $ftc3 = mysqli_fetch_object($qrt3);
        }
        if($cnt1>0 && $cnt2>0 && $cnt3>0){
            if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
            $complete_date = date('d-m-Y', strtotime($ftc3->created_on));
            }else{
            $complete_date = "";   
            }
        }
        else{
        $complete_date = "";
        }

        if($cnt1>0 || $cnt2>0 || $cnt3>0){
        if($ftc1->dsq==0) { $sts = "Pending"; } else if($ftc1->dsq>=$ftc2->fnq){ $sts = "Completed"; } else{ $sts = "In Progress"; }
        }else{
        $sts = "";
        }

        if($cnt1>0 && $cnt2>0 && $cnt3>0){
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($fetch->approve_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            $ageing = $interval->days." days";
            }
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($fetch->approve_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            $ageing = $interval->days." days";
            }

        }
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$pr_no)
                                    ->setCellValue('C'.$row,$created_date)
                                    ->setCellValue('D'.$row,$pr_type1)
                                    ->setCellValue('E'.$row,$fetch->fullname)
                                    ->setCellValue('F'.$row,$approve_date)
                                    ->setCellValue('G'.$row,$complete_date)
                                    ->setCellValue('H'.$row,$sts)
                                    ->setCellValue('I'.$row,$ageing);
                                   

        $i++;
        $row++;
        }
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(30);

        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                      ->setCellValue('B4', 'PR No.')
                                      ->setCellValue('C4', 'PR Date')
                                      ->setCellValue('D4', 'PR Type')
                                      ->setCellValue('E4', 'Request By')
                                      ->setCellValue('F4', 'Approved Date')
                                      ->setCellValue('G4', 'Complete Date')
                                      ->setCellValue('H4', 'Status')
                                      ->setCellValue('I4', 'Ageing');

  
    if(isset($_GET['pr_type']) && $_GET['pr_type']!=""){
    $pr_type = $_GET['pr_type'];
    }else{
    $pr_type ="";  
    }
    if(isset($_GET['emp_id']) && $_GET['emp_id']!=""){
    $emp_id = $_GET['emp_id'];
    }else{
    $emp_id ="";  
    }

    if($_GET['pr_type'] != "" || $_GET['emp_id'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($emp_id!=""){
    $emp_sql = "SELECT id,fullname FROM mstr_emp WHERE id='$emp_id' AND status='1'";
    $result11 = mysqli_query($con,$emp_sql);
    $fetch11=mysqli_fetch_object($result11);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch11->fullname)");

    }
    if($pr_type!=""){
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"PR Type:($pr_type)");
    }
    }
}
else{
    if(isset($_GET['pr_type']) && $_GET['pr_type']!=""){
    $pr_type = $_GET['pr_type'];
    }else{
    $pr_type ="";  
    }
    if(isset($_GET['emp_id']) && $_GET['emp_id']!=""){
    $emp_id = $_GET['emp_id'];
    }else{
    $emp_id ="";  
    }

    if($_GET['pr_type'] != "" || $_GET['emp_id'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($emp_id!=""){
    $emp_sql = "SELECT id,fullname FROM mstr_emp WHERE id='$emp_id' AND status='1'";
    $result11 = mysqli_query($con,$emp_sql);
    $fetch11=mysqli_fetch_object($result11);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch11->fullname)");

    }
    if($pr_type!=""){
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"PR Type:($pr_type)");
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

