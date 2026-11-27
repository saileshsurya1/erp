<?php //require_once('../../auth.php');
require_once('../../config.php');

$action = $_REQUEST['action'];
//print_r($_POST); exit();
if ($action == "job_status") {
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
    $wherecon = "";
    $wherecon1 = "";
    $all_data_arr = array();

    $vendor_name = $_POST['vendor_name'];
    $project = $_POST['project'];
    $subproject = $_POST['subproject'];
    $job_id = $_POST['job_id'];
    $menuid = $_POST['menuid'];
    $from_dt = $_POST['from_dt'];
    $to_dt = $_POST['to_dt'];
    $searchall = trim($_POST['srch_input_all']);
    $tab_listdata =  $_POST['tab_listdata'];

    if ($vendor_name != "") {
        $wherecon .= "AND a.id = '$vendor_name'";
    } else if ($project != "") {
        $wherecon .= "AND z.id ='$project'";
    } else if ($subproject != "") {
        $wherecon .= "AND f.id ='$subproject'";
    } else if ($job_id != "") {
        $wherecon .= "AND x.jon ='$job_id'";
    } else {
        $wherecon .= "";
    }

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND date(x.`jondt`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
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
                $wherecon .= " AND (DATE(x.jondt) = '$searchall1')";

                $is_date = true;
                break;
            }
        }
        if (!$is_date) {

            $wherecon .= " AND (
                    x.jon LIKE '%$searchall%' OR
                    z.pname LIKE '%$searchall%' OR 
                    f.spname LIKE '%$searchall%' OR 
                    a.vendor_name LIKE '%$searchall%' OR   
                    g.total_amnt LIKE '%$searchall%' 
                    
                )";
        }
    }

    if ($tab_listdata == "running") {
        $wherecon1 .= " AND x.`jo_status` ='0' ";
    } else if ($tab_listdata == "cancelled") {
        $wherecon1 .= " AND x.`jo_status` ='1' ";
    } else if ($tab_listdata == "closed") {
        $wherecon1 .= " AND x.`jo_status` ='2' ";
    } else if ($tab_listdata == "completed") {
        $wherecon1 .= "AND x.`jo_status` ='4' ";
    } else {
        $wherecon1 .= " AND x.`jo_status` ='0' ";
    }

    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }

    $test = "SELECT
    z.pname, 
    f.spname,
    a.vendor_name as vndrnm,
    g.total_amnt,
    x.*, 
    y.*
FROM 
    prj_joborder_req x 
    LEFT JOIN prj_joborder_req_dtls g ON x.uniqval = g.uniqcode  
    LEFT JOIN prj_dpr_subwork y ON x.jon = y.jo_no  
    LEFT JOIN prj_dpr_work w ON y.unique_id = w.unique_id
    LEFT JOIN prj_project z ON x.proj_id = z.id 
    LEFT JOIN prj_subproject f ON g.sub_proj_id = f.id 
    LEFT JOIN prj_vendor a ON x.vendor = a.id   
