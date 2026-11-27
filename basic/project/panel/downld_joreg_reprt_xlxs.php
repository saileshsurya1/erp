<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once('function.php');
error_reporting(0); 
 ?>
<?php 
require_once('../PHPExcel/Classes/PHPExcel.php');
require_once('../PHPExcel/Classes/PHPExcel/Helper/HTML.php');
?>
<?php
$objPHPExcel= new PHPExcel();
$filename="job_oder_reg".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      if($_GET['project_id'] == "" && $_GET['orgntn'] == "" && $_GET['state'] == "" && $_GET['vendor'] == "" && $_GET['mast_emp'] == "" && $_GET['date1'] == "" && $_GET['date2'] == ""  && $_GET['status'] == ""){
          $ord_sql1="SELECT A.*,B.pname as proj_name,C.sname as state_name,D.vendor_name as vendor_name,E.organisation as orgn_name,F.fullname as emp_name1, G.fullname as emp_name2 FROM prj_joborder_req A 
              LEFT JOIN prj_project B ON A.proj_id = B.id
              LEFT JOIN main_state C ON A.state = C.id
              LEFT JOIN prj_vendor D ON A.vendor = D.id
              LEFT JOIN prj_organisation E ON A.orgn = E.id
              LEFT JOIN mstr_emp F ON A.first_stage_approve_by = F.id
              LEFT JOIN mstr_emp G ON A.second_stage_approve_by = G.id
              ORDER BY A.id ASC";
        $result = mysqli_query($con,$ord_sql1);
        }else{

        if($_GET['project_id'] != "" || $_GET['orgntn'] != "" || $_GET['state'] != "" || $_GET['vendor'] != "" || $_GET['mast_emp'] != "" || $_GET['date1'] != ""|| $_GET['date2'] != ""  || $_GET['status'] != ""){
        //echo "hii";exit;
        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                    //echo "hii";exit;
                    $date1=$_GET['date1'];
                    $date2=$_GET['date2'];
                    $dtstmt="AND DATE(A.jondt) BETWEEN '$date1' AND '$date2'";
                    }else{
                    $dtstmt="AND 1=1";
                    }

                    if(isset($_GET['orgntn']) && $_GET['orgntn']!=''){
                    $srch_org_id=$_GET['orgntn'];
                    $orgstmt=" E.id=".$srch_org_id."";
                    }else{
                    $orgstmt="1=1";   
                    }
                    
                    if(isset($_GET['vendor']) && $_GET['vendor']!=''){
                    $srch_vendor_id=$_GET['vendor'];
                    $vendstmt="AND D.id=".$srch_vendor_id."";
                    }else{
                    $vendstmt="AND 1=1";   
                    }

                    if(isset($_GET['mast_emp']) && $_GET['mast_emp']!=''){
                    $srch_emp=$_GET['mast_emp'];
                    $empstmt="AND A.req_by LIKE '%".$srch_emp."%'";
                    }else{
                    $empstmt="AND 1=1";   
                    }

                    if(isset($_GET['state']) && $_GET['state']!=''){
                    $state_id=$_GET['state'];
                    $statehead="AND C.id=".$state_id."";
                    }else{
                    $statehead="AND 1=1"; 
                    }

                    if(isset($_GET['project_id']) && $_GET['project_id']!=''){
                    $prj_id=$_GET['project_id'];
                    $projectsearch="AND B.id=".$prj_id."";
                    }else {
                    $projectsearch="AND 1=1";
                    }

                    if(isset($_GET['status']) && $_GET['status']!=''){
                    $status=$_GET['status'];
                    $statussearch="AND A.jo_status=".$status."";
                    }else {
                    $statussearch="AND 1=1";
                    }

        $ord_sql1="SELECT A.*,B.pname as proj_name,C.sname as state_name,D.vendor_name as vendor_name,E.organisation as orgn_name,F.fullname as emp_name1, G.fullname as emp_name2 FROM prj_joborder_req A 
            LEFT JOIN prj_project B ON A.proj_id = B.id
            LEFT JOIN main_state C ON A.state = C.id
            LEFT JOIN prj_vendor D ON A.vendor = D.id
            LEFT JOIN prj_organisation E ON A.orgn = E.id
            LEFT JOIN mstr_emp F ON A.first_stage_approve_by = F.id
            LEFT JOIN mstr_emp G ON A.second_stage_approve_by = G.id
            WHERE $orgstmt $statehead $empstmt $projectsearch $vendstmt $statussearch $dtstmt ORDER BY A.id";
        $result = mysqli_query($con,$ord_sql1);
        }
        }

      $count=mysqli_num_rows($result);
      if($count>0){
      $row=6;
      $i = 1;
      while ($nwobj= mysqli_fetch_object($result)) {

        $jondts = $nwobj->jondt;
        // if($jondt!=0000-00-00){
        // $jondts = date('d-m-Y',strtotime($jondt));
        // }else{
        // $jondts ="";  
        // }
        $vendor_contact = getDtls($con,'vendor_contact','prj_vendor','id',$nwobj->vendor);
        $orgn = $nwobj->orgn;
        $state = $nwobj->state;
        $adrs = 'Billing Address';
        if($orgn!="" && $state!="" && $adrs!=""){
        $cmpnygst = getDtls1($con,'gst_no','pur_address','org_id',$orgn,'sid',$state,'addrss_type',$adrs);

        $org_pan1 = substr($cmpnygst, 2);
        $org_pan = substr($org_pan1, 0, -3);
        }else{
        $cmpnygst ="";
        $org_pan ="";  
        }

        $joborder_type =$nwobj->joborder_type;
        $uniqval_val = $nwobj->uniqval;
        if($joborder_type==1)
        {
            $sql2="select x.*,y.sub_bms from prj_joborder_req_dtls x, prj_sub_bms y where x.uniqcode='$uniqval_val' AND x.bm = y.id GROUP BY x.sub_proj_id";
            $result2 = mysqli_query($con,$sql2);
        }
        else{
            $sql2="select x.*,y.sub_bms from prj_joborder_req_dtls x, prj_sub_bms_rate y where x.uniqcode='$uniqval_val' AND x.bm = y.id GROUP BY x.sub_proj_id";
            $result2 = mysqli_query($con,$sql2); 
        }
        $sub_proj_no=mysqli_num_rows($result2);
        if($sub_proj_no>0){
        $fetchp1=mysqli_fetch_object($result2);
        $sub_proj_id = $fetchp1->sub_proj_id;
        $sub_proj = getDtls($con,'spname','prj_subproject','id',$sub_proj_id);
        }else{
        $sub_proj = "";
        }

        $uniqval=$nwobj->uniqval;
        $count_uniqval="select sum(total) as tot from prj_joborder_req_dtls where uniqcode='$uniqval'";

        
        $sql1="SELECT * FROM prj_joborder_req_dtls where uniqcode='$uniqval'";
        $query1=mysqli_query($con,$sql1);
        $num_row_d=mysqli_num_rows($query1);
        $ttl_amount=0;
        while($row1=mysqli_fetch_object($query1)){
            $t_amount=($row1->qty * $row1->unit_price)+$row1->gstval;
            $ttl_amount=$ttl_amount+$t_amount;
            $tl_amount=$ttl_amount;
        }
        $total_amount=$tl_amount+$nwobj->load_chrg;
        //print_r($rows);
        if($num_row_d==0){
        $num_row1=1; 
        }else{
        $num_row1 = $num_row_d;  
        }
        $joid=$nwobj->id;
        $sql_approve="SELECT * from  prj_project_aprrove where prjo_id='$joid' AND status!=0 AND status!=1";
        $resultapp = mysqli_query($con,$sql_approve);
        $resultapp_no = mysqli_num_rows($resultapp);
        if($resultapp_no>0){
        $stg_1="NA";
        $stg_2="NA";
        while($ftchappv = mysqli_fetch_object($resultapp)){
            if($ftchappv->approve_by==16){
            $stg_1=$ftchappv->approve_date; 
            }
            if($ftchappv->approve_by==18){
               $stg_2=$ftchappv->approve_date;
            }
        }
        
        }else{
        $stg_1="NA";
        $stg_2="NA";
        }

        if($nwobj->jo_status==0){
            $remark = "Active";
        }elseif($nwobj->jo_status==1){
            $remark = "Cancelled";
        }elseif($nwobj->jo_status==2){
            $remark = "Closed";
        }
         //$row_n = ($row+$num_row1)-1;      
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$nwobj->proj_name)
                                    ->setCellValue('C'.$row,$sub_proj)
                                    ->setCellValue('D'.$row,$nwobj->state_name)
                                    ->setCellValue('E'.$row,$nwobj->vendor_name)
                                    ->setCellValue('F'.$row,$nwobj->jon)
                                    ->setCellValue('G'.$row,$jondts)
                                    ->setCellValue('H'.$row,$nwobj->addr)
                                    ->setCellValue('I'.$row,$vendor_contact)
                                    ->setCellValue('J'.$row,$nwobj->gst_no)
                                    ->setCellValue('K'.$row,$nwobj->pan)
                                    ->setCellValue('L'.$row,$nwobj->account_no)
                                    ->setCellValue('M'.$row,$nwobj->orgn_name)
                                    ->setCellValue('N'.$row,$cmpnygst)
                                    ->setCellValue('O'.$row,$org_pan);
                                    // ->setCellValue('P'.$row," ")
                                    // ->setCellValue('Q'.$row," ")
                                    // ->setCellValue('R'.$row," ")
                                    // ->setCellValue('S'.$row," ")
                                    // ->setCellValue('T'.$row," ")
                                    // ->setCellValue('U'.$row," ")
                                    // ->setCellValue('V'.$row," ")
                                    // ->setCellValue('W'.$row," ")
                                    // ->setCellValue('X'.$row," ");
      if($uniqval!=""){ 
      $sql2="SELECT * FROM prj_joborder_req_dtls where uniqcode='$uniqval'";
      $query2=mysqli_query($con,$sql2);
      $num_c=mysqli_num_rows($query2);
      $num_count=$num_c-1;
      $st=$row;

      $work_des="";
      $uom_n="";
      $qt="";
      $unit_p="";
      $total_am="";
      $gst_per="";
      $gstv="";
      $t_amt="";

      while($row2=mysqli_fetch_object($query2)){
      $ttl_amt=$row2->total_amnt+$row2->gstval;

      $work_des.=$row2->work_descp.'<br>';
      $uom_n.=$row2->uom.'<br>';
      $qt.=$row2->qty.'<br>';
      $unit_p.=$row2->unit_price.'<br>';
      $total_am.=$row2->total_amnt.'<br>';
      $gst_per.=$row2->gst_percent.'<br>';
      $gstv.=$row2->gstval.'<br>';
      $t_amt.=$ttl_amt.'<br>';

      //$st++;
      }
      $wizard = new PHPExcel_Helper_HTML;
      $richText1 = $wizard->toRichTextObject($work_des);
      $richText2 = $wizard->toRichTextObject($uom_n);
      $richText3 = $wizard->toRichTextObject($qt);
      $richText4 = $wizard->toRichTextObject($unit_p);
      $richText5 = $wizard->toRichTextObject($total_am);
      $richText6 = $wizard->toRichTextObject($gst_per);
      $richText7 = $wizard->toRichTextObject($gstv);
      $richText8 = $wizard->toRichTextObject($t_amt);

       $objPHPExcel->getActiveSheet()->setCellValue('P'.$row,$richText1)
                                     ->setCellValue('Q'.$row,$richText2)
                                     ->setCellValue('R'.$row,$richText3)
                                     ->setCellValue('S'.$row,$richText4)
                                     ->setCellValue('T'.$row,$richText5)
                                     ->setCellValue('U'.$row,$richText6)
                                     ->setCellValue('V'.$row,$richText7)
                                     ->setCellValue('W'.$row,$richText8);

      $objPHPExcel->getActiveSheet()->getStyle('P'.$row)->getAlignment()->setWrapText(true);
      $objPHPExcel->getActiveSheet()->getStyle('Q'.$row)->getAlignment()->setWrapText(true);
      $objPHPExcel->getActiveSheet()->getStyle('R'.$row)->getAlignment()->setWrapText(true);
      $objPHPExcel->getActiveSheet()->getStyle('S'.$row)->getAlignment()->setWrapText(true);
      $objPHPExcel->getActiveSheet()->getStyle('T'.$row)->getAlignment()->setWrapText(true);
      $objPHPExcel->getActiveSheet()->getStyle('U'.$row)->getAlignment()->setWrapText(true);
      $objPHPExcel->getActiveSheet()->getStyle('V'.$row)->getAlignment()->setWrapText(true);
      $objPHPExcel->getActiveSheet()->getStyle('W'.$row)->getAlignment()->setWrapText(true);

      
      }else{

      $objPHPExcel->getActiveSheet()->setCellValue('P'.$row," ")
                                    ->setCellValue('Q'.$row," ")
                                    ->setCellValue('R'.$row," ")
                                    ->setCellValue('S'.$row," ")
                                    ->setCellValue('T'.$row," ")
                                    ->setCellValue('U'.$row," ")
                                    ->setCellValue('V'.$row," ")
                                    ->setCellValue('W'.$row," ");
      }

      $objPHPExcel->getActiveSheet()->setCellValue('X'.$row,$nwobj->load_chrg)
                                    ->setCellValue('Y'.$row,$total_amount)
                                    ->setCellValue('Z'.$row," ")
                                    ->setCellValue('AA'.$row," ")
                                    ->setCellValue('AB'.$row," ")
                                    ->setCellValue('AC'.$row," ")
                                    ->setCellValue('AD'.$row,$nwobj->spcl_cls)
                                    ->setCellValue('AE'.$row,$nwobj->req_by)
                                    ->setCellValue('AF'.$row,$nwobj->emp_name1)
                                    ->setCellValue('AG'.$row,$stg_1)
                                    ->setCellValue('AH'.$row," ")
                                    ->setCellValue('AI'.$row," ")
                                    ->setCellValue('AJ'.$row,$nwobj->emp_name2)
                                    ->setCellValue('AK'.$row,$stg_2)
                                    ->setCellValue('AL'.$row," ")
                                    ->setCellValue('AM'.$row," ")
                                    ->setCellValue('AN'.$row,$remark);

      $i++;
      $row++;
    }
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(50);
    $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('AE')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('AF')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('AJ')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A5', 'Sl. No.')
                                  ->setCellValue('B5', 'PROJECT NAME')
                                  ->setCellValue('C5', 'SUB PROJECT')
                                  ->setCellValue('D5', 'STATE')
                                  ->setCellValue('E5', 'VENDOR NAME')
                                  ->setCellValue('F5', 'JO NO.')
                                  ->setCellValue('G5', 'JO DATE')
                                  ->setCellValue('H5', 'VENDOR ADDRESS')
                                  ->setCellValue('I5', 'CONTACT NO.')
                                  ->setCellValue('J5', 'VENDOR GST NO.')
                                  ->setCellValue('K5', 'VENDOR PAN')
                                  ->setCellValue('L5', 'VENDOR ACC NO')
                                  ->setCellValue('M5', 'BILLING TO')
                                  ->setCellValue('N5', 'GST NO')
                                  ->setCellValue('O5', 'PAN')
                                  ->setCellValue('P5', 'WORK DETAIL')
                                  ->setCellValue('Q5', 'UOM')
                                  ->setCellValue('R5', 'QTY')
                                  ->setCellValue('S5', 'RATE')
                                  ->setCellValue('T5', 'AMT')
                                  ->setCellValue('U5', 'GST %')
                                  ->setCellValue('V5', 'GST AMT')
                                  ->setCellValue('W5', 'TTL AMOUNT')
                                  ->setCellValue('X5', 'OTHER AMOUNT')
                                  ->setCellValue('Y5', 'GROSS AMOUNT')
                                  ->setCellValue('Z5', 'ADVANCED PAYMENT')
                                  ->setCellValue('AA5', 'DEDUCTION TERM')
                                  ->setCellValue('AB5', 'PAYMENT TERM')
                                  ->setCellValue('AC5', 'TAXES & DUTIES')
                                  ->setCellValue('AD5', 'SPECIAL CLAUSE')
                                  ->setCellValue('AE5', 'JO REQUEST BY')
                                  ->setCellValue('AF5', 'STG-1 APV BY')
                                  ->setCellValue('AG5', 'DATE')
                                  ->setCellValue('AH5', 'TAT')
                                  ->setCellValue('AI5', 'AGE')
                                  ->setCellValue('AJ5', 'STG-2 APV BY')
                                  ->setCellValue('AK5', 'DATE')
                                  ->setCellValue('AL5', 'TAT')
                                  ->setCellValue('AM5', 'AGE')
                                  ->setCellValue('AN5', 'Remark');

  
$objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of");
if($_GET['project_id'] != "" || $_GET['orgntn'] != "" || $_GET['state'] != "" || $_GET['vendor'] != "" || $_GET['mast_emp'] != "" || $_GET['date1'] != ""|| $_GET['date2'] != ""  || $_GET['status'] != ""){
            $orgntn = $_GET['orgntn'];
            $state = $_GET['state'];
            $project_id = $_GET['project_id'];
            $vendor = $_GET['vendor'];
            $date1 = $_GET['date1'];
            $date2 = $_GET['date2'];
            $mast_emp = $_GET['mast_emp'];
            $status = $_GET['status'];
  
  if($orgntn!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE id='$orgntn'");
  $fetch9=mysqli_fetch_object($result9);

  $objPHPExcel->getActiveSheet()->setCellValue('A2', " Organisation Name: ($fetch9->organisation)");

  }
  if($project_id!=""){
  $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$project_id'");
  $fetch10=mysqli_fetch_object($result10);
  if($orgntn!=""){

  $objPHPExcel->getActiveSheet()->setCellValue('F2', "Project Name: ($fetch10->pname)");
  }else{
  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name: ($fetch10->pname)"); 
  }

  }
  if($state!=""){
  $result11 = mysqli_query($con,"SELECT * FROM main_state WHERE id='$state'");
  $fetch11=mysqli_fetch_object($result11);

  $objPHPExcel->getActiveSheet()->setCellValue('A4', "State Name: ($fetch11->sname)");

  }
  if($_GET['vendor']!=""){
  $result12 = mysqli_query($con,"SELECT id,vendor_name FROM prj_vendor WHERE id='$vendor'");
  $fetch12=mysqli_fetch_object($result12);

  $objPHPExcel->getActiveSheet()->setCellValue('A3', "Vendor Name: ($fetch12->vendor_name)");

  }
  if($_GET['mast_emp'] != ""){ 
  $sql9="SELECT id,fullname FROM mstr_emp WHERE fullname LIKE '%$mast_emp%' LIMIT 0,1";
  $result13 = mysqli_query($con,$sql9);
  $fetch13=mysqli_fetch_object($result13);
   if($state!=""){
  $objPHPExcel->getActiveSheet()->setCellValue('E4', "Job Request By: ($fetch13->fullname)");
  }else{
  $objPHPExcel->getActiveSheet()->setCellValue('A4', "Job Request By: ($fetch13->fullname)");
  }
  

  }
  if($_GET['date1'] != "" && $_GET['date2'] != ""){
  if($_GET['vendor']!=""){
  $objPHPExcel->getActiveSheet()->setCellValue('E3', "From Date: ($date1) To Date: ($date2)");
  }else{
   $objPHPExcel->getActiveSheet()->setCellValue('A3', "From Date: ($date1) To Date: ($date2)"); 
  }
  }
  if($_GET['status'] != ""){
    if($_GET['mast_emp'] != ""){
      if($_GET['status']==0){
      $objPHPExcel->getActiveSheet()->setCellValue('H4', "Status: Active");
      }elseif($_GET['status']==1){
      $objPHPExcel->getActiveSheet()->setCellValue('H4', "Status:Cancelled");
      }elseif($_GET['status']==2){
      $objPHPExcel->getActiveSheet()->setCellValue('H4', "Status:Closed");
      }
    }else{
      if($_GET['status']==0){
      $objPHPExcel->getActiveSheet()->setCellValue('E4', "Status: Active");
      }elseif($_GET['status']==1){
      $objPHPExcel->getActiveSheet()->setCellValue('E4', "Status:Cancelled");
      }elseif($_GET['status']==2){
      $objPHPExcel->getActiveSheet()->setCellValue('E4', "Status:Closed");
      }
    }
  }
}else{
$objPHPExcel->getActiveSheet()->setCellValue('A2', "All Job Order register");
}
}
else{
$objPHPExcel->getActiveSheet()->setCellValue('A2', 'No data to show');
}
//exit;


  header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
  header("Content-Disposition: attachment; filename=".$filename);
  header('Cache-control: max-age=0');
   
  
  $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
  $file->save('PHP://output');
exit();
?>

