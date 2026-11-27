<?php
//error_reporting(0);
$filename = "supplierlist_report_sheet.csv";
header("Content-Description: File Transfer");

header("Content-Disposition: attachment; filename=".$filename);

header("Content-Type: application/csv");
header("Content-Type: text/html");
 require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php

    
     


$file = fopen($filename,"w");
function convertDateFormat($inputDate) {        
        $dateArray = explode('/', $inputDate);
        
        
        
        $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
        return $result;
      }
    $lineData = array("#","Last Date","Material","Organisation","Project","Supplier Name","Supplier GST No.","Supplier Address","Supplier Mail ID","Supplier Contact");
    fputcsv($file,$lineData);
//$enqryqry = mysqli_query($con,"SELECT p.* FROM (SELECT x.* FROM `prj_cs_quotation` x, `prj_cs_quotation_material` y WHERE y.`matid` = $mtid AND x.`unique_id` = y.`unique_id` AND x.`status`='1' GROUP BY x.`supl_contact`) AS p GROUP BY p.`supl_mail`");

$query = "SELECT b.*, z.`material_name`, x.`pname`, DATE(b.`created_on`) as cdate, c.`organisation`, y.`matid` FROM `prj_project` x, `prj_cs_quotation` b, `prj_organisation` c, `prj_cs_quotation_material` y, `prj_material` z WHERE b.`prj_id` = x.`id` AND b.`unique_id` = y.`unique_id` AND b.`status`='1' AND b.`org_id` = c.`id` AND y.`matid` = z.`id`";


if($_POST['fdate']){
    $fdt = convertDateFormat($_POST['fdate']);
}if($_POST['edate']){
                $tdt = convertDateFormat($_POST['edate']);
            }
      $project = $_POST['project'];
      $supplier_name = $_POST['supplier'];
      $organisation = $_POST['organisation'];
      $material = $_POST['matid'];
      
      $altbsurch = $_POST['search_input_all'];
                
    
                 if(isset($fdt) && isset($tdt)){
                $query .= " AND date(b.`created_on`) BETWEEN '$fdt' AND '$tdt'";
               } else if(isset($fdt)){
                $query .= " AND date(b.`created_on`) = '$fdt'";
               } else if(isset($tdt)){
                $query .= " AND date(b.`created_on`) = '$tdt'";
               }
                if ($project !== '') {
         $query .= " AND b.`prj_id` = '$project'";
      }
      if ($material != '') {
         $query .= " AND y.`matid` = '$material'";
      }
      if ($supplier_name != '') {
         $query .= " AND b.`supl_name` LIKE '%$supplier_name%'";
      }
      if ($organisation != '') {
         $query .= " AND b.`org_id` = '$organisation'";
      }
      
              if($altbsurch !=""){
          $query .= " AND ( DATE_FORMAT(b.`created_on`, '%d/%m/%Y') LIKE '%$altbsurch%' OR  x.`pname` LIKE '%$altbsurch%' OR b.`supl_name` LIKE '%$altbsurch%' OR z.`material_name` LIKE '%$altbsurch%' OR nt.`organisation`` LIKE '%$altbsurch%'  OR c.`organisation` LIKE '%$altbsurch%' OR b.`supl_gst` LIKE '%$altbsurch%' OR b.`supl_address` LIKE '%$altbsurch%' OR b.`supl_mail` LIKE '%$altbsurch%' OR b.`supl_contact` LIKE '%$altbsurch%')";
      } 
     $query .= " GROUP BY b.`supl_contact` ORDER BY b.`id` DESC";     
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{

                  

        
$enqryqry = mysqli_query($con,$query);
                 

 $i = 1;

while($fetchp = mysqli_fetch_object($enqryqry)){ 

$material_name = $fetchp->material_name;

$organisation = $fetchp->organisation;

$pname = $fetchp->pname;

 $supl_gst = $fetchp->supl_gst;                           
                         
$supl_date = date('d/m/Y', strtotime($fetchp->cdate)); 
$supl_name = $fetchp->supl_name;
$supl_address = $fetchp->supl_address;
 
                        $supl_mail = $fetchp->supl_mail;
                       
   
         $supl_contact = $fetchp->supl_contact;                        
                            
                          

	
$lineData = array($i,$supl_date,$material_name,$organisation,$pname,$supl_name,$supl_gst,$supl_address,$supl_mail,$supl_contact);
fputcsv($file,$lineData);
 $i++;

}
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
unlink($filename);
exit();
										

?>