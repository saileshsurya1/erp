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

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['pg_type'] = $pg_type;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);

$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);

$total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";
if ($pageName == "mngfd") {
      $url = "finance/security/allfd.php";
      $menuid = getMenuById($con, $url);

      if ($pg_type == 'pending') {
            if ($total_data > 0) {
                  $i = $start + 1;
                  $statement = mysqli_query($con, $query);
                  $mArray = [];
                  while ($fetch = mysqli_fetch_object($statement)) {
                        $stat = $fetch->status;
                        $stage_no = $fetch->stage_no;
                        $dt = $fetch->created_on;
                        $datefomat = getdateformat($con); //D-M-Y
                        $dts = date($datefomat, strtotime($dt));
                        $table = "fin_fd_enquiry_msgs";
                        $fieldname = "fd_id";
                        $refid = $fetch->id;
                        $refcolmn = "check_status";
                        $empid = $fetch->created_by;
                        $deptid = getdeptid($con, $empid);
                        $approver_array = [];
                        $project_id = '';
                        $subproj_id = '';
                        $request_amount = $fetch->fd_amt;
                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $fetch->id, $refcolmn, $stageColumnHistory, $dtlsapprovercol, $fetch->orgnist);
                        $approver_array[] = $employeeid;
                        /* function to get status */
                        $getfield = "remark";
                        $dtlsapprovercol = "created_by";
                        $tblid = "id";
                        $stageColumnHistory = 'stage_no';
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        $color = 'color:green';
                        /* function to get next approver */
                        if ($stat == 1) {
                              $data = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
                              $badgeClass = 'badgeapproved';
                              $bgColor = '#4ee1043d';
                              $fontColor = '#419f0f';
                              $color1 = 'primary';
                        } elseif ($stat == 0 || $stat == 2) {
                              $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid,$table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $stageColumnHistory);
                              $badgeClass = 'badgepending';
                              $bgColor = '#fbb10f3d';
                              $fontColor = '#cf8e09';
                              $color1 = '#e8a807';
                        } elseif ($stat == 6) {
                              $data = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
                              $badgeClass = 'badgecancelled';
                              $bgColor = '#f5c0cd';
                              $fontColor = '#ed063ed6';
                              $color1 = 'red';
                        } elseif ($stat == 4) {
                              $data = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
                              $badgeClass = 'badgereview';
                              $bgColor = '#e7e7ff';
                              $fontColor = '#696cff';
                              $color1 = 'blue';
                        } elseif ($stat == 3) {
                              $data = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
                              $badgeClass = 'badgereview';
                              $bgColor = '#ffbe93';
                              $fontColor = '#a74402';
                              $color1 = '#fc5603';
                        } elseif ($stat == 9) {
                              $data = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
                              $badgeClass = 'badgecancelled';
                              $bgColor = '#f5c0cd';
                              $fontColor = '#ed063ed6';
                              $color1 = 'red';
                        } elseif ($stat == 5) {
                              $data = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
                              $badgeClass = 'badgecancelled';
                              $bgColor = '#f5c0cd';
                              $fontColor = '#ed063ed6';
                              $color1 = 'red';
                        }

                        $fd_date = $fetch->fd_date;
                        $unique_fd_id = $fetch->unique_fd_id;
                        $fd_datefomat = getdateformat($con); //D-M-Y
                        $fd_dt = date($fd_datefomat, strtotime($fd_date));

                        $fdexp_date = $fetch->fdexpr_date;
                        $fdexp_datefomat = getdateformat($con); //D-M-Y
                        $fdexpr_date = date($fdexp_datefomat, strtotime($fdexp_date));
                        
                        $rate = number_format($fetch->fd_amt, 2);
                        $org = $fetch->orgnist;
                        if ($org != '') {
                              $orgn_sql = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id = $org");
                              $fetch_orgn = mysqli_fetch_object($orgn_sql);
                              $organ = $fetch_orgn->organisation;
                        } else {
                              $organ = "Organisation Not Available";
                        }

                        $approver_values = explode(',', $approver_array[0]);
                        $rows = [];

                        if (in_array($sessionid, $approver_values)) {
                              if (($fetch->status == '0' || $fetch->status == '3') && $fetch->created_by == $sessionid) {
                                    $edit_button = '<a href="addfd.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a>';
                              } else {
                                    $edit_button = '';
                              }

                              $view_button = '<a href="viewfd.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>';

                              // sailesh start 25-09-2026
                              $tot_approved_deductions = 0;
                              $tot_interest_to_bal = 0;
                              $calc_qry = mysqli_query($con, "SELECT 
                                  SUM(requested_principal) as tot_approved, 
                                  SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
                                  FROM fin_fd_transactions WHERE parent_fd_id = '$fetch->id' AND status = 1");
                              if ($calc_row = mysqli_fetch_object($calc_qry)) {
                                  $tot_approved_deductions = floatval($calc_row->tot_approved);
                                  $tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
                              }
                              $cur_available = floatval($fetch->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
                              if (isset($fetch->remaingfd_amt) && $fetch->remaingfd_amt !== null && $fetch->remaingfd_amt !== '' && $fetch->remaingfd_amt != 0) {
                                  $cur_available = floatval($fetch->remaingfd_amt);
                              }
                              $avail_val = number_format($cur_available, 2);
                              // 25-09-2026 end
                                     $sPaRy = [
                                     'sl' => '$sree' . $fetch->check_status,
                                     'organ' => $organ,
                                     'fd_dt' => $fd_dt,
                                     'fd_no' => $fetch->fd_no,
                                     'unique_fd_id' => $fetch->unique_fd_id,
                                     'rate' => '<b>Rs ' . $rate . '</b><br><small class="text-success">Avail: Rs ' . $avail_val . '</small>',
                                    'accntno' => $fetch->accntno,
                                    'fd_banknm' => $fetch->fd_banknm,
                                    'fdexpr_date' => $fdexpr_date,
                                    'fd_lien' => $fetch->fd_lien,
                                    'fullname' => $fetch->fullname,
                                    'status' => '<span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span>',
                                    'data' => '<font color="' . $color1 . '">' . $data . '</font>',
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
                        $output .= '<td class="text-center">' . $sArray['fd_dt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['fd_no'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['unique_fd_id'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['rate'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['accntno'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['fd_banknm'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['fdexpr_date'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['fd_lien'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['fullname'] . '</td>';

                        $output .= '<td class="text-center">' . $sArray['status'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['data'] . '</td>';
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
            if ($total_data > 0) {
                  $i = $start + 1;
                                     //------------- rani 24-09-2026
                  $histrytable   = "fin_fd_enquiry_msgs";
                  $history_stage = "stage_no";
                  $maxStage      = getmaxStage($con,$histrytable,$history_stage);
                  //--------------- rani 24-09-2026
                  while ($fetch = mysqli_fetch_object($statement)) {
                        $stat = $fetch->status;
                        $stage_no = $fetch->stage_no;
                        $dt = $fetch->created_on;
                        $datefomat = getdateformat($con); //D-M-Y
                        $dts = date($datefomat, strtotime($dt));
                        $table = "fin_fd_enquiry_msgs";
                        $fieldname = "fd_id";
                        $refid = $fetch->id;
                        $refcolmn = "check_status";
                        $empid = $fetch->created_by;
                        $deptid = getdeptid($con, $empid);
                        $approver_array = [];
                        $project_id = '';
                        $subproj_id = '';
                        $request_amount = $fetch->fd_amt;
                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $fetch->id, $refcolmn, $stageColumnHistory, $dtlsapprovercol, $fetch->orgnist);
                        $approver_array[] = $employeeid;
                        /* function to get status */
                        $getfield = "remark";
                        $dtlsapprovercol = "created_by";
                        $tblid = "id";
                        $stageColumnHistory = 'stage_no';
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        $color = 'color:green';
                        /* function to get next approver */
                        if ($stat == 1) {
                              $data = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
                              $badgeClass = 'badgeapproved';
                              $bgColor = '#4ee1043d';
                              $fontColor = '#419f0f';
                              $color1 = 'primary';
                        } elseif ($stat == 0 || $stat == 2) {
                              $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid,$table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $stageColumnHistory);
                              $badgeClass = 'badgepending';
                              $bgColor = '#fbb10f3d';
                              $fontColor = '#cf8e09';
                              $color1 = '#e8a807';
                        } elseif ($stat == 6) {
                              $data = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
                              $badgeClass = 'badgecancelled';
                              $bgColor = '#f5c0cd';
                              $fontColor = '#ed063ed6';
                              $color1 = 'red';
                        } elseif ($stat == 4) {
                              $data = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
                              $badgeClass = 'badgereview';
                              $bgColor = '#e7e7ff';
                              $fontColor = '#696cff';
                              $color1 = 'blue';
                        } elseif ($stat == 3) {
                              $data = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
                              $badgeClass = 'badgereview';
                              $bgColor = '#ffbe93';
                              $fontColor = '#a74402';
                              $color1 = '#fc5603';
                        } elseif ($stat == 9) {
                              $data = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
                              $badgeClass = 'badgecancelled';
                              $bgColor = '#f5c0cd';
                              $fontColor = '#ed063ed6';
                              $color1 = 'red';
                        } elseif ($stat == 5) {
                              $data = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
                              $badgeClass = 'badgecancelled';
                              $bgColor = '#f5c0cd';
                              $fontColor = '#ed063ed6';
                              $color1 = 'red';
                        }

                        $fd_date = $fetch->fd_date;
                        $fd_datefomat = getdateformat($con); //D-M-Y
                        $fd_dt = date($fd_datefomat, strtotime($fd_date));
                        $unique_fd_id = $fetch->unique_fd_id;
                        $fdexp_date = $fetch->fdexpr_date;
                        $fdexp_datefomat = getdateformat($con); //D-M-Y
                        $fdexpr_date = date($fdexp_datefomat, strtotime($fdexp_date));
                        
                        
                        //---------rani 24-09-2026
                        $approver_array=getApprover_delay($con, $table, $fieldname, $refcolmn, $stageColumnHistory, $dtlsapprovercol, 'created_on', $refid);
                        //---------rani 24-09-2026

                        $output .= '<tr>';
                        $output .= '
                                      <td class="text-center">' . $i . '</td>';
                        $output .= '<td class="text-center">' . $fetch->organisation . '</td>
                                      <td class="text-center">' . $fd_dt . '</td>
                                      <td class="text-center">' . $fetch->fd_no . '</td>
                                      <td class="text-center">' . $unique_fd_id . '</td>';
                                      
                        // sailesh start 25-09-2026
                        $tot_approved_deductions = 0;
                        $tot_interest_to_bal = 0;
                        $calc_qry = mysqli_query($con, "SELECT 
                            SUM(requested_principal) as tot_approved, 
                            SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
                            FROM fin_fd_transactions WHERE parent_fd_id = '$fetch->id' AND status = 1");
                        if ($calc_row = mysqli_fetch_object($calc_qry)) {
                            $tot_approved_deductions = floatval($calc_row->tot_approved);
                            $tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
                        }
                        $cur_available = floatval($fetch->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
                        if (isset($fetch->remaingfd_amt) && $fetch->remaingfd_amt !== null && $fetch->remaingfd_amt !== '' && $fetch->remaingfd_amt != 0) {
                            $cur_available = floatval($fetch->remaingfd_amt);
                        }
                        $avail_val = number_format($cur_available, 2);
                        // 25-09-2026 end
                        $output .= '<td class="text-center"><b>' . number_format($fetch->fd_amt, 2) . '</b><br><small class="text-success">Avail: Rs ' . $avail_val . '</small></td>
                                      <td class="text-center">' . $fetch->accntno . '</td>
                                      <td class="text-center">' . $fetch->fd_banknm . '</td>
                                      <td class="text-center">' . $fdexpr_date . '</td>
                                      <td class="text-center">' . $fetch->fd_lien . '</td>
                                      <td class="text-center">' . $fetch->fullname . '</td>
                                      <td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>
                                      <td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';

                                      // rani 24-09-2026
                                      // Dynamic approval delay column
                                      $output .= getApprover_delay_dynamic_td($approver_array, $maxStage);

                                      
                                      $output .= '<td class="text-center">';  // rani 24-09-2026  end
                        if (($fetch->status == '0' || $fetch->status == '3') && $fetch->created_by == $sessionid) {
                              $output .= '<a href="addfd.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i><b> Edit</b></a>';
                        }
                        $output .= '<a href="viewfd.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i><b>View</b></a>';
                        $output .= '</td>
                                      </tr>';

                        $i++;
                  }
            } else {
                  $noRes = "No Records Found";
                  $output .= '<tr>';

                  $output .= '<td class="text-center" colspan="12">' . $noRes . '</td>
            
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

//If any page you don't want to show pagination
if ($pageName == " ") {
      $response["pgHtml"] = '';
} else {
      $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>
