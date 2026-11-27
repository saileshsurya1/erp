<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../approvalmatrixfunction.php');

    $action = $_REQUEST['action'];
    if ($action == "sbms_all") {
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
        $req_id = $_POST['req'];
        $org_id = $_POST['org'];
        $prj_id = $_POST['project'];
        $sprj_id = $_POST['subproject'];
        $createby = $_POST['createby'];
        $from_dt = $_POST['from_dt'];
        $to_dt = $_POST['to_dt'];
        $sts = $_POST['sts'];
        $searchall = trim($_POST['searchall']);
        $tab_listdata =  $_POST['tab_listdata'];

        if($req_id !=""){
            $wherecon .= "AND x.id='$req_id'";
        }
        if ($org_id != "") {
            $wherecon .= "AND x.org_id='$org_id' ";
        }
        if ($prj_id != "") {
            $wherecon .= "AND x.project_id='$prj_id' ";
        }
        if ($sprj_id != "") {
            $wherecon .= "AND x.sproject_id='$sprj_id' ";
        }
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.sec_stage_approve IN ('0','2')";
            }else{
                $wherecon .= " AND x.sec_stage_approve='".$sts."'";
            }       
        }
        if ($createby != "") {
            $wherecon .= "AND x.created_by='$createby' ";
        }

        if ($from_dt != '' && $to_dt != '') {
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND date(x.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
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
                                    date(x.created_on) = '" . $searchall1 . "' 
                                )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                        p.pname LIKE '%$searchall%' OR 
                        sp.spname LIKE '%$searchall%' OR 
                        o.organisation LIKE '%$searchall%' OR
                        x.req_no LIKE '%$searchall%' OR
                        m.fullname LIKE '%$searchall%' 
                           
                    )";
            }
        }

        //-status
        if ($tab_listdata == "approval_tab") {
            $wherecon1 .= " AND x.sub_sec_stage_approve = '1'";
        } else if ($tab_listdata == "pending_tab") {
            $wherecon1 .= " AND x.sub_sec_stage_approve IN ('0','2')";
        } else if ($tab_listdata == "recheck_tab") {
            $wherecon1 .= " AND x.sub_sec_stage_approve = '3'";
        } else if ($tab_listdata == "reject_tab") {
            $wherecon1 .= " AND x.sub_sec_stage_approve = '6'";
        } else if ($tab_listdata == "hold_tab") {
            $wherecon1 .= " AND x.sub_sec_stage_approve = '4'";
        } else {
            $wherecon1 .= "";
        }
        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.`id` desc";
        } else {
            $order_by = " ORDER BY " . $col . ' ' . $ord;
        }

        $test = "SELECT x.*,p.pname,sp.spname,o.organisation FROM prj_manpower_tow x LEFT JOIN prj_project p ON p.id = x.project_id LEFT JOIN prj_subproject sp ON sp.id = x.sproject_id LEFT JOIN prj_organisation o ON o.id = x.org_id LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE p.`ptype` IN ('EPC', 'Corporate', 'RESCO','Powerplant') AND x.status = '1' AND x.sec_stage_approve='1' $wherecon1 $wherecon $order_by"; 

        

        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);
 
        if ($total_data > 0) {
           $i = $start + 1;
            while($fetch = mysqli_fetch_object($result)){
                $main_id = $fetch->id;
                $req_no = $fetch->req_no;
                $org_nm = $fetch->organisation;
                $prj_nm = $fetch->pname;
                $sprj_nm = $fetch->spname;
                $org_id = $fetch->org_id;
                $prj_id = $fetch ->project_id;
                $sprj_id = $fetch ->sproject_id;
                $created_by = $fetch->created_by;
                $created_bynm = getAllemployeedetails($con, $created_by);
                $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
                $approve_status = $fetch->sub_sec_stage_approve;
                $stage_no = $fetch->sub_stage_no;

                $sql_fetchs = mysqli_query($con, "SELECT *  FROM `prj_sub_bms`WHERE project_id = '$prj_id' AND sproject_id IN ('$sprj_id')");
                $count = mysqli_num_rows($sql_fetchs);
                

                $stat = '';
                $stg_cl = '';
                $skip_paylist = false; // Flag to skip payliststatuswith for Not Initiated

                if($approve_status == '0' && $count != 0){
                    if($fetch->suply_cost=='No'){
                        $sqlsupply = mysqli_query($con,"SELECT count(`main_bms_id`) as tot_supply FROM `prj_sub_bms` WHERE `project_id`='$prj_id' AND  `sproject_id` IN ('$sprj_id') AND `bms_type`='Supply'");
                        $get_tot_sup = mysqli_fetch_object($sqlsupply);
                        $totalsupply = $get_tot_sup->tot_supply;

                        $sqlwork= mysqli_query($con,"SELECT count(`main_bms_id`) as tot_work FROM `prj_sub_bms` WHERE `project_id`='$prj_id' AND  `sproject_id` IN ('$sprj_id') AND `bms_type`='Work'");
                        $get_tot_work = mysqli_fetch_object($sqlwork);
                        $totalwork = $get_tot_work->tot_work;

                        if($totalsupply != $totalwork){
                            $stat = 'Incomplete';
                            $stg_cl = 'color:#dc3545';
                        } else {
                            $stat = 'Pending';
                            $stg_cl = 'color:#cf8e09';
                        }
                    } else {
                        $stat = 'Pending';
                        $stg_cl = 'color:#cf8e09';
                    }
                } elseif($approve_status == '0' && $count == 0){
                    $stat = 'Not Initiated';
                    $stg_cl = 'color: #134ea7';
                    $skip_paylist = true; // Mark to skip payliststatuswith
                }
                
                $view_html = '<a href="view_subbms.php?id='.$main_id.'&page=all"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

                $histrytable = "prj_subbms_aprrove"; //- history table 
                $history_fornid = "prjmp_id";
                $histry_apvlid = "approve_by"; //= history table approve_status by id
                $histry_act_status = 'status'; //= history table where approve_status status store
                $histry_remrk = "remark"; //history table 
                $stagenocol = "stage"; //- history table stage no
                $request_amount = "";
                $main_id_name = 'id';
                $group_id_name = "group_id";
                $maintable = "prj_manpower_tow";
                $maintable_status = "sub_sec_stage_approve";
                $maintable_stage = "sub_stage_no"; // main table stage

                $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
                $group_id = getDbResult($con, 'group_id', $histrytable, $where);
                $hist_status = getDbResult($con, $histry_act_status, $histrytable, $where);

                $deptid = getdeptid($con, $created_by);
                if ($approve_status == '0' || $approve_status == '2') {
                    if($skip_paylist) {
                        // For Not Initiated, just set the data directly
                        $data = $stat;
                    } else {
                        $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $prj_id,$sprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol,$org_id,$group_id_name,$group_id, $maintable, $maintable_status, $maintable_stage);
                    }
                    
                } else {
                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                    
                }

                if ($approve_status == '0') {
                    // $stat = 'Request Raised';
                    if($skip_paylist) {
                        $stat = 'Not Initiated';
                    } else {
                        $stat = 'Request Raised';
                    }
                } else {
                    $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                }
                $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $request_amount);
                

                // $edit_html = (($sessionid==$created_by) && ($approve_status=='6' || $approve_status=='1' || $approve_status=='3') && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')) ? '<a href="add_bms.php?id='.$main_id.'"><button type="button" class="btn '.(($approve_status=='3') ? 'btn-warning' : 'btn-primary').' btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>' : '';
                
                

                

                //for status color...  
                $st_style = '';
               
                if($skip_paylist) {
                    $st_style = '--bg-clr: #0d6efd20;--font-clr-white-rglr:#0d6efd;--width100';
                    $stg_cl = 'color: #0d6efd'; // Override stage color to blue for Not Initiated
                } else {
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
                }

                $output .= '
                <tr>
                    <td>' . $i . '</td>
                    <td>' . $req_no . '</td>
                    <td>' . $org_nm . '</td>
                    <td>' . $prj_nm .'</td>
                    <td>' . $sprj_nm .'</td>
                    <td>' . $created_bynm . '</td>
                    <td>' . $created_on . '</td>
                    <td><span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span></td>
                    <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                    <td><span style="color:#54b0d5;"><i>' . $parallel_stageremark . '</i></span></td>
                    <td>'.$view_html.'</td>
                    
                </tr>';
                $i++;
            }
        }else {
           $output .= '<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
        if($total_data > 0){
            $end = $limit * $page;
            $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

            $output1 .= '
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
                    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                        <div class="pagination-container">
                            <nav>
                                <ul class="pagination">';

                $total_links = ceil($total_data / $limit);
                $previous_link = '';
                $next_link = '';
                $page_link = '';

                //echo $total_links;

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
        }

        //$response["tbl"] = $d;
        //$response["tbl"] = $query ;
        $response["tbl"] = $output;
        $response["pgHtml"] = $output1;
        echo json_encode($response);

    }
?>

