<?php 

session_start();
require_once('../../auth.php'); 
require_once('../../config.php');
// session_abort();


$limit = $_POST['limit'];
$page = 1;
if($_POST['page']){
    if($_POST['page'] > 1)
    {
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

$total_data=$_POST['total_data'];

$output1="";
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
                                <li class="page-item disable
                                d">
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

    
    $response["pgHtml"] = $output1;
    echo json_encode($response);
?>