<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
require_once '../../../new_header.php';
?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$id=$_GET['id'];
$ex_id = $_GET['ex'];
$sql = mysqli_query($con, "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_bankerupdate` x,`fin_bankname` y,`mstr_emp` b,`prj_creditor` a WHERE x.`bank_id`=y.`id` AND x.`created_by`=b.`id` AND x.`financer_id` = a.`id` AND x.`id`=".$id );
$fetch = mysqli_fetch_object($sql);
?>
<script>
$(document).ready(function() {
$('#approvesubmit').click(function() {
   var msg     = $('#message').val();
   var bankupdate_id = $('#bankupdate_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var req_amnt = $('#req_amount').val();
   var action  = 'approve';
   if (msg == '') {
      $('#emessage').html(" Enter Message !");
      $('#errormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "bnkupdate_function.php",
         data: {msg:msg,bankupdate_id:bankupdate_id,menu_id:menu_id,action:action,status:status,stageno:stageno,req_amnt:req_amnt},
         type: 'POST',
         success: function(data) {
            alert('Approved successfully!!');
            var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.replace('pending_bnk_update.php');
            }
         }
      });
   }
});
$('#rechecksubmit').click(function() {
   var msg     = $('#recheckmessage').val();
   var bankupdate_id = $('#bankupdate_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var req_amnt = $('#req_amount').val();
   var actionrecheck = 'recheck';
   if (msg == '') {
      
      $('#recheckemessage').html(" Enter Message !");
      $('#recheckerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "bnkupdate_function.php",
         data: {msg:msg,bankupdate_id:bankupdate_id,menu_id:menu_id,actionrecheck:actionrecheck,status:status,stageno:stageno,req_amnt:req_amnt},     
         type: 'POST',
         success: function(data) {
             // console.log(data);
             // return false;
             alert('Rechecked successfully!!');
             var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.replace('pending_bnk_update.php');
            }
         }
      });
   }
});
$('#cancelsubmit').click(function() {
   var msg = $('#cancelmessage').val();
   var bankupdate_id = $('#bankupdate_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var req_amnt = $('#req_amount').val();
   var actioncancel = 'cancel';
   //alert(stageno);
   if (msg == '') {
      $('#cancelemessage').html(" Enter Message !");
      $('#cancelerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "bnkupdate_function.php",
         data: {msg:msg,bankupdate_id:bankupdate_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno,req_amnt:req_amnt},
         type: 'POST',
         success: function(data) {
            alert('Cancelled!!');
            var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.replace('pending_bnk_update.php');
            }
         }
      });
   } 
});
$('#holdsubmit').click(function () {
    // Get form values
    var msg = $('#holdmessage').val().trim();
    var holdDays = $('#hold_days').val().trim();
    var bankupdate_id = $('#bankupdate_id').val();
    var menu_id = $('#menu_id').val();
    var status = $('#status').val();
    var stageno = $('#stage').val();
    var req_amnt = $('#req_amount').val();
    var actionhold = 'hold';

    // Reset error messages
    $('#holdemessage').html('');
    $('#hold_days').css("border", "");
    $('#hold_days_error').hide();

    

    if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
        $('#hold_days').css("border", "2px solid #ec1313");
        $('#hold_days_error').text("Please enter a valid number of days.").show();
        $('#hold_days').focus();
        return false;
    }

    if (msg === '') {
        $('#holdemessage').html("Enter a message!");
        $('#holderrormessage').show().delay(6000).fadeOut();
        return false;
    }

    $('#holdsubmit').prop('disabled', true);

    // AJAX Request
    $.ajax({
        url: "bnkupdate_function.php",
        type: 'POST',
        data: {
            msg: msg,
            holdDays:holdDays,
            bankupdate_id: bankupdate_id,
            menu_id: menu_id,
            actionhold: actionhold,
            status: status,
            stageno: stageno,
            req_amnt:req_amnt
        },
        success: function (data) {
            alert('Hold successfully!');
            var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  document.location.href = 'pending_bnk_update.php?id=' + encodeURIComponent(bankupdate_id);
            }
             //document.location.href = 'discounting_view.php?id=' + encodeURIComponent(bankupdate_id);
        },
        error: function (xhr, status, error) {
            console.error('Error occurred: ' + error);
            alert('Failed to process your request. Please try again.');
        },
        complete: function () {
            $('#holdsubmit').prop('disabled', false);
        }
    });
});
$('#releasesubmit').click(function() {
   var msg = $('#releasemessage').val();
   var bankupdate_id = $('#bankupdate_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var req_amnt = $('#req_amount').val();
   var actionrelease = 'release';
   if (msg == '') {
      $('#releaseemessage').html(" Enter Message !");
      $('#releaseerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "bnkupdate_function.php",
         data: {msg:msg,bankupdate_id:bankupdate_id,menu_id:menu_id,actionrelease:actionrelease,status:status,stageno:stageno,req_amnt:req_amnt},
         type: 'POST',
         success: function(data) {
            alert('Release successfully!!');
            var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.replace('pending_bnk_update.php');
            }
         }
      });
   } 
});

});
</script>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Banker Update View
               <span class="float-right list_icon mt-1">
                   <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
         </div>
           </div>
           <div class="row">
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
               <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
               <div class="list_icon text-right mr-1">
                  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" id="datapdfformat" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
               </div>
            </div>
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                   <div class="form-row mt-1">
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Financer:</label>
                             <?php echo $fetch->companynm; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Discount Request No.:</label>
                              <?php 
                              $qry = mysqli_query($con,"SELECT discount_req_no FROM fin_rxil_discounting WHERE id=$fetch->request_no");
                              $qry_fetch = mysqli_fetch_object($qry);
                              echo $qry_fetch->discount_req_no; ?>                            
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Bank:</label>
                              <?php echo $fetch->bankname; ?>                            
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Request Amount:</label>
                             <?php echo '₹' . number_format($fetch->value, 2); ?>                     
                         </div>
                      </div>
                      <?php
                       $totalLimit = 0;
                       $totalLimit1 = 0;

                       // Fetch organ_id using request_no
                       $reqsql = mysqli_query($con, "SELECT organ_id FROM fin_rxil_discounting WHERE id = {$fetch->request_no}");
                       $fetchreqno = mysqli_fetch_object($reqsql);

                       // Get bank limit details
                       $limit = 0.00;
                       $today = date('Y-m-d');
                       if ($fetchreqno) {
                           $limitqry = mysqli_query($con, "
                               SELECT limit_val, valid_dt, valid_upto 
                               FROM fin_rxil_bnk_limit 
                               WHERE bank_id = {$fetch->bank_id} 
                                 AND orgnz_id = {$fetchreqno->organ_id} 
                                 AND status = 1 
                                 AND valid_dt <= '$today' 
                                 AND valid_upto >= '$today' 
                               ORDER BY id DESC 
                               LIMIT 1
                           ");
                           
                           if ($limitqry && mysqli_num_rows($limitqry) > 0) {
                               $limitdata = mysqli_fetch_assoc($limitqry);
                               $limit = floatval($limitdata['limit_val']);
                           }
                       }

                       // Calculate pending value for financer_id (status 0 or 2)
                       $qry = mysqli_query($con, "
                           SELECT value 
                           FROM fin_rxil_bankerupdate 
                           WHERE financer_id = {$fetch->financer_id} 
                             AND status IN (0, 2) 
                             AND id != $id
                       ");

                       if ($qry) {
                           while ($row = mysqli_fetch_object($qry)) {
                               $totalLimit += floatval($row->value);
                           }
                       }
                       $limit_process = '₹' . number_format($totalLimit, 2);

                       // Calculate used limit for financer_id (status 1)
                       $qry1 = mysqli_query($con, "
                           SELECT limit_used 
                           FROM fin_rxil_bankerupdate 
                           WHERE financer_id = {$fetch->financer_id} 
                             AND status = 1
                       ");

                       if ($qry1) {
                           while ($row1 = mysqli_fetch_object($qry1)) {
                               $totalLimit1 += floatval($row1->limit_used);
                           }
                       }
                       $limit_used = '₹' . number_format($totalLimit1, 2);
                       ?>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Limit:</label>
                            <?php echo '₹' . number_format($limit,2); ?>
                             <input type="hidden" name="limit" id="limit" value="<?php echo '₹' . number_format($limit,2); ?>">
                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Limit Used:</label>
                             <?php echo $limit_used; ?>
                            <input type="hidden" name="limit_used" id="limit_used" value="<?php echo $limit_used; ?>">
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Limit In Process:</label>
                             <?php echo $limit_process; ?>      
                             <input type="hidden" name="limit_process" id="limit_process" value="<?php echo $limit_process; ?>">               
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Limit Available:</label>
                            <input type="text" name="limit_available" id="limit_available" value="" style="border:none;" readonly>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Date Of Approve:</label>
                            <?php echo date('d-m-Y',strtotime($fetch->date_of_aprve));?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Credit Days:</label>
                            <?php echo $fetch->credit_days;?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Due Date:</label>
                            <?php echo date('d-m-Y',strtotime($fetch->due_date));?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Rate Of Interest:</label>
                            <?php echo $fetch->rate_of_interest;?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Interest Amount:</label>
                            <?php echo '₹' . number_format($fetch->interest_amount,2);?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Message:</label>
                            <?php echo $fetch->message;?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Created By:</label>
                            <?php echo $fetch->fullname; ?>                      
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Created On:</label>
                            <?php echo $date = date('d-m-Y H:i:s',strtotime($fetch->created_on)); ?>                      
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Status:</label>
                            <?php 
                              $stat = $fetch->status;
                              $statusLabels = [
                                  0  => ['label' => 'Raised', 'color' => '#ff9600'],
                                  1  => ['label' => 'Approved', 'color' => 'green'],
                                  2  => ['label' => 'Inprogress', 'color' => '#696cff'],
                                  3  => ['label' => 'Recheck', 'color' => '#a74402'],
                                  4  => ['label' => 'Hold', 'color' => '#696cff'],
                                  6  => ['label' => 'Reject', 'color' => '#ed063ed6'],
                              ];

                              $status = isset($statusLabels[$stat]) ? $statusLabels[$stat]['label'] : '';
                              $color = isset($statusLabels[$stat]) ? $statusLabels[$stat]['color'] : '';

                              echo '<b><span style="color: ' . $color . ';">' . $status . '</span></b>';
                              ?>             
                         </div>
                      </div>
                   </div>
                  

            <?php
              $created_by = $fetch->created_by;
              $url = 'finance/RXIL/banker_update/pending_bnk_update.php';
              $menuid = getMenuById($con,$url);
              $total_aprv_stage = getTotalapprovalstage($con,$menuid); 
              $deptid = getdeptid($con,$created_by);
              $qry = mysqli_query($con,"SELECT `stage`,`status`,`created_by`,`value` FROM fin_rxil_bankerupdate WHERE  id = '$id' ");
             $qry_fetch = mysqli_fetch_object($qry);
             $stage_no =  $qry_fetch->stage;
             $created_by = $qry_fetch->created_by;
             $apval_status = $qry_fetch->status;
             $request_amount = $qry_fetch->value;
             $gettable = 'fin_rxil_bankerupdate_histry';
             $colfield1 = 'bankerupdate_id';
             $colfield2 = 'approved_by';
             $colfield3 = 'app_status'; 
             $refdata1 = $id;
             $approver_query = mysqli_query($con,"SELECT `approved_by` FROM fin_rxil_bankerupdate_histry WHERE  bankerupdate_id = '$id' AND app_status = '4' ORDER BY `created_on` DESC LIMIT 1");
            $approver = mysqli_fetch_object($approver_query);
            $approved_by = $approver->approved_by;
            $stageColumnHistory = "stage_no";
            $action_button_show = checkbutton($con,$menuid,$stage_no,$apval_status,'','',$deptid,$request_amount,$gettable,$colfield1,$refdata1,$colfield2,$colfield3,$created_by,$stageColumnHistory);

            $empdtls = explode(',',$action_button_show);
            if($apval_status != '4' && $apval_status != '3' && in_array($sessionid, $empdtls)){
            ?> 
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
             <div class="panel panel-default">
               <div class="panel-heading clearfix p-1 bg-dark">
                   <div class="pull-left">
                        <div class="nav nav-pills">
                           <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approval</a>
                           <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a>
                           <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                           <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold "id="<?= $id; ?>">Hold</a>
                        </div>
                  </div>
                   
               </div>
                  <!-- /.panel-heading -->
                  <div class="panel-body p-1">
                     <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="approvel-pills">
                           <div class="row" id="approveform">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="form-group">
                                    <input type="hidden" name="bankupdate_id" id="bankupdate_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <input type="hidden" name="status" id="status" value="<?php echo $apval_status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $stage_no; ?>">
                                    <input type="hidden" name="req_amount" id="req_amount" value="<?php echo $fetch->value; ?>">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                    <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                 <input type="button" name="approvesubmit" id="approvesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder" >
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="errormessage" style="display:none;" align="center">
                                 <div class="" style="padding-top: 20px;text-align: left;">
                                       <strong style="color:red;font-size: 14px;" id="emessage"></strong>
                                 </div>
                              </div>
                           </form>
                           </div>
                        </div>
                        <div class="tab-pane fade" id="recheck-pills">
                            <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="form-group">

                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                    <textarea class="form-control" name="msg" id="recheckmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                 <input type="button" name="rechecksubmit" id="rechecksubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="recheckerrormessage" style="display:none;" align="center">
                                      <div class="" style="padding-top: 20px;text-align: left;"> 
                                       <strong style="color:red;font-size: 14px;" id="recheckemessage"></strong>
                                    </div>
                              </div>
                           </form>
                           </div>
                        </div>
                        <div class="tab-pane fade" id="reject-pills">
                           <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Cancel Reason</h5></label>
                                    <textarea class="form-control" name="message" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                 <input type="button" name="cancelsubmit" id="cancelsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="cancelerrormessage" style="display:none;" align="center">
                                      <div class="" style="padding-top: 20px;text-align: left;"> 
                                       <strong style="color:red;font-size: 14px;" id="cancelemessage"></strong>
                                    </div>
                              </div>
                           </form>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="hold-pills">
                        <div class="row">
                           <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                              <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="form-group">
                                       <div class="col-lg-3">
                                          <label>Hold Days</label>
                                              <input type="number" class="form-control" name="hold_days"
                                                        id="hold_days">
                                                <div class="error-message" id="hold_days_error"
                                                        style="color: red; display: none;">Please enter a valid number
                                                        of days.</div>
                                                     </div>
                                                <div class="col-lg-6">
                                                 <label for="cancel_rf"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                  <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                               <!-- </div> -->
                               </div>
                                 </div>
                              <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                 <input type="button" name="holdsubmit" id="holdsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="holderrormessage" style="display:none;" align="center">
                                  <div class="" style="padding-top: 20px;text-align: left;"> 
                                       <strong style="color:red;font-size: 14px;" id="holdemessage"></strong>
                                    </div>
                                 </div>
                           </form>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
     </div>
         <?php
            
          }else if($apval_status == 4 && $approved_by == $sessionid){ ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
             <div class="panel panel-default">
               <div class="panel-heading clearfix p-1 bg-dark">
                   <div class="pull-left">
                        <div class="nav nav-pills">
                           <a class="btn btn-success" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false" name="release" id="<?= $id; ?>">Release</a>
                        </div>
                  </div>
               </div>
                  <!-- /.panel-heading -->
                  <div class="panel-body p-1">
                     <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="release-pills">
                           <div class="row" id="releaseform">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="form-group">
                                    <input type="hidden" name="bankupdate_id" id="bankupdate_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <input type="hidden" name="status" id="status" value="<?php echo $apval_status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $stage_no; ?>">
                                    <input type="hidden" name="req_amount" id="req_amount" value="<?php echo $fetch->value; ?>">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Release Reason</h5></label>
                                    <textarea class="form-control" name="message" id="releasemessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                 <input type="button" name="releasesubmit" id="releasesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder" >
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="releaseerrormessage" style="display:none;" align="center">
                                      <div class="" style="padding-top: 20px;text-align: left;"> 
                                       <strong style="color:red;font-size: 14px;" id="releaseemessage"></strong>
                                    </div>
                              </div>
                           </form>
                           </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
                        
            
                 <?php }?>
      <!-----------------Collapsible Panel: ------------->
                    
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">Approver Action Message:</h5>
                </div>
                <div class="panel-body">
                    <div class="panel-group" id="accordion">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
                                </h4>
                            </div>
                            <div id="collapseOne" class="panel-collapse collapse in">
                                 <div class="panel-body">
                                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                         <div class="table-responsive">
                                             <table class="table table-striped table-bordered table-hover">
                                                <thead>
                                                   <tr class="bg-success">
                                                      <th style="width: 73px;">Sl.NO</th>
                                                      <th>Status</th>
                                                      <th>Action By</th>
                                                      <th>Date</th>
                                                      <th>Message</th>
                                                      <th>IP Address</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query_action = mysqli_query($con , "SELECT * FROM fin_rxil_bankerupdate_histry WHERE bankerupdate_id = '$id' ORDER BY id DESC;");
                                                    $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                               
                                                     ?>
                                                   <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td class="text-warning2 fw-bolder">
                                                         <?php echo $fatch->stage_remark;?>
                                                      </td>
                                                      <td>
                                                         <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");

                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                     <td><?php echo $create = date('d-m-Y H:i:s A', strtotime($fatch->created_on));?> 
                                                         </td>
                                                      <td><?php echo $fatch->message;?></td>
                                                      <td><?php echo $fatch->ip_addrs;?></td>
                                                   </tr>
                                                   <?php $i++; } ?>
                                                </tbody>
                                             </table>
                                          </div>
                                       </div>
                                    </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
<!--------------------------------------- /Collapsible Panel: ------------------------------->
              </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>

<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });
</script>
<script type="text/javascript">
 $(document).ready(function(){
   ezoom.onInit($('#imgDiv img'), {
      hideControlBtn: false,
      onClose: function (result) {
         console.log(result);
      },
      onRotate: function (result) {
         console.log(result);
      },
   });

});

 function calculate_available_limit() {
    var limit = parseFloat($("#limit").val().replace(/[₹, ]/g, '').trim()) || 0;
    var limit_used = parseFloat($("#limit_used").val().replace(/[₹, ]/g, '').trim()) || 0;
    var limit_process = parseFloat($("#limit_process").val().replace(/[₹, ]/g, '').trim()) || 0;

    var available_limit = limit - (limit_used + limit_process);

    $("#limit_available").val('₹ ' + available_limit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ","));
}

$(document).ready(function() {
    $("#limit, #limit_used, #limit_process").on("input", calculate_available_limit);
    calculate_available_limit();
});


function downloadexcel() {
    var view_id = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";
    if (view_id) {
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/banker_update/bankerupdate_view_excel.php?view_id=" + view_id );
    } else {
        alert("No view ID specified.");
    }
}
function downloadpdf() {
    var view_id = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";
    if (view_id) {
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/banker_update/bankerupdate_view_pdf.php?view_id=" + view_id );
    } else {
        alert("No view ID specified.");
    }
}

</script>
