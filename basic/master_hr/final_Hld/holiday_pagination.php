<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
?>
<?php
if (session_id() == "") {
      session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$limit = $_POST['limit'];
$page = 1;
if ($_POST['page']) {
      if ($_POST['page'] > 1) {
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
      } else {
            $start = 0;
      }
} else if (isset($_SESSION['pgNum'])) {
      if ($_POST['start'] == 0) {
            $start = 0;
      } else {
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
      }
} else {
      $start = 0;
}
$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$pg_type = $_POST['pg_type'];
$pcount = $_POST['pcount'];

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['pg_type'] = $pg_type;

$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";

if ($pageName == "holiday") {
     if ($total_data > 0) {
            $i = $start + 1;
             $sl = 0;
             while ($fetch = mysqli_fetch_object($statement)) {

                $resul_common = mysqli_query($con, "SELECT `id`,`unique_id` FROM `hr_common_holidays` WHERE `unique_id` = '$fetch->unique_id' AND status=1");
                $total_common_hld = mysqli_num_rows($resul_common);

                $resul_additional = mysqli_query($con, "SELECT `holiday_id` FROM `hr_addional_holidays` WHERE `unique_id` = '$fetch->unique_id' AND status=1 ");
                $total_additional_hld = mysqli_num_rows($resul_additional);

                 
                  //for status...  
                     $status = 'Approved'; 
                     $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                                          
                    
                  
                  //for data fetching...
                        $loc_name = $fetch->lname;
                        $year = $fetch->year;

             
                    $all_prj_arr[] = array(
                        "slno"=>$i,
                        "loc_name"=>$loc_name,
                        "year"=>$year,
                        "tot_com"=>$total_common_hld,
                        "tot_add"=>$total_additional_hld,
                        "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                        "action_html_all" =>'<a href="holiday_view.php?view_id='.$fetch->x_id.'&unique='.$fetch->unique_id.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
                    );
                    $i++;
            }
          }

        $ke = $sl = 0;
        $end = $limit * $page;
        if($total_data > 0){
          foreach ($all_prj_arr as $key => $value) {
            $sl++;  
            if($ke>=$start && $ke<$end){
              $output .='<tr class="text-center">
                            <td>'.$sl.'</td>
                            <td>'.$value['loc_name'].'</td>
                            <td>'.$value['year'].'</td>
                            <td>'.$value['tot_com'].'</td>
                            <td>'.$value['tot_add'].'</td>
                            <td>'.$value['status_all'].'</td>
                            <td class="side">'.$value['action_html_all'].'</td>
                        </tr>';
            }
            $ke++;
          }
          if($sl==0){
            $output .='<tr><td colspan="9" style="color:red;"><center>Record Not Found</center></td></tr>';
          } 
        }else{
          $output .='<tr><td colspan="9" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
               
  }                              
    

$string = "Showing ". $start ." to ". $end ." of ". $sl ." entries";
      
$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($sl/$limit);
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
if($pageName == "PTI Apprv"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);
?>