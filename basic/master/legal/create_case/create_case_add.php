<?php
require_once "../../../auth.php";
require_once "../../../config.php";
include_once('../../../workflownotif.php');  // Workflow Notification 
include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
require_once "../../../new_header.php";

?>
<title>
    <?php 
    if (isset($_GET["id"])) {
        echo "Create Case Type Form :";
    } else {
        echo "Create Case Type :";
    } ?> : Suryam Group
</title>

<style>
    .form-group.mp {
        display: flex;
        justify-content: space-around;
    }
        .required::after {
        content: '*';
        margin-left: 3px;
        color: inherit;  /* Take color from parent */
    }
</style>

<?php
$menulink_url = 'master/legal/create_case/create_case_ForApproval.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
$prsnid = $_SESSION['ERP_SESS_ID']; //- session id 
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
$deptid = getdeptid($con, $prsnid); //- department id

// $history="-1";

$last_id_qry = mysqli_query($con, "SELECT `id` FROM `leg_create_case_dtl` ORDER BY `id` DESC LIMIT 1;");
$last_id_chk = mysqli_fetch_assoc($last_id_qry);
if ($last_id_chk) {
    if (strpos($last_id_chk['id'], 'CASE') === 0) {
        $last_numeric_id = intval(substr($last_id_chk['id'], 4));
    } else {
        $last_numeric_id = intval($last_id_chk['id']);
    }
    $new_numeric_id = $last_numeric_id + 1;
} else {
    $new_numeric_id = 1;
}
$case_id = "CASE" . str_pad($new_numeric_id, 4, "0", STR_PAD_LEFT);

$id = isset($_GET["id"]) ? $_GET["id"] : "";

if (isset($_POST['submit_crtcase'])) {     // Add query
    // print_r($_POST); exit();

    $case_num = $_POST['case_num'];
    // $case_id = $_POST['case_id'];
    $regd_date = $_POST['regd_date'];
    $regd_dt = DateTime::createFromFormat('d/m/Y', $regd_date)->format('Y-m-d');
    $year_id = $_POST['year_id'];
    $crt_case_type = $_POST['crt_case_type'];
    $sec_box = $_POST['sec_box'];
    $state = $_POST['state'];
    $court_type = $_POST['court_type'];
    $lawyer_type = $_POST['lawyer_type'];
    $ptnior_name = $_POST['ptnior_name'];
    $ptnior_id = $_POST['ptnior_id'];
    $hearing_date = $_POST['hearing_date']; // Example input: 14/02/2025
    // Convert from DD/MM/YYYY to Y-m-d
    $hearing_dt = DateTime::createFromFormat('d/m/Y', $hearing_date)->format('Y-m-d');
    $file_attach = $_POST['file_attach'];
    $crtcase_desc = $_POST['crtcase_desc'];
    $created_by = $_SESSION["ERP_SESS_ID"];
    $created_on = date('Y-m-d H:i:s A');
    $approve_status = 0;
    $approved_by = 0;
    $apprv_stage = 0;
    $remarks = $_POST['remark'];
    $message_his = "Create case Party Added Successfully";
    $remark = 'Request Raised';


    if (!empty($_FILES["atch_file"]["name"])) {
        $ext = pathinfo($_FILES["atch_file"]["name"], PATHINFO_EXTENSION);
        $atch_file = time() . rand(1000, 9999) . "." . $ext;
        $upl = move_uploaded_file($_FILES["atch_file"]["tmp_name"], "fin_attach/" . $atch_file);
    }


    $sql = mysqli_query($con, "INSERT INTO leg_create_case_dtl (case_no, case_id, regd_date, case_year,case_typ_id, state_id, court_id, section_name, assign_lawyer_id, petner_name, petner_id, hearing_date,atch_file,  case_desc, created_by,created_on, approve_status, apprv_stage, approved_by, `remark`) VALUES ('$case_num','$case_id','$regd_dt','$year_id','$crt_case_type','$state','$court_type','$sec_box','$lawyer_type','$ptnior_name','$ptnior_id','$hearing_dt','$atch_file','$crtcase_desc','$created_by','$created_on','$approve_status','$apprv_stage','$approved_by','$remarks')");

    $lstid = mysqli_insert_id($con);

    $squeryl = mysqli_query($con, "INSERT INTO `leg_create_history_dtl`(`create_ref_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`,hold_days,hold_end_date) VALUES ('$lstid','$remarks','$prsnid','$created_on','$approve_status','$remark','$apprv_stage','$ip_address','','')");

    // Party Type
    $crt_count = count($_POST['crt_party_name']);

    for ($z = 0; $z < $crt_count; $z++) {

        $crt_party_name = $_POST['crt_party_name'][$z];

        $prty_typ = $_POST['prty_typ'][$z];
        $prty_id = $_POST['prty_id'][$z];
        $rspnsble_prs = $_POST['rspnsble_prs'][$z];

        $phone_no = $_POST['phone_no'][$z];

        $prty_email_id = $_POST['prty_email_id'][$z];

        $prty_addrss = $_POST['prty_addrss'][$z];
        $sql_query = mysqli_query($con, "INSERT INTO `leg_create_case_party`(create_ref_id,party_id,party_name, party_type, respn_prsn, crt_phone_no,crt_email_id,crt_addrss) VALUES ('$lstid','$prty_id','$crt_party_name','$prty_typ','$rspnsble_prs','$phone_no','$prty_email_id','$prty_addrss')");
    }
    // Dependent
    $dpnd_count = count($_POST['dependent_typ']);

    for ($m = 0; $m < $dpnd_count; $m++) {

        $dependent = $_POST['dependent_typ'][$m];

        $dependent_name = $_POST['dependent_name'][$m];

        $phone_num = $_POST['phone_num'][$m];

        $email_id = $_POST['email_id'][$m];

        $address = $_POST['address'][$m];


        $sql_qry = mysqli_query($con, "INSERT INTO `leg_depend_dtl`(create_ref_id,dependent, depdant_name, phone_no, crt_email_id,crt_addrss) VALUES ('$lstid','$dependent','$dependent_name','$phone_num','$email_id','$address')");
    }
    //  Other Details
    $dtls_count = count($_POST['details_name']);

    for ($l = 0; $l < $dtls_count; $l++) {

        $details_name = $_POST['details_name'][$l];

        $description = $_POST['description'][$l];


        $sql1 = mysqli_query($con, "INSERT INTO `leg_dtls_desc`(create_ref_id, dtls_name, descript) VALUES ('$lstid','$details_name','$description')");
    }

    if ($sql) {
        $get_tbl = "leg_create_history_dtl";
        $frngky = "create_ref_id";
        $main_id = "id";
        $frntbl_app = "approve_by";
        $frntbl_sts = "status";
        $frntbl_stg = "apvl_stage";
        $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, '', '', $deptid, '', $get_tbl, $frngky, $main_id, $frntbl_app, $frntbl_sts, $prsnid, $frntbl_stg);

        $approver_ids = explode(',', $employeeid);
        $notificationmsg = "New Create Case ID : " .  $case_id  . " is Added By  " . $_SESSION['ERP_SESS_FULLNAME'] . "  and is Pending for Approval from your Side";


        //print_r($approver_ids);exit;
        foreach ($approver_ids as $approver_id) {
            saveNotice($con, $lstid, "Create Case", "", "master/legal/create_case/create_case_ForApproval.php", "", $notificationmsg, $approver_id, $prsnid, $created_on);
        }
?>
        <script>
            alert("Create case submited successfully .!");
        </script>
    <?php
        echo '<script>location.href="create_case.php"</script>';
    } else {
    ?>
        <script>
            alert("Please try again...!");
        </script>
<?php
    }
}
?>
<?php


