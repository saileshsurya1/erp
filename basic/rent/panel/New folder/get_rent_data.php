<?php
require_once('../../config.php');
require_once('../../auth.php');

include_once('../../approvalmatrixfunction.php');

?>
<?php
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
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
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$pg_type = $_POST['pg_type'];
$pcount = $_POST['pcount'];
$mArray = [];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['pg_type'] = $pg_type;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = $statement ? mysqli_num_rows($statement) : 0;

$statement = mysqli_query($con, $filter_query);
$total_filter_data = $statement ? mysqli_num_rows($statement) : 0;

$output = "";
$output1 = "";
if ($pageName == "mngrent") {    
    $url = "rent/panel/mng_rent_apprvl.php";
    $menuid = getMenuById($con, $url);

    $table = "rent_apprvl_stgs";
    $fieldname = "rent_req_id";
    $refcolmn = "check_status";
    $stage_nm = "stage_no";
    $getfield_id = "approved_by";
    $group_id_nm = "group_id";
    $stagenocol = "stage_no";
    $statuscol = "check_status";
    $main_table_nm = 'rent_approval';
    $main_table_stat_nm = 'check_status';
    $main_table_stg_nm = 'stage_no';
    $tblid = 'id';
    $getfield = "remark";
    $color = 'color:green';
    $main_table_nm = 'rent_approval';
    $main_table_stat_nm = 'check_status';
    $main_table_stg_nm = 'stage_no';
    $mArray = []; 

    if ($pg_type == 'pending') {
        if ($total_data > 0) {
            $i = $start + 1;
            $statement = mysqli_query($con, $query);
            //$mArray=[];
            while ($fetch = mysqli_fetch_object($statement)) {
                $stat = $fetch->check_status;
                $stage_no = $fetch->stage_no;
                $refid = $fetch->id;
                $empid = $fetch->req_no_rt_by;
                $deptid = getdeptid($con, $empid);
                $approver_array = [];
                $project_id = $fetch->prj_id;
                $subproj_id = $fetch->sub_prj_id;
                $orgn_id = $fetch->orgnist;
                $request_amount = $fetch->rate;

                $rent_date = $fetch->created_on;
                $rent_datefomat = getdateformat($con); //D-M-Y
                $rent_dt = date($rent_datefomat, strtotime($rent_date));
                $rents_id =  $fetch->id;
                $rate = number_format($fetch->rate, 2);
                $org = $fetch->orgnist;
                if ($org != '') {
                    $orgn_sql = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id = $org");
                    $fetch_orgn = mysqli_fetch_object($orgn_sql);
                    $organ = $fetch_orgn->organisation;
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
                    if (($fetch->check_status == '0' || $fetch->check_status == '3') && $fetch->req_no_rt_by == $sessionid && ($hist_status != '99' && $hist_status != '92')) {
                        $edit_button = '<a href="add_rent_apprvl.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a>';
                    } else {
                        $edit_button = '';
                    }

                    $view_button = '<a href="vw_rent_aprvl.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>';

                    $sPaRy = [
                              'sl' => '$sree' .$fetch->check_status,
                              'organ' => $organ,
                              'req_no_rt' => $fetch->req_no_rt,
                              'rent_dt' => $rent_dt,
                              'fullname' => $fetch->fullname,
                              'pname' => $fetch->pname,
                              'spname' => $fetch->spname,
                              'rent_type' => $fetch->rent_type,
                              'purpose' => $fetch->purpose,
                              'companynm' => $fetch->companynm,
                              'rate' => 'Rs ' . $rate,
                              'mode' => $fetch->mode,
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
                    $output .= '<td class="text-center">' . $sArray['organ'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['req_no_rt'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['rent_dt'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['fullname'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['pname'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['spname'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['rent_type'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['purpose'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['companynm'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['rate'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['mode'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['status'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['data'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['parallel_stageremark'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['actions'] . '</td>';
                    $output .= '</tr>';
                    $l++;
                }

            
        } else {
            $noRes = "No Records Found";
            $output .= '<tr>';

            $output .= '<td class="text-center" colspan="16">' . $noRes . '</td>
          
                      </tr>';
        }
    } else {
        $stageColumnHistory = "stage_no";
        $dtlstable = "rent_apprvl_stgs";
        $maxStage = getmaxStage($con, $dtlstable, $stageColumnHistory);
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($statement)) {
                $stat = $fetch->check_status;
                $stage_no = $fetch->stage_no;

                $refid = $fetch->id;
                $empid = $fetch->req_no_rt_by;
                $deptid = getdeptid($con, $empid);
                $approver_array = [];
                $project_id = $fetch->prj_id;
                $subproj_id = $fetch->sub_prj_id;
                $orgn_id = $fetch->orgnist;
                $request_amount = $fetch->rate;

                $rent_date = $fetch->created_on;
                $rent_datefomat = getdateformat($con); // D-M-Y
                $rent_dt = date($rent_datefomat, strtotime($rent_date));
                $rate = number_format($fetch->rate, 2);
                $org = $fetch->orgnist;

                if ($org != '') {
                    $orgn_sql = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id = $org");
                    $fetch_orgn = mysqli_fetch_object($orgn_sql);
                    $organ = $fetch_orgn->organisation;
                } else {
                    $organ = "Organisation Not Available";
                }

                /* function to get status */
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                $where = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                $hist_status = getDbResult($con, $statuscol, $table, $where);
                $group_id = getDbResult($con,$group_id_nm , $table, $where);
                $approver_array = getApprover_delay($con,$table,$fieldname,'check_status',$stageColumnHistory,$getfield_id,'created_on',$refid);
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
                        $output .= '<td class="text-center">' . $organ   . '</td> 
                              <td class="text-center">' . $fetch->req_no_rt . '</td>
                              <td class="text-center">' . $rent_dt . '</td>
                              <td class="text-center">' . $fetch->fullname . '</td>
                              <td class="text-center">' . $fetch->pname . '</td>
                              <td class="text-center">' . $fetch->spname . '</td>
                              <td class="text-center">' . $fetch->rent_type . '</td>
                              <td class="text-center">' . $fetch->purpose . '</td>
                              <td class="text-center">' . $fetch->companynm . '</td>
                              <td class="text-center">' . 'Rs '. $rate . '</td>
                              <td class="text-center">' . $fetch->mode . '</td>
                              <td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>
                              <td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>
                              <td class="text-center"><font color="#fc032d">' . $parallel_stageremark . '</font></td>';
                        $output .= getApprover_delay_dynamic_td($approver_array, $maxStage);
                        $output .= '<td class="text-center">';
                              if (($fetch->check_status == '0' || $fetch->check_status == '3') && $fetch->req_no_rt_by == $sessionid && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')) {
                                    $output .= '<a href="add_rent_apprvl.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a>';
                              }else if($fetch->check_status == '1' && $hist_status == '1'){
                                if($fetch->status == '0'){
                                        $output .= '<a href="javascript:void(0)" class="btn btn-primary btn-xs mb-1 mr-1" style="text-decoration:none;" onclick="updateStatusActive(' . $fetch->id . ',' . $fetch->status . ')"><b>Active</b></a>';
                                }else{
                                        $output .= '<a href="javascript:void(0)" class="btn btn-warning btn-xs mb-1 mr-1" style="text-decoration:none;" onclick="updateStatusActive(' . $fetch->id . ',' . $fetch->status . ')"><b>In Active</b></a>';
                                }
                              }
                        $output .= '<a href="vw_rent_aprvl.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i><b>View</b></a>';
                        $output .= '</td>
                              </tr>';
                        $i++;
            }
        } else {
            $noRes = "No Records Found";
            $output .= '<tr>';

            $output .= '<td class="text-center" colspan="' . (16 + (int)$maxStage) . '">' . $noRes . '</td>
          
            </tr>';
        }
    }
}

//Pagination 
if ($pg_type == 'pending') {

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
for ($count = 0; $count < count($page_array ?? []); $count++) {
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
$response["testOuput"] = count($mArray ?? []);

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>