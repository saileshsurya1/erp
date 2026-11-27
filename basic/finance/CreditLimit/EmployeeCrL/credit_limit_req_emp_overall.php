<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";
include_once('status_submit.php');
$created_by = $_SESSION['ERP_SESS_ID'];
?>
<?php
if (isset($_POST['crdtsbmt'])) // Add query
{
    $created_on = date('Y-m-d H:i:s');
    $random = date("Ymdhis");
    $mymsg =  $_POST['mymsg'];

    if (isset($_FILES['file'])) {
        $fileTmp  = $_FILES['file']['tmp_name'];
        $fileName = $_FILES['file']['name'];
        $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $uniqId      = uniqid("file_", true) . '.' . $ext;
        $uploadPath  = __DIR__ . '/uploads/';
        $destination = $uploadPath . $uniqId;

        if (move_uploaded_file($fileTmp, $destination)) {
            $compressedFile = compressFile($destination, $destination, $ext);
            $attachment = basename($compressedFile);
        }
    }

    if (isset($_POST['check1'])) {
        $check       = mysqli_real_escape_string($con, $_POST['check1']);
        $from_speriod = mysqli_real_escape_string($con, $_POST['f1_fsp']);
        $to_speriod   = mysqli_real_escape_string($con, $_POST['f1_tsp']);
        $amt          = mysqli_real_escape_string($con, $_POST['amnt']);
        $amt          = number_format((float)$amt, 2, '.', '');
    } else {
        $check        = mysqli_real_escape_string($con, $_POST['check2']);
        $from_speriod = mysqli_real_escape_string($con, $_POST['f2_fsp']);
        $to_speriod   = mysqli_real_escape_string($con, $_POST['f2_tsp']);
        $amt          = mysqli_real_escape_string($con, $_POST['pct']);
    }
    mysqli_begin_transaction($con);
    try {
        $main_query = mysqli_query($con, "INSERT INTO `prj_credit_lmt_empl` (`created_by`,`unique_id`,`type`,`crdt_amt_spcl`,`ca_status`,`s_period`,`s_age`,`attmt`,`mymsg`,`created_on`,`status`,`apv_status`,`stage_no`) VALUES ('$created_by','$random','1','$amt','$check','$from_speriod','$to_speriod','$attachment','$mymsg','$created_on','1','0','0')");
        if (!$main_query) {
            throw new Exception("Main insert failed: " . mysqli_error($con));
        }
        $last_id = mysqli_insert_id($con);
        $req_no = "EMPCRl_" . $last_id;
        if (!mysqli_query($con, "UPDATE `prj_credit_lmt_empl` SET `req_no`='$req_no' WHERE `id`='$last_id'")) {
            throw new Exception("Update req_no failed: " . mysqli_error($con));
        }
        if ($check == 0) {
            $from_services = $_POST['from_service'];
            $to_services   = $_POST['to_service'];
            $amounts       = $_POST['amt'];
        } else {
            $from_services = $_POST['from_service2'];
            $to_services   = $_POST['to_service2'];
            $amounts       = $_POST['amt2'];
        }

        $num_results = count($to_services);

        for ($i = 0; $i < $num_results; $i++) {
            $from_service = mysqli_real_escape_string($con, $from_services[$i]);
            $to_service   = mysqli_real_escape_string($con, $to_services[$i]);
            $amount       = mysqli_real_escape_string($con, $amounts[$i]);

            $sql = "INSERT INTO `prj_credit_lmt_empl_details` 
            (`parent_id`,`ca_status`,`created_by`,`service_period`,`salary_percentage`,`amt`,`created_on`) 
            VALUES ('$last_id','$check','$created_by','$from_service','$to_service','$amount','$created_on')";

            $sub_query = mysqli_query($con, $sql);

            if (!$sub_query) {
                throw new Exception("Sub Query insert failed: " . mysqli_error($con));
            }
        }

        $stage_name = 0;
        $message = "Employee Credit Limit No: $req_no Has Been Added Successfully";
        $status = 0;
        $stage_no = 0;
        $hold_days = 0;
        $remark   =  "Request Raised";
        $hold_end_date = "0000-00-00";
        $group_id = 1;
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $history_sql = mysqli_query($con, "INSERT INTO `prj_credit_lmt_empl_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`status`,`approve_date`,`stage_name`,`stage_no`,`hold_days`,`remark`,`hold_end_date`,`group_id`,`ip_address`) VALUES ('$last_id','$message','$created_by','$status','$created_on','$stage_name','$hold_days','$stage_no','$remark','$hold_end_date','$group_id','$ip_address')");
        if (!$history_sql) {
            throw new Exception("History insert failed: " . mysqli_error($con));
        }
        $menuurl = "finance/CreditLimit/EmployeeCrL/employeecrlist_overall.php";
        $url = "finance/CreditLimit/EmployeeCrL/employeecrapproval_overall.php";
        $menuid = getMenuById($con, $menuurl);
        $dept_id = getdeptid($con, $created_by);
        $reqamount = $crdt_amt_spcl;
        $employeeid = getapprover($con, $menuid, $stage_no, $status, '', '', $dept_id, $reqamount, $created_by);
        $status_type = "Added";
        $notmsg = "Employee Credit Limit Request No:" . $req_no . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval In First Stage";
        saveNotice($con, $last_id, "Employee Credit Limit", '0', $url, $reqamount, $notmsg, $employeeid, $created_by, $created_on);
        // All Activity Details
        $module = "Finance";
        $sub_module = "Credit Limit";
        $sub_sub_module = "Employee Credit Limit";
        $sub_sub_module2 = "Overall Credit Limit";
        $sts_dtls = "Raised"; // put action status details
        $module_dtls = "finance/CreditLimit/EmployeeCrL/View_emp_credit_limit.php?id=" . $last_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
        mysqli_commit($con);
        echo '<script>
                  alert("Employee Credit Limit Generated Successfully.");
                  window.location.href = "employeecrlist_overall.php";
              </script>';
    } catch (Exception $e) {
        mysqli_rollback($con);
        // $errorMessage = $e->getMessage();
        //     echo '<script>
        //     alert("Failed To Insert: ' . addslashes($errorMessage) . '");
        // </script>';
        echo '<script>
        alert("Failed To Insert");
        </script>';
    }
}
?>
<?php
if (isset($_POST['upcrdtsbmt'])) // Update query
{
    $id = $_GET['id'];
    $attachment = isset($_POST['old_file']) ? $_POST['old_file'] : '';
    if (!empty($_FILES['file']['name'])) {
        $fileTmp  = $_FILES['file']['tmp_name'];
        $fileName = $_FILES['file']['name'];
        $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $uniqId      = uniqid("file_", true) . '.' . $ext;
        $uploadPath  = __DIR__ . '/uploads/';
        $destination = $uploadPath . $uniqId;

        if (move_uploaded_file($fileTmp, $destination)) {
            $compressedFile = compressFile($destination, $destination, $ext);
            $attachment = basename($compressedFile);
        }
    }

    // Get posted values
    if (isset($_POST['check1'])) {
        $check       = mysqli_real_escape_string($con, $_POST['check1']);
        $from_speriod = mysqli_real_escape_string($con, $_POST['f1_fsp']);
        $to_speriod   = mysqli_real_escape_string($con, $_POST['f1_tsp']);
        $amt          = mysqli_real_escape_string($con, $_POST['amnt']);
    } else {
        $check        = mysqli_real_escape_string($con, $_POST['check2']);
        $from_speriod = mysqli_real_escape_string($con, $_POST['f2_fsp']);
        $to_speriod   = mysqli_real_escape_string($con, $_POST['f2_tsp']);
        $amt          = mysqli_real_escape_string($con, $_POST['pct']);
    }

    $apv_status = 0;
    $stage_no   = 0;
    $mymsg      = mysqli_real_escape_string($con, $_POST['mymsg']);

    mysqli_begin_transaction($con);
    try {
        $update_main_query = mysqli_query($con, "UPDATE prj_credit_lmt_empl SET crdt_amt_spcl='$amt', s_period = '$from_speriod', s_age = '$to_speriod', ca_status = '$check',  attmt = '$attachment', mymsg = '$mymsg',  apv_status = '$apv_status', stage_no = '$stage_no' WHERE id = '$id'");
        if (!$update_main_query) {
            throw new Exception("Main query update failed: " . mysqli_error($con));
        }

        if ($check == 0) {
            $from_services = $_POST['from_service'];
            $to_services   = $_POST['to_service'];
            $amounts       = $_POST['amt'];
        } else {
            $from_services = $_POST['from_service2'];
            $to_services   = $_POST['to_service2'];
            $amounts       = $_POST['amt2'];
        }

        $num_results = count($to_services);

        for ($i = 0; $i < $num_results; $i++) {
            $from_service = mysqli_real_escape_string($con, $from_services[$i]);
            $to_service   = mysqli_real_escape_string($con, $to_services[$i]);
            $amount       = mysqli_real_escape_string($con, $amounts[$i]);

            $sql = "INSERT INTO `prj_credit_lmt_empl_details` 
            (`parent_id`,`ca_status`,`created_by`,`service_period`,`salary_percentage`,`amt`,`created_on`) 
            VALUES ('$last_id','$check','$created_by','$from_service','$to_service','$amount','$created_on')";

            $sub_query = mysqli_query($con, $sql);

            if (!$sub_query) {
                throw new Exception("Sub Query insert failed: " . mysqli_error($con));
            }
        }
        if (!mysqli_query($con, "UPDATE prj_credit_lmt_empl_approve SET status ='94'  WHERE prjm_id = '$id'")) {
            throw new Exception("Update History Status failed: " . mysqli_error($con));
        }
        $stage_name = 0;
        $message = "Employee Credit Limit No: EMPCRl_" . $id . " Has Been Updated Successfully";
        $status = 0;
        $created_on = date('Y-m-d H:i:s');
        $stage_no = 0;
        $hold_days = 0;
        $remark   =  "Request Updated";
        $hold_end_date = "0000-00-00";
        $group_id = 1;
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $insert_history = mysqli_query($con, "INSERT INTO `prj_credit_lmt_empl_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`status`,`approve_date`,`stage_name`,`stage_no`,`hold_days`,`remark`,`hold_end_date`,`group_id`,`ip_address`) VALUES ('$id','$message','$created_by','$status','$created_on','$stage_name','$hold_days','$stage_no','$remark','$hold_end_date','$group_id','$ip_address')");
        if (!$insert_history) {
            throw new Exception("History insert failed: " . mysqli_error($con));
        }
        // All Activity Details
        $module = "Finance";
        $sub_module = "Credit Limit";
        $sub_sub_module = "Employee Credit Limit";
        $sub_sub_module2 = "Overall Credit Limit";
        $sts_dtls = "Updated"; // put action status details
        $module_dtls = "finance/CreditLimit/EmployeeCrL/View_emp_credit_limit.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
        mysqli_commit($con);
        echo '<script>
                  alert("Employee Credit Limit Updated Successfully.");
                  window.location.href = "employeecrlist_overall.php";
              </script>';
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo '<script>
        alert("Failed To Update");
      </script>';
    }
}
?>
<?php
if (isset($_GET['id']) && isset($_GET['ca_status'])) {
    $id = $_GET['id'];
    $ca_status = $_GET['ca_status'];
    $fetch_main = mysqli_query($con, "SELECT s_period,s_age,crdt_amt_spcl,mymsg,attmt FROM prj_credit_lmt_empl WHERE id = '$id' and ca_status= '$ca_status'");
    $fetch_sub  = mysqli_query($con, "SELECT * FROM prj_credit_lmt_empl_details WHERE parent_id = '$id' and ca_status= '$ca_status'");
    $row = mysqli_fetch_object($fetch_main);
}