if (isset($_POST['update_crtcase'])) {      // Add query
    // print_r($_POST); exit();

    $case_num = $_POST['case_num'];
    $case_upid = $_POST['case_id'];
    $regd_date = $_POST['regd_date'];
    $regd_dt = DateTime::createFromFormat('d/m/Y', $regd_date)->format('Y-m-d');
    $year_id = $_POST['year_id'];
    $crt_case_type = $_POST['crt_case_type'];
    $sec_box = $_POST['sec_box'];
    $state = $_POST['state'];
    $court_type = $_POST['court_type'];
    $lawyer_type = $_POST['lawyer_type'];
    $ptnior_name = $_POST['ptnior_name'];
    $ptnior_id = $_POST['ptnior_id'];
    $hearing_date = $_POST['hearing_date']; // Example input: 14/02/2025
    // Convert from DD/MM/YYYY to Y-m-d
    $hearing_dt = DateTime::createFromFormat('d/m/Y', $hearing_date)->format('Y-m-d');
    $crtcase_desc = $_POST['crtcase_desc'];
    $created_by = $_SESSION["ERP_SESS_ID"];
    $created_on = date('Y-m-d H:i:s A');
    $approve_status = 0;
    $approved_by = 0;
    $apprv_stage = 0;
    $remarks = $_POST['remark'];
    $message_his = "Create Case Updated Successfully";
    $remark = 'Request Updated';

    if (!empty($_FILES["atch_file"]["name"])) {
        $ext = pathinfo($_FILES["atch_file"]["name"], PATHINFO_EXTENSION);
        $atch_file = time() . rand(1000, 9999) . "." . $ext;
        $upl = move_uploaded_file($_FILES["atch_file"]["tmp_name"], "fin_attach/" . $atch_file);
    }
    if ($atch_file != '') {
        $up = "UPDATE `leg_create_case_dtl` SET `case_no`='$case_num',`regd_date`='$regd_dt',`case_year`='$year_id', `case_typ_id` = '$crt_case_type', `section_name` = '$sec_box',  `state_id` = '$state',  `court_id` = '$court_type',  `assign_lawyer_id` = '$lawyer_type',  `petner_name` = '$ptnior_name',  `petner_id` = '$ptnior_id',  `hearing_date` = '$hearing_dt', atch_file ='$atch_file',`case_desc`='$crtcase_desc', `created_on`='$created_on',`created_by`='$created_by',`approve_status`='$approve_status',`apprv_stage`='$apprv_stage',`approved_by`='$approved_by',`remark`='$remarks' WHERE `id` ='$id' ";
    } else {
        $up = "UPDATE `leg_create_case_dtl` SET `case_no`='$case_num',`regd_date`='$regd_dt',`case_year`='$year_id', `case_typ_id` = '$crt_case_type', `section_name` = '$sec_box',  `state_id` = '$state',  `court_id` = '$court_type',  `assign_lawyer_id` = '$lawyer_type',  `petner_name` = '$ptnior_name',  `petner_id` = '$ptnior_id',  `hearing_date` = '$hearing_dt',`case_desc`='$crtcase_desc', `created_on`='$created_on',`created_by`='$created_by',`approve_status`='$approve_status',`apprv_stage`='$apprv_stage',`approved_by`='$approved_by',`remark`='$remarks' WHERE `id` ='$id' ";
    }

    $upsql = mysqli_query($con, $up);

    // Update Party Type
    $crt_count = count($_POST['crt_party_name']);
    //   echo "hello". $crt_count;

    for ($i = 0; $i < $crt_count; $i++) {
        if (isset($_POST['mat_en'][$i])) {
            $get_id_pa = $_POST['mat_en'][$i];

            $prty_id = $_POST['prty_id'][$i];

            $crt_party_name = $_POST['crt_party_name'][$i];

            $prty_typ = $_POST['prty_typ'][$i];

            $rspnsble_prs = $_POST['rspnsble_prs'][$i];

            $phone_no = $_POST['phone_no'][$i];

            $prty_email_id = $_POST['prty_email_id'][$i];

            $prty_addrss = $_POST['prty_addrss'][$i];

            $upquery = "UPDATE `leg_create_case_party` SET `party_id`='$prty_id',`party_name`='$crt_party_name',`party_type`='$prty_typ',`respn_prsn`='$rspnsble_prs', `crt_phone_no` = '$phone_no', `crt_email_id` = '$prty_email_id',`crt_addrss`= '$prty_addrss' WHERE create_ref_id ='$id' AND id='$get_id_pa'";

            $upsql = mysqli_query($con, $upquery);
        } else {
            $prty_id = $_POST['prty_id'][$i];

            $crt_party_name = $_POST['crt_party_name'][$i];

            $prty_typ = $_POST['prty_typ'][$i];

            $rspnsble_prs = $_POST['rspnsble_prs'][$i];

            $phone_no = $_POST['phone_no'][$i];

            $prty_email_id = $_POST['prty_email_id'][$i];

            $prty_addrss = $_POST['prty_addrss'][$i];

            $sql_query = mysqli_query($con, "INSERT INTO `leg_create_case_party`(create_ref_id,party_id,party_name, party_type, respn_prsn, crt_phone_no,crt_email_id,crt_addrss) VALUES ('$id','$prty_id','$crt_party_name','$prty_typ','$rspnsble_prs','$phone_no','$prty_email_id','$prty_addrss')");
        }
    }
    // Update Party Type end
    // Update Dependent Type

    $dpnd_count = count($_POST['dependent_typ']);
    //echo "hello". $dpnd_count; 
    for ($j = 0; $j < $dpnd_count; $j++) {
        //echo $dpnd_count;exit;
        if (isset($_POST['depnd_en'][$j])) {
            $get_id = $_POST['depnd_en'][$j];

            $dependent = $_POST['dependent_typ'][$j];

            $dependent_name = $_POST['dependent_name'][$j];

            $phone_num = $_POST['phone_num'][$j];

            $email_id = $_POST['email_id'][$j];

            $address = $_POST['address'][$j];

            $dpquery = "UPDATE `leg_depend_dtl` SET `dependent`='$dependent',`depdant_name`='$dependent_name',`phone_no`='$phone_num',`crt_email_id`='$email_id', `crt_addrss` = '$address'   WHERE create_ref_id ='$id' AND id='$get_id'";
            $upsql = mysqli_query($con, $dpquery);
        } else {
            //echo "hello". $dpnd_count; exit();

            $dependent = $_POST['dependent_typ'][$j];

            $dependent_name = $_POST['dependent_name'][$j];

            $phone_num = $_POST['phone_num'][$j];

            $email_id = $_POST['email_id'][$j];

            $address = $_POST['address'][$j];


            $sql_qry = mysqli_query($con, "INSERT INTO `leg_depend_dtl`(create_ref_id,dependent, depdant_name, phone_no, crt_email_id,crt_addrss) VALUES ('$id','$dependent','$dependent_name','$phone_num','$email_id','$address') ");
        }
    }

    // Update Dependent Type end

    //  Other Details
    $dtls_count = count($_POST['details_name']);
    //echo $dtls_count;exit();

    for ($k = 0; $k < $dtls_count; $k++) {

        if (isset($_POST['dsc_en'][$k])) {
            //$dtls_countqq = count($_POST['dsc_en']);
            $dsc_count = $_POST['dsc_en'][$k];
            $details_name = $_POST['details_name'][$k];

            $description = $_POST['description'][$k];

            $dsquery = "UPDATE `leg_dtls_desc` SET `dtls_name`='$details_name',`descript`='$description' WHERE create_ref_id ='$id' AND id='$dsc_count'";

            $upsql = mysqli_query($con, $dsquery);
        } else {

            $details_name = $_POST['details_name'][$k];

            $description = $_POST['description'][$k];

            $sql1 = mysqli_query($con, "INSERT INTO `leg_dtls_desc`(create_ref_id, dtls_name, descript) VALUES ('$id','$details_name','$description')");
        }
    }
    if ($upsql) {
        //- for approval statust change---
        $ordmsg_sql =  "UPDATE `leg_create_history_dtl` SET status='98'  WHERE id = '" . $id . "' AND (status = 2 || status = 99)";
        $sqlmsg = mysqli_query($con, $ordmsg_sql);

        //mysqli_query($con,"UPDATE create_case SET first_stage_aprrove='0',second_stage_aprrove='0' WHERE id='$id'");
        $squeryl = mysqli_query($con, "INSERT INTO `leg_create_history_dtl`(`create_ref_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`,hold_days,hold_end_date) VALUES ('$id','$remarks','$prsnid','$created_on','$approve_status','$remark','$apprv_stage','$ip_address','','')");

        $notificationmsg = "New Create Case ID : " . $case_upid . " is Updated By  " . $_SESSION['ERP_SESS_FULLNAME'] . " And is Pending for Approval from your Side";


        $get_tbl = "leg_create_history_dtl";
        $frngky = "create_ref_id";
        $main_id = "id";
        $frntbl_app = "approve_by";
        $frntbl_sts = "status";
        $frntbl_stg = "apvl_stage";
        $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, '', '', $deptid, '', $get_tbl, $frngky, $main_id, $frntbl_app, $frntbl_sts, $prsnid, $frntbl_stg);
        $approver_ids = explode(',', $employeeid);
        foreach ($approver_ids as $approver_id) {
            saveNotice($con, $id, "Create Case", "", "master/legal/create_case/create_case_ForApproval.php", "", $notificationmsg, $approver_id, $prsnid, $created_on);
        }

        $msg = "Create Case Updated Successfully.";
        $_SESSION['msg'] = $msg;
        $history = "-2";
    } else {
        $existmsg = "Create Case Not Updated.";
        $_SESSION['existmsg'] = $existmsg;
    }
    echo "<script>";
    echo "document.location='create_case.php'";
    echo "</script>";
}

