<?php
require_once('../../config.php');
global $con;
?>
<?php
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
   $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
   while ($fetchs = mysqli_fetch_object($sqlqry)) {
      $returnfld = $fetchs->$scrchfld;
   }
   return $returnfld;
}
function getdateformat($con)
{ // get currency form dynamic table

   $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");

   $getdate = mysqli_fetch_assoc($getdateformatdetails);

   return $getdate['value'];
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
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

$page_array = [];
// echo $query;
// exit;
$statement = mysqli_query($con, $query);
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
//$statement->execute();
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
if ($pageName == "Arrearpendinglist") {
   if ($total_data > 0) {
      $i = $start + 1;
      while ($fetchm = mysqli_fetch_object($statement)) {
         $organ_name = !empty($fetchm->org_nm) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetchm->org_nm) : 'Not Available';
         $location = !empty($fetchm->loc_id) ? getDtls($con, 'lname', 'hr_location', 'id', $fetchm->loc_id) : 'Not Available';
         $department = !empty($fetchm->dept_id) ? getDtls($con, 'dept_name', 'hr_department', 'id', $fetchm->dept_id) : 'Not Available';
         $datefomat = getdateformat($con); //D-M-Y
         $req_dts = date($datefomat, strtotime($fetchm->created_on));
         $from_month = date('M Y', strtotime($fetchm->frm_mnth));
         $to_month = date('M Y', strtotime($fetchm->to_month));
         $allquery1 = mysqli_query($con, "SELECT COUNT(*) as numemp FROM `hr_employee_salary_arrear_report` WHERE `unique_id`='$fetchm->id'");
         $result = mysqli_fetch_object($allquery1);
         $emp_no = $result->numemp;

         
         $output .= '<tr>';
         $output .= '<td class="text-center">' . $i . '</td>';
         $output .= '<td>' . $req_dts . '</td>';
         $output .= '<td class="text-center wrap-text">' . $from_month . '</td>';
         $output .= '<td class="text-center">' . $to_month . '</td>';
         $output .= '<td class="text-center">' . $organ_name . '</td>';
         $output .= '<td class="text-center">' . $location . '</td>';
         $output .= '<td class="text-center">' . $department . '</td>';
         $output .= '<td class="text-center">' . $emp_no . '</td>';
         $output .= '<td class="text-center">' . $fetchm->total_ctc_arrear_pay . '</td>';
         $output .= '<td class="text-center"><a href="' . htmlspecialchars(SITE_URL) . '/basic/finance/bank_payment/arrear_view.php?id=' .
            htmlspecialchars($fetchm->id) . '" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                        <i class="fa-solid fa-eye"></i> View </a></td>';
         $output .= '</tr>';
         $i++;
      }
   } else {
      $noRes = "No Records Found";
      $output .= '<tr>';
      $output .= '<td class="text-center" colspan="9">' . $noRes . '</td>';
      $output .= '</tr>';
   }
}
//Pagination 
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
if ($pageName == "") {
   $response["pgHtml"] = '';
} else {
   $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>