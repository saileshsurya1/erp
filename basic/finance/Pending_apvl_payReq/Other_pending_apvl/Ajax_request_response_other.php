<?php
require_once('../../../config.php');
error_reporting(E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR | E_PARSE);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
include('../../../approvalmatrixfunction.php');
include "../../dbFunctions.php";
$db = new Dbfunctions($con);
if (session_id() == "") {
      session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

// error_reporting(E_ALL);
// // Force PHP to display the errors on screen
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');


$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
$limit = ($limit > 0) ? $limit : 10;
$page = 1;
if (isset($_POST['page']) && (int)$_POST['page'] > 0) {
      if ((int)$_POST['page'] > 1) {
            $start = (((int)$_POST['page'] - 1) * $limit);
            $page = (int)$_POST['page'];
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
$query = isset($_POST['query']) ? trim($_POST['query']) : '';
$pageName = isset($_POST['pageName']) ? $_POST['pageName'] : '';
$tabName = isset($_POST['tabName']) ? $_POST['tabName'] : 'all';

if ($query === '') {
      echo json_encode(array(
            "tbl" => '<tr><td colspan="13" class="text-center text-danger">Invalid or empty query.</td></tr>',
            "pgHtml" => '',
            "test" => ''
      ));
      exit;
}
//$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . (int)$start . ', ' . (int)$limit;
$statement = mysqli_query($con, $query);

if (!$statement) {
      http_response_code(500);
      echo json_encode(array(
            "tbl" => '<tr><td colspan="13" class="text-center text-danger">Unable to load records.</td></tr>',
            "pgHtml" => '',
            "error" => mysqli_error($con)
      ));
      exit;
}

$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);

if (!$statement) {
      http_response_code(500);
      echo json_encode(array(
            "tbl" => '<tr><td colspan="13" class="text-center text-danger">Unable to load records.</td></tr>',
            "pgHtml" => '',
            "error" => mysqli_error($con)
      ));
      exit;
}

$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
$output33 = '';

if ($pageName == "otherpnd") {
      if ($tabName == 'all') {
            if ($total_data > 0) {
                  $i = $start + 1;
                  $dataArray = [];
                  $statement = mysqli_query($con, $query);

                  if (!$statement) {
                        die("Error executing query: " . mysqli_error($con));
                  }

                  while ($row = mysqli_fetch_object($statement)) {
                        $pay_request_id = $row->pay_request_id;
                        $amt_type = $row->amt_type;
                        $id = $row->id;
                        $orgn_id = $row->organisation_id;
                        $date_format = getDateFormat($con);
                        $payreq_dt = date($date_format, strtotime($row->payreq_dt));
                        $fullname = getemployeedetails($con, $row->payreq_by_id);
                        $organ = getDtls($con, 'organisation', 'prj_organisation', 'id', $row->organisation_id);
                        $debtqry = mysqli_query($con, "SELECT x.id as groupingHeadId,x.subtypenm,z.pname,a.spname, y.prtclr FROM fin_grouping_subtype x,fin_payment_request_others y,prj_project z,prj_subproject a WHERE y.othrhead = x.id AND y.prjid=z.id AND y.subprj_id=a.id AND y.payreq_id=$pay_request_id");
                        $debtfetch = mysqli_fetch_object($debtqry);

                        $prj = !empty($debtfetch->pname) ? $debtfetch->pname : "Not Available";
                        $sub_prj = !empty($debtfetch->spname) ? $debtfetch->spname : "Not Available";

                        // Sreedhar Newly Added 21-08-2026
                        $prclrid = $debtfetch->prtclr;
                        $groupingHeadId = $debtfetch->groupingHeadId;

                        // $pymmentTo = getGroupingSubtypeName($con,$groupingHeadId,$prclrid);
                        $pymmentTo = $db->getGroupingSubtypeName($groupingHeadId, $prclrid);
                        // Ended Sreedhar Newly added for the party Name

                        $url = "finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php";
                        $menuid = getMenuById($con, $url);
                        $stage_no = $row->current_aprvl_stage;
                        $stat = $row->payreq_status;
                        $created_by = $row->payreq_by_id;
                        $requestamt = $row->payreq_amt;
                        $prj_id = $row->project_id;
                        $subprj_id = $row->sub_prj;
                        $table = 'fin_payreq_aprvl_msg';
                        $fieldname = 'payreqid';
                        $refid = $row->pay_request_id;
                        $refcolmn = 'payreq_status';
                        $stage_nm = 'reqaprvstg';
                        $getfield_id = "stat_msg_by";
                        $dept_id = getdeptid($con, $created_by);
                        $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                        $group_id = getDbResult($con, 'group_id', $table, $where);
                                          $main_table_nm = "fin_all_pay_request";
                  $main_table_stat_nm = "payreq_status";
                  $main_table_stg_nm = "current_aprvl_stage";
                        $approver_array = [];
                        $approvar = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id, 'group_id', $group_id);

                        $approver_array[] = $approvar;
                        $approver_values = explode(',', $approver_array[0]);

                        if (in_array($sessionid, $approver_values)) {
                              $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $row->id, 'stage_remark', 'payreq_status');

                              //$status_style = getStsandStsdtlsStyle($stat);
                              //for status color...  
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
                              $tblid = "id";
                              $stageColumnHistory = "reqaprvstg";
                              $dtlstable = "fin_payreq_aprvl_msg";
                              $dtlsrefidcol = "payreqid";
                              $refid = $row->pay_request_id;
                              $dtlsstatuscol = "payreq_status";
                              $getfield_id = "stat_msg_by";
                              $project_id = $row->project_id;
                              $subproj_id = $row->sub_prj;
                              $statusdetail = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $requestamt, $created_by, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id, 'group_id', $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);

                              $dataArray[] = [
                                    'sl' => $i,
                                    'id' => $id,
                                    'prnums' => ($row->is_multiple_prnum == 0)
                                          ? $row->pr_num
                                          : '<ul><li>' . implode('</li><li>', explode('#', $row->pr_num)) . '</li></ul>',
                                    'organisation' => $organ,
                                    'fullname' => $fullname,
                                    'payreq_dt' => $payreq_dt,
                                    'payreq_amt' => $db->formatIndianCurrencySP($row->payreq_amt, '1'),
                                    'debtor' => $debtfetch->subtypenm,
                                    'PartyName' => $pymmentTo,
                                    'prj' => $prj,
                                    'sub_prj' => $sub_prj,

                                    // 'ststyle' => $status_style['ststyle'],
                                    // 'stsbatch' => $status_style['stsbatch'],
                                    // 'stname' => $status,
                                    "status_all" => '<span class= "badgereview" style="' . $st_style . '"><b>' . $status . '</b></span>',
                                    'stdetails' => $statusdetail,
                                    'pay_request_id' => $pay_request_id,
                                    'stage_no' => $stage_no,
                              ];
                              $i++;
                        }
                  }

                  $total_data = count($dataArray);
                  $l = $start + 1;

                  for ($i = $start; $i < min($start + $limit, $total_data); $i++) {
                        $row = $dataArray[$i];
                        $output .= '<tr>';
                        $output .= '<td class="text-center">' . $l . '</td>';
                        $output .= '<td class="text-center">' . $row['prnums'] . '</td>';
                        $output .= '<td class="text-center">' . $row['organisation'] . '</td>';
                        $output .= '<td class="text-center">' . $row['fullname'] . '</td>';
                        $output .= '<td>' . $row['payreq_dt'] . '</td>';
                        $output .= '<td class="text-right">' . $row['payreq_amt'] . '</td>';
                        $output .= '<td class="text-center">' . $row['debtor'] . '</td>';
                        $output .= '<td class="text-center">' . $row['PartyName'] . '</td>';
                        $output .= '<td class="text-center">' . $row['prj'] . '</td>';
                        $output .= '<td class="text-center">' . $row['sub_prj'] . '</td>';
                        //$output .= '<td class="text-center fw-bold"><span class="' . $row['stsbatch'] . ' ' . $row['ststyle'] . '" style="width:100%">' . $row['stname'] . '</span></td>';
                        $output .= '<td class="text-center">' . $row['status_all'] . '</td>';
                        $output .= '<td class="text-center fw-bold"><span style="color:red">' . $row['stdetails'] . '</span></td>';
                        $output .= '<td class="text-center"><a href="../../payment/otherPayment/otherpayreq_view.php?id=' . $row['pay_request_id'] . '&reqid=' . $row['id'] . '&stage_no=' . $row['stage_no'] . '&types=pendings" class="btn btn-success btn-xs mb-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> View</a></td>';
                        $output .= '</tr>';
                        $l++;
                  }


            } else {
                  $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"No data was found. Please try your request again!"</b></td></tr>';
            }
      } else if ($tabName == 'urgent') {
            if ($total_data > 0) {
                  $i = $start + 1;
                  $dataArray = [];
                  $statement = mysqli_query($con, $query);

                  if (!$statement) {
                        die("Error executing query: " . mysqli_error($con));
                  }

                  while ($row = mysqli_fetch_object($statement)) {
                        $pay_request_id = $row->pay_request_id;
                        $amt_type = $row->amt_type;
                        $id = $row->id;
                        $orgn_id = $row->organisation_id;
                        $date_format = getDateFormat($con);
                        $payreq_dt = date($date_format, strtotime($row->payreq_dt));
                        $fullname = getemployeedetails($con, $row->payreq_by_id);
                        $organ = getDtls($con, 'organisation', 'prj_organisation', 'id', $row->organisation_id);
                        $debtqry = mysqli_query($con, "SELECT x.id as groupingHeadId, x.subtypenm,z.pname,a.spname, y.prtclr FROM fin_grouping_subtype x,fin_payment_request_others y,prj_project z,prj_subproject a WHERE y.othrhead = x.id AND y.prjid=z.id AND y.subprj_id=a.id AND y.payreq_id=$pay_request_id");
                        $debtfetch = mysqli_fetch_object($debtqry);

                        $prj = !empty($debtfetch->pname) ? $debtfetch->pname : "Not Available";
                        $sub_prj = !empty($debtfetch->spname) ? $debtfetch->spname : "Not Available";

                        // Sreedhar Newly Added 21-08-2026
                        $prclrid = $debtfetch->prtclr;
                        $groupingHeadId = $debtfetch->groupingHeadId;

                        // $pymmentTo = getGroupingSubtypeName($con,$groupingHeadId,$prclrid);
                        $pymmentTo = $db->getGroupingSubtypeName($groupingHeadId, $prclrid);
                        // Ended Sreedhar Newly added for the party Name


                        $url = "finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php";
                        $menuid = getMenuById($con, $url);
                        $stage_no = $row->current_aprvl_stage;
                        $stat = $row->payreq_status;
                        $created_by = $row->payreq_by_id;
                        $requestamt = $row->payreq_amt;
                        $prj_id = $row->project_id;
                        $subprj_id = $row->sub_prj;
                        $table = 'fin_payreq_aprvl_msg';
                        $fieldname = 'payreqid';
                        $refid = $row->pay_request_id;
                        $refcolmn = 'payreq_status';
                        $stage_nm = 'reqaprvstg';
                        $getfield_id = "stat_msg_by";
                        $dept_id = getdeptid($con, $created_by);
                        $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                        $group_id = getDbResult($con, 'group_id', $table, $where);
                                          $main_table_nm = "fin_all_pay_request";
                  $main_table_stat_nm = "payreq_status";
                  $main_table_stg_nm = "current_aprvl_stage";
                        $approver_array = [];
                        $approvar = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id, 'group_id', $group_id);

                        $approver_array[] = $approvar;
                        $approver_values = explode(',', $approver_array[0]);

                        if (in_array($sessionid, $approver_values)) {
                              $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $row->id, 'stage_remark', 'payreq_status');

                              //$status_style = getStsandStsdtlsStyle($stat);
                              //for status color...  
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
                              $tblid = "id";
                              $stageColumnHistory = "reqaprvstg";
                              $dtlstable = "fin_payreq_aprvl_msg";
                              $dtlsrefidcol = "payreqid";
                              $refid = $row->pay_request_id;
                              $dtlsstatuscol = "payreq_status";
                              $getfield_id = "stat_msg_by";
                              $project_id = $row->project_id;
                              $subproj_id = $row->sub_prj;
                              $statusdetail = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $requestamt, $created_by, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id, 'group_id', $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);

                              $dataArray[] = [
                                    'sl' => $i,
                                    'id' => $id,
                                    'prnums' => ($row->is_multiple_prnum == 0)
                                          ? $row->pr_num
                                          : '<ul><li>' . implode('</li><li>', explode('#', $row->pr_num)) . '</li></ul>',
                                    'organisation' => $organ,
                                    'fullname' => $fullname,
                                    'payreq_dt' => $payreq_dt,
                                    'payreq_amt' => $db->formatIndianCurrencySP($row->payreq_amt, '1'),
                                    'debtor' => $debtfetch->subtypenm,
                                    'paymentTo' => $pymmentTo,
                                    'prj' => $prj,
                                    'sub_prj' => $sub_prj,

                                    // 'ststyle' => $status_style['ststyle'],
                                    // 'stsbatch' => $status_style['stsbatch'],
                                    // 'stname' => $status,
                                    "status_all" => '<span class= "badgereview" style="' . $st_style . '"><b>' . $status . '</b></span>',
                                    'stdetails' => $statusdetail,
                                    'pay_request_id' => $pay_request_id,
                                    'stage_no' => $stage_no,
                              ];
                              $i++;
                        }
                  }

                  $total_data = count($dataArray);
                  $l = $start + 1;

                  for ($i = $start; $i < min($start + $limit, $total_data); $i++) {
                        $row = $dataArray[$i];
                        $output .= '<tr>';
                        $output .= '<td class="text-center">' . $l . '</td>';
                        $output .= '<td class="text-center">' . $row['prnums'] . '</td>';
                        $output .= '<td class="text-center">' . $row['organisation'] . '</td>';
                        $output .= '<td class="text-center">' . $row['fullname'] . '</td>';
                        $output .= '<td>' . $row['payreq_dt'] . '</td>';
                        $output .= '<td class="text-right">' . $row['payreq_amt'] . '</td>';
                        $output .= '<td class="text-center">' . $row['debtor'] . '</td>';
                        $output .= '<td class="text-center">' . $row['paymentTo'] . '</td>';
                        $output .= '<td class="text-center">' . $row['prj'] . '</td>';
                        $output .= '<td class="text-center">' . $row['sub_prj'] . '</td>';
                        //$output .= '<td class="text-center fw-bold"><span class="' . $row['stsbatch'] . ' ' . $row['ststyle'] . '" style="width:100%">' . $row['stname'] . '</span></td>';
                        $output .= '<td class="text-center">' . $row['status_all'] . '</td>';
                        $output .= '<td class="text-center fw-bold"><span style="color:red">' . $row['stdetails'] . '</span></td>';
                        $output .= '<td class="text-center"><a href="../../payment/otherPayment/otherpayreq_view.php?id=' . $row['pay_request_id'] . '&reqid=' . $row['id'] . '&stage_no=' . $row['stage_no'] . '&types=pendings" class="btn btn-success btn-xs mb-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> View</a></td>';
                        $output .= '</tr>';
                        $l++;
                  }

                  if ($total_data == 0) {
                        $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"There is no data available at this time. Please try again later!!"</b></td></tr>';
                  }
            } else {
                  $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"No data was found. Please try your request again!"</b></td></tr>';
            }
      } else if ($tabName == 'hld') {
            if ($total_data > 0) {

                  $i = $start + 1;

                  while ($row = mysqli_fetch_object($statement)) {
                        $pay_request_id = $row->pay_request_id;
                        $stage_no = $row->current_aprvl_stage;
                        $stat = $row->payreq_status;
                        $amt_type = $row->amt_type;
                        $prnums = ($row->is_multiple_prnum == 0) ? $row->pr_num : '<ul><li>' . implode('</li><li>', explode('#', $row->pr_num)) . '</li></ul>';
                        $date_format = getDateFormat($con);
                        $payreq_dt = date($date_format, strtotime($row->payreq_dt));
                        $payreq_amt = $db->formatIndianCurrencySP($row->payreq_amt, '1');
                        $fullname = getemployeedetails($con, $row->payreq_by_id);
                        $organ = getDtls($con, 'organisation', 'prj_organisation', 'id', $row->organisation_id);
                        $debtqry = mysqli_query($con, "SELECT x.id as groupingHeadId, x.subtypenm,z.pname,a.spname, y.prtclr FROM fin_grouping_subtype x,fin_payment_request_others y,prj_project z,prj_subproject a WHERE y.othrhead = x.id AND y.prjid=z.id AND y.subprj_id=a.id AND y.payreq_id=$pay_request_id");
                        $debtfetch = mysqli_fetch_object($debtqry);

                        $prj = !empty($debtfetch->pname) ? $debtfetch->pname : "Not Available";
                        $sub_prj = !empty($debtfetch->spname) ? $debtfetch->spname : "Not Available";

                        // Sreedhar Newly Added 21-08-2026
                        $prclrid = $debtfetch->prtclr;
                        $groupingHeadId = $debtfetch->groupingHeadId;

                        // $pymmentTo = getGroupingSubtypeName($con,$groupingHeadId,$prclrid);
                        $pymmentTo = $db->getGroupingSubtypeName($groupingHeadId, $prclrid);
                        // Ended Sreedhar Newly added for the party Name

                        $table = "fin_payreq_aprvl_msg";
                        $fieldname = "allpayreqid";
                        $refid = $row->id;

                        //$status_style = getStsandStsdtlsStyle($stat);
                        $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $row->id, 'stage_remark', 'payreq_status');
                        //for status color...  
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
                        $statusdetail = statuswithother($con, $table, $fieldname, $refid, $stat, 'stat_msg_by');

                        $output .= '<tr>';
                        $output .= '<td class="text-center">' . $i . '</td>';
                        $output .= '<td class="text-center">' . $prnums . '</td>';
                        $output .= '<td class="text-center">' . $organ . '</td>';
                        $output .= '<td class="text-center">' . $fullname . '</td>';
                        $output .= '<td class="text-center">' . $payreq_dt . '</td>';
                        $output .= '<td class="text-right">' . $payreq_amt . '</td>';
                        $output .= '<td class="text-center">' . $debtfetch->subtypenm . '</td>';
                        $output .= '<td class="text-center">' . $pymmentTo . '</td>';
                        $output .= '<td class="text-center">' . $prj . '</td>';
                        $output .= '<td class="text-center">' . $sub_prj . '</td>';
                        //$output .= '<td class="text-center fw-bold"><span class="' . $status_style['stsbatch'] . ' ' . $status_style['ststyle'] . '" style="width:100%">' . $status . '</span></td>';
                        $output .= '<td class="text-center"><span class= "badgereview" style="' . $st_style . '"><b>' . $status . '</b></span></td>';
                        $output .= '<td class="text-center fw-bold"><span style="color:red">' . $statusdetail . '</span></td>';
                        $output .= '<td class="text-center"><a href="../../payment/otherPayment/otherpayreq_view.php?id=' . $row->pay_request_id . '&reqid=' . $row->id . '&stage_no=' . $stage_no . '&types=pendings" class="btn btn-success btn-xs mb-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> View</a></td>';
                        $output .= '</tr>';

                        $i++;
                  }
                  if ($total_data == 0) {
                        $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"There is no data available at this time. Please try again later!!"</b></td></tr>';
                  }
            } else {
                  $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"No data was found. Please try your request again!"</b></td></tr>';
            }
      }
}


$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = (int)ceil($total_data / $limit);
$page_array = array();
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
    </li>
    ';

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
      </li>
        ';
            } else {
                  $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
      } else {
            if ($page_array[$count] == '...') {
                  $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
            } else {
                  $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
      ';
            }
      }
}
$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
        </nav>
    </div>
</div>';


$response["tbl"] = $output;
$response["pgHtml"] = $output1;
$response["test"] = $output33;

echo json_encode($response);

function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
      $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
      while ($fetchs = mysqli_fetch_object($sqlqry)) {
            $returnfld = $fetchs->$scrchfld;
      }
      return $returnfld;
}
