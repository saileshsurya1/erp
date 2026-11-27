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
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
//$statement->execute();

$total_filter_data = mysqli_num_rows($statement);

$output ="";
$output1 ="";






//From here changes start as per requirment

  if ($pageName == "installation_register_mis") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
          $get_oerator_name = mysqli_query($con, "SELECT pd.prjid,pd.subprjid,pd.stateid,pd.distid,pd.blockid,pd.gpid,pd.villageid,pd.habitatid,m.operatorname,m.operatorcontact FROM prj_optr_prjdetails as pd LEFT JOIN prj_optr_master as m ON pd.optrmstrid = m.operatorid WHERE pd.prjid='$fetch->project_id' AND pd.subprjid='$fetch->sub_project_id' AND pd.stateid='$fetch->state_id' AND pd.distid='$fetch->dist_id'AND pd.blockid='$fetch->block_id' AND pd.gpid='$fetch->gp_id' AND pd.villageid='$fetch->vill_id' AND pd.habitatid='$fetch->habi_id'");
          $fetch_get_oerator_name = mysqli_fetch_object($get_oerator_name);
          
          $get_villagers_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='1' AND m.state_id='$fetch->state_id' AND m.dist_id='$fetch->dist_id' AND m.block_id='$fetch->block_id' AND m.gp_id='$fetch->gp_id' AND m.vill_id='$fetch->vill_id' AND m.habitat='$fetch->habi_id'");
          $fetch_villagers_name = mysqli_fetch_object($get_villagers_name);
          
          $get_sarapancha_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='2' AND m.state_id='$fetch->state_id' AND m.dist_id='$fetch->dist_id' AND m.block_id='$fetch->block_id' AND m.gp_id='$fetch->gp_id' AND m.vill_id='$fetch->vill_id' AND m.habitat='$fetch->habi_id'");
          $fetch_sarapancha_name = mysqli_fetch_object($get_sarapancha_name);
          
          $get_wardmember_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='3' AND m.state_id='$fetch->state_id' AND m.dist_id='$fetch->dist_id' AND m.block_id='$fetch->block_id' AND m.gp_id='$fetch->gp_id' AND m.vill_id='$fetch->vill_id' AND m.habitat='$fetch->habi_id'");
          $fetch_wardmember_name = mysqli_fetch_object($get_wardmember_name);
           
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->pname . '</td>
                             <td>' . $fetch->spname . '</td>
                             <td>' . $fetch->distname . '</td>
                             <td>' . $fetch->blockname . '</td>
                             <td>' . $fetch->gpname . '</td>
                             <td>' . $fetch->villagename . '</td>
                             <td>' . $fetch->habitatname . '</td>
                             <td>' . $fetch_get_oerator_name->operatorname . '</td>
                            <td>' . $fetch_get_oerator_name->operatorcontact . '</td>
                            <td>' . $fetch_villagers_name->name . '</td>
                            <td>' . $fetch_villagers_name->contact . '</td>
                            <td>' . $fetch_sarapancha_name->name . '</td>
                            <td>' . $fetch_sarapancha_name->contact . '</td>
                            <td>' . $fetch_wardmember_name->name . '</td>
                            <td>' . $fetch_wardmember_name->contact . '</td>
                            
                      </tr>';
            
            }
      }
}

   
   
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
       while ($fetch = mysqli_fetch_object($statement)) {
           $get_total = mysqli_query($con, "SELECT COUNT(id) as total FROM `main_project_flow_ben_history` WHERE year(follow_up_date)='$current_year' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_total = mysqli_fetch_object($get_total);
           $get_jan = mysqli_query($con, "SELECT COUNT(id) as totaljan FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jan' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_jan = mysqli_fetch_object($get_jan);
           $get_feb = mysqli_query($con, "SELECT COUNT(id) as totalfeb FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$feb' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_feb = mysqli_fetch_object($get_feb);
           $get_mar = mysqli_query($con, "SELECT COUNT(id) as totalmar FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$mar' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_mar = mysqli_fetch_object($get_mar);
           $get_apr = mysqli_query($con, "SELECT COUNT(id) as totalapr FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$apr' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_apr = mysqli_fetch_object($get_apr);
           $get_may = mysqli_query($con, "SELECT COUNT(id) as totalmay FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$may' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_may = mysqli_fetch_object($get_may);
           $get_jun = mysqli_query($con, "SELECT COUNT(id) as totaljun FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jun' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_jun = mysqli_fetch_object($get_jun);
           $get_jul = mysqli_query($con, "SELECT COUNT(id) as totaljul FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jul' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_jul = mysqli_fetch_object($get_jul);
           $get_aug = mysqli_query($con, "SELECT COUNT(id) as totalaug FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$aug' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_aug = mysqli_fetch_object($get_aug);
           $get_sep = mysqli_query($con, "SELECT COUNT(id) as totalsep FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$sep' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_sep = mysqli_fetch_object($get_sep);
           $get_oct = mysqli_query($con, "SELECT COUNT(id) as totaloct FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$oct' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_oct = mysqli_fetch_object($get_oct);
           $get_nov = mysqli_query($con, "SELECT COUNT(id) as totalnov FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$nov' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_nov = mysqli_fetch_object($get_nov);
           $get_dec = mysqli_query($con, "SELECT COUNT(id) as totaldec FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$dec' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_dec = mysqli_fetch_object($get_dec);
           //$get_total_followup = mysqli_query("")
           
           $output .= '<tr>
                 <td>' . $i++ . '</td>
                 <td>' . $fetch->pname . '</td>
                 <td>' . $fetch->spname . '</td>
                 <td>' . $fetch->distname . '</td>
                 <td>' . $fetch->blockname . '</td>
                 <td>' . $fetch->gpname . '</td>
                 <td>' . $fetch->villagename . '</td>
                 <td>' . $fetch->habi_id . '</td>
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
?>