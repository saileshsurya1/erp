<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');

if (isset($_POST['usrsbmt'])) // Add query
{
    $cs_no = mysqli_real_escape_string($con, $_POST['cs_no']); // Prevent SQL-Injection
    $party_nm = mysqli_real_escape_string($con, $_POST['party_nm']);
    $remark = mysqli_real_escape_string($con, $_POST['remark']);
    $created_on = date('Y-m-d H:i:s');
    $created_by = $_SESSION['ERP_SESS_ID'];
    $stage_no = 0;
    $status = 0;

    $query = "INSERT INTO `leg_crt_witness`(`cs_no`, `party_nm`, `remark`, `created_by`, `created_on`, `status`, `stage_no`) VALUES ('$cs_no', '$party_nm', '$remark', '$created_by', '$created_on', '$status', '$stage_no')";
    $wtnssdtls = mysqli_query($con, $query);
    $crt_wtnssId = mysqli_insert_id($con);
    if ($wtnssdtls) {
        $wtnss_types = $_POST['wtnss_type'];
        $wtnss_names = $_POST['wtnss_name'];
        $wtnss_ph_nos = $_POST['wtnss_ph_no'];
        $wtnss_email_ids = $_POST['wtnss_email_id'];
        $wtnss_addrsses = $_POST['wtnss_addrss'];
        $attachments = $_FILES['attachment'];
        $status = 0;
        $upload_dir = '../../legal/wtnss_uploads/';

        for ($i = 0; $i < count($wtnss_types); $i++) {
            $wtnss_type = mysqli_real_escape_string($con, $wtnss_types[$i]);
            $wtnss_name = mysqli_real_escape_string($con, $wtnss_names[$i]);
            $wtnss_ph_no = mysqli_real_escape_string($con, $wtnss_ph_nos[$i]);
            $wtnss_email_id = mysqli_real_escape_string($con, $wtnss_email_ids[$i]);
            $wtnss_addrss = mysqli_real_escape_string($con, $wtnss_addrsses[$i]);
            $attachment_file = '';

            if (isset($attachments['name'][$i]) && !empty($attachments['name'][$i])) {
                $filename = basename($attachments['name'][$i]);
                $target_file = $upload_dir . $filename;

                if (move_uploaded_file($attachments['tmp_name'][$i], $target_file)) {
                    $attachment_file = $filename;
                }
            }
            $query = "INSERT INTO `leg_crt_witness_dtls`(`wtnss_dtls_id`, `wtnss_type`, `wtnss_name`, `wtnss_ph_no`, `wtnss_email_id`, `wtnss_addrss`, `attachment`, `created_by`, `created_on`, `status`) VALUES ('$crt_wtnssId', '$wtnss_type', '$wtnss_name', '$wtnss_ph_no', '$wtnss_email_id', '$wtnss_addrss', '$attachment_file', '$created_by', '$created_on', '$status')";
            $wtnss = mysqli_query($con, $query);
        }

        if ($wtnssdtls && $wtnss) {
            $hold_days = '0';
            $created_by = $_SESSION['ERP_SESS_ID'];
            $message = mysqli_real_escape_string($con, $_POST['remark']);
            $remark = "Request Raised";
            $stage_no = '0';
            $hold_end_date = '0000-00-00';
            $act_status = '0';
            $created_at = date("Y-m-d H:i:s");
            $ip_address = $_SERVER['REMOTE_ADDR'];
            //$userAgent = $_SERVER['HTTP_USER_AGENT'];
            //$deviceID = md5($ip_address . $userAgent);

            $history_query = "INSERT INTO `leg_crt_wtnss_history_dtls`(`crt_wtnss_id`, `message`, `hold_days`, `hold_end_date`, `remarks`, `created_by`, `created_on`, `check_status`, `stage_no`, `ip_address`) VALUES ('$crt_wtnssId', '$message', '$hold_days', '$hold_end_date', '$remark', '$created_by', '$created_at', '$act_status', '$stage_no','$ip_address')";
            $history_sql = mysqli_query($con, $history_query);
            $lstinst_id = mysqli_insert_id($con);
            if ($history_sql) {
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $url = "master/legal/create_witness/wtnss_apprvl.php?wtness_type=pending";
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
                $notificationmsg = "Witness Name: " . $wtnss_name . " is Added by :  " . $created_by . " and is pending for Approval in your side. "; //notification msg
                saveNotice($con, $crt_wtnssId, "Witness Type", $_POST['wtnss_type'], $url, $request_amount, $notificationmsg, $reciever, $sessionid, $approval_date);
                //===========Work Flow Notification============
                echo "<script>alert('Witness Details Added Successfully.')</script>";
                echo "<script>";
                echo "document.location='my_wtnss_lists.php'";
                echo "</script>";
            }
        }
    }
}

