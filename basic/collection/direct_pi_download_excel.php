<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();


$filename="PI Bill PRINT REQUEST".date("Y-m-d").".xlsx";


$file = fopen($filename,"w");


$sqlquery="";
//== beneficiary account list filter
$dwnld_type = $_REQUEST['dwnld_type'];
if($dwnld_type == "dwnld_excel"){

$pro_id = $_GET['pro_id'];
$sub_id = $_GET['sub_id'];
$query = $_GET['action'];
$sts = $_GET['sts'];

    
$filter_query = $query;
$sql_sp = mysqli_query($con,$filter_query);
$statement = mysqli_query($con,$query);
$count = mysqli_num_rows($statement);

$objPHPExcel->getActiveSheet()->mergeCells('A3:C3');

$objPHPExcel->getActiveSheet()->setCellValue('A3', 'PI Bill PRINT REQUEST');


$objPHPExcel->getActiveSheet()->setCellValue('A4', 'SL NO.')
            ->setCellValue('B4', 'DATE')
            ->setCellValue('C4', 'REQ NO')
            ->setCellValue('D4', 'PI INVOICE NO')
            ->setCellValue('E4', 'PI INVOICE DATE')
            ->setCellValue('F4', 'INSTRUMENT DATE')
            ->setCellValue('G4', 'BILLING FROM')
            ->setCellValue('H4', 'BILL TYPE')
            ->setCellValue('I4', 'VALUE')
            ->setCellValue('J4', 'PROJECT')
            ->setCellValue('K4', 'SUB PROJECT')
            ->setCellValue('L4', 'COLLEXE')
            ->setCellValue('M4', 'CREATED BY')
            ->setCellValue('N4', 'STATUS');

            $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(30);
            $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(30);
   
        if($count>0){
            
            $row=5;
            $i = 1;                            
            while($fetch=mysqli_fetch_object($sql_sp)){

                $WS_amt_details = mysqli_query($con,"SELECT x.unique_id,y.* FROM prj_billprint x,prj_amt_details y WHERE x.unique_id=y.unique_id AND x.id='".$fetch->id."'");


                $WS_tval=0;
                $Trial_tval=0;
                while($fetch_WS_amt = mysqli_fetch_object($WS_amt_details))
                {   
                    $rate = $fetch_WS_amt->rate;
                    $total_unit = $fetch_WS_amt->total_unit;
                    $get_taxamount = $total_unit * $rate ;
        
                    if($fetch_WS_amt->igst!=0){
                        $gst_id=$fetch_WS_amt->igst;
                        $sql_gstslab = mysqli_query($con,"SELECT * FROM fin_gst_slab  WHERE id='$gst_id'");
                        $gst_fetch=mysqli_fetch_object($sql_gstslab);
                        $gst_p=$gst_fetch->intstrate;
        
                        $gst_val = ($get_taxamount * ($gst_p / 100));
        
                    }else{
                        $cgst_id=$fetch_WS_amt->cgst;
                        $sgst_id=$fetch_WS_amt->sgst;
                        $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$cgst_id'");
                        $fetch_cgst = mysqli_fetch_object($sql_gstslab1);
        
                        $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$sgst_id'");
                        $fetch_sgst = mysqli_fetch_object($sql_gstslab2);
        
                        $cgst_value = $fetch_cgst->intstrate;
        
                        $sgst_value = $fetch_sgst->intstrate;
        
                        $gst_val = ($get_taxamount * ($cgst_value + $sgst_value) / 100);
                    }
        
                    $total_amount = $get_taxamount + $gst_val;
        
                    $WS_tval+=$total_amount;
                }
                $trial_amt_details = mysqli_query($con,"SELECT x.unique_id,y.* FROM prj_billprint x,prj_amt_trial_details y WHERE x.unique_id=y.unique_id AND x.id='64'");
        
                while( $fetch_Trial_amt = mysqli_fetch_object($trial_amt_details) )
                {
                    $rate2 = $fetch_Trial_amt->rate;
                    $total_unit2 = $fetch_Trial_amt->total_unit;
                    $get_taxamount2= $total_unit2 * $rate2 ;
        
                    if($fetch_Trial_amt->igst!=0){
                        $gst_id2=$fetch_Trial_amt->igst;
                        $sql_gstslab2 = mysqli_query($con,"SELECT * FROM fin_gst_slab  WHERE id='$gst_id1'");
                        $gst_fetch2=mysqli_fetch_object($sql_gstslab2);
                        $gst_p2=$gst_fetch2->intstrate;
        
                        $gst_val2 = ($get_taxamount2 * ($gst_p2 / 100));
        
                    }else{
                        $cgst_id2=$fetch_Trial_amt->cgst;
                        $sgst_id2=$fetch_Trial_amt->sgst;
                        $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$cgst_id2'");
                        $fetch_cgst2 = mysqli_fetch_object($sql_gstslab2);
        
                        $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$sgst_id2'");
                        $fetch_sgst2 = mysqli_fetch_object($sql_gstslab2);
        
                        $cgst_value2 = $fetch_cgst2->intstrate;
        
                        $sgst_value2 = $fetch_sgst2->intstrate;
        
                        $gst_val2 = ($get_taxamount2 * ($cgst_value2 + $sgst_value2) / 100);
                    }
        
                    $total_amount2 = $get_taxamount2 + $gst_val2;
        
                    $Trial_tval+=$total_amount2;
        
                }
        
                $total_val = $WS_tval + $Trial_tval;
        
                $a=$fetch->dated;
                $b=$fetch->req_no;
                $c=$fetch->inv_no;
                
                
                if($fetch->invoice_date!='0000-00-00'){
                    $d=$fetch->invoice_date;
                }else{
                    $d="";
                }
        
                $e=$fetch->ins_date;
        
                $billing_from = $fetch->billing_from; 
        
                $state_sql = mysqli_query($con,"SELECT * FROM prj_state WHERE id='$billing_from'");
                if(mysqli_num_rows($state_sql)>0){
                    $fetch_state=mysqli_fetch_object($state_sql);
                    $f=$fetch_state->sname;
                }else{
                    $f="";
                }
        
                $g=$fetch->bill_type;
                
                
                $h='<button class="btn btn-success btn-xs" data-toggle="modal'.$fetch->id.'" data-target="#myModal" onclick="openModal('.$fetch->id.')"><b>Basic Details</b></a>';
                $j=number_format($total_val,2);
                $k=$fetch->pname;
                $l=$fetch->spname;
                $m=$fetch->fullname;
                $unique_id=$fetch->unique_id;
        
                $createdby = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch->prprd_by_id."' ");
                $res_createdby = mysqli_fetch_object($createdby);
        
                $n=$res_createdby->fullname;
        
                if( $fetch->approve_status == '0' )
                {   
                    $pending_bill="pending_bill";
                    $first_name=get_firstappr_name($first_approver['fullname']);
                    $status = "<b style='color:maroon;'>Pending to ".$first_name."</b>";
                }
        
                if( $fetch->approve_status == '1' )
                {   
                    $pending_bill="pending_bill";
                    $second_name=get_secondappr_name($second_approver['fullname']);
                    $status = "<b style='color:maroon;'>Pending to ".$second_name."</b>"; //finance approve
                }
        
                if( $fetch->approve_status == '2' )
                {
                    $first_name=get_firstappr_name($first_approver['fullname']);
                    $status = "<b style='color:orange;'>Recheck by ".$first_name."</b>";
                }
                if( $fetch->approve_status == '3' )
                {
                    $first_name=get_firstappr_name($first_approver['fullname']);
                    $status = "<b style='color:red;'>Rejected by ".$first_name."</b>";
                }
        
                if( $fetch->approve_status == '4' )
                {   
                    $pending_bill="pending_bill";
                    $final_name=get_finalappr_name($third_approver['fullname']);
                    $status = "<b style='color:maroon;'>Pending to ".$final_name."</b>"; 
                }
        
                if( $fetch->approve_status == '5' )
                {
                    $second_name=get_secondappr_name($second_approver['fullname']);
                    $status = "<b style='color:orange;'>Recheck by ".$second_name."</b>";
                }
        
                if( $fetch->approve_status == '6' )
                {
                    $second_name=get_secondappr_name($second_approver['fullname']);
                    $status = "<b style='color:red;'>Rejected by ".$second_name."</b>";
                }
        
                if( $fetch->approve_status == '7' && $fetch->inv_no != '')
                {
                    $status = "<b style='color:green;'>Approved</b>";
                }
                
                if( $fetch->approve_status == '7' && $fetch->inv_no == '' )
                {
                    $pending_bill="invoice_bill";
                    $first_name=get_firstappr_name($first_approver['fullname']);
                    $status = "<b style='color:red;'>Pending to ".$first_name." (for PI Invoice)</b>";
                }
        
                if( $fetch->approve_status == '8' )
                {
                    $final_name=get_finalappr_name($third_approver['fullname']);
                    $status = "<b style='color:orange;'>Recheck by ".$final_name."</b>";
                }
        
                if( $fetch->approve_status == '9' )
                {
                    $final_name=get_finalappr_name($third_approver['fullname']);
                    $status = "<b style='color:red;'>Rejected by ".$final_name."</b>";
                }
        
                
        
                $o=$status;

            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                        ->setCellValue('B'.$row,$a)
                                        ->setCellValue('C'.$row,$b)
                                        ->setCellValue('D'.$row,$c)
                                        ->setCellValue('E'.$row,$d)
                                        ->setCellValue('F'.$row,$e)
                                        ->setCellValue('G'.$row,$g)
                                        ->setCellValue('H'.$row,$h)
                                        ->setCellValue('I'.$row,$j)
                                        ->setCellValue('J'.$row,$k)
                                        ->setCellValue('K'.$row,$l)
                                        ->setCellValue('L'.$row,$m)
                                        ->setCellValue('M'.$row,$n)
                                        ->setCellValue('N'.$row,$o);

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