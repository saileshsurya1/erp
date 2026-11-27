<?php
require_once('../../auth.php');
require_once('../../config.php');

$action = $_REQUEST['action'];
//print_r($_POST); exit();
if ($action == "consumption_report") {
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

    // $creator = $_POST['creator'];
    $vendor_name = $_POST['vendor_name'];
    $material_name = $_POST['material_name'];
    $project = $_POST['project'];
    $subproject = $_POST['subproject'];
    $state_name = $_POST['state_name'];
    $dist_name = $_POST['dist_name'];
    $habitat_name = $_POST['habitat_name'];
    $job_id = $_POST['job_id'];
    $block_name = $_POST['block_name'];
    $gpname = $_POST['gpname'];
    $vg_name = $_POST['vg_name'];
    $consumption_by = $_POST['created_by'];
    $from_dt = $_POST['from_dt'];
    $to_dt = $_POST['to_dt'];
    $searchall = trim($_POST['search_input_all']);
    $tab_listdata =  $_POST['tab_listdata'];


    if ($vendor_name != "") {
        $wherecon .= "AND prj_vendor.id = '$vendor_name'";
    }else if ($material_name != "") {
        $wherecon .= "AND prj_material.id = '$material_name'";
    }else if ($project != "") {
        $wherecon .= "AND prj_project.id ='$project'";
    } else if ($subproject != "") {
        $wherecon .= "AND prj_subproject.id ='$subproject'";
    } else if ($state_name != "") {
        $wherecon .= "AND prj_state.id='$state_name' ";
    } else if ($dist_name != "") {
        $wherecon .= "AND prj_district.id='$dist_name' ";
    } else if ($habitat_name != "") {
        $wherecon .= "AND prj_dpr_subwork.habitat='$habitat_name' ";
    }else if ($job_id != "") {
        $wherecon .= "AND prj_joborder_req.id='$job_id' ";
    }else if ($block_name != "") {
        $wherecon .= "AND prj_block.id='$block_name' ";
       // echo $wherecon;
    }else if ($gpname != "") {
        $wherecon .= "AND prj_gpanchayat.id='$gpname' ";
    }else if ($vg_name != "") {
        $wherecon .= "AND prj_village.id='$vg_name' ";
    }
    else if ($consumption_by != "") {
        $wherecon .= "AND mstr_emp.id='$consumption_by' ";
    }
    else {
        $wherecon .= "";
    }

    if ($from_dt != '' && $to_dt != '') {
    $fdt = date('Y-m-d', strtotime($from_dt));
    $tdt = date('Y-m-d', strtotime($to_dt));
    $wherecon .= " AND date(prj_dpr_work.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'"; 
    // echo $wherecon; 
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
                $wherecon .= " AND (DATE(prj_dpr_work.created_on) = '$searchall1')";

                $is_date = true;
                break;
            }
        }

        if (!$is_date) {
            $wherecon .= " AND (
            prj_vendor.vendor_name LIKE '%$searchall%' OR 
            prj_material.material_name LIKE '%$searchall%' OR 
            prj_project.pname LIKE '%$searchall%' OR 
            prj_subproject.spname LIKE '%$searchall%' OR 
            prj_state.sname LIKE '%$searchall%' OR 
            prj_district.distname LIKE '%$searchall%' OR
            prj_dpr_subwork.habitat LIKE '%$searchall%' OR
            mstr_emp.fullname LIKE '%$searchall%' OR  
            prj_joborder_req.jon LIKE '%$searchall%' OR
            prj_block.blockname LIKE '%$searchall%' OR 
            prj_gpanchayat.gpname LIKE '%$searchall%' OR
            prj_dpr.id LIKE '%$searchall%' OR
            prj_dpr_work.id LIKE '%$searchall%' OR
            prj_village.villagename LIKE '%$searchall%' 
             
        )";
        }
    }

    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY prj_dpr.`id` desc";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }

    $test = "SELECT 
    prj_dpr.*, 
    prj_dpr.id AS mainid, 
    prj_dpr.status AS dpr_sts, 
    prj_dpr.dpr_value AS dpr_val, 
    prj_dpr.created_on AS dpr_created_on,
    mstr_emp.fullname, 
    prj_inventory.inventory_name, 
    prj_dpr_work.*, 
    prj_dpr_work.id AS dprid, 
    prj_dpr_work.created_on AS dprcreate,
    prj_dpr_work.unique_id AS unqid, 
    prj_dpr_subwork.*, 
    prj_dpr_subwork.habitat, 
    prj_dpr_material.*, 
    prj_dpr_material.lastdpr_id, 
    prj_sub_bms.*, 
    prj_sub_bms.sub_bms, 
    prj_vendor.vendor_name AS vendor_name, 
    prj_village.villagename,
    prj_gpanchayat.gpname,
    prj_block.blockname,
    prj_district.distname,
    prj_state.sname,
    prj_project.pname,
    prj_subproject.spname,
    prj_material.material_name,
    prj_material.uom,
    prj_material.id AS ide,
    prj_dpr_subwork.vendor_name AS vndrnm
    
