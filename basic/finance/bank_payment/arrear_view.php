<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../new_header.php');
include('payfunction.php');
global $con;
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<?php
$id = $_GET['id']; ?>
<title>View Details: Suryam Group</title>
<style>
   .table-responsive {
      overflow: scroll;
      height: max-content;
   }

   .table-responsive th {
      position: sticky;
      top: 0;
      white-space: nowrap;
   }

   thead tr th {
      background-color: #a2fc8b;
      padding: 10px 40px;
      z-index: 10;
   }

   .table-responsive td,
   .table-responsive th {
      white-space: nowrap;
   }

   .table-responsive tfoot td {
      position: sticky;
      bottom: 0;
      white-space: nowrap;
      background: #d43f3a;
      font-weight: 600;
      color: #fff;
   }

   td.highlighted {
      color: blue;
      font-weight: 800;
   }
</style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3">View Details</h4>
            <div class="list_icon text-right mb-2">
               <a onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
            </div>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <!-- Body Starts Here -->
            <legend>
               <?php
               $hrdetails = mysqli_query($con, "SELECT `org_nm`,`loc_id` FROM `hr_employee_salary_arrear_processing` WHERE `id` = '" . $id . "' AND `f_appr`= '3' AND `status`='1'");
               $fetchhr = mysqli_fetch_object($hrdetails);
               $orgname = getDtls($con, 'organisation', 'prj_organisation', 'id', $fetchhr->org_nm);
               $locationname = getDtls($con, 'lname', 'hr_location', 'id', $fetchhr->loc_id);
               ?>
               <h5><b> Employee Arrear Salary Info:-</b>
                  <span><b> Organization Name:- <?php echo $orgname; ?></b></span>
                  <span><b> Location:- <?php echo strtoupper($locationname); ?></b></span>
               </h5>
            </legend>
            <div class="panel panel-default">
               <!-- /.panel-heading -->
               <div class="panel-body" style="padding:0;">
                  <div class="table-responsive">
                     <table class="table table-striped table-bordered table-hover">
                        <thead>
                           <tr class="stickones" style="background-color:#a2fc8b;">
                              <th scope="col">Sl. No</th>
                              <th scope="col">REQ. ID</th>
                              <th scope="col">EMPLOYEE NAME</th>
                              <th scope="col">EMP ID</th>
                              <th scope="col">ORGANISATION</th>
                              <th scope="col">LOCATION</th>
                              <th scope="col">DEPARTMENT</th>
                              <th scope="col">ARR. PAY DAYS</th>
                              <th scope="col">ARR. CTC PAY</th>
                              <th scope="col">NET ARR. PAY</th>
                              <th scope="col">Beneficiary Account</th>
                              <th scope="col">Beneficiary Name</th>
                              <th scope="col">Ifsc Code</th>
                              <th scope="col">Beneficiary Sub Type</th>
                              <th scope="col">Operation</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                           $viewquery = mysqli_query($con, "SELECT * FROM `hr_employee_salary_arrear_report` WHERE `unique_id` = '$id' AND payment_status = '0'");
                           $i = 1;
                           while ($fetchview = mysqli_fetch_object($viewquery)) {
                              if ($fetchview->arrear_day == '0.00') {
                                 $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'mstr_emp'");
                                 $subtypeids = [];
                                 while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
                                    $subtypeids[] = $fetchddd->id;
                                 }
                                 $subtypes = implode(',', $subtypeids);
                                 $beneficiarydetails = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`subtype`,x.`benecode`
                                                   FROM `fin_beneficiary_accuntdtls` x 
                                                   WHERE x.`subtype` IN ($subtypes) 
                                                   AND `beneficiary_nm` = '" . $fetchview->emp_id . "' 
                                                   AND x.`primry_ac_stus` = '1' 
                                                   AND x.`apvl_status` = '1'");
                                 $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
                                 if ($beneficiarydtls->accunt_type == 'Domestic') {
                                    $ifsc =  $beneficiarydtls->domtic_ifsc;
                                 } else if ($beneficiarydtls->accunt_type == 'International') {
                                    $ifsc =  $beneficiarydtls->swift_code;
                                 } else {
                                    $ifsc = 'not available';
                                 }
                                 $fin_grouping_subtype = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $beneficiarydtls->subtype);
                           ?>
                                 <tr><?php } else { ?>
                                 <tr style="cursor: pointer;">
                                 <?php } ?>
                                 <td><?php echo $i; ?></td>
                                 <td>
                                    <?php
                                    if (isset($fetchview->req_id)) {

                                       echo $fetchview->req_id;
                                    } ?>
                                 </td>
                                 <td>
                                    <?php
                                    if (isset($fetchview->emp_id)) {
                                       $query5 = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetchview->emp_id'");
                                       $exp5 = mysqli_fetch_object($query5);
                                       echo $exp5->fullname;
                                    } ?>
                                 </td>
                                 <td>
                                    <?php
                                    if (isset($fetchview->employ_id)) {
                                       echo $fetchview->employ_id;
                                    } ?>
                                 </td>
                                 <td>
                                    <?php
                                    $org = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetchview->org_nm'");
                                    $ftorg = mysqli_fetch_object($org);
                                    echo $ftorg->organisation;
                                    ?>
                                 </td>
                                 <td>
                                    <?php $dept = mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$fetchview->location_id'");
                                    $ftdept = mysqli_fetch_object($dept);
                                    echo $ftdept->lname;
                                    ?>
                                 </td>
                                 <td>
                                    <?php $dept = mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$fetchview->department_id'");
                                    $ftdept = mysqli_fetch_object($dept);
                                    echo $ftdept->dept_name;
                                    ?>
                                 </td>
                                 <td align="right"><?php echo $fetchview->arrear_day; ?></td>
                                 <td align="right"><?php echo $fetchview->arrear_ctc_pay; ?></td>
                                 <td align="right"><?php echo $fetchview->net_pay; ?></td>
                                 <td align="right" class="highlighted">
                                    <?php
                                    $subtypedetailst = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'mstr_emp'");
                                    $subtypeidst = [];
                                    while ($fetchdddt = mysqli_fetch_object($subtypedetailst)) {
                                       $subtypeidst[] = $fetchdddt->id;
                                    }
                                    $subtypest = implode(',', $subtypeidst);
                                    $beneficiarydetailst = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`subtype`,x.`benecode`
                                 FROM `fin_beneficiary_accuntdtls` x 
                                 WHERE x.`subtype` IN ($subtypest) 
                                 AND `beneficiary_nm` = '" . $fetchview->emp_id . "' 
                                 AND x.`primry_ac_stus` = '1' 
                                 AND x.`apvl_status` = '1'");
                                    $beneficiarydtls1 = mysqli_fetch_object($beneficiarydetailst);
                                    echo $beneficiarydtls1->account_no ? $beneficiarydtls1->account_no : 'Not Available';
                                    ?>
                                 </td>
                                 <td align="right" class="highlighted">
                                    <?php echo $beneficiarydtls1->banknm ? $beneficiarydtls1->banknm : 'Not Available';
                                    ?>
                                 </td>
                                 <td align="center" class="highlighted">
                                    <?php
                                    if ($beneficiarydtls1->accunt_type == 'Domestic') {
                                       $ifsc =  $beneficiarydtls1->domtic_ifsc;
                                    } else if ($beneficiarydtls1->accunt_type == 'International') {
                                       $ifsc =  $beneficiarydtls1->swift_code;
                                    } else {
                                       $ifsc = 'Not Available';
                                    }
                                    echo $ifsc; ?>
                                 </td>
                                 <td align="center" class="highlighted">
                                    <?php
                                    $fin_grouping_subtype = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $beneficiarydtls1->subtype);
                                    echo $fin_grouping_subtype ? $fin_grouping_subtype : 'Not Available'; ?>
                                 </td>
                                 <td>
                                    <?php
                                    $details1 = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $fetchview->req_id . "'");
                                    $details2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $fetchview->req_id . "'");
                                    if (mysqli_num_rows($details1) > 0 && mysqli_num_rows($details2) > 0) { ?>
                                       <span style="color:Red; font-size:12px">Manual Assignment Done</span>
                                       <?php
                                    } else {
                                       if ($fetchview->payment_status != '2' && ($sessionid == '520' || $sessionid == '87' || $sessionid == '20')) { ?>
                                          <a class="btn btn-primary mr-1"
                                             data-toggle="modal"
                                             data-target="#payment_request_details"
                                             onclick="paymentDetailsfunction('<?php echo $fetchview->id; ?>','Arrear_Assignment','online','','<?php echo $fetchview->req_id; ?>')"
                                             style="cursor:pointer; font-size:12px;">
                                             Pay Now
                                          </a>
                                    <?php }
                                    } ?>

                                 </tr>
                              <?php
                              $i++;
                           } ?>
                        </tbody>
                     </table>
                  </div>
               </div>
               <!-- /.panel-body -->
            </div>
         </div>
      </div>
   </section>
