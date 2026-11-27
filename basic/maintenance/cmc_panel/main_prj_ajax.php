<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../approvalmatrixfunction.php');

   $action = $_REQUEST['action'];
    if ($action == "cmc_prj") {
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
        $all_data_arr = array();

        $org = $_POST['org'];
        $prj_id = $_POST['project'];
        $subp_id = $_POST['subp'];
        $from_dt = $_POST['from_dt'];
        $to_dt = $_POST['to_dt'];
        $searchall = trim($_POST['searchall']);

        if ($prj_id != "") {
            $wherecon .= "AND t.project_id = '$prj_id' ";
        }
        
        if ($subp_id != "") {
            $wherecon .= "AND t.subprj_id = '$subp_id' ";
        }
        if ($org != "") {
            $wherecon .= "AND t.organisation_id='$org' ";
        }

        if ($from_dt != '' && $to_dt != '') {
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND (date(t.created_date) BETWEEN '" . $fdt . "' AND '" . $tdt . "')";
        }
        
        if ($searchall != '') {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $searchall);
                if ($date !== false) {
                    $searchall1 = $date->format('Y-m-d');
                    $wherecon .= " AND (date(t.created_date) = '" . $searchall1 . "')";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                        t.orgnisation LIKE '%$searchall%' OR
                        t.project_nm LIKE '%$searchall%' OR
                        t.total_qty LIKE '%$searchall%' OR
                        t.subprj_nm LIKE '%$searchall%' 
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
        
        // Get distinct project and subproject combinations
        $test = "SELECT t.* FROM (
                SELECT 
                    a.id AS id,
                    a.orgn_name AS organisation_id,
                    a.project_name AS project_id,
                    c.sp_name AS subprj_id,
                    po.organisation AS orgnisation,
                    pr.pname AS project_nm,
                    ps.spname AS subprj_nm,
                    a.created_date AS created_date
                FROM prj_order a
                LEFT JOIN prj_order_details c ON c.unique_id = a.unique_id
                LEFT JOIN prj_project pr ON pr.id = a.project_name
                LEFT JOIN prj_subproject ps ON ps.id = c.sp_name
                LEFT JOIN prj_organisation po ON po.id = a.orgn_name
                WHERE pr.ptype = 'EPC'
                AND pr.status = '1'
                AND ps.status = '1'
                GROUP BY a.orgn_name, a.project_name, c.sp_name

                UNION

                SELECT 
                    x.id AS id,
                    x.organisation AS organisation_id,
                    x.project_id AS project_id,
                    x.subprj_id AS subprj_id,
                    o.organisation AS orgnisation,
                    p.pname AS project_nm,
                    sp.spname AS subprj_nm,
                    x.present_date AS created_date
                FROM main_prj_add x
                LEFT JOIN prj_project p ON p.id = x.project_id
                LEFT JOIN prj_subproject sp ON sp.id = x.subprj_id
                LEFT JOIN prj_organisation o ON o.id = x.organisation
                WHERE p.ptype = 'EPC'
                AND p.status = '1'
                AND sp.status = '1'
                GROUP BY x.organisation, x.project_id, x.subprj_id
            ) AS t WHERE 1=1 $wherecon $order_by";

        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);

        if ($total_data > 0) {
            $i = $start + 1;
            while($fetch = mysqli_fetch_object($result)){
                $org_id = $fetch->organisation_id;
                $prj_id = $fetch->project_id;
                $subprj_id = $fetch->subprj_id;
                $org_nm = $fetch->orgnisation;
                $prj_nm = $fetch->project_nm;
                $subprj_nm = $fetch->subprj_nm;

                // ==================== UNIT CALCULATION (matching reference) ====================
                $unit = 0;
                $unit_check = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, z.*, z.id AS zid FROM prj_order x, prj_order_details y, prj_order_add z WHERE x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$prj_id' AND y.sp_name = '$subprj_id'");
                
                if(mysqli_num_rows($unit_check) > 0) {
                    $last_no = mysqli_query($con, "SELECT SUM(z.qty) AS zqty FROM prj_order x, prj_order_details y, prj_order_add z WHERE x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$prj_id' AND y.sp_name = '$subprj_id'");
                    $fetch_u = mysqli_fetch_object($last_no);
                    $unit = $fetch_u->zqty ? $fetch_u->zqty : 0;
                } else {
                    $qty = mysqli_query($con, "SELECT SUM(raise_unit) AS untall FROM `main_prj_add` WHERE `project_id` = '$prj_id' AND `subprj_id` = '$subprj_id' AND `status`='1'");
                    if(mysqli_num_rows($qty) > 0) {
                        $fetch_u = mysqli_fetch_object($qty);
                        $unit = $fetch_u->untall ? $fetch_u->untall : 0;
                    }
                }

                // ==================== ACCEPT CALCULATION (matching reference) ====================
                $accept = 0;
                $complete = mysqli_query($con, "SELECT SUM(accept) AS sum_accept FROM `main_accept` WHERE `p_id` = '$prj_id' AND `s_id` = '$subprj_id' AND status='1'");
                if(mysqli_num_rows($complete) > 0) {
                    $fetch_complete = mysqli_fetch_object($complete);
                    $accept = $fetch_complete->sum_accept ? $fetch_complete->sum_accept : 0;
                }

                // ==================== ACCEPT PENDING CALCULATION (matching reference) ====================
                $acpt_pnd = 0;
                $query = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, x.raise_unit AS xraise_unit FROM `main_prj_details` x, `main_prj` y, main_accept z WHERE x.p_id = y.id AND x.unique_id = z.unique_id AND y.project = '$prj_id' AND y.sub_project = '$subprj_id'");
                
                if(mysqli_num_rows($query) > 0) {
                    $detail_query = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, x.raise_unit AS xraise_unit FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$prj_id' AND y.sub_project = '$subprj_id' AND x.unique_id = y.unique_id");
                    
                    $arr = array();
                    $accept_arr = array();
                    $review_arr = array();
                    
                    while($fetch_accept = mysqli_fetch_object($detail_query)) {
                        $accept_query = mysqli_query($con, "SELECT x.*, y.* FROM `main_accept` x, `main_prj_details` y WHERE x.`p_id`='$prj_id' AND x.`s_id`='$subprj_id' AND x.`unique_id` = '$fetch_accept->unique_id' AND x.unique_id = y.unique_id AND x.status='1' GROUP BY y.p_id");
                        
                        $arr[] = $fetch_accept->xraise_unit;
                        
                        if(mysqli_num_rows($accept_query) > 0) {
                            while($accept_raise = mysqli_fetch_object($accept_query)) {
                                $accept_arr[] = $accept_raise->accept;
                                $review_arr[] = $accept_raise->review;
                            }
                        }
                    }
                    
                    if(empty($arr) && empty($accept_arr) && empty($review_arr)) {
                        $acpt_pnd = 0;
                    } else {
                        $raise = array_sum($arr);
                        $accept_sum = array_sum($accept_arr);
                        $review = array_sum($review_arr);
                        $acpt_pnd = $raise - ($accept_sum + $review);
                    }
                } else {
                    $acpt_pnd = $unit - $accept;
                }

                // ==================== BALANCE/PENDING CALCULATION (matching reference) ====================
                $balance = 0;
                if(($unit != '') && ($accept != '')) {
                    $balance = $unit - ($accept + $acpt_pnd);
                }

                // ==================== START DATE (matching reference) ====================
                $start_date = '';
                $start_q = mysqli_query($con, "SELECT x.*, y.* FROM main_prj x, main_prj_details y WHERE x.id = y.p_id AND x.project = '$prj_id' AND x.sub_project = '$subprj_id' ORDER BY y.id ASC LIMIT 1");
                if(mysqli_num_rows($start_q) > 0) {
                    $fetch_start = mysqli_fetch_object($start_q);
                    $start_date = $fetch_start->date;
                }

                // ==================== END/COMPLETE DATE (matching reference) ====================
                $end_date = '';
                $last = mysqli_query($con, "SELECT x.*, y.* FROM main_prj x, main_prj_details y WHERE x.id = y.p_id AND x.project = '$prj_id' AND x.sub_project = '$subprj_id' ORDER BY y.id DESC LIMIT 1");
                
                if(mysqli_num_rows($last) > 0) {
                    $fetch_last = mysqli_fetch_object($last);
                    $time = mysqli_query($con, "SELECT * FROM `prj_valuation` WHERE `project_id`='$prj_id' AND `subprj_id` = '$subprj_id' AND status='1'");
                    
                    if(mysqli_num_rows($time) > 0) {
                        $fetch_tyme = mysqli_fetch_object($time);
                        $time_period = $fetch_tyme->main_time;
                        $last_date = $fetch_last->date;

                        $date = new DateTime($last_date);
                        $date->modify('+' . $time_period . ' year');
                        $end_date = $date->format('d-m-Y');
                    } else {
                        $time_alt = mysqli_query($con, "SELECT * FROM main_valuation_add WHERE `project_id`='$prj_id' AND `subproject_id` = '$subprj_id' AND status='1'");
                        
                        if(mysqli_num_rows($time_alt) > 0) {
                            $fetch_tyme = mysqli_fetch_object($time_alt);
                            $time_period = $fetch_tyme->cmc_per;
                            $last_date = $fetch_last->date;

                            $date = new DateTime($last_date);
                            $date->modify('+' . $time_period . ' year');
                            $end_date = $date->format('d-m-Y');
                        }
                    }
                }

                $view_html = '<a href="cmc_maintenance_dtls_new.php?pid='.$prj_id.'&sub_id='.$subprj_id.'">
                    <button type="button" class="btn btn-primary btn-xs mb-1">
                    <i class="fa-solid fa-eye"></i> Details</button></a>';

                $output .= '
                <tr>
                    <td>' . $i . '</td>
                    <td>'. htmlspecialchars($org_nm) .'</td>
                    <td>'. htmlspecialchars($prj_nm) .'</td>
                    <td>' . htmlspecialchars($subprj_nm) . '</td>
                    <td>' . $unit . '</td>
                    <td>' . $accept .'</td>
                    <td>' . $acpt_pnd .'</td>
                    <td>' . $balance .'</td>
                    <td>' . $start_date .'</td>
                    <td>' . $end_date .'</td>
                    <td>'.$view_html.' </td>
                </tr>';
                $i++;
            }
        } else {
           $output .= '<tr><td colspan="11" style="color:red;"><center>Record Not Found</center></td></tr>';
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
                        </li>';
                }
                $next_id = $page_array[$count] + 1;
                if ($next_id >= $total_links) {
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