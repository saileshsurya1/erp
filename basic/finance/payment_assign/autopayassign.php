<?php 
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php' ?>
<?php
$empid = $_SESSION['ERP_SESS_ID'];
$peid = $_GET['peid'];
$bnkimprt_id = $_GET['bimpid'];
$acc_id = $_GET['accid'];
$message = '';
if(isset($_POST['payasgn']) || $_POST['payasgn'] == 'ASSIGN')
{ 
   $msg = '1';
   $created_on = date('Y-m-d H:i:s');
   $trnscto = mysqli_real_escape_string($con, $_POST['trnscto']);
   $updpeqr = "UPDATE fin_payment_entry SET pay_approval_stat='$msg',frst_apprv='$empid',frst_apprv_date='$created_on' WHERE id='$peid' AND bnkimprt_id='$bnkimprt_id'";
   if(mysqli_query($con, $updpeqr))
   {
      if($trnscto == "Collection")
      {
         $prj_name = mysqli_real_escape_string($con, $_POST['prj_name']);
         $sbprjctnm = mysqli_real_escape_string($con, $_POST['sbprjctnm']);
         $remark = mysqli_real_escape_string($con, $_POST['remark']);
         $updateCollectionentry = mysqli_query($con, "UPDATE fin_payment_entry_collection SET prj_name='$prj_name',sprj_name='$sbprjctnm',remarks='$remark' WHERE payent_id='$peid'");
      }
      else if($trnscto == "Asset Finance")
      {
         $prj_name = mysqli_real_escape_string($con, $_POST['prj_name']);
         $sbprjctnm = mysqli_real_escape_string($con, $_POST['sbprjctnm']);
         $updatefiquery = mysqli_query($con, "UPDATE `fin_payment_entry_asset_fin` SET prj_id ='$prj_name',sprj_id = '$sbprjctnm' WHERE payent_id='$peid'");
      }
      else if ($trnscto == "Cheque")   // added shiva 
         { // If Transaction Type is 'Cheque'
           
            $chqmessage = mysqli_real_escape_string($con, $_POST['chqmessage']);
            $prj_id = mysqli_real_escape_string($con, $_POST['project']); 
            $subprj_id = mysqli_real_escape_string($con, $_POST['subproject']);
            $updatefiquery = mysqli_query($con, "UPDATE `fin_payment_entry_chq` SET prj_id ='$prj_id',subprj_id = '$subprj_id' , chqmessage= '$chqmessage' WHERE payent_id='$peid'");
            if($updatefiquery)
            {
               echo "<script>alert('Cheque payment assign details  Updated Successfully')</script>";
            }
         }  
      else if($trnscto == "Arrear_Assignment")
      {
            $pay_request_id = mysqli_real_escape_string($con, $_POST['py_req_id']);
            $org_id = mysqli_real_escape_string($con, $_POST['org_id']);
            $org_name = mysqli_real_escape_string($con, $_POST['org_name']);
            $emplyee_name = mysqli_real_escape_string($con, $_POST['emplyee_name']);
            $emp_id = mysqli_real_escape_string($con, $_POST['emp_id']);
            $reqst_no = mysqli_real_escape_string($con, $_POST['reqst_no']);
            $emp_code = mysqli_real_escape_string($con, $_POST['emp_code']);
            $dept_nm = mysqli_real_escape_string($con, $_POST['dept_nm']);
            $dept_id = mysqli_real_escape_string($con, $_POST['dept_id']);
            $fromDate = mysqli_real_escape_string($con, $_POST['fromDate']);
            $toDate = mysqli_real_escape_string($con, $_POST['toDate']);
            $arr_apy_days = mysqli_real_escape_string($con, $_POST['arr_apy_days']);
            $arr_ctc_pay = mysqli_real_escape_string($con, $_POST['arr_ctc_pay']);
            $net_arr_pay = mysqli_real_escape_string($con, $_POST['net_arr_pay']);
            $arrmessage = mysqli_real_escape_string($con, $_POST['arrmessage']);
            $other_charges_id = mysqli_real_escape_string($con, $_POST['other_reason']);
            $other_charge_amt = mysqli_real_escape_string($con, $_POST['other_amt']);
            $created_on = date('Y-m-d H:i:s');
            $other_charges_id = !empty($other_charges_id) ? $other_charges_id : '0';  
            $other_charge_amt = !empty($other_charge_amt) ? $other_charge_amt : '0';    
            $arrear_chrages = mysqli_query($con, "INSERT INTO `fin_payment_entry_arrear` (`payent_id`, `pay_rqst_id`, `org_id`, `org_name`, `emp_id`, `emplyee_name`, `reqst_no`, `emp_code`, `dept_nm`, `dept_id`, `fromDate`, `toDate`,`arr_apy_days`, `arr_ctc_pay`, `net_arr_pay`,`other_charges_id`,`other_charge_amt`, `arrmessage`, `payment_status`,`created_on`) VALUES ('$peid', '$pay_request_id', '$org_id', '$org_name', '$emp_id', '$emplyee_name', '$reqst_no', '$emp_code', '$dept_nm', '$dept_id','$fromDate', '$toDate', '$arr_apy_days', '$arr_ctc_pay', '$net_arr_pay', '$other_charges_id', '$other_charge_amt', '$arrmessage','0','$created_on')");
      }
      else if($trnscto == "Bonus")
      {
           //print_r($_FILES);exit;
            if($_FILES['atach_img']['name'] !='' && !empty($_FILES['atach_img']['name'])){

               $bnkfile = pathinfo($_FILES['atach_img']['name'], PATHINFO_FILENAME); // Returns Filename without extention
               $bnkext = pathinfo($_FILES['atach_img']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
               $atach_img = $bnkfile.'_'.time().'.'.$bnkext;
               move_uploaded_file($_FILES["atach_img"]["tmp_name"], 'bonus_pay_assign/bonus_img/'.$atach_img);
            }  else{
               $atach_img="";
            }
            
            $prjId            = mysqli_real_escape_string($con, $_POST['prjId']);
            $subprjId         = mysqli_real_escape_string($con, $_POST['subprjId']);
            $other_charges_id = mysqli_real_escape_string($con, $_POST['other_charges_id']);
            $other_charges_id = mysqli_real_escape_string($con, $_POST['other_charges_id']);
            $preqnum = mysqli_real_escape_string($con, $_POST['preqnum']);
            $other_amt = (float)$_POST['other_amt'];
            $bns_amt   = (float)$_POST['bns_amt'];
            $total_amt = $bns_amt + $other_amt;
            $sp_remarks = mysqli_real_escape_string($con, $_POST['sp_remarks']);
            
           
            $sql_update_pc = "UPDATE `fin_payment_entry_bonus` SET `prjId`='$prjId',`subprjId`='$subprjId', `req_amount`='$bns_amt',`other_charges_id`='$other_charges_id',`other_charge_amt`='$other_amt', `totl_bonus_paid_amount`='$total_amt', `sp_remarks`='$sp_remarks', `atach_img`='$atach_img' ,`request_by`='$empid',`request_date`='$created_on',`status`='1',`type`='1' WHERE `payent_id` = '$peid' AND `bonus_req_id`='$preqnum'"; 
           
            if(mysqli_query($con, $sql_update_pc)) {
                        
            } else {
                // ERROR ALERT
                echo "<script>alert('SQL Error: " . mysqli_error($con) . "');</script>";
            }
      }
      else if($trnscto == "Patty_Cash")
        {
            // 1. Handle Attachment
            $attachment_path = ''; 
            if (!empty($_FILES['attachment']['name'])) {
                $upload_dir = "pattycash_pay_assign/uploads/";
                if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
                $file_name = "PC_" . time() . "_" . rand(1000, 9999) . "." . pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION);
                if (move_uploaded_file($_FILES['attachment']['tmp_name'], $upload_dir . $file_name)) {
                        $attachment_path = $file_name;
                }
            }
        
            // 2. Prepare Data
            $other_charges_id = mysqli_real_escape_string($con, $_POST['other_charges_reason']);
            $other_charge_amt = (float)$_POST['other_charges_amount'];
            $base_amt = (float)$_POST['req_amount'];
            $total_amt = $base_amt + $other_charge_amt;
            $remark = mysqli_real_escape_string($con, $_POST['patty_remark']);
        
            // 3. The Update Query
            $sql_update_pc = "UPDATE `fin_payment_entry_patty_cash` SET 
                                `other_charges_id` = '$other_charges_id', 
                                `other_charge_amt` = '$other_charge_amt', 
                                `total_requested_amount` = '$total_amt', 
                                `remark` = '$remark', 
                                `attachment` = '$attachment_path',
                                `created_by` = '$empid',
                                `created_on` = '$created_on' ,`type`='1'
                            WHERE `parent_id` = '$peid'";
        
            if(mysqli_query($con, $sql_update_pc)) {
                        
            } else {
                // ERROR ALERT
                echo "<script>alert('SQL Error: " . mysqli_error($con) . "');</script>";
            }
        }
        else if ($trnscto == "Bill_Discounting") 
        {
            mysqli_begin_transaction($con); 
            try {
        
                $reqno        = mysqli_real_escape_string($con, $_POST['reqno']);
                $pay_rqst_id  = mysqli_real_escape_string($con, $_POST['pay_rqst_id']);
                $organisation = mysqli_real_escape_string($con, $_POST['organ']);
                $trader       = mysqli_real_escape_string($con, $_POST['financer']);
                $prj_id       = mysqli_real_escape_string($con, $_POST['project']);
                $subprj_id    = mysqli_real_escape_string($con, $_POST['subprj']);
                $createBy     = mysqli_real_escape_string($con, $_POST['fullname']); //--it will come from fin_rxil_discounting table
                $create_dt    = date('Y-m-d H:i:s', strtotime($_POST['creaton']));  //--it will come from fin_rxil_discounting table
                $create_dt    = mysqli_real_escape_string($con, $create_dt); 
                
                $total_amount = mysqli_real_escape_string($con, $_POST['total_amount']);
                if($_POST['description'] !==''){
                    $message = mysqli_real_escape_string($con, $_POST['description']);
                }else{
                    $message = mysqli_real_escape_string($con, $_POST['cr_description']);
                }
                
                
                $created_by   = mysqli_real_escape_string($con, $_SESSION['ERP_SESS_ID']);
                $created_on   = date('Y-m-d H:i:s');
                
                //--When Payment request is present
                $details_query = mysqli_query($con, "UPDATE `fin_payment_entry_rxil` SET `pay_rqst_id`='$pay_rqst_id',`organ_id`='$organisation',`financer_id`='$trader',`prj_id`='$prj_id',`subprj_id`='$subprj_id',`amount`='$total_amount',`total_amount`='$total_amount',`message`='$message',`created_by`='$created_by',`created_on`='$created_on',`status`='1',`type`='2' WHERE `payent_id`='$peid' ");
        
                if (!$details_query) {
                    throw new Exception(mysqli_error($con));
                }
                
                
                mysqli_commit($con); 
        
                echo "<script>alert('Bill Discounting Payment details successfully inserted');</script>";
        
            } catch (Exception $e) {
        
                mysqli_rollback($con); 
        
                echo "<script>alert('Error: ".$e->getMessage()."');</script>";
            }
            
        }
        if($trnscto == "FNF")
      {
         $attachment_path = '';
         if (!empty($_FILES['fnf_attachment']['name'])) {
            $upload_dir = "fnf_pay_assign/uploads/";
            if (!is_dir($upload_dir)) {
                  mkdir($upload_dir, 0777, true);
            }

            $file_name = "FNF_" . time() . "_" . rand(1000, 9999) . "." .
                  pathinfo($_FILES['fnf_attachment']['name'], PATHINFO_EXTENSION);

            if (move_uploaded_file($_FILES['fnf_attachment']['tmp_name'], $upload_dir . $file_name)) {
                  $attachment_path = $file_name;
            }
         }

         $remark                  = mysqli_real_escape_string($con, $_POST['fnf_remark']);
         $other_charges_reason_id = isset($_POST['other_charges_reason']) ? mysqli_real_escape_string($con, $_POST['other_charges_reason']) : 0;
         $other_charge_amt        = isset($_POST['other_charges_amount']) ? (float)$_POST['other_charges_amount'] : 0;
         $base_amt                = (float)$_POST['final_amount'];   
         $total_amt               = $base_amt + $other_charge_amt;
         $sql_update_fnf          = "UPDATE `fin_payment_entry_fnf` SET `other_charges_reason_id` = '$other_charges_reason_id',`other_charge_amt` = '$other_charge_amt',`total_requested_amount` = '$total_amt',`remark` = '$remark'," . (!empty($attachment_path) ? "`attachment` = '$attachment_path'," : "") . "`created_by` = '$empid',`created_on` = '$created_on' WHERE `parent_id` = '$peid'";

         if(mysqli_query($con, $sql_update_fnf)) {
         } else {
            echo "<script>alert('SQL Error: " . mysqli_error($con) . "');</script>";
         }
      }
      
       //1-10-26 start
      if ($trnscto == "FD") {
         $prj_name = mysqli_real_escape_string($con, $_POST['prjctid']);
         $sbprjctnm = mysqli_real_escape_string($con, $_POST['sbprjctid']);
         //echo"UPDATE fin_payment_entry_fd SET prj_name='$prj_name',sprj_name='$sbprjctnm' WHERE payent_id='$peid'";die();
         
         $updateCollectionentry = mysqli_query($con, "UPDATE fin_payment_entry_fd SET prj_name='$prj_name',sprj_name='$sbprjctnm' WHERE payent_id='$peid'");
      }
      //1-10-26 end
      $updbankim = mysqli_query($con,"UPDATE fin_banking_imports SET is_pay_asgnd='1',is_pay_aprvd='1' WHERE id='$bnkimprt_id'");
      echo "<script>alert('Successfully updated')</script>";
      echo "<script>window.location.href='../bankassign/mngpayoverview.php?accid=$acc_id';</script>";
   }
   else
   {
      $message= "<div class='alert alert-danger'>Error occured: " . mysqli_error($con)."</div>";
   }
}
elseif(isset($_POST['payrej']))
{
   $msg = '3';
   $created_on = date('Y-m-d H:i:s');
   $updpeqr = "UPDATE fin_payment_entry SET pay_approval_stat='$msg',sec_apprv='$empid',sec_apprv_date='$created_on' WHERE id='$peid' AND bnkimprt_id='$bnkimprt_id'";
   if(mysqli_query($con, $updpeqr))
   {
      $updbankim = mysqli_query($con,"UPDATE fin_banking_imports SET is_pay_aprvd='3' WHERE id='$bnkimprt_id'");
      echo "<script>alert('Successfully updated')</script>";
      echo "<script>window.location.href='../bankassign/mngpayoverview.php?accid=$acc_id';</script>";
   }
   else
   {
      $message= "<div class='alert alert-danger'>Error occured: " . mysqli_error($con)."</div>";
   }
}
?>
<title><?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo "Auto Payment Assignment"; } else if (isset($_GET['bimpid'])) { echo "Manual payment Assignment"; } ?> : Suryam Group</title>
<?php
$sql1 = mysqli_query($con, "SELECT trnscto FROM fin_payment_entry WHERE bnkimprt_id='$bnkimprt_id' AND id='$peid'");
$row = mysqli_fetch_object($sql1);
?>
<div id="page-wrapper" style="margin-left: 0;">
   <div class="row" style="margin-top: -35px;">
      <div class="col-lg-12">
         <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo "Update Payment Assignment"; } else if(isset($_GET['bimpid'])) { echo "Payment Assignment"; } ?></h3>
      </div>
      <!-- /.col-lg-12 -->
   </div>
   <!-- /.row -->
   <div class="row" style="margin: 10px;">
      <!-- Body Starts Here -->
      <?php if(isset($message)) { echo "<i style=color:#33D15B;>".$message."</i>"; } ?>
      <form name="form" method="post" class="forms-sample" style="margin-left: 5px;" onsubmit="return validForm()" enctype="multipart/form-data">
         <legend>
            <h5 style="color: #008787;">Uploaded Payment Details</h5>
         </legend>
         <?php
            if (isset($_GET['bimpid'])) {
               $bimpid = $_GET['bimpid'];
               
               $dtlsqr = mysqli_query($con, "SELECT x.*,y.* FROM `fin_banking_imports` x, `fin_statement_preview` y  WHERE x.`preview_id`=y.`id` AND x.`id`='$bimpid' AND y.`status`='1'");
               $fthimps = mysqli_fetch_object($dtlsqr);
               if($row->trnscto == 'Supplier'){
                  $query = "SELECT request_for,pay_request_id,pr_num,organisation_id,payreq_amt FROM fin_all_pay_request WHERE pr_num = '$fthimps->pr_num'";
               }else if($row->trnscto == 'Arrear_Assignment'){
                   $query = "SELECT req_id as pr_num,unique_id as pay_request_id FROM hr_employee_salary_arrear_report WHERE req_id = '$fthimps->pr_num'";
               }else{
                  $query = "SELECT request_for,pay_request_id,pr_num,organisation_id,payreq_amt FROM fin_all_pay_request WHERE FIND_IN_SET('$fthimps->pr_num', REPLACE(pr_num, '#', ','))";
               }
               $result = mysqli_query($con, $query);
               $row1 = mysqli_fetch_object($result);
            }
            ?>
         <fieldset>
            <div class="row">
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="display: none;">
                  <div class="form-group">
                     <label for="stmnt_prvw">Statement Preview ID</label>
                     <input type="text" class="form-control" name="stmnt_prvw" id="stmnt_prvw" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->preview_id; } ?>" readonly>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="display: none;">
                  <div class="form-group">
                     <label for="bankacc_id">Bank Account ID</label>
                     <input type="text" class="form-control" name="bankacc_id" id="bankacc_id" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->bnkacc_id; } ?>" readonly>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="preqnum">Payment Request No.</label>
                     <input type="text" class="form-control" name="preqnum" id="preqnum" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->pr_num; } ?>" readonly>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="pay_orgnstn">Payment Under Organisation</label>
                     <select class="form-control" name="pay_orgnstn" id="pay_orgnstn" readonly>
                     <?php
                        if (isset($_GET['bimpid'])) {
                           $orgnid = $fthimps->orgnstn_id;
                           $orgqr = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` WHERE `id`='$orgnid'");
                           $fthorg = mysqli_fetch_object($orgqr);
                           echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
                        }
                        ?>
                     </select>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="pay_bnkacc">Payment Under Bank Account</label>
                     <select class="form-control" name="pay_bnkacc" id="pay_bnkacc" readonly>
                     <?php
                        if (isset($_GET['bimpid'])) {
                           $bnkaccid = $fthimps->bnkacc_id;
                           $bnkqr = mysqli_query($con, "SELECT id,accnm FROM `fin_bankaccount` WHERE `id`='$bnkaccid'");
                           $fthbacc = mysqli_fetch_object($bnkqr);
                           echo "<option value='".$fthbacc->id."'>".$fthbacc->accnm."</option>";
                        }
                        ?>
                     </select>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="trnsc_type">Payment Transaction Type</label>
                     <input type="text" class="form-control" name="trnsc_type" id="trnsc_type" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->transac_type; } ?>" readonly>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="trnscto">Transaction To/Type</label>
                     <select class="form-control" name="trnscto" id="trnscto" readonly>
                        <?php
                           if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
                             echo "<option value='".$row->trnscto."'>".$row->trnscto."</option>";
                           }
                           ?>
                     </select>
                  </div>
               </div>

               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="payee_nm">Payee Name</label>
                     <input type="text" class="form-control" name="payee_nm" id="payee_nm" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->payee_name; } ?>" readonly>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="bank_trans_date">Transaction date</label>
                     <input type="text" class="form-control" name="bank_trans_date" id="bank_trans_date" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->transac_dt; } ?>" readonly>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="bank_ref">Reference</label>
                     <input type="text" class="form-control" name="bank_ref" id="bank_ref" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->reference; } ?>" readonly>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="paidamt">Paid/Approved Amount</label>
                     <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control" name="paidamt" id="paidamt" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->transac_amt; } ?>" readonly>
                     </div>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="bank_desc">Description</label>
                     <textarea name="" class="form-control" name="bank_desc" id="bank_desc" readonly><?php if (isset($_GET['bimpid'])) { echo $fthimps->dscrptn; } ?></textarea>
                  </div>
               </div>
               <input type="hidden" class="form-control" name="payee_nm" id="request_num" value="<?php echo isset($_GET['bimpid'], $row1->pr_num) ? htmlspecialchars($row1->pr_num) : ''; ?>" readonly>
            </div>
            <div id="showPay">
            </div>

            <div class="row">
               <div class="col-lg-12">
                  <div class="form-group">
                      <!-- adde shiva  $row->trnscto == "Cheque"-->
                   <?php if($fthimps->is_pay_aprvd == '0') { ?>
                     <?php if($row->trnscto == 'Supplier' || $row->trnscto == 'Vendor' || $row->trnscto == 'Others' || $row->trnscto == 'Collection' || $row->trnscto == 'Rent' || $row->trnscto == 'Transporter' || $row->trnscto == 'Withdraw' || $row->trnscto == 'GST' || $row->trnscto == 'Operator' || $row->trnscto == 'Salary Processing' || $row->trnscto == 'Expense' || $row->trnscto == 'Asset Finance' || $row->trnscto == 'Bill_Discounting' || $row->trnscto == 'Arrear_Assignment' || $row->trnscto == "Bonus" || $row->trnscto == "Patty_Cash" || $row->trnscto == "FNF" || $row->trnscto == "Cheque" || $row->trnscto == "FD") { ?>
                     <div style="margin-top: 15px; margin-bottom: 30px; float: right;">
                        <input type="submit" name="payasgn" id="payasgn" value="ASSIGN" class="btn btn-success mr-2" onclick="return confirm('Are you sure you want to assign?')">
                        <input type="submit" name="payrej" id="payrej" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are you sure you want to reject?')">
                     </div>
                     <?php } ?>
                    <?php } ?>
                  </div>
               </div>
            </div>
         </fieldset>
      </form>
      <!-- //Body Ends Here -->     
   </div>
   <!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>    
<script>
   $(document).ready(function(){
      var trnsto = $("#trnscto").val();
      var request_num = $("#preqnum").val();
      var pay_req_id = <?php echo isset($row1->pay_request_id) ? $row1->pay_request_id : 'null'; ?>;
      //alert(pay_req_id);
      var peid = <?php echo $peid;?>;
      if(trnsto == "Supplier"){
         $.ajax({
            url: "supplier_pay_assign/supplier_payasgn.php",
            data:{
               py_req_id: pay_req_id,
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         });  
      } 
      if(trnsto == "Vendor"){
         $.ajax({
            url: "Vendor_pay_assign/vendor_payasign.php",
            data:{
               py_req_id: pay_req_id,
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         });  
      }
      if(trnsto == "Patty_Cash")
      {
         $.ajax({
            url: "pattycash_pay_assign/patty_payassign_form.php",
            data: {
                  request_num: request_num,
                  peid: peid
            },
            type: 'GET',
            success: function(response) {
                  var resp = $.trim(response);
                  $("#showPay").html(resp); 
            }
         }); 
      }
      if(trnsto == "FNF")
      {
         $.ajax({
            url: "fnf_pay_assign/fnf_payassign_form.php",
            data: {
                  request_num: request_num,
                  peid: peid
            },
            type: 'GET',
            success: function(response) {
                  var resp = $.trim(response);
                  $("#showPay").html(resp); 
            }
         }); 
      }
      if(trnsto == "Operator"){
         $.ajax({
            url: "operator_pay_assign/operator_payasgn.php",
            data:{
               py_req_id: pay_req_id,
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         });  
      }  
      if(trnsto == "Transporter"){
         $.ajax({
            url: "transporter_pay_assign/transport_pay_assign.php",
            data:{
               py_req_id: pay_req_id,
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         });  
      }    
      if(trnsto == "Salary Processing"){
         $.ajax({
            url: "salary_pay_assign/salary_payassign.php",
            data:{
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         });  
      }
      if(trnsto == "Expense"){
         $.ajax({
            url: "exp_pay_assign/exp_payassign.php",
            data:{
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         });  
      }
      if(trnsto == "Others"){
         $.ajax({
            url: "other_pay_assign/auto_others.php",
            data:{
               py_req_id: pay_req_id,
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         });  
      }
      if(trnsto == "Rent"){
         $.ajax({
            url: "rent_pay_assign/rent_payassign.php",
            data:{
               py_req_id: pay_req_id,
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         });  
      }
      if(trnsto == "Collection"){
         $.ajax({
            url: "colctn_pay_assign/col_payassign.php",
            data:{
               py_req_id: pay_req_id,
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         });  
      }
      if(trnsto == "GST"){
         $.ajax({
            url: "gst_pay_assign/gst_payassign.php",
            data:{
               py_req_id: pay_req_id,
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         });  
      }
      if(trnsto == "Withdraw"){
         $.ajax({
            url: "withdw_pay_assign/withdrw_payassign.php",
            data:{
               py_req_id: pay_req_id,
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         });  
      }
      if(trnsto == "Cheque"){
         $.ajax({
            url: "cheque_pay_assign/che_payassign.php",
            data:{
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         });  
      }
      if(trnsto == "Asset Finance")
      {
         $.ajax({
            url: "asset_finance/pay_assign.php",
            data:{
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         }); 
      }
      if(trnsto == "Bill_Discounting")
      {
         $.ajax({
            url: "billdiscount_pay_assign/billdiscount_pay_assign.php",
            data:{
               py_req_id: pay_req_id,
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         }); 
      }      
      if(trnsto == "Arrear_Assignment")
      {
         $.ajax({
            url: "Arrear_Assignment/get_arrear_details.php",
            data:{
               py_req_id: pay_req_id,
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         }); 
      }
      if(trnsto == "Bonus"){
         $.ajax({
            url: "bonus_pay_assign/bonus_payassign.php",
            data:{
               request_num:request_num,
               peid:peid
            },
            type: 'GET',
            success: function(response) {
               var resp = $.trim(response);
               $("#showPay").html(resp); 
            }
         });  
      }
      //1-10-26 start
      if (trnsto == "FD") {
         $.ajax({
            url: "fd_pay_assign/fd_auto_payassign.php",
            data: {
               request_num: request_num,
               peid: peid
            },
            type: 'GET',
            success: function (response) {
               var resp = $.trim(response);
               $("#showPay").html(resp);
            }
         });
      }
      //1-10-26 end
   });               
</script>
<script>
  function validForm() {
   var trnscto = document.getElementById('trnscto').value.trim();
   if (trnscto === "Collection") 
   {
      const coll_fields = [
      { id: 'prjctnm', name: 'Project name'},
      { id: 'sbprjctnm', name: 'Sub project name'},
      { id: 'remark', name: 'Remarks'}
      ];
      for (let coll_field of coll_fields) {
         let coll_value = document.getElementById(coll_field.id).value.trim();
         if (!coll_value) {
            alert(`${coll_field.name} field is required!`);
            $("#"+coll_field.id).siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
            $("#"+coll_field.id).siblings(".select2-container").find(".select2-selection").focus();
            return false;
         }
         else {
            $("#"+coll_field.id).siblings(".select2-container").find(".select2-selection").css("border", "");
         }
      }
   }
   if (trnscto === "FNF") {

        var remark = document.getElementsByName("fnf_remark")[0];
        var attachment = document.getElementsByName("fnf_attachment")[0];
        var othReasonField = document.getElementById("othres");
        var othAmountField = document.getElementById("oth_amount");

        var paidAmount = parseFloat(document.getElementById('paidamt').value) || 0;
        var totalRequested = parseFloat(document.getElementsByName('total_reqamount')[0].value) || 0;

        // 1️⃣ Remark Mandatory
        if (!remark || remark.value.trim() === "") {
            alert("Please enter a Remark for the FNF settlement.");
            remark.style.border = "1px solid #ec1313";
            remark.focus();
            return false;
        } else {
            remark.style.border = "";
        }

        // 2️⃣ Attachment Validation
        if (attachment && attachment.files.length > 0) {

            var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;

            if (!allowedExtensions.exec(attachment.value)) {
                alert("Only JPG, JPEG, PNG files are allowed.");
                attachment.value = '';
                attachment.style.border = "1px solid #ec1313";
                return false;
            }

            var fileSize = attachment.files[0].size / 1024 / 1024;
            if (fileSize > 5) {
                alert("File size must be less than 5MB.");
                attachment.value = '';
                return false;
            }

            attachment.style.border = "";
        }

        // 3️⃣ Other Charges Logic
        var othReason = othReasonField.value;
        var othAmount = parseFloat(othAmountField.value) || 0;

        if (othReason !== "" && othAmount <= 0) {
            alert("Please enter Other Charges Amount.");
            othAmountField.style.border = "1px solid #ec1313";
            othAmountField.focus();
            return false;
        } else {
            othAmountField.style.border = "";
        }

        if (othAmount > 0 && othReason === "") {
            alert("Please select Other Charges Reason.");
            $(othReasonField)
                .siblings(".select2-container")
                .find(".select2-selection")
                .css("border", "1px solid #ec1313");
            return false;
        } else {
            $(othReasonField)
                .siblings(".select2-container")
                .find(".select2-selection")
                .css("border", "");
        }

        // 4️⃣ Amount Match Validation
        if (paidAmount.toFixed(2) !== totalRequested.toFixed(2)) {
            alert("Amount Mismatch!\nPaid Amount: ₹" + paidAmount.toFixed(2) +
                  "\nTotal Requested: ₹" + totalRequested.toFixed(2));
            return false;
        }
   }
   if (trnscto === "Asset Finance") 
   {
      const asset_fields = [
      { id: 'prjctnm', name: 'Project name'},
      { id: 'sbprjctnm', name: 'Sub project name'}
      ];
      for (let asset_field of asset_fields) {
         let asset_value = document.getElementById(asset_field.id).value.trim();
         if (!asset_value) {
            alert(`${asset_field.name} field is required!`);
            $("#"+asset_field.id).siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
            $("#"+asset_field.id).siblings(".select2-container").find(".select2-selection").focus();
            return false;
         }
         else {
            $("#"+asset_field.id).siblings(".select2-container").find(".select2-selection").css("border", "");
         }
      }
   }
    if (trnscto === "Arrear_Assignment"){
       let message = document.getElementById("message").value;
       if(message == ""){
           alert("Please enter message");
           $("#message").css("border", "1px solid #ec1313");
           $("#message").focus();
           return false;
        }else{
           $("#message").css("border", ""); 
        }
    } 
   
   if (trnscto === "Patty_Cash") {
      var remarkField = document.getElementById('patty_remark');
      var attachment = document.getElementById("patty_attachment");

      var othReasonField = document.getElementById('othres'); 
      var othReason = othReasonField.value;
      
      var othAmountField = document.getElementById('oth_amount');
      var othAmount = parseFloat(othAmountField.value) || 0;
      var totalRequested = parseFloat(document.getElementById('total_requested_amount').value) || 0;
      var paidAmount = parseFloat(document.getElementById('paidamt').value) || 0;


      // Check if the field exists in the DOM
      if (remarkField.value.trim() === "") {
         alert("Remark is required!");
         remarkField.style.border = "1px solid red";
         remarkField.focus();
         return false;
      }
		
      else {
         remarkField.style.border = "";
      }

      if (attachment && attachment.files.length > 0) {
         var filePath = attachment.value;
         
         var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;

         if (!allowedExtensions.exec(filePath)) {
               alert("Invalid file type! For Patty Cash, only images (JPG, JPEG, PNG) are allowed.");
               attachment.value = ''; 
               attachment.style.border = "1px solid #ec1313";
               attachment.focus();
               return false;
         } else {
               attachment.style.border = ""; 
         }

         // Optional: Check file size (Max 5MB)
         var fileSize = attachment.files[0].size / 1024 / 1024; // in MB
         if (fileSize > 5) {
               alert("File size exceeds 5MB. Please upload a smaller image.");
               attachment.value = '';
               return false;
         }
      }
		
		// 1. Validation for Other Charges
		if (othReason !== "" && othAmount <= 0) {
		alert("Please enter an 'Other Charges Amount' because a reason was selected.");
		othAmountField.style.border = "1px solid red";
		othAmountField.focus();
		return false;
		} else {
		othAmountField.style.border = "";
		}

		if (othAmount > 0 && othReason === "") {
		alert("Please select an 'Other Charges Reason' for the entered amount.");
		othReasonField.style.border = "1px solid #ec1313";
		othReasonField.focus();
		return false;
		} else {
			othReasonField.style.border = "";
		}


		if (paidAmount.toFixed(2) !== totalRequested.toFixed(2)) {
		alert("The Paid/Approved Amount (?" + paidAmount.toFixed(2) + 
				") must be exactly equal to the Total Requested Amount (?" + totalRequested.toFixed(2) + ").");
		return false;
		}

		
	
   }
    //-- For Bonus
    if (trnscto === "Bonus") {

        var remarkField = document.getElementById('sp_remarks');
        var attachment = document.getElementById("atach_img");
    
        var othReasonField = document.getElementById('othres'); 
        var othReason = othReasonField.value;
    
        var othAmountField = document.getElementById('oth_amount');
        var othAmount = parseFloat(othAmountField.value) || 0;
    
        var totalRequested = parseFloat(document.getElementById('all_total_req').value) || 0;
        var paidAmount = parseFloat(document.getElementById('paidamt').value) || 0;
    
        // Remark validation
        if (remarkField.value.trim() === "") {
            alert("Remark is required!");
            remarkField.style.border = "1px solid red";
            remarkField.focus();
            return false;
        } else {
            remarkField.style.border = "";
        }
    
        // mage validation ONLY if selected
        if (attachment && attachment.files.length > 0) {
    
            var file = attachment.files[0];
            var fileSizeMB = file.size / 1024 / 1024;
    
            var allowedTypes = ["image/jpeg", "image/png", "image/jpg"];
    
            if (!allowedTypes.includes(file.type)) {
                alert("Only JPG, JPEG, PNG images are allowed.");
                attachment.value = "";
                return false;
            }
    
            if (fileSizeMB > 2) {
                alert("Image size must be less than or equal to 2 MB.");
                attachment.value = "";
                attachment.focus();
                return false;
            }
        }
    
        // Other Charges validation
        if (othReason !== "" && othAmount <= 0) {
            alert("Please enter an 'Other Charges Amount' because a reason was selected.");
            othAmountField.style.border = "1px solid red";
            othAmountField.focus();
            return false;
        } else {
            othAmountField.style.border = "";
        }
    
        if (othAmount > 0 && othReason === "") {
            alert("Please select an 'Other Charges Reason' for the entered amount.");
            othReasonField.style.border = "1px solid #ec1313";
            othReasonField.focus();
            return false;
        } else {
            othReasonField.style.border = "";
        }
    
        if (paidAmount.toFixed(2) !== totalRequested.toFixed(2)) {
            alert(
                "The Paid/Approved Amount (" + paidAmount.toFixed(2) +
                ") must be exactly equal to the Total Requested Amount (" +
                totalRequested.toFixed(2) + ")."
            );
            return false;
        }
    }
    //---Only for Bill_Discounting
    if (trnscto === "Bill_Discounting") {
        var reqno       = document.getElementById("reqno");
        var pay_orgnstn_data = document.getElementById("pay_orgnstn");
        var organ_data       = document.getElementById("organ");
        var financer    = document.getElementById("financer");
        var project     = document.getElementById("project");
        var subprj      = document.getElementById("subprj");
        var created_by  = document.getElementById("fullname");
        
        if (!reqno || reqno.value.trim() === '') {
            alert("Request No is required.");
            $("#reqno").css("border", "1px solid #ec1313").focus();
            return false;
        } else {
            $("#reqno").css("border", "");
        }
        
        //if (String(pay_orgnstn_data) !== String(organ_data)) {
        if (pay_orgnstn_data.value.trim() !== organ_data.value.trim()){
            alert("Payment Under Organisation must match Organisation.");
            $("#organ").css("border", "1px solid #ec1313");
            $("#organisation").css("border", "1px solid #ec1313");
            $("#organisation").focus();
            return false;
        } else {
            $("#organisation").css("border", "");
        }
        if (!financer || financer.value.trim() === '') {
            alert("Trader is required.");
            $("#financer").css("border", "1px solid #ec1313").focus();
            return false;
        } else {
            $("#financer").css("border", "");
        }
    
        //Project
        if (!project || project.value.trim() === '') {
            alert("Project is required.");
            $("#project").css("border", "1px solid #ec1313").focus();
            return false;
        } else {
            $("#project").css("border", "");
        }
    
        // Sub Project
        if (!subprj || subprj.value.trim() === '') {
            alert("Sub Project is required.");
            $("#subprj").css("border", "1px solid #ec1313").focus();
            return false;
        } else {
            $("#subprj").css("border", "");
        }
    
        // Created By
        if (!created_by || created_by.value.trim() === '') {
            alert("Created By is required.");
            $("#fullname").css("border", "1px solid #ec1313").focus();
            return false;
        } else {
            $("#fullname").css("border", "");
        }
        
        var message = document.getElementById("description");
        if (!message || message.value.trim() === '') {
            alert("Message Field is require");
            message.style.border = '1px solid red';
            return false;
        } else {
            message.style.border = ''; // Reset border if valid
        }

        var other_reason     = document.getElementById("other_reason");
        var other_ch         = document.getElementById("other_ch");
        var other_reason_val = other_reason ? other_reason.value.trim() : "";
        var other_ch_val     = other_ch     ? other_ch.value.trim()     : "";
    
        //----Both must be filled together OR both must be empty
        if (other_reason_val !== "" && other_ch_val === "") {
            //-- Reason selected but Amount is empty
            alert("Please enter Other Charges Amount.");
            $("#other_ch").css("border", "1px solid #ec1313");
            $("#other_ch").focus();
            return false;
    
        } else if (other_reason_val === "" && other_ch_val !== "") {
            //-- Amount entered but Reason not selected
            alert("Please select an Other Reason.");
            $("#other_reason").css("border", "1px solid #ec1313");
            $("#other_reason").focus();
            return false;
    
        } else {
            //--Both filled OR both empty — reset borders
            $("#other_ch").css("border", "");
            $("#other_reason").css("border", "");
        }

        const invoice_types_data  = document.querySelectorAll('.invoice_type_data');
        const invoice_names_data  = document.querySelectorAll('.invoice_name_data');
        const invoice_nos_data    = document.querySelectorAll('.invoice_no_data');
        const amounts_data        = document.querySelectorAll('.amount_data');
        
        for (let i = 0; i < invoice_types_data.length; i++) {
        
            if (!invoice_types_data[i].value.trim()) {
                alert(`Invoice Type is required in row ${i+1}`);
                invoice_types_data[i].style.border = '1px solid red';
                return false;
            } else {
                invoice_types_data[i].style.border = '';
            }
        
            if (!invoice_names_data[i].value.trim()) {
                alert(`Invoice Name is required in row ${i+1}`);
                invoice_names_data[i].style.border = '1px solid red';
                return false;
            } else {
                invoice_names_data[i].style.border = '';
            }
        
            if (!invoice_nos_data[i].value.trim()) {
                alert(`Invoice No is required in row ${i+1}`);
                invoice_nos_data[i].style.border = '1px solid red';
                return false;
            } else {
                invoice_nos_data[i].style.border = '';
            }
        
            if (!amounts_data[i].value.trim()) {
                alert(`Amount is required in row ${i+1}`);
                amounts_data[i].style.border = '1px solid red';
                return false;
            } else {
                amounts_data[i].style.border = '';
            }
        
            if (isNaN(amounts_data[i].value) || Number(amounts_data[i].value) <= 0) {
                alert(`Enter valid Amount in row ${i+1}`);
                amounts_data[i].style.border = '1px solid red';
                return false;
            }
        }
        
        //---FOR Amount 
        var totalRequested_Amnt = parseFloat(document.getElementById('all_total').value) || 0;
        var paidAmount_data     = parseFloat(document.getElementById('paidamt').value) || 0;
        
        if (paidAmount_data.toFixed(2) !== totalRequested_Amnt.toFixed(2)) {
		    alert("The Paid/Approved Amount (?" + paidAmount_data.toFixed(2) + 
				") must be exactly equal to the Total Requested Amount (?" + totalRequested_Amnt.toFixed(2) + ").");
		    return false;
		}
    
    }

   return true;
  }

</script>
<script src="../js/metisMenu.min.js"></script>
<!-- Custom Theme JavaScript -->
<script src="../js/startmin.js"></script>