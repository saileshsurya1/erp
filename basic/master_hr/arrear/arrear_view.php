<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
$createdby = $_SESSION['ERP_SESS_ID'];
?>
<?php require_once '../../new_header.php' ?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url = "master_hr/arrear/arrear_list.php";
$menuid = getMenuById($con,$url);// provide menu id   
$id=$_GET['id'];
$sql = mysqli_query($con, "SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal, d.fullname,e.fullname as pending,f.approval_date from hr_arrear_mstr a left join master_type_dtls b on a.arrear_id=b.id left join master_type_dtls c on a.arrear_calculation_id=c.id left join mstr_emp d on a.created_by=d.id left join hr_arrear_mstr_dtls f on a.id=f.id left join mstr_emp e on a.stage_no=e.id WHERE a.id =".$id );
$fetch  = mysqli_fetch_object($sql);
$status = $fetch->status;
?>
<script>
$(document).ready(function() {
   $('#approvesubmit').click(function() {
      var msg = $('#message').val();
      var arrear_id = $('#arrear_id').val();
      var menu_id = $('#menu_id').val();
      var status = $('#status').val();
      var stageno = $('#stage').val();
      var action = 'approve';
      //alert(msg);
      if (msg == '') {
         $('#emessage').html(" Enter Message !");
         $('#errormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "function.php",
            data: {msg:msg,arrear_id:arrear_id,menu_id:menu_id,action:action,status:status,stageno:stageno},
            type: 'POST',
            success: function(data) {
                //alert('Approved successfully!!');
                document.location.href='arrear_list.php';
            }
         });
      }
   });

$('#rechecksubmit').click(function() {
      var msg = $('#recheckmessage').val();
      var arrear_id = $('#arrear_id').val();
      var menu_id = $('#menu_id').val();
      var actionrecheck = 'recheck';
      if (msg == '') {
         
         $('#recheckemessage').html(" Enter Message !");
         $('#recheckerrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "function.php",
            data: {msg:msg,arrear_id:arrear_id,menu_id:menu_id,actionrecheck:actionrecheck},
            type: 'POST',
            success: function(data) {
                //alert('Rechecked successfully!!');
                document.location.href='arrear_list.php';
            }
         });
      }
   });
$('#cancelsubmit').click(function(e) {
   e.preventDefault();
      var msg = $('#cancelmessage').val();
      var arrear_id = $('#arrear_id').val();
      var menu_id = $('#menu_id').val();
      var status = $('#status').val();
      var stageno = $('#stage').val();
      var actioncancel = 'cancel';
     // alert(menu_id);
      if (msg == '') {
        
         $('#cancelemessage').html(" Enter Message !");
         $('#cancelerrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "function.php",
            data: {msg:msg,arrear_id:arrear_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno},
            type: 'POST',
            success: function(data) {
                //alert('cancelled!!');
                document.location.href='arrear_list.php';
            }
         });
      }
   });
$('#holdsubmit').click(function() {
      var msg = $('#holdmessage').val();
      var arrear_id = $('#arrear_id').val();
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
            url: "function.php",
            data: {msg:msg,arrear_id:arrear_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno},
            type: 'POST',
            success: function(data) {
                //alert('hold successfully!!');
                document.location.href='arrear_list.php';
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
                  <h4 class="">ARREAR VIEW</h4>
              </div>
              <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                 <h6 class="fw-bolder m text-center text-danger">* Kindly don't refresh the page while Entering the Details.</h6>
              </div>
              <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                 <div class="list_icon text-right mt-1">
                     <a href="arrear_list.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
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
                            <label for="arrear">Arrear Name:</label>
                             <?php echo $fetch->mstr_type_value; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Arrear Calculation On:</label>
                              <?php echo $fetch->arrear_cal; ?>                            
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Applicable Date:</label>
                             <?php echo $fetch->applicable_date; ?>                       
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
                            <label for="date">Approval Date:</label>
                              <?php echo $fetch->approval_date ; ?>                        
                         </div>
                      </div>
                      <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="designation">Raised By:</label>
                              <?php 
                          if(isset($_GET['id']))
                          { 
                            $emp_nm = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$created_by."' ");
                            $fetch_emp_nm=mysqli_fetch_object($emp_nm);
                            echo $fetch_emp_nm->fullname; 
                          } 
                          else 
                          {
                            $emp_nm = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch->created_by."' ");
                            $fetch_emp_nm=mysqli_fetch_object($emp_nm);
                            echo $fetch_emp_nm->fullname; 
                          } 
                          ?>                          
                         </div>
                      </div> -->
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Created On:</label>
                        <?php echo $fetch->created_on ; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="status" >Status:</label>
                  <td>
                      <?php
                       if($fetch->status == 1){
                        echo "Approved";
                     }else if($fetch->status == 2 || $fetch->status == 0){ 
                        echo "Pending For Approve";
                     }else if($fetch->status == 4){
                        echo "Hold";
                     }else if($fetch->status == 6){
                        echo "Reject";
                     }else if($fetch->status == 3){
                        echo "Recheck";
                     }
                     ?> 

                 </td>                       
               </div>
            </div>
            <!-- table Designa -->
           <?php
              $sessionid = $_SESSION['ERP_SESS_ID']; 
              $url = "master_hr/arrear/arrear_list.php";
              $menuid = getMenuById($con,$url);
              $stage = $fetch->stage_no;
              $status = $fetch->status;
              $deptid = getdeptid($con, $sessionid);
              $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'');
              $empdtls = explode(',',$action_button_show);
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
                                    <input type="hidden" name="arrear_id" id="arrear_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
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
                        <?php //echo "<pre>"; print_r($fetch); ?>
                        <div class="tab-pane fade" id="recheck-pills">
                            <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="form-group">

                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                    <textarea class="form-control" name="message" id="recheckmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                    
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
                                    <!-- <div class="col-lg-12  " id="cancelerrormessage" style="display:none;" align="center">
                                       <strong style="color:red;font-size: 14px;" id="cancelemessage"></strong>
                                    </div> -->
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
                  </div>
               </div>
               <!-- /.panel-body -->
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
                                                      <th>By</th>
                                                      <th>Date</th>
                                                      <th>Message</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_mstr_dtls WHERE arrear_mstr_id = '$id' ORDER BY `id` DESC");
                                                    //echo "SELECT * FROM hr_arrear_mstr_dtls WHERE arrear_mstr_id = '$id' ORDER BY `id` DESC";
                                                   $i=1;
                                                    while($fatch=mysqli_fetch_object($query_action)){
                                                        
                                                      ?>
                                                   <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td class="text-warning2 fw-bolder"><?php
                                                       if($fatch->approved_status == 4){ echo "Hold";
                                                            }else if($fatch->approved_status == 6){ echo "Reject";
                                                            }else if($fatch->approved_status == 3){ echo "Recheck Request";
                                                         }else if($fatch->approved_status == 0){ echo " pending";
                                                            } 
                                                      echo $fatch->remarks;?>
                                                      </td>
                                                      <td>
                                                         <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_name'");
                                                   
                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                      <td><?php echo $fatch->approval_date;?> 
                                                         </td>
                                                      <td><?php echo $fatch->message;?></td>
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


