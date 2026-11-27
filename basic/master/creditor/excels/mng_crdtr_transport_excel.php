<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'Manage_Creditor_Transport.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Primary Contact", "Company Name", "Sub Type", "Customer Phone Number", "GST Treatment", "GSTIN / UIN", "Created By", "Created On", "Status", "Status Details");
// santosh
$maxApprover    = getmaxapprover($con, "prj_creditor_history_details", "created_by", "parent_id", "act_status", "stage_no");
$column_headers = array_merge($column_headers, getApprovalCsvHeaders($maxApprover));
// end
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$trnsprt_type = $_POST['trnsprt_type'];
$_SESSION['pgNum'] = $page;
$_SESSION['trnsprt_type'] = $trnsprt_type;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";

if ($pageName == "mng_crdtr_transport") {
    $url = "master/creditor/mngcreditor.php";
    $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
        $i = 1;
        // santosh new modification
        $maxStage = getmaxStage($con, "prj_creditor_history_details", "stage_no");
        // end santosh
        while ($fetch = mysqli_fetch_object($statement)) {
            $stat = $fetch->tport_status;
            $stage_no = $fetch->stage_no;
            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $table = "prj_creditor_history_details";
            $fieldname = "parent_id";
            $refid = $fetch->id;
            $refcolmn = "act_status";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $approver_array = [];
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            $approver_array[] = $employeeid;

            $stage_nm = 'stage_no';
            $getfield_id = 'created_by';
            $orgn_id = '';
            $group_id_nm = '';
            $group_id = '';
            $maintable = '';
            $maintable_status = '';
            $maintable_stage = '';

            if ($stat == 0) {
                $status = 'Request Raised';
                $color = 'color:orange';
            } else {
                $getfield = "remarks";
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                $color = 'color:green';
            }
            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid, $table, $fieldname, $getfield_id, $refcolmn, 'id', $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id, $maintable, $maintable_status, $maintable_stage);
                $color1 = 'color:Red';
            } else {
                $data = statuswithother($con, 'prj_creditor_history_details', 'parent_id', $fetch->id, $stat, 'created_by');
                $color1 = 'color:Green';
            }

            // santosh new modification
            $approver_array = getApprover_delay($con, $table, $fieldname, $refcolmn, $stage_nm, $getfield_id, 'created_at', $refid);
            $approvalData   = getApprovalCsvData($approver_array, $maxApprover);
            // end

            if ($trnsprt_type == 'pending') {
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values)) {
                    $data = array($i, "ErpTra_" . $refid, $fetch->transport_person, $fetch->transport_name, $fetch->subtypenm, $fetch->transport_contact, $fetch->gsttreat, $fetch->gstin, getAllemployeedetails($con, $fetch->created_by, true), $fetch->created_on, $status, $data);
                    $data = array_merge($data, $approvalData);
                    fputcsv($file, $data);
                    $i++;
                }
            } else {
                $data = array($i, "ErpTra_" . $refid, $fetch->transport_person, $fetch->transport_name, $fetch->subtypenm, $fetch->transport_contact, $fetch->gsttreat, $fetch->gstin, getAllemployeedetails($con, $fetch->created_by, true), $fetch->created_on, $status, $data);
                $data = array_merge($data, $approvalData);
                fputcsv($file, $data);
                $i++;
            }
        }
    }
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
