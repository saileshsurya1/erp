<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>
<?php 
function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
  {
    $sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
     while ($fetchs = mysqli_fetch_object($sqlqry)) 
     {
       $returnfld = $fetchs->$scrchfld;
     }
     return $returnfld;
  }
?>
<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#mypend').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>
<?php 
  $sessionid = $_SESSION['ERP_SESS_ID'];
    $sql1=mysqli_query($con,"SELECT `first_approver`,`sec_approver`,`third_approver`,`repayment_apprv` FROM`fin_payment_reqst_aprv` WHERE id='1'");
    $fetchqapprv1=mysqli_fetch_object($sql1);
    $fetchqapprv1->first_approver;
    $first = explode(",", $fetchqapprv1->first_approver);

    $fetchqapprv1->sec_approver;
    $second = explode(",", $fetchqapprv1->sec_approver);

    $fetchqapprv1->third_approver;
    $third = explode(",", $fetchqapprv1->third_approver);

    $fetchqapprv1->third_approver;
    $repay = explode(",", $fetchqapprv1->repayment_apprv);

    if (in_array($sessionid, $first)) {
        $frstappvid = $sessionid;
    }
    if (in_array($sessionid, $second)) {
        $secondappvid = $sessionid;
    }
    if (in_array($sessionid, $third)) {
        $thirdappvid = $sessionid;
    }
    if (in_array($sessionid, $repay)) {
        $repayappvid = $sessionid;
    }
    if($sessionid == $frstappvid){
     $pendcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.stat_msg_by ='43' AND fa.created_on >='2023-01-01' AND z.bank_payment_sts ='0'";

        $statement = mysqli_query($con, $pendcntresult1);
        $total_pend_data = mysqli_num_rows($statement);
    }
    if($sessionid == $secondappvid){
      $pendcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.stat_msg_by ='43' AND fa.created_on >='2023-01-01' AND z.bank_payment_sts ='2'";
      $statement = mysqli_query($con, $pendcntresult1);
      $total_pend_data = mysqli_num_rows($statement);
    }
    if($sessionid == $thirdappvid){
      $pendcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.stat_msg_by ='43' AND fa.created_on >='2023-01-01' AND z.bank_payment_sts ='3'";
      $statement = mysqli_query($con, $pendcntresult1);
      $total_pend_data = mysqli_num_rows($statement);
    }
    if($sessionid == $repayappvid){
      $pendcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.stat_msg_by ='43' AND fa.created_on >='2023-01-01' AND (z.bank_payment_sts ='4' OR z.bank_payment_sts ='5' OR z.bank_payment_sts ='6')";
      $statement = mysqli_query($con, $pendcntresult1);
      $total_pend_data = mysqli_num_rows($statement);
    }
