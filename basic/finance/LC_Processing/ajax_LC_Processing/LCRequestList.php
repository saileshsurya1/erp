<?php
require_once('../../../config.php');
require_once('../../../auth.php');

// To Get emp name 
function getEmpByName($con, $empdata)
{
  $emparr = array();

  // Ensure $empdata is always an array
  if (!is_array($empdata)) {
    $empdata = array($empdata);
  }

  foreach ($empdata as $value) {
    $splyqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . intval($value) . "'");
    if ($splyqr && mysqli_num_rows($splyqr) > 0) {
      $fthst = mysqli_fetch_object($splyqr);
      $emparr[] = $fthst->fullname;
    }
  }

  if (count($emparr) > 0) {
    // Return comma-separated string instead of array
    return implode(", ", $emparr);
  } else {
    return "Not available";
  }
}



$sessionid = $_SESSION['ERP_SESS_ID'];
$i = 0;
$lc_request_arr = array();

$arr_dept_head = array("1200","802"); //1st approver (sumitk)
$second_approver = array("1", "12", "42", "895"); //2nd approver (kamlesh)
$third_approver = array("87", "20", "43"); //3rd approver (Sangram Sir and Add Umesh Ch Rout,Rohit Mallik)


if (in_array($sessionid, $arr_dept_head) || in_array($sessionid, $second_approver) || in_array($sessionid, $third_approver)) {
  $where = $myaprv = $myhold = '';

  if (in_array($sessionid, $arr_dept_head)) {
    $where .= "x.aprv_status='0'";
    $myaprv .= "aprvr_stg='1' ";
    $myhold .= "aprvr_stg='7' ";
  }

  if (in_array($sessionid, $second_approver)) {
    $where .= "x.aprv_status='1'";
    $myaprv .= "aprvr_stg='2' ";
    $myhold .= "aprvr_stg='8' ";
  }

  if (in_array($sessionid, $third_approver)) {
    $where .= "x.aprv_status='2'";
    $myaprv .= "aprvr_stg='3' ";
    $myhold .= "aprvr_stg='9' ";
  }
}

