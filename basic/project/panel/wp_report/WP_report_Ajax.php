<?php
require_once('../../../auth.php');
require_once('../../../config.php');
// include_once('../../../approvalmatrixfunction.php');
//echo mysqli_error($con);
$action = $_REQUEST['action'];
//print_r($_POST); exit();
if ($action == "wp_report") {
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

    $output = "";
    $output1 = "";
    $wherecon = "";
    $wherecon1 = "";
    $all_data_arr = array();

    $creator = $_POST['creator'];
    $vendor_name = $_POST['vendor_name'];
    $project = $_POST['project'];
    $subproject = $_POST['subproject'];
    $job_id = $_POST['job_id'];
    $dist_name = $_POST['dist_name'];
    $habitat_name = $_POST['habitat_name'];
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
        $wherecon .= "AND t.id='$job_id' ";
    } else if ($dist_name != "") {
        $wherecon .= "AND h.id='$dist_name' ";
    } else if ($habitat_name != "") {
        $wherecon .= "AND y.habitat='$habitat_name' ";
    }
     //created id 
    // else if ($creator != "") {
    //     $wherecon .= "AND x.created_by='$creator' ";
    // }
    else {
        $wherecon .= "";
    }

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND date(x.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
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
                $wherecon .= " AND (DATE(x.created_on) = '$searchall1' 
                              OR DATE(k.dpr_date) = '$searchall1')
                              ";


                $is_date = true;
                break;
            }
        }

        if (!$is_date) {

            $wherecon .= " AND (
                    z.pname LIKE '%$searchall%' OR 
                    f.spname LIKE '%$searchall%' OR 
                    k.dpr_date LIKE '%$searchall%' OR 
                    h.distname LIKE '%$searchall%' OR
                    y.habitat LIKE '%$searchall%' OR
                    x.created_on LIKE '%$searchall%' OR   
                    d.fullname LIKE '%$searchall%' OR   
                    a.vendor_name LIKE '%$searchall%' OR   
                    y.jo_no LIKE '%$searchall%' OR   
                    e.uom LIKE '%$searchall%' OR    
                    y.cmplt_unit LIKE '%$searchall%' OR     
                    y.total_unit LIKE '%$searchall%' OR        
                    e.alias_name LIKE '%$searchall%' OR        
                    y.work_value LIKE '%$searchall%'    
                )";
        }
    }
     if ($tab_listdata == "pending_tab") {

        $wherecon1 .= " AND x.`approve`='0'";
    }else{
        $wherecon1 .= " AND x.`approve`='1'";
    }
    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }

        $test = " SELECT DISTINCT 
                        z.pname, 
                        f.spname, 
                        e.alias_name, 
                        e.uom, 
                        x.created_on AS report_date, 
                        d.fullname, 
                        a.vendor_name AS vanm, 
                        k.dpr_date, 
                        h.distname, 
                        y.* 
                            FROM 
                                prj_dpr_work x 
                                LEFT JOIN prj_dpr_subwork y ON x.unique_id = y.unique_id 
                                LEFT JOIN prj_dpr k ON x.last_dpr_id = k.id 
                                LEFT JOIN prj_district h ON y.did = h.id 
                                LEFT JOIN prj_project z ON y.project_name = z.id 
                                LEFT JOIN mstr_emp d ON x.report_submit_by = d.id 
                                LEFT JOIN prj_subproject f ON y.sub_prj_id = f.id 
                                LEFT JOIN prj_vendor a ON y.vendor_name = a.id 
                                LEFT JOIN prj_sub_bms e ON y.sub_work = e.id 
                                LEFT JOIN prj_joborder_req t ON y.jo_no = t.jon 
                            WHERE 
                                x.status = '1'  $wherecon  $wherecon1  $order_by ";


    $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;

    $result1 = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result1);
    $result = mysqli_query($con, $filter_query);


    if ($total_data > 0) {

        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($result)) {

            $output .= '<tr>
                            <td>'.$i.'</td>
                            <td>' . date('d-m-Y', strtotime($fetchp->dpr_date)) . '</td>
                            <td>' . date('d-m-Y H:i:s A', strtotime($fetchp->report_date)) . '</td>
                            <td>'.$fetchp->fullname.'</td>
                            <td>'.$fetchp->pname.'</td>
                            <td>'.$fetchp->spname.'</td>
                            <td>'.$fetchp->distname.'</td>
                            <td>'.$fetchp->habitat.'</td>
                            <td>'.$fetchp->vanm.'</td>
                            <td>'.$fetchp->jo_no.'</td>
                            <td>'.$fetchp->alias_name.'</td>
                            <td>'.$fetchp->uom.'</td>
                            <td>'.$fetchp->no_of_labour.'</td>
                     <td>';
                
             $qry = mysqli_query($con, "SELECT SUM(y.`qty`) as asqty FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` =  '$fetchp->vendor_name' AND x.`unique_id` = y.`unique_id` AND y.`habitat` = '$fetchp->habitat' AND y.`bms` = '$fetchp->sub_work' and x.`vendor_jo`='$fetchp->jo_no' ");
                $ftch_qry = mysqli_fetch_object($qry);
                $output .= $ftch_qry->asqty;
            
            $output .= '</td>
                <td>';
            
                $selb = "SELECT y.`total`, y.`qty` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`jon` = '$fetchp->jo_no' AND x.`uniqval` = y.`uniqcode` AND y.`bm` ='$fetchp->sub_work' AND x.`first_stage_approve` = '1' AND x.`second_stage_approve` = '1'";
                $resb = mysqli_query($con, $selb);
                $fetc = mysqli_fetch_object($resb);
                $output .= $fetc->total / $fetc->qty;
            
            $output .= '</td>
                <td>'.$fetchp->wrkng_unit.'</td>
                <td>'.$fetchp->work_percent.'</td>
                <td>';
            
                $wrkvalqry = mysqli_query($con, "SELECT SUM(a.work_value) as work_value FROM prj_dpr_subwork a WHERE a.sub_work='$fetchp->sub_work' AND a.jo_no='$fetchp->jo_no' AND a.status='1' AND a.activity LIKE '%Completed%' ");
                $wrkvalress = mysqli_fetch_assoc($wrkvalqry);
                $avwrkval = $wrkvalress['work_value'];
            
                if (is_null($avwrkval)) {
                    $wrkvalqry2 = mysqli_query($con, "SELECT SUM(a.work_value) as work_value FROM prj_dpr_subwork a WHERE a.sub_work='$fetchp->sub_work' AND a.jo_no='$fetchp->jo_no' AND a.status='1' ");
                    $wrkvalress2 = mysqli_fetch_assoc($wrkvalqry2);
                    $avwrkval = $wrkvalress2['work_value'];
                }
            
                $output .= $fetchp->work_value;
            
            $output .= '</td>
                <td>'.$fetchp->work_remark.'</td>
            </tr>';
            $i++;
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
?>