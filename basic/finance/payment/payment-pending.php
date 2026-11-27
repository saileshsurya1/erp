<?php 
 require_once('../../auth.php');
  require_once('../../config.php');
  require_once ('../../new_header.php');
  include('../../approvalmatrixfunction.php'); 
  include('payfunction.php');
?>
<title>Pending for Payment</title>
<script src="<?php echo SITE_URL; ?>/basic/finance/payment/js/online_payment.js" type="text/javascript"></script>
 <link href="<?php echo SITE_URL; ?>/basic/css/pending-actions.css" rel="stylesheet">
    <div id="page-wrapper"> 
     <section class="top-sec">
        <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="p-approvals float-left">
                    <h3 class="fw-bolder">Payment Pending</h3>
                </div>
                <div class="float-right">
                  <div class="backto-top-menu"><i class="fa fa-chevron-down"></i></div>
               </div>
           </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="pending_panel">
                 <div class="pending-heading">
                    <!-- Nav tabs -->
                    <ul class="nav nav-pills parent-panel">
                      <?php
                        $condition = "payreq_status = '1' AND payment_status = '0'";
                        $condition1 = "is_approve_show = '3' AND payment_status != '1'";
                      ?>
                      <li><a class="fancy-button px-2 py-2" data-attr="EXPENSE"><span>EXPENSE</span><span class="badge"><?php echo getexpensetablecount($con,'exp_payment_request',$condition1);?></span></a></li>
                     </ul>
                    <!-- Tab panes -->
                 </div>
                 <!-- /.panel-heading -->
                 <div class="panel-body p-1">
                    <div class="tab-content p-0">
                       <!----EXPENSE-->
                       <div class="child-panel d-none" data-value="EXPENSE">
                           <div class="tender-sec">
                             <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                   <h5 class="m-0">EXPENSE</h5>
                                </div>
                              
                                <div class="col-lg-12 col-md-12">
                                   <div class="ten-vertical">
                                      <ul class="nav nav-pills">
                                         <li><a href="#" class="btn-vertical" data-toggle="pill" data-target="#expense-req" role="tab"><span>Expense Request</span><span class="badge"><?php echo getexpensetablecount($con,'exp_payment_request',$condition1);?></span></a></li>
                                      </ul>
                                   </div>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                   <div class="tab-content p-0">
                                    <div class="tab-pane fade" id="expense-req" role="tabpanel">
                                       <h5 class="bg-success p-1 text-center">Expense Approved Payment Request</h5>
                                       <div class="table-responsive">
                                          <table class="table table-striped table-bordered" id="expence">
                                             <thead>
                                                <tr>
                                                  <th class="text-center">Sl No#</th>
                                                  <th class="text-center">Request No</th>
                                                  <th class="text-center">Request By</th>
                                                  <th class="text-center">Request for</th>
                                                  <th class="text-center">Total Amount</th>
                                                  <th class="text-center">Purpose</th>
                                                  <th class="text-center">Request Date</th>
                                                  <th class="text-center">Transaction Date</th>
                                                  <th class="text-center">Payment From </th>
                                                  <th class="text-center">Payment Mode</th>
                                                  <th class="text-center">Payment Status</th>
                                                  <th class="text-center">Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                              <?php 
                                                $enteredid=$_SESSION['ERP_SESS_ID'];
                                                $result = mysqli_query($con,"SELECT x.`id` as mainid,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,x.`amt_range_id`,x.`nxt_aprvl_stage`,  a.`fullname`,b.`pname`,x.`payment_status` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id`  AND x.`status`='1' AND x.`is_approve_show` = '3' AND x.`payment_status` != '1' order by x.`id` desc");
                                                 $total_results = mysqli_num_rows($result); 
                                                 $st=1;
                                                 if($total_results > 0){
                                                  while($fetch=mysqli_fetch_object($result))  
                                                  {
                                                    $req_by=$fetch->req_by;
                                                    $emp_id = getDtls($con,'id','mstr_emp','id',$req_by);
                                                    $emp_fullname = getDtls($con,'fullname','mstr_emp','id',$emp_id);
                                                    $datefomat = getDateFormat($con);
                                                    $dts = date($datefomat,strtotime($fetch->created_on));
                                                    $statusdetails = mysqli_query($con,"SELECT x.* FROM `fin_online_payment_details` x WHERE request_num ='".$fetch->mainid."'  and x.`request_for`= 'expense'");
                                                    $onlindeatils = mysqli_fetch_object($statusdetails);
                                                    $iblr = $onlindeatils->IBLRefNo;
                                                    $customer_id = $onlindeatils->customer_id;
                                                    $transactiondt = date($datefomat,strtotime($onlindeatils->transaction_date));
                                                    if(isset($onlindeatils->organisation_id)){
                                                      $organ_name = getDtls($con,'organisation','prj_organisation','id',$onlindeatils->organisation_id);
                                                      $paymentmode = $onlindeatils->payment_mode;
                                                    }else{
                                                      $organ_name = 'Not Available';
                                                      $paymentmode = 'Not Available';
                                                    }
                                                ?>
                                                <tr>
                                                  <td><?php echo $st; ?></td>
                                                  <td><?php echo $fetch->req_no; ?></td>
                                                  <td><?php  echo $emp_fullname; ?></td>
                                                  <td><?php echo $fetch->fullname; ?></td>
                                                  <td>&#x20B9; <?php echo $fetch->total_amount; ?></td>
                                                  <td><?php echo $fetch->purpose; ?></td>
                                                  <td><?php echo $dts; ?></td>
                                                  <td><?php echo $transactiondt;?></td>
                                                  <td><?php echo $organ_name ;?></td>
                                                  <td><?php echo $paymentmode;?></td>
                                                  <td><?php echo $onlindeatils->status_description ? $onlindeatils->status_description : 'Not Available';?></td>
                                                  <td nowrap style="vertical-align: middle;">
                                                    <?php if($fetch->payment_status == '0'){?>
                                                      <a class="btn btn-primary" data-toggle="modal" data-target="#payment_request_details"  onclick="paymentDetailsfunction('<?php echo $fetch->mainid; ?>','Expense','online')"  style="cursor:pointer; font-size:12px">Pay Now</a>
                                        <a class="btn btn-info" data-toggle="modal" data-target="#payment_request_details"  onclick="paymentDetailsfunction('<?php echo $fetch->mainid; ?>','Expense','offline')"  style="cursor:pointer; font-size:12px">Manual</a>
                                                    <?php }else{?>
                                                       <a class="btn btn-warning" onclick="checkstatusfunction('<?php echo $iblr; ?>','<?php echo $customer_id; ?>')"  style="cursor:pointer; font-size:12px">Check Payment Status</a>
                                                    <?php }?>
                                                    
                                                  </td>
                                                </tr>
                                              <?php $st++;} }else{?>
                                                <tr><td colspan="9" style="text-align: center;"><span style="font-size:14px;font-weight: bold;">No Record Found</span></td></tr>
                                              <?php }?>
                                                
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                   </div>
                                </div>
                             </div>
                          </div>
                       </div>
                       <!----End EXPENSE-->
                    </div>
                 </div><!-- /.panel-body -->
              </div>
           </div>
        </div>
     </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<!-- modal -->
  <div class="modal fade" id="payment_request_details" tabindex="-1" role="dialog">
     <div class="modal-dialog">
        <div class="modal-content">
           <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
              <h4 class="modal-title">Payment Details</h4>
           </div>
           <div class="modal-body payment_details_body">
            <div class="loader">
               Your request is processing.....please wait
            </div>
           </div>
        </div>
        <!-- /.modal-content -->
     </div>
     <!-- /.modal-dialog -->
  </div>
  <!-- payment modal -->
      <div class="modal fade" id="paymentopenmodal" tabindex="-1" role="dialog">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h4 class="modal-title">Payment Details</h4>
               </div>
               <div class="paymentmodal-body">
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

      <div class="modal fade" id="paymentalertmodal" tabindex="-1" role="dialog">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="bg-info modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h4 class="modal-title  text-center">Payment Alert</h4>
               </div>
               <div class="modal-body">
                    <p class="fw-bolder"> Please add Beneficiary details.</p>
               </div>
               <div class="modal-footer">
               </div>
            </div>
         </div>
      </div>
      <!-- confirmation modal -->
        <div class="modal fade" id="confirmationModal" role="dialog">
          <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
              <div class="bg-info modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title text-center">confirmation</h4>
              </div>
              <div class="modal-body confirmationModal-body">
                <div class="loader">
                     Your request is processing.....please wait
                  </div>
              </div>
            </div>
          </div>
        </div>
      <!-- confirmation modal end -->
  <!-- Modal End -->
 <script>
      // Top Right button hide and show (Deenabandhu -4-7-23)
      $(document).ready(function(){
        $(".backto-top-menu").click(function(){
           $(".pending-heading").slideToggle("slow");
              if ($('.backto-top-menu i').hasClass('fa-chevron-down')) {
               $('.backto-top-menu i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
              } else {
               $('.backto-top-menu i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
              }
           });

         // payment pending nav-pills button for closing another table (Deenabandhu -4-7-23)
         $('.parent-panel li a').click(function() {
            const parentThis = $(this);
            const dataAttr = parentThis.data('attr').toLowerCase();
            $('.parent-panel li').removeClass('active');
            parentThis.parent().addClass('active');
            $('.panel-body .child-panel').each(function() {
               if($(this).data('value').toLowerCase() == dataAttr) {
                  $(this).slideToggle();
                  setTimeout(() => {
                     if ($(this).css('display') == 'none') {
                        parentThis.parent().removeClass('active');
                     }
                  }, 1000)
               } else {
                  $(this).slideUp();
               }
            });
         }); 
         $('#expence').DataTable();
      });
      function checkstatusfunction(iblrefno,customer_id){
        $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/Api/gettransactionresponse.php",
          type: "POST",
          data: {
              customer_id:customer_id,iblrefno:iblrefno,
          },
          success: function (response) {
            var data = jQuery.parseJSON(response);
            var CUSTOMERREFNO = data['CUSTOMERREFNO'];
            var IBLREFNO = data['IBLREFNO'];
            var STATUSCODE = data['STATUSCODE'];
            var STATUSDESC = data['STATUSDESC'];
            $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/Api/gettransactionresponse.php",
          type: "POST",
          data: {
              customer_id:customer_id,iblrefno:iblrefno,
          },
          success: function (response) {
            var data = jQuery.parseJSON(response);
            var CUSTOMERREFNO = data['CUSTOMERREFNO'];
            var IBLREFNO = data['IBLREFNO'];
            var STATUSCODE = data['STATUSCODE'];
            var STATUSDESC = data['STATUSDESC'];
            $.ajax({
              url: "<?php echo SITE_URL; ?>/basic/finance/payment/payment_online_update.php",
              type: "POST",
              data: {
                  CUSTOMERREFNO:CUSTOMERREFNO,IBLREFNO:IBLREFNO,STATUSCODE:STATUSCODE,STATUSDESC:STATUSDESC,parameter:'updatestatus',
              },
              success: function (response) {
                if(response == '1'){
                  alert(STATUSDESC);
                  setTimeout(function () {
                      window.location.reload(1);
                  }, 1000);
                }else{
                  alert(STATUSDESC);
                  setTimeout(function () {
                      window.location.reload(1);
                  }, 1000);
                }
              }
            });
          }
        });
          }
        });
      }
      function offlinesubmit(id,table,requestfor,mode){
        $.ajax({
           type: 'POST',
           url: "<?php echo SITE_URL; ?>/basic/finance/payment/payment_online_submit.php",
           data: { id : id,table:table,requestfor:requestfor,mode : mode},
           cache: false,
           beforeSend: function() {
              $('.loader').show(); // Assuming that you have some loader defined
           },
           success: function(response){
             if(response == 1){
              alert('Successfully updated');
              setTimeout(function () {
                  window.location.reload(1);
              }, 1000);
            }else if(response == 2){
              alert('Please try Again');
              setTimeout(function () {
                  window.location.reload(1);
              }, 1000);
            }
          },
        });
      }
   </script>

