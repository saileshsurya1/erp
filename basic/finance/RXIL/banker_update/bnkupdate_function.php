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
$sub_sub_module = "Banker Update";
// End

if (isset($_POST['fin'])) {
    $id = $_POST['fin'];
    $mode = $_POST['mode'];
    $sql_banks = "
        SELECT d.bank_id, b.bankname
        FROM fin_rxil_financer_dtls d
        JOIN fin_bankname b ON d.bank_id = b.id
        JOIN fin_rxil_financer a ON a.id = d.financer_id
        WHERE a.financer_id = $id AND a.status=1 GROUP BY d.bank_id";

    $res_banks = mysqli_query($con, $sql_banks);

    //$sql_request = "SELECT id, discount_req_no FROM fin_rxil_discounting WHERE finacer_id = $id AND status = 1 AND id NOT IN (SELECT request_no FROM fin_rxil_bankerupdate)";

    if ($_POST['mode'] == 'update') {
        $sql_request = "SELECT id, discount_req_no FROM fin_rxil_discounting WHERE finacer_id = $id AND status = 1 AND id NOT IN (SELECT request_no FROM fin_rxil_bankerupdate WHERE status = 1) ";
    } else {
        $sql_request = "SELECT id, discount_req_no FROM fin_rxil_discounting WHERE finacer_id = $id AND status = 1 AND id NOT IN (SELECT request_no FROM fin_rxil_bankerupdate WHERE status != 6)";
    }

    $res_request = mysqli_query($con, $sql_request);

    $sql_qry = "
        SELECT request_amount, credit_days
        FROM fin_rxil_discounting
        WHERE finacer_id = $id
        LIMIT 1";

    $res_fetch = mysqli_query($con, $sql_qry);
    $data = mysqli_fetch_assoc($res_fetch);

    $response = array();
    $bankNames = array();
    $discReq = array();

    while ($row = mysqli_fetch_assoc($res_banks)) {
        $bankNames[] = array(
            'bank_id' => $row['bank_id'],
            'bankname' => $row['bankname']
        );
    }
    while ($row = mysqli_fetch_assoc($res_request)) {
        $discReq[] = array(
            'req_id' => $row['id'],
            'req_no' => $row['discount_req_no']
        );
    }

    $response['bankNames'] = $bankNames;
    $response['discReq'] = $discReq;
    // $response['creditDays'] = $data['credit_days'];
    // $response['totalAmount'] = '₹' . number_format($data['request_amount'], 2);

    echo json_encode($response);
}

// Fetch limit for a selected bank
if (isset($_POST['bank_id'])) {
    $bank_id = (int) $_POST['bank_id'];
    $financer_id = (int) $_POST['financer_id'];
    $requestno = (int) $_POST['requestno'];
    // Initialize default values
    $limit = 0;
    $limit_used = 0;
    $limit_in_process = 0;
    $limit_available = 0;
    $limitqry = mysqli_query($con, "SELECT organ_id FROM fin_rxil_discounting WHERE id= $requestno");
    $fetchorgn = mysqli_fetch_object($limitqry);
    $today = date('Y-m-d');

    $sql_limit = "SELECT limit_val 
                  FROM fin_rxil_bnk_limit 
                  WHERE bank_id = $bank_id 
                    AND orgnz_id = $fetchorgn->organ_id
                    AND status = 1
                    AND valid_dt <= '$today'
                    AND valid_upto >= '$today'
                  ORDER BY id DESC 
                  LIMIT 1";

    $res_limit = mysqli_query($con, $sql_limit);
    if ($res_limit && $row_limit = mysqli_fetch_object($res_limit)) {
        $limit = $row_limit->limit_val;
    }

    // Query to fetch the limit
    // $sql_limit = "SELECT x.limit_val FROM fin_rxil_financer_dtls x,fin_rxil_financer y WHERE y.financer_id= '$financer_id' AND x.bank_id = $bank_id";
    // //$sql_limit = "SELECT limit_val FROM fin_rxil_bnk_limit WHERE bank_id = $bank_id ORDER BY limit_val DESC LIMIT 1";
    // $res_limit = mysqli_query($con, $sql_limit);
    // if ($res_limit && $row_limit = mysqli_fetch_object($res_limit)) {
    //     $limit = $row_limit->limit_val;
    // }

    // Query to fetch the limit in process (status IN(0,2))
    $sql_limit_in_process = "SELECT value FROM fin_rxil_bankerupdate WHERE bank_id = $bank_id AND status IN (0, 2)";
    $res_limit_in_process = mysqli_query($con, $sql_limit_in_process);
    if ($res_limit_in_process) {
        $limit_in_process = 0;
        while ($row = mysqli_fetch_object($res_limit_in_process)) {
            $limit_in_process += $row->value;
        }
    }

    // Query to fetch the limit used (status = 1)
    $sql_limit_used = "SELECT limit_used FROM fin_rxil_bankerupdate WHERE bank_id = $bank_id AND status = 1";
    $res_limit_used = mysqli_query($con, $sql_limit_used);
    if ($res_limit_used) {
        $limit_used = 0;
        while ($row = mysqli_fetch_object($res_limit_used)) {
            $limit_used += $row->limit_used;
        }
    }

    // Calculate available limit
    $limit_available = $limit - $limit_used - $limit_in_process;

    // Return the values as a JSON response
    echo json_encode([
        'limit' => number_format($limit, 2),
        'limit_used' => number_format($limit_used, 2),
        'limit_in_process' => number_format($limit_in_process, 2),
        'limit_available' => number_format($limit_available, 2)
    ]);
}

