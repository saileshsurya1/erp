<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../workflownotif.php');  // Workflow Notification 
    include_once('../../approvalmatrixfunction.php'); /// dynamic approve_status
    include_once "../../erp_reports/all_activity/function.php";
    include_once('subbms_dlts.php');
?>
<?php
    // used for all activity report
    $module = "Master Data";
    $sub_module = "Project";
    $sub_sub_module = "Sub BMS";
    $sub_sub_module2 = "Approval Sub BMS List";

    date_default_timezone_set("Asia/Calcutta");

    $page_url = 'master/mng_subms/sbms_aprvl_list.php'; //- for notification for approval
    $page_url1 = 'master/mng_subms/sbms_req_list.php'; //- for notification for user

    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $approve_date = date('Y-m-d H:i:s ');

    if (!empty($_POST['action'])) {
        $action = $_POST['action'];
        $apval_status = $_POST['apval_status'];
    }

    $appr_code = "";
    if ($apval_status == 1) {
        $appr_code = "post";
    } else {
        $appr_code = "during";
    }

    $query2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name limit 1");
    $fetch1 = mysqli_fetch_array($query2);

    if ($action == "Approve") {
        $msg = $_POST[$fetch1['name']];
        $main_id = $_POST['main_id'];
        $menuid = $_POST['menuid'];
        $stage_no = $_POST['stage_no'];
        $apval_status = $_POST['apval_status'];
        $creator = $_POST['creator'];
        $prj_id = $_POST['prj_name'];
        $subprj_id = $_POST['subprj_name'];
        $orgn_id = $_POST['orgid'];
        $deptid = getdeptid($con, $creator); 

        $approve_date = date('Y-m-d H:i:s');

        $histrytable = "prj_subbms_aprrove"; //- history table 
        $history_fornid = "prjmp_id";
        $histry_apvlid = "approve_by"; //= history table approve_status by id
        $histry_act_status = 'status'; //= history table where approve_status status store
        $histry_remrk = "remark"; //history table 
        $stagenocol = "stage"; //- history table stage no
        $main_table = "prj_manpower_tow";
        $request_amount = '';

        $group_id_name = "group_id";

        $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_name, $histrytable, $where);
        

        $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$request_amount,$main_id,$apval_status,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status,$prj_id,$subprj_id,$deptid,$creator,$orgn_id,$stagenocol,$group_id_name,$group_id);
        
        
        $nstatus = $resultdatas[0];//status  for main table 1
        $custage = $resultdatas[1];// stage no for main table 11
        $apstatus = $resultdatas[2];//status for history table 1
        $remark = $resultdatas[3];//remark for history table App
        $apprvstageno = $resultdatas[4];//stage no for history table 11
        $apprvgroupid = $resultdatas[5]; //group id for history table
        

        
        $appupd = mysqli_query($con, "UPDATE `prj_manpower_tow` SET `sub_sec_stage_approve` = '$nstatus', `sub_approval_by` = '$sessionid', `sub_stage_no`='$custage' WHERE `id` ='$main_id'");
        
        $squeryl = mysqli_query($con, "INSERT INTO `prj_subbms_aprrove`(`prjmp_id`,`project_id`,`sproject_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `stage`, `ip_address`,`group_id`) VALUES ('$main_id','$prj_id','$subprj_id','$msg','$sessionid','$approve_date','$apstatus','$remark','$apprvstageno','$ip_address','$apprvgroupid')");

        if ($appupd) {
            //-Notification --
            if ($nstatus == 1 && $custage == 11) {
                $sql_updf = mysqli_query($con, "UPDATE `prj_manpower_tow` SET `sub_first_stage_aprrove` = '$nstatus' WHERE `id` ='$main_id'");
                
                $sql_upd = mysqli_query($con,"UPDATE prj_sub_bms b JOIN prj_manpower_tow m ON b.sproject_id = m.sproject_id  SET b.first_stage_aprrove = '$nstatus', b.sec_stage_approve = '$nstatus' WHERE m.id = '$main_id' AND b.sec_stage_approve NOT IN ('1','6') AND b.bms_type = 'Supply'");

                $sql_upd1 = mysqli_query($con,"UPDATE prj_sub_bms b JOIN prj_manpower_tow m ON b.sproject_id = m.sproject_id  SET b.first_stage_aprrove = '$nstatus', b.sec_stage_approve = '$nstatus' WHERE m.id = '$main_id' AND b.sec_stage_approve NOT IN ('1','6') AND b.bms_type = 'Work'");

                $sql_fetch = mysqli_query($con, "SELECT a.id,a.sub_sec_stage_approve,a.sub_stage_no,m.fullname,p.pname FROM `prj_manpower_tow` a LEFT JOIN `mstr_emp` m ON a.`created_by` = m.`id` LEFT JOIN prj_project p ON p.id = a.project_id WHERE a.id= '$main_id'");

                $fetch = mysqli_fetch_object($sql_fetch);
                $status_apvl = $fetch->sub_sec_stage_approve;
                $stage_no1 = $fetch->sub_stage_no;
                $prj_nm = $fetch->pname;


                $notificationmsg = "Sub BMS Under Project Name - : " . $prj_nm .  " is Approved By " . $_SESSION['ERP_SESS_FULLNAME'];

                saveNotice($con, $main_id, "Sub BMS", "", $page_url1, "", $notificationmsg, $creator, $sessionid, $approve_date);

                $sts_dtls = "Final Approval"; // put action status details
                $module_dtls = "master/mng_subms/view_subbms.php?id=" . $main_id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            }else{
                $sql_fetch = mysqli_query($con, "SELECT a.id,a.sub_sec_stage_approve,a.sub_stage_no,m.fullname,p.pname FROM `prj_manpower_tow` a LEFT JOIN `mstr_emp` m ON a.`created_by` = m.`id` LEFT JOIN prj_project p ON p.id = a.project_id WHERE a.id= '$main_id'");

                $fetch = mysqli_fetch_object($sql_fetch);
                $status_apvl = $fetch->sub_sec_stage_approve;
                $stage_no1 = $fetch->sub_stage_no;
                $prj_nm = $fetch->pname;
                $empName   = $fetch->fullname;

                $get_tbl="prj_subbms_aprrove";
                $frngky="prjmp_id";
                $main_id_ss="id";
                $frntbl_app="approve_by";
                $frntbl_sts="status";
                $frntbl_stg="stage";
                $value = "";


                $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl,$prj_id,$subprj_id, $deptid,$value,$creator,$get_tbl,$frngky,$main_id,$frntbl_sts, $frntbl_stg,$frntbl_app, $orgn_id,$group_id_name,$apprvgroupid);
                

                $approver_ids = explode(',', $employeeid);
                

                $notificationmsg = "Sub BMS Under Project Name - : " . $prj_nm .  " is  Requested By " . $empName . " and is Pending for Approval from your Side";

                foreach ($approver_ids as $approver_id) {
                
                    saveNotice($con, $main_id, "BMS", "", $page_url, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
                }
                $sts_dtls = "Approved"; // put action status details
                $module_dtls = "master/mng_subms/view_subbms.php?id=" . $main_id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            }
            echo 1;
        }else {
            echo 2;
        }
    }
    //----for hold, relaese, reject
    $qry3 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name LIMIT 10 OFFSET 1");
    $i = 1;
              
    while ($fetch = mysqli_fetch_array($qry3)) {
        $actionValue = $fetch['name'];
        if ($action == $actionValue) {
            $msg = $_POST[$actionValue];
            $main_id = $_POST['main_id']; 
            $menuid = $_POST['menuid'];
            $stage_no = $_POST['stage_no'];
            $apval_status = $_POST['apval_status'];
            $creator = $_POST['creator'];
            $prj_id = $_POST['prj_name'];
            $subprj_id = $_POST['subprj_name'];
            $orgn_id = $_POST['orgid'];
            $group_id = $_POST['group_id'];
            $deptid = getdeptid($con, $creator); 
            $hold_days = $_POST['hold_days'];
            $remarks = $actionValue;

            //- for get status satrt ---
            $status = getStatusForActionValue($con, $actionValue,$stage_no);
            $main_table = "prj_manpower_tow";
            $histrytable = "prj_subbms_aprrove"; //- history table 
            $main_apvlstatus = "sub_sec_stage_approve"; //main table status 
            $main_approved_by = "sub_approval_by"; //main table approved by 

            $cashstatus               = Checkcashstatus($con, $menuid);
            $recordetails             = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
            $getrecid                 = mysqli_fetch_object($recordetails);
            $approveparent_id         = $getrecid->id;

            if ($cashstatus == '0'){
                $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
                $getstage_details = mysqli_fetch_object($approval_dtls);
                $stage_name = $getstage_details->stage; 
            }else{
                $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
                $getstage_details = mysqli_fetch_object($approval_dtls);
                $stage_name = $getstage_details->stage; 
            }

            $parallel_dtls = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $get_parallel_details = mysqli_fetch_object($parallel_dtls);
            $is_parallel = $get_parallel_details->is_parallel; 

            
            if ($status == 6) { //-- Reject
                $updatestage_no = $stage_no;
               
                $sql = mysqli_query($con, "UPDATE `prj_manpower_tow` SET `sub_sec_stage_approve` = '$status', `sub_approval_by` = '$sessionid', `sub_stage_no`='$updatestage_no' WHERE `id` ='$main_id'");

                $squeryl = mysqli_query($con, "INSERT INTO `prj_subbms_aprrove`(`prjmp_id`,`project_id`,`sproject_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `stage`, `ip_address`,`group_id`) VALUES ('$main_id','$prj_id','$subprj_id','$msg','$sessionid','$approve_date','$status','$remarks','$updatestage_no','$ip_address','$group_id')");

                $sql_rjt = mysqli_query($con,"UPDATE prj_sub_bms b JOIN prj_manpower_tow m ON b.sproject_id = m.sproject_id SET b.sec_stage_approve = '$status' WHERE m.id = '$main_id' AND b.sec_stage_approve NOT IN ('1','6') AND b.bms_type = 'Supply'");
                 
                $sql_rjt1 = mysqli_query($con, "UPDATE prj_sub_bms b JOIN prj_manpower_tow m ON b.sproject_id = m.sproject_id SET b.sec_stage_approve = '$status' WHERE m.id = '$main_id' AND b.sec_stage_approve NOT IN ('1','6') AND b.bms_type = 'Work'");

                $sts_dtls = "Rejected"; // put action status details
                $module_dtls = "master/mng_subms/view_subbms.php?id=" . $main_id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            } elseif ($status == 2) {  //-- Release
                $updatestage_no = $stage_no;

                $sql = release_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $main_approved_by,$group_id, $prj_id, $subprj_id);
                
                $sts_dtls = "Released"; // put action status details
                $module_dtls = "master/mng_subms/view_subbms.php?id=" . $main_id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            } elseif ($status == 3) { // Recheck
                $updatestage_no = 0;

                $sql = recheck_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $main_approved_by,$group_id, $prj_id, $subprj_id);
               
                $sts_dtls = "Rechecked"; // put action status details
                $module_dtls = "master/mng_subms/view_subbms.php?id=" . $main_id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            } elseif ($status == 4) { // Hold
                  
                $updatestage_no = 0;
                $sql = hold_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $hold_days, $hold_end_date, $ip_address, $main_approved_by,$group_id, $prj_id, $subprj_id);
                
                $sts_dtls = "Hold"; // put action status details
                $module_dtls = "master/mng_subms/view_subbms.php?id=" . $main_id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            }
            if ($sql == 1) {
                //-Notification --
                $sql_fetch = mysqli_query($con, "SELECT a.id,a.sub_sec_stage_approve,a.sub_stage_no,m.fullname,p.pname FROM `prj_manpower_tow` a LEFT JOIN `mstr_emp` m ON a.`created_by` = m.`id` LEFT JOIN prj_project p ON p.id = a.project_id WHERE a.id= '$main_id'");
                

                $fetch = mysqli_fetch_object($sql_fetch);
                $status_apvl = $fetch->sub_sec_stage_approve;
                $stage_no1 = $fetch->sub_stage_no;
                $prj_nm = $fetch->pname;
                $empName = $fetch->fullname;

                if($actionValue == 'Hold'){
                    $page_url1 = 'master/mng_subms/sbms_req_list.php?tab_list=hold_tab'; 
                }
                if($actionValue == 'Recheck'){
                    $page_url1 = 'master/mng_subms/sbms_req_list.php?tab_list=recheck_tab'; 
                }
                if($actionValue == 'Reject'){
                    $page_url1 = 'master/mng_subms/sbms_req_list.php?tab_list=reject_tab'; 
                }
                if($actionValue == 'Release'){
                    $page_url1 = 'master/mng_subms/sbms_req_list.php?tab_list=pending_tab'; 
                }
                error_log("Notification message: $notificationmsg");


                $notificationmsg = "Sub BMS under Project Name -: " . $prj_nm . "  is " . $actionValue . " By:" . $_SESSION['ERP_SESS_FULLNAME'];

                // sendWfnotification($con,$notificationmsg,$main_id,"Resco Device update ",'','',$apprv_id,$page_url,$sessionid);
                saveNotice($con, $main_id, "Sub bms ", "", $page_url1, "", $notificationmsg, $creator, $sessionid, $approve_date);
                echo 1;
            } else {
                echo 2;
            }
        }
    }
?>