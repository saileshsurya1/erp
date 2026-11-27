<?php require_once('../../config.php'); 
 require_once '../../new_header.php';
 include_once('../../workflownotif.php');
 include_once('../../approvalmatrixfunction.php');
?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url = 'hr/WFH/hr_wfh_list.php';
$menuid = getMenuById($con,$url);// provide menu id   

$id=$_GET['id'];

$sql = mysqli_query($con, "SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname from hr_wfh_emp_details x left join hr_employee_service_register y on x.mstr_emp_id=y.id left join mstr_emp z on x.mstr_emp_id=z.id WHERE x.id =".$id );
$fetch = mysqli_fetch_object($sql);
$status = $fetch->status;
        
?>
<script>
$(document).ready(function() {
   $('#approvesubmit').click(function() {
      var msg = $('#message').val();
      //alert(msg);
      var wfh_id = $('#wfh_id').val();
      var menu_id = $('#menu_id').val();
      var status = $('#status').val();
      var stageno = $('#stage').val();
      var rec_stage = $('#reconcile_stage').val();
      var rec_status = $('#reconcile_status').val();
      var reconcileaction = 'approve';
      //alert(msg);
      if (msg == '') {
         $('#emessage').html(" Enter Message !");
         $('#errormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "function.php",
            data: {msg:msg,wfh_id:wfh_id,menu_id:menu_id,reconcileaction:reconcileaction,rec_stage:rec_stage,rec_status:rec_status,status:status,stageno:stageno},
            type: 'POST',
            success: function(data) {
               console.log(data);
                alert('Approved successfully!!');
                document.location.href='hr_wfh_list.php';
            }
         });
      }
   });
   $('#rechecksubmit').click(function() {
      var msg = $('#recheckmessage').val();
      var wfh_id = $('#wfh_id').val();
      var menu_id = $('#menu_id').val();
      var status = $('#status').val();
      var stageno = $('#stage').val();
      var reconcilerecheck = 'recheck';
      if (msg == '') {
         
         $('#recheckemessage').html(" Enter Message !");
         $('#recheckerrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "function.php",
            data: {msg:msg,wfh_id:wfh_id,menu_id:menu_id,reconcilerecheck:reconcilerecheck,status:status,stageno:stageno},
            type: 'POST',
            success: function(data) {
                alert('Rechecked successfully!!');
                document.location.href='hr_wfh_list.php';
            }
         });
      }
   });
   $('#cancelsubmit').click(function(e) {
      var msg = $('#cancelmessage').val();
      var wfh_id = $('#wfh_id').val();
      var menu_id = $('#menu_id').val();
      var status = $('#status').val();
      var stageno = $('#stage').val();
      var reconcilecancel = 'cancel';
     // alert(menu_id);
      if (msg == '') {
        
         $('#cancelemessage').html(" Enter Message !");
         $('#cancelerrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "function.php",
            data: {msg:msg,wfh_id:wfh_id,menu_id:menu_id,reconcilecancel:reconcilecancel,status:status,stageno:stageno},
            type: 'POST',
            success: function(data) {
                alert('cancelled!!');
                document.location.href='hr_wfh_list.php';
            }
         });
      }
   });
   $('#holdsubmit').click(function() {
      var msg = $('#holdmessage').val();
      var wfh_id = $('#wfh_id').val();
      var menu_id = $('#menu_id').val();
      var status = $('#status').val();
      var stageno = $('#stage').val();
      var reconcilehold = 'hold';
     // alert(menu_id);
      
      if (msg == '') {
         $('#holdemessage').html(" Enter Message !");
         $('#holderrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "function.php",
            data: {msg:msg,wfh_id:wfh_id,menu_id:menu_id,reconcilehold:reconcilehold,status:status,stageno:stageno},
            type: 'POST',
            success: function(data) {
                alert('hold successfully!!');
                document.location.href='hr_wfh_list.php';
            }
         });
      }
   });
});
</script>
 <div id="page-wrapper">
     <section class="top-sec">
         <div class="row">
            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-3">
               <h4 class="">WFH View Page</h4>
              </div>
              <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                 <h6 class="fw-bolder m text-center text-danger">* Kindly don't refresh the page while Entering the Details.</h6>
              </div>
              <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                 <div class="list_icon text-right mt-1">
                     <a href="hr_wfh_list.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                   </div>
              </div>
           </div>
           <div class="row">
         
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                   <h5 class="fw-bolder border-bottom">Basic:</h5>
                   <form name="form" method="post" class="forms-sample">
                      <div class="form-row mt-1">
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">Employee Name : </label>
                               <?php echo $fetch->fullname; ?>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Department : </label>
                              <?php  
                              $dept_id=$fetch->dept_id;
                              $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id='$dept_id' and id !=0");
                                $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">Location : </label>
                               <?php  
                              $location_id=$fetch->loc_id;
                              $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id='$location_id' and id !=0");
                              $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?>
                            </div>
                         </div>
                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Department Head : </label>
                               <?php  
                              $dept_head=$fetch->dep_head;
                              $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
                              $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="date">Reporting Authoity : </label>
                               <?php  
                              $reporting_person=$fetch->ra;
                              $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$reporting_person'");
                              $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="customer_id">Designation : </label>
                               <?php echo $fetch->designation;?>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_date">WFH From Date : </label>
                               <?php echo $fetch->from_dt; ?>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="customer_id">WFH to Date : </label>
                               <?php echo $fetch->to_dt; ?>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="enter_by">Employee Code :</label>
                               <?php echo $fetch->employee_id; ?>
                            </div>
                         </div>
                      </div>
                        <h5 class="fw-bolder border-bottom">Reconsile Details:</h5>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">WFH From Date : </label>
                               <?php echo $fetch->from_dt; ?>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">WFH to Date : </label>
                                <?php echo $fetch->to_dt; ?>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">No. of days extend : </label>
                            </div>
                         </div>
                   </form>
                </div>
              <!-- table Design -->
              <?php
                 $sessionid = $_SESSION['ERP_SESS_ID']; 
                 $url = 'hr/WFH/hr_wfh_list.php';
                 $menuid = getMenuById($con,$url);
                 $stage = $fetch->reconcile_stage;
                 $status = $fetch->reconcile_status;
                 $deptid = getdeptid($con, $sessionid);
                 $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'');
                 $empdtls = explode(',',$action_button_show);
                 //print_r($sessionid);
                  if($status != '4' && $status != '3' && in_array($sessionid, $empdtls)){
               ?>  
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                  <div class="panel-heading clearfix p-1 bg-dark">
                      <div class="pull-left">
                           <div class="nav nav-pills">
                           <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approal</a>
                           <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a>
                           <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                           <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold "id="<?= $id; ?>">Hold</a>
                        </div>
                     </div>

                      <div class="panel-title pull-right p-0">
                        <div class="list_icon text-right">
                             <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                             <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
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
                                     <input type="hidden" name="wfh_id" id="wfh_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                    <input type="hidden" name="reconcile_status" id="reconcile_status" value="<?php echo $status; ?>">
                                    <input type="hidden" name="reconcile_stage" id="reconcile_stage" value="<?php echo $stage; ?>">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                    <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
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
                                     <textarea class="form-control" name="message" id="recheckmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="submit" name="rechecksubmit" id="rechecksubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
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
                              <label for="cancel_rf"><h5 class="fw-bolder m-0">Reject Reason</h5></label>
                              <textarea class="form-control" name="message" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                           </div>
                        </div>
                         <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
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
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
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
                  <!-- /.panel-body -->
            </div>
         </div>
            <?php }?>
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="chat-panel panel panel-default">
                <div class="panel-heading bg-dark">
                   <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approver action message:</h5>
                </div>
                   <!-- /.panel-heading -->
                        <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> -->
                 <div class="table-responsive">
                     <table class="table table-striped table-bordered table-hover">
                        <thead>
                           <tr class="bg-success">
                              <th style="width: 73px;">Sl.NO</th>
                              <th>Status</th>
                              <th>Name</th>
                              <th>Operation Date</th>
                              <th>Message</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                            $query_action = mysqli_query($con , "SELECT * FROM hr_wfh_reconcile_msg WHERE wfh_id = '$id' ORDER BY `id` DESC");
                            //echo "SELECT * FROM hr_arrear_mstr_dtls WHERE arrear_mstr_id = '$id' ORDER BY `id` DESC";
                           $i=1;
                            while($fatch=mysqli_fetch_object($query_action)){
                                            
                           ?>
                           <tr>
                              <td><?php echo $i;?></td>
                              <td class="text-warning2 fw-bolder"><?php if(($fatch->appr_status) == 2 || ($fatch->appr_status) == 1){
                                 echo "Approved";
                                 }else if($fatch->appr_status == 4){ echo "Hold";
                                 }else if($fatch->appr_status == 6){ echo "Reject";
                                 }else if($fatch->appr_status == 3){ echo "Recheck Request";
                              }else if($fatch->appr_status == 0){ echo " pending";
                                 }?></td>
                              <td><?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->msg_by'");
                                 $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                              <td><?php echo $fatch->created_on;?></td>
                              <td><?php echo $fatch->msg;?></td>
                           </tr>
                           <?php $i++; } ?>
                        </tbody>
                     </table>
                  </div>
              </div>
           </div>
        </div>
      <!-----------------Collapsible Panel: ------------->
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <div class="chat-panel panel panel-default">
             <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Modification Trail:</h5>
             </div>
                   <!-- /.panel-heading -->
                        <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> -->
              <div class="table-responsive">
                  <table class="table table-striped table-bordered table-hover">
                     <thead>
                        <tr class="bg-success">
                           <th style="width: 73px;">Sl.NO</th>
                           <th>Status</th>
                           <th>Name</th>
                           <th>Operation Date</th>
                           <th>Message</th>
                        </tr>
                     </thead>
                     <tbody>
                        <tr>
                           <td></td>
                           <td class="text-warning2 fw-bolder"></td>
                           <td></td>
                           <td></td>
                           <td></td>
                        </tr>
                     </tbody>
                  </table>
               </div>
           </div>
        </div>
     </div>
  </section>
</div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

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
</script>



 



 



