<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../approvalmatrixfunction.php');

   $prj_id = $_POST['prj_id'];
   $subprj_id = $_POST['subprj_id'];

   $action = $_REQUEST['action'];
    if ($action == "prj_dlts") {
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

        $dist_id = $_POST['dist'];
        $state_id = $_POST['state'];
        $block_id = $_POST['block'];
        $gp_id = $_POST['gp'];
        $vlg_id = $_POST['vlg'];
        $searchall = trim($_POST['searchall']);

        if ($dist_id != "") {
            $wherecon .= "AND t.district_id = '$dist_id' ";
        }
        
        if ($state_id != "") {
            $wherecon .= "AND t.satate_id = '$state_id' ";
        }
        if ($block_id != "") {
            $wherecon .= "AND t.block_id='$block_id' ";
        } 
        if ($gp_id != "") {
            $wherecon .= "AND t.gp_id='$gp_id' ";
        } 
        if ($vlg_id != "") {
            $wherecon .= "AND t.village_id='$vlg_id' ";
        } 

        if ($searchall != '') {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $searchall);
                if ($date !== false) {
                    $searchall1 = $date->format('Y-m-d');
                    $wherecon .= " AND (date(x.dt) = '" . $searchall1 . "')";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                        t.dist_name LIKE '%$searchall%' OR
                        t.blk_name LIKE '%$searchall%' OR
                        t.gp_name LIKE '%$searchall%' OR
                        t.vlg_name LIKE '%$searchall%' OR
                        t.habitat_name LIKE '%$searchall%' 
                    )";
            }
        }

        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY t.`id` desc";
        } else {
            $order_by = " ORDER BY " . $col . ' ' . $ord;
        }

         $test = "SELECT t.* FROM (SELECT 
                    b.id AS id,
                    b.id  AS order_id,
                    NULL AS  main_id,
                    a.project_name   AS project_id,
                    c.sp_name        AS subprj_id,
                    b.sid     AS satate_id,
                    b.did     AS district_id,
                    b.bid     AS block_id,
                    b.gid     AS gp_id,
                    b.vid     AS village_id,
                    b.habitatname AS habitat_name,
                    b.qty AS unit,
                    a.approve_status AS first_stage_approve,
                    pd.distname AS dist_name,
                    pb.blockname AS blk_name,
                    pg.gpname AS gp_name,
                    pst.sname   AS state_name,
                    pv.villagename AS vlg_name
                    
                FROM prj_order a
                LEFT JOIN prj_order_add b 
                    ON b.unique_id = a.unique_id
                LEFT JOIN prj_order_details c 
                    ON c.unique_id = a.unique_id
                LEFT JOIN prj_project pr 
                    ON pr.id = a.project_name
                LEFT JOIN prj_subproject ps 
                    ON ps.id = c.sp_name
                LEFT JOIN prj_district pd
                    ON pd.id = b.did
                LEFT JOIN prj_block pb 
                    ON pb.id = b.bid
                LEFT JOIN prj_gpanchayat pg
                    ON pg.id = b.gid
                LEFT JOIN prj_village pv
                    ON pv.id = b.vid
                LEFT JOIN prj_state pst
                    ON pst.id = b.sid    
                WHERE pr.ptype = 'EPC'
                AND pr.status = '1'
                AND ps.status = '1'
                AND a.project_name = '$prj_id'
                AND c.sp_name = '$subprj_id'

                UNION ALL

                SELECT 
                    x.id AS id,
                    NULL AS  order_id,
                    x.id  AS main_id,
                    x.project_id       AS project_id,
                    x.subprj_id        AS subprj_id,
                    x.sid     AS satate_id,
                    x.did     AS district_id,
                    x.bid     AS block_id,
                    x.gid     AS gp_id,
                    x.vid     AS village_id,
                    x.habitatname AS habitat_name,
                    x.qty AS unit,
                    x.first_stage_approve AS first_stage_approve,
                    d.distname AS dist_name,
                    bk.blockname AS blk_name,
                    g.gpname AS gp_name,
                    s.sname   AS state_name,
                    v.villagename AS vlg_name
                    
                FROM main_prj_add x
                LEFT JOIN prj_project p 
                    ON p.id = x.project_id
                LEFT JOIN prj_subproject sp 
                    ON sp.id = x.subprj_id
                LEFT JOIN prj_district d
                    ON d.id = x.did
                LEFT JOIN prj_block bk 
                    ON bk.id = x.bid
                LEFT JOIN prj_gpanchayat g
                    ON g.id = x.gid
                LEFT JOIN prj_village v
                    ON v.id = x.vid
                LEFT JOIN prj_state s
                    ON s.id = x.sid     
                WHERE p.ptype = 'EPC'
                AND p.status = '1'
                AND sp.status = '1'
                AND x.project_id = '$prj_id'
                AND x.subprj_id = '$subprj_id' ) AS t WHERE 1=1 $wherecon $order_by ";

                $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
                $result1 = mysqli_query($con, $test);
                $total_data = mysqli_num_rows($result1);
                $result = mysqli_query($con, $filter_query);

                // Check if order data exists
                $ab = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$prj_id' AND y.sp_name = '$subprj_id' ORDER BY z.`id` ASC ");

                if ($total_data > 0) {
                $i = $start + 1;
                    while($rownm = mysqli_fetch_object($result)){
                        $row_id = $rownm->order_id ? $rownm->order_id : $rownm->main_id;
                        $dist_id = $rownm->district_id;
                        $blk_id = $rownm->block_id;
                        $gp_id = $rownm->gp_id;
                        $vlg_id = $rownm->village_id;
                        $st_nm = $rownm->state_name;
                        $dist_nm = $rownm->dist_name;
                        $block_nm = $rownm->blk_name;
                        $gp_nm = $rownm->gp_name;
                        $vlg_nm = $rownm->vlg_name;
                        $habitat_nm = $rownm->habitat_name;
                        $qty = $rownm->unit;

                        $complete_date = '';
                        $comp_date = mysqli_query($con,"SELECT raise_date FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$habitat_nm' ORDER BY `id` DESC LIMIT 1");
                        if(mysqli_num_rows($comp_date) > 0){
                            $fetch_date = mysqli_fetch_object($comp_date);
                            $complete_date = $fetch_date->raise_date;
                        }

                        
                        // Check if data exists in prj_order (ab query result)
                        if(mysqli_num_rows($ab) > 0) {
                            $raise = mysqli_query($con,"SELECT x.*,x.id as xid,sum(raise_unit) as sum_raise_unit,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$prj_id' AND y.sub_project = '$subprj_id' AND x.block='$blk_id' AND x.dist='$dist_id' AND x.gp='$gp_id' AND x.vill='$vlg_id' AND x.habitat = '$habitat_nm' GROUP BY x.habitat");
                            if (mysqli_num_rows($raise)>0) {
                                $fetch_raise = mysqli_fetch_object($raise);
                                $raise_unit = $fetch_raise->sum_raise_unit;
                            } else {
                                $raise_unit = 0;
                            }
                        } else {
                            // Check in main_prj_add if no order data exists
                            $get_data = mysqli_query($con, "SELECT raise_unit FROM `main_prj_add` WHERE `project_id` = '$prj_id' AND `subprj_id` = '$subprj_id' AND did='$dist_id' AND bid='$blk_id' AND gid='$gp_id' AND vid='$vlg_id' AND habitatname='$habitat_nm' ORDER BY `id` ASC LIMIT 1");
                            if(mysqli_num_rows($get_data) > 0) {
                                $fetch_raisess = mysqli_fetch_object($get_data);
                                $raise_unit = $fetch_raisess->raise_unit ? $fetch_raisess->raise_unit : 0;
                            } else {
                                $raise_unit = 0;
                            }
                        }

                        $sum_accept = 0;
                        $sum_review = 0;
                        $accept_txt = '0';
                        
                        if(mysqli_num_rows($ab) > 0) {
                            $accept = mysqli_query($con," SELECT 
                                SUM(x.accept) AS sum_accept,
                                SUM(x.review) AS sum_review
                                FROM 
                                    main_accept x
                                JOIN 
                                    main_prj_details z ON x.habitat = z.habitat AND x.unique_id = z.unique_id
                                WHERE 
                                x.p_id = '$prj_id' 
                                AND x.s_id = '$subprj_id' 
                                AND z.block = '$blk_id' 
                                AND z.dist = '$dist_id' 
                                AND z.gp = '$gp_id' 
                                AND z.vill = '$vlg_id' 
                                AND x.habitat = '$habitat_nm' 
                                GROUP BY x.habitat");
                            if(mysqli_num_rows($accept) > 0){
                                $fetch_accept = mysqli_fetch_object($accept);
                                $sum_accept = $fetch_accept->sum_accept;
                                $sum_review = $fetch_accept->sum_review;
                                $accept_txt = $sum_accept;
                            }
                        } else {
                            // For main_prj_add, get accept totals
                            $accept = mysqli_query($con,"SELECT SUM(accept) AS sum_accept, SUM(review) AS sum_review 
                                FROM main_accept 
                                WHERE p_id = '$prj_id' AND s_id = '$subprj_id' AND habitat = '$habitat_nm'");
                            if(mysqli_num_rows($accept) > 0){
                                $fetch_accept = mysqli_fetch_object($accept);
                                $sum_accept = $fetch_accept->sum_accept ? $fetch_accept->sum_accept : 0;
                                $sum_review = $fetch_accept->sum_review ? $fetch_accept->sum_review : 0;
                                $accept_txt = $sum_accept;
                            }
                        }

                        $pend = $raise_unit - $sum_accept ;
                        $pend = ($pend !== '') ? $pend : 0;
                            
                            
                        $status_txt = "<b style='color:green;'>Approved</b>";
                        if (isset($rownm->first_stage_approve)) {
                            if ($rownm->first_stage_approve == '0') $status_txt = "<b style='color:red;'>Pending</b>";
                            if ($rownm->first_stage_approve == '1') $status_txt = "<b style='color:green;'>Approved</b>";
                            if ($rownm->first_stage_approve == '2') $status_txt = "<b style='color:orange;'>Recheck</b>";
                            if ($rownm->first_stage_approve == '3') $status_txt = "<b style='color:#4112b3;'>Rejected</b>";
                        }

                        $comp_date_txt = '0'; 
                        $compl_date = mysqli_query($con,"SELECT * FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$habitat_nm' ORDER BY `id` DESC LIMIT 1");
                        if(mysqli_num_rows($compl_date) > 0){
                            $fetch_date = mysqli_fetch_object($compl_date);
                            if($fetch_date->omdate!='0000-00-00'){
                                $comp_date_txt = $fetch_date->omdate;
                                $updt_dt=$fetch_date->omdate;
                            }elseif($fetch_date->omdate=='0000-00-00'){
                                $comp_date_txt = '<b>O&amp;M Not Start Yet</b>';
                            }
                        }

                        // Accept button logic - WITH DATA ATTRIBUTES FOR LOCATION IDs
                        $acpt_btn = '';
                        if(mysqli_num_rows($ab) > 0) {
                            $acpt_btn = '<button type="button" class="btn btn-warning btn-xs acpt-btn" 
                                data-row-id="'.$row_id.'" 
                                data-habitat="'.htmlspecialchars($habitat_nm).'"
                                data-dist="'.$dist_id.'"
                                data-blk="'.$blk_id.'"
                                data-gp="'.$gp_id.'"
                                data-vlg="'.$vlg_id.'">Accept</button>';
                        } elseif ($rownm->first_stage_approve == '1') {
                            $acpt_btn = '<button type="button" class="btn btn-warning btn-xs acpt-btn" 
                                data-row-id="'.$row_id.'" 
                                data-habitat="'.htmlspecialchars($habitat_nm).'"
                                data-dist="'.$dist_id.'"
                                data-blk="'.$blk_id.'"
                                data-gp="'.$gp_id.'"
                                data-vlg="'.$vlg_id.'">Accept</button>';
                        }


                        $test_query = mysqli_query($con,"SELECT * FROM `main_test` WHERE `project_id` = '$prj_id' AND `subp_id` = '$subprj_id' AND `habitat` = '$habitat_nm'AND status='1'");
                                                        
                        $backwash_query = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `project_id` = '$prj_id' AND `subp_id` = '$subprj_id' AND `habitat` = '$habitat_nm'AND status='1'");

                        // Assignment button logic - WITH DATA ATTRIBUTES
                        $assign_btn = '';
                        if (mysqli_num_rows($compl_date) > 0) {
                            $assign_btn = '<button type="button" class="btn btn-primary btn-xs assign-btn" 
                                data-row-id="'.$row_id.'" 
                                data-habitat="'.htmlspecialchars($habitat_nm).'"
                                data-dist="'.$dist_id.'"
                                data-blk="'.$blk_id.'"
                                data-gp="'.$gp_id.'"
                                data-vlg="'.$vlg_id.'">'
                                . ((mysqli_num_rows($test_query) > 0 || mysqli_num_rows($backwash_query) > 0) ? 'Re-assign' : 'Assign')
                                . '</button>';
                        }

                        $vw_btn = '<a href="view_cmc_dlts.php?pid=' . $prj_id . '&sub_id=' . $subprj_id . '&habitat=' . urlencode($habitat_nm) . '&dist='.$dist_id.'&blk='.$blk_id.'&gp='.$gp_id.'&vlg='.$vlg_id.'" class="btn btn-success btn-xs"><b>VIEW</b></a>';
                        
                       

                        $output .= '
                        <tr>
                            <td>' . $i . '</td>
                            <td>'. htmlspecialchars($st_nm) .'</td>
                            <td>'. htmlspecialchars($dist_nm) .'</td>
                            <td>' . htmlspecialchars($block_nm) . '</td>
                            <td>' . htmlspecialchars($gp_nm) . '</td>
                            <td>' . htmlspecialchars($vlg_nm) .'</td>
                            <td>' . htmlspecialchars($habitat_nm) .'</td>
                            <td>' . $qty .'</td>
                            <td>' . $complete_date .'</td>
                            <td>' . $raise_unit .'</td>
                            <td>'.$accept_txt.' </td>
                            <td>'.$pend.' </td>
                            <td>'.$status_txt.' </td>
                            <td>'.$comp_date_txt.' </td>
                            <td>'.$acpt_btn.' </td>
                            <td>'.$assign_btn.' </td>
                            <td>'.$vw_btn.' </td>
                           
                        </tr>';
                        $i++;

                    }
                } else {
                $output .= '<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
                }
                $end = $limit * $page;
                $string = "Showing " . ($start + 1) . " to " . min($end, $total_data) . " of " . $total_data . " entries";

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
            $page_array = array();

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