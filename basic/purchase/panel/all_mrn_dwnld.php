<?php
//error_reporting(0);
$filename = "all_mrn_report_sheet.csv";
header("Content-Description: File Transfer");

header("Content-Disposition: attachment; filename=".$filename);

header("Content-Type: application/csv");
header("Content-Type: text/html");
require_once('../../auth.php'); 
require_once('../../config.php');


$file = fopen($filename,"w"); 

    $column_headers = array("Sl.No.", "Supplier Name","Organisation Name","Invoice Name","PO No.","PR No.","Godown Name","Arrival Date","Contact No.","MRN No.","MRN Date","Responsible Person","MRN Status");

fputcsv($file,$column_headers);

if($_GET['tab_pane']=="1"){
    
        $query = "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation` FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no`  ORDER BY x.`id` DESC";

} 
if($_GET['tab_pane']=="2"){

	$sessionId = $_SESSION['ERP_SESS_ID'];
                           $dte  = date('Y-m-d');                           
                          $emp_qry = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte') UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte')");
                            while($emp=mysqli_fetch_object($emp_qry)){
                                   $emp_ar[] = $emp->empID;
                            }
    
                                       
    $query = '';
                                       if (in_array($sessionId, $emp_ar)) {
                                          
                                        $query .= "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`mrn_status` = '2' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` UNION ALL "; 
                                        
                                    } 

                                      $query .= "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`mrn_status` IN ('0','1') AND (((y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$sessionId' AND x.`created_on` > '2023-12-16'))";
}
if($_GET['tab_pane']=="3"){
    
                                       
    $query = "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation` FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`mrn_status`='0' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` ORDER BY x.`id` DESC";
}
      
               
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;    
                          
                          while($fetch=mysqli_fetch_object($result)) {

                            if($fetch->mrn_status == '0' ){ $mrn_status = 'NA';} else { $mrn_status = $fetch->mrn_no; }

 if($fetch->mrn_dte == '0000-00-00'){ $mrn_dt = 'NA';} else{ $mrn_dt = $fetch->mrn_dte;}

 if ($fetch->mrn_status == '0'){ $status = 'No';} else if($fetch->mrn_status ==  1) {  $status = 'Recheck';}else if($fetch->mrn_status ==  2){ $status = 'Submitted';} else{  $status = 'Approved';} 
                              $po_no = array();
                              $pr_no = array();
									$po_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$fetch->inv_no' AND x.`suplr_name_id` = '$fetch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$fetch->unique_id' AND x.`status` = '1' GROUP BY y.`pr_no`");
					while ($ft_po = mysqli_fetch_object($po_qry)){
					    array_push($pr_no, $ft_po->pr_no);
					    array_push($po_no, $ft_po->ref_po_no);
					}
	$listPr = implode(' , ', $pr_no);
	
	$listPo = implode(' , ', $po_no);                           


 
           
  $data = array(
            $i,
            $fetch->supplier_name,
            $fetch->organisation,
            $fetch->inv_no,
            $listPo,
            $listPr,
            $fetch->inventory_name,
            date("d/m/Y", strtotime($fetch->arrival_dte)),
            $fetch->dispatch_cntact_no,
            $mrn_status,
            $mrn_dt,
            $fetch->fullname,
            $status  
        );        

fputcsv($file,$data); 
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