if (isset($_GET['id'])) { // Fetch query w.r.t `id` 

    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT x.*,t.case_type, s.court_name, l.lawyer_name, p.sname, m.fullname,k.*,y.*,z.* FROM `leg_create_case_dtl` x LEFT JOIN `leg_case_type` t ON x.`case_typ_id` = t.`id` LEFT JOIN `leg_create_court` s ON x.`court_id` = s.`id`LEFT JOIN `leg_create_lawyer` l ON x.`assign_lawyer_id` = l.`id` LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id` LEFT JOIN `prj_state` p ON x.`state_id` = p.`id` LEFT JOIN leg_create_case_party k ON x.id =k.`create_ref_id`LEFT JOIN leg_depend_dtl y ON x.id=y.create_ref_id LEFT JOIN leg_dtls_desc z ON x.id= z.create_ref_id WHERE x.`id`='$id'");

    $row = mysqli_fetch_object($fetch);
}  ?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    CREATE CASE FORM
                    <span class="float-right list_icon mt-1">
                        <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="form-row" id="create_case" enctype="multipart/form-data" onsubmit="return validation()">
                            <?php $spanReq = !isset($_GET['action']); ?>

                            <!-- CASE NO -->
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="display:flex; flex-wrap:wrap;">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1 ">
                                        <label for="case_name">Case No <?php if ($spanReq) : ?>
                                                <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                        <input type="text" name="case_num" placeholder="Enter Case number" id="case_num" class="form-control" value="<?php if ($_GET["id"]) {
                                                                                                                                                            echo $row->case_no;
                                                                                                                                                        } ?>" ?>
                                        <input type="hidden" name="case_id" id="case_id" class="form-control" value="<?php if ($_GET["id"]) {
                                                                                                                            echo $row->case_id;
                                                                                                                        } ?>" ?>
                                    </div>
                                    <div class="col-md-12" id="errorcase_num" style="display:none;" align="center">
                                        <span style="color:red;font-size: 10px;" id="case_nummsg"></span>
                                    </div>
                                </div>
                                <!-- REGISTRATION DATE -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <label for="assessment_date">Registration Date <?php if ($spanReq) : ?>
                                                <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                        <div class="input-group date" id="datetimepicker1">
                                            <input type="text" name="regd_date" id="registration_date" class="form-control timepkr" placeholder="Enter Registration Date " value="<?php if ($_GET["id"]) {
                                                                                                                                                                                        echo date('d/m/Y', strtotime($row->regd_date));
                                                                                                                                                                                    } ?>">

                                            <span class="input-group-addon">
                                                <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                        </div>
                                        <div class="col-md-12" id="errorregistration_date" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="registration_datemsg"></span>
                                        </div>
                                    </div>
                                    <span id="regd_date" style="color: red;"></span>
                                </div>
                                <!-- CASE YEAR -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <label for="case_year">Case Year <?php if ($spanReq) : ?>
                                                <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                        <div class="input-group date" id="yearpicker1">
                                            <input type="text" name="year_id" id="year_id" class="form-control caseyear" placeholder="Enter Case Year " value="<?php if ($_GET["id"]) {
                                                                                                                                                                    echo $row->case_year;
                                                                                                                                                                } ?>">

                                            <span class="input-group-addon">
                                                <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color:rgb(70, 59, 59);"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-12" id="erroryear_id" style="display:none;" align="center">
                                        <span style="color:red;font-size: 10px;" id="year_idmsg"></span>
                                    </div>
                                </div>
                                <!-- CASE TYPE -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <label for="crt_case_type">Case Type <span class="text-danger fw-bolder">*</span></label>
                                        <select name="crt_case_type" id="crt_case_type" class="form-control select2">
                                            <option value="">-- Select Case Type --</option>

                                            <?php if (isset($_GET['id'])) {
                                                $eq = "SELECT * FROM `leg_case_type` WHERE `id`='$row->case_typ_id'";
                                                $efq = mysqli_query($con, $eq);
                                                $select = "selected";
                                                while ($egq = mysqli_fetch_object($efq)) {
                                                    echo '<option value="' . $egq->id . '" ' . $select . '>' . $egq->case_type . '</option>';
                                                }
                                                $eq = "SELECT * FROM `leg_case_type`";
                                                $efq = mysqli_query($con, $eq);

                                                while ($egq = mysqli_fetch_object($efq)) {
                                                    echo '<option value="' . $egq->id . '">' . $egq->case_type . '</option>';
                                                }
                                            } else {
                                                $eq = "SELECT * FROM `leg_case_type`";
                                                $efq = mysqli_query($con, $eq);

                                                while ($egq = mysqli_fetch_object($efq)) {
                                                    echo '<option value="' . $egq->id . '">' . $egq->case_type . '</option>';
                                                }
                                            } ?>
                                        </select>
                                        <div class="col-md-12" id="errorcrt_case_type" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="crt_case_typemsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <!--SELECT STATE   -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <label for="state">State <span class="text-danger fw-bolder">*</span></label>
                                        <select name="state" id="state" class="form-control select2">
                                            <option value="">-- Select State --</option>
                                            <?php
                                            if (isset($_GET['id'])) {
                                                $eq = "SELECT * FROM `prj_state` WHERE `id`='$row->state_id'";
                                                $efq = mysqli_query($con, $eq);
                                                $select = "selected";
                                                while ($egq = mysqli_fetch_object($efq)) {
                                                    echo '<option value="' . $egq->id . '" ' . $select . '>' . $egq->sname . '</option>';
                                                }
                                                $eq = "SELECT * FROM `prj_state`";
                                                $efq = mysqli_query($con, $eq);

                                                while ($egq = mysqli_fetch_object($efq)) {
                                                    echo '<option value="' . $egq->id . '">' . $egq->sname . '</option>';
                                                }
                                            } else {
                                                $eq = "SELECT * FROM `prj_state`";
                                                $efq = mysqli_query($con, $eq);

                                                while ($egq = mysqli_fetch_object($efq)) {
                                                    echo '<option value="' . $egq->id . '">' . $egq->sname . '</option>';
                                                }
                                            } ?>
                                        </select>
                                        <div class="col-md-12" id="errorstate" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="statemsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <!--COURT  -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <label for="court_type">Court <?php if ($spanReq) : ?>
                                                <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                        <select name="court_type" id="court_type" class="form-control select2">
                                          <option value="">-- Select Court --</option>
                                          <?php
                                          if (isset($_GET['id'])) {
                                            echo '<option value="' . $row->court_id . '" selected>' . htmlspecialchars($row->court_name) . '</option>';
                                          }
                                        
                                          $eq_all = "SELECT * FROM `leg_create_court` WHERE `status` = '1'";
                                          $efq_all = mysqli_query($con, $eq_all);
                                        
                                          while ($egq_all = mysqli_fetch_object($efq_all)) {
                                            // Avoid duplicate of already selected court
                                            if (isset($row->court_id) && $egq_all->id == $row->court_id) continue;
                                            echo '<option value="' . $egq_all->id . '">' . htmlspecialchars($egq_all->court_name) . '</option>';
                                          }
                                          ?>
                                        </select>


                                        <div class="col-md-12" id="errorcourt_type" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="court_typemsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- SECTION -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1 ">
                                        <label for="text_box">Section <?php if ($spanReq) : ?>
                                                <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                        <input type="text" name="sec_box" placeholder="Enter Section Name" id="text_box" class="form-control " value="<?php if ($_GET["id"]) {
                                                                                                                                                            echo $row->section_name;
                                                                                                                                                        } ?>">
                                    </div>
                                    <div class="col-md-12" id="errortext_box" style="display:none;" align="center">
                                        <span style="color:red;font-size: 10px;" id="text_boxmsg"></span>
                                    </div>
                                </div>
                                <!-- 1ST HEARING DATE -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1 ">
                                        <label for="hearing_date">1st Hearing Date <?php if ($spanReq) : ?>
                                                <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                        <div class="input-group date" id="datetimepicker1">
                                            <input type="text" name="hearing_date" id="hearing_date" class="form-control timepkr" placeholder="Enter 1st Hearing Date " value="<?php if ($_GET["id"]) {
                                                                                                                                                                                    echo date('d/m/Y', strtotime($row->hearing_date));
                                                                                                                                                                                } ?>">
                                            <span class="input-group-addon">
                                                <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                        </div>
                                        <div class="col-md-12" id="errorhearing_date" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="hearing_datemsg"></span>
                                        </div>
                                    </div>
                                    <span id="hearing_dt" style="color: red;"></span>
                                </div>
                                <!--ASSIGN LAWYER  -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1 ">
                                        <label for="lawyer_type">Assign Lawyer <?php if ($spanReq) : ?>
                                                <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                        <select name="lawyer_type" id="lawyer_type" class="form-control select2">
                                          <option value="">-- Select Lawyer --</option>
                                          <?php
                                          if (isset($_GET['id'])) {
                                            echo '<option value="' . $row->assign_lawyer_id . '" selected>' . htmlspecialchars($row->lawyer_name) . '</option>';
                                          }
                                        
                                          // 🟩 Show only active lawyers
                                          $eq_all = "SELECT * FROM `leg_create_lawyer` WHERE `status` = '1'";
                                          $efq_all = mysqli_query($con, $eq_all);
                                        
                                          while ($egq_all = mysqli_fetch_object($efq_all)) {
                                            // Avoid duplicate of already selected lawyer
                                            if (isset($row->assign_lawyer_id) && $egq_all->id == $row->assign_lawyer_id) continue;
                                            echo '<option value="' . $egq_all->id . '">' . htmlspecialchars($egq_all->lawyer_name) . '</option>';
                                          }
                                          ?>
                                        </select>

                                    </div>
                                    <div class="col-md-12" id="errorlawyer_type" style="display:none;" align="center">
                                        <span style="color:red;font-size: 10px;" id="lawyer_typemsg"></span>
                                    </div>
                                </div>
                                <!--PETITIONER NAME  -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1 ">
                                        <label for="petitioner_name">Petitioner Name <?php if ($spanReq) : ?>
                                                <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                        <input type="text" name="ptnior_name" placeholder="Enter Petitioner Name" id="petitioner_name" class="form-control " value="<?php if ($_GET["id"]) {
                                                                                                                                                                        echo $row->petner_name;
                                                                                                                                                                    } ?>">
                                    </div>
                                    <div class="col-md-12" id="errorpetitioner_name" style="display:none;" align="center">
                                        <span style="color:red;font-size: 10px;" id="petitioner_namemsg"></span>
                                    </div>
                                </div>
                                <!-- PETITIONER ID -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <label for="petitioner_id">Petitioner ID <?php if ($spanReq) : ?>
                                                <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                        <input type="text" name="ptnior_id" placeholder="Enter Petitioner Id" id="petitioner_id" class="form-control " value="<?php if ($_GET["id"]) {
                                                                                                                                                                    echo $row->petner_id;
                                                                                                                                                                } ?>">
                                    </div>
                                    <div class="col-md-12" id="errorpetitioner_id" style="display:none;" align="center">
                                        <span style="color:red;font-size: 10px;" id="petitioner_idmsg"></span>
                                    </div>
                                </div>
                                <!-- ATTACHMENT -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <label for="file_attachment">Attachment <?php if ($spanReq) : ?>
                                                <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                        <a href="fin_attach/<?= $row->atch_file ?>" class="fw-bolder text-success" target="_blank"><?= $row->atch_file ?></a>
                                        <input type="file" name="atch_file" id="atch_file" class="form-control" value="<?php if ($_GET["id"]) {
                                                                                                                            echo $row->atch_file;
                                                                                                                        } ?>">
                                    </div>
                                    <div class="col-md-12" id="erroratch_file" style="display:none;" align="center">
                                        <span style="color:red;font-size: 10px;" id="atch_filemsg"></span>
                                    </div>
                                </div>
                                <!--CASE DESCRIPTION  -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <label for="crtcase_desc">Case Description <?php if ($spanReq) : ?>
                                                <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                        <input type="text" name="crtcase_desc" placeholder="Enter Case Desc.." id="crtcase_desc" class="form-control " value="<?php if ($_GET["id"]) {
                                                                                                                                                                    echo $row->case_desc;
                                                                                                                                                                } ?>">
                                    </div>
                                    <div class="col-md-12" id="errorcrtcase_desc" style="display:none;" align="center">
                                        <span style="color:red;font-size: 10px;" id="crtcase_descmsg"></span>
                                    </div>
                                </div>
                            </div>
                            <!-- Party Details -->
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="nw_tbl">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th>Party Name <span class="text-danger">*</span></th>
                                                    <th>Party Type</th>
                                                    <th>Responsible Person</th>
                                                    <th>Phone No.</th>
                                                    <th>Email ID</th>
                                                    <th>Address</th>
                                                    <!-- <th>ACTION</th> -->
                                                    <th>
                                                        <button type="button" id="addMatBtn" class="btn btn-primary btn-md">+</button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody class="addRef" align="center">
                                                <?php
                                                if (isset($_GET['id'])) {
                                                    $ref_fetch = mysqli_query($con, "SELECT d.* FROM leg_create_case_party d WHERE d.create_ref_id='$id'");
                                                    $i = 1;
                                                    if (mysqli_num_rows($ref_fetch) > 0) {
                                                        while ($res = mysqli_fetch_object($ref_fetch)) {
                                                ?>
                                                            <tr data-create-ref-id="<?= $id ?>" data-row-id="<?= $res->id ?>">
                                                                <td>
                                                                    <div class="form-group">
                                                                        <input type="hidden" name="prty_id[]" id="prty_id<?php echo $i; ?>" value="<?php echo $res->party_id; ?>">
                                                                        <select name="crt_party_name[]" id="crt_party_name<?php echo $i; ?>" class="form-control ">
                                                                            <?php
                                                                            $fetchcourttype = mysqli_query($con, "SELECT party_name FROM leg_create_party WHERE id='$res->party_id' AND status='1'");
                                                                            while ($fetchcrttyp = mysqli_fetch_object($fetchcourttype)) {

                                                                                $select = "selected";
                                                                                echo '<option value="' . $fetchcrttyp->party_name . '">' . $fetchcrttyp->party_name . '</option>'; ?>
                                                                            <?php
                                                                            }
                                                                            $sqlqry = "SELECT party_name FROM leg_create_party WHERE status='1' ORDER BY party_name DESC";
                                                                            $fetch = mysqli_query($con, $sqlqry);
                                                                            while ($getfetch = mysqli_fetch_object($fetch)) {
                                                                                echo '<option value="' . $getfetch->party_name . '">' . $getfetch->party_name . '</option>';
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                        <div class="col-md-12" id="errorcrt_party_name" style="display:none;" align="center">
                                                                            <span style="color:red;font-size: 10px;" id="crt_party_namemsg"></span>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <input type="hidden" name="mat_en[]" id="mat_en<?php echo $i; ?>" value="<?php echo $res->id; ?>">
                                                                
                                                                    <input type="text" name="prty_typ[]" id="prty_typ<?php echo $i; ?>" 
                                                                           class="form-control" readonly
                                                                           value="<?php echo $res->party_type; ?>">
                                                                </td>

                                                                <td>
                                                                    <input type="text" name="rspnsble_prs[]" placeholder="Enter Person Name" id="rspnsble_prs<?php echo $i; ?>" class="form-control" value="<?php if ($_GET["id"]) { echo $res->respn_prsn;} ?>" readonly>
                                                                    <div class="col-md-12" id="errorspnsble_prs" style="display:none;" align="center">
                                                                        <span style="color:red;font-size: 10px;" id="rspnsble_prsmsg"></span>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="phone_no[]" placeholder="Enter Phone Number" id="phone_no<?php echo $i; ?>" class="form-control" value="<?php if ($_GET["id"]) {echo $res->crt_phone_no;} ?>" readonly>
                                                                    <div class="col-md-12" id="errorphone_no" style="display:none;" align="center">
                                                                        <span style="color:red;font-size: 10px;" id="phone_nomsg"></span>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <input name="prty_email_id[]" class="form-control" placeholder="Enter email id" id="prty_email_id<?php echo $i; ?>" value="<?php if ($_GET["id"]) { echo $res->crt_email_id;} ?>" readonly>
                                                                    <div class="col-md-12" id="errorprty_email_id" style="display:none;" align="center">
                                                                        <span style="color:red;font-size: 10px;" id="prty_email_idmsg"></span>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <textarea name="prty_addrss[]" class="form-control" placeholder="Enter Address" readonly id="prty_addrss<?php echo $i; ?>">
                                                                        <?php if ($_GET["id"]) {
                                                                            echo $res->crt_addrss;
                                                                        } ?> <?php echo ($addrss); ?></textarea>
                                                                    <div class="col-md-12" id="errorprty_addrss" style="display:none;" align="center">
                                                                        <span style="color:red;font-size: 10px;" id="prty_addrssmsg"></span>
                                                                    </div>
                                                                </td>
                                                                <td><button class="btn btn-danger btn-md removeRow">-</button></td>
                                                            </tr>
                                                            <script>
                                                                $("#crt_party_name<?php echo $i; ?>").change(function() {
                                                                    var party_name_dtl = this.value;

                                                                    if (party_name_dtl) {
                                                                        $.ajax({
                                                                            url: 'ajax_create_case.php',
                                                                            type: 'POST',
                                                                            data: {
                                                                                party_names: party_name_dtl
                                                                            },
                                                                            success: function(response) {
                                                                                var data = JSON.parse(response);

                                                                                // Populate individual fields
                                                                                $('#prty_id<?php echo $i; ?>').val(data.id || "");
                                                                                $('#prty_typ<?php echo $i; ?>').val(data.prty_type || "");
                                                                                $('#rspnsble_prs<?php echo $i; ?>').val(data.rspnsble_prsn || "");
                                                                                $('#phone_no<?php echo $i; ?>').val(data.phone_no || "");
                                                                                $('#prty_email_id<?php echo $i; ?>').val(data.prty_email_id || "");
                                                                                $('#prty_addrss<?php echo $i; ?>').val(data.prty_addrss || "");
                                                                            }
                                                                        });
                                                                    } else {
                                                                        // Clear the fields if no party is selected
                                                                        $('#prty_id<?php echo $i; ?>').val("");
                                                                        $('#prty_typ<?php echo $i; ?>').val("");
                                                                        $('#rspnsble_prs<?php echo $i; ?>').val("");
                                                                        $('#phone_no<?php echo $i; ?>').val("");
                                                                        $('#prty_email_id<?php echo $i; ?>').val("");
                                                                        $('#prty_addrss<?php echo $i; ?>').val("");
                                                                    }
                                                                });
                                                            </script>
                                                    <?php $i++;
                                                        }
                                                    }
                                                } else { ?>
                                                    <tr>
                                                        <!-- PARTY TYPE -->
                                                        <td>
                                                            <div class="form-group">
                                                                <select name="crt_party_name[]" id="crt_party_name" class="form-control select2">
                                                                    <option value="">Select Party Name</option>
                                                                    <?php

                                                                    $sqlqry = "SELECT * FROM leg_create_party WHERE `status` = '1' ORDER BY party_name DESC";
                                                                    $fetch = mysqli_query($con, $sqlqry);
                                                                    while ($getfetch = mysqli_fetch_object($fetch)) {
                                                                        echo '<option value="' . $getfetch->party_name . '">' . $getfetch->party_name . '</option>';
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <div class="col-md-12" id="errorcrt_party_name" style="display:none;" align="center">
                                                                    <span style="color:red;font-size: 10px;" id="crt_party_namemsg"></span>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="hidden" name="prty_id[]" id="prty_id" class="form-control">
                                                            <input type="text" name="prty_typ[]" placeholder="Enter Party Type" id="prty_typ" class="form-control" value="" readonly>
                                                            <div class="col-md-12" id="errorprty_id" style="display:none;" align="center">
                                                                <span style="color:red;font-size: 10px;" id="prty_idmsg"></span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="rspnsble_prs[]" placeholder="Enter Person Name" id="rspnsble_prs" class="form-control" value="" readonly>
                                                            <div class="col-md-12" id="errorrspnsble_prs" style="display:none;" align="center">
                                                                <span style="color:red;font-size: 10px;" id="rspnsble_prsmsg"></span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="phone_no[]" placeholder="Enter Phone Number" id="phone_no" class="form-control" value="" readonly>
                                                            <div class="col-md-12" id="errorphone_no" style="display:none;" align="center">
                                                                <span style="color:red;font-size: 10px;" id="phone_nomsg"></span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input name="prty_email_id[]" class="form-control" placeholder="Enter email id" id="prty_email_id" value="" readonly>
                                                            <div class="col-md-12" id="errorphone_no" style="display:none;" align="center">
                                                                <span style="color:red;font-size: 10px;" id="phone_nomsg"></span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <textarea name="prty_addrss[]" class="form-control" placeholder="Enter Address" id="prty_addrss" readonly>  </textarea>
                                                            <div class="col-md-12" id="errorprty_addrss" style="display:none;" align="center">
                                                                <span style="color:red;font-size: 10px;" id="prty_addrssmsg"></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- DEPENDANT -->
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="dpndnt_tab">
                                            <thead class="bg-dark">
                                                <tr>

                                                    <th>Dependent <span class="text-danger">*</span></th>
                                                    <th>Dependent Name<span class="text-danger">*</span></th>
                                                    <th>Phone No.<span class="text-danger">*</span></th>
                                                    <th>Email ID<span class="text-danger">*</span></th>
                                                    <th>Address<span class="text-danger">*</span></th>
                                                    <th>
                                                        <button type="button" id="addBtn" class="btn btn-primary btn-md">+</button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody class="addDept" align="center">
                                                <?php
                                                if (isset($_GET['id'])) {
                                                    $id = $_GET['id']; // Initialize $id
                                                    $ref_fetch_1 = mysqli_query($con, "SELECT * FROM leg_depend_dtl t WHERE t.create_ref_id = '$id'");

                                                    $i = 1;
                                                    while ($row1 = mysqli_fetch_object($ref_fetch_1)) { // Fetch data dynamically
                                                ?>
                                                        <tr data-create-ref-id="<?= $id ?>" data-dpndrow-id="<?= $row1->id ?>">
                                                            <td>
                                                                <input type="hidden" name="depnd_en[]" id="depnd_en<?php echo $i; ?>" value="<?php echo $row1->id; ?>" class="depnd_id">
                                                                <input type="text" name="dependent_typ[]" placeholder="Enter Dependent" id="dependent_typ<?php echo $i; ?>" class="form-control" value="<?php echo ($row1->dependent); ?>">
                                                                <div class="col-md-12" id="errordependent_typ" style="display:none;" align="center">
                                                                    <span style="color:red;font-size: 10px;" id="dependent_typmsg"></span>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="dependent_name[]" placeholder="Enter Dependent Name" id="dependent_name<?php echo $i; ?>" class="form-control" value="<?php echo ($row1->depdant_name); ?>">
                                                                <div class="col-md-12" id="errordependent_name" style="display:none;" align="center">
                                                                    <span style="color:red;font-size: 10px;" id="dependent_namemsg"></span>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="phone_num[]" placeholder="Enter Phone Number" id="phone_num<?php echo $i; ?>" class="form-control" value="<?php echo ($row1->phone_no); ?>">
                                                                <div class="col-md-12" id="errorphone_num" style="display:none;" align="center">
                                                                    <span style="color:red;font-size: 10px;" id="phone_nummsg"></span>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="email_id[]" class="form-control" placeholder="Enter email id" id="email_id<?php echo $i; ?>" value="<?php echo ($row1->crt_email_id); ?>">
                                                                <div class="col-md-12" id="erroremail_id" style="display:none;" align="center">
                                                                    <span style="color:red;font-size: 10px;" id="email_idmsg"></span>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <textarea name="address[]" class="form-control" placeholder="Enter Address" id="address<?php echo $i; ?>"><?php echo ($row1->crt_addrss); ?></textarea>
                                                                <div class="col-md-12" id="erroraddress" style="display:none;" align="center">
                                                                    <span style="color:red;font-size: 10px;" id="addressmsg"></span>
                                                                </div>
                                                            </td>
                                                            <td><button class="btn btn-danger btn-md remove_dpnd_Row">-</button></td>
                                                        </tr>
                                                    <?php
                                                        $i++;
                                                    }
                                                } else {
                                                    // Render empty fields if no data exists
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <input type="hidden" name="depnd_en[]" id="depnd_en" value="">
                                                            <input type="text" name="dependent_typ[]" placeholder="Enter Dependent" id="dependent_typ" class="form-control" value="">
                                                            <div class="col-md-12" id="errordependent_typ" style="display:none;" align="center">
                                                                <span style="color:red;font-size: 10px;" id="dependent_typmsg"></span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="dependent_name[]" placeholder="Enter Dependent Name" id="dependent_name" class="form-control" value="">
                                                            <div class="col-md-12" id="errordependent_name" style="display:none;" align="center">
                                                                <span style="color:red;font-size: 10px;" id="dependent_namemsg"></span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="phone_num[]" placeholder="Enter Phone Number" id="phone_num" class="form-control" value="">
                                                            <div class="col-md-12" id="errorphone_num" style="display:none;" align="center">
                                                                <span style="color:red;font-size: 10px;" id="phone_nummsg"></span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="email_id[]" class="form-control" placeholder="Enter email id" id="email_id" value="">
                                                            <div class="col-md-12" id="erroremail_id" style="display:none;" align="center">
                                                                <span style="color:red;font-size: 10px;" id="email_idmsg"></span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <textarea name="address[]" class="form-control" placeholder="Enter Address" id="address"></textarea>
                                                        </td>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- Other Details -->
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="other_tab">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th>Other Details<span class="text-danger">*</span></th>
                                                <th>Description<span class="text-danger">*</span></th>
                                                <th>
                                                    <button type="button" id="addButton" class="btn btn-primary btn-md">+</button>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="addDtls" align="center">
                                            <?php
                                            if (isset($_GET['id'])) {
                                                // Sanitize the input to prevent SQL injection
                                                $id = ($_GET['id']);


                                                $ref_fetch_2 = mysqli_query($con, "SELECT * FROM leg_dtls_desc d WHERE d.create_ref_id = '$id'");
                                                $i = 1;

                                                // Check if rows exist in the database
                                                if (mysqli_num_rows($ref_fetch_2) > 0) {
                                                    while ($row2 = mysqli_fetch_object($ref_fetch_2)) {
                                            ?>
                                                        <tr data-create-ref-id="<?= $id ?>" data-dtlsrow-id="<?= $row2->id ?>">
                                                            <td>
                                                                <input type="hidden" name="dsc_en[]" id="dsc_en<?php echo $i; ?>" value="<?php echo $row2->id; ?>">
                                                                <input type="text" name="details_name[]" placeholder="Enter details" id="details_name<?php echo $i; ?>" class="form-control" value="<?php echo ($row2->dtls_name); ?>">
                                                                <div class="col-md-12" id="errordetails_name" style="display:none;" align="center">
                                                                    <span style="color:red;font-size: 10px;" id="details_namemsg"></span>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="description[]" placeholder="Enter Description" id="description<?php echo $i; ?>" class="form-control" value="<?php echo ($row2->descript); ?>">
                                                                <div class="col-md-12" id="errordescription" style="display:none;" align="center">
                                                                    <span style="color:red;font-size: 10px;" id="descriptionmsg"></span>
                                                                </div>
                                                            </td>
                                                            <td><button class="btn btn-danger btn-md remove_dtlRows">-</button></td>
                                                        </tr>
                                                <?php
                                                        $i++;
                                                    }
                                                }
                                            } else {
                                                // Render empty fields if no data exists
                                                ?>
                                                <tr>
                                                    <td>
                                                        <input type="hidden" name="dsc_en[]" id="dsc_en1">
                                                        <input type="text" name="details_name[]" placeholder="Enter details" id="details_name" class="form-control" value="">
                                                        <div class="col-md-12" id="errordetails_name" style="display:none;" align="center">
                                                            <span style="color:red;font-size: 10px;" id="details_namemsg"></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="description[]" placeholder="Enter Description" id="description" class="form-control" value="">
                                                        <div class="col-md-12" id="errordescription" style="display:none;" align="center">
                                                            <span style="color:red;font-size: 10px;" id="descriptionmsg"></span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-10 col-md-10 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="remark">Remark:</label><span class="text-danger fw-bolder">*</span>
                                        <textarea class="form-control" name="remark" id="remark" placeholder="Enter remark" autocomplete="off"><?php if (isset($_GET['id']) && isset($row->remark)) {
                                                                                                                                                    echo htmlspecialchars($row->remark);
                                                                                                                                                } ?></textarea>
                                    </div>
                                    <div class="col-md-12" id="errorremark" style="display:none;" align="center">
                                        <span style="color:red;font-size: 10px;" id="remarkmsg"></span>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" style="padding-top: 34px;">
                                    <div class="form-group">
                                        <?php if (isset($_GET["id"])) { ?>
                                            <input type="submit" name="update_crtcase" id="update_crtcase" value="UPDATE" class="btn btn-success">
                                        <?php } else { ?>
                                            <input type="submit" name="submit_crtcase" id="submit_crtcase" value="SUBMIT" class="btn btn-success">
                                        <?php } ?>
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
<!-- /#page-wrapper -->
<?php require_once "../../../new_footer.php"; ?>

<script>
    // Form Validation
    $(document).ready(function() {
        $("#submit_crtcase").click(function () {
            var isValid = true;

            $("input[type='text']").on("input", function () {
                $(this).css("border-color", "");
            });
            $("input[type='email']").on("input", function () {
                $(this).css("border-color", "");
            });
            $("input[type='file']").on("input", function () {
                $(this).css("border-color", "");
            });
            $("input[type='number']").on("input", function () {
                $(this).css("border-color", "");
            });
            $("textarea").on("input", function () {
                $(this).css("border-color", "");
            });

            // Validate dropdown (select element)
            $("select").on("input", function () {
                if ($(this).val() === "") {
                    $(this).css("border-color", "red").css("background-color", "#ffdddd");
                    isValid = false;
                }
            });

            // Validate file inputs
            $("input[type='file']").on("input", function () {
                if (!$(this).val()) {
                    $(this).css("border-color", "red").css("background-color", "#ffdddd");
                    isValid = false;
                }
            });

            // Reset border for datepicker field
            $("#registration_date").on("change", function () {
                $(this).css("border-color", "").css("background-color", "");
            });

            var case_num = $("#case_num").val();
            var registration_date = $("#registration_date").val();
            var year_id = $("#year_id").val();
            var crt_case_type = $("#crt_case_type").val();
            var state = $("#state").val();
            var court_type = $("#court_type").val();
            var text_box = $("#text_box").val();
            var hearing_date = $("#hearing_date").val();
            var lawyer_type = $("#lawyer_type").val();
            var petitioner_name = $("#petitioner_name").val();
            var petitioner_id = $("#petitioner_id").val();
            var atch_file = $("#atch_file").val();
            var crtcase_desc = $("#crtcase_desc").val();
            var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var remark = $("#remark").val();
            // Regex rules
            var reCaseNum = /^(?:[0-9]+|[A-Za-z0-9]*[0-9][A-Za-z0-9]*)$/;
            var reSection = /^(?:\d+|[A-Za-z0-9]*[A-Za-z][A-Za-z0-9]*\d[A-Za-z0-9]*|[A-Za-z0-9]*\d[A-Za-z0-9]*[A-Za-z][A-Za-z0-9]*)$/;
            var rePetitionerName = /^[A-Za-z ]+$/; // only alphabets + spaces
            var rePetitionerId = /^(?:\d+|[A-Za-z0-9]*[A-Za-z][A-Za-z0-9]*\d[A-Za-z0-9]*|[A-Za-z0-9]*\d[A-Za-z0-9]*[A-Za-z][A-Za-z0-9]*)$/; // only alphabets or digits
            var reCaseDesc = /^(?=.*[A-Za-z])[A-Za-z0-9 ]+$/; // alphabets, numbers, spaces only (no special char)
            var reremrk = /^(?=.*[A-Za-z])[A-Za-z0-9 ]+$/; // alphabets, numbers, spaces only (no special char)

            // Checking for Blank Fields.
            if (case_num == '') {
                $("#case_nummsg").html("! Select Case Number");
                $("#errorcase_num").show().delay(6000).fadeOut();
                $('#case_num').css("border", "1px solid #ec1313");
                $('#case_num').focus();
                return false;
            } else if (!reCaseNum.test(case_num)) {
                $("#case_nummsg").html("! Case Number must contain letters and numbers (no special characters)");
                $("#errorcase_num").show().delay(6000).fadeOut();
                $('#case_num').css("border", "1px solid #ec1313");
                $('#case_num').focus();
                return false;
            } else if (registration_date == '') {
                $("#registration_datemsg").html("! Select Registration Date");
                $("#errorregistration_date").show().delay(6000).fadeOut();
                $('#registration_date').focus();
                return false;
            } else if (year_id == '') {
                $("#year_idmsg").html("! Select Year");
                $("#erroryear_id").show().delay(6000).fadeOut();
                $('#year_id').focus();
                return false;
            } else if (crt_case_type == '') {
                $("#crt_case_typemsg").html("! Select Case Type");
                $("#errorcrt_case_type").show().delay(6000).fadeOut();
                $('#crt_case_type').css("border", "1px solid #ec1313");
                $('#crt_case_type').focus();
                return false;
            } else if (state == '') {
                $("#statemsg").html("! Select State");
                $("#errorstate").show().delay(6000).fadeOut();
                $('#state').css("border", "1px solid #ec1313");
                $('#state').focus();
                return false;
            } else if (court_type == '') {
                $("#court_typemsg").html("! Select Court Type");
                $("#errorcourt_type").show().delay(6000).fadeOut();
                $('#court_type').css("border", "1px solid #ec1313");
                $('#court_type').focus();
                return false;
            } else if (text_box == '') {
                $("#text_boxmsg").html("! Enter Text");
                $("#errortext_box").show().delay(6000).fadeOut();
                $('#text_box').css("border", "1px solid #ec1313");
                $('#text_box').focus();
                return false;
            } else if (!reSection.test(text_box)) {
                $("#text_boxmsg").html("! Section must contain letters and numbers (no special characters)");
                $("#errortext_box").show().delay(6000).fadeOut();
                $('#text_box').css("border", "1px solid #ec1313");
                $('#text_box').focus();
                return false;
            } else if (hearing_date == '') {
                $("#hearing_datemsg").html("! Select Hearing Date");
                $("#errorhearing_date").show().delay(6000).fadeOut();
                $('#hearing_date').focus();
                return false;
            } else if (lawyer_type == '') {
                $("#lawyer_typemsg").html("! Select Lawyer");
                $("#errorlawyer_type").show().delay(6000).fadeOut();
                $('#lawyer_type').css("border", "1px solid #ec1313");
                $('#lawyer_type').focus();
                return false;
            } else if (petitioner_name == '') {
                $("#petitioner_namemsg").html("! Enter Petitioner Name");
                $("#errorpetitioner_name").show().delay(6000).fadeOut();
                $('#petitioner_name').css("border", "1px solid #ec1313");
                $('#petitioner_name').focus();
                return false;
            } else if (!rePetitionerName.test(petitioner_name)) {
                $("#petitioner_namemsg").html("! Petitioner Name must contain only alphabets and spaces");
                $("#errorpetitioner_name").show().delay(6000).fadeOut();
                $('#petitioner_name').css("border", "1px solid #ec1313");
                $('#petitioner_name').focus();
                return false;
            } else if (petitioner_id == '') {
                $("#petitioner_idmsg").html("! Enter Petitioner ID");
                $("#errorpetitioner_id").show().delay(6000).fadeOut();
                $('#petitioner_id').css("border", "1px solid #ec1313");
                $('#petitioner_id').focus();
                return false;
            } else if (!rePetitionerId.test(petitioner_id)) {
                $("#petitioner_idmsg").html("! Petitioner ID must contain only alphabets and digits (no special characters)");
                $("#errorpetitioner_id").show().delay(6000).fadeOut();
                $('#petitioner_id').css("border", "1px solid #ec1313");
                $('#petitioner_id').focus();
                return false;
            } else if (atch_file == '') {
                $("#atch_filemsg").html("! Attach File");
                $("#erroratch_file").show().delay(6000).fadeOut();
                $('#atch_file').css("border", "1px solid #ec1313");
                $('#atch_file').focus();
                return false;
            } else if (crtcase_desc == '') {
                $("#crtcase_descmsg").html("! Enter Case Description");
                $("#errorcrtcase_desc").show().delay(6000).fadeOut();
                $('#crtcase_desc').css("border", "1px solid #ec1313");
                $('#crtcase_desc').focus();
                return false;
            } else if (!reCaseDesc.test(crtcase_desc)) {
                $("#crtcase_descmsg").html("! Case Description must contain only alphabets, numbers and spaces (no special characters)");
                $("#errorcrtcase_desc").show().delay(6000).fadeOut();
                $('#crtcase_desc').css("border", "1px solid #ec1313");
                $('#crtcase_desc').focus();
                return false;
            }

           // validate ALL Party Name dropdowns
            let selectedNames = [];
            $("select[name='crt_party_name[]']").each(function () {
                let val = $(this).val();

                // Empty check
                if (val === "") {
                    $(this).css("border-color", "red").css("background-color", "#ffdddd");
                    alert("Please select all Party Names.");
                    isValid = false;
                    return false; // break loop
                } else {
                    $(this).css("border-color", "").css("background-color", "");
                }

                // Duplicate check
                if (selectedNames.includes(val)) {
                    $(this).css("border-color", "red").css("background-color", "#ffdddd");
                    alert("Duplicate Party Name not allowed: " + val);
                    isValid = false;
                    return false; // break loop
                }
                selectedNames.push(val);
            });

            if (!isValid) return false;

            
            //validations for dependent fields
            $(".addDept tr").each(function () {
                let dependentTyp = $(this).find("input[name='dependent_typ[]']").val().trim();
                let dependentName = $(this).find("input[name='dependent_name[]']").val().trim();
                let phoneNum = $(this).find("input[name='phone_num[]']").val().trim();
                let emailId = $(this).find("input[name='email_id[]']").val().trim();
                let address = $(this).find("textarea[name='address[]']").val().trim();

                let alphaRegex = /^[A-Za-z\s]+$/; // letters and spaces
                let phoneRegex = /^\d{10}$/; // exactly 10 digits
                let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // simple email validation
                let addressRegex = /^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/;


                // Dependent Type
                if (dependentTyp === "") {
                    alert("Please enter Dependent in all rows.");
                    $(this).find("input[name='dependent_typ[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                } else if (!alphaRegex.test(dependentTyp)) {
                    alert("Dependent Entity should contain only alphabets and spaces.");
                    $(this).find("input[name='dependent_typ[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                }

                // Dependent Name
                if (dependentName === "") {
                    alert("Please enter Dependent Name in all rows.");
                    $(this).find("input[name='dependent_name[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                } else if (!alphaRegex.test(dependentName)) {
                    alert("Dependent Name should contain only alphabets and spaces.");
                    $(this).find("input[name='dependent_name[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                }

                // Phone Number
                if (phoneNum === "") {
                    alert("Please enter Phone Number in all rows.");
                    $(this).find("input[name='phone_num[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                } else if (!phoneRegex.test(phoneNum)) {
                    alert("Dependent Phone Number must be exactly 10 digits.");
                    $(this).find("input[name='phone_num[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                }

                // Email
                if (emailId === "") {
                    alert("Please enter Email ID in all rows.");
                    $(this).find("input[name='email_id[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                } else if (!emailRegex.test(emailId)) {
                    alert("Please enter a valid Email ID.");
                    $(this).find("input[name='email_id[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                }

                // Address
                if (address === "") {
                    alert("Please enter Address in all rows.");
                    $(this).find("textarea[name='address[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                } else if (!addressRegex.test(address)) {
                    alert("Address must contain at least one letter.");
                    $(this).find("textarea[name='address[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                }

                // Reset styles if valid
                $(this).find("input, textarea").css("border", "");
            });

            if (!isValid) return false;

            //Validate ALL Other Details Rows
            $(".addDtls tr").each(function () {
                let details_name = $(this).find("input[name='details_name[]']").val().trim();
                let description = $(this).find("input[name='description[]']").val().trim();

                let validRegex = /^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/; // at least one letter, letters+digits+spaces allowed

                // Validate Details Name
                if (details_name === "") {
                    alert("Please enter Other Details Name in all rows.");
                    $(this).find("input[name='details_name[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                } else if (!validRegex.test(details_name)) {
                    alert("Other Details Name must contain at least one letter and can include numbers and spaces.");
                    $(this).find("input[name='details_name[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                }

                // Validate Description
                if (description === "") {
                    alert("Please enter Description in all rows.");
                    $(this).find("input[name='description[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                } else if (!validRegex.test(description)) {
                    alert("Description must contain at least one letter and can include numbers and spaces.");
                    $(this).find("input[name='description[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                }

                // Reset styles if valid
                $(this).find("input, textarea").css("border", "");
            });
            if (!isValid) return false;

            if (remark == '') {
                $("#remarkmsg").html("! Enter Remark");
                $("#errorremark").show().delay(6000).fadeOut();
                $('#remark').css("border", "1px solid #ec1313");
                $('#remark').focus();
                return false;
            } else if (!reremrk.test(remark)) {
                $("#crtcase_descmsg").html("! Case Description must contain only alphabets, numbers and spaces (no special characters)");
                $("#errorcrtcase_desc").show().delay(6000).fadeOut();
                $('#crtcase_desc').css("border", "1px solid #ec1313");
                $('#crtcase_desc').focus();
                return false;
            } else {
                return true;
            }
        });

        $("#update_crtcase").click(function () {
            var isValid = true;

            $("input[type='text']").on("input", function () {
                $(this).css("border-color", "");
            });
            $("input[type='email']").on("input", function () {
                $(this).css("border-color", "");
            });
            $("input[type='file']").on("input", function () {
                $(this).css("border-color", "");
            });
            $("input[type='number']").on("input", function () {
                $(this).css("border-color", "");
            });
            $("textarea").on("input", function () {
                $(this).css("border-color", "");
            });

            // Validate dropdown (select element)
            $("select").on("input", function () {
                if ($(this).val() === "") {
                    $(this).css("border-color", "red").css("background-color", "#ffdddd");
                    isValid = false;
                }
            });

            // Validate file inputs
            $("input[type='file']").on("input", function () {
                if (!$(this).val()) {
                    $(this).css("border-color", "red").css("background-color", "#ffdddd");
                    isValid = false;
                }
            });

            // Reset border for datepicker field
            $("#registration_date").on("change", function () {
                $(this).css("border-color", "").css("background-color", "");
            });

            var case_num = $("#case_num").val();
            var registration_date = $("#registration_date").val();
            var year_id = $("#year_id").val();
            var crt_case_type = $("#crt_case_type").val();
            var state = $("#state").val();
            var court_type = $("#court_type").val();
            var text_box = $("#text_box").val();
            var hearing_date = $("#hearing_date").val();
            var lawyer_type = $("#lawyer_type").val();
            var petitioner_name = $("#petitioner_name").val();
            var petitioner_id = $("#petitioner_id").val();
            //var atch_file = $("#atch_file").val();
            var existingFile = "<?php echo $row->atch_file ?>"; // comes from DB
            var newFile = $("#atch_file").val();
            var crtcase_desc = $("#crtcase_desc").val();
            var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var remark = $("#remark").val();
            // Regex rules
            var reCaseNum = /^(?:[0-9]+|[A-Za-z0-9]*[0-9][A-Za-z0-9]*)$/;
            var reSection = /^(?:\d+|[A-Za-z0-9]*[A-Za-z][A-Za-z0-9]*\d[A-Za-z0-9]*|[A-Za-z0-9]*\d[A-Za-z0-9]*[A-Za-z][A-Za-z0-9]*)$/;
            var rePetitionerName = /^[A-Za-z ]+$/; // only alphabets + spaces
            var rePetitionerId = /^(?:\d+|[A-Za-z0-9]*[A-Za-z][A-Za-z0-9]*\d[A-Za-z0-9]*|[A-Za-z0-9]*\d[A-Za-z0-9]*[A-Za-z][A-Za-z0-9]*)$/; // only alphabets or digits
            var reCaseDesc = /^(?=.*[A-Za-z])[A-Za-z0-9 ]+$/; // alphabets, numbers, spaces only (no special char)
            var reremrk = /^(?=.*[A-Za-z])[A-Za-z0-9 ]+$/; // alphabets, numbers, spaces only (no special char)

            // Checking for Blank Fields.
            if (case_num == '') {
                $("#case_nummsg").html("! Select Case Number");
                $("#errorcase_num").show().delay(6000).fadeOut();
                $('#case_num').css("border", "1px solid #ec1313");
                $('#case_num').focus();
                return false;
            } else if (!reCaseNum.test(case_num)) {
                $("#case_nummsg").html("! Case Number must contain letters and numbers (no special characters)");
                $("#errorcase_num").show().delay(6000).fadeOut();
                $('#case_num').css("border", "1px solid #ec1313");
                $('#case_num').focus();
                return false;
            } else if (registration_date == '') {
                $("#registration_datemsg").html("! Select Registration Date");
                $("#errorregistration_date").show().delay(6000).fadeOut();
                $('#registration_date').focus();
                return false;
            } else if (year_id == '') {
                $("#year_idmsg").html("! Select Year");
                $("#erroryear_id").show().delay(6000).fadeOut();
                $('#year_id').focus();
                return false;
            } else if (crt_case_type == '') {
                $("#crt_case_typemsg").html("! Select Case Type");
                $("#errorcrt_case_type").show().delay(6000).fadeOut();
                $('#crt_case_type').css("border", "1px solid #ec1313");
                $('#crt_case_type').focus();
                return false;
            } else if (state == '') {
                $("#statemsg").html("! Select State");
                $("#errorstate").show().delay(6000).fadeOut();
                $('#state').css("border", "1px solid #ec1313");
                $('#state').focus();
                return false;
            } else if (court_type == '') {
                $("#court_typemsg").html("! Select Court Type");
                $("#errorcourt_type").show().delay(6000).fadeOut();
                $('#court_type').css("border", "1px solid #ec1313");
                $('#court_type').focus();
                return false;
            } else if (text_box == '') {
                $("#text_boxmsg").html("! Enter Text");
                $("#errortext_box").show().delay(6000).fadeOut();
                $('#text_box').css("border", "1px solid #ec1313");
                $('#text_box').focus();
                return false;
            } else if (!reSection.test(text_box)) {
                $("#text_boxmsg").html("! Section must contain letters and numbers (no special characters)");
                $("#errortext_box").show().delay(6000).fadeOut();
                $('#text_box').css("border", "1px solid #ec1313");
                $('#text_box').focus();
                return false;
            } else if (hearing_date == '') {
                $("#hearing_datemsg").html("! Select Hearing Date");
                $("#errorhearing_date").show().delay(6000).fadeOut();
                $('#hearing_date').focus();
                return false;
            } else if (lawyer_type == '') {
                $("#lawyer_typemsg").html("! Select Lawyer");
                $("#errorlawyer_type").show().delay(6000).fadeOut();
                $('#lawyer_type').css("border", "1px solid #ec1313");
                $('#lawyer_type').focus();
                return false;
            } else if (petitioner_name == '') {
                $("#petitioner_namemsg").html("! Enter Petitioner Name");
                $("#errorpetitioner_name").show().delay(6000).fadeOut();
                $('#petitioner_name').css("border", "1px solid #ec1313");
                $('#petitioner_name').focus();
                return false;
            } else if (!rePetitionerName.test(petitioner_name)) {
                $("#petitioner_namemsg").html("! Petitioner Name must contain only alphabets and spaces");
                $("#errorpetitioner_name").show().delay(6000).fadeOut();
                $('#petitioner_name').css("border", "1px solid #ec1313");
                $('#petitioner_name').focus();
                return false;
            } else if (petitioner_id == '') {
                $("#petitioner_idmsg").html("! Enter Petitioner ID");
                $("#errorpetitioner_id").show().delay(6000).fadeOut();
                $('#petitioner_id').css("border", "1px solid #ec1313");
                $('#petitioner_id').focus();
                return false;
            } else if (!rePetitionerId.test(petitioner_id)) {
                $("#petitioner_idmsg").html("! Petitioner ID must contain only alphabets and digits (no special characters)");
                $("#errorpetitioner_id").show().delay(6000).fadeOut();
                $('#petitioner_id').css("border", "1px solid #ec1313");
                $('#petitioner_id').focus();
                return false;
            } else if (existingFile === "" && newFile === "") {
                $("#atch_filemsg").html("! Attach File");
                $("#erroratch_file").show().delay(6000).fadeOut();
                $('#atch_file').css("border", "1px solid #ec1313");
                $('#atch_file').focus();
                return false;
            } else if (crtcase_desc == '') {
                $("#crtcase_descmsg").html("! Enter Case Description");
                $("#errorcrtcase_desc").show().delay(6000).fadeOut();
                $('#crtcase_desc').css("border", "1px solid #ec1313");
                $('#crtcase_desc').focus();
                return false;
            } else if (!reCaseDesc.test(crtcase_desc)) {
                $("#crtcase_descmsg").html("! Case Description must contain only alphabets, numbers and spaces (no special characters)");
                $("#errorcrtcase_desc").show().delay(6000).fadeOut();
                $('#crtcase_desc').css("border", "1px solid #ec1313");
                $('#crtcase_desc').focus();
                return false;
            }

           // validate ALL Party Name dropdowns
            let selectedNames = [];
            $("select[name='crt_party_name[]']").each(function () {
                let val = $(this).val();

                // Empty check
                if (val === "") {
                    $(this).css("border-color", "red").css("background-color", "#ffdddd");
                    alert("Please select all Party Names.");
                    isValid = false;
                    return false; // break loop
                } else {
                    $(this).css("border-color", "").css("background-color", "");
                }

                // Duplicate check
                if (selectedNames.includes(val)) {
                    $(this).css("border-color", "red").css("background-color", "#ffdddd");
                    alert("Duplicate Party Name not allowed: " + val);
                    isValid = false;
                    return false; // break loop
                }
                selectedNames.push(val);
            });

            if (!isValid) return false;

            
            //validations for dependent fields
            $(".addDept tr").each(function () {
                let dependentTyp = $(this).find("input[name='dependent_typ[]']").val().trim();
                let dependentName = $(this).find("input[name='dependent_name[]']").val().trim();
                let phoneNum = $(this).find("input[name='phone_num[]']").val().trim();
                let emailId = $(this).find("input[name='email_id[]']").val().trim();
                let address = $(this).find("textarea[name='address[]']").val().trim();

                let alphaRegex = /^[A-Za-z\s]+$/; // letters and spaces
                let phoneRegex = /^\d{10}$/; // exactly 10 digits
                let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // simple email validation
                let addressRegex = /^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/;


                // Dependent Type
                if (dependentTyp === "") {
                    alert("Please enter Dependent in all rows.");
                    $(this).find("input[name='dependent_typ[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                } else if (!alphaRegex.test(dependentTyp)) {
                    alert("Dependent Entity should contain only alphabets and spaces.");
                    $(this).find("input[name='dependent_typ[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                }

                // Dependent Name
                if (dependentName === "") {
                    alert("Please enter Dependent Name in all rows.");
                    $(this).find("input[name='dependent_name[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                } else if (!alphaRegex.test(dependentName)) {
                    alert("Dependent Name should contain only alphabets and spaces.");
                    $(this).find("input[name='dependent_name[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                }

                // Phone Number
                if (phoneNum === "") {
                    alert("Please enter Phone Number in all rows.");
                    $(this).find("input[name='phone_num[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                } else if (!phoneRegex.test(phoneNum)) {
                    alert("Dependent Phone Number must be exactly 10 digits.");
                    $(this).find("input[name='phone_num[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                }

                // Email
                if (emailId === "") {
                    alert("Please enter Email ID in all rows.");
                    $(this).find("input[name='email_id[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                } else if (!emailRegex.test(emailId)) {
                    alert("Please enter a valid Email ID.");
                    $(this).find("input[name='email_id[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                }

                // Address
                if (address === "") {
                    alert("Please enter Address in all rows.");
                    $(this).find("textarea[name='address[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                } else if (!addressRegex.test(address)) {
                    alert("Address must contain at least one letter.");
                    $(this).find("textarea[name='address[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                }

                // Reset styles if valid
                $(this).find("input, textarea").css("border", "");
            });

            if (!isValid) return false;

            //Validate ALL Other Details Rows
            $(".addDtls tr").each(function () {
                let details_name = $(this).find("input[name='details_name[]']").val().trim();
                let description = $(this).find("input[name='description[]']").val().trim();

                let validRegex = /^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/; // at least one letter, letters+digits+spaces allowed

                // Validate Details Name
                if (details_name === "") {
                    alert("Please enter Other Details Name in all rows.");
                    $(this).find("input[name='details_name[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                } else if (!validRegex.test(details_name)) {
                    alert("Other Details Name must contain at least one letter and can include numbers and spaces.");
                    $(this).find("input[name='details_name[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                }

                // Validate Description
                if (description === "") {
                    alert("Please enter Description in all rows.");
                    $(this).find("input[name='description[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                } else if (!validRegex.test(description)) {
                    alert("Description must contain at least one letter and can include numbers and spaces.");
                    $(this).find("input[name='description[]']").focus().css("border", "1px solid #ec1313");
                    isValid = false;
                    return false;
                }

                // Reset styles if valid
                $(this).find("input, textarea").css("border", "");
            });
            if (!isValid) return false;

            if (remark == '') {
                $("#remarkmsg").html("! Enter Remark");
                $("#errorremark").show().delay(6000).fadeOut();
                $('#remark').css("border", "1px solid #ec1313");
                $('#remark').focus();
                return false;
            } else if (!reremrk.test(remark)) {
                $("#crtcase_descmsg").html("! Case Description must contain only alphabets, numbers and spaces (no special characters)");
                $("#errorcrtcase_desc").show().delay(6000).fadeOut();
                $('#crtcase_desc').css("border", "1px solid #ec1313");
                $('#crtcase_desc').focus();
                return false;
            } else {
                return true;
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        var x = 500; // Counter for row generation

        // Event for adding new material rows
        $("#addMatBtn").click(function(e) {
            $('#nw_tbl  tbody:last-child').append(`
            <tr>
            <td>
                <div class="form-group">
                <select name="crt_party_name[]" id="crt_party_names${x}" data-id="${x}" class="form-control">
                    <option value="">-- Select Party Name --</option>
                    <?php
                    $fetchcourttype = mysqli_query($con, "SELECT DISTINCT `party_name` FROM `leg_create_party` WHERE `status` = '1' ORDER BY `party_name` DESC");
                    while ($fetchcrttyp = mysqli_fetch_object($fetchcourttype)) {
                        echo '<option value="' . $fetchcrttyp->party_name . '">' . $fetchcrttyp->party_name . '</option>';
                    }
                    ?>
                </select>
                <div class="col-md-12" id="errorcrt_party_names" style="display:none;" align="center">
                    <span style="color:red;font-size: 10px;" id="crt_party_namesmsg"></span>
                </div>
                </div>
            </td>
            <td>
            <input type="hidden" name="prty_id[]" id="prty_id${x}" data-id="${x}" class="form-control">
                <input type="text" name="prty_typ[]" id="prty_typ${x}" data-id="${x}" placeholder="Enter Party Type" class="form-control" readonly>
            </td>
            <td>
                <input type="text" name="rspnsble_prs[]" id="rspnsble_prs${x}" data-id="${x}" placeholder="Enter Person Name" class="form-control" readonly>
            </td>
            <td>
                <input type="text" name="phone_no[]" id="phone_no${x}" data-id="${x}" placeholder="Enter Phone number" class="form-control" readonly>
            </td>
            <td>
                <input type="text" name="prty_email_id[]" id="prty_email_id${x}" data-id="${x}" class="form-control" placeholder="Enter email id" readonly>
            </td>
            <td>
                <textarea name="prty_addrss[]" id="prty_addrss${x}" data-id="${x}" class="form-control" placeholder="Enter Address" readonly></textarea>
            </td>
            <td><button class="btn btn-danger btn-md removeRow">-</button></td>
            </tr>
        `);
        $('#crt_party_names' + x).select2();
            x++; // Increment x for the next row's unique ID
        });

        // Event to handle change on the Party Name dropdown
        $("#nw_tbl").on("change", "select[id^='crt_party_names']", function() {
            var dataID = $(this).data("id"); // Get the dynamic data-id
            var crt_party_names = $(this).val(); // Get the selected party name

            if (crt_party_names) {
                $.ajax({
                    url: "ajax_create_case.php",
                    type: "POST",
                    data: {
                        party_names: crt_party_names
                    },
                    success: function(response) {
                        var data = JSON.parse($.trim(response)); // Parse JSON response

                        // Populate corresponding input fields in the same row
                        $("#prty_id" + dataID).val(data.id || "");
                        $("#prty_typ" + dataID).val(data.prty_type || "");
                        $("#rspnsble_prs" + dataID).val(data.rspnsble_prsn || "");
                        $("#phone_no" + dataID).val(data.phone_no || "");
                        $("#prty_email_id" + dataID).val(data.prty_email_id || "");
                        $("#prty_addrss" + dataID).val(data.prty_addrss || "");
                    }
                });
            } else {
                // Clear fields if no selection is made
                $("#prty_id" + dataID).val("");
                $("#prty_typ" + dataID).val("");
                $("#rspnsble_prs" + dataID).val("");
                $("#phone_no" + dataID).val("");
                $("#prty_email_id" + dataID).val("");
                $("#prty_addrss" + dataID).val("");
            }
        });


        // Event to handle row removal
        $("#nw_tbl").on("click", ".removeRow", function() {
            $(this).closest("tr").remove(); // Remove the row
        });
    });
</script>

<script>
    $("#crt_party_name").change(function() {
        var party_name_dtl = this.value;

        if (party_name_dtl) {
            $.ajax({
                url: 'ajax_create_case.php',
                type: 'POST',
                data: {
                    party_names: party_name_dtl
                },
                success: function(response) {
                    var data = JSON.parse(response);

                    // Populate individual fields
                    $('#prty_id').val(data.id || "");
                    $('#prty_typ').val(data.prty_type || "");
                    $('#rspnsble_prs').val(data.rspnsble_prsn || "");
                    $('#phone_no').val(data.phone_no || "");
                    $('#prty_email_id').val(data.prty_email_id || "");
                    $('#prty_addrss').val(data.prty_addrss || "");
                }
            });
        } else {
            // Clear the fields if no party is selected
            $('#prty_id').val("");
            $('#prty_typ').val("");
            $('#rspnsble_prs').val("");
            $('#phone_no').val("");
            $('#prty_email_id').val("");
            $('#prty_addrss').val("");
        }
    });
</script>

<!-- DEPENDANT -->
<script>
    $(document).ready(function() {
        $("#addBtn").click(function(e) {
            e.preventDefault();
            let newRow = `
                        <tr>
                            <td>
                                <input type="text" name="dependent_typ[]" placeholder="Enter Dependent" id="dependent_typ" class="form-control" >
                            </td>
                            <td>
                                <input type="text" name="dependent_name[]" placeholder="Enter Dependent Name" id="dependent_name" class="form-control" >
                            </td>
                            <td>
                                <input type="text" name="phone_num[]" placeholder="Enter Phone Number" id="phone_num" class="form-control" >
                            </td>
                            <td>
                                <input type="text" name="email_id[]" class="form-control" placeholder="Enter email id" id="email_id" >
                            </td>
                            <td>
                                <textarea type="text"  name="address[]" class="form-control" placeholder="Enter Address" id="address"><?php echo ($prty_addrss); ?></textarea>
                            </td>
                            <td><button class="btn btn-danger btn-md remove_dpnd_Row">-</button></td>
                        </tr>
                    `;
            $(".addDept").append(newRow);
            updateRowNumbers();
        });

        // Remove row 
        $(document).on("click", ".remove_dpnd_Row", function() {
            $(this).closest("tr").remove();
            updateRowNumbers();
        });

        // Update row numbers after adding/removing rows
        function updateRowNumbers() {
            $(".addDept tr").each(function(index) {
                $(this).find("span").text(index + 1); // Set row number
            });
        }
    });
</script>

<!-- DETAILS -->
<script>
    $(document).ready(function() {
        $("#addButton").click(function(e) {
            e.preventDefault();
            let newRow = `
                        <tr>
                            <td>
                                <input type="text" name="details_name[]" placeholder="Enter details" id="details_name" class="form-control" >
                            </td>
                            <td>
                                <input type="text" name="description[]" placeholder="Enter Description" id="description" class="form-control" >
                            </td>
                            <td><button class="btn btn-danger btn-md remove_dtlRows">-</button></td>
                        </tr>
                    `;
            $(".addDtls").append(newRow);
            updateRowNumbers();
        });

        // Remove row 
        $(document).on("click", ".remove_dtlRows", function() {
            $(this).closest("tr").remove();
            updateRowNumbers();
        });

        // Update row numbers after adding/removing rows
        function updateRowNumbers() {
            $(".addDept tr").each(function(index) {
                $(this).find("span").text(index + 1); // Set row number
            });
        }
    });
</script>
<script>
$(document).ready(function() {

    // Function to update remove buttons visibility
    function updateRemoveButtons(tableSelector, removeBtnClass) {
        let $table = $(tableSelector);
        let $rows = $table.find('tbody tr');

        $rows.find('.' + removeBtnClass).show(); // Show all buttons first
        if ($rows.length <= 1) {
            $rows.find('.' + removeBtnClass).hide(); // Hide button if only one row
        } else {
            $rows.first().find('.' + removeBtnClass).hide(); // Optional: hide first row button
        }
    }

    // Remove row click event
    $(document).on('click', '.removeRow, .remove_dpnd_Row, .remove_dtlRows', function(e) {
        e.preventDefault();

        let $row = $(this).closest('tr');

        // Only show OK alert before deletion
        alert("This row will be deleted."); 
        // Continue deletion automatically

        let crtRefId = $row.data('create-ref-id');
        let rowType = '';
        let rowId = '';

        if ($(this).hasClass('removeRow')) {
            rowType = 'row_id';
            rowId = $row.data('row-id');
        } else if ($(this).hasClass('remove_dpnd_Row')) {
            rowType = 'dpndrow_id';
            rowId = $row.data('dpndrow-id');
        } else if ($(this).hasClass('remove_dtlRows')) {
            rowType = 'dtlsrow_id';
            rowId = $row.data('dtlsrow-id');
        }

        if (rowId) {
            $.ajax({
                url: 'delete_create_case.php',
                type: 'POST',
                data: {
                    [rowType]: rowId,
                    create_ref_id: crtRefId
                },
                success: function(response) {
                    if (response.trim() === 'success') {
                        $row.remove();
                        alert("Row deleted successfully.");
                        updateAllRemoveButtons();
                    } else {
                        alert("Failed to delete the row. Please try again.");
                    }
                },
                error: function() {
                    alert("An error occurred while processing your request.");
                }
            });
        } else {
            $row.remove();
            updateAllRemoveButtons();
        }
    });

    // Update remove buttons on page load
    function updateAllRemoveButtons() {
        updateRemoveButtons('#nw_tbl', 'removeRow');
        updateRemoveButtons('#dpndnt_tab', 'remove_dpnd_Row');
        updateRemoveButtons('#other_tab', 'remove_dtlRows');
    }

    // Initial call to hide remove buttons for first row
    updateAllRemoveButtons();
});

</script>

<!-- Year Picker -->
<script>
    $(document).ready(function() {
        $('.caseyear').datetimepicker({
            allowInputToggle: true,
            showClose: true,
            showClear: true,
            showTodayButton: true,
            format: "YYYY",
            icons: {
                time: 'fa-sharp fa-solid fa-alarm-clock',
                date: 'fa-duotone fa-trash-can',
                up: 'fa fa-chevron-up',
                down: 'fa fa-chevron-down',
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-chevron-up',
                clear: 'fa fa-trash',
                close: 'fa fa-close'
            },

        });
    });
</script>
