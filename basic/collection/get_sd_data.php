<?php 
require_once('../config.php'); 

$action = $_REQUEST['action'];
if($action=="view_sd_ajax"){
    //echo "SELECT x.pname,x.id as p_id,a.id as sp_id,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' ORDER BY y.`id`";
    //print_r($_POST); exit;
    $limit = $_POST['limit'];
    $page = 1;
    if($_POST['page']){
        if($_POST['page'] > 1){
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
        }else{
            $start = 0;
        }
    } else if(isset($_SESSION['pgNum'])){
        if($_POST['start']==0){
            $start = 0;
        }else{
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
        }
    }else{
        $start = 0;
    }

    $response = array();

    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;

    $output ="";
    $output1 ="";
    $wherecon ="";

    $prj_id=$_POST['pro_id'];
    $subprj_id=$_POST['sub_id'];
    
    if($prj_id=="" || $prj_id=="null"){
        $wherecon .="";
        if($subprj_id=="" || $subprj_id=="null"){
        $wherecon .="";
        }else{
            $wherecon .="AND id='$subprj_id'";
        } 
    }else{
        $wherecon .="AND pid='$prj_id'";
        if($subprj_id=="" || $subprj_id=="null"){
        $wherecon .="";
        }else{
            $wherecon .="AND id='$subprj_id'";
        }   
        
    }

    $query = $_POST['query'];

    
    $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
    $sql_sp = mysqli_query($con,$filter_query);
    $i=$start + 1;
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
        $col_gst_tot_amount=0;
        $col_tds_tot_amount=0;
        $col_tot_amount=0;
        $non_col_tot_amount=0;
        if($bill_print_no>0){
            while($billprint_fetch=mysqli_fetch_object($prj_billprint_sql)){
                $ei_inv_no=$billprint_fetch->EI_inv_no;
                $colt_gst_sql=mysqli_query($con,"SELECT SUM(amount) AS col_gst_tot_amount FROM coll_cllt_deduction WHERE EI_inv_no='$ei_inv_no' AND collt_deduction = '10'");
                $col_gst_num=mysqli_num_rows($colt_gst_sql);

                if($col_gst_num>0){
                $col_gst_row=mysqli_fetch_object($colt_gst_sql);
                $col_gst_tot_amount=$col_gst_row->col_gst_tot_amount;
                }else{
                $col_gst_tot_amount=0;
                }

                $colt_tds_sql=mysqli_query($con,"SELECT SUM(amount) AS col_tds_tot_amount FROM coll_cllt_deduction WHERE EI_inv_no='$ei_inv_no' AND collt_deduction = '59'");
                $col_tds_num=mysqli_num_rows($colt_tds_sql);

                if($col_tds_num>0){
                $col_tds_row=mysqli_fetch_object($col_tds_num);
                $col_tds_tot_amount=$col_tds_row->col_tds_tot_amount;
                }else{
                $col_tds_tot_amount=0;
                }

                $colt_sql=mysqli_query($con,"SELECT SUM(amount) AS col_tot_amount FROM coll_cllt_deduction WHERE EI_inv_no='$ei_inv_no' AND collt_deduction NOT IN ('10','59')");
                $col_num=mysqli_num_rows($colt_sql);

                if($col_num>0){
                $col_row=mysqli_fetch_object($colt_sql);
                $col_tot_amount=$col_row->col_tot_amount;
                }else{
                $col_tot_amount=0;
                }

                $non_colt_sql=mysqli_query($con,"SELECT SUM(amount) AS non_col_tot_amount FROM coll_non_cllt_deduction WHERE EI_inv_no='$ei_inv_no'");
                $non_col_num=mysqli_num_rows($non_colt_sql);

                if($non_col_num>0){
                $non_col_row=mysqli_fetch_object($_non_colt_sql);
                $non_col_tot_amount=$non_col_row->non_col_tot_amount;
                }else{
                $non_col_tot_amount=0;
                }

                
                $prj_coll_amt=$prj_coll_amt+$col_gst_tot_amount+$col_tds_tot_amount+$col_tot_amount+$non_col_tot_amount;
            }
        }

        $cmc_billprint_sql=$sql_fetch = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE project_id='$prj_id' AND sp_id='$sub_prj_id' AND approve_status='7' AND EI_inv_no!=''");
        $cmc_billprint_no=mysqli_num_rows($prj_billprint_sql);
        $cmc_coll_amt=0;
        $cmc_col_gst_tot_amount=0;
        $cmc_col_tds_tot_amount=0;
        $cmc_col_tot_amount=0;
        $cmc_non_col_tot_amount=0;
        if($cmc_billprint_no>0){
            while($cmc_billprint_fetch=mysqli_fetch_object($cmc_billprint_sql)){
                $cmc_ei_inv_no=$cmc_billprint_fetch->EI_inv_no;
                $cmc_colt_gst_sql=mysqli_query($con,"SELECT SUM(amount) AS cmc_col_gst_tot_amount FROM coll_cllt_deduction WHERE EI_inv_no='$cmc_ei_inv_no' AND collt_deduction = '10'");
                $cmc_col_gst_num=mysqli_num_rows($cmc_colt_gst_sql);

                if($cmc_col_gst_num>0){
                $col_gst_row=mysqli_fetch_object($cmc_colt_gst_sql);
                $cmc_col_gst_tot_amount=$cmc_col_gst_row->cmc_col_gst_tot_amount;
                }else{
                $cmc_col_gst_tot_amount=0;
                }

                $cmc_colt_tds_sql=mysqli_query($con,"SELECT SUM(amount) AS cmc_col_tds_tot_amount FROM coll_cllt_deduction WHERE EI_inv_no='$cmc_ei_inv_no' AND collt_deduction = '59'");
                $cmc_col_tds_num=mysqli_num_rows($cmc_colt_tds_sql);

                if($cmc_col_tds_num>0){
                $cmc_col_tds_row=mysqli_fetch_object($cmc_colt_tds_sql);
                $cmc_col_tds_tot_amount=$cmc_col_tds_row->col_tds_tot_amount;
                }else{
                $cmc_col_tds_tot_amount=0;
                }

                $cmc_colt_sql=mysqli_query($con,"SELECT SUM(amount) AS cmc_col_tot_amount FROM coll_cllt_deduction WHERE EI_inv_no='$cmc_ei_inv_no' AND collt_deduction NOT IN ('10','59')");
                $col_num=mysqli_num_rows($colt_sql);

                if($cmc_col_num>0){
                $col_row=mysqli_fetch_object($cmc_colt_sql);
                $cmc_col_tot_amount=$cmc_col_row->cmc_col_tot_amount;
                }else{
                $cmc_col_tot_amount=0;
                }

                $cmc_non_colt_sql=mysqli_query($con,"SELECT SUM(amount) AS cmc_non_col_tot_amount FROM coll_non_cllt_deduction WHERE EI_inv_no='$cmc_ei_inv_no'");
                $non_col_num=mysqli_num_rows($non_colt_sql);

                if($non_col_num>0){
                $cmc_non_col_row=mysqli_fetch_object($cmc_non_colt_sql);
                $cmc_non_col_tot_amount=$cmc_non_col_row->cmc_non_col_tot_amount;
                }else{
                $cmc_non_col_tot_amount=0;
                }

                $cmc_coll_amt=$cmc_coll_amt+$cmc_col_tot_amt+$cmc_col_gst_tot_amount+$cmc_col_tds_tot_amount+$cmc_non_col_tot_amount;
            }
        }
        $total_gst_coll_amt=$col_gst_tot_amount+$cmc_col_gst_tot_amount;
        $total_tds_coll_amt=$col_tds_tot_amount+$cmc_col_tds_tot_amount;
        $other_coll_amt=$col_tot_amount+$cmc_col_tot_amount;
        $total_non_coll_amt=$non_col_tot_amount+$cmc_non_col_tot_amount;
        $total_deduct_amount=$cmc_coll_amt+$prj_coll_amt;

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

        $f=$total_gst_coll_amt;
        $g=$total_tds_coll_amt;
        $h=$other_coll_amt;
        $j=$total_non_coll_amt;
        $k=$total_deduct_amount;
       
            $output .='<tr>
                        <td>'.$i.'</td>
                        <td>'.$period_date.'</td>
                        <td>'.$c.'</td>
                        <td>'.$d.'</td>
                        <td>'.$e.'</td>
                        <td>'.$f.'</td>
                        <td>'.$g.'</td>
                        <td>'.$h.'</td>
                        <td>'.$j.'</td>
                        <td>'.$k.'</td>
                      </tr>';
            $i++;
        }
    }

    $end = $limit * $page; 
    $string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";

    $output1 .= '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
        <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
            <div class="pagination-container">
                <nav>
                    <ul class="pagination">';
                        if($total_data!=0){
                            $total_links = ceil($total_data/$limit);
                        }else{
                            $total_links = 1;
                        }
                        
                        $previous_link = '';
                        $next_link = '';
                        $page_link = '';

                        //echo $total_links;

                        if($total_links > 4)
                        {
                            if($page < 5)
                            {
                                for($count = 1; $count <= 5; $count++)
                                {
                                    $page_array[] = $count;
                                }
                                $page_array[] = '...';
                                $page_array[] = $total_links;
                            }
                            else
                            {
                                $end_limit = $total_links - 5;
                                if($page > $end_limit)
                                {
                                    $page_array[] = 1;
                                    $page_array[] = '...';
                                    for($count = $end_limit; $count <= $total_links; $count++)
                                    {
                                        $page_array[] = $count;
                                    }    
                                }else{
                                    $page_array[] = 1;
                                    $page_array[] = '...';
                                    for($count = $page - 1; $count <= $page + 1; $count++)
                                    {
                                        $page_array[] = $count;
                                    }
                                    $page_array[] = '...';
                                    $page_array[] = $total_links;
                                }
                            }
                        }
                        else
                        {  
                            for($count = 1; $count <= $total_links; $count++)
                            {
                                $page_array[] = $count;
                            }
                        }

                        for($count = 0; $count < count($page_array); $count++)
                        { 
                            if($page == $page_array[$count])
                            {
                                $page_link .= '
                                <li class="page-item active">
                                    <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
                                </li>';

                                $previous_id = $page_array[$count] - 1;
                                if($previous_id > 0)
                                {
                                    $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
                                }else{
                                    $previous_link = '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">Previous</a>
                                    </li>
                                    ';
                                }
                                $next_id = $page_array[$count] + 1;
                                if($next_id >= $total_links)
                                {
                                    $next_link = '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">Next</a>
                                    </li>';
                                }
                                else
                                {
                                    $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
                                }
                            }else{
                                if($page_array[$count] == '...')
                                {
                                    $page_link .= '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">...</a>
                                    </li>';
                                }
                                else
                                {
                                    $page_link .= '
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>';
                                }
                            }  
                        }

                        $output1 .= $previous_link . $page_link . $next_link;
                        $output1 .= '
                    </ul>
                </nav>
            </div>
        </div>';
 //$response["tbl"] = $query;
 
 $response["tbl"] = $output;
 $response["pgHtml"] = $output1;
 echo json_encode($response);
}
session_abort();