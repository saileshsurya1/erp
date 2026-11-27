<?php
// CORRECTED VERSION OF THE NEW CODE
// This fixes the calculation mismatches found

require_once('../../auth.php');
require_once('../../config.php');

$action = $_REQUEST['action'];
if ($action == "project_billing") {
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

    $org = $_POST['org'];
    $prj_id = $_POST['p_id'];
    $sub_id = $_POST['sub_id'];
    $sts = $_POST['sts'];
    $searchall = trim($_POST['searchall']);

    if ($org != "") {
        $wherecon .= "AND o.organisation='$org' ";
    }
    if ($prj_id != "") {
        $wherecon .= "AND x.pname='$prj_id' ";
    } else if ($sub_id != "") {
        $wherecon .= "AND y.spname='$sub_id' ";
    } else {
        $wherecon .= "";
    }

    if ($searchall != '') {
        $wherecon .= " AND (
                o.organisation LIKE '%$searchall%' OR
                x.pname LIKE '%$searchall%' OR 
                y.spname LIKE '%$searchall%'
            )";
    }

    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` ASC";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }

    $test = "SELECT x.*,x.id AS xid, 
                    y.*, y.id AS yid,
                    o.*
                FROM 
                    prj_project x
                LEFT JOIN 
                    prj_subproject y ON x.id = y.pid
                LEFT JOIN 
                 `prj_organisation` o ON x.ptype_org = o.id
                WHERE 
                    x.ptype = 'EPC' 
                    AND x.status = '1' 
                    AND y.status = '1' $wherecon $order_by ";

    $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
    $result1 = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result1);
    $result = mysqli_query($con, $filter_query);

    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($result)) {
            $xid = $fetchp->xid;
            $yid = $fetchp->yid;
            $org = $fetchp->organisation;
            $prj_nm = $fetchp->pname;
            $subprj_nm = $fetchp->spname;
            
           
            $unit = mysqli_query($con, "SELECT 
                        x.*, 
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
                        x.project_name = '$xid' 
                        AND y.sp_name = '$yid'");
                        
            if (mysqli_num_rows($unit) > 0) {
                $last_no = mysqli_query($con, "SELECT 
                        x.*, 
                        x.id AS xid,  
                        y.*, 
                        z.*, 
                        z.id AS zid,
                        SUM(z.qty) AS zqty
                    FROM 
                        prj_order x
                    LEFT JOIN 
                        prj_order_details y ON x.unique_id = y.unique_id
                    LEFT JOIN 
                        prj_order_add z ON x.unique_id = z.unique_id
                    WHERE 
                        x.project_name = '$xid' 
                        AND y.sp_name = '$yid' ");

                $fetch_u = mysqli_fetch_object($last_no);
                $unit = $fetch_u->zqty;
            } else {
                $qty = mysqli_query($con, "SELECT *, id as zid, SUM(raise_unit) as untall FROM `main_prj_add` WHERE `project_id` = '$xid' AND `subprj_id` = '$yid'");
                if (mysqli_num_rows($qty) > 0) {
                    $fetch_u = mysqli_fetch_object($qty);
                    $unit = $fetch_u->untall;
                    
                } else {
                    $unit = 0;
                }
            }
            
            
            $prj_data = mysqli_query($con, "SELECT 
                                x.*, x.id AS xid, y.*, z.*, z.id AS zid 
                                FROM prj_order x
                                JOIN prj_order_details y ON x.unique_id = y.unique_id
                                JOIN prj_order_add z ON x.unique_id = z.unique_id
                                WHERE x.project_name = '$xid' 
                                AND y.sp_name = '$yid' ");

            if (mysqli_num_rows($prj_data) > 0) {
                $get_data = mysqli_query($con, "SELECT 
                            x.*, x.id AS xid, y.*, z.*, z.id AS zid 
                            FROM prj_order x
                            JOIN prj_order_details y ON x.unique_id = y.unique_id
                            JOIN prj_order_add z ON x.unique_id = z.unique_id
                            WHERE x.project_name = '$xid' 
                            AND y.sp_name = '$yid' ");
                $check = '1';
            } else {
                $get_data = mysqli_query($con, "SELECT * 
                                    FROM main_prj_add 
                                    WHERE project_id = '$xid' 
                                    AND subprj_id = '$yid' 
                                    AND status = '1'
                                ");
                $check = '2';
            }

            
            $ucbp_total = 0;
            $UCB = 0;
            $pend_count = 0;
            $amount_total = 0;
            $mode = '';
            $cmc_per = '';

            if (mysqli_num_rows($get_data) > 0) {
                $a = 1;
                while ($fetch_detail = mysqli_fetch_object($get_data)) {
                    $qty =  $fetch_detail->qty;

                    $last = mysqli_query($con, "SELECT y.date, z.completion_date
                                                    FROM main_prj x
                                                    JOIN main_prj_details y ON x.id = y.p_id
                                                    JOIN main_valuation_add z ON z.project_id = x.project AND z.subproject_id = x.sub_project
                                                    WHERE x.project = '$xid'
                                                    AND x.sub_project = '$yid'
                                                    AND y.habitat = '$fetch_detail->habitatname'
                                                    AND x.status = '1'
                                                    ORDER BY y.id DESC
                                                    LIMIT 1 ");

                    if (mysqli_num_rows($last) > 0) {
                        $fetch_last = mysqli_fetch_object($last);
                        $last_date = $fetch_last->date;
                    } else {
                        $last_i = mysqli_query($con, "SELECT x.start_date, y.completion_date
                                    FROM main_prj_add x
                                    JOIN main_valuation_add y 
                                    ON x.project_id = y.project_id 
                                    AND x.subprj_id = y.subproject_id
                                    WHERE x.project_id = '$xid'
                                    AND x.subprj_id = '$yid'
                                    AND x.habitatname = '$fetch_detail->habitatname'
                                    ORDER BY x.id DESC
                                    LIMIT 1");
                        if (mysqli_num_rows($last_i) > 0) {
                            $fetch_last = mysqli_fetch_object($last_i);
                            $last_date = $fetch_last->start_date;
                        }
                    }
                    
                    $mode_alt = mysqli_query($con, "SELECT mode, cmc_per FROM main_valuation_add WHERE `project_id`='$xid' AND `subproject_id` = '$yid' AND status = '1'");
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
                        
                        if ($today_date < $last_dur) {
                            if ($fetch_mode->mode == 'Monthly') {
                                $count = ($duration * 12) / 1;
                            } else if ($fetch_mode->mode == 'Quarterly') {
                                $count = ($duration * 12) / 3;
                            } else if ($fetch_mode->mode == 'Half Yearly') {
                                $count = ($duration * 12) / 6;
                            } else if ($fetch_mode->mode == 'Yearly') {
                                $count = ($duration * 12) / 12;
                            }

                            for ($j = 0; $j < $count; $j++) {
                                $date = new DateTime($last_date);
                                $date->modify('+' . $time_period . ' month');
                                $last_date = $date->format('Y-m-d');
                                $arr[] = $last_date;
                            }
                            $count_all = count($arr);
                            $arr_normal[] = $count_all;
                            $today_date = date('Y-m-d');
                        }
                    } else {
                        $last_dur = '0000-00-00';
                        $arr[] = 0;
                        $count_all = 0;
                        $arr_normal[] = 0;
                        $today_date = date('Y-m-d');
                    }

                    $newNumbers = array_filter(
                        $arr,
                        function ($value) use ($today_date) {
                            return ($value <= $today_date);
                        }
                    );

                    if (!empty($newNumbers)) {
                        $count = count($newNumbers);
                    } else {
                        $count = 0;
                    }
                    
                    if ($count != 0) {
                        $arr_period[] = $count;
                    } else {
                        $arr_period[] = 0;
                    }
                    
                    $ucpb = $count * $qty;

                    unset($arr);
                    unset($newNumbers);
                    $arr_total[] = $ucpb;
                }

                if (!empty($arr_total)) {
                    $ucbp_total = array_sum($arr_total);
                } else {
                    $ucbp_total = 0;
                }
                $a++;
            }

            if (mysqli_num_rows($get_data) > 0) {
                $converted = mysqli_query($con, "SELECT SUM(`conversion`) as sum_convert FROM `main_bill_conversion` WHERE `project_id` = '$xid' AND `subprj_id`= '$yid' AND status = '1'");

                if (mysqli_num_rows($converted) > 0) {
                    $total_convert = mysqli_fetch_object($converted);
                    $UCB = $total_convert->sum_convert ? $total_convert->sum_convert : 0;
                } else {
                    $UCB = 0;
                }
            }

            if (mysqli_num_rows($get_data) > 0) {
                $pend_count = $ucbp_total - $UCB;
            }

            if (mysqli_num_rows($get_data) > 0) {
                if (empty($arr_normal) || empty($arr_total)) {
                    $amount_total = "0";
                } else {
                    $amount1 = mysqli_query($con, "SELECT unit_value FROM main_valuation_add WHERE `project_id`='$xid' AND `subproject_id` = '$yid'");

                    if (mysqli_num_rows($amount1) > 0) {
                        $fetch_amount = mysqli_fetch_object($amount1);
                        $total_val = count($arr_normal);

                        for ($k = 0; $k < $total_val; $k++) {
                            $arr_normal_val = array_values($arr_normal)[$k];
                            $val = $fetch_amount->unit_value;
                            $amount_per = $val / $arr_normal_val;
                            $amount_total = $amount_per * $pend_count;
                        }
                        $amount_total = number_format($amount_total, 2);
                    } else {
                        $amount_total = "0";
                    }
                }
            }
            
            $mode_altss = mysqli_query($con, "SELECT mode, cmc_per FROM main_valuation_add WHERE `project_id`='$xid' AND `subproject_id` = '$yid' AND status = '1' GROUP BY subproject_id");

            if (mysqli_num_rows($mode_altss) > 0) {
                $fetch_modess = mysqli_fetch_object($mode_altss);
                $mode = $fetch_modess->mode;

                if (!empty($fetch_modess->cmc_per)) {
                    $cmc_per = $fetch_modess->cmc_per . ' years';
                } else {
                    $cmc_per = '';
                }
            }

            $details = '<a href="bill_conversion.php?p_id=' . $xid . '&sub_id=' . $yid . '" class="btn btn-primary btn-xs mb-1">Details</a>';

            $output .= '
            <tr>
                <td>' . $i . '</td>
                <td>' . $org . '</td>
                <td>' . $prj_nm . '</td>
                <td>' . $subprj_nm . '</td>
                <td>' . $unit . '</td>
                <td>' . $ucbp_total . '</td>
                <td>' . $UCB . '</td>
                <td>' . $pend_count . '</td>
                <td>' . $amount_total . '</td>
                <td>' . $mode . '</td>
                <td>' . $cmc_per . '</td>
                <td>' . '' . '</td>
                <td>' . $details . '</td>
            </tr>';
            
            
            unset($arr_normal);
            unset($arr_period);
            unset($arr_total);
            
            $i++;
        }
    } else {
        $output .= '<tr><td colspan="13" style="color:red;"><center>Record Not Found</center></td></tr>';
    }

    // Pagination code remains the same...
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
