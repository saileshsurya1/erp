<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');
    include_once('../../../approvalmatrixfunction.php');
    include('mng_loc_count_fuction.php'); 
    date_default_timezone_set("Asia/Calcutta");
?>
<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
    if (!empty($_POST['action'])) {
        $action = $_POST['action'];
    }

    // Approve Part//
    
    if($action=='approve'){
        $msg = $_POST['approve_rf'];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $exp_pyrq_id = $_POST['exp_pyrq_id'];
        $stage_no = $_POST['stage_no'];
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $total_aprv_stage = getTotalapprovalstage($con,$menuid);
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;
        if ($cashstatus == '0'){
            $approval_dtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_dtls);
            $approve_stage_no = $getstage_details->stage_no; 
            $remark = getdynamicRemarks($con, $approveparent_id, $approve_stage_no);
        }
        if($approve_stage_no == 0){
            $status = 1;
            $updatestage_no = 11;
        }else {
            $status = 2;
            $updatestage_no = $approve_stage_no;
        }
        $main_table = "exp_payment_request";
        $details_table = "exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $sql=approval_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);

        if($sql){
            $url ="expense/panel/payment_reqst_by_me/payreqbyme.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `req_by`, `req_for`, `req_no`, `project_id`, `sub_project_id`, `stg_count_progrs`, `total_amount`, `nxt_aprvl_stage`, `is_approve_show`, `payment_status`, `created_by`, `created_on` FROM `exp_payment_request` WHERE `id` ='" . $exp_pyrq_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status1 = $rqt_red->is_approve_show;
            $stage_no1 = $rqt_red->stg_count_progrs;
            $req_no = $rqt_red->req_no;
            $createdby = $rqt_red->created_by;
            $emp_dt= mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $createdby);
            $emp_created1 = mysqli_fetch_object($emp_dt);
            $created_nm1 = $emp_created1->fullname;
            $projectid = $rqt_red->project_id;
            $subprojectid = $rqt_red->sub_project_id;
            $reqstamnt = $rqt_red->total_amount;
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'exp_pyrq_aprvl_rcrd';    
            $colfield1 = 'exp_pyrq_id';
            $historytb_apvlid = 'aprvr_id';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");

            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt, $createdby);
            $approver_ids = explode(',', $emp_id_dtls);

            if ($status1 == 1) {
                $raiser_notification_msg = "Your Payment Request: " . $req_no . " of Rs. " . $reqstamnt . " requested by " . $created_nm1 . " has been approved by " . $created_nm . ".";
                saveNotice($con, $refdata1, " Payment Request", $req_no, $url, $reqstamnt, $raiser_notification_msg, $createdby, $sessionid, $approval_date);
            } else {
                $notificationmsg = "New  Payment Request :" . $req_no . " of Rs." . $reqstamnt ." requested by " . $created_nm1 . " is approved by approver: " . $created_nm . " Now waiting for the next approval. It is pending on your side.";

                foreach ($approver_ids as $approver_id) {
                    saveNotice($con, $refdata1, " Payment Request", $req_no, "expense/panel/exp_payapproval.php", $reqstamnt, $notificationmsg, $approver_id, $sessionid, $approval_date);
                }
            }
            echo 1;
        }
    }


    if($action == 'reject'){
        $msg = $_POST['cancel_rf'];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $exp_pyrq_id = $_POST['exp_pyrq_id'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $total_aprv_stage = getTotalapprovalstage($con,$menuid); 
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;

        $remark = 'Reject'; 
        $status=6;
        $updatestage_no = "0";
        $main_table = "exp_payment_request";
        $details_table = "exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $sql=approval_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="expense/panel/payment_reqst_by_me/payreqbyme.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `req_by`,`req_for`,`req_no`,`project_id`,`sub_project_id`,`stg_count_progrs`,`total_amount`, `nxt_aprvl_stage`, `is_approve_show`, `payment_status`, `created_by`, `created_on` FROM `exp_payment_request` WHERE `id` ='" . $exp_pyrq_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status1 = $rqt_red->is_approve_show;
            $stage_no1 = $rqt_red->stg_count_progrs;
            $createdby = $rqt_red->created_by;
            $emp_dt= mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $createdby);
            $emp_created1 = mysqli_fetch_object($emp_dt);
            $created_nm1 = $emp_created1->fullname;
            $req_no = $rqt_red->req_no;
            $projectid = $rqt_red->project_id;
            $subprojectid = $rqt_red->sub_project_id;
            $reqstamnt = $rqt_red->total_amount;
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'exp_pyrq_aprvl_rcrd';    
            $colfield1 = 'exp_pyrq_id';
            $historytb_apvlid = 'aprvr_id';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");
            //$emp_id_dtls =checkbutton($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt, $gettable, $colfield1, $refdata1, $created_by);
            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt ,$created_by);
            $notificationmsg = "Payment Request :". $req_no." of Rs.". $reqstamnt ." requested by " . $created_nm1 ." is reject by approver :  " . $created_nm . ""; //notification msg
            saveNotice($con, $refdata1, "Payment Request", $req_no, $url, $reqstamnt, $notificationmsg, $createdby, $sessionid, $approval_date);
            //sendWfnotification($con, $notificationmsg, '', "Payment Request", '', '', $emp_id_dtls, "expense/panel/payment_reqst_by_me/payreqbyme.php", '');
            echo 1;
        }
    }

    if($action=='hold'){
        $msg = $_POST['hold_rf'];
        $hold_days = $_POST['hold_days'];
        $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $exp_pyrq_id = $_POST['exp_pyrq_id'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $total_aprv_stage = getTotalapprovalstage($con,$menuid);
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;
        
        $remark = 'Hold';
        $status=4;
        $updatestage_no = $stage_no;
        $main_table = "exp_payment_request";
        $details_table = "exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $sql=hold_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date);
        if($sql){
            $url ="expense/panel/payment_reqst_by_me/payreqbyme.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `req_by`,`req_for`,`req_no`,`project_id`,`sub_project_id`,`stg_count_progrs`,`total_amount`, `nxt_aprvl_stage`, `is_approve_show`, `payment_status`, `created_by`, `created_on` FROM `exp_payment_request` WHERE `id` ='" . $exp_pyrq_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status1 = $rqt_red->is_approve_show;
            $stage_no1 = $rqt_red->stg_count_progrs;
            $createdby = $rqt_red->created_by;
            $emp_dt= mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $createdby);
            $emp_created1 = mysqli_fetch_object($emp_dt);
            $created_nm1 = $emp_created1->fullname;
            $req_no = $rqt_red->req_no;
            $projectid = $rqt_red->project_id;
            $subprojectid = $rqt_red->sub_project_id;
            $reqstamnt = $rqt_red->total_amount;
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'exp_pyrq_aprvl_rcrd';    
            $colfield1 = 'exp_pyrq_id';
            $historytb_apvlid = 'aprvr_id';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");
            //$emp_id_dtls =checkbutton($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt, $gettable, $colfield1, $refdata1, $created_by);
            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt ,$created_by);
            $notificationmsg = "Payment Request :". $req_no." of Rs.". $reqstamnt ." requested by " . $created_nm1 ." is hold by approver :  " . $created_nm . ""; //notification msg
            saveNotice($con, $refdata1, "Payment Request", $req_no, $url, $reqstamnt, $notificationmsg, $createdby, $sessionid, $approval_date);
            // sendWfnotification($con, $notificationmsg, '', "Payment Request", '', '', $emp_id_dtls, "expense/panel/payment_reqst_by_me/payreqbyme.php", '');
            echo 1;
        }
    }

    if($action=='release'){
        $msg = $_POST['release_rf'];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $exp_pyrq_id = $_POST['exp_pyrq_id'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $total_aprv_stage = getTotalapprovalstage($con,$menuid);
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;
        
        $remark =  'Released';
        $status=2;
        $updatestage_no = $stage_no;
        $main_table = "exp_payment_request";
        $details_table = "exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $sql=release_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="expense/panel/payment_reqst_by_me/payreqbyme.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `req_by`,`req_for`,`req_no`,`project_id`,`sub_project_id`,`stg_count_progrs`,`total_amount`, `nxt_aprvl_stage`, `is_approve_show`, `payment_status`, `created_by`, `created_on` FROM `exp_payment_request` WHERE `id` ='" . $exp_pyrq_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status1 = $rqt_red->is_approve_show;
            $stage_no1 = $rqt_red->stg_count_progrs;
            $createdby = $rqt_red->created_by;
            $emp_dt= mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $createdby);
            $emp_created1 = mysqli_fetch_object($emp_dt);
            $created_nm1 = $emp_created1->fullname;
            $req_no = $rqt_red->req_no;
            $projectid = $rqt_red->project_id;
            $subprojectid = $rqt_red->sub_project_id;
            $reqstamnt = $rqt_red->total_amount;
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'exp_pyrq_aprvl_rcrd';    
            $colfield1 = 'exp_pyrq_id';
            $historytb_apvlid = 'aprvr_id';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");
            $emp_id_dtls =checkbutton($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt, $gettable, $colfield1, $refdata1, $created_by);
            // $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt ,$created_by);
            $notificationmsg = "Payment Request :". $req_no." of Rs.". $reqstamnt ." requested by " . $created_nm1 ." is released by approver :  " . $created_nm . ""; //notification msg
            saveNotice($con, $refdata1, "Payment Request", $req_no, $url, $reqstamnt, $notificationmsg, $createdby, $sessionid, $approval_date);
            //sendWfnotification($con, $notificationmsg, '', "Payment Request", '', '', $emp_id_dtls, "expense/panel/payment_reqst_by_me/payreqbyme.php", '');
            echo 1;
        }
    }

    if($action=='recheck'){
        $msg = $_POST['recheck_rf'];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $exp_pyrq_id = $_POST['exp_pyrq_id'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $total_aprv_stage = getTotalapprovalstage($con,$menuid);
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;
        
        $remark = 'Recheck';
        $status=3;
        $updatestage_no = 0;
        $main_table = "exp_payment_request";
        $details_table = "exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $sql=recheck_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="expense/panel/payment_reqst_by_me/payreqbyme.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `req_by`,`req_for`,`req_no`,`project_id`,`sub_project_id`,`stg_count_progrs`,`total_amount`, `nxt_aprvl_stage`, `is_approve_show`, `payment_status`, `created_by`, `created_on` FROM `exp_payment_request` WHERE `id` ='" . $exp_pyrq_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status1 = $rqt_red->is_approve_show;
            $stage_no1 = $rqt_red->stg_count_progrs;
            $createdby = $rqt_red->created_by;
            $emp_dt= mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $createdby);
            $emp_created1 = mysqli_fetch_object($emp_dt);
            $created_nm1 = $emp_created1->fullname;
            $req_no = $rqt_red->req_no;
            $projectid = $rqt_red->project_id;
            $subprojectid = $rqt_red->sub_project_id;
            $reqstamnt = $rqt_red->total_amount;
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'exp_pyrq_aprvl_rcrd';    
            $colfield1 = 'exp_pyrq_id';
            $historytb_apvlid = 'aprvr_id';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");
            //$emp_id_dtls =checkbutton($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt, $gettable, $colfield1, $refdata1, $created_by);
            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt ,$created_by);
            $notificationmsg = "Payment Request :". $req_no." of Rs.". $reqstamnt ." requested by " . $created_nm1 ." is recheck by approver :  " . $created_nm . ""; //notification msg
            saveNotice($con, $refdata1, "Payment Request", $req_no, $url, $reqstamnt, $notificationmsg, $createdby, $sessionid, $approval_date);
            //sendWfnotification($con, $notificationmsg, '', "Payment Request", '', '', $emp_id_dtls, "expense/panel/payment_reqst_by_me/payreqbyme.php", '');
            echo 1;
        }
    }

?>


