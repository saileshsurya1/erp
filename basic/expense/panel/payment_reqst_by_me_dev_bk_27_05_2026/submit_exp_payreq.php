<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');
    include_once('../../../approvalmatrixfunction.php');
    include('mng_loc_count_fuction.php'); 
    date_default_timezone_set("Asia/Calcutta");
    include_once "../../../erp_reports/all_activity/function.php";
//     error_reporting(E_ALL);
// ini_set('display_errors', '1');
?>
<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
    if (!empty($_POST['action'])) {
        $action = $_POST['action'];
        $ip_address = $_SERVER['REMOTE_ADDR'];
    }

    // Approve Part//
    
    if($action=='approve'){
        $msg = $_POST['approve_rf'];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $dept_id = getdeptid($con, $created_by);
        $exp_pyrq_id = $_POST['exp_pyrq_id'];
        $stage_no = $_POST['stage_no'];
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $rate = $_POST['req_amt'];
        $parent_id = $_POST['exp_pyrq_id'];

        $main_table = "exp_payment_request";
        $details_table = "exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $refidcol = "exp_pyrq_id"; // parent id coulmn name in approval details table
        $approvercol ="aprvr_id";// approved by column name in approval details table
        
        
        $url ="expense/panel/payment_reqst_by_me/payreqbyme.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con,"SELECT `is_approve_show`,`req_by`,`total_amount`,`req_no`,`stg_count_progrs`,`project_id`,`sub_project_id`,`prj_org_id` FROM `exp_payment_request` WHERE `id` ='" . $parent_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->is_approve_show;
        $created_by = $rqt_red->req_by;
        $amount = $rqt_red->total_amount;
        $rent_no = $rqt_red->req_no;
        $stage_num = $rqt_red->stg_count_progrs;
        $project_id = $rqt_red->project_id;
        $subproj_id = $rqt_red->sub_project_id;
        $orgn_id = $rqt_red->prj_org_id;
        $deptid = getdeptid($con, $created_by);
        $stageNoCol = "aprvl_stg";
        $group_id_nm = "group_id";
        $where = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
        $group_id = getDbResult($con,$group_id_nm , $details_table, $where);

        $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$rate,$parent_id,$apval_status,$details_table,$refidcol,$approvercol,$approve,$project_id, $subproj_id, $deptid, $created_by, $orgn_id,$stageNoCol,$group_id_nm,$group_id);
        //print_r($resultdatas);exit;
        $nstatus = $resultdatas[0];//status  for main table 
        $custage = $resultdatas[1];// stage no for main table 
        $apstatus = $resultdatas[2];//status for history table
        $remark = $resultdatas[3];//remark for history table
        $apprvstageno = $resultdatas[4];//stage no for history table
        $apprvgroupid = $resultdatas[5];//group id for history table
        
        $sql=approval_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$nstatus,$custage,$sessionid,$msg,$remark,$apstatus,$apprvstageno,$apprvgroupid);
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
                
                $module = "Expense";
                $sub_module = "Payment Request";
                $sub_sub_module = "Request By Me";
                $sub_sub_sub_module = "";
                $sts_dtls = "Final Approved"; // put action status details 
                $module_dtls = "expense/panel/payment_reqst_by_me/payreqbyme.php";
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_sub_module);
            } else {
                $notificationmsg = "New  Payment Request :" . $req_no . " of Rs." . $reqstamnt ." requested by " . $created_nm1 . " is approved by approver: " . $created_nm . " Now waiting for the next approval. It is pending on your side.";

                foreach ($approver_ids as $approver_id) {
                    saveNotice($con, $refdata1, " Payment Request", $req_no, "expense/panel/exp_payapproval.php", $reqstamnt, $notificationmsg, $approver_id, $sessionid, $approval_date);
                }
                $module = "Expense";
                $sub_module = "Payment Request";
                $sub_sub_module = "Request By Me";
                $sub_sub_sub_module = "";
                $sts_dtls = "Approved"; // put action status details 
                $module_dtls = "expense/panel/payment_reqst_by_me/payreqbyme.php";
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_sub_module);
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
        $group_id = $_POST['group_id'];

        $remark = 'Reject'; 
        $status=6;
        $updatestage_no = "0";
        $main_table = "exp_payment_request";
        $details_table = "exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $sql=approval_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$stage_no,$sessionid,$msg,$remark,$status,$stage_no,$group_id);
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
            // all activity
            $module = "Expense";
            $sub_module = "Payment Request";
            $sub_sub_module = "Request By Me";
            $sub_sub_sub_module = "";
            $sts_dtls = "Reject"; // put action status details 
            $module_dtls = "expense/panel/payment_reqst_by_me/payreqbyme.php";
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_sub_module);
            // all activity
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
        $group_id = $_POST['group_id'];
        
        $remark = 'Hold';
        $status=4;
        $updatestage_no = $stage_no;
        $main_table = "exp_payment_request";
        $details_table = "exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $sql=hold_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date,$group_id);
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

            // all activity
            $module = "Expense";
            $sub_module = "Payment Request";
            $sub_sub_module = "Request By Me";
            $sub_sub_sub_module = "";
            $sts_dtls = "Hold"; // put action status details 
            $module_dtls = "expense/panel/payment_reqst_by_me/payreqbyme.php";
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_sub_module);
            // all activity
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
        $group_id = $_POST['group_id'];
        
        $remark =  'Released';
        $status=2;
        $updatestage_no = $stage_no;
        $main_table = "exp_payment_request";
        $details_table = "exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $sql=release_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$group_id);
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

            $module = "Expense";
            $sub_module = "Payment Request";
            $sub_sub_module = "Request By Me";
            $sub_sub_sub_module = "";
            $sts_dtls = "Released"; // put action status details 
            $module_dtls = "expense/panel/payment_reqst_by_me/payreqbyme.php";
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_sub_module);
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
        $group_id = $_POST['group_id'];
        
        $remark = 'Recheck';
        $status=3;
        $updatestage_no = 0;
        $main_table = "exp_payment_request";
        $details_table = "exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $sql=recheck_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$group_id);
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
            $module = "Expense";
            $sub_module = "Payment Request";
            $sub_sub_module = "Request By Me";
            $sub_sub_sub_module = "";
            $sts_dtls = "Recheck"; // put action status details 
            $module_dtls = "expense/panel/payment_reqst_by_me/payreqbyme.php";
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_sub_module);
            echo 1;
        }
    }

?>


