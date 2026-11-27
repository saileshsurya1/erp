<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../project/PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
$filename="cmc_unexecutive_order_report".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";
      
      if(isset($_GET['type']) && $_GET['type']==1){

      $sql_cmc1 = mysqli_query($con,"SELECT x.*,p.pname,s.spname FROM  prj_project p,prj_subproject s,main_valuation_add x WHERE  x.project_id=p.id AND x.subproject_id=s.id");
     
      $count1=mysqli_num_rows($sql_cmc1);
      $count2=$count1;
      
    if($count1>0){
      $row=6;
      $i = 1;
      $total_cmc_pending1=0;
      $total_cmc_coll_pending1=0;

      while($getval_main = mysqli_fetch_object($sql_cmc1))
      {
      $results1 = mysqli_query($con,"SELECT x.*,y.sp_name FROM prj_order x,prj_order_details y WHERE x.unique_id =y.unique_id AND x.project_name ='$getval_main->project_id' AND y.sp_name='$getval_main->subproject_id'");
      $fetch_data1 = mysqli_fetch_object($results1);

      if(isset($fetch_data1->unique_id))
      {
      $sqlcmcqty1 = mysqli_query($con,"SELECT SUM(qty) AS cqty FROM  prj_order_add WHERE unique_id='$fetch_data1->unique_id'");
      $fetch_cmcqty1 = mysqli_fetch_object($sqlcmcqty1);
      $totalcmc_qty1 =  $fetch_cmcqty1->cqty; 
      }
      else{
      $totalcmc_qty1=0;
      }

      
      $total_cost1 = $getval_main->prjmco;;
      $ttl_cost1= number_format($total_cost1,2);

      $sql_cmcbill_raised1 = mysqli_query($con,"SELECT SUM(y.amount) AS sm_amts,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval_main->project_id' AND x.sp_id='$getval_main->subproject_id' AND x.unique_id=y.unique_id");
      $fetch_cmcbill_raised1 = mysqli_fetch_object($sql_cmcbill_raised1);

      $sql_cmcbill_raised1_pi = mysqli_query($con,"SELECT SUM(y.amount) AS pi_sm_amts,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval_main->project_id' AND x.sp_id='$getval_main->subproject_id' AND x.unique_id=y.unique_id AND x.approve_status='7' AND x.bill_type='PI'");
      $fetch_cmcbill_raised1_pi = mysqli_fetch_object($sql_cmcbill_raised1_pi);

      $sql_cmcbill_raised1_ei = mysqli_query($con,"SELECT SUM(y.amount) AS ei_sm_amts,x.id FROM coll_cmc_billprint_ei x,coll_cmc_amt_details_ei y WHERE x.project_id='$getval_main->project_id' AND x.sp_id='$getval_main->subproject_id' AND x.unique_id=y.unique_id AND x.approve_status='7'");
      $fetch_cmcbill_raised1_ei = mysqli_fetch_object($sql_cmcbill_raised1_ei);

      $sql_cmcbill_raised1_dei = mysqli_query($con,"SELECT SUM(y.amount) AS dei_sm_amts,x.id FROM coll_cmc_billprint_ei x,coll_cmc_amt_details_ei y WHERE x.project_id='$getval_main->project_id' AND x.sp_id='$getval_main->subproject_id' AND x.unique_id=y.unique_id AND x.PI_inv_no!='' AND x.approve_status='7'");
      $fetch_cmcbill_raised1_dei = mysqli_fetch_object($sql_cmcbill_raised1_dei);

      if(isset($fetch_cmcbill_raised1->sm_amts)){
      $cmcbill_raised1 = $fetch_cmcbill_raised1->sm_amts;
      }else{
      $cmcbill_raised1 = 0;
      }

      if(isset($fetch_cmcbill_raised1_ei->ei_sm_amts)){
        $ei_bill_raised1 = $fetch_cmcbill_raised1_ei->ei_sm_amts;
      }else{
        $ei_bill_raised1 = 0;
      }

      if(isset($fetch_cmcbill_raised1_pi->pi_sm_amts)){
        $pi_bill_raised1 = $fetch_cmcbill_raised1_pi->pi_sm_amts;
      }else{
        $pi_bill_raised1 = 0;
      }

      if(isset($fetch_cmcbill_raised1_dei->dei_sm_amts)){
        $dei_bill_raised1 = $fetch_cmcbill_raised1_dei->dei_sm_amts;
      }else{
        $dei_bill_raised1 = 0;
      }


      if(isset($total_cost1) || isset($cmcbill_raised1)){
      $cmcbill_pending1 = $total_cost1 - $cmcbill_raised1;
      $cmc_bill_pend1 = number_format($cmcbill_pending1,2);
      }

      if(isset($pi_bill_raised1) || isset($dei_bill_raised1)){
      $ei_cmcbill_pending1 = $pi_bill_raised1 - $dei_bill_raised1;
      $ei_pending1 = number_format($ei_cmcbill_pending1,2);
      }

      $cmcbr1 = number_format($cmcbill_raised1,2);

      $cmc_eibr1 = number_format($ei_bill_raised1,2);

      $totalcoll_amt1=0; 
      $sql_ei = mysqli_query($con,"SELECT x.* FROM coll_cmc_billprint_ei x WHERE x.`project_id`='$getval_main->project_id' AND x.`sp_id`='$getval_main->subproject_id' AND x.`approve_status` = '7' AND EI_inv_no!='' AND collection_approve in ('0','1','3','5') group by x.EI_inv_no");
      if(mysqli_num_rows($sql_ei)){
        
        while($fetch_ei = mysqli_fetch_object($sql_ei)){
        $sql_total_coll = mysqli_query($con,"SELECT SUM(z.`coll_amount`) AS sum_collmt,z.`coll_date` FROM coll_collection z WHERE z.`EI_invoice_no` = '".$fetch_ei->EI_inv_no."' AND collection_approve in ('0','1','3','5')");
        $fetch_total_coll = mysqli_fetch_object($sql_total_coll);
        $totalcoll_amt1 = $totalcoll_amt1 + $fetch_total_coll->sum_collmt;
        }

      }
      
      $totalcollected1 = $totalcoll_amt1;
      if($totalcollected1!='')
      {
      $totalcollected1 = $totalcoll_amt1;
      }else{
      $totalcollected1=0;
      }

      $ttl_collected1 = number_format($totalcollected1,2);

      $cmccoll_pending1 = $cmcbill_raised1 - $totalcollected1;
      //echo round($coll_pending,2);
      $cmc_coll_pend1 = number_format($cmccoll_pending1,2);

      $total_cmc_pending1 = $total_cmc_pending1+$cmcbill_pending1;
      $total_cmc_coll_pending1 = $total_cmc_coll_pending1+$cmccoll_pending1;

      $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
      $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);

      $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
      $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
      $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(20);

      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$getval_main->pname)
                                    ->setCellValue('C'.$row,$getval_main->spname)
                                    ->setCellValue('D'.$row,$ttl_cost1)
                                    ->setCellValue('E'.$row,$cmcbr1)
                                    ->setCellValue('F'.$row,$cmc_bill_pend1)
                                    ->setCellValue('G'.$row,$cmc_eibr1)
                                    ->setCellValue('H'.$row,$ei_pending1)
                                    ->setCellValue('I'.$row,$ttl_collected1)
                                    ->setCellValue('J'.$row,$cmc_coll_pend1);
      $i++;
      $row++;

      }
    }

    $objPHPExcel->getActiveSheet()->setCellValue('A5', 'Sl. No.')
                                        ->setCellValue('B5', 'PROJECT')
                                        ->setCellValue('C5', 'SUB PROJECT')
                                        ->setCellValue('D5', 'SUB PROJECT VALUE')
                                        ->setCellValue('E5', 'PI VALUE')
                                        ->setCellValue('F5', 'PI PENDING')
                                        ->setCellValue('G5', 'EI VALUE')
                                        ->setCellValue('H5', 'EI PENDING')
                                        ->setCellValue('I5', 'COLLECTION')
                                        ->setCellValue('J5', 'COLLECTION PENDING');
    

    if($count1==0){
    $objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
    }

    if(isset($_GET['total_pending_amt']) && $_GET['total_pending_amt']!=""){
      $total_pending_amt=$_GET['total_pending_amt'];
      $total_pend_amt=number_format($total_pending_amt,2);
      $objPHPExcel->getActiveSheet()->setCellValue('A2',"BILL PENDING: $total_pend_amt");
    }

    if(isset($_GET['total_coll_pending']) && $_GET['total_coll_pending']!=""){
      $total_coll_pending=$_GET['total_coll_pending'];
      $total_coll_amt=number_format($total_coll_pending,2);
      $objPHPExcel->getActiveSheet()->setCellValue('A3',"COLLECTION PENDING: $total_coll_amt");
    }

}

  header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
  header("Content-Disposition: attachment; filename=".$filename);
  header('Cache-control: max-age=0');
   
  
  $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
  $file->save('PHP://output');
exit();
?>