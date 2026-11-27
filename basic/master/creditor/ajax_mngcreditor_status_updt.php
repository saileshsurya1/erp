<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once('status_updt.php');
include_once("../../erp_reports/all_activity/function.php");

date_default_timezone_set("Asia/Calcutta");

$sessionid = $_SESSION['ERP_SESS_ID'];
if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}

$module          = "Master Data";
$sub_module      = "General";
$sub_sub_module  = "Manage Creditors";
$sub_sub_module2 = "Supplier Details";

// for approve
if ($action == 'approve') {

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($con);

    try {

        $msg                 = $_POST['appr_msg'];
        $menuid              = $_POST['menu_id'];
        $status              = $_POST['status'];
        $creator             = $_POST['creator'];
        $history_table_fk_id = $_POST['prj_sup_id'];
        $dept_id             = getdeptid($con, $creator);
        $stage_no            = $_POST['stage_no'];
        $tot_stage           = getTotalapprovalstage($con, $menuid);
        $created_on          = date('Y-m-d H:i:s');
        $sessionid           = $_SESSION['ERP_SESS_ID'];
        $ip_address          = $_SERVER['REMOTE_ADDR'];
        $cashstatus          = Checkcashstatus($con, $menuid); // to get financial status

        $recordetails = mysqli_query($con, "SELECT id FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid     = mysqli_fetch_object($recordetails);
        if (!$getrecid) {
            throw new Exception("Approval matrix record not found.");
        }
        $parent_id = $getrecid->id;

        if ($cashstatus == '0') {
            $approval_dtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_dtls);
            $approve_stage_no = $getstage_details->stage_no;
            $remarks = getdynamicRemarks($con, $parent_id, $approve_stage_no);
        }

        /*
         * FINAL APPROVAL
         */
        if ($approve_stage_no == 0) {

            $sup_status = 1;
            $updatestage_no = 11;

            /*
             * Update supplier new_sup_id
             */
            $requestdetails = mysqli_query($con, "SELECT supplier_pan , sup_tin_no FROM prj_supplier WHERE id = '$history_table_fk_id'");
            $requestrecord = mysqli_fetch_object($requestdetails);

            if (!$requestrecord) {
                throw new Exception("Supplier record not found.");
            }

            $pan = $requestrecord->supplier_pan;

            if (!empty($pan)) {

                $check_result = mysqli_query($con, "SELECT id FROM pur_supplier WHERE supplier_pan = '$pan'");

                if (mysqli_num_rows($check_result) > 0) {

                    $row = mysqli_fetch_assoc($check_result);
                    $new_sup_id = $row['id'];

                    mysqli_query($con, "UPDATE `prj_supplier` SET `new_sup_id` = '$new_sup_id' WHERE `supplier_pan` = '$pan' AND `id` = '$history_table_fk_id'");
                    mysqli_query($con, "UPDATE pur_supplier SET old_id='$history_table_fk_id' WHERE id='$new_sup_id'");
                }
            }

            /*
             * Beneficiary details || Santosh Code
             */
            $subtype_id = $_POST['subtype_id'];

            $created_at   = date('Y-m-d H:i:s');
            $created_time = date('H:i:s');

            $bank_sql     = mysqli_query($con, "SELECT * FROM `creditor_bank_details` WHERE parent_id='$history_table_fk_id' AND	subtype='$subtype_id'");
            $bank_row     = mysqli_fetch_object($bank_sql);
            if ($bank_row) {

                $benificiary_check = mysqli_query($con, "SELECT beneficiary_nm FROM `fin_beneficiary_accuntdtls` WHERE `account_no` = '$bank_row->account_no' AND subtype = '$subtype_id' AND apvl_status != '6'");

                $gstin_exists = false;

                if (mysqli_num_rows($benificiary_check) > 0) {
                    while ($beneficiary_row = mysqli_fetch_object($benificiary_check)) {
                        $supplier_sql = mysqli_query($con, "SELECT `sup_tin_no` FROM `prj_supplier` WHERE `id` = '{$beneficiary_row->beneficiary_nm}'");
                        $supplier_row = mysqli_fetch_object($supplier_sql);

                        if ($supplier_row && trim($supplier_row->sup_tin_no) == trim($requestrecord->sup_tin_no)) {
                            $gstin_exists = true;
                            break;
                        }
                    }
                }

                if (!$gstin_exists) {
                    $root = $_SERVER['DOCUMENT_ROOT'];

                    $bank_source = $root . "/basic/master/customer_attach/bank_attach/" . $bank_row->bnkdtls_attch;
                    $bhim_source = $root . "/basic/master/customer_attach/bank_attach/" . $bank_row->bhimscrnshot_attch;
                    $bank_folder = $root . "/basic/master_fin/beneficiary/images/bnkdtls_attch/";
                    $bhim_folder = $root . "/basic/master_fin/beneficiary/images/bhimscreenshot_attch/";
                    $bank_dest = $bank_folder . $bank_row->bnkdtls_attch;
                    $bhim_dest = $bhim_folder . $bank_row->bhimscrnshot_attch;

                    if (empty($bank_row->bnkdtls_attch) || !file_exists($bank_source)) {
                        throw new Exception("Bank attachment not found.");
                    }

                    if (!copy($bank_source, $bank_dest)) {
                        throw new Exception("Failed to copy bank attachment.");
                    }

                    if (empty($bank_row->bhimscrnshot_attch) || !file_exists($bhim_source)) {
                        throw new Exception("BHIM screenshot not found.");
                    }

                    if (!copy($bhim_source, $bhim_dest)) {
                        throw new Exception("Failed to copy BHIM screenshot.");
                    }

                    mysqli_query($con, "INSERT INTO `fin_beneficiary_accuntdtls` (`subtype`, `beneficiary_nm`, `accunt_type`, `account_no`, `banknm`, `branchnam`, `domtic_ifsc`, `swift_code`, `bnkdtls_attch`, `bhimscrnshot_attch`, `reqmsg`, `created_by`, `creation_on`, `apvl_status`, `stage_no`, `from_where`) VALUES ('$bank_row->subtype', '$history_table_fk_id', '$bank_row->accunt_type', '$bank_row->account_no', '$bank_row->banknm', '$bank_row->branchnam', '$bank_row->domtic_ifsc', '$bank_row->swift_code', '$bank_row->bnkdtls_attch', '$bank_row->bhimscrnshot_attch', '$bank_row->reqmsg', '$bank_row->created_by', '$bank_row->creation_on', '0', '0', '2')");
                    $last_id = mysqli_insert_id($con);

                    mysqli_query($con, "INSERT INTO `fin_beneficiary_accunt_apvl` (`benficary_acunt_id`, `aprvl_stage`, `aprvl_id`, `apvl_attch`, `msg`, `ip_address`, `created_at`, `created_time`, `created_by`, `remarks`, `act_status`, `updated_on`) VALUES ('$last_id', '0', '$bank_row->created_by', 'Not Available', '$bank_row->reqmsg', '$ip_address', '$created_at', '$created_time', '$bank_row->created_by', 'Request Raised', '0', '$bank_row->creation_on')");

                    // All Activity Details
                    $sts_dtls = "Final Approved"; // put action status details
                } else {
                    throw new Exception("Bank Details Already Exists.");
                }
            }
        } else {

            $sup_status = 2;
            $updatestage_no = $approve_stage_no;

            // All Activity Details
            $sts_dtls = "Approved"; // put action status details
        }

        $module_dtls     = "master/creditor/vw_crdtr_suplier.php?id=" . $history_table_fk_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        $approve_culumn = "sup_status";
        $main_table     = "prj_supplier";
        $history_table  = "prj_creditor_history_details";
        $type           = "supplier";


        $sql_query = Set_status_details($con, $history_table_fk_id, $approve_culumn, $main_table, $history_table, $sup_status, $updatestage_no, $sessionid, $msg, $remarks, $type, $ip_address);
        if ($sql_query != '1') {
            throw new Exception("Set_status_details failed.");
        }

        $empid  = $_SESSION['ERP_SESS_ID'];
        $url    = "master/creditor/mngcreditor.php";
        $menuid = getMenuById($con, $url);

        $requestdetails = mysqli_query($con, "SELECT sup_status,created_by,stage_no FROM `prj_supplier` WHERE `id` = '" . $history_table_fk_id . "'");
        $requestrecord  = mysqli_fetch_object($requestdetails);
        if (!$requestrecord) {
            throw new Exception("Unable to fetch updated supplier details.");
        }

        $sup_status = $requestrecord->sup_status;
        $created_by = $requestrecord->created_by;
        $stage_no   = $requestrecord->stage_no;
        $deptid     = getdeptid($con, $created_by);

        $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id =" . $sessionid);
        $egqcr      = mysqli_fetch_object($empdetails);
        if (!$egqcr) {
            throw new Exception("Approver employee details not found.");
        }

        $creatornm = $egqcr->fullname;

        $project_id     = '';
        $subproj_id     = '';
        $reqamount      = '';
        $req_no         = '';
        $request_amount = '';

        $approval_date = date("Y-m-d H:i:s");

        $reciever      = getapprover($con, $menuid, $stage_no, $sup_status, $project_id, $subproj_id, $deptid, $reqamount, $empid);

        $notificationmsg = "New Supplier is approved by approver :  " . $creatornm . " and pending for approval in your side"; //notification msg

        saveNotice($con, $history_table_fk_id, "Supplier", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);

        mysqli_commit($con);
        echo 1;
        exit;
    } catch (Throwable $e) {

        mysqli_rollback($con);

        echo $e->getMessage();
        exit;
    }
}

