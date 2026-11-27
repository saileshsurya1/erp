<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');

if (isset($_POST['usrsbmt'])) // Add query
{
    $lawyer_name = mysqli_real_escape_string($con, $_POST['lawyer_name']);
    $lawyer_type = mysqli_real_escape_string($con, $_POST['lawyer_type']);
    $licence_no = mysqli_real_escape_string($con, $_POST['licence_no']);
    $phone_no = mysqli_real_escape_string($con, $_POST['phone_no']);
    $email_id = mysqli_real_escape_string($con, $_POST['email_id']);
    $bar_assoctn_addrss = mysqli_real_escape_string($con, $_POST['bar_assoctn_addrss']);
    $other_dtls = mysqli_real_escape_string($con, $_POST['other_dtls']);
    $bank_accnt_no = mysqli_real_escape_string($con, $_POST['bank_accnt_no']);
    $ifsc_code = mysqli_real_escape_string($con, $_POST['ifsc_code']);
    $bank_nm = mysqli_real_escape_string($con, $_POST['bank_nm']);

    $upload_dir = '../../legal/uploads/';
    $attach_files = [];

    if (isset($_FILES['passbk_attch']['name'])) {
        foreach ($_FILES['passbk_attch']['name'] as $i => $file_name) {
            if (!empty($file_name)) {
                $filename = basename($file_name);
                $target_file = $upload_dir . $filename;

                // Attempt to move the uploaded file
                if (move_uploaded_file($_FILES['passbk_attch']['tmp_name'][$i], $target_file)) {
                    $attach_files[] = $filename; // Store uploaded file name
                } else {
                    echo "File upload failed for file: $filename";
                }
            }
        }
    }
    // Convert file array to comma-separated string for database storage
    $passbk_attch = implode(',', $attach_files);
    $attacharray = 0;
    $passbk_attch = $_FILES['passbk_attch']['name'][$attacharray];
    $attacharray++;
    $created_on = date('Y-m-d H:i:s');
    $created_by = $_SESSION['ERP_SESS_ID'];
    $stage_no = 0;
    $status = 0;

    $query = "INSERT INTO `leg_create_lawyer`(`lawyer_name`, `lawyer_type`, `licence_no`, `phone_no`, `email_id`, `bar_assoctn_addrss`, `other_dtls`, `bank_accnt_no`, `ifsc_code`, `bank_nm`, `passbk_attch`, `created_by`, `created_on`, `status`, `stage_no`) VALUES ('$lawyer_name', '$lawyer_type', '$licence_no', '$phone_no', '$email_id', '$bar_assoctn_addrss', '$other_dtls', '$bank_accnt_no', '$ifsc_code', '$bank_nm', '$passbk_attch', '$created_by', '$created_on', '$status', '$stage_no')";
    $sql = mysqli_query($con, $query);
    $lawyerid = mysqli_insert_id($con);
    if ($sql) {

        $hold_days = '0';
        $created_by = $_SESSION['ERP_SESS_ID'];
        $message = "New Lawyer is Created Successfully. ";
        $remark = "Request Raised";
        $stage_no = '0';
        $hold_end_date = '0000-00-00';
        $act_status = '0';
        $created_at = date("Y-m-d H:i:s");
        $ip_address = $_SERVER['REMOTE_ADDR'];
        //$userAgent = $_SERVER['HTTP_USER_AGENT'];
        //$deviceID = md5($ip_address . $userAgent);

        $history_query = "INSERT INTO `leg_lawyer_history_dtls`(`crt_lawyr_id`, `message`, `hold_days`, `hold_end_date`, `remarks`, `created_by`, `created_on`, `check_status`, `stage_no`, `ip_address`) VALUES ('$lawyerid', '$message', '$hold_days', '$hold_end_date', '$remark', '$created_by', '$created_at', '$act_status', '$stage_no','$ip_address')";
        $history_sql = mysqli_query($con, $history_query);
        $lstinst_id = mysqli_insert_id($con);
        if ($history_sql) {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = "master/legal/create_lawyer/lawyer_apprvl.php?lawyr_type=pending";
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
            $notificationmsg = "Lawyer Name: " . $_POST['lawyer_name'] . " added by :  " . $created_by . " is pending for Approval in your side. "; //notification msg
            saveNotice($con, $lstinst_id, "Create Lawyer", $_POST['lawyer_name'], $url, $request_amount, $notificationmsg, $reciever, $sessionid, $approval_date);
            //===========Work Flow Notification============
            echo "<script>alert('Lawyer Details Added Successfully.')</script>";
            echo "<script>";
            echo "document.location='my_lawyer_lists.php'";
            echo "</script>";
        }
    }
}