</div>
<!-- payment related modal -->
<div class="modal fade" id="payment_request_details" tabindex="-1" role="dialog">
   <div class="modal-dialog" style="width: 50%;"> <!-- Set the width as per your requirement -->
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h4 class="modal-title">Payment Details</h4>
         </div>
         <div class="modal-body payment_details_body">
            <div class="loader">
               Please wait, Your request is processing.....
            </div>
         </div>
      </div>
      <!-- /.modal-content -->
   </div>
</div>
<div class="modal fade" id="paymentopenmodal" tabindex="-1" role="dialog">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h4 class="modal-title">Payment Details</h4>
         </div>
         <div class="modal-body paymentmodal-body">
            <div class="loader">
               Your request is processing.....please wait
            </div>
         </div>
         <div class="modal-footer">
            <!-- <button type="button" class="btn btn-default" data-dismiss="modal">x</button> -->
         </div>
      </div>
      <!-- /.modal-content -->
   </div>
   <!-- /.modal-dialog -->
</div>
<!-- confirmation modal -->
<div class="modal fade" id="confirmationModal" role="dialog">
   <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
         <div class="bg-info modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title text-center">Confirmation</h4>
         </div>
         <div class="modal-body confirmationModal-body">
            <div class="loader">
               Your request is processing.....please wait
            </div>
         </div>
      </div>
   </div>
</div>
<?php require_once('../../new_footer.php');
include('payment_ajax.php'); ?>