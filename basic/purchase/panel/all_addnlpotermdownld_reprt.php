<?php

$filename = "all_addnl_poterm_report_sheet.csv";

 header("Content-Description: File Transfer");
 header("Content-Disposition: attachment; filename=" . $filename);
 header("Content-Type: application/csv");
 header("Content-Type: text/html"); 

 require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php include_once('../../approvalmatrixfunction.php');




$file = fopen($filename,"w");


    $lineData = array("Sl. No.","Organisation","Date","Project Type","Project","Sub Project","Reference","Supplier Name","Raised By","LC","Cheque","Credit","Advance","Interm","Final Amount","PO Amount","Warrranty","Delivery Schedule Date","Pending With","Remark","Status");

    fputcsv($file,$lineData);

if($_GET['tab_pane']=="1"){



$query = "SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,c.`organisation`,b.`rfrnce`,b.`total_sum_all`,b.`po_type`,d.`fullname`, e.`spname` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '1'";
} 
if($_GET['tab_pane']=="2"){
    
        $query = "SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,c.`organisation`,b.`rfrnce`,b.`total_sum_all`,b.`po_type`,d.`fullname`, e.`spname` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '1' AND x.`recheck_flag` = '1'";
     

}
if($_GET['tab_pane']=="3"){
    $query = "SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,c.`organisation`,b.`rfrnce`,b.`total_sum_all`,b.`po_type`,d.`fullname`, e.`spname` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '1' AND x.`status` = '0'";
}

                

         
               
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    $maintable = "prj_po_term_approval_msg";
        $request_amount='';
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {
          
          if( $fetch->currency == 'INR') { $currencycode = 'Rs.'; $currency = '';} 

          if( $fetch->currency == 'USD') { $currencycode = '$'; $currency = '(USD)';} 

          if( $fetch->currency == 'GBP') { $currencycode = '&pound;'; $currency = '(GBP)';}

          if( $fetch->currency == 'CNY') { $currencycode = '&yen;'; $currency = '(CNY)';} 

          if( $fetch->currency == 'EURO') { $currencycode = '&euro;'; $currency = '(EURO)';}           

         if( $fetch->currency == NULL) { $currencycode = 'Rs.'; $currency = '';} 

         $dept_id=getdeptid($con,$fetch->maker_id);
          

         if(isset($fetch->apprval_flag) && $fetch->apprval_flag !=''){
                if($fetch->status == '0'){



                    $stus = 'Canceled';

                  }
                  else if($fetch->recheck_flag != '0'){



                    $stus = 'Rechecked';

                  }
                  else if($fetch->hold_flag != '0'){

                      $stus = 'Hold';

                    }

                else{

                  
                    
                 

                    if($fetch->apprval_flag == '0'){



                      $stus = 'Initiated';



                    }

                    else if($fetch->apprval_flag == '1'){

                      $stus = '1st Stage Approved';

                    }

                    else if($fetch->apprval_flag == '2'){

                      $stus = '2nd Stage Approved';

                    }

                    

                    else{

                      $stus = 'Approved';

                    } 

            
  
  
    

    }

    
       if(isset($fetch->recheck_flag)){

      if($fetch->status == '1' && $fetch->recheck_flag == '0'){
     
     $pendWith = payliststatuswith($con,$menuid,$fetch->apprval_flag,$fetch->final_approve,$fetch->prj_id,$fetch->sp_id,$dept_id,$request_amount,$fetch->maker_id,$maintable,'quote_no','prsn_id','act_status',"",$fetch->id);
  } else{
    if($fetch->status == '0'){
      $canceler = array();
      array_push($canceler, $fetch->canceled_by);
      $cancelBy = getEmpByName($con, $canceler);
      $pendWith = "Canceled by ".$cancelBy[0];      
    }else{
    $pendWith = statuswithother($con, 'prj_po_term_approval_msg','quote_no', $fetch->id, $fetch->final_approve ,'prsn_id');
  }
  }
  
  $approval_remark = getapprovalremark($con,$menuid,'prj_po_term_approval_msg',$fetch->id,$fetch->apprval_flag, 'quote_no','po_status','act_status');
    
    }          
            

            

          }

    
            
        $data = array(
            $i,
            
            
            $fetch->organisation,
            $fetch->cdate,
            $fetch->ptrm_type,
            $fetch->pname,
            $fetch->spname,
            $fetch->rfrnce,
            $fetch->supplier_name,
            $fetch->fullname,
            
            $currencycode. ' ' .$fetch->lc_amnt. ' ' .$currency,
            $currencycode. ' ' .$fetch->chque_amnt. ' ' .$currency,
            $currencycode. ' ' .$fetch->crdt_amnt. ' ' .$currency,
            $currencycode. ' ' .$fetch->advnc_amt. ' ' .$currency,
            $currencycode. ' ' .$fetch->intrm_amt. ' ' .$currency,
            $currencycode. ' ' .$fetch->final_amt. ' ' .$currency,
            $currencycode. ' ' .$fetch->total_sum_all. ' ' .$currency,
            $fetch->warranty,
            $fetch->dsptch_dt,
            $pendWith,
            $approval_remark,
            $stus,
               
               


        );
        fputcsv($file, $data);  
        $i++;
    }
}

fclose($file); 





// Download





readfile($filename);



// deleting file

unlink($filename);

exit();

										



?>