<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');
    include_once('../../../approvalmatrixfunction.php');
    date_default_timezone_set("Asia/Calcutta");
    include_once('reject_chq_Approval_count.php');
?>

<?php
    $sessionid  = $_SESSION['ERP_SESS_ID'];
    $datetime   = date('Y-m-d H:i:s');
    $creat_date = date("Y-m-d");
    $ip_address = getUserIpAddr();
    $page_url   = 'finance/cheque_Processing/mng_rejectCheque/reject_chq_Apvr_list.php'; //- for notification for approval
    //$page_url1 = 'finance/cheque_Processing/mng_rejectCheque/reject_chq_Req_list.php'; //- for notification for user

    if (!empty($_POST['action'])) {
        $action = $_POST['action'];
    }
    $appr_code = "";
    if ($aprvl_status == 1) {
        $appr_code = "post";
    }else{
        $appr_code = "during";
    }

    $qry2 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name limit 1");

    $fetch1 = mysqli_fetch_array($qry2);

    if($action=='Approve'){

        $msg                      = $_POST[$fetch1['name']];
        $menuid                   = $_POST['menuid']; //- menu id
        $main_Id                  = $_POST['mainId'];  //--main id 
        $aprvl_status             = $_POST['aprvl_status'];
        $created_id               = $_POST['created_id'];
        
        $dept_id                  = getdeptid($con, $created_id); //department id
        $stage_no                 = $_POST['stage_no'];
        $request_amount           = $_POST['request_amount'];
        $orgId                    = $_POST['orgId'];
        $cheque_NumbrId           = $_POST['cheque_NumbrId'];
        $prj_id                   = '';
        $subprj_id                = '';
        
        $main_table               = "chq_rejectdtls";  //- main table name 
        $main_table_aproval_Stats = "apvlstatus";  //- main table approval status name 
        $history_details_table    = "chq_rejectdtls_history"; //-history table
        $histy_approve            = "approval_status";     //- history table approval status  column name 
        $histy_stageColNm         = "history_stage_no";//- history table stage column name 
        $history_foreignId        = "chq_reject_id";  //- parent id coulmn name in approval history details table
        $history_approverId       = "aprvr_id";       //- approved by column name in approval history details table

        $group_id_nm = "group_id";
        $where       = "$history_foreignId = '$main_Id' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $history_details_table, $where);

        $resultdatas  = getapprovaldetails($con,$menuid,$stage_no,$request_amount,$main_Id,$aprvl_status,$history_details_table,$history_foreignId,$history_approverId,$histy_approve,$prj_id,$subprj_id,$dept_id,$created_id,$orgId,$histy_stageColNm,$group_id_nm,$group_id);
        // print_r($resultdatas);
        $nstatus      = $resultdatas[0];//status  for main table 
        $custage      = $resultdatas[1];// stage no for main table 
        $apstatus     = $resultdatas[2];//status for history table
        $remark       = $resultdatas[3];//remark for history table
        $apprvstageno = $resultdatas[4];//stage no for history table
        $apprvgroupid = $resultdatas[5];//group id for history table
        
        $sql         = approval_details($con,$main_Id,$main_table_aproval_Stats,$main_table,$history_details_table,$nstatus,$custage,$sessionid,$msg,$remark,$ip_address,$apstatus,$apprvstageno, $apprvgroupid);

        if($sql){

            //-Notification --
            if ((int)$nstatus === 1 && (int)$custage === 11) { 

                //---After final approval cheque book list table status 2 which is reject cheque number start---

                $up_chqno = mysqli_query($con, "UPDATE `chq_bkno_list` SET `status`='2' WHERE `id`='$cheque_NumbrId'");

                //---After final approval cheque book list table status 2 which is reject cheque number end---

                $sql_fetch = mysqli_query($con, "SELECT x.`apvlstatus`,x.`stage_no`,a.`bankname`,b.accnum  FROM `chq_rejectdtls` x 
                LEFT JOIN `fin_bankname` a ON x.`bankname`=a.`id`
                LEFT JOIN `fin_bank` b ON x.`bank_acno`=b.`id` WHERE x.`id`='$main_Id'");
                $fetch = mysqli_fetch_object($sql_fetch);
                $status_apvl = $fetch->apvlstatus;
                $stage_no1   = $fetch->stage_no;
                $bankname    = $fetch->bankname;
                $accnum      = $fetch->accnum;

                //--Cheque Number
                $getchqno    = mysqli_query($con,"SELECT `id`,`no_ofchq` FROM `chq_bkno_list` WHERE `id`='$cheque_NumbrId'");
                $rowgetchqno = mysqli_fetch_object($getchqno);
                $no_ofchq    = $rowgetchqno->no_ofchq;
                
                $page_url1 = 'finance/cheque_Processing/mng_rejectCheque/reject_chq_Req_list.php?tab_list=approval_tab';
                
                $notificationmsg = "Cheque number ".$no_ofchq. " of ". $bankName. " A/C No. ". $accnum ." is Finally Approved By " . $_SESSION['ERP_SESS_FULLNAME'];

                saveNotice($con, $main_Id, "Reject Cheque Book", "", $page_url1, "", $notificationmsg, $created_id, $sessionid, $datetime);
            } else {
                $sql_fetch = mysqli_query($con, "SELECT x.`apvlstatus`,x.`stage_no`,a.`bankname`,b.accnum  FROM `chq_rejectdtls` x 
                LEFT JOIN `fin_bankname` a ON x.`bankname`=a.`id`
                LEFT JOIN `fin_bank` b ON x.`bank_acno`=b.`id` WHERE x.`id`='$main_Id'");
                $fetch = mysqli_fetch_object($sql_fetch);
                $status_apvl = $fetch->apvlstatus;
                $stage_no1   = $fetch->stage_no;
                $bankname    = $fetch->bankname;
                $accnum      = $fetch->accnum;
                
                //--Cheque Number
                $getchqno    = mysqli_query($con,"SELECT `id`,`no_ofchq` FROM `chq_bkno_list` WHERE `id`='$cheque_NumbrId'");
                $rowgetchqno = mysqli_fetch_object($getchqno);
                $no_ofchq    = $rowgetchqno->no_ofchq;

                //- employee name
                $empid = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$created_id' ");
                $ftchempid = mysqli_fetch_object($empid);
                $empName = $ftchempid->fullname;

                $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl,$prj_id,$subprj_id , $dept_id, $request_amount,$created_id,$history_details_table,$history_foreignId,$main_Id,$histy_approve,$histy_stageColNm, $history_approverId,$orgId,$group_id_nm,$group_id);

                $approver_ids = explode(',', $employeeid);

                $notificationmsg = "Cheque number ".$no_ofchq. " of ". $bankName. " A/C No. ". $accnum ." is  Requested By " . $empName . " and  Pending for Approval from your Side";

                //print_r($approver_ids);exit;
                foreach ($approver_ids as $approver_id) {
                    saveNotice($con, $main_Id, "Reject Cheque Book", "", $page_url, "", $notificationmsg, $approver_id, $sessionid, $datetime);

                }
            }
            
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

            $msg                      = $_POST[$actionValue];
            $menuid                   = $_POST['menuid']; //- menu id
            $main_Id                  = $_POST['mainId'];  //--main id 
            $aprvl_status             = $_POST['aprvl_status'];
            $created_id               = $_POST['created_id'];
            
            $dept_id                  = getdeptid($con, $created_id); //department id
            $stage_no                 = $_POST['stage_no'];
            $request_amount           = $_POST['request_amount'];
            $orgId                    = $_POST['orgId'];
            $cheque_NumbrId           = $_POST['cheque_NumbrId'];
            $group_id                 = $_POST['group_id'];//--new 15.09.26
            $prj_id                   = '';
            $subprj_id                = '';
            
            $cashstatus               = Checkcashstatus($con, $menuid);
            $recordetails             = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
            $getrecid                 = mysqli_fetch_object($recordetails);
            $approveparent_id         = $getrecid->id;
            $remark                   = $actionValue; 

            $hold_days                = $_POST['hold_days'];
            $status                   = getStatusForActionValue($con,$actionValue,$stage_no);
            $main_table               = "chq_rejectdtls";  //- main table name 
            $main_table_aproval_Stats = "apvlstatus";  //- main table approval status name 
            $history_details_table    = "chq_rejectdtls_history"; //-history table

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
            
            if($status == 6){ // Reject
                $updatestage_no=$stage_no;
                $sql = approval_details($con, $main_Id, $main_table_aproval_Stats, $main_table, $history_details_table, $status, $updatestage_no, $sessionid, $msg, $remark,$ip_address,$status, $updatestage_no, $group_id);
                
                //---After final approval cheque book list table status 1 which is not reject cheque number start---

                $up_chqno = mysqli_query($con, "UPDATE `chq_bkno_list` SET `status`='1' WHERE `id`='$cheque_NumbrId'");

                //---After final approval cheque book list table status 1 which is not reject cheque number end---

            } elseif($status == 2){ // Release
                $updatestage_no=$stage_no;
                $sql = release_details($con, $main_Id, $main_table_aproval_Stats, $main_table, $history_details_table, $status, $updatestage_no, $sessionid, $msg, $remark,$ip_address,$is_parallel, $group_id);
            } elseif($status == 3){ // Recheck
                $updatestage_no=0;
                $sql = recheck_details($con, $main_Id, $main_table_aproval_Stats, $main_table, $history_details_table, $status, $updatestage_no, $sessionid, $msg, $remark,$ip_address, $group_id);
            } elseif($status == 4){ // Hold
                $updatestage_no=0;
                $sql = hold_details($con,$main_Id,$main_table_aproval_Stats,$main_table,$history_details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date,$ip_address, $group_id);
            }
            
            if($sql==1){
                //---Notification ---
                $sql_fetch = mysqli_query($con, "SELECT x.`apvlstatus`,x.`stage_no`,a.`bankname`,b.accnum  FROM `chq_rejectdtls` x 
                LEFT JOIN `fin_bankname` a ON x.`bankname`=a.`id`
                LEFT JOIN `fin_bank` b ON x.`bank_acno`=b.`id` WHERE x.`id`='$main_Id'");
                $fetch = mysqli_fetch_object($sql_fetch);
                $status_apvl = $fetch->apvlstatus;
                $stage_no1   = $fetch->stage_no;
                $bankname    = $fetch->bankname;
                $accnum      = $fetch->accnum;
                
                if($actionValue == 'Hold'){
                    $page_url1 = 'finance/cheque_Processing/mng_rejectCheque/reject_chq_Req_list.php?tab_list=hold_tab';
                }
                if($actionValue == 'Recheck'){
                    $page_url1 = 'finance/cheque_Processing/mng_rejectCheque/reject_chq_Req_list.php?tab_list=recheck_tab';
                }
                if($actionValue == 'Reject'){
                    $page_url1 = 'finance/cheque_Processing/mng_rejectCheque/reject_chq_Req_list.php?tab_list=reject_tab';
                }
                if($actionValue == 'Release'){
                    $page_url1 = 'finance/cheque_Processing/mng_rejectCheque/reject_chq_Req_list.php?tab_list=pending_tab';
                }
                
                $notificationmsg = "Cheque number ".$no_ofchq. " of ". $bankName. " A/C No. ". $accnum ." is " . $actionValue . " By " . $_SESSION['ERP_SESS_FULLNAME'];

                saveNotice($con, $main_Id, "Reject Cheque Book", "", $page_url1, "", $notificationmsg, $created_id, $sessionid, $datetime);
                
                echo 1;
            }else{
                echo 2;
            }
        }
    }
?>
