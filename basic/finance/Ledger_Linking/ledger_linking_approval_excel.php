<?php
// Santosh 01/08/2025
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('function.php');
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename  = 'ledger_linking.csv';
$file           = fopen($filename, 'w');
$column_headers = ["Sl.No.", "Request No", "Company Name", "PAN / TAN", "PAN / TAN No", "GST Treatment", "GST No", "Place of Business", "Contact Person", "Contact Number", "Designation", "Owner", "Contact Number", "Created By", "Created On", "Status", "Status Details", "Stage Remark"];
fputcsv($file, $column_headers);
$query         = $_POST['query'];
$tab           = $_POST['tab'];
$pending_count = $_POST['pending_count'];
$type          = $_POST['type'];
$statement     = mysqli_query($con, $query);
$total_data    = mysqli_num_rows($statement);

function getRowData($con, $fetch, $sessionid, $isPending)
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

    $from_where      = safe($fetch->from_where);
    $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1);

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
    $approver = getapprover($con, $menuid, $stage_no, $stat, $org_id, $prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id, $group_id_name, $groupid);
    if (strpos($approver, ',') !== false) {
        $approverarray = array_map('trim', explode(',', $approver));
    } else {
        $approverarray = [$approver];
    }
    // echo $session_id."     ";
    // When isPending is true or ispending == 'pending', session_id must be in approverarray
    if ($isPending && !in_array($sessionid, $approverarray)) {
        return null;
    } else {
        return [
            'req_no'        => htmlspecialchars($req_no),
            'comp_name'     => htmlspecialchars($comp_name),
            'pan_tan'       => htmlspecialchars($pan_tan),
            'pan_tan_no'    => htmlspecialchars($pan_tan_no),
            'gst_treat'     => htmlspecialchars($gst_treat),
            'gst_no'        => htmlspecialchars($gst_no),
            'biz_place'     => htmlspecialchars($biz_place),
            'cont_person'   => htmlspecialchars($cont_person),
            'conn_no'       => htmlspecialchars($conn_no),
            'desig'         => htmlspecialchars($desig),
            'owner_type'    => htmlspecialchars($owner_type),
            'cont_no'       => htmlspecialchars($cont_no),
            'from_where'    => htmlspecialchars($from_where),
            'created_by'    => htmlspecialchars($created_by_name),
            'created_on'    => $created_on,
            'status'        => $status,
            'data'          => $data,
            'remark'        => $stageremark
        ];
    }
}

$rows = [];
$isPending = ($tab == "pending");
if ($total_data > 0) {
    while ($fetch = mysqli_fetch_object($statement)) {
        $row = getRowData($con, $fetch, $sessionid, $isPending);
        if ($row) $rows[] = $row;
    }
}

if (count($rows) > 0) {
    $j = 1;
    foreach ($rows as $fetch_data) {
        $row_data = [
            $j,
            $fetch_data['req_no'],
            $fetch_data['comp_name'],
            $fetch_data['pan_tan'],
            $fetch_data['pan_tan_no'],
            $fetch_data['gst_treat'],
            $fetch_data['gst_no'],
            $fetch_data['biz_place'],
            $fetch_data['cont_person'],
            $fetch_data['conn_no'],
            $fetch_data['desig'],
            $fetch_data['owner_type'],
            $fetch_data['cont_no'],
            $fetch_data['from_where'],
            $fetch_data['created_by'],
            $fetch_data['created_on'],
            $fetch_data['status'],
            $fetch_data['data'],
            $fetch_data['remark']
        ];
        fputcsv($file, $row_data);
        if (!empty($type) && $type == "allExcel") {
            $extraData = allExcelPanTan($con, $fetch_data['pan_tan_no']);
            if (!empty($extraData)) {
                $column_headers2 = ["", "Sl.No.", "	Group Type", "Company Name", "GSTIN / UIN", $fetch_data['pan_tan'], "State", "Phone Number"];
                fputcsv($file, $column_headers2);
                foreach ($extraData as $data) {
                    $row_data1 = [
                        "",
                        $data['slno'],
                        !empty($data['type']) ? $data['type'] : "Not Available",
                        !empty($data['company']) ? $data['company'] : "Not Available",
                        !empty($data['gst_no']) ? $data['gst_no'] : "Not Available",
                        $fetch_data['pan_tan_no'],
                        !empty($data['state']) ? $data['state'] : "Not Available",
                        !empty($data['phone']) ? $data['phone'] : "Not Available"
                    ];
                    fputcsv($file, $row_data1);
                }
            }
        }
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
