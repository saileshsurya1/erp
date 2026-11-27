<?php
    require_once('../auth.php');
    require_once('../config.php');
    include_once('../approvalmatrixfunction.php');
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
} else if (isset($_SESSION['pgNumMI'])) {
      if ($_POST['start'] == 0) {
            $start = 0;
      } else {
            $start = (($_SESSION['pgNumMI'] - 1) * $limit);
            $page = $_SESSION['pgNumMI'];
      }
} else {
      $start = 0;
}
$response = array();

$query = $_POST['query'];

$pageName = $_POST['pageName'];


$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum0MI'] = $page;


$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
// echo "<script>console.log($statement)</script>";
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
//$statement->execute();
$total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";
$modals = '';

if ($pageName == "mng_matrl_inv") {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $trsn_dt = $fetch->transac_date;
            $trsn_dts = date("d-m-Y", strtotime($trsn_dt));
            $crt_dt = $fetch->transac_createdAt;
            $crt_dts = date('d-m-Y H:i:s', strtotime($crt_dt));
            $emp_host = $fetch->transac_createdBy;
            $emp_name = getAllemployeedetails($con, $emp_host);

            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center">' . (!empty($trsn_dts) ? $trsn_dts : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->pname) ? $fetch->pname : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->spname) ? $fetch->spname : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->inventory_name) ? $fetch->inventory_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->material_name) ? $fetch->material_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->uom) ? $fetch->uom : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->transac_receivedQty) ? $fetch->transac_receivedQty : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->openingStock_rate) ? $fetch->openingStock_rate : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->openingStock_gst) ? $fetch->openingStock_gst : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($emp_name) ? $emp_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($crt_dts) ? $crt_dts : 'Not Available') . '</td>';
            $output .= '</tr>';
            $i++;
        }
        if ($i == 1 || $i == 0) {
            $output .= '<tr>';
            $output .= '<td class="text-center"  colspan="11"><b style="color:red;">No Record Found</b></td>';
            $output .= '</tr>';
        }
    }else {
        $output .= '<tr>';
        $output .= '<td class="text-center" colspan="13"><b style="color:red;text-align:center">No Record Found</b></td>';
        $output .= '</tr>';
    }
}

//Pagination 
$total_links = ceil($total_data / $limit);
$page_links = [];
$side_count = 1;
$start = max(1, $page - $side_count);
$end = min($total_links, $page + $side_count);
if ($start > 2) {
    $page_links[] = 1;
    $page_links[] = 2;
    $page_links[] = '...';
} else {
    for ($i = 1; $i < $start; $i++) {
        $page_links[] = $i;
    }
}

for ($i = $start; $i <= $end; $i++) {
    $page_links[] = $i;
}
if ($end < $total_links - 2) {
    $page_links[] = '...';
    $page_links[] = $total_links - 1;
    $page_links[] = $total_links;
} else {
    for ($i = $end + 1; $i <= $total_links; $i++) {
        $page_links[] = $i;
    }
}

$start_entry = ($page - 1) * $limit + 1;
$end_entry = min($start_entry + $limit - 1, $total_data);

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">Showing ' . $start_entry . ' to ' . $end_entry . ' of ' . $total_data . ' entries</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination m-0">';
if ($page > 1) {
    $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(1)">First</a></li>';
    $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . ($page - 1) . ')">Previous</a></li>';
} else {
    $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">First</a></li>';
    $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
}
foreach ($page_links as $p) {
    if ($p === '...') {
        $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
    } elseif ($p == $page) {
        $output1 .= '<li class="page-item active"><a class="page-link" href="#">' . $p . '</a></li>';
    } else {
        $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $p . ')">' . $p . '</a></li>';
    }
}
if ($page < $total_links) {
    $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . ($page + 1) . ')">Next</a></li>';
    $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $total_links . ')">Last</a></li>';
} else {
    $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
    $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
}

$output1 .= '</ul></nav></div></div>';

$response = [
      "tbl" => $output,
      "pgHtml" => ($pageName == "PTI Apprv") ? '' : $output1,
      "modals" => $modals
];

echo json_encode($response);



?>
