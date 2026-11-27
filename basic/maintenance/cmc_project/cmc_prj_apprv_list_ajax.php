<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../approvalmatrixfunction.php');

   $action = $_REQUEST['action'];
    if ($action == "cmc_apprv") {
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

        $sessionid = $_SESSION['ERP_SESS_ID'];
        $output = "";
        $output1 = "";
        $wherecon = "";
        $wherecon1 = "";
        $all_data_arr = array();

        $menuid = $_POST['menuid'];
        $org = $_POST['org'];
        $prj = $_POST['prj'];
        $sprj = $_POST['sprj'];
        $state = $_POST['state'];
        $createby = $_POST['createby'];
        $from_dt = $_POST['from_dt'];
        $to_dt = $_POST['to_dt'];
        $sts = $_POST['sts'];
        $searchall = trim($_POST['searchall']);
        $tab_listdata =  $_POST['tab_listdata'];

        if ($org != "") {
            $wherecon .= "AND x.organisation='$org' ";
        }
        if ($prj != "") {
            $wherecon .= "AND x.project_id='$prj' ";
        }
        if ($sprj != "") {
            $wherecon .= "AND x.subprj_id='$sprj' ";
        }
        if ($state != "") {
            $wherecon .= "AND x.sid='$state' ";
        }
        
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.apval_status IN ('0','2')";
            }else{
                $wherecon .= " AND x.apval_status='".$sts."'";
            }       
        }
        if ($createby != "") {
            $wherecon .= "AND x.create_by='$createby' ";
        }

        if ($from_dt != '' && $to_dt != '') {
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND date(x.`present_date`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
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
                    $wherecon .= " AND (
                                    date(x.present_date) = '" . $searchall1 . "' 
                                    OR date(x.start_date) = '" . $searchall1 . "'
                                )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                        o.organisation LIKE '%$searchall%' OR
                        p.pname LIKE '%$searchall%' OR
                        sp.spname LIKE '%$searchall%' OR
                        ps.sname LIKE '%$searchall%' OR 
                        m.fullname LIKE '%$searchall%'   
                    )";
            }
        }

        if ($tab_listdata == "hold_tab") {
            $wherecon1 .= "AND x.approval_by = '$sessionid' AND x.apval_status = '4'";
        } else {
            $sql = "SELECT s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s RIGHT JOIN module_approval_matrix_details m on s.id = m.parent_id INNER JOIN module_approval_employee_details d on d.parent_id = m.id WHERE s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
            $res = mysqli_query($con, $sql);
            $stage_details = mysqli_fetch_object($res);
            $stage_no = $stage_details->stage_no;
            $prllel_id = $stage_details->is_parallel;
            $min_amnt = $stage_details->min_amt;
            $max_amnt = $stage_details->max_amt;
            $totalapprovalstage =  getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);

            if ($stage_no == 0) {

                if ($prllel_id == '1') {
                    $stagevalue = $totalapprovalstage - 1;
                    $wherecon1 .= " AND x.`apval_status` IN ('0','2') AND (x.apval_stage = '" . $stagevalue . "' OR x.apval_stage < '" . $stagevalue . "')";
                } else {
                    $wherecon1 .= " AND x.`apval_status` IN ('0','2') ";
                }
            } else {
                if ($prllel_id == '1') {
                    $stagevalue = $stage_no - 1;
                    $stageval = $totalapprovalstage - 1;
                    $wherecon1 .= " AND x.`apval_status` IN ('0','2') ";
                } else {
                    $wherecon1 .= " AND x.`apval_status` IN ('0','2') ";
                }
            }
        }
        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.`id` desc";
        } else {
            $order_by = " ORDER BY " . $col . ' ' . $ord;
        }

        $test = "SELECT x.id,x.organisation,x.project_id,x.subprj_id,x.sid,SUM(y.qty) AS total_qty,x.start_date,x.present_date,x.create_by,x.approval_by,x.apval_status,x.apval_stage,p.pname,sp.spname,o.organisation AS org_nm,ps.sname FROM main_cmc_prj x LEFT JOIN main_prj_add y ON y.cmprj_id = x.id  LEFT JOIN prj_organisation o ON o.id = x.organisation LEFT JOIN prj_project p ON p.id = x.project_id LEFT JOIN prj_subproject sp ON sp.id = x.subprj_id LEFT JOIN prj_state ps ON ps.id = x.sid  LEFT JOIN mstr_emp m ON x.create_by = m.id WHERE x.status = '1' AND m.status = '1' $wherecon1 $wherecon GROUP BY x.id $order_by";

        $result = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result);
 
        if ($total_data > 0) {
           $i = $start + 1;
            while($fetch = mysqli_fetch_object($result)){
                $main_id = $fetch->id;
                $orgn_id = $fetch->organisation;
                $proj_id = $fetch->project_id;
                $sproj_id = $fetch->subprj_id;
                $org_nm = $fetch->org_nm;
                $prj_nm = $fetch->pname;
                $sprj_nm = $fetch->spname;
                $state_nm = $fetch->sname;
                $qty = $fetch->total_qty;
                $created_by = $fetch->create_by;
                $created_bynm = getAllemployeedetails($con, $created_by);
                $created_on = date('d-m-Y H:i:s ', strtotime($fetch->present_date));
                $start_dt = date('d-m-Y ', strtotime($fetch->start_date));
                $approved_by = $fetch->approval_by;
                $approve_status = $fetch->apval_status;
                $stage_no = $fetch->apval_stage;
                $view_html = '<a href="view_cmc_prj.php?id='.$main_id.'&page_name=approval"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

                $histrytable = "main_cmc_approval"; //- history table 
                $history_fornid = "prjm_id";
                $histry_apvlid = "approve_by"; //= history table approve_status by id
                $histry_act_status = 'status'; //= history table where approve_status status store
                $histry_remrk = "remarks"; //history table 
                $stagenocol = "stage_no"; //- history table stage no
                $request_amount = "";
                $main_id_name = 'id';
                $group_id_name = "group_id";
                $maintable = "main_cmc_prj";
                $maintable_status = "apval_status";
                $maintable_stage = "apval_stage";

                $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
                $group_id = getDbResult($con, 'group_id', $histrytable, $where);

                $deptid = getdeptid($con, $created_by);
                if ($approve_status == '0' || $approve_status == '2') {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $proj_id,$sproj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol,$orgn_id,$group_id_name,$group_id, $maintable, $maintable_status, $maintable_stage);
                    
                } else {
                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                    
                }

                if ($approve_status == '0') {
                    $stat = 'Request Raised';
                } else {
                    $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                }
                $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $request_amount);
                

                //for status color...  
                $st_style = '';

                switch ($approve_status) {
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
                switch ($approve_status) {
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

                //--get pending count 
                $approver_dtls = getapprover($con, $menuid, $stage_no, $approve_status, $proj_id, $sproj_id, $deptid, $request_amount, $created_by , $histrytable, $history_fornid, $main_id, $histry_act_status, $stagenocol,$histry_apvlid,$orgn_id,$group_id_name,$group_id);
                $approvers_array = explode(",", $approver_dtls);

                if ( $tab_listdata == "hold_tab") {
                 $all_data_arr[] = array(
                    "org_nm" => $org_nm,
                    "pname" => $prj_nm,
                    "spname" => $sprj_nm,
                    "sname" => $state_nm,
                    "qty" => $qty,
                    "start_date" => $start_dt,
                    "create_by" => $created_bynm,
                    "present_date" => $created_on,
                    "status_all" => '<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
                    "data_all" => '<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                    "remark" => '<span style="color:#54b0d5;"><i>' . $parallel_stageremark . '</i></span>',
                    "action_html_all" => $view_html,
                );
                $i++;
            
                }else{
                   
                    if (in_array($sessionid, $approvers_array)) {
                        $all_data_arr[]= array(  
                            "org_nm" => $org_nm,
                            "pname" => $prj_nm,
                            "spname" => $sprj_nm,
                            "sname" => $state_nm,
                            "qty" => $qty,
                            "start_date" => $start_dt,
                            "create_by" => $created_bynm,
                            "present_date" => $created_on,
                            "status_all" => '<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
                            "data_all" => '<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                            "remark" => '<span style="color:#54b0d5;"><i>' . $parallel_stageremark . '</i></span>',
                            "action_html_all" => $view_html,
                        );
                        $i++;
                    }
                }
            }
        }
        $ke = $sl = 0;
        $end = $limit * $page;
        if ($total_data > 0) {
            foreach ($all_data_arr as $key => $value) {
                $sl++;
                if ($ke >= $start && $ke < $end) {
                    $output .= '
                    <tr>
                        <td>' . $sl . '</td>                      
                        <td>' . $value['org_nm'] . '</td>
                        <td>' . $value['pname'] . '</td>
                        <td>' . $value['spname'] . '</td>
                        <td>' . $value['sname'] . '</td>
                        <td>' . $value['qty'] . '</td>
                        <td>' . $value['start_date'] . '</td>
                        <td>' . $value['create_by'] . '</td>
                        <td>' . $value['present_date'] . '</td>
                        <td>' . $value['status_all'] . '</td>
                        <td>' . $value['data_all'] . '</td>
                        <td>' . $value['remark'] . '</td>
                        <td>' . $value['action_html_all'] . '</td>
                    </tr>';
                }
                $ke++;
            }
            if ($sl == 0) {
                $output .= '<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
            }
        }else {
            $output .= '<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
        //$end = $limit * $page;
        $string = "Showing " . $start . " to " . $end . " of " . $sl . " entries";

        $output1 .= '
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
            <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                <div class="pagination-container">
                    <nav>
                        <ul class="pagination">';

            $total_links = ceil($sl / $limit);
            $previous_link = '';
            $next_link = '';
            $page_link = '';
            if ($total_links > 4) {
                if ($page < 5) {
                    for ($count = 1; $count <= 5; $count++) {
                        $page_array[] = $count;
                    }
                    $page_array[] = '...';
                    $page_array[] = $total_links;
                } else {
                    $end_limit = $total_links - 5;
                    if ($page > $end_limit) {
                        $page_array[] = 1;
                        $page_array[] = '...';
                        for ($count = $end_limit; $count <= $total_links; $count++) {
                            $page_array[] = $count;
                        }
                    } else {
                        $page_array[] = 1;
                        $page_array[] = '...';
                        for ($count = $page - 1; $count <= $page + 1; $count++) {
                            $page_array[] = $count;
                        }
                        $page_array[] = '...';
                        $page_array[] = $total_links;
                    }
                }
            } else {
                for ($count = 1; $count <= $total_links; $count++) {
                    $page_array[] = $count;
                }
            }

            for ($count = 0; $count < count($page_array); $count++) {
                if ($page == $page_array[$count]) {
                    $page_link .= '
                                    <li class="page-item active">
                                    <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
                                    </li>';

                    $previous_id = $page_array[$count] - 1;
                    if ($previous_id > 0) {
                        $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
                    } else {
                        $previous_link = '
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#">Previous</a>
                                        </li>
                                    ';
                    }
                    $next_id = $page_array[$count] + 1;
                    if ($next_id > $total_links) {
                        $next_link = '
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#">Next</a>
                                        </li>';
                    } else {
                        $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
                    }
                } else {
                    if ($page_array[$count] == '...') {
                        $page_link .= '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">...</a>
                                    </li>';
                    } else {
                        $page_link .= '
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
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
            $response["tbl"] = $output;
            $response["pgHtml"] = $output1;
            echo json_encode($response);
    }
?>