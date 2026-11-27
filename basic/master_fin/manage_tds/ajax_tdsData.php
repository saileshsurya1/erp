<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
?>
<?php
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

$limit = intval($_POST['limit'] ?? 10);
$page = intval($_POST['page'] ?? 1);
$start = 0;

if ($page > 1) {
    $start = ($page - 1) * $limit;
} elseif (!isset($_POST['page']) && isset($_SESSION['pgNum']) && ($_POST['start'] ?? '') != 0) {
    $page = intval($_SESSION['pgNum']);
    $start = ($page - 1) * $limit;
}

$response = array();

$query = $_POST['query'] ?? '';
$pageName = $_POST['pageName'] ?? '';
$page_type = $_POST['page_type'] ?? '';
$pcount = $_POST['pcount'] ?? 0;

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['page_type'] = $page_type;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

// Optimized: Use SQL_CALC_FOUND_ROWS to get total count without fetching all rows
$found_rows_query = preg_replace('/^SELECT\s/i', 'SELECT SQL_CALC_FOUND_ROWS ', $query, 1);
$statement = mysqli_query($con, $found_rows_query . ' LIMIT ' . $start . ', ' . $limit);

if (!$statement) {
    die(mysqli_error($con));
}

$total_filter_data = mysqli_num_rows($statement);

// Get total count from FOUND_ROWS()
$total_query = mysqli_query($con, "SELECT FOUND_ROWS() as total");
if (!$total_query) {
    die(mysqli_error($con));
}
$count_result = mysqli_fetch_object($total_query);
$total_data = $count_result->total;

