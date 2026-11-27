<?php
require_once('../../auth.php');
require_once('../../config.php');

header('Content-Type: application/json');

if(isset($_GET['parent_id']) && !empty($_GET['parent_id'])) {
    $parent_id = intval($_GET['parent_id']);

    $query  = "SELECT `cin_no`, `org_cd` FROM `prj_organisation` WHERE `id` = '$parent_id' LIMIT 1";
    $result = mysqli_query($con, $query);

    if($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode([
            'status'  => 1,
            'cin_no'  => $row['cin_no'],
            'org_cd'  => $row['org_cd']
        ]);
    } else {
        echo json_encode(['status' => 0]);
    }
} else {
    echo json_encode(['status' => 0]);
}
?>