?>
<style>
    .required::after {
        content: '*';
        color: red;
    }

    .error-border {
        border: 1px solid red !important;
    }

    .error-text {
        color: red;
        font-size: 11px;
    }
</style>

<title><?php if (isset($_GET['id'])) {
            echo "Update Witness Details";
        } else {
            echo "Add Witness Details";
        } ?> : Suryam Group</title>

<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT x.*, y.* FROM `leg_crt_witness` x, `leg_crt_witness_dtls` y WHERE x.`id`=" . $id);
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
                                                                    echo "Update Witness";
                                                                } else {
                                                                    echo "Add Witness";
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
                                <div class="form-row">
                                    <div class="col-lg-12">
                                        <h5 class="fw-bolder border-bottom">Case Details:</h5>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_no" class="required">Case No:</label>
                                                <select name="cs_no" id="cs_no" class="form-control select2" onchange="loadCaseDtls()">
                                                    <?php
                                                    echo '<option value="">---Select Case No---</option>';
                                                    if (isset($_GET['id']) && isset($row->cs_no) && $row->cs_no != 0) {
                                                        $getbc = mysqli_query($con, "SELECT `id`, `case_no` FROM `leg_create_case_dtl` WHERE `approve_status` = '1' AND `id`='$row->cs_no' DESC");
                                                        if (mysqli_num_rows($getbc) > 0) {
                                                            $fthbc = mysqli_fetch_object($getbc);
                                                            echo '<option value="' . $fthbc->id . '" selected>' . $fthbc->case_no . '</option>';
                                                        }
                                                    }
                                                    $sqlforg = mysqli_query($con, "SELECT `id`, `case_no` FROM `leg_create_case_dtl` WHERE `approve_status` = '1' ORDER BY `id` DESC");
                                                    if (mysqli_num_rows($sqlforg) == 0) {
                                                        echo '<option value="">No Cases Available</option>';
                                                    } else {
                                                        while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                            echo "<option value='{$fthorg->id}'>" . $fthorg->case_no . "</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="errorcs_no" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="cs_nomsg"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_id">Case Id:</label>
                                                <select name="cs_id" id="cs_id" class="form-control select2" disabled>
                                                    <option value="">-- Select Case Id --</option>
                                                    <?php
                                                    $fetchemp = mysqli_query($con, "SELECT DISTINCT id, case_id FROM leg_create_case_dtl WHERE `approve_status` = '1' AND case_id IS NOT NULL AND case_id != ''");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                        $caseId = htmlspecialchars($fetchemprs->case_id);
                                                        $selected = (isset($_GET['id']) && $fetchemprs->id == $row->cs_id) ? 'selected' : '';
                                                        echo "<option value='" . htmlspecialchars($fetchemprs->id) . "' $selected>$caseId</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="errorcase_id" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="case_idmsg"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_type">Case Type:</label>
                                                <select name="cs_type" id="cs_type" class="form-control select2" disabled>
                                                    <option value="">-- Select Case Type --</option>
                                                    <?php
                                                    $query = "SELECT DISTINCT f.case_typ_id AS cstype, m.id, m.case_type FROM leg_create_case_dtl AS f INNER JOIN leg_case_type AS m ON f.case_typ_id = m.id WHERE f.approve_status = '1'";
                                                    $fetchemp = mysqli_query($con, $query);
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                        $selected = (isset($_GET['id']) && $row->case_typ_id == $fetchemprs->cstype) ? 'selected' : '';
                                                        echo "<option value='" . htmlspecialchars($fetchemprs->cstype) . "' $selected>" . htmlspecialchars($fetchemprs->case_type) . "</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="errorcs_type" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="cs_typemsg"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_state">State:</label>
                                                <select name="cs_state" id="cs_state" class="form-control select2" disabled>
                                                    <option value="">-- Select State --</option>
                                                    <?php
                                                    $fetchemp = mysqli_query($con, "SELECT DISTINCT f.state_id AS stateid, m.id, m.sname FROM leg_create_case_dtl as f INNER JOIN prj_state AS m ON f.state_id = m.id WHERE f.approve_status = '1'");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                        $selected = (isset($_GET['id']) && $_GET['id'] == $fetchemprs->stateid) ? 'selected' : '';
                                                        echo "<option value='" . htmlspecialchars($fetchemprs->stateid) . "' $selected>" . htmlspecialchars($fetchemprs->sname) . "</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="errorcs_state" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="cs_statemsg"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_court">Court:</label>
                                                <select name="cs_court" id="cs_court" class="form-control select2" disabled>
                                                    <option value="">-- Select Court --</option>
                                                </select>
                                                <div class="col-md-12" id="errorcs_court" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="cs_courtmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_regstrtn_date">Registration Date:</label>
                                                <select name="cs_regstrtn_date" id="cs_regstrtn_date" class="form-control select2" disabled>
                                                    <option value="">-- Select Registration Date --</option>
                                                    <?php
                                                    $fetchemp = mysqli_query($con, "SELECT DISTINCT f.cs_regstrtn_date FROM leg_crt_witness as f");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                        $selected = (isset($_GET['id']) && $row->cs_regstrtn_date == $fetchemprs->cs_regstrtn_date) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo htmlspecialchars($fetchemprs->cs_regstrtn_date); ?>" <?php echo $selected; ?>>
                                                            <?php echo htmlspecialchars($fetchemprs->cs_regstrtn_date); ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <div class="col-md-12" id="errorcs_regstrtn_date" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="cs_regstrtn_datemsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="col-lg-12">
                                        <h5 class="fw-bolder border-bottom">Party Details:</h5>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="party_nm" class="required">Party Name:</label>
                                                <select name="party_nm" id="party_nm" class="form-control select2" onchange="loadPartyDtls()">
                                                    <option value="">-- Select Party Name --</option>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        if ($row->party_nm != 0) {
                                                            $getbc = mysqli_query($con, "SELECT `id`, `party_name` FROM `leg_create_party` WHERE `status` = '1' AND `id`='$row->party_nm' ORDER BY `id` DESC");
                                                            $fthbc = mysqli_fetch_object($getbc);
                                                            echo '<option value="' . $fthbc->id . '">' . $fthbc->party_name . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                    <?php
                                                    $sqlforg = mysqli_query($con, "SELECT `id`, `party_name` FROM `leg_create_party` WHERE `status` = '1' ORDER BY `id` DESC");
                                                    while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                        echo "<option value='$fthorg->id'>" . $fthorg->party_name . "</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="errorparty_nm" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="party_nmmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="prty_type">Party Type:</label>
                                                <select name="prty_type" id="prty_type" class="form-control select2" disabled>
                                                    <option value="">-- Select Party Type --</option>
                                                    <?php
                                                    $fetchemp = mysqli_query($con, "SELECT DISTINCT f.prty_type FROM leg_crt_witness as f");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                        $selected = (isset($_GET['id']) && $row->prty_type == $fetchemprs->prty_type) ? 'selected' : '';
                                                    ?>
                                                    <?php } ?>
                                                </select>
                                                <div class="col-md-12" id="errorprty_type" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="prty_typemsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="prty_rspnsble_prsn">Responsible Person:</label>
                                                <select name="prty_rspnsble_prsn" id="prty_rspnsble_prsn" class="form-control select2" disabled>
                                                    <option value="">-- Select Responsible Person --</option>
                                                    <?php
                                                    $fetchemp = mysqli_query($con, "SELECT DISTINCT f.prty_rspnsble_prsn FROM leg_crt_witness as f");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                        $selected = (isset($_GET['id']) && $row->prty_rspnsble_prsn == $fetchemprs->prty_rspnsble_prsn) ? 'selected' : '';
                                                    ?>
                                                    <?php } ?>
                                                </select>
                                                <div class="col-md-12" id="errorprty_rspnsble_prsn" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="prty_rspnsble_prsnmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="prty_ph_no">Phone Number:</label>
                                                <select name="prty_ph_no" id="prty_ph_no" class="form-control select2" disabled>
                                                    <option value="">-- Select Phone Number --</option>
                                                    <?php
                                                    $fetchemp = mysqli_query($con, "SELECT DISTINCT f.prty_ph_no FROM leg_crt_witness as f");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                        $selected = (isset($_GET['id']) && $row->prty_ph_no == $fetchemprs->prty_ph_no) ? 'selected' : '';
                                                    ?>
                                                    <?php } ?>
                                                </select>
                                                <div class="col-md-12" id="errorprty_ph_no" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="prty_ph_nomsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="prty_email_id">Email Id:</label>
                                                <select name="prty_email_id" id="prty_email_id" class="form-control select2" disabled>
                                                    <option value="">-- Select Email Id --</option>
                                                    <?php
                                                    $fetchemp = mysqli_query($con, "SELECT DISTINCT f.prty_email_id FROM leg_crt_witness as f");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                        $selected = (isset($_GET['id']) && $row->prty_email_id == $fetchemprs->prty_email_id) ? 'selected' : '';
                                                    ?>
                                                    <?php } ?>
                                                </select>
                                                <div class="col-md-12" id="errorprty_email_id" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="prty_email_idmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="prty_addrss">Address:</label>
                                                <textarea class="form-control" name="prty_addrss" id="prty_addrss" placeholder="Enter Witness Address" autocomplete="off" readonly></textarea>
                                                <div class="col-md-12" id="errorprty_addrss" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="prty_addrssmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="col-lg-12 id=" hdslct">
                                        <h5 class="fw-bolder border-bottom">Witness Details:</h5>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="wtnss_type" class="required">Witness Type:</label>
                                                <select name="wtnss_type[]" id="wtnss_type" class="form-control select2 wtnss_type">
                                                    <option value="">-- Select Witness Type --</option>
                                                    <?php
                                                    $fetchemp = mysqli_query($con, "SELECT DISTINCT  f.id, f.witness_type FROM leg_witness_type as f");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                        $selected = (isset($_GET['id']) && $fetchemprs->id == $row->wtnss_type) ? 'selected' : '';
                                                        echo "<option value='" . $fetchemprs->id . "' $selected>" . $fetchemprs->witness_type . "</option>";
                                                    } ?>
                                                </select>
                                                <div class="col-md-12" id="errorwtnss_type" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="wtnss_typemsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="wtnss_name" class="required">Witness Name:</label>
                                                <input type="text" class="form-control" name="wtnss_name[]" id="wtnss_name" value="" placeholder="Enter Witness Name" autocomplete="off">
                                                <div class="col-md-12" id="errorwtnss_name" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="wtnss_namemsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="wtnss_ph_no" class="required">Witness Phone No:</label>
                                                <input type="text" class="form-control" name="wtnss_ph_no[]" id="wtnss_ph_no" value="" placeholder="Enter Witness Phone Number" autocomplete="off">
                                                <div class="col-md-12" id="errorwtnss_ph_no" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="wtnss_ph_nomsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="wtnss_email_id" class="required">Witness Email Id:</label>
                                                <input type="email" class="form-control" name="wtnss_email_id[]" id="wtnss_email_id" value="" placeholder="Enter Witness Email Id" autocomplete="off">
                                                <div class="col-md-12" id="errorwtnss_email_id" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="wtnss_email_idmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="wtnss_addrss" class="required">Witness Address:</label>
                                                <textarea class="form-control" name="wtnss_addrss[]" id="wtnss_addrss" placeholder="Enter Witness Address" autocomplete="off"></textarea>
                                                <div class="col-md-12" id="errorwtnss_addrss" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="wtnss_addrssmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="attachment" class="required">Attachment:</label>
                                                <?php if (isset($_GET['id']) && isset($row->attachment) && !empty($row->attachment)) {
                                                    $filePath = '../../legal/wtnss_uploads/' . $row->attachment;
                                                ?>

                                                    <a href="<?php echo htmlspecialchars($filePath); ?>" target="_blank" style="text-decoration: underline; color: blue;">
                                                        <?php echo htmlspecialchars($row->attachment); ?>
                                                    </a>

                                                <?php } ?>
                                                <input type="file" class="form-control" name="attachment[]" id="attachment" placeholder="Attach Passbook front page" autocomplete="off">
                                                <div class="col-md-12" id="errorattachment" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="attachmentmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 mt-4">
                                            <a href="javascript:void(0)" class="btn btn-primary Addwtnssdtls">+</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style=" margin-top: 15px;">
                                        <div class="col-lg-10 col-md-10 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="remark" class="required">Remark:</label>
                                                <textarea class="form-control" name="remark" id="remark"></textarea>
                                            </div>
                                            <div class="col-md-12" id="errorremark" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="remarkmsg"></span>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" style="padding-top: 34px;">
                                            <input type="submit" name="<?php echo "usrsbmt"; ?>" id="<?php echo "usrsbmt"; ?>" value="<?php echo "Submit"; ?>" class="btn btn-success" style="float:right;margin-right: 20px;margin-bottom: 8px;">
                                        </div>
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
            var cs_no = $("#cs_no").val();
            var party_nm = $("#party_nm").val();
            var wtnss_name = $("#wtnss_name").val().trim();
            var wtnss_type = $("#wtnss_type").val();
            var wtnss_ph_no = $("#wtnss_ph_no").val();
            var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var wtnss_email_id = $("#wtnss_email_id").val();
            var attachment = $("#attachment").val();
            var wtnss_addrss = $("#wtnss_addrss").val().trim();
            var remark = $("#remark").val().trim();
            var hasLetters = /[a-zA-Z]/;
            var nameRegex = /^[A-Za-z\s]+$/;
            var phoneRegex = /^\d{10}$/;

            // Checking for Blank Fields.
            if (cs_no == '') {
                $("#cs_nomsg").html("! Select Case Number");
                $("#errorcs_no").show().delay(6000).fadeOut();
                $('#cs_no').css("border", "1px solid #ec1313");
                $('#cs_no').focus();
                return false;
            } else if (party_nm == '') {
                $("#party_nmmsg").html("!Select Party Name");
                $("#errorparty_nm").show().delay(6000).fadeOut();
                $('#party_nm').css("border", "1px solid #ec1313");
                $('#party_nm').focus();
                return false;
            } else if (wtnss_type == '') {
                $("#wtnss_typemsg").html("! Select The Witness Type");
                $("#errorwtnss_type").show().delay(6000).fadeOut();
                $('#wtnss_type').css("border", "1px solid #ec1313");
                $('#wtnss_type').focus();
                return false;
            } else if (wtnss_name === '' || !nameRegex.test(wtnss_name)) {
                $("#wtnss_namemsg").html("! Provide a valid Witness Name (only alphabets and spaces allowed)");
                $("#errorwtnss_name").show().delay(6000).fadeOut();
                $('#wtnss_name').css("border", "1px solid #ec1313");
                $('#wtnss_name').focus();
                return false;
            } else if (wtnss_ph_no == '') {
                $("#wtnss_ph_nomsg").html("!Provide The Phone Number");
                $("#errorwtnss_ph_no").show().delay(6000).fadeOut();
                $('#wtnss_ph_no').css("border", "1px solid #ec1313");
                $('#wtnss_ph_no').focus();
                return false;
            } else if (isNaN(wtnss_ph_no)) {
                $("#wtnss_ph_nomsg").html("!The Phone Number should be in digits only");
                $("#errorwtnss_ph_no").show().delay(6000).fadeOut();
                $('#wtnss_ph_no').css("border", "1px solid #ec1313");
                $('#wtnss_ph_no').focus();
                return false;
            } else if (!phoneRegex.test(wtnss_ph_no)) {
                $("#wtnss_ph_nomsg").html("!The Phone Number must be exactly 10 digits.");
                $("#errorwtnss_ph_no").show().delay(6000).fadeOut();
                $('#wtnss_ph_no').css("border", "1px solid #ec1313");
                $('#wtnss_ph_no').focus();
                return false;
            } else if (wtnss_email_id == '') {
                $("#wtnss_email_idmsg").html("! Mention The email");
                $("#errorwtnss_email_id").show().delay(6000).fadeOut();
                $('#wtnss_email_id').css("border", "1px solid #ec1313");
                $('#wtnss_email_id').focus();
                return false;
            } else if (!re.test(wtnss_email_id)) {
                $("#wtnss_email_idmsg").html("! invalid email id");
                $("#errorwtnss_email_id").show().delay(6000).fadeOut();
                $('#wtnss_email_id').css("border", "1px solid #ec1313");
                $('#wtnss_email_id').focus();
                return false;
            } else if (wtnss_addrss === '' || !hasLetters.test(wtnss_addrss)) {
                $("#wtnss_addrssmsg").html("! Provide a valid Address (letters required)");
                $("#errorwtnss_addrss").show().delay(6000).fadeOut();
                $('#wtnss_addrss').css("border", "1px solid #ec1313");
                $('#wtnss_addrss').focus();
                return false;
            } else if (attachment == '') {
                $("#attachmentmsg").html("! Provide The Attachment");
                $("#errorattachment").show().delay(6000).fadeOut();
                $('#attachment').css("border", "1px solid #ec1313");
                $('#attachment').focus();
                return false;
            } else if (remark === '' || !hasLetters.test(remark)) {
                $("#remarkmsg").html("! Provide a valid Remark (letters required)");
                $("#errorremark").show().delay(6000).fadeOut();
                $('#remark').css("border", "1px solid #ec1313");
                $('#remark').focus();
                return false;
            } else {
                return true;
            }
        });
    });

    function loadCaseDtls() {
        var cs_no = $('#cs_no').val(); // Get selected cs_no ID
        if (cs_no !== '') {
            // Fetch Case ID
            $.ajax({
                url: 'get_case_dtls.php',
                type: 'POST',
                data: {
                    case_no: cs_no
                }, // Send case_no to fetch case id
                success: function(response) {
                    console.log("Case ID Response: " + response);
                    $('#cs_id').html(response); // Populate Case Id dropdown
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching Case ID: ' + error);
                }
            });

            // Fetch Case Type
            $.ajax({
                url: 'get_case_dtls.php',
                type: 'POST',
                data: {
                    case_type: cs_no
                }, // Send case_no to fetch case type
                success: function(response) {
                    console.log("Case Type Response: " + response);
                    $('#cs_type').html(response); // Populate case Type dropdown
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching Case Type: ' + error);
                }
            });
            // Fetch Case State
            $.ajax({
                url: 'get_case_dtls.php',
                type: 'POST',
                data: {
                    case_state: cs_no
                }, // Send case_no to fetch case state
                success: function(response) {
                    console.log("Case State Response: " + response);
                    $('#cs_state').html(response); // Populate state dropdown
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching Case State: ' + error);
                }
            });
            // Fetch Case Court
            $.ajax({
                url: 'get_case_dtls.php',
                type: 'POST',
                data: {
                    case_court: cs_no
                }, // Send case_no to fetch case Court
                success: function(response) {
                    console.log("Case Court Response: " + response);
                    $('#cs_court').html(response); // Populate court dropdown
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching Case Court: ' + error);
                }
            });
            // Fetch Case Registration Date
            $.ajax({
                url: 'get_case_dtls.php',
                type: 'POST',
                data: {
                    case_reg_date: cs_no
                }, // Send case_no to fetch Registration Date
                success: function(response) {
                    console.log("Case Registration Date Response: " + response);
                    $('#cs_regstrtn_date').html(response); // Populate Registration date dropdown
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching Case Registration Date: ' + error);
                }
            });
        } else {
            $('#cs_id').html("<option value=''>--- Select Case Id ---</option>");
            $('#cs_type').html("<option value=''>--- Select Case Type ---</option>");
            $('#cs_state').html("<option value=''>--- Select State ---</option>");
            $('#cs_court').html("<option value=''>--- Select Court ---</option>");
            $('#cs_regstrtn_date').html("<option value=''>--- Select Court ---</option>");
        }
    }

    function loadPartyDtls() {
        var party_nm = $('#party_nm').val();
        if (party_nm !== '') {
            // Fetch Party Name
            $.ajax({
                url: 'get_party_dtls.php',
                type: 'POST',
                data: {
                    party_name: party_nm
                },
                success: function(response) {
                    console.log("Party Type Response: " + response);
                    $('#prty_type').html(response);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching party type: ' + error);
                }
            });

            // Fetch responsible person
            $.ajax({
                url: 'get_party_dtls.php',
                type: 'POST',
                data: {
                    rspnsble_prsn: party_nm
                },
                success: function(response) {
                    console.log("Responsible Person Response: " + response);
                    $('#prty_rspnsble_prsn').html(response);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching Responsible Person: ' + error);
                }
            });

            // Fetch Party Phone Number
            $.ajax({
                url: 'get_party_dtls.php',
                type: 'POST',
                data: {
                    prty_ph_no: party_nm
                },
                success: function(response) {
                    console.log("Party Phone Number Response: " + response);
                    $('#prty_ph_no').html(response);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching Phone Number: ' + error);
                }
            });

            // Fetch Party Email Id
            $.ajax({
                url: 'get_party_dtls.php',
                type: 'POST',
                data: {
                    prty_email_id: party_nm
                },
                success: function(response) {
                    console.log("Party Email Id Response: " + response);
                    $('#prty_email_id').html(response);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching Email Id: ' + error);
                }
            });

            // Fetch Party Address
            $.ajax({
                url: 'get_party_dtls.php',
                type: 'POST',
                data: {
                    prty_addrss: party_nm
                },
                success: function(response) {
                    console.log("Party Address Response: " + response);
                    $('#prty_addrss').val(response);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching Party Address: ' + error);
                }
            });


        } else {
            $('#prty_type').html("<option value=''>--- Select Party Type ---</option>");
            $('#prty_rspnsble_prsn').html("<option value=''>--- Select Responsible Person ---</option>");
            $('#prty_ph_no').html("<option value=''>--- Select Party Phone Number ---</option>");
            $('#prty_email_id').html("<option value=''>--- Select Party Email Id ---</option>");
            $('#prty_addrss').html("<option value=''>--- Select prty_addrss ---</option>");
        }
    }
