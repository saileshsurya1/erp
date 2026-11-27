<?php
require_once('../auth.php');
require_once('../config.php');
?>
<?php

if (session_id() == ""){
      session_start(); 
    }
$sessionid = $_SESSION['ERP_SESS_ID'];


$year = $_POST['year'];
$limit1 = $_POST['limit'];
$limit = $limit1;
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
$query2 = $_POST['query2'];
$pageName = $_POST['pageName'];

$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;
$limit2 = $limit/2;
$filter_query = $query . ' LIMIT '.$start.', '.$limit2.'';
$filter_query2 = $query2 . ' LIMIT '.$start.', '.$limit2.'';

$statement = mysqli_query($con, $query);
$statement2 = mysqli_query($con, $query2);
//$statement->execute(); 
$total_data1 = mysqli_num_rows($statement);
$total_data2 = mysqli_num_rows($statement2);
$total_data = $total_data1 + $total_data2;
//print_r($total_data);exit;

$statement = mysqli_query($con, $filter_query);
$statement2 = mysqli_query($con, $filter_query2);
//$statement->execute();

$total_filter_data = mysqli_num_rows($statement);

$output ="";
$output1 ="";

   
//changes end here 
///////////////////////////////////
if ($pageName == "telecalling_report") {
    if($year == '') {
        $current_year = date("Y");
    } else {
        $current_year = $year;
    }
    $jan = date("$current_year-01");
    $feb = date("$current_year-02");
    $mar = date("$current_year-03");
    $apr = date("$current_year-04");
    $may = date("$current_year-05");
    $jun = date("$current_year-06");
    $jul = date("$current_year-07");
    $aug = date("$current_year-08");
    $sep = date("$current_year-09");
    $oct = date("$current_year-10");
    $nov = date("$current_year-11");
    $dec = date("$current_year-12");
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetchdetails = mysqli_fetch_object($statement)) {
        $get_details = mysqli_query($con, "SELECT * FROM main_ben_project_subject_wish WHERE project_id='$fetchdetails->project_id' AND sub_project_id='$fetchdetails->subprj_id' AND oder_add_u_id='$fetchdetails->raise_unit' AND state_id='$fetchdetails->sid' AND dist_id='$fetchdetails->did' AND block_id='$fetchdetails->bid' AND gp_id='$fetchdetails->gid' AND vill_id='$fetchdetails->vid'");
        while($fetch = mysqli_fetch_object($get_details)) {
           $get_total = mysqli_query($con, "SELECT COUNT(id) as total FROM `main_project_flow_ben_history` WHERE year(follow_up_date)='$current_year' AND ben_id='$fetch->ben_id'");
           $res_total = mysqli_fetch_object($get_total);
           $get_jan = mysqli_query($con, "SELECT COUNT(id) as totaljan FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jan' AND AND ben_id='$fetch->ben_id'");
           $res_jan = mysqli_fetch_object($get_jan);
           $get_feb = mysqli_query($con, "SELECT COUNT(id) as totalfeb FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$feb' AND ben_id='$fetch->ben_id'");
           $res_feb = mysqli_fetch_object($get_feb);
           $get_mar = mysqli_query($con, "SELECT COUNT(id) as totalmar FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$mar' AND ben_id='$fetch->ben_id'");
           $res_mar = mysqli_fetch_object($get_mar);
           $get_apr = mysqli_query($con, "SELECT COUNT(id) as totalapr FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$apr' AND ben_id='$fetch->ben_id'");
           $res_apr = mysqli_fetch_object($get_apr);
           $get_may = mysqli_query($con, "SELECT COUNT(id) as totalmay FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$may' AND ben_id='$fetch->ben_id'");
           $res_may = mysqli_fetch_object($get_may);
           $get_jun = mysqli_query($con, "SELECT COUNT(id) as totaljun FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jun' AND ben_id='$fetch->ben_id'");
           $res_jun = mysqli_fetch_object($get_jun);
           $get_jul = mysqli_query($con, "SELECT COUNT(id) as totaljul FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jul' AND ben_id='$fetch->ben_id'");
           $res_jul = mysqli_fetch_object($get_jul);
           $get_aug = mysqli_query($con, "SELECT COUNT(id) as totalaug FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$aug' AND ben_id='$fetch->ben_id'");
           $res_aug = mysqli_fetch_object($get_aug);
           $get_sep = mysqli_query($con, "SELECT COUNT(id) as totalsep FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$sep' AND ben_id='$fetch->ben_id'");
           $res_sep = mysqli_fetch_object($get_sep);
           $get_oct = mysqli_query($con, "SELECT COUNT(id) as totaloct FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$oct' AND ben_id='$fetch->ben_id'");
           $res_oct = mysqli_fetch_object($get_oct);
           $get_nov = mysqli_query($con, "SELECT COUNT(id) as totalnov FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$nov' AND ben_id='$fetch->ben_id'");
           $res_nov = mysqli_fetch_object($get_nov);
           $get_dec = mysqli_query($con, "SELECT COUNT(id) as totaldec FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$dec' AND ben_id='$fetch->ben_id'");
           $res_dec = mysqli_fetch_object($get_dec);
        }
           
           $output .= '<tr>
                 <td>' . $i++ . '</td>
                 <td>' . $fetchdetails->pname . '</td>
                 <td>' . $fetchdetails->spname . '</td>
                 <td>' . $fetchdetails->distname . '</td>
                 <td>' . $fetchdetails->blockname . '</td>
                 <td>' . $fetchdetails->gpname . '</td>
                 <td>' . $fetchdetails->villagename . '</td>
                 <td>' . $fetchdetails->habitatname . '</td>
                 <td>' . $res_total->total . '</td>
                <td>' . $res_jan->totaljan . '</td>
                <td>' . $res_feb->totalfeb . '</td>
                <td>' . $res_mar->totalmar . '</td>
                <td>' . $res_apr->totalapr . '</td>
                <td>' . $res_may->totalmay . '</td>
                <td>' . $res_jun->totaljun . '</td>
                <td>' . $res_jul->totaljul . '</td>
                <td>' . $res_aug->totalaug . '</td>
                <td>' . $res_sep->totalsep . '</td>
                <td>' . $res_oct->totaloct . '</td>
                <td>' . $res_nov->totalnov . '</td>
                <td>' . $res_dec->totaldec . '</td>
          </tr>';
       }
       while ($fetchdetails2 = mysqli_fetch_object($statement2)) {
           //echo "<pre>";print_r($fetchdetails2);exit;
           $get_details = mysqli_query($con, "SELECT * FROM main_ben_project_subject_wish WHERE project_id='$fetchdetails2->project' AND sub_project_id='$fetchdetails2->sub_project' AND oder_add_u_id='$fetchdetails2->unit_no' AND dist_id='$fetchdetails2->dist' AND block_id='$fetchdetails2->block' AND gp_id='$fetchdetails2->gp'");
        while($fetch = mysqli_fetch_object($get_details)) {
            //echo "<pre>";print_r($fetch);exit;
           $get_total = mysqli_query($con, "SELECT COUNT(id) as total FROM `main_project_flow_ben_history` WHERE year(follow_up_date)='$current_year' AND ben_id='$fetch->ben_id'");
           $res_total = mysqli_fetch_object($get_total);
           $get_jan = mysqli_query($con, "SELECT COUNT(id) as totaljan FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jan' AND AND ben_id='$fetch->ben_id'");
           $res_jan = mysqli_fetch_object($get_jan);
           $get_feb = mysqli_query($con, "SELECT COUNT(id) as totalfeb FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$feb' AND ben_id='$fetch->ben_id'");
           $res_feb = mysqli_fetch_object($get_feb);
           $get_mar = mysqli_query($con, "SELECT COUNT(id) as totalmar FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$mar' AND ben_id='$fetch->ben_id'");
           $res_mar = mysqli_fetch_object($get_mar);
           $get_apr = mysqli_query($con, "SELECT COUNT(id) as totalapr FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$apr' AND ben_id='$fetch->ben_id'");
           $res_apr = mysqli_fetch_object($get_apr);
           $get_may = mysqli_query($con, "SELECT COUNT(id) as totalmay FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$may' AND ben_id='$fetch->ben_id'");
           $res_may = mysqli_fetch_object($get_may);
           $get_jun = mysqli_query($con, "SELECT COUNT(id) as totaljun FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jun' AND ben_id='$fetch->ben_id'");
           $res_jun = mysqli_fetch_object($get_jun);
           $get_jul = mysqli_query($con, "SELECT COUNT(id) as totaljul FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jul' AND ben_id='$fetch->ben_id'");
           $res_jul = mysqli_fetch_object($get_jul);
           $get_aug = mysqli_query($con, "SELECT COUNT(id) as totalaug FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$aug' AND ben_id='$fetch->ben_id'");
           $res_aug = mysqli_fetch_object($get_aug);
           $get_sep = mysqli_query($con, "SELECT COUNT(id) as totalsep FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$sep' AND ben_id='$fetch->ben_id'");
           $res_sep = mysqli_fetch_object($get_sep);
           $get_oct = mysqli_query($con, "SELECT COUNT(id) as totaloct FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$oct' AND ben_id='$fetch->ben_id'");
           $res_oct = mysqli_fetch_object($get_oct);
           $get_nov = mysqli_query($con, "SELECT COUNT(id) as totalnov FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$nov' AND ben_id='$fetch->ben_id'");
           $res_nov = mysqli_fetch_object($get_nov);
           $get_dec = mysqli_query($con, "SELECT COUNT(id) as totaldec FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$dec' AND ben_id='$fetch->ben_id'");
           $res_dec = mysqli_fetch_object($get_dec);
           //$get_total_followup = mysqli_query("")
        }
           $output .= '<tr>
                 <td>' . $i++ . '</td>
                 <td>' . $fetchdetails2->pname . '</td>
                 <td>' . $fetchdetails2->spname . '</td>
                 <td>' . $fetchdetails2->distname . '</td>
                 <td>' . $fetchdetails2->blockname . '</td>
                 <td>' . $fetchdetails2->gpname . '</td>
                 <td></td>
                 <td>' . $fetchdetails2->habitat . '</td>
                 <td>' . $res_total->total . '</td>
                <td>' . $res_jan->totaljan . '</td>
                <td>' . $res_feb->totalfeb . '</td>
                <td>' . $res_mar->totalmar . '</td>
                <td>' . $res_apr->totalapr . '</td>
                <td>' . $res_may->totalmay . '</td>
                <td>' . $res_jun->totaljun . '</td>
                <td>' . $res_jul->totaljul . '</td>
                <td>' . $res_aug->totalaug . '</td>
                <td>' . $res_sep->totalsep . '</td>
                <td>' . $res_oct->totaloct . '</td>
                <td>' . $res_nov->totalnov . '</td>
                <td>' . $res_dec->totaldec . '</td>
          </tr>';
       }
    }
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
if($pageName == "PTI Apprv"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);
?>



