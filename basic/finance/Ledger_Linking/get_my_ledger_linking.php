<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
include_once('function.php');
// error_reporting(E_ALL);
// ini_set('display_errors',1);
$session_id = $_SESSION['ERP_SESS_ID'];
$limit      = $_POST['limit'];
$page       = 1;
if ($_POST['page']) {
    if ($_POST['page'] > 1) {
        $start = (($_POST['page'] - 1) * $limit);
        $page = $_POST['page'];
    } else {
        $start = 0;
    }
} else if (isset($_SESSION['pg_my_ledger_linking'])) {
    if ($_POST['start'] == 0) {
        $start = 0;
    } else {
        $start = (($_SESSION['pg_my_ledger_linking'] - 1) * $limit);
        $page = $_SESSION['pg_my_ledger_linking'];
    }
} else {
    $start = 0;
}
$response = array();
$pgNum    = $_POST['pg_my_ledger_linking'];
$query    = $_POST['query'];


$_SESSION['pageName'] = $page;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

$statement = mysqli_query($con, $query);

$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);

$total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";

if ($total_data > 0) {
    $i = $start + 1;
    // santosh new modification
    if ($_POST['pageName'] == 'All_Ledger_Linking') {
        $maxStage = getmaxStage($con, "fin_ledger_linking_history", "stage");
    }
    // end santosh
    while ($fetch = mysqli_fetch_object($statement)) {
        $req_no          = safe($fetch->req_no);
        $comp_name       = safe($fetch->comp_name);
        $pan_tan         = ($fetch->pan_tan == 0) ? "PAN" : "TAN";

        $pan_tan_no      = safe($fetch->pan_tan_no);
        $pan_tan_exists  = checkPanTanExists($con, $fetch->pan_tan_no);
        $pan_tan_color   = ($pan_tan_exists == 1) ? 'color:red;' : '';

        $gst_treat       = safe($fetch->gst_treat);
        $gst_no          = safe($fetch->gst_no);

        $biz_place       = safe($fetch->biz_place);
        $cont_person     = safe($fetch->cont_person);
        $conn_no         = safe($fetch->conn_no);

        $desig           = safe($fetch->desig);
        $owner_type      = safe($fetch->owner_type);
        $cont_no         = safe($fetch->cont_no);

        $org_id          = safe($fetch->org_id);
        $prj_id          = safe($fetch->prj_id);
        $subprj_id       = safe($fetch->subprj_id);

        $from_where      = safe($fetch->from_where);
        $created_by_name = getAllemployeedetails($con, $fetch->created_by);

        $created_on      = !empty($fetch->created_on)
            ? date("d-m-Y H:i:s", strtotime($fetch->created_on))
            : 'Not Available';

        $table     = 'fin_ledger_linking_history';
        $fieldname = 'parent_id';
        $refid     = $fetch->id;
        $getfield  = "sts_remark";
        $statuscol = 'status';
        /* function to get status */
        $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

        $url            = "finance/Ledger_Linking/ledger_linking_approval.php";
        $menuid         = getMenuById($con, $url);
        $stage_no       = $fetch->stage;
        $stat           = $fetch->status;
        $empid          = $fetch->created_by;
        $deptid         = getdeptid($con, $empid);
        $request_amount = '';
        $getfield_id    = 'approve_by';
        $tblid          = 'id';
        $stage_nm       = "stage";

        $group_id_name  = 'group_id';
        $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
        $groupid        = getDbResult($con, $group_id_name, $table, $where);
        $maintable      = 'fin_ledger_linking';
        $maintbl_status = $statuscol;
        $maintbl_stage  = $stage_nm;

        if ($stat == 0 || $stat == 2) {
            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
        }

        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

        // santosh new modification
        if ($_POST['pageName'] == 'All_Ledger_Linking') {
            $approver_array = getApprover_delay($con, $table, $fieldname, $statuscol, $stage_nm, $getfield_id, 'approve_date', $refid);
        }
        // end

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
                        <td>' . customWrap($comp_name) . '</td>
                        <td>' . $pan_tan . '</td>
                        <td><a href="javascript:void(0);" style = "' . $pan_tan_color . '" onclick="getPanTan(\'' . $pan_tan_no . '\', \'' . $fetch->pan_tan . '\')" class="text-decoration-none"><i class="fa-solid fa-eye"></i>
        ' . $pan_tan_no . ' </a></td>
                        <td>' . customWrap($gst_treat) . '</td>
                        <td>' . customWrap($gst_no) . '</td>
                        <td>' . customWrap($biz_place) . '</td>
                        <td>' . customWrap($cont_person) . '</td>
                        <td>' . customWrap($conn_no) . '</td>
                        <td>' . customWrap($desig) . '</td>
                        <td>' . customWrap($owner_type) . '</td>
                        <td>' . customWrap($cont_no) . '</td>
                        <td>' . customWrap($from_where) . '</td>
                        <td >' . customWrap($created_by_name) . '</td>
                        <td>' . customWrap($created_on, 10) . '</td>
                        <td><span class="badgepending" style="' . $st_style . '">' . $status . '</span></td>
                        <td><span style="' . $stg_cl . '">' . customWrap($data) . '</span></td>';
                        if ($_POST['pageName'] == 'All_Ledger_Linking') {
                            $output .= getApprover_delay_dynamic_td($approver_array, $maxStage);
                        }
        $output .= '<td><span style="color:red;">' . customWrap($stageremark) . '</span></td>
                        <td><a href="view_ledger_linking.php?id=' . $refid . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</a>';
        if ($_POST['pageName'] == 'My_Ledger_Linking') {
            if ($empid == $session_id && ($stat == 3 || $stat == 0)) {
                $output .= '<a href="add_ledger_linking.php?id=' . $refid . '" class="btn btn-warning btn-xs mb-1">
                                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                                        </a>';
            }
        }
        $output .= '</td></tr>';
        $i++;
    }
} else {
    $noRes = "No Records Found";
    $output .= '<tr>';
    $output .= '<td class="text-center" colspan="19" style="color: #ff0000;">' . $noRes . '</td>
                      </tr>';
}
//Pagination

$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

$output1 .= '
	<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 pt-1">' . $string . '</div>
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
// $response["testOuput"] = count($mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
