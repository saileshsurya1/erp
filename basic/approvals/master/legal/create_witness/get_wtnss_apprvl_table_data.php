<?php
include('../../../../auth.php');
include('../../../../config.php');
include('../../../../approvalmatrixfunction.php');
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
if ($wtness_type == '' && $pageName == 'apprv_wtnss') {
    $wtness_type = 'pending';
}
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement2 = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
//var_dump($total_data); exit;

$output = "";
$output1 = "";
if ($wtness_type == "pending") {
    if ($total_data > 0) {
        $i = $start + 1;
        $sl = 0;
        $dtaAry = array();
        while ($fetch = mysqli_fetch_object($statement)) {
            $url = "master/legal/create_witness/wtnss_apprvl.php?wtness_type=pending";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $fetch->status;
            $stage_no = $fetch->stage_no;
            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $table = "leg_crt_wtnss_history_dtls";
            $fieldname = "crt_wtnss_id";
            $refid = $fetch->id;
            $refcolmn = "check_status";
            $getfield = "remarks";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $approver_array = array();
            $project_id = $subproj_id = '';
            $request_amount = '';
            $dtlsapprovercol = "created_by";
            $tblid = "id";
            $hstg_nm = "stage_no";
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            $approver_array[] = $employeeid;

            if (strpos($employeeid, ',') !== false) {
                $approverarray = array_map('trim', explode(',', $employeeid));
            } else {
                $approverarray = array(trim($employeeid));
            }
            if (in_array($sessionid, $approverarray)) {
                //for status...
                if ($stat == 0) {
                    $status = 'Request Raised';
                } else {
                    $getfield = "remarks";
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                }
                //for stage...
                if ($stat == '0' || $stat == '2') {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $hstg_nm);
                } else {
                    $data = statuswithother($con, 'leg_crt_wtnss_history_dtls', 'crt_wtnss_id', '"' . $refid . '"', $stat, 'created_by', 'check_status');
                }

                // Date and other fields formatting
                $case_no = !empty($fetch->case_no) ? $fetch->case_no : 'Not Available';
                $case_id = !empty($fetch->case_id) ? $fetch->case_id : 'Not Available';
                $case_type = !empty($fetch->case_type) ? $fetch->case_type : 'Not Available';
                $sname = !empty($fetch->sname) ? $fetch->sname : 'Not Available';
                $court_name = !empty($fetch->court_name) ? $fetch->court_name : 'Not Available';
                $party_name = !empty($fetch->party_name) ? $fetch->party_name : 'Not Available';
                $lawyer_name = !empty($fetch->lawyer_name) ? $fetch->lawyer_name : 'Not Available';
                $regd_date = !empty($fetch->regd_date) ? $fetch->regd_date : 'Not Available';
                $raiser = !empty($fetch->raiser) ? $fetch->raiser : 'Not Available';
                $dts = !empty($dts) ? $dts : 'Not Available';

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

                $action_html_all = '<a href="../master/legal/create_witness/view_wtnss_apprvl.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
                // Conditionally set the edit link
                $all_dta_arr[] = array(
                    "slno" => $i,
                    "case_no" => $case_no,
                    "case_id" => $case_id,
                    "case_type" => $case_type,
                    "sname" => $sname,
                    "court_name" => $court_name,
                    "party_name" => $party_name,
                    "lawyer_name" => $lawyer_name,
                    "regd_date" => $regd_date,
                    "raiser" => $raiser,
                    "dts" => $dts,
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
            $output .= '<td class="text-center">' . $allData['case_no'] . '</td>';
            $output .= '<td class="text-center">' . $allData['case_id'] . '</td>';
            $output .= '<td class="text-center">' . $allData['case_type'] . '</td>';
            $output .= '<td class="text-center">' . $allData['sname'] . '</td>';
            $output .= '<td class="text-center">' . $allData['court_name'] . '</td>';
            $output .= '<td class="text-center">' . $allData['party_name'] . '</td>';
            $output .= '<td class="text-center">' . $allData['lawyer_name'] . '</td>';
            $output .= '<td class="text-center">' . $allData['regd_date'] . '</td>';
            $output .= '<td class="text-center">' . $allData['raiser'] . '</td>';
            $output .= '<td class="text-center">' . $allData['dts'] . '</td>';
            $output .= '<td class="text-center">' . $allData['status'] . '</td>';
            $output .= '<td class="text-center">' . $allData['stage_no'] . '</td>';
            $output .= '<td class="text-center">' . $allData['action_html_all'] . '</td>';
            $output .= '</tr>';
            //}
            //$ke++;
            $irrr++;
        }
        if (count($all_dta_arr) == '') {
            $output .= '<tr align="center"><td colspan="15" ><b style="color:red;">"No data found"</b></td></tr>';
        }
    } else {
        $output .= '<tr align="center"><td colspan="15" ><b style="color:red;">"No data found"</b></td></tr>';
    }
} else {
    if ($total_data > 0) {
        $i = $start + 1;
        $sl = 0;
        while ($fetch = mysqli_fetch_object($statement)) {
            $url = "master/legal/create_witness/wtnss_apprvl.php?wtness_type=pending";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $fetch->status;
            $stage_no = $fetch->stage_no;
            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $table = "leg_crt_wtnss_history_dtls";
            $fieldname = "crt_wtnss_id";
            $refid = $fetch->id;
            $refcolmn = "check_status";
            $getfield = "remarks";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $approver_array = array();
            $project_id = $subproj_id = '';
            $request_amount = '';
            $dtlsapprovercol = "created_by";
            $tblid = "id";
            $hstg_nm = "stage_no";
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            $approver_array[] = $employeeid;

            // Status determination
            $status = ($stat == '0') ? 'Raised' : getstatus($con, $table, $fieldname, '"' . $refid . '"', $getfield, $refcolmn);

            //for stage...
            if ($stat == '0' || $stat == '2') {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $hstg_nm);
            } else {
                $data = statuswithother($con, 'leg_crt_wtnss_history_dtls', 'crt_wtnss_id', '"' . $refid . '"', $stat, 'created_by', 'check_status');
            }

            // Date and other fields formatting
            $case_no = !empty($fetch->case_no) ? $fetch->case_no : 'Not Available';
            $case_id = !empty($fetch->case_id) ? $fetch->case_id : 'Not Available';
            $case_type = !empty($fetch->case_type) ? $fetch->case_type : 'Not Available';
            $sname = !empty($fetch->sname) ? $fetch->sname : 'Not Available';
            $court_name = !empty($fetch->court_name) ? $fetch->court_name : 'Not Available';
            $party_name = !empty($fetch->party_name) ? $fetch->party_name : 'Not Available';
            $lawyer_name = !empty($fetch->lawyer_name) ? $fetch->lawyer_name : 'Not Available';
            $regd_date = !empty($fetch->regd_date) ? $fetch->regd_date : 'Not Available';
            $raiser = !empty($fetch->raiser) ? $fetch->raiser : 'Not Available';
            $dts = !empty($dts) ? $dts : 'Not Available';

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
            $output .= '<td class="text-center">' . (!empty($fetch->case_no) ? $fetch->case_no : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->case_id) ? $fetch->case_id : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->case_type) ? $fetch->case_type : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->sname) ? $fetch->sname : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->court_name) ? $fetch->court_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->party_name) ? $fetch->party_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->lawyer_name) ? $fetch->lawyer_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->regd_date) ? $fetch->regd_date : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->raiser) ? $fetch->raiser : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>';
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
            $output .= '<td class="text-center"><font color="' . $stg_cl . '">' . $data . '</font></td>';
            $output .= '<td class="text-center">';
            $output .= '<a href="../master/legal/create_witness/view_wtnss_apprvl.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
            $output .= '</td></tr>';
            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="15" ><b style="color:red;">"No data found"</b></td></tr>';
    }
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
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