// for reject
if ($action == 'reject') {
    $msg = $_REQUEST['rejct_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $history_table_fk_id = $_REQUEST['prj_sup_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'reject';
    $sup_status = 6;
    $approve_culumn = "sup_status";
    $main_table = "prj_supplier";
    $history_table = "prj_creditor_history_details";
    $type = "supplier";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $updatestage_no = $stage_no;
    $sql_query = Set_status_details($con, $history_table_fk_id, $approve_culumn, $main_table, $history_table, $sup_status, $updatestage_no, $sessionid, $msg, $remarks, $type, $ip_address);
    if ($sql_query) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "master/creditor/mngcreditor.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id` = '" . $history_table_fk_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $sup_status = $requestrecord->sup_status;
        $created_by = $requestrecord->created_by;
        $stage_no = $requestrecord->stage_no;
        $deptid = getdeptid($con, $created_by);
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $egqcr = mysqli_fetch_object($empdetails);
        $creatornm = $egqcr->fullname;
        $project_id = '';
        $subproj_id = '';
        $reqamount = '';
        $req_no = '';
        $request_amount = '';
        $approval_date = date("Y-m-d H:i:s");
        $reciever = getapprover($con, $menuid, $stage_no, $sup_status, $project_id, $subproj_id, $deptid, $reqamount, $empid);
        $notificationmsg = "Supplier is Rejected by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $history_table_fk_id, "Supplier", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);

        // All Activity Details
        $sts_dtls        = "Rejected";
        $module_dtls     = "master/creditor/vw_crdtr_suplier.php?id=" . $history_table_fk_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        echo 1;
    }
}

