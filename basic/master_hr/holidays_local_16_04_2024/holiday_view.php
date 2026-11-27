<?php
    require_once('../../auth.php'); 
    require_once('../../config.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    date_default_timezone_set("Asia/Kolkata");
    require_once '../../new_header.php' ;
?>
<?php
if(isset($_GET['view_id'])){
  $hldy_id = $_GET['view_id'];
  $unique_id = $_GET['unique'];
  //echo  $hldy_id;   

}
 $sql = mysqli_query($con,"SELECT x.*,y.lname FROM hr_holidays x,hr_location y WHERE x.id ='$hldy_id' AND x.office=y.id");
 $fetch = mysqli_fetch_object($sql);
?>
   
    <div id="page-wrapper">
      <section class="top-sec">
            <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Holiday List 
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
                          <input type="hidden" class="form-control" name="year" placeholder="Enter Year" id="year" value="<?php echo $fetch->year;?>" autocomplete="off" readonly>
                            <label for="Year">Year:</label>
                               <?php echo $fetch->year;?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                         <div class="form-group">
                            <label for="cmpny_nme">Office:</label>
                            <?php echo $fetch->lname;?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4" >
                        <div class="form-group" id="sd">
                          <button type="button" class="btn btn-primary btn-xs">sundays</button>
                        </div>
                      </div>

                      <div class="modal fade" id="myModal">
                        <div class="modal-dialog modal-lg">
                          <div class="modal-content">
                              <div class="bg-primary modal-header">
                                  <h4 class="modal-title text-center"></h4>
                              </div>
                              <div class="modal-body bg-dark" id="modalContent"></div>
                              <div class="bg-primary modal-footer">
                                  <button type="button" class="btn btn-bitbucket" data-dismiss="modal">Close</button>
                              </div>
                          </div>
                        </div>
                      </div>
                   </div>
                   <div class="clearfix"></div>
                </form>
             </div>
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="border-bottom fw-bolder">Common Holidays :</h4>
                <div class="table-responsive">
                   <table class="table table-striped table-bordered table-hover">
                      <thead>
                         <tr class="bg-dark">
                            <th>DATE</th>
                            <th>DAY</th>
                            <th>PROGRAM</th>
                         </tr>
                      </thead>
                      <tbody>
                         <?php
                            $sql_common = mysqli_query($con,"SELECT * FROM hr_common_holidays WHERE unique_id='$unique_id' ORDER BY dated");
                            while($fetch_common = mysqli_fetch_object($sql_common)){
                          ?>
                         <tr>
                            <th><?php echo $fetch_common->dated;?></th>
                            <th><?php echo $fetch_common->day;?></th>
                            <th><?php echo $fetch_common->program;?></th>
                         </tr>
                         <?php } ?>
                      </tbody>
                   </table>
                </div>
             </div>
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="border-bottom fw-bolder">Additional Holidays :</h4>
                <div class="table-responsive">
                   <table class="table table-striped table-bordered table-hover">
                      <thead>
                         <tr class="bg-dark">
                            <th>DATE</th>
                            <th>DAY</th>
                            <th>PROGRAM</th>
                         </tr>
                      </thead>
                      <tbody>
                         <?php
                            $sql_add = mysqli_query($con,"SELECT * FROM hr_addional_holidays WHERE holiday_id='$hldy_id' ORDER BY dated");
                            while($fetch_add = mysqli_fetch_object($sql_add)){
                          ?>
                         <tr>
                            <th><?php echo $fetch_add->dated;?></th>
                            <th><?php echo $fetch_add->day;?></th>
                            <th><?php echo $fetch_add->program;?></th>
                         </tr>
                         <?php } ?>
                      </tbody>
                   </table>
                </div>
             </div>
         </div>
         <div class="row">
              <?php
                 $created_by = $fetch->created_by;
                 $url = 'master_hr/holidays/holiday_master_all.php';
                 $menuid = getMenuById($con,$url);
                 $deptid = getdeptid($con,$created_by);
                 $stage = $fetch->stage;
                 $status = $fetch->app_status;
                 $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
                 $empdtls = explode(',',$action_button_show);
                 if( $status != '3' && in_array($sessionid, $empdtls)){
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
                            <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <input type="hidden" name="lo_id" id="lo_id" value="<?php echo $id=$hldy_id; ?>">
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
                                           $query_action = mysqli_query($con , "SELECT * FROM  hr_holidays_history WHERE lo_id = '$hldy_id' ORDER BY `id` DESC");
                                         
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
   $url = 'master_hr/holidays/holiday_master_all.php';
   $menuid = getMenuById($con,$url);// provide menu id   
   $id=$hldy_id;
   $sql = mysqli_query($con, "SELECT * FROM `hr_holidays` WHERE `id`=".$id );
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
               url: "holiday_approval_function.php",
               data: {msg:msg,lo_id:lo_id,menu_id:menu_id,action:action,status:status,stageno:stageno},
               type: 'POST',
               success: function(data) {
                   alert('Approved successfully!!');
                   document.location.href='holiday_master_pending.php?lo_type=pending';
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
               url: "holiday_approval_function.php",
               data: {msg:msg,lo_id:lo_id,menu_id:menu_id,actionrecheck:actionrecheck,status:status,stageno:stageno},     
               type: 'POST',
               success: function(data) {
                  console.log(data);
                   alert('Rechecked successfully!!');
                    document.location.href='holiday_master_pending.php?lo_type=pending';   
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
               url: "holiday_approval_function.php",
               data: {msg:msg,lo_id:lo_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno},
               type: 'POST',
               success: function(data) {
                  alert('cancelled!!');
                   document.location.href='holiday_master_pending.php?lo_type=pending';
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
                  url: "holiday_approval_function.php",
                  data: {msg:msg,lo_id:lo_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno},
                  type: 'POST',
                  success: function(data) {
                      alert('hold successfully!!');
                      document.location.href='holiday_master_pending.php?lo_type=pending';
                  }
               });
            }
         });
      });
</script>

 <script>
     $(document).ready(function(){
          // Function to fetch and display Sundays
          function showSundays(year) {
              $.ajax({
                  url: 'year_sunday.php',
                  data: {year: year},
                  type: 'POST',
                  success: function(bat){
                      var sd = $.trim(bat);

                      // Show the Sundays in a Bootstrap modal
                      $('#myModal').modal('show');
                         // Update modal title with the selected year
                $('#myModal .modal-title').html("Number of Sundays in year " + year);
                      $('#modalContent').html(sd);
                  }
              });
          }

           // Event listener for the "sunday" button
            $('#sd button').click(function(){
                var year = $('#year').val();
                if (year === '') {
                    alert('Please enter the year');
                    $('#year').focus(); // Set focus to the year input field
                } else {
                    // Call the function to fetch and display Sundays
                    showSundays(year);
                }
            });

          // Event listener for the year input field blur
          $('#year').blur(function(){
              var yr = $(this).val();
              if(yr !== ''){
                  // Do something if needed
                  console.log('Year is not empty. Do something here.');
              }
          });

          // Form submission validation
          $('form').submit(function(e){
              var year = $('#year');
              var office = $('#office_name');

              if (year.val() === '') {
                  alert('Year cannot be blank');
                  year.focus(); // Set focus to the year input field
                  e.preventDefault();
                  return;
              }

              if (office.val() === '') {
                  alert('Office must be selected');

                  // Use .select2('open') to open the select2 dropdown
                  $('#office_name').select2('open');

                  e.preventDefault();
              }
          });
      });
  </script>



