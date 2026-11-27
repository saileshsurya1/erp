<?php
$filename = 'dispatch_dwnld.csv';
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
    
    $column_headers = array("Sl.No.","Transit Date","Dispatch Date", "Invoice No.", "Invoice Date", "Supplier Name", "Organisation", "Project", "Godown", "From", "To", "Arrival Date");

    fputcsv($file, $column_headers);
   
    if($_POST['tab-pane']=="1"){
    
        $query = "SELECT x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '0'";

} 
if($_POST['tab-pane']=="2"){
    
                                       
    $query = "SELECT x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '1'";
}
 
if($_POST['fdate']){
    $fdt = convertDateFormat($_POST['fdate']);
}if($_POST['edate']){
                $tdt = convertDateFormat($_POST['edate']);
            }
      $inv_no = $_POST['inv_no'];
      $supplier_name = $_POST['supplier_name'];
      $organisation = $_POST['organisation'];
      $pname = $_POST['project'];
      $godwn_id = $_POST['godown_name'];
      $altbsurch = $_POST['search_input_all'];
                
    
                 if(isset($fdt) && isset($tdt)){
                $query .= " AND x.`dispatch_date` BETWEEN '$fdt' AND '$tdt'";
               } else if(isset($fdt)){
                $query .= " AND x.`dispatch_date` = '$fdt'";
               } else if(isset($tdt)){
                $query .= " AND x.`dispatch_date` = '$tdt'";
               }
                if ($pname !== '') {
         $query .= " AND z.id = '$pname'";
      }
      if ($inv_no != '') {
         $query .= " AND x.`inv_no` LIKE '%$inv_no%'";
      }
      if ($supplier_name != '') {
         $query .= " AND x.`suplr_name_id` = '$supplier_name'";
      }
      if ($organisation != '') {
         $query .= " AND x.`org_name_id` = '$organisation'";
      }
      if ($godwn_id != '') {
         $query .= " AND x.`godwn_id` = '$godwn_id'";
      }
              if($altbsurch !=""){
          $query .= " AND ( DATE_FORMAT(x.`dispatch_date`, '%d/%m/%Y') LIKE '%$altbsurch%' OR  x.`inv_no` LIKE '%$altbsurch%' OR z.`pname` LIKE '%$altbsurch%' OR y.`supplier_name` LIKE '%$altbsurch%' OR a.`organisation` LIKE '%$altbsurch%'  OR b.`inventory_name` LIKE '%$altbsurch%')";
      }


        $query .= "  ORDER BY x.`id` DESC";      
           
               
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {

            

           

            
        $data = array(
            $i,
            $fetch->created_on,
            $fetch->dispatch_date,
            $fetch->inv_no." dated. ".$fetch->invc_dte,
            $fetch->invc_dte,
            $fetch->supplier_name,
            $fetch->organisation,
            $fetch->pname,
            $fetch->inventory_name,
            $fetch->dispatch_from,
            $fetch->dispatch_to,
            $fetch->arrval_date
            
            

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
