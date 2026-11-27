<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
include_once('Common_Pagination/pagination.php');
$session_id = $_SESSION['ERP_SESS_ID'];

$limit = $_POST['limit'];
list($page, $start) = limitOffsetPagination($limit, 'pg_pending_auto_blocking');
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

$tab = $_POST['tab'];

function getRowData($con, $fetch, $session_id, $isPending, $pageName)
{
    $head_name = [
        1 => 'Supplier',
        2 => 'Vendor',
        3 => 'Transport',
        4 => 'Creditor',
        5 => 'Customer'
    ];
    $req_no           = $fetch->req_no;
    $head             = $head_name[$fetch->head];
    $no_of_days       = $fetch->no_of_days;
    $created_by_name  = getAllemployeedetails($con, $fetch->created_by);
    $created_on       = date("d-m-Y H:i:s", strtotime($fetch->created_on));
    $table     = 'fin_creditor_customer_auto_blocking_history';
    $fieldname = 'parent_id';
    $refid     = $fetch->id;
    $getfield  = "sts_remark";
    $statuscol = 'status';
    /* function to get status */
    $status         = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);
    $url            = "master_fin/ManageCreditorCustomerAutoBlocking/pending_auto_blocking.php";
    $menuid         = getMenuById($con, $url);
    $prj_id         = $fetch->prj_id;
    $subprj_id      = $fetch->subprj_id;
    $org_id         = $fetch->org_id;
    $stage_no       = $fetch->stage_no;
    $stat           = $fetch->apv_status;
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
    $colors  = colorOptionsPagination($stat); //this function in pagination.php

    // When isPending is true or ispending == 'pending', session_id must be in approverarray 
    // Only the session user who is an approver can see the row
    if ($isPending && !in_array($session_id, $approverarray)) {
        return null;
    } else {
        return [
            'req_no'        => htmlspecialchars($req_no),
            'head_name'     => htmlspecialchars($head),
            'noOfDays'      => htmlspecialchars($no_of_days),
            'created_by'    => $created_by_name,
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
            <td>{$fetch_data['head_name']}</td>
            <td>{$fetch_data['noOfDays']}</td>
            <td>{$fetch_data['created_by']}</td>
            <td>{$fetch_data['created_on']}</td>
            <td><span class='badgepending' style='{$fetch_data['style']}'>{$fetch_data['status']}</span></td>
            <td><span style='{$fetch_data['stage_clr']}'>{$fetch_data['data']}</span></td>
            <td><span style='color:red;'>{$fetch_data['remark']}</span></td>
            <td><a href='view_auto_blocking.php?id={$fetch_data['id']}&pageName={$fetch_data['pageName']}' class='btn btn-success btn-xs mb-1 mr-1'><i class='fa-solid fa-eye'></i> View</a></td>
        </tr>";
        $j++;
    }
} else {
    $output .= "<tr><td class='text-center' colspan='19' style='color:red;'>No Records Found</td></tr>";
}
//Pagination
$output1 = '';
$output1 = endPartPagination($page, $limit, $total_data, $start, count($rows));

$response["tbl"] = $output;
$response["testOuput"] = count($mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