<?php
function getCompanyName($con, $comid)
{
    $splyqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$comid'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->organisation;
}

if(isset($_POST['getproject'])) {
    $query = mysqli_query($con, "SELECT * FROM prj_subproject WHERE pid='".$_POST['project']."'");
    echo '<option value="">---Select Sub-Project---</option>';
    while($res=mysqli_fetch_object($query)) {
        echo '<option value="'.$res->id.'">'.$res->spname.'</option>';
    }
}

if(isset($_POST['getstate'])) {
    $query = mysqli_query($con, "SELECT * FROM prj_district WHERE sid='".$_POST['state']."'");
    echo '<option value="">---Select District---</option>';
    while($res=mysqli_fetch_object($query)) {
        echo '<option value="'.$res->id.'">'.$res->distname.'</option>';
    }
}
if(isset($_POST['getdist'])) {
    $query = mysqli_query($con, "SELECT * FROM prj_block WHERE sid='".$_POST['state']."' AND did='".$_POST['dist']."'");
    echo '<option value="">---Select Block---</option>';
    while($res=mysqli_fetch_object($query)) {
        echo '<option value="'.$res->id.'">'.$res->blockname.'</option>';
    }
}
if(isset($_POST['getpanchayat'])) {
    $query = mysqli_query($con, "SELECT * FROM prj_gpanchayat WHERE sid='".$_POST['state']."' AND did='".$_POST['dist']."' AND bid='".$_POST['block']."'");
    echo '<option value="">---Select Panchayat---</option>';
    while($res=mysqli_fetch_object($query)) {
        echo '<option value="'.$res->id.'">'.$res->gpname.'</option>';
    }
}
if(isset($_POST['getvillage'])) {
    $query = mysqli_query($con, "SELECT * FROM prj_village WHERE sid='".$_POST['state']."' AND did='".$_POST['dist']."' AND bid='".$_POST['block']."' AND gid='".$_POST['panchayat']."'");
    echo '<option value="">---Select Village---</option>';
    while($res=mysqli_fetch_object($query)) {
        echo '<option value="'.$res->id.'">'.$res->villagename.'</option>';
    }
}
?>