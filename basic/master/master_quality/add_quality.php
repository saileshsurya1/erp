<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../erp_reports/all_activity/function.php');

if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT `id`, `quality`, `min_amount`, `max_amount`, `created_by`, `created_on`, `description`, `status`, `stage_no` FROM `fin_quality_details` WHERE `id`=" . $id);
    $row = mysqli_fetch_object($fetch);
}

if (isset($_POST['usrsbmt'])) // Add query
{
    $quality = mysqli_real_escape_string($con, $_POST['penalty_Type']); // Prevent SQL-Injection
    $min_amount = mysqli_real_escape_string($con, $_POST['min_amount']);
    $max_amount = mysqli_real_escape_string($con, $_POST['max_amount']);
    $fullname = mysqli_real_escape_string($con, $_POST['created_by']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $stage_no = 0;
    $status = 0;
    $created_on = date('Y-m-d H:i:s');
    $created_by = $_SESSION['ERP_SESS_ID'];
    $url = "master/master_quality/quality_approval.php?quality_type=pending";
    $menuid = getMenuById($con, $url);
    $query = "INSERT INTO `fin_quality_details`(`quality`, `min_amount`, `max_amount`, `created_by`, `created_on`, `description`, `status`, `stage_no`) VALUES ('$quality', '$min_amount', '$max_amount', '$created_by', '$created_on', '$description', '$stage_no', '$status')";
    $sql = mysqli_query($con, $query);
    $qualityid = mysqli_insert_id($con);
    if ($sql) {

        $hold_days = '0';
        $created_by = $_SESSION['ERP_SESS_ID'];
        $message = "New Quality is Created Successfully";
        $remark = "Request Raised";
        $stage_no = '0';
        $hold_end_date = '0000-00-00';
        $act_status = '0';
        $created_at = date("Y-m-d H:i:s");
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $deviceID = md5($ipAddress . $userAgent);

        $history_query = "INSERT INTO `fin_quality_history_details`(`quality_id`, `message`, `hold_days`, `hold_end_date`, `remarks`, `created_by`, `created_on`, `check_status`, `stage_no`, `ip_address`, `device_id`) VALUES ('$qualityid', '$message', '$hold_days', '$hold_end_date', '$remark', '$created_by', '$created_at', '$act_status', '$stage_no','$ip_address','$deviceID')";
        $history_sql = mysqli_query($con, $history_query);
        $lstinst_id = mysqli_insert_id($con);
        if ($history_sql) {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = "master/master_quality/quality_approval.php?quality_type=pending";
            $menuid = getMenuById($con, $url);
            $requestdetails = mysqli_query($con, "SELECT `quality` FROM `fin_policy_details` WHERE `id` = '" . $quality . "'");
            $requestrecord = mysqli_fetch_object($requestdetails);
            $quality_no = $requestrecord->quality;
            $stage_no = 0;
            $status = 0;
            $qry = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `id` = '$sessionid'");
            $fetch = mysqli_fetch_object($qry);
            $created_by = $fetch->fullname;
            $deptid = getdeptid($con, $sessionid);
            $employeeid = $history_sql['created_by'];
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            $req_no = '';
            $approval_date = date("Y-m-d H:i:s");
            $reciever = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $sessionid);
            $notificationmsg = "Quality number: " . $_POST['penalty_Type'] . " is Created  by :  " . $created_by . " and is pending for Approval in your side. "; //notification msg
            saveNotice($con, $lstinst_id, "Quality", $_POST['penalty_Type'], $url, $request_amount, $notificationmsg, $reciever, $sessionid, $approval_date);
            //===========Work Flow Notification============
            
            $module = "Master Data";
            $sub_module = "General";
            $sub_sub_module = "Quality";
            $sts_dtls = "INITIAL RAISE";
            $module_dtls ="master/master_quality/view_quality.php?id=$lstinst_id";
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id, $sub_sub_module, '');
            
            echo "<script>alert('Quality Details Added Successfully.')</script>";
            echo "<script>";
            echo "document.location='my_quality_type.php'";
            echo "</script>";
        }
    }
}