?>
<title><?php if (isset($_GET['id'])) {
            echo "Update Employee Credit Limit Overall Request :";
        } else {
            echo "Employee Credit Limit Overall Request :";
        } ?> : Suryam Group</title>
<link rel="stylesheet" href="overall.css">
<div id="wrapper">
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    <?php if (isset($_GET['id'])) {
                        echo "Update Employee Credit Limit Overall Request";
                    } else {
                        echo "Employee Credit Limit Overall Request";
                    } ?>
                    <span class="float-right list_icon mt-1">
                        <a href="employeecrlist_overall.php" id="backButton"><i
                                class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="panel panel-default">
                <div class="panel-body p-1">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <div class="form-group">
                                <label class="pl-2" style="animation: blink 1.5s infinite; color: #9c1111;">
                                    <strong><i>Kindly don't refresh the page while submitting the credit limit
                                            request form.</i></strong>
                                </label>
                            </div>
                            <div class="col-lg-3">
                                <div>
                                    <label class="fw-bold me-3 bold">Radio Button :</label>
                                    <input type="checkbox" name="check1" value="0" id="check_box1">
                                    <input type="checkbox" name="check2" value="1" id="check_box2">
                                </div>
                                <div>
                                    <label for="check_box1" class="flat">Flat</label>
                                    <label for="check_box2" class="percentage">Percentage</label>
                                </div>
                            </div>
                            <div class="row">
                                <div id="flat">
                                    <div class="col-lg-12 mt-2 f1">
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="name">From Service Period</label> <span class="span">*</span>
                                                <input type="text" name="f1_fsp"
                                                    onKeyPress="return validateNumber(event)"
                                                    placeholder="From Service Period " class="form-control f1_sp"
                                                    autocomplete="off" id="f1_sp"
                                                    value="<?php if ($ca_status == 0) echo $row->s_period; ?>">
                                                <div id="f1_sperror" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;"
                                                        id="f1_spMsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">

                                                <label for="amount">To Service Period</label> <span class="span">*</span>
                                                <input type="text" name="f1_tsp"
                                                    onKeyPress="return validateNumber(event)"
                                                    placeholder="To Service Period" class="form-control f1_tsp"
                                                    autocomplete="off" id="f1_tsp"
                                                    value="<?php if ($ca_status == 0) echo $row->s_age; ?>">
                                                <div id="f1_tsperror" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;"
                                                        id="f1_tspMsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">

                                                <label for="amount">Amount(In Rupees)</label><span class="span">*</span>
                                                <input type="text" name="amnt"
                                                    onKeyPress="return validateNumber(event)"
                                                    placeholder="Enter Amount" class="form-control amt"
                                                    autocomplete="off" id="amt"
                                                    value="<?php if ($ca_status == 0) echo $row->crdt_amt_spcl; ?>">
                                                <div id="amterror" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="amtMsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label>Add More </label>
                                                <div>
                                                    <button class="btn btn-primary" id="first_add">+</button>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- This Section Only For Edit Page -->
                                        <?php if ($ca_status == 0) {
                                            while ($row2 = mysqli_fetch_object($fetch_sub)) { ?>
                                                <div class="row">
                                                    <div class="col-lg-12 edit f1">
                                                        <div class="col-lg-3">
                                                            <div class="form-group">

                                                                <label for="name">From Service Period</label><span class="span">*</span>
                                                                <input type="text" name="from_service[]"
                                                                    onKeyPress="return validateNumber(event)"
                                                                    placeholder="From Service Period"
                                                                    class="form-control f1_sp"
                                                                    autocomplete="off" value="<?= $row2->service_period ?>">
                                                                <div id="f1_sperror"
                                                                    style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;"
                                                                        id="f1_spMsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3">
                                                            <div class="form-group">

                                                                <label for="amount">To Service Period</label><span class="span">*</span>
                                                                <input type="text" name="to_service[]"
                                                                    onKeyPress="return validateNumber(event)"
                                                                    placeholder="To Service Period"
                                                                    class="form-control f1_tsp"
                                                                    autocomplete="off"
                                                                    value="<?= $row2->salary_percentage ?>">
                                                                <div id="f1_tsperror"
                                                                    style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;"
                                                                        id="f1_tspMsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3">
                                                            <div class="form-group">

                                                                <label
                                                                    for="amount">Amount</label><span class="span">*</span>
                                                                <input type="text" name="amt[]"
                                                                    onKeyPress="return validateNumber(event)"
                                                                    placeholder="Enter Amount"
                                                                    class="form-control amt"
                                                                    autocomplete="off" value="<?= $row2->amt ?>">
                                                                <div id="amterror"
                                                                    style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;"
                                                                        id="amtMsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <label>Action</label><br>
                                                        <button class="btn btn-danger remove_edit"
                                                            style="margin-top:5px;">X</button>
                                                    </div>
                                                </div>
                                        <?php }
                                        } ?>
                                        <!-- Section Ends -->
                                    </div>
                                </div>
                                <div id="percentage">
                                    <div class="col-lg-12 mt-2 f2">
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="name">From Service Period</label>
                                                <span class="span">*</span>
                                                <input type="text" name="f2_fsp"
                                                    onKeyPress="return validateNumber(event)"
                                                    placeholder="From Service Period " class="form-control f2_fsp"
                                                    autocomplete="off" id="f2_fsp"
                                                    value="<?php if ($ca_status == 1) echo $row->s_period; ?>">
                                                <div id="f2_fsperror" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;"
                                                        id="f2_fspMsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="amount">To Service Period</label><span class="span">*</span>
                                                <input type="text" name="f2_tsp"
                                                    onKeyPress="return validateNumber(event)"
                                                    placeholder="To Service Period " class="form-control f2_tsp"
                                                    autocomplete="off" id="f2_tsp"
                                                    value="<?php if ($ca_status == 1) echo $row->s_age; ?>">
                                                <div id="f2_tsperror" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;"
                                                        id="f2_tspMsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="amount">Amount(In Percentage)</label><span class="span">*</span>
                                                <input type="text" name="pct" oninput="enforcePercentage(this)"
                                                    placeholder="Enter %" class="form-control pct"
                                                    autocomplete="off" id="pct"
                                                    value="<?php if ($ca_status == 1) echo $row->crdt_amt_spcl; ?>">
                                                <div id="pcterror" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="pctMsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label>Add More </label>
                                                <div>
                                                    <button class="btn btn-primary" id="second_add">+</button>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- This Section Only For Edit Page -->
                                        <?php if ($ca_status == 1) {
                                            while ($row2 = mysqli_fetch_object($fetch_sub)) { ?>
                                                <div class="row">
                                                    <div class="col-lg-12 edit f2">
                                                        <div class="col-lg-3">
                                                            <div class="form-group">

                                                                <label for="name">From Service Period</label><span class="span">*</span>
                                                                <input type="text" name="from_service[]"
                                                                    onKeyPress="return validateNumber(event)"
                                                                    placeholder="From Service Period"
                                                                    class="form-control f2_fsp"
                                                                    autocomplete="off" value="<?= $row2->service_period ?>">
                                                                <div id="f2_fsperror"
                                                                    style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;"
                                                                        id="f2_fspMsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3">
                                                            <div class="form-group">

                                                                <label for="amount">To Service Period</label><span class="span">*</span>
                                                                <input type="text" name="to_service[]"
                                                                    onKeyPress="return validateNumber(event)"
                                                                    placeholder="To Service Period"
                                                                    class="form-control f2_tsp"
                                                                    autocomplete="off" value="<?= $row2->salary_percentage ?>">
                                                                <div id="f2_tsperror"
                                                                    style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;"
                                                                        id="f2_tspMsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3">
                                                            <div class="form-group">

                                                                <label
                                                                    for="amount">Amount(In Percentage)</label><span class="span">*</span>
                                                                <input type="text" name="amt[]"
                                                                    oninput="enforcePercentage(this)"
                                                                    placeholder="Enter Amount"
                                                                    class="form-control pct"
                                                                    autocomplete="off" value="<?= $row2->amt ?>">
                                                                <div id="pcterror" style="display:none;"
                                                                    align="center">
                                                                    <strong style="color:red;font-size: 12px;"
                                                                        id="pctMsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <label>Action</label><br>
                                                        <button class="btn btn-danger remove_edit"
                                                            style="margin-top:5px;">X</button>
                                                    </div>
                                                </div>
                                        <?php }
                                        } ?>
                                        <!-- Section Ends -->
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="mymsg">Message</label> <span class="span">*</span>
                                            <textarea name="mymsg" placeholder="Enter Message" class="form-control"
                                                id="mymsg"
                                                autocomplete="off"><?php if (isset($_GET['id'])) echo $row->mymsg; ?></textarea>
                                            <div id="mymsgerror" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="errormymsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="file">Attachment</label>
                                            <input type="file" name="file" class="form-control file" id="file"
                                                value="<?php if (isset($_GET['id'])) echo $row->attmt; ?>">
                                            <?php if (isset($_GET['id']) && !empty($row->attmt)) { ?>
                                                <div style="margin-top:5px;">
                                                    <a href="uploads/<?php echo $row->attmt; ?>" target="_blank">
                                                        View Current File
                                                    </a>
                                                    <input type="hidden" name="old_file"
                                                        value="<?php echo $row->attmt; ?>">
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                    echo "upcrdtsbmt";
                                                                } else {
                                                                    echo "crdtsbmt";
                                                                } ?>" id="crdtsbmt" value="<?php if (isset($_GET['id'])) {
                                                                                                echo "UPDATE";
                                                                                            } else {
                                                                                                echo "SUBMIT";
                                                                                            } ?>"
                                        class="btn btn-success mr-2" style="float:right;">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    function check1() {
        $("#check_box1").prop("checked", true);
        $("#flat").show();
        $("#percentage").hide();
    }

    function check2() {
        $("#check_box2").prop("checked", true);
        $("#flat").hide();
        $("#percentage").show();
    }
    <?php if ($ca_status == 1): ?>
        check2();
    <?php else: ?>
        check1();
    <?php endif; ?>
</script>
<script src="overall.js"></script>