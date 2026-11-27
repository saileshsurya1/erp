<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   require_once('../../new_header.php');
   $id=$_GET['id'];
    $query = mysqli_query($con,"SELECT * FROM `hr_call_tracking` WHERE `status` = '1' AND `id` = '$id'");
    $fetch = mysqli_fetch_object($query);
?>
<title>View Call Tracking Record Data : Suryam Group</title>


<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 text-center"> View Details
               <span class="float-right list_icon mt-1">
                  <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
               </span>
            </h4>
         </div>
      </div>
      <div class="row">
      	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h5 class="border-bottom fw-bolder">Basic info:-</h5>
            <fieldset>
               <div class="form-row mt-1">
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="jdno">JD No.:</label>
                        <?php echo $fetch->jd_no; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="job_title">Job Title:</label>
                        <?php echo $fetch->job_title; ?>
                     </div>
                  </div>

                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="name">Name: </label>
                        <?php echo $fetch->name; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="contact">Contact: </label>
                        <?php echo $fetch->contact; ?>
                     </div>
                  </div>

                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="email">Email:</label>
                        <?php echo $fetch->email; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="experience">Experience: </label>
                        <?php echo $fetch->experience; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="location">Location</label>
                        <?php echo $fetch->location;  ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="ctc">CTC: </label>
                        <?php echo $fetch->ctc; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="remark">Remarks:</label>
                        <?php echo $fetch->remarks; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="pgrad">Created on: </label>
                        <?php echo date('d-m-Y g:i A', strtotime($fetch->created_on)); ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="status">Status:</label>
                        <?php echo $fetch->is_shortlisted; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <?php if($fetch->mstr_type_dtl_id != 0) { ?>
                     <div class="form-group">
                        <label for="req_src">REQUIREMENT SOURCE:</label>
                        <?php
                           $mstr_type_data = mysqli_fetch_object(mysqli_query($con , "SELECT `id`,`mstr_type_value` FROM  `master_type_dtls` WHERE `id`='".$fetch->mstr_type_dtl_id."'"));
                           echo $mstr_type_data->mstr_type_value;
                           ?>
                     </div>
                     <?php } ?>
                  </div>
               </div>
            </fieldset>
         </div>
         <?php
            $id = $_GET['id'];
            $ttl = mysqli_query($con , "SELECT * FROM `hr_call_tracking_history` WHERE `cl_trcking_id` = $id");
            if (mysqli_num_rows($ttl) > 0){
         ?>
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
                                             <th>By</th>
                                             <th>Creation Date & Time</th>
                                             <th>Message</th>
                                             <th>IP Address</th>
                                             <th>Device ID</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $query_action = mysqli_query($con , "SELECT * FROM hr_call_tracking_history WHERE cl_trcking_id = '$id' ORDER BY `id` DESC");
                                               $i=1;
                                               while($fetch=mysqli_fetch_object($query_action)){
                                             ?>
                                          <tr>
                                             <td><?php echo $i;?></td>
                                             <td class="text-warning2 fw-bolder"><?php
                                                if($fetch->approval_status == 4){ echo "Hold";
                                                }else if($fetch->approval_status == 0){ echo "Initial";
                                                }else if($fetch->approval_status == 6){ echo "Reject";
                                                }else if($fetch->approval_status == 3){ echo "Recheck Request";
                                                }else if($fetch->approval_status == 2){echo "Approve";
                                                }else if($fetch->approval_status == 1){echo "Final Approval";
                                                }else { echo $fetch->message; }?></td>
                                             <td><?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->raise_prsn'");
                                                $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                             <td><?php echo date('d-m-Y g:i A', strtotime($fetch->created_on)); ?></td>
                                             <td><?php echo $fetch->message;?></td>
                                             <td><?php echo $fetch->ip_address;?></td>
                                             <td><?php echo $fetch->device_id;?></td>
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
         <?php } ?>

         <?php
            $id = $_GET['id'];
            $ttl = mysqli_query($con , "SELECT * FROM `hr_call_tracking_followup` WHERE `follow_up_id` = $id");
            if (mysqli_num_rows($ttl) > 0){
         ?>
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-heading bg-dark">
                  <h5 class="fw-bolder m-0">Follow Up Action Message:</h5>
               </div>
               <div class="panel-body">
                  <div class="panel-group" id="accordion">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <h4 class="panel-title">
                              <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Followup Status Details :</a>
                           </h4>
                        </div>
                        <div id="collapseTwo" class="panel-collapse collapse in">
                           <div class="panel-body">
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                       <thead>
                                          <tr class="bg-success">
                                             <th style="width: 73px;">Sl.NO</th>
                                             <th>Creation Date & Time</th>
                                             <th>Remarks</th>
                                             <th>Follow Up Date & Time</th>
                                             <th>Status</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $query_action = mysqli_query($con , "SELECT * FROM `hr_call_tracking_followup` WHERE `status` = '1' AND `follow_up_id` =". $id." ORDER BY `id` DESC");
                                               $i=1;
                                             while($fetch=mysqli_fetch_object($query_action)){
                                          ?>
                                          <tr>
                                             <td><?php echo $i;?></td>
                                             <td><?php echo date('d-m-Y g:i A', strtotime($fetch->created_on)); ?></td>
                                             <td><?php echo $fetch->remark; ?></td>
                                             <td><?php echo date('d-m-Y g:i A', strtotime($fetch->new_followup_dt)); ?></td>
                                             <td><?php echo $fetch->followup_status;?></td>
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
         <?php } ?>
      </div>
   </section>
</div>

<?php require_once('../../new_footer.php'); ?>









