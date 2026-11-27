<?php
// Santosh 01/08/2025
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('fetch_creditors.php');
if (session_id() == "") {
    session_start();
}
$session_id     = $_SESSION['ERP_SESS_ID'];
$filename       = 'Creditor_Blacklisting.csv';
$file           = fopen($filename, 'w');
$query         = $_POST['query'];
$tab           = $_POST['tab'] ?? '';
$pending_count = $_POST['pending_count'] ?? '';
$pageName      = $_POST['pageName'];
$type          = $_POST['type'];
$type_text     = $_POST['typeText'];
$excel_type    = $_POST['excelType'] ?? '';
$statement     = mysqli_query($con, $query);
$total_data    = mysqli_num_rows($statement);
if (!empty($excel_type)) {
    $column_headers = ["Sl.No.", "Request No", "Type", "Company Name", "Contact Person", "Work Phone", "GST Treatment", "GSTIN / UIN", "PAN / TAN", "Created By", "Account Type", "Account No", "Bank Name", "Branch Name ", "IFSC Code", "SWIFT Code", "Email", "Designation", "Attention", "Country", "Address", "City", "State", "Zip_code", "Phone_number", "Created On", "Status", "Status Details", "Stage Remark"];
} else {
    $column_headers = ["Sl.No.", "Request No", "Type", "Company Name", "Contact Person", "Work Phone", "GST Treatment", "GSTIN / UIN", "PAN / TAN", "Created By", "Created On", "Status", "Status Details", "Stage Remark"];
}
fputcsv($file, $column_headers);
function getRowDataPending($con, $fetch, $session_id, $pageName, $tab, $type, $excel_type)
{
    // print_r($fetch);exit;
    $req_no          = $fetch->req_no;
    $subtype_name    = $fetch->subtype_name ?? 'Not Available';;
    $company_name    = $fetch->company_name ?? 'Not Available';;
    $contact_person  = !empty($fetch->contact_person) ? $fetch->contact_person : 'Not Available';
    $contact_number  = !empty($fetch->contact_number) ? $fetch->contact_number : 'Not Available';
    $gst_treatment   = !empty($fetch->gst_treatment) ? $fetch->gst_treatment : 'Not Available';
    $gstin_number    = !empty($fetch->gstin_number) ? $fetch->gstin_number : 'Not Available';
    $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1);
    $created_on      = formatDateTime($fetch->created_on, getdateformat($con) . ' H:i:s');;
    if (!empty($fetch->pan)) {
        $pan_tan       = "PAN : ";
        $pan_tan_list  = $fetch->pan;
    } else {
        $pan_tan       = "TAN : ";
        $pan_tan_list  = $fetch->tan;
    }
    $company_name     = $company_name . ($fetch->gstin_number || $pan_tan_list ? "(" : "") . ($fetch->gstin_number ? "GSTIN / UIN : " . $fetch->gstin_number . "," : "") . ($pan_tan_list ? $pan_tan . $pan_tan_list : "") . ($fetch->gstin_number || $pan_tan_list ? ")" : "");
    $table     = 'fin_creditor_blacklisting_history';
    $fieldname = 'parent_id';
    $refid     = $fetch->id;
    $getfield  = "sts_remark";
    $statuscol = 'status';
    /* function to get status */
    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $url            = "master_fin/Manage_Creditor_Blacklisting/pending_creditor_blacklisting.php?type=" . $type;
    $menuid         = getMenuById($con, $url);
    $stage_no       = $fetch->stage_no;
    $stat           = $fetch->apv_status;
    $org_id         = $fetch->org_id;
    $prj_id         = $fetch->prj_id;
    $subprj_id      = $fetch->subprj_id;
    $empid          = $fetch->created_by;
    $deptid         = getdeptid($con, $empid);
    $request_amount = '';
    $getfield_id    = 'approve_by';
    $tblid          = 'id';
    $stage_nm       = "stage";
    $group_id_name  = 'group_id';
    $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
    $groupid        = getDbResult($con, 'group_id', $table, $where);
    $maintable      = 'fin_creditor_blacklisting';
    $maintbl_status = 'apv_status';
    $maintbl_stage  = 'stage_no';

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
    // When isPending is true or ispending == 'pending', session_id must be in approverarray
    // Only the session user who is an approver can see the row
    if (!in_array($session_id, $approverarray) && $tab == 'pending') {
        return null;
    } else {
        if (!empty($excel_type)) {
            $allExcel_values = allExcelXtraRecords($con, $fetch->id);
            return [
                'req_no'           => htmlspecialchars($req_no),
                'subtype_name'     => htmlspecialchars($subtype_name),
                'company_name'     => htmlspecialchars($company_name),
                'contact_person'   => htmlspecialchars($contact_person),
                'contact_number'   => htmlspecialchars($contact_number),
                'gst_treatment'    => htmlspecialchars($gst_treatment),
                'gstin_number'     => htmlspecialchars($gstin_number),
                'pan_tan'          => htmlspecialchars(!empty($pan_tan_list) ? $pan_tan . $pan_tan_list : 'Not Available'),
                'created_by'       => htmlspecialchars($created_by_name),
                // Excel extra values 
                'allExcel_accunt_type' => safeValue($allExcel_values['account_type']),
                'allExcel_account_no'  => safeValue($allExcel_values['account_no']),
                'allExcel_banknm'      => safeValue($allExcel_values['bank_name']),
                'allExcel_branchnam'   => safeValue($allExcel_values['branch_name']),
                'allExcel_domtic_ifsc' => safeValue($allExcel_values['ifsc']),
                'allExcel_swift_code'  => safeValue($allExcel_values['swift']),
                'allExcel_email'       => safeValue($allExcel_values['email']),
                'allExcel_designation' => safeValue($allExcel_values['designation']),
                'allExcel_attention'   => safeValue($allExcel_values['attention']),
                'allExcel_country'     => safeValue($allExcel_values['country']),
                'allExcel_address'     => safeValue($allExcel_values['address']),
                'allExcel_city'        => safeValue($allExcel_values['city']),
                'allExcel_state'       => safeValue(fetchState($con, $allExcel_values['state'])),
                'allExcel_zip_code'    => safeValue($allExcel_values['zip_code']),
                'allExcel_phone_number' => safeValue($allExcel_values['phone_number']),
                //
                'created_on'     => $created_on,
                'status'         => $status,
                'data'           => $data,
                'remark'         => $stageremark,
                'pageName'       => $pageName
            ];
        } else {
            return [
                'req_no'           => htmlspecialchars($req_no),
                'subtype_name'     => htmlspecialchars($subtype_name),
                'company_name'     => htmlspecialchars($company_name),
                'contact_person'   => htmlspecialchars($contact_person),
                'contact_number'   => htmlspecialchars($contact_number),
                'gst_treatment'    => htmlspecialchars($gst_treatment),
                'gstin_number'     => htmlspecialchars($gstin_number),
                'pan_tan'          => htmlspecialchars(!empty($pan_tan_list) ? $pan_tan . $pan_tan_list : 'Not Available'),
                'created_by'       => htmlspecialchars($created_by_name),
                'created_on'       => $created_on,
                'status'           => $status,
                'data'             => $data,
                'remark'           => $stageremark,
                'pageName'         => $pageName
            ];
        }
    }
}
function getRowDataAllMy($con, $fetch, $pageName, $type, $excel_type)
{
    $req_no          = $fetch->req_no;
    $subtype_name    = $fetch->subtype_name ?? 'Not Available';;
    $company_name    = $fetch->company_name ?? 'Not Available';
    $contact_person  = !empty($fetch->contact_person) ? $fetch->contact_person : 'Not Available';
    $contact_number  = !empty($fetch->contact_number) ? $fetch->contact_number : 'Not Available';
    $gst_treatment   = !empty($fetch->gst_treatment) ? $fetch->gst_treatment : 'Not Available';
    $gstin_number    = !empty($fetch->gstin_number) ? $fetch->gstin_number : 'Not Available';
    $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1);
    $created_on      = formatDateTime($fetch->created_on, getdateformat($con) . ' H:i:s');
    if (!empty($fetch->pan)) {
        $pan_tan       = "PAN : ";
        $pan_tan_list  = $fetch->pan;
    } else {
        $pan_tan       = "TAN : ";
        $pan_tan_list  = $fetch->tan;
    }
    $company_name     = $company_name . ($fetch->gstin_number || $pan_tan_list ? "(" : "") . ($fetch->gstin_number ? "GSTIN / UIN : " . $fetch->gstin_number . "," : "") . ($pan_tan_list ? $pan_tan . $pan_tan_list : "") . ($fetch->gstin_number || $pan_tan_list ? ")" : "");
    $table       = 'fin_creditor_blacklisting_history';
    $fieldname   = 'parent_id';
    $refid       = $fetch->id;
    $getfield    = "sts_remark";
    $statuscol   = 'status';
    $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $url         = "master_fin/Manage_Creditor_Blacklisting/pending_creditor_blacklisting.php?type=" . $type;
    $menuid      = getMenuById($con, $url);
    $stage_no    = $fetch->stage_no;
    $stat        = $fetch->apv_status;
    $org_id      = $fetch->org_id;
    $prj_id      = $fetch->prj_id;
    $subprj_id   = $fetch->subprj_id;
    $empid       = $fetch->created_by;
    $deptid      = getdeptid($con, $empid);
    $request_amt = '';
    $getfield_id = 'approve_by';
    $tblid       = 'id';
    $stage_nm    = "stage";
    $group_id_name  = 'group_id';
    $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
    $groupid        = getDbResult($con, 'group_id', $table, $where);
    $maintable      = 'fin_creditor_blacklisting';
    $maintbl_status = 'apv_status';
    $maintbl_stage  = 'stage_no';

    // Status text
    if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
    } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
    }
    // Stage remark
    $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amt);
    if (!empty($excel_type)) {
        $allExcel_values = allExcelXtraRecords($con, $fetch->id);
        return [
            'req_no'           => htmlspecialchars($req_no),
            'subtype_name'     => htmlspecialchars($subtype_name),
            'company_name'     => htmlspecialchars($company_name),
            'contact_person'   => htmlspecialchars($contact_person),
            'contact_number'   => htmlspecialchars($contact_number),
            'gst_treatment'    => htmlspecialchars($gst_treatment),
            'gstin_number'     => htmlspecialchars($gstin_number),
            'pan_tan'          => htmlspecialchars(!empty($pan_tan_list) ? $pan_tan . $pan_tan_list : 'Not Available'),
            'created_by'       => htmlspecialchars($created_by_name),
            // Excel extra values 
            'allExcel_accunt_type' => safeValue($allExcel_values['account_type']),
            'allExcel_account_no'  => safeValue($allExcel_values['account_no']),
            'allExcel_banknm'      => safeValue($allExcel_values['bank_name']),
            'allExcel_branchnam'   => safeValue($allExcel_values['branch_name']),
            'allExcel_domtic_ifsc' => safeValue($allExcel_values['ifsc']),
            'allExcel_swift_code'  => safeValue($allExcel_values['swift']),
            'allExcel_email'       => safeValue($allExcel_values['email']),
            'allExcel_designation' => safeValue($allExcel_values['designation']),
            'allExcel_attention'   => safeValue($allExcel_values['attention']),
            'allExcel_country'     => safeValue($allExcel_values['country']),
            'allExcel_address'     => safeValue($allExcel_values['address']),
            'allExcel_city'        => safeValue($allExcel_values['city']),
            'allExcel_state'       => safeValue(fetchState($con, $allExcel_values['state'])),
            'allExcel_zip_code'    => safeValue($allExcel_values['zip_code']),
            'allExcel_phone_number' => safeValue($allExcel_values['phone_number']),
            //
            'created_on'     => $created_on,
            'status'         => $status,
            'data'           => $data,
            'remark'         => $stageremark,
            'pageName'       => $pageName
        ];
    } else {
        return [
            'req_no'           => htmlspecialchars($req_no),
            'subtype_name'     => htmlspecialchars($subtype_name),
            'company_name'     => htmlspecialchars($company_name),
            'contact_person'   => htmlspecialchars($contact_person),
            'contact_number'   => htmlspecialchars($contact_number),
            'gst_treatment'    => htmlspecialchars($gst_treatment),
            'gstin_number'     => htmlspecialchars($gstin_number),
            'pan_tan'          => htmlspecialchars(!empty($pan_tan_list) ? $pan_tan . $pan_tan_list : 'Not Available'),
            'created_by'       => htmlspecialchars($created_by_name),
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
        if ($pageName == "Pending_Creditor_Blacklisting") {
            $row = getRowDataPending($con, $fetch, $session_id, $pageName, $tab, $type, $excel_type);
            if ($row) $rows[] = $row;
        } else {
            $row = getRowDataAllMy($con, $fetch, $pageName, $type, $excel_type);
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
                $fetch_data['company_name'],
                $fetch_data['contact_person'],
                $fetch_data['contact_number'],
                $fetch_data['gst_treatment'],
                $fetch_data['gstin_number'],
                $fetch_data['pan_tan'],
                $fetch_data['created_by'],
                $fetch_data['allExcel_accunt_type'],
                $fetch_data['allExcel_account_no'],
                $fetch_data['allExcel_banknm'],
                $fetch_data['allExcel_branchnam'],
                $fetch_data['allExcel_domtic_ifsc'],
                $fetch_data['allExcel_swift_code'],
                $fetch_data['allExcel_email'],
                $fetch_data['allExcel_designation'],
                $fetch_data['allExcel_attention'],
                $fetch_data['allExcel_country'],
                $fetch_data['allExcel_address'],
                $fetch_data['allExcel_city'],
                $fetch_data['allExcel_state'],
                $fetch_data['allExcel_zip_code'],
                $fetch_data['allExcel_phone_number'],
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
                $fetch_data['company_name'],
                $fetch_data['contact_person'],
                $fetch_data['contact_number'],
                $fetch_data['gst_treatment'],
                $fetch_data['gstin_number'],
                $fetch_data['pan_tan'],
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