WHERE 
    x.first_stage_approve='1' 
    AND x.second_stage_approve='1' 
    AND x.jon!='' 
    $wherecon  $wherecon1
    GROUP BY x.jon 
    $order_by  ";

    $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;

    $result1 = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result1);
    $result = mysqli_query($con, $filter_query);

    if ($total_data > 0) {
        $i = $start + 1;
        // Initialize counter
        $output = '';

        if ($result->num_rows > 0) {
            $i = 1; // Initialize counter

            while ($row = mysqli_fetch_object($result)) {
                $uniqval = $row->uniqval;
                // $vnd_id = $row->vendor;
                $first_stage_approve = $row->first_stage_approve;
                $jon_cancel_first_stage = $row->jon_cancel_first_stage;
                $jon_cancel_sec_stage = $row->jon_cancel_sec_stage;
                $second_stage_approve = $row->second_stage_approve;
                $first_stage_approve_by = $row->first_stage_approve_by;
                $second_stage_approve_by = $row->second_stage_approve_by;
                // $jondt = $row->jondt;
                $raise = $row->raise_reqs;
                $jon = $row->jon;

                // Fetch total value from job order details
                $ssq = mysqli_query($con, "SELECT sub_proj_id, COALESCE(SUM(total), 0) as tot FROM prj_joborder_req_dtls WHERE uniqcode='$uniqval'");
                $ro = mysqli_fetch_object($ssq);
                $totval = $ro->tot;
                $subproj = $ro->sub_proj_id;

                // Fetch work value from prj_dpr_subwork
                $get_result = mysqli_query($con, "SELECT `work_value` FROM `prj_dpr_subwork` WHERE jo_no ='$jon'");
                $get_data = mysqli_num_rows($get_result);

                $val = "PENDING"; // Default status

                if ($get_data > 0) {
                    $resw = mysqli_query($con, "SELECT COALESCE(SUM(`work_value`), 0) as work FROM `prj_dpr_subwork` WHERE `jo_no`='$jon'")
                        or die(mysqli_error($con));
                    $reswq = mysqli_fetch_object($resw);
                    $get_workv = $reswq->work;

                    // Determine job order status
                    // $val = ($get_workv == $totval) ? "COMPLETE" : "INPROGRESS";
                    if ($get_data > 0) {
                        if ($get_workv == $totval) {
                            $val = '<span style="color: green; font-weight: bold;">COMPLETE</span>';
                        } else {
                            $val = '<span style="color: orange; font-weight: bold;">INPROGRESS</span>';
                        }
                    }
                    
                }
                

                // Table Row Output
                $output .= '<tr>
                    <td>' . $i . '</td>  
                    <td>' . date('d-m-Y', strtotime($row->jondt)) . '</td>                  
                    <td>' . $jon . '</td>
                    <td>' . $row->pname . '</td>
                    <td>' . $row->spname . '</td>
                    <td>' . $row->vndrnm . '</td>
                    <td>' . $totval . '</td>
        
                    <td class="text-center">
                        ' . ($row->jo_status == '0' ? '<span style="color:rgb(30, 143, 54);">' . $val . '</span>' : 
                        ($row->jo_status == '1' ? '<span style="color:rgb(241, 62, 12);">Cancelled</span>' : 
                        ($row->jo_status == '2' ? '<span style="color:rgb(226, 19, 174);">Closed</span>' : 
                        ($row->jo_status == '4' ? '<span style="color:rgb(27, 14, 207);">Completed</span>' :
                         '<span style="color: #6c757d;">Unknown</span>')))) . '
                    </td>
          
                    <td class="text-center">
                        <a href="job_order_report.php?id=' . $jon . '" class="btn btn-success btn-xs m-1">View</a>';
            
                
                    // Cancel Request Logic
                    if ($raise != "0") {
                        if ($jon_cancel_first_stage == '0' && $jon_cancel_sec_stage == '0') {
                            $output .= '<a href="javascript:void(0);" class="btn btn-info btn-xs"><b>Cancel request generated</b></a>';
                        } elseif ($jon_cancel_first_stage == '1' && $jon_cancel_sec_stage == '1') {
                            $output .= '<a href="javascript:void(0);" class="btn btn-info btn-xs"><b>Cancel request Approved</b></a>';
                        } elseif ($jon_cancel_first_stage == '2' || $jon_cancel_sec_stage == '2') {
                            $output .= '<a href="javascript:void(0);" class="btn btn-info btn-xs"><b>Cancel request Rejected</b></a>';
                        } elseif ($jon_cancel_first_stage == '1' && $jon_cancel_sec_stage == '0') {
                            $output .= '<a href="javascript:void(0);" class="btn btn-info btn-xs"><b>Cancel request Pass</b></a>';
                        } 
                } else {
                    $output .= '<a href="job_order_cancelform.php?jid=' . $jon . '" style="text-decoration:none;" class="btn btn-info btn-xs m-1"><b>  Cancel Request</b></a>';
                }

                $output .= '</td></tr>';

                $i++; // Increment row counter
            }
        }
    } else {
        $output .= '<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
    }

    //echo $table_data;
    //echo $count_num ;
    //changes end here 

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

    //$response["tbl"] = $d;
    //$response["tbl"] = $query ;
    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
}
