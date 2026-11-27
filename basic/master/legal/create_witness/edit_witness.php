<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');


if (isset($_POST['upusrsbmt'])) // Update query
{
    $WtnssId = $_GET['id'];
    $cs_no = mysqli_real_escape_string($con, $_POST['cs_no']);
    $party_nm = mysqli_real_escape_string($con, $_POST['party_nm']);
    $remark = mysqli_real_escape_string($con, $_POST['remark']);
    $created_on = date('Y-m-d H:i:s');
    $created_by = $_SESSION['ERP_SESS_ID'];
    $stage_no = 0;
    $status = 0;

    // Update main witness record
    $query1 = "UPDATE `leg_crt_witness` SET `cs_no`= '$cs_no', `party_nm`='$party_nm', `remark` = '$remark', `status` = '$status', `stage_no` = '$stage_no' WHERE `id` = '$WtnssId'";
    $wtnssdtls = mysqli_query($con, $query1);

    if ($wtnssdtls) {
        $z = count($_POST['wtnsId']);
        for ($x = 0; $x < $z; $x++) {
            $wtnsId = $_POST['wtnsId'][$x];
            $wtnss_type = mysqli_real_escape_string($con, $_POST['wtnss_type'][$x]);
            $wtnss_name = mysqli_real_escape_string($con, $_POST['wtnss_name'][$x]);
            $wtnss_ph_no = mysqli_real_escape_string($con, $_POST['wtnss_ph_no'][$x]);
            $wtnss_email_id = mysqli_real_escape_string($con, $_POST['wtnss_email_id'][$x]);
            $wtnss_addrss = mysqli_real_escape_string($con, $_POST['wtnss_addrss'][$x]);
            $attachment_file = '';
            $upload_dir = '../../legal/wtnss_uploads/';

            if (!empty($_FILES['attachment']['name'][$x])) {
                $filename = time() . "_" . basename($_FILES['attachment']['name'][$x]);
                $target_file = $upload_dir . $filename;

                if (move_uploaded_file($_FILES['attachment']['tmp_name'][$x], $target_file)) {
                    $attachment_file = $filename;
                }
            } else {
                $existing_attachment_query = "SELECT `attachment` FROM `leg_crt_witness_dtls` WHERE `id` = '$wtnsId'";
                $result = mysqli_query($con, $existing_attachment_query);
                if ($result && mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    $attachment_file = $row['attachment'];
                }
            }

            if (!empty($wtnsId)) {
                $query2 = "UPDATE `leg_crt_witness_dtls` SET `wtnss_type` = '$wtnss_type', `wtnss_name` = '$wtnss_name', `wtnss_ph_no` = '$wtnss_ph_no', `wtnss_email_id` = '$wtnss_email_id', `wtnss_addrss` = '$wtnss_addrss', `attachment` = '$attachment_file' WHERE `id` = '$wtnsId'";

                if (!mysqli_query($con, $query2)) {
                    echo "Error Updating Witness: " . mysqli_error($con);
                }
            } else {
                $query3 = "INSERT INTO `leg_crt_witness_dtls`(`wtnss_dtls_id`, `wtnss_type`, `wtnss_name`, `wtnss_ph_no`, `wtnss_email_id`, `wtnss_addrss`, `attachment`, `created_by`, `created_on`, `status`) VALUES ('$WtnssId', '$wtnss_type', '$wtnss_name', '$wtnss_ph_no', '$wtnss_email_id', '$wtnss_addrss', '$attachment_file', '$created_by', '$created_on', '$status')";

                if (!mysqli_query($con, $query3)) {
                    error_log("Failed to insert new witness details for ID $WtnssId: " . mysqli_error($con));
                    die("Error: Could not insert new witness details.");
                }
            }
            $hold_days = '0';
            $created_by = $_SESSION['ERP_SESS_ID'];
            $message = mysqli_real_escape_string($con, $_POST['remark']);
            $remark = "Request Updated";
            $stage_no = '0';
            $hold_end_date = '0000-00-00';
            $act_status = '0';
            $created_at = date("Y-m-d H:i:s");
            $ip_address = $_SERVER['REMOTE_ADDR'];
            //$userAgent = $_SERVER['HTTP_USER_AGENT'];
            //$deviceID = md5($ip_address . $userAgent);
            $history_query = "INSERT INTO `leg_crt_wtnss_history_dtls`(`crt_wtnss_id`, `message`, `hold_days`, `hold_end_date`, `remarks`, `created_by`, `created_on`, `check_status`, `stage_no`, `ip_address`) VALUES ('$WtnssId', '$message', '$hold_days', '$hold_end_date', '$remark', '$created_by', '$created_at', '$act_status', '$stage_no','$ip_address')";
            $history_sql = mysqli_query($con, $history_query);

            if ($history_sql) {
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $url = "master/legal/create_witness/wtnss_apprvl.php?wtnss_type=pending";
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
                $notificationmsg = "Witness Name:" . $wtnss_name . " is Updated  by :  " . $created_by . " and is pending for Approval . "; //notification msg
                saveNotice($con, $WtnssId, "Witness Name", $wtnss_name, $url, $request_amount, $notificationmsg, $reciever, $sessionid, $approval_date);
                //===========Work Flow Notification============
                echo "<script>alert('Create Witness Details Updated Successfully.')</script>";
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
/* 
    .Addwtnssdtls {
        float: left;
        margin-left: 250px;
        margin-inline-end: auto;
        margin-top: -27px;
    } */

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
                    <div class="clearfix panel-heading">
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11">
                            <h4 class="text-center fw-bolder m-0"><?php if (isset($_GET['id'])) {
                                                                    echo "Update Witness";
                                                                } else {
                                                                    echo "Add Witness";
                                                                } ?></h4>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                            <div class="list_icon pull-right">
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                              
                                   
                                        <h5 class="fw-bolder border-bottom">Case Details:</h5>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_no">Case No:</label>
                                                <select name="cs_no" id="cs_no" class="form-control select2" onchange="loadCaseDtls()">
                                                    <?php if (isset($_GET['id']) && $row->cs_no != 0) { ?>
                                                        <?php
                                                        $getbc = mysqli_query($con, "SELECT `id`, `case_no` FROM `leg_create_case_dtl` WHERE `id` = '$row->cs_no'");
                                                        $fthbc = mysqli_fetch_object($getbc);
                                                        ?>
                                                        <option value="<?php echo $fthbc->id; ?>"><?php echo $fthbc->case_no; ?></option>
                                                    <?php } ?>
                                                    <option value="">---Select Case No---</option>
                                                    <?php
                                                    $sqlforg = mysqli_query($con, "SELECT `id`, `case_no` FROM `leg_create_case_dtl` WHERE `approve_status` = '1' ORDER BY `id` DESC");
                                                    while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                    ?>
                                                        <option value="<?php echo $fthorg->id; ?>" <?php echo (isset($row) && $row->cs_no == $fthorg->id) ? 'selected' : ''; ?>>
                                                            <?php echo $fthorg->case_no; ?>
                                                        </option>
                                                    <?php } ?>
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
                                                    <?php if (isset($_GET['id']) && $row->cs_no != 0) { ?>
                                                        <?php
                                                        $getbc = mysqli_query($con, "SELECT `id`, `case_id` FROM `leg_create_case_dtl` WHERE `id` = '$row->cs_no'");
                                                        $fthbc = mysqli_fetch_object($getbc);
                                                        ?>
                                                        <option value="<?php echo $fthbc->id; ?>"><?php echo $fthbc->case_id; ?></option>
                                                    <?php } ?>
                                                    <option value="">---Select Case Id---</option>
                                                    <?php
                                                    $sqlforg = mysqli_query($con, "SELECT `id`, `case_id` FROM `leg_create_case_dtl` ORDER BY `id` DESC");
                                                    while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                    ?>
                                                        <option value="<?php echo $fthorg->id; ?>" <?php echo (isset($row) && $row->cs_no == $fthorg->id) ? 'selected' : ''; ?>>
                                                            <?php echo $fthorg->case_id; ?>
                                                        </option>
                                                    <?php } ?>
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
                                                    <?php
                                                    if (isset($_GET['id']) && $row->cs_no != 0) {
                                                        $getbc = mysqli_query($con, "SELECT DISTINCT d.id AS case_type_id, d.case_type FROM leg_crt_witness AS f INNER JOIN leg_create_case_dtl AS m ON f.cs_no = m.id INNER JOIN leg_case_type AS d ON m.case_typ_id = d.id WHERE m.id = '$row->cs_no' ");
                                                        if ($fthbc = mysqli_fetch_object($getbc)) {
                                                    ?>
                                                            <option value="<?php echo $fthbc->case_type_id; ?>" selected><?php echo $fthbc->case_type; ?></option>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                    <option value="">---Select Case Type---</option>
                                                    <?php
                                                    $sqlforg = mysqli_query($con, "SELECT DISTINCT d.id AS case_type_id, d.case_type FROM leg_crt_witness AS f INNER JOIN leg_create_case_dtl AS m ON f.cs_no = m.id INNER JOIN leg_case_type AS d ON m.case_typ_id = d.id ORDER BY d.id DESC ");
                                                    while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                    ?>
                                                        <option value="<?php echo $fthorg->case_type_id; ?>" <?php echo (isset($row) && $row->cs_no == $fthorg->case_type_id) ? 'selected' : ''; ?>>
                                                            <?php echo $fthorg->case_type; ?>
                                                        </option>
                                                    <?php } ?>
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
                                                    <?php
                                                    if (isset($_GET['id']) && $row->cs_no != 0) {
                                                        $getbc = mysqli_query($con, "SELECT DISTINCT f.id AS witness_id, m.id as csid, m.state_id AS stateid, d.sname FROM leg_crt_witness AS f INNER JOIN leg_create_case_dtl AS m ON f.cs_no = m.id INNER JOIN prj_state AS d ON m.state_id = d.id WHERE m.id = '$row->cs_no' ");
                                                        if ($fthbc = mysqli_fetch_object($getbc)) {
                                                    ?>
                                                            <option value="<?php echo $fthbc->stateid; ?>" selected><?php echo $fthbc->sname; ?></option>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                    <option value="">---Select State---</option>
                                                    <?php
                                                    $sqlforg = mysqli_query($con, "SELECT DISTINCT f.id AS witness_id, m.id as csid, m.state_id AS stateid, d.sname FROM leg_crt_witness AS f INNER JOIN leg_create_case_dtl AS m ON f.cs_no = m.id INNER JOIN prj_state AS d ON m.state_id = d.id ORDER BY d.id DESC ");
                                                    while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                    ?>
                                                        <option value="<?php echo $fthorg->stateid; ?>" <?php echo (isset($row) && $row->cs_no == $fthorg->stateid) ? 'selected' : ''; ?>>
                                                            <?php echo $fthorg->sname; ?>
                                                        </option>
                                                    <?php } ?>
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
                                                    <?php if (isset($_GET['id']) && $row->cs_no != 0) { ?>
                                                        <?php
                                                        $getbc = mysqli_query($con, "SELECT d.id AS court_id, d.court_name FROM leg_create_case_dtl AS m INNER JOIN leg_create_court AS d ON m.court_id = d.id WHERE m.id = $row->cs_no");
                                                        $fthbc = mysqli_fetch_object($getbc);

                                                        if ($fthbc) { ?>
                                                            <option value="<?php echo $fthbc->court_id; ?>" selected><?php echo htmlspecialchars($fthbc->court_name); ?></option>
                                                        <?php } ?>
                                                    <?php } ?>

                                                    <option value="">--- Select Court ---</option>

                                                    <?php
                                                    $sqlforg = mysqli_query($con, "SELECT d.id AS court_id, d.court_name ORDER BY d.court_name ASC");
                                                    while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                    ?>
                                                        <option value="<?php echo $fthorg->court_id; ?>" <?php echo (isset($row) && $row->cs_no == $fthorg->court_id) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($fthorg->court_name); ?>
                                                        </option>
                                                    <?php } ?>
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
                                                    <?php if (isset($_GET['id']) && $row->cs_no != 0) { ?>
                                                        <?php
                                                        $getbc = mysqli_query($con, "SELECT `id`, `regd_date` FROM `leg_create_case_dtl` WHERE `id` = '$row->cs_no'");
                                                        $fthbc = mysqli_fetch_object($getbc);
                                                        ?>
                                                        <option value="<?php echo $fthbc->id; ?>"><?php echo $fthbc->regd_date; ?></option>
                                                    <?php } ?>
                                                    <option value="">---Select Court---</option>
                                                    <?php
                                                    $sqlforg = mysqli_query($con, "SELECT `id`, `regd_date` FROM `leg_create_case_dtl` ORDER BY `id` DESC");
                                                    while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                    ?>
                                                        <option value="<?php echo $fthorg->id; ?>" <?php echo (isset($row) && $row->cs_no == $fthorg->id) ? 'selected' : ''; ?>>
                                                            <?php echo $fthorg->regd_date; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <div class="col-md-12" id="errorcs_regstrtn_date" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="cs_regstrtn_datemsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                   
                          
                                    <div class="mt-2">
                                        <h5 class="fw-bolder border-bottom">Party Details:</h5>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="party_nm">Party Name:</label>
                                                <select name="party_nm" id="party_nm" class="form-control select2" onchange="loadPartyDtls()">
                                                    <?php if (isset($_GET['id']) && $row->party_nm != 0) { ?>
                                                        <?php
                                                        $getbc = mysqli_query($con, "SELECT `id`, `party_name` FROM `leg_create_party` WHERE `status` = '1' AND `id` = '$row->party_nm'");
                                                        $fthbc = mysqli_fetch_object($getbc);
                                                        ?>
                                                        <option value="<?php echo $fthbc->id; ?>"><?php echo $fthbc->party_name; ?></option>
                                                    <?php } ?>
                                                    <option value="">---Select Party Name---</option>
                                                    <?php
                                                    $sqlforg = mysqli_query($con, "SELECT `id`, `party_name` FROM `leg_create_party` WHERE `status` = '1' ORDER BY `id` DESC");
                                                    while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                    ?>
                                                        <option value="<?php echo $fthorg->id; ?>" <?php echo (isset($row) && $row->party_nm == $fthorg->id) ? 'selected' : ''; ?>>
                                                            <?php echo $fthorg->party_name; ?>
                                                        </option>
                                                    <?php } ?>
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
                                                    <?php
                                                    if (isset($_GET['id']) && $row->party_nm != 0) {
                                                        $getbc = mysqli_query($con, "SELECT f.id AS witness_id, f.party_nm, m.id AS case_detail_id, m.prty_type AS crtid, d.party_type FROM leg_crt_witness AS f INNER JOIN leg_create_party AS m ON f.party_nm = m.id INNER JOIN leg_party_type AS d ON m.prty_type = d.id WHERE m.id = '$row->party_nm' ");
                                                        $fthbc = mysqli_fetch_object($getbc);

                                                        if ($fthbc) { ?>
                                                            <option value="<?php echo $fthbc->case_detail_id; ?>" selected>
                                                                <?php echo htmlspecialchars($fthbc->party_type); ?>
                                                            </option>
                                                    <?php }
                                                    } ?>
                                                    <option value="">--- Select Party Type ---</option>

                                                    <?php
                                                    $sqlforg = mysqli_query($con, "SELECT f.id AS witness_id, f.party_nm, m.id AS case_detail_id, m.prty_type AS crtid, d.party_type FROM leg_crt_witness AS f INNER JOIN leg_create_party AS m ON f.party_nm = m.id INNER JOIN leg_party_type AS d ON m.prty_type = d.id ORDER BY m.id DESC ");

                                                    while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                    ?>
                                                        <option value="<?php echo $fthorg->case_detail_id; ?>" <?php echo (isset($row) && $row->party_nm == $fthorg->case_detail_id) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($fthorg->party_type); ?>
                                                        </option>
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
                                                    <?php
                                                    if (isset($_GET['id']) && $row->party_nm != 0) {
                                                        $getbc = mysqli_query($con, "SELECT DISTINCT f.id AS prtrspnblprsn, m.id AS crtprtyid, m.rspnsble_prsn FROM leg_crt_witness AS f INNER JOIN leg_create_party AS m ON f.party_nm = m.id WHERE m.id = '$row->party_nm' ");
                                                        $fthbc = mysqli_fetch_object($getbc);

                                                        if ($fthbc) { ?>
                                                            <option value="<?php echo $fthbc->crtprtyid; ?>" selected>
                                                                <?php echo htmlspecialchars($fthbc->rspnsble_prsn); ?>
                                                            </option>
                                                    <?php }
                                                    } ?>

                                                    <option value="">-- Select Responsible Person --</option>
                                                    <?php
                                                    $sqlforg = mysqli_query($con, "SELECT DISTINCT f.id AS prtrspnblprsn, m.id AS crtprtyid, m.rspnsble_prsn FROM leg_crt_witness AS f INNER JOIN leg_create_party AS m ON f.party_nm = m.id ORDER BY m.id DESC");

                                                    while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                    ?>
                                                        <option value="<?php echo $fthorg->crtprtyid; ?>" <?php echo (isset($row) && $row->party_nm == $fthorg->crtprtyid) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($fthorg->rspnsble_prsn); ?>
                                                        </option>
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
                                                    <?php
                                                    if (isset($_GET['id']) && $row->party_nm != 0) {
                                                        $getbc = mysqli_query($con, "SELECT DISTINCT f.id AS prtphno, m.id AS prtyid, m.phone_no FROM leg_crt_witness AS f INNER JOIN leg_create_party AS m ON f.party_nm = m.id WHERE m.id = '$row->party_nm' ");
                                                        $fthbc = mysqli_fetch_object($getbc);

                                                        if ($fthbc) { ?>
                                                            <option value="<?php echo $fthbc->prtyid; ?>" selected>
                                                                <?php echo htmlspecialchars($fthbc->phone_no); ?>
                                                            </option>
                                                    <?php }
                                                    } ?>
                                                    <option value="">-- Select Phone Number --</option>
                                                    <?php
                                                    $sqlforg = mysqli_query($con, "SELECT DISTINCT f.id AS prtphno, m.id AS prtyid, m.phone_no FROM leg_crt_witness AS f INNER JOIN leg_create_party AS m ON f.party_nm = m.id ORDER BY m.id DESC ");

                                                    while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                    ?>
                                                        <option value="<?php echo $fthorg->prtyid; ?>" <?php echo (isset($row) && $row->party_nm == $fthorg->prtyid) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($fthorg->phone_no); ?>
                                                        </option>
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
                                                    <?php if (isset($_GET['id']) && $row->party_nm != 0) { ?>
                                                        <?php
                                                        $getbc = mysqli_query($con, "SELECT DISTINCT f.id AS prtmlid, m.id, m.prty_email_id FROM leg_crt_witness as f INNER JOIN leg_create_party as m on f.party_nm = m.id WHERE `id` = '$row->party_nm'");
                                                        $fthbc = mysqli_fetch_object($getbc);
                                                        ?>
                                                        <option value="<?php echo $fthbc->id; ?>"><?php echo $fthbc->prty_email_id; ?></option>
                                                    <?php } ?>
                                                    <option value="">-- Select Email Id --</option>
                                                    <?php
                                                    $sqlforg = mysqli_query($con, "SELECT DISTINCT f.id AS prtmlid, m.id, m.prty_email_id FROM leg_crt_witness as f INNER JOIN leg_create_party as m on f.party_nm = m.id ORDER BY `id` DESC");
                                                    while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                    ?>
                                                        <option value="<?php echo $fthorg->id; ?>" <?php echo (isset($row) && $row->party_nm == $fthorg->id) ? 'selected' : ''; ?>>
                                                            <?php echo $fthorg->prty_email_id; ?>
                                                        </option>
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
                                                <?php
                                                $selected_address = '';
                                                if (isset($_GET['id']) && $row->party_nm != 0) {
                                                    $getbc = mysqli_query($con, "SELECT DISTINCT f.id AS prtyaddrss, m.id AS prtyid, m.prty_addrss FROM leg_crt_witness AS f INNER JOIN leg_create_party AS m ON f.party_nm = m.id WHERE m.id = '$row->party_nm' ");
                                                    $fthbc = mysqli_fetch_object($getbc);
                                                    if ($fthbc) {
                                                        $selected_address = htmlspecialchars($fthbc->prty_addrss, ENT_QUOTES, 'UTF-8');
                                                    }
                                                }
                                                ?>
                                                <textarea class="form-control" name="prty_addrss" id="prty_addrss" placeholder="Enter Party Address" disabled autocomplete="off"><?php echo $selected_address; ?></textarea>
                                                <div class="col-md-12" id="errorprty_addrss" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="prty_addrssmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                
                                <?php
                                if (isset($_GET['id'])) {
                                    $wtnssId = $_GET['id'];

                                    // Fetch existing witness details
                                    $query3 = "SELECT f.id as wtnsId, f.wtnss_type AS wtnsstp, f.wtnss_dtls_id, m.id AS witnessid, m.witness_type, f.wtnss_name, f.wtnss_ph_no, f.wtnss_email_id, f.wtnss_addrss, f.created_by, f.created_on, f.attachment, y.fullname FROM leg_crt_witness_dtls AS f INNER JOIN `mstr_emp` AS y ON f.`created_by` = y.`id` LEFT JOIN leg_witness_type AS m ON f.wtnss_type = m.id WHERE f.wtnss_dtls_id = $wtnssId";
                                    $result = mysqli_query($con, $query3);
                                }
                                ?>
                                
                                <div class="form-row">
                                        <input type="hidden" name="wtnss_main_id" value="<?php echo $_GET['id']; ?>">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="witnessContainer">
                                            <h5 class="fw-bolder border-bottom">Witness Details:</h5>
                                                <?php
                                                $count = 0;
                                                if ($result && mysqli_num_rows($result) > 0) {
                                                    while ($getwtnssdtls = mysqli_fetch_array($result)) {
                                                        $count++;
                                                ?>
                                                        <div class="form-row hdslct">
                                                            <input type="hidden" name="wtnsId[]" value="<?php echo $getwtnssdtls['wtnsId']; ?>">

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <label>Witness Type:</label>
                                                                <select name="wtnss_type[]" id="wtnss_type" class="form-control select2">
                                                                    <option value="">-- Select Witness Type --</option>
                                                                    <?php
                                                                    $types = mysqli_query($con, "SELECT `id`, `witness_type` FROM leg_witness_type");
                                                                    while ($type = mysqli_fetch_object($types)) {
                                                                        $selected = ($type->id == $getwtnssdtls['wtnsstp']) ? 'selected' : '';
                                                                        echo "<option value='{$type->id}' {$selected}>{$type->witness_type}</option>";
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <div class="col-md-12" id="errorwtnss_type" style="display:none;" align="center">
                                                                    <span style="color:red;font-size: 10px;" id="wtnss_typemsg"></span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <label>Witness Name:</label>
                                                                <input type="text" class="form-control" name="wtnss_name[]" id="wtnss_name" value="<?php echo htmlspecialchars($getwtnssdtls['wtnss_name']); ?>">
                                                                <div class="col-md-12" id="errorwtnss_name" style="display:none;" align="center">
                                                                    <span style="color:red;font-size: 10px;" id="wtnss_namemsg"></span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <label>Phone No:</label>
                                                                <input type="text" class="form-control" name="wtnss_ph_no[]" id="wtnss_ph_no" value="<?php echo htmlspecialchars($getwtnssdtls['wtnss_ph_no']); ?>">
                                                                <div class="col-md-12" id="errorwtnss_ph_no" style="display:none;" align="center">
                                                                    <span style="color:red;font-size: 10px;" id="wtnss_ph_nomsg"></span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <label>Email Id:</label>
                                                                <input type="email" class="form-control" name="wtnss_email_id[]" id="wtnss_email_id" value="<?php echo htmlspecialchars($getwtnssdtls['wtnss_email_id']); ?>">
                                                                <div class="col-md-12" id="errorwtnss_email_id" style="display:none;" align="center">
                                                                    <span style="color:red;font-size: 10px;" id="wtnss_email_idmsg"></span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                                                <label>Address:</label>
                                                                <textarea class="form-control" id="wtnss_addrss" name="wtnss_addrss[]"><?php echo htmlspecialchars($getwtnssdtls['wtnss_addrss']); ?></textarea>
                                                                <div class="col-md-12" id="errorwtnss_addrss" style="display:none;" align="center">
                                                                    <span style="color:red;font-size: 10px;" id="wtnss_addrssmsg"></span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <label>Attachment:</label>
                                                                <?php if (!empty($getwtnssdtls['attachment'])) {
                                                                    $filePath = '../../legal/wtnss_uploads/' . $getwtnssdtls['attachment'];

                                                                ?>
                                                                    <input type="hidden" id="attchmnt" value="<?php echo htmlspecialchars($getwtnssdtls['attachment']); ?>">
                                                                    <a href="<?php echo htmlspecialchars($filePath); ?>" target="_blank"><?php echo htmlspecialchars($getwtnssdtls['attachment']); ?></a>
                                                                <?php } ?>
                                                                <input type="file" class="form-control" name="attachment[]" id="attachment">
                                                                <div class="col-md-12" id="errorattachment" style="display:none;" align="center">
                                                                    <span style="color:red;font-size: 10px;" id="attachmentmsg"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 mt-2">
                                                                <button type="button" class="btn btn-primary Addwtnssdtls ml-2">+</button>
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12" style="margin-top: auto;">
                                                                 
                                                                <?php if ($count > 1) { ?>
                                                                    <a href="#" class="btn btn-danger Removewtnssdtls" data-witness-id="<?php echo $getwtnssdtls['wtnsId']; ?>">-</a>
                                                                <?php } ?>
                                                            </div>
                                                        </div>
                                                <?php }
                                                } ?>
                                        </div>
                                        
                                    </div>
                                <!-- Hidden div for witness type options -->
                                <div id="witnessTypeOptions" style="display:none;">
                                    <option value="">-- Select Witness Type --</option>
                                    <?php
                                    $types = mysqli_query($con, "SELECT `id`, `witness_type` FROM leg_witness_type");
                                    while ($type = mysqli_fetch_object($types)) {
                                        echo "<option value='{$type->id}'>{$type->witness_type}</option>";
                                    }
                                    ?>
                                </div>
                                <div class="form-row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 15px;">
                                        <div class="col-lg-10 col-md-10 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="remark">Remark:</label>
                                                <textarea class="form-control" name="remark" id="remark" placeholder="Enter remark" autocomplete="off"><?php if (isset($_GET['id']) && isset($row->remark)) {
                                                                                                                                                            echo htmlspecialchars($row->remark);
                                                                                                                                                        } ?></textarea>
                                            </div>
                                            <div class="col-md-12" id="errorremark" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="remarkmsg"></span>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" style="padding-top: 34px;">
                                            <input type="submit" name="upusrsbmt" id="upusrsbmt" value="<?php if (isset($_GET['id'])) {
                                                                                                            echo "UPDATE";
                                                                                                        } else {
                                                                                                            echo "Submit";
                                                                                                        } ?>" class="btn btn-success" style="float:right;margin-right: 20px;margin-bottom: 8px;">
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
            var cs_no = $("#cs_no").val();
            var party_nm = $("#party_nm").val();
            var wtnss_name = $("#wtnss_name").val();
            var wtnss_type = $("#wtnss_type").val();
            var wtnss_ph_no = $("#wtnss_ph_no").val();
            var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var wtnss_email_id = $("#wtnss_email_id").val();
            var attachment = $("#attchmnt").val();
            var wtnss_addrss = $("#wtnss_addrss").val();
            var remark = $("#remark").val();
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
            } else if (wtnss_name == '' || !nameRegex.test(wtnss_name)) {
                $("#wtnss_namemsg").html("! Provide a valid Witness Name");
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
            } else if (attachment === '') {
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
        var party_nm = $('#party_nm').val(); // Get selected party_nm ID
        if (party_nm !== '') {
            // Fetch Party Name
            $.ajax({
                url: 'get_party_dtls.php',
                type: 'POST',
                data: {
                    party_name: party_nm
                }, // Send case_no to fetch case id
                success: function(response) {
                    console.log("Case ID Response: " + response);
                    $('#prty_type').html(response); // Populate Case Id dropdown
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching Case ID: ' + error);
                }
            });

            // Fetch responsible person
            $.ajax({
                url: 'get_party_dtls.php',
                type: 'POST',
                data: {
                    rspnsble_prsn: party_nm
                }, // Send case_no to fetch case id
                success: function(response) {
                    console.log("Responsible Person Response: " + response);
                    $('#prty_rspnsble_prsn').html(response); // Populate Case Id dropdown
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching Case ID: ' + error);
                }
            });

            // Fetch Party Phone Number
            $.ajax({
                url: 'get_party_dtls.php',
                type: 'POST',
                data: {
                    prty_ph_no: party_nm
                }, // Send case_no to fetch case id
                success: function(response) {
                    console.log("Party Phone Number Response: " + response);
                    $('#prty_ph_no').html(response); // Populate Case Id dropdown
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching Case ID: ' + error);
                }
            });

            // Fetch Party Email Id
            $.ajax({
                url: 'get_party_dtls.php',
                type: 'POST',
                data: {
                    prty_email_id: party_nm
                }, // Send case_no to fetch case id
                success: function(response) {
                    console.log("Party Email Id Response: " + response);
                    $('#prty_email_id').html(response); // Populate Case Id dropdown
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching Case ID: ' + error);
                }
            });

            // Fetch Party Address
            $.ajax({
                url: 'get_party_dtls.php',
                type: 'POST',
                data: {
                    prty_addrss: party_nm // Use correct key name as per PHP backend
                },
                success: function(response) {
                    console.log("Party Address Response: " + response);
                    $('#prty_addrss').val(response); // Set response as textarea value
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
        let witnessTypeOptions = $("#witnessTypeOptions").html();

        $(document).on("click", ".Addwtnssdtls", function() {
            let newWitnessDetails = `
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 hdslct appended-block p-0">
                <input type="hidden" name="wtnsId[]" value=""> <!-- Empty ID for new witness -->
                <h5 class="fw-bolder border-bottom">Witness Details:</h5>

                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                    <label>Witness Type:</label>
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

                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                    <label>Witness Name:</label>
                    <input type="text" class="form-control app_wtnss_name" name="wtnss_name[]" placeholder="Enter Witness Name">
                    <span class="error-text error_app_wtnss_name"></span>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                    <label>Witness Phone No:</label>
                    <input type="text" class="form-control app_wtnss_phone" name="wtnss_ph_no[]" placeholder="Enter Phone Number">
                    <span class="error-text error_app_wtnss_phone"></span>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                    <label>Email:</label>
                    <input type="email" class="form-control app_wtnss_email" name="wtnss_email_id[]" placeholder="Enter Email">
                    <span class="error-text error_app_wtnss_email"></span>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                    <label>Address:</label>
                    <textarea class="form-control app_wtnss_addr" name="wtnss_addrss[]" placeholder="Enter Address"></textarea>
                    <span class="error-text error_app_wtnss_addr"></span>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                    <label>Attachment:</label>
                    <input type="file" class="form-control app_attachment" name="attachment[]">
                    <span class="error-text error_app_attachment"></span>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 mt-4">
                    <a href="#" class="btn btn-danger Removewtnssdtls">-</a>
                </div>
            </div>`;

            $("#witnessContainer").append(newWitnessDetails);
            $(".select2").select2();
        });

        $(document).on("click", ".Removewtnssdtls", function() {
            $(this).closest(".form-row").remove();
        });

        // LIVE auto-remove border and error while typing or changing
        $(document).on("input change", ".app_wtnss_type, .app_wtnss_name, .app_wtnss_phone, .app_wtnss_email, .app_wtnss_addr, .app_attachment", function() {
            $(this).removeClass("error-border");
            $(this).next(".error-text").text("");
        });
        // Auto-remove error for Select2 dropdowns
        $(document).on("change", ".app_wtnss_type", function() {
            let select = $(this);
            select.removeClass("error-border");
            select.closest(".col-lg-2").find(".error_app_wtnss_type").text("");
        });

        // FORM SUBMIT VALIDATION
        $("#upusrsbmt").on("click", function(e) {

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
$(document).ready(function() {
  // single delegated handler
  $(document).off('click', '.Removewtnssdtls').on('click', '.Removewtnssdtls', function(e) {
    e.preventDefault();
    e.stopImmediatePropagation(); // prevent other handlers interfering

    var $btn = $(this);
    var $row = $btn.closest('.hdslct'); // your wrapper
    var witnessId = $btn.data('witness-id'); // undefined if not set

    console.log('[remove] clicked, witnessId=', witnessId);

    // If this is an existing DB record (has id) -> ask confirm then AJAX delete
    if (witnessId && witnessId !== '') {
      // explicit confirm result into variable
      var ok = confirm("Are you sure you want to remove this witness?");
      console.log('[remove] confirm result =', ok);
      if (!ok) {
        // user cancelled — do nothing
        return false;
      }

      // user confirmed -> call delete endpoint
      $.ajax({
        url: 'delete_witness.php',
        type: 'POST',
        data: { id: witnessId },
        dataType: 'text',
        success: function(resp) {
          console.log('[remove] delete response:', resp);
          resp = $.trim(resp);
          if (resp === 'success') {
            // optional animation then remove
            $row.slideUp(200, function() { $(this).remove(); });
          } else {
            alert('Failed to delete witness: ' + resp);
          }
        },
        error: function(xhr, status, err) {
          console.error('AJAX error deleting witness:', status, err);
          alert('An error occurred while deleting. Check console for details.');
        }
      });

    } else {
      // New (not saved) row -> remove immediately (no confirm required)
      // If you want confirm for new rows too, add confirm() here.
      $row.slideUp(200, function() { $(this).remove(); });
    }

    return false;
  });
});
</script>

