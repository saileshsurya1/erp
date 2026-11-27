<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../finance/pfr/dbFuncation.php');
$db = new dbFuncation($con);
$sessionid = $_SESSION['ERP_SESS_ID'];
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

$previous = $_POST['previous'];

if (isset($_POST['approve_submit'])) {

    $msg = $_POST['appr_msg'];
    $menuid = $_POST['menu_id'];
    $status = $_POST['status'];
    $creator = $_POST['creator'];
    $sup_id = $_POST['sup_id'];
    $mrnid = $_POST['mrnid'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_POST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;

    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        if (mysqli_num_rows($approval_sqrydtls) > 0) {
            while ($getstage_details = mysqli_fetch_object($approval_sqrydtls)) {
                $appro_stage_no = $getstage_details->stage_no;
                $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no); // Get Dynamic Remark
            }
        } else {
            $appro_stage_no = 0;
            $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no);
        }
    }
    if ($appro_stage_no == 0) {
        $cust_status = 1;
        $updatestage_no = 11;
    } else {
        $cust_status = 2;
        $updatestage_no = $appro_stage_no;
    }
    $approve_culumn = "apv_status";
    $main_table = "fin_inv_proc_supplier";
    $history_table = "fin_inv_proc_supplier_history";
    $entry_date = date('Y-m-d H:i:s');

    if ($main_table != "" && $approve_culumn != "") {
        if ($cust_status == 1 || $cust_status == 2) {
            $statusvalue = $cust_status;
        } else if ($cust_status == 6) {
            $statusvalue = $cust_status;
        }
        $querydt = mysqli_query($con, "UPDATE `$main_table` SET `$approve_culumn`='$statusvalue',`curent_aprvl_stage`='$appro_stage_no' WHERE id = $sup_id");
    }
    if ($querydt) {
        $query1 = mysqli_query($con, "INSERT INTO `$history_table` (`fin_inv_sup_id`, `mrn_id`, `message`,  `created_at`, `created_by`, `remarks`, `stage_no`, `act_status`)VALUES('$sup_id','$mrnid', '$msg', '" . $entry_date . "',  '$sessionid', '$remarks', '$appro_stage_no','$cust_status')");
    }
    if ($query1) {
        $url = "finance/supplierAll/mngsplrinvproc.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_inv_proc_supplier` WHERE `id` =$sup_id");
        $requestrecord = mysqli_fetch_assoc($requestdetails);
        $cust_status = $requestrecord['apv_status'];
        $created_by = $requestrecord['created_by'];
        $stage_no = $requestrecord['curent_aprvl_stage'];
        $deptid = getdeptid($con, $created_by);
        $creatornm =  $db->getFullName("mstr_emp", "id='$creator'");
        $employeeid = getapprover($con, $menuid, $stage_no, $cust_status, '', '', $deptid, '', $created_by);

        $curent_apprver = $db->getFullName("mstr_emp", "id='$sessionid'");

        $notificationmsg = " Supplier Invoice status Updated  by :  " . $curent_apprver . " and pending for Approval from your side. "; //notification msg to next apprver
        sendWfnotification($con, $notificationmsg, $sup_id, "Supplier Invoice", '', '', $employeeid, "finance/supplierAll/supenvedt_fin.php?id=$sup_id", $sessionid);

        if ($cust_status == 1) {
            $notificationmsg = "Supplier Invoice Approved  by :  " . $curent_apprver . ""; //notification msg to crator 
        } else $notificationmsg = "Supplier Invoice status Updated  by :  " . $curent_apprver . ""; //notification msg to crator 
        sendWfnotification($con, $notificationmsg, '', "Supplier Invoice", '', '', $creator, "finance/vw_supplier.php?id=$sup_id", '');
        echo "<script>alert('Invoice Approved');</script>";
    } ?>
    <script>
        var previousPageURLs = sessionStorage.getItem('previousPageURLsSupinv');
        if (previousPageURLs) {
            window.location.href = previousPageURLs;
        } else {
            <?php
            $redirectUrl = '';
            if ($previous == 'lst1') {
                $redirectUrl = 'supplier_entrylist.php';
            } else if ($previous == 'lst01') {
                $redirectUrl = 'supplierAll/supplier_entrylist.php';
            } else if ($previous == 'lst2') {
                $redirectUrl = 'mngsplrinvproc.php?tab_type=pending';
            } else if ($previous == 'lst02') {
                $redirectUrl = 'supplierAll/mngsplrinvproc.php';
            } else if ($previous == 'lst3') { // not implemented in pending approval
                $redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
            } else {
                $redirectUrl = SITE_URL . "/basic/index.php";
            }
            echo "window.location.href = '" . addslashes($redirectUrl) . "';";
            ?>
        }
    </script>
