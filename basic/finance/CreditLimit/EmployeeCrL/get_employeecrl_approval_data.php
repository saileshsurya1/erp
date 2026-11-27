<?php
// Get Status Details Santosh 10/07/2025
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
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
} else if (isset($_SESSION['pg_my'])) {
    if ($_POST['start'] == 0) {
        $start = 0;
    } else {
        $start = (($_SESSION['pg_my'] - 1) * $limit);
        $page = $_SESSION['pg_my'];
    }
} else {
    $start = 0;
}
$response = array();
$pgNum = $_POST['pg_my'];
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$totalpendingCount = $_POST['pending_count'];

$_SESSION['pg_my'] = $limit;
$_SESSION['pageName'] = $page;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

$statement = mysqli_query($con, $query);

$total_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";

$tab = $_POST['tab'];
if ($tab == "pending") {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $emp_name        = getAllemployeedetails($con, $fetch->emp_name_spcl);
            $from_date       = !empty($fetch->from_date) ? date("d-m-Y", strtotime($fetch->from_date)) : 'Not Available';
            $to_date         = !empty($fetch->to_date) ? date("d-m-Y", strtotime($fetch->to_date)) : 'Not Available';
            $created_on      = date("d-m-Y H:i:s", strtotime($fetch->created_on));
            $created_by_name = getAllemployeedetails($con, $fetch->created_by);
           $req_no          = !empty($fetch->req_no) ? $fetch->req_no : 'Not Available';

            $table           = 'prj_credit_lmt_empl_approve';
            $fieldname       = 'prjm_id';
            $refid           = $fetch->id;
            $getfield        = "remark";
            $statuscol       = 'status';
            /* function to get status */
            $status          = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

            $url            = "finance/CreditLimit/EmployeeCrL/employeecrlist.php";
            $menuid         = getMenuById($con, $url);
            $stage_no       = $fetch->stage_no;
            $stat           = $fetch->apv_status;
            $empid          = $fetch->created_by;
            $deptid         = getdeptid($con, $empid);
            $request_amount = $fetch->crdt_amt_spcl;
            $getfield_id    = 'approve_by';
            $tblid          = 'id';
            $stage_nm       = "stage_no";

            if ($stat == 0 || $stat == 2) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, '');
            } else {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
            }

            $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

            $approverarray = [];
            $approver = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, '');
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
                $empCrdLmt_data = array(
                    'req_no' => $req_no,
                    'emp_name' => $emp_name,
                    'from_date' => $from_date,
                    'to_date' => $to_date,
                    'amount' => $request_amount,
                    'created_by_name' => $created_by_name,
                    'created_on' => $created_on,
                    'status' => $status,
                    'data' => $data,
                    'stageremark' => $stageremark,
                    'id' => $refid,
                );
                $empCrdLmtArray[] = $empCrdLmt_data;
            }
        }
        $total_array_count = count($empCrdLmtArray);
        $j = ($start + 1);
        for ($i = $start; $i < min($start + $limit, $total_array_count); $i++) {
            $fetchData = $empCrdLmtArray[$i];
            $output .= '<tr class="text-center">
                            <td>' . $j . '</td>
                            <td>' . $fetchData['req_no'] . '</td>
                            <td>' . $fetchData['emp_name'] . '</td>
                            <td>' . $fetchData['from_date'] . '</td>
                            <td>' . $fetchData['to_date'] . '</td>
                            <td>' . $fetchData['amount'] . '</td>
                            <td>' . $fetchData['created_by_name'] . '</td>
                            <td>' . $fetchData['created_on'] . '</td>
                            <td><span class="badgepending" style="' . $st_style . '">' . $fetchData['status'] . '</span></td>
                            <td><span style="' . $stg_cl . '">' . $fetchData['data'] . '</span></td>
                            <td><span style="color:red;">' . $fetchData['stageremark'] . '</span></td>
                            <td><a href="View_emp_credit_limit.php?id=' . $fetchData['id'] . '&pageName=' . $pageName . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</a></td>
                        </tr>';
            $j++;
        }
        if ($total_array_count == '') {
            $noRes = "No Records Found";
            $output .= '<tr>';

            $output .= '<td class="text-center" colspan="12" style="color: #ff0000;">' . $noRes . '</td>
          
                      </tr>';
        }
    } else {
        $noRes = "No Records Found";
        $output .= '<tr>';

        $output .= '<td class="text-center" colspan="15" style="color: #ff0000;">' . $noRes . '</td>
          
                      </tr>';
    }
} else {
    if ($total_data > 0) {
        $statement = mysqli_query($con, $filter_query);
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $unique_id       = $fetch->unique_id;
            $emp_name        = getAllemployeedetails($con, $fetch->emp_name_spcl);
            $from_date       = !empty($fetch->from_date) ? date("d-m-Y", strtotime($fetch->from_date)) : 'Not Available';
            $to_date         = !empty($fetch->to_date) ? date("d-m-Y", strtotime($fetch->to_date)) : 'Not Available';
            $created_on      = date("d-m-Y H:i:s", strtotime($fetch->created_on));
            $created_by_name = getAllemployeedetails($con, $fetch->created_by);
            $req_no          = $fetch->req_no;

            $table           = 'prj_credit_lmt_empl_approve';
            $fieldname       = 'prjm_id';
            $refid           = $fetch->id;
            $getfield        = "remark";
            $statuscol       = 'status';
            /* function to get status */
            $status          = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

            $url             = "finance/CreditLimit/EmployeeCrL/employeecrlist.php";
            $menuid          = getMenuById($con, $url);
            $stage_no        = $fetch->stage_no;
            $stat            = $fetch->apv_status;
            $empid           = $fetch->created_by;
            $deptid          = getdeptid($con, $empid);
            $request_amount  = $fetch->crdt_amt_spcl;
            $getfield_id     = 'approve_by';
            $tblid           = 'id';
            $stage_nm        = "stage_no";

            if ($stat == 0 || $stat == 2) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, '');
            } else {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
            }

            $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

            // Status and Stage color 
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

            $output .= '<tr class="text-center">
                        <td>' . $i . '</td>
                        <td>' . $req_no . '</td>
                        <td>' . $emp_name . '</td>
                        <td>' . $from_date . '</td>
                        <td>' . $to_date . '</td>
                        <td>' . $request_amount . '</td>
                        <td>' . $created_by_name . '</td>
                        <td>' . $created_on . '</td>
                        <td><span class="badgepending" style="' . $st_style . '">' . $status . '</span></td>
                        <td><span style="' . $stg_cl . '">' . $data . '</span></td>
                        <td><span style="color:red;">' . $stageremark . '</span></td>
                        <td><a href="View_emp_credit_limit.php?id=' . $refid . '&pageName=' . $pageName . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</a>';
            $output .= '</td></tr>';
            $i++;
        }
    } else {
        $noRes = "No Records Found";
        $output .= '<tr>';
        $output .= '<td class="text-center" colspan="12" style="color: #ff0000;">' . $noRes . '</td>
                      </tr>';
    }
}

//Pagination
$end = $limit * $page;
if (isset($total_array_count)) {
    $total_data = $total_array_count;
    $string = "Showing " . $start . " to " . $end . " of " . $total_array_count . " entries";
    $total_data = $total_array_count;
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
    } else {
        $end_limit = $total_links - 5;
        if ($page > $end_limit) {
            if ($end_limit > 1) {
                $page_array[] = 1;
                $page_array[] = '...';
            }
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
        if ($next_id > $total_links) {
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