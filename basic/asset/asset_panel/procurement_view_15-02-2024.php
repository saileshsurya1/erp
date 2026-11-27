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
$url = 'asset/asset_panel/procurement_list.php';
$menuid = getMenuById($con,$url);// provide menu id   
$id=$_GET['id'];
$query = mysqli_query($con,"SELECT x.*,y.fullname, z.pname,a.spname FROM aset_pr x, mstr_emp y, prj_project z,prj_subproject a WHERE x.id = '$id' AND x.req_by = y.id AND x.project = z.id AND x.sub_project = a.id");
$ftch = mysqli_fetch_object($query);
 //echo "<pre>";print_r($ftch);
$status = $ftch->status;
$pr_no  =$ftch->aset_pr_no;
?>
<script>
$(document).ready(function() {
$('#approvesubmit').click(function() {
   var msg     = $('#message').val();
   var pr_id = $('#pr_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var amount = $('#amount').val();
   var lpp_amount = $('#lpp_amount').val();
   var pr_no      = $('#pr_no').val();
   var action  = 'approve';
   if (msg == '') {
      $('#emessage').html(" Enter Message !");
      $('#errormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "procurement_function.php",
         data: {msg:msg,pr_id:pr_id,menu_id:menu_id,action:action,status:status,stageno:stageno,amount:amount,lpp_amount:lpp_amount,pr_no:pr_no},
         type: 'POST',
         success: function(data) {
             alert('Approved successfully!!');
             document.location.href='procurement_list.php';
            //console.log(data);
         }
      });
   }
});
$('#rechecksubmit').click(function() {
   var msg = $('#recheckmessage').val();
   var pr_id = $('#pr_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var amount = $('#amount').val();
   var lpp_amount = $('#lpp_amount').val();
   var pr_no      = $('#pr_no').val();
   var actionrecheck = 'recheck';
   //alert(msg);
   if (msg == '') {
      
      $('#recheckemessage').html(" Enter Message !");
      $('#recheckerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "procurement_function.php",
         data: {msg:msg,pr_id:pr_id,menu_id:menu_id,actionrecheck:actionrecheck,status:status,stageno:stageno,amount:amount,lpp_amount:lpp_amount,pr_no:pr_no},
         type: 'POST',
         success: function(data) {
            //console.log(data);
             alert('Rechecked successfully!!');
              document.location.href='procurement_list.php';   
         }
      });
   }
});
$('#cancelsubmit').click(function() {
   var msg     = $('#cancelmessage').val();
   var pr_id = $('#pr_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var amount = $('#amount').val();
   var lpp_amount = $('#lpp_amount').val();
   var pr_no      = $('#pr_no').val();
   var actioncancel = 'cancel';
   //alert(msg);
   if (msg == '') {
      $('#cancelemessage').html(" Enter Message !");
      $('#cancelerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "procurement_function.php",
         data: {msg:msg,pr_id:pr_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno,amount:amount,lpp_amount:lpp_amount,pr_no:pr_no},
         type: 'POST',
         success: function(data) {
            alert('Are you sure want to cancel!!');
            document.location.href='procurement_list.php';
            //console.log(data);
         }
      });
   } 
});
$('#holdsubmit').click(function() {
      var msg = $('#holdmessage').val();
      var pr_id = $('#pr_id').val();
       var menu_id = $('#menu_id').val();
       var status  = $('#status').val();
       var stageno = $('#stage').val();
       var amount = $('#amount').val();
       var lpp_amount = $('#lpp_amount').val();
       var pr_no      = $('#pr_no').val();
      var actionhold = 'hold';
     // alert(menu_id);
      if (msg == '') {
         $('#holdemessage').html(" Enter Message !");
         $('#holderrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "procurement_function.php",
            data: {msg:msg,pr_id:pr_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno,amount:amount,lpp_amount:lpp_amount,pr_no:pr_no},
            type: 'POST',
            success: function(data) {
                alert('hold successfully!!');
                document.location.href='procurement_list.php';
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
                  <h4 class="">Procurement Request Details</h4>
              </div>
              <div class="col-lg-7 col-md-8 col-sm-8 col-xs-8">
                 <h6 class="fw-bolder m text-center text-danger">* Kindly don't refresh the page while Entering the Details.</h6>
              </div>
              <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                 <div class="list_icon text-right mt-1">
                     <a href="procurement_appr.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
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
                            <label for="arrear">Asset PR No:</label>
                             <?php echo $ftch->aset_pr_no; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Date:</label>
                              <?php echo $ftch->created_on; ?>                            
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Requested By:</label>
                             <?php echo $ftch->fullname; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Project:</label>
                             <?php echo $ftch->pname; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Sub Project:</label>
                             <?php echo $ftch->spname; ?>                       
                         </div>
                      </div>
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Location:</label>
                           <?php echo $ftch->godown; ?>               
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Purpose:</label>
                        <?php echo $ftch->purpose ; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Message:</label>
                        <?php 
                        $qry=mysqli_query($con,"SELECT x.id,y.pr_id,y.message FROM aset_pr x,aset_pr_req_to y WHERE x.id=y.pr_id GROUP BY y.pr_id DESC");
                        $fetch=mysqli_fetch_object($qry);
                        echo $fetch->message ; ?>                           
                         </div>
                      </div>
                  </div>
                  <h5 class="fw-bolder border-bottom">Required For:</h5>
                  <div class="row">
              <div class="col-lg-12">
                <table class="table table-striped">
                  <thead> 
                    <tr> 
                      <th>Slno</th>
                      <th> Required For</th>
                      <th>Department</th>
                    </tr> 
                  </thead>
                  <tbody>
                    <?php
                      $query1 = mysqli_query($con,"SELECT x.*,y.fullname,y.designation,z.dept_name FROM aset_pr_to x, mstr_emp y, hr_department z WHERE x.last_id = '$id' AND  x.req_for = y.id AND x.dept = z.id");
                      $i=1;
                      while ($ftch_req = mysqli_fetch_object($query1)) {
                    ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td> <?php echo $ftch_req->fullname ."(".$ftch_req->designation.")"; ?></td>
                      <td><?php echo $ftch_req->dept_name; ?></td>
                    </tr>
                    <?php $i++; } ?>
                  </tbody>
                </table>
              </div>
            </div>
            <h5 class="fw-bolder border-bottom">Asset Details:</h5>
            <div class="row">
              <div class="col-lg-12">
                <table class="table table-striped" id="quantity">
                  <thead> 
                    <tr> 
                      <th>Slno</th>
                      <th> Name</th>
                      <th>UOM</th>
                      <th>QTY</th>
                      <th>Rate</th>
                      <th>LPP</th>
                      <th>Specification</th>
                    </tr> 
                  </thead>
                  <tbody>
                    <?php
                      $query1 = mysqli_query($con,"SELECT x.*,y.name 
                                                    FROM aset_pr_detail as x
                                                    LEFT JOIN aset_item_creation as y on x.aset_name = y.id
                                                    WHERE x.last_id = '$id' GROUP BY x.id");
                      $i=1;
                      while ($ftch_dtl = mysqli_fetch_object($query1)) {
                    ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $ftch_dtl->name; ?></td>
                      <td><?php echo $ftch_dtl->uom; ?></td>
                      <td ><?php echo $ftch_dtl->qty; ?></td>
                      <td ><?php echo $ftch_dtl->rate; ?></td>
                      <td><?php echo $ftch_dtl->lpp_amount; ?></td>
                      <td><?php echo $ftch_dtl->description; ?></td>
                    </tr>
                    <?php $i++; } ?>
                  </tbody>
                </table>
              </div>
            </div>
            <?php
            $query1 = mysqli_query($con,"SELECT * FROM aset_pr_comment WHERE last_id = '$id'");
            if(mysqli_num_rows($query1) > 0) {
          ?>
            <h5 class="fw-bolder border-bottom">Message:</h5>
            <div class="row">
              <div class="col-lg-12">
                <table class="table table-striped">
                  <thead> 
                    <tr> 
                      <th>Slno</th>
                      <th> message</th>
                      <th>Updated By</th>
                      <th>Approved Date & Time</th>  
                    </tr> 
                  </thead>
                  <tbody>
                    <?php
                      $i=1;
                      while ($ftch_msg = mysqli_fetch_object($query1)) {
                    ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $ftch_msg->message; ?></td>
                        <?php if($ftch_msg->message_by =='0') {
                          $query2 = mysqli_query($con,"SELECT x.*,y.* , z.fullname,z.designation FROM aset_pr x,aset_pr_comment y, mstr_emp z WHERE x.id='$id' AND x.id = y.last_id AND x.req_by = z.id");
                          $ftch_msg_data = mysqli_fetch_object($query2);
                        ?>
                      <td><?php echo $ftch_msg_data->fullname."(".$ftch_msg_data->designation.")"; ?></td>
                      <?php } else { 
                   
                        $query2 = mysqli_query($con,"SELECT y.* , z.fullname,z.designation FROM aset_pr_comment y, mstr_emp z WHERE y.id='".$ftch_msg->id."'AND y.message_by = z.id");
                        while ($ftch_msg_data = mysqli_fetch_object($query2)) {
                      ?>
                      <td><?php echo $ftch_msg_data->fullname."(".$ftch_msg_data->designation.")"; ?></td>
                        <?php } } ?>
                      <td><?php echo $ftch_msg->created_on; ?></td>
                    </tr>
                    <?php $i++; } ?>
                  </tbody>
                </table>
              </div>
            </div>
             <?php } ?>
             <?php
             $puy = "SELECT x.* , y.fullname,y.designation  FROM aset_pr_req_to x, mstr_emp y WHERE x.req_to = y.id AND x.pr_id = '$id' AND y.fullname != 'Others' ORDER BY x.id DESC LIMIT 1";

             // $puy = "SELECT x.* ,x.id, y.fullname,y.designation 
             //          FROM aset_pr_req_to as x
             //          LEFT JOIN mstr_emp as y on x.req_to = y.id 
             //          WHERE x.pr_id = '$id' AND y.fullname != 'Others' GROUP BY x.pr_id ORDER BY x.id DESC LIMIT 1";

            $puyconn=mysqli_query($con,$puy);
            $i=1;
            $ftch_req_rate = mysqli_fetch_object($puyconn);
            //echo "<pre>";print_r($ftch_req_rate);exit;
            if ($ftch_req_rate->amount != null) {
          ?>
          <h5><b>Total Cost:</b></h5>
          <div class="row">
              <div class="col-lg-12">
                <table class="table table-striped">
                  <thead> 
                    <tr> 
                      <th>Slno</th>
                      <th>Amount</th>
                      <th>LPP Amount</th>
                    </tr> 
                  </thead>
                  <tbody>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $ftch_req_rate->amount;?></td>
                      <td><?php echo $ftch_req_rate->total_lpp_amount;?></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
        <?php } ?>
           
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
              $created_by = $ftch->req_by;
              $url = 'asset/asset_panel/procurement_list.php';
              $menuid = getMenuById($con,$url);
              $deptid = getdeptid($con,$created_by);
              $stage = $ftch->stage_no;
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
                           <?php
                            $query = mysqli_query($con, "SELECT * FROM  aset_pr_req_to WHERE status = '0' AND pr_id = '$id'");

                            $new_qry = mysqli_query($con, "SELECT * FROM aset_pr_req_to WHERE pr_id = '$id' ORDER BY id DESC LIMIT 1");
                            $new_qry_data = mysqli_fetch_object($new_qry);
                              $new_rate_amount = mysqli_fetch_object($new_qry);
                          ?>
                           <div class="col-lg-6">
                            <label for="rate">Amount</label>
                            <input type="number" name="amount" class="form-control" id="amount" value="<?php if (isset($new_rate_amount->amount)) {
                                        echo $new_rate_amount->amount;
                                      }elseif (isset($new_qry_data->amount)) {
                                        echo $new_qry_data->amount;
                                      } ?>" <?php
                                       ?>>
                            </div>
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
                                    <input type="hidden" name="pr_id" id="pr_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                    <input type="hidden" name="amount" id="amount" value="<?php 
                                    $qry=mysqli_query($con,"SELECT x.id,y.pr_id,y.message,y.amount FROM aset_pr x,aset_pr_req_to y WHERE x.id=y.pr_id GROUP BY y.pr_id DESC");
                                    $fetch=mysqli_fetch_object($qry);
                                    echo $fetch->amount; ?>">
                                    <input type="hidden" name="lpp_amount" id="lpp_amount" value="<?php 
                                    $qry=mysqli_query($con,"SELECT x.id,y.pr_id,y.message,y.total_lpp_amount FROM aset_pr x,aset_pr_req_to y WHERE x.id=y.pr_id GROUP BY y.pr_id DESC");
                                    $fetch=mysqli_fetch_object($qry);
                                    echo $fetch->total_lpp_amount; ?>">
                                    <input type="hidden" name="pr_no" id="pr_no" value="<?php echo $pr_no; ?>">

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
                           <?php
                            $query = mysqli_query($con, "SELECT * FROM  aset_pr_req_to WHERE status = '0' AND pr_id = '$id'");

                            $new_qry = mysqli_query($con, "SELECT * FROM aset_pr_req_to WHERE pr_id = '$id' ORDER BY id DESC LIMIT 1");
                            $new_qry_data = mysqli_fetch_object($new_qry);
                              $new_rate_amount = mysqli_fetch_object($new_qry);
                          ?>
                           <div class="col-lg-6">
                            <label for="rate">Amount</label>
                            <input type="number" name="amount" class="form-control" id="amount" value="<?php if (isset($new_rate_amount->amount)) {
                                        echo $new_rate_amount->amount;
                                      }elseif (isset($new_qry_data->amount)) {
                                        echo $new_qry_data->amount;
                                      } ?>" <?php
                                       ?>>
                            </div>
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
                                    <input type="hidden" name="pr_id" id="pr_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                    <input type="hidden" name="amount" id="amount" value="<?php 
                                    $qry=mysqli_query($con,"SELECT x.id,y.pr_id,y.message,y.amount FROM aset_pr x,aset_pr_req_to y WHERE x.id=y.pr_id GROUP BY y.pr_id DESC");
                                    $fetch=mysqli_fetch_object($qry);
                                    echo $fetch->amount; ?>">
                                    <input type="hidden" name="lpp_amount" id="lpp_amount" value="<?php 
                                    $qry=mysqli_query($con,"SELECT x.id,y.pr_id,y.message,y.total_lpp_amount FROM aset_pr x,aset_pr_req_to y WHERE x.id=y.pr_id GROUP BY y.pr_id DESC");
                                    $fetch=mysqli_fetch_object($qry);
                                    echo $fetch->total_lpp_amount; ?>">
                                    <input type="hidden" name="pr_no" id="pr_no" value="<?php echo $pr_no; ?>">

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
                                                    $query_action = mysqli_query($con ,"SELECT * FROM  aset_pr_req_to WHERE pr_id = '$id' ORDER BY `id` DESC");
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