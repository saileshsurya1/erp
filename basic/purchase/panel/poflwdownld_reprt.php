<?php

$filename = "polist_report_sheet.csv";

 header("Content-Description: File Transfer");
 header("Content-Disposition: attachment; filename=" . $filename);
 header("Content-Type: application/csv");
 header("Content-Type: text/html"); 

 require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php

function convertDateFormat($inputDate) {        
        $dateArray = explode('/', $inputDate);
        
        
        
        $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
        return $result;
      }


$file = fopen($filename,"w");


    $lineData = array("Sl. No.","PO No.","PO Date","Organisation","Project","Supplier Name","Contact","PO Amount","LC","Cheque","Credit","Cash","Paid","Balance","Completed Date","Status");

    fputcsv($file,$lineData);

if($_POST['tab-pane']=="1"){



$query = "SELECT y.*,DATE(y.`created_on`) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname`,x.`lc_amnt`,x.`chque_amnt`,x.`crdt_amnt`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`master_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND x.`quotn_id` = y.`quote_no`";
} 
if($_POST['tab-pane']=="2"){
    $dte  = date('Y-m-d');                     

        
        $res = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte') UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte')");

      while($prfq=mysqli_fetch_object($res)){

$pr_no_ref[] = $prfq->empID;

      }     
$pr_no_ref[] = "315";

if (in_array($_SESSION['ERP_SESS_ID'], $pr_no_ref))  

      {
        $query = "SELECT y.*,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname`,x.`lc_amnt`,x.`chque_amnt`,x.`crdt_amnt`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`master_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`follow_up_status` IN (1,2,3,6,7) AND y.`status` = '1'";
      }

}
if($_POST['tab-pane']=="3"){
    $query = "SELECT y.*,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname`,x.`lc_amnt`,x.`chque_amnt`,x.`crdt_amnt`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`master_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`follow_up_status` IN(4,5,8)";
}
if($_POST['tab-pane']=="4"){
    $dte  = date('Y-m-d');

            $res1 = mysqli_query($con,"SELECT emp_name FROM hr_employee_service_register WHERE department_id= '10' AND (addnl_lst_wrking_dt>'$dte' OR addnl_lst_wrking_dt = '0000-00-00' OR addnl_lst_wrking_dt!='$dte')");
                  while($prfq=mysqli_fetch_object($res1)){
            $pr_no_ref[] = $prfq->emp_name;
            $empID = implode(",",$pr_no_ref);
                  }  
            if (in_array($_SESSION['ERP_SESS_ID'], $pr_no_ref))  

                  {

                    $query = "SELECT y.*,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname`,x.`lc_amnt`,x.`chque_amnt`,x.`crdt_amnt`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`mastrr_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND y.`nxt_fllwp_dte` ='$dte' AND x.`quotn_id` = y.`quote_no` AND y.`follow_up_status` IN (1,2,3,6,7) AND y.`status` = '1'";
                }
}
                if($_POST['fdate']){
                $fdt = convertDateFormat($_POST['fdate']);
            } if($_POST['edate']){
                $tdt = convertDateFormat($_POST['edate']);
            }
                $po_no = $_POST['po_no'];
                
                $pname = $_POST['project'];
                $supl_name = $_POST['supplier_name'];
                $organisation = $_POST['organisation'];
                $altbsurch = $_POST['search_input_all'];
                

                $status = $_POST['status'];
    
                 if(isset($fdt) && isset($tdt)){
                $query .= " AND date(y.`created_on`) BETWEEN '$fdt' AND '$tdt'";
               } else if(isset($fdt)){
                $query .= " AND date(y.`created_on`) = '$fdt'";
               } else if(isset($tdt)){
                $query .= " AND date(y.`created_on`) = '$tdt'";
               }
                if($po_no!=''){
                $query .= " AND y.`po_no`LIKE '%$po_no%'";
               } 
               
               if($pname!=''){
                $query .= " AND y.prj_id = '$pname'";
               }
               if($supl_name!=''){
                $query .= " AND y.`supl_name` = '$supl_name'";
               }
               if($organisation!=''){
                 $query .= " AND y.`org_id` = '$organisation'";
               }
           if ($status != '') {
             $query .= " AND y.`follow_up_status` = '$status'";
          }
          if($altbsurch !=""){
         $query .= " AND ( date(y.`created_on`) LIKE '%$altbsurch%' OR y.`po_no` LIKE '%$altbsurch%' OR b.`supplier_name` LIKE '%$altbsurch%' OR z.`pname` LIKE '%$altbsurch%' OR c.`organisation` LIKE '%$altbsurch%' OR d.`sname` LIKE '%$altbsurch%')";
      }

     $query .= " ORDER BY y.`id` DESC";    
               
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {
          $total_sum = $fetch->advnc_amt + $fetch->intrm_amt + $fetch->final_amt;
          $total_pend = $fetch->total_sum_all - ($fetch->lc_amnt + $fetch->chque_amnt);
            
        $data = array(
            $i,
            $fetch->po_no,
            $fetch->apprv_date,
            $fetch->organisation,
            $fetch->pname,
            $fetch->supplier_name,
            $fetch->supl_contact,
            $fetch->total_sum_all,
            $fetch->lc_amnt,
            $fetch->chque_amnt,
            $fetch->crdt_amnt,
            $total_sum,
            $total_pend,
            '',
            $fetch->complt_dte,
            $fetch->sname,
               
               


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