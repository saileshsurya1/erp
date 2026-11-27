<?php
require_once('../../auth.php');
require_once('../../config.php');
include "securityfunctions.php";
$db = new securityfunctions($con);
include('../../workflownotif.php');
include('securityvalidation.php');
include_once("../../erp_reports/all_activity/function.php");
// used for all activity report Santosh
$module         = "Finance";
$sub_module     = "All Security Type";
$sub_sub_module = "DD";
$ip_addrs       = getUserIpAddr();
$created_by     = $_SESSION['ERP_SESS_ID'];
// End
?>
<title>ALL DD : Suryam Group</title>

<?php include('../../approvalmatrixfunction.php'); ?>

<?php require_once('../../new_header.php'); // include Header Portion 
?>

<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<!-- 
    ::Page Nomenclature::
    
    # Module Name: Finance Module <Add DD>
    # Page Name: add_dd.php <self page name>
    # About Page: This page For Add DD.
    # Creation By: Reemarani Prusty <who created the page>
    # Creation Date: 2021-11-10 <page creation date>
    
    # Linked Page(s): alldd.php,add_dd.php,fd_bankbdtl.php,fd_bancsdtls.php<pages name that link with this page>
    # Database Tables: fin_fddtls.
    #Link Master tables: fin_bank,mst_emp,prj_organisation.
     <tables name that link with this page>
    -->
