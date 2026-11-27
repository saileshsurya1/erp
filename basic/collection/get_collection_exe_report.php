<?php require_once('../config.php'); ?>
<?php
$action = $_REQUEST['action'];
if($action=="view_col_rpt_ajax"){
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
    $wherecon1 ="";

    $prj_id=$_POST['pro_id'];
    $subprj_id=$_POST['sub_id'];
    $exe_id=$_POST['exe_id'];
    
    if($prj_id=="" || $prj_id=="null"){
        $wherecon .="";
        if($subprj_id=="" || $subprj_id=="null"){
        $wherecon .="";
        }else{
            $wherecon .="AND y.sp_id='$subprj_id'";
        } 
    }else{
        $wherecon .="AND y._project_id='$prj_id'";
        if($subprj_id=="" || $subprj_id=="null"){
        $wherecon .="";
        }else{
            $wherecon .="AND y.sp_id='$subprj_id'";
        }   
        
    }

    if($exe_id!=""){
        $wherecon1 ="AND z.collection_exe='$exe_id'";
    }
$sql = $_POST['query'];

$query = $sql . ' LIMIT '.$start.', '.$limit.'';
$sql_sp = mysqli_query($con,$query);
$i=$start + 1;
$statement = mysqli_query($con,$sql);
$total_data = mysqli_num_rows($statement);

$sts = $_POST['sts'];

if(mysqli_num_rows($sql_sp)>0){
    
    while($fetch=mysqli_fetch_object($sql_sp)){

        $a=$fetch->emp_name;
        $b=$fetch->pname;
        $c=$fetch->spname;
        $d=$fetch->dated;
        $e=$fetch->ins_date;
        $f=$fetch->EI_invoice_no;
        $g=$fetch->coll_date;
        $h=$fetch->invoice_amount;
        $j=$fetch->basi_value;
        $k=$fetch->gst_value;
        $l=$fetch->coll_amount;
        $m=$fetch->deduction;

        $u=$fetch->cash_rcv;

        $sql_non_cll_dec = mysqli_query($con,"SELECT SUM(amount) AS total_non_cllt FROM coll_non_cllt_deduction WHERE EI_inv_no='$f'");
        if(mysqli_num_rows($sql_non_cll_dec)>0){
            $fetch_non_cll_dec = mysqli_fetch_object($sql_non_cll_dec);
            $n=$fetch_non_cll_dec->total_non_cllt;
        }else{
            $n=0;
        }

        $sql_cll_dec = mysqli_query($con,"SELECT SUM(amount) AS total_cllt FROM coll_cllt_deduction WHERE EI_inv_no='$f'");
        if(mysqli_num_rows($sql_cll_dec)>0){
            $fetch_cll_dec = mysqli_fetch_object($sql_cll_dec);
            $o=$fetch_cll_dec->total_cllt;
        }else{
            $o=0;
        }
        
        if($fetch->PI_inv_no!=""){
            $p=$fetch->PI_inv_no;
        }else{
            $p="";
        }

        if($sts==1){
            if($fetch->uniq_id!=""){
                $unique_id=$fetch->uniq_id;
                if($p!=""){
                    $s=$fetch->EI_deduct_amt;
                    $t=$fetch->EI_rcvd_amt;
                    $q=$s+$t;
                    $r=$q;
                }else{
                    $q="";
                    $r="";
                    $s="";
                    $t="";
                }
            }else{
                $q="";
                $r="";
                $s="";
                $t="";
            }
        }else{
            if($fetch->unique_id!=""){
                $unique_id=$fetch->unique_id;
                $ei_amt_details=mysqli_query($con,"SELECT SUM(amount) AS pi_inv_amount FROM coll_cmc_amt_details_ei WHERE unique_id='$unique_id'");
                $ei_amt_fetch=mysqli_fetch_object($ei_amt_details);
                
                $ei_bill=mysqli_query($con,"SELECT SUM(deduct_amt) AS pi_deduct_amt,SUM(rcvd_amt) AS pi_rcvd_amt FROM coll_cmc_billprint_ei WHERE unique_id='$unique_id'");
                $ei_bill_fetch=mysqli_fetch_object($ei_bill);
                if($p!=""){
                    $s=$ei_bill_fetch->pi_deduct_amt;
                    $t=$ei_bill_fetch->pi_rcvd_amt;
                    $q=$s+$t;
                    $r=$q;
                }else{
                    $q="";
                    $r="";
                    $s="";
                    $t="";
                }
            }else{
                $q="";
                $r="";
                $s="";
                $t="";
            }
        }

        $output .=  '<tr>
                        <td>'.$i.'</td>
                        <td>'.$a.'</td>
                        <td>'.$b.'</td>
                        <td>'.$c.'</td>
                        <td>'.$d.'</td>
                        <td>'.$e.'</td>

                        <td>'.$p.'</td>
                        <td>'.$q.'</td>
                        <td>'.$r.'</td>
                        <td>'.$t.'</td>
                        <td>'.$s.'</td>
                        
                        <td>'.$f.'</td>
                        <td>'.$g.'</td>
                        <td>'.$h.'</td>
                        <td>'.$j.'</td>
                        <td>'.$k.'</td>
                        <td>'.$l.'</td>
                        <td>'.$u.'</td>
                        <td>'.$m.'</td>
                        <td>'.$n.'</td>
                        <td>'.$o.'</td>
                    </tr>';
        
        $i++;
        }
    }

//$total_data = $i-1;
if($total_data>10){
$end = $limit * $page;
}else{
$end =  $total_data;   
} 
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
?>