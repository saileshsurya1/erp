<?php
//error_reporting(0);
$filename = "mrn_report_sheet.csv";
header("Content-Description: File Transfer");

header("Content-Disposition: attachment; filename=".$filename);

header("Content-Type: application/csv");
header("Content-Type: text/html");
require_once('../../auth.php'); 
require_once('../../config.php');

function convertDateFormat($inputDate) {        
        $dateArray = explode('/', $inputDate);
        
        
        
        $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
        return $result;
      }
$file = fopen($filename,"w"); 

    $column_headers = array("Sl.No.", "Supplier Name","Organisation Name","Invoice Name","PO No.","PR No.","Godown Name","Arrival Date","Contact No.","MRN No.","MRN Date","Responsible Person","MRN Status");

fputcsv($file,$column_headers);

if($_POST['tab-pane']=="1"){
    
        $query = "SELECT nt.* FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation` FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no`) AS nt WHERE 1";

} 
if($_POST['tab-pane']=="2"){

    $sessionId = $_SESSION['ERP_SESS_ID'];
                           $dte  = date('Y-m-d');                           
                          $emp_qry = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte') UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte')");
                            while($emp=mysqli_fetch_object($emp_qry)){
                                   $emp_ar[] = $emp->empID;
                            }
    
                                       
    $query = 'SELECT nt.* FROM (';
                                       if (in_array($sessionId, $emp_ar)) {
                                          
                                        $query .= "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`mrn_status` = '2' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` UNION ALL "; 
                                        
                                    } 

                                      $query .= "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`mrn_status` IN ('0','1') AND (((y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$sessionId' AND x.`created_on` > '2023-12-16'))) AS nt WHERE 1";
}
if($_POST['tab-pane']=="3"){
    
                                       
    $query = "SELECT nt.* FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation` FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`mrn_status`='0' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no`) AS nt WHERE 1";
}
      if($_POST['fdate']){
    $fdt = convertDateFormat($_POST['fdate']);
}if($_POST['edate']){
                $tdt = convertDateFormat($_POST['edate']);
            }
      $inv_no = $_POST['inv_no'];
      $supplier_name = $_POST['supplier_name'];
      $organisation = $_POST['organisation'];
      $mrn_no = $_POST['mrn_no'];
      $resp_by = $_POST['resp_by'];
      $godwn_id = $_POST['godown_name'];
      $altbsurch = $_POST['search_input_all'];
                
    
                 if(isset($fdt) && isset($tdt)){
                $query .= " AND date(nt.`created_on`) BETWEEN '$fdt' AND '$tdt'";
               } else if(isset($fdt)){
                $query .= " AND date(nt.`created_on`) = '$fdt'";
               } else if(isset($tdt)){
                $query .= " AND date(nt.`created_on`) = '$tdt'";
               }
                if ($mrn_no !== '') {
         $query .= " AND nt.`mrn_no` LIKE '%$mrn_no%'";
      }
      if ($inv_no != '') {
         $query .= " AND nt.`inv_no` LIKE '%$inv_no%'";
      }
      if ($supplier_name != '') {
         $query .= " AND nt.`suplr_name_id` = '$supplier_name'";
      }
      if ($organisation != '') {
         $query .= " AND nt.`org_name_id` = '$organisation'";
      }
      if ($godwn_id != '') {
         $query .= " AND nt.`godwn_id` = '$godwn_id'";
      }
      if ($resp_by != '') {
         $query .= " AND nt.`rspnb_prsn_id` = '$resp_by'";
      }
              if($altbsurch !=""){
          $query .= " AND ( DATE_FORMAT(nt.`created_on`, '%d/%m/%Y') LIKE '%$altbsurch%' OR  nt.`inv_no` LIKE '%$altbsurch%' OR nt.`mrn_no` LIKE '%$altbsurch%' OR nt.`supplier_name` LIKE '%$altbsurch%' OR nt.`organisation` LIKE '%$altbsurch%'  OR nt.`inventory_name` LIKE '%$altbsurch%' OR nt.`fullname` LIKE '%$altbsurch%' OR DATE_FORMAT(nt.`arrival_dte`, '%d/%m/%Y') LIKE '%$altbsurch%' OR DATE_FORMAT(nt.`mrn_dte`, '%d/%m/%Y') LIKE '%$altbsurch%' OR nt.`dispatch_cntact_no` LIKE '%$altbsurch%')";
      } 
     $query .= " ORDER BY nt.`id` DESC";     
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