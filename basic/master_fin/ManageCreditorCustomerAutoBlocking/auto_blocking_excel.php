<?php
// Santosh 01/08/2025
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
if (session_id() == "") {
    session_start();
}
$session_id = $_SESSION['ERP_SESS_ID'];

$filename = 'auto_blocking.csv';

$file = fopen($filename, 'w');
$column_headers = ["Sl.No.", "Request No", "Head Name", "Time Set (Days)", "Created By", "Created On", "Status", "Status Details", "Stage Remark"];
fputcsv($file, $column_headers);

$query         = $_POST['query'];
$tab           = $_POST['tab'] ?? '';
$pending_count = $_POST['pending_count'] ?? '';
$pageName      = $_POST['pageName'];

$statement  = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

function getRowDataPending($con, $fetch, $session_id, $pageName, $tab)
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
    $created_by_name  = strip_tags(getAllemployeedetails($con, $fetch->created_by));
    $created_on       = date("d-m-Y H:i:s", strtotime($fetch->created_on));
    $table     = 'fin_creditor_customer_auto_blocking_history';
    $fieldname = 'parent_id';
    $refid     = $fetch->id;
    $getfield  = "sts_remark";
    $statuscol = 'status';
    /* function to get status */
    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);
    $url            = "master_fin/ManageCreditorCustomerAutoBlocking/pending_auto_blocking.php";
    $menuid         = getMenuById($con, $url);
    $stage_no       = $fetch->stage_no;
    $stat           = $fetch->apv_status;
    $prj_id         = $fetch->prj_id;
    $subprj_id      = $fetch->subprj_id;
    $org_id         = $fetch->org_id;
    $empid          = $fetch->created_by;
    $deptid         = getdeptid($con, $empid);
    $request_amount = '';
    $getfield_id = 'approve_by';
    $tblid       = 'id';
    $stage_nm    = "stage";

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
    // Only the session user who is an approver can see the row
    if (!in_array($session_id, $approverarray) && $tab == 'pending') {
        return null;
    } else {
        return [
            'req_no'           => htmlspecialchars($req_no),
            'head'             => htmlspecialchars($head),
            'no_of_days'       => htmlspecialchars($no_of_days),
            'created_by'       => htmlspecialchars($created_by_name),
            'created_on'       => $created_on,
            'status'           => $status,
            'data'             => $data,
            'remark'           => $stageremark,
            'pageName'         => $pageName
        ];
    }
}
function getRowDataAllMy($con, $fetch, $pageName)
{
    $head_name = [
        1 => 'Supplier',
        2 => 'Vendor',
        3 => 'Transport',
        4 => 'Creditor',
        5 => 'Customer'
    ];
    $req_no          = $fetch->req_no;
    $head            = $head_name[$fetch->head];
    $no_of_days      = $fetch->no_of_days;
    $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1);
    $created_on      = date("d-m-Y H:i:s", strtotime($fetch->created_on));
    // Approval and status data
    $table       = 'fin_creditor_customer_auto_blocking_history';
    $fieldname   = 'parent_id';
    $refid       = $fetch->id;
    $getfield    = "sts_remark";
    $statuscol   = 'status';
    $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);
    $url         = "master_fin/ManageCreditorCustomerAutoBlocking/pending_auto_blocking.php";
    $menuid      = getMenuById($con, $url);
    $stage_no    = $fetch->stage_no;
    $stat        = $fetch->apv_status;
    $empid       = $fetch->created_by;
    $prj_id      = $fetch->prj_id;
    $subprj_id   = $fetch->subprj_id;
    $org_id      = $fetch->org_id;
    $deptid      = getdeptid($con, $empid);
    $request_amt = '';
    $getfield_id = 'approve_by';
    $tblid       = 'id';
    $stage_nm    = "stage";
    // Status text
    if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id);
    } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
    }

    // Stage remark
    $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amt);

    return [
        'req_no'           => htmlspecialchars($req_no),
        'head'             => htmlspecialchars($head),
        'no_of_days'       => htmlspecialchars($no_of_days),
        'created_by'       => htmlspecialchars($created_by_name),
        'created_on'       => $created_on,
        'status'           => $status,
        'data'             => $data,
        'remark'           => $stageremark,
        'pageName'         => $pageName
    ];
}

$rows = [];
$tab = $_POST['tab'];
if ($total_data > 0) {
    while ($fetch = mysqli_fetch_object($statement)) {
        if ($pageName == "Pending_Auto_Blocking") {
            $row = getRowDataPending($con, $fetch, $session_id, $pageName, $tab);
            if ($row) $rows[] = $row;
        } else {
            $row = getRowDataAllMy($con, $fetch, $pageName);
            if ($row) $rows[] = $row;
        }
    }
}
if (count($rows) > 0) {
    $j = 1;
    foreach ($rows as $fetch_data) {
        $row_data = [
            $j,
            $fetch_data['req_no'],
            $fetch_data['head'],
            $fetch_data['no_of_days'],
            $fetch_data['created_by'],
            $fetch_data['created_on'],
            $fetch_data['status'],
            $fetch_data['data'],
            $fetch_data['remark']
        ];
        fputcsv($file, $row_data);
        $j++;
    }
} else {
    fputcsv($file, ["No Records Found"]);
}



fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

// deleting file
unlink($filename);
exit();