if ($_POST['tab_type'] == 'all_list') {
  $result = mysqli_query($con, "SELECT x.*, y.organisation, CASE WHEN x.purpose = 'Supplier' THEN s.supplier_name WHEN x.purpose = 'Vendor' THEN v.vendor_name END AS party_name, a.pname, c.fullname, d.aprvr_id FROM fin_lcr x LEFT JOIN prj_organisation y ON x.org = y.id LEFT JOIN prj_supplier s ON x.party = s.id AND x.purpose = 'Supplier' LEFT JOIN prj_vendor v ON x.party = v.id AND x.purpose = 'Vendor' LEFT JOIN prj_project a ON x.pr_id = a.id LEFT JOIN mstr_emp c ON x.enter_by = c.id LEFT JOIN fin_lcr_req_aprv d ON d.lc_rq_id = x.id
                              WHERE x.`status`='1' AND d.id IN (SELECT MAX(id) FROM fin_lcr_req_aprv WHERE  d.`lc_rq_id`=x.`id` GROUP BY lc_rq_id)  ORDER BY x.`id` DESC");
}

if ($_POST['tab_type'] == 'myrequest_list') {
  $result = mysqli_query($con, "SELECT x.*, y.organisation, CASE WHEN x.purpose = 'Supplier' THEN s.supplier_name WHEN x.purpose = 'Vendor' THEN v.vendor_name END AS party_name, a.pname, c.fullname, d.aprvr_id FROM fin_lcr x LEFT JOIN prj_organisation y ON x.org = y.id LEFT JOIN prj_supplier s ON x.party = s.id AND x.purpose = 'Supplier' LEFT JOIN prj_vendor v ON x.party = v.id AND x.purpose = 'Vendor' LEFT JOIN prj_project a ON x.pr_id = a.id LEFT JOIN mstr_emp c ON x.enter_by = c.id LEFT JOIN fin_lcr_req_aprv d ON d.lc_rq_id = x.id
                              WHERE x.`status`='1' AND x.`created_by`='" . $sessionid . "' AND d.id IN (SELECT MAX(id) FROM fin_lcr_req_aprv WHERE  d.`lc_rq_id`=x.`id` GROUP BY lc_rq_id) ORDER BY x.`id` DESC");
}

if ($_POST['tab_type'] == 'pendingLCR_list') {
  $result = mysqli_query($con, "SELECT x.*, y.organisation, CASE WHEN x.purpose = 'Supplier' THEN s.supplier_name WHEN x.purpose = 'Vendor' THEN v.vendor_name END AS party_name, a.pname, c.fullname, d.aprvr_id FROM fin_lcr x LEFT JOIN prj_organisation y ON x.org = y.id LEFT JOIN prj_supplier s ON x.party = s.id AND x.purpose = 'Supplier' LEFT JOIN prj_vendor v ON x.party = v.id AND x.purpose = 'Vendor' LEFT JOIN prj_project a ON x.pr_id = a.id LEFT JOIN mstr_emp c ON x.enter_by = c.id LEFT JOIN fin_lcr_req_aprv d ON d.lc_rq_id = x.id
                              WHERE x.`status`='1' AND " . $where . " AND d.id IN (SELECT MAX(id) FROM fin_lcr_req_aprv WHERE  d.`lc_rq_id`=x.`id` GROUP BY lc_rq_id) ORDER BY x.`id` DESC");
}

if ($_POST['tab_type'] == 'approvedLCR_list' || $_POST['tab_type'] == 'holdLCR_list') {
  $result = mysqli_query($con, "SELECT x.*, y.organisation, CASE WHEN x.purpose = 'Supplier' THEN s.supplier_name WHEN x.purpose = 'Vendor' THEN v.vendor_name END AS party_name, a.pname, c.fullname, d.aprvr_id FROM fin_lcr x LEFT JOIN prj_organisation y ON x.org = y.id LEFT JOIN prj_supplier s ON x.party = s.id AND x.purpose = 'Supplier' LEFT JOIN prj_vendor v ON x.party = v.id AND x.purpose = 'Vendor' LEFT JOIN prj_project a ON x.pr_id = a.id LEFT JOIN mstr_emp c ON x.enter_by = c.id LEFT JOIN fin_lcr_req_aprv d ON d.lc_rq_id = x.id
                            WHERE  x.`status`='1' AND d.id IN (SELECT MAX(id) FROM fin_lcr_req_aprv WHERE  aprvr_id='" . $sessionid . "' GROUP BY lc_rq_id) ORDER BY x.`id` DESC");
}

if ($_POST['tab_type'] == 'recheckLCR_list') {
  $result = mysqli_query($con, "SELECT x.*, y.organisation, CASE WHEN x.purpose = 'Supplier' THEN s.supplier_name WHEN x.purpose = 'Vendor' THEN v.vendor_name END AS party_name, a.pname, c.fullname, d.aprvr_id FROM fin_lcr x LEFT JOIN prj_organisation y ON x.org = y.id LEFT JOIN prj_supplier s ON x.party = s.id AND x.purpose = 'Supplier' LEFT JOIN prj_vendor v ON x.party = v.id AND x.purpose = 'Vendor' LEFT JOIN prj_project a ON x.pr_id = a.id LEFT JOIN mstr_emp c ON x.enter_by = c.id LEFT JOIN fin_lcr_req_aprv d ON d.lc_rq_id = x.id
                              WHERE  x.`status`='1' AND x.`created_by`='" . $sessionid . "' AND x.aprv_status IN ('4','5','6') AND d.id IN (SELECT MAX(id) FROM fin_lcr_req_aprv WHERE  d.`lc_rq_id`=x.`id` GROUP BY lc_rq_id) ORDER BY x.`id` DESC");
}

if ($_POST['tab_type'] == 'cancelLCR_list') {
  $result = mysqli_query($con, "SELECT x.*, y.organisation, CASE WHEN x.purpose = 'Supplier' THEN s.supplier_name WHEN x.purpose = 'Vendor' THEN v.vendor_name END AS party_name, a.pname, c.fullname, d.aprvr_id FROM fin_lcr x LEFT JOIN prj_organisation y ON x.org = y.id LEFT JOIN prj_supplier s ON x.party = s.id AND x.purpose = 'Supplier' LEFT JOIN prj_vendor v ON x.party = v.id AND x.purpose = 'Vendor' LEFT JOIN prj_project a ON x.pr_id = a.id LEFT JOIN mstr_emp c ON x.enter_by = c.id LEFT JOIN fin_lcr_req_aprv d ON d.lc_rq_id = x.id 
                              WHERE  x.`status`='1' AND x.`created_by`='" . $sessionid . "' AND x.aprv_status IN ('10','11','12') AND d.id IN (SELECT MAX(id) FROM fin_lcr_req_aprv WHERE  d.`lc_rq_id`=x.`id` GROUP BY lc_rq_id) ORDER BY x.`id` DESC");
}

if ($result->num_rows > 0) {
  while ($all_fetch = mysqli_fetch_object($result)) {
    $i++;
    // Clear $allpo array for each iteration
    $allpo = [];
    $purpose = $all_fetch->purpose;
    if ($purpose == "Supplier") {
      // Fetch PO details
      $lc_po_details = mysqli_query($con, "SELECT x.po_no, x.lcr_id, y.po_no AS ponoorginal FROM fin_lcr_po_dtls AS x LEFT JOIN prj_po_order AS y ON x.po_no = y.id WHERE x.status = '1' AND x.lcr_id = '{$all_fetch->id}'");
      while ($fetchd = mysqli_fetch_object($lc_po_details)) {
        $allpo[] = $fetchd->ponoorginal;
      }
      $allpono = implode(",", $allpo);
    } else if ($purpose == "Vendor") {
      $lc_jo_details = mysqli_query($con, "SELECT x.po_no, x.lcr_id, y.jon AS jobnorginal FROM fin_lcr_po_dtls AS x LEFT JOIN prj_joborder_req AS y ON x.po_no = y.id WHERE x.status = '1' AND x.lcr_id = '{$all_fetch->id}'");
      while ($fetchd = mysqli_fetch_object($lc_jo_details)) {
        $alljo[] = $fetchd->jobnorginal;
      }
      $allpono = implode(",", $alljo);
    }
    // Fetch PO total amount
    $lc_request_amnt = mysqli_query($con, "SELECT SUM(amnt) AS req_amnt FROM `fin_lcr_po_dtls` WHERE `lcr_id`='" . $all_fetch->id . "' ");
    $res_lc_request_amnt = mysqli_fetch_object($lc_request_amnt);


    if ($all_fetch->aprv_status == '0') {
      $status = 'Raised';
      $color = 'color:brown';
      $get_emp_nm = getEmpByName($con, $arr_dept_head);
      $status_details = 'Pending With ' . $get_emp_nm;
    }

    if ($all_fetch->aprv_status == '1') {
      $status = '1st Stage Approved';
      $color = 'color:blue';
      $get_emp_nm = getEmpByName($con, $second_approver);
      $status_details = 'Pending With ' . $get_emp_nm;
    }

    if ($all_fetch->aprv_status == '2') {
      $status = '2nd Stage Approved';
      $color = 'color:aqua';
      $get_emp_nm = getEmpByName($con, $third_approver);
      $status_details = 'Pending With ' . $get_emp_nm;
    }

    if ($all_fetch->aprv_status == '3') {
      $status = 'Final Approved';
      $color = 'color:green';
      $aprvd_emp_id = $all_fetch->aprvr_id;
      $get_emp_nm = getEmpByName($con, $aprvd_emp_id);
      $status_details = 'Approved By ' . $get_emp_nm;
    }

    if ($all_fetch->aprv_status == '4') {
      $status = '1st Stage Recheck';
      $color = 'color:#ff8100';
      $rchk_emp_id = $all_fetch->aprvr_id;
      $get_emp_nm = getEmpByName($con, $rchk_emp_id);
      $status_details = 'Recheck By ' . $get_emp_nm;
    }

    if ($all_fetch->aprv_status == '5') {
      $status = '2nd Stage Recheck';
      $color = 'color:#ff8100';
      $rchk_emp_id = $all_fetch->aprvr_id;
      $get_emp_nm = getEmpByName($con, $rchk_emp_id);
      $status_details = 'Recheck By ' . $get_emp_nm;
    }

    if ($all_fetch->aprv_status == '6') {
      $status = '3rd Stage Recheck';
      $color = 'color:#ff8100';
      $rchk_emp_id = $all_fetch->aprvr_id;
      $get_emp_nm = getEmpByName($con, $rchk_emp_id);
      $status_details = 'Recheck By ' . $get_emp_nm;
    }

    if ($all_fetch->aprv_status == '7') {
      $status = '1st Stage Hold';
      $color = 'color:#ff005e';
      $hold_emp_id = $all_fetch->aprvr_id;
      $get_emp_nm = getEmpByName($con, $hold_emp_id);
      $status_details = 'Hold By ' . $get_emp_nm;
    }

    if ($all_fetch->aprv_status == '8') {
      $status = '2nd Stage Hold';
      $color = 'color:#ff005e';
      $hold_emp_id = $all_fetch->aprvr_id;
      $get_emp_nm = getEmpByName($con, $hold_emp_id);
      $status_details = 'Hold By ' . $get_emp_nm;
    }

    if ($all_fetch->aprv_status == '9') {
      $status = '3rd Stage Hold';
      $color = 'color:#ff005e';
      $hold_emp_id = $all_fetch->aprvr_id;
      $get_emp_nm = getEmpByName($con, $hold_emp_id);
      $status_details = 'Hold By ' . $get_emp_nm;
    }

    if ($all_fetch->aprv_status == '10') {
      $status = '1st Stage Cancelled';
      $color = 'color:red';
      $cncl_emp_id = $all_fetch->aprvr_id;
      $get_emp_nm = getEmpByName($con, $cncl_emp_id);
      $status_details = 'Cancelled By ' . $get_emp_nm;
    }

    if ($all_fetch->aprv_status == '11') {
      $status = '2nd Stage Cancelled';
      $color = 'color:red';
      $cncl_emp_id = $all_fetch->aprvr_id;
      $get_emp_nm = getEmpByName($con, $cncl_emp_id);
      $status_details = 'Cancelled By ' . $get_emp_nm;
    }

    if ($all_fetch->aprv_status == '12') {
      $status = '3rd Stage Cancelled';
      $color = 'color:red';
      $cncl_emp_id = $all_fetch->aprvr_id;
      $get_emp_nm = getEmpByName($con, $cncl_emp_id);
      $status_details = 'Cancelled By ' . $get_emp_nm;
    }

    if (($all_fetch->created_by) == $sessionid) {
      $edit_html = (($all_fetch->aprv_status == '4') || ($all_fetch->aprv_status == '5') || ($all_fetch->aprv_status == '6')) ? '<a href="lcreqentry.php?id=' . $all_fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>' : '';
    } else {
      $edit_html = '';
    }

    if ($_POST['tab_type'] == 'approvedLCR_list') {
      if ((in_array($sessionid, $arr_dept_head) && $all_fetch->aprvr_stg == 1) || (in_array($sessionid, $second_approver) && $all_fetch->aprvr_stg == 2) || (in_array($sessionid, $third_approver) && $all_fetch->aprvr_stg == 3)) {
        $lc_request_arr[] = array(
          "cont_num" => $i,
          "lc_req_no" => $all_fetch->lcrno,
          "lcrdt" => $all_fetch->lcrdt,
          "organisation" => $all_fetch->organisation,
          "proj_name" => $all_fetch->pname,
          "Po_number" => $allpono,
          "purpose" => $all_fetch->purpose,
          "party_name" => $all_fetch->party_name,
          "req_amnt" => $res_lc_request_amnt->req_amnt,
          "cday" => $all_fetch->cday,
          "fullname" => $all_fetch->fullname,
          "status" => '<span style=' . $color . '><b>' . $status . '</b></span>',
          "status_details" => '<span style=' . $color . '><b>' . $status_details . '</b></span>',
          "action_html" => '<a href="lcrequestview.php?id=' . $all_fetch->id . '&purpose=' . $all_fetch->purpose . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>' . $edit_html,
        );
      }
    } elseif ($_POST['tab_type'] == 'holdLCR_list') {
      if ((in_array($sessionid, $arr_dept_head) && $all_fetch->aprvr_stg == 7) || (in_array($sessionid, $second_approver) && $all_fetch->aprvr_stg == 8) || (in_array($sessionid, $third_approver) && $all_fetch->aprvr_stg == 9)) {
        $lc_request_arr[] = array(
          "cont_num" => $i,
          "lc_req_no" => $all_fetch->lcrno,
          "lcrdt" => $all_fetch->lcrdt,
          "organisation" => $all_fetch->organisation,
          "proj_name" => $all_fetch->pname,
          "Po_number" => $allpono,
          "purpose" => $all_fetch->purpose,
          "party_name" => $all_fetch->party_name,
          "req_amnt" => $res_lc_request_amnt->req_amnt,
          "cday" => $all_fetch->cday,
          "fullname" => $all_fetch->fullname,
          "status" => '<span style=' . $color . '><b>' . $status . '</b></span>',
          "status_details" => '<span style=' . $color . '><b>' . $status_details . '</b></span>',
          "action_html" => '<a href="lcrequestview.php?id=' . $all_fetch->id . '&purpose=' . $all_fetch->purpose . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>' . $edit_html,
        );
      }
    } else {
      $lc_request_arr[] = array(
        "cont_num" => $i,
        "lc_req_no" => $all_fetch->lcrno,
        "lcrdt" => $all_fetch->lcrdt,
        "organisation" => $all_fetch->organisation,
        "proj_name" => $all_fetch->pname,
        "Po_number" => $allpono,
        "purpose" => $all_fetch->purpose,
        "party_name" => $all_fetch->party_name,
        "req_amnt" => $res_lc_request_amnt->req_amnt,
        "cday" => $all_fetch->cday,
        "fullname" => $all_fetch->fullname,
        "status" => '<span style=' . $color . '><b>' . $status . '</b></span>',
        "status_details" => '<span style=' . $color . '><b>' . $status_details . '</b></span>',
        "action_html" => '<a href="lcrequestview.php?id=' . $all_fetch->id . '&purpose=' . $all_fetch->purpose . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>' . $edit_html,
      );
    }
  }
}

echo json_encode($lc_request_arr);
