<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
include_once('set_reassgn_pmnt_status_updt.php');
date_default_timezone_set("Asia/Calcutta");

$sessionid = $_SESSION['ERP_SESS_ID'];
$datetime   = date('Y-m-d H:i:s');
$ip_address = getUserIpAddr();
$userAgent = $_SERVER['HTTP_USER_AGENT'];
$deviceID = md5($ipAddress . $userAgent);
if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}
$datetime   = date('Y-m-d H:i:s');

if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}
$appr_code = "";
if ($aprvl_status == 1) {
    $appr_code = "post";
} else {
    $appr_code = "during";
}

// $qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name limit 1");
// $fetch1 = mysqli_fetch_array($qry2);

if ($action == 'Approve') {

    // $msg                      = $_POST[$fetch1['name']];
    $msg                      = $_POST['name'];
    $menuid                   = $_POST['menuid']; //- menu id
    $main_Id                  = $_POST['mainId'];  //--main id 
    $aprvl_status             = $_POST['aprvl_status'];
    $created_id               = $_POST['created_id'];
    $request_amount           = "";
    $dept_id                  = getdeptid($con, $created_id); //department id
    $stage_no                 = $_POST['stage_no'];
    $prj_id                   = $_POST['project_id'];
    $subprj_id                = $_POST['subproject_id'];

    $main_table               = "fin_payment_reassgn";  //- main table name 
    $main_table_aproval_Stats = "approve_status";  //- main table approval status name 
    $history_details_table    = "fin_payment_reassgn_hstry_dtls"; //-history table
    $histy_approve            = "check_status";       //- history table approval status  column name 
    $histy_stageColNm         = "stage_no"; //- history table stage column name 
    $history_foreignId        = "payment_id";  //- parent id coulmn name in approval history details table
    $history_approverId       = "approve_by";       //- approved by column name in approval history details table

    $resultdatas  = getapprovaldetails($con, $menuid, $stage_no, $request_amount, $main_Id, $aprvl_status, $history_details_table, $history_foreignId, $history_approverId, $histy_approve);

    $nstatus      = $resultdatas[0]; //status  for main table 
    $custage      = $resultdatas[1]; // stage no for main table 
    $apstatus     = $resultdatas[2]; //status for history table
    $remark       = $resultdatas[3]; //remark for history table
    $apprvstageno = $resultdatas[4]; //stage no for history table

    $sql          = approval_details($con, $main_Id, $main_table_aproval_Stats, $main_table, $history_details_table, $nstatus, $custage, $sessionid, $msg, $remark, $ip_address, $apstatus, $apprvstageno, $deviceID);
    //print_r($resultdatas); exit;

    if ($sql) {

        //-Notification --
        if ((int)$nstatus === 1 && (int)$custage === 11) {
            $sql_fetch = mysqli_query($con, "SELECT x.`id`, x.`request_no`, x.payEntId, x.`request_for`, x.`reqst_amnt`, x.`request_by`, x.`created_on`, x.`approve_status`, x.`stage_no`, x.`sbprjct_id`, y.`spname`, x.`prjct_id`, p.`id` AS project_id, p.`pname` FROM `fin_payment_reassgn` x INNER JOIN `prj_subproject` y ON x.`sbprjct_id` = y.`id` INNER JOIN `prj_project` p ON x.`prjct_id` = p.`id` WHERE x.`id` = '" . $main_Id . "' ");

            $fetch        = mysqli_fetch_object($sql_fetch);
            $status_apvl  = $fetch->approve_status;
            $stage_no1    = $fetch->stage_no;
            $payEntId    = $fetch->payEntId;   // fin_payment_entry table id 
            $request_for  = $fetch->request_for;
            $request_no   = $fetch->request_no;
            $project_id   = $fetch->prjct_id;
            $project_name = $fetch->pname;
            $subproj_id   = $fetch->sbprjct_id;
            $subproj_nm   = $fetch->spname;
            $created_nm1  = $fetch->request_by;
            $amount       = $fetch->reqst_amnt;

            $updtqry = mysqli_query($con, "UPDATE `fin_payment_entry` SET `reassign_status` = '1' WHERE `preqnum` = '" . $request_no . "' AND id ='$payEntId'");
            if ($updtqry) {

                $sql_fetch = mysqli_query($con, "SELECT x.`id`, x.`bnkimprt_id`, x.`statement_id`, x.`preqnum`, x.`trnsc_type`, y.transac_amt FROM `fin_payment_entry` x INNER JOIN fin_banking_imports y on (x.bnkimprt_id =y.id) WHERE x.id='$payEntId' ");

                $fetch        = mysqli_fetch_object($sql_fetch);
                $bnkimprt_id  = $fetch->bnkimprt_id;
                $statement_id  = $fetch->statement_id;
                $trnsc_type  = $fetch->trnsc_type;
                $transac_amttrnsc_type  = $fetch->transac_amt;

                $bnkImpUpdt = mysqli_query($con, "UPDATE `fin_banking_imports` SET `reassign_status` = '1' WHERE `pr_num` = '" . $request_no . "' AND id ='$bnkimprt_id'");

                $statementUpdt = mysqli_query($con, "UPDATE fin_statement_details AS f INNER JOIN fin_banking_imports AS x ON x.preview_id = f.preview_id AND x.transac_dt = f.transac_dt AND  x.account_num = f.account_num AND x.transac_type = f.transac_type AND x.transac_amt = f.transac_amt AND x.dscrptn = f.dscrptn AND x.reference = f.reference SET f.reassign_status = '1' WHERE f.preview_id = '$statement_id' AND x.id = '$bnkimprt_id' ");



                $notificationmsg = "Reassign payment request of: " . $request_for . " having request no: " . $request_no . ", Project: " . $project_name . " , Sub project: " . $subproj_nm . " requested by " . $created_nm1 . " is Finally Approved By " . $_SESSION['ERP_SESS_FULLNAME'];

                saveNotice($con, $main_Id, " Reassign Payment Request", $request_no, $page_url1, $amount, $notificationmsg, $created_id, $sessionid, $datetime);
            }
        } else {
            $sql_fetch = mysqli_query($con, "SELECT x.`id`, x.`request_no`, x.`request_for`, x.`reqst_amnt`, x.`request_by`, x.`created_on`, x.`approve_status`, x.`stage_no`, x.`sbprjct_id`, y.`spname`, x.`org_id`, x.`prjct_id`, p.`id` AS project_id, p.`pname` FROM `fin_payment_reassgn` x INNER JOIN `prj_subproject` y ON x.`sbprjct_id` = y.`id` INNER JOIN `prj_project` p ON x.`prjct_id` = p.`id` WHERE x.`id` = '" . $main_Id . "' ");

            $fetch          = mysqli_fetch_object($sql_fetch);
            $status_apvl    = $fetch->approve_status;
            $stage_no1      = $fetch->stage_no;
            $request_for    = $fetch->request_for;
            $subproj_nm     = $fetch->spname;
            $subproj_id     = $fetch->sbprjct_id;
            $project_id     = $fetch->prjct_id;
            $project_name   = $fetch->pname;
            $created_nm1    = $fetch->request_by;
            $amount         = $fetch->reqst_amnt;
            $request_no     = $fetch->request_no;
            $orgn_id        = $fetch->org_id;

            //- employee name
            $empid = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$created_id' ");
            $ftchempid = mysqli_fetch_object($empid);
            $empName = $ftchempid->fullname;

            $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl, $project_id, $subproj_id, $dept_id, $amount, $created_id, $history_details_table, $history_foreignId, $main_Id, $histy_approve, $histy_stageColNm, $history_approverId, $orgn_id);
            $approver_ids = explode(',', $employeeid);

            $page_url = "finance/payment/payment_reassign/apprve_pmnt_reassgn.php?pmnt_type=pending";

            $notificationmsg = "Reassign payment request of: " . $request_for . " having request no: " . $request_no . ", Project: " . $project_name . " , Sub project: " . $subproj_nm . " is  Requested By " . $empName . " and Pending for Approval from your Side";

            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $main_Id, " Reassign payment request", $request_no, $page_url, $amount, $notificationmsg, $approver_id, $sessionid, $datetime);
            }
        }
        echo 1;
    } else {
        echo 2;
    }
}