// Fetch total amount and credit days for a selected request
if (isset($_POST['discount_req'])) {
    $req_no = (int) $_POST['discount_req'];

    // Securely prepare and execute the query
    $sql = "SELECT credit_days, request_amount FROM fin_rxil_discounting WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $req_no);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $row = $result->fetch_assoc()) {
        $response = [
            'success' => true,
            'total_amount' => '₹' . number_format($row['request_amount'], 2),
            'credit_days' => $row['credit_days']
        ];
    } else {
        $response = [
            'success' => false,
            'message' => 'No data found or query failed.'
        ];
    }

    echo json_encode($response);
    exit;
}

//For date of approve calculation
if (isset($_POST['doa'])) {
    $doa = $_POST['doa'];
    $credit_days = $_POST['credit_days'];
    $due_date = date('Y-m-d', strtotime($doa . " + " . $credit_days . " days"));
    $response = array();
    $response['dueDate'] = date('d-m-Y', strtotime($due_date));

    echo json_encode($response);
}

//For data submission purpose
if (isset($_POST['itemsbmt'])) {
    try {
        $financer        = $_POST['financer'];
        $req_no          = $_POST['discreq'];
        $bank_name       = $_POST['bank_name'];

        $text            = str_replace(['₹', ',', ' '], '', $_POST['limit']);
        $limit           = (float)$text;
        $text1           = str_replace(['₹', ',', ' '], '', $_POST['limit_used']);
        $limit_used      = (float)$text1;
        $text2           = str_replace(['₹', ',', ' '], '', $_POST['limit_process']);
        $limit_process   = (float)$text2;
        $text3           = str_replace(['₹', ',', ' '], '', $_POST['limit_available']);
        $limit_available = (float)$text3;

        $fdate           = $_POST['fdate'];
        $credit_days     = $_POST['credit_days'];
        $duedate         = $_POST['due_date'];
        $duedateParts    = explode(' ', $duedate);
        $dateParts       = preg_split('/[\/\-]/', $duedateParts[0]);
        $dueDate         = array_merge($dateParts);
        $due_date        = $dueDate[2] . '-' . $dueDate[1] . '-' . $dueDate[0];
        $text4           = str_replace(['₹', ',', ' '], '', $_POST['total_amount']);
        $total_amount    = (float)$text4;
        $roi             = $_POST['roi'];
        $interest_amount = $_POST['interest_amount'];
        $description     = mysqli_escape_string($con, $_POST['description']);
        $created_by      = $_SESSION['ERP_SESS_ID'];
        $created_on      = date('Y-m-d H:i:s');
        $status          = 0;
        $stage           = 0;
        $ip_addrs        = $_SERVER['REMOTE_ADDR'];

        // Insert into fin_rxil_bankerupdate table
        $insert_query = mysqli_query($con, "INSERT INTO `fin_rxil_bankerupdate`(`financer_id`,`request_no`, `bank_id`, `limit`, `limit_used`, `limit_process`, `limit_available`, `date_of_aprve`, `credit_days`, `due_date`, `value`, `rate_of_interest`, `interest_amount`, `message`, `created_by`, `created_on`, `status`,`stage`) VALUES('$financer','$req_no','$bank_name','$limit','$limit_used','$limit_process','$limit_available','$fdate','$credit_days','$due_date','$total_amount','$roi','$interest_amount','$description','$created_by','$created_on','$status','$stage')");

        if (!$insert_query) {
            throw new Exception("Error inserting into fin_rxil_bankerupdate: " . mysqli_error($con));
        }

        $last_id = mysqli_insert_id($con);

        // Insert into fin_rxil_bankerupdate_histry table
        $histry_qry = mysqli_query($con, "INSERT INTO `fin_rxil_bankerupdate_histry`(`bankerupdate_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`, `ip_addrs`) VALUES ('$last_id','$created_by','0','0','0','$description','Raised','$created_on','$ip_addrs')");
        if (!$histry_qry) {
            throw new Exception("Error inserting into fin_rxil_bankerupdate_histry: " . mysqli_error($con));
        }

        // Further processing if both queries succeed
        $menuurl = "finance/RXIL/banker_update/pending_bnk_update.php";
        $menuid = getMenuById($con, $menuurl);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $sessionid);
        $stage_no = '0';
        $status = '0';
        $reqamount = $_POST['total_amount'];
        $table = 'fin_rxil_bankerupdate_histry';
        $fieldname = 'bankerupdate_id';
        $refid = $last_id;
        $refcolmn = 'app_status';
        $stage_nm = 'stage_no';
        $getfield_id = 'approved_by';
        $prj_id = '';
        $subprj_id = '';
        $employeeid = getapprover($con, $menuid, $stage_no, $status, $prj_id, $subprj_id, $deptid, $reqamount, $sessionid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id);

        $status_type = "Added";
        $notmsg = "Banker Update Request " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval In First Stage";
        saveNotice($con, $last_id, "Banker Update", '0', "finance/RXIL/banker_update/bankerupdate_view.php?id=" . $last_id, $reqamount, $notmsg, $employeeid, $_SESSION['ERP_SESS_ID'], $created_on);

        // All Activity Details Santosh
        $sts_dtls = "Raised"; // put action status details
        $sub_sub_module2 = "Banker Update Form";
        $module_dtls = "finance/RXIL/banker_update/bankerupdate_view.php?id=" . $last_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $created_by, $sub_sub_module, $sub_sub_module2);
        // End

        echo "<script>alert('Banker Update Request created successfully.');window.location.replace('mng_bnk_update.php');</script>";
    } catch (Exception $e) {
        // Handle exceptions and display error message
        echo "<script>alert('An error occurred: " . addslashes($e->getMessage()) . "');</script>";
    }
}

