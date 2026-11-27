<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');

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
$vendr_type = $_POST['vendr_type'];
$pcount = $_POST['pcount'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['vendr_type'] = $vendr_type;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
if ($pageName == "mng_crdtr_vendor") {
    $url = "master/creditor/mngcreditor.php";
    $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
        $i = $start + 1;
        // santosh new modification
        $maxStage = getmaxStage($con, "prj_creditor_history_details", "stage_no");
        // end santosh
        while ($fetch = mysqli_fetch_object($statement)) {
            $stat = $fetch->vendor_status;
            $stage_no = $fetch->stage_no;
            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $table = "prj_creditor_history_details";
            $fieldname = "parent_id";
            $refid = $fetch->id;
            $refcolmn = "act_status";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);

            $statuscol = 'act_status';
            $stage_nm = 'stage_no';
            $getfield_id = 'created_by';
            $orgn_id = '';
            $group_id_nm = '';
            $group_id = '';
            $maintable = '';
            $maintable_status = '';
            $maintable_stage = '';

            // $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $sub_prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, '');


            $approver_array = [];

            $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);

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
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $group_id, $maintable, $maintable_status, $maintable_stage);

                $color1 = 'color:Red';
            } else {
                $data = statuswithother($con, 'prj_creditor_history_details', 'parent_id', $fetch->id, $stat, 'created_by');
                $color1 = 'color:Green';
            }

            // santosh new modification
            $approver_delay_array = getApprover_delay($con, $table, $fieldname, $statuscol, $stage_nm, $getfield_id, 'created_at', $refid);
            // end

            if ($vendr_type == 'pending') {
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values)) {
                    $output .= '<tr>';
                    $output .= '
				<td class="text-center">' . $i . '</td>
                <td class="text-center">ErpVen_' . $fetch->id . '</td>';
                    $output .=
                        '<td class="text-center">' . (!empty($fetch->contact_name) ? $fetch->contact_name : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->vendor_name) ? $fetch->vendor_name : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->subtypenm) ? $fetch->subtypenm : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->vendor_contact) ? $fetch->vendor_contact : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->gsttreat) ? $fetch->gsttreat : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($fetch->tin_no) ? $fetch->tin_no : 'Not Available') . '</td>
                <td class="text-center">' . (!empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($fetch->login_id) ? $fetch->login_id : 'Not Available') . '</td>';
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
                    $output .= '<td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
                    $output .= getApprover_delay_dynamic_td($approver_delay_array, $maxStage);
                    $output .= '<td class="text-center">';
                    if (($fetch->vendor_status == '0' || $fetch->vendor_status == '3') && $fetch->created_by == $sessionid) {
                        $output .= '<a href="update_vendor.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa fa-pencil"></i> <b>Edit</b></a>';
                    }
                    $output .= '<a href="view_crdtr_vendor.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';
                    if ($fetch->vendor_status == 1) {
                        if (empty($fetch->login_id) && empty($fetch->login_pass)) {
                            $output .= '<a href="update_login_status.php?id=' . $fetch->id . '&action=generate" class="btn btn-xs mb-1 mr-3" style="background-color: #ff5722; color: white;"><i class="fa fa-pencil"></i> <b>Generate Login/Password</b></a>';
                        } else if (!empty($fetch->login_id) && !empty($fetch->login_pass) && $fetch->login_stat == '0') {
                            $output .= '<a href="update_login_status.php?id=' . $fetch->id . '&action=enable" class="btn btn-primary btn-xs mb-1 mr-3"><i class="fa fa-pencil"></i> <b>Enable Login</b></a>';
                            $output .= '<a href="update_login_status.php?id=' . $fetch->id . '&action=reset" class="btn btn-info btn-xs mb-1 mr-3"><i class="fa fa-key"></i> <b>Reset Password</b></a>';
                        } else if (!empty($fetch->login_id) && !empty($fetch->login_pass) && $fetch->login_stat == '1') {
                            $output .= '<a href="update_login_status.php?id=' . $fetch->id . '&action=disable" class="btn btn-danger btn-xs mb-1 mr-3"><i class="fa fa-pencil"></i> <b>Disable Login</b></a>';
                            $output .= '<a href="update_login_status.php?id=' . $fetch->id . '&action=reset" class="btn btn-info btn-xs mb-1 mr-3"><i class="fa fa-key"></i> <b>Reset Password</b></a>';
                        }
                    }


                    $output .= '</td></tr>';
                    $i++;
                }
            } else {
                $output .= '<tr>';
                $output .= '
				<td class="text-center">' . $i . '</td>
                <td class="text-center">ErpVen_' . $fetch->id . '</td>';
                $output .=
                    '<td class="text-center">' . (!empty($fetch->contact_name) ? $fetch->contact_name : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->vendor_name) ? $fetch->vendor_name : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->subtypenm) ? $fetch->subtypenm : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->vendor_contact) ? $fetch->vendor_contact : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->gsttreat) ? $fetch->gsttreat : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($fetch->tin_no) ? $fetch->tin_no : 'Not Available') . '</td>
                <td class="text-center">' . (!empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($fetch->login_id) ? $fetch->login_id : 'Not Available') . '</td>';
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
                $output .= '<td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
                $output .= getApprover_delay_dynamic_td($approver_delay_array, $maxStage);
                $output .= '<td class="text-center">';
                if (($fetch->vendor_status == '0' || $fetch->vendor_status == '3') && $fetch->created_by == $sessionid) {
                    $output .= '<a href="update_vendor.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa fa-pencil"></i> <b>Edit</b></a>';
                }
                $output .= '<a href="view_crdtr_vendor.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';

                if ($fetch->vendor_status == 1) {
                    if (empty($fetch->login_id) && empty($fetch->login_pass)) {
                        $output .= '<a href="update_login_status.php?id=' . $fetch->id . '&action=generate" class="btn btn-xs mb-1 mr-3" style="background-color: #ff5722; color: white;"><i class="fa fa-pencil"></i> <b>Generate Login/Password</b></a>';
                    } else if (!empty($fetch->login_id) && !empty($fetch->login_pass) && $fetch->login_stat == '0') {
                        $output .= '<a href="update_login_status.php?id=' . $fetch->id . '&action=enable" class="btn btn-primary btn-xs mb-1 mr-3"><i class="fa fa-pencil"></i> <b>Enable Login</b></a>';
                        $output .= '<a href="update_login_status.php?id=' . $fetch->id . '&action=reset" class="btn btn-info btn-xs mb-1 mr-3"><i class="fa fa-key"></i> <b>Reset Password</b></a>';
                    } else if (!empty($fetch->login_id) && !empty($fetch->login_pass) && $fetch->login_stat == '1') {
                        $output .= '<a href="update_login_status.php?id=' . $fetch->id . '&action=disable" class="btn btn-danger btn-xs mb-1 mr-3"><i class="fa fa-pencil"></i> <b>Disable Login</b></a>';
                        $output .= '<a href="update_login_status.php?id=' . $fetch->id . '&action=reset" class="btn btn-info btn-xs mb-1 mr-3"><i class="fa fa-key"></i> <b>Reset Password</b></a>';
                    }
                }


                $output .= '</td></tr>';
                $i++;
            }
        }
        if ($i == 1 || $i == 0) {
            $output .= '<tr>';
            $output .= '<td class="text-center" colspan="11"><b style="color:red;">No Record Found</b></td>';
            $output .= '</tr>';
        }
    } else {
        $output .= '<tr>';
        $output .= '<td class="text-center" colspan="11"><b style="color:red;">No Record Found</b></td>';
        $output .= '</tr>';
    }
}

//Pagination 
$end = $limit * $page;

if ($vendr_type == 'pending') {

    $end = $limit * $page;
    $string = "Showing " . $start . " to " . $end . " of " . $pcount . " entries";
    $total_data = $pcount;
} else {
    $end = $limit * $page;
    $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";
}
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
