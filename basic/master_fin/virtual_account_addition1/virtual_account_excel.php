<?php
// Santosh 01/08/2025
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('fetch_creditors.php');
include('functions.php');
if (session_id() == "") {
    session_start();
}
$session_id    = $_SESSION['ERP_SESS_ID'];
$filename      = 'Virtual_Account_Addition.csv';
$file          = fopen($filename, 'w');
$query         = $_POST['query'];
$tab           = $_POST['tab'] ?? '';
$pending_count = $_POST['pending_count'] ?? '';
$pageName      = $_POST['pageName'];
$statement     = mysqli_query($con, $query);
$total_data    = mysqli_num_rows($statement);
$excel_type    = $_POST['type'];
if (!empty($excel_type)) {
    $column_headers = ["Sl.No.", "Request No", "SubType", "Beneficiary Name", "Phone Number", "PAN / TAN", "GSTIN", "Email",  "Bank Name", "Account Number", "Finance Account Number", "Branch Name", "IFSC Code", "Prefix", "Virtual Account Number", "Bulk Import", "Created By", "Created On", "Status", "Status Details", "Stage Remark"];
} else {
    $column_headers = ["Sl.No.", "Request No", "SubType", "Beneficiary Name", "Bank Name", "Account Number", "Finance Account Number", "Branch Name", "IFSC Code", "Prefix", "Virtual Account Number", "Bulk Import", "Created By", "Created On", "Status", "Status Details", "Stage Remark"];
}
fputcsv($file, $column_headers);

