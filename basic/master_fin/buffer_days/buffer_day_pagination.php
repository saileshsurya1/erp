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
// echo $sessionid;exit;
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
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);

$total_data = mysqli_num_rows($statement);       

$statement = mysqli_query($con, $filter_query);

$total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";

//changes end here 
if ($total_data > 0) {
  $i = $start + 1;
  $statement = mysqli_query($con, $query);
  while ($fetch = mysqli_fetch_object($statement)) {

    // ---------------- COMMON DATA ------------------
    $id = $fetch->id;

    $uniqueid = $fetch->unique_id;

    $frequency = $fetch->mstr_type_value;

    $bufferdays = $fetch->buffer_days;

    $created_by = getAllemployeedetails($con, $fetch->created_by);

    $created_date = date('d-m-Y H:i:s', strtotime($fetch->created_on));

    // ---------------- ACTION BUTTONS ------------------
    $action_html = '';

    if ($pageName == 'list_data') {

      $action_html .= '<a href="buffer_day_view.php?id=' . $id . '"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View </button> </a>';

    } 

    // ---------------- ADD TO ARRAY ------------------
    $all_prj_arr[] = [
      "slno" => $i,
      "uniqueid" => $uniqueid,
      "created_by" => $created_by,
      "created_on" => $created_date,
      "action_html_all" => $action_html
    ];
    $i++;
  }

  // ---------------- PAGINATION & OUTPUT ------------------
  $ke = $sl = 0;
  $end = $limit * $page;

  foreach ($all_prj_arr as $key => $value) {
    $sl++;
    if ($ke >= $start && $ke < $end) {
      $output .= '<tr class="text-center">
                <td>' . $sl . '</td>
                <td>' . $value['uniqueid'] . '</td>
                <td>' . $value['created_by'] . '</td>
                <td>' . $value['created_on'] . '</td>
                <td>' . $value['action_html_all'] . '</td>
              </tr>';
    }
    $ke++;
  }

} else {
  $output .= '<tr><td colspan="15" style="color:red;"><center>No Record Found</center></td></tr>';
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
$sr_flink = '';
$sa_llink = '';
$previous_link = '';
$next_link = '';
$page_link = '';
$range = 2; // Number of pages to show before and after the current page

if ($total_links > ($range * 2)) {
  if ($page < $range + 1) {
    for ($count = 1; $count <= ($range * 2); $count++) {
      $page_array[] = $count;
    }
    $page_array[] = '...';
    $page_array[] = $total_links;
  } else {
    $end_limit = $total_links - $range;
    if ($page > $end_limit) {
      $page_array[] = 1;
      $page_array[] = '...';
      for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
        $page_array[] = $count;
      }
    } else {
      $page_array[] = 1;
      $page_array[] = '...';
      for ($count = $page - $range; $count <= $page + $range; $count++) {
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
      $sr_flink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1)">First</a></li>';
      $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
    } else {
      $sr_flink = '<li class="page-item disabled"> <a class="page-link" href="#">First</a></li>';
      $previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
    }
    $next_id = $page_array[$count] + 1;

    if ($next_id >= $total_links) {
      $next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
      $sa_llink = '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
    } else {
      $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
      $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
    }
  } else {
    if ($page_array[$count] == '...') {
      $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
    } else {
      $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
      $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
    }
  }
}

$output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
$output1 .= '</ul>
        </nav>
    </div>
</div>';


$response["tbl"] = $output;
// $response["testOuput"] = count($mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
  $response["pgHtml"] = '';
} else {
  $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>