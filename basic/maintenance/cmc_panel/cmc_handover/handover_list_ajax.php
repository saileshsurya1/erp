<?php
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../approvalmatrixfunction.php');
   

   $action = $_REQUEST['action'];
    if ($action == "cmc_handover") {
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

        $prj_id = $_POST['p_id'];
        $subp_id = $_POST['sub_id'];
        $from_dt = $_POST['from_dt'];
        $to_dt = $_POST['to_dt'];
        $searchall = trim($_POST['searchall']);

        if ($prj_id != "") {
            $wherecon .= "AND x.project = '$prj_id' ";
        }
        
        if ($subp_id != "") {
            $wherecon .= "AND x.sub_project = '$subp_id' ";
        }
        

        if ($from_dt != '' && $to_dt != '') {
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND (date(x.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "')";
        }
        
        if ($searchall != '') {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $searchall);
                if ($date !== false) {
                    $searchall1 = $date->format('Y-m-d');
                    $wherecon .= " AND (date(x.created_on) = '" . $searchall1 . "')";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                        p.pname LIKE '%$searchall%' OR
                        sp.spname LIKE '%$searchall%' 
                    )";
            }
        }

        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.`id` desc";
        } else {
            $order_by = " ORDER BY " . $col . ' ' . $ord;
        }
        
        $test = "SELECT x.id,x.project,x.sub_project,p.pname,sp.spname,x.created_on FROM  main_prj x INNER JOIN main_prj_details y ON x.unique_id = y.unique_id INNER JOIN prj_project p ON p.id = x.project INNER JOIN prj_subproject sp ON sp.id = x.sub_project $wherecon GROUP BY x.sub_project  $order_by";


        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);

        if ($total_data > 0) {
           $i = $start + 1;
            while($fetch = mysqli_fetch_object($result)){
                $prj_id = $fetch->project;
                $subprj_id = $fetch->sub_project;
                $prj_nm = $fetch->pname;
                $subprj_nm = $fetch->spname;
                $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));

                
                $last_no = mysqli_query($con, "SELECT x.id AS xid, z.id AS zid, SUM(z.qty) AS zqty FROM prj_order x LEFT JOIN prj_order_details y ON x.unique_id = y.unique_id LEFT JOIN prj_order_add z ON x.unique_id = z.unique_id WHERE x.project_name = '".$prj_id."' AND y.sp_name = '".$subprj_id."' ");
                $fetch_u = mysqli_fetch_object($last_no);
                $unit = $fetch_u->zqty;

                $chk_ttl = mysqli_query($con, "SELECT  x.id, SUM(x.raise_unit) AS total_raise_unit FROM main_prj_details x LEFT JOIN main_prj y ON x.p_id = y.id WHERE 
                y.project = '$prj_id' AND y.sub_project = '$subprj_id' ");
                $fetch_tttl = mysqli_fetch_object($chk_ttl);
                $total_raise_unit = $fetch_tttl->total_raise_unit;

                // Units currently sitting "under review" (not yet accepted/handovered)
                $chk_review = mysqli_query($con, "SELECT SUM(review) AS total_review 
                    FROM main_accept 
                    WHERE p_id = '$prj_id' AND s_id = '$subprj_id' AND status = '1' ");
                $fetch_review = mysqli_fetch_object($chk_review);
                $total_review =  $fetch_review->total_review ;

                // Net raised = raw raise total minus whatever is still just "in review" / not finalized
                $total_raise_unit = $total_raise_unit - $total_review;

                $pending = $unit - $total_raise_unit;

                $view_html = '<a href="cmc_handover_dlts.php?pid='.$prj_id.'&sub_id='.$subprj_id.'">
                    <button type="button" class="btn btn-primary btn-xs mb-1">
                    <i class="fa-solid fa-eye"></i>View</button></a>';

                $output .= '
                <tr>
                    <td>' . $i . '</td>
                    <td>'. $prj_nm .'</td>
                    <td>'. $subprj_nm .'</td>
                    <td>' . $unit . '</td>
                    <td>' . $total_raise_unit .'</td>
                    <td>' . $pending .'</td>
                    <td>' . $created_on .'</td>
                    <td>'.$view_html.' </td>
                </tr>';
                $i++;
            }
        } else {
           $output .= '<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
        
        $end = $limit * $page;
        $string = "Showing " . $start  . " to " . $end . " of " . $total_data . " entries";
        if($total_data > 0){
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
                                </li>';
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