$qry3 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name LIMIT 10 OFFSET 1");
$i = 1;

while ($fetch = mysqli_fetch_array($qry3)) {
    $actionValue = $fetch['name'];
    $sessionid = $_SESSION['ERP_SESS_ID'];

    if ($action == $actionValue) {

        $msg                      = $_POST[$actionValue];
        $menuid                   = $_POST['menuid']; //- menu id
        $main_Id                   = $_POST['mainId'];  //--main id 
        $aprvl_status             = $_POST['aprvl_status'];
        $created_id               = $_POST['created_id'];

        $dept_id                  = getdeptid($con, $created_id); //department id
        $stage_no                 = $_POST['stage_no'];
        $prj_id                   = $_POST['project_id'];
        $subprj_id                = $_POST['subproject_id'];
        $request_amount           = "";
        $cashstatus               = Checkcashstatus($con, $menuid);
        $recordetails             = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid                 = mysqli_fetch_object($recordetails);
        $approveparent_id         = $getrecid->id;
        $remark                   = $actionValue;

        $hold_days                = $_POST['hold_days'];
        $status                   = getStatusForActionValue($con, $actionValue, $stage_no);
        //print_r($status);
        $main_table               = "fin_payment_reassgn";  //- main table name 
        $main_table_aproval_Stats = "approve_status";  //- main table approval status name 
        $history_details_table    = "fin_payment_reassgn_hstry_dtls"; //-history table

        $cashstatus               = Checkcashstatus($con, $menuid);
        $recordetails             = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid                 = mysqli_fetch_object($recordetails);
        $approveparent_id         = $getrecid->id;

        if ($cashstatus == '0') {
            $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_dtls);
            $stage_name = $getstage_details->stage;
        } else {
            $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_dtls);
            $stage_name = $getstage_details->stage;
        }

        $parallel_dtls = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $get_parallel_details = mysqli_fetch_object($parallel_dtls);
        $is_parallel = $get_parallel_details->is_parallel;

        if ($status == 6) { // Reject
            $updatestage_no = $stage_no;
            $sql = approval_details($con, $main_Id, $main_table_aproval_Stats, $main_table, $history_details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $status, $updatestage_no, $deviceID);
        } elseif ($status == 2) { // Release
            $updatestage_no = $stage_no;
            $sql = release_details($con, $main_Id, $main_table_aproval_Stats, $main_table, $history_details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel, $deviceID);
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;
            $sql = recheck_details($con, $main_Id, $main_table_aproval_Stats, $main_table, $history_details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $deviceID);
        } elseif ($status == 4) { // Hold
            $updatestage_no = 0;
            $sql = hold_details($con, $main_Id, $main_table_aproval_Stats, $main_table, $history_details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address, $deviceID);
        }

        if ($sql == 1) {
            //---Notification ---
            $sql_fetch = mysqli_query($con, "SELECT x.`id`, x.`request_no`, x.`request_for`, x.`reqst_amnt`, x.`request_by`, x.`created_on`, x.`approve_status`, x.`stage_no`, x.`sbprjct_id`, y.`spname`, x.`prjct_id`, p.`id` AS project_id, p.`pname` FROM `fin_payment_reassgn` x INNER JOIN `prj_subproject` y ON x.`sbprjct_id` = y.`id` INNER JOIN `prj_project` p ON x.`prjct_id` = p.`id` WHERE x.`id` = '" . $main_Id . "' ");

            $fetch        = mysqli_fetch_object($sql_fetch);
            $status_apvl  = $fetch->approve_status;
            $stage_no1    = $fetch->stage_no;
            $request_for  = $fetch->request_for;
            $subproj_id   = $fetch->sbprjct_id;
            $subproj_nm   = $fetch->spname;
            $project_id   = $fetch->prjct_id;
            $project_name = $fetch->pname;
            $created_nm1  = $fetch->request_by;
            $amount       = $fetch->reqst_amnt;
            $request_no   = $fetch->request_no;
            $orgn_id      = $fetch->org_id;

            if ($actionValue == 'Hold') {
                $page_url1 = 'finance/payment/payment_reassign/apprve_pmnt_reassgn.php?pmnt_type=pending';
            }
            if ($actionValue == 'Recheck') {
                $page_url1 = 'finance/payment/payment_reassign/user_pmnt_reassgn.php?pmnt_type=recheck';
            }
            if ($actionValue == 'Reject') {
                $page_url1 = 'finance/payment/payment_reassign/apprve_pmnt_reassgn.php?pmnt_type=pending';
            }
            if ($actionValue == 'Release') {
                $page_url1 = 'finance/payment/payment_reassign/apprve_pmnt_reassgn.php?pmnt_type=pending';
            }

            $notificationmsg = "Reassign payment request of: " . $request_for . " having request no: " . $request_no . ", Project: " . $project_name . " , Sub project: " . $subproj_nm . " is " . $actionValue . " By  " . $_SESSION['ERP_SESS_FULLNAME']; //notification msg
            saveNotice($con, $main_Id, " Reassign payment request", $request_no, $page_url1, $amount, $notificationmsg, $created_id, $sessionid, $datetime);
            echo 1;
        } else {
            echo 2;
        }
    }
}
