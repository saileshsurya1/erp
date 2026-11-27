<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
error_reporting(E_ALL);

// Display errors on the screen
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$limit = $_POST['limit'];
$page = 1;
if (!empty($_POST['page'])) {
    if ($_POST['page'] > 1) {
        $start = (($_POST['page'] - 1) * $limit);
        $page = $_POST['page'];
    } else {
        $start = 0;
    }
} else if (isset($_SESSION['pgNum'])) {
    if (($_POST['start'] ?? 0) == 0) {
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
$cust_type = $_POST['cust_type'];
$pcount = $_POST['pcount'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['cust_type'] = $cust_type;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
if ($pageName == "mngcustomer") {
    $url = "master_fin/customer/mngcustomer.php";
    $menuid = getMenuById($con, $url);
    if ($total_data > 0) {
        $i = $start + 1;
        // santosh new modification
        $maxStage = getmaxStage($con, "fin_customers_history_details", "stage_no");
        // end santosh
        while ($fetch = mysqli_fetch_object($statement)) {
            $stat = $fetch->cust_status;
            $stage_no = $fetch->stage_no;
            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $table = "fin_customers_history_details";
            $fieldname = "fin_cust_id";
            $refid = $fetch->id;
            $refcolmn = "act_status";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            
            $histry_act_status = "act_status"; //= history table where aproval_status status store
            $stagenocol        = "stage_no"; //- history table stage no
            $histry_apvlid     = "created_by"; //= history table aproval_status by id
            $group_id_nm ="group_id";
            $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
            $group_id    = getDbResult($con, $group_id_nm, $table, $where);
            $approver_array = [];
            
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid,$table,$fieldname,$refid,$histry_act_status,$stagenocol,$histry_apvlid, $orgn_id = '', $group_id_nm , $group_id);
            $approver_array[] = $employeeid;

            // santosh new modification
            $hstg_nm = "stage_no";
            $dtlsapprovercol = "created_by";
            $orgn_id = "";
            $group_id_nm = "";
            $group_id = "";

            if ($stat == 0) {
                $status = 'Request Raised';
                $color = 'color:orange';
            } else {
                $getfield = "remarks";
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                $color = 'color:green';
            }
            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refcolmn, $dtlsapprovercol, 'id', $refid, $hstg_nm, $orgn_id, $group_id_nm, $group_id, 'fin_customers', 'cust_status', 'stage_no');
                $color1 = 'color:Red';
            } else {
                $data = statuswithother($con, 'fin_customers_history_details', 'fin_cust_id', $fetch->id, $stat, 'created_by');
                $color1 = 'color:Green';
            }

            //- lead status link

            $get_leadStat = mysqli_query($con, "SELECT `contact` FROM `customer_login` WHERE `contact`='$fetch->workph'");
            //$get_leadStat = mysqli_query($con, "SELECT `owner_cont_no` AS `contact` FROM `rtl_add_retailer` WHERE `owner_cont_no`='$fetch->workph'");
            $lead_cunt = mysqli_num_rows($get_leadStat);

            if ($fetch->cust_status == 1) {
                if ($lead_cunt > 0) {
                    $leadBTN = "<b style='color:green;'>Linked</b>";
                } else {
                    //$leadBTN = '<a href="dd_crm_customer_access.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Link to lead</a>';
                    $leadBTN = '
                    <div class="modal fade" id="firmModal" tabindex="-1" role="dialog">
                      <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title">Select Firm Type</h5>
                            <button type="button" class="close" onclick="closeModal()">
                              <span>&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <select id="popup_firm_type" class="form-control">
                              <option value="">Select Type</option>
                              <option value="Dealer">Dealer</option>
                              <option value="Distributor">Distributor</option>
                              <option value="cp">Channel Partner</option>
                            </select>
                          </div>
                          <div class="modal-footer">
                            <button class="btn btn-success btn-sm" onclick="submitFirmType()">OK</button>
                            <button class="btn btn-secondary btn-sm" onclick="closeModal()">Cancel</button>
                          </div>
                        </div>
                      </div>
                    </div>';
                    if ($sessionid == 74) {
                        $leadBTN .= '
                        <button class="btn btn-warning btn-xs mb-1 mr-3"
                            onclick="goToLead(' . $fetch->id . ')">
                            <i class="fa-solid fa-pen-to-square"></i> Link to lead
                        </button>';
                    }
                    //$leadBTN = '<a href="dd_crm_customer_access.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3" onclick="return confirm(\'Are you sure you want to log in?\')"><i class="fa-solid fa-pen-to-square"></i> Link to lead</a>';
                }
            } else {
                $leadBTN = "<b style='color:green;'>Not Yet Approved</b>";
            }

            // santosh new modification
            $approver_delay_array = getApprover_delay($con, $table, $fieldname, $refcolmn, $hstg_nm, $dtlsapprovercol, 'created_at', $refid);
            // end

            if ($cust_type == 'pending') {
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values)) {
                    $output .= '<tr>';
                    $output .= '<td class="text-center">' . $i . '</td>';
                    $output .= '<td class="text-center">ERPCUS_' . $refid . '</td>';
                    $output .=
                        '<td class="text-center">' . (!empty($fetch->prmcontnm) ? $fetch->prmcontnm : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->companynm) ? $fetch->companynm : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->subtypenm) ? $fetch->subtypenm : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->workph) ? $fetch->workph : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->gsttreat) ? $fetch->gsttreat : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($fetch->gstin) ? $fetch->gstin : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($fetch->raiser) ? $fetch->raiser : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>
                <td class="text-center">' . $leadBTN . '</td>';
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
                    // santosh new modification
                    $output .= getApprover_delay_dynamic_td($approver_delay_array, $maxStage);
                    // end santosh
                    $output .= '<td class="text-center">';
                    if (($fetch->cust_status == '0' || $fetch->cust_status == '3') && $fetch->created_by == $sessionid) {
                        $output .= '<a href="edit_customer.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>';
                    }
                    $output .= '<a href="vwcustomer.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
                    $output .= '</td></tr>';
                    $i++;
                }
            } else {
                $output .= '<tr>';
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td class="text-center">ERPCUS_' . $refid . '</td>';
                $output .=
                    '<td class="text-center">' . (!empty($fetch->prmcontnm) ? $fetch->prmcontnm : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->companynm) ? $fetch->companynm : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->subtypenm) ? $fetch->subtypenm : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->workph) ? $fetch->workph : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($fetch->gsttreat) ? $fetch->gsttreat : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($fetch->gstin) ? $fetch->gstin : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($fetch->raiser) ? $fetch->raiser : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>
                <td class="text-center">' . $leadBTN . '</td>';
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
                // santosh new modification
                $output .= getApprover_delay_dynamic_td($approver_delay_array, $maxStage);
                // end santosh
                $output .= '<td class="text-center">';
                if (($fetch->cust_status == '0' || $fetch->cust_status == '3') && $fetch->created_by == $sessionid) {
                    $output .= '<a href="edit_customer.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>';
                }

                $output .= '<a href="vwcustomer.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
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

if ($cust_type == 'pending') {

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
$page_array = [];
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
