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
    if ($action == "list_dtls"){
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
        $chqNo        = $_REQUEST['chqNo'];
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
            $wherecon .= "AND x.orgnm='$orgId' ";
        }
        //--Bank Name
        if ($bnkId != ""){
            $wherecon .= "AND x.`bankname`='$bnkId' ";
        }
        //-- Account Number
        if ($acuntNo != ""){
            $wherecon .= "AND x.`bank_acno`='$acuntNo' ";
        } 
        //--Cheque Book Number 
        if ($chq_bkNo != ""){
            $wherecon .= "AND x.`chqbk_no`='$chq_bkNo' ";
        }
        //--Cheque Number 
        if ($chqNo != ""){
            $wherecon .= "AND x.`chq_no`='$chqNo' ";
        } 
        //--Total Cheque	
        if ($total_chq != "") {  
            $wherecon .= " AND x.`leaf_no` = '$total_chq' ";
        }
        //--1st Cheque Number
        if ($first_chq != ""){
            $wherecon .= "AND x.chqkno_1st='$first_chq' ";
        }
        //--Last Cheque Number
        if ($lst_chqNo != ""){
            $wherecon .= "AND x.lstchqno='$lst_chqNo' ";
        }
        //--craeted by 
        if ($createdId != ""){
            $wherecon .= "AND x.`createdby`='$createdId' ";
        }
        //-status
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.apvlstatus IN ('0','2')";
            }else{
                $wherecon .= " AND x.apvlstatus='".$sts."'";
            }
              
        }

        if($from_dt !='' && $to_dt !=''){
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND ( (date(x.`create_on`) BETWEEN '".$fdt."' AND '".$tdt."') OR (x.`issudate` BETWEEN '".$fdt."' AND '".$tdt."') )";  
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
                    $wherecon .= " AND ( (date(x.create_on) = '" . $searchall1 . "')  OR (x.issudate = '" . $searchall1 . "') )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                    o.`organisation` LIKE '%$searchall%' OR 
                    a.`bankname` LIKE '%$searchall%' OR
                    b.accnum LIKE '%$searchall%' OR 
                    cbk.`chkbk_no` LIKE '%$searchall%' OR 
                    m.fullname LIKE '%$searchall%' OR
                    cbkN.`no_ofchq` LIKE '%$searchall%' OR
                    x.`leaf_no` LIKE '%$searchall%' OR
                    x.chqkno_1st LIKE '%$searchall%' OR
                    x.lstchqno LIKE '%$searchall%' OR
                    (x.apvlstatus IN ('0', '2') AND 'Pending' LIKE '%$searchall%') OR 
                    (x.apvlstatus = '1' AND 'Approved' LIKE '%$searchall%') OR 
                    (x.apvlstatus = '3' AND 'Recheck' LIKE '%$searchall%') OR 
                    (x.apvlstatus = '6' AND 'Reject' LIKE '%$searchall%') OR 
                    (x.apvlstatus = '4' AND 'Hold' LIKE '%$searchall%') 
                    
                )";
            }
        }
        if($tab_listdata =="hold_tab"){
        
            $wherecon1 .=" AND x.`apvlstatus` ='4' AND x.`aprovalby`='$sessionid' ";
    
        }else{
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
                $wherecon1 .=" AND x.`apvlstatus` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no < '" . $stagevalue . "')";
            }else{
                $wherecon1 .=" AND x.`apvlstatus` IN ('0','2') ";
            }

            
            } else {  
                if($prllel_id == '1'){
                    $stagevalue = $stage_no - 1;
                    $stageval = $totalapprovalstage - 1;
                    // $wherecon1 .=" AND x.`approvestatus` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no = '" . $stageval . "')";
                    $wherecon1 .=" AND x.`apvlstatus` IN ('0','2') ";
                }else{
                    
                    $wherecon1 .=" AND x.`apvlstatus` IN ('0','2') ";
                }       
            }
        }
        ?>

        <div id="page_print">
           <div id="print_header"></div>
            <div id="print_body">
                <div class="full_page">
                    <h2 align="center">Reject Cheque Approval List Details</h2>
                    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr>
                                <th class="text-center">Sl. No.</th>
                                <th class="text-center">Organisation</th>
                                <th class="text-center">Bank Name</th>
                                <th class="text-center">Account Number</th>
                                <th class="text-center">Cheque Book Number</th>
                                <th class="text-center">Issue Date</th>
                                <th class="text-center">Cheque Number</th>
                                <th class="text-center">Total Cheque</th>
                                <th class="text-center">1st Cheque No.</th>
                                <th class="text-center">Last Cheque No.</th>
                                <th class="text-center">Created By</th>
                                <th class="text-center">Created Date</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Approval Status Details</th>
                                <th class="text-center">Stage Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $test = "SELECT x.*,a.`bankname`,m.`fullname` AS createdbyNm, o.`organisation` AS orgName, b.accnum, cbk.`chkbk_no`,cbkN.no_ofchq AS cheque_Number FROM `chq_rejectdtls` x
                            LEFT JOIN `fin_bankname` a ON x.`bankname`=a.`id`
                            LEFT JOIN `mstr_emp` m ON x.`createdby`=m.`id`
                            LEFT JOIN `prj_organisation` o ON x.`orgnm`=o.`id`
                            LEFT JOIN `chq_bkentry` cbk ON x.`chqbk_no`=cbk.`id`
                            LEFT JOIN `chq_bkno_list` cbkN ON x.`chq_no`=cbkN.`id`
                            LEFT JOIN `fin_bank` b ON x.`bank_acno`=b.`id` WHERE x.`status`='1' $wherecon $wherecon1 ORDER BY x.id DESC";
                            $result = mysqli_query($con, $test);
                            if (!$result) {
                                die('SQL Error: ' . mysqli_error($con));
                            }

                            //- status with
                            $main_id_name      = "id";
                            $histrytable       = "chq_rejectdtls_history"; //- history table 
                            $history_fornid    = "chq_reject_id";
                            $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
                            $histry_act_status = 'approval_status'; //= history table where aproval_status status store
                            $histry_remrk      = "remarks"; //history table 
                            $stagenocol        = "history_stage_no"; //- history table stage no

                            $history_action_date= "updated_on"; //- history table create date column name
                            
                            $maintable       = 'chq_rejectdtls';
                            $maintbl_status  = 'apvlstatus'; //--main table where aproval_status status store
                            $maintbl_stage   = 'stage_no';   //--main table where stage_no store
                            $group_id_nm     = "group_id";  //- history table column name

                            $i = 1;
                            $total_data = mysqli_num_rows($result);
                            if($total_data > 0){
                                while ($fetch = mysqli_fetch_object($result)) {
                                    $main_id       = $fetch->id;
                                    $orgId         = $fetch->orgnm;
                                    $orgName       = $fetch->orgName;
                                    $bankname      = $fetch->bankname;
                                    $accNum        = $fetch->accnum;
                                    $chqbk_no      = $fetch->chkbk_no;
                                    $cheque_Number = $fetch->cheque_Number;
                                    $totl_chqNo    = $fetch->leaf_no;
                                    $chqkno_1st    = $fetch->chqkno_1st;
                                    $lstchqno      = $fetch->lstchqno;
                                    $issudate      = ($fetch->issudate !='') ? date('d-m-Y',strtotime($fetch->issudate)) :'';
                                    
                                    $create_on     = ($fetch->create_on != '') ? date('d-m-Y H:i:s', strtotime($fetch->create_on)) : '';
                                    $createdbyNm1  = $fetch->createdbyNm;
                                    $createdby     = $fetch->createdby;
                                    $apvlstatus    = $fetch->apvlstatus;
                                    $stage_no      = $fetch->stage_no;
                                    $createdbyNm   = getAllemployeedetails($con, $createdby);
                                    
                                    $prj_id        = '';
                                    $subprj_id     = '';
                                    $reqamount     = '';
                                    $deptid        = getdeptid($con, $createdby); //- department id 

                                    $where       = "$history_fornid = '$main_id' ORDER BY id DESC LIMIT 1";
                                    $group_id    = getDbResult($con, $group_id_nm, $histrytable, $where);
                                    
                                    if($apvlstatus == '0'){
                                        $stat = 'Request Raised';
                                    }else{
                                        $getdata = mysqli_query($con, "SELECT remarks,approval_status FROM `chq_rejectdtls_history` WHERE `chq_reject_id`='$main_id' ORDER BY id DESC LIMIT 1");
                                        if($getdata->num_rows == 0){
                                            $stat = 'Approved';
                                        }else{
                                            $stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                                        }
                                        
                                    }

                                    if ($apvlstatus == '0' || $apvlstatus == '2') {
                                        $data =  payliststatuswith($con, $menuid, $stage_no, $apvlstatus,$prj_id,$subprj_id, $deptid,$reqamount,$createdby,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status, $main_id_name,$main_id,$stagenocol,$orgId,$group_id_nm,$group_id,$maintable,$maintbl_status,$maintbl_stage); 
                                    } else {
                                        $getdata = mysqli_query($con, "SELECT remarks,approval_status FROM `chq_rejectdtls_history` WHERE `chq_reject_id`='$main_id' ORDER BY id DESC LIMIT 1");
                                        if($getdata->num_rows == 0){
                                            $getapvl = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->aprovalby'");
                                            $ftch_apvl = mysqli_fetch_object($getapvl);
                                            $data = ' Approved by ' . $ftch_apvl->fullname;
                                        }else{
                                            $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $apvlstatus, $histry_apvlid,$histry_act_status);
                                        }
                                        
                                    }

                                    //for status color...  
                                    $st_style = '';

                                    switch ($apvlstatus) {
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
                                    switch ($apvlstatus) {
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
                                    $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $reqamount);
                                    
                                    //---get pending ---
                                    $approver_dtls = checkbutton($con, $menuid, $stage_no, $apvlstatus, $prj_id, $subprj_id, $deptid, $reqamount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $createdby, $stagenocol,$orgId,$group_id_nm,$group_id);

                                    $approvers_array = explode(",", $approver_dtls);

                                    if($tab_listdata =="hold_tab"){
                                        $all_data_arr[] = array(
                                            "id" => $main_id,
                                            'org_name' => $orgName,
                                            'bank_name' => $bankname,
                                            'account_no' => $accNum,
                                            'cheque_book_no' => $chqbk_no,
                                            'issue_date' => $issudate,
                                            'cheque_number' => $cheque_Number,
                                            'total_cheque_no' => $totl_chqNo,
                                            'first_cheque_no' => $chqkno_1st,
                                            'last_cheque_no' => $lstchqno,
                                            'created_by' => $createdbyNm,
                                            'created_on' => $create_on,
                                            "status_all" => '<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
                                            "data_all" => '<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                                            "stage_Remark" => '<font color="#057c87">' . $parallel_stageremark . '</font>',
                                            "action_html_all" => $view_html,
                                        );
                                        $i++;
                                    }else{
                                        if(in_array($sessionid, $approvers_array)){   
                                            $all_data_arr[] = array(
                                                "id" => $main_id,
                                                'org_name' => $orgName,
                                                'bank_name' => $bankname,
                                                'account_no' => $accNum,
                                                'cheque_book_no' => $chqbk_no,
                                                'issue_date' => $issudate,
                                                'cheque_number' => $cheque_Number,
                                                'total_cheque_no' => $totl_chqNo,
                                                'first_cheque_no' => $chqkno_1st,
                                                'last_cheque_no' => $lstchqno,
                                                'created_by' => $createdbyNm,
                                                'created_on' => $create_on,
                                                "status_all" => '<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
                                                "data_all" => '<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                                                "stage_Remark" => '<font color="#057c87">' . $parallel_stageremark . '</font>',
                                                "action_html_all" => $view_html,
                                            );
                                            $i++;
                                        }
                                    }
                                }
                            }
                            $sl = 0;
    
                            if($total_data > 0){
                                foreach ($all_data_arr as $key => $value) {
                                    $sl++;  
                                    
                                    echo '
                                    <tr>
                                        <td>' . $sl . '</td>
                                        <td>' . $value['org_name'] . '</td>
                                        <td>' . $value['bank_name'] . '</td>
                                        <td>' . $value['account_no'] . '</td>
                                        <td>' . $value['cheque_book_no'] . '</td>
                                        <td>' . $value['issue_date'] . '</td>
                                        <td>' . $value['cheque_number'] . '</td>
                                        <td>' . $value['total_cheque_no'] . '</td>
                                        <td>' . $value['first_cheque_no'] . '</td>
                                        <td>' . $value['last_cheque_no'] . '</td>
                                        <td>' . $value['created_by'] . '</td>
                                        <td>' . $value['created_on'] . '</td>
                                        <td>' . $value['status_all'] . '</td>
                                        <td>' . $value['data_all'] . '</td>
                                        <td>' . $value['stage_Remark'] . '</td>
                                        <td>' . $value['action_html_all'] . '</td>
                                    </tr>';
                                
                                }
                                if($sl==0){
                                    echo '<tr><td colspan="16" style="color:red;"><center>Record Not Found</center></td></tr>';
                                }
                            }else{
                                echo '<tr><td colspan="15" style="color:red;"><center>Record Not Found</center></td></tr>';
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
            th {
                background-color: #bce8f1;
            }
        ';

        $mpdf->WriteHTML($customCss, 1);
        $mpdf->WriteHTML($content, 2);

        $mpdf->Output('Reject_Cheque_Approval_List.pdf', 'D');
       
    }
?>
