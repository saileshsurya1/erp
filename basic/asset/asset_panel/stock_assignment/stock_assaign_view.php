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
$url = 'asset/asset_panel/stock_assignment/stock_assign.php';
$menuid = getMenuById($con,$url);// provide menu id   
$stock_id=$_GET['aset_no'];
$id=$_GET['id'];
$ex_id = $_GET['ex'];

$sql = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid,y.asset_no FROM aset_stock_entry  x, aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.`asset_no`='$stock_id' GROUP BY y.`asset_no`");
$fetch = mysqli_fetch_object($sql);
$status = $fetch->appr_status;
?>
<script>
$(document).ready(function() {
$('#approvesubmit').click(function() {
   var msg = $('#message').val();
   var stock_assign_id = $('#stock_assign_id').val();
   var id = $('#id').val();
   var menu_id = $('#menu_id').val();
   var status = $('#status').val();
   var stageno = $('#stage').val();
   var description = $('#description').val();
   var action = 'approve';

   if (msg == '') {
      $('#emessage').html("Enter Message!");
      $('#errormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "stock_assign_function.php",
         data: {
            msg: msg,
            stock_assign_id: stock_assign_id,
            id: id,
            menu_id: menu_id,
            description: description,
            action: action,
            status: status,
            stageno: stageno
         },
         type: 'POST',
         success: function(data) {
            alert('Approved successfully!!');
            var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
            if (ex_id == 1) {
               window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
            } else {
               window.location.href = 'stock_assign.php';
            }
         }
      });
   }
});


$('#rechecksubmit').click(function() {
   var msg             = $('#recheckmessage').val();
   var stock_assign_id = $('#stock_assign_id').val();
   var id              = $('#id').val();
   var menu_id         = $('#menu_id').val();
   var status          = $('#status').val();
   var stageno         = $('#stage').val();
   var description     = $('#description').val();
   var actionrecheck          = 'recheck';
   if (msg == '') {
      $('#recheckmessage').html(" Enter Message !");
      $('#recheckerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "stock_assign_function.php",
         data: {msg:msg,stock_assign_id:stock_assign_id,id:id,menu_id:menu_id,description:description,actionrecheck:actionrecheck,status:status,stageno:stageno},
         type: 'POST',
         success: function(data) {
             alert('Are you sure want to recheck!!');
             var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
             if (ex_id == 1) {
               window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
            } else {
               window.location.href = 'stock_assign.php';
            }
         }
      });
   }
});

$('#cancelsubmit').click(function() {
   var msg             = $('#cancelmessage').val();
   var stock_assign_id = $('#stock_assign_id').val();
   var id              = $('#id').val();
   var menu_id         = $('#menu_id').val();
   var status          = $('#status').val();
   var description     = $('#description').val();
   var stageno         = $('#stage').val();
   var actioncancel = 'cancel';
   if (msg == '') {
      $('#cancelemessage').html(" Enter Message !");
      $('#cancelerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "stock_assign_function.php",
         data: {msg:msg,stock_assign_id:stock_assign_id,id:id,menu_id:menu_id,description:description,actioncancel:actioncancel,status:status,stageno:stageno},
         type: 'POST',
         success: function(data) {
            alert('Are you sure want to cancel!!');
            var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
             if (ex_id == 1) {
               window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
            } else {
               window.location.href = 'stock_assign.php';
            }
         }
      });
   } 
});