if (isset($_POST['upusrsbmt'])) // Update query
{
    $qualityId = $_GET['id'];
    $quality = mysqli_real_escape_string($con, $_POST['penalty_Type']); // Prevent SQL-Injection
    $min_amount = mysqli_real_escape_string($con, $_POST['min_amount']);
    $max_amount = mysqli_real_escape_string($con, $_POST['max_amount']);
    $fullname = mysqli_real_escape_string($con, $_POST['created_by']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $stage_no = 0;
    $status = 0;
    $created_on = date('Y-m-d H:i:s');
    $created_by = $_SESSION['ERP_SESS_ID'];
    $url = "master/master_quality/quality_approval.php?quality_type=pending";
    $menuid = getMenuById($con, $url);

    $query = "UPDATE `fin_quality_details` SET `quality`= '$quality', `min_amount`='$min_amount', `max_amount`='$max_amount', `created_by`='$created_by', `created_on`='$created_on', `description`='$description',`status`='$status',`stage_no`='$stage_no' WHERE `id` = $id ";
    $sql = mysqli_query($con, $query);
    if ($sql) {

        $hold_days = '0';
        $created_by = $_SESSION['ERP_SESS_ID'];
        $message = "Quality is Updated Successfully ";
        $remark = "Request Updated";
        $stage_no = '0';
        $hold_end_date = '0000-00-00';
        $act_status = '0';
        $created_at = date("Y-m-d H:i:s");
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $deviceID = md5($ipAddress . $userAgent);

        $history_query = "INSERT INTO `fin_quality_history_details`(`quality_id`, `message`, `hold_days`, `hold_end_date`, `remarks`, `created_by`, `created_on`, `check_status`, `stage_no`, `ip_address`, `device_id`) VALUES ('$qualityId', '$message', '$hold_days', '$hold_end_date', '$remark', '$created_by', '$created_at', '$act_status', '$stage_no','$ip_address','$deviceID')";
        $history_sql = mysqli_query($con, $history_query);

        if ($history_sql) {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = "master/master_quality/quality_approval.php?quality_type=pending";
            $menuid = getMenuById($con, $url);
            $stage_no = 0;
            $status = 0;
            $qry = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `id` = '$sessionid'");
            $fetch = mysqli_fetch_object($qry);
            $created_by = $fetch->fullname;
            $deptid = getdeptid($con, $sessionid);
            $employeeid = $history_sql['created_by'];
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            $req_no = '';
            $approval_date = date("Y-m-d H:i:s");
            $reciever = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $sessionid);
            $notificationmsg = "Quality No:" . $_POST['penalty_Type'] . " is Updated  by :  " . $created_by . " and is pending for Approval . "; //notification msg
            saveNotice($con, $qualityId, "Quality", $_POST['penalty_Type'], $url, $request_amount, $notificationmsg, $reciever, $sessionid, $approval_date);
            //===========Work Flow Notification============
            
            $module = "Master Data";
            $sub_module = "General";
            $sub_sub_module = "Quality";
            $sts_dtls = "Edit Data";
            $module_dtls ="master/master_quality/view_quality.php?id=$qualityId";
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id, $sub_sub_module, '');
            
            
            echo "<script>alert('Quality Details Updated Successfully.')</script>";
            echo "<script>";
            echo "document.location='my_quality_type.php'";
            echo "</script>";
        }
    }
}
?>
<style>
    .required::after {
        content: '*';
        color: red;
    }
</style>