<?php
} else if (isset($_POST['cancel_submit'])) {
    $msg = $_POST['cancel_rf'];
    $menuid = $_POST['menu_id'];
    $status = $_POST['status'];
    $creator = $_POST['creator'];
    $sup_id = $_POST['sup_id'];
    $mrnid = $_POST['mrnid'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_POST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];;
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;

    $appro_stage_no = $stage_no;
    $remarks = 'Rechecked';
    $cust_status = 3;
    $approve_culumn = "apv_status";
    $main_table = "fin_inv_proc_supplier";
    $history_table = "fin_inv_proc_supplier_history";
    $entry_date = date('Y-m-d H:i:s');

    $querydt = mysqli_query($con, "UPDATE `$main_table` SET `$approve_culumn`='$cust_status',`curent_aprvl_stage`='$appro_stage_no' WHERE id = $sup_id");

    if ($querydt) {

        $query1 = mysqli_query($con, "INSERT INTO `$history_table` (`fin_inv_sup_id`, `mrn_id`, `message`,  `created_at`, `created_by`, `remarks`, `stage_no`, `act_status`)VALUES('$sup_id','$mrnid', '$msg', '" . $entry_date . "',  '$sessionid', '$remarks', '$appro_stage_no','$cust_status')");
    }
    if ($query1) {
        $empnamename = $db->getFullName("mstr_emp", "id='$sessionid'");
        $notificationmsg = "Supplier Invoice  Report Rechecked  by :  " . $empnamename . ""; //notification msg
        sendWfnotification($con, $notificationmsg, '', "Supplier Invoice", '', '', $creator, "finance/supplierAll/supplier_entrylist.php", '');
        echo "<script>alert('Invoice Rejected');</script>";
    } ?>
    <script>
        var previousPageURLs = sessionStorage.getItem('previousPageURLsSupinv');
        if (previousPageURLs) {
            window.location.href = previousPageURLs;
        } else {
            <?php
            $redirectUrl = '';
            if ($previous == 'lst1') {
                $redirectUrl = 'supplier_entrylist.php';
            } else if ($previous == 'lst01') {
                $redirectUrl = 'supplierAll/supplier_entrylist.php';
            } else if ($previous == 'lst2') {
                $redirectUrl = 'mngsplrinvproc.php?tab_type=pending';
            } else if ($previous == 'lst02') {
                $redirectUrl = 'supplierAll/mngsplrinvproc.php';
            } else if ($previous == 'lst3') { // not implemented in pending approval
                $redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
            } else {
                $redirectUrl = SITE_URL . "/basic/index.php";
            }
            echo "window.location.href = '" . addslashes($redirectUrl) . "';";
            ?>
        }
    </script>
<?php
}
?>
<script>
    var previousPageURLs = sessionStorage.getItem('previousPageURLsSupinv');
    if (previousPageURLs) {
        window.location.href = previousPageURLs;
    } else {
        <?php
        $redirectUrl = '';
        if ($previous == 'lst1') {
            $redirectUrl = 'supplier_entrylist.php';
        } else if ($previous == 'lst01') {
            $redirectUrl = 'supplierAll/supplier_entrylist.php';
        } else if ($previous == 'lst2') {
            $redirectUrl = 'mngsplrinvproc.php?tab_type=pending';
        } else if ($previous == 'lst02') {
            $redirectUrl = 'supplierAll/mngsplrinvproc.php';
        } else if ($previous == 'lst3') { // not implemented in pending approval
            $redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
        } else {
            $redirectUrl = SITE_URL . "/basic/index.php";
        }
        echo "window.location.href = '" . addslashes($redirectUrl) . "';";
        ?>
    }
</script>