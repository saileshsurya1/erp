<?php
require_once('../../auth.php');
require_once('../../config.php');
header('Content-Type: application/json');

$subtype_id = $_POST['subtype_id'] ?? 0;

if (!$subtype_id) {
    echo json_encode(['status' => 0]);
    exit;
}

$q = mysqli_query($con, "
    SELECT sg.org_id, sg.prj_id, sg.subprj_id,
           o.organisation AS org_name,
           p.pname AS prj_name,
           sp.spname AS subprj_name
    FROM fin_grouping_subtype sg
    LEFT JOIN prj_organisation o ON o.id = sg.org_id
    LEFT JOIN prj_project p ON p.id = sg.prj_id
    LEFT JOIN prj_subproject sp ON sp.id = sg.subprj_id
    WHERE sg.id = '$subtype_id'
");

if ($q && $row = mysqli_fetch_object($q)) {
    echo json_encode([
        'status' => 1,
        'org_id' => $row->org_id,
        'org_name' => $row->org_name ?? 'Not Available',
        'prj_id' => $row->prj_id,
        'prj_name' => $row->prj_name ?? 'Not Available',
        'subprj_id' => $row->subprj_id,
        'subprj_name' => $row->subprj_name ?? 'Not Available'
    ]);
} else {
    echo json_encode(['status' => 0]);
}
