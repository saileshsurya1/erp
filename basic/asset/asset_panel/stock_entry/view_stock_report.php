<?php
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../workflownotif.php');
   include_once('../../../approvalmatrixfunction.php');
   require_once '../../../new_header.php'
?>
<?php
$url = 'asset/asset_panel/stock_entry/stock_list_appr.php';
$menuid = getMenuById($con,$url);
if(isset($_GET['id'])){
   $id = $_GET['id'];
   $ex_id = $_GET['ex'];
   $query = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE  id = '$id'");
   $ftch = mysqli_fetch_object($query);
   $ider = $ftch->id;
   $stage = $ftch->stage;
   $status = $ftch->status;
   $asetname = $ftch->description;
   $vw = mysqli_query($con,"SELECT x.*,z.name,z.sub_type,w.subtypenm FROM aset_stock_entry  x, aset_item_creation z,fin_grouping_subtype w WHERE x.id = '$ider'AND x.item_name = z.id AND z.sub_type = w.id"); 
   $ftch_dtl = mysqli_fetch_object($vw);
   $name = $ftch_dtl->name;
 }
   ?>
<script>
   $(document).ready(function() {
   $('#approvesubmit').click(function() {
      var msg     = $('#message').val();
      var stock_id = $('#stock_id').val();
      var menu_id = $('#menu_id').val();
      var status  = $('#status').val();
      var stageno = $('#stage').val();
      var asetname = $('#asetname').val();
      var name     = $('#sname').val();
      var action  = 'approve';
      //alert(status);
      if (msg == '') {
         $('#emessage').html(" Enter Message !");
         $('#errormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "stock_entry_function.php",
            data: {msg:msg,stock_id:stock_id,menu_id:menu_id,action:action,status:status,stageno:stageno,asetname:asetname,name:name},
            type: 'POST',
            success: function(data) {
                alert('Approved successfully!!');
               var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.href = 'stock_list_appr.php';
               }
            }
         });
      }
   });
   $('#rechecksubmit').click(function() {
      var msg     = $('#recheckmessage').val();
      var stock_id = $('#stock_id').val();
      var menu_id = $('#menu_id').val();
      var status  = $('#status').val();
      var stageno = $('#stage').val();
      var asetname = $('#asetname').val();
      var name     = $('#sname').val();
      var actionrecheck = 'recheck';
      //alert(stock_id);
      if (msg == '') {
         
         $('#recheckemessage').html(" Enter Message !");
         $('#recheckerrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "stock_entry_function.php",
            data: {msg:msg,stock_id:stock_id,menu_id:menu_id,actionrecheck:actionrecheck,status:status,stageno:stageno,asetname:asetname,name:name}, 
            type: 'POST',
            success: function(data) {
               alert('Rechecked successfully!!');
             var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.href = 'stock_list_appr.php';
               }
            }
         });
      }
   });
   $('#cancelsubmit').click(function() {
      var msg = $('#cancelmessage').val();
      var stock_id = $('#stock_id').val();
      var menu_id = $('#menu_id').val();
      var status = $('#status').val();
      var stageno = $('#stage').val();
      var asetname = $('#asetname').val();
      var name     = $('#sname').val();
      var actioncancel = 'cancel';
      if (msg == '') {
        
         $('#cancelemessage').html(" Enter Message !");
         $('#cancelerrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "stock_entry_function.php",
            data: {msg:msg,stock_id:stock_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno,asetname:asetname,name:name},
            type: 'POST',
            success: function(data) {
               alert('cancelled!!');
               var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.href = 'stock_list_appr.php';
               }
            }
         });
      }
   });
   $('#holdsubmit').click(function() {
         var msg = $('#holdmessage').val();
         var stock_id = $('#stock_id').val();
         var menu_id = $('#menu_id').val();
         var status = $('#status').val();
         var stageno = $('#stage').val();
         var asetname = $('#asetname').val();
         var name     = $('#sname').val();
         var actionhold = 'hold';
         
         if (msg == '') {
            $('#holdemessage').html(" Enter Message !");
            $('#holderrormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "stock_entry_function.php",
               data: {msg:msg,stock_id:stock_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno,asetname:asetname,name:name},
               type: 'POST',
               success: function(data) {
                   alert('hold successfully!!');
                   var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  window.location.href = 'stock_list_appr.php';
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
            <h4 class="alert-success p-3 fw-bolder text-center">Stock Entry View
               <span class="float-right list_icon mt-1">
                   <a onclick="location.href = document.referrer; return false;" ><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
         </div>
      <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
      <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
      <input type="hidden" name="asetname" id="asetname" value="<?php echo $asetname; ?>">
      <input type="hidden" name="sname" id="sname" value="<?php echo $name; ?>">
      
   </div>
   <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h5 class="fw-bolder border-bottom">Information:</h5>
         <form name="form" method="post" class="forms-sample">
            <div class="form-row mt-1">
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="arrear">Serial No:</label>
                     <?php echo $ftch_dtl->auto_serial; ?>                         
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="arrear_cal">Item Name:</label>
                     <?php echo $ftch_dtl->name; ?>                            
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="creator">Name Of Asset:</label>
                     <?php echo $ftch_dtl->description; ?>                       
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="creator">QTY:</label>
                     <?php echo $ftch_dtl->qty; ?>                       
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Sub Type:</label>
                     <?php echo $ftch_dtl->subtypenm; ?>                   
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Date Of Purchase:</label>
                     <?php echo $create = date('d-m-Y', strtotime($ftch_dtl->date_purchase)); ?>                          
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Inv no:</label>
                     <?php echo $ftch_dtl->inv_no; ?>                           
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Amount:</label>
                     <?php if($ftch_dtl->amount != ''){ echo $ftch_dtl->amount; } ?>
                  </div>
               </div>
               <?PHP
                  if($ftch_dtl->att_inv != '') { ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname"> Inv. No Attached Data:</label>
                           
                        <a href="attinv/<?php echo $ftch_dtl->att_inv; ?>" target="_blank"><?php echo $ftch_dtl->att_inv; ?></a>
                     </div>
                  </div>
                  <?PHP }  ?>                          
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Supplier:</label>
                     <?php echo $ftch_dtl->supplier; ?>                           
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Godown:</label>
                     <?php echo $ftch_dtl->godowo; ?>                           
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Warranty:</label>
                     <?php echo $ftch_dtl->warrenty; ?>                          
                  </div>
               </div>
               <?php
                  if($ftch_dtl->att_war != '')
                  {
               ?>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="itemname">Warranty Attached Data:</label>
                    
                     <a href="attwar/<?php echo $ftch_dtl->att_war; ?>" target="_blank"><?php echo $ftch_dtl->att_war; ?></a>
                  </div>
               </div>
               <?php } ?>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Asset Serial No:</label>
                     <?php echo $ftch_dtl->serial_no; ?>                           
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Message:</label>
                     <?php echo $ftch_dtl->reason; ?>                           
                  </div>
               </div>
            </div>
         </form>
      </div>
      <?php
         $sub_type = $ftch_dtl->sub_type;
         
         if($ftch_dtl->sub_type == '6')
         {
             $que = "SELECT * FROM `aset_stock_entry_vechile` WHERE name_id = '$id'";
             $que_co = mysqli_query($con, $que);
             $ftch_vechile = mysqli_fetch_object($que_co);
         ?>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h5 class="fw-bolder border-bottom">Additional Information:</h5>
         <form name="form" method="post" class="forms-sample">
            <div class="form-row mt-1">
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="arrear">RC Name:</label>
                     <?php echo $ftch_vechile->rc_name; ?>                         
                  </div>
               </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Chasis No.:</label>
                        <?php echo $ftch_vechile->chasis; ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Engine No.:</label>
                        <?php echo $ftch_vechile->engie; ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">RC date.:</label>
                        <?php echo $ftch_vechile->rc_date; ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Valid Upto:</label>
                        <?php echo $ftch_vechile->rc_valid; ?>
                     </div>
                  </div>
                  <?php 
                     if($ftch_vechile->rc_file != "")
                     {
                     ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">RC Attached File:</label>
                        
                        <a href="ve_rc/<?php echo $ftch_vechile->rc_file; ?>" target="_blank"><?php echo $ftch_vechile->rc_file; ?></a>
                     </div>
                  </div>
                  <?php
                     }
                     ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">INS No:</label>
                        <?php echo $ftch_vechile->ins_no; ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Valid Upto:</label>
                        <?php echo $ftch_vechile->ins_valid; ?>
                     </div>
                  </div>
                  <?php 
                     if($ftch_vechile->ins_file != "")
                     {
                     ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">INS Attached File:</label>
                        
                        <a href="ve_ins/<?php echo $ftch_vechile->ins_file; ?>" target="_blank"><?php echo $ftch_vechile->ins_file; ?></a>
                     </div>
                  </div>
                  <?php
                     }
                     ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Poc No:</label>
                        <?php echo $ftch_vechile->poc_no; ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Valid Upto:</label>
                        <?php echo $ftch_vechile->poc_valid; ?>
                     </div>
                  </div>
                  <?php 
                     if($ftch_vechile->poc_file != "")
                     {
                     ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">POC Attached File:</label>
                       
                        <a href="ve_poc/<?php echo $ftch_vechile->poc_file; ?>" target="_blank"><?php echo $ftch_vechile->poc_file; ?></a>
                     </div>
                  </div>
                  <?php
                     }
                     ?>
               </div>
            </form>
         </div>
         <?php 
            if($ftch_vechile->maintain == '2') {
                $query2 = "SELECT * FROM `aset_stock_entry_maintain` WHERE name_id = '$id'";
                $query_co = mysqli_query($con, $query2);
                $ftch_maintain = mysqli_fetch_object($query_co);
            }
         ?>
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h5 class="fw-bolder border-bottom">Maintainance Required:</h5>
         <form name="form" method="post" class="forms-sample">
            <div class="form-row mt-1">
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="arrear">Maintainance:</label>
                     <?php if($ftch_vechile->maintain == '2'){ echo "Yes";} else { echo "No";} ?>
                  </div>
               </div>
               <?php 
                  if($ftch_vechile->maintain == '2') { ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Duration[In Days]:</label>
                        <?php echo $ftch_maintain->duration; ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Reading[In Km]:</label>
                        <?php echo $ftch_maintain->km_interval; ?>
                     </div>
                  </div>
               <?php } ?> 
               </div>
            </form>
         </div>
            <?php 
               $query = mysqli_query($con, "SELECT x.*,y.* FROM aset_stock_entry x,aset_item_creation y WHERE y.id = x.item_name AND x.id = '$id'")   ;
               $fetching = mysqli_fetch_object($query);
                   if($fetching->consumable == 'Asset' || $fetching->consumable == '' )
                   {
                    $but = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id'AND x.id = y.feild_name");
                    
                    if(mysqli_num_rows($but) > 0)
                    {
                   ?>
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h5 class="fw-bolder border-bottom">Fields:</h5>
         <form name="form" method="post" class="forms-sample">
            <div class="form-row mt-1">
               <?php
                  if(isset($_GET['id'])){
                     $id = $_GET['id'];
                     $sub_type = $ftch_dtl->sub_type;
                     $vet = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id' AND y.feild_id='$sub_type' AND  x.id = y.feild_name"); 
                  while($ftch_label = mysqli_fetch_object($vet)) {
                  ?> 
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="itemname"><?php echo $ftch_label->feild_name; ?>:</label>
                     <?php echo $ftch_label->value; ?>
                  </div>
               </div>
               <?php } } ?>
            </div>
         </form>
      </div>
         <?php } } } else{
             if(isset($_GET['id'])){
               $id = $_GET['id'];
               $sub_type = $ftch_dtl->sub_type;
                  $query = mysqli_query($con, "SELECT x.*,y.* FROM aset_stock_entry x,aset_item_creation y WHERE y.id = x.item_name AND x.id = '$id'")   ;
               $fetching = mysqli_fetch_object($query);
                         
            if($fetching->consumable == 'Asset' or $fetching->consumable == '')
            {
             $qut = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id'AND x.id = y.feild_name");
             if(mysqli_num_rows($qut) > 0)
             {
          ?>
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h5 class="fw-bolder border-bottom">Fields:</h5>
         <form name="form" method="post" class="forms-sample">
            <div class="form-row mt-1">
               <?php
                  if(isset($_GET['id'])){
                            $id = $_GET['id'];
                            $sub_type = $ftch_dtl->sub_type;
                     $vet = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id' AND y.feild_id='$sub_type' AND  x.id = y.feild_name"); 
                         while($ftch_label = mysqli_fetch_object($vet)) {
               ?>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="itemname"><?php echo $ftch_label->feild_name; ?>:</label>
                     <?php echo $ftch_label->value; ?>
                  </div>
               </div>
               <?php } } ?>
            </div>
         </form>
      <?php } } } }?>
      </div>
       <?php
          $created_by = $ftch->created_by;
          $url = 'asset/asset_panel/stock_entry/stock_list_appr.php';
          $menuid = getMenuById($con,$url);
          $deptid = getdeptid($con,$created_by);
          $stage = $ftch->stage;
          $status = $ftch->status;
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
                                    <input type="hidden" name="stock_id" id="stock_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    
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
<?php }elseif($status == '4' && $status != '3' && in_array($sessionid, $empdtls)){?>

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
                                    <input type="hidden" name="stock_id" id="stock_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    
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
                                             <th>IP Address</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $query_action = mysqli_query($con , "SELECT * FROM asset_stock_entry_msg_dtls WHERE stock_entry_id = '$id' ORDER BY id DESC");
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
                                                   $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   
                                             </td>
                                             <td><?php echo $create = date('d-m-Y H:i:s A', strtotime($fatch->created_on)); ?></td>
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
          
          
         <!-----------------Collapsible Panel: ------------->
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