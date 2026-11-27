<?php
require_once('../../auth.php');
require_once('../../config.php');

$filename = 'payrequest_assign.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Organisation Name", "Request For", "Request Number","PO Number","PO Value", "Request Date", "Request Amount", "Request By", "Creditor Name", "Project Name","Bussiness Unit","Order Number", "Status", "Status Details");
// fputcsv($file, $column_headers);
$tabid = $_GET['id'];
$sesid = $_GET['sesid'];

$all_rows = array();
$max_action_count = 0;
$datefomat = getdateformat($con); //D-M-Y


$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$emp_name =  $_GET['emp_name'];
$org_name = $_GET['org_name'];
$r_number = $_GET['r_number'];
$order_number = $_GET['order_number'];
$r_amount = $_GET['r_amount'];
$status =  $_GET['status'];
$payreqfor = $_GET['payreqfor'];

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


$search .= " AND  z.`payreq_by_id` LIKE '%$emp_name%'  AND z.`organisation_id` LIKE '%$org_name%' AND z.`id` LIKE '%$r_number%' AND z.`order_num` LIKE '%$order_number%' AND z.`payreq_amt` LIKE '%$r_amount%' AND z.`payreq_status` LIKE '%$status%' AND z.`request_for` LIKE '%$payreqfor%' ";



if ($tabid == '1') {
  if($payreqfor == "Supplier"){
    $statement = mysqli_query($con, "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.request_for = 'Supplier' AND ( NOT EXISTS ( SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num ) AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry f WHERE f.preqnum IN ( SELECT spr.sreqnum FROM fin_payment_request_supplier_pr spr WHERE spr.payreq_id = z.pay_request_id ) ) AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry f WHERE f.preqnum IN (SELECT st.streqnum FROM fin_payment_request_supplier_transport st WHERE st.payreq_id = z.pay_request_id)))  $dates $search ");
  }else if($payreqfor == "Rent"){
    $statement = mysqli_query($con, "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN fin_payment_request_rent t ON t.payreq_id = z.pay_request_id LEFT JOIN fin_payment_request_rent_details u ON t.id = u.last_rnt_req_id LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`bank_payment_sts` = '1' AND z.request_for = 'Rent' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = u.rnt_rqst_num) $dates $search ");
  }else if($payreqfor == "Operator"){
    $statement = mysqli_query($con, "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_optr_payrqst op ON op.pay_request_id = z.pay_request_id LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.request_for = 'Operator' AND z.`payreq_status` = '1' AND z.`bank_payment_sts` = '1' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = op.rqstno) $dates $search ");
  }else{
      $statement =  mysqli_query($con, "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_optr_payrqst op ON op.pay_request_id = z.pay_request_id LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.request_for = '$payreqfor' AND z.`payreq_status` = '1' AND z.`bank_payment_sts` = '1' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num) $dates $search "); 
  }
  
} else if ($tabid == '2') {
  $statement = mysqli_query($con, "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.request_for = '$payreqfor' AND z.`payreq_status` = '1' AND EXISTS (SELECT 1 FROM fin_payment_entry f WHERE (FIND_IN_SET(f.preqnum, REPLACE(z.pr_num, '#', ',')) > 0 OR f.preqnum = z.pr_num) AND f.pay_approval_stat = '0' AND f.pay_assgn_stat = '1')  $dates $search ");
}

$total_results = mysqli_num_rows($statement);

