<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('function.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'ledger_linking_excel.csv';
$file = fopen($filename, 'w');
$column_headers = ["Sl.No.", "Request No", "Company Name", "PAN / TAN", "PAN / TAN No", "GST Treatment", "GST No", "Place of Business", "Contact Person", "Contact Number", "Designation", "Owner", "Contact Number", "From Where", "Created By", "Created On", "Status", "Status Details"];

// Santosh new modification
if ($_POST['type'] != 'allexcel' && $_POST['pageName'] == 'All_Ledger_Linking') {
    $maxApprover    = getmaxapprover($con, "fin_ledger_linking_history", "approve_by", "parent_id", "status", "stage");
    $column_headers = array_merge($column_headers, getApprovalCsvHeaders($maxApprover));
}
$column_headers[] = "Stage Remark";
// end

fputcsv($file, $column_headers);

$type   = $_POST['type'];
$query  = $_POST['query'];
$result = mysqli_query($con, $query);
$total_results = mysqli_num_rows($result);
$i = 1;
if ($total_results > 0) {
    // santosh new modification
    if ($_POST['pageName'] == 'All_Ledger_Linking') {
        $maxStage = getmaxStage($con, "fin_ledger_linking_history", "stage");
    }
    // end santosh
    while ($fetch = mysqli_fetch_object($result)) {
        $row_data = array();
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

        $menuurl        = "finance/Ledger_Linking/ledger_linking_approval.php";
        $menuid         = getMenuById($con, $menuurl);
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
            $approvalData   = getApprovalCsvData($approver_array, $maxApprover);
        }
        // end

        $row_data[] = $i;
        $row_data[] = $req_no;
        $row_data[] = $comp_name;
        $row_data[] = $pan_tan;
        $row_data[] = $pan_tan_no;
        $row_data[] = $gst_treat;
        $row_data[] = $gst_no;
        $row_data[] = $biz_place;
        $row_data[] = $cont_person;
        $row_data[] = $conn_no;
        $row_data[] = $desig;
        $row_data[] = $owner_type;
        $row_data[] = $cont_no;
        $row_data[] = $from_where;
        $row_data[] = $created_by_name;
        $row_data[] = $created_on;
        $row_data[] = $status;
        $row_data[] = $data;
        // santosh new modification
        if ($_POST['pageName'] == 'All_Ledger_Linking') {
            $row_data = array_merge($row_data, $approvalData);
        }
        // end
        $row_data[] = $stageremark;
        fputcsv($file, $row_data);
        if (!empty($type) && $type == "allExcel") {
            $extraData = allExcelPanTan($con, $pan_tan_no);
            if (!empty($extraData)) {
                $column_headers2 = ["", "Sl.No.", "	Group Type", "Company Name", "GSTIN / UIN", $pan_tan, "State", "Phone Number"];
                fputcsv($file, $column_headers2);
                foreach ($extraData as $data) {
                    $row_data1 = [
                        "",
                        $data['slno'],
                        !empty($data['type']) ? $data['type'] : "Not Available",
                        !empty($data['company']) ? $data['company'] : "Not Available",
                        !empty($data['gst_no']) ? $data['gst_no'] : "Not Available",
                        $pan_tan_no,
                        !empty($data['state']) ? $data['state'] : "Not Available",
                        !empty($data['phone']) ? $data['phone'] : "Not Available"
                    ];
                    fputcsv($file, $row_data1);
                }
            }
        }
        $i++;
    }
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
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
