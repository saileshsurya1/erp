<?php
$filename = 'all_mstr_supl_dwnld.csv';
header("Content-Description: File Transfer");
 header("Content-Disposition: attachment; filename=" . $filename);
 header("Content-Type: application/csv");
 header("Content-Type: text/html");
    require_once('../../auth.php');
    require_once('../../config.php');
    
    $file = fopen($filename, 'w');
    
    
    $column_headers = array("Sl.No.","Supplier","Contact Person", "Designation", "Contact No.", "Email", "TIN", "PAN", "Created By","Created On");
   
    
    fputcsv($file, $column_headers);
    

    if($_GET['tab_pane']=="1"){
    
    $query = "SELECT x.*, a.`fullname` FROM `pur_supplier` x LEFT JOIN `mstr_emp` a ON a.`id` = x.`created_by`  WHERE  x.`status`='1'";

} 

$fdt = $_GET['fdt'];
      $tdt = $_GET['tdt'];
      $altbsurch = $_GET['search_input_all'];
      
      $desgnt = $_GET['desgnt'];
      $contact_no = $_GET['contact_no'];
      $email =$_GET['email'];
      $tin = $_GET['tin'];
      $pan = $_GET['pan'];
      $supplier_name = $_GET['supplier_name'];
      
      $contact_name = $_GET['contact_name'];
      $raised_by = $_GET['raised_by'];
                        
                        /*if(isset($_GET['query'])){
                            $query = $_GET['query'];
                        }*/
                        
                        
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
      if ($tin != '') {
         $query .= " AND (x.`sup_tin_no` LIKE '%$tin%')";
      }
      if ($pan != '') {
         $query .= " AND (x.`supplier_pan` LIKE '%$pan%')";
      }
      if ($raised_by != '') {
         $query .= " AND (x.`created_by` = '$raised_by')";
      }
            if($fdt!='' && $tdt!=''){
            $query .= " AND date(x.`created_on`) BETWEEN '$fdt' AND '$tdt'";
            } else if($fdt!=''){
            $query .= " AND date(x.`created_on`) = '$fdt'";
            } else if($tdt!=''){
            $query .= " AND date(x.`created_on`) = '$tdt'";
            }            
        if($altbsurch !=""){
         $query .= " AND ( DATE_FORMAT(x.`created_on`, '%d/%m/%Y') LIKE '%$altbsurch%' OR  x.`supplier_contact` LIKE '%$altbsurch%' OR  x.`supplier_altno` LIKE '%$altbsurch%' OR  x.`dsgntn` LIKE '%$altbsurch%' OR x.`supplier_name` LIKE '%$altbsurch%' OR x.`supplier_mail` LIKE '%$altbsurch%' OR a.`fullname` LIKE '%$altbsurch%' OR x.`contact_person` LIKE '%$altbsurch%' OR x.`sup_tin_no` LIKE '%$altbsurch%' OR x.`supplier_pan` LIKE '%$altbsurch%')";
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
            //$fetch->organisation,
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