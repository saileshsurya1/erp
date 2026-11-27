<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../../config.php';
include_once '../../../approvalmatrixfunction.php'; // required for getstatus, payliststatuswith, statuswithother
function getAllemployeedetailsApi($con, $employeeid)
{
    $empalldetails = mysqli_query($con, "SELECT x.id AS empID, x.position AS desig, y.fullname AS name,d.dept_name, x.employee_id, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.id = '" . $employeeid . "' UNION  SELECT x.id AS empID,x.position AS desig, x.emp_name AS name,d.dept_name,x.employee_id,y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '" . $employeeid . "'");
    if (mysqli_num_rows($empalldetails) > 0) {
        $fetchqwerty = mysqli_fetch_object($empalldetails);
    
        if ($fetchqwerty) {
            if ($employeeid == '0') {
                return 'Other';
            } else {

                return $fetchqwerty->name .
                    ' (' . $fetchqwerty->desig . ', ' .
                    $fetchqwerty->dept_name . ', ' .
                    $fetchqwerty->employee_id . ')' .
                    $statusDisplay;
            }

        }
    }


    return null;
}
$data = json_decode(file_get_contents("php://input"));

if (isset($data->user_id)) {
    $auth_user_id = $data->user_id;
    $url = "expense/panel/payment_reqst_by_me/payreqbyme.php";
    $menuid = getMenuById($con, $url);
    // GET ALL COUNTS
    $countQuery = "SELECT
            COUNT(*) as all_count,
            SUM(CASE WHEN x.is_approve_show = '1' AND x.created_by = '$auth_user_id' THEN 1 ELSE 0 END) as approved_count,
            SUM(CASE WHEN (x.is_approve_show = '2' OR x.is_approve_show = '0') AND x.req_by = '$auth_user_id' THEN 1 ELSE 0 END) as pending_count,
            SUM(CASE WHEN x.is_approve_show = '6' AND x.created_by = '$auth_user_id' THEN 1 ELSE 0 END) as reject_count,
            SUM(CASE WHEN x.is_approve_show = '4' AND EXISTS(
                SELECT 1 FROM exp_pyrq_aprvl_rcrd d WHERE d.exp_pyrq_id = x.id AND d.aprvr_id = '$auth_user_id'
            ) THEN 1 ELSE 0 END) as hold_count,
            SUM(CASE WHEN x.is_approve_show = '3' AND x.created_by = '$auth_user_id' THEN 1 ELSE 0 END) as recheck_count
        FROM exp_payment_request x
        INNER JOIN prj_organisation o ON x.prj_org_id = o.id
        WHERE o.organisation != 'Surya Infrastructure Pvt Ltd'
          AND (x.req_by = '$auth_user_id' OR x.created_by = '$auth_user_id')
    ";

    $countRes = mysqli_query($con, $countQuery);
    $countRow = mysqli_fetch_assoc($countRes);

    // GET LIST 
    $listQuery = "SELECT x.id,x.req_no,x.purpose,x.total_amount,x.is_approve_show,
               x.created_on,x.req_by,x.req_for,x.created_by,x.stg_count_progrs,
               x.project_id,x.sub_project_id,x.payment_status,x.bank_payment_sts,
               b.pname AS project, sp.spname AS sub_project, o.organisation,x.prj_org_id
        FROM exp_payment_request x
        INNER JOIN prj_project b ON x.project_id = b.id
        INNER JOIN prj_subproject sp ON x.sub_project_id = sp.id
        INNER JOIN prj_organisation o ON x.prj_org_id = o.id
        WHERE o.organisation != 'Surya Infrastructure Pvt Ltd'
          AND x.req_by = '$auth_user_id'
        ORDER BY x.id DESC
    ";

    $result = mysqli_query($con, $listQuery);
    $allList = [];

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_object($result)) {
            $stat         = $row->is_approve_show;
            $stage_no     = $row->stg_count_progrs;
            $projectid    = $row->project_id;
            $subprjectid  = $row->sub_project_id;
            $requestamt   = $row->total_amount;
            $payment_mode_status = $row->payment_status;
            $bankstats    = $row->bank_payment_sts;
            $dt           = $row->created_on;
            $dts          = date("d-m-Y", strtotime($dt));
            $table        = "exp_pyrq_aprvl_rcrd";
            $fieldname    = "exp_pyrq_id";
            $getfield_id  = 'aprvr_id';
            $tblid        = 'id';
            $refid        = $row->id;
            $stage_nm     = 'aprvl_stg';
            $refcolmn     = "approve_status";
            $orgn_id      = $row->prj_org_id;
            $empid        = $row->created_by;
            $req_by       = $row->req_by;
            $req_for      = $row->req_for;
            $deptid       = getdeptid($con, $empid);

            // ---------- Approval Status ----------
            $approval_status = "";
            if ($stat == '0' && $bankstats == '0') {
                $approval_status = "Request Raised";
            } elseif ($stat != '1' && $bankstats == '0') {
                $approval_status = getstatus($con, $table, $fieldname, $refid, "action", $refcolmn);
            } elseif ($stat == '1' && $bankstats == '0') {
                $approval_status = getstatus($con, $table, $fieldname, $refid, "action", $refcolmn) . " | First Stage Banking approval pending";
            } elseif ($stat != '0' && $bankstats != '0') {
                if ($bankstats == '2') $approval_status = "Second Stage Banking Approval Pending";
                elseif ($bankstats == '3') $approval_status = "Third Stage Banking Approval Pending";
                elseif ($bankstats == '1') $approval_status = "Banking Approval Approved";
                elseif ($stat == '6' && $bankstats == '4') $approval_status = "Reject By First Stage Banking Approver";
                elseif ($bankstats == '5') $approval_status = "Rejected By Second Stage Banking Approver";
                elseif ($bankstats == '6') $approval_status = "Rejected By Third Stage Banking Approver";
            }

            // ---------- Approval Status Details ----------
            if ($stat == 0 || $stat == 2) {
                $approval_status_details = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid, $table, $fieldname, $getfield_id, $refcolmn, $tblid, $refid, $stage_nm, $orgn_id);
            } else {
                $message = "";
                $bankdatat = "";
                if ($bankstats == '0' && $stat == '1') {
                    $message = statuswithother($con, $table, $fieldname, $refid, $stat, 'aprvr_id');
                    $bankdatat = "Banking Approval Pending by Rohit Mallik, Vishwajeet Kumar, Umesh Chandra Rout, Rahul Sharma";
                } elseif ($bankstats == '2') {
                    $message = statuswithother($con, $table, $fieldname, $refid, $stat, 'aprvr_id');
                    $bankdatat = "Banking Approval Pending by Samarendra Sangram Singh";
                } elseif ($bankstats == '3') {
                    $message = statuswithother($con, $table, $fieldname, $refid, $stat, 'aprvr_id');
                    $bankdatat = "Banking Approval Pending by Babita Singh";
                } elseif ($bankstats == '1') {
                    $message = statuswithother($con, $table, $fieldname, $refid, $stat, 'aprvr_id');
                    $bankdatat = "Banking Approval Approved";
                } elseif ($stat == '6' && $bankstats == '4') {
                    $message = '';
                    $bankdatat = 'Rejected By First Stage Banking Approver';
                } elseif ($stat == '6' && $bankstats == '0') {
                    $message = statuswithother($con, $table, $fieldname, $refid, $stat, 'aprvr_id');
                    $bankdatat = '';
                } elseif ($bankstats == '5') {
                    $message = '';
                    $bankdatat = 'Rejected By Samarendra Sangram Singh';
                } elseif ($bankstats == '6') {
                    $message = '';
                    $bankdatat = 'Rejected By Babita Singh';
                }else{
                    $message = statuswithother($con, $table, $fieldname, $refid, $stat, 'aprvr_id');
                    $bankdatat = '';
                }
                $parts = [];
                if (!empty($message)) {
                    $parts[] = $message;
                }
                if (!empty($bankdatat)) {
                    $parts[] = $bankdatat;
                }
                $approval_status_details = implode(" | ", $parts);
            }

            // ---------- Payment Mode ----------
            $payment_mode = "Not Yet Started";
            $payRes = mysqli_query($con, "SELECT COUNT(*) AS total, `pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '$row->req_no'");
            $payRow = mysqli_fetch_object($payRes);

            if ($payment_mode_status != 0 && $bankstats == 0 && $stat == 1) {
                if ($payRow->total > 0) {
                    $payment_mode = ($payRow->pay_approval_stat == '2') ? "Online | Payment Completed (Assigned)" : (($payRow->pay_approval_stat == '3') ? "Online | Payment in Process Rejected" : "Online | Payment in Process");
                } else {
                    $payment_mode = "Online | Not Yet Started";
                }
            } elseif ($payment_mode_status == 0 && $bankstats != 0 && $stat == 1) {
                if ($payRow->total > 0) {
                    $payment_mode = ($payRow->pay_approval_stat == '2') ? "Offline | Payment Completed (Assigned)" : "Offline | Payment in Process";
                } else {
                    $payment_mode = "Offline | Not Yet Started";
                }
            }
            
            if (($row->is_approve_show == '0' || $row->is_approve_show == '3') && $row->req_by == $auth_user_id) {
                $can_edit = 1;
            }else{
                $can_edit = 0;
            }
            
            $allList[] = [
                "id" => $row->id,
                "req_no" => $row->req_no,
                "request_by" => getAllemployeedetailsApi($con, $req_by),
                "request_for" => getAllemployeedetailsApi($con, $req_for),
                "total_amount" => $row->total_amount,
                "purpose" => $row->purpose,
                "organisation" => $row->organisation,
                "created_on" => $dts,
                "approval_status" => $row->is_approve_show,
                "approval_status_text" => $approval_status,
                "approval_status_details" => $approval_status_details,
                "payment_mode" => $payment_mode,
                "can_edit" => $can_edit
            ];
        }

        $response = [
            "status" => 200,
            "list" => $allList,
            "tabs" => [
                "all" => (int)$countRow['all_count'],
                "approve" => (int)$countRow['approved_count'],
                "pending" => (int)$countRow['pending_count'],
                "reject" => (int)$countRow['reject_count'],
                "hold" => (int)$countRow['hold_count'],
                "recheck" => (int)$countRow['recheck_count']
            ],
            "message" => "expense records found",
        ];
    } else {
        $response = [
            "status" => 204,
            "list" => [],
            "tabs" => [
                "all" => 0,
                "approved" => 0,
                "pending" => 0,
                "reject" => 0,
                "hold" => 0,
                "recheck" => 0
            ],
            "message" => "No expense records found",
        ];
    }
} else {
    http_response_code(400);
    $response = [
        "status" => 400,
        "list" => [],
        "tabs" => [],
        "message" => "user id is required"
    ];
}

echo json_encode($response, JSON_PRETTY_PRINT);