$output = "";
$output1 = "";
$mArray = [];
if ($pageName == "mngrent") {    
    $url = "master_fin/manage_tds/mng_pending_tds.php";
    $menuid = getMenuById($con, $url);

    $table = "master_tds_history";
    $fieldname = "master_tds_id";
    $refcolmn = "aprvl_status";
    $stage_nm = "aprvl_stage";
    $getfield_id = "aprvr_id";
    $group_id_nm = "group_id";
    $stagenocol = "aprvl_stage";
    $statuscol = "aprvl_status";
    $main_table_nm = 'master_tds';
    $main_table_stat_nm = 'aprvl_status';
    $main_table_stg_nm = 'stage';
    $tblid = 'id';
    $getfield = "remark";
    $color = 'color:green';
    $main_table_nm = 'master_tds';
    $main_table_stat_nm = 'aprvl_status';
    $main_table_stg_nm = 'stage';

    if ($page_type == 'pending') {
        if ($total_data > 0) {
            $i = $start + 1;
            $statement = mysqli_query($con, $query);
            
            while ($fetch = mysqli_fetch_object($statement)) {
                $stat = $fetch->aprvl_status;
                $stage_no = $fetch->stage;
                $refid = $fetch->id;
                $empid = $fetch->created_by;
                $created_by_name = getAllemployeedetails($con, $empid);
                if (empty($created_by_name)) {
                    $created_by_name = 'NA';
                }
                $deptid = getdeptid($con, $empid);
                $approver_array = [];
                $get_result_ops = getOrgPrjSubprj($con, $empid);
                $project_id = $get_result_ops[1];
                $subproj_id = $get_result_ops[2];
                $orgn_id = $get_result_ops[0];
                $request_amount = "";

                $tds_date = $fetch->created_at;
                $tds_datefomat = getdateformat($con); //D-M-Y
                $tds_dt = date($tds_datefomat . ' g:i A', strtotime($tds_date));
                $tds_id =  $fetch->id;
                $a_i_status = ($fetch->status == '1') ? '<span style="color:green;font-weight:bold;">Active</span>' : '<span style="color:red;font-weight:bold;">In Active</span>';
                $rate = 0.00;
                $org = "";
                if ($org != '') {
                    $organ = "Organisation Not Available";
                } else {
                    $organ = "Organisation Not Available";
                }

                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                $hist_status = getDbResult($con, $statuscol, $table, $where);
                $group_id = getDbResult($con,$group_id_nm , $table, $where);

                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id,$group_id_nm,$group_id);
                $approver_array[] = $employeeid;

                /* function to get next approver */
                if ($stat == 1) {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                    $badgeClass = 'badgeapproved';
                    $bgColor = '#4ee1043d';
                    $fontColor = '#419f0f';
                    $color1 = 'primary';
                } elseif ($stat == 0 || $stat == 2) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id,$group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                    $badgeClass = 'badgepending';
                    $bgColor = '#fbb10f3d';
                    $fontColor = '#cf8e09';
                    $color1 = '#e8a807';
                } elseif ($stat == 6) {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                    $badgeClass = 'badgecancelled';
                    $bgColor = '#f5c0cd';
                    $fontColor = '#ed063ed6';
                    $color1 = 'red';
                } elseif ($stat == 4) {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                    $badgeClass = 'badgereview';
                    $bgColor = '#e7e7ff';
                    $fontColor = '#696cff';
                    $color1 = 'blue';
                } elseif ($stat == 3) {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                    $badgeClass = 'badgereview';
                    $bgColor = '#ffbe93';
                    $fontColor = '#a74402';
                    $color1 = '#fc5603';
                }
                $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stagenocol, $statuscol, $request_amount);

                $approver_values = explode(',', $approver_array[0]);
                $rows = [];

                if (in_array($sessionid, $approver_values)) {
                    if (($fetch->aprvl_status == '0' || $fetch->aprvl_status == '3') && $fetch->created_by == $sessionid && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')) {
                        $edit_button = '<a href="mng_tds_edit.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a>';
                    } else {
                        $edit_button = '';
                    }

                    $view_button = '<a href="mng_tds_details.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>';

                    $sPaRy = [
                              'sl' => $fetch->aprvl_status,
                              
                              'subtypenm' => $fetch->subtypenm,
                              'c_dt' => $tds_dt,
                              'remarks' => $fetch->remarks,
                              'fullname' => $created_by_name,
                              'a_i_status' => $a_i_status,
                              'status' => '<span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span>',
                              'data' => '<font color="' . $color1 . '">' . $data . '</font>',
                              'parallel_stageremark' => '<font color="#fc032d">' . $parallel_stageremark . '</font>',
                              'actions' => $edit_button . $view_button
                              
                              
                        ];
                    $i++;
                    $mArray[] = $sPaRy;
                }
            }
                // Generate output rows
               $total_data = count($mArray);
                $l = $start + 1;
                for ($a = $start; $a < min($start + $limit, $total_data); $a++) { // Fixed $i to $a
                
                    $sArray = $mArray[$a];
                    $output .= '<tr>';
                    $output .= '<td class="text-center">' . $l . '</td>';
                    $output .= '<td class="text-center">' . $sArray['subtypenm'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['remarks'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['fullname'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['c_dt'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['a_i_status'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['actions'] . '</td>';
                    $output .= '</tr>';
                    $l++;
                }

            
        } else {
            $noRes = "No Records Found";
            $output .= '<tr>';

            $output .= '<td class="text-center" colspan="7">' . $noRes . '</td>
          
                      </tr>';
        }
    } else {
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($statement)) {
                $stat = $fetch->aprvl_status;
                $stage_no = $fetch->stage;

                $refid = $fetch->id;
                $empid = $fetch->created_by;
                $created_by_name = getAllemployeedetails($con, $empid);
                if (empty($created_by_name)) {
                    $created_by_name = 'NA';
                }
                $deptid = getdeptid($con, $empid);
                $approver_array = [];
                $get_result_ops = getOrgPrjSubprj($con, $empid);
                $project_id = $get_result_ops[1];
                $subproj_id = $get_result_ops[2];
                $orgn_id = $get_result_ops[0];
                $request_amount = "";

                $tds_date = $fetch->created_at;
                $tds_datefomat = getdateformat($con); // D-M-Y
                $tds_dt = date($tds_datefomat . ' g:i A', strtotime($tds_date));
                $a_i_status = ($fetch->status == '1') ? '<span style="color:green;font-weight:bold;">Active</span>' : '<span style="color:red;font-weight:bold;">In Active</span>';
                $rate = 0.00;
                $org = "";

                if ($org != '') {
                    $organ = "Organisation Not Available";
                } else {
                    $organ = "Organisation Not Available";
                }

                /* function to get status */
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                $where = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                $hist_status = getDbResult($con, $statuscol, $table, $where);
                $group_id = getDbResult($con,$group_id_nm , $table, $where);

                /* function to get next approver */
                if ($stat == 1) {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                    $badgeClass = 'badgeapproved';
                    $bgColor = '#4ee1043d';
                    $fontColor = '#419f0f';
                    $color1 = 'primary';
                } elseif ($stat == 0 || $stat == 2) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id,$group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                    $badgeClass = 'badgepending';
                    $bgColor = '#fbb10f3d';
                    $fontColor = '#cf8e09';
                    $color1 = '#e8a807';
                } elseif ($stat == 6) {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                    $badgeClass = 'badgecancelled';
                    $bgColor = '#f5c0cd';
                    $fontColor = '#ed063ed6';
                    $color1 = 'red';
                } elseif ($stat == 4) {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                    $badgeClass = 'badgereview';
                    $bgColor = '#e7e7ff';
                    $fontColor = '#696cff';
                    $color1 = 'blue';
                } elseif ($stat == 3) {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                    $badgeClass = 'badgereview';
                    $bgColor = '#ffbe93';
                    $fontColor = '#a74402';
                    $color1 = '#fc5603';
                }
                $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stagenocol, $statuscol, $request_amount);

                    $output .= '<tr>';
                        $output .= '
                              <td class="text-center">' . $i . '</td>';
                        $output .= '
                              <td class="text-center">' . $fetch->subtypenm . '</td>';
                        $output .= '
                              <td class="text-center">' . $fetch->remarks . '</td>';
                        $output .= '
                              <td class="text-center">' . $created_by_name . '</td>';
                        $output .= '
                              <td class="text-center">' . $tds_dt . '</td>';
                        $output .= '
                              <td class="text-center">' . $a_i_status . '</td>';
                        $output .= '
                              <td class="text-center">';
                              
                              if (($fetch->aprvl_status == '0' || $fetch->aprvl_status == '3') && $fetch->created_by == $sessionid && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')) {
                                    $output .= '<a href="mng_tds_edit.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a>';
                              }

                        $output .= '<a href="mng_tds_details.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i><b>View</b></a>';
                        $output .= '</td>
                              </tr>';
                        $i++;
            }
        } else {
            $noRes = "No Records Found";
            $output .= '<tr>';

            $output .= '<td class="text-center" colspan="7">' . $noRes . '</td>

            </tr>';
        }
    }
}

    //Pagination 
    if ($page_type == 'pending') {

        $end = $limit * $page;
        $string = "Showing " . $start . " to " . $end . " of " . $pcount . " entries";
        $total_data = $pcount;
    } else {
        $end = $limit * $page;
        $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";
    }


