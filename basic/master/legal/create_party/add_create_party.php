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
if (isset($_POST['prtysbmt'])) // Add query
{
    $party_type = mysqli_real_escape_string($con, $_POST['party_type']);
    $party_name = mysqli_real_escape_string($con, $_POST['party_name']);
    $rspnsble_prsn = mysqli_real_escape_string($con, $_POST['rspnsble_prsn']);
    $gvtId_no = mysqli_real_escape_string($con, $_POST['gvtId_no']);
    $phone_no = mysqli_real_escape_string($con, $_POST['phone_no']);
    $prty_email_id = mysqli_real_escape_string($con, $_POST['prty_email_id']);
    $prty_addrss = mysqli_real_escape_string($con, $_POST['prty_addrss']);
    $prty_dscrption = mysqli_real_escape_string($con, $_POST['prty_dscrption']);
    $existing_prty = mysqli_real_escape_string($con, $_POST['existing_prty']);
    $creditor_type = mysqli_real_escape_string($con, $_POST['creditor_type']);
    $creditor_name = mysqli_real_escape_string($con, $_POST['creditor_name']);
    $created_by = $sessionid;
    $created_on = date('Y-m-d H:i:s');
    $stage_no = '0';
    $status = '0';
    $query = "INSERT INTO `leg_create_party`(`prty_type`, `party_name`, `rspnsble_prsn`, `gvtId_no`, `phone_no`, `prty_email_id`, `prty_addrss`, `prty_dscrption`, `existing_prty`, `creditor_type`, `creditor_name`, `created_by`, `created_on`, `status`, `stage_no`) VALUES ('$party_type', '$party_name', '$rspnsble_prsn', '$gvtId_no', '$phone_no', '$prty_email_id', '$prty_addrss', '$prty_dscrption', '$existing_prty', '$creditor_type', '$creditor_name', '$created_by', '$created_on', '$status', '$stage_no')";
    $sql = mysqli_query($con, $query);
    $last_id = mysqli_insert_id($con);
    if ($sql) {
        $hold_days = '0';
        $hold_end_date = '0000-00-00';
        $created_by = $sessionid;
        $message = mysqli_real_escape_string($con, $_POST['prty_dscrption']);
        $remark = "Request Raised";
        $stage_no = '0';
        $act_status = '0';
        $created_at = date("Y-m-d H:i:s");
        $ip_address = $_SERVER['REMOTE_ADDR'];
        //$userAgent = $_SERVER['HTTP_USER_AGENT'];
        //$deviceID = md5($ip_address . $userAgent);

        $history_query = "INSERT INTO `leg_create_party_history_dtls`(`crt_prty_id`, `message`, `hold_days`, `hold_end_date`, `remarks`, `created_by`, `created_on`, `check_status`, `stage_no`, `ip_address`) VALUES ('$last_id','$message', '$hold_days', '$hold_end_date', '$remark', '$created_by', '$created_at', '$act_status', '$stage_no','$ip_address')";
        $history_sql = mysqli_query($con, $history_query);

        if ($history_query) {
            $url = "master/legal/create_party/approve_party_type.php?create_type=pending";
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
            $notificationmsg = "New Party Name: " . $party_name . " is Created by " . $created_by . " and is pending for Approval in your side. "; //notification msg
            saveNotice($con, $last_id, "Party", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);
            //=========Work Flow Notification============
            echo "<script>alert('Party Details Added Successfully.')</script>";
            echo "<script>";
            echo "document.location='my_prty_type.php'";
            echo "</script>";
        }
    }
}
if (isset($_POST['upusrsbmt'])) // Add query
{
    $party_id = $_GET['id'];
    $party_type = mysqli_real_escape_string($con, $_POST['party_type']);
    $party_name = mysqli_real_escape_string($con, $_POST['party_name']);
    $rspnsble_prsn = mysqli_real_escape_string($con, $_POST['rspnsble_prsn']);
    $gvtId_no = mysqli_real_escape_string($con, $_POST['gvtId_no']);
    $phone_no = mysqli_real_escape_string($con, $_POST['phone_no']);
    $prty_email_id = mysqli_real_escape_string($con, $_POST['prty_email_id']);
    $prty_addrss = mysqli_real_escape_string($con, $_POST['prty_addrss']);
    $prty_dscrption = mysqli_real_escape_string($con, $_POST['prty_dscrption']);
    $existing_prty = mysqli_real_escape_string($con, $_POST['existing_prty']);
    $creditor_type = mysqli_real_escape_string($con, $_POST['creditor_type']);
    $creditor_name = mysqli_real_escape_string($con, $_POST['creditor_name']);
    $updated_by = $sessionid;
    $updated_on = date('Y-m-d H:i:s');
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $stage_no = mysqli_real_escape_string($con, $_POST['stage_no']);

    $query = "UPDATE `leg_create_party` SET `prty_type` = '$party_type', `party_name` = '$party_name', `rspnsble_prsn` = '$rspnsble_prsn', `gvtId_no` = '$gvtId_no', `phone_no` = '$phone_no', `prty_email_id` = '$prty_email_id', `prty_addrss` = '$prty_addrss', `prty_dscrption` = '$prty_dscrption', `existing_prty` = '$existing_prty', `creditor_type` = '$creditor_type', `creditor_name` = '$creditor_name', `created_by` = '$updated_by', `created_on` = '$updated_on', `status` = '$status', `stage_no` = '$stage_no' WHERE `id` = '$party_id'";
    $sql = mysqli_query($con, $query);
    if ($sql) {
        $hold_days = '0';
        $hold_end_date = '0000-00-00';
        $created_by = $sessionid;
        mysqli_real_escape_string($con, $_POST['prty_dscrption']);
        $remark = "Request Updated";
        $stage_no = '0';
        $act_status = '0';
        $created_at = date("Y-m-d H:i:s");
        $ip_address = $_SERVER['REMOTE_ADDR'];
        //$userAgent = $_SERVER['HTTP_USER_AGENT'];
        //$deviceID = md5($ip_address . $userAgent);

        $history_query = "INSERT INTO `leg_create_party_history_dtls`(`crt_prty_id`, `message`, `hold_days`, `hold_end_date`, `remarks`, `created_by`, `created_on`, `check_status`, `stage_no`, `ip_address`) VALUES ('$party_id','$message', '$hold_days', '$hold_end_date', '$remark', '$created_by', '$created_at', '$act_status', '$stage_no','$ip_address')";
        $history_sql = mysqli_query($con, $history_query);

        if ($history_query) {
            $url = "master/legal/create_party/approve_party_type.php?create_type=pending";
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
            $notificationmsg = "New Party Name: " . $party_name . " is Updated by " . $created_by . " and is pending for Approval in your side. "; //notification msg
            saveNotice($con, $party_id, "Party", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);
            //=========Work Flow Notification============
            echo "<script>alert('Party Details Updated Successfully.')</script>";
            echo "<script>";
            echo "document.location='my_prty_type.php'";
            echo "</script>";
        }
    }
}
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT * FROM `leg_create_party` WHERE `id`=" . $id);
    $row = mysqli_fetch_object($fetch);
}
?>
<link href="<?php echo SITE_URL; ?>/basic/master/legal/css/legal.css" rel="stylesheet">
<title>
    <?php
    if (isset($_GET['id']) && !empty($_GET['id'])) {
        echo "Update Create Party Details";
    } else {
        echo "Add Create Party Details";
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
                                                                    echo "Update Party";
                                                                } else {
                                                                    echo "Add Party";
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
                                            <label for="party_type" class="required">Party Type</label>
                                            <select name="party_type" id="party_type" class="form-control select2">
                                                <option value="">-- Select Party Type --</option>
                                                <?php
                                                $fetchemp = mysqli_query($con, "SELECT DISTINCT  f.id, f.party_type FROM leg_party_type as f");
                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                    $selected = (isset($_GET['id']) && $fetchemprs->id == $row->prty_type) ? 'selected' : '';
                                                    echo "<option value='" . $fetchemprs->id . "' $selected>" . $fetchemprs->party_type . "</option>";
                                                } ?>
                                            </select>
                                            <div class="col-md-12" id="errorparty_Type" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="party_Typemsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="party_name" class="required">Party Name</label>
                                            <input type="text" class="form-control" name="party_name" id="party_name" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $row->party_name;
                                                                                                                                } ?>" placeholder="Enter Party Name" autocomplete="off">
                                            <div class="col-md-12" id="errorparty_name" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="party_namemsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="rspnsble_prsn" class="required">Responsible Person</label>
                                            <input type="text" class="form-control" name="rspnsble_prsn" id="rspnsble_prsn" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $row->rspnsble_prsn;
                                                                                                                                    } ?>" placeholder="Enter Responsible Person" autocomplete="off">
                                            <div class="col-md-12" id="errorrspnsble_prsn" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="rspnsble_prsnmsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="gvtId_no" class="required">Govt. Id No.</label>
                                            <input type="text" class="form-control" name="gvtId_no" id="gvtId_no" value="<?php if (isset($_GET['id'])) {
                                                                                                                                echo $row->gvtId_no;
                                                                                                                            } ?>" placeholder="Enter Govt. Id No" autocomplete="off">
                                            <div class="col-md-12" id="errorgvtId_no" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="gvtId_nomsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="phone_no" class="required">Phone No.</label>
                                            <input type="number" class="form-control" name="phone_no" id="phone_no" value="<?php if (isset($_GET['id'])) {
                                                                                                                                echo $row->phone_no;
                                                                                                                            } ?>" placeholder="Enter Phone No" autocomplete="off">
                                            <div class="col-md-12" id="errorphone_no" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="phone_nomsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="prty_email_id" class="required">Email Id</label>
                                            <input type="text" class="form-control" name="prty_email_id" id="prty_email_id" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $row->prty_email_id;
                                                                                                                                    } ?>" placeholder="Enter Email Id" autocomplete="off">
                                            <div class="col-md-12" id="errorprty_email_id" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="prty_email_idmsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="prty_addrss" class="required">Address:</label>
                                            <textarea class="form-control" name="prty_addrss" id="prty_addrss" placeholder="Enter Address" autocomplete="off"><?php if (isset($_GET['id'])) {
                                                                                                                                                                    echo $row->prty_addrss;
                                                                                                                                                                } ?></textarea>
                                            <div class="col-md-12" id="errorprty_addrss" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="prty_addrssmsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="prty_dscrption" class="required">Party Descriptions:</label>
                                            <textarea class="form-control" name="prty_dscrption" id="prty_dscrption" placeholder="Enter Party Descriptions" autocomplete="off"><?php if (isset($_GET['id'])) {
                                                                                                                                                                                    echo $row->prty_dscrption;
                                                                                                                                                                                } ?></textarea>
                                            <div class="col-md-12" id="errorprty_dscrption" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="prty_dscrptionmsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <?php
                                // Fetch existing party, creditor type, and creditor name for update case
                                $existing_prty = '';
                                $creditor_type = '';
                                $creditor_name = '';

                                if (isset($_GET['id'])) {
                                    $id = $_GET['id']; // Assuming 'id' is passed for update
                                    $query = mysqli_query($con, "SELECT `existing_prty`, `creditor_type`, `creditor_name` FROM `leg_create_party` WHERE `id` = '$id'");
                                    if ($query && mysqli_num_rows($query) > 0) {
                                        $row = mysqli_fetch_assoc($query);
                                        $existing_prty = $row['existing_prty'];
                                        $creditor_type = $row['creditor_type'];
                                        $creditor_name = $row['creditor_name'];
                                    }
                                }
                                ?>

                                <div class="col-lg-12 ml-2">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mt-2">
                                        <div class="form-group">
                                            <label for="existing_prty" class="required">Existing Party or Not</label>
                                            <select name="existing_prty" id="existing_prty" onchange="show_party_forms()">
                                                <option value="">Select</option>
                                                <option value="yes" <?php if ($existing_prty == 'yes') {
                                                                        echo 'selected';
                                                                    } else {
                                                                        echo '';
                                                                    } ?>>Yes</option>
                                                <option value="no" <?php if ($existing_prty == 'no') {
                                                                        echo 'selected';
                                                                    } else {
                                                                        echo '';
                                                                    } ?>>No</option>
                                            </select>
                                            <div class="col-md-12" id="errorexisting_prty" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="existing_prtymsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="creditor_form" style="display:<?php if ($existing_prty == 'yes') {
                                                                                echo 'block';
                                                                            } else {
                                                                                echo 'none';
                                                                            } ?>;">
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="creditor_type" class="required">Creditor Type</label>
                                                <select class="form-control select2" name="creditor_type" id="creditor_type" onchange="fetchCreditorNames()">
                                                    <option value="">Select Creditor Type</option>
                                                    <?php
                                                    $plcqr = mysqli_query($con, "SELECT `id`, `subtypenm` FROM `fin_grouping_subtype` WHERE `undergrp`='Type' AND `grptypnm`='3' AND `status`='1' ORDER BY id");
                                                    while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                        if ($fthplc->id == $creditor_type) {
                                                            $selected = 'selected';
                                                        } else {
                                                            $selected = '';
                                                        }
                                                        echo "<option value='" . $fthplc->id . "' $selected>" . $fthplc->subtypenm . "</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="errorcreditor_type" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 11px;" id="creditor_typemsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="creditor_name" class="required">Creditor Name</label>
                                                <select class="form-control select2" name="creditor_name" id="creditor_name">
                                                    <option value="">Select Creditor Name</option>
                                                    <?php
                                                    if (!empty($creditor_type)) {
                                                        if ($creditor_type == '1') {
                                                            $query = "SELECT `id`, `supplier_name` FROM `prj_supplier` WHERE `status` = '1'";
                                                        } else if ($creditor_type == '2') {
                                                            $query = "SELECT `id`, `vendor_name` FROM `prj_vendor` WHERE `status` = '1'";
                                                        } else if ($creditor_type == '3') {
                                                            $query = "SELECT `id`, `transport_person` FROM `prj_transport` WHERE `status` = '1'";
                                                        } else {
                                                            $query = "SELECT `id`, `prmcontact` FROM `prj_creditor` WHERE `status` = '1'";
                                                        }
                                                        $result = mysqli_query($con, $query);

                                                        if (mysqli_num_rows($result) > 0) {
                                                            while ($row = mysqli_fetch_assoc($result)) {
                                                                if ($row['id'] == $creditor_name) {
                                                                    $selected = 'selected';
                                                                } else {
                                                                    $selected = '';
                                                                }
                                                                if ($creditor_type == '1') {
                                                                    echo "<option value='" . $row['id'] . "' $selected>" . $row['supplier_name'] . "</option>";
                                                                } else if ($creditor_type == '2') {
                                                                    echo "<option value='" . $row['id'] . "' $selected>" . $row['vendor_name'] . "</option>";
                                                                } else if ($creditor_type == '3') {
                                                                    echo "<option value='" . $row['id'] . "' $selected>" . $row['transport_person'] . "</option>";
                                                                } else {
                                                                    echo "<option value='" . $row['id'] . "' $selected>" . $row['prmcontact'] . "</option>";
                                                                }
                                                            }
                                                        } else {
                                                            echo "<option value=''>No creditor found</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="errorcreditor_name" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 11px;" id="creditor_namemsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <input type="submit" name="<?php echo isset($_GET['id']) ? 'upusrsbmt' : 'prtysbmt'; ?>" id="<?php echo isset($_GET['id']) ? 'upusrsbmt' : 'prtysbmt'; ?>" value="<?php echo isset($_GET['id']) ? 'UPDATE' : 'Submit'; ?>" class="btn btn-success mb-2" style="float:right;">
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
        $("select").on("input", function() {
            if ($(this).val() === "") {
                $(this).css("border-color", "red").css("background-color", "#ffdddd");
                isValid = false;
            }
        });
        $("#prtysbmt").click(function() {
            $("input[type='text']").css("border-color", "");
            var party_type = $("#party_type").val();
            var party_name = $("#party_name").val();
            var rspnsble_prsn = $("#rspnsble_prsn").val();
            var nameRegex = /^[A-Za-z\s]+$/; // Regular expression to allow only letters and spaces
            var gvtId_no = $("#gvtId_no").val();
            var validCharsPattern = /^[A-Za-z0-9,\/-]+$/;
            var phone_no = $("#phone_no").val();
            var phoneRegex = /^\d{10}$/; // exactly 10 digits
            var prty_email_id = $("#prty_email_id").val();
            var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var prty_addrss = $("#prty_addrss").val();
            var prty_dscrption = $("#prty_dscrption").val();
            var existing_prty = $("#existing_prty").val();
            var creditor_type = $("#creditor_type").val();
            var creditor_name = $("#creditor_name").val();

            // Checking for Blank Fields.
            if (party_type == '') {
                $("#party_Typemsg").html("! Select The Party type");
                $("#errorparty_Type").show().delay(6000).fadeOut();
                $('#party_type').css("border", "1px solid #ec1313");
                $('#party_type').focus();
                return false;
            } else if (party_name == '') {
                $("#party_namemsg").html("! Mention The Party Name");
                $("#errorparty_name").show().delay(6000).fadeOut();
                $('#party_name').css("border", "1px solid #ec1313");
                $('#party_name').focus();
                return false;
            } else if (rspnsble_prsn == '') {
                $("#rspnsble_prsnmsg").html("! Mention The Responsible Person Name");
                $("#errorrspnsble_prsn").show().delay(6000).fadeOut();
                $('#rspnsble_prsn').css("border", "1px solid #ec1313");
                $('#rspnsble_prsn').focus();
                return false;
            } else if (!nameRegex.test(rspnsble_prsn)) {
                $("#rspnsble_prsnmsg").html("! Responsible Person Name should contain only letters");
                $("#errorrspnsble_prsn").show().delay(6000).fadeOut();
                $('#rspnsble_prsn').css("border", "1px solid #ec1313");
                $('#rspnsble_prsn').focus();
                return false;
            } else if (gvtId_no == '') {
                $("#gvtId_nomsg").html("! Mention The Govt. Id No");
                $("#errorgvtId_no").show().delay(6000).fadeOut();
                $('#gvtId_no').css("border", "1px solid #ec1313");
                $('#gvtId_no').focus();
                return false;
            } else if (!validCharsPattern.test(gvtId_no)) {
                $("#gvtId_nomsg").html("! Only letters, numbers, spaces, commas, /, and - are allowed.");
                $("#errorgvtId_no").show().delay(6000).fadeOut();
                $('#gvtId_no').css("border", "1px solid #ec1313");
                $('#gvtId_no').focus();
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
            } else if (prty_email_id == '') {
                $("#prty_email_idmsg").html("! Mention The email");
                $("#errorprty_email_id").show().delay(6000).fadeOut();
                $('#prty_email_id').css("border", "1px solid #ec1313");
                $('#prty_email_id').focus();
                return false;
            } else if (!re.test(prty_email_id)) {
                $("#prty_email_idmsg").html("! invalid email id");
                $("#errorprty_email_id").show().delay(6000).fadeOut();
                $('#prty_email_id').css("border", "1px solid #ec1313");
                $('#prty_email_id').focus();
                return false;
            } else if (prty_addrss == '') {
                $("#prty_addrssmsg").html("!Provide The Address");
                $("#errorprty_addrss").show().delay(6000).fadeOut();
                $('#prty_addrss').css("border", "1px solid #ec1313");
                $('#prty_addrss').focus();
                return false;
            } else if (prty_dscrption == '') {
                $("#prty_dscrptionmsg").html("!Provide The Party Description");
                $("#errorprty_dscrption").show().delay(6000).fadeOut();
                $('#prty_dscrption').css("border", "1px solid #ec1313");
                $('#prty_dscrption').focus();
                return false;
            } else if (existing_prty == '') {
                $("#existing_prtymsg").html("!Select if any Existing Party is there or not");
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
            var party_type = $("#party_type").val();
            var party_name = $("#party_name").val();
            var rspnsble_prsn = $("#rspnsble_prsn").val();
            var gvtId_no = $("#gvtId_no").val();
            var validCharsPattern = /^[A-Za-z0-9,\/-]+$/;
            var phone_no = $("#phone_no").val();
            var phoneRegex = /^\d{10}$/; // exactly 10 digits
            var prty_email_id = $("#prty_email_id").val();
            var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var prty_addrss = $("#prty_addrss").val();
            var prty_dscrption = $("#prty_dscrption").val();
            var existing_prty = $("#existing_prty").val();
            var creditor_type = $("#creditor_type").val();
            var creditor_name = $("#creditor_name").val();

            // Checking for Blank Fields.
            if (party_type == '') {
                $("#party_Typemsg").html("! Select The Party type");
                $("#errorparty_Type").show().delay(6000).fadeOut();
                $('#party_type').css("border", "1px solid #ec1313");
                $('#party_type').focus();
                return false;
            } else if (party_name == '') {
                $("#party_namemsg").html("! Mention The Party Name");
                $("#errorparty_name").show().delay(6000).fadeOut();
                $('#party_name').css("border", "1px solid #ec1313");
                $('#party_name').focus();
                return false;
            } else if (rspnsble_prsn == '') {
                $("#rspnsble_prsnmsg").html("! Mention The Responsible Person Name");
                $("#errorrspnsble_prsn").show().delay(6000).fadeOut();
                $('#rspnsble_prsn').css("border", "1px solid #ec1313");
                $('#rspnsble_prsn').focus();
                return false;
            } else if (gvtId_no == '') {
                $("#gvtId_nomsg").html("! Mention The Govt. Id No");
                $("#errorgvtId_no").show().delay(6000).fadeOut();
                $('#gvtId_no').css("border", "1px solid #ec1313");
                $('#gvtId_no').focus();
                return false;
            } else if (!validCharsPattern.test(gvtId_no)) {
                $("#gvtId_nomsg").html("! Only letters, numbers, spaces, commas, /, and - are allowed.");
                $("#errorgvtId_no").show().delay(6000).fadeOut();
                $('#gvtId_no').css("border", "1px solid #ec1313");
                $('#gvtId_no').focus();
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
            } else if (prty_email_id == '') {
                $("#prty_email_idmsg").html("! Mention The email");
                $("#errorprty_email_id").show().delay(6000).fadeOut();
                $('#prty_email_id').css("border", "1px solid #ec1313");
                $('#prty_email_id').focus();
                return false;
            } else if (!re.test(prty_email_id)) {
                $("#prty_email_idmsg").html("! invalid email id");
                $("#errorprty_email_id").show().delay(6000).fadeOut();
                $('#prty_email_id').css("border", "1px solid #ec1313");
                $('#prty_email_id').focus();
                return false;
            } else if (prty_addrss == '') {
                $("#prty_addrssmsg").html("!Provide The Address");
                $("#errorprty_addrss").show().delay(6000).fadeOut();
                $('#prty_addrss').css("border", "1px solid #ec1313");
                $('#prty_addrss').focus();
                return false;
            } else if (prty_dscrption == '') {
                $("#prty_dscrptionmsg").html("!Provide The Party Description");
                $("#errorprty_dscrption").show().delay(6000).fadeOut();
                $('#prty_dscrption').css("border", "1px solid #ec1313");
                $('#prty_dscrption').focus();
                return false;
            } else if (existing_prty == '') {
                $("#existing_prtymsg").html("!Select if any Existing Party is there or not");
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

    function show_party_forms() {
        var selectedValue = document.getElementById("existing_prty").value;
        document.getElementById("creditor_form").style.display = "none";

        if (selectedValue === "yes") {
            document.getElementById("creditor_form").style.display = "block";
        } else if (selectedValue === "no") {
            document.getElementById("creditor_form").style.display = "none";
        }
    }

    function fetchCreditorNames() {
        var creditor_type = $('#creditor_type').val(); // Get selected creditor type
        var creditor_id = $('input[name="crdtr_id"]').val(); // Get current creditor id if available

        if (creditor_type != '') {
            $.ajax({
                url: 'get_creditor_names.php',
                type: 'POST',
                data: {
                    chknme: creditor_type,
                    creditor_id: creditor_id
                },
                success: function(response) {
                    $('#creditor_name').html(response); // Populate creditor names in dropdown
                },
                error: function(xhr, status, error) {
                    console.error('Error: ' + error);
                }
            });
        } else {
            $('#creditor_name').html("<option value=''>---Select---</option>"); // Clear creditor name dropdown if no creditor type selected
        }
    }
</script>