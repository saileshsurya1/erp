<?php
ob_start();

require_once('../../auth.php');
require_once('../../config.php');

include_once('../../approvalmatrixfunction.php');

$filename = 'payrequest.csv';
$file = fopen($filename, 'w');
// 22-09-2026 start sailesh
  $histrytable = "fin_payreq_aprvl_msg";
  $history_action_by = "stat_msg_by";
  $history_refclmn_name = "payreqid";
  $history_stage = "reqaprvstg";
  $history_approve_status = "payreq_status";
  $maxApprover = getmaxapprover($con,$histrytable,$history_action_by,$history_refclmn_name,$history_approve_status,$history_stage);
  $column_headers = array("Sl.No.", "Organisation Name", "Request For", "Request Number","PO Number","PO Value", "Request Date", "Request Amount", "Request By", "Creditor Type", "Creditor Name", "Project Name","Sub Project","Bussiness Unit","Order Number","Last Approval Date","Last Banking Approval Date","Payment Type", "Status", "Status Details","Banking Approval Status");
  $approvalHeading=getApprovalCsvHeaders($maxApprover);
  $column_headers = array_merge($column_headers,$approvalHeading);
  fputcsv($file, $column_headers);
//   22-09-2026 end sailesh
$tabid = $_GET['id'];
$sesid = $_GET['sesid'];

$all_rows = array();
$max_action_count = 0;


$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$emp_name =  $_GET['emp_name'];
$org_name = $_GET['org_name'];
$r_number = $_GET['r_number'];
$order_number = $_GET['order_number'];
$r_amount = $_GET['r_amount'];
$status =  $_GET['status'];
$payreqfor = $_GET['payreqfor'];
$project =  $_GET['project'];
$subproject = $_GET['subproject'];
$payment_type = $_GET['payment_type'];
$cr_otheName = $_GET['cr_otheName'];
$headname = $_GET['headname'];
$cr_name = $_GET['cr_name'];

