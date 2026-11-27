<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');
include_once "../../../erp_reports/all_activity/function.php";
?>
<?php
$firdt = date('d-m-Y');
$firdts = date('01-m-Y', strtotime($firdt));
if (isset($_POST['rqstsbmt'])) // Add query
{
    $createdby = $_SESSION['ERP_SESS_ID'];
    $current_date = date("Y-m-d H:i:s");
    $acfrmno = mysqli_real_escape_string($con, $_POST['acfrmno']);
    if ($acfrmno == 'NA') {
        $acfrmno = 0;
    }
    $dt = date('Y-m-d H:i:s');
    $actoname = mysqli_real_escape_string($con, $_POST['actoname']);
    // Used only for map the data to whom the task given. actoid
    $actono = mysqli_real_escape_string($con, $_POST['actono']);
    if ($actono == 'NA') {
        $actono = 0;
    }
    $dbtcdtblnc = mysqli_real_escape_string($con, $_POST['dbtcdtblnc']);
    if ($dbtcdtblnc == '') {
        $dbtcdtblnc = '0';
    }
    $crdlmt = mysqli_real_escape_string($con, $_POST['crdlmt']);
    $projectnmid = mysqli_real_escape_string($con, $_POST['projectnmid']);
    $subproject = mysqli_real_escape_string($con, $_POST['subproject']);
    // project credit limit
    $subprj_value = mysqli_real_escape_string($con, $_POST['subprj_value']);
    $SprjCrL = mysqli_real_escape_string($con, $_POST['SprjCrL']);
    $SprjCrLId = mysqli_real_escape_string($con, $_POST['SprjCrLId']);
    $sprjDRCRbalance_sw = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance_sw']);
    $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
    $subprj_Incvalue = mysqli_real_escape_string($con, $_POST['subprj_Incvalue']);
    $subprj_Incvalue_SW = mysqli_real_escape_string($con, $_POST['subprj_Incvalue_SW']);
    // project credit limit
    $bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm']);
    $deptid = mysqli_real_escape_string($con, $_POST['deptid']);
    $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
    $organame = mysqli_real_escape_string($con, $_POST['organame']);
    $total_amount = mysqli_real_escape_string($con, $_POST['total_amount']); //$created_on = date('Y-m-d H:i:s'); total_amount
    $emergency_pay = mysqli_real_escape_string($con, $_POST['emergency_pay']);
    $pay_type = 'Payment';
    $prrecd = mysqli_query($con, "SELECT req_no from exp_payment_request where status='1' ORDER BY id DESC limit 1");
    $cntrd = mysqli_num_rows($prrecd);
    if ($cntrd > 0) {
        $rqnodata = mysqli_fetch_object($prrecd);
        $pr_reqno = $rqnodata->req_no;
        $get = explode("R", $pr_reqno);
        $incr = $get[1] + 1;
        $str = 'E/PR';
        $str .= $incr;
        $rqno = $str;
    } else {
        $rqno = 'E/PR1';
    }
    $cnt_stg_qr = mysqli_query($con, "SELECT `id`, `pyrq_minamt`, `pyrq_maxamt`, `pyrq_total_stage`, `created_by`, `created_on`, `status` FROM `exp_pyrq_payaprv_amount` WHERE `pyrq_maxamt`>=$total_amount LIMIT 1 ");
    $total_results = mysqli_num_rows($cnt_stg_qr);
    if ($total_results > 0) {
        $totalstg = mysqli_fetch_object($cnt_stg_qr);
        $amtrng_id = $totalstg->id;
        $total_aprv_stg = $totalstg->pyrq_total_stage;
        $datamove = "INSERT INTO `exp_payment_request` (`req_by`, `req_by_emp_code`, `req_no`, `req_time`, `req_for`, `req_for_emp_code`, `dr_cr_balnc`, `credit_limit`, `project_id`, `sub_project_id`,`subprj_value`,`SprjCrL`,`SprjCrLId`,`sprjDRCRbalance_sw`,`totInprcesAmntSubprjwise`,`subprj_Incvalue`,`subprj_Incvalue_SW`, `bill_milestone`, `dept_id`, `purpose`, `total_amount`, `amt_range_id`, `ttl_stg`, `stg_count_progrs`, `nxt_aprvl_stage`, `is_approve_show`, `created_by`, `created_on`, `status`,`prj_org_id`,`pay_type`,`approved_by`,`emergency_pay`) VALUES ('$createdby', '$acfrmno', '$rqno', '$dt', '$actoname', '$actono', '$dbtcdtblnc', '$crdlmt', '$projectnmid', '$subproject','$subprj_value','$SprjCrL','$SprjCrLId','$sprjDRCRbalance_sw','$totInprcesAmntSubprjwise','$subprj_Incvalue','$subprj_Incvalue_SW', '$bmsnm', '$deptid', '$purpose', '$total_amount', '$amtrng_id', '$total_aprv_stg', '0', '1', '0', '$createdby', '$current_date', '1','$organame','$pay_type','0','$emergency_pay')";
        $dataquery = mysqli_query($con, $datamove);
        $last_id = mysqli_insert_id($con);
        if ($dataquery) {
            $userid = $rqno;
            $expdata = "SELECT * FROM `exp_payment_request` where `id`=$last_id";
            $expquery = mysqli_query($con, $expdata);
            $expcnt = mysqli_num_rows($expquery);
            $dataexpquery = mysqli_fetch_object($expquery);
            $exp_id = $dataexpquery->id;
            $des = count($_POST['des']);
            for ($i = 0; $i < $des; $i++) {
                $desc =  mysqli_real_escape_string($con, $_POST['des'][$i]);
                $amount =  mysqli_real_escape_string($con, $_POST['amount'][$i]);
                $wd = 8989;
                if ($desc != '' || $amount != '') {
                    $expappendsql = "INSERT INTO `exp_expenditure` ( `payreq_id`, `description`, `amount`) VALUES ('$exp_id', '$desc', '$amount')";
                    $sql2 = mysqli_query($con, $expappendsql);
                }
            }
            //$last_inserted_id = mysqli_insert_id($con);
            $message = "Payment Request: $rqno added successfully.";
            $hold_days = 0;
            $remark = "Request Raised";
            $stage_no = 0;
            $hold_end_date = "0000-00-00";
            $approve_status = 0;
            $created_at = date("Y-m-d H:i:s");
            $created_by = $_SESSION['ERP_SESS_ID'];
            $ip_address = getenv("REMOTE_ADDR");
            $history_query = "INSERT INTO `exp_pyrq_aprvl_rcrd`(`exp_pyrq_id`, `aprvl_msg`, `hold_days`, `aprvr_id`, `created_on`, `action`, `aprvl_stg`, `hold_end_date`, `approve_status`, `ip_address`,`group_id`) VALUES ('$last_id','$message','$hold_days','$created_by','$created_at','$remark','$stage_no','$hold_end_date','$approve_status','$ip_address','1')";
            $history_sql = mysqli_query($con, $history_query);
            if ($history_sql) {
                if ($wd != '') {

                    //*******notification add*********///
                    $page_url = "expense/panel/payment_reqst_by_me/payreqbyme.php";
                    $menuid = getMenuById($con, $page_url);
                    $empid = $_SESSION['ERP_SESS_ID'];
                    $dept_id = getdeptid($con, $empid);
                    $stage_no = '0';
                    $status = '0';
                    $projectid = $projectnmid;
                    $subprojectid = $subproject;
                    $reqstamnt = $total_amount;
                    $refdata1 = $last_id;
                    $approval_date = date("Y-m-d H:i:s");
                    $ip_address = getenv("REMOTE_ADDR");
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $projectid, $subprojectid, $dept_id, $reqstamnt, $empid);
                    $status_type = "Added";
                    $notmsg = "Payment Request no. " . $rqno . " of Rs." . $total_amount . "Request by " . $_SESSION['ERP_SESS_FULLNAME'] . " is awaiting for First Stage Approval";
                    saveNotice($con, $refdata1, "Expense Payment Request", $rqno, 'expense/panel/exp_payapproval.php', $reqstamnt, $notmsg, $employeeid, $empid, $approval_date);
                    // all activity
                    $module = "Expense";
                    $sub_module = "Payment Request";
                    $sub_sub_module = "Request By Me";
                    $sub_sub_sub_module = "";
                    $sts_dtls = "Raised"; // put action status details 
                    $module_dtls = "expense/panel/payment_reqst_by_me/payreqbyme.php";
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $_SESSION['ERP_SESS_ID'], $sub_sub_module, $sub_sub_sub_module);
                    // all activity
                    echo "<script>alert('Payment Request Added Successfully.')</script>";
                    echo "<script>window.location='payreqbyme.php';</script>";
                } else {
                    $msg = "Payment request failed Successfully.!!!";
                }
            }
        }
    } else {
        $msg = "Total Amount Exceeds limit.";
    }
}
?>
<?php
if (isset($_POST['updatesbmt'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $acfrmnm = $_SESSION['ERP_SESS_ID'];
    $acfrmno = mysqli_real_escape_string($con, $_POST['acfrmno']);
    if ($acfrmno == 'NA') {
        $acfrmno = 0;
    }
    //$rqno = 'XYZ';
    $fetch_req_no_query = mysqli_query($con, "SELECT req_no FROM exp_payment_request WHERE id = '$id'");
    if ($fetch_req_no_query && mysqli_num_rows($fetch_req_no_query) > 0) {
        $expenseid = mysqli_fetch_object($fetch_req_no_query);
        $rqno = $expenseid->req_no;
    } else {

        $rqno = 'Unknown';
    }
    $dt = mysqli_real_escape_string($con, $_POST['dt']);
    $actoname = mysqli_real_escape_string($con, $_POST['actoname']);
    $actono = mysqli_real_escape_string($con, $_POST['actono']);
    if ($actono == 'NA') {
        $actono = 0;
    }
    $dbtcdtblnc = mysqli_real_escape_string($con, $_POST['dbtcdtblnc']);
    if ($dbtcdtblnc == '') {
        $dbtcdtblnc = 'NA';
    }
    $crdlmt = mysqli_real_escape_string($con, $_POST['crdlmt']);
    if ($crdlmt == 'NA') {
        $crdlmt = 0;
    }
    $projectnmid = mysqli_real_escape_string($con, $_POST['projectnmid']);
    $subproject = mysqli_real_escape_string($con, $_POST['subproject']);
    // project credit limit
    $subprj_value = mysqli_real_escape_string($con, $_POST['subprj_value']);
    $SprjCrL = mysqli_real_escape_string($con, $_POST['SprjCrL']);
    $SprjCrLId = mysqli_real_escape_string($con, $_POST['SprjCrLId']);
    $sprjDRCRbalance_sw = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance_sw']);
    $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
    $subprj_Incvalue = mysqli_real_escape_string($con, $_POST['subprj_Incvalue']);
    $subprj_Incvalue_SW = mysqli_real_escape_string($con, $_POST['subprj_Incvalue_SW']);
    // project credit limit
    $bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm']);
    $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
    $organame = mysqli_real_escape_string($con, $_POST['organame']);
    $total_amount = mysqli_real_escape_string($con, $_POST['total_amount']);
    $emergency_pay = mysqli_real_escape_string($con, $_POST['emergency_pay']);
    $pay_type = 'Payment';
    $des = count($_POST['des']);
    $cnt_stg_qr = mysqli_query($con, "SELECT * FROM `exp_pyrq_payaprv_amount` WHERE `pyrq_maxamt`>=$total_amount LIMIT 1");
    $total_results = mysqli_num_rows($cnt_stg_qr);

    if ($total_results > 0) {
        $totalstg = mysqli_fetch_object($cnt_stg_qr);
        $amtrng_id = $totalstg->id;
        $total_aprv_stg = $totalstg->pyrq_total_stage;
        $datamove = "UPDATE exp_payment_request SET `dr_cr_balnc` = '$dbtcdtblnc', `credit_limit` = '$crdlmt', `project_id` = '$projectnmid', `sub_project_id` = '$subproject',`subprj_value` = '$subprj_value',`SprjCrL` = '$SprjCrL',`SprjCrLId` = '$SprjCrLId',`sprjDRCRbalance_sw` = '$sprjDRCRbalance_sw',`totInprcesAmntSubprjwise` = '$totInprcesAmntSubprjwise',`subprj_Incvalue` = '$subprj_Incvalue',`subprj_Incvalue_SW` = '$subprj_Incvalue_SW', `bill_milestone` = '$bmsnm',  `purpose` = '$purpose', `total_amount` = '$total_amount', `ttl_stg` = '$total_aprv_stg', `stg_count_progrs` = '0', `is_approve_show` = '0', `amt_range_id` = '$amtrng_id', `pay_type` = '$pay_type', `approved_by` = '0',`emergency_pay` = '$emergency_pay' WHERE `id` = '$id'";

        $dataquery = mysqli_query($con, $datamove);

        if ($dataquery) {
            $sqlmove = "SELECT * FROM exp_payment_request WHERE `id`='$id'";
            $sqlquery = mysqli_query($con, $sqlmove);
            $expenseid = mysqli_fetch_object($sqlquery);

            $delexpenditure = "DELETE FROM `exp_expenditure` WHERE `payreq_id`='$expenseid->id'";
            $delquery = mysqli_query($con, $delexpenditure);

            if ($delquery) {
                $des = count($_POST['des']);
                if ($des > 0) {
                    for ($i = 0; $i < $des; $i++) {
                        $desc = mysqli_real_escape_string($con, $_POST['des'][$i]);
                        $amount = mysqli_real_escape_string($con, $_POST['amount'][$i]);
                        if ($desc != '' || $amount != '') {
                            $expappendsql = "INSERT INTO `exp_expenditure` (payreq_id, description, amount) VALUES ('$expenseid->id', '$desc', '$amount')";
                            $sql2 = mysqli_query($con, $expappendsql);
                            if (!$sql2) {
                                echo "Error inserting expenditure: " . mysqli_error($con);
                            }
                        }
                    }

                    $message = "Payment Request  updated successfully.";
                    $hold_days = 0;
                    $remark = "Updated";
                    $stage_no = 0;
                    $hold_end_date = "0000-00-00";
                    $approve_status = 0;
                    $created_at = date("Y-m-d H:i:s");
                    $created_by = $_SESSION['ERP_SESS_ID'];
                    $ip_address = getenv("REMOTE_ADDR");

                    $up_payreq_history_details = "INSERT INTO `exp_pyrq_aprvl_rcrd` ( exp_pyrq_id,  aprvl_msg, hold_days, aprvr_id, created_on, action, aprvl_stg, hold_end_date, approve_status, ip_address,group_id) VALUES ('$id', '$message', '$hold_days', '$created_by', '$created_at', '$remark', '$stage_no', '$hold_end_date', '$approve_status', '$ip_address','1')";
                    $history_sql = mysqli_query($con, $up_payreq_history_details);
                    if ($history_sql) {

                        //*******notification add*********///
                        $page_url = "expense/panel/payment_reqst_by_me/payreqbyme.php";
                        $menuid = getMenuById($con, $page_url);
                        $empid = $_SESSION['ERP_SESS_ID'];
                        $dept_id = getdeptid($con, $empid);
                        $stage_no = '0';
                        $status = '0';
                        $projectid = $projectnmid;
                        $subprojectid = $subproject;
                        $reqstamnt = $total_amount;
                        $refdata1 = $id;
                        $approval_date = date("Y-m-d H:i:s");
                        $ip_address = getenv("REMOTE_ADDR");
                        $expnmsg_sql =  "UPDATE exp_pyrq_aprvl_rcrd SET approve_status ='94'  WHERE exp_pyrq_id = '" . $id . "'";
                        $sql_query5 = mysqli_query($con, $expnmsg_sql);
                        //$employeeid =checkbutton($con, $menuid, $stage_no, $status, $projectid, $subprojectid, $deptid, $reqstamnt, $gettable, $colfield1, $refdata1, $created_by);
                        $employeeid = getapprover($con, $menuid, $stage_no, $status, $projectid, $subprojectid, $dept_id, $reqstamnt, $empid);
                        $status_type = "Updated";
                        $notmsg = "Payment Request no. " . $rqno . " of Rs." . $total_amount . "Updated by " . $_SESSION['ERP_SESS_FULLNAME'] . " is awaiting for First Stage Approval";
                        saveNotice($con, $refdata1, "Expense Payment Request", $rqno, 'expense/panel/exp_payapproval.php', $reqstamnt, $notmsg, $employeeid, $empid, $approval_date);
                        // all activity
                        $module = "Expense";
                        $sub_module = "Payment Request";
                        $sub_sub_module = "Request By Me";
                        $sub_sub_sub_module = "";
                        $sts_dtls = "Update"; // put action status details 
                        $module_dtls = "expense/panel/payment_reqst_by_me/payreqbyme.php";

                        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $_SESSION['ERP_SESS_ID'], $sub_sub_module, $sub_sub_sub_module);
                        // all activity
                        echo "<script>alert('Payment Request Updated Successfully.')</script>";
                        echo "<script>window.location='payreqbyme.php';</script>";
                    } else {
                        echo "Error inserting history: " . mysqli_error($con);
                    }
                }
            } else {
                echo "Error deleting expenditure: " . mysqli_error($con);
            }
        } else {
            echo "Error updating payment request: " . mysqli_error($con);
        }
    } else {
        $msg = "Total Amount Exceeds limit.";
        echo "<script>alert('$msg')</script>";
    }
}
?>
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($con, "SELECT * from exp_payment_request where id='$id'");
    $fetch = mysqli_fetch_object($query);
    $dptnmquery = mysqli_query($con, "SELECT `dept_name` from `hr_department` WHERE `id`='$fetch->dept_id'");
    $fetchdptnm = mysqli_fetch_object($dptnmquery);
    $department = $fetchdptnm->dept_name;

    $projectid = $fetch->project_id;
    $sqlprojnm = mysqli_query($con, "SELECT pname, id FROM prj_project WHERE id=$projectid");
    $fetchprojnm = mysqli_fetch_object($sqlprojnm);

    $project_query = mysqli_query($con, "SELECT ptype, ptype_org FROM prj_project WHERE id=$projectid");
    $project = mysqli_fetch_object($project_query);

    $org_query = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE status='1'");
    if ($project->ptype == "Corporate" && empty($project->ptype_org)) {
        $org_query = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE status='1'");
    } else {
        $org_query = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE id='$fetch->prj_org_id' AND status='1'");
    }
}

