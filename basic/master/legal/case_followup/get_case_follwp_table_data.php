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
$pcount = $_POST['pcount'];
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";
if ($pageName == "cs_fllwup") {
    $url = "master/legal/case_followup/case_fllwup_list.php";
    $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $stat = $fetch->status;
            $stage_no = $fetch->stage_no;

            $dt = $fetch->fllwupdt;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $dtntm = explode(" ", $dt);
            $finalDate = $dts . " " . $dtntm[1];

            $rgdt = $fetch->regd_date;
            $dateformat = getdateformat($con);
            $dtsrgdt = $rgdt && strtotime($rgdt) ? date($dateformat, strtotime($rgdt)) : "Not Available";

            $dth = $fetch->hearing_date;
            $dateformat = getdateformat($con);
            $hrngdt = $dth && strtotime($dth) ? date($dateformat, strtotime($dth)) : "Not Available";

            $table = "leg_crt_wtnss_history_dtls";
            $fieldname = "crt_wtnss_id";
            $refid = $fetch->id;
            $refcolmn = "check_status";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            $approver_array = [];
            $dtlsapprovercol = "created_by";
            $tblid = "id";
            $hstg_nm = "stage_no";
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
            $getId = mysqli_query($con, "SELECT `id` FROM `leg_case_followup_dtls` WHERE `cs_fllwup_no`='$refid' ORDER BY id DESC LIMIT 1");
            $fetchId = mysqli_fetch_object($getId);

            $result4 = mysqli_query($con, "SELECT DISTINCT x.`case_status`, y.`approve_status` FROM leg_case_fllwup_outcome x LEFT JOIN leg_case_followup_dtls a ON a.`id` = x.`cs_fllwup_ref_id` LEFT JOIN leg_create_case_dtl y ON a.`cs_fllwup_no` = y.`id` WHERE x.`cs_fllwup_ref_id`= '$fetchId->id' ORDER BY y.id DESC LIMIT 1");
            $casefllwup = mysqli_fetch_object($result4);

            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->case_no) ? $fetch->case_no : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->case_id) ? $fetch->case_id : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($dtsrgdt) ? $dtsrgdt : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->case_type) ? $fetch->case_type : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->section_name) ? $fetch->section_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->sname) ? $fetch->sname : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->court_name) ? $fetch->court_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->prtynm) ? $fetch->prtynm : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->lawyer_name) ? $fetch->lawyer_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->witnesses) ? $fetch->witnesses : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($hrngdt) ? $hrngdt : 'Not Available') . '</td>';
            $output .= '<td class="text-center" style="white-space: normal; word-wrap: break-word; max-width: 200px;">' . (!empty($fetch->case_desc) ? $fetch->case_desc : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty(getAllemployeedetails($con, $fetch->fllwupBy, true)) ? getAllemployeedetails($con, $fetch->fllwupBy, true) : 'Not Available') . '</td>';
            
            $rawDate = $fetch->fllwupdt; // or whichever column you’re formatting

            if (!empty($rawDate) && $rawDate != "0000-00-00 00:00:00" && $rawDate != "1970-01-01 00:00:00") {
                $dts   = date("d-m-y", strtotime($rawDate));
                $dtntm = explode(" ", date("d-m-y H:i:s", strtotime($rawDate)));
                $finalDate = $dts . " " . $dtntm[1];
            } else {
                $finalDate = "Not Available";
            }

            $output .= '<td class="text-center">' . $finalDate . '</td>';

            $output .= '<td class="text-center">';
            if (!empty($casefllwup->case_status)) {
                if ($casefllwup->case_status == 'Resolved') {
                    $output .= '<span class="badge" style="background-color: green; color: white; padding: 3px 8px; border-radius: 5px; display: inline-block;">
                                    <i class="fa fa-check-circle"></i> ' . $casefllwup->case_status . '
                                </span>';
                } elseif ($casefllwup->case_status == 'Settled') {
                    $output .= '<span class="badge" style="background-color: #2364a9; color: white; padding: 3px 8px; border-radius: 5px; display: inline-block;">
                                    <i class="fa fa-handshake"></i> ' . $casefllwup->case_status . '
                                </span>';
                } elseif ($casefllwup->case_status == 'Ongoing') {
                    $output .= '<span class="badge" style="background-color: orange; color: white; padding: 3px 8px; border-radius: 5px; display: inline-block;">
                                    <i class="fa fa-spinner"></i> ' . $casefllwup->case_status . '
                                </span>';
                }
            } else {
                $output .= '<span class="badge" style="background-color: #abafb7; color: #343333; padding: 3px 8px; border-radius: 5px; display: inline-block;">
                                <i class="fa fa-times-circle"></i> Not Available
                            </span>';
            }

            $output .= '</td>';
            $output .= '<td class="text-center">';
            $output .= '<a href="view_case_fllwup.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
            if ($fetch->approve_status == '1' && $casefllwup->case_status !== 'Resolved') {
                $output .= '<td class="text-center">';
                $output .= '<a href="add_case_fllwup.php?id=' . $fetch->id . '" class="btn btn-xs mb-1 mr-1" style="background-color: #6f42c1; color: white;"><i class="fa-solid fa-plus-circle"></i> Follow-up</a>';
                $output .= '</td>';
            } else {
                // Still close the cell if no button is shown (optional)
                $output .= '<td class="text-center">-</td>';
            }
            $output .= '</td></tr>';
            $i++;
        }
        if ($i == 1 || $i == 0) {
            $output .= '<tr>';
            $output .= '<td class="text-center" colspan="18"><b style="color:red;">No Record Found</b></td>';
            $output .= '</tr>';
        }
    } else {
        $output .= '<tr>';
        $output .= '<td class="text-center" colspan="18"><b style="color:red;">No Record Found</b></td>';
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
