<?php
require_once('../auth.php');
require_once('../config.php');
?>
<?php

if (session_id() == "") {
  session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];


$limit1 = $_POST['limit'];
$limit = $limit1;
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
$query2 = $_POST['query2'];
$pageName = $_POST['pageName'];

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$limit2 = $limit / 2;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit2 . '';
$filter_query2 = $query2 . ' LIMIT ' . $start . ', ' . $limit2 . '';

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

$output = "";
$output1 = "";


//From here changes start as per requirment

if ($pageName == "installation_register_mis") {
  if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {
      $get_habitate = mysqli_query($con, "SELECT * FROM prj_habitat WHERE sid='$fetch->sid' AND did='$fetch->did' AND bid='$fetch->bid' AND gid='$fetch->gid' AND vid='$fetch->vid'");
      while($res_habitate = mysqli_fetch_object($get_habitate)) {
      $get_oerator_name = mysqli_query($con, "SELECT pd.prjid,pd.subprjid,pd.stateid,pd.distid,pd.blockid,pd.gpid,pd.villageid,pd.habitatid,m.operatorname,m.operatorcontact FROM prj_optr_prjdetails as pd LEFT JOIN prj_optr_master as m ON pd.optrmstrid = m.operatorid WHERE pd.prjid='$fetch->project_id' AND pd.subprjid='$fetch->subprj_id' AND pd.stateid='$fetch->sid' AND pd.distid='$fetch->did'AND pd.blockid='$fetch->bid' AND pd.gpid='$fetch->gid' AND pd.villageid='$fetch->vid' AND pd.unitid='$fetch->raise_unit' AND pd.habitatid='$res_habitate->id'");
      $fetch_get_oerator_name = mysqli_fetch_object($get_oerator_name);

      $get_villagers_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='1' AND m.state_id='$fetch->sid' AND m.dist_id='$fetch->did' AND m.block_id='$fetch->bid' AND m.gp_id='$fetch->gid' AND m.vill_id='$fetch->vid' AND m.habitat='$res_habitate->id'");
      $fetch_villagers_name = mysqli_fetch_object($get_villagers_name);

      $get_sarapancha_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='2' AND m.state_id='$fetch->sid' AND m.dist_id='$fetch->did' AND m.block_id='$fetch->bid' AND m.gp_id='$fetch->gid' AND m.vill_id='$fetch->vid' AND m.habitat='$res_habitate->id'");
      $fetch_sarapancha_name = mysqli_fetch_object($get_sarapancha_name);

      $get_wardmember_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='4' AND m.state_id='$fetch->sid' AND m.dist_id='$fetch->did' AND m.block_id='$fetch->bid' AND m.gp_id='$fetch->gid' AND m.vill_id='$fetch->vid' AND m.habitat='$res_habitate->id'");
      $fetch_wardmember_name = mysqli_fetch_object($get_wardmember_name);
      }

      $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->pname . '</td>
                             <td>' . $fetch->spname . '</td>
                             <td>' . $fetch->sname . '</td>
                             <td>' . $fetch->distname . '</td>
                             <td>' . $fetch->blockname . '</td>
                             <td>' . $fetch->gpname . '</td>
                             <td>' . $fetch->villagename . '</td>
                             <td>' . $fetch->habitatname . '</td>
                             <td>' . $fetch_get_oerator_name->operatorname.'</td>
                             <td>' . $fetch_get_oerator_name->operatorcontact.'</td>
                             <td>' . $fetch_villagers_name->name.'</td>
                             <td>' . $fetch_villagers_name->contact.'</td>
                             <td>' . $fetch_sarapancha_name->name.'</td>
                             <td>' . $fetch_sarapancha_name->contact.'</td>
                             <td>' . $fetch_wardmember_name->name.'</td>
                             <td>' . $fetch_wardmember_name->contact.'</td>
                            
                      </tr>';
    }
    while ($fetch2 = mysqli_fetch_object($statement2)) {
        $get_oerator_name = mysqli_query($con, "SELECT pd.prjid,pd.subprjid,pd.stateid,pd.distid,pd.blockid,pd.gpid,pd.villageid,pd.habitatid,m.operatorname,m.operatorcontact FROM prj_optr_prjdetails as pd LEFT JOIN prj_optr_master as m ON pd.optrid = m.operatorid WHERE pd.prjid='$fetch2->project' AND pd.subprjid='$fetch2->sub_project' AND pd.distid='$fetch2->dist'AND pd.blockid='$fetch2->block' AND pd.gpid='$fetch2->gp' AND pd.unitid='$fetch2->raise_unit'");
        $fetch_get_oerator_name = mysqli_fetch_object($get_oerator_name);

        $get_villagers_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='1' AND m.dist_id='$fetch2->dist' AND m.block_id='$fetch2->block' AND m.gp_id='$fetch2->gp'");
        $fetch_villagers_name = mysqli_fetch_object($get_villagers_name);

        $get_sarapancha_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='2' AND m.dist_id='$fetch2->dist' AND m.block_id='$fetch2->block' AND m.gp_id='$fetch2->gp'");
        $fetch_sarapancha_name = mysqli_fetch_object($get_sarapancha_name);

        $get_wardmember_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='4' AND AND m.dist_id='$fetch2->dist' AND m.block_id='$fetch2->block' AND m.gp_id='$fetch2->gp'");
        $fetch_wardmember_name = mysqli_fetch_object($get_wardmember_name);
      

      $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch2->pname . '</td>
                             <td>' . $fetch2->spname . '</td>
                             <td></td>
                             <td>' . $fetch2->distname . '</td>
                             <td>' . $fetch2->blockname . '</td>
                             <td>' . $fetch2->gpname . '</td>
                             <td></td>
                             <td>' . $fetch2->habitat . '</td>
                             <td>' . $fetch_get_oerator_name->operatorname.'</td>
                             <td>' . $fetch_get_oerator_name->operatorcontact.'</td>
                             <td>' . $fetch_villagers_name->name.'</td>
                             <td>' . $fetch_villagers_name->contact.'</td>
                             <td>' . $fetch_sarapancha_name->name.'</td>
                             <td>' . $fetch_sarapancha_name->contact.'</td>
                             <td>' . $fetch_wardmember_name->name.'</td>
                             <td>' . $fetch_wardmember_name->contact.'</td>
                            
                      </tr>';
    }
  }
}



