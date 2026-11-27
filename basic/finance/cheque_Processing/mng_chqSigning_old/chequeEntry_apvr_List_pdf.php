<?php
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include_once('../../../approvalmatrixfunction.php');
    include_once("../../../mpdf/mpdf/mpdf.php");
    
    $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');

    // Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}'); 
    
    
    $action = $_REQUEST['action'];
    if($action == "list_dtls"){
        //print_r($_REQUEST); exit();
        $sessionid = $_SESSION['ERP_SESS_ID'];

        $wherecon = "";
        $wherecon1 = "";
        $all_data_arr = array();

        $pdate     = date('Y-m-d');  //--current date
        $menuid    = $_REQUEST['menuid'];
        $reqNo     = $_REQUEST['reqNo'];
        $chequeNo  = $_REQUEST['chequeNo'];
        $amnt      = $_REQUEST['amnt'];
        $orgId     = $_REQUEST['orgId'];
        $prjId     = $_REQUEST['prjId'];
        $subPrjId  = $_REQUEST['subPrjId'];
        $deptmntId = $_REQUEST['deptmntId'];
        $chqTyp    = $_REQUEST['chqTyp'];
        $purposId  = $_REQUEST['purposId'];
        $prtyNmId  = $_REQUEST['prtyNmId'];
        $createdId = $_REQUEST['createdId'];
        $from_dt   = $_REQUEST['from_dt'];
        $to_dt     = $_REQUEST['to_dt'];
        $sts       = $_REQUEST['sts'];
        $searchall = trim($_REQUEST['searchall']);
        $tab_listdata =  $_REQUEST['tab_listdata'];

        //--Request no
        if ($reqNo != ""){
            $wherecon .= "AND x.`reqno`='$reqNo' ";
        }
        //-- Cheque Number
        if ($chequeNo != ""){
            $wherecon .= "AND x.`chqno`='$chequeNo' ";
        } 
        //--Amount 
        if ($amnt != ""){
            $wherecon .= "AND x.`amount`='$amnt' ";
        }
        //--Cheque Type
        // if ($chqTyp != "") {  
        //     if ($chqTyp == '1') {
        //         $filterchque = 'Security Deposit';
        //         $wherecon .= " AND x.`chqtyp` = '$filterchque' ";
        //     } elseif ($chqTyp == '2') {
        //         $filterchque = 'Current Cheque';
        //         $wherecon .= " AND x.`chqtyp` = '$filterchque' ";
        //     } elseif ($chqTyp == '3') {  
        //         $filterchque = 'PDC Cheque';
        //         $wherecon .= " AND x.`chqtyp` = '$filterchque' ";
        //     }
        // }
        if ($chqTyp != "") {  
            $wherecon .= " AND x.`chqtyp` = '$chqTyp' ";
        }

        //--Organisation
        if ($orgId != ""){
            $wherecon .= "AND x.organisation='$orgId' ";
        }
        //--Project 
        if ($prjId != ""){
            $wherecon .= "AND x.prj_id='$prjId' ";
        }
        //--Subproject
        if ($subPrjId != ""){
            $wherecon .= "AND x.subprj_id='$subPrjId' ";
        }
        //--Department 
        if ($deptmntId != ""){
            $wherecon .= "AND x.dprtmnt='$deptmntId' ";
        }
        //--Purpose
        if ($purposId != ""){
            $wherecon .= "AND x.prps_rl_nm = '$purposId' ";
            
        }
        //--Party Name
        if ($prtyNmId != ""){
            $wherecon .= "AND (CASE 
                        WHEN x.prps_typ = '0' THEN x.party_other_nm 
                        ELSE s.supplier_name 
                       END) = '$prtyNmId' ";
        }
        //--craeted by 
        if ($createdId != ""){
            $wherecon .= "AND x.`created_by`='$createdId' ";
        }
        //-status
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.approvestatus IN ('0','2')";
            }else{
                $wherecon .= " AND x.approvestatus='".$sts."'";
            }
              
        }

        if($from_dt !='' && $to_dt !=''){
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND ( (date(x.`created_on`) BETWEEN '".$fdt."' AND '".$tdt."') OR (x.`issuedate` BETWEEN '".$fdt."' AND '".$tdt."') OR (x.`validupto` BETWEEN '".$fdt."' AND '".$tdt."') )";  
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
                    $wherecon .= " AND ( (date(x.created_on) = '" . $searchall1 . "')  OR (x.issuedate = '" . $searchall1 . "') OR (x.validupto = '" . $searchall1 . "') )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                    y.`chquniqnm` LIKE '%$searchall%' OR 
                    c.no_ofchq LIKE '%$searchall%' OR
                    o.organisation LIKE '%$searchall%' OR 
                    x.amount LIKE '%$searchall%' OR 
                    m.fullname LIKE '%$searchall%' OR
                    a.dept_name LIKE '%$searchall%' OR
                    prj.pname LIKE '%$searchall%' OR
                    sp.spname LIKE '%$searchall%' OR
                    (x.approvestatus IN ('0', '2') AND 'Pending' LIKE '%$searchall%') OR 
                    (x.approvestatus = '1' AND 'Approved' LIKE '%$searchall%') OR 
                    (x.approvestatus = '3' AND 'Recheck' LIKE '%$searchall%') OR 
                    (x.approvestatus = '6' AND 'Reject' LIKE '%$searchall%') OR 
                    (x.approvestatus = '4' AND 'Hold' LIKE '%$searchall%') OR
                    (CASE 
                        WHEN x.`prps_typ` = '0' THEN x.`party_other_nm` 
                        ELSE s.`supplier_name` 
                    END) LIKE '%$searchall%' OR
                    (CASE 
                        WHEN x.`prps_rl_nm` = '1' THEN 'SUPPLY'
                        WHEN x.`prps_rl_nm` = '0' THEN 'OTHERS(SPECIFY DETAILS)'
                        WHEN x.`prps_rl_nm` = '2' THEN 'Insurance'
                        WHEN x.`prps_rl_nm` = '3' THEN 'Finance'
                        WHEN x.`prps_rl_nm` = '4' THEN 'New account Opening'
                        WHEN x.`prps_rl_nm` = '5' THEN 'For Unsecured Loan'
                        WHEN x.`prps_rl_nm` = '6' THEN 'DD'
                        WHEN x.`prps_rl_nm` = '7' THEN 'FD'
                        WHEN x.`prps_rl_nm` = '8' THEN 'Vendor'
                        WHEN x.`prps_rl_nm` = '9' THEN 'Transporter'
                        WHEN x.`prps_rl_nm` = '10' THEN 'Employee'
                        ELSE ''
                    END) LIKE '%$searchall%' OR
                    (CASE 
                        WHEN x.`chqtyp` = '1' THEN 'Security Deposit'
                        WHEN x.`chqtyp` = '2' THEN 'Current Cheque'
                        WHEN x.`chqtyp` = '3' THEN 'PDC Cheque'
                        ELSE x.`chqtyp`
                    END) LIKE '%$searchall%'
                )";
            }
        }

        if($tab_listdata =="hold_tab"){
      
            $wherecon1 .=" AND x.`approvestatus` ='4' AND h.`aprvr_stg` ='4' AND h.`aprvr_id`='$sessionid' ";
            $test = "SELECT x.*,x.organisation AS orgId,y.`chquniqnm`,z.`bankname`,a.`dept_name`, m.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno,o.organisation, CASE WHEN x.prps_typ = 0 THEN x.party_other_nm ELSE s.supplier_name  END AS party_name, CASE WHEN x.prj_id != 0 THEN prj.pname ELSE ''  END AS project_name, CASE WHEN x.subprj_id != 0 THEN sp.spname ELSE ''  END AS subproject_name  FROM `chqissueentry` x 
                LEFT JOIN `fin_payment_entry_chq` q ON x.id = q.chqno 
                LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id 
                INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                INNER JOIN `mstr_emp` m ON x.`created_by`=m.`id` 
                INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` 
                LEFT JOIN `prj_organisation` o ON x.`organisation`=o.`id` 
                LEFT JOIN `prj_supplier` s ON x.party_rl_nm = s.id AND s.status = '1' 
                LEFT JOIN `prj_project` prj ON x.`prj_id`=prj.`id` 
                LEFT JOIN `prj_subproject` sp ON x.`subprj_id`=sp.`id`
                LEFT JOIN `chq_issue_aprvl` h ON h.chq_issue_id = x.id 
                WHERE x.`status`='1' $wherecon $wherecon1 ORDER BY x.id DESC";
      
        }else{
            //$wherecon1 .=" AND x.`approvestatus` IN ('0','2') ";

            $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
            $res = mysqli_query($con, $sql);
            $stage_details = mysqli_fetch_object($res);
            $stage_no = $stage_details->stage_no;
            $prllel_id = $stage_details->is_parallel;
            $min_amnt = $stage_details->min_amt;
            $max_amnt = $stage_details->max_amt;
            $totalapprovalstage =  getTotalapprovalstage($con, $menuid,$min_amnt,$max_amnt);

            if ($stage_no == 0) {
            
            if($prllel_id == '1'){
                $stagevalue = $totalapprovalstage - 1;
                $wherecon1 .=" AND x.`approvestatus` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no < '" . $stagevalue . "')";
            }else{
                $wherecon1 .=" AND x.`approvestatus` IN ('0','2') ";
            }

            
            } else {  
                if($prllel_id == '1'){
                    $stagevalue = $stage_no - 1;
                    $stageval = $totalapprovalstage - 1;
                    //$wherecon1 .=" AND x.`approvestatus` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no = '" . $stageval . "')";
                    $wherecon1 .=" AND x.`approvestatus` IN ('0','2') ";
                }else{
                    
                    $wherecon1 .=" AND x.`approvestatus` IN ('0','2') ";
                }       
            }

            $test = "SELECT x.*,x.organisation AS orgId,y.`chquniqnm`,z.`bankname`,a.`dept_name`, m.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno,o.organisation, CASE WHEN x.prps_typ = 0 THEN x.party_other_nm ELSE s.supplier_name  END AS party_name, CASE WHEN x.prj_id != 0 THEN prj.pname ELSE ''  END AS project_name, CASE WHEN x.subprj_id != 0 THEN sp.spname ELSE ''  END AS subproject_name FROM `chqissueentry` x 
                LEFT JOIN `fin_payment_entry_chq` q ON x.id = q.chqno 
                LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id 
                INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                INNER JOIN `mstr_emp` m ON x.`created_by`=m.`id` 
                INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` 
                LEFT JOIN `prj_organisation` o ON x.`organisation`=o.`id` 
                LEFT JOIN `prj_supplier` s ON x.party_rl_nm = s.id AND s.status = '1' 
                LEFT JOIN `prj_project` prj ON x.`prj_id`=prj.`id` 
                LEFT JOIN `prj_subproject` sp ON x.`subprj_id`=sp.`id` 
                WHERE x.`status`='1' $wherecon $wherecon1 ORDER BY x.id DESC";
            
        }

        /*$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
        $mpdf->SetHTMLHeader('
            <div style="text-align: center; font-weight: 600;">
                <h2 colspan="7" align="center">MANAGE ORDER RECEIPT PDF</h2>
            </div>');
        $mpdf->setFooter('{PAGENO}');

        ob_start();*/
        ?>

        <div id="page_print">
           <div id="print_header"></div>
            <div id="print_body">
                <div class="full_page">
                    <h2 align="center">Cheque entry and signing approval List Details </h2>
                    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr>
                                <th class="text-center">Sl. No.</th>
                                <th class="text-center sorting">Cheque Request Number</th>
                                <th class="text-center sorting">Cheque Number</th>
                                <th class="text-center sorting">Amount</th>
                                <th class="text-center sorting">Issue Date</th>
                                <th class="text-center sorting">Cheque Valid Upto Date</th>
                                <th class="text-center sorting">Cheque Type</th>
                                <th class="text-center sorting">Organisation </th>
                                <th class="text-center sorting">Project</th>
                                <th class="text-center sorting">Sub Project </th>
                                <th class="text-center sorting">Department</th>
                                <th class="text-center sorting">Purpose</th>
                                <th class="text-center sorting">Party/Client Name</th>
                                <th class="text-center sorting">Created By</th>
                                <th class="text-center sorting">Created Date</th>
                                <th class="text-center sorting">Cheque Status</th>
                                <!-- <th  class="text-center sorting">Approval Status</th> -->
                                <th class="text-center sorting">Approval Status Details</th>
                                <th class="text-center sorting">Stage Remark</th>
                           
                            </tr>
                        </thead>
                        <tbody>
                            <?php

                            $result = mysqli_query($con, $test);
                            if (!$result) {
                                die('SQL Error: ' . mysqli_error($con));
                            }

                            $i = 1;
                            $total_data = mysqli_num_rows($result);
                            if($total_data > 0){
                                while ($fetch = mysqli_fetch_object($result)) {
                                    $main_id       = $fetch->id;
                                    $chqRequniqnm  = $fetch->chquniqnm;
                                    $no_ofchq      = $fetch->no_ofchq;
                                    $amount        = $fetch->amount;
                                    $orgId         = $fetch->orgId;
                                    $entrydate     = ($fetch->entrydate !='') ? date('d-m-Y',strtotime($fetch->entrydate)) :'';
                                    $issuedate     = ($fetch->issuedate !='0000-00-00') ? date('d-m-Y',strtotime($fetch->issuedate)) :'';
                                    //--cheque type
                                    $chqtyp        = $fetch->chqtyp;
                                    if($chqtyp =='1'){
                                        $chqtypDetail = 'Security Deposit';
                                    }else if($chqtyp =='2'){
                                        $chqtypDetail = 'Current Cheque';
                                    }else if($chqtyp =='3'){
                                        $chqtypDetail = 'PDC Cheque';
                                    }else{
                                        $chqtypDetail = $chqtyp;
                                    }
                                    //--valid upto date
                                    $check_validupto = ($fetch->validupto !='0000-00-00') ? $fetch->validupto : ''; 
                                    $validupto       = ($fetch->validupto !='0000-00-00') ? date('d-m-Y',strtotime($fetch->validupto)) :''; 
                                    
                                    //if(trim($chqtyp) !== '1') {
                                        if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate)) {
                                            $validcolorDtls = "<span style='color:green' data-toggle='tooltip' data-placement='top' title='Cheque Live'>" . htmlspecialchars($validupto) . "</span>";
                                        } else {
                                            $validcolorDtls = "<span style='color:red' data-toggle='tooltip' data-placement='top' title='Cheque Date Expired'>" . htmlspecialchars($validupto) . "</span>";
                                        }
                                    /*} else {
                                        $validcolorDtls = "<span data-toggle='tooltip' data-placement='top' title='Security Deposit Type Cheque'>" . htmlspecialchars($validupto) . "</span>";
                                    }*/
                                    $organisation  = $fetch->organisation;
                                    $project_name  = $fetch->project_name;
                                    $subproject_name= $fetch->subproject_name;
                                    $prj_id        = $fetch->prj_id;
                                    $subprj_id     = $fetch->subprj_id;
                                    $dept_name     = $fetch->dept_name;
                                    //-- purpose 
                                    $prps_rl_nm    = $fetch->prps_rl_nm;
                                    if($prps_rl_nm==0) {
                                        $purpose_dtls = "OTHERS(SPECIFY DETAILS)";
                                    }else if($prps_rl_nm==2){  
                                        $purpose_dtls = "Insurance";
                                    }else if($prps_rl_nm==3){  
                                        $purpose_dtls = "Finance";          
                                    }else if($prps_rl_nm==4){  
                                        $purpose_dtls = "New account Opening";
                                    }else if($prps_rl_nm==5){
                                        $purpose_dtls = "For Unsecured Loan";
                                    }else if($prps_rl_nm==6){
                                        $purpose_dtls = "DD";
                                    }else if($prps_rl_nm==7){
                                        $purpose_dtls = "FD";
                                    }else if($prps_rl_nm==8){
                                        $purpose_dtls = "Vendor";
                                    }else if($prps_rl_nm==9){
                                        $purpose_dtls = "Transporter";
                                    }else if($prps_rl_nm==10){
                                        $purpose_dtls = "Employee";
                                    }else if($prps_rl_nm==1){
                                        $purpose_dtls = "SUPPLY";
                                    }
                                    //--party or client -----
                                    $party_name = $fetch->party_name;
                                    // if($fetch->prps_typ==0){
                                    //     echo $fetch->party_other_nm;
                                    // }else{
                                    //     $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                    //     $res = mysqli_query($con, $sql);
                                    //     $fthsplr = mysqli_fetch_object($res);
                                    //     $suplrnm=$fthsplr->supplier_name;
                                    //     echo $suplrnm;
                                    // }

                                    //--------------------
                                    $createdNam    = $fetch->fullname;
                                    $crdt          = $fetch->created_on;
                                    $created_on    = ($crdt != '') ? date('d-m-Y H:i:s', strtotime($crdt)) : '';
                                    $created_by    = $fetch->created_by;
                                    $approvestatus = $fetch->approvestatus;
                                    $stage_no      = $fetch->stage_no;

                                    $deptid = getdeptid($con, $created_by); //- department id 

                                    //--check cheque expired
                                    if($approvestatus=='1' && $fetch->pay_approval_stat!='2' && $fetch->validupto >= $pdate){ 
                                        $chqStatusDtails = "<span style='color:green'>Live</span>"; 
                                    } 
                                    if( $approvestatus=='1' && $fetch->validupto < $pdate && $fetch->pay_approval_stat!='2'){
                                        $chqStatusDtails = "<span style='color:red'>Expired</span>";
                                    }

                                    //- status with
                                    $main_id_name      = "id";
                                    $histrytable       = "chq_issue_aprvl"; //- history table 
                                    $history_fornid    = "chq_issue_id";
                                    $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
                                    $histry_act_status = 'aprvr_stg'; //= history table where aproval_status status store
                                    $histry_remrk      = "remarks"; //history table 
                                    $stagenocol        = "history_stage_no"; //- history table stage no
                                    
                                    if($approvestatus == '0'){
                                        $stat = 'Request Raised';
                                    }else{
                                        $getdata = mysqli_query($con, "SELECT remarks,aprvr_stg FROM `chq_issue_aprvl` WHERE chq_issue_id='$main_id' ORDER BY id DESC LIMIT 1");
                                        $ftch_histry = mysqli_fetch_object($getdata);
                                        if($ftch_histry->remarks=='' && $ftch_histry->aprvr_stg=='1'){
                                            $stat = 'Approved';
                                            //$stat = $ftch_histry->aprvr_stg;
                                        }else{
                                            $stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                                        }
                                        
                                    }

                                    if ($approvestatus == '0' || $approvestatus == '2') {
                                        $data =  payliststatuswith($con, $menuid, $stage_no, $approvestatus,$prj_id,$subprj_id, $deptid,$amount,$created_by,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status, $main_id_name,$main_id,$stagenocol,$orgId); 
                                    } else {
                                        $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approvestatus, $histry_apvlid);
                                    }

                                    //for status color...  
                                    $st_style = '';

                                    switch ($approvestatus) {
                                        case '0':
                                            $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                                            break;
                                        case '6':
                                            $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                                            break;
                                        case '3':
                                            $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                                            break;
                                        case '1':
                                            $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                                            break;
                                        default:
                                            $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                                    }
                                    //for stage color...  

                                    $stg_cl = '';
                                    switch ($approvestatus) {
                                        case '0':
                                            $stg_cl .= 'color:#cf8e09';
                                            break;
                                        case '6':
                                            $stg_cl .= 'color:#ed063ed6';
                                            break;
                                        case '3':
                                            $stg_cl .= 'color:#a74402';
                                            break;
                                        case '1':
                                            $stg_cl .= 'color:#419f0f';
                                            break;
                                        default:
                                            $stg_cl .= 'color:#696cff';
                                            break;
                                    }
                                    
                                    $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $amount);
                                    
                                    //---get pending ---
                                    $approver_dtls = checkbutton($con, $menuid, $stage_no, $approvestatus, $prj_id, $subprj_id, $deptid, $amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol,$orgId);

                                    $approvers_array = explode(",", $approver_dtls);
                                    if($tab_listdata =="hold_tab"){
                                        $all_data_arr[] = array(
                                            "id" => $main_id,
                                            "chqRequniqnm" => $chqRequniqnm,
                                            "no_ofchq" => $no_ofchq,
                                            "amount" => $amount,
                                            "issuedate" => $issuedate,
                                            "validcolorDtls" => $validcolorDtls,
                                            "chqtypDetail" => $chqtypDetail,
                                            "organisation" => $organisation,
                                            "project_name" => $project_name,
                                            "subproject_name" => $subproject_name,
                                            "dept_name" => $dept_name,
                                            "purpose_dtls" => $purpose_dtls,
                                            "party_name" => $party_name,
                                            "createdNam" => $createdNam,
                                            "created_on" => $created_on,
                                            "status_all" => '<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
                                            "data_all" => '<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                                            "stage_Remark" => '<font color="#057c87">' . $parallel_stageremark . '</font>',
                                         
                                        );
                                        $i++;
                                    }else{
                                        if(in_array($sessionid, $approvers_array)){   
                                            $all_data_arr[] = array(
                                                "id" => $main_id,
                                                "chqRequniqnm" => $chqRequniqnm,
                                                "no_ofchq" => $no_ofchq,
                                                "amount" => $amount,
                                                "issuedate" => $issuedate,
                                                "validcolorDtls" => $validcolorDtls,
                                                "chqtypDetail" => $chqtypDetail,
                                                "organisation" => $organisation,
                                                "project_name" => $project_name,
                                                "subproject_name" => $subproject_name,
                                                "dept_name" => $dept_name,
                                                "purpose_dtls" => $purpose_dtls,
                                                "party_name" => $party_name,
                                                "createdNam" => $createdNam,
                                                "created_on" => $created_on,
                                                "status_all" => '<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
                                                "data_all" => '<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                                                "stage_Remark" => '<font color="#057c87">' . $parallel_stageremark . '</font>',
                                               
                                            );
                                            $i++;
                                        }
                                    }
                                    
                                }
                            }
                            $ke = $sl = 0;
                            if($total_data > 0){
                                foreach ($all_data_arr as $key => $value) {
                                    $sl++; 
                                    ?>
                                    <tr>
                                        <td><?php echo $sl;?></td>
                                        <td><?php echo $value['chqRequniqnm'];?></td>
                                        <td><?php echo $value['no_ofchq'];?></td>
                                        <td><?php echo $value['amount'];?></td>
                                        <td><?php echo $value['issuedate'];?></td>
                                        <td><?php echo $value['validcolorDtls'];?></td>
                                        <td><?php echo $value['chqtypDetail'];?></td>
                                        <td><?php echo $value['organisation'];?></td>
                                        <td><?php echo $value['project_name'];?></td>
                                        <td><?php echo $value['subproject_name'];?></td>
                                        <td><?php echo $value['dept_name'];?></td>
                                        <td><?php echo $value['purpose_dtls'];?></td>
                                        <td><?php echo $value['party_name'];?></td>
                                        <td><?php echo $value['createdNam'];?></td>
                                        <td><?php echo $value['created_on'];?></td>
                                        <td><?php echo $value['status_all'];?></td>
                                        <td><?php echo $value['data_all'];?></td>
                                        <td><?php echo $value['stage_Remark'];?></td> 
                                    </tr>
                                    <?php
                                    $ke++;
                                }
                                if($sl==0){
                                    echo '<tr><td colspan="18" style="color:red;"><center>Record Not Found</center></td></tr>';
                                }
                            }else{
                                echo '<tr><td colspan="18" style="color:red;"><center>Record Not Found</center></td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php
        $content = ob_get_contents();
        ob_end_clean();
        $customCss = '
            table, th, td {
                border: 1px solid black;
                border-collapse: collapse;
            }
            .table td, .table th {
                font-size: 11px;
            }
            .bordn {
                border-bottom: none;
            }
        ';

        $mpdf->WriteHTML($customCss, 1);
        $mpdf->WriteHTML($content, 2);

        //$mpdf->Output('OrderReceipt.pdf', 'I');
        $mpdf->Output('ChequeEntry_Approval_List.pdf', 'D');
    }
?>