<title><?php if (isset($_GET['id'])) {
            echo "Update Quality Details";
        } else {
            echo "Add Quality Details";
        } ?> : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                <div class="panel tabbed-panel panel-success">
                    <div class="clearfix panel-heading px-2">
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11">
                            <h4 class="text-center fw-bolder"><?php if (isset($_GET['id'])) {
                                                                    echo "Update Quality";
                                                                } else {
                                                                    echo "Add Quality";
                                                                } ?></h4>

                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <?php if (isset($msg)) {
                                    echo "<b style=color:#2e5f77;>" . $msg . "</b>";
                                    echo "<br>";
                                } ?>
                            </div>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 panel-title pull-right mt-1">
                            <div class="list_icon text-right">
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="row">
                            <!-- Body Starts Here -->
                            <?php if (isset($msg)) {
                                echo "<p style=color:#33D15B;>" . $msg . "</p>";
                            } ?>
                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="penalty_Type">Quality Type</label>
                                            <input type="text" class="form-control" name="penalty_Type" id="penalty_Type" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $row->quality;
                                                                                                                                    } ?>" placeholder="Quality Type" autocomplete="off">
                                            <div class="col-md-12" id="errorpenalty_Type" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="penalty_Typemsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="min_amount">Minimum Amount</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="number" class="form-control" name="min_amount" id="min_amount" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $row->min_amount;
                                                                                                                                    } ?>" placeholder="Minimum Amount" autocomplete="off">
                                            </div>
                                            <div class="col-md-12" id="errormin_amount" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="min_amountmsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="max_amount">Maximum Amount</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="number" class="form-control" name="max_amount" id="max_amount" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $row->max_amount;
                                                                                                                                    } ?>" placeholder="Maximum Amount" autocomplete="off">
                                            </div>
                                            <div class="col-md-12" id="errormax_amount" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="max_amountmsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="created_by">Created By</label>
                                            <input type="text" name="created_by" id="created_by" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    $prdby = $row->created_by;
                                                                                                                                    $slctpby = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$prdby'");
                                                                                                                                    $fetflnm = mysqli_fetch_object($slctpby);
                                                                                                                                    echo $fetflnm->fullname;
                                                                                                                                } else {
                                                                                                                                    echo  $_SESSION['ERP_SESS_FULLNAME'];
                                                                                                                                } ?>" autocomplete="off" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <input type="text" name="description" id="description" class="form-control" placeholder="Description" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                echo $row->description;
                                                                                                                                                            } ?>" autocomplete="off">
                                            <div class="col-md-12" id="errordescription" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 11px;" id="descriptionmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                    echo "upusrsbmt";
                                                                } else {
                                                                    echo "usrsbmt";
                                                                } ?>" id="<?php if (isset($_GET['id'])) {
                                                                                echo "upusrsbmt";
                                                                            } else {
                                                                                echo "usrsbmt";
                                                                            } ?>" value="<?php if (isset($_GET['id'])) {
                                                                                                echo "UPDATE";
                                                                                            } else {
                                                                                                echo "Submit";
                                                                                            } ?>" class="btn btn-success mr-2 mt-2" style="float:right;">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    // Form Validation
    $(document).ready(function() {
        $("input[type='text']").on("input", function() {
            $(this).css("border-color", "");
        });
        $("input[type='number']").on("input", function() {
            $(this).css("border-color", "");
        });

        $("#usrsbmt").click(function() {
            $("input[type='text']").css("border-color", "");
            $("input[type='number']").css("border-color", "");
            var penalty_Type = $("#penalty_Type").val();
            var min_amount = $("#min_amount").val();
            var max_amount = $("#max_amount").val();
            var description = $("#description").val();

            // Checking for Blank Fields.
            if (penalty_Type == '') {
                $("#penalty_Typemsg").html("! Select The Quality Type For Quality Master");
                $("#errorpenalty_Type").show().delay(6000).fadeOut();
                $('#penalty_Type').css("border", "1px solid #ec1313");
                $('#penalty_Type').focus();
                return false;
            } else if (min_amount == '') {
                $("#min_amountmsg").html("! Mention The Minimum Amount");
                $("#errormin_amount").show().delay(6000).fadeOut();
                $('#min_amount').css("border", "1px solid #ec1313");
                $('#min_amount').focus();
                return false;
            } else if (max_amount == '') {
                $("#max_amountmsg").html("! Mention The Maximum Amount");
                $("#errormax_amount").show().delay(6000).fadeOut();
                $('#max_amount').css("border", "1px solid #ec1313");
                $('#max_amount').focus();
                return false;
            } else if (description == '') {
                $("#descriptionmsg").html("!Provide The Description");
                $("#errordescription").show().delay(6000).fadeOut();
                $('#description').css("border", "1px solid #ec1313");
                $('#description').focus();
                return false;
            } else {
                return true;
            }
        });
    });
</script>