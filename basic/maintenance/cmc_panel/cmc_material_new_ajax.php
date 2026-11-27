<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
//echo mysqli_error($con);
$action = $_REQUEST['action'];
// print_r($_POST); exit();
if ($action == "cmc_material") {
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

    //$menuid = $_POST['menuid'];
    $orgn = $_POST['orgn'] ;
    $prj_id = $_POST['p_id'];
    $subprj_id = $_POST['sub_id'];
    $material_name = $_POST['material_name'];
    $created_id = $_POST['created_id'];
    $uom = $_POST['uom'];
    $hsncode = $_POST['hsncode'];
    $from_dt = $_POST['from_dt'];
    $to_dt = $_POST['to_dt'];
    $searchall = trim($_POST['searchall']);
    //$tab_listdata =  $_POST['tab_listdata'];

    if($orgn != ""){
        $wherecon .= "AND o.organisation='$orgn' ";
    }else if ($prj_id != "") {
        $wherecon .= "AND x.project_id='$prj_id' ";
    } else if ($subprj_id != "") {
        $wherecon .= "AND x.subproject_id='$subprj_id' ";
    }else if ($material_name != "") {
        $wherecon .= "AND x.material='$material_name' ";
    }else if($created_id != ""){
        $wherecon .= "AND x.created_by='$created_id' ";
    }else if($uom != ""){
        $wherecon .= "AND y.uom='$uom' ";
    }else if($hsncode != ""){
        $wherecon .= "AND y.hsn_code='$hsncode' ";
    }else {
        $wherecon .= "";
    }

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .=" AND Date(x.`created_on`) BETWEEN '".$fdt."' AND '".$tdt."'";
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
                $wherecon .= " AND Date(x.`created_on`) = '" . $searchall1 . "'";
                $is_date = true;
                break;
            }
        }
        
        if (!$is_date) {
            // Check if the input is a number with commas (e.g., 195,000.00)
              // Treat as a text search if not a number
                $wherecon .= " AND (
                    o.organisation LIKE '%$searchall%'OR
                    p.pname LIKE '%$searchall%' OR 
                    sp.spname LIKE '%$searchall%' OR 
                    y.material_name LIKE '%$searchall%' OR
                    y.uom LIKE '%$searchall%' OR
                    y.hsn_code LIKE '%$searchall%'OR
                    m.fullname LIKE '%$searchall%' OR
                    x.created_on LIKE '%$searchall%'
                )";
            
        }
    }


    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc ";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }

       $test = "SELECT  x.*,x.id as main_id,x.created_on as createon,
                            p.pname, sp.spname, y.uom,y.hsn_code,y.material_name,m.fullname,o.organisation
                            FROM `main_material_add` x 
                            LEFT JOIN `prj_project` p ON x.project_id = p.`id` 
                            LEFT JOIN `prj_subproject` sp ON x.subproject_id = sp.`id` 
                            LEFT JOIN `prj_material` y ON x.material = y.`id`
                            LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id`
                            LEFT JOIN `prj_organisation` o ON p.ptype_org = o.id  
                            WHERE y.`status` = '1' $wherecon $order_by" ; 

       
                      
    

   $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
    $result1 = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result1);
    $result = mysqli_query($con, $filter_query);

    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($result)) {
            $main_id = $fetchp->main_id;
            $orgn = $fetchp->organisation;
            $prj_nm = $fetchp->pname;
            $subprj_nm = $fetchp->spname;
            $material_name = $fetchp->material_name;
            $uom = $fetchp->uom;
            $hsn_code = $fetchp->hsn_code;
            $created_by = $fetchp->fullname;
            
            $created_by = (!empty($fetchp->created_by) && $fetchp->created_by != 0) 
              ? $fetchp->fullname 
              : 'NA';
         
           $created_on = (!empty($fetchp->createon) && $fetchp->createon !== '0000-00-00 00:00:00') 
              ? date('d-m-Y H:i:s', strtotime($fetchp->createon)) 
              : 'NA';
                       
           
             
         

            $output .= '
            <tr>
                <td>' . $i .'</td>
                <td>' . $orgn .'</td>
                <td>' . $prj_nm .'</td>
                <td>' . $subprj_nm .'</td>
                <td>' . $material_name .'</td>
                <td>' . $uom . '</td>
                <td>' . $hsn_code . '</td> 
                <td>'.$created_by.'</td>
                <td>'.$created_on.'</td>
               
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
