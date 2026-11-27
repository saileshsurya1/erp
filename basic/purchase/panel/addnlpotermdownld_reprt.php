<?php

$filename = "addnl_poterm_report_sheet.csv";

 header("Content-Description: File Transfer");
 header("Content-Disposition: attachment; filename=" . $filename);
 header("Content-Type: application/csv");
 header("Content-Type: text/html"); 

 require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php include_once('../../approvalmatrixfunction.php');

function convertDateFormat($inputDate) {        
        $dateArray = explode('/', $inputDate);
        
        
        
        $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
        return $result;
      }


$file = fopen($filename,"w");


    $lineData = array("Sl. No.","Organisation","Date","Project Type","Project","Sub Project","Reference","Supplier Name","Raised By","PO Amount","Pending With","Remark","Status");

    fputcsv($file,$lineData);

if($_POST['tab-pane']=="1"){



$query = "SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,c.`organisation`,b.`rfrnce`,b.`total_sum_all`,b.`po_type`,d.`fullname`, e.`spname` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '1'";
} 
if($_POST['tab-pane']=="2"){
    
        $query = "SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,c.`organisation`,b.`rfrnce`,b.`total_sum_all`,b.`po_type`,d.`fullname`, e.`spname` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '1' AND x.`recheck_flag` = '1'";
      

}
if($_POST['tab-pane']=="3"){
    $query = "SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,c.`organisation`,b.`rfrnce`,b.`total_sum_all`,b.`po_type`,d.`fullname`, e.`spname` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '1' AND x.`status` = '0'";
}

                if($_POST['fdate']){
                $fdt = convertDateFormat($_POST['fdate']);
            } if($_POST['edate']){
                $tdt = convertDateFormat($_POST['edate']);
            }
                
                $prj_type = $_POST['ptrm_type'];
                $pname = $_POST['pname'];
               
                $supl_name = $_POST['supplier_name'];
                $organisation = $_POST['organisation'];
                $altbsurch = $_POST['search_input_all'];
                

               
             
              
              
              
              $raised_by = $_POST['raised_by'];
    
                 if(isset($fdt) && isset($tdt)){
                $query .= " AND date(x.`created_on`) BETWEEN '$fdt' AND '$tdt'";
               } else if(isset($fdt)){
                $query .= " AND date(x.`created_on`) = '$fdt'";
               } else if(isset($tdt)){
                $query .= " AND date(x.`created_on`) = '$tdt'";
               }
                
               if ($prj_type != '') {
                 $query .= " AND b.`ptrm_type` LIKE '%$prj_type%'";
              }
              if($organisation!=''){
                 $query .= " AND b.`org_id` = '$organisation'";
               }
               if($pname!=''){
                $query .= " AND b.`prj_id` = '$pname'";
               }
               
               if($supl_name!=''){
                $query .= " AND y.`supl_name` = '$supl_name'";
               }
               if($organisation!=''){
                 $query .= " AND y.`org_id` = '$organisation'";
               }
           if($raised_by!=''){
                $query .= " AND x.`maker_id` = '$raised_by'";
       }
          if($altbsurch !=""){
         $query .= " AND ( DATE_FORMAT(x.`created_on`, '%d/%m/%Y') LIKE '%$altbsurch%' OR b.`ptrm_type` LIKE '%$altbsurch%' OR a.`supplier_name` LIKE '%$altbsurch%' OR y.`pname` LIKE '%$altbsurch%' OR e.`spname` LIKE '%$altbsurch%' OR c.`organisation` LIKE '%$altbsurch%' OR d.`fullname` LIKE '%$altbsurch%' OR b.`rfrnce` LIKE '%$altbsurch%')";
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

    if(isset($fetch->recheck_flag)){

      if($fetch->status != '0' && $fetch->recheck_flag == '0'){
     $pendWith = payliststatuswith($con,$menuid,$fetch->apprval_flag,$fetch->final_approve,'','','','',$fetch->maker_id);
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
            
            
            $currencycode. ' ' .$fetch->total_sum_all. ' ' .$currency,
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