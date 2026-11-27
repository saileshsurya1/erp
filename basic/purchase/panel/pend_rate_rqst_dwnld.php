<?php
$filename = 'pend_rate_rqst_dwld.csv';
header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");
    header("Content-Type: text/html");
    require_once('../../auth.php');
    require_once('../../config.php');
    
    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No.", "RR No.", "Date", "Material", "Amount", "Supplier", "Project Type", "Project", "Sub Project", "Raised By", "Status");
    fputcsv($file, $column_headers);

    $prsn_id = $_SESSION['ERP_SESS_ID'];

    $query = "SELECT x.*,y.`pname`,z.`fullname`, a.`prj_type` FROM `pur_rate_request` x,`prj_project` y,`mstr_emp` z,`mstr_rate_rqst_type` a,`mstr_rate_rqst_stg_aaprvl` b WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`status`='1' AND a.`unique_id`=b.`unique_id` AND x.`prj_type`=a.`id` AND IF(x.`current_stage` = 'Revised', x.`req_rr_by_id`='$prsn_id', b.`stage_nm`=x.`next_stage` AND b.`apprvl_emp_id`='$prsn_id') AND x.`cncl_flag`= '0' GROUP BY x.`req_no_rr`";

    $fdt = $_POST['fdate'];
                $tdt = $_POST['edate'];
                $raised_by = $_POST['raised_by'];
                $proje_type = $_POST['proje_type'];
                $rr_no = $_POST['rr_no'];
                $project = $_POST['project'];
                $supplier = $_POST['supplier'];
    
    if($fdt!='' && $tdt!=''){
                   $query .= " AND date(x.`req_dte_rr`) BETWEEN '$fdt' AND '$tdt'";
               } else if($fdt!=''){
                  $query .= " AND date(x.`req_dte_rr`) = '$fdt'";
               } else if($tdt!=''){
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
               if($supplier!=''){
                  $query .= " AND x.`supplier` LIKE '%$supplier%'";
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