$dates = "";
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
$datefomat = getdateformat($con); //D-M-Y
$search = "";
if ($emp_name != '') {
    $search .= " AND z.`payreq_by_id` LIKE '%$emp_name%'";
}
if ($org_name != '') {
    $search .= " AND z.`organisation_id` LIKE '%$org_name%'";
}
if($r_number != ''){
   $search .= " AND z.`id` LIKE '%$r_number%'";
}
if($order_number != ''){
   $search .= " AND z.`order_num` LIKE '%$order_number%'";
}
if($r_amount != ''){
   $search .= " AND z.`payreq_amt` LIKE '%$r_amount%'";
}
if($status != ''){
   $search .= " AND z.`payreq_status` LIKE '%$status%'";
}
if($payreqfor != ''){
   $search .= " AND z.`request_for` LIKE '%$payreqfor%'";
}
if($project != ''){
   $search .= " AND z.`project_id` = '$project'";
}
if($subproject != ''){
   $search .= " AND z.`sub_prj` = '$subproject'";
}
if($payment_type != ''){
   $search .= " AND z.`emergency_pay` = '$payment_type'";
}
if($cr_otheName != ''){
  $search .= " AND p.`prtclr` = '$cr_otheName'";
}
if($cr_name != ''){
  $search .= " AND z.`party_name` = '$cr_name'";
}
if($headname != ''){
  $search .= " AND p.`othrhead` = '$headname'";
}
// $search .= " AND  z.`payreq_by_id` LIKE '%$emp_name%'  AND z.`organisation_id` LIKE '%$org_name%' AND z.`id` LIKE '%$r_number%' AND z.`order_num` LIKE '%$order_number%' AND z.`payreq_amt` LIKE '%$r_amount%' AND z.`payreq_status` LIKE '%$status%' AND z.`request_for` LIKE '%$payreqfor%' AND z.project_id = '$project' AND z.`sub_prj` = '$subproject' AND z.emergency_pay = '$payment_type'";
if ($tabid == '10') {
  $statement = mysqli_query($con, "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`request_for`!='Rent' $dates $search  ORDER BY x.id DESC ");
  
} else if ($tabid == '1') {
  $statement = mysqli_query($con, "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`request_for`!='Rent' $dates $search ");
} else if ($tabid == '6') {
  $statement = mysqli_query($con, "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '6' AND z.`request_for`!='Rent' $dates $search");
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
    $payreqdt = date($datefomat, strtotime($result->payreqdt));
    $fullname = $result->fullname;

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
    $amnt = $currency . " " . $result->payreq_amt;

    if ($result->is_multiple_prnum == 0) {
      $pr_num = $result->pr_num;
    } else {
      $prnums = explode('#', $result->pr_num);
      $pr_num =  $prnums[0] . ' - ' . end($prnums);
    }
    $preapprovername = mysqli_query($con, "SELECT x.`id`,x.`payreqid`,x.`stat_msg_by` FROM `fin_payreq_aprvl_msg` x WHERE  x.`payreqid`='" . $result->pay_request_id . "' ORDER By x.`id` Desc LIMIT 1");
    $preapproverid = mysqli_fetch_object($preapprovername);

    // get creditor name
            if ($requestfor == "Supplier") {
                $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                $fthsplr = mysqli_fetch_object($splrqr);
                $cre_to = $fthsplr->supplier_name;
                $prjid = $fthsplr->prjctnm;
                $sprjid = $fthsplr->sprjctnm;
                $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                if($result->sub_prj == '' || $result->sub_prj == 'NA' || $result->sub_prj == '0'){
                    $sbprname = 'Not Available';
                }else{
                    $sbprname = !empty($result->sub_prj) ? getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj) : 'Not Available';
                }
                if ($result->organisation_id == '0') {
                    $po_num = $fthsplr->po_num;
                    $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                } else {
                    $organisation_id = $result->organisation_id;
                }
                $url = 'finance/payapproval_supplier.php';
                $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthsplr->prjctnm);
                $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                if ($bussinesdet != '') {
                    $bussinessname = $bussinesdet;
                } else {
                    $bussinessname = 'Not Available';
                }
                $ordernumber = "PO Num : " . $fthsplr->po_num . "<br>PR Num : " . $result->order_num;
                $po_num = $fthsplr->po_num;
                $poamt = $fthsplr->poamt;
                $cre_By = 'Supplier';
            }elseif ($requestfor == "Vendor") {
                $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$result->order_num'");
                $jobdtls = mysqli_fetch_object($jobreqdtls);
                $job_type = $jobdtls->joborder_type;
                if ($job_type == 1 || $job_type == 4 || $job_type == 5 || $job_type == 7) {
                    $bmstable = 'prj_sub_bms';
                } else {
                    $bmstable = 'prj_sub_bms_rate';
                }
                $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$result->pay_request_id'");
                $fthvndrs = mysqli_fetch_object($vnqr);
                $cre_to = $fthvndrs->vendor_name;
                $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                if($result->sub_prj == '' || $result->sub_prj == 'NA' || $result->sub_prj == '0'){
                    $sbprname = 'Not Available';
                }else{
                    $sbprname = !empty($result->sub_prj) ? getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj) : 'Not Available';
                }
                $organisation_id = $result->organisation_id;
                $url = 'finance/payapproval_vendor.php';
                $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthvndrs->prjnm);
                $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                if ($bussinesdet != '') {
                    $bussinessname = $bussinesdet;
                } else {
                    $bussinessname = 'Not Available';
                }
                $ordernumber = "JO Num : " . $result->order_num;
                $cre_By = 'Vendor';
            } elseif ($requestfor == "Transporter") {
                $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$result->pay_request_id'");
                $fthtrns = mysqli_fetch_object($tnsprtqr);
                $cre_to = $fthtrns->transport_name;
                $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                if($result->sub_prj == '' || $result->sub_prj == 'NA' || $result->sub_prj == '0'){
                    $sbprname = 'Not Available';
                }else{
                    $sbprname = !empty($result->sub_prj) ? getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj) : 'Not Available';
                }
                if ($result->organisation_id == '0') {
                    $po_num = $fthtrns->po_no;
                    $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                } else {
                    $organisation_id = $result->organisation_id;
                }
                $url = 'finance/payapproval_transporter.php';
                $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->prjid);
                $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                if ($bussinesdet != '') {
                    $bussinessname = $bussinesdet;
                } else {
                    $bussinessname = 'Not Available';
                }
                $ordernumber = 'Not Available';
                $po_num = '';
                $poamt = '';
                $cre_By = 'Transporter';
            } elseif ($requestfor == "GST") {
                $cre_to = "Goods and Service Tax of India";
                $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                if($result->sub_prj == '' || $result->sub_prj == 'NA' || $result->sub_prj == '0'){
                    $sbprname = 'Not Available';
                }else{
                    $sbprname = !empty($result->sub_prj) ? getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj) : 'Not Available';
                }
                $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $result->pay_request_id);
                $url = 'finance/payapproval_gst.php';
                $bussinessname = "Not Available";
                $ordernumber = 'Not Available';
                $po_num = '';
                $poamt = '';
                $cre_By = '';
            } elseif ($requestfor == "Withdraw") {
                $cre_to = "Not Available";
                $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                if($result->sub_prj == '' || $result->sub_prj == 'NA' || $result->sub_prj == '0'){
                    $sbprname = 'Not Available';
                }else{
                    $sbprname = !empty($result->sub_prj) ? getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj) : 'Not Available';
                }
                $organisation_id = $result->organisation_id;
                $url = 'finance/payapproval_withdraw.php';
                $bussinessname = "Not Available";
                $ordernumber = 'Not Available';
                $po_num = '';
                $poamt = '';
                $cre_By = '';
            } elseif ($requestfor == "Collection") {
                $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                $fthcln = mysqli_fetch_object($clnqr);
                $cre_to = $fthcln->companynm;
                $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                if($result->sub_prj == '' || $result->sub_prj == 'NA' || $result->sub_prj == '0'){
                    $sbprname = 'Not Available';
                }else{
                    $sbprname = !empty($result->sub_prj) ? getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj) : 'Not Available';
                }
                $organisation_id = $result->organisation_id;
                $url = 'finance/payapproval_collection.php';
                $bussinessname = "Not Available";
                $ordernumber = 'Not Available';
                $po_num = '';
                $poamt = '';
                $cre_By = 'Debtor';
            } elseif ($requestfor == "Rent") {
                $returnfl = array();
                $sqlqry = mysqli_query($con, "SELECT c.companynm FROM fin_payment_request_rent_details r 
                        INNER JOIN prj_creditor c ON r.client = c.id
                        WHERE r.payreq_id='$result->pay_request_id'") or die(mysqli_error($con));
                while ($fetchs = mysqli_fetch_object($sqlqry)) {
                    $returnfl[] = $fetchs->companynm;
                }
                $clientList = implode(', ', $returnfl);
                $cre_to = $clientList;
                $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$result->pay_request_id'");
                $fthtrns = mysqli_fetch_object($rentprtqr);
                $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                if($result->sub_prj == '' || $result->sub_prj == 'NA' || $result->sub_prj == '0'){
                    $sbprname = 'Not Available';
                }else{
                    $sbprname = !empty($result->sub_prj) ? getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj) : 'Not Available';
                }
                $organisation_id = $result->organisation_id;
                $url = 'finance/payapproval_rent.php';
                $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->p_id);
                $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                if ($bussinesdet != '') {
                    $bussinessname = $bussinesdet;
                } else {
                    $bussinessname = 'Not Available';
                }
                $ordernumber = 'Not Available';
                $po_num = '';
                $poamt = '';
                $cre_By = 'Renter';
            } elseif ($requestfor == "Operator") {
                $cre_to = "Operator";
                // $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$result->sub_prj'");
                // $fthtrns = mysqli_fetch_object($prjqry);
                // $prjname = $fthtrns->spname;
                $operatorprtqr = mysqli_query($con, "SELECT x.*, z.pname FROM `prj_optr_payrqst` x, `prj_project` z  WHERE  x.`projectid`= z.`id` AND x.`pay_request_id`='$result->pay_request_id'");
                $fthoperator = mysqli_fetch_object($operatorprtqr);
                $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                if($result->sub_prj == '' || $result->sub_prj == 'NA' || $result->sub_prj == '0'){
                    $sbprname = 'Not Available';
                }else{
                    $sbprname = !empty($result->sub_prj) ? getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj) : 'Not Available';
                }
                $url = 'finance/payapproval_operator.php';
                $projectid = getDtls($con, 'pid', 'prj_subproject', 'id', $result->sub_prj);
                $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $projectid);
                $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                if ($result->organisation_id == '0' || $result->organisation_id == '') {
                    $organisation_id = getDtls($con, 'ptype_org', 'prj_project', 'id', $projectid);
                } else {
                    $organisation_id = $result->organisation_id;
                }
                if ($bussinesdet != '') {
                    $bussinessname = $bussinesdet;
                } else {
                    $bussinessname = 'Not Available';
                }
                $ordernumber = 'Not Available';
                $po_num = '';
                $poamt = '';
                $cre_By = 'Operator';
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
                $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                if($result->sub_prj == '' || $result->sub_prj == 'NA' || $result->sub_prj == '0'){
                    $sbprname = 'Not Available';
                }else{
                    $sbprname = !empty($result->sub_prj) ? getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj) : 'Not Available';
                }
                $organisation_id = $result->organisation_id;
                $url = 'finance/payapproval_others.php';
                $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthothr->prjid);
                $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                if ($bussinesdet != '') {
                    $bussinessname = $bussinesdet;
                } else {
                    $bussinessname = 'Not Available';
                }
                $ordernumber = 'Not Available';
                $po_num = '';
                $poamt = '';
                 $cre_By = $fthothr->subtypenm ;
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

    if ($stat == '1'){
        $ltdate = mysqli_query($con, "SELECT x.created_on FROM `fin_payreq_aprvl_msg` x  WHERE x.`payreqid` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
            $datet = mysqli_fetch_object($ltdate);
            $approveTime = $datet->created_on;
            $newapproveTime = date('h:i A', strtotime($approveTime));
            $newdate = date($datefomat, strtotime($approveTime));
            $lastapprovedate = $newdate." ".$newapproveTime;
    }else{
        $lastapprovedate ='Not Available';
    }
    $bankstat = $result->bank_payment_sts;
    if ($bankstat == '1' && $stat == '1'){
        $btdate = mysqli_query($con, "SELECT x.created_on FROM `fin_all_payment_finapprv` x  WHERE x.`payreq_id` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
        $bdatet = mysqli_fetch_object($btdate);
        $approveTime = $bdatet->created_on;
        $newapproveTime = date('h:i A', strtotime($approveTime));
        $newdate = date($datefomat, strtotime($approveTime));
        $blastapprovedate = $newdate." ".$newapproveTime;
    }else if ($bankstat == '1' && $result->payment_status == '2'){
        $blastapprovedate = 'Online payment';
    }else{
        $blastapprovedate ='Not Available';
    }
    if($result->payreqfor != "Others" && $result->emergency_pay == '1'){
      $payment_type = 'Urgent';
    }else if($result->payreqfor == "Others" && $result->emergency_pay == '1'){
      $payment_type = 'Quick';
    }else if ($result->payreqfor == "Others" && $result->emergency_pay != '1') {
      $payment_type = 'Normal';
    }else{
      $payment_type = 'Normal';
    }
    $data = array($i, $organ_name, $requestfor, $pr_num,$po_num,$poamt, $payreqdt, $amnt, $fullname, $cre_By,$cre_to, $prjname,$sbprname,$bussinessname,$ordernumber,$lastapprovedate,$blastapprovedate, $payment_type,$statusmess, $pendingstatus,$bstatus);
      $approver_array=getApprover_delay($con, 'fin_payreq_aprvl_msg', 'payreqid', 'payreq_status', 'reqaprvstg', 'stat_msg_by', 'created_on', $result->pay_request_id);
      $approvalData = getApprovalCsvData($approver_array, $maxApprover);
      $data = array_merge($data, $approvalData);
      fputcsv($file, $data);
      $i++;

  }
}
fclose($file);

// Clear all previous output
ob_end_clean();

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filename));
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

readfile($filename);

unlink($filename);

exit;

function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
  $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
  while ($fetchs = mysqli_fetch_object($sqlqry)) {
    $returnfld = $fetchs->$scrchfld;
  }
  return $returnfld;
}