$output1 .= '
      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
      <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
          <div class="pagination-container">
              <nav>
                  <ul class="pagination">';

$total_links = ceil($total_data / $limit);
$sr_flink = '';
$sa_llink = '';
$previous_link = '';
$next_link = '';
$page_link = '';
$range = 2; // Number of pages to show before and after the current page
$page_array = [];
if ($total_links > ($range * 2)) {
    if ($page < $range + 1) {
        for ($count = 1; $count <= ($range * 2); $count++) {
            $page_array[] = $count;
        }
        $page_array[] = '...';
        $page_array[] = $total_links;
    } else {
        $end_limit = $total_links - $range;
        if ($page > $end_limit) {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
                $page_array[] = $count;
            }
        } else {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $page - $range; $count <= $page + $range; $count++) {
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
                </li>
                ';

        $previous_id = $page_array[$count] - 1;
        if ($previous_id > 0) {
            $sr_flink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1)">First</a></li>';
            $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
        } else {
            $sr_flink = '<li class="page-item disabled"> <a class="page-link" href="#">First</a></li>';
            $previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
        }
        $next_id = $page_array[$count] + 1;

        if ($next_id >= $total_links) {
            $next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
            $sa_llink = '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
        } else {
            $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
            $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
        }
    } else {
        if ($page_array[$count] == '...') {
            $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
        } else {
            $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
            $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
        }
    }
}

$output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
$output1 .= '</ul>
        </nav>
    </div>
</div>';


$response["tbl"] = $output;
if ($page_type == 'pending') {
    $response["testOuput"] = count($mArray);
} else {
    $response["testOuput"] = $total_data;
}

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>