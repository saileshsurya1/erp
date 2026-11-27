<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config.php';

$data = json_decode(file_get_contents("php://input"));

$result = ['status' => '500', 'message' => 'Unknown error occurred.'];

if (!empty($data->user_id) && !empty($data->auth) && !empty($data->prblmid)) {
    $user_id = intval($data->user_id);
    $auth = mysqli_real_escape_string($con, $data->auth);
    $getid = intval($data->prblmid);
    $dpr_status = intval($data->dpr_status);
    $dpr_id = mysqli_real_escape_string($con, $data->dpr_id);
    $approve_date = date('Y-m-d H:i:s');
    $dtls_msg = mysqli_real_escape_string($con, $data->reas);
    $status = intval($data->status);

    $sql1 = "SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con, $sql1);
    $count1 = mysqli_num_rows($result1);

    if ($count1 > 0) {
        // Map `dpr_status` to appropriate table names
        $tables = [
            1 => 'additional_dpr',
            2 => 'resco_dpr',
            3 => 'main_dpr',
            4 => 'prj_dpr',
            5 => 'coll_dpr',
            6 => 'special_case_dpr'
        ];

        if (array_key_exists($dpr_status, $tables)) {
            $base_table = $tables[$dpr_status];
            $details_table = $base_table . "_prblm_dtls";
            $problem_table = $base_table . "_problem";

            // Insert into the details table
            $squeryl = mysqli_query($con, "INSERT INTO `$details_table`(`prblm_id`, `dpr_id`, `update_msg`, `update_by`, `update_on`, `status`, `type`) 
                VALUES ('$getid', '$dpr_id', '$dtls_msg', '$user_id', '$approve_date', '$status', 'admin')");

            // Update the problem table based on status
            $status_query = "";
            if ($status == 1 || $status == 3) {
                $status_query = ", `solved_on` = '$approve_date', `solved_by` = '$user_id'";
            }

            mysqli_query($con, "UPDATE `$problem_table` SET `status` = '$status' $status_query WHERE `id` = '$getid'");

            if ($squeryl) {
                $result['status'] = '200';
                $result['message'] = 'Remark added successfully';
            } else {
                $result['status'] = '406';
                $result['message'] = 'Something went wrong.';
            }
        } else {
            $result['status'] = '400';
            $result['message'] = 'Invalid DPR status.';
        }
    } else {
        http_response_code(401);
        $result['status'] = '401';
        $result['message'] = 'Credential mismatched.';
    }
} else {
    $result['status'] = '400';
    $result['message'] = 'Data is incomplete.';
}

echo json_encode($result);
?>
