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
    // if($action=='approve'){
    //     $msg = $_POST['approve_rf'];
    //     $menuid = $_POST['menu_id'];
    //     $apval_status = $_POST['apval_status'];
    //     $created_by = $_POST['created_by'];
    //     $exp_pyrq_id = $_POST['exp_pyrq_id'];
    //     $stage_no = $_POST['stage_no'];
    //     $created_at = date('Y-m-d H:i:s');
    //     $sessionid = $_SESSION['ERP_SESS_ID'];

    //     $ip_address = $_SERVER['REMOTE_ADDR'];
    //     $hold_end_date = '0000-00-00';
    //     $hold_days ='0';


    //     $details_table = "infra_exp_pyrq_aprvl_rcrd";
    //     $ref_id = "exp_pyrq_id";
    //     $approverid = "aprvr_id";
    //     $approve = "approve_status";

    //     $rqt_dtls = mysqli_query($con,"SELECT `id`, `req_by`, `req_by_emp_code`, `req_no`, `req_time`, `req_for`, `req_for_emp_code`, `dr_cr_balnc`, `credit_limit`, `project_id`, `sub_project_id`, `bill_milestone`, `dept_id`, `purpose`, `total_amount`, `amt_range_id`, `ttl_stg`, `stg_count_progrs`, `nxt_aprvl_stage`, `is_approve_show`, `payment_status`, `created_by`, `created_on`, `status`, `bank_payment_sts` FROM `infra_exp_payment_request` WHERE `id` ='" . $exp_pyrq_id . "'");
    //     $rqt_red =  mysqli_fetch_object($rqt_dtls);
    //     $status1 = $rqt_red->status;

    //     $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$status1,$exp_pyrq_id,$status,$details_table,$ref_id,$approverid,$approve);
    //     //print_r($resultdatas);
    //     $nstatus = $resultdatas[0];//status  for main table 
    //     $custage = $resultdatas[1];// stage no for main table 
    //     $apstatus = $resultdatas[2];//status for history table
    //     $remark = $resultdatas[3];//remark for history table
    //     $apprvstageno = $resultdatas[4];//stage no for history table

    //     $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
    //     $emp_created = mysqli_fetch_object($emp_dtls);
    //     $created_nm = $emp_created->fullname;
    //     //echo "UPDATE `infra_exp_payment_request` SET is_approve_show ='$nstatus',stg_count_progrs = '$custage' WHERE id = " . $exp_pyrq_id . "";
    //     $querydt = "UPDATE `infra_exp_payment_request` SET is_approve_show ='$nstatus',stg_count_progrs = '$custage' WHERE id = " . $exp_pyrq_id . "";
    //     $sqldt = mysqli_query($con, $querydt);
    //     //echo "INSERT INTO `$details_table`( `exp_pyrq_id`, `aprvl_msg`, `hold_days`, `aprvr_id`, `created_on`, `action`, `aprvl_stg`, `hold_end_date`, `approve_status`, `ip_address`) VALUES('$exp_pyrq_id','$msg','$hold_days','$sessionid','$created_at','$remark','$apprvstageno','$hold_end_date','$apstatus','$ip_address')";
    //     $sql="INSERT INTO `$details_table`( `exp_pyrq_id`, `aprvl_msg`, `hold_days`, `aprvr_id`, `created_on`, `action`, `aprvl_stg`, `hold_end_date`, `approve_status`, `ip_address`) VALUES('$exp_pyrq_id','$msg','$hold_days','$sessionid','$created_at','$remark','$apprvstageno','$hold_end_date','$apstatus','$ip_address')";
    //     $sql_query = mysqli_query($con, $sql);
        // if($sql_query){
        //     $url ="expense/panel/infra_paymentreq/payreqbyme.php";
        //     $menuid = getMenuById($con, $url);
        //     $rqt_dtls = mysqli_query($con,"SELECT `id`, `req_by`,`req_for`,`req_no`,`project_id`,`sub_project_id`,`stg_count_progrs`,`total_amount`, `nxt_aprvl_stage`, `is_approve_show`, `payment_status`, `created_by`, `created_on` FROM `infra_exp_payment_request` WHERE `id` ='" . $exp_pyrq_id . "'");
        //     $rqt_red =  mysqli_fetch_object($rqt_dtls);
        //     $status1 = $rqt_red->is_approve_show;
        //     $stage_no1 = $rqt_red->stg_count_progrs;
        //     $req_no = $rqt_red->req_no;
        //     $createdby = $rqt_red->created_by;
        //     $projectid = $rqt_red->project_id;
        //     $subprojectid = $rqt_red->sub_project_id;
        //     $reqstamnt = $rqt_red->total_amount;
        //     $deptid = getdeptid($con, $createdby);
        //     $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        //     $emp_created = mysqli_fetch_object($emp_dtls);
        //     $created_nm = $emp_created->fullname;
        //     $refdata1 = $rqt_red->id;
        //     $gettable = 'infra_exp_pyrq_aprvl_rcrd';    
        //     $colfield1 = 'exp_pyrq_id';
        //     $historytb_apvlid = 'aprvr_id';
        //     $historytable_apvl_status = 'approve_status'; 
        //     $approval_date = date("Y-m-d H:i:s");
        //     //$emp_id_dtls =checkbutton($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt, $gettable, $colfield1, $refdata1, $created_by);
        //     // $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt ,$created_by);
        //     // $notificationmsg = "New Infra Payment Request :". $req_no." of Rs.". $reqstamnt ." is approved by approver :  " . $created_nm . " Now Waiting For Next Approval"; //notification msg
        //     // saveNotice($con, $refdata1, "Infra Payment Request", $req_no, $url, $reqstamnt, $notificationmsg, $emp_id_dtls, $createdby, $approval_date);
        //     // //sendWfnotification($con, $notificationmsg, $refdata1, "Infra Payment Request", '', '', $emp_id_dtls, "expense/panel/infra_paymentreq/payreqbyme.php", $sessionid);
        //     // echo 1;
        //     $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt, $createdby);
        //     $approver_ids = explode(',', $emp_id_dtls);
        //     $notificationmsg = "New Infra Payment Request :". $req_no." of Rs.". $reqstamnt ." is approved by approver : " . $created_nm . " Now Waiting For Next Approval"; //notification msg

        //     foreach ($approver_ids as $approver_id) {
        //         saveNotice($con, $refdata1, "Infra Payment Request", $req_no, $url, $reqstamnt, $notificationmsg, $approver_id, $createdby, $approval_date);
        //     }
        //     // sendWfnotification($con, $notificationmsg, '', "Infra Payment Request", '', '', $emp_id_dtls, "expense/panel/infra_paymentreq/payreqbyme.php", '');
        //     echo 1;
        // }
        
    // }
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
        $main_table = "infra_exp_payment_request";
        $details_table = "infra_exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $sql=approval_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            // $url ="expense/panel/infra_paymentreq/payreqbyme.php";
            // $menuid = getMenuById($con, $url);
            // $rqt_dtls = mysqli_query($con,"SELECT `id`, `req_by`,`req_for`,`req_no`,`project_id`,`sub_project_id`,`stg_count_progrs`,`total_amount`, `nxt_aprvl_stage`, `is_approve_show`, `payment_status`, `created_by`, `created_on` FROM `infra_exp_payment_request` WHERE `id` ='" . $exp_pyrq_id . "'");
            // $rqt_red =  mysqli_fetch_object($rqt_dtls);
            // $status1 = $rqt_red->is_approve_show;
            // $stage_no1 = $rqt_red->stg_count_progrs;
            // $req_no = $rqt_red->req_no;
            // $createdby = $rqt_red->created_by;
            // $projectid = $rqt_red->project_id;
            // $subprojectid = $rqt_red->sub_project_id;
            // $reqstamnt = $rqt_red->total_amount;
            // $deptid = getdeptid($con, $createdby);
            // $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            // $emp_created = mysqli_fetch_object($emp_dtls);
            // $created_nm = $emp_created->fullname;
            // $refdata1 = $rqt_red->id;
            // $gettable = 'infra_exp_pyrq_aprvl_rcrd';    
            // $colfield1 = 'exp_pyrq_id';
            // $historytb_apvlid = 'aprvr_id';
            // $historytable_apvl_status = 'approve_status'; 
            // $approval_date = date("Y-m-d H:i:s");
            // $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt, $createdby);
            // $approver_ids = explode(',', $emp_id_dtls);
            // $notificationmsg = "New Infra Payment Request :". $req_no." of Rs.". $reqstamnt ." is approved by approver : " . $created_nm . " Now Waiting For Next Approval"; //notification msg

            // foreach ($approver_ids as $approver_id) {
            //     saveNotice($con, $refdata1, "Infra Payment Request", $req_no, $url, $reqstamnt, $notificationmsg, $approver_id, $createdby, $approval_date);
            // }
            // echo 1;
            $url ="expense/panel/infra_paymentreq/payreqbyme.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `req_by`, `req_for`, `req_no`, `project_id`, `sub_project_id`, `stg_count_progrs`, `total_amount`, `nxt_aprvl_stage`, `is_approve_show`, `payment_status`, `created_by`, `created_on` FROM `infra_exp_payment_request` WHERE `id` ='" . $exp_pyrq_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status1 = $rqt_red->is_approve_show;
            $stage_no1 = $rqt_red->stg_count_progrs;
            $req_no = $rqt_red->req_no;
            $createdby = $rqt_red->created_by;
            $projectid = $rqt_red->project_id;
            $subprojectid = $rqt_red->sub_project_id;
            $reqstamnt = $rqt_red->total_amount;
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'infra_exp_pyrq_aprvl_rcrd';    
            $colfield1 = 'exp_pyrq_id';
            $historytb_apvlid = 'aprvr_id';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");

            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt, $createdby);
            $approver_ids = explode(',', $emp_id_dtls);

            if ($status1 == 1) {
                $raiser_notification_msg = "Your Infra Payment Request :" . $req_no . " of Rs." . $reqstamnt . " has been approved.";
                saveNotice($con, $refdata1, "Infra Payment Request", $req_no, $url, $reqstamnt, $raiser_notification_msg, $createdby, $sessionid, $approval_date);
            } else {
                $notificationmsg = "New Infra Payment Request :" . $req_no . " of Rs." . $reqstamnt . " is approved by approver: " . $created_nm . " Now waiting for the next approval. It is pending on your side.";

                foreach ($approver_ids as $approver_id) {
                    saveNotice($con, $refdata1, "Infra Payment Request", $req_no, $url, $reqstamnt, $notificationmsg, $approver_id, $sessionid, $approval_date);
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
        $main_table = "infra_exp_payment_request";
        $details_table = "infra_exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $sql=approval_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="expense/panel/infra_paymentreq/payreqbyme.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `req_by`,`req_for`,`req_no`,`project_id`,`sub_project_id`,`stg_count_progrs`,`total_amount`, `nxt_aprvl_stage`, `is_approve_show`, `payment_status`, `created_by`, `created_on` FROM `infra_exp_payment_request` WHERE `id` ='" . $exp_pyrq_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status1 = $rqt_red->is_approve_show;
            $stage_no1 = $rqt_red->stg_count_progrs;
            $createdby = $rqt_red->created_by;
            $req_no = $rqt_red->req_no;
            $projectid = $rqt_red->project_id;
            $subprojectid = $rqt_red->sub_project_id;
            $reqstamnt = $rqt_red->total_amount;
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'infra_exp_pyrq_aprvl_rcrd';    
            $colfield1 = 'exp_pyrq_id';
            $historytb_apvlid = 'aprvr_id';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");
            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt ,$created_by);
            
            $notificationmsg = "New Infra Payment Request :". $req_no." of Rs.". $reqstamnt ." is reject by approver :  " . $created_nm . ""; //notification msg
            saveNotice($con, $refdata1, "Infra Payment Request", $req_no, $url, $reqstamnt, $notificationmsg, $createdby, $sessionid, $approval_date);
            //sendWfnotification($con, $notificationmsg, '', "Infra Payment Request", '', '', $emp_id_dtls, "expense/panel/infra_paymentreq/payreqbyme.php", '');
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
        $main_table = "infra_exp_payment_request";
        $details_table = "infra_exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $sql=hold_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date);
        if($sql){
            $url ="expense/panel/infra_paymentreq/payreqbyme.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `req_by`,`req_for`,`req_no`,`project_id`,`sub_project_id`,`stg_count_progrs`,`total_amount`, `nxt_aprvl_stage`, `is_approve_show`, `payment_status`, `created_by`, `created_on` FROM `infra_exp_payment_request` WHERE `id` ='" . $exp_pyrq_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status1 = $rqt_red->is_approve_show;
            $stage_no1 = $rqt_red->stg_count_progrs;
            $createdby = $rqt_red->created_by;
            $req_no = $rqt_red->req_no;
            $projectid = $rqt_red->project_id;
            $subprojectid = $rqt_red->sub_project_id;
            $reqstamnt = $rqt_red->total_amount;
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'infra_exp_pyrq_aprvl_rcrd';    
            $colfield1 = 'exp_pyrq_id';
            $historytb_apvlid = 'aprvr_id';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");
            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt ,$created_by);
            $notificationmsg = "New Infra Payment Request :". $req_no." of Rs.". $reqstamnt ." is hold by approver :  " . $created_nm . ""; //notification msg
            saveNotice($con, $refdata1, "Infra Payment Request", $req_no, $url, $reqstamnt, $notificationmsg, $createdby, $sessionid, $approval_date);
            //sendWfnotification($con, $notificationmsg, '', "Infra Payment Request", '', '', $emp_id_dtls, "expense/panel/infra_paymentreq/payreqbyme.php", '');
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
        $main_table = "infra_exp_payment_request";
        $details_table = "infra_exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $sql=release_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="expense/panel/infra_paymentreq/payreqbyme.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `req_by`,`req_for`,`req_no`,`project_id`,`sub_project_id`,`stg_count_progrs`,`total_amount`, `nxt_aprvl_stage`, `is_approve_show`, `payment_status`, `created_by`, `created_on` FROM `infra_exp_payment_request` WHERE `id` ='" . $exp_pyrq_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status1 = $rqt_red->is_approve_show;
            $stage_no1 = $rqt_red->stg_count_progrs;
            $createdby = $rqt_red->created_by;
            $req_no = $rqt_red->req_no;
            $projectid = $rqt_red->project_id;
            $subprojectid = $rqt_red->sub_project_id;
            $reqstamnt = $rqt_red->total_amount;
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'infra_exp_pyrq_aprvl_rcrd';    
            $colfield1 = 'exp_pyrq_id';
            $historytb_apvlid = 'aprvr_id';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");
            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt ,$created_by);
            $notificationmsg = "New Infra Payment Request :". $req_no." of Rs.". $reqstamnt ." is released by approver :  " . $created_nm . ""; //notification msg
            saveNotice($con, $refdata1, "Infra Payment Request", $req_no, $url, $reqstamnt, $notificationmsg, $createdby, $sessionid, $approval_date);
            // sendWfnotification($con, $notificationmsg, '', "Infra Payment Request", '', '', $emp_id_dtls, "expense/panel/infra_paymentreq/payreqbyme.php", '');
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
        $main_table = "infra_exp_payment_request";
        $details_table = "infra_exp_pyrq_aprvl_rcrd";
        $approve = "is_approve_show";
        $sql=recheck_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="expense/panel/infra_paymentreq/payreqbyme.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `req_by`,`req_for`,`req_no`,`project_id`,`sub_project_id`,`stg_count_progrs`,`total_amount`, `nxt_aprvl_stage`, `is_approve_show`, `payment_status`, `created_by`, `created_on` FROM `infra_exp_payment_request` WHERE `id` ='" . $exp_pyrq_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status1 = $rqt_red->is_approve_show;
            $stage_no1 = $rqt_red->stg_count_progrs;
            $createdby = $rqt_red->created_by;
            $req_no = $rqt_red->req_no;
            $projectid = $rqt_red->project_id;
            $subprojectid = $rqt_red->sub_project_id;
            $reqstamnt = $rqt_red->total_amount;
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'infra_exp_pyrq_aprvl_rcrd';    
            $colfield1 = 'exp_pyrq_id';
            $historytb_apvlid = 'aprvr_id';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");
            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt ,$created_by);
            $notificationmsg = "New Infra Payment Request :". $req_no." of Rs.". $reqstamnt ." is recheck by approver :  " . $created_nm . ""; //notification msg
            saveNotice($con, $refdata1, "Infra Payment Request", $req_no, $url, $reqstamnt, $notificationmsg, $createdby, $sessionid, $approval_date);
            // sendWfnotification($con, $notificationmsg, '', "Infra Payment Request", '', '', $emp_id_dtls, "expense/panel/infra_paymentreq/payreqbyme.php", '');
            echo 1;
        }
    }


    
?>


