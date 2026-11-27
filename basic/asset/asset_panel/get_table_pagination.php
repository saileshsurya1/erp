<?php
require_once('../../config.php');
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
$pageName = $_POST['pageName'];

$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;

$filter_query = $query . ' LIMIT '.$start.', '.$limit.''; 
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);

$output ="";
$output1 ="";

//start
if ($pageName == "stock_report") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
        $create = date('d-m-Y', strtotime($fetch->date_purchase));
        $serial = $fetch->auto_serial;
        $res1 = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no AND y.status = '1' GROUP BY y.asset_no ORDER BY y.id DESC LIMIT 1");
        $fetch_ass = mysqli_fetch_object($res1);

        if($fetch_ass){
            $Project_site = $fetch_ass->project_site;
            $fullname = $fetch_ass->fullname;
            $assign_dt = date('d-m-Y', strtotime($fetch_ass->assaign_dt));
            $assign = "Assigned";
          }else{
            $Project_site = $fetch->godowo;
            $fullname = '';
            $assign_dt = '';
            $assign = "Not Assigned";
          }


       if( $fetch->aset_category != '') {
          $category= $fetch->aset_category;
          }
        if( $fetch->aset_subcatagory != '') {
        $subcategory =  $fetch->aset_subcatagory;
          }

        $output .= '<tr>
                     <td>' . $i++ . '</td>
                     <td>' . $fetch->auto_serial . '</td>
                     <td>' . $fetch->serial_no . '</td>
                     <td><p>' . $fetch->xdescription . '</p></td>
                     <td><p>' . $fetch->subtypenm .'</p></td>
                     <td>' . $category . '</td>
                     <td>' . $subcategory . '</td>
                     <td>' . $create . '</td>
                     <td><p>' . $fetch->supplier . '</p></td>
                     <td>' . $fetch->inv_no . '</td>
                     <td>' . $fetch->qty . '</td>
                     <td><p>' . $fetch->name . '</p></td>
                     <td><p>' . $fetch->organisation . '</p></td>
                     <td><p>' . $Project_site . '</p></td>
                     <td><p>' . $fullname . '</p></td>
                     <td>' . $assign_dt . '</td>
                     <td><p>' . $assign . '</p></td>
                     <td class="text-center viewp">';

        $output .= '<a href="stock_report_view.php?id=' . $fetch->xid . '">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                         </td>
                      </tr>';
            }
      }
}

//end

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
if($pageName == "PTI Apprv"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);
?>


