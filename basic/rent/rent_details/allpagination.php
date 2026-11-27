<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

function breakWords($text, $limit = 2)
{
  $words = explode(' ', $text);
  return implode('<br>', array_map(function ($chunk) {
    return implode(' ', $chunk);
  }, array_chunk($words, $limit)));
}

function breakLetters($text, $charLimit = 10)
{
  $text = trim($text);
  if (strlen($text) < $charLimit) {
    return $text;
  }
  return implode('<br>', str_split($text, $charLimit));
}

function formatDateSafe($value, $format)
{
  if (empty($value) || $value == '0000-00-00' || $value == '0000-00-00 00:00:00') {
    return 'NA';
  }
  return date($format, strtotime($value));
}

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
$pg_type = isset($_POST['pg_type']) ? $_POST['pg_type'] : '';

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";

//From here changes start as per requirment
if ($pageName == "all_rent") {
  $url = "rent/rent_details/mng_rent_apprvl.php?lo_type=pending";
  $menuid = getMenuById($con, $url);
  $datefomat = getdateformat($con); //D-M-Y

  // Status and Stage color (same style as bank upload list)
  $ColorOptions = [
    '0' => ['badge' => 'badgepending',   'style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'stage' => 'color:#cf8e09'],
    '2' => ['badge' => 'badgepending',   'style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'stage' => 'color:#cf8e09'],
    '1' => ['badge' => 'badgeapproved',  'style' => '--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100', 'stage' => 'color:#419f0f'],
    '3' => ['badge' => 'badgereview',    'style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100',   'stage' => 'color:#a74402'],
    '4' => ['badge' => 'badgereview',    'style' => '--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;--width100',   'stage' => 'color:#696cff'],
    '6' => ['badge' => 'badgecancelled', 'style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100', 'stage' => 'color:#ed063ed6'],
  ];
  $default = ['badge' => 'badgereview', 'style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100', 'stage' => 'color:#696cff'];

  if ($total_data > 0) {
    $i = $start + 1;

    while ($fetch = mysqli_fetch_object($statement)) {

      $rent_code    = $fetch->rent_code ?: 'NA';
      $rent_rate    = $fetch->rent_rate ?: 'NA';
      $companynm    = $fetch->companynm ?: 'NA';
      $organisation = $fetch->organisation ?: 'NA';
      $pname        = $fetch->pname ?: 'NA';
      $spname       = $fetch->spname ?: 'NA';
      $fullname     = $fetch->fullname ?: 'NA';

      $rent_strt_dt  = formatDateSafe($fetch->rent_start_dt, $datefomat);
      $rent_ends_dt  = formatDateSafe($fetch->rent_end_dt, $datefomat);
      $rent_dtls_dt  = formatDateSafe($fetch->created_on, $datefomat);

      ////////////////////////////////////////////////////////////////
      $refid     = $fetch->id;
      $empid     = $fetch->created_by;
      $stat      = $fetch->ent_status;
      $stage_no  = $fetch->stage_no;
      $prj_id    = $fetch->prj_id;
      $sp_id     = $fetch->sp_id;
      $request_amount = $fetch->rent_rate;
      $orgn_id   = $fetch->org_id;
      $deptid    = getdeptid($con, $empid);

      $table       = "rent_details_approval_history";
      $fieldname   = "parent_id";
      $refcolmn    = "approve_status";
      $getfield    = "remark";
      $getfield_id = "created_by";
      $statuscol   = "approve_status";
      $tblid       = "id";
      $stage_nm    = "stage_no";

      $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

      // For stage...
      if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $sp_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id);
      } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, 'created_by');
      }

      $colors      = isset($ColorOptions[$stat]) ? $ColorOptions[$stat] : $default;
      $badgeClass  = $colors['badge'];
      $st_style    = $colors['style'];
      $stg_cl      = $colors['stage'];

      $rent_code_format    = breakLetters($rent_code, 10);
      $companynm_format    = breakWords($companynm, 2);
      $org_formatted       = breakWords($organisation, 2);
      $pname_formatted     = breakWords($pname, 1);
      $spname_formatted    = breakWords($spname, 1);
      $fullname_formatted  = breakWords($fullname, 3);
      $data_formatted      = breakWords($data, 3);
      /////////////////////////////////////////////////////////////////////

      $output .= '<tr>
                    <td class="text-center">' . $i++ . '</td>
                    <td class="text-center textb">' . $rent_code_format . '</td>
                    <td class="text-center textb">' . $rent_rate . '</td>
                    <td class="text-center">' . $companynm_format . '</td>
                    <td class="text-center">' . $org_formatted . '</td>
                    <td class="text-center">' . $pname_formatted . '</td>
                    <td class="text-center">' . $spname_formatted . '</td>
                    <td class="text-center">' . $rent_strt_dt . '</td>
                    <td class="text-center">' . $rent_ends_dt . '</td>
                    <td class="text-center">' . $fullname_formatted . '</td>
                    <td class="text-center">' . $rent_dtls_dt . '</td>
                    <td class="text-center"><span class="' . $badgeClass . '" style="' . $st_style . '">' . $status . '</span></td>
                    <td class="text-center"><span style="' . $stg_cl . '"><b>' . $data_formatted . '</b></span></td>';

      /////////////////////////////////////////////////////////
      $viewUrl = 'vw_rent_dtls.php?id=' . $refid . '&pg_type=' . $pg_type;
      $editUrl = 'add_rent_dtls.php?id=' . $refid;

      $output .= '<td class="text-center">';
      $output .= '<a href="' . $viewUrl . '" class="btn btn-success btn-xs mb-1 mr-1">
                    <i class="fa-solid fa-eye"></i> View
                  </a>';

      if (($stat == '0' || $stat == '3') && $fetch->created_by == $sessionid) {
        $output .= '<a href="' . $editUrl . '" class="btn btn-warning btn-xs mb-1 mr-1">
                      <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>';
      }

      if ($pg_type == "my") {
        if ($fetch->status == 1 && $sessionid == '536') {
          $output .= '<a href="javascript:void(0)" class="btn btn-warning btn-xs mb-1" onclick="updateStatusActive(' . $refid . ',' . $fetch->status . ')"><b>Inactive</b></a>';
        } else {
          $output .= '<a href="javascript:void(0)" class="btn btn-success btn-xs mb-1" onclick="updateStatusActive(' . $refid . ',' . $fetch->status . ')"><b>Active</b></a>';
        }
      }

      $output .= '</td>
                  </tr>';
    }
  } else {
    $output .= '<tr><td colspan="14" class="text-center">No record found</td></tr>';
  }
}
//changes end here

