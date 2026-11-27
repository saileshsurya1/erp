<?php
require_once('../../../config.php');
include('payfunction.php');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// print_r($_REQUEST);
$reqid = $_POST['reqid'];
$reqfor = $_POST['reqfor'];
$mode = $_POST['mode'];
if ($mode == 'online') {
   $paybutton = "Click For payment";
} elseif ($mode == 'offline') {
   $paybutton = "Manual Confirmation";
}
if ($reqfor == "Salary_Advance") {

   $sqlquery = "SELECT x.id, x.emp_srvc_reg_id, x.early_sal_req_id, x.fullname_id,x.org_id, x.prj_id, x.subj_id,x.salary, x.esal_amount,x.created_on,x.appr_status,hm.esalapproved_amount,hm.esadv_id,emp.fullname FROM `hr_earlysalary_request` x,hr_earlysalary_emi_details hm,mstr_emp emp WHERE x.appr_status = 1 and x.payment_status=0 AND x.banking_status='0' and x.`early_sal_req_id`=hm.`early_sal_req_id`and x.id='$reqid' AND x.`fullname_id`=emp.`id`";

   $querydetails = mysqli_query($con, $sqlquery);
   $resultdetails = mysqli_fetch_object($querydetails);
   $org_qry = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE id = '$resultdetails->org_id'");
   $orgid=$resultdetails->org_id;
   $resultOrg = mysqli_fetch_object($org_qry);
   $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'mstr_emp'");
   $subtypeids = [];
   while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
      $subtypeids[] = $fetchddd->id;
   }
   $subtypes = implode(',', $subtypeids);
   // echo"SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`subtype`,x.`benecode`
   //                  FROM `fin_beneficiary_accuntdtls` x 
   //                  WHERE x.`subtype` IN ($subtypes) 
   //                  AND `beneficiary_nm` = '" . $resultdetails->fullname_id . "' 
   //                  AND x.`primry_ac_stus` = '1' 
   //                  AND x.`apvl_status` = '1'";
   $beneficiarydetails = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`subtype`,x.`benecode`
                    FROM `fin_beneficiary_accuntdtls` x 
                    WHERE x.`subtype` IN ($subtypes) 
                    AND `beneficiary_nm` = '" . $resultdetails->fullname_id . "' 
                    AND x.`primry_ac_stus` = '1' 
                    AND x.`apvl_status` = '1'");
   $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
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
            <?php if ($reqfor == "Salary_Advance") {
               $org_id = $resultOrg->id; ?>
               <div class="form-row">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Request Number: </label>
                        <td>
                           <?= $resultdetails->esadv_id; ?>
                           <span style="color:red;">(<?= $resultdetails->early_sal_req_id; ?>)</span>
                        </td>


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
                        <label>Request To: </label>
                        <?php
                        $emp_id = getDtls($con, 'id', 'mstr_emp', 'id', $resultdetails->fullname_id);
                        echo $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $emp_id);
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                     <div class="form-group">
                        <label>Total Amount: </label>
                        <?php echo $resultdetails->esalapproved_amount; ?>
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
                           if ($reqfor == "Salary_Advance") {
                              echo $resultdetails->fullname;
                           }

                           ?>

                        </td>
                        <td>
                           <?php
                           if (mysqli_num_rows($beneficiarydetails) > 0) {
                              $account_no = $beneficiarydtls->account_no ? $beneficiarydtls->account_no : '';
                              if ($beneficiarydtls->accunt_type == 'Domestic') {
                                 $ifsc = $beneficiarydtls->domtic_ifsc;
                              } else if ($beneficiarydtls->accunt_type == 'International') {
                                 $ifsc = $beneficiarydtls->swift_code;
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
                           echo $beneficiarydtls->account_no ? $beneficiarydtls->account_no : 'Not Available';
                           ;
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
                              $ifsc = $beneficiarydtls->domtic_ifsc;
                           } else if ($beneficiarydtls->accunt_type == 'International') {
                              $ifsc = $beneficiarydtls->swift_code;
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
            if (($beneisexist > 0)) {
               if ($beneficiarydtls->benecode != '') { ?>
                  <!-- Beneficiary Details END -->
                  <div class="text-center">
                     <?php if ($reqfor == 'Salary_Advance' && $beneficiarydtls->account_no != '') { ?>
                       
                                                   <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $resultdetails->fullname; ?>','<?php echo $resultdetails->esadv_id; ?>','<?php echo $resultdetails->esalapproved_amount; ?>','<?php echo $beneficiarydtls->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneficiarydtls->banknm; ?>','<?php echo $beneficiarydtls->branchnam; ?>','hr_earlysalary_request','salary_advance','<?php echo $beneficiarydtls->benecode; ?>','<?php echo $orgid; ?>')"><?php echo $paybutton; ?></a>
                        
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