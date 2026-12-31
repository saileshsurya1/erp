<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once('status_updt.php');
include_once("../../erp_reports/all_activity/function.php");

date_default_timezone_set("Asia/Calcutta");
?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
// start sailesh
$action = '';
if (!empty($_POST['action'])) {
    $action = mysqli_real_escape_string($con, trim($_POST['action']));
}
if ($action == '') {
    echo 'Invalid action.';
    exit;
}

$url            = "master/creditor/mngcreditor.php";
$approve_culumn = "tport_status";
$main_table     = "prj_transport";
$history_table  = "prj_creditor_history_details";
$type           = "transport";
$refidcol       = "parent_id";
$approvercol    = "created_by";
$statuscol      = "act_status";
$stage_no_name  = "stage_no";
$ip_address     = mysqli_real_escape_string($con, $_SERVER['REMOTE_ADDR']);


$group_id_nm = 'group_id';
//  end sailesh 23-12-26

$module          = "Master Data";
$sub_module      = "General";
$sub_sub_module  = "Manage Creditors";
$sub_sub_module2 = "Transport Details";

// for approve
if ($action == 'approve') {

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($con);

    try {
        // start sailesh
        $msg = '';
        if (isset($_REQUEST['appr_msg'])) {
            $msg = mysqli_real_escape_string($con, trim($_REQUEST['appr_msg']));
        }
        $history_table_fk_id = 0;
        if (isset($_REQUEST['prj_transport_id'])) {
            $history_table_fk_id = intval($_REQUEST['prj_transport_id']);
        }
        if (!empty($_REQUEST['menu_id'])) {
            $menuid = intval($_REQUEST['menu_id']);
        } else {
            $menuid = getMenuById($con, $url);
        }
        $project_id = '';
        if (isset($_REQUEST['project_id'])) {
            $project_id = mysqli_real_escape_string($con, trim($_REQUEST['project_id']));
        }
        $subproj_id = '';
        if (isset($_REQUEST['subproj_id'])) {
            $subproj_id = mysqli_real_escape_string($con, trim($_REQUEST['subproj_id']));
        }
        $orgn_id = '';
        if (isset($_REQUEST['orgn_id'])) {
            $orgn_id = mysqli_real_escape_string($con, trim($_REQUEST['orgn_id']));
        }
        $request_amount = '';
        if (isset($_REQUEST['request_amount'])) {
            $request_amount = mysqli_real_escape_string($con, trim($_REQUEST['request_amount']));
        }

        $created_on = date('Y-m-d H:i:s');
        $sessionid  = $_SESSION['ERP_SESS_ID'];

        // Fetch record from main table
        $tport_dtls = mysqli_query($con, "SELECT `id`, `tport_status`, `stage_no`, `created_by`, `group_subtype` FROM `$main_table` WHERE `id` = '$history_table_fk_id' LIMIT 1");
        $tport_rec  = mysqli_fetch_object($tport_dtls);
        if (!$tport_rec) {
            throw new Exception("Transport record not found.");
        }

        if (isset($_REQUEST['status']) && $_REQUEST['status'] !== '') {
            $status = mysqli_real_escape_string($con, trim($_REQUEST['status']));
        } else {
            $status = $tport_rec->tport_status;
        }
        if (isset($_REQUEST['stage_no']) && $_REQUEST['stage_no'] !== '') {
            $stage_no = mysqli_real_escape_string($con, trim($_REQUEST['stage_no']));
        } else {
            $stage_no = $tport_rec->stage_no;
        }
        $creator = $tport_rec->created_by;
        $dept_id = getdeptid($con, $creator);

        $group_id = 1;
        $where = "$refidcol = '$history_table_fk_id' ORDER BY `id` DESC LIMIT 1";
        $db_group_id = getDbResult($con, $group_id_nm, $history_table, $where);
        if (!empty($db_group_id)) {
            $group_id = intval($db_group_id);
        } else if (!empty($_REQUEST['group_id'])) {
            $group_id = intval($_REQUEST['group_id']);
        }


        // Latest approval function (supports IN, IN-parallel, JP, SP, CP and role-based stages)
        $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $request_amount, $history_table_fk_id, $status, $history_table, $refidcol, $approvercol, $statuscol, $project_id, $subproj_id, $dept_id, $creator, $orgn_id, $stage_no_name, $group_id_nm, $group_id);

        if (!is_array($resultdatas) || count($resultdatas) < 6) {
            if (is_string($resultdatas)) {
                throw new Exception($resultdatas);
            } else {
                throw new Exception("Approval matrix details not found.");
            }
        }

        $tport_status   = $resultdatas[0]; // status for main table
        $updatestage_no = $resultdatas[1]; // stage no for main table
        $apstatus       = $resultdatas[2]; // status for history table (99, 92, 91, 97, 93, 1)
        $remarks        = $resultdatas[3]; // remark for history table
        $apprvstageno   = $resultdatas[4]; // stage no for history table
        if (!empty($resultdatas[5])) {
            $apprvgroupid = intval($resultdatas[5]);
        } else {
            $apprvgroupid = $group_id;
        }

        /*
         * FINAL APPROVAL
         */
        if ($tport_status == '1') {
            $sts_dtls = "Final Approved"; // put action status details

            /*
             * Beneficiary details 
             * Santosh Code
             */
            if (!empty($_POST['subtype_id'])) {
                $subtype_id = mysqli_real_escape_string($con, trim($_POST['subtype_id']));
            } else {
                $subtype_id = mysqli_real_escape_string($con, $tport_rec->group_subtype);
            }
            $created_at   = date('Y-m-d H:i:s');
            $created_time = date('H:i:s');
            //  end sailesh 23-12-26

            $bank_sql = mysqli_query($con, "SELECT * FROM `creditor_bank_details` WHERE parent_id='$history_table_fk_id' AND subtype='$subtype_id'");
            $bank_row = mysqli_fetch_object($bank_sql);
            if ($bank_row) {

                $benificiary_check = mysqli_query($con, "SELECT beneficiary_nm FROM `fin_beneficiary_accuntdtls` WHERE `account_no` = '$bank_row->account_no' AND `subtype` = '$subtype_id' AND `apvl_status` != '6'");

                $gstin_exists = false;

                $transport_qry  = mysqli_query($con, "SELECT gstin FROM `prj_transport` WHERE `id` = '$history_table_fk_id'");
                $transportData  = mysqli_fetch_object($transport_qry);

                if (!$transportData) {
                    throw new Exception("Unable to fetch transport details.");
                }

                if (mysqli_num_rows($benificiary_check) > 0) {
                    while ($beneficiary_row = mysqli_fetch_object($benificiary_check)) {
                        $transport_sql = mysqli_query($con, "SELECT `gstin` FROM `prj_transport` WHERE `id` = '{$beneficiary_row->beneficiary_nm}'");
                        $transport_row = mysqli_fetch_object($transport_sql);

                        if ($transport_row && trim($transport_row->gstin) == trim($transportData->gstin)) {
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
                    $bank_dest   = $bank_folder . $bank_row->bnkdtls_attch;
                    $bhim_dest   = $bhim_folder . $bank_row->bhimscrnshot_attch;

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

                    $bank_subtype       = mysqli_real_escape_string($con, $bank_row->subtype);
                    $beneficiary_nm     = intval($history_table_fk_id);
                    $accunt_type        = mysqli_real_escape_string($con, $bank_row->accunt_type);
                    $account_no         = mysqli_real_escape_string($con, $bank_row->account_no);
                    $banknm             = mysqli_real_escape_string($con, $bank_row->banknm);
                    $branchnam          = mysqli_real_escape_string($con, $bank_row->branchnam);
                    $domtic_ifsc        = mysqli_real_escape_string($con, $bank_row->domtic_ifsc);
                    $swift_code         = mysqli_real_escape_string($con, $bank_row->swift_code);
                    $bnkdtls_attch      = mysqli_real_escape_string($con, $bank_row->bnkdtls_attch);
                    $bhimscrnshot_attch = mysqli_real_escape_string($con, $bank_row->bhimscrnshot_attch);
                    $reqmsg             = mysqli_real_escape_string($con, $bank_row->reqmsg);
                    $created_by         = intval($bank_row->created_by);
                    $creation_on        = mysqli_real_escape_string($con, $bank_row->creation_on);

                    // ---------------- INSERT BENEFICIARY ----------------
                    mysqli_query($con, "INSERT INTO `fin_beneficiary_accuntdtls` (`subtype`, `beneficiary_nm`, `accunt_type`, `account_no`, `banknm`, `branchnam`,`domtic_ifsc`, `swift_code`, `bnkdtls_attch`, `bhimscrnshot_attch`,`reqmsg`, `created_by`, `creation_on`, `apvl_status`, `stage_no`,`from_where`) VALUES ('$bank_subtype', '$beneficiary_nm', '$accunt_type', '$account_no', '$banknm', '$branchnam', '$domtic_ifsc', '$swift_code', '$bnkdtls_attch', '$bhimscrnshot_attch', '$reqmsg', '$created_by', '$creation_on', '0', '0', '5')");
                    $last_id = mysqli_insert_id($con);

                    mysqli_query($con, "INSERT INTO `fin_beneficiary_accunt_apvl` (`benficary_acunt_id`, `aprvl_stage`, `aprvl_id`, `apvl_attch`, `msg`, `ip_address`, `created_at`, `created_time`, `created_by`, `remarks`, `act_status`, `updated_on`) VALUES ('$last_id','0','$created_by','Not Available','$reqmsg','$ip_address', '$created_at','$created_time','$created_by','Request Raised','0','$creation_on')");

                    // All Activity Details
                    $sts_dtls = "Final Approved"; // put action status details
                } else {
                    throw new Exception("Bank Details Already Exists.");
                }
            }
        } else {
            // All Activity Details
            $sts_dtls = "Approved"; // put action status details
        }
        $module_dtls     = "master/creditor/view_crdtr_transport.php?id=" . $history_table_fk_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        // start sailesh
        // Update main table with main status/stage and insert history table with apstatus/apprvstageno/group_id
        $entry_date   = date('Y-m-d H:i:s');
        $remarks_esc  = mysqli_real_escape_string($con, $remarks);
        $nstatus_esc  = mysqli_real_escape_string($con, $tport_status);
        $cstage_esc   = mysqli_real_escape_string($con, $updatestage_no);
        $apstatus_esc = mysqli_real_escape_string($con, $apstatus);
        $astage_esc   = mysqli_real_escape_string($con, $apprvstageno);
        $sess_val     = intval($sessionid);

        $update_main = mysqli_query($con, "UPDATE `$main_table` SET `$approve_culumn` = '$nstatus_esc', `stage_no` = '$cstage_esc' WHERE `id` = $history_table_fk_id");
        if (!$update_main) {
            throw new Exception("Failed to update transport status.");
        }


        $insert_hist = mysqli_query($con, "INSERT INTO `$history_table` (`parent_id`, `message`, `created_at`, `created_by`, `remarks`, `stage_no`, `act_status`, `type`, `table_name`, `ip_address`, `group_id`) VALUES ('$history_table_fk_id', '$msg', '$entry_date', '$sess_val', '$remarks_esc', '$astage_esc', '$apstatus_esc', '$type', '$main_table', '$ip_address', '$apprvgroupid')");

        if (!$insert_hist) {
            throw new Exception("Failed to insert approval history.");
        }

        $empid  = $_SESSION['ERP_SESS_ID'];
        $menuid = getMenuById($con, $url);

        $requestdetails = mysqli_query($con, "SELECT tport_status, created_by, stage_no FROM `$main_table` WHERE `id` = '$history_table_fk_id'");
        $requestrecord  = mysqli_fetch_object($requestdetails);
        if (!$requestrecord) {
            throw new Exception("Unable to fetch updated transport details.");
        }

        $upd_tport_status = $requestrecord->tport_status;
        $created_by       = $requestrecord->created_by;
        $deptid           = getdeptid($con, $created_by);

        $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = " . intval($sessionid));
        $egqcr      = mysqli_fetch_object($empdetails);
        if (!$egqcr) {
            throw new Exception("Approver employee details not found.");
        }
        $creatornm = $egqcr->fullname;

        $req_no        = '';
        $approval_date = date("Y-m-d H:i:s");

        if ($upd_tport_status == '1') {
            $reciever        = $created_by;
            $notificationmsg = "Transport is Final Approved by approver : " . $creatornm;
        } else {
            $reciever = getapprover($con, $menuid, $apprvstageno, $upd_tport_status, $project_id, $subproj_id, $deptid, $request_amount, $created_by, $history_table, $refidcol, $history_table_fk_id, $statuscol, $stage_no_name, $approvercol, $orgn_id, $group_id_nm, $apprvgroupid);
            $notificationmsg = "New Transport is approved by approver :  " . $creatornm . " and pending for approval in your side"; //notification msg
        }

        if (!empty($reciever)) {
            saveNotice($con, $history_table_fk_id, "Transport", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);
        }
        //  end sailesh 23-12-26

        mysqli_commit($con);
        echo 1;
        exit;
    } catch (Exception $e) {

        mysqli_rollback($con);

        echo $e->getMessage();
        exit;
    }
}

// for reject
if ($action == 'reject') {
    // start sailesh
    $msg = '';
    if (isset($_REQUEST['rejct_msg'])) {
        $msg = mysqli_real_escape_string($con, trim($_REQUEST['rejct_msg']));
    }
    $history_table_fk_id = 0;
    if (isset($_REQUEST['prj_transport_id'])) {
        $history_table_fk_id = intval($_REQUEST['prj_transport_id']);
    }
    if (!empty($_REQUEST['menu_id'])) {
        $menuid = intval($_REQUEST['menu_id']);
    } else {
        $menuid = getMenuById($con, $url);
    }
    $tport_dtls = mysqli_query($con, "SELECT `id`, `tport_status`, `stage_no`, `created_by` FROM `$main_table` WHERE `id` = '$history_table_fk_id' LIMIT 1");
    $tport_rec  = $tport_dtls ? mysqli_fetch_object($tport_dtls) : null;
    if (!$tport_rec) {
        echo "Transport record not found.";
        exit;
    }
    $creator = $tport_rec->created_by;
    if (isset($_REQUEST['stage_no']) && $_REQUEST['stage_no'] !== '') {
        $stage_no = mysqli_real_escape_string($con, trim($_REQUEST['stage_no']));
    } else {
        $stage_no = $tport_rec->stage_no;
    }
    $group_id = 1;
    $where = "$refidcol = '$history_table_fk_id' ORDER BY `id` DESC LIMIT 1";
    $db_group_id = getDbResult($con, $group_id_nm, $history_table, $where);
    if (!empty($db_group_id)) {
        $group_id = intval($db_group_id);
    } else if (!empty($_REQUEST['group_id'])) {
        $group_id = intval($_REQUEST['group_id']);
    }
    $sessionid      = $_SESSION['ERP_SESS_ID'];
    $remarks        = 'reject';
    $tport_status   = 6;
    $updatestage_no = $stage_no;

    $sql_query = Set_status_details($con, $history_table_fk_id, $approve_culumn, $main_table, $history_table, $tport_status, $updatestage_no, $sessionid, $msg, $remarks, $type, $ip_address);
    if ($sql_query == 1) {

        $last_hist_id = mysqli_insert_id($con);
        if ($last_hist_id > 0) {
            mysqli_query($con, "UPDATE `$history_table` SET `group_id` = '$group_id' WHERE `id` = '$last_hist_id'");
        }

        $empid          = $_SESSION['ERP_SESS_ID'];
        $menuid         = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT tport_status, created_by, stage_no FROM `$main_table` WHERE `id` = '$history_table_fk_id'");
        $requestrecord  = $requestdetails ? mysqli_fetch_object($requestdetails) : null;
        $created_by     = $requestrecord ? $requestrecord->created_by : $creator;
        $empdetails     = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = " . intval($sessionid));
        $egqcr          = $empdetails ? mysqli_fetch_object($empdetails) : null;
        $creatornm      = $egqcr ? $egqcr->fullname : '';
        $req_no         = '';
        $request_amount = '';
        if (isset($_REQUEST['request_amount'])) {
            $request_amount = mysqli_real_escape_string($con, trim($_REQUEST['request_amount']));
        }
        $approval_date   = date("Y-m-d H:i:s");
        $notificationmsg = "Transport is Rejected by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $history_table_fk_id, "Transport", $req_no, $url, $request_amount, $notificationmsg, $created_by, $empid, $approval_date);

        // All Activity Details
        $sts_dtls    = "Rejected";
        $module_dtls = "master/creditor/view_crdtr_transport.php?id=" . $history_table_fk_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        echo 1;
    } else {
        echo "Failed to reject transport.";
    }
    //  end sailesh 23-12-26
}

//for hold
if ($action == 'hold') {
    // start sailesh
    $msg = '';
    if (isset($_REQUEST['hold_msg'])) {
        $msg = mysqli_real_escape_string($con, trim($_REQUEST['hold_msg']));
    }
    $hold_days = 0;
    if (isset($_REQUEST['hold_days'])) {
        $hold_days = intval($_REQUEST['hold_days']);
    }
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    $history_table_fk_id = 0;
    if (isset($_REQUEST['prj_transport_id'])) {
        $history_table_fk_id = intval($_REQUEST['prj_transport_id']);
    }
    if (!empty($_REQUEST['menu_id'])) {
        $menuid = intval($_REQUEST['menu_id']);
    } else {
        $menuid = getMenuById($con, $url);
    }
    $tport_dtls = mysqli_query($con, "SELECT `id`, `tport_status`, `stage_no`, `created_by` FROM `$main_table` WHERE `id` = '$history_table_fk_id' LIMIT 1");
    $tport_rec  = $tport_dtls ? mysqli_fetch_object($tport_dtls) : null;
    if (!$tport_rec) {
        echo "Transport record not found.";
        exit;
    }
    $creator = $tport_rec->created_by;
    if (isset($_REQUEST['stage_no']) && $_REQUEST['stage_no'] !== '') {
        $stage_no = mysqli_real_escape_string($con, trim($_REQUEST['stage_no']));
    } else {
        $stage_no = $tport_rec->stage_no;
    }
    $group_id = 1;
    $where = "$refidcol = '$history_table_fk_id' ORDER BY `id` DESC LIMIT 1";
    $db_group_id = getDbResult($con, $group_id_nm, $history_table, $where);
    if (!empty($db_group_id)) {
        $group_id = intval($db_group_id);
    } else if (!empty($_REQUEST['group_id'])) {
        $group_id = intval($_REQUEST['group_id']);
    }

    $sessionid      = $_SESSION['ERP_SESS_ID'];
    $remarks        = 'hold';
    $tport_status   = 4;
    $updatestage_no = $stage_no;

    $sql_query = Set_status_hold_details($con, $history_table_fk_id, $approve_culumn, $main_table, $history_table, $tport_status, $updatestage_no, $sessionid, $hold_days, $hold_end_date, $msg, $remarks, $type, $ip_address);
    if ($sql_query == 1) {
        $last_hist_id = mysqli_insert_id($con);
        if ($last_hist_id > 0) {
            mysqli_query($con, "UPDATE `$history_table` SET `group_id` = '$group_id' WHERE `id` = '$last_hist_id'");
        }

        $empid          = $_SESSION['ERP_SESS_ID'];
        $menuid         = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT tport_status, created_by, stage_no FROM `$main_table` WHERE `id` = '$history_table_fk_id'");
        $requestrecord  = $requestdetails ? mysqli_fetch_object($requestdetails) : null;
        $created_by     = $requestrecord ? $requestrecord->created_by : $creator;
        $empdetails     = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = " . intval($sessionid));
        $egqcr          = $empdetails ? mysqli_fetch_object($empdetails) : null;
        $creatornm      = $egqcr ? $egqcr->fullname : '';
        $req_no         = '';
        $request_amount = '';
        if (isset($_REQUEST['request_amount'])) {
            $request_amount = mysqli_real_escape_string($con, trim($_REQUEST['request_amount']));
        }
        $approval_date   = date("Y-m-d H:i:s");
        $notificationmsg = "Transport is Holded by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $history_table_fk_id, "Transport", $req_no, $url, $request_amount, $notificationmsg, $created_by, $empid, $approval_date);

        // All Activity Details
        $sts_dtls    = "Hold";
        $module_dtls = "master/creditor/view_crdtr_transport.php?id=" . $history_table_fk_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        echo 1;
    } else {
        echo "Failed to hold transport.";
    }
    //  end sailesh 23-12-26
}

//for release
if ($action == 'release') {
    // start sailesh
    $msg = '';
    if (isset($_REQUEST['release_msg'])) {
        $msg = mysqli_real_escape_string($con, trim($_REQUEST['release_msg']));
    }
    $history_table_fk_id = 0;
    if (isset($_REQUEST['prj_transport_id'])) {
        $history_table_fk_id = intval($_REQUEST['prj_transport_id']);
    }
    if (!empty($_REQUEST['menu_id'])) {
        $menuid = intval($_REQUEST['menu_id']);
    } else {
        $menuid = getMenuById($con, $url);
    }
    $project_id = '';
    if (isset($_REQUEST['project_id'])) {
        $project_id = mysqli_real_escape_string($con, trim($_REQUEST['project_id']));
    }
    $subproj_id = '';
    if (isset($_REQUEST['subproj_id'])) {
        $subproj_id = mysqli_real_escape_string($con, trim($_REQUEST['subproj_id']));
    }
    $orgn_id = '';
    if (isset($_REQUEST['orgn_id'])) {
        $orgn_id = mysqli_real_escape_string($con, trim($_REQUEST['orgn_id']));
    }
    $request_amount = '';
    if (isset($_REQUEST['request_amount'])) {
        $request_amount = mysqli_real_escape_string($con, trim($_REQUEST['request_amount']));
    }
    $tport_dtls = mysqli_query($con, "SELECT `id`, `tport_status`, `stage_no`, `created_by` FROM `$main_table` WHERE `id` = '$history_table_fk_id' LIMIT 1");
    $tport_rec  = $tport_dtls ? mysqli_fetch_object($tport_dtls) : null;
    if (!$tport_rec) {
        echo "Transport record not found.";
        exit;
    }
    $creator = $tport_rec->created_by;
    if (isset($_REQUEST['stage_no']) && $_REQUEST['stage_no'] !== '') {
        $stage_no = mysqli_real_escape_string($con, trim($_REQUEST['stage_no']));
    } else {
        $stage_no = $tport_rec->stage_no;
    }
    $group_id = 1;
    $where = "$refidcol = '$history_table_fk_id' ORDER BY `id` DESC LIMIT 1";
    $db_group_id = getDbResult($con, $group_id_nm, $history_table, $where);
    if (!empty($db_group_id)) {
        $group_id = intval($db_group_id);
    } else if (!empty($_REQUEST['group_id'])) {
        $group_id = intval($_REQUEST['group_id']);
    }

    $sessionid      = $_SESSION['ERP_SESS_ID'];
    $remarks        = 'release';
    $tport_status   = 95;
    $updatestage_no = $stage_no;

    $sql_query = Set_status_release_details($con, $history_table_fk_id, $approve_culumn, $main_table, $history_table, $tport_status, $updatestage_no, $sessionid, $msg, $remarks, $type, $ip_address);
    if ($sql_query == 1) {
        $last_rel_q = mysqli_query($con, "SELECT `id` FROM `$history_table` WHERE `parent_id` = '$history_table_fk_id' AND `act_status` = '95' ORDER BY `id` DESC LIMIT 1");
        if ($last_rel_q && mysqli_num_rows($last_rel_q) > 0) {
            $last_rel_row = mysqli_fetch_object($last_rel_q);
            mysqli_query($con, "UPDATE `$history_table` SET `group_id` = '$group_id' WHERE `id` = '" . $last_rel_row->id . "'");
        }

        $empid          = $_SESSION['ERP_SESS_ID'];
        $menuid         = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT tport_status, created_by, stage_no FROM `$main_table` WHERE `id` = '$history_table_fk_id'");
        $requestrecord  = $requestdetails ? mysqli_fetch_object($requestdetails) : null;
        if ($requestrecord) {
            $rel_status   = $requestrecord->tport_status;
            $created_by   = $requestrecord->created_by;
            $upd_stage_no = $requestrecord->stage_no;
        } else {
            if ($stage_no == 0) {
                $rel_status = 0;
            } else {
                $rel_status = 2;
            }
            $created_by   = $creator;
            $upd_stage_no = $stage_no;
        }
        $deptid        = getdeptid($con, $created_by);
        $empdetails    = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = " . intval($sessionid));
        $egqcr         = $empdetails ? mysqli_fetch_object($empdetails) : null;
        $creatornm     = $egqcr ? $egqcr->fullname : '';
        $req_no        = '';
        $approval_date = date("Y-m-d H:i:s");
        $reciever      = getapprover(
            $con,
            $menuid,
            $upd_stage_no,
            $rel_status,
            $project_id,
            $subproj_id,
            $deptid,
            $request_amount,
            $created_by,
            $history_table,
            $refidcol,
            $history_table_fk_id,
            $statuscol,
            $stage_no_name,
            $approvercol,
            $orgn_id,
            $group_id_nm,
            $group_id
        );
        $notify_emp = !empty($reciever) ? $reciever : $created_by;
        $notificationmsg = "Transport is Released by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $history_table_fk_id, "Transport", $req_no, $url, $request_amount, $notificationmsg, $notify_emp, $empid, $approval_date);

        // All Activity Details
        $sts_dtls    = "Released";
        $module_dtls = "master/creditor/view_crdtr_transport.php?id=" . $history_table_fk_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        echo 1;
    } else {
        echo "Failed to release transport.";
    }
    //  end sailesh 23-12-26
}

//for recheck
if ($action == 'recheck') {
    // start sailesh
    $msg = '';
    if (isset($_REQUEST['rechk_msg'])) {
        $msg = mysqli_real_escape_string($con, trim($_REQUEST['rechk_msg']));
    }
    $history_table_fk_id = 0;
    if (isset($_REQUEST['prj_transport_id'])) {
        $history_table_fk_id = intval($_REQUEST['prj_transport_id']);
    }
    if (!empty($_REQUEST['menu_id'])) {
        $menuid = intval($_REQUEST['menu_id']);
    } else {
        $menuid = getMenuById($con, $url);
    }
    $tport_dtls = mysqli_query($con, "SELECT `id`, `tport_status`, `stage_no`, `created_by` FROM `$main_table` WHERE `id` = '$history_table_fk_id' LIMIT 1");
    $tport_rec  = $tport_dtls ? mysqli_fetch_object($tport_dtls) : null;
    if (!$tport_rec) {
        echo "Transport record not found.";
        exit;
    }
    $creator = $tport_rec->created_by;
    $group_id = 1;
    $where = "$refidcol = '$history_table_fk_id' ORDER BY `id` DESC LIMIT 1";
    $db_group_id = getDbResult($con, $group_id_nm, $history_table, $where);
    if (!empty($db_group_id)) {
        $group_id = intval($db_group_id);
    } else if (!empty($_REQUEST['group_id'])) {
        $group_id = intval($_REQUEST['group_id']);
    }

    $sessionid      = $_SESSION['ERP_SESS_ID'];
    $remarks        = 'recheck';
    $tport_status   = 3;
    $updatestage_no = 0;

    $sql_query = Set_status_recheck_details($con, $history_table_fk_id, $approve_culumn, $main_table, $history_table, $tport_status, $updatestage_no, $sessionid, $msg, $remarks, $type, $ip_address);
    if ($sql_query == 1) {
        $last_hist_id = mysqli_insert_id($con);
        if ($last_hist_id > 0) {
            mysqli_query($con, "UPDATE `$history_table` SET `group_id` = '$group_id' WHERE `id` = '$last_hist_id'");
        }

        $empid          = $_SESSION['ERP_SESS_ID'];
        $menuid         = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT tport_status, created_by, stage_no FROM `$main_table` WHERE `id` = '$history_table_fk_id'");
        $requestrecord  = $requestdetails ? mysqli_fetch_object($requestdetails) : null;
        $created_by     = $requestrecord ? $requestrecord->created_by : $creator;
        $empdetails     = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = " . intval($sessionid));
        $egqcr          = $empdetails ? mysqli_fetch_object($empdetails) : null;
        $creatornm      = $egqcr ? $egqcr->fullname : '';
        $req_no         = '';
        $request_amount = '';
        if (isset($_REQUEST['request_amount'])) {
            $request_amount = mysqli_real_escape_string($con, trim($_REQUEST['request_amount']));
        }
        $approval_date   = date("Y-m-d H:i:s");
        $notificationmsg = "Transport is Rechecked by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $history_table_fk_id, "Transport", $req_no, $url, $request_amount, $notificationmsg, $created_by, $empid, $approval_date);

        // All Activity Details
        $sts_dtls    = "Rechecked";
        $module_dtls = "master/creditor/view_crdtr_transport.php?id=" . $history_table_fk_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        echo 1;
    } else {
        echo "Failed to recheck transport.";
    }
    //  end sailesh 23-12-26
}
?>