<?php
$history = "-1";
?>
<?php
if (isset($_POST['ddsubmit'])) { //add DD Section
    $field['orgns_dd'] = $_POST['orgns_dd']; //organisation name
    $field['dd_pay_request'] = $_POST['dd_pay_request']; //dd pay request
    $field['dd_date'] = $_POST['dd_date']; // based on organisation bank account number
    $field['ddexpr_date'] = $_POST['ddexpr_date']; // based on organisation bank name
    $field['dd_no'] = $_POST['dd_no']; // based on organisation bank ifsc code
    $field['dd_amt'] = $_POST['dd_amt']; // based on organisation bank cif number
    $field['benfry_dd'] = $_POST['benfry_dd']; //DD Number 
    $field['pbranch_dd'] = $_POST['pbranch_dd']; //DD Amount 
    $field['dd_accntno'] = isset($_POST['dd_accntno_hidden']) ? $_POST['dd_accntno_hidden'] : $_POST['dd_accntno']; //DD Start Date                        
    $field['dd_banknm'] = $_POST['dd_banknm']; //DD End Date   
    $field['dd_bnkifsc'] = $_POST['dd_bnkifsc']; //DD Bank Ifsc
    $field['dd_ciforcrno'] = $_POST['dd_ciforcrno']; // interest credit based on duration like monthly etc
    $field['purpose_dd'] = isset($_POST['purpose_dd_hidden']) ? $_POST['purpose_dd_hidden'] : $_POST['purpose_dd']; //Maturity Amount
    $field['stage_no'] = 0;
    $field['status'] = 0;
    if ($_FILES['dd_attch']['name'] != '' && !empty($_FILES['dd_attch']['name'])) {
        $fua = pathinfo($_FILES['dd_attch']['name'], PATHINFO_FILENAME); // Returns Filename without extention
        $uaext = pathinfo($_FILES['dd_attch']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
        $field['dd_attch'] = $fua . '-' . time() . '.' . $uaext;
        $dd_attch = $field['dd_attch'];
        $tempname = $_FILES["dd_attch"]["tmp_name"];
        $folder = "../images/dd_attchm/" . $dd_attch;
        move_uploaded_file($tempname, $folder);
    } else {
        $field['dd_attch'] = "";
    }
    $field['created_by'] = $_SESSION['ERP_SESS_ID']; // Created by
    $field['created_on'] = date('Y-m-d H:i:s'); // Created On
    $field['ip_address'] = getUserIpAddr();
    $results = mysqli_query($con, "SELECT * FROM `fin_ddtls`  WHERE dd_no LIKE '" . $_POST['dd_no'] . "'");
    if ((mysqli_num_rows($results)) > 0) {
        $existmsg = "DD Number Already Exits.";
        $_SESSION['existmsg'] = $existmsg;
        echo "<script>";
        echo "document.location='alldd.php'";
        echo "</script>";
    } else {
        error_log("Field array before insert: " . print_r($field, true));
        error_log("POST data: " . print_r($_POST, true));
        $dd_insert_id = $db->addRecordtoDatabase($field, "fin_ddtls");
        error_log("Insert result: " . $dd_insert_id);
        error_log("Database error: " . mysqli_error($con));
        $ddno = $_POST['dd_no'];
        if ($dd_insert_id > 0) {

            $field_1['dd_id'] = $dd_insert_id;
            $field_1['message'] = "DD NO: $ddno Has Been Added Successfully";
            $field_1['hold_days'] = 0;
            $field_1['remark'] =  "Request Raised";
            $field_1['stage_no'] = 0;
            $field_1['hold_end_date'] = "0000-00-00";
            $field_1['check_status'] = 0;
            $field_1['status'] = 0;
            $field_1['created_by'] = $_SESSION['ERP_SESS_ID'];
            $field_1['created_on'] = date('Y-m-d H:i:s');
            $field_1['ip_address'] = getUserIpAddr();
            $dd_insert_history_id = $db->addRecordtoDatabase($field_1, "fin_dd_enquiry_msgs");
            if ($dd_insert_history_id) {
                ///*******notification add*********///
                $menuurl = "finance/security/alldd.php";
                $menuid = getMenuById($con, $menuurl);
                $empid = $field_1['created_by'];
                $dept_id = getdeptid($con, $empid);
                $stage_no = '0';
                $status = '0';
                $reqamount = $field['dd_amt'];
                $project_id = '';
                $subproj_id = '';
                $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                $status_type = "Added";
                $last_id = '0';
                $notmsg = "DD NO :" . $ddno . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval";
                sendWfnotification($con, $notmsg, $last_id, "DD", '0', $field['dd_amt'], $employeeid, $menuurl, $empid);
            }
            // All Activity Details Santosh
            $sts_dtls = "Raised"; // put action status details
            $sub_sub_module2 = "ADD DD";
            $module_dtls = "finance/security/viewdd.php?id=" . $dd_insert_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $created_by, $sub_sub_module, $sub_sub_module2);
            // End
            $msg = "DD No: $ddno Has Been Added Successfully";
            $_SESSION['msg'] = $msg;
        } else {
            $existmsg = "DD Data Can't Be Added";
            $_SESSION['existmsg'] = $existmsg;
        }
        // Set $msg in session

        echo "<script>";
        echo "document.location='alldd.php'";
        echo "</script>";
    }
}
/* edit section */
if (isset($_POST['upusrsbmt'])) { // Update
    $dd_id = $_GET['id'];
    $orgns_dd = mysqli_real_escape_string($con, $_POST['orgns_dd']);
    $dd_pay_request = mysqli_real_escape_string($con, $_POST['dd_pay_request']);
    $dd_date = mysqli_real_escape_string($con, $_POST['dd_date']);
    $ddexpr_date = mysqli_real_escape_string($con, $_POST['ddexpr_date']);
    $dd_no = mysqli_real_escape_string($con, $_POST['dd_no']);
    $dd_amt = mysqli_real_escape_string($con, $_POST['dd_amt']);
    $benfry_dd = mysqli_real_escape_string($con, $_POST['benfry_dd']);
    $pbranch_dd = mysqli_real_escape_string($con, $_POST['pbranch_dd']);
    $dd_accntno = mysqli_real_escape_string($con, isset($_POST['dd_accntno_hidden']) ? $_POST['dd_accntno_hidden'] : $_POST['dd_accntno']);
    $dd_banknm = mysqli_real_escape_string($con, $_POST['dd_banknm']);
    $dd_bnkifsc = mysqli_real_escape_string($con, $_POST['dd_bnkifsc']);
    $dd_ciforcrno = mysqli_real_escape_string($con, $_POST['dd_ciforcrno']);
    $purpose_dd = mysqli_real_escape_string($con, isset($_POST['purpose_dd_hidden']) ? $_POST['purpose_dd_hidden'] : $_POST['purpose_dd']);
    if ($_POST['old_dd_attch'] != '' && $_FILES['dd_attch']['name'] == FALSE) {
        $dd_attch = $_POST['old_dd_attch']; // old value
    } else if ($_FILES['dd_attch']['name'] != '') {
        $updat = pathinfo($_FILES['dd_attch']['name'], PATHINFO_FILENAME); // Returns Filename without extention
        $upldtat = pathinfo($_FILES['dd_attch']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
        $dd_attch = $updat . '-' . time() . '.' . $upldtat;
        move_uploaded_file($_FILES["dd_attch"]["tmp_name"], '../images/dd_attchm/' . $dd_attch);
    } else {
        $dd_attch = "";
    }
    $updtmn = mysqli_query($con, "UPDATE `fin_ddtls` SET `orgns_dd`='$orgns_dd',`dd_pay_request`='$dd_pay_request',`dd_date`='$dd_date',`ddexpr_date`='$ddexpr_date',`dd_no`='$dd_no',`dd_amt`='$dd_amt',`benfry_dd`='$benfry_dd',`pbranch_dd`='$pbranch_dd',`dd_accntno`='$dd_accntno',`dd_banknm`='$dd_banknm',`dd_bnkifsc`='$dd_bnkifsc',`dd_ciforcrno`='$dd_ciforcrno',`purpose_dd`='$purpose_dd',`dd_attch`='$dd_attch',`status`='0' WHERE `id`='$dd_id'");
    if ($updtmn) {
        $ddno = $_POST['dd_no'];
        $field_1['dd_id'] = $dd_id;
        $field_1['message'] = "DD NO: $ddno Has Been Update Successfully";
        $field_1['hold_days'] = 0;
        $field_1['remark'] =  "Updated and Request Raised";
        $field_1['stage_no'] = 0;
        $field_1['hold_end_date'] = "0000-00-00";
        $field_1['check_status'] = 0;
        $field_1['status'] = 0;
        $field_1['created_by'] = $_SESSION['ERP_SESS_ID'];
        $field_1['created_on'] = date('Y-m-d H:i:s');
        $field_1['ip_address'] = getUserIpAddr();
        $dd_insert_history_id = $db->addRecordtoDatabase($field_1, "fin_dd_enquiry_msgs");

        if ($dd_insert_history_id) {
            ///*******notification add*********/// 
            $menuurl = "finance/security/alldd.php";
            $menuid = getMenuById($con, $menuurl);
            $empid = $field_1['created_by'];
            $dept_id = getdeptid($con, $empid);
            $stage_no = '0';
            $status = '0';
            $reqamount = $dd_amt;
            $project_id = '';
            $subproj_id = '';
            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
            $status_type = "Update";
            $last_id = $_GET['id'];
            $notmsg = "DD NO :" . $ddno . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval";
            sendWfnotification($con, $notmsg, $last_id, "DD", '0', $dd_amt, $employeeid, $menuurl, $empid);
        }
        // All Activity Details Santosh
        $sts_dtls = "Updated"; // put action status details
        $sub_sub_module2 = "Update DD";
        $module_dtls = "finance/security/viewdd.php?id=" . $dd_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $created_by, $sub_sub_module, $sub_sub_module2);
        // End
        $msg = "DD No: $ddno Has Been Update Successfully";
        $_SESSION['msg'] = $msg;
    } else {
        $existmsg = "DD Data Can't Be Update";
        $_SESSION['existmsg'] = $existmsg;
    }
    echo "<script>";
    echo "document.location='alldd.php'";
    echo "</script>";
}
// for edit view page
if (isset($_GET['id'])) {
    $dd_id = $_GET['id'];
    $sqlctqu = mysqli_query($con, "SELECT `id`,`orgns_dd`,`dd_pay_request`,`dd_date`,`ddexpr_date`,`dd_no`,`dd_amt`,`benfry_dd`,`pbranch_dd`,`dd_accntno`,`dd_banknm`,`dd_bnkifsc`,`dd_ciforcrno`,`purpose_dd`,`dd_attch`,`created_by`,`status`,`stage_no` FROM `fin_ddtls` WHERE `id`='$dd_id'");
    $row = mysqli_fetch_object($sqlctqu);
    // Use purpose_dd as dd_head for compatibility
    $row->dd_head = $row->purpose_dd;
}
?>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row mt-2">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                <div class="panel tabbed-panel panel-info">
                    <div class="clearfix panel-heading px-2">
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11">
                            <h4 class="text-center fw-bolder">
                                <?php if (isset($_GET['id'])) {
                                    echo "Update DD ";
                                } else {
                                    echo "ADD DD ";
                                } ?>
                            </h4>

                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <?php
                                if (isset($_GET['msg'])) {
                                    $msg = $_GET['msg'];
                                    echo "<center><i style=color:#33D15B;><strong>" . $msg . "</strong></i></center>";
                                }
                                if (isset($_GET['existmsg'])) {
                                    $existmsg = $_GET['existmsg'];
                                    echo "<center><i style=color:Red;font-weight:bold><strong>" . $existmsg . "</strong></i></center>";
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 panel-title pull-right mt-1">
                            <div class="list_icon text-right">
                                <a href="javascript: history.go(-1)"><i
                                        class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="row mt-4 ">
                            <!-- Body Starts Here -->
                            <?php if (isset($msg)) {
                                echo "<i style=color:#33D15B;>" . $msg . "</i>";
                            } ?>
                            <form name="form" method="post" class="forms-sample  p-2 " enctype="multipart/form-data">
                                <div class="col-lg-12">
                                <!-- Organisation -->
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="orgns_dd">Organisation</label>
                                            <select name="orgns_dd" id="orgns_dd" class="form-control select2">
                                                <?php
                                                if (isset($_GET['id'])) {
                                                    if ($row->orgns_dd != 0) {
                                                        $getbc = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`='$row->orgns_dd'");
                                                        $fthbc = mysqli_fetch_object($getbc);
                                                        echo '<option value="' . $fthbc->id . '">' . $fthbc->organisation . '</option>';
                                                    }
                                                }
                                                ?>
                                                <option value="">---Select---</option>
                                                <?php
                                                $sqlforg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                                                while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                    echo "<option value='$fthorg->id'>" . $fthorg->organisation . "</option>";
                                                }
                                                ?>
                                            </select>
                                            <div class="col-md-12" id="errororgns_dd" style="display:none;"
                                                align="center">
                                                <strong style="color:red;font-size: 10px;" id="orgns_ddmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- DD Pay Request -->
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dd_pay_request">DD Pay Request</label>
                                            <select name="dd_pay_request" id="dd_pay_request" class="form-control select2">
                                                <?php
                                                if (isset($_GET['id'])) {
                                                    if ($row->dd_pay_request != '') {
                                                        $getddpay = mysqli_query($con, "SELECT `unique_id` FROM `fin_payment_request_dd` WHERE `id`='$row->dd_pay_request'");
                                                        $fthddpay = mysqli_fetch_object($getddpay);
                                                        echo '<option value="' . $row->dd_pay_request . '">' . $fthddpay->unique_id . '</option>';
                                                    }
                                                }
                                                ?>
                                                <option value="">---Select---</option>
                                            </select>
                                            <div class="col-md-12" id="errordd_pay_request" style="display:none;"
                                                align="center">
                                                <strong style="color:red;font-size: 10px;" id="dd_pay_requestmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- DD Date -->
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dd_date">DD Date</label>
                                            <div class='input-group date' id='datetimepicker'>
                                                <input type="text" name="dd_date" id="dd_date" class="form-control"
                                                    placeholder="YYYY-MM-DD"
                                                    value="<?php if (isset($_GET['id'])) {
                                                                echo $row->dd_date;
                                                            } ?>"
                                                    autocomplete="off">
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>
                                            <div class="col-md-12" id="errordd_date" style="display:none;"
                                                align="center">
                                                <strong style="color:red;font-size: 10px;" id="dd_datemsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- DD Exp Date -->
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="ddexpr_date">DD Exp Date</label>
                                            <div class='input-group date' id='datetimepicker'>
                                                <input type="text" name="ddexpr_date" id="ddexpr_date"
                                                    class="form-control" placeholder="YYYY-MM-DD"
                                                    value="<?php if (isset($_GET['id'])) {
                                                                echo $row->ddexpr_date;
                                                            } ?>"
                                                    autocomplete="off">
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>
                                            <div class="col-md-12" id="errorddexpr_date" style="display:none;"
                                                align="center">
                                                <strong style="color:red;font-size: 10px;" id="ddexpr_datemsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <!-- DD No -->
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dd_no">DD No</label>
                                            <input type="text" name="dd_no" id="dd_no" class="form-control"
                                                placeholder="DD No"
                                                value="<?php if (isset($_GET['id'])) {
                                                            echo $row->dd_no;
                                                        } ?>"
                                                autocomplete="off">
                                        </div>
                                        <div class="col-md-12" id="errordd_no" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="dd_nomsg"></strong>
                                        </div>
                                    </div>
                                    <!-- DD Amount -->
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dd_amt">DD Amount</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="text" name="dd_amt" id="dd_amt" class="form-control"
                                                    placeholder="DD Amount"
                                                    value="<?php if (isset($_GET['id'])) {
                                                                echo $row->dd_amt;
                                                            } ?>"
                                                    autocomplete="off" onkeypress="allowAlphaNumericSpace(event)" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-12" id="errordd_amt" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="dd_amtmsg"></strong>
                                        </div>
                                    </div>
                                    <!-- Beneficiary -->
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="benfry_dd">Beneficiary</label>
                                            <input type="text" name="benfry_dd" id="benfry_dd" class="form-control"
                                                placeholder="Beneficiary"
                                                value="<?php if (isset($_GET['id'])) {
                                                            echo $row->benfry_dd;
                                                        } ?>"
                                                autocomplete="off" readonly>
                                        </div>
                                        <div class="col-md-12" id="errorbenfry_dd" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="benfry_ddmsg"></strong>
                                        </div>
                                    </div>
                                    <!-- Payable Branch -->
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="pbranch_dd">Payable Branch</label>
                                            <input type="text" name="pbranch_dd" id="pbranch_dd" class="form-control"
                                                placeholder="Payable Branch"
                                                value="<?php if (isset($_GET['id'])) {
                                                            echo $row->pbranch_dd;
                                                        } ?>"
                                                autocomplete="off" readonly>
                                        </div>
                                        <div class="col-md-12" id="errorpbranch_dd" style="display:none;"
                                            align="center">
                                            <strong style="color:red;font-size: 10px;" id="pbranch_ddmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <!-- Account No -->
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dd_accntno">Account No</label>
                                            <select name="dd_accntno" id="dd_accntno" class="form-control select2" disabled>
                                                <?php
                                                if (isset($_GET['id'])) {
                                                    if ($row->dd_accntno != '') {
                                                        echo '<option value="' . $row->dd_accntno . '">' . $row->dd_accntno . '</option>';
                                                    }
                                                }
                                                ?>
                                                <option value="">---Select ---</option>
                                            </select>
                                            <input type="hidden" name="dd_accntno_hidden" id="dd_accntno_hidden" value="<?php if (isset($_GET['id'])) { echo $row->dd_accntno; } ?>">
                                            <div class="col-md-12" id="errordd_accntno" style="display:none;"
                                                align="center">
                                                <strong style="color:red;font-size: 10px;" id="dd_accntnomsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bank Name -->
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dd_banknm">Bank Name</label>
                                            <input type="text" name="dd_banknm" id="dd_banknm" class="form-control"
                                                placeholder="Bank Name"
                                                value="<?php if (isset($_GET['id'])) {
                                                            echo $row->dd_banknm;
                                                        } ?>"
                                                autocomplete="off" readonly>
                                        </div>
                                        <div class="col-md-12" id="errordd_banknm" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="dd_banknmomsg"></strong>
                                        </div>
                                    </div>
                                    <!-- Bank IFSC -->
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dd_bnkifsc">Bank IFSC</label>
                                            <input type="text" name="dd_bnkifsc" id="dd_bnkifsc" class="form-control"
                                                placeholder="Bank IFSC"
                                                value="<?php if (isset($_GET['id'])) {
                                                            echo $row->dd_bnkifsc;
                                                        } ?>"
                                                autocomplete="off" readonly>
                                        </div>
                                        <div class="col-md-12" id="errordd_bnkifsc" style="display:none;"
                                            align="center">
                                            <strong style="color:red;font-size: 10px;" id="dd_bnkifscmsg"></strong>
                                        </div>
                                    </div>
                                    <!-- CIF No/ CRN No -->
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dd_ciforcrno">CIF No/ CRN No</label>
                                            <input type="text" name="dd_ciforcrno" id="dd_ciforcrno"
                                                class="form-control" placeholder="CIF No/ CRN No"
                                                value="<?php if (isset($_GET['id'])) {
                                                            echo $row->dd_ciforcrno;
                                                        } ?>"
                                                autocomplete="off" readonly>
                                        </div>
                                        <div class="col-md-12" id="errordd_ciforcrno" style="display:none;"
                                            align="center">
                                            <strong style="color:red;font-size: 10px;" id="dd_ciforcrnomsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <!-- Purpose -->
                                <div class="col-lg-12">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                        <label for="purpose_dd">Purpose</label>
                                         <select class="form-control select2" name="purpose_dd" id="purpose_dd" disabled>
                                            <option value="">-- Select Head --</option>
                                            <?php
                                            // When editing, add the current value option first
                                            if (isset($_GET['id']) && $row->dd_head != '') {
                                                $current_hdqr = mysqli_query($con,
                                                    "SELECT `id`,`subtypenm`
                                                    FROM `fin_grouping_subtype`
                                                    WHERE `id`='$row->dd_head'");
                                                if ($current_hdqr && mysqli_num_rows($current_hdqr) > 0) {
                                                    $current_hd = mysqli_fetch_object($current_hdqr);
                                                    echo "<option value='".$current_hd->id."' selected>".$current_hd->subtypenm."</option>";
                                                }
                                            }
                                            $getheadqr = mysqli_query($con,
                                                "SELECT `id`,`subtypenm`
                                                 FROM `fin_grouping_subtype`
                                                 WHERE `status`='1'
                                                 AND `lnkwith`!='Indivisual'
                                                 AND `lnkwith`!=''");
                                            while ($fthhd = mysqli_fetch_object($getheadqr)) {
                                                // Skip if already added as current value
                                                if (isset($_GET['id']) && $row->dd_head == $fthhd->id) {
                                                    continue;
                                                }
                                                echo "<option value='".$fthhd->id."'>".$fthhd->subtypenm."</option>";
                                            }
                                            ?>
                                         </select>
                                         <input type="hidden" name="purpose_dd_hidden" id="purpose_dd_hidden" value="<?php if (isset($_GET['id'])) { echo $row->dd_head; } ?>">
                                        </div>

                                        <div id="errorpurpose_dd" style="display:none;" align="center">
                                            <strong style="color:red;font-size:10px;" id="purpose_ddmsg"></strong>
                                        </div>
                                    </div>

                                    <!-- Attachment -->
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dd_attch">Attachment</label>
                                            <?php if (isset($_GET['id']) && $row->dd_attch != '') { ?>
                                                <input type="text" class="form-control"
                                                    name="old_dd_attch"
                                                    id="old_dd_attch"
                                                    value="<?php echo $row->dd_attch; ?>"
                                                    readonly>
                                            <?php } ?>
                                            <input type="file" name="dd_attch" id="dd_attch" class="form-control" autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                               
                                <input type="submit" <input type="submit"
                                    name="<?php if (isset($_GET['id'])) {
                                                echo "upusrsbmt";
                                            } else {
                                                echo "ddsubmit";
                                            } ?>"
                                    id="ddsubmit"
                                    value="<?php if (isset($_GET['id'])) {
                                                echo "UPDATE";
                                            } else {
                                                echo "Submit";
                                            } ?>"
                                    class="btn btn-success  mr-2 mb-2" style="float:right;">
                            </form>
                            <p style="padding-top:20px;">&nbsp;</p>
                            <!-- //Body Ends Here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /.row -->
    <!-- /#page-wrapper -->
</div>
<?php require_once('../../new_footer.php'); ?>
<!-- Script for DateTimepickers -->
<script>
    $(function() {
        $('#datetimepicker,#datetimepicker2,#datetimepicker3,#datetimepicker4').datetimepicker({
            format: 'YYYY-MM-DD',
        });
    });
</script>
<!-- End of Script for DateTimepickers -->
<!--For Select Organisation -->
<script type="text/javascript">
    $(document).ready(function() {
        // Disable dropdowns after Select2 initialization when editing
        <?php if (isset($_GET['id'])) { ?>
        console.log("Edit mode - dd_head: <?php echo $row->dd_head; ?>, dd_accntno: <?php echo $row->dd_accntno; ?>");
        setTimeout(function() {
            console.log("Before disable - purpose_dd value:", $('#purpose_dd').val());
            console.log("Before disable - dd_accntno value:", $('#dd_accntno').val());
            $('#purpose_dd').prop('disabled', true).trigger('change.select2');
            $('#dd_accntno').prop('disabled', true).trigger('change.select2');
            console.log("After disable - purpose_dd value:", $('#purpose_dd').val());
            console.log("After disable - dd_accntno value:", $('#dd_accntno').val());
        }, 500);
        <?php } ?>
        $("#orgns_dd").change(function() {
            var ddorgans = $(this).val();
            if (ddorgans != '') {
                // Populate DD Pay Request dropdown only
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/security/get_dd_pay_requests.php",
                    data: {
                        organisation: ddorgans
                    },
                    type: 'POST',
                    success: function(data) {
                        $('#dd_pay_request').html(data);
                    }
                });
            } else {
                $("#dd_pay_request").html("<option value=''>---Select---</option>");
                $("#dd_accntno").html("<option value=''>---Select---</option>");
            }
        })
        $("#dd_pay_request").change(function() {
            var ddId = $(this).val();
            console.log("DD Pay Request selected, ID: " + ddId);
            if (ddId != '') {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/security/get_dd_details.php",
                    data: {
                        dd_id: ddId
                    },
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        console.log("Response received: ", response);
                        if (response.success) {
                            // Populate all fields from fin_payment_request_dd
                            $('#dd_amt').val(response.dd_amt);
                            $('#benfry_dd').val(response.benfry_dd);
                            $('#pbranch_dd').val(response.pbranch_dd);
                            $('#dd_accntno').html('<option value="' + response.dd_accntno + '">' + response.dd_accntno + '</option>');
                            $('#dd_accntno').val(response.dd_accntno).trigger('change.select2');
                            $('#dd_accntno_hidden').val(response.dd_accntno);
                            $('#dd_banknm').val(response.dd_banknm);
                            $('#dd_bnkifsc').val(response.dd_bnkifsc);
                            $('#dd_ciforcrno').val(response.dd_ciforcrno);
                            $('#purpose_dd').val(response.purpose_dd).trigger('change.select2');
                            $('#purpose_dd_hidden').val(response.purpose_dd);
                            console.log("Fields populated successfully");
                        } else {
                            console.log("Response success is false: " + response.message);
                            alert("DD details not found: " + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error: " + error);
                        console.error("Response: " + xhr.responseText);
                        alert("Error fetching DD details: " + error);
                    }
                });
            }
        })
        $("#dd_accntno").change(function() {
            var bankacno = $(this).val();
            if (bankacno != '') {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/fd_bacndtls.php",
                    data: {
                        accountno: bankacno
                    },
                    type: 'POST',
                    success: function(data) {
                        var resp = $.trim(data);
                        var str = resp;
                        var dprtinfo = str.split("#");
                        document.getElementById("dd_banknm").value = dprtinfo[0];
                        document.getElementById("dd_bnkifsc").value = dprtinfo[1];
                        document.getElementById("dd_ciforcrno").value = dprtinfo[2];
                    }
                })
            }
        })
        $("#ddsubmit").click(function() {
            var orgns = $("#orgns_dd").val();
            var ddate = $("#dd_date").val();
            var exprdt = $("#ddexpr_date").val();
            var ddno = $("#dd_no").val();
            var amnt = $("#dd_amt").val();
            var bnfry = $("#benfry_dd").val();
            var payblbrn = $("#pbranch_dd").val();
            var acntnmb = $("#accntno").val();
            var bnknm = $("#dd_banknm").val();
            var bnkifsc = $("#dd_bnkifsc").val();
            var prusdd = $("#purpose_dd").val();
            var numbers = /^[0-9]+\.?[0-9]*$/;
            if (orgns == '') {
                $("#orgns_ddmsg").html("! Provide The Organisation");
                $("#errororgns_dd").show().delay(6000).fadeOut();
                $('#orgns_dd').css("border", "1px solid #ec1313");
                $('#orgns_dd').focus();
                return false;
            } else if (ddate == '') {
                $("#dd_datemsg").html("! Provide The DD Date");
                $("#errordd_date").show().delay(6000).fadeOut();
                $('#dd_date').css("border", "1px solid #ec1313");
                $('#dd_date').focus();
                return false;
            } else if (exprdt == '') {
                $("#ddexpr_datemsg").html("! Provide The Expiry Date");
                $("#errorddexpr_date").show().delay(6000).fadeOut();
                $('#ddexpr_date').css("border", "1px solid #ec1313");
                $('#ddexpr_date').focus();
                return false;
            } else if (ddno == '') {
                $("#dd_nomsg").html("! Provide The DD Number");
                $("#errordd_no").show().delay(6000).fadeOut();
                $('#dd_no').css("border", "1px solid #ec1313");
                $('#dd_no').focus();
                return false;
            } else if (amnt == '') {
                $("#dd_amtmsg").html("! Provide The DD Amount");
                $("#errordd_amt").show().delay(6000).fadeOut();
                $('#dd_amt').css("border", "1px solid #ec1313");
                $('#dd_amt').focus();
                return false;
            } else if (!amnt.match(numbers)) {
                $("#dd_amtmsg").html("! Provide The DD Amount In Number");
                $("#errordd_amt").show().delay(6000).fadeOut();
                $('#dd_amt').css("border", "1px solid #ec1313");
                $('#dd_amt').focus();
                return false;
            } else if (bnfry == '') {
                $("#benfry_ddmsg").html("! Provide The Beneficiary");
                $("#errorbenfry_dd").show().delay(6000).fadeOut();
                $('#benfry_dd').css("border", "1px solid #ec1313");
                $('#benfry_dd').focus();
                return false;
            } else if (payblbrn == '') {
                $("#pbranch_ddmsg").html("! Provide The Payable Branch");
                $("#errorpbranch_dd").show().delay(6000).fadeOut();
                $('#pbranch_dd').css("border", "1px solid #ec1313");
                $('#pbranch_dd').focus();
                return false;
            } else if (orgns != '' && acntnmb == '') {
                $("#accntnomsg").html("! Provide The Bank Account");
                $("#erroraccntno").show().delay(6000).fadeOut();
                $('#accntno').css("border", "1px solid #ec1313");
                $('#accntno').focus();
                return false;
            } else if (acntnmb != '' && bnknm == '') {
                $("#dd_banknmmsg").html("! Provide The Bank Name");
                $("#errordd_banknm").show().delay(6000).fadeOut();
                $('#dd_banknm').css("border", "1px solid #ec1313");
                $('#dd_banknm').focus();
                return false;
            } else if (acntnmb != '' && bnkifsc == '') {
                $("#dd_bnkifscmsg").html("! Provide The Bank IFSC");
                $("#errordd_bnkifsc").show().delay(6000).fadeOut();
                $('#dd_bnkifsc').css("border", "1px solid #ec1313");
                $('#dd_bnkifsc').focus();
                return false;
            } else if (prusdd == '') {
                $("#purpose_ddmsg").html("! Provide The Purpose");
                $("#errorpurpose_dd").show().delay(6000).fadeOut();
                $('#purpose_dd').css("border", "1px solid #ec1313");
                $('#purpose_dd').focus();
                return false;
            } else {
                return true;
            }
        });
    })
</script>
<!--End Of Organisation -->