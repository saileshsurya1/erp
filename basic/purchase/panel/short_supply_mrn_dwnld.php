<?php
$filename = 'short_supply_mrn_dwnld.csv';
 header("Content-Description: File Transfer");
 header("Content-Disposition: attachment; filename=" . $filename);
 header("Content-Type: application/csv");
 header("Content-Type: text/html");
    require_once('../../auth.php');
    require_once('../../config.php');

    function convertDateFormat($inputDate) {        
        $dateArray = explode('/', $inputDate);
        
        
        
        $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
        return $result;
      }

    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No","SMRN No.","SMRN Date", "MRN No.", "Invoice No", "Supplier Name","Organisation", "Godown","Status");
    fputcsv($file, $column_headers);
    $query = "SELECT nt.* FROM (SELECT x.`mrn_no`, x.`inv_no`, y.`inventory_name`,x.`suplr_name_id`,x.`godwn_id`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`,b.`org_name_id`, c.`organisation`, a.* FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_smrn` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`ref_mrn_id` = x.`id` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no`) AS nt WHERE 1 ";
                if($_POST['fdate']){
    $fdt = convertDateFormat($_POST['fdate']);
}if($_POST['edate']){
                $tdt = convertDateFormat($_POST['edate']);
            }
                $inv_no = $_POST['inv_no'];
      $mrn_no = $_POST['mrn_no'];
      $supplier_name = $_POST['supplier_name'];
      $organisation = $_POST['organisation'];
     
      $godwn_id = $_POST['godown_name'];

      $altbsurch = $_POST['search_input_all'];
                
                if ($mrn_no !== '') {
         $query .= " AND nt.`mrn_no` LIKE '%$mrn_no%'";
      }
      if ($inv_no != '') {
         $query .= " AND nt.`inv_no` LIKE '%$inv_no%'";
      }
      if ($supplier_name != '') {
         $query .= " AND nt.`suplr_name_id` = '$supplier_name'";
      }
      
      if ($godwn_id != '') {
         $query .= " AND nt.`godwn_id` = '$godwn_id'";
      }
      

     
            if(isset($fdt) && isset($tdt)){
            $query .= " AND date(nt.`created_on`) BETWEEN '$fdt' AND '$tdt'";
            } else if(isset($fdt)){
            $query .= " AND date(nt.`created_on`) = '$fdt'";
            } else if(isset($tdt)){
            $query .= " AND date(nt.`created_on`) = '$tdt'";
            }

            if($altbsurch !=""){
               
         $query .= " AND ( DATE_FORMAT(nt.`created_on`, '%d/%M/%Y') = '$altbsurch' OR  nt.`inv_no` LIKE '%$altbsurch%' OR  nt.`mrn_no` LIKE '%$altbsurch%' OR nt.`supplier_name` LIKE '%$altbsurch%' OR nt.`inventory_name` LIKE '%$altbsurch%')";
         
         
        }
              
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
    $Error_message = "NO RECORDS FOUND.";
    }else{       
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        if ($fetch->status == '0'){ $stus = 'Cancel';} else if($fetch->status ==  1) { $stus = 'Recheck';}else if($fetch->status ==  2){$stus = 'Pending';} else{ $stus = 'Completed';}  
    $data = array(
    $i,
    $fetch->id,
    $fetch->created_on,
    $fetch->mrn_no,
    $fetch->inv_no,
    $fetch->supplier_name, 
    $fetch->organisation,
    $fetch->inventory_name,
    $stus,
               
   
    );
        fputcsv($file, $data);  
        $i++;
    }
}
    fclose($file);
    readfile($filename);
    unlink($filename);
    exit();
?>
