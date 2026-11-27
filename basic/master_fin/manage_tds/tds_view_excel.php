<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');

$id = $_GET['id'] ?? '';
if (empty($id)) {
	die('Missing id');
}

$q = mysqli_query($con, "SELECT mt.*, fgs.subtypenm AS grouping_subtype_name, a.fullname as created_by_name FROM master_tds mt LEFT JOIN fin_grouping_subtype fgs ON mt.fin_grouping_subtype_id = fgs.id LEFT JOIN mstr_emp a ON mt.created_by = a.id WHERE mt.id = '".intval($id)."'");
$fetch = mysqli_fetch_object($q);

$filename = 'TDS_Record_'.$id.'.csv';
$file = fopen($filename, 'w');

$datefmt = getdateformat($con);
$created_on = (!empty($fetch->created_at) && $fetch->created_at != '0000-00-00 00:00:00') ? date($datefmt.' g:i A', strtotime($fetch->created_at)) : 'NA';
$status = ($fetch->status == '1') ? 'Active' : 'Inactive';
$subtypenm = !empty($fetch->grouping_subtype_name) ? $fetch->grouping_subtype_name : 'NA';
$created_by_name = !empty($fetch->created_by_name) ? $fetch->created_by_name : 'NA';
$attachment = !empty($fetch->attachment) ? $fetch->attachment : 'No Attachment';
$remarks = !empty($fetch->remarks) ? $fetch->remarks : 'NA';

// Write main record details
fputcsv($file, array('Field', 'Value'));
fputcsv($file, array('Sub Type Name', $subtypenm));
fputcsv($file, array('Status', $status));
fputcsv($file, array('Created By', $created_by_name));
fputcsv($file, array('Created At', $created_on));
fputcsv($file, array('Attachment', $attachment));
fputcsv($file, array('Remarks', $remarks));

fputcsv($file, array());

// Approval Trail header
fputcsv($file, array('Approval Trail'));
$trail_headers = array('Sl.No', 'Status', 'Action By', 'Message', 'Trail Date and Time', 'IP Address');
fputcsv($file, $trail_headers);

// detect last updater
$last_updater_id = null;
$last_update_time = null;
foreach (['updated_by','modified_by','last_updated_by','updated_by_id'] as $fld) {
	if (!empty($fetch->$fld)) { $last_updater_id = $fetch->$fld; break; }
}
foreach (['updated_at','modified_at','last_updated_at'] as $fld) {
	if (!empty($fetch->$fld)) { $last_update_time = $fetch->$fld; break; }
}

$rowno = 1;
if ($last_updater_id) {
	$emp_q = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = " . intval($last_updater_id));
	$emp = mysqli_fetch_object($emp_q);
	$up_name = $emp->fullname ?? 'Unknown';
	$display_time = 'NA';
	if (!empty($last_update_time) && $last_update_time != '0000-00-00 00:00:00') {
		$display_time = date($datefmt.' H:i:s', strtotime($last_update_time));
	}
	fputcsv($file, array($rowno, 'Record Updated', $up_name, 'Updated record values', $display_time, '-'));
	$rowno++;
}

$hist_q = mysqli_query($con, "SELECT * FROM master_tds_history WHERE master_tds_id = " . intval($id) . " ORDER BY id ASC");
while ($row = mysqli_fetch_object($hist_q)) {
	$emp_q = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = " . intval($row->aprvr_id));
	$emp = mysqli_fetch_object($emp_q);
	$empname = $emp->fullname ?? 'Unknown';
	$created_on = (!empty($row->created_at) && $row->created_at != '0000-00-00 00:00:00') ? date($datefmt.' H:i:s', strtotime($row->created_at)) : 'NA';
	$msg = !empty($row->msg) ? $row->msg : 'Not Available';
	$remark = !empty($row->remark) ? $row->remark : 'Not Available';
	fputcsv($file, array($rowno, $remark, $empname, $msg, $created_on, ($row->ip_address ? $row->ip_address : '-')));
	$rowno++;
}

fclose($file);

header('Content-Description: File Transfer');
header('Content-Type: application/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');
readfile($filename);
unlink($filename);
exit;

?>