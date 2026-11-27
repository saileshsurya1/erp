<?php
require_once('../../auth.php');
require_once('../../config.php');

$search = isset($_GET['q']) ? mysqli_real_escape_string($con, $_GET['q']) : '';

$sql = mysqli_query($con, "SELECT id, fullname FROM `mstr_emp`
                            WHERE `status`='1' AND fullname LIKE '%$search%'
                            ORDER BY fullname ASC LIMIT 20");

$results = [];
while ($row = mysqli_fetch_object($sql)) {
    $results[] = ['id' => $row->id, 'text' => $row->fullname];
}

header('Content-Type: application/json');
echo json_encode(['results' => $results]);
?>