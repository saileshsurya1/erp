<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

$filename = 'manage_Sub_type_with_all_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Reference No.", "Sub Type Name", "Under Groupping Name", "Groupping Type Name", "Indivisual/Link With Master Table", "Created On", "Created By", "Approval Status", "Approval Details");
fputcsv($file, $column_headers);

$query = $_POST['query'];
$subgrptyp_type = $_POST['subgrptyp_type'];
$result = mysqli_query($con, $query);

$total_results = mysqli_num_rows($result);
if ($total_results == 0) {
    $Error_message = "NO RECORDS FOUND.";
}
$i = 1;

while ($fetch = mysqli_fetch_object($result)) {
    $url = "finance/grouping/mngsubtype.php";
    $menuid = getMenuById($con, $url);
    $fetch->typenm;
    $stat = $fetch->status;
    $stage_no = $fetch->stage_no;
    $table = "fin_grouping_subtype_hstry_dtls";
    $fieldname = "parent_id";
    $refcolmn = "approve_status";
    $empid = $fetch->created_by;
    $deptid = getdeptid($con, $empid);
    $approver_array = [];
    $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
    $approver_array[] = $employeeid;
    if ($stat == 0) {
        $status = 'Request Raised';
        $color = 'color:orange';
    } else {
        $getfield = "remark";
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
        $color = 'color:green';
    }
    if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
        $color1 = 'color:Red';
    } else {
        $data = statuswithother($con, 'fin_grouping_subtype_hstry_dtls', 'parent_id', $fetch->id, $stat, 'created_by');
        $color1 = 'color:Green';
    }
    $approver_values = explode(',', $employeeid);
    $undgr = $fetch->undergrp;
    $typnmid = $fetch->grptypnm;
    $grouppingTypeName = '';

    if ($undgr == "Head") {
        $hdqr = mysqli_query($con, "SELECT `id`, `headnm` FROM `fin_grouping_head` WHERE `id`='$typnmid'");
        if ($hdqr && mysqli_num_rows($hdqr) > 0) {
            $fchhd = mysqli_fetch_object($hdqr);
            $grouppingTypeName = $fchhd->headnm . " ($undgr)";
        }
    } elseif ($undgr == "Group") {
        $grpqr = mysqli_query($con, "SELECT x.id, x.groupnm, y.headnm FROM `fin_grouping_group` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` WHERE x.`id`='$typnmid'");
        if ($grpqr && mysqli_num_rows($grpqr) > 0) {
            $fchgrp = mysqli_fetch_object($grpqr);
            $grouppingTypeName = $fchgrp->groupnm . " ($undgr) -> " . $fchgrp->headnm . " (Head)";
        }
    } elseif ($undgr == "Sub Group") {
        $sbgrqr = mysqli_query($con, "SELECT x.id, x.subgrpnm, g.groupnm, y.headnm FROM `fin_grouping_subgroup` x INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` WHERE x.`id`='$typnmid'");
        if ($sbgrqr && mysqli_num_rows($sbgrqr) > 0) {
            $fchsbgrp = mysqli_fetch_object($sbgrqr);
            $grouppingTypeName = $fchsbgrp->subgrpnm . " ($undgr) -> " . $fchsbgrp->groupnm . " (Group) -> " . $fchsbgrp->headnm . " (Head)";
        }
    } elseif ($undgr == "Type") {
        $typqr = mysqli_query($con, "SELECT x.id, x.typenm, y.headnm, g.groupnm, s.subgrpnm FROM `fin_grouping_type` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` WHERE x.`id`='$typnmid'");
        if ($typqr && mysqli_num_rows($typqr) > 0) {
            $fchtyp = mysqli_fetch_object($typqr);
            $grouppingTypeName = $fchtyp->typenm . " ($undgr) -> " . $fchtyp->subgrpnm . " (Sub Group) -> " . $fchtyp->groupnm . " (Group) -> " . $fchtyp->headnm . " (Head)";
        }
    }
    $tblnm = $fetch->lnkwith;
    $mstr_tbl_id = $fetch->mstr_tbl_id;
    $linkWithMasterTable = '';
    if ($tblnm != '') {
        if ($tblnm != 'Indivisual') {
            $prpsqr = mysqli_query($con, "SELECT `purpose_for` FROM `all_master_tables` WHERE `id`='$mstr_tbl_id'");
            if ($prpsqr && mysqli_num_rows($prpsqr) > 0) {
                $fthprps = mysqli_fetch_object($prpsqr);
                $linkWithMasterTable = $fthprps->purpose_for;
            }
        } else {
            $linkWithMasterTable = $tblnm;
        }
    }
    if ($subgrptyp_type == 'approve') {
        $data = array($i, 'ERPSUB_' . $fetch->id, $fetch->subtypenm, $fetch->undergrp, $grouppingTypeName, $linkWithMasterTable, $fetch->created_on, $fetch->fullname, $status, $data);
        fputcsv($file, $data);
    } else if ($subgrptyp_type == 'reject') {
        $data = array($i, 'ERPSUB_' . $fetch->id, $fetch->subtypenm, $fetch->undergrp, $grouppingTypeName, $linkWithMasterTable, $fetch->created_on, $fetch->fullname, $status, $data);
        fputcsv($file, $data);
    } else if ($subgrptyp_type == 'recheck') {
        $data = array($i, 'ERPSUB_' . $fetch->id, $fetch->subtypenm, $fetch->undergrp, $grouppingTypeName, $linkWithMasterTable, $fetch->created_on, $fetch->fullname, $status, $data);
        fputcsv($file, $data);
    } else if ($subgrptyp_type == 'hold') {
        $data = array($i, 'ERPSUB_' . $fetch->id, $fetch->subtypenm, $fetch->undergrp, $grouppingTypeName, $linkWithMasterTable, $fetch->created_on, $fetch->fullname, $status, $data);
        fputcsv($file, $data);
    } else if (in_array($sessionid, $approver_values)) {
        $data = array($i, 'ERPSUB_' . $fetch->id, $fetch->subtypenm, $fetch->undergrp, $grouppingTypeName, $linkWithMasterTable, $fetch->created_on, $fetch->fullname, $status, $data);
        fputcsv($file, $data);
    } else {
        $data = array($i, 'ERPSUB_' . $fetch->id, $fetch->subtypenm, $fetch->undergrp, $grouppingTypeName, $linkWithMasterTable, $fetch->created_on, $fetch->fullname, $status, $data);
        fputcsv($file, $data);
    }
    $i++;
}
fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
unlink($filename);
exit();
