<?php
$filename = 'view_quote_dwnld.csv';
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
    $column_headers = array("Sl.No","RFQ No","RFQ Date", "Quotation No", "Project Type", "Project Name","Organisation", "Supplier Name","Total Amount", "Date Of Quotation");
    fputcsv($file, $column_headers);
    $query = "SELECT x.*,y.`pname`,a.`prj_type`,z.`created_on` as req_date, o.`organisation` as orgnm FROM `prj_cs_quotation_original` x, `prj_project` y,`prj_rfq` z,`mstr_rate_rqst_type` a, `prj_organisation` o WHERE x.`prj_id` = y.`id` AND z.`prj_type`= a.`id` AND x.`rfq_no`= z.`id` AND x.`status`='1'  AND y.`ptype_org`=o.`id`";
    if($_POST['fdate']){
    $fdt = convertDateFormat($_POST['fdate']);
}
    if($_POST['edate']){
                $tdt = convertDateFormat($_POST['edate']);
            }
                $quote_no = $_POST['quote_no'];
                $prj_type = $_POST['proje_type'];
                $pname = $_POST['pname'];
                $supl_name = $_POST['supl_name'];
                $organisation = $_POST['organisation'];
                $altbsurch = $_POST['search_input_all'];
    
                if(isset($fdt) && isset($tdt)){
                $query .= " AND date(x.`created_on`) BETWEEN '$fdt' AND '$tdt'";
               } else if(isset($fdt)){
                $query .= " AND date(x.`created_on`) = '$fdt'";
               } else if(isset($tdt)){
                $query .= " AND date(x.`created_on`) = '$tdt'";
               }
                if($quote_no!=''){
                $query .= " AND x.`quote_no`LIKE '%$quote_no%'";
               } 
               if($prj_type!=''){ 
                $query .= " AND a.`prj_type` LIKE '%$prj_type%'";
               }
               if($pname!=''){
                $query .= " AND x.prj_id = '$pname'";
               }
               if($supl_name!=''){
                $query .= " AND x.`supl_name` LIKE '%$supl_name%'";
               }
               if($organisation!=''){
                $query .= " AND o.`id` = '$organisation'";
              }
              if($altbsurch !=""){
               $query .= " AND ( date(x.`created_on`) LIKE '%$altbsurch%' OR  x.`quote_no` LIKE '%$altbsurch%' OR y.`pname` LIKE '%$altbsurch%' OR a.`prj_type` LIKE '%$altbsurch%' OR x.`supl_name` LIKE '%$altbsurch%' OR x.`rfq_no` LIKE '%$altbsurch%' OR o.`organisation` LIKE '%$altbsurch%')";
            } 
               
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {

            
        $data = array(
            $i,
            $fetch->rfq_no,
            $fetch->req_date,
            $fetch->quote_no,
            $fetch->prj_type,
            $fetch->pname,
            $fetch->orgnm,
            $fetch->supl_name, 
            $fetch->total_sum_all,           
            $fetch->created_on,
            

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
