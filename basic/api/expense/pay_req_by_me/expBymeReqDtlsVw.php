<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../../config.php';

// ---------- INPUT ----------
// 1. JSON body
$data = json_decode(file_get_contents("php://input"));

// 2. Form-data fallback
if (empty($data->id) && isset($_POST['id'])) {
    $data = (object) $_POST;
}

// 3. Header fallback
if (empty($data->id)) {
    $headers = getallheaders();
    if (isset($headers['id'])) {
        $data = (object) ['id' => $headers['id']];
    }
}

$response = [
    "status" => 400,
    "data" => [],
    "message" => "user id is required"
];

//get All employee deatils from id 
function getAllemployeedetails($con, $employeeid)
{
    if ($employeeid == '0') {
        return [
            'employee_id' => '0',
            'fullname' => 'Other',
            'designation' => '',
            'department' => '',
            'employee_code' => '',
            'status' => '',
            'status_text' => ''
        ];
    }

    $sql = "SELECT
            x.id AS empID,
            x.position AS desig,
            y.fullname AS name,
            d.dept_name,
            x.employee_id,
            y.status
        FROM hr_employee_service_register x
        JOIN mstr_emp y ON x.emp_name = y.id
        JOIN hr_department d ON x.department_id = d.id
        WHERE x.ref_id = 0
        AND y.id = '" . mysqli_real_escape_string($con, $employeeid) . "'

        UNION

        SELECT
            x.id AS empID,
            x.position AS desig,
            y.fullname AS name,
            d.dept_name,
            x.employee_id,
            y.status
        FROM hr_employee_service_register x
        JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id
        JOIN hr_department d ON x.department_id = d.id
        WHERE x.ref_id <> 0
        AND y.id = '" . mysqli_real_escape_string($con, $employeeid) . "' ";

    $empalldetails = mysqli_query($con, $sql);

    if (!$empalldetails) {
        return [
            'error' => mysqli_error($con)
        ];
    }

    if (mysqli_num_rows($empalldetails) > 0) {

        $emp = mysqli_fetch_object($empalldetails);

        $statusText = '';

        switch ($emp->status) {
            case '0':
                $statusText = 'Resigned Employee';
                break;

            case '1':
                $statusText = 'Active Employee';
                break;

            case '2':
                $statusText = 'Blocked Employee';
                break;

            default:
                $statusText = 'Unknown';
        }

        return $emp->name .
                ' (' . $emp->desig .
                ', ' . $emp->dept_name .
                ', ' . $emp->employee_id . ')' .
                ' (' . $statusText . ')';
        
    }

    return null;
}