function getRowDataPending($con, $fetch, $session_id, $pageName, $tab, $excel_type)
{
    $req_no          = htmlspecialchars($fetch->req_no ?? 'Not Available');
    $subtype_name    = htmlspecialchars($fetch->subtype_name ?? 'Not Available');
    $beneficiary_nm  = htmlspecialchars($fetch->beneficiary_nm ?? 'Not Available');
    $bank_name       = htmlspecialchars($fetch->bank_name ?? 'N/A');
    $finbnk_accunt   = htmlspecialchars($fetch->finbnk_accunt ?? 'Not Available');
    $finbnkacunt_num = htmlspecialchars($fetch->finbnkacunt_num ?? 'Not Available');
    $finbnk_brnch    = htmlspecialchars($fetch->finbnk_brnch ?? 'Not Available');
    $finbnk_ifsc     = htmlspecialchars($fetch->finbnk_ifsc ?? 'Not Available');
    $prefix          = htmlspecialchars($fetch->prefix ?? 'Not Available');
    $account_no      = htmlspecialchars($fetch->account_no ?? 'Not Available');

    $bulk_import = ($fetch->import_type == 1) ? "Yes" : "No";

    // Created By
    $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1) ?? 'Not Available';

    $created_on = !empty($fetch->creation_on)
        ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($fetch->creation_on)))
        : 'Not Available';

    // =======================================
    // Status
    // =======================================
    $table       = 'fin_beneficiary_virtual_accunt_apvl';
    $fieldname   = 'benficary_acunt_id';
    $refid       = $fetch->id;
    $getfield    = "remarks";
    $statuscol   = 'act_status';
    $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $url         = "master_fin/virtual_account_addition/pending_virtual_account.php";
    $menuid      = getMenuById($con, $url);

    $stage_no    = $fetch->stage_no;
    $stat        = $fetch->apvl_status;
    $empid       = $fetch->created_by;
    $deptid      = getdeptid($con, $empid);

    $prj_id      = $fetch->prj_id;
    $subprj_id   = $fetch->subprj_id;
    $org_id      = $fetch->org_id;

    $request_amt = '';
    $getfield_id = 'aprvl_id';
    $tblid       = 'id';
    $stage_nm    = "aprvl_stage";

    $group_id_name  = 'group_id';
    $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
    $groupid        = getDbResult($con, 'group_id', $table, $where);
    $maintable      = 'fin_beneficiary_virtual_accuntdtls';
    $maintbl_status = 'apvl_status';
    $maintbl_stage  = 'stage_no';

    // =======================================
    // Status details
    // =======================================
    if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
    } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
    }

    // =======================================
    // Stage Remark
    // =======================================
    $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amt);

    // =======================================
    // For Finding Approver
    // =======================================
    $approverarray = [];
    $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id, $group_id_name, $groupid);
    if (strpos($approver, ',') !== false) {
        $approverarray = array_map('trim', explode(',', $approver));
    } else {
        $approverarray = [$approver];
    }

    // When isPending is true or ispending == 'pending', session_id must be in approverarray
    // Only the session user who is an approver can see the row
    if (!in_array($session_id, $approverarray) && $tab == 'pending') {
        return null;
    } else {
        if (!empty($excel_type)) {
            // ==============================================================
            // ============= PHONE , GSTIN , EMAIL , PAN  ===================
            // ==============================================================
            $details = getBeneficiaryPanEmailPhoneGst($con, $fetch->lnkwith, $fetch->beneficiary_id);
            return [
                'req_no'           => $req_no,
                'subtype_name'     => $subtype_name,
                'beneficiary_nm'   => $beneficiary_nm,
                'phone_no'         => $details['phone_no'],
                'pan_tan'          => $details['pan_tan'],
                'gstin'            => $details['gstin'],
                'email'            => $details['email'],
                'bank_name'        => $bank_name,
                'finbnk_accunt'    => $finbnk_accunt,
                'finbnkacunt_num'  => $finbnkacunt_num,
                'finbnk_brnch'     => $finbnk_brnch,
                'finbnk_ifsc'      => $finbnk_ifsc,
                'prefix'           => $prefix,
                'account_no'       => $account_no,
                'bulk_import'      => $bulk_import,
                'created_by'       => $created_by_name,
                'created_on'       => $created_on,
                'status'           => $status,
                'data'             => $data,
                'remark'           => $stageremark
            ];
        } else {
            return [
                'req_no'           => $req_no,
                'subtype_name'     => $subtype_name,
                'beneficiary_nm'   => $beneficiary_nm,
                'bank_name'        => $bank_name,
                'finbnk_accunt'    => $finbnk_accunt,
                'finbnkacunt_num'  => $finbnkacunt_num,
                'finbnk_brnch'     => $finbnk_brnch,
                'finbnk_ifsc'      => $finbnk_ifsc,
                'prefix'           => $prefix,
                'account_no'       => $account_no,
                'bulk_import'      => $bulk_import,
                'created_by'       => $created_by_name,
                'created_on'       => $created_on,
                'status'           => $status,
                'data'             => $data,
                'remark'           => $stageremark
            ];
        }
    }
}
function getRowDataAllMy($con, $fetch, $pageName, $excel_type)
{

    $req_no          = htmlspecialchars($fetch->req_no ?? 'Not Available');
    $subtype_name    = htmlspecialchars($fetch->subtype_name ?? 'Not Available');
    $beneficiary_nm  = htmlspecialchars($fetch->beneficiary_nm ?? 'Not Available');
    $bank_name       = htmlspecialchars($fetch->bank_name ?? 'N/A');
    $finbnk_accunt   = htmlspecialchars($fetch->finbnk_accunt ?? 'Not Available');
    $finbnkacunt_num = htmlspecialchars($fetch->finbnkacunt_num ?? 'Not Available');
    $finbnk_brnch    = htmlspecialchars($fetch->finbnk_brnch ?? 'Not Available');
    $finbnk_ifsc     = htmlspecialchars($fetch->finbnk_ifsc ?? 'Not Available');
    $prefix          = htmlspecialchars($fetch->prefix ?? 'Not Available');
    $account_no      = htmlspecialchars($fetch->account_no ?? 'Not Available');

    $bulk_import = ($fetch->import_type == '1') ? "Yes" : "No";

    // Created By
    $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1) ?? 'Not Available';

    $created_on = !empty($fetch->creation_on)
        ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($fetch->creation_on)))
        : 'Not Available';

    // Approval and status data
    $table       = 'fin_beneficiary_virtual_accunt_apvl';
    $fieldname   = 'benficary_acunt_id';
    $refid       = $fetch->id;

    $getfield    = "remarks";
    $statuscol   = 'act_status';
    $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $url         = "master_fin/virtual_account_addition/pending_virtual_account.php";
    $menuid      = getMenuById($con, $url);

    $stage_no    = $fetch->stage_no;
    $stat        = $fetch->apvl_status;
    $empid       = $fetch->created_by;
    $deptid      = getdeptid($con, $empid);

    $prj_id      = $fetch->prj_id;
    $subprj_id   = $fetch->subprj_id;
    $org_id      = $fetch->org_id;

    $request_amt = '';
    $getfield_id = 'aprvl_id';
    $tblid       = 'id';
    $stage_nm    = "aprvl_stage";

    $group_id_name  = 'group_id';
    $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
    $groupid        = getDbResult($con, 'group_id', $table, $where);
    $maintable      = 'fin_beneficiary_virtual_accuntdtls';
    $maintbl_status = 'apvl_status';
    $maintbl_stage  = 'stage_no';
    $hist_status    = getDbResult($con, 'act_status', $table, $where);

    // Status text
    if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
    } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
    }

    // Stage remark
    $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amt);
    if (!empty($excel_type)) {
        // ==============================================================
        // ============= PHONE , GSTIN , EMAIL , PAN  ===================
        // ==============================================================
        $details = getBeneficiaryPanEmailPhoneGst($con, $fetch->lnkwith, $fetch->beneficiary_id);

        return [
            'req_no'           => $req_no,
            'subtype_name'     => $subtype_name,
            'beneficiary_nm'   => $beneficiary_nm,
            'phone_no'         => $details['phone_no'],
            'pan_tan'          => $details['pan_tan'],
            'gstin'            => $details['gstin'],
            'email'            => $details['email'],
            'bank_name'        => $bank_name,
            'finbnk_accunt'    => $finbnk_accunt,
            'finbnkacunt_num'  => $finbnkacunt_num,
            'finbnk_brnch'     => $finbnk_brnch,
            'finbnk_ifsc'      => $finbnk_ifsc,
            'prefix'           => $prefix,
            'account_no'       => $account_no,
            'bulk_import'      => $bulk_import,
            'created_by'       => $created_by_name,
            'created_on'       => $created_on,
            'status'           => $status,
            'data'             => $data,
            'remark'           => $stageremark,
            'pageName'         => $pageName
        ];
    } else {
        return [
            'req_no'           => $req_no,
            'subtype_name'     => $subtype_name,
            'beneficiary_nm'   => $beneficiary_nm,
            'bank_name'        => $bank_name,
            'finbnk_accunt'    => $finbnk_accunt,
            'finbnkacunt_num'  => $finbnkacunt_num,
            'finbnk_brnch'     => $finbnk_brnch,
            'finbnk_ifsc'      => $finbnk_ifsc,
            'prefix'           => $prefix,
            'account_no'       => $account_no,
            'bulk_import'      => $bulk_import,
            'created_by'       => $created_by_name,
            'created_on'       => $created_on,
            'status'           => $status,
            'data'             => $data,
            'remark'           => $stageremark,
            'pageName'         => $pageName
        ];
    }
}

