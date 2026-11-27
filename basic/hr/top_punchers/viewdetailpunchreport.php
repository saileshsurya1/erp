<?php 
  require_once('../../config.php'); 
  require_once '../../new_header.php' ;

?>


<?php 
   $userid =$_GET['emp_id'];
   //$deptid =$_GET['dept'];
   $type =$_GET['type'];
   $pdate =$_GET['datep'];
   //$tabid =$_GET['tab_id'];
   //$pgid = $_GET['pg_id'];
   $ftchdata = mysqli_query($con,"SELECT x.* , y.fullname, z.dept_name, a.reporting_person FROM `hr_attendance_mstr` x, `mstr_emp` y, `hr_department` z, `hr_employee_service_register` a WHERE x.`mstr_emp_id`=y.`id` AND x.`dept`=z.`id` AND x.`srvc_reg_id`=a.`id` AND `mstr_emp_id`='$userid' AND `pdate`='$pdate'");
                            
    $datars = mysqli_fetch_object($ftchdata);
     
   ?>  

     
      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Manual punch in/out report View
                 <span class="float-right list_icon mt-1">
                     <a href="" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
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
                              <label for="cmpny_nme">Employee Name  : </label>
                              <?php echo $datars->fullname;?>                          
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="department">Department: </label>
                              <?php echo $datars->dept_name; ?>                          
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="reporting_person">Reporting Authority: </label>
                              <?php 
                                 $raftch = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$datars->reporting_person'");
                                 $raftchrs = mysqli_fetch_object($raftch);
                                 echo $raftchrs->fullname; ?>                         
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="from_date">Date: </label>
                              <?php echo date('d-m-Y', strtotime($datars->pdate)); ?>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="last_updated_dt">Type: </label>
                              <?php if($type == 'in') echo 'IN';
                                 else if($type == 'out') echo 'OUT'; ?>                         
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="consolidated">IN/OUT Time: </label>
                              <?php if($type == 'in')echo $datars->m_in_time;
                                 else if($type == 'out') 
                                 echo $otm = date('H:i:s',strtotime($datars->m_out_time));
                                 ?>                      
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="pf">Applied Time: </label>
                              <?php if($type == 'in')echo date('d-m-Y H:i:s', strtotime($datars->min_entry_time));
                                 else if($type == 'out')echo date('d-m-Y H:i:s', strtotime($datars->mout_entry_time)); 
                                 ?>                          
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="esi">IN/OUT Bio Time: </label>
                              <?php  $ftchbiodata = mysqli_query($con,"SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$datars->mstr_emp_id' AND date(`attend_time`)='$datars->pdate'");
                                 $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
                                 if(isset($ftchbiodatars->intime) || isset($ftchbiodatars->outtime)){
                                 if($type == 'in' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) echo date('H:i:s' ,(strtotime($ftchbiodatars->intime)));
                                 else if($type == 'out' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) echo date('H:i:s' ,(strtotime($ftchbiodatars->outtime)));
                                 else if(isset($ftchbiodatars->intime) || isset($ftchbiodatars->outtime)) echo '00:00:00';
                                 }else{
                                     echo '00:00:00';
                                 }
                                 ?>                           
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="dept_head">Status: </label>
                              <?php if($type == 'in'){
                                 if($datars->in_app_status == '0')echo 'Pending at '.$raftchrs->fullname;
                                 else if($datars->in_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($datars->in_app_status == '3')echo 'Approved';
                                 else if($datars->in_app_status == '4')echo 'Rejected by '.$raftchrs->fullname;
                                 else if($datars->in_app_status == '5')echo 'Rejected by Babita Singh';
                                 }
                                 else if($type == 'out'){
                                 if($datars->out_app_status == '0')echo 'Pending at '.$raftchrs->fullname;
                                 else if($datars->out_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($datars->out_app_status == '3')echo 'Approved';
                                 else if($datars->out_app_status == '4')echo 'Rejected by '.$raftchrs->fullname;
                                 else if($datars->out_app_status == '5')echo 'Rejected by Babita Singh';
                                 } ?>                    
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="pf">User Message: </label>
                              <?php if($type == 'in')echo $datars->user_msgi;
                                 else if($type == 'out')echo $datars->user_msgo;
                                 ?>                          
                           </div>
                        </div>
                        
                     </div>
                  </form>
               </div>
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
                                      <table class="table table-striped table-bordered table-hover">
                                         <thead>
                                            <tr class="bg-success">
                                               <th style="width: 73px;">Sl.NO</th>
                                               <th>Status</th>
                                               <th>Action by</th>
                                               <th>Date and Time</th>
                                               <th>Message</th>
                                               <th>Device ID</th>
                                               <th>IP Address</th>
                                            </tr>
                                         </thead>
                                         <tbody>
                                           <?php
                                             
                                               $aprvlhis = mysqli_query($con,"SELECT * FROM `hr_att_aprvl_history` WHERE `mstr_id`='$datars->mstr_emp_id' AND `pdate`='$datars->pdate' AND `typ`='$type' ORDER BY `id` ASC");
                                             
                                               $aprvlhisrw = mysqli_num_rows($aprvlhis);
                                               if($aprvlhisrw)
                                               {
                                                   $sl=1;
                                                   while($aprvlhisrs=mysqli_fetch_object($aprvlhis))
                                                   { ?>
                                                      
                                                    <tr><td><?php echo $sl; ?></td>
                                                        <td><?php 
                                                                if($aprvlhisrs->aprvl_status == '0')
                                                                {
                                                                    echo 'Pending for 1st stage approval';
                                                                }
                                                                elseif($aprvlhisrs->aprvl_status == '2')
                                                                {
                                                                    echo '1st stage approved';
                                                                }
                                                                elseif($aprvlhisrs->aprvl_status == '3')
                                                                {
                                                                    echo '2nd stage approved';
                                                                }
                                                                elseif($aprvlhisrs->aprvl_status == '4')
                                                                {
                                                                    echo 'Rejected in 1st stage';
                                                                }
                                                                elseif($aprvlhisrs->aprvl_status == '5')
                                                                {
                                                                    echo 'Rejected in 2nd stage';
                                                                }
                                                    
                                                          ?></td>
                                                        <td><?php $nameftcha = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$aprvlhisrs->created_by'"); 
                                                              $nameftchars = mysqli_fetch_object($nameftcha);
                                                              echo $nameftchars->fullname; ?>  </td>
                                                         <td><?php echo date('d-m-Y H:i:s', strtotime( $aprvlhisrs->created_on)); ?></td>
                                                         <td><?php echo $aprvlhisrs->remark; ?></td>
                                                         <td></td>
                                                         <td></td>
                                                     </tr>
                                             
                                                   <?php
                                                       $sl++;
                                                   }
                                                   
                                               }
                                               else
                                               {
                                                ?>
                                                   <tr><td colspan='7' class="text-center text-danger">No record found..</td></tr>
                                                <?php
                                               }
                                             ?>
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

      <?php require_once('../../new_footer.php'); ?>

      <!--Script to show Exact Time Input for DH.-->
      <script>
         $(document).ready(function(){
         $(".date").hide();
         $('.edit').on('click', function() {
             if($(".csubmit").is(":visible")){
                 $(".date").hide();
             }
          else if($(".msg").is(":visible") && $(".csubmit").is(":visible")){
            $(".date").hide();
           }
          else if($(".date").is(":hidden")){
             $(".date").show();
           }
          else if($(".date").is(":visible")){
             $(".date").hide();
           }
          });
          });
         
      </script>                                                 
      <!--Script to show Message box for Super Admin.-->
      <script>
         $(document).ready(function(){
         $(".submit").hide();
         $(".hrmsg").hide();
         $(".csubmit").hide();
         $('.hrapprove').on('click', function() {
           if($(".hrmsg").is(":visible") && $(".csubmit").is(":visible")) {
             $(".hrmsg").show();
             $(".submit").show();
             $(".csubmit").hide();
            }
           else if($(".hrmsg").is(":hidden") && $(".submit").is(":hidden")){ 
             $(".hrmsg").show();
             $(".submit").show();
             }
           else if($(".hrmsg").is(":visible") && $(".submit").is(":visible")){
             $(".hrmsg").hide();
             $(".submit").hide();
             }
          });
          });
      </script>
      <!--Script to show Message box for Cancel button.-->
      <script>
         $(document).ready(function(){
         $('.hrcancel').on('click', function() {
          if ($(".hrmsg").is(":visible") && $(".submit").is(":visible")) {
             $(".hrmsg").show();
             $(".csubmit").show();
             $(".submit").hide();
             $(".date").hide();
           }
          else if($(".hrmsg").is(":visible") && $(".csubmit").is(":visible")){
             $(".hrmsg").hide();
             $(".csubmit").hide();
             //$(".submit<?php echo $i;?>").hide();
           }
          else if($(".date").is(":visible") && $(".hrmsg").is(":hidden") && $(".submit").is(":hidden")){
              $(".date").hide();
              $(".hrmsg").show();
              $(".csubmit").show();
            }
          else if($(".hrmsg").is(":hidden") && $(".submit").is(":hidden")){
              $(".hrmsg").show();
              $(".csubmit").show();
              $(".date").hide();
           }
           });
           });
         
      </script>
      <script>//Code for date time picker.
         $(function () {
          $('#datetimepickerahr').datetimepicker({
          format:'H:mm:ss',
          allowInputToggle: true
         }); });
      </script>                                            


<?php 
   //======================================================================================
   # Module Name: HR Module
   # Page Name: viewdetailpunchreport.php
   # About Page: This page is used for manual attendance Reports view page.
   # Creation By: Sradha Suman Behera
   # Creation Date: 09-03-2023
   # Modification By: Sradha Suman Behera
   # Modification Date: 31-03-2023,18-07-2023
   # Linked Page(s): hr_manualinout_rpt.php
   # Used Table(s):hr_attendance_mstr,mstr_emp,hr_employee_service_register
   //======================================================================================
   ?>
