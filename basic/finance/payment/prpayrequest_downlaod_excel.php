<?php
require_once('../../auth.php');
require_once('../../config.php');

$filename = 'prpayrequest.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Organization","Request Number", "Request By","PO Number","PR Number","Project Name","Bussiness Unit","Sub Project Name","Creditor Name","Request Date","Request Amount", "Status", "Status Details","Banking Approval Status");
// fputcsv($file, $column_headers);
$tabid = $_GET['id'];
$sesid = $_GET['sesid'];


$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$emp_name =  $_GET['emp_name'];
$org_name = $_GET['org_name'];
$r_number = $_GET['r_number'];
$r_amount = $_GET['r_amount'];
$status =  $_GET['status'];
$payreqfor = $_GET['payreqfor'];

$datefomat = getdateformat($con); //D-M-Y

if ($date1 != '' && $date2 != '') {
  $date1 = date("Y-m-d", strtotime($_GET['from_date']));
  $date2 = date("Y-m-d", strtotime($_GET['to_date']));
  $dates .= "  AND DATE(z.`payreq_dt`) BETWEEN '$date1' AND '$date2' ";
} else if ($date1) {
  $date1 = date("Y-m-d", strtotime($_GET['from_date']));
  $dates .= "  AND DATE(z.`payreq_dt`) = '$date1' ";
} else if ($date2) {
  $date2 = date("Y-m-d", strtotime($_GET['to_date']));
  $dates .= "  AND DATE(z.`payreq_dt`) = '$date2' ";
} else {
  $dates = "";
}

if ($tabid == '10') {
  $statement = mysqli_query($con, "SELECT u.`po_num`,u.`prnum`,u.`reqamt`,s.`organisation`,u.subprj,u.payreq_id,u.`sreqnum`,a.`pname`,z.`payreq_dt`,t.`prjctnm`,q.`fullname`,z.`payreq_status`,z.`current_aprvl_stage`,z.`payreq_by_id`,z.`pay_request_id`,z.`bank_payment_sts`,t.`splrnm` FROM fin_payment_request_supplier_pr u LEFT JOIN fin_payment_request_supplier t ON(t.payreq_id = u.payreq_id) LEFT JOIN `fin_all_pay_request` z ON(t.`payreq_id`=z.`pay_request_id`) LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN prj_project a ON (t.prjctnm = a.id) LEFT JOIN mstr_emp q ON (q.id = z.payreq_by_id) WHERE z.payment_status='0' ORDER BY `z`.`id` DESC");
} 

$total_results = mysqli_num_rows($statement);