$rows = [];
$tab = $_POST['tab'];
if ($total_data > 0) {
    while ($fetch = mysqli_fetch_object($statement)) {
        if ($pageName == "Pending_Virtual_Account_Addition") {
            $row = getRowDataPending($con, $fetch, $session_id, $pageName, $tab, $excel_type);
            if ($row) $rows[] = $row;
        } else {
            $row = getRowDataAllMy($con, $fetch, $pageName, $excel_type);
            if ($row) $rows[] = $row;
        }
    }
}
if (count($rows) > 0) {
    $j = 1;
    foreach ($rows as $fetch_data) {
        if (!empty($excel_type)) {
            $row_data = [
                $j,
                $fetch_data['req_no'],
                $fetch_data['subtype_name'],
                $fetch_data['beneficiary_nm'],
                $fetch_data['phone_no'],
                $fetch_data['pan_tan'],
                $fetch_data['gstin'],
                $fetch_data['email'],
                $fetch_data['bank_name'],
                $fetch_data['finbnk_accunt'],
                $fetch_data['finbnkacunt_num'],
                $fetch_data['finbnk_brnch'],
                $fetch_data['finbnk_ifsc'],
                $fetch_data['prefix'],
                $fetch_data['account_no'],
                $fetch_data['bulk_import'],
                $fetch_data['created_by'],
                $fetch_data['created_on'],
                $fetch_data['status'],
                $fetch_data['data'],
                $fetch_data['remark']
            ];
        } else {
            $row_data = [
                $j,
                $fetch_data['req_no'],
                $fetch_data['subtype_name'],
                $fetch_data['beneficiary_nm'],
                $fetch_data['bank_name'],
                $fetch_data['finbnk_accunt'],
                $fetch_data['finbnkacunt_num'],
                $fetch_data['finbnk_brnch'],
                $fetch_data['finbnk_ifsc'],
                $fetch_data['prefix'],
                $fetch_data['account_no'],
                $fetch_data['bulk_import'],
                $fetch_data['created_by'],
                $fetch_data['created_on'],
                $fetch_data['status'],
                $fetch_data['data'],
                $fetch_data['remark']
            ];
        }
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
