<?php


error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');

// if (session_id() == "") {
//     session_start();
// }

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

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
} else if (isset($_SESSION['pgNum0B'])) {
    if (empty($_POST['start'])) {
        $start = 0;
    } else {
        $start = (($_SESSION['pgNum0B'] - 1) * $limit);
        $page = $_SESSION['pgNum0B'];
    }
} else {
    $start = 0;
}
$response = array();
$query = isset($_POST['query']) ? trim($_POST['query']) : '';
$pageName = $_POST['pageName'];
$rent_type = $_POST['rent_type'];
if ($rent_type == '' && $pageName == 'apprv_pmnt') {
    $rent_type = 'pending';
}

// sirf rent_approval ra SELECT query allow (backtick thile bi, na thile bi)
if (
    !preg_match('/^select\s.+?\sfrom\s+`?rent_approval`?(\s|$)/is', $query)
    || preg_match('/\binto\s+(outfile|dumpfile)\b/i', $query)
) {
    http_response_code(400);
    exit('Invalid request');
}

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNumB2'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
echo"query===".$query;
$statement = mysqli_query($con, $query);
if (!$statement) {
    echo json_encode([
        "tbl" => '<tr align="center"><td colspan="16"><b style="color:red;">SQL Error: ' . htmlspecialchars(mysqli_error($con)) . '</b></td></tr>',
        "pgHtml" => "",
        "modals" => ""
    ]);
    exit;
}
// echo"q===".$query;
$total_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
$modals = "";
$status = '';

// status sathi (1st file ru)
$statuscol = "check_status";
$group_id_nm = "group_id";
$main_table_nm = 'rent_approval';
$main_table_stat_nm = 'check_status';
$main_table_stg_nm = 'stage_no';

