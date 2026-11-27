<?php 
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include "Rentfunctions.php";
include_once "../../erp_reports/all_activity/function.php";


$db = new Rentfunctions($con);
date_default_timezone_set('Asia/Kolkata');
$datetime = date('Y-m-d H:i:s');
$empid = $_SESSION['ERP_SESS_ID'];

// Enable MySQLi exception throwing for transaction error handling
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// ==========================================
// 1. ADD NEW RENT DETAILS
// ==========================================
if (isset($_POST['rentdtls'])) {

    try {
        // Start Transaction
        mysqli_begin_transaction($con);

        // --- Auto-generate Rent Code ---
        $last_id_qry = mysqli_query($con, "SELECT rent_code FROM rent_entry_details ORDER BY CAST(SUBSTRING_INDEX(rent_code, '/', -1) AS SIGNED) DESC LIMIT 1");
        $count = mysqli_num_rows($last_id_qry);

        if ($count >= 1) {
            $get_last_id = mysqli_fetch_object($last_id_qry);
            $req_auto_id = $get_last_id->rent_code;
            $get_last = explode("/", $req_auto_id);
            $inc_id = $get_last[1] + 1;
        } else {
            $inc_id = '1';
        }

        $rent_code = 'RNT/' . $inc_id;

        // --- Escape Form Inputs ---
        $org_id         = mysqli_real_escape_string($con, $_POST['org_id']);
        $prj_id         = mysqli_real_escape_string($con, $_POST['prj_id']);
        $sp_id          = mysqli_real_escape_string($con, $_POST['sp_id']);
        $req_no         = mysqli_real_escape_string($con, $_POST['req_no']);
        $requirement    = mysqli_real_escape_string($con, $_POST['requirement']);
        $purpose        = mysqli_real_escape_string($con, $_POST['purpose']);
        $rent_rate      = mysqli_real_escape_string($con, $_POST['rent_rate']);
        $pay_mode       = mysqli_real_escape_string($con, $_POST['pay_mode']);

        if ($requirement == 'Machine') {
            $machine_type   = mysqli_real_escape_string($con, $_POST['machine_type']);
            $house_type     = '';
            $house_position = '';
            $locality       = '';
        } else {
            $machine_type   = '';
            $house_type     = mysqli_real_escape_string($con, $_POST['house_type']);
            $house_position = mysqli_real_escape_string($con, $_POST['house_position']);
            $locality       = mysqli_real_escape_string($con, $_POST['locality']);
        }

        $owner_name     = mysqli_real_escape_string($con, $_POST['owner_name']);
        $owner_id       = mysqli_real_escape_string($con, $_POST['owner_id']);
        $owner_cntct_no = mysqli_real_escape_string($con, $_POST['owner_cntct_no']);
        $owner_alt_no   = mysqli_real_escape_string($con, $_POST['owner_alt_no']);
        $owner_email    = mysqli_real_escape_string($con, $_POST['owner_email']);
        $owner_addrs    = mysqli_real_escape_string($con, $_POST['owner_addrs']);
        $rent_start_dt  = mysqli_real_escape_string($con, $_POST['rent_start_dt']);
        $rent_end_dt    = mysqli_real_escape_string($con, $_POST['rent_end_dt']);
        $sd_amount      = mysqli_real_escape_string($con, $_POST['sd_amount']);
        $shape          = mysqli_real_escape_string($con, $_POST['shape']);
        $pymnt_dt       = mysqli_real_escape_string($con, $_POST['pymnt_dt']);
        $due_dt         = mysqli_real_escape_string($con, $_POST['due_dt']);
        $rent_place     = mysqli_real_escape_string($con, $_POST['rent_place']);
        $increment      = mysqli_real_escape_string($con, $_POST['increment']);
        $agrmnt_no      = mysqli_real_escape_string($con, $_POST['agrmnt_no']);
        $agrmnt_dt      = mysqli_real_escape_string($con, $_POST['agrmnt_dt']);
        $pan_no         = mysqli_real_escape_string($con, $_POST['pan_no']);
        $aadhar_no      = mysqli_real_escape_string($con, $_POST['aadhar_no']);

        $pan_attach     = $db->SingleImageUpload("pan_attach");
        $aadhar_attach  = $db->MultipleImageUpload("aadhar_attach");
        $other_attach   = $db->MultipleImageUpload("other_attach");
        $agrmnt_attach  = $db->MultipleImageUpload("agrmnt_attach");

        $created_by     = $_SESSION['ERP_SESS_ID'];
        $created_on     = date('Y-m-d H:i:s');
        $unique_id      = date('ymdhis');

        // --- Calculate EMI Periods ---
        if ($pay_mode == 'Hour')            $emiduration = 365 * 24;
        else if ($pay_mode == 'Day')        $emiduration = 365;
        else if ($pay_mode == 'Week')       $emiduration = 12 * 4;
        else if ($pay_mode == 'Month')      $emiduration = 1;
        else if ($pay_mode == 'Quarterly')  $emiduration = 3;
        else if ($pay_mode == 'Half Yearly')$emiduration = 6;
        else if ($pay_mode == 'Annually')   $emiduration = 12;

        $start = new DateTime($pymnt_dt);
        $start->modify('first day of this month');
        $end = new DateTime($rent_end_dt);
        $end->modify('first day of next month');

        $interval = DateInterval::createFromDateString($emiduration . ' month');
        $period   = new DatePeriod($start, $interval, $end);

        $monthdt = [];
        foreach ($period as $dt) {
            $monthdt[] = $dt->format("m-Y");
        }

        $emidetails = implode(",", $monthdt);
        $ip_address = getUserIpAddr();

        // --- 1. Insert Main Rent Entry ---
        mysqli_query($con, "
            INSERT INTO `rent_entry_details`
            (`rent_code`, `org_id`, `prj_id`, `sp_id`, `req_no`, `requirement`,`purpose`, `rent_rate`, `pay_mode`,
             `machine_type`,`owner_name`, `house_type`, `house_position`, `locality`, `owner_id`, `owner_cntct_no`,
             `owner_alt_no`, `owner_email`, `owner_addrs`, `rent_start_dt`, `rent_end_dt`, `sd_amount`, `shape`,
             `pymnt_dt`, `due_dt`, `rent_place`, `increment`, `agrmnt_no`, `agrmnt_dt`, `agrmnt_attach`, `pan_no`,
             `pan_attach`, `aadhar_no`, `aadhar_attach`, `created_by`, `ent_status`, `created_on`,
             `unique_id`,`emi_details`,`status`,`other_attach`,`ip_address`)
            VALUES
            ('$rent_code', '$org_id', '$prj_id', '$sp_id', '$req_no', '$requirement','$purpose', '$rent_rate', '$pay_mode',
             '$machine_type', '$owner_name', '$house_type', '$house_position', '$locality', '$owner_id', '$owner_cntct_no',
             '$owner_alt_no', '$owner_email', '$owner_addrs', '$rent_start_dt', '$rent_end_dt', '$sd_amount', '$shape',
             '$pymnt_dt', '$due_dt', '$rent_place', '$increment', '$agrmnt_no', '$agrmnt_dt', '$agrmnt_attach', '$pan_no',
             '$pan_attach', '$aadhar_no', '$aadhar_attach', '$created_by', '0', '$created_on', '$unique_id', '$emidetails',
             '1', '$other_attach', '$ip_address')
        ");

        $parent_id = mysqli_insert_id($con);
        $message   = "$rent_code added successfully.";

        // --- 2. Insert Approval History ---
        mysqli_query($con, "
            INSERT INTO `rent_details_approval_history`
            (`parent_id`, `message`, `hold_days`, `created_at`, `created_by`,
             `remark`, `stage_no`, `hold_end_date`, `approve_status`,`ip_address`)
            VALUES
            ('$parent_id', '$message', '0', '$created_on', '$created_by',
             'Request Raised', '0', '0000-00-00', '0','$ip_address')
        ");

        // --- 3. Insert Terms & Conditions ---
        if (isset($_POST['terms_condtn']) && is_array($_POST['terms_condtn'])) {
            foreach ($_POST['terms_condtn'] as $t) {
                $t = mysqli_real_escape_string($con, $t);
                mysqli_query($con, "
                    INSERT INTO rent_entry_terms_cndtn (terms_condtn, status, unique_id)
                    VALUES ('$t', '1', '$unique_id')
                ");
            }
        }

        // --- 4. Insert EMI Details ---
        $period_emi = new DatePeriod($start, $interval, $end);

        foreach ($period_emi as $dt) {
            $date  = DateTime::createFromFormat("Y-m-d", $pymnt_dt);
            $day   = $date->format("d");
            $month = $dt->format("m");
            $year  = $dt->format("Y");

            $RentEMICode = $rent_code . '_' . $day . '/' . $month . '/' . $year;
            $emi_dt      = date("Y-m-d", strtotime("$year-$month-$day"));

            mysqli_query($con, "
                INSERT INTO rent_emi_details
                (`rent_code`,`rent_emi_code`, `unique_id`,`day`,`month`,`year`,
                 `paid_status`,`status`,`payment_date`,`rent_type`,`purpose`,
                 `emi_Status`,`tot_EMI_Value`,`emi_blnce`)
                VALUES
                ('$rent_code','$RentEMICode','$unique_id','$day','$month','$year',
                 '0','1','$emi_dt','$requirement','$purpose',
                 0,'$rent_rate','0')
            ");
        }

        // --- 5. Commit Transaction (Everything succeeded up to here) ---
        mysqli_commit($con);

        // --- Notifications & Log Activity (Outside Transaction Boundary) ---
        $menuurl    = "rent/panel/my_mng_rent_dtls.php";
        $menuid     = getMenuById($con, $menuurl);
        $empid      = $_SESSION['ERP_SESS_ID'];
        $dept_id    = getdeptid($con, $empid);
        $employeeid = getapprover($con, $menuid, '0', '0', $prj_id, $sp_id, $dept_id, $rent_rate, $empid);

        $owner_res  = mysqli_query($con, "SELECT companynm FROM prj_creditor WHERE id='$owner_id'");
        $ownername  = ($owner_row = mysqli_fetch_object($owner_res)) ? $owner_row->companynm : '';

        $notmsg = "Rent Details Code : " . $rent_code . " AND Owner Name : " . $ownername .
                  " Of Rs " . $rent_rate . " Is Pending For Approval In First Stage";

        saveNotice($con, $parent_id, "RENT", '0', $menuurl, $rent_rate, $notmsg, $employeeid, $empid, $created_on);

        $module             = "Rent";
        $sub_module         = "Rent Details";
        $sub_sub_module     = "";
        $sub_sub_sub_module = "";
        $sts_dtls           = "Raised";
        $ipaddress          = $_SERVER['REMOTE_ADDR'];
        $reqbyid            = $_SESSION['ERP_SESS_ID'];
        $module_dtls        = "rent/panel/vw_rent_dtls.php?id=" . $parent_id;

        //storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);

        $_SESSION['msg'] = "Rent Details Added Successfully.";
        echo "<script>window.location.href='my_mng_rent_dtls.php';</script>";
        exit;

    } catch (Exception $e) {
        // Rollback on ANY failure
        mysqli_rollback($con);

        $_SESSION['errmsg'] = "Something Went Wrong: " . $e->getMessage();
        echo "<script>window.location.href='my_mng_rent_dtls.php';</script>";
        exit;
    }
}


// ==========================================
// 2. UPDATE EXISTING RENT DETAILS
// ==========================================
if (isset($_POST['uprentdtls'])) {
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
    try {
        // Start Transaction
        mysqli_begin_transaction($con);

        $id        = mysqli_real_escape_string($con, $_GET['id']);
        $unique_id = mysqli_real_escape_string($con, $_POST['unique_id']);

        // Basic Details
        $org_id      = mysqli_real_escape_string($con, $_POST['org_id']);
        $prj_id      = mysqli_real_escape_string($con, $_POST['prj_id']);
        $sp_id       = mysqli_real_escape_string($con, $_POST['sp_id']);
        $req_no      = mysqli_real_escape_string($con, $_POST['req_no']);
        $requirement = mysqli_real_escape_string($con, $_POST['requirement']);
        $purpose     = mysqli_real_escape_string($con, $_POST['purpose']);

        // House / Machine
        if ($requirement == 'Machine') {
            $machine_type   = mysqli_real_escape_string($con, $_POST['machine_type']);
            $house_type     = '';
            $house_position = '';
            $locality       = '';
        } else {
            $machine_type   = '';
            $house_type     = mysqli_real_escape_string($con, $_POST['house_type']);
            $house_position = mysqli_real_escape_string($con, $_POST['house_position']);
            $locality       = mysqli_real_escape_string($con, $_POST['locality']);
        }

        // Owner Details
        $owner_name     = mysqli_real_escape_string($con, $_POST['owner_name']);
        $owner_id       = mysqli_real_escape_string($con, $_POST['owner_id']);
        $owner_cntct_no = mysqli_real_escape_string($con, $_POST['owner_cntct_no']);
        $owner_alt_no   = mysqli_real_escape_string($con, $_POST['owner_alt_no']);
        $owner_email    = mysqli_real_escape_string($con, $_POST['owner_email']);
        $owner_addrs    = mysqli_real_escape_string($con, $_POST['owner_addrs']);

        // Dates & amounts
        $rent_start_dt = mysqli_real_escape_string($con, $_POST['rent_start_dt']);
        $rent_end_dt   = mysqli_real_escape_string($con, $_POST['rent_end_dt']);
        $sd_amount     = mysqli_real_escape_string($con, $_POST['sd_amount']);
        $shape         = mysqli_real_escape_string($con, $_POST['shape']);
        $pymnt_dt      = mysqli_real_escape_string($con, $_POST['pymnt_dt']);
        $due_dt        = mysqli_real_escape_string($con, $_POST['due_dt']);
        $rent_place    = mysqli_real_escape_string($con, $_POST['rent_place']);
        $increment     = mysqli_real_escape_string($con, $_POST['increment']);
        $agrmnt_no     = mysqli_real_escape_string($con, $_POST['agrmnt_no']);
        $agrmnt_dt     = mysqli_real_escape_string($con, $_POST['agrmnt_dt']);

        // Attachments
        $agrmnt_attach = (!empty($_FILES['agrmnt_attach']['name'][0])) ?
            $db->MultipleImageUpload("agrmnt_attach") : $_POST['old_agrmnt_attach'];

        $pan_no = mysqli_real_escape_string($con, $_POST['pan_no']);
        $pan_attach = (!empty($_FILES['pan_attach']['name'])) ?
            $db->SingleImageUpload("pan_attach") : $_POST['old_pan_attach'];

        $aadhar_no = mysqli_real_escape_string($con, $_POST['aadhar_no']);
        $aadhar_attach = (!empty($_FILES['aadhar_attach']['name'][0])) ?
            $db->MultipleImageUpload("aadhar_attach") : $_POST['old_aadhar_attach'];

        $other_attach = (!empty($_FILES['other_attach']['name'][0])) ?
            $db->MultipleImageUpload("other_attach") : $_POST['old_other_attach'];

        // --- Calculate EMI Duration ---
        $pamodess = mysqli_query($con, "SELECT mode FROM rent_approval WHERE req_no_rt='$req_no'");
        $paymodes = mysqli_fetch_object($pamodess);
        $pay_mode = $paymodes->mode;

        if ($pay_mode == 'Hour')            $emiduration = 24 * 365;
        else if ($pay_mode == 'Day')        $emiduration = 365;
        else if ($pay_mode == 'Week')       $emiduration = 4 * 12;
        else if ($pay_mode == 'Month')      $emiduration = 1;
        else if ($pay_mode == 'Quarterly')  $emiduration = 3;
        else if ($pay_mode == 'Half Yearly')$emiduration = 6;
        else if ($pay_mode == 'Annually')   $emiduration = 12;

        $start    = new DateTime($pymnt_dt);
        $start->modify('first day of this month');
        $end      = new DateTime($rent_end_dt);
        $end->modify('first day of next month');
        $interval = DateInterval::createFromDateString($emiduration . ' month');
        $period   = new DatePeriod($start, $interval, $end);

        $monthdt = [];
        foreach ($period as $dt) {
            $monthdt[] = $dt->format("m-Y");
        }
        $emidetails = implode(",", $monthdt);
        $ip_address = getUserIpAddr();

        // --- 1. Update Main Table ---
        mysqli_query($con, "
            UPDATE rent_entry_details SET
            org_id='$org_id', prj_id='$prj_id', sp_id='$sp_id',
            req_no='$req_no', rent_start_dt='$rent_start_dt', rent_end_dt='$rent_end_dt',
            sd_amount='$sd_amount', shape='$shape', pymnt_dt='$pymnt_dt', due_dt='$due_dt',
            rent_place='$rent_place', agrmnt_no='$agrmnt_no', agrmnt_dt='$agrmnt_dt',
            agrmnt_attach='$agrmnt_attach', pan_no='$pan_no', pan_attach='$pan_attach',
            aadhar_no='$aadhar_no', aadhar_attach='$aadhar_attach',
            emi_details='$emidetails', other_attach='$other_attach',
            ent_status='0', stage_no='0'
            WHERE id='$id'
        ");

        // --- 2. Insert History ---
        $message   = "Rent Details Update successfully.";
        $parent_id = $id;

        mysqli_query($con, "
            INSERT INTO rent_details_approval_history
            (parent_id, message, hold_days, created_at, created_by, remark, stage_no, hold_end_date, approve_status, ip_address)
            VALUES
            ('$parent_id', '$message', '0', NOW(), '" . $_SESSION['ERP_SESS_ID'] . "',
            'Updated and Request Raised', '0', '0000-00-00', '0', '$ip_address')
        ");

        // --- 3. Replace Terms & Conditions ---
        mysqli_query($con, "DELETE FROM rent_entry_terms_cndtn WHERE unique_id='$unique_id'");

        if (isset($_POST['terms_condtn']) && is_array($_POST['terms_condtn'])) {
            foreach ($_POST['terms_condtn'] as $tc) {
                $tc = mysqli_real_escape_string($con, $tc);
                mysqli_query($con, "
                    INSERT INTO rent_entry_terms_cndtn (terms_condtn, status, unique_id)
                    VALUES ('$tc', '1', '$unique_id')
                ");
            }
        }

        // --- 4. Replace EMI Details ---
        mysqli_query($con, "DELETE FROM rent_emi_details WHERE unique_id='$unique_id'");

        $data      = mysqli_query($con, "SELECT rent_code, rent_rate FROM rent_entry_details WHERE id='$id'");
        $fetch     = mysqli_fetch_object($data);
        $rent_code = $fetch->rent_code;
        $rent_rate = $fetch->rent_rate;

        $period2   = new DatePeriod($start, $interval, $end);

        foreach ($period2 as $dt) {
            $date  = DateTime::createFromFormat("Y-m-d", $pymnt_dt);
            if ($date === false) {
        $date = new DateTime($pymnt_dt);
    }
            $day   = $date->format("d");
            $month = $dt->format("m");
            $year  = $dt->format("Y");

            $rent_emi_code = $rent_code . '_' . $day . '/' . $month . '/' . $year;
            $emi_dt        = date("Y-m-d", strtotime("$year-$month-$day"));

            mysqli_query($con, "
                INSERT INTO rent_emi_details
                (rent_code, rent_emi_code, unique_id, day, month, year,
                 paid_status, status, payment_date, rent_type, purpose,
                 emi_Status, tot_EMI_Value, emi_blnce)
                VALUES
                ('$rent_code', '$rent_emi_code', '$unique_id', '$day', '$month', '$year',
                 '0', '1', '$emi_dt', '$requirement', '$purpose',
                 0, '$rent_rate', '0')
            ");
        }

        // --- 5. Commit Transaction ---
        mysqli_commit($con);

        // --- Notifications & Activity Logs (Post Commit) ---
        $menuurl    = "rent/panel/my_mng_rent_dtls.php";
        $menuid     = getMenuById($con, $menuurl);
        $empid      = $_SESSION['ERP_SESS_ID'];
        $dept_id    = getdeptid($con, $empid);

        $rentdetails= mysqli_query($con, "SELECT rent_rate FROM rent_entry_details WHERE id='$id'");
        $rentdtls   = mysqli_fetch_object($rentdetails);
        $reqamount  = $rentdtls->rent_rate;

        $employeeid = getapprover($con, $menuid, '0', '0', $prj_id, $sp_id, $dept_id, $reqamount, $empid);

        $ownerdetails = mysqli_query($con, "SELECT companynm FROM prj_creditor WHERE id='$owner_id'");
        $ownerdtls    = mysqli_fetch_object($ownerdetails);
        $ownername    = $ownerdtls->companynm;

        $notmsg = "Rent Details Having Rent Code : $rent_code Updated AND Owner Name : $ownername Of Rs $rent_rate Is Pending For Approval In First Stage";

        saveNotice($con, $id, "RENT", '0', $menuurl, $reqamount, $notmsg, $employeeid, $empid, date("Y-m-d H:i:s"));

        $module             = "Rent";
        $sub_module         = "Rent Details";
        $sub_sub_module     = "";
        $sub_sub_sub_module = "";
        $sts_dtls           = "Update";
        $ipaddress          = $_SERVER['REMOTE_ADDR'];
        $reqbyid            = $_SESSION['ERP_SESS_ID'];
        $module_dtls        = "rent/panel/vw_rent_aprvl.php?id=" . $id;

      //  storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);

        $_SESSION['msg'] = "Rent Details Updated Successfully.";
        echo "<script>window.location.href='my_mng_rent_dtls.php';</script>";
        exit;

    } catch (Exception $e) {
        // Rollback on update error
        mysqli_rollback($con);

        $_SESSION['errmsg'] = "Update Failed: " . $e->getMessage();
        echo "<script>window.location.href='my_mng_rent_dtls.php';</script>";
        exit;
    }
}

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    $up_ftch = mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`id`='$id'");

    $fetch = mysqli_fetch_object($up_ftch);
}
?>
<title><?php if(isset($_GET['id'])) { echo "Update Details "; } else { echo "Rent Details "; } ?> : Suryam Group</title>


<?php
   $history="-1";
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">

                <h4 class="alert-success fw-bolder p-3 text-center">
                    <?php if(isset($_GET['id'])) { echo "Update Details"; } else { echo "Rent Details" ;} ?>
                    <span class="float-right list_icon">
                        <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <?php if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; } ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <h5 class="fw-bolder border-bottom">Details:</h5>
            </div>
            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                        <div class="form-group">
                            <label for="org_id">Organisation</label>
                            <select name="org_id" class="form-control select2" id="org_id">
                                <?php
                                         if(isset($_GET['id'])) {
                                             echo "<option value='" . $fetch->org_id ."'>" . $fetch->organisation."</option>";
                                         }
                                         ?>
                                <option value="">--Select--</option>
                                <?php
                                         $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' ");
                                         while ($roworg = mysqli_fetch_object($orgn)) {
                                             echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
                                         }
                                         ?>
                            </select>
                            <div class="col-md-12" id="errororg_id" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="org_idmsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                        <div class="form-group">
                            <label for="">Project Name</label>
                            <select name="prj_id" id="projectj_id" class="form-control select2"
                                <?php if(isset($_GET['id'])) { echo "readonly";}?>>
                                <?php if(isset($_GET['id'])) {
                                         echo "<option value='" . $fetch->prj_id ."'>" . $fetch->pname."</option>";
                                         } ?>
                                <option value="">--Select--</option>
                                <?php
                                         $prjc = mysqli_query($con,"SELECT * FROM  `prj_project` WHERE `status` = '1' ");
                                         while ($rowt = mysqli_fetch_object($prjc)) {
                                         echo "<option value='" . $rowt->id ."'>" . $rowt->pname."</option>";
                                         } ?>
                            </select>
                            <div class="col-md-12" id="errorprj_id" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="prj_idmsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                        <div class="form-group">
                            <label for="">Sub Project</label>
                            <select name="sp_id" id="sp_id" class="form-control select2"
                                <?php if(isset($_GET['id'])) { echo "readonly";}?>>
                                <?php if(isset($_GET['id'])) {
                                         echo "<option value='" . $fetch->sp_id ."'>" . $fetch->spname."</option>";
                                         } ?>
                                <option value="">--Select--</option>
                            </select>
                        </div>
                        <div class="col-md-12" id="errorsp_id" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="sp_idmsg"></strong>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                        <div class="form-group">
                            <label for="req_no">Req No.</label>
                            <select name="req_no" id="req_no" class="form-control select2"
                                <?php if(isset($_GET['id'])) { echo "readonly";}?>>
                                <?php if(isset($_GET['id'])) {
                                         echo "<option value='" . $fetch->req_no ."'>" . $fetch->req_no."</option>";
                                         } ?>
                                <option value="">--Select--</option>
                            </select>
                        </div>
                        <div class="col-md-12" id="errorreq_no" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="req_nomsg"></strong>
                        </div>
                    </div>
                </div>
                <script>
                <?php if(isset($_GET['id'])) { ?>
                $(document).ready(function() {
                    var req = $("#req_no").val();
                    var getid = $("#getid").val();
                    $.ajax({
                        url: "get_req_no.php",
                        data: {
                            req_n: req,
                            getid: getid
                        },
                        type: 'POST',
                        success: function(response) {
                            var resp = $.trim(response);
                            $("#req_bind").html(resp);
                        }
                    });
                });
                <?php } ?>
                </script>
                <div class="col-lg-12 col-md-12" id="req_bind"></div>
                <input type="hidden" name="getid" id="getid" value="<?php if(isset($_GET['id'])){ echo $id;} ?>">
                <div class="clearfix"></div>
                <script>

                </script>
                <?php if(isset($_GET['id'])) { ?>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                        <label for="owner_id">Owner Name</label>
                        <select name="owner_id" id="owner_id" class="form-control select2" readonly>
                            <?php
                                     if(isset($_GET['id'])) {
                                         echo "<option value='" . $fetch->owner_id ."' readonly>" . $fetch->companynm."</option>";
                                     }
                                     ?>
                        </select>
                    </div>
                    <div class="col-md-12" id="errorowner_id" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="owner_idmsg"></strong>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <?php
                                $id = $_POST['cmpny'];
                                  $rq_sql = mysqli_query($con,"SELECT * FROM `prj_creditor` WHERE `id`= '$fetch->owner_id' ");
                                  $rq_ftch = mysqli_fetch_object($rq_sql);
                                  
                                     ?>
                        <label for="owner_cntct_no">Owner Contact No.</label>
                        <input type="text" class="form-control" name="owner_cntct_no" id="owner_cntct_no"
                            value="<?php echo $rq_ftch->workph; ?>" placeholder="Contact No." autocomplete="off"
                            readonly="">
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="owner_alt_no">Owner Alternative Contact No.</label>
                        <input type="text" class="form-control" name="owner_alt_no" id="owner_alt_no"
                            value="<?php echo $rq_ftch->mobileno; ?>" placeholder="Alternative Contact No."
                            autocomplete="off" readonly="">
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="owner_email">Owner Email</label>
                        <input type="email" class="form-control" name="owner_email" id="owner_email"
                            value="<?php echo $rq_ftch->cusmail; ?>" placeholder="Email" autocomplete="off" readonly="">
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="owner_addrs">Owner Address</label>
                        <textarea class="form-control" name="owner_addrs" id="owner_addrs" value=""
                            placeholder="Address" autocomplete="off"
                            readonly=""><?php echo $rq_ftch->biladd; ?>,<?php echo $rq_ftch->bilcity; ?>,<?php echo $rq_ftch->bilzip; ?></textarea>
                    </div>
                </div>
                <?php } ?>
                <!-- <div class="form-row" id="ownr_bind"></div> -->
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <h5 class="fw-bolder border-bottom">Rent:</h5>
                </div>
                <div class="form-row">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="rent_start_dt">Rent Start Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                                <input type="text" class="form-control" name="rent_start_dt" id="rent_start_dt"
                                    autocomplete="off" placeholder="Rent Start Date"
                                    value="<?php if(isset($_GET['id'])){ echo $fetch->rent_start_dt;} ?>">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                            <div class="col-md-12" id="errorrent_start_dt" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="rent_start_dtmsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="rent_end_dt">Rent End Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                                <input type="text" class="form-control" name="rent_end_dt" id="rent_end_dt"
                                    autocomplete="off" placeholder="Rent End Date"
                                    value="<?php if(isset($_GET['id'])){ echo $fetch->rent_end_dt;} ?>">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                            <div class="col-md-12" id="errorrent_end_dt" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="rent_end_dtmsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="sd_amount">SD Amount</label>
                            <input type="text" name="sd_amount" id="sd_amount" class="form-control"
                                value="<?php if(isset($_GET['id'])){ echo $fetch->sd_amount;} ?>"
                                placeholder="SD Amount" autocomplete="off" onkeypress="return isNumber(event)">
                            <div class="col-md-12" id="errorsd_amount" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="sd_amountmsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="shape">Shape</label>
                            <select name="shape" id="shape" class="form-control select2">
                                <?php if(isset($_GET['id'])) {
                                         echo "<option value='" . $fetch->shape ."'>" . $fetch->shape."</option>";
                                         } ?>
                                <option value="">--Select--</option>
                                <option value="N/A">N/A</option>
                                <option value="RTGS">RTGS</option>
                                <option value="CASH">CASH</option>
                                <option value="DD">DD</option>
                                <option value="FD">FD</option>
                                <option value="CH">CH</option>
                            </select>
                            <div class="col-md-12" id="errorshape" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="shapemsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="pymnt_dt">Payment Started From</label>
                            <div class='input-group date' id='datetimepicker1'>
                                <input type="text" class="form-control" name="pymnt_dt" id="pymnt_dt" autocomplete="off"
                                    placeholder="Payment Date"
                                    value="<?php if(isset($_GET['id'])){ echo $fetch->pymnt_dt;} ?>">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                            <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="due_dt">Due Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                                <input type="text" class="form-control" name="due_dt" id="due_dt" autocomplete="off"
                                    placeholder="Rent End Date"
                                    value="<?php if(isset($_GET['id'])){ echo $fetch->due_dt; } ?>">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                            <div class="col-md-12" id="errordue_dt" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="due_dtmsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="rent_place">Place</label>
                            <input type="text" name="rent_place" id="rent_place" class="form-control"
                                value="<?php if(isset($_GET['id'])){ echo $fetch->rent_place;} ?>" placeholder="Place"
                                autocomplete="off">
                            <div class="col-md-12" id="errorrent_place" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="rent_placemsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="increment">Increment</label>
                            <input type="text" name="increment" id="increment" class="form-control"
                                value="<?php if(isset($_GET['id'])){ echo $fetch->increment;} ?>"
                                placeholder="Increment" autocomplete="off" onkeypress="return isNumber(event)">
                            <div class="col-md-12" id="errorincrement" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="incrementmsg"></strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="agrmnt_no">Rent Agreement No.</label>
                            <input type="text" name="agrmnt_no" id="agrmnt_no" class="form-control"
                                value="<?php if(isset($_GET['id'])){ echo $fetch->agrmnt_no;} ?>"
                                placeholder="Rent Agreement No." autocomplete="off">
                            <div class="col-md-12" id="erroragrmnt_no" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="agrmnt_nomsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="agrmnt_dt">Agreement Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                                <input type="text" class="form-control" name="agrmnt_dt" id="agrmnt_dt"
                                    autocomplete="off" placeholder="Agreement Date"
                                    value="<?php if(isset($_GET['id'])){ echo $fetch->agrmnt_dt;} ?>">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                            <div class="col-md-12" id="erroragrmnt_dt" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="agrmnt_dtmsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="agrmnt_attach">Agreement Attach <span
                                    style="color: blue; font-size: 10px;">(Multiple Attachment)</span></label>
                            <input type="file" name="agrmnt_attach[]" id="agrmnt_attach" class="form-control" value=""
                                multiple>
                            <?php if(isset($_GET['id'])) { ?>
                            <?php 
                                     $agrmntarr = $fetch->agrmnt_attach;
                                     $expldagrmntarr = explode(",", $agrmntarr);
                                     foreach($expldagrmntarr as $value) { ?>
                            <a href="rent_attachment/<?php echo $value; ?>" target="_blank"><?php echo $value; ?></a><br>
                            <input type="hidden" name="old_agrmnt_attach" value="<?php echo $fetch->agrmnt_attach; ?>"
                                class="form-control">
                            <?php } ?>
                            <?php } ?>
                        </div>
                        <div class="col-md-12" id="erroragrmnt_attach" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="agrmnt_attachmsg"></strong>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="pan_no">Pan No.</label>
                            <input type="text" name="pan_no" id="pan_no" class="form-control"
                                value="<?php if(isset($_GET['id'])){ echo $fetch->pan_no;} ?>" placeholder="Pan No."
                                autocomplete="off">
                        </div>
                        <div class="col-md-12" id="errorpan_no" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="pan_nomsg"></strong>
                        </div>
                    </div>
                </div>
                <div class="form-row">

                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="pan_attach">Pan Attach</label>
                            <input type="file" name="pan_attach" id="pan_attach" class="form-control" value="">
                            <?php if(isset($_GET['id'])) { ?>
                            <span><a href="rent_attachment/<?php echo $fetch->pan_attach;  ?>"
                                    target="_blank"><?php echo $fetch->pan_attach; ?></a></span>
                            <input type="hidden" name="old_pan_attach" value="<?php echo $fetch->pan_attach; ?>"
                                class="form-control">
                            <?php } ?>
                        </div>
                        <div class="col-md-12" id="errorpan_attach" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="pan_attachmsg"></strong>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="aadhar_no">Aadhar No.</label>
                            <input type="text" name="aadhar_no" id="aadhar_no" class="form-control"
                                value="<?php if(isset($_GET['id'])){ echo $fetch->aadhar_no;} ?>"
                                placeholder="Aadhar No.(XXXX XXXX XXXX)" autocomplete="off">
                        </div>
                        <div class="col-md-12" id="erroraad_no" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="adhar_nomsg"></strong>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="aadhar_attach">Aadhar Attach <span
                                    style="color: blue; font-size: 10px;">(Multiple Attachment)</span></label>
                            <input type="file" name="aadhar_attach[]" id="aadhar_attach" class="form-control" value=""
                                multiple>
                            <?php if(isset($_GET['id'])) { ?>
                            <?php 
                                     $aadhrarr = $fetch->aadhar_attach;
                                     $expldaadhrarr = explode(",", $aadhrarr);
                                     foreach($expldaadhrarr as $value) { ?>
                            <a href="rent_attachment/<?php echo $value; ?>"
                                target="_blank"><?php echo $value; ?></a><br>
                            <input type="hidden" name="old_aadhar_attach" value="<?php echo $fetch->aadhar_attach; ?>"
                                class="form-control">
                            <?php } ?>
                            <?php } ?>
                        </div>
                        <div class="col-md-12" id="erroraadh_attach" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="aadh_attachmsg"></strong>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="other_attach[]">Others Attachment <span
                                    style="color: blue; font-size: 10px;">(Multiple Attachment)</span></label>
                            <input type="file" name="other_attach[]" id="other_attach" class="form-control" value=""
                                multiple>
                            <?php if(isset($_GET['id'])) { ?>
                            <?php 
                                     $othrrarr = $fetch->other_attach;
                                     $expldothrrarr = explode(",", $othrrarr);
                                     foreach($expldothrrarr as $value) { ?>
                            <a href="rent_attachment/<?php echo $value; ?>"
                                target="_blank"><?php echo $value; ?></a><br>
                            <input type="hidden" name="old_other_attach" value="<?php echo $fetch->other_attach; ?>"
                                class="form-control">
                            <?php } ?>
                            <?php } ?>
                        </div>
                        <div class="col-md-12" id="errorother_attach[]" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="other_attach[]msg"></strong>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class=" table-responsive">
                        <table class="table table-bordered table-hover" id="nw_tbl">
                            <thead class="bg-dark">
                                <tr>
                                    <th colspan="11">Terms & Conditions</th>
                                    <th>Operations</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!isset($_GET['id'])) { ?>
                                <tr>
                                    <td colspan="11"><input type="text" name="terms_condtn[]" id="terms_condtn"
                                            placeholder="Terms & Conditions" autocomplete="off" class="form-control"
                                            value=""></td>
                                    <td> <button type="button" class="btn btn-primary btn-xs"
                                            id="add_terms"><strong>+</strong></button></td>
                                </tr>
                                <?php } ?>
                                <?php
                                          if(isset($_GET['id'])) {
                                              $cndtn = mysqli_query($con,"SELECT * FROM `rent_entry_terms_cndtn` WHERE `unique_id`='$fetch->unique_id' ");
                                              $k =1;
                                              while($term_ftch= mysqli_fetch_object($cndtn)) {
                                          ?>
                                <tr>
                                    <input type="hidden" name="unique_id" id="unique_id"
                                        value="<?php echo $fetch->unique_id; ?>">
                                    <td colspan="11"><input type="text" name="terms_condtn[]" id="terms_condtn"
                                            placeholder="Terms & Conditions" autocomplete="off" class="form-control"
                                            value="<?php echo $term_ftch->terms_condtn; ?>"></td>
                                    <td>
                                        <?php if($k>1) {?>
                                        <button type="button" class="btn btn-danger btn-xs"
                                            id="rmv"><strong>X</strong></button>
                                        <?php } else { ?>
                                        <button type="button" class="btn btn-primary btn-xs"
                                            id="add_terms"><strong>+</strong></button>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php $k++;} }?>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-12" id="errorterms_condtn" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="terms_condtnmsg"></strong>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <input type="submit"
                        name="<?php if(isset($_GET['id'])){echo "uprentdtls";} else{echo "rentdtls";}?>" id="rentdtls"
                        value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>"
                        class="btn btn-success mr-2" style="float:right;">
                </div>
            </form>
            <p style="padding-top:20px;">&nbsp;</p>
            <!-- //Body Ends Here -->
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<?php include("includes/validationfunction.php"); ?>
<?php 
   function getUserIpAddr(){
      if(!empty($_SERVER['HTTP_CLIENT_IP'])){
            $ip = $_SERVER['HTTP_CLIENT_IP'];
      }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
      }else{
            $ip = $_SERVER['REMOTE_ADDR'];
      }
      return $ip;
   }
?>
