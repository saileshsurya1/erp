<?php 
$filename = "Bill Discounting Report.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../../auth.php');
require_once('../../../config.php');
?>
 <?php
 if (isset($_GET['tabValue'])){
    $tabId = $_GET["tabValue"];
    $query = "SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_discounting` x,`prj_creditor` y,`mstr_emp` b,`prj_organisation` c WHERE x.`finacer_id`=y.`id` AND x.`created_by`=b.`id` AND x.`organ_id`=c.`id`";
    $search_input_all = $_GET['search_input_all'];
    $wherecon = "";
    if ($_GET["organisation"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.organ_id = '".$_GET["organisation"]."' ";
    }
    if ($_GET["financer"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.finacer_id = '".$_GET["financer"]."' ";
    }
    
    if ($search_input_all != '') {
            $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $search_input_all);
                if ($date !== false && !array_sum($date::getLastErrors())) {
                    $search_input_all1 = $date->format('Y-m-d');
                    $query .= " AND DATE(x.created_on) = '" . $search_input_all1 . "'";
                    $is_date = true;
                    // break;
                }
            }
        if (!$is_date) {
            $query .= " AND (c.organisation LIKE '%" . $search_input_all . "%' OR y.companynm LIKE '%" . $search_input_all . "%')";
        }
    }

    $query.= $wherecon;
    $result =mysqli_query($con,$query);
    $filename = "Bill Discounting Report.csv";

    $file = fopen($filename,"w");
    $lineData = array("sl no.","Financer","Organisation","Total Limit","Limit Used","Limit Process","Limit Available","Request No","Created By","Created On","Organisation","Financer","Request Amount","Status");
    fputcsv($file,$lineData);

    $sl=1;
    $created_by = $_SESSION['ERP_SESS_ID'];
    $i = 1;
    while($fetch = mysqli_fetch_object($result)){ 
        $slno = $i;
        $companynm = $fetch->companynm;
        $organ = $fetch->organisation; 
        //total limit
        $financer_id = mysqli_real_escape_string($con, $fetch->finacer_id);
        $organ_id = mysqli_real_escape_string($con, $fetch->organ_id);
        $limit_qry = mysqli_query($con, "SELECT total_amount FROM fin_rxil_financer WHERE financer_id = '$financer_id' AND orgnz_id='$organ_id' AND status = 1");

        if ($limit_qry) {
            $limit_qry_row = mysqli_fetch_object($limit_qry);
            $totallimit_qry = $limit_qry_row->total_amount ? $limit_qry_row->total_amount : 0.00;
        } else {
            $totallimit_qry = 0.00;
        } 
        //limit used
        $limit_used_qry = mysqli_query($con, "SELECT SUM(request_amount) AS limit_used FROM fin_rxil_discounting WHERE finacer_id = $fetch->finacer_id AND status = 1");
        $limit_used_row = mysqli_fetch_object($limit_used_qry);
        $totalLimit_used = $limit_used_row->limit_used ? $limit_used_row->limit_used : 0.00;
        //limit process
        $limit_process_qry = mysqli_query($con, "SELECT SUM(request_amount) AS limit_process FROM fin_rxil_discounting WHERE finacer_id = $fetch->finacer_id AND status IN (0, 2)");
        $limit_process_row = mysqli_fetch_object($limit_process_qry);
        $totalLimit_process = $limit_process_row->limit_process ? $limit_process_row->limit_process : 0.00;

        $limit_available = $totallimit_qry - ($totalLimit_used + $totalLimit_process); 

        if ($fetch->status == 1) {
            $stat = "Approved";
        } else if ($fetch->status == 0 || $fetch->status == 2) {
            $stat = "Pending";
        }

        $lineData = array($slno,$companynm,$organ,number_format($totallimit_qry,2),number_format($totalLimit_used,2),number_format($totalLimit_process,2),number_format($limit_available,2),$fetch->discount_req_no,$fetch->fullname,$fetch->created_on,$fetch->organisation,$fetch->companynm,$fetch->request_amount,$stat);
        fputcsv($file,$lineData);
            $i++;
    }
}
fclose($file); 
readfile($filename);
   
   // deleting file
unlink($filename);
exit();
?>