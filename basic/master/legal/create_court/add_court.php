<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
if (isset($_POST['courtsbmt'])) // Add query
{
    $crt_court_type = mysqli_real_escape_string($con, $_POST['crt_court_type']);
    $court_name = mysqli_real_escape_string($con, $_POST['court_name']);
    $state = mysqli_real_escape_string($con, $_POST['state']);
    $district = mysqli_real_escape_string($con, $_POST['district']);
    $phone_no = mysqli_real_escape_string($con, $_POST['phone_no']);
    $email_id = mysqli_real_escape_string($con, $_POST['email_id']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $crt_dscrption = mysqli_real_escape_string($con, $_POST['crt_dscrption']);
    $created_by = $sessionid;
    $created_on = date('Y-m-d H:i:s');
    $stage_no = '0';
    $status = '0';
    $query = "INSERT INTO `leg_create_court`(`crt_court_type`, `court_name`, `state`, `district`, `phone_no`, `email_id`, `address`, `crt_dscrption`, `created_by`, `created_on`, `status`, `stage_no`) VALUES ('$crt_court_type', '$court_name', '$state', '$district', '$phone_no', '$email_id', '$address', '$crt_dscrption', '$created_by', '$created_on', '$status', '$stage_no')";
    $sql = mysqli_query($con, $query);
    $last_id = mysqli_insert_id($con);
    if ($sql) {
        $hold_days = '0';
        $hold_end_date = '0000-00-00';
        $created_by = $sessionid;
        $message = mysqli_real_escape_string($con, $_POST['crt_dscrption']);
        $remark = "Request Raised";
        $stage_no = '0';
        $act_status = '0';
        $created_at = date("Y-m-d H:i:s");
        $ip_address = $_SERVER['REMOTE_ADDR'];
        //$userAgent = $_SERVER['HTTP_USER_AGENT'];
        //$deviceID = md5($ip_address . $userAgent);

        $history_query = "INSERT INTO `leg_create_court_history_dtls`(`crt_court_id`, `message`, `hold_days`, `hold_end_date`, `remarks`, `created_by`, `created_on`, `check_status`, `stage_no`, `ip_address`) VALUES ('$last_id','$message', '$hold_days', '$hold_end_date', '$remark', '$created_by', '$created_at', '$act_status', '$stage_no','$ip_address')";
        $history_sql = mysqli_query($con, $history_query);

        if ($history_sql) {
            $url = "master/legal/create_court/approve_court_type.php?court_type=pending";
            $menuid = getMenuById($con, $url);
            $stage_no = '0';
            $status = '0';
            $project_id = '';
            $subproj_id = '';
            $reqamount = '';
            $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$sessionid'");
            $fetch = mysqli_fetch_object($qry);
            $created_by = $fetch->fullname;
            $empid = $_SESSION['ERP_SESS_ID'];
            $deptid = getdeptid($con, $empid);
            $req_no = '';
            $request_amount = '';
            $approval_date = date("Y-m-d H:i:s");
            $reciever = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $reqamount, $empid);
            $notificationmsg = "New Court: " . $_POST['court_name'] . " is Created by " . $created_by . " and is pending for Approval in your side. "; //notification msg
            saveNotice($con, $last_id, "Court", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);
            //=========Work Flow Notification============
            echo "<script>alert('Court Details Added Successfully.')</script>";
            echo "<script>";
            echo "document.location='my_court_type.php'";
            echo "</script>";
        }
    }
}
if (isset($_POST['upusrsbmt'])) // Update query
{
    $courtId = $_GET['id'];
    $crt_court_type = mysqli_real_escape_string($con, $_POST['crt_court_type']);
    $court_name = mysqli_real_escape_string($con, $_POST['court_name']);
    $state = mysqli_real_escape_string($con, $_POST['state']);
    $district = mysqli_real_escape_string($con, $_POST['district']);
    $phone_no = mysqli_real_escape_string($con, $_POST['phone_no']);
    $email_id = mysqli_real_escape_string($con, $_POST['email_id']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $crt_dscrption = mysqli_real_escape_string($con, $_POST['crt_dscrption']);
    $created_by = $sessionid;
    $created_on = date('Y-m-d H:i:s');
    $stage_no = '0';
    $status = '0';
    $query = "UPDATE `leg_create_court` SET `crt_court_type`= '$crt_court_type', `court_name`= '$court_name', `state`='$state', `district`= '$district', `phone_no`= '$phone_no', `email_id`= '$email_id', `address`= '$address', `crt_dscrption`= '$crt_dscrption', `created_by`= '$created_by', `created_on`= '$created_on', `status`= '$status',`stage_no`= '$stage_no' WHERE `id` = '$courtId' ";
    $sql = mysqli_query($con, $query);
    if ($sql) {
        $hold_days = '0';
        $created_by = $_SESSION['ERP_SESS_ID'];
        $message = mysqli_real_escape_string($con, $_POST['crt_dscrption']);
        $remark = "Request Updated";
        $stage_no = '0';
        $hold_end_date = '0000-00-00';
        $act_status = '0';
        $created_at = date("Y-m-d H:i:s");
        $ip_address = $_SERVER['REMOTE_ADDR'];
        //$userAgent = $_SERVER['HTTP_USER_AGENT'];
        //$deviceID = md5($ip_address . $userAgent);
        $history_query = "INSERT INTO `leg_create_court_history_dtls`(`crt_court_id`, `message`, `hold_days`, `hold_end_date`, `remarks`, `created_by`, `created_on`, `check_status`, `stage_no`, `ip_address`) VALUES ('$courtId', '$message', '$hold_days', '$hold_end_date', '$remark', '$created_by', '$created_at', '$act_status', '$stage_no','$ip_address')";
        $history_sql = mysqli_query($con, $history_query);

        if ($history_sql) {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = "master/legal/create_court/approve_court_type.php?court_type=pending";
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
            $notificationmsg = "Court named :" . $_POST['court_name'] . " is Updated  by :  " . $created_by . " and is pending for Approval . "; //notification msg
            saveNotice($con, $courtId, "court Type", $_POST['court_type'], $url, $request_amount, $notificationmsg, $reciever, $sessionid, $approval_date);
            //===========Work Flow Notification============
            echo "<script>alert('Court Details Updated Successfully.')</script>";
            echo "<script>";
            echo "document.location='my_court_type.php'";
            echo "</script>";
        }
    }
}
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT * FROM `leg_create_court` WHERE `id`=" . $id);
    $row = mysqli_fetch_object($fetch);
}
?>
<link href="<?php echo SITE_URL; ?>/basic/master/legal/css/legal.css" rel="stylesheet">
<title>
    <?php
    if (isset($_GET['id']) && !empty($_GET['id'])) {
        echo "Update Create Court Details";
    } else {
        echo "Add Create Court Details";
    }
    ?>
    : Suryam Group
