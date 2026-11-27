<?php
$filename = "manual_attendance_report.csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

$file = fopen($filename, "w");
$lineData = array("Sl No", "Type", "Applied Date", "Raised By", "Department", "Organization", "Reporting Authority", "IN/OUT Time", "IN/OUT Bio Time", "Created On", "Status Details", "Status");
fputcsv($file, $lineData);
if (isset($_GET['query'])) {
  $query = $_GET['query'];
}
if (isset($_GET['tab'])) {
  $tab = $_GET['tab'];
}
if ($query && $tab == 'pending_tab') {
  $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
  $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
  $creator = isset($_GET['creator']) ? $_GET['creator'] : '';
  $dept = isset($_GET['dept']) ? $_GET['dept'] : '';
  $searchorg = isset($_GET['searchorg']) ? $_GET['searchorg'] : '';
  $search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';

  if ($newfrmDate !== '' && $newtoDate !== '') {
    $query .= " AND m.`pdate` BETWEEN '$newfrmDate' AND '$newtoDate'";
  } else if ($newfrmDate !== '') {
    $query .= " AND m.`pdate` LIKE '%$newfrmDate%'";
  } else if ($newtoDate !== '') {
    $query .= " AND m.`pdate` LIKE '%$newtoDate%'";
  }

  if ($dept != '') {
    $query .= " AND x.`dept`='$dept'";
  }

  if ($creator != '') {
    $query .= " AND m.`mstr_emp_id`='$creator'";
  }

  if ($searchorg) {
    $query .= " AND p.`id`='$searchorg'";
  }
  if ($search_input_all != '') {
    $query .= " AND (DATE_FORMAT(m.`pdate`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR y.`fullname` LIKE '%" . $search_input_all . "%' OR z.`dept_name` LIKE '%" . $search_input_all . "%' OR z.`dept_name` LIKE '%" . $search_input_all . "%' OR p.`organisation` LIKE '%" . $search_input_all . "%')";
  }

  $sortby = " ORDER BY m.`pdate` DESC";
  $query .= $sortby;
  // echo $query;exit;

  $result = mysqli_query($con, $query);
  $i = 1;
  while ($fetch = mysqli_fetch_object($result)) {

    $url = "hr/attendance/hr_attendance_aprvl.php";
    $menuid = getMenuById($con, $url);
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $stat = $stage_no = '';
    if ($fetch->in_status == '2' && ($fetch->out_status == '2')) {
      if ($fetch->in_status == '2' && ($fetch->in_app_status == '8' || $fetch->in_app_status == '1')) {
        $stat = $fetch->out_app_status;
        $stage_no = $fetch->out_stage;
      } elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '8' || $fetch->in_app_status != '1')) {
        $stat = $fetch->in_app_status;
        $stage_no = $fetch->in_stage;
      }
    } elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '')) {
      $stat = $fetch->in_app_status;
      $stage_no = $fetch->in_stage;
    } elseif ($fetch->out_status == '2' && ($fetch->out_app_status != '')) {
      $stat = $fetch->out_app_status;
      $stage_no = $fetch->out_stage;
    }
    $table = "hr_att_aprvl_history";
    $fieldname = "mstr_id";
    $refid = $fetch->mstr_emp_id;
    $refcolmn = "aprvl_status";
    $getfield = "remark";
    $empid = $fetch->mstr_emp_id;
    $deptid = getdeptid($con, $empid);
    $approver_array = array();
    $project_id = $subproj_id = $request_amount = '';
    $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
    $approver_array[] = $employeeid;

    $approver_values = explode(',', $approver_array[0]);
    if (in_array($sessionid, $approver_values)) {
      $slno = $i;
      //for status...
      if ($stat == '0') {
        $status = 'Raised';
      } else if ($stat == '8') {
        $status = 'Auto Approved';
      } else {
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      }
      //for stage...
      if ($stat == '0' || $stat == '2') {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
      } else {
        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
      }
      //for data fetching...

      if ($fetch->in_status == '2' && ($fetch->out_status == '2')) {
        if ($fetch->in_status == '2' && ($fetch->in_app_status == '8' || $fetch->in_app_status == '1')) {
          $type = 'OUT';
          $att_type = $type;
          $created_on = date('d-m-Y', strtotime($fetch->pdate));
          $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
        } elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '8' || $fetch->in_app_status != '1')) {
          $type = 'IN';
          $att_type = $type;
          $created_on = date('d-m-Y', strtotime($fetch->pdate));
          $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
        }
      } elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '')) {
        $type = 'IN';
        $att_type = $type;
        $created_on = date('d-m-Y', strtotime($fetch->pdate));
        $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
      } elseif ($fetch->out_status == '2' && ($fetch->out_app_status != '')) {
        $type = 'OUT';
        $att_type = $type;
        $created_on = date('d-m-Y', strtotime($fetch->pdate));
        $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
      }

      $ftchbiodata = mysqli_query($con, "SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
      $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
      if (isset($ftchbiodatars->intime) || isset($ftchbiodatars->outtime)) {
        if ($type == 'IN' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s', (strtotime($ftchbiodatars->intime)));
        else if ($type == 'OUT' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s', (strtotime($ftchbiodatars->outtime)));
        else if (isset($ftchbiodatars->intime) || isset($ftchbiodatars->outtime)) $bio_time = '00:00:00';
      } else {
        $bio_time = '00:00:00';
      }

      $entry_time = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
      $created_by = $fetch->fullname;
      $dept_name = $fetch->dept_name;
      $organisation = $fetch->organisation;

      $raftch = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
      $raftchrs = mysqli_fetch_object($raftch);
      $reporting_person = $raftchrs->fullname;

      $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
      fputcsv($file, $lineData);
      $i++;
    }
  }
}
if ($query) {
  $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
  $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
  $creator = isset($_GET['creator']) ? $_GET['creator'] : '';
  $dept = isset($_GET['dept']) ? $_GET['dept'] : '';
  $searchorg = isset($_GET['searchorg']) ? $_GET['searchorg'] : '';
  $search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';

  if ($newfrmDate !== '' && $newtoDate !== '') {
    $query .= " AND m.`pdate` BETWEEN '$newfrmDate' AND '$newtoDate'";
  } else if ($newfrmDate !== '') {
    $query .= " AND m.`pdate` LIKE '%$newfrmDate%'";
  } else if ($newtoDate !== '') {
    $query .= " AND m.`pdate` LIKE '%$newtoDate%'";
  }

  if ($dept != '') {
    $query .= " AND x.`dept`='$dept'";
  }

  if ($creator != '') {
    $query .= " AND m.`mstr_emp_id`='$creator'";
  }

  if ($searchorg) {
    $query .= " AND p.`id`='$searchorg'";
  }
  if ($search_input_all != '') {
    $query .= " AND (DATE_FORMAT(m.`pdate`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR y.`fullname` LIKE '%" . $search_input_all . "%' OR z.`dept_name` LIKE '%" . $search_input_all . "%' OR p.`organisation` LIKE '%" . $search_input_all . "%')";
  }

  $sortby = " ORDER BY x.`pdate` DESC";
  $query .= $sortby;

  $result = mysqli_query($con, $query);
  $i = 1;
  while ($fetch = mysqli_fetch_object($result)) {
    $url = "hr/attendance/hr_attendance_aprvl.php";
    $menuid = getMenuById($con, $url);
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $stat = $stage_no = '';

    if ($fetch->in_status == '2' && ($tab == "all_tab")) {
      $slno = $i;
      $stat = $fetch->in_app_status;
      $stage_no = $fetch->in_stage;
      $table = "hr_att_aprvl_history";
      $fieldname = "mstr_id";
      $refid = $fetch->mstr_emp_id;
      $refcolmn = "aprvl_status";
      $getfield = "remark";
      $empid = $fetch->mstr_emp_id;
      $deptid = getdeptid($con, $empid);
      $approver_array = array();
      $project_id = $subproj_id = $request_amount = '';
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
      $approver_array[] = $employeeid;
      //for status...
      if ($stat == '0') {
        $status = 'Raised';
      } else if ($stat == '8') {
        $status = 'Auto Approved';
      } else {
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      }
      //for stage...
      if ($stat == '0' || $stat == '2') {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
      } else {
        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
      }
      $type = 'IN';
      $att_type = $type;
      $created_on = date('d-m-Y', strtotime($fetch->pdate));
      $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';

      $ftchbiodata = mysqli_query($con, "SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
      $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
      if (isset($ftchbiodatars->intime)) {
        if ($type == 'IN' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s', (strtotime($ftchbiodatars->intime)));
        else if (isset($ftchbiodatars->intime)) $bio_time = '00:00:00';
      } else {
        $bio_time = '00:00:00';
      }
      $entry_time = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
      $created_by = $fetch->fullname;
      $dept_name = $fetch->dept_name;
      $organisation = $fetch->organisation;
      $raftch = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
      $raftchrs = mysqli_fetch_object($raftch);
      $reporting_person = $raftchrs->fullname;

      $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
      fputcsv($file, $lineData);
      $i++;
    }

    if ($fetch->out_status == '2' && ($tab == "all_tab")) {
      $slno = $i;
      $stat = $fetch->out_app_status;
      $stage_no = $fetch->out_stage;
      $table = "hr_att_aprvl_history";
      $fieldname = "mstr_id";
      $refid = $fetch->mstr_emp_id;
      $refcolmn = "aprvl_status";
      $getfield = "remark";
      $empid = $fetch->mstr_emp_id;
      $deptid = getdeptid($con, $empid);
      $approver_array = array();
      $project_id = $subproj_id = $request_amount = '';
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
      $approver_array[] = $employeeid;
      //for status...
      if ($stat == '0') {
        $status = 'Raised';
      } else if ($stat == '8') {
        $status = 'Auto Approved';
      } else {
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      }
      //for stage...
      if ($stat == '0' || $stat == '2') {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
      } else {
        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
      }
      $type = 'OUT';
      $att_type = $type;
      $created_on = date('d-m-Y', strtotime($fetch->pdate));
      $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';

      $ftchbiodata = mysqli_query($con, "SELECT MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
      $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
      if (isset($ftchbiodatars->outtime)) {
        if ($type == 'OUT' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s', (strtotime($ftchbiodatars->outtime)));
        else if (isset($ftchbiodatars->outtime)) $bio_time = '00:00:00';
      } else {
        $bio_time = '00:00:00';
      }
      $entry_time = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
      $created_by = $fetch->fullname;
      $dept_name = $fetch->dept_name;
      $organisation = $fetch->organisation;
      $raftch = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
      $raftchrs = mysqli_fetch_object($raftch);
      $reporting_person = $raftchrs->fullname;

      $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
      fputcsv($file, $lineData);
      $i++;
    }

    if ($fetch->in_status == '2' && ($fetch->in_app_status == '1' || $fetch->in_app_status == '8') &&  ($tab == "aprv_tab")) {
      $slno = $i;
      $stat = $fetch->in_app_status;
      $stage_no = $fetch->in_stage;
      $table = "hr_att_aprvl_history";
      $fieldname = "mstr_id";
      $refid = $fetch->mstr_emp_id;
      $refcolmn = "aprvl_status";
      $getfield = "remark";
      $empid = $fetch->mstr_emp_id;
      $deptid = getdeptid($con, $empid);
      $approver_array = array();
      $project_id = $subproj_id = $request_amount = '';
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
      $approver_array[] = $employeeid;
      //for status...
      if ($stat == '0') {
        $status = 'Raised';
      } else if ($stat == '8') {
        $status = 'Auto Approved';
      } else {
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      }
      //for stage...
      if ($stat == '0' || $stat == '2') {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
      } else {
        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
      }
      $type = 'IN';
      $att_type = $type;
      $created_on = date('d-m-Y', strtotime($fetch->pdate));
      $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';

      $ftchbiodata = mysqli_query($con, "SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
      $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
      if (isset($ftchbiodatars->intime)) {
        if ($type == 'IN' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s', (strtotime($ftchbiodatars->intime)));
        else if (isset($ftchbiodatars->intime)) $bio_time = '00:00:00';
      } else {
        $bio_time = '00:00:00';
      }
      $entry_time = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
      $created_by = $fetch->fullname;
      $dept_name = $fetch->dept_name;
      $organisation = $fetch->organisation;
      $raftch = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
      $raftchrs = mysqli_fetch_object($raftch);
      $reporting_person = $raftchrs->fullname;

      $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
      fputcsv($file, $lineData);
      $i++;
    }

    if ($fetch->out_status == '2' && ($fetch->out_app_status == '1' || $fetch->out_app_status == '8') &&  ($tab == "aprv_tab")) {
      $slno = $i;
      $stat = $fetch->out_app_status;
      $stage_no = $fetch->out_stage;
      $table = "hr_att_aprvl_history";
      $fieldname = "mstr_id";
      $refid = $fetch->mstr_emp_id;
      $refcolmn = "aprvl_status";
      $getfield = "remark";
      $empid = $fetch->mstr_emp_id;
      $deptid = getdeptid($con, $empid);
      $approver_array = array();
      $project_id = $subproj_id = $request_amount = '';
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
      $approver_array[] = $employeeid;
      //for status...
      if ($stat == '0') {
        $status = 'Raised';
      } else if ($stat == '8') {
        $status = 'Auto Approved';
      } else {
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      }
      //for stage...
      if ($stat == '0' || $stat == '2') {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
      } else {
        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
      }
      $type = 'OUT';
      $att_type = $type;
      $created_on = date('d-m-Y', strtotime($fetch->pdate));
      $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';

      $ftchbiodata = mysqli_query($con, "SELECT MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
      $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
      if (isset($ftchbiodatars->outtime)) {
        if ($type == 'OUT' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s', (strtotime($ftchbiodatars->outtime)));
        else if (isset($ftchbiodatars->outtime)) $bio_time = '00:00:00';
      } else {
        $bio_time = '00:00:00';
      }
      $entry_time = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
      $created_by = $fetch->fullname;
      $dept_name = $fetch->dept_name;
      $organisation = $fetch->organisation;
      $raftch = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
      $raftchrs = mysqli_fetch_object($raftch);
      $reporting_person = $raftchrs->fullname;

      $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
      fputcsv($file, $lineData);
      $i++;
    }

    if ($fetch->in_status == '2' && ($fetch->in_app_status == '3') && ($tab == 'rchk_tab')) {
      $slno = $i;
      $stat = $fetch->in_app_status;
      $stage_no = $fetch->in_stage;
      $table = "hr_att_aprvl_history";
      $fieldname = "mstr_id";
      $refid = $fetch->mstr_emp_id;
      $refcolmn = "aprvl_status";
      $getfield = "remark";
      $empid = $fetch->mstr_emp_id;
      $deptid = getdeptid($con, $empid);
      $approver_array = array();
      $project_id = $subproj_id = $request_amount = '';
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
      $approver_array[] = $employeeid;
      //for status...
      if ($stat == '0') {
        $status = 'Raised';
      } else if ($stat == '8') {
        $status = 'Auto Approved';
      } else {
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      }
      //for stage...
      if ($stat == '0' || $stat == '2') {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
      } else {
        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
      }
      $type = 'IN';
      $att_type = $type;
      $created_on = date('d-m-Y', strtotime($fetch->pdate));
      $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';

      $ftchbiodata = mysqli_query($con, "SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
      $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
      if (isset($ftchbiodatars->intime)) {
        if ($type == 'IN' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s', (strtotime($ftchbiodatars->intime)));
        else if (isset($ftchbiodatars->intime)) $bio_time = '00:00:00';
      } else {
        $bio_time = '00:00:00';
      }
      $entry_time = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
      $created_by = $fetch->fullname;
      $dept_name = $fetch->dept_name;
      $organisation = $fetch->organisation;
      $raftch = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
      $raftchrs = mysqli_fetch_object($raftch);
      $reporting_person = $raftchrs->fullname;

      $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
      fputcsv($file, $lineData);
      $i++;
    }

    if ($fetch->out_status == '2' && ($fetch->out_app_status == '3') && ($tab == 'rchk_tab')) {
      $slno = $i;
      $stat = $fetch->out_app_status;
      $stage_no = $fetch->out_stage;
      $table = "hr_att_aprvl_history";
      $fieldname = "mstr_id";
      $refid = $fetch->mstr_emp_id;
      $refcolmn = "aprvl_status";
      $getfield = "remark";
      $empid = $fetch->mstr_emp_id;
      $deptid = getdeptid($con, $empid);
      $approver_array = array();
      $project_id = $subproj_id = $request_amount = '';
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
      $approver_array[] = $employeeid;
      //for status...
      if ($stat == '0') {
        $status = 'Raised';
      } else if ($stat == '8') {
        $status = 'Auto Approved';
      } else {
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      }
      //for stage...
      if ($stat == '0' || $stat == '2') {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
      } else {
        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
      }
      $type = 'OUT';
      $att_type = $type;
      $created_on = date('d-m-Y', strtotime($fetch->pdate));
      $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';

      $ftchbiodata = mysqli_query($con, "SELECT MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
      $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
      if (isset($ftchbiodatars->outtime)) {
        if ($type == 'OUT' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s', (strtotime($ftchbiodatars->outtime)));
        else if (isset($ftchbiodatars->outtime)) $bio_time = '00:00:00';
      } else {
        $bio_time = '00:00:00';
      }
      $entry_time = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
      $created_by = $fetch->fullname;
      $dept_name = $fetch->dept_name;
      $organisation = $fetch->organisation;
      $raftch = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
      $raftchrs = mysqli_fetch_object($raftch);
      $reporting_person = $raftchrs->fullname;

      $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
      fputcsv($file, $lineData);
      $i++;
    }

    if ($fetch->in_status == '2' && ($fetch->in_app_status == '4') && ($tab == 'hold_tab')) {
      $slno = $i;
      $stat = $fetch->in_app_status;
      $stage_no = $fetch->in_stage;
      $table = "hr_att_aprvl_history";
      $fieldname = "mstr_id";
      $refid = $fetch->mstr_emp_id;
      $refcolmn = "aprvl_status";
      $getfield = "remark";
      $empid = $fetch->mstr_emp_id;
      $deptid = getdeptid($con, $empid);
      $approver_array = array();
      $project_id = $subproj_id = $request_amount = '';
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
      $approver_array[] = $employeeid;
      //for status...
      if ($stat == '0') {
        $status = 'Raised';
      } else if ($stat == '8') {
        $status = 'Auto Approved';
      } else {
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      }
      //for stage...
      if ($stat == '0' || $stat == '2') {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
      } else {
        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
      }
      $type = 'IN';
      $att_type = $type;
      $created_on = date('d-m-Y', strtotime($fetch->pdate));
      $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';

      $ftchbiodata = mysqli_query($con, "SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
      $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
      if (isset($ftchbiodatars->intime)) {
        if ($type == 'IN' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s', (strtotime($ftchbiodatars->intime)));
        else if (isset($ftchbiodatars->intime)) $bio_time = '00:00:00';
      } else {
        $bio_time = '00:00:00';
      }
      $entry_time = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
      $created_by = $fetch->fullname;
      $dept_name = $fetch->dept_name;
      $organisation = $fetch->organisation;
      $raftch = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
      $raftchrs = mysqli_fetch_object($raftch);
      $reporting_person = $raftchrs->fullname;

      $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
      fputcsv($file, $lineData);
      $i++;
    }

    if ($fetch->out_status == '2' && ($fetch->out_app_status == '4') && ($tab == 'hold_tab')) {
      $slno = $i;
      $stat = $fetch->out_app_status;
      $stage_no = $fetch->out_stage;
      $table = "hr_att_aprvl_history";
      $fieldname = "mstr_id";
      $refid = $fetch->mstr_emp_id;
      $refcolmn = "aprvl_status";
      $getfield = "remark";
      $empid = $fetch->mstr_emp_id;
      $deptid = getdeptid($con, $empid);
      $approver_array = array();
      $project_id = $subproj_id = $request_amount = '';
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
      $approver_array[] = $employeeid;
      //for status...
      if ($stat == '0') {
        $status = 'Raised';
      } else if ($stat == '8') {
        $status = 'Auto Approved';
      } else {
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      }
      //for stage...
      if ($stat == '0' || $stat == '2') {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
      } else {
        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
      }
      $type = 'OUT';
      $att_type = $type;
      $created_on = date('d-m-Y', strtotime($fetch->pdate));
      $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';

      $ftchbiodata = mysqli_query($con, "SELECT MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
      $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
      if (isset($ftchbiodatars->outtime)) {
        if ($type == 'OUT' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s', (strtotime($ftchbiodatars->outtime)));
        else if (isset($ftchbiodatars->outtime)) $bio_time = '00:00:00';
      } else {
        $bio_time = '00:00:00';
      }
      $entry_time = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
      $created_by = $fetch->fullname;
      $dept_name = $fetch->dept_name;
      $organisation = $fetch->organisation;
      $raftch = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
      $raftchrs = mysqli_fetch_object($raftch);
      $reporting_person = $raftchrs->fullname;

      $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
      fputcsv($file, $lineData);
      $i++;
    }

    if ($fetch->in_status == '2' && ($fetch->in_app_status == '6') && ($tab == 'cncl_tab')) {
      $slno = $i;
      $stat = $fetch->in_app_status;
      $stage_no = $fetch->in_stage;
      $table = "hr_att_aprvl_history";
      $fieldname = "mstr_id";
      $refid = $fetch->mstr_emp_id;
      $refcolmn = "aprvl_status";
      $getfield = "remark";
      $empid = $fetch->mstr_emp_id;
      $deptid = getdeptid($con, $empid);
      $approver_array = array();
      $project_id = $subproj_id = $request_amount = '';
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
      $approver_array[] = $employeeid;
      //for status...
      if ($stat == '0') {
        $status = 'Raised';
      } else if ($stat == '8') {
        $status = 'Auto Approved';
      } else {
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      }
      //for stage...
      if ($stat == '0' || $stat == '2') {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
      } else {
        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
      }
      $type = 'IN';
      $att_type = $type;
      $created_on = date('d-m-Y', strtotime($fetch->pdate));
      $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';

      $ftchbiodata = mysqli_query($con, "SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
      $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
      if (isset($ftchbiodatars->intime)) {
        if ($type == 'IN' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s', (strtotime($ftchbiodatars->intime)));
        else if (isset($ftchbiodatars->intime)) $bio_time = '00:00:00';
      } else {
        $bio_time = '00:00:00';
      }
      $entry_time = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
      $created_by = $fetch->fullname;
      $dept_name = $fetch->dept_name;
      $organisation = $fetch->organisation;
      $raftch = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
      $raftchrs = mysqli_fetch_object($raftch);
      $reporting_person = $raftchrs->fullname;

      $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
      fputcsv($file, $lineData);
      $i++;
    }

    if ($fetch->out_status == '2' && ($fetch->out_app_status == '6') && ($tab == 'cncl_tab')) {
      $slno = $i;
      $stat = $fetch->out_app_status;
      $stage_no = $fetch->out_stage;
      $table = "hr_att_aprvl_history";
      $fieldname = "mstr_id";
      $refid = $fetch->mstr_emp_id;
      $refcolmn = "aprvl_status";
      $getfield = "remark";
      $empid = $fetch->mstr_emp_id;
      $deptid = getdeptid($con, $empid);
      $approver_array = array();
      $project_id = $subproj_id = $request_amount = '';
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
      $approver_array[] = $employeeid;
      //for status...
      if ($stat == '0') {
        $status = 'Raised';
      } else if ($stat == '8') {
        $status = 'Auto Approved';
      } else {
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      }
      //for stage...
      if ($stat == '0' || $stat == '2') {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
      } else {
        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
      }
      $type = 'OUT';
      $att_type = $type;
      $created_on = date('d-m-Y', strtotime($fetch->pdate));
      $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';

      $ftchbiodata = mysqli_query($con, "SELECT MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
      $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
      if (isset($ftchbiodatars->outtime)) {
        if ($type == 'OUT' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s', (strtotime($ftchbiodatars->outtime)));
        else if (isset($ftchbiodatars->outtime)) $bio_time = '00:00:00';
      } else {
        $bio_time = '00:00:00';
      }
      $entry_time = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
      $created_by = $fetch->fullname;
      $dept_name = $fetch->dept_name;
      $organisation = $fetch->organisation;
      $raftch = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
      $raftchrs = mysqli_fetch_object($raftch);
      $reporting_person = $raftchrs->fullname;

      $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
      fputcsv($file, $lineData);
      $i++;
    }
  }
}


fclose($file);
readfile($filename);
// deleting file
unlink($filename);
exit();