$empid = $_SESSION['ERP_SESS_ID'];
$empfnm = $_SESSION['ERP_SESS_FULLNAME'];
$empunm = $_SESSION['ERP_SESS_USER'];
$emputyp = $_SESSION['ERP_SESS_USERTYPE'];
$dt = date('d-m-Y h:i:s');
?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<style type="text/css">
    .iti {
        position: relative;
        display: block;
    }
</style>
<title><?php if (isset($_GET['id'])) {
            echo "Update Payment Request";
        } else {
            echo "Add Payment Request";
        } ?> : Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center"><?php if (isset($_GET['id'])) {
                                                                        echo "Update Payment Request :";
                                                                    } else {
                                                                        echo "Add Payment Request :";
                                                                    } ?>
                    <span class="float-right list_icon mt-1">
                        <a href="javascript: history.go(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="form-row" enctype="multipart/form-data">
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="ltr_ctg_nm"> Request By Name :</label>
                                    <input type="text" class="form-control" name="acfrmnm" id="acfrmnm" value="<?php echo $empfnm; ?>" readonly>
                                    <input type="hidden" class="form-control" name="acfrmnm" id="acfrmnm" value="<?php echo $empid; ?>" readonly>
                                    <div class="col-md-12" id="errorreq_by" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="req_bymsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="ltr_ctg_nm"> Request By Emp Code :</label>
                                    <?php
                                    $empcode = "SELECT * from hr_assign_department where empname_id =$empid";
                                    $empcodequery = mysqli_query($con, $empcode);
                                    $empcodedata = mysqli_fetch_object($empcodequery);
                                    ?>
                                    <input type="text" class="form-control" name="acfrmno" id="acfrmno" value="<?php if (isset($_GET['id'])) {
                                                                                                                    if ($fetch->req_by_emp_code != 0) {
                                                                                                                        echo $fetch->req_by_emp_code;
                                                                                                                    } else {
                                                                                                                        echo "NA";
                                                                                                                    }
                                                                                                                } else if ($empcodedata) {
                                                                                                                    echo "$empcodedata->emp_cre_id";
                                                                                                                } else {
                                                                                                                    echo "NA";
                                                                                                                } ?>" readonly>
                                    <div class="col-md-12" id="errorrent_type" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="rent_typemsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">

                                <div class="form-group">
                                    <label for="payreqfor">Payment Type</label>
                                    <?php
                                    $allowed_users = ['84', '520', '907', '664'];
                                    $is_allowed = in_array($_SESSION['ERP_SESS_ID'], $allowed_users);
                                    $emerg = isset($_GET['id']) ? $fetch->emergency_pay : '';
                                    ?>
                                    <select class="form-control" name="emergency_pay" id="emergency">
                                        <option value="">---Select---</option>
                                        <option value="0" <?php echo ($emerg == '0') ? 'selected' : '' ?>>Normal Payment</option>
                                        <?php if ($is_allowed): ?>
                                            <option value="1" <?php echo ($emerg == '1') ? 'selected' : '' ?>>Urgent Payment (Urgent Payment without Credit Limit.)</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="col-md-12" id="err_emer" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="emeg_cd_idmsg"></strong>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="ltr_ctg_nm"> Date And Time :</label>
                                    <?php if (isset($_GET['id'])) { ?>
                                        <input type="text" class="form-control" name="dt" id="dt" value="<?php echo $fetch->req_time; ?>" readonly>
                                    <?php } else { ?>
                                        <input type="text" class="form-control" name="dt" id="dt" value="<?php echo $dt; ?>" readonly>
                                    <?php } ?> <!--  -->

                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="ltr_ctg_nm">Request For Name:</label>
                                    <select id="actoid" name="actoname" class="form-control select2">
                                        <?php
                                        if (isset($_GET['id'])) {
                                            $requestfor = $fetch->req_for; //  ////////####################### query #########
                                            $sqlmove = mysqli_query($con, "SELECT x.ref_id, x.position, y.id,y.fullname AS name, y.status, d.dept_name, p.req_for FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN exp_payment_request p ON p.req_for = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND x.emp_name ='$requestfor' AND y.status = '1' AND NOT EXISTS (
                                        SELECT emp, acc_clearance_status
                                        FROM fin_fnf f
                                        WHERE f.emp = y.id
                                        AND f.acc_clearance_status IS NOT NULL
                                        AND f.acc_clearance_status <> '') UNION SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name, p.req_for FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN exp_payment_request p ON p.req_for = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id ='$requestfor' AND y.status = '1' AND NOT EXISTS (
                                        SELECT emp, acc_clearance_status
                                        FROM fin_fnf f
                                        WHERE f.emp = y.id
                                        AND f.acc_clearance_status IS NOT NULL
                                        AND f.acc_clearance_status <> '')");
                                            $fetchmove = mysqli_fetch_object($sqlmove);
                                            if ($fetchmove->id == '0') {
                                                $actoname = "Other";
                                            } else {
                                                $actoname = $fetchmove->name . " (" . $fetchmove->dept_name . ", " . $fetchmove->position . ")";
                                            }
                                        ?>
                                            <option value="<?php echo $requestfor; ?>"><?php echo $actoname; ?></option>
                                        <?php } else { ?>
                                            <option value="-1">--Choose Employees--</option>
                                            <?php

                                            $sql = "SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.status = '1' AND NOT EXISTS (
                                        SELECT emp, acc_clearance_status
                                        FROM fin_fnf f
                                        WHERE f.emp = y.id
                                        AND f.acc_clearance_status IS NOT NULL
                                        AND f.acc_clearance_status <> '') UNION SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.status = '1' AND NOT EXISTS (
                                        SELECT emp, acc_clearance_status
                                        FROM fin_fnf f
                                        WHERE f.emp = y.id
                                        AND f.acc_clearance_status IS NOT NULL
                                        AND f.acc_clearance_status <> '') ORDER BY id ASC";
                                            //echo "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'";
                                            $query = mysqli_query($con, $sql);
                                            while ($data = mysqli_fetch_object($query)) {
                                                if ($data->id == '0') {
                                                    $optionName = "Other";
                                                } else {
                                                    $optionName = $data->name . " (" . $data->dept_name . ", " . $data->position . ")";
                                                }
                                            ?>
                                                <option value="<?php echo $data->id; ?>"> <?php echo $optionName; ?></option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>
                                <div class="col-md-12" id="errorreq_fr" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="req_frmsg"></strong>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="ltr_ctg_nm">Request For Emp Code :</label>
                                    <input type="text" class="form-control" name="actono" id="actono" value="<?php if (isset($_GET['id'])) {
                                                                                                                    if ($fetch->req_for_emp_code != 0) {
                                                                                                                        echo $fetch->req_for_emp_code;
                                                                                                                    } else {
                                                                                                                        echo "NA";
                                                                                                                    }
                                                                                                                } ?>" placeholder="Enter Request For Emp Code" readonly>
                                </div>
                                <div class="col-md-12" id="erroremp_cd" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="emp_cd_idmsg"></strong>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Debit Or Credit Balance :</label>
                                    <?php if (isset($_GET['id'])) { ?>
                                        <input type="text" class="form-control" name="dbtcdtblnc" id="dbtcdtblnc" value="<?php echo "$fetch->dr_cr_balnc";  ?>" onclick="showempledger()" readonly>
                                    <?php } else { ?>
                                        <input type="text" class="form-control" name="dbtcdtblncchk" id="dbtcdtblncchk" value="" autocomplete="off" data-toggle="modal" data-target="#myModal" onclick="showempledger()" readonly>
                                        <input type="hidden" class="form-control" name="dbtcdtblnc" id="dbtcdtblnc" value="" autocomplete="off" data-toggle="modal" data-target="#myModal" onclick="showempledger()" readonly>
                                    <?php } ?>
                                </div>
                                <div class="col-md-12" id="errorrate" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="ratemsg"></strong>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="ltr_ctg_nm">Credit Limit :</label>
                                    <input type="text" class="form-control" name="crdlmt" id="crdlmt" value="<?php if (isset($_GET['id'])) {
                                                                                                                    if ($fetch->credit_limit != 0) {
                                                                                                                        echo "$fetch->credit_limit";
                                                                                                                    } else {
                                                                                                                        echo "NA";
                                                                                                                    }
                                                                                                                }  ?>" placeholder="Enter Credit limit" readonly>
                                </div>
                                <div class="col-md-12" id="errorcredlimt" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="credlimtmsg"></strong>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="ltr_ctg_nm">Inprocess Amount :</label>
                                    <input type="text" class="form-control" name="inprogamnt" id="inprogamnt" placeholder="Enter Inprocess Amount" <?php if (isset($_GET['id'])) { ?> onclick="edtshowinprocessrcd('', 'alledInprocessDetails')" <?php } else { ?> onclick="showinprocessrcd('', 'allInprocessDetails')" <?php }  ?> readonly>
                                    <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
                                    <input type="hidden" class="form-control" name="pendingtoAsignDtls" id="pendingtoAsignDtls" placeholder="Approve but not paied" readonly>
                                    <input type="hidden" name="bankimport" id="bankimport" value="">
                                </div>
                                <div class="col-md-12" id="errorcredlimt" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="credlimtmsg"></strong>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="ltr_ctg_nm">Available Amount :</label>
                                    <input type="text" class="form-control" name="avalamnt" id="avalamnt" value="" placeholder="Enter Credit limit" readonly>
                                </div>
                                <div class="col-md-12" id="errorcredlimt" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="credlimtmsg"></strong>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="ltr_ctg_nm"> Department :</label>
                                    <input type="text" class="form-control" name="deptnm" id="deptnm" value="<?php if (isset($_GET['id'])) {
                                                                                                                    if ($fetch->dept_id != 0) {
                                                                                                                        echo $department;
                                                                                                                    } else {
                                                                                                                        echo "NA";
                                                                                                                    }
                                                                                                                } ?>" placeholder="Department" readonly="">
                                    <input type="hidden" class="form-control" name="deptid" id="deptid" value="" placeholder="Department" readonly="">
                                </div>
                                <div class="col-md-12" id="errorrate" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="ownermsg"></strong>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="ltr_ctg_nm"> Project :</label>
                                    <select id="projectnm" name="projectnmid" class="form-control select2">
                                        <?php
                                        if (isset($_GET['id'])) {
                                            $projectid = $fetch->project_id;
                                            $sqlprojnm = mysqli_query($con, "SELECT pname,id from `prj_project` where id=$projectid");
                                            $fetchprojnm = mysqli_fetch_object($sqlprojnm); ?>
                                            <option value="<?php echo $fetchprojnm->id; ?>"><?php echo $fetchprojnm->pname; ?></option>
                                        <?php } ?>
                                        <option value="-1"> Choose Project </option>
                                        <?php
                                        $pq = "SELECT * FROM `prj_project` where status = '1'";
                                        $pfq = mysqli_query($con, $pq);
                                        while ($pgq = mysqli_fetch_object($pfq)) { ?>
                                            <option value="<?php echo $pgq->id; ?>"> <?php echo $pgq->pname; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-12" id="errorprjct" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="prjctmsg"></strong>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="organame"> Organisation :</label>
                                    <select class="form-control select2" name="organame" id="organame" required>
                                        <?php
                                        if (isset($_GET['id'])) {
                                            while ($org = mysqli_fetch_object($org_query)) {
                                                $selected = ($org->id == $fetch->prj_org_id) ? 'selected' : '';
                                                echo "<option value='$org->id' $selected>$org->organisation</option>";
                                            }
                                        } else {
                                            echo "<option value=''>--- Select Organisation ---</option>";
                                        }
                                        ?>

                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="ltr_ctg_nm">Sub - Project :</label>
                                    <?php
                                    if (isset($_GET['id'])) {
                                        $subproject = $fetch->sub_project_id;
                                        if ($subproject == 0) {
                                    ?>
                                            <select id="subprojectid" name="subproject" class="form-control select2" required>
                                                <option value="0"><?php echo "NA"; ?></option>
                                                <?php
                                                $sqlsubprojnmso = mysqli_query($con, "SELECT spname,id from `prj_subproject` where pid=$fetchprojnm->id");   // #### query #########
                                                while ($fetchsubprojnm = mysqli_fetch_object($sqlsubprojnmso)) {
                                                ?>
                                                    <option value="<?php echo $fetchsubprojnm->id; ?>"><?php echo $fetchsubprojnm->spname; ?></option>
                                                <?php } ?>
                                            </select>
                                        <?php
                                        } else {
                                            $sqlsubprojnm = mysqli_query($con, "SELECT spname,id from `prj_subproject` where id=$subproject");         //  ######## query #########
                                            $fetchsubprojnm = mysqli_fetch_object($sqlsubprojnm); ?>
                                            <select id="subprojectid" name="subproject" class="form-control select2">
                                                <option value="<?php echo $fetchsubprojnm->id; ?>"><?php echo $fetchsubprojnm->spname; ?></option>
                                                <?php
                                                while ($fetchsubprojnm = mysqli_fetch_object($sqlsubprojnmso)) {
                                                ?>
                                                    <option value="<?php echo $fetchsubprojnm->id; ?>"><?php echo $fetchsubprojnm->spname; ?></option>
                                                <?php } ?>
                                            </select>
                                        <?php   }
                                    } else {
                                        ?>
                                        <select id="subprojectid" name="subproject" class="form-control select2" required>
                                            <option value="0">--Choose Sub Project--</option>
                                        </select>
                                    <?php } ?>
                                </div>
                                <div class="col-md-12" id="errormachine_typ" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="machine_typmsg"></strong>
                                </div>
                            </div>
                            <!-- project cr limit -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="totvendorpaid">Project Value </label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control" name="subprj_value" id="subprj_value" placeholder="0.00" readonly>
                                    </div>
                                    <div class="col-md-12" id="errorsubprjVal" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="subprjValmmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label for="prjnm">Project Credit Limit <span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="SprjCrL" id="SprjCrL" onclick="extractDetails('creditLimitview', 'SubPrjCrlView')" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" class="form-control" name="SprjCrLId" id="SprjCrLId" readonly>
                                    <div class="col-md-12" id="errorprjcrl" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="prjcrlmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="totvendorpaid">Project Debit/Credit Balance </label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control pointer-cursor" name="sprjDRCRbalance_sw" id="sprjDRCRbalance_sw" onclick="extractDetails('', 'sprjDRCRDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                        <input type="hidden" class="form-control" name="sprjDRCRbalance" id="sprjDRCRbalance" readonly> <!----Subproject wise total Collection Amount--->
                                        <input type="hidden" class="form-control" name="sprjOveralCollection" id="sprjOveralCollection" readonly> <!----Subproject wise total Collection Amount--->
                                        <input type="hidden" class="form-control" name="sprjOveralPaidAmount" id="sprjOveralPaidAmount" readonly> <!---- Subproject Wise total paid Amount ='2' --->
                                    </div>
                                    <div class="col-md-12" id="errorsubprjValInc" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="subprjIncValmmsg"></strong>
                                    </div>
                                </div>
                            </div>

                            <!--  -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label for="prjnm">Project Inprocess Amount<span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="totInprcesAmntSubprjwise" id="totInprcesAmntSubprjwise" onclick="extractDetails('', 'sprjDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly> <!----Payment Request Pending Sub-project Wise--->
                                    <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                                    <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                                    <input type="hidden" class="form-control" name="H_PendingChequeEntry" id="H_PendingChequeEntry" readonly> <!----Cheque Entry Pending Project  Wise //Newly did 16-04-2026--->
                                    <input type="hidden" class="form-control" name="I_ApprovedChequeEntryNotIssued" id="I_ApprovedChequeEntryNotIssued" readonly> <!----Cheque Entry aprpoved but not Issued Project  Wise //Newly did 16-04-2026--->
                                    <div class="col-md-12" id="errorprjInpAmnt" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="prjInpAmntmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label for="sprjnmb">Project Balance <span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="hidden" class="form-control" name="subprj_Incvalue" id="subprj_Incvalue" placeholder="0.00" readonly>
                                    <input type="text" class="form-control" name="subprj_Incvalue_SW" id="subprj_Incvalue_SW" placeholder="0.00" readonly>
                                    <div class="col-md-12" id="errorsprjBamount" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="sprjBamountmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-top: 27px;">
                                <label for="note" style="color:red"> ** Note :</label>
                                <label for=""> Project Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Project_Credit_Limit <label style="color:red"> + </label> Project Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Project_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
                            </div>
                            <!-- project cr limit -->
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="ltr_ctg_nm">Billing Milestone :</label>
                                    <select class="form-control select2" name="bmsnm" id="bmsid">
                                        <?php
                                        if (isset($_GET['id'])) {
                                            $bms = $fetch->bill_milestone;
                                            if ($bms == 0) {
                                                echo "<option value='0'>No Records Found</option>";
                                            } else {
                                                $gtbmsqr = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `id`='$bms'");
                                                $getbms = mysqli_fetch_object($gtbmsqr);
                                                echo "<option value='" . $getbms->id . "'>" . $getbms->sub_bms . "</option>";
                                            }
                                        }
                                        ?>
                                        <option value="">--- Select Biling Milestone ---</option>
                                        <?php
                                        $bmsid = $fetch->bill_milestone;
                                        $getbmsqr = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `project_id`='$bmsid'");
                                        while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                            echo "<option value='" . $fthbms->id . "'>" . $fthbms->sub_bms . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-12" id="errormachine_typ" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="machine_typmsg"></strong>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Purpose :</label>
                                    <input type="text" class="form-control" name="purpose" id="purpose" value="<?php if (isset($_GET['id'])) {
                                                                                                                    if ($fetch->purpose != '') {
                                                                                                                        echo "$fetch->purpose";
                                                                                                                    } else {
                                                                                                                        echo "NA";
                                                                                                                    }
                                                                                                                } ?>" autocomplete="off" placeholder="Enter Your Purpose">
                                </div>
                                <div class="col-md-12" id="errorpurpose" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="purposemsg"></strong>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" style="display: none;" id="shwdtlsid">
                                <div class="form-group">
                                    <label>Previous Payment Request : </label>
                                    <a onclick="showemplepayment()">Show</a>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="ltr_ctg_nm">Expenditure :</label>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="ltr_ctg_nm">Employee Amount :</label>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="ltr_ctg_nm">Description :</label>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <button class="btn btn-primary btn-xs add_field_button">+</button>
                                    </div>
                                </div>
                            </div>
                            <?php if (!isset($_GET['id'])) { ?>
                                <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12 ">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="number" step="0.01" class="form-control sum" id="amnt" name="amount[]" placeholder="amount expenses" autocomplete="off" onkeyup="calc();" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12" id="erroramount" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 14px;" id="amountmsg"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <textarea name="des[]" id="des" class="form-control" rows="2" placeholder=" description of expenses " style="resize:none"></textarea>
                                        </div>
                                        <div class="col-md-12" id="errordesc" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 14px;" id="descmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                            <div class="col-lg-12 input_fields_wrap">
                                <?php
                                if (isset($_GET['id'])) {
                                    $payreqid = $fetch->id;
                                    //echo $fetch->id;
                                    $expenditure = mysqli_query($con, "SELECT * from exp_expenditure where payreq_id='$payreqid'");
                                    $datacount = mysqli_num_rows($expenditure);
                                    $y = 1;
                                    while ($expendituredata = mysqli_fetch_object($expenditure)) {
                                ?>
                                        <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12" id="append">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                        <input type="number" step="0.01" class="form-control sum" id="amnt" name="amount[]" value="<?php echo $expendituredata->amount; ?>" placeholder="amount expenses" autocomplete="off" onkeyup="calc();" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <textarea name="des[]" id="des" class="form-control" id="des" rows="2" placeholder="description of expenses" style="resize:none" required><?php echo $expendituredata->description; ?></textarea>
                                                </div>
                                            </div>
                                            <?php if ($y > 1) { ?>
                                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;">X</button>
                                                    </div>
                                                </div>
                                            <?php }
                                            $y++;  ?>
                                        </div>
                                <?php }
                                }  ?>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Total Amount :</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control" name="total_amount" id="total_amount" placeholder="Total amount here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                    echo $fetch->total_amount;
                                                                                                                                                                } ?>" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade" id="getCodeModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            <h4 class="modal-title"></h4>
                                        </div>
                                        <div class="modal-body" style="padding-top:20px;overflow-y: auto;max-height: calc(100vh - 200px);">
                                            <div class="form-row">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                                    <input type="text" name="fdts" id="fdts" value="<?php echo $firdts; ?>" class="form-control" onblur="showempledger(this.value)">
                                                </div>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                                    <input type="text" name="tdts" id="tdts" value="<?php echo $firdt; ?>" class="form-control" onblur="showempledger(this.value)">
                                                </div>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                                    <select name="org" id="org" class="form-control" onchange="showempledger(this.value)">
                                                        <option value="1000">All</option>
                                                        <?php
                                                        $sqll = mysqli_query($con, "select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
                                                        while ($rr = mysqli_fetch_object($sqll)) {
                                                            $ids = $rr->id;
                                                            $organisation = $rr->organisation;
                                                        ?>
                                                            <option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                            <div id="getCode"></div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade" id="gethistModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            <h4 class="modal-title">Manufacture Debtors Ledger Statement</h4>
                                        </div>
                                        <div class="modal-body" id="gethist" style="padding-top:0px;"></div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade" id="getinpModal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document" style="min-width: 60vw; max-width: 60vw; min-height: 60vh;">
                                    <div class="modal-content" style="border: 2px solid black;">
                                        <div class="bg-success modal-header">
                                            <button type="button" class="close" onclick="$('#getinpModal').modal('hide');" aria-label="Close" style="color: red;"><span aria-hidden="true">&times;</span></button>
                                            <h5 class="modal-title text-center  alert-success" id="myModalLabel" role="heading" aria-level="2"><strong>Total Inprocess Amount Details</strong></h5>
                                        </div>
                                        <div class="modal-body" id="getinp" style="padding-top:0px;"></div>
                                        <div class="bg-success modal-footer">
                                            <button type="button" class="btn btn-danger" onclick="$('#getinpModal').modal('hide');">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade" id="myModal2" role="dialog">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content" style="background-color: #fafafa;">
                                        <div class="modal-header">
                                            <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
                                            <h4 class="modal-title" id="invdtlmodhead">Details</h4>
                                        </div>
                                        <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy"></div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Second Modal -->
                            <div class="modal fade" id="myModal69" role="dialog">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
                                            <h4 class="modal-title" id="invdtlmodhead3">Note Details</h4>
                                        </div>
                                        <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy3"></div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                                <input type="hidden" name="" id="editedid" value="<?php if (isset($_GET['id'])) {
                                                                                        echo  "1";
                                                                                    } else {
                                                                                        echo "0";
                                                                                    } ?>">
                                <input type="hidden" name="" id="acteditedid" value="<?php if (isset($_GET['id'])) {
                                                                                            echo  $_GET['id'];
                                                                                        } else {
                                                                                            echo "0";
                                                                                        } ?>">
                                <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                echo "updatesbmt";
                                                            } else {
                                                                echo "rqstsbmt";
                                                            } ?>" id="rqstsbmt" value="<?php if (isset($_GET['id'])) {
                                                                                            echo  "UPDATE";
                                                                                        } else {
                                                                                            echo "REQUEST";
                                                                                        } ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        //var max_fields      = 10; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap"); //Fields wrapper
        var add_button = $(".add_field_button"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault(); //max input box allowed
            $(wrapper).append('<div class="col-lg-12 col-md-4 col-sm-6 col-xs-12" id="append"><div class="col-lg-3 col-md-4 col-sm-6 col-xs-12"><div class="form-group"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="number" step="0.01" class="form-control sum" id="" name="amount[]" placeholder="amount expenses" autocomplete="off" onkeyup="calc();" required></div></div></div><div class="col-lg-3 col-md-4 col-sm-6 col-xs-12"><div class="form-group"><textarea name="des[]" id="des" class="form-control"  rows="2"  placeholder=" description of expenses " style="resize:none" required></textarea></div></div><div class="col-lg-4"><button class="btn btn-danger btn-xs " id="remove_field"style="margin-top:3px;">X</button></div></div>'); //add input box
            //  }
        });
        $(wrapper).on("click", "#remove_field", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            calc();
        });
        var editedid = $("#editedid").val();
        var acteditedid = $("#acteditedid").val();
        var actoid = $("#actoid").val();
        if (editedid == '1') {
            $.ajax({
                url: "ajax/edtinprocesscheckemp.php",
                data: {
                    action: "editedid",
                    acteditedid: acteditedid,
                    actoid: actoid
                },
                type: 'POST',
                success: function(hulk) {
                    var sd = $.trim(hulk);
                    var str = sd;
                    var dprtinfo = str.split("*");
                    var getinttype = Math.sign(dprtinfo[1]);
                    if (getinttype == "1") {
                        var baltype = "Credit";
                    } else if (getinttype == "-1") {
                        var baltype = "Debit";
                    } else if (getinttype == "0") {
                        var baltype = "";
                    }
                    if (dprtinfo[1] == "0.00") {
                        var famnt = parseInt(dprtinfo[0]) - parseInt(dprtinfo[2]);
                    }
                    if (baltype == "Debit") {
                        var chkamnt = parseInt(dprtinfo[0]) + parseInt(dprtinfo[1]);
                        var famnt = parseInt(chkamnt) - parseInt(dprtinfo[2]);
                    }
                    if (baltype == "Credit") {
                        var chkamnt = parseInt(dprtinfo[0]) + parseInt(dprtinfo[1]);
                        var famnt = parseInt(chkamnt) - parseInt(dprtinfo[2]);
                    }
                    document.getElementById("inprogamnt").value = dprtinfo[2];
                    document.getElementById("pendingtoApprove").value = dprtinfo[3];
                    document.getElementById("bankimport").value = dprtinfo[4];
                    document.getElementById("pendingtoAsignDtls").value = dprtinfo[5];
                    document.getElementById("avalamnt").value = famnt;
                }
            });
        }
    });