if ($total_results == 0) // Set For Record Not Found 
{
  $Error_message = "NO RECORDS FOUND.";
} else {

  $i = 1;
  while ($result = mysqli_fetch_object($statement)) {
    $stat = $result->payreq_status;
    $requestfor = $result->payreqfor;
    $payreqdt = $result->payreqdt;
    $amnt = $currency . " " . $result->payreq_amt;
    $fullname = $result->fullname;

    if ($result->is_multiple_prnum == 0) {
      $pr_num = $result->pr_num;
    } else {
      $prnums = explode('#', $result->pr_num);
      $pr_num =  $prnums[0] . ' - ' . end($prnums);
    }
    if ($result->currency == '' || $result->currency == 'INR') {
      $currency =  'Rs';
    } else if ($result->currency == 'USD') {
      $currency =  '$';
    } else if ($result->currency == 'EURO') {
      $currency = '€';
    } else if ($result->currency == 'GBP') {
      $currency = '£';
    } else if ($result->currency == 'CNY') {
      $currency = '¥';
    }
    $preapprovername = mysqli_query($con, "SELECT x.`id`,x.`payreqid`,x.`stat_msg_by` FROM `fin_payreq_aprvl_msg` x WHERE  x.`payreqid`='" . $result->pay_request_id . "' ORDER By x.`id` Desc LIMIT 1");
    $preapproverid = mysqli_fetch_object($preapprovername);

    // get creditor name
    if ($requestfor == "Supplier") {
      $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
      $fthsplr = mysqli_fetch_object($splrqr);
      $cre_to = $fthsplr->supplier_name;
      $prjname = $fthsplr->pname;
      if ($result->organisation_id == '0') {
        $po_num = $fthsplr->po_num;
        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
      } else {
        $organisation_id = $result->organisation_id;
      }
      $url = 'finance/payapproval_supplier.php';
      $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthsplr->prjctnm);
      $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
      if($bussinesdet !=''){
         $bussinessname = $bussinesdet;   
      }else{
            $bussinessname = 'Not Available';
      }
      $ordernumber = "PO Num : ".$fthsplr->po_num."<br>PR Num : ".$result->order_num;
    } elseif ($requestfor == "Vendor") {
      $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$result->order_num'");
      $jobdtls = mysqli_fetch_object($jobreqdtls);
      $job_type = $jobdtls->joborder_type;
      if ($job_type == 2 || $job_type == 3 || $job_type == 6) {
        $bmstable = 'prj_sub_bms_rate';
      } else {
        $bmstable = 'prj_sub_bms';
      }
      $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$result->pay_request_id'");
      $fthvndrs = mysqli_fetch_object($vnqr);
      $cre_to = $fthvndrs->vendor_name;
      $prjname = $fthvndrs->pname;
      if ($result->organisation_id == '0') {
        $organisation_id = getDtls($con, 'orgn', 'prj_joborder_req', 'jon', $result->order_num);
      } else {
        $organisation_id = $result->organisation_id;
      }
      $url = 'finance/payapproval_vendor.php';
      $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthvndrs->prjnm);
      $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
      if($bussinesdet !=''){
         $bussinessname = $bussinesdet;   
      }else{
            $bussinessname = 'Not Available';
      }
      $ordernumber = "JO Num : ".$result->order_num;
    } elseif ($requestfor == "Transporter") {
      $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$result->pay_request_id'");
      $fthtrns = mysqli_fetch_object($tnsprtqr);
      $cre_to = $fthtrns->transport_name;
      $prjname = $fthtrns->pname;
      if ($result->organisation_id == '0') {
        $po_num = $fthtrns->po_no;
        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
      } else {
        $organisation_id = $result->organisation_id;
      }
      $url = 'finance/payapproval_transporter.php';
      $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->prjid);
      $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
      if($bussinesdet !=''){
         $bussinessname = $bussinesdet;   
      }else{
            $bussinessname = 'Not Available';
      }
      $ordernumber = 'Not Available';
    } elseif ($requestfor == "GST") {
      $cre_to = "Goods and Service Tax of India";
      $prjname = "Not Available";
      $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $result->pay_request_id);
      $url = 'finance/payapproval_gst.php';
      $bussinessname = "Not Available";
      $ordernumber = 'Not Available';
    } elseif ($requestfor == "Withdraw") {
      $cre_to = "Not Available";
      $prjname = "Not Available";
      $organisation_id = $result->organisation_id;
      $url = 'finance/payapproval_withdraw.php';
      $bussinessname = "Not Available";
      $ordernumber = 'Not Available';
    } elseif ($requestfor == "Collection") {
      $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
      $fthcln = mysqli_fetch_object($clnqr);
      $cre_to = $fthcln->companynm;
      $prjname = "Not Available";
      $organisation_id = $result->organisation_id;
      $url = 'finance/payapproval_collection.php';
      $bussinessname = "Not Available";
      $ordernumber = 'Not Available';
    } elseif ($requestfor == "Rent") {
      $cre_to = "Show In View Section";
      $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$result->pay_request_id'");
      $fthtrns = mysqli_fetch_object($rentprtqr);
      $prjname = $fthtrns->pname;
      $organisation_id = $result->organisation_id;
      $url = 'finance/payapproval_rent.php';
      $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->p_id);
      $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
      if($bussinesdet !=''){
         $bussinessname = $bussinesdet;   
      }else{
            $bussinessname = 'Not Available';
      }
      $ordernumber = 'Not Available';
    } elseif ($requestfor == "Operator") {
      $cre_to = "Operator";
      $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$result->sub_prj'");
      $fthtrns = mysqli_fetch_object($prjqry);
      $prjname = $fthtrns->spname;
      $organisation_id = $result->organisation_id;
      $url = 'finance/payapproval_operator.php';
      $projectid = getDtls($con, 'pid', 'prj_subproject', 'id', $result->sub_prj);
      $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id',$projectid);
      $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
      if($bussinesdet !=''){
         $bussinessname = $bussinesdet;   
      }else{
            $bussinessname = 'Not Available';
      }
      $ordernumber = 'Not Available';
    } elseif ($requestfor == "Others") {
      $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$result->pay_request_id'");
      $fthothr = mysqli_fetch_object($othrqr);
      if ($fthothr->prtclr != 0) {
        $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
        $res = mysqli_fetch_object($sql);
        $lnkwith = $res->lnkwith;
        $col_nm = $res->col_nm;

        $prclrid = $fthothr->prtclr;
        $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
        $fthprtclr = mysqli_fetch_object($gtprtclr);
        $cre_to = $fthprtclr->$col_nm;
      } else {
        $cre_to = "Not Available";
      }
      $prjname = $fthothr->pname ? $fthothr->pname : "Not Available";
      $organisation_id = $result->organisation_id;
      $url = 'finance/payapproval_others.php';
      $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthothr->prjid);
      $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
      if($bussinesdet !=''){
         $bussinessname = $bussinesdet;   
      }else{
            $bussinessname = 'Not Available';
      }
      $ordernumber = 'Not Available';
    }
    $organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation name

    if ($result->payreqfor == "Operator") {

      $stat = $result->payreq_status;

      if ($stat == 0) {
        $statusmess = "Request Raised";
      } elseif ($stat == 2) {
        $statusmess = "Awaiting Approval";
      } elseif ($stat == 1) {
        $statusmess = "Approved";
      } elseif ($stat == 4) {
        $statusmess = "Hold";
      } elseif ($stat == 5) {
        $statusmess = "Object";
      } elseif ($stat == 6) {
        $statusmess = "Reject";
      }

      $current_aprvl_stage = $result->current_aprvl_stage;
      $total_aprv_stage = $result->total_aprv_stage;
      $nxt_aprvl_stage = $result->nxt_aprvl_stage;
      if ($stat == 1 || $stat == 2) {
        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
        $approvaldet = mysqli_fetch_object($getapproval);
        $empnm = $approvaldet->empnm;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
        $empdtls = mysqli_fetch_object($empdetails);
        $pendingstatus = "Pending With " . $empdtls->fullname;
      } elseif ($stat == 3 && $current_aprvl_stage == $total_aprv_stage) {
        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $current_aprvl_stage);
        $approvaldet = mysqli_fetch_object($getapproval);
        $empnm = $approvaldet->empnm;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
        $empdtls = mysqli_fetch_object($empdetails);
        $pendingstatus = "Approved And Released By " . $empdtls->fullname;
      } elseif ($stat == 4) {
        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
        $approvaldet = mysqli_fetch_object($getapproval);
        $empnm = $approvaldet->empnm;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
        $empdtls = mysqli_fetch_object($empdetails);
        $pendingstatus = "Hold By " . $empdtls->fullname;
        $output .= "<span style='color: #0f6d69;'>Hold By " . $empdtls->fullname . "</span>";
      } elseif ($stat == 5) {
        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
        $approvaldet = mysqli_fetch_object($getapproval);
        $empnm = $approvaldet->empnm;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
        $empdtls = mysqli_fetch_object($empdetails);
        $pendingstatus = "Object By " . $empdtls->fullname;
      } elseif ($stat == 6) {
        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
        $approvaldet = mysqli_fetch_object($getapproval);
        $empnm = $approvaldet->empnm;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
        $empdtls = mysqli_fetch_object($empdetails);
        $pendingstatus = "Reject By " . $empdtls->fullname;
      }
    } else {
      if ($stat == '0') {
        $statusmess = 'Request Raised';
      } else {
        $statusmess = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
      }
      $menuid = getMenuById($con, $url);
      $deptid = getdeptid($con, $empid);
      $stage_no = $result->current_aprvl_stage;
      if ($stat == 0 || $stat == 2) {
        $pendingstatus =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
      } else {
        $pendingstatus = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
      }
    }


    $data = array($i, $organ_name, $requestfor, $pr_num,$fthsplr->po_num,$fthsplr->poamt, $payreqdt, $amnt, $fullname, $cre_to, $prjname,$bussinessname,$ordernumber, $statusmess, $pendingstatus);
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

