<?php
require_once('../../config.php');
require_once('../../auth.php');
error_reporting(E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR | E_PARSE);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
include_once('../../approvalmatrixfunction.php');
    
require_once('rate_helpers.php');
    
include_once "../dbFunctions.php";
include_once "../../dbFunctions.php";

$db = new Dbfunctions($con);

if (session_id() == "") {
      session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

    
$limit = !empty($_POST['limit']) ? (int)$_POST['limit'] : 10;
if ($limit <= 0) {
      $limit = 10;
}
$page = 1;
if (!empty($_POST['page'])) {
      if ((int)$_POST['page'] > 1) {
            $start = (((int)$_POST['page'] - 1) * $limit);
            $page = (int)$_POST['page'];
      } else {
            $start = 0;
      }
} else if (isset($_SESSION['pgNum'])) {
      if (isset($_POST['start']) && $_POST['start'] == 0) {
            $start = 0;
      } else {
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
      }
} else {
      $start = 0;
}
$start = max(0, (int)$start);
$response = array();
$query = $_POST['query'] ?? '';
$pageName = $_POST['pageName'] ?? '';
$pg_type = isset($_POST['pg_type']) ? $_POST['pg_type'] : '';
$tabName = isset($_POST['tabName']) ? $_POST['tabName'] : $pg_type;
$pcount = isset($_POST['pcount']) ? (int)$_POST['pcount'] : 0;

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['pg_type'] = $pg_type;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = !empty($query) ? mysqli_query($con, $query) : false;
$total_data = $statement ? mysqli_num_rows($statement) : 0;

$statement_filter = !empty($query) ? mysqli_query($con, $filter_query) : false;
$total_filter_data = $statement_filter ? mysqli_num_rows($statement_filter) : 0;

$output = "";
$output1 = "";
$mArray = [];
$page_array = [];

if ($pageName == "optratelist") {
      $url = "finance/individual_Operator_rate/Pending_individual_Operator_rate.php";
      $menuid = getMenuById($con, $url);

      $table = "fin_individual_operator_rate_approval_details"; //history table
      $fieldname = "rate_req_id"; // foreign key id stored in history table
      $refcolmn = "approvalstatus"; // history table status column name
      $stage_nm = "stage_no"; // history table stage no column name
      $getfield_id = "approvedby";  // history table approver id column name
      $group_id_nm = "group_id"; // hitsory table group id 
      $stagenocol = "stage_no"; // history table stage no column name
      $statuscol = "approvalstatus"; // history table status column name
      $main_table_nm = "fin_individual_operator_rate"; //main table
      $main_table_stat_nm = "aprvstatus"; //main table status column name
      $main_table_stg_nm = "aprvl_stage_no"; //main table stage column name
      $tblid = "id"; // main table primary key column name
      $getfield = "remark"; // history table remark column name

      if ($tabName == 'pending_tab') {
            if ($total_data > 0) {
                  $i = $start + 1;
                  $statement = mysqli_query($con, $query);
                  $mArray = [];
                  while ($fetch = mysqli_fetch_object($statement)) {
                        $stat = $fetch->aprvstatus; // Main Table Status 
                        $stage_no = $fetch->aprvl_stage_no; // Main Table Stage
                        $refid = $fetch->id;
                        $empid = $fetch->created_by; // Main Record created by id
                        $deptid = getdeptid($con, $empid);
                        $approver_array = [];
                        $project_id = $fetch->projectid;
                        $subproj_id = $fetch->subprojectid;
                        $orgn_id = $fetch->organisation_id;
                        $request_amount = $fetch->optrrate;

                        $date_format = getDateFormat($con);
                        $created_date_val = $fetch->created_on;
                        $created_on = date($date_format, strtotime($created_date_val));

                        $fd_date = $fetch->fd_date;
                        $fd_datefomat = getdateformat($con); //D-M-Y
                        $fd_dt = date($fd_datefomat, strtotime($fd_date));

                            
                            
                        $from_date = formatMonthYearDisplay($fetch->fromdate, 'NA');
                            
                            
                        $to_date = formatMonthYearDisplay($fetch->todate, 'NA');
                            
                            
                        $rate = ($db && method_exists($db, 'formatIndianCurrencySP')) ? $db->formatIndianCurrencySP($fetch->optrrate, '1') : number_format((float)$fetch->optrrate, 2);

                        $organ = !empty($fetch->organisation) ? $fetch->organisation : "Not Available";
                        $prj = !empty($fetch->pname) ? $fetch->pname : "Not Available";
                        $sub_prj = !empty($fetch->spname) ? $fetch->spname : "Not Available";
                        $state = !empty($fetch->sname) ? $fetch->sname : "Not Available";
                        $district = !empty($fetch->distname) ? $fetch->distname : "Not Available";
                        $blockname = !empty($fetch->blockname) ? $fetch->blockname : "Not Available";
                        $gpname = !empty($fetch->gpname) ? $fetch->gpname : "Not Available";
                        $optrname = !empty($fetch->operatorname) ? $fetch->operatorname : "Not Available";
                        $fullname = getemployeedetails($con, $fetch->created_by);

                        $Where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                        $hist_status = getDbResult($con, $statuscol, $table, $Where);
                        $group_id = getDbResult($con, $group_id_nm, $table, $Where);

                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);
                        $approver_array[] = $employeeid;
                        $approver_values = array_filter(array_map('trim', explode(',', $approver_array[0] ?? '')));

                        if (in_array($sessionid, $approver_values)) {
                              $status = ($stat == '0') ? 'Request Raised' : getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

                              $st_style = '';
                              switch ($stat) {
                                    case '0':
                                          $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                                          break;
                                    case '6':
                                          $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                                          break;
                                    case '3':
                                          $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                                          break;
                                    case '1':
                                          $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                                          break;
                                    default:
                                          $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                              }

                              $statusdetail = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                              $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stagenocol, $statuscol, $request_amount);

                              $view_button = '<a href="pending_view_individual_operator_rate.php?id=' . $fetch->id . '" class="btn btn-info btn-xs mb-1" title="View"><i class="fa-solid fa-eye"></i> View</a> ';
                                if (($stat == '0' || $stat == '3') && $fetch->created_by == $sessionid && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')) {
                                $edit_button = '<a href="edit_optr_rate.php?id=' . $fetch->id . '" class="btn btn-primary btn-xs mb-1" title="Edit"><i class="fa-solid fa-pen-to-square"></i> Edit</a>';
                                } else {
                                    $edit_button = '';
                                }
                                  
                              $renew_button = '';
                            //   if ($stat == '1' && $fetch->created_by == $sessionid && $fetch->is_renew == '1' && !empty($fetch->todate) && $fetch->todate != '0000-00-00' && strtotime($fetch->todate) > strtotime(date('Y-m'))) {
                            //       $renew_button = ' <a href="renew_optr_rate.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1" title="Renew"><i class="fa fa-refresh"></i> Renew</a>';
                            //   }
                                    
                                $sid = canShowRenewButton($fetch->aprvstatus, $fetch->created_by, $sessionid, $fetch->is_renew, $fetch->todate);
                                if (canShowRenewButton($fetch->aprvstatus, $fetch->created_by, $sessionid, $fetch->is_renew, $fetch->todate)) {
                                    
                                     $renew_button = ' <a href="renew_optr_rate.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1" title="Renew"><i class="fa fa-refresh"></i> Renew</a>';
                                }
                                  
                              $mArray[] = [
                                    'id' => $fetch->id,
                                    'organ' => $organ,
                                    'pname' => $prj,
                                    'spname' => $sub_prj,
                                    'state' => $state,
                                    'district' => $district,
                                    'blockname' => $blockname,
                                    'gpname' => $gpname,
                                    'optrname' => $optrname,
                                    'rate' => $rate,
                                        
                                    'from_date' => $from_date,
                                    'to_date' => $to_date,
                                        
                                    'fullname' => $fullname,
                                    'created_on' => $created_on,
                                    'status' => '<span class="badgereview" style="' . $st_style . '"><b>' . $status . '</b></span>',
                                    'statusdetail' => $statusdetail,
                                    'parallel_stageremark' => $parallel_stageremark,
                                    'hist_tbl' => $table,
                                    'hist_col' => $fieldname,
                                    'hist_refid' => $refid,
                                        
                                    'actions' => $view_button . $edit_button . $renew_button
                                        
                              ];
                              $i++;
                        }
                  }

                  // Generate output rows
                  $total_data = count($mArray);
                  $l = $start + 1;
                  for ($a = $start; $a < min($start + $limit, $total_data); $a++) {
                        $sArray = $mArray[$a];
                        $output .= '<tr>';
                        $output .= '<td class="text-center">' . $l . '</td>';
                        $output .= '<td class="text-center">' . $sArray['organ'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['pname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['spname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['state'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['district'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['blockname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['gpname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['optrname'] . '</td>';
                        $output .= '<td class="text-right font-weight-bold">' . $sArray['rate'] . '</td>';
                            
                        $output .= '<td class="text-center">' . $sArray['from_date'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['to_date'] . '</td>';
                            
                        $output .= '<td class="text-center">' . $sArray['fullname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['created_on'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['status'] . '</td>';
                        $output .= '<td class="text-center fw-bold"><span style="color:red">' . $sArray['statusdetail'] . '</span></td>';
                        $output .= '<td class="text-center fw-bold"><span style="color:red">' . $sArray['parallel_stageremark'] . '</span></td>';
                        $output .= '<td class="text-center" style="vertical-align: middle;">
                              <button type="button" class="btn btn-warning btn-xs" onclick="getApprovalHistoryTable(\'' . $sArray['hist_tbl'] . '\', \'' . $sArray['hist_col'] . '\', \'' . $sArray['hist_refid'] . '\', \'created_on\', \'ASC\')" title="View Approval History"><i class="fa fa-history"></i> History</button>
                        </td>';
                        $output .= '<td class="text-center text-nowrap">' . $sArray['actions'] . '</td>';
                        $output .= '</tr>';
                        $l++;
                  }

                  if ($total_data == 0) {
                            
                        $output .= '<tr align="center"><td colspan="19"><b style="color:red;">"There is no data available at this time. Please try again later!!"</b></td></tr>';
                            
                  }
            } else {
                  $total_data = 0;
                      
                  $output .= '<tr align="center"><td colspan="19"><b style="color:red;">"No Records Found"</b></td></tr>';
                      
            }
      } else {
            if ($statement_filter && $total_data > 0 && mysqli_num_rows($statement_filter) > 0) {
                  $i = $start + 1;
                  while ($fetch = mysqli_fetch_object($statement_filter)) {
                        $stat = $fetch->aprvstatus; // Main Table Status 
                        $stage_no = $fetch->aprvl_stage_no; // Main Table Stage
                        $refid = $fetch->id;
                        $empid = $fetch->created_by; // Main Record created by id
                        $deptid = getdeptid($con, $empid);
                        $approver_array = [];
                        $project_id = $fetch->projectid;
                        $subproj_id = $fetch->subprojectid;
                        $orgn_id = $fetch->organisation_id;
                        $request_amount = $fetch->optrrate;

                        $date_format = getDateFormat($con);
                        $created_date_val = $fetch->created_on;
                        $created_on =  date($date_format, strtotime($created_date_val));
                            
                            
                        $from_date = formatMonthYearDisplay($fetch->fromdate, 'NA');
                            
                            
                        $to_date = formatMonthYearDisplay($fetch->todate, 'NA');
                            
                            
                        $rate = ($db && method_exists($db, 'formatIndianCurrencySP')) ? $db->formatIndianCurrencySP($fetch->optrrate, '1') : number_format((float)$fetch->optrrate, 2);

                        $organ = !empty($fetch->organisation) ? $fetch->organisation : "Not Available";
                        $prj = !empty($fetch->pname) ? $fetch->pname : "Not Available";
                        $sub_prj = !empty($fetch->spname) ? $fetch->spname : "Not Available";
                        $state = !empty($fetch->sname) ? $fetch->sname : "Not Available";
                        $district = !empty($fetch->distname) ? $fetch->distname : "Not Available";
                        $blockname = !empty($fetch->blockname) ? $fetch->blockname : "Not Available";
                        $gpname = !empty($fetch->gpname) ? $fetch->gpname : "Not Available";
                        $optrname = !empty($fetch->operatorname) ? $fetch->operatorname : "Not Available";
                        $fullname = getemployeedetails($con, $fetch->created_by);

                        $Where = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                        $hist_status = getDbResult($con, $statuscol, $table, $Where);
                        $group_id = getDbResult($con, $group_id_nm, $table, $Where);

                        $status = ($stat == '0') ? 'Request Raised' : getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        

                        $st_style = '';
                        switch ($stat) {
                              case '0':
                                    $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                                    break;
                              case '6':
                                    $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                                    break;
                              case '3':
                                    $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                                    break;
                              case '1':
                                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                                    break;
                              default:
                                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                        }

                        
                        
                        if ($stat == 0 || $stat == 2) {
                            // Call the payliststatuswith function if stat is 0 or 2
                            $statusdetail = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                        } else {
                            // Call the statuswithother function for any other value of stat
                            $statusdetail = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                        }
                        $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stagenocol, $statuscol, $request_amount);
                            
                        if ($stat == '4') {
                            
                        $view_button = '<a href="pending_view_individual_operator_rate.php?id=' . $fetch->id . '" class="btn btn-info btn-xs mb-1" title="View"><i class="fa-solid fa-eye"></i> View</a> ';
                        }else{
                        $view_button = '<a href="view_individual_operator_rate.php?id=' . $fetch->id . '" class="btn btn-info btn-xs mb-1" title="View"><i class="fa-solid fa-eye"></i> View</a> ';                 
                        }
                        if (($stat == '0' || $stat == '3') && $fetch->created_by == $sessionid && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')) {
                        $edit_button = '<a href="edit_optr_rate.php?id=' . $fetch->id . '" class="btn btn-primary btn-xs mb-1" title="Edit"><i class="fa-solid fa-pen-to-square"></i> Edit</a>';
                        } else {
                            $edit_button = '';
                        }
                            
                        $renew_button = '';

                            
                        
                        if (canShowRenewButton($fetch->aprvstatus, $fetch->created_by, $sessionid, $fetch->is_renew, $fetch->todate)) {
                            
                            $renew_button = ' <a href="renew_optr_rate.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1" title="Renew"><i class="fa fa-refresh"></i> Renew</a>';
                            
                        }
                            

                        $output .= '<tr>';
                        $output .= '<td class="text-center">' . $i . '</td>';
                        $output .= '<td class="text-center">' . $organ . '</td>';
                        $output .= '<td class="text-center">' . $prj . '</td>';
                        $output .= '<td class="text-center">' . $sub_prj . '</td>';
                        $output .= '<td class="text-center">' . $state . '</td>';
                        $output .= '<td class="text-center">' . $district . '</td>';
                        $output .= '<td class="text-center">' . $blockname . '</td>';
                        $output .= '<td class="text-center">' . $gpname . '</td>';
                        $output .= '<td class="text-center">' . $optrname . '</td>';
                        $output .= '<td class="text-right font-weight-bold">' . $rate . '</td>';
                            
                        $output .= '<td class="text-center">' . $from_date . '</td>';
                        $output .= '<td class="text-center">' . $to_date . '</td>';
                            
                        $output .= '<td class="text-center">' . $fullname . '</td>';
                        $output .= '<td class="text-center">' . $created_on . '</td>';
                        $output .= '<td class="text-center"><span class="badgereview" style="' . $st_style . '"><b>' . $status . '</b></span></td>';
                        $output .= '<td class="text-center fw-bold"><span style="' . $st_style . '">' . $statusdetail . '</span></td>';
                        $output .= '<td class="text-center fw-bold"><span style="' . $st_style . '">' . $parallel_stageremark . '</span></td>';
                        $output .= '<td class="text-center" style="vertical-align: middle;">
                              <button type="button" class="btn btn-warning btn-xs" onclick="getApprovalHistoryTable(\'' . $table . '\', \'' . $fieldname . '\', \'' . $refid . '\', \'created_on\', \'ASC\')" title="View Approval History"><i class="fa fa-history"></i> History</button>
                        </td>';
                            
                        $output .= '<td class="text-center text-nowrap">' . $view_button . $edit_button . $renew_button . '</td>';
                            
                        $output .= '</tr>';
                        $i++;
                  }
            } else {
                      
                  $output .= '<tr align="center"><td colspan="19"><b style="color:red;">"No Records Found"</b></td></tr>';
                      
            }
      }
}

//Pagination 
$end = min($limit * $page, $total_data);
$string = "Showing " . ($total_data > 0 ? $start + 1 : 0) . " to " . $end . " of " . $total_data . " entries";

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
for ($count = 0; $count < count((array) $page_array); $count++) {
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

            if ($next_id > $total_links) {
                  $next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
                  $sa_llink = '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
            } else {
                  $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $total_links . '" onClick="navPage(' . $total_links . ')">Last</a></li>';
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
$response["testOuput"] = count((array) $mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
      $response["pgHtml"] = '';
} else {
      $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>

<?php
// START: 19-09-2026
if (isset($_POST['action']) && $_POST['action'] === 'get_approval_history') {
      $tableName = $_POST['tableName'] ?? '';
      $foreignKeyName = $_POST['foreignKeyName'] ?? '';
      $created_on = $_POST['created_on'] ?? '';
      $id = $_POST['id'] ?? 0;
      $order = $_POST['order'] ?? 'DESC';
      echo getApprovalHistoryTable($con, $tableName, $foreignKeyName, $id, $created_on, $order);
      exit;
}
// END: 19-09-2026
?>
