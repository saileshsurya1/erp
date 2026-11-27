 <?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
$createdby = $_SESSION['ERP_SESS_ID'];
?>
<?php require_once '../../new_header.php' ?>
<?php
if(isset($_GET['id'])){
 $id = $_GET['id'];
 $a_id = $_GET['a_id'];


$query = mysqli_query($con,"SELECT x.*,x.id as xid,x.status as xstatus,y.fullname, z.* FROM aset_req_details x,mstr_emp y,aset_stock_entry z WHERE x.req_by = y.id AND x.id = '$id' AND z.auto_serial = x.asset_id AND z.auto_serial = '$a_id'");

$ftch = mysqli_fetch_object($query);

 //echo "<pre>";print_r($ftch);
$status = $ftch->xstatus;
//$pr_no  =$ftch->aset_pr_no;
}
?>
<script>
$(document).ready(function() {
$('#approvesubmit').click(function() {
   var msg     = $('#message').val();
   var maintain_id = $('#maintain_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var aset_id = $('#aset_id').val();
   var estimated_cost = $('#estimated_cost').val();
   var action  = 'approve';
   if (msg == '') {
      $('#emessage').html(" Enter Message !");
      $('#errormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "maintenance_function.php",
         data: {msg:msg,maintain_id:maintain_id,menu_id:menu_id,action:action,status:status,stageno:stageno,aset_id:aset_id,estimated_cost:estimated_cost},
         type: 'POST',
         success: function(data) {
             alert('Approved successfully!!');
             document.location.href='maintenance_list.php';
            //console.log(data);
         }
      });
   }
});
$('#rechecksubmit').click(function() {
   var msg     = $('#recheckmessage').val();
   var maintain_id = $('#maintain_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var aset_id = $('#aset_id').val();
   var amount = $('#amount').val();
   var actionrecheck = 'recheck';
   //alert(msg);
   if (msg == '') {
      
      $('#recheckemessage').html(" Enter Message !");
      $('#recheckerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "maintenance_function.php",
         data: {msg:msg,maintain_id:maintain_id,menu_id:menu_id,actionrecheck:actionrecheck,status:status,stageno:stageno,aset_id:aset_id,amount:amount},
         type: 'POST',
         success: function(data) {
            //console.log(data);
             alert('Rechecked successfully!!');
              document.location.href='maintenance_list.php';   
         }
      });
   }
});
$('#cancelsubmit').click(function() {
   var msg     = $('#cancelmessage').val();
   var maintain_id = $('#maintain_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var aset_id = $('#aset_id').val();
   var amount = $('#amount').val();
   var actioncancel = 'cancel';
   //alert(msg);
   if (msg == '') {
      $('#cancelemessage').html(" Enter Message !");
      $('#cancelerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "maintenance_function.php",
         data: {msg:msg,maintain_id:maintain_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno,aset_id:aset_id,amount:amount},
         type: 'POST',
         success: function(data) {
            alert('Are you sure want to cancel!!');
            document.location.href='maintenance_list.php';
            //console.log(data);
         }
      });
   } 
});
$('#holdsubmit').click(function() {
      var msg     = $('#holdmessage').val();
   var maintain_id = $('#maintain_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var aset_id = $('#aset_id').val();
   var amount = $('#amount').val();
      var actionhold = 'hold';
     // alert(menu_id);
      if (msg == '') {
         $('#holdemessage').html(" Enter Message !");
         $('#holderrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "maintenance_function.php",
            data: {msg:msg,maintain_id:maintain_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno,aset_id:aset_id,amount:amount},
            type: 'POST',
            success: function(data) {
                alert('hold successfully!!');
                document.location.href='maintenance_list.php';
            }
         });
      }
   });
});
</script>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-3 col-md-2 col-sm-3 col-xs-3">
                  <h4 class="">Maintenance Request Details</h4>
              </div>
              <div class="col-lg-7 col-md-8 col-sm-8 col-xs-8">
                 <h6 class="fw-bolder m text-center text-danger">* Kindly don't refresh the page while Entering the Details.</h6>
              </div>
              <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                 <div class="list_icon text-right mt-1">
                     <a href="maintenance_appr.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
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
                            <label for="arrear">Maintenance req no.:</label>
                             <?php if(mysqli_num_rows( $query) > 0) {echo $ftch->asset_req_no;} ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Date:</label>
                             <?php if(mysqli_num_rows($query) > 0) {echo $ftch->date;}?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Requested By:</label>
                              <?php if(mysqli_num_rows($query)>0){echo $ftch->fullname;}?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Asset Name:</label>
                             <?php if(mysqli_num_rows($query)>0){echo $ftch->description;}?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Serial No.:</label>
                             <?php if(mysqli_num_rows($query)>0){echo $ftch->serial_no;}?>                       
                         </div>
                      </div>
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Warrenty:</label>
                           <?php if(mysqli_num_rows($query)>0){echo $ftch->warrenty;}?>               
                         </div>
                      </div>
                      <?php
                        $query = mysqli_query($con,"SELECT x. *,y.fullname FROM aset_stock_assaignment x, mstr_emp y WHERE x.asset_no  = '$a_id' AND  x.assaign_to = y.id  ORDER BY x. id DESC LIMIT 1");

                        $ftch = mysqli_fetch_object($query);

                        ?>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Used By:</label>
                        <?php  if(mysqli_num_rows($query) > 0){ echo $ftch->fullname; }?>                           
                         </div>
                      </div>
                  </div>
                <?php 
                  //if(mysqli_num_rows( $query) > 0){ 
                   ?>
                  <h5 class="fw-bolder border-bottom">Maintenance Required For:</h5>
                  <div class="row">
              <div class="col-lg-12">
                <table class="table table-striped">
                  <thead> 
                    <tr> 
                      <th>Slno</th>
                      <th> Field Name</th>
                      <th></th>
                       <th></th>
                      <th>Amount</th>
                    </tr> 
                  </thead>
                  <tbody>
                        <?php
                           $query1 = mysqli_query($con,"SELECT x.*,y.* FROM aset_req_details x, aset_feild_entry_maintain y WHERE x.id = '$id' AND  x.id = y.aset_id");
                            $i=1;
                             while ($ftch_req = mysqli_fetch_object($query1))
                             {
                               ?>
                        <tr>
                           <td  style="width: 300px;"><?php echo $i; ?></td>
                           <td style="width:380px;"> <?php echo $ftch_req->feild_name; ?></td>
                           <td></td>
                           <td></td>
                           <td id="aset_amnt"><?php echo $ftch_req->total_amount; ?></td>
                           <!-- <td id="aset_amnt"><?php echo $ftch_req->amount; ?></td> old -->
                        </tr>
                        <?php
                           $i++;
                           }
                           
                            ?>
                     </tbody>
                </table>
              </div>
            </div>
            <?php
                 // }
                     if(mysqli_num_rows( $query) > 0){ 
                    $dueryer = mysqli_query($con,"SELECT x.* ,y.sub_type FROM aset_stock_entry x,aset_item_creation y WHERE x.item_name = y.id AND x.auto_serial = '$a_id'");
                          $ftch_aset_no = mysqli_fetch_object($dueryer);
                  
                          if( $ftch_aset_no->sub_type == '6')
                          {
                            ?>
            <h5 class="fw-bolder border-bottom">Vehicle maintenance:</h5>
            <div class="row">
              <div class="col-lg-12">
                <table class="table table-striped" id="quantity">
                  <thead> 
                    <tr> 
                      <th>Slno</th>
                     <th> Change Type</th>
                     <th>Reading Km</th>
                     <th>Reading dt</th>
                     <th>Amount</th>
                    </tr> 
                  </thead>
                  <tbody>
                              <?php
                                 $query1 = mysqli_query($con,"SELECT * FROM `aset_maintainance_req` WHERE asset_id = '$id' AND status = '1'");
                                  $i=1;
                                   while ($ftch_dtl = mysqli_fetch_object($query1))
                                   {
                                    
                                   ?>
                              <tr>
                                 <td><?php echo $i; ?></td>
                                 <?php
                                    if($ftch_dtl->change_type == '1')
                                    {
                                      ?>
                                 <td>Oil Change</td>
                                 <?php
                                    }
                                    else if($ftch_dtl->change_type == '2')
                                    {
                                      ?>
                                 <td>Tyre Change</td>
                                 <?php
                                    }
                                    
                                    ?>
                                 <td><?php echo $ftch_dtl->reading_km; ?></td>
                                 <!-- <td><?php echo $ftch_dtl->amount_km; ?></td> -->
                                 <td><?php echo $ftch_dtl->reading_dt; ?></td>
                                 <td><?php echo $ftch_dtl->amount_dt; ?></td>
                              </tr>
                              <?php
                                 $i++;
                                 }
                                 
                                  ?>
                           </tbody>
                </table>
              </div>
            </div>
            <?php 
                  }
                  }
                  ?>
                  <div class="row">
                  <div class="col-lg-12">
                     <table class="table table-striped">
                        <thead>
                           <tr> 
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              $query1 = mysqli_query($con,"SELECT * FROM `aset_req_details` WHERE `id` = '$id'");
                                $ftch_amount = mysqli_fetch_object($query1);
                                 
                                ?>
                           <tr  style="color: red;">
                              <td style="width: 65%;">
                                 <h5>Total Cost:</h5>
                              </td>
                              <td>
                                 <h5>
                                    <?php 
                                       //  if(mysqli_num_rows( $query) > 0){
                                         $apprvl_matrix_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Maintenance Request'");
                                         $apprvl_matrix_row = mysqli_fetch_object($apprvl_matrix_qry);
                                         $stock_count = 1; 
                                         //$disabled = ($_SESSION['ERP_SESS_ID'] == '') ? " " :"disabled='disabled'";
                                         // $disabled = ($apprvl_matrix_row->frstgemp == $_SESSION['ERP_SESS_ID']) ? " " :"disabled='disabled'";
                                        
                                         ?>
                                    <input type="text" class="form-control" id="estimated_cost" name="estimated_cost" value="<?php
                                       echo $ftch_amount->total_amount; 
                                       ?>" <?php echo $disabled;?> style="width:30%;">
                                    <?php 
                                       // }
                                       ?>
                                 </h5>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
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
              $qry = mysqli_query($con,"SELECT * FROM aset_req_details WHERE id='$id'");
              $fetching = mysqli_fetch_object($qry);
              $sessionid = $_SESSION['ERP_SESS_ID'];
              $created_by = $fetching->req_by;
              $url = 'asset/asset_panel/maintenance_list.php';
              $menuid = getMenuById($con,$url);
              $deptid = getdeptid($con,$created_by);
              $stage = $fetching->stage_no;
              $status = $fetching->status;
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
                                    <input type="hidden" name="maintain_id" id="maintain_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <?php 
                                    $qry = mysqli_query($con,"SELECT status,stage_no,asset_id,total_amount FROM aset_req_details WHERE id='$id'");
                                    $fetch = mysqli_fetch_object($qry);
                                    ?>
                                    <input type="hidden" name="status" id="status" value="<?php echo $fetch->status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $fetch->stage_no; ?>">
                                    <input type="hidden" name="aset_id" id="aset_id" value="<?php echo $fetch->asset_id; ?>">
                                    <input type="hidden" name="amount" id="amount" value="<?php echo $fetch->total_amount; ?>">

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
                                    <input type="hidden" name="maintain_id" id="maintain_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <?php 
                                    $qry = mysqli_query($con,"SELECT status,stage_no,asset_id,total_amount FROM aset_req_details WHERE id='$id'");
                                    $fetch = mysqli_fetch_object($qry);
                                    ?>
                                    <input type="hidden" name="status" id="status" value="<?php echo $fetch->status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $fetch->stage_no; ?>">
                                    <input type="hidden" name="aset_id" id="aset_id" value="<?php echo $fetch->asset_id; ?>">
                                    <input type="hidden" name="amount" id="amount" value="<?php echo $fetch->total_amount; ?>">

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
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query_action = mysqli_query($con ,"SELECT x.*,y.message FROM aset_req_to x,aset_req_msg y WHERE x.req_id = '$id AND x.req_id=y.req_id GROUP BY  x.req_id");
                                                    
                                                    $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                               
                                                     ?>
                                                   <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td class="text-warning2 fw-bolder"><?php
                                                       if($fatch->status == 4){ echo "Hold";
                                                            }else if($fatch->status == 6){ echo "Reject";
                                                            }else if($fatch->status == 3){ echo "Recheck Request";
                                                         }else if($fatch->status == 0){ echo " Raised";
                                                            } 
                                                      echo $fatch->stage_remark;?>
                                                      </td>
                                                      <td>
                                                         <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->req_to'");
                                                   
                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                      <td><?php echo $fatch->time;?> 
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