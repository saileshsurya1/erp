<?php
$filename = 'mstr_supl_dwnld.csv';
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
    
    $column_headers = array("Sl.No.","Supplier","Contact Person", "Destination", "Contact No.", "Email", "TIN", "PAN", "Created By","Created On");

    fputcsv($file, $column_headers);
   
    if($_POST['tab-pane']=="1"){
    
        $query = "SELECT x.*, a.`fullname` FROM `pur_supplier` x LEFT JOIN `mstr_emp` a ON a.`id` = x.`created_by` WHERE  x.`status`='1'";

} 

 
if($_POST['fdate']){
    $fdt = convertDateFormat($_POST['fdate']);
}if($_POST['edate']){
                $tdt = convertDateFormat($_POST['edate']);
            }
      $desgnt = $_POST['desgnt'];
      $contact_no = $_POST['contact_no'];
      $email = $_POST['email'];
      $pan = $_POST['pan'];
      $tin = $_POST['tin'];
      $raised_by = $_POST['raised_by'];
      $supplier_name = $_POST['supplier_name'];
      //$organisation = $_POST['organisation'];
      $contact_name = $_POST['contact_name'];
      $altbsurch = $_POST['search_input_all'];
                
    
                 if(isset($fdt) && isset($tdt)){
                $query .= " AND x.`created_on` BETWEEN '$fdt' AND '$tdt'";
               } else if(isset($fdt)){
                $query .= " AND x.`created_on` = '$fdt'";
               } else if(isset($tdt)){
                $query .= " AND x.`created_on` = '$tdt'";
               }
                if ($email != '') {  

         $query .= " AND x.`supplier_mail` LIKE '%$email%'";
      }      

      if ($desgnt !== '') {
         $query .= " AND x.`dsgntn` LIKE '%$desgnt%'";
      }
      if ($contact_no != '') {
         $query .= " AND (x.`supplier_contact` LIKE '%$contact_no%' OR x.`supplier_altno` LIKE '%$contact_no%')";
      }
      if ($supplier_name != '') {
         $query .= " AND x.`supplier_name` LIKE '%$supplier_name%'";
      }
      if ($contact_name != '') {
         $query .= " AND x.`contact_person` LIKE '%$contact_name%'";
      }
      if ($organisation != '') {
         $query .= " AND x.`org_name_id` = '$organisation'";
      }
      if ($tin != '') {
         $query .= " AND (x.`sup_tin_no` LIKE '%$tin%')";
      }
      if ($pan != '') {
         $query .= " AND (x.`supplier_pan` LIKE '%$pan%')";
      }
      if ($raised_by != '') {
         $query .= " AND (x.`created_by` = '$raised_by')";
      }
              if($altbsurch !=""){
         $query .= " AND ( DATE_FORMAT(x.`created_on`, '%d/%m/%Y') LIKE '%$altbsurch%' OR  x.`supplier_contact` LIKE '%$altbsurch%' OR  x.`supplier_altno` LIKE '%$altbsurch%' OR  x.`dsgntn` LIKE '%$altbsurch%' OR x.`supplier_name` LIKE '%$altbsurch%' OR c.`organisation` LIKE '%$altbsurch%'  OR x.`supplier_mail` LIKE '%$altbsurch%' OR a.`fullname` LIKE '%$altbsurch%' OR x.`contact_person` LIKE '%$altbsurch%' OR x.`sup_tin_no` LIKE '%$altbsurch%' OR x.`supplier_pan` LIKE '%$altbsurch%')";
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
            $fetch->supplier_name,
            $fetch->contact_person,
            
            $fetch->dsgntn,
            $fetch->supplier_contact,
            $fetch->supplier_mail,
            $fetch->sup_tin_no,
            $fetch->supplier_pan,
            $fetch->fullname,
            $fetch->created_on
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