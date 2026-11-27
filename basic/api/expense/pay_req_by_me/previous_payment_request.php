<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../../config.php';
include_once '../../../approvalmatrixfunction.php'; // required for  payliststatuswith, statuswithother, getMenuById,getdeptid


$data = json_decode(file_get_contents("php://input"));
$response = [];

if (!isset($data->cust_id)) {
    echo json_encode([
        "status" => 400,
        "message" => "cust_id is required",
        "records" => []
    ]);
    exit;
}

$cust_id = mysqli_real_escape_string($con, $data->cust_id);

$query = "
    SELECT x.id, x.req_by, x.req_no, x.req_for, x.purpose, x.project_id, 
           x.sub_project_id, x.dept_id, x.is_approve_show, x.total_amount,
           x.created_on, x.amt_range_id, x.nxt_aprvl_stage, x.stg_count_progrs,
           x.created_by, x.pay_type, x.prj_org_id,
           a.fullname, b.pname, h.dept_name, o.organisation
    FROM exp_payment_request x
    INNER JOIN mstr_emp a ON x.req_for = a.id
    INNER JOIN prj_project b ON x.project_id = b.id
    INNER JOIN hr_department h ON x.dept_id = h.id
    INNER JOIN prj_organisation o ON x.prj_org_id = o.id
    WHERE x.req_for = '$cust_id' 
      AND x.status = '1'
    ORDER BY x.id DESC
    LIMIT 10
";

$result = mysqli_query($con, $query);

$records = [];
$sl = 1;

if ($result && mysqli_num_rows($result) > 0) {
    while ($fetch = mysqli_fetch_object($result)) {
        // Request by name
        $reqByRes = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_by' AND status='1'");
        $reqByName = ($reqByRes && mysqli_num_rows($reqByRes) > 0) ? mysqli_fetch_object($reqByRes)->fullname : "";

        // Base status label
        $stat = $fetch->is_approve_show;
        if ($stat == 1) $statusLabel = "Approved";
        elseif ($stat == 0) $statusLabel = "Request Raised";
        elseif ($stat == 2) $statusLabel = "Pending";
        elseif ($stat == 3) $statusLabel = "Recheck";
        elseif ($stat == 4) $statusLabel = "Hold";
        elseif ($stat == 6) $statusLabel = "Reject";
        else $statusLabel = "Unknown";

        // Approval status details (your complex logic)
        if ($fetch->pay_type == 'Infra') {
            $url = "expense/panel/payment_reqst_by_me/infrapayreqbyme.php";
        } else {
            $url = "expense/panel/payment_reqst_by_me/payreqbyme.php";
        }

 	    $menuid      = getMenuById($con, $url);
        $stage_no    = $fetch->stg_count_progrs;
        $projectid   = $fetch->project_id;

        $subprjectid = $fetch->sub_project_id;
        $empid       = $fetch->created_by;
        $deptid      = getdeptid($con, $empid);

        $requestamt  = $fetch->total_amount;
        $table       = "exp_pyrq_aprvl_rcrd";
        $fieldname   = "exp_pyrq_id";

        $getfield_id = 'aprvr_id';
        $refcolmn    = "approve_status";
        $tblid       = 'id';

        $refid       = $fetch->id;
        $stage_nm    = 'aprvl_stg';
        $orgn_id     = $row->prj_org_id;

        if ($stat == 0 || $stat == 2) {
            $statusDetails = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid, $table, $fieldname, $getfield_id, $refcolmn, $tblid, $refid, $stage_nm, $orgn_id);
        } else {
            $statusDetails = statuswithother($con, $table, $fieldname, $refid, $stat, 'aprvr_id');
        }

        if (empty($statusDetails)) {
            $statusDetails = "Not Available";
        }

        $records[] = [
            "sl_no" => $sl,
            "req_no" => $fetch->req_no,
            "req_by" => $reqByName,
            "req_for" => $fetch->fullname,
            "total_amount" => $fetch->total_amount,
            "project" => $fetch->pname,
            "department" => $fetch->dept_name,
            "organisation" => $fetch->organisation,
            "purpose" => $fetch->purpose,
            "created_on" => date("d-m-Y", strtotime($fetch->created_on)),
            "status" => $statusLabel,
            "status_details" => $statusDetails
        ];

        $sl++;
    }

    $response = [
        "status" => 200,
        "message" => "Previous records fetched successfully",
        "records" => $records
    ];
} else {
    $response = [
        "status" => 204,
        "message" => "No previous records found",
        "records" => []
    ];
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>