$('#holdsubmit').click(function() {
      var msg             = $('#holdmessage').val();
      var stock_assign_id = $('#stock_assign_id').val();
      var id              = $('#id').val();
      var menu_id         = $('#menu_id').val();
      var status          = $('#status').val();
      var stageno         = $('#stage').val();
      var description     = $('#description').val();
      var actionhold      = 'hold';
     // alert(menu_id);
      if (msg == '') {
         $('#holdemessage').html(" Enter Message !");
         $('#holderrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "stock_assign_function.php",
            data: {msg:msg,stock_assign_id:stock_assign_id,id:id,menu_id:menu_id,description:description,actionhold:actionhold,status:status,stageno:stageno},
            type: 'POST',
            success: function(data) {
                alert('Are you sure want to hold!!');
                var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
             if (ex_id == 1) {
               window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
            } else {
               window.location.href = 'stock_assign.php';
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
              <h4 class="alert-success p-3 fw-bolder text-center">STOCK ASSIGNMENT VIEW
                 <span class="float-right list_icon mt-1">
                     <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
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
                            <label for="arrear">Asset No.:</label>
                             <?php echo $fetch->auto_serial; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Serial No.:</label>
                              <?php echo $fetch->serial_no; ?>                            
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Name of asset:</label>
                             <?php echo $fetch->description; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Date of purchase:</label>
                             <?php echo date('d-m-Y', strtotime($fetch->date_purchase)); ?>                       
                         </div>
                      </div>
                      
                      <?php
                       $serial = $fetch->auto_serial;
                       $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                       
                       if (mysqli_num_rows($ass_data) > 0) {
                           while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                       ?>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Used By:</label>
                        <?php echo $fetch_ass_data->fullname ; ?>                           
                         </div>
                      </div>
                   <?php } } ?>
                   <?php
                       $serial = $fetch->auto_serial;
                       $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                       
                       if (mysqli_num_rows($ass_data) > 0) {
                           while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                       ?>
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">current location:</label>
                           <?php echo $fetch_ass_data->project_site; ?>                   
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="status" >Assign Date:</label>
                            <?php echo date('d-m-Y', strtotime($fetch_ass_data->assaign_dt)); ?> 
                           </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="status" >Created By:</label>
                            <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch_ass_data->created_by'");
                                $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
                           </div>
                        </div>

            <?php
              $created_by = $fetch_ass_data->created_by; 
              $url = 'asset/asset_panel/stock_assignment/stock_assign.php';
              $menuid = getMenuById($con,$url);
              $deptid = getdeptid($con,$created_by);
              $stage = $fetch_ass_data->stage;
              $status = $fetch_ass_data->appr_status;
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
                                    <input type="hidden" name="stock_assign_id" id="stock_assign_id" value="<?php echo $_GET['aset_no']; ?>">
                                    <input type="hidden" name="id" id="id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                    <input type="hidden" name="description" id="description" value="<?php echo $fetch->description; ?>">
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
         <?php } elseif($status == '4' && in_array($sessionid, $empdtls)){
              ?>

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
                                    <input type="hidden" name="stock_assign_id" id="stock_assign_id" value="<?php echo $_GET['aset_no']; ?>">
                                    <input type="hidden" name="id" id="id" value="<?php echo $_GET['id']; ?>">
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
                           </form>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- /.panel-body -->
            </div>
         </div>
      <?php } } }?>
            <!-- table Designa -->
           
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
                                                    // $query_action = mysqli_query($con , "SELECT x.*,y.id FROM  aset_stock_assign_msg_dtls x,aset_stock_assaignment y WHERE x.stock_assign_id = '$id' AND x.stock_assign_id = y.id ORDER BY x.`id` DESC");
                                                    $query_action = mysqli_query($con ,"SELECT * FROM  aset_stock_assign_msg_dtls WHERE stock_assign_id = '$id' ORDER BY `id` DESC");
                                                    
                                                    $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                               
                                                     ?>
                                                   <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td class="text-warning2 fw-bolder"><?php
                                                       if($fatch->app_status == 4){ echo "Hold";
                                                            }else if($fatch->app_status == 6){ echo "Reject";
                                                            }else if($fatch->app_status == 3){ echo "Recheck Request";
                                                         }else if($fatch->app_status == 0){ echo " Raised";
                                                            } 
                                                      echo $fatch->stage_remark;?>
                                                      </td>
                                                      <td>
                                                         <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                                   
                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                      <td><?php echo date('d-m-Y H:i:s A', strtotime($fatch->created_on)); ?>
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
              
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading bg-dark">
                    <?php
                     $quter = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE auto_serial = '$stock_id'");

                     $ftch_des = mysqli_fetch_object($quter);
                     ?>
                    <h5 class="fw-bolder m-0"><?php echo $ftch_des->description."(".$ftch_des->auto_serial.")" ." ". "detailed history";?></h5>
                </div>
                <div class="panel-body">
                    <div class="panel-group" id="accordion">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                       <div class="table-responsive">
                           <table class="table table-striped table-bordered table-hover">
                              <thead>
                   <tr class="bg-primary">
                      <th>Slno</th>
                        <th> Assigned To</th>
                        <th>Current Location</th>
                        <th>Assigned Date</th>
                          <?php
                           $qut = mysqli_query($con,"SELECT x.*, y.sub_type,z.* FROM  aset_stock_entry  x, aset_item_creation  y, vw_aset_stock_assaignment z WHERE  z.asset_no = '$stock_id' AND x.item_name = y.id AND x.auto_serial = z.asset_no ORDER BY z.id DESC limit 1");
                           $ftch_row = mysqli_fetch_object($qut);
                              if($ftch_row->sub_type == '6')
                           {
                           ?>
                        <th>Present Km Reading</th>
                        <th>Present KM Reading Date</th>
                        <?php
                           }
                           else{
                           
                           }
                           ?>
                        <th>Recovery Date</th>
                     </tr>
                </thead>
                <tbody>
                    <?php
                    $query_action = mysqli_query($con , "SELECT x.*, y.sub_type,z.* FROM  aset_stock_entry  x, aset_item_creation  y, aset_stock_assaignment z WHERE  z.asset_no = '$stock_id' AND x.item_name = y.id AND x.auto_serial = z.asset_no ORDER BY z.id DESC");
                    $total_results = mysqli_num_rows($query_action);
                    if($total_results == 0) // Set For Record Not Found 
                    {
                        $Error_message="NO RECORDS FOUND.";
                    }
                    $i=1;
                     while($fetch=mysqli_fetch_object($query_action)){
                     ?>
                   <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php //echo $fetch->assaign_to; ?>
                 <?php
                 $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->assaign_to'");
                $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;
                ?>
                 </td>
                    <td><?php echo $fetch->project_site; ?></td>
                    <td><?php echo date('d-m-y',strtotime($fetch->assaign_dt)); ?></td>
                    <?php
                       if($fetch->sub_type == '6' ) {
                         $quest = mysqli_query($con, "SELECT * FROM aset_km_reading WHERE  asset_no_id = '".$fetch->id."' ");
                         if(mysqli_num_rows($quest) > 0) {
                         while($ftch_data = mysqli_fetch_object($quest)) {
                         ?>
                    <td><?php echo $ftch_data->km_reading; ?></td>
                    <td><?php echo $ftch_data->reading_date; ?></td>
                    <?php } 
                       } else { ?>
                    <td></td>
                    <td></td>
                    <?php } } ?>
                    <td><?php //echo $fetch->recovery_date; ?>
                    <?php
                    $rec_stat=$fetch->rcvry_sts;
                    $rec_date = $fetch->recovery_date;
                      if ($rec_stat=='0' && $rec_date=='0000-00-00'){
                         echo '0000-00-00';
                       }else if($rec_stat=='0' && $rec_date!='0000-00-00'){
                      echo date('d-m-Y', strtotime($fetch->recovery_date));
                       }else{
                        echo '';
                       }
                    ?>
                       <?php
                          // $id = $fetch->assaign_to;
                          // $recovery_dt = mysqli_query($con,"SELECT IF(`status` = '1', 'Using', '') AS used FROM `aset_stock_assaignment` WHERE `assaign_to` = '$id' AND `asset_no` = '$id' AND `status` = '1' UNION ALL SELECT x.recovery_date as used FROM `aset_recovery` x, `aset_stock_assaignment` y WHERE y.`assaign_to` = '$id' AND y.`asset_no` = '$id' AND x.`asset_no` = y.`asset_no` AND y.`status` = '0'");
                          //      $recovery_data = mysqli_fetch_object($recovery_dt);
                          //       echo $recovery_data->used;
                          ?> 
                    </td>
                 </tr>
                 <?php $i++; }
                    ?>
                 <?php // Error Message For Record Not Found.
                    if(isset($Error_message)) {
                    echo "<tr align='center'><td colspan='4'> $Error_message </td></tr>";
                      }
                    ?>
              </tbody>
            </table>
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