FROM 
    prj_dpr 
LEFT JOIN 
    mstr_emp ON prj_dpr.created_by = mstr_emp.id 
LEFT JOIN 
    prj_inventory ON prj_dpr.godown = prj_inventory.id 
LEFT JOIN 
    prj_dpr_work ON prj_dpr.id = prj_dpr_work.last_dpr_id   
LEFT JOIN 
    prj_dpr_subwork ON prj_dpr_work.unique_id = prj_dpr_subwork.unique_id AND prj_dpr_work.id = prj_dpr_subwork.dprwrk_id 
LEFT JOIN 
    prj_dpr_material  ON prj_dpr_work.unique_id = prj_dpr_material.unique_id 
LEFT JOIN 
    prj_sub_bms ON prj_dpr_subwork.sub_work = prj_sub_bms.id
LEFT JOIN 
    prj_material ON prj_dpr_material.material_name = prj_material.id 
LEFT JOIN 
    prj_vendor ON prj_dpr_subwork.vendor_name = prj_vendor.id 
LEFT JOIN 
    prj_village ON prj_dpr.vid = prj_village.id
LEFT JOIN 
    prj_gpanchayat ON prj_dpr.gid = prj_gpanchayat.id
LEFT JOIN 
    prj_block ON prj_dpr.bid = prj_block.id
LEFT JOIN 
    prj_district ON prj_dpr.did = prj_district.id
LEFT JOIN 
    prj_state ON prj_dpr.sid = prj_state.id
LEFT JOIN 
    prj_joborder_req ON prj_dpr_subwork.jo_no = prj_joborder_req.jon
 JOIN 
    prj_project ON prj_dpr.projectID = prj_project.id
 JOIN 
    prj_subproject ON prj_dpr.subprojectID = prj_subproject.id 
     
    $wherecon 
    GROUP BY 
    prj_dpr.id 
     $order_by ";

    $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
    // echo $filter_query ;exit;

    $result1 = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result1);
    $result = mysqli_query($con, $filter_query);

    if ($total_data > 0) {

        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($result)) {
            $result123 = ($fetchp->used_quantity + $fetchp->quantity_dmg + $fetchp->theft_qty) * $fetchp->mat_lpp;

            $output .= '<tr>
            <td>' . $i . '</td>                        
            <td>' . date('d-m-Y H:i:s A', strtotime($fetchp->dprcreate)) . '</td>                        
            <td>' . $fetchp->fullname . '</td>
            <td>' . $fetchp->mainid . '</td>
            <td>' . $fetchp->dprid . '</td>
            <td>' . $fetchp->pname . '</td>
            <td>' . $fetchp->spname . '</td>
            <td>' . $fetchp->sname . '</td>
            <td>' . $fetchp->distname . '</td>
            <td>' . $fetchp->blockname . '</td>
            <td>' . $fetchp->gpname . '</td>
            <td>' . $fetchp->villagename . '</td>
            <td>' . $fetchp->habitat . '</td>
            <td>' . $fetchp->jo_no . '</td>
            <td>' . $fetchp->vendor_name . '</td>
            <td>' . $fetchp->material_name . '</td>
            <td>' . $fetchp->uom . '</td>
            <td>' . $fetchp->used_quantity . '</td>
            <td>' . $fetchp->quantity_dmg . '</td>
            <td>' . $fetchp->theft_qty . '</td>
            <td>' . ($fetchp->mat_lpp != '' ? $fetchp->mat_lpp : '0') . '</td>
            <td>' . $result123 . '</td>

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
