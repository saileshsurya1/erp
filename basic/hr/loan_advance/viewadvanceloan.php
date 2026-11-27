<?php
    require_once('../../auth.php'); 
    require_once('../../config.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    date_default_timezone_set("Asia/Kolkata");
    require_once '../../new_header.php' ;
?>
<?php    
  $history="-1";
  $id= $_GET['id'];
  $query = mysqli_query($con, "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND x.req_id = '$id'");
  $fetch =mysqli_fetch_object($query);
?>

  <script> 
    var join = '<?php echo $fetch->date_join;?>'; 
    var today = '<?php echo date("Y-m-d"); ?>'; 

    let inTime = moment(join, 'YYYY-MM-DD');
    let outTime = moment(today, 'YYYY-MM-DD');
    let duration = moment.duration(outTime.diff(inTime));
     
    let diff = duration.format("y [years] M [month] d [days]");
</script>

<script>
   $(function () {
    $('#datepicker1,#datepicker2').datetimepicker({
      format:'YYYY-MM',
    });
  });
</script>

<!--------------------------Script for emi calculation--------------------------------------------------> 
<script>
    function monthDiff(d1, d2) {
        var months;
        months = (d2.getFullYear() - d1.getFullYear()) * 12;
        months -= d1.getMonth();
        months += d2.getMonth()+1;
        return months <= 0 ? 0 : months;
    }

    function cal() {
        d1 = new Date($( "#datepicker1" ).val());
        d2 = new Date($( "#datepicker2").val());
        var months= monthDiff(d1, d2);
        var emi= ($( "#l_amount" ).val())/months;
      if (isNaN(months)) months = 0;
      $("#month").val(months);
      if (isNaN(emi)) emi = 0;
         $("#emi").val(emi.toFixed());
    }
</script>
<script>
  jQuery(function($) {
  $('.datepicker1').datepicker( {
      changeMonth: true,
      changeYear: true,
      showButtonPanel: true,
      dateFormat: 'MM yy',
      onClose: function(dateText, inst) { 
          var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
          var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
          $(this).datepicker('setDate', new Date(year, month, 1));
          }
      });
  });
</script>
   
    <div id="page-wrapper">
      <section class="top-sec">
            <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Loan Request Details
                 <span class="float-right list_icon mt-1">
                     <a href="new_mngloc.php" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
           </div>
         </div>
         <div class="row">
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                   <div class="form-row">
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group"> 
                            <label>Name : </label>
                            <?php echo $fetch->fullname; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Department : </label>
                            <?php echo $fetch->dept_name; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Organisation : </label>
                            <?php echo $fetch->organisation; ?>                        
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Salary: </label>
                              <?php echo $fetch->salary; ?>                        
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Location: </label>
                            <?php echo $fetch->lname; ?>                      
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>DOJ : </label>
                            <?php echo date('d-m-Y', strtotime($fetch->doj)); ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Requested Amount:  </label>
                            <?php echo $fetch->l_amount; ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Request ID:</label>
                            <?php echo $fetch->req_id; ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Purpose:</label>
                            <?php echo $fetch->purpose; ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Status:</label>
                             <?php if($fetch->app_status == '6'){ echo 'Rejected';}elseif($fetch->status == '0'){echo 'Closed';}else{echo 'Active';} ?>
                         </div>
                      </div>
                   <div class="clearfix"></div>
                </form>
             </div>
          </div>
            <?php 
                $req_id= $_GET['id'];
                $reqidexist = mysqli_query($con, "SELECT req_id FROM hr_advanceloan_cheque_details WHERE req_id = '$req_id' ");
                if(mysqli_num_rows($reqidexist)>0)
                {
                  $bankdetailqry = mysqli_query($con , "SELECT bank_name , cheque_no , emi , tenure, approved_amount , start_month , end_month  FROM `hr_advanceloan_cheque_details`  WHERE req_id = '$req_id'");

                  $i=1;
                while($fetchbankdetails = mysqli_fetch_object($bankdetailqry)){
              ?>
              <!-- <div class="row"> -->
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
                      <h5 class="fw-bolder border-bottom">Bank Cheque Details:</h5>
                      <form name="form" method="post" class="forms-sample">
                         <div class="form-row">
                            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                               <div class="form-group"> 
                                  <label>Bank Name:</label>
                                  <?php echo $fetchbankdetails->bank_name; ?>                           
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                               <div class="form-group">
                                  <label>Cheque No: </label>
                                  <?php echo $fetchbankdetails->cheque_no; ?>                       
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                               <div class="form-group">
                                  <label>Tenure:</label>
                                  <?php echo $fetchbankdetails->tenure; ?>                       
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                               <div class="form-group">
                                  <label>EMI:</label>
                                   <?php echo $fetchbankdetails->emi; ?>                        
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                               <div class="form-group">
                                  <label>EMI Start Date :</label>
                                  <?php  
                                    $dates = explode('-', $fetchbankdetails->start_month);
                                    $t_date1 = $dates[1].'-'.$dates[0];
                                     echo $t_date1; 
                                  ?>                      
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                               <div class="form-group">
                                  <label>EMI End Date: </label>
                                  <?php  
                                    $dates = explode('-', $fetchbankdetails->end_month);
                                    $t_date1 = $dates[1].'-'.$dates[0];
                                     echo $t_date1; 
                                  ?>
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                               <div class="form-group">
                                  <label>Approved Amount:  </label>
                                  <?php echo $fetchbankdetails->approved_amount; ?>
                               </div>
                            </div>
                      </form>
                   </div> 
              <!-- </div> -->
            <?php $i++;} }?>
         <div class="row">
              <?php
                 $sessionid  = $_SESSION['ERP_SESS_ID'];
                 $created_by = $fetch->fullname_id;
                 $url = 'hr/loan_advance/loan_listing_approve_user.php?lo_type=pending';
                 $menuid = getMenuById($con,$url);
                 $deptid = getdeptid($con,$created_by);
                 $stage = $fetch->stage;
                 $status = $fetch->app_status;
                 $id =  $fetch->id;
                 $approval_date  = date("Y-m-d H:i:s"); 
                 $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
                 $empdtls = explode(',',$action_button_show);
                 if( $status != '3' && in_array($sessionid, $empdtls)){

                    $action_by   = $_SESSION['ERP_SESS_ID'];
                    $approval_sqry  = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
                    $getapproval=mysqli_fetch_object($approval_sqry);
                    $parent_id = $getapproval->id;
                    $financial_status = $getapproval->financial_status;
                    $cash_range = $getapproval->cash_range_req;

                      if($financial_status == '0'){
                         $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage' ORDER BY stage_no ASC LIMIT 1");
                        
                         $stage_count = mysqli_num_rows($approval_sqrydtls); 

                         $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);
                      } else if($financial_status == '1' && $cash_range == '1'){
                          $amount_fatch = mysqli_query($con,"SELECT * FROM fin_all_pay_request WHERE `id`='$allpayreqid'");

                          $amount_data = $getapproval=mysqli_fetch_object($amount_fatch);

                          $request_amount = $amount_data->payreq_amt;

                          $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage' ORDER BY stage_no ASC LIMIT 1");

                          $stage_count = mysqli_num_rows($approval_sqrydtls); 

                          $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);
                      }

              ?> 
         
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                  <div class="panel-heading clearfix p-1 bg-dark">
                     <div class="pull-left">
                        <div class="nav nav-pills">
                           <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approval</a>
                           <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a>
                           <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>

                           <?php if( $status != '4' && $status != '3' && in_array($sessionid, $empdtls)){ ?>
                            <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold "id="<?= $id; ?>">Hold</a>
                           <?php } ?>
                        </div>
                     </div>
                     <div class="panel-title pull-right p-0">
                        <div class="list_icon text-right">
                        </div>
                     </div>
                  </div>
                 <!-- /.panel-heading -->
                  <div class="panel-body p-1">
                     <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="approvel-pills">
                           <div class="row" id="approveform">
                            <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                       <input type="hidden" name="lo_id" id="lo_id" value="<?php echo $id=$_GET['view_id']; ?>">
                                       <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                       <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                       <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                       <input type="hidden" name="itemmsg" id="itemmsg" value="<?php echo $itemmsg; ?>">
                                        <?php if ($stage_count == '0') { ?>
                                          <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                               <label for="bank_name">Bank Name</label>
                                               <input type="text" name="bank_name" id="bank_name" class="form-control" autocomplete="off" placeholder="Bank Name" required>
                                            </div>
                                         </div>
                                         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                               <label for="cheque">Cheque No</label>
                                               <input type="text" name="cheque_no" id="cheque_no" class="form-control" autocomplete="off" placeholder="Cheuqe No" required>
                                            </div>
                                         </div>
                                         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                               <label for="approved_amount">Approved Amount</label  >
                                               <input type="text" name="approved_amount" id="l_amount" class="form-control" oninput="cal()" autocomplete="off" placeholder="Approve Amount" required>
                                            </div>
                                         </div>
                                         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                              <label for="start_month">Start Month</label>
                                              <div class="input-group date">
                                                 <input type="text" name="start_month" id="datepicker1" class="form-control"  autocomplete="off" ><span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                              </div>
                                            </div>
                                         </div>
                                         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                              <label for="end_month">End Month</label>
                                              <div class="input-group date">
                                               <input type="text" name="end_month" id="datepicker2" onblur="cal()" class="form-control"  autocomplete="off"><span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                              </div>
                                            </div>
                                         </div>
                                         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                               <label for="tenure">Tenure</label>
                                               <input type="text" name="month" id="month"  class="form-control"  autocomplete="off" placeholder="Tenure" required readonly>
                                            </div>
                                         </div>
                                         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                               <label for="emi">EMI</label>
                                               <input type="text" name="emi" id="emi"  class="form-control"  autocomplete="off" placeholder="EMI" required readonly>
                                            </div>
                                         </div>
                                        <?php } ?>
                                         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                               <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                            </div>
                                         </div>
                                         <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                            <input type="button" name="approvesubmit" id="approvesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder" >
                                         </div>
                                    </div>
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
                            <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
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
                            <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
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
                            <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                      <label for="cancel_rf"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                      <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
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
                 <!-- /.panel-body -->
               </div>
            </div>

         <?php }?>       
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
                              <div class="panel-body p-0">
                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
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
                                           $id = $_GET['view_id'];
                                           $query_action = mysqli_query($con , "SELECT * FROM  hr_advanceloan_request_history WHERE lo_id = '$id' ORDER BY `id` DESC");
                                         
                                           $i=1;
                                            while($fatch=mysqli_fetch_object($query_action)){
                                      
                                            ?>
                                          <tr>
                                             <td><?php echo $i;?></td>
                                             <td class="text-warning2 fw-bolder">
                                               <?php
                                                if($fatch->app_status == 4){ echo "Hold";
                                                   }else if($fatch->app_status == 6){ echo "Reject";
                                                   }else if($fatch->app_status == 3){ echo "Recheck Request";
                                                }else if($fatch->app_status == 0){ echo " Request Raised ";
                                                   } else{
                                                  echo $fatch->stage_remark; }?>
                                            
                                             </td>
                                             <td>
                                                <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->action_by'");
                                          
                                                 $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                             <td><?php echo date('d-m-Y H:i:s', strtotime($fatch->created_on)); ?> </td>
                                             <td><?php echo $fatch->msg;?></td>
                                             <td><?php echo $fatch->ip_add;?></td>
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
        </div>
      </section>
   </div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<?php
   $sessionid = $_SESSION['ERP_SESS_ID'];
   $url = 'hr/loan_advance/loan_listing_approve_user.php?lo_type=pending';
   $menuid = getMenuById($con,$url);// provide menu id   
   $sql = mysqli_query($con, "SELECT * FROM `hr_advanceloan_request` WHERE `id`=".$id );
   $fetch = mysqli_fetch_object($sql);
   $status = $fetch->app_status;
?>

<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });

