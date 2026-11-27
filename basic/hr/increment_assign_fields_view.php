<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../approvalmatrixfunction.php');
   ?>
<?php 
   if(isset($_GET['viewid'])){
   $viewid = $_GET['viewid'];
   }
   if(isset($_GET['type'])){
   $typee = $_GET['type']; 
    }
   if($typee == 'old'){             
   $qry = mysqli_query($con, "SELECT x.*, z.`lname`, d.`dept_name`, f.`fullname`, o.`organisation` FROM `hr_assignment_promotion_archive_new` x, `hr_location` z, `hr_department` d,`mstr_emp` f, `prj_organisation` o WHERE x.`location` = z.`id` AND x.`department` = d.`id` AND x.`dept_head`=f.`id` AND x.`org_nm`=o.`id` AND x.`employee_name` = '$viewid' AND x.`status_action` <> '6' ORDER BY x.`id` DESC LIMIT 0, 1");
    } else if($typee == 'new'){
   $qry = mysqli_query($con, "SELECT x.*, z.`lname`, d.`dept_name`, f.`fullname`, o.`organisation` FROM `hr_assignment_promotion_archive_new` x, `hr_location` z, `hr_department` d,`mstr_emp` f, `prj_organisation` o WHERE x.`location` = z.`id` AND x.`department` = d.`id` AND x.`dept_head`=f.`id` AND x.`org_nm`=o.`id` AND x.`promo_new_emp_id` = '$viewid' AND x.`status_action` <> '6' ORDER BY x.`id` DESC LIMIT 0, 1");
   }
     $fetch = mysqli_fetch_object($qry);
    ?> 
<?php require_once '../new_header.php' ?>
<title>View Details: Suryam Group</title>
<script>
   $('.backbtn').click(function() {
       
   });
