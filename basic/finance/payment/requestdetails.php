<?php
require_once('../../config.php');
include('payfunction.php');
$reqid = $_POST['reqid'];
$reqfor = $_POST['reqfor'];
$mode = $_POST['mode'];
if($mode == 'online'){ 
  $paybutton = "Pay Now";
}elseif($mode == 'offline'){
  $paybutton = "Manual Confirmation";
}
if ($reqfor == "finance") {
  /*$sqlquery = "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='".$reqid."'";
  $querydetails = mysqli_query($con,$sqlquery);
  $resultdetails = mysqli_fetch_object($querydetails);*/
}elseif($reqfor == "Expense"){
  $sqlquery = "SELECT x.`id`,x.`req_by`,x.`req_no`,x.`req_for`,x.`purpose`,x.`is_approve_show`,x.`total_amount`,x.`created_on` FROM `exp_payment_request` x where  x.`status`='1' AND x.`is_approve_show` = '3' AND x.`payment_status` !='1' AND x.`id` ='".$reqid."'";
  $querydetails = mysqli_query($con,$sqlquery);
  $resultdetails = mysqli_fetch_object($querydetails);
  $beneficiarydetails = mysqli_query($con,"SELECT x.`subtype`,x.`beneficiary_nm`,x.`account_no`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`swift_code`,x.`primry_ac_stus`,x.`apvl_status` FROM `fin_beneficiary_accuntdtls` x WHERE x.`beneficiary_nm`='".$resultdetails->req_for."' AND x.`primry_ac_stus` = '1' AND x.`apvl_status`='1' ");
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
                 <fieldset>
                    <legend>
                       <h5><b style="color: #2bc59b; margin-left: 20px;"><?php echo $reqfor;?> Payment Request Details</b></h5>
                    </legend>
                    <?php if ($reqfor == "Supplier") {?>
                        <div class="form-row">
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                              <div class="form-group">
                                 <label>Supplier Name: </label>
                                 <?php echo $resultdetails->supplier_name; ?>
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
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Message: </label>
                                 <?php echo $resultdetails->reqmsg; ?>
                              </div>
                           </div>
                        </div>
                    <?php }else if ($reqfor == "Expense") {?>
                      <div class="form-row">
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                              <div class="form-group">
                                 <label>Request Number: </label>
                                 <?php echo $resultdetails->req_no; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                              <div class="form-group">
                                 <label>Request By: </label>
                                 <?php 
                                  $emp_id = getDtls($con,'id','mstr_emp','id',$resultdetails->req_by);
                                  echo $emp_fullname = getDtls($con,'fullname','mstr_emp','id',$emp_id);
                                 ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                              <div class="form-group">
                                 <label>Request For: </label>
                                 <?php 
                                  $emp_id = getDtls($con,'id','mstr_emp','id',$resultdetails->req_for);
                                  echo $emp_fullname = getDtls($con,'fullname','mstr_emp','id',$emp_id);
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
                    <?php }?>
                     </fieldset>
                     <div class="clearfix"></div>
                      <legend>
                           <h5><b style="color: #2bc59b; margin-left: 20px;">Beneficiary Details</b></h5>
                        </legend>
                      <?php if ($reqfor == "Expense") {?>
                     <div class="table-responsive">
                        <table class="table table-bordered">
                           <thead>
                              <tr>
                                 <th>Beneficiary Name</th>
                                 <th>Sub Type</th>
                                 <th>Account Type</th>
                                 <th>Account Number</th>
                                 <th>Bank Name</th>
                                 <th>IFSC/SWIFT Code</th>
                                 <th>Branch Name</th>
                              </tr>
                           </thead>
                           <tbody>
                              <tr>
                              <td> 
                                <?php
                                  $emp_fullname = getDtls($con,'fullname','mstr_emp','id',$beneficiarydtls->beneficiary_nm);
                                  echo  $emp_fullname ? $emp_fullname:'';
                               ?></td>
                                <td>
                                <?php
                                  echo $fin_grouping_subtype = getDtls($con,'subtypenm','fin_grouping_subtype','id',$beneficiarydtls->subtype);
                               ?>
                               </td>
                               <td>
                                <?php
                                  echo $beneficiarydtls->accunt_type;
                               ?>
                              </td>
                               <td>
                               <?php
                                  echo $beneficiarydtls->account_no;
                               ?>
                               </td>
                               <td>
                                <?php
                                  echo $beneficiarydtls->banknm;
                               ?>
                               </td>
                               <td>
                                <?php 
                                if($beneficiarydtls->accunt_type == 'Domestic'){
                                 $ifsc =  $beneficiarydtls->domtic_ifsc;
                                }else if($beneficiarydtls->accunt_type == 'International'){
                                  $ifsc =  $beneficiarydtls->swift_code;
                                }
                                echo  $ifsc;
                                ?>
                               </td>
                               <td>
                                <?php
                                  echo $beneficiarydtls->branchnam;
                               ?>
                               </td>
                              </tr>
                           </tbody>
                        </table>
                     </div>
                   <?php }else{?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                           <thead>
                              <tr>
                                 <th>Beneficiary Name</th>
                                 <th>Sub Type</th>
                                 <th>Account Type</th>
                                 <th>Account Number</th>
                                 <th>Bank Name</th>
                                 <th>IFSC/SWIFT Code</th>
                                 <th>Branch Name</th>
                              </tr>
                           </thead>
                           <?php
                                 $x = $resultdetails->beneficiary_details;
                                 $json = unserialize($x);
                              ?>
                           <tbody>
                              <tr>
                              <td><?php

                              echo $resultdetails->supplier_name;
                               ?></td>

                               <td>
                               <?php
                                 $sqlr = mysqli_query($con,"SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id`='1'");
                                 $reser = mysqli_fetch_object($sqlr);
                                 echo $reser->subtypenm;?>
                               </td>
                               <td><?php
                               echo $json['acc_type'] ? $json['acc_type'] : 'NOT AVAILABLE';
                               ?>
                              </td>
                               <td>
                               <?php echo
                               $json['acc_number'] ? $json['acc_number'] : 'NOT AVAILABLE';
                              ?>
                               </td>
                               <td><?php echo
                                $json['bnk_name'] ? $json['bnk_name'] : 'NOT AVAILABLE';
                               ?></td>
                               <td><?php echo
                               $json['bnk_ifsc'] ? $json['bnk_ifsc'] : 'NOT AVAILABLE';
                               ?></td>
                               <td><?php echo
                               $json['bnk_brnc'] ? $json['bnk_brnc'] : 'NOT AVAILABLE';
                               ?></td>
                              </tr>
                           </tbody>
                        </table>
                     </div>
                   <?php }?>
                     <!-- Beneficiary Details END -->
             </div>
             <!-- /.panel-body -->
             <div class="text-center">
            <?php if($reqfor == 'Expense' && $beneficiarydtls->account_no !=''){
               if($mode == 'online'){?>
                <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $emp_fullname;?>','<?php echo $resultdetails->total_amount;?>','<?php echo $beneficiarydtls->account_no;?>','<?php echo $ifsc;?>','<?php echo $beneficiarydtls->banknm;?>','<?php echo $beneficiarydtls->branchnam;?>','exp_payment_request','expense')"><?php echo $paybutton; ?></a>
              <?php }else{?>
                <a class="btn btn-primary my-1" onclick="offlinesubmit('<?php echo $reqid; ?>','exp_payment_request','<?php echo $reqfor; ?>','<?php echo $mode; ?>');"><?php echo $paybutton; ?></a>
              <?php }?>
            <?php }else if((!empty($resultdetails->supplier_name)) && (!empty($json['acc_number'])) && (!empty($json['bnk_ifsc'])) && $resultdetails->ttl_reqamt > 0){?>
             <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $resultdetails->supplier_name;?>','<?php echo $resultdetails->ttl_reqamt;?>','<?php echo $json['acc_number'];?>','<?php echo $json['bnk_ifsc'];?>','<?php echo $json['bnk_name'];?>','<?php echo $json['bnk_brnc'];?>','fin_all_pay_request','finance')"><?php echo $paybutton; ?></a>
             <?php } else { ?>
                <?php if($mode == 'online'){?>
                  <a class="btn btn-primary" data-toggle="modal" data-target="#paymentalertmodal"  onclick="alertfunction()" >Pay </a>
                <?php }else if($mode == 'offline'){?>
                  <a class="btn btn-primary my-1" onclick="offlinesubmit('<?php echo $reqid; ?>','exp_payment_request','<?php echo $reqfor; ?>','<?php echo $mode; ?>');"><?php echo $paybutton; ?></a>
                <?php }?>
              <?php } ?>
            </div>
         </div>
         <!-- /.panel -->
      </div>
  </div>
  <!-- Modal -->