</title>
<style>
    .required::after {
        content: '*';
        color: red;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                <div class="panel tabbed-panel panel-success">
                    <div class="clearfix panel-heading px-2">
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11">
                            <h4 class="text-center fw-bolder"><?php if (isset($_GET['id'])) {
                                                                    echo "Update Court";
                                                                } else {
                                                                    echo "Add Court";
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
                        <!-- Body Starts Here -->
                        <?php if (isset($msg)) {
                            echo "<p style=color:#33D15B;>" . $msg . "</p>";
                        } ?>
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <div class="form-row">
                                <div class="col-lg-12 ml-2 mt-2">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="crt_court_type" class="required">Court Type</label>
                                            <select name="crt_court_type" id="crt_court_type" class="form-control select2">
                                                <label for="crt_court_type" class="required">Court Type</label>
                                                <option value="">-- Select Court --</option>
                                                <?php
                                                $fetchemp = mysqli_query($con, "SELECT DISTINCT f.`id`, f.`court_type` FROM leg_court_type as f");
                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                    $selected = (isset($_GET['id']) && $fetchemprs->id == $row->crt_court_type) ? 'selected' : '';
                                                    echo "<option value='" . $fetchemprs->id . "' $selected>" . $fetchemprs->court_type . "</option>";
                                                } ?>
                                            </select>
                                            <div class="col-md-12" id="errorcourt_Type" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="court_Typemsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="court_name" class="required">Court Name</label>
                                            <input type="text" class="form-control" name="court_name" id="court_name" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $row->court_name;
                                                                                                                                } ?>" placeholder="Enter Court Name" autocomplete="off">
                                            <div class="col-md-12" id="errorcourt_name" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="court_namemsg"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="state" class="required">State</label>
                                            <select name="state" id="state" class="form-control select2" onchange="loadDistricts()">
                                                <option value="">-- Select State --</option>
                                                <?php
                                                $fetchemp = mysqli_query($con, "SELECT DISTINCT f.id, f.sname FROM prj_state AS f");
                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                    $selected = (isset($_GET['id']) && $fetchemprs->id == $row->state) ? 'selected' : '';
                                                    echo "<option value='" . $fetchemprs->id . "' $selected>" . $fetchemprs->sname . "</option>";
                                                }
                                                ?>
                                            </select>
                                            <div class="col-md-12" id="errorrstate" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="statemsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="district" class="required">District</label>
                                            <select name="district" id="district" class="form-control select2">
                                                <option value="">-- Select District --</option>
                                                <?php
                                                $fetchemp = mysqli_query($con, "SELECT DISTINCT id, distname FROM prj_district AS f");
                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                    $selected = (isset($_GET['id']) && $fetchemprs->id == $row->district) ? 'selected' : '';
                                                    echo "<option value='" . $fetchemprs->id . "' $selected>" . $fetchemprs->distname . "</option>";
                                                }
                                                ?>
                                            </select>
                                            <div class="col-md-12" id="errordistrict" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="districtmsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="phone_no" class="required">Phone No.</label>
                                            <input type="text" class="form-control" name="phone_no" id="phone_no" value="<?php if (isset($_GET['id'])) {
                                                                                                                                echo $row->phone_no;
                                                                                                                            } ?>" placeholder="Enter Phone Number" autocomplete="off">
                                            <div class="col-md-12" id="errorphone_no" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="phone_nomsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="email_id" class="required">Email Id</label>
                                            <input type="text" class="form-control" name="email_id" id="email_id" value="<?php if (isset($_GET['id'])) {
                                                                                                                                echo $row->email_id;
                                                                                                                            } ?>" placeholder="Enter Penalty Type" autocomplete="off">
                                            <div class="col-md-12" id="erroremail_id" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="email_idmsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="address" class="required">Address:</label>
                                            <textarea class="form-control" name="address" id="address" placeholder="Enter Address" autocomplete="off"><?php if (isset($_GET['id'])) {
                                                                                                                                                            echo $row->address;
                                                                                                                                                        } ?></textarea>
                                            <div class="col-md-12" id="erroraddrss" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="addrssmsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="crt_dscrption" class="required">Court Descriptions:</label>
                                            <textarea class="form-control" name="crt_dscrption" id="crt_dscrption" autocomplete="off"><?php if (isset($_GET['id'])) {
                                                                                                                                            echo $row->crt_dscrption;
                                                                                                                                        } ?></textarea>
                                            <div class="col-md-12" id="errorcrt_dscrption" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="crt_dscrptionmsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <input type="submit" name="<?php echo isset($_GET['id']) ? 'upusrsbmt' : 'courtsbmt'; ?>" id="<?php echo isset($_GET['id']) ? 'upusrsbmt' : 'courtsbmt'; ?>" value="<?php echo isset($_GET['id']) ? 'UPDATE' : 'Submit'; ?>" class="btn btn-success mb-2" style="float:right;">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#wrapper -->
