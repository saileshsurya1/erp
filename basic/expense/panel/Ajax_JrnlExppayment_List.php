<?php
require_once('../../auth.php');
require_once('../../config.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_id() == "") {
      session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];

// Validate and sanitize POST data
$pageNam = isset($_POST['pageNam']) ? $_POST['pageNam'] : '';
$query = isset($_POST['query']) ? $_POST['query'] : '';
$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;

$start = ($page > 1) ? (($page - 1) * $limit) : 0;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit;



$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);


$statement = mysqli_query($con, $filter_query);
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;

$output = '';
$output1 = '';

function formatIndianCurrencySP($amount, $style)
{
      $amount = number_format($amount, 2, '.', '');

      // Split into the whole number and decimal parts
      $parts = explode('.', $amount);
      $wholeNumber = $parts[0];
      $decimalPart = isset($parts[1]) ? '.' . $parts[1] : '';

      // Format the digits according to Indian grouping system
      $lastThreeDigits = substr($wholeNumber, -3);
      $remainingDigits = substr($wholeNumber, 0, -3);

      if ($remainingDigits != '') {
            $remainingDigits = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remainingDigits);
            $formattedAmount = $remainingDigits . ',' . $lastThreeDigits;
      } else {
            $formattedAmount = $lastThreeDigits;
      }
      if ($style == '1') {
            return '₹ ' . $formattedAmount . $decimalPart;
      } else {
            return $formattedAmount . $decimalPart;
      }
}
if ($pageNam == 'all') {
      if ($total_data > 0) {
            $i = $start + 1; // Row numbering start

            // Loop through each row and create output
            while ($fetchp = mysqli_fetch_object($statement)) {
                  $emp_id = $fetchp->id;
                  $fullname = $fetchp->fullname;
                  $dept_name = $fetchp->dept_name;
                  $designation = $fetchp->designation;
                  $position = $fetchp->position;

                  // Corrected SQL Query
                  $sql = mysqli_query($con, "SELECT x.id, x.ref_no, x.employee_name, SUM(x.total_amount) AS total_amount_sum, MAX(x.dt) AS latest_dt, x.finl_aprvl FROM exp_journal_entry x WHERE x.employee_name = '$emp_id' AND x.finl_aprvl='1' GROUP BY x.employee_name");

                  $totApvReqAmount = 0;
                  $LastApvReqDt = '0000-00-00';
                  $ispresnet = 0;

                  if (mysqli_num_rows($sql) > 0) { // Check if rows exist in query result
                        $result = mysqli_fetch_object($sql); // Fetch the first row
                        $ispresnet = 1;
                        $totApvReqAmount = $result->total_amount_sum;
                        $LastApvReqDt = $result->latest_dt;
                        $LastApvReqDt = date('d-m-Y', strtotime($LastApvReqDt));
                        $LastApvReqDt = '<span class="badge p-2 d-inline-block text-truncate" style="background-color:#4682b4 !important;width: 150px;"><i class="fa-regular fa-calendar-check fa-xl"></i> ' . $LastApvReqDt . '</span>';
                        $button = '<button type="button" class="btn btn-primary btn-sm" style="background-color: #337ab7 !important; font-weight: 600;" data-toggle="modal" data-target="#exampleModal" data-toggle="tooltip" data-placement="top" onclick="Assignvalue(' . $emp_id . ',' . $ispresnet . ')"><i class="fa-solid fa-download"></i> Download</button>';
                  } else {
                        $ispresnet = 0;
                        $LastApvReqDt = '<span class="badge p-2 d-inline-block text-truncate" style="background-color:#777 !important;width: 150px;"><i class="fa-regular fa-calendar-xmark fa-xl"></i> No Request Found</span>';
                        $button = '<button type="button" class="btn btn-primary btn-sm" style="background-color: #777 !important; font-weight: 600;" data-toggle="modal" data-target="#exampleModal" data-toggle="tooltip" data-placement="top" onclick="Assignvalue(' . $emp_id . ',' . $ispresnet . ')"><i class="fa-solid fa-download"></i> Download</button>';
                  }

                  // Start creating table rows
                  $output .= '<tr class="align-middle">';
                  $output .= '<td class="text-center align-middle">' . $i . '</td>';
                  $output .= '<td class="text-left align-middle">' . $fullname . '</td>';
                  $output .= '<td class="text-left align-middle"> ' . $dept_name . '-' . $designation . ' (' . $position . ')' . '</td>';
                  $output .= '<td class="text-center fw-bold align-middle">' . $LastApvReqDt  . '</td>';
                  $output .= '<td class="text-right fw-bold align-middle" style="color:darkblue;">' . formatIndianCurrencySP($totApvReqAmount, '1') . '</td>';

                  $output .= '<td class="text-center align-middle">';
                  $output .= $button;
                  $output .= '</td>';
                  $output .= '</tr>';

                  $i++; // Increment row number
            }
      } else {
            // If no data is found
            $output .= '<tr align="center" class="align-middle"><td colspan="6"><b style="color:red;">No data was found. Please try your request again!</b></td></tr>';
      }
} else if ($pageNam == 'HeadWise') {
      if ($total_data > 0) {
            $i = $start + 1; // Row numbering start

            // Loop through each row and create output
            while ($fetchp = mysqli_fetch_object($statement)) {
                  $subTypeId = $fetchp->id;
                  $subtypenm = $fetchp->subtypenm;


                  // Corrected SQL Query
                  $sql = mysqli_query($con, "SELECT  y.expense_reasons, SUM(y.amount) AS total_amount_sum, MAX(x.dt) AS latest_dt, x.finl_aprvl FROM exp_journal_entry x INNER JOIN  exp_journal_expenditure y ON (x.id = y.journal_id) WHERE  x.finl_aprvl='1' AND y.expense_reasons = '$subTypeId'  GROUP BY y.expense_reasons ;");

                  $totApvReqAmount = 0;
                  $LastApvReqDt = '0000-00-00';
                  $ispresnet = 0;

                  if (mysqli_num_rows($sql) > 0) { // Check if rows exist in query result
                        $result = mysqli_fetch_object($sql); // Fetch the first row
                        $ispresnet = 1;
                        $totApvReqAmount = $result->total_amount_sum;
                        $LastApvReqDt = $result->latest_dt;
                        $LastApvReqDt = date('d-m-Y', strtotime($LastApvReqDt));
                        $LastApvReqDt = '<span class="badge p-2 d-inline-block text-truncate" style="background-color:#4682b4 !important;width: 150px;"><i class="fa-regular fa-calendar-check fa-xl"></i> ' . $LastApvReqDt . '</span>';
                        $button = '<button type="button" class="btn btn-primary btn-sm" style="background-color: #337ab7 !important; font-weight: 600;" data-toggle="modal" data-target="#exampleModal" data-toggle="tooltip" data-placement="top" onclick="Assignvalue(' . $subTypeId . ',' . $ispresnet . ')"><i class="fa-solid fa-download"></i> Download</button>';
                  } else {
                        $ispresnet = 0;
                        $LastApvReqDt = '<span class="badge p-2 d-inline-block text-truncate" style="background-color:#777 !important;width: 150px;"><i class="fa-regular fa-calendar-xmark fa-xl"></i> No Request Found</span>';
                        $button = '<button type="button" class="btn btn-primary btn-sm" style="background-color: #777 !important; font-weight: 600;" data-toggle="modal" data-target="#exampleModal" data-toggle="tooltip" data-placement="top" onclick="Assignvalue(' . $subTypeId . ',' . $ispresnet . ')"><i class="fa-solid fa-download"></i> Download</button>';
                  }

                  // Start creating table rows
                  $output .= '<tr class="align-middle">';
                  $output .= '<td class="text-center align-middle">' . $i . '</td>';
                  $output .= '<td class="text-left align-middle">' . $subtypenm . '</td>';
                  $output .= '<td class="text-center fw-bold align-middle">' . $LastApvReqDt  . '</td>';
                  $output .= '<td class="text-right fw-bold align-middle" style="color:darkblue;">' . formatIndianCurrencySP($totApvReqAmount, '1') . '</td>';

                  $output .= '<td class="text-center align-middle">';
                  $output .= $button;
                  $output .= '</td>';
                  $output .= '</tr>';

                  $i++; // Increment row number
            }
      } else {
            // If no data is found
            $output .= '<tr align="center" class="align-middle"><td colspan="6"><b style="color:red;">No data was found. Please try your request again!</b></td></tr>';
      }
}








$end = $start + $limit;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

$output1 .= '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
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
            $page_link .= '<li class="page-item active"><a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a></li>';
            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                  $sr_flink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1)">First</a></li>';
                  $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                  $sr_flink = '<li class="page-item disabled"><a class="page-link" href="#">First</a></li>';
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
$output1 .= '</ul></nav></div></div>';

$response = ["tbl" => $output, "pgHtml" => $output1];


echo json_encode($response);
