<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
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
$penalty_type = $_POST['penalty_type'];
if ($penalty_type == '' && $pageName == 'penalty') {
	$penalty_type = 'pending_tab';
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
if ($penalty_type == "pending_tab") {
	if ($total_data > 0) {
		$i = $start + 1;
		$sl = 0;
		$dtaAry = array();
		while ($fetch = mysqli_fetch_object($statement)) {
			$url = "penalty/approve_penalty.php?penalty_type=pending";
			$menuid = getMenuById($con, $url);
			$sessionid = $_SESSION['ERP_SESS_ID'];
			$stat = $fetch->status;
			$stage_no = $fetch->stage_no;
			$dt = $fetch->created_on;
			$datefomat = getdateformat($con); //D-M-Y
			$dts = date($datefomat, strtotime($dt));
			$dt1 = $fetch->last_date_of_wave_off;
			$datefomat = getdateformat($con); //D-M-Y
			$dtl = date($datefomat, strtotime($dt1));
			$table = "prj_penalty_history_dtls";
			$fieldname = "penalty_id";
			$refid = $fetch->mainId;
			$refcolmn = "check_status";
			$empid = $fetch->created_by;
			$deptid = getdeptid($con, $empid);
			$getfield = "remarks";
			$project_id = '';
			$subproj_id = '';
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
				if ($stat == '0') {
					$status = 'Raised';
				} else {
					$status = getstatus($con, $table, $fieldname, '"' . $refid . '"', $getfield, $refcolmn);
				}
				//for stage...
				if ($stat == 0 || $stat == 2) {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $hstg_nm);
                    $color1 = 'color:Red';
                } else {
                    $data = statuswithother($con, 'prj_penalty_history_dtls', 'penalty_id', $refid, $stat, 'created_by','check_status');
                    $color1 = 'color:Green';
                }

				if ($fetch->penalty_for == 'creditor') {
                    $partynm = !empty($fetch->prtynm) ? $fetch->prtynm : 'Not Available';
                } elseif ($fetch->penalty_for == 'debtor') {
                    $partynm = !empty($fetch->prtynm) ? $fetch->prtynm : 'Not Available';
                } elseif ($fetch->penalty_for == 'employee') {
                    $partynm = !empty('Employee') ? 'Employee' : 'Not Available';
                }
                if ($fetch->penalty_for == 'creditor') {
                    if (!empty($fetch->prtynm)) {
                        if ($fetch->prtynm == 'MATERIAL SUPPLIER') {
                            $prtyhldrnm = !empty($fetch->supplier_name) ? $fetch->supplier_name : 'Not Available';
                        } elseif ($fetch->prtynm == 'WORK VENDOR') {
                            $prtyhldrnm = !empty($fetch->vendor_name) ? $fetch->vendor_name : 'Not Available';
                        } elseif ($fetch->prtynm == 'TRANSPORTER') {
                            $prtyhldrnm = !empty($fetch->transport_person) ? $fetch->transport_person : 'Not Available';
                        } else {
                            $prtyhldrnm = !empty($fetch->prmcontact) ? $fetch->prmcontact : 'Not Available';
                        }
                    } else {
                        $prtyhldrnm = 'Not Available';
                    }
                } elseif ($fetch->penalty_for == 'debtor') {
                    $prtyhldrnm = !empty($fetch->prmcontnm) ? $fetch->prmcontnm : 'Not Available';
                } else {
                    $prtyhldrnm = !empty($fetch->raiser2) ? $fetch->raiser2 : 'Not Available';
                }
				$mainId = !empty($fetch->mainId) ? $fetch->mainId : 'Not Available';
                $cst_cntr = !empty($fetch->cst_cntr) ? $fetch->cst_cntr : 'Not Available';
                $sbcst_cntr = !empty($fetch->sbcst_cntr) ? $fetch->sbcst_cntr : 'Not Available';
                $bsnss_unit = !empty($fetch->bsnss_unit) ? $fetch->bsnss_unit : 'Not Available';
                $total_pnlty_impse = !empty($fetch->total_pnlty_impse) ? $fetch->total_pnlty_impse : 'Not Available';
                $wvoff_rqst_amnt = !empty($fetch->wvoff_rqst_amnt) ? $fetch->wvoff_rqst_amnt : 'Not Available';
                $lst_date_of_apply = !empty($dtl) ? $dtl : 'Not Available';
                $orgn_nm = !empty($fetch->orgn_nm) ? $fetch->orgn_nm : 'Not Available';
                $fll_nm = !empty($fetch->raiser1) ? $fetch->raiser1 : 'Not Available';
                $created_on = !empty($dts) ? $dts : 'Not Available';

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
				$action_html_all = '<a href="../penalty/view_penalty_approval.php?id=' . $fetch->mainId . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
				
				$all_dta_arr[] = array(
                    "slno" => $i,
                    "partynm" => $partynm,
                    "prtyhldrnm" => $prtyhldrnm,
                    "mainId" => $mainId,
                    "cst_cntr" => $cst_cntr,
                    "sbcst_cntr" => $sbcst_cntr,
                    "bsnss_unit" => $bsnss_unit,
                    "total_pnlty_impse" => $total_pnlty_impse,
                    "wvoff_rqst_amnt" => $wvoff_rqst_amnt,
                    "lst_date_of_apply" => $dtl,
                    "orgn_nm" => $orgn_nm,
                    "fll_nm" => $fll_nm,
                    "created_on" => $dts,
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
            $output .= '<td class="text-center">' . $allData['partynm'] . '</td>';
            $output .= '<td class="text-center">' . $allData['prtyhldrnm'] . '</td>';
            $output .= '<td class="text-center">' . $allData['mainId'] . '</td>';
            $output .= '<td class="text-center">' . $allData['cst_cntr'] . '</td>';
            $output .= '<td class="text-center">' . $allData['sbcst_cntr'] . '</td>';
            $output .= '<td class="text-center">' . $allData['bsnss_unit'] . '</td>';
            $output .= '<td class="text-center">' . $allData['total_pnlty_impse'] . '</td>';
            $output .= '<td class="text-center">' . $allData['wvoff_rqst_amnt'] . '</td>';
            $output .= '<td class="text-center">' . $allData['lst_date_of_apply'] . '</td>';
            $output .= '<td class="text-center">' . $allData['orgn_nm'] . '</td>';
            $output .= '<td class="text-center">' . $allData['fll_nm'] . '</td>';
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
			$output .= '<tr align="center"><td colspan="16" ><b style="color:red;">"No data found"</b></td></tr>';
		}
	} else {
		$output .= '<tr align="center"><td colspan="16" ><b style="color:red;">"No data found"</b></td></tr>';
	}
} else {
	if ($total_data > 0) {
		$url = "penalty/approve_penalty.php?penalty_type=pending";
		$i = $start + 1;
		$sl = 0;
		while ($fetch = mysqli_fetch_object($statement2)) {
			$menuid = getMenuById($con, $url);
			$sessionid = $_SESSION['ERP_SESS_ID'];
			$stat = $fetch->status;
			$stage_no = $fetch->stage_no;
			$dt = $fetch->created_on;
			$datefomat = getdateformat($con); //D-M-Y
			$dts = date($datefomat, strtotime($dt));
			$dt1 = $fetch->last_date_of_wave_off;
			$datefomat = getdateformat($con); //D-M-Y
			$dtl = date($datefomat, strtotime($dt1));
			$table = "prj_penalty_history_dtls";
			$fieldname = "penalty_id";
			$refid = $fetch->mainId;
			$refcolmn = "check_status";
			$empid = $fetch->created_by;
			$deptid = getdeptid($con, $empid);
			$getfield = "remarks";
			$project_id = '';
			$subproj_id = '';
			$request_amount = '';
            $dtlsapprovercol = "created_by";
            $tblid = "id";
            $hstg_nm = "stage_no";
			$employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
			$approver_array[] = $employeeid;

			// Status determination
			$status = ($stat == '0') ? 'Raised' : getstatus($con, $table, $fieldname, '"' . $refid . '"', $getfield, $refcolmn);

			// Stage determination
			if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $hstg_nm);
                $color1 = 'color:Red';
            } else {
                $data = statuswithother($con, 'prj_penalty_history_dtls', 'penalty_id', $refid, $stat, 'created_by','check_status');
                $color1 = 'color:Green';
            }

            // Party Type Handling
            if ($fetch->penalty_for == 'creditor' || $fetch->penalty_for == 'debtor') {
                $output .= '<td class="text-center">' . (!empty($fetch->prtynm) ? $fetch->prtynm : 'Not Available') . '</td>';
            } else {
                $output .= '<td class="text-center">Employee</td>';
            }
			// Party Name Handling
            if ($fetch->penalty_for == 'creditor') {
                if (!empty($fetch->prtynm)) {
                    if ($fetch->prtynm == 'MATERIAL SUPPLIER') {
                        $output .= '<td class="text-center">' . (!empty($fetch->supplier_name) ? $fetch->supplier_name : 'Not Available') . '</td>';
                    } elseif ($fetch->prtynm == 'WORK VENDOR') {
                        $output .= '<td class="text-center">' . (!empty($fetch->vendor_name) ? $fetch->vendor_name : 'Not Available') . '</td>';
                    } elseif ($fetch->prtynm == 'TRANSPORTER') {
                        $output .= '<td class="text-center">' . (!empty($fetch->transport_person) ? $fetch->transport_person : 'Not Available') . '</td>';
                    } else {
                        $output .= '<td class="text-center">' . (!empty($fetch->prmcontact) ? $fetch->prmcontact : 'Not Available') . '</td>';
                    }
                } else {
                    $output .= '<td class="text-center">Not Available</td>';
                }
            } elseif ($fetch->penalty_for == 'debtor') {
                $output .= '<td class="text-center">' . (!empty($fetch->prmcontnm) ? $fetch->prmcontnm : 'Not Available') . '</td>';
            } else {
                $output .= '<td class="text-center">' . (!empty($fetch->raiser2) ? $fetch->raiser2 : 'Not Available') . '</td>';
            }
			$mainId = !empty($fetch->mainId) ? $fetch->mainId : 'Not Available';
            $cst_cntr = !empty($fetch->cst_cntr) ? $fetch->cst_cntr : 'Not Available';
            $sbcst_cntr = !empty($fetch->sbcst_cntr) ? $fetch->sbcst_cntr : 'Not Available';
            $bsnss_unit = !empty($fetch->bsnss_unit) ? $fetch->bsnss_unit : 'Not Available';
            $total_pnlty_impse = !empty($fetch->total_pnlty_impse) ? $fetch->total_pnlty_impse : 'Not Available';
            $wvoff_rqst_amnt = !empty($fetch->wvoff_rqst_amnt) ? $fetch->wvoff_rqst_amnt : 'Not Available';
            $lst_date_of_apply = !empty($dtl) ? $dtl : 'Not Available';
            $orgn_nm = !empty($fetch->orgn_nm) ? $fetch->orgn_nm : 'Not Available';
            $fll_nm = !empty($fetch->raiser1) ? $fetch->raiser1 : 'Not Available';
            $created_on = !empty($dts) ? $dts : 'Not Available';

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
			// Party Type Handling
            if ($fetch->penalty_for == 'creditor' || $fetch->penalty_for == 'debtor') {
                $output .= '<td class="text-center">' . (!empty($fetch->prtynm) ? $fetch->prtynm : 'Not Available') . '</td>';
            } else {
                $output .= '<td class="text-center">Employee</td>';
            }
            // Party Name Handling
            if ($fetch->penalty_for == 'creditor') {
                if (!empty($fetch->prtynm)) {
                    if ($fetch->prtynm == 'MATERIAL SUPPLIER') {
                        $output .= '<td class="text-center">' . (!empty($fetch->supplier_name) ? $fetch->supplier_name : 'Not Available') . '</td>';
                    } elseif ($fetch->prtynm == 'WORK VENDOR') {
                        $output .= '<td class="text-center">' . (!empty($fetch->vendor_name) ? $fetch->vendor_name : 'Not Available') . '</td>';
                    } elseif ($fetch->prtynm == 'TRANSPORTER') {
                        $output .= '<td class="text-center">' . (!empty($fetch->transport_person) ? $fetch->transport_person : 'Not Available') . '</td>';
                    } else {
                        $output .= '<td class="text-center">' . (!empty($fetch->prmcontact) ? $fetch->prmcontact : 'Not Available') . '</td>';
                    }
                } else {
                    $output .= '<td class="text-center">Not Available</td>';
                }
            } elseif ($fetch->penalty_for == 'debtor') {
                $output .= '<td class="text-center">' . (!empty($fetch->prmcontnm) ? $fetch->prmcontnm : 'Not Available') . '</td>';
            } else {
                $output .= '<td class="text-center">' . (!empty($fetch->raiser2) ? $fetch->raiser2 : 'Not Available') . '</td>';
            }
            $output .= '<td class="text-center">' . (!empty($fetch->mainId) ? $fetch->mainId : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->cst_cntr) ? $fetch->cst_cntr : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->sbcst_cntr) ? $fetch->sbcst_cntr : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->bsnss_unit) ? $fetch->bsnss_unit : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->total_pnlty_impse) ? $fetch->total_pnlty_impse : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->wvoff_rqst_amnt) ? $fetch->wvoff_rqst_amnt : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($dtl) ? $dtl : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->orgn_nm) ? $fetch->orgn_nm : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->raiser1) ? $fetch->raiser1 : 'Not Available') . '</td>';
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
			$output .= '<td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
			$output .= '<td class="text-center">';
			$output .= '<a href="../penalty/view_penalty_approval.php?id=' . $fetch->mainId . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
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
