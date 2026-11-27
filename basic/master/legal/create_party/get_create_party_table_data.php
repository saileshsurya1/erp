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
//$create_type = $_POST['create_type'];
$pcount = $_POST['pcount'];
//$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
//$_SESSION['create_type'] = $create_type;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
if ($pageName == "crt_prty") {
    $url = "master/legal/create_party/approve_party_type.php?create_type=pending";
    $menuid = getMenuById($con, $url);

    $maxStage = getmaxStage($con, "leg_create_party_history_dtls", "stage_no");
    $colspan = 13 + (int) $maxStage;

    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $fetch->status;
            $stage_no = $fetch->stage_no;
            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); 
            $dts = date($datefomat, strtotime($dt));
            $dtntm = explode(" ", $dt);
            $dt1 = $fetch->last_date_of_wave_off;
            $datefomat = getdateformat($con); 
            $dtl = date($datefomat, strtotime($dt1));
            $table = "leg_create_party_history_dtls";
            $fieldname = "crt_prty_id";
            $refid = $fetch->id;
            $stscolmn = "check_status";
            $hstg_nm = "stage_no";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $refcolmn = "check_status";
            $getfield = "remarks";
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            $dtlsapprovercol = "created_by";
            $tblid = "id";
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            //$employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $histry_dtls, $refcol_nm, $refid, $stscolmn, $hstg_nm);
            $approver_array[] = $employeeid;

            // Status determination
            $status = ($stat == '0') ? 'Raised' : getstatus($con, $table, $fieldname, '"' . $refid . '"', $getfield, $refcolmn);

            // Stage determination
            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $hstg_nm);
                $color1 = 'color:Red';
            } else {
                $data = statuswithother($con, 'leg_create_party_history_dtls', 'crt_prty_id', $refid, $stat, 'created_by', 'check_status');
                $color1 = 'color:Green';
            }

            $approver_array = getApprover_delay($con, $table, $fieldname, $refcolmn, $hstg_nm, $dtlsapprovercol, 'created_on', $refid);

            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->party_type) ? $fetch->party_type : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->party_name) ? $fetch->party_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->rspnsble_prsn) ? $fetch->rspnsble_prsn : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->gvtId_no) ? $fetch->gvtId_no : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->phone_no) ? $fetch->phone_no : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->prty_email_id) ? $fetch->prty_email_id : 'Not Available') . '</td>';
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

            $output .= getApprover_delay_dynamic_td($approver_array, $maxStage);

            $output .= '<td class="text-center">';
            $output .= '<a href="view_crt_prty.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
            $output .= '</td></tr>';
            $i++;
        }
        if ($i == 1 || $i == 0) {
            $output .= '<tr>';
            $output .= '<td class="text-center" colspan="' . $colspan . '"><b style="color:red;">No Record Found</b></td>';
            $output .= '</tr>';
        }
    } else {
        $output .= '<tr>';
        $output .= '<td class="text-center" colspan="' . $colspan . '"><b style="color:red;">No Record Found</b></td>';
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