<?php
// Get Status Details Santosh 10/07/2025
require_once('../../../config.php');
require_once('../../../auth.php');

include_once('../../../approvalmatrixfunction.php');
include_once('function.php');
$session_id = $_SESSION['ERP_SESS_ID'];
$limit      = $_POST['limit'];

$page = 1;
if ($_POST['page']) {
    if ($_POST['page'] > 1) {
        $page = filter_input(INPUT_POST, 'page', FILTER_VALIDATE_INT);

        if ($page === false || $page < 1) {
            $page = 1;
        }
        
        $start = (($page - 1) * $limit);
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

$_SESSION['pg_my'] = $limit;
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
        // <!--dynamic th Start 22-09-2026-->
    $stageColumnHistory = "stage";
    $dtlstable = "prj_credit_lmt_vndr_approve";
    $maxStage = getmaxStage($con, $dtlstable, $stageColumnHistory);
    // <!--dynamic th End 22-09-2026-->
    while ($fetch = mysqli_fetch_object($statement)) {
        $vendor_name     = renderVendorOptions($con, $fetch->vndr_id, '', 'text');
        $from_date       = date("d-m-Y", strtotime($fetch->fromdt));
        $to_date         = date("d-m-Y", strtotime($fetch->todt_Expdt));
        $created_on      = date("d-m-Y" . ' H:i:s', strtotime($fetch->created_on));
        $created_by_name = htmlspecialchars($fetch->created_by_name);
        $req_no          = htmlspecialchars($fetch->req_no);

        $table     = 'prj_credit_lmt_vndr_approve';
        $fieldname = 'prjm_id';
        $refid     = $fetch->id;
        $getfield  = "sts_remark";
        $statuscol = 'status';
        /* function to get status */
        $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

        $menuurl        = "finance/CreditLimit/VendorCrl/vw_my_credit_limit_req_overall.php";
        $menuid         = getMenuById($con, $menuurl);
        $stage_no       = $fetch->stage;
        $stat           = $fetch->status;
        $empid          = $fetch->created_by;
        $deptid         = getdeptid($con, $empid);
        $request_amount = htmlspecialchars($fetch->vendor_amount);
        $getfield_id    = 'approve_by';
        $tblid          = 'id';
        $stage_nm       = "stage";

        if ($stat == 0 || $stat == 2) {
            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, '');
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
        }

        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

        // Status and Stage color 
        $ColorOptions = [
            '0' => ['style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'stage' => 'color:#cf8e09'],
            '6' => ['style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100', 'stage' => 'color:#ed063ed6'],
            '3' => ['style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100', 'stage' => 'color:#a74402'],
            '1' => ['style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100', 'stage' => 'color:#419f0f']
        ];
        // Default values
        $default = ['style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100', 'stage' => 'color:#696cff'];
        $colors  = $ColorOptions[$stat] ?? $default;

        $st_style = $colors['style'];
        $stg_cl = $colors['stage'];
        
        // <!--dynamic th Start 22-09-2026-->
        $approver_array = getApprover_delay($con,'prj_credit_lmt_vndr_approve','prjm_id','status','stage','approve_by','approve_date',$refid);
        // <!--dynamic th End 22-09-2026-->
                

        $output .= "<tr class='text-center'>
            <td>{$i}</td>
            <td >{$req_no}</td>
            <td>{$vendor_name}</td>
            <td>{$from_date}</td>
            <td>{$to_date}</td>
            <td>{$request_amount}</td>
            <td>{$created_by_name}</td>
            <td>{$created_on}</td>
            <td><span class='badgepending' style='{$st_style}'>{$status}</span></td>
            <td><span style='{$stg_cl}'>{$data}</span></td>
            <td><span style='color:red;'>{$stageremark}</span></td>";
            
     // <!--dynamic th start 22-09-2026-->
    $output .= getApprover_delay_dynamic_td($approver_array, $maxStage);
    // <!--dynamic th End 22-09-2026-->

            
    $output .="<td>
                <a href='View_vendor_credit_limit.php?id={$refid}' class='btn btn-success btn-xs mb-1 mr-1'>
                    <i class='fa-solid fa-eye'></i> View
                </a>";

        if ($_POST['pageName'] == 'My_Credit_Limit') {
            if ($empid == $session_id && ($stat == 3 || $stat == 0)) {
                $output .= "<a href='credit_limit_req_overall.php?id={$refid}' class='btn btn-warning btn-xs mb-1'>
                    <i class='fa-solid fa-pen-to-square'></i> Edit
                </a>";
            }
        }
        $output .= '</td></tr>';
        $i++;
    }
} else {
    $noRes = "No Records Found";
    $output .= '<tr>';
    $output .= '<td class="text-center" colspan="11" style="color: #ff0000;">' . $noRes . '</td>
                      </tr>';
}

//Pagination
$limit = isset($_POST['limit']) && is_numeric($_POST['limit'])
    ? (int)$_POST['limit']
    : 10;

$page = isset($_POST['page']) && is_numeric($_POST['page'])
    ? (int)$_POST['page']
    : 1;

$start = ($page - 1) * $limit;
$end   = $limit * $page;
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
$response["testOuput"] = is_array($mArray) ? count($mArray) : 0;

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
