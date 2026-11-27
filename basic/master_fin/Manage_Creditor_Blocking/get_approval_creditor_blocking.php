<?php
// Get Status Details Santosh 10/07/2025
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
$type_value = $_POST['type'];

$_SESSION['pg_my'] = $limit;
$_SESSION['pageName'] = $page;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

$statement = mysqli_query($con, $query);

$total_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";

$tab = $_POST['tab'];

function getRowData($con, $fetch, $session_id, $isPending, $pageName, $type_value)
{
    $req_no           = $fetch->req_no;
    $subtype_name     = $fetch->subtype_name ?? 'Not Available';
    $company_name     = $fetch->company_name ?? 'Not Available';
    $contact_person   = !empty($fetch->contact_person) ? $fetch->contact_person : 'Not Available';
    $contact_number   = !empty($fetch->contact_number) ? $fetch->contact_number : 'Not Available';
    $gst_treatment    = !empty($fetch->gst_treatment) ? $fetch->gst_treatment : 'Not Available';
    $gstin_number     = !empty($fetch->gstin_number) ? $fetch->gstin_number : 'Not Available';
    $created_by_name  = getAllemployeedetails($con, $fetch->created_by);
    $created_on       = date("d-m-Y H:i:s", strtotime($fetch->created_on));
    if (!empty($fetch->pan)) {
        $pan_tan       = "PAN : ";
        $pan_tan_list  = $fetch->pan;
    } else {
        $pan_tan       = "TAN : ";
        $pan_tan_list  = $fetch->tan;
    }
    $table     = 'fin_creditor_blocking_history';
    $fieldname = 'parent_id';
    $refid     = $fetch->id;
    $getfield  = "sts_remark";
    $statuscol = 'status';
    /* function to get status */
    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $url            = "master_fin/Manage_Creditor_Blocking/pending_creditor_blocking.php?type={$type_value}";
    $menuid         = getMenuById($con, $url);
    $stage_no       = $fetch->stage_no;
    $stat           = $fetch->apv_status;
    $prj_id         = $fetch->prj_id;
    $subprj_id      = $fetch->subprj_id;
    $org_id         = $fetch->org_id;
    $empid          = $fetch->created_by;
    $deptid         = getdeptid($con, $empid);
    $request_amount = '';
    $getfield_id    = 'approve_by';
    $tblid          = 'id';
    $stage_nm       = "stage";

    if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id);
    } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
    }

    $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

    // Approver handling
    $approverarray = [];
    $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id);
    if (strpos($approver, ',') !== false) {
        $approverarray = array_map('trim', explode(',', $approver));
    } else {
        $approverarray = [$approver];
    }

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
            'subtype_name'  => htmlspecialchars($subtype_name),
            'company_name'  => htmlspecialchars($company_name),
            'contact_person' => htmlspecialchars($contact_person),
            'contact_number' => htmlspecialchars($contact_number),
            'gst_treatment' => htmlspecialchars($gst_treatment),
            'gstin_number'  => htmlspecialchars($gstin_number),
            'pan_tan'       => htmlspecialchars($pan_tan),
            'pan_tan_list'  => htmlspecialchars($pan_tan_list),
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
        $row = getRowData($con, $fetch, $session_id, $isPending, $pageName, $type_value);
        if ($row) $rows[] = $row;
    }
}

if (count($rows) > 0) {
    $j = $start + 1;
    for ($i = $start; $i < min($start + $limit, count($rows)); $i++) {
        $fetch_data = $rows[$i];
        $company_details = $fetch_data['company_name'];

        if ($fetch_data['gstin_number'] || $fetch_data['pan_tan_list']) {
            $company_details .= " (";

            if ($fetch_data['gstin_number']) {
                $company_details .= "GSTIN / UIN : " . $fetch_data['gstin_number'];
            }

            if ($fetch_data['pan_tan_list']) {
                if ($fetch_data['gstin_number']) {
                    $company_details .= ", ";
                }
                $company_details .= $fetch_data['pan_tan'] . $fetch_data['pan_tan_list'];
            }

            $company_details .= ")";
        }
        $pan_tan_display = !empty($fetch_data['pan_tan_list'])
            ? "<b>{$fetch_data['pan_tan']}</b>{$fetch_data['pan_tan_list']}"
            : "Not Available";
        $output .= "<tr class='text-center'>
            <td>{$j}</td>
            <td>{$fetch_data['req_no']}</td>
            <td>{$fetch_data['subtype_name']}</td>
            <td>{$company_details}</td>
            <td>{$fetch_data['contact_person']}</td>
            <td>{$fetch_data['contact_number']}</td>
            <td>{$fetch_data['gst_treatment']}</td>
            <td>{$fetch_data['gstin_number']}</td>
            <td>{$pan_tan_display}</td>
            <td>{$fetch_data['created_by']}</td>
            <td>{$fetch_data['created_on']}</td>
            <td><span class='badgepending' style='{$fetch_data['style']}'>{$fetch_data['status']}</span></td>
            <td><span style='{$fetch_data['stage_clr']}'>{$fetch_data['data']}</span></td>
            <td><span style='color:red;'>{$fetch_data['remark']}</span></td>
            <td><a href='view_creditor_blocking.php?type=" . base64_encode($type_value) . "&id=" . base64_encode($fetch_data['id']) . "&pageName=" . base64_encode($fetch_data['pageName']) . "' class='btn btn-success btn-xs mb-1 mr-1'><i class='fa-solid fa-eye'></i> View</a></td>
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
// $response["testOuput"] = count($mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>