<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
$filename="work_register".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      $orgntn = $_GET['orgntn'];
      $state = $_GET['state'];
      $project_id = $_GET['project_id'];
      $sproject_id = $_GET['sproject_id'];
      if($_GET['orgntn']== "" && $_GET['state']=="" && $_GET['project_id']=="" && $_GET['sproject_id']==""){
          $ord_sql1="SELECT A.*, B.organisation as orgnname , C.pname as prj_name, D.companynm as client_name,F.sname AS state_name, H.spname AS sub_project FROM prj_order A 
              LEFT JOIN prj_organisation B ON A.orgn_name = B.id
              LEFT JOIN prj_project C ON A.project_name = C.id
              LEFT JOIN fin_customers D ON A.client_name = D.id
              LEFT JOIN main_state F ON F.id = D.bilstate
              LEFT JOIN prj_order_details G ON G.unique_id = A.unique_id
              LEFT JOIN prj_subproject H ON H.id = G.sp_name
              WHERE A.status='1' ORDER BY A.id DESC";
        $result = mysqli_query($con,$ord_sql1);
        }else{

        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
        //echo "hii";exit;
        $date1=$_GET['date1'];
        $date2=$_GET['date2'];
        //$dtstmt="AND DATE(A.issudt) BETWEEN '$date1' AND '$date2'";
        }else{
        $dtstmt="AND 1=1";
        }
        

        if(isset($_GET['orgntn']) && $_GET['orgntn']!=''){
        $srch_org_id=$_GET['orgntn'];
        $orgstmt=" B.id=".$srch_org_id."";
        }else{
        $orgstmt="1=1";   
        }

        if(isset($_GET['state']) && $_GET['state']!=''){
        $state_id=$_GET['state'];
        $statehead="AND F.id=".$state_id."";
        }else{
        $statehead="AND 1=1"; 
        }

        if(isset($_GET['project_id']) && $_GET['project_id']!=''){
        $prj_id=$_GET['project_id'];
        $projectsearch="AND C.id=".$prj_id."";
        }else {
        $projectsearch="AND 1=1";
        }
        if(isset($_GET['sproject_id']) && $_GET['sproject_id']!=''){
        $sproject_id=$_GET['sproject_id'];
        $sprojectsearch="AND H.id=".$sproject_id."";
        }else {
        $sprojectsearch="AND 1=1";
        }

        $ord_sql1="SELECT A.*, B.organisation as orgnname , C.pname as prj_name, D.companynm as client_name,F.sname AS state_name, H.spname AS sub_project FROM prj_order A 
              LEFT JOIN prj_organisation B ON A.orgn_name = B.id
              LEFT JOIN prj_project C ON A.project_name = C.id
              LEFT JOIN fin_customers D ON A.client_name = D.id
              LEFT JOIN main_state F ON F.id = D.bilstate
              LEFT JOIN prj_order_details G ON G.unique_id = A.unique_id
              LEFT JOIN prj_subproject H ON H.id = G.sp_name
              WHERE A.status='1' AND $orgstmt $statehead $projectsearch $sprojectsearch ORDER BY A.id DESC";
        $result = mysqli_query($con,$ord_sql1);
        }

      $count=mysqli_num_rows($result);
      if($count>0){
      $row=5;
      $i = 1;
      while ($nwobj= mysqli_fetch_object($result)) {

        $o_id=$nwobj->id;
        $sql1="SELECT * FROM prj_requisition WHERE project_name='$o_id' ORDER BY id DESC LIMIT 0,1";
        $qry=mysqli_query($con,$sql1);
        if(mysqli_num_rows($qry)>0){
        $nwobj1=mysqli_fetch_object($qry);
        $rquest_no = $nwobj1->reqno;
        }else{
        $rquest_no = "";  
        }
        if($rquest_no!=""){
        $sql2="SELECT * FROM prj_quote_material_vitual_table WHERE pr_no='$rquest_no' ORDER BY id DESC LIMIT 0,1";
        $result2 = mysqli_query($con,$sql2);
        $nwobj2 = mysqli_fetch_array($result2);
        $v_unique_id=$nwobj2['unique_id'];
        }else{
        $v_unique_id="";  
        }

        if($v_unique_id!=""){
        $sql4="SELECT * FROM prj_dispatch WHERE ref_unq_id='$v_unique_id'";
        $result4 = mysqli_query($con,$sql4);
        $nwobj4 = mysqli_fetch_array($result4);
        $d_inv_no=$nwobj4['inv_no'];
        }else{
        $d_inv_no="";
        }

        if($d_inv_no!=""){
        $sql5="SELECT * FROM prj_mrn WHERE inv_no='$d_inv_no'";
        $result5 = mysqli_query($con,$sql5);
        $nwobj5 = mysqli_fetch_array($result5);
        $m_arrival_dte=$nwobj5['arrival_dte'];
        $sql6="SELECT x.*,y.`material_name` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`mrn_matid`=y.`id` AND x.`status` = '1' AND x.`unique_id`='$nwobj5[id]'";
        $result6 = mysqli_query($con,$sql6);
        $nwobj6 = mysqli_fetch_array($result6);
        $mrn_uom=$nwobj6['mrn_uom'];
        $mrn_qty_recv=$nwobj6['mrn_qty_recv'];
        }else{
        $m_arrival_dte="";
        $mrn_uom="";
        $mrn_qty_recv="";
        }
                
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$nwobj->orgnname)
                                    ->setCellValue('C'.$row,$nwobj->state_name)
                                    ->setCellValue('D'.$row,$nwobj->prj_name)
                                    ->setCellValue('E'.$row,$nwobj->prj_name)
                                    ->setCellValue('F'.$row,$nwobj->client_name)
                                    ->setCellValue('G'.$row," ")
                                    ->setCellValue('H'.$row,$rquest_no)
                                    ->setCellValue('I'.$row," ")
                                    ->setCellValue('J'.$row," ")
                                    ->setCellValue('K'.$row," ")
                                    ->setCellValue('L'.$row,$m_arrival_dte)
                                    ->setCellValue('M'.$row,$mrn_uom)
                                    ->setCellValue('N'.$row,$mrn_qty_recv)
                                    ->setCellValue('O'.$row," ")
                                    ->setCellValue('P'.$row," ")
                                    ->setCellValue('Q'.$row," ")
                                    ->setCellValue('R'.$row," ")
                                    ->setCellValue('S'.$row," ")
                                    ->setCellValue('T'.$row," ")
                                    ->setCellValue('U'.$row," ")
                                    ->setCellValue('V'.$row," ")
                                    ->setCellValue('X'.$row," ")
                                    ->setCellValue('Y'.$row," ")
                                    ->setCellValue('Z'.$row," ");
      $i++;
      $row++;
    }
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'Organisation Name')
                                  ->setCellValue('C4', 'State')
                                  ->setCellValue('D4', 'Project Name')
                                  ->setCellValue('E4', 'Project Name')
                                  ->setCellValue('F4', 'Client Name')
                                  ->setCellValue('G4', 'CC')
                                  ->setCellValue('H4', 'Company PR No.')
                                  ->setCellValue('I4', 'Project PR no.')
                                  ->setCellValue('J4', 'Sub PR')
                                  ->setCellValue('K4', 'PR/SUBPR Name')
                                  ->setCellValue('L4', 'Material Recv DT')
                                  ->setCellValue('M4', 'UOM')
                                  ->setCellValue('N4', 'QTY RECV')
                                  ->setCellValue('O4', 'MATERIAL DISTRIBUTION DT')
                                  ->setCellValue('P4', 'TAT')
                                  ->setCellValue('Q4', 'AGE')
                                  ->setCellValue('R4', 'WORK START DT')
                                  ->setCellValue('S4', 'TAT')
                                  ->setCellValue('T4', 'AGE')
                                  ->setCellValue('U4', 'WORK COMP DT')
                                  ->setCellValue('V4', 'TAT')
                                  ->setCellValue('W4', 'AGE')
                                  ->setCellValue('X4', 'COMP QTY')
                                  ->setCellValue('Z4', 'PEND QTY');

  