if ($rent_type == "pending") {
    
    if ($total_data > 0) { 
        $i = $start + 1;
        $all_dta_arr = array();
        while ($fetch = mysqli_fetch_object($statement)) {
            $url = "rent/rent_approval/approve_rent_apprvl.php?rent_type=pending";
            $menuid = getMenuById($con, $url);
            if (empty($menuid)) {
                $menuid = getMenuById($con, "rent/rent_approval/approve_rent_apprvl.php?rent_type=pending");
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
            $request_amount = 0; // rent_approval re amount column nahin
            $dtlsapprovercol = "approved_by";
            $tblid = "id";
            $stageColNmHistory = 'stage_no';
            $orgn_id = $fetch->ptype_org;

            // group id (history ra sesh row ru)
            $where = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
            $group_id = getDbResult($con, $group_id_nm, $table, $where);

            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol, $orgn_id, $group_id_nm, $group_id);

            $approver_array[] = $employeeid;

            if (strpos($employeeid, ',') !== false) {
                $approverarray = array_map('trim', explode(',', $employeeid));
            } else {
                $approverarray = array(trim($employeeid));
            }
            if (in_array($sessionid, $approverarray)) {
                // ---------- STATUS (1st file ra bhali) ----------
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

                if ($stat == 1) {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);
                    $badgeClass = 'badgeapproved';
                    $bgColor = '#4ee1043d';
                    $fontColor = '#419f0f';
                    $color1 = 'primary';
                } elseif ($stat == 0 || $stat == 2) {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $stageColNmHistory, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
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

                // Stage Remark = history re sesh remark
                $stage_remark = '';
                $rmq = mysqli_query($con, "SELECT COALESCE(NULLIF(`remark`, ''), `message`) AS remark FROM `rent_apprvl_stgs` WHERE `rent_req_id` = '" . mysqli_real_escape_string($con, $refid) . "' ORDER BY `id` DESC LIMIT 1");
                if ($rmq && mysqli_num_rows($rmq) > 0) {
                    $rmrow = mysqli_fetch_object($rmq);
                    $stage_remark = $rmrow->remark;
                }

                $action_html_all = '<a href="approve_vw_rent_aprvl.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';

                $all_dta_arr[] = array(
                    "organisation" => !empty($fetch->organisation) ? $fetch->organisation : 'Not Available',
                    "req_no_rt" => !empty($fetch->req_no_rt) ? $fetch->req_no_rt : 'Not Available',
                    "created_on" => !empty(trim($dts . " " . $time)) ? $dts . " " . $time : 'Not Available',
                    "fullname" => !empty($fetch->fullname) ? $fetch->fullname : 'Not Available',
                    "pname" => !empty($fetch->pname) ? $fetch->pname : 'Not Available',
                    "spname" => !empty($fetch->spname) ? $fetch->spname : 'Not Available',
                    "rent_type" => !empty($fetch->rent_type) ? $fetch->rent_type : 'Not Available',
                    "purpose" => !empty($fetch->purpose) ? $fetch->purpose : 'Not Available',
                    "owner" => !empty($fetch->companynm) ? $fetch->companynm : (!empty($fetch->owner_name) ? $fetch->owner_name : 'Not Available'),
                    "rate" => !empty($fetch->rate) ? $fetch->rate : 'Not Available',
                    "mode" => !empty($fetch->mode) ? $fetch->mode : 'Not Available',
                    "status" => '<span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span>',
                    "stage_no" => '<font color="' . $color1 . '">' . $data . '</font>',
                    "stage_remark" => !empty($stage_remark) ? $stage_remark : 'Not Available',
                    "action_html_all" => $action_html_all
                );
            }
            $i++;
        }
        $total_data = count($all_dta_arr);
        $irrr = ($start + 1);
        for ($i = $start; $i < min($start + $limit, $total_data); $i++) {
            $allData = $all_dta_arr[$i];
            $output .= '<tr>';
            $output .= '<td class="text-center">' . $irrr . '</td>';
            $output .= '<td class="text-center">' . $allData['organisation'] . '</td>';
            $output .= '<td class="text-center">' . $allData['req_no_rt'] . '</td>';
            $output .= '<td class="text-center">' . $allData['created_on'] . '</td>';
            $output .= '<td class="text-center">' . $allData['fullname'] . '</td>';
            $output .= '<td class="text-center">' . $allData['pname'] . '</td>';
            $output .= '<td class="text-center">' . $allData['spname'] . '</td>';
            $output .= '<td class="text-center">' . $allData['rent_type'] . '</td>';
            $output .= '<td class="text-center">' . $allData['purpose'] . '</td>';
            $output .= '<td class="text-center">' . $allData['owner'] . '</td>';
            $output .= '<td class="text-center">' . $allData['rate'] . '</td>';
            $output .= '<td class="text-center">' . $allData['mode'] . '</td>';
            $output .= '<td class="text-center">' . $allData['status'] . '</td>';
            $output .= '<td class="text-center">' . $allData['stage_no'] . '</td>';
            $output .= '<td class="text-center">' . $allData['stage_remark'] . '</td>';
            $output .= '<td class="text-center">' . $allData['action_html_all'] . '</td>';
            $output .= '</tr>';
            $irrr++;
        }
        if (empty($all_dta_arr)) {
            $output .= '<tr align="center"><td colspan="16" ><b style="color:red;">"No data found"</b></td></tr>';
        }
    } else {
        $output .= '<tr align="center"><td colspan="16" ><b style="color:red;">"No data found"</b></td></tr>';
    }
} else {
   
    $statement2 = mysqli_query($con, $filter_query);
    if ($total_data > 0 && $statement2) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement2)) {
            $url = "rent/rent_approval/approve_rent_apprvl.php?rent_type=pending";
            $menuid = getMenuById($con, $url);
            if (empty($menuid)) {
                $menuid = getMenuById($con, "rent/rent_approval/approve_rent_apprvl.php?rent_type=pending");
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
            $request_amount = 0;
            $dtlsapprovercol = "approved_by";
            $tblid = "id";
            $stageColNmHistory = 'stage_no';
            $orgn_id = $fetch->ptype_org;

            // group id (history ra sesh row ru)
            $where = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
            $group_id = getDbResult($con, $group_id_nm, $table, $where);

            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol, $orgn_id, $group_id_nm, $group_id);

            $approver_array[] = $employeeid;

            // ---------- STATUS (1st file ra bhali) ----------
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

            if ($stat == 1) {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);
                $badgeClass = 'badgeapproved';
                $bgColor = '#4ee1043d';
                $fontColor = '#419f0f';
                $color1 = 'primary';
            } elseif ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $stageColNmHistory, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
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

            // Stage Remark = history re sesh remark
            $stage_remark = '';
            $rmq = mysqli_query($con, "SELECT COALESCE(NULLIF(`remark`, ''), `message`) AS remark FROM `rent_apprvl_stgs` WHERE `rent_req_id` = '" . mysqli_real_escape_string($con, $refid) . "' ORDER BY `id` DESC LIMIT 1");
            if ($rmq && mysqli_num_rows($rmq) > 0) {
                $rmrow = mysqli_fetch_object($rmq);
                $stage_remark = $rmrow->remark;
            }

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
            $output .= '<td class="text-center">';
            $output .= '<a href="approve_vw_rent_aprvl.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
            $output .= '</td></tr>';
            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="16" ><b style="color:red;">"No data found"</b></td></tr>';
    }
}

//changes end here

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