<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../workflownotif.php');
    include_once('../../approvalmatrixfunction.php');
    include_once('mng_grp_all_count.php');
    date_default_timezone_set("Asia/Calcutta");
    include_once ("../../erp_reports/all_activity/function.php");
?>
<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
    if (!empty($_POST['action'])) {
        $action = $_POST['action'];
    }
    // Variables used for all activity report. |santosh
    $module          = "Finance";
    $sub_module      = "Grouping";
    $sub_sub_module  = "Manage Group";
    $sub_sub_module2 = "Group Details";
    $ip_address      = $_SERVER['REMOTE_ADDR'];
    // End 

    // Approve Part//
    if($action=='approve'){
        $msg = $_POST['approve_rf'];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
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
        $main_table = "fin_grouping_group";
        $details_table = "fin_grouping_group_hstry_dtls";
        $approve = "status";
        $sql=approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="finance/grouping/mnggroup.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `headid`, `groupnm`, `created_by`, `created_on`, `status`, `stage_no` FROM `fin_grouping_group` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $groupnm = $rqt_red->groupnm;
            $status1 = $rqt_red->status;
            $stage_no1 = $rqt_red->stage_no;
            $createdby = $rqt_red->created_by;
            $projectid = '';
            $subprojectid = '';
            $reqstamnt = '';
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'fin_grouping_group_hstry_dtls';    
            $colfield1 = 'parent_id';
            $historytb_apvlid = 'created_by';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");
            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt, $createdby);
            $approver_ids = explode(',', $emp_id_dtls);

            if ($status1 == 1){
                $raiser_notification_msg = "Your Group :" . $groupnm . " has been approved.";
                saveNotice($con, $refdata1, "Group", '', $url, $reqstamnt, $raiser_notification_msg, $createdby, $sessionid, $approval_date);
                // for all activity santosh
                $sts_dtls = "Final Approval"; // put action status details
                $module_dtls = "finance/grouping/view_group.php?id=" . $parent_id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
                //end all activity
            } else {
                $notificationmsg = "New Group:" . $groupnm . " is approved by approver: " . $created_nm . "Now waiting for the next approval. It is pending on your side.";

                foreach ($approver_ids as $approver_id) {
                    saveNotice($con, $refdata1, "Group", '', $url, $reqstamnt, $notificationmsg, $approver_id, $sessionid, $approval_date);
                }
                // for all activity santosh
                $sts_dtls = "Approved"; // put action status details
                $module_dtls = "finance/grouping/view_group.php?id=" . $parent_id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
                //end all activity
            }
            echo 1;
        }
    }


    if($action == 'reject'){
        $msg = $_POST['cancel_rf'];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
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
        $main_table = "fin_grouping_group";
        $details_table = "fin_grouping_group_hstry_dtls";
        $approve = "status";
        $sql=approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="finance/grouping/mnggroup.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `headid`, `groupnm`, `created_by`, `created_on`, `status`, `stage_no` FROM `fin_grouping_group` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $groupnm = $rqt_red->groupnm;
            $status1 = $rqt_red->status;
            $stage_no1 = $rqt_red->stage_no;
            $createdby = $rqt_red->created_by;
            $projectid = '';
            $subprojectid = '';
            $reqstamnt = '';
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'fin_grouping_group_hstry_dtls';    
            $colfield1 = 'parent_id';
            $historytb_apvlid = 'created_by';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");
            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt ,$created_by);
            
            $notificationmsg = "New Group:" . $groupnm . " is reject by approver: " . $created_nm . "";
            saveNotice($con, $refdata1, "Group", '', $url, $reqstamnt, $notificationmsg, $createdby, $sessionid, $approval_date);
            // for all activity santosh
            $sts_dtls = "Rejected"; // put action status details
            $module_dtls = "finance/grouping/view_group.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            //end all activity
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
        $parent_id = $_POST['parent_id'];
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
        $main_table = "fin_grouping_group";
        $details_table = "fin_grouping_group_hstry_dtls";
        $approve = "status";
        $sql=hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date);
        if($sql){
            $url ="finance/grouping/mnggroup.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `headid`, `groupnm`, `created_by`, `created_on`, `status`, `stage_no` FROM `fin_grouping_group` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $groupnm = $rqt_red->groupnm;
            $status1 = $rqt_red->status;
            $stage_no1 = $rqt_red->stage_no;
            $createdby = $rqt_red->created_by;
            $projectid = '';
            $subprojectid = '';
            $reqstamnt = '';
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'fin_grouping_group_hstry_dtls';    
            $colfield1 = 'parent_id';
            $historytb_apvlid = 'created_by';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");
            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt ,$created_by);
            
            $notificationmsg = "New Group:" . $groupnm . " is hold by approver: " . $created_nm . "";
            saveNotice($con, $refdata1, "Group", '', $url, $reqstamnt, $notificationmsg, $createdby, $sessionid, $approval_date);
            // for all activity santosh
            $sts_dtls = "Hold"; // put action status details
            $module_dtls = "finance/grouping/view_group.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            //end all activity
            echo 1;
        }
    }

    if($action=='release'){
        $msg = $_POST['release_rf'];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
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
        //$status=2;
        $updatestage_no = $stage_no;
        $main_table = "fin_grouping_group";
        $details_table = "fin_grouping_group_hstry_dtls";
        $approve = "status";
        $sql=release_details($con,$parent_id,$approve,$main_table,$details_table,$apval_status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="finance/grouping/mnggroup.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `headid`, `groupnm`, `created_by`, `created_on`, `status`, `stage_no` FROM `fin_grouping_group` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $groupnm = $rqt_red->groupnm;
            $status1 = $rqt_red->status;
            $stage_no1 = $rqt_red->stage_no;
            $createdby = $rqt_red->created_by;
            $projectid = '';
            $subprojectid = '';
            $reqstamnt = '';
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'fin_grouping_group_hstry_dtls';    
            $colfield1 = 'parent_id';
            $historytb_apvlid = 'created_by';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");
            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt ,$created_by);
            
            $notificationmsg = "New Group:" . $groupnm . " is release by approver: " . $created_nm . "";
            saveNotice($con, $refdata1, "Group", '', $url, $reqstamnt, $notificationmsg, $createdby, $sessionid, $approval_date);
            // for all activity santosh
            $sts_dtls = "Released"; // put action status details
            $module_dtls = "finance/grouping/view_group.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            //end all activity
            echo 1;
        }
    }

    if($action=='recheck'){
        $msg = $_POST['recheck_rf'];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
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
        $main_table = "fin_grouping_group";
        $details_table = "fin_grouping_group_hstry_dtls";
        $approve = "status";
        $sql=recheck_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="finance/grouping/mnggroup.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `headid`, `groupnm`, `created_by`, `created_on`, `status`, `stage_no` FROM `fin_grouping_group` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $groupnm = $rqt_red->groupnm;
            $status1 = $rqt_red->status;
            $stage_no1 = $rqt_red->stage_no;
            $createdby = $rqt_red->created_by;
            $projectid = '';
            $subprojectid = '';
            $reqstamnt = '';
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            $gettable = 'fin_grouping_group_hstry_dtls';    
            $colfield1 = 'parent_id';
            $historytb_apvlid = 'created_by';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");
            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt ,$created_by);
            
            $notificationmsg = "New Group:" . $groupnm . " is recheck by approver: " . $created_nm . "";
            saveNotice($con, $refdata1, "Group", '', $url, $reqstamnt, $notificationmsg, $createdby, $sessionid, $approval_date);
            // for all activity santosh
            $sts_dtls = "Rechecked"; // put action status details
            $module_dtls = "finance/grouping/view_group.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            //end all activity
            echo 1;
        }
    }
?>


