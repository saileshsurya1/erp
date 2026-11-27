<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    // declare(strict_types=1);
//  error_reporting(E_ALL);
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
    $action = $_REQUEST['action'];
    
    if ($action == "user_assignment_ajax") {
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

        $menuid = $_POST['menuid'];
        $org_id = $_POST['org_id']; // ADDED organization filter
        $prj_id = $_POST['p_id'];
        $subprj_id = $_POST['sub_id'];
        $assign_id = $_POST['assign_id'];
        $from_dt = $_POST['from_dt'];
        $to_dt = $_POST['to_dt'];
        $sts = $_POST['sts'];
        $searchall = trim($_POST['searchall']);
        $tab_listdata = $_POST['tab_listdata'];

        // Build WHERE conditions
        
        // ADDED: Organization filter
        if ($org_id != "" && $org_id != "null"){
            $wherecon .= "AND x.orgnn_id='$org_id' ";
        }
        
        if ($prj_id == "" || $prj_id == "null") {
            $wherecon .= "";
            if ($subprj_id == "" || $subprj_id == "null") {
                $wherecon .= "";
            } else {
                $wherecon .= "AND x.subprj_id='$subprj_id' ";
            }
        } else {
            $wherecon .= "AND x.prj_id='$prj_id' ";
            if ($subprj_id == "" || $subprj_id == "null") {
                $wherecon .= "";
            } else {
                $wherecon .= "AND x.subprj_id='$subprj_id' ";
            }
        }
        
        // Assign ID filter
        if ($assign_id != "" && $assign_id != "null"){
            $wherecon .= "AND x.assign_to='$assign_id' ";
        }
        
        // Status filter
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.status IN ('0','2')";
            }else{
                $wherecon .= " AND x.status='".$sts."'";
            }
        }

        // Date range filter
        if($from_dt !='' && $to_dt !=''){
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND date(x.`created_on`) BETWEEN '".$fdt."' AND '".$tdt."'";  
        }
        
        // Search filter
        if ($searchall != '') {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $searchall);
                if ($date !== false) {
                    $searchall1 = $date->format('Y-m-d');
                    $wherecon .= " AND date(x.created_on) = '" . $searchall1 . "'";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                    y.pname LIKE '%$searchall%' OR 
                    z.spname LIKE '%$searchall%' OR 
                    a.fullname LIKE '%$searchall%' OR
                    k.organisation LIKE '%$searchall%' OR
                    x.id LIKE '%$searchall%'
                )";
            }
        }

        // Tab-specific filters - ALWAYS ADD USER RESTRICTION
        if($tab_listdata=="approval_tab"){
            $wherecon1 .=" AND x.`status` ='1' AND x.created_by='$sessionid'";
        }else if($tab_listdata=="pending_tab"){
            $wherecon1 .=" AND x.`status` IN ('0','2') AND x.created_by='$sessionid'";
        }else if($tab_listdata == "recheck_tab"){
            $wherecon1 .=" AND x.`status` ='3' AND x.created_by='$sessionid'";
        }else if($tab_listdata =="reject_tab"){
            $wherecon1 .="AND x.`status` ='6' AND x.created_by='$sessionid'";
        }else if($tab_listdata =="hold_tab"){
            $wherecon1 .=" AND x.`status` ='4' AND x.created_by='$sessionid'";
        }else{
            $wherecon1 .="AND x.created_by='$sessionid'";
        }

        // Sorting
        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.`id` desc";
        } else {
            $order_by = " ORDER BY " . $col .' '. $ord;
        }
        
        $test = "SELECT 
                    x.*, 
                    y.pname,
                    z.spname,
                    a.fullname AS assigned_to_name,
                    b.fullname AS created_by_name,
                    k.organisation AS organisation_name
                FROM 
                    main_comp_assignment x
                JOIN 
                    prj_project y ON x.prj_id = y.id
                JOIN 
                    prj_subproject z ON x.subprj_id = z.id
                JOIN 
                    mstr_emp a ON x.assign_to = a.id
                JOIN 
                    mstr_emp b ON x.created_by = b.id
                LEFT JOIN 
                    prj_organisation k ON x.orgnn_id = k.id
                WHERE 1=1 $wherecon $wherecon1 $order_by";
        
        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);
        
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetchp = mysqli_fetch_object($result)) {
                $main_id = $fetchp->id;
                $prj_id = $fetchp->prj_id;
                $subprj_id = $fetchp->subprj_id;
                $prj_nm = $fetchp->pname;
                $subprj_nm = $fetchp->spname;
                $orgn_id = $fetchp->orgnn_id;
                $created_by = $fetchp->created_by;
                $assigned_to_name = $fetchp->assigned_to_name;
                $organisation_name = $fetchp->organisation_name ? $fetchp->organisation_name : "N/A";
                $approve_status = $fetchp->status;
                $stage_no = $fetchp->apprv_stage;    
                
                // Show date AND time
                $created_on = date('d-m-Y H:i:s', strtotime($fetchp->created_on));
                
                $histrytable = "main_comp_assignment_history";
                $history_fornid = "assign_id";
                $histry_apvlid = "approve_by";
                $histry_act_status = 'status';
                $histry_remrk = "remark";
                $stagenocol = "apvl_stage";
                $request_amount = "";
                $main_id_name='id';
                $group_id_nm = "group_id";

                $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
                $hist_status = getDbResult($con, $histry_act_status, $histrytable, $where);
                $group_id = getDbResult($con,$group_id_nm , $histrytable, $where);
                $main_table_nm = 'main_comp_assignment';
                $main_table_stat_nm = "status";
                $main_table_stg_nm = 'apprv_stage';

                $deptid = getdeptid($con, $created_by);
                
                if ($approve_status == '0' || $approve_status == '2') {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status,$prj_id,$subprj_id, $deptid,$request_amount,$created_by,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status, $main_id_name,$main_id,$stagenocol, $orgn_id,$group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm); 
                    $labelcolor = 'style="color:#cf8e09';
                    $style = 'class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;"';
                } else {
                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid,$histry_act_status);
                    if($approve_status == '1'){
                        $labelcolor = 'style="color:#419f0f"';
                        $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                    }
                    if($approve_status == '3'){
                        $labelcolor = 'style="color:#a74402"';
                        $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    }
                    if($approve_status == '6'){
                        $labelcolor = 'style="color:#ed063ed6"';
                        $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                    } 
                    if($approve_status == '4'){
                        $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                        $labelcolor = 'style="color:#696cff"';
                    } 
                }
               
                if($approve_status == '0'){
                    $stat = 'Request Raised';
                    $labelcolor = 'style="color:#cf8e09';
                }else{
                    $stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                    if($approve_status == 1) {
                        $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                        $labelcolor = 'style="color:#419f0f"';
                    }
                    if($approve_status == 2){
                        $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                        $labelcolor = 'style="color:#cf8e09';
                    }
                    if($approve_status == 3){
                        $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                        $labelcolor = 'style="color:#a74402"';
                    }
                    if($approve_status == '6'){
                        $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                        $labelcolor = 'style="color:#ed063ed6"';
                    } 
                    if($approve_status == '4'){
                        $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                        $labelcolor = 'style="color:#696cff"';
                    } 
                }
                
                if($tab_listdata == "recheck_tab"){
                    $edit_html = (($approve_status=='3') && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')) ? '<a href="add_complain_assignment.php?id='.$main_id.'"><button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>' : '' ;
                }else{
                    $edit_html = (($sessionid==$created_by) && ($approve_status=='0')  && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')) ? '<a href="add_complain_assignment.php?id='.$main_id.'"><button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>' : '' ;
                }
        
                $view_html = '<a href="view_all_assignment.php?id='.$main_id.' "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
                // Get parallel stage remark
               $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid, $stagenocol, $histry_act_status, $request_amount);
                // Output with Assignment ID and Organisation columns
               $output .='
                        <tr>
                            <td>'.$i.'</td>
                            <td>'.$main_id.'</td>
                            <td>'.$organisation_name.'</td>
                            <td>'.$prj_nm.'</td>
                            <td>'.$subprj_nm.'</td>
                            <td>'.getemployeedetails($con, $fetchp->assign_to).'</td>
                            <td>'.getemployeedetails($con, $fetchp->created_by).'</td>
                            <td>'.$created_on.'</td>
                            <td><span '.$style.' data-toggle="tooltip" data-placement="top" title="'.$stat.'"><b>'.$stat.'</b></span></td>
                            <td><span '.$labelcolor.'"><b>'.$data.'</b></span></td>
                            <td><font color="#fc032d">'.$parallel_stageremark.'</font></td>
                            <td>'.$view_html.' '.$edit_html.'</td>
                        </tr>';
                $i++;
            }
        }else{
             $output .='<tr><td colspan="12" style="color:red;"><center>Record Not Found</center></td></tr>';
           }
        
        $end = ($start + $limit > $total_data) ? $total_data : $start + $limit;
        $string = "Showing ". ($start + 1) ." to ". $end ." of ". $total_data ." entries";
    
        $output1 .= '
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
            <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                <div class="pagination-container">
                    <nav>
                        <ul class="pagination">';
            
                            $total_links = ceil($total_data/$limit);
                            $previous_link = '';
                            $next_link = '';
                            $page_link = '';
            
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
                                    if($next_id > $total_links)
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
    
        $response["tbl"] = $output;
        $response["pgHtml"] = $output1;
        echo json_encode($response);
    }
?>