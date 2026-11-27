<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approval 
    include_once('../../../workflownotif.php');
    
    date_default_timezone_set("Asia/Calcutta");
    include_once('prj_valuation_Aproval_dtls.php');
    //print_r($_POST);exit();
?>
<?php
    $page_url = 'project/panel/manage_prjValuation/prj_valuation_apvrList.php'; //- for notification for approval
    $page_url1 = 'project/panel/manage_prjValuation/prj_valuation_usrList.php'; //- for notification for user
    //$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

    /*function getUserIpAddr(){
        if(!empty($_SERVER['HTTP_CLIENT_IP'])){
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }else{
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }*/
    $ip_address = getUserIpAddr(); //-ip address

    //- for get status satrt ---
    /*function getStatusForActionValue($con,$actionValue) {
        switch($actionValue) {
            case 'Reject':
                return 6;
                break ;
            case 'Release':
                return 2;
                break;
            case 'Recheck':
                return 3;
                break;
            case 'Hold':
                return 4;
                break;
            default:
                return 0; 
        }
    }*/
    //- for get status end ---

    $sessionid=$_SESSION['ERP_SESS_ID'];
    $approve_date = date('Y-m-d H:i:s');

    if (!empty($_POST['action'])) {
        $action = $_POST['action'];
    }
    $appr_code = "";
    if ($apval_status == 1) {
        $appr_code = "post";
    }else{
        $appr_code = "during";
    }
    $query2 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name limit 1");

    $fetch1 = mysqli_fetch_array($query2);

    //---- for PROJECT Valuation approval-----
    if($action=="Approve"){
        //print_r($_POST); exit;
        $msg = $_POST[$fetch1['name']];
        $main_id = $_POST['main_id'];
        $menuid = $_POST['menuid'];
        $stage_no = $_POST['stage_no'];
        $apval_status = $_POST['apval_status'];
        $creator = $_POST['creator'];
        $subprj_nm = $_POST['subprj_nm'];
        $prj_nm = $_POST['prj_nm'];
        $project_id = $_POST['project_id'];
        $subprj_id = $_POST['subprj_id'];

        $deptid = getdeptid($con, $creator); //=department id
        

        //- status with
        $histrytable = "prj_valuation_aprrove"; //- history table 
        $history_fornid = "prjm_id";
        //$maintbl_id = $main_id; // - main table id
        $histry_apvlid = "approve_by"; //= history table approve_status by id
        $histry_act_status = 'status'; //= history table where approve_status status store
        $histry_remrk = "remark"; //history table 
        $stagenocol = "apvl_stage"; //- history table stage no

        $cashstatus = Checkcashstatus($con, $menuid); //  financial cash statuse
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $parent_id = $getrecid->id;
        if ($cashstatus == '0') {
          $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
          $getstage_details = mysqli_fetch_object($approval_sqrydtls);
          $appro_stage_no = $getstage_details->stage_no; //= get approval stage number 
          $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no); // Get Dynamic Remark
        }

        if ($appro_stage_no == 0) {
          $cust_status = 1;
          $updatestage_no = 11;
        } else {
          $cust_status = 2;
          $updatestage_no = $appro_stage_no;
        }
        
        $appupd = mysqli_query($con,"UPDATE `prj_valuation` SET `approve_status` = '$cust_status', `approved_by` = '$sessionid', `apprv_stage`='$updatestage_no' WHERE `id` ='$main_id'");

        $squeryl = mysqli_query($con,"INSERT INTO `prj_valuation_aprrove`(`prjm_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$cust_status','$remarks','$updatestage_no','$ip_address')");
        //$appupd = 1;
        
        if($appupd){
            //-Notification --
            if($appro_stage_no == 0){
                $sql_fetch = mysqli_query($con,"SELECT approve_status,apprv_stage,project_value FROM `prj_valuation` WHERE `id` = '$main_id'");
                $fetch = mysqli_fetch_object($sql_fetch);
                $status_apvl = $fetch->approve_status;
                $stage_no1 = $fetch->apprv_stage;
                $project_value = $fetch->project_value;
                $approver_id = $creator;
                $notificationmsg = "Project Valuation for  Project: ". $prj_nm. " and Sub project: ".$subprj_nm." of Rs.". $project_value ." is Approved By " . $_SESSION['ERP_SESS_FULLNAME'] ;

                saveNotice($con, $main_id, "Project Valuation", "", $page_url1, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
            }else{
                $sql_fetch = mysqli_query($con,"SELECT approve_status,apprv_stage,project_value,created_by FROM `prj_valuation` WHERE `id` = '$main_id'");
                $fetch = mysqli_fetch_object($sql_fetch);
                $status_apvl = $fetch->approve_status;
                $stage_no1 = $fetch->apprv_stage;
                $project_value = $fetch->project_value;
                
                //- employee name
                //$empName = getEmpByName($con,$fetch->created_by); 
                
                $empid = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$creator' ");
                $ftchempid = mysqli_fetch_object($empid);
                $empName = $ftchempid->fullname;
                
                $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl, $project_id, $subprj_id, $deptid, '',$creator);
                
                $approver_ids = explode(',', $employeeid);
                $notificationmsg = "Project Valuation for  Project: ". $prj_nm. " and Sub project: ".$subprj_nm." of Rs.". $project_value ." Requested By " . $empName . " and Pending for Approval from your Side";

                //print_r($approver_ids);exit;
                foreach ($approver_ids as $approver_id) {
                    saveNotice($con, $main_id, "Project Valuation", "", $page_url, "", $notificationmsg, $approver_id, $sessionid, $approve_date); 
                }
            }
          
            echo 1;
        }else{
            echo 2;
        }

    }
    //----for hold, relaese, reject
    $qry3 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name LIMIT 10 OFFSET 1");
    $i = 1;
    
    while ($fetch = mysqli_fetch_array($qry3)){
        $actionValue = $fetch['name'];
    
        if($action == $actionValue){
            //print_r($_POST); exit;
            $msg = $_POST[$actionValue];
            $main_id = $_POST['main_id'];
            $menuid = $_POST['menuid'];
            $stage_no = $_POST['stage_no'];
            $apval_status = $_POST['apval_status'];
            $creator = $_POST['creator'];
            $subprj_nm = $_POST['subprj_nm'];
            $prj_nm = $_POST['prj_nm'];
            $project_id = $_POST['project_id'];
            $subprj_id = $_POST['subprj_id'];

            $hold_days = $_POST['hold_days']; //- for hold day
            //$hold_end_date = '0000-00-00 00:00:00'; 
            $remarks = $actionValue; 

            //- for get status satrt ---
            $status = getStatusForActionValue($con,$actionValue);
   
            $main_table = "prj_valuation";
            $histrytable = "prj_valuation_aprrove"; //- history table 
            $main_apvlstatus = "approve_status"; //main table status 
            $main_approved_by = "approved_by"; //main table approved by 

            if($status == 6){ //-- Reject
                $updatestage_no=$stage_no;

                $sql = mysqli_query($con,"UPDATE `prj_valuation` SET `approve_status` = '$status', `approved_by` = '$sessionid', `apprv_stage`='$updatestage_no' WHERE `id` ='$main_id'");

                $squeryl = mysqli_query($con,"INSERT INTO `prj_valuation_aprrove`(`prjm_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$status','$remarks','$updatestage_no','$ip_address')");
                
            }elseif($status == 2){  //-- Release
                $updatestage_no=$stage_no;
                
                $sql = release_details($con,$main_id,$main_apvlstatus,$main_table,$histrytable,$status,$updatestage_no,$sessionid,$msg,$remarks,$ip_address,$main_approved_by);

            }elseif($status == 3){ // Recheck
                $updatestage_no=0;

                $sql = recheck_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks,$ip_address,$main_approved_by);

            }elseif($status == 4){ // Hold
                $updatestage_no=0;
                //$sql = hold_details($con,$main_id,$main_apvlstatus,$main_table,$histrytable,$status,$updatestage_no,$sessionid,$msg,$remarks,$hold_days,$hold_end_date,$ip_address,$main_approved_by);
                $sql = 1;
                
            }
            if($sql==1){
                //-Notification --
                $sql_fetch = mysqli_query($con,"SELECT approve_status,apprv_stage,project_value FROM `prj_valuation` WHERE `id` = '$main_id'");
                $fetch = mysqli_fetch_object($sql_fetch);
                $status_apvl = $fetch->approve_status;
                $stage_no1 = $fetch->apprv_stage;
                $project_value = $fetch->project_value;

                $notificationmsg = "Project Valuation for  Project: ". $prj_nm. " and Sub project: ".$subprj_nm." of Rs.". $project_value . " is " . $actionValue . " by:" . $_SESSION['ERP_SESS_FULLNAME'];

                //sendWfnotification($con,$notificationmsg,$last_id,"Order Receipt ",'','',$apprv_id,$page_url,$sessionid);
                saveNotice($con, $main_id, "Project Valuation", "", $page_url1, "", $notificationmsg, $creator,$sessionid, $approve_date);
                echo 1;
            }else{
                echo 2;
            }
        }
    }


?>