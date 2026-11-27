<?php
// get_project_org.php
require_once('../../config.php');

header('Content-Type: application/json');

$pid = isset($_POST['project_id']) ? (int)$_POST['project_id'] : 0;
if ($pid <= 0) { echo json_encode([]); exit; }

$sql = "
  SELECT o.id AS org_id, o.organisation AS org_name
  FROM prj_project p
  JOIN prj_organisation o ON p.ptype_org = o.id
  WHERE p.id = $pid
  LIMIT 1
";
$q = mysqli_query($con, $sql);
if ($q && $row = mysqli_fetch_assoc($q)) {
  echo json_encode([
    'org_id'   => $row['org_id']
  ]);
} else {
  echo json_encode([]);
}
