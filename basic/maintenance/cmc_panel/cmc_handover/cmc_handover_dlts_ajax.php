<?php
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../approvalmatrixfunction.php');

   $prj_id = $_POST['prj_id'];
   $subprj_id = $_POST['subprj_id'];

   $action = $_REQUEST['action'];
    if ($action == "handover_dlts") {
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

        $state = $_POST['state'];
        $dist = $_POST['dist'];
        $block = $_POST['block'];
        $gp = $_POST['gp'];
        $habit = $_POST['habit'];
        $searchall = trim($_POST['searchall']);

        if ($state != "") {
            $wherecon .= "AND y.state = '$state' ";
        }
        if ($dist != "") {
            $wherecon .= "AND y.dist = '$dist' ";
        }
        if ($block != "") {
            $wherecon .= "AND y.block = '$block' ";
        }
        if ($gp != "") {
            $wherecon .= "AND y.gp='$gp' ";
        }
        if ($habit != "") {
            $wherecon .= "AND y.habitat='$habit' ";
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
                        s.sname LIKE '%$searchall%' OR
                        d.distname LIKE '%$searchall%' OR
                        b.blockname LIKE '%$searchall%' OR
                        g.gpname LIKE '%$searchall%' OR
                        y.habitat LIKE '%$searchall%' OR
                        y.unit_no LIKE '%$searchall%' OR
                        y.complet_unit LIKE '%$searchall%' 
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
        
        $test = "SELECT x.id,x.project,x.sub_project,p.pname,sp.spname,s.sname,d.distname,b.blockname,g.gpname,y.habitat,y.unit_no,y.complet_unit,y.tr_st, y.tr_comp,y.p_id FROM main_prj x LEFT JOIN main_prj_details y ON x.id = y.p_id LEFT JOIN prj_project p ON p.id = x.project LEFT JOIN prj_subproject sp ON sp.id = x.sub_project LEFT JOIN prj_district d ON d.id = y.dist LEFT JOIN prj_block b ON b.id = y.block LEFT JOIN prj_gpanchayat g ON g.id = y.gp LEFT JOIN prj_state s ON s.id = y.state  WHERE x.project = '$prj_id' AND x.sub_project = '$subprj_id' $wherecon AND y.status = '1' GROUP BY y.habitat  $order_by";


       $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);

        if ($total_data > 0) {
           $i = $start + 1;
            while($fetch = mysqli_fetch_object($result)){
                $row_id = $fetch->p_id;
                $prj_id = $fetch->project;
                $subprj_id = $fetch->sub_project;
                $prj_nm = $fetch->pname;
                $subprj_nm = $fetch->spname;
                $state_nm = $fetch->sname;
                $dist_nm = $fetch->distname;
                $blk_nm = $fetch->blockname;
                $gp_nm = $fetch->gpname;
                $habit_nm = $fetch->habitat;
                $total_unit = $fetch->unit_no;
                $comp_unit = $fetch->complet_unit;

                $comp = mysqli_query($con, "SELECT SUM(`raise_unit`) AS raise_unit FROM  main_prj_details WHERE habitat = '$habit_nm' AND p_id= '$row_id' AND status='1'");
                $total_comp = mysqli_fetch_object($comp);
                $raise_unit = $total_comp->raise_unit;

                $hand_over = mysqli_query($con,"SELECT sum(accept) as sum_accept FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$habit_nm'AND status='1'");
                if(mysqli_num_rows($hand_over)>0){
                    $fetch_handover = mysqli_fetch_object($hand_over);
                    $handovered = $fetch_handover->sum_accept;
                }

                $review = mysqli_query($con,"SELECT sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$habit_nm'AND status='1'");
                if(mysqli_num_rows($review)>0){
                    $fetch_review = mysqli_fetch_object($review);
                    $review =$fetch_review->sum_review;
                }else{
                    $review = "0";
                }

                $acpt_pending = $raise_unit-($handovered+$review);
                $pending_raise = $total_unit - $handovered - $acpt_pending;

                
                
                $view_html = '<a href="view_handover.php?pid='.$prj_id.'&sub_id='.$subprj_id.'&habitat='.$habit_nm.'">
                    <button type="button" class="btn btn-primary btn-xs mb-1">
                    <i class="fa-solid fa-eye"></i>View</button></a>';

                $output .= '
                <tr>
                    <td>' . $i . '</td>
                    <td>' . $state_nm . '</td>
                    <td>' . $dist_nm . '</td>
                    <td>' . $blk_nm .'</td>
                    <td>' . $gp_nm .'</td>
                    <td>' . $habit_nm .'</td>
                    <td>' . $total_unit .'</td>
                    <td>' . $comp_unit .'</td>
                    <td>' . $raise_unit .'</td>
                    <td>' . $handovered .'</td>
                    <td>' . $review .'</td>
                    <td>' . $acpt_pending .'</td>
                    <td>' . $pending_raise .'</td>
                    <td>' . ($fetch->tr_st != '' ? $fetch->tr_st : '') .'</td>
                    <td>' . ($fetch->tr_comp != '' ? $fetch->tr_comp : '') .'</td>
                    <td>' . ($handovered == $raise_unit ? 'Approved' : 'Pending') .'</td>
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