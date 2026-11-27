<?php //require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: View_att_aprvl.php
            # About Page: This page is used for approval of attendance.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2023-03-08 

            # Modification By: Sradha Suman Behera
            # Modification Date: 2023-03-24 ,2023-04-04

            # Linked Page(s): 
            # Database Tables: hr_attendance_mstr
        -->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>View Details: Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
       <!-- jQuery Data Table CDN -->
        <link href="../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

        <!-- DataTables Responsive CSS -->
        <link href="../css/dataTables/dataTables.responsive.css" rel="stylesheet">
        <!-- DataTables JavaScript -->
        <script src="../js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../js/dataTables/dataTables.bootstrap.min.js"></script>


		<!--  Data tables end// -->
        <!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
    
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->
        
      <script src="../js/bootstrap.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
      <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script>
         $('.backbtn').click(function() {
           //alert("hi"); 
         });
      </script>
       
   </head>
   <body>
      
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                       <h4 class="alert-success p-3">Manual Attendance Details</h4>
                   </div>
                </div>
               <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <div class="text-right">
                        <?php if(isset($_GET['pg_id']) && $_GET['pg_id'] == 'papp'){
                                 ?>
                                 <button onClick="javascript:location.href='../approvals/pendingapprovals.php'" class="btn btn-warning btn-xs fw-bolder">Back to List</button>
                           <?php }
                          else if(isset($_GET['pg_id']) && $_GET['pg_id'] == 'main'){
                              ?>
                                 <button onClick="javascript:location.href='hr_attendance_aprvl.php'" class="btn btn-warning btn-xs fw-bolder">Back to List</button>
                          <?php
                          }else if(isset($_GET['pg_id']) && $_GET['pg_id'] == 'header'){
                              ?>
                                 <button onClick="javascript:location.href='../header_modal.php'" class="btn btn-warning btn-xs fw-bolder">Back to List</button>
                          <?php
                          }?>
                        
                      </div>
                   </div>
                </div>

               <div class="row">
                  <?php 
                  
                     $userid =$_GET['row_id'];
                     $deptid =$_GET['dept'];
                     $type =$_GET['type'];
                     $pdate =$_GET['dates'];
                     $tabid =$_GET['tab_id'];
                     $pgid = $_GET['pg_id'];
                  
                     $sql1 = mysqli_query($con,"SELECT x.* , y.fullname, z.dept_name, a.reporting_person FROM `hr_attendance_mstr` x, `mstr_emp` y, `hr_department` z, `hr_employee_service_register` a WHERE x.`mstr_emp_id`=y.`id` AND x.`dept`=z.`id` AND x.`srvc_reg_id`=a.`id` AND `mstr_emp_id`='$userid' AND `pdate`='$pdate'");
                   
                                
                     $res1 = mysqli_fetch_object($sql1);
                     
                     ?>  
                  <!-- Body Starts Here -->    
                  <div class="col-lg-12 col-md-12 col-sm-12">
                        <h5 class="">Attendance Details:-</h5>
                       
                     <div class="form-row">
                         
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="employee_name">Employee Name: </label>
                              <?php echo $res1->fullname; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="department">Department: </label>
                              <?php echo $res1->dept_name; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="reporting_person">Reporting Authority: </label>
                              <?php 
                                 $raftch = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$res1->reporting_person'");
                                 $raftchrs = mysqli_fetch_object($raftch);
                                 echo $raftchrs->fullname; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="from_date">Date: </label>
                              <?php echo $res1->pdate; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="last_updated_dt">Type: </label>
                              <?php if($type == 'in') echo 'IN';
                                    else if($type == 'out') echo 'OUT'; ?>
                           </div>
                        </div>
                        <!--
                           <div class="col-lg-4">        
                               <div class="form-group">
                                <label for="grade">Grade: </label>
                                  <?php //echo $fetch->grade_name; ?>
                               </div>
                           </div>
                           -->
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="consolidated">IN/OUT Time: </label>
                              <?php if($type == 'in')echo $res1->m_in_time;
                                 else if($type == 'out')echo $res1->m_out_time;
                                 ?>
                           </div>
                        </div>
                     
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="pf">Applied Time: </label>
                              <?php if($type == 'in')echo $res1->min_entry_time;
                                 else if($type == 'out')echo $res1->mout_entry_time;
                                 ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="esi">IN/OUT Bio Time: </label>
                              <?php  $ftchbiodata = mysqli_query($con,"SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$res1->mstr_emp_id' AND date(`attend_time`)='$res1->pdate'");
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
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="dept_head">Status: </label>
                              <?php if($type == 'in'){
                                 if($res1->in_app_status == '0')echo 'Pending at '.$raftchrs->fullname;
                                 else if($res1->in_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($res1->in_app_status == '3')echo 'Approved';
                                 else if($res1->in_app_status == '4')echo 'Rejected by '.$raftchrs->fullname;
                                 else if($res1->in_app_status == '5')echo 'Rejected by Babita Singh';
                                 }
                                 else if($type == 'out'){
                                 if($res1->out_app_status == '0')echo 'Pending at '.$raftchrs->fullname;
                                 else if($res1->out_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($res1->out_app_status == '3')echo 'Approved';
                                 else if($res1->out_app_status == '4')echo 'Rejected by '.$raftchrs->fullname;
                                 else if($res1->out_app_status == '5')echo 'Rejected by Babita Singh';
                                 } ?>
                           </div>
                        </div>
                    
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="pf">User Message: </label>
                              <?php if($type == 'in')echo $res1->user_msgi;
                                 else if($type == 'out')echo $res1->user_msgo;
                                 ?>
                           </div>
                        </div>
                        
                     </div>  
                    </div>
                  
                   <?php if($tabid == 'pndng'){?>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      
                     <?php  
                        if($res1->reporting_person == $_SESSION['ERP_SESS_ID'] && (($type == 'in' && $res1->in_app_status=='0') OR ($type == 'out' && $res1->out_app_status=='0'))){ ?>
                     <p><span style="color:red;"><b>*</b></span>Edit IN/OUT time by clicking edit button.</p>
                      <button class="btn btn-primary edit fw-bolder">EDIT</button>
                     <?php } ?>
                      <button class="btn btn-info hrapprove fw-bolder">APPROVE</button>
                      <button class="btn btn-warning hrcancel fw-bolder">CANCEL</button>
                    
                  </div> 
                   <?php }?>
               </div>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        
                     <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 date mt-1 p-0">
                        <div class="form-group">
                            <lable class="fw-bolder">Edit IN/OUT Time</lable>
                        <div class="input-group " id="datetimepickerahr" >   
                           <input type="text" name="exact_in"  id="edittimex" class="form-control" value="" placeholder="Time" >
                           <span class="input-group-addon" >
                           <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                        </div>
                    </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 pt-1 hrmsg" > 
                         <div class="form-group">
                             <lable class="fw-bolder">Message Box</lable><br>
                           <textarea class="form_control hrmsg" name="hr_message" id="hrmessage" placeholder="Drop your message"></textarea>
                         </div>
                         </div>
                     <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 mt-3">
                        <div class='form-row' >
                            <a href="javascript:;" onClick = "return fun(this.value);" style="text-decoration: none; color:white;"><button class="btn btn-success submit" ><b>SUBMIT &amp; NEXT</b></button></a>
                            <a href="javascript:;" onClick = "return fun1(this.value);" style="text-decoration: none; color:white;"><button class="btn btn-danger csubmit"><b>SUBMIT &amp; NEXT </b></button></a>
                        </div>
                     </div>
                        
                        
                  </div>
                </div>
                
                        
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="chat-panel panel panel-default">
                     <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
                     </div>
                     <!-- /.panel-heading -->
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
                                       <th>Device ID</th>
                                       <th>IP Address</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                     <?php
                                     
                                       $aprvlhis = mysqli_query($con,"SELECT * FROM `hr_att_aprvl_history` WHERE `mstr_id`='$res1->mstr_emp_id' AND `pdate`='$res1->pdate' AND `typ`='$type' ORDER BY `id` ASC");
                                     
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
                                                 <td><?php echo $aprvlhisrs->created_on; ?></td>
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
                                           <tr colspan='6'>No record found..</tr>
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
            </section>
         </div>
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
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
         function fun(a){

            var  b = document.getElementById('edittimex').value;
            var c = document.getElementById('hrmessage').value;

            if(c == ""){
               alert('Kindly Enter any message. ');
               return false;
            } else{

            window.location.href = 'attendance_aprvlpro.php?btn_id=app&pg_id=<?php echo $pgid; ?>&date=<?php echo $res1->pdate;?>&type=<?php echo $type;?>&row_id=<?php echo $res1->mstr_emp_id;?>&dept=<?php echo $res1->dept;?>&name=' + b + ',' + c ;
           
            }
         }
         function fun1(a){

            

            
            var c = document.getElementById('hrmessage').value;

            if(c == ""){
               alert('Kindly Enter any message.');
               return false;
            } else{

            window.location.href = 'attendance_aprvlpro.php?btn_id=can&pg_id=<?php echo $pgid; ?>&id=<?php if($res1->reporting_person == $_SESSION['ERP_SESS_ID'] && (($type == 'in' && $res1->in_app_status=='0') OR ($type == 'out' && $res1->out_app_status=='0'))){ echo 'deptcan'; }else{ echo 'hrcan'; } ?>&date=<?php echo $res1->pdate;?>&type=<?php echo $type;?>&row_id=<?php echo $res1->mstr_emp_id;?>&dept=<?php echo $res1->dept;?>&msg=' + c ;

            }
         }
      </script>                                            
   </body>
</html>