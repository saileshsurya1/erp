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
    $id =$_GET['view_id'];
    $sql = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,c.`cusmail`,y.`shipping_contperson`,y.`shipping_phone`,y.`organisation`,f.`factory_name`,f.`email`,x.`factory_contact`,x.`factory_cell`,y.`ref_id`,y.`po_date` FROM `crmwtp_solist` x,`mstr_emp` z,fin_customers c,crmwtp_po_details y,crmwtp_factory f WHERE x.`created_by`=z.`id` AND x.`status`='1' AND c.`id`=x.`customer_id` AND x.`customer_id`=y.`customer` and x.`id`='$id' and x.`po_no`=y.`po_no` and x.`factory`=f.`id`");
   $fetch = mysqli_fetch_object($sql);

  }
   
?>

  <style>
      #hist {
          display: none;
      }
      .size_td{
        width: 10% !important;
      }
    .size_table{
        width: 50% !important;
      }
  </style>
    <div id="page-wrapper">
      <section class="top-sec">
          <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">DO Details View
                 <span class="float-right list_icon mt-1">
                     <a href="" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
           </div>
         </div>
         <div class="row">
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
              <a href="download_do.php?doid=<?php echo $fetch->id; ?>" class="btn btn-social-icon pull-right" data-toggle="tooltip" data-placement="top" title="Download DO PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                   <div class="form-row">
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Organisation:</label>
                             <?php echo getCompanyName($con,$fetch->organisation); ?>
                          </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Customer PO :</label>
                             <?php echo $fetch->po_no; ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Factory Name :</label>
                             <?php echo $fetch->factory_name; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Customer Name :</label>
                             <?php echo $fetch->companynm; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Factory Contact person :</label>
                              <?php echo $fetch->factory_contact; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Enter By:</label>
                            <?php echo $fetch->fullname; ?>                      
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Contact Person:</label>
                             <?php echo $fetch->shipping_contperson; ?>                      
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Factory Cell :</label>
                             <?php echo $fetch->factory_cell; ?>                        
                         </div>
                      </div>
                       <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">DO No :</label>
                             <?php echo $fetch->so_no; ?>                   
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Cell :</label>
                             <?php  echo $fetch->shipping_phone; ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Email:</label>
                             <?php echo $fetch->email; ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">DO Date :</label>
                             <?php echo date('d-m-Y', strtotime($fetch->so_date)); ?>                        
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Customer Email:</label>
                             <?php echo $fetch->cusmail; ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">SO NO :</label>
                             <?php echo $fetch->ref_id; ?>                        
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">SO Date:</label>
                            <?php echo date('d-m-Y', strtotime($fetch->po_date));?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Created On:</label>
                            <?php echo date('d-m-Y H:i:s', strtotime($fetch->created_on)); ?>
                          </div>
                      </div>
                   </div>
                   <div class="clearfix"></div>
                </form>
             </div>
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                 <div class="table-responsive">
                   <table class="table table-striped table-bordered table-hover">
                      <thead>
                         <tr class="bg-dark">
                            <th>Sl No</th>
                            <th>Material</th>
                            <th>UOM</th>
                            <th>HSN</th>
                            <th>Quantity</th>
                            <th>DO Isuued</th>
                            <th>Qty Pending</th>
                            <th>Qty Approved</th>
                         </tr>
                      </thead>
                      <tbody>
                         <?php
                            $po_no=$fetch->po_no;
                            $soid=$fetch->id;
                            $cusid=$fetch->customer_id;
                            $result = mysqli_query($con,"SELECT x.*,c.*,m.`model_name`,s.`qty_apprv`,s.`so_id` as soid FROM `crmwtp_po_details` x,crmwtp_po_items c,crmwtp_product_details m, crmwtp_soitems s  WHERE  x.`po_no`=s.`po_no` AND x.`status`='1'  AND c.`po_id`=x.`id` AND c.`material_id`=m.`id` and s.`material_id`=m.`id` AND x.`customer`='$cusid' and s.`so_id`='$soid' ORDER BY x.`id` DESC ");
                            $i=1;
                            while ($row3=mysqli_fetch_object($result)) {
                              $matid=$row3->material_id;
                              $soid=$row3->soid;
                               $sql2 = "SELECT SUM(x.qty_apprv) as total_issue,x.qty_balance FROM `crmwtp_soitems` x, crmwtp_solist y  WHERE x.`po_no`='$po_no' and x.material_id='$matid' and x.so_id='$soid' and y.id=x.so_id  and y.so_status!=6  ";
                              $res2 = mysqli_query($con, $sql2);
                              $row2 = mysqli_fetch_object($res2); 
                          ?>
                         <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $row3->model_name ?></td>
                            <td><?php echo $row3->uom ?></td>
                            <td><?php echo $row3->hsn ?></td>
                            <td><?php echo $row3->qty ?></td>
                            <td><?php echo $row2->total_issue ?></td>
                            <td><?php echo $row2->qty_balance;?></td>
                            <td><?php echo $row3->qty_apprv; ?></td>
                         </tr>
                         <?php $i++; } ?>
                      </tbody>
                   </table>
                 </div>
             </div>
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="customer_id">DELIVERY SCHEDULE : </label>
                    <?php echo  $fetch->delivery_schdl; ?>
                  </div>
                </div>
              </div>
         </div>
         
         <div class="row">
              <?php
                 $created_by = $fetch->created_by;
                 $url = 'crmwtp/do_details/approval_do_details.php?lo_type=pending';
                 $menuid = getMenuById($con,$url);
                 $deptid = getdeptid($con,$created_by);
                 $stage = $fetch->stage;
                 $status = $fetch->so_status;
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
                          <!--  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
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
                                       <input type="hidden" name="do_id" id="do_id" value="<?php echo $id; ?>">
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
                                             <th>Date & Time</th>
                                             <th>Message</th>
                                             <th>IP Address</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                           <?php
                                           $id =$_GET['view_id'];
                                           $query_action = mysqli_query($con ,"SELECT * FROM  crmwtp_solist_history WHERE do_id='$id' ORDER BY `id` DESC");
                                           $i=1;
                                            while($fatch=mysqli_fetch_object($query_action)){
                                      
                                            ?>
                                          <tr>
                                             <td><?php echo $i;?></td>
                                             <td class="text-warning2 fw-bolder">
                                               <?php echo $fatch->stage_remark; ?>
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
    function getMaterialName($con,$id){
      $query = mysqli_query($con,"SELECT model_name  FROM crmwtp_product_details WHERE id='$id' order by id DESC limit 1;");
      $row = mysqli_fetch_object($query);
      return $row->model_name;
    }

    function getStateName($con,$stid){
      $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
      $fthst = mysqli_fetch_object($splyqr);
      return $fthst->sname;
    }

    function getCompanyName($con,$comid){
      $splyqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$comid'");
      $fthst = mysqli_fetch_object($splyqr);
      return $fthst->organisation;
    }

    function getCompanyAddress($con,$addrid){
      $splyqr = mysqli_query($con, "SELECT * FROM `pur_address` WHERE `id`='$addrid'");
      $fthst = mysqli_fetch_object($splyqr);
      return $fthst->addrs_1.' ,'.$fthst->addrs_2.' ,'.$fthst->addrs_2;
    }    
?>

<?php
   $sessionid = $_SESSION['ERP_SESS_ID'];
   $url = 'crmwtp/do_details/approval_do_details.php?lo_type=pending';
   $menuid = getMenuById($con,$url);// provide menu id   
   $status = $fetch->so_status;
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
         var do_id = $('#do_id').val();
         var menu_id = $('#menu_id').val();
         var status  = $('#status').val();
         var stageno = $('#stage').val();
         var action  = 'approve';
         // alert(unique);
         if (msg == '') {
            $('#emessage').html(" Enter Message !");
            $('#errormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "do_app_function.php",
               data: {msg:msg,do_id:do_id,menu_id:menu_id,action:action,status:status,stageno:stageno},
               type: 'POST',
               success: function(data) {
                   alert('Approved successfully!!');
                   document.location.href=document.referrer; return false;
                   // console.log(data)  
               }
            });
         }
      });
      $('#rechecksubmit').click(function() {
         var msg = $('#recheckmessage').val();
         var do_id = $('#do_id').val();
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
               url: "do_app_function.php",
               data: {msg:msg,do_id:do_id,menu_id:menu_id,actionrecheck:actionrecheck,status:status,stageno:stageno},     
               type: 'POST',
               success: function(data) {
                  console.log(data);
                   alert('Rechecked successfully!!');
                    document.location.href=document.referrer; return false;   
               }
            });
         }
      });
      $('#cancelsubmit').click(function() {
         var msg = $('#cancelmessage').val();
         var do_id = $('#do_id').val();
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
               url: "do_app_function.php",
               data: {msg:msg,do_id:do_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno},
               type: 'POST',
               success: function(data) {
                  alert('Rechecked successfully');
                   document.location.href=document.referrer; return false;
                  // console.log(data);
               }
            });
         } 
      });
      $('#holdsubmit').click(function() {
          var msg = $('#holdmessage').val();
          var do_id = $('#do_id').val();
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
                  url: "do_app_function.php",
                  data: {msg:msg,do_id:do_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno},
                  type: 'POST',
                  success: function(data) {
                      alert('Hold successfully!!');
                      document.location.href=document.referrer; return false;
                  }
               });
            }
         });
    });
</script>





