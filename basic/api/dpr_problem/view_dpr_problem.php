<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->user_id) && !empty($data->auth)) {
    $user_id = intval($data->user_id);
    $auth = $data->auth;
    $dpr_id = intval($data->prblmid);
    $dpr_status = intval($data->dpr_status);

    $sql1 = "SELECT * FROM mstr_emp WHERE id = '$user_id' AND auth_key = '$auth'";
    $result1 = mysqli_query($con, $sql1);
    $count1 = mysqli_num_rows($result1);

    if ($count1 > 0) {
        switch ($dpr_status) {
            case 3:
                $sql = "SELECT x.*, y.*, z.fullname,x.status as sstatus 
                        FROM main_dpr_problem x
                        JOIN main_dpr y ON y.id = x.dpr_id
                        JOIN mstr_emp z ON z.id = x.raised_by
                        WHERE x.id = '$dpr_id'";
                $sql1 = "SELECT y.update_msg, y.update_on, y.status, z.fullname 
                         FROM main_dpr_problem x
                         JOIN main_dpr_prblm_dtls y ON y.prblm_id = x.id
                         JOIN mstr_emp z ON z.id = y.update_by
                         WHERE x.id = '$dpr_id'";
                break;

            case 2:
                $sql = "SELECT x.*, y.*, z.fullname,x.status as sstatus,y.rdate as pdate 
                        FROM resco_dpr_problem x
                        JOIN resco_dpr y ON y.rescoID = x.dpr_id
                        JOIN mstr_emp z ON z.id = x.raised_by
                        WHERE x.id = '$dpr_id'";
                $sql1 = "SELECT y.update_msg, y.update_on, y.status, z.fullname 
                         FROM resco_dpr_problem x
                         JOIN resco_dpr_prblm_dtls y ON y.prblm_id = x.id
                         JOIN mstr_emp z ON z.id = y.update_by
                         WHERE x.id = '$dpr_id'";
                break;

            case 1:
                $sql = "SELECT x.*, y.*, z.fullname,x.status as sstatus 
                        FROM additional_dpr_problem x
                        JOIN additional_dpr y ON y.id = x.dpr_id
                        JOIN mstr_emp z ON z.id = x.raised_by
                        WHERE x.id = '$dpr_id'";
                $sql1 = "SELECT y.update_msg, y.update_on, y.status, z.fullname 
                         FROM additional_dpr_problem x
                         JOIN additional_dpr_prblm_dtls y ON y.prblm_id = x.id
                         JOIN mstr_emp z ON z.id = y.update_by
                         WHERE x.id = '$dpr_id'";
                break;

            case 6:
                $sql = "SELECT x.*, y.*, z.fullname,x.status as sstatus 
                        FROM special_case_dpr_problem x
                        JOIN special_case_dpr y ON y.id = x.dpr_id
                        JOIN mstr_emp z ON z.id = x.raised_by
                        WHERE x.id = '$dpr_id'";
                $sql1 = "SELECT y.update_msg, y.update_on, y.status, z.fullname 
                         FROM special_case_dpr_problem x
                         JOIN special_case_dpr_prblm_dtls y ON y.prblm_id = x.id
                         JOIN mstr_emp z ON z.id = y.update_by
                         WHERE x.id = '$dpr_id'";
                break;

            case 4:
                $sql = "SELECT x.*, y.*, z.fullname,x.status as sstatus,y.dpr_date as pdate  
                        FROM prj_dpr_problem x
                        JOIN prj_dpr y ON y.id = x.dpr_id
                        JOIN mstr_emp z ON z.id = x.raised_by
                        WHERE x.id = '$dpr_id'";
                $sql1 = "SELECT y.update_msg, y.update_on, y.status, z.fullname 
                         FROM prj_dpr_problem x
                         JOIN prj_dpr_prblm_dtls y ON y.prblm_id = x.id
                         JOIN mstr_emp z ON z.id = y.update_by
                         WHERE x.id = '$dpr_id'";
                break;

            case 5:
                $sql = "SELECT x.*, y.*, z.fullname,x.status as sstatus,y.dpr_date as pdate  
                        FROM coll_dpr_problem x
                        JOIN coll_dpr y ON y.id = x.dpr_id
                        JOIN mstr_emp z ON z.id = x.raised_by
                        WHERE x.id = '$dpr_id'";
                $sql1 = "SELECT y.update_msg, y.update_on, y.status, z.fullname 
                         FROM coll_dpr_problem x
                         JOIN coll_dpr_prblm_dtls y ON y.prblm_id = x.id
                         JOIN mstr_emp z ON z.id = y.update_by
                         WHERE x.id = '$dpr_id'";
                break;

            default:
                $sql = "";
                $sql1 = "";
        }

        if (!empty($sql) && !empty($sql1)) {
            $res = $con->query($sql);
            $resultset = $res->fetch_all(MYSQLI_ASSOC);

            $restrail = $con->query($sql1);
            $resultsettrail = $restrail->fetch_all(MYSQLI_ASSOC);

            $result['status'] = "200";
            $result['message'] = "Credential Matched.";
            $result['resultset_main'] = $resultset;
            $result['resultset_trail'] = $resultsettrail;
        } else {
            $result['status'] = "400";
            $result['message'] = "Invalid DPR status.";
        }
    } else {
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mismatch.";
    }
} else {
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);
?>
