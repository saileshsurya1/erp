<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
$session_id = $_SESSION['ERP_SESS_ID'];
?>
<?php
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
$pgNum = $_POST['pgNum'];
$query = $_POST['query'];
$pageName = $_POST['pageName'];

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

$statement = mysqli_query($con, $query);

$total_data = mysqli_num_rows($statement);

$total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";

$tab = $_POST['tab'];
if ($tab == "pending" || $tab == '') {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $org = $fetch->organisation;
            $prj = $fetch->pname;
            $sub_prj = $fetch->spname;
            $type_head = $fetch->subtypenm;
            if ($fetch->seltypname == -1) {
                $headname = "N/A";
            } else if ($fetch->supplier_name != '') {
                $headname = $fetch->supplier_name;
            } else if ($fetch->vendor_name != '') {
                $headname = $fetch->vendor_name;
            } else if ($fetch->transport_name != '') {
                $headname = $fetch->transport_name;
            } else if ($fetch->fullname != '') {
                $headname = $fetch->fullname;
            } else if ($fetch->companynm != '') {
                $headname = $fetch->companynm;
            } else if ($fetch->gstslab != '') {
                $headname = $fetch->gstslab . " ($fetch->iotyp)";
            }
            $amt_type = $fetch->amt_type;
            $created_by = $fetch->fullname;
            $bal_date = date(getdateformat($con), strtotime($fetch->opnbal_date));
            $created_on = date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on));

            $table = 'fin_opening_balance_history';
            $fieldname = 'parent_id';
            $refid = $fetch->id;
            $getfield = "remark";
            $statuscol = 'status';
            /* function to get status */
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

            $url = "master_fin/manage_opening_balance/mngopenbal.php";
            $menuid = getMenuById($con, $url);
            $stage_no = $fetch->stage_no;
            $stat = $fetch->apv_status;
            $project_id = $fetch->prj_name;
            $subproj_id = $fetch->sprj_name;
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $request_amount = $fetch->opnbalamt;
            $getfield_id = 'approved_by';
            $tblid = 'id';
            $stage_nm = "stage_no";
            $orgn_id = $fetch->orgnsn;

            if ($stat == 0 || $stat == 2) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id);
            } else {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
            }

            $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);
            $approverarray = [];
            $approver = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $orgn_id);

            if (strpos($approver, ',') !== false) {
                $approverarray = array_map('trim', explode(',', $approver));
            } else {
                $approverarray = array(trim($approver));
            }

            $ColorOptions = [
                '0' => [
                    'style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100',
                    'stage' => 'color:#cf8e09'
                ],
                '6' => [
                    'style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100',
                    'stage' => 'color:#ed063ed6'
                ],
                '3' => [
                    'style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100',
                    'stage' => 'color:#a74402'
                ],
                '1' => [
                    'style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100',
                    'stage' => 'color:#419f0f'
                ]
            ];

            // Default values
            $default = [
                'style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100',
                'stage' => 'color:#696cff'
            ];


            if (in_array($session_id, $approverarray)) {
                $colors = (is_array($ColorOptions) && isset($ColorOptions[$stat])) ? $ColorOptions[$stat] : $default;
                $st_style = $colors['style'];
                $stg_cl = $colors['stage'];

                if ($amt_type == "Debit") {
                    $color = "red";
                } else {
                    $color = "green";
                }

                $mngopenbal_data = array(
                    'org' => $org,
                    'prj' => $prj,
                    'sub_prj' => $sub_prj,
                    'type_head' => $type_head,
                    'head_name' => $headname,
                    'amt_type' => $amt_type,
                    'request_amount' => $request_amount,
                    'bal_date' => $bal_date,
                    'created_by' => $created_by,
                    'created_on' => $created_on,
                    'status' => $status,
                    'data' => $data,
                    'stageremark' => $stageremark,
                    'id' => $refid,
                    'color' => $color,
                    'st_style' => $st_style,
                    'stg_cl' => $stg_cl
                );
                $mngopenbalArray[] = $mngopenbal_data;
            }
        }
        $total_array_count = count($mngopenbalArray);
        $j = ($start + 1);
        for ($i = $start; $i < min($start + $limit, $total_array_count); $i++) {
            $fetchData = $mngopenbalArray[$i];
            $output .= '<tr class="text-center">
                            <td>' . $j . '</td>
                            <td>' . $fetchData['org'] . '</td>
                            <td>' . $fetchData['prj'] . '</td>
                            <td>' . $fetchData['sub_prj'] . '</td>
                            <td>' . $fetchData['type_head'] . '</td>
                            <td>' . $fetchData['head_name'] . '</td>
                            <td><span style="color:' . $fetchData['color'] . ';"><strong>' . $fetchData['amt_type'] . '</strong></span></td>
                            <td>' . $fetchData['request_amount'] . '</td>
                            <td>' . $fetchData['bal_date'] . '</td>
                            <td>' . $fetchData['created_by'] . '</td>
                            <td>' . $fetchData['created_on'] . '</td>
                            <td><span class="badgepending" style="' . $fetchData['st_style'] . '">' . $fetchData['status'] . '</td>
                            <td><span style="' . $fetchData['stg_cl'] . '">' . $fetchData['data'] . '</td>
                            <td><span style="color:red;">' . $fetchData['stageremark'] . '</td>
                            <td><a href="view_mngopenbal.php?id=' . $fetchData['id'] . '&pageName=' . $pageName . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</a></td>
                        </tr>';
            $j++;
        }
        if ($total_array_count == '') {
            $noRes = "No Records Found";
            $output .= '<tr>';

            $output .= '<td class="text-center" colspan="15" style="color: #ff0000;">' . $noRes . '</td>
          
                      </tr>';
        }
    } else {
        $noRes = "No Records Found";
        $output .= '<tr>';

        $output .= '<td class="text-center" colspan="15" style="color: #ff0000;">' . $noRes . '</td>
          
                      </tr>';
    }
} else if ($tab == "hold" || $tab == 'recheck') {
    if ($total_data > 0) {
        $statement = mysqli_query($con, $filter_query);
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            if ($fetch->seltypname == -1) {
                $headname = "N/A";
            } else if ($fetch->supplier_name != '') {
                $headname = $fetch->supplier_name;
            } else if ($fetch->vendor_name != '') {
                $headname = $fetch->vendor_name;
            } else if ($fetch->transport_name != '') {
                $headname = $fetch->transport_name;
            } else if ($fetch->fullname != '') {
                $headname = $fetch->fullname;
            } else if ($fetch->companynm != '') {
                $headname = $fetch->companynm;
            } else if ($fetch->gstslab != '') {
                $headname = $fetch->gstslab . " ($fetch->iotyp)";
            }
            $bal_date = date(getdateformat($con), strtotime($fetch->opnbal_date));
            $created_on = date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on));

            if ($fetch->amt_type == "Debit") {
                $color = "red";
            } else {
                $color = "green";
            }

            $table = 'fin_opening_balance_history';
            $fieldname = 'parent_id';
            $refid = $fetch->id;
            $getfield = "remark";
            $statuscol = 'status';
            /* function to get status */
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

            $url = "master_fin/manage_opening_balance/mngopenbal.php";
            $menuid = getMenuById($con, $url);
            $stage_no = $fetch->stage_no;
            $stat = $fetch->apv_status;
            $project_id = $fetch->prj_name;
            $subproj_id = $fetch->sprj_name;
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $request_amount = $fetch->opnbalamt;
            $getfield_id = 'approved_by';
            $tblid = 'id';
            $stage_nm = "stage_no";
            $orgn_id = $fetch->orgnsn;

            if ($stat == 0 || $stat == 2) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id);
            } else {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
            }

            $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

            $ColorOptions = [
                '0' => [
                    'style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100',
                    'stage' => 'color:#cf8e09'
                ],
                '6' => [
                    'style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100',
                    'stage' => 'color:#ed063ed6'
                ],
                '3' => [
                    'style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100',
                    'stage' => 'color:#a74402'
                ],
                '1' => [
                    'style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100',
                    'stage' => 'color:#419f0f'
                ]
            ];

            // Default values
            $default = [
                'style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100',
                'stage' => 'color:#696cff'
            ];

            $colors = (is_array($ColorOptions) && isset($ColorOptions[$stat])) ? $ColorOptions[$stat] : $default;
            $st_style = $colors['style'];
            $stg_cl = $colors['stage'];

            $output .= '<tr class="text-center">';
            $output .= '<td>' . $i . '</td><td>' . $fetch->organisation . '</td><td>' . $fetch->pname . '</td>
                                        <td>' . $fetch->spname . '</td><td>' . $fetch->subtypenm . '</td><td>' . $headname . '</td><td><span style="color:' . $color . ';"><strong>' . $fetch->amt_type . '</strong></span></td><td>' . $fetch->opnbalamt  . '</td><td>' . $bal_date . '</td><td>' . $fetch->fullname . '</td><td>' . $created_on . '</td><td><span class="badgepending" style="' . $st_style . '">' . $status . '</span></td><td><span style="' . $stg_cl . '">' . $data . '</span></td><td><span style="color:red;">' . $stageremark . '</span></td><td><a href="view_mngopenbal.php?id=' . $refid . '&pageName=' . $pageName . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</a></td>';
            $output .= '</tr>';
            $i++;
        }
    } else {
        $noRes = "No Records Found";
        $output .= '<tr>';

        $output .= '<td class="text-center" colspan="15" style="color: #ff0000;">' . $noRes . '</td>
          
                      </tr>';
    }
}

//Pagination
$end = $limit * $page;

if (isset($total_array_count)) {
    $total_data = $total_array_count;
    $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";
} else {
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
$response["testOuput"] = count($mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>