<?php
require_once('../config.php');
  
  
$filename = 'sd_report.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Month", "Project","Sub Project", "Client", "Amount");
fputcsv($file, $column_headers);

$pro_id = $_GET['pro_id'];
$sub_id = $_GET['sub_id'];
$query = $_GET['action'];

    
$filter_query = $query;
$sql_sp = mysqli_query($con,$filter_query);
$i=1;
$statement = mysqli_query($con,$query);
$total_data = mysqli_num_rows($statement);
if(mysqli_num_rows($sql_sp)>0){
        while($fetch_sp= mysqli_fetch_object($sql_sp)){
        $prj_id=$fetch_sp->p_id;
        $sub_prj_id=$fetch_sp->sp_id;
        $c=$fetch_sp->pname;
        $d=$fetch_sp->spname;
        $colse_date=$fetch_sp->close_date;
        //$client=$fetch_sp->client_name;

        $cstmr = mysqli_query($con,"SELECT companynm FROM fin_customers WHERE id = '$fetch_sp->client_name' OR companynm='$fetch_sp->client_name'");
        $ftch_cstmr = mysqli_fetch_object($cstmr);
        if(isset($ftch_cstmr->companynm)){
            $e = $ftch_cstmr->companynm;
        }else{
            $e = '';
        } 
        
        $prj_billprint_sql=$sql_fetch = mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE project_id='$prj_id' AND sp_id='$sub_prj_id' AND approve_status='7' AND EI_inv_no!=''");
        $bill_print_no=mysqli_num_rows($prj_billprint_sql);
        $prj_coll_amt=0;
        if($bill_print_no>0){
            while($billprint_fetch=mysqli_fetch_object($prj_billprint_sql)){
                $ei_inv_no=$billprint_fetch->EI_inv_no;
                $colt_sql=mysqli_query($con,"SELECT SUM(amount) AS col_tot_amount FROM coll_cllt_deduction WHERE EI_inv_no='$ei_inv_no' AND collt_deduction NOT IN (10,59)");
                $col_num=mysqli_num_rows($colt_sql);

                if($col_num>0){
                $col_row=mysqli_fetch_object($colt_sql);
                $col_tot_amt=$col_row->col_tot_amount;
                }else{
                $col_tot_amt=0;
                }
                $prj_coll_amt=$prj_coll_amt+$col_tot_amt;
            }
        }

        $cmc_billprint_sql=$sql_fetch = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE project_id='$prj_id' AND sp_id='$sub_prj_id' AND approve_status='7' AND EI_inv_no!=''");
        $cmc_billprint_no=mysqli_num_rows($prj_billprint_sql);
        $cmc_coll_amt=0;
        if($cmc_billprint_no>0){
            while($cmc_billprint_fetch=mysqli_fetch_object($cmc_billprint_sql)){
                $cmc_ei_inv_no=$cmc_billprint_fetch->EI_inv_no;
                $cmc_colt_sql=mysqli_query($con,"SELECT SUM(amount) AS cmc_col_tot_amount FROM coll_cllt_deduction WHERE EI_inv_no='$cmc_ei_inv_no' AND collt_deduction NOT IN (10,59)");
                $cmc_col_num=mysqli_num_rows($colt_sql);

                if($cmc_col_num>0){
                $cmc_col_row=mysqli_fetch_object($cmc_colt_sql);
                $cmc_col_tot_amt=$cmc_col_row->cmc_col_tot_amount;
                }else{
                $cmc_col_tot_amt=0;
                }
                $cmc_coll_amt=$cmc_coll_amt+$cmc_col_tot_amt;
            }
        }
        
        $collectable_amount=$cmc_coll_amt+$prj_coll_amt;

        $sql_fetch = mysqli_query($con,"SELECT x.*, z.`pname`,a.`spname` FROM `prj_valuation` x , `prj_project` z, `prj_subproject` a WHERE x.subprj_id='$sub_prj_id' AND x.`project_id` = z.`id` AND x.`subprj_id` = a.`id` AND x.`status` = '1' ");
        if(mysqli_num_rows($sql_fetch)>0){
            $fetch_vl = mysqli_fetch_object($sql_fetch);
            $period=$fetch_vl->main_time;
            $period_mode=$fetch_vl->select_main_mode;
            
            
        }else{
            $period=0;
            $period_mode="";
            
        }
        if($period_mode=="Yearly"){
            $p='+'.$period .' year';
            $s = strtotime($p, strtotime($colse_date));
            $period_date=date('Y-m-d', $s);
        }else if($period_mode=="Monthly"){
            $p='+'.$period .' months';
            $s = strtotime($p, strtotime($colse_date));
            $period_date=date('Y-m-d', $s);
        }else if($period_mode=="Quarterly"){
            $mth=$period*3;
            $p='+'.$mth .' months';
            $s = strtotime($p, strtotime($colse_date));
            $period_date=date('Y-m-d', $s);
        }else if($period_mode=="Half Yearly"){
            $mth=$period*6;
            $p='+'.$mth .' months';
            $s = strtotime($p, strtotime($colse_date));
            $period_date=date('Y-m-d', $s);
        }else{
            $period_date="";
        }
        
        $f=$collectable_amount;
        
        $lineData = array($i, $period_date, $c, $d, $e, $f);
        fputcsv($file, $lineData);
        $i++;
    }
    
}
fclose($file);

header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");


readfile($filename);
unlink($filename);
exit();


?>