if ($total_results == 0) // Set For Record Not Found 
{
  $Error_message = "NO RECORDS FOUND.";
} else {

  $i = 1;
$all_rows = array();
  $max_action_count = 0;
  while ($result = mysqli_fetch_object($statement)) {
    $requestmun = $result->sreqnum;
    $ponum = $result->po_num;
    $prnum = $result->prnum;
    $projectname = $result->pname;
    $subproject = $result->subprj;
    $payreqdt = $result->payreq_dt;
    $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $result->prjctnm);
    $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
    if($bussinesdet !=''){
       $bussinessname = $bussinesdet;   
    }else{
          $bussinessname = 'Not Available';
    }
    $creditor = getDtls($con, 'supplier_name', 'prj_supplier', 'id', $result->splrnm);
    $requestby = $result->fullname;
    $requestamount = $result->reqamt;
    $stat = $result->payreq_status;
    if ($stat == '0') {
      $statusmess = 'Request Raised';
    } else {
      $statusmess = getstatus($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->payreq_id, 'stage_remark', 'payreq_status');
    }
    $Organization = $result->organisation;
    $url = 'finance/payapproval_rent.php';
    $menuid = getMenuById($con, $url);
    $deptid = getdeptid($con, $result->payreq_by_id);
    $stage_no = $result->current_aprvl_stage;
    if ($stat == 0 || $stat == 2) {
      $pendingstatus =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $result->payreq_by_id);
    } else {
      $pendingstatus = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
    }

    if ($result->bank_payment_sts != '1' && $result->bank_payment_sts != '4' && $result->bank_payment_sts != '5' && $result->bank_payment_sts != '6') {
                $bstatus = 'Banking Approval Pending';
            } elseif ($result->bank_payment_sts == '1') {
                $bstatus = 'Banking Approval Approved';
            } elseif ($result->bank_payment_sts == '4') {
                $bstatus = 'Reject By First Approver';
            } elseif ($result->bank_payment_sts == '5') {
                $bstatus = 'Reject By Second Approver';
            } elseif ($result->bank_payment_sts == '6') {
                $bstatus = 'Reject By Third Approver';
            }
    $data = array($i,$Organization,$requestmun,$requestby,$ponum,$prnum,$projectname,$bussinessname,$subproject,$creditor,$payreqdt,$requestamount,$statusmess,$pendingstatus,$bstatus);
   $actioncols = array();
    $action_count = 0;
    $prev_created_on = null;
    $history_qry = mysqli_query($con, "SELECT `stage_remark`, `stat_msg_by`, `created_on` FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '" . $result->pay_request_id . "' AND `reqaprvstg` != '0' ORDER BY `id` ASC");
    while ($history_row = mysqli_fetch_object($history_qry)) {
      $action_index = $action_count + 1; // 1-based position of this action
      $action_by_name = 'Not Available';
      if ($history_row->stat_msg_by != '') {
        $action_emp_qry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id` = '" . $history_row->stat_msg_by . "'");
        $action_emp = mysqli_fetch_object($action_emp_qry);
        if ($action_emp && $action_emp->fullname != '') {
          $action_by_name = $action_emp->fullname;
        }
      }
      $has_valid_date = ($history_row->created_on != '' && $history_row->created_on != '0000-00-00 00:00:00');
      if ($has_valid_date) {
        $action_date = date($datefomat, strtotime($history_row->created_on)) . " " . date('h:i A', strtotime($history_row->created_on));
      } else {
        $action_date = 'Not Available';
      }

      $actioncols[] = $history_row->stage_remark;
      $actioncols[] = $action_by_name;
      $actioncols[] = $action_date;

      // Time Interval column only exists from Action 2 onward 
      if ($action_index > 1) {
        $time_interval = '';
        if ($prev_created_on !== null && $has_valid_date) {
          $time_interval = getTimeInterval($prev_created_on, $history_row->created_on);
        }
        $actioncols[] = $time_interval;
      }
      if ($has_valid_date) {
        $prev_created_on = $history_row->created_on;
      }

      $action_count++;
    }
    if ($action_count > $max_action_count) {
      $max_action_count = $action_count;
    }

    $all_rows[] = array('base' => $data, 'action_count' => $action_count, 'action_cols' => $actioncols);
    $i++;
  }

  function dynamicActionColCount($n)
  {
    if ($n <= 0) {
      return 0;
    }
    return 3 + (($n - 1) * 4);
  }

  // number of dynamic Action / Action By / Action Date / Time Interval column sets
  for ($a = 1; $a <= $max_action_count; $a++) {
    $column_headers[] = "Action Status " . $a;
    $column_headers[] = "Action By " . $a;
    $column_headers[] = "Action Date " . $a;
    if ($a > 1) {
      $column_headers[] = "Time Interval " . $a;
    }
  }
  fputcsv($file, $column_headers);

  foreach ($all_rows as $row) {
    $pad_needed = dynamicActionColCount($max_action_count) - dynamicActionColCount($row['action_count']);
    $action_cols = $row['action_cols'];
    for ($p = 0; $p < $pad_needed; $p++) {
      $action_cols[] = '';
    }
    $final_row = array_merge($row['base'], $action_cols);
    fputcsv($file, $final_row);
  }
}
fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

unlink($filename);
exit();


function getTimeInterval($start, $end)
{
  $startTime = strtotime($start);
  $endTime = strtotime($end);

  if (!$startTime || !$endTime || $endTime < $startTime) {
    return '';
  }

  $diff = $endTime - $startTime;

  $days = floor($diff / 86400);
  $hours = floor(($diff % 86400) / 3600);
  $minutes = floor(($diff % 3600) / 60);

  $parts = array();
  if ($days > 0) {
    $parts[] = $days . "d";
  }
  if ($hours > 0) {
    $parts[] = $hours . "h";
  }
  if ($minutes > 0 || empty($parts)) {
    $parts[] = $minutes . "m";
  }

  return implode(" ", $parts);
}

function getdateformat($con)
{ // get currency form dynamic table

  $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");

  $getdate = mysqli_fetch_assoc($getdateformatdetails);

  return $getdate['value'];
}

function getMenuById($con, $menuurl)
{

  $getmenuid = mysqli_query($con, "SELECT `id` FROM `master_menu` WHERE menu_link LIKE '" . $menuurl . "'");

  $getmenid = mysqli_fetch_object($getmenuid);

  $menuid = $getmenid->id;

  return $menuid;
}

//get department id from employee id

function getdeptid($con, $employeeid)
{

  $deptdetails = mysqli_query($con, "SELECT x.department_id as department_id, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='" . $employeeid . "' UNION (SELECT x.department_id as department_id, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='" . $employeeid . "')");

  $deptcount = mysqli_num_rows($deptdetails);

  if ($deptcount > 0) {

    $deptcountdetails = mysqli_fetch_object($deptdetails);

    $departmentid = $deptcountdetails->department_id;
  } else {

    $departmentid = 0;
  }
  return $departmentid;
}

//List Status With

function payliststatuswith($con, $menuid, $stage_no, $status, $project_id = '', $subproj_id = '', $dept_id = '', $request_amount = '', $creat_by = '')
{ // For showing pending with
  $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
  $existCount = mysqli_num_rows($approval_sqry);
  if ($existCount == 1) {
    $getapproval = mysqli_fetch_object($approval_sqry);
    $parent_id = $getapproval->id;
    $financial_status = $getapproval->financial_status;
    $cash_range = $getapproval->cash_range_req;
    if ($parent_id != '') {

      if ($financial_status != '1' || $financial_status == '1' && $cash_range != '1') {
        if ($status == '0' || $status == '2') {
          $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

          $stage_count = mysqli_num_rows($approval_sqrydtls);

          if ($stage_count == 0) {

            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");

            $emparray = array();

            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

            $dtlsparentid = $getapprovaldtls->id;

            if ($getapprovaldtls->emp_type == 'IN') {

              $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");

              while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {

                $empappid = $getempdtls->emp_id;

                $empdtlsqry = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '" . $empappid . "'");

                $fetchempdtls = mysqli_fetch_object($empdtlsqry);

                $emparray[] = $fetchempdtls->fullname;
              }
            } else {

              $empdata = getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);

              $empdata = explode(',', $empdata);

              $emparray = getEmpByName($con, $empdata);
            }

            return "Pending With " . $approver = implode(", ", $emparray);
          } else {

            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

            $emparray = array();

            $dtlsparentid = $getapprovaldtls->id;

            if ($getapprovaldtls->emp_type == 'IN') {

              $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");

              while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {

                $empappid = $getempdtls->emp_id;

                $empdtlsqry = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '" . $empappid . "'");

                $fetchempdtls = mysqli_fetch_object($empdtlsqry);

                $emparray[] = $fetchempdtls->fullname;
              }
            } else {

              $empdata = getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);

              $empdata = explode(',', $empdata);

              $emparray = getEmpByName($con, $empdata);
            }

            return "Pending With " . $approver = implode(", ", $emparray);
          }
        }
      } else if ($financial_status == '1' && $cash_range == '1') {
        if ($status == '0' || $status == '2') {

          $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

          $stage_count = mysqli_num_rows($approval_sqrydtls);

          if ($stage_count == 0) {

            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND Stage_no = 0");

            $emparray = array();

            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

            $dtlsparentid = $getapprovaldtls->id;

            if ($getapprovaldtls->emp_type == 'IN') {

              $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");

              while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {

                $empappid = $getempdtls->emp_id;

                $empdtlsqry = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '" . $empappid . "'");

                $fetchempdtls = mysqli_fetch_object($empdtlsqry);

                $emparray[] = $fetchempdtls->fullname;
              }
            } else {

              $empdata = getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);

              $empdata = explode(',', $empdata);

              $emparray = getEmpByName($con, $empdata);
            }

            return "Pending With " . $approver = implode(", ", $emparray);
          } else {

            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

            $emparray = array();

            $dtlsparentid = $getapprovaldtls->id;

            if ($getapprovaldtls->emp_type == 'IN') {

              $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");

              while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {

                $empappid = $getempdtls->emp_id;

                $empdtlsqry = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '" . $empappid . "'");

                $fetchempdtls = mysqli_fetch_object($empdtlsqry);

                $emparray[] = $fetchempdtls->fullname;
              }
            } else {

              $empdata = getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);

              $empdata = explode(',', $empdata);

              $emparray = getEmpByName($con, $empdata);
            }

            return "Pending With " . $approver = implode(", ", $emparray);
          }
        }
      }
    } else {
      $approver = "No One Assign To This";
      return $approver;
    }
  } else {
    $approver = "No One Assign To This";
    return $approver;
  }
}

// status with for cancel,recheck from details table

function statuswithother($con, $table, $fieldname, $refid, $stat, $getfield)
{
  $resultdetails = mysqli_query($con, "SELECT x." . $getfield . ",y.fullname FROM " . $table . " x, `mstr_emp` y WHERE x." . $fieldname . "= " . $refid . " AND  x." . $getfield . " = y.`id` ORDER BY x.id DESC LIMIT 1");

  $getstatusdtls = mysqli_fetch_object($resultdetails);

  if ($stat == 1) {

    $actionmsg = "Approved By " . $getstatusdtls->fullname;
  } else if ($stat == 4) {

    $actionmsg = "Hold By " . $getstatusdtls->fullname;
  } else if ($stat == 3) {

    $actionmsg = "Recheck By " . $getstatusdtls->fullname;
  } else if ($stat == 6) {

    $actionmsg = "Reject By " . $getstatusdtls->fullname;
  } else {
    $actionmsg = "Pending with others";
  }

  return $actionmsg;
} //For Emp id get for approval

function getEmpIdAprv($con, $emp_type, $project_id = '', $subproj_id = '', $dept_id = '', $reqby_id = '')

{

  if ($emp_type == 'BH') {

    $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `module_prj_assignment` x, `module_set_position` y WHERE
  
          x.`prj_id`='$project_id' and x.`subprj_id`='$subproj_id' and x.`bsnsunit_id`=y.`position` and y.`abbreviation`='$emp_type'
  
         ");

    $emplid = array();

    foreach ($splrsql as $key => $value) {

      $emplid[] = $value['head_name'];
    }

    return $employeeid = implode(",", $emplid);
  } else if ($emp_type == 'ZH') {



    $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `module_prj_assignment` x, `module_set_position` y WHERE
  
          x.`prj_id`='$project_id' and x.`subprj_id`='$subproj_id' and x.`zone_id`=y.`position` and y.`abbreviation`='$emp_type'
  
         ");

    $emplid = array();

    foreach ($splrsql as $key => $value) {

      $emplid[] = $value['head_name'];
    }

    return $employeeid = implode(",", $emplid);
  } else if ($emp_type == 'DH') {



    $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `hr_department` x, `module_set_position` y WHERE x.`id`=y.`position` and y.`abbreviation`='$emp_type' AND y.`position`='$dept_id' ");

    $emplid = array();

    foreach ($splrsql as $key => $value) {

      $emplid[] = $value['head_name'];
    }

    return $employeeid = implode(",", $emplid);
  } else if ($emp_type == 'VH') {

    $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `hr_department` x, `module_set_position` y WHERE x.`id`=y.`position` and y.`abbreviation`='$emp_type' AND y.`position`='$dept_id'");

    $emplid = array();

    foreach ($splrsql as $key => $value) {

      $emplid[] = $value['head_name'];
    }

    return $employeeid = implode(",", $emplid);
  } else if ($emp_type == 'PM') {

    $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `prj_subproject` x, `module_set_position` y WHERE x.`id`=y.`sub_prj` and y.`abbreviation`='$emp_type' AND y.`sub_prj`='$subproj_id'");

    $emplid = array();

    foreach ($splrsql as $key => $value) {

      $emplid[] = $value['head_name'];
    }

    return $employeeid = implode(",", $emplid);
  } else if ($emp_type == 'PI') {

    $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `prj_subproject` x, `module_set_position` y WHERE x.`id`=y.`sub_prj` and y.`abbreviation`='$emp_type' AND y.`sub_prj`='$subproj_id'");

    $emplid = array();

    foreach ($splrsql as $key => $value) {

      $emplid[] = $value['head_name'];
    }

    return $employeeid = implode(",", $emplid);
  } else if ($emp_type == 'RA') {

    $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$reqby_id' AND y.`auth_dept`='$dept_id'");

    $emplid = array();

    foreach ($splrsql as $key => $value) {

      $emplid[] = $value['auth_emp_id'];
    }

    return $employeeid = implode(",", $emplid);
  }
}

// to get emp name by id

function getEmpByName($con, $empdata)

{
  $emparr = array();
  foreach ($empdata as $key => $value) {

    $splyqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$value'  ");

    $fthst = mysqli_fetch_object($splyqr);

    $emparr[] = $fthst->fullname;
  }

  if (count($emparr) > 0) {
    $emparray = $emparr;
  } else {
    $emparray = "Not available";
  }

  return $emparray;
}

// get status 
// get status

function getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn)
{
  $resultdetails = mysqli_query($con, "SELECT " . $getfield . " as remark," . $refcolmn . " as status FROM " . $table . "  WHERE " . $fieldname . "= " . $refid . " AND " . $refcolmn . " != '10'  ORDER BY id DESC LIMIT 1");

  if (mysqli_num_rows($resultdetails) > 0) {

    $getstatusdata = mysqli_fetch_object($resultdetails);

    if (!empty($getstatusdata->remark)) {

      $custatus = $getstatusdata->remark;
    } else {

      if ($getstatusdata->status == '3') {

        $custatus = 'Recheck';
      } else if ($getstatusdata->status == '6') {

        $custatus = 'Reject';
      } else if ($getstatusdata->status == '4') {

        $custatus = 'Hold';
      } else if ($getstatusdata->status == '2') {

        $custatus = "Pending Stage";
      } else {

        $custatus = "Request Raised";
      }
    }
  } else {

    $custatus = "Not Available";
  }

  return $custatus;
}
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
  $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
  while ($fetchs = mysqli_fetch_object($sqlqry)) {
    $returnfld = $fetchs->$scrchfld;
  }
  return $returnfld;
}
