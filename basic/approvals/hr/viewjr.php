<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>View Details: Suryam Group</title>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h4 class="alert-success p-3 fw-bolder text-center">
               View Details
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
               <?php
               $id = $_GET['id'];
               $query = mysqli_query($con, "SELECT * FROM `hr_manpower_requisition`  WHERE id=$id");
               $fetch = mysqli_fetch_object($query);
               ?>
               <div class="form-row mt-1">
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="jureq">Job Request No.: </label>
                        <?php echo $fetch->jrno; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="inpro">Location: </label>
                        <?php
                        $lctn_qry = mysqli_query($con, "SELECT id,lname FROM hr_location WHERE id='$fetch->location'");
                        $lc_ft = mysqli_fetch_object($lctn_qry);
                        echo $lc_ft->lname;
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="jureq">Justification For The Requirement: </label>
                        <?php echo $fetch->justi_req; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="inpro">Interdepartmental promotion possible or not?: </label>
                        <?php
                        if ($fetch->indept_prom == 'New') {
                           echo "No";
                        } else {
                           echo "Yes";
                        }
                        ?>
                     </div>
                  </div>
                  <?php $prom = $fetch->indept_prom;
                  if ($prom == "New") { ?>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="dept">Department: </label>
                           <?php
                           $dept_qry = mysqli_query($con, "SELECT * FROM hr_department WHERE status='1'  AND id=" . $fetch->dept_id);
                           $dept_ftch = mysqli_fetch_object($dept_qry);
                           echo $dept_ftch->dept_name;
                           ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="org">Organization: </label>
                           <?php
                           $org_qry = mysqli_query($con, "SELECT * FROM prj_organisation WHERE status='1'  AND id=" . $fetch->org_id);
                           $org_ftch = mysqli_fetch_object($org_qry);
                           echo $org_ftch->organisation;
                           ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="pname">Reporting Person:</label>
                           <?php
                           $query1l = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1'  AND id=" . $fetch->repo_person_id);
                           $resul1l = mysqli_fetch_object($query1l);
                           echo $resul1l->fullname;
                           ?>
                        </div>
                     </div>
                  <?php } else { ?>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="promo">Who Can Be Promote?:</label>
                           <?php
                           $emp = $fetch->who_promotion;
                           $ft_prm = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1'  AND id=" . $fetch->who_promotion);
                           $ec_prm = mysqli_fetch_object($ft_prm);
                           echo $ec_prm->fullname;
                           ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="dept">Department: </label>
                           <?php
                           $dept_qry = mysqli_query($con, "SELECT * FROM hr_department WHERE status='1'  AND id=" . $fetch->dept_id);
                           $dept_ftch = mysqli_fetch_object($dept_qry);
                           echo $dept_ftch->dept_name;
                           ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="org">Organization: </label>
                           <?php
                           $org_qry = mysqli_query($con, "SELECT * FROM prj_organisation WHERE status='1'  AND id=" . $fetch->org_id);
                           $org_ftch = mysqli_fetch_object($org_qry);
                           echo $org_ftch->organisation;
                           ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="pname">Reporting Person:</label>
                           <?php $query1l = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1'  AND id=" . $fetch->repo_person_id);
                           $resul1l = mysqli_fetch_object($query1l);
                           echo $resul1l->fullname;
                           ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="jloca">Job Location:</label>
                           <?php $qryl = mysqli_query($con, "SELECT * FROM hr_location WHERE status='1'  AND id=" . $fetch->job_loc_id);
                           $lc_ft = mysqli_fetch_object($qryl);
                           echo $lc_ft->lname; ?>
                        </div>
                     </div>
                  <?php } ?>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="jobt">Job Title: </label>
                        <?php echo $fetch->job_title; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="hqual">Highest Qualification: </label>
                        <?php echo $fetch->high_qual; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="created_on">Created On:</label>
                        <?php echo date('d-m-Y g:i A', strtotime($fetch->created_on)); ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="expe">Experience:</label>
                        <?php echo $fetch->experience; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="skill">Skills: </label>
                        <?php
                        $id = $_GET['id'];
                        $q = mysqli_query($con, "SELECT x.*,y.* FROM `hr_manpower_requisition` y , `hr_manpower_skill` x WHERE y.unique_id = x.unique_id AND y.id = $id AND x.status = '1' ");
                        while ($rows = mysqli_fetch_assoc($q)) {
                           echo "<span>" . $rows['skill_name'] . "</span></br>";
                        }
                        ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="etise">Expertise: </label>
                        <?php echo $fetch->expertise; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="tposi">Top 3 Goals For The Position:</label>
                        <?php
                        $id = $_GET['id'];
                        $q = mysqli_query($con, "SELECT x.*,y.* FROM `hr_manpower_requisition` x , `hr_manpower_goal` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");
                        while ($rows = mysqli_fetch_assoc($q)) {
                           echo "<span>" . $rows['goal_name'] . "</span></br>";
                        }
                        ?>
                     </div>
                  </div>

                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="hilev">Hierarchy Level:</label>
                        <?php echo $fetch->hier_level; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="Roles">Roles: </label>
                        <?php
                        $id = $_GET['id'];
                        $q = mysqli_query($con, "SELECT x.*,y.* FROM `hr_manpower_requisition` x , `hr_manpower_role` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");
                        while ($rows = mysqli_fetch_assoc($q)) {
                           echo "<span>" . $rows['role_name'] . "</span></br>";
                        }
                        ?>
                     </div>
                  </div>
               </div>

               <?php
                  $created_by = $fetch->req_meb_id;
                  $url = 'hr/managemanpower_approvallist_new.php';
                  $menuid = getMenuById($con,$url);
                  $deptid = getdeptid($con,$created_by);
                  $stage = $fetch->aprove_stage;
                  $status = $fetch->apprv_status;
                  $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
                  // echo "created_by :- ".$action_button_show;
                  $empdtls = explode(',',$action_button_show);
                  if( $status != '3' && in_array($sessionid, $empdtls)){
               ?>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading clearfix p-1 bg-dark">
                           <div class="pull-left">
                              <div class="nav nav-pills">
                                 <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
                                 <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                                 <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                                 <?php if ($status != '4' && $status != '3' && in_array($sessionid, $empdtls)) { ?>
                                    <a class="btn btn-primary" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                                 <?php } ?>

                                 <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body p-1">
                           <div class="tab-content p-0">
                              <div class="tab-pane fade active in" id="approvel-pills">
                                 <div class="row">
                                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                                       <div class="form-group">
                                          <label for="reqaprvlmsg">
                                             <h5 class="fw-bolder m-0">Approver Reason</h5>
                                          </label>
                                          <textarea class="form-control" name="approval_req" id="reqaprvlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Approve it"></textarea>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                       <input type="button" onclick="actionfunction('approved','<?= $id ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                                    </div>
                                 </div>
                              </div>
                              <div class="tab-pane fade" id="recheck-pills">
                                 <div class="row">
                                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                                       <div class="form-group">
                                          <label for="reqcheckmsg">
                                             <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                          </label>
                                          <textarea class="form-control" name="recheck_req" id="reqcheckmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Recheck it"></textarea>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                       <input type="button" onclick="actionfunction('recheck','<?= $id ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                                    </div>
                                 </div>
                              </div>
                              <div class="tab-pane fade" id="reject-pills">
                                 <div class="row">
                                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                                       <div class="form-group">
                                          <label for="reqrejlmsg">
                                             <h5 class="fw-bolder m-0">Reject Reason</h5>
                                          </label>
                                          <textarea class="form-control" name="reject_req" id="reqrejlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Reject it"></textarea>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                       <input type="button" onclick="actionfunction('reject','<?= $id ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                                    </div>
                                 </div>
                              </div>
                              <div class="tab-pane fade" id="hold-pills">
                                 <div class="row">
                                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                                       <div class="form-group">
                                          <label for="reqholdlmsg">
                                             <h5 class="fw-bolder m-0">Hold Reason</h5>
                                          </label>
                                          <textarea class="form-control" name="hold_req" id="reqholdlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Hold it"></textarea>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                       <input type="button" onclick="actionfunction('hold','<?= $id ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- /.panel-body -->
                  </div>
               <?php }
                  $id = $_GET['id'];
                  $ttl = mysqli_query($con, "SELECT * FROM `hr_manpowerreq_message` WHERE `manpwr_id` = $id");
                  if (mysqli_num_rows($ttl) > 0) {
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
                                       <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i>&nbsp;&nbsp;&nbsp; Status Details :</a>
                                    </h4>
                                 </div>
                                 <div id="collapseOne" class="panel-collapse collapse in">
                                    <div class="panel-body p-1">

                                       <div class="table-responsive">
                                          <table class="table table-striped table-bordered mb-0">
                                             <thead>
                                                <tr class="bg-success">
                                                   <th style="width: 73px;">Sl.NO</th>
                                                   <th>Status</th>
                                                   <th>By</th>
                                                   <th>Date</th>
                                                   <th>Message</th>
                                                   <th>IP Address</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                $query_action = mysqli_query($con, "SELECT * FROM hr_manpowerreq_message WHERE manpwr_id = '$id' ORDER BY `id` DESC");
                                                $i = 1;
                                                while ($fatch = mysqli_fetch_object($query_action)) {
                                                ?>
                                                   <tr>
                                                      <td><?php echo $i; ?></td>
                                                      <td class="text-warning2 fw-bolder">
                                                         <?php
                                                         if ($fatch->stage_remark == NULL) {
                                                            if ($fatch->approval_status == 4) {
                                                               echo "Hold";
                                                            } else if ($fatch->approval_status == 0) {
                                                               echo "Initial";
                                                            } else if ($fatch->approval_status == 6) {
                                                               echo "Reject";
                                                            } else if ($fatch->approval_status == 3) {
                                                               echo "Recheck Request";
                                                            } else if ($fatch->approval_status == 2) {
                                                               echo "Approve";
                                                            } else if ($fatch->approval_status == 1) {
                                                               echo "Final Approval";
                                                            } else {
                                                               echo $fatch->massages;
                                                            }
                                                         } else {
                                                            echo $fatch->stage_remark;
                                                         }
                                                         ?>
                                                      </td>
                                                      <td><?php $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->message_by'");
                                                            $empdtlsm = mysqli_fetch_object($empdetailsm);
                                                            echo $empdtlsm->fullname; ?> </td>
                                                      <td><?php $new_date_created_on = date('d-m-y g:i A', strtotime($fatch->created_on));
                                                            echo $new_date_created_on ?></td>
                                                      <td><?php echo $fatch->massages; ?></td>
                                                      <td><?php echo $fatch->ip_address;?></td>
                                                   </tr>
                                                <?php $i++;
                                                } ?>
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
               <?php } ?>
            </fieldset>
         </div>
      </div>
   </section>
