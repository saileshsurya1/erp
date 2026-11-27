<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include "../dbFunctions.php";
$db = new Dbfunctions($con);
//======================================================================================
# Module Name: Finance Module
# Page Name: Payment Request Pending all list. 
# About Page: This page is used for All payment request listing.
# Creation By: Sreedhar Panigrahi
# Creation Date: 10-01-2025
# Modification By: Sreedhar Panigrahi
# Modification Date: 11-01-2025 
# Linked Page(s): Ajax_request_response_Oth.php
# Database Tables: fin_all_pay_request, fin_payreq_aprvl_msg
//======================================================================================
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
$tabName = $_POST['tabName'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
$output33 = '';

$url = "finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php/Operator_payRequest.php";
$menuid = getMenuById($con, $url);

if ($pageName == "Othorpnd") {
      if ($tabName == 'all') {
            if ($total_data > 0) {
                  $i = $start + 1;
                  $dataArray = [];
                  $statement = mysqli_query($con, $query);

                  if (!$statement) {
                        die("Error executing query: " . mysqli_error($con));
                  }

                  while ($row = mysqli_fetch_object($statement)) {
                        $stat = $row->payreq_status;
                        $created_by = $row->payreq_by_id;
                        $stage_no = $row->current_aprvl_stage;
                        $dept_id = getdeptid($con, $created_by);
                        $pay_request_id = $row->pay_request_id;
                        $amt_type = $row->amt_type;
                        $id = $row->id;
                        $employee_ids = explode(",", getapprover($con, $menuid, $stage_no, $stat, '', '', $dept_id, '', $created_by));


                        if (in_array($sessionid, $employee_ids)) {
                              $date_format = getDateFormat($con);
                              $payreq_dt = date($date_format, strtotime($row->payreq_dt));

                              $othertype_query = mysqli_query($con, "SELECT * FROM `fin_payment_request_others` WHERE `payreq_id`='$pay_request_id'");
                              $othertype_row = mysqli_fetch_object($othertype_query);

                              $cre_to = "Not Available";
                              $subprjNm = "Not Available";
                              $prjNm = "Not Available";
                              if ($othertype_row) {
                                    $othrhead = $othertype_row->othrhead;
                                    $HeadNm = $db->shownamefromidAlt('subtypenm', 'fin_grouping_subtype', "id=$othrhead");
                                    $prjid = $othertype_row->prjid;
                                    $prjNm = $db->shownamefromidAlt('pname', 'prj_project', "id=$prjid");
                                    $subprj_id = $othertype_row->subprj_id;
                                    $subprjNm = $db->shownamefromidAlt('spname', 'prj_subproject', "id=$subprj_id");

                                    $subtype_query = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='" . $othertype_row->othrhead . "'");
                                    $subtype_row = mysqli_fetch_object($subtype_query);

                                    if ($subtype_row && $othertype_row->prtclr != 0) {
                                          $particular_query = mysqli_query($con, "SELECT `$subtype_row->col_nm` AS `name` FROM `$subtype_row->lnkwith` WHERE `id`='" . $othertype_row->prtclr . "'");
                                          $particular_row = mysqli_fetch_object($particular_query);
                                          $cre_to = $particular_row ? $particular_row->name : "Not Available";
                                    }
                              }

                              $employee_query = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$created_by'");
                              $employee = mysqli_fetch_object($employee_query);
                              $fullname = $employee->fullname;

                              $status = ($stat == '0')
                                    ? 'Request Raised'
                                    : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $row->id, 'stage_remark', 'payreq_status');

                              $status_style = getStsandStsdtlsStyle($stat);

                              $dataArray[] = [
                                    'sl' => $i,
                                    'id' => $id,
                                    'prnums' => ($row->is_multiple_prnum == 0)
                                          ? $row->pr_num
                                          : '<ul><li>' . implode('</li><li>', explode('#', $row->pr_num)) . '</li></ul>',
                                    'fullname' => $fullname,
                                    'payreq_dt' => $payreq_dt,
                                    'payreq_amt' => $db->formatIndianCurrencySP($row->payreq_amt, '1'),
                                    'amt_type' => $amt_type,
                                    'cre_to' => $cre_to,
                                    'prjNm' => $prjNm,
                                    'sub_prj' => $subprjNm,
                                    'bms' => ($row->is_multiple_prnum == 0)
                                          ? $row->bms
                                          : '<ul><li>' . implode('</li><li>', explode('#', $row->bms)) . '</li></ul>',
                                    'HeadNm' => $HeadNm,
                                    'ststyle' => $status_style['ststyle'],
                                    'stsbatch' => $status_style['stsbatch'],
                                    'stname' => $status,
                                    'pay_request_id' => $pay_request_id,
                                    'emergency_pay' => $row->emergency_pay,
                              ];
                              $i++;
                        }
                  }

                  $total_data = count($dataArray);
                  $l = $start + 1;

                  for ($i = $start; $i < min($start + $limit, $total_data); $i++) {
                        $row = $dataArray[$i];
                        if ($row['emergency_pay'] == '1') {
                              $output .= '<tr class="emgncy">';
                        } else {
                              $output .= '<tr class="bg-org">';
                        }
                        //$output .= '<tr>';
                        $output .= '<td class="text-center">' . $l . '</td>';
                        $output .= '<td class="text-center">' . $row['prnums'] . '</td>';
                        $output .= '<td class="text-center">' . $row['fullname'] . '</td>';
                        $output .= '<td>' . $row['payreq_dt'] . '</td>';
                        $output .= '<td class="text-right">' . $row['payreq_amt'] . '</td>';
                        $output .= '<td class="text-center">' . $row['amt_type'] . '</td>';
                        $output .= '<td class="text-center">' . $row['prjNm'] . '</td>';
                        $output .= '<td class="text-center">' . $row['sub_prj'] . '</td>';
                        $output .= '<td class="text-center">' . $row['HeadNm'] . '</td>';
                        $output .= '<td class="text-center">' . $row['cre_to'] . '</td>';
                        $output .= '<td class="text-center fw-bold"><span class="' . $row['stsbatch'] . ' ' . $row['ststyle'] . '" style="width:100%">' . $row['stname'] . '</span></td>';
                        $output .= '<td class="text-center"><a href="../payment/vwpayrequest.php?id=' . $row['pay_request_id'] . '&reqid=' . $row['id'] . '&stage_no=' . $row['stage_no'] . '&types=pendings" class="btn btn-success btn-xs mb-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> Review</a></td>';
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
                        $url = "finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php/Operator_payRequest.php";
                        $menuid = getMenuById($con, $url);

                        $stat = $row->payreq_status;
                        $created_by = $row->payreq_by_id;
                        $stage_no = $row->current_aprvl_stage;
                        $deptid = getdeptid($con, $created_by);
                        $pay_request_id = $row->pay_request_id;
                        $amt_type = $row->amt_type;
                        $id = $row->id;
                        $order_num = $row->order_num;

                        $date_format = getDateFormat($con);
                        $payreq_dt = date($date_format, strtotime($row->payreq_dt));

                        // Fetch details for "othertype"
                        $cre_to = "Not Available"; // Default value
                        $othertype_query = "SELECT * FROM `fin_payment_request_others` WHERE `payreq_id`='$pay_request_id'";
                        if ($othertype_result = mysqli_query($con, $othertype_query)) {
                              $fthothr = mysqli_fetch_object($othertype_result);
                              $othrhead = $fthothr->othrhead;
                              $HeadNm = $db->shownamefromidAlt('subtypenm', 'fin_grouping_subtype', "id=$othrhead");
                              $prjid = $fthothr->prjid;
                              $prjNm = $db->shownamefromidAlt('pname', 'prj_project', "id=$prjid");
                              $subprj_id = $fthothr->subprj_id;
                              $subprjNm = $db->shownamefromidAlt('spname', 'prj_subproject', "id=$subprj_id");

                              if ($fthothr->prtclr != 0) {
                                    $grouping_query = "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='" . $fthothr->othrhead . "'";
                                    $grouping_result = mysqli_query($con, $grouping_query);
                                    if ($grouping_result && $grouping_row = mysqli_fetch_object($grouping_result)) {
                                          $lnkwith = $grouping_row->lnkwith;
                                          $col_nm = $grouping_row->col_nm;
                                          $prclrid = $fthothr->prtclr;
                                          $details_query = "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'";
                                          $details_result = mysqli_query($con, $details_query);
                                          if ($details_result && $details_row = mysqli_fetch_object($details_result)) {
                                                $cre_to = $details_row->$col_nm;
                                          }
                                    }
                              }
                        }

                        // Fetch employee details
                        $fullname = "NA";
                        $employee_query = "SELECT * FROM `mstr_emp` WHERE `id`='$created_by'";
                        if ($emp_result = mysqli_query($con, $employee_query)) {
                              $fullname_obj = mysqli_fetch_object($emp_result);
                              $fullname = $fullname_obj ? $fullname_obj->fullname : $fullname;
                        }

                        $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $id, 'stage_remark', 'payreq_status');
                        $SpStatusFun = getStsandStsdtlsStyle($stat);
                        $ststyle = $SpStatusFun['ststyle'];
                        $stsbatch = $SpStatusFun['stsbatch'];

                        $prnums = ($row->is_multiple_prnum == 0) ? $row->pr_num : '<ul><li>' . implode('</li><li>', explode('#', $row->pr_num)) . '</li></ul>';
                        $sub_prj = ($row->is_multiple_prnum == 0) ? $row->sub_prj : '<ul><li>' . implode('</li><li>', explode('#', $row->sub_prj)) . '</li></ul>';
                        $bms = ($row->is_multiple_prnum == 0) ? $row->bms : '<ul><li>' . implode('</li><li>', explode('#', $row->bms)) . '</li></ul>';
                        $payreq_amt = $db->formatIndianCurrencySP($row->payreq_amt, '1');

                        $output .= '<tr>';
                        $output .= '<td class="text-center">' . $i . '</td>';
                        $output .= '<td class="text-center">' . $prnums . '</td>';
                        $output .= '<td class="text-center">' . $fullname . '</td>';
                        $output .= '<td>' . $payreq_dt . '</td>';
                        $output .= '<td class="text-right">' . $payreq_amt . '</td>';
                        $output .= '<td class="text-center">' . $amt_type . '</td>';
                        $output .= '<td class="text-center">' . $prjNm . '</td>';
                        $output .= '<td class="text-center">' . $subprjNm . '</td>';
                        $output .= '<td class="text-center">' . $HeadNm . '</td>';
                        $output .= '<td class="text-center">' . $cre_to . '</td>';
                        $output .= '<td class="text-center fw-bold"><span class="' . $stsbatch . ' ' . $ststyle . '" style="width:100%">' . $status . '</span></td>';
                        $output .= '<td class="text-center"><a href="../payment/vwpayrequest.php?id=' . $pay_request_id . '&reqid=' . $id . '&stage_no=' . $stage_no . '&types=pendings" class="btn btn-success btn-xs mb-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> Review</a></td>';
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
