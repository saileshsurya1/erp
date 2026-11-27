<?php
require_once('../../auth.php');
require_once('../../config.php');

//echo mysqli_error($con);
$action = $_REQUEST['action'];
// print_r($_POST); exit();
if ($action == "conversion_billing") {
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

    $p_id = $_POST['p_id'];
    $s_id = $_POST['s_id'];
    $dist_name = $_POST['dist_name'];
    $block_id = $_POST['block_id'];
    $gp_id = $_POST['gp_id'];
    $vlg_id = $_POST['vlg_id'];
    $habitat_name = $_POST['habitat_name'];
    $searchall = trim($_POST['searchall']);

    $wherecon = "";
    $wherecon_fallback = "";

    // DISTRICT
    if ($dist_name != "") {
        $wherecon .= " AND d.distname = '$dist_name' ";
        $wherecon_fallback .= " AND d.distname = '$dist_name' ";
    }

    // BLOCK
    if ($block_id != "") {
        $wherecon .= " AND b.blockname = '$block_id' ";
        $wherecon_fallback .= " AND b.blockname = '$block_id' ";
    }

    // GP
    if ($gp_id != "") {
        $wherecon .= " AND g.gpname = '$gp_id' ";
        $wherecon_fallback .= " AND g.gpname = '$gp_id' ";
    }

    // VILLAGE
    if ($vlg_id != "") {
        $wherecon .= " AND v.villagename = '$vlg_id' ";
        $wherecon_fallback .= " AND v.villagename = '$vlg_id' ";
    }

    // HABITAT NAME
    if ($habitat_name != "") {
        $wherecon .= " AND z.habitatname = '$habitat_name' ";
        $wherecon_fallback .= " AND y.habitatname = '$habitat_name' ";
    }

    // SEARCH ALL
    if ($searchall != '') {
        $search_like = " AND (
        d.distname LIKE '%$searchall%' OR
        b.blockname LIKE '%$searchall%' OR
        g.gpname LIKE '%$searchall%' OR
        v.villagename LIKE '%$searchall%' OR
        z.habitatname LIKE '%$searchall%'
    )";

        $search_like_fallback = " AND (
        d.distname LIKE '%$searchall%' OR
        b.blockname LIKE '%$searchall%' OR
        g.gpname LIKE '%$searchall%' OR
        v.villagename LIKE '%$searchall%' OR
        y.habitatname LIKE '%$searchall%'
    )";

        $wherecon .= $search_like;
        $wherecon_fallback .= $search_like_fallback;
    }

    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` ASC";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }

    $test_query = "SELECT 
        x.project_name,x.unique_id, 
        x.id AS xid,
        y.*,
        z.*, 
        z.id AS zid
    FROM 
        prj_order x
    LEFT JOIN 
        prj_order_details y ON x.unique_id = y.unique_id
    LEFT JOIN 
        prj_order_add z ON x.unique_id = z.unique_id
    WHERE 
        x.project_name = '$p_id' 
        AND y.sp_name = '$s_id' ";

    $result1 = mysqli_query($con, $test_query);
    if (mysqli_num_rows($result1) > 0) {
        $query = "SELECT 
        x.project_name,x.unique_id, x.id AS xid, 
        y.*, 
        z.*, z.habitatname,
        z.id AS zid,   
        d.distname, 
        b.blockname, 
        g.gpname, 
        v.villagename 

    FROM 
        prj_order x
    LEFT JOIN 
        prj_order_details y ON x.unique_id = y.unique_id
    LEFT JOIN 
        prj_order_add z ON x.unique_id = z.unique_id
    LEFT JOIN 
            prj_district d ON z.did = d.id
    LEFT JOIN 
            prj_block b ON z.bid = b.id
    LEFT JOIN 
            prj_gpanchayat g ON z.gid = g.id
    LEFT JOIN 
            prj_village v ON z.vid = v.id
   
    WHERE 
        x.project_name = '$p_id' 
        AND y.sp_name = '$s_id' 
        AND x.status = '1' $wherecon  $order_by ";
    } else {
        $query = "SELECT 
            y.*,
            d.distname, 
            b.blockname, 
            g.gpname, 
            v.villagename
        FROM 
            main_prj_add y
        INNER JOIN 
            prj_district d ON y.did = d.id
        INNER JOIN 
            prj_block b ON y.bid = b.id
        INNER JOIN 
            prj_gpanchayat g ON y.gid = g.id
        INNER JOIN 
            prj_village v ON y.vid = v.id
        WHERE  
            y.project_id = '$p_id' 
            AND y.subprj_id = '$s_id' 
            AND y.status = '1' $wherecon_fallback  ORDER BY y.`id` ASC ";
    }

    // Pagination query
    $filter_query = $query . ' LIMIT ' . $start . ', ' . $limit;
    // Fetch total records
    $result1 = mysqli_query($con, $query);
    $total_data = mysqli_num_rows($result1);

    // Fetch paginated records
    $result = mysqli_query($con, $filter_query);

    if ($total_data > 0) {
        $j = $start + 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $distname = $fetch->distname;
            $blockname = $fetch->blockname;
            $gpname = $fetch->gpname;
            $villagename = $fetch->villagename;
            $habitatname = $fetch->habitatname;
            $qty = $fetch->qty;

            // Initialize variables for this iteration
            $last_dt = '0000-00-00';
            $last_date = '0000-00-00';
            $count_all = 0;
            $count = 0;
            $UCBP = 0;
            $UCP = 0;
            $pend_count = 0;
            $amount_total = 0;
            $status = '';
            $arr = array();
            $newNumbers = array();
            $duration = 0;
            $last_dur = '0000-00-00';

            $last = mysqli_query($con, "SELECT z.omdate 
                                FROM main_prj x
                                JOIN main_prj_details y ON x.id = y.p_id
                                JOIN main_accept z ON z.p_id = x.project AND z.s_id = x.sub_project
                                WHERE 
                                    x.project = '$p_id' 
                                    AND x.sub_project = '$s_id'
                                    AND z.habitat = '$habitatname'
                                    AND x.status = '1'
                                    AND z.omdate != '0000-00-00'
                                ORDER BY y.id DESC 
                                LIMIT 1 ");

            if (mysqli_num_rows($last) > 0) {
                $fetch_last = mysqli_fetch_object($last);
                $last_date = $fetch_last->omdate;  // FIX: Added this line
                $last_dt = $fetch_last->omdate;
            } else {
                $last_i = mysqli_query($con, "SELECT y.omdate
                                                        FROM main_prj_add x
                                                        JOIN main_accept y ON x.project_id = y.p_id AND x.subprj_id = y.s_id
                                                        WHERE 
                                                            x.project_id = '$p_id' 
                                                            AND x.subprj_id = '$s_id'
                                                            AND y.habitat = '$habitatname'
                                                            AND y.omdate != '0000-00-00'
                                                        ORDER BY y.id DESC
                                                        LIMIT 1 ");

                if (mysqli_num_rows($last_i) > 0) {
                    $fetch_last = mysqli_fetch_object($last_i);
                    $last_date = $fetch_last->omdate;  // FIX: Added this line
                    $last_dt = $fetch_last->omdate;
                } else {
                    $last_dt = '0000-00-00';
                }
            }

            // Calculate periods only if we have a valid last_dt
            if ($last_dt != '0000-00-00') {
                $mode_alt = mysqli_query($con, "SELECT mode, cmc_per FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id' AND status = '1'");

                if (mysqli_num_rows($mode_alt) > 0) {
                    $fetch_mode = mysqli_fetch_object($mode_alt);

                    if ($fetch_mode->mode == 'Monthly') {
                        $time_period = 1;
                    } else if ($fetch_mode->mode == 'Quarterly') {
                        $time_period = 3;
                    } else if ($fetch_mode->mode == 'Half Yearly') {
                        $time_period = 6;
                    } else if ($fetch_mode->mode == 'Yearly') {
                        $time_period = 12;
                    }

                    $duration = $fetch_mode->cmc_per;
                    
                    $date = new DateTime($last_date);
                    $date->modify('+' . $duration . ' Year');
                    $last_dur = $date->format('Y-m-d');
                    $today_date = date('Y-m-d');

                    if ($fetch_mode->mode == 'Monthly') {
                        $count_all = ($duration * 12) / 1;
                    } else if ($fetch_mode->mode == 'Quarterly') {
                        $count_all = ($duration * 12) / 3;
                    } else if ($fetch_mode->mode == 'Half Yearly') {
                        $count_all = ($duration * 12) / 6;
                    } else if ($fetch_mode->mode == 'Yearly') {
                        $count_all = ($duration * 12) / 12;
                    }

                    // Build the array of period dates
                    $temp_date = $last_date;
                    for ($i = 0; $i < $count_all; $i++) {
                        $date = new DateTime($temp_date);
                        $date->modify('+' . $time_period . ' month');
                        $temp_date = $date->format('Y-m-d');
                        $arr[] = $temp_date;
                    }

                    $today_date = date('Y-m-d');
                } else {
                    $last_dur = '0000-00-00';
                    $arr[] = 0;
                    $count_all = 0;
                    $today_date = date('Y-m-d');
                }

                // Filter periods that are already past
                $newNumbers = array_filter($arr, function ($value) use ($today_date) {
                    return ($value <= $today_date);
                });

                if (!empty($newNumbers)) {
                    $count = count($newNumbers);
                } else {
                    $count = 0;
                }
            }

            // Calculate UCBP
            if ($last_dt != '0000-00-00') {
                if (empty($newNumbers)) {
                    $UCBP = 0;
                } else {
                    $UCBP = $fetch->qty * $count;
                }
            }

            // Calculate UCP (converted units)
            $converted = mysqli_query($con, "SELECT sum(`conversion`) as sum_convert FROM `main_bill_conversion` WHERE `project_id` = '$p_id' AND `subprj_id`= '$s_id' AND `habitatname` = '$habitatname' AND status = '1'");

            if (mysqli_num_rows($converted) > 0) {
                $total_convert = mysqli_fetch_object($converted);
                $UCP = $total_convert->sum_convert ? $total_convert->sum_convert : 0;
            } else {
                $UCP = 0;
            }

            // Calculate pending count
            if ($last_dt != '0000-00-00') {
                $pend_count = $UCBP - $UCP;
            }

            // Calculate amount
            if ($last_dt != '0000-00-00') {
                $amount1 = mysqli_query($con, "SELECT unit_value FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'");

                if (mysqli_num_rows($amount1) > 0) {
                    $fetch_amount = mysqli_fetch_object($amount1);
                    $val = $fetch_amount->unit_value;
                    if ($count_all > 0) {
                        $amount_per = $val / $count_all;
                        $amount_total = $amount_per * $pend_count;
                        $amount_total = number_format($amount_total, 2);
                    } else {
                        $amount_total = 0;
                    }
                } else {
                    $amount_total = 0;
                }
            }

            // Get complaint status
            $resultss = mysqli_query($con, "SELECT x.*, COUNT(z.sname) FROM `main_complaints` x, `mstr_status` z WHERE x.`costcent`= '$p_id' AND x.`sub_proj`='$s_id' AND x.`hid`='$habitatname' AND x.`complaint_status`= z.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");

            $status = '';
            while ($fetchaa = mysqli_fetch_object($resultss)) {
                if ($fetchaa->complaint_status == 1 || $fetchaa->complaint_status == 3 || $fetchaa->complaint_status == 7 || $fetchaa->complaint_status == 6) {
                    $status = "<h5><span class='label label-default'>Yes</span></h5>";
                }

                if ($fetchaa->complaint_status == 2 || $fetchaa->complaint_status == 4 || $fetchaa->complaint_status == 5 || $fetchaa->complaint_status == 8) {
                    $status = "<h5><span class='label label-info'>No</span></h5>";
                }
            }

            // Calculate pending from date
            $pend_from = '';
            if ($last_dt != '0000-00-00') {
                if (!empty($arr) && array_values($arr)[0] == '0' && !empty($newNumbers) && array_values($newNumbers)[0] == '0') {
                    $pend_from = '0000-00-00';
                } else {
                    $previos = mysqli_query($con, "SELECT period_date, unit, SUM(conversion) FROM main_bill_conversion WHERE project_id = '$p_id' AND subprj_id= '$s_id' AND habitatname = '$habitatname' AND status = '1' GROUP BY period_date HAVING SUM(conversion) IN (SELECT unit FROM main_bill_conversion WHERE project_id = '$p_id' AND subprj_id= '$s_id' AND habitatname = '$habitatname' AND status = '1' GROUP BY period_date)");

                    if (mysqli_num_rows($previos) > 0) {
                        $comp_date = array();
                        while ($fetch_date = mysqli_fetch_object($previos)) {
                            $comp_date[] = $fetch_date->period_date;
                        }

                        $pend_arr = array_diff($newNumbers, $comp_date);

                        if (empty($pend_arr)) {
                            $pend_from = "completed";
                        } else {
                            $pend_from = array_values($pend_arr)[0];
                        }
                    } else {
                        if (!empty($newNumbers)) {
                            $pend_from = array_values($newNumbers)[0];
                        }
                    }
                }
            }

            // Calculate next date
            $next_date = '';
            if ($last_dt != '0000-00-00') {
                if (!empty($arr) && array_values($arr)[0] == '0' && !empty($newNumbers) && array_values($newNumbers)[0] == '0') {
                    $next_date = '0000-00-00';
                } else {
                    $next_arr = array_diff($arr, $newNumbers);

                    if (empty($next_arr)) {
                        $next_date = "completed";
                    } else {
                        $next_date = array_values($next_arr)[0];
                    }
                }
            }

            // Prepare display values
            $approve_btn = '';
            $issue_btn = '';
            
            if ($last_dt != '0000-00-00') {
                $approve_btn = '<a href="add_bill_conversion.php?p_id=' . $p_id . '&sub_id=' . $s_id . '&habitat=' . $habitatname . '&unit=' . $qty . '" style="text-decoration:none;" class="btn btn-success btn-xs"><b>APPROVE</b></a>';
                $issue_btn = '<a href="../manage_complaints/complaints_all.php?p_id=' . $p_id . '&sub_id=' . $s_id . '&habitat=' . $habitatname . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>ISSUE</b></a>';
            }

            $display_last_dt = ($last_dt != '0000-00-00') ? date('d-m-Y', strtotime($last_dt)) : '';
            $display_pend_from = ($pend_from && $pend_from != 'completed' && $pend_from != '0000-00-00') ? date('d-m-Y', strtotime($pend_from)) : $pend_from;
            $display_next_date = ($next_date && $next_date != 'completed' && $next_date != '0000-00-00') ? date('d-m-Y', strtotime($next_date)) : $next_date;
            $display_last_dur = ($last_dur != '0000-00-00') ? date('d-m-Y', strtotime($last_dur)) : '';

            $output .= '
            <tr>
                <td>' . $j . '</td>
                <td>' . $distname . '</td>
                <td>' . $blockname . '</td>
                <td>' . $gpname . '</td>
                <td>' . $villagename . '</td>
                <td>' . $habitatname . '</td>
                <td>' . $qty . '</td>
                <td>' . $display_last_dt . '</td>
                <td>' . $count_all . '</td>
                <td>' . $UCBP . '</td>
                <td>' . $UCP . '</td>
                <td>' . $pend_count . '</td>
                <td>' . $amount_total . '</td>
                <td>' . $status . '</td>
                <td>' . $display_pend_from . '</td>
                <td></td>
                <td>' . $display_next_date . '</td>
                <td>' . $display_last_dur . '</td>
                <td>' . $approve_btn . '</td>
                <td>' . $issue_btn . '</td>

                <!-- ADD THESE HIDDEN INPUT FIELDS FOR CALCULATIONS -->
                <input type="hidden" class="period" value="' . $count_all . '">
                <input type="hidden" class="ucbp" value="' . $UCBP . '">
                <input type="hidden" class="ucp" value="' . $UCP . '">
                <input type="hidden" class="upb" value="' . $pend_count . '">
                <input type="hidden" class="amount" value="' . str_replace(',', '', $amount_total) . '">
            </tr>';
            
            $j++;
        }
    } else {
        $output .= '<tr><td colspan="20" style="color:red;"><center>Record Not Found</center></td></tr>';
    }

    $end = $limit * $page;
    $string = "Showing " . ($start + 1) . " to " . $end . " of " . $total_data . " entries";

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
