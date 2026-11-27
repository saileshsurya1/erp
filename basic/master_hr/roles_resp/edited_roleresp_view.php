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
  $unique_id = $_GET['unique'];
  //echo  $hldy_id;   

}
 $sql = mysqli_query($con,"SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_role_editted` x INNER JOIN `prj_project` p ON x.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON x.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON x.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON x.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON x.`bu_name`= u.`id` WHERE x.`id`='$id'");
 $fetch = mysqli_fetch_object($sql);
?>
   <style>
        #hist {
            display: none;
        }
    </style>
    <div id="page-wrapper">
      <section class="top-sec">
          <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Edited Roles And Responsibility View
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
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Request By:</label>
                             <?php echo $fetch->c_by; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">EMP Name:</label>
                             <?php echo $fetch->emp_name; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Unique ID:</label>
                             <?php echo $fetch->unique_id; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Department:</label>
                              <?php echo $fetch->dept_name; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Organization:</label>
                            <?php echo $fetch->organisation; ?>                      
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Project:</label>
                             <?php echo $fetch->pname; ?>                      
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Sub Project:</label>
                             <?php echo $fetch->spname; ?>                         
                         </div>
                      </div>
                       <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Business Unit:</label>
                             <?php  
                                if ($fetch->bu_name == 0) {
                                  $bu_unit ="N/A" ;
                                } else {
                                  $bu_unit = $fetch->unit_name;
                                } 
                                echo $bu_unit; 
                              ?>                    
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
                <h4 class="border-bottom fw-bolder">Roles And Responsibility :</h4>
                <div class="table-responsive">
                   <table class="table table-striped table-bordered table-hover">
                      <thead>
                         <tr class="bg-dark">
                            <th>SL No</th>
                            <th>Work Description</th>
                            <th>No of Qty</th>
                            <th>Percentage %</th>
                            <th>Role</th>
                         </tr>
                      </thead>
                      <tbody>
                         <?php
                            $sql_role = mysqli_query($con,"SELECT * FROM hr_emp_role_details WHERE unique_id='$unique_id' AND edit_id='$fetch->edit_id' ORDER BY id");
                            $i=1;
                            while($fetch_role = mysqli_fetch_object($sql_role)){
                          ?>
                         <tr>
                            <td><?php echo $i++;?></td>
                            <td><?php echo $fetch_role->work;?></td>
                            <td><?php echo $fetch_role->qty;?></td>
                            <td><?php echo $fetch_role->percentage;?></td>
                            <td><?php echo $fetch_role->role;?></td>
                         </tr>
                         <?php } ?>
                      </tbody>
                   </table>
                </div>
             </div>
         </div>
                 <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="col-lg-3 col-md-3 col-sm-4 col-xs-6">
                  <div class="form-group" id="sd">
                      <button type="button" class="btn btn-primary btn-xs">Show Edited history</button>
                  </div>
              </div>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="table-responsive" id="hist">
               <table class="table table-striped table-bordered table-hover">
                  <thead>
                      <tr class="bg-dark">
                          <th>SL No</th>
                          <th>Organization:</th>
                          <th>Project:</th>
                          <th>Sub Project:</th>
                          <th>Business Unit:</th>
                          <th>Status:</th>
                          <th>Created On:</th>
                          <th>Details:</th>
                      </tr>
                  </thead>
                  <tbody>
                      <?php
                      $unique_id = $_GET['unique'];
                      $query_his = mysqli_query($con, "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_role_editted` x INNER JOIN `prj_project` p ON x.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON x.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON x.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON x.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON x.`bu_name`= u.`id` WHERE x.`unique_id`='$unique_id' ORDER BY `edit_id` DESC");

                      $i = 1;
                      while ($fetch_his = mysqli_fetch_object($query_his)) {
                      ?>
                      <tr>
                          <td><?php echo $i++; ?></td>
                          <td><?php echo $fetch_his->organisation; ?></td>
                          <td><?php echo $fetch_his->pname; ?></td>
                          <td><?php echo $fetch_his->spname; ?></td>
                          <td><?php  
                                if ($fetch_his->bu_name == 0) {
                                  $bu_unit ="N/A" ;
                                } else {
                                  $bu_unit = $fetch_his->unit_name;
                                } 
                                echo $bu_unit; 
                              ?>
                          </td>
                            <?php 
                                $stat = $fetch_his->app_status; 
                                $query_action = mysqli_query($con ,"SELECT * FROM  hr_emp_role_history WHERE unique_id='$unique_id' AND edit_id='$fetch_his->edit_id' ORDER BY `id` DESC");
                                $fatch=mysqli_fetch_object($query_action);
                                //for status color...
                                $st_style = '';
                                switch ($stat) {
                                    case '0':
                                        $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                                        break;
                                    case '6':
                                        $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                                        break;
                                    case '3':
                                        $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                                        break;
                                    case '1':
                                        $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                                        break;
                                    default:
                                        $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                                }
                                $status = $fatch->stage_remark;

                              ?>
                          <td><span class="badgepending" style="<?php echo $st_style;?>"><?php echo $status;?></span></td>                          
                          <td><?php echo date('d-m-Y H:i:s', strtotime($fetch_his->created_on)); ?></td>
                          <td>
                              <button type="button" class="btn btn-success btn-xs mb-1" onclick="showhistory('<?php echo $fetch_his->edit_id; ?>', '<?php echo $fetch_his->unique_id; ?>')">
                                  <i class="fa-solid fa-eye"></i> Details
                              </button>
                          </td>
                      </tr>
                      <?php } ?>
                  </tbody>
              </table>
            </div>
          </div>

          <div class="modal fade" id="myModal">
              <div class="modal-dialog modal-lg">
                  <div class="modal-content">
                      <div class="bg-success modal-header">
                          <h4 class="modal-title text-center"></h4>
                      </div>
                      <div class="modal-body" id="modalContent"></div>
                      <div class="bg-success modal-footer">
                          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                      </div>
                  </div>
              </div>
          </div>
        </div>
         <div class="row">
            <?php
               $created_by = $fetch->created_by;
               $url = 'master_hr/roles_resp/pending_roles_resp.php?lo_type=pending';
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
                           <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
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
                                       <input type="hidden" name="role_id" id="role_id" value="<?php echo $id ?>">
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
                                           $id =$_GET['view_id'];
                                           $query_action = mysqli_query($con ,"SELECT * FROM  hr_emp_role_history WHERE role_edited = '$id' AND unique_id='$unique_id' AND edit_id='$fetch->edit_id' ORDER BY `id` DESC");
                                           $i=1;
                                            while($fatch=mysqli_fetch_object($query_action)){
                                      
                                            ?>
                                          <tr>
                                             <td><?php echo $i;?></td>
                                             <td class="text-warning2 fw-bolder">
                                               <?php echo $fatch->stage_remark;?>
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
   $url = 'master_hr/roles_resp/pending_roles_resp.php?lo_type=pending';
   $menuid = getMenuById($con,$url);// provide menu id   
   $id =$_GET['view_id'];
   $sql = mysqli_query($con, "SELECT * FROM `hr_emp_role_editted` WHERE `id`=".$id );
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
         var role_id = $('#role_id').val();
         var menu_id = $('#menu_id').val();
         var status  = $('#status').val();
         var stageno = $('#stage').val();
         var unique  = <?php echo json_encode($unique_id); ?>;
         var edit_id = <?php echo json_encode($fetch->edit_id); ?>;
         var action  = 'approve';
         // alert(unique);
         if (msg == '') {
            $('#emessage').html(" Enter Message !");
            $('#errormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "edited_roleresp_app_function.php",
               data: {msg:msg,role_id:role_id,menu_id:menu_id,action:action,status:status,stageno:stageno,unique:unique,edit_id:edit_id},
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
         var role_id = $('#role_id').val();
         var menu_id = $('#menu_id').val();
         var status  = $('#status').val();
         var stageno = $('#stage').val();
         var unique  = <?php echo json_encode($unique_id); ?>;
         var edit_id = <?php echo json_encode($fetch->edit_id); ?>;
         var actionrecheck = 'recheck';
         //alert(msg);
         if (msg == '') {
            
            $('#recheckemessage').html(" Enter Message !");
            $('#recheckerrormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "edited_roleresp_app_function.php",
               data: {msg:msg,role_id:role_id,menu_id:menu_id,actionrecheck:actionrecheck,status:status,stageno:stageno,unique:unique,edit_id:edit_id},     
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
         var role_id = $('#role_id').val();
         var menu_id = $('#menu_id').val();
         var status = $('#status').val();
         var stageno = $('#stage').val();
         var unique  = <?php echo json_encode($unique_id); ?>;
         var edit_id = <?php echo json_encode($fetch->edit_id); ?>;
         var actioncancel = 'cancel';
         //alert(stageno);
         if (msg == '') {
            $('#cancelemessage').html(" Enter Message !");
            $('#cancelerrormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "edited_roleresp_app_function.php",
               data: {msg:msg,role_id:role_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno,unique:unique,edit_id:edit_id},
               type: 'POST',
               success: function(data) {
                  alert('Cancelled! successfully');
                   document.location.href=document.referrer; return false;
                  // console.log(data);
               }
            });
         } 
      });
      $('#holdsubmit').click(function() {
          var msg = $('#holdmessage').val();
          var role_id = $('#role_id').val();
          var menu_id = $('#menu_id').val();
          var status = $('#status').val();
          var stageno = $('#stage').val();
          var unique  = <?php echo json_encode($unique_id); ?>;
          var edit_id = <?php echo json_encode($fetch->edit_id); ?>;
          var actionhold = 'hold';
           // alert(menu_id);
            if (msg == '') {
               $('#holdemessage').html(" Enter Message !");
               $('#holderrormessage').show().delay(6000).fadeOut();
               return false;
            } else {
               $.ajax({
                  url: "edited_roleresp_app_function.php",
                  data: {msg:msg,role_id:role_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno,unique:unique,edit_id:edit_id},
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

<script>
  $(document).ready(function(){

      $("#sd button").click(function() {
          $("#hist").slideToggle();
      });
      function getOrdinalSuffix(n) {
          var s = ["th", "st", "nd", "rd"],
              v = n % 100;
          return n + (s[(v - 20) % 10] || s[v] || s[0]);
      }
      window.showhistory = function(edit_id, unique_id) {
          // alert(unique_id);
          $.ajax({
              url: 'history_search.php',
              data: { edit_id: edit_id, unique_id: unique_id },
              type: 'POST',
              success: function(bat) {
                  var sd = $.trim(bat);

                  // Show the modal
                  $('#myModal').modal('show');
                   // Update modal title
                  $('#myModal .modal-title').html("Details of " + getOrdinalSuffix(edit_id) + " Time");
                  $('#modalContent').html(sd);
              }
          });
      }
  });
</script>




