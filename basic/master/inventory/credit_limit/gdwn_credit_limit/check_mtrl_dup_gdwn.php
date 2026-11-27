<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');

$gdwn_id    = isset($_POST['gdwn_id']) ? $_POST['gdwn_id'] : '';
$mtrl_id    = isset($_POST['mtrl_id']) ? $_POST['mtrl_id'] : '';
$exclude_id = isset($_POST['exclude_id']) && $_POST['exclude_id'] != '' ? (int) $_POST['exclude_id'] : 0;

$response = ['duplicate' => false];

if ($gdwn_id !== '' && $mtrl_id !== '') {
    $gdwn_id_esc = mysqli_real_escape_string($con, $gdwn_id);
    $mtrl_id_esc = mysqli_real_escape_string($con, $mtrl_id);

    $qry = "SELECT c.id, c.req_id, c.status
            FROM invt_gdwn_crdlmt c
            INNER JOIN invt_gdwn_crdlmt_mtrl m ON m.par_id = c.id
            WHERE c.gdwn_name = '$gdwn_id_esc'
            AND m.mtrl_name = '$mtrl_id_esc'
            AND c.status NOT IN (1,6)
            AND c.id != '$exclude_id'
            LIMIT 1";

    $res = mysqli_query($con, $qry);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $response['duplicate'] = true;
        $response['req_id']    = $row['req_id'];
        $response['status']    = $row['status'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);

?>