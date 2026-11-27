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
} else if (isset($_SESSION['pgNum0B'])) {
    if ($_POST['start'] == 0) {
        $start = 0;
    } else {
        $start = (($_SESSION['pgNum0B'] - 1) * $limit);
        $page = $_SESSION['pgNum0B'];
    }
} else {
    $start = 0;
}
$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$pmnt_type = $_POST['pmnt_type'];
if ($pmnt_type == '' && $pageName == 'apprv_pmnt') {
    $pmnt_type = 'pending';
}
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNumB2'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement2 = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
if ($pmnt_type == "pending") {
    if ($total_data > 0) {
        $i = $start + 1;
        $sl = 0;
        $dtaAry = array();
        while ($fetch = mysqli_fetch_object($statement)) {
            $url = "finance/payment/payment_reassign/apprve_pmnt_reassgn.php?pmnt_type=pending";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $fetch->approve_status;
            $stage_no = $fetch->stage_no;
            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $dtntm = explode(" ", $dt);
            $table = "fin_payment_reassgn_hstry_dtls";
            $fieldname = "payment_id";
            $refid = $fetch->id;
            $hstg_nm = "stage_no";
            $empid = $fetch->request_by;
            $deptid = getdeptid($con, $empid);
            $refcolmn = "check_status";
            $getfield = "remarks";
            $project_id = $fetch->prjct_id;
            $subproj_id = $fetch->sbprjct_id;
            $request_amount = $fetch->reqst_amnt;
            $dtlsapprovercol = "approve_by";
            $tblid = "id";
            $stageColNmHistory = 'stage_no';
            $orgn_id = $fetch->org_id;
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol, $orgn_id);

            $approver_array[] = $employeeid;

            if (strpos($employeeid, ',') !== false) {
                $approverarray = array_map('trim', explode(',', $employeeid));
            } else {
                $approverarray = array(trim($employeeid));
            }
            if (in_array($sessionid, $approverarray)) {
                //for status...
                if ($stat == '0') {
                    $status = 'Raised';
                } else {
                    $status = getstatus($con, $table, $fieldname, '"' . $refid . '"', $getfield, $refcolmn);
                }
                if ($stat == 0 || $stat == 2) {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $stageColNmHistory, $orgn_id);

                    $color1 = 'color:Red';
                } else {
                    $data = statuswithother($con, 'fin_payment_reassgn_hstry_dtls', 'payment_id', $refid, $stat, 'approve_by', 'check_status');
                    $color1 = 'color:Green';
                }
                $request_no = !empty($fetch->request_no) ? $fetch->request_no : 'Not Available';
                $emp_code = !empty($fetch->emp_code) ? $fetch->emp_code : 'Not Available';
                $request_for = !empty($fetch->request_for) ? $fetch->request_for : 'Not Available';
                $prtyhldrnm = !empty($fetch->party_name) ? $fetch->party_name : 'Not Available';
                $pname = !empty($fetch->pname) ? $fetch->pname : 'Not Available';
                $spname = !empty($fetch->spname) ? $fetch->spname : 'Not Available';
                $organisation = !empty($fetch->organisation) ? $fetch->organisation : 'Not Available';
                $order_num = !empty($fetch->order_num) ? $fetch->order_num : 'Not Available';
                $fullname = !empty(getAllemployeedetails($con, $fetch->request_by, true)) ? getAllemployeedetails($con, $fetch->request_by, true) : 'Not Available';
                $created_on = !empty($dts . " " . $dtntm[1]) ? $dts . " " . $dtntm[1] : 'Not Available';

                // Status color style
                $st_style = '';
                switch ($stat) {
                    case '0':
                        $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                        break;
                    case '6':
                        $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                        break;
                    case '3':
                        $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                        break;
                    case '1':
                        $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                        break;
                    default:
                        $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                }

                // Stage color style
                $stg_cl = '';
                switch ($stat) {
                    case '0':
                        $stg_cl .= 'color:#cf8e09';
                        break;
                    case '6':
                        $stg_cl .= 'color:#ed063ed6';
                        break;
                    case '3':
                        $stg_cl .= 'color:#a74402';
                        break;
                    case '1':
                        $stg_cl .= 'color:#419f0f';
                        break;
                    default:
                        $stg_cl .= 'color:#696cff';
                }

                $action_html_all = '<a href="vw_pmnt_reassign_apprve.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';

                $all_dta_arr[] = array(
                    "slno" => $i,
                    "request_no" => $request_no,
                    "emp_code" => $emp_code,
                    "request_for" => $request_for,
                    "prtyhldrnm" => $prtyhldrnm,
                    "pname" => $pname,
                    "spname" => $spname,
                    "organisation" => $organisation,
                    "order_num" => $order_num,
                    "fullname" => $fullname,
                    "created_on" => $dts . " " . $dtntm[1],
                    "status" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                    "stage_no" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                    "action_html_all" => $action_html_all
                );
                $dtaAry[] = $all_dta_arr;
            }
            $i++;
        }
        $total_data = count($all_dta_arr);
        $irrr = ($start + 1);
        for ($i = $start; $i < min($start + $limit, $total_data); $i++) {
            $allData = $all_dta_arr[$i];
            $output .= '<tr>';
            $output .= '<td class="text-center">' . $irrr . '</td>';
            $output .= '<td class="text-center">' . $allData['request_no'] . '</td>';
            $output .= '<td class="text-center">' . $allData['emp_code'] . '</td>';
            $output .= '<td class="text-center">' . $allData['request_for'] . '</td>';
            $output .= '<td class="text-center">' . $allData['prtyhldrnm'] . '</td>';
            $output .= '<td class="text-center">' . $allData['pname'] . '</td>';
            $output .= '<td class="text-center">' . $allData['spname'] . '</td>';
            $output .= '<td class="text-center">' . $allData['organisation'] . '</td>';
            $output .= '<td class="text-center">' . $allData['order_num'] . '</td>';
            $output .= '<td class="text-center">' . $allData['fullname'] . '</td>';
            $output .= '<td class="text-center">' . $allData['created_on'] . '</td>';
            $output .= '<td class="text-center">' . $allData['status'] . '</td>';
            $output .= '<td class="text-center">' . $allData['stage_no'] . '</td>';
            $output .= '<td class="text-center">' . $allData['action_html_all'] . '</td>';
            $output .= '</tr>';
            //}
            //$ke++;
            $irrr++;
        }
        if (count($all_dta_arr) == '') {
            $output .= '<tr align="center"><td colspan="14" ><b style="color:red;">"No data found"</b></td></tr>';
        }
    } else {
        $output .= '<tr align="center"><td colspan="14" ><b style="color:red;">"No data found"</b></td></tr>';
    }
} else {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement2)) {
            $url = "finance/payment/payment_reassign/apprve_pmnt_reassgn.php?pmnt_type=pending";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $fetch->approve_status;
            $stage_no = $fetch->stage_no;
            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $dtntm = explode(" ", $dts);
            $table = "fin_payment_reassgn_hstry_dtls";
            $fieldname = "payment_id";
            $refid = $fetch->id;
            $hstg_nm = "stage_no";
            $empid = $fetch->request_by;
            $deptid = getdeptid($con, $empid);
            $refcolmn = "check_status";
            $getfield = "remarks";
            $project_id = $fetch->prjct_id;
            $subproj_id = $fetch->sbprjct_id;
            $request_amount = $fetch->reqst_amnt;
            $dtlsapprovercol = "approve_by";
            $tblid = "id";
            $stageColNmHistory = 'stage_no';
            $orgn_id = $fetch->org_id;
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol, $orgn_id);

            $approver_array[] = $employeeid;

            $status = ($stat == '0') ? 'Raised' : getstatus($con, $table, $fieldname, '"' . $refid . '"', $getfield, $refcolmn);

            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $stageColNmHistory, $orgn_id);
                $color1 = 'color:Red';
            } else {
                $data = statuswithother($con, 'fin_payment_reassgn_hstry_dtls', 'payment_id', $refid, $stat, 'approve_by', 'check_status');
                $color1 = 'color:Green';
            }

            // Status color style
            $st_style = '';
            switch ($stat) {
                case '0':
                    $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                    break;
                case '6':
                    $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                    break;
                case '3':
                    $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                    break;
                case '1':
                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                default:
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
            }

            // Stage color style
            $stg_cl = '';
            switch ($stat) {
                case '0':
                    $stg_cl .= 'color:#cf8e09';
                    break;
                case '6':
                    $stg_cl .= 'color:#ed063ed6';
                    break;
                case '3':
                    $stg_cl .= 'color:#a74402';
                    break;
                case '1':
                    $stg_cl .= 'color:#419f0f';
                    break;
                default:
                    $stg_cl .= 'color:#696cff';
            }
            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->request_no) ? $fetch->request_no : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->emp_code) ? $fetch->emp_code : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->request_for) ? $fetch->request_for : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->party_name) ? $fetch->party_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->pname) ? $fetch->pname : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->spname) ? $fetch->spname : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->order_num) ? $fetch->order_num : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty(getAllemployeedetails($con, $fetch->request_by, true)) ? getAllemployeedetails($con, $fetch->request_by, true) : 'Not Available') . '</td>';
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
            $output .= '<a href="vw_pmnt_reassign_apprve.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
            $output .= '</td></tr>';
            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="14" ><b style="color:red;">"No data found"</b></td></tr>';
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