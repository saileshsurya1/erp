<?php
require_once('../../config.php');
include('payfunction.php');
$reqid = $_POST['reqid'];
$reqfor = $_POST['reqfor'];
$mode = $_POST['mode'];
if ($mode == 'online') {
   $paybutton = "Click For payment";
} elseif ($mode == 'offline') {
   $paybutton = "Manual Confirmation";
}

// Added by Bibhu 
global $con; // For connection variable 
$resultOrg = '';
$resultdetails = '';
$hr_resultdetails = '';
$arr_resultdetails = '';
$year_data = '';
$premnth = '';
$month_data = '';
$beneficiarydtls = '';
$ownerdet = '';
$beneficiarydetails = '';
$emp_fullname = '';


if ($reqfor == "Supplier") {
   $sqlquery = "SELECT x.*,y.supplier_name,y.id as beneid,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='" . $reqid . "'";
   $querydetails = mysqli_query($con, $sqlquery);
   $resultdetails = mysqli_fetch_object($querydetails);
   //
   $org_qry = mysqli_query($con, "SELECT fall.organisation_id,org.organisation FROM fin_all_pay_request fall LEFT JOIN prj_organisation org ON fall.organisation_id = org.id WHERE fall.pay_request_id = '$resultdetails->payreq_id'");
   $resultOrg = mysqli_fetch_object($org_qry);
   // Check sub type
   $bene_id = $resultdetails->beneid;
   $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'prj_supplier'");
   $subtypeids = [];
   while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
      //do something
      $subtypeids[] = $fetchddd->id;
   }
   $subtypes = implode(',', $subtypeids);
   $beneficiarydetails = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`subtype`,x.`benecode` FROM `fin_beneficiary_accuntdtls` x WHERE x.`subtype` IN ($subtypes) AND `beneficiary_nm` = '" . $bene_id . "' AND x.`primry_ac_stus` = '1' AND x.`apvl_status` = '1'");
   $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
} else if ($reqfor == "Vendor") {
   $sqlquery = "SELECT x.*,y.*,z.vendor_name,a.pname,z.id as beneid,b.spname, s.payreq_amt FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, `fin_all_pay_request` s   WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND x.payreq_id = s.pay_request_id AND x.`payreq_id`='$reqid'";
   $querydetails = mysqli_query($con, $sqlquery);
   $resultdetails = mysqli_fetch_object($querydetails);
   $bene_id = $resultdetails->beneid; // beneficiary id
   //organisation name 
   $org_qry = mysqli_query($con, "SELECT fall.organisation_id,org.organisation FROM fin_all_pay_request fall LEFT JOIN prj_organisation org ON fall.organisation_id = org.id WHERE fall.pay_request_id = '$resultdetails->payreq_id'");
   $resultOrg = mysqli_fetch_object($org_qry);
   // Check sub type
   $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'prj_vendor'");
   $subtypeids = [];

   while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
      //do something
      $subtypeids[] = $fetchddd->id;
   }
   $subtypes = implode(',', $subtypeids);
   $beneficiarydetails = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`domtic_ifsc`,x.`accunt_type`,x.`subtype`,x.`benecode` FROM `fin_beneficiary_accuntdtls` x WHERE x.`subtype` IN ($subtypes) AND `beneficiary_nm` = '" . $bene_id . "' AND x.`primry_ac_stus` = '1' AND x.`apvl_status` = '1'");
   $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
} else if ($reqfor == "Transporter") {
   //$sqlquery = "SELECT x.*,y.id as beneid, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$reqid'";
   $sqlquery = "SELECT x.*,y.id as beneid, y.transport_name, z.pname, a.spname FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`payreq_id`='$reqid'";
   $querydetails = mysqli_query($con, $sqlquery);
   $resultdetails = mysqli_fetch_object($querydetails);
   $bene_id = $resultdetails->beneid;
   //organization 
   $org_qry = mysqli_query($con, "SELECT fall.organisation_id,org.organisation FROM fin_all_pay_request fall LEFT JOIN prj_organisation org ON fall.organisation_id = org.id WHERE fall.pay_request_id = '$resultdetails->payreq_id'");
   $resultOrg = mysqli_fetch_object($org_qry);
   // Check sub type
   $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'prj_transport'");
   $subtypeids = [];

   while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
      //do something
      $subtypeids[] = $fetchddd->id;
   }
   $subtypes = implode(',', $subtypeids);
   $beneficiarydetails = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`subtype`,x.`benecode` FROM `fin_beneficiary_accuntdtls` x WHERE x.`subtype` IN ($subtypes) AND `beneficiary_nm` = '" . $bene_id . "' AND x.`primry_ac_stus` = '1' AND x.`apvl_status` = '1'");
   $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
} else if ($reqfor == "Rent") {
   $sqlquery = "SELECT u.rnt_rqst_num,u.rnt_code, u.payreq_id,u.client, u.id as rentdetailsid,u.payment_status, t.*, s.organisation, t.type,t.purpose,t.ttl_rate as totalratereq, u.rate as particularrate,a.pname,b.spname,q.fullname,z.payreq_dt,z.request_for FROM fin_payment_request_rent_details u LEFT JOIN fin_payment_request_rent t ON(t.id = u.last_rnt_req_id) LEFT JOIN `fin_all_pay_request` z ON(t.`payreq_id`=z.`pay_request_id`) LEFT JOIN prj_organisation s ON (s.id = t.org_id) LEFT JOIN prj_project a ON (u.p_id = a.id) LEFT JOIN prj_subproject b ON (u.sp_id = b.id) LEFT JOIN mstr_emp q ON (q.id = z.payreq_by_id) WHERE  u.`id`='$reqid' AND t.`status`='1'";
   $querydetails = mysqli_query($con, $sqlquery);
   $resultdetails = mysqli_fetch_object($querydetails);
   // beneficiary details
   $bene_id = $resultdetails->client;
   $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'prj_creditor'");
   $subtypeids = [];
   while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
      $subtypeids[] = $fetchddd->id;
   }
   $subtypes = implode(',', $subtypeids);
   $beneficiarydetails = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`subtype`,x.`benecode` FROM `fin_beneficiary_accuntdtls` x WHERE x.`subtype` IN ($subtypes) AND `beneficiary_nm` = '" . $bene_id . "' AND x.`primry_ac_stus` = '1' AND x.`apvl_status` = '1'");
   $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
} else if ($reqfor == "Others") {
   $sqlquery = "SELECT x.*, y.subtypenm,y.id as subtypeid FROM `fin_payment_request_others` x, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id` AND x.`payreq_id`='$reqid' ";
   $querydetails = mysqli_query($con, $sqlquery);
   $resultdetails = mysqli_fetch_object($querydetails);
   //organisation
   $org_qry = mysqli_query($con, "SELECT fall.organisation_id,org.organisation FROM fin_all_pay_request fall LEFT JOIN prj_organisation org ON fall.organisation_id = org.id WHERE fall.pay_request_id = '$resultdetails->payreq_id'");
   $resultOrg = mysqli_fetch_object($org_qry);
   if ($resultdetails->prtclr != 0) {
      $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$resultdetails->othrhead'");
      $res = mysqli_fetch_object($sql);
      $lnkwith = $res->lnkwith;
      $col_nm = $res->col_nm;

      $prclrid = $resultdetails->prtclr;
      $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
      $fthprtclr = mysqli_fetch_object($gtprtclr);
      $cre_to = $fthprtclr->$col_nm;
   } else {
      $cre_to = "Not Available";
   }
   $subtypes = $resultdetails->othrhead;
   $bene_id = $resultdetails->prtclr;
   $beneficiarydetails = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`subtype`,x.`benecode` FROM `fin_beneficiary_accuntdtls` x WHERE x.`subtype` IN ($subtypes) AND `beneficiary_nm` = '" . $bene_id . "' AND x.`primry_ac_stus` = '1' AND x.`apvl_status` = '1'");
   $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
} else if ($reqfor == "Expense") {
   $sqlquery = "SELECT x.`id`,x.`req_by`,x.`req_no`,x.`req_for`,x.`purpose`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,x.prj_org_id FROM `exp_payment_request` x where  x.`status`='1' AND x.`is_approve_show` = '1' AND x.`payment_status` !='1' AND x.`id` ='" . $reqid . "'";
   $querydetails = mysqli_query($con, $sqlquery);
   $resultdetails = mysqli_fetch_object($querydetails);
   $org_qry = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE id = '$resultdetails->prj_org_id'");
   $resultOrg = mysqli_fetch_object($org_qry);
   $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'mstr_emp'");
   $subtypeids = [];
   while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
      $subtypeids[] = $fetchddd->id;
   }
   $bene_id = $resultdetails->req_for;
   $subtypes = implode(',', $subtypeids);
   $beneficiarydetails = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`subtype`,x.`benecode`
                    FROM `fin_beneficiary_accuntdtls` x 
                    WHERE x.`subtype` IN ($subtypes) 
                    AND `beneficiary_nm` = '" . $resultdetails->req_for . "' 
                    AND x.`primry_ac_stus` = '1' 
                    AND x.`apvl_status` = '1'");
   $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
} else if ($reqfor == "HR") {
   $hr_querydetails = mysqli_query($con, "SELECT x.*, z.`id` as rowId ,z.`payment_status` FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` z WHERE x.`unique_id` = z.`id` AND z.`f_appr` = '3' AND x.`id`= '" . $reqid . "'");
   $hr_resultdetails = mysqli_fetch_object($hr_querydetails);
   $hr_querydetails = mysqli_query($con, "SELECT x.*, z.`id` as rowId ,z.`payment_status` FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` z WHERE x.`unique_id` = z.`id` AND z.`f_appr` = '3' AND x.`id`= '" . $reqid . "'");
   $hr_resultdetails = mysqli_fetch_object($hr_querydetails);
   //organisation
   $org_qry = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE id = '$hr_resultdetails->org_nm'");
   $resultOrg = mysqli_fetch_object($org_qry);
   $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'mstr_emp'");
   $subtypeids = [];
   while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
      $subtypeids[] = $fetchddd->id;
   }
   $subtypes = implode(',', $subtypeids);
   $bene_id = $hr_resultdetails->emp_id;
   $beneficiarydetails = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`subtype`,x.`benecode`
                    FROM `fin_beneficiary_accuntdtls` x 
                    WHERE x.`subtype` IN ($subtypes) 
                    AND `beneficiary_nm` = '" . $hr_resultdetails->emp_id . "' 
                    AND x.`primry_ac_stus` = '1' 
                    AND x.`apvl_status` = '1'");
   $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
} else if ($reqfor == "Arrear_Assignment") {
   $arr_querydetails = mysqli_query($con, "SELECT x.*, z.id AS rowId, z.* FROM hr_employee_salary_arrear_processing x INNER JOIN hr_employee_salary_arrear_report z ON z.unique_id = x.id WHERE x.f_appr = '3' AND z.id = '" . $reqid . "'");
   $arr_resultdetails = mysqli_fetch_object($arr_querydetails);
   // Organisation
   $org_qry = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE id = '$arr_resultdetails->org_nm'");
   $resultOrg = mysqli_fetch_object($org_qry);
   // Subtype details
   $subtypedetails = mysqli_query($con, "SELECT id FROM fin_grouping_subtype WHERE lnkwith LIKE 'mstr_emp'");
   $subtypeids = [];
   while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
      $subtypeids[] = $fetchddd->id;
   }
   $subtypes = implode(',', $subtypeids);
   $bene_id = $arr_resultdetails->emp_id;
   // Beneficiary details
   $beneficiarydetails = mysqli_query($con, "SELECT x.account_no, x.beneficiary_nm, x.banknm, x.branchnam, x.accunt_type, x.domtic_ifsc, x.subtype, x.benecode FROM fin_beneficiary_accuntdtls x WHERE x.subtype IN ($subtypes) AND x.beneficiary_nm = '" . $arr_resultdetails->emp_id . "' AND x.primry_ac_stus = '1' AND x.apvl_status = '1'");
   $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
} else if ($reqfor == "Operator") {
   $sqlquery = "SELECT u.rqstno,u.pay_request_id, u.id AS optrdetails_mainId, u.payment_status, u.totalamnt, u.rqst_date, t.id AS optr_payid, o.organisation, m.fullname, p.pname, sp.spname,z.payreq_dt, z.request_for, z.organisation_id, optr.id AS optrmstrId, optr.operatorname, optr.operatorid FROM prj_optr_payrqst u 
	LEFT JOIN fin_payment_request t ON t.id = u.pay_request_id 
	LEFT JOIN fin_all_pay_request z ON t.id = z.pay_request_id 
	LEFT JOIN prj_optr_master optr ON u.operatorid = optr.operatorid 
	LEFT JOIN prj_organisation o ON o.id = z.organisation_id
	LEFT JOIN mstr_emp m ON t.reqbyid = m.id
	LEFT JOIN prj_project p ON u.projectid = p.id
	LEFT JOIN prj_subproject sp ON u.subprojectid = sp.id WHERE u.id='$reqid' ";

   $querydetails = mysqli_query($con, $sqlquery);
   $resultdetails = mysqli_fetch_object($querydetails);

   $prj_name     = $resultdetails->pname;
   $subprj_name  = $resultdetails->spname;
   $operatorname = $resultdetails->operatorname;
   $rqst_amount  = $resultdetails->totalamnt;
   $rqst_date    = $resultdetails->rqst_date;
   $year_data    = date('Y', strtotime($rqst_date));
   $month_data   = date('m', strtotime($rqst_date));
   // beneficiary details
   $bene_id = $resultdetails->optrmstrId;
   $beneficiarydtls = getBeneficiaryDetails($con, $bene_id, 'prj_optr_master');
}