</script>
<script type="text/javascript">
    $("#actoid").change(function() {
        var actoid = $("#actoid").val();
        //alert ('hi');
        if (actoid != '') {
            $.ajax({
                url: "ajax/checkempid1.php",
                data: {
                    s_nm: actoid
                },
                type: 'POST',
                success: function(hulk) {
                    // alert(hulk);
                    var sd = $.trim(hulk);
                    //$("#actono").val(sd);
                }
            });
        }
    })
    $("#projectnm").change(function() {
        var projectnm = $("#projectnm").val();
        if (projectnm != '') {
            $.ajax({
                url: "projectnm.php",
                data: {
                    bms: projectnm
                },
                type: 'POST',
                success: function(hulk) {
                    var sd = $.trim(hulk);
                    $("#bmsid").html(sd);
                }
            });
        }
    })
    $("#projectnm").change(function() {
        var projectnm = $("#projectnm").val();
        if (projectnm != '') {
            $.ajax({
                url: "projectnm.php",
                data: {
                    pnm: projectnm
                },
                type: 'POST',
                success: function(hulk) {
                    var pd = $.trim(hulk);
                    $("#subprojectid").html(pd);
                }
            });
        }
    })

    $("#projectnm").change(function() {
        var projectnm = $("#projectnm").val();
        if (projectnm != '') {
            $.ajax({
                url: "projectnm.php",
                data: {
                    org: projectnm,
                    Type: 'paymentRequest'
                },
                type: 'POST',
                success: function(response) {
                    $("#organame").html($.trim(response));
                }
            });
        }
    });
    // prj cr lmt
    $("#projectnm").change(function() {
        $("#subprj_value").val('');
        $("#SprjCrL").val('');
        $("#SprjCrLId").val('');
        $("#sprjDRCRbalance_sw").val('');
        $("#sprjDRCRbalance").val('');
        $("#sprjOveralCollection").val('');
        $("#sprjOveralPaidAmount").val('');
        $("#totInprcesAmntSubprjwise").val('');
        $("#totPenPayreqSubprjWise").val('');
        $("#totPenPayAsignSubprjWise").val('');
        $("#totPenBankImpSubprjWise").val('');
        $("#subprj_Incvalue").val('');
        $("#subprj_Incvalue_SW").val('');
    })


    $("#projectnm").change(function() {
        var projectnm = $("#projectnm").val();
        var sub_projectnm = $("#subprojectid").val();
        var org = $("#organame").val();
        var pageType = $("#acteditedid").val();

        if (projectnm != '') {
            $.ajax({
                // url: "project_crLimit.php",
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'getProjectReportValueNew',
                    p_id: projectnm,
                    pageType:pageType,
                    requestType:'Expense',


                },
                type: 'POST',
                success: function(response) {
                    $("#Loader").html('');

                    // Parse the JSON response
                    var parsedResponse = JSON.parse(response);

                    // ==========================================
                    // 1. PROJECT DETAILS (From ProjectDtls array)
                    // ==========================================
                    $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
                    $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
                    $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                    $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);

                    // ==========================================
                    // 2. THE MAIN TOTALS (From totals array)
                    // ==========================================
                    // Your A, B, C, D metrics
                    $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                    $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                    $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                    $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);
                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026

                    // The Overall Balances
                    $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
                    $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);

                    // The Dr/Cr Balances
                    $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                    $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);

                    // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
                    $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);

                    // ==========================================
                    // 3. DEBUG LEDGER SAVING (For Note 2!)
                    // ==========================================
                    // Instead of just saving the supplier arrays, we now save the ENTIRE debug ledger 
                    // to sessionStorage. This way, when the user clicks on A, B, C, or D, you can 
                    // easily pull this data to show them the exact Request IDs in your HTML modal/table!
                    sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                }
            });
        }
    })


    function myFunction() {
        var projectnm = $("#projectnm").val();
        var pageType = $("#acteditedid").val();

        if (projectnm != '') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'getProjectReportValueNew',
                    p_id: projectnm,
                    pageType:pageType,
                    requestType:'Expense',
                },
                type: 'POST',
                success: function(response) {
                    $("#Loader").html('');

                    // Parse the JSON response
                    var parsedResponse = JSON.parse(response);

                    // ==========================================
                    // 1. PROJECT DETAILS (From ProjectDtls array)
                    // ==========================================
                    $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
                    $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
                    $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                    $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);

                    // ==========================================
                    // 2. THE MAIN TOTALS (From totals array)
                    // ==========================================
                    // Your A, B, C, D metrics
                    $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                    $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                    $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                    $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);
                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026

                    // The Overall Balances
                    $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
                    $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);

                    // The Dr/Cr Balances
                    $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                    $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);

                    // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
                    $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);

                    // ==========================================
                    // 3. DEBUG LEDGER SAVING (For Note 2!)
                    // ==========================================
                    // Instead of just saving the supplier arrays, we now save the ENTIRE debug ledger 
                    // to sessionStorage. This way, when the user clicks on A, B, C, or D, you can 
                    // easily pull this data to show them the exact Request IDs in your HTML modal/table!
                    sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                }
            });
        }

    }


    $(document).ready(function() {
        var pageType = $("#acteditedid").val();
        if (pageType != '') {
            myFunction();
        }

    });

    function extractDetails(usrtype, clickedInputField) {

        var p_no = $('#projectnm').val();
        var pageType = $("#acteditedid").val();

        var action = "";
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';
        var variable4 = '';
        var variable5 = '';
        var variable6 = '';

        if (clickedInputField != 'getSubdetails') {
            $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        } else {
            $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        }

        if (clickedInputField == 'SubPrjCrlView') {
            action = "SubPrjCrlView";
            variable1 = $('#SprjCrLId').val();
            variable2 = p_no;
            variable3 = $('#subPrj').val();

        } else if (clickedInputField == 'sprjDtlsview') {
            action = "sprjDtlsview";
            variable1 = p_no;
            variable3 = $("#totInprcesAmntSubprjwise").val();
            variable4 = $("#totPenPayreqSubprjWise").val();
            variable5 = $("#totPenPayAsignSubprjWise").val();
            variable6 = $("#totPenBankImpSubprjWise").val();
            variable2 = $('#H_PendingChequeEntry').val();            
            variable7 = $('#I_ApprovedChequeEntryNotIssued').val();

        } else if (clickedInputField == 'sprjDRCRDtlsview') {
            action = "sprjDRCRDtlsview";
            variable1 = p_no;
            variable2 = $('#subPrj').val();
            variable3 = $('#sprjOveralCollection').val(); //this varible name are not realted to it's name
            variable4 = $('#sprjDRCRbalance').val(); //this varible name are not realted to it's name
            variable5 = $('#sprjOveralPaidAmount').val(); //this varible name are not realted to it's name            

        } else if (clickedInputField == 'getSubdetails') {
            action = "getSubdetails";
            variable1 = p_no;
            variable2 = $('#subPrj').val();
            variable3 = usrtype;
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: action,
                variable1: variable1,
                variable2: variable2,
                variable3: variable3,
                variable4: variable4,
                variable5: variable5,
                variable6: variable6,
                pageType:pageType,
                requestType:'Expense',
            },

            success: function(res) {
                if (clickedInputField == 'getSubdetails') {
                    $("#invdtlmodhead3").html("Details view ");
                    $("#invdtlmodbdy3").empty().html(res);
                } else {
                    $("#invdtlmodbdy").empty().html(res);
                    if (clickedInputField == "SubPrjCrlView") {
                        $("#invdtlmodhead").html('Project Credit Limit Details');
                    } else if (clickedInputField == "sprjDtlsview") {
                        $("#invdtlmodhead").html("Details view of Project's  Inprocess Amount ");
                    } else if (clickedInputField == 'sprjDRCRDtlsview') {
                        $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
                    }
                }

            }
        });
    }

    function DetailsViewofThis(Types, category) {


        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var p_no = $('#projectnm').val();
        var pageType = $("#acteditedid").val();


        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                p_no: p_no,
                pageType:pageType,
                requestType:'Expense',
            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }



    // ##############                    ######                 ############
