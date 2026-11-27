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
$url = 'asset/asset_panel/asset_listing.php';
$menuid = getMenuById($con,$url);// provide menu id   
$id=$_GET['id'];
$sql = mysqli_query($con, "SELECT * FROM `aset_item_creation` WHERE `id`=".$id );
$fetch = mysqli_fetch_object($sql);
$status = $fetch->status;
?>
<script>
$(document).ready(function() {
$('#approvesubmit').click(function() {
   var msg     = $('#message').val();
   var aset_id = $('#aset_id').val();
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
         url: "asset_function.php",
         data: {msg:msg,aset_id:aset_id,menu_id:menu_id,action:action,status:status,stageno:stageno},
         type: 'POST',
         success: function(data) {
             alert('Approved successfully!!');
             document.location.href='add_asset_item.php';
            //console.log(data);
         }
      });
   }
});
$('#rechecksubmit').click(function() {
   var msg = $('#recheckmessage').val();
   var aset_id = $('#aset_id').val();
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
         url: "asset_function.php",
         data: {msg:msg,aset_id:aset_id,menu_id:menu_id,actionrecheck:actionrecheck,status:status,stageno:stageno},     
         type: 'POST',
         success: function(data) {
            //console.log(data);
             alert('Rechecked successfully!!');
              document.location.href='add_asset_item.php';   
         }
      });
   }
});
$('#cancelsubmit').click(function() {
   var msg = $('#cancelmessage').val();
   var aset_id = $('#aset_id').val();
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
         url: "asset_function.php",
         data: {msg:msg,aset_id:aset_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno},
         type: 'POST',
         success: function(data) {
            alert('cancelled!!');
            document.location.href='add_asset_item.php';
            //console.log(data);
         }
      });
   } 
});
$('#holdsubmit').click(function() {
      var msg = $('#holdmessage').val();
      var aset_id = $('#aset_id').val();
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
            url: "asset_function.php",
            data: {msg:msg,aset_id:aset_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno},
            type: 'POST',
            success: function(data) {
                alert('hold successfully!!');
                document.location.href='add_asset_item.php';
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
                  <h4 class="">ITEM CREATION VIEW</h4>
              </div>
              <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                 <h6 class="fw-bolder m text-center text-danger">* Kindly don't refresh the page while Entering the Details.</h6>
              </div>
              <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                 <div class="list_icon text-right mt-1">
                     <a href="asset_listing.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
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
                            <label for="arrear">Item Type:</label>
                             <?php echo $fetch->consumable; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Item Name:</label>
                              <?php echo $fetch->name; ?>                            
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">UOM:</label>
                             <?php echo $fetch->UOM; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">HSN Code:</label>
                             <?php echo $fetch->hsn; ?>                       
                         </div>
                      </div>
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Under Sub Type:</label>
                           <?php  
                           $sub=$fetch->sub_type;
                           $empdetailsm = mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE id='$sub'");
                             $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->subtypenm;
                           ?>                   
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Description:</label>
                        <?php echo $fetch->description ; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="status" >User Type:</label>
                            <?php echo $fetch->asset_type ; ?>
                           </div>
                        </div>
                        <?php
                         if (isset($_GET['id'])) {
                           if ($fetch->asset_type == 'Admin') {
                         ?>
                         <div id="load_code">
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="asetcode">Asset Code</label>
                            <?php 
                              //if (isset($_GET['id'])) {
                                echo "$ftch_dtl->asset_code";
                              //}
                            ?>
                        </div>
                    </div>
                </div>
                <?php
                  }
                } else {
                  ?>
                  <div class="col-lg-3" id="show_cde">
                  <div class="form-group">
                    <label for="asetcode">Asset Code</label>
                    <?php 
                      if (isset($_GET['id'])) {
                        echo $ftch_dtl->hsn;
                      }
                    ?>
                  </div>
                </div>
                <?php } ?>
                <?php
                  $asset_code_list = array();
                  $asset_code = mysqli_query($con, "SELECT `asset_code` FROM `aset_item_creation` WHERE `status` = '1' AND `asset_type` = 'Admin'");
                  if (mysqli_num_rows($asset_code) > 0) {
                    while ($fetch_code = mysqli_fetch_object($asset_code)) {
                      $asset_code_list[] = $fetch_code->asset_code;
                    }
                  }
                

                  if (isset($_GET['id'])) {
                    $got_id = $_GET['id'];
                    $fetch_id = mysqli_query($con, "SELECT * FROM `asset_category` WHERE `asset_id` = '$got_id' AND `status`='1' GROUP BY `category` ORDER BY `id`");
                  
                    if (mysqli_num_rows($fetch_id) > 0) {
                    ?>
                    <div class="col-lg-10" style="border-style: double; padding: 5px;">
                      <div class="form-row">
                        <div class="col col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="category">Category:</label>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="subcategory">Sub-Category</label>
                            </div>
                      </div>
                    </div>
                    <?php
                      $d = 100;
                      $count_total = mysqli_num_rows($fetch_id);
                      while ($fetch_category = mysqli_fetch_object($fetch_id)) {
                      ?>
                      <div class="col-lg-12 col-md-12">
                        <div class="col-lg-3 col-md-3 col-sm-6 p-0">
                          <?php echo $fetch_category->category; ?>
                          <input type="hidden" name="hidden_category[]" id="hidden_category[]" class="form-control" value="<?php echo $fetch_category->id; ?>">
                      ` </div>
                        <?php
                          if ($fetch_category->sub_category != '') {
                            $sub_cat_name = mysqli_query($con, "SELECT * FROM `asset_category` WHERE `asset_id` = '$got_id' AND `status`='1' AND `category` = '$fetch_category->category'");
                            $c = 1;
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-6 p-0">
                          <?php 
                            while ($subcat = mysqli_fetch_object($sub_cat_name)) {
                            echo $subcat->sub_category; 
                          ?>
                          <input type="hidden" class="form-control" name="hidden_subcategory<?php echo $d; ?>[]" id="hidden_subcategory" value="<?php echo $subcat->id; ?>"><br>
                          <?php
                            $c++;
                          }
                          ?>
                        </div>
                        <?php } else { ?>
                        <div class="col-lg-4" id="showsubcategory<?php echo $d; ?>">
                          <input type="text" class="form-control" name="subcategory<?php echo $d; ?>[]" id="subcategory" placeholder="Enter subcatergory name">
                        </div>
                        <?php
                        }
                        $d++;
                        ?>
                      </div>
                      <?php 
                      }
                      ?>
                      </div>
                    <div id="categorycon" class="categorycon"></div>
                    <?php
                    } 
                  } 
                  ?>
            <!-- table Designa -->
           <?php
              // $sessionid = $_SESSION['ERP_SESS_ID']; 
              // $url = 'asset/asset_panel/asset_listing.php';
              // $menuid = getMenuById($con,$url);
              // $stage = $fetch->stage;
              // $status = $fetch->status;
              // $deptid = getdeptid($con, $sessionid);
              // $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'');
              // $empdtls = explode(',',$action_button_show);
              // //print_r($sessionid);
              // //if($status != '4' && $status != '3' && in_array($sessionid, $approvers_array)){
              //  if($status != '4' && $status != '3' ){
            ?> 
            <?php
            // $created_by = $fetch->created_by;
            // $url = "asset/asset_panel/asset_listing.php";
            // $menuid = getMenuById($con, $url);
            // $deptid = getdeptid($con, $created_by); // to get dept id
            // $stage_no = $fetch->stage;
            // $status = $fetch->status;
            // $gettable = 'aset_item_msg_dtls';//refference table
            // $colfield1 = 'aset_id';//refference table  ref_id column name
            // $colfield2 = 'emp_name';//reffernece tbale column name
            // $colfield3 = 'app_status';//reffernce table status column name
            // $refdata1 = $fetch->id;//main table id
            // $approver = checkbutton($con, $menuid,$stage_no,$status,$project_id='',$subproj_id='',$dept_id='',$request_amount='',$gettable = '',$colfield1 = '',$refdata1 = '',$colfield2 = '',$colfield3 = '',$creat_by='');
            // $approvers_array = explode(",", $approver);
            // $cntapprvrs = count($approvers_array);
            // $sessionid = $_SESSION['ERP_SESS_ID'];
            // //echo "<pre>"; print_r($fetch);exit;
            // //if($status != '4' && $status != '3' && in_array($sessionid, $approvers_array)){
            // if($status != '4' && $status != '3'){
            ?>
            <?php
            // $url = 'asset/asset_panel/asset_listing.php';
            // $menuid = getMenuById($con,$url);
            // $stage = $fetch->stage;
            // $status = $fetch->status;
            // $action_button_show = checkbutton($con,$menuid,$stage,$status);
            // $empdtls = explode(',',$action_button_show);
            // if($status != '4' && $status != '3' && $status != '6' && !(isset($_GET["tabId"]))){
            ?>
            <?php
              $created_by = $fetch->created_by;
              $url = 'asset/asset_panel/asset_listing.php';
              $menuid = getMenuById($con,$url);
              $deptid = getdeptid($con,$created_by);
              $stage = $fetch->stage;
              $status = $fetch->status;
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
                                    <input type="hidden" name="aset_id" id="aset_id" value="<?php echo $_GET['id']; ?>">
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
                                                      <th>Action By</th>
                                                      <th>Date</th>
                                                      <th>Message</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query_action = mysqli_query($con , "SELECT * FROM  aset_item_msg_dtls WHERE aset_id = '$id' ORDER BY `id` DESC");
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
                                                         }else if($fatch->app_status == 0){ echo " pending";
                                                            } 
                                                      echo $fatch->stage_remark;?>
                                                      </td>
                                                      <td>
                                                         <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_name'");
                                                   
                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                      <td><?php echo $fatch->created_on;?> 
                                                         </td>
                                                      <td><?php echo $fatch->msg;?></td>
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