$end = min($start + $limit, $total_data);
$string = "Showing " . ($total_data > 0 ? ($start + 1) : 0) . " to $end of $total_data entries";

$output1 = '
  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
  <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
      <div class="pagination-container">
          <nav>
              <ul class="pagination">';

$total_links = ceil($total_data / $limit);
$page_array = [];
$page_link = $previous_link = $next_link = '';

if ($total_links > 4) {
  if ($page < 5) {
    for ($count = 1; $count <= 5; $count++)
      $page_array[] = $count;
    $page_array[] = '...';
    $page_array[] = $total_links;
  } elseif ($page > $total_links - 4) {
    $page_array[] = 1;
    $page_array[] = '...';
    for ($count = $total_links - 4; $count <= $total_links; $count++)
      $page_array[] = $count;
  } else {
    $page_array[] = 1;
    $page_array[] = '...';
    for ($count = $page - 1; $count <= $page + 1; $count++)
      $page_array[] = $count;
    $page_array[] = '...';
    $page_array[] = $total_links;
  }
} else {
  for ($count = 1; $count <= $total_links; $count++)
    $page_array[] = $count;
}

foreach ($page_array as $p) {
  if ($page == $p) {
    $page_link .= '<li class="page-item active"><a class="page-link" href="#">' . $p . ' <span class="sr-only">(current)</span></a></li>';
    $prev_id = $p - 1;
    $next_id = $p + 1;
    $previous_link = ($prev_id > 0) ? '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $prev_id . ')">Previous</a></li>' : '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
    $next_link = ($next_id > $total_links) ? '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>' : '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $next_id . ')">Next</a></li>';
  } elseif ($p === '...') {
    $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
  } else {
    $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $p . ')">' . $p . '</a></li>';
  }
}

$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '
            </ul>
        </nav>
    </div>
</div>';

$response["tbl"] = $output;
$response["pgHtml"] = $output1;
echo json_encode($response);
exit;
?>