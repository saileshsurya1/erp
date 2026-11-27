<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: ALL paymnet request. 
# About Page: This page is used for All payment request listing excel download
# Creation By: Sreedhar Panigrahi
# Creation Date: 01-01-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 01-01-2023 
# Linked Page(s): mngmypayrequest.php
# Database Tables: 
//======================================================================================
require_once('../../auth.php');
require_once('../../authadmin.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('payfunction.php');
header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=project_dpr_list.csv");
header("Pragma: no-cache");
header("Expires: 0");
$output = fopen("php://output", "w");

$query = $_POST['query'];
$tabtype = $_POST['pageName'];
$result = $con->query($query);
if ($tabtype === "all") {
      fputcsv($output, array('Sl.No', 'Organization Name', 'Request For', 'Request Number', 'Request Date', 'Request Amount', 'Request By', 'Creditor Name', 'Project Name', 'Status', 'Status Details'));
      $sl = 1;
      while ($fetch = mysqli_fetch_object($result)) {
            $stat = $fetch->payreq_status;
            $requestfor = $fetch->payreqfor;
            if ($fetch->currency == '' || $fetch->currency == 'INR') {
                  $currency =  'Rs';
            } else if ($fetch->currency == 'USD') {
                  $currency =  '$';
            } else if ($fetch->currency == 'EURO') {
                  $currency = '€';
            } else if ($fetch->currency == 'GBP') {
                  $currency = '£';
            } else if ($fetch->currency == 'CNY') {
                  $currency = '¥';
            }
            // get creditor name
            if ($requestfor == "Supplier") {
                  $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthsplr = mysqli_fetch_object($splrqr);
                  $cre_to = $fthsplr->supplier_name;
                  $prjname = $fthsplr->pname;
                  if ($fetch->organisation_id == '0') {
                        $po_num = $fthsplr->po_num;
                        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                  } else {
                        $organisation_id = $fetch->organisation_id;
                  }
                  $url = 'finance/payapproval_supplier.php';
            } elseif ($requestfor == "Vendor") {
                  $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$fetch->order_num'");
                  $jobdtls = mysqli_fetch_object($jobreqdtls);
                  $job_type = $jobdtls->joborder_type;
                  if ($job_type == 2 || $job_type == 3 || $job_type == 6) {
                        $bmstable = 'prj_sub_bms_rate';
                  } else {
                        $bmstable = 'prj_sub_bms';
                  }
                  $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthvndrs = mysqli_fetch_object($vnqr);
                  $cre_to = $fthvndrs->vendor_name;
                  $prjname = $fthvndrs->pname;
                  if ($fetch->organisation_id == '0') {
                        $organisation_id = getDtls($con, 'orgn', 'prj_joborder_req', 'jon', $fetch->order_num);
                  } else {
                        $organisation_id = $fetch->organisation_id;
                  }
                  $url = 'finance/payapproval_vendor.php';
            } elseif ($requestfor == "Transporter") {
                  $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthtrns = mysqli_fetch_object($tnsprtqr);
                  $cre_to = $fthtrns->transport_name;
                  $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
                  if ($fetch->organisation_id == '0') {
                        $po_num = $fthtrns->po_no;
                        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                  } else {
                        $organisation_id = $fetch->organisation_id;
                  }
                  $url = 'finance/payapproval_transporter.php';
            } elseif ($requestfor == "GST") {
                  $cre_to = "Not Available";
                  $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
                  $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $fetch->pay_request_id);
                  $url = 'finance/payapproval_gst.php';
            } elseif ($requestfor == "Withdraw") {
                  $cre_to = "Not Available";
                  $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_withdraw.php';
            } elseif ($requestfor == "Collection") {
                  $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthcln = mysqli_fetch_object($clnqr);
                  $cre_to = $fthcln->companynm;
                  $prjname = "Not Available";
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_collection.php';
            } elseif ($requestfor == "Rent") {
                  $cre_to = "Show In View Section";
                  $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthtrns = mysqli_fetch_object($rentprtqr);
                  $prjname = $fthtrns->pname;
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_rent.php';
            } elseif ($requestfor == "Operator") {
                  $cre_to = "Operator";
                  $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                  $fthtrns = mysqli_fetch_object($prjqry);
                  $prjname = $fthtrns->spname;
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_operator.php';
            } elseif ($requestfor == "Others") {
                  $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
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
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_others.php';
            }
            $organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation nam
            $i++;

            $payreqfor = $fetch->payreqfor;
            if ($fetch->is_multiple_prnum == 0) {
                  $prnums = $fetch->pr_num;
            } else {
                  $prnums = explode('#', $fetch->pr_num);
                  $prnums = $prnums[0] . ' - ' . end($prnums);
            }
            $payreqdt = $fetch->payreqdt;

            if ($payreqfor == "Operator") {

                  $stat = $fetch->payreq_status;

                  if ($stat == 1) {
                        $statmsg = "Request Raised";
                  } else if ($stat == 2) {

                        $statmsg = "Awaiting Approval";
                  } else if ($stat == 3) {

                        echo  $statmsg = "Approved";
                  } else if ($stat == 4) {

                        echo   $statmsg = "Hold";
                  } else if ($stat == 5) {

                        $statmsg = "Object";
                  } else {

                        $statmsg = "Reject";
                  }
                  $stat = $fetch->payreq_status;
                  $current_aprvl_stage = $fetch->current_aprvl_stage;
                  $total_aprv_stage = $fetch->total_aprv_stage;
                  $nxt_aprvl_stage = $fetch->nxt_aprvl_stage;
                  if ($stat == 1 || $stat == 2) {

                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                        // echo "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`= $nxt_aprvl_stage";
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Pending With " . $empdtls->fullname . "";
                  } elseif ($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage) {
                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $current_aprvl_stage);
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Approved And Released By " . $empdtls->fullname . "";
                  } elseif ($stat == 4) {
                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Hold By " . $empdtls->fullname . "";
                  } elseif ($stat == 5) {

                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Object By " . $empdtls->fullname . "";
                  } elseif ($stat == 6) {

                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Reject By " . $empdtls->fullname . "";
                  }
            } else {
                  if ($stat == '0') {
                        $statmsg = 'Request Raised';
                  } else {
                        $statmsg = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $fetch->id, 'stage_remark', 'payreq_status');
                  }
                  $menuid = getMenuById($con, $url);
                  $deptid = getdeptid($con, $empid);
                  $stage_no = $fetch->current_aprvl_stage;
                  if ($stat == 0 || $stat == 2) {
                        $statdtls =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                  } else {
                        $statdtls = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $fetch->pay_request_id, $stat, 'stat_msg_by');
                  }
            }
            $amnt = $fetch->payreq_amt;
            $ful = $fetch->fullname;
            fputcsv($output, array(
                  $sl,
                  $organ_name,
                  $payreqfor,
                  $prnums,
                  $payreqdt,
                  $amnt,
                  $ful,
                  $cre_to,
                  $prjname,
                  $statmsg,
                  $statdtls
            ));
            $sl++;
      }
}
if ($tabtype  === "apprv") {
      fputcsv($output, array('Sl.No', 'Organization Name', 'Request For', 'Request Number', 'Request Date', 'Request Amount', 'Request By', 'Creditor Name', 'Project Name', 'Status', 'Status Details'));
      while ($fetch = mysqli_fetch_object($result)) {
            $stat = $fetch->payreq_status;
            $requestfor = $fetch->payreqfor;
            if ($fetch->currency == '' || $fetch->currency == 'INR') {
                  $currency =  'Rs';
            } else if ($fetch->currency == 'USD') {
                  $currency =  '$';
            } else if ($fetch->currency == 'EURO') {
                  $currency = '€';
            } else if ($fetch->currency == 'GBP') {
                  $currency = '£';
            } else if ($fetch->currency == 'CNY') {
                  $currency = '¥';
            }
            // get creditor name
            if ($requestfor == "Supplier") {
                  $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthsplr = mysqli_fetch_object($splrqr);
                  $cre_to = $fthsplr->supplier_name;
                  $prjname = $fthsplr->pname;
                  if ($fetch->organisation_id == '0') {
                        $po_num = $fthsplr->po_num;
                        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                  } else {
                        $organisation_id = $fetch->organisation_id;
                  }
                  $url = 'finance/payapproval_supplier.php';
            } elseif ($requestfor == "Vendor") {
                  $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$fetch->order_num'");
                  $jobdtls = mysqli_fetch_object($jobreqdtls);
                  $job_type = $jobdtls->joborder_type;
                  if ($job_type == 2 || $job_type == 3 || $job_type == 6) {
                        $bmstable = 'prj_sub_bms_rate';
                  } else {
                        $bmstable = 'prj_sub_bms';
                  }
                  $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthvndrs = mysqli_fetch_object($vnqr);
                  $cre_to = $fthvndrs->vendor_name;
                  $prjname = $fthvndrs->pname;
                  if ($fetch->organisation_id == '0') {
                        $organisation_id = getDtls($con, 'orgn', 'prj_joborder_req', 'jon', $fetch->order_num);
                  } else {
                        $organisation_id = $fetch->organisation_id;
                  }
                  $url = 'finance/payapproval_vendor.php';
            } elseif ($requestfor == "Transporter") {
                  $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthtrns = mysqli_fetch_object($tnsprtqr);
                  $cre_to = $fthtrns->transport_name;
                  $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
                  if ($fetch->organisation_id == '0') {
                        $po_num = $fthtrns->po_no;
                        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                  } else {
                        $organisation_id = $fetch->organisation_id;
                  }
                  $url = 'finance/payapproval_transporter.php';
            } elseif ($requestfor == "GST") {
                  $cre_to = "Not Available";
                  $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
                  $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $fetch->pay_request_id);
                  $url = 'finance/payapproval_gst.php';
            } elseif ($requestfor == "Withdraw") {
                  $cre_to = "Not Available";
                  $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_withdraw.php';
            } elseif ($requestfor == "Collection") {
                  $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthcln = mysqli_fetch_object($clnqr);
                  $cre_to = $fthcln->companynm;
                  $prjname = "Not Available";
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_collection.php';
            } elseif ($requestfor == "Rent") {
                  $cre_to = "Show In View Section";
                  $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthtrns = mysqli_fetch_object($rentprtqr);
                  $prjname = $fthtrns->pname;
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_rent.php';
            } elseif ($requestfor == "Operator") {
                  $cre_to = "Operator";
                  $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                  $fthtrns = mysqli_fetch_object($prjqry);
                  $prjname = $fthtrns->spname;
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_operator.php';
            } elseif ($requestfor == "Others") {
                  $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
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
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_others.php';
            }
            $organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation nam
            $i++;
            $payreqfor = $fetch->payreqfor;
            if ($fetch->is_multiple_prnum == 0) {
                  $prnums = $fetch->pr_num;
            } else {
                  $prnums = explode('#', $fetch->pr_num);
                  $prnums = $prnums[0] . ' - ' . end($prnums);
            }
            $payreqdt = $fetch->payreqdt;

            if ($payreqfor == "Operator") {

                  $stat = $fetch->payreq_status;

                  if ($stat == 1) {
                        $statmsg = "Request Raised";
                  } else if ($stat == 2) {

                        $statmsg = "Awaiting Approval";
                  } else if ($stat == 3) {

                        echo  $statmsg = "Approved";
                  } else if ($stat == 4) {

                        echo   $statmsg = "Hold";
                  } else if ($stat == 5) {

                        $statmsg = "Object";
                  } else {

                        $statmsg = "Reject";
                  }
                  $stat = $fetch->payreq_status;
                  $current_aprvl_stage = $fetch->current_aprvl_stage;
                  $total_aprv_stage = $fetch->total_aprv_stage;
                  $nxt_aprvl_stage = $fetch->nxt_aprvl_stage;
                  if ($stat == 1 || $stat == 2) {

                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                        // echo "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`= $nxt_aprvl_stage";
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Pending With " . $empdtls->fullname . "";
                  } elseif ($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage) {
                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $current_aprvl_stage);
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Approved And Released By " . $empdtls->fullname . "";
                  } elseif ($stat == 4) {
                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Hold By " . $empdtls->fullname . "";
                  } elseif ($stat == 5) {

                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Object By " . $empdtls->fullname . "";
                  } elseif ($stat == 6) {

                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Reject By " . $empdtls->fullname . "";
                  }
            } else {
                  if ($stat == '0') {
                        $statmsg = 'Request Raised';
                  } else {
                        $statmsg = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $fetch->id, 'stage_remark', 'payreq_status');
                  }
                  $menuid = getMenuById($con, $url);
                  $deptid = getdeptid($con, $empid);
                  $stage_no = $fetch->current_aprvl_stage;
                  if ($stat == 0 || $stat == 2) {
                        $statdtls =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                  } else {
                        $statdtls = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $fetch->pay_request_id, $stat, 'stat_msg_by');
                  }
            }

            $amnt = $fetch->payreq_amt;
            $ful = $fetch->fullname;
            fputcsv($output, array(
                  $sl,
                  $organ_name,
                  $payreqfor,
                  $prnums,
                  $payreqdt,
                  $amnt,
                  $ful,
                  $cre_to,
                  $prjname,
                  $statmsg,
                  $statdtls
            ));
            $sl++;
      }
}
if ($tabtype === "reject") {
      fputcsv($output, array('Sl.No', 'Organization Name', 'Request For', 'Request Number', 'Request Date', 'Request Amount', 'Request By', 'Creditor Name', 'Project Name', 'Status', 'Status Details'));
      while ($fetch = mysqli_fetch_object($result)) {
            $stat = $fetch->payreq_status;
            $requestfor = $fetch->payreqfor;
            if ($fetch->currency == '' || $fetch->currency == 'INR') {
                  $currency =  'Rs';
            } else if ($fetch->currency == 'USD') {
                  $currency =  '$';
            } else if ($fetch->currency == 'EURO') {
                  $currency = '€';
            } else if ($fetch->currency == 'GBP') {
                  $currency = '£';
            } else if ($fetch->currency == 'CNY') {
                  $currency = '¥';
            }
            // get creditor name
            if ($requestfor == "Supplier") {
                  $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthsplr = mysqli_fetch_object($splrqr);
                  $cre_to = $fthsplr->supplier_name;
                  $prjname = $fthsplr->pname;
                  if ($fetch->organisation_id == '0') {
                        $po_num = $fthsplr->po_num;
                        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                  } else {
                        $organisation_id = $fetch->organisation_id;
                  }
                  $url = 'finance/payapproval_supplier.php';
            } elseif ($requestfor == "Vendor") {
                  $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$fetch->order_num'");
                  $jobdtls = mysqli_fetch_object($jobreqdtls);
                  $job_type = $jobdtls->joborder_type;
                  if ($job_type == 2 || $job_type == 3 || $job_type == 6) {
                        $bmstable = 'prj_sub_bms_rate';
                  } else {
                        $bmstable = 'prj_sub_bms';
                  }
                  $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthvndrs = mysqli_fetch_object($vnqr);
                  $cre_to = $fthvndrs->vendor_name;
                  $prjname = $fthvndrs->pname;
                  if ($fetch->organisation_id == '0') {
                        $organisation_id = getDtls($con, 'orgn', 'prj_joborder_req', 'jon', $fetch->order_num);
                  } else {
                        $organisation_id = $fetch->organisation_id;
                  }
                  $url = 'finance/payapproval_vendor.php';
            } elseif ($requestfor == "Transporter") {
                  $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthtrns = mysqli_fetch_object($tnsprtqr);
                  $cre_to = $fthtrns->transport_name;
                  $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
                  if ($fetch->organisation_id == '0') {
                        $po_num = $fthtrns->po_no;
                        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                  } else {
                        $organisation_id = $fetch->organisation_id;
                  }
                  $url = 'finance/payapproval_transporter.php';
            } elseif ($requestfor == "GST") {
                  $cre_to = "Not Available";
                  $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
                  $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $fetch->pay_request_id);
                  $url = 'finance/payapproval_gst.php';
            } elseif ($requestfor == "Withdraw") {
                  $cre_to = "Not Available";
                  $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_withdraw.php';
            } elseif ($requestfor == "Collection") {
                  $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthcln = mysqli_fetch_object($clnqr);
                  $cre_to = $fthcln->companynm;
                  $prjname = "Not Available";
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_collection.php';
            } elseif ($requestfor == "Rent") {
                  $cre_to = "Show In View Section";
                  $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                  $fthtrns = mysqli_fetch_object($rentprtqr);
                  $prjname = $fthtrns->pname;
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_rent.php';
            } elseif ($requestfor == "Operator") {
                  $cre_to = "Operator";
                  $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                  $fthtrns = mysqli_fetch_object($prjqry);
                  $prjname = $fthtrns->spname;
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_operator.php';
            } elseif ($requestfor == "Others") {
                  $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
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
                  $organisation_id = $fetch->organisation_id;
                  $url = 'finance/payapproval_others.php';
            }
            $organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation nam


            $i++;

            $payreqfor = $fetch->payreqfor;
            if ($fetch->is_multiple_prnum == 0) {
                  $prnums = $fetch->pr_num;
            } else {
                  $prnums = explode('#', $fetch->pr_num);
                  $prnums = $prnums[0] . ' - ' . end($prnums);
            }
            $payreqdt = $fetch->payreqdt;

            if ($payreqfor == "Operator") {

                  $stat = $fetch->payreq_status;

                  if ($stat == 1) {
                        $statmsg = "Request Raised";
                  } else if ($stat == 2) {

                        $statmsg = "Awaiting Approval";
                  } else if ($stat == 3) {

                        echo  $statmsg = "Approved";
                  } else if ($stat == 4) {

                        echo   $statmsg = "Hold";
                  } else if ($stat == 5) {

                        $statmsg = "Object";
                  } else {

                        $statmsg = "Reject";
                  }
                  $stat = $fetch->payreq_status;
                  $current_aprvl_stage = $fetch->current_aprvl_stage;
                  $total_aprv_stage = $fetch->total_aprv_stage;
                  $nxt_aprvl_stage = $fetch->nxt_aprvl_stage;
                  if ($stat == 1 || $stat == 2) {

                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                        // echo "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`= $nxt_aprvl_stage";
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Pending With " . $empdtls->fullname . "";
                  } elseif ($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage) {
                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $current_aprvl_stage);
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Approved And Released By " . $empdtls->fullname . "";
                  } elseif ($stat == 4) {
                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Hold By " . $empdtls->fullname . "";
                  } elseif ($stat == 5) {

                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Object By " . $empdtls->fullname . "";
                  } elseif ($stat == 6) {

                        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                        $approvaldet = mysqli_fetch_object($getapproval);
                        $empnm = $approvaldet->empnm;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $statdtls = "Reject By " . $empdtls->fullname . "";
                  }
            } else {
                  if ($stat == '0') {
                        $statmsg = 'Request Raised';
                  } else {
                        $statmsg = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $fetch->id, 'stage_remark', 'payreq_status');
                  }
                  $menuid = getMenuById($con, $url);
                  $deptid = getdeptid($con, $empid);
                  $stage_no = $fetch->current_aprvl_stage;
                  if ($stat == 0 || $stat == 2) {
                        $statdtls =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                  } else {
                        $statdtls = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $fetch->pay_request_id, $stat, 'stat_msg_by');
                  }
            }

            $amnt = $fetch->payreq_amt;
            $ful = $fetch->fullname;
            fputcsv($output, array(
                  $sl,
                  $organ_name,
                  $payreqfor,
                  $prnums,
                  $payreqdt,
                  $amnt,
                  $ful,
                  $cre_to,
                  $prjname,
                  $statmsg,
                  $statdtls
            ));
            $sl++;
      }
}
fclose($output);
