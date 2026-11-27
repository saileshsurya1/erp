<?php
require_once('../../../auth.php');
require_once('../../../config.php');
$createdby = $_SESSION['ERP_SESS_ID'];
?>
<?php require_once '../../../new_header.php' ?>
<?php
$id=$_GET['id'];
$sql = mysqli_query($con, "SELECT * FROM `it_dev_task_create` WHERE `id`=".$id );
$fetch = mysqli_fetch_object($sql);
$status = $fetch->status;
?>
<script>
   function demo1(val){
      //alert(val);
     var msg          = $('#aprvn'+val).val();
     var aprvn        = $('#aprvn').val();
     var action       = 'approve';
    // var redireurl    = 'backend_change/aprvl_backend.php';
     if (msg == '') {
        $('#emessage').html(" Enter Message !");
        $('#errormessage').show().delay(6000).fadeOut();
        return false;
     } else {
        $.ajax({
         url: "<?php echo SITE_URL; ?>/basic/it_development/bcrc_request/bcrc_request_function.php",
           data: {val:val,msg:msg,aprvn:aprvn,action:action},
           type: 'POST',
           success: function(data) {
              //console.log(data);
                alert('Approved successfully!!');
                //  document.location.href='bcrc_approval_request.php';
                window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
           }
        });
     }
   }
   function demo(val){
     var msg          = $('#rjctn'+val).val(); 
     var rjctn        = $('#rjctn').val();
     var actioncancel = 'cancel';
     if (msg == '') {
         $("#cancelemessage").html("Enter Message !");
         $('#cancelerrormessage').show().delay(6000).fadeOut();
         return true;
      } else {
         $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/it_development/bcrc_request/bcrc_request_function.php",
            data: {val:val,msg:msg,rjctn:rjctn,actioncancel:actioncancel},
            type: 'POST',
            success: function(data) {
              // console.log(data);
                alert('Are You sure want to cancel!!');
                // document.location.href='bcrc_approval_request.php';
                window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
            }
         });
      }
   }