</script>
<script type="text/javascript">
    function showallempledger() {
        var cust_id = $("#actoid").val();
        var from_date = $("#fdts").val();
        var to_date = $("#tdt").val();
        var orgns = $("#org").val();
        $.ajax({
            url: "payrequtil.php",
            type: "POST",
            data: {
                action: "singleempledgerstmt",
                cust_id: cust_id,
                from_date: from_date,
                to_date: to_date,
                orgns: orgns
            },
            success: function(res) {
                $("#getCodeModal").modal("show");
                $("#getCode").html(res).show();
                $(".modal-title").html("Employee's Ledger Statement");
                /* $(".modal-body").html(res);*/
            }
        });
    }

    function showempledger(value) {
        var cust_id = $("#actoid").val();
        var from_date = $("#fdts").val();
        var tdt = $("#tdt").val();
        var tdts = $("#tdts").val();
        var to_date = tdts;
        var orgns = $("#org").val();
        $.ajax({
            url: "payrequtil.php",
            type: "POST",
            data: {
                action: "singleempledgerstmt",
                cust_id: cust_id,
                from_date: from_date,
                to_date: to_date,
                orgns: orgns
            },
            success: function(res) {
                $("#getCodeModal").modal("show");
                $("#getCode").html(res).show();
                $(".modal-title").html("Employee's Ledger Statement");
            }
        });
    }

    function showemplepayment() {
        var cust_id = $("#actoid").val();
        $.ajax({
            url: "payrequtil.php",
            type: "POST",
            data: {
                action: "emppaymenthist",
                cust_id: cust_id
            },
            success: function(res) {
                $("#gethistModal").modal("show");
                $("#gethist").html(res).show();
                /* $(".modal-body").html(res);*/
            }
        });
    }
    // function showinprocessrcd(){
    //     var cust_id=$("#actoid").val();
    //     $.ajax({
    //         url: "payrequtil.php",
    //         type: "POST",
    //         data: {action : "inprocessrcd",cust_id:cust_id},
    //         success: function(res){
    //             $("#getinpModal").modal("show");
    //             $("#getinp").html(res).show();
    //         }
    //     });
    // }

    // function edtshowinprocessrcd(){
    //     var acteditedid = $("#acteditedid").val();
    //     var cust_id=$("#actoid").val();
    //     $.ajax({
    //         url: "payrequtil.php",
    //         type: "POST",
    //         data: {action : "edtinprocessrcd",acteditedid:acteditedid,cust_id:cust_id},
    //         success: function(res){
    //             $("#getinpModal").modal("show");
    //             $("#getinp").html(res).show();
    //         }
    //     });
    // }
    function showinprocessrcd(usertype, clickedInputField) {
        var cust_id = $("#actoid").val();
        var restButNotApprv = '';
        var pendingToAssign = '';
        var totInprocessAmount = '';
        var penToBankingImport = '';
        if (clickedInputField == 'allInprocessDetails') {
            var action = "allInprocessDetails";
            var cust_id = $("#actoid").val();
            restButNotApprv = $("#pendingtoApprove").val();
            pendingToAssign = $("#pendingtoAsignDtls").val();
            totInprocessAmount = $("#inprogamnt").val();
            penToBankingImport = $("#bankimport").val();
        }
        $.ajax({
            url: "inprocessamount_dtls.php",
            type: "POST",
            data: {
                action: action,
                cust_id: cust_id,
                restButNotApprv: restButNotApprv,
                pendingToAssign: pendingToAssign,
                penToBankingImport: penToBankingImport,
                totInprocessAmount: totInprocessAmount
            },

            success: function(res) {
                $("#getinpModal").modal("show");
                $("#getinp").html(res).show();
            },
        });
    }

    function edtshowinprocessrcd(usertypes, clickedInputFields) {
        var acteditedid = $("#acteditedid").val();
        var cust_id = $("#actoid").val();
        var restButNotApprv = '';
        var pendingToAssign = '';
        var totInprocessAmount = '';
        var penToBankingImport = '';
        if (clickedInputFields == 'alledInprocessDetails') {
            var action = "alledInprocessDetails";
            var cust_id = $("#actoid").val();
            restButNotApprv = $("#pendingtoApprove").val();
            pendingToAssign = $("#pendingtoAsignDtls").val();
            totInprocessAmount = $("#inprogamnt").val();
            penToBankingImport = $("#bankimport").val();
        }
        $.ajax({
            url: "edtinprocessamount_dtls.php",
            type: "POST",
            data: {
                action: action,
                acteditedid: acteditedid,
                cust_id: cust_id,
                restButNotApprv: restButNotApprv,
                pendingToAssign: pendingToAssign,
                penToBankingImport: penToBankingImport,
                totInprocessAmount: totInprocessAmount
            },
            success: function(res) {
                $("#getinpModal").modal("show");
                $("#getinp").html(res).show();
            }
        });
    }
</script>
<?php include("../includes/validationfunction.php"); ?>
<?php require_once('../../../new_footer.php'); ?>