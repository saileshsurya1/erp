<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'all_lawyer_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Lawyer Name", "Lawyer Type", "Licence Number", "Phone No", "Email Id", "Bar Association Address", "Other Details", "Bank Account Number", "IFSC Code", "Bank Name", "Created By", "Created On", "Status", "Status Details");

// ADDED: history table config (header + row dono me same use hoga)
$hist_table = "leg_lawyer_history_dtls";
$hist_ref = "crt_lawyr_id";
$hist_status = "check_status";
$hist_stage = "stage_no";
$hist_action_by = "created_by";

// ADDED: max approver nikalo aur approval headers merge karo
$maxApprover = getmaxapprover($con, $hist_table, $hist_action_by, $hist_ref, $hist_status, $hist_stage);
$approvalHeading = getApprovalCsvHeaders($maxApprover);
$column_headers = array_merge($column_headers, $approvalHeading);

fputcsv($file, $column_headers);
$query = $_POST['query'];
$lawyr_type = $_POST['lawyr_type'];
$pageName = $_POST['pageName'];
$_SESSION['lawyr_type'] = $lawyr_type;
$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

if ($pageName == "crt_lwyr") {
    $url = "master/legal/create_lawyer/lawyer_apprvl.php?lawyr_type=pending";
    $menuid = getMenuById($con, $url);
    if ($total_data > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $stat = $fetch->status;
            $stage_no = $fetch->stage_no;
            $dt1 = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt1));
            $dtntm = explode(" ", $dt1);

            $histry_dtls = "leg_lawyer_history_dtls";
            $refcol_nm = "crt_lawyr_id";
            $refid = $fetch->id;
            $refcolmn = "check_status";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            $tblid = "id";
            $dtlsapprovercol = "created_by";
            $hstg_nm = "stage_no";
            $approver_array = [];
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            $approver_array[] = $employeeid;

            if ($stat == 0) {
                $status = 'Request Raised';
                $color = 'color:orange';
            } else {
                $getfield = "remarks";
                $status = getstatus($con, $histry_dtls, $refcol_nm, $refid, $getfield, $refcolmn);
                $color = 'color:green';
            }
            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $histry_dtls, $refcol_nm, $dtlsapprovercol, $refcolmn, $tblid, $refid, $hstg_nm);
                $color1 = 'color:Red';
            } else {
                $data = statuswithother($con, 'leg_lawyer_history_dtls', 'crt_lawyr_id', $refid, $stat, 'created_by', 'check_status');
                $color1 = 'color:Green';
            }

            $lineData = array($i, $fetch->lawyer_name, $fetch->lawyer_type, $fetch->licence_no, $fetch->phone_no, $fetch->email_id, $fetch->bar_assoctn_addrss, $fetch->other_dtls, $fetch->bank_accnt_no, $fetch->ifsc_code, $fetch->bank_nm, getAllemployeedetails($con, $fetch->created_by, true), $dts . " " . $dtntm[1], $status, $data);

            // ADDED: approver-wise delay data row me merge karo
            $approver_delay_array = getApprover_delay($con, $hist_table, $hist_ref, $hist_status, $hist_stage, $hist_action_by, 'created_on', $refid);
            $approvalData = getApprovalCsvData($approver_delay_array, $maxApprover);
            $lineData = array_merge($lineData, $approvalData);

            fputcsv($file, $lineData);
            $i++;
        }
    }
}

fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
unlink($filename);
exit();