<?php require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";
?>
<?php
// used for all activity report Santosh
$module = "Finance";
$sub_module = "Bill Discounting";
$sub_sub_module = "Financer";
// End
if (isset($_POST['orgname'])) {
    $org_id = (int) $_POST['orgname']; // Sanitize input
    $today = date('Y-m-d');
    $financer_list = mysqli_query($con, "SELECT x.bank_id, x.id, y.bankname, y.id as bnk_id FROM fin_rxil_bnk_limit x INNER JOIN fin_bankname y ON x.bank_id = y.id WHERE x.status=1 AND x.valid_dt <= '$today' AND x.valid_upto >= '$today' AND x.orgnz_id = $org_id GROUP BY x.bank_id");
    $financers = [];
    while ($row = mysqli_fetch_assoc($financer_list)) {
        $financers[] = [
            'id' => $row['bnk_id'],
            'name' => $row['bankname']
        ];
    }

    echo json_encode($financers);
    exit;
}
if (isset($_POST['orgn'], $_POST['financer'])) {
    $orgn_id = (int) $_POST['orgn'];
    $financer_id = (int) $_POST['financer'];
    $today = date('Y-m-d');
    $bank_ids = [];
    $bankqry = mysqli_query($con, "
        SELECT f.bank_id 
        FROM fin_rxil_financer_dtls f 
        WHERE f.financer_id = $financer_id
    ");

    while ($row = mysqli_fetch_assoc($bankqry)) {
        $bank_ids[] = (int) $row['bank_id'];
    }

    $not_in_clause = '';
    if (!empty($bank_ids)) {
        $bank_ids_list = implode(',', $bank_ids);
        $not_in_clause = "AND x.bank_id NOT IN ($bank_ids_list)";
    }

    $query = "
        SELECT DISTINCT x.bank_id, y.bankname 
        FROM fin_rxil_bnk_limit x 
        INNER JOIN fin_bankname y ON x.bank_id = y.id 
        WHERE x.status = 1
        AND x.valid_dt <= '$today' AND x.valid_upto >= '$today' 
        AND x.orgnz_id = $orgn_id 
        $not_in_clause";

    $result = mysqli_query($con, $query);

    $banks = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $banks[] = [
            'id' => (int) $row['bank_id'],
            'name' => $row['bankname']
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($banks);
    exit;
}

// Fetch limit for a selected bank
// if (isset($_POST['bank_nm'])) {
//     $org_id = (int) $_POST['organisation'];
//     $bank_id = (int) $_POST['bank_nm'];

//     $limit_val = 0;
//     $sql_limit = "SELECT limit_val 
//               FROM fin_rxil_bnk_limit 
//               WHERE bank_id = $bank_id 
//                 AND orgnz_id = $org_id AND status=1 
//               ORDER BY id DESC 
//               LIMIT 1";

//     $res_limit = mysqli_query($con, $sql_limit);
//     if ($res_limit && $row_limit = mysqli_fetch_object($res_limit)) {
//         $limit_val = $row_limit->limit_val;
//     }
//     echo json_encode([
//         'limit_val' => number_format($limit_val, 2),
//     ]);
// }
if (isset($_POST['bank_nm'])) {
    $organ_id = (int) $_POST['organisation'];
    $bank_id = (int) $_POST['bank_nm'];

    $limit_val = 0;
    $valid_fm = '0000-00-00';
    $valid_to = '0000-00-00';

    $today = date('Y-m-d');

    $sql_limit = "SELECT limit_val, valid_dt, valid_upto 
                  FROM fin_rxil_bnk_limit 
                  WHERE bank_id = $bank_id 
                    AND orgnz_id = $organ_id 
                    AND status = 1
                    AND valid_dt <= '$today'
                    AND valid_upto >= '$today'
                  ORDER BY id DESC 
                  LIMIT 1";

    $res_limit = mysqli_query($con, $sql_limit);
    if ($res_limit && $row_limit = mysqli_fetch_object($res_limit)) {
        $limit_val = $row_limit->limit_val;
        $valid_fm = $row_limit->valid_dt;
        $valid_to = $row_limit->valid_upto;
    }

    echo json_encode([
        'limit_val' => number_format($limit_val, 2),
        'valid_fm' => $valid_fm,
        'valid_to' => $valid_to,
    ]);
}

function formatDate($date, $format)
{
    return date($format, strtotime($date));
}
//for submit 
if (isset($_POST['itemsbmt'])) {
    //echo "<pre>";print_r($_POST);exit;
    try {
        $financer = $_POST['financer'];
        $organisation = $_POST['orgnz_id'];

        // Check if the financer and organisation combination already exists
        $check_query = mysqli_query($con, "SELECT * FROM fin_rxil_financer WHERE financer_id = '$financer' AND orgnz_id = '$organisation' AND status !=6");
        if (mysqli_num_rows($check_query) > 0) {
            echo "<script>alert('This financer is already associated with the selected organization choose other organisation for this financer.'); window.history.back();</script>";
            exit; // Exit after the alert and redirect
        }

        $from_date = isset($_POST['from_date']) ? formatDate($_POST['from_date'], 'Y-m-d') : null;
        $to_date = isset($_POST['to_date']) ? formatDate($_POST['to_date'], 'Y-m-d') : null;
        $text4 = str_replace(['₹', ',', ' '], '', $_POST['totalAmount']);
        $total_amount = (float)$text4;
        $message         = mysqli_escape_string($con, $_POST['description']);
        $created_by      = $_SESSION['ERP_SESS_ID'];
        $created_on      = date('Y-m-d H:i:s');
        $status          = 0;
        $stage           = 0;
        $ip_addrs        = $_SERVER['REMOTE_ADDR'];

        $insert_query = mysqli_query($con, "INSERT INTO `fin_rxil_financer`(`financer_id`, `orgnz_id`, `valid_dt`, `valid_upto`,`total_amount`, `created_dt`, `created_by`, `status`, `stage_no`) VALUES('$financer','$organisation','$from_date','$to_date','$total_amount','$created_on','$created_by','$status','$stage')");

        if (!$insert_query) {
            throw new Exception("Error inserting into fin_rxil_financer: " . mysqli_error($con));
        }

        $last_id = mysqli_insert_id($con);

        $histry_qry = mysqli_query($con, "INSERT INTO `fin_rxil_financer_histry`(`financer_id`, `approved_by`, `status`, `app_status`, `stage_no`,`message`,`stage_remark`, `created_on`, `ip_addrs`) VALUES ('$last_id','$created_by','0','0','0','$message','Raised','$created_on','$ip_addrs')");
        if (!$histry_qry) {
            throw new Exception("Error inserting into fin_rxil_financer_histry: " . mysqli_error($con));
        }

        $bank_id = count($_POST['bank_id']);
        $details_query = false;

        for ($i = 0; $i < $bank_id; $i++) {
            $current_bank_id = $_POST['bank_id'][$i];
            $text3 = str_replace(['₹', ',', ' '], '', $_POST['limit_val'][$i]);
            $limit_val = (float)$text3;


            if (!empty($current_bank_id) && is_numeric($limit_val) && is_numeric($total_amount)) {
                $details_query = mysqli_query($con, "INSERT INTO `fin_rxil_financer_dtls`(`financer_id`, `bank_id`, `limit_val`) VALUES ('$last_id', '$current_bank_id', '$limit_val')");
                if (!$details_query) {
                    throw new Exception("Error inserting into fin_rxil_financer_dtls: " . mysqli_error($con));
                }
            }
        }

        $menuurl = "finance/RXIL/financer/mng_financer.php";
        $menuid = getMenuById($con, $menuurl);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $sessionid);
        $stage_no = '0';
        $status = '0';
        $reqamount = $_POST['totalAmount'];
        $table = 'fin_rxil_financer_histry';
        $fieldname = 'financer_id';
        $refid = $last_id;
        $refcolmn = 'app_status';
        $stage_nm = 'stage_no';
        $prj_id = '';
        $subprj_id = '';
        $employeeid = getapprover($con, $menuid, $stage_no, $status, $prj_id, $subprj_id, $deptid, $reqamount, $sessionid, $table, $fieldname, $refid, $refcolmn, $stage_nm);

        $status_type = "Added";
        $notmsg = "Financer Req No " . $last_id . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval In First Stage";
        saveNotice($con, $last_id, "Financer Request", '0', "finance/RXIL/financer/financer_view.php?id=" . $last_id, $reqamount, $notmsg, $employeeid, $_SESSION['ERP_SESS_ID'], $created_on);

        // All Activity Details Santosh
        $sts_dtls = "Raised"; // put action status details
        $sub_sub_module2 = "Add Financer";
        $module_dtls = "finance/RXIL/financer/financer_view.php?id=" . $last_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $created_by, $sub_sub_module, $sub_sub_module2);
        // End

        echo "<script>alert('Financer Request " . $last_id . " created successfully.');window.location.replace('mng_financer.php');</script>";
    } catch (Exception $e) {
        echo "<script>alert('An error occurred: " . addslashes($e->getMessage()) . "');</script>";
    }
}

