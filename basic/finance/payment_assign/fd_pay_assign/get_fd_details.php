<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
if (isset($_GET['fdno'])) {
    $fdno = $_GET['fdno'];
    // Fetch operator details
    $response = array();
    // start 15-09-2026 sailesh
    $sql = mysqli_query($con, "SELECT a.*, 
                                      b.organisation, 
                                      c.pname, 
                                      d.spname 
                               FROM `fin_fddtls` a
                               LEFT JOIN `prj_organisation` b ON a.`orgnist` = b.`id`
                               LEFT JOIN `prj_project` c ON a.`prj_id` = c.`id` AND a.`prj_id` > 0
                               LEFT JOIN `prj_subproject` d ON a.`sprj_id` = d.`id` AND a.`sprj_id` > 0
                               WHERE a.`id` = '$fdno'");
    $fdDetails = mysqli_fetch_object($sql);
    $prj_id = intval($fdDetails->prj_id ?? 0);
    $sprj_id = intval($fdDetails->sprj_id ?? 0);
    $has_project = ($prj_id > 0 && !empty($fdDetails->pname) && $sprj_id > 0 && !empty($fdDetails->spname));

    // Prepare response
    $response = array(
        "f_amt" => $fdDetails->fd_amt ?? 0,
        "accntno" => $fdDetails->accntno ?? '',
        "fd_banknm" => $fdDetails->fd_banknm ?? '',
        "bank_ifsc" => $fdDetails->bank_ifsc ?? '',
        "orgnist" => $fdDetails->orgnist ?? '',
        "organisation" => $fdDetails->organisation ?? '',
        "prj_id" => $has_project ? $prj_id : 0,
        "sprj_id" => $has_project ? $sprj_id : 0,
        "spname" => $has_project ? $fdDetails->spname : '',
        "pname" => $has_project ? $fdDetails->pname : '',
        "has_project" => $has_project
    );
    // 15-09-2026 sailesh
    
    // Return JSON response
    echo json_encode($response);
}
?>