</script>
<style type="text/css">th, td{ white-space:nowrap; }
   .scrollable-msg{
  max-height: 300px;
  overflow-y: auto;
  overflow-x: hidden;
  overscroll-behavior: contain;
}
</style>
<div id="page-wrapper">
   <section class="top-sec">
         <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12">
               <h4 class="alert-success p-3 fw-bolder">PTI Details</h4>
               <div class="list_icon text-right mb-2">
                  <a onClick='javascript:history.go(-1)'><i class="fa-duotone fa-square-left fa-2xl"></i></a>
               </div>

           </div>
         </div>
   

      <div class="row">
            <fieldset>
            
               <div class="col-lg-12 col-md-12">
                  <legend>
                     <h5><b>Current Details:-</b><?php if($fetch->form_type=="P"){ echo "Promotion";;}
                        else if($fetch->form_type=="I"){echo "Increment";}
                        else if($fetch->form_type=="T"){echo "Transfer";}
                        else if($fetch->form_type=="PT"){echo "Promotion and Transfer";}
                        else if($fetch->form_type=="IP"){echo "Increment and Promotion"; }
                        else if($fetch->form_type=="IT"){echo "Increment and Transfer"; }
                        else if($fetch->form_type=="PTI"){ echo "Promotion, Transfer and Increment"; }?></h5>
                  </legend>
               </div>
               <div class="col-lg-12">
               
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="employee_name">Employee Name: </label>
                        <?php
                           if(isset($_GET['viewid']))
                           {
                           $viewid = $_GET['viewid'];
                           $typ12= $_GET['type'];
                           if($typ12 == 'new'){
                           $qry2 = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `mstr_ref_id`='$viewid'");                  
                           } else if($typ12 == 'old'){
                           
                           $qry2 = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$viewid'");
                           }
                           $qry_res2 = mysqli_fetch_object($qry2);   
                           echo $qry_res2->fullname;
                           }
                           ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="department">Department: </label>
                        <?php echo $fetch->dept_name; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="designation">Designation: </label>
                        <?php echo $fetch->designation; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="from_date">From Date: </label>
                        <?php echo $fetch->from_dt; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="consolidated">Consolidated: </label>
                        <?php echo $fetch->consolidated_or_not; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="Organisation">Organisation: </label>
                        <?php echo $fetch->organisation; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="pf">PF: </label>
                        <?php echo $fetch->pf; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="esi">ESI: </label>
                        <?php echo $fetch->esi; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="dept_head">Department Head: </label>
                        <?php echo $fetch->fullname; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="Location">Location: </label>
                        <?php echo $fetch->lname; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="ctc">Previous CTC: </label>
                        <b><i> &#8377;  
                        <?php
                           $a = $fetch->inc_present_ctc;
                           $b = $fetch->inc_increment;
                           $c = $a-$b;
                           echo $c;
                            ?>
                        </i></b>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="increment">Increment: </label>
                        <b><i> &#8377; <?php echo $fetch->inc_increment; ?></i></b>          
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="increment">Present CTC: </label>
                        <b><i> &#8377; <?php echo $fetch->inc_present_ctc; ?></i></b>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="basic">BASIC: </label>
                        <?php echo $fetch->basic; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="hra">HRA: </label>
                        <?php echo $fetch->hra; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="ca">CA: </label>
                        <?php echo $fetch->ca; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="ma">MA: </label>
                        <?php echo $fetch->ma; ?>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="gross">Gross: </label>
                        <?php echo $fetch->gross; ?>
                     </div>
                  </div>
               </div>
               <?php 
                  $url = "hr/increment_allrequest.php?apprv=1";
                   $menuid = getMenuById($con, $url);
                    
                   $sessionid = $_SESSION['ERP_SESS_ID'];
                   $maintable = "hr_assignment_promotion_archive_new";
                  
                   $stage_no = $fetch->stage_no;
                  
                   $status = $fetch->status_action;
                  
                   $approver = checkbutton($con, $menuid, $stage_no, $status, '', '', $deptid, '', $created_by);
                  
                   $approvers_array = explode(",", $approver);
                  
                   $cntapprvrs = count($approvers_array);
                  
                                                    
                  
                   if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1 && $status != '') {
                  ?> 
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                           <div class="nav nav-pills">
                              <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approval</a>
                              <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                           </div>
                        </div>
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body p-1">
                        <div class="tab-content p-0">
                           <div class="tab-pane fade active in" id="approvel-pills">
                              <div class="row">
                                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="approve_rf">
                                          <h5 class="fw-bolder m-0">Approver Reason</h5>
                                       </label>
                                       <textarea class="form-control" name="approve_rf" id="approve_rf" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Approve it"></textarea>
                                    </div>
                                    <div class="col-md-12" id="errorappr_msg" style="display:none;" align="center">
                                       <strong style="color:red;font-size: 10px;" id="appr_msgmsg"></strong>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4"> 
                                    <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                    <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                    <input type="button" name="fapprove" id="fapprove" value="Submit" class="btn btn-success mr-2 mt-4">
                                 </div>
                              </div>
                           </div>
                           <div class="tab-pane fade" id="reject-pills">
                              <div class="row">
                                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="cancel_rf">
                                          <h5 class="fw-bolder m-0">Reject Reason</h5>
                                       </label>
                                       <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Reject it"></textarea>
                                    </div>
                                    <div class="col-md-12" id="errorrejct_msg" style="display:none;" align="center">
                                       <strong style="color:red;font-size: 10px;" id="rejct_msgmsg"></strong>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                    <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                    <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                    <input type="button" name="fcancel" id="fcancel" value="Submit" class="btn btn-success mr-2 mt-4">
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- /.panel-body -->
                  </div>
               </div>
               <?php }
                  $custmrhistry = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `hr_assignment_promotion_archive_history_details` x, `mstr_emp` y  WHERE x.`created_by`=y.`id` AND `pti_id` = '$fetch->id'  ORDER BY `id` DESC");
                  
                  if (mysqli_num_rows($custmrhistry) > 0) {
                  
                  ?>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body scrollable-msg">
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered table-hover">
                              <thead>
                                 <tr class="bg-success">
                                    <th style="width: 73px;">Sl.NO</th>
                                    <th>Status</th>
                                    <th>By</th>
                                    <th>Date</th>
                                    <th>Message</th>
                                    <th>Device ID</th>
                                    <th>IP Address</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                    $i = 1;
                                    
                                    while ($row = mysqli_fetch_object($custmrhistry)) {
                                    
                                        
                                    
                                        if ($row->act_status == '1') {
                                    
                                            $status = 'Pending';
                                    
                                        } else if ($row->act_status == '4') {
                                    
                                            $status = 'Hold';
                                    
                                        } else if ($row->act_status == '2') {
                                    
                                            $status = 'Approved';
                                    
                                        } else if ($row->act_status == '6') {
                                    
                                            $status = 'Reject';
                                    
                                        } else if ($row->act_status == '3') {
                                    
                                            $status = 'Recheck';
                                    
                                        } else if ($row->act_status == '0') {
                                    
                                            $status = 'Raised';
                                    
                                        }
                                    
                                    ?>
                                 <tr>
                                    <td><?php echo $i ?></td>
                                    <td class="fw-bolder"><?php echo $status; ?></td>
                                    <td><?php echo $row->fullname; ?></td>
                                    <td><?php echo $row->created_at; ?></td>
                                    <td><?php echo $row->message; ?></td>
                                    <td></td>
                                    <td></td>
                                 </tr>
                                 <?php $i++;
                                    } ?>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
               <?php }?>   
            </fieldset>
            <script>
               $(document).on('click', '#fcancel', function(e) {                
                                          var msg = $('#cancel_rf').val();
                                            
                                       <?php  if($typee == 'new'){?>
                                          var rej_id = '<?php echo $fetch->promo_new_emp_id;?>';
                                  var emp_typ = 'new';
                                         <?php }
                  else if($typee == 'old'){  ?>
                                           var rej_id = '<?php echo $fetch->employee_name;?>';
                                  var emp_typ = 'old';
                                        <?php  }?>
                                        var menu_id = $('#menu_id').val();
                                        var stage_no = $('#stage_no').val();
                                          if (msg == '') {
               
                                        $("#rejct_msgmsg").html("! Enter Message!");
               
                                        $("#errorrejct_msg").show().delay(6000).fadeOut();
               
                                        $('#cancel_rf').css("border", "1px solid #ec1313");
               
                                        $('#cancel_rf').focus();
               
                                        return false;
               
                                    } 
                                          if(msg != ''){
                                              $.ajax({
                                                  url:'increment_check_apprv_reject_msg.php',
                                                  data:{message:msg,reject_id:rej_id,type:emp_typ,menu_id:menu_id,stage_no:stage_no,pti_id:<?php echo $fetch->id;?>},
                                                  type:'POST',
                                                  success:function(bat){
                                                      var sd = $.trim(bat);                                        
                                                  }
                                              });
                                          } 
                              swal({
                                type: 'success',
                                title: "<b style='color:red;'>Rejected Successfully!</b>",
                                text: 'Your Submitted Message: ' + msg,
                                html: true
                              }, function () { window.location.href="increment_allrequest.php?apprv=1"; });
               
                            
                          });        
               
                  $(document).on('click', '#fapprove', function(e) {            
                                        var msg = $('#approve_rf').val(); 
                                        var menu_id = $('#menu_id').val(); 
                                        var stage_no = $('#stage_no').val();   
                                        <?php   if($typee == 'new'){?>
                                          var aprv_id = '<?php echo $fetch->promo_new_emp_id;?>';
                                  var emp_typ_aprv = 'new';
                                         <?php }
                  else if($typee == 'old'){  ?>
                                           var aprv_id = '<?php echo $fetch->employee_name;?>';
                                  var emp_typ_aprv = 'old';
                                         <?php } ?>
                                          if (msg == '') {
               
                                        $("#appr_msgmsg").html("! Enter Message!");
               
                                        $("#errorappr_msg").show().delay(6000).fadeOut();
               
                                        $('#approve_rf').css("border", "1px solid #ec1313");
               
                                        $('#approve_rf').focus();
               
                                        return false;
               
                                    }                                                
                                          if(msg != ''){
                                              $.ajax({
                                                  url:'increment_check_apprv_reject_msg.php',                                    
                                                  data:{aprv_msg:msg,aprv_id:aprv_id,apprv_type:emp_typ_aprv,menu_id:menu_id,stage_no:stage_no,pti_id:<?php echo $fetch->id;?>},
                                                  type:'POST',
                                                  success:function(bat){
                                                      var sd = $.trim(bat); 
                                                                                       
                                                  }
                                              });
                                          }
                              swal({
                                type: 'success',
                                title: "<b style='color:red;'>Approved Successfully!</b>",
                                text: 'Your Submitted Message: ' + msg,
                                html: true
                              }, function () { window.location.href="increment_allrequest.php?apprv=1"; });           
                          });        
            </script>
            <!--for sadmin approval and rejection-->     
            <?php
               if($typee == 'new'){
                   $chkqry = mysqli_query($con,"SELECT * FROM `hr_assignment_promotion_archive_new` WHERE `promo_new_emp_id` = '$viewid' AND `status` = '1'");
               } 
                 else if($typee == 'old'){
                  $chkqry = mysqli_query($con,"SELECT * FROM `hr_assignment_promotion_archive_new` WHERE `employee_name` = '$viewid' AND `status` = '1'");  
               
               }
               
                 $countdta = mysqli_num_rows($chkqry);
               if($countdta>0)
               {?>
            <fieldset>
               <legend>
                  <h5><b>Previous Details:-</b></h5>
               </legend>
               <div class="panel-body">
                  <div class="table-responsive">
                     <table class="table table-bordered">
                        <thead>
                           <tr style="background-color:#a99595bd;">
                              <th>#</th>
                              <th>Employee Name</th>
                              <th>From Date</th>
                              <th>Department</th>
                              <th>Designation</th>
                              <th>Department Head</th>
                              <th>Location</th>
                              <th>Consolidated</th>
                              <th>Organisation</th>
                              <th>Increment</th>
                              <th>Present CTC</th>
                              <th>BASIC</th>
                              <th>HRA</th>
                              <th>CA</th>
                              <th>MA</th>
                              <th>PF</th>
                              <th>ESI</th>
                              <th>Gross</th>
                              <th>Net Salary</th>
                              <th>Status</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php 
                              if($typee == 'new'){
                                $olddataquery = mysqli_query($con , "SELECT y.*, a.`fullname`, c.`dept_name`, d.`lname`, o.`organisation` FROM `prj_organisation` o, `hr_department` c, `hr_location` d, `mstr_emp` a, `hr_assignment_promotion_archive_new` y WHERE y.`org_nm`=o.`id` AND y.`department`=c.`id` AND y.`dept_head` = a.`id` AND y.`location` = d.`id` AND y.`promo_new_emp_id` = '$viewid' AND y.`status` = '1' ORDER BY y.`id` DESC");    
                              }
                              else if($typee == 'old'){                       
                              $olddataquery = mysqli_query($con , "SELECT y.*, a.`fullname`, c.`dept_name`, d.`lname`, o.`organisation`  FROM `prj_organisation` o, `hr_department` c, `hr_location` d, `mstr_emp` a, `hr_assignment_promotion_archive_new` y WHERE y.`org_nm`=o.`id` AND y.`department`=c.`id` AND y.`dept_head` = a.`id` AND y.`location` = d.`id` AND y.`employee_name` = '$viewid' AND y.`status` = '1' ORDER BY y.`id` DESC");                        
                              }
                              
                              $i=1;
                              while($row = mysqli_fetch_object($olddataquery))
                              {?>                  
                           <tr>
                              <td><?php echo $i; ?></td>
                              <td>
                                 <?php
                                    if($typee == 'old'){       
                                       $qry = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE id = '$row->employee_name'");
                                    }
                                    else if($typee == 'new'){
                                       $qry = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE mstr_ref_id = '$row->promo_new_emp_id'");
                                    }
                                    $res = mysqli_fetch_object($qry);
                                    echo $res->fullname;  
                                    ?>
                              </td>
                              <td><?php echo $row->from_dt;  ?></td>
                              <td><?php echo $row->dept_name;  ?></td>
                              <td><?php echo $row->designation;  ?></td>
                              <td> <?php echo $row->fullname;  ?></td>
                              <td><?php echo $row->lname;  ?></td>
                              <td> <?php echo $row->consolidated_or_not;  ?></td>
                              <td><?php echo $row->organisation;?></td>
                              <td>&#8377; <?php echo $row->inc_increment; ?></td>
                              <td>&#8377; <?php echo $row->inc_present_ctc; ?></td>
                              <td>&#8377; <?php echo $row->basic; ?></td>
                              <td>&#8377; <?php echo $row->hra; ?></td>
                              <td>&#8377; <?php echo $row->ca; ?></td>
                              <td>&#8377; <?php echo $row->ma; ?></td>
                              <td>&#8377; <?php echo $row->epf_emp + $row->epf_emr + $row->eps_emr;?></td>
                              <td>&#8377; <?php echo $row->esi_emp + $row->esi_emr;?></td>
                              <td>&#8377; <?php echo $row->gross; ?></td>
                              <td>&#8377; <?php echo $row->net_sal; ?></td>
                              <td><?php if($row->status_action == '1'){?> 
                                 <span class="text-success">Approved</span>
                                 <?php } else if($row->status_action == '6'){?>
                                 <span class="text-warning">Rejected</span>
                                 <?php } else{?>
                                 <span class="text-danger">Pending</span>
                                 <?php }?>
                              </td>
                           </tr>
                           <?php 
                              $i++;
                              } ?>
                        </tbody>
                     </table>
                  </div>
               </div>
            </fieldset>
            <?php 
               }
               else { ?>
            <fieldset>
               <legend>
                  <h5><b>Previous Details:-</b></h5>
               </legend>
               <h4 style="color:red;"><b><i>No Previous Data has been Updated Yet!!! ll be Updated after Final Approval...</i></b></h4>
            </fieldset>
            <?php 
               } ?>
      </div>
   </section>
</div>
<!-- /# page wrapper -->
<?php require_once('../new_footer.php'); ?>