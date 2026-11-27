<?php
    require_once('../../auth.php'); 
    require_once('../../config.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    date_default_timezone_set("Asia/Kolkata");
    require_once '../../new_header.php' ;
?>
<?php    
      $id = $_GET['view_id'];
      $sql = mysqli_query($con,"SELECT * FROM  hr_leave_app x WHERE id='$id'");
      $fetch = mysqli_fetch_object($sql);
            //--------------------------Fetching data from emoployee service register.
        $eid=$fetch->name;// Here eid means employ's mstr_emp table id.
        
        $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eid'");
        $res = mysqli_fetch_object($qry);
        $a = $res->mstr_ref_id;
        if($a == 0){
      
      $ftchfrmsrvc = mysqli_query($con, "SELECT x.id, x.fullname,z.dept_name, k.lname, y.reporting_person,o.organisation FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k ,prj_organisation o WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=o.id AND x.id='$eid'");
       $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
          
        } else {
          
      $ftchfrmsrvc = mysqli_query($con, "SELECT x.id, x.fullname,y.dept_head,z.dept_name, k.lname, y.reporting_person,o.organisation FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k,prj_organisation o WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=o.id AND y.ref_id='$a'");
     $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
  
   
        }
        
        //query to fetch master data
  ?>
   
    <div id="page-wrapper">
      <section class="top-sec">
            <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Leave Details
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
                            <?php echo $mstrdata->fullname;?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Department : </label>
                            <?php echo $mstrdata->dept_name; ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Organisation : </label>
                            <?php echo $mstrdata->organisation; ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Reporting Person : </label>
                            <?php 
                              $dhead = $mstrdata->reporting_person;
                              $deph_name=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$dhead'");
                              $deph_namers=mysqli_fetch_object($deph_name);
                              echo $deph_namers->fullname;
                            ?>                        
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Location: </label>
                            <?php echo $mstrdata->lname; ?>                        
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Leave Type : </label>
                            <?php  echo $fetch->lv_type; ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>From Date:  </label>
                            <?php echo date('d-m-Y', strtotime($fetch->from_date)); ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>To Date: </label>
                            <?php echo date('d-m-Y', strtotime($fetch->to_date)); ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Type: </label>
                            <?php echo $fetch->type; ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Leave Duration: </label>
                             <?php echo $fetch->lv_duration; ?>                        
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Full Day: </label>
                            <?php echo $fetch->fullday; ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Half Day: </label>
                            <?php echo $fetch->halfday; ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Leave Balance: </label>
                            <?php echo $fetch->lv_balance; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Total Leave Apply: </label>
                            <?php echo $fetch->t_lv_apply; ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>No. Of Paid Leave: </label>
                            <?php echo $fetch->no_of_paid; ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>No. Of Unpaid Leave: </label>
                            <?php echo $fetch->no_of_unpaid; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label>Reason Of Leave: </label>
                            <?php echo $fetch->res_of_lv; ?>                        
                         </div>
                      </div>
                   </div>
                   <div class="clearfix"></div>
                </form>
             </div>
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="border-bottom fw-bolder">Leave Applied:-</h4>
                <div class="table-responsive">
                   <table class="table table-striped table-bordered table-hover">
                      <thead>
                         <tr class="bg-dark">
                            <th>Sl.No</th>
                            <th>Date</th>
                            <th>Full Day</th>
                            <th>1sthalf</th>
                            <th>2ndhalf</th>
                         </tr>
                      </thead>
                      <tbody>
                         <?php
                          $i = 1;
                          $sql_applied = mysqli_query($con,"SELECT * FROM hr_chk_leave WHERE unique_id='$fetch->unique_id'");
                          while($fetch_applied = mysqli_fetch_object($sql_applied)){
                          ?>
                            <tr>
                              <td><?php echo $i;?></td>
                              <td><?php echo date('d-m-Y', strtotime($fetch_applied->dated));?></td>
                               <td><?php echo $fetch_applied->fullday; if($fetch_applied->fullday !='' && $fetch_applied->cancel_status == '1'){echo"<b style='color:red;'>&nbsp&nbsp(Canceled)</b>";}?></td>
                              <td><?php echo $fetch_applied->first_half;if($fetch_applied->first_half !='' && $fetch_applied->cancel_status == '1'){echo"<b style='color:red;'>&nbsp&nbsp(Canceled)</b>";}?></td>
                              <td><?php echo $fetch_applied->second_half;if($fetch_applied->second_half !='' && $fetch_applied->cancel_status == '1'){echo"<b style='color:red;'>&nbsp&nbsp(Canceled)</b>";}?></td>
                            </tr>
                          <?php $i++;} ?>
                      </tbody>
                   </table>
                </div>
             </div>
             <div>
                <?php if($fetch->reject_msg != ''){ ?>
                <label style="color:red;">Reason for Rejection : </label>
                <div style="justify-content: center;"><?php echo $fetch->reject_msg;?></div>
                <?php } ?>
              </div>
         </div>
         <div class="row">
              <?php
                 $created_by = $fetch->created_by;
                 $url = 'hr/leave/leave_apply_list_all.php';
                 $menuid = getMenuById($con,$url);
                 $deptid = getdeptid($con,$created_by);
                 $stage = $fetch->stage;
                 $status = $fetch->first_approve_status;
                 $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
                 $empdtls = explode(',',$action_button_show);
                 if( $status != '3' && $status != '7' && in_array($sessionid, $empdtls)){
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
                           <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                           <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                        </div>
                     </div>
                  </div>
                 <!-- /.panel-heading -->
                  <div class="panel-body p-1">
                     <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="approvel-pills">
                           <div class="row" id="approveform">
                            <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <input type="hidden" name="lo_id" id="lo_id" value="<?php echo $id=$_GET['view_id']; ?>">
                                       <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                       <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                       <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                       <input type="hidden" name="itemmsg" id="itemmsg" value="<?php echo $itemmsg; ?>">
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
                                           $query_action = mysqli_query($con , "SELECT * FROM  hr_leave_app_history WHERE lv_id = '$id' ORDER BY `id` DESC");
                                         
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
   $url = 'hr/leave/leave_apply_list_all.php';
   $menuid = getMenuById($con,$url);// provide menu id   
   $sql = mysqli_query($con, "SELECT * FROM `hr_leave_app` WHERE `id`=".$id );
   $fetch = mysqli_fetch_object($sql);
   $status = $fetch->first_approve_status;
?>

<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });

