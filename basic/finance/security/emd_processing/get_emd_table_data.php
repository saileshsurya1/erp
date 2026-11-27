<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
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
$emd_type = $_POST['emd_type'];
if ($emd_type == '' && $pageName == 'mngemd') {
	$emd_type = 'pending_tab';
}
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement2 = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);

// $total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";
if ($emd_type == "pending") {
	if ($total_data > 0) {
		$i = $start + 1;
		$sl = 0;
		$dtaAry = array();

		while ($fetch = mysqli_fetch_object($statement)) {
			$url = "finance/security/emd_processing/allemd.php";
			$menuid = getMenuById($con, $url);
			$sessionid = $_SESSION['ERP_SESS_ID'];
			$stat = $fetch->status;
			$stage_no = $fetch->stage_no;
			$dt1 = $fetch->emdd_dt;
			$datefomat = getdateformat($con); //D-M-Y
			$dts = date($datefomat, strtotime($dt1));

			$dt2 = $fetch->emdpreprd_dt;
			$datefomat = getdateformat($con); //D-M-Y
			$dts2 = date($datefomat, strtotime($dt2));

			$table = "fin_emd_enquiry_msgs";
			$fieldname = "emd_id";
			$refid = $fetch->id;
			$refcolmn = "check_status";
			$getfield = "remarks";
			$empid = $fetch->created_by;
			$deptid = getdeptid($con, $empid);
			$approver_array = array();
			$project_id = $subproj_id = '';
			$request_amount = $fetch->emd_amnt;
			$employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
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
				//for stage...
				if ($stat == '0' || $stat == '2') {
					$data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
				} else {
					$data = statuswithother($con, 'fin_emd_enquiry_msgs', 'emd_id', '"' . $refid . '"', $stat, 'created_by');
				}

				// Date and other fields formatting
				$EMD_id = !empty($fetch->id) ? "EMD" . $fetch->id : 'Not Available';
				$orgnstion = !empty($fetch->orgn) ? $fetch->orgn : 'Not Available';
				$emdd_dt = !empty($dts) ? $dts : 'Not Available';
				$emdpreprd_dt = !empty($dts2) ? $dts2 : 'Not Available';
				$emd_amnt = !empty($fetch->emd_amnt) ? $fetch->emd_amnt : 'Not Available';
				$emd_tender_no = !empty($fetch->tndrnm) ? $fetch->tndrnm : 'Not Available';
				$state_emd = !empty($fetch->stte) ? $fetch->stte : 'Not Available';
				$created_by = !empty($fetch->raiser) ? $fetch->raiser : 'Not Available';
				$dept_emd = !empty($fetch->dptmnt) ? $fetch->dptmnt : 'Not Available';
				$created_on = !empty($fetch->created_on) ? date('d-m-Y h:i:s', strtotime($fetch->created_on)) : 'Not Available';
				$dept_name = !empty($fetch->dept_name) ? $fetch->dept_name : 'Not Available';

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

				$action_html_all = '<a href="viewemd.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
				// Conditionally set the edit link
				if (($fetch->status == '0' || $fetch->status == '3') && $fetch->created_by == $sessionid) {
					$action_html_all = '<a href="edit_emd.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>' . $action_html_all;
				}
				$all_dta_arr[] = array(
					"slno" => $i,
					"id" => $EMD_id,
					"orgnstion" => $orgnstion,
					"emdd_dt" => $dts,
					"emdpreprd_dt" => $emdpreprd_dt,
					"emd_amnt" => $emd_amnt,
					"state_emd" => $state_emd,
					"emd_tender_no" => $emd_tender_no,
					"created_by" => $created_by,
					"dept_name" => $dept_emd,
					//"created_on" => $created_on,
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
			$output .= '<td class="text-center">' . $allData['id'] . '</td>';
			$output .= '<td class="text-center">' . $allData['orgnstion'] . '</td>';
			$output .= '<td class="text-center">' . $allData['emdpreprd_dt'] . '</td>';
			$output .= '<td class="text-center">' . $allData['emdd_dt'] . '</td>';
			$output .= '<td class="text-center">' . $allData['emd_amnt'] . '</td>';
			$output .= '<td class="text-center">' . $allData['emd_tender_no'] . '</td>';
			$output .= '<td class="text-center">' . $allData['state_emd'] . '</td>';
			$output .= '<td class="text-center">' . $allData['created_by'] . '</td>';
			$output .= '<td class="text-center">' . $allData['dept_name'] . '</td>';
			$output .= '<td class="text-center">' . $allData['status'] . '</td>';

			$output .= '<td class="text-center">' . $allData['stage_no'] . '</td>';
			$output .= '<td class="text-center">' . $allData['action_html_all'] . '</td>';
			$output .= '</tr>';
			//}
			//$ke++;
			$irrr++;
		}
		if (count($all_dta_arr) == '') {
			$output .= '<tr align="center"><td colspan="13" ><b style="color:red;">"No data found"</b></td></tr>';
		}
	} else {
		$output .= '<tr align="center"><td colspan="13" ><b style="color:red;">"No data found"</b></td></tr>';
	}
} else {
	if ($total_data > 0) {
		$url = "finance/security/emd_processing/allemd.php";
		$i = $start + 1;
		$sl = 0;

		//------------- rani 24-09-2026
		$histrytable   = "fin_emd_enquiry_msgs";
		$history_stage = "stage_no";
		$maxStage      = getmaxStage($con,$histrytable,$history_stage);
		//--------------- rani 24-09-2026
		
		while ($fetch = mysqli_fetch_object($statement2)) {
			$menuid = getMenuById($con, $url);
			$sessionid = $_SESSION['ERP_SESS_ID'];
			$stat = $fetch->status;
			$stage_no = $fetch->stage_no;
			$table = "fin_emd_enquiry_msgs";
			$fieldname = "emd_id";
			$refid = $fetch->id;
			$refcolmn = "check_status";
			$getfield = "remarks";
			$empid = $fetch->created_by;
			$deptid = getdeptid($con, $empid);
			$approver_array = array();
			$project_id = $subproj_id = '';
			$request_amount = $fetch->emd_amnt;
			$employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
			$approver_array[] = $employeeid;

			// add by rani 24-09-2026
			$stageColumnHistory = 'stage_no';
			$dtlsapprovercol = "created_by"; // end

			// Status determination
			$status = ($stat == '0') ? 'Raised' : getstatus($con, $table, $fieldname, '"' . $refid . '"', $getfield, $refcolmn);

			// Stage determination
			$data = ($stat == '0' || $stat == '2') ?
				payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid) :
				statuswithother($con, 'fin_emd_enquiry_msgs', 'emd_id', '"' . $refid . '"', $stat, 'created_by');

			// Date and other fields formatting
			$EMD_id = !empty($fetch->id) ? "EMD" . $fetch->id : 'Not Available';
			$orgnstion = !empty($fetch->orgn) ? $fetch->orgn : 'Not Available';
			$dts = date('d-m-Y', strtotime($fetch->emdd_dt));
			$dts2 = date('d-m-Y', strtotime($fetch->emdpreprd_dt));
			$emd_amnt = !empty($fetch->emd_amnt) ? $fetch->emd_amnt : 'Not Available';
			$emd_tender_no = !empty($fetch->tndrnm) ? $fetch->tndrnm : 'Not Available';
			$state_emd = !empty($fetch->stte) ? $fetch->stte : 'Not Available';
			$created_by = !empty($fetch->raiser) ? $fetch->raiser : 'Not Available';
			$dept_emd = !empty($fetch->dptmnt) ? $fetch->dptmnt : 'Not Available';
			$created_on = date('d-m-Y h:i:s', strtotime($fetch->created_on));
			$dept_name = $fetch->dept_name;


			//---------rani 24-09-2026
			$approver_array=getApprover_delay($con, $table, $fieldname, $refcolmn, $stageColumnHistory, $dtlsapprovercol, 'created_on', $refid);
			//---------rani 24-09-2026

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
			$output .= '<td class="text-center">' . (!empty("EMD" . $fetch->id) ? "EMD" . $fetch->id : 'Not Available') . '</td>';
			$output .= '<td class="text-center">' . (!empty($fetch->orgn) ? $fetch->orgn : 'Not Available') . '</td>';
			$output .= '<td class="text-center">' . (!empty($dts) ? $dts2 : 'Not Available') . '</td>';
			$output .= '<td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>';
			$output .= '<td class="text-center">' . (!empty($fetch->emd_amnt) ? $fetch->emd_amnt : 'Not Available') . '</td>';
			$output .= '<td class="text-center">' . (!empty($fetch->tndrnm) ? $fetch->tndrnm : 'Not Available') . '</td>';
			$output .= '<td class="text-center">' . (!empty($fetch->stte) ? $fetch->stte : 'Not Available') . '</td>';
			$output .= '<td class="text-center">' . (!empty($fetch->raiser) ? $fetch->raiser : 'Not Available') . '</td>';
			$output .= '<td class="text-center">' . (!empty($fetch->dptmnt) ? $fetch->dptmnt : 'Not Available') . '</td>';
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
			$output .= '<td class="text-center"><font color="' . $stg_cl . '">' . $data . '</font></td>' . getApprover_delay_dynamic_td($approver_array, $maxStage).''; // rani 24-09-2026
			$output .= '<td class="text-center">';
			if (($fetch->status == '0' || $fetch->status == '3') && $fetch->created_by == $sessionid) {
				$output .= '<a href="edit_emd.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>';
			}
			$output .= '<a href="viewemd.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
			$output .= '</td></tr>';
			$i++;
		}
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
