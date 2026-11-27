<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'];

$filename = 'manage_TDS_all_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Sub Type Name", "Remarks", "Attachment", "Created By", "Created On", "Status");
fputcsv($file, $column_headers);

$page_type = $_POST['page_type'] ?? '';
$sesid = $_POST['sesid'] ?? $sessionid;
$query = $_POST['query'] ?? '';
if (trim($query) == '') {
    $query = "SELECT x.*, a.`fullname` FROM master_tds x LEFT JOIN mstr_emp a ON x.`created_by` = a.`id` ORDER BY x.`id` DESC";
}

$url = "master_fin/manage_tds/mng_pending_tds.php";
$menuid = getMenuById($con, $url);
$result = mysqli_query($con, $query);

$i = 1;
if ($result) {
    while ($fetch = mysqli_fetch_object($result)) {
        $stat = $fetch->aprvl_status;
        $stage_no = $fetch->stage;
        $refid = $fetch->id;
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $project_id = "";
        $subproj_id = "";
        $orgn_id = "";
        $request_amount = "";
        $table = "master_tds_history";
        $fieldname = "master_tds_id";
        $refcolmn = "aprvl_status";
        $stage_nm = "aprvl_stage";
        $getfield_id = "aprvr_id";
        $group_id_nm = "group_id";
        $stagenocol = "aprvl_stage";
        $statuscol = "aprvl_status";
        $main_table_nm = 'master_tds';
        $main_table_stat_nm = 'aprvl_status';
        $main_table_stg_nm = 'stage';
        $tblid = 'id';
        $getfield = "remark";

        $where = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);
        $approver_array = [];
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);
        $approver_array[] = $employeeid;
        $approval_status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

        if ($stat == 0 || $stat == 2) {
            $status_details = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
        } else {
           // $status_details = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
        }

        //$parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stagenocol, $statuscol, $request_amount);
        $datefomat = getdateformat($con);
        $created_on = (!empty($fetch->created_at) && $fetch->created_at != '0000-00-00 00:00:00') ? date($datefomat, strtotime($fetch->created_at)) : '-';
        $active_status = ($fetch->status == '1') ? 'Active' : 'In Active';

        if ($page_type == 'pending') {
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sesid, $approver_values)) {
                $data = array($i, $fetch->subtypenm, $fetch->remarks, $fetch->attachment, $fetch->fullname, $created_on, $active_status);
                fputcsv($file, $data);
                $i++;
            }
        } else {
            $data = array($i, $fetch->subtypenm, $fetch->remarks, $fetch->attachment, $fetch->fullname, $created_on, $active_status);
            fputcsv($file, $data);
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
?>
