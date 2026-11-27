<?php
include 'dbFuncation.php';
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
$db = new dbFuncation($con);
//======================================================================================
# Module Name: Finance Module
# Page Name: dbFunctions.php
# About Page: This page is used for DB  Functions.
# Creation By: Sreedhar Panigrahi
# Creation Date: 16-08-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 16-08-2023
# Linked Page(s): pfrrport.php,dbFuncations.php,util1.php
# Database Tables: fin_all_pay_request, fin_payment_request,fin_payment_request_other, etc
//======================================================================================

$sessionid = $_SESSION['ERP_SESS_ID'];
$previous = $_POST['previous'];

$user_ip = $_SERVER['REMOTE_ADDR'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];

if (isset($_POST['approve_submit'])) {
    $msg = $_POST['appr_msg'];
    $menuid = $_POST['menu_id'];
    $status = $_POST['status'];
    $creator = $_POST['creator'];
    $pfr_id = $_POST['pfr_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_POST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $cashstatus = Checkcashstatus($con, $menuid);

    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;

    mysqli_begin_transaction($con);

    try {
        if ($cashstatus == '0') {
            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_sqrydtls);
            $appro_stage_no = $getstage_details->stage_no;
            $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no);
        }

        if ($appro_stage_no == 0) {
            $cust_status = 1;
            $updatestage_no = 11;
        } else {
            $cust_status = 2;
            $updatestage_no = $appro_stage_no;
        }

        $approve_culumn = "apv_status";
        $main_table = "pfr";
        $history_table = "pfr_history";
        $fin_oth_req_id = $db->ShowNamefromid('fin_oth_req_id', 'pfr', "id=$pfr_id");
        $entry_date = date('Y-m-d H:i:s');

        $querydt = mysqli_query($con, "UPDATE `$main_table` SET `$approve_culumn`='$cust_status',`current_aprvl_stage`='$updatestage_no' WHERE id = $pfr_id");

        if (!$querydt) {
            throw new Exception("Unable to approve m.");
        }

        $query1 = mysqli_query($con, "INSERT INTO `$history_table` (`pfr_id`,`fin_oth_req_id`,`message`,`created_at`,`created_by`,`remarks`,`stage_no`,`act_status`,IP_Adds)VALUES('$pfr_id','$fin_oth_req_id', '$msg', '" . $entry_date . "',  '$sessionid', '$remarks', '$updatestage_no','$cust_status','$user_ip')");

        if (!$query1) {
            throw new Exception("Unable to approve h.");
        }

        $url = "finance/pfr/pfrapproval.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `pfr` WHERE `id` = '" . $pfr_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $cust_status = $requestrecord->apv_status;
        $created_by = $requestrecord->res_person;
        $stage_no = $requestrecord->current_aprvl_stage;
        $deptid = getdeptid($con, $created_by);
        $curent_apprver = $db->getFullName("mstr_emp", "id='$sessionid'");

        $notificationmsg = $created_by . "'s PFR Report Updated  by :  " . $curent_apprver . " and pending for Approval from your side.";
        $employeeid = getapprover($con, $menuid, $stage_no, $cust_status, '', '', $deptid, '', $created_by);
        sendWfnotification($con, $notificationmsg, $pfr_id, "PFR", '', '',  $employeeid, "finance/pfr/pfrapproval.php", $sessionid);

        $notificationmsg = "PFR Report Updated  by :  " . $curent_apprver . "";
        sendWfnotification($con, $notificationmsg, '', "PFR", '', '', $creator, "finance/pfr/pfrapproval.php", '');

        mysqli_commit($con);

        echo "<script>
            alert('PFR Report Approved.. !!');
            var previousPageURLs = sessionStorage.getItem('previousPageURLsPFR');
            if (previousPageURLs) {
                window.location.href = previousPageURLs;
            } else {
                var redirectUrl = '';
                if ('$previous' === 'lst1') {
                    redirectUrl = 'pfrreport_ph.php';
                } else if ('$previous' === 'lst2') {
                    redirectUrl = 'mypfrreport.php';
                } else if ('$previous' === 'lst3') {
                    redirectUrl = 'pfrapproval.php';
                } else if ('$previous' === 'lst4') {
                    redirectUrl = '" . SITE_URL . "/basic/approvals/pendingapprovals.php';
                } else {
                    redirectUrl = '" . SITE_URL . "/basic/index.php';
                }
                window.location.href = redirectUrl;
            }
        </script>";
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo "<script>
            alert('Failed: " . addslashes($e->getMessage()) . "');
            history.back(-1);
        </script>";
    }
} else if (isset($_POST['cancel_submit'])) {
    $msg = $_POST['cancel_rf'];
    $menuid = $_POST['menu_id'];
    $status = $_POST['status'];
    $creator = $_POST['creator'];
    $pfr_id = $_POST['pfr_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_POST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);

    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;

    $remarks = 'Reject';
    $cust_status = 6;
    $approve_culumn = "apv_status";
    $main_table = "pfr";
    $history_table = "pfr_history";
    $fin_oth_req_id = $db->ShowNamefromid('fin_oth_req_id', 'pfr', "id=$pfr_id");
    $entry_date = date('Y-m-d H:i:s');

    // Start transaction
    mysqli_begin_transaction($con);

    try {
        // Update the status in the `pfr` table
        $updatePFR = mysqli_query($con, "UPDATE `$main_table` SET `$approve_culumn`='$cust_status' WHERE `id`='$pfr_id'");
        if (!$updatePFR) {
            throw new Exception("Unable to Reject. m.");
        }

        // Insert into the history table
        $insertHistory = mysqli_query($con, "INSERT INTO `$history_table` (`pfr_id`, `fin_oth_req_id`, `message`, `created_at`, `created_by`, `remarks`, `act_status`,IP_Adds) VALUES ('$pfr_id', '$fin_oth_req_id', '$msg', '$entry_date', '$sessionid', '$remarks', '$cust_status','$user_ip')");
        if (!$insertHistory) {
            throw new Exception("Unable to Rject. H.");
        }

        // Notification and other logic
        $url = "finance/pfr/pfrapproval.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `$main_table` WHERE `id` = '$pfr_id'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $cust_status = $requestrecord->apv_status;
        $created_by = $requestrecord->res_person;
        $stage_no = $requestrecord->current_aprvl_stage;
        $deptid = getdeptid($con, $created_by);
        $creatornm = $db->getFullName("mstr_emp", "id='$creator'");
        $empnamename = $db->getFullName("mstr_emp", "id='$sessionid'");

        $notificationmsg = "PFR Report Cancelled by: $empnamename";
        sendWfnotification($con, $notificationmsg, '', "PFR", '', '', $creator, "finance/pfr/pfrapproval.php", '');

        // Commit transaction
        mysqli_commit($con); ?>
        <script>
            alert("PFR Report Rejected.. !!");
            var previousPageURLs = sessionStorage.getItem('previousPageURLsPFR');
            if (previousPageURLs) {
                window.location.href = previousPageURLs;
            } else {
                <?php
                $redirectUrl = '';
                if ($previous == 'lst1') {
                    $redirectUrl = 'pfrreport_ph.php';
                } else if ($previous == 'lst2') {
                    $redirectUrl = 'mypfrreport.php';
                } else if ($previous == 'lst3') {
                    $redirectUrl = 'pfrapproval.php';
                } else if ($previous == 'lst4') {
                    $redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
                } else {
                    $redirectUrl = 'pfrapproval.php';
                }
                echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                ?>
            }
        </script>
    <?php

    } catch (Exception $e) {
        mysqli_rollback($con); ?>
        <script>
            alert("Error: <?= addslashes($e->getMessage()) ?>");
            history.back(-1);
        </script>
    <?php
    }
} else { ?>
    <script>
        const previousPageURLs = sessionStorage.getItem('previousPageURLsPFR');
        if (previousPageURLs) {
            window.location.href = previousPageURLs;
        } else {
            <?php
            $redirectUrl = '';
            if ($previous == 'lst1') {
                $redirectUrl = 'pfrreport_ph.php';
            } else if ($previous == 'lst2') {
                $redirectUrl = 'mypfrreport.php';
            } else if ($previous == 'lst3') {
                $redirectUrl = 'pfrapproval.php';
            } else if ($previous == 'lst4') {
                $redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
            } else {
                $redirectUrl = 'pfrapproval.php';
            }
            echo "window.location.href = '" . addslashes($redirectUrl) . "';";
            ?>
        }
    </script>
<?php
}

