<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include "../dbFunctions.php";
$db = new Dbfunctions($con);
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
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

if ($pageName == "Suplrpnd") {
      if ($tabName == 'all') {
            if ($total_data > 0) {
                  $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                  $menuid = getMenuById($con, $url);

                  $i = $start + 1;
                  $mArray = [];
                  $statement = mysqli_query($con, $query);
                  if (!$statement) {
                        die("Error executing query: " . mysqli_error($con));
                  }

                  while ($row = mysqli_fetch_object($statement)) {
                        $stage_no = $row->current_aprvl_stage; //stage no 
                        $stat = $row->payreq_status;
                        $request_amount = $row->payreq_amt;
                        $gettable = 'fin_payreq_aprvl_msg';
                        $colfield1 = 'allpayreqid';
                        $colfield2 = 'stat_msg_by';
                        $colfield3 = 'payreq_status';
                        $stageColumnHistory = 'reqaprvstg';
                        $created_by = $row->payreq_by_id;
                        $dept_id = getdeptid($con, $created_by);
                        $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname,w.spname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z, `prj_subproject` w WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`sprjctnm`=w.`id` AND x.`payreq_id`='$row->pay_request_id'");
                        $fthsplr = mysqli_fetch_object($splrqr);
                        $cre_to = $fthsplr->supplier_name;
                        $prjname = $fthsplr->pname;
                        $sprjname = $fthsplr->spname;
                        $project_id = $row->project_id;
                        $subproj_id = $row->sub_prj;
                        $orgn_id = $row->organisation_id;
                        $group_id_nm = "group_id";
                        $refdata1 = $row->id;
                        $tblid = 'id';
                        $where = "$colfield1 = '$refdata1' ORDER BY `$tblid` DESC LIMIT 1";
                        $group_id = getDbResult($con, $group_id_nm, $gettable, $where);
                        $action_button_show = checkbutton($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id);
                        $empdtls = explode(',', $action_button_show);
                        $sessionid = $_SESSION['ERP_SESS_ID'];

                        if ($fthsplr->po_num) {
                              $ordernumber = "PO Num : " . $fthsplr->po_num;
                        } else {
                              $ordernumber = "Not Available";
                        }

                        //Fetch employee details
                        $rbid = $row->payreq_by_id;
                        $empqr = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$rbid'");
                        if (!$empqr) {
                              die("Error fetching employee details: " . mysqli_error($con));
                        }

                        $empnm = mysqli_fetch_object($empqr);
                        $fullname = $empnm->fullname;


                        if (in_array($sessionid, $empdtls)) {
                              $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $row->id, 'stage_remark', 'payreq_status');
                              $SpStatusFun = getStsandStsdtlsStyle($stat);
                              $tblid = "id";
                              $stageColumnHistory = "reqaprvstg";
                              $dtlstable = "fin_payreq_aprvl_msg";
                              $dtlsrefidcol = "payreqid";
                              $refid = $row->pay_request_id;
                              $dtlsstatuscol = "payreq_status";
                              $getfield_id = "stat_msg_by";
                              $project_id = $row->project_id;
                              $subproj_id = $row->sub_prj;
                              $orgn_id = $row->organisation_id;
                              $group_id_nm = "group_id";
                              $main_table_nm = "fin_all_pay_request";
                              $main_table_stat_nm = "payreq_status";
                              $main_table_stg_nm = "current_aprvl_stage";
                              $statusdetail = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $request_amount, $created_by, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);

                              $sPaRy = [
                                    'sl' => $i,
                                    'id' => $row->id,
                                    'prnums' => ($row->is_multiple_prnum == 0) ? $row->pr_num : '<ul><li>' . implode('</li><li>', explode('#', $row->pr_num)) . '</li></ul>',
                                    'fullname' => $fullname,
                                    'payreq_dt' => $row->payreq_dt,
                                    'payreq_amt' => $db->formatIndianCurrencySP($row->payreq_amt, '1'),
                                    'cre_to' => $cre_to,
                                    'prjname' => $prjname,
                                    'spname' => $sprjname,
                                    'ordernumber' => $ordernumber,
                                    'ststyle' => $SpStatusFun['ststyle'],
                                    'stsbatch' => $SpStatusFun['stsbatch'],
                                    'stname' => $status,
                                    'stdetails' => $statusdetail,
                                    'stage_no' => $stage_no,
                                    'pay_request_id' => $row->pay_request_id,
                              ];
                              $mArray[] = $sPaRy;
                              $i++;
                        }
                  }

                  // Generate output rows
                  $total_data = count($mArray);

                  $l = $start + 1;
                  for ($i = $start; $i < min($start + $limit, $total_data); $i++) {

                        $sArray = $mArray[$i];
                        $output .= '<tr>';
                        $output .= '<td class="text-center">' . $l . '</td>';
                        $output .= '<td class="text-center">' . $sArray['prnums'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['fullname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['payreq_dt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['payreq_amt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['cre_to'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['prjname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['spname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['ordernumber'] . '</td>';
                        $output .= '<td class="text-center fw-bold"><span class="' . $sArray['stsbatch'] . ' ' . $sArray['ststyle'] . '" style="width:100%">' . $sArray['stname'] . '</span></td>';
                        $output .= '<td class="text-center fw-bold"><span style="color:red">' . $sArray['stdetails'] . '</span></td>';
                        $output .= '<td class="text-center"><a href="../payment/supplierPayment/supplier_view.php?id=' . $sArray['pay_request_id'] . '&reqid=' . $sArray['id'] . '&stage_no=' . $sArray['stage_no'] . '&types=pendings" class="btn btn-success btn-xs mb-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> Review</a></td>';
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
                  $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                  $menuid = getMenuById($con, $url);

                  $i = $start + 1;

                  $statement = mysqli_query($con, $filter_query);
                  if (!$statement) {
                        die("Error executing query: " . mysqli_error($con));
                  }

                  while ($row = mysqli_fetch_object($statement)) {

                        $approverarray = [];
                        $stage_no = $row->current_aprvl_stage;
                        $stat = $row->payreq_status;

                        $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname,w.spname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z, `prj_subproject` w WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`sprjctnm`=w.`id` AND x.`payreq_id`='$row->pay_request_id'");
                        $fthsplr = mysqli_fetch_object($splrqr);
                        $cre_to = $fthsplr->supplier_name;
                        $prjname = $fthsplr->pname;
                        $sprjname = $fthsplr->spname;
                        $ordernumber = "PO Num : " . $fthsplr->po_num;

                        $prnums = ($row->is_multiple_prnum == 0) ? $row->pr_num : '<ul><li>' . implode('</li><li>', explode('#', $row->pr_num)) . '</li></ul>';

                        $payreq_dt = $row->payreq_dt;
                        $payreq_amt = $db->formatIndianCurrencySP($row->payreq_amt, '1');

                        // Fetch employee details
                        $rbid = $row->payreq_by_id;
                        $empqr = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$rbid'");
                        if (!$empqr) {
                              die("Error fetching employee details: " . mysqli_error($con));
                        }

                        $empnm = mysqli_fetch_object($empqr);
                        $fullname = $empnm->fullname;

                        $table = "fin_payreq_aprvl_msg";
                        $fieldname = "allpayreqid";
                        $refid = $row->id;

                        $SpStatusFun = getStsandStsdtlsStyle($stat);
                        $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $row->id, 'stage_remark', 'payreq_status');
                        $statusdetail = statuswithother($con, $table, $fieldname, $refid, $stat, 'stat_msg_by');

                        $output .= '<tr>';
                        $output .= '<td class="text-center">' . $i . '</td>';
                        $output .= '<td class="text-center">' . $prnums . '</td>';
                        $output .= '<td class="text-center">' . $fullname . '</td>';
                        $output .= '<td class="text-center">' . $payreq_dt . '</td>';
                        $output .= '<td class="text-center">' . $payreq_amt . '</td>';
                        $output .= '<td class="text-center">' . $cre_to . '</td>';
                        $output .= '<td class="text-center">' . $prjname . '</td>';
                        $output .= '<td class="text-center">' . $sprjname . '</td>';
                        $output .= '<td class="text-center">' . $ordernumber . '</td>';
                        $output .= '<td class="text-center fw-bold"><span class="' . $SpStatusFun['stsbatch'] . ' ' . $SpStatusFun['ststyle'] . '" style="width:100%">' . $status . '</span></td>';
                        $output .= '<td class="text-center fw-bold"><span style="color:red">' . $statusdetail . '</span></td>';
                        $output .= '<td class="text-center"><a href="../payment/supplierPayment/supplier_view.php?id=' . $row->pay_request_id . '&reqid=' . $row->id . '&stage_no=' . $stage_no . '&types=pendings" class="btn btn-success btn-xs mb-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> Review</a></td>';
                        $output .= '</tr>';

                        $i++;
                  }

                  if ($total_data == 0) {
                        $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"There is no data available at this time. Please try again later!!"</b></td></tr>';
                  }
            } else {
                  $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"No data was found. Please try your request again!"</b></td></tr>';
            }
      } else if ($tabName == 'overseas') {
            if ($total_data > 0) {
                  $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                  $menuid = getMenuById($con, $url);
                  $mArray = [];

                  $statement = mysqli_query($con, $query);

                  if (!$statement) {
                        die("Error executing query: " . mysqli_error($con));
                  }

                  while ($row = mysqli_fetch_object($statement)) {
                        $stage_no = $row->current_aprvl_stage;
                        $stat = $row->payreq_status;
                        $request_amount = $row->payreq_amt;
                        $created_by = $row->payreq_by_id;

                        $gettable = 'fin_payreq_aprvl_msg';
                        $colfield1 = 'allpayreqid';
                        $colfield2 = 'stat_msg_by';
                        $colfield3 = 'payreq_status';
                        $stageColumnHistory = 'reqaprvstg';

                        $dept_id = getdeptid($con, $created_by);

                        $pay_request_id = mysqli_real_escape_string($con, $row->pay_request_id);
                        
                        $splrqr = mysqli_query($con, "SELECT x.*, y.supplier_name, z.pname, w.spname FROM fin_payment_request_supplier AS x INNER JOIN prj_supplier AS y ON x.splrnm = y.id INNER JOIN prj_project AS z ON x.prjctnm = z.id INNER JOIN prj_subproject AS w ON x.sprjctnm = w.id WHERE x.payreq_id = '$pay_request_id'");

                        if (!$splrqr) {
                              die("Error fetching supplier details: " . mysqli_error($con));
                        }

                        $fthsplr = mysqli_fetch_object($splrqr);

                        if (!$fthsplr) {
                              continue;
                        }

                        $cre_to = !empty($fthsplr->supplier_name) ? $fthsplr->supplier_name : 'Not Available';
                        $prjname = !empty($fthsplr->pname) ? $fthsplr->pname : 'Not Available';
                        $sprjname = !empty($fthsplr->spname) ? $fthsplr->spname : 'Not Available';

                        $project_id = $row->project_id;
                        $subproj_id = $row->sub_prj;
                        $orgn_id = $row->organisation_id;

                        $group_id_nm = "group_id";
                        $refdata1 = $row->id;
                        $tblid = 'id';

                        $where = "$colfield1 = '$refdata1' ORDER BY `$tblid` DESC LIMIT 1";

                        $group_id = getDbResult($con, $group_id_nm, $gettable, $where);

                        $action_button_show = checkbutton($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id);

                        $empdtls = array_filter(array_map('trim', explode(',', (string)$action_button_show)));
                        $sessionid = $_SESSION['ERP_SESS_ID'];

                        if (!in_array($sessionid, $empdtls)) {
                              continue;
                        }

                        if (!empty($fthsplr->po_num)) {
                              $ordernumber = "PO Num : " . $fthsplr->po_num;
                        } else {
                              $ordernumber = "Not Available";
                        }

                        $rbid = mysqli_real_escape_string($con, $created_by);

                        $empqr = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$rbid' LIMIT 1");

                        if (!$empqr) {
                              die("Error fetching employee details: " . mysqli_error($con));
                        }

                        $empnm = mysqli_fetch_object($empqr);
                        $fullname = $empnm ? $empnm->fullname : 'Not Available';

                        if ($stat == '0') {
                              $status = 'Request Raised';
                        } else {
                              $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $row->id, 'stage_remark', 'payreq_status');
                        }

                        $SpStatusFun = getStsandStsdtlsStyle($stat);

                        $tblid = "id";
                        $stageColumnHistory = "reqaprvstg";
                        $dtlstable = "fin_payreq_aprvl_msg";
                        $dtlsrefidcol = "payreqid";
                        $refid = $row->pay_request_id;
                        $dtlsstatuscol = "payreq_status";
                        $getfield_id = "stat_msg_by";

                        $group_id_nm = "group_id";
                        $main_table_nm = "fin_all_pay_request";
                        $main_table_stat_nm = "payreq_status";
                        $main_table_stg_nm = "current_aprvl_stage";

                        $statusdetail = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $request_amount, $created_by, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);

                        $sPaRy = [
                              'id' => $row->id,
                              'prnums' => ($row->is_multiple_prnum == 0) ? $row->pr_num : '<ul><li>' . implode('</li><li>', explode('#', $row->pr_num)) . '</li></ul>',
                              'fullname' => $fullname,
                              'currency_cd' => $fthsplr->currency_cd,
                              'ex_rate' => $fthsplr->ex_rate,
                              'payreq_dt' => $row->payreq_dt,
                              'payreq_amt' => $row->payreq_amt,
                              'cre_to' => $cre_to,
                              'prjname' => $prjname,
                              'spname' => $sprjname,
                              'ordernumber' => $ordernumber,
                              'ststyle' => $SpStatusFun['ststyle'],
                              'stsbatch' => $SpStatusFun['stsbatch'],
                              'stname' => $status,
                              'stdetails' => $statusdetail,
                              'stage_no' => $stage_no,
                              'pay_request_id' => $row->pay_request_id,
                        ];

                        $mArray[] = $sPaRy;
                  }

                  $total_data = count($mArray);
                  $l = $start + 1;

                  foreach ($mArray as $sArray) {
                        $output .= '<tr>';
                        $output .= '<td class="text-center">' . $l . '</td>';
                        $output .= '<td class="text-center">' . $sArray['prnums'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['fullname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['payreq_dt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['currency_cd'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['ex_rate'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['payreq_amt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['cre_to'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['prjname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['spname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['ordernumber'] . '</td>';
                        $output .= '<td class="text-center fw-bold"><span class="' . $sArray['stsbatch'] . ' ' . $sArray['ststyle'] . '" style="width:100%">' . $sArray['stname'] . '</span></td>';
                        $output .= '<td class="text-center fw-bold"><span style="color:red">' . $sArray['stdetails'] . '</span></td>';
                        $output .= '<td class="text-center"><a href="../payment/supplierPayment/supplier_view.php?id=' . $sArray['pay_request_id'] . '&reqid=' . $sArray['id'] . '&stage_no=' . $sArray['stage_no'] . '&types=pendings" class="btn btn-success btn-xs mb-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> Review</a></td>';
                        $output .= '</tr>';
                        $l++;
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
$page_array = [];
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