if(isset($_GET['project_id'])){
$project_id = $_GET['project_id'];
}else{
$project_id ="";  
}
if(isset($_GET['orgntn'])){
$orgntn = $_GET['orgntn'];
}else{
$orgntn ="";  
}

if(isset($_GET['state'])){
$state = $_GET['state'];
}else{
$state ="";  
}
if(isset($_GET['sproject_id'])){
$sproject_id = $_GET['sproject_id'];
}else{
$sproject_id ="";  
}
if($project_id!="" || $state!="" || $sproject_id!="" ||$orgntn!=""){
  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of");
  if($orgntn!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE id='$orgntn'");
  $fetch9=mysqli_fetch_object($result9);

  $objPHPExcel->getActiveSheet()->setCellValue('D1', "Godown Name: ($fetch9->organisation)");

  }
  if($state!=""){
  $result11 = mysqli_query($con,"SELECT * FROM main_state WHERE id='$state'");
  $fetch11=mysqli_fetch_object($result11);

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "State Name: ($fetch11->sname)");

  }
  if($project_id!=""){
  $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$project_id'");
  $fetch10=mysqli_fetch_object($result10);

  $objPHPExcel->getActiveSheet()->setCellValue('A3', "Project Name: ($fetch10->pname)");

  }
  if($sproject_id!=""){
  $result12 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$sproject_id'");
  $fetch12=mysqli_fetch_object($result12);
  if($project_id!=""){
  $objPHPExcel->getActiveSheet()->setCellValue('D3', "Sub Project Name: ($fetch12->spname)");
  }else{
  $objPHPExcel->getActiveSheet()->setCellValue('A3', "Sub Project Name: ($fetch12->spname)");  
  }

  }
}
}
else{
if(isset($_GET['project_id'])){
$project_id = $_GET['project_id'];
}else{
$project_id ="";  
}
if(isset($_GET['orgntn'])){
$orgntn = $_GET['orgntn'];
}else{
$orgntn ="";  
}

if(isset($_GET['state'])){
$state = $_GET['state'];
}else{
$state ="";  
}
if(isset($_GET['sproject_id'])){
$sproject_id = $_GET['sproject_id'];
}else{
$sproject_id ="";  
}
if($project_id!="" || $state!="" || $sproject_id!="" ||$orgntn!=""){
  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of");
  if($orgntn!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE id='$orgntn'");
  $fetch9=mysqli_fetch_object($result9);

  $objPHPExcel->getActiveSheet()->setCellValue('D1', "Godown Name: ($fetch9->organisation)");

  }
  if($state!=""){
  $result11 = mysqli_query($con,"SELECT * FROM main_state WHERE id='$state'");
  $fetch11=mysqli_fetch_object($result11);

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "State Name: ($fetch11->sname)");

  }
  if($project_id!=""){
  $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$project_id'");
  $fetch10=mysqli_fetch_object($result10);

  $objPHPExcel->getActiveSheet()->setCellValue('A3', "Project Name: ($fetch10->pname)");

  }
  if($sproject_id!=""){
  $result12 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$sproject_id'");
  $fetch12=mysqli_fetch_object($result12);
  if($project_id!=""){
  $objPHPExcel->getActiveSheet()->setCellValue('E3', "Sub Project Name: ($fetch12->spname)");
  }else{
  $objPHPExcel->getActiveSheet()->setCellValue('A3', "Sub Project Name: ($fetch12->spname)");  
  }

  }
}
$objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
} 



  header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
  header("Content-Disposition: attachment; filename=".$filename);
  header('Cache-control: max-age=0');
   
  
  $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
  $file->save('PHP://output');
exit();
?>