</div>

<!-- /# page wrapper -->
<?php require_once('../../new_footer.php'); ?>
<!-- /#wrapper -->
<script type="text/javascript">
   function actionfunction(action, id, stageno, status, menuid, sessid) {
      if (confirm(action) == true) {
         if (action == 'approved') {
            var reqaprvlmsg = $("#reqaprvlmsg").val();
            if (reqaprvlmsg == '') {
               $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
               $(".reqaprvlmsgmsg").delay(4000).fadeOut();
               $('#reqaprvlmsg').css("border", "1px solid #ec1313");
               $('#reqaprvlmsg').focus();
               return false;
            } else {
               $.ajax({
                  url: "<?php echo SITE_URL; ?>/basic/hr/manpowerapprovalajax.php",
                  data: {
                     'reqaprvlmsg': reqaprvlmsg,
                     'id': id,
                     'action': action,
                     'status': status,
                     'stageno': stageno,
                     'menuid': menuid
                  },
                  type: 'POST',
                  success: function(data) {
                     window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                     window.close();
                     window.opener.location.reload();
                  }
               });
            }
         } else if (action == 'reject') {
            var reqaprvlmsg = $("#reqrejlmsg").val();
            if (reqaprvlmsg == '') {
               $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
               $(".reqaprvlmsgmsg").delay(4000).fadeOut();
               $('#reqrejlmsg').css("border", "1px solid #ec1313");
               $('#reqrejlmsg').focus();
               return false;
            } else {
               $.ajax({
                  url: "<?php echo SITE_URL; ?>/basic/hr/manpowerapprovalajax.php",
                  data: {
                     'reqaprvlmsg': reqaprvlmsg,
                     'id': id,
                     'action': action,
                     'status': status,
                     'stageno': stageno,
                     'menuid': menuid
                  },
                  type: 'POST',
                  success: function(data) {
                     window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                     window.close();
                     window.opener.location.reload();
                  }
               });
            }
         } else if (action == 'recheck') {
            var reqaprvlmsg = $("#reqcheckmsg").val();
            if (reqaprvlmsg == '') {
               $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
               $(".reqaprvlmsgmsg").delay(4000).fadeOut();
               $('#reqcheckmsg').css("border", "1px solid #ec1313");
               $('#reqcheckmsg').focus();
               return false;
            } else {
               $.ajax({
                  url: "<?php echo SITE_URL; ?>/basic/hr/manpowerapprovalajax.php",
                  data: {
                     'reqaprvlmsg': reqaprvlmsg,
                     'id': id,
                     'action': action,
                     'status': status,
                     'stageno': stageno,
                     'menuid': menuid
                  },
                  type: 'POST',
                  success: function(data) {
                     window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                     window.close();
                     window.opener.location.reload();
                  }
               });
            }
         } else if (action == 'hold') {
            var reqaprvlmsg = $("#reqholdlmsg").val();
            if (reqaprvlmsg == '') {
               $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
               $(".reqaprvlmsgmsg").delay(4000).fadeOut();
               $('#reqholdlmsg').css("border", "1px solid #ec1313");
               $('#reqholdlmsg').focus();
               return false;
            } else {
               $.ajax({
                  url: "<?php echo SITE_URL; ?>/basic/hr/manpowerapprovalajax.php",
                  data: {
                     'reqaprvlmsg': reqaprvlmsg,
                     'id': id,
                     'action': action,
                     'status': status,
                     'stageno': stageno,
                     'menuid': menuid
                  },
                  type: 'POST',
                  success: function(data) {
                     window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                     window.close();
                     window.opener.location.reload();
                  }
               });
            }
         }

      } else {

      }
   }
</script>