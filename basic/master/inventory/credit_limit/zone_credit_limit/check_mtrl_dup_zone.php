<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');

$zone_id    = isset($_POST['zone_id']) ? $_POST['zone_id'] : '';
$mtrl_id    = isset($_POST['mtrl_id']) ? $_POST['mtrl_id'] : '';
$exclude_id = isset($_POST['exclude_id']) && $_POST['exclude_id'] != '' ? (int) $_POST['exclude_id'] : 0;

$response = ['duplicate' => false];

if ($zone_id !== '' && $mtrl_id !== '') {
    $zone_id_esc = mysqli_real_escape_string($con, $zone_id);
    $mtrl_id_esc = mysqli_real_escape_string($con, $mtrl_id);

    $qry = "SELECT c.id, c.req_no, c.status
            FROM invt_zone_crdlmt c
            INNER JOIN invt_zone_crdlmt_mtrl m ON m.par_id = c.id
            WHERE c.zone_name = '$zone_id_esc'
            AND m.mtrl_name = '$mtrl_id_esc'
            AND c.status NOT IN (1,6)
            AND c.id != '$exclude_id'
            LIMIT 1";

    $res = mysqli_query($con, $qry);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $response['duplicate'] = true;
        $response['req_id']    = $row['req_no'];
        $response['status']    = $row['status'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);