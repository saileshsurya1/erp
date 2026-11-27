<?php
//  error_reporting(E_ALL);
//  ini_set('display_errors', 1);

require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Calcutta");
include_once('sbmt_tds_apvl.php');
include_once "../../erp_reports/all_activity/function.php";
?>

<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $datetime = date('Y-m-d H:i:s');
    $action = $_POST['action'] ?? '';
    $apval_status = $_POST['apval_status'] ?? '';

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
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $rate = $_POST['rent_amt'] ?? '';
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $ip_address = $_SERVER['REMOTE_ADDR'];


        $main_table = "master_tds";
        $details_table = "master_tds_history";
        $approve = "aprvl_status";
        $refidcol = "master_tds_id"; // parent id column name in approval details table
        $approvercol ="aprvr_id";// approved by column name in approval details table
        
        $stageNoCol = "aprvl_stage";

        $url ="master_fin/manage_tds/mng_pending_tds.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con,"SELECT `stage`,`aprvl_status`,`created_by` FROM `master_tds` WHERE `id` ='" . $parent_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->aprvl_status;
        $created_by = $rqt_red->created_by;
        $amount = '';
        $rent_no = '';
        $stage_num = $rqt_red->stage;
        $get_result_ops = getOrgPrjSubprj($con, $empid);
                $project_id = $get_result_ops[1];
                $subproj_id = $get_result_ops[2];
                $orgn_id = $get_result_ops[0];
        $deptid = getdeptid($con, $created_by);

        $group_id_nm = "group_id";
        $where = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
        $group_id = getDbResult($con,$group_id_nm , $details_table, $where);

        $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$rate,$parent_id,$apval_status,$details_table,$refidcol,$approvercol,$approve,$project_id, $subproj_id, $deptid, $created_by, $orgn_id,$stageNoCol,$group_id_nm,$group_id);
        // print_r($resultdatas);exit;
        $nstatus = $resultdatas[0];//status  for main table 
        $custage = $resultdatas[1];// stage no for main table 
        $apstatus = $resultdatas[2];//status for history table
        $remark = $resultdatas[3];//remark for history table
        $apprvstageno = $resultdatas[4];//stage no for history table
        $apprvgroupid = $resultdatas[5];//group id for history table
        //$npositn = getApproverEmpType($con,$menuid,$details_table,$parent_id,$stage_no,$refidcol,$stageNoCol,$approve,$rate );

        $sql=approval_details($con,$parent_id,$approve,$main_table,$details_table,$nstatus,$custage,$sessionid,$msg,$remark,$ip_address,$apstatus,$apprvstageno,$apprvgroupid);

        if($sql){

            $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $last_id = $parent_id;
            $emp_id_dtls = getapprover($con, $menuid, $stage_num, $status, $project_id,$subproj_id,$deptid,$amount,$created_by);
            $notificationmsg = "TDS Approved By:  " . $created_nm . "Now Pending For Approval In Your Side, Kindly Check it."; //notification msg

            saveNotice($con, $last_id, "TDS", '0', $url, $amount, $notificationmsg, $emp_id_dtls, $sessionid, $datetime);
            
            $module          = "Master Data";
            $sub_module      = "Finance";
            $sub_sub_module  = "";
            $sub_sub_module2 = " ";
            $sts_dtls    = "Approved";
            $module_dtls = 'master_fin\manage_tds\sbmt_tds_apvl.php?id' . $parent_id . '';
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
            $hold_days = $_POST['hold_days'] ?? 0;
            $hold_end_date = '';
            $rate = $_POST['rent_amt'] ?? '';
            $group_id = $_POST['group_id'] ?? 0;
            $ip_address = $_SERVER['REMOTE_ADDR'];
            $status = getStatusForActionValue($con,$actionValue,$stage_no);
            $main_table = "master_tds";
            $details_table = "master_tds_history";
            $approve = "aprvl_status";

            $cashstatus = Checkcashstatus($con, $menuid);
            $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
            $getrecid = mysqli_fetch_object($recordetails);
            $approveparent_id = $getrecid->id;
            if ($cashstatus == '0'){
                $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
                $getstage_details = mysqli_fetch_object($approval_dtls);
                $stage_name = $getstage_details->stage; 
            }else{
                $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE '$rate' BETWEEN min_amt AND max_amt AND parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
                $getstage_details = mysqli_fetch_object($approval_dtls);
                $stage_name = $getstage_details->stage; 
            }

            $parallel_dtls = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $get_parallel_details = mysqli_fetch_object($parallel_dtls);
            $is_parallel = $get_parallel_details->is_parallel; 
            
            if($status == 6){ // Reject
                $updatestage_no=$stage_no;
                $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark,$ip_address,$status, $updatestage_no, $group_id);
            } elseif($status == 2){ // Release
                $updatestage_no=$stage_no;
                $sql = release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark,$ip_address,$is_parallel, $group_id);
            } elseif($status == 3){ // Recheck
                $updatestage_no=0;
                $sql = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark,$ip_address, $group_id);
            } elseif($status == 4){ // Hold
                $updatestage_no=0;
                $sql = hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date,$ip_address, $group_id);
            }
            
            if($sql==1){
                $url = "master_fin/manage_tds/mng_pending_tds.php";
                $menuid = getMenuById($con, $url);
                $rqt_dtls = mysqli_query($con,"SELECT `stage`,`aprvl_status`,`created_by` FROM `master_tds` WHERE `id` ='" . $parent_id . "'");
                $rqt_red =  mysqli_fetch_object($rqt_dtls);
                $status = $rqt_red->aprvl_status;
                $amount = '';
                $created_by = $rqt_red->created_by;
                $rent_no = '';
                $stage_num = '';
                $project_id = '';
                $subproj_id = '';
                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;
                $emp_id_dtls = getapprover($con, $menuid, $stage_num, $status,$project_id,$subproj_id,$deptid,$amount,$created_by);
                $notificationmsg = "TDS ".$actionValue." By Approver: ".$created_nm." In ".$stage_name." Stage";
                saveNotice($con, $parent_id, "TDS", '0', $url, $amount, $notificationmsg, $created_by, $sessionid, $datetime);
                $module          = "Master Data";
                $sub_module      = "Finance";
                $sub_sub_module  = "";
                $sub_sub_module2 = " ";
                $module_dtls = 'master_fin\manage_tds\sbmt_tds_apvl.php?id' . $parent_id . '';
                $ip_address      = $_SERVER['REMOTE_ADDR'];
                storeAllActivity($con, $module, $sub_module, $module_dtls, $msg, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
                echo 1;
            }else{
                echo 2;
            }
        }
    }
?>
