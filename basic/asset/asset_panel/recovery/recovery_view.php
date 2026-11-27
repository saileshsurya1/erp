<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
$createdby = $_SESSION['ERP_SESS_ID'];
?>
<?php require_once '../../../new_header.php' ?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url = 'asset/asset_panel/recovery/recovery_list.php';
$menuid = getMenuById($con,$url);// provide menu id   
$id=$_GET['id'];
$ex_id = $_GET['ex'];
$sql = mysqli_query($con, "SELECT x.id,x.auto_serial,x.description,y.*,z.fullname From aset_stock_entry x,aset_recovery y, mstr_emp z WHERE x.auto_serial = y.asset_no  AND y.recovered_from = z.id AND y.`id`=".$id);
$fetch = mysqli_fetch_object($sql);
$status = $fetch->appr_status;
?>
<script>
$(document).ready(function() {
$('#approvesubmit').click(function() {
   var msg     = $('#message').val();
   var recovery_id = $('#recovery_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var asset_no = $('#asset_no').val();
   var action  = 'approve';
   //alert(msg);
   if (msg == '') {
      $('#emessage').html(" Enter Message !");
      $('#errormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "recory_function.php",
         data: {msg:msg,recovery_id:recovery_id,menu_id:menu_id,action:action,status:status,stageno:stageno,asset_no:asset_no},
         type: 'POST',
         success: function(data) {
            alert('Approved successfully!!');
             var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.href = 'recovery_appr.php';
            }
         }
      });
   }
});
$('#rechecksubmit').click(function() {
   var msg = $('#recheckmessage').val();
   var recovery_id = $('#recovery_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var asset_no = $('#asset_no').val();
   var actionrecheck = 'recheck';
   //alert(msg);
   if (msg == '') {
      
      $('#recheckemessage').html(" Enter Message !");
      $('#recheckerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "recory_function.php",
         data: {msg:msg,recovery_id:recovery_id,menu_id:menu_id,actionrecheck:actionrecheck,status:status,stageno:stageno,asset_no:asset_no},     
         type: 'POST',
         success: function(data) {
            alert('Are you sure want to recheck !!');
            var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.href = 'recovery_appr.php';
            }
         }
      });
   }
});
$('#cancelsubmit').click(function() {
   var msg = $('#cancelmessage').val();
   var recovery_id = $('#recovery_id').val();
   var menu_id = $('#menu_id').val();
   var status = $('#status').val();
   var stageno = $('#stage').val();
   var asset_no = $('#asset_no').val();
   var actioncancel = 'cancel';
   //alert(stageno);
   if (msg == '') {
      $('#cancelemessage').html(" Enter Message !");
      $('#cancelerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "recory_function.php",
         data: {msg:msg,recovery_id:recovery_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno,asset_no:asset_no},
         type: 'POST',
         success: function(data) {
            alert('Are you sure want to cancel!!');
            var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.href = 'recovery_appr.php';
            }
         }
      });
   } 
});
$('#holdsubmit').click(function() {
      var msg = $('#holdmessage').val();
      var recovery_id = $('#recovery_id').val();
      var menu_id = $('#menu_id').val();
      var status = $('#status').val();
      var stageno = $('#stage').val();
      var asset_no = $('#asset_no').val();
      var actionhold = 'hold';
       //alert(aset_id);
      if (msg == '') {
         $('#holdemessage').html(" Enter Message !");
         $('#holderrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
         url: "recory_function.php",
         data: {msg:msg,recovery_id:recovery_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno,asset_no:asset_no},
         type: 'POST',
         success: function(data) {
            alert('Are you sure want to hold!!');
            var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.href = 'recovery_appr.php';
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
                  <h4 class="alert-success p-3 fw-bolder text-center">Recovery View
                     <span class="float-right list_icon mt-1">
                         <a href="recovery_list.php" ><i class="fa-duotone fa-square-left fa-xl"></i></a>
                      </span>
                  </h4>
               </div>
          </div>
           <div class="row">
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                   <div class="form-row mt-1">
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Asset No:</label>
                             <?php echo $fetch->auto_serial; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Recovery Date:</label>
                              <?php echo date('d-m-Y', strtotime($fetch->recovery_date)); ?> 

                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Present Location:</label>
                             <?php echo $fetch->location; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Asset Name:</label>
                             <?php echo $fetch->description; ?>                       
                         </div>
                      </div>
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Recovered From:</label>
                           <?php echo $fetch->fullname; ?>                  
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Recovered By:</label>
                           <?php 
                           $recov = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->recovered_by");
                           $recov_by = mysqli_fetch_object($recov);
                           echo $recov_by->fullname; ?>                  
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Created On:</label>
                           <?php 
                           if($fetch->recovered_on == 0000-00-00){
                            echo $created = '0000-00-00';
                              }else{
                                 echo $created = date('d-m-Y H:i:s', strtotime($fetch->recovered_on)); 
                              }
                            ?>                   
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Quality:</label>
                        <?php echo $fetch->quality ; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="status" >Reason:</label>
                            <?php echo $fetch->reson ; ?>
                           </div>
                        </div>
            <?php
              $created_by = $fetch->recovered_by;
              $url = 'asset/asset_panel/recovery/recovery_list.php';
              $menuid = getMenuById($con,$url);
              $deptid = getdeptid($con,$created_by);
              $stage = $fetch->stage_no;
              $status = $fetch->appr_status;
              $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
              $empdtls = explode(',',$action_button_show);
              if($status != '4' && $status != '3' && in_array($sessionid, $empdtls)){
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
                                    <input type="hidden" name="recovery_id" id="recovery_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                    <input type="hidden" name="asset_no" id="asset_no" value="<?php echo $fetch->auto_serial; ?>">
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
            <?php }else if($status == '4' && $status != '3' && $status != '6'  && in_array($sessionid, $empdtls)){ ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
             <div class="panel panel-default">
               <div class="panel-heading clearfix p-1 bg-dark">
                   <div class="pull-left">
                        <div class="nav nav-pills">
                           <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approval</a>
                           <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a>
                           <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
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
                                    <input type="hidden" name="recovery_id" id="recovery_id" value="<?php echo $_GET['id']; ?>">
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
                                                      <th>Ip Address</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query_action = mysqli_query($con ,"SELECT * FROM  aset_recovery_msg_dtls WHERE recovery_id = '$id' ORDER BY `id` DESC");
                                                    //echo "SELECT * FROM hr_arrear_mstr_dtls WHERE arrear_mstr_id = '$id' ORDER BY `id` DESC";
                                                    $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                               
                                                     ?>
                                                   <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td class="text-warning2 fw-bolder"><?php
                                                       if($fatch->app_status == 4){ echo "Hold";
                                                            }else if($fatch->app_status == 6){ echo "Reject";
                                                            }else if($fatch->app_status == 3){ echo "Recheck Request";
                                                         }else if($fatch->app_status == 0){ echo " Raiser";
                                                            } 
                                                      echo $fatch->stage_remark;?>
                                                      </td>
                                                      <td>
                                                         <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                                   
                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                      <td><?php 
                                                         if($fetch->recovered_on == 0000-00-00){
                                                          echo $created = '0000-00-00';
                                                            }else{
                                                               echo $created = date('d-m-Y H:i:s', strtotime($fetch->recovered_on)); 
                                                            }
                                                          ?>    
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
</script>