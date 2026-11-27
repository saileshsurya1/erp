<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
$createdby = $_SESSION['ERP_SESS_ID'];
?>
<?php require_once '../../../new_header.php' ?>
<?php
if(isset($_GET['id'])){
 $id = $_GET['id'];
 $a_id = $_GET['a_id'];
 $ex_id = $_GET['ex'];
 //$query = mysqli_query($con,"SELECT y.*,y.id as yid,z.* FROM  aset_stock_entry y,aset_stock_entry_vechile z WHERE  y.id = z.name_id AND y.id = '$id'  order by z.id");

 $query = mysqli_query($con,"SELECT y.*,y.id as yid,z.* FROM  aset_stock_entry y,aset_update_ins z WHERE  y.id = z.name_id AND y.id = '$id' order by z.id DESC");
 $ftch = mysqli_fetch_object($query);
 $status = $ftch->xstatus;
}
?>
<script>
$(document).ready(function() {
$('#approvesubmit').click(function() {
   var msg     = $('#message').val();
   var ins_id = $('#ins_id').val();
   var stocken_id = $('#stocken_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var ins_valid = $('#ins_valid').val();
   var ins_attach = $('#ins_attach').val();
   var ins_date = $('#ins_date').val();
   var ins_com = $('#ins_com').val();
   var ins_no = $('#ins_no').val();
   var action  = 'approve';
   if (msg == '') {
      $('#emessage').html(" Enter Message !");
      $('#errormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "insurance_function.php",
         data: {msg:msg,ins_id:ins_id,menu_id:menu_id,action:action,status:status,stageno:stageno,stocken_id:stocken_id,ins_valid:ins_valid,ins_attach:ins_attach,ins_date:ins_date,ins_com:ins_com,ins_no:ins_no},
         type: 'POST',
         success: function(data) {
             alert('Approved successfully!!');
             //document.location.href='insurance_appr.php';
               var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.href = 'insurance_appr.php';
               }
            }
      });
   }
});
$('#rechecksubmit').click(function() {
   var msg     = $('#recheckmessage').val();
   var ins_id = $('#ins_id').val();
   var stocken_id = $('#stocken_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var ins_valid = $('#ins_valid').val();
   var ins_attach = $('#ins_attach').val();
   var ins_date = $('#ins_date').val();
   var ins_com = $('#ins_com').val();
   var ins_no = $('#ins_no').val();
   var actionrecheck = 'recheck';
   //alert(msg);
   if (msg == '') {
      
      $('#recheckemessage').html(" Enter Message !");
      $('#recheckerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "insurance_function.php",
         data: {msg:msg,ins_id:ins_id,menu_id:menu_id,actionrecheck:actionrecheck,status:status,stageno:stageno,stocken_id:stocken_id,ins_valid:ins_valid,ins_attach:ins_attach,ins_date:ins_date,ins_com:ins_com,ins_no:ins_no},
         type: 'POST',
         success: function(data) {
            //console.log(data);
             alert('Rechecked successfully!!');
              var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.href = 'insurance_appr.php';
               }
         }
      });
   }
});
$('#cancelsubmit').click(function() {
   var msg     = $('#cancelmessage').val();
   var ins_id = $('#ins_id').val();
   var stocken_id = $('#stocken_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var ins_valid = $('#ins_valid').val();
   var ins_attach = $('#ins_attach').val();
   var ins_date = $('#ins_date').val();
   var ins_com = $('#ins_com').val();
   var ins_no = $('#ins_no').val();
   var actioncancel = 'cancel';
   //alert(msg);
   if (msg == '') {
      $('#cancelemessage').html(" Enter Message !");
      $('#cancelerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "insurance_function.php",
         data: {msg:msg,ins_id:ins_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno,stocken_id:stocken_id,ins_valid:ins_valid,ins_attach:ins_attach,ins_date:ins_date,ins_com:ins_com,ins_no:ins_no},
         type: 'POST',
         success: function(data) {
            alert('Are you sure want to cancel!!');
            var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.href = 'insurance_appr.php';
               }
         }
      });
   } 
});
$('#holdsubmit').click(function() {
   var msg     = $('#holdmessage').val();
   var ins_id = $('#ins_id').val();
   var stocken_id = $('#stocken_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var ins_valid = $('#ins_valid').val();
   var ins_attach = $('#ins_attach').val();
   var ins_date = $('#ins_date').val();
   var ins_com = $('#ins_com').val();
   var ins_no = $('#ins_no').val();
   var actionhold = 'hold';
     // alert(menu_id);
      if (msg == '') {
         $('#holdemessage').html(" Enter Message !");
         $('#holderrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "insurance_function.php",
            data: {msg:msg,ins_id:ins_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno,stocken_id:stocken_id,ins_valid:ins_valid,ins_attach:ins_attach,ins_date:ins_date,ins_com:ins_com,ins_no:ins_no},
            type: 'POST',
            success: function(data) {
                alert('hold successfully!!');
                var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.href = 'insurance_appr.php';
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
                  <h4 class="alert-success p-3 fw-bolder text-center">Insurance Details
                     <span class="float-right list_icon mt-1">
                         <a href="insurance_appr.php" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                      </span>
                  </h4>
               </div>
           </div>
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                   <div class="form-row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <input type="hidden" class="form-control" name="insurance_id" id="insurance_id" value="<?php echo $ftch->name_id;?>" >
                   
                            <label for="arrear">Asset No:</label>
                             <?php echo $ftch->auto_serial; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Item Name:</label>
                             <?php echo $ftch->description; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Serial No: </label>
                              <?php echo $ftch->serial_no; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Name of person assigned:</label>
                             <?php
                                $assaign = $ftch->auto_serial;
                                // echo $assaign;
                                $query1 = mysqli_query($con,"SELECT x.*,y.*,z.fullname,z.id as ids,w.* FROM aset_stock_assaignment x,aset_stock_entry_vechile y,mstr_emp z,aset_stock_entry w WHERE x.assaign_to = z.id AND x.asset_no = w.auto_serial AND y.name_id = w.id AND w.auto_serial = '$assaign' ORDER BY x.id DESC LIMIT 1");

                                $fetch_name = mysqli_fetch_object($query1);
                                if(mysqli_num_rows($query1)>0 )
                                {
                                    $employeeid = $fetch_name->ids;
                                    echo $name = getAllemployeedetails($con, $employeeid);
                                // echo $fetch_name->fullname; 
                              }
                              else{
                                echo "Not assigned";
                              }
                        ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Renew Date: </label>
                             <?php echo date('d-m-y ',strtotime($ftch->date)); ?>                        
                         </div>
                      </div>
                      <?php
                       if($ftch->ins_comp != '')
                       {
                        ?> 
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Insurance No.: </label>
                           <?php
                            echo $ftch->ins_no;
                            ?>               
                         </div>
                      </div>
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Insurance Company: </label>
                           <?php
                            echo $ftch->ins_comp;
                            ?>               
                         </div>
                      </div>
                      <?php } ?> 
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Valid Upto:</label>
                             <?php echo date('d-m-y ',strtotime($ftch->valid_date)); ?>                         
                         </div>
                      </div>
                      <?php
                        if($ftch->attach != '')
                        {
                        ?>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Attached Document:</label>
                        <a href="ve_ins/<?php echo $ftch->attach; ?>" target="_blank"><?php echo $ftch->attach; ?></a>                            
                         </div>
                      </div>
                      <?php } ?>
            <!-- table Designa -->
           
            <?php
              $qry = mysqli_query($con,"SELECT * FROM aset_update_ins WHERE name_id='$id' AND id = '$a_id'");
              $fetching = mysqli_fetch_object($qry);
              $sessionid = $_SESSION['ERP_SESS_ID'];
              $created_by = $fetching->updated_by;
              $url = 'asset/asset_panel/insurance/insurance_list.php';
              $menuid = getMenuById($con,$url);
              $deptid = getdeptid($con,$created_by);
              $stage = $fetching->stage;
              $status = $fetching->appr_status;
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
                   <!-- <div class="panel-title pull-right p-0">
                     <div class="list_icon text-right">
                          <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                          <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                         </div>
                   </div> -->
               </div>
               
                  <!-- /.panel-heading -->
                  <div class="panel-body p-1">
                     <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="approvel-pills">
                           <div class="row" id="approveform">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <!-- <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action=""> -->
                                 <div class="form-group">
                                    <input type="hidden" name="stocken_id" id="stocken_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <?php 
                                    $qry = mysqli_query($con,"SELECT * FROM aset_update_ins WHERE name_id='$id' ORDER BY id DESC LIMIT 1");
                                    $fetch = mysqli_fetch_object($qry);
                                    ?>
                                    <input type="hidden" name="status" id="status" value="<?php echo $fetch->appr_status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $fetch->stage; ?>">
                                    <input type="hidden" name="ins_id" id="ins_id" value="<?php echo $fetch->id; ?>">
                                    <input type="hidden" name="ins_valid" id="ins_valid" value="<?php echo $fetch->valid_date; ?>">
                                    <input type="hidden" name="ins_attach" id="ins_attach" value="<?php echo $fetch->attach; ?>">
                                    <input type="hidden" name="ins_date" id="ins_date" value="<?php echo $fetch->date; ?>">
                                    <input type="hidden" name="ins_com" id="ins_com" value="<?php echo $fetch->ins_comp; ?>">
                                    <input type="hidden" name="ins_no" id="ins_no" value="<?php echo $fetch->ins_no; ?>">
                                    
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
         <?php }?>
         <?php
         if($status == '4' && in_array($sessionid, $empdtls)){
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
                   <!-- <div class="panel-title pull-right p-0">
                     <div class="list_icon text-right">
                          <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                          <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                         </div>
                   </div> -->
               </div>
               
                  <!-- /.panel-heading -->
                  <div class="panel-body p-1">
                     <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="approvel-pills">
                           <div class="row" id="approveform">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="form-group">
                                    <input type="hidden" name="stocken_id" id="stocken_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <?php 
                                    $qry = mysqli_query($con,"SELECT * FROM aset_update_ins WHERE name_id='$id' ORDER BY id DESC LIMIT 1");
                                    $fetch = mysqli_fetch_object($qry);
                                    ?>
                                    <input type="hidden" name="status" id="status" value="<?php echo $fetch->appr_status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $fetch->stage; ?>">
                                    <input type="hidden" name="ins_id" id="ins_id" value="<?php echo $fetch->id; ?>">
                                    <input type="hidden" name="ins_valid" id="ins_valid" value="<?php echo $fetch->valid_date; ?>">
                                    <input type="hidden" name="ins_attach" id="ins_attach" value="<?php echo $fetch->attach; ?>">
                                    <input type="hidden" name="ins_date" id="ins_date" value="<?php echo $fetch->date; ?>">
                                    <input type="hidden" name="ins_com" id="ins_com" value="<?php echo $fetch->ins_comp; ?>">
                                    <input type="hidden" name="ins_no" id="ins_no" value="<?php echo $fetch->ins_no; ?>">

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
                                                      <th>Action By</th>
                                                      <th>Date</th>
                                                      <th>Message</th>
                                                      <th>Ip Address</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    // $query_action = mysqli_query($con ,"SELECT x.*,y.message FROM aset_req_to x,aset_req_msg y WHERE x.req_id = '$id' AND x.req_id=y.req_id GROUP BY  x.req_id");

                                                    $query_action = mysqli_query($con ,"SELECT * FROM aset_update_ins_msg  WHERE ins_id = '$a_id' ORDER BY `id` DESC");


                                                    
                                                    $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                               
                                                     ?>
                                                   <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td class="text-warning2 fw-bolder"><?php
                                                       if($fatch->app_status == 4){ echo "Hold";
                                                            }else if($fatch->app_status == 6){ echo "Reject";
                                                            }else if($fatch->app_status == 3){ echo "Recheck Request";
                                                         }else if($fatch->app_status == 0 && $fatch->stage_remark ==''){ echo " Raised";
                                                            } 
                                                      echo $fatch->stage_remark;?>
                                                      </td>
                                                      <td>
                                                         <?php
                                                        /*
                                                            $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                                            $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;
                                                        */
                                                            $employeeid = $fatch->approved_by;
                                                            $empdtls = getAllemployeedetails($con, $employeeid);
                                                            echo $empdtls;
                                                          ?>
                                                        </td>
                                                      <td><?php echo $create = date('d-m-Y h:i:s', strtotime($fatch->created_on));;?> 
                                                         </td>
                                                      <td>
                                                         <?php
                                                         echo $fatch->message;
                                                        ?></td>
                                                        <td><?php echo $fatch->ip_addrs;?> 
                                                         </td>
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
<script type="text/javascript">
   $(document).ready(function () {
    $("#history").click(function(){
       var asset_name = $("#hid_no").val();
        console.log(asset_name);
        $.ajax({
                url:"histry_maintain.php",
                data:{s_d:asset_name},
                type:'POST',
                success:function(data) { 
                  var sd = $.trim(data);
                  $('#maintain_history').html(sd);
                }
            });
        });
    $("#upmaintain").click(function(){
      var asset = $("#hid_no").val();
      if( asset != ''){
      $.ajax({
      url:"mainten_update.php",
      data:{a_id:asset},
      type:'POST',
      success:function(data) {
      var sd = $.trim(data);
      $("#maintain_history").html(sd);
      // $("#asset_history").show();
   
    }
});
   
      }
   });
   
   }); 

</script>
   <script>
    function findTotal() {
        var amount = document.getElementsByName("total_amount[]");
        var tot = 0;
        for (var i = 0; i < amount.length; i++) {
            if (parseInt(amount[i].value))
                tot += parseInt(amount[i].value);
        }
       $('#estimated_cost').val(tot);
    }
</script>