//For approve action
if (isset($_POST['action'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/financer/mng_financer.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $parent_id = $_POST['financer_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $main_table = "fin_rxil_financer";
    $details_table = "fin_rxil_financer_histry";
    $approve = "app_status";
    $refidcol = "financer_id";
    $approvercol = "approved_by";

    $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $rate, $parent_id, $apval_status, $details_table, $refidcol, $approvercol, $approve);

    $nstatus = $resultdatas[0]; // Status for main table 
    $custage = $resultdatas[1]; // Stage no for main table 
    $apstatus = $resultdatas[2]; // Status for history table
    $remark = $resultdatas[3]; // Remark for history table
    $apprvstageno = $resultdatas[4]; // Stage no for history table

    // All Activity Details Santosh
    if ($nstatus == 1) {
        $sts_dtls = "Final Approval"; // put action status details
        $sub_sub_module2 = "Financer View";
        $module_dtls = "finance/RXIL/financer/financer_view.php?id=" . $parent_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    } else {
        $sts_dtls = "Approved"; // put action status details
        $sub_sub_module2 = "Financer View";
        $module_dtls = "finance/RXIL/financer/financer_view.php?id=" . $parent_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    }
    // End
    // Update Main Table
    if ($main_table != "" && $approve != "") {
        $update_query = "UPDATE `$main_table` SET `status`='$nstatus', `stage_no`='$custage', `total_amount`='$rate' WHERE id = $parent_id";

        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $insert_query = "INSERT INTO `$details_table` (`financer_id`, `approved_by`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '$apstatus', '$apprvstageno', '$msg', '$remark', '$created_at', '$ip_address')";
            $sql_query = mysqli_query($con, $insert_query);

            if ($sql_query) {
                $url = 'finance/RXIL/financer/mng_financer.php';
                $menuid = getMenuById($con, $url);
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage_no`,`total_amount`,`orgnz_id` FROM `$main_table` WHERE `id` = '$parent_id'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);
                $orgn_id = $rqt_red->orgnz_id;
                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->total_amount;
                $stage_num = $rqt_red->stage_no;
                $project_id = '';
                $subproj_id = '';
                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $emp_id_dtls = getapprover($con, $menuid, $stage_num, $status, $project_id, $subproj_id, $deptid, $amount, $created_by, $orgn_id);
                $notificationmsg = "Financer Req No " . $parent_id . " Approved By: $created_nm. Now Pending For Approval On Your Side. Kindly Check it.";

                saveNotice($con, $parent_id, "Financer Request ", '', "finance/RXIL/financer/financer_view.php?id=$parent_id", $amount, $notificationmsg, $emp_id_dtls, $sessionid, $approval_date);

                echo 1;
            } else {
                echo 2;
            }
        } else {
            echo 2;
        }
    }
}

//For recheck action
if (isset($_POST['actionrecheck'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/financer/mng_financer.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $parent_id = $_POST['financer_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_financer";
    $details_table = "fin_rxil_financer_histry";
    $approve = "app_status";
    $refidcol = "financer_id";
    $approvercol = "approved_by";

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        $update_query = "UPDATE `$main_table` SET `status`='3',`stage_no`='$stage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $insert_query = "INSERT INTO `$details_table` (`financer_id`, `approved_by`, `app_status`, `stage_no`, `message`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '3', '$stage_no', '$msg','Recheck Request', '$created_at', '$ip_address')";


            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Rechecked"; // put action status details
        $sub_sub_module2 = "Financer View";
            $module_dtls = "finance/RXIL/financer/financer_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            if ($sql_query) {
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage_no`,`total_amount` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='3'");

                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->total_amount;
                $stage_num = $rqt_red->stage_no;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_financer` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Financer Req No. " . $parent_id . " Rechecked By: $created_nm";

                saveNotice($con, $parent_id, "Financer Request ", '', "finance/RXIL/financer/mng_financer.php?financer_type=recheck", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
                echo 1;
            } else {
                echo 2;
            }
        } else {
            echo 2;
        }
    }
}

//For reject action
if (isset($_POST['actioncancel'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/financer/mng_financer.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $parent_id = $_POST['financer_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_financer";
    $details_table = "fin_rxil_financer_histry";
    $approve = "app_status";
    $refidcol = "financer_id";
    $approvercol = "approved_by";

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        $update_query = "UPDATE `$main_table` SET `status`='6',`stage_no`='$stage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $insert_query = "INSERT INTO `$details_table` (`financer_id`, `approved_by`, `app_status`, `stage_no`, `message`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '6', '$stage_no', '$msg','Reject', '$created_at', '$ip_address')";

            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Rejected"; // put action status details
        $sub_sub_module2 = "Financer View";
            $module_dtls = "finance/RXIL/financer/financer_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            if ($sql_query) {
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage_no`,`total_amount` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='6'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->total_amount;
                $stage_num = $rqt_red->stage_no;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_financer` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Financer Req No " . $parent_id . " Cancelled By: $created_nm";

                saveNotice($con, $parent_id, "Financer Request", '', "finance/RXIL/financer/pending_financer.php", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
                echo 1;
            } else {
                echo 2;
            }
        } else {
            echo 2;
        }
    }
}

//For Hold action
if (isset($_POST['actionhold'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/financer/mng_financer.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $hold_days = $_POST['holdDays'];
    $parent_id = $_POST['financer_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_financer";
    $details_table = "fin_rxil_financer_histry";
    $approve = "app_status";
    $refidcol = "financer_id";
    $approvercol = "approved_by";

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        $update_query = "UPDATE `$main_table` SET `status`='4',`stage_no`='$stage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
            $insert_query = "INSERT INTO `$details_table` (`financer_id`, `approved_by`, `app_status`, `stage_no`, `message`,`stage_remark`,`hold_days`,`hold_end_date`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '4', '$stage_no', '$msg','Hold','$hold_days','$hold_end_date', '$created_at', '$ip_address')";

            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Hold"; // put action status details
        $sub_sub_module2 = "Financer View";
            $module_dtls = "finance/RXIL/financer/financer_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            if ($sql_query) {
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage_no`,`total_amount` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='4'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->total_amount;
                $stage_num = $rqt_red->stage_no;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_financer` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Financer Req No. " . $parent_id . " Hold By: $created_nm";

                saveNotice($con, $parent_id, "Financer Request", '', "finance/RXIL/financer/financer_view.php?id=" . $parent_id . " ", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
                echo 1;
            } else {
                echo 2;
            }
        } else {
            echo 2;
        }
    }
}

//for release action
if (isset($_POST['actionrelease'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/financer/mng_financer.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $hold_days = $_POST['holdDays'];
    $parent_id = $_POST['financer_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_financer";
    $details_table = "fin_rxil_financer_histry";
    $approve = "app_status";
    $refidcol = "financer_id";
    $approvercol = "approved_by";

    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $approveparent_id = $getrecid->id;

    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $approveparent_id = $getrecid->id;

    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $stage_name = $getstage_details->stage;
    } else {
        $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE '$rate' BETWEEN min_amt AND max_amt AND parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $stage_name = $getstage_details->stage;
    }

    $parallel_dtls = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
    $get_parallel_details = mysqli_fetch_object($parallel_dtls);
    $is_parallel = $get_parallel_details->is_parallel;

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        if ($stage_no == 0) {
            $update_query = "UPDATE `$main_table` SET `status`='0',`stage_no`='$stage_no' WHERE id = " . $parent_id . "";
        } else {
            $update_query = "UPDATE `$main_table` SET `status`='2' WHERE id = " . $parent_id . "";
        }
        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            if ($stage_no == 0) {
                if ($is_parallel == '1') {
                    $insert_query = "INSERT INTO `$details_table` (`financer_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                } else {
                    $insert_query = "INSERT INTO `$details_table` (`financer_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                }
            } else {
                if ($is_parallel == '1') {
                    $insert_query = "INSERT INTO `$details_table` (`financer_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                } else {
                    $insert_query = "INSERT INTO `$details_table` (`financer_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                }
            }

            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Released"; // put action status details
        $sub_sub_module2 = "Financer View";
            $module_dtls = "finance/RXIL/financer/financer_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            if ($sql_query) {
                $expnmsg_sql =  "UPDATE $details_table SET app_status ='96'  WHERE financer_id = '" . $parent_id . "' AND app_status= 4";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);

                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage_no`,`total_amount` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='4'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->total_amount;
                $stage_num = $rqt_red->stage_no;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_financer` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Financer Req No. " . $parent_id . " Released By: $created_nm";

                saveNotice($con, $parent_id, "Financer Request", '', "finance/RXIL/financer/financer_view.php?id=" . $parent_id . " ", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
                echo 1;
            } else {
                echo 2;
            }
        } else {
            echo 2;
        }
    }
}
?>