// Validate input
if (!empty($data->id)) {
    $ExpeReqstId = (int)$data->id; // cast to int for security

    // ---------- MAIN REQUEST ----------
    $sql = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`,  x.`req_for`, x.`req_for_emp_code`, x.`dr_cr_balnc`, x.`credit_limit`,  x.`project_id`, x.`sub_project_id`, x.`bill_milestone`, x.`dept_id`,  x.`purpose`, x.`total_amount`, x.`amt_range_id`, x.`ttl_stg`,  x.`stg_count_progrs`, x.`nxt_aprvl_stage`, x.`is_approve_show`,  x.`payment_status`, x.`created_by`, x.`created_on`, x.`status`,  x.`bank_payment_sts`, x.`prj_org_id`, x.subprj_value, x.SprjCrL, x.sprjDRCRbalance_sw, x.totInprcesAmntSubprjwise, x.subprj_Incvalue, a.`fullname`, a.`status` AS `empstatus`,  b.`pname`, sp.spname, b.`ptype`, b.`ptype_org`,  o.`organisation` FROM `exp_payment_request` x JOIN `mstr_emp` a ON x.`req_for` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` JOIN prj_subproject sp ON x.sub_project_id = sp.id   JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE o.`organisation` != 'Surya Infrastructure Pvt Ltd' AND x.`id` = $ExpeReqstId LIMIT 1 ";

    $query = mysqli_query($con, $sql);

    if ($query && mysqli_num_rows($query) > 0) {
        $fetch = mysqli_fetch_object($query);

        // ---------- REQUEST DETAILS ----------

        $billmilestoneid = $fetch->bill_milestone;
        if ($billmilestoneid == 0) {
            $bill_milestoneName  =  "Not Available";
        } else {
            $sqlbill = mysqli_query($con, "SELECT `sub_bms` FROM `prj_sub_bms` WHERE `id`= '$billmilestoneid'");
            $fetchbillmilestone = mysqli_fetch_object($sqlbill);
            $bill_milestoneName =  $fetchbillmilestone->sub_bms;
        }

        if ($fetch->dept_id == '') {
            $dept_id_name =  "Not Available";
        } else {
            $dptnmquery = mysqli_query($con, "SELECT `dept_name` from `hr_department` WHERE `id`='$fetch->dept_id'");
            $fetchdptnm = mysqli_fetch_object($dptnmquery);
            $dept_id_name =  $department = $fetchdptnm->dept_name;
        }
        $emplyoyee_fullname = getAllemployeedetails($con, $fetch->req_for, $isExcelExport = false);


        $payReqData = [
            "rqDtls" => [
                "id"               => $fetch->id,
                "req_by_emp_code"  => $fetch->req_by_emp_code,
                "req_no"           => $fetch->req_no,
                "req_time"         => date("d-m-Y H:i:s",strtotime($fetch->req_time)),
                "empstatus"        => $fetch->empstatus,
                "fullname"         => getAllemployeedetails($con,$fetch->req_for,false),
                "req_for_emp_code" => $fetch->req_for_emp_code,
                "dr_cr_balnc"      => $fetch->dr_cr_balnc,
                "req_for"          => $fetch->req_for,
                "credit_limit"     => $fetch->credit_limit,
                "pname"            => $fetch->pname,
                "project_value"              => $fetch->subprj_value,
                "project_credit_limit"       => $fetch->SprjCrL,
                "project_debit_credit_balance" => $fetch->sprjDRCRbalance_sw,
                "project_inprocess_amount"   => $fetch->totInprcesAmntSubprjwise,
                "project_balance"            => $fetch->subprj_Incvalue,
                "organisation"     => $fetch->organisation,
                "spname"           => $fetch->spname,
                "bill_milestone"   => $bill_milestoneName,
                "dept_id"          => $dept_id_name,
                "purpose"          => $fetch->purpose,
                "total_amount"     => $fetch->total_amount,
                "is_approve_show"  => $fetch->is_approve_show,
                "payment_status"   => $fetch->payment_status,
                "bank_payment_sts" => $fetch->bank_payment_sts,
                "ptype"            => $fetch->ptype,
                "ptype_org"        => $fetch->ptype_org,
            ],
            "expenditure" => [],
            "rqHis"       => []
        ];

        // ---------- EXPENDITURE ----------
        $expenditure = mysqli_query($con, "SELECT description, amount FROM exp_expenditure WHERE payreq_id = $ExpeReqstId");
        while ($exp = mysqli_fetch_object($expenditure)) {
            $payReqData["expenditure"][] = [
                "description" => $exp->description,
                "amount"      => $exp->amount
            ];
        }
        

        // ---------- HISTORY ----------
        $history = mysqli_query($con, "SELECT r.`id`, r.`aprvl_msg`, r.`hold_days`, r.`aprvr_id`, r.`created_on`,  r.`action`, r.`aprvl_stg`, r.`hold_end_date`, r.`approve_status`, r.`ip_address`, e.`fullname` FROM `exp_pyrq_aprvl_rcrd` r LEFT JOIN `mstr_emp` e ON r.`aprvr_id` = e.`id` WHERE r.`exp_pyrq_id` = $ExpeReqstId ORDER BY r.`id` ASC ");
        while ($row = mysqli_fetch_object($history)) {
            if (!empty($row->aprvr_id)) {
                $approverDetails = getAllemployeedetails(
                    $con,
                    $row->aprvr_id,
                    false
                );
            }
            
            $payReqData["rqHis"][] = [
                "action"     => $row->action,
                "fullname"    => $approverDetails,
                "created_on" => date("d-m-Y H:i:s",strtotime($row->created_on)),
                "aprvl_msg"  => $row->aprvl_msg,
                "ip_address" => $row->ip_address
            ];
        }

        // ---------- RESPONSE ----------
        $response = [
            "status"  => 200,
            "data"    => $payReqData,
            "message" => "Fetched Successfully"
        ];
    } else {
        $response = [
            "status" => 404,
            "data"   => [],
            "message" => "No record found for given ID"
        ];
    }
}

// ---------- OUTPUT ----------
echo json_encode($response, JSON_PRETTY_PRINT);