</script>
<script>
    $(document).ready(function() {
        // Add new witness details on button click
        $(document).on('click', '.Addwtnssdtls', function() {
            let wrapper = $(".form-row:last");
            let newWitnessDetails = `
            <div class="col-lg-12 hdslct appended-block">
                <h5 class="fw-bolder border-bottom">Witness Details:</h5>

                <div class="col-lg-2">
                    <label class="required">Witness Type:</label>
                    <select name="wtnss_type[]" class="form-control select2 app_wtnss_type">
                        <option value="">-- Select Witness Type --</option>
                        <?php
                        $fetchemp = mysqli_query($con, "SELECT id, witness_type FROM leg_witness_type");
                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                            echo "<option value='" . $fetchemprs->id . "'>" . $fetchemprs->witness_type . "</option>";
                        }
                        ?>
                    </select>
                    <span class="error-text error_app_wtnss_type"></span>
                </div>

                <div class="col-lg-2">
                    <label class="required">Witness Name:</label>
                    <input type="text" class="form-control app_wtnss_name" name="wtnss_name[]" placeholder="Enter Witness Name">
                    <span class="error-text error_app_wtnss_name"></span>
                </div>

                <div class="col-lg-2">
                    <label class="required">Witness Phone No:</label>
                    <input type="text" class="form-control app_wtnss_phone" name="wtnss_ph_no[]" placeholder="Enter Phone Number">
                    <span class="error-text error_app_wtnss_phone"></span>
                </div>

                <div class="col-lg-2">
                    <label class="required">Email:</label>
                    <input type="email" class="form-control app_wtnss_email" name="wtnss_email_id[]" placeholder="Enter Email">
                    <span class="error-text error_app_wtnss_email"></span>
                </div>

                <div class="col-lg-4">
                    <label class="required">Address:</label>
                    <textarea class="form-control app_wtnss_addr" name="wtnss_addrss[]" placeholder="Enter Address"></textarea>
                    <span class="error-text error_app_wtnss_addr"></span>
                </div>

                <div class="col-lg-2">
                    <label class="required">Attachment:</label>
                    <input type="file" class="form-control app_attachment" name="attachment[]">
                    <span class="error-text error_app_attachment"></span>
                </div>

                <div class="col-lg-2 mt-4">
                    <a href="#" class="btn btn-danger Removewtnssdtls">-</a>
                </div>
            </div>
            `;

            wrapper.after(newWitnessDetails);
            $('.select2').select2();
        });

        // Remove witness details section
        $(document).on('click', '.Removewtnssdtls', function() {
            $(this).closest('.hdslct').remove();
        });

        // LIVE auto-remove border and error while typing or changing
        $(document).on("input change", ".app_wtnss_type, .app_wtnss_name, .app_wtnss_phone, .app_wtnss_email, .app_wtnss_addr, .app_attachment", function() {
            $(this).removeClass("error-border");
            $(this).next(".error-text").text("");
        });
        // Auto-remove error for Select2 dropdowns
        $(document).on("change", ".app_wtnss_type", function () {
            let select = $(this);
            select.removeClass("error-border");
            select.closest(".col-lg-2").find(".error_app_wtnss_type").text("");
        });

        // FORM SUBMIT VALIDATION
        $("#usrsbmt").on("click", function(e) {

            let valid = true;

            let nameRegex = /^[A-Za-z\s]+$/;
            let phoneRegex = /^\d{10}$/;
            let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            let hasLetters = /[A-Za-z]/;

            $(".appended-block").each(function() {

                let block = $(this);

                // Witness Type
                let type = block.find(".app_wtnss_type");
                if (type.val() === "") {
                    type.addClass("error-border");
                    block.find(".error_app_wtnss_type").text("Select Witness Type");
                    valid = false;
                }

                // Name
                let name = block.find(".app_wtnss_name");
                if (name.val().trim() === "" || !nameRegex.test(name.val().trim())) {
                    name.addClass("error-border");
                    block.find(".error_app_wtnss_name").text("Enter valid name");
                    valid = false;
                }

                // Phone
                let phone = block.find(".app_wtnss_phone");
                if (!phoneRegex.test(phone.val().trim())) {
                    phone.addClass("error-border");
                    block.find(".error_app_wtnss_phone").text("Enter valid 10-digit phone");
                    valid = false;
                }

                // Email
                let email = block.find(".app_wtnss_email");
                if (!emailRegex.test(email.val().trim())) {
                    email.addClass("error-border");
                    block.find(".error_app_wtnss_email").text("Enter valid email");
                    valid = false;
                }

                // Address
                let addr = block.find(".app_wtnss_addr");
                if (addr.val().trim() === "" || !hasLetters.test(addr.val().trim())) {
                    addr.addClass("error-border");
                    block.find(".error_app_wtnss_addr").text("Enter valid address");
                    valid = false;
                }

                // Attachment
                let attach = block.find(".app_attachment");
                if (attach.val() === "") {
                    attach.addClass("error-border");
                    block.find(".error_app_attachment").text("Upload attachment");
                    valid = false;
                }

            });

            if (!valid) {
                e.preventDefault();
                return false;
            }

            return true;
        });

    });
</script>
<script>
    $(document).on('click', '.removeRow', function() {
        const rowId = $(this).data('row-id');
        const rowElement = $(this).closest('.form-row');

        if (confirm("Are you sure you want to delete this row?")) {
            $.ajax({
                url: 'delete_witness.php',
                type: 'POST',
                data: {
                    id: rowId
                },
                success: function(response) {
                    if (response === 'success') {
                        alert('Row deleted successfully.');
                        rowElement.remove();
                    }
                },
            });
        }
    });
</script>