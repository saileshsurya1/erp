<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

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
$wtness_type = $_POST['wtness_type'];
$pcount = $_POST['pcount'];
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";
if ($pageName == "crt_wtnss") {
    $url = "master/legal/create_witness/wtnss_apprvl.php?wtness_type=pending";
    $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $stat = $fetch->status;
            $stage_no = $fetch->stage_no;

            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $dtntm = explode(" ", $dt);

            $rgdt_dt = $fetch->regd_date;
            $datefomat = getdateformat($con); //D-M-Y
            $reg_dts = date($datefomat, strtotime($rgdt_dt));

            $table = "leg_crt_wtnss_history_dtls";
            $fieldname = "crt_wtnss_id";
            $refid = $fetch->id;
            $refcolmn = "check_status";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            $dtlsapprovercol = "created_by";
            $tblid = "id";
            $hstg_nm = "stage_no";
            $approver_array = [];
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            $approver_array[] = $employeeid;

            if ($stat == 0) {
                $status = 'Request Raised';
                $color = 'color:orange';
            } else {
                $getfield = "remarks";
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                $color = 'color:green';
            }
            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $hstg_nm);
                $color1 = 'color:Red';
            } else {
                $data = statuswithother($con, 'leg_crt_wtnss_history_dtls', 'crt_wtnss_id', $fetch->id, $stat, 'created_by', 'check_status');
                $color1 = 'color:Green';
            }
            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->case_no) ? $fetch->case_no : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->case_id) ? $fetch->case_id : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->case_type) ? $fetch->case_type : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->sname) ? $fetch->sname : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->court_name) ? $fetch->court_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->party_name) ? $fetch->party_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($reg_dts) ? $reg_dts : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($dts . " " . $dtntm[1]) ? $dts . " " . $dtntm[1] : 'Not Available') . '</td>';
            $output .= '<td class="text-center">';
            if ($stat == '0') {
                $output .= '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100; padding: 3px; display: inline-block; max-width: 100px; overflow: hidden; text-overflow: ellipsis;">' . $status . '</span>';
            } elseif ($stat == '6') {
                $output .= '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';
            } elseif ($stat == '3') {
                $output .= '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';
            } elseif ($stat == '1') {
                $output .= '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';
            } else {
                $output .= '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status . '</span>';
            }
            $output .= '</td>';
            $output .= '<td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
            $output .= '<td class="text-center">';
            if (($fetch->status == '0' || $fetch->status == '3') && $fetch->created_by == $sessionid) {
                $output .= '<a href="edit_witness.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i> Edit</a>';
            }
            $output .= '<a href="view_wtnss.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
            $output .= '</td></tr>';
            $i++;
        }
        if ($i == 1 || $i == 0) {
            $output .= '<tr>';
            $output .= '<td class="text-center" colspan="13"><b style="color:red;">No Record Found</b></td>';
            $output .= '</tr>';
        }
    } else {
        $output .= '<tr>';
        $output .= '<td class="text-center" colspan="13"><b style="color:red;">No Record Found</b></td>';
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
