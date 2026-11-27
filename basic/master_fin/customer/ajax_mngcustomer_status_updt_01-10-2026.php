<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../erp_reports/all_activity/function.php");
include_once('set_fincust_status_updt.php');

//Rashmi's Activity start
include_once("../../erp_reports/all_activity/function.php");
$module          = "Master Data";
$sub_module      = "General";
$sub_sub_module  = "Manage Customer";
$sub_sub_module2 = "Customer Approval";
//Rashmi's Activity end

date_default_timezone_set("Asia/Calcutta");
?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}

// for approve
if ($_POST['action'] == 'approve') {

    mysqli_autocommit($con, false);
    mysqli_begin_transaction($con);

    try {
        $msg          = $_REQUEST['appr_msg'];
        $menuid       = $_REQUEST['menu_id'];
        $status       = $_REQUEST['status'];
        $creator      = $_REQUEST['creator'];
        $fin_cust_id  = $_REQUEST['fin_cust_id'];
        $dept_id      = getdeptid($con, $creator);
        $stage_no     = $_REQUEST['stage_no'];
        $tot_stage    = getTotalapprovalstage($con, $menuid);
        $created_on   = date('Y-m-d H:i:s');
        $sessionid    = $_SESSION['ERP_SESS_ID'];
        $cashstatus   = Checkcashstatus($con, $menuid); // to get financial status
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $subtype_id = $_REQUEST['subtype'];

        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        if (!$recordetails) {
            throw new Exception("ERR_MODULE_APPROVAL_MATRIX: " . mysqli_error($con));
        }
        $getrecid     = mysqli_fetch_object($recordetails);
        $parent_id    = $getrecid->id;

        if ($cashstatus == '0') {
            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            if (!$approval_sqrydtls) {
                throw new Exception("ERR_MODULE_APPROVAL_MATRIX_DETAILS: " . mysqli_error($con));
            }
            $getstage_details = mysqli_fetch_object($approval_sqrydtls);
            $appro_stage_no = $getstage_details->stage_no; // get approval stage number 
            $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no); // Get Dynamic Remark
        }

        // ---------- FINAL APPROVAL ----------
        if ($appro_stage_no == 0) {
            $cust_status = 1;
            $updatestage_no = 11;
            $created_time = date('H:i:s');
            // --- CREDITOR BANK DETAILS ---
            $bank_sql = mysqli_query($con, "SELECT * FROM `creditor_bank_details` WHERE parent_id='$fin_cust_id' AND subtype= '$subtype_id'");
            if (!$bank_sql) {
                throw new Exception("ERR_CREDITOR_BANK_DETAILS: " . mysqli_error($con));
            }
            $row = mysqli_fetch_object($bank_sql);
 //print_r($row);die();
            // --- BENEFICIARY ACCOUNT INSERTION ---
            if ($row) {

                // beneficiary account exists check
                $check_beneficiary = mysqli_query($con, "SELECT beneficiary_nm FROM `fin_beneficiary_accuntdtls` WHERE `account_no`='$row->account_no' AND subtype = '$subtype_id' AND apvl_status !='6'");
                if (!$check_beneficiary) {
                    throw new Exception("ERR_BENEFICIARY_DETAILS_ACCOUNT_QUERY: " . mysqli_error($con));
                }

                $gstin_exists = false;

                $customer_qry = mysqli_query($con, "SELECT gstin FROM `fin_customers` WHERE `id` = '$fin_cust_id'");
                if (!$customer_qry) {
                    throw new Exception("ERR_CUSTOMER_GSTIN_QUERY: " . mysqli_error($con));
                }
                $customerData  = mysqli_fetch_object($customer_qry);
                if (!$customerData) {
                    throw new Exception("CUSTOMER_GSTIN_NOT_FOUND");
                }

                if (mysqli_num_rows($check_beneficiary) > 0) {
                    while ($beneficiary_row = mysqli_fetch_object($check_beneficiary)) {
                        $customer_sql = mysqli_query($con, "SELECT `gstin` FROM `fin_customers` WHERE `id` = '{$beneficiary_row->beneficiary_nm}'");
                        $customer_row = mysqli_fetch_object($customer_sql);

                        if ($customer_row && trim($customer_row->gstin) != '' && trim($customerData->gstin) != '' && trim($customer_row->gstin) == trim($customerData->gstin)) {
                            $gstin_exists = true;
                            break;
                        }
                    }
                }

                // ----IF BENEFICIARY EXISTS THROW EXCEPTION ----
                if ($gstin_exists) {
                    throw new Exception("BENEFICIARY_EXISTS");
                } else if (!$gstin_exists) {
                    $root = $_SERVER['DOCUMENT_ROOT'];

                    $bank_source = $root . "/basic/master_fin/customer/Bank_Attach/" . $row->bnkdtls_attch;
                    $bhim_source = $root . "/basic/master_fin/customer/Bank_Attach/" . $row->bhimscrnshot_attch;


                    $bank_folder = $root . "/basic/master_fin/beneficiary/images/bnkdtls_attch/";
                    $bhim_folder = $root . "/basic/master_fin/beneficiary/images/bhimscreenshot_attch/";


                    $bank_dest = $bank_folder . $row->bnkdtls_attch;
                    $bhim_dest = $bhim_folder . $row->bhimscrnshot_attch;


                    if (!file_exists($bank_source)) {
                        throw new Exception("BANK SOURCE FILE NOT FOUND");
                    }
                    if (!file_exists($bhim_source)) {
                        throw new Exception("BHIM SOURCE FILE NOT FOUND");
                    }
                    if (!copy($bank_source, $bank_dest)) {
                        throw new Exception('BANK COPY FAILED');
                    }

                    if (!copy($bhim_source, $bhim_dest)) {
                        throw new Exception('BHIM COPY FAILED');
                    }

                    //---For Cheque Image by Puja
                    if (!empty($row->chqbook_attch)) {
                        $chqbook_source = $root . "/basic/master_fin/customer/chqbook_attachmnt/" . $row->chqbook_attch;

                        $chqbook_folder = $root . "/basic/master_fin/beneficiary/images/chqbook_attachmnt/";

                        $chqbook_dest = $chqbook_folder . $row->chqbook_attch;

                        if (!file_exists($chqbook_source)) {
                            throw new Exception("CHEQUE BOOK SOURCE FILE NOT FOUND");
                        }
                        if (!copy($chqbook_source, $chqbook_dest)) {
                            throw new Exception('CHEQUE BOOK COPY FAILED');
                        }

                        $verifyReason = mysqli_real_escape_string($con, $row->verifyReason);
                        $chqbook_attch_data = mysqli_real_escape_string($con, $row->chqbook_attch);
                        $verifyStatus_data = mysqli_real_escape_string($con,  $row->verifyStatus);
                    } else {
                        $verifyReason = '';
                        $chqbook_attch_data = '';
                        $verifyStatus_data  = '';
                    }


                    // -------- INSERT BENEFICIARY DETAILS ----------
                    $insert_bene = mysqli_query($con, "INSERT INTO `fin_beneficiary_accuntdtls` (`subtype`, `beneficiary_nm`, `accunt_type`, `account_no`, `banknm`, `branchnam`,`domtic_ifsc`, `swift_code`, `bnkdtls_attch`, `bhimscrnshot_attch`,`reqmsg`, `created_by`, `creation_on`, `apvl_status`, `stage_no`,`entry_stats`,`from_where`, `chqbook_attch`, `verifyStatus`, `verifyReason`) VALUES ('$row->subtype', '$fin_cust_id', '$row->accunt_type', '$row->account_no','$row->banknm', '$row->branchnam', '$row->domtic_ifsc', '$row->swift_code', '$row->bnkdtls_attch', '$row->bhimscrnshot_attch', '$row->reqmsg','$row->created_by', '$row->creation_on','0','0','1','7','$chqbook_attch_data','$verifyStatus_data','$verifyReason')");
                    if (!$insert_bene) {
                        throw new Exception("ERR_BENEFICIARY_INSERT_FAILED");
                    }
                    $last_beneficiary = mysqli_insert_id($con);

                    // ------- INSERT BENEFICIARY APPROVAL DETAILS -----
                    $insert_apv_bene =  mysqli_query($con, "INSERT INTO `fin_beneficiary_accunt_apvl` (`benficary_acunt_id`, `aprvl_stage`, `aprvl_id`, `apvl_attch`, `msg`, `ip_address`, `created_at`, `created_time`, `created_by`, `remarks`, `act_status`, `updated_on`) VALUES ('$last_beneficiary','0','$sessionid','','$msg','$ip_address', '$created_on','$created_time','$sessionid','Request Raised','0','$row->creation_on')");
                    if (!$insert_apv_bene) {
                        throw new Exception("ERR_BENEFICIARY_APPROVAL_INSERT_FAILED");
                    }
                }
            }
        } else {
            $cust_status = 2;
            $updatestage_no = $appro_stage_no;
        }

        $approve_culumn = "cust_status";
        $main_table = "fin_customers";
        $history_table = "fin_customers_history_details";

        $sql_query = Set_status_details($con, $fin_cust_id, $approve_culumn, $main_table, $history_table, $cust_status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address);
        if ($sql_query != 1) {
            throw new Exception("ERR_SET_STATUS_DETAILS_FAILED");
        }

        $url = "master_fin/customer/mngcustomer.php";
        $menuid = getMenuById($con, $url);

        $requestdetails = mysqli_query($con, "SELECT cust_status,created_by,stage_no FROM `fin_customers` WHERE `id` = '" . $fin_cust_id . "'");
        if (!$requestdetails) {
            throw new Exception("ERR_CUSTOMER_DETAILS");
        }
        $requestrecord = mysqli_fetch_object($requestdetails);

        $cust_status = $requestrecord->cust_status;
        $created_by = $requestrecord->created_by;
        $stage_no = $requestrecord->stage_no;
        $deptid = getdeptid($con, $created_by);

        $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id =" . $sessionid);
        if (!$empdetails) {
            throw new Exception("ERR_MASTER_EMPLOYEE_DETAILS");
        }
        $egqcr = mysqli_fetch_object($empdetails);

        $creatornm = $egqcr->fullname;
        $customerdetails = mysqli_query($con, "SELECT id FROM fin_customers_history_details WHERE fin_cust_id = '" . $fin_cust_id . "'");
        if (!$customerdetails) {
            throw new Exception("ERR_CUSTOMER_HISTORY_DETAILS");
        }
        $cust_id = mysqli_fetch_object($customerdetails);

        $last_id = $cust_id->id;
        $project_id = '';
        $subproj_id = '';
        $request_amount = '';
        $req_no = '';
        $reciever = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $sessionid);
        $notificationmsg = "New Customer is Approved  by :  " . $creatornm . " and is pending for Approval in your side. "; //notification msg
        saveNotice($con, $last_id, "Manage Customer", $req_no, $url, $request_amount, $notificationmsg, $reciever, $sessionid, $created_on);

        //Rashmi's Activity start
        $sts_dtls = "Approved";
        $module_dtls = "master_fin/customer/vwcustomer.php?id=" . $fin_cust_id;
        if ($cust_status == 1) {
            $sts_dtls = "Final Approved";
        }
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        //Rashmi's Activity end

        mysqli_commit($con);
        mysqli_autocommit($con, true);
        echo 1;
    } catch (Exception $e) {
        mysqli_rollback($con);
        mysqli_autocommit($con, true);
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
    $fin_cust_id = $_REQUEST['fin_cust_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'Reject';
    $cust_status = 6;
    $approve_culumn = "cust_status";
    $main_table = "fin_customers";
    $history_table = "fin_customers_history_details";
    $updatestage_no = $stage_no;
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql_query = Set_status_details($con, $fin_cust_id, $approve_culumn, $main_table, $history_table, $cust_status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address);
    if ($sql_query) {
        $url = "master_fin/customer/mngcustomer.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `id` = '" . $fin_cust_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $cust_status = $requestrecord->cust_status;
        $created_by = $requestrecord->created_by;
        $stage_no = $requestrecord->stage_no;
        $deptid = getdeptid($con, $created_by);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $egqcr = mysqli_fetch_object($empdetails);
        $creatornm = $egqcr->fullname;
        $project_id = '';
        $subproj_id = '';
        $request_amount = '';
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $employeeid = getapprover($con, $menuid, $stage_no, $cust_status, $project_id, $subproj_id, $deptid, $request_amount, $sessionid);
        $notificationmsg = "Customer is Rejected by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $fin_cust_id, "Manage Customer", $req_no, $url, $request_amount, $notificationmsg, $employeeid, $sessionid, $approval_date);

        //Rashmi's Activity start
        $sts_dtls = "Rejected";
        $module_dtls = "master_fin/customer/vwcustomer.php?id=" . $fin_cust_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        //Rashmi's Activity start

        //echo 1;
        $fetchentry = mysqli_query($con, "SELECT entry FROM fin_customers WHERE id = '$fin_cust_id' AND entry = 'Sales'");
        $fetchentryNumrows = mysqli_num_rows($fetchentry);

        if ($fetchentryNumrows > 0) {
            $interestedquery = mysqli_query($con, "UPDATE rtl_add_retailer SET conversion_cust_id = NULL,conversion='0' WHERE conversion_cust_id =" . $fin_cust_id);
        }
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
    $fin_cust_id = $_REQUEST['fin_cust_id'];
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
    $cust_status = 4;
    $updatestage_no = $stage_no;
    $approve_culumn = "cust_status";
    $main_table = "fin_customers";
    $history_table = "fin_customers_history_details";
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $sql_query = Set_status_hold_details($con, $fin_cust_id, $approve_culumn, $main_table, $history_table, $cust_status, $updatestage_no, $sessionid, $hold_days, $hold_end_date, $msg, $remarks, $ip_address);
    if ($sql_query) {
        $url = "master_fin/customer/mngcustomer.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `id` = '" . $fin_cust_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $cust_status = $requestrecord->cust_status;
        $created_by = $requestrecord->created_by;
        $stage_no = $requestrecord->stage_no;
        $deptid = getdeptid($con, $created_by);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $egqcr = mysqli_fetch_object($empdetails);
        $creatornm = $egqcr->fullname;
        $customerdetails = mysqli_query($con, "SELECT * FROM fin_customers_history_details WHERE fin_cust_id = '" . $id . "'");
        $cust_id = mysqli_fetch_object($customerdetails);
        $last_id = $cust_id->id;
        $project_id = '';
        $subproj_id = '';
        $request_amount = '';
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $employeeid = getapprover($con, $menuid, $stage_no, $cust_status, $project_id, $subproj_id, $deptid, $request_amount, $sessionid);
        $notificationmsg = "Customer is Holded by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $last_id, "Manage Customer", $req_no, $url, $request_amount, $notificationmsg, $created_by, $sessionid, $approval_date);

        //Rashmi's Activity start
        $sts_dtls = "Hold";
        $module_dtls = "master_fin/customer/vwcustomer.php?id=" . $fin_cust_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        //Rashmi's Activity end

        echo 1;
    }
}

//for release
if ($action == 'release') {
    $msg = $_REQUEST['release_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $fin_cust_id = $_REQUEST['fin_cust_id'];
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'released';
    $cust_status = 2;
    $updatestage_no = $stage_no;
    $approve_culumn = "cust_status";
    $main_table = "fin_customers";
    $history_table = "fin_customers_history_details";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql_query = Set_status_release_details($con, $fin_cust_id, $approve_culumn, $main_table, $history_table, $cust_status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address);
    if ($sql_query) {
        $url = "master_fin/customer/mngcustomer.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `id` = '" . $fin_cust_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $cust_status = $requestrecord->cust_status;
        $created_by = $requestrecord->created_by;
        $stage_no = $requestrecord->stage_no;
        $deptid = getdeptid($con, $created_by);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $egqcr = mysqli_fetch_object($empdetails);
        $creatornm = $egqcr->fullname;
        $project_id = '';
        $subproj_id = '';
        $request_amount = '';
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $employeeid = getapprover($con, $menuid, $stage_no, $cust_status, $project_id, $subproj_id, $deptid, $request_amount, $sessionid);
        $notificationmsg = "Customer is Released by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $fin_cust_id, "Manage Customer", $req_no, $url, $request_amount, $notificationmsg, $employeeid, $sessionid, $approval_date);

        //Rashmi's Activity start
        $sts_dtls = "Released";
        $module_dtls = "master_fin/customer/vwcustomer.php?id=" . $fin_cust_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        //Rashmi's Activity end

        echo 1;
    }
}

//for recheck
if ($action == 'recheck') {
    $msg = $_REQUEST['rechk_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $fin_cust_id = $_REQUEST['fin_cust_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'recheck';
    $cust_status = 3;
    $updatestage_no = 0;
    $approve_culumn = "cust_status";
    $main_table = "fin_customers";
    $history_table = "fin_customers_history_details";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql_query = Set_status_recheck_details($con, $fin_cust_id, $approve_culumn, $main_table, $history_table, $cust_status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address);
    if ($sql_query) {
        $url = "master_fin/customer/mngcustomer.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `id` = '" . $fin_cust_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $cust_status = $requestrecord->cust_status;
        $created_by = $requestrecord->created_by;
        $stage_no = $requestrecord->stage_no;
        $deptid = getdeptid($con, $created_by);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $egqcr = mysqli_fetch_object($empdetails);
        $creatornm = $egqcr->fullname;
        $project_id = '';
        $subproj_id = '';
        $request_amount = '';
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $employeeid = getapprover($con, $menuid, $stage_no, $cust_status, $project_id, $subproj_id, $deptid, $request_amount, $sessionid);
        $notificationmsg = "Customer is Rechecked by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $fin_cust_id, "Manage Customer", $req_no, $url, $request_amount, $notificationmsg, $employeeid, $sessionid, $approval_date);

        //Rashmi's Activity start
        $sts_dtls = "Rechecked";
        $module_dtls = "master_fin/customer/vwcustomer.php?id=" . $fin_cust_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        //Rashmi's Activity end

        echo 1;
    }
}
