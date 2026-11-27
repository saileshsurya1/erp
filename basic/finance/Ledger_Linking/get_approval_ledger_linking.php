<?php
// Get Status Details Santosh 10/07/2025
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
include_once('function.php');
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

$_SESSION['pg_my'] = $limit;
$_SESSION['pageName'] = $page;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

$statement = mysqli_query($con, $query);

$total_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";

$tab = $_POST['tab'];

function getRowData($con, $fetch, $session_id, $isPending, $pageName)
{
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

    $from_where      = !empty($fetch->from_where) ? safe($fetch->from_where) : "Ledger Linking";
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
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
    } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
    }

    $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

    // Approver handling
    $approverarray = [];
    $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id, $group_id_name, $groupid);
    if (strpos($approver, ',') !== false) {
        $approverarray = array_map('trim', explode(',', $approver));
    } else {
        $approverarray = [$approver];
    }
    // print_r($approverarray); exit;
    // Colors
    $ColorOptions = [
        '0' => ['style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'stage' => 'color:#cf8e09'],
        '6' => ['style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100', 'stage' => 'color:#ed063ed6'],
        '3' => ['style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100', 'stage' => 'color:#a74402'],
        '1' => ['style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100', 'stage' => 'color:#419f0f']
    ];
    // Default values
    $default = ['style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100', 'stage' => 'color:#696cff'];
    $colors  = $ColorOptions[$stat] ?? $default;

    // When isPending is true or ispending == 'pending', session_id must be in approverarray 
    // Only the session user who is an approver can see the row
    if ($isPending && !in_array($session_id, $approverarray)) {
        return null;
    } else {
        return [
            'req_no'        => htmlspecialchars($req_no),
            'comp_name'     => htmlspecialchars($comp_name),
            'pan_tan'       => htmlspecialchars($pan_tan),
            'pan_tan_no'    => htmlspecialchars($pan_tan_no),
            'pan_tan_color' => htmlspecialchars($pan_tan_color),
            'gst_treat'     => htmlspecialchars($gst_treat),
            'gst_no'        => htmlspecialchars($gst_no),
            'biz_place'     => htmlspecialchars($biz_place),
            'cont_person'   => htmlspecialchars($cont_person),
            'conn_no'       => htmlspecialchars($conn_no),
            'desig'         => htmlspecialchars($desig),
            'owner_type'    => htmlspecialchars($owner_type),
            'cont_no'       => htmlspecialchars($cont_no),
            'from_where'    => htmlspecialchars($from_where),
            'created_by'    => htmlspecialchars(strip_tags($created_by_name)),
            'created_on'    => $created_on,
            'status'        => $status,
            'data'          => $data,
            'remark'        => $stageremark,
            'id'            => $refid,
            'style'         => $colors['style'],
            'stage_clr'     => $colors['stage'],
            'pageName'      => $pageName
        ];
    }
}

$rows = [];
$isPending = ($tab == "pending");
if ($total_data > 0) {
    while ($fetch = mysqli_fetch_object($statement)) {
        $row = getRowData($con, $fetch, $session_id, $isPending, $pageName);
        if ($row) $rows[] = $row;
    }
}

if (count($rows) > 0) {
    $j = $start + 1;
    for ($i = $start; $i < min($start + $limit, count($rows)); $i++) {
        $fetch_data = $rows[$i];
        $output .= "<tr class='text-center'>
            <td>{$j}</td>
            <td>{$fetch_data['req_no']}</td>
            <td>" . customWrap($fetch_data['comp_name']) . "</td>
            <td>{$fetch_data['pan_tan']}</td>
            <td>
                <a href='javascript:void(0);' style='{$fetch_data['pan_tan_color']}' 
                    onclick=\"getPanTan('{$fetch_data['pan_tan_no']}', '{$fetch_data['pan_tan_no']}')\" 
                    class='text-decoration-none'>
                    <i class='fa-solid fa-eye'></i> {$fetch_data['pan_tan_no']}
                </a>
            </td>
            <td>" . customWrap($fetch_data['gst_treat']) . "</td>
            <td>" . customWrap($fetch_data['gst_no']) . "</td>
            <td>" . customWrap($fetch_data['biz_place']) . "</td>
            <td>" . customWrap($fetch_data['cont_person']) . "</td>
            <td>" . customWrap($fetch_data['conn_no']) . "</td>
            <td>" . customWrap($fetch_data['desig']) . "</td>
            <td>" . customWrap($fetch_data['owner_type']) . "</td>
            <td>" . customWrap($fetch_data['cont_no']) . "</td>
            <td>" . customWrap($fetch_data['from_where']) . "</td>
            <td>" . customWrap($fetch_data['created_by']) . "</td>
            <td>" . customWrap($fetch_data['created_on'], 10) . "</td>
            <td><span class='badgepending' style='{$fetch_data['style']}'>" . $fetch_data['status'] . "</span></td>
            <td><span style='{$fetch_data['stage_clr']}'>" . customWrap($fetch_data['data']) . "</span></td>
            <td><span style='color:red;'>" . customWrap($fetch_data['remark']) . "</span></td>
            <td>
                <a href='view_ledger_linking.php?id={$fetch_data['id']}&pageName={$fetch_data['pageName']}' 
                   class='btn btn-success btn-xs mb-1 mr-1'>
                   <i class='fa-solid fa-eye'></i> View
                </a>
            </td>
        </tr>";

        $j++;
    }
} else {
    $output .= "<tr><td class='text-center' colspan='19' style='color:red;'>No Records Found</td></tr>";
}


//Pagination
$end = $limit * $page;
if (isset($rows)) {
    $total_data = count($rows);
    $string = "Showing " . $start . " to " . $end . " of " . count($rows) . " entries";
} else {
    $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";
}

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
?>