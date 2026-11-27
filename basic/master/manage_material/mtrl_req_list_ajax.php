<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../approvalmatrixfunction.php');
    
    $action = $_REQUEST['action'];
    if ($action == "mtrl_req") {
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
        $mtrl_id = $_POST['mtrl'];
        $un_id = $_POST['uid'];
        $hsn_cd = $_POST['hsn_cd'];
        $vendor = $_POST['vendor'];
        $uom = $_POST['uom'];
        $createby = $_POST['createby'];
        $from_dt = $_POST['from_dt'];
        $to_dt = $_POST['to_dt'];
        $sts = $_POST['sts'];
        $searchall = trim($_POST['searchall']);
        $tab_listdata =  $_POST['tab_listdata'];

        if ($mtrl_id != "") {
            $wherecon .= "AND x.id='$mtrl_id' ";
        }
        if ($un_id != "") {
            $wherecon .= "AND x.id='$un_id' ";
        }
        if ($uom != "") {
            $wherecon .= "AND x.uom='$uom' ";
        }
        if ($hsn_cd != "") {
            $wherecon .= "AND x.hsn_code='$hsn_cd' ";
        }
        if ($vendor != "") {
            $wherecon .= "AND x.lpv='$vendor' ";
        }
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.status IN ('0','2')";
            }else{
                $wherecon .= " AND x.status='".$sts."'";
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
                                    OR date(x.lpd) = '" . $searchall1 . "'
                                )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                        x.unique_id LIKE '%$searchall%' OR 
                        x.material_name LIKE '%$searchall%' OR 
                        x.uom LIKE '%$searchall%' OR 
                        x.hsn_code LIKE '%$searchall%' OR 
                        x.lpv LIKE '%$searchall%' OR
                        x.lpp LIKE '%$searchall%' OR
                        x.code LIKE '%$searchall%' OR
                        m.fullname LIKE '%$searchall%' 
                           
                    )";
            }
        }

        //-status
        if ($tab_listdata == "approval_tab") {
            $wherecon1 .= " AND x.status = '1' AND x.created_by = '$sessionid'";
        } else if ($tab_listdata == "pending_tab") {
            $wherecon1 .= " AND x.status IN ('0','2') AND x.created_by = '$sessionid'";
        } else if ($tab_listdata == "recheck_tab") {
            $wherecon1 .= " AND x.status = '3' AND x.created_by = '$sessionid'";
        } else if ($tab_listdata == "reject_tab") {
            $wherecon1 .= " AND x.status = '6' AND x.created_by = '$sessionid'";
        } else if ($tab_listdata == "hold_tab") {
            $wherecon1 .= " AND x.status = '4' AND x.created_by = '$sessionid'";
        } else {
            $wherecon1 .= " AND x.created_by = '$sessionid'";
        }
        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.`id` desc";
        } else {
            $order_by = " ORDER BY " . $col . ' ' . $ord;
        }

        $test = "SELECT x.id,x.unique_id,x.org_id,x.prj_id,x.sprj_id,x.material_name,x.uom,x.hsn_code,x.lpp,x.lpd,x.lpv,x.created_on,x.created_by,x.status,x.approval_by,x.stage_no,x.code,x.subcategory_id,m.fullname FROM prj_material x LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE m.status = '1' $wherecon1 $wherecon $order_by"; 

        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);
        
 
        if ($total_data > 0) {
           $i = $start + 1;
            while($fetch = mysqli_fetch_object($result)){
                $main_id = $fetch->id;
                $unq_id = $fetch->unique_id;
                $org_id = $fetch->org_id;
                $prj_id = $fetch->prj_id;
                $sprj_id = $fetch->sprj_id;
                $mtrlnm = $fetch->material_name;
                $uom = $fetch->uom;
                $hsn = $fetch->hsn_code;
                $lp_price = $fetch->lpp;
                $lp_vnd = $fetch->lpv;
                $get_code = $fetch->code;
		        $get_sub = $fetch->subcategory_id;
                $created_by = $fetch->created_by;
                $created_bynm = getAllemployeedetails($con, $created_by);
                $lp_dt = $fetch->lpd ? date('d-m-Y', strtotime($fetch->lpd)) : '';
                $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
                $approve_status = $fetch->status;
                $stage_no = $fetch->stage_no;
                $view_html = '<a href="view_mtrl.php?id='.$main_id.'"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

                $histrytable = "prj_material_message_history"; //- history table 
                $history_fornid = "meterial_id";
                $histry_apvlid = "message_by"; //= history table approve_status by id
                $histry_act_status = 'approve_status'; //= history table where approve_status status store
                $histry_remrk = "remark"; //history table 
                $stagenocol = "stage"; //- history table stage no
                $request_amount = "";
                $main_id_name = 'id';
                $group_id_name = "group_id";
                $maintable = "prj_material";
                $maintable_status = "status";
                $maintable_stage = "stage_no";

                $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
                $group_id = getDbResult($con, 'group_id', $histrytable, $where);

                $deptid = getdeptid($con, $created_by);
                if ($approve_status == '0' || $approve_status == '2') {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $prj_id,$sprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol,$org_id,$group_id_name,$group_id, $maintable, $maintable_status, $maintable_stage);
                    
                } else {
                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                    
                }

                if ($approve_status == '0') {
                    $stat = 'Request Raised';
                } else {
                    $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                }
                $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $request_amount);
                

                $hist_status = getDbResult($con, $histry_act_status, $histrytable, $where);
                $edit_html = (($sessionid==$created_by) && ($approve_status=='0' || $approve_status=='3') || ($get_code == '' || $get_sub == "Primary") && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')) ? '<a href="add_material.php?id='.$main_id.'"><button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>' : '' ;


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

                $output .= '
                <tr>
                    <td>' . $i . '</td>
                    <td>' . $mtrlnm .'</td>
                    <td>' . $unq_id .'</td>
                    <td>' . $uom .'</td>
                    <td>' . $hsn . '</td>
                    <td>' . $lp_price . '</td>
                    <td>' . $lp_dt . '</td>
                    <td>' . $lp_vnd . '</td>
                    <td>' . $get_code . '</td>
                    <td>' . $created_bynm . '</td>
                    <td>' . $created_on . '</td>
                    <td><span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span></td>
                    <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                    <td><span style="color:#54b0d5;"><i>' . $parallel_stageremark . '</i></span></td>
                    <td>'.$view_html.' '.$edit_html.'</td>
                    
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

       
        $response["tbl"] = $output;
        $response["pgHtml"] = $output1;
        echo json_encode($response);

    }
?>