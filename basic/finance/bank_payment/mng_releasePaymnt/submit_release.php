<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../erp_reports/all_activity/function.php");
date_default_timezone_set("Asia/Calcutta");
$sessionid = $_SESSION['ERP_SESS_ID'];
$datetime = date('Y-m-d H:i:s');

if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}
//print_r($_POST);exit;

if ($_POST['old_sessionid'] == $sessionid) {

    $request_number = mysqli_real_escape_string($con, $_POST['request_number'] ?? '');
    $request_for    = mysqli_real_escape_string($con, $_POST['request_for'] ?? '');
    $IBLRefNo       = mysqli_real_escape_string($con, $_POST['IBLRefNo'] ?? '');
    $group_id       = mysqli_real_escape_string($con, $_POST['group_id'] ?? '1');
    $customer_refnum= mysqli_real_escape_string($con, $_POST['customer_refnum'] ?? '');
    $debit_account  = mysqli_real_escape_string($con, $_POST['debit_account'] ?? '');
    $tran_dts       = mysqli_real_escape_string($con, $_POST['tran_dts'] ?? '');

    $module          = "Finance";
    $sub_module      = "online payment";
    $sub_sub_module  = "Pending for Release Payment";
    $sub_sub_module2 = "";

    $base_url = 'finance/bank_payment/mng_releasePaymnt/expired_payment.php?requestfor=';

    $valid_types = ['Supplier', 'Vendor', 'Transporter', 'Rent', 'Operator', 'Others', 'Expense', 'HR'];

    if (in_array($request_for, $valid_types)) {
        $module_dtls = $base_url . $request_for;
        
    } else {
        $module_dtls = $base_url . 'Supplier'; // default
    }

    //----for history table 
    $type_map = [
        'Expense'           => '2',
        'HR'                => '3',
        'Arrear Assignment' => '4'
    ];

    //-- Default value = 1 
    $req_type_data = $type_map[$request_for] ?? '1';
    
    if ($action == 'Approve') {
        try {
            mysqli_begin_transaction($con);
            // Inputs
            $msg          = mysqli_real_escape_string($con, $_POST['message']);
            $menuid       = mysqli_real_escape_string($con, $_POST['menuid']); //-- menu id
            $created_by   = mysqli_real_escape_string($con, $_POST['request_by']);
            $parent_id    = mysqli_real_escape_string($con, $_POST['parent_id']); //--primary id of fin_online_payment_details table
            $apval_status = mysqli_real_escape_string($con, $_POST['aproval_status']);
            $stage_no     = mysqli_real_escape_string($con, $_POST['apvl_stage_no']);

            $org_id       = mysqli_real_escape_string($con, $_POST['orgId'] ?? '');
            $project_id   = mysqli_real_escape_string($con, $_POST['prj_id'] ?? '');
            $sub_project_id = mysqli_real_escape_string($con, $_POST['subprj_id'] ?? '');
            $request_amount = mysqli_real_escape_string($con, $_POST['request_amount'] ?? '');

            $get_bnkdtls = mysqli_query($con, "SELECT `id` FROM `fin_bankaccount` WHERE `accntnum`='$debit_account' ");
            if (!$get_bnkdtls) {
                throw new Exception("Failed to fetch fin_bankaccount: " . mysqli_error($con));
            }
            $ftch_bnkdtls = mysqli_fetch_object($get_bnkdtls);
            $bank_id      = $ftch_bnkdtls->id;

            //---Get payment request id
            $qury_detls = mysqli_query($con, "SELECT `request_num` FROM `fin_online_payment_details` WHERE `id`='$parent_id' AND `request_number`='$request_number' AND `request_for`='$request_for' ");
            if (!$qury_detls) {
                throw new Exception("Failed to fetch request_num of fin_online_payment_details: " . mysqli_error($con));
            }
            $ftch_paymntreqId_dtls = mysqli_fetch_object($qury_detls);
            $paymnt_req_Id      = $ftch_paymntreqId_dtls->request_num;


            //--- Only for type checking and updating the related table during final approval
            if (in_array($request_for, ['Supplier', 'Vendor', 'Transporter', 'Others', 'Operator', 'Rent'])) {
                $req_type_for_finl = '1';
            } else if ($request_for == 'Expense') {
                $req_type_for_finl = '2';
            } else if ($request_for == 'HR') {
                $req_type_for_finl = '3';
            } else {
                throw new Exception("Invalid request_for type: " . $request_for);
            }

            // Additional Inputs
            $dept_id      = getdeptid($con, $created_by);
            $ip_address   = getUserIpAddr();

            $maintable         = 'fin_online_payment_details';
            $maintbl_status    = 'aproval_status';
			$maintbl_stage     = 'apvl_stage_no';
           
            $main_id_name      = "id";
            $histrytable       = "fin_online_payment_details_release_histry"; //- history table 
            $history_fornid    = "payreq_id"; //-- history table foreign id 
            $histry_apvlid     = "apprv_by"; //= history table aproval_status by id
            $histry_act_status = 'act_status'; //= history table where aproval_status status store
            $histry_remrk      = "remarks"; //history table 
            $stageColumnHistory= "act_stageno"; //- history table stage no
            $group_id_name     = 'group_id';   //-- history table column

            // Fetch Group ID
            $where       = "$history_fornid = '$parent_id' ORDER BY `id` DESC LIMIT 1";
            $groupid     = getDbResult($con, $group_id_name, $histrytable, $where);

            /* $req_amt      = '';
            $req_no       = mysqli_real_escape_string($con, $_POST['req_no']);
            $created_at   = date('Y-m-d H:i:s'); */

            $resultdatas  = getapprovaldetails($con,$menuid,$stage_no,$request_amount,$parent_id,$apval_status,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status, $project_id, $sub_project_id, $dept_id, $created_by, $org_id, $stageColumnHistory, $group_id_name, $groupid);
            // print_r($resultdatas);

            // Validate resultdatas
            if (empty($resultdatas) || !is_array($resultdatas) || count($resultdatas) < 6) {
                throw new Exception('Invalid approval data returned');
            }

            // Extract values
            list($nstatus, $custage, $apstatus, $remark, $apprvstageno, $group_id) = $resultdatas;

            // Validate each field
            $fields = [
                'Next Status'        => $nstatus, //status  for main table 
                'Current Stage'      => $custage, // stage no for main table 
                'Approval Status'    => $apstatus, //status for history table
                'Remark'             => $remark,   //remark for history table
                'Approval Stage No'  => $apprvstageno, //stage no for history table
                'Group ID'           => $group_id    
            ];

            $missing = [];

            foreach ($fields as $key => $value) {
                if ($value === null || $value === '') {
                    $missing[] = $key;
                }
            }

            if (!empty($missing)) {
                throw new Exception("Missing Approval Data: " . implode(', ', $missing));
            }

            // Fetch Approver Name
            $emp_dtls    = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = " . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm  = $emp_created->fullname;
            if ($nstatus == '1') {
                //======== Only For Final approval Release record start ======== 
                if ($req_type_for_finl == '1') {
                    if ($request_for == 'Rent') {
                        $tbl = "fin_payment_request_rent_details"; 
                        $col = "payreq_id";
                    } else if ($request_for == 'Operator') {
                        $tbl = "prj_optr_payrqst"; 
                        $col = "pay_request_id";
                    } else {
                        $tbl = "fin_all_pay_request";              
                        $col = "pay_request_id";
                    }
                  
                    $payment_status_update = mysqli_query($con, "UPDATE $tbl SET payment_status = '0' WHERE $col = '$paymnt_req_Id'");

                } else if ($req_type_for_finl == '2') {
                    $tbl = "exp_payment_request";                  
                    $col = "id";
                    $payment_status_update = mysqli_query($con, "UPDATE $tbl SET payment_status = '0' WHERE $col = '$paymnt_req_Id'");

                } else if ($req_type_for_finl == '3') {
                    $tbl = "hr_employee_salary_report";            
                    $col = "id";
                    $payment_status_update = mysqli_query($con, "UPDATE $tbl SET payment_status = '0' WHERE $col = '$paymnt_req_Id'");
                }

                //--- Single error check for all cases
                if (!$payment_status_update) {
                    throw new Exception("Query failed on $tbl: " . mysqli_error($con));
                }
                /* if (mysqli_affected_rows($con) === 0) {
                    throw new Exception("No record found in $tbl where $col = $parent_id");
                } */
                
                //--- Update fin_banking_imports table
                $updpeqr2 = mysqli_query($con, "UPDATE fin_banking_imports SET pr_num = CONCAT('$request_number', '_released'), is_pay_aprvd = '0', is_pay_asgnd = '0' WHERE pr_num = '$request_number'");

                if (!$updpeqr2) {
                    throw new Exception("Failed to update fin_banking_imports: " . mysqli_error($con));
                }
                //---
                $uponlin = mysqli_query($con, "UPDATE fin_online_payment_details SET request_number = CONCAT('$request_number', '_released'), expire_status = '1' WHERE id = '$parent_id'");

                if (!$uponlin) {
                    throw new Exception("Failed to update fin_online_payment_details: " . mysqli_error($con));
                }

                //======== Only For Final approval Release record end ========

                $notificationmsg = "Request No: " . $request_number . " has been approved successfully.";
                $url             = $module_dtls;
                $emp_id_dtls     = $created_by;

                // All Activity Details
                $sts_dtls        = "Final Approved"; // put action status details
            } else {
                $url             = $module_dtls;
                // Notification
                $notificationmsg = "Request No: " . $request_number . " Approved By: " . $created_nm . " Now Pending For Approval In Your Side, Kindly Check it.";
              
                // Get Next Approver
                $emp_id_dtls = getapprover($con, $menuid, $custage, $nstatus, $project_id, $sub_project_id, $dept_id, $request_amount, $created_by, $histrytable, $history_fornid, $parent_id, $histry_act_status, $stageColumnHistory, $histry_apvlid, $org_id, $group_id_name, $groupid);

                // All Activity Details
                $sts_dtls        = "Approved"; // put action status details
            }


            // Update Main & History Tables
            $sql = approval_details($con, $parent_id, $maintbl_status, $maintable, $histrytable, $nstatus, $custage, $sessionid, $msg, $remark, $ip_address, $apstatus, $apprvstageno, $group_id,$req_type_data, $bank_id,$request_for);

            if ($sql != 1) {
                throw new Exception('MAIN_&_DETAILS_UPDATE_FAILED');
            }

            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);


            saveNotice($con, $parent_id, "Online Payment Release ", $request_number, $url, $request_amount, $notificationmsg, $emp_id_dtls, $sessionid, $datetime);
            

            //--Commit Transaction
            mysqli_commit($con);

            echo json_encode([
                'status'  => 1,
                'message' => 'success'
            ]);
            exit;
        } catch (Exception $e) {
            mysqli_rollback($con);
            echo json_encode([
                'status'   => 0,
                'message'  => $e->getMessage()
            ]);
            exit;
        }
    } else {
        $msg          = mysqli_real_escape_string($con, $_POST['message']);
        $menuid       = mysqli_real_escape_string($con, $_POST['menu_id']);
        $apval_status = mysqli_real_escape_string($con, $_POST['status']);
        $created_by   = mysqli_real_escape_string($con, $_POST['created_by']);
        $parent_id    = mysqli_real_escape_string($con, $_POST['parent_id']);
        $req_no       = mysqli_real_escape_string($con, $_POST['req_no']);

        $dept_id      = getdeptid($con, $created_by);
        $stage_no     = mysqli_real_escape_string($con, $_POST['stage']);
        $created_at   = date('Y-m-d H:i:s');

        $project_id     = mysqli_real_escape_string($con, $_POST['prj_id']);
        $sub_project_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
        $org_id         = mysqli_real_escape_string($con, $_POST['org_id']);

        $cashstatus       = Checkcashstatus($con, $menuid);
        $recordetails     = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid         = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;

        $remark        = $action;
        $hold_days     = mysqli_real_escape_string($con, $_POST['hold_days']);
        $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
        $req_amt       = '';
        $ip_address    = getUserIpAddr();
        $status        = getStatusForActionValue($con, $action, $stage_no);

        $main_table    = "fin_beneficiary_virtual_accuntdtls";
        $details_table = "fin_beneficiary_virtual_accunt_apvl";
        $approve       = "apvl_status";
        $where         = "'benficary_acunt_id' = '$parent_id' ORDER BY `id` DESC LIMIT 1";
        $groupid       = getDbResult($con, 'group_id', $details_table, $where);

        if ($cashstatus == '0') {
            $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_dtls);
            $stage_name = $getstage_details->stage;
        } else {
            $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE '$req_amt' BETWEEN min_amt AND max_amt AND parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_dtls);
            $stage_name = $getstage_details->stage;
        }
        $parallel_dtls = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $get_parallel_details = mysqli_fetch_object($parallel_dtls);
        $is_parallel = $get_parallel_details->is_parallel;

        if ($status == 6) { // Reject
            $updatestage_no = $stage_no;
            $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $status, $updatestage_no, $group_id);

            // All Activity Details
            $sts_dtls        = "Rejected";
        } elseif ($status == 2) { // Release
            $updatestage_no = $stage_no;
            $sql = release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel, $group_id);

            // All Activity Details
            $sts_dtls        = "Released";
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;
            $sql = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $group_id);

            // All Activity Details
            $sts_dtls        = "Rechecked";
        } elseif ($status == 4) { // Hold
            $updatestage_no = $stage_no;
            $sql = hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address, $group_id);

            // All Activity Details
            $sts_dtls        = "Hold";
        }

        // All Activity Details
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

        if ($sql == 1) {
            $emp_dtls        = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created     = mysqli_fetch_object($emp_dtls);
            $created_nm      = $emp_created->fullname;
            $emp_id_dtls     = getapprover($con, $menuid, $stage_no, $approve, $project_id, $sub_project_id, $dept_id, $req_amt, $created_by, $details_table, 'benficary_acunt_id', $parent_id, 'act_status', 'aprvl_stage', 'aprvl_id', $org_id, 'group_id', $groupid);
            $notificationmsg = "Virtual Account Request No: " . $req_no . " " . $status . " By Approver: " . $created_nm . " In " . $stage_name . " Stage";
            saveNotice($con, $parent_id, "Virtual Account", '0', $url, $req_amt, $notificationmsg, $created_by, $sessionid, $datetime);
            echo json_encode([
                'status'  => 1,
                'message' => 'success'
            ]);
        } else {
            echo json_encode([
                'status'  => 0,
                'message' => 'error'
            ]);
        }
    }
} else {
    echo json_encode([
        'status'  => 0,
        'message' => 'You are not the assigned approver for this request'
    ]);
}
// Functions for Approve actions
function approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $hstatus, $hstage, $group_id,$req_type_data, $bank_id,$request_for)
{
    $created_at = date('Y-m-d H:i:s');
    if ($main_table != "") {
        mysqli_begin_transaction($con);
        try {
            // Update main table
            $result = "UPDATE `$main_table` SET $approve='$status', `apvl_stage_no`='$updatestage_no', `approved_by`='$sessionid', `type_release`='1' WHERE id = " . $parent_id . "";
            if (!mysqli_query($con, $result)) {
                throw new Exception("Main table update failed: " . mysqli_error($con));
            }
            $sql = "INSERT INTO `$details_table`(`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`, `reqstfor`, `created_on`, `rent_id`, `operator_id`, `act_status`, `act_stageno`, `hold_days`, `hold_end_date`, `remarks`, `group_id`,ip_address, `payment_type`) VALUES ('$req_type_data','$parent_id','','$bank_id','$sessionid','$msg','$request_for','$created_at','0','0','$hstatus','$hstage','0','0000-00-00','$remark','$group_id','$ip_address','1')";
            if (!mysqli_query($con, $sql)) {
                throw new Exception("Details table insert failed: " . mysqli_error($con));
            }
            mysqli_commit($con);
            return 1;
        } catch (Exception $e) {
            mysqli_rollback($con);
            echo "Error: " . $e->getMessage();
            return 2;
        }
    }
}

// Get User IP Address
function getUserIpAddr() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}
// Functions for Approve actions
function getStatusForActionValue($con, $actionValue, $stage_no) {
    switch ($actionValue) {
        case 'Reject':
            return 6;
            break;
        case 'Release':
            return 2;
            break;
        case 'Recheck':
            return 3;
            break;
        case 'Hold':
            return 4;
            break;
        default:
            return 0;
    }
}

