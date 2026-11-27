<?php
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../approvalmatrixfunction.php');
   

   $action = $_REQUEST['action'];
    if ($action == "tender_size") {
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

        $tender_size = $_POST['tendersize'];
        $createby = $_POST['created_id'];
        $from_dt = $_POST['from_dt'];
        $to_dt = $_POST['to_dt'];
        $searchall = trim($_POST['searchall']);

        if ($tender_size != "") {
            $wherecon .= "AND x.id = '$tender_size' ";
        }
        if ($createby != "") {
            $wherecon .= "AND x.created_by='$createby' ";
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
                        x.tender_size LIKE '%$searchall%' OR
                        m.fullname LIKE '%$searchall%' 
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
        
       $test = "SELECT x.id,x.tender_size,x.created_by,x.created_on,m.fullname FROM mstr_tendersize x LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE x.status = '1' $wherecon $order_by";


        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);

        if ($total_data > 0) {
           $i = $start + 1;
            while($fetch = mysqli_fetch_object($result)){
                $main_id = $fetch->id;
                $tender_size = $fetch->tender_size;
                $created_by = $fetch->created_by;
                $created_bynm = getAllemployeedetails($con, $created_by);
                $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));


                $view_html = '<a href="view_tendersize.php?id='.$main_id.'"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i>View</button></a>';
                $edit_html =  '<a href="add_tendersize.php?id='.$main_id.'"><button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>'  ;

                $output .= '
                <tr>
                    <td>' . $i . '</td>
                    <td>' . $tender_size .'</td>
                    <td>' . $created_bynm .'</td>
                    <td>' . $created_on .'</td>
                    <td>' .$view_html.' '.$edit_html.' </td>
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