//For approve action
if (isset($_POST['action'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/banker_update/pending_bnk_update.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $parent_id = $_POST['bankupdate_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $main_table = "fin_rxil_bankerupdate";
    $details_table = "fin_rxil_bankerupdate_histry";
    $approve = "app_status";
    $refidcol = "bankerupdate_id";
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
        $sub_sub_module2 = "Banker Update View";
        $module_dtls = "finance/RXIL/banker_update/bankerupdate_view.php?id=" . $parent_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    } else {
        $sts_dtls = "Approved"; // put action status details
        $sub_sub_module2 = "Banker Update View";
        $module_dtls = "finance/RXIL/banker_update/bankerupdate_view.php?id=" . $parent_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    }
    // End
    // Update Main Table
    if ($main_table != "" && $approve != "") {
        $update_query = "UPDATE `$main_table` SET `status`='$nstatus', `stage`='$custage', `limit_used`='$rate' WHERE id = $parent_id";

        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $insert_query = "INSERT INTO `$details_table` (`bankerupdate_id`, `approved_by`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '$apstatus', '$apprvstageno', '$msg', '$remark', '$created_at', '$ip_address')";
            $sql_query = mysqli_query($con, $insert_query);

            if ($sql_query) {
                $url = 'finance/RXIL/banker_update/pending_bnk_update.php';
                $menuid = getMenuById($con, $url);
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage`,`value` FROM `$main_table` WHERE `id` = '$parent_id'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->value;
                $stage_num = $rqt_red->stage;
                $project_id = '';
                $subproj_id = '';
                $table = 'fin_rxil_bankerupdate_histry';
                $fieldname = 'bankerupdate_id';
                $refid = $parent_id;
                $refcolmn = 'app_status';
                $stage_nm = 'stage_no';
                $getfield_id = 'approved_by';
                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $emp_id_dtls = getapprover($con, $menuid, $stage_num, $status, $project_id, $subproj_id, $deptid, $amount, $created_by, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id);
                $notificationmsg = "Banker Update Approved By: $created_nm. Now Pending For Approval On Your Side. Kindly Check it.";

                $abc = saveNotice($con, $parent_id, "Banker Update", '', "finance/RXIL/banker_update/bankerupdate_view.php?id=$parent_id", $amount, $notificationmsg, $emp_id_dtls, $sessionid, $approval_date);
                echo $abc;
                exit;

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
    $url = 'finance/RXIL/banker_update/pending_bnk_update.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $parent_id = $_POST['bankupdate_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_bankerupdate";
    $details_table = "fin_rxil_bankerupdate_histry";
    $approve = "app_status";
    $refidcol = "bankerupdate_id";
    $approvercol = "approved_by";

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        $update_query = "UPDATE `$main_table` SET `status`='3',`stage`='$stage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $insert_query = "INSERT INTO `$details_table` (`bankerupdate_id`, `approved_by`, `app_status`, `stage_no`, `message`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '3', '$stage_no', '$msg','Recheck', '$created_at', '$ip_address')";


            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Rechecked"; // put action status details
            $sub_sub_module2 = "Banker Update View";
            $module_dtls = "finance/RXIL/banker_update/bankerupdate_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            if ($sql_query) {
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage`,`value` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='3'");

                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->value;
                $stage_num = $rqt_red->stage;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_bankerupdate` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Banker Update Request Rechecked By: $created_nm";

                saveNotice($con, $parent_id, "Banker Update", '', "finance/RXIL/banker_update/mng_bnk_update.php?update_type=recheck", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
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
    $url = 'finance/RXIL/banker_update/pending_bnk_update.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $parent_id = $_POST['bankupdate_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_bankerupdate";
    $details_table = "fin_rxil_bankerupdate_histry";
    $approve = "app_status";
    $refidcol = "bankerupdate_id";
    $approvercol = "approved_by";

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        $update_query = "UPDATE `$main_table` SET `status`='6',`stage`='$stage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $insert_query = "INSERT INTO `$details_table` (`bankerupdate_id`, `approved_by`, `app_status`, `stage_no`, `message`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '6', '$stage_no', '$msg','Reject', '$created_at', '$ip_address')";

            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Rejected"; // put action status details
            $sub_sub_module2 = "Banker Update View";
            $module_dtls = "finance/RXIL/banker_update/bankerupdate_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            if ($sql_query) {
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage`,`value` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='6'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->value;
                $stage_num = $rqt_red->stage;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_bankerupdate` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Banker Update Request Cancelled By: $created_nm";

                saveNotice($con, $parent_id, "Banker Update", '', "finance/RXIL/banker_update/pending_bnk_update.php", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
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
    $url = 'finance/RXIL/banker_update/pending_bnk_update.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $hold_days = $_POST['holdDays'];
    $parent_id = $_POST['bankupdate_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_bankerupdate";
    $details_table = "fin_rxil_bankerupdate_histry";
    $approve = "app_status";
    $refidcol = "bankerupdate_id";
    $approvercol = "approved_by";

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        $update_query = "UPDATE `$main_table` SET `status`='4',`stage`='$stage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
            $insert_query = "INSERT INTO `$details_table` (`bankerupdate_id`, `approved_by`, `app_status`, `stage_no`, `message`,`stage_remark`,`hold_days`,`hold_end_date`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '4', '$stage_no', '$msg','Hold','$hold_days','$hold_end_date', '$created_at', '$ip_address')";

            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Hold"; // put action status details
            $sub_sub_module2 = "Banker Update View";
            $module_dtls = "finance/RXIL/banker_update/bankerupdate_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            if ($sql_query) {
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage`,`value` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='4'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->value;
                $stage_num = $rqt_red->stage;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_bankerupdate` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Banker Update Request Hold By: $created_nm";

                saveNotice($con, $parent_id, "Banker Update", '', "finance/RXIL/banker_update/pending_bnk_update.php?id=" . $parent_id . " ", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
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
    // echo "<pre>";print_r($_POST);exit;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/banker_update/pending_bnk_update.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $hold_days = $_POST['holdDays'];
    $parent_id = $_POST['bankupdate_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_bankerupdate";
    $details_table = "fin_rxil_bankerupdate_histry";
    $approve = "app_status";
    $refidcol = "bankerupdate_id";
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
            $update_query = "UPDATE `$main_table` SET `status`='0',`stage`='$stage_no' WHERE id = " . $parent_id . "";
        } else {
            $update_query = "UPDATE `$main_table` SET `status`='2' WHERE id = " . $parent_id . "";
        }
        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            if ($stage_no == 0) {
                if ($is_parallel == '1') {
                    $insert_query = "INSERT INTO `$details_table` (`bankerupdate_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                                    VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                } else {
                    $insert_query = "INSERT INTO `$details_table` (`bankerupdate_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                                    VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                }
            } else {
                if ($is_parallel == '1') {
                    $insert_query = "INSERT INTO `$details_table` (`bankerupdate_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                                    VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                } else {
                    $insert_query = "INSERT INTO `$details_table` (`bankerupdate_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                                    VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                }
            }
            // All Activity Details Santosh
            $sts_dtls = "Released"; // put action status details
            $sub_sub_module2 = "Banker Update View";
            $module_dtls = "finance/RXIL/banker_update/bankerupdate_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            $sql_query = mysqli_query($con, $insert_query);
            if ($sql_query) {
                $expnmsg_sql =  "UPDATE $details_table SET app_status ='96'  WHERE bankerupdate_id = '" . $parent_id . "' AND app_status= 4";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);

                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage`,`value` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='4'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->value;
                $stage_num = $rqt_red->stage;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_bankerupdate` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Banker Update Request Release By: $created_nm";

                saveNotice($con, $parent_id, "Banker Update", '', "finance/RXIL/banker_update/bankerupdate_view.php?id=" . $parent_id . " ", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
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