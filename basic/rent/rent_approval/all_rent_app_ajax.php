<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');

//------------- 6-10-26 delay function
$histrytable = "rent_apprvl_stgs";
$history_stage = "stage_no";
$maxStage = getmaxStage($con, $histrytable, $history_stage);
//--------------- 6-10-26

/* removes the employee code from a name,
   e.g. "Name (Agm, IT, SGC/000002) (Active Employee)" -> "Name (Agm, IT) (Active Employee)" */
function rent_strip_emp_code($text)
{
    $text = preg_replace('/\s*\(\s*[A-Za-z]+\/\d+\s*\)/', '', $text);
    $text = preg_replace('/\(\s*[A-Za-z]+\/\d+\s*,\s*/', '(', $text);
    $text = preg_replace('/\s*,\s*[A-Za-z]+\/\d+\s*(?=\))/', '', $text);
    return $text;
}

if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

$limit = max(1, (int) $_POST['limit']);
$page = 1;
if (!empty($_POST['page'])) {
    if ($_POST['page'] > 1) {
        $start = (($_POST['page'] - 1) * $limit);
        $page = (int) $_POST['page'];
    } else {
        $start = 0;
    }
} else if (isset($_SESSION['pgNum0A'])) {
    if (empty($_POST['start'])) {
        $start = 0;
    } else {
        $start = (($_SESSION['pgNum0A'] - 1) * $limit);
        $page = $_SESSION['pgNum0A'];
    }
} else {
    $start = 0;
}
$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$rent_type = $_POST['rent_type'];
if ($rent_type == '' && $pageName == 'all_pmnt') {
    $rent_type = 'pending';
}
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNumB1'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = $statement ? mysqli_num_rows($statement) : 0;
$statement2 = mysqli_query($con, $filter_query);
$output = "";
$output1 = "";
$modals = "";
$status = '';

if ($total_data > 0 && $statement2) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement2)) {
        $url = "rent/rent_approval/approve_rent_apprvl.php?rent_type=pending";
        $menuid = getMenuById($con, $url);

        if (empty($menuid)) {
            $menuid = getMenuById($con, "basic/rent/rent_approval/approve_rent_apprvl.php?rent_type=pending");
        }
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $stat = $fetch->check_status;
        $stage_no = $fetch->stage_no;
        $dt = $fetch->created_on;
        $datefomat = getdateformat($con); //D-M-Y
        $dts = date($datefomat, strtotime($dt));
        $dtntm = explode(" ", $dt);
        $time = isset($dtntm[1]) ? $dtntm[1] : '';
        $table = "rent_apprvl_stgs";
        $fieldname = "rent_req_id";
        $refid = $fetch->id;
        $hstg_nm = "stage_no";
        $empid = $fetch->req_no_rt_by;
        $deptid = getdeptid($con, $empid);
        $refcolmn = "check_status";
        $getfield = "remark";
        $project_id = $fetch->prj_id;
        $subproj_id = $fetch->sub_prj_id;
        $request_amount = $fetch->rate;
        $dtlsapprovercol = "approved_by";
        $orgn_id = $fetch->ptype_org;

        // payliststatuswith() parameters (same as 1st file)
        $group_id_nm = "group_id";
        $maintable = "rent_approval";
        $maintbl_status = "check_status";
        $maintbl_stage = "stage_no";
        $group_id = getDbResult($con, $group_id_nm, $table, "$fieldname = '$refid' ORDER BY id DESC LIMIT 1");

        // ---------- STATUS ----------
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

        $data = '';
        $badgeClass = 'badgepending';
        $bgColor = '#fbb10f3d';
        $fontColor = '#cf8e09';
        $color1 = '#e8a807';

        if ($stat == 1) {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);
            $badgeClass = 'badgeapproved';
            $bgColor = '#4ee1043d';
            $fontColor = '#419f0f';
            $color1 = 'primary';
        } elseif ($stat == 0 || $stat == 2) {
            // Pending With (payliststatuswith already returns the "Pending With ..." text)
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $orgn_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage);
            $badgeClass = 'badgepending';
            $bgColor = '#fbb10f3d';
            $fontColor = '#cf8e09';
            $color1 = '#e8a807';
        } elseif ($stat == 6) {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);
            $badgeClass = 'badgecancelled';
            $bgColor = '#f5c0cd';
            $fontColor = '#ed063ed6';
            $color1 = 'red';
        } elseif ($stat == 4) {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);
            $badgeClass = 'badgereview';
            $bgColor = '#e7e7ff';
            $fontColor = '#696cff';
            $color1 = 'blue';
        } elseif ($stat == 3) {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);
            $badgeClass = 'badgereview';
            $bgColor = '#ffbe93';
            $fontColor = '#a74402';
            $color1 = '#fc5603';
        }
        // ---------- /STATUS ----------

        // Stage Remark = last remark in history
        $stage_remark = '';
        $rmq = mysqli_query($con, "SELECT COALESCE(NULLIF(`remark`, ''), `message`) AS remarks FROM `rent_apprvl_stgs` WHERE `rent_req_id` = '" . mysqli_real_escape_string($con, $refid) . "' ORDER BY `id` DESC LIMIT 1");
        if ($rmq && mysqli_num_rows($rmq) > 0) {
            $rmrow = mysqli_fetch_object($rmq);
            $stage_remark = $rmrow->remarks;
        }

        // 6-10-26 approver delay (history table: rent_apprvl_stgs)
        $approver_array = getApprover_delay($con, 'rent_apprvl_stgs', 'rent_req_id', 'check_status', 'stage_no', 'approved_by', 'created_on', $refid);

        $output .= '<tr>';
        $output .= '<td class="text-center">' . $i . '</td>';
        $output .= '<td class="text-center">' . (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . (!empty($fetch->req_no_rt) ? $fetch->req_no_rt : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . (!empty(trim($dts . " " . $time)) ? $dts . " " . $time : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . (!empty($fetch->pname) ? $fetch->pname : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . (!empty($fetch->spname) ? $fetch->spname : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . (!empty($fetch->rent_type) ? $fetch->rent_type : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . (!empty($fetch->purpose) ? $fetch->purpose : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . (!empty($fetch->companynm) ? $fetch->companynm : (!empty($fetch->owner_name) ? $fetch->owner_name : 'Not Available')) . '</td>';
        $output .= '<td class="text-center">' . (!empty($fetch->rate) ? $fetch->rate : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . (!empty($fetch->mode) ? $fetch->mode : 'Not Available') . '</td>';
        $output .= '<td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>';
        $output .= '<td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
        $output .= '<td class="text-center">' . (!empty($stage_remark) ? $stage_remark : 'Not Available') . '</td>';
        $output .= getApprover_delay_dynamic_td($approver_array, $maxStage);   // 6-10-26
        $output .= '<td class="text-center">';
        $output .= '<a href="all_vw_rent_aprvl.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
        $output .= '</td></tr>';
        $i++;
    }
} else {
    $output .= '<tr align="center"><td colspan="' . (16 + (int) $maxStage) . '"><b style="color:red;">"No data found"</b></td></tr>';
}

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

$start_entry = $total_data ? ($page - 1) * $limit + 1 : 0;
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