//for hold
if ($action == 'hold') {
    $msg = $_REQUEST['hold_msg'];
    $hold_days = $_REQUEST['hold_days'];
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $history_table_fk_id = $_REQUEST['prj_sup_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'Hold';
    $sup_status = 4;
    $updatestage_no = $stage_no;
    $approve_culumn = "sup_status";
    $main_table = "prj_supplier";
    $history_table = "prj_creditor_history_details";
    $type = "supplier";
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $sql_query = Set_status_hold_details($con, $history_table_fk_id, $approve_culumn, $main_table, $history_table, $sup_status, $updatestage_no, $sessionid, $hold_days, $hold_end_date, $msg, $remarks, $type, $ip_address);
    if ($sql_query) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "master/creditor/mngcreditor.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id` = '" . $history_table_fk_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $sup_status = $requestrecord->sup_status;
        $created_by = $requestrecord->created_by;
        $stage_no = $requestrecord->stage_no;
        $deptid = getdeptid($con, $created_by);
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $egqcr = mysqli_fetch_object($empdetails);
        $creatornm = $egqcr->fullname;
        $project_id = '';
        $subproj_id = '';
        $reqamount = '';
        $req_no = '';
        $request_amount = '';
        $approval_date = date("Y-m-d H:i:s");
        $reciever = getapprover($con, $menuid, $stage_no, $sup_status, $project_id, $subproj_id, $deptid, $reqamount, $empid);
        $notificationmsg = "Supplier is Holded by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $history_table_fk_id, "Supplier", $req_no, $url, $request_amount, $notificationmsg, $created_by, $empid, $approval_date);

        // All Activity Details
        $sts_dtls        = "Hold";
        $module_dtls     = "master/creditor/vw_crdtr_suplier.php?id=" . $history_table_fk_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        echo 1;
    }
}

