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
    if ($action == "user_list_dtls" ){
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
        if($tab_listdata =="hold_tab"){
        
            $wherecon1 .=" AND x.`apvl_status` ='4' AND x.`aprovl_by`='$sessionid' ";
    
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
                $wherecon1 .=" AND x.`apvl_status` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no < '" . $stagevalue . "')";
            }else{
                $wherecon1 .=" AND x.`apvl_status` IN ('0','2') ";
            }

            
            } else {  
                if($prllel_id == '1'){
                    $stagevalue = $stage_no - 1;
                    $stageval = $totalapprovalstage - 1;
                    // $wherecon1 .=" AND x.`approvestatus` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no = '" . $stageval . "')";
                    $wherecon1 .=" AND x.`apvl_status` IN ('0','2') ";
                }else{
                    
                    $wherecon1 .=" AND x.`apvl_status` IN ('0','2') ";
                }       
            }
        }
        ?>

        <div id="page_print">
           <div id="print_header"></div>
            <div id="print_body">
                <div class="full_page">
                    <h2 align="center">Cheque Book Entry Approval List Details</h2>
                    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr>
                                <th class="text-center">Sl. No.</th>
                                <th class="text-center">Organisation</th>
                                <th class="text-center">Bank Name</th>
                                <th class="text-center">Account Number</th>
                                <th class="text-center">Cheque Book Number</th>
                                <th class="text-center">Issue  Date</th>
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
                            $test = "SELECT x.*,a.`bankname`,m.`fullname` AS createdbyNm, o.`organisation` AS orgNm, b.accnum FROM `chq_bkentry` x
                                        LEFT JOIN `fin_bankname` a ON x.`banknm`=a.`id`
                                        LEFT JOIN `mstr_emp` m ON x.`createdby`=m.`id`
                                        LEFT JOIN prj_organisation o ON x.`orgs`=o.`id`
                                        LEFT JOIN `fin_bank` b ON x.`bankacno`=b.`id` WHERE x.`status`='1' $wherecon $wherecon1 ORDER BY x.id DESC";
                            $result = mysqli_query($con, $test);
                            if (!$result) {
                                die('SQL Error: ' . mysqli_error($con));
                            }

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

                            $i = 1;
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

                                    //for status color...  
                                    $st_style = '';

                                    switch ($apvl_status) {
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
                                    switch ($apvl_status) {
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
                                    $approver_dtls = checkbutton($con, $menuid, $stage_no, $apvl_status, $prj_id, $subprj_id, $deptid, $reqamount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $createdby, $stagenocol,$orgId,$group_id_nm,$group_id);

                                    $approvers_array = explode(",", $approver_dtls);
                                    if($tab_listdata =="hold_tab"){
                                        $all_data_arr[] = array(
                                            "id" => $main_id,
                                            'orgNm' => $orgNm,
                                            'bankname' => $bankname,
                                            'accNum' => $accNum,
                                            'chqbk_no' => $chqbk_no,
                                            'issudt' => $issudt,
                                            'totl_chqNo' => $totl_chqNo,
                                            'fst_chqkno' => $fst_chqkno,
                                            'lst_chkbkno' => $lst_chkbkno,
                                            'createdbyNm' => $createdbyNm,
                                            'created_on' => $created_on,
                                            "status_all" => '<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
                                            "data_all" => '<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                                            "stage_Remark" => '<font color="#057c87">' . $parallel_stageremark . '</font>',
                                        );
                                        $i++;
                                    }else{
                                        if(in_array($sessionid, $approvers_array)){   
                                            $all_data_arr[] = array(
                                                "id" => $main_id,
                                                'orgNm' => $orgNm,
                                                'bankname' => $bankname,
                                                'accNum' => $accNum,
                                                'chqbk_no' => $chqbk_no,
                                                'issudt' => $issudt,
                                                'totl_chqNo' => $totl_chqNo,
                                                'fst_chqkno' => $fst_chqkno,
                                                'lst_chkbkno' => $lst_chkbkno,
                                                'createdbyNm' => $createdbyNm,
                                                'created_on' => $created_on,
                                                "status_all" => '<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
                                                "data_all" => '<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                                                "stage_Remark" => '<font color="#057c87">' . $parallel_stageremark . '</font>',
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
                                        <td>' . $value['orgNm'] . '</td>
                                        <td>' . $value['bankname'] . '</td>
                                        <td>' . $value['accNum'] . '</td>
                                        <td>' . $value['chqbk_no'] . '</td>
                                        <td>' . $value['issudt'] . '</td>
                                        <td>' . $value['totl_chqNo'] . '</td>
                                        <td>' . $value['fst_chqkno'] . '</td>
                                        <td>' . $value['lst_chkbkno'] . '</td>
                                        <td>' . $value['createdbyNm'] . '</td>
                                        <td>' . $value['created_on'] . '</td>
                                        <td>' . $value['status_all'] . '</td>
                                        <td>' . $value['data_all'] . '</td>
                                        <td>' . $value['stage_Remark'] . '</td>
                                    </tr>';
                                   
                                }
                                if($sl==0){
                                    echo '<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
                                }
                            }else{
                                echo '<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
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
        $mpdf->Output('Cheque_BookEntry_Approval_List.pdf', 'D');
       
        
    }
?>
