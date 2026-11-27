<?php
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');

if (session_id() == ""){
      session_start();
    }
$sessionid = $_SESSION['ERP_SESS_ID'];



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
$query = $_POST['query'];
// echo $query;exit;
$pageName = $_POST['action'];
$pgDtls = $_POST['pgDtls'];
$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;

$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

$statement = mysqli_query($con, $query);
// $statement->execute();
$total_data = mysqli_num_rows($statement);
      // echo 'ok'.$total_data;

$statement = mysqli_query($con, $filter_query);
// $statement->execute();

$total_filter_data = mysqli_num_rows($statement);
$output ="";
$output1 ="";

//From here changes start as per requirment

  if($total_data > 0)
  {
    $i = $start + 1;
    while($fetch = mysqli_fetch_object($statement))
    {
      $output .= '<tr>
        <td class="slnocol">'.$i.'</td>
        <td class="jrtitle"><b>'.$fetch->fullname.'</b></td>
        <td class="fw-bolder text-success">'.$fetch->employee_id.'</td>
        <td class="deptcol">'.$fetch->dept_name.'</td>
        <td class="locname">'.$fetch->lname.'</td>
        <td class="pos">'.$fetch->position.'</td>
        <td class="modul">'.$fetch->module.'</td>
        <td class="submodul">'.$fetch->sub_module.'</td>
        <td class="subsubmodul">'.($fetch->sub_sub_module ? $fetch->sub_sub_module : 'N/A').'</td>
        <td class="subsubmodul2">'.($fetch->sub_sub_module2 ? $fetch->sub_sub_module2 : 'N/A').'</td>
        <td class="statuscol"><span class="badgepending" style="--bg-clr: #04c0e1;--font-clr-white-rglr: #ffffff;--width100">'.$fetch->status_details.'</span></td>
        <td class="ipaddresscol">'.$fetch->ip_address.'</td>
        <td class="jrno">'.date('d-m-Y g:i A', strtotime($fetch->created_on)).'</td>
        <td><a target="_blank" href="' . SITE_URL . '/basic/' . $fetch->module_details . '" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a></td>
        </tr>';
     $i++ ;
    }
  }
  else{
    $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
  }

//changes end here

$end = $limit * $page;
$string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav>
                <ul class="pagination">';

                  $total_links = ceil($total_data/$limit);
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
                      }
                      else
                      {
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
                      </li>
                      ';

                      $previous_id = $page_array[$count] - 1;
                      if($previous_id > 0)
                      {
                        $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
                      }
                      else
                      {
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
                        </li>
                          ';
                      }
                      else
                      {
                        $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
                      }
                    }
                    else
                    {
                      if($page_array[$count] == '...')
                      {
                        $page_link .= '
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>
                        ';
                      }
                      else
                      {
                        $page_link .= '
                        <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>
                        ';
                      }
                    }
                  }

                  $output1 .= $previous_link . $page_link . $next_link;
                  $output1 .= '</ul>
            </nav>
    </div>
</div>';

$response["tbl"] = $output;

//If any page you don't want to show pagination
if($pageName == "others"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);
?>

