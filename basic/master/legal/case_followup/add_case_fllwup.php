<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');

if (isset($_POST['usrsbmt'])) // Add query
{
    $cs_fllwup_no = mysqli_real_escape_string($con, $_POST['cs_fllwup_no']);
    $cs_fllwp_lawyr = mysqli_real_escape_string($con, $_POST['cs_fllwp_lawyr']);
    $created_on = date('Y-m-d H:i:s');
    $created_by = $_SESSION['ERP_SESS_ID'];
    $status = 1;

    $query = "INSERT INTO `leg_case_followup_dtls`(`cs_fllwup_no`, `cs_fllwp_lawyr`, `created_by`, `created_on`, `status`)VALUES('$cs_fllwup_no', '$cs_fllwp_lawyr', '$created_by', '$created_on', '$status')";
    $sql = mysqli_query($con, $query);
    //$cs_fllwup_ref_id = mysqli_insert_id($con);
    
    if ($sql) {
        $parent_ref_id = mysqli_insert_id($con);
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];

        if (!empty($_POST['cs_fllwup_depndnt'])) {
            foreach ($_POST['cs_fllwup_depndnt'] as $depndnt) {
                $cs_fllwup_depndnt = mysqli_real_escape_string($con, $depndnt);
                $dpndntquery = mysqli_query($con, "INSERT INTO `leg_case_followup_depndt` (`cs_fllwup_ref_id`, `cs_fllwup_depndnt`, `created_by`, `created_on`)VALUES ('$parent_ref_id', '$cs_fllwup_depndnt', '$created_by', '$created_on')");
            }
        }

        if (!empty($_POST['cs_fllwup_wtness'])) {
            foreach ($_POST['cs_fllwup_wtness'] as $witness) {
                $cs_fllwup_wtness = mysqli_real_escape_string($con, $witness);
                $wtnssquery = mysqli_query($con, "INSERT INTO `leg_case_followup_witness` (`cs_fllwup_ref_id`, `cs_fllwup_wtness`, `created_by`, `created_on`)VALUES ('$parent_ref_id', '$cs_fllwup_wtness', '$created_by', '$created_on')");
            }
        }

        // Insert case follow-up outcome
        $date_of_hrng = $_POST['date_of_hrng'];
        $stage_of_hrng = $_POST['stage_of_hrng'];
        $order_type = $_POST['order_type'];
        $order_status = $_POST['order_status'];
        $order_descrptn = $_POST['order_descrptn'];
        $adjrnmnt_descrptn = $_POST['adjrnmnt_descrptn'];
        $case_mode = $_POST['case_mode'];
        $nxt_ordr_date = $_POST['nxt_ordr_date'];
        $case_status = $_POST['case_status'];
        $cs_frwrded_court_nm = $_POST['cs_frwrded_court_nm'];
        $court_nm = $_POST['court_nm'];
        $created_on = date('Y-m-d H:i:s');
        $upload_dir = '../../legal/cs_fllwup_uploads/';
        $attachment_files = [];

        if (!empty($_FILES['doc_sbmttd']['name'][0])) {
            foreach ($_FILES['doc_sbmttd']['name'] as $key => $filename) {
                if (!empty($filename)) {
                    $target_file = $upload_dir . basename($filename);
                    if (move_uploaded_file($_FILES["doc_sbmttd"]["tmp_name"][$key], $target_file)) {
                        $attachment_files[] = $filename;
                    }
                }
            }
        }

        $attachment_files_str = implode(',', $attachment_files);

        $outcm_query = "INSERT INTO `leg_case_fllwup_outcome`(`cs_fllwup_ref_id`, `date_of_hrng`, `stage_of_hrng`, `order_type`, `order_status`, `order_descrptn`,`adjrnmnt_descrptn`, `case_mode`, `nxt_ordr_date`, `case_status`, `cs_frwrded_court_nm`, `court_nm`, `doc_sbmttd`, `created_on`)VALUES('$parent_ref_id', '$date_of_hrng', '$stage_of_hrng', '$order_type', '$order_status', '$order_descrptn','$adjrnmnt_descrptn', '$case_mode', '$nxt_ordr_date', '$case_status', '$cs_frwrded_court_nm', '$court_nm', '$attachment_files_str', '$created_on')";
        
        $outcm_dtls = mysqli_query($con, $outcm_query);

        // Insert into `leg_case_queries_dtls`
        $cnt = count($_POST['reqrd_dcmnts']);
        for ($i = 0; $i < $cnt; $i++) {
            $reqrd_dcmnts = mysqli_real_escape_string($con, $_POST['reqrd_dcmnts'][$i]);
            $rspnsble_wth = mysqli_real_escape_string($con, $_POST['rspnsble_wth'][$i]);
            $cs_query = mysqli_query($con, "INSERT INTO `leg_cs_fllwup_rqrd_dcmnts`(`cs_fllwup_ref_id`, `reqrd_dcmnts`, `rspnsble_wth`, `created_by`, `created_on`)VALUES ('$parent_ref_id', '$reqrd_dcmnts', '$rspnsble_wth', '$created_by', '$created_on')");
        }
        $cnt = count($_POST['queries']);
        for ($i = 0; $i < $cnt; $i++) {
            $queries = mysqli_real_escape_string($con, $_POST['queries'][$i]);
            $qryrspnsble_wth = mysqli_real_escape_string($con, $_POST['qryrspnsble_wth'][$i]);
            $cs_query = mysqli_query($con, "INSERT INTO `leg_cs_fllwup_queries`(`cs_fllwup_ref_id`, `queries`, `qryrspnsble_wth`, `created_by`, `created_on`)VALUES ('$parent_ref_id', '$queries', '$qryrspnsble_wth', '$created_by', '$created_on')");
        }


        $petnr_attendnt = mysqli_real_escape_string($con, $_POST['petnr_attendnt']);
        $lawyer_attendnt = mysqli_real_escape_string($con, $_POST['lawyer_attendnt']);
        $dpendnt_lwyr = mysqli_real_escape_string($con, $_POST['dpendnt_lwyr']);
        $depndnt = mysqli_real_escape_string($con, $_POST['depndnt']);
        $depndnt_wtnss = mysqli_real_escape_string($con, $_POST['depndnt_wtnss']);
        $cntPtnr = count($_POST['petnr_nm']);

        for ($i = 0; $i < $cntPtnr; $i++) {
            $petnr_nm = mysqli_real_escape_string($con, $_POST['petnr_nm'][$i]);
            $petnr_reason = mysqli_real_escape_string($con, $_POST['petnr_reason'][$i]);

            $attndquery = "INSERT INTO `leg_cs_fllwup_petnr_attndnt` (`cs_fllwup_ref_id`, `petnr_attendnt`, `petnr_nm`, `petnr_reason`, `created_by`, `created_on`) VALUES ('$parent_ref_id', '$petnr_attendnt', '$petnr_nm', '$petnr_reason', '$created_by', '$created_on')";
            mysqli_query($con, $attndquery);
        }

        $cntLwyr = count($_POST['lawyr_nm']);
        for ($i = 0; $i < $cntLwyr; $i++) {
            $lawyr_nm = mysqli_real_escape_string($con, $_POST['lawyr_nm'][$i]);
            $lwyr_reason = mysqli_real_escape_string($con, $_POST['lwyr_reason'][$i]);

            $attndquery = "INSERT INTO `leg_cs_fllwup_lwyr_attndnt` (`cs_fllwup_ref_id`, `lawyer_attendnt`, `lawyr_nm`, `lwyr_reason`, `created_by`, `created_on`) VALUES ('$parent_ref_id', '$lawyer_attendnt', '$lawyr_nm', '$lwyr_reason', '$created_by', '$created_on')";
            mysqli_query($con, $attndquery);
        }

        $cntDpndlwyr = count($_POST['dpdnt_lawyr_nm']);
        for ($i = 0; $i < $cntDpndlwyr; $i++) {
            $dpdnt_lawyr_nm = mysqli_real_escape_string($con, $_POST['dpdnt_lawyr_nm'][$i]);
            $dpndnt_lwyr_rsn = mysqli_real_escape_string($con, $_POST['dpndnt_lwyr_rsn'][$i]);

            $attndquery = "INSERT INTO `leg_cs_fllwup_dpndnt_lwyr_attndnt` (`cs_fllwup_ref_id`, `dpendnt_lwyr`, `dpdnt_lawyr_nm`, `dpndnt_lwyr_rsn`, `created_by`, `created_on`) VALUES ('$parent_ref_id', '$dpendnt_lwyr', '$dpdnt_lawyr_nm', '$dpndnt_lwyr_rsn', '$created_by', '$created_on')";
            mysqli_query($con, $attndquery);
        }

        $cntDpndnt = count($_POST['dpndnt_nm']);
        for ($i = 0; $i < $cntDpndnt; $i++) {
            $dpndnt_nm = mysqli_real_escape_string($con, $_POST['dpndnt_nm'][$i]);
            $dpdndnt_resn = mysqli_real_escape_string($con, $_POST['dpdndnt_resn'][$i]);

            $attndquery = "INSERT INTO `leg_cs_fllwup_dpndnt_attndnt` (`cs_fllwup_ref_id`, `depndnt`, `dpndnt_nm`, `dpdndnt_resn`, `created_by`, `created_on`) VALUES ('$parent_ref_id', '$depndnt', '$dpndnt_nm', '$dpdndnt_resn', '$created_by', '$created_on')";
            mysqli_query($con, $attndquery);
        }

        $cntWtnss = count($_POST['wtnss_nm']);
        for ($i = 0; $i < $cntWtnss; $i++) {
            $wtnss_nm = mysqli_real_escape_string($con, $_POST['wtnss_nm'][$i]);
            $wtnss_resn = mysqli_real_escape_string($con, $_POST['wtnss_resn'][$i]);

            $attndquery = "INSERT INTO `leg_cs_fllwup_wtnss_attndnt` (`cs_fllwup_ref_id`, `depndnt_wtnss`, `wtnss_nm`, `wtnss_resn`, `created_by`, `created_on`) VALUES ('$parent_ref_id', '$depndnt_wtnss', '$wtnss_nm', '$wtnss_resn', '$created_by', '$created_on')";
            mysqli_query($con, $attndquery);
        }
        // Insert history
        $message = "New Follow-up is Created Successfully for this Case.";
        $hold_days = "0";
        $hold_end_date = "0000-00-00";
        $remark =  "Request Raised";
        $stage_no = "0";
        $check_status = "0";
        $created_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $deviceID = md5($ip_address . $userAgent);

        $history_query = "INSERT INTO `leg_cs_fllwup_hstry_dtls`(`cs_fllwup_id`, `message`, `hold_days`, `hold_end_date`, `remarks`, `created_by`, `created_on`, `check_status`, `stage_no`, `ip_address`, `device_id`) VALUES ('$parent_ref_id', '$message', '0', '0000-00-00', '$remark', '$created_by', '$created_on', '0', '0', '$ip_address', '$deviceID')";
        $history_sql = mysqli_query($con, $history_query);

        if ($history_sql) {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = "master/legal/case_followup/case_fllwup_list.php";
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
            $notificationmsg = "Case Follow-up No.: " . $cs_fllwup_no . " is Added by :  " . $created_by . "  "; //notification msg
            saveNotice($con, $parent_ref_id, "Case Follow-up No", $_POST['cs_fllwup_no'], $url, $request_amount, $notificationmsg, $reciever, $sessionid, $approval_date);
            //===========Work Flow Notification============
            echo "<script>alert('New Case Follow-up is Added Successfully.')</script>";
            echo "<script>";
            echo "document.location='case_fllwup_list.php'";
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

    .input-group {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .mt {
        margin-top: 21px !important;
    }
</style>
<title>Add Case Follow-up Details : Suryam Group</title>

<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT * FROM `leg_create_case_dtl` WHERE `id`=" . $id);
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
                            <h4 class="text-center fw-bolder">Add Case Follow-up Details</h4>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 panel-title pull-right mt-1">
                            <div class="list_icon text-right">
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <div class="form-row">
                                <div class="col-lg-12">
                                    <h5 class="fw-bolder border-bottom">Case Details:</h5>
                                    <div class="row">
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_id">Case Id:</label>
                                                <select name="cs_id" id="cs_id" class="form-control select2" disabled>
                                                    <?php
                                                    $fetchemp = mysqli_query($con, "SELECT DISTINCT f.id, f.case_id FROM leg_create_case_dtl as f Where f.id =$id");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                        $selected = (isset($_GET['id']) && $fetchemprs->id == $row->cs_id) ? 'selected' : '';
                                                        echo "<option value='" . $fetchemprs->id . "' $selected>" . $fetchemprs->case_id . "</option>";
                                                    ?>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_no">Case No:</label>
                                                <select name="cs_fllwup_no_display" id="cs_fllwup_no" class="form-control select2" disabled>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $id = intval($_GET['id']);

                                                        $getbc = mysqli_query($con, "SELECT DISTINCT `id` AS caseid, `case_no` FROM `leg_create_case_dtl` WHERE `id` = $id");
                                                        $fthbc = mysqli_fetch_object($getbc);

                                                        if ($fthbc) {
                                                            if ($fthbc->caseid != 0) {
                                                                echo "<option value='" . $fthbc->caseid . "'>" . $fthbc->case_no . "</option>";
                                                                // ✅ hidden input outside select
                                                                echo "<input type='hidden' name='cs_fllwup_no' value='" . $fthbc->caseid . "'>";
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_regd_dt">Case Regd. Date:</label>
                                                <select name="cs_regd_dt" id="cs_regd_dt" class="form-control select2" disabled>
                                                    <?php
                                                    $regd_date = "";
                                                    if (isset($_GET['id'])) {
                                                        $id = intval($_GET['id']);
                                                        $getbc = mysqli_query($con, "SELECT DISTINCT `id`, `regd_date` FROM `leg_create_case_dtl` WHERE `id` = $id");
                                                        $fthbc = mysqli_fetch_object($getbc);
                                                        $dt = $fthbc->regd_date;
                                                        $datefomat = getdateformat($con); //D-M-Y
                                                        $dts = date($datefomat, strtotime($dt));
                                                        if ($fthbc) {
                                                            if ($fthbc->id != 0) {
                                                                echo "<option value='" . $dts . "'>" . $dts . "</option>";
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_type">Case Type:</label>
                                                <select name="cs_type" id="cs_type" class="form-control select2" disabled>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $id = mysqli_real_escape_string($con, $_GET['id']); // Secure input

                                                        $getbc = mysqli_query($con, "SELECT DISTINCT f.case_typ_id, d.case_type FROM leg_create_case_dtl AS f INNER JOIN leg_case_type AS d ON f.case_typ_id = d.id Where f.id =$id");

                                                        if ($getbc && mysqli_num_rows($getbc) > 0) {
                                                            while ($fthbc = mysqli_fetch_object($getbc)) {
                                                                echo '<option value="' . htmlspecialchars($fthbc->id) . '" selected>' . htmlspecialchars($fthbc->case_type) . '</option>';
                                                            }
                                                        } else {
                                                            echo '<option value="">No case type found</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_state">State:</label>
                                                <select name="cs_state" id="cs_state" class="form-control select2" disabled>
                                                    <option value="">-- Select State --</option>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $id = mysqli_real_escape_string($con, $_GET['id']); // Secure input
                                                        $getbc = mysqli_query($con, "SELECT DISTINCT d.id AS st_id, d.sname FROM leg_create_case_dtl AS f INNER JOIN prj_state AS d ON f.state_id = d.id Where f.id =$id");
                                                        if ($getbc && mysqli_num_rows($getbc) > 0) {
                                                            while ($fthbc = mysqli_fetch_object($getbc)) {
                                                                echo '<option value="' . htmlspecialchars($fthbc->st_id) . '" selected>' . htmlspecialchars($fthbc->sname) . '</option>';
                                                            }
                                                        } else {
                                                            echo '<option value="">No state found</option>';
                                                        }
                                                    }
                                                    ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_dscrptn">Case Description:</label>
                                                <select name="cs_dscrptn" id="cs_dscrptn" class="form-control select2" disabled>
                                                    <option value="">-- Select Case Description --</option>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $id = mysqli_real_escape_string($con, $_GET['id']); // Secure input
                                                        $getbc = mysqli_query($con, "SELECT DISTINCT id,`case_desc` FROM leg_create_case_dtl Where id =$id");

                                                        if ($getbc && mysqli_num_rows($getbc) > 0) {
                                                            while ($fthbc = mysqli_fetch_object($getbc)) {
                                                                echo '<option value="' . htmlspecialchars($fthbc->id) . '" selected>' . htmlspecialchars($fthbc->case_desc) . '</option>';
                                                            }
                                                        } else {
                                                            echo '<option value="">No state found</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="petner_id">Petitioner ID:</label>
                                                <select name="petner_id" id="petner_id" class="form-control select2" disabled>
                                                    <option value="">-- Select Petitioner ID --</option>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $id = mysqli_real_escape_string($con, $_GET['id']); // Secure input
                                                        $getbc = mysqli_query($con, "SELECT DISTINCT id,`petner_id` FROM leg_create_case_dtl Where id =$id");

                                                        if ($getbc && mysqli_num_rows($getbc) > 0) {
                                                            while ($fthbc = mysqli_fetch_object($getbc)) {
                                                                echo '<option value="' . htmlspecialchars($fthbc->id) . '" selected>' . htmlspecialchars($fthbc->petner_id) . '</option>';
                                                            }
                                                        } else {
                                                            echo '<option value="">No state found</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <?php
                                        if (isset($_GET['id'])) {
                                            $id = mysqli_real_escape_string($con, $_GET['id']);
                                            $getbc = mysqli_query($con, "SELECT DISTINCT y.id, y.dependent FROM leg_create_case_dtl x LEFT JOIN leg_depend_dtl y ON y.create_ref_id = x.id WHERE x.id = $id");

                                            if ($getbc && mysqli_num_rows($getbc) > 0) {
                                                $count = 1;
                                                while ($fthbc = mysqli_fetch_object($getbc)) {
                                                    echo '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="dependent_' . $count . '">Dependent ' . $count . ':</label>
                                                                    <select id="cs_fllwup_depndnt' . $count . '" class="form-control select2" disabled>
                                                                        <option value="">-- Select Dependent ' . $count . ' --</option>
                                                                        <option value="' . htmlspecialchars($fthbc->id) . '" selected>' . htmlspecialchars($fthbc->dependent) . '</option>
                                                                    </select>
                                                                    <input type="hidden" name="cs_fllwup_depndnt[]" value="' . htmlspecialchars($fthbc->id) . '">
                                                                </div>
                                                            </div>';
                                                    $count++;
                                                }
                                            } else {
                                                echo '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="Dependent">Dependent:</label>
                                                                <select class="form-control select2" disabled>
                                                                    <option value="">-- No dependents found --</option>
                                                                </select>
                                                            </div>
                                                        </div>';
                                            }
                                        }
                                        ?>

                                        <?php
                                        if (isset($_GET['id'])) {
                                            $id = mysqli_real_escape_string($con, $_GET['id']);

                                            $query = "SELECT z.wtnss_dtls_id, z.wtnss_name FROM leg_crt_witness x LEFT JOIN leg_create_case_dtl y ON x.cs_no = y.id LEFT JOIN leg_crt_witness_dtls z ON x.id = z.wtnss_dtls_id WHERE x.`status` = '1' AND y.id = '$id'";
                                            $fetch = mysqli_query($con, $query);

                                            if ($fetch && mysqli_num_rows($fetch) > 0) {
                                                $count = 1;
                                                while ($fthbc = mysqli_fetch_object($fetch)) {
                                                    // Check if witness data is valid
                                                    if (!empty($fthbc->wtnss_dtls_id) && !empty($fthbc->wtnss_name)) {
                                                        echo '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="witness_' . $count . '">Witness ' . $count . ':</label>
                                                                    <select id="cs_fllwup_wtness' . $count . '" class="form-control select2" disabled>
                                                                        <option value="">-- Select Witness ' . $count . ' --</option>
                                                                        <option value="' . htmlspecialchars($fthbc->wtnss_dtls_id) . '" selected>' . htmlspecialchars($fthbc->wtnss_name) . '</option>
                                                                    </select>
                                                                    <input type="hidden" name="cs_fllwup_wtness[]" value="' . htmlspecialchars($fthbc->wtnss_dtls_id) . '">
                                                                </div>
                                                            </div>';
                                                    } else {
                                                        echo '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="witness_' . $count . '">Witness ' . $count . ':</label>
                                                                    <select class="form-control select2" disabled>
                                                                        <option value="">-- No valid witness found --</option>
                                                                    </select>
                                                                </div>
                                                            </div>';
                                                    }
                                                    $count++;
                                                }
                                            } else {
                                                echo '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="witnesses">witnesses</label>
                                                    <select class="form-control select2" disabled>
                                                        <option value="">-- No witnesses found --</option>
                                                    </select>
                                                </div>
                                            </div>';
                                            }
                                        }
                                        ?>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_fllwp_lawyr">Lawyer:</label>
                                                <select name="cs_fllwp_lawyr_display" id="cs_fllwp_lawyr" class="form-control select2" disabled>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $id = intval($_GET['id']);
                                                        $getbc = mysqli_query($con, "SELECT DISTINCT d.id AS lwyrid, d.lawyer_name FROM leg_create_case_dtl AS f INNER JOIN leg_create_lawyer AS d ON f.assign_lawyer_id = d.id WHERE f.id = $id");
                                                        $fthbc = mysqli_fetch_object($getbc);

                                                        if ($fthbc && $fthbc->lwyrid != 0) {
                                                            echo "<option value='" . $fthbc->lwyrid . "' selected>" . $fthbc->lawyer_name . "</option>";
                                                            // ✅ hidden field will actually submit the value
                                                            echo "<input type='hidden' name='cs_fllwp_lawyr' value='" . $fthbc->lwyrid . "'>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>


                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="hrng_dt">1st Hearing Date:</label>
                                                <select name="hrng_dt" id="hrng_dt" class="form-control select2" disabled>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $id = intval($_GET['id']);

                                                        $getbc = mysqli_query($con, "SELECT DISTINCT `id`, `hearing_date` FROM `leg_create_case_dtl` WHERE `id` = $id");
                                                        $fthbc = mysqli_fetch_object($getbc);
                                                        $dth = $fthbc->hearing_date;
                                                        $datefomat = getdateformat($con); //D-M-Y
                                                        $dthrng = date($datefomat, strtotime($dth));
                                                        if ($fthbc) {
                                                            if ($fthbc->id != 0) {
                                                                echo "<option value='" . $dthrng . "'>" . $dthrng . "</option>";
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_yr">Case Year:</label>
                                                <select name="cs_yr" id="cs_yr" class="form-control select2" disabled>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $id = intval($_GET['id']);

                                                        $getbc = mysqli_query($con, "SELECT DISTINCT `id`, `case_year` FROM `leg_create_case_dtl` WHERE `id` = $id");
                                                        $fthbc = mysqli_fetch_object($getbc);

                                                        if ($fthbc) {
                                                            if ($fthbc->id != 0) {
                                                                echo "<option value='" . $fthbc->id . "'>" . $fthbc->case_year . "</option>";
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="sctn">Section:</label>
                                                <select name="sctn" id="sctn" class="form-control select2" disabled>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $id = intval($_GET['id']);

                                                        $getbc = mysqli_query($con, "SELECT DISTINCT `id`, `section_name` FROM `leg_create_case_dtl` WHERE `id` = $id");
                                                        $fthbc = mysqli_fetch_object($getbc);

                                                        if ($fthbc) {
                                                            if ($fthbc->id != 0) {
                                                                echo "<option value='" . $fthbc->id . "'>" . $fthbc->section_name . "</option>";
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="ptnr_nm">Petitioner Name:</label>
                                                <select name="ptnr_nm" id="ptnr_nm" class="form-control select2" disabled>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $id = intval($_GET['id']);

                                                        $getbc = mysqli_query($con, "SELECT DISTINCT `id`, `petner_name` FROM `leg_create_case_dtl` WHERE `id` = $id");
                                                        $fthbc = mysqli_fetch_object($getbc);

                                                        if ($fthbc) {
                                                            if ($fthbc->id != 0) {
                                                                echo "<option value='" . $fthbc->id . "'>" . $fthbc->petner_name . "</option>";
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="attchmnt">Attachment:</label>
                                                <?php
                                                if (isset($_GET['id'])) {
                                                    $id = intval($_GET['id']);
                                                    $getbc = mysqli_query($con, "SELECT `atch_file` FROM `leg_create_case_dtl` WHERE `id` = $id");
                                                    $fthbc = mysqli_fetch_object($getbc);

                                                    if ($fthbc && !empty($fthbc->atch_file)) {
                                                        echo "<p><a href='../create_case/fin_attach/" . $fthbc->atch_file . "' target='_blank'>" . $fthbc->atch_file . "</a></p>";
                                                    }
                                                }
                                                ?>
                                                <input type="file" name="attchmnt" id="attchmnt" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-lg-12">
                                    <h5 class="fw-bolder border-bottom">Case Outcome:</h5>
                                    <div class="row">
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="date_of_hrng" class="required">Date Of Hearing:</label>
                                                <input type="date" name="date_of_hrng" id="date_of_hrng" class="form-control" placeholder="YYYY-MM-DD">
                                                <div class="col-md-12" id="errordate_of_hrng" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 11px;" id="date_of_hrngmsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="stage_of_hrng" class="required">Stage of Hearing:</label>
                                                <input type="text" name="stage_of_hrng" placeholder="Enter Stage of Hearing" id="stage_of_hrng" class="form-control">
                                                <div class="col-md-12" id="errorstage_of_hrng" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 11px;" id="stage_of_hrngmsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="order_type" class="required">Order Type:</label>
                                                <input type="text" name="order_type" id="order_type" class="form-control" placeholder="Enter Order Type">
                                                <div class="col-md-12" id="errororder_type" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 11px;" id="order_typemsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="order_status" class="required">Order Status:</label>
                                                <input type="text" name="order_status" id="order_status" class="form-control" placeholder="Enter Order Status">
                                            </div>
                                            <div class="col-md-12" id="errororder_status" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 11px;" id="order_statusmsg"></strong>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="order_descrptn" class="required">Order Description:</label>
                                                <input type="text" name="order_descrptn" id="order_descrptn" class="form-control" placeholder="Enter Order Description">
                                                <div class="col-md-12" id="errororder_descrptn" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 11px;" id="order_descrptnmsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="adjrnmnt_descrptn" class="required">Adjournment Description:</label>
                                                <input type="text" name="adjrnmnt_descrptn" id="adjrnmnt_descrptn" class="form-control" placeholder="Enter Adjournment Description">
                                                <div class="col-md-12" id="erroradjrnmnt_descrptn" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 11px;" id="adjrnmnt_descrptnmsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="case_mode" class="required">Case Mode:</label>
                                                <select name="case_mode" id="case_mode" class="form-control select2">
                                                    <option value="">-- Select Case Mode --</option>
                                                    <option value="Virtual">Virtual</option>
                                                    <option value="Physical">Physical</option>
                                                </select>
                                                <div class="col-md-12" id="errorcase_mode" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 11px;" id="case_modemsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="nxt_ordr_date" class="required">Next order dt.:</label>
                                                <input type="date" name="nxt_ordr_date" id="nxt_ordr_date" class="form-control" placeholder="Enter Next Order Date">
                                                <div class="col-md-12" id="errornxt_ordr_date" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 11px;" id="nxt_ordr_datemsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="case_status" class="required">Case Status:</label>
                                                <select name="case_status" id="case_status" class="form-control select2">
                                                    <option value="">-- Select Case Status --</option>
                                                    <option value="Ongoing">Ongoing</option>
                                                    <option value="Settled">Settled</option>
                                                    <option value="Resolved">Resolved</option>
                                                </select>
                                                <div class="col-md-12" id="errorcase_status" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 11px;" id="case_statusmsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cs_frwrded_court_nm" class="required">Case Forwarded to other court:</label>
                                                <select name="cs_frwrded_court_nm" id="cs_frwrded_court_nm" class="form-control select2" onChange="CourtNameField()">
                                                    <option value="">-- Select any option --</option>
                                                    <option value="yes">Yes</option>
                                                    <option value="no">No</option>
                                                </select>
                                                <div class="col-md-12" id="errorcs_frwrded_court_nm" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 11px;" id="cs_frwrded_court_nmmsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12" id="court_name_field" style="display: none;">
                                            <div class="form-group">
                                                <label for="court_nm" class="required">Court Name:</label>
                                                <select name="court_nm" id="court_nm" class="form-control select2">
                                                    <option value="">-- Select Court Name --</option>
                                                    <?php
                                                    $getCourt = mysqli_query($con, "SELECT DISTINCT `court_name` FROM `leg_create_court` WHERE `status` = '1' ORDER BY `court_name` ASC");
                                                    if ($getCourt && mysqli_num_rows($getCourt) > 0) {
                                                        while ($row = mysqli_fetch_assoc($getCourt)) {
                                                            echo '<option value="' . htmlspecialchars($row['court_name']) . '">' . htmlspecialchars($row['court_name']) . '</option>';
                                                        }
                                                    } else {
                                                        echo '<option value="">No Court Names Found</option>';
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="errorcourt_nm" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 11px;" id="court_nmmsg"></strong>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="row" id="fileInputsContainer">
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="doc_sbmttd" class="required">Documents Submitted:</label>
                                                <div class="input-group">
                                                    <input type="file" name="doc_sbmttd[]" id="doc_sbmttd" class="form-control">
                                                    <button type="button" class="btn btn-primary" id="addFileBtn">+</button>
                                                </div>
                                                <div class="col-md-12" id="errordoc_sbmttd" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 11px;" id="doc_sbmttdmsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-lg-12">
                                    <h5 class="fw-bolder border-bottom">Queries Details:</h5>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" id="documentRow">
                                        <div class="row align-items-end">
                                            <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="reqrd_dcmnts" class="required">Documents required in Next date:</label>
                                                    <input type="text" class="form-control" name="reqrd_dcmnts[]" id="reqrd_dcmnts" placeholder="Enter required document">
                                                    <div class="col-md-12" id="errorreqrd_dcmnts" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="reqrd_dcmntsmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="rspnsble_wth" class="required">Responsible with:</label>
                                                    <div class="input-group">
                                                        <input type="text" name="rspnsble_wth[]" id="rspnsble_wth" class="form-control" placeholder="Enter Responsible with">
                                                        <button type="button" class="btn btn-primary addrespnseBtn">+</button>
                                                    </div>
                                                    <div class="col-md-12" id="errorrspnsble_wth" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="rspnsble_wthmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="" id="ApendR"></div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="row align-items-end" id="queriesRow">
                                            <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="queries" class="required">Queries:</label>
                                                    <textarea name="queries[]" id="queries" class="form-control" placeholder="Enter queries"></textarea>
                                                    <div class="col-md-12" id="errorqueries" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="queriesmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="qryrspnsble_wth" class="required">Responsible with:</label>
                                                    <div class="input-group">
                                                        <input type="text" name="qryrspnsble_wth[]" id="qryrspnsble_wth" class="form-control" placeholder="Enter Responsible with">
                                                        <div class="col-md-12" id="errorqryrspnsble_wth" style="display:none;" align="center">
                                                            <strong style="color:red;font-size: 11px;" id="qryrspnsble_wthmsg"></strong>
                                                        </div>
                                                        <button type="button" class="btn btn-primary addqueriesBtn">+</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="" id="ApendQ"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-lg-12">
                                    <h5 class="fw-bolder border-bottom">Attendiees:</h5>
                                    <div class="row align-items-end">
                                        <div class="col-lg-12">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="petnr_attendnt" class="required">Petitioner Attendant:</label>
                                                    <select name="petnr_attendnt" id="petnr_attendnt" class="form-control select2">
                                                        <option value="">-- Select any option --</option>
                                                        <option value="yes">Yes</option>
                                                        <option value="no">No</option>
                                                    </select>
                                                    <div class="col-md-12" id="errorpetnr_attendnt" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="petnr_attendntmsg"></strong>
                                                    </div>
                                                </div>
                                                <div class="row align-items-end petitioner-row" id="petitioner_container">
                                                    <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="petnr_nm" class="required">Name of Petitioner:</label>
                                                            <input type="text" name="petnr_nm[]" id="petnr_nm" class="form-control" placeholder="Enter Petitioner Name">
                                                            <div class="col-md-12" id="errorpetnr_nm" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 11px;" id="petnr_nmmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="petnr_reason" class="required">Reason:</label>
                                                            <input type="text" name="petnr_reason[]" id="petnr_reason" class="form-control" placeholder="Enter Reason">
                                                            <div class="col-md-12" id="errorpetnr_reason" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 11px;" id="petnr_reasonmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 d-flex align-items-end mt">
                                                        <button type="button" class="btn btn-primary addpetnrBtn">+</button>
                                                    </div>
                                                </div>
                                                <div class="" id="ApendA"></div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="lawyer_attendnt" class="required">Lawyer:</label>
                                                    <select name="lawyer_attendnt" id="lawyer_attendnt" class="form-control select2">
                                                        <option value="">-- Select any option --</option>
                                                        <option value="yes">Yes</option>
                                                        <option value="no">No</option>
                                                    </select>
                                                    <div class="col-md-12" id="errorlawyer_attendnt" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="lawyer_attendntmsg"></strong>
                                                    </div>
                                                </div>
                                                <div class="row align-items-end lawyer-row" id="lawyer_container">
                                                    <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="lawyr_nm" class="required">Name of Lawyer:</label>
                                                            <div class="d-flex">
                                                                <input type="text" name="lawyr_nm[]" id="lawyr_nm" class="form-control" placeholder="Enter Lawyer Name">
                                                            </div>
                                                            <div class="col-md-12" id="errorlawyr_nm" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 11px;" id="lawyr_nmmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label class="required">Reason:</label>
                                                            <input type="text" name="lwyr_reason[]" id="lwyr_reason" class="form-control" placeholder="Enter Reason">
                                                            <div class="col-md-12" id="errorlwyr_reason" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 11px;" id="lwyr_reasonmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 d-flex align-items-end mt">
                                                        <button type="button" class="btn btn-primary addLawyerBtn">+</button>
                                                    </div>
                                                </div>
                                                <div class="" id="ApendB"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row align-items-end">
                                        <div class="col-lg-12">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="dpendnt_lwyr" class="required">Dependent Lawyer:</label>
                                                    <select name="dpendnt_lwyr" id="dpendnt_lwyr" class="form-control select2">
                                                        <option value="">-- Select any option --</option>
                                                        <option value="yes">Yes</option>
                                                        <option value="no">No</option>
                                                    </select>
                                                    <div class="col-md-12" id="errordpendnt_lwyr" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="dpendnt_lwyrmsg"></strong>
                                                    </div>
                                                </div>
                                                <div class="row align-items-end dpndntlawyer-row" id="dpndntlawyer_container">
                                                    <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="dpdnt_lawyr_nm" class="required">Name of Dependent Lawyer:</label>
                                                            <div class="d-flex">
                                                                <input type="text" name="dpdnt_lawyr_nm[]" id="dpdnt_lawyr_nm" class="form-control" placeholder="Enter Dependent Lawyer Name">
                                                            </div>
                                                            <div class="col-md-12" id="errordpdnt_lawyr_nm" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 11px;" id="dpdnt_lawyr_nmmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label class="required">Reason:</label>
                                                            <input type="text" name="dpndnt_lwyr_rsn[]" id="dpndnt_lwyr_rsn" class="form-control" placeholder="Enter Reason">
                                                            <div class="col-md-12" id="errordpndnt_lwyr_rsn" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 11px;" id="dpndnt_lwyr_rsnmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 d-flex align-items-end mt">
                                                        <button type="button" class="btn btn-primary addDpndntLawyerBtn">+</button>
                                                    </div>
                                                </div>
                                                <div class="" id="ApendC"></div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="depndnt" class="required">Dependent:</label>
                                                    <select name="depndnt" id="depndnt" class="form-control select2">
                                                        <option value="">-- Select any option --</option>
                                                        <option value="yes">Yes</option>
                                                        <option value="no">No</option>
                                                    </select>
                                                    <div class="col-md-12" id="errordepndnt" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="depndntmsg"></strong>
                                                    </div>
                                                </div>
                                                <div class="row align-items-end depndnt-row" id="depndnt_container">
                                                    <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="dpndnt_nm" class="required">Name of Dependent:</label>
                                                            <div class="d-flex">
                                                                <input type="text" name="dpndnt_nm[]" id="dpndnt_nm" class="form-control" placeholder="Enter Dependent Name">
                                                            </div>
                                                            <div class="col-md-12" id="errordpndnt_nm" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 11px;" id="dpndnt_nmmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label class="required">Reason:</label>
                                                            <input type="text" name="dpdndnt_resn[]" id="dpdndnt_resn" class="form-control" placeholder="Enter Reason">
                                                            <div class="col-md-12" id="errordpdndnt_resn" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 11px;" id="dpdndnt_resnmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 d-flex align-items-end mt">
                                                        <button type="button" class="btn btn-primary addDpndntBtn">+</button>
                                                    </div>
                                                </div>
                                                <div class="" id="ApendD"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row align-items-end">
                                        <div class="col-lg-12">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="depndnt_wtnss" class="required">Dependent Witness:</label>
                                                    <select name="depndnt_wtnss" id="depndnt_wtnss" class="form-control select2">
                                                        <option value="">-- Select any option --</option>
                                                        <option value="yes">Yes</option>
                                                        <option value="no">No</option>
                                                    </select>
                                                    <div class="col-md-12" id="errordepndnt_wtnss" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="depndnt_wtnssmsg"></strong>
                                                    </div>
                                                </div>
                                                <div class="row align-items-end dpndntwtnss-row" id="dpndntwtnss_container">
                                                    <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label class="required">Name of Witness:</label>
                                                            <div class="d-flex">
                                                                <input type="text" name="wtnss_nm[]" id="wtnss_nm" class="form-control" placeholder="Enter Witness Name">
                                                            </div>
                                                            <div class="col-md-12" id="errorwtnss_nm" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 11px;" id="wtnss_nmmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label class="required">Reason:</label>
                                                            <input type="text" name="wtnss_resn[]" id="wtnss_resn" class="form-control" placeholder="Enter Reason">
                                                            <div class="col-md-12" id="errorwtnss_resn" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 11px;" id=wtnss_resnmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 d-flex align-items-end mt">
                                                        <button type="button" class="btn btn-primary addDpndntWtnssBtn">+</button>
                                                    </div>
                                                </div>
                                                <div class="" id="ApendE"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <input type="submit" name="<?php echo "usrsbmt"; ?>" id="<?php echo "usrsbmt"; ?>" value="<?php echo "Submit"; ?>" class="btn btn-success" style="float:right;margin-right: 20px;margin-bottom: 8px;">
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

            $("input[type='date']").on("input", function() {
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
            var date_of_hrng = $("#date_of_hrng").val();
            var stage_of_hrng = $("#stage_of_hrng").val();
            var order_type = $("#order_type").val();
            var order_status = $("#order_status").val();
            var order_descrptn = $("#order_descrptn").val();
            var adjrnmnt_descrptn = $("#adjrnmnt_descrptn").val();
            var case_mode = $("#case_mode").val();
            var nxt_ordr_date = $("#nxt_ordr_date").val();
            var case_status = $("#case_status").val();
            var cs_frwrded_court_nm = $("#cs_frwrded_court_nm").val().trim().toLowerCase();
            var court_nm = $("#court_nm").val().trim();
            var doc_sbmttd = $("#doc_sbmttd").val();
            var reqrd_dcmnts = $("#reqrd_dcmnts").val();
            var rspnsble_wth = $("#rspnsble_wth").val();
            var queries = $("#queries").val();
            var qryrspnsble_wth = $("#qryrspnsble_wth").val();
            var petnr_attendnt = $("#petnr_attendnt").val().trim().toLowerCase();
            var lawyer_attendnt = $("#lawyer_attendnt").val().trim().toLowerCase();
            var dpendnt_lwyr = $("#dpendnt_lwyr").val().trim().toLowerCase();
            var depndnt = $("#depndnt").val().trim().toLowerCase();
            var depndnt_wtnss = $("#depndnt_wtnss").val().trim().toLowerCase();

            // Checking for Blank Fields.
            if (date_of_hrng == '') {
                $("#date_of_hrngmsg").html("! Choose Date Of hearing");
                $("#errordate_of_hrng").show().delay(6000).fadeOut();
                $('#date_of_hrng').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (stage_of_hrng == '') {
                $("#stage_of_hrngmsg").html("!Enter Stage Number");
                $("#errorstage_of_hrng").show().delay(6000).fadeOut();
                $('#stage_of_hrng').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (order_type == '') {
                $("#order_typemsg").html("! Enter Order Type");
                $("#errororder_type").show().delay(6000).fadeOut();
                $('#order_type').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (order_status == '') {
                $("#order_statusmsg").html("! Enter Order Status");
                $("#errororder_status").show().delay(6000).fadeOut();
                $('#order_status').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (order_descrptn == '') {
                $("#order_descrptnmsg").html("!Enter Order Description");
                $("#errororder_descrptn").show().delay(6000).fadeOut();
                $('#order_descrptn').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (adjrnmnt_descrptn == '') {
                $("#adjrnmnt_descrptnmsg").html("! Mention The Adjournment Description");
                $("#erroradjrnmnt_descrptn").show().delay(6000).fadeOut();
                $('#adjrnmnt_descrptn').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (case_mode == '') {
                $("#case_modemsg").html("!Select Case Mode");
                $("#errorcase_mode").show().delay(6000).fadeOut();
                $('#case_mode').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (nxt_ordr_date == '') {
                $("#nxt_ordr_datemsg").html("!Select Next Order Date");
                $("#errornxt_ordr_date").show().delay(6000).fadeOut();
                $('#nxt_ordr_date').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (case_status == '') {
                $("#case_statusmsg").html("!Select Case Status");
                $("#errorcase_status").show().delay(6000).fadeOut();
                $('#case_status').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (cs_frwrded_court_nm === '') {
                $("#cs_frwrded_court_nmmsg").html("!Select Court");
                $("#errorcs_frwrded_court_nm").show().delay(6000).fadeOut();
                $('#cs_frwrded_court_nm').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (cs_frwrded_court_nm === 'yes' && court_nm === '') {
                $("#court_nmmsg").html("!Select Court");
                $("#errorcourt_nm").show().delay(6000).fadeOut();
                $('#court_nm').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (doc_sbmttd == '') {
                $("#doc_sbmttdmsg").html("! Provide The Attachment");
                $("#errordoc_sbmttd").show().delay(6000).fadeOut();
                $('#doc_sbmttd').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (reqrd_dcmnts == '') {
                $("#reqrd_dcmntsmsg").html("!Enter the required documents");
                $("#errorreqrd_dcmnts").show().delay(6000).fadeOut();
                $('#reqrd_dcmnts').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (rspnsble_wth == '') {
                $("#rspnsble_wthmsg").html("!Enter the Responsible Person");
                $("#errorrspnsble_wth").show().delay(6000).fadeOut();
                $('#reqrd_dcmnts').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (queries == '') {
                $("#queriesmsg").html("!Enter your query");
                $("#errorqueries").show().delay(6000).fadeOut();
                $('#queries').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (qryrspnsble_wth == '') {
                $("#qryrspnsble_wthmsg").html("!Enter the Responsible Person");
                $("#errorqryrspnsble_wth").show().delay(6000).fadeOut();
                $('#qryrspnsble_wth').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (petnr_attendnt == '') {
                $("#petnr_attendntmsg").html("!Select Option for Petitioner Attendant");
                $("#errorpetnr_attendnt").show().delay(6000).fadeOut();
                $('#petnr_attendnt').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (lawyer_attendnt == '') {
                $("#lawyer_attendntmsg").html("!Select Option for Lawyer Attendant");
                $("#errorlawyer_attendnt").show().delay(6000).fadeOut();
                $('#lawyer_attendnt').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (dpendnt_lwyr == '') {
                $("#dpendnt_lwyrmsg").html("!Select Option for Dependent Lawyer Attendant");
                $("#errordpendnt_lwyr").show().delay(6000).fadeOut();
                $('#dpendnt_lwyr').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (depndnt == '') {
                $("#depndntmsg").html("!Select Option for Dependent Attendant");
                $("#errordepndnt").show().delay(6000).fadeOut();
                $('#depndnt').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (depndnt_wtnss == '') {
                $("#depndnt_wtnssmsg").html("!Select Option for Dependent Witness");
                $("#errordepndnt_wtnss").show().delay(6000).fadeOut();
                $('#depndnt_wtnss').css("border", "1px solid #ec1313").focus();
                return false;
            } else {
                return true;
            }
        });
    });

    function CourtNameField() {
        var caseMode = document.getElementById("cs_frwrded_court_nm").value;
        var courtNameField = document.getElementById("court_name_field");

        if (caseMode === "yes") {
            courtNameField.style.display = "block";
        } else {
            courtNameField.style.display = "none";
        }
    }


    $(document).ready(function() {
        $("#addFileBtn").click(function() {
            $("#fileInputsContainer").append(`
            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 fileInputGroup">
                <div class="form-group">
                    <label for="doc_sbmttd" class="required">Documents Submitted:</label>
                    <div class="input-group">
                        <input type="file" name="doc_sbmttd[]" class="form-control">
                        <button type="button" class="btn btn-danger removeFileBtn">-</button>
                    </div>
                </div>
            </div>
        `);
        });
        $(document).on("click", ".removeFileBtn", function() {
            $(this).closest(".fileInputGroup").remove();
        });
    });

    $(document).ready(function() {
        // Add document row
        $(document).on("click", ".addrespnseBtn", function() {
            let docValue = $(this).closest(".row").find("input[name='reqrd_dcmnts[]']").last().val().trim();
            let respValue = $(this).closest(".row").find("input[name='rspnsble_wth[]']").last().val().trim();

            if (docValue !== "" && respValue !== "") {
                $("#ApendR").append(`
            <div class="row align-items-end addedRow">
                <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="reqrd_dcmnts" class="required">Documents required in Next date:</label>
                        <input type="text" class="form-control" name="reqrd_dcmnts[]" placeholder="Enter required document">
                    </div>
                </div>
                <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="rspnsble_wth" class="required">Responsible with:</label>
                        <div class="input-group">
                            <input type="text" name="rspnsble_wth[]" class="form-control" placeholder="Enter Responsible with">
                            <button type="button" class="btn btn-danger removeBtn">-</button>
                        </div>
                    </div>
                </div>
            </div>
            `);
            } else {
                alert("Please enter both Document Name and Responsible Person before adding more.");
            }
        });

        // Add queries row
        $(document).on("click", ".addqueriesBtn", function() {
            let queryValue = $(this).closest(".row").find("textarea[name='queries[]']").last().val().trim();
            let respQueryValue = $(this).closest(".row").find("input[name='qryrspnsble_wth[]']").last().val().trim();

            if (queryValue !== "" && respQueryValue !== "") {
                $("#ApendQ").append(`
            <div class="row align-items-end addedRow">
                <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="queries" class="required">Queries:</label>
                        <textarea name="queries[]" class="form-control" placeholder="Enter queries"></textarea>
                    </div>
                </div>
                <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="qryrspnsble_wth" class="required">Responsible with:</label>
                        <div class="input-group">
                            <input type="text" name="qryrspnsble_wth[]" class="form-control" placeholder="Enter Responsible with">
                            <button type="button" class="btn btn-danger removeBtn">-</button>
                        </div>
                    </div>
                </div>
            </div>
            `);
            } else {
                alert("Please enter both Query and Responsible Person before adding more.");
            }
        });

        // Remove button functionality
        $(document).on("click", ".removeBtn", function() {
            $(this).closest(".addedRow").remove();
        });
    });
</script>
<script>
    $(document).ready(function() {
        $(".petitioner-row").hide();
        $("#petnr_attendnt").change(function() {
            if ($(this).val() === "yes") {
                $(".petitioner-row:first").show();
            } else {
                $(".petitioner-row").hide();
                $("#petitioner_container .petitioner-row:not(:first)").remove();
            }
        });

        $(document).on("click", ".addpetnrBtn", function() {
            let newFields = `
        <div class="row petitioner-row">
            <!-- Petitioner Name -->
            <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="petnr_nm" class="required">Name of Petitioner:</label>
                    <div class="input-group">
                        <input type="text" name="petnr_nm[]" class="form-control me-2" placeholder="Enter Petitioner Name">
                    </div>
                </div>
            </div>

            <!-- Reason -->
            <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="petnr_reason" class="required">Reason:</label>
                    <div class="input-group">
                        <input type="text" name="petnr_reason[]" class="form-control" placeholder="Enter Reason">
                    </div>
                </div>
            </div>

            <!-- Remove (-) Button -->
            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12 d-flex align-items-end mt">
                <button type="button" class="btn btn-danger removeAttndntBtn">-</button>
            </div>
        </div>
        `;
            $("#ApendA").append(newFields);
        });

        $(document).on("click", ".removeAttndntBtn", function() {
            $(this).closest(".petitioner-row").remove();
        });

        $(".lawyer-row").hide();
        $("#lawyer_attendnt").change(function() {
            if ($(this).val() === "yes") {
                $(".lawyer-row:first").show();
            } else {
                $(".lawyer-row").hide();
                $("#lawyer_container .lawyer-row:not(:first)").remove();
            }
        });

        $(document).on("click", ".addLawyerBtn", function() {
            let newFields = `
        <div class="row lawyer-row">
            <!-- Petitioner Name -->
            <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="lawyr_nm" class="required">Name of Lawyer:</label>
                    <div class="d-flex">
                        <input type="text" name="lawyr_nm[]" class="form-control" placeholder="Enter Lawyer Name">
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label class="required">Reason:</label>
                    <input type="text" name="lwyr_reason[]" id="lwyr_reason" class="form-control" placeholder="Enter Reason">
                </div>
            </div>

            <!-- Remove (-) Button -->
            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12 d-flex align-items-end mt">
                <button type="button" class="btn btn-danger removeLawyerBtn">-</button>
            </div>
        </div>
        `;
            $("#ApendB").append(newFields);
        });

        $(document).on("click", ".removeLawyerBtn", function() {
            $(this).closest(".lawyer-row").remove();
        });

        $(".dpndntlawyer-row").hide();
        $("#dpendnt_lwyr").change(function() {
            if ($(this).val() === "yes") {
                $(".dpndntlawyer-row:first").show();
            } else {
                $(".dpndntlawyer-row").hide();
                $("#dpndntlawyer_container .dpndntlawyer-row:not(:first)").remove();
            }
        });

        $(document).on("click", ".addDpndntLawyerBtn", function() {
            let newFields = `
        <div class="row dpndntlawyer-row">
            <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="dpdnt_lawyr_nm" class="required">Name of Dependent Lawyer:</label>
                    <div class="d-flex">
                        <input type="text" name="dpdnt_lawyr_nm[]" class="form-control" placeholder="Enter Dependent Lawyer Name">
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label class="required">Reason:</label>
                    <input type="text" name="dpndnt_lwyr_rsn[]" id="dpndnt_lwyr_rsn" class="form-control" placeholder="Enter Reason">
                </div>
            </div>
            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12 d-flex align-items-end mt">
                <button type="button" class="btn btn-danger removeDpndntLawyerBtn">-</button>
            </div>
        </div>
        `;
            $("#ApendC").append(newFields);
        });

        $(document).on("click", ".removeDpndntLawyerBtn", function() {
            $(this).closest(".dpndntlawyer-row").remove();
        });

        $(".depndnt-row").hide();
        $("#depndnt").change(function() {
            if ($(this).val() === "yes") {
                $(".depndnt-row:first").show();
            } else {
                $(".depndnt-row").hide();
                $("#depndnt_container .depndnt-row:not(:first)").remove();
            }
        });
        $(document).on("click", ".addDpndntBtn", function() {
            let newFields = `
        <div class="row depndnt-row">
        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="dpndnt_nm" class="required">Name of Dependent:</label>
                <div class="d-flex">
                    <input type="text" name="dpndnt_nm[]" class="form-control" placeholder="Enter Dependent Name">
                </div>
            </div>
        </div>
        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
                <label class="required">Reason:</label>
                <input type="text" name="dpdndnt_resn[]" id="dpdndnt_resn" class="form-control" placeholder="Enter Reason">
            </div>
        </div>
        <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12 d-flex align-items-end mt">
                <button type="button" class="btn btn-danger removeDepndntBtn">-</button>
        </div>
        </div>
        `;
            $("#ApendD").append(newFields);
        });

        $(document).on("click", ".removeDepndntBtn", function() {
            $(this).closest(".depndnt-row").remove();
        });

        $(".dpndntwtnss-row").hide();
        $("#depndnt_wtnss").change(function() {
            if ($(this).val() === "yes") {
                $(".dpndntwtnss-row:first").show();
            } else {
                $(".dpndntwtnss-row").hide();
                $("#dpndntwtnss_container .dpndntwtnss-row:not(:first)").remove();
            }
        });
        $(document).on("click", ".addDpndntWtnssBtn", function() {
            let newFields = `
        <div class="row dpndntwtnss-row">
        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
                <label class="required">Name of Witness:</label>
                <div class="d-flex">
                    <input type="text" name="wtnss_nm[]" id="wtnss_nm" class="form-control" placeholder="Enter Witness Name">
                </div>
            </div>
        </div>
        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
                <label class="required">Reason:</label>
                <input type="text" name="wtnss_resn[]" id="wtnss_resn" class="form-control" placeholder="Enter Reason">
            </div>
        </div>
        <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12 d-flex align-items-end mt">
            <button type="button" class="btn btn-danger removeDepndntWtnssBtn">-</button>
        </div>
        </div>
        `;
            $("#ApendE").append(newFields);
        });

        $(document).on("click", ".removeDepndntWtnssBtn", function() {
            $(this).closest(".dpndntwtnss-row").remove();
        });
    });
</script>