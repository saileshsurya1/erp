<?php
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../approvalmatrixfunction.php');

   $prj_id = $_POST['prj_id'];
   $subprj_id = $_POST['subprj_id'];
   $habitat = $_POST['habitat'];

   $action = $_REQUEST['action'];
    if ($action == "view_handover") {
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
        $all_data_arr = array();

      
       

        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.`id` desc";
        } else {
            $order_by = " ORDER BY " . $col . ' ' . $ord;
        }
        
        $test = "SELECT x.*,y.* FROM main_prj_details x LEFT JOIN main_prj y ON y.id = x.p_id WHERE y.project = '$prj_id' AND y.sub_project = '$subprj_id' AND x.habitat = '$habitat' AND x.status='1' $order_by";


        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit; 
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);

        if ($total_data > 0) {
           $i = $start + 1;
            while($fetch = mysqli_fetch_object($result)){
                $unique_id = $fetch->unique_id;
                $created_on = date('d-m-Y ', strtotime($fetch->date));
                $raise = $fetch->raise_unit;
                
                $hand_over = mysqli_query($con,"SELECT sum(accept)as accept FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$habitat' AND `unique_id` = '$unique_id'AND status='1'" );
                if(mysqli_num_rows($hand_over)>0){
                    $fetch_handover = mysqli_fetch_object($hand_over);
                    $accept = $fetch_handover->accept;
                }else{
                    $accept = 0;
                }
 
                $review = mysqli_query($con,"SELECT sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$habitat' AND `unique_id` = '$fetch->unique_id' AND status='1'");
                if(mysqli_num_rows($review)>0){
                    $fetch_review = mysqli_fetch_object($review);
                    $review =$fetch_review->sum_review;
                }else{
                    $review = "0";
                }

                $pending = $raise-($accept + $review);

                $file_array = $fetch->comp_cert;
                $array = explode(",", $file_array);

                $file_html = "<ul>";

                foreach($array as $value){
                    if($value != ""){
                        $file_html .= '<li><a href="../att_doc/'.$value.'" target="_blank">'.$value.'</a></li>';
                    }
                }

                $file_html .= "</ul>";
              

                $output .= '
                <tr>
                    <td>' . $i . '</td>
                    <td>' . $created_on . '</td>
                    <td>' . $raise .'</td>
                    <td>' . $accept .'</td>
                    <td>' . $review .'</td>
                    <td>' . $pending .'</td>
                    <td>' . $file_html .'</td>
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