if (isset($_POST['upusrsbmt'])) // Update query
{
    $lawyerId = $_GET['id'];
    $lawyer_name = mysqli_real_escape_string($con, $_POST['lawyer_name']); // Prevent SQL-Injection
    $lawyer_type = mysqli_real_escape_string($con, $_POST['lawyer_type']);
    $licence_no = mysqli_real_escape_string($con, $_POST['licence_no']);
    $phone_no = mysqli_real_escape_string($con, $_POST['phone_no']);
    $email_id = mysqli_real_escape_string($con, $_POST['email_id']);
    $bar_assoctn_addrss = mysqli_real_escape_string($con, $_POST['bar_assoctn_addrss']);
    $other_dtls = mysqli_real_escape_string($con, $_POST['other_dtls']);
    $bank_accnt_no = mysqli_real_escape_string($con, $_POST['bank_accnt_no']);
    $ifsc_code = mysqli_real_escape_string($con, $_POST['ifsc_code']);
    $bank_nm = mysqli_real_escape_string($con, $_POST['bank_nm']);
    $upload_dir = '../../legal/uploads/';
    $attach_files = [];

    if (isset($_FILES['passbk_attch']['name']) && !empty($_FILES['passbk_attch']['name'][0])) {
        foreach ($_FILES['passbk_attch']['name'] as $i => $file_name) {
            if (!empty($file_name)) {
                $filename = basename($file_name);
                $target_file = $upload_dir . $filename;

                // Attempt to move the uploaded file
                if (move_uploaded_file($_FILES['passbk_attch']['tmp_name'][$i], $target_file)) {
                    $attach_files[] = $filename; // Store uploaded file name
                } else {
                    echo "File upload failed for file: $filename";
                }
            }
        }
        // If multiple, store as comma-separated string
        $passbk_attch = implode(',', $attach_files);
    } else {
        // No new file → keep old one
        $passbk_attch = isset($_POST['passbk_attch_old']) ? $_POST['passbk_attch_old'] : '';
    }
    $stage_no = 0;
    $status = 0;
    $created_on = date('Y-m-d H:i:s');
    $created_by = $_SESSION['ERP_SESS_ID'];
    $query = "UPDATE `leg_create_lawyer` SET `lawyer_name`= '$lawyer_name',`lawyer_type`= '$lawyer_type', `licence_no`='$licence_no', `phone_no`='$phone_no', `email_id`='$email_id', `bar_assoctn_addrss`='$bar_assoctn_addrss', `other_dtls`='$other_dtls', `bank_accnt_no`='$bank_accnt_no', `ifsc_code`='$ifsc_code', `bank_nm`='$bank_nm', `passbk_attch`='$passbk_attch', `created_by`='$created_by', `created_on`='$created_on', `status`='$status', `stage_no`='$stage_no' WHERE `id` = $lawyerId ";
    $sql = mysqli_query($con, $query);
    if ($sql) {
        $hold_days = '0';
        $created_by = $_SESSION['ERP_SESS_ID'];
        $message = "Lawyer type is Updated Successfully. ";
        $remark = "Request Updated";
        $stage_no = '0';
        $hold_end_date = '0000-00-00';
        $act_status = '0';
        $created_at = date("Y-m-d H:i:s");
        $ip_address = $_SERVER['REMOTE_ADDR'];
        //$userAgent = $_SERVER['HTTP_USER_AGENT'];
        //$deviceID = md5($ip_address . $userAgent);
        $history_query = "INSERT INTO `leg_lawyer_history_dtls`(`crt_lawyr_id`, `message`, `hold_days`, `hold_end_date`, `remarks`, `created_by`, `created_on`, `check_status`, `stage_no`, `ip_address`) VALUES ('$lawyerId', '$message', '$hold_days', '$hold_end_date', '$remark', '$created_by', '$created_at', '$act_status', '$stage_no','$ip_address')";
        $history_sql = mysqli_query($con, $history_query);

        if ($sql && $history_sql) {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = "master/legal/create_lawyer/lawyer_apprvl.php?lawyr_type=pending";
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
            $notificationmsg = "Lawyer Name:" . $_POST['lawyer_name'] . " is Updated  by :  " . $created_by . " and is pending for Approval . "; //notification msg
            saveNotice($con, $lawyerId, "Create Lawyer", $_POST['lawyer_name'], $url, $request_amount, $notificationmsg, $reciever, $sessionid, $approval_date);
            //===========Work Flow Notification============
            echo "<script>alert('Create Lawyer Details Updated Successfully.')</script>";
            echo "<script>";
            echo "document.location='my_lawyer_lists.php'";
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
            echo "Update Lawyer Details";
        } else {
            echo "Add Lawyer Details";
        } ?> : Suryam Group</title>

<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT * FROM `leg_create_lawyer` WHERE `id`=" . $id);
    $row = mysqli_fetch_object($fetch);
}
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                <div class="panel tabbed-panel panel-success">
                    <div class="clearfix panel-heading px-2">
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11">
                            <h4 class="text-center fw-bolder"><?php if (isset($_GET['id'])) {
                                                                    echo "Update Lawyer";
                                                                } else {
                                                                    echo "Add Lawyer";
                                                                } ?></h4>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 panel-title pull-right mt-1">
                            <div class="list_icon text-right">
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lawyer_name" class="required">Lawyer Name:</label>
                                        <input type="text" class="form-control" name="lawyer_name" id="lawyer_name" value="<?php if (isset($_GET['id']) && isset($row->lawyer_name)) {
                                                                                                                                echo htmlspecialchars($row->lawyer_name);
                                                                                                                            } ?>" placeholder="Enter Lawyer Name" autocomplete="off">
                                        <div class="col-md-12" id="errorlawyer_name" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="lawyer_namemsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lawyer_type" class="required">Lawyer Type:</label>
                                        <select name="lawyer_type" id="lawyer_type" class="form-control select2">
                                            <option value="">-- Select Lawyer Type --</option>
                                            <?php
                                            $fetchemp = mysqli_query($con, "SELECT DISTINCT  f.id, f.lawyer_type FROM leg_lawyer_type as f");
                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                $selected = (isset($_GET['id']) && $fetchemprs->id == $row->lawyer_type) ? 'selected' : '';
                                                echo "<option value='" . $fetchemprs->id . "' $selected>" . $fetchemprs->lawyer_type . "</option>";
                                            } ?>
                                        </select>
                                        <div class="col-md-12" id="errorlawyer_type" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="lawyer_typemsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="licence_no" class="required">Licence Number:</label>
                                        <input type="text" class="form-control" name="licence_no" id="licence_no" value="<?php if (isset($_GET['id']) && isset($row->licence_no)) {
                                                                                                                                echo htmlspecialchars($row->licence_no);
                                                                                                                            } ?>" placeholder="Enter Licence Number" autocomplete="off">
                                        <div class="col-md-12" id="errorlicence_no" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="licence_nomsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="phone_no" class="required">Phone Number:</label>
                                        <input type="text" class="form-control" name="phone_no" id="phone_no" value="<?php if (isset($_GET['id']) && isset($row->phone_no)) {
                                                                                                                            echo htmlspecialchars($row->phone_no);
                                                                                                                        } ?>" placeholder="Enter Phone Number" autocomplete="off">
                                        <div class="col-md-12" id="errorphone_no" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="phone_nomsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="email_id" class="required">Email Id:</label>
                                        <input type="email" class="form-control" name="email_id" id="email_id" value="<?php if (isset($_GET['id']) && isset($row->email_id)) {
                                                                                                                            echo htmlspecialchars($row->email_id);
                                                                                                                        } ?>" placeholder="Enter Email Id" autocomplete="off">
                                        <div class="col-md-12" id="erroremail_id" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="email_idmsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="bank_accnt_no" class="required">Bank Account Number:</label>
                                        <input type="number" class="form-control" name="bank_accnt_no" id="bank_accnt_no" value="<?php if (isset($_GET['id']) && isset($row->bank_accnt_no)) {
                                                                                                                                        echo htmlspecialchars($row->bank_accnt_no);
                                                                                                                                    } ?>" placeholder="Enter Bank Account No" autocomplete="off">
                                        <div class="col-md-12" id="errorbank_accnt_no" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="bank_accnt_nomsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="ifsc_code" class="required">IFSC Code:</label>
                                        <input type="text" class="form-control" name="ifsc_code" id="ifsc_code" value="<?php if (isset($_GET['id']) && isset($row->ifsc_code)) {
                                                                                                                            echo htmlspecialchars($row->ifsc_code);
                                                                                                                        } ?>" placeholder="Enter IFSC Code" autocomplete="off">
                                        <div class="col-md-12" id="errorifsc_code" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="ifsc_codemsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="bank_nm" class="required">Bank Name:</label>
                                        <input type="text" class="form-control" name="bank_nm" id="bank_nm" value="<?php if (isset($_GET['id']) && isset($row->bank_nm)) {
                                                                                                                        echo htmlspecialchars($row->bank_nm);
                                                                                                                    } ?>" placeholder="Enter Bank Name" autocomplete="off">
                                        <div class="col-md-12" id="errorbank_nm" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="bank_nmmsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="bar_assoctn_addrss" class="required">Bar Association Address:</label>
                                        <textarea class="form-control" name="bar_assoctn_addrss" id="bar_assoctn_addrss" placeholder="Enter Bar Association Address" autocomplete="off"><?php if (isset($_GET['id']) && isset($row->bar_assoctn_addrss)) {
                                                                                                                                                                                            echo htmlspecialchars($row->bar_assoctn_addrss);
                                                                                                                                                                                        } ?></textarea>
                                        <div class="col-md-12" id="errorbar_assoctn_addrss" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="bar_assoctn_addrssmsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="other_dtls" class="required">Other Details:</label>
                                        <textarea class="form-control" name="other_dtls" id="other_dtls" placeholder="Enter Other Details" autocomplete="off"><?php if (isset($_GET['id']) && isset($row->other_dtls)) {
                                                                                                                                                                    echo htmlspecialchars($row->other_dtls);
                                                                                                                                                                } ?></textarea>
                                        <div class="col-md-12" id="errorother_dtls" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="other_dtlsmsg"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="passbk_attch" class="required">Passbook:</label>
                                        <?php if (isset($_GET['id']) && isset($row->passbk_attch) && !empty($row->passbk_attch)) {
                                            $filePath = '../../legal/uploads/' . $row->passbk_attch;
                                        ?>
                                            <a href="<?php echo htmlspecialchars($filePath); ?>" target="_blank" style="text-decoration: underline; color: blue;">
                                                <?php echo htmlspecialchars($row->passbk_attch); ?>
                                            </a>
                                            <input type="hidden" name="passbk_attch_old" id="passbk_attch_old" value="<?php echo htmlspecialchars($row->passbk_attch); ?>">
                                        <?php } ?>

                                        <input type="file" class="form-control" name="passbk_attch[]" id="passbk_attch" placeholder="Attach Passbook front page" autocomplete="off">

                                        <div class="col-md-12" id="errorpassbk_attch" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="passbk_attchmsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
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
                                                                                            } ?>" class="btn btn-success mr-2 mb-2" style="float:right;">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    // Form Validation
    $(document).ready(function() {
        $("#usrsbmt").click(function() {
            $("input[type='text']").on("input", function() {
                $(this).css("border-color", "");
            });
            $("input[type='email']").on("input", function() {
                $(this).css("border-color", "");
            });
            $("input[type='file']").on("input", function() {
                $(this).css("border-color", "");
            });
            $("input[type='number']").on("input", function() {
                $(this).css("border-color", "");
            });
            $("textarea").on("input", function() {
                $(this).css("border-color", "");
            });
            // Validate dropdown (select element)
            $("select").on("input", function() {
                if ($(this).val() === "") { // Assuming empty value is invalid
                    $(this).css("border-color", "red").css("background-color", "#ffdddd");
                    isValid = false;
                }
            });

            // Validate file inputs
            $("input[type='file']").on("input", function() {
                if (!$(this).val()) { // Check if no file is selected
                    $(this).css("border-color", "red").css("background-color", "#ffdddd");
                    isValid = false;
                }
            });
            var lawyer_name = $("#lawyer_name").val();
            var lawyer_type = $("#lawyer_type").val();
            var licence_no = $("#licence_no").val();
            var phone_no = $("#phone_no").val();
            var phoneRegex = /^\d{10}$/; // exactly 10 digits
            var email_id = $("#email_id").val();
            var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var bar_assoctn_addrss = $("#bar_assoctn_addrss").val();
            var other_dtls = $("#other_dtls").val();
            var bank_accnt_no = $("#bank_accnt_no").val();
            var accPattern = /^[0-9]{9,18}$/;
            var ifsc_code = $("#ifsc_code").val();
            var ifsc_regex = /^[A-Z]{4}0[A-Z0-9]{6}$/; // IFSC Code Pattern
            var bank_nm = $("#bank_nm").val();
            var passbk_attch = $("#passbk_attch").val();

            // Checking for Blank Fields.
            if (lawyer_name == '') {
                $("#lawyer_namemsg").html("! Select The Lawyer Name");
                $("#errorlawyer_name").show().delay(6000).fadeOut();
                $('#lawyer_name').css("border", "1px solid #ec1313");
                $('#lawyer_name').focus();
                return false;
            } else if (lawyer_type == '') {
                $("#lawyer_typemsg").html("! Select The Lawyer Type");
                $("#errorlawyer_type").show().delay(6000).fadeOut();
                $('#lawyer_type').css("border", "1px solid #ec1313");
                $('#lawyer_type').focus();
                return false;
            } else if (licence_no == '') {
                $("#licence_nomsg").html("! Mention The comments");
                $("#errorlicence_no").show().delay(6000).fadeOut();
                $('#licence_no').css("border", "1px solid #ec1313");
                $('#licence_no').focus();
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
            } else if (bank_accnt_no == '') {
                $("#bank_accnt_nomsg").html("!Select the Bank Account Number");
                $("#errorbank_accnt_no").show().delay(6000).fadeOut();
                $('#bank_accnt_no').css("border", "1px solid #ec1313");
                $('#bank_accnt_no').focus();
                return false;
            } else if (!accPattern.test(bank_accnt_no)) {
                $("#bank_accnt_nomsg").html("! Enter a valid Bank Account Number");
                $("#errorbank_accnt_no").show().delay(6000).fadeOut();
                $('#bank_accnt_no').css("border", "1px solid #ec1313");
                $('#bank_accnt_no').focus();
                return false;
            } else if (ifsc_code == '') {
                $("#ifsc_codemsg").html("!Select The IFSC Code");
                $("#errorifsc_code").show().delay(6000).fadeOut();
                $('#ifsc_code').css("border", "1px solid #ec1313");
                $('#ifsc_code').focus();
                return false;
            } else if (!ifsc_regex.test(ifsc_code)) {
                $("#ifsc_codemsg").html("! Invalid IFSC Code Format (e.g., ABCD0123456)");
                $("#errorifsc_code").show().delay(6000).fadeOut();
                $('#ifsc_code').css("border", "1px solid #ec1313");
                $('#ifsc_code').focus();
                return false;
            } else if (bank_nm == '') {
                $("#bank_nmmsg").html("! Mention Bank Name");
                $("#errorbank_nm").show().delay(6000).fadeOut();
                $('#bank_nm').css("border", "1px solid #ec1313");
                $('#bank_nm').focus();
                return false;
            } else if (bar_assoctn_addrss == '') {
                $("#bar_assoctn_addrssmsg").html("!Provide The Address of Bar Association");
                $("#errorbar_assoctn_addrss").show().delay(6000).fadeOut();
                $('#bar_assoctn_addrss').css("border", "1px solid #ec1313");
                $('#bar_assoctn_addrss').focus();
                return false;
            } else if (other_dtls == '') {
                $("#other_dtlsmsg").html("!Provide Other Details if any");
                $("#errorother_dtls").show().delay(6000).fadeOut();
                $('#other_dtls').css("border", "1px solid #ec1313");
                $('#other_dtls').focus();
                return false;
            } else if (passbk_attch == '') {
                $("#passbk_attchmsg").html("! Attach the Passbook");
                $("#errorpassbk_attch").show().delay(6000).fadeOut();
                $('#passbk_attch').css("border", "1px solid #ec1313");
                $('#passbk_attch').focus();
                return false;
            } else {
                return true;
            }
        });

        $("#upusrsbmt").click(function() {
            $("input[type='text']").on("input", function() {
                $(this).css("border-color", "");
            });
            $("input[type='email']").on("input", function() {
                $(this).css("border-color", "");
            });
            $("input[type='file']").on("input", function() {
                $(this).css("border-color", "");
            });
            $("input[type='number']").on("input", function() {
                $(this).css("border-color", "");
            });
            $("textarea").on("input", function() {
                $(this).css("border-color", "");
            });
            // Validate dropdown (select element)
            $("select").on("input", function() {
                if ($(this).val() === "") { // Assuming empty value is invalid
                    $(this).css("border-color", "red").css("background-color", "#ffdddd");
                    isValid = false;
                }
            });

            // Validate file inputs
            $("input[type='file']").on("input", function() {
                if (!$(this).val()) { // Check if no file is selected
                    $(this).css("border-color", "red").css("background-color", "#ffdddd");
                    isValid = false;
                }
            });
            var lawyer_name = $("#lawyer_name").val();
            var lawyer_type = $("#lawyer_type").val();
            var licence_no = $("#licence_no").val();
            var phone_no = $("#phone_no").val();
            var phoneRegex = /^\d{10}$/; // exactly 10 digits
            var email_id = $("#email_id").val();
            var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var bar_assoctn_addrss = $("#bar_assoctn_addrss").val();
            var other_dtls = $("#other_dtls").val();
            var bank_accnt_no = $("#bank_accnt_no").val();
            var accPattern = /^[0-9]{9,18}$/;
            var ifsc_code = $("#ifsc_code").val();
            var ifsc_regex = /^[A-Z]{4}0[A-Z0-9]{6}$/; // IFSC Code Pattern
            var bank_nm = $("#bank_nm").val();
            var passbk_attch_old = $("#passbk_attch_old").val();

            // Checking for Blank Fields.
            if (lawyer_name == '') {
                $("#lawyer_namemsg").html("! Select The Lawyer Name");
                $("#errorlawyer_name").show().delay(6000).fadeOut();
                $('#lawyer_name').css("border", "1px solid #ec1313");
                $('#lawyer_name').focus();
                return false;
            } else if (lawyer_type == '') {
                $("#lawyer_typemsg").html("! Select The Lawyer Type");
                $("#errorlawyer_type").show().delay(6000).fadeOut();
                $('#lawyer_type').css("border", "1px solid #ec1313");
                $('#lawyer_type').focus();
                return false;
            } else if (licence_no == '') {
                $("#licence_nomsg").html("! Mention The comments");
                $("#errorlicence_no").show().delay(6000).fadeOut();
                $('#licence_no').css("border", "1px solid #ec1313");
                $('#licence_no').focus();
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
            } else if (bank_accnt_no == '') {
                $("#bank_accnt_nomsg").html("!Select the Bank Account Number");
                $("#errorbank_accnt_no").show().delay(6000).fadeOut();
                $('#bank_accnt_no').css("border", "1px solid #ec1313");
                $('#bank_accnt_no').focus();
                return false;
            } else if (!accPattern.test(bank_accnt_no)) {
                $("#bank_accnt_nomsg").html("! Enter a valid Bank Account Number");
                $("#errorbank_accnt_no").show().delay(6000).fadeOut();
                $('#bank_accnt_no').css("border", "1px solid #ec1313");
                $('#bank_accnt_no').focus();
                return false;
            } else if (ifsc_code == '') {
                $("#ifsc_codemsg").html("!Select The IFSC Code");
                $("#errorifsc_code").show().delay(6000).fadeOut();
                $('#ifsc_code').css("border", "1px solid #ec1313");
                $('#ifsc_code').focus();
                return false;
            } else if (!ifsc_regex.test(ifsc_code)) {
                $("#ifsc_codemsg").html("! Invalid IFSC Code Format (e.g., ABCD0123456)");
                $("#errorifsc_code").show().delay(6000).fadeOut();
                $('#ifsc_code').css("border", "1px solid #ec1313");
                $('#ifsc_code').focus();
                return false;
            } else if (bank_nm == '') {
                $("#bank_nmmsg").html("! Mention Bank Name");
                $("#errorbank_nm").show().delay(6000).fadeOut();
                $('#bank_nm').css("border", "1px solid #ec1313");
                $('#bank_nm').focus();
                return false;
            } else if (bar_assoctn_addrss == '') {
                $("#bar_assoctn_addrssmsg").html("!Provide The Address of Bar Association");
                $("#errorbar_assoctn_addrss").show().delay(6000).fadeOut();
                $('#bar_assoctn_addrss').css("border", "1px solid #ec1313");
                $('#bar_assoctn_addrss').focus();
                return false;
            } else if (other_dtls == '') {
                $("#other_dtlsmsg").html("!Provide Other Details if any");
                $("#errorother_dtls").show().delay(6000).fadeOut();
                $('#other_dtls').css("border", "1px solid #ec1313");
                $('#other_dtls').focus();
                return false;
            } else if (passbk_attch_old == '') {
                $("#passbk_attch_oldmsg").html("! Attach the Passbook");
                $("#errorpassbk_attch_old").show().delay(6000).fadeOut();
                $('#passbk_attch_old').css("border", "1px solid #ec1313");
                $('#passbk_attch_old').focus();
                return false;
            } else {
                return true;
            }
        });
    });
</script>