<?php require_once('../../../new_footer.php'); ?>

<script>
    // Form Validation
    $(document).ready(function() {
        $("input[type='text']").on("input", function() {
            $(this).css("border-color", "");
        });

        $("textarea").on("input", function() {
            $(this).css("border-color", "");
        });


        $("input[type='email']").on("input", function() {
            $(this).css("border-color", "");
        });

        $("#courtsbmt").click(function() {
            $("input[type='text']").css("border-color", "");
            var crt_court_type = $("#crt_court_type").val();
            var court_name = $("#court_name").val();
            var state = $("#state").val();
            var district = $("#district").val();
            var phone_no = $("#phone_no").val();
            var phoneRegex = /^\d{10}$/; // exactly 10 digits
            var email_id = $("#email_id").val();
            var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var address = $("#address").val();
            var crt_dscrption = $("#crt_dscrption").val();
            var existing_prty = $("#existing_prty").val();
            var creditor_type = $("#creditor_type").val();
            var creditor_name = $("#creditor_name").val();

            // Checking for Blank Fields.
            if (crt_court_type == '') {
                $("#court_Typemsg").html("! Select The Court type");
                $("#errorcourt_Type").show().delay(6000).fadeOut();
                $('#crt_court_type').css("border", "1px solid #ec1313");
                $('#crt_court_type').focus();
                return false;
            } else if (court_name == '') {
                $("#court_namemsg").html("! Mention The Court Name");
                $("#errorcourt_name").show().delay(6000).fadeOut();
                $('#court_name').css("border", "1px solid #ec1313");
                $('#court_name').focus();
                return false;
            } else if (state == '') {
                $("#statemsg").html("! Mention The Responsible Person Name");
                $("#errorrstate").show().delay(6000).fadeOut();
                $('#state').css("border", "1px solid #ec1313");
                $('#state').focus();
                return false;
            } else if (district == '') {
                $("#districtmsg").html("! Mention The Company Name");
                $("#errordistrict").show().delay(6000).fadeOut();
                $('#district').css("border", "1px solid #ec1313");
                $('#district').focus();
                return false;
            } else if (phone_no == '') {
                $("#phone_nomsg").html("!Provide The Phone Number");
                $("#errorphone_no").show().delay(6000).fadeOut();
                $('#phone_no').css("border", "1px solid #ec1313");
                $('#phone_no').focus();
                return false;
            } else if (isNaN(phone_no)) {
                $("#phone_nomsg").html("!The Phone Number should be in digits only");
                $("#errorphone_no").show().delay(6000).fadeOut();
                $('#phone_no').css("border", "1px solid #ec1313");
                $('#phone_no').focus();
                return false;
            } else if (!phoneRegex.test(phone_no)) {
                $("#phone_nomsg").html("!The Phone Number must be exactly 10 digits.");
                $("#errorphone_no").show().delay(6000).fadeOut();
                $('#phone_no').css("border", "1px solid #ec1313");
                $('#phone_no').focus();
                return false;
            } else if (email_id == '') {
                $("#email_idmsg").html("! Mention The email");
                $("#erroremail_id").show().delay(6000).fadeOut();
                $('#email_id').css("border", "1px solid #ec1313");
                $('#email_id').focus();
                return false;
            } else if (!re.test(email_id)) {
                $("#email_idmsg").html("! invalid email id");
                $("#erroremail_id").show().delay(6000).fadeOut();
                $('#email_id').css("border", "1px solid #ec1313");
                $('#email_id').focus();
                return false;
            } else if (address === '' || /^[^a-zA-Z]*$/.test(address)) {
                $("#addrssmsg").html("!Provide a valid Address (not just numbers/special characters)");
                $("#erroraddrss").show().delay(6000).fadeOut();
                $('#address').css("border", "1px solid #ec1313");
                $('#address').focus();
                return false;
            } else if (crt_dscrption === '' || /^[^a-zA-Z]*$/.test(crt_dscrption)) {
                $("#crt_dscrptionmsg").html("!Provide a valid Court Description (not just numbers/special characters)");
                $("#errorcrt_dscrption").show().delay(6000).fadeOut();
                $('#crt_dscrption').css("border", "1px solid #ec1313");
                $('#crt_dscrption').focus();
                return false;
            } else if (existing_prty == '') {
                $("#existing_prtymsg").html("!Select if any Existing Court is there or not");
                $("#errorexisting_prty").show().delay(6000).fadeOut();
                $('#existing_prty').css("border", "1px solid #ec1313");
                $('#existing_prty').focus();
                return false;
            } else if (existing_prty === 'yes' && creditor_type == '') {
                $("#creditor_typemsg").html("!Select The Creditor Type");
                $("#errorcreditor_type").show().delay(6000).fadeOut();
                $('#creditor_type').css("border", "1px solid #ec1313");
                $('#creditor_type').focus();
                return false;
            } else if (existing_prty === 'yes' && creditor_type != '' && creditor_name == '') {
                $("#creditor_namemsg").html("! Mention Other Name");
                $("#errorcreditor_name").show().delay(6000).fadeOut();
                $('#creditor_name').css("border", "1px solid #ec1313");
                $('#creditor_name').focus();
                return false;
            } else {
                return true;
            }
        });
        $("#upusrsbmt").click(function() {
            $("input[type='text']").css("border-color", "");
            var crt_court_type = $("#crt_court_type").val();
            var court_name = $("#court_name").val();
            var state = $("#state").val();
            var district = $("#district").val();
            var phone_no = $("#phone_no").val();
            var phoneRegex = /^\d{10}$/; // exactly 10 digits
            var email_id = $("#email_id").val();
            var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var address = $("#address").val();
            var crt_dscrption = $("#crt_dscrption").val();
            var existing_prty = $("#existing_prty").val();
            var creditor_type = $("#creditor_type").val();
            var creditor_name = $("#creditor_name").val();

            // Checking for Blank Fields.
            if (crt_court_type == '') {
                $("#court_Typemsg").html("! Select The Court type");
                $("#errorcourt_Type").show().delay(6000).fadeOut();
                $('#crt_court_type').css("border", "1px solid #ec1313");
                $('#crt_court_type').focus();
                return false;
            } else if (court_name == '') {
                $("#court_namemsg").html("! Mention The Court Name");
                $("#errorcourt_name").show().delay(6000).fadeOut();
                $('#court_name').css("border", "1px solid #ec1313");
                $('#court_name').focus();
                return false;
            } else if (state == '') {
                $("#statemsg").html("! Mention The Responsible Person Name");
                $("#errorrstate").show().delay(6000).fadeOut();
                $('#state').css("border", "1px solid #ec1313");
                $('#state').focus();
                return false;
            } else if (district == '') {
                $("#districtmsg").html("! Mention The Company Name");
                $("#errordistrict").show().delay(6000).fadeOut();
                $('#district').css("border", "1px solid #ec1313");
                $('#district').focus();
                return false;
            } else if (phone_no == '') {
                $("#phone_nomsg").html("!Provide The Phone Number");
                $("#errorphone_no").show().delay(6000).fadeOut();
                $('#phone_no').css("border", "1px solid #ec1313");
                $('#phone_no').focus();
                return false;
            } else if (isNaN(phone_no)) {
                $("#phone_nomsg").html("!The Phone Number should be in digits only");
                $("#errorphone_no").show().delay(6000).fadeOut();
                $('#phone_no').css("border", "1px solid #ec1313");
                $('#phone_no').focus();
                return false;
            } else if (!phoneRegex.test(phone_no)) {
                $("#phone_nomsg").html("!The Phone Number must be exactly 10 digits.");
                $("#errorphone_no").show().delay(6000).fadeOut();
                $('#phone_no').css("border", "1px solid #ec1313");
                $('#phone_no').focus();
                return false;
            } else if (email_id == '') {
                $("#email_idmsg").html("! Mention The email");
                $("#erroremail_id").show().delay(6000).fadeOut();
                $('#email_id').css("border", "1px solid #ec1313");
                $('#email_id').focus();
                return false;
            } else if (!re.test(email_id)) {
                $("#email_idmsg").html("! invalid email id");
                $("#erroremail_id").show().delay(6000).fadeOut();
                $('#email_id').css("border", "1px solid #ec1313");
                $('#email_id').focus();
                return false;
            } else if (address === '' || /^[^a-zA-Z]*$/.test(address)) {
                $("#addrssmsg").html("!Provide a valid Address (not just numbers/special characters)");
                $("#erroraddrss").show().delay(6000).fadeOut();
                $('#address').css("border", "1px solid #ec1313");
                $('#address').focus();
                return false;
            } else if (crt_dscrption === '' || /^[^a-zA-Z]*$/.test(crt_dscrption)) {
                $("#crt_dscrptionmsg").html("!Provide a valid Court Description (not just numbers/special characters)");
                $("#errorcrt_dscrption").show().delay(6000).fadeOut();
                $('#crt_dscrption').css("border", "1px solid #ec1313");
                $('#crt_dscrption').focus();
                return false;
            } else if (existing_prty == '') {
                $("#existing_prtymsg").html("!Select if any Existing Court is there or not");
                $("#errorexisting_prty").show().delay(6000).fadeOut();
                $('#existing_prty').css("border", "1px solid #ec1313");
                $('#existing_prty').focus();
                return false;
            } else if (existing_prty === 'yes' && creditor_type == '') {
                $("#creditor_typemsg").html("!Select The Creditor Type");
                $("#errorcreditor_type").show().delay(6000).fadeOut();
                $('#creditor_type').css("border", "1px solid #ec1313");
                $('#creditor_type').focus();
                return false;
            } else if (existing_prty === 'yes' && creditor_type != '' && creditor_name == '') {
                $("#creditor_namemsg").html("! Mention Other Name");
                $("#errorcreditor_name").show().delay(6000).fadeOut();
                $('#creditor_name').css("border", "1px solid #ec1313");
                $('#creditor_name').focus();
                return false;
            } else {
                return true;
            }
        });
    });


    function loadDistricts() {
        var state = $('#state').val(); // Get selected state ID
        if (state !== '') {
            $.ajax({
                url: 'get_district_names.php',
                type: 'POST',
                data: {
                    state_id: state // Send state ID
                },
                success: function(response) {
                    console.log("Response from server: " + response);
                    $('#district').html(response); // Populate district dropdown
                },
                error: function(xhr, status, error) {
                    console.error('Error: ' + error);
                }
            });
        } else {
            $('#district').html("<option value=''>--- Select District ---</option>");
        }
    }
</script>