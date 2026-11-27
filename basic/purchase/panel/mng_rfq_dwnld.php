<?php
$filename = 'rfq_dwld.csv';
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
    $column_headers = array("Sl.No.", "RFQ No.", "RFQ Date", "Project Type", "Project","Organisation", "Placed By", "No. Of Quotes");
    fputcsv($file, $column_headers);

    $query = "SELECT x.*,y.`pname`,a.`prj_type`,z.`fullname`, o.`organisation` as orgnm FROM `prj_rfq` x,`prj_project` y,`mstr_emp` z,`mstr_rate_rqst_type` a, `prj_organisation` o WHERE x.`prj_id` =y.`id` AND x.`prj_type`= a.`id` AND x.`status`='1' AND x.`maker_id`= z.`id` AND x.`rfq_type`='MANUAL'  AND y.`ptype_org`=o.`id`";
    if($_POST['fdate']){
    $fdt = convertDateFormat($_POST['fdate']);
} if($_POST['edate']){
                $tdt = convertDateFormat($_POST['edate']);
            }
                $placed_by = $_POST['placed_by'];
                $preje_type = $_POST['preje_type'];
                $rfq_no = $_POST['rfq_no'];
                $project_name = $_POST['pname'];
                $subproject = $_POST['spname'];
      $organisation = $_POST['organisation'];
      $altbsurch = $_POST['search_input_all'];

                if(isset($fdt) && isset($tdt)){
                   $query .= " AND date(x.`created_on`) BETWEEN '$fdt' AND '$tdt'";
               } else if(isset($fdt)){
                  $query .= " AND date(x.`created_on`) = '$fdt'";
               } else if(isset($tdt)){
                  $query .= " AND date(x.`created_on`) = '$tdt'";
               }
                if($placed_by!=''){
                  $query .= " AND x.`maker_id`='$placed_by'";
               } 
               if($rfq_no!=''){ 
                  $query .= " AND x.`rfq_no` LIKE '%$rfq_no%'";
               }
               if($preje_type!=''){
                $query .= " AND a.prj_type LIKE '%$preje_type%'";
               }
               if($project_name!=''){
                  $query .= " AND x.`prj_id` = '$project_name'";
               }
               if($subproject!=''){
                 $query .= " AND '$subproject' IN (x.`sp_id`)";
              }
               if($organisation!=''){
                $query .= " AND o.`id` = '$organisation'";
              }
              if($altbsurch !=""){
         $query .= " AND ( date(x.`created_on`) LIKE '%$altbsurch%' OR  x.`rfq_no` LIKE '%$altbsurch%' OR y.`pname` LIKE '%$altbsurch%' OR a.`prj_type` LIKE '%$altbsurch%' OR z.`fullname` LIKE '%$altbsurch%' OR '$altbsurch' IN(x.`sp_id`) OR o.`organisation` LIKE '%$altbsurch%')";
      }
               
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $date = $fetch->created_on;
        $dt = new DateTime($date); 
        $dt1 = $dt->format('Y-m-d');
        $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);
        $cntftch = mysqli_fetch_object($cntqry);

        $data = array(
            $i,
            $fetch->rfq_no,            
            $dt1,
            $fetch->prj_type,
            $fetch->pname,
            
            $fetch->orgnm,
            $fetch->fullname,
            $cntftch->num, 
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
