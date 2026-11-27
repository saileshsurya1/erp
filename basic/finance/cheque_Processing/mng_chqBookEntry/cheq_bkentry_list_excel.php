<?php 
    ob_start();
    $action = $_REQUEST['action'];
    if ($action == "user_list_dtls"){
        $filename = "Cheque_BookEntry_List.csv";
    }
    if ($action == "Chq_Reprt_list_dtls" ){
        $filename = "Cheque_BookEntry_Report_List.csv";
    }
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include_once('../../../approvalmatrixfunction.php');

    error_reporting(E_ALL);
    $output = fopen('php://output', 'w');
    /* $lineData = ["Sl. No.", "Organisation", "Bank Name", "Account Number", "Cheque Book Number", "Issue Date", "Total Cheque", "1st Cheque No.", "Last Cheque No.", "Created By", "Created Date", "Status", "Approval Status Details", "Stage Remark"];
    fputcsv($output, $lineData); */

    //--23.09.2026  Puja
    //- status with
    $main_id_name      = "id";
    $histrytable       = "chq_bkentry_history"; //- history table 
    $history_fornid    = "chq_bkentry_id";
    $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
    $histry_act_status = 'approval_status'; //= history table where aproval_status status store
    $histry_remrk      = "remarks"; //history table 
    $stagenocol        = "history_stage_no"; //- history table stage no
    $history_action_date= "updated_on"; //- history table create date column name
    
    $maintable       = 'chq_bkentry';
    $maintbl_status  = 'apvl_status'; //--main table where aproval_status status store
    $maintbl_stage   = 'stage_no';   //--main table where stage_no store
    $group_id_nm     = "group_id";  //- history table column name

    $maxApprover = getmaxapprover($con, $histrytable, $histry_apvlid, $history_fornid, $histry_act_status, $stagenocol);

    $column_headers = ["Sl. No.", "Organisation", "Bank Name", "Account Number", "Cheque Book Number", "Issue Date", "Total Cheque", "1st Cheque No.", "Last Cheque No.", "Created By", "Created Date", "Status", "Approval Status Details", "Stage Remark"];

    $approvalHeading = getApprovalCsvHeaders($maxApprover);    
    $column_headers = array_merge($column_headers, $approvalHeading);
    fputcsv($output, $column_headers);

    if ($action == "user_list_dtls" || $action == "Chq_Reprt_list_dtls" ){
        //print_r($_REQUEST); exit();
        $sessionid    = $_SESSION['ERP_SESS_ID'];
        $wherecon     = "";
        $wherecon1    = "";
        $edit_html    = '';
        $all_data_arr = array();
        
        $menuid       = $_REQUEST['menuid'];
        $orgId        = $_REQUEST['orgId'];
        $bnkId        = $_REQUEST['bnkId'];
        $acuntNo      = $_REQUEST['acuntNo'];
        $chq_bkNo     = $_REQUEST['chq_bkNo'];
        $total_chq    = $_REQUEST['total_chq'];
        $first_chq    = $_REQUEST['first_chq'];
        $lst_chqNo    = $_REQUEST['lst_chqNo'];
        $createdId    = $_REQUEST['createdId'];
        $from_dt      = $_REQUEST['from_dt'];
        $to_dt        = $_REQUEST['to_dt'];
        $sts          = $_REQUEST['sts'];
        $searchall    = trim($_REQUEST['searchall']);
        $tab_listdata =  $_REQUEST['tab_listdata'];

        //--Organisation
        if ($orgId != ""){
            $wherecon .= "AND x.orgs='$orgId' ";
        }
        //--Bank Name
        if ($bnkId != ""){
            $wherecon .= "AND x.`banknm`='$bnkId' ";
        }
        //-- Account Number
        if ($acuntNo != ""){
            $wherecon .= "AND x.`bankacno`='$acuntNo' ";
        } 
        //--Cheque Book Number 
        if ($chq_bkNo != ""){
            $wherecon .= "AND x.`chkbk_no`='$chq_bkNo' ";
        }
        //--Total Cheque	
        if ($total_chq != "") {  
            $wherecon .= " AND x.`no_of_leaf` = '$total_chq' ";
        }
        //--1st Cheque Number
        if ($first_chq != ""){
            $wherecon .= "AND x.fst_chqkno='$first_chq' ";
        }
        //--Last Cheque Number
        if ($lst_chqNo != ""){
            $wherecon .= "AND x.lst_chkbkno='$lst_chqNo' ";
        }
        //--craeted by 
        if ($createdId != ""){
            $wherecon .= "AND x.`createdby`='$createdId' ";
        }
        //-status
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.apvl_status IN ('0','2')";
            }else{
                $wherecon .= " AND x.apvl_status='".$sts."'";
            }
              
        }

        if($from_dt !='' && $to_dt !=''){
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND ( (date(x.`created_on`) BETWEEN '".$fdt."' AND '".$tdt."') OR (x.`issudt` BETWEEN '".$fdt."' AND '".$tdt."') )";  
        }
        //- for all search
        if ($searchall != '') {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $searchall);
                if ($date !== false) {
                    // Successfully parsed the date
                    $searchall1 = $date->format('Y-m-d');
                    $wherecon .= " AND ( (date(x.created_on) = '" . $searchall1 . "')  OR (x.issudt = '" . $searchall1 . "') )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                    o.`organisation` LIKE '%$searchall%' OR 
                    a.`bankname` LIKE '%$searchall%' OR
                    b.accnum LIKE '%$searchall%' OR 
                    x.`chkbk_no` LIKE '%$searchall%' OR 
                    m.fullname LIKE '%$searchall%' OR
                    x.`no_of_leaf` LIKE '%$searchall%' OR
                    x.fst_chqkno LIKE '%$searchall%' OR
                    x.lst_chkbkno LIKE '%$searchall%' OR
                    (x.apvl_status IN ('0', '2') AND 'Pending' LIKE '%$searchall%') OR 
                    (x.apvl_status = '1' AND 'Approved' LIKE '%$searchall%') OR 
                    (x.apvl_status = '3' AND 'Recheck' LIKE '%$searchall%') OR 
                    (x.apvl_status = '6' AND 'Reject' LIKE '%$searchall%') OR 
                    (x.apvl_status = '4' AND 'Hold' LIKE '%$searchall%') 
                    
                )";
            }
        }
        //---CHEQUE User Wise PAGE----
        if($action == "user_list_dtls"){
            if($tab_listdata=="approval_tab"){
      
                $wherecon1 .=" AND x.`apvl_status` ='1' AND x.`createdby`='$sessionid' ";
        
            }else if($tab_listdata=="pending_tab"){
        
                $wherecon1 .=" AND x.`apvl_status` IN ('0','2') AND x.`createdby`='$sessionid' ";
        
            }else if($tab_listdata =="reject_tab"){
        
                $wherecon1 .="AND x.`apvl_status` ='6' AND x.`createdby`='$sessionid' ";
        
            }else if($tab_listdata =="hold_tab"){
        
                $wherecon1 .=" AND x.`apvl_status` ='4' AND x.`createdby`='$sessionid' ";
        
            }else if($tab_listdata =="recheck_tab"){
        
                $wherecon1 .=" AND x.`apvl_status` ='3' AND x.`createdby`='$sessionid' ";
        
            }else{
                $wherecon1 .=" AND x.`createdby`='$sessionid' ";
            }
        }
        //---CHEQUE All REPORT PAGE----
        if ($action == "Chq_Reprt_list_dtls" ) {
            if($tab_listdata=="approval_tab"){
      
                $wherecon1 .=" AND x.`apvl_status` ='1' ";
        
            }else if($tab_listdata=="pending_tab"){
        
                $wherecon1 .=" AND x.`apvl_status` IN ('0','2') ";
        
            }else if($tab_listdata =="reject_tab"){
        
                $wherecon1 .="AND x.`apvl_status` ='6' ";
        
            }else if($tab_listdata =="hold_tab"){
        
                $wherecon1 .=" AND x.`apvl_status` ='4' ";
        
            }else if($tab_listdata =="recheck_tab"){
        
                $wherecon1 .=" AND x.`apvl_status` ='3' ";
        
            }else{
                $wherecon1 .=" ";
            }
        }

        $test = "SELECT x.*,a.`bankname`,m.`fullname` AS createdbyNm, o.`organisation` AS orgNm, b.accnum FROM `chq_bkentry` x
                LEFT JOIN `fin_bankname` a ON x.`banknm`=a.`id`
                LEFT JOIN `mstr_emp` m ON x.`createdby`=m.`id`
                LEFT JOIN prj_organisation o ON x.`orgs`=o.`id`
                LEFT JOIN `fin_bank` b ON x.`bankacno`=b.`id` WHERE x.`status`='1' $wherecon $wherecon1 ORDER BY x.id DESC";

        $result = mysqli_query($con, $test);
        if (!$result) {
            die('SQL Error: ' . mysqli_error($con));
        }
        $i = 0;
        $total_data = mysqli_num_rows($result);
        if($total_data > 0){
            while ($fetch = mysqli_fetch_object($result)) {
                $main_id       = $fetch->id;
                $orgId         = $fetch->orgs;
                $orgNm         = $fetch->orgNm;
                $bankname      = $fetch->bankname;
                $accNum        = $fetch->accnum;
                $chqbk_no      = $fetch->chkbk_no;
                $totl_chqNo    = $fetch->no_of_leaf;
                $fst_chqkno    = $fetch->fst_chqkno;
                $lst_chkbkno   = $fetch->lst_chkbkno;
                $issudt        = ($fetch->issudt !='') ? date('d-m-Y',strtotime($fetch->issudt)) :'';
                
                $created_on    = ($fetch->created_on != '') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '';
                //$createdbyNm   = $fetch->createdbyNm;
                $createdby     = $fetch->createdby;
                $createdbyNm   = strip_tags(getAllemployeedetails($con, $createdby));
                $apvl_status   = $fetch->apvl_status;
                $stage_no      = $fetch->stage_no;
                
                $prj_id        = '';
                $subprj_id     = '';
                $reqamount     = '';
                $deptid        = getdeptid($con, $createdby); //- department id 

                $where       = "$history_fornid = '$main_id' ORDER BY id DESC LIMIT 1";
                $group_id    = getDbResult($con, $group_id_nm, $histrytable, $where);

                $approver_array = getApprover_delay($con,$histrytable,$history_fornid,$histry_act_status,$stagenocol,$histry_apvlid,$history_action_date,$main_id); //--23.09.2026  Puja

                if($apvl_status == '0'){
                    $stat = 'Request Raised';
                }else{
                    $getdata = mysqli_query($con, "SELECT remarks,approval_status FROM `chq_bkentry_history` WHERE `chq_bkentry_id`='$main_id' ORDER BY id DESC LIMIT 1");
                    if($getdata->num_rows == 0){
                        $stat = 'Approved';
                    }else{
                        $stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                    }
                    
                }

                if ($apvl_status == '0' || $apvl_status == '2') {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $apvl_status,$prj_id,$subprj_id, $deptid,$reqamount,$createdby,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status, $main_id_name,$main_id,$stagenocol,$orgId,$group_id_nm,$group_id,$maintable,$maintbl_status,$maintbl_stage);
                } else {
                    $getdata = mysqli_query($con, "SELECT remarks,approval_status FROM `chq_bkentry_history` WHERE `chq_bkentry_id`='$main_id' ORDER BY id DESC LIMIT 1");
                    if($getdata->num_rows == 0){
                        $getapvl = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->aprovl_by'");
                        $ftch_apvl = mysqli_fetch_object($getapvl);
                        $data = ' Approved by ' . $ftch_apvl->fullname;
                    }else{
                        $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $apvl_status, $histry_apvlid,$histry_act_status);
                    }
                    
                }
                
                $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $reqamount);
                                    
                $slno = $i++;
                //$lineData = [$i, $orgNm, $bankname, $accNum, $chqbk_no, $issudt, $totl_chqNo, $fst_chqkno, $lst_chkbkno, $createdbyNm, $created_on, $stat, $data,$parallel_stageremark]; 
                //fputcsv($output,$lineData);

                //--23.09.2026  Puja
                $lineData = [$i, $orgNm, $bankname, $accNum, $chqbk_no, $issudt, $totl_chqNo, $fst_chqkno, $lst_chkbkno, $createdbyNm, $created_on, $stat, $data,$parallel_stageremark];
                $approvalData = getApprovalCsvData($approver_array, $maxApprover);
                $lineData = array_merge($lineData, $approvalData);

                fputcsv($output,$lineData);
            }
        }
    }
    fclose($output);
    ob_end_flush();
    exit();
?>