</script>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Request View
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
                            <label for="arrear">Request No:</label>
                             <?php echo $fetch->task_id; ?>                          
                         </div>
                      </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Request By:</label>
                             <?php 
                             $qry = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->assigned_by");
                             $qry1 = mysqli_fetch_object($qry);
                             echo $qry1->fullname; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Request Date:</label>
                             <?php echo date('d-m-Y', strtotime($fetch->created_on));  ?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Requirement Type:</label>
                              <?php 
                             if($fetch->task_type == '1') {
                                  echo $taskType = "New";
                                } elseif ($fetch->task_type == '2') {
                                   echo $taskType = "Modification";
                                } elseif ($fetch->task_type == '3') {
                                   echo $taskType = "Rectification";
                                }
                                elseif ($fetch->task_type == '4') {
                                   echo $taskType = "Complain";
                                }
                                elseif ($fetch->task_type == '5') {
                                  echo  $taskType = "Issue";
                                }
                                elseif ($fetch->task_type == '6') {
                                  echo  $taskType = "Improvement";
                                }
                                elseif ($fetch->task_type == '7') {
                                 echo $taskType = "Backend Change";
                                }
                                elseif ($fetch->task_type == '8') {
                                  echo $taskType = "Right Change";
                                }

                              ?>                            
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Module:</label>
                            <?php 
                             $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->modul'");
                             $ftchmod = mysqli_fetch_object($getmod);
                            echo $module = $ftchmod->menu_nme;
                             ?>                      
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Sub Module:</label>
                             <?php 
                             $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->sub_modul'");
                             $ftchsubmod = mysqli_fetch_object($getsubsubmod);
                            echo $submodule =  $ftchsubmod->menu_nme; ?>                      
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Developer:</label>
                             <?php 
                             $id = $fetch->id;
                                if($fetch->assigned_to != 0){
                                $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$id' AND x.assigned_to = y.id");
                                $fetch_name = mysqli_fetch_object($query1);
                               echo $developer = $fetch_name->fullname;
                              }else{
                               echo $developer = '';
                              } ?>                          
                         </div>
                      </div>
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Lead:</label>
                             <?php 
                             $id = $fetch->id;
                             if($fetch->reporter != 0){
                             $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$id' AND x.reporter = y.id");
                             $fetch_name = mysqli_fetch_object($query1);
                             echo $reporter = $fetch_name->fullname;
                             }else{
                             echo $reporter = '';
                             } ?>                     
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Coordinator:</label>
                            <?php 
                             $qry = mysqli_query($con,"SELECT x.task_id,x.messgae_by,y.id,y.fullname FROM it_dev_bcrc_message x,mstr_emp y WHERE task_id=$id AND x.messgae_by=y.id");
                              $qry1 = mysqli_fetch_object($qry);
                              echo $coordinator = $qry1->fullname; ?>                    
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Assigned TO Developer:</label>
                             <?php 
                             if($fetch->status == '5'){
                              echo "No";
                             }else if($fetch->status == '11'){
                              echo "Not Required";
                             }else{
                              echo "Yes";
                             }

                              ?>                     
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Assigned Date:</label>
                        <?php 
                           if($fetch->exp_start_date != 0000-00-00){
                             echo date('d-m-Y', strtotime($fetch->exp_start_date));
                          }else{
                           echo $fetch->exp_start_date = '' ;
                          }
                         ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="status" >Solve Date:</label>
                            <?php 
                           if($fetch->exp_end_date != 0000-00-00){
                             echo date('d-m-Y', strtotime($fetch->exp_end_date));
                          }else{
                           echo $fetch->exp_end_date = '' ;
                          }
                         ?>   
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="status" >Message:</label>
                            <?php  echo $fetch->description ; ?>   
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                             <label for="creator">Attachment:</label>
                             <?php
                             $attachments = explode(',', $fetch->attachment);
                             foreach ($attachments as $attachment) {
                                 $attachment = trim($attachment); 
                                 if (!empty($attachment)) {
                                     echo '<div style="margin-bottom: 10px;">';
                                     echo '<a href="attbcrc/' . $attachment . '" target="_blank"><img src="attbcrc/' . $attachment . '" style="width: 100px; display: block;"></a>';
                                     echo '<a href="attbcrc/' . $attachment . '" target="_blank">' . $attachment . '</a>';
                                     echo '</div>';
                                 }
                             }
                             ?>
                         </div>
                     </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                             <label for="creator">Url:</label>
                             <a href="<?php echo $fetch->url; ?>" target="_blank"><?php echo $fetch->url; ?></a>                 
                         </div>
                     </div>
                   </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="message" >Status:</label>
                            <?php 
                              $stat = $fetch->status;
                              if ($stat == 1) {
                                 $status = 'Completed';
                                  echo '<b><span style="color: blue;">' . $status . '</span></b>';
                              }
                              else if($stat == 2){
                                 $status = 'Inprogress';
                                  echo '<b><span style="color: green;">' . $status . '</span></b>';
                              }else if($stat == 6){
                                 $status = 'Issue';
                                  echo '<b><span style="color: lightblue;">' . $status . '</span></b>';
                              }
                              else if($stat == 7){
                                 $status = 'Requirement';
                                  echo '<b><span style="color: lightblue;">' . $status . '</span></b>';     
                              }
                              else if($stat == 8){
                                 $status = 'Modification';
                                  echo '<b><span style="color: lightblue;">' . $status . '</span></b>';  
                              }
                              else if($stat == 9){
                                 $status = 'Improvement';
                                  echo '<b><span style="color: lightblue;">' . $status . '</span></b>';   
                              }
                              else if($stat == 10){
                                 $status = 'Solved';
                                  echo '<b><span style="color: green;">' . $status . '</span></b>';   
                              }
                              else if($stat == 11){
                                 $status = 'No Issue';
                                  echo '<b><span style="color: green;">' . $status . '</span></b>';  
                              } 
                              else if($stat == 12){
                                 $status = 'User Pending';
                                  echo '<b><span style="color: orange;">' . $status . '</span></b>';  
                              }else if($stat == 13){
                                 $status = 'Recheck';
                                  echo '<b><span style="color: dark red;">' . $status . '</span></b>';  
                              }else{
                                 $status = 'Pending Request';
                                  echo '<b><span style="color: Red;">' . $status . '</span></b>';
                              }
                              ?>

                           </div>
                        </div>
                 <!--------------------Approver action-------------------->
                     <?php  
                     $qry = mysqli_query($con,"SELECT * FROM it_dev_bcrc_details WHERE task_id=$fetch->id");
                     $qry1 = mysqli_fetch_object($qry); 
                      if($_SESSION['ERP_SESS_ID']=='1' && $qry1->status==0){ ?>
                       
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="panel panel-default">
                              <div class="panel-heading bg-dark">
                                 <h5 class="fw-bolder m-0">Approver Action</h5>
                              </div>
                              <div class="panel-body">
                                 <?php
                                 $rejct_vet = mysqli_query($con,"SELECT * FROM `it_dev_task_create` WHERE id = '".$fetch->id."' ORDER BY id DESC");

                                 while($frejct = mysqli_fetch_object($rejct_vet)) {
                                 ?>
                              <script type="text/javascript">
                                 $(document).ready(function() {
                                   $('#rjctaprvl<?php echo $frejct->id; ?>').on('click', function(event) {
                                     if ($('#aprve<?php echo $frejct->id; ?>').is(":visible")) {
                                       $('#aprve<?php echo $frejct->id; ?>').hide();
                                     }
                                     $('#reject<?php echo $frejct->id; ?>').toggle('show');
                                     $('#rjctn').prop('required', true);
                                   });
                                   $('#stgaprvl<?php echo $frejct->id; ?>').on('click', function(event) {
                                     if ($('#reject<?php echo $frejct->id; ?>').is(":visible")) {
                                       $('#reject<?php echo $frejct->id; ?>').hide();
                                     } 
                                     $('#aprve<?php echo $frejct->id; ?>').toggle('show');
                                     $('#aprvn').prop('required', true);
                                   });
                                 });
                              </script>
                              <div class="panel-group" id="accordion">
                                 <button type="button" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl<?php echo $fetch->id; ?>">Approve</button>
                                 <button type="button" class="btn btn-danger btn-xs" name="rjctaprvl" id="rjctaprvl<?php echo $fetch->id; ?>">Reject</button>
                              </div>
                              <div id="reject<?php echo $frejct->id; ?>" style="display: none;">
                              <form method="post" class="forms-sample">
                                  <div class="row">
                                      <div class="col-lg-8">
                                          <div class="form-group">
                                              <label for="rjctn" style="color: #de140e;">Reject Reason</label>
                                              <textarea class="form-control" name="rjctn" id="rjctn<?php echo $frejct->id; ?>" rows="3" style="resize: none;" placeholder="Mention briefly why you want to cancel it"></textarea>
                                          </div>
                                      </div>
                                      <div class="col-lg-2">
                                          <input type="button" name="rejection" id="rejection<?php echo $frejct->id; ?>" value="Submit & Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder;" onclick="demo(<?php echo $frejct->id; ?>);">
                                      </div>
                                      <div class="col-lg-2 " id="cancelerrormessage" align="center">
                                          <div class="" style="padding-top: 35px;text-align: left;"> 
                                              <strong style="color:red;font-size: 14px;" id="cancelemessage"></strong>
                                          </div>
                                      </div>
                                   </div>
                                  </form>
                              </div>
                             <div id="aprve<?php echo $frejct->id; ?>" style="display: none;">
                                 <form method="post" class="forms-sample">
                                     <div class="row">
                                          <div class="col-lg-8">
                                              <div class="form-group">
                                                  <label for="aprvn" style="color: #5cb85c;">Approve Reason</label>
                                                  <textarea class="form-control" name="aprvn" id="aprvn<?php echo $frejct->id; ?>" rows="3" style="resize: none;" placeholder="Mention briefly why you want to approve it"></textarea>
                                              </div>
                                          </div>
                                          <div class="col-lg-2">
                                              <input type="button" name="approval" id="approval<?php echo $frejct->id; ?>" value="Submit" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder;" onclick="demo1(<?php echo $frejct->id; ?>);">
                                          </div>
                                          <div class="col-lg-2" id="errormessage" style="display:none;" align="center">
                                              <div class="" style="padding-top: 35px;text-align: left;">
                                                  <strong style="color:red;font-size: 14px;" id="emessage"></strong>
                                              </div>
                                          </div>
                                         </div>
                                     </form>
                                 </div> 
                                <?php }?>
                             </div>
                         </div>
                     </div>
                <?php } ?>
                        <!------------Approver Action---------->
       <!-----------------Collapsible Panel: ------------->
                    
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">Action Trail:</h5>
                </div>
                  <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-success">
                                       <th style="width: 73px;">Sl.NO</th>
                                       <th>Status</th>
                                       <th>Assigned By</th>
                                       <!-- <th>Assigned To</th> -->
                                       <th>Date & Time</th>
                                       <th>Message</th>
                                       <th>Attachment</th>
                                       <th>IP Address</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                     <?php
                                     $query_action = mysqli_query($con , "SELECT x.*,z.message,z.messgae_by,z.status as zstatus,z.ip_addrs,z.created_on as zcreate,z.attachment as zattach FROM it_dev_task_create x,it_dev_bcrc_message z WHERE x.id = '$id' AND x.id = z.task_id ORDER BY z.id DESC");

                                     $i=1;
                                      while($fatch=mysqli_fetch_object($query_action)){
                                
                                      ?>
                                    <tr>
                                       <td><?php echo $i;?></td>
                                       <td class="text-warning2 fw-bolder"><?php
                                        $stat = $fatch->zstatus;
                                             if ($stat == 1) {
                                                $status = 'Completed';
                                                 echo '<b><span style="color: blue;">' . $status . '</span></b>';
                                             }
                                             else if($stat == 2){
                                                $status = 'Inprogress';
                                                 echo '<b><span style="color: green;">' . $status . '</span></b>';
                                             }else if($stat == 6){
                                                $status = 'Issue';
                                                 echo '<b><span style="color: lightblue;">' . $status . '</span></b>';
                                             }
                                             else if($stat == 7){
                                                $status = 'Requirement';
                                                 echo '<b><span style="color: lightblue;">' . $status . '</span></b>';     
                                             }
                                             else if($stat == 8){
                                                $status = 'Modification';
                                                 echo '<b><span style="color: lightblue;">' . $status . '</span></b>';  
                                             }
                                             else if($stat == 9){
                                                $status = 'Improvement';
                                                 echo '<b><span style="color: lightblue;">' . $status . '</span></b>';   
                                             }
                                             else if($stat == 10){
                                                $status = 'Solved';
                                                 echo '<b><span style="color: green;">' . $status . '</span></b>';   
                                             }
                                             else if($stat == 11){
                                                $status = 'No Issue';
                                                 echo '<b><span style="color: green;">' . $status . '</span></b>';  
                                             } 
                                             else if($stat == 12){
                                                $status = 'User Completed';
                                                 echo '<b><span style="color: orange;">' . $status . '</span></b>';  
                                             }else if($stat == 13){
                                                $status = 'Recheck';
                                                 echo '<b><span style="color: dark red;">' . $status . '</span></b>';  
                                             }else{
                                                $status = 'Riser';
                                                 echo '<b><span style="color: Red;">' . $status . '</span></b>';
                                             }
                                       echo $fatch->stage_remark;?>
                                       </td>
                                       <td>
                                          <?php  $empdetailsm = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fatch->messgae_by'");

                                           $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                       <!-- <td><?php  $empdetailsm = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fatch->assign_to'");

                                           $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?> 
                                          </td> -->
                                       <td><?php echo $create = date('d-m-Y H:i:s', strtotime($fatch->zcreate));?></td>
                                       <td><?php echo $fatch->message;?></td>
                                       <td>
                                        <?php
                                        $attachments = explode(',', $fatch->zattach);
                                        foreach ($attachments as $attachment) {
                                            $attachment = trim($attachment); 
                                            if (!empty($attachment)) {
                                                echo '<div style="margin-bottom: 10px;">';
                                                echo '<a href="attbcrc/' . $attachment . '" target="_blank"><img src="attbcrc/' . $attachment . '" style="width: 100px; display: block; margin-bottom: 5px;"></a>';
                                                echo '<a href="attbcrc/' . $attachment . '" target="_blank">' . $attachment . '</a>';
                                                echo '</div>';
                                            }
                                        }
                                        ?>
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
<!--------------------------------------- /Collapsible Panel: ------------------------------->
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