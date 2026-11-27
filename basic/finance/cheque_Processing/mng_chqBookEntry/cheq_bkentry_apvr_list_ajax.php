<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    //echo mysqli_error($con);
    $action = $_REQUEST['action'];

    if ($action == "user_list_dtls" ) {
        $limit = $_POST['limit'];
        $page = 1;
        if ($_POST['page']) {
            if ($_POST['page'] > 1) {
                $start = (($_POST['page'] - 1) * $limit);
                $page = $_POST['page'];
            } else {
                $start = 0;
            }
        } else if (isset($_SESSION['pgNum'])) {
            if ($_POST['start'] == 0) {
                $start = 0;
            } else {
                $start = (($_SESSION['pgNum'] - 1) * $limit);
                $page = $_SESSION['pgNum'];
            }
        } else {
            $start = 0;
        }

        $response = array();

        $_SESSION['maxRow'] = $limit;
        $_SESSION['pgNum'] = $page;
        
        $sessionid    = $_SESSION['ERP_SESS_ID'];
        $output       = "";
        $output1      = "";
        $wherecon     = "";
        $wherecon1    = "";
        $edit_html    = '';
        $all_data_arr = array();
        
        $menuid       = $_POST['menuid'];
        $orgId        = $_POST['orgId'];
        $bnkId        = $_POST['bnkId'];
        $acuntNo      = $_POST['acuntNo'];
        $chq_bkNo     = $_POST['chq_bkNo'];
        $total_chq    = $_POST['total_chq'];
        $first_chq    = $_POST['first_chq'];
        $lst_chqNo    = $_POST['lst_chqNo'];
        $createdId    = $_POST['createdId'];
        $from_dt      = $_POST['from_dt'];
        $to_dt        = $_POST['to_dt'];
        $sts          = $_POST['sts'];
        $searchall    = trim($_POST['searchall']);
        $tab_listdata =  $_POST['tab_listdata'];
        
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
       
        $col = $_POST['col'];
        $ord = $_POST['ord'];

        /*if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.`id` desc";
        } else {
            $order_by = " ORDER BY " . $col .' '. $ord;
        }*/
        
        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.id DESC";
        } else {
            if ($col == "no_of_leaf") {
                $order_by = "ORDER BY CAST(x.no_of_leaf AS UNSIGNED) $ord";
            }elseif ($col == "fst_chqkno") {
                //$order_by = "ORDER BY CAST(x.fst_chqkno AS UNSIGNED) $ord";
                $order_by = "ORDER BY CAST(TRIM(LEADING '0' FROM x.fst_chqkno) AS UNSIGNED) $ord";
            }elseif ($col == "lst_chkbkno") {
                $order_by = "ORDER BY CAST(x.lst_chkbkno AS UNSIGNED) $ord";
                
            }elseif ($col == "accnum") {
                $order_by = "ORDER BY CAST(b.accnum AS DECIMAL(20,0)) $ord";
                
            }elseif ($col == "cheque_bookNo") {
                $order_by = "ORDER BY CAST(x.chkbk_no AS UNSIGNED) $ord";
                
            }else if($col == "statusData"){
                $order_by = "ORDER BY CASE x.apvl_status WHEN '1' THEN 1 WHEN '4' THEN 2 WHEN '3' THEN 4 WHEN '6' THEN 5 ELSE 3 END $ord";
            }else if($col == "statusData_Dtls"){
                $order_by = "ORDER BY CASE x.apvl_status WHEN '1' THEN 1 WHEN '4' THEN 2 WHEN '3' THEN 4 WHEN '6' THEN 5 ELSE 3 END $ord";
            }else {
                $order_by = "ORDER BY $col $ord";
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

        $test = "SELECT x.*,a.`bankname`,m.`fullname` AS createdbyNm, o.`organisation` AS orgNm, b.accnum FROM `chq_bkentry` x
        LEFT JOIN `fin_bankname` a ON x.`banknm`=a.`id`
        LEFT JOIN `mstr_emp` m ON x.`createdby`=m.`id`
        LEFT JOIN prj_organisation o ON x.`orgs`=o.`id`
        LEFT JOIN `fin_bank` b ON x.`bankacno`=b.`id` WHERE x.`status`='1' $wherecon $wherecon1 $order_by";
       
        //$filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        //$result = mysqli_query($con, $filter_query);
        if ($total_data > 0) {
            $i = $start + 1;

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

            while ($fetch = mysqli_fetch_object($result1)) {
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
                $createdbyNm   = getAllemployeedetails($con, $createdby);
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
                
                
                $view_html = '<a href="view_cheque_BookEntry_apvr.php?id='.$main_id.' "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
                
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
                        "action_html_all" => $view_html,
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
                            "action_html_all" => $view_html,
                        );
                        $i++;
                    }
                }
            }
        }
        $ke = $sl = 0;
        $end = $limit * $page;
        if($total_data > 0){
            foreach ($all_data_arr as $key => $value) {
                $sl++;  
                if($ke>=$start && $ke<$end){
                    $output .='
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
                        <td>' . $value['action_html_all'] . '</td>
                    </tr>';
                }
                $ke++;
            }
            if($sl==0){
                $output .='<tr><td colspan="15" style="color:red;"><center>Record Not Found</center></td></tr>';
            }
        }else{
            $output .='<tr><td colspan="15" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
        
        //echo $table_data;
        //echo $count_num ;
    
        //$end = $limit * $page;
        $string = "Showing ". $start ." to ". $end ." of ". $sl ." entries";
    
        $output1 .= '
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
            <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                <div class="pagination-container">
                    <nav>
                        <ul class="pagination">';
            
                            $total_links = ceil($sl/$limit);
                            $previous_link = '';
                            $next_link = '';
                            $page_link = '';
                            $page_array = array();
                            //echo $total_links;
            
                            if($total_links > 4)
                            {
                                if($page < 5)
                                {
                                    for($count = 1; $count <= 5; $count++)
                                    {
                                          $page_array[] = $count;
                                    }
                                    $page_array[] = '...';
                                    $page_array[] = $total_links;
                                }
                                else
                                {
                                    $end_limit = $total_links - 5;
                                    if($page > $end_limit)
                                    {
                                        $page_array[] = 1;
                                        $page_array[] = '...';
                                        for($count = $end_limit; $count <= $total_links; $count++)
                                        {
                                            $page_array[] = $count;
                                        }
                                    }else{
                                        $page_array[] = 1;
                                        $page_array[] = '...';
                                        for($count = $page - 1; $count <= $page + 1; $count++)
                                        {
                                            $page_array[] = $count;
                                        }
                                        $page_array[] = '...';
                                        $page_array[] = $total_links;
                                    }
                                }
                            }else{  
                                for($count = 1; $count <= $total_links; $count++)
                                {
                                  $page_array[] = $count;
                                }
                            }
                
                            for($count = 0; $count < count($page_array); $count++)
                            { 
                                if($page == $page_array[$count])
                                {
                                    $page_link .= '
                                    <li class="page-item active">
                                      <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
                                    </li>';
                
                                    $previous_id = $page_array[$count] - 1;
                                    if($previous_id > 0)
                                    {
                                        $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
                                    }else{
                                        $previous_link = '
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#">Previous</a>
                                        </li>
                                      ';
                                    }
                                    $next_id = $page_array[$count] + 1;
                                    if($next_id >= $total_links)
                                    {
                                        $next_link = '
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#">Next</a>
                                        </li>';
                                    }
                                    else
                                    {
                                        $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
                                    }
                                }else{
                                  if($page_array[$count] == '...')
                                  {
                                    $page_link .= '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">...</a>
                                    </li>';
                                  }
                                  else
                                  {
                                    $page_link .= '
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>';
                                  }
                                }  
                            }
                
                            $output1 .= $previous_link . $page_link . $next_link;
                            $output1 .= '
                        </ul>
                    </nav>
                </div>
            </div>
        </div>';
    
        //$response["tbl"] = $d;
        //$response["tbl"] = $query ;
        $response["tbl"] = $output;
        $response["pgHtml"] = $output1;
        echo json_encode($response);
    }
?>