</script>



<script>
      $(document).ready(function() {
      $('#approvesubmit').click(function() {
         var msg     = $('#message').val();
         var lo_id = $('#lo_id').val();
         var menu_id = $('#menu_id').val();
         var status  = $('#status').val();
         var stageno = $('#stage').val();
         var action  = 'approve';
         //alert(msg);
         if (msg == '') {
            $('#emessage').html(" Enter Message !");
            $('#errormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "leave_apply_approval_function.php",
               data: {msg:msg,lo_id:lo_id,menu_id:menu_id,action:action,status:status,stageno:stageno},
               type: 'POST',
               success: function(data) {
                   alert('Approved successfully!!');
                   document.location.href='leave_apply_list_pending.php?lo_type=pending';
                   // console.log(data)  
               }
            });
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
            $('#recheckerrormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "leave_apply_approval_function.php",
               data: {msg:msg,lo_id:lo_id,menu_id:menu_id,actionrecheck:actionrecheck,status:status,stageno:stageno},     
               type: 'POST',
               success: function(data) {
                  console.log(data);
                   alert('Rechecked successfully!!');
                    document.location.href='leave_apply_list_pending.php?lo_type=pending';   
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
            $('#cancelerrormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "leave_apply_approval_function.php",
               data: {msg:msg,lo_id:lo_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno},
               type: 'POST',
               success: function(data) {
                  alert('cancelled!!');
                   document.location.href='leave_apply_list_pending.php?lo_type=pending';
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
               $('#holderrormessage').show().delay(6000).fadeOut();
               return false;
            } else {
               $.ajax({
                  url: "leave_apply_approval_function.php",
                  data: {msg:msg,lo_id:lo_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno},
                  type: 'POST',
                  success: function(data) {
                      alert('hold successfully!!');
                      document.location.href='leave_apply_list_pending.php?lo_type=pending';
                  }
               });
            }
         });
      });
</script>

 


