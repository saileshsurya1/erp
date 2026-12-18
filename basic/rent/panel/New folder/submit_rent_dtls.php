<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Calcutta");
include_once('sbmt_rent_dtls.php');
?>

<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
    date_default_timezone_set('Asia/Kolkata');
    $datetime = date('Y-m-d H:i:s');
    
    if (!empty($_POST['action'])) {
        $action = $_POST['action'];
    }
    $appr_code = "";
    if ($apval_status == 1) {
        $appr_code = "post";
    }else{
        $appr_code = "during";
    }

    $qry2 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name limit 1");

    $fetch1 = mysqli_fetch_array($qry2);

    if($action=='Approve'){
        $msg = $_POST[$fetch1['name']];
        $menuid = $_POST['menu_id'];
        $parent_id = $_POST['parent_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $ip_address = getUserIpAddr();

        $total_amnt = mysqli_query($con, "SELECT rate FROM rent_approval WHERE id='" . $parent_id . "'");
        $all_fetch = mysqli_fetch_object($total_amnt);
        $request_amount = $all_fetch->rate;

        $main_table = "rent_approval";
        $details_table = "rent_apprvl_stgs";
        $approve = "check_status";
        $refidcol = "rent_req_id";// parent id coulmn name in approval details table
        $approvercol ="approved_by";// approved by column name in approval details table

        $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$request_amount,$parent_id,$apval_status,$details_table,$refidcol,$approvercol,$approve);
            // print_r($resultdatas);
            $nstatus = $resultdatas[0];//status  for main table 
            $custage = $resultdatas[1];// stage no for main table 
            $apstatus = $resultdatas[2];//status for history table
            $remark = $resultdatas[3];//remark for history table
            $apprvstageno = $resultdatas[4];//stage no for history table
            
        $sql=approval_details($con,$parent_id,$approve,$main_table,$details_table,$nstatus,$custage,$sessionid,$msg,$remark,$ip_address,$apstatus,$apprvstageno);

        if($sql){
            $url ="rent/panel/mng_rent_apprvl.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `check_status`,`req_no_rt_by`,`rate`,`req_no_rt`,`stage_no`,`prj_id`,`sub_prj_id` FROM `rent_approval` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->check_status;
            $created_by = $rqt_red->req_no_rt_by;
            $amount = $rqt_red->rate;
            $rent_no = $rqt_red->req_no_rt;
            $stage_num = $rqt_red->stage_no;
            $project_id = $rqt_red->prj_id;
            $subproj_id = $rqt_red->sub_prj_id;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $last_id = $parent_id; 
            $emp_id_dtls = getapprover($con,$menuid,$stage_num,$status,$project_id,$subproj_id,$deptid,$amount,$created_by);
            $notificationmsg = "Rent No: ". $rent_no ."  approved by approver :  " . $created_nm . "Now Pending For Next Approval"; //notification msg
            //sendWfnotification($con, $notificationmsg, $last_id, "RENT", '0', $amount, $emp_id_dtls, "rent/panel/mng_rent_apprvl.php", $sessionid);
            saveNotice($con, $last_id, "RENT", '0', $url, $amount, $notificationmsg, $emp_id_dtls,$sessionid, $datetime);
            $module          = "Rent";
            $sub_module      = "Rent Details";
            $sub_sub_module  = "";
            $sub_sub_module2 = " ";
            $sts_dtls    = "Approved";
            $module_dtls = 'rent/panel/vw_rent_dtls.php?id' . $parent_id . '';
            $ip_address      = $_SERVER['REMOTE_ADDR'];
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            echo 1;            
        }else{
            echo 2;
        }
    }
    
    $qry3 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name LIMIT 10 OFFSET 1");
    $i = 1;
    
    while ($fetch = mysqli_fetch_array($qry3)){
        $actionValue = $fetch['name'];
    
        if($action == $actionValue){
     
            $msg = $_POST[$actionValue];
            $menuid = $_POST['menu_id'];
            $apval_status = $_POST['apval_status'];
            $created_by = $_POST['created_by'];
            $parent_id = $_POST['parent_id'];
            $dept_id = getdeptid($con, $created_by);
            $stage_no = $_POST['stage_no']; 
            $created_at = date('Y-m-d H:i:s');
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $cashstatus = Checkcashstatus($con, $menuid);
            $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
            $getrecid = mysqli_fetch_object($recordetails);
            $approveparent_id = $getrecid->id;
            $remark = $actionValue; 
            $hold_days = $_POST['hold_days'];
            $ip_address = getUserIpAddr();
            $status = getStatusForActionValue($con,$actionValue);
            $main_table = "rent_approval";
            $details_table = "rent_apprvl_stgs";
            $approve = "check_status";
            
            if($status == 6){ // Reject
                $updatestage_no=$stage_no;
                $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark,$ip_address,$status, $updatestage_no);
            } elseif($status == 2){ // Release
                $updatestage_no=$stage_no;
                $sql = release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark,$ip_address);
            } elseif($status == 3){ // Recheck
                $updatestage_no=0;
                $sql = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark,$ip_address);
            } elseif($status == 4){ // Hold
                $updatestage_no=0;
                $sql = hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date,$ip_address);
            }
    
            if($sql==1){
                $url = "rent/panel/mng_rent_apprvl.php";
                $menuid = getMenuById($con, $url);
                $rqt_dtls = mysqli_query($con,"SELECT `check_status`,`req_no_rt_by`,`rate`,`req_no_rt`,`stage_no`,`prj_id`,`sub_prj_id` FROM `rent_approval` WHERE `id` ='" . $parent_id . "'");
                $rqt_red =  mysqli_fetch_object($rqt_dtls);
                $status = $rqt_red->check_status;
                $amount = $rqt_red->rate;
                $created_by = $rqt_red->req_no_rt_by;
                $rent_no = $rqt_red->req_no_rt;
                $stage_num = $rqt_red->stage_no;
                $project_id = $rqt_red->prj_id;
                $subproj_id = $rqt_red->sub_prj_id;
                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;
                $emp_id_dtls = getapprover($con, $menuid, $stage_num, $status,$project_id, $subproj_id, $deptid, $amount, $created_by);
                $notificationmsg = "Rent No: ".$rent_no." ".$actionValue." by approver: ".$created_nm. "Now Waiting Approval Your Side"; 
                //notification msg
                // sendWfnotification($con, $notificationmsg, $parent_id, "RENT", '0', $amount, $emp_id_dtls, "rent/panel/mng_rent_apprvl.php", $sessionid);
                saveNotice($con, $parent_id, "RENT", '0', $url, $amount, $notificationmsg, $created_by,$sessionid, $datetime);
                $module          = "Rent";
                $sub_module      = "Rent Details";
                $sub_sub_module  = "";
                $sub_sub_module2 = " ";
                $module_dtls = 'rent/panel/vw_rent_dtls.php?id' . $parent_id . '';
                $ip_address      = $_SERVER['REMOTE_ADDR'];
                storeAllActivity($con, $module, $sub_module, $module_dtls, $msg, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
                echo 1;
            }else{
                echo 2;
            }
        }
    }
?>