//changes end here
$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($total_data / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';

//echo $total_links;

if ($total_links > 4) {
  if ($page < 5) {
    for ($count = 1; $count <= 5; $count++) {
      $page_array[] = $count;
    }
    $page_array[] = '...';
    $page_array[] = $total_links;
  } else {
    $end_limit = $total_links - 5;
    if ($page > $end_limit) {
      $page_array[] = 1;
      $page_array[] = '...';
      for ($count = $end_limit; $count <= $total_links; $count++) {
        $page_array[] = $count;
      }
    } else {
      $page_array[] = 1;
      $page_array[] = '...';
      for ($count = $page - 1; $count <= $page + 1; $count++) {
        $page_array[] = $count;
      }
      $page_array[] = '...';
      $page_array[] = $total_links;
    }
  }
} else {
  for ($count = 1; $count <= $total_links; $count++) {
    $page_array[] = $count;
  }
}

for ($count = 0; $count < count($page_array); $count++) {
  if ($page == $page_array[$count]) {
    $page_link .= '
    <li class="page-item active">
      <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
    </li>
    ';

    $previous_id = $page_array[$count] - 1;
    if ($previous_id > 0) {
      $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
    } else {
      $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Previous</a>
      </li>
      ';
    }
    $next_id = $page_array[$count] + 1;
    if ($next_id >= $total_links) {
      $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next</a>
      </li>
        ';
    } else {
      $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
    }
  } else {
    if ($page_array[$count] == '...') {
      $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
    } else {
      $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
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
if ($pageName == "PTI Apprv") {
  $response["pgHtml"] = '';
} else {
  $response["pgHtml"] = $output1;
}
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