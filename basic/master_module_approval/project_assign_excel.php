<?php
require_once('../auth.php');
require_once('../config.php');

// Read filters (no output here — just capture values)
$date1 = isset($_GET['date1']) ? $_GET['date1'] : '';
$date2 = isset($_GET['date2']) ? $_GET['date2'] : '';

$filename = 'Mstr_Approval-Project_Assign.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Project", "Sub-Project", "Unit Name", "Zone name", "Segment name", "Factory name", "Assigned By", "Assigned On");
fputcsv($file, $column_headers);

//!-- <<<<--- CONDITION --->>>>
if ($date1 != "" && $date2 != "") {
    $dateS = "CAST(created_on AS date) BETWEEN '" . mysqli_real_escape_string($con, $date1) . "' AND '" . mysqli_real_escape_string($con, $date2) . "'";
} else {
    $dateS = '1=1';
}

if (isset($_GET['zname']) && $_GET['zname'] != "") {
    $znameS = "zone_id = '" . mysqli_real_escape_string($con, $_GET['zname']) . "'";
} else {
    $znameS = '1=1';
}
if (isset($_GET['facname']) && $_GET['facname'] != "") {
    $facnameS = "factory_id = '" . mysqli_real_escape_string($con, $_GET['facname']) . "'";
} else {
    $facnameS = '1=1';
}
if (isset($_GET['segname']) && $_GET['segname'] != "") {
    $segnameS = "segment_id = '" . mysqli_real_escape_string($con, $_GET['segname']) . "'";
} else {
    $segnameS = '1=1';
}
if (isset($_GET['uname']) && $_GET['uname'] != "") {
    $unameS = "bsnsunit_id = '" . mysqli_real_escape_string($con, $_GET['uname']) . "'";
} else {
    $unameS = '1=1';
}
if (isset($_GET['pname']) && $_GET['pname'] != "") {
    $pnameS = "prj_id = '" . mysqli_real_escape_string($con, $_GET['pname']) . "'";
} else {
    $pnameS = '1=1';
}
if (isset($_GET['spname']) && $_GET['spname'] != "") {
    $spnameS = "subprj_id = '" . mysqli_real_escape_string($con, $_GET['spname']) . "'";
} else {
    $spnameS = '1=1';
}
if (isset($_GET['assn_by']) && $_GET['assn_by'] != "") {
    $assn_byS = "assign_by = '" . mysqli_real_escape_string($con, $_GET['assn_by']) . "'";
} else {
    $assn_byS = '1=1';
}

////////////////////////////////////////////////////////////////////

$sql = "SELECT * FROM `module_prj_assignment` WHERE $dateS AND $unameS AND $znameS AND $segnameS AND $facnameS AND $pnameS AND $spnameS AND $assn_byS AND `status` = '1' ORDER BY id DESC";
$query = mysqli_query($con, $sql);

$i = 1;
while ($fetch = mysqli_fetch_object($query)) {
    $prjname = mysqli_query($con, "SELECT * FROM prj_project WHERE id ='$fetch->prj_id'");
    $fetch_project = mysqli_fetch_object($prjname);
    $a = $fetch_project->pname ?? '';

    $subproject = mysqli_query($con, "SELECT * FROM prj_subproject WHERE id ='$fetch->subprj_id'");
    $fetch_subproject = mysqli_fetch_object($subproject);
    $b = $fetch_subproject->spname ?? '';

    $unit = mysqli_query($con, "SELECT * FROM `module_bsns_unit` WHERE id ='$fetch->bsnsunit_id'");
    $fetch_unit = mysqli_fetch_object($unit);
    $c = $fetch_unit->unit_name ?? '';

    $zone = mysqli_query($con, "SELECT * FROM `module_zone` WHERE id ='$fetch->zone_id'");
    $fetch_zone = mysqli_fetch_object($zone);
    $d = $fetch_zone->zone_name ?? '';

    $segment = mysqli_query($con, "SELECT * FROM `module_segment` WHERE id ='$fetch->segment_id'");
    $fetch_segment = mysqli_fetch_object($segment);
    $g = $fetch_segment->segment_name ?? '';

    $factory = mysqli_query($con, "SELECT * FROM `crmwtp_factory` WHERE id ='$fetch->factory_id'");
    $fetch_factory = mysqli_fetch_object($factory);
    $h = $fetch_factory->factory_name ?? '';

    $ass = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id ='$fetch->assign_by'");
    $fetch_ass = mysqli_fetch_object($ass);
    $e = $fetch_ass->fullname ?? '';

    $f = $fetch->created_on;

    $data = array($i, $a, $b, $c, $d, $g, $h, $e, $f);
    fputcsv($file, $data);
    $i++;
}

fclose($file);

// Download — headers must be the FIRST output of the script
header("Content-Description: File Transfer");
header("Content-Type: application/csv");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Length: " . filesize($filename));
header("Pragma: public");

readfile($filename);
unlink($filename);
exit();