?>
<div class="row">
   <div class="col-lg-12 col-md-12 col-sm-12">
      <div class="panel panel-default">
         <div class="panel-heading">
            <h5 class="fw-bolder m-0 text-center">Payment Modal</h5>
         </div>
         <!-- /.panel-heading -->
         <div class="panel-body">
            <!-- <fieldset> -->
            <legend>
               <h5><b style="color: #2bc59b; margin-left: 20px;"><?php echo $reqfor; ?> Payment Request Details</b></h5>
            </legend>
            <?php if ($reqfor == "Supplier") {
               $org_id = $resultOrg->organisation_id; ?>
               <div class="form-row">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Supplier Name: </label>
                        <?php echo $resultdetails->supplier_name; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Organization Name: </label>
                        <?php echo $resultOrg->organisation; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Debit/Credit Balance: </label>
                        &#x20B9; <?php echo $resultdetails->dcbal; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Credit Limit: </label>
                        &#x20B9; <?php echo $resultdetails->crlim; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Project Name: </label>
                        <?php echo $resultdetails->pname; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>PO Number: </label>
                        <?php echo $resultdetails->po_num; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>PO Date: </label>
                        <?php echo $resultdetails->podt; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>PO Amount: </label>
                        &#x20B9; <?php echo $resultdetails->poamt; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Transportation Amount: </label>
                        &#x20B9; <?php echo $resultdetails->trnsprtamt; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Inspection Amount: </label>
                        &#x20B9; <?php echo $resultdetails->inspcamt; ?>
                     </div>
                  </div>
                  <div class="table-responsive">
                     <!-- PO Details here-->
                     <table class="table table-bordered">
                        <thead>
                           <tr>
                              <th>Sl. No.</th>
                              <th>PO No.</th>
                              <th>Project</th>
                              <th>PO Amount</th>
                              <th>Request Amounts</th>
                              <th>Paid</th>
                              <th>Payment Pending</th>
                              <th>Inprocess Amount</th>
                              <th>Balance</th>
                           </tr>
                        </thead>
                        <?php
                        $po_nm = $fthsplr->po_num;

                        $po_details = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$po_nm'");

                        $i = 1;

                        $alltotal = 0;

                        while ($pr_ftch = mysqli_fetch_object($po_details)) {

                           $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$pr_ftch->prj_id'");

                           $fthpnm = mysqli_fetch_object($gtpnm);

                           $inprocessamount = mysqli_query($con, "SELECT SUM(final_req_amt) as sum_pay FROM fin_payment_request_supplier where po_num = '" . $po_nm . "' and `status`='1'");

                           $processamt = mysqli_fetch_object($inprocessamount);

                           $paidamount = mysqli_query($con, "SELECT SUM(pr_paid_amnt) as paid_sum FROM fin_payment_entry_supplier where ponum = '" . $po_nm . "' and `status`='1'");

                           $paidamt = mysqli_fetch_object($paidamount);

                           $poid = $pr_ftch->id;

                        ?>
                           <tbody>
                              <tr>
                                 <td><?php echo $i; ?></td>
                                 <td class="openpomodal" data-toggle="modal" data-target="#poopenmodal" data-poid="<?php echo $poid; ?>" style="color:#0000FF; cursor:pointer; font-size:12px">
                                    <?php echo $po_nm; ?>
                                    <input type="hidden" class="form-control" name="ponum[]" id="prnum<?php echo $i; ?>" value="<?php echo $po_nm; ?>" readonly>
                                 </td>
                                 <td>
                                    <?php
                                    echo $fthpnm->pname;

                                    ?>
                                 </td>
                                 <td>
                                    <?php
                                    echo $pr_ftch->total_sum_all;

                                    ?>
                                 </td>
                                 <td>
                                    &#x20B9;<?php
                                             echo $fthsplr->ttl_reqamt;

                                             ?>
                                 </td>
                                 <td>
                                    &#x20B9;<?php if ($paidamt->paid_sum != '') {
                                                echo $paidamt->paid_sum;
                                             } else {
                                                echo "0.00";
                                             } ?>
                                 </td>
                                 <td>
                                    &#x20B9;<?php if ($paidamt->paid_sum != '') {
                                                echo $processamt->sum_pay - $paidamt->paid_sum;
                                             } else {
                                                echo $processamt->sum_pay - '0.00';
                                             } ?>
                                 </td>
                                 <td>
                                    &#x20B9;<?php $process = $processamt->sum_pay - $paidamt->paid_sum;
                                             echo number_format((float)$process, 2, '.', ''); ?>
                                 </td>
                                 <td>
                                    &#x20B9;<?php $balance = $pr_ftch->total_sum_all - $processamt->sum_pay;
                                             echo number_format((float)$balance, 2, '.', ''); ?>
                                 </td>
                              </tr>
                           </tbody>
                        <?php $i++;
                           unset($sum_ttl);
                        } ?>
                     </table>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="form-group">
                        <label>Message: </label>
                        <?php echo $resultdetails->reqmsg; ?>
                     </div>
                  </div>
               </div>
            <?php } else if ($reqfor == "Vendor") {
               $org_id = $resultOrg->organisation_id; ?>
               <div class="form-row">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Vendor Name: </label>
                        <?php echo $resultdetails->vendor_name; ?>

                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Organization Name: </label>
                        <?php echo $resultOrg->organisation; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Debit/Credit Balance: </label>
                        &#x20B9; <?php echo $resultdetails->dtcrbal; ?>
                     </div>
                  </div>

                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Vendor Credit Limit: </label>
                        &#x20B9; <?php echo $resultdetails->crlimit; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Project Name: </label>
                        <?php echo $resultdetails->pname; ?>
                     </div>
                  </div>

                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Job Order Number: </label>
                        <?php echo $resultdetails->jobodrnum; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Job Order Value: </label>
                        &#x20B9; <?php echo $resultdetails->jobodrval; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Work Value: </label>
                        &#x20B9; <?php echo $resultdetails->workval; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Invoice Value: </label>
                        &#x20B9; <?php echo $resultdetails->invcval; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Amount Paid: </label>
                        &#x20B9; <?php echo $resultdetails->paidamt; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Amount pending: </label>
                        &#x20B9; <?php echo $resultdetails->amtpend; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Request Amount: </label>
                        &#x20B9; <?php echo $resultdetails->payreq_amt; ?>
                     </div>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="form-group">
                        <label>Message: </label>
                        <?php echo $resultdetails->reqmsg; ?>
                     </div>
                  </div>
               </div>
            <?php } else if ($reqfor == "Transporter") {
               $org_id = $resultOrg->organisation_id; ?>
               <div class="form-row">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Transporter Name: </label>
                        <?php echo $resultdetails->transport_name; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Organization Name: </label>
                        <?php echo $resultOrg->organisation; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Debit/Credit Balance: </label>
                        &#x20B9; <?php echo $resultdetails->dt_cr_bal; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Credit Limit: </label>
                        &#x20B9; <?php echo $resultdetails->cr_lmt; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Project Name: </label>
                        <?php echo $resultdetails->pname; ?>
                     </div>
                  </div>

                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Sub Project Name: </label>
                        <?php echo $resultdetails->spname; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Billing Milestone: </label>
                        <?php echo $resultdetails->sub_bms; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>PO Number: </label>
                        <?php echo $resultdetails->po_no; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Place From: </label>
                        <?php echo $resultdetails->plc_from; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Place To: </label>
                        <?php echo $resultdetails->place_to; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Distance: </label>
                        <?php echo $resultdetails->distance . " km"; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Material: </label>
                        <?php echo $resultdetails->material; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Material Weight: </label>
                        <?php echo $resultdetails->mat_weight . " kg"; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Total Amount: </label>
                        &#x20B9; <?php echo $resultdetails->amount; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Rate Per KM: </label>
                        &#x20B9; <?php echo $resultdetails->rate_per_km; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Rate Per KG: </label>
                        &#x20B9; <?php echo $resultdetails->rate_per_kg; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Advance Amount: </label>
                        &#x20B9; <?php echo $resultdetails->adv_amnt; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Final Amount: </label>
                        &#x20B9; <?php echo $resultdetails->final_amnt; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Request Amount: </label>
                        &#x20B9; <?php echo $resultdetails->rqst_amnt; ?>
                     </div>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="form-group">
                        <label>Message: </label>
                        <?php echo $resultdetails->reqmsg; ?>
                     </div>
                  </div>
               </div>
            <?php } else if ($reqfor == "Rent") {
               $org_id = $resultdetails->org_id; ?>
               <div class="form-row">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Organisation: </label>
                        <?php echo $resultdetails->organisation; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Year: </label>
                        <?php echo $resultdetails->year; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Payment Month: </label>
                        <?php
                        $mnth = $resultdetails->month;
                        $timestamp = strtotime("{$mnth}/1/2030");
                        echo date("F", $timestamp);
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Payment For Month: </label>
                        <?php
                        $mnth = $resultdetails->month;

                        if ($mnth == '01') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '02') {

                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '03') {

                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '04') {

                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '05') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '06') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '07') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '08') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '09') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '10') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '11') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '12') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        }
                        echo $premnth;

                        ?>
                     </div>
                  </div>

                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Type: </label>
                        <?php echo $resultdetails->type; ?>
                     </div>
                  </div>

                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Purpose: </label>
                        <?php echo $resultdetails->purpose; ?>
                     </div>
                  </div>
                  <?php
                  $ownerdetaisl = mysqli_query($con, "SELECT * FROM `prj_creditor` WHERE id = " . $resultdetails->client);

                  $ownerdet = mysqli_fetch_object($ownerdetaisl);
                  $rentdetaisl = mysqli_query($con, "SELECT * FROM `rent_entry_details` WHERE rent_code = '" . $resultdetails->rnt_code . "'");

                  $rentdet = mysqli_fetch_object($rentdetaisl);

                  $paydate = $rentdet->pymnt_dt;

                  $paydate = explode("-", $paydate);

                  $paymentdate = $paydate[2] . "-" . $resultdetails->month . "-" . $resultdetails->year;

                  ?>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Rent Code : </label>
                        <?php echo $resultdetails->rnt_code; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Client : </label>
                        <?php echo $ownerdet->companynm; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Project : </label>
                        <?php echo $resultdetails->pname; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Sub Project : </label>
                        <?php echo $resultdetails->spname; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Place : </label>
                        <?php echo $rentdet->rent_place; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Amount : </label>
                        <?php echo $resultdetails->particularrate ?>
                     </div>
                  </div>

               </div>
            <?php } else if ($reqfor == "Others") {
               $org_id = $resultOrg->organisation_id; ?>
               <div class="form-row">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Head: </label>
                        <?php echo (!empty($resultdetails->subtypenm)) ? $resultdetails->subtypenm : 'Not Available'; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Organization Name: </label>
                        <?php echo $resultOrg->organisation; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Payment to be Credit to: </label>
                        <?php
                        if ($resultdetails->prtclr != 0) {
                           $sql = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='$resultdetails->othrhead'");
                           $res = mysqli_fetch_object($sql);
                           $lnkwith = $res->lnkwith;
                           $col_nm = $res->col_nm;
                           $prclrid = $resultdetails->prtclr;
                           $gtprtclr = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$prclrid'");
                           $fthprtclr = mysqli_fetch_object($gtprtclr);
                           $name = $fthprtclr->$col_nm;
                           echo $name;
                        } else {
                           echo "Not Available";
                        }
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Request Amount: </label>
                        <?php echo !empty($resultdetails->reqst_amt) ? '&#x20B9; ' . $resultdetails->reqst_amt : 'Not Available'; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Project Name: </label>
                        <?php
                        $gtprtclr = mysqli_query($con, "SELECT pname FROM prj_project WHERE id='" . $resultdetails->prjid . "'");
                        $fthprtclr = mysqli_fetch_object($gtprtclr);
                        echo !empty($fthprtclr->pname) ? $fthprtclr->pname : 'Not Available';
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <div class="form-group">
                           <label>Sub project Name: </label>
                           <?php
                           $gtprtclr = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id='" . $resultdetails->subprj_id . "'");
                           $fthprtclr = mysqli_fetch_object($gtprtclr);
                           echo !empty($fthprtclr->spname) ? $fthprtclr->spname : 'Not Available';
                           ?>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label for="customer_id">Responsible Person : </label>
                        <?php
                        $resid = $resultdetails->res_person;
                        $resname = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='" . $resid . "'");
                        $ro = mysqli_fetch_object($resname);
                        echo !empty($ro->fullname) ? $ro->fullname : 'Not Available';
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="form-group">
                        <label>Message/Remarks: </label>
                        <?php echo !empty($resultdetails->reqmsg) ? $resultdetails->reqmsg : 'Not Available'; ?>
                     </div>
                  </div>
               </div>
            <?php } else if ($reqfor == "Expense") {
               $org_id = $resultOrg->id; ?>
               <div class="form-row">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Request Number: </label>
                        <?php echo $resultdetails->req_no; ?>

                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Organization Name: </label>
                        <?php echo $resultOrg->organisation; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Request By: </label>
                        <?php
                        $emp_id = getDtls($con, 'id', 'mstr_emp', 'id', $resultdetails->req_by);
                        echo $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $emp_id);
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Request For: </label>
                        <?php
                        $emp_id = getDtls($con, 'id', 'mstr_emp', 'id', $resultdetails->req_for);
                        echo $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $emp_id);
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Total Amount: </label>
                        <?php echo $resultdetails->total_amount; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Expense Purpose: </label>
                        <?php echo $resultdetails->purpose; ?>
                     </div>
                  </div>
               </div>
            <?php } else if ($reqfor == "HR") { ?>
               <div class="form-row">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>EMP ID: </label>
                        <?php echo $hr_resultdetails->employ_id; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Employee Name: </label>
                        <?php

                        echo $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $hr_resultdetails->emp_id);
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Organisation: </label>
                        <?php

                        echo $organisation = getDtls($con, 'organisation', 'prj_organisation', 'id', $hr_resultdetails->org_nm);
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Department: </label>
                        <?php
                        $dept = $hr_resultdetails->department_id;
                        $deptp = mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$dept'");
                        $ftpdept = mysqli_fetch_object($deptp);
                        echo $ftpdept->dept_name;
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Location: </label>
                        <?php
                        $loc = $hr_resultdetails->location_id;
                        $locp = mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$loc'");
                        $ftploc = mysqli_fetch_object($locp);
                        echo $ftploc->lname;
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Total Amount: </label>
                        <?php echo  $hr_resultdetails->net_pay; ?>
                     </div>
                  </div>
               </div>
            <?php } else if ($reqfor == "Arrear_Assignment") {
               $org_id = $arr_resultdetails->org_nm;

            ?>
               <div class="form-row">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>EMP ID: </label>
                        <?php echo $arr_resultdetails->employ_id; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Employee Name: </label>
                        <?php

                        echo $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $arr_resultdetails->emp_id);
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Organisation: </label>
                        <?php

                        echo $organisation = getDtls($con, 'organisation', 'prj_organisation', 'id', $arr_resultdetails->org_nm);
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Department: </label>
                        <?php
                        $dept = $arr_resultdetails->department_id;
                        $deptp = mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$dept'");
                        $ftpdept = mysqli_fetch_object($deptp);
                        echo $ftpdept->dept_name;
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Location: </label>
                        <?php
                        $loc = $arr_resultdetails->location_id;
                        $locp = mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$loc'");
                        $ftploc = mysqli_fetch_object($locp);
                        echo strtoupper($ftploc->lname);
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Total Amount: </label>
                        <?php echo  $arr_resultdetails->net_pay; ?>
                     </div>
                  </div>
               </div>
            <?php } else if ($reqfor == "Operator") {
               $org_id = $resultdetails->organisation_id; ?>
               <div class="form-row">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Organisation: </label>
                        <?php echo $resultdetails->organisation; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Year: </label>
                        <?php echo $year_data; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Payment Month: </label>
                        <?php
                        $mnth = $month_data;
                        $timestamp = strtotime("{$mnth}/1/2030");
                        echo date("F", $timestamp);
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Payment For Month: </label>
                        <?php
                        if ($mnth == '01') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '02') {

                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '03') {

                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '04') {

                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '05') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '06') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '07') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '08') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '09') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '10') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '11') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        } else if ($mnth == '12') {
                           $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                           $premnth = Date('F', strtotime($currentMonth . " last month"));
                        }

                        echo $premnth;

                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Client : </label>
                        <?php echo $operatorname; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Project : </label>
                        <?php echo $prj_name; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Sub Project : </label>
                        <?php echo $subprj_name; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Amount : </label>
                        <?php echo $rqst_amount ?>
                     </div>
                  </div>

               </div>
            <?php } ?>

            <!-- </fieldset> -->
            <div class="clearfix"></div>
            <legend>
               <h5><b style="color: #2bc59b; margin-left: 20px;">Beneficiary Details</b></h5>
            </legend>

            <div class="table-responsive">
               <table class="table table-bordered">
                  <thead>
                     <tr>
                        <th>Beneficiary Name</th>
                        <th>Benecode</th>
                        <th>Sub Type</th>
                        <th>Account Type</th>
                        <th>Account Number</th>
                        <th>Bank Name</th>
                        <th>IFSC/SWIFT Code</th>
                        <th>Branch Name</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr style="text-align: center;">
                        <td>
                           <?php
                           if ($reqfor == "Expense" || $reqfor == "HR" || $reqfor == "Arrear_Assignment") {
                              $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $beneficiarydtls->beneficiary_nm);
                              echo  $emp_fullname ? $emp_fullname : '';
                           } else {
                              if ($reqfor == "Supplier") {
                                 echo $resultdetails->supplier_name;
                              } else if ($reqfor == "Vendor") {
                                 echo $resultdetails->vendor_name;
                              } else if ($reqfor == "Transporter") {
                                 echo $resultdetails->transport_name;
                              } else if ($reqfor == "Others") {
                                 echo $name;
                              } else if ($reqfor == "Rent") {
                                 echo $ownerdet->companynm;
                              } else if ($reqfor == "Operator") {
                                 echo $beneficiary_Name = $operatorname;
                              }
                           }
                           ?>

                        </td>
                        <td>
                           <?php
                           if (mysqli_num_rows($beneficiarydetails) > 0) {
                              $account_no = $beneficiarydtls->account_no ? $beneficiarydtls->account_no : '';
                              if ($beneficiarydtls->accunt_type == 'Domestic') {
                                 $ifsc =  $beneficiarydtls->domtic_ifsc;
                              } else if ($beneficiarydtls->accunt_type == 'International') {
                                 $ifsc =  $beneficiarydtls->swift_code;
                              }
                              $subtype = $beneficiarydtls->subtype;
                              $banknm = $beneficiarydtls->banknm;
                              $beneficiary_nmid = $beneficiarydtls->beneficiary_nm;
                              if ($beneficiarydtls->benecode == '') {
                                 $benecode = '<a class="btn btn-primary mr-1" onclick="generateBene(\'' . $account_no . '\', \'' . $ifsc . '\', \'' . $banknm . '\', \'' . $beneficiary_nmid . '\', \'' . $subtype . '\')" style="cursor:pointer; font-size:12px">Generate</a>';
                              } else {
                                 $benecode = $beneficiarydtls->benecode;
                              }
                           } else {
                              $benecode = 'Not Available';
                           }
                           echo $benecode;
                           ?>
                        </td>
                        <td>
                           <?php
                           $fin_grouping_subtype = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $beneficiarydtls->subtype);
                           echo $fin_grouping_subtype ? $fin_grouping_subtype : 'Not Available';
                           ?>
                        </td>
                        <td>
                           <?php
                           echo $beneficiarydtls->accunt_type ? $beneficiarydtls->accunt_type : 'Not Available';
                           ?>
                        </td>
                        <td>
                           <?php
                           echo $beneficiarydtls->account_no ? $beneficiarydtls->account_no : 'Not Available';;
                           ?>
                        </td>
                        <td>
                           <?php
                           echo $beneficiarydtls->banknm ? $beneficiarydtls->banknm : 'Not Available';
                           ?>
                        </td>
                        <td>
                           <?php
                           if ($beneficiarydtls->accunt_type == 'Domestic') {
                              $ifsc =  $beneficiarydtls->domtic_ifsc;
                           } else if ($beneficiarydtls->accunt_type == 'International') {
                              $ifsc =  $beneficiarydtls->swift_code;
                           }
                           echo $ifsc ? $ifsc : 'Not Available';
                           ?>
                        </td>
                        <td>
                           <?php
                           echo $beneficiarydtls->branchnam ? $beneficiarydtls->branchnam : 'Not Available';
                           ?>
                        </td>
                     </tr>
                  </tbody>
               </table>
            </div>
            <?php $beneisexist = mysqli_num_rows($beneficiarydetails);
            if (($beneisexist > 0) || !empty($operatorname)) {
               if ($beneficiarydtls->benecode != '') { ?>
                  <!-- Beneficiary Details END -->
                  <div class="text-center">
                     <?php if ($reqfor == 'Expense' && $beneficiarydtls->account_no != '') {
                        if ($mode == 'online') { ?>
                           <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $emp_fullname; ?>','<?php echo $resultdetails->total_amount; ?>','<?php echo $beneficiarydtls->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneficiarydtls->banknm; ?>','<?php echo $beneficiarydtls->branchnam; ?>','exp_payment_request','expense','<?php echo $beneficiarydtls->benecode; ?>','<?php echo $beneficiarydtls->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                        <?php } else { ?>
                           <a class="btn btn-primary my-1" onclick="offlinesubmit('<?php echo $reqid; ?>','exp_payment_request','<?php echo $reqfor; ?>','<?php echo $mode; ?>');"><?php echo $paybutton; ?></a>
                        <?php }
                     } else if ($reqfor == 'HR' && $beneficiarydtls->account_no != '') {
                        if ($mode == 'online') { ?>
                           <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $emp_fullname; ?>','<?php echo $hr_resultdetails->net_pay; ?>','<?php echo $beneficiarydtls->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneficiarydtls->banknm; ?>','<?php echo $beneficiarydtls->branchnam; ?>','hr_employee_salary_report','HR','<?php echo $beneficiarydtls->benecode; ?>','<?php echo $beneficiarydtls->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                        <?php } else { ?>
                           <a class="btn btn-primary my-1" onclick="offlinesubmit('<?php echo $reqid; ?>','hr_employee_salary_report','<?php echo $reqfor; ?>','<?php echo $mode; ?>');"><?php echo $paybutton; ?></a>
                        <?php }
                     } else if ($reqfor == 'Arrear_Assignment' && $beneficiarydtls->account_no != '') {
                        if ($mode == 'online') { ?>
                           <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $emp_fullname; ?>','<?php echo $arr_resultdetails->net_pay; ?>','<?php echo $beneficiarydtls->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneficiarydtls->banknm; ?>','<?php echo $beneficiarydtls->branchnam; ?>','hr_employee_salary_arrear_report','Arrear_Assignment','<?php echo $beneficiarydtls->benecode; ?>','<?php echo $beneficiarydtls->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                        <?php } else { ?>
                           <a class="btn btn-primary my-1" onclick="offlinesubmit('<?php echo $reqid; ?>','hr_employee_salary_report','<?php echo $reqfor; ?>','<?php echo $mode; ?>');"><?php echo $paybutton; ?></a>
                        <?php }
                     } else if ((!empty($resultdetails->supplier_name)) && $beneficiarydtls->account_no != '') { ?>
                        <?php if ($reqid == '17290' || $reqid == '17291' || $reqid == '17279') { ?>
                           <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $resultdetails->supplier_name; ?>','<?php echo $resultdetails->ttl_trns_amt; ?>','<?php echo $beneficiarydtls->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneficiarydtls->banknm; ?>','<?php echo $beneficiarydtls->branchnam; ?>','fin_all_pay_request','finance','<?php echo $beneficiarydtls->benecode; ?>','<?php echo $beneficiarydtls->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                        <?php } else { ?>
                           <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $resultdetails->supplier_name; ?>','<?php echo $resultdetails->final_req_amt; ?>','<?php echo $beneficiarydtls->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneficiarydtls->banknm; ?>','<?php echo $beneficiarydtls->branchnam; ?>','fin_all_pay_request','finance','<?php echo $beneficiarydtls->benecode; ?>','<?php echo $beneficiarydtls->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                        <?php } ?>
                     <?php } else if ((!empty($resultdetails->vendor_name)) && $beneficiarydtls->account_no != '') { ?>
                        <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $resultdetails->vendor_name; ?>','<?php echo $resultdetails->payreq_amt; ?>','<?php echo $beneficiarydtls->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneficiarydtls->banknm; ?>','<?php echo $beneficiarydtls->branchnam; ?>','fin_all_pay_request','finance','<?php echo $beneficiarydtls->benecode; ?>','<?php echo $beneficiarydtls->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                     <?php } else if ((!empty($resultdetails->transport_name)) && $beneficiarydtls->account_no != '') { ?>
                        <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $resultdetails->transport_name; ?>','<?php echo $resultdetails->rqst_amnt; ?>','<?php echo $beneficiarydtls->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneficiarydtls->banknm; ?>','<?php echo $beneficiarydtls->branchnam; ?>','fin_all_pay_request','finance','<?php echo $beneficiarydtls->benecode; ?>','<?php echo $beneficiarydtls->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                     <?php } else if ((!empty($name)) && $beneficiarydtls->account_no != '') { ?>
                        <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $name; ?>','<?php echo $resultdetails->reqst_amt; ?>','<?php echo $beneficiarydtls->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneficiarydtls->banknm; ?>','<?php echo $beneficiarydtls->branchnam; ?>','fin_all_pay_request','finance','<?php echo $beneficiarydtls->benecode; ?>','<?php echo $beneficiarydtls->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                     <?php } else if ((!empty($ownerdet->companynm)) && $beneficiarydtls->account_no != '') { ?>
                        <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $ownerdet->companynm; ?>','<?php echo $resultdetails->particularrate; ?>','<?php echo $beneficiarydtls->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneficiarydtls->banknm; ?>','<?php echo $beneficiarydtls->branchnam; ?>','fin_payment_request_rent_details','rent','<?php echo $beneficiarydtls->benecode; ?>','<?php echo $beneficiarydtls->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                     <?php } else if ((!empty($operatorname)) && $beneficiarydtls->account_no != '') { ?>

                        <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $operatorname; ?>','<?php echo $rqst_amount; ?>','<?php echo $beneficiarydtls->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneficiarydtls->banknm; ?>','<?php echo $beneficiarydtls->branchnam; ?>','prj_optr_payrqst','operator','<?php echo $beneficiarydtls->benecode; ?>','<?php echo $beneficiarydtls->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>

                     <?php } else { ?>
                        <?php if ($mode == 'online') { ?>
                           <a class="btn btn-primary" data-toggle="modal" data-target="#paymentalertmodal" onclick="alertfunction()">Pay </a>
                        <?php } else if ($mode == 'offline') { ?>
                           <a class="btn btn-primary my-1" onclick="offlinesubmit('<?php echo $reqid; ?>','exp_payment_request','<?php echo $reqfor; ?>','<?php echo $mode; ?>');"><?php echo $paybutton; ?></a>
                        <?php } ?>
                     <?php } ?>
                  </div>
               <?php } else { ?>
                  <div class="text-center text-danger" style="font-weight:bold">
                     Please Add Benecode !!
                  </div>
               <?php }
            } else { ?>
               <div class="text-center text-danger" style="font-weight:bold">
                  Please Add Beneficiary Account Details !!
               </div>

            <?php } ?>
         </div>
         <!-- /.panel-body -->



      </div>
      <!-- /.panel -->
   </div>
</div>
<!-- Modal -->