// Check Cash Range Status
function getapprover($con, $menuid, $stage_no, $status, $project_id = '', $subproj_id = '', $dept_id = '', $request_amount = '', $creat_by = '')
{

  $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");

  $getapproval = mysqli_fetch_object($approval_sqry);

  $parent_id = $getapproval->id;

  $financial_status = $getapproval->financial_status;

  $cash_range = $getapproval->cash_range_req;

  if ($parent_id != '') {

    if ($financial_status == '0' || ($financial_status == '1' && $cash_range == '0')) {

      if ($status == '0' || $status == '2') {

        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

        $stage_count = mysqli_num_rows($approval_sqrydtls);

        if ($stage_count == 0) {

          $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");

          $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

          $dtlsparentid = $getapprovaldtls->id;

          if ($getapprovaldtls->emp_type == 'IN') {

            $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");

            $emplid = array();

            foreach ($approval_empdtls as $key => $value) {

              $emplid[] = $value['emp_id'];
            }

            return $employeeid = implode(",", $emplid);
          } else {

            return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
          }
        } else {

          $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

          $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

          $dtlsparentid = $getapprovaldtls->id;

          if ($getapprovaldtls->emp_type == 'IN') {

            $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");

            $emplid = array();

            foreach ($approval_empdtls as $key => $value) {

              $emplid[] = $value['emp_id'];
            }

            return $employeeid = implode(",", $emplid);
          } else {

            return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
          }
        }
      }
    } else if ($financial_status == '1' && $cash_range == '1') {

      if ($status == '0' || $status == '2') {

        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

        $stage_count = mysqli_num_rows($approval_sqrydtls);

        if ($stage_count == 0) {

          $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND Stage_no = 0");

          $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

          $dtlsparentid = $getapprovaldtls->id;

          if ($getapprovaldtls->emp_type == 'IN') {

            $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");

            $emplid = array();

            foreach ($approval_empdtls as $key => $value) {

              $emplid[] = $value['emp_id'];
            }

            return $employeeid = implode(",", $emplid);
          } else {

            return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
          }
        } else {

          $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

          $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

          $dtlsparentid = $getapprovaldtls->id;

          if ($getapprovaldtls->emp_type == 'IN') {

            $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");

            $emplid = array();

            foreach ($approval_empdtls as $key => $value) {

              $emplid[] = $value['emp_id'];
            }

            return $employeeid = implode(",", $emplid);
          } else {

            return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
          }
        }
      }
    }
  } else {
    return 0;
  }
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
