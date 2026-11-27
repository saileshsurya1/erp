<?php  $filename = 'rate_rqst_dwld.csv';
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
    $column_headers = array("Sl.No.", "RR No.", "Date", "Material", "Amount", "Supplier", "Project Type", "Project", "Sub Project", "Organisation", "Raised By", "Status");
    fputcsv($file, $column_headers);

    $query = "SELECT x.*,y.`pname`,z.`fullname`, a.`prj_type`, o.`id` as o_id, o.`organisation` FROM `pur_rate_request` x,`prj_project`y,`mstr_emp` z,`mstr_rate_rqst_type` a, `prj_organisation` o WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`prj_type`= a.`id` AND x.`status`='1' AND y.`ptype_org`=o.`id`";
    if($_POST['fdate']){
    $fdt = convertDateFormat($_POST['fdate']);
} if($_POST['edate']){
    $tdt = convertDateFormat($_POST['edate']);
}
                $raised_by = $_POST['raised_by'];
                $proje_type = $_POST['proje_type'];
                $rr_no = $_POST['rr_no'];
                $project = $_POST['project'];
                $supplier = $_POST['supplier'];
                $subproject = $_POST['spname'];
               $material = $_POST['material'];
               $organisation = $_POST['organisation'];
               $altbsurch = $_POST['search_input_all'];
    
    if(isset($fdt) && isset($tdt)){
                   $query .= " AND date(x.`req_dte_rr`) BETWEEN '$fdt' AND '$tdt'";
               } else if(isset($fdt)){
                  $query .= " AND date(x.`req_dte_rr`) = '$fdt'";
               } else if(isset($tdt)){
                  $query .= " AND date(x.`req_dte_rr`) = '$tdt'";
               }
                if($raised_by!=''){
                  $query .= " AND x.`req_rr_by_id`='$raised_by'";
               } 
               if($rr_no!=''){ 
                  $query .= " AND x.`req_no_rr` LIKE '%$rr_no%'";
               }
               if($proje_type!=''){
                $query .= " AND a.prj_type LIKE '%$proje_type%'";
               }
               if($project!=''){
                  $query .= " AND x.`prj_id` = '$project'";
               }
               if($subproject!=''){
                 $query .= " AND x.`sub_prjct` LIKE '%$subproject%'";
              }
              if($material!=''){
                 $query .= " AND x.`mtrls` LIKE '%$material%'";
              }
               if($supplier!=''){
                  $query .= " AND x.`supplier` LIKE '%$supplier%'";
               } 
               if($organisation!=''){
                $query .= " AND o.`id` = '$organisation'";
              }   
              if($altbsurch !=""){
                  $query .= " AND ( date(x.`req_dte_rr`) LIKE '%$altbsurch%' OR  x.`req_no_rr` LIKE '%$altbsurch%' OR y.`pname` LIKE '%$altbsurch%' OR a.`prj_type` LIKE '%$altbsurch%' OR z.`fullname` LIKE '%$altbsurch%' OR x.`supplier` LIKE '%$altbsurch%' OR x.`mtrls` LIKE '%$altbsurch%' OR x.`sub_prjct` LIKE '%$altbsurch%' OR o.`organisation` LIKE '%$altbsurch%')";
              }
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {

            if ($fetch->cncl_flag == 1) {
            $stus = "Canceled";
            
            } else {
            
                $stus = $fetch->current_stage;
            
            }
        
        $data = array(
            $i,
            $fetch->req_no_rr,
            $fetch->req_dte_rr,
            $fetch->mtrls,
            $fetch->final_amount,
            $fetch->supplier,
            $fetch->prj_type,  
            $fetch->pname,
            $fetch->sub_prjct,
            $fetch->fullname,
            $fetch->organisation,
            $stus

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