</script>



<script>

   $(document).ready(function() {
      $('#approvesubmit').click(function() {
          var msg             = $('#message').val();
          var lo_id           = $('#lo_id').val();
          var menu_id         = $('#menu_id').val();
          var status          = $('#status').val();
          var stageno         = $('#stage').val();
          var action          = 'approve';
          var stage_count     = <?php echo $stage_count; ?>;
          var bank_name       = $('#bank_name').val();
          var cheque_no       = $('#cheque_no').val();
          var approved_amount = $('#l_amount').val();
          var emi             = $('#emi').val();
          var tenure          = $('#month').val();
          var start_month     = $('#datepicker1').val();
          var end_month       = $('#datepicker2').val();

          // alert("msg: " + msg + "\nbank_name: " + bank_name + "\ncheque_no: " + cheque_no + "\napproved_amount: " + approved_amount + "\nemi: " + emi + "\ntenure: " + tenure + "\nstart_month: " + start_month + "\nend_month: " + end_month);


          if (stage_count == '0') {
              if (msg == '' || bank_name == '' || cheque_no == '' || approved_amount == '' || emi == '' || tenure == '' || start_month == '' || end_month == '') {
                  $('#emessage').html("Enter All Required field!");
                  $('#errormessage').show().delay(3000).fadeOut();
                  return false;
              } else {
                  $.ajax({
                      url: "loan_approval_function.php",
                      data: { msg: msg, lo_id: lo_id, menu_id: menu_id, action: action, status: status, stageno: stageno, bank_name: bank_name, cheque_no: cheque_no, approved_amount: approved_amount, emi: emi, tenure: tenure, start_month: start_month, end_month: end_month },
                      type: 'POST',
                      success: function(data) {
                          alert('Approved successfully!!');
                          document.location.href= document.referrer; return false;
                      }
                  });
              }
          } else {
              if (msg == '') {
                  $('#emessage').html("Enter Message!");
                  $('#errormessage').show().delay(3000).fadeOut();
                  return false;
              } else {
                  $.ajax({
                      url: "loan_approval_function.php",
                      data: { msg: msg, lo_id: lo_id, menu_id: menu_id, action: action, status: status, stageno: stageno },
                      type: 'POST',
                      success: function(data) {
                          alert('Approved successfully!!');
                          document.location.href= document.referrer; return false;
                          // console.log(data)
                      }
                  });
              }
          }
      });

      $('#rechecksubmit').click(function() {
         var msg = $('#recheckmessage').val();
         var lo_id = $('#lo_id').val();
         var menu_id = $('#menu_id').val();
         var status  = $('#status').val();
         var stageno = $('#stage').val();
         var actionrecheck = 'recheck';
         //alert(msg);
         if (msg == '') {
            $('#recheckemessage').html(" Enter Message !");
            $('#recheckerrormessage').show().delay(3000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "loan_approval_function.php",
               data: {msg:msg,lo_id:lo_id,menu_id:menu_id,actionrecheck:actionrecheck,status:status,stageno:stageno},     
               type: 'POST',
               success: function(data) {
                  console.log(data);
                   alert('Rechecked successfully!!');
                    document.location.href= document.referrer; return false;   
               }
            });
         }
      });
      $('#cancelsubmit').click(function() {
         var msg = $('#cancelmessage').val();
         var lo_id = $('#lo_id').val();
         var menu_id = $('#menu_id').val();
         var status = $('#status').val();
         var stageno = $('#stage').val();
         var actioncancel = 'cancel';
         //alert(stageno);
         if (msg == '') {
            $('#cancelemessage').html(" Enter Message !");
            $('#cancelerrormessage').show().delay(3000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "loan_approval_function.php",
               data: {msg:msg,lo_id:lo_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno},
               type: 'POST',
               success: function(data) {
                  alert('cancelled!!');
                   document.location.href= document.referrer; return false;
                  // console.log(data);
               }
            });
         } 
      });
      $('#holdsubmit').click(function() {
            var msg = $('#holdmessage').val();
            var lo_id = $('#lo_id').val();
            var menu_id = $('#menu_id').val();
            var status = $('#status').val();
            var stageno = $('#stage').val();
            var actionhold = 'hold';
           // alert(menu_id);
            if (msg == '') {
               $('#holdemessage').html(" Enter Message !");
               $('#holderrormessage').show().delay(3000).fadeOut();
               return false;
            } else {
               $.ajax({
                  url: "loan_approval_function.php",
                  data: {msg:msg,lo_id:lo_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno},
                  type: 'POST',
                  success: function(data) {
                      alert('hold successfully!!');
                      document.location.href= document.referrer; return false;
                  }
               });
            }
        });
    });
</script>

 