?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo $total_pend_data; ?>)</a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">
              <div class="tab-pane fade active in" id="tab-primary-2">
                <div class="table-responsive">
                  <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                      <tr style="background-color:#ADD8E6;">
                        <th>#</th>
                        <th id="Organisation" class="text-center">Organisation Name </th>
                        <th id="Request" class="text-center">Request For</th>
                        <th id="rNumber" class="text-center pi ">Request Number</th>
                        <th id="rDate" class="invoicenum ">Request Date</th>
                        <th id="rAmount" class="text-center piinvoicedate ">Request Amount</th>
                        <th id="rBy" class="text-center status ">Request By</th>
                        <th id="Creditor" class="text-center platform ">Creditor Name</th>
                        <th id="Project" class="text-center engineversion ">Project Name</th>
                        <th id="Project" class="text-center engineversion ">Approve Date</th>
                        <th id="dStatus" class="text-center viewp ">Status Details</th>
                        <th>Operations</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 

                      $i=1;
                      $url = "finance/payment/mngpayrequest.php";
                      $menuid = getMenuById($con, $url);
                     
                            while ($result = mysqli_fetch_object($statement)) {

                            $stat = $result->payreq_status;
                            $requestfor = $result->payreqfor;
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
                            } elseif ($requestfor == "GST") {
                                  $cre_to = "Not Available";
                                  $prjname = "Not Available";
                                  $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $result->pay_request_id);
                                  $url = 'finance/payapproval_gst.php';
                            } elseif ($requestfor == "Withdraw") {
                                  $cre_to = "Not Available";
                                  $prjname = "Not Available";
                                  $organisation_id = $result->organisation_id;
                                  $url = 'finance/payapproval_withdraw.php';
                            } elseif ($requestfor == "Collection") {
                                  $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                                  $fthcln = mysqli_fetch_object($clnqr);
                                  $cre_to = $fthcln->companynm;
                                  $prjname = "Not Available";
                                  $organisation_id = $result->organisation_id;
                                  $url = 'finance/payapproval_collection.php';
                            } elseif ($F == "Rent") {
                                  $cre_to = "Show In View Section";
                                  $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$result->pay_request_id'");
                                  $fthtrns = mysqli_fetch_object($rentprtqr);
                                  $prjname = $fthtrns->pname;
                                  $organisation_id = $result->organisation_id;
                                  $url = 'finance/payapproval_rent.php';
                            } elseif ($requestfor == "Operator") {
                                  $cre_to = "Operator";
                                  $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$result->sub_prj'");
                                  $fthtrns = mysqli_fetch_object($prjqry);
                                  $prjname = $fthtrns->spname;
                                  $organisation_id = $result->organisation_id;
                                  $url = 'finance/payapproval_operator.php';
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
                            }
                            $organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation name

                            if ($result->is_multiple_prnum == 0) {
                                  $pr_num = $result->pr_num;
                            } else {
                                  $prnums = explode('#', $result->pr_num);
                                  $pr_num =  $prnums[0] . ' - ' . end($prnums);
                            }
                            $datefomat = getdateformat($con); //D-M-Y

          ?>
          <tr>
            <td><?php echo $i; ?>  </td>
            <td ><?php echo $organ_name ?></td>
            <td><?php echo $result->payreqfor ?></td>
            <td><?php echo $pr_num  ?></td>
            <td><?php echo date($datefomat, strtotime($result->payreqdt))  ?></td>
            <td><?php echo $currency . " " . $result->payreq_amt ?></td>
            <td><?php echo $result->fullname  ?></td>
            <td><?php echo $cre_to ?></td>
            <td><?php echo $prjname  ?></td>
            <td><?php echo date($datefomat, strtotime($result->finaldt))  ?></td>
            <?php
              $sessionid = $_SESSION['ERP_SESS_ID'];
                  $aapsql1=mysqli_query($con,"SELECT `first_approver`,`sec_approver` FROM`fin_payment_reqst_aprv` WHERE id='1'");
                        $appfetchqapprv1=mysqli_fetch_object($aapsql1);
                       if ($result->bank_payment_sts=="0") {
                             $apprvchk = mysqli_query($con,"SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->first_approver)");
                                $apprvdata=mysqli_fetch_object($apprvchk);
                               $apprversts = "Pending With ".$apprvdata->frstemp;
                       }
                       if ($result->bank_payment_sts=="2") {
                             $apprvchk = mysqli_query($con,"SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->sec_approver)");
                                $apprvdata=mysqli_fetch_object($apprvchk);
                               $apprversts = "Pending With ".$apprvdata->frstemp;
                       }if ($result->bank_payment_sts=="1") {
                             $apprversts = "approved";
                       }

                  if ($result->payreqfor == "Operator") { ?>
                      <td class="text-center">
                       <?php  $stat = $result->payreq_status;
                        $current_aprvl_stage = $result->current_aprvl_stage;
                        $total_aprv_stage = $result->total_aprv_stage;
                        $nxt_aprvl_stage = $result->nxt_aprvl_stage;

                        if ($stat == 1 || $stat == 2) {
                              $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                              $approvaldet = mysqli_fetch_object($getapproval);
                              $empnm = $approvaldet->empnm;
                              $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                              $empdtls = mysqli_fetch_object($empdetails);
                              echo '<span style="color: #0f6d69;">Pending With </b>'; 
                              echo $empdtls->fullname;
                              echo '</span>'; 
                        } elseif ($stat == 3 && $current_aprvl_stage == $total_aprv_stage) {
                              $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $current_aprvl_stage);
                              $approvaldet = mysqli_fetch_object($getapproval);
                              $empnm = $approvaldet->empnm;
                              $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                              $empdtls = mysqli_fetch_object($empdetails);
                              echo '<span style="color: #0f6d69;">Approved And Released By </b>'; 
                              echo $empdtls->fullname;
                              echo '</span>'; 
                        } elseif ($stat == 4) {
                              $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                              $approvaldet = mysqli_fetch_object($getapproval);
                              $empnm = $approvaldet->empnm;
                              $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                              $empdtls = mysqli_fetch_object($empdetails);
                              echo '<span style="color: #0f6d69;">Hold By </b>'; 
                              echo $empdtls->fullnam;
                              echo '</span>';
                        } elseif ($stat == 5) {
                              $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                              $approvaldet = mysqli_fetch_object($getapproval);
                              $empnm = $approvaldet->empnm;
                              $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                              $empdtls = mysqli_fetch_object($empdetails);
                              echo '<span style="color: #0f6d69;">Object By  </b>'; 
                              echo $empdtls->fullnam;
                              echo '</span>';
                        } elseif ($stat == 6) {
                              $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
                              $approvaldet = mysqli_fetch_object($getapproval);
                              $empnm = $approvaldet->empnm;
                              $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                              $empdtls = mysqli_fetch_object($empdetails);
                              echo '<span style="color: #0f6d69;">Reject By   </b>';
                              echo $empdtls->fullnam;
                              echo '</span>';
                        } ?>
                        </td>
                  <?php } else {
                        if ($result->bank_payment_sts=="0") {
                             $apprvchk = mysqli_query($con,"SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->first_approver)");
                                $apprvdata=mysqli_fetch_object($apprvchk);
                               $apprversts = "Pending With ".$apprvdata->frstemp;
                       }
                       if ($result->bank_payment_sts=="2") {
                             $apprvchk = mysqli_query($con,"SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->sec_approver)");
                                $apprvdata=mysqli_fetch_object($apprvchk);
                               $apprversts = "Pending With ".$apprvdata->frstemp;
                       }if ($result->bank_payment_sts=="1") {
                             $apprversts = "approved";
                       } ?>
                  <td><?php echo $apprversts; ?> </td>
                 <?php } ?>
                  <td  style="vertical-align: middle;padding-left:5px;padding-right:0px">
                 <?php if ($result->payreq_status == 0) { ?>
                        <a href="addpayrequest.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                 <?php } ?>
                <?php  if ($result->payreqfor == 'Operator') {?>
                   <?php if ($gettab!='approve') { ?>
                          <a href='../finance/payment/viewoptrpayrequest.php?id=<?php echo $result->reqid; ?>' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>
                   <?php } ?>
                <?php  } else { ?>
                   <?php if ($gettab!='approve') { ?>
                         <a href="../finance/payment/vwpayrequest.php?id=<?php echo $result->reqid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>&nbsp;
                   <?php } ?>
                   <?php  }?>
                  </td>
              </tr>
            <?php $i++; } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- uy -->
        <!-- /.table-responsive -->
      </div>
      <!-- panel body ends-->
    </div>
  </div>
</div>
<!-- /row ends here -->