<?php require_once('../config.php'); ?>
<?php
$action = $_REQUEST['action'];
if($action=="view_rbr_ajax"){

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

$sql = $_POST['query'];

$query = $sql . ' LIMIT '.$start.', '.$limit.'';
$sql_sp = mysqli_query($con,$query);
$i=$start + 1;
$statement = mysqli_query($con,$sql);
$total_data = mysqli_num_rows($statement);

if(mysqli_num_rows($sql_sp)>0){
    
    while($fetch=mysqli_fetch_object($sql_sp)){


        $sql_cll_dec = mysqli_query($con,"SELECT SUM(amount) as collect_amount FROM coll_cllt_deduction WHERE EI_inv_no='$fetch->EI_inv_no' AND collt_deduction NOT IN (10,59)");
        if(mysqli_num_rows($sql_cll_dec)>0){
            $fetch_cll_dec = mysqli_fetch_object($sql_cll_dec);
            $d=$fetch_cll_dec->collect_amount;
        }else{
            $d=0;
        }

        $get_details=mysqli_query($con,"SELECT SUM(amount) as collected_amount  FROM coll_collection_deduction where inv_no='$fetch->EI_inv_no' AND cllt_deduc NOT IN (10,59)");
        if(mysqli_num_rows($get_details)>0){
            $fetch_clld_dec = mysqli_fetch_object($get_details);
            $e=$fetch_clld_dec->collected_amount;
        }else{
            $e=0;
        }

        $f=$d-$e;
        
        $a=$fetch->pname;
        $b=$fetch->spname;
        $c=$fetch->EI_inv_no;
        

        $output .=  '<tr>
                        <td>'.$i.'</td>
                        <td>'.$a.'</td>
                        <td>'.$b.'</td>
                        <td>'.$c.'</td>
                        <td>'.$d.'</td>
                        <td>'.$e.'</td>
                        <td>'.$f.'</td>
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