//for release
if ($action == 'release') {
    $msg = $_REQUEST['release_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $history_table_fk_id = $_REQUEST['prj_sup_id'];
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'released';
    $sup_status = 95;
    $updatestage_no = $stage_no;
    $approve_culumn = "sup_status";
    $main_table = "prj_supplier";
    $history_table = "prj_creditor_history_details";
    $type = "supplier";
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $sql_query = Set_status_release_details($con, $history_table_fk_id, $approve_culumn, $main_table, $history_table, $sup_status, $updatestage_no, $sessionid, $msg, $remarks, $type, $ip_address);
    if ($sql_query) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "master/creditor/mngcreditor.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id` = '" . $history_table_fk_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $sup_status = $requestrecord->sup_status;
        $created_by = $requestrecord->created_by;
        $stage_no = $requestrecord->stage_no;
        $deptid = getdeptid($con, $created_by);
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $egqcr = mysqli_fetch_object($empdetails);
        $creatornm = $egqcr->fullname;
        $project_id = '';
        $subproj_id = '';
        $reqamount = '';
        $req_no = '';
        $request_amount = '';
        $approval_date = date("Y-m-d H:i:s");
        $reciever = getapprover($con, $menuid, $stage_no, $sup_status, $project_id, $subproj_id, $deptid, $reqamount, $empid);
        $notificationmsg = "Supplier is Released by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $history_table_fk_id, "Supplier", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);

        // All Activity Details
        $sts_dtls        = "Released";
        $module_dtls     = "master/creditor/vw_crdtr_suplier.php?id=" . $history_table_fk_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        echo 1;
    }
}

//for recheck
if ($action == 'recheck') {
    $msg = $_REQUEST['rechk_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $history_table_fk_id = $_REQUEST['prj_sup_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'Recheck';
    $sup_status = 3;
    $updatestage_no = 0;
    $approve_culumn = "sup_status";
    $main_table = "prj_supplier";
    $history_table = "prj_creditor_history_details";
    $type = "Supplier";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql_query = Set_status_recheck_details($con, $history_table_fk_id, $approve_culumn, $main_table, $history_table, $sup_status, $updatestage_no, $sessionid, $msg, $remarks, $type, $ip_address);
    if ($sql_query) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "master/creditor/mngcreditor.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id` = '" . $history_table_fk_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $sup_status = $requestrecord->sup_status;
        $created_by = $requestrecord->created_by;
        $stage_no = $requestrecord->stage_no;
        $deptid = getdeptid($con, $created_by);
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $egqcr = mysqli_fetch_object($empdetails);
        $creatornm = $egqcr->fullname;
        $project_id = '';
        $subproj_id = '';
        $reqamount = '';
        $req_no = '';
        $request_amount = '';
        $approval_date = date("Y-m-d H:i:s");
        $reciever = getapprover($con, $menuid, $stage_no, $sup_status, $project_id, $subproj_id, $deptid, $reqamount, $empid);
        $notificationmsg = "Supplier is Rechecked by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $history_table_fk_id, "Supplier", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);

        // All Activity Details
        $sts_dtls        = "Rechecked";
        $module_dtls     = "master/creditor/vw_crdtr_suplier.php?id=" . $history_table